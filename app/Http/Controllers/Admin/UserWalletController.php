<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UserWalletController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::query()
                ->leftJoin('user_wallets', function ($join) {
                    $join->on('user_wallets.user_id', '=', 'users.id')
                        ->whereNull('user_wallets.deleted_at');
                })
                ->where(function ($q) {
                    $q->whereNull('users.admin')->orWhere('users.admin', '!=', 1);
                })
                ->select([
                    'users.id',
                    'users.name',
                    'users.username',
                    'users.email',
                    'users.phone',
                    DB::raw('COALESCE(user_wallets.balance, 0) as balance'),
                ]);

            return DataTables::of($users)
                ->filterColumn('name', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('users.name', 'like', "%{$keyword}%")
                            ->orWhere('users.username', 'like', "%{$keyword}%")
                            ->orWhere('users.email', 'like', "%{$keyword}%");
                    });
                })
                ->orderColumn('balance', 'balance $1')
                ->addColumn('user', function ($user) {
                    return '<strong>' . e($user->name) . '</strong><br><small>' . e($user->email) . '</small>';
                })
                ->editColumn('username', fn ($user) => $user->username ? e($user->username) : '--')
                ->editColumn('phone', fn ($user) => $user->phone ? e($user->phone) : '--')
                ->editColumn('balance', fn ($user) => number_format((float) $user->balance, 2))
                ->addColumn('action', function ($user) {
                    return '
                        <div class="d-flex justify-content-center gap-1">
                            <button type="button" class="btn btn-sm btn-success wallet-action" data-type="credit"
                                data-id="' . $user->id . '" data-name="' . e($user->name) . '" data-balance="' . number_format((float) $user->balance, 2, '.', '') . '">
                                <i class="bi bi-plus-lg"></i> Add
                            </button>
                            <button type="button" class="btn btn-sm btn-danger wallet-action" data-type="debit"
                                data-id="' . $user->id . '" data-name="' . e($user->name) . '" data-balance="' . number_format((float) $user->balance, 2, '.', '') . '">
                                <i class="bi bi-dash-lg"></i> Deduct
                            </button>
                            <a href="' . route('admin.wallets.transactions', $user->id) . '" class="btn btn-sm btn-primary" title="History">
                                <i class="bi bi-clock-history"></i>
                            </a>
                        </div>';
                })
                ->rawColumns(['user', 'action'])
                ->toJson();
        }

        return view('wallets.index');
    }

    public function adjust(Request $request, string $id)
    {
        $validated = $request->validate([
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|gt:0|max:9999999999|decimal:0,2',
            'description' => 'nullable|string|max:255',
        ]);

        $user = User::where(function ($q) {
            $q->whereNull('admin')->orWhere('admin', '!=', 1);
        })->findOrFail($id);

        $amountMinor = (int) round($validated['amount'] * 100);

        $result = DB::transaction(function () use ($user, $validated, $amountMinor) {
            UserWallet::query()->firstOrCreate(['user_id' => $user->id], ['balance' => 0]);
            $wallet = UserWallet::query()->where('user_id', $user->id)->lockForUpdate()->first();

            $balanceMinor = (int) round($wallet->balance * 100);

            if ($validated['type'] === 'debit') {
                if ($balanceMinor < $amountMinor) {
                    return ['error' => 'Insufficient balance. Current balance is ' . number_format($balanceMinor / 100, 2) . '.'];
                }
                $newMinor = $balanceMinor - $amountMinor;
            } else {
                $newMinor = $balanceMinor + $amountMinor;
            }

            $wallet->balance = number_format($newMinor / 100, 2, '.', '');
            $wallet->save();

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'type' => $validated['type'] === 'credit' ? 'admin_credit' : 'admin_debit',
                'amount' => number_format($amountMinor / 100, 2, '.', ''),
                'balance' => $wallet->balance,
                'description' => $validated['description'] ?: ($validated['type'] === 'credit' ? 'Admin added balance' : 'Admin deducted balance'),
            ]);

            return ['balance' => $wallet->balance];
        });

        if (isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $validated['type'] === 'credit' ? 'Balance added successfully' : 'Balance deducted successfully',
            'balance' => $result['balance'],
        ]);
    }

    public function transactions(string $id)
    {
        $user = User::findOrFail($id);
        $wallet = UserWallet::where('user_id', $user->id)->first();
        $transactions = WalletTransaction::where('user_id', $user->id)
            ->orderByDesc('id')
            ->paginate(20);

        return view('wallets.transactions', [
            'user' => $user,
            'balance' => $wallet ? $wallet->balance : '0.00',
            'transactions' => $transactions,
        ]);
    }
}

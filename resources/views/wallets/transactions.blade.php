@extends('layouts.app')

@section('title', 'Wallet Transactions')
@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="mb-1">{{ $user->name }}</h3>
                    <small>{{ $user->email }}</small>
                </div>
                <div class="text-end">
                    <div>Balance: <strong>{{ number_format((float) $balance, 2) }}</strong></div>
                    <a href="{{ route('admin.wallets.index') }}" class="btn btn-sm btn-secondary mt-2">Back</a>
                </div>
            </div>
            <table class="table table-hover w-100">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $t->type)) }}</td>
                            <td>{{ number_format((float) $t->amount, 2) }}</td>
                            <td>{{ $t->description ?? '--' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">No transactions yet</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection

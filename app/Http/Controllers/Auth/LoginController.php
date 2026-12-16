<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\AdminLog;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->admin &&
            $request->session()->get('admin_login_expires_at', 0) > now()->timestamp) {
            return redirect()->route('admin.dashboard.index');
        }

        return response()->view('auth.login')->header('Cache-Control', 'no-store, private');
    }
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->withInput($request->only('email'));
        }

        $user = Auth::user();

        if (!$user->email_verified_at) {
            Auth::logout();
            return back()
                ->withErrors(['email' => 'Please activate your account by verifying your email.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        AdminLog::create([
            'user_id' => $user->id,
            'username' => $user->name,
            'email' => $user->email,
            'login_at' => Carbon::now(),
        ]);

        $request->session()->put('admin_login_expires_at', now()->addHours(72)->timestamp);

        return redirect()->route('admin.dashboard.index')->with('success', 'Welcome back, ' . $user->name . '!');

    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:6|confirmed',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = Auth::user();
        $getUser = User::where('id', $user->id)->first();

        $getUser->password = Hash::make($request->password);
        $getUser->save();

        return response()->json([
            'message' => 'Password changed successfully',
        ]);

    }
}

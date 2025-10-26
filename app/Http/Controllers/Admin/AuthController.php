<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard');
        }
        return view('auth.login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/', 'exists:users,phone_number'],
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();

        if (!$user) {

            return back()->withErrors(['phone_number' => 'کاربری با این شماره موبایل یافت نشد']);
        }

        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(2),
        ]);

        session(['phone_number' => $user->phone_number]);

        Log::create([
            'user_id' => $user->id,
            'event' => 'ارسال کد otp جهت ورود کاربر.',
            'payload' => json_encode(['user_id' => $user->id, 'phone_number' => $user->phone_number, 'otp' => $otp]),
            'status' => 'success',
        ]);

        return redirect()->route('otp.form');
    }

    public function showOtpForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard');
        }

        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $phone_number = session('phone_number');

        $user = User::where('phone_number', $phone_number)->first();

        if (!$user) {
            return back()->withErrors(['phone_number' => 'کاربری با این شماره موبایل یافت نشد']);
        }

        if (!$user->otp_expires_at || now()->gt($user->otp_expires_at) || $request->otp != $user->otp) {
            Log::create([
                'user_id' => $user->id,
                'event' => 'کد otp نامعتبر.',
                'payload' => json_encode(['otp' => $request->otp]),
                'status' => 'failed',
            ]);
            return back()->withErrors(['phone_number' => 'کد تایید نامعتبر یا منقضی شده است.']);

        }
        Log::create([
            'user_id' => $user->id,
            'event' => 'تایید otp.',
            'payload' => json_encode(['otp' => $request->otp]),
            'status' => 'success',
        ]);

        $user->update([
            'otp' => null,
            'otp_expires_at' => null
        ]);

        Auth::login($user);

        $token = $user->createToken('web')->plainTextToken;
        session(['auth_token' => $token]);
        session()->forget('phone_number');

        Log::create([
            'user_id' => $user->id,
            'event' => 'ورود ادمین.',
            'payload' => json_encode(null),
            'status' => 'success',
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($request->user()) {
            $request->user()->tokens()->delete();
        }

        Session::flush();
        Auth::logout();

        Log::create([
            'user_id' => $user->id ?? null,
            'event' => 'خروج ادمین.',
            'payload' => json_encode(null),
            'status' => 'success',
        ]);

        return redirect()->route('login')->with('success', 'با موفقیت خارج شدید');
    }
}

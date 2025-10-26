<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function requestOtp(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'phone_number' => 'required|regex:/^09\d{9}$/',
        ]);

        $otp = rand(100000, 999999);

        $user = User::where('phone_number', $request->phone_number)->first();

        if ($user) {
            $user->update([
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(2),
            ]);

            Log::create([
                'user_id' => $user->id,
                'event' => 'ارسال کد otp جهت ورود کاربر.',
                'payload' => json_encode(['user_id' => $user->id, 'phone_number' => $user->phone_number, 'otp' => $otp]),
                'status' => 'success',
            ]);
        } else {
            $random_password = rand(100000, 999999);
            $user = User::create([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(2),
                'role_id' => 2,
                'password' => Hash::make($random_password),
            ]);

            Log::create([
                'user_id' => $user->id,
                'event' => 'ارسال کد otp جهت ثبت نام کاربر.',
                'payload' => json_encode(['user_id' => $user->id, 'phone_number' => $user->phone_number, 'otp' => $otp]),
                'status' => 'success',
            ]);
        }

//        try {
//            $response = Http::get("https://api.kavenegar.com/v1/" . env('KAVENEGAR_API_KEY') . "/sms/send.json", [
//                'receptor' => $user->phone_number,
//                'sender' => env('KAVENEGAR_SENDER'),
//                'message' => "کد تایید Snip.Store شما: $otp"
//            ]);
//
//            $responseData = $response->json();
//
//            if (isset($responseData['return']) && $responseData['return']['status'] == 200) {
//                Log::create([
//                    'user_id' => $user->id,
//                    'event' => 'ارسال sms از طریق کاوه نگار.',
//                    'payload' => json_encode(['user_id'=>$user->id,'phone_number'=>$user->phone_number,'otp'=>$otp]),
//                    'status' => 'success',
//                ]);
//            } else {
//                Log::create([
//                    'user_id' => $user->id,
//                    'event' => 'ارسال ناموفق sms از طریق کاوه نگار.',
//                    'payload' => json_encode($responseData),
//                    'status' => 'failed',
//                ]);
//            }
//        } catch (\Exception $e) {
//            Log::create([
//                'user_id' => $user->id,
//                'event' => 'خطا در اتصال به کاوه نگار.',
//                'payload' => json_encode(['message'=>$e->getMessage()]),
//                'status' => 'failed',
//            ]);
//        }

        return response()->json([
            'data' => [
                'message' => 'کد تایید ارسال شد',
                'user' => new UserResource($user)
            ]
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|regex:/^09\d{9}$/',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();

        if (!$user) {
            return response()->json([
                'data' => [
                    'message' => 'کاربر یافت نشد.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$user->otp_expires_at || now()->gt($user->otp_expires_at) || $request->otp != $user->otp) {
            Log::create([
                'user_id' => $user->id,
                'event' => 'کد otp نامعتبر.',
                'payload' => json_encode(['otp' => $request->otp]),
                'status' => 'failed',
            ]);

            return response()->json([
                'data' => [
                    'message' => 'کد تایید نامعتبر یا منقضی شده است.'
                ]
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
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
        $token = $user->createToken('auth-token')->plainTextToken;

        session(['auth_token' => $token]);

        Log::create([
            'user_id' => $user->id,
            'event' => 'ورود کاربر.',
            'payload' => json_encode(null),
            'status' => 'success',
        ]);


        return response()->json([
            'data' => [
                'message' => 'عملیات ورود با موفقیت انجام شد.',
                'token' => $token,
                'user' => new UserResource($user)
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $user = auth()->user();
        auth()->user()->currentAccessToken()->delete();

        Session::flush();

        Log::create([
            'user_id' => $user->id ?? null,
            'event' => 'خروج کاربر.',
            'payload' => json_encode(null),
            'status' => 'success',
        ]);

        return response()->json([
            'data' => [
                'message' => 'کاربر با موفقیت خارج شد.'
            ]
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Patient;
use App\Models\User;
use App\Notifications\VerifyEmailWithOTP;
use Dotenv\Validator;
use Illuminate\Contracts\Validation\Validator as ValidationValidator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);


        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
            'role'=>'patient'
        ]);

        $user->notify(new VerifyEmailWithOTP($otp));

        return response()->json([
            'message' => __('messages.otp_sent')
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4'
        ]);

        $user = User::where('email', $request->email)->first();

        if (
            !$user ||
            $user->otp_code !== $request->otp ||
            now()->gt($user->otp_expires_at)
        ) {
            return response()->json([
                'message' => __('messages.invalid_otp')
            ], 422);
        }

        $token = $user->createToken('myToken')->plainTextToken;
        $user->email_verified_at = now();
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json([
            'message' => __('messages.email_verified'),
            'token' => $token,
            'user' => $user,
        ],200);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:50',
            'password' => 'required|string|max:15|min:8',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => __('messages.invalid_credentials')
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        if (!$user->email_verified_at) {
            return response()->json([
                'message' => __('messages.email_not_verified')
            ], 403);
        }

        $token = $user->createToken('myToken')->plainTextToken;

        return response()->json([
            'message' => __('messages.login_success'),
            'token' => $token,
            'role'=>$user->role
        ],200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => __('messages.logout_success', [], app()->getLocale()) ?? 'تم تسجيل الخروج بنجاح'
        ], 200);
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => __('messages.user_not_found')
            ], 404);
        }

        if ($user->email_verified_at) {
            return response()->json([
                'message' => __('messages.email_already_verified')
            ], 400);
        }

        $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new VerifyEmailWithOTP($otp));

        return response()->json([
            'message' => __('messages.otp_sent')
        ],200);
    }

    public function requestPasswordReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => __('messages.user_not_found')
            ], 404);
        }

    $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new VerifyEmailWithOTP($otp));

        return response()->json([
            'message' => __('messages.otp_sent')
        ]);
    }

    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => __('messages.user_not_found')
            ], 404);
        }

        if (
            $user->otp_code !== $request->otp ||
            now()->gt($user->otp_expires_at)
        ) {
            return response()->json([
                'message' => __('messages.invalid_otp')
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        return response()->json([
            'message' => __('messages.password_reset_success')
        ],200);
    }
    public function patient_personal_information(Request $request)
{
    $validated = FacadesValidator::make($request->all(), [
        'name' => 'required|string|max:255',
        'phone' => 'string|max:15',
        'gender' => 'required|in:male,female',
        'birth_date' => 'required|date|before:today',
    ]);

    if ($validated->fails()) {
        return response()->json(['errors' => $validated->errors()], 422);
    }
    $user=$request->user();
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    $user->patient()->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'gender' => $request->gender,
        'birth_date' => $request->birth_date,
        'location'=> $request->location,
    ]);

    return response()->json(['message' => 'patient is added successfully'], 201);
}
public function updatePassword(Request $request)
{
    $user=$request->user();
    $validator = FacadesValidator::make($request->all(), [
        'old_password'=>'required|string|min:8',
        'password' => 'required|string|min:8|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }
    if (!Hash::check($request->old_password, $user->password)) {
        return response()->json(['message' => 'The old password is wrong'], 400);
    }

    //$patient = $request->user();
    $user->password = Hash::make($request->password);
    $user->save();

    return response()->json(['message' =>'password changed'], 200);
}
}

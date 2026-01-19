<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\RefreshToken;
use Carbon\Carbon;
use App\Trait\ApiResponse;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Mail\ResetPasswordMail;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Mail;



class AuthController extends Controller
{
    //

    use ApiResponse;
    public function register(RegisterRequest $request){
        $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role'=>$request->role,
        ]);
        return $this->success($user, 'User registered', 201);
    }



    public function login(LoginRequest $request){
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->error('Invalid credentials', 401);
        }

        $user = $request->user();

        // 🔑 Access token
        $accessToken = $user->createToken('access-token')->plainTextToken;

        // 🔄 Refresh token
        $refreshToken = Str::random(64);

        RefreshToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $refreshToken),
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'status'=>'Login Successfull',
             'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role, // ✅ important
            ],
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
        ]);
    }



    public function logout(Request $request){
        $user = $request->user();

        // ✅ 1. Delete ALL Sanctum access tokens
        $user->tokens()->delete();

        // ✅ 2. Delete refresh tokens from DB
        RefreshToken::where('user_id', $user->id)->delete();

         return response()->json([
            'user'=>$user,
            'status'=>'Logged Out Successfully',
         ]);
    }


    public function refreshToken(Request $request){
        $refreshToken = $request->input('refresh_token');

        if (!$refreshToken) {
            return $this->error('Refresh token missing', 401);
        }

        $token = RefreshToken::where('token', hash('sha256', $refreshToken))
            ->where('expires_at', '>', now())
            ->first();

        if (!$token) {
            return $this->error('Invalid or expired refresh token', 401);
        }

        $user = $token->user;
        $newAccessToken = $user->createToken('access-token')->plainTextToken;

        return $this->success([
            'access_token' => $newAccessToken
        ], 'Token refreshed');
    }


    public function forgotPassword(ForgotPasswordRequest $request){
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        $resetLink = url('/reset-password?token=' . $token . '&email=' . $request->email);

        Mail::to($request->email)->send(new ResetPasswordMail($resetLink));

        return $this->success(null, 'Password reset link sent to email');
    }

    public function resetPassword(ResetPasswordRequest $request){
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return $this->error('Invalid or expired reset token', 400);
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return $this->success(null, 'Password reset successful');
    }



}


<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Helpers\ApiSchemaStatic;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(UserRegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'status' => UserStatus::Active,
        ]);
        $data = [
            'token' => $user->createToken('ApiRegister')->plainTextToken,
            'name' => $user->name,
            'email' => $user->email,
        ];

        return ApiSchemaStatic::Schema(201, true, $data, null, 'User registered successfully');
    }

    public function login(UserLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (! $user->isActive()) {
                Auth::logout();

                return ApiSchemaStatic::Schema(403, false, null, 'Account is not active', 'Your account has been suspended or is pending approval.');
            }

            $data = [
                'token' => $user->createToken('ApiLogin')->plainTextToken,
                'name' => $user->name,
                'email' => $user->email,
            ];

            return ApiSchemaStatic::Schema(200, true, $data, null, 'User login successfully');
        } else {
            return ApiSchemaStatic::Schema(401, false, null, 'Email or password not valid', 'please enter vaild email and password');
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ApiSchemaStatic::Schema(200, true, null, null, 'User logout successfully');
    }
}

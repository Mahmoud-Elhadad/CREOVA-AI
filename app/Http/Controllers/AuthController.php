<?php

namespace App\Http\Controllers;

use App\Helpers\ApiSchemaStatic;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(UserRegisterRequest $request){
        $user = User::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "password" => $request->password ,
            "role" => $request->role ,
        ]);
        $data = [
            "token" => $user->createToken("ApiRegister")->plainTextToken ,
            "name" => $user->name ,
            "email" => $user->email
        ];

        return ApiSchemaStatic::Schema(201 , true , $data , null , "User registered successfully");
    }
}

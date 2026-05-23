<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService{

    public static function login(array $data){
        throw new AppException("hello");
        $credentials = [
            "email" => $data["email"],
            "password" => $data["password"]
        ];

        if(!$token = Auth::guard('api')->attempt($credentials)){
            throw new AppException("Invalid credentials" , 401);
        }

        return [
            'user' => Auth::guard('api')->user(),
            'token' => $token,
            'type' => 'bearer',
        ];
    }

    public static function logout(){
        Auth::guard('api')->logout();

        return[
            'message' => "logged out successfully"
        ];
    }

    public static function signup(array $data){
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make(
                $data['password']
            ),
        ]);


        $token = Auth::guard('api')->login($user);

        return [
            'user' => $user,
            'token' => $token,
            'type' => 'bearer',
        ];
    }
}

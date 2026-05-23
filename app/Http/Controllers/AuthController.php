<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;

class AuthController extends Controller{
    private AuthService $_service;

    public function __construct(AuthService $_service) {
        $this->_service = $_service;
    }

    public function login(LoginRequest $request){
        return $this->successResponse(
            $this->_service::login($request->validated())
        );
    }

    public function logout(){
        return $this->successResponse(
            $this->_service::logout()
        );
    }

    public function signup(RegisterRequest $request){
        return $this->successResponse(
            $this->_service::signup($request->validated())
        );
    }
}


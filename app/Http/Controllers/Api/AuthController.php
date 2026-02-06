<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegistrationRequest;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function registration(RegistrationRequest $request){
        User::query()->create($request->validated());
        return response()->json([
            'succes' => true
        ],201);
    }

 public function login(LoginRequest $request)
    {
        if (auth()->attempt($request->validated())) {
            return [
                'token' => auth()->user()->createToken('api')->plainTextToken
            ];
        }

        return response()->json([
            "message" => "Invalid data",
            "errors" => [
                "email" => [
                    'Invalid data'
                ],
            ]
        ], 422);
    }
}

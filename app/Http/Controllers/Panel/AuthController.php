<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AuthRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Form login 
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function login(){
        return view('login');
    }

    /**
     * Post login
     * 
     * @param AuthRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postLogin(AuthRequest $request){
        if(auth()->attempt($request->validated() + ['is_admin' => true])){
            return redirect()->route('admin-panel');
        }

        return redirect()
        ->back()
        ->withInput($request->validated())
        ->withErrors([
            'status' => 'error'
        ]);
    }

    public function logout(){
        auth()->logout();
        return redirect()->route('login');
    }
}

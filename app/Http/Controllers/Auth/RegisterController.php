<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller{

    public function create(){
        return view('auth.register');
    }

    public function store(RegisterRequest $request, RegisterUserAction $action){
        $user = $action->execute($request->toDto());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }
}

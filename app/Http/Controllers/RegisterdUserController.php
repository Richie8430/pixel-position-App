<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\File;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterdUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $userAttributes= $request->validate([
            'name'=>['required'],
            'email'=>['required','email', 'unique:users,email'],
            'password'=>['required', 'confirmed', Password::min(6)]
        ]);

        $employerAttributes= $request->validate([
        'employer'=>['required'],
        'logo'=>['required',File::types(['png','jpg','webp'])]
        ]);

        $user= User::create($userAttributes);

        $logopath= $request->logo->store('logo');

        $user->employer()->create([
            'name'=>$employerAttributes['employer'],
            'logo'=>$logopath,
        ]);

        Auth::login($user);

        return redirect('/');
    }
}

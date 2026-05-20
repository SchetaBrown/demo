<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\User\StoreUserRequest;
use App\Models\Role;
use App\Models\User;
use Auth;
use Exception;

class RegisterController extends Controller
{
    public function create()
    {
        return view('pages.auth.register');
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $role = Role::where('name', 'client')->first();
            $user = User::create([
                'login' => $request->login,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->phone,
                'role_id' => $role->id,
            ]);

            Auth::login($user);

            return redirect()->route('index');
        } catch (Exception $e) {
            return back()->with('error', 'Произошла непредвиденная ошибка, попробуйте позже');
        }
    }
}

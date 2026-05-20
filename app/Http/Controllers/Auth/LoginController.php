<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\User\StoreAuthUserRequest;
use Auth;
use Exception;

class LoginController extends Controller
{
    public function create()
    {
        return view('pages.auth.login');
    }

    public function store(StoreAuthUserRequest $request)
    {
        try {
            if (Auth::attempt($request->only(['email', 'password']))) {
                return redirect()->route('index');
            }

            return back()->with('warning', 'Неверные учетные данные');
        } catch (Exception $e) {
            return back()->with('error', 'Произошла непредвиденная ошибка, попробуйте позже');
        }
    }

    public function destroy()
    {
        Auth::logout();

        return redirect()->route('index')->with('success', 'Выход выполнен');
    }
}

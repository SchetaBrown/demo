@extends('layouts.app-base')
@section('meta-title')
    Вход в систему
@endsection
@section('content')
    <div class="flex items-center justify-center w-full">
        <div class="bg-white rounded-lg p-5 border border-gray-200 max-w-120 w-full">
            <h1 class="text-indigo-600 text-2xl font-semibold text-center mb-1">Добро пожаловать!</h1>
            <p class="text-gray-600 text-center">Введите данные учетной записи</p>
            <form action="{{ route('login.store') }}" class="mt-4 space-y-3" method="POST">
                @csrf
                <div class="flex flex-col gap-0.5">
                    <label for="email" class="text-gray-700">Email</label>
                    <input type="email"
                        class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600" name="email"
                        placeholder="Введите email...">
                    @error('email')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col gap-0.5">
                    <label for="password" class="text-gray-700">Пароль</label>
                    <input type="password"
                        class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600" name="password"
                        placeholder="Введите пароль...">
                    @error('password')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit"
                    class="rounded-md bg-indigo-600 font-medium w-full py-2 text-white cursor-pointer">Войти</button>
            </form>
            <div class="flex justify-center gap-1 mt-2">
                <span class="text-gray-600 text-sm">Нет аккаунта?</span>
                <a href="{{ route('register.create') }}" class="text-indigo-600 text-sm font-medium">Перейти к
                    регистрации</a>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app-base')
@section('meta-title')
    Регистрация в системе
@endsection
@section('content')
    <div class="flex items-center justify-center w-full">
        <div class="bg-white rounded-lg p-5 border border-gray-200 max-w-120 w-full">
            <h1 class="text-indigo-600 text-2xl font-semibold text-center mb-1">Регистрация в системе</h1>
            <p class="text-gray-600 text-center">Заполните необходимые поля</p>
            <form action="{{ route('register.store') }}" class="mt-4 space-y-3" method="POST">
                @csrf
                <div class="flex flex-col gap-0.5">
                    <label for="login" class="text-gray-700">Логин</label>
                    <input type="text"
                        class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600" name="login"
                        placeholder="Введите логин...">
                    @error('login')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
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
                    <label for="phone" class="text-gray-700">Телефон</label>
                    <input type="number"
                        class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600" name="phone"
                        placeholder="Введите номер телефона..." maxlength="11">
                    @error('phone')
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
                <div class="flex flex-col gap-0.5">
                    <label for="password" class="text-gray-700">Повтор пароля</label>
                    <input type="password"
                        class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600"
                        name="password_confirmation" placeholder="Введите пароль...">
                    @error('password')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit"
                    class="rounded-md bg-indigo-600 font-medium w-full py-2 text-white cursor-pointer">Зарегистрироваться</button>
            </form>
            <div class="flex justify-center gap-1 mt-2">
                <span class="text-gray-600 text-sm">Есть аккаунт?</span>
                <a href="{{ route('login.create') }}" class="text-indigo-600 text-sm font-medium">Войти в систему</a>
            </div>
        </div>
    </div>
@endsection

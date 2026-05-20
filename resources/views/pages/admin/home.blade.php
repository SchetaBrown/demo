@extends('layouts.admin')
@section('meta-content')
    Главная
@endsection
@section('content')
    <div class="flex items-center justify-center h-full">
        <h1 class="text-2xl font-semibold">Добро пожаловать, {{ ucfirst(auth()->user()->login) }}!</h1>
    </div>
@endsection

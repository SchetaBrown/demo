@extends('layouts.app-base')
@section('meta-title')
    Все курсы
@endsection
@section('content')
    @if (count($courses) > 0)
        <h1 class="font-semibold text-2xl mb-4">Все курсы</h1>
        <section class="grid grid-cols-3 gap-2">
            @foreach ($courses as $course)
                <div class="bg-white border border-gray-200 rounded-lg p-2">
                    <div
                        class="flex items-center justify-center w-full bg-gray-700 h-60 text-white font-medium mb-2 rounded-md">
                        Изображение
                    </div>
                    <h2 class="text-gray-900 font-medium text-[18px] mb-0.5">{{ $course->name }}</h2>
                    <p class="text-sm text-gray-600 mb-2 line-clamp-1">{{ $course->description }}</p>
                    <div class="flex gap-2 items-center h-12">
                        <div class="flex items-center justify-center px-5 rounded-md bg-green-600 w-fit text-white h-full">
                            {{ $course->price }}Р.
                        </div>
                        <a href="{{ route('courses.create', ['course' => $course->slug]) }}"
                            class="flex items-center justify-center text-white font-medium rounded-md bg-indigo-600 w-full h-full">Перейти
                            к оформлению</a>
                    </div>
                </div>
            @endforeach
        </section>
    @else
        Курсы не найдены
    @endif
@endsection

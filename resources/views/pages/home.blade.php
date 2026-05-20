@extends('layouts.app-base')
@section('meta-title')
    Главная страница
@endsection
@section('content')
    @if (!Auth::check())
        <span class="text-gray-600 text-xl text-center">Войдите в систему для просмотра заявок</span>
    @else
        <div class="flex items-center justify-between">
            <span>Количество заявок: <strong>{{ $application_count }}</strong></span>
            <div class="flex gap-2">
                <a href="{{ route('courses.index') }}"
                    class="flex items-center justify-center px-5 py-2 bg-indigo-600 rounded-md text-white font-semibold">Перейти
                    к курсам</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}"
                        class="px-5 py-2 rounded-md text-indigo-600 font-semibold border-2 border-indigo-600">Админ-панель</a>
                @endif
            </div>
        </div>
        @if (count($applications) > 0)
            <section class="grid grid-cols-3 gap-2">
                @foreach ($applications as $application)
                    <div class="bg-white border border-gray-200 p-4 rounded-lg">
                        <div class="flex items-center justify-center text-white bg-gray-800 w-full h-60 rounded-lg relative">
                            Изображение
                            <span class="absolute top-2 left-2">
                                @switch($application->status)
                                    @case('pending')
                                        <div class="bg-blue-200 text-blue-600 border border-blue-600 py-1 px-3 rounded-md">На
                                            рассмотрении</div>
                                    @break

                                    @case('processing')
                                        <div class="bg-blue-200 text-blue-600 border border-blue-600 py-1 px-3 rounded-md">В
                                            процессе
                                        </div>
                                    @break

                                    @case('completed')
                                        <div class="bg-green-200 text-green-600 border border-green-600 py-1 px-3 rounded-md">
                                            Закончен/Выполнен
                                        </div>
                                    @break

                                    @case('rejected')
                                        <div class="bg-red-200 text-red-600 border border-red-600 py-1 px-3 rounded-md">Отклонен
                                        </div>
                                    @break

                                    @default
                                @endswitch
                            </span>
                        </div>
                        <h2 class="mt-2 font-medium text-gray-800">{{ $application->course->name }}</h2>
                        <p class="text-sm text-gray-600 mt-2 line-clamp-1">{{ $application->course->description }}</p>
                        <div class="grid grid-cols-2 gap-1 mt-2">
                            <div class="px-4 py-1 bg-green-200 border border-green-600 text-green-800 w-full rounded-md">
                                Цена:
                                {{ $application->course->price }}Р.
                            </div>
                            <div class="px-4 py-1 bg-blue-200 border border-blue-600 text-blue-800 w-full rounded-md">
                                Продолжительность: {{ $application->course->duration }}д.
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-1 mt-2">
                            <div class="border border-gray-200 w-full py-2 rounded-md pl-4">Дата начала:
                                {{ $application->date }}</div>
                            <div class="border border-gray-200 w-full py-2 rounded-md pl-4">Способ оплаты:
                                {{ $application->paymentMethod->name }}</div>
                        </div>
                        @if ($application->status === 'pending')
                            <form action="{{ route('application.destroy', ['course' => $application->course->slug]) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full text-white bg-red-600 mt-2 rounded-md py-2 font-medium cursor-pointer">Отменить</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </section>
        @else
            <span class="text-gray-600 text-xl text-center">Заявки не найдены</span>
        @endif
    @endif
@endsection

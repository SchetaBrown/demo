@extends('layouts.app-base')
@section('meta-title')
    Курс - {{ $course->name }}
@endsection
@section('content')
    <div class="flex items-center justify-center w-full">
        <div class="grid grid-cols-2 gap-2">
            <div class="bg-white rounded-lg p-5 border border-gray-200 w-full">
                <div class="flex items-center justify-center text-white font-medium h-60 bg-gray-700 rounded-md w-full">
                    Изображение</div>
                <h2 class="mt-2 font-medium text-gray-800">{{ $course->name }}</h2>
                <p class="text-sm text-gray-600 mt-2">{{ $course->description }}</p>
                <div class="grid grid-cols-2 items-center gap-2 mt-2">
                    <div class="px-4 py-1 bg-green-200 border border-green-600 text-green-800 w-full rounded-md">Цена:
                        {{ $course->price }}Р.
                    </div>
                    <div class="px-4 py-1 bg-blue-200 border border-blue-600 text-blue-800 w-full rounded-md">
                        Продолжительность: {{ $course->duration }}д.
                    </div>
                </div>
                <form action="{{ route('application.store', ['course' => $course->slug]) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-2 gap-2 mt-4">
                        <div class="flex flex-col gap-1">
                            <label for="date" class="text-gray-700">Дата начала</label>
                            <input type="date" name="date"
                                class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600">
                            @error('date')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1">
                            <label for="date" class="text-gray-700">Способ оплаты</label>
                            <select name="payment_method_id"
                                class="w-full pl-4 py-2 rounded-md border border-gray-200 active:border-indigo-600">
                                <option value="#">Выберите способ оплаты</option>
                                @foreach ($methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                            @error('payment_method_id')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button type="submit"
                        class="text-white rounded-md bg-indigo-600 mt-2 w-full py-2 cursor-pointer font-medium">Оформить
                        заявку</button>
                </form>
            </div>
            <div class="bg-white border border-gray-200 rounded-md p-4 w-full">
                <h1 class="font-medium">Отзывы пользователей</h1>
                <form action="{{ route('review.store', ['course' => $course->slug]) }}" method="POST" class="my-3">
                    @csrf
                    <textarea name="text" class="border border-gray-200 rounded-md p-3 w-full"
                        placeholder="Введите сообщение для отзыва..."></textarea>
                    <button class="px-5 py-2 rounded-md text-white bg-indigo-600 cursor-pointer">Опубликовать</button>
                    @error('text')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </form>
                @if (count($reviews) > 0)
                    <div class="p-2 w-full space-y-2">
                        @foreach ($reviews as $review)
                            <div class="border border-gray-200 p-3 rounded-md">
                                <h3 class="font-medium">{{ $review->user->login }}</h3>
                                <p class="text-gray-600 mt-1 break-words whitespace-normal">{{ $review->text }}</p>
                                @if ($review->user_id === auth()->id())
                                    <div class="flex justify-end">
                                        <form
                                            action="{{ route('review.destroy', ['review' => $review, 'course' => $review->course->slug]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-600 text-white px-5 rounded-md font-medium cursor-pointer py-1">Удалить</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <span class="flex justify-center text-gray-700">Отзывы не найдены</span>
                @endif
            </div>
        </div>
    </div>
@endsection

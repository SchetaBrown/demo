@extends('layouts.admin')
@section('meta-content')
    Заявки пользователей
@endsection
@section('content')
    @include('components.flash-message')
    <div class="bg-white rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h1 class="text-base font-medium text-gray-800">Заявки пользователей</h1>
        </div>

        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Пользователь</th>
                    <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Курс</th>
                    <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($applications as $application)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm text-gray-700">{{ $application->user->login ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $application->course->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500">
                            <form action="{{ route('admin.applications.update', ['application' => $application]) }}"
                                method="POST" id="form_{{ $application->id }}">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                    onchange="document.querySelector('#form_{{ $application->id }}').submit()"
                                    class="w-full pl-4 py-2 rounded-md border border-gray-200 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 outline-none transition">
                                    <option value="">Все статусы</option>
                                    @foreach ($statuses as $key => $value)
                                        <option @selected($application->status === $key) value="{{ $key }}"
                                            {{ request('status') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-400">
                            Заявок нет
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

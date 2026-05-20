<header class="bg-white flex items-center justify-between px-10 py-4 mb-6">
    <a href="{{ route('index') }}" class="flex gap-2 items-center">
        <div class="size-12 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-semibold text-xl">
            C
        </div>
        <span class="text-indigo-600 font-semibold text-xl">
            Course
        </span>
    </a>
    <div class="flex items-center gap-2 h-10">
        @if (!Auth::check())
            <a href="{{ route('register.create') }}"
                class="flex items-center justify-center px-5 rounded-md bg-indigo-600 text-white h-full font-medium">Регистрация</a>
            <a href="{{ route('login.create') }}"
                class="flex items-center justify-center border-2 border-indigo-600 px-5 h-full rounded-md text-indigo-600 font-medium">Вход
                в систему</a>
        @else
            <form action="{{ route('login.destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-white font-medium bg-red-600 rounded-md px-5 py-2 cursor-pointer">Выйти</button>
            </form>
        @endif
    </div>
</header>

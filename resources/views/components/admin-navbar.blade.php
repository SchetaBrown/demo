<aside class="bg-white p-4 border-r border-r-gray-200 max-w-80 w-full">
    <div class="flex flex-col justify-between h-full">
        <div class="flex flex-col gap-2">
            <a href="{{ route('admin.index') }}"
                class="flex items-center justify-center text-[18px] font-medium text-gray-600 hover:text-indigo-600 hover:bg-gray-100 py-2 rounded-md transition-all">Главная</a>
            <a href="{{ route('admin.applications.index') }}"
                class="flex items-center justify-center text-[18px] font-medium text-gray-600 hover:text-indigo-600 hover:bg-gray-100 py-2 rounded-md transition-all">Заявки
                пользователи</a>
        </div>
        <div class="flex flex-col gap-2">
            <a href="{{ route('index') }}"
                class="flex items-center justify-center w-full bg-indigo-600 py-2 rounded-md text-white font-medium">На
                главную</a>
            <form action="{{ route('login.destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full bg-red-600 py-2 rounded-md text-white font-medium cursor-pointer">Выйти</button>
            </form>
        </div>
    </div>
</aside>

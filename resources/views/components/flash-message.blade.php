@if (session('success'))
    <div class="w-full mb-4">
        <div class="w-full bg-green-200 border border-green-600 text-green-600 pl-4 rounded-md py-2 flex items-center">
            {{ session('success') }}
        </div>
    </div>
@elseif (session('warning'))
    <div class="w-full mb-4">
        <div
            class="w-full bg-orange-200 border border-orange-600 text-orange-600 pl-4 rounded-md py-2 flex items-center">
            {{ session('warning') }}
        </div>
    </div>
@elseif (session('error'))
    <div class="w-full mb-4">

        <div class="w-full bg-red-200 border border-red-600 text-red-600 pl-4 rounded-md py-2 flex items-center">
            {{ session('error') }}
        </div>
    </div>
@elseif (session('info'))
    <div class="w-full mb-4">
        <div class="w-full bg-blue-200 border border-blue-600 text-blue-600 pl-4 rounded-md py-2 flex items-center">
            {{ session('info') }}
        </div>
    </div>
@endif

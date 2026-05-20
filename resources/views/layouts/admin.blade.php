<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Админ-панель @yield('meta-content')</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 min-h-screen">
    <main class="h-screen flex justify-start">
        @include('components.admin-navbar')
        <div class="p-8 flex-1">
            @yield('content')
        </div>
    </main>
</body>

</html>

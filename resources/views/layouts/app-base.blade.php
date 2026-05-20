<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('meta-title')</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 min-h-screen flex flex-col justify-between">
    @include('components.partials.header')
    <main class="mx-auto flex-1 container">
        @include('components.flash-message')
        @yield('content')
    </main>
    @include('components.partials.footer')
</body>

</html>

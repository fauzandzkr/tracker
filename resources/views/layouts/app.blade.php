<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracker by KAI</title>
    <link rel="icon" href="{{ asset('build/assets/img/favicon.svg') }}" type="image/svg+xml">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
</head>
<body class="bg-[#F3F5F7]">
    <div class="flex flex-col md:flex-row min-h-screen">
        <aside class=" w-full md:w-64 flex-shrink-0 p-4 bg-white rounded-r-2xl">
            @include('partials.sidebar')
        </aside>

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
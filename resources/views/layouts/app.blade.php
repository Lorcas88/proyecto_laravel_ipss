<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Aplicación')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased text-gray-900 dark:text-white">
    <main>
        <div class="w-full max-w-7xl mx-auto p-6 lg:p-8">
            <!-- <h1 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white text-center">@yield('header', 'Página')</h1> -->
            
            {{-- Aquí va el contenido específico de cada vista --}}
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'Login')
<!-- @section('header', 'Iniciar Sesión') -->

@section('content')
<div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
    <a href="{{ route('home') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500">Inicio</a>
    <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500">Registro</a>
</div>

<div 
    class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-linear-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline-2 focus:outline-red-500 max-w-md mx-auto"
>
    <div class="w-full">
        <h1 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white text-center">Iniciar Sesión</h1>
        <form action="/login" method="POST" class="space-y-6" novalidate>
            @csrf

            <!-- Email -->
            <div class="group">
                <label for="email" class="mb-1 mt-4">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                <!-- @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror -->
            </div>

            <!-- Password -->
            <div class="group">
                <label for="password" class="mb-1 mt-4">Contraseña</label>
                <input type="password" id="password" name="password" required>
                <!-- @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror -->
            </div>

            <!-- Remember -->
            <div class="flex gap-2">
                <label for="remember" class="order-2 text-sm text-gray-700 dark:text-gray-300">Recordarme</label>
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="order-1 h-4 w-4 mt-0.5">
            </div>

            @if ($errors->any())
            <div class="bg-red-300 border border-red-500 rounded-lg p-2">
                <ul class="text-red-700 text-sm text-center space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- Botones -->
            <div class="flex justify-center gap-4 pt-4">
                <button type="submit" class="primary-button w-36 text-center">Entrar</button>

                <a href="/" class="secondary-button w-36 text-center">Cancelar</a>
            </div>

            <div class="text-center text-sm text-gray-600 dark:text-gray-400 mt-4">
                <a href="/password/reset" class="hover:underline">¿Olvidaste tu contraseña?</a>
            </div>
        </form>
    </div>
</div>
@endsection

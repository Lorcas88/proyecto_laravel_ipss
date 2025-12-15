@extends('layouts.app')

@section('title', 'Verificación de Email')

@section('content')
@if (Route::has('login'))
    <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500 cursor-pointer">Cerrar sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-red-500">Iniciar sesión</a>
        @endauth
    </div>
@endif   
<div
    class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-linear-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline-2 focus:outline-red-500 max-w-md mx-auto"
>
    <div id="status" class="w-full">
        <h1 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white text-center">Verifica tu correo electrónico</h1>

        <!-- Contenedor para el contenido que se puede actualizar -->
        <div id="status-content">
            <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                Gracias por registrarte. Hemos enviado un correo a <strong>{{ $email }}</strong> con un enlace de verificación.
            </p>

            <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                Antes de continuar, revisa tu correo y haz clic en el enlace de verificación que te hemos enviado. Si no lo recibiste, puedes solicitar otro enlace abajo.
            </p>

            @if (session('status') == 'verification-link-sent')
                <p class="mt-4 text-sm text-green-600">Se ha enviado un nuevo enlace de verificación a tu dirección de correo.</p>
            @endif

            <div class="mt-6">
                <div class="flex justify-center gap-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="primary-button">Reenviar enlace</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function checkEmailVerified() {
        const token = "{{ session('jwt_token') }}";
        
        try {
            const res = await fetch("{{ route('check-email-verified') }}", {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                },
                credentials: 'include'
            });
            
            const data = await res.json();
            if (data.verified) {
                const contentDiv = document.getElementById('status-content');

                // Limpiar todo el contenido actual
                contentDiv.innerHTML = '';

                const p = document.createElement('p');
                p.className = "mt-4 text-sm text-gray-600 dark:text-gray-400 text-center";
                p.textContent = "Email verificado, redirigiendo...";

                contentDiv.appendChild(p);
                
                // Redirigir a proyectos después de un pequeño delay
                setTimeout(() => {
                    window.location.href = "/proyectos";
                }, 1500);
            }
        } catch (err) {
            console.error(err);
        }
    }
    setInterval(checkEmailVerified, 10000);
</script>
@endpush

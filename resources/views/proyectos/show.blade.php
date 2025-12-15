@extends('layouts.app')

@section('title', 'Detalle del Proyecto')
@section('header', 'Detalle del Proyecto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <!-- Tarjeta principal -->
    <div class="bg-white dark:bg-[#1c1c1c] shadow-lg rounded-2xl p-8 border border-red-600 transition-all hover:shadow-red-400/30">
        <h2 class="text-2xl font-bold text-red-600 mb-6 text-center">{{ $proyecto->nombre }}</h2>

        <div class="space-y-4 text-lg">
            <p>
                <strong class="text-gray-700 dark:text-gray-300">Estado:</strong>
                <span class="@if($proyecto->estado === 0) text-yellow-500
                             @elseif($proyecto->estado === 1) text-blue-500
                             @else text-green-500 @endif font-semibold">
                    @if($proyecto->estado === 0)
                        Pendiente
                    @elseif($proyecto->estado === 1)
                        En Progreso
                    @else
                        Completado
                    @endif
                </span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Responsable:</strong>
                <span class="font-medium">{{ $proyecto->responsable ?? 'No asignado' }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Fecha de Inicio:</strong>
                <span>{{ $proyecto->fecha_inicio ? date('d/m/Y', strtotime($proyecto->fecha_inicio)) : 'Sin fecha' }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Monto:</strong>
                <span class="text-green-600 dark:text-green-400 font-semibold">${{ number_format($proyecto->monto, 0, ',', '.') }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Monto UF:</strong>
                <span class="text-green-600 dark:text-green-400 font-semibold">${{ number_format($proyecto->monto / $valorUf, 2, ',', '.') }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Creado por:</strong>
                <span class="font-medium">{{ $proyecto->creator->name }}</span>
            </p>
        </div>

        <!-- Botón volver -->
        <div class="mt-8 text-center">
            <a href="/proyectos"
               class="primary-button">
                Volver a la lista
            </a>
        </div>
    </div>
</div>
@endsection

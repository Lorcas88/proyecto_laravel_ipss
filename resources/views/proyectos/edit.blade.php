@extends('layouts.app')

@section('title', 'Editar Proyecto')
@section('header', 'Editar Proyecto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <!-- Tarjeta principal -->
    <div class="bg-white dark:bg-[#1c1c1c] shadow-lg rounded-2xl p-8 border border-red-600 transition-all hover:shadow-red-400/30">

        <form action="/proyectos/{{ $proyecto->id }}" method="POST" class="space-y-5" novalidate>
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                    value="{{ old('nombre', $proyecto->nombre) }}"
                    required>
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="responsable" class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Responsable</label>
                <input type="text" id="responsable" name="responsable"
                    value="{{ old('responsable', $proyecto->responsable) }}">
            </div>

            <div>
                <label for="fecha_inicio" class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Fecha de Inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio"
                    value="{{ old('fecha_inicio', $proyecto->fecha_inicio) }}">
            </div>

            <div>
                <label for="estado" class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="0" {{ old('estado', $proyecto->estado) == 0 ? 'selected' : '' }}>Pendiente</option>
                    <option value="1" {{ old('estado', $proyecto->estado) == 1 ? 'selected' : '' }}>En Progreso</option>
                    <option value="2" {{ old('estado', $proyecto->estado) == 2 ? 'selected' : '' }}>Completado</option>
                </select>
            </div>

            <div>
                <label for="monto" class="block text-sm font-semibold mb-1 text-gray-700 dark:text-gray-300">Monto</label>
                <input type="number" id="monto" name="monto"
                    value="{{ old('monto', $proyecto->monto) }}"
                    required>
                @error('monto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-center gap-4 pt-4">
                <button type="submit"
                    class="primary-button">
                    Actualizar
                </button>
                <a href="/proyectos"
                    class="secondary-button">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Crear Proyecto')
@section('header', 'Crear Proyecto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="bg-white dark:bg-[#1c1c1c] shadow-lg rounded-2xl p-8 border border-red-600 transition-all hover:shadow-red-400/30">
        <h2 class="text-3xl font-bold text-red-600 mb-6 text-center">Nuevo Proyecto</h2>

        <form action="/proyectos" method="POST" class="space-y-6" novalidate>
            @csrf

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Nombre del Proyecto
                </label>
                <input type="text" id="nombre" name="nombre"
                    value="{{ old('nombre') }}"
                    required>
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Responsable -->
            <div>
                <label for="responsable" class="block text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Responsable
                </label>
                <input type="text" id="responsable" name="responsable"
                    value="{{ old('responsable') }}">
            </div>

            <!-- Fecha de Inicio -->
            <div>
                <label for="fecha_inicio" class="block text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Fecha de Inicio
                </label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="text-gray-700 dark:text-gray-300"
                    value="{{ old('fecha_inicio') }}">
            </div>

            <!-- Estado -->
            <div class="text-gray-700 dark:text-gray-300">
                <label for="estado" class="block text-lg font-semibold mb-1">
                    Estado
                </label>
                <select id="estado" name="estado" class="" required>
                    <option value="0" {{ old('estado') == 0 ? 'selected' : '' }}>Pendiente</option>
                    <option value="1" {{ old('estado') == 1 ? 'selected' : '' }}>En Progreso</option>
                    <option value="2" {{ old('estado') == 2 ? 'selected' : '' }}>Completado</option>
                </select>
            </div>

            <!-- Monto -->
            <div>
                <label for="monto" class="block text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Monto
                </label>
                <input type="number" id="monto" name="monto"
                    value="{{ old('monto') }}"
                    required
                    class="w-full border border-gray-300 dark:border-gray-700 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-600 bg-gray-50 dark:bg-[#222] text-gray-900 dark:text-gray-100">
                @error('monto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex justify-center gap-4 pt-4">
                <button type="submit"
                    class="primary-button">
                    Guardar Proyecto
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

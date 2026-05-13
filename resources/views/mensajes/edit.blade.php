@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center mb-6">Editar Mensaje</h1>

    <form method="POST" action="{{ route('mensajes.update', $mensaje->id) }}" class="max-w-lg mx-auto">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700">Nombre</label>
            <input type="text" name="nombre" value="{{ $mensaje->nombre }}"
                   class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Apellido</label>
            <input type="text" name="apellido" value="{{ $mensaje->apellido }}"
                   class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Correo</label>
            <input type="email" name="correo" value="{{ $mensaje->correo }}"
                   class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Mensaje</label>
            <textarea name="mensaje" class="w-full border rounded p-2" rows="4" required>{{ $mensaje->mensaje }}</textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">
            Actualizar
        </button>
        <a href="{{ route('mensajes') }}" class="ml-4 text-gray-600">Cancelar</a>
    </form>
</div>
@endsection
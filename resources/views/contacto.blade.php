@extends('layout.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl overflow-hidden">
        
        <div class="bg-blue-600 text-white text-center py-8 px-6">
            <h1 class="text-3xl font-bold">Contáctanos</h1>
            <p class="mt-2 text-blue-100">
                ¿Tienes dudas sobre alguna universidad o carrera? Déjanos tu pregunta.
            </p>
        </div>

        <div class="p-8">
            <form action="{{ route('contacto.envia') }}" method="POST">
    @csrf  
                
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Nombre completo
                    </label>
                    <input type="text" name="nombre_completo" placeholder="Ej. Juan Pérez López" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Correo electrónico
                    </label>
                    <input type="email" name="correo" placeholder="ejemplo@correo.com" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Teléfono
                    </label>
                    <input type="tel" name="telefono" placeholder="Ej. 9211234567" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Pregunta
                    </label>
                    <textarea name="pregunta" rows="5" placeholder="Escribe tu duda aquí..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-md">
                        Enviar pregunta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
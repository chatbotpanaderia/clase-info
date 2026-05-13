@extends('layout.app')

@section('content')

@php
use Illuminate\Support\Facades\Storage;
@endphp

<!-- Sección de foto principal -->
<section class="w-screen relative left-1/2 -translate-x-1/2">
    
    <img src="{{ asset('universidad.jpg') }}" 
         alt="Carrera"  
         class="w-full h-[400px] object-cover">

    <!-- Capa oscura -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Texto sobre imagen -->
    <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center">
        
        <h1 class="text-4xl md:text-5xl font-bold">
            Encuentra tu carrera ideal
        </h1>

        <p class="text-lg md:text-xl max-w-2xl">
            Explora las mejores opciones académicas y descubre tu futuro profesional
        </p>

    </div>
</section>

<!-- Sección de título y párrafo -->
<section class="pt-20">
    
    <h1 class="text-3xl font-bold text-center mb-10">
        Carreras destacadas
    </h1>

    <p class="pb-4 text-gray-900 leading-relaxed">
        Esta página web tiene como objetivo brindar información clara, organizada y acceso a datos relevantes sobre carreras y opciones educativas disponibles.
    </p>

    <p class="pb-4 text-gray-900 leading-relaxed">
        A través de esta plataforma, los estudiantes podrán explorar distintas instituciones, conocer características generales de cada una y comparar alternativas que se ajusten a sus intereses y metas personales. La intención es ofrecer una herramienta informativa que ayude a tomar decisiones más seguras y fundamentadas sobre su formación profesional.
    </p>

</section>

<!-- Sección de carreras -->
<section class="w-full pt-10 grid grid-cols-1 md:grid-cols-2 gap-8">

    @foreach($carreras as $carrera)

    <!-- Card -->
    <div class="bg-white rounded-lg shadow pb-5">

        <img src="{{ Storage::url($carrera->imagen) }}"
             alt="{{ $carrera->nombre }}"
             class="w-full object-cover h-50">

        <h3 class="text-lg font-semibold text-center mt-4">
            {{ $carrera->nombre }}
        </h3>

        <!-- Botón mostrar detalles -->
        <a href="{{ route('carreras.show', $carrera) }}"
           class="block w-full text-center bg-indigo-800 text-white py-2 rounded-lg hover:bg-indigo-700 transition mt-4">

            Más detalles

        </a>

    </div>

    @endforeach

</section>

@endsection

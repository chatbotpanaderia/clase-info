@extends('layout.app')

@section('content')

<!-- Sección de foto principal -->
<section class="w-full relative">
    <img src="{{ asset('universidad.png') }}" alt="universidad" class="w-full h-[400px] object-cover">

    <div class="absolute inset-0 bg-black/50"></div>

    <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center">
        <h1 class="text-4xl md:text-5xl font-bold">
            Encuentra tu universidad ideal
        </h1>

        <p class="text-lg md:text-xl max-w-2xl">
            Explora las mejores opciones académicas y descubre tu futuro profesional
        </p>
    </div>
</section>

<!-- Sección de título y párrafo -->
<section class="py-10">
    <h1 class="text-3xl font-bold text-center">
        Universidades Destacadas
    </h1>

    <p class="mt-4 text-center max-w-4xl mx-auto">
        Esta página web tiene como objetivo principal brindar información clara, organizada y accesible a estudiantes preuniversitarios que se encuentran en el proceso de elegir su futuro académico.
    </p>

    <p class="mt-4 text-center max-w-4xl mx-auto">
        A través de esta plataforma, los estudiantes podrán explorar distintas instituciones, conocer características generales de cada una y comparar alternativas que se ajusten a sus intereses y metas personales.
    </p>
</section>

<!-- Sección de universidades -->
<section class="w-full pt-10 grid grid-cols-1 md:grid-cols-2 gap-8">

    @foreach($universidades as $universidad)

    <div class="bg-white rounded-lg shadow p-4">
        <img src="{{ Storage::url($universidad->imagen) }}"
             alt="{{ $universidad->nombre }}"
             class="w-full object-cover h-50 rounded">

        <h3 class="text-lg font-semibold text-center mt-4">
            {{ $universidad->nombre }}
        </h3>

        <!-- Botón para mostrar detalles -->
        <a href="{{ route('universidades.show', $universidad) }}"
           class="block w-full text-center bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition mt-4">
            Más detalles
        </a>
    </div>

    @endforeach

</section>

@endsection
   
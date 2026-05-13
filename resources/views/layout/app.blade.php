    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <title>Plataforma universitaria - Leobardo</title>
    </head>
    <body class="bg-green-50 text-gray-800 flex flex-col min-h-screen">

       <header class="bg-emerald-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        
        <div class="flex items-center gap-3">
            <img src="{{ asset('Logo.png') }}" alt="logo" width="200" class="h-10 w-10 object-contain">

            <h1 class="text-xl font-bold text-indigo-700">
                Uniweb - Leobardo
            </h1>
        </div>

        <nav class="flex gap-6">

            <a href="{{ url('/') }}" class="text-gray-600 hover:text-indigo-600">
                Inicio
            </a>

            <a href="{{ url('/universidades') }}" class="text-gray-600 hover:text-indigo-600">
                Universidades
            </a>

            <a href="#" class="text-gray-600 hover:text-indigo-600">
                Carreras
            </a>

            <a href="#" class="text-gray-600 hover:text-indigo-600">
                Preguntas Frecuentes
            </a>

            <a href="{{ url('/contacto') }}" class="text-gray-600 hover:text-indigo-600">
                Contacto
            </a>

        </nav>

    </div>
</header>

        <main class="flex-1">
            <div class="max-w-4xl mx-auto px-6 py-10">
                @yield('content')
            </div>
        </main>

        <footer class="bg-sky-200 text-white-300">
            <div class="max-w-7xl mx-auto px-6 py-6 text-sm text-center space-y-1">
                <p><strong>Nombre:</strong> Leobardo Bernal</p>
                <p><strong>Grupo:</strong> 6ºB</p>
                <p><strong>Núm de lista:</strong> 02</p>
                <p><strong>Materia:</strong> Páginas Web</p>
            </div>
        </footer>

    </body>
    </html>
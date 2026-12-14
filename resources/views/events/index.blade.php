<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vibra Cádiz — Eventos y Cultura en la Provincia de Cádiz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="{{ route('events.index') }}" class="text-xl font-bold text-indigo-600">Vibra Cádiz</a>
            <div class="space-x-4 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600">Mi Panel</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.events.index') }}" class="text-indigo-600 hover:underline">Gestionar Eventos</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="bg-indigo-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl sm:text-4xl font-extrabold">Descubre qué hacer en Cádiz</h1>
            <p class="mt-2 text-indigo-100">Conciertos, carnaval, teatro, gastronomía y deporte en toda la provincia.</p>

            <form method="GET" action="{{ route('events.index') }}" class="mt-6 max-w-3xl mx-auto flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por evento, municipio o recinto..." class="flex-1 rounded-md text-gray-900 border-0 px-4 py-2">
                <select name="category" class="rounded-md text-gray-900 border-0 px-4 py-2">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-2 bg-gray-900 text-white font-semibold rounded-md hover:bg-gray-800">Filtrar</button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($events as $event)
                <article class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col justify-between border hover:shadow-md transition">
                    <div>
                        <div class="h-48 bg-gray-200 relative">
                            @if($event->image_path)
                                <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Sin cartel</div>
                            @endif
                            <span class="absolute top-3 left-3 bg-indigo-600 text-white text-xs font-semibold px-2.5 py-1 rounded">
                                {{ $event->category->name }}
                            </span>
                        </div>

                        <div class="p-5">
                            <p class="text-xs text-gray-500 font-medium">
                                {{ $event->event_date->format('d/m/Y · H:i') }} — {{ $event->municipality }}
                            </p>
                            <h2 class="mt-1 text-lg font-bold text-gray-900">{{ $event->title }}</h2>
                            <p class="mt-1 text-sm text-gray-600">{{ $event->venue }}</p>
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-gray-50 border-t flex justify-between items-center">
                        <span class="font-bold text-gray-900">
                            {{ $event->price > 0 ? number_format($event->price, 2) . ' €' : 'Gratis' }}
                        </span>
                        <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                            Ver detalles →
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-lg border text-gray-500">
                    No se encontraron eventos con esos criterios.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $events->links() }}
        </div>
    </main>
</body>
</html>
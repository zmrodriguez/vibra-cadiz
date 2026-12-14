<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} — Vibra Cádiz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="{{ route('events.index') }}" class="text-xl font-bold text-indigo-600">Vibra Cádiz</a>
            <a href="{{ route('events.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">← Volver al catálogo</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden border">
            @if($event->image_path)
                <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->title }}" class="w-full h-80 object-cover">
            @endif

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $event->category->name }}
                    </span>
                    <span class="text-sm text-gray-500">
                        {{ $event->event_date->format('d/m/Y \a \l\a\s H:i') }}
                    </span>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold text-gray-900">{{ $event->title }}</h1>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg border text-sm">
                    <div>
                        <span class="block text-gray-500">Municipio</span>
                        <span class="font-semibold">{{ $event->municipality }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Recinto</span>
                        <span class="font-semibold">{{ $event->venue }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500">Aforo / Precio</span>
                        <span class="font-semibold">
                            {{ $event->capacity }} plazas · {{ $event->price > 0 ? number_format($event->price, 2) . ' €' : 'Gratis' }}
                        </span>
                    </div>
                </div>

                <div class="mt-6">
                    <h2 class="text-lg font-bold text-gray-900">Descripción</h2>
                    <p class="mt-2 text-gray-700 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                </div>

                <div class="mt-8 pt-6 border-t flex flex-col sm:flex-row items-center justify-between gap-4">
                    @if($event->is_external)
                        <div class="text-sm text-amber-700 bg-amber-50 px-4 py-2 rounded border border-amber-200">
                            Este evento gestiona sus entradas en una plataforma externa.
                        </div>
                        <a href="{{ $event->external_url }}" target="_blank" rel="noopener noreferrer" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Comprar en web externa ↗
                        </a>
                    @else
                        <div class="text-sm text-gray-600">
                            Venta oficial gestionada en <strong>Vibra Cádiz</strong>.
                        </div>
                        @auth
                            <span class="px-6 py-3 bg-gray-800 text-white font-semibold rounded-md">
                                Reserva disponible próximamente (v2)
                            </span>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                                Inicia sesión para reservar
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html>
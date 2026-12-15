<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis Entradas — Vibra Cádiz</h2>
            <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">
                Explorar más eventos →
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse($tickets as $ticket)
                <div class="bg-white shadow-sm rounded-lg p-6 border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-gray-900 text-white">
                                {{ $ticket->ticket_code }}
                            </span>
                            @if($ticket->status === 'confirmed')
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Confirmada</span>
                            @else
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-800">Cancelada</span>
                            @endif
                        </div>

                        <h3 class="mt-2 text-lg font-bold text-gray-900">
                            <a href="{{ route('events.show', $ticket->event) }}" class="hover:text-indigo-600">
                                {{ $ticket->event->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600">
                            {{ $ticket->event->event_date->format('d/m/Y · H:i') }} — {{ $ticket->event->venue }} ({{ $ticket->event->municipality }})
                        </p>
                        <p class="mt-1 text-sm font-medium text-gray-800">
                            Cantidad: {{ $ticket->quantity }} {{ $ticket->quantity === 1 ? 'entrada' : 'entradas' }} · Total: {{ number_format($ticket->total_price, 2) }} €
                        </p>
                    </div>

                    @if($ticket->status === 'confirmed' && !$ticket->event->event_date->isPast())
                        <form action="{{ route('tickets.cancel', $ticket) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta reserva?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-700 border border-red-200 text-sm font-medium rounded-md hover:bg-red-100">
                                Cancelar reserva
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-lg p-8 text-center text-gray-500 border">
                    Aún no has reservado entradas para ningún evento.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tickets->links() }}
        </div>
    </div>
</x-app-layout>
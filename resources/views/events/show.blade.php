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
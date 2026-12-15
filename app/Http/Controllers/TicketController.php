<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->tickets()
            ->with('event.category')
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function store(Request $request, Event $event)
    {
        if ($event->is_external) {
            return back()->with('error', 'Este evento gestiona sus entradas en una plataforma externa.');
        }

        if ($event->event_date->isPast()) {
            return back()->with('error', 'Este evento ya ha finalizado.');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $quantity = (int) $validated['quantity'];

        try {
            DB::transaction(function () use ($event, $quantity) {
                $lockedEvent = Event::where('id', $event->id)->lockForUpdate()->first();

                if ($lockedEvent->available_seats < $quantity) {
                    throw new \Exception('No hay suficientes plazas disponibles para esa cantidad.');
                }

                Ticket::create([
                    'user_id' => auth()->id(),
                    'event_id' => $lockedEvent->id,
                    'quantity' => $quantity,
                    'total_price' => $lockedEvent->price * $quantity,
                    'ticket_code' => 'VC-' . strtoupper(Str::random(6)),
                    'status' => 'confirmed',
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.index')
            ->with('success', '¡Reserva confirmada! Aquí tienes tus entradas.');
    }

    public function cancel(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        if ($ticket->status === 'cancelled') {
            return back()->with('error', 'Esta reserva ya estaba cancelada.');
        }

        if ($ticket->event->event_date->isPast()) {
            return back()->with('error', 'No se puede cancelar una entrada de un evento pasado.');
        }

        $ticket->update(['status' => 'cancelled']);

        return back()->with('success', 'Reserva cancelada y plazas liberadas.');
    }
}
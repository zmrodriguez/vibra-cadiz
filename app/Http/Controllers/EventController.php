<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('category')->orderBy('event_date', 'asc');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('municipality', 'ilike', "%{$search}%")
                  ->orWhere('venue', 'ilike', "%{$search}%");
            });
        }

        $events = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('events.index', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        $event->load('category');
        return view('events.show', compact('event'));
    }
}
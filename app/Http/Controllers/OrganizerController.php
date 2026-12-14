<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    public function dashboard(Request $request): View
    {
        $events = $request->user()->events()->with('ticketTypes')->latest()->get();

        return view('organizer.dashboard', compact('events'));
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'organizer', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:100'],
            'venue' => ['required', 'string', 'max:180'],
            'starts_at' => ['required', 'date', 'after:now'],
            'description' => ['required', 'string', 'max:5000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'tickets' => ['required', 'array', 'min:1', 'max:4'],
            'tickets.*.name' => ['required', 'string', 'max:80'],
            'tickets.*.price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'tickets.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $posterPath = $request->hasFile('poster')
            ? $request->file('poster')->store('event-posters', 'public')
            : null;

        DB::transaction(function () use ($request, $data, $posterPath): void {
            $event = $request->user()->events()->create([
                'title' => $data['title'],
                'category' => $data['category'],
                'city' => $data['city'],
                'venue' => $data['venue'],
                'starts_at' => $data['starts_at'],
                'description' => $data['description'],
                'poster_path' => $posterPath,
                'status' => 'pending',
            ]);

            $event->ticketTypes()->createMany($data['tickets']);
        });

        return redirect()->route('organizer.dashboard')->with('success', 'Événement envoyé à l’administration pour validation.');
    }
}

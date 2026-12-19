<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless((bool) $request->user()?->is_admin, 403);
    }

    public function dashboard(Request $request): View
    {
        $this->ensureAdmin($request);
        $events = Event::with(['organizer', 'ticketTypes'])->latest()->get();
        return view('admin.dashboard', compact('events'));
    }

    public function approve(Request $request, Event $event): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_unless($event->status === 'pending', 404);
        $event->update(['status' => 'approved']);
        return back()->with('success', 'Événement approuvé et publié.');
    }

    public function reject(Request $request, Event $event): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_unless($event->status === 'pending', 404);
        $event->update(['status' => 'rejected']);
        return back()->with('success', 'Événement refusé.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $this->ensureAdmin($request);

        if (Booking::where('event_id', $event->id)->exists()) {
            return back()->with('error', 'Cet événement a déjà des réservations ; il ne peut pas être supprimé.');
        }

        $posterPath = $event->poster_path;
        $event->delete();

        if ($posterPath) {
            Storage::disk('public')->delete($posterPath);
        }

        return back()->with('success', 'Événement supprimé.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketController extends Controller
{
    private function ensureStaff(Request $request): void
    {
        abort_unless($request->user()->is_admin || $request->user()->role === 'organizer', 403);
    }

    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()->with(['event', 'ticketType', 'tickets'])->where('status', 'paid')->latest()->get();
        return view('tickets.index', compact('bookings'));
    }

    public function qr(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->booking->user_id === $request->user()->id && $ticket->booking->status === 'paid', 404);
        $renderer = new ImageRenderer(new RendererStyle(280, 10), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($ticket->token);
        return response($svg, 200, ['Content-Type' => 'image/svg+xml', 'Cache-Control' => 'private, no-store']);
    }

    public function scanner(Request $request): View
    {
        $this->ensureStaff($request);
        return view('tickets.scanner');
    }

    public function validateScan(Request $request): View
    {
        $this->ensureStaff($request);
        $data = $request->validate(['token' => ['required', 'uuid']]);

        $result = DB::transaction(function () use ($request, $data) {
            $ticket = Ticket::where('token', $data['token'])->lockForUpdate()->first();
            if (! $ticket) return ['ok' => false, 'message' => 'Billet invalide ou introuvable.'];

            $ticket->load('booking.event.organizer', 'booking.ticketType');
            $booking = $ticket->booking;
            if (! $request->user()->is_admin && $booking->event->organizer_id !== $request->user()->id) {
                return ['ok' => false, 'message' => 'Ce billet ne correspond pas à vos événements.'];
            }
            if ($booking->status !== 'paid') return ['ok' => false, 'message' => 'Le paiement de ce billet n’est pas confirmé.'];
            if ($ticket->used_at) return ['ok' => false, 'message' => 'Billet déjà utilisé le '.$ticket->used_at->format('d/m/Y à H:i').'.', 'ticket' => $ticket];

            $ticket->update(['used_at' => now()]);
            return ['ok' => true, 'message' => 'Billet valide. Entrée autorisée.', 'ticket' => $ticket];
        });

        return view('tickets.scanner', compact('result'));
    }
}

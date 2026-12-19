<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\Ticket;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function checkout(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->status === 'approved', 404);
        $data = $request->validate(['ticket_type_id' => ['required', 'integer'], 'quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        if (!config('services.stripe.secret')) return back()->withErrors(['payment' => 'Stripe n’est pas configuré.']);

        $booking = DB::transaction(function () use ($request, $event, $data) {
            $ticket = TicketType::whereKey($data['ticket_type_id'])->where('event_id', $event->id)->lockForUpdate()->firstOrFail();
            $reserved = Booking::where('ticket_type_id', $ticket->id)->where('status', 'pending')->where('expires_at', '>', now())->sum('quantity');
            abort_if($ticket->quantity - $ticket->sold_quantity - $reserved < $data['quantity'], 422, 'Il ne reste pas assez de billets.');
            return Booking::create(['user_id' => $request->user()->id, 'event_id' => $event->id, 'ticket_type_id' => $ticket->id, 'quantity' => $data['quantity'], 'unit_price' => $ticket->price, 'status' => 'pending', 'expires_at' => now()->addMinutes(30)]);
        });

        $base = rtrim($request->root(), '/');
        try {
            $stripe = Http::asForm()->withBasicAuth(config('services.stripe.secret'), '')->timeout(20)->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment', 'success_url' => $base.route('payments.success', [], false).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => $base.route('payments.cancel', ['booking' => $booking->id], false), 'expires_at' => now()->addMinutes(30)->timestamp,
                'customer_email' => $request->user()->email, 'line_items[0][quantity]' => $booking->quantity,
                'line_items[0][price_data][currency]' => 'mad', 'line_items[0][price_data][unit_amount]' => (int) round($booking->unit_price * 100),
                'line_items[0][price_data][product_data][name]' => $event->title.' — '.$booking->ticketType->name,
                'metadata[booking_id]' => (string) $booking->id,
            ]);
        } catch (ConnectionException) {
            $booking->update(['status' => 'cancelled']);
            return back()->withErrors(['payment' => 'Connexion à Stripe impossible. Réessayez.']);
        }
        if (!$stripe->successful() || !$stripe->json('url')) {
            $booking->update(['status' => 'cancelled']);
            return back()->withErrors(['payment' => $stripe->json('error.message', 'Stripe a refusé la demande.')]);
        }
        $booking->update(['stripe_checkout_session_id' => $stripe->json('id')]);
        return redirect()->away($stripe->json('url'));
    }

    public function success(Request $request): RedirectResponse
    {
        $request->validate(['session_id' => ['required', 'string']]);
        $booking = Booking::where('stripe_checkout_session_id', $request->query('session_id'))->first();
        if (! $booking) {
            return redirect()->route('home')->withErrors(['payment' => 'Réservation introuvable. Contactez l’administration si le paiement a été débité.']);
        }

        try {
            $response = Http::withBasicAuth(config('services.stripe.secret'), '')->timeout(20)->get('https://api.stripe.com/v1/checkout/sessions/'.rawurlencode($booking->stripe_checkout_session_id));
        } catch (ConnectionException) {
            return redirect()->route('home')->withErrors(['payment' => 'Impossible de vérifier le paiement auprès de Stripe. Réessayez dans un instant.']);
        }
        if (! $response->successful()) {
            return redirect()->route('home')->withErrors(['payment' => 'La vérification du paiement auprès de Stripe a échoué.']);
        }
        $session = $response->json();
        if (($session['metadata']['booking_id'] ?? null) !== (string) $booking->id) {
            return redirect()->route('home')->withErrors(['payment' => 'Les informations de paiement ne correspondent pas à la réservation.']);
        }
        if (($session['payment_status'] ?? null) !== 'paid') {
            return redirect()->route('home')->with('payment_pending', true);
        }
        if (($session['payment_status'] ?? null) === 'paid') {
            DB::transaction(function () use ($booking) {
                $b = Booking::lockForUpdate()->findOrFail($booking->id);
                if ($b->status === 'paid') {
                    if (! $b->tickets()->exists()) {
                        for ($i = 0; $i < $b->quantity; $i++) {
                            $b->tickets()->create(['token' => (string) Str::uuid()]);
                        }
                    }
                    return;
                }
                $ticket = TicketType::lockForUpdate()->findOrFail($b->ticket_type_id);
                if ($b->expires_at->isPast() || $ticket->sold_quantity + $b->quantity > $ticket->quantity) { $b->update(['status' => 'review']); return; }
                $ticket->increment('sold_quantity', $b->quantity);
                $b->update(['status' => 'paid']);
                for ($i = 0; $i < $b->quantity; $i++) {
                    $b->tickets()->create(['token' => (string) Str::uuid()]);
                }
            });
            $booking->refresh();
        }
        if ($booking->status === 'paid') {
            return redirect()->route('home')->with('payment_success', true);
        }

        return redirect()->route('home')->with('payment_review', true);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);
        if ($booking->status === 'pending') $booking->update(['status' => 'cancelled']);
        return redirect()->route('home')->with('payment_cancelled', true);
    }
}

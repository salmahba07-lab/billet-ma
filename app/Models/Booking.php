<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'event_id', 'ticket_type_id', 'quantity', 'unit_price', 'status', 'stripe_checkout_session_id', 'expires_at'])]
class Booking extends Model
{
    protected function casts(): array { return ['expires_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function ticketType(): BelongsTo { return $this->belongsTo(TicketType::class); }
    public function tickets(): HasMany { return $this->hasMany(Ticket::class); }
}

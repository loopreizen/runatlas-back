<?php

namespace App\Models\Booking;

use App\Models\Booking\Core;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $table = "booking_payments";

    protected $casts = [
        'status' => 'enum',
        'metadata' => 'object',
    ];

    protected $dates = [
        'expires_at',
    ];

    /**
     * Relationships
     */

    public function booking()
    {
        return $this->belongsTo(Core::class, 'booking_core_uuid');
    }

    /**
     * Scopes
     */

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeCanceled($query)
    {
        return $query->where('status', 'canceled');
    }
}

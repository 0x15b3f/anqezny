<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'anqezny_bookings';
    public $timestamps = false;
    protected $fillable = [
        'customer_id', 'provider_id', 'service_id', 'booking_number', 'scheduled_at',
        'booking_status', 'customer_notes', 'total_amount',
    ];
    protected $casts = ['scheduled_at' => 'datetime', 'total_amount' => 'decimal:2'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public static function nextNumber(): string
    {
        $prefix = 'BK-'.now()->format('ymd').'-';
        $last = static::where('booking_number', 'like', $prefix.'%')->orderByDesc('booking_number')->value('booking_number');
        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}

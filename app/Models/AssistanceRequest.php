<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistanceRequest extends Model
{
    protected $table = 'anqezny_assistance_requests';
    public $timestamps = false;
    protected $fillable = [
        'customer_id', 'assigned_provider_id', 'request_number', 'vehicle_type',
        'issue_description', 'location_text', 'latitude', 'longitude', 'request_status',
        'accepted_at', 'completed_at',
    ];
    protected $casts = ['accepted_at' => 'datetime', 'completed_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'assigned_provider_id');
    }

    public static function nextNumber(): string
    {
        $prefix = 'RS-'.now()->format('ymd').'-';
        $last = static::where('request_number', 'like', $prefix.'%')->orderByDesc('request_number')->value('request_number');
        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}

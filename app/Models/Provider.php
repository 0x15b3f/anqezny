<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $table = 'anqezny_providers';
    public $timestamps = false;
    protected $fillable = [
        'user_id', 'provider_type', 'business_name', 'governorate', 'area', 'address',
        'phone', 'approval_status', 'service_radius_km',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class)->where('active', true)->orderBy('id');
    }

    public function allServices()
    {
        return $this->hasMany(Service::class)->orderBy('id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class)->latest('id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function scopeApproved($q)
    {
        return $q->where('approval_status', 'approved');
    }

    public function scopeGarage($q)
    {
        return $q->whereIn('provider_type', ['service_center', 'workshop']);
    }

    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function minPrice(): ?float
    {
        $min = $this->services()->min('base_price');

        return $min === null ? null : (float) $min;
    }

    public function serviceNames(): array
    {
        return $this->services->pluck('service_name')->all();
    }
}

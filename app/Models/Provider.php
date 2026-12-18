<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $table = 'anqezny_providers';
    public $timestamps = false;
    protected $fillable = [
        'user_id', 'provider_type', 'business_name', 'governorate', 'area', 'address',
        'latitude', 'longitude', 'location_precision',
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

    /** هل للمكان إحداثيات صالحة يمكن عرضها على الخريطة؟ */
    public function hasLocation(): bool
    {
        return is_numeric($this->latitude) && is_numeric($this->longitude)
            && abs((float) $this->latitude) <= 90 && abs((float) $this->longitude) <= 180;
    }

    /** المسافة بالكيلومترات بين المكان ونقطة يرسلها المتصفح (صيغة haversine). */
    public function distanceKmFrom(float $lat, float $lng): ?float
    {
        if (! $this->hasLocation()) {
            return null;
        }

        $placeLat = (float) $this->latitude;
        $placeLng = (float) $this->longitude;
        $dLat = deg2rad($placeLat - $lat);
        $dLng = deg2rad($placeLng - $lng);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat)) * cos(deg2rad($placeLat)) * sin($dLng / 2) ** 2;
        $a = min(1.0, max(0.0, $a));

        return round(6371.0 * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
    }

    /** يخزّن المسافة على الكائن نفسه ليعرضها القالب دون حسابها مرتين. */
    public function withDistanceFrom(float $lat, float $lng): static
    {
        $this->distance_km = $this->distanceKmFrom($lat, $lng);

        return $this;
    }

    public function mapUrl(): ?string
    {
        return $this->hasLocation() ? osm_url($this->latitude, $this->longitude) : null;
    }

    public function directionsUrl(): ?string
    {
        if (! $this->hasLocation()) {
            return null;
        }

        $to = number_format((float) $this->latitude, 6, '.', '').','.number_format((float) $this->longitude, 6, '.', '');

        return 'https://www.openstreetmap.org/directions?engine=fossgis_osrm_car&route=;'.$to;
    }

    public function locationPrecisionLabel(): string
    {
        return $this->location_precision === 'exact'
            ? 'موقع محدد بدقة من مقدم الخدمة'
            : 'موقع تقريبي على مستوى الحي أو الشارع';
    }
}

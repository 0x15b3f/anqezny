<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'anqezny_reviews';
    public $timestamps = false;
    protected $fillable = ['customer_id', 'provider_id', 'provider_name', 'rating', 'comment', 'status'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCar extends Model
{
    protected $table = 'anqezny_customer_cars';
    public $timestamps = false;
    protected $fillable = ['customer_id', 'label', 'make', 'model', 'year', 'plate'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartOrder extends Model
{
    protected $table = 'anqezny_part_orders';
    public $timestamps = false;
    protected $fillable = ['customer_id', 'part_id', 'quantity', 'order_status', 'notes'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}

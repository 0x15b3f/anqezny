<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $table = 'anqezny_parts';
    protected $fillable = [
        'supplier_id', 'name', 'car_make', 'compatible_models', 'price', 'availability', 'description', 'active',
    ];
    protected $casts = ['price' => 'decimal:2', 'active' => 'boolean'];

    public function supplier()
    {
        return $this->belongsTo(PartSupplier::class, 'supplier_id');
    }

    public function orders()
    {
        return $this->hasMany(PartOrder::class);
    }

    public function scopeListed($q)
    {
        return $q->where('active', true)->where('availability', '!=', 'out_of_stock');
    }
}

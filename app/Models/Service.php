<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'anqezny_services';
    public $timestamps = false;
    protected $fillable = ['provider_id', 'service_name', 'description', 'base_price', 'active'];
    protected $casts = ['base_price' => 'decimal:2', 'active' => 'boolean'];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }
}

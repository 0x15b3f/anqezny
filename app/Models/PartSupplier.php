<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartSupplier extends Model
{
    protected $table = 'anqezny_part_suppliers';
    public $timestamps = false;
    protected $fillable = ['user_id', 'business_name', 'governorate', 'area', 'phone', 'approval_status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parts()
    {
        return $this->hasMany(Part::class, 'supplier_id');
    }
}

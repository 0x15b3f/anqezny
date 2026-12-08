<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $table = 'anqezny_complaints';
    protected $fillable = ['customer_id', 'complaint_type', 'provider_name', 'reference', 'details', 'status', 'admin_reply'];
    protected $casts = ['updated_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}

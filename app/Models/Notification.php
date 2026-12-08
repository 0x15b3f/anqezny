<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    public $timestamps = false;
    protected $fillable = ['project_id', 'user_id', 'title', 'body', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];
}

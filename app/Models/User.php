<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'full_name', 'email', 'phone', 'password_hash', 'account_status', 'last_login_at',
    ];

    protected $hidden = ['password_hash', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /** اسم عمود كلمة المرور في مخطط المشروع */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function roleCodes(): array
    {
        return $this->roles()->pluck('role_code')->all();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    public function hasRole(string $code): bool
    {
        return in_array($code, $this->roleCodes(), true);
    }

    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function provider()
    {
        return $this->hasOne(Provider::class);
    }

    public function cars()
    {
        return $this->hasMany(CustomerCar::class, 'customer_id')->orderBy('id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'customer_id')->latest('id');
    }

    public function partOrders()
    {
        return $this->hasMany(PartOrder::class, 'customer_id')->latest('id');
    }

    public function assistanceRequests()
    {
        return $this->hasMany(AssistanceRequest::class, 'customer_id')->latest('id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'customer_id')->latest('id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'customer_id')->latest('id');
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->full_name))[0] ?? $this->full_name;
    }

    /** أعلى بوابة متاحة لهذا الحساب */
    public function homeRoute(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }
        if ($this->provider && $this->provider->provider_type === 'spare_parts') {
            return 'supplier.dashboard';
        }
        if ($this->provider) {
            return 'provider.dashboard';
        }

        return 'profile.edit';
    }
}

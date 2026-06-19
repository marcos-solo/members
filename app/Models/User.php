<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_approved', 
        'membership_type',
        'membership_expires_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_approved' => 'boolean',
            'membership_expires_at' => 'datetime'
        ];
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class, 'membership_type', 'type');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function lastPayment()
    {
        return $this->hasOne(Payment::class)->latest();
    }

    public function hasPaid()
    {
        $payment = $this->lastPayment()->first();
        return $payment && $payment->isPaid();
    }

    public function hasActiveMembership()
    {
        return $this->membership_expires_at && $this->membership_expires_at->isFuture();
    }
    public function badges()
    {
        return $this->hasMany(Badge::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function activeBadges()
    {
        return $this->badges()->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function activeCertificates()
    {
        return $this->certificates()->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }
}
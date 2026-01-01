<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'nip',
        'photo',
        'department',
        'position',
        'role',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function loanRequests()
    {
        return $this->hasMany(LoanRequest::class, 'operator_id');
    }

    public function approvedLoans()
    {
        return $this->hasMany(LoanRequest::class, 'admin_id');
    }

    public function scopeOperators($query)
    {
        return $query->where('role', 'operator');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOperator()
    {
        return $this->role === 'operator';
    }

    private function generateInitial()
    {
        $words = explode(' ', $this->name);
        $initial = '';
        
        foreach ($words as $word) {
            if (strlen($initial) < 2) {
                $initial .= strtoupper(substr($word, 0, 1));
            }
        }
        
        return $initial;
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        
        // Generate placeholder dengan initial
        $initial = $this->generateInitial();
        return "https://ui-avatars.com/api/?name=" . urlencode($initial) . "&color=fff&background=4f46e5&size=128";
    }
}
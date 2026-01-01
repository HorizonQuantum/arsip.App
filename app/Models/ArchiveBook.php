<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchiveBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'archive_type_id',
        'book_number',
        'year',
        'start_registration_number',
        'end_registration_number',
        'status',
        'missing_since',
        'location',
        'notes'
    ];

    protected $casts = [
        'missing_since' => 'date'
    ];

    // Relationship: Buku milik jenis arsip
    public function archiveType()
    {
        return $this->belongsTo(ArchiveType::class);
    }

    // Relationship: Buku memiliki banyak peminjaman
    public function loanRequests()
    {
        return $this->hasMany(LoanRequest::class, 'archive_book_id');
    }

    // Helper: Cek apakah nomor regis ada dalam rentang buku ini
    public function containsRegistrationNumber($regNumber)
    {
        return $regNumber >= $this->start_registration_number && 
               $regNumber <= $this->end_registration_number;
    }

    // Helper: Format lengkap buku
    public function getFullBookAttribute()
    {
        return "Buku {$this->book_number}/{$this->year} ({$this->start_registration_number}-{$this->end_registration_number})";
    }

    // Helper: Status dalam bahasa Indonesia
    public function getStatusTextAttribute()
    {
        $statuses = [
            'available' => 'Tersedia',
            'borrowed' => 'Dipinjam',
            'missing' => 'Hilang'
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }

    // Scope untuk filter status
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeBorrowed($query)
    {
        return $query->where('status', 'borrowed');
    }

    public function scopeMissing($query)
    {
        return $query->where('status', 'missing');
    }

    // Method untuk peminjaman
    public function borrow()
    {
        $this->status = 'borrowed';
        $this->save();
    }

    // Method untuk pengembalian
    public function return()
    {
        $this->status = 'available';
        $this->save();
    }

    // Method untuk tandai hilang
    public function markAsMissing()
    {
        $this->status = 'missing';
        $this->missing_since = now();
        $this->save();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_code',
        'operator_id',
        'archive_book_id', 
        'registration_number', 
        'related_name', 
        'status',
        'purpose',
        'approved_at',
        'returned_at',
        'admin_id',
        'admin_notes'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'returned_at' => 'datetime'
    ];

    // Boot method untuk generate request code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->request_code = 'REQ-' . date('Ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    // Relationship: Peminjaman untuk buku tertentu
    public function archiveBook()
    {
        return $this->belongsTo(ArchiveBook::class, 'archive_book_id');
    }

    // Relationship: Peminjaman dimiliki oleh operator
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    // Relationship: Peminjaman dimiliki oleh admin yang menyetujui
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Relationship: Peminjaman memiliki notifikasi WhatsApp
    public function whatsappNotifications()
    {
        return $this->hasMany(WhatsAppNotification::class);
    }

    // Helper: Generate pesan WhatsApp
    public function generateWhatsAppMessage()
    {
        $book = $this->archiveBook;
        
        return "📋 *REQUEST PEMINJAMAN ARSIP*\n" .
               "========================\n" .
               "Kode: *{$this->request_code}*\n" .
               "Operator: *{$this->operator->name}*\n" .
               "Jenis Arsip: *{$book->archiveType->name}*\n" .
               "Buku: *{$book->book_number}*\n" .
               "Tahun: *{$book->year}*\n" .
               "Rentang No. Regis: *{$book->start_registration_number}-{$book->end_registration_number}*\n" .
               "No. Regis Tertentu: *{$this->registration_number}*\n" .
               "Nama Terkait: *{$this->related_name}*\n" .
               "Tujuan: *{$this->purpose}*\n" .
               "Tanggal Request: " . $this->created_at->format('d/m/Y H:i') . "\n" .
               "========================\n" .
               "Segera proses peminjaman arsip.";
    }

    // Helper: Setujui peminjaman
    public function approve($adminId, $notes = null)
    {
        $this->status = 'approved';
        $this->admin_id = $adminId;
        $this->admin_notes = $notes;
        $this->approved_at = now();
        $this->save();

        // Update status buku
        $this->archiveBook->borrow();
    }

    // Helper: Tolak peminjaman
    public function reject($adminId, $notes = null)
    {
        $this->status = 'rejected';
        $this->admin_id = $adminId;
        $this->admin_notes = $notes;
        $this->save();
    }

    // Helper: Kembalikan arsip
    public function returnArchive()
    {
        $this->status = 'returned';
        $this->returned_at = now();
        $this->save();

        // Update status buku
        $this->archiveBook->return();
    }

    // Scope untuk filter status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }
}
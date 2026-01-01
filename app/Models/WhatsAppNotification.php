<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_request_id',
        'phone_number',
        'message',
        'status',
        'message_id',
        'sent_at',
        'error_message'
    ];

    protected $casts = [
        'sent_at' => 'datetime'
    ];

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class);
    }

    public function markAsSent($messageId)
    {
        $this->status = 'sent';
        $this->message_id = $messageId;
        $this->sent_at = now();
        $this->save();
    }

    public function markAsFailed($error)
    {
        $this->status = 'failed';
        $this->error_message = $error;
        $this->save();
    }
}
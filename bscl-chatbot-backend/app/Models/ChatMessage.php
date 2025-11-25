<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'message',
        'response',
        'message_type',
        'confidence_score',
        'matched_faq_id',
        'response_time_ms',
        'user_ip'
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'response_time_ms' => 'integer',
        'matched_faq_id' => 'integer'
    ];

    public function session()
    {
        return $this->belongsTo(ChatSession::class, 'session_id', 'session_id');
    }

    public function faq()
    {
        return $this->belongsTo(FAQ::class, 'matched_faq_id');
    }

    public function scopeBySession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeUserMessages($query)
    {
        return $query->where('message_type', 'user');
    }

    public function scopeBotResponses($query)
    {
        return $query->where('message_type', 'bot');
    }
}

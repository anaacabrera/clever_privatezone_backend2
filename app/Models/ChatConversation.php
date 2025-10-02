<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'question',
        'answer', 
        'relevant_documents',
        'tokens_used',
        'confidence',
        'response_time_ms',
        'user_satisfaction'
    ];

    protected $casts = [
        'relevant_documents' => 'array',
        'confidence' => 'decimal:2'
    ];

    /**
     * Relación con el usuario
     */
    public function user()
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    /**
     * Obtener conversaciones recientes para contexto
     */
    public static function getRecentForUser($userId, $limit = 5)
    {
        return self::where('user_id', $userId)
                   ->orderByDesc('created_at')
                   ->limit($limit)
                   ->get(['question', 'answer', 'created_at']);
    }
}

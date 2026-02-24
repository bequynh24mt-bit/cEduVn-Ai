<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiMessageModel extends Model
{
    use HasFactory;

    protected $table = 'ai_messages';

    protected $fillable = [
        'conversation_id',
        'role',
        'content'
    ];

    public function conversation()
    {
        return $this->belongsTo(AiConversationModel::class, 'conversation_id');
    }
}

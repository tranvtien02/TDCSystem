<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_id',
        'type',
        'title',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Người nhận thông báo
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Hồ sơ liên quan
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
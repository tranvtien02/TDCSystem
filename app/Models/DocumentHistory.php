<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'user_id',
        'from_state_id',
        'to_state_id',
        'note',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fromState(): BelongsTo
    {
        return $this->belongsTo(
            WorkflowState::class,
            'from_state_id'
        );
    }

    public function toState(): BelongsTo
    {
        return $this->belongsTo(
            WorkflowState::class,
            'to_state_id'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'document_type_id',
        'workflow_state_id',
        'document_code',
        'qr_code',
        'title',
        'content',
        'submitted_at',
        'due_at',
        'completed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Hồ sơ thuộc về sinh viên
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Hồ sơ thuộc loại hồ sơ
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    // Trạng thái hiện tại của hồ sơ
    public function workflowState(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class);
    }
}
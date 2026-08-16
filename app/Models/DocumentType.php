<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentType extends Model
{
    //
        use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'processing_days',
        'is_active',
    ];

    protected $casts = [
        'processing_days' => 'integer',
        'is_active' => 'boolean',
    ];

}

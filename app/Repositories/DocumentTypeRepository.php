<?php

namespace App\Repositories;

use App\Models\DocumentType;
use App\Repositories\Contracts\DocumentTypeRepositoryInterface;

class DocumentTypeRepository implements DocumentTypeRepositoryInterface
{
    public function getAll()
    {
        return DocumentType::where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
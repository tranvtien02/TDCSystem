<?php

namespace App\Services;

use App\Repositories\Contracts\DocumentTypeRepositoryInterface;

class DocumentTypeService
{
    protected DocumentTypeRepositoryInterface $documentTypeRepository;

    public function __construct(
        DocumentTypeRepositoryInterface $documentTypeRepository
    ) {
        $this->documentTypeRepository = $documentTypeRepository;
    }

    public function getAll()
    {
        return $this->documentTypeRepository->getAll();
    }
}
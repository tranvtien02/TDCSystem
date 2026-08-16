<?php

namespace App\Services;

use App\Repositories\Contracts\StudentRepositoryInterface;

class StudentService
{
    protected StudentRepositoryInterface $studentRepository;

    public function __construct(
        StudentRepositoryInterface $studentRepository
    ) {
        $this->studentRepository = $studentRepository;
    }

    public function findByMssv(string $mssv)
    {
        return $this->studentRepository->findByMssv($mssv);
    }
}
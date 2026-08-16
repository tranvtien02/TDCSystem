<?php
namespace App\Repositories;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
class StudentRepository implements StudentRepositoryInterface
{
    public function findByMssv(string $mssv)
    {
        return Student::where('mssv', $mssv)->first();
    }
}
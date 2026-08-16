<?php
namespace App\Repositories\Contracts;
interface StudentRepositoryInterface
{
    public function findByMssv(string $mssv);
}
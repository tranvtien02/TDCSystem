<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'mssv' => '24211TT4308',
                'middle_name' => 'Trần Văn',
                'first_name' => 'Tiên',
                'date_of_birth' => '2002-12-25',
                'place_of_birth' => 'Phú Yên',
                'class_name' => 'CD24TT5',
            ],
            [
                'mssv' => '24211TT4309',
                'middle_name' => 'Trần Văn',
                'first_name' => 'Nam',
                'date_of_birth' => '2003-1-27',
                'place_of_birth' => 'Phú Yên',
                'class_name' => 'CD24TT5',
            ],
            [
                'mssv' => '25211TT2949',
                'middle_name' => 'Châu Thiên',
                'first_name' => 'An',
                'date_of_birth' => '2007-01-01',
                'place_of_birth' => null,
                'class_name' => null,
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(['mssv' => $student['mssv']], $student);
        }
    }
}

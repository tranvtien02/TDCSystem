<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Student extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'mssv',
        'middle_name',
        'first_name',
        'date_of_birth',
        'place_of_birth',
        'class_name',
    ];
}

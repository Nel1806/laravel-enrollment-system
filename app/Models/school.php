<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_of_school',      // <-- matches DB column
        'address',
        'number_of_student',
        'number_of_teacher',
        'number_of_classroom',
        'number_of_floating_teacher',
    ];
}

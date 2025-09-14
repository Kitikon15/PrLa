<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nationality',
        'id_number',
        'title',
        'first_name',
        'last_name',
        'first_name_en',
        'last_name_en',
        'birth_date'
    ];
}
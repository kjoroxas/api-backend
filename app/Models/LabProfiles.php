<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LabProfiles extends Model
{
    use HasFactory;

    protected $fillable = [
        "courseName",
        "description",
        "courseImage",
        "virtualEnvironmentID"
    ];
}

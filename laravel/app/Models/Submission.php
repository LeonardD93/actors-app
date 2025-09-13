<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'email','description','description_hash',
        'first_name','last_name','address','gender','age','height','weight',
    ];
}

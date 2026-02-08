<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'grades';
    public $timestamps = false;

    protected $fillable = ['grade','active'];
}

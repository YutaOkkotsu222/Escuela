<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    public $timestamps = false;

    protected $fillable = [
        'first_name','last_name_p','last_name_m',
        'career_id','shift_id','grade_id',
        'group_code','status'
    ];
}

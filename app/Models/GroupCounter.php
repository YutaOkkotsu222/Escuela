<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupCounter extends Model
{
    protected $table = 'group_counters';
    public $timestamps = false;

    protected $fillable = ['career_id','shift_id','grade_id','next_slot','active'];
}

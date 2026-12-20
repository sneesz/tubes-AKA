<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculationHistory extends Model
{
    protected $fillable = [
        'total_students',
        'total_groups',
        'members_per_group',
        'result',
    ];
}

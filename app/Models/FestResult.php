<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_name',
        'team_a_points',
        'team_b_points',
        'first_place',
        'second_place',
        'third_place',
    ];
}



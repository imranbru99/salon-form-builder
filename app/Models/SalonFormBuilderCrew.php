<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderCrew extends Model
{
    protected $table = 'b0707_crew';

    protected $fillable = ['role_title', 'phone_no', 'hours_week', 'skill_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['overtime_ok' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderDiary extends Model
{
    protected $table = 'b0707_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'happened_on', 'follow_up_on', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'follow_up_on' => 'date'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderParty extends Model
{
    protected $table = 'b0707_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'channel_name', 'quantity_count', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'balance_due' => 'decimal:2'];
}

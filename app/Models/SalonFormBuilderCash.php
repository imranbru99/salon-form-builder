<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderCash extends Model
{
    protected $table = 'b0707_cash';

    protected $fillable = ['payer_name', 'net_amount', 'tax_amount', 'method_name', 'reference_code', 'chase_on'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}

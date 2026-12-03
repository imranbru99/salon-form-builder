<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderRecord extends Model
{
    protected $table = 'b0707_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'opened_on', 'tax_amount', 'source_name'];

    protected $casts = ['retail_added' => 'boolean', 'opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}

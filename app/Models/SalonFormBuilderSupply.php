<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonFormBuilderSupply extends Model
{
    protected $table = 'b0707_supply';

    protected $fillable = ['item_name', 'last_cost', 'min_order', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertySupply extends Model
{
    protected $table = 'b0422_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'supply_note', 'lead_days', 'preferred'];

    protected $casts = ['preferred' => 'boolean'];
}

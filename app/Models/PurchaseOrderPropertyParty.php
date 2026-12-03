<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertyParty extends Model
{
    protected $table = 'b0422_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'location_name', 'money_amount', 'approved_flag'];

    protected $casts = ['since_on' => 'date', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertyCash extends Model
{
    protected $table = 'b0422_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'money_note', 'net_amount', 'paid_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}

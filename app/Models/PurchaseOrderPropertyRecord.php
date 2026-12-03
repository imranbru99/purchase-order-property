<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertyRecord extends Model
{
    protected $table = 'b0422_record';

    protected $fillable = ['po_number', 'vendor_name', 'needed_by', 'due_on', 'handler_name', 'tax_amount'];

    protected $casts = ['needed_by' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}

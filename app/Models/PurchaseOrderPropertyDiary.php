<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertyDiary extends Model
{
    protected $table = 'b0422_diary';

    protected $fillable = ['witness_name', 'next_step', 'diary_note', 'closed_flag', 'entry_body', 'severity'];

    protected $casts = ['closed_flag' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'item_id',
        'item_name',
        'item_weight',
        'labor_cost',
        'item_fine',
        'item_extra_cost',
        'item_received_extra_cost',
        'item_received_fine',
    ];
}

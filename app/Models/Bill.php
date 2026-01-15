<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'customer_name',
        'bill_date',
        'invoice_no',
        'weight',
        'total_labor_cost',
        'total_fine_cost',
        'remain_labor_cost',
        'remain_fine_cost',
        'item_code',
        'item_name',
        'labor_cost',
    ];
}

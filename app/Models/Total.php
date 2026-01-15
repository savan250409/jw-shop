<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Total extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_bill_count',
        'total_customer_count',
        'total_item_count',
        'total_remain_labor_cost',
        'total_remain_fine_cost',
    ];
}

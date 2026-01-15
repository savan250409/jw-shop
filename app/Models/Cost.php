<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cost extends Model
{
    use HasFactory;
    protected $table = 'recive_bill_cost';

    protected $fillable = [
        'customer_id',
        'receive_labor_cost',
        'receive_fine_cost',
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

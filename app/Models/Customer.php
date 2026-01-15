<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_number',
        'remain_labor_cost',
        'remain_fine_cost',
        'total_bill',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Customer Model (app/Models/Customer.php)
public function bills()
{
    return $this->hasMany(Billss::class);  // Assuming Bill model has 'customer_id' as foreign key
}
// In Customer Model (Customer.php)
public function billsses()
{
    return $this->hasMany(Billss::class, 'customer_id');  // Replace 'Billss' with the correct Bill model name
}





}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billss extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'bill';

    public function bill()
    {
        return $this->belongsTo(Billss::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class); // User is the owner of the Bill
    }

    // Define the relationship to the Customer model
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


}

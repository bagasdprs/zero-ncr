<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'name',
        'address',
        'phone_number',
    ];

    public function deliveryNotes()
    {
        return $this->hasMany(DeliveryNote::class);
    }
}

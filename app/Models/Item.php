<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'unit',
        'price'
    ];

    // Relasi ke tabel jembatan detail barang
    public function deliveryNoteItems()
    {
        return $this->hasMany(DeliveryNoteItem::class);
    }
}

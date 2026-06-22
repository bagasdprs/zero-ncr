<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryNote extends Model
{
    use HasFactory;
    protected $fillable = [
        'document_number',
        'customer_id',
        'driver_id',
        'status',
        'signature_path',
        'qr_code_path',
        'pdf_path'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi ke Supir (yang mengambil dari tabel Users)
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    // Relasi ke tabel jembatan detail barang
    public function items()
    {
        return $this->hasMany(DeliveryNoteItem::class);
    }
}

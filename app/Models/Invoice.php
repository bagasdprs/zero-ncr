<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'invoice_number',
        'delivery_note_id',
        'total_amount',
        'status',
        'pdf_path'
    ];

    // Relasi ke Surat Jalan
    public function deliveryNote()
    {
        return $this->belongsTo(DeliveryNote::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';

    protected $fillable = [
        'medicine_id',
        'supplier_id',
        'jumlah_stok',
        'harga_beli',
        'tanggal_pembelian',
        'tanggal_kadaluarsa',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pembelian' => 'date',
        'tanggal_kadaluarsa' => 'date',
        'harga_beli' => 'decimal:2',
    ];

    /**
     * Check if this stock item is expired
     */
    public function isExpired()
    {
        if (!$this->tanggal_kadaluarsa) {
            return false;
        }
        return now()->greaterThan($this->tanggal_kadaluarsa);
    }

    /**
     * Get the medicine that this purchase belongs to
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Get the supplier that this purchase belongs to
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}

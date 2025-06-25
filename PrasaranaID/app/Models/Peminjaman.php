<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'code',
        'borrower_name',
        'barang_id',
        'jumlah',
        'lokasi',
        'borrow_date',
        'return_date',
        'status',
    ];
    public $timestamps = false;

    public function barangs()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }
}

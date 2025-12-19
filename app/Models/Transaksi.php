<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    public $timestamps = true;

    protected $fillable = [
        'id_users',
        'kode_invoice',
        'tanggal_booking',
        'alamat_pengerjaan',
        'total_harga',
        'status',
        'catatan_customer',
    ];

    protected $casts = [
        'id_users'        => 'integer',
        'tanggal_booking' => 'date',
        'total_harga'     => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /* =========================
     | Helpers (optional)
     |=========================*/

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'selesai';
    }
}

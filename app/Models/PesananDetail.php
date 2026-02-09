<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananDetail extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id'];

    /**
     * Mendefinisikan relasi: Satu Detail Pesanan merujuk ke satu Menu.
     * * UPDATE: Ditambahkan ->withTrashed()
     * Tujuannya agar jika menu dihapus (Soft Delete), 
     * riwayat pesanan lama TIDAK ERROR (tetap bisa menampilkan nama menu).
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class)->withTrashed();
    }

    /**
     * Mendefinisikan relasi: Satu Detail Pesanan dimiliki oleh satu Pesanan.
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }
}
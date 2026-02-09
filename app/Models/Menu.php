<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // [PENTING] Import SoftDeletes
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Illuminate\Support\Facades\DB;

class Menu extends Model
{
    // [PENTING] Tambahkan SoftDeletes di sini agar fitur berjalan
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaMenu',
        'harga',
        'deskripsi',
        'kategori',
        'kapasitas', 
        'gambar',
        'bukti_bayar',
    ];

    /**
     * Relasi ke PesananDetail.
     * Tidak perlu perubahan di sini.
     */
    public function pesananDetails(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'menu_id');
    }
    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // === RELASI KETERSEDIAAN ===

    /**
     * Relasi ke ketersediaan hari ini (DailyKetersediaan).
     * Memuat data ketersediaan harian untuk menu ini.
     */
    public function ketersediaanHariIni()
    {
        return $this->hasOne(DailyKetersediaan::class)
                    ->whereDate('tanggal', today());
    }

    /**
     * Computed Attribute: Mengambil kuantitas menu yang tersisa hari ini.
     * Akses menggunakan $menu->jumlah_saat_ini
     */
    protected function jumlahSaatIni(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->ketersediaanHariIni?->jumlah_saat_ini ?? 0
        );
    }
    
    // === FUNGSI RATING ===
    
    protected function averageRating(): Attribute
    {
        return Attribute::make(
            get: fn () => round($this->reviews->avg('rating'), 1)
        );
    }

    protected function ratingsCount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->reviews->count()
        );
    }
}
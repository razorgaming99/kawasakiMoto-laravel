<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_motor',
        'seri',
        'seri_motor_id',    // foreign key relasi ke tabel seri_motors
        'tahun',
        'cc',
        'harga',
        'warna',
        'tenaga_hp',
        'tipe_mesin',
        'transmisi',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'harga'      => 'decimal:2',
        'tahun'      => 'integer',
        'cc'         => 'integer',
        'tenaga_hp'  => 'integer',
    ];

    // ─── Accessor ────────────────────────────────────────────────

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // ─── Relasi ──────────────────────────────────────────────────

    /**
     * Relasi: Motor belongsTo SeriMotor
     * Setiap motor termasuk dalam satu kategori seri.
     */
    public function seriMotor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SeriMotor::class, 'seri_motor_id');
    }

    // ─── Scope ───────────────────────────────────────────────────

    /**
     * Scope untuk filter berdasarkan seri string (kolom lama)
     */
    public function scopeSeri($query, string $seri)
    {
        return $query->where('seri', $seri);
    }

    /**
     * Scope untuk filter berdasarkan rentang harga
     */
    public function scopeHargaAntara($query, float $min, float $max)
    {
        return $query->whereBetween('harga', [$min, $max]);
    }
}

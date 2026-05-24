<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeriMotor extends Model
{
    use HasFactory;

    protected $table = 'seri_motors';

    protected $fillable = [
        'nama_seri',
        'kategori',
        'deskripsi',
        'logo',
    ];

    /**
     * Relasi: Satu SeriMotor memiliki banyak Motor (hasMany)
     */
    public function motors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Motor::class, 'seri_motor_id');
    }

    /**
     * Jumlah motor dalam seri ini
     */
    public function getJumlahMotorAttribute(): int
    {
        return $this->motors()->count();
    }
}

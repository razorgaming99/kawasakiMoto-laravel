<?php

namespace Database\Seeders;

use App\Models\SeriMotor;
use App\Models\Motor;
use Illuminate\Database\Seeder;

class SeriMotorSeeder extends Seeder
{
    public function run(): void
    {
        $seriData = [
            [
                'nama_seri' => 'Ninja',
                'kategori'  => 'Sport / Supersport',
                'deskripsi' => 'Lini motor sport ikonik Kawasaki yang dikenal dengan performa tinggi dan desain aerodinamis. Mulai dari 250cc hingga 1000cc supercharged.',
            ],
            [
                'nama_seri' => 'Z',
                'kategori'  => 'Naked / Supernaked',
                'deskripsi' => 'Naked bike berkarakter agresif dengan DNA dari Z1 legendaris tahun 1973. Tampil tanpa fairing untuk memperlihatkan mesin secara penuh.',
            ],
            [
                'nama_seri' => 'Versys',
                'kategori'  => 'Adventure Tourer',
                'deskripsi' => 'Motor serbaguna untuk touring jarak jauh maupun harian. Dirancang dengan posisi berkendara tegak dan suspensi panjang.',
            ],
            [
                'nama_seri' => 'W',
                'kategori'  => 'Classic / Retro',
                'deskripsi' => 'Warisan klasik Kawasaki dengan desain neo-retro yang terinspirasi dari W1 tahun 1960-an. Perpaduan estetika vintage dan keandalan modern.',
            ],
        ];

        foreach ($seriData as $data) {
            // Eloquent: create()
            $seri = SeriMotor::create($data);

            // Update motor yang sudah ada agar terhubung via seri_motor_id
            // Eloquent: where() + update()
            Motor::where('seri', $seri->nama_seri)
                ->update(['seri_motor_id' => $seri->id]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('role', 'admin')->first();
        $pengguna = User::where('role', 'pengguna')->get();

        $activities = [
            [
                'title' => 'Rapat Koordinasi Bulanan',
                'description' => 'Rapat koordinasi rutin bulanan untuk evaluasi program kerja',
                'date' => Carbon::now()->subDays(10),
                'time' => '09:00',
                'division_id' => 1,
                'type' => 'Rapat',
                'status' => 'Selesai',
                'approval_status' => 'approved',
                'location' => 'Ruang Rapat Utama',
                'participants' => ['Ahmad Sutrisno', 'Siti Nurhaliza', 'Budi Setiawan'],
                'created_by' => $admin->id,
                'approved_by' => $admin->id,
                'approved_at' => Carbon::now()->subDays(11),
            ],
            [
                'title' => 'Kunjungan ke Desa Sukamaju',
                'description' => 'Program pemberdayaan masyarakat desa dengan focus pada UMKM',
                'date' => Carbon::now()->subDays(5),
                'time' => '08:00',
                'division_id' => 2,
                'type' => 'Kunjungan',
                'status' => 'Selesai',
                'approval_status' => 'approved',
                'location' => 'Desa Sukamaju',
                'participants' => ['Siti Nurhaliza', 'Team Lapangan'],
                'created_by' => $pengguna->where('division_id', 2)->first()->id,
                'approved_by' => $admin->id,
                'approved_at' => Carbon::now()->subDays(7),
            ],
            [
                'title' => 'Workshop Advokasi Kebijakan',
                'description' => 'Pelatihan advokasi kebijakan untuk staf divisi advokasi',
                'date' => Carbon::now()->addDays(7),
                'time' => '13:00',
                'division_id' => 3,
                'type' => 'Pelatihan',
                'status' => 'Terjadwal',
                'approval_status' => 'approved',
                'location' => 'Ruang Training',
                'participants' => ['Budi Setiawan', 'Team Advokasi'],
                'created_by' => $admin->id,
                'approved_by' => $admin->id,
                'approved_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'Peluncuran Kampanye Digital',
                'description' => 'Launching kampanye digital untuk meningkatkan awareness publik',
                'date' => Carbon::now()->addDays(10),
                'time' => '10:00',
                'division_id' => 4,
                'type' => 'Aksi Lapangan',
                'status' => 'Terjadwal',
                'approval_status' => 'pending',
                'location' => 'Media Center',
                'participants' => ['Maya Sari', 'Team Kreatif'],
                'created_by' => $pengguna->where('division_id', 4)->first()->id,
            ],
            [
                'title' => 'Audit Keuangan Q1',
                'description' => 'Audit internal keuangan triwulan pertama',
                'date' => Carbon::now()->addDays(15),
                'time' => '09:00',
                'division_id' => 5,
                'type' => 'Rapat',
                'status' => 'Terjadwal',
                'approval_status' => 'approved',
                'location' => 'Ruang Keuangan',
                'participants' => ['Andi Prasetyo', 'Auditor Internal'],
                'created_by' => $admin->id,
                'approved_by' => $admin->id,
                'approved_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}
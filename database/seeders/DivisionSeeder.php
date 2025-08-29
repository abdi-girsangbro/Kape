<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run()
    {
        $divisions = [
            [
                'name' => 'Divisi Acara',
                'slug' => 'divisi-acara',
                'color' => '#3b82f6',
                'head' => 'Cessy',
                'description' => 'Divisi yang menangani acara'
            ],
            [
                'name' => 'Divisi Peralatan',
                'slug' => 'divisi-peralatan',
                'color' => '#10b981',
                'head' => 'Abdi Girsang',
                'description' => 'Divisi yang fokus pada peralatan yang dibutuhkan dalam acara'
            ],
            [
                'name' => 'Divisi Humakes',
                'slug' => 'divisi-humakes',
                'color' => '#8b5cf6',
                'head' => 'Adven Parulian',
                'description' => 'Divisi yang menangani hubungan masyarakat dan komunikasi eksternal'
            ],
            [
                'name' => 'Divisi Konsumsi',
                'slug' => 'divisi-konsumsi',
                'color' => '#f59e0b',
                'head' => 'Sisca Octiani',
                'description' => 'Divisi yang mengelola konsumsi dan katering'
            ],
            [
                'name' => 'Divisi Dokumentasi',
                'slug' => 'divisi-dokumentasi',
                'color' => '#ef4444',
                'head' => 'Adam Sebastian',
                'description' => 'Divisi yang mengelola dokumentasi dan arsip kegiatan'
            ],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }
    }
}
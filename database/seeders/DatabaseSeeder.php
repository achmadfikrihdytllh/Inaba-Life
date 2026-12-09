<?php

namespace Database\Seeders;

use App\Models\Dungeon;
use App\Models\Friend;
use App\Models\Persona;
use App\Models\Profile;
use App\Models\Quest;
use App\Models\Reward;
use App\Models\Stat;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::current();

        $stats = collect(config('inaba.stats'))
            ->mapWithKeys(fn ($name) => [$name => Stat::firstOrCreate(['name' => $name])]);

        // Data contoh. Hapus atau ganti lewat aplikasi.
        Quest::create(['title' => 'Contoh: baca buku 15 menit', 'stat_id' => $stats['Knowledge']->id, 'exp' => 10, 'is_daily' => true, 'slot' => 'malam']);
        Quest::create(['title' => 'Contoh: rapikan meja', 'stat_id' => $stats['Diligence']->id, 'exp' => 10, 'slot' => 'siang']);
        Quest::create(['title' => 'Contoh: sapa teman lama', 'stat_id' => $stats['Understanding']->id, 'exp' => 20, 'slot' => 'pagi']);

        Dungeon::create(['title' => 'Contoh: Kastil Laporan', 'floors' => 5, 'floor' => 2, 'due_on' => today()->addDays(6)]);

        foreach (['Contoh: Dimas', 'Contoh: Sari'] as $name) {
            Friend::create(['name' => $name]);
        }

        foreach ([
            ['Garuda Fajar', 'Courage', 1], ['Semut Baja', 'Diligence', 1],
            ['Burung Hantu Arsip', 'Knowledge', 2], ['Rubah Pendengar', 'Understanding', 2],
            ['Kupu Panggung', 'Expression', 2], ['Naga Lantang', 'Courage', 4],
            ['Kura Kronik', 'Knowledge', 4], ['Kijang Rukun', 'Understanding', 5],
        ] as [$name, $stat, $rank]) {
            Persona::create(['name' => $name, 'stat_id' => $stats[$stat]->id, 'unlock_rank' => $rank]);
        }

        foreach ([['Main game 1 jam', 50], ['Jajan mi ayam', 80], ['Nonton film', 200]] as [$title, $cost]) {
            Reward::create(['title' => $title, 'cost' => $cost]);
        }
    }
}

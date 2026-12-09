<?php

// Pengaturan game Inaba Life. Ubah angka di sini tanpa menyentuh kode lain.
return [
    // Tanggal rilis Persona 4 Revival untuk hitung mundur.
    'release_date' => '2027-02-18',

    // EXP yang dibutuhkan per level (total semua stat) dan per rank stat.
    'exp_per_level' => 100,
    'exp_per_stat_rank' => 60,
    'max_stat_rank' => 5,

    // Social Link: jumlah interaksi per rank, rank maksimal.
    'interactions_per_rank' => 2,
    'max_link_rank' => 10,

    // Koin yang didapat = EXP quest dibagi angka ini.
    'coin_divider' => 2,

    // Battle mode: durasi default (menit), EXP per sesi, bonus koin.
    'battle_minutes' => 25,
    'battle_exp' => 20,

    // Deadline Dungeon: bonus EXP Diligence saat semua lantai selesai.
    'dungeon_bonus_exp' => 50,

    'stats' => ['Courage', 'Knowledge', 'Diligence', 'Understanding', 'Expression'],
];

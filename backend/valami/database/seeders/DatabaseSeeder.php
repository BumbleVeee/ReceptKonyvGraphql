<?php

namespace Database\Seeders;

use App\Models\Kategoria;
use App\Models\Recept;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Kategoria::factory()->createMany([
            ['nev' => 'főétel'],
            ['nev' => 'leves'],
            ['nev' => 'édesség'],
            ['nev' => 'saláta'],
        ]);

        //'nev','kat_id','kep_eleresi_ut','leiras'
        Recept::factory()->createMany([
            ['nev' => 'Gulyás leves', 'leiras' => 'jksgdfkjsédflslkédf', 'kat_id' => 2, 'kep_eleresi_ut' => 'kepek/asjdhashdlkjahsd.jpg'],
            ['nev' => 'Uborka saláta', 'leiras' => 'dsghoiehrijdigjdjfg', 'kat_id' => 4, 'kep_eleresi_ut' => 'kepek/sijdfoijeoijfoij.jpg'],
            ['nev' => 'Rántott hús', 'leiras' => 'sdfhsoihdfoishddihf', 'kat_id' => 1, 'kep_eleresi_ut' => 'kepek/siuhfushdfiuhsid.jpg'],
            ['nev' => 'Brownie', 'leiras' => 'sadhfshdkfjhskjdhfk', 'kat_id' => 3, 'kep_eleresi_ut' => 'kepek/sudhfuishdfhsdufh.jpg'],
        ]);
    }
}

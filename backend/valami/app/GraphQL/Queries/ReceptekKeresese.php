<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

final class ReceptekKeresese
{
    public function __invoke($root, array $args): array
    {
        // Lefuttatja a megadott SQL-t, és a sorokat tömbként adja vissza
        return DB::select(
            // A ? egy helyettesítő, ide kerül majd a keresett szöveg
            'SELECT id, nev, kat_id, kep_eleresi_ut, leiras
             FROM recepts
             WHERE nev LIKE ?
             ORDER BY nev ASC',
            // A paraméterek külön tömbbe mennek, nem az SQL szövegbe fűzve
            // A szöveg bárhol lehet a névben
            ['%' . $args['szoveg'] . '%']
        );
    }
}
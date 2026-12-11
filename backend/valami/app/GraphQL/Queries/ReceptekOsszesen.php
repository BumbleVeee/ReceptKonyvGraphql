<?php

namespace App\GraphQL\Queries;

// A Recept modell kell, mert ezen keresztül érjük el a recept táblát
use App\Models\Recept;

// (COUNT) alkalmazása: megszámolja a recept tábla sorait
final class ReceptekOsszesen
{
    // A GraphQL ezt hívja meg, amikor
    // valaki lekérdezi a receptekOsszesen mezőt
    public function __invoke(): int
    {
        // count() = SELECT COUNT(*) FROM recepts
        // Egyetlen számot ad vissza, nem a sorokat
        return Recept::count();
    }
}
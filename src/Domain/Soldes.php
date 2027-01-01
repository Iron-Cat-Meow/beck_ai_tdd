<?php

declare(strict_types=1);

namespace App\Domain;

final class Soldes
{
    /**
     * @param list<string> $personnes
     * @param array{}      $depenses  aucune dépense n'est encore prise en charge
     *
     * @return array<string, int> solde en centimes de chaque personne
     */
    public static function calculer(array $personnes, array $depenses): array
    {
        return array_fill_keys($personnes, 0);
    }
}

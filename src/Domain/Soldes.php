<?php

declare(strict_types=1);

namespace App\Domain;

final class Soldes
{
    /**
     * @param list<string>  $personnes
     * @param list<Depense> $depenses
     *
     * @return array<string, int> solde en centimes de chaque personne
     */
    public static function calculer(array $personnes, array $depenses): array
    {
        $soldes = array_fill_keys($personnes, 0);

        foreach ($depenses as $depense) {
            $soldes[$depense->payeur] += $depense->montant;

            foreach ($depense->parts() as $participant => $part) {
                $soldes[$participant] -= $part;
            }
        }

        return $soldes;
    }
}

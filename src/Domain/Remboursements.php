<?php

declare(strict_types=1);

namespace App\Domain;

final class Remboursements
{
    /**
     * Le plus gros débiteur paie le plus gros créancier, et on recommence.
     * Chaque virement ramène au moins une personne à zéro.
     *
     * @param array<string, int> $soldes en centimes, de somme nulle
     *
     * @return list<Virement>
     */
    public static function proposer(array $soldes): array
    {
        if ([] === $soldes) {
            return [];
        }

        $virements = [];
        while (($montant = min(max($soldes), -min($soldes))) > 0) {
            // À montant égal, le premier de la liste passe d'abord.
            $debiteur = array_keys($soldes, min($soldes), true)[0];
            $creancier = array_keys($soldes, max($soldes), true)[0];

            $soldes[$debiteur] += $montant;
            $soldes[$creancier] -= $montant;
            $virements[] = new Virement($debiteur, $creancier, $montant);
        }

        return $virements;
    }
}

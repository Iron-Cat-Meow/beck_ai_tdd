<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Convertit les montants entre euros écrits et centimes, sans nombre à virgule.
 */
final class Centimes
{
    /** Neuf chiffres d'euros au plus : au-delà, c'est une erreur de saisie. */
    private const string FORMAT = '/^(\d{1,9})(?:[.,](\d{1,2}))?$/D';

    public static function depuisTexte(string $texte): int
    {
        if (1 !== preg_match(self::FORMAT, $texte, $morceaux)) {
            throw new \InvalidArgumentException('Le montant doit ressembler à 10,50.');
        }

        // « 10,5 » veut dire 50 centimes, pas 5.
        return (int) ($morceaux[1].str_pad($morceaux[2] ?? '', 2, '0'));
    }

    public static function enTexte(int $centimes): string
    {
        return ['-', '', '+'][($centimes <=> 0) + 1].self::enTexteSansSigne($centimes);
    }

    public static function enTexteSansSigne(int $centimes): string
    {
        $valeur = abs($centimes);

        return sprintf('%d,%02d', intdiv($valeur, 100), $valeur % 100);
    }
}

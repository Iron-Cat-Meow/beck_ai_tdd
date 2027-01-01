<?php

declare(strict_types=1);

namespace App\Tests\Domain;

use App\Domain\Remboursements;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Règles vraies pour n'importe quels soldes de somme nulle, vérifiées sur des tirages aléatoires.
 * En cas d'échec, GRAINE rejoue le même tirage en premier, comme dans SoldesProprietesTest.
 */
final class RemboursementsProprietesTest extends TestCase
{
    private const int TIRAGES = 300;
    private const array PERSONNES = ['Alice', 'Bob', 'Chloé', 'David', 'Emma', 'Farid', 'Gaëlle', 'Hugo'];

    public function testApresLesVirementsChaqueSoldeVautZero(): void
    {
        foreach (self::graines() as $graine) {
            $soldes = self::soldes($graine);

            foreach (Remboursements::proposer($soldes) as $virement) {
                $soldes[$virement->de] += $virement->montant;
                $soldes[$virement->vers] -= $virement->montant;
            }

            self::assertSame(array_fill_keys(array_keys($soldes), 0), $soldes, 'GRAINE='.$graine);
        }
    }

    public function testIlYAMoinsDeVirementsQueDePersonnes(): void
    {
        foreach (self::graines() as $graine) {
            $soldes = self::soldes($graine);

            self::assertLessThanOrEqual(
                count($soldes) - 1,
                count(Remboursements::proposer($soldes)),
                'GRAINE='.$graine,
            );
        }
    }

    /** @return list<int> */
    private static function graines(): array
    {
        $choisie = getenv('GRAINE');
        $premiere = is_string($choisie) && '' !== $choisie ? (int) $choisie : random_int(1, 1_000_000_000);

        return range($premiere, $premiere + self::TIRAGES - 1);
    }

    /** @return array<string, int> */
    private static function soldes(int $graine): array
    {
        $hasard = new Randomizer(new Mt19937($graine));
        $personnes = array_slice(self::PERSONNES, 0, $hasard->getInt(1, count(self::PERSONNES)));
        $soldes = array_fill_keys($personnes, 0);

        // Chaque dette ajoute d'un côté ce qu'elle retire de l'autre : la somme reste nulle.
        for ($restantes = $hasard->getInt(0, 10); $restantes > 0; --$restantes) {
            // Un tiers de très petits montants, pour obtenir des soldes d'un centime et des égalités.
            $montant = $hasard->getInt(1, [5, 1_000, 100_000][$hasard->getInt(0, 2)]);
            $soldes[$personnes[$hasard->getInt(0, count($personnes) - 1)]] += $montant;
            $soldes[$personnes[$hasard->getInt(0, count($personnes) - 1)]] -= $montant;
        }

        return $soldes;
    }
}

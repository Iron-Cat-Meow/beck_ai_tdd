<?php

declare(strict_types=1);

namespace App\Tests\Acceptance;

use App\Domain\Depense;
use App\Domain\Soldes;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class SoldesTest extends TestCase
{
    public function testSansDepenseTousLesSoldesSontAZero(): void
    {
        $soldes = Soldes::calculer(['Alice', 'Bob'], []);

        self::assertSame(['Alice' => 0, 'Bob' => 0], $soldes);
    }

    public function testUneDepensePartageeCrediteLePayeurEtDebiteLAutre(): void
    {
        $depense = new Depense('Alice', 1000, ['Alice', 'Bob']);

        $soldes = Soldes::calculer(['Alice', 'Bob'], [$depense]);

        self::assertSame(['Alice' => 500, 'Bob' => -500], $soldes);
    }

    public function testLePayeurPeutNePasParticiper(): void
    {
        $depense = new Depense('Alice', 1000, ['Bob']);

        $soldes = Soldes::calculer(['Alice', 'Bob'], [$depense]);

        self::assertSame(['Alice' => 1000, 'Bob' => -1000], $soldes);
    }

    public function testLesDepensesSuccessivesSeCumulent(): void
    {
        $depenses = [
            new Depense('Alice', 1000, ['Alice', 'Bob']),
            new Depense('Bob', 400, ['Alice', 'Bob']),
        ];

        $soldes = Soldes::calculer(['Alice', 'Bob'], $depenses);

        self::assertSame(['Alice' => 300, 'Bob' => -300], $soldes);
    }

    public function testLesCentimesRestantsVontAuxPremiersParticipants(): void
    {
        $depense = new Depense('Alice', 1000, ['Alice', 'Bob', 'Chloé']);

        $soldes = Soldes::calculer(['Alice', 'Bob', 'Chloé'], [$depense]);

        self::assertSame(['Alice' => 666, 'Bob' => -333, 'Chloé' => -333], $soldes);
    }

    #[TestWith([0])]
    #[TestWith([-1])]
    public function testUnMontantNulOuNegatifEstRefuse(int $montant): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Depense('Alice', $montant, ['Alice', 'Bob']);
    }

    public function testUneDepenseSansParticipantEstRefusee(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Depense('Alice', 1000, []);
    }

    public function testUnParticipantCiteDeuxFoisEstRefuse(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Depense('Alice', 1000, ['Alice', 'Bob', 'Bob']);
    }

    public function testLePayeurNEstPasPrioritairePourLesCentimesRestants(): void
    {
        $depense = new Depense('Alice', 1000, ['Bob', 'Chloé', 'Alice']);

        $soldes = Soldes::calculer(['Alice', 'Bob', 'Chloé'], [$depense]);

        self::assertSame(['Alice' => 667, 'Bob' => -334, 'Chloé' => -333], $soldes);
    }

    /** @param list<string> $participants */
    #[TestWith(['Zoé', ['Alice', 'Bob']])]
    #[TestWith(['Alice', ['Alice', 'Zoé']])]
    public function testUneDepenseQuiCiteUnePersonneInconnueEstRefusee(string $payeur, array $participants): void
    {
        $depense = new Depense($payeur, 1000, $participants);

        $this->expectException(\InvalidArgumentException::class);

        Soldes::calculer(['Alice', 'Bob'], [$depense]);
    }
}

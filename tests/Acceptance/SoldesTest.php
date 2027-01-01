<?php

declare(strict_types=1);

namespace App\Tests\Acceptance;

use App\Domain\Depense;
use App\Domain\Soldes;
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
}

<?php

declare(strict_types=1);

namespace App\Tests\Acceptance;

use App\Domain\Soldes;
use PHPUnit\Framework\TestCase;

final class SoldesTest extends TestCase
{
    public function testSansDepenseTousLesSoldesSontAZero(): void
    {
        $soldes = Soldes::calculer(['Alice', 'Bob'], []);

        self::assertSame(['Alice' => 0, 'Bob' => 0], $soldes);
    }
}

<?php

declare(strict_types=1);

namespace App\Tests\Domain;

use App\Domain\Centimes;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class CentimesTest extends TestCase
{
    #[TestWith(['10', 1000])]
    #[TestWith(['10,5', 1050])]
    #[TestWith(['10,50', 1050])]
    #[TestWith(['10.50', 1050])]
    #[TestWith(['10,05', 1005])]
    #[TestWith(['0,01', 1])]
    #[TestWith(['19,99', 1999])]
    #[TestWith(['999999999,99', 99_999_999_999])]
    public function testUnTexteEnEurosDevientDesCentimes(string $texte, int $centimes): void
    {
        self::assertSame($centimes, Centimes::depuisTexte($texte));
    }

    #[TestWith([''])]
    #[TestWith(['abc'])]
    #[TestWith(['10,999'])]
    #[TestWith(['10,'])]
    #[TestWith([',50'])]
    #[TestWith(['-5'])]
    #[TestWith(['1e3'])]
    #[TestWith(['10 euros'])]
    #[TestWith(["10\n"])]
    #[TestWith(['1000000000'])]
    public function testUnTexteQuiNEstPasUnMontantEstRefuse(string $texte): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Centimes::depuisTexte($texte);
    }

    #[TestWith([0, '0,00'])]
    #[TestWith([1, '+0,01'])]
    #[TestWith([-5, '-0,05'])]
    #[TestWith([666, '+6,66'])]
    #[TestWith([-333, '-3,33'])]
    #[TestWith([123_456, '+1234,56'])]
    public function testUnSoldeSAfficheEnEurosAvecSonSigne(int $centimes, string $texte): void
    {
        self::assertSame($texte, Centimes::enTexte($centimes));
    }

    #[TestWith([0, '0,00'])]
    #[TestWith([5, '0,05'])]
    #[TestWith([334, '3,34'])]
    public function testUnePartSAfficheEnEurosSansSigne(int $centimes, string $texte): void
    {
        self::assertSame($texte, Centimes::enTexteSansSigne($centimes));
    }
}

<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class Depense
{
    /**
     * @param int          $montant      en centimes
     * @param list<string> $participants
     */
    public function __construct(
        public string $payeur,
        public int $montant,
        public array $participants,
    ) {
    }
}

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
        if ('' === $payeur) {
            throw new \InvalidArgumentException('Il faut un payeur.');
        }
        if ($montant <= 0) {
            throw new \InvalidArgumentException('Le montant doit être supérieur à zéro.');
        }
        if ([] === $participants) {
            throw new \InvalidArgumentException('Il faut au moins un participant.');
        }
        if (array_unique($participants) !== $participants) {
            throw new \InvalidArgumentException('Un participant ne peut être cité qu\'une fois.');
        }
    }

    /**
     * Les centimes restants vont aux premiers participants de la liste.
     *
     * @return array<string, int> part en centimes de chaque participant
     */
    public function parts(): array
    {
        $nombre = count($this->participants);
        $part = intdiv($this->montant, $nombre);
        $reste = $this->montant % $nombre;

        $parts = [];
        foreach ($this->participants as $rang => $participant) {
            $parts[$participant] = $rang < $reste ? $part + 1 : $part;
        }

        return $parts;
    }
}

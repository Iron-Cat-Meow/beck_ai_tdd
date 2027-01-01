<?php

declare(strict_types=1);

namespace App\Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Décisions d'architecture rendues exécutables :
 * - le domaine ne dépend ni d'un framework, ni du reste de l'application ;
 * - les montants sont des entiers en centimes, donc aucun flottant.
 */
final class DomaineIsoleTest extends TestCase
{
    public function testLeDomaineRespecteSesRegles(): void
    {
        $violations = [];
        $fichiers = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(dirname(__DIR__, 2).'/src/Domain', \FilesystemIterator::SKIP_DOTS),
        );

        foreach ($fichiers as $fichier) {
            if (!$fichier instanceof \SplFileInfo || 'php' !== $fichier->getExtension()) {
                continue;
            }
            foreach (self::violations((string) file_get_contents($fichier->getPathname())) as $violation) {
                $violations[] = $fichier->getFilename().' : '.$violation;
            }
        }

        self::assertSame([], $violations);
    }

    #[DataProvider('codesInterdits')]
    public function testLeControleDetecteUneViolation(string $code): void
    {
        self::assertNotSame([], self::violations('<?php '.$code));
    }

    /** @return iterable<string, array{string}> */
    public static function codesInterdits(): iterable
    {
        yield 'import Symfony' => ['use Symfony\Component\Uid\Uuid;'];
        yield 'nom Doctrine complet' => ['new \Doctrine\ORM\EntityManager();'];
        yield 'reste de l\'application' => ['use App\Controller\AccueilController;'];
        yield 'type float' => ['function f(float $x) {}'];
        yield 'nombre à virgule' => ['$x = 3.33;'];
    }

    public function testLeControleAccepteDuCodeDeDomaine(): void
    {
        $code = '<?php namespace App\Domain; use App\Domain\Depense; /* Symfony\X 3.33 */ function f(int $centimes): int { return intdiv($centimes, 3); }';

        self::assertSame([], self::violations($code));
    }

    /** @return list<string> */
    private static function violations(string $code): array
    {
        $violations = [];
        foreach (\PhpToken::tokenize($code) as $jeton) {
            if ($jeton->is([\T_NAME_QUALIFIED, \T_NAME_FULLY_QUALIFIED])) {
                $nom = ltrim($jeton->text, '\\').'\\';
                $interdit = 1 === preg_match('/^(Symfony|Doctrine|Twig|App\\\\(?!Domain\\\\))/i', $nom);
            } else {
                $interdit = $jeton->is(\T_DNUMBER) || $jeton->is(\T_DOUBLE_CAST)
                    || ($jeton->is(\T_STRING) && 'float' === strtolower($jeton->text));
            }
            if ($interdit) {
                $violations[] = sprintf('ligne %d, « %s » interdit', $jeton->line, $jeton->text);
            }
        }

        return $violations;
    }
}

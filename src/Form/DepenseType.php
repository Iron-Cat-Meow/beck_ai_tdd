<?php

declare(strict_types=1);

namespace App\Form;

use App\Domain\Centimes;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class DepenseType extends AbstractType
{
    /** @param list<string> $personnes */
    public function __construct(
        #[Autowire(param: 'app.personnes')]
        private readonly array $personnes,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $choix = array_combine($this->personnes, $this->personnes);

        $builder
            ->add('payeur', ChoiceType::class, ['choices' => $choix])
            ->add('montant', TextType::class)
            ->add('participants', ChoiceType::class, [
                'choices' => $choix,
                'multiple' => true,
                'expanded' => true,
            ]);

        $builder->get('montant')->addModelTransformer(new CallbackTransformer(
            // Le formulaire s'ouvre toujours vide : il n'y a aucun montant à afficher.
            static fn (): string => '',
            static function (mixed $texte): int {
                try {
                    return Centimes::depuisTexte(is_string($texte) ? $texte : '');
                } catch (\InvalidArgumentException $erreur) {
                    throw new TransformationFailedException(
                        $erreur->getMessage(),
                        previous: $erreur,
                        invalidMessage: $erreur->getMessage(),
                    );
                }
            },
        ));
    }
}

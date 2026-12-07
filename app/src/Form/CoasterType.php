<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Coaster;
use App\Entity\Park;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class CoasterType extends AbstractType
{
    public function __construct(
        private readonly AuthorizationCheckerInterface $authorizationChecker,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, ['label' => 'Nom'])
            ->add('maxSpeed', null, ['label' => 'Vitesse max. (km/h)'])
            ->add('length', null, ['label' => 'Longueur (m)'])
            ->add('maxHeight', null, ['label' => 'Hauteur max. (m)'])
            ->add('operating', null, ['label' => 'En fonctionnement'])
            ->add('park', EntityType::class, [
                'class' => Park::class,
                'label' => 'Parc',
                'required' => false,
                'placeholder' => '-- Aucun parc --',
            ])
            ->add('categories', EntityType::class, [
                'class' => Category::class,
                'label' => 'Catégories',
                'multiple' => true,
                'expanded' => true, // Affiche des checkboxes
                'required' => false,
                // Tri par ordre alphabétique
                'query_builder' => fn (EntityRepository $er): QueryBuilder => $er->createQueryBuilder('c')
                    ->orderBy('c.name', 'ASC'),
            ])
        ;

        // Seul un administrateur peut décider de la publication
        if ($this->authorizationChecker->isGranted('ROLE_ADMIN')) {
            $builder->add('published', null, [
                'label' => 'Publié',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Coaster::class,
        ]);
    }
}

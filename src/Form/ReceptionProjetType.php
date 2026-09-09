<?php

namespace App\Form;

use App\Entity\ReceptionProjet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReceptionProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateReception', DateType::class, [
                'label' => 'Date de réception des travaux',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('statutReception', ChoiceType::class, [
                'label' => 'Statut de réception',
                'choices' => [
                    'Accepté' => 'ACCEPTE',
                    'Réserves' => 'RESERVES',
                    'Refusé' => 'REFUSE',
                ],
                'placeholder' => 'Choisir un statut',
                'required' => false,
            ])
            ->add('observations', TextareaType::class, [
                'label' => 'Observations',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ReceptionProjet::class,
        ]);
    }
}

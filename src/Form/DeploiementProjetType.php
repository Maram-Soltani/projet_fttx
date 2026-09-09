<?php

namespace App\Form;

use App\Entity\DeploiementProjet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DeploiementProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('entrepriseDeploiement', TextType::class, [
                'label' => 'Entreprise chargée du déploiement',
                'required' => false,
            ])
            ->add('marcheDeploiement', TextType::class, [
                'label' => 'Référence du marché de déploiement',
                'required' => false,
            ])
            ->add('dateDebut', DateType::class, [
                'label' => 'Date de début des travaux',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de fin des travaux',
                'widget' => 'single_text',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DeploiementProjet::class,
        ]);
    }
}

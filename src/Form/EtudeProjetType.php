<?php

namespace App\Form;

use App\Entity\EtudeProjet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtudeProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('potentielTechnique', TextareaType::class, [
                'label' => 'Potentiel technique',
                'required' => false,
            ])
            ->add('potentielCommercial', TextareaType::class, [
                'label' => 'Potentiel commercial',
                'required' => false,
            ])
            ->add('nombreMenages', IntegerType::class, [
                'label' => 'Nombre de ménages (clients)',
                'required' => false,
            ])
            ->add('listeClientsAMigrer', TextareaType::class, [
                'label' => 'Liste des clients à migrer',
                'required' => false,
            ])
            ->add('coutGC', MoneyType::class, [
                'label' => 'Coût du génie civil (DT)',
                'currency' => false,
                'required' => false,
            ])
            ->add('coutPrestation', MoneyType::class, [
                'label' => 'Coût de prestation (DT)',
                'currency' => false,
                'required' => false,
            ])
            ->add('coutMateriel', MoneyType::class, [
                'label' => 'Coût du matériel (DT)',
                'currency' => false,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EtudeProjet::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\ProductionMensuelle;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProductionMensuelleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('mois', DateType::class, [
                'label' => 'Mois',
                'widget' => 'single_text',
                'html5' => true,
                'constraints' => [new NotBlank()],
            ])
            ->add('nombreClientsF0', IntegerType::class, [
                'label' => 'Nombre de clients raccordés (F0) ce mois',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProductionMensuelle::class,
        ]);
    }
}

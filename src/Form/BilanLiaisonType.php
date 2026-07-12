<?php

namespace App\Form;

use App\Entity\BilanLiaison;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BilanLiaisonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('puissanceEmise')
            ->add('sensibiliteRecepteur')
            ->add('longueurLiaison')
            ->add('affaiblissementLineique')
            ->add('nombreConnecteurs')
            ->add('nombreEpissures')
            ->add('margeSecurite', null, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BilanLiaison::class,
        ]);
    }
}

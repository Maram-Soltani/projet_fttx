<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class VerifyCodeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('code', TextType::class, [
            'label' => 'Code reçu par email',
            'attr' => ['maxlength' => 6, 'inputmode' => 'numeric', 'autocomplete' => 'off', 'placeholder' => '000000'],
            'constraints' => [
                new NotBlank(),
                new Length(exactly: 6, exactMessage: 'Le code doit contenir exactement {{ limit }} chiffres.'),
                new Regex(pattern: '/^\d{6}$/', message: 'Le code ne doit contenir que des chiffres.'),
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}

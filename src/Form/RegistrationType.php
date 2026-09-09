<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\Utilisateur;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'constraints' => [
                    new NotBlank(message: 'Le nom est obligatoire.'),
                    new Length(min: 2, max: 100, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.'),
                    new Regex(pattern: '/^[\p{L}\s\'-]+$/u', message: 'Le nom ne doit contenir que des lettres.'),
                ],
            ])
            ->add('prenom', TextType::class, [
                'constraints' => [
                    new NotBlank(message: 'Le prénom est obligatoire.'),
                    new Length(min: 2, max: 100, minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères.'),
                    new Regex(pattern: '/^[\p{L}\s\'-]+$/u', message: 'Le prénom ne doit contenir que des lettres.'),
                ],
            ])
            ->add('email', EmailType::class, [
                'constraints' => [
                    new NotBlank(message: 'L\'email est obligatoire.'),
                    new Email(message: 'Le format de l\'email n\'est pas valide.'),
                ],
            ])
            // Le visiteur choisit son propre rôle, mais UNIQUEMENT parmi
            // Ingénieur/Technicien ou Chef de projet. ROLE_ADMIN n'apparaît
            // jamais ici : le compte admin existe déjà par défaut et les
            // futurs admins ne peuvent être créés que par un admin existant.
            ->add('role', EntityType::class, [
                'class' => Role::class,
                'choice_label' => 'libelle',
                'label' => 'Votre rôle',
                'expanded' => true,
                'multiple' => false,
                'query_builder' => function (\Doctrine\Persistence\ObjectRepository $repository): QueryBuilder {
                    return $repository->createQueryBuilder('r')
                        ->where('r.code IN (:codes)')
                        ->setParameter('codes', ['ROLE_INGENIEUR', 'ROLE_CHEF_PROJET']);
                },
                'constraints' => [new NotBlank(message: 'Veuillez choisir un rôle.')],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false, // ce champ n'est pas lié à l'entité : on le hache nous-même
                'first_options' => ['label' => 'Mot de passe'],
                'second_options' => ['label' => 'Confirmer le mot de passe'],
                'invalid_message' => 'Les deux mots de passe doivent être identiques.',
                'constraints' => [
                    new NotBlank(message: 'Le mot de passe est obligatoire.'),
                    new Length(min: 6, minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}

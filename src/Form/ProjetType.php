<?php

namespace App\Form;

use App\Entity\Projet;
use App\Entity\Region;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class ProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du projet',
                'constraints' => [
                    new NotBlank(message: 'Le nom du projet est obligatoire.'),
                    new Length(min: 3, max: 150, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.'),
                ],
            ])
            ->add('reference', TextType::class, [
                'label' => 'Référence',
                'constraints' => [
                    new NotBlank(message: 'La référence est obligatoire.'),
                    new Regex(pattern: '/^[A-Za-z0-9\-\_]+$/', message: 'La référence ne doit contenir que des lettres, chiffres, tirets ou underscores.'),
                    new Length(min: 3, max: 50, minMessage: 'La référence doit contenir au moins {{ limit }} caractères.'),
                ],
            ])
            ->add('nomClient', TextType::class, [
                'label' => 'Nom du client',
                'required' => false,
                'constraints' => [
                    new Length(max: 150, maxMessage: 'Le nom du client ne peut pas dépasser {{ limit }} caractères.'),
                ],
            ])
            ->add('region', EntityType::class, [
                'class' => Region::class,
                'choice_label' => 'nom',
                'label' => 'Région',
                'placeholder' => 'Choisir une région',
                'required' => false,
            ])
            ->add('localisation', TextType::class, [
                'label' => 'Localisation',
                'required' => false,
                'constraints' => [
                    new Length(max: 200, maxMessage: 'La localisation ne peut pas dépasser {{ limit }} caractères.'),
                ],
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En cours' => 'EN_COURS',
                    'Terminé' => 'TERMINE',
                    'Suspendu' => 'SUSPENDU',
                    'Rejeté' => 'REJETE',
                ],
                'constraints' => [new NotBlank(message: 'Veuillez choisir un statut.')],
            ])
            ->add('phaseActuelle', ChoiceType::class, [
                'label' => 'Phase actuelle',
                'choices' => [
                    '1 · Idée' => 'IDEE',
                    '2 · Étude' => 'ETUDE',
                    '3 · Validation' => 'VALIDATION',
                    '4 · Prérequis' => 'PREREQUIS',
                    '5 · Déploiement' => 'DEPLOIEMENT',
                    '6 · Réception' => 'RECEPTION',
                    '7 · Production' => 'PRODUCTION',
                ],
                'constraints' => [new NotBlank(message: 'Veuillez choisir une phase.')],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'constraints' => [
                    new Length(max: 2000, maxMessage: 'La description ne peut pas dépasser {{ limit }} caractères.'),
                ],
            ])
        ;
        // dateCreation et createdBy ne sont volontairement pas dans le
        // formulaire : ils sont définis automatiquement par le contrôleur
        // (date du jour, utilisateur connecté).
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Projet::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating', ChoiceType::class, [
                'label' => 'Note',
                'choices' => [
                    '⭐ 1 - Très mauvais' => 1,
                    '⭐⭐ 2 - Mauvais' => 2,
                    '⭐⭐⭐ 3 - Moyen' => 3,
                    '⭐⭐⭐⭐ 4 - Bon' => 4,
                    '⭐⭐⭐⭐⭐ 5 - Excellent' => 5,
                ],
                'expanded' => false,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner une note']),
                    new Range([
                        'min' => 1,
                        'max' => 5,
                        'notInRangeMessage' => 'La note doit être entre {{ min }} et {{ max }}',
                    ]),
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Votre commentaire',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez écrire un commentaire']),
                    new Length([
                        'min' => 10,
                        'max' => 1000,
                        'minMessage' => 'Votre commentaire doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Votre commentaire ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 5,
                    'placeholder' => 'Partagez votre expérience avec ce coach...',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}

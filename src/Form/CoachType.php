<?php

namespace App\Form;

use App\Entity\Coach;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CoachType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du coach',
                'attr'  => ['class' => 'form-control', 'placeholder' => 'Entrez le nom'],
            ])
            ->add('specialite', TextType::class, [
                'label' => 'Spécialité',
                'attr'  => ['class' => 'form-control', 'placeholder' => 'Ex: Musculation, Cardio, Yoga…'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Coach::class,
        ]);
    }
}

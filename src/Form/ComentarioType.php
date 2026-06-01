<?php

namespace App\Form;

use App\Entity\Comentario;

use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ComentarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('calificacion', ChoiceType::class, [
                'label' => 'Calificación',
                'choices' => [
                    '5 Estrellas - Excelente' => 5,
                    '4 Estrellas - Muy Bueno' => 4,
                    '3 Estrellas - Bueno' => 3,
                    '2 Estrellas - Regular' => 2,
                    '1 Estrella - Malo' => 1,
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('comentario', TextareaType::class, [
                'label' => 'Tu Opinión',
                'attr' => ['class' => 'form-control', 'rows' => 4, 'placeholder' => '¿Qué te pareció el producto?']
            ]) ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Comentario::class,
        ]);
    }
}

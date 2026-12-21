<?php

namespace App\Form;

use App\Entity\InternshipVacancy;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class InternshipVacancyType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Título de la vacante',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'placeholder' => 'Ej. Pasante Desarrollador de Software',
                ],
            ])
            ->add('area', TextType::class, [
                'label' => 'Área',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'placeholder' => 'Ej. Desarrollo de Software',
                ],
            ])
            ->add('modality', ChoiceType::class, [
                'label' => 'Modalidad',
                'choices' => InternshipVacancy::MODALITIES,
                'attr' => ['class' => 'form-select sc-form-control'],
            ])
            ->add('schedule', TextType::class, [
                'label' => 'Horario / dedicación',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'placeholder' => 'Ej. 20 h/semana · Horario flexible',
                ],
            ])
            ->add('duration', TextType::class, [
                'label' => 'Duración estimada',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'placeholder' => 'Ej. 3 a 6 meses',
                ],
            ])
            ->add('sortOrder', IntegerType::class, [
                'label' => 'Orden de aparición',
                'attr' => ['class' => 'form-control sc-form-control', 'min' => 0],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Descripción del rol y aprendizaje',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'rows' => 4,
                    'placeholder' => 'Describe las actividades, tecnologías y acompañamiento técnico...',
                ],
            ])
            ->add('requirements', TextareaType::class, [
                'label' => 'Requisitos (uno por línea)',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'rows' => 4,
                    'placeholder' => "Estudiante de últimos semestres o recién egresado en Software / Sistemas\nBases en POO, SQL y Git\nConocimientos en PHP/Symfony o JavaScript/React",
                ],
            ])
            ->add('iesNote', TextareaType::class, [
                'label' => 'Nota sobre convenio / afiliación IES',
                'attr' => [
                    'class' => 'form-control sc-form-control',
                    'rows' => 3,
                ],
            ])
            ->add('isPaid', CheckboxType::class, [
                'label' => 'Pasantía remunerada',
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
            ])
            ->add('hasIesAffiliation', CheckboxType::class, [
                'label' => 'Cuenta con convenio/afiliación IES vigente',
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Vacante abierta (visible en /pasantias)',
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InternshipVacancy::class,
        ]);
    }
}

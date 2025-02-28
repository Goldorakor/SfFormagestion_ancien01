<?php

namespace App\Form;

use App\Entity\Session;
use App\Entity\Formation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class SessionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titreSession', TextType::class)
            ->add('accroche', TextareaType::class)
            ->add('nbPlaces', IntegerType::class)
            ->add('dateDebut', null, [
                'widget' => 'single_text',
            ], DateTimeType::class)
            ->add('dateFin', null, [
                'widget' => 'single_text',
            ], DateTimeType::class)
            ->add('formation', EntityType::class, [
                'class' => Formation::class,
                'choice_label' => 'nomFormation',
            ])
            ->add('enregistrer', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Session::class,
        ]);
    }
}



/*
les places de DateTimeType::class sont peut-être celles-là.

->add('dateDebut', null, [
    'widget' => 'single_text',
], DateTimeType::class)
->add('dateFin', null, [
    'widget' => 'single_text',
], DateTimeType::class)


les anciennes places de DateTimeType::class sont celles-là.

->add('dateDebut', DateTimeType::class, null, [
    'widget' => 'single_text',
])
->add('dateFin', DateTimeType::class, null, [
     'widget' => 'single_text',
 ])

*/
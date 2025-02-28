<?php

namespace App\Form;

use App\Entity\Societe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class SocieteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('raisonSociale', TextType::class)
            ->add('statutJuri', TextType::class)
            ->add('adresseSiege', TextType::class)
            ->add('codePostalSiege', TextType::class)
            ->add('villeSiege', TextType::class)
            ->add('paysSiege', TextType::class)
            ->add('adresseFac', TextType::class)
            ->add('codePostalFac', TextType::class)
            ->add('villeFac', TextType::class)
            ->add('paysFac', TextType::class)
            ->add('tel', TextType::class)
            ->add('email', EmailType::class)
            ->add('numSiret', TextType::class)
            ->add('Enregistrer', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Societe::class,
        ]);
    }
}

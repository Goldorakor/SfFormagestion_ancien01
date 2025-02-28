<?php

namespace App\Form;

use App\Entity\Societe;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SocieteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('raisonSociale')
            ->add('statutJuri')
            ->add('adresseSiege')
            ->add('codePostalSiege')
            ->add('villeSiege')
            ->add('paysSiege')
            ->add('adresseFac')
            ->add('codePostalFac')
            ->add('villeFac')
            ->add('paysFac')
            ->add('tel')
            ->add('email')
            ->add('numSiret')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Societe::class,
        ]);
    }
}

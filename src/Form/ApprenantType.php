<?php

namespace App\Form;

use App\Entity\Societe;
use App\Entity\Apprenant;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ApprenantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class)
            ->add('prenom', TextType::class)
            ->add('sexe', TextType::class)
            ->add('adresse', TextType::class)
            ->add('codePostal', TextType::class)
            ->add('ville', TextType::class)
            ->add('pays', TextType::class)
            ->add('tel', TextType::class)
            ->add('email', EmailType::class)
            ->add('dateNaissance', null, [
                'widget' => 'single_text',
            ], DateType::class)
            ->add('metier', TextType::class)
            ->add('societe', EntityType::class, [
                'class' => Societe::class,
                'choice_label' => 'raisonSociale', // si cette ligne est absente, cela renvoie par défaut les infos de la méthode __toString()
            ])
            ->add('enregistrer', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Apprenant::class,
        ]);
    }
}

/*

la place de DateType::class est peut-être celle-là.

->add('dateNaissance', null, [
    'widget' => 'single_text',
], DateType::class)



la place ancienne de DateType::class est celle-là.

->add('dateNaissance', DateType::class, null, [
                'widget' => 'single_text',
            ])

*/


/* video 03 46 00 -> mise en page des formulaires */

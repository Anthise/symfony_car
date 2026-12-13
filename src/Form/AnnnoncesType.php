<?php

namespace App\Form;

use App\Entity\Annnonces;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\UrlType;

class AnnnoncesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque')
            ->add('modele')
            ->add('kilometrage')
            ->add('prix')
            ->add('nombreProprietaires')
            ->add('cylindree')
            ->add('puissance')
            ->add('carburant')
            ->add('anneMiseEnCirculation')
            ->add('description')
            ->add('image', UrlType::class, [
                'label' => 'URL de l’image',
                'required' => false,
            ])
            ->add('transmission')
            ->add('options')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Annnonces::class,
        ]);
    }
}

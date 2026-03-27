<?php

namespace App\Form;

use App\Entity\Event;
use App\Entity\Category;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class EventForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
                        ->add('image', FileType::class, [
        'label' => 'Photo du produit',
        'mapped' => false,  // très important : ne mappe pas directement sur la propriété "image"
        'required' => false,
        'attr' => ['accept' => 'image/*'],
    ])
            ->add('title')
            ->add('categories', EntityType::class, [
                'class' => Category::class,
                'multiple' => true,
                'expanded' => false,
                'choice_label' => 'interface',
                'attr' => ['size' => 2], // UI hint
                'help' => 'Maximum 2 catégories',
            ])
            ->add('description', TextareaType::class)
            ->add('authorName')
            ->add('socialLink');
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}

<?php

    namespace App\Form;

    use App\Entity\Category;
    use App\Entity\Product;
    use Symfony\Bridge\Doctrine\Form\Type\EntityType;
    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\FormBuilderInterface;
    use Symfony\Component\OptionsResolver\OptionsResolver;
    use Symfony\Component\Form\Extension\Core\Type\FileType;

    class ProductForm extends AbstractType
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

                ->add('nom')
                ->add('prix')
                ->add('categorie', EntityType::class, [
                    'class' => Category::class,
                    'choice_label' => 'interface', // c’est plus lisible qu’'id'
        ]);
        }

        public function configureOptions(OptionsResolver $resolver): void
        {
            $resolver->setDefaults([
                'data_class' => Product::class,
            ]);
        }
    }

<?php

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Video;

class VideoForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('videoUrl', TextType::class, [
                'label' => 'URL de la vidéo',
                'required' => false,
            ])
            ->add('videoFile', FileType::class, [
                'label' => 'Fichier vidéo',
                'required' => false,
                'mapped' => false, // important si ce n’est pas stocké dans l'entité directement
            ])
            ->add('videoDescription', TextareaType::class, [
                'label' => 'Description de la vidéo',
                'required' => false,
            ])
            ->add('videoThumbnail', FileType::class, [
                'label' => 'Image d’aperçu',
                'required' => false,
                'mapped' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
         'data_class' => Video::class,
        ]);
    }
}

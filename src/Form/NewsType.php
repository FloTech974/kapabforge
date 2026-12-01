<?php

namespace App\Form;

use App\Entity\News;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class NewsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de l\'actualité',
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu de l\'actualité',
            ])
            ->add('imageFile', VichFileType::class, [
                'label' => 'Image de l\'actualité',
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
            ])
            ->add('isPublished', CheckboxType::class, [
                'label' => 'Publier l\'actualité',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => News::class,
        ]);
    }
}

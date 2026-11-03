<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Direccion;

class DireccionForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('calle', TextType::class,array(
            'label'=>'Calle'
        ))
                ->add('nro', TextType::class,array(
            'label'=>'Numero'
        ))
                ->add('localidad', TextType::class,array(
            'label'=>'Localidad'
        ))
                ->add('provincia', TextType::class,array(
            'label'=>'Provincia'
        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar',
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => Direccion::class,
        ]);
    }

}


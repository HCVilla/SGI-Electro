<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\SubdivisionCliente;

class SubdivisionForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('nombre', TextType::class,array(
            'label'=>'Nombre'
        ))
                ->add('detalle', TextType::class,array(
            'label'=>'Detalle'
        ))
                ->add('responsable', TextType::class,array(
            'label'=>'Responsable del Sector'
        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar',
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => SubdivisionCliente::class,
        ]);
    }

}


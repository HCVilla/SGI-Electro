<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Cliente;

class ClienteForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('nombre', TextType::class,array(
            'label'=>'Nombre'
        ))
                ->add('apellido', TextType::class,array(
            'label'=>'Apellido'
        ))
                ->add('edad', TextType::class,array(
            'label'=>'Edad'
        ))
                 ->add('imagen', TextType::class,array(
            'label'=>'Imagen'
        ))
                 ->add('tipo', ChoiceType::class,array(
                    'label'=>'Tipo',
                     
                    'choices' => [
                        '' => 0,
                        'Cliente' => 1,
                        'Proveedor' => 2
                        ],
        ))
                ->add('email', EmailType::class,array(
            'label'=>'Correo Electrónico'
        ))
                ->add('email2', EmailType::class,array(
            'label'=>'Correo Electrónico Extra'
        ))
                ->add('sexo', ChoiceType::class,array(
                    'label'=>'Sexo',
                    'choices' => [
                        '' => 'Y',
                        'Masculino' => 'M',
                        'Femenino' => 'F'
                    ],
                ))
                ->add('cuit_cuil', TextType::class,array(
            'label'=>'cuit/cuil'
        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar Cliente',
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => Cliente::class,
        ]);
    }

}


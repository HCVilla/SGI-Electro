<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Usuario;

class UsuarioForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('nombre', TextType::class,array(
            'label'=>'Nombre'
        ))
                ->add('apellido', TextType::class,array(
            'label'=>'Apellido'
        ))
                ->add('email', EmailType::class,array(
            'label'=>'Correo Electrónico'
        ))
                ->add('password', PasswordType::class,array(
            'label'=>'Contraseña'
        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar Usuario',
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
        ]);
    }

}


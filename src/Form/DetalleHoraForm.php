<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

use App\Entity\Usuario;
use App\Entity\Cliente;
use App\Entity\SubdivisionCliente;
use App\Entity\DetalleHora;

class DetalleHoraForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('usuario', EntityType::class, array(
                        'class' => Usuario::class,
                        'label' => 'Seleccione usuario',
                        "attr" => array("class" => "form-control"),
                        'choice_label' => 'nombre',
                        'placeholder' => 'Seleccione usuario',
                        'empty_data' => null,
                        'required' => false,
                        ))
                ->add('cliente', EntityType::class, array(
                        'class' => Cliente::class,
                        'label' => 'Seleccione cliente',
                        "attr" => array("class" => "form-control"),
                        'choice_label' => 'nombre',
                        'placeholder' => 'Seleccione cliente',
                        'empty_data' => null,
                        'required' => false,
                        ))
                ->add('subdivision', EntityType::class, array(
                        'class' => SubdivisionCliente::class,
                        'label' => 'Seleccione Area',
                        "attr" => array("class" => "form-control"),
                        'choice_label' => 'nombre',
                        'placeholder' => 'Seleccione Area',
                        'empty_data' => null,
                        'required' => false,
                        ))
                 
                
                ->add('detalle_trabajo', TextType::class,array(
            'label'=>'Detalle del Trabajo'
        ))
                ->add('cantHoras', TextType::class,array(
            'label'=>'horas'
        ))
                ->add('creado', TextType::class,array(
            'label'=>'dia'
        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar',
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => DetalleHora::class,
        ]);
    }

}


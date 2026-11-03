<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\FormTypeInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

use App\Entity\Usuario;
use App\Entity\Cliente;
use App\Entity\SubdivisionCliente;
use App\Entity\Gasto;

class GastoForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void {
        //parent::buildForm($builder, $options);
        $builder->add('detalle', TextareaType::class,array(
            'label'=>'Detalle'
        ))
                ->add('monto', TextType::class,array(
            'label'=>'Monto'
        ))
//                ->add('tipo', ChoiceType::class,array(
//            'label'=>'Tipo de Gasto',                     
//                    'choices' => [
//                        'Cliente' => 'cliente',
//                        'Usuario' => 'usuario'
//                        ],
//                    'placeholder' => 'Ingrese el tipo de Gasto',
//                    'label' => 'Tipo de Gasto',
//        ))
                ->add('fecha_gasto', DateType::class, array(
                            'widget' => 'single_text',
                            // prevents rendering it as type="date", to avoid HTML5 date pickers
                            'html5' => false,
                    
                            'attr' => ['class' => 'js-datepicker'],
        ))
//                ->add('cliente', EntityType::Class, array(
//                        'class' => 'App\Entity\Cliente',
//                        'label' => 'Seleccione cliente',
//                        "attr" => array("class" => "form-control"),
//                        'choice_label' => 'nombre',
//                        'placeholder' => 'Seleccione cliente',
//                        'empty_data' => null,
//                        'required' => false,
//                        ))
                ->add('submit', SubmitType::class,array(
            'label'=>'Guardar Gasto'
        ))
                
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults([
            'data_class' => Gasto::class,
        ]);
    }

}


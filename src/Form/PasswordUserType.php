<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormError; // << important

class PasswordUserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('actualPassword', PasswordType::class, [
                'label'=> "Votre mot de passe actuel",
                'attr' => [
                    'placeholder' => 'Indiquez votre mot de passe actuel',
                ],
                'mapped' => false,
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                // les contraintes peuvent être ici ou dans first_options
                'constraints' => [
                    new Length([
                        'min' => 4,
                        'max' => 30,
                    ]),
                ],
                'first_options' => [
                    'label' => 'Votre nouveau mot de passe',
                    'attr' => [
                        'placeholder' => 'Indiquez votre nouveau mot de passe',
                    ],
                    // écrit automatiquement le hash dans User::password
                    'hash_property_path' => 'password',
                ],
                'second_options' => [
                    'label' => 'Confirmez votre nouveau mot de passe',
                    'attr' => [
                        'placeholder' => 'Confirmez votre nouveau mot de passe',
                    ],
                ],
                 'mapped' => false,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Mettre à jour le mot de passe',
                'attr'  => ['class' => 'btn btn-success'],
            ])
            ->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
                $form = $event->getForm();
                /** @var User $user */
                $user = $form->getData();

                // récupéré depuis les options passées par le contrôleur
                $passwordHasher = $form->getConfig()->getOptions()['passwordHasher'] ?? null;

                // sécurité : si non fourni, on lève une erreur claire
                if ($passwordHasher === null) {
                    $form->addError(new FormError('Service de vérification de mot de passe indisponible.'));
                    return;
                }

                $isValid = $passwordHasher->isPasswordValid(
                    $user,
                    $form->get('actualPassword')->getData()
                );

                if (!$isValid) {
                    $form->get('actualPassword')->addError(
                        new FormError('Votre mot de passe actuel n\'est pas conforme.')
                    );
                }
            });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            
            'passwordHasher' => null,
        ]);
    }
}

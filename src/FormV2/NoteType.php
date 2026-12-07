<?php

namespace App\FormV2;

use App\Entity\Note;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class NoteType extends AbstractType
{
    private const string COLOR_LABEL_KEY = 'a11y_text_color';

    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'title',
            ])
            ->add('contenu', TextareaType::class, [
                'label' => 'note_content',
                'attr' => [
                    'class' => 'd-none',
                    'data-controller' => 'quill-editor',
                    'data-quill-editor-color-label-value' => $this->getColorLabel(),
                ],
            ])
            ->add('bPrive', ChoiceType::class, [
                'label' => 'access',
                'multiple' => false,
                'expanded' => true,
                'choices' => [
                    'private' => true,
                    'shared' => false,
                ],
                'data' => $options['private'],
            ])
        ;
    }

    // Empty until the key is translated in Crowdin, so the raw key is never announced.
    private function getColorLabel(): string
    {
        $label = $this->translator->trans(self::COLOR_LABEL_KEY);

        return self::COLOR_LABEL_KEY === $label ? '' : $label;
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Note::class,
            'private' => true,
        ]);
    }
}

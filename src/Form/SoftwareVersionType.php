<?php

namespace App\Form;

use App\Entity\SoftwareVersion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class SoftwareVersionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label'       => 'Product name',
                'help'        => 'E.g. "MMI Prime CIC" or "LCI MMI PRO NBT".',
                'constraints' => [new NotBlank()],
                'attr'        => ['placeholder' => 'MMI Prime CIC'],
            ])
            ->add('systemVersion', TextType::class, [
                'label'       => 'Software version',
                'help'        => 'Exactly as shown in the MMI, without a leading "v". E.g. "3.3.7.mmipri.c".',
                'constraints' => [new NotBlank()],
                'attr'        => ['placeholder' => '3.3.7.mmipri.c'],
            ])
            ->add('hwType', ChoiceType::class, [
                'label'       => 'Hardware type',
                'help'        => 'The head-unit hardware platform this version targets.',
                'choices'     => [
                    'CIC — older iDrive with rotary controller' => 'CIC',
                    'NBT — next-generation iDrive'              => 'NBT',
                    'EVO — latest iDrive with touch screen'     => 'EVO',
                ],
                'constraints' => [new NotBlank()],
            ])
            ->add('isLci', CheckboxType::class, [
                'label'    => 'LCI (facelift) hardware generation',
                'help'     => 'Tick for LCI units. Leave unticked for standard units.',
                'required' => false,
            ])
            ->add('stLink', UrlType::class, [
                'label'            => 'Download link — ST chip',
                'help'             => 'Google Drive folder URL for ST-chip firmware. Leave blank if not applicable.',
                'required'         => false,
                'default_protocol' => 'https',
                'attr'             => ['placeholder' => 'https://drive.google.com/drive/folders/…'],
            ])
            ->add('gdLink', UrlType::class, [
                'label'            => 'Download link — GD chip',
                'help'             => 'Google Drive folder URL for GD-chip firmware. Leave blank if not applicable.',
                'required'         => false,
                'default_protocol' => 'https',
                'attr'             => ['placeholder' => 'https://drive.google.com/drive/folders/…'],
            ])
            ->add('legacyLink', UrlType::class, [
                'label'            => 'Legacy combined download link (optional)',
                'help'             => 'Older folder containing both chip variants. Usually not needed for new versions.',
                'required'         => false,
                'default_protocol' => 'https',
                'attr'             => ['placeholder' => 'https://drive.google.com/drive/folders/…'],
            ])
            ->add('isLatest', CheckboxType::class, [
                'label'    => 'This is the latest version for this product',
                'help'     => 'Tick when this is the most recent release. Remember to untick the previous latest version for the same product.',
                'required' => false,
            ])
            ->add('save', SubmitType::class, ['label' => 'Save']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SoftwareVersion::class]);
    }
}
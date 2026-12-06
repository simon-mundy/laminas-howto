<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Laminas\Form\Element\Password;
use Laminas\Form\Element\Submit;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\NotEmpty;
use Override;

/**
 * Changes the password of someone who is signed in
 *
 * Whether the current password is right is for the handler or controller to decide.
 *
 * @api
 *
 * @extends AbstractNewPasswordForm<array<string, mixed>>
 */
final class ChangePasswordForm extends AbstractNewPasswordForm implements InputFilterProviderInterface
{
    public const string CURRENT_REJECTED = 'Your current password is incorrect';

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'current_password' => [
                'required'   => true,
                'validators' => [
                    [
                        'name'    => NotEmpty::class,
                        'options' => ['messages' => [NotEmpty::IS_EMPTY => 'Enter your current password']],
                    ],
                ],
            ],
        ];
    }

    #[Override]
    public function init(): void
    {
        parent::init();

        $this->add([
            'name'       => 'current_password',
            'type'       => Password::class,
            'options'    => ['label' => 'Current password'],
            'attributes' => ['id' => 'current_password', 'required' => true, 'autocomplete' => 'current-password'],
        ]);

        $this->addNewPasswordFields('New password', 'Type your new password again');

        $this->add([
            'name'       => 'save',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Change password'],
        ]);
    }

    public function rejectCurrentPassword(): void
    {
        $this->get('current_password')->setMessages([self::CURRENT_REJECTED]);
    }
}

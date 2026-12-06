<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Laminas\Form\Element\Submit;
use Override;

/**
 * Sets a new password for someone who followed a reset link
 *
 * The link's token is not a field: check it before showing or processing the form.
 *
 * @api
 *
 * @extends AbstractNewPasswordForm<array<string, mixed>>
 */
final class ResetPasswordForm extends AbstractNewPasswordForm
{
    #[Override]
    public function init(): void
    {
        parent::init();

        $this->addNewPasswordFields('New password', 'Type your new password again');

        $this->add([
            'name'       => 'save',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Set new password'],
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Forms\Password;

use Laminas\Form\Element\Submit;
use Override;

/**
 * Changes the password of someone who is signed in
 *
 * @api
 *
 * @extends AbstractNewPasswordForm<array<string, mixed>>
 */
final class ChangePasswordForm extends AbstractNewPasswordForm
{
    #[Override]
    public function init(): void
    {
        parent::init();

        $this->addNewPasswordFields('New password', 'Type your new password again');

        $this->add([
            'name'       => 'save',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Change password'],
        ]);
    }

}

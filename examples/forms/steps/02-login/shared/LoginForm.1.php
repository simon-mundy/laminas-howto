<?php

declare(strict_types=1);

namespace App\Forms\Login;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Password;
use Laminas\Form\Element\Submit;
use Override;

/**
 * Collects sign-in details without judging the password
 *
 * The password is neither filtered nor length checked: every character counts, and the rules for
 * choosing a password belong to registration.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class LoginForm extends AbstractCsrfProtectedForm
{
    #[Override]
    public function init(): void
    {
        parent::init();

        $this->add([
            'name'       => 'email',
            'type'       => Email::class,
            'options'    => ['label' => 'Email address'],
            'attributes' => [
                'id'             => 'email',
                'required'       => true,
                'autocomplete'   => 'username',
                'autocapitalize' => 'none',
                'spellcheck'     => 'false',
            ],
        ]);

        $this->add([
            'name'       => 'password',
            'type'       => Password::class,
            'options'    => ['label' => 'Password'],
            'attributes' => ['id' => 'password', 'required' => true, 'autocomplete' => 'current-password'],
        ]);

        $this->add([
            'name'       => 'signin',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Sign in'],
        ]);
    }

}

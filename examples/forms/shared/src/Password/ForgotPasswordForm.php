<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Submit;
use Laminas\InputFilter\InputFilterProviderInterface;
use Override;
use PracticalCode\Forms\Csrf\AbstractCsrfProtectedForm;

/**
 * Asks where to send a password reset link
 *
 * It checks only the format of the address, so the answer cannot reveal who has an account.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class ForgotPasswordForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'email' => [
                'required'      => true,
                'filters'       => [['name' => StringTrim::class]],
                'error_message' => 'Enter an email address in the format name@example.com',
            ],
        ];
    }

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
            'name'       => 'send',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Send reset link'],
        ]);
    }
}

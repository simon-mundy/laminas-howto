<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Login;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Password;
use Laminas\Form\Element\Submit;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\NotEmpty;
use Override;
use PracticalCode\Forms\Csrf\AbstractCsrfProtectedForm;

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
final class LoginForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    public const string CREDENTIALS_REJECTED = 'The email address or password is incorrect';

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'remember' => ['error_message' => 'Choose whether to stay signed in'],
            'email'    => [
                'required'      => true,
                'filters'       => [['name' => StringTrim::class]],
                'error_message' => 'Enter an email address in the format name@example.com',
            ],
            'password' => [
                'required'   => true,
                'validators' => [
                    [
                        'name'    => NotEmpty::class,
                        'options' => ['messages' => [NotEmpty::IS_EMPTY => 'Enter your password']],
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
            'name'       => 'remember',
            'type'       => Checkbox::class,
            'options'    => ['label' => 'Keep me signed in'],
            'attributes' => ['id' => 'remember'],
        ]);

        $this->add([
            'name'       => 'signin',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Sign in'],
        ]);
    }

    /**
     * Report a failed sign-in without revealing whether the account exists.
     */
    public function rejectCredentials(): void
    {
        $this->get('email')->setMessages([self::CREDENTIALS_REJECTED]);
    }
}

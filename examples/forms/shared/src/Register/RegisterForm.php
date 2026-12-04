<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Register;

use Laminas\Filter\StringTrim;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Password;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\AbstractValidator;
use Laminas\Validator\Identical;
use Laminas\Validator\InArray;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\StringLength;
use LaminasHowto\Forms\Csrf\AbstractCsrfProtectedForm;
use LogicException;
use Override;

/**
 * Collects the details for a new account
 *
 * It needs a service, so register RegisterFormFactory with the form element manager.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class RegisterForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    public const int PASSWORD_MIN = 15;

    public const int PASSWORD_MAX = 128;

    private const string FIELD_TO_MATCH = 'password';

    private const string EMAIL_FORMAT = 'Enter an email address in the format name@example.com';

    public function __construct(
        private readonly EmailAvailabilityInterface $emails,
    ) {
        parent::__construct();
    }

    /** @throws LogicException If the email element has been replaced by another type. */
    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'name' => [
                'required'   => true,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    $this->notEmpty('Enter your name'),
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'max'      => 100,
                            'messages' => [StringLength::TOO_LONG => 'Your name must be 100 characters or fewer'],
                        ],
                    ],
                ],
            ],
            // The Email element already trims and checks the format, so these rules are added to its own
            'email'            => [
                'required'   => true,
                'validators' => [
                    // A high priority puts this ahead of the element's format validator
                    [...$this->notEmpty(self::EMAIL_FORMAT), 'priority' => 100],
                    new EmailAvailableValidator($this->emails, $this->email()->getEmailValidator()),
                ],
            ],
            'password'         => [
                'required'   => true,
                'validators' => [
                    $this->notEmpty('Enter a password'),
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'min'      => self::PASSWORD_MIN,
                            'max'      => self::PASSWORD_MAX,
                            'messages' => [
                                StringLength::TOO_SHORT => 'Your password must be at least 15 characters',
                                StringLength::TOO_LONG  => 'Your password must be 128 characters or fewer',
                            ],
                        ],
                    ],
                ],
            ],
            'password_confirm' => [
                'required'   => true,
                'validators' => [
                    $this->notEmpty('Type your password again'),
                    [
                        'name'    => Identical::class,
                        'options' => [
                            'token'    => self::FIELD_TO_MATCH,
                            'messages' => [Identical::NOT_SAME => 'The passwords do not match'],
                        ],
                    ],
                ],
            ],
            // An unticked box submits "0", which the Checkbox element accepts. Only "1" means agreement
            'terms' => [
                'required'      => true,
                'error_message' => 'Agree to the terms to create an account',
                'validators'    => [['name' => InArray::class, 'options' => ['haystack' => ['1']]]],
            ],
        ];
    }

    #[Override]
    public function init(): void
    {
        parent::init();

        $this->add([
            'name'       => 'name',
            'type'       => Text::class,
            'options'    => ['label' => 'Your name'],
            'attributes' => ['id' => 'name', 'required' => true, 'maxlength' => 100, 'autocomplete' => 'name'],
        ]);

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

        $format = $this->email()->getEmailValidator();

        if ($format instanceof AbstractValidator) {
            $format->setMessage(self::EMAIL_FORMAT);
        }

        $this->add([
            'name'       => 'password',
            'type'       => Password::class,
            'options'    => [
                'label' => 'Password',
                'hint'  => 'At least 15 characters. A few unrelated words work well.',
            ],
            'attributes' => [
                'id'           => 'password',
                'required'     => true,
                'minlength'    => self::PASSWORD_MIN,
                'autocomplete' => 'new-password',
            ],
        ]);

        $this->add([
            'name'       => 'password_confirm',
            'type'       => Password::class,
            'options'    => ['label' => 'Type your password again'],
            'attributes' => ['id' => 'password_confirm', 'required' => true, 'autocomplete' => 'new-password'],
        ]);

        $this->add([
            'name'       => 'terms',
            'type'       => Checkbox::class,
            'options'    => ['label' => 'I agree to the terms of service'],
            'attributes' => ['id' => 'terms', 'required' => true],
        ]);

        $this->add([
            'name'       => 'register',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Create account'],
        ]);
    }

    /** @throws LogicException If the email element has been replaced by another type. */
    private function email(): Email
    {
        $element = $this->get('email');

        return $element instanceof Email ? $element : throw new LogicException('The email element is missing');
    }

    /** @return array{name: class-string<NotEmpty>, break_chain_on_failure: true, options: array{messages: array<string, string>}} */
    private function notEmpty(string $message): array
    {
        return [
            'name'                   => NotEmpty::class,
            'break_chain_on_failure' => true,
            'options'                => ['messages' => [NotEmpty::IS_EMPTY => $message]],
        ];
    }
}

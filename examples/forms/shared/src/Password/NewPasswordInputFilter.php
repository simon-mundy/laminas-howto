<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Laminas\InputFilter\InputFilter;
use Laminas\Validator\Identical;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\StringLength;
use Override;

/**
 * The rules for choosing a password, shared by every form that sets one
 *
 * Passwords are never filtered: every character counts. Fetch the filter from the input filter
 * plugin manager, which calls init().
 *
 * @api
 *
 * @extends InputFilter<array<string, mixed>>
 */
final class NewPasswordInputFilter extends InputFilter
{
    public const int MIN = 15;

    public const int MAX = 128;

    private const string FIELD_TO_MATCH = 'password';

    #[Override]
    public function init(): void
    {
        $this->add(
            [
                'required'   => true,
                'validators' => [
                    $this->notEmpty('Enter a password'),
                    [
                        'name'    => StringLength::class,
                        'options' => [
                            'min'      => self::MIN,
                            'max'      => self::MAX,
                            'messages' => [
                                StringLength::TOO_SHORT => 'Your password must be at least %min% characters',
                                StringLength::TOO_LONG  => 'Your password must be %max% characters or fewer',
                            ],
                        ],
                    ],
                ],
            ],
            'password',
        );

        $this->add(
            [
                'required'   => true,
                'validators' => [
                    $this->notEmpty('Enter your password again'),
                    [
                        'name'    => Identical::class,
                        'options' => [
                            'token'    => self::FIELD_TO_MATCH,
                            'messages' => [Identical::NOT_SAME => 'The passwords do not match'],
                        ],
                    ],
                ],
            ],
            'password_confirm',
        );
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

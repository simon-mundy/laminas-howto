<?php

declare(strict_types=1);

namespace App\Forms\Contact;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Filter\StringTrim;
use Laminas\Filter\StripNewlines;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Form\Element\Textarea;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\Regex;
use Laminas\Validator\StringLength;
use Override;

/**
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class ContactForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    private const string NO_MARKUP = '~\A(?!.*(?:</?[a-z][a-z0-9]*(?:\s[^<>]*)?/?>|\[url\b))~is';

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'name'    => [
                'required'   => true,
                'filters'    => [['name' => StripNewlines::class], ['name' => StringTrim::class]],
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
            'email'   => [
                'required'      => true,
                'filters'       => [['name' => StringTrim::class]],
                'validators'    => [['name' => StringLength::class, 'options' => ['max' => 254]]],
                'error_message' => 'Enter an email address in the format name@example.com',
            ],
            'message' => [
                'required'   => true,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    $this->notEmpty('Enter your message'),
                    [
                        'name'                   => StringLength::class,
                        'break_chain_on_failure' => true,
                        'options'                => [
                            'min'      => 10,
                            'max'      => 5000,
                            'messages' => [
                                StringLength::TOO_SHORT => 'Your message must be at least 10 characters',
                                StringLength::TOO_LONG  => 'Your message must be 5,000 characters or fewer',
                            ],
                        ],
                    ],
                    [
                        'name'    => Regex::class,
                        'options' => [
                            'pattern'  => self::NO_MARKUP,
                            'messages' => [Regex::NOT_MATCH => 'Enter your message without HTML or [url] links'],
                        ],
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
                'maxlength'      => 254,
                'autocomplete'   => 'email',
                'autocapitalize' => 'none',
                'spellcheck'     => 'false',
            ],
        ]);

        $this->add([
            'name'       => 'message',
            'type'       => Textarea::class,
            'options'    => ['label' => 'Message', 'hint' => 'Between 10 and 5,000 characters, without HTML.'],
            'attributes' => ['id' => 'message', 'required' => true, 'rows' => 6],
        ]);

        $this->add([
            'name'       => 'send',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Send message'],
        ]);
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

<?php

declare(strict_types=1);

namespace App\Forms\Profile;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use App\Forms\Register\EmailAvailabilityInterface;
use App\Forms\Register\EmailAvailableValidator;
use Laminas\Filter\StringTrim;
use Laminas\Filter\ToNull;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Radio;
use Laminas\Form\Element\Select;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Form\Element\Textarea;
use Laminas\Form\Element\Url;
use Laminas\Hydrator\ReflectionHydrator;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\AbstractValidator;
use Laminas\Validator\NotEmpty;
use Laminas\Validator\Regex;
use Laminas\Validator\StringLength;
use LogicException;
use Override;

/**
 * Edits a Profile object. Bind one before validating
 *
 * It needs a service, so register ProfileFormFactory with the form element manager.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<Profile>
 */
final class ProfileForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    public const array COUNTRIES = [
        'AU' => 'Australia',
        'CA' => 'Canada',
        'GB' => 'United Kingdom',
        'NZ' => 'New Zealand',
        'US' => 'United States',
    ];

    public const array CONTACT = [
        'email' => 'By email',
        'post'  => 'By post',
        'none'  => 'Do not contact me',
    ];

    public const string EMAIL_TAKEN = 'Another account already uses this email address';

    private const string EMAIL_FORMAT = 'Enter an email address in the format name@example.com';

    private const int WEBSITE_MAX = 2048;

    public function __construct(
        private readonly EmailAvailabilityInterface $emails,
    ) {
        parent::__construct();
    }

    /** @throws LogicException If the email element has been replaced by another type. */
    #[Override]
    public function getInputFilterSpecification(): array
    {
        /** @var object|null $profile */
        $profile = $this->getObject();
        $emails  = new OwnAddressAvailability($this->emails, $profile instanceof Profile ? $profile->email : null);

        $available = new EmailAvailableValidator($emails, $this->email()->getEmailValidator());
        $available->setMessage(self::EMAIL_TAKEN, EmailAvailableValidator::TAKEN);

        return [
            'name'    => [
                'required'   => true,
                'filters'    => [['name' => StringTrim::class]],
                'validators' => [
                    $this->notEmpty('Enter your name'),
                    $this->maxLength(100, 'Your name must be 100 characters or fewer'),
                ],
            ],
            'email'   => [
                'required'   => true,
                'validators' => [
                    [...$this->notEmpty(self::EMAIL_FORMAT), 'priority' => 100],
                    $available,
                ],
            ],
            'country' => [
                'required'      => true,
                'error_message' => 'Choose your country',
            ],
            // The Url element also accepts "javascript:" addresses, which are dangerous in a link
            'website' => [
                'required'      => false,
                'filters'       => [['name' => StringTrim::class], $this->emptyToNull()],
                'validators'    => [
                    ['name' => Regex::class, 'options' => ['pattern' => '#\Ahttps?://#i']],
                    ['name' => StringLength::class, 'options' => ['max' => self::WEBSITE_MAX]],
                ],
                'error_message' => 'Enter a web address that starts with http:// or https://',
            ],
            'bio'     => [
                'required'   => false,
                'filters'    => [['name' => StringTrim::class], $this->emptyToNull()],
                'validators' => [$this->maxLength(500, 'Your description must be 500 characters or fewer')],
            ],
            'contact' => [
                'required'      => true,
                'error_message' => 'Choose how we should contact you',
            ],
        ];
    }

    #[Override]
    public function init(): void
    {
        parent::init();

        // Reads and writes the properties of the bound object
        $this->setHydrator(new ReflectionHydrator());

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
                'autocomplete'   => 'email',
                'autocapitalize' => 'none',
                'spellcheck'     => 'false',
            ],
        ]);

        $format = $this->email()->getEmailValidator();

        if ($format instanceof AbstractValidator) {
            $format->setMessage(self::EMAIL_FORMAT);
        }

        $this->add([
            'name'       => 'country',
            'type'       => Select::class,
            'options'    => [
                'label'         => 'Country',
                'empty_option'  => 'Choose a country',
                'value_options' => self::COUNTRIES,
            ],
            'attributes' => ['id' => 'country', 'required' => true, 'autocomplete' => 'country'],
        ]);

        $this->add([
            'name'       => 'website',
            'type'       => Url::class,
            'options'    => ['label' => 'Website (optional)', 'hint' => 'For example, https://example.com.'],
            'attributes' => ['id' => 'website', 'maxlength' => self::WEBSITE_MAX, 'autocomplete' => 'url'],
        ]);

        $this->add([
            'name'       => 'bio',
            'type'       => Textarea::class,
            'options'    => ['label' => 'About you (optional)', 'hint' => 'Up to 500 characters.'],
            'attributes' => ['id' => 'bio', 'rows' => 4],
        ]);

        $this->add([
            'name'       => 'contact',
            'type'       => Radio::class,
            'options'    => ['label' => 'How should we contact you?', 'value_options' => self::CONTACT],
            'attributes' => ['id' => 'contact', 'required' => true],
        ]);

        $this->add([
            'name'       => 'save',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Save changes'],
        ]);
    }

    /** @throws LogicException If the email element has been replaced by another type. */
    private function email(): Email
    {
        $element = $this->get('email');

        return $element instanceof Email ? $element : throw new LogicException('The email element is missing');
    }

    /** @return array{name: class-string<ToNull>, options: array{type: int}} */
    private function emptyToNull(): array
    {
        return ['name' => ToNull::class, 'options' => ['type' => ToNull::TYPE_STRING]];
    }

    /** @return array{name: class-string<StringLength>, options: array{max: int, messages: array<string, string>}} */
    private function maxLength(int $max, string $message): array
    {
        return [
            'name'    => StringLength::class,
            'options' => ['max' => $max, 'messages' => [StringLength::TOO_LONG => $message]],
        ];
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

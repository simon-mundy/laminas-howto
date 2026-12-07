<?php

declare(strict_types=1);

namespace App\Forms\Contact;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Form\Element\Textarea;
use Override;

/**
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class ContactForm extends AbstractCsrfProtectedForm
{
    #[Override]
    public function init(): void
    {
        parent::init();

        $this->add([
            'name'       => 'name',
            'type'       => Text::class,
            'options'    => ['label' => 'Your name'],
            'attributes' => ['id' => 'name', 'autocomplete' => 'name'],
        ]);

        $this->add([
            'name'       => 'email',
            'type'       => Email::class,
            'options'    => ['label' => 'Email address'],
            'attributes' => [
                'id'             => 'email',
                'autocomplete'   => 'email',
                'autocapitalize' => 'none',
                'spellcheck'     => 'false',
            ],
        ]);

        $this->add([
            'name'       => 'message',
            'type'       => Textarea::class,
            'options'    => ['label' => 'Message'],
            'attributes' => ['id' => 'message', 'rows' => 6],
        ]);

        $this->add([
            'name'       => 'send',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Send message'],
        ]);
    }

}

<?php

declare(strict_types=1);

namespace App\Auth;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Form\Element\Submit;
use Override;

/**
 * A button that signs out. It is a form so that it is sent with POST and a CSRF token
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class SignOutForm extends AbstractCsrfProtectedForm
{
    public const string EXPIRED = 'That page had expired. Try signing out again.';

    #[Override]
    public function init(): void
    {
        parent::init();

        $this->setAttribute('action', '/logout');

        $this->add([
            'name'       => 'signout',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Sign out'],
        ]);
    }
}

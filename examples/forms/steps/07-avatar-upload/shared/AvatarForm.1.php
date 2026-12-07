<?php

declare(strict_types=1);

namespace App\Forms\Avatar;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Form\Element\File;
use Laminas\Form\Element\Submit;
use Override;

/**
 * Uploads one profile photo
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class AvatarForm extends AbstractCsrfProtectedForm
{
    #[Override]
    public function init(): void
    {
        parent::init();

        $this->add([
            'name'       => 'avatar',
            'type'       => File::class,
            'options'    => ['label' => 'Profile photo'],
            'attributes' => ['id' => 'avatar'],
        ]);

        $this->add([
            'name'       => 'upload',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Upload photo'],
        ]);
    }
}

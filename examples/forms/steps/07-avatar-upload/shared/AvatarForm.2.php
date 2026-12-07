<?php

declare(strict_types=1);

namespace App\Forms\Avatar;

use App\Forms\Csrf\AbstractCsrfProtectedForm;
use Laminas\Form\Element\File;
use Laminas\Form\Element\Submit;
use Laminas\InputFilter\FileInput;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\File\UploadFile;
use Override;

use function array_is_list;
use function is_array;

/**
 * Uploads one profile photo
 *
 * Give it each request through setSubmission(), which takes the photo from the uploaded files only.
 *
 * @api
 *
 * @extends AbstractCsrfProtectedForm<array<string, mixed>>
 */
final class AvatarForm extends AbstractCsrfProtectedForm implements InputFilterProviderInterface
{
    private const string CHOOSE = 'Choose an image to upload';

    private const string FAILED = 'The image could not be received. Try again later';

    private const string TOO_LARGE = 'The image must be 1MB or smaller';

    #[Override]
    public function getInputFilterSpecification(): array
    {
        return [
            'avatar' => [
                'type'       => FileInput::class,
                'required'   => true,
                'validators' => [
                    // Listed first so that these messages replace the ones FileInput would add
                    [
                        'name'                   => UploadFile::class,
                        'break_chain_on_failure' => true,
                        'options'                => [
                            'messages' => [
                                UploadFile::NO_FILE        => self::CHOOSE,
                                UploadFile::ATTACK         => self::CHOOSE,
                                UploadFile::FILE_NOT_FOUND => self::CHOOSE,
                                UploadFile::INI_SIZE       => self::TOO_LARGE,
                                UploadFile::FORM_SIZE      => self::TOO_LARGE,
                                UploadFile::PARTIAL        => 'The upload was interrupted. Choose the image again',
                                UploadFile::NO_TMP_DIR     => self::FAILED,
                                UploadFile::CANT_WRITE     => self::FAILED,
                                UploadFile::EXTENSION      => self::FAILED,
                                UploadFile::UNKNOWN        => self::FAILED,
                            ],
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
            'name'       => 'avatar',
            'type'       => File::class,
            'options'    => [
                'label' => 'Profile photo',
                'hint'  => 'JPEG, PNG or WebP, up to 1MB, and between 100 and 4000 pixels on each side.',
            ],
            'attributes' => [
                'id'       => 'avatar',
                'accept'   => 'image/jpeg,image/png,image/webp',
                'required' => true,
            ],
        ]);

        $this->add([
            'name'       => 'upload',
            'type'       => Submit::class,
            'attributes' => ['value' => 'Upload photo'],
        ]);
    }

    /**
     * @param array<array-key, mixed> $fields The posted fields
     * @param array<array-key, mixed> $files The uploaded files, as PSR-7 objects or in the shape of $_FILES
     */
    public function setSubmission(array $fields, array $files): bool
    {
        /** @var mixed $file */
        $file = $files['avatar'] ?? '';
        // Always replaced, so a posted field cannot pose as an upload. '' is reported as nothing chosen
        $fields['avatar'] = is_array($file) && array_is_list($file) ? '' : $file;

        $this->setData($fields);

        return true;
    }
}

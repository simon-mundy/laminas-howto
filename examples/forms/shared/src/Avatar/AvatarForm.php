<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Avatar;

use Laminas\Form\Element\File;
use Laminas\Form\Element\Submit;
use Laminas\InputFilter\FileInput;
use Laminas\InputFilter\InputFilterProviderInterface;
use Laminas\Validator\File\ImageSize;
use Laminas\Validator\File\MimeType;
use Laminas\Validator\File\Size;
use Laminas\Validator\File\UploadFile;
use Override;
use PracticalCode\Forms\Csrf\AbstractCsrfProtectedForm;

use function array_is_list;
use function is_array;

/**
 * Uploads one profile photo
 *
 * Give it each request through setSubmission(), which takes the photo from the uploaded files only.
 * The fileinfo extension reads the type of the file from its contents.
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

    private const string UNREADABLE = 'The image could not be read. Choose another';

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
                    [
                        'name'                   => Size::class,
                        'break_chain_on_failure' => true,
                        'options'                => [
                            'max'      => '1MB',
                            'messages' => [
                                Size::TOO_BIG   => self::TOO_LARGE,
                                Size::NOT_FOUND => self::UNREADABLE,
                            ],
                        ],
                    ],
                    // Reads the contents. The file name and the type sent by the browser prove nothing
                    [
                        'name'                   => MimeType::class,
                        'break_chain_on_failure' => true,
                        'options'                => [
                            'mimeType' => ['image/jpeg', 'image/png', 'image/webp'],
                            'messages' => [
                                MimeType::FALSE_TYPE   => 'Choose a JPEG, PNG or WebP image',
                                MimeType::NOT_DETECTED => self::UNREADABLE,
                                MimeType::NOT_READABLE => self::UNREADABLE,
                            ],
                        ],
                    ],
                    [
                        'name'    => ImageSize::class,
                        'options' => [
                            'minWidth'  => 100,
                            'minHeight' => 100,
                            'maxWidth'  => 4000,
                            'maxHeight' => 4000,
                            'messages'  => [
                                ImageSize::WIDTH_TOO_SMALL  => 'The image must be at least %minwidth% pixels wide',
                                ImageSize::WIDTH_TOO_BIG    => 'The image must be %maxwidth% pixels wide or less',
                                ImageSize::HEIGHT_TOO_SMALL => 'The image must be at least %minheight% pixels tall',
                                ImageSize::HEIGHT_TOO_BIG   => 'The image must be %maxheight% pixels tall or less',
                                ImageSize::NOT_DETECTED     => self::UNREADABLE,
                                ImageSize::NOT_READABLE     => self::UNREADABLE,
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
     * @return bool False if PHP dropped the request for being too large, which leaves nothing to validate
     */
    public function setSubmission(array $fields, array $files): bool
    {
        // PHP empties both when a request is larger than post_max_size
        if ([] === $fields && [] === $files) {
            $this->get('avatar')->setMessages([self::TOO_LARGE]);

            return false;
        }

        /** @var mixed $file */
        $file = $files['avatar'] ?? '';
        // Always replaced, so a posted field cannot pose as an upload. '' is reported as nothing chosen
        $fields['avatar'] = is_array($file) && array_is_list($file) ? '' : $file;

        $this->setData($fields);

        return true;
    }
}

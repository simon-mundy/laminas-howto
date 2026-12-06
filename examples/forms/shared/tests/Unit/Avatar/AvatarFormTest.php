<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Avatar;

use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Avatar\AvatarForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

use const UPLOAD_ERR_NO_FILE;

#[Group('unit')]
final class AvatarFormTest extends TestCase
{
    private AvatarForm $form;

    #[Test]
    public function acceptsFilesOnlyOnceItIsPrepared(): void
    {
        $this->form->prepare();

        static::assertSame('multipart/form-data', $this->form->getAttribute('enctype'));
    }

    #[Test]
    public function discardsAPostedPhotoWhenNothingWasUploaded(): void
    {
        $this->form->setSubmission(['avatar' => 'posted'], []);

        static::assertSame('', $this->form->get('avatar')->getValue());
    }

    #[Test]
    public function reportsARequestThatPhpDropped(): void
    {
        $accepted = $this->form->setSubmission([], []);

        static::assertFalse($accepted);
        static::assertSame(['avatar' => ['The image must be 1MB or smaller']], $this->form->getMessages());
    }

    #[Test]
    public function takesThePhotoFromTheUploads(): void
    {
        $upload = ['name' => '', 'type' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0];

        $accepted = $this->form->setSubmission(['avatar' => 'posted'], ['avatar' => $upload, 'csrf' => $upload]);

        static::assertTrue($accepted);
        static::assertSame($upload, $this->form->get('avatar')->getValue());
        static::assertNotSame($upload, $this->form->get('csrf')->getValue());
    }

    #[Test]
    public function treatsSeveralPhotosAsNothingChosen(): void
    {
        $this->form->setSubmission([], ['avatar' => [['tmp_name' => '/tmp/x']]]);

        static::assertSame('', $this->form->get('avatar')->getValue());
    }

    #[Override]
    protected function setUp(): void
    {
        $this->form = new AvatarForm();
        $this->form->init();
        $this->form->setCsrfGuard(new FakeCsrfGuard());
    }
}

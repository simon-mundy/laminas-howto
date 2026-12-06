<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PracticalCode\Forms\Csrf\CsrfValidator;

use const UPLOAD_ERR_INI_SIZE;
use const UPLOAD_ERR_NO_FILE;
use const UPLOAD_ERR_PARTIAL;

/**
 * Behaviour every framework's photo page must show. Successful uploads need a real request, which
 * the browser tests send
 */
abstract class AbstractAvatarScenarios extends AbstractPageScenarios
{
    /** @return array<string, array{string, string, string}> */
    public static function accessibleAttributes(): array
    {
        return [
            'multipart form' => ['form', 'enctype', 'multipart/form-data'],
            'file input'     => ['#avatar', 'type', 'file'],
            'accepted types' => ['#avatar', 'accept', 'image/jpeg,image/png,image/webp'],
            'described'      => ['#avatar', 'aria-describedby', 'avatar-hint'],
        ];
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function rejectedUploads(): array
    {
        $none = new FakeUpload(UPLOAD_ERR_NO_FILE);

        return [
            'nothing chosen'     => [['avatar' => $none], 'Choose an image to upload'],
            'over the PHP limit' => [
                ['avatar' => new FakeUpload(UPLOAD_ERR_INI_SIZE)],
                'The image must be 1MB or smaller',
            ],
            'interrupted'        => [['avatar' => new FakeUpload(UPLOAD_ERR_PARTIAL)], 'The upload was interrupted'],
            'several files'      => [['avatar' => [$none, $none]], 'Choose an image to upload'],
            'nested file name'   => [['avatar' => ['x' => $none]], 'Choose an image to upload'],
            'another field name' => [['photo' => $none], 'Choose an image to upload'],
        ];
    }

    /** @param array<string, mixed> $files */
    #[Test]
    #[DataProvider('rejectedUploads')]
    public function explainsWhyAnUploadWasRejected(array $files, string $message): void
    {
        $token = $this->token($this->request('GET', '/avatar')['body']);
        $page  = $this->request('POST', '/avatar', ['csrf' => $token], $files);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString($message, $page['body']);
        static::assertSame('true', $this->attribute($page['body'], '#avatar', 'aria-invalid'));
        static::assertSame('avatar-hint avatar-error', $this->attribute($page['body'], '#avatar', 'aria-describedby'));
    }

    #[Test]
    public function ignoresAPostedFieldPosingAsAnUpload(): void
    {
        $token  = $this->token($this->request('GET', '/avatar')['body']);
        $forged = ['tmp_name' => '/etc/hosts'];
        $page   = $this->request('POST', '/avatar', ['csrf' => $token, 'avatar' => $forged]);

        static::assertSame(200, $page['status']);
        static::assertStringContainsString('Choose an image to upload', $page['body']);
    }

    #[Test]
    public function marksTheFileAsRequired(): void
    {
        $page = $this->request('GET', '/avatar');

        static::assertTrue($this->element($page['body'], '#avatar')->hasAttribute('required'));
    }

    #[Test]
    public function refusesAnUploadWithoutTheCsrfToken(): void
    {
        $page = $this->request(
            'POST',
            '/avatar',
            ['csrf' => 'wrong'],
            ['avatar' => new FakeUpload(UPLOAD_ERR_NO_FILE)],
        );

        static::assertSame(200, $page['status']);
        static::assertStringContainsString(CsrfValidator::MESSAGE, $page['body']);
    }

    #[Test]
    #[DataProvider('accessibleAttributes')]
    public function rendersAFileFieldPeopleCanUse(string $selector, string $attribute, string $expected): void
    {
        $page = $this->request('GET', '/avatar');

        static::assertSame($expected, $this->attribute($page['body'], $selector, $attribute));
    }

    #[Test]
    public function saysTheImageIsTooLargeWhenPhpDroppedTheRequest(): void
    {
        $page = $this->request('POST', '/avatar');

        static::assertStringContainsString('The image must be 1MB or smaller', $page['body']);
        static::assertStringNotContainsString(CsrfValidator::MESSAGE, $page['body']);
    }
}

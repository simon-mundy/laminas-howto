<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PracticalCode\FormsTest\TestAsset\AbstractPageScenarios;
use PracticalCode\FormsTest\TestAsset\FakeUpload;
use PracticalCode\FormsTest\Trait\CreatesImagesTrait;

use const UPLOAD_ERR_OK;

/**
 * PSR-7 uploads can be built in a test, so the checks on the contents of a file are covered here
 */
#[Group('integration')]
#[Group('handler')]
final class AvatarUploadTest extends AbstractPageScenarios
{
    use CreatesImagesTrait;
    use DispatchesRequestsTrait;

    /** @return array<string, array{int, int, int}> */
    public static function acceptedImages(): array
    {
        return [
            'smallest' => [100, 100, 0],
            'largest'  => [4000, 4000, 1_048_576],
        ];
    }

    /** @return array<string, array{string}> */
    public static function otherFormats(): array
    {
        return [
            'JPEG' => [__DIR__ . '/../../../shared/tests/TestAsset/images/photo.jpg'],
            'WebP' => [__DIR__ . '/../../../shared/tests/TestAsset/images/photo.webp'],
        ];
    }

    /** @return array<string, array{int, int, int, string}> */
    public static function rejectedImages(): array
    {
        return [
            'one byte too big' => [200, 200, 1_048_577, 'The image must be 1MB or smaller'],
            'too narrow'       => [99, 200, 0, 'The image must be at least 100 pixels wide'],
            'too wide'         => [4001, 200, 0, 'The image must be 4000 pixels wide or less'],
            'too short'        => [200, 99, 0, 'The image must be at least 100 pixels tall'],
            'too tall'         => [200, 4001, 0, 'The image must be 4000 pixels tall or less'],
        ];
    }

    #[Test]
    #[DataProvider('acceptedImages')]
    public function acceptsAnImageWithinTheLimits(int $width, int $height, int $bytes): void
    {
        $page = $this->upload($this->createPng($width, $height, $bytes));

        static::assertSame([303, '/avatar'], [$page['status'], $page['location']]);
        static::assertStringContainsString('Received your new photo: ', $this->request('GET', '/avatar')['body']);
    }

    #[Test]
    #[DataProvider('otherFormats')]
    public function acceptsTheOtherFormats(string $path): void
    {
        $page = $this->upload($path);

        static::assertSame([303, '/avatar'], [$page['status'], $page['location']]);
    }

    #[Test]
    public function judgesAFileByItsContentsRatherThanItsName(): void
    {
        $page = $this->upload($this->createFile('Not an image, whatever it is called'));

        static::assertStringContainsString('Choose a JPEG, PNG or WebP image', $page['body']);
    }

    #[Test]
    #[DataProvider('rejectedImages')]
    public function refusesAnImageOutsideTheLimits(int $width, int $height, int $bytes, string $message): void
    {
        $page = $this->upload($this->createPng($width, $height, $bytes));

        static::assertStringContainsString($message, $page['body']);
    }

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }

    #[Override]
    protected function tearDown(): void
    {
        $this->removeImages();
    }

    /** @return array{status: int, location: string, referrer: string, body: string} */
    private function upload(string $path): array
    {
        $token = $this->token($this->request('GET', '/avatar')['body']);

        return $this->request(
            'POST',
            '/avatar',
            ['csrf' => $token],
            ['avatar' => new FakeUpload(UPLOAD_ERR_OK, $path)],
        );
    }
}

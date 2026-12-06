<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Test;
use PracticalCode\FormsTest\TestAsset\AbstractPageScenarios;
use PracticalCode\FormsTest\TestAsset\FakeUpload;
use PracticalCode\FormsTest\Trait\CreatesImagesTrait;

use const UPLOAD_ERR_OK;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class AvatarUploadTest extends AbstractPageScenarios
{
    use CreatesImagesTrait;
    use RunsApplicationTrait;

    #[Test]
    public function refusesAFileThatDidNotArriveAsAnUpload(): void
    {
        $token  = $this->token($this->request('GET', '/avatar')['body']);
        $upload = new FakeUpload(UPLOAD_ERR_OK, $this->createPng(200, 200));
        $page   = $this->request('POST', '/avatar', ['csrf' => $token], ['avatar' => $upload]);

        static::assertStringContainsString('Choose an image to upload', $page['body']);
    }

    #[Override]
    protected function setUp(): void
    {
        $this->resetSession();
    }

    #[Override]
    protected function tearDown(): void
    {
        $this->removeImages();
        $this->resetSession();
    }
}

<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use function filesize;

use const UPLOAD_ERR_OK;

/**
 * An uploaded file as a test describes it. Each application turns it into the shape its requests use
 */
final readonly class FakeUpload
{
    public function __construct(
        public int $error = UPLOAD_ERR_OK,
        public string $path = '',
    ) {}

    public function size(): int
    {
        return '' === $this->path ? 0 : (int) filesize($this->path);
    }

    /** @return array{name: string, type: string, tmp_name: string, error: int, size: int} */
    public function toPhpArray(): array
    {
        return [
            'name'     => 'photo.png',
            'type'     => 'image/png',
            'tmp_name' => $this->path,
            'error'    => $this->error,
            'size'     => $this->size(),
        ];
    }
}

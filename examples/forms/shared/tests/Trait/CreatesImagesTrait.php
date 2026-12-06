<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Trait;

use function file_put_contents;
use function max;
use function pack;
use function str_repeat;
use function strlen;
use function sys_get_temp_dir;
use function tempnam;
use function unlink;

/**
 * Writes temporary files for upload tests. Call removeImages() from tearDown()
 */
trait CreatesImagesTrait
{
    /** @var list<string> */
    private array $images = [];

    private function createFile(string $contents): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'upload');
        file_put_contents($path, $contents);
        $this->images[] = $path;

        return $path;
    }

    /** Writes only the header of a PNG, which is all that the type and dimensions are read from */
    private function createPng(int $width, int $height, int $bytes = 0): string
    {
        $png = "\x89PNG\r\n\x1a\n" . pack('N', 13) . 'IHDR' . pack('NNCCCCCN', $width, $height, 8, 2, 0, 0, 0, 0);

        return $this->createFile($png . str_repeat("\0", max(0, $bytes - strlen($png))));
    }

    private function removeImages(): void
    {
        foreach ($this->images as $path) {
            unlink($path);
        }

        $this->images = [];
    }
}

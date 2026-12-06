<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\TestAsset;

use Override;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use SensitiveParameter;

use function hash_equals;

final class FakeCsrfGuard implements CsrfGuardInterface
{
    private int $issued = 0;

    /** @var array<string, string> */
    private array $current = [];

    #[Override]
    public function generate(string $key): string
    {
        return $this->current[$key] = 'token-' . ++$this->issued;
    }

    #[Override]
    public function validate(string $key, #[SensitiveParameter] string $token): bool
    {
        $expected = $this->current[$key] ?? null;
        unset($this->current[$key]);

        return null !== $expected && hash_equals($expected, $token);
    }
}

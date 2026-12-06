<?php

declare(strict_types=1);

namespace Application\Csrf;

use Laminas\Session\Container;
use Override;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use SensitiveParameter;

use function bin2hex;
use function hash_equals;
use function is_string;
use function random_bytes;

/** @api */
final readonly class SessionCsrfGuard implements CsrfGuardInterface
{
    public function __construct(
        private Container $session,
    ) {}

    #[Override]
    public function generate(string $key): string
    {
        $token = bin2hex(random_bytes(32));
        $this->session->offsetSet($key, $token);

        return $token;
    }

    #[Override]
    public function validate(string $key, #[SensitiveParameter] string $token): bool
    {
        /** @var mixed $expected */
        $expected = $this->session->offsetGet($key);
        $this->session->offsetUnset($key);

        return is_string($expected) && hash_equals($expected, $token);
    }
}

<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Override;
use SensitiveParameter;

use function hash;
use function hash_equals;

/**
 * Accepts a single hard-coded token, so that the example can be tried. Replace it with your token storage
 *
 * The token is "demo-reset-token". Only its hash is kept, as your storage should.
 *
 * @api
 */
final class DemoResetTokenLookup implements ResetTokenLookupInterface
{
    private const string TOKEN_HASH = '49aa6134750dec3a09830296a87a731a519d46688b6617e336fca4c6c1eebedf';

    #[Override]
    public function accountFor(#[SensitiveParameter] string $token): ?string
    {
        return hash_equals(self::TOKEN_HASH, hash('sha256', $token)) ? 'sam@example.com' : null;
    }
}

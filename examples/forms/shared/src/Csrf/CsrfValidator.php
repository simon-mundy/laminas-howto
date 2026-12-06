<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Csrf;

use Laminas\Validator\AbstractValidator;
use Override;

use function is_string;

/** @api */
final class CsrfValidator extends AbstractValidator
{
    public const string INVALID = 'csrfInvalid';

    public const string MESSAGE = 'This form has expired. Please submit it again.';

    /**
     * @mago-expect analysis:missing-property-type The parent declares this property without a type
     *
     * @var array<string, string>
     */
    protected $messageTemplates = [
        self::INVALID => self::MESSAGE,
    ];

    public function __construct(
        private readonly CsrfGuardInterface $guard,
        private readonly string $key,
    ) {
        parent::__construct();
    }

    #[Override]
    public function isValid(mixed $value): bool
    {
        if (is_string($value) && $this->guard->validate($this->key, $value)) {
            return true;
        }

        $this->error(self::INVALID);

        return false;
    }
}

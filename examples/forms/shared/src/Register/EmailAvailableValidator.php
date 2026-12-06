<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Register;

use Laminas\Validator\AbstractValidator;
use Laminas\Validator\ValidatorInterface;
use Override;

use function is_string;

/**
 * Rejects an address that already has an account
 *
 * Only well formed addresses are looked up. Anything else is left for the format validator to report.
 *
 * @api
 */
final class EmailAvailableValidator extends AbstractValidator
{
    public const string TAKEN = 'emailTaken';

    public const string MESSAGE = 'An account already uses this email address. Sign in instead';

    /**
     * @mago-expect analysis:missing-property-type The parent declares this property without a type
     *
     * @var array<string, string>
     */
    protected $messageTemplates = [
        self::TAKEN => self::MESSAGE,
    ];

    public function __construct(
        private readonly EmailAvailabilityInterface $emails,
        private readonly ValidatorInterface $format,
    ) {
        parent::__construct();
    }

    #[Override]
    public function isValid(mixed $value): bool
    {
        if (! is_string($value) || ! $this->format->isValid($value) || $this->emails->isAvailable($value)) {
            return true;
        }

        $this->error(self::TAKEN);

        return false;
    }
}

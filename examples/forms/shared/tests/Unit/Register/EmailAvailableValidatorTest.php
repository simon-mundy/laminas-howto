<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Register;

use Laminas\Validator\ValidatorInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Register\EmailAvailableValidator;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;

use function array_values;

#[Group('unit')]
final class EmailAvailableValidatorTest extends TestCase
{
    private SpyEmailAvailability $emails;

    /** @return array<string, array{mixed, bool}> */
    public static function valuesLeftToTheFormatValidator(): array
    {
        return [
            'not a string'       => [['sam@example.com'], true],
            'rejected as format' => [SpyEmailAvailability::TAKEN, false],
        ];
    }

    #[Test]
    public function acceptsAnAvailableAddress(): void
    {
        static::assertTrue($this->validator(true)->isValid('alex@example.com'));
    }

    #[Test]
    #[DataProvider('valuesLeftToTheFormatValidator')]
    public function doesNotLookUpWhatIsNotAnAddress(mixed $value, bool $wellFormed): void
    {
        $this->validator($wellFormed)->isValid($value);

        static::assertSame([], $this->emails->lookups);
    }

    #[Test]
    public function explainsThatAnAddressIsTaken(): void
    {
        $validator = $this->validator(true);

        static::assertFalse($validator->isValid(SpyEmailAvailability::TAKEN));
        static::assertSame([EmailAvailableValidator::MESSAGE], array_values($validator->getMessages()));
    }

    protected function setUp(): void
    {
        $this->emails = new SpyEmailAvailability();
    }

    private function validator(bool $wellFormed): EmailAvailableValidator
    {
        $format = static::createStub(ValidatorInterface::class);
        $format->method('isValid')->willReturn($wellFormed);

        return new EmailAvailableValidator($this->emails, $format);
    }
}

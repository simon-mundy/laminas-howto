<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Contact;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Contact\ContactForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;

use function array_keys;
use function array_values;
use function str_repeat;

#[Group('unit')]
final class ContactFormTest extends TestCase
{
    private ContactForm $form;

    private FakeCsrfGuard $guard;

    /** @return array<string, array{string, string, string}> */
    public static function errorMessages(): array
    {
        return [
            'blank name'      => ['name', '', 'Enter your name'],
            'long name'       => ['name', str_repeat('a', 101), 'Your name must be 100 characters or fewer'],
            'blank email'     => ['email', '', 'Enter an email address in the format name@example.com'],
            'malformed email' => ['email', 'sam', 'Enter an email address in the format name@example.com'],
            'blank message'   => ['message', '', 'Enter your message'],
            'short message'   => ['message', 'Hi', 'Your message must be at least 10 characters'],
            'long message'    => ['message', str_repeat('a', 5001), 'Your message must be 5,000 characters or fewer'],
            'forged token'    => ['csrf', 'forged', 'This form has expired. Please submit it again.'],
            'missing token'   => ['csrf', '', 'This form has expired. Please submit it again.'],
        ];
    }

    /** @return array<string, array{string, string}> */
    public static function invalidFields(): array
    {
        return [
            'blank name'      => ['name', '   '],
            'long name'       => ['name', str_repeat('a', 101)],
            'blank email'     => ['email', ''],
            'malformed email' => ['email', 'sam'],
            'short message'   => ['message', 'Hi'],
            'long message'    => ['message', str_repeat('a', 5001)],
            'wrong token'     => ['csrf', 'forged'],
            'missing token'   => ['csrf', ''],
        ];
    }

    #[Test]
    public function acceptsAndTrimsACompleteMessage(): void
    {
        $this->form->setData($this->input(['name' => '  Sam  ']));

        static::assertTrue($this->form->isValid());
        static::assertSame('Sam', $this->form->getData()['name']);
    }

    #[Test]
    #[DataProvider('errorMessages')]
    public function explainsHowToFixAnError(string $field, string $value, string $message): void
    {
        $this->form->setData($this->input([$field => $value]));
        $this->form->isValid();

        static::assertSame([$message], array_values($this->form->get($field)->getMessages()));
    }

    #[Test]
    public function offersAFreshTokenAfterAFailedSubmission(): void
    {
        $this->form->setData($this->input(['message' => 'Hi']));
        $this->form->isValid();
        $fresh = $this->form->get('csrf')->getValue();

        static::assertTrue($this->guard->validate(ContactForm::class, $fresh));
    }

    #[Test]
    #[DataProvider('invalidFields')]
    public function rejectsAnInvalidField(string $field, string $value): void
    {
        $this->form->setData($this->input([$field => $value]));

        static::assertFalse($this->form->isValid());
        static::assertSame([$field], array_keys($this->form->getMessages()));
    }

    protected function setUp(): void
    {
        $this->guard = new FakeCsrfGuard();
        $this->form  = new ContactForm();
        $this->form->init();
        $this->form->setCsrfGuard($this->guard);
    }

    /**
     * @param array<string, string> $overrides
     * @return array<string, string>
     */
    private function input(array $overrides = []): array
    {
        return [
            'csrf'    => $this->guard->generate(ContactForm::class),
            'name'    => 'Sam',
            'email'   => 'sam@example.com',
            'message' => 'I would like to know more.',
            ...$overrides,
        ];
    }
}

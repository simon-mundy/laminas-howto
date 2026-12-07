<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Contact;

use App\Forms\Contact\ContactForm;
use AppTest\Forms\TestAsset\FakeCsrfGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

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
            'html message'    => [
                'message',
                '<b>Cheap pills</b> for sale',
                'Enter your message without HTML or [url] links',
            ],
            'forged token'    => ['csrf', 'forged', 'This form has expired. Please submit it again.'],
            'missing token'   => ['csrf', '', 'This form has expired. Please submit it again.'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function honestMessages(): array
    {
        return [
            'heart'                 => ['I <3 your site, call me'],
            'comparison'            => ['Is a<b in your price list?'],
            'address in brackets'   => ['Write to <sam@example.com> please'],
            'plain link'            => ['I read https://example.com/page today'],
            'several lines of text' => ["Hello,\n\nPlease call me."],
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
            'long email'      => ['email', str_repeat('a', 243) . '@example.com'],
            'short message'   => ['message', 'Hi'],
            'long message'    => ['message', str_repeat('a', 5001)],
            'html link'       => ['message', '<a href="https://spam.example">Buy now</a>'],
            'self-closed tag' => ['message', 'Look at this <br/> please'],
            'forum link'      => ['message', '[url=https://spam.example]Buy now[/url]'],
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
    #[DataProvider('honestMessages')]
    public function acceptsAnHonestMessageUnchanged(string $message): void
    {
        $this->form->setData($this->input(['message' => $message]));

        static::assertTrue($this->form->isValid());
        static::assertSame($message, $this->form->getData()['message']);
    }

    #[Test]
    public function acceptsTheLongestEmailAddress(): void
    {
        $this->form->setData($this->input(['email' => str_repeat('a', 242) . '@example.com']));

        static::assertTrue($this->form->isValid());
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

    #[Test]
    public function removesLineBreaksFromTheName(): void
    {
        $this->form->setData($this->input(['name' => "Sam\r\nBcc: other@example.com"]));

        static::assertTrue($this->form->isValid());
        static::assertSame('SamBcc: other@example.com', $this->form->getData()['name']);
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

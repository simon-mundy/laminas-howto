<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Register;

use Laminas\Form\Element;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Register\EmailAvailableValidator;
use PracticalCode\Forms\Register\RegisterForm;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;
use SensitiveParameter;

use function array_values;
use function str_repeat;

#[Group('unit')]
final class RegisterFormTest extends TestCase
{
    private SpyEmailAvailability $emails;

    private RegisterForm $form;

    private FakeCsrfGuard $guard;

    /** @return array<string, array{string, string, string}> */
    public static function errorMessages(): array
    {
        $format = 'Enter an email address in the format name@example.com';

        return [
            'blank name'      => ['name', '', 'Enter your name'],
            'long name'       => ['name', str_repeat('a', 101), 'Your name must be 100 characters or fewer'],
            'blank email'     => ['email', '', $format],
            'spaces as email' => ['email', '   ', $format],
            'malformed email' => ['email', 'sam', $format],
            'taken email'     => ['email', SpyEmailAvailability::TAKEN, EmailAvailableValidator::MESSAGE],
            'blank password'  => ['password', '', 'Enter a password'],
            'short password'  => ['password', str_repeat('a', 14), 'Your password must be at least 15 characters'],
            'short, 28 bytes' => ['password', str_repeat('é', 14), 'Your password must be at least 15 characters'],
            'long password'   => ['password', str_repeat('a', 129), 'Your password must be 128 characters or fewer'],
            'no confirmation' => ['password_confirm', '', 'Enter your password again'],
            'mismatch'        => ['password_confirm', 'something else entirely', 'The passwords do not match'],
            'terms unticked'  => ['terms', '0', 'Agree to the terms to create an account'],
            'terms missing'   => ['terms', '', 'Agree to the terms to create an account'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function goodPasswords(): array
    {
        return [
            'shortest allowed'   => [str_repeat('a', 15)],
            'longest allowed'    => [str_repeat('a', 128)],
            'multibyte'          => [str_repeat('é', 128)],
            'surrounding spaces' => ['  spaced out words  '],
        ];
    }

    #[Test]
    #[DataProvider('goodPasswords')]
    public function acceptsAndKeepsAnyLongEnoughPassword(
        #[SensitiveParameter]
        string $password,
    ): void {
        $this->form->setData($this->input(['password' => $password, 'password_confirm' => $password]));

        static::assertTrue($this->form->isValid());
        static::assertSame($password, $this->form->getData()['password']);
    }

    #[Test]
    public function doesNotLookUpAMalformedAddress(): void
    {
        $this->form->setData($this->input(['email' => 'sam']));
        $this->form->isValid();

        static::assertSame([], $this->emails->lookups);
    }

    #[Test]
    #[DataProvider('errorMessages')]
    public function explainsHowToFixAnErrorWithOneMessage(string $field, string $value, string $message): void
    {
        $this->form->setData($this->input([$field => $value]));
        $this->form->isValid();

        static::assertSame([$message], array_values($this->form->get($field)->getMessages()));
    }

    #[Test]
    public function looksUpTheTrimmedAddress(): void
    {
        $this->form->setData($this->input(['email' => '  alex@example.com  ']));
        $this->form->isValid();

        static::assertSame(['alex@example.com'], $this->emails->lookups);
    }

    #[Test]
    public function neverSendsEitherPasswordBackToTheBrowser(): void
    {
        $this->form->setData($this->input());
        $this->form->isValid();
        $this->form->prepare();

        static::assertSame(
            ['', ''],
            [$this->form->get('password')->getValue(), $this->form->get('password_confirm')->getValue()],
        );
    }

    #[Test]
    public function refusesToBuildRulesWhenTheEmailElementWasReplaced(): void
    {
        $this->form->add(new Element('email'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The email element is missing');

        $this->form->getInputFilterSpecification();
    }

    protected function setUp(): void
    {
        $this->emails = new SpyEmailAvailability();
        $this->guard  = new FakeCsrfGuard();
        $this->form   = new RegisterForm($this->emails);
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
            'csrf'             => $this->guard->generate(RegisterForm::class),
            'name'             => 'Alex',
            'email'            => 'alex@example.com',
            'password'         => 'correct horse battery staple',
            'password_confirm' => 'correct horse battery staple',
            'terms'            => '1',
            ...$overrides,
        ];
    }
}

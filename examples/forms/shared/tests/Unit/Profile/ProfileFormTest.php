<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Profile;

use Laminas\Form\Element;
use Laminas\Form\Element\Url;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Profile\Profile;
use PracticalCode\Forms\Profile\ProfileForm;
use PracticalCode\Forms\Register\EmailAvailableValidator;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;

use function array_keys;
use function array_values;
use function get_object_vars;
use function str_repeat;

#[Group('unit')]
final class ProfileFormTest extends TestCase
{
    private SpyEmailAvailability $emails;

    private ProfileForm $form;

    private FakeCsrfGuard $guard;

    private Profile $profile;

    /** @return array<string, array{string, string, string}> */
    public static function errorMessages(): array
    {
        $format  = 'Enter an email address in the format name@example.com';
        $website = 'Enter a web address that starts with http:// or https://';

        return [
            'blank name'       => ['name', '', 'Enter your name'],
            'long name'        => ['name', str_repeat('a', 101), 'Your name must be 100 characters or fewer'],
            'blank email'      => ['email', '', $format],
            'malformed email'  => ['email', 'sam', $format],
            'taken email'      => ['email', SpyEmailAvailability::TAKEN, EmailAvailableValidator::MESSAGE],
            'no country'       => ['country', '', 'Choose your country'],
            'unknown country'  => ['country', 'XX', 'Choose your country'],
            'script address'   => ['website', 'javascript:alert(1)', $website],
            'data address'     => ['website', 'data:text/html,hello', $website],
            'other protocol'   => ['website', 'ftp://example.com', $website],
            'no protocol'      => ['website', 'example.com', $website],
            'long description' => ['bio', str_repeat('a', 501), 'Your description must be 500 characters or fewer'],
            'no preference'    => ['contact', '', 'Choose how we should contact you'],
            'unknown choice'   => ['contact', 'pigeon', 'Choose how we should contact you'],
        ];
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
    public function fillsTheFieldsFromTheBoundObject(): void
    {
        static::assertSame('sam@example.com', $this->form->get('email')->getValue());
    }

    #[Test]
    public function leavesTheObjectAloneWhenTheInputIsInvalid(): void
    {
        $this->form->setData($this->input(['name' => 'Changed', 'country' => 'XX']));
        $this->form->isValid();

        static::assertSame('Sam', $this->profile->name);
    }

    #[Test]
    public function letsPeopleKeepTheirOwnAddressWithoutLookingItUp(): void
    {
        $this->profile->email = SpyEmailAvailability::TAKEN;
        $this->form->setData($this->input(['email' => 'Taken@Example.com']));

        static::assertTrue($this->form->isValid());
        static::assertSame([], $this->emails->lookups);
    }

    #[Test]
    public function looksUpANewAddress(): void
    {
        $this->form->setData($this->input(['email' => 'new@example.com']));

        static::assertTrue($this->form->isValid());
        static::assertSame(['new@example.com'], $this->emails->lookups);
    }

    #[Test]
    public function refusesToBuildRulesWhenTheEmailElementWasReplaced(): void
    {
        $this->form->add(new Element('email'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The email element is missing');

        $this->form->getInputFilterSpecification();
    }

    /** Why the form adds its own protocol rule */
    #[Test]
    public function theUrlElementAloneAcceptsScriptAddresses(): void
    {
        static::assertTrue(
            new Url('website')->getValidator()
                ->isValid('javascript:alert(1)'),
        );
    }

    #[Test]
    public function turnsEmptyOptionalFieldsIntoNull(): void
    {
        $this->profile->website = 'https://example.com';
        $this->profile->bio     = 'Hello';
        $this->form->setData($this->input(['website' => '', 'bio' => '   ']));

        static::assertTrue($this->form->isValid());
        static::assertSame([null, null], [$this->profile->website, $this->profile->bio]);
    }

    #[Test]
    public function writesFilteredValuesIntoTheBoundObject(): void
    {
        $this->form->setData($this->input([
            'name'    => '  Samantha  ',
            'website' => 'https://example.com',
            'contact' => 'post',
        ]));
        $this->form->isValid();

        static::assertSame($this->profile, $this->form->getData());
        static::assertSame(
            ['Samantha', 'https://example.com', 'post'],
            [$this->profile->name, $this->profile->website, $this->profile->contact],
        );
    }

    #[Test]
    public function writesOnlyTheDeclaredFieldsToTheObject(): void
    {
        $this->form->setData([...$this->input(), 'role' => 'administrator']);
        $this->form->isValid();

        static::assertSame(
            ['name', 'email', 'country', 'website', 'bio', 'contact'],
            array_keys(get_object_vars($this->profile)),
        );
    }

    protected function setUp(): void
    {
        $this->emails  = new SpyEmailAvailability();
        $this->guard   = new FakeCsrfGuard();
        $this->profile = new Profile(
            name: 'Sam',
            email: 'sam@example.com',
            country: 'AU',
        );
        $this->form = new ProfileForm($this->emails);
        $this->form->init();
        $this->form->setCsrfGuard($this->guard);
        $this->form->bind($this->profile);
    }

    /**
     * @param array<string, string> $overrides
     * @return array<string, string>
     */
    private function input(array $overrides = []): array
    {
        return [
            'csrf'    => $this->guard->generate(ProfileForm::class),
            'name'    => 'Sam',
            'email'   => 'sam@example.com',
            'country' => 'NZ',
            'website' => '',
            'bio'     => '',
            'contact' => 'email',
            'save'    => 'Save changes',
            ...$overrides,
        ];
    }
}

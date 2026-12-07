<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\View;

use App\Forms\View\PrepareFormPresentation;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\Hidden;
use Laminas\Form\Element\Radio;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Form\ElementInterface;
use Laminas\Form\Fieldset;
use Laminas\Form\Form;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function array_map;

#[Group('unit')]
final class PrepareFormPresentationTest extends TestCase
{
    private Form $form;

    private PrepareFormPresentation $prepare;

    /** @return array<string, array{string, array<string, mixed>, string|null}> */
    public static function descriptions(): array
    {
        return [
            'a hint'            => ['hinted', [], 'hinted-hint'],
            'an error'          => ['plain', ['plain' => ['Enter it']], 'plain-error'],
            'a hint and error'  => ['hinted', ['hinted' => ['Enter it']], 'hinted-hint hinted-error'],
            'nothing to say'    => ['plain', [], null],
            'a checkbox error'  => ['agree', ['agree' => ['Tick it']], 'agree-error'],
            'a group of radios' => ['size', ['size' => ['Choose one']], null],
        ];
    }

    /** @param array<string, mixed> $messages */
    #[Test]
    #[DataProvider('descriptions')]
    public function connectsAFieldToItsHintAndError(string $name, array $messages, ?string $expected): void
    {
        $this->form->setMessages($messages);

        ($this->prepare)($this->form);

        static::assertSame($expected, $this->form->get($name)->getAttribute('aria-describedby'));
    }

    #[Test]
    public function describesAFieldInsideAFieldset(): void
    {
        $this->form->setMessages(['address' => ['street' => ['Enter the street']]]);

        ($this->prepare)($this->form);

        static::assertSame('street-error', $this->fieldset()->get('street')->getAttribute('aria-describedby'));
    }

    #[Test]
    public function givesTheSameResultWhenAskedTwice(): void
    {
        $this->form->setMessages(['hinted' => ['Enter it']]);

        ($this->prepare)($this->form);
        ($this->prepare)($this->form);

        static::assertSame('hinted-hint hinted-error', $this->form->get('hinted')->getAttribute('aria-describedby'));
    }

    #[Test]
    public function keepsADescriptionTheFormSetItself(): void
    {
        $this->form->get('send')->setAttribute('aria-describedby', 'note');

        ($this->prepare)($this->form);

        static::assertSame('note', $this->form->get('send')->getAttribute('aria-describedby'));
    }

    #[Test]
    public function leavesAHiddenFieldAlone(): void
    {
        $this->form->setMessages(['token' => ['Expired']]);

        ($this->prepare)($this->form);

        static::assertNull($this->form->get('token')->getAttribute('aria-invalid'));
    }

    #[Test]
    public function listsEveryProblemWithTheNameOfItsFieldset(): void
    {
        $this->form->setMessages([
            'plain'   => ['Enter it'],
            'address' => ['street' => ['Enter the street']],
        ]);

        $problems = ($this->prepare)($this->form);

        static::assertSame(
            [
                ['plain',           'Enter it'],
                ['address[street]', 'Address: Enter the street'],
            ],
            array_map(
                static fn(array $problem): array => [$problem[0]->getName(), $problem[1]],
                $problems,
            ),
        );
    }

    #[Test]
    public function listsNothingForAFormWithoutProblems(): void
    {
        static::assertSame([], ($this->prepare)($this->form));
    }

    #[Test]
    public function marksOnlyTheFieldsInErrorAsInvalid(): void
    {
        $this->form->setMessages(['size' => ['Choose one']]);

        ($this->prepare)($this->form);

        static::assertSame('true', $this->form->get('size')->getAttribute('aria-invalid'));
        static::assertNull($this->form->get('plain')->getAttribute('aria-invalid'));
    }

    #[Override]
    protected function setUp(): void
    {
        $this->prepare = new PrepareFormPresentation();
        $this->form    = new Form();

        $this->form->add($this->element(new Text('plain')));
        $this->form->add($this->element(new Text('hinted'))->setOption('hint', 'A hint'));
        $this->form->add($this->element(new Checkbox('agree')));
        $this->form->add($this->element(new Radio('size'))->setOption('value_options', ['s' => 'Small']));
        $this->form->add($this->element(new Hidden('token')));
        $this->form->add($this->element(new Submit('send')));

        $address = new Fieldset('address');
        $address->setLabel('Address');
        $address->add($this->element(new Text('street')));
        $this->form->add($address);
    }

    private function element(ElementInterface $element): ElementInterface
    {
        return $element->setAttribute('id', (string) $element->getName());
    }

    private function fieldset(): Fieldset
    {
        $address = $this->form->get('address');
        static::assertInstanceOf(Fieldset::class, $address);

        return $address;
    }
}

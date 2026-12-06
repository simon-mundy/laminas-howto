<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Csrf;

use ArrayIterator;
use Laminas\Form\Element;
use Laminas\Form\Element\Captcha;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\DateSelect;
use Laminas\Form\Element\Email;
use Laminas\Form\Element\File;
use Laminas\Form\Element\MultiCheckbox;
use Laminas\Form\Element\Radio;
use Laminas\Form\Element\Select;
use Laminas\Form\Element\Submit;
use Laminas\Form\Element\Text;
use Laminas\Form\ElementInterface;
use Laminas\Form\Fieldset;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\FormsTest\TestAsset\FakeCsrfGuard;
use PracticalCode\FormsTest\TestAsset\UninitialisedForm;

#[Group('unit')]
final class AbstractCsrfProtectedFormTest extends TestCase
{
    /** @return array<string, array{ElementInterface}> */
    public static function listElements(): array
    {
        $multiple = new Select('field');
        $multiple->setAttribute('multiple', true);
        $files = new File('field');
        $files->setAttribute('multiple', true);

        return [
            'checkboxes'      => [new MultiCheckbox('field')],
            'multiple select' => [$multiple],
            'multiple files'  => [$files],
            'captcha'         => [new Captcha('field')],
        ];
    }

    /** @return array<string, array{ElementInterface}> */
    public static function singleValueElements(): array
    {
        // Several addresses still arrive as one piece of text
        $emails = new Email('field');
        $emails->setAttribute('multiple', true);

        return [
            'text'     => [new Text('field')],
            'checkbox' => [new Checkbox('field')],
            'radio'    => [new Radio('field')],
            'select'   => [new Select('field')],
            'button'   => [new Submit('field')],
            'emails'   => [$emails],
            'one file' => [new File('field')],
        ];
    }

    #[Test]
    public function acceptsDataFromAnIterator(): void
    {
        $form = new UninitialisedForm();
        $form->add(new Text('field'));

        $form->setData(new ArrayIterator(['field' => 'kept']));

        static::assertSame('kept', $form->get('field')->getValue());
    }

    #[Test]
    #[DataProvider('listElements')]
    public function keepsAListSentToAnElementThatTakesOne(ElementInterface $element): void
    {
        $form = new UninitialisedForm();
        $form->add($element);

        $form->setData(['field' => ['x']]);

        static::assertSame(['x'], $form->get('field')->getValue());
    }

    #[Test]
    public function keepsOneFileInTheShapeOfPhpUploads(): void
    {
        $form = new UninitialisedForm();
        $form->add(new File('field'));
        $upload = ['name' => 'photo.png', 'tmp_name' => '/tmp/x', 'error' => 0];

        $form->setData(['field' => $upload]);

        static::assertSame($upload, $form->get('field')->getValue());
    }

    #[Test]
    public function leavesDateSelectsToReadTheirParts(): void
    {
        $form = new UninitialisedForm();
        $form->add(new DateSelect('field'));

        $form->setData(['field' => ['year' => '2027', 'month' => '1', 'day' => '2']]);

        static::assertSame('2027-01-02', $form->get('field')->getValue());
    }

    #[Test]
    public function leavesTheDataOfFieldsetsAlone(): void
    {
        $fieldset = new Fieldset('group');
        $fieldset->add(new Text('inner'));
        $form = new UninitialisedForm();
        $form->add($fieldset);

        $form->setData(['group' => ['inner' => 'kept']]);

        static::assertSame('kept', $fieldset->get('inner')->getValue());
    }

    #[Test]
    public function refusesToProtectAFormWhoseCsrfElementWasReplaced(): void
    {
        $form = new UninitialisedForm();
        $form->add(new Element('csrf'));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The csrf element is missing');

        $form->setCsrfGuard(new FakeCsrfGuard());
    }

    #[Test]
    #[DataProvider('singleValueElements')]
    public function treatsAListSentToASingleValueElementAsNotSent(ElementInterface $element): void
    {
        $form     = new UninitialisedForm();
        $original = $element->getValue();
        $form->add($element);

        $form->setData(['field' => ['x']]);

        static::assertSame($original, $form->get('field')->getValue());
    }
}

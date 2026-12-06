<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use Laminas\Form\Element\Password;
use PracticalCode\Forms\Csrf\AbstractCsrfProtectedForm;

use function sprintf;

/**
 * Base class for forms in which someone chooses a password
 *
 * Subclasses call addNewPasswordFields() from init(). Their own rules still go in
 * getInputFilterSpecification(), which is added to the shared ones.
 *
 * @api
 *
 * @template TData
 *
 * @extends AbstractCsrfProtectedForm<TData>
 */
abstract class AbstractNewPasswordForm extends AbstractCsrfProtectedForm
{
    protected function addNewPasswordFields(string $label, string $confirmLabel): void
    {
        $hint = sprintf('At least %d characters. A few unrelated words work well.', NewPasswordInputFilter::MIN);
        $inputFilters = $this->getFormFactory()->getInputFilterFactory()->getInputFilterManager();
        $this->setInputFilter($inputFilters->get(NewPasswordInputFilter::class));

        $this->add([
            'name'       => 'password',
            'type'       => Password::class,
            'options'    => ['label' => $label, 'hint' => $hint],
            'attributes' => [
                'id'           => 'password',
                'required'     => true,
                'minlength'    => NewPasswordInputFilter::MIN,
                'autocomplete' => 'new-password',
            ],
        ]);

        $this->add([
            'name'       => 'password_confirm',
            'type'       => Password::class,
            'options'    => ['label' => $confirmLabel],
            'attributes' => ['id' => 'password_confirm', 'required' => true, 'autocomplete' => 'new-password'],
        ]);
    }
}

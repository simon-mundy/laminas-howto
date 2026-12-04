<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Password;

use Laminas\Form\Element\Password;
use LaminasHowto\Forms\Csrf\AbstractCsrfProtectedForm;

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
        $inputFilters = $this->getFormFactory()->getInputFilterFactory()->getInputFilterManager();
        $this->setInputFilter($inputFilters->get(NewPasswordInputFilter::class));

        $this->add([
            'name'       => 'password',
            'type'       => Password::class,
            'options'    => ['label' => $label, 'hint' => 'At least 15 characters. A few unrelated words work well.'],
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

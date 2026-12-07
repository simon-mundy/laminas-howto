<?php

declare(strict_types=1);

namespace App\Forms\View;

use Laminas\Form\Element\MultiCheckbox;
use Laminas\Form\ElementInterface;
use Laminas\Form\FieldsetInterface;
use Laminas\Form\Form;

use function implode;

/**
 * View helper that gets a form ready to be shown accessibly
 *
 * It prepares the form, marks each field in error as invalid, and connects each field to its hint
 * and error message. A template shows these with the ids "{id}-hint" and "{id}-error". Calling it
 * again changes nothing.
 *
 * @api
 */
final class PrepareFormPresentation
{
    private function describe(FieldsetInterface $fieldset): void
    {
        foreach ($fieldset as $field) {
            if ($field instanceof FieldsetInterface) {
                $this->describe($field);
                continue;
            }

            if ('hidden' !== $field->getAttribute('type')) {
                $this->describeField($field);
            }
        }
    }

    private function describeField(ElementInterface $field): void
    {
        $id          = (string) $field->getAttribute('id');
        $describedBy = [];

        if ($field->getOption('hint') !== null) {
            $describedBy[] = "{$id}-hint";
        }

        if ($field->getMessages() !== []) {
            $describedBy[] = "{$id}-error";
            $field->setAttribute('aria-invalid', 'true');
        }

        // A group of radios or checkboxes is described by its surrounding fieldset instead
        if ([] !== $describedBy && ! $field instanceof MultiCheckbox) {
            $field->setAttribute('aria-describedby', implode(' ', $describedBy));
        }
    }

    /**
     * Messages are nested the way the fields are, so each fieldset is followed down to its fields
     *
     * @param array<array-key, mixed> $messages
     * @return list<array{ElementInterface, string}>
     */
    private function problems(FieldsetInterface $fieldset, array $messages, string $context): array
    {
        $problems = [];

        /** @var array<array-key, mixed> $found */
        foreach ($messages as $name => $found) {
            $field = $fieldset->get((string) $name);

            if ($field instanceof FieldsetInterface) {
                $label  = (string) $field->getLabel();
                $within = '' === $label ? $context : "{$context}{$label}: ";

                foreach ($this->problems($field, $found, $within) as $problem) {
                    $problems[] = $problem;
                }

                continue;
            }

            /** @var string $message */
            foreach ($found as $message) {
                $problems[] = [$field, $context . $message];
            }
        }

        return $problems;
    }

    /**
     * @return list<array{ElementInterface, string}> Every problem, with the field it belongs to
     */
    public function __invoke(Form $form): array
    {
        $form->prepare();
        $this->describe($form);

        return $this->problems($form, $form->getMessages(), '');
    }
}

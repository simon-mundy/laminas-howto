# Polish

Before calling it done, we'll make the form accessible and check for common mistakes.

## Step 10: Make it accessible

The form works, and now we want it to work well for everyone, including people who use a screen reader or only a keyboard. This is where we replace the quick `formRow()` approach from [step 2](build.md#step-2-write-a-template).

`formRow()` doesn't show hints, flag a field as wrong with `aria-invalid`, or connect an error message to its field with `aria-describedby`. It also puts errors after the field, where they're easy to miss. The [field partial](../00-setup.md#accessible-field-and-error-templates) from your component setup does all of these, helped by `prepareFormPresentation()`, which now takes the place of `$form->prepare()`. It prepares the form as before, and also connects each field to its hint and error.

We also add an error summary at the top, which lists every problem with a link to each field, tell visitors that all fields are required, and start the page title with "Error:" when something needs fixing.

```php+html title="shared/templates/contact.phtml" hl_lines="11-12 14 22 26-28"
--8<-- "examples/forms/steps/01-contact/shared/contact.3.phtml"
```

Reload the page and the hint under "Message" now appears. Fill in your name and email address, type `Hi` as the message and send. You'll see the summary at the top, with the matching error just above the field.

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"No element by the name of \[csrf\] found in form":** either you created the form with `new ContactForm()`, so `init()` never ran, or your `init()` doesn't call `parent::init()`. Fetch the form from the `FormElementManager`, and keep `parent::init()` as its first line.
- **Stray spaces or line breaks in your emails:** you're reading values straight from the request, which skips your [filters][filter]. Use `getData()`.
- **Entries longer than your form allows:** the limit is only in an HTML attribute, which is easily bypassed. Add a [validator][validator] that enforces it too.
- **Visitors forgetting what a field was for:** you've used placeholder text in place of a label, and it disappears as they type. Give every field a label.
- **A class or template "not found":** a file isn't where your application looks for it. Check it against the folders in your [component setup](../00-setup.md).

[filter]: ../../glossary.md#filter "A rule that tidies a value before it’s checked, such as trimming spaces."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

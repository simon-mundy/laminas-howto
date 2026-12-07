# Polish

Before calling it done, we'll make the form accessible, look at how it fits together and check for common mistakes.

## Step 9: Make it accessible

The form works, and now we want it to work well for everyone, including people who use a screen reader or only a keyboard. This is where we replace the quick `formRow()` approach from [step 2](build.md#step-2-write-a-template).

`formRow()` doesn't show hints, flag a field as wrong with `aria-invalid`, or connect an error message to its field with `aria-describedby`. It also puts errors after the field, where they're easy to miss. The [field partial](../00-setup.md#accessible-field-and-error-templates) from your component setup does all of these.

We also add an error summary at the top, which lists every problem with a link to each field, tell visitors that all fields are required, and start the page title with "Error:" when something needs fixing.

```php+html title="shared/templates/contact.phtml" hl_lines="12 14 22 26-28"
--8<-- "examples/forms/steps/01-contact/shared/contact.3.phtml"
```

Reload the page and the hint under "Message" now appears. Send a short message and you'll see the summary, with the matching error just above the field.

## How it works

Your form is built from two descriptions, and it helps to keep them apart in your mind. The **elements** describe what appears on the page: labels, hints and attributes. The **[input filter][input-filter]** describes the data you're willing to accept.

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- Creating the form with `new ContactForm()` in your application. `init()` is never called, so the form comes out empty. Fetch it from the `FormElementManager` instead.
- Leaving out `parent::init()`. Your form loses its [CSRF][csrf] protection, and you'll see an error when the guard is passed in.
- Reading the values straight from the request instead of using `getData()`. This skips your [filters][filter].
- Setting a limit only in an HTML attribute. It's easily bypassed, so add a [validator][validator] that enforces it too.
- Using placeholder text in place of a label. It disappears as soon as someone starts typing.

[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[filter]: ../../glossary.md#filter "A rule that tidies a value before it’s checked, such as trimming spaces."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

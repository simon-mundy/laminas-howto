# Polish

Before calling it done, we'll make sure people can keep their own email address but not take someone else's, then look at what's left to do before real people use the form.

## Step 10: Let people keep their own address

Two accounts can't share an email address, so a changed address must be checked, just as the registration form checks a new one. We use the lookup, stand-in and validator from [the registration form](../03-register/check-email.md#step-5-ask-whether-an-address-is-taken) as they are.

There's a catch. A plain lookup reports the person's own address as taken, as it does belong to an account: theirs. The stand-in treats `sam@example.com` as taken, so Sam couldn't save the form without changing it.

`OwnAddressAvailability` solves this by wrapping another lookup. If the address is the person's own, compared ignoring case, it answers "available" without asking. Otherwise it passes the question on. It implements the same interface, so the validator doesn't know the difference.

```php title="shared/src/Profile/OwnAddressAvailability.php"
--8<-- "examples/forms/shared/src/Profile/OwnAddressAvailability.php"
```

Save it in your `Forms/Profile/` folder.

## Step 11: Give the form the lookup

As with the registration form, the form receives the lookup in its constructor. To know the person's own address, it uses `getObject()`, which returns the profile bound in step 6. The rules are built when the form first checks a submission, which is after binding and before the new values are written. So the address it keeps is the one the person started with.

The validator's own message ends "Sign in instead", which doesn't suit someone who's already signed in. So `setMessage()` gives it the profile form's own wording, under the validator's `TAKEN` code. The constant `EMAIL_TAKEN` holds it, so your own code and tests can refer to it.

```php title="shared/src/Profile/ProfileForm.php" hl_lines="8-9 31-32 51 57-61 67-72 87"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.5.php"
```

The form now needs a [factory][factory], registered under `form_elements`, just like the registration form's:

```php title="shared/src/Profile/ProfileFormFactory.php"
--8<-- "examples/forms/shared/src/Profile/ProfileFormFactory.php"
```

The configuration also points `EmailAvailabilityInterface` at the stand-in. If you registered it for the registration form, it's already there, and repeating it does no harm.

=== "Mezzio"

    ```php title="mezzio/src/App/ProfileConfigProvider.php" hl_lines="8-9 11-12 23 25-26 29-36"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileConfigProvider.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/profile.config.php" hl_lines="8-9 11-12 35-36 39-45"
    --8<-- "examples/forms/steps/04-profile/mvc/profile.config.2.php"
    ```

**In Mezzio,** there's nothing more to do, as you added the provider in [step 5](build.md#step-5-connect-the-route).

**In Laminas MVC,** copy the new `service_manager` and `form_elements` entries into your `module.config.php`, and add any missing `use` lines at the top.

Try it: save the form without changing anything, and Sam's own address is accepted. Change it to `pat@example.com` and save. "Another account already uses this email address" appears at the top of the page and above the field. `SAM@example.com` counts as Sam's own.

## Before you use this for real

Your form edits a profile, but a real one has more to do. The "Save $profile here" comment in the [handler][handler] and [controller][controller] marks where most of it goes.

- **Load the signed-in person's profile.** Never take an account ID from the form or the address bar without checking that it belongs to them.
- **Save the profile** where the comment is.
- **Confirm a new email address** before using it, and tell the old address about the change.
- **Ask for the password again** before changing the email address, so that someone at an unattended computer can't take over the account.
- **Escape the stored values** wherever you show them, with `escapeHtml()` and `escapeHtmlAttr()`. The website check stops `javascript:` addresses, but a name or description can still contain HTML.
- **Put a unique index on the email column,** as two people can claim the same address at almost the same moment.

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **A failed save shows the old details instead of what was typed:** you called `bind()` after `setData()`, so the fields were refilled from the profile. Bind first, as in [step 6](bind.md#step-6-fill-the-form-from-the-profile).
- **"Creation of dynamic property App\Forms\Profile\Profile::$csrf is deprecated":** you used `ObjectPropertyHydrator`, which writes every value it's given. Use `ReflectionHydrator`.
- **"Cannot assign null to property App\Forms\Profile\Profile::$website of type string":** an optional field became `null`, and its property can't hold it. Make the property `?string`.
- **"Another account already uses this email address" for the person's own address:** the form doesn't know whose profile it is. Bind the profile before checking the submission, and wrap the lookup in `OwnAddressAvailability`.
- **"Argument #1 ($emails) must be of type App\Forms\Register\EmailAvailabilityInterface, string given":** the form has no factory. Add the `form_elements` entry from step 11.
- **A `javascript:` address is accepted:** the field relies on the `Url` element alone. Add the `Regex` check from [step 8](fields.md#step-8-add-optional-fields).
- **A screen reader reads out the choices without the question:** the radio buttons have no `fieldset` and `legend`. Use the radio partial from [step 9](fields.md#step-9-offer-a-choice-of-contact).

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

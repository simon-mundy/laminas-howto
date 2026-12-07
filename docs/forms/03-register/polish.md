# Polish

Before calling it done, we'll ask people to agree to your terms, then look at what's left to do before real people use the form.

## Step 9: Ask people to agree to your terms

Many sites need people to accept their terms before an account exists. We ask with a `Checkbox` element, left unticked, so that agreeing is something people choose to do.

As you saw in the sign-in form, an unticked box still sends `'0'`, and the `Checkbox` element accepts it. So `required` only means that a value arrived, not that the box was ticked. An `InArray` [validator][validator] whose `haystack` holds only `'1'` accepts a tick and nothing else. This field can only fail in one way, so `error_message` gives it a single message: "Agree to the terms to create an account".

The `required` attribute lets the browser point out an unticked box before anything is sent. Anyone can send a request without your page, so the `InArray` check is what protects you.

```php title="shared/src/Register/RegisterForm.php" hl_lines="9 15 66-71 109-115"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.4.php"
```

The box goes before its label, using the checkbox partial from your [component setup](../00-setup.md), as in the sign-in form.

```php+html title="shared/templates/register.phtml" hl_lines="30"
--8<-- "examples/forms/steps/03-register/shared/register.3.phtml"
```

Try it: fill in every field with `alex@example.com` as the email address, and leave the box unticked. Your browser points out the box before anything is sent. Tick it and send, and your account is created.

## Before you use this for real

Your form creates accounts, but a real one has more to do. The "Create the account here" comment in the [handler][handler] and [controller][controller] marks where most of it goes.

- **Store only a hash of the password,** made with `password_hash($password, PASSWORD_ARGON2ID)`. The default, bcrypt, ignores everything after 72 bytes, which a long passphrase can pass. Check that your PHP build offers Argon2id.
- **Reject common and breached passwords.** NIST requires it, and this example doesn't do it. [Next steps](next-steps.md) suggests how.
- **Confirm the email address** before trusting the account, by sending a link that only its owner receives.
- **Limit how often one visitor can register,** which also slows down anyone trying address after address to find who has an account.
- **Link to your terms** next to the checkbox, outside its label, because people expect clicking the label to tick the box. Record which version each person accepted.
- **Serve the page over HTTPS** and set `cookie_secure` to `true`, so that passwords and session cookies can't be read on the way. See [Set up sessions](../../prerequisites/sessions.md).

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"Argument #1 ($emails) must be of type App\Forms\Register\EmailAvailabilityInterface, string given":** the `FormElementManager` has no factory for the form, so it created it with only a name. Add the `form_elements` entry from [step 6](check-email.md#step-6-give-the-form-the-lookup). Registering the factory under `dependencies` or `service_manager` gives the same error, as the `FormElementManager` doesn't look there.
- **A taken address is reported as badly formatted:** you've used `error_message` on the email field, which replaces every message with one. Set the format message on the element's own check instead, as in [step 1](build.md#step-1-describe-the-fields-and-their-rules).
- **The server accepts any password, even an empty one:** you created the input filter with `new NewPasswordInputFilter()`, so its `init()` never ran and it has no rules. Your browser's own checks can hide this. Fetch it from the input filter plugin manager, as `addNewPasswordFields()` does.
- **Someone can't sign in with the password they chose:** something changed it on the way. A `maxlength` silently cuts off a pasted password, and a filter such as `StringTrim` removes spaces. Use neither on password fields.
- **An unticked box is accepted:** the field relies on `required` alone. Add the `InArray` check from step 9.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

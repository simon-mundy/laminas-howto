# Polish

Before calling it done, we'll offer to keep people signed in, then look at what's left to do before real people use the form.

## Step 9: Offer to stay signed in

People who use their own device often don't want to sign in every time. We give them the choice with a `Checkbox` element. It's left unticked, so that nobody stays signed in on a shared computer without asking to.

An unticked box sends nothing by itself, so the element writes a hidden field before it, and you always receive `'1'` or `'0'`. It also rejects any other value. A visitor can't cause that by using your page, so `error_message` just gives it a sensible message.

```php title="shared/src/Login/LoginForm.php" hl_lines="9 33 77-83"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.4.php"
```

A checkbox reads best with the box before its label, so it has its own partial. You copied it during your [component setup](../00-setup.md).

```php+html title="shared/templates/checkbox.phtml"
--8<-- "examples/forms/shared/templates/checkbox.phtml"
```

Now add it to your template.

```php+html title="shared/templates/login.phtml" hl_lines="25"
--8<-- "examples/forms/steps/02-login/shared/login.3.phtml"
```

Tick the box, type three spaces as the password and sign in. The form comes back with your error, and the box is still ticked. Ticking it doesn't keep anyone signed in yet: that's for your application to do, where the "Honour" comment is.

## Before you use this for real

Your form checks sign-ins, but a real one has more to do. The comments in the [handler][handler] and [controller][controller] mark where most of it goes.

- **Limit repeated attempts,** per account and per IP address, so that nobody can keep guessing passwords. [Limit sign-in attempts](../../authentication/03-limit-attempts/index.md) builds this.
- **Regenerate the session ID when someone signs in.** Otherwise, someone who planted a session ID in a visitor's browser could use it afterwards. This is called session fixation, and [Sign in and out](../../authentication/01-sign-in/index.md) deals with it.
- **Honour "Keep me signed in",** or remove the box until you do.
- **Serve the page over HTTPS** and set `cookie_secure` to `true`, so that passwords and session cookies can't be read on the way. See [Set up sessions](../../prerequisites/sessions.md).

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"Unable to resolve service" followed by `CredentialCheckerInterface`:** the application doesn't know which checker to use. Add the alias and factory entries from [step 5](build.md#step-5-connect-the-route).
- **A correct password is rejected:** something has changed it before your check. A `maxlength` silently cuts off a pasted password, and a filter such as `StringTrim` removes spaces. Use neither on this field.
- **A password manager doesn't offer to fill the form:** the `autocomplete` values are missing or set to `off`. Keep `username` and `current-password`.
- **Passwords turning up in your logs:** you're logging the submitted data. Leave the password out, and mark password parameters with `#[SensitiveParameter]` to keep them out of stack traces.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

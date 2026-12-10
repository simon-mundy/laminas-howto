# Choose a password

Your form now turns away a taken address, but nobody can sign in to the account it creates. Here you'll add a password, typed twice, with rules you can use again wherever people choose one.

## Step 7: Write the password rules

Registering isn't the only time people choose a password. They'll do it again when they reset or change it, which [Password forms](../05-passwords/index.md) builds. Those forms need the same rules, so instead of writing them into this form, we give them an [input filter][input-filter] of their own, `NewPasswordInputFilter`.

The rules ask for length, not complexity, following [NIST SP 800-63B](https://pages.nist.gov/800-63-4/sp800-63b/authenticators). A password must be at least 15 characters, which NIST requires when a password is the only way to sign in. There are no demands for symbols, digits or capitals, which make passwords harder to remember without making them much harder to guess. NIST also asks that you allow at least 64 characters. Our limit of 128 is our own judgement: far more than anyone types, while stopping someone sending pages of text to be hashed. You can raise it.

`StringLength` counts characters, not bytes, so an accented letter or an emoji counts once. Nothing is trimmed or changed, so every character, spaces included, is part of the password.

The second field, `password_confirm`, catches a typing mistake before it locks someone out. `Identical` compares it with the field named in its `token` option, here `password`, and says "The passwords do not match" if they differ. It can only see `password` because both fields are in the same input filter.

An input filter class adds its rules in its own `init()` method. The input filter plugin manager calls `init()` when it creates the filter, and gives each form a fresh copy, so fetch the filter from there rather than with `new`.

```php title="shared/src/Password/NewPasswordInputFilter.php"
--8<-- "examples/forms/shared/src/Password/NewPasswordInputFilter.php"
```

Every form that sets a password also needs the same two fields, so a base class adds them. `AbstractNewPasswordForm` extends the protected base form, so CSRF protection still comes with it. Its `addNewPasswordFields()` method takes the labels, as each form words them differently, and does three things:

- Fetches `NewPasswordInputFilter` from the input filter plugin manager the form already has, and makes it the form's input filter with `setInputFilter()`
- Adds the password field, with a hint that gives the minimum length and suggests a few unrelated words
- Adds the confirmation field

Both fields use `autocomplete="new-password"`, so a password manager can suggest a strong password and fill in both. `minlength` lets the browser point out a short password before it's sent. There's no `maxlength`, because a browser would silently cut a long pasted password short.

Asking for the same thing twice is something WCAG 2.2 "Redundant Entry" generally rules out, but it [allows it when creating a password that isn't displayed](https://www.w3.org/WAI/WCAG22/Understanding/redundant-entry).

```php title="shared/src/Password/AbstractNewPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/AbstractNewPasswordForm.php"
```

Save the input filter and the base class in a new `Forms/Password/` folder. Neither needs registering: the plugin manager can create the input filter from its class name.

## Step 8: Add the password to the form

Now the registration form extends `AbstractNewPasswordForm` instead, and calls `addNewPasswordFields()` from `init()`, after the email address.

Its rules now come from two places. `setInputFilter()` supplies the password rules, and the form's own `getInputFilterSpecification()` adds the rules for the name and email address to them, just as they were added to the email element's own rules in [step 1](build.md#step-1-describe-the-fields-and-their-rules).

```php title="shared/src/Register/RegisterForm.php" hl_lines="7 24 26 98"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.3.php"
```

Then show both fields in your template.

```php+html title="shared/templates/register.phtml" hl_lines="26-27"
--8<-- "examples/forms/steps/03-register/shared/register.2.phtml"
```

Try it: enter your name and `alex@example.com`, type `correct horse battery staple` as the password, and `correct horse battery stable` to confirm it. "The passwords do not match" appears at the top of the page and above the second field. Type the same password twice, and your account is created.

If you type a shorter password, your browser stops you before anything is sent, because of `minlength`. The server checks the length again, as anyone can send a request without using your page.

[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."

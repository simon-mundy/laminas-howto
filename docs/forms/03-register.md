# 3. Registration form

You will give a form a dependency, check a value against your data, compare two fields and require a ticked box.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/register) · [laminas-mvc](https://mvc.practical-code.dev/register)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 2](02-login/index.md).

You will build the form one step at a time. Each changed file is shown whole, with new and changed lines highlighted.

## Start with a name and an email address

### Step 1: Describe the fields and their rules

The `Email` element has its own format validator. This sets its message, and makes a blank field report only once.

```php title="shared/src/Register/RegisterForm.php"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.1.php"
```

### Step 2: Write a template

```php+html title="shared/templates/register.phtml"
--8<-- "examples/forms/steps/03-register/shared/register.1.phtml"
```

### Step 3: Handle the request

This is the pattern from [chapter 1](01-contact/index.md), and it does not change again in this chapter.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/RegisterHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/RegisterHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/RegisterHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/RegisterHandlerFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/RegisterController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/RegisterController.php"
    ```

    ```php title="mvc/module/Application/src/Controller/RegisterControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/RegisterControllerFactory.php"
    ```

### Step 4: Connect the route

=== "Mezzio"

    ```php title="mezzio/src/App/RegisterConfigProvider.php"
    --8<-- "examples/forms/steps/03-register/mezzio/RegisterConfigProvider.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/register.config.php"
    --8<-- "examples/forms/steps/03-register/mvc/register.config.1.php"
    ```

In Mezzio, add the provider to `config/config.php` and register the route:

```php title="mezzio/config/routes/register.php"
--8<-- "examples/forms/mezzio/config/routes/register.php"
```

In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

## Reject an address that is taken

### Step 5: Ask your data

The form asks one question, through a one-method interface:

```php title="shared/src/Register/EmailAvailabilityInterface.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailabilityInterface.php"
```

This stand-in treats `sam@example.com` and `pat@example.com` as taken. Replace it with a query against your user storage:

```php title="shared/src/Register/DemoEmailAvailability.php"
--8<-- "examples/forms/shared/src/Register/DemoEmailAvailability.php"
```

A small validator turns the answer into an error message:

```php title="shared/src/Register/EmailAvailableValidator.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailableValidator.php"
```

### Step 6: Give the form the dependency

The form receives the interface in its constructor:

```php title="shared/src/Register/RegisterForm.php" hl_lines="22-23 30-34 61"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.2.php"
```

So it needs a factory:

```php title="shared/src/Register/RegisterFormFactory.php"
--8<-- "examples/forms/shared/src/Register/RegisterFormFactory.php"
```

Register the stand-in with your services, and the factory under `form_elements`:

=== "Mezzio"

    ```php title="mezzio/src/App/RegisterConfigProvider.php" hl_lines="7-10 13 22-24 26-33"
    --8<-- "examples/forms/steps/03-register/mezzio/RegisterConfigProvider.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/register.config.php" hl_lines="7-10 12 15 26 31-45"
    --8<-- "examples/forms/steps/03-register/mvc/register.config.2.php"
    ```

## Choose a password

### Step 7: Write the password rules

The rules live in an input filter of their own, because [chapter 5](05-passwords.md) uses them again. A base class adds the two fields and attaches it:

```php title="shared/src/Password/NewPasswordInputFilter.php"
--8<-- "examples/forms/shared/src/Password/NewPasswordInputFilter.php"
```

```php title="shared/src/Password/AbstractNewPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/AbstractNewPasswordForm.php"
```

### Step 8: Use them in the form

Extend the new base class and add the fields:

```php title="shared/src/Register/RegisterForm.php" hl_lines="7 24 26 98"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.3.php"
```

```php+html title="shared/templates/register.phtml" hl_lines="28-29"
--8<-- "examples/forms/steps/03-register/shared/register.2.phtml"
```

## Require agreement

### Step 9: Add the terms checkbox

```php title="shared/src/Register/RegisterForm.php" hl_lines="9 15 66-71 109-115"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.4.php"
```

The template uses the checkbox partial from [chapter 2](02-login/index.md). Register it under `forms::checkbox` if you skipped that chapter:

```php+html title="shared/templates/checkbox.phtml"
--8<-- "examples/forms/shared/templates/checkbox.phtml"
```

```php+html title="shared/templates/register.phtml" hl_lines="30"
--8<-- "examples/forms/steps/03-register/shared/register.3.phtml"
```

## How it works

**Forms with dependencies go in `form_elements`.** Register a factory there and the `FormElementManager` builds the form, then calls `init()` as usual.

**Adding to an element's own rules.** The `Email` element already trims and checks the format. The input filter adds to those rules instead of replacing them. This field needs two different messages, so it cannot use `error_message`, which would hide "already uses this email address":

- the format message is set on the element's own validator
- `NotEmpty` has a higher `priority`, so a blank field reports once
- the availability validator skips anything the format validator rejects, so your storage is only asked about real addresses

**Rules in two places, one input filter.** `setInputFilter()` supplies the password rules, and the form's own `getInputFilterSpecification()` is added to them. Fetching the filter from the input filter plugin manager calls its `init()` and gives each form a fresh copy. `Identical` can still see `password`, because both fields are in the same filter.

**Why not the `Callback` validator?** It catches exceptions and reports them as invalid input, so a database outage would look like a bad email address.

**The database has the last word.** Two people can register the same address at the same moment. Put a unique index on the column and handle the failure when saving.

**This reveals who has an account.** Chapter 2 avoids that. Saying "already taken" is friendly and common, but if membership of your site is sensitive, respond the same way for every address and explain by email instead.

**Length, not complexity.** The rules follow [NIST SP 800-63B](https://pages.nist.gov/800-63-4/sp800-63b/authenticators): at least 15 characters when a password is the only factor, no demands for symbols or digits, and room for at least 64. Length is counted in characters, not bytes. Nothing is trimmed or cut off.

**Two password fields.** WCAG 2.2 "Redundant Entry" generally forbids asking for the same thing twice, but [allows it when creating a password that is not displayed](https://www.w3.org/WAI/WCAG22/Understanding/redundant-entry). `autocomplete="new-password"` lets a password manager fill both.

**An unticked box still sends a value.** The `Checkbox` element accepts `'0'`, and `required` does not mean ticked. The `InArray` rule accepts only `'1'`.

## Before you use this for real

- Hash the password with `password_hash($password, PASSWORD_ARGON2ID)`. The default, bcrypt, ignores everything after 72 bytes. Check that your PHP build offers Argon2id.
- Reject common and breached passwords. NIST requires it, and this example does not do it.
- Confirm the email address before trusting the account.
- Limit how often one visitor can register, which also slows down guessing which addresses are taken.
- Link to your terms next to the checkbox, outside its label, and record which version was accepted.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Check passwords against a blocklist | Input filter | Add a validator to `password`, using a local list or a breach-checking service |
| Hide which addresses are taken | Handler or controller | Always answer "Check your email", then send either a confirmation or a "you already have an account" message |
| Show the password | Template and a little JavaScript | A "Show password" button can replace the second field |
| Stop automated sign-ups | Form or middleware | A hidden "honeypot" field, a challenge service, or limits per IP address |
| Block disposable addresses | Input filter | Add a validator that checks the domain against a list |
| Offer passkeys | A separate WebAuthn flow | Let people register without a password |
| Sign in straight away | Where the "Create the account here" comment is | Regenerate the session ID first, as in chapter 2 |
| Ask for more later | A profile page | Keep registration short, and collect the rest after sign-up |

## Common mistakes

- Forgetting the `form_elements` factory. The manager then calls `new RegisterForm()` with the form name, and you get a `TypeError` saying a string was given where `EmailAvailabilityInterface` was expected.
- Registering that factory under `dependencies` or `service_manager`. The `FormElementManager` does not look there.
- Using `error_message` on a field that can fail for more than one reason.
- Creating the input filter with `new NewPasswordInputFilter()`. `init()` is not called, so it has no rules.
- Adding `maxlength` to a password field.
- Relying on the `required` attribute for the terms checkbox.

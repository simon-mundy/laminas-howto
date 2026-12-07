# 2. Sign-in form

You will add a password field and a checkbox, and handle credentials that are well formed but wrong.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/login) · [laminas-mvc](https://mvc.practical-code.dev/login)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 1](01-contact/index.md).

You will build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Show the form

### Step 1: Describe the fields

An email address, a password and a button.

```php title="shared/src/Login/LoginForm.php"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.1.php"
```

### Step 2: Write a template

This uses the error summary and field partial from [chapter 0](00-setup.md).

```php+html title="shared/templates/login.phtml"
--8<-- "examples/forms/steps/02-login/shared/login.1.phtml"
```

### Step 3: Render it

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.1.php"
    ```

### Step 4: Say how credentials are checked

The form does not check credentials. The handler or controller asks a one-method interface:

```php title="shared/src/Login/CredentialCheckerInterface.php"
--8<-- "examples/forms/shared/src/Login/CredentialCheckerInterface.php"
```

Bind it to your user storage. This stand-in lets you try the example as `sam@example.com` with the password `correct horse battery staple`:

```php title="shared/src/Login/DemoCredentialChecker.php"
--8<-- "examples/forms/shared/src/Login/DemoCredentialChecker.php"
```

### Step 5: Connect the route

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/LoginHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/LoginConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/LoginConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/login.php"
    --8<-- "examples/forms/mezzio/config/routes/login.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/LoginControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/login.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/login.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

The factories already pass the credential checker. PHP ignores the extra argument until step 8 uses it.

## Check what is sent

### Step 6: Add the rules

The email address is trimmed. The password is only required.

```php title="shared/src/Login/LoginForm.php" hl_lines="8 12-13 24 26-45"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.2.php"
```

### Step 7: Validate the submission

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="35-43"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="10 12 27-38"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.2.php"
    ```

### Step 8: Check the credentials

First, let the form report a failed sign-in:

```php title="shared/src/Login/LoginForm.php" hl_lines="26 81-87"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.3.php"
```

Then ask the checker, and redirect on success:

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="8 11 15-16 28 36-37 48-59 64-65"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.3.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="8 12 14 23 26 33-34 42-53 58-59"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.3.php"
    ```

Show the confirmation in the template:

```php+html title="shared/templates/login.phtml" hl_lines="8 18-20"
--8<-- "examples/forms/steps/02-login/shared/login.2.phtml"
```

## Offer to stay signed in

### Step 9: Add a checkbox

Add the element and its rule:

```php title="shared/src/Login/LoginForm.php" hl_lines="9 33 77-83"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.4.php"
```

A checkbox needs its own partial, with the control before its label:

```php+html title="shared/templates/checkbox.phtml"
--8<-- "examples/forms/shared/templates/checkbox.phtml"
```

Then add it to the template:

```php+html title="shared/templates/login.phtml" hl_lines="26"
--8<-- "examples/forms/steps/02-login/shared/login.3.phtml"
```

## How it works

**Two kinds of failure.** The input filter rejects input that cannot be right, such as a missing password. Only valid input reaches your credential check, and `rejectCredentials()` puts a failure back on the form, so it appears in the same error summary.

**One message for both mistakes.** Saying "no such account" tells a stranger who has an account. The demo checker also verifies a password even when the account is unknown, so the two cases take a similar time. Do the same in yours.

**Leave the password alone.** No `StringTrim` and no length rule: spaces may be part of it, and an old password must keep working when your rules change. Store only hashes made with `password_hash()`.

**The password is never sent back.** The `Password` element empties itself when the form is prepared, while the email address stays filled in.

**Help password managers.** `autocomplete="username"` and `autocomplete="current-password"` let browsers fill both fields, and nothing blocks pasting. This helps you meet WCAG 2.2 "Accessible Authentication".

**An unticked box sends nothing.** The `Checkbox` element renders a hidden field first, so you always receive `'1'` or `'0'`.

## Before you use this for real

The comments in the handler and controller mark the work this example leaves out:

- Limit repeated attempts, per account and per IP address.
- Regenerate the session ID when someone signs in, to prevent session fixation.
- Honour "Keep me signed in".
- Serve the page over HTTPS and mark the session cookie `Secure`. See [Set up sessions](../prerequisites/sessions.md).

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Go beyond a basic attempt limit | Credential checker or middleware | Add growing delays or a short lock. Take care that an attacker cannot lock other people out |
| Restrict by IP address | Middleware or dispatch listener | Useful for administration areas. Behind a proxy, trust `X-Forwarded-For` only when your own proxy set it |
| Add a second factor | After the credentials are accepted, before signing in | Ask for a one-time code on a second page |
| Offer passkeys | A separate WebAuthn flow | Add `webauthn` to the `autocomplete` value of the email field |
| Upgrade old hashes | Credential checker | After a successful check, use `password_needs_rehash()` and save a new hash |
| Remember people safely | Where the "Honour $data['remember']" comment is | Issue a random, long-lived token, store only its hash, and revoke it when the password changes |
| Keep an audit trail | Handler or controller | Record time, address and outcome, never the password |
| Warn about unfamiliar sign-ins | After signing in | Email the account holder when a new device is used |
| Return to the requested page | Handler or controller | The examples redirect to a fixed route. If you take a "return to" value from the request, accept only paths on your own site |
| Skip the form when signed in | Before the form is created | Redirect people who already have a session |
| Let people see what they type | Template and a little JavaScript | Add a "Show password" button that switches the input type |

## Common mistakes

- Using `autocomplete="off"`, which gets in the way of password managers.
- Setting `maxlength` on the password field, which silently cuts off a pasted password.
- Logging the submitted data. Mark password parameters with `#[SensitiveParameter]` to keep them out of stack traces.

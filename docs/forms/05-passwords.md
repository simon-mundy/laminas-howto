# 5. Forgot, reset and change password

You will build the three password pages, reusing the password rules from registration, and handle a link that carries a secret.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/forgot-password) · [laminas-mvc](https://mvc.practical-code.dev/forgot-password)

**Assumes you have done** [chapter 0](00-setup.md), [chapter 2](02-login/index.md) and [chapter 3](03-register/index.md).

| Page | Address | Who uses it |
|---|---|---|
| Forgot password | `/forgot-password` | Someone who cannot sign in |
| Reset password | `/reset-password?token=…` | The same person, following the emailed link |
| Change password | `/change-password` | Someone who is signed in |

You will build the pages one at a time. Where a file changes between steps, it is shown whole, with new and changed lines highlighted.

## Forgot password

### Step 1: Ask for the address

```php title="shared/src/Password/ForgotPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/ForgotPasswordForm.php"
```

```php+html title="shared/templates/forgot-password.phtml"
--8<-- "examples/forms/shared/templates/forgot-password.phtml"
```

### Step 2: Give everyone the same answer

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ForgotPasswordHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ForgotPasswordHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/ForgotPasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ForgotPasswordHandlerFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ForgotPasswordController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ForgotPasswordController.php"
    ```

    ```php title="mvc/module/Application/src/Controller/ForgotPasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ForgotPasswordControllerFactory.php"
    ```

### Step 3: Connect the routes

This registers all three pages. You will write the other two next. None of the three forms needs a factory.

=== "Mezzio"

    ```php title="mezzio/src/App/PasswordConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/PasswordConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/password.php"
    --8<-- "examples/forms/mezzio/config/routes/password.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/password.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/password.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

## Reset password

### Step 4: Choose a new password

The form uses the input filter and base class from [chapter 3](03-register/passwords.md#step-7-write-the-password-rules):

```php title="shared/src/Password/NewPasswordInputFilter.php"
--8<-- "examples/forms/shared/src/Password/NewPasswordInputFilter.php"
```

```php title="shared/src/Password/AbstractNewPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/AbstractNewPasswordForm.php"
```

```php title="shared/src/Password/ResetPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/ResetPasswordForm.php"
```

```php+html title="shared/templates/reset-password.phtml"
--8<-- "examples/forms/shared/templates/reset-password.phtml"
```

Checking the link needs your token storage, behind a one-method interface:

```php title="shared/src/Password/ResetTokenLookupInterface.php"
--8<-- "examples/forms/shared/src/Password/ResetTokenLookupInterface.php"
```

```php title="shared/src/Password/DemoResetTokenLookup.php"
--8<-- "examples/forms/shared/src/Password/DemoResetTokenLookup.php"
```

Start by accepting the new password. The token is not checked yet, so **do not use this step for real**.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ResetPasswordHandlerFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ResetPasswordControllerFactory.php"
    ```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandler.php"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ResetPasswordHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordController.php"
    --8<-- "examples/forms/steps/05-passwords/mvc/ResetPasswordController.1.php"
    ```

A successful reset sends people to the sign-in page from [chapter 2](02-login/index.md), which shows the confirmation.

### Step 5: Check the token

Look the token up before showing the form or accepting a password. A wrong, used or old link gets its own page:

```php+html title="shared/templates/reset-expired.phtml"
--8<-- "examples/forms/shared/templates/reset-expired.phtml"
```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandler.php" hl_lines="9 23 30 36-42 58"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ResetPasswordHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordController.php" hl_lines="9 14 19 26 31-44 60"
    --8<-- "examples/forms/steps/05-passwords/mvc/ResetPasswordController.2.php"
    ```

Try it at `/reset-password?token=demo-reset-token`.

### Step 6: Keep the token private

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandler.php" hl_lines="36-37 43 64 68"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ResetPasswordHandler.3.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordController.php" hl_lines="33-34"
    --8<-- "examples/forms/steps/05-passwords/mvc/ResetPasswordController.3.php"
    ```

## Change password

### Step 7: Choose a new password

The current password is not checked until step 9, so **do not use steps 7 and 8 for real**.

```php title="shared/src/Password/ChangePasswordForm.php"
--8<-- "examples/forms/steps/05-passwords/shared/ChangePasswordForm.1.php"
```

```php+html title="shared/templates/change-password.phtml"
--8<-- "examples/forms/steps/05-passwords/shared/change-password.1.phtml"
```

The change page also uses the credential check from [chapter 2](02-login/index.md) and the signed-in person's profile from [chapter 4](04-profile/build.md#step-3-describe-the-profile):

```php title="shared/src/Login/CredentialCheckerInterface.php"
--8<-- "examples/forms/shared/src/Login/CredentialCheckerInterface.php"
```

```php title="shared/src/Login/DemoCredentialChecker.php"
--8<-- "examples/forms/shared/src/Login/DemoCredentialChecker.php"
```

```php title="shared/src/Profile/ProfileProviderInterface.php"
--8<-- "examples/forms/shared/src/Profile/ProfileProviderInterface.php"
```

```php title="shared/src/Profile/DemoProfileProvider.php"
--8<-- "examples/forms/shared/src/Profile/DemoProfileProvider.php"
```

```php title="shared/src/Profile/Profile.php"
--8<-- "examples/forms/shared/src/Profile/Profile.php"
```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ChangePasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ChangePasswordHandlerFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ChangePasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ChangePasswordControllerFactory.php"
    ```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ChangePasswordHandler.php"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ChangePasswordHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ChangePasswordController.php"
    --8<-- "examples/forms/steps/05-passwords/mvc/ChangePasswordController.1.php"
    ```

### Step 8: Ask for the current password

```php title="shared/src/Password/ChangePasswordForm.php" hl_lines="7 9-10 18 20-34 41-46"
--8<-- "examples/forms/steps/05-passwords/shared/ChangePasswordForm.2.php"
```

```php+html title="shared/templates/change-password.phtml" hl_lines="24"
--8<-- "examples/forms/steps/05-passwords/shared/change-password.2.phtml"
```

### Step 9: Check it

Let the form report a wrong password:

```php title="shared/src/Password/ChangePasswordForm.php" hl_lines="16-17 22 61-64"
--8<-- "examples/forms/steps/05-passwords/shared/ChangePasswordForm.3.php"
```

Then check it before accepting the new one:

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ChangePasswordHandler.php" hl_lines="8 10 29-30 51-52 54-62"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ChangePasswordHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ChangePasswordController.php" hl_lines="8 10 24-25 45-46 48-56"
    --8<-- "examples/forms/steps/05-passwords/mvc/ChangePasswordController.2.php"
    ```

## How it works

**Say the same thing to everyone.** The forgot form checks only the format of the address, and every valid address gets the same answer. The time taken must match too, so queue the lookup and the email rather than doing them while the visitor waits.

**The token is not a form field.** It stays in the address. The form sets no address to submit to, so the browser posts back to the current one, token included. The handler or controller checks it before showing the form and again before accepting a password.

**Keep the token to yourself.** An address can be passed to other sites in the `Referer` header. `Referrer-Policy: no-referrer` stops that.

**A bad link gets its own page.** Showing a password form that can never succeed wastes the visitor's effort. The page answers with status 400 and offers a new link.

**One set of password rules.** Registration, reset and change all use `NewPasswordInputFilter`, so the policy changes in one place. `ChangePasswordForm` adds the rule for the current password through `getInputFilterSpecification()`.

**The current password is not judged.** It has no length rule or filter: it may predate your current policy. A wrong one is reported on its field, in the same way chapter 2 reports a failed sign-in.

**Password managers need to know which is which.** `current-password` fills the old one, and `new-password` offers to generate and save a new one. Password fields always come back empty.

## Before you use this for real

These follow the [OWASP Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html).

- Create tokens with `bin2hex(random_bytes(32))`. Store only a hash, tied to one account, with an expiry time.
- Make each token work once, and cancel any others when the password changes.
- Build the link from a configured site address, never from the request's `Host` header. Use HTTPS.
- Limit reset requests per account and per IP address. Do not lock the account.
- Keep tokens out of your server logs, and do not load third-party scripts on the reset page.
- Do not sign the person in after a reset. Email them to say the password changed, and end their other sessions.
- Require a signed-in user on the change page, and limit attempts at the current password.
- Hash passwords and reject breached ones, as in chapter 3.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Help password managers name the account | Reset and change templates | Add a read-only field with `autocomplete="username"` showing the address |
| Refuse the old password as the new one | Handler or controller | Check the new password against the stored hash |
| Remove the token from the address | Reset handler or controller | On first visit, move it into the session and redirect to the plain address |
| Ask for a second factor | Between the link and the form | Require a code from an authenticator app before accepting a new password |
| Offer a way out | The email | Include a "This wasn't me" link that cancels the token |
| Ask again before sensitive actions | Middleware or a controller plugin | Require the current password if it was last entered long ago |

## Common mistakes

- Saying "no account uses that address".
- Checking the token only when the page is first shown.
- Putting the account's ID or email in the form, and trusting what comes back.
- Setting an `action` on the reset form that leaves out the token.
- Adding a length rule to the current password.
- Creating the input filter with `new`, which leaves it without rules.

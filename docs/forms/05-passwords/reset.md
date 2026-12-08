# Choose a new password

People can now ask for a link. In this stage, you'll build the page the link opens, where they choose a new password. By the end, a working link will lead to the form, and a wrong or old one to a page that explains what to do.

## Step 4: Write the reset form

Choosing a new password works just as it did on the registration form, so we use the same base class, `AbstractNewPasswordForm`, from [step 7](../03-register/passwords.md#step-7-write-the-password-rules). `ResetPasswordForm` calls `addNewPasswordFields()` with its own labels, and adds a button. The password rules, the hint, `minlength` and `autocomplete="new-password"` all come from the base class, unchanged.

One thing is missing on purpose: the link's token. The emailed link carries it in the address, as `/reset-password?token=…`. We could copy it into a hidden field, but the page must check the token before it even shows the form, and it can only do that from the address. So we leave it there. The form sets no address to send to, so the form helper writes `action=""`, and the browser sends the form back to the address it came from, token included.

Like the forgot form, this form needs no [factory][factory] of its own.

```php title="shared/src/Password/ResetPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/ResetPasswordForm.php"
```

Save it in your `Forms/Password/` folder.

The template shows the two password fields, with the error summary and field partial from your [component setup](../00-setup.md). Save it as `templates/forms/reset-password.phtml` in Mezzio, or `module/Application/view/forms/reset-password.phtml` in Laminas MVC.

```php+html title="shared/templates/reset-password.phtml"
--8<-- "examples/forms/shared/templates/reset-password.phtml"
```

There's nothing to try yet. Step 5 connects the page, and checks the link before showing it.

## Step 5: Check the link

The emailed link is the only proof that someone can read the account's inbox. So the page must find out which account the token belongs to before it shows the form, and again before it accepts a password. A link can expire while the page is open.

Your application creates the tokens and stores them, so the [handler][handler] or [controller][controller] asks through an interface with one method. `accountFor()` returns the account the token belongs to, or `null` if the token is unknown, used or expired. `#[SensitiveParameter]` tells PHP to leave the token out of error reports and logged stack traces, which would otherwise show it in full.

```php title="shared/src/Password/ResetTokenLookupInterface.php"
--8<-- "examples/forms/shared/src/Password/ResetTokenLookupInterface.php"
```

This stand-in accepts one token, `demo-reset-token`, for Sam's account. Like your storage should, it keeps only the token's SHA-256 hash, so anyone who reads it can't use it as a link. `hash_equals()` compares the hashes without its timing showing how much of them matched. Replace it with a class that looks up your own tokens.

```php title="shared/src/Password/DemoResetTokenLookup.php"
--8<-- "examples/forms/shared/src/Password/DemoResetTokenLookup.php"
```

Save both in your `Forms/Password/` folder.

A wrong, used or old link gets a page of its own. Showing a password form that can never succeed would waste the visitor's effort. This page explains that links work once and for a short time, and offers a new one. Save it as `templates/forms/reset-expired.phtml` in Mezzio, or `module/Application/view/forms/reset-expired.phtml` in Laminas MVC.

```php+html title="shared/templates/reset-expired.phtml"
--8<-- "examples/forms/shared/templates/reset-expired.phtml"
```

Now the handler or controller. It reads `token` from the address first. The `is_string()` check matters, because an address such as `?token[]=x` makes it an array, which counts as a bad link rather than causing an error. If no account matches, it shows the bad-link page with status `400`, which tells the browser the request couldn't be used. Otherwise, it handles the form as usual.

On success, comments mark where to save the new password for `$account` and cancel the link, along with any others for the account. Then it stores a [flash message][flash-message] and sends people to the sign-in page, which shows it. The form comes back to the same address, so each submission is checked against the token again.

The factory passes in the lookup, too.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ResetPasswordHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/Handler/ResetPasswordHandler.php"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ResetPasswordHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ResetPasswordControllerFactory.php"
    ```

    ```php title="mvc/module/Application/src/Controller/ResetPasswordController.php"
    --8<-- "examples/forms/steps/05-passwords/mvc/ResetPasswordController.1.php"
    ```

The configuration adds the [route][route], and points `ResetTokenLookupInterface` at the stand-in.

=== "Mezzio"

    ```php title="mezzio/src/App/PasswordConfigProvider.php" hl_lines="7-8 11-13 22-24 26 28"
    --8<-- "examples/forms/steps/05-passwords/mezzio/PasswordConfigProvider.2.php"
    ```

    ```php title="mezzio/config/routes/password.php" hl_lines="6 11"
    --8<-- "examples/forms/steps/05-passwords/mezzio/password.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/password.config.php" hl_lines="7-8 10 13 22-28 31 34 37-45 49-52"
    --8<-- "examples/forms/steps/05-passwords/mvc/password.config.2.php"
    ```

**In Mezzio,** there's nothing more to do, as you added the provider and the route file in [step 3](forgot.md#step-3-connect-the-route).

**In Laminas MVC,** copy the `reset-password` route, the controller factory, the `service_manager` entries and the two new `template_map` entries into your `module.config.php`. Add any missing `use` lines at the top, and change the template paths as before.

Try it: open `/reset-password?token=demo-reset-token`, and type `correct horse battery staple` in both fields. You're taken to the sign-in page, which says "Your password has been changed. Sign in with your new password." Nothing has really changed, so the old password still works. Now open `/reset-password?token=wrong`, or leave the token out, and you'll see "This link no longer works".

## Step 6: Keep the link private

The token is in the address, and browsers share addresses. When a page links to another site, or loads something from it such as a font or an image, the browser can send that site the page's address in the `Referer` header. Most browsers now send other sites only your site's name. However, a page can loosen that, older browsers sent the whole address, and requests to your own site still carry it in full.

The `Referrer-Policy: no-referrer` header tells the browser not to send the address at all from this page. The handler or controller sets it on every response: the form, the bad-link page and the redirect. Setting it on the redirect means the sign-in page isn't told the address either.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ResetPasswordHandler.php" hl_lines="36-37 43 64 68"
    --8<-- "examples/forms/steps/05-passwords/mezzio/ResetPasswordHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ResetPasswordController.php" hl_lines="33-34"
    --8<-- "examples/forms/steps/05-passwords/mvc/ResetPasswordController.2.php"
    ```

This doesn't remove the address from the browser's history or your server's logs. [Next steps](next-steps.md) suggests a way to.

Try it: open your browser's developer tools at the Network panel, then reload `/reset-password?token=demo-reset-token`. The page's response headers include `Referrer-Policy: no-referrer`.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

# Check sign-ins

Your form is on the page, but it doesn't yet do anything with what people send. Here you'll check each submission, then ask your application whether the details are right.

## Step 6: Decide what to accept

When someone signs in, we aren't judging what they've chosen. We only need to know that both fields were filled in with something worth checking. So these rules are much lighter than the contact form's.

We describe them in an [input filter][input-filter], as before. Both fields are `required`. The email address is trimmed with `StringTrim`, as a stray space is easily picked up when copying and pasting. The `Email` element brings its own check of the address's shape, and `error_message` replaces its messages with a single one showing the expected format.

We leave the password alone, with no trimming and no length rule: spaces may be part of it, and an old password must keep working when your rules change. Our only check is `NotEmpty`, which gives "Enter your password" if it's missing. When you store accounts, keep only hashes made with `password_hash()`.

We also add the `required` attribute to both fields, so the browser can point out an empty one before anything is sent.

```php title="shared/src/Login/LoginForm.php" hl_lines="8 12-13 24 26-45 58 69"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.2.php"
```

## Step 7: Check the submission

The form now knows its rules, so we can hand it what the visitor sent. This works just as it did for the contact form: on a `POST`, your [handler][handler] or [controller][controller] passes the submitted values to the form with `setData()`, then calls `isValid()`, which also checks the [CSRF][csrf] value.

One difference is worth knowing. When the form comes back, the email address is still filled in, but the password box is empty. The `Password` element never writes its value back into the page.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="35-43"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="10 12 27-38"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.2.php"
    ```

Try it: enter `sam@example.com` as the email address, type three spaces as the password and sign in. "Enter your password" appears at the top of the page and above the field. Now type any password and sign in again. The form comes back with no errors, because nothing checks whether the details are right yet. That's step 8.

## Step 8: Check the credentials

The details are filled in properly, so now we ask whether they're right. Your handler or controller passes the email address and password from `getData()` to the checker from [step 4](build.md#step-4-decide-who-gets-in).

If they don't match, we want that shown like any other error. The input filter can't know this, so we give the form a method of our own, `rejectCredentials()`, which attaches a message to the email field. It then appears in the error summary and above that field. We give one message for both mistakes, because saying "no such account" tells a stranger who has an account.

```php title="shared/src/Login/LoginForm.php" hl_lines="26 81-87"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.3.php"
```

If they do match, this is where your application signs the person in. The code has comments for that, and for limiting repeated attempts. [Polish](polish.md#before-you-use-this-for-real) covers both. We then store a [flash message][flash-message] and redirect with a `303`, as the contact form does, so refreshing the page doesn't send the password again.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="8 11 15-16 28 36-37 48-59 64-65"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.3.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="8 12 14 23 26 33-34 42-53 58-59"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.3.php"
    ```

Finally, show the confirmation in your template.

```php+html title="shared/templates/login.phtml" hl_lines="8 18-20"
--8<-- "examples/forms/steps/02-login/shared/login.2.phtml"
```

Try it: sign in as `sam@example.com` with the password `wrong`, and you'll see "The email address or password is incorrect". Then use `correct horse battery staple`, and you'll see "You are signed in." Nobody is really signed in until you replace the comment with your own code.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."

# Ask for a link

In this stage, you'll build the page where someone who can't sign in asks for a reset link. By the end, you'll be able to enter an address and see the answer every visitor gets.

## Step 1: Ask for the address

Someone who has forgotten their password can't prove who they are. So we ask for the one thing that leads to their account, their email address, and we'll email a link to it. Only someone who can read that inbox can follow the link.

`ForgotPasswordForm` has a single field, the sign-in form's email address, unchanged. The `Email` element brings its own format check, and the address is trimmed. An empty field and a wrong format both get the one message in `error_message`, as the fix either way is to enter an address. `autocomplete="username"` lets a password manager offer the address it saved for your site.

The form checks only the format. It never asks whether an account uses the address, so unlike the registration form, it needs no lookup and no [factory][factory] of its own. It extends the protected base form, so [CSRF][csrf] protection comes with it.

```php title="shared/src/Password/ForgotPasswordForm.php"
--8<-- "examples/forms/shared/src/Password/ForgotPasswordForm.php"
```

Save it in your `Forms/Password/` folder, beside the password rules from the registration form.

The template follows the sign-in form's. A sentence under the heading says what will happen. There's also a place for the answer, which step 2 provides.

Save it as `templates/forms/forgot-password.phtml` in Mezzio, or `module/Application/view/forms/forgot-password.phtml` in Laminas MVC.

```php+html title="shared/templates/forgot-password.phtml"
--8<-- "examples/forms/shared/templates/forgot-password.phtml"
```

## Step 2: Give everyone the same answer

If the page said "No account uses that address", anyone could try addresses to find out who has an account on your site. On some sites, that alone is private. On any site, it tells an attacker which accounts are worth trying. So every address that passes the format check gets the same answer: "If an account uses that address, we have sent it a link for choosing a new password."

The time taken must match too. Looking up an account and sending an email take longer than doing nothing, and someone timing your page could tell the difference. So a comment marks where to put the lookup and the email in a queue, to run after the answer is sent, rather than while the visitor waits. Queues depend on your application, so it isn't built here.

Otherwise, the [handler][handler] or [controller][controller] follows the pattern you know. It checks a `POST` with `setData()` and `isValid()`, stores the answer as a [flash message][flash-message], and redirects back to `/forgot-password` with a `303`. Another comment marks where to limit requests, per address and per IP address, so nobody can flood someone's inbox or try addresses at speed. As before, a factory builds the handler or controller.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ForgotPasswordHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ForgotPasswordHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/ForgotPasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ForgotPasswordHandlerFactory.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ForgotPasswordController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ForgotPasswordController.php"
    ```

    ```php title="mvc/module/Application/src/Controller/ForgotPasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ForgotPasswordControllerFactory.php"
    ```

## Step 3: Connect the route

A [route][route] leads `/forgot-password` to your handler or controller. The configuration and, in Mezzio, the route file grow as you add the other two pages, so each page adds only its own route.

=== "Mezzio"

    ```php title="mezzio/src/App/PasswordConfigProvider.php"
    --8<-- "examples/forms/steps/05-passwords/mezzio/PasswordConfigProvider.1.php"
    ```

    ```php title="mezzio/config/routes/password.php"
    --8<-- "examples/forms/steps/05-passwords/mezzio/password.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/password.config.php"
    --8<-- "examples/forms/steps/05-passwords/mvc/password.config.1.php"
    ```

**In Mezzio,** add `App\PasswordConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/password.php')($app);`.

**In Laminas MVC,** copy the `forgot-password` route, the controller factory and the `template_map` entry into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template path to `__DIR__ . '/../view/forms/forgot-password.phtml'`.

Try it: open `/forgot-password`, enter `sam@example.com` and send. "If an account uses that address, we have sent it a link for choosing a new password." appears above the form. Now enter `nobody@example.com`, and you'll see exactly the same answer. Nothing is emailed, as sending depends on your application.

If you enter something that isn't an address, such as `sam`, your browser stops you before anything is sent. The server checks the format again, as anyone can send a request without using your page.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

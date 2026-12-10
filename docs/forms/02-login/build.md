# Build the form

In this stage, you'll describe the sign-in form, put it on a page and connect it to an address. By the end, you'll see it in your browser.

## Step 1: Describe the fields

A sign-in form needs very little: an email address, a password and a button. We describe them just as we did for the contact form, extending the same protected base form, so [CSRF][csrf] protection comes with it. That matters here too, as it stops another website signing your visitor in to an account they didn't choose.

The `Password` type hides what's typed. The attributes are mostly there for password managers: `autocomplete="username"` and `autocomplete="current-password"` tell them which field is which, so they can fill both. Nothing blocks pasting. This helps you meet WCAG 2.2 "Accessible Authentication". As before, `autocapitalize="none"` and `spellcheck="false"` stop a device "correcting" an email address.

```php title="shared/src/Login/LoginForm.php"
--8<-- "examples/forms/steps/02-login/shared/LoginForm.1.php"
```

## Step 2: Write a template

This time we can start with the finished approach. In the contact form, we began with `formRow()` and improved on it later. Here we use the error summary and field partial from your [component setup](../00-setup.md) straight away, so the form is accessible from the start.

`prepare()` gets the form ready to be shown, and `formRow()` hands each field to the field partial, which connects it to any error message. The error summary lists every problem at the top of the page, and the page title starts with "Error:" when there is one. Neither shows until we start checking submissions in [step 7](sign-ins.md#step-7-check-the-submission). The hidden CSRF value and the button need no label, so `formElement()` renders just the control for each.

Save it as `templates/forms/login.phtml` in Mezzio, or `module/Application/view/forms/login.phtml` in Laminas MVC.

```php+html title="shared/templates/login.phtml"
--8<-- "examples/forms/steps/02-login/shared/login.1.phtml"
```

## Step 3: Show the form

The form and template are ready, so we need something to bring them together. As with the contact form, your [handler][handler] (Mezzio) or [controller][controller] (Laminas MVC) fetches the form from the `FormElementManager`, gives it a CSRF guard and passes it to the template. The only differences are the form class and the template name, `forms::login`.

For now, it only shows the form. Checking what people send comes in [steps 6 to 8](sign-ins.md).

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php"
    --8<-- "examples/forms/steps/02-login/mezzio/LoginHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/LoginController.php"
    --8<-- "examples/forms/steps/02-login/mvc/LoginController.1.php"
    ```

## Step 4: Decide who gets in

A form can tell whether a password was typed, but not whether it's the right one. Only your application knows its accounts. So the form stays out of it, and your handler or controller asks a separate object, through an interface with one method: `check()` takes an email address and password, and answers `true` or `false`.

```php title="shared/src/Login/CredentialCheckerInterface.php"
--8<-- "examples/forms/shared/src/Login/CredentialCheckerInterface.php"
```

The `#[SensitiveParameter]` attribute is built into PHP. It keeps the password out of error reports that show what each method was given.

So that you can try the form before connecting your own accounts, this stand-in accepts just one: `sam@example.com` with the password `correct horse battery staple`. It stores a hash rather than the password itself. It also checks the password even when the email address is wrong, so that both mistakes take a similar time and a stranger can't learn which addresses have accounts. Replace it with a class that looks up your users, and do the same there.

```php title="shared/src/Login/DemoCredentialChecker.php"
--8<-- "examples/forms/shared/src/Login/DemoCredentialChecker.php"
```

Save both in your `Forms/Login/` folder. We'll tell the application to use the stand-in in step 5.

## Step 5: Connect the route

As before, we tell the application how to build the handler or controller, and which address leads to it: here, `/login`. The one new part is the credential checker. The [factory][factory] asks the container for `CredentialCheckerInterface`, and an alias in the configuration says which class that means. For now it's the stand-in. When you have your own checker, you only change the alias and register your class.

The factories already pass the checker in, though nothing uses it until [step 8](sign-ins.md#step-8-check-the-credentials). PHP ignores the extra argument until then.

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

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/LoginControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/login.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/login.config.php"
    ```

**In Mezzio,** add `App\LoginConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/login.php')($app);`.

**In Laminas MVC,** copy the `login` [route][route], the controller factory, the `service_manager` entries and the `forms::login` entry into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template path to `__DIR__ . '/../view/forms/login.phtml'`.

Open `/login` in your browser and you'll see your form. Sending it only shows an empty form again for now, which is what we'll work on next.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

# Build the form

In this stage, you'll describe the registration form, put it on a page and connect it to an address. By the end, you'll be able to fill it in and see it accepted.

## Step 1: Describe the fields and their rules

We'll start with a name and an email address, and add the password and the terms in later stages. The form extends the same protected base form as before, so [CSRF][csrf] protection comes with it.

The fields are much like the ones you've built already. `autocomplete="name"` lets the browser offer the visitor's name. The email address has `autocomplete="username"`, because it's what people will sign in with, and that tells a password manager which account the new password belongs to. As before, `autocapitalize="none"` and `spellcheck="false"` stop a device "correcting" the address.

This time we write the [input filter][input-filter] straight away, as the rules for a name are the contact form's: trimmed, required and at most 100 characters. `notEmpty()` is the same small method of our own.

The email address needs more care. In the sign-in form, `error_message` replaced all of its messages with one. That won't do here, because in [step 5](check-email.md#step-5-ask-whether-an-address-is-taken) this field gains a second reason to fail, and `error_message` would hide it. So we keep the messages separate and set them ourselves:

- The `Email` element brings its own [validator][validator], which trims the address and checks its shape. `getEmailValidator()` fetches the check, and `setMessage()` gives it our message showing the expected format.
- Our `NotEmpty` check gives an empty field the same message. The element's check would normally run first, so a higher `priority` puts ours at the front. With `break_chain_on_failure`, an empty field then reports once, not twice.

The rules in our input filter are added to the element's own rather than replacing them, which is why we don't trim the address ourselves. `email()` is another small method of our own: it fetches the element and confirms it's the `Email` type, so that `getEmailValidator()` is safe to call.

```php title="shared/src/Register/RegisterForm.php"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.1.php"
```

## Step 2: Write a template

As in the sign-in form, we use the error summary and field partial from your [component setup](../00-setup.md) from the start. Under the heading, we say that every field is required, and offer anyone who already has an account a link to sign in.

The template already shows a confirmation message, because the handler in step 3 is complete from the outset.

Save it as `templates/forms/register.phtml` in Mezzio, or `module/Application/view/forms/register.phtml` in Laminas MVC.

```php+html title="shared/templates/register.phtml"
--8<-- "examples/forms/steps/03-register/shared/register.1.phtml"
```

## Step 3: Handle the request

Everything your [handler][handler] (Mezzio) or [controller][controller] (Laminas MVC) needs to do here, you've already written for the contact and sign-in forms. It fetches the form from the `FormElementManager` and gives it a CSRF guard. On a `POST` it calls `setData()` and `isValid()`, then stores a [flash message][flash-message] and redirects with a `303`. So this time we show it finished. It doesn't change again in this chapter.

What differs is the form class, the template name `forms::register`, and the "Create the account here" comment. That's where your application saves the new account. [Polish](polish.md#before-you-use-this-for-real) explains how to store the password.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/RegisterHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/RegisterHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/RegisterHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/RegisterHandlerFactory.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/RegisterController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/RegisterController.php"
    ```

    ```php title="mvc/module/Application/src/Controller/RegisterControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/RegisterControllerFactory.php"
    ```

## Step 4: Connect the route

As before, we tell the application how to build the handler or controller with its [factory][factory], and add a [route][route] so that `/register` leads to it.

=== "Mezzio"

    ```php title="mezzio/src/App/RegisterConfigProvider.php"
    --8<-- "examples/forms/steps/03-register/mezzio/RegisterConfigProvider.1.php"
    ```

    ```php title="mezzio/config/routes/register.php"
    --8<-- "examples/forms/mezzio/config/routes/register.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/register.config.php"
    --8<-- "examples/forms/steps/03-register/mvc/register.config.1.php"
    ```

**In Mezzio,** add `App\RegisterConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/register.php')($app);`.

**In Laminas MVC,** copy the `register` route, the controller factory and the `forms::register` entry into the matching sections of your `module.config.php`. Add `use Laminas\Router\Http\Literal;` at the top if it isn't there, and change the template path to `__DIR__ . '/../view/forms/register.phtml'`.

Open `/register` in your browser and you'll see your form. Try it: type three spaces as your name, enter `sam@example.com` as the email address and send. "Enter your name" appears at the top of the page and above the field. Now type your name and send again, and you'll see "Your account has been created." The stand-in in step 5 treats `sam@example.com` as taken, so turning it away is the next stage.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

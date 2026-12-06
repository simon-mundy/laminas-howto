# 1. Contact form

You will create, filter, validate and render a form.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/contact) · [laminas-mvc](https://mvc.practical-code.dev/contact)

**Assumes you can** [set up a Mezzio handler](../prerequisites/mezzio/handler.md) or [an MVC controller](../prerequisites/mvc/controller.md) and [register routes](../prerequisites/routes.md), and that you have done [chapter 0](00-setup.md).

## Start with formRow

`formRow` renders a label, a field and its errors in one call, and is a good way to see a form working:

```php+html title="shared/templates/comparison/contact-form-row.phtml"
--8<-- "examples/forms/shared/templates/comparison/contact-form-row.phtml"
```

On its own it does not print the `hint` option, set `aria-invalid` or tie errors to their field with `aria-describedby`, and it puts the errors after the field. The [field partial](00-setup.md#accessible-field-and-error-templates) adds those, and the finished version below uses it.

## The finished form

=== "Form"

    ```php title="shared/src/Contact/ContactForm.php"
    --8<-- "examples/forms/shared/src/Contact/ContactForm.php"
    ```

=== "Setup"

    **Mezzio**

    ```php title="mezzio/src/App/Handler/ContactHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ContactHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/ContactConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/ContactConfigProvider.php"
    ```

    Add the provider to `config/config.php`, and register the route:

    ```php title="mezzio/config/routes/contact.php"
    --8<-- "examples/forms/mezzio/config/routes/contact.php"
    ```

    **laminas-mvc**

    ```php title="mvc/module/Application/src/Controller/ContactControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ContactControllerFactory.php"
    ```

    Merge this file into your module configuration, as `Module` does in [chapter 0](00-setup.md):

    ```php title="mvc/module/Application/config/contact.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/contact.config.php"
    ```

=== "Template"

    ```php+html title="shared/templates/contact.phtml"
    --8<-- "examples/forms/shared/templates/contact.phtml"
    ```

=== "Handler (Mezzio)"

    ```php title="mezzio/src/App/Handler/ContactHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ContactHandler.php"
    ```

=== "ContactController (MVC)"

    ```php title="mvc/module/Application/src/Controller/ContactController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ContactController.php"
    ```

## How it works

**Elements describe the HTML.** Labels, hints and attributes belong on the element. `autocomplete`, `autocapitalize` and `type="email"` help people fill the form in correctly, especially on phones.

**The input filter describes the data.** Filters run first, so `"   "` is trimmed to an empty string and rejected.

**Messages are written for people.** The default messages are technical, so each rule supplies its own. `error_message` replaces every message for the email field, including the one from the `Email` element's built-in validator.

**Redirect after success.** The 303 response stops a page refresh from sending the message twice.

**Do your work where the comment is.** Send mail, queue a job or save a record at "Send the message here", using only `$form->getData()`, never the raw request.

## Make it look right

See [Styling forms](styling.md) for the stylesheet behind this form.

## Common mistakes

- Creating the form with `new ContactForm()` in application code. `init()` is not called, so the form is empty.
- Forgetting `parent::init()`, which removes CSRF protection. The form then throws when you set the guard.
- Reading the request body instead of `getData()`, which skips your filters.
- Using placeholder text as a label.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Limit how often someone can send | Middleware (Mezzio), a dispatch listener (MVC) or your web server | Count submissions per IP address over a time window, and answer with status 429 when it is exceeded |
| Block or allow addresses | Middleware, listener or firewall | Behind a proxy, trust `X-Forwarded-For` only when your own proxy set it |
| Catch simple bots | Form | Add a "honeypot" field that must stay empty. Hide it from everyone, including assistive technology and the Tab key |
| Add a challenge service | A custom element and validator | Verify the response on the server. Prefer a service that asks people to solve no puzzle |
| Filter spam | Input filter | Add a validator to `message`, for example one that rejects many links |
| Send mail in the background | Where the "Send the message here" comment is | Put a job on a queue, so a slow mail server does not slow the page |
| Send mail safely | Your mailer | Send from your own address, and use the visitor's only as `Reply-To` |
| Keep a record | Handler or controller | Save the filtered data, and decide how long you keep it |
| Fill in known details | Before the form is rendered | Call `setData()` with the name and email of a signed-in visitor |

## Run the tests

```bash
cd examples/forms/shared && composer install && composer check
cd ../mezzio && composer install && composer check
cd ../mvc && composer install && composer check
```

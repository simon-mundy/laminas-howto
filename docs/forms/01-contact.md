# 1. Contact form

You will create, filter, validate and render a form.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/contact) · [laminas-mvc](https://mvc.practical-code.dev/contact)

**Assumes you can** [set up a Mezzio handler](../prerequisites/mezzio/handler.md) or [an MVC controller](../prerequisites/mvc/controller.md) and [register routes](../prerequisites/routes.md), and that you have done [chapter 0](00-setup.md).

You will build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Show the form

### Step 1: Describe the fields

`parent::init()` adds CSRF protection. Everything after it is yours.

```php title="shared/src/Contact/ContactForm.php"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.1.php"
```

### Step 2: Write a template

`formRow` renders a label, a field and its errors in one call, and is a good way to see a form working.

```php+html title="shared/templates/contact.phtml"
--8<-- "examples/forms/steps/01-contact/shared/contact.1.phtml"
```

### Step 3: Render it

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ContactController.php"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.1.php"
    ```

### Step 4: Connect the route

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ContactHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/ContactConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/ContactConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/contact.php"
    --8<-- "examples/forms/mezzio/config/routes/contact.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ContactControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ContactControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/contact.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/contact.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

Open `/contact` and the form appears.

## Handle what is sent

### Step 5: Trim and require

Add an input filter. Every field is trimmed and must not be empty.

```php title="shared/src/Contact/ContactForm.php" hl_lines="8 13 21 23-40"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.2.php"
```

### Step 6: Validate the submission

On `POST`, give the form the data and ask whether it is valid. If it is not, the page shows what is wrong.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php" hl_lines="36-44"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ContactController.php" hl_lines="10 12 28-39"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.2.php"
    ```

### Step 7: Accept the message

When the data is valid, do your work, leave a confirmation and redirect.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php" hl_lines="10 14-15 35-36 47-50 55-56"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.3.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ContactController.php" hl_lines="11 13 25 32-33 41-44 49-50"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.3.php"
    ```

Then show the confirmation in the template:

```php+html title="shared/templates/contact.phtml" hl_lines="8 16-18"
--8<-- "examples/forms/steps/01-contact/shared/contact.2.phtml"
```

## Finish it

### Step 8: Write helpful messages

Add length limits, and say what to do in words people understand.

```php title="shared/src/Contact/ContactForm.php" hl_lines="14-15 30-41 44-46 49-64 108-116"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.3.php"
```

### Step 9: Make it accessible

On its own, `formRow` does not print the `hint` option, set `aria-invalid` or tie errors to their field with `aria-describedby`, and it puts the errors after the field. Swap it for the [field partial](00-setup.md#accessible-field-and-error-templates), add the error summary, and mark the page title when something is wrong.

```php+html title="shared/templates/contact.phtml" hl_lines="12 14 22 26-28"
--8<-- "examples/forms/steps/01-contact/shared/contact.3.phtml"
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

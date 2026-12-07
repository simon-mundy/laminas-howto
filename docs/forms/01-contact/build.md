# Build the form

In this stage, you'll describe the form, put it on a page and connect it to an address. By the end, you'll see it in your browser.

## Step 1: Describe the fields

The form itself can be configured in a few ways, but for the purpose of clarity we'll use the public `add()` method, which can accept array configuration.

Each field is defined with a `name`, a `type` (typically a string alias or a class string), various `Laminas\Form` `options`, and then `attributes`, which will help pass HTML control definitions and attributes. Please refer to the [laminas-form documentation](https://docs.laminas.dev/laminas-form/) for the details of types, options and approaches to form definitions.

Our form extends the protected base form from your [component setup](../00-setup.md), so calling `parent::init()` first adds [CSRF][csrf] protection: a hidden value that stops other websites from submitting your form in a visitor's name. Your fields will follow directly after.

A few attributes are there to help people fill in the form. `autocomplete` lets the browser offer their name and email address. The `Email` type brings up a suitable keyboard on devices with an on-screen one, while `autocapitalize="none"` and `spellcheck="false"` stop the device "correcting" an address. Six `rows` gives the message enough room to be read back. Each `id` connects a label to its field.

We haven't set any limits yet. Those arrive in [step 6](process.md#step-6-decide-what-to-accept), along with the checks that enforce them.

```php title="shared/src/Contact/ContactForm.php"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.1.php"
```

## Step 2: Write a template

You'll want to set up your view template to see your form in action. The quickest way to get there is to use the `formRow()` [view helper][view-helper] for each of the form's fields, as it automatically renders the label, control and any error messages, and respects the template's HTML Doctype settings. We'll start with the least-detailed implementation now and then improve on it in [step 10](polish.md#step-10-make-it-accessible).

In the template, `headTitle()` sets the page title and `prepare()` gets the form ready to be displayed. `openTag()` and `closeTag()` write the `<form>` element itself, which submits with `POST`. The hidden CSRF value and the send button need no label, so `formElement()` renders just the control for each.

Save it as `templates/forms/contact.phtml` in Mezzio, or `module/Application/view/forms/contact.phtml` in Laminas MVC.

```php+html title="shared/templates/contact.phtml"
--8<-- "examples/forms/steps/01-contact/shared/contact.1.phtml"
```

## Step 3: Show the form

Now that you have a form that can be processed and a view template that renders it, we need to let our application know how to receive, validate and do something with a form submission. We'll start here by putting the form on the page, and add the rest in [steps 5 to 9](process.md).

Using either your [handler][handler] (Mezzio) or [controller][controller] (Laminas MVC), you will need to create an instance of the form. These examples retrieve it from the `FormElementManager`, a Laminas [service manager][service-manager] for forms and their elements, and pass it to the view template.

The form also needs a CSRF guard: the object that creates the hidden value, and later checks the one that comes back with a submission. In Mezzio, the CSRF [middleware][middleware] (code that runs before your handler) attaches a guard to each request, and we wrap it in the `MezzioCsrfGuard` from your [component setup](../00-setup.md) so the form can use it. In Laminas MVC, the `SessionCsrfGuard` from the same setup is passed in when your controller is built, which we'll arrange in step 4.

**In Mezzio,** `handle()` receives the request and returns a response. We ask the template renderer to turn `forms::contact` into HTML, passing it the form, and send that back in an `HtmlResponse`.

**In Laminas MVC,** `formAction()` is the action our route will call. It returns a `ViewModel`, which carries the form to the view, and `setTemplate()` chooses `forms::contact`.

There's no need to register `ContactForm` anywhere, as the `FormElementManager` can create it from its class name.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ContactController.php"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.1.php"
    ```

## Step 4: Connect the route

Your handler or controller is ready, but your application doesn't yet know when to use it. We need to tell it two things: how to build the class, and which address should lead to it.

A handler or controller is created by a [factory][factory], a small class that fetches everything it needs and passes it in as it's constructed. Each factory is handed the [container][container]: the application's own service manager, which can supply anything registered with it. The most important of these here is the `FormElementManager`. When you ask it for a form, it creates the form, gives it access to the [filters][filter] and [validators][validator] it will need, and calls `init()`, so it's ready for processing.

We then register the factory in the configuration, and add a [route][route] so that `/contact` leads to your handler or controller. The same address will show the form now and receive submissions later.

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

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ContactControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ContactControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/contact.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/contact.config.php"
    ```

**In Mezzio,** open `config/config.php` and add `App\ContactConfigProvider::class,` to the list, after `App\ConfigProvider::class,`. Then open `config/routes.php` and add this line inside the function: `(require __DIR__ . '/routes/contact.php')($app);`. Mezzio finds the `forms::contact` template through the `forms` path from your [component setup](../00-setup.md).

**In Laminas MVC,** copy the `contact` route, the controller factory and the `forms::contact` entry into the matching `router`, `controllers` and `view_manager` sections of your `module.config.php`. Add `use Laminas\Router\Http\Literal;` at the top if it isn't there, and change the template path to `__DIR__ . '/../view/forms/contact.phtml'`.

Open `/contact` in your browser and you'll see your form. Sending it only shows an empty form again for now, which is what we'll work on next.

[container]: ../../glossary.md#container "The object that holds everything your application knows how to build, and supplies it when asked. These tutorials use a service manager."
[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[filter]: ../../glossary.md#filter "A rule that tidies a value before it’s checked, such as trimming spaces."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."
[service-manager]: ../../glossary.md#service-manager "The Laminas container. It creates objects when you ask for them, using factories you register."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."
[view-helper]: ../../glossary.md#view-helper "Something you call from a template to produce output, such as the HTML for a field."

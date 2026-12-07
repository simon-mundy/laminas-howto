# Show the form

In this stage, you'll build a form with a file field, and show it on its own page. By the end, you'll see the form in your browser, though it won't do anything with a file yet.

## Step 1: Add a file field

A `File` element writes `<input type="file">`, which lets people choose a file from their device. Like the other fields you've built, it has a label and an `id`. A submit button, "Upload photo", sends the form.

That's all the form needs for now. Its rules come in steps 5 to 7, each with the hint and the browser checks that describe it. A hint that promised a check the form didn't make yet would only mislead.

The form extends the protected base form, so [CSRF][csrf] protection comes with it, and it needs no [factory][factory] of its own.

```php title="shared/src/Avatar/AvatarForm.php"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.1.php"
```

Save it in a new `Forms/Avatar/` folder.

## Step 2: Write a template

The template follows the ones you've written before, with the error summary, a heading and a place for a confirmation, which step 8 provides.

A form that sends a file must say so, with `enctype="multipart/form-data"` on its `<form>` element. Without it, the browser sends only the file's name. You don't write the attribute yourself. The `File` element adds it to the form when the form is prepared, and your `prepareFormPresentation()` helper prepares it. So the template calls the helper first, before it opens the form.

Save it as `templates/forms/avatar.phtml` in Mezzio, or `module/Application/view/forms/avatar.phtml` in Laminas MVC.

```php+html title="shared/templates/avatar.phtml"
--8<-- "examples/forms/shared/templates/avatar.phtml"
```

## Step 3: Show the page

For now, the [handler][handler] or [controller][controller] only shows the form. It fetches the form, gives it a CSRF guard, and shows the template with any [flash message][flash-message]. Taking the upload waits until step 8, once the form checks what it receives.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandler.php"
    --8<-- "examples/forms/steps/07-avatar-upload/mezzio/AvatarHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/AvatarController.php"
    --8<-- "examples/forms/steps/07-avatar-upload/mvc/AvatarController.1.php"
    ```

## Step 4: Connect the route

As before, a factory builds the handler or controller, and a [route][route] leads `/avatar` to it. Nothing else needs registering.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/AvatarHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/AvatarConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/AvatarConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/avatar.php"
    --8<-- "examples/forms/mezzio/config/routes/avatar.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/AvatarControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/AvatarControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/avatar.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/avatar.config.php"
    ```

**In Mezzio,** add `App\AvatarConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/avatar.php')($app);`.

**In Laminas MVC,** copy the `avatar` route, the controller factory and the `template_map` entry into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template path to `__DIR__ . '/../view/forms/avatar.phtml'`.

Open `/avatar` in your browser, and you'll see a "Profile photo" field and an "Upload photo" button. Choose any file and upload it, and the empty form comes back, as nothing takes the file yet. Step 8 changes that.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

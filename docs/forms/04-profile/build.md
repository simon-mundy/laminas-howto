# Build the form

In this stage, you'll describe the profile form, the profile it edits, and where that profile comes from. By the end, you'll see the form in your browser, though not yet filled in.

## Step 1: Describe the fields

We'll start with the two details every profile has, a name and an email address, and add the rest from [step 7](fields.md#step-7-ask-for-a-country). Their rules are the registration form's, and work the same way. The name is trimmed, required and at most 100 characters. The email address keeps the `Email` element's own format check, with our `NotEmpty` check put ahead of it by a higher `priority`. As before, we don't use `error_message` on the email address, because [step 10](polish.md#step-10-let-people-keep-their-own-address) gives it a second reason to fail.

`maxLength()` is a new small method of our own, as later fields need a length limit too. The email address has `autocomplete="email"` this time, rather than `"username"`, because nobody is choosing a password here.

One line looks ahead. `setHydrator()` chooses how the form will copy values between its fields and an object. Nothing uses it until [step 6](bind.md#step-6-fill-the-form-from-the-profile), which explains it. The hydrator comes from `laminas-hydrator`, and the web address field in step 8 needs `laminas-uri`. Both were in your [install command](../00-setup.md#install).

```php title="shared/src/Profile/ProfileForm.php"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.1.php"
```

## Step 2: Write a template

The template follows the registration form's, with the error summary and field partial from your [component setup](../00-setup.md). For now it says that all fields are required. That changes in step 8, when the first optional fields arrive.

Save it as `templates/forms/profile.phtml` in Mezzio, or `module/Application/view/forms/profile.phtml` in Laminas MVC.

```php+html title="shared/templates/profile.phtml"
--8<-- "examples/forms/steps/04-profile/shared/profile.1.phtml"
```

## Step 3: Describe the profile

The forms so far collected something new. This one edits something that already exists, so before handling the request, we describe what's being edited.

`Profile` is a plain object with a public property for each detail a person can change. The website and description are optional, so they're nullable `?string` properties that start as `null`. The contact preference starts as `'email'`.

```php title="shared/src/Profile/Profile.php"
--8<-- "examples/forms/shared/src/Profile/Profile.php"
```

The profile to edit is the signed-in person's. Only your application knows who that is and where profiles are kept. So, as with the credential checker and the address lookup, your [handler][handler] or [controller][controller] asks through an interface with one method: `current()` returns the signed-in person's profile.

```php title="shared/src/Profile/ProfileProviderInterface.php"
--8<-- "examples/forms/shared/src/Profile/ProfileProviderInterface.php"
```

This stand-in returns the same person every time: Sam Taylor, `sam@example.com`, in Australia. It builds a fresh profile for each request, so anything you save is forgotten when the page reloads. Replace it with a class that loads the signed-in person's profile from your storage.

```php title="shared/src/Profile/DemoProfileProvider.php"
--8<-- "examples/forms/shared/src/Profile/DemoProfileProvider.php"
```

Save all three in a new `Forms/Profile/` folder.

## Step 4: Handle the request

The handler or controller follows the pattern you know from the registration form. It fetches the form, gives it a [CSRF][csrf] guard, checks a `POST` with `setData()` and `isValid()`, then stores a [flash message][flash-message] and redirects back to `/profile` with a `303`.

For now, the form isn't connected to any profile, so its fields start empty. Step 6 changes that.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandler.php"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ProfileController.php"
    --8<-- "examples/forms/steps/04-profile/mvc/ProfileController.1.php"
    ```

## Step 5: Connect the route

As before, a [factory][factory] builds the handler or controller, and a [route][route] leads `/profile` to it. The factory already passes in the profile provider from step 3, though nothing uses it until step 6. PHP ignores the extra argument until then.

The configuration also says which provider to use: an alias points `ProfileProviderInterface` at the stand-in, just as the registration form's alias did for the address lookup. The Laminas MVC configuration also maps `forms::radios`, a partial you'll add in step 9. Mezzio finds it through the `forms` path instead.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ProfileHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/ProfileConfigProvider.php"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileConfigProvider.1.php"
    ```

    ```php title="mezzio/config/routes/profile.php"
    --8<-- "examples/forms/mezzio/config/routes/profile.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/profile.config.php"
    --8<-- "examples/forms/steps/04-profile/mvc/profile.config.1.php"
    ```

**In Mezzio,** add `App\ProfileConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/profile.php')($app);`.

**In Laminas MVC,** copy the `profile` route, the controller factory, the `service_manager` entries and the two `template_map` entries into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template paths to `__DIR__ . '/../view/forms/profile.phtml'` and `__DIR__ . '/../view/forms/radios.phtml'`.

Open `/profile` in your browser and you'll see your form, with empty fields. Type your name and `alex@example.com`, and save. You'll see "Saved your profile.", and the fields are empty again, because nothing is stored yet. Step 6 fills them from the profile.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

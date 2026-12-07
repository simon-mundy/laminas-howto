# Setup

## Objectives

Every form in these tutorials relies on a few shared pieces: some packages, a little configuration, protection against forged submissions, and templates that show fields and errors clearly. You set them up once, here, and each tutorial can then concentrate on its own form.

By the end, your application will have:

- The packages `laminas-form` needs
- Sessions and protection against forged submissions
- Templates for fields and error messages
- Styles for your forms

There's nothing new to see in your browser yet. Your first form appears in the [contact form](01-contact/index.md) tutorial.

## Before you begin

Make sure you:

- Have a working Mezzio or Laminas MVC application
- Run PHP 8.4 with the `intl` extension, which `laminas-i18n` needs for the form [view helpers][view-helper]
- Can run Composer commands in your project
- Use `laminas-view` for your templates, with a layout that prints `headTitle()`

## Install

Run this from the top of your project. It adds `laminas-form`, along with what's needed to display forms, keep a session and show a one-off confirmation. `--with-all-dependencies` lets Composer change the versions of packages you already have, where that's needed.

=== "Mezzio"

    ```bash title="mezzio/bin/install.sh"
    --8<-- "examples/forms/mezzio/bin/install.sh:4"
    ```

=== "Laminas MVC"

    ```bash title="mvc/bin/install.sh"
    --8<-- "examples/forms/mvc/bin/install.sh:4"
    ```

`laminas-hydrator` and `laminas-uri` are first needed in the [edit profile form](04-profile/index.md).

Composer may do two things that look alarming but are expected. In the current Mezzio skeleton, it moves `mezzio-template` back from version 3 to 2, which the view renderer needs. It may also warn that `laminas-json` is abandoned, and for Laminas MVC `laminas-config` and `laminas-loader` too. The libraries above still require them.

The newest `laminas-mvc-skeleton` (2.4.0) doesn't accept PHP 8.4, so these tutorials assume you already have a Laminas MVC application.

## Get the files

Some of what you need is our own code rather than part of Laminas, so you'll copy it from [the Practical Code repository](https://github.com/simon-mundy/laminas-howto):

```bash
git clone https://github.com/simon-mundy/laminas-howto.git
```

Copy these from its `examples/forms/` folder into your application.

=== "Mezzio"

    The skeleton's flat layout keeps classes in `src/App/`, and its modular layout keeps them in `src/App/src/`. Use the column that matches yours.

    | Copy | Flat layout | Modular layout |
    |---|---|---|
    | `shared/src/Csrf/` | `src/App/Forms/Csrf/` | `src/App/src/Forms/Csrf/` |
    | `shared/src/View/` | `src/App/Forms/View/` | `src/App/src/Forms/View/` |
    | `mezzio/src/App/Csrf/MezzioCsrfGuard.php` | `src/App/Csrf/` | `src/App/src/Csrf/` |
    | `field.phtml`, `error-summary.phtml` and `checkbox.phtml` from `shared/templates/` | `templates/forms/` | `templates/forms/` |

    Composer already looks for `App` classes in these folders, so there's nothing more to configure.

=== "Laminas MVC"

    | Copy | To |
    |---|---|
    | `shared/src/Csrf/` | `src/Forms/Csrf/` |
    | `shared/src/View/` | `src/Forms/View/` |
    | `mvc/module/Application/src/Csrf/` | `module/Application/src/Csrf/` |
    | `field.phtml`, `error-summary.phtml` and `checkbox.phtml` from `shared/templates/` | `module/Application/view/forms/` |

    Composer doesn't yet know where to find classes in the `App\Forms` namespace. Add the second line below to the `autoload` section of your `composer.json`, keeping your existing entries:

    ```json
    "psr-4": {
        "Application\\": "module/Application/src/",
        "App\\Forms\\": "src/Forms/"
    }
    ```

    Then tell Composer to read it:

    ```bash
    composer dump-autoload
    ```

The code listings in these tutorials are titled with their path in the repository. In your application, leave off the leading `mezzio/` or `mvc/`, and read `shared/src/` as your `Forms` folder. For example, `shared/src/Contact/ContactForm.php` goes in `Forms/Contact/`. In Mezzio's modular layout, also read `mezzio/src/App/` as `src/App/src/`. For example, `mezzio/src/App/Handler/ContactHandler.php` goes in `src/App/src/Handler/`.

## Register the components

Your application now has the code, but needs to be told about it. These are the settings every form shares. Each tutorial then adds the few its own form needs.

=== "Mezzio"

    A [`ConfigProvider`][configprovider] is a class that hands your application a package's settings, including how to build its objects.

    Check that `config/config.php` lists each of these, and add any that are missing above `App\ConfigProvider::class`. Each one registers a package's services.

    - `Laminas\Filter\ConfigProvider::class`
    - `Laminas\Form\ConfigProvider::class`
    - `Laminas\Hydrator\ConfigProvider::class`
    - `Laminas\I18n\ConfigProvider::class`
    - `Laminas\InputFilter\ConfigProvider::class`
    - `Laminas\Validator\ConfigProvider::class`
    - `Mezzio\Csrf\ConfigProvider::class`
    - `Mezzio\Flash\ConfigProvider::class`
    - `Mezzio\LaminasView\ConfigProvider::class`
    - `Mezzio\Session\ConfigProvider::class`
    - `Mezzio\Session\Ext\ConfigProvider::class`

    Next, add the highlighted lines to your `App\ConfigProvider`. Add them to what's there rather than replacing the file. If yours builds `templates` in a separate method, such as `getTemplates()`, add the `forms` path there. A second `templates` entry would silently replace the first.

    - `doctype` tells the view helpers to write HTML5. Without it they write older markup, including an empty `action` on forms, which HTML5 doesn't allow. The `<!DOCTYPE html>` in your layout isn't enough
    - `view_helpers` registers `prepareFormPresentation()`, a view helper of our own that the [templates](#accessible-field-and-error-templates) rely on. Add its two `use` lines too
    - `cookie_httponly` stops scripts reading the session cookie, and `cookie_samesite` stops the browser sending it with forms posted from other sites. On a site served over HTTPS, also set `cookie_secure` to `true`
    - The `forms` path says where your copied templates are: `__DIR__ . '/../../templates/forms'` in the flat layout, or `__DIR__ . '/../../../templates/forms'` in the modular one
    - Leave out the `demo` path, which prints the note on our running examples, and keep your own `error` and `layout` paths

    ```php title="mezzio/src/App/ConfigProvider.php" hl_lines="7-8 19-27 33"
    --8<-- "examples/forms/mezzio/src/App/ConfigProvider.php"
    ```

    Last, add the session, flash and CSRF lines to `config/pipeline.php`: three `pipe()` calls after `ErrorHandler`, and their three `use` lines at the top. Leave your other [middleware][middleware] where it is. The [pipeline][pipeline] is the list of middleware that every request passes through, in order. The order matters: the session starts first, because flash messages and CSRF both store things in it.

    ```php title="mezzio/config/pipeline.php"
    --8<-- "examples/forms/mezzio/config/pipeline.php"
    ```

=== "Laminas MVC"

    Add any of these modules that your application doesn't already list, before `Application`. Your list is often in `config/modules.config.php`. This is how the example application does it, so don't replace your file with it.

    ```php title="mvc/config/application.config.php"
    --8<-- "examples/forms/mvc/config/application.config.php"
    ```

    Next, add the settings below to your `module/Application/config/module.config.php`, with the `use` lines at the top. The file also needs `namespace Application;`, so that the class names resolve. Add them to what's there rather than replacing the file.

    - `service_manager` says how to build the CSRF guard, using a [factory][factory]
    - `view_helpers` registers `prepareFormPresentation()`, a view helper of our own that the [templates](#accessible-field-and-error-templates) rely on
    - `cookie_httponly` stops scripts reading the session cookie, and `cookie_samesite` stops the browser sending it with forms posted from other sites. On a site served over HTTPS, also set `cookie_secure` to `true`
    - `session_storage` keeps session data in PHP's usual `$_SESSION`
    - `doctype` tells the view helpers to write HTML5. Without it they write older markup, including an empty `action` on forms, which HTML5 doesn't allow
    - The three `forms::` entries say where your copied templates are, such as `__DIR__ . '/../view/forms/field.phtml'`
    - Leave out `demo::intro`, which prints the note on our running examples, and keep your own layout and error entries

    ```php title="mvc/module/Application/config/module.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/module.config.php"
    ```

    In the example application, each form has its own configuration file, and the [`Module` class](https://github.com/simon-mundy/laminas-howto/blob/main/examples/forms/mvc/module/Application/src/Module.php) merges them. You can do the same, or copy each form's entries into `module.config.php`.

Reload a page of your application. It should look as it did before, with no errors. This checks your configuration; the copied classes are first used when you build a form.

## Protect forms against CSRF

Without protection, another website could make a visitor's browser submit your form. This is known as [CSRF][csrf]. To prevent it, each form carries a hidden value, called a token, which your application creates and then checks when the form comes back.

`laminas-form` has a `Csrf` element, but the [validator][validator] behind it is deprecated, so these tutorials use a small element of our own. Each form class has its own token, so opening one form doesn't expire another left open elsewhere. A token works once: if the same form is open in two tabs, only the newer one can be submitted, and the older one asks the visitor to submit again.

You've already copied the code, so there's nothing to type here. Read on to see how it works, or skip to [Add the stylesheet](#add-the-stylesheet).

### Shared by both frameworks

- **Guard interface:** the two things a form needs from your framework. `generate()` creates a token, and `validate()` checks one
- **Element:** the hidden field. It always shows a fresh token, and brings its own validator
- **Validator:** asks the guard whether the submitted token is right, and says the form has expired if not
- **Base form:** what your forms extend. `init()` adds the hidden field, `setCsrfGuard()` hands it the guard, and `setData()` discards unexpected lists

=== "Guard interface"

    ```php title="shared/src/Csrf/CsrfGuardInterface.php"
    --8<-- "examples/forms/shared/src/Csrf/CsrfGuardInterface.php"
    ```

=== "Element"

    ```php title="shared/src/Csrf/CsrfElement.php"
    --8<-- "examples/forms/shared/src/Csrf/CsrfElement.php"
    ```

=== "Validator"

    ```php title="shared/src/Csrf/CsrfValidator.php"
    --8<-- "examples/forms/shared/src/Csrf/CsrfValidator.php"
    ```

=== "Base form"

    ```php title="shared/src/Csrf/AbstractCsrfProtectedForm.php"
    --8<-- "examples/forms/shared/src/Csrf/AbstractCsrfProtectedForm.php"
    ```

**Why discard lists?** A request can send `name[]=x` where a field expects text. `laminas-form` can't print that back, so the page fails or shows "Array". The base form treats such a value as not sent, and a required field shows its usual message. Checkbox groups, multiple selects, fields for several files, CAPTCHAs and date selects still receive lists, and a field for one file still accepts the array PHP uses to describe it. Fields inside fieldsets aren't checked, so tidy those yourself, as the [order lines](06-order-lines/build.md#step-3-tidy-what-is-sent) tutorial does. A form that doesn't extend this class needs the same care, as the [search form](08-search/build.md#step-2-tidy-the-query-string) shows.

### Connect it to your framework

The last part gives the guard interface something real to do.

=== "Mezzio"

    `MezzioCsrfGuard` passes both jobs on to `mezzio-csrf`.

    ```php title="mezzio/src/App/Csrf/MezzioCsrfGuard.php"
    --8<-- "examples/forms/mezzio/src/App/Csrf/MezzioCsrfGuard.php"
    ```

=== "Laminas MVC"

    `SessionCsrfGuard` creates a random token, keeps it in the session and removes it once it has been checked. Its factory builds it.

    ```php title="mvc/module/Application/src/Csrf/SessionCsrfGuard.php"
    --8<-- "examples/forms/mvc/module/Application/src/Csrf/SessionCsrfGuard.php"
    ```

    ```php title="mvc/module/Application/src/Csrf/SessionCsrfGuardFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Csrf/SessionCsrfGuardFactory.php"
    ```

## Add the stylesheet

Your forms work without it, but errors and hints are much clearer with it. Copy `public/css/app.css` from either example application to the same place in yours, and link it from your layout, as [Styling forms](styling.md) shows.

## Accessible field and error templates

You copied these with the other files. Between them, they show each field so that everyone can tell what it's for and what went wrong.

- **Field:** one field's label, hint, error message and control, connected for people using a screen reader
- **Error summary:** a list of every problem at the top of the form, with a link to each field
- **Checkbox:** places the box before its label. You'll first need it in the [sign-in form](02-login/index.md)

Keep the template names, such as `forms::field` and `forms::error-summary`, because the other templates use them.

Before any of them are used, a form's template calls `prepareFormPresentation()`, our own view helper, in place of the form's `prepare()` method. It prepares the form, then goes through every field, including those inside fieldsets. A field with a problem is marked with `aria-invalid`, and `aria-describedby` connects each field to its hint and error message. That leaves the templates to deal only with layout.

```php title="shared/src/View/PrepareFormPresentation.php"
--8<-- "examples/forms/shared/src/View/PrepareFormPresentation.php"
```

=== "Field"

    ```php+html title="shared/templates/field.phtml"
    --8<-- "examples/forms/shared/templates/field.phtml"
    ```

=== "Error summary"

    ```php+html title="shared/templates/error-summary.phtml"
    --8<-- "examples/forms/shared/templates/error-summary.phtml"
    ```

=== "Checkbox"

    ```php+html title="shared/templates/checkbox.phtml"
    --8<-- "examples/forms/shared/templates/checkbox.phtml"
    ```

That's the shared groundwork done. Next, [build your first form](01-contact/index.md).

[configprovider]: ../glossary.md#configprovider "A class that hands your application a package’s settings, including how to build its objects."
[csrf]: ../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[middleware]: ../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[pipeline]: ../glossary.md#pipeline "In Mezzio, the list of middleware that every request passes through, in order."
[validator]: ../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."
[view-helper]: ../glossary.md#view-helper "Something you call from a template to produce output, such as the HTML for a field."

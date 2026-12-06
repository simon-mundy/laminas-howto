# 0. Wire up laminas-form

Assumes you have a working Mezzio or laminas-mvc application on PHP 8.4 with the `intl` extension. The form view helpers need `laminas-i18n`, which needs `intl`.

## Install

=== "Mezzio"

    ```bash title="mezzio/bin/install.sh"
    --8<-- "examples/forms/mezzio/bin/install.sh"
    ```

=== "laminas-mvc"

    ```bash title="mvc/bin/install.sh"
    --8<-- "examples/forms/mvc/bin/install.sh"
    ```

`laminas-hydrator` and `laminas-uri` are first needed in [chapter 4](04-profile.md), to bind objects and to check web addresses.

In the current Mezzio skeleton this downgrades `mezzio-template` from 3 to 2, which `mezzio-laminasviewrenderer` 2 needs. The newest `laminas-mvc-skeleton` (2.4.0) does not accept PHP 8.4, so these steps assume an existing MVC application.

Composer may warn that `laminas-json` is abandoned, and for MVC also `laminas-config` and `laminas-loader`. They are required by the libraries above.

## Where the files go

The examples keep the forms in a separate package so that both applications can load the same code. In your own application you can copy them straight in:

| In this repository | In your application |
|---|---|
| `examples/forms/shared/src/` | Any PSR-4 autoloaded directory. The classes use the `App\Forms` namespace, so in the Mezzio skeleton, `src/App/Forms/` works as it is. Elsewhere, change the namespace to your own |
| `examples/forms/shared/templates/` | Your template directory. Change the `vendor/laminas-howto/forms-shared/templates` paths in the configuration to match |

Keep the template names, such as `forms::field` and `forms::error-summary`, which the templates and handlers use.

## Register the components

The shared settings are set up here. Each later chapter then adds its own configuration file, so you can see exactly what one form needs. If you would rather keep a single `ConfigProvider` or `module.config.php`, copy the entries into it.

=== "Mezzio"

    ```php title="mezzio/config/config.php"
    --8<-- "examples/forms/mezzio/config/config.php"
    ```

    ```php title="mezzio/src/App/ConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/ConfigProvider.php"
    ```

    ```php title="mezzio/config/pipeline.php"
    --8<-- "examples/forms/mezzio/config/pipeline.php"
    ```

    ```php title="mezzio/config/routes.php"
    --8<-- "examples/forms/mezzio/config/routes.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/config/application.config.php"
    --8<-- "examples/forms/mvc/config/application.config.php"
    ```

    ```php title="mvc/module/Application/config/module.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/module.config.php"
    ```

    ```php title="mvc/module/Application/src/Module.php"
    --8<-- "examples/forms/mvc/module/Application/src/Module.php"
    ```

**Starting from the Mezzio skeleton?** Merge these listings into the files it gave you, and do not replace them. In `config/pipeline.php`, add the session, flash and CSRF lines after `ErrorHandler` and leave the skeleton's other middleware, such as the URL helper, where it is. In `src/App/ConfigProvider.php`, add the `view_helper_config` and `session` settings, the `layout` name and the `forms` template path to what is already there. Point the `forms` path at the directory where you copied the templates, and leave out the `demo` path.

**Tell laminas-view the page is HTML5.** The layout's `<!DOCTYPE html>` is not enough. Without the `doctype` setting, the view helpers write older markup, including `action=""` on forms, which HTML5 does not allow, and `required="required"`. Mezzio reads it from `view_helper_config`, and laminas-mvc from `view_manager`.

In Mezzio the order matters: session first, then flash messages and CSRF. See [Set up sessions](../prerequisites/sessions.md).

The `demo` template path and `demo::intro` template print the note at the top of each running example. Leave them, and the matching line in the layout, out of your own application.

## Protect forms against CSRF

`laminas-form` has a `Csrf` element, but the validator behind it is deprecated. These examples use a small element of their own, and ask each framework only to create and check a token.

Each form class has its own token, so opening the sign-in page does not expire a contact form left open elsewhere. A token works once: if the same form is open in two tabs, only the newer one can be submitted, and the older one asks the visitor to submit again.

### Shared by both frameworks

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

**Lists where one value belongs.** A request can send `name[]=x` where a field expects text. `laminas-form` cannot print that back, so the page fails or shows "Array". The base form treats such a value as not sent, and a required field shows its usual message. Checkbox groups, multiple selects, fields for several files, CAPTCHAs and date selects still receive lists. A field for one file still accepts the array PHP uses to describe it. Fields inside fieldsets are not checked, so tidy those yourself, as [chapter 6](06-order-lines.md) does. A form that does not extend this class needs the same care, as the search form in [chapter 8](08-search.md) shows.

### Framework adapter

=== "Mezzio"

    ```php title="mezzio/src/App/Csrf/MezzioCsrfGuard.php"
    --8<-- "examples/forms/mezzio/src/App/Csrf/MezzioCsrfGuard.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Csrf/SessionCsrfGuard.php"
    --8<-- "examples/forms/mvc/module/Application/src/Csrf/SessionCsrfGuard.php"
    ```

    ```php title="mvc/module/Application/src/Csrf/SessionCsrfGuardFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Csrf/SessionCsrfGuardFactory.php"
    ```

## Add the stylesheet

Copy the compiled CSS and link it from your layout, as described in [Styling forms](styling.md).

## Accessible field and error templates

Forms reuse these partials. The checkbox partial is first needed in [chapter 2](02-login.md).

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

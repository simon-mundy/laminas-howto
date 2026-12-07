# 0. Wire up authentication

Assumes you have done [chapter 0 of Forms](../forms/00-setup.md), which sets up sessions, CSRF protection and the field templates.

## Install

=== "Mezzio"

    ```bash title="mezzio/bin/install.sh"
    --8<-- "examples/authentication/mezzio/bin/install.sh"
    ```

=== "laminas-mvc"

    ```bash title="mvc/bin/install.sh"
    --8<-- "examples/authentication/mvc/bin/install.sh"
    ```

## Bring in the sign-in form

Both apps use these files from [chapter 2 of Forms](../forms/02-login/index.md): `LoginForm`, `CredentialCheckerInterface`, `DemoCredentialChecker`, `login.phtml` and `checkbox.phtml`.

The credential checker is the one place that knows your users. Replace the stand-in with your own user storage:

```php title="forms/shared/src/Login/CredentialCheckerInterface.php"
--8<-- "examples/forms/shared/src/Login/CredentialCheckerInterface.php"
```

```php title="forms/shared/src/Login/DemoCredentialChecker.php"
--8<-- "examples/forms/shared/src/Login/DemoCredentialChecker.php"
```

## Register the components

=== "Mezzio"

    ```php title="mezzio/config/config.php"
    --8<-- "examples/authentication/mezzio/config/config.php"
    ```

    ```php title="mezzio/src/App/AuthenticationConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/AuthenticationConfigProvider.php"
    ```

    `username` names the sign-in form's account field; the password field is `password` by default. The session adapter will not start without `redirect`, the page for visitors who are not signed in.

    Add the `auth` template path to your shared settings, and load the new route file:

    ```php title="mezzio/src/App/ConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/ConfigProvider.php"
    ```

    ```php title="mezzio/config/routes.php"
    --8<-- "examples/authentication/mezzio/config/routes.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/config/application.config.php"
    --8<-- "examples/authentication/mvc/config/application.config.php"
    ```

    ```php title="mvc/module/Application/config/authentication.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/authentication.config.php"
    ```

    ```php title="mvc/module/Application/src/Module.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Module.php"
    ```

## Connect the library to your users

=== "Mezzio"

    `mezzio-authentication` asks a user repository for a user. This one asks the credential checker first.

    ```php title="mezzio/src/App/Authentication/CheckedUserRepository.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/CheckedUserRepository.php"
    ```

    ```php title="mezzio/src/App/Authentication/CheckedUserRepositoryFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/CheckedUserRepositoryFactory.php"
    ```

=== "laminas-mvc"

    `laminas-authentication` asks an adapter for a result, and remembers a successful identity in its storage.

    ```php title="mvc/module/Application/src/Authentication/CredentialAdapter.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Authentication/CredentialAdapter.php"
    ```

    ```php title="mvc/module/Application/src/Authentication/AuthenticationServiceFactory.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Authentication/AuthenticationServiceFactory.php"
    ```

Both examples remember the email address as the identity. In your application, use something that finds the user again, such as an ID.

The `laminas-mvc` storage is given the configured session manager, so your cookie settings apply.

## Where the files go

| In this repository | In your application |
|---|---|
| `examples/authentication/shared/src/` | Any PSR-4 autoloaded directory. The classes use the `App\Auth` namespace |
| `examples/authentication/shared/templates/` | Your template directory. Keep the template name `auth::home` |

The `demo` template path prints the note at the top of each running example. Leave it, and the matching line in the layout, out of your own application.

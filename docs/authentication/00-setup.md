# Setup

## Objectives

The [sign-in form](../forms/02-login/index.md) checks an email address and password, then forgets the visitor as soon as the next page loads. To keep someone signed in, your application has to remember who they are from one page to the next. Both frameworks have a library that does this. Here you'll install it and connect it to your accounts, so that the chapters that follow can concentrate on signing people in and out and on protecting pages.

By the end, your application will have:

- The authentication library for your framework
- A way for that library to check an email address and password against your accounts
- A place for the classes and templates the later chapters add

There's nothing new to see in your browser yet. Signing in arrives in [Sign in and out](01-sign-in/index.md).

## Before you begin

Make sure you:

- Have completed your Laminas Form [component setup](../forms/00-setup.md), which sets up [sessions][session], protection against forged submissions, and the field templates
- Have built the [sign-in form](../forms/02-login/index.md), as these chapters use its form, template and credential checker

## Install

Run this from the top of your project. The two frameworks use different libraries for authentication, so their code differs more here than in Laminas Form.

- **Mezzio:** `mezzio-authentication` describes what an authentication service does, and `mezzio-authentication-session` keeps the signed-in person in the session
- **Laminas MVC:** `laminas-authentication` does both, and `laminas-mvc-plugin-identity` adds `identity()`, a [controller plugin][controller-plugin] that tells a controller who is signed in

=== "Mezzio"

    ```bash title="mezzio/bin/install.sh"
    --8<-- "examples/authentication/mezzio/bin/install.sh:4"
    ```

=== "Laminas MVC"

    ```bash title="mvc/bin/install.sh"
    --8<-- "examples/authentication/mvc/bin/install.sh:4"
    ```

## Get the files

You already have the sign-in form's files: `LoginForm`, `CredentialCheckerInterface`, `DemoCredentialChecker`, `login.phtml` and `checkbox.phtml`. The later chapters add a few classes of our own, shared by both frameworks, in the `App\Auth` namespace, along with two templates. Decide now where they'll go.

=== "Mezzio"

    Composer already finds `App` classes in `src/App/` (flat layout) or `src/App/src/` (modular layout), so put the classes in an `Auth/` folder there. Put the templates in `templates/auth/`.

=== "Laminas MVC"

    Put the classes in `src/Auth/`, and tell Composer where to find them. Add the third line below to the `autoload` section of your `composer.json`, and run `composer dump-autoload`:

    ```json
    "psr-4": {
        "Application\\": "module/Application/src/",
        "App\\Forms\\": "src/Forms/",
        "App\\Auth\\": "src/Auth/"
    }
    ```

    Put the templates in `module/Application/view/auth/`.

As in Laminas Form, each listing is titled with its path in the repository. Read `shared/src/` as your `Auth` folder, and `shared/templates/` as your `auth` template folder.

## Register the components

=== "Mezzio"

    Check that `config/config.php` lists these two, above `App\ConfigProvider::class`. Composer may have offered to add them when you installed.

    - `Mezzio\Authentication\ConfigProvider::class`
    - `Mezzio\Authentication\Session\ConfigProvider::class`

    Then add the highlighted `auth` template path to your `App\ConfigProvider`, beside the `forms` path from your component setup. Use `__DIR__ . '/../../templates/auth'` in the flat layout, or `__DIR__ . '/../../../templates/auth'` in the modular one. As before, leave out the `demo` path.

    ```php title="mezzio/src/App/ConfigProvider.php" hl_lines="31"
    --8<-- "examples/authentication/mezzio/src/App/ConfigProvider.php"
    ```

=== "Laminas MVC"

    Add `Laminas\Mvc\Plugin\Identity` to your list of modules, before `Application`. Composer may have offered to add it when you installed.

    ```php title="mvc/config/application.config.php" hl_lines="13"
    --8<-- "examples/authentication/mvc/config/application.config.php"
    ```

    Each later chapter adds its own `auth::` templates to `template_map` when it needs them.

## Connect the library to your users

In the sign-in form, your handler or controller asked the credential checker whether an email address and password were right. From now on, the library asks, and remembers the answer. Neither library knows your accounts, so each one asks a small class of your own. That class passes the question on to the credential checker, which stays the one place that knows your users.

=== "Mezzio"

    `mezzio-authentication` asks a user repository for the person behind an email address and password. Its `authenticate()` method returns a user, or `null` if the details are wrong. The library comes with repositories that read an htpasswd file or a database table. We write our own instead, so that your credential checker keeps doing the checking.

    ```php title="mezzio/src/App/Authentication/CheckedUserRepository.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/CheckedUserRepository.php"
    ```

    A user carries an [identity][identity] (here, the email address), along with any roles and details. A real site would load these where the comment says. The library provides a function that builds users, which the container knows as `UserInterface::class`. The [factory][factory] passes it in, along with the credential checker.

    ```php title="mezzio/src/App/Authentication/CheckedUserRepositoryFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/CheckedUserRepositoryFactory.php"
    ```

    Last, the configuration. Save it as `AuthenticationConfigProvider` beside your `ConfigProvider`, and add `App\AuthenticationConfigProvider::class,` after `App\ConfigProvider::class,` in `config/config.php`.

    - The `AuthenticationInterface` alias chooses `PhpSession`, the library's way of keeping the signed-in person in the session
    - The `UserRepositoryInterface` alias chooses our repository
    - `username` names the form's email field, so that `PhpSession` can find it. The password field is called `password` by default, which matches
    - `redirect` is the page for visitors who aren't signed in. Our own code sends them there in [Protect pages](02-protect-pages/index.md), but `PhpSession` refuses to start without it
    - The credential checker's alias and factory are the ones you registered for the sign-in form. If they're already in your `LoginConfigProvider`, leave them there

    ```php title="mezzio/src/App/AuthenticationConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/AuthenticationConfigProvider.php"
    ```

=== "Laminas MVC"

    `laminas-authentication` asks an adapter to check one set of details. The adapter returns a `Result`, which says whether they matched and, if they did, the identity to remember. The library has adapters for database tables and HTTP authentication. Ours passes the question to your credential checker. An adapter handles a single attempt, so it takes the email address and password when it's created, and your controller creates a new one each time.

    ```php title="mvc/module/Application/src/Authentication/CredentialAdapter.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Authentication/CredentialAdapter.php"
    ```

    `AuthenticationService` is what your controllers use. Its `authenticate()` method asks an adapter and, on success, stores the identity. `hasIdentity()` and `getIdentity()` tell you who is signed in. The [factory][factory] gives it session storage built on the session manager from your component setup, so your cookie settings apply.

    ```php title="mvc/module/Application/src/Authentication/AuthenticationServiceFactory.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Authentication/AuthenticationServiceFactory.php"
    ```

    Register the factory under `service_manager` in your `module.config.php`. The `identity()` plugin looks for the service by this name, `AuthenticationService::class`. The credential checker's alias and factory are the ones you registered for the sign-in form, so keep them where they are.

    ```php title="mvc/module/Application/config/authentication.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/authentication.config.php"
    ```

Both examples remember the email address as the identity, because it's all the stand-in account has. In your own application, remember something that never changes, such as the account's ID, and load the person's details from it when you need them. Changing an email address then doesn't sign anyone out, and nothing out of date stays in the session.

Reload a page of your application. It should look as it did before, with no errors. The library builds its objects the first time something asks for them, so a mistake here shows up in the [next chapter](01-sign-in/index.md), which lists the messages to look out for.

[controller-plugin]: ../glossary.md#controller-plugin "In Laminas MVC, a ready-made tool that any controller can call on, such as the one for flash messages."
[factory]: ../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[identity]: ../glossary.md#identity "What your application remembers about who is signed in, such as an email address or account ID."
[session]: ../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

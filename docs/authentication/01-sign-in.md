# 1. Sign in and out

You will keep someone signed in between pages, show who they are, and sign them out.

**Assumes you have done** [chapter 0](00-setup.md).

You will build the sign-in page one step at a time, then add signing out. Each step shows the whole file, with new and changed lines highlighted.

## Set up the routes

=== "Mezzio"

    ```php title="mezzio/src/App/SignInConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/SignInConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/sign-in.php"
    --8<-- "examples/authentication/mezzio/config/routes/sign-in.php"
    ```

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandlerFactory.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/sign-in.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/sign-in.config.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginControllerFactory.1.php"
    ```

The factories pass everything this chapter's classes need, and PHP ignores the extra arguments until a step uses them. The other factories follow the same pattern.

## Build the sign-in page

### Step 1: Show the form

Fetch `LoginForm`, give it CSRF protection and render it. Sending it only shows an empty form again.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.1.php"
    ```

### Step 2: Validate what was sent

On `POST`, give the form the data and ask whether it is valid. The CSRF token and the fields are checked before anything else happens.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="39-50"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="13 33-44"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.2.php"
    ```

### Step 3: Sign the visitor in

Pass the filtered values to the library. Redirect on success, or reject the credentials.

`laminas-mvc` also needs `regenerateId()`. The Mezzio adapter renews the session ID itself.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="10 12 28 51-58"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.3.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="8 10-12 15 18 27-29 32-33 52-64"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.3.php"
    ```

### Step 4: Turn away signed-in visitors

Someone who is already signed in has no use for the form, so redirect them before it is read.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="34-37"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.4.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="35-37"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.4.php"
    ```

## Show who is signed in

The home page needs a button that signs out. It is a form, so that it is sent with `POST` and a CSRF token.

```php title="shared/src/SignOutForm.php"
--8<-- "examples/authentication/shared/src/SignOutForm.php"
```

```php+html title="shared/templates/home.phtml"
--8<-- "examples/authentication/shared/templates/home.phtml"
```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/HomeHandler.php"
    --8<-- "examples/authentication/mezzio/src/App/Handler/HomeHandler.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/HomeController.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Controller/HomeController.php"
    ```

## Sign out

### Step 1: Check the token

Accept the request only if the CSRF token is valid.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LogoutHandler.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LogoutHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LogoutController.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutController.1.php"
    ```

### Step 2: End the session

Empty the session and give it a new ID.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LogoutHandler.php" hl_lines="15-16 49-53"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LogoutHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LogoutController.php" hl_lines="9 15 23-24 56-59"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutController.2.php"
    ```

## How it works

After a successful sign-in the visitor goes to the home page. [Chapter 2](02-protect-pages.md) changes this, so they can return to the page they asked for.

**Validate before you authenticate.** The form checks the CSRF token and the fields first. Only then are the filtered values passed to the library.

**Mezzio reads the session before the request.** If someone is already signed in, `authenticate()` returns them without looking at the password sent. The handler therefore sends signed-in visitors away before it reads the form. It asks with `GET`, because with `POST` the adapter would try the raw request body, which has not been validated.

**A new session ID at sign-in.** Without it, someone who planted a session ID in a visitor's browser could use it after the visitor signs in. This is called session fixation. The Mezzio adapter renews the ID itself. `laminas-authentication` does not, so the controller calls `regenerateId()`.

**Sign out with POST.** A link that signs out can be followed by another site, or fetched early by a browser. A form with a CSRF token cannot.

**Empty the session at sign-out.** Removing only the identity leaves other data for whoever uses the browser next. Both examples empty the session and renew its ID.

## Before you use this for real

- Limit repeated attempts, per account and per IP address. [Chapter 3](03-limit-attempts.md) does that.
- Honour "Keep me signed in", or take the box out of `LoginForm`, its rules and the template. It does nothing here.
- Serve the site over HTTPS and mark the session cookie `Secure`. See [Set up sessions](../prerequisites/sessions.md).
- Decide how long an idle session lasts.
- Nothing here protects a page yet. [Chapter 2](02-protect-pages.md) does that.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Sign out everywhere | User storage and a check on each request | Keep a version number for each user, store it in the session, and raise it to end every session |
| Sign out after a password change | Where the password is saved | Raise the same version number |
| Show recent sign-ins | After a successful sign-in | Record time and address, never the password |
| Ask again before sensitive changes | Before the change is made | Store when the password was last entered, and ask again after a few minutes |
| Clear browser data at sign-out | Sign-out response | Send a `Clear-Site-Data` header on HTTPS sites |

## Common mistakes

- Signing out with a plain link.
- Storing the whole user record, or the password hash, in the session.
- Keeping the same session ID after sign-in.
- Calling `authenticate()` on a Mezzio request before the form has been validated.

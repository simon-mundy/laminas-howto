# 2. Protect pages

You will keep a page for signed-in people only, and return a visitor to it after they sign in.

**Assumes you have done** [chapter 1](01-sign-in/index.md).

You will add an account page, guard it one step at a time, then bring visitors back to it after they sign in. Each step shows the whole file, with new and changed lines highlighted.

## Add the page

```php+html title="shared/templates/account.phtml"
--8<-- "examples/authentication/shared/templates/account.phtml"
```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AccountHandler.php"
    --8<-- "examples/authentication/mezzio/src/App/Handler/AccountHandler.php"
    ```

    ```php title="mezzio/src/App/ProtectedPagesConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/ProtectedPagesConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/protected-pages.php"
    --8<-- "examples/authentication/mezzio/config/routes/protected-pages.php"
    ```

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddlewareFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/RequireSignInMiddlewareFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/AccountController.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Controller/AccountController.php"
    ```

    ```php title="mvc/module/Application/config/protected-pages.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/protected-pages.config.php"
    ```

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListenerFactory.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Authentication/RequireSignInListenerFactory.php"
    ```

The routes and factories are the finished versions. They already name the guard you are about to write.

## Guard the page

### Step 1: Turn visitors away

Send anyone who is not signed in to the sign-in page.

=== "Mezzio"

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListener.php"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListener.1.php"
    ```

### Step 2: Remember where they were going

Keep the address in the session before redirecting. First, give the session key a home that both the guard and the sign-in page can use:

```php title="shared/src/ReturnPath.php"
--8<-- "examples/authentication/steps/02-protect-pages/shared/ReturnPath.1.php"
```

Then store the address:

=== "Mezzio"

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php" hl_lines="7 11-12 35-42"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListener.php" hl_lines="7 11 14-15 25 41-50"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListener.2.php"
    ```

### Step 3: Stop the browser keeping the page

Only Mezzio needs this. PHP already sends the header when `laminas-mvc` starts the session.

=== "Mezzio"

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php" hl_lines="32-34"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.3.php"
    ```

=== "laminas-mvc"

    Nothing to change.

## Return after signing in

### Step 1: Check the address

Add a method that accepts only a path on your own site.

```php title="shared/src/ReturnPath.php" hl_lines="7-8 17-25"
--8<-- "examples/authentication/steps/02-protect-pages/shared/ReturnPath.2.php"
```

### Step 2: Redirect there

The sign-in page from [chapter 1](01-sign-in/index.md) always goes to the home page. Change it to read the remembered page, forget it, and redirect there.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="7 18-19 63-68"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/LoginHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="7 19 67-71"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/LoginController.1.php"
    ```

## How it works

**Protect a page by saying so on its route.** In Mezzio, put the middleware before the handler. In laminas-mvc, add `requires_sign_in` to the route's defaults.

**Why not `Mezzio\Authentication\AuthenticationMiddleware`?** It gives the adapter the request as it is. On a `POST` from a visitor who is not signed in, the adapter takes any email and password in the body and tries to sign in, with no CSRF check or validation. This middleware asks with `GET`, so only the session is read. It also remembers the page, which the library does not.

**Remember the page on the server.** The address is kept in the session, not in the URL or a hidden field, so a link made by someone else cannot choose where your visitor lands.

**Check it anyway.** `ReturnPath` accepts only a path on your own site. If the value ever comes from somewhere less trusted, it cannot send people to another site. This kind of mistake is called an open redirect.

**Remember only `GET`.** A redirect cannot repeat a form submission, so a visitor whose session ended while filling in a form lands on the home page after signing in.

**Keep the page out of the browser's store.** `Cache-Control: no-store` stops the Back button showing it after sign-out. PHP sends this when laminas-mvc starts the session. Mezzio sends it only when the session changes, so the middleware adds it.

## Before you use this for real

- Check every protected route. A route you forget to mark is public.
- Signed in is not the same as allowed. Check that this person may see this record.
- The remembered page stays until the next sign-in or sign-out. Someone who wanders off and signs in later still lands on it.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Protect by default | The guard | Guard every route, and mark the public ones instead |
| Say why they must sign in | The guard | Flash a short message before redirecting |
| Roles and permissions | After the guard | Use `mezzio-authorization`, or `laminas-permissions-rbac` |
| Answer API requests differently | The guard | Send status 401 instead of a redirect |
| Show account links only when signed in | Layout | Ask for the identity there |

## Common mistakes

- Taking the return address from a query parameter without checking it.
- Accepting `//example.com` because it starts with a slash. Browsers read it as another site.
- Hiding a link and leaving its page open.

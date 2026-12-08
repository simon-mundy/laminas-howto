# Return after signing in

The guard sends visitors to the sign-in page, but once they've signed in they land on the home page, and have to find their way back. In this stage, the guard remembers where they were going, and the sign-in page takes them there. By the end, opening `/account?x=1` while signed out, then signing in, brings you straight back to it.

## Step 4: Remember where they were going

The address has to be kept somewhere between the guard and the sign-in page. Many sites put it in the sign-in page's address, such as `/login?return=/account`. Then anyone can make a link that chooses where your visitor lands after signing in, including another website. Keeping it in the [session][session] instead means only your guard can set it.

The guard and the sign-in page must agree on the name it's kept under, so `ReturnPath` gives the name a home that both can use. Save it in your `Auth` folder. It gains a method in [step 5](#step-5-check-the-address).

```php title="shared/src/ReturnPath.php"
--8<-- "examples/authentication/steps/02-protect-pages/shared/ReturnPath.1.php"
```

The guard remembers the address, including any query string, only for a `GET` request. After signing in, the visitor is brought back with a redirect, which is always a `GET`, so it can't send a form again. Someone whose session ran out while filling in a form goes to the home page instead.

=== "Mezzio"

    The session is a request attribute, added by the session [middleware][middleware] from your component setup.

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php" hl_lines="7 11-12 37-44"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.3.php"
    ```

=== "Laminas MVC"

    A `Container` is how `laminas-session` keeps a named group of values in the session, as your CSRF guard does. The listener needs the session manager to create one, so it now arrives through the constructor, and the [factory][factory] passes it in.

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListener.php" hl_lines="7 11 14-15 25 41-50"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListener.2.php"
    ```

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListenerFactory.php" hl_lines="8 17"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListenerFactory.2.php"
    ```

The address is remembered but not used yet, so there's nothing new to see.

## Step 5: Check the address

Only your guard writes the remembered address, so it ought to be safe. Check it anyway before sending anyone there. If the value ever comes from somewhere less trusted, such as a later change that reads it from the sign-in page's address, the check stops it sending people to another site. That mistake is called an open redirect.

`from()` accepts only a path on your own site, and turns anything else into `/`, the home page. It takes `mixed`, because a session can hold any type of value. The pattern accepts a value that:

- Starts with a single `/`, and not `//`, because browsers read `//example.com` as another site
- Contains no backslash, because browsers read `/\example.com` the same way
- Contains no spaces, tabs, newlines or other control characters. Browsers drop some of these before reading an address, so `/`, a tab, then `/example.com` would become `//example.com`. A real path has these encoded, such as `%20` for a space, so nothing honest is turned away

```php title="shared/src/ReturnPath.php" hl_lines="7-8 11 17-25"
--8<-- "examples/authentication/steps/02-protect-pages/shared/ReturnPath.2.php"
```

Nothing calls `from()` until the next step.

## Step 6: Redirect there

The sign-in page now reads the remembered address, checks it with `ReturnPath::from()`, forgets it, and redirects there. Forgetting it means a later sign-in doesn't send the visitor somewhere they no longer meant to go. When nothing was remembered, `from()` gives the home page, as before.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="7 18-19 63-68"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/LoginHandler.1.php"
    ```

=== "Laminas MVC"

    The controller already has the session manager, from [step 3](../01-sign-in/sign-in.md#step-3-hand-the-password-to-the-library) of Sign in and out. It redirects with `toUrl()`, because the address isn't a route name.

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="7 19 67-71"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/LoginController.1.php"
    ```

Sign out, then open `/account?x=1`. After signing in, you'll be back at `/account?x=1`, with "You are signed in." Sign out again and sign in from the home page's link, and you'll land on the home page, because nothing was remembered.

[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

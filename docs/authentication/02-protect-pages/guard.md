# Guard a page

In this stage, you'll write a guard that turns away anyone who isn't signed in, put an account page behind it, and stop the browser keeping a copy of that page. By the end, `/account` will show your email address when you're signed in, and send you to the sign-in page when you're not.

## Step 1: Turn visitors away

A protected page needs something that runs before it and asks one question: is anyone signed in? If not, the visitor goes to the sign-in page instead, and the page itself never runs. Writing that check once, as a guard, means each protected page only has to say that it's protected.

=== "Mezzio"

    The guard is [middleware][middleware]: it receives the request before the [handler][handler], and decides whether to pass it on. If someone is signed in, it passes the request on, with the user attached as an attribute so that the handler can read it. If not, it redirects to `/login`.

    `mezzio-authentication` comes with `AuthenticationMiddleware`, which does almost the same job. We write our own because that one hands `authenticate()` the request as it is. On a `POST` from a visitor who isn't signed in, `PhpSession` would take any email address and password in the request and try to sign in with them, with no [CSRF][csrf] check and no validation. Our guard asks with `withMethod('GET')`, as the sign-in page does, so only the session is read. It will also remember the requested page, in [step 4](return.md#step-4-remember-where-they-were-going).

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.1.php"
    ```

=== "Laminas MVC"

    The guard is a listener. Laminas MVC handles each request as a series of events, and a listener is code that runs when one of them happens. This one listens for the route event, when the address is matched to a [route][route]. `AbstractListenerAggregate` keeps track of what `attach()` registers, so it can be removed again.

    The priority of −100 makes it run after the route has been matched, because the router's own listener runs first, at the default priority of 1. If the matched route isn't marked `requires_sign_in`, or someone is signed in, the listener does nothing. Otherwise it returns a redirect to `/login`. Returning a response from the route event ends the request there, so the [controller][controller] never runs.

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListener.php"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListener.1.php"
    ```

    The [factory][factory] passes in the authentication service.

    ```php title="mvc/module/Application/src/Authentication/RequireSignInListenerFactory.php"
    --8<-- "examples/authentication/steps/02-protect-pages/mvc/RequireSignInListenerFactory.1.php"
    ```

Nothing uses the guard yet, so there's nothing new to see until the next step.

## Step 2: Put the account page behind it

Now for a page worth protecting. The account page shows the signed-in person's [identity][identity], and any status message, such as "You are signed in." once [step 6](return.md#step-6-redirect-there) brings people back here. Save the template as `templates/auth/account.phtml` in Mezzio, or `module/Application/view/auth/account.phtml` in Laminas MVC.

```php+html title="shared/templates/account.phtml"
--8<-- "examples/authentication/shared/templates/account.phtml"
```

=== "Mezzio"

    The handler reads the user that the guard attached to the request, so it doesn't need to ask the library again. It never runs without one.

    ```php title="mezzio/src/App/Handler/AccountHandler.php"
    --8<-- "examples/authentication/mezzio/src/App/Handler/AccountHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/AccountHandlerFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Handler/AccountHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddlewareFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Authentication/RequireSignInMiddlewareFactory.php"
    ```

    The [ConfigProvider][configprovider] registers both factories. The route gives Mezzio a list, and Mezzio runs each one in turn, so the guard runs before the handler. Any page you list it in front of is protected. The route accepts `POST` as well as `GET`, as a page with a form would, so you can see that a form sent to it gets turned away too.

    ```php title="mezzio/src/App/ProtectedPagesConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/ProtectedPagesConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/protected-pages.php"
    --8<-- "examples/authentication/mezzio/config/routes/protected-pages.php"
    ```

    Add `App\ProtectedPagesConfigProvider::class,` to `config/config.php`, and `(require __DIR__ . '/routes/protected-pages.php')($app);` inside the function in `config/routes.php`.

=== "Laminas MVC"

    The controller asks the `identity()` plugin, as the home page does.

    ```php title="mvc/module/Application/src/Controller/AccountController.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Controller/AccountController.php"
    ```

    The configuration does four things:

    - `listeners` tells the application to fetch the guard from the service manager and attach it when it starts, so it sees every request
    - `service_manager` says how to build the guard
    - `requires_sign_in` in the route's defaults is what the guard looks for. Each default becomes a parameter of the matched route, so any route you mark this way is protected
    - The controller and template entries are the same as for any page

    ```php title="mvc/module/Application/config/protected-pages.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/protected-pages.config.php"
    ```

    Copy each part into the matching section of your `module.config.php`, and change the template path to `__DIR__ . '/../view/auth/account.phtml'`.

Sign out if you're signed in, then open `/account`. You'll be sent to the sign-in page. Sign in, and you'll land on the home page for now. Open `/account` again, and you'll see "Only sam@example.com can see this page."

## Step 3: Stop the browser keeping the page

When someone signs out, the account page can still be in their browser. Pressing Back may show it again, without asking your site, for anyone who uses the browser next. A `Cache-Control: no-store` header tells the browser not to keep a copy, so going back to the page asks your site again, and the guard turns the visitor away.

=== "Mezzio"

    Mezzio's session middleware sends this kind of header only when the session changes, which it usually doesn't on a second visit to the same page. So the guard adds `no-store` to every page it lets through.

    ```php title="mezzio/src/App/Authentication/RequireSignInMiddleware.php" hl_lines="29-31"
    --8<-- "examples/authentication/steps/02-protect-pages/mezzio/RequireSignInMiddleware.2.php"
    ```

=== "Laminas MVC"

    Nothing to change. When `laminas-session` starts the session, which happens as soon as the guard asks who is signed in, PHP sends `Cache-Control: no-store, no-cache, must-revalidate`. This comes from PHP's `session.cache_limiter` setting. If you change that setting, send the header yourself.

Open `/account` while signed in, and look at the response in your browser's developer tools. Its headers include `Cache-Control` with `no-store`.

[configprovider]: ../../glossary.md#configprovider "A class that hands your application a package’s settings, including how to build its objects."
[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[identity]: ../../glossary.md#identity "What your application remembers about who is signed in, such as an email address or account ID."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

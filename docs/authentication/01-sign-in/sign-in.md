# Sign in

In this stage, you'll add a home page that says who is signed in, then change your sign-in page so that the library remembers whoever gets in. By the end, you'll sign in and see your email address on the home page.

## Step 1: Show who is signed in

At the moment there's nowhere to see whether anyone is signed in, and nowhere to send people once they are. A home page solves both. It says who is signed in, or offers a link to sign in.

The template shows the [identity][identity] it's given, or a link to the sign-in page if there isn't one. Above that is a status message, which works as it does on the sign-in form's page. Save it as `templates/auth/home.phtml` in Mezzio, or `module/Application/view/auth/home.phtml` in Laminas MVC.

```php+html title="shared/templates/home.phtml"
--8<-- "examples/authentication/steps/01-sign-in/shared/home.1.phtml"
```

Your [handler][handler] (Mezzio) or [controller][controller] (Laminas MVC) asks the library who is signed in.

=== "Mezzio"

    `authenticate()` looks in the [session][session] first. If someone signed in earlier, it returns them as a user, and `getIdentity()` gives their email address. If not, it returns `null`. On a `GET` request, that's all it does. The home page only answers `GET`, so the request can go to it as it is.

    ```php title="mezzio/src/App/Handler/HomeHandler.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/HomeHandler.1.php"
    ```

    The [factory][factory] passes in the template renderer and the authentication service from your setup.

    ```php title="mezzio/src/App/Handler/HomeHandlerFactory.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/HomeHandlerFactory.1.php"
    ```

=== "Laminas MVC"

    The `identity()` plugin asks `AuthenticationService` from your setup, and returns the stored identity, or `null` if nobody is signed in. The controller needs nothing passed in yet.

    ```php title="mvc/module/Application/src/Controller/HomeController.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/HomeController.1.php"
    ```

Next, connect the address `/`. The sign-in [route][route] is the same as in the sign-in form, and the example application keeps it here with the others in this chapter.

Both skeleton applications come with a home page at `/`, using the route name `home`. Replace its route with this one, or the two will clash.

=== "Mezzio"

    ```php title="mezzio/src/App/SignInConfigProvider.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/SignInConfigProvider.1.php"
    ```

    ```php title="mezzio/config/routes/sign-in.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/sign-in.1.php"
    ```

    Add `App\SignInConfigProvider::class,` to `config/config.php`, and `(require __DIR__ . '/routes/sign-in.php')($app);` inside the function in `config/routes.php`. If you'd rather keep the sign-in form's `LoginConfigProvider` and `routes/login.php`, add only the home page's lines.

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/sign-in.config.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/sign-in.config.1.php"
    ```

    Copy the `home` route, the `HomeController` entry and the `auth::home` template entry into your `module.config.php`. The controller is built with `InvokableFactory` for now, because it takes no arguments. Change the template path to `__DIR__ . '/../view/auth/home.phtml'`.

Open `/` and you'll see "You are not signed in", with a link to the sign-in page. Signing in still behaves as it did in the sign-in form. It returns you to the sign-in page with "You are signed in.", but the home page still says you aren't, because nothing remembers you yet.

## Step 2: Send signed-in visitors home

Someone who is already signed in has no use for the sign-in form, so the sign-in page sends them to the home page before doing anything else.

In Mezzio, this check also has to come first for another reason. `authenticate()` returns whoever is in the session without looking at any password that's sent. If the handler signed people in before asking who was there, a signed-in visitor who sent the form would get through whatever they typed.

=== "Mezzio"

    The handler asks with `$request->withMethod('GET')`. On a `POST` request, `authenticate()` would also try the email address and password in the request, before the form has checked the [CSRF][csrf] token or the fields. Asking with `GET` reads the session only. `withMethod()` returns a changed copy, so the request itself is untouched.

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="13 30 36-39"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.1.php"
    ```

    The factory now passes in the authentication service too.

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php" hl_lines="9 21"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandlerFactory.1.php"
    ```

=== "Laminas MVC"

    `hasIdentity()` only reads the session, so the controller can ask it directly.

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="10 25 30-32"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.1.php"
    ```

    The factory now passes in the authentication service too.

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php" hl_lines="9 21"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginControllerFactory.1.php"
    ```

The credential checker is still doing the checking. You won't see a difference yet, because nobody can be signed in until the next step.

## Step 3: Hand the password to the library

Now the library takes over the check, and remembers whoever gets in.

The library also starts a fresh session when someone signs in. Without that, someone who had planted a session ID in a visitor's browser, through a shared computer or a crafted link, could use the session once the visitor signs in. This is called session fixation.

=== "Mezzio"

    The handler gives `authenticate()` a copy of the request whose body is the form's filtered values, using `withParsedBody()`. `PhpSession` finds the `email` and `password` fields named in your setup, and asks your user repository, which asks the credential checker. On success, it stores the user in the session, gives the session a new ID, and returns the user. Otherwise it returns `null`.

    The handler no longer needs the credential checker, so it leaves the constructor and the factory. A successful sign-in now goes to the home page, where its [flash message][flash-message] appears.

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="57 60"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandler.2.php"
    ```

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LoginHandlerFactory.2.php"
    ```

=== "Laminas MVC"

    The controller creates a `CredentialAdapter` with the form's filtered values, and passes it to `authenticate()`. The `Result` says whether it worked, and the service has already stored the identity in the session.

    `laminas-authentication` doesn't start a fresh session itself, so the controller calls `regenerateId()` on the session manager. That gives the session a new ID, keeps what's in it and deletes the old one. The session manager arrives through the constructor, and the factory passes it in.

    A successful sign-in now goes to the home page. Its flash message moves from the success list to the plain one, which the home page shows, because the sign-out messages in [step 5](sign-out.md#step-5-check-the-token) aren't all successes.

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="10 12 18 29 32 57-59 61-65 74"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginController.2.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php" hl_lines="11 23"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LoginControllerFactory.2.php"
    ```

The comment about limiting repeated attempts stays, as a reminder until [Limit sign-in attempts](../03-limit-attempts/index.md) does it.

Sign in as `sam@example.com` with the password `correct horse battery staple`. You'll arrive at the home page, with "You are signed in." and "Signed in as sam@example.com". Open `/login` again, and you're sent straight back. A wrong password gets the same message as before.

There's no way to sign out yet. Until the next stage, delete the site's cookies or close the private window to start again.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[identity]: ../../glossary.md#identity "What your application remembers about who is signed in, such as an email address or account ID."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."
[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

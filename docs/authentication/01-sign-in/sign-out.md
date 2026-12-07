# Sign out

People can sign in, but there's no way to sign out. In this stage, you'll add a sign-out button to the home page, check that it really came from your site, and then end the session. By the end, signing out returns you to the home page with "You are signed out."

## Step 4: Add a sign-out button

Signing out changes something, so it shouldn't happen just because a page was opened. A sign-out link can be followed by another website, or fetched early by a browser that's guessing where you'll go next. A button in a form is sent with `POST` instead, and carries a [CSRF][csrf] token that only your site can provide.

`SignOutForm` extends the same protected base form as your other forms, so the token comes with it. It sends to `/logout` and has one button. `EXPIRED` is the message for a token that's no longer valid, which you'll use in [step 5](#step-5-check-the-token). Save it in your `Auth` folder.

```php title="shared/src/SignOutForm.php"
--8<-- "examples/authentication/shared/src/SignOutForm.php"
```

The home page shows the button to signed-in visitors. The template now checks for the form rather than the identity, because the handler or controller creates the form only when someone is signed in. The form has no labelled fields or error messages, so the template calls `prepare()` itself rather than `prepareFormPresentation()`, and prints the hidden token and the button with `formElement()`.

```php+html title="shared/templates/home.phtml" hl_lines="8 20 24 26-29"
--8<-- "examples/authentication/steps/01-sign-in/shared/home.2.phtml"
```

=== "Mezzio"

    The handler creates the form when someone is signed in, and gives it the CSRF guard, just as the sign-in page does. The factory passes in the `FormElementManager`.

    ```php title="mezzio/src/App/Handler/HomeHandler.php" hl_lines="7-8 10 12-13 25 33-34 39-44 48"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/HomeHandler.2.php"
    ```

    ```php title="mezzio/src/App/Handler/HomeHandlerFactory.php" hl_lines="7 17"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/HomeHandlerFactory.2.php"
    ```

=== "Laminas MVC"

    The controller creates the form when someone is signed in, and gives it the CSRF guard, just as the sign-in page does. Both arrive through the constructor, so the controller needs a factory now.

    ```php title="mvc/module/Application/src/Controller/HomeController.php" hl_lines="7-9 18-21 33-38 42"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/HomeController.2.php"
    ```

    ```php title="mvc/module/Application/src/Controller/HomeControllerFactory.php"
    --8<-- "examples/authentication/mvc/module/Application/src/Controller/HomeControllerFactory.php"
    ```

    In your `module.config.php`, change the `HomeController` entry to use the new factory.

    ```php title="mvc/module/Application/config/sign-in.config.php" hl_lines="30"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/sign-in.config.2.php"
    ```

Sign in, and the home page shows a "Sign out" button. Pressing it gets a "not found" page for now, because nothing answers at `/logout` yet.

## Step 5: Check the token

Without a check, another website could sign your visitors out whenever it liked. So, before anything else, the sign-out page checks the token.

It's the familiar pattern: create the form, give it the guard and the posted data, and ask whether it's valid. An invalid or missing token sends the visitor home with the `EXPIRED` message. A valid one goes home too, and the next step signs them out on the way.

=== "Mezzio"

    The route accepts only `POST`. For any other method, Mezzio answers "405 Method Not Allowed", with an `Allow: POST` header.

    ```php title="mezzio/src/App/Handler/LogoutHandler.php"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LogoutHandler.1.php"
    ```

    ```php title="mezzio/src/App/Handler/LogoutHandlerFactory.php"
    --8<-- "examples/authentication/mezzio/src/App/Handler/LogoutHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/SignInConfigProvider.php" hl_lines="11-12 22-24"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/SignInConfigProvider.2.php"
    ```

    ```php title="mezzio/config/routes/sign-in.php" hl_lines="7 13"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/sign-in.2.php"
    ```

=== "Laminas MVC"

    A `Literal` route answers every method, so the controller turns away anything but `POST` itself, with the same 405 answer and `Allow: POST` header.

    ```php title="mvc/module/Application/src/Controller/LogoutController.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutController.1.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LogoutControllerFactory.php"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutControllerFactory.1.php"
    ```

    Copy the `logout` route and the `LogoutController` entry into your `module.config.php`.

    ```php title="mvc/module/Application/config/sign-in.config.php" hl_lines="12 19 26-32 37-39"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/sign-in.config.3.php"
    ```

Sign in and press "Sign out". You'll land on the home page, still signed in. To see the token check at work, open the home page in two tabs and press "Sign out" in the first one. Its token was replaced when the second tab opened, so you'll see "That page had expired. Try signing out again."

## Step 6: End the session

Now the sign-out page actually signs people out. It empties the whole [session][session], rather than just forgetting who was signed in, so nothing is left for the next person to use the browser. Then it gives the session a new ID, so a copy of the old one is useless. The "You are signed out." message is added afterwards, so it survives.

=== "Mezzio"

    `clear()` empties the session, including the signed-in user, and `regenerate()` gives it a new ID. The session comes from the request, as on the sign-in page, so the constructor doesn't change.

    ```php title="mezzio/src/App/Handler/LogoutHandler.php" hl_lines="15-16 49-53"
    --8<-- "examples/authentication/steps/01-sign-in/mezzio/LogoutHandler.2.php"
    ```

=== "Laminas MVC"

    `clearIdentity()` forgets who was signed in, clearing the storage empties everything else, and `regenerateId()` gives the session a new ID. The authentication service and the session manager arrive through the constructor, and the factory passes them in.

    ```php title="mvc/module/Application/src/Controller/LogoutController.php" hl_lines="9 15 23-24 56-59"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutController.2.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LogoutControllerFactory.php" hl_lines="8 10 20-21"
    --8<-- "examples/authentication/steps/01-sign-in/mvc/LogoutControllerFactory.2.php"
    ```

Sign in, then press "Sign out". You'll see "You are signed out." and "You are not signed in". The sign-in page works again, because nobody is in the session.

[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

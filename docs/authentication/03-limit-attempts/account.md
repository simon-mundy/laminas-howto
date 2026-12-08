# Limit one account

In this stage, you'll give the limiter somewhere to count attempts, build a first version that limits each account, and ask it before checking any password. By the end, the sixth wrong password for one account within 15 minutes is refused with "Too many sign-in attempts".

## Step 1: Count attempts on the server

A limit is only as good as its count. If the count were kept in the [session][session], someone guessing passwords could throw their cookie away and start afresh. So the counts are kept on your server, where every request can reach them, and any other servers your site runs on.

The interface says what the limiter needs from a store. `record()` counts one attempt against a key. It answers with an `AttemptCount`: the total so far, including this one, and the seconds until the count expires. It counts and answers in a single step. If it read the count and then wrote it back, many requests sent at once could all read the same count, and all be let through. `forget()` and `release()` are first used in [step 5](finish.md#step-5-forgive-a-success).

```php title="shared/src/AttemptStoreInterface.php"
--8<-- "examples/authentication/shared/src/AttemptStoreInterface.php"
```

`AttemptCount` holds the two answers together, so they always describe the same moment.

```php title="shared/src/AttemptCount.php"
--8<-- "examples/authentication/shared/src/AttemptCount.php"
```

This stand-in keeps the counts in SQLite. Replace it with a class that uses your own database or cache, keeping the same single-step counting.

- The constructor creates the table if it isn't there yet
- `record()` first deletes counts that have expired. Then one statement adds a row, or adds one to the existing row, and returns the new total and when it expires. `ON CONFLICT` and `RETURNING` make that one statement, and `RETURNING` is why it needs SQLite 3.35 or later
- Each count expires a fixed time after its first attempt. Adding to the count doesn't change the expiry, so trying again while refused doesn't make anyone wait longer. A fixed window like this is simple to count in one step. [Polish](polish.md) explains what it allows at the edges
- The current time comes from a function passed in, rather than from `time()` directly, so that tests can choose the time

```php title="shared/src/PdoAttemptStore.php"
--8<-- "examples/authentication/shared/src/PdoAttemptStore.php"
```

Save all three in your `Auth` folder. Nothing uses them until the next step.

## Step 2: Limit one account

Now the limiter itself. This first version counts attempts for each account, and refuses after five within 15 minutes.

- `wait()` records an attempt for the email address. While the total is 5 or fewer, it answers 0, meaning go ahead. Beyond that, it answers how many seconds are left before the count expires
- `key()` turns the email address into the key the store uses. It lowercases it first, so `Sam@example.com` and `sam@example.com` share one count. It adds the kind of count to the front, so that account counts stay apart from the IP address counts in [step 4](finish.md#step-4-limit-one-ip-address-too). Then it hashes the result, so the store holds no readable email addresses. A hash isn't secret, though: anyone who reads the store could hash a list of addresses and match them. [Polish](polish.md) says when to use a keyed hash instead
- `refusal()` turns those seconds into the message to show, rounded up to whole minutes, such as "Try again in 7 minutes". `LIFETIME` is how long a count lasts, in seconds

5 attempts in 15 minutes is a judgement call. A lower limit stops guessing sooner, but locks out more people who've forgotten their password. A higher one is kinder, but allows more guesses. Even this limit allows nearly 500 guesses a day against one account, which is why the [polish](polish.md) page asks you to think about what follows.

```php title="shared/src/SignInThrottle.php"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.1.php"
```

The limiter's [factory][factory] passes in the store. The store's factory opens the SQLite database named in the configuration, uses the limiter's `LIFETIME`, and passes in `time()` as the clock.

```php title="shared/src/SignInThrottleFactory.php"
--8<-- "examples/authentication/shared/src/SignInThrottleFactory.php"
```

```php title="shared/src/PdoAttemptStoreFactory.php"
--8<-- "examples/authentication/shared/src/PdoAttemptStoreFactory.php"
```

The configuration names the database file and registers both factories. Keep the file in a folder that isn't served to the web and is kept out of version control, such as `data/` at the top of your project, and make sure your web server can write to it. The examples ignore everything in `data/` except its `.gitignore`.

=== "Mezzio"

    ```php title="mezzio/src/App/SignInLimitConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/SignInLimitConfigProvider.php"
    ```

    Add `App\SignInLimitConfigProvider::class,` to `config/config.php`. If your `ConfigProvider` is in the modular layout's `src/App/src/`, add one more `/..` to the path.

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/sign-in-limit.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/sign-in-limit.config.php"
    ```

    Copy the `sign_in` and `service_manager` entries into your `module.config.php`. The path is right there too, because that file is in the same folder.

Nothing asks the limiter yet, so there's nothing new to see.

## Step 3: Refuse before checking the password

The sign-in page asks the limiter after the form is valid, and before the password is checked.

- **After the form is valid**, so a request with a bad [CSRF][csrf] token or an empty field is never counted. Another website can't use up someone's attempts by making their browser send the form
- **Before the password is checked**, so every attempt is counted, including ones sent at the same moment. Once the limit is reached, no password is checked at all, not even the right one, so a guesser learns nothing more

When the limiter answers more than 0, the page shows the form again, with `refusal()`'s message as the email address's error, so it also appears in the error summary. The answer has status 429, "Too Many Requests", and a `Retry-After` header giving the same wait in seconds, for browsers and scripts that read it. The answer is the same whether the account exists or not, so the limit can't be used to find out who has one. The comment that held this place since [Sign in and out](../01-sign-in/sign-in.md#step-3-hand-the-password-to-the-library) goes.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="8 33 61-71"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandler.1.php"
    ```

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php" hl_lines="7 21"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandlerFactory.1.php"
    ```

=== "Laminas MVC"

    The controller sets the status and header on its response, and returns the page as usual.

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="8 33 60-71"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginController.1.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php" hl_lines="7 25"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginControllerFactory.1.php"
    ```

Sign out, then try a wrong password for `sam@example.com` six times. The sixth try shows "Too many sign-in attempts. Try again in 15 minutes", and the right password is refused too. To start again sooner, delete `data/sign-in-attempts.sqlite`.

This first version counts successful sign-ins as well, so signing in five times within 15 minutes would lock you out. [Step 5](finish.md#step-5-forgive-a-success) fixes that.

[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

# 3. Limit sign-in attempts

You will slow down password guessing, whether it is aimed at one account or spread across many.

**Assumes you have done** [chapter 2](02-protect-pages/index.md).

You will add somewhere to count attempts, build the limiter one step at a time, then use it when someone signs in. Each step shows the whole file, with new and changed lines highlighted.

## Count the attempts

Counts must be kept on the server. A visitor who throws away their cookie must not get a fresh start.

```php title="shared/src/AttemptStoreInterface.php"
--8<-- "examples/authentication/shared/src/AttemptStoreInterface.php"
```

This stand-in uses SQLite. Use your own database or cache in its place.

```php title="shared/src/PdoAttemptStore.php"
--8<-- "examples/authentication/shared/src/PdoAttemptStore.php"
```

```php title="shared/src/PdoAttemptStoreFactory.php"
--8<-- "examples/authentication/shared/src/PdoAttemptStoreFactory.php"
```

It needs the `pdo_sqlite` extension with SQLite 3.35 or later, for `RETURNING`, and a directory it can write to, which is not served to the web. The examples use `data/`, kept out of version control.

## Build the limiter

### Step 1: Limit one account

Count each attempt against the email address, and refuse after five.

```php title="shared/src/SignInThrottle.php"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.1.php"
```

### Step 2: Limit one address

Someone can try one common password against many accounts. Count the visitor's IP address as well.

```php title="shared/src/SignInThrottle.php" hl_lines="11 17 29-30 32 34-37"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.2.php"
```

### Step 3: Forgive a success

A person who gets in should not carry their typing mistakes forward.

```php title="shared/src/SignInThrottle.php" hl_lines="40-44"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.3.php"
```

```php title="shared/src/SignInThrottleFactory.php"
--8<-- "examples/authentication/shared/src/SignInThrottleFactory.php"
```

## Register it

=== "Mezzio"

    ```php title="mezzio/src/App/SignInLimitConfigProvider.php"
    --8<-- "examples/authentication/mezzio/src/App/SignInLimitConfigProvider.php"
    ```

    ```php title="mezzio/src/App/Handler/LoginHandlerFactory.php" hl_lines="7 21"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandlerFactory.1.php"
    ```

    Add the provider to `config/config.php`.

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/sign-in-limit.config.php"
    --8<-- "examples/authentication/mvc/module/Application/config/sign-in-limit.config.php"
    ```

    ```php title="mvc/module/Application/src/Controller/LoginControllerFactory.php" hl_lines="7 25"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginControllerFactory.1.php"
    ```

    Add `sign-in-limit` to the list in `Module::getConfig()`.

## Use it

### Step 1: Ask before checking the password

When the limiter says no, check nothing. Answer with status 429 and say how long to wait.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="8 33 61-72"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="8 16 33 60-72"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginController.1.php"
    ```

### Step 2: Report a success

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="75"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="79"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginController.2.php"
    ```

## How it works

**Count first, then check.** If only failures were counted, many requests sent at once could all be checked before any was counted. The store adds one and reads the total in a single statement.

**The form comes first.** A request with a bad CSRF token or an empty field is never counted.

**The same answer for every account.** Unknown addresses are limited in the same way, so the message does not reveal who has an account.

**One account, five tries. One address, thirty.** Several people can share an address, such as an office, so its limit is higher. Both counts expire 15 minutes after the first attempt, and trying again while refused does not extend that.

**A success does not clear the address.** It takes back only its own attempt. Otherwise someone with one account of their own could sign in between guesses and never be stopped.

**No addresses in the store.** Keys are hashed. This keeps them out of casual view, though a short value such as an IP address can still be guessed from its hash.

## Before you use this for real

- Behind a proxy or load balancer, `REMOTE_ADDR` is the proxy. Everyone would share one limit. Take the visitor's address from your proxy only after configuring which proxy to trust, never from any `X-Forwarded-For` header you receive.
- Anyone who knows an email address can lock that account for 15 minutes by guessing. Decide whether that is acceptable for your site.
- With several servers, use a store they all share.
- Apply the same limiter to every place a password is accepted, including password reset and any API.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Wait longer each time | The limiter | Lengthen the lifetime each time the same key is refused |
| Tell the account owner | When an account is first refused | Send one email, with a link to reset the password |
| Challenge instead of refusing | The sign-in page | Show a CAPTCHA that people can complete without sight |
| Spot attacks | Where attempts are refused | Log the time and key, never the password |
| Refuse leaked passwords | Registration and password change | Check against a list of known passwords |

## Common mistakes

- Counting attempts in the session.
- Checking the password before asking the limiter.
- Treating `Sam@example.com` and `sam@example.com` as two accounts.
- Clearing every count after one successful sign-in.

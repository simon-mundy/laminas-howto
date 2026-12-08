# Finish the limiter

The limiter now protects each account, but it has two gaps. Someone can try one common password against many accounts, and never reach any account's limit. And because successful sign-ins count too, you could lock yourself out just by signing in often. In this stage, you'll close both gaps. By the end, one IP address is refused after 30 attempts within 15 minutes of its first, and signing in gives your account a fresh start.

## Step 4: Limit one IP address too

The limiter now keeps a second count for each IP address, and refuses once an address passes 30 attempts.

- **The address limit is higher** because many people can share one address, such as everyone in an office, a school or on some mobile networks. 30 still allows each of them a few mistakes
- **The address is counted first.** Once it's over its limit, `wait()` answers with the address count's time left, without counting the account. Otherwise, someone refused for guessing could keep using up other people's attempts and lock them out

```php title="shared/src/SignInThrottle.php" hl_lines="13 19 44-45 47 49-53"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.2.php"
```

The sign-in page passes in the address the request came from, which PHP gives as `REMOTE_ADDR`. If your site is behind a proxy or load balancer, `REMOTE_ADDR` is the proxy's address, so every visitor would share one count. In that case, take the visitor's address from the header your proxy adds, and only when the request really came through your own proxy.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="61-64"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandler.2.php"
    ```

=== "Laminas MVC"

    The controller now uses the `PhpEnvironment` request class, which can read server values with `getServer()`. That's the class Laminas MVC already passes in, so only the `use` line changes.

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="16 60-63"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginController.2.php"
    ```

Testing 31 attempts by hand takes a while. To see the limit sooner, change `ADDRESS_LIMIT` to 3 for a moment. Delete `data/sign-in-attempts.sqlite`, then try a wrong password with four different email addresses. The fourth is refused, even though no account has reached its limit. Change `ADDRESS_LIMIT` back afterwards.

## Step 5: Forgive a success

A new `succeeded()` method runs once the password is right.

- **It forgets the account's count**, so the owner's earlier mistakes no longer count against them
- **It takes one attempt back from the address count**, so people signing in successfully don't use up the address limit for others sharing it
- **It doesn't clear the address count.** If it did, someone with an account of their own could sign in between guesses, and keep guessing at other accounts without ever reaching the limit

```php title="shared/src/SignInThrottle.php" hl_lines="41-45"
--8<-- "examples/authentication/steps/03-limit-attempts/shared/SignInThrottle.3.php"
```

The sign-in page calls `succeeded()` straight after the password is accepted.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/LoginHandler.php" hl_lines="77"
    --8<-- "examples/authentication/steps/03-limit-attempts/mezzio/LoginHandler.3.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/LoginController.php" hl_lines="81"
    --8<-- "examples/authentication/steps/03-limit-attempts/mvc/LoginController.3.php"
    ```

Delete `data/sign-in-attempts.sqlite`. Try a wrong password for `sam@example.com` four times, then sign in with the right one and sign out again. A wrong password now shows the usual error, instead of "Too many sign-in attempts".

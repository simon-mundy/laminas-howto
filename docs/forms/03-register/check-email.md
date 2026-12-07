# Reject a taken address

Your form accepts any well-formed email address, even one that already has an account. Here you'll ask your application whether an address is free, and turn it away if it isn't.

## Step 5: Ask whether an address is taken

Two accounts can't share an email address, as it's what people sign in with. A form can check that an address is well formed, but only your application knows which ones already have accounts. As with the sign-in form, the form stays out of it and asks a separate object, through an interface with one method: `isAvailable()` takes an email address and answers `true` or `false`.

```php title="shared/src/Register/EmailAvailabilityInterface.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailabilityInterface.php"
```

So that you can try it before connecting your own accounts, this stand-in treats `sam@example.com` and `pat@example.com` as taken. It compares them in lower case, so `Sam@Example.com` counts as taken too. Replace it with a class that looks the address up in your user storage, and ignore case there as well.

```php title="shared/src/Register/DemoEmailAvailability.php"
--8<-- "examples/forms/shared/src/Register/DemoEmailAvailability.php"
```

The input filter needs a [validator][validator] to report a taken address, so we write a small one of our own. It extends `AbstractValidator`, which looks after the messages. `$messageTemplates` gives each problem a code and a message, and `error()` records the message for that code when `isValid()` finds the problem.

Our validator is given the lookup and the element's format check from [step 1](build.md#step-1-describe-the-fields-and-their-rules). It only asks the lookup about an address that passes the format check, and lets anything else through for the format check to report. Your storage is then only ever asked about real addresses.

There are other ways to do this. laminas-validator's `Callback` validator could call the lookup for us, but by default it catches exceptions and reports them as invalid input. A database outage would then look like a bad email address. Our own class lets the error through, so you'll know something has gone wrong.

```php title="shared/src/Register/EmailAvailableValidator.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailableValidator.php"
```

Save all three in your `Forms/Register/` folder. We'll give them to the form in step 6.

Two things this check can't do. Two people can register the same address at almost the same moment, and both pass. Your database has the last word, so put a unique index on the email column and handle the failure when saving. And saying "already uses this email address" tells anyone who has an account. The sign-in form avoided that, and you might too: [Next steps](next-steps.md) describes how.

## Step 6: Give the form the lookup

The validator needs the lookup, and the validator is created in the form's input filter. So the form needs the lookup too. It receives it in its constructor, and passes it to `EmailAvailableValidator` with the format check.

```php title="shared/src/Register/RegisterForm.php" hl_lines="22-23 30-34 61"
--8<-- "examples/forms/steps/03-register/shared/RegisterForm.2.php"
```

Until now, the `FormElementManager` could create the form from its class name alone. Now that the form needs something passed in, it needs a [factory][factory] that fetches the lookup from the [container][container]:

```php title="shared/src/Register/RegisterFormFactory.php"
--8<-- "examples/forms/shared/src/Register/RegisterFormFactory.php"
```

We register the factory under `form_elements`, the section of the configuration that the `FormElementManager` reads. It still calls `init()` after the factory has built the form, so your fields are added as before. We also tell the container which lookup to use: an alias says that `EmailAvailabilityInterface` means the stand-in for now, and `InvokableFactory` is a ready-made factory for classes that need nothing passed in. When you have your own lookup, you only change the alias and register your class.

=== "Mezzio"

    ```php title="mezzio/src/App/RegisterConfigProvider.php" hl_lines="7-10 13 22-24 26-33"
    --8<-- "examples/forms/steps/03-register/mezzio/RegisterConfigProvider.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/register.config.php" hl_lines="7-10 12 15 26 31-45"
    --8<-- "examples/forms/steps/03-register/mvc/register.config.2.php"
    ```

**In Mezzio,** there's nothing more to do, as you added the provider in [step 4](build.md#step-4-connect-the-route).

**In Laminas MVC,** copy the `service_manager` and `form_elements` entries into your `module.config.php`, and add any missing `use` lines at the top.

Try it: enter your name and `sam@example.com`, and send. "An account already uses this email address. Sign in instead" appears at the top of the page and above the field. `Sam@Example.com` is turned away too. Now use `alex@example.com`, and your account is created.

[container]: ../../glossary.md#container "The object that holds everything your application knows how to build, and supplies it when asked. These tutorials use a service manager."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

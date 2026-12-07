# Change a password

The forgot and reset pages help people who can't sign in. In this stage, you'll build the page for people who can: they give their current password, then choose a new one. By the end, a wrong current password is reported on its field, and the right one is accepted.

## Step 7: Ask for the current and new passwords

Being signed in isn't proof enough to change a password. Someone at an unattended computer, or someone who has stolen the session, could otherwise lock the owner out of their own account. So we ask for the current password first.

`ChangePasswordForm` extends `AbstractNewPasswordForm`, like the reset form. It adds a field for the current password, then calls `addNewPasswordFields()` for the new one and its confirmation, and adds a button.

As on the registration form in [step 8](../03-register/passwords.md#step-8-add-the-password-to-the-form), the rules come from two places. `setInputFilter()` supplies the password rules, and the form's own `getInputFilterSpecification()` adds the rule for the current password.

That rule only asks for something to be typed, with "Enter your current password" if nothing is. The current password has no length rule, because it may come from before your current rules. Someone who chose 10 characters before you raised the minimum must still be able to type it. It has no filter, either, because it must reach the check exactly as typed.

`autocomplete="current-password"` lets a password manager fill in the saved password. The new-password fields keep `new-password`, so it can suggest a new one and save it. Like the other two forms, this one needs no [factory][factory] of its own.

```php title="shared/src/Password/ChangePasswordForm.php"
--8<-- "examples/forms/steps/05-passwords/shared/ChangePasswordForm.1.php"
```

Save it in your `Forms/Password/` folder.

The template shows the current password first, then the new one. It also has a place for the confirmation, which step 8 provides. Save it as `templates/forms/change-password.phtml` in Mezzio, or `module/Application/view/forms/change-password.phtml` in Laminas MVC.

```php+html title="shared/templates/change-password.phtml"
--8<-- "examples/forms/shared/templates/change-password.phtml"
```

There's nothing to try yet. Step 8 connects the page, and checks the current password.

## Step 8: Check the current password

The form can tell whether something was typed, but not whether it's right. Your application knows that, so we ask the [credential checker](../02-login/build.md#step-4-decide-who-gets-in) from the sign-in form. It needs the account's email address, which comes from the profile provider you wrote for the [edit profile form](../04-profile/build.md#step-3-describe-the-profile). `current()` returns the signed-in person's profile.

A wrong current password should be shown like any other error. The input filter can't know about it, so, as with the sign-in form's `rejectCredentials()` in [step 8](../02-login/sign-ins.md#step-8-check-the-credentials), we give the form a method of our own. `rejectCurrentPassword()` attaches "Your current password is incorrect" to the current password field, so it appears in the error summary and above that field. The constant `CURRENT_REJECTED` holds the message, so your own code and tests can refer to it.

```php title="shared/src/Password/ChangePasswordForm.php" hl_lines="16-17 22 61-64"
--8<-- "examples/forms/steps/05-passwords/shared/ChangePasswordForm.2.php"
```

The [handler][handler] or [controller][controller] checks the form, then asks the credential checker about the signed-in person's email address and the current password. If they match, comments mark where to save the new password and protect the account:

- Hash and save the new password
- Give the session a new ID
- End the account's other sessions

Then it stores a [flash message][flash-message] and redirects back to `/change-password` with a `303`. If they don't match, it calls `rejectCurrentPassword()` and shows the form again.

Two more comments mark work for your application. The first, at the top, is to require a signed-in person. The [Authentication](../../authentication/index.md) chapters cover that. The second is to limit repeated attempts, so that someone holding the session can't guess the current password.

The factory passes in the credential checker and the profile provider.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ChangePasswordHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ChangePasswordHandler.php"
    ```

    ```php title="mezzio/src/App/Handler/ChangePasswordHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ChangePasswordHandlerFactory.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ChangePasswordController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ChangePasswordController.php"
    ```

    ```php title="mvc/module/Application/src/Controller/ChangePasswordControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ChangePasswordControllerFactory.php"
    ```

The configuration adds the [route][route], and points `CredentialCheckerInterface` and `ProfileProviderInterface` at the stand-ins. If you registered them for the sign-in and profile forms, they're already there, and repeating them does no harm.

=== "Mezzio"

    ```php title="mezzio/src/App/PasswordConfigProvider.php" hl_lines="7-8 11-14 29-31 34-35 39"
    --8<-- "examples/forms/steps/05-passwords/mezzio/PasswordConfigProvider.3.php"
    ```

    ```php title="mezzio/config/routes/password.php" hl_lines="5 13"
    --8<-- "examples/forms/steps/05-passwords/mezzio/password.3.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/config/password.config.php" hl_lines="7-8 11-12 33-39 46 51-53 56-58 69-70"
    --8<-- "examples/forms/steps/05-passwords/mvc/password.config.3.php"
    ```

**In Mezzio,** there's nothing more to do, as you added the provider and the route file in [step 3](forgot.md#step-3-connect-the-route).

**In Laminas MVC,** copy the `change-password` route, the controller factory, the new `service_manager` entries and the `template_map` entry into your `module.config.php`. Add any missing `use` lines at the top, and change the template path as before.

Try it: open `/change-password` and type `not my password` as the current password. Then type `a quite long new password` in both new-password fields, and save. "Your current password is incorrect" appears at the top of the page and above the field. All three fields come back empty, because a password field never writes its value into the page. Now type `correct horse battery staple` as the current password, and the new password twice. You'll see "Your password has been changed." Nothing has really changed, as saving depends on your application.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

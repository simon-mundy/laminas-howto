# Polish

Your three pages work. Before calling them done, we'll look at what's left before real people use them.

## Before you use this for real

Your pages handle the forms, but real password pages have more to do. Comments in the [handlers][handler] and [controllers][controller] mark where most of it goes. These points follow the [OWASP Forgot Password Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html).

- **Create each token at random,** with `bin2hex(random_bytes(32))`, and store only its hash, tied to one account and an expiry time. An hour is our own judgement: long enough to find the email, short enough that an old email is no use.
- **Make each link work once,** and cancel any others for the account when its password changes.
- **Build the link from your configured site address,** never from the request's `Host` header, which a visitor can set to their own site. Use HTTPS.
- **Limit reset requests** per account and per IP address. Don't lock the account, as anyone could then lock someone else out by asking for links.
- **Keep tokens out of your server logs,** and load no scripts from other sites on the reset page.
- **Don't sign people in after a reset.** Send them to sign in, email them to say the password changed, and end their other sessions.
- **Require a signed-in person on the change page,** and limit attempts at the current password.
- **Store and check passwords** as the [registration form](../03-register/polish.md#before-you-use-this-for-real) describes: only a hash, and never a common or breached password.

## Make it look right

Your pages work, but you'll probably want them to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"This link no longer works" after submitting a valid link:** the form has an `action` that leaves out the token. Remove it, so the form goes back to its own address, as in [step 4](reset.md#step-4-write-the-reset-form).
- **A link that expired while the page was open still changes the password:** the token is checked only when the page is first shown. Check it on every request, as in [step 5](reset.md#step-5-check-the-link).
- **"Unable to resolve service "App\Forms\Password\ResetTokenLookupInterface" to a factory":** the configuration has no alias for the lookup. Add the `aliases` entry from step 5.
- **Any new password is accepted, even one letter, and the two needn't match:** the input filter was created with `new`, so its rules were never added. Fetch it from the input filter plugin manager, as `AbstractNewPasswordForm` does.
- **Someone with an older, shorter password can't change it:** the current password has a length rule. Remove it, as in [step 7](change.md#step-7-ask-for-the-current-and-new-passwords).
- **The forgot page says "No account uses that address":** this tells strangers who has an account. Give every address the same answer, as in [step 2](forgot.md#step-2-give-everyone-the-same-answer).

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

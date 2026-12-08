# Polish

Signing in and out now work. This page covers what to do before real people use them, and the mistakes that are easy to make along the way.

## Before you use this for real

- **Serve the site over HTTPS, and set `cookie_secure` to `true`,** as your [component setup](../../forms/00-setup.md) mentioned. Otherwise the session cookie travels unprotected, and anyone on the same network can copy it and be signed in as your visitor
- **Limit repeated attempts,** per account and per IP address. [Limit sign-in attempts](../03-limit-attempts/index.md) does this
- **Honour "Keep me signed in", or remove it.** The box does nothing yet. Either issue a long-lived token, as the sign-in form's [next steps](../../forms/02-login/next-steps.md) describe, or take the box out of `LoginForm`, its rules and the template
- **Decide how long an idle session lasts.** PHP may delete a session nobody has used for 24 minutes (its `session.gc_maxlifetime` setting), but only when its clean-up happens to run, so a session can last much longer. The session cookie lasts until the browser closes, and many browsers restore it when they reopen. For a firm limit, store the time of each request in the session, and sign out anyone who has been idle for too long
- **Protect your pages.** Signing in doesn't keep anyone out of anything yet. [Protect pages](../02-protect-pages/index.md) does that

## Make it look right

There's nothing new to style. The sign-out button uses the same styles as the buttons on your other forms, from your component setup.

## Common mistakes

- **Two home routes.** Mezzio stops with "Duplicate route detected; path "/" answering to methods [GET], with name "home"". In Laminas MVC, two `home` entries quietly combine or replace each other, so you may still see the skeleton's page. Keep only the one from [step 1](sign-in.md#step-1-show-who-is-signed-in)
- **Leaving out `redirect` (Mezzio).** The home page fails with "The redirect configuration is missing for authentication". Add it to the `authentication` settings from your [setup](../00-setup.md#connect-the-library-to-your-users)
- **Forgetting the `UserRepositoryInterface` alias (Mezzio).** The message is "UserRepositoryInterface service is missing for authentication"
- **Forgetting the identity module (Laminas MVC).** The home page fails with "A plugin by the name "identity" was not found in the plugin manager Laminas\Mvc\Controller\PluginManager". Add `Laminas\Mvc\Plugin\Identity` to your modules
- **Not telling Composer about the `Auth` folder (Laminas MVC).** Signing in works, but the home page then fails with "A plugin by the name "App\Auth\SignOutForm" was not found in the plugin manager Laminas\Form\FormElementManager". Add the `App\Auth` line to `composer.json`, and run `composer dump-autoload`
- **A wrong template path.** The message ends "Unable to render template "auth::home"; resolver could not resolve to a file". Check the `auth` path, or the `template_map` entry, against where you saved the file
- **Keeping the same session ID after sign-in.** Nothing looks wrong, which is what makes it dangerous. In your browser's developer tools, check that the session cookie's value changes when you sign in
- **Passing the sign-in request to `authenticate()` as it is (Mezzio).** Nothing looks wrong, but the password is tried before the form has checked the token and the fields. Ask who is signed in with `withMethod('GET')`, and sign in with `withParsedBody()` and the form's values
- **Signing out with a plain link.** It works, but any website can then sign your visitors out. Use the form
- **Storing the whole user record, or the password hash, in the session.** Store the identity only, and look up the rest when you need it

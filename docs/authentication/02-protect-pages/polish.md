# Polish

Your account page is protected, and visitors come back to it after signing in. This page covers what to check before real people use it, and the mistakes that are easy to make along the way.

## Before you use this for real

- **Check every page that needs protecting.** A route you forget to mark is open to everyone, and nothing warns you. [Next steps](next-steps.md) suggests a way to protect every page unless you say otherwise
- **Decide who may see what.** The guard checks only that someone is signed in. When a page shows something that belongs to one person, such as an order, check that it belongs to the person signed in before showing it. Do this in the handler or controller, where you load it
- **Know that the remembered page lasts until the next sign-in or sign-out.** Someone who is sent to the sign-in page, wanders off, and signs in later still lands on that page. If that would surprise your visitors, store the time with the address and ignore it after a few minutes

## Make it look right

There's nothing new to style. The account page uses the headings and paragraphs your stylesheet already covers.

## Common mistakes

- **Putting the guard in the pipeline (Mezzio).** It then guards every page, including the sign-in page, so the browser keeps being redirected until it gives up, reporting that the page "redirected you too many times" or "isn't redirecting properly". List it on the routes it protects instead
- **Listing the handler before the guard (Mezzio).** The handler runs first, and fails with "Call to a member function getIdentity() on null" for anyone who isn't signed in. Put the guard first in the list
- **Leaving out the guard's `service_manager` entry (Laminas MVC).** Every page fails with "Unable to resolve service "Application\Authentication\RequireSignInListener" to a factory; are you certain you provided it during configuration?"
- **Putting `requires_sign_in` in the route's `options` rather than its `defaults` (Laminas MVC).** No error appears, but the page is open to everyone. Check each protected page while signed out
- **Using `AuthenticationMiddleware` from `mezzio-authentication`.** Nothing looks wrong, but a form posted to a protected page with an email address and password signs the visitor in, without a CSRF check. Use your own guard, as in [step 1](guard.md#step-1-turn-visitors-away)
- **Taking the return address from the request without checking it.** Anyone can then make a link to your sign-in page that sends people on to another site
- **Accepting `//example.com` because it starts with a slash.** Browsers read it as another site
- **Hiding a link to a page instead of protecting the page.** Anyone who knows or guesses the address can still open it

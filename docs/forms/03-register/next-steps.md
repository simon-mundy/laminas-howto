# Next steps

A registration form is where new members arrive, and where unwanted sign-ups try to get in. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Check passwords against a blocklist | [Input filter][input-filter] | Add a [validator][validator] to `password`, using a local list or a breach-checking service |
| Hide which addresses are taken | Form, and [handler][handler] or [controller][controller] | Remove the availability check, and always answer "Check your email". Then send either a confirmation or a "you already have an account" message |
| Show the password | Template and a little JavaScript | A "Show password" button can replace the second field |
| Stop automated sign-ups | Form or [middleware][middleware] | Add a hidden "honeypot" field, a challenge service, or limits per IP address |
| Block disposable addresses | Input filter | Add a validator that checks the domain against a list |
| Offer passkeys | A separate WebAuthn flow | Let people register without a password |
| Sign in straight away | Where the "Create the account here" comment is | Regenerate the session ID first, as [Sign in and out](../../authentication/01-sign-in/index.md) does |
| Ask for more later | An [edit profile form](../04-profile/index.md) | Keep registration short, and collect the rest after sign-up |

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

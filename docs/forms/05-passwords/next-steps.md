# Next steps

Password pages are where accounts are most often attacked, and there's always more you can do to protect them. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Help password managers name the account | Reset and change templates | Add a read-only field with `autocomplete="username"` showing the address |
| Refuse the old password as the new one | [Handler][handler] or [controller][controller] | Check the new password against the stored hash |
| Remove the token from the address | Reset handler or controller | On the first visit, move the token into the session and redirect to the plain address |
| Ask for a second factor | Between the link and the form | Require a code from an authenticator app before accepting a new password |
| Offer a way out | The email | Include a "This wasn't me" link that cancels the token |
| Ask again before sensitive actions | [Middleware][middleware] or a controller plugin | Require the current password if it was last entered long ago |

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."

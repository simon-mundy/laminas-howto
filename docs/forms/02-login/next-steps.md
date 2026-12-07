# Next steps

A sign-in page is a favourite target, because it guards everything behind it. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Go beyond a basic attempt limit | Credential checker or [middleware][middleware] | Add growing delays or a short lock. Take care that an attacker cannot lock other people out |
| Restrict by IP address | Middleware or dispatch listener | Useful for administration areas. Behind a proxy, trust `X-Forwarded-For` only when your own proxy set it |
| Add a second factor | After the credentials are accepted, before signing in | Ask for a one-time code on a second page |
| Offer passkeys | A separate WebAuthn flow | Add `webauthn` to the `autocomplete` value of the email field |
| Upgrade old hashes | Credential checker | After a successful check, use `password_needs_rehash()` and save a new hash |
| Remember people safely | Where the "Honour $data['remember']" comment is | Issue a random, long-lived token, store only its hash, and revoke it when the password changes |
| Keep an audit trail | Handler or controller | Record time, address and outcome, never the password |
| Warn about unfamiliar sign-ins | After signing in | Email the account holder when a new device is used |
| Return to the requested page | Handler or controller | The examples redirect to a fixed route. If you take a "return to" value from the request, accept only paths on your own site |
| Skip the form when signed in | Before the form is created | Redirect people who already have a session |
| Let people see what they type | Template and a little JavaScript | Add a "Show password" button that switches the input type |

[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."

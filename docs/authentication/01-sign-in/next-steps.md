# Next steps

The rest of your site will rely on knowing who is signed in, so it's worth taking further. Here are some ways to do that. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Sign out everywhere | Your user storage, and a check on each request | Keep a version number for each account, store it in the [session][session] at sign-in, and raise it to end every session at once |
| Sign out after a password change | Where the new password is saved | Raise the same version number, then sign the person in again on the device they're using |
| Sign out after a set time | A check on each request | Store when the person signed in, and ask for the password again after a limit you choose, such as a day, however active they've been |
| Show recent sign-ins | After a successful sign-in | Record the time and IP address, never the password, and show them on an account page |
| Ask again before sensitive changes | Before an email address or password changes | Store when the password was last entered, and ask for it again after a few minutes |
| Clear browser data at sign-out | The sign-out response | On an HTTPS site, send a `Clear-Site-Data` header naming what the browser should delete |

[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

# Polish

Your sign-in page now slows down password guessing. This page covers what to check before real people use it, and the mistakes that are easy to make along the way.

## Before you use this for real

- **Think about what the limit still allows.** 5 attempts every 15 minutes is still nearly 500 guesses a day against one account. That's harmless against a strong password, but not against a common one. [Next steps](next-steps.md) suggests making people wait longer each time, and refusing passwords known to have leaked
- **Know that the window is fixed.** Each count starts with its first attempt and ends 15 minutes later. Someone who saves up their guesses can make 4 just before a count ends and 5 just after, 9 in about a minute, though over time they still average no more than 5 every 15 minutes. If that matters, count each attempt's time instead, as [Next steps](next-steps.md) suggests
- **Decide whether lockouts are acceptable.** Anyone who knows an email address can lock that account for 15 minutes, just by guessing wrong. For most sites that's a fair trade. If it isn't for yours, consider telling the owner, or asking for a CAPTCHA instead of refusing
- **Replace the stand-in store.** Use your own database or cache, one that every server your site runs on can reach. Keep the counting in a single step
- **Use a keyed hash if others could read the store.** A plain hash hides email addresses only from a casual look: anyone with the store and a list of addresses can hash each one and compare. IP addresses are easier still, as there are few enough to try them all. If people other than you could read the store, use `hash_hmac()` with a secret from your configuration instead of `hash()`. Counts last only 15 minutes, which limits what the store holds at any time
- **Limit every place a password is accepted.** That includes changing a password, and any API that signs people in, not just the sign-in page

## Make it look right

There's nothing new to style. "Too many sign-in attempts" appears beside the email address and in the error summary, which your stylesheet already covers.

## Common mistakes

- **Counting attempts in the session.** Anyone can throw their cookie away and start afresh
- **Reading the count, then writing it back.** Many requests sent at once all read the same count, and all get through. Add and read in one step, as `record()` does
- **Asking the limiter before the form is valid.** Requests with a bad [CSRF][csrf] token are then counted, so another website can use up someone's attempts by making their browser send the form
- **Checking the password before asking the limiter.** Once the limit is reached, the right password still works, which tells a guesser they've found it
- **Sending a fixed wait.** A count may be about to expire, so always saying 15 minutes tells people to wait longer than they need. Send the time `wait()` answers
- **Treating `Sam@example.com` and `sam@example.com` as two accounts.** Every change of capitals gives a guesser 5 more tries. Lowercase the address before counting it
- **Showing a different answer for an unknown account.** It tells anyone which email addresses have accounts. Refuse every address the same way
- **Clearing the address count after a success.** Someone with their own account can then sign in between guesses, and never reach the limit
- **Leaving out the `data/` folder, or not letting the web server write to it.** Every sign-in fails with "SQLSTATE[HY000] [14] unable to open database file"
- **Forgetting to change `ADDRESS_LIMIT` back** after trying [step 4](finish.md#step-4-limit-one-ip-address-too)

[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."

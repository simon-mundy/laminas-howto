# Next steps

The limit stops fast guessing, but it can be made harder to wait out, and more helpful to the people it protects. Here are some ways to take it further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Count a rolling window | The store | Keep the time of each attempt, and count those in the last 15 minutes, so saved-up guesses can't be made either side of a count's end |
| Wait longer each time | The store | Lengthen a count's lifetime each time it's refused, so someone who keeps guessing waits longer and longer |
| Refuse leaked passwords | Registration and changing a password | Check new passwords against a list of ones known to have leaked, so the guesses most likely to work fail |
| Tell the account owner | Where an account is first refused | Send one email saying someone tried to sign in, with a link to reset the password |
| Challenge instead of refusing | The sign-in page | Once the limit is reached, ask for a CAPTCHA instead of refusing outright. Choose one that people can complete without sight |
| Spot attacks | Where attempts are refused | Log the time and the kind of count refused, never the password, so you can see when your site is under attack |

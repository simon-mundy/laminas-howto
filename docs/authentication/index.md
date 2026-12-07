# Authentication

Each chapter adds one idea, and shows it for both Mezzio and laminas-mvc.

These chapters build on [Forms](../forms/index.md). The sign-in form, its templates, the CSRF protection and the stylesheet are the ones from there.

| Chapter | What it adds |
|---|---|
| [0. Wire up authentication](00-setup.md) | The packages, and how they find your users |
| [1. Sign in and out](01-sign-in/index.md) | A signed-in session, and a safe way to end it |
| [2. Protect pages](02-protect-pages/index.md) | Pages only signed-in people can open |
| [3. Limit sign-in attempts](03-limit-attempts.md) | A brake on password guessing |

You should already know the basics of whichever framework you use.

## The two libraries

The frameworks use different libraries, so the code differs more here than in Forms. Both apps pass the same tests.

| | Mezzio | laminas-mvc |
|---|---|---|
| Libraries | `mezzio-authentication`, `mezzio-authentication-session` | `laminas-authentication`, `laminas-mvc-plugin-identity` |
| Your code answers | `UserRepositoryInterface` | `AdapterInterface` |
| Who is signed in | `AuthenticationInterface::authenticate()` | `AuthenticationService`, or the `identity()` plugin |
| New session ID at sign-in | Done by the library | Done by your controller |

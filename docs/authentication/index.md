# Authentication

These chapters sign people in and out of your application, protect the pages that need it, and slow down anyone guessing passwords. Each chapter adds one idea, and shows it for both Mezzio and Laminas MVC.

They build on [Forms](../forms/index.md). The sign-in form, its templates, the CSRF protection and the stylesheet come from there, so build its [sign-in chapter](../forms/02-login/index.md) first.

| Chapter | What it adds |
|---|---|
| [0. Wire up authentication](00-setup.md) | The packages, and how they find your users |
| [1. Sign in and out](01-sign-in/index.md) | A signed-in session, and a safe way to end it |
| [2. Protect pages](02-protect-pages/index.md) | Pages only signed-in people can open |
| [3. Limit sign-in attempts](03-limit-attempts/index.md) | A brake on password guessing |

You should already know the basics of whichever framework you use.

## The two libraries

The frameworks use different libraries, so the code differs more here than in Forms. Both apps really sign people in, against one stand-in account, and pass the same tests.

| | Mezzio | Laminas MVC |
|---|---|---|
| Libraries | `mezzio-authentication`, `mezzio-authentication-session` | `laminas-authentication`, `laminas-mvc-plugin-identity` |
| Your code provides | `UserRepositoryInterface` | `AdapterInterface` |
| Who is signed in | `AuthenticationInterface::authenticate()` | `AuthenticationService`, or the `identity()` plugin |
| New session ID at sign-in | Done by the library | Done by your controller |
| New session ID at sign-out | Done by your handler | Done by your controller |

## Run the examples' tests

Every page in these tutorials is tested in the repository. If you've cloned it and want to try changes to the examples, run these from the top of the repository:

```bash
cd examples/authentication/shared && composer install && composer check
cd ../mezzio && composer install && composer check
cd ../mvc && composer install && composer check
```

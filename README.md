# Practical Code

Tested, accessible examples for Laminas and Mezzio. The topics are forms and authentication.

An independent project, not affiliated with the Laminas Project.

| Path | Contents |
|---|---|
| `docs/` | The written tutorial, in Markdown |
| `examples/forms/shared/` | Forms and form templates used by both apps |
| `examples/forms/mezzio/` | Mezzio application |
| `examples/forms/mvc/` | laminas-mvc application |
| `examples/forms/assets/` | SCSS source for the stylesheet both apps use |
| `examples/authentication/shared/` | Authentication code and templates used by both apps |
| `examples/authentication/mezzio/` | Mezzio application |
| `examples/authentication/mvc/` | laminas-mvc application |
| `e2e/` | Browser and accessibility tests |

## Requirements

PHP 8.4 with `intl` and `fileinfo`, Composer, [Mago](https://mago.carthage.software/) 1.62.0 (the version CI uses), Node and [uv](https://docs.astral.sh/uv/).

## Check everything

```bash
bin/check
```

If `php` on your `PATH` is not 8.4, set `PHP_BINARY`, for example `PHP_BINARY=/opt/homebrew/opt/php@8.4/bin/php bin/check`. The `composer` commands below also need PHP 8.4 first on your `PATH`.

Before the first run, install the browsers with `cd e2e && npm ci && npx playwright install`.

## Preview the site

```bash
bin/docs serve   # http://localhost:8000
```

## Run an example

```bash
cd examples/forms/mezzio && composer install && composer serve   # http://127.0.0.1:8081/contact and /login, /register, /profile, /forgot-password, /change-password, /order, /avatar, /search
cd examples/forms/mvc && composer install && composer serve      # http://127.0.0.1:8082/contact and /login, /register, /profile, /forgot-password, /change-password, /order, /avatar, /search
cd examples/authentication/mezzio && composer install && composer serve   # http://127.0.0.1:8083/
cd examples/authentication/mvc && composer install && composer serve      # http://127.0.0.1:8084/
```

## Licence

BSD-3-Clause.

# Set up sessions

CSRF tokens and flash messages are stored in the session.

Both examples make the session cookie `HttpOnly` and `SameSite=Lax`. On a site served over HTTPS, also set `cookie_secure` to `true`; the examples leave it off so that they work over plain HTTP on your machine.

- **Mezzio:** install `mezzio-session-ext` and pipe `SessionMiddleware` before the flash and CSRF middleware.
- **laminas-mvc:** install `laminas-session` and configure `session_config` and `session_storage`.

=== "Mezzio"

    ```php title="mezzio/config/pipeline.php"
    --8<-- "examples/forms/mezzio/config/pipeline.php"
    ```

    ```php title="mezzio/src/App/ConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/ConfigProvider.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/module.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/module.config.php"
    ```

# Register routes

=== "Mezzio"

    ```php title="mezzio/config/routes/hello.php"
    --8<-- "examples/forms/mezzio/config/routes/hello.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/hello.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/hello.config.php"
    ```

A form route must accept both `GET` and `POST`. In Mezzio, use `$app->route()` and list both. An MVC `Literal` route accepts every method.

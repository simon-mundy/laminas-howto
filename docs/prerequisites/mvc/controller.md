# Set up an MVC controller

A controller groups actions. Register it under `controllers` in your module configuration. A controller without dependencies can use `InvokableFactory`.

=== "Controller"

    ```php title="mvc/module/Application/src/Controller/HelloController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/HelloController.php"
    ```

=== "Module configuration"

    ```php title="mvc/module/Application/config/hello.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/hello.config.php"
    ```

More in the [laminas-mvc documentation](https://docs.laminas.dev/laminas-mvc/).

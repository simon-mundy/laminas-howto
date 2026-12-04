# Set up a Mezzio handler

A handler turns a request into a response. A factory builds it, and the configuration provider tells the container about the factory.

=== "Handler"

    ```php title="mezzio/src/App/Handler/HelloHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/HelloHandler.php"
    ```

=== "Factory"

    ```php title="mezzio/src/App/Handler/HelloHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/HelloHandlerFactory.php"
    ```

=== "ConfigProvider"

    ```php title="mezzio/src/App/HelloConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/HelloConfigProvider.php"
    ```

Then [register a route](../routes.md). More in the [Mezzio documentation](https://docs.mezzio.dev/mezzio/).

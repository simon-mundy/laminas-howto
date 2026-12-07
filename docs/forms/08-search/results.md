# Show the results

Your form takes a search and checks it. In this stage, you'll describe the products, search them, and show what was found. By the end, every search in the address shows its results, and says how many there are.

## Step 8: Describe the products

As with the order, we start with what's being searched. A `Product` has a name, a category, a price and whether it's in stock. The price is held in whole cents, and `price()` writes it with two decimal places.

```php title="shared/src/Search/Product.php"
--8<-- "examples/forms/shared/src/Search/Product.php"
```

Your products are kept somewhere of your own, so the [handler][handler] or [controller][controller] searches through an interface with one method: `search()` takes the form's checked data, and returns the products that match.

```php title="shared/src/Search/ProductCatalogueInterface.php"
--8<-- "examples/forms/shared/src/Search/ProductCatalogueInterface.php"
```

This stand-in holds six products. It finds those whose name contains the search term, ignoring case, in any chosen category, and in stock if asked. Then it sorts them by price or by name. It chooses what to sort by itself, rather than using anything from the request as a column name. Replace it with a class that queries your own storage.

```php title="shared/src/Search/DemoProductCatalogue.php"
--8<-- "examples/forms/shared/src/Search/DemoProductCatalogue.php"
```

Save all three in your `Forms/Search/` folder.

## Step 9: Search and show the results

The handler or controller never asks whether the form was sent. Every field is optional and has a default, so a first visit is simply a search for everything. When the form is valid, it passes the data to `search()`, along with the term to show. When it isn't, there are no results, and the page shows what's wrong instead.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandler.php" hl_lines="7 22 29 32-40 43-45"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/SearchController.php" hl_lines="7 19 30 33-34 36-43"
    --8<-- "examples/forms/steps/08-search/mvc/SearchController.2.php"
    ```

The template sums up the search in a sentence, such as "2 products found for “lamp”". It's the page title, so it's the first thing a screen reader announces when the results load. A heading above the results repeats it. Finding nothing isn't an error, so "No products found" comes with a suggestion rather than an error message.

Each product shows its name, category, price and stock. `CATEGORIES` turns the category's key into its label. The term came from the address, so it's escaped along with everything else. `headTitle()` escapes the title itself.

```php+html title="shared/templates/search.phtml" hl_lines="5 9-11 15-31 50-67"
--8<-- "examples/forms/steps/08-search/shared/search.3.phtml"
```

## Step 10: Provide the catalogue

The factories now pass the catalogue in, and the configuration points `ProductCatalogueInterface` at the stand-in.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandlerFactory.php" hl_lines="7 19"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandlerFactory.2.php"
    ```

    ```php title="mezzio/src/App/SearchConfigProvider.php" hl_lines="7-8 11 20-22 24-25"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchConfigProvider.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/SearchControllerFactory.php" hl_lines="7 17"
    --8<-- "examples/forms/steps/08-search/mvc/SearchControllerFactory.2.php"
    ```

    ```php title="mvc/module/Application/config/search.config.php" hl_lines="7-8 10 13 24 29-37"
    --8<-- "examples/forms/steps/08-search/mvc/search.config.3.php"
    ```

**In Laminas MVC,** copy the `service_manager` entries into your `module.config.php` too.

Try it: search for `lamp`. The title and heading say "2 products found for “lamp”", and list the desk lamp and the floor lamp. Tick "Only show products in stock" and search again, and only the desk lamp is left. Then search for `sofa`. "No products found for “sofa”" appears, with a suggestion to try a shorter name or remove some filters.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

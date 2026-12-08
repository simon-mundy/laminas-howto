# Show the form

In this stage, you'll build a search form with one field, make it safe for any address, and show it on its own page. By the end, you'll be able to search by name in your browser and see your search in the address, though no results appear yet.

## Step 1: Start with one field

A search changes nothing, so the form is sent with `GET`. Its fields go into the address, such as `/search?q=lamp`, so people can bookmark a search, share it, and return to it with the back button. For the same reason, it needs no [CSRF][csrf] token, and extends Laminas's own `Form` rather than your protected base form.

The field is a `Search` element, which writes `<input type="search">`. It's named `q`, a short name that keeps addresses tidy. A few details help people use it:

- **`enterkeyhint="search"`** labels the Enter key "Search" on devices with an on-screen keyboard.
- **`maxlength`** matches the `StringLength` check of 100 characters.

The field is optional. An empty search is still a search, for everything.

The form needs no [factory][factory]. The form element manager creates it, and calls its `init()` method.

```php title="shared/src/Search/ProductSearchForm.php"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.1.php"
```

Save it in a new `Forms/Search/` folder.

## Step 2: Tidy the query string

Your page only ever sends `q` as text, but an address can hold anything:

- **A list where text is expected,** such as `?q[]=x`. The field can't show it, so the page prints a PHP warning, "Array to string conversion", and puts "Array" in the field. Your base form tidies these, as your [component setup](../00-setup.md) explains, but this form doesn't extend it.
- **Text that isn't valid UTF-8,** such as `?q=%FF`. `StringTrim` turns it into `null`.
- **No `q` at all,** as on a first visit.

So the form tidies its own data, in its own `setData()`. It keeps only values that are text and valid UTF-8, which `preg_match('//u', ...)` checks. Then it puts them over `DEFAULTS`, so anything left out gets its default. `setData()` accepts any iterable, so we turn it into an array first.

Now `q` always reaches your code as text, even if the address leaves it out.

```php title="shared/src/Search/ProductSearchForm.php" hl_lines="13-18 24-25 31 66-82"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.2.php"
```

## Step 3: Write a template

The template follows the ones you've written before, with the error summary and a heading. The form sits inside a `search` element, which screen reader users can jump to, as they would to the page's navigation.

The submit button is written by hand rather than added to the form. A form element needs a name, and a named button would add itself to every address, as `&search=Search`. Below the form, "Clear the search" links to the page without a query.

Save it as `templates/forms/search.phtml` in Mezzio, or `module/Application/view/forms/search.phtml` in Laminas MVC.

```php+html title="shared/templates/search.phtml"
--8<-- "examples/forms/steps/08-search/shared/search.1.phtml"
```

## Step 4: Show the page

The [handler][handler] or [controller][controller] gives the form the query string, and checks it, so the page can show anything wrong. Searching comes in step 9, once there's something to search.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandler.php"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/SearchController.php"
    --8<-- "examples/forms/steps/08-search/mvc/SearchController.1.php"
    ```

## Step 5: Connect the route

As before, a factory builds the handler or controller, and a [route][route] leads `/search` to it. The Mezzio route accepts only `GET`. Step 11 does the same for Laminas MVC.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandlerFactory.php"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandlerFactory.1.php"
    ```

    ```php title="mezzio/src/App/SearchConfigProvider.php"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchConfigProvider.1.php"
    ```

    ```php title="mezzio/config/routes/search.php"
    --8<-- "examples/forms/mezzio/config/routes/search.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/SearchControllerFactory.php"
    --8<-- "examples/forms/steps/08-search/mvc/SearchControllerFactory.1.php"
    ```

    ```php title="mvc/module/Application/config/search.config.php"
    --8<-- "examples/forms/steps/08-search/mvc/search.config.1.php"
    ```

**In Mezzio,** add `App\SearchConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/search.php')($app);`.

**In Laminas MVC,** copy the `search` route, the controller factory and the `template_map` entry into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template path to `__DIR__ . '/../view/forms/search.phtml'`.

Try it: open `/search`, type `lamp` and press Enter. The address becomes `/search?q=lamp`, and the field keeps `lamp`. Then open `/search?q[]=x`, and the field is simply empty.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

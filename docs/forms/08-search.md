# 8. Search and filter

You will build a search form for a list of products: a name, some categories, a stock filter and a sort order. It is sent with `GET`, so every search has its own address.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/search) · [laminas-mvc](https://mvc.practical-code.dev/search)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 4](04-profile/index.md).

You will build the form one step at a time. Where a file changes between steps, it is shown whole, with new and changed lines highlighted.

## Show the form

### Step 1: Start with one field

The form is sent with `GET` and needs no factory. `FormElementManager` creates it and calls `init()`.

```php title="shared/src/Search/ProductSearchForm.php"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.1.php"
```

### Step 2: Write a template

```php+html title="shared/templates/search.phtml"
--8<-- "examples/forms/steps/08-search/shared/search.1.phtml"
```

### Step 3: Give it the query string

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandler.php"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/SearchController.php"
    --8<-- "examples/forms/steps/08-search/mvc/SearchController.1.php"
    ```

### Step 4: Connect the route

The handler or controller will search through a one-method interface, so write that first:

```php title="shared/src/Search/ProductCatalogueInterface.php"
--8<-- "examples/forms/shared/src/Search/ProductCatalogueInterface.php"
```

```php title="shared/src/Search/Product.php"
--8<-- "examples/forms/shared/src/Search/Product.php"
```

```php title="shared/src/Search/DemoProductCatalogue.php"
--8<-- "examples/forms/shared/src/Search/DemoProductCatalogue.php"
```

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/SearchHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/SearchConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/SearchConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/search.php"
    --8<-- "examples/forms/mezzio/config/routes/search.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/SearchControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/SearchControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/search.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/search.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

## Add the filters

### Step 5: Categories, stock and sort order

```php title="shared/src/Search/ProductSearchForm.php" hl_lines="8-9 11 27-36 41 43 56-58 74-94"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.2.php"
```

A group of checkboxes needs a `fieldset` and a `legend`:

```php+html title="shared/templates/checkboxes.phtml"
--8<-- "examples/forms/shared/templates/checkboxes.phtml"
```

The single checkbox uses the partial from [chapter 2](02-login/index.md):

```php+html title="shared/templates/checkbox.phtml"
--8<-- "examples/forms/shared/templates/checkbox.phtml"
```

```php+html title="shared/templates/search.phtml" hl_lines="20-22"
--8<-- "examples/forms/steps/08-search/shared/search.2.phtml"
```

## Search

### Step 6: Fill in what the address leaves out

A link may carry only `?q=lamp`, and a query string can hold anything. Until this step, an address such as `?q[]=x` breaks the page.

```php title="shared/src/Search/ProductSearchForm.php" hl_lines="16-23 29-30 47 108-129"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.3.php"
```

### Step 7: Show the results

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/SearchHandler.php" hl_lines="7 22 29 32-40 43-45"
    --8<-- "examples/forms/steps/08-search/mezzio/SearchHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/SearchController.php" hl_lines="7 19 30 33-34 36-43"
    --8<-- "examples/forms/steps/08-search/mvc/SearchController.2.php"
    ```

```php+html title="shared/templates/search.phtml" hl_lines="5 9-11 15-31 50-67"
--8<-- "examples/forms/steps/08-search/shared/search.3.phtml"
```

### Step 8: Allow only `GET`

The Mezzio route already allows only `GET`. `ImplicitHeadMiddleware` answers `HEAD` for it, and `MethodNotAllowedMiddleware` answers anything else with a 405. The Mezzio skeleton already pipes both:

```php title="mezzio/config/pipeline.php"
--8<-- "examples/forms/mezzio/config/pipeline.php"
```

In `laminas-mvc`, the controller does it:

```php title="mvc/module/Application/src/Controller/SearchController.php" hl_lines="11 23 28-34"
--8<-- "examples/forms/steps/08-search/mvc/SearchController.3.php"
```

## How it works

**A search is a `GET`.** The fields go into the address, so results can be bookmarked, shared and reached with the back button. Searching changes nothing, so the form needs no CSRF token and does not extend the base form from chapter 0.

**There is no "was it sent?" check.** The query string is always given to the form. With every field optional, an empty one is a valid search for everything.

**Say that fields are optional.** A select, a checkbox and a group of checkboxes are all required unless the input filter says otherwise.

**Defaults live in `setData()`.** A link may carry only `?q=lamp`. Filling in the rest means the data you get back always has every field.

**The query string can hold anything.** Without the base form, this one tidies its own input. A list sent where one value belongs is ignored. So is text that is not valid UTF-8, which `StringTrim` would otherwise turn into `null`. A single category sent without brackets becomes a list, so your code always gets one.

**Unknown choices are errors.** A category that does not exist gets a message in plain words, and no results, rather than a silently different search.

**Keep the address clean.** The button has no `name`, and `use_hidden_element` is off for the single checkbox, so only real filters appear.

**Tell people what happened.** The page title and a heading give the number of results and repeat the term. Finding nothing is not an error. The form sits in a `search` element, which screen reader users can jump to.

## Before you use this for real

- Pass the values to your database as bound parameters. Never build SQL from them.
- Escape `%` and `_` if you use the term in a `LIKE` pattern.
- Take column names for sorting from your own list, as the demo does, never from the request.
- Show only what the person is allowed to see.
- Remember that addresses are logged and shared. Do not search by anything private with `GET`.
- Limit the number of results, and how often one client can search.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Page through results | Handler and template | Add `laminas-paginator`. Keep the filters in each link, mark the current page with `aria-current`, and start at page one after a new search |
| Show categories from a database | Factory | Fill `value_options` the way chapter 4 injects a service |
| Remove one filter at a time | Template | Show each active filter as a link to the same search without it |
| Suggest names while typing | A small script | Follow the WAI-ARIA combobox pattern, and keep the button |
| Update results in place | A small script | Replace the results, update the address and announce the new count |
| Help search engines | Layout | Decide which result pages should be indexed, and add `noindex` to the rest |

## Common mistakes

- Using `POST`, so a search cannot be bookmarked and the back button warns about resending.
- Adding a CSRF token to a search, which then ends up in addresses and logs.
- Leaving a select or checkbox required, so a bare link shows errors.
- Assuming a group of checkboxes always arrives as a list.
- Putting the term into the page without escaping it.

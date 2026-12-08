# Polish

Before calling it done, we'll make sure the search only answers the requests it's meant for, then look at what's left to do before real people use it.

## Step 11: Allow only GET

A search is always a `GET`. Any other request to `/search` is a mistake, and it's clearer to say so than to quietly show every product.

The Mezzio route already accepts only `GET`. Two pieces of middleware in the skeleton's pipeline handle the rest. `ImplicitHeadMiddleware` answers `HEAD`, which asks for a page's headers without its content. `MethodNotAllowedMiddleware` answers anything else with 405 Method Not Allowed, and an `Allow` header naming the methods that work.

```php title="mezzio/config/pipeline.php"
--8<-- "examples/forms/mezzio/config/pipeline.php"
```

A Laminas MVC route accepts any method, so the controller checks for itself. Anything but `GET` or `HEAD` gets the same 405, with `Allow: GET, HEAD`.

```php title="mvc/module/Application/src/Controller/SearchController.php" hl_lines="11 23 28-34"
--8<-- "examples/forms/steps/08-search/mvc/SearchController.3.php"
```

## Before you use this for real

Your form searches a stand-in catalogue, but a real one has more to think about. The stand-in shows where most of it goes.

- **Pass the values to your database as bound parameters.** Never build SQL from them.
- **Escape `%` and `_`** if you use the term in a `LIKE` pattern, so they're searched for rather than treated as wildcards.
- **Take sort columns from your own list,** as the stand-in does, never from the request.
- **Show only what the person is allowed to see.**
- **Keep private details out of searches.** Addresses are logged, kept in browser history and shared, so don't search by anything private with `GET`.
- **Limit the number of results,** and how often one client can search.

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example, including the `checkboxes` class.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"Array" in the search field, after a PHP warning "Array to string conversion":** the query string reached the form without being tidied. Tidy it in `setData()`, as in [step 2](build.md#step-2-tidy-the-query-string).
- **"FormSelect does not allow specifying multiple selected values when the element does not have a multiple attribute set to a boolean true":** a list was sent for the sort order, as `?sort[]=price`. Tidy it in `setData()`, as in step 2.
- **"Choose categories from the list" on a link such as `/search?q=lamp`:** the categories are still required. Add `'required' => false`, as in [step 6](filters.md#step-6-add-categories-stock-and-sort-order).
- **"in_array(): Argument #2 ($haystack) must be of type array, string given":** a single category arrived without brackets, and wasn't wrapped in a list. Wrap it in `setData()`, as in step 6.
- **`in_stock=0` in every address:** the checkbox still has its hidden field. Set `use_hidden_element` to `false`, as in step 6.
- **"This form has expired" when opening a bookmarked search:** the form extends your CSRF-protected base form, and a token can only be checked once. Extend `Form`, as in [step 1](build.md#step-1-start-with-one-field).

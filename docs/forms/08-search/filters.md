# Add the filters

Your form searches by name. In this stage, you'll add three filters: categories, stock and sort order. By the end, every choice appears in the address, and a choice that doesn't exist is explained rather than ignored.

## Step 6: Add categories, stock and sort order

Three elements join the name field:

- **Categories** is a `MultiCheckbox`, a group of checkboxes where people can tick any number.
- **"Only show products in stock"** is a single `Checkbox`.
- **Sort by** is a `Select`.

The choices for categories and sort order are constants, `CATEGORIES` and `ORDERS`. They're public, because the template uses them later to show each product's category.

A checkbox normally comes with a hidden field, so the form sends `0` when it isn't ticked. Here, that would add `in_stock=0` to every address. `use_hidden_element` turns it off, so an unticked box adds nothing.

Unlike a text field, an element with choices is required unless the [input filter][input-filter] says otherwise. Each new field gets `'required' => false`. Otherwise, a link such as `/search?q=lamp` would show three errors.

Each element also checks that its value is one of its choices. An address can still ask for a category that doesn't exist, so each field gets an `error_message`, which replaces all of that field's messages with one in plain words. "Choose a sort order from the list" says what to do. A search for something else, with no explanation, wouldn't.

`setData()` grows too:

- **`DEFAULTS`** now gives the stock filter `0` and the sort order `name`, so your code always gets both.
- **Categories** are handled on their own, as they're the one field that takes a list. A single category can arrive without brackets, as `?categories=lighting`, so it's wrapped in a list. `array_values()` numbers the list from zero again, whatever keys it was sent with.

```php title="shared/src/Search/ProductSearchForm.php" hl_lines="8-9 11 19-20 36-47 52 54 67-69 85-105 114-115 124-125"
--8<-- "examples/forms/steps/08-search/shared/ProductSearchForm.3.php"
```

## Step 7: Show them

A group of checkboxes needs a `fieldset`, with the group's label as its `legend`, so a screen reader says "Categories" along with each choice. This partial writes one. If there's an error, `aria-describedby` ties it to the whole group.

Save it as `checkboxes.phtml`, next to your other partials.

```php+html title="shared/templates/checkboxes.phtml"
--8<-- "examples/forms/shared/templates/checkboxes.phtml"
```

The stock filter uses the single checkbox partial from your component setup, and the sort order uses the field partial.

```php+html title="shared/templates/search.phtml" hl_lines="20-22"
--8<-- "examples/forms/steps/08-search/shared/search.2.phtml"
```

**In Laminas MVC,** add the two checkbox partials to the `template_map`.

```php title="mvc/module/Application/config/search.config.php" hl_lines="28-30"
--8<-- "examples/forms/steps/08-search/mvc/search.config.2.php"
```

Try it: tick Lighting and "Only show products in stock", choose "Price, lowest first", and press Search. Each choice appears in the address, and the page shows them again when it reloads. Then open `/search?sort=colour`. "Choose a sort order from the list" appears at the top of the page, and links to the field.

[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."

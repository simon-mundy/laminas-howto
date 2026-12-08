# Edit the lines

In this stage, you'll describe an order and its lines, and build a form that repeats a group of fields for each line. By the end, you'll see the order in your browser, and be able to change its lines and save them.

## Step 1: Describe the order

As with the profile, we start with what's being edited. `Order` has a reference and a list of `Line` objects, and each `Line` has a description, a quantity and a unit price.

The price is a string, such as `"12.50"`, rather than a float. Floating point numbers can't hold most amounts exactly: `0.1 + 0.2` isn't quite `0.3`. So `totalInCents()` works in whole cents, and `total()` adds up the lines and writes the result with two decimal places. The server works out the total itself, so it never needs one from the browser.

```php title="shared/src/Order/Order.php"
--8<-- "examples/forms/shared/src/Order/Order.php"
```

```php title="shared/src/Order/Line.php"
--8<-- "examples/forms/shared/src/Order/Line.php"
```

The order to edit comes from your application. So, as with the profile, the [handler][handler] or [controller][controller] asks through an interface with one method: `current()` returns the order being edited.

```php title="shared/src/Order/OrderProviderInterface.php"
--8<-- "examples/forms/shared/src/Order/OrderProviderInterface.php"
```

This stand-in returns the same order every time: `PO-1001`, with 10 notebooks at 3.50 and a desk lamp at 26.00. It builds a fresh order for each request, so your changes are forgotten when the page reloads. Replace it with a class that loads the order from your storage.

```php title="shared/src/Order/DemoOrderProvider.php"
--8<-- "examples/forms/shared/src/Order/DemoOrderProvider.php"
```

Save all four in a new `Forms/Order/` folder.

## Step 2: Describe one line, then the order

Every line has the same three fields, so we describe them once, in a [fieldset][fieldset]: a group of fields with rules of its own, which can fill in and read an object of its own. `LineFieldset` describes one line.

The description is trimmed, required and at most 100 characters, as you've seen before. The quantity and price are `Text` elements rather than `Number`, for two reasons. A number input changes its value when someone scrolls over it. And if what was typed isn't a number, the browser sends an empty value, so the message that comes back doesn't match what the person can see. `inputmode="numeric"` and `inputmode="decimal"` still bring up a keyboard of digits on devices with an on-screen one.

A `Regex` check each describes what's allowed:

- **The quantity** is a whole number from 1 to 9999.
- **The price** is an amount up to 999999.99, with at most two decimal places.

These limits are our own judgement, and `maxlength` matches them. `matching()` is a small method of our own that gives both fields the same shape: trimmed, required, one pattern and one message in `error_message`.

Like the profile form, the fieldset has a [hydrator][hydrator], `ReflectionHydrator`. `setObject(new Line())` gives it an object to fill in for each new line.

Every line is a copy of this fieldset, and its fields have no `id` of their own. `number()` gives a line its label, such as "Line 2", and ids that no other line has, such as `line-2-quantity`, so each label and error message can point at its own field. The form calls it, as you'll see next.

```php title="shared/src/Order/LineFieldset.php"
--8<-- "examples/forms/steps/06-order-lines/shared/LineFieldset.1.php"
```

Then the form. A [collection][collection] element repeats a fieldset, once for each line. `target_element` names the fieldset to repeat. `count` says how many blank lines to show when there are none. The fields' names are nested, such as `lines[0][quantity]`, and the data and error messages come back nested the same way: `lines`, then the line, then the field.

By default, a collection accepts however many lines a request sends, including none. `count` isn't a minimum. Step 3 deals with both.

`lines()` is a method of our own that returns the line fieldsets, for the template. Laminas forms have a `prepare()` method that gets them ready to show, for example by giving each field its nested name. Ours also numbers the lines, so the numbers always match the order on screen. Your `prepareFormPresentation()` helper calls it.

The form needs no [factory][factory]. The form element manager creates it, and each copy of the fieldset, and calls their `init()` methods.

```php title="shared/src/Order/OrderForm.php"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.1.php"
```

## Step 3: Tidy what is sent

Your page only ever sends lines of three text fields, but someone sending their own request can send anything:

- **`lines=text` where a list is expected.** The collection can't use it, and PHP stops with "Collection::populateValues(): Argument #1 ($data) must be of type Traversable|array, string given".
- **A list where text is expected,** such as `lines[0][description][]=x`. Your base form tidies these for its own fields, but not for fields inside a fieldset, as your [component setup](../00-setup.md) explains.
- **No lines at all,** which would pass, as `count` isn't a minimum.
- **Thousands of lines,** each to be checked and copied into an object.

`SubmittedLines` makes the lines safe before the form sees them. `from()` does four things:

- Drops anything that isn't a line
- Turns anything that isn't text into an empty string
- Numbers the lines from zero again
- Makes sure there's at least one line, so an empty order is reported as having blank fields

It keeps the first 20 lines, and remembers how many were sent. Twenty is our own judgement. Raising it means more work for every request, and PHP reads at most 1,000 fields from a form by default, set by `max_input_vars`.

```php title="shared/src/Order/SubmittedLines.php"
--8<-- "examples/forms/steps/06-order-lines/shared/SubmittedLines.1.php"
```

The form calls it from its own `setData()`, so the form only ever sees tidied data. `setData()` accepts any iterable, so we turn it into an array first. The tidied lines go in after `...$data`, so they replace anything the request sent under the same name.

The number of lines sent goes into `line_count`, a hidden field that's never shown. Its rule, `Between` from 0 to `MAX_LINES`, reports too many lines like any other error: "An order can have up to 20 lines". The first 20 are shown again. The error summary shows a hidden field's message as plain text rather than a link, as there's no field to move to.

`setData()` also removes `save` from the data, because a button's sent value would become its label, letting a request rename "Save order".

```php title="shared/src/Order/OrderForm.php" hl_lines="10 15 19-22 31 37 54-58 84-89 128-147"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.2.php"
```

There's nothing to see yet, as your page never sends these. Step 6 connects it.

## Step 4: Write the template

The template follows the profile form's. Each line gets its own `fieldset` element, with its label as the `legend`, so a screen reader says which line a "Quantity" belongs to. The field partial works inside a fieldset just as it does outside one.

The error summary from your component setup follows each fieldset down to its fields, and puts the fieldset's label in front of the message. "Line 2: Enter a description" links to `line-2-description`.

Save it as `templates/forms/order.phtml` in Mezzio, or `module/Application/view/forms/order.phtml` in Laminas MVC.

```php+html title="shared/templates/order.phtml"
--8<-- "examples/forms/steps/06-order-lines/shared/order.1.phtml"
```

## Step 5: Handle the request

The handler or controller follows the profile form's. It binds the order from the provider, as in [step 6](../04-profile/bind.md#step-6-fill-the-form-from-the-profile) of the profile tutorial, so the fields start filled in, and the order receives the new values when they're valid. A comment marks where to save it. The [flash message][flash-message] includes the total that `total()` works out.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/OrderHandler.php"
    --8<-- "examples/forms/steps/06-order-lines/mezzio/OrderHandler.1.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/OrderController.php"
    --8<-- "examples/forms/steps/06-order-lines/mvc/OrderController.1.php"
    ```

## Step 6: Connect the route

As before, a factory builds the handler or controller, passing in the order provider, and a [route][route] leads `/order` to it. The configuration also points `OrderProviderInterface` at the stand-in.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/OrderHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/OrderHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/OrderConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/OrderConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/order.php"
    --8<-- "examples/forms/mezzio/config/routes/order.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/OrderControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/OrderControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/order.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/order.config.php"
    ```

**In Mezzio,** add `App\OrderConfigProvider::class,` to the list in `config/config.php`, after `App\ConfigProvider::class,`. Then add this line inside the function in `config/routes.php`: `(require __DIR__ . '/routes/order.php')($app);`.

**In Laminas MVC,** copy the `order` route, the controller factory, the `service_manager` entries and the `template_map` entry into the matching sections of your `module.config.php`. Add any missing `use` lines at the top, and change the template path to `__DIR__ . '/../view/forms/order.phtml'`.

Try it: open `/order`, and you'll see `PO-1001` with its two lines. Change line 1's quantity to `12` and save, and you'll see "Saved order PO-1001. Total: 68.00." Then change line 2's quantity to `0` and save. "Line 2: Enter a quantity as a whole number from 1 to 9999" appears at the top of the page and above the field.

[collection]: ../../glossary.md#collection "A form element that repeats a fieldset, once for each item in a list."
[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[fieldset]: ../../glossary.md#fieldset "A group of related fields within a form, with rules of its own. It can fill in and read an object of its own."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[hydrator]: ../../glossary.md#hydrator "An object that copies values between an array, such as a form’s data, and an object’s properties, in both directions."
[route]: ../../glossary.md#route "A rule that connects an address, such as /contact, to the code that responds to it."

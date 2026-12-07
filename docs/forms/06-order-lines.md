# 6. Order lines

You will edit an order that has any number of lines, using a fieldset repeated by a `Collection`. People can add and remove lines without JavaScript.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/order) · [laminas-mvc](https://mvc.practical-code.dev/order)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 4](04-profile/index.md).

You will build the form one step at a time. Where a file changes between steps, it is shown whole, with new and changed lines highlighted.

## Edit the lines of an order

### Step 1: Describe what is being edited

An order has a reference and a list of lines:

```php title="shared/src/Order/Order.php"
--8<-- "examples/forms/shared/src/Order/Order.php"
```

```php title="shared/src/Order/Line.php"
--8<-- "examples/forms/shared/src/Order/Line.php"
```

The handler or controller asks for the order through a one-method interface:

```php title="shared/src/Order/OrderProviderInterface.php"
--8<-- "examples/forms/shared/src/Order/OrderProviderInterface.php"
```

```php title="shared/src/Order/DemoOrderProvider.php"
--8<-- "examples/forms/shared/src/Order/DemoOrderProvider.php"
```

### Step 2: Describe one line, then the order

A fieldset holds the fields of one line:

```php title="shared/src/Order/LineFieldset.php"
--8<-- "examples/forms/steps/06-order-lines/shared/LineFieldset.1.php"
```

A `Collection` repeats it. The form needs no factory: `FormElementManager` creates it, and the fieldset, and calls `init()`.

```php title="shared/src/Order/OrderForm.php"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.1.php"
```

### Step 3: Write the template

```php+html title="shared/templates/order.phtml"
--8<-- "examples/forms/steps/06-order-lines/shared/order.1.phtml"
```

The error summary from chapter 0 follows each fieldset down to its fields, and puts the fieldset's label in front of the message:

```php+html title="shared/templates/error-summary.phtml"
--8<-- "examples/forms/shared/templates/error-summary.phtml"
```

### Step 4: Handle the request

Bind the order, as in [chapter 4](04-profile/bind.md#step-6-fill-the-form-from-the-profile).

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/OrderHandler.php"
    --8<-- "examples/forms/steps/06-order-lines/mezzio/OrderHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/OrderController.php"
    --8<-- "examples/forms/steps/06-order-lines/mvc/OrderController.1.php"
    ```

### Step 5: Connect the route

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

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/OrderControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/OrderControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/order.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/order.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

You can now edit and save the lines the order already has.

## Add lines

### Step 6: Tidy what is sent

Once the number of lines can change, a request decides what arrives. Make it safe before the form sees it:

```php title="shared/src/Order/SubmittedLines.php"
--8<-- "examples/forms/shared/src/Order/SubmittedLines.php"
```

### Step 7: Add an "Add another line" button

The form tidies the lines, adds a blank one when asked, and counts them so there can be a limit:

```php title="shared/src/Order/OrderForm.php" hl_lines="10 15 19-23 27-29 35-37 43 60-64 88 90-106 134-138 152-178"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.2.php"
```

```php+html title="shared/templates/order.phtml" hl_lines="38-40"
--8<-- "examples/forms/steps/06-order-lines/shared/order.2.phtml"
```

Adding a line only shows the form again, without validating or saving:

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/OrderHandler.php" hl_lines="50-51"
    --8<-- "examples/forms/steps/06-order-lines/mezzio/OrderHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/OrderController.php" hl_lines="44-45"
    --8<-- "examples/forms/steps/06-order-lines/mvc/OrderController.2.php"
    ```

## Remove lines

### Step 8: Add a button to each line

```php title="shared/src/Order/LineFieldset.php" hl_lines="8 51 83-93 109"
--8<-- "examples/forms/steps/06-order-lines/shared/LineFieldset.2.php"
```

```php title="shared/src/Order/OrderForm.php" hl_lines="28 87-92 137 169"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.3.php"
```

The extra "Save order" button at the top stops the Enter key removing a line:

```php+html title="shared/templates/order.phtml" hl_lines="26-27 38-40"
--8<-- "examples/forms/steps/06-order-lines/shared/order.3.phtml"
```

## Help people keep their place

### Step 9: Move focus and say what changed

```php title="shared/src/Order/OrderForm.php" hl_lines="18 23 41-42 161-172 174 188 199-207 212-218"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.4.php"
```

```php+html title="shared/templates/order.phtml" hl_lines="44-46"
--8<-- "examples/forms/steps/06-order-lines/shared/order.4.phtml"
```

## How it works

**A collection repeats a fieldset.** `target_element` says what to repeat. `allow_add` and `allow_remove` let the number of lines differ from the number the page started with. The data and the error messages are nested the same way as the fields: `lines`, then the line, then the field.

**Buttons, not JavaScript.** "Add another line" and "Remove line 2" submit the form. `linesWereChanged()` then tells the handler to show the form again without validating or saving, so half finished lines are left alone. `formnovalidate` stops the browser blocking these buttons because a field is empty.

**Enter must not delete anything.** Pressing Enter in a field uses the first submit button in the form. Without the extra "Save order" button at the top, that would be "Remove line 1". It is moved off screen and out of the tab order.

**Tidy the lines before the form sees them.** Sending `lines=text` where a list is expected makes `Collection` throw a `TypeError`. `SubmittedLines` drops whatever is not a line, replaces whatever is not text, and numbers the lines from zero.

**`count` is not a minimum.** It says how many blank lines to start with. An order sent with no lines at all would pass validation, so there is always at least one line, and its fields are required.

**Nor is there a maximum.** With `allow_add`, a request decides how many lines there are. The form keeps 20 and reports the rest through a hidden `line_count` field, so nothing is silently thrown away.

**New objects, not reused ones.** By default the collection gives the first submitted line to the first existing object, the second to the second, and so on. Remove line 1, and line 2's values land in line 1's object. Properties that are not fields, such as a database ID, would then belong to the wrong line. `create_new_objects` builds fresh objects instead.

**Each line needs its own ids and a name.** The form's `prepare()` numbers the lines, and `prepareFormPresentation()` calls it. The `legend` tells a screen reader which "Quantity" this is, and the error summary repeats it.

**Keep your place.** After adding a line, focus moves to it. After removing one, focus moves to "Add another line", so keyboard users are not sent back to the top of the page.

**Say what changed.** A removed line leaves no trace, and the lines after it are renumbered. A message says so, and `aria-describedby` makes it the description of the focused button, which screen readers can announce with it. A live region that is already there when the page loads may not be announced.

**Money is not a float.** Prices stay as text, and totals are counted in cents. Quantity and price are text inputs with `inputmode`, which shows a numeric keyboard without the surprises of `type="number"`.

## Before you use this for real

- Load the order by an ID you have checked belongs to the signed-in person.
- Save the order and its lines in one transaction where the "Save $order here" comment is.
- The "Add" and "Remove" buttons never call `isValid()`, so the CSRF token is not checked for them. That is safe only while they save nothing. If you save a draft when they are pressed, validate the token first.
- If your lines have database IDs, carry each in a hidden field and check that it belongs to this order. Otherwise replace all the lines when saving.
- Take prices from your catalogue if the person filling in the form must not choose them.
- Do not trust a total sent by the browser. Work it out on the server, as here.
- Check that PHP's `max_input_vars` is large enough if you raise the line limit.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Add lines without reloading | A small script | Set `should_create_template` on the collection, and copy the template it renders. Keep the buttons for when the script fails |
| Show a running total | A small script | Update it as people type, and announce it politely. The server total stays the real one |
| Let people undo a removal | Form and template | Mark the line instead of dropping it |
| Reorder lines | Fieldset | Add a position field, or "Move up" buttons |
| Choose products | Fieldset | Replace the description with a select, filled by a factory |
| Skip blank lines | `SubmittedLines` | Drop lines where nothing was typed, if empty ones should be forgiven |
| Handle currencies | `Line` | Use a money library, and store cents with a currency code |

## Common mistakes

- Expecting `count` to require at least that many lines.
- Giving every line the same `id`, so labels and error links point at the first line.
- Letting the browser validate the "Add" and "Remove" buttons.
- Putting a "Remove" button before the "Save" button and nothing in front of it.
- Setting `allow_add` without limiting the number of lines.
- Assuming submitted data has the shape of your form.

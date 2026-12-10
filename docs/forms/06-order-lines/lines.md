# Add and remove lines

Your form edits the lines an order already has. In this stage, you'll add buttons for adding a line and removing one. By the end, people can change the number of lines without losing anything they've typed.

## Step 7: Add a line

Without JavaScript, the only way to change the page is to send the form. So "Add another line" is a submit button of its own. When it's pressed, the form adds a blank line and shows itself again. It doesn't check or save anything, because a half-finished line would otherwise fill the page with errors.

`withBlankRow()` adds the blank line, with a quantity of 1, unless the order already has the most lines it can.

```php title="shared/src/Order/SubmittedLines.php" hl_lines="63-77"
--8<-- "examples/forms/steps/06-order-lines/shared/SubmittedLines.2.php"
```

The form gains the button, `add_line`. A submit button sends its name only when it's pressed, so `setData()` checks for `add_line` to know that's what happened. Then it asks for the blank line, and remembers that the lines changed. The new `linesWereChanged()` method answers whether they did. `add_line` is removed from the data too, so the button keeps its label.

Two options need explaining:

- **`allow_add`** tells the collection it may hold more lines than it started with. That's already the default, but writing it out makes the form say what it allows.
- **`formnovalidate`** on the button stops the browser checking the fields first. Without it, an empty required field would stop people adding a line until they'd filled it in.

The `secondary` class lets the stylesheet show the button as less important than "Save order".

```php title="shared/src/Order/OrderForm.php" hl_lines="21 28-30 37 88 97-107 134-138 159 162-169"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.3.php"
```

The template shows the button only while there's room for another line.

```php+html title="shared/templates/order.phtml" hl_lines="37-39"
--8<-- "examples/forms/steps/06-order-lines/shared/order.2.phtml"
```

The [handler][handler] or [controller][controller] now asks `linesWereChanged()` before checking the form. If the lines changed, it shows the form again with the new line, and saves nothing.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/OrderHandler.php" hl_lines="50-51"
    --8<-- "examples/forms/steps/06-order-lines/mezzio/OrderHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/OrderController.php" hl_lines="44-45"
    --8<-- "examples/forms/steps/06-order-lines/mvc/OrderController.2.php"
    ```

Try it: empty line 2's description, and press "Add another line". The browser lets it through, and a blank line 3 appears, with everything else as you left it. Fill line 2 back in with `Desk lamp`. Then fill line 3 in with `Stapler`, `2` and `4.25`, and save. You'll see "Saved order PO-1001. Total: 69.50."

## Step 8: Remove a line

Each line gets a "Remove line 2" button, or whichever line it is. It's also a submit button, so removing a line works the same way as adding one.

It's a `Button` element, which writes a `<button>` element, rather than a `Submit`. A `<button>` shows its label as its content, separate from the value it sends, so each one can say which line it removes. `number()` now sets that label too. The button has `formnovalidate` and the `secondary` class, for the same reasons as "Add another line".

```php title="shared/src/Order/LineFieldset.php" hl_lines="8 82-92 108"
--8<-- "examples/forms/steps/06-order-lines/shared/LineFieldset.2.php"
```

A pressed button sends its name, such as `lines[1][remove]`, inside the line it belongs to. `SubmittedLines` now leaves that line out. It also records its number, counting from one, so step 9 can say which line went. The lines after it move up, as the lines are numbered from zero again.

```php title="shared/src/Order/SubmittedLines.php" hl_lines="7 17 24 29 35-36 41-45 58 85"
--8<-- "examples/forms/steps/06-order-lines/shared/SubmittedLines.3.php"
```

The collection now gets two more options:

- **`allow_remove`** restates another default: the collection may end up with fewer lines than it started with.
- **`create_new_objects`** matters more. By default, the collection fills the order's existing `Line` objects in turn: the first line sent goes into the first object, and so on. Remove line 1, and line 2's values land in line 1's object. Here, a line is only its fields, so nothing goes wrong. But if your lines had something that isn't a field, such as a database ID, it would now belong to the wrong line. `create_new_objects` builds a fresh object for each line instead.

`linesWereChanged()` is now true after a removal too.

```php title="shared/src/Order/OrderForm.php" hl_lines="28 87-92 137 169"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.4.php"
```

The template shows the remove buttons only when there's more than one line, as an order needs at least one.

It also adds a second "Save order" button, at the very start of the form. Pressing Enter in a field sends the form using its first submit button. Without this one, that would be "Remove line 1", so Enter would delete a line. The extra button is hidden from view and from screen readers, and left out of the tab order, so only Enter uses it.

```php+html title="shared/templates/order.phtml" hl_lines="22-24 36-38"
--8<-- "examples/forms/steps/06-order-lines/shared/order.3.phtml"
```

Try it: click into line 1's description and press Enter. The order is saved, and nothing is removed. Now press "Remove line 1". The desk lamp is now line 1, and the remove buttons disappear, as only one line is left. The page starts again at the top, which loses your place. Step 9 fixes that.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

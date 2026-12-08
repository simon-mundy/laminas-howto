# Polish

Before calling it done, we'll make sure people keep their place as lines come and go, then look at what's left to do before real people use the form.

## Step 9: Keep people's place

Adding or removing a line sends the form, and the page that comes back starts at the top. Someone using a keyboard or screen reader then has to make their way back through every field above where they were working.

After adding a line, the form gives the new line's description `autofocus`, so people can start typing straight away.

After removing a line, the line they were working on has gone, so focus moves to "Add another line" instead. A sentence below the lines says which one went: "Line 2 was removed. Any lines after it have moved up." `removedLine()` gives the template its number. `aria-describedby` makes the sentence the button's description, so a screen reader reads it along with the button.

We don't use a live region, an element that screen readers announce whenever it changes. The page has just loaded, and a live region that's already there when a page loads may not be announced.

If a line was both added and removed in one request, adding wins, and focus moves to the new line. `focusLastLine()` throws a `LogicException` if there's no line to move to. That can't happen, as `SubmittedLines` always keeps one.

```php title="shared/src/Order/OrderForm.php" hl_lines="18 23 41-42 161-172 174 188 199-207 212-218"
--8<-- "examples/forms/steps/06-order-lines/shared/OrderForm.5.php"
```

```php+html title="shared/templates/order.phtml" hl_lines="44-46"
--8<-- "examples/forms/steps/06-order-lines/shared/order.4.phtml"
```

Try it with the keyboard. Move to "Add another line" and press Space, and the cursor waits in the new line's description. Then move to "Remove line 1" and press Space. Focus lands on "Add another line", with "Line 1 was removed. Any lines after it have moved up." just above it.

## Before you use this for real

Your form edits an order, but a real one has more to do. The "Save $order here" comment in the [handler][handler] and [controller][controller] marks where most of it goes.

- **Load the order by an ID you've checked** belongs to the signed-in person.
- **Save the order and its lines together,** in one transaction, so a failure can't leave half an order behind.
- **Check the [CSRF][csrf] token before the add and remove buttons save anything.** They never call `isValid()`, so the token isn't checked. That's safe only while they save nothing.
- **Keep each line's database ID** in a hidden field, and check it belongs to this order. Otherwise, replace all of the order's lines when saving.
- **Take prices from your catalogue** if the person filling in the form mustn't choose them.
- **Check `max_input_vars`** if you raise the line limit. Each line sends three fields, and PHP ignores any beyond the limit.

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example, including the `line`, `secondary` and `visually-hidden` classes.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"Collection::populateValues(): Argument #1 ($data) must be of type Traversable|array, string given":** the lines reached the form without being tidied. Tidy them in `setData()` with `SubmittedLines`, as in [step 3](build.md#step-3-tidy-what-is-sent).
- **"There are more elements than specified in the collection", or "fewer elements":** `allow_add` or `allow_remove` is `false`, so a changed number of lines stops PHP. Leave both `true`, and limit the lines yourself, as in step 3.
- **An order with no lines is saved:** `count` isn't a minimum. Make sure there's always at least one line, as `SubmittedLines` does.
- **Every label and error link takes you to line 1:** the fields' ids are set in the fieldset's `init()`, so every line shares them. Number them from `prepare()`, as in [step 2](build.md#step-2-describe-one-line-then-the-order).
- **"Please fill out this field" when adding or removing a line:** the button has no `formnovalidate`. Your browser's wording may differ. Add the attribute, as in [step 7](lines.md#step-7-add-a-line).
- **Pressing Enter in a field removes line 1:** the form's first submit button is a remove button. Add the hidden "Save order" button at the start of the form, as in [step 8](lines.md#step-8-remove-a-line).
- **After removing a line, another line keeps the removed one's database ID:** the collection reuses objects by position. Set `create_new_objects`, as in step 8.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

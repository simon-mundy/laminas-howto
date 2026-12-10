# Styling forms (front end)

`laminas-form` writes HTML, and how it looks is up to your CSS. These examples share one small stylesheet of our own, written in SCSS. It uses no CSS framework, and loads nothing from another site. It's styled through the classes our partials add, so you can use it as it is, change it, or borrow from it.

## Use the stylesheet as it is

You don't need any build tools. The compiled stylesheet is committed with each example application. Copy `public/css/app.css` from either one into the same place in yours.

Then add three things to your layout, highlighted below:

- **The `<link>` to the stylesheet**
- **A skip link,** which lets keyboard users jump past everything before the main content. The stylesheet keeps it off screen until it has focus.
- **`id="main"` on your `<main>` element,** for the skip link to point to. `tabindex="-1"` lets it take focus.

Leave out the `demo::intro` line. It prints a note that only the running examples need.

=== "Mezzio layout"

    ```php+html title="mezzio/templates/layout/default.phtml" hl_lines="7 10 12"
    --8<-- "examples/forms/mezzio/templates/layout/default.phtml"
    ```

=== "Laminas MVC layout"

    ```php+html title="mvc/module/Application/view/layout/layout.phtml" hl_lines="7 10 12"
    --8<-- "examples/forms/mvc/module/Application/view/layout/layout.phtml"
    ```

=== "Compiled CSS"

    ```css title="mezzio/public/css/app.css"
    --8<-- "examples/forms/mezzio/public/css/app.css"
    ```

## Change it in your own project

To change the styles, you need Node, and a `package.json` in your project (`npm init -y` creates one). Copy the `scss/` folder to the top of your project, then run:

```bash title="assets/bin/install.sh"
--8<-- "examples/forms/assets/bin/install.sh"
```

Run the second command again after each change, or add `--watch` to rebuild automatically:

```bash
npx sass --watch --no-source-map scss/app.scss:public/css/app.css
```

Edit the `.scss` files, never the compiled CSS. Each file has one job:

- **`_tokens.scss`** holds the sizes and colours, with a second set of colours for dark mode.
- **`_base.scss`** sets up the page, links, focus outlines and the two ways of hiding something.
- **`_forms.scss`** styles fields, labels, buttons and groups of choices.
- **`_errors.scss`** styles the error summary and invalid fields.
- **`_demo.scss`** is only for the running examples. Remove it and its `@use` line from `app.scss`.

The files use `@use` rather than `@import`, which Sass has deprecated.

=== "app.scss"

    ```scss title="assets/scss/app.scss"
    --8<-- "examples/forms/assets/scss/app.scss"
    ```

=== "Tokens"

    ```scss title="assets/scss/_tokens.scss"
    --8<-- "examples/forms/assets/scss/_tokens.scss"
    ```

=== "Base"

    ```scss title="assets/scss/_base.scss"
    --8<-- "examples/forms/assets/scss/_base.scss"
    ```

=== "Forms"

    ```scss title="assets/scss/_forms.scss"
    --8<-- "examples/forms/assets/scss/_forms.scss"
    ```

=== "Errors"

    ```scss title="assets/scss/_errors.scss"
    --8<-- "examples/forms/assets/scss/_errors.scss"
    ```

=== "Demo note"

    ```scss title="assets/scss/_demo.scss"
    --8<-- "examples/forms/assets/scss/_demo.scss"
    ```

## Which markup the styles hook into

| Selector | Comes from |
|---|---|
| `.field` | The field partial, from your [component setup](00-setup.md) |
| `.hint` | The element's `hint` option, printed by the field partial |
| `.error` | `formElementErrors()`, given this class by the field, checkbox and group partials |
| `.checkbox` | Added to `.field` by the checkbox partial, from your component setup |
| `[aria-invalid="true"]` | Set on invalid elements by the field, checkbox and group partials |
| `.radios` | The radio group partial, from [step 9](04-profile/fields.md#step-9-offer-a-choice-of-contact) of the profile tutorial |
| `.checkboxes` | The checkbox group partial, from [step 7](08-search/filters.md#step-7-show-them) of the search tutorial |
| `.line` | Each line's fieldset, from [step 4](06-order-lines/build.md#step-4-write-the-template) of the order lines tutorial |
| `.secondary` | Buttons that change a form without sending it, from [step 7](06-order-lines/lines.md#step-7-add-a-line) of the order lines tutorial |
| `.visually-hidden` | The hidden save button, from [step 8](06-order-lines/lines.md#step-8-remove-a-line) of the order lines tutorial |
| `.error-summary` | The error summary partial, from your component setup |
| `.skip-link` | Your layout |

Because the error styles follow `aria-invalid`, what people see and what assistive technology announces stay in step.

## Accessibility choices

- Text, borders and errors have their own colours in light and dark mode. Automated checks test the contrast in both.
- Keyboard focus always has a visible outline.
- Inputs and buttons are at least 44 pixels tall. Checkboxes and radio buttons are 24 pixels, with labels 44 pixels tall, so the label is part of what people can tap.
- Invalid fields have a bar and a message, not only a change of colour.
- Text in fields is at least 1rem, which stops iOS zooming in when a field takes focus.
- In forced colours mode, such as Windows High Contrast, selects go back to the browser's own arrow, which the mode can recolour.
- The layout fits a screen 320 pixels wide.

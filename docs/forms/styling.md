# Styling forms (front end)

`laminas-form` produces HTML. How it looks is up to your CSS. These examples use one small SCSS stylesheet of our own, with no CSS framework and nothing loaded from a CDN.

## You do not need Node to use it

The compiled file is included in each example application. Copy it to `public/css/app.css` in yours and link it from your layout.

Add the stylesheet's `<link>` line to your own layout, rather than copying ours. Our layouts also print a note for the running examples, in the `demo::intro` line, which will fail in your application.

=== "Layout (Mezzio)"

    ```php+html title="mezzio/templates/layout/default.phtml"
    --8<-- "examples/forms/mezzio/templates/layout/default.phtml"
    ```

=== "Layout (MVC)"

    ```php+html title="mvc/module/Application/view/layout/layout.phtml"
    --8<-- "examples/forms/mvc/module/Application/view/layout/layout.phtml"
    ```

=== "Compiled CSS"

    ```css title="mezzio/public/css/app.css"
    --8<-- "examples/forms/mezzio/public/css/app.css"
    ```

## Changing the styles

To edit the SCSS you need Node. From `examples/forms/assets`:

```bash
npm ci
npm run watch   # rebuild while you edit
npm run build   # build once for both applications
```

Edit the `.scss` files, never the compiled CSS. The sources use `@use`, because Sass has deprecated `@import`.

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

    Only for the running examples. Remove it and its `@use` line in your project.

    ```scss title="assets/scss/_demo.scss"
    --8<-- "examples/forms/assets/scss/_demo.scss"
    ```

## Using the SCSS in your own project

Copy the `scss/` directory to the root of your project, then run these commands there. You need Node and a `package.json` (`npm init -y` creates one).

```bash title="assets/bin/install.sh"
--8<-- "examples/forms/assets/bin/install.sh"
```

Run the second command again after each change, or add `--watch` to rebuild automatically:

```bash
npx sass --watch --no-source-map scss/app.scss:public/css/app.css
```

## Which markup the styles hook into

| Selector | Comes from |
|---|---|
| `.field` | The field partial from [chapter 0](00-setup.md) |
| `.hint` | The element's `hint` option, printed by the field partial |
| `.error` | `formElementErrors`, given this class by the field partial |
| `.checkbox` | Added to `.field` by the checkbox partial, first used in [chapter 2](02-login/index.md) |
| `[aria-invalid="true"]` | Set on the element by `prepareFormPresentation()` |
| `.radios` | The radio group partial from [chapter 4](04-profile/fields.md#step-9-offer-a-choice-of-contact) |
| `.checkboxes` | The checkbox group partial from [chapter 8](08-search/filters.md#step-7-show-them) |
| `.line` | The repeated fieldset in [chapter 6](06-order-lines/index.md) |
| `.secondary` | Buttons that change a form without sending it, in [chapter 6](06-order-lines/index.md) |
| `.visually-hidden` | The extra save button in [chapter 6](06-order-lines/index.md) |
| `.error-summary` | The error summary partial |
| `.skip-link` | The layout |

Because the error styles follow `aria-invalid`, what people see and what assistive technology announces stay in step.

## Accessibility choices

- Text, borders and errors have their own colours for light and dark mode.
- Keyboard focus always has a visible outline.
- Inputs and buttons are at least 44 pixels tall. Checkboxes and radio buttons are 24 pixels, with labels 44 pixels tall.
- Invalid fields have a bar and a message, not only a colour change.
- The layout fits a 320 pixel wide screen.

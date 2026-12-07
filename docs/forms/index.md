# Forms

Each chapter adds one idea, and shows it for both Mezzio and laminas-mvc. The form classes and form templates are identical in both.

**New to the front end?** [Styling forms](styling.md) shows the whole stylesheet, how to use it without any build tools, and how to change it.

You should already know the basics of whichever framework you use.

## Conventions

- A form is a class that adds its elements in `init()`.
- Fetch it from `FormElementManager`, so factories and `init()` run.
- Filtering and validation rules live in `getInputFilterSpecification()`.
- Pass options to filters and validators as arrays. Their setter methods are deprecated.

## Accessibility

The examples aim at WCAG 2.2 level AA:

- every field has a visible label
- personal details carry `autocomplete` tokens, so browsers can fill them in
- hints and errors are tied to their field with `aria-describedby`, and invalid fields have `aria-invalid`
- after a failed submission an error summary takes focus and links to each field, and the page title starts with "Error:"
- error messages say how to fix the problem

Automated checks (axe) run against the empty, invalid and successful states. They catch only some problems, so test your own pages with a keyboard and a screen reader too.

## Run the examples' tests

Every form in these tutorials is tested in the repository. If you've cloned it and want to try changes to the examples, run these from the top of the repository:

```bash
cd examples/forms/shared && composer install && composer check
cd ../mezzio && composer install && composer check
cd ../mvc && composer install && composer check
```

## Change the examples' styles

The compiled stylesheet is committed, so the examples need no build tools. To change it, you need Node. Run these from `examples/forms/assets`:

```bash
npm ci
npm run watch   # rebuild while you edit
npm run build   # build once, for all four example applications
npm run check   # confirm each application's copy is up to date
```

Edit the `.scss` files, never the compiled CSS. [Styling forms](styling.md) explains what each file does.

# Laminas Form

These chapters build the forms most websites need, from a simple contact form to a search page with filters. Each chapter adds one idea, and shows it for both Mezzio and Laminas MVC. The form classes and form templates are identical in both, so only the handlers, controllers and configuration differ.

Start with [Setup](00-setup.md), then work through the chapters in order. Most build on what an earlier one taught, and each chapter's "Before you begin" says which.

| Chapter | What it adds |
|---|---|
| [0. Setup](00-setup.md) | The packages, forgery protection and templates every form uses |
| [1. Contact form](01-contact/index.md) | Fields, rules and errors, from start to finish |
| [2. Sign-in form](02-login/index.md) | Telling people their details don't match |
| [3. Registration form](03-register/index.md) | Checking an address against your accounts, and choosing a password |
| [4. Edit profile form](04-profile/index.md) | Filling a form from what you already hold, with optional fields |
| [5. Password forms](05-passwords/index.md) | Sharing password rules between pages, and links sent by email |
| [6. Order lines](06-order-lines/index.md) | Groups of fields that people add and remove |
| [7. Photo upload](07-avatar-upload/index.md) | Receiving a file, and checking it's what it claims to be |
| [8. Search and filter](08-search/index.md) | A form sent in the address, so results can be saved and shared |

**New to the front end?** [Styling forms](styling.md) shows the whole stylesheet, how to use it without any build tools, and how to change it.

You should already know the basics of whichever framework you use.

## Conventions

- A form is a class that adds its elements in `init()`
- Fetch it from `FormElementManager`, so factories and `init()` run
- Filtering and validation rules live in `getInputFilterSpecification()`, or in an input filter class when several forms share them
- Pass options to filters and validators as arrays. Their setter methods are deprecated

## Accessibility

The examples aim at WCAG 2.2 level AA:

- Every field has a visible label
- Personal details carry `autocomplete` tokens, so browsers can fill them in
- Hints and errors are tied to their field with `aria-describedby`, and invalid fields have `aria-invalid`
- After a failed submission, an error summary takes focus and links to each field, and the page title starts with "Error:"
- Error messages say how to fix the problem

Automated checks (axe) run against the empty, invalid and successful states. The browser tests also check that pages reflow at 320 pixels wide, and that controls are at least 44 pixels tall with visible focus. Automated checks catch only some problems, so test your own pages with a keyboard and a screen reader too.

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

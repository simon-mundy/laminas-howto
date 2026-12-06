# practical-code

Tested, accessible how-to examples for Laminas and Mezzio.

## Rules

- No PHP, template, SCSS or CSS listing in `docs/` unless it is included from a file under `examples/`.
- Target the latest released `laminas-form` and the newest versions it allows. Use nothing marked `@deprecated`.
- Examples aim at WCAG 2.2 AA, with `autocomplete` and other helpful HTML attributes.
- Mezzio and laminas-mvc share form classes and form templates, and must pass the same scenarios.
- Styles are written in `examples/forms/assets/scss/`. Compiled CSS is committed, so readers need no build tools.
- Each chapter has its own configuration and route files, so its listings show only that form.
- Each chapter ends its explanation with a "Further opportunities" section suited to that form type.
- Text that only explains a running demo belongs in `examples/forms/shared/demo/`, which the tutorial does not list.
- Keep dependencies few. Mark pre and post tasks (sending, saving, logging in) with a short comment instead of implementing them.
- `bin/check` must pass before a change is ready to commit.

## Agent skills

### Issue tracker

Issues and specs are local markdown files under `.scratch/<feature>/`. See `docs/agents/issue-tracker.md`.

### Triage labels

The five default triage roles, unchanged. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: `GLOSSARY.md` and `docs/adr/` at the repository root. See `docs/agents/domain.md`.

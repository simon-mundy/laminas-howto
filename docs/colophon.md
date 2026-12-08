# Colophon

How this site is made, and how it keeps its promise that every listing works.

## Tested code, not pasted code

No PHP, template, SCSS or CSS listing on this site is typed into a page. Each one is included from a file in the examples, and those files are what the tests run. If a listing changes, the change is tested before it's published.

Tutorials build their code up in steps. Each step is a real file, checked to make sure it parses and that its last step matches the tested code exactly. The highlighted lines in each listing are worked out from the difference between steps, so they can't drift out of date.

## How it's checked

Every change runs through the same checks, on GitHub Actions and locally:

- **PHP:** formatting, linting and static analysis with [Mago](https://mago.carthage.software/), and tests with PHPUnit, for each topic's shared code and its Mezzio and Laminas MVC applications.
- **In the browser:** [Playwright](https://playwright.dev/) runs every scenario against both frameworks in Chrome, Firefox and Safari. That includes automated WCAG 2.2 AA checks with [axe](https://github.com/dequelabs/axe-core), keyboard use, and pages reflowing at 320 pixels wide.
- **Styles:** the Sass is compiled and checked, and so are the install steps for the stylesheet.
- **Install instructions:** each framework's install script is run against a fresh Mezzio skeleton or an empty Laminas MVC project.
- **The demo server:** the container is built and started, and each demo is checked to serve its form with secure cookies.

The checks also run every Sunday with updated dependencies, so a new release that breaks an example is caught early.

## Versions

The examples are tested with PHP 8.4 and the package versions listed on the [home page](index.md#tested-with).

## Built with

- **Site:** [Zensical](https://zensical.org/), published to GitHub Pages
- **Demos:** [FrankenPHP](https://frankenphp.dev/), which is Caddy with PHP built in, running on [Fly.io](https://fly.io/) in Sydney
- **Styles:** written in Sass, with the compiled CSS committed so readers need no build tools

## Licence

The code is released under the BSD 3-Clause License, © 2026 Simon Mundy.

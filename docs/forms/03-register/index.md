# 3. Registration form

## Objectives

For this exercise, you will create a registration form, as you might for a site where people sign up for their own account. You want to collect a name, an email address and a password, to turn away an address that already has an account, and to have people agree to your terms before they join.

By the end, you'll have a form that:

- Asks for a name, email address and password, and lets a password manager suggest a strong password
- Asks for the password twice, so that a typing mistake doesn't lock anyone out
- Turns away an email address that already has an account, and suggests signing in instead
- Asks for a long password rather than a complicated one
- Won't go ahead until people agree to your terms
- Works for people using a keyboard or screen reader

Looking up existing accounts and creating new ones depend on your application, so the code marks where they go. A stand-in treats two addresses as taken, so you can try it in the meantime.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/register) or [Laminas MVC](https://mvc.practical-code.dev/register).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have built the [sign-in form](../02-login/index.md), as this tutorial builds on what you learned there

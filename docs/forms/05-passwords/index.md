# 5. Password forms

## Objectives

For this exercise, you will create the three pages people use to look after their password, as you might for any site with accounts. Someone who has forgotten theirs asks for a link by email, follows it and chooses a new one. Someone who is signed in changes theirs by giving the current one first.

You want these pages to keep accounts safe without getting in honest people's way. By the end, you'll have:

- A page that asks for an email address and gives every address the same answer, so nobody can use it to find out who has an account
- A page, reached from the emailed link, that accepts a new password only while the link is valid, and keeps the link private
- A page for changing a password, which asks for the current one first
- The registration form's password rules on both pages that set one
- Pages that work for people using a keyboard, screen reader or password manager

Looking up accounts, sending the email, storing links and saving the new password depend on your application, so the code marks where they go. Stand-ins let you try the pages in the meantime: one working reset link, and Sam's account from the sign-in form. Nothing is emailed or changed.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/forgot-password) or [Laminas MVC](https://mvc.practical-code.dev/forgot-password).

You'll build the pages one at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have built the [sign-in form](../02-login/index.md), as the change page checks the current password the same way
- Have built the [registration form](../03-register/index.md), as the reset and change pages use its password rules
- Have built the [edit profile form](../04-profile/index.md), as the change page uses its stand-in to know who is signed in

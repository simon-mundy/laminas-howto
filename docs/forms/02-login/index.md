# 2. Sign-in form

## Objectives

For this exercise, you will create a sign-in form, as you might for a site where members have their own accounts. You want people to enter an email address and password, to be told when those don't match, and to be able to ask to stay signed in.

By the end, you'll have a form that:

- Asks for an email address and password, and lets a password manager fill them in
- Checks that both are filled in, and explains any problem
- Asks your application whether the details are right, without revealing who has an account
- Offers to keep people signed in
- Stops other websites signing a visitor in to an account they didn't choose
- Works for people using a keyboard or screen reader

The form checks what's typed and asks your application whether it's right. Looking up accounts and keeping someone signed in depend on your application, so the code marks where they go. A stand-in account lets you try it in the meantime. To sign people in and out for real, carry on to [Authentication](../../authentication/01-sign-in/index.md).

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/login) or [Laminas MVC](https://mvc.practical-code.dev/login).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have built the [contact form](../01-contact/index.md), as this tutorial builds on what you learned there

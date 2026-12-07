# 1. Contact form

## Objectives

For this exercise, you will create a straightforward contact form, as you might for an uncomplicated website. You simply want to record a name, email address and short message, to store and/or send to a nominated contact address. Storing and sending depend on your application, so the code marks where they go.

By the end, you'll have a form that:

- Asks for a name, email address and message
- Tidies and checks what arrives, and explains any problem
- Stops other websites submitting it in a visitor's name
- Tells the visitor their message went through
- Works for people using a keyboard or screen reader

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/contact) or [Laminas MVC](https://mvc.practical-code.dev/contact).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Can [set up a Mezzio handler](../../prerequisites/mezzio/handler.md) or [a Laminas MVC controller](../../prerequisites/mvc/controller.md)
- Can [register routes](../../prerequisites/routes.md)
- Have completed your [component setup](../00-setup.md)

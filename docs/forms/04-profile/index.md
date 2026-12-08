# 4. Edit profile form

## Objectives

For this exercise, you will create a form for editing a profile, as you might for a site where members keep their own details up to date. You want people to see what you already hold about them, change what they like, and leave some details out altogether.

By the end, you'll have a form that:

- Opens with the person's current details already filled in
- Saves only the details on the form, whatever else is sent with it
- Asks for a country from a list, and how people would like to be contacted
- Lets people leave their website and a short description empty
- Lets people keep their own email address, but not take someone else's
- Works for people using a keyboard or screen reader

Loading the signed-in person's details and saving the changes depend on your application, so the code marks where they go. A stand-in profile lets you try it in the meantime, though it forgets your changes as soon as the page reloads.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/profile) or [Laminas MVC](https://mvc.practical-code.dev/profile).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have built the [registration form](../03-register/index.md), as this tutorial builds on what you learned there

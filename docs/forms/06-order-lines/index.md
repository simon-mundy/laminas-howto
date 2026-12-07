# 6. Order lines

## Objectives

For this exercise, you will create a form for editing an order with any number of lines, as you might for a site where customers or staff put together a purchase order. Each line has a description, a quantity and a unit price, and people can add lines and take them away until the order is right.

You want it to work in any browser, with or without JavaScript. By the end, you'll have a form that:

- Opens with the order's current lines filled in
- Adds a blank line, or removes one, at the press of a button, keeping everything already typed
- Checks every line, and says which line each problem is on
- Limits how many lines an order can have, whatever is sent
- Works out the order's total itself, rather than trusting the browser
- Keeps keyboard and screen reader users in their place as lines come and go

Loading the order and saving it depend on your application, so the code marks where they go. A stand-in order lets you try it in the meantime, though it forgets your changes as soon as the page reloads.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/order) or [Laminas MVC](https://mvc.practical-code.dev/order).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have built the [edit profile form](../04-profile/index.md), as this form fills itself from an object in the same way

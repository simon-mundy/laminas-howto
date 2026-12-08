# 8. Search and filter

## Objectives

For this exercise, you will create a form for searching a list of products, as you might for any shop or catalogue. People can search by name, narrow the results by category and stock, and choose the order.

A search changes nothing, so it's sent in the address, with `GET`. By the end, you'll have a form that:

- Gives every search its own address, which people can bookmark, share and return to with the back button
- Finds everything when nothing is chosen, so a link such as `/search?q=lamp` just works
- Copes with any query string, including ones your page would never send
- Explains a choice that doesn't exist, rather than quietly searching for something else
- Says how many products it found, in the page title and a heading
- Works for people using a keyboard or screen reader

Searching depends on where your products are kept, so the code asks through an interface. A stand-in catalogue of six products lets you try it in the meantime.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/search) or [Laminas MVC](https://mvc.practical-code.dev/search).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you have completed your [component setup](../00-setup.md).

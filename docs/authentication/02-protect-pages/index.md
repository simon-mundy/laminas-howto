# 2. Protect pages

## Objectives

For this exercise, you will keep a page for signed-in people only, as you might for an account page, an order history, or anything else that belongs to one person. Anyone who isn't signed in should be asked to sign in first, then brought back to the page they wanted, without having to find it again.

By the end, you'll have:

- An account page that only signed-in people can open
- A guard you can put on any page by marking its route
- A return to the requested page after signing in, which can't be used to send people to another site
- A page the browser won't show again from its history after someone signs out

This chapter checks only that someone is signed in. Being signed in isn't the same as being allowed to see a particular page. What each person may see depends on your application, and the [polish](polish.md) page says where that check goes.

You'll build it one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have built [Sign in and out](../01-sign-in/index.md), as this chapter adds to its sign-in page

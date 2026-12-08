# 1. Sign in and out

## Objectives

For this exercise, you will let people sign in and stay signed in as they move around your site, as you might for any site with member accounts. Your [sign-in form](../../forms/02-login/index.md) already checks an email address and password. Now you want your site to remember who got in, to show them they're signed in, and to let them sign out when they're done.

By the end, you'll have:

- A home page that says who is signed in, if anyone
- A sign-in page that remembers whoever gets in, and sends people who are already signed in straight to the home page
- A fresh [session][session] for each person who signs in, so a stranger can't take theirs over
- A sign-out button that other websites can't press on your visitor's behalf, and that leaves nothing behind for the next person to use the browser

This chapter doesn't protect any pages yet, or limit password guessing. [Protect pages](../02-protect-pages/index.md) and [Limit sign-in attempts](../03-limit-attempts/index.md) add those. "Keep me signed in" still does nothing, and the [polish](polish.md) page explains what to do about it.

You'll build it one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [authentication setup](../00-setup.md)
- Have built the [sign-in form](../../forms/02-login/index.md), as you'll change its handler or controller

[session]: ../../glossary.md#session "What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie."

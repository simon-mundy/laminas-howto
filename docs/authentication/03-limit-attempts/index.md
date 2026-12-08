# 3. Limit sign-in attempts

## Objectives

For this exercise, you will slow down people who try to guess passwords on your sign-in page, as any site with accounts needs to. Someone might try many passwords against one account, or one common password against many accounts. You want to stop both, without getting in the way of a person who mistypes their password once or twice.

By the end, you'll have:

- A limit of 5 attempts for each account, and 30 from each IP address, within 15 minutes of the first
- A clear message when the limit is reached, saying how long to wait, which browsers and other clients can read too
- The same answer for every email address, so the limit doesn't reveal who has an account
- Counts kept on your server, so clearing cookies doesn't start someone afresh
- A fresh start for an account once its owner signs in

The counts need storing somewhere every request can reach. That depends on your application, so the examples use a small SQLite database as a stand-in, for you to replace with your own database or cache.

You'll build it one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have built [Protect pages](../02-protect-pages/index.md), as this chapter changes the sign-in page again
- Have PHP's `pdo_sqlite` extension, with SQLite 3.35 or later, if you want to try the stand-in store

# 7. Photo upload

## Objectives

For this exercise, you will create a form for uploading a profile photo, as you might for any site where members have a picture beside their name. You want people to choose a photo from their device, and to know straight away if it won't do, and why.

A file can be anything, whatever its name says, so you'll check what's really in it. By the end, you'll have a form that:

- Accepts a JPEG, PNG or WebP image, and nothing else, whatever the file is called
- Turns away files that are too large, and pictures that are too small or too big
- Gives one clear message for each problem, including a file so large that PHP throws the whole request away
- Takes the photo only from the uploaded files, so nothing else in the request can pose as one
- Works for people using a keyboard or screen reader

Storing the photo depends on your application, so the code marks where it goes. Until then, the form says how many bytes it received, and throws the file away.

!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/avatar) or [Laminas MVC](https://mvc.practical-code.dev/avatar).

You'll build the form one step at a time. Each step shows the whole file, with new and changed lines highlighted.

## Before you begin

Make sure you:

- Have completed your [component setup](../00-setup.md)
- Have PHP's `fileinfo` extension, which reads a file's type from its contents. Most PHP installations include it, and `php -m` lists it if yours does

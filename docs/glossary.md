# Glossary

Short explanations of the terms used in these tutorials.

## Collection

A form element that repeats a fieldset, once for each item in a list.

## ConfigProvider

A class that hands your application a package’s settings, including how to build its objects.

## Container

The object that holds everything your application knows how to build, and supplies it when asked. These tutorials use a service manager.

## Controller

In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs.

## Controller plugin

In Laminas MVC, a ready-made tool that any controller can call on, such as the one for flash messages.

## CSRF

Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it.

## Factory

A small class that creates another object, fetching everything it needs and passing it in.

## Fieldset

A group of related fields within a form, with rules of its own. It can fill in and read an object of its own.

## Filter

A rule that tidies a value before it’s checked, such as trimming spaces.

## Flash message

A short message kept just long enough to appear on the next page, such as a confirmation after a redirect.

## Handler

In Mezzio, a class that takes a request and returns a response.

## Hydrator

An object that copies values between an array, such as a form’s data, and an object’s properties, in both directions.

## Identity

What your application remembers about who is signed in, such as an email address or account ID.

## Input filter

The description of the data a form accepts: which fields are required, and their filters and validators.

## Middleware

Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on.

## Pipeline

In Mezzio, the list of middleware that every request passes through, in order.

## Route

A rule that connects an address, such as /contact, to the code that responds to it.

## Service manager

The Laminas container. It creates objects when you ask for them, using factories you register.

## Session

What your application remembers about one visitor between requests. The visitor’s browser keeps only a random ID, in a cookie.

## Validator

A check that decides whether a value is acceptable, and explains why if it isn’t.

## View helper

Something you call from a template to produce output, such as the HTML for a field.

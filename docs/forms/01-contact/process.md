# Process submissions

Your form is on the page, but it doesn't yet do anything with what people send. Here you'll tidy and check each submission, then accept the ones that pass.

Your form is built from two descriptions, and it helps to keep them apart in your mind. The **elements** from [step 1](build.md#step-1-describe-the-fields) describe what appears on the page, and the **[input filter][input-filter]** you're about to write describes the data you're willing to accept. Every submission then takes the same route: tidy each value, check it, and either show what needs fixing or hand you clean data to use.

## Step 5: Tidy the input

People don't always type what you'd expect, and some of what arrives isn't typed by a person at all. Before we judge a submission, we want to tidy it.

We do this with an input filter, defined on the form itself by implementing `InputFilterProviderInterface`. That interface asks for one method, `getInputFilterSpecification()`, which returns an array with an entry for each field, keyed by the field's name. Under `filters`, you list what to run on that field, each as an array whose `name` is the filter's class. They run in the order you list them. `StringTrim` removes stray spaces from the start and end of every field.

The name also passes through `StripNewlines`. A name has no need for line breaks, but they matter if your mail code puts the name in a header such as the subject. A "name" carrying a line break followed by `Bcc:` could then send copies of your email to strangers. Removing the line breaks leaves it as one harmless, odd-looking name. The message keeps its line breaks, because people write in paragraphs.

```php title="shared/src/Contact/ContactForm.php" hl_lines="8-9 14 20 22-30"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.2.php"
```

You won't see any difference in your browser yet. [Filters][filter] only run when the form is checked, which we'll do in step 8.

## Step 6: Decide what to accept

Tidy input can still be empty, far too long or an advert. Now we describe what we're willing to accept, and what to tell someone whose submission doesn't fit.

We add to the same array. `required` says a field can't be left empty, and `validators` lists the checks to run, each with a `name` and its `options`.

Every field is `required`. Filters run before these checks, so a message made only of spaces is trimmed to nothing and counts as empty.

| Field | Rule | Why |
|---|---|---|
| Name | At most 100 characters | Room for almost any real name, but not a paragraph of advertising |
| Email | Shaped like an address | The `Email` element brings this check with it. It can't tell you whether the address exists |
| Email | At most 254 characters | The longest address that mail systems can deliver to. The `Email` element's check sets no overall limit |
| Message | At least 10 characters | Catches "hi" and "test". It also rejects "Call me", so lower it if that suits your site |
| Message | At most 5,000 characters | Several pages of text, while stopping huge submissions being stored or emailed |

The email limit comes from the mail standards. The other numbers are our own judgement, so change them to suit your site.

Each rule has its own message, saying what to do next in everyday words. `break_chain_on_failure` stops at the first problem, so someone who leaves a box empty isn't also told it's too short. For the email address, `error_message` replaces all the messages with a single one showing the expected format. `notEmpty()` is a small method of our own at the foot of the class, which saves writing the same validator settings twice.

We also tell the browser about these rules, so it can help your visitor: `required` on each field, `maxlength` on the name and email, and a hint under the message. We leave `maxlength` off the message, because a browser would silently cut a long pasted message short. Anyone can send a request without using your page, so the [validators][validator] are what protect you. You won't see the hint yet, because `formRow()` doesn't show it. The `hint` option is our own rather than part of `laminas-form`, and the template in [step 10](polish.md#step-10-make-it-accessible) displays it.

```php title="shared/src/Contact/ContactForm.php" hl_lines="15-16 28-65 78 87-88 98-99 109-117"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.3.php"
```

## Step 7: Turn away HTML

Spam often arrives as HTML or forum-style `[url]` links, and a plain message has no use for either. We add one more check to the message.

We reject the message and say why, instead of quietly removing tags. A filter such as `StripTags` would also cut honest text: "I <3 your site" would arrive as "I". Our `Regex` validator only looks for things shaped like tags, so that message and ordinary web addresses are accepted. It deters some spam, not all of it.

The pattern matches only text with **no** HTML tags or `[url]` links in it, so a failure to match means we found one. We also add `break_chain_on_failure` to the length check, so the pattern only runs on a message of a sensible length. The hint now mentions HTML too.

```php title="shared/src/Contact/ContactForm.php" hl_lines="16 25 57-59 66-72 109"
--8<-- "examples/forms/steps/01-contact/shared/ContactForm.4.php"
```

## Step 8: Check the submission

The form now knows its rules, so we can hand it what the visitor sent and ask whether it passes.

Opening the page is a `GET` request, and pressing send is a `POST`. On a `POST`, your [handler][handler] or [controller][controller] reads the submitted values from the request, passes them to the form with `setData()`, then calls `isValid()`. That one call runs the filters, then the checks, including the [CSRF][csrf] value.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php" hl_lines="35-43"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ContactController.php" hl_lines="10 12 27-38"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.2.php"
    ```

Try it: enter your name, `sam@example.com` as the email address and `Hi` as the message, then send. "Your message must be at least 10 characters" appears beside the message. Now make the message longer and send again. The form comes back still filled in, with no errors, because we haven't told the application what to do with it. That's step 9.

The hidden value's own errors don't show yet. If you'd like to be sure it passed, add `<?= $this->formElementErrors($form->get('csrf')) ?>` below the hidden field for now. [Step 10](polish.md#step-10-make-it-accessible) replaces this with an error summary that includes it.

## Step 9: Accept the message

The message has passed, so this is where your application does something with it. Look for the "Send the message here" comment: that's the place to email it, save it or both. Always use the values from `getData()`, which have been through your filters, rather than the raw request.

Passing validation doesn't make a message safe everywhere. If you show it on a page, escape it with `escapeHtml()`. If you email it, send it as plain text from your own address, and use the visitor's address only as `Reply-To`.

We then want the visitor to know it worked. We store a short confirmation as a [flash message][flash-message], which lasts just long enough to appear on the next page, and redirect back to `/contact`. We redirect with a `303` status, which tells the browser to fetch the page afresh with a `GET`. Refreshing then only shows the page again, rather than sending the same message twice.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ContactHandler.php" hl_lines="10 14-15 34-35 46-49 54-55"
    --8<-- "examples/forms/steps/01-contact/mezzio/ContactHandler.3.php"
    ```

=== "Laminas MVC"

    `$this->plugin('flashMessenger')` fetches a [controller plugin][controller-plugin], a ready-made tool for controllers, added by one of the packages you installed.

    ```php title="mvc/module/Application/src/Controller/ContactController.php" hl_lines="11 13 24 31-32 40-43 48-49"
    --8<-- "examples/forms/steps/01-contact/mvc/ContactController.3.php"
    ```

Finally, show the confirmation in your template. The `role="status"` and `autofocus` attributes make sure people using a screen reader or keyboard are taken to it.

```php+html title="shared/templates/contact.phtml" hl_lines="8 15-17"
--8<-- "examples/forms/steps/01-contact/shared/contact.2.phtml"
```

Send your longer message again and you'll see the thank you. If the form simply comes back instead, the CSRF check has probably failed, so check the session and CSRF settings from your [component setup](../00-setup.md). Nothing has really been sent until you replace that comment with your own code.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[controller-plugin]: ../../glossary.md#controller-plugin "In Laminas MVC, a ready-made tool that any controller can call on, such as the one for flash messages."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[filter]: ../../glossary.md#filter "A rule that tidies a value before it’s checked, such as trimming spaces."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

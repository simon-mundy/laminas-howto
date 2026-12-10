# Add more fields

Your form edits a name and an email address. Here you'll add the rest of the profile: a country chosen from a list, two details people can leave out, and a choice of how to be contacted. Each brings a new kind of field.

## Step 7: Ask for a country

When the answer must be one of a known set, a list stops people misspelling it and gives you a value you can rely on. A `Select` element shows one, built from `value_options`: each key is the value sent, here a two-letter country code, and each value is the text people see. We keep the list in a constant, `COUNTRIES`, so that your own code can use it too. This short list is for the example. A real site would list every country it serves.

`empty_option` adds "Choose a country" at the top, with an empty value. Someone who hasn't chosen yet can't then send the first country by accident. `autocomplete="country"` lets the browser offer the person's own country, which works because the values are country codes.

The `Select` element brings its own check that the value sent is one of the list, so a tampered request with `XX` is turned away. Together with `required`, that means the field can only fail in one way: nothing from the list was chosen. So `error_message` gives it a single message, "Choose your country".

```php title="shared/src/Profile/ProfileForm.php" hl_lines="10 28-34 43 51 56-59 99-109"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.2.php"
```

Add the field to your template. The field partial works for a list too.

```php+html title="shared/templates/profile.phtml" hl_lines="26"
--8<-- "examples/forms/steps/04-profile/shared/profile.2.phtml"
```

Reload the page, and Australia is already chosen, because the hydrator read it from the profile.

## Step 8: Add optional fields

Not everyone has a website, or wants to describe themselves, so these two fields can be left empty. `required` is `false` for both, and a field left empty skips its checks entirely. Their labels say "(optional)", and the template's opening line now says that all fields are required unless marked optional. Marking the few optional fields is clearer than marking every required one.

An empty box still sends an empty string. The `Profile` properties are `?string`, where `null` means "not given", so we tidy each value with `StringTrim` and then `ToNull`, which turns an empty string into `null`. Its `type` option limits it to empty strings, as by default it would also turn `"0"` into `null`. A box holding only spaces becomes `null` too.

The `Url` element suits a web address. It brings up a keyboard with `/` and `.com` on devices with an on-screen one, and `autocomplete="url"` lets the browser offer an address. Its own check accepts any absolute address, though, including `javascript:` ones, which run code when someone clicks them in a link. So we add a `Regex` check that accepts only addresses starting with `http://` or `https://`.

We also limit the address to 2,048 characters. That's our own judgement, and a common practical limit for web addresses. `maxlength` stops people typing more, so only a request sent without your page reaches this check. The field's `error_message` gives every problem one message, explaining the format.

The description is a `Textarea`, limited to 500 characters, enough for a short paragraph, and the hint says so. As with the contact form's message, we leave `maxlength` off, because a browser would silently cut a long pasted description short.

```php title="shared/src/Profile/ProfileForm.php" hl_lines="9 14-15 20 42 66-86 137-150"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.3.php"
```

```php+html title="shared/templates/profile.phtml" hl_lines="20 27-28"
--8<-- "examples/forms/steps/04-profile/shared/profile.3.phtml"
```

Try it: enter `example.com` as the website and save. Your browser asks for a full address first. Now enter `ftp://example.com` and save. "Enter a web address that starts with http:// or https://" appears. Empty the box and save, and the profile is saved without a website.

## Step 9: Offer a choice of contact

For a short set of choices that people should see all at once, radio buttons suit better than a list. A `Radio` element takes `value_options` just as the `Select` did, and brings the same check that the value is one of them. The choices are in a constant, `CONTACT`, and `error_message` gives the single message "Choose how we should contact you".

Radio buttons answer one question together, so they need a heading that says what's being asked. Without one, a screen reader announces "By post" with no hint of the question. This partial groups the buttons in a `fieldset`, with the question as its `legend`, and connects the group to any error message. The `id` stays on the first button, so the error summary's link takes people to the group.

Save it as `templates/forms/radios.phtml` in Mezzio, or `module/Application/view/forms/radios.phtml` in Laminas MVC. In Laminas MVC, you mapped it in [step 5](build.md#step-5-connect-the-route).

```php+html title="shared/templates/radios.phtml"
--8<-- "examples/forms/shared/templates/radios.phtml"
```

```php title="shared/src/Profile/ProfileForm.php" hl_lines="11 39-44 94-97 162-168"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.4.php"
```

```php+html title="shared/templates/profile.phtml" hl_lines="29"
--8<-- "examples/forms/steps/04-profile/shared/profile.4.phtml"
```

Reload the page, and "By email" is already chosen, from the profile. Choose "By post" and save, and the profile is saved with your choice.

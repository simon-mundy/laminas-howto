# 4. Edit profile form

You will bind an object to a form, so that it fills the fields and receives the new values. You will also use a select, radio buttons and optional fields.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/profile) · [laminas-mvc](https://mvc.practical-code.dev/profile)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 3](03-register.md).

=== "Form"

    ```php title="shared/src/Profile/ProfileForm.php"
    --8<-- "examples/forms/shared/src/Profile/ProfileForm.php"
    ```

    The object the form edits:

    ```php title="shared/src/Profile/Profile.php"
    --8<-- "examples/forms/shared/src/Profile/Profile.php"
    ```

=== "Setup"

    The handler or controller asks for the signed-in person's profile through a one-method interface:

    ```php title="shared/src/Profile/ProfileProviderInterface.php"
    --8<-- "examples/forms/shared/src/Profile/ProfileProviderInterface.php"
    ```

    ```php title="shared/src/Profile/DemoProfileProvider.php"
    --8<-- "examples/forms/shared/src/Profile/DemoProfileProvider.php"
    ```

    People must be able to keep their own email address, which the lookup from chapter 3 reports as taken:

    ```php title="shared/src/Profile/OwnAddressAvailability.php"
    --8<-- "examples/forms/shared/src/Profile/OwnAddressAvailability.php"
    ```

    The lookup and its validator are the ones from [chapter 3](03-register.md):

    ```php title="shared/src/Register/EmailAvailabilityInterface.php"
    --8<-- "examples/forms/shared/src/Register/EmailAvailabilityInterface.php"
    ```

    ```php title="shared/src/Register/EmailAvailableValidator.php"
    --8<-- "examples/forms/shared/src/Register/EmailAvailableValidator.php"
    ```

    ```php title="shared/src/Register/DemoEmailAvailability.php"
    --8<-- "examples/forms/shared/src/Register/DemoEmailAvailability.php"
    ```

    ```php title="shared/src/Profile/ProfileFormFactory.php"
    --8<-- "examples/forms/shared/src/Profile/ProfileFormFactory.php"
    ```

    The `Url` element needs `laminas-uri`, and the hydrator comes from `laminas-hydrator`. Both are in the [install command](00-setup.md#install).

    **Mezzio**

    ```php title="mezzio/src/App/Handler/ProfileHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ProfileHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/ProfileConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/ProfileConfigProvider.php"
    ```

    Add the provider to `config/config.php`, and register the route:

    ```php title="mezzio/config/routes/profile.php"
    --8<-- "examples/forms/mezzio/config/routes/profile.php"
    ```

    **laminas-mvc**

    ```php title="mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    ```

    Merge this file into your module configuration, as `Module` does in [chapter 0](00-setup.md):

    ```php title="mvc/module/Application/config/profile.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/profile.config.php"
    ```

=== "Template"

    ```php+html title="shared/templates/profile.phtml"
    --8<-- "examples/forms/shared/templates/profile.phtml"
    ```

    Radio buttons need their own partial, which names the group with a `fieldset` and `legend`:

    ```php+html title="shared/templates/radios.phtml"
    --8<-- "examples/forms/shared/templates/radios.phtml"
    ```

=== "Handler (Mezzio)"

    ```php title="mezzio/src/App/Handler/ProfileHandler.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ProfileHandler.php"
    ```

=== "ProfileController (MVC)"

    ```php title="mvc/module/Application/src/Controller/ProfileController.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ProfileController.php"
    ```

## How it works

**Bind, then set the data.** `bind()` fills the fields from the object. After `setData()` and a successful `isValid()`, the filtered values are written back, and `getData()` returns that same object. If validation fails, the object is not touched.

**The hydrator does the copying.** `ReflectionHydrator` matches field names to properties, including private ones. Keys without a matching property, such as `csrf`, are ignored.

**Only your fields get through.** Extra values in the request, such as `role=administrator`, are not part of the input filter, so they never reach the object. A property with no field keeps its value.

**Optional means `null`.** An empty box submits an empty string. `ToNull` turns it into `null`, which suits a `?string` property.

**Web addresses need a second check.** The `Url` element accepts any absolute address, including `javascript:` ones that run code when used in a link. The extra rule allows only `http` and `https`.

**Radio buttons are one question.** Without a `fieldset` and `legend`, a screen reader announces "By post" with no hint of what is being asked.

**Help people fill it in.** The `country` and `url` autocomplete values work on selects and web addresses too. Optional fields say so in their label.

## Before you use this for real

- Load the profile of the signed-in person. Never take a user ID from the form or the address bar without checking it belongs to them.
- Save the object where the "Save $profile here" comment is.
- Confirm a new email address before using it, and tell the old address about the change.
- Ask for the password again before changing an email address.
- Escape the stored values wherever you show them, with `escapeHtml` and `escapeHtmlAttr`.
- Put a unique index on the email column.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Group related fields | A fieldset class with its own hydrator | Useful when an address or similar group appears on several forms |
| Use richer types | Hydrator strategies | Convert dates, enums and value objects on the way in and out |
| Detect conflicting edits | Form and storage | Add a version field, and refuse to overwrite a newer record |
| Record what changed | Handler or controller | Compare the object before binding and after validation |
| Load countries from data | Form factory | Set the select's `value_options` from your own source |
| Check that a website exists | A background job | Fetching addresses while handling the request is slow, and can be abused to reach your internal network |
| Add a picture | A file field | Uploads need their own care |

## Common mistakes

- Calling `bind()` after `setData()`. The fields are refilled from the object, so a failed submission shows the old values instead of what was typed.
- Using `ObjectPropertyHydrator` here. It creates a new property for every key that has none, such as `csrf`, and PHP deprecates that.
- Giving a property a type that cannot hold what the form sends, such as a non-nullable string for an optional field.
- Trusting the `Url` element alone.
- Building radio buttons without a `legend`.

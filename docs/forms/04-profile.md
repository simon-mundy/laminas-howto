# 4. Edit profile form

You will bind an object to a form, so that it fills the fields and receives the new values. You will also use a select, radio buttons and optional fields.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/profile) · [laminas-mvc](https://mvc.practical-code.dev/profile)

**Assumes you have done** [chapter 0](00-setup.md) and [chapter 3](03-register/index.md).

You will build the form one step at a time. Each changed file is shown whole, with new and changed lines highlighted.

## Show the form

### Step 1: Start with two fields

The hydrator is what will later copy values between the form and an object. The `Url` element used further down needs `laminas-uri`, and the hydrator comes from `laminas-hydrator`. Both are in the [install command](00-setup.md#install).

```php title="shared/src/Profile/ProfileForm.php"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.1.php"
```

### Step 2: Write a template

```php+html title="shared/templates/profile.phtml"
--8<-- "examples/forms/steps/04-profile/shared/profile.1.phtml"
```

### Step 3: Describe what is being edited

The object the form edits:

```php title="shared/src/Profile/Profile.php"
--8<-- "examples/forms/shared/src/Profile/Profile.php"
```

The handler or controller asks for the signed-in person's profile through a one-method interface:

```php title="shared/src/Profile/ProfileProviderInterface.php"
--8<-- "examples/forms/shared/src/Profile/ProfileProviderInterface.php"
```

```php title="shared/src/Profile/DemoProfileProvider.php"
--8<-- "examples/forms/shared/src/Profile/DemoProfileProvider.php"
```

### Step 4: Handle the request

This is the pattern from [chapter 1](01-contact/index.md). The fields start empty.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandler.php"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ProfileController.php"
    --8<-- "examples/forms/steps/04-profile/mvc/ProfileController.1.php"
    ```

### Step 5: Connect the route

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/ProfileHandlerFactory.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/ProfileControllerFactory.php"
    ```

=== "Mezzio"

    ```php title="mezzio/src/App/ProfileConfigProvider.php"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileConfigProvider.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/profile.config.php"
    --8<-- "examples/forms/steps/04-profile/mvc/profile.config.1.php"
    ```

In Mezzio, add the provider to `config/config.php` and register the route:

```php title="mezzio/config/routes/profile.php"
--8<-- "examples/forms/mezzio/config/routes/profile.php"
```

In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

## Edit an object

### Step 6: Bind the profile

`bind()` fills the fields from the object, and writes valid values back to it.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandler.php" hl_lines="8 10 29 42-43 51-54"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/ProfileController.php" hl_lines="8 10 24 31-32 45-48"
    --8<-- "examples/forms/steps/04-profile/mvc/ProfileController.2.php"
    ```

## Add the other fields

### Step 7: A select

```php title="shared/src/Profile/ProfileForm.php" hl_lines="10 28-34 43 51 56-59 99-109"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.2.php"
```

```php+html title="shared/templates/profile.phtml" hl_lines="28"
--8<-- "examples/forms/steps/04-profile/shared/profile.2.phtml"
```

### Step 8: Optional fields

A website and a short description. `ToNull` turns an empty box into `null`.

```php title="shared/src/Profile/ProfileForm.php" hl_lines="9 14-15 20 64-75 126-139 152-157"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.3.php"
```

```php+html title="shared/templates/profile.phtml" hl_lines="22 29-30"
--8<-- "examples/forms/steps/04-profile/shared/profile.3.phtml"
```

### Step 9: Radio buttons

```php title="shared/src/Profile/ProfileForm.php" hl_lines="11 39-44 83-86 151-157"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.4.php"
```

Radio buttons need their own partial, which names the group with a `fieldset` and `legend`:

```php+html title="shared/templates/radios.phtml"
--8<-- "examples/forms/shared/templates/radios.phtml"
```

```php+html title="shared/templates/profile.phtml" hl_lines="31"
--8<-- "examples/forms/steps/04-profile/shared/profile.4.phtml"
```

## Check the email address

### Step 10: Let people keep their own

The lookup and its validator are the ones from [chapter 3](03-register/index.md):

```php title="shared/src/Register/EmailAvailabilityInterface.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailabilityInterface.php"
```

```php title="shared/src/Register/EmailAvailableValidator.php"
--8<-- "examples/forms/shared/src/Register/EmailAvailableValidator.php"
```

```php title="shared/src/Register/DemoEmailAvailability.php"
--8<-- "examples/forms/shared/src/Register/DemoEmailAvailability.php"
```

People must be able to keep their own address, which that lookup reports as taken:

```php title="shared/src/Profile/OwnAddressAvailability.php"
--8<-- "examples/forms/shared/src/Profile/OwnAddressAvailability.php"
```

### Step 11: Give the form the dependency

```php title="shared/src/Profile/ProfileForm.php" hl_lines="8-9 31-32 53-57 63-65 80"
--8<-- "examples/forms/steps/04-profile/shared/ProfileForm.5.php"
```

```php title="shared/src/Profile/ProfileFormFactory.php"
--8<-- "examples/forms/shared/src/Profile/ProfileFormFactory.php"
```

Register the lookup with your services, and the factory under `form_elements`:

=== "Mezzio"

    ```php title="mezzio/src/App/ProfileConfigProvider.php" hl_lines="8-9 11-12 23 25-26 29-36"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileConfigProvider.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/config/profile.config.php" hl_lines="8-9 11-12 35-36 39-45"
    --8<-- "examples/forms/steps/04-profile/mvc/profile.config.2.php"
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

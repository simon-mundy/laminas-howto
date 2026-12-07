# 7. Photo upload

You will build a form that takes a new profile photo, checks what is really in the file, and explains any problem.

**Try it:** [Mezzio](https://mezzio.practical-code.dev/avatar) · [laminas-mvc](https://mvc.practical-code.dev/avatar)

**Assumes you have done** [chapter 0](00-setup.md). PHP needs the `fileinfo` extension.

You will build the form one step at a time. Where a file changes between steps, it is shown whole, with new and changed lines highlighted.

## Show the form

### Step 1: Add a file field

The form needs no factory. `FormElementManager` creates it and calls `init()`.

```php title="shared/src/Avatar/AvatarForm.php"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.1.php"
```

### Step 2: Write a template

```php+html title="shared/templates/avatar.phtml"
--8<-- "examples/forms/shared/templates/avatar.phtml"
```

### Step 3: Render it

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandler.php"
    --8<-- "examples/forms/steps/07-avatar-upload/mezzio/AvatarHandler.1.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/AvatarController.php"
    --8<-- "examples/forms/steps/07-avatar-upload/mvc/AvatarController.1.php"
    ```

### Step 4: Connect the route

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandlerFactory.php"
    --8<-- "examples/forms/mezzio/src/App/Handler/AvatarHandlerFactory.php"
    ```

    ```php title="mezzio/src/App/AvatarConfigProvider.php"
    --8<-- "examples/forms/mezzio/src/App/AvatarConfigProvider.php"
    ```

    ```php title="mezzio/config/routes/avatar.php"
    --8<-- "examples/forms/mezzio/config/routes/avatar.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/AvatarControllerFactory.php"
    --8<-- "examples/forms/mvc/module/Application/src/Controller/AvatarControllerFactory.php"
    ```

    ```php title="mvc/module/Application/config/avatar.config.php"
    --8<-- "examples/forms/mvc/module/Application/config/avatar.config.php"
    ```

In Mezzio, add the provider to `config/config.php`. In `laminas-mvc`, merge the file into your module configuration, as `Module` does in [chapter 0](00-setup.md).

## Receive the file

### Step 5: Take it from the uploads

This step accepts **any** file, so **do not use step 5 for real**. `UploadFile` checks only that a file arrived.

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="10-12 15-16 21-22 25 27-63 91-105"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.2.php"
```

Then handle the request:

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandler.php" hl_lines="10 20 41-53"
    --8<-- "examples/forms/steps/07-avatar-upload/mezzio/AvatarHandler.2.php"
    ```

=== "laminas-mvc"

    ```php title="mvc/module/Application/src/Controller/AvatarController.php" hl_lines="10-11 14 24 29-30 34-48"
    --8<-- "examples/forms/steps/07-avatar-upload/mvc/AvatarController.2.php"
    ```

## Check what is in it

### Step 6: Limit the size and type

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="12-13 24 36 62-85"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.3.php"
```

### Step 7: Check the dimensions

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="12 90-106"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.4.php"
```

## Explain a request that is too large

### Step 8: Notice when nothing arrives

When a request is bigger than PHP allows, no fields or files arrive at all. See [File size limits](#file-size-limits).

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="141 145-150"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.5.php"
```

## How it works

**A file has its own kind of input.** `FileInput` runs its validators before its filters, the other way round from other inputs, so a file is checked before anything moves it.

**Take the file from the uploads.** Mezzio and laminas-mvc keep posted fields and uploaded files apart. `setSubmission()` joins them, replacing whatever was posted as `avatar`, so text in the request can never stand in for a file.

**The value differs.** Mezzio gives you a PSR-7 `UploadedFileInterface`. laminas-mvc gives you the array PHP builds in `$_FILES`. The form and its rules are the same.

**Name the upload check yourself.** `FileInput` adds `UploadFile` when you leave it out, with messages that mention `php.ini`. Listing it first lets you say what to do instead.

**Read the contents.** The file name and the type sent by the browser can say anything. `MimeType` looks inside the file. Give it the exact types you accept: `IsImage` also allows formats such as SVG, which can carry scripts.

**Stop at the first failure.** `break_chain_on_failure` means a text file is not also reported as having the wrong size.

**The page helps before anything is sent.** The hint states the rules and is tied to the field with `aria-describedby`. `accept` narrows what the file chooser offers. Neither replaces the validators.

**`multipart/form-data` comes from `prepare()`.** Without it the browser sends only the file's name. `prepareFormPresentation()` calls `prepare()`, so use it before opening the form.

**A file field cannot be refilled.** After any error the person has to choose the file again.

## File size limits

Three limits apply, and the smallest one wins.

| Limit | Set in | When a file is over it |
|---|---|---|
| 1MB | The `Size` validator | The form says so |
| `upload_max_filesize`, 2MB by default | `php.ini` | PHP discards the file and records an error, which `UploadFile` reports |
| `post_max_size`, 8MB by default | `php.ini` | PHP discards **everything**, including the CSRF token |

Without help, the last case looks like an expired form. `setSubmission()` returns `false` when nothing at all arrived, and puts the size message on the field.

PHP also raises a startup warning for that request. With `display_errors` and `display_startup_errors` both on, the warning is printed before the response, and Mezzio fails with "Output has been emitted previously". Keep them off in production. The example applications turn it off when they start.

Your web server may have its own limit, such as `client_max_body_size` in nginx. A request over that never reaches PHP.

## Before you use this for real

- Where the "Store" comment is, save the file under a name you generate, outside the public directory.
- Never use the name sent by the browser as a path.
- Re-encode the image, for example with GD or Imagick. That drops location data and anything hidden after the picture.
- Serve stored files with the correct `Content-Type` and `X-Content-Type-Options: nosniff`.
- Check that the person is signed in, and change only their own photo.
- Limit how often one person can upload.

## Further opportunities

None of these are built or tested here. Add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Move the file while filtering | Input filter | Add the `RenameUpload` filter. With PSR-7 uploads it also needs a stream factory and an uploaded file factory |
| Keep a good file while other fields have errors | Form and storage | Put it in temporary storage, and carry a reference you can verify |
| Show the current photo | Template | Add an image with suitable alternative text above the field |
| Preview and crop | A small script | Keep the plain file field working without it |
| Accept several files | Form | Add the `multiple` attribute. The value becomes a list, and the code that stores it must expect one |
| Scan for malware | Handler | Scan before you store the file |
| Upload large files | Storage service | Send them straight to object storage with a signed address |

## Common mistakes

- Trusting the file name, extension or browser supplied type.
- Using `IsImage` for pictures you will show to other people.
- Forgetting `prepareFormPresentation()`, so the form is not multipart.
- Allowing more in `Size` than `upload_max_filesize` permits.
- Assuming a POST request always has fields.
- Storing uploads where the web server will run them.

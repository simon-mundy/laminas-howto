# Receive the photo

Your page shows a file field, but nothing takes the file yet. In this stage, you'll tell the form what a good photo is, then handle the upload. By the end, your page accepts a photo and turns away anything else, with a message that says why.

## Step 5: Take the file from the uploads

A file needs its own kind of input, `FileInput`. Other inputs run their [filters][filter] and then their [validators][validator]. `FileInput` runs its validators first, so a file is checked before a filter can move or rename it.

Its first validator, `UploadFile`, checks that the file arrived safely. If you leave it out, `FileInput` adds one itself, but that one's messages are written for developers, such as "The uploaded file exceeds the upload_max_filesize directive in php.ini". Listing it first lets you replace them with messages that say what to do. Several problems share a message, because the person can do the same thing about each of them. `break_chain_on_failure` stops the checks at the first failure, so a file that didn't arrive isn't also reported as the wrong type.

The field gains `required`, so the browser asks for a file before sending the form. "Choose an image to upload" covers the times it doesn't.

Mezzio and Laminas MVC keep posted fields and uploaded files apart. So the form gets a method of our own, `setSubmission()`, which takes both. It puts the file into the data as `avatar`, replacing anything posted under that name, so text in a request can never pose as a file. If several files arrive under `avatar`, it gives the form `''`, which is reported as nothing chosen. It always returns `true` for now. Step 9 gives it a reason to return `false`.

What the form receives differs. Mezzio gives it a PSR-7 `UploadedFileInterface` object, and Laminas MVC gives it the array PHP builds in `$_FILES`. The validators accept both, so the form is the same in each.

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="10-12 15-16 21-22 25 27-63 74 84-98"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.2.php"
```

## Step 6: Limit the size and type

Two more validators check the file itself:

- **`Size`** turns away files over 1MB, which it counts as 1,048,576 bytes. Its message is the same as `UploadFile`'s for a file over PHP's own limit, as the person can do the same thing about both.
- **`MimeType`** reads the file's contents to find its type, using PHP's `fileinfo` extension. A file's name, and the type the browser sends, can say anything. We list JPEG, PNG and WebP. `IsImage` would be shorter, but it also allows formats such as SVG, which can carry scripts.

Both stop the checks when they fail too.

Now that the form checks these rules, the field can describe them:

- **The hint** appears under the label. Your `prepareFormPresentation()` helper ties it to the field with `aria-describedby`, so a screen reader reads it along with the label.
- **`accept`** narrows what the file chooser offers, though people can usually still choose another file. It doesn't replace the validators.

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="12-13 24 36 65-88 102-107"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.3.php"
```

Reload `/avatar`, and you'll see "JPEG, PNG or WebP, up to 1MB." under the label.

## Step 7: Check the dimensions

`ImageSize` reads the width and height from the image. It turns away anything under 100 pixels or over 4000 on either side. A tiny photo looks blurred when shown larger, and a huge one takes a lot of memory to process. These limits are our own judgement. Its messages fill in the limits themselves, so `%minwidth%` becomes 100.

It's the last check, so it needs no `break_chain_on_failure`. The hint grows to mention the new rule.

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="12 90-106 120-123"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.4.php"
```

## Step 8: Handle the upload

The [handler][handler] or [controller][controller] now gives the posted fields and uploaded files to `setSubmission()`, then checks the form. When the photo is valid, a comment marks where to store it. A [flash message][flash-message] reports its size, read from the object in Mezzio and from the array in Laminas MVC. Then it redirects back to `/avatar`, so reloading the page doesn't send the file again.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/AvatarHandler.php" hl_lines="10 20 41-53"
    --8<-- "examples/forms/steps/07-avatar-upload/mezzio/AvatarHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/AvatarController.php" hl_lines="10-11 14 24 29-30 34-48"
    --8<-- "examples/forms/steps/07-avatar-upload/mvc/AvatarController.2.php"
    ```

Try it: upload a JPEG, PNG or WebP photo between 100 and 4000 pixels on each side, and you'll see "Received your new photo:" followed by its size in bytes. Then rename a text file to `photo.png`, and upload that. "Choose a JPEG, PNG or WebP image" appears, and the field is empty again. Browsers never let a page fill in a file field, so after any error, people have to choose the file again.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[filter]: ../../glossary.md#filter "A rule that tidies a value before it’s checked, such as trimming spaces."
[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

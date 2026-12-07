# Polish

Before calling it done, we'll explain the one problem your form can't yet put into words, then look at what's left to do before real people use it.

## Step 9: Explain a request that's too large

Three limits apply to an upload, and the smallest one wins:

| Limit | Set in | When a file is over it |
|---|---|---|
| 1MB | The `Size` validator | The form says so |
| `upload_max_filesize`, 2MB by default | `php.ini` | PHP throws the file away and records why, and `UploadFile` reports it |
| `post_max_size`, 8MB by default | `php.ini` | PHP throws away the whole request, fields and all |

The last one is the problem. No fields arrive, so there's no [CSRF][csrf] token either. Upload a 9MB file, and the form says "This form has expired. Please submit it again." and "Choose an image to upload". Neither message helps.

A form always sends at least its CSRF token. So when no fields and no files arrive at all, `setSubmission()` can tell that PHP threw the request away. It puts "The image must be 1MB or smaller" on the field, and returns `false`, so the form isn't checked.

```php title="shared/src/Avatar/AvatarForm.php" hl_lines="141 145-150"
--8<-- "examples/forms/steps/07-avatar-upload/shared/AvatarForm.5.php"
```

Try it: upload a file over 8MB, and "The image must be 1MB or smaller" is the only message.

PHP also writes a warning when it throws a request away, starting "PHP Request Startup: POST Content-Length of". If `display_startup_errors` is on, the warning is printed before your page. Laminas MVC shows it above the form. Mezzio fails with "Output has been emitted previously; cannot emit response", because something was already printed. Keep it off, as the production `php.ini` does.

Your web server may have a limit of its own. nginx's `client_max_body_size` is 1MB by default, so it turns away a 1MB photo with the rest of the form. A request over that limit never reaches PHP.

## Before you use this for real

Your form receives a photo, but a real one has more to do. The "Store $data['avatar'] here" comment in the [handler][handler] and [controller][controller] marks where most of it goes.

- **Save the file under a name you generate,** outside the public directory. Never use the name the browser sent as part of a path.
- **Re-encode the image,** for example with GD or Imagick. That drops location data, and anything hidden after the picture.
- **Serve stored photos with their `Content-Type`,** and `X-Content-Type-Options: nosniff`.
- **Check the person is signed in,** and change only their own photo.
- **Limit how often one person can upload.**

## Make it look right

Your form works, but you'll probably want it to look at home on your site. [Styling forms](../styling.md) walks through the stylesheet behind this example, including the `hint` class.

## Common mistakes

If something isn't behaving, it's worth checking for these:

- **"Choose an image to upload" even though a file was chosen:** the form isn't `multipart/form-data`, so the browser sent only the file's name. Call `prepareFormPresentation()` before opening the form, as in [step 2](build.md#step-2-write-a-template).
- **"The uploaded file exceeds the upload_max_filesize directive in php.ini":** `UploadFile` isn't the first validator, so `FileInput` added its own. List it first, as in [step 5](receive.md#step-5-take-the-file-from-the-uploads).
- **An SVG file is accepted:** the form uses `IsImage`. Use `MimeType` with the types you accept, as in [step 6](receive.md#step-6-limit-the-size-and-type).
- **A file within your `Size` limit is turned away as too large:** `upload_max_filesize` is lower. Raise it, and keep `post_max_size` above it.
- **"This form has expired" after uploading a large file:** the request was over `post_max_size`. Check for an empty request, as in step 9.
- **"Output has been emitted previously; cannot emit response" after a large upload:** `display_startup_errors` is on. Turn it off.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[csrf]: ../../glossary.md#csrf "Cross-site request forgery: another website making a visitor’s browser submit your form without them meaning to. A hidden value, checked on arrival, prevents it."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

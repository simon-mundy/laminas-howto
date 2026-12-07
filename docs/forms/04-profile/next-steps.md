# Next steps

A profile page holds details people care about, and that others might like to change. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Group related fields | A fieldset class with its own hydrator | Useful when an address or a similar group appears on several forms |
| Use richer types | Hydrator strategies | Convert dates, enums and value objects on the way in and out |
| Detect conflicting edits | Form and storage | Add a version field, and refuse to overwrite a newer record |
| Record what changed | [Handler][handler] or [controller][controller] | Keep a copy of the profile before binding, and compare it after a successful check |
| Load countries from data | Form [factory][factory] | Set the list's `value_options` from your own source |
| Check that a website exists | A background job | Fetching addresses while handling the request is slow, and can be abused to reach your internal network |
| Add a picture | A file field | Uploads need their own care, which [Photo upload](../07-avatar-upload/index.md) covers |

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."

# Fill it from the profile

Your form appears, but it starts empty, and what people send goes nowhere. Here you'll connect it to the profile, so that it opens with the person's details and receives their changes.

## Step 6: Fill the form from the profile

A form and a `Profile` hold the same details in different shapes: the form has fields, and the profile has properties. Something has to copy values between them, in both directions. That's the [hydrator][hydrator] you chose in step 1. `ReflectionHydrator` matches each field to the property with the same name, and reads or writes it directly.

`bind()` connects the form to an object, and does two things with it:

- Straight away, it reads the object through the hydrator and fills in the fields, so the form opens with the person's current details.
- Later, after `setData()`, a successful `isValid()` writes the filtered values back into the object, and `getData()` returns that same object, now changed. If any check fails, the object is left alone, and the form shows what was typed so it can be corrected.

So the order matters: bind first, then set the data. Binding afterwards would refill the fields from the object, and a failed submission would show the old details instead of what was typed.

Only the form's own fields reach the object. A request that adds `role=administrator` changes nothing, because the form has no `role` field. The hydrator also skips values with no matching property, such as `csrf` and `save`. A property with no field keeps its value.

There are other hydrators in laminas-hydrator. `ClassMethodsHydrator` calls getter and setter methods, which `Profile` doesn't have. `ObjectPropertyHydrator` works with public properties too, but it creates a new property for any value that has none, such as `csrf`, and PHP has deprecated that. `ReflectionHydrator` only writes properties that exist.

In your [handler][handler] or [controller][controller], the profile provider from step 3 is now used. We fetch the current profile and bind it as soon as the form has its guard. Once the submission is valid, `getData()` returns the updated profile, ready to save where the "Save $profile here" comment is. The confirmation now uses the new name, to show that the profile really did change.

=== "Mezzio"

    ```php title="mezzio/src/App/Handler/ProfileHandler.php" hl_lines="8 10 29 42-43 51-54"
    --8<-- "examples/forms/steps/04-profile/mezzio/ProfileHandler.2.php"
    ```

=== "Laminas MVC"

    ```php title="mvc/module/Application/src/Controller/ProfileController.php" hl_lines="8 10 24 31-32 45-48"
    --8<-- "examples/forms/steps/04-profile/mvc/ProfileController.2.php"
    ```

Reload `/profile`, and the form opens with Sam Taylor's name and email address. Change the name to `Samantha Taylor` and save. You'll see "Saved the profile for Samantha Taylor.", though the form shows Sam Taylor again, because the stand-in forgets. Now replace the name with three spaces and save. "Enter your name" appears, and the profile is left as it was.

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[hydrator]: ../../glossary.md#hydrator "An object that copies values between an array, such as a form’s data, and an object’s properties, in both directions."

# Next steps

An order form can grow in many directions, depending on what your orders hold. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Add lines without reloading | A small script | Set `should_create_template` on the collection, and copy the template it writes. Keep the buttons for when the script doesn't run |
| Show a running total | A small script | Update it as people type, and announce it politely. The server's total is still the real one |
| Let people undo a removal | Form and template | Mark the line as removed instead of dropping it |
| Reorder lines | Fieldset | Add a position field, or "Move up" buttons |
| Choose products | Fieldset | Replace the description with a select, filled by a [factory][factory] |
| Forgive blank lines | `SubmittedLines` | Drop lines where nothing was typed, rather than asking for them to be filled in |
| Handle currencies | `Line` | Use a money library, and store cents with a currency code |

[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."

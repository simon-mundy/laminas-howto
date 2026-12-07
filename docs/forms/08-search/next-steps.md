# Next steps

A search can grow in many directions, depending on how many products you have and how people look for them. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Page through results | Handler and template | Add `laminas-paginator`. Keep the filters in each page's link, mark the current page with `aria-current`, and start at page one after a new search |
| Take categories from your storage | Form | Give the form a [factory][factory] that fetches them, as the profile form's does in [step 11](../04-profile/polish.md#step-11-give-the-form-the-lookup), and use them for `value_options` and the check |
| Remove one filter at a time | Template | Show each active filter as a link to the same search without it |
| Suggest names while typing | A small script | Follow the WAI-ARIA combobox pattern, and keep the Search button |
| Update results in place | A small script | Replace the results, update the address, and announce the new count. Keep the page working without the script |
| Help search engines | Layout | Decide which result pages should be indexed, and add `noindex` to the rest |

[factory]: ../../glossary.md#factory "A small class that creates another object, fetching everything it needs and passing it in."

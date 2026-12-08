# Next steps

Most sites have more than one page to protect, and more than one kind of visitor. Here are some ways to take your guard further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Protect every page by default | The guard | Guard every route, and mark the public ones, such as the home and sign-in pages, instead. A page you forget is then closed, not open |
| Say why they must sign in | The guard | Add a short [flash message][flash-message] before redirecting, such as "Sign in to see your account." |
| Roles and permissions | After the guard | Decide what each person may do with `mezzio-authorization` in Mezzio, or with `laminas-permissions-rbac` or `laminas-permissions-acl` in either framework |
| Answer API requests differently | The guard | Send status 401 instead of a redirect when the request asks for JSON |
| Show account links when signed in | Layout | Ask who is signed in there, and show "Your account" and "Sign out" instead of "Sign in" |

[flash-message]: ../../glossary.md#flash-message "A short message kept just long enough to appear on the next page, such as a confirmation after a redirect."

# Next steps

A contact form on a real website usually attracts some attention you didn't ask for. Here are some ways to take yours further. None of them are built or tested here, so add the ones your site needs.

| Opportunity | Where | How |
|---|---|---|
| Limit how often someone can send | [Middleware][middleware] (Mezzio), a dispatch listener (Laminas MVC) or your web server | Count submissions per IP address over a time window, and answer with status 429 when it is exceeded |
| Block or allow addresses | Middleware, listener or firewall | Behind a proxy, trust `X-Forwarded-For` only when your own proxy set it |
| Catch simple bots | Form | Add a "honeypot" field that must stay empty. Hide it from everyone, including assistive technology and the Tab key |
| Add a challenge service | A custom element and [validator][validator] | Verify the response on the server. Prefer a service that asks people to solve no puzzle |
| Filter spam | [Input filter][input-filter] | Add another validator to `message`, for example one that rejects many links |
| Send mail in the background | Where the "Send the message here" comment is | Put a job on a queue, so a slow mail server doesn't slow the page |
| Keep a record | [Handler][handler] or [controller][controller] | Save the filtered data, and decide how long you keep it |
| Fill in known details | Before the form is rendered | Call `setData()` with the name and email of a signed-in visitor |

[controller]: ../../glossary.md#controller "In Laminas MVC, a class that groups actions. Each action responds to a request, usually by preparing what a page needs."
[handler]: ../../glossary.md#handler "In Mezzio, a class that takes a request and returns a response."
[input-filter]: ../../glossary.md#input-filter "The description of the data a form accepts: which fields are required, and their filters and validators."
[middleware]: ../../glossary.md#middleware "Code that sits between the request and your handler, doing a shared job such as starting a session before passing the request on."
[validator]: ../../glossary.md#validator "A check that decides whether a value is acceptable, and explains why if it isn’t."

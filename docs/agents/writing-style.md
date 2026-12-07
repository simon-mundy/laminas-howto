# Writing style

How the tutorial pages are written. Follow these when writing or revising a page in `docs/`.

These rules come from reviewing pages together. Chapter 1 of Forms is the framework for the others.

## Reviewing together

- Show proposed wording and wait for approval before editing a page.
- Don't run the code tests while the writing is still being refined. Checking and building the docs is fine. `bin/check` must still pass before a change is committed, unless the person reviewing says not to wait for it.

## Every tutorial answers Why, What, How and When

| Question | What it covers |
|---|---|
| **Why** | The reason to build this. It goes under an "Objectives" heading, directly after the tutorial's name, as an introductory paragraph or two, with supporting bullet points if needed |
| **What** | The subject matter: what the reader is building and what each part of it is |
| **How** | The subject matter: how each part is built and made to work |
| **When** | The order in which the What and How are presented |

## Pages

Split a tutorial into pages when it has more than one stage that ends in something working. Chapter 1 of Forms is the model, in `docs/forms/01-contact/`:

| Page | Contains |
|---|---|
| Overview (`index.md`) | Objectives, demo links, Before you begin |
| One page for each stage | Its steps, ending with something the reader can see |
| Polish | The final steps, Before you use this for real (work that must be done before real people use it, where there is any), Make it look right, Common mistakes |
| Next steps | Ideas for taking it further |

- Open each stage page by saying where the reader is and what they'll have by the end.
- Number steps straight through the pages, and make a mention of a step on another page a link to it.
- Link glossary terms afresh on each page.

## Objectives

- Open with a real situation: what the reader is building, and what kind of site would need it. "For this exercise, you will create…" is a natural way in.
- Then say what the reader wants from it, in everyday terms, and how little or how much to expect of it.
- Keep technical words such as "filter", "validate" and "render" for the steps.
- Where the code leaves a task to the reader's application, such as storing or sending, say so.

## Links to a running demo

Keep them out of the copy, in an untitled info panel below the objectives:

```markdown
!!! info ""

    See it in action with [Mezzio](https://mezzio.practical-code.dev/contact) or [Laminas MVC](https://mvc.practical-code.dev/contact).
```

## Prerequisites

Put them under a "Before you begin" main heading, level with "Objectives", as a bulleted list. Do not fold them into a sentence.

- Start every bullet point with a capital letter, here and everywhere else, even when it completes a lead-in sentence.
- Name chapter 0 by what it does for the reader: "Have completed your [component setup](00-setup.md)", not "chapter 0".

## Voice

- Write warmly, in full sentences. Use "you" for what the reader wants or does, and "we" for the path we follow together.
- Contractions such as "you'll" and "we'll" are welcome.
- To say an approach takes less work, write "the quickest way", not "the easiest way".
- Words such as "simply" set modest expectations of what the thing being built will do. Never use them to suggest a step is easy.

## Names

- Say "device" rather than "phone" where it makes sense, because tablets and other devices behave the same way.
- Write ordinary terms in lower case: "view helper", "step 9". Give method names code formatting with brackets: `formRow()`.
- Write "Laminas MVC" for the framework, in sentences and tab labels. Keep `laminas-mvc` for the package, directory or command, in code formatting.

## Listings

- Leave out notes meant only for our tools, such as `@api`. `bin/listing_filter.py` removes the tags it lists as the site is built. Notes that tell a reader about types, such as `@return`, stay.

## Glossary

Terms a reader may not know are listed in `docs/glossary.md`.

- Still explain a new term in passing. The glossary is extra help, not a replacement.
- Link only the first mention of a term on each page, in the text rather than a heading, with a reference link at the foot of the page whose title repeats the definition: `[factory]: ../../glossary.md#factory "..."`, with the path matching the page's depth.
- Write each definition in one or two plain sentences.

## Explaining decisions

A reader should finish a step knowing why, not only what to type.

- When a term such as "factory" first appears, say what it is and what it does, even if a prerequisite page covers it.
- Set something up before using it. No step or listing relies on something a later step adds, including attributes and hints that promise a check.
- Explain each limit, filter, validator and option where it first appears. If a number is a judgement call, say so, and say what changing it would cost.
- Explain each new method, and the shape of each new array, where it first appears.
- Give the big picture before the code that depends on it, and keep each step to one main idea.
- Head a step with its main lesson, not a side detail such as message wording.
- Handle what a real site receives, including careless and hostile input, in the code. Say what each guard doesn't stop.
- Don't damage honest input to block bad input. Reject it and say why.

## Steps

- Say why a helper or class is chosen, including what it does for the reader.
- When an early version is basic, say so, and say which step improves it.
- Check every claim about what code does against the code or the library.

- Introduce an approach by saying there are others, and why this one was chosen.
- Send readers to the library's documentation for the full list of types and options, not into the page. Link only to pages that exist, named as they are.

- When behaviour comes from our own code, such as a base class, say so. Never let a reader think the library does it.

- Never show code without text. Say before it where we are, what the application needs next and why.
- When a section is only for understanding, say so, and offer a way past it.
- When a step repeats an earlier tutorial, say what's the same, point out what differs and don't explain it all again.
- Describe only what the code at this step does. When more follows, say which steps add it.
- Say "as explained in" only when that page does explain it.

- After wiring something up, say what the reader will see when they try it, including what doesn't work yet.
- Include every instruction a reader needs for the page to work.
- Show every change the reader makes as code, for their own application rather than this repository, containing only what exists at that point.

- Open a step with the real problem it solves, then name the code that solves it.
- Prefer plain headings that say what the reader is doing: "Tidy and check the input", not "Trim and require".

- When suggesting something to try, say exactly what to type in each field, and what to check if it doesn't work. Make sure it works in a real browser: built-in checks can stop a submission before it reaches the server.

## After the steps

- A tutorial is about the reader's own application. Anything about working on this repository, such as running its tests, goes on the topic's overview page.
- Don't add a wrap-up that repeats the steps. Explain how the parts fit together before the reader needs it.
- Under "Common mistakes", quote what the reader will actually see, such as the error message, and say what to do instead.

## Example

> For this exercise, you will create a straightforward contact form, as you might for an uncomplicated website. You simply want to record a name, email address and short message, to store and/or send to a nominated contact address. Storing and sending depend on your application, so the code marks where they go.

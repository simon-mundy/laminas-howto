"""Leave notes meant only for our tools out of the PHP listings on the site.

This is a Python-Markdown extension. bin/check-steps.py also uses visible_lines(),
so highlighted line numbers match what readers see.
"""

import re

TOOL_TAGS = ("api", "mago-expect", "mago-ignore")

tool_tag = rf"@(?:{'|'.join(TOOL_TAGS)})(?![\w-])"
single_line = re.compile(rf"^\s*/\*\*\s*{tool_tag}.*\*/\s*$")
tag_line = re.compile(rf"^\s*\*\s*{tool_tag}")
opening_fence = re.compile(r"^(?P<indent>[ \t]*)(?P<fence>`{3,})php")


def visible_docblock(block):
    kept = [line for line in block[1:-1] if not tag_line.match(line)]
    if len(kept) == len(block) - 2:
        return block
    body = []
    for line in kept:
        if line.strip() == "*" and (not body or body[-1].strip() == "*"):
            continue
        body.append(line)
    if body and body[-1].strip() == "*":
        body.pop()
    return [block[0], *body, block[-1]] if body else []


def visible_lines(lines):
    result, block = [], []
    for line in lines:
        if block:
            block.append(line)
            if "*/" in line:
                result += visible_docblock(block)
                block = []
        elif line.strip() == "/**":
            block = [line]
        elif not single_line.match(line):
            result.append(line)
    return result + block


def visible_listings(lines):
    result, code, closing = [], [], None
    for line in lines:
        if closing is None:
            result.append(line)
            opened = opening_fence.match(line)
            if opened:
                closing = opened["indent"] + opened["fence"]
        elif line.rstrip() == closing:
            result += [*visible_lines(code), line]
            code, closing = [], None
        else:
            code.append(line)
    return result + code


def makeExtension(**kwargs):
    from markdown import Extension
    from markdown.preprocessors import Preprocessor

    class ListingPreprocessor(Preprocessor):
        def run(self, lines):
            return visible_listings(lines)

    class ListingExtension(Extension):
        def extendMarkdown(self, md):
            after_snippets_before_fences = 31
            md.preprocessors.register(ListingPreprocessor(md), "listing_filter", after_snippets_before_fences)

    return ListingExtension(**kwargs)

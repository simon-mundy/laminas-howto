"""Fail when a PHP or template listing in the docs is not pulled from a tested file."""

import pathlib
import re
import sys

root = pathlib.Path(__file__).resolve().parent.parent
fence = re.compile(r"^([ \t]*)```(?:php|scss|css)[^\n]*\n(.*?)^\1```", re.M | re.S)
include = re.compile(r'^--8<-- "(examples/[^"]+)"$')
failures = []

for page in sorted((root / "docs").rglob("*.md")):
    if page.relative_to(root / "docs").parts[0] in ("agents", "adr"):
        continue
    for match in fence.finditer(page.read_text()):
        for line in filter(None, (line.strip() for line in match.group(2).splitlines())):
            found = include.match(line)
            if found is None or not (root / found.group(1)).is_file():
                failures.append(f"{page.relative_to(root)}: {line}")

if failures:
    print("Listings that are not included from a file under examples/:", *failures, sep="\n  ")
    sys.exit(1)

print("All PHP, SCSS and CSS listings come from files under examples/.")

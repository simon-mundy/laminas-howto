"""Check the tutorial's step files, and the highlighting of changed lines in the docs.

Run with --fix to rewrite the highlighting after editing a step.
"""

import difflib
import pathlib
import re
import subprocess
import sys

root = pathlib.Path(__file__).resolve().parent.parent
sys.dont_write_bytecode = True
sys.path.insert(0, str(root / "bin"))

from listing_filter import visible_lines

fix = "--fix" in sys.argv
step_name = re.compile(r"^([\w.-]+?)\.(\d+)\.(php|phtml)$")
fence = re.compile(
    r'^(?P<indent>[ \t]*)```(?P<language>php(?:\+html)?)(?P<attributes>[^\n]*)\n(?P=indent)--8<-- "(?P<file>examples/\w+/steps/[^"]+)"$',
    re.M,
)
failures = []


def tested_file(topic, app, name):
    matches = [
        path
        for path in (root / "examples" / topic / app).rglob(name)
        if "vendor" not in path.parts
    ]
    return matches[0] if len(matches) == 1 else None


series = {}
for path in (root / "examples").glob("*/steps/*/*/*.ph*"):
    topic, _, chapter, app, filename = path.relative_to(root / "examples").parts
    found = step_name.match(filename)
    if found is None:
        failures.append(f"{path.relative_to(root)}: name it Name.number.php or Name.number.phtml")
        continue
    series.setdefault((topic, app, f"{found.group(1)}.{found.group(3)}"), []).append((chapter, int(found.group(2)), path))

previous = {}
for (topic, app, name), steps in sorted(series.items()):
    ordered = [path for *_, path in sorted(steps)]
    previous.update(zip(ordered[1:], ordered))
    for path in ordered:
        if subprocess.run(["php", "-n", "-l", str(path)], capture_output=True).returncode:
            failures.append(f"{path.relative_to(root)}: PHP syntax error")
    final = tested_file(topic, app, name)
    if final is None or final.read_text() != ordered[-1].read_text():
        failures.append(f"{ordered[-1].relative_to(root)}: the last step differs from the tested {name}")


def changed_lines(path):
    if path not in previous:
        return ""
    before, after = (visible_lines(file.read_text().splitlines()) for file in (previous[path], path))
    ranges = []
    for tag, _, _, start, end in difflib.SequenceMatcher(None, before, after, autojunk=False).get_opcodes():
        lines = [number for number in range(start + 1, end + 1) if after[number - 1].strip()]
        if tag != "equal" and lines:
            ranges.append(str(lines[0]) if len(lines) == 1 else f"{lines[0]}-{lines[-1]}")
    return " ".join(ranges)


def highlighted(match):
    attributes = re.sub(r' hl_lines="[^"]*"', "", match["attributes"])
    lines = changed_lines(root / match["file"])
    if lines:
        attributes += f' hl_lines="{lines}"'
    return f'{match["indent"]}```{match["language"]}{attributes}\n{match["indent"]}--8<-- "{match["file"]}"'


for page in sorted((root / "docs").rglob("*.md")):
    text = page.read_text()
    updated = fence.sub(highlighted, text)
    if updated == text:
        continue
    if fix:
        page.write_text(updated)
    else:
        failures.append(f"{page.relative_to(root)}: highlighting is out of date, run bin/check-steps.py --fix")

if failures:
    print("Tutorial steps:", *failures, sep="\n  ")
    sys.exit(1)

print("Tutorial steps parse, end at the tested code and are highlighted.")

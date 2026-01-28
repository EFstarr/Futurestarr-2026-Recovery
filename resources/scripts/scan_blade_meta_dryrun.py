#!/usr/bin/env python3
"""
Dry-run scanner for Blade $page['props']['meta'][...] usages.

- Recursively scans resources/views for *.blade.php files.
- Finds occurrences of $page['props']['meta'][...]['...']...
- Prints file, line number, snippet, matched expression, whether it's already near data_get(...)
- Prints a suggested replacement using data_get($page ?? [], 'props.meta....', default)

This script does NOT modify files.
"""
import re
import sys
from pathlib import Path

ROOT = Path.cwd()
VIEWS_DIR = ROOT / "resources" / "views"

if not VIEWS_DIR.exists():
    print(f"Views folder not found: {VIEWS_DIR}", file=sys.stderr)
    sys.exit(1)

# Main regex: $page['props']['meta'][ 'key' ] [ 'key2' ] ...
MAIN_RE = re.compile(
    r"""\$page\s*\[\s*(['"])props\1\s*\]\s*\[\s*(['"])meta\2\s*\]((?:\s*\[\s*(['"])([^'"]+)\4\s*\])*)""",
    re.S,
)
# Extract bracket keys like ['title']
BRACK_RE = re.compile(r"\[\s*(['\"])([^'\"]+)\1\s*\]")

total = 0
for path in VIEWS_DIR.rglob("*.blade.php"):
    try:
        text = path.read_text(encoding="utf-8", errors="replace")
    except Exception as e:
        print(f"Could not read {path}: {e}", file=sys.stderr)
        continue

    for m in MAIN_RE.finditer(text):
        total += 1
        start = m.start()
        matched = m.group(0)
        bracket_seq = m.group(3) or ""
        key_matches = BRACK_RE.findall(bracket_seq)
        keys = [km[1] for km in key_matches]

        if keys:
            path_str = "props.meta." + ".".join(keys)
            last = keys[-1].lower()
        else:
            path_str = "props.meta"
            last = ""

        if last == "title":
            default = "config('app.name')"
        else:
            default = "''"

        suggested = f"data_get($page ?? [], '{path_str}', {default})"

        # Check nearby text for data_get presence (guard)
        lookback = 120
        start_idx = max(0, start - lookback)
        prefix = text[start_idx:start]
        already_wrapped = "data_get(" in prefix

        # Determine line number and snippet
        line_no = text.count("\n", 0, start) + 1
        lines = text.splitlines()
        line = lines[line_no - 1].strip() if 0 <= line_no - 1 < len(lines) else matched

        print(f"File: {path}")
        print(f"Line: {line_no}")
        print(f"Line snippet: {line}")
        print(f"Matched: {matched}")
        if already_wrapped:
            print("State: appears to already be inside data_get(...) nearby. (suggestion suppressed)")
        else:
            print(f"Suggested replacement: {suggested}")
        print("-" * 80)

if total == 0:
    print("No $page['props']['meta'] occurrences found.")
else:
    print(f"Scan complete. Total matches found: {total}")
    print("Recommended next steps:")
    print(" - Review matches above and edit files (or run a safe applicator after manual review).")
    print(" - After applying changes, run: php artisan view:clear && php artisan optimize:clear")

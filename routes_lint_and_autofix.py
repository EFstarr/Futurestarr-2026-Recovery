#!/usr/bin/env python3
import os
import re

ROUTES_DIR = './routes'
DUPLICATE_NAMES = {}
UNMATCHED_BRACES = []
AUTOFIX_LOG = []

def scan_routes():
    for root, dirs, files in os.walk(ROUTES_DIR):
        for file in files:
            if file.endswith('.php'):
                path = os.path.join(root, file)
                check_and_fix_file(path)

def check_and_fix_file(filepath):
    global DUPLICATE_NAMES, UNMATCHED_BRACES, AUTOFIX_LOG
    try:
        with open(filepath, 'r', encoding='utf-8') as f:
            lines = f.readlines()

        route_names = {}
        brace_count = 0
        modified = False

        for i, line in enumerate(lines):
            brace_count += line.count('{') - line.count('}')
            match = re.search(r"->name\(['\"](.+?)['\"]\)", line)
            if match:
                name = match.group(1)
                if name in route_names:
                    # Auto-rename duplicate route name
                    new_name = f"{name}.legacy"
                    lines[i] = line.replace(f"'{name}'", f"'{new_name}'").replace(f'"{name}"', f'"{new_name}"')
                    AUTOFIX_LOG.append(f"[FIXED] {filepath}, line {i+1} – Renamed duplicate '{name}' to '{new_name}'")
                    modified = True
                else:
                    route_names[name] = i + 1

        if brace_count != 0:
            UNMATCHED_BRACES.append((filepath, brace_count))

        if modified:
            with open(filepath, 'w', encoding='utf-8') as f:
                f.writelines(lines)

    except Exception as e:
        print(f"Error reading {filepath}: {e}")

def report():
    print("\n✅ Route Auto-Fix Complete.")

    if AUTOFIX_LOG:
        print("\n🔧 Changes Applied:")
        for entry in AUTOFIX_LOG:
            print(entry)
    else:
        print("✔️ No duplicate route names found.")

    print("\n🧱 Unmatched Braces Check:")
    if not UNMATCHED_BRACES:
        print("✔️ All route files have matching braces.")
    else:
        for file, count in UNMATCHED_BRACES:
            print(f"❌ {file} has unmatched brace count: {count}")

if __name__ == "__main__":
    scan_routes()
    report()

import os
import re

def run():
    print("🔍 Running SEO Audit: Checking for missing meta tags, titles, and h1s in Blade views...")

    base_path = "./resources/views"
    issues_found = []

    for root, _, files in os.walk(base_path):
        for file in files:
            if file.endswith(".blade.php"):
                full_path = os.path.join(root, file)
                with open(full_path, "r", encoding="utf-8", errors="ignore") as f:
                    content = f.read()

                if "<title>" not in content:
                    issues_found.append((full_path, "Missing <title>"))
                if '<meta name="description"' not in content:
                    issues_found.append((full_path, "Missing meta description"))
                if "<h1>" not in content and "<h1 " not in content:
                    issues_found.append((full_path, "Missing <h1>"))

    if issues_found:
        print("❗ SEO issues found:")
        for file, issue in issues_found:
            print(f" - {issue} in {file}")
    else:
        print("✅ All scanned Blade files passed SEO checks.")

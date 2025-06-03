# modules/seo_autofill.py
import os
from bs4 import BeautifulSoup
from dotenv import load_dotenv

load_dotenv()

ROOT_DIR = os.getenv("APP_PATH", ".")
VIEW_DIR = os.path.join(ROOT_DIR, "resources", "views")

missing = []

def is_blade_file(file):
    return file.endswith(".blade.php")

def scan_for_missing_meta():
    for subdir, _, files in os.walk(VIEW_DIR):
        for file in files:
            if is_blade_file(file):
                full_path = os.path.join(subdir, file)
                with open(full_path, encoding="utf-8") as f:
                    content = f.read()
                    soup = BeautifulSoup(content, "html.parser")

                    errors = []
                    if not soup.find("title"):
                        errors.append("Missing <title>")
                    if not soup.find("meta", {"name": "description"}):
                        errors.append("Missing meta description")
                    if not soup.find("h1"):
                        errors.append("Missing <h1>")

                    if errors:
                        rel_path = full_path.replace(ROOT_DIR + os.sep, "")
                        missing.append((rel_path, errors))

def report():
    print("\n📋 SEO Autofill Report")
    if not missing:
        print("✅ All views have required <title>, <meta>, and <h1>.")
        return

    for path, issues in missing:
        print(f"❗ {path}")
        for err in issues:
            print(f"  - {err}")

if __name__ == "__main__":
    print("🔁 Running module: seo_autofill...")
    scan_for_missing_meta()
    report()

"""Module: blade_cleaner"""

import os
import re

def run():
    print("🧼 Scanning Blade templates for inline <style> or <script> blocks...")
    base_path = "./resources/views"
    issues = []

    for root, _, files in os.walk(base_path):
        for file in files:
            if file.endswith(".blade.php"):
                full_path = os.path.join(root, file)
                with open(full_path, "r", encoding="utf-8", errors="ignore") as f:
                    content = f.read()
                    if "<style>" in content or "<script>" in content:
                        issues.append(full_path)

    if issues:
        for i in issues:
            print(f"❗ Inline <style> or <script> found: {i}")
    else:
        print("✅ No AMP-violating inline styles or scripts found.")

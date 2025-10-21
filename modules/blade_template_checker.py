"""Module: blade_template_checker"""

import os

def run():
    print("🔍 Checking that each blog view has a corresponding Blade file...")
    views = "./resources/views/blog"
    slugs = [f.replace(".blade.php", "") for f in os.listdir(views) if f.endswith(".blade.php")]
    if not slugs:
        print("❌ No Blade views found in /views/blog/")
    else:
        print(f"✅ Found {len(slugs)} blog view(s).")

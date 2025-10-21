"""Module: sitemap_check"""

import os

def run():
    print("🔍 Checking sitemap.xml existence and basic structure...")
    path = "./public/sitemap.xml"
    if not os.path.exists(path):
        print("❌ sitemap.xml not found in /public/")
        return
    with open(path, "r", encoding="utf-8") as f:
        content = f.read()
        if "<urlset" in content and "</urlset>" in content:
            print("✅ sitemap.xml appears well-formed.")
        else:
            print("❗ sitemap.xml found but may be malformed.")

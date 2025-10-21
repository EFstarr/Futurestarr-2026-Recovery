"""Module: public_path_sync"""

def run():
    print("🔁 Verifying public directory contains index.php and core assets...")
    import os
    path = "./public"
    required = ["index.php", "sitemap.xml"]
    missing = [f for f in required if not os.path.exists(os.path.join(path, f))]

    if missing:
        print(f"❌ Missing critical public files: {', '.join(missing)}")
    else:
        print("✅ Public directory is complete.")

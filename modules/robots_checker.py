"""Module: robots_checker"""

def run():
    print("🔍 Checking robots.txt...")
    path = "./public/robots.txt"
    try:
        with open(path, "r") as f:
            lines = f.readlines()
            if any("Disallow: /" in line for line in lines if not line.strip().startswith("#")):
                print("⚠️ Warning: robots.txt disallows all crawling. Consider revising.")
            else:
                print("✅ robots.txt allows crawling or is clean.")
    except FileNotFoundError:
        print("❌ robots.txt not found in /public/")

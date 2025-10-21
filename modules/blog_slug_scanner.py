"""Module: blog_slug_scanner"""

def run():
    print("🔍 Scanning blog slugs from routes/blogs/routes.php...")
    try:
        with open("./routes/blogs/routes.php", "r", encoding="utf-8") as f:
            content = f.read()
            count = content.count("Route::get('/blog/")
            print(f"✅ Found {count} blog route(s).")
    except FileNotFoundError:
        print("❌ blogs/routes.php not found.")

"""Module: route_fallback_fixer"""

def run():
    print("🔁 Checking if fallback route is defined...")
    try:
        with open("./routes/web.php", "r", encoding="utf-8") as f:
            if "Route::fallback" in f.read():
                print("✅ Fallback route is defined.")
            else:
                print("⚠️ No fallback route found. Consider adding one.")
    except Exception as e:
        print(f"❌ Error reading routes/web.php: {e}")

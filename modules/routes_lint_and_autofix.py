import os

def run():
    print("✅ Running routes_lint_and_autofix module...")

    # Define which files to lint
    route_files = [
        "routes/web.php",
        "routes/api.php",
        "routes/talents/routes.php",
        "routes/blog/routes.php"
        # Add more if needed
    ]

    for route_file in route_files:
        if os.path.exists(route_file):
            print(f"🔍 Checking {route_file} for duplicate route names...")
            detect_and_rename_conflicting_route_names(route_file)
        else:
            print(f"⚠️ File not found: {route_file}")

def detect_and_rename_conflicting_route_names(file_path):
    with open(file_path, "r") as f:
        lines = f.readlines()

    seen_names = set()
    updated_lines = []

    for line in lines:
        if '->name(' in line:
            try:
                # Extract the route name safely
                route_name = line.split('->name(')[1].split(')')[0].strip('\'"')

                if route_name in seen_names:
                    new_name = route_name + ".static"
                    print(f"⚠️ Duplicate route name found: {route_name} → Renamed to {new_name}")
                    line = line.replace(route_name, new_name)
                else:
                    seen_names.add(route_name)
            except IndexError:
                print("⚠️ Could not parse route name from line:", line.strip())

        updated_lines.append(line)

    with open(file_path, "w") as f:
        f.writelines(updated_lines)

if __name__ == "__main__"

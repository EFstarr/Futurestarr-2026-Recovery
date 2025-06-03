def run():
    print("✅ Running routes_lint_and_autofix module... (placeholder logic)")
if route_name in existing_route_names:
    route.name = route_name + ".legacy"
def detect_and_rename_conflicting_route_names(file_path):
    with open(file_path, "r") as f:
        lines = f.readlines()

    seen_names = set()
    updated_lines = []
    for line in lines:
        if '->name(' in line:
            route_name = line.split('->name(')[1].split(')')[0].strip('\'"')
            if route_name in seen_names:
                # Rename the route by appending `.static`
                new_name = route_name + ".static"
                line = line.replace(route_name, new_name)
            else:
                seen_names.add(route_name)
        updated_lines.append(line)

    with open(file_path, "w") as f:
        f.writelines(updated_lines)


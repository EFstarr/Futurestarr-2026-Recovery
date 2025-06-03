import os
import subprocess
import sys
from datetime import datetime

# === CONFIG ===
GIT_BRANCH = "staging"
ALLOWED_BRANCHES = ["staging"]
MODULES_DIR = os.path.dirname(__file__)
PROJECT_ROOT = os.path.abspath(os.path.join(MODULES_DIR, ".."))
MODULES = [
    "blade_cleaner.py",
    "blade_template_checker.py",
    "blog_slug_scanner.py",
    "broken_slug_autofix.py",
    "meta_autofill.py",
    "public_path_sync.py",
    "robots_checker.py",
    "route_fallback_fixer.py",
    "routes_lint_and_autofix.py",
    "seo_audit.py",
    "sitemap_check.py"
]

def run_script(script_path):
    try:
        print(f"🔁 Running {script_path}")
        result = subprocess.run(["python3", script_path], capture_output=True, text=True)
        if result.stdout:
            print(result.stdout)
        if result.stderr:
            print(f"⚠️ Error in {script_path}:\n{result.stderr}")
    except Exception as e:
        print(f"❌ Failed to run {script_path}: {e}")

def run_git_command(cmd, allow_fail=False):
    try:
        subprocess.run(cmd, check=not allow_fail)
    except subprocess.CalledProcessError as e:
        if not allow_fail:
            print(f"❌ Git command failed: {' '.join(cmd)}\n{e}")
            sys.exit(1)

def has_git_changes():
    result = subprocess.run(["git", "status", "--porcelain"], capture_output=True, text=True)
    return bool(result.stdout.strip())

def check_current_branch():
    result = subprocess.run(["git", "rev-parse", "--abbrev-ref", "HEAD"], capture_output=True, text=True)
    branch = result.stdout.strip()
    if branch not in ALLOWED_BRANCHES:
        print(f"🚫 Current branch '{branch}' is not allowed. Only {ALLOWED_BRANCHES} permitted.")
        sys.exit(1)

def main():
    dry_run = "--dry-run" in sys.argv

    print("🚀 Starting GPT AutoDeploy")
    os.chdir(PROJECT_ROOT)

    check_current_branch()

    print("🔄 Syncing with latest remote changes...")
    run_git_command(["git", "pull", "origin", GIT_BRANCH], allow_fail=True)

    for module in MODULES:
        run_script(os.path.join("modules", module))

    if not has_git_changes():
        print("✅ No changes detected. Nothing to commit.")
        return

    if dry_run:
        print("🧪 Dry run enabled. Skipping commit/push.")
        return

    print("📦 Committing and pushing to GitHub...")
    run_git_command(["git", "add", "."], allow_fail=True)
    timestamp = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    run_git_command(["git", "commit", "-m", f"🔁 AutoFix + Deploy [{timestamp}]"], allow_fail=True)
    run_git_command(["git", "push", "origin", GIT_BRANCH])

    print("✅ Push complete.")

if __name__ == "__main__":
    main()

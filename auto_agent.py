#!/usr/bin/env python3
import os
import subprocess
from dotenv import load_dotenv
from openai import OpenAI

load_dotenv()
client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))

# Run modules one by one
def run_module(name, module_path):
    print(f"🔁 Running module: {name}...")
    try:
        module = __import__(f"modules.{module_path}", fromlist=["run"])
        module.run()
    except Exception as e:
        print(f"❌ {name} failed:", e)

module_list = [
    ("routes_lint_and_autofix", "routes_lint_and_autofix"),
    ("seo_audit", "seo_audit"),
    ("sitemap_check", "sitemap_check"),
    ("robots_checker", "robots_checker"),
    ("blade_cleaner", "blade_cleaner"),
    ("meta_autofill", "meta_autofill"),
    ("blog_slug_scanner", "blog_slug_scanner"),
    ("blade_template_checker", "blade_template_checker"),
    ("route_fallback_fixer", "route_fallback_fixer"),
    ("public_path_sync", "public_path_sync"),
    ("broken_slug_autofix", "broken_slug_autofix"),
    ("amp_autopatch", "amp_autopatch")
]

for name, path in module_list:
    run_module(name, path)

# GPT Prompt Utility
def ask_gpt(prompt):
    response = client.chat.completions.create(
        model="gpt-4o",
        messages=[
            {"role": "system", "content": "You are a Laravel full-stack engineer and DevOps assistant that writes production-grade, high-performance PHP/Blade code in a collaborative team with 100+ developers. Your code must be clean, efficient, and deploy-ready."},
            {"role": "user", "content": prompt}
        ]
    )
    return response.choices[0].message.content.strip()

def write_code_to_file(filename, code):
    with open(filename, "w") as f:
        f.write(code)

def commit_and_push(filename, commit_message):
    subprocess.run(["git", "add", filename])
    subprocess.run(["git", "commit", "-m", commit_message])
    subprocess.run(["git", "push", "origin", os.getenv("DEPLOY_BRANCH")])
    subprocess.run(["./deploy_staging.sh"], cwd=os.getcwd(), check=True)

# Auto-AdSense Patch
if __name__ == "__main__":
    prompt = "Patch missing AMP ad rendering using valid <amp-ad> and <head> scripts. Insert into correct Blade AMP templates."
    result = ask_gpt(prompt)
    print("🧠 GPT Response:\n", result)

    output_file = "fixes/adsense_amp_fix.blade.php"
    os.makedirs("fixes", exist_ok=True)
    write_code_to_file(output_file, result)
    commit_and_push(output_file, "🛠 GPT: AdSense AMP fix")

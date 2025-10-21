import os
from bs4 import BeautifulSoup

# Define the base directory containing Blade views
base_dir = './resources/views'

# Placeholder content
default_title = "Placeholder Title"
default_description = "This is a default meta description. Customize it for better SEO."
default_h1 = "Placeholder Heading"

# Walk through .blade.php files and add missing tags
def insert_missing_seo_tags():
    for root, _, files in os.walk(base_dir):
        for file in files:
            if file.endswith('.blade.php'):
                path = os.path.join(root, file)
                with open(path, 'r', encoding='utf-8') as f:
                    content = f.read()

                soup = BeautifulSoup(content, 'html.parser')
                head_modified = False
                body_modified = False

                # Add <title> and <meta> inside <head> if not present
                if '<head' in content:
                    if not soup.title:
                        content = content.replace('<head>', f'<head>\n    <title>{default_title}</title>', 1)
                        head_modified = True
                    if not soup.find('meta', attrs={'name': 'description'}):
                        content = content.replace('<head>', f'<head>\n    <meta name="description" content="{default_description}">', 1)
                        head_modified = True

                # Add <h1> in <body> or top-level if not present
                if '<body' in content and '<h1' not in content:
                    content = content.replace('<body>', f'<body>\n    <h1>{default_h1}</h1>', 1)
                    body_modified = True
                elif '<body' not in content and '<h1' not in content:
                    content = f'<h1>{default_h1}</h1>\n' + content
                    body_modified = True

                if head_modified or body_modified:
                    with open(path, 'w', encoding='utf-8') as f:
                        f.write(content)
                    print(f"✅ Updated: {path}")

insert_missing_seo_tags()

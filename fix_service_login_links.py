from pathlib import Path

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site/services")

for html_file in base.rglob("*.html"):
    content = html_file.read_text(encoding="utf-8")
    content = content.replace('href="login.html"', 'href="../login.html"')
    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

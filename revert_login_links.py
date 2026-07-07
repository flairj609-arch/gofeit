from pathlib import Path

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site")
login_url = "https://app.vasgroup.it.com/login/?redirect_to=https%3A%2F%2Fapp.vasgroup.it.com%2F"

for html_file in base.rglob("*.html"):
    if html_file.name == "login.html":
        continue
    content = html_file.read_text(encoding="utf-8")
    content = content.replace(f'href="{login_url}"', 'href="login.html"')
    content = content.replace(f'href="{login_url}"', 'href="../login.html"')
    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

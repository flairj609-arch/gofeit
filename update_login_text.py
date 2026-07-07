from pathlib import Path

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site")

for html_file in base.rglob("*.html"):
    content = html_file.read_text(encoding="utf-8")
    # Replace default text for nav CTA buttons
    content = content.replace(
        'data-i18n="nav.cta">Get in Touch</a>',
        'data-i18n="nav.cta">Log in</a>'
    )
    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

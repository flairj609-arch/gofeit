from pathlib import Path

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site")

# Replace contact.html links for nav CTA with login.html
for html_file in base.rglob("*.html"):
    content = html_file.read_text(encoding="utf-8")
    # This is the nav CTA link pattern
    content = content.replace(
        '<a href="contact.html" class="px-5 py-2.5 text-sm font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="nav.cta">',
        '<a href="login.html" class="px-5 py-2.5 text-sm font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="nav.cta">'
    )
    content = content.replace(
        '<a href="../contact.html" class="px-5 py-2.5 text-sm font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="nav.cta">',
        '<a href="../login.html" class="px-5 py-2.5 text-sm font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="nav.cta">'
    )
    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

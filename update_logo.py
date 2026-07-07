from pathlib import Path
import re

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site")

old_logo = '''<a href="index.html" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">VAS Group</span>
                </a>'''

old_logo_services = '''<a href="../index.html" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">VAS Group</span>
                </a>'''

new_logo = '''<a href="index.html" class="flex items-center gap-3">
                    <img src="images/logo.png" alt="VAS Group" class="h-10 w-auto object-contain">
                </a>'''

new_logo_services = '''<a href="../index.html" class="flex items-center gap-3">
                    <img src="../images/logo.png" alt="VAS Group" class="h-10 w-auto object-contain">
                </a>'''

old_footer = '''<div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-lg font-bold text-white">VAS Group</span>
                </div>'''

old_footer_services = '''<div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-lg font-bold text-white">VAS Group</span>
                </div>'''

new_footer = '''<div class="flex items-center gap-3">
                    <img src="images/logo.png" alt="VAS Group" class="h-8 w-auto object-contain">
                </div>'''

new_footer_services = '''<div class="flex items-center gap-3">
                    <img src="../images/logo.png" alt="VAS Group" class="h-8 w-auto object-contain">
                </div>'''

for html_file in base.rglob("*.html"):
    content = html_file.read_text(encoding="utf-8")
    if "services/" in str(html_file):
        content = content.replace(old_logo_services, new_logo_services)
        content = content.replace(old_footer_services, new_footer_services)
    else:
        content = content.replace(old_logo, new_logo)
        content = content.replace(old_footer, new_footer)
    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

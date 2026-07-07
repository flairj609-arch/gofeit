import re
from pathlib import Path

base = Path("/Users/asomughachibuikestephen/cc/vasgroup-site")

crypto_background = '''<div class="crypto-background">
        <div class="crypto-coin"><img src="images/crypto/bitcoin.webp" alt="Bitcoin"></div>
        <div class="crypto-coin"><img src="images/crypto/ethereum.webp" alt="Ethereum"></div>
        <div class="crypto-coin"><img src="images/crypto/xrp.webp" alt="XRP"></div>
        <div class="crypto-coin"><img src="images/crypto/dogecoin.webp" alt="Dogecoin"></div>
        <div class="crypto-coin"><img src="images/crypto/polkadot.webp" alt="Polkadot"></div>
        <div class="crypto-coin"><img src="images/crypto/matic.webp" alt="Matic"></div>
        <div class="crypto-coin"><img src="images/crypto/binance.webp" alt="Binance"></div>
        <div class="crypto-coin"><img src="images/crypto/bitcoin.webp" alt="Bitcoin"></div>
        <div class="crypto-coin"><img src="images/crypto/ethereum.webp" alt="Ethereum"></div>
        <div class="crypto-coin"><img src="images/crypto/xrp.webp" alt="XRP"></div>
        <div class="crypto-coin"><img src="images/crypto/dogecoin.webp" alt="Dogecoin"></div>
        <div class="crypto-coin"><img src="images/crypto/polkadot.webp" alt="Polkadot"></div>
    </div>'''

crypto_background_services = '''<div class="crypto-background">
        <div class="crypto-coin"><img src="../images/crypto/bitcoin.webp" alt="Bitcoin"></div>
        <div class="crypto-coin"><img src="../images/crypto/ethereum.webp" alt="Ethereum"></div>
        <div class="crypto-coin"><img src="../images/crypto/xrp.webp" alt="XRP"></div>
        <div class="crypto-coin"><img src="../images/crypto/dogecoin.webp" alt="Dogecoin"></div>
        <div class="crypto-coin"><img src="../images/crypto/polkadot.webp" alt="Polkadot"></div>
        <div class="crypto-coin"><img src="../images/crypto/matic.webp" alt="Matic"></div>
        <div class="crypto-coin"><img src="../images/crypto/binance.webp" alt="Binance"></div>
        <div class="crypto-coin"><img src="../images/crypto/bitcoin.webp" alt="Bitcoin"></div>
        <div class="crypto-coin"><img src="../images/crypto/ethereum.webp" alt="Ethereum"></div>
        <div class="crypto-coin"><img src="../images/crypto/xrp.webp" alt="XRP"></div>
        <div class="crypto-coin"><img src="../images/crypto/dogecoin.webp" alt="Dogecoin"></div>
        <div class="crypto-coin"><img src="../images/crypto/polkadot.webp" alt="Polkadot"></div>
    </div>'''

for html_file in base.rglob("*.html"):
    content = html_file.read_text(encoding="utf-8")

    # Remove existing local crypto-bg divs (both absolute and relative)
    content = re.sub(r'<div class="crypto-bg"[^>]*>.*?</div>\s*', '', content, flags=re.DOTALL)

    # Remove existing crypto-background divs to avoid duplicates
    content = re.sub(r'<div class="crypto-background">.*?</div>\s*', '', content, flags=re.DOTALL)

    # Add global crypto background after <body> tag
    if "services/" in str(html_file):
        bg = crypto_background_services
    else:
        bg = crypto_background

    content = re.sub(r'(<body[^>]*>)', r'\1\n    ' + bg, content, count=1)

    html_file.write_text(content, encoding="utf-8")
    print(f"Updated {html_file}")

print("Done.")

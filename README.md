# VAS Group Site

## Setup

Copy the example config files and fill in your real secrets. Do **not** commit the real files.

```bash
# Client-side Firebase config
cp js/firebase-config.example.js js/firebase-config.js

# Admin allowed emails
cp admin/admin-config.example.js admin/admin-config.js

# Server environment
cp server/.env.example server/.env
```

## Secrets that must stay out of Git

- `js/firebase-config.js` — Firebase client API key and project IDs
- `admin/admin-config.js` — list of allowed admin emails and superadmin
- `server/.env` — SMTP token, Firebase service account path, admin list
- `server/firebase-service-account.json` — Firebase Admin SDK service account

## Server environment variables

In `server/.env`, set at least:

```
SMTP_HOST=smtp.protonmail.ch
SMTP_PORT=587
SMTP_USER=noreply@vas-group.it.com
SMTP_PASS=your-real-smtp-token
SMTP_FROM=noreply@vas-group.it.com
FIREBASE_SERVICE_ACCOUNT_PATH=./firebase-service-account.json
ADMIN_EMAILS=admin1@example.com,admin2@example.com
SUPERADMIN_EMAIL=admin1@example.com
```

Make sure `SUPERADMIN_EMAIL` is the same email listed in `admin/admin-config.js`.

## Deploy

```bash
rsync -avz --delete \
  --exclude '.git' --exclude '*.py' --exclude '.DS_Store' \
  --exclude 'server/node_modules' --exclude 'server/.env' \
  --exclude 'server/firebase-service-account.json' \
  /Users/asomughachibuikestephen/cc/vasgroup-site/ \
  root@173.212.223.166:/var/www/vasgroup/
```

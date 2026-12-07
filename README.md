# Gofeit

Marketing site for Gofeit, a business cloud suite covering CRM, marketing, ERP, finance, HR, and cloud monitoring.

## Stack

- PHP (shared header/footer partials, no framework)
- Tailwind CSS via CDN + custom theme in `css/style.css`
- Lucide icons
- Vanilla JS in `js/main.js` (scroll reveals, counters, card spotlight, tilt, tabs)

## Structure

```
index.php                 Landing page (hero, interactive suite tabs, testimonials, FAQ)
features.php              Deep dive per app
pricing.php               Plans with monthly/annual toggle
about.php                 Story, timeline, team photos, careers
contact.php               Contact form page
login.php                 Auth page mockup
privacy-policy.php        Legal
terms-and-conditions.php  Legal
partials/                 header.php, footer.php, dashboard-mockup.php
css/style.css             Theme (bright palette, cards, mockups, animations)
js/main.js                Interactions
images/people/            Human photos used across the site
```

## Run locally

```bash
php -S localhost:8080
```

Open http://localhost:8080

## Deploy to Vercel (static)

Vercel can't run PHP, so the site is pre-rendered to static HTML:

```bash
./scripts/build-static.sh   # renders all pages into dist/
```

Commit `dist/` and set the Vercel project to:

- Framework Preset: **Other**
- Output Directory: **dist**
- Build Command: *(empty)*

`api/send-mail.js` is a serverless function that replaces `send-mail.php` for the contact/newsletter forms. Set these env vars in Vercel (values live in `/var/www/gofeit-smtp.php` on the mail server):

```
SMTP_HOST=mail.finragroup.it.com
SMTP_PORT=587
SMTP_USER=support@gofeit.com
SMTP_PASS=<mailbox password>
MAIL_FROM=support@gofeit.com
MAIL_TO=support@gofeit.com
```

Note: `dist/` is generated — rerun the build script after changing any `.php` file and commit the result.

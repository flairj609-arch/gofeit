<?php
$page = 'features';
$title = 'Gofeit Finance | Invoicing and books that reconcile themselves';
$desc = 'Gofeit Finance handles invoicing, expenses, and accounting with AI matching, live cash flow, and tax ready reports.';
$p = [
    'slug' => 'finance', 'name' => 'Gofeit Finance', 'icon' => 'wallet', 'color' => 'emerald',
    'headline' => 'Books that close while you sleep',
    'sub' => 'Invoices go out, payments get matched, expenses file themselves, and cash flow stays live all month. Month end becomes a review, not a rescue mission.',
    'mock' => [
        'stat' => 'Cash position today', 'big' => '$482k', 'sub' => 'up 18% this quarter',
        'bars' => [50,62,45,78,60,85,70,92,66,80],
        'rows' => [
            ['file-check-2','Invoice #INV-2041 paid, $12,400','Paid','emerald'],
            ['bot','AI matched 214 transactions overnight','AI','violet'],
            ['alert-triangle','2 duplicate expenses need your eyes','Review','amber'],
        ],
    ],
    'perksHeadline' => 'Finance tools that respect your time',
    'perks' => [
        ['receipt','Invoices that chase themselves','Beautiful invoices with payment links, polite auto reminders, and read receipts. Get paid without the awkward emails.'],
        ['bot','Reconciliation on autopilot','Bank feeds match themselves overnight. The agent only knocks when something genuinely looks wrong.'],
        ['credit-card','Expenses without the shoebox','Snap a receipt, it reads itself, categorizes, and files against the right budget.'],
        ['landmark','Reports your accountant loves','P and L, balance sheet, cash flow, and tax summaries that export clean to any format they ask for.'],
        ['globe-2','Multi currency done right','Invoice in their currency, report in yours. Exchange rates update themselves.'],
        ['piggy-bank','Budgets with guardrails','Set limits per team or project and get a nudge before they blow through, not after.'],
    ],
    'steps' => [
        ['Connect your bank','Secure feeds pull transactions in daily. Historical data imports too, so the picture is complete from day one.'],
        ['Send your first invoice','Pick a template, add your logo, share a payment link. Most teams invoice within the first hour.'],
        ['Let matching happen','The finance agent reconciles nightly and leaves a tidy list of only the things worth your attention.'],
    ],
    'stats' => [['2','','days to close the month'],['78','%','fewer late payments'],['214','','transactions matched last night'],['0','','shoeboxes of receipts remaining']],
    'personas' => [
        ['calculator','Founders and ops','Live cash flow without a finance degree. Know what you can spend before you spend it.'],
        ['file-text','Bookkeepers','Feeds, matching, and reports that export clean. Month end in days, not weeks.'],
        ['shopping-cart','Sellers','Invoices and payment links attached to the deal record. Sales sees who paid, you see who owes.'],
    ],
    'faqs' => [
        ['Does it replace my accountant?','It makes your accountant faster and cheaper to work with. Everything they need exports in the formats they expect.'],
        ['Which banks connect?','Thousands across North America, Europe, and beyond through secure open banking feeds.'],
        ['How does the AI matching work?','It matches transactions to invoices and expenses by amount, timing, and history. Anything uncertain gets flagged for you rather than guessed.'],
    ],
    'cta' => 'Close the month before it starts',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

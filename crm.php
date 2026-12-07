<?php
$page = 'features';
$title = 'Gofeit CRM | Sales, service, and AI agents that pull their weight';
$desc = 'Gofeit CRM joins pipelines, omnichannel service, and AI agents on one customer record your whole company shares.';
$p = [
    'slug' => 'crm', 'name' => 'Gofeit CRM', 'icon' => 'users', 'color' => 'sky',
    'headline' => 'Every customer. One record. Zero guesswork.',
    'sub' => 'Pipelines, service, and AI agents living on the same customer record. When support picks up the phone, they see what sales promised. When sales follows up, they see the ticket from this morning.',
    'mock' => [
        'stat' => 'Pipeline this quarter', 'big' => '$1.2M', 'sub' => '126 open deals',
        'bars' => [42,68,50,84,58,92,66,78,88,72],
        'rows' => [
            ['bot','AI agent qualified 8 new leads overnight','AI','violet'],
            ['phone','Acme Corp moved to Proposal','$48k','sky'],
            ['check-circle-2','Renewal signed: Shopify','Won','emerald'],
        ],
    ],
    'perksHeadline' => 'Built for teams that hate updating CRMs',
    'perks' => [
        ['kanban','Pipelines without the busywork','Drag deals between stages, automate the follow ups, and let the CRM update fields from emails and calls on its own.'],
        ['bot','AI agents that earn their keep','Lead scoring, enrichment, and drafted replies. They do the admin, you approve the output.'],
        ['inbox','One inbox for every channel','Email, chat, WhatsApp, and social mentions in a single queue, already attached to the right customer.'],
        ['phone-call','Service that sees the full story','Tickets, orders, invoices, and deal history on one screen. Support stops asking customers to repeat themselves.'],
        ['line-chart','Forecasts people trust','Weighted by real activity, not rep optimism. See the gap between pipeline and target before it bites.'],
        ['workflow','Automations anyone can build','If this then that, in plain language. Route leads, nudge stale deals, alert on churn signals.'],
    ],
    'steps' => [
        ['Bring your data in','Import from Salesforce, HubSpot, spreadsheets, or a pile of CSVs. Fields map themselves, duplicates get flagged.'],
        ['Shape your pipeline','Rename stages, add your fields, set the automations you actually want. Fifteen minutes, not fifteen meetings.'],
        ['Let the agents help','Turn on lead scoring and drafted follow ups. Every suggestion waits for your approval until you say otherwise.'],
    ],
    'stats' => [['32','%','more deals closed on average'],['9','','out of 10 users log in daily'],['14','min','median first reply time'],['4.2','M','agent tasks run monthly']],
    'personas' => [
        ['trending-up','Sales teams','A pipeline that stays clean because the CRM does the cleaning. Reps sell, agents type.'],
        ['heart-handshake','Support teams','The full customer story on one screen. Tickets linked to deals, orders, and sentiment.'],
        ['briefcase','Founders','Real revenue visibility without pinging the team. Pipeline, churn, and forecasts in one dashboard.'],
    ],
    'faqs' => [
        ['Do the AI agents message customers on their own?','Only if you let them. By default every drafted message waits for a human to hit send. You control autonomy per workflow.'],
        ['Can I migrate from Salesforce or HubSpot?','Yes, with a guided importer that preserves deals, contacts, notes, and attachments. Most teams finish in a day.'],
        ['Does CRM work without the rest of the suite?','Perfectly. Add Finance or Monitor later and they will read the same customer records instantly.'],
    ],
    'cta' => 'Give your reps a CRM they will not avoid',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

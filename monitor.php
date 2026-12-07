<?php
$page = 'features';
$title = 'Gofeit Monitor | Cloud observability with business context';
$desc = 'Gofeit Monitor watches uptime, logs, and alerts and connects every incident to the customers and revenue it touches.';
$p = [
    'slug' => 'monitor', 'name' => 'Gofeit Monitor', 'icon' => 'activity', 'color' => 'indigo',
    'headline' => 'See what an outage costs, while it happens',
    'sub' => 'Uptime, logs, and alerts for your cloud, sitting next to your business data. When checkout slows down, you see which customers feel it and what it means in dollars.',
    'mock' => [
        'stat' => 'Platform health', 'big' => '99.98%', 'sub' => 'uptime, trailing 90 days',
        'bars' => [95,88,92,78,96,90,84,98,86,94],
        'rows' => [
            ['radar','Checkout API latency spiked 340ms','Watch','amber'],
            ['check-circle-2','All 12 regions responding normally','OK','emerald'],
            ['bell-ring','Incident linked to 12 open tickets','Linked','indigo'],
        ],
    ],
    'perksHeadline' => 'Monitoring that speaks human and machine',
    'perks' => [
        ['radar','Checks from the real world','HTTP, ping, and synthetic flows from 12 regions. Know before your customers tweet about it.'],
        ['scroll-text','Logs with instant search','Aggregate everything, tail it live, find the needle in seconds instead of grep marathons.'],
        ['bell-ring','Alerts with manners','Route to whoever is on call, dedupe the noise, escalate only when it matters.'],
        ['link-2','Business context built in','Incidents automatically linked to affected customers, open tickets, and revenue at risk.'],
        ['heart-pulse','Status pages in one click','Public or internal status pages that update themselves when incidents open and close.'],
        ['gauge','Dashboards you will share','SLIs, SLOs, and error budgets in views clean enough for the board deck.'],
    ],
    'steps' => [
        ['Point it at your stack','Agents, agents-free checks, or straight log shipping. First dashboard in minutes.'],
        ['Set your SLOs','Tell it what good looks like. Error budgets and alerts calibrate around your targets.'],
        ['Connect the business','Link services to customers and plans. Every incident arrives with its price tag attached.'],
    ],
    'stats' => [['38','','seconds median detection'],['99.98','%','uptime across customers'],['12','','global check regions'],['83','%','fewer false alarms']],
    'personas' => [
        ['terminal','Engineering teams','Logs, uptime, and alerting without duct taping three tools together.'],
        ['heart-handshake','Support teams','See which customers an incident touches and what to tell them, automatically.'],
        ['line-chart','Leadership','Reliability reports tied to revenue, not just graphs. Fund the right fixes.'],
    ],
    'faqs' => [
        ['How is this different from Datadog?','Same observability muscles, plus the part nobody else has: every incident is connected to the customers and revenue it affects.'],
        ['Does it need agents installed?','Up to you. Agentless checks work out of the box, lightweight agents unlock deeper metrics and logs.'],
        ['Can it alert into Slack or PagerDuty?','Slack, Teams, PagerDuty, Opsgenie, webhooks, and plain email. Routed by schedule and severity.'],
    ],
    'cta' => 'Find out before your customers do',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

<?php
$page = 'features';
$title = 'The Platform | Gofeit';
$desc = 'Explore the Gofeit suite. CRM with AI agents, marketing, ERP, finance, HR, and cloud monitoring that all share one brain.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-14 text-center reveal">
        <p class="section-eyebrow">The platform</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900">Six apps that <span class="grad-text">actually talk to each other</span></h1>
        <p class="mt-5 max-w-2xl mx-auto text-lg text-slate-500">Each one is great on its own. Together they read and write the same records, so a closed deal, a paid invoice, a new hire, and a server alert all live in one story.</p>
    </div>
</section>

<?php
$sections = [
    ['crm','users','sky','Gofeit CRM','Sell faster, serve warmer',
     'A modern CRM that joins sales pipelines with real customer service. AI agents qualify leads, draft follow ups, and keep records tidy while your team does the human part.',
     ['Visual pipelines you reshape in seconds','AI lead scoring, enrichment, and next steps','Email, chat, and social in one shared inbox','Forecasts that update the moment a deal moves'],
     ['Deals closed this month','42','$318k in pipeline','bg-sky-50'],
    ],
    ['marketing','megaphone','violet','Gofeit Marketing','Inbound that proves itself',
     'Campaigns, journeys, landing pages, and attribution wired straight into CRM. You always know which touch became which dollar.',
     ['Journey builder with simple drag and drop','Content and email drafts in your brand voice','Landing pages and forms in minutes','Revenue attribution across the full funnel'],
     ['Campaign return','4.6x','38,210 leads','bg-violet-50'],
    ],
    ['erp','boxes','rose','Gofeit ERP','Operations without the chaos',
     'Inventory, purchasing, orders, and fulfillment across every location, planned against what sales is actually promising.',
     ['Multi warehouse stock with smart reorders','Purchase orders and vendor management','Order to cash ready out of the box','Demand forecasts tied to the live pipeline'],
     ['Stockouts avoided','97%','1,240 SKUs','bg-rose-50'],
    ],
    ['finance','wallet','emerald','Gofeit Finance','Books that close themselves',
     'Invoices, expenses, and accounting that reconcile while you sleep. Cash flow, receivables, and profit stay live all month, not just at the end of it.',
     ['Invoices and payment links in one click','AI matches transactions and flags oddities','Multi currency with tax ready reports','Clean exports to any payroll provider'],
     ['Month end close','2 days','used to be 9','bg-emerald-50'],
    ],
    ['people','briefcase','amber','Gofeit People','HR that grows with you',
     'From first offer to farewell party. Records, time off, reviews, and onboarding that runs without someone chasing signatures.',
     ['Employee records and a living org chart','Time off, attendance, and shifts in one view','Review cycles with goals baked in','Onboarding checklists that run themselves'],
     ['Onboarding time','64% faster','180 employees','bg-amber-50'],
    ],
    ['monitor','activity','indigo','Gofeit Monitor','Monitoring with business sense',
     'Uptime, logs, and alerts for your cloud, sitting next to your business data. Every incident shows which customers feel it and what it costs.',
     ['Checks from 12 regions worldwide','Live logs with instant search','Alerts routed to whoever is on call','Incidents linked to customers and revenue'],
     ['Time to detect','38s','99.98% uptime','bg-indigo-50'],
    ],
];

foreach ($sections as $i => [$id,$icon,$color,$name,$tag,$blurb,$bullets,$stat]):
    $flip = $i % 2 === 1;
?>
<section id="<?= $id ?>" class="max-w-7xl mx-auto px-6 py-16 scroll-mt-24">
    <div class="grid lg:grid-cols-2 gap-14 items-center <?= $flip ? 'lg:[&>*:first-child]:order-2' : '' ?>">
        <div class="reveal">
            <span class="icon-chip bg-<?= $color ?>-500"><i data-lucide="<?= $icon ?>" class="w-6 h-6"></i></span>
            <p class="mt-5 text-xs font-extrabold uppercase tracking-[.15em] text-<?= $color ?>-600"><?= $name ?></p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900"><?= $tag ?></h2>
            <p class="mt-4 text-slate-500 leading-relaxed"><?= $blurb ?></p>
            <ul class="mt-6 space-y-3">
                <?php foreach ($bullets as $b): ?>
                <li class="flex items-start gap-3 text-sm font-semibold text-slate-700"><i data-lucide="check-circle-2" class="w-5 h-5 text-<?= $color ?>-500 shrink-0"></i><span><?= $b ?></span></li>
                <?php endforeach; ?>
            </ul>
            <a href="<?= strtolower(str_replace('Gofeit ','',$name)) ?>" class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-<?= $color ?>-600 hover:gap-3 transition-all">Full <?= $name ?> page <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <div class="reveal <?= $flip?'reveal-delay-1':'' ?>">
            <div class="app-window tilt">
                <div class="app-window-bar"><span class="app-dot bg-rose-400"></span><span class="app-dot bg-amber-400"></span><span class="app-dot bg-emerald-400"></span><span class="ml-3 text-xs font-semibold text-slate-400"><?= strtolower(str_replace(' ','',$name)) ?>.gofeit.com</span></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-slate-800 text-sm"><?= $stat[0] ?></p>
                        <span class="text-[10px] font-bold text-<?= $color ?>-700 bg-<?= $color ?>-50 px-2.5 py-1 rounded-full uppercase tracking-wide">Live</span>
                    </div>
                    <p class="mt-2 text-4xl font-extrabold text-slate-900"><?= $stat[1] ?></p>
                    <p class="text-xs font-semibold text-slate-400"><?= $stat[2] ?></p>
                    <div class="flex items-end gap-1.5 h-20 mt-5">
                        <?php foreach ([40,65,50,80,58,90,70,95,62,78] as $h): ?>
                        <div class="bar w-full" style="height:<?= $h ?>%"></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-5 space-y-2 text-xs">
                        <div class="flex items-center gap-2 rounded-lg <?= $stat[3] ?> px-3 py-2"><i data-lucide="bot" class="w-4 h-4 text-<?= $color ?>-500"></i><span class="font-semibold text-slate-700">AI agent cleared 12 routine tasks today</span></div>
                        <div class="flex items-center gap-2 rounded-lg border border-slate-100 px-3 py-2"><i data-lucide="trending-up" class="w-4 h-4 text-emerald-500"></i><span class="font-semibold text-slate-700">Running 18% ahead of last quarter</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- INTEGRATIONS -->
<section class="bg-slate-50 border-y border-slate-100 py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="section-eyebrow reveal">Integrations</p>
        <h2 class="mt-4 text-3xl font-extrabold text-slate-900 reveal">Friends with the tools you already use</h2>
        <?php
        $integrations = [
            ['slack','Slack'],['google','Google Workspace'],['microsoft','Microsoft 365'],
            ['stripe','Stripe'],['shopify','Shopify'],['salesforce','Salesforce'],
            ['hubspot','HubSpot'],['intuit','QuickBooks'],['amazonwebservices','AWS'],
            ['azure','Azure'],['github','GitHub'],['zendesk','Zendesk'],
            ['mailchimp','Mailchimp'],['zoom','Zoom'],['notion','Notion'],
        ];
        ?>
        <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 reveal">
            <?php foreach ($integrations as [$file,$name]): ?>
            <div class="group flex flex-col items-center gap-2.5 px-4 py-5 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-sky-300 hover:shadow-xl hover:shadow-sky-100 hover:-translate-y-1 transition duration-300 cursor-default">
                <img src="images/logos/<?= $file ?>.svg" alt="<?= $name ?> logo" class="w-8 h-8 object-contain">
                <span class="text-xs font-bold text-slate-500 group-hover:text-slate-800 transition"><?= $name ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-6 text-sm text-slate-400 reveal">Plus a friendly REST API and webhooks for everything else.</p>
    </div>
</section>

<!-- CTA -->
<section class="max-w-5xl mx-auto px-6 py-24 text-center reveal">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Watching is nice. Trying is better.</h2>
    <p class="mt-4 text-slate-500 max-w-xl mx-auto">Book a demo and we will walk the whole suite on data that looks like yours.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="contact" class="btn-primary">Get a demo <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        <a href="pricing" class="btn-ghost">View pricing</a>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

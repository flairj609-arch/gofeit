<?php
$articles = [
    'one-platform-myth' => [
        'color'=>'sky','icon'=>'database','cat'=>'Playbook','cover'=>'images/blog/cover-platform.jpg',
        'title'=>'The one platform myth, and why it is mostly true',
        'author'=>'Charlotte Hayes','img'=>'images/team/samantha-hill.jpg','time'=>'6 min read','date'=>'November 18, 2026',
        'body'=>[
            ['p','Every vendor claims to be a platform. Buy our bundle, they say, and suddenly your tools are "integrated". Then you find out integration means a Zapier zap and a prayer.'],
            ['h','The difference is the data model'],
            ['p','Real platforms share one record. When a deal closes in CRM, the invoice in Finance is already drafted against the same customer object. When Monitor spots a slowdown, it can see which customers use that feature because it reads the same accounts table. A bundle can not fake that with webhooks.'],
            ['h','Why most attempts fail'],
            ['p','Most suites are acquisitions stapled together. Different databases, different objects, different ideas of what a "customer" even is. Sync jobs paper over it until they do not, and you are back to CSVs with extra steps.'],
            ['h','What to look for'],
            ['p','Ask a simple question in the demo: change a customer email address in one app and watch it update everywhere, instantly. If they need to run a sync or wait for a refresh, you are looking at a bundle wearing platform clothes.'],
            ['p','It sounds like a small test. It is actually the whole ballgame.'],
        ],
    ],
    'ai-agents-rules' => [
        'color'=>'violet','icon'=>'bot','cat'=>'Guide','cover'=>'images/blog/cover-ai.jpg',
        'title'=>'Setting rules for AI agents so they stay helpful',
        'author'=>'Harry Shaw','img'=>'images/team/christopher.jpg','time'=>'8 min read','date'=>'November 11, 2026',
        'body'=>[
            ['p','The number one fear we hear: what stops the agent from emailing my biggest customer something dumb? The honest answer is configuration, and it deserves more than a checkbox.'],
            ['h','Autonomy is a dial'],
            ['p','Every workflow in Gofeit has three modes. Suggest only, where the agent drafts and you send. Supervised, where it acts but logs everything for daily review. And autonomous, reserved for low stakes chores like filing receipts. Almost nobody should run sales outreach on full autonomous, and our defaults assume that.'],
            ['h','The approval settings that work'],
            ['p','Across our customer base the sweet spot looks like this: agents qualify and draft freely, humans approve anything customer facing, and finance agents match but never move money alone. Set those three rules on day one and you get the leverage without the liability.'],
            ['h','Undo is the real feature'],
            ['p','Every agent action in Gofeit is reversible and logged with the reasoning attached. When an agent makes a bad call you can see why, fix the rule, and roll it back in one click. Judge agents the way you judge new hires: not by whether they make mistakes, but by how fast you can correct them.'],
        ],
    ],
    'killed-the-csv' => [
        'color'=>'emerald','icon'=>'file-x','cat'=>'Story','cover'=>'images/blog/cover-csv.jpg',
        'title'=>'How we killed the Friday CSV ritual',
        'author'=>'James Hartley','img'=>'images/team/adam.jpg','time'=>'5 min read','date'=>'November 4, 2026',
        'body'=>[
            ['p','Confession: before we built Gofeit, our own ops lead spent every Friday afternoon exporting from four tools into one monster spreadsheet. We called it the ritual and we hated it.'],
            ['h','What the ritual was for'],
            ['p','Sales numbers lived in one tool, invoices in another, headcount in a third. Leadership wanted one picture, so a human assembled it weekly. Smart person, robot job.'],
            ['h','The Monday it stopped'],
            ['p','When our own suite went live internally, the report simply existed. Revenue, pipeline, cash, headcount, uptime, all live on one dashboard. The first Friday without the ritual, the ops lead asked what she should do with the time. We suggested lunch. She now runs customer onboarding.'],
            ['p','That is the entire pitch for this company, honestly. Give smart people their Fridays back.'],
        ],
    ],
    'crm-hygiene' => [
        'color'=>'sky','icon'=>'kanban','cat'=>'Playbook','cover'=>'images/blog/cover-crm.jpg',
        'title'=>'CRM hygiene your reps will actually keep',
        'author'=>'Emily Clarke','img'=>'images/team/kerries-smith.jpg','time'=>'7 min read','date'=>'October 28, 2026',
        'body'=>[
            ['p','Pipeline rot is quiet. Deals sit stale, fields go empty, and one day your forecast is fiction. Nagging reps to update the CRM has never once worked. Automation has.'],
            ['h','Rule one: the CRM updates itself first'],
            ['p','Calls logged, emails attached, stage advances suggested from real activity. The rep confirms instead of types. Compliance goes from 40% to near total because the work is already done.'],
            ['h','Rule two: stale deals get a nudge, not a scolding'],
            ['p','Anything untouched for 14 days surfaces a gentle "still alive?" prompt. Dead deals close out clean instead of polluting the forecast for six months.'],
            ['h','Rule three: required fields only where it hurts'],
            ['p','Every required field is a tax on honesty. Require the two or three that drive your forecast and let the rest be optional. Data quality beats data quantity every single quarter.'],
        ],
    ],
    'month-end-two-days' => [
        'color'=>'emerald','icon'=>'wallet','cat'=>'Guide','cover'=>'images/blog/cover-finance.jpg',
        'title'=>'Close the month in two days: the checklist',
        'author'=>'Sophie Turner','img'=>'images/team/StockCake-Businesswoman_Overlooking_City-1077101-medium.jpg','time'=>'9 min read','date'=>'October 20, 2026',
        'body'=>[
            ['p','The Shopify partner team closed their books in two days last month. They used to take nine. This is the checklist they run, almost verbatim.'],
            ['h','During the month'],
            ['p','Bank feeds matched nightly by the agent. Receipts photographed the day they happen. Intercompany entries posted weekly, not in the final crunch. The month end close is won or lost in the first three weeks.'],
            ['h','Day one'],
            ['p','Review the flagged exceptions queue (usually under 20 items). Approve the draft accruals. Run the variance report against last month and write the commentary while numbers are fresh.'],
            ['h','Day two'],
            ['p','Lock the period, circulate the pack, hold the Tuesday review. Then, and this is the important part, write down what slowed you and automate it before next month. The close gets faster every cycle or the process is lying to you.'],
        ],
    ],
    'observability-revenue' => [
        'color'=>'indigo','icon'=>'activity','cat'=>'Playbook','cover'=>'images/blog/cover-monitor.jpg',
        'title'=>'Attach a price tag to every incident',
        'author'=>'Oliver Bennett','img'=>'images/team/vincent.jpg','time'=>'6 min read','date'=>'October 14, 2026',
        'body'=>[
            ['p','"The API is slow" is a technical fact. "The API is slow and it is touching 12 customers worth $4.2k an hour" is a business decision waiting to happen. Traditional monitoring gives you the first. You deserve the second.'],
            ['h','Map services to customers'],
            ['p','Start by tagging which services and endpoints each customer plan depends on. In Gofeit this is automatic because Monitor reads the same accounts CRM does. Elsewhere it is a mapping table worth the afternoon it takes.'],
            ['h','Rank alerts by blast radius'],
            ['p','A degradation affecting your top ten accounts outranks a total outage on a staging box. When alerts carry customer and revenue context, on call prioritizes itself.'],
            ['h','Close the loop with support'],
            ['p','The best part of linked context: support sees the incident on the customer record and can reach out before the ticket arrives. Companies remember who told them first. Make it you.'],
        ],
    ],
];

$slug = $_GET['slug'] ?? '';
$a = $articles[$slug] ?? null;
if (!$a) { header('Location: resources'); exit; }

$base = '/';
$page = '';
$title = $a['title'] . ' | Gofeit';
$desc = $a['title'];
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="max-w-3xl mx-auto px-6 pt-20 pb-10 relative">
        <a href="resources" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-400 hover:text-sky-600 transition"><i data-lucide="arrow-left" class="w-4 h-4"></i> All resources</a>
        <div class="mt-6 reveal">
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-<?= $a['color'] ?>-600 bg-<?= $a['color'] ?>-50 border border-<?= $a['color'] ?>-100 px-3 py-1.5 rounded-full"><?= $a['cat'] ?></span>
            <h1 class="mt-5 text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight"><?= $a['title'] ?></h1>
            <div class="mt-6 flex items-center gap-3">
                <img class="avatar" src="<?= $a['img'] ?>" alt="<?= $a['author'] ?>">
                <div><p class="font-bold text-sm text-slate-900"><?= $a['author'] ?></p><p class="text-xs text-slate-400"><?= $a['date'] ?> · <?= $a['time'] ?></p></div>
            </div>
        </div>
    </div>
</section>

<section class="max-w-3xl mx-auto px-6 pb-16">
    <div class="rounded-3xl h-64 relative overflow-hidden reveal mb-10 depth-shadow">
        <img src="<?= $a['cover'] ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-<?= $a['color'] ?>-900/50 via-transparent to-transparent"></div>
        <span class="absolute bottom-4 left-5 w-12 h-12 rounded-2xl bg-white/90 backdrop-blur text-<?= $a['color'] ?>-600 grid place-items-center shadow-lg"><i data-lucide="<?= $a['icon'] ?>" class="w-6 h-6"></i></span>
    </div>
    <article class="space-y-5 reveal">
        <?php foreach ($a['body'] as [$type,$text]): ?>
            <?php if ($type==='h'): ?>
            <h2 class="pt-4 text-xl font-extrabold text-slate-900"><?= $text ?></h2>
            <?php else: ?>
            <p class="text-slate-600 leading-[1.85]"><?= $text ?></p>
            <?php endif; ?>
        <?php endforeach; ?>
    </article>
    <div class="mt-12 card !p-8 bg-gradient-to-r from-sky-50 to-violet-50 !border-sky-100 text-center">
        <p class="font-extrabold text-lg text-slate-900">Reading is nice. Seeing it is better.</p>
        <p class="mt-2 text-sm text-slate-500">Take the live suite for a spin, no signup needed.</p>
        <div class="mt-5 flex flex-wrap justify-center gap-3">
            <a href="demo" class="btn-primary">Open the live demo <i data-lucide="mouse-pointer-click" class="w-4 h-4"></i></a>
            <a href="resources" class="btn-ghost">More articles</a>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

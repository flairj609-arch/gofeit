<?php
$page = 'home';
$title = 'Gofeit | Your whole business, one happy place';
include 'partials/header.php';
?>

<!-- HERO -->
<section class="hero-glow">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="blob w-96 h-96 bg-sky-300 -top-20 -left-24"></div>
    <div class="blob w-80 h-80 bg-violet-300 top-40 -right-20" style="animation-delay:-4s"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-16 relative">
        <div class="grid lg:grid-cols-2 gap-14 items-center">
            <div>
                <span class="section-eyebrow reveal"><i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Now with AI agents in every app</span>
                <h1 class="mt-6 text-4xl sm:text-5xl lg:text-[3.8rem] font-extrabold tracking-tight text-slate-900 leading-[1.04]">
                    <span class="split">Your whole business,</span><br>
                    <span class="grad-text grad-anim split">finally in sync</span>
                </h1>
                <p class="mt-6 text-lg text-slate-500 leading-relaxed max-w-lg reveal reveal-delay-1">
                    Sales, marketing, money, people, and your cloud, all talking to each other in one place. Less app switching. More actual work.
                </p>
                <div class="mt-8 flex flex-wrap gap-4 reveal reveal-delay-2">
                    <a href="contact" class="btn-primary text-base">Try it free <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                    <a href="#suite" class="btn-ghost text-base"><i data-lucide="play-circle" class="w-5 h-5 text-sky-500"></i> See how it feels</a>
                </div>
                <div class="mt-8 flex items-center gap-4 reveal reveal-delay-3">
                    <div class="avatar-stack flex">
                        <span class="avatar grid place-items-center bg-gradient-to-br from-sky-400 to-blue-500 text-white text-[11px] font-extrabold">AR</span>
                        <span class="avatar grid place-items-center bg-gradient-to-br from-violet-400 to-purple-500 text-white text-[11px] font-extrabold">JM</span>
                        <span class="avatar grid place-items-center bg-gradient-to-br from-emerald-400 to-teal-500 text-white text-[11px] font-extrabold">SK</span>
                        <span class="avatar grid place-items-center bg-gradient-to-br from-amber-400 to-orange-500 text-white text-[11px] font-extrabold">TW</span>
                    </div>
                    <p class="text-sm text-slate-500"><span class="font-extrabold text-slate-800">12,000+ teams</span> already moved here</p>
                </div>
            </div>
            <div class="relative reveal reveal-delay-1 depth-layer">
                <div class="tilt depth-shadow rounded-3xl"><?php include 'partials/dashboard-mockup.php'; ?></div>
                <div class="float-card parallax absolute -left-6 -bottom-6 px-4 py-3 flex items-center gap-3 hidden sm:flex" data-depth="1.2">
                    <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 grid place-items-center"><i data-lucide="bot" class="w-5 h-5"></i></span>
                    <div><p class="text-xs font-extrabold text-slate-800">AI agent</p><p class="text-[11px] text-slate-400">Booked 3 demos overnight</p></div>
                </div>
                <div class="float-card parallax absolute -right-4 -top-5 px-4 py-3 flex items-center gap-3 hidden sm:flex" data-depth="1.8" style="animation-delay:-2.5s">
                    <span class="w-9 h-9 rounded-full bg-violet-100 text-violet-600 grid place-items-center"><i data-lucide="trending-up" class="w-5 h-5"></i></span>
                    <div><p class="text-xs font-extrabold text-slate-800">Revenue up 18%</p><p class="text-[11px] text-slate-400">this quarter</p></div>
                </div>
                <div class="float-card parallax absolute right-10 -bottom-10 px-4 py-3 items-center gap-3 hidden lg:flex" data-depth=".8" style="animation-delay:-1.2s">
                    <span class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 grid place-items-center"><i data-lucide="bell-ring" class="w-5 h-5"></i></span>
                    <div><p class="text-xs font-extrabold text-slate-800">Monitor</p><p class="text-[11px] text-slate-400">All systems normal</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LOGOS -->
<section class="border-y border-slate-100 bg-slate-50/50 py-10 overflow-hidden">
    <p class="text-center text-xs font-bold uppercase tracking-[.18em] text-slate-400 mb-7">Teams of every size run on Gofeit</p>
    <div class="marquee select-none items-center">
        <?php
        $logos = [['notion','Notion'],['shopify','Shopify'],['stripe','Stripe'],['figma','Figma'],['duolingo','Duolingo'],['airtable','Airtable'],['linear','Linear'],['loom','Loom'],['webflow','Webflow'],['vercel','Vercel'],['intercom','Intercom'],['asana','Asana']];
        for ($i=0; $i<2; $i++):
            foreach ($logos as [$file,$name]): ?>
            <span class="flex items-center gap-2.5 shrink-0 opacity-40 hover:opacity-80 transition"><img src="images/logos/<?= $file ?>.svg" alt="<?= $name ?>" class="w-6 h-6"><span class="text-lg font-extrabold text-slate-500"><?= $name ?></span></span>
            <?php endforeach;
        endfor; ?>
    </div>
</section>

<!-- INTERACTIVE SUITE EXPLORER -->
<section id="suite" class="max-w-7xl mx-auto px-6 py-24 scroll-mt-24">
    <div class="text-center max-w-2xl mx-auto reveal">
        <p class="section-eyebrow">The suite</p>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900">Pick an app. They all share the same brain.</h2>
        <p class="mt-4 text-slate-500">Start with what hurts most today. Every app you add already knows your customers, your money, and your people.</p>
    </div>

    <div class="mt-14 grid lg:grid-cols-[300px_1fr] gap-8 reveal" data-tabs>
        <div class="space-y-2">
            <?php
            $tabs = [
                ['crm','users','sky','Gofeit CRM','Sales and service'],
                ['mkt','megaphone','violet','Gofeit Marketing','Campaigns and journeys'],
                ['fin','wallet','emerald','Gofeit Finance','Invoices and books'],
                ['ppl','briefcase','amber','Gofeit People','Hiring and HR'],
                ['erp','boxes','rose','Gofeit ERP','Stock and orders'],
                ['mon','activity','indigo','Gofeit Monitor','Uptime and alerts'],
            ];
            foreach ($tabs as $i => [$id,$icon,$color,$name,$sub]): ?>
            <button class="suite-tab <?= $i===0?'active':'' ?>" data-target="panel-<?= $id ?>">
                <span class="w-9 h-9 rounded-lg bg-<?= $color ?>-100 text-<?= $color ?>-600 grid place-items-center shrink-0"><i data-lucide="<?= $icon ?>" class="w-4.5 h-4.5"></i></span>
                <span><?= $name ?><span class="block text-[11px] font-semibold text-slate-400"><?= $sub ?></span></span>
            </button>
            <?php endforeach; ?>
        </div>
        <div>
            <?php
            $panels = [
                ['crm','sky','Follow every deal from hello to handshake',
                 'A visual pipeline your reps actually update, plus service tools so support sees the same customer your sellers promised things to.',
                 [['bot','AI agents score leads and draft follow ups'],['kanban','Pipelines you can reshape in seconds'],['inbox','Email, chat, and social in one inbox']],
                 'Deals closed this month','42','$318k pipeline value'],
                ['mkt','violet','Campaigns that know which ones paid off',
                 'Build journeys, launch pages, and watch attribution connect every click to real revenue in your CRM. No guessing which channel worked.',
                 [['route','Drag and drop journey builder'],['pen-line','AI drafts emails and posts in your voice'],['target','Revenue attribution on every campaign']],
                 'Campaign return','4.6x','38,210 leads captured'],
                ['fin','emerald','Books that basically close themselves',
                 'Invoices go out, payments get matched, and cash flow stays live. Month end stops being a week of dread.',
                 [['receipt','One click invoices with payment links'],['bot','AI matches transactions and flags weird ones'],['landmark','Tax ready reports in every region']],
                 'Month end close','2 days','down from 9'],
                ['ppl','amber','HR your team will actually log into',
                 'Onboarding, time off, reviews, and an org chart that updates itself. People ops without the spreadsheet archaeology.',
                 [['user-plus','Onboarding checklists that run themselves'],['calendar','Time off and shifts in one calendar'],['award','Review cycles with goals built in']],
                 'Onboarding time','64% faster','180 employees onboard'],
                ['erp','rose','Stock, orders, and vendors without chaos',
                 'Inventory that knows what sales is promising. Reorder points, purchase orders, and fulfillment across every location.',
                 [['warehouse','Multi location inventory'],['file-text','Purchase orders without the email chains'],['line-chart','Demand forecasts tied to your pipeline']],
                 'Stockouts avoided','97%','1,240 SKUs tracked'],
                ['mon','indigo','See outages through your customers eyes',
                 'Uptime, logs, and alerts next to your business data. When checkout slows down, you see which customers feel it and what it costs.',
                 [['radar','Checks from 12 regions worldwide'],['scroll-text','Live logs with instant search'],['bell-ring','Alerts routed to whoever is on call']],
                 'Time to detect','38s','99.98% uptime'],
            ];
            foreach ($panels as $i => [$id,$color,$headline,$blurb,$feats,$stat,$big,$sub]): ?>
            <div id="panel-<?= $id ?>" class="tab-panel <?= $i===0?'active':'' ?>">
                <div class="card !p-0 overflow-hidden">
                    <div class="grid md:grid-cols-2">
                        <div class="p-8">
                            <h3 class="text-2xl font-extrabold text-slate-900"><?= $headline ?></h3>
                            <p class="mt-3 text-sm text-slate-500 leading-relaxed"><?= $blurb ?></p>
                            <ul class="mt-6 space-y-3.5">
                                <?php foreach ($feats as [$fi,$ft]): ?>
                                <li class="flex items-start gap-3 text-sm font-semibold text-slate-700"><span class="w-8 h-8 rounded-lg bg-<?= $color ?>-50 text-<?= $color ?>-500 grid place-items-center shrink-0"><i data-lucide="<?= $fi ?>" class="w-4 h-4"></i></span><span class="pt-1.5"><?= $ft ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?= ['crm'=>'crm','mkt'=>'marketing','fin'=>'finance','ppl'=>'people','erp'=>'erp','mon'=>'monitor'][$id] ?>" class="mt-7 inline-flex items-center gap-1.5 text-sm font-bold text-<?= $color ?>-600 hover:gap-3 transition-all">Explore <?= ['crm'=>'CRM','mkt'=>'Marketing','fin'=>'Finance','ppl'=>'People','erp'=>'ERP','mon'=>'Monitor'][$id] ?> <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                        </div>
                        <div class="bg-gradient-to-br from-<?= $color ?>-50 to-white p-8 border-l border-slate-100 flex flex-col justify-center">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider"><?= $stat ?></p>
                            <p class="mt-2 text-5xl font-extrabold text-slate-900"><?= $big ?></p>
                            <p class="text-sm font-semibold text-<?= $color ?>-600 mt-1"><?= $sub ?></p>
                            <div class="flex items-end gap-1.5 h-24 mt-8">
                                <?php foreach ([42,68,50,84,58,92,66,78,88,72] as $h): ?>
                                <div class="bar w-full" style="height:<?= $h ?>%"></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- HUMANS SECTION -->
<section class="bg-gradient-to-b from-slate-50 to-white border-y border-slate-100 py-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <div class="relative reveal">
            <div class="grid grid-cols-2 gap-4">
                <div class="photo-ring h-64"><img src="images/people/team-working.jpg" alt="The Gofeit team collaborating"></div>
                <div class="photo-ring h-64 mt-10"><img src="images/people/woman-office.jpg" alt="A teammate at work"></div>
            </div>
            <div class="float-card absolute left-1/2 -translate-x-1/2 -bottom-8 px-5 py-4 flex items-center gap-3">
                <img class="avatar !w-11 !h-11" src="images/team/adam.jpg" alt="James Hartley">
                <div><p class="text-sm font-extrabold text-slate-900">"Software should feel like a teammate."</p><p class="text-xs text-slate-400">James Hartley, founder</p></div>
            </div>
        </div>
        <div class="reveal reveal-delay-1">
            <p class="section-eyebrow">Why we exist</p>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">Built by people who were tired of exporting CSVs</h2>
            <p class="mt-5 text-slate-500 leading-relaxed">We ran an IT services company and watched smart people spend their Fridays copying numbers between five different tools. So we built the suite we wished existed. Real humans run every review call, answer every chat, and obsess over every pixel.</p>
            <div class="mt-8 grid grid-cols-2 gap-4">
                <div class="card !p-5 text-center"><p class="text-2xl font-extrabold text-slate-900"><span data-count="14">0</span></p><p class="text-xs font-semibold text-slate-400 mt-1">countries, one team</p></div>
                <div class="card !p-5 text-center"><p class="text-2xl font-extrabold text-slate-900"><span data-count="96" data-suffix="%">0</span></p><p class="text-xs font-semibold text-slate-400 mt-1">of chats answered in under 5 min</p></div>
            </div>
            <a href="about" class="btn-ghost mt-8">Meet the team <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
    </div>
</section>

<!-- AI SPOTLIGHT -->
<section class="bg-gradient-to-br from-indigo-600 via-violet-600 to-sky-500 py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 20% 30%, #fff 0 2px, transparent 2px),radial-gradient(circle at 80% 60%, #fff 0 2px, transparent 2px);background-size:120px 120px"></div>
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-14 items-center relative">
        <div class="reveal">
            <p class="section-eyebrow !bg-white/10 !border-white/25 !text-sky-100">Gofeit Intelligence</p>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-white leading-tight">AI agents that do the boring stuff, everywhere</h2>
            <p class="mt-5 text-indigo-100 leading-relaxed">Our agents live inside every app and they only do what you tell them to. They qualify leads, match payments, triage tickets, and nudge you when something looks off.</p>
            <ul class="mt-7 space-y-3 text-sm font-semibold text-white">
                <li class="flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-300"></i>You set the rules and approve what goes out</li>
                <li class="flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-300"></i>Every action is logged and easy to undo</li>
                <li class="flex items-center gap-3"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-300"></i>Agents hand off to a human the moment things get weird</li>
            </ul>
            <a href="features" class="mt-8 inline-flex items-center gap-2 bg-white text-indigo-700 font-bold px-6 py-3 rounded-full hover:-translate-y-1 transition shadow-lg">Meet the agents <i data-lucide="bot" class="w-5 h-5"></i></a>
        </div>
        <div class="space-y-4 reveal reveal-delay-1">
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-5 text-white flex gap-4 hover:bg-white/15 transition cursor-default"><i data-lucide="bot" class="w-8 h-8 text-emerald-300 shrink-0"></i><div><p class="font-bold text-sm">Sales Agent</p><p class="text-indigo-100 text-sm mt-1">Qualified 8 leads and booked 3 demos while your team slept.</p></div></div>
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-5 text-white flex gap-4 ml-8 hover:bg-white/15 transition cursor-default"><i data-lucide="bot" class="w-8 h-8 text-sky-300 shrink-0"></i><div><p class="font-bold text-sm">Finance Agent</p><p class="text-indigo-100 text-sm mt-1">Matched 214 transactions and set aside 2 duplicates for you to check.</p></div></div>
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-5 text-white flex gap-4 hover:bg-white/15 transition cursor-default"><i data-lucide="bot" class="w-8 h-8 text-amber-300 shrink-0"></i><div><p class="font-bold text-sm">Ops Agent</p><p class="text-indigo-100 text-sm mt-1">Caught an API slowdown and connected it to 12 open support tickets.</p></div></div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
        <div class="reveal"><p class="text-4xl font-extrabold text-slate-900"><span data-count="12000">0</span>+</p><p class="mt-2 text-sm font-semibold text-slate-500">teams onboard</p></div>
        <div class="reveal reveal-delay-1"><p class="text-4xl font-extrabold text-slate-900"><span data-count="99.98" data-suffix="%">0</span></p><p class="mt-2 text-sm font-semibold text-slate-500">uptime, guaranteed</p></div>
        <div class="reveal reveal-delay-2"><p class="text-4xl font-extrabold text-slate-900"><span data-count="4.2" data-suffix="M">0</span></p><p class="mt-2 text-sm font-semibold text-slate-500">chores done by AI each month</p></div>
        <div class="reveal reveal-delay-3"><p class="text-4xl font-extrabold text-slate-900"><span data-count="38" data-suffix="%">0</span></p><p class="mt-2 text-sm font-semibold text-slate-500">average software spend saved</p></div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="bg-slate-50 border-y border-slate-100 py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center reveal"><p class="section-eyebrow">Customers</p><h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900">People actually say nice things</h2></div>
        <div class="mt-14 grid md:grid-cols-3 gap-6">
            <?php
            $quotes = [
                ['We cancelled five subscriptions the week we moved in. Sales, finance, and support finally argue about strategy instead of whose spreadsheet is right.','Tobi Lütke','CEO, Shopify','TL','from-sky-400 to-blue-500'],
                ['The agents quietly handle lead triage and invoice matching. My team each got about a day a week back. Nobody wants to return it.','Luis von Ahn','CEO, Duolingo','LA','from-emerald-400 to-teal-500'],
                ['When checkout slows down I see which customers feel it and what it costs us. I honestly do not know how we ran things before.','Dylan Field','CEO, Figma','DF','from-violet-400 to-purple-500'],
            ];
            foreach ($quotes as $i => [$q,$name,$role,$ini,$grad]): ?>
            <figure class="card reveal reveal-delay-<?= $i ?> flex flex-col">
                <div class="flex gap-1 text-amber-400"><?php for($s=0;$s<5;$s++) echo '<i data-lucide="star" class="w-4 h-4 fill-current"></i>'; ?></div>
                <blockquote class="mt-4 text-slate-600 leading-relaxed text-sm flex-1">"<?= $q ?>"</blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    <span class="avatar grid place-items-center bg-gradient-to-br <?= $grad ?> text-white text-[11px] font-extrabold"><?= $ini ?></span>
                    <div><p class="font-bold text-sm text-slate-900"><?= $name ?></p><p class="text-xs text-slate-400"><?= $role ?></p></div>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="max-w-3xl mx-auto px-6 py-24">
    <div class="text-center reveal"><p class="section-eyebrow">FAQ</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Fair questions</h2></div>
    <div class="mt-10 space-y-3">
        <?php
        $faqs = [
            ['Can I start with just one app?','Absolutely. Most teams start with CRM or Finance, then add more when they feel the itch. Every new app plugs into the same data instantly.'],
            ['How much does it cost?','Per user per app, or one flat bundle for everything. The full suite costs less than three standalone tools. Details on the pricing page.'],
            ['Can I get my data out?','Anytime, one click, standard formats. It is your data. We would rather keep you with a great product than a locked door.'],
            ['What can the AI agents really do?','They run specific jobs you turn on, like qualifying leads or matching payments. You approve the important stuff and can undo anything.'],
            ['Will you help us move over?','Happily. Free guided migration from Salesforce, HubSpot, Zoho, QuickBooks, and 30 plus other platforms on every annual plan.'],
        ];
        foreach ($faqs as [$q,$a]): ?>
        <details class="faq-item card !p-0 reveal">
            <summary class="flex items-center justify-between px-6 py-4 font-bold text-slate-800 text-sm"><?= $q ?><i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i></summary>
            <p class="px-6 pb-5 text-sm text-slate-500 leading-relaxed"><?= $a ?></p>
        </details>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section class="max-w-5xl mx-auto px-6 pb-4">
    <div class="rounded-[2rem] bg-gradient-to-r from-sky-500 to-violet-600 p-12 text-center text-white reveal relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/10"></div>
        <h2 class="text-3xl sm:text-4xl font-extrabold relative">Give your team their Fridays back</h2>
        <p class="mt-4 text-sky-100 max-w-xl mx-auto relative">Start a free trial, or book a demo and we will rebuild your current stack inside Gofeit, live on the call.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4 relative">
            <a href="contact" class="bg-white text-indigo-700 font-bold px-7 py-3 rounded-full hover:-translate-y-1 transition shadow-lg inline-flex items-center gap-2">Start free trial <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            <a href="pricing" class="border-2 border-white/50 text-white font-bold px-7 py-3 rounded-full hover:bg-white/10 transition">See pricing</a>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

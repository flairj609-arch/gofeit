<?php
$page = '';
$title = 'Customers | Gofeit';
$desc = 'How 12,000+ teams run their business on Gofeit. Real stories, real numbers.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-14 text-center relative">
        <p class="section-eyebrow reveal">Customers</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 reveal">Teams that traded <span class="grad-text">ten tools for one</span></h1>
        <p class="mt-5 max-w-2xl mx-auto text-lg text-slate-500 reveal reveal-delay-1">From two person studios to four hundred person operations. Here is what happened after they moved in.</p>
    </div>
</section>

<!-- FEATURED STORY -->
<section class="max-w-6xl mx-auto px-6 pb-20">
    <div class="card !p-0 overflow-hidden reveal">
        <div class="grid lg:grid-cols-2">
            <div class="photo-ring !rounded-none h-full min-h-[320px]"><img src="images/people/team-working.jpg" alt="A customer team at work"></div>
            <div class="p-10 flex flex-col justify-center">
                <span class="inline-flex w-fit items-center gap-2 text-xs font-extrabold text-sky-700 bg-sky-50 border border-sky-100 px-3 py-1.5 rounded-full"><img src="images/logos/shopify.svg" class="w-3.5 h-3.5" alt="">SHOPIFY · ECOMMERCE TEAM</span>
                <h2 class="mt-5 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">"We cancelled five subscriptions the week we moved in."</h2>
                <p class="mt-4 text-slate-500 leading-relaxed text-sm">One of Shopify's partner teams ran Salesforce, HubSpot, QuickBooks, BambooHR, and Datadog. Five bills, five logins, and five versions of the truth. Now sales closes a deal, finance sees the invoice, and ops watches the deploy, all off the same record.</p>
                <div class="mt-7 grid grid-cols-3 gap-4 text-center">
                    <div><p class="text-2xl font-extrabold text-sky-600"><span data-count="38">0</span>%</p><p class="text-[11px] font-bold text-slate-400 uppercase mt-1">software spend cut</p></div>
                    <div><p class="text-2xl font-extrabold text-sky-600"><span data-count="6">0</span> wks</p><p class="text-[11px] font-bold text-slate-400 uppercase mt-1">full migration</p></div>
                    <div><p class="text-2xl font-extrabold text-sky-600"><span data-count="21">0</span> hrs</p><p class="text-[11px] font-bold text-slate-400 uppercase mt-1">saved weekly</p></div>
                </div>
                <figcaption class="mt-7 flex items-center gap-3 pt-6 border-t border-slate-100">
                    <span class="avatar grid place-items-center bg-gradient-to-br from-sky-400 to-blue-500 text-white text-[11px] font-extrabold">TL</span>
                    <div><p class="font-bold text-sm text-slate-900">Tobi Lütke</p><p class="text-xs text-slate-400">CEO, Shopify</p></div>
                </figcaption>
            </div>
        </div>
    </div>
</section>

<!-- STORY GRID -->
<section class="max-w-7xl mx-auto px-6 pb-20">
    <div class="grid md:grid-cols-2 gap-6">
        <?php
        $stories = [
            ['Duolingo','duolingo','sky','Consumer learning app · growth team',
             'ERP and Monitor replaced a legacy setup that needed a consultant just to run reports. Purchasing now follows the live sales pipeline.',
             [['32','%','fewer stockouts'],['9','','legacy tools retired']],
             'Luis von Ahn','CEO','LA','from-emerald-400 to-teal-500',
             'The agents quietly handle lead triage and invoice matching. My team each got about a day a week back.'],
            ['Figma','figma','violet','Design platform · platform team',
             'CRM, Marketing, and Monitor on one record. When checkout latency spiked, they saw exactly which customers felt it and emailed them first.',
             [['4.6','x','campaign return'],['38','s','incident detection']],
             'Dylan Field','CEO','DF','from-violet-400 to-purple-500',
             'When checkout slows down I see which customers feel it and what it costs. I do not know how we ran things before.'],
            ['Intercom','intercom','emerald','Customer messaging · finance team',
             'Finance went from a nine day close to two. The AI agent reconciles nightly and only flags what actually needs a human.',
             [['78','%','fewer late payments'],['2','','day close, was 9']],
             'Eoghan McCabe','CEO','EM','from-amber-400 to-orange-500',
             'Month end used to be a week of dread. Now it is a Tuesday afternoon review with coffee.'],
            ['Airtable','airtable','amber','No code database · people team',
             'People handles onboarding and reviews for a fully remote team. Nobody has asked where the PTO spreadsheet is in a year.',
             [['64','%','faster onboarding'],['96','%','approvals same day']],
             'Howie Liu','CEO','HL','from-rose-400 to-pink-500',
             'Our new hires are productive on day one because everything they need is already waiting for them.'],
        ];
        foreach ($stories as $i => [$co,$logo,$color,$tag,$story,$metrics,$name,$role,$ini,$grad,$quote]): ?>
        <article class="card reveal reveal-delay-<?= $i%2 ?> flex flex-col">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-lg bg-<?= $color ?>-100 grid place-items-center p-2"><img src="images/logos/<?= $logo ?>.svg" alt="<?= $co ?> logo" class="w-full h-full object-contain"></span>
                <div><p class="font-extrabold text-slate-900"><?= $co ?></p><p class="text-[11px] text-slate-400 font-semibold"><?= $tag ?></p></div>
            </div>
            <p class="mt-4 text-sm text-slate-500 leading-relaxed"><?= $story ?></p>
            <blockquote class="mt-4 text-sm text-slate-700 italic border-l-3 border-<?= $color ?>-300 pl-4 leading-relaxed" style="border-left-width:3px">"<?= $quote ?>"</blockquote>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <?php foreach ($metrics as [$n,$s,$l]): ?>
                <div class="rounded-xl bg-slate-50 p-3 text-center"><p class="text-xl font-extrabold text-<?= $color ?>-600"><?= $n ?><?= $s ?></p><p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5"><?= $l ?></p></div>
                <?php endforeach; ?>
            </div>
            <figcaption class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-3">
                <span class="avatar grid place-items-center bg-gradient-to-br <?= $grad ?> text-white text-[11px] font-extrabold"><?= $ini ?></span>
                <div><p class="font-bold text-sm text-slate-900"><?= $name ?></p><p class="text-xs text-slate-400"><?= $role ?>, <?= $co ?></p></div>
            </figcaption>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- WALL -->
<section class="bg-slate-50 border-y border-slate-100 py-16">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-slate-400 reveal">And about 11,996 more</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3 reveal">
            <?php foreach ([['linear','Linear'],['loom','Loom'],['webflow','Webflow'],['vercel','Vercel'],['asana','Asana'],['calendly','Calendly'],['dropbox','Dropbox'],['trello','Trello'],['zendesk','Zendesk'],['zoom','Zoom'],['hubspot','HubSpot'],['notion','Notion']] as [$file,$c]): ?>
            <span class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-500 inline-flex items-center gap-2 hover:border-sky-300 hover:-translate-y-0.5 transition"><img src="images/logos/<?= $file ?>.svg" alt="<?= $c ?>" class="w-3.5 h-3.5"><?= $c ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="max-w-5xl mx-auto px-6 py-20">
    <div class="rounded-[2rem] bg-gradient-to-r from-sky-500 to-violet-600 p-12 text-center text-white reveal relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/10"></div>
        <h2 class="text-3xl font-extrabold relative">Your story could be next</h2>
        <p class="mt-3 text-sky-100 max-w-md mx-auto relative">Start free, migrate in weeks, and join the wall.</p>
        <a href="contact" class="mt-7 inline-flex items-center gap-2 bg-white text-indigo-700 font-bold px-7 py-3 rounded-full hover:-translate-y-1 transition shadow-lg relative">Start free trial <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

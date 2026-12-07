<?php
$page = 'features';
$title = 'Gofeit vs the rest | Gofeit';
$desc = 'How the Gofeit suite compares to stitching together Salesforce, HubSpot, Zoho, and the rest.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-14 text-center relative">
        <p class="section-eyebrow reveal">The honest comparison</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 reveal">Stack of tools, or <span class="grad-text grad-anim">one suite?</span></h1>
        <p class="mt-5 max-w-2xl mx-auto text-lg text-slate-500 reveal reveal-delay-1">We are biased, obviously. But the maths below is why 12,000 teams switched anyway.</p>
    </div>
</section>

<!-- VS TABLE -->
<section class="max-w-5xl mx-auto px-6 pb-20">
    <div class="card !p-0 overflow-hidden reveal card-glow">
        <div class="grid grid-cols-[1.4fr_1fr_1fr] text-xs sm:text-sm">
            <div class="p-4 sm:p-5 font-extrabold text-slate-400 uppercase tracking-wide text-[10px] sm:text-xs"></div>
            <div class="p-4 sm:p-5 font-extrabold text-slate-900 flex items-center gap-2 bg-sky-50/60 border-x border-sky-100"><span class="w-6 h-6 rounded-lg bg-gradient-to-br from-sky-400 to-violet-500 grid place-items-center text-white"><i data-lucide="layers" class="w-3 h-3"></i></span>Gofeit Suite</div>
            <div class="p-4 sm:p-5 font-extrabold text-slate-400">Typical stack<span class="hidden sm:inline font-semibold text-slate-300"> (SF+HS+QB+more)</span></div>
            <?php
            $rows = [
                ['Monthly cost per user','~$79, everything','~$300+ across tools'],
                ['Shared customer record','Native, real time','Sync jobs and prayers'],
                ['AI agents','Built into every app','Bolt-ons or extra licenses'],
                ['Support seen by sales','Same screen','Ask engineering for a report'],
                ['Incident cost visibility','Revenue linked automatically','A dashboard nobody opens'],
                ['Implementation','Afternoon','Weeks, plus a consultant'],
                ['Logins to manage','One','Five plus an SSO bill'],
                ['Your data','Export in one click','Spread across five vendors'],
            ];
            foreach ($rows as $i => [$feat,$vas,$them]): ?>
            <div class="p-4 sm:p-5 font-bold text-slate-700 border-t border-slate-100"><?= $feat ?></div>
            <div class="p-4 sm:p-5 border-t border-sky-100 bg-sky-50/60 border-x font-semibold text-slate-800 flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i><?= $vas ?></div>
            <div class="p-4 sm:p-5 border-t border-slate-100 font-semibold text-slate-400 flex items-start gap-2"><i data-lucide="minus-circle" class="w-4 h-4 text-slate-300 shrink-0 mt-0.5"></i><?= $them ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- HEAD TO HEAD -->
<section class="bg-slate-50 border-y border-slate-100 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center reveal"><p class="section-eyebrow">Head to head</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Where each option wins</h2><p class="mt-3 text-slate-500">Told straight. They are good tools. They are just five of them.</p></div>
        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <?php
            $battles = [
                ['salesforce','Salesforce','sky','Enterprise muscle, legendary ecosystem',
                 ['Deep enterprise features and a decade of add-ons','If you have a Salesforce admin on staff, it sings'],
                 ['Costs 3 to 5x more once you add what Gofeit includes','Your team will need training just to update a field']],
                ['hubspot','HubSpot','violet','Marketing polish, generous free tier',
                 ['Best free CRM on the market, genuinely','Marketing tools are top shelf'],
                 ['The free tier ends and the contact pricing climbs fast','Service, ops, and finance still need other tools']],
                ['zoho','Zoho','emerald','Massive suite, small price',
                 ['The only other true suite at this price','Every business function covered somewhere'],
                 ['UI feels a decade behind, apps feel stitched','Support and documentation lag the feature list']],
            ];
            foreach ($battles as $i => [$logo,$name,$color,$tag,$wins,$loses]): ?>
            <div class="card reveal reveal-delay-<?= $i ?> flex flex-col">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-<?= $color ?>-100 grid place-items-center p-2"><img src="images/logos/<?= $logo ?>.svg" alt="<?= $name ?>" class="w-full h-full object-contain"></span>
                    <div><p class="font-extrabold text-slate-900">Gofeit vs <?= $name ?></p><p class="text-[11px] text-slate-400 font-semibold"><?= $tag ?></p></div>
                </div>
                <div class="mt-5 space-y-2.5 text-xs flex-1">
                    <p class="font-extrabold text-slate-400 uppercase tracking-wider text-[10px]">Where they win</p>
                    <?php foreach ($wins as $w): ?><p class="flex gap-2 text-slate-500"><i data-lucide="thumbs-up" class="w-3.5 h-3.5 text-slate-300 shrink-0 mt-0.5"></i><?= $w ?></p><?php endforeach; ?>
                    <p class="font-extrabold text-<?= $color ?>-500 uppercase tracking-wider text-[10px] pt-2">Where Gofeit wins</p>
                    <?php foreach ($loses as $l): ?><p class="flex gap-2 text-slate-700 font-semibold"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-500 shrink-0 mt-0.5"></i><?= $l ?></p><?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- THE MATH -->
<section class="max-w-5xl mx-auto px-6 py-20">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div class="reveal">
            <p class="section-eyebrow">The maths</p>
            <h2 class="mt-4 text-3xl font-extrabold text-slate-900">What a 20 person team actually pays</h2>
            <p class="mt-4 text-slate-500 leading-relaxed">List prices, annual billing, equivalent tiers. Your stack may vary, but the shape never does.</p>
        </div>
        <div class="space-y-3 reveal reveal-delay-1">
            <?php
            $costs = [
                ['Gofeit Suite','79',79,'from-sky-400 to-violet-500'],
                ['Salesforce + Service','165',165,'from-slate-300 to-slate-400'],
                ['HubSpot Pro seats','90',90,'from-slate-300 to-slate-400'],
                ['QuickBooks','30',30,'from-slate-300 to-slate-400'],
                ['HR tool','12',12,'from-slate-300 to-slate-400'],
                ['Monitoring','21',21,'from-slate-300 to-slate-400'],
            ];
            foreach ($costs as $i => [$label,$price,$w,$grad]): ?>
            <div class="flex items-center gap-3 text-xs">
                <span class="w-40 font-bold <?= $i===0?'text-sky-700':'text-slate-500' ?> truncate"><?= $label ?></span>
                <div class="flex-1 h-8 rounded-lg bg-slate-50 overflow-hidden"><div class="h-full rounded-lg bg-gradient-to-r <?= $grad ?> bar" style="width:<?= min($w/1.7,100) ?>%"></div></div>
                <span class="w-14 text-right font-extrabold <?= $i===0?'text-sky-700':'text-slate-400' ?>">$<?= $price ?></span>
            </div>
            <?php endforeach; ?>
            <p class="text-xs text-slate-400 pt-1 text-right">per user, per month · the stack adds up to <span class="font-extrabold text-rose-500">$318</span> vs <span class="font-extrabold text-sky-600">$79</span></p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="max-w-5xl mx-auto px-6 pb-4">
    <div class="rounded-[2rem] bg-gradient-to-r from-sky-500 to-violet-600 p-12 text-center text-white reveal relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/10"></div>
        <h2 class="text-3xl sm:text-4xl font-extrabold relative">Run the comparison yourself</h2>
        <p class="mt-4 text-sky-100 max-w-xl mx-auto relative">Book a demo, bring your current invoices, and we will do the maths live on the call.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4 relative">
            <a href="contact" class="bg-white text-indigo-700 font-bold px-7 py-3 rounded-full hover:-translate-y-1 transition shadow-lg inline-flex items-center gap-2">Book the maths call <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            <a href="demo" class="border-2 border-white/50 text-white font-bold px-7 py-3 rounded-full hover:bg-white/10 transition">Try the demo first</a>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

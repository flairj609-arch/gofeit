<?php
$page = '';
$title = 'Resources | Gofeit';
$desc = 'Guides, playbooks, and honest opinions about running a business on one platform.';
$posts = [
    ['one-platform-myth','sky','Playbook','The one platform myth, and why it is mostly true','Everyone promises one platform. Here is what actually makes it work: a shared data model, not a bundle discount.','Charlotte Hayes','images/team/samantha-hill.jpg','6 min','images/blog/cover-platform.jpg'],
    ['ai-agents-rules','violet','Guide','Setting rules for AI agents so they stay helpful','Autonomy is a dial, not a switch. The exact approval settings our customers use for sales, finance, and support agents.','Harry Shaw','images/team/christopher.jpg','8 min','images/blog/cover-ai.jpg'],
    ['killed-the-csv','emerald','Story','How we killed the Friday CSV ritual','Our own ops team used to spend five hours a week moving numbers between tools. This is the before and after.','James Hartley','images/team/adam.jpg','5 min','images/blog/cover-csv.jpg'],
    ['crm-hygiene','sky','Playbook','CRM hygiene your reps will actually keep','Pipeline rot kills forecasts. Four automations that keep your CRM clean without nagging anyone.','Emily Clarke','images/team/kerries-smith.jpg','7 min','images/blog/cover-crm.jpg'],
    ['month-end-two-days','emerald','Guide','Close the month in two days: the checklist','The exact workflow the Shopify partner team uses, from nightly reconciliation to the Tuesday review meeting.','Sophie Turner','images/team/StockCake-Businesswoman_Overlooking_City-1077101-medium.jpg','9 min','images/blog/cover-finance.jpg'],
    ['observability-revenue','indigo','Playbook','Attach a price tag to every incident','Uptime metrics mean more when they come with affected customers and revenue. How to wire it up.','Oliver Bennett','images/team/vincent.jpg','6 min','images/blog/cover-monitor.jpg'],
];
include 'partials/header.php';
?>
<section class="hero-glow">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="blob w-80 h-80 bg-sky-300 -top-10 -left-20"></div>
    <div class="blob w-72 h-72 bg-violet-300 top-24 -right-16" style="animation-delay:-5s"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-14 text-center relative">
        <p class="section-eyebrow reveal">Resources</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 reveal">Notes from <span class="grad-text grad-anim">the trenches</span></h1>
        <p class="mt-5 max-w-xl mx-auto text-lg text-slate-500 reveal reveal-delay-1">Guides, playbooks, and honest opinions about running a whole business on one platform. Written by the people who build it.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 pb-24">
    <!-- Featured -->
    <a href="article?slug=<?= $posts[0][0] ?>" class="card !p-0 overflow-hidden reveal grid lg:grid-cols-2 group card-glow">
        <div class="relative overflow-hidden min-h-[280px]">
            <img src="<?= $posts[0][8] ?>" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-sky-900/40 to-transparent"></div>
            <span class="absolute bottom-4 left-4 text-[11px] font-extrabold uppercase tracking-widest text-white bg-white/20 backdrop-blur px-3 py-1.5 rounded-full border border-white/30">Featured</span>
        </div>
        <div class="p-10 flex flex-col justify-center">
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-sky-600"><?= $posts[0][2] ?></span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 group-hover:text-sky-600 transition leading-tight"><?= $posts[0][3] ?></h2>
            <p class="mt-3 text-sm text-slate-500 leading-relaxed"><?= $posts[0][4] ?></p>
            <div class="mt-6 flex items-center gap-3">
                <img class="avatar !w-10 !h-10" src="<?= $posts[0][6] ?>" alt="<?= $posts[0][5] ?>">
                <div><p class="font-bold text-sm text-slate-900"><?= $posts[0][5] ?></p><p class="text-xs text-slate-400"><?= $posts[0][7] ?> read</p></div>
            </div>
        </div>
    </a>

    <!-- Grid -->
    <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach (array_slice($posts,1) as $i => [$slug,$color,$cat,$t,$ex,$author,$img,$time,$cover]): ?>
        <a href="article?slug=<?= $slug ?>" class="card !p-0 overflow-hidden reveal reveal-delay-<?= $i%3 ?> group flex flex-col card-glow">
            <div class="relative h-44 overflow-hidden">
                <img src="<?= $cover ?>" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/35 to-transparent"></div>
                <span class="absolute bottom-3 left-3 text-[10px] font-extrabold uppercase tracking-widest text-white bg-<?= $color ?>-500/90 px-2.5 py-1 rounded-full"><?= $cat ?></span>
            </div>
            <div class="p-6 flex flex-col flex-1">
                <h3 class="font-extrabold text-slate-900 group-hover:text-<?= $color ?>-600 transition leading-snug"><?= $t ?></h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed flex-1"><?= $ex ?></p>
                <div class="mt-5 flex items-center gap-2.5">
                    <img class="avatar !w-8 !h-8 !border-2" src="<?= $img ?>" alt="<?= $author ?>">
                    <p class="text-xs font-bold text-slate-700"><?= $author ?> <span class="font-semibold text-slate-400">· <?= $time ?></span></p>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <!-- Newsletter -->
    <div class="mt-16 rounded-[2rem] bg-gradient-to-r from-sky-500 to-violet-600 p-10 sm:p-12 text-center text-white reveal relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/10"></div>
        <h2 class="text-2xl sm:text-3xl font-extrabold relative">One useful email, every Tuesday</h2>
        <p class="mt-3 text-sky-100 max-w-md mx-auto relative">No fluff, no funnels. Just the playbooks we are using ourselves.</p>
        <form class="js-formsubmit mt-7 flex flex-col sm:flex-row gap-3 max-w-md mx-auto relative" data-thanks="You are on the list. See you Tuesday." autocomplete="off">
            <input type="hidden" name="_subject" value="Newsletter subscription">
            <input type="hidden" name="_template" value="table">
            <input type="hidden" name="_captcha" value="false">
            <input type="hidden" name="_honey" value="">
            <input required type="email" name="email" aria-label="Email address" class="flex-1 rounded-full px-5 py-3 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-white/30">
            <button class="bg-white text-indigo-700 font-bold px-6 py-3 rounded-full hover:-translate-y-0.5 transition shadow-lg">Subscribe</button>
        </form>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

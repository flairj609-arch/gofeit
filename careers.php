<?php
$page = 'about';
$title = 'Careers | Gofeit';
$desc = 'Join Gofeit. Remote first team building the suite businesses run on. See open roles and how we work.';
$jobs = require 'partials/job-postings.php';
$base = '/';
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="blob w-80 h-80 bg-violet-300 -top-10 -left-16"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-14 grid lg:grid-cols-2 gap-14 items-center relative">
        <div>
            <p class="section-eyebrow reveal">Careers</p>
            <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight reveal">Do the best work of your life, <span class="grad-text">in your slippers</span></h1>
            <p class="mt-5 text-lg text-slate-500 leading-relaxed reveal reveal-delay-1">We are a remote first team across 14 countries building the suite 12,000 businesses run on. Small teams, real ownership, and customers who write us thank you notes.</p>
            <div class="mt-8 flex flex-wrap gap-4 reveal reveal-delay-2">
                <a href="/careers/#roles" class="btn-primary">See open roles <i data-lucide="arrow-down" class="w-4 h-4"></i></a>
                <a href="/careers/#life" class="btn-ghost">Life at Gofeit</a>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 reveal reveal-delay-1">
            <div class="photo-ring h-56"><img src="images/people/team-working.jpg" alt="Team collaborating"></div>
            <div class="photo-ring h-56 mt-8"><img src="images/people/woman-office.jpg" alt="Teammate at work"></div>
        </div>
    </div>
</section>

<!-- PERKS -->
<section id="life" class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">
    <div class="text-center reveal"><p class="section-eyebrow">The deal</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">How we treat our humans</h2></div>
    <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $perks = [
            ['globe','sky','Remote first, always','Work from wherever your WiFi behaves. HQ in London. Teammates on every continent.'],
            ['calendar-heart','violet','Actually flexible hours','Results over seat time. School pickup at 3pm? That is just Tuesday.'],
            ['graduation-cap','amber','$2,500 learning budget','Courses, books, conferences. Spend it on getting better at what you love.'],
            ['plane','emerald','Team retreats','Twice a year we all land somewhere sunny and argue about roadmaps in person.'],
            ['heart-pulse','rose','Health covered','Medical, dental, and mental health support for you and your family.'],
            ['laptop','indigo','Gear you choose','Top spec laptop, monitor, chair, whatever makes your setup sing. On us.'],
            ['trending-up','sky','Real equity','Everyone who builds the company owns a piece of the company.'],
            ['palmtree','violet','25 days off, minimum','Plus local holidays and a company wide recharge week every August.'],
        ];
        foreach ($perks as $i => [$icon,$color,$name,$blurb]): ?>
        <div class="card reveal reveal-delay-<?= $i%4 ?>">
            <span class="w-11 h-11 rounded-xl bg-<?= $color ?>-100 text-<?= $color ?>-600 grid place-items-center"><i data-lucide="<?= $icon ?>" class="w-5 h-5"></i></span>
            <h3 class="mt-4 font-extrabold text-slate-900 text-sm"><?= $name ?></h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed"><?= $blurb ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- OPEN ROLES -->
<section id="roles" class="bg-slate-50 border-y border-slate-100 py-20 scroll-mt-24">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center reveal"><p class="section-eyebrow">Open roles</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Where you could fit</h2></div>
        <div class="mt-12 space-y-4">
            <?php foreach ($jobs as $i => $job): ?>
            <a href="careers/<?= $job['slug'] ?>" class="card !p-5 flex items-center gap-4 reveal reveal-delay-<?= $i%3 ?> group">
                <span class="w-11 h-11 rounded-xl bg-<?= $job['color'] ?>-100 text-<?= $job['color'] ?>-600 grid place-items-center shrink-0"><i data-lucide="<?= $job['icon'] ?>" class="w-5 h-5"></i></span>
                <div class="flex-1 min-w-0">
                    <p class="font-extrabold text-slate-900 group-hover:text-sky-600 transition"><?= $job['title'] ?></p>
                    <p class="text-xs text-slate-400 mt-0.5"><?= $job['dept'] ?> · <?= $job['location'] ?> · <?= $job['type'] ?></p>
                </div>
                <?php if ($job['open']): ?>
                <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 rounded-full px-3 py-1 shrink-0">Applications open</span>
                <?php else: ?>
                <span class="text-[11px] font-bold text-slate-400 bg-slate-100 rounded-full px-3 py-1 shrink-0">Closed</span>
                <?php endif; ?>
                <i data-lucide="arrow-right" class="w-5 h-5 text-slate-300 group-hover:text-sky-500 group-hover:translate-x-1 transition shrink-0"></i>
            </a>
            <?php endforeach; ?>
        </div>
        <p class="mt-8 text-center text-sm text-slate-400 reveal">Applications are currently closed for all roles except <a href="careers/customer-success-manager" class="font-bold text-emerald-600">Customer Success Manager</a>. Nothing fits? We keep a warm pile of interesting people. <a href="contact" class="font-bold text-sky-600">Say hello anyway</a> or email <a href="mailto:careers@gofeit.com" class="font-bold text-sky-600">careers@gofeit.com</a>.</p>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

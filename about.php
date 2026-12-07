<?php
$page = 'about';
$title = 'About | Gofeit';
$desc = 'Meet the humans behind Gofeit, the suite that keeps your whole business in sync.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="blob w-80 h-80 bg-amber-200 -top-10 right-0"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-16 text-center relative reveal">
        <p class="section-eyebrow">About us</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900">Software should feel like <span class="grad-text">a teammate</span></h1>
        <p class="mt-5 max-w-2xl mx-auto text-lg text-slate-500">Gofeit started with a simple grumble: smart people were spending Fridays copying numbers between five different tools. We built the suite that makes that stop.</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-6 pb-8">
    <div class="grid md:grid-cols-3 gap-4 reveal">
        <div class="photo-ring h-72 md:col-span-2"><img src="images/people/team-meeting.jpg" alt="The Gofeit team planning together"></div>
        <div class="photo-ring h-72"><img src="images/people/woman-office.jpg" alt="A teammate focused at work"></div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-14">
    <div class="grid md:grid-cols-3 gap-6">
        <?php
        $values = [
            ['compass','sky','One story, not five','Every app reads and writes the same records. When sales closes a deal, finance already knows. Nobody retypes anything.'],
            ['sun','amber','Bright on purpose','We design for clarity first, then add depth. Software people enjoy using is software people actually use.'],
            ['bot','violet','AI with a job description','Our agents do specific, boring jobs brilliantly. You set the rules, approve what matters, and can undo anything.'],
        ];
        foreach ($values as $i => [$icon,$color,$name,$blurb]): ?>
        <div class="card reveal reveal-delay-<?= $i ?>">
            <span class="icon-chip bg-<?= $color ?>-500"><i data-lucide="<?= $icon ?>" class="w-6 h-6"></i></span>
            <h3 class="mt-5 font-extrabold text-lg text-slate-900"><?= $name ?></h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed"><?= $blurb ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-slate-50 border-y border-slate-100 py-20">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center reveal"><p class="section-eyebrow">The journey</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">From services firm to suite</h2></div>
        <div class="mt-12">
            <?php
            $timeline = [
                ['2019','The grumble','Gofeit begins as an IT services firm. We keep watching clients drown in disconnected tools and start sketching an alternative.'],
                ['2021','Gofeit CRM ships','Our first app. A CRM built around one customer record instead of just a pipeline.'],
                ['2023','The suite grows','Marketing, Finance, and People join, all reading the same data CRM already had.'],
                ['2025','Agents and Monitor','AI agents go live across the suite. Monitor adds cloud visibility with business context attached.'],
                ['Today','12,000 teams','One suite quietly running sales, service, marketing, books, people, and infrastructure.'],
            ];
            foreach ($timeline as $i => [$year,$event,$blurb]): ?>
            <div class="flex gap-6 reveal">
                <div class="flex flex-col items-center">
                    <span class="w-12 h-12 rounded-full bg-gradient-to-br from-sky-400 to-violet-500 text-white grid place-items-center text-[11px] font-extrabold shrink-0 shadow-lg shadow-violet-200"><?= $year ?></span>
                    <?php if ($i < count($timeline)-1): ?><span class="w-0.5 flex-1 bg-gradient-to-b from-sky-200 to-violet-200"></span><?php endif; ?>
                </div>
                <div class="pb-10"><p class="font-extrabold text-slate-900"><?= $event ?></p><p class="mt-1 text-sm text-slate-500 leading-relaxed max-w-lg"><?= $blurb ?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center reveal"><p class="section-eyebrow">The humans</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Faces behind the pixels</h2><p class="mt-3 text-slate-500 max-w-xl mx-auto">A distributed crew across 14 countries, unusually obsessed with saving you clicks.</p></div>
    <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php
        $team = [
            ['images/team/adam.jpg','James Hartley','Founder & CEO'],
            ['images/team/samantha-hill.jpg','Charlotte Hayes','Head of Product'],
            ['images/team/vincent.jpg','Oliver Bennett','Engineering Lead'],
            ['images/team/kerries-smith.jpg','Emily Clarke','Design Lead'],
            ['images/team/StockCake-Businesswoman_Overlooking_City-1077101-medium.jpg','Sophie Turner','Customer Success'],
            ['images/team/christopher.jpg','Harry Shaw','AI Research'],
            ['images/people/team-working.jpg','The whole crew','14 countries'],
        ];
        foreach ($team as $i => [$img,$name,$role]): ?>
        <div class="text-center reveal reveal-delay-<?= $i%3 ?> group">
            <div class="photo-ring aspect-square"><img src="<?= $img ?>" alt="<?= $name ?>" class="group-hover:scale-105 transition duration-500"></div>
            <p class="mt-3 font-extrabold text-sm text-slate-900"><?= $name ?></p>
            <p class="text-xs text-slate-400"><?= $role ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="careers" class="bg-gradient-to-br from-sky-500 to-violet-600 py-20 scroll-mt-24">
    <div class="max-w-5xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
        <div class="reveal">
            <p class="section-eyebrow !bg-white/10 !border-white/25 !text-sky-100">Careers</p>
            <h2 class="mt-4 text-3xl font-extrabold text-white">Come build the suite businesses run on</h2>
            <p class="mt-4 text-sky-100 leading-relaxed">We ship fast, write things down, and measure success in customer smiles rather than tickets closed. Remote first, humans always.</p>
            <a href="contact" class="mt-7 inline-flex items-center gap-2 bg-white text-indigo-700 font-bold px-6 py-3 rounded-full hover:-translate-y-1 transition shadow-lg">See open roles <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <div class="grid grid-cols-2 gap-4 reveal reveal-delay-1">
            <?php foreach ([['globe','14 countries'],['heart-handshake','12k customers'],['zap','Weekly releases'],['graduation-cap','Learning budget']] as [$icon,$label]): ?>
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 text-center"><i data-lucide="<?= $icon ?>" class="w-8 h-8 mx-auto text-white"></i><p class="mt-3 font-bold text-sm text-white"><?= $label ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

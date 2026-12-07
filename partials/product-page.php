<?php
// Expects $p = [slug, name, icon, color, tagline, headline, sub, perks[[icon,title,body]], steps[[title,body]], stats[[num,suffix,label]], personas[[icon,title,body]], faqs[[q,a]]]
$c = $p['color'];
?>
<!-- HERO -->
<section class="hero-glow">
    <div class="blob w-80 h-80 bg-<?= $c ?>-300 -top-10 -right-16"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-16 grid lg:grid-cols-2 gap-14 items-center relative">
        <div>
            <span class="section-eyebrow reveal"><i data-lucide="<?= $p['icon'] ?>" class="w-3.5 h-3.5"></i> <?= $p['name'] ?></span>
            <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.08] reveal"><?= $p['headline'] ?></h1>
            <p class="mt-5 text-lg text-slate-500 leading-relaxed reveal reveal-delay-1"><?= $p['sub'] ?></p>
            <div class="mt-8 flex flex-wrap gap-4 reveal reveal-delay-2">
                <a href="contact" class="btn-primary">Start free trial <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                <a href="pricing" class="btn-ghost">See pricing</a>
            </div>
            <p class="mt-5 text-xs font-semibold text-slate-400 reveal reveal-delay-3">Free 14 day trial · part of the Gofeit suite · works alone or with every other app</p>
        </div>
        <div class="reveal reveal-delay-1">
            <div class="app-window tilt">
                <div class="app-window-bar"><span class="app-dot bg-rose-400"></span><span class="app-dot bg-amber-400"></span><span class="app-dot bg-emerald-400"></span><span class="ml-3 text-xs font-semibold text-slate-400"><?= $p['slug'] ?>.gofeit.com</span></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-slate-800 text-sm"><?= $p['mock']['stat'] ?></p>
                        <span class="text-[10px] font-bold text-<?= $c ?>-700 bg-<?= $c ?>-50 px-2.5 py-1 rounded-full uppercase tracking-wide">Live</span>
                    </div>
                    <p class="mt-2 text-4xl font-extrabold text-slate-900"><?= $p['mock']['big'] ?></p>
                    <p class="text-xs font-semibold text-<?= $c ?>-600"><?= $p['mock']['sub'] ?></p>
                    <div class="flex items-end gap-1.5 h-24 mt-6">
                        <?php foreach ($p['mock']['bars'] as $h): ?><div class="bar w-full" style="height:<?= $h ?>%"></div><?php endforeach; ?>
                    </div>
                    <div class="mt-5 space-y-2 text-xs">
                        <?php foreach ($p['mock']['rows'] as [$ri,$rt,$rb,$bc]): ?>
                        <div class="flex items-center gap-2 rounded-lg border border-slate-100 px-3 py-2"><i data-lucide="<?= $ri ?>" class="w-4 h-4 text-<?= $bc ?>-500 shrink-0"></i><span class="font-semibold text-slate-700"><?= $rt ?></span><span class="ml-auto font-bold text-<?= $bc ?>-600 bg-<?= $bc ?>-50 px-2 py-0.5 rounded text-[10px]"><?= $rb ?></span></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PERKS -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center max-w-2xl mx-auto reveal">
        <p class="section-eyebrow">What you get</p>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900"><?= $p['perksHeadline'] ?></h2>
    </div>
    <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($p['perks'] as $i => [$pi,$pt,$pb]): ?>
        <div class="card reveal reveal-delay-<?= $i%3 ?>">
            <span class="icon-chip bg-<?= $c ?>-500"><i data-lucide="<?= $pi ?>" class="w-6 h-6"></i></span>
            <h3 class="mt-5 font-extrabold text-lg text-slate-900"><?= $pt ?></h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed"><?= $pb ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="bg-slate-50 border-y border-slate-100 py-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center reveal"><p class="section-eyebrow">How it feels</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Up and running in an afternoon</h2></div>
        <div class="mt-12 grid md:grid-cols-3 gap-8">
            <?php foreach ($p['steps'] as $i => [$st,$sb]): ?>
            <div class="text-center reveal reveal-delay-<?= $i ?>">
                <span class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-<?= $c ?>-400 to-<?= $c ?>-600 text-white grid place-items-center text-xl font-extrabold shadow-lg shadow-<?= $c ?>-200"><?= $i+1 ?></span>
                <h3 class="mt-5 font-extrabold text-slate-900"><?= $st ?></h3>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed max-w-xs mx-auto"><?= $sb ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- STATS BAND -->
<section class="bg-gradient-to-r from-<?= $c ?>-500 to-<?= $c ?>-600 py-16">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center text-white">
        <?php foreach ($p['stats'] as $i => [$num,$suffix,$label]): ?>
        <div class="reveal reveal-delay-<?= $i ?>"><p class="text-4xl font-extrabold"><span data-count="<?= $num ?>">0</span><?= $suffix ?></p><p class="mt-2 text-sm font-semibold text-<?= $c ?>-100"><?= $label ?></p></div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PERSONAS -->
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center reveal"><p class="section-eyebrow">Who it is for</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Different teams, same app</h2></div>
    <div class="mt-12 grid md:grid-cols-3 gap-6">
        <?php foreach ($p['personas'] as $i => [$pi,$pt,$pb]): ?>
        <div class="card reveal reveal-delay-<?= $i ?>">
            <span class="w-11 h-11 rounded-full bg-<?= $c ?>-100 text-<?= $c ?>-600 grid place-items-center"><i data-lucide="<?= $pi ?>" class="w-5 h-5"></i></span>
            <h3 class="mt-4 font-extrabold text-slate-900"><?= $pt ?></h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed"><?= $pb ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- FAQ -->
<section class="max-w-3xl mx-auto px-6 pb-20">
    <div class="text-center reveal"><p class="section-eyebrow">FAQ</p><h2 class="mt-4 text-3xl font-extrabold text-slate-900">Asked a lot</h2></div>
    <div class="mt-10 space-y-3">
        <?php foreach ($p['faqs'] as [$q,$a]): ?>
        <details class="faq-item card !p-0 reveal">
            <summary class="flex items-center justify-between px-6 py-4 font-bold text-slate-800 text-sm"><?= $q ?><i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i></summary>
            <p class="px-6 pb-5 text-sm text-slate-500 leading-relaxed"><?= $a ?></p>
        </details>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section class="max-w-5xl mx-auto px-6 pb-4">
    <div class="rounded-[2rem] bg-gradient-to-r from-<?= $c ?>-500 to-<?= $c ?>-600 p-12 text-center text-white reveal relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-white/10"></div>
        <h2 class="text-3xl sm:text-4xl font-extrabold relative"><?= $p['cta'] ?></h2>
        <p class="mt-4 text-<?= $c ?>-100 max-w-xl mx-auto relative">Free for 14 days. No credit card. Your data comes along whenever you are ready.</p>
        <a href="contact" class="mt-8 inline-flex items-center gap-2 bg-white text-<?= $c ?>-700 font-bold px-7 py-3 rounded-full hover:-translate-y-1 transition shadow-lg relative">Start free trial <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
</section>

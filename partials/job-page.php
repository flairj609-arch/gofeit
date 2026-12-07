<?php
// Expects $job (from partials/job-postings.php) and header already included.
?>
<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="blob w-80 h-80 bg-sky-300 -top-10 -right-16"></div>
    <div class="max-w-4xl mx-auto px-6 pt-20 pb-14 relative">
        <a href="/careers/" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-400 hover:text-sky-600 transition reveal"><i data-lucide="arrow-left" class="w-4 h-4"></i>All roles</a>
        <div class="mt-6 flex items-center gap-4 reveal">
            <span class="w-14 h-14 rounded-2xl bg-<?= $job['color'] ?>-100 text-<?= $job['color'] ?>-600 grid place-items-center"><i data-lucide="<?= $job['icon'] ?>" class="w-7 h-7"></i></span>
            <div>
                <p class="section-eyebrow"><?= $job['dept'] ?></p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900"><?= $job['title'] ?></h1>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-2 reveal reveal-delay-1">
            <span class="text-xs font-bold text-slate-500 bg-slate-100 rounded-full px-3 py-1.5"><?= $job['location'] ?></span>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 rounded-full px-3 py-1.5"><?= $job['type'] ?></span>
            <span class="text-xs font-bold <?= $job['open'] ? 'text-emerald-600 bg-emerald-50' : 'text-slate-400 bg-slate-100' ?> rounded-full px-3 py-1.5"><?= $job['open'] ? 'Applications open' : 'Applications closed' ?></span>
        </div>
        <p class="mt-6 text-lg text-slate-500 leading-relaxed reveal reveal-delay-2"><?= $job['summary'] ?></p>
    </div>
</section>

<section class="max-w-4xl mx-auto px-6 py-14">
    <div class="reveal">
        <h2 class="text-2xl font-extrabold text-slate-900">About the role</h2>
        <p class="mt-4 text-slate-500 leading-relaxed"><?= $job['about'] ?></p>
    </div>
    <div class="mt-12 grid md:grid-cols-2 gap-10">
        <div class="reveal">
            <h3 class="font-extrabold text-slate-900 flex items-center gap-2"><i data-lucide="list-checks" class="w-5 h-5 text-sky-500"></i>What you'll do</h3>
            <ul class="mt-4 space-y-3">
                <?php foreach ($job['responsibilities'] as $r): ?>
                <li class="flex gap-3 text-sm text-slate-500 leading-relaxed"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0"></i><?= $r ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="reveal reveal-delay-1">
            <h3 class="font-extrabold text-slate-900 flex items-center gap-2"><i data-lucide="user-check" class="w-5 h-5 text-violet-500"></i>What you'll bring</h3>
            <ul class="mt-4 space-y-3">
                <?php foreach ($job['requirements'] as $r): ?>
                <li class="flex gap-3 text-sm text-slate-500 leading-relaxed"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0"></i><?= $r ?></li>
                <?php endforeach; ?>
            </ul>
            <h3 class="font-extrabold text-slate-900 mt-8 flex items-center gap-2"><i data-lucide="sparkles" class="w-5 h-5 text-amber-500"></i>Nice to have</h3>
            <ul class="mt-4 space-y-3">
                <?php foreach ($job['nice'] as $r): ?>
                <li class="flex gap-3 text-sm text-slate-500 leading-relaxed"><i data-lucide="plus" class="w-4 h-4 text-slate-300 mt-0.5 shrink-0"></i><?= $r ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="bg-slate-50 border-y border-slate-100 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <?php if ($job['open']): ?>
        <div class="card !p-10 text-center reveal">
            <span class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-sky-400 to-violet-500 text-white grid place-items-center shadow-lg shadow-violet-200"><i data-lucide="send" class="w-6 h-6"></i></span>
            <h2 class="mt-5 text-2xl font-extrabold text-slate-900">Ready to apply?</h2>
            <p class="mt-2 text-slate-500 text-sm">Tell us about your work and why this role fits. No cover letter essays required.</p>
            <a href="contact?role=<?= urlencode($job['title']) ?>" class="btn-primary mt-6 inline-flex">Apply for this role <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <?php else: ?>
        <div class="card !p-10 text-center reveal">
            <span class="w-14 h-14 mx-auto rounded-2xl bg-slate-200 text-slate-400 grid place-items-center"><i data-lucide="hourglass" class="w-6 h-6"></i></span>
            <h2 class="mt-5 text-2xl font-extrabold text-slate-900">Applications are closed</h2>
            <p class="mt-2 text-slate-500 text-sm">We are not accepting applications for this role right now. Check back soon or send a speculative application anyway.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="mailto:careers@gofeit.com" class="btn-ghost text-sm">Email careers@gofeit.com</a>
                <a href="careers" class="btn-ghost text-sm">See other roles</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

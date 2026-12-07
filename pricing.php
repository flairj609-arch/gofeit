<?php
$page = 'pricing';
$title = 'Pricing | Gofeit';
$desc = 'Simple pricing for the Gofeit suite. Start with one app or bundle everything and save.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-10 text-center reveal">
        <p class="section-eyebrow">Pricing</p>
        <h1 class="mt-3 text-4xl sm:text-5xl font-extrabold text-slate-900">One bill. <span class="bg-gradient-to-r from-sky-500 to-violet-500 bg-clip-text text-transparent">Zero surprises.</span></h1>
        <p class="mt-5 max-w-xl mx-auto text-lg text-slate-500">Start with a single app, or run the whole suite for less than three standalone tools.</p>
        <div class="mt-8 inline-flex items-center gap-3 bg-slate-100 rounded-full p-1.5 text-sm font-bold">
            <button id="billMonthly" class="px-5 py-2 rounded-full text-slate-500 transition">Monthly</button>
            <button id="billAnnual" class="px-5 py-2 rounded-full bg-white shadow text-slate-900 transition">Annual <span class="text-emerald-600">−20%</span></button>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 pb-10">
    <div class="grid md:grid-cols-3 gap-6 items-stretch">
        <!-- Starter -->
        <div class="card reveal flex flex-col">
            <h3 class="font-extrabold text-lg text-slate-900">Starter</h3>
            <p class="mt-1 text-sm text-slate-400">One app, for small teams getting organized.</p>
            <p class="mt-6"><span class="text-4xl font-extrabold text-slate-900" data-monthly="$29" data-annual="$23">$23</span><span class="text-sm font-semibold text-slate-400"> /user/mo</span></p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600 flex-1">
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Any 1 suite app</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Up to 10 users</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Core AI agent (1)</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Email support</li>
            </ul>
            <a href="contact" class="btn-ghost justify-center mt-8">Start free</a>
        </div>
        <!-- Suite -->
        <div class="card reveal flex flex-col relative !border-2 !border-violet-400 shadow-xl shadow-violet-100 lg:-my-4 lg:py-10">
            <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gradient-to-r from-sky-500 to-violet-500 text-white text-xs font-extrabold px-4 py-1.5 rounded-full">MOST POPULAR</span>
            <h3 class="font-extrabold text-lg text-slate-900">Full Suite</h3>
            <p class="mt-1 text-sm text-slate-400">All six apps, one shared data model.</p>
            <p class="mt-6"><span class="text-4xl font-extrabold text-slate-900" data-monthly="$99" data-annual="$79">$79</span><span class="text-sm font-semibold text-slate-400"> /user/mo</span></p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600 flex-1">
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>All 6 apps included</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Unlimited users</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Full AI agent fleet</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Free guided migration</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Priority support</li>
            </ul>
            <a href="contact" class="btn-primary justify-center mt-8">Start free trial</a>
        </div>
        <!-- Enterprise -->
        <div class="card reveal flex flex-col">
            <h3 class="font-extrabold text-lg text-slate-900">Enterprise</h3>
            <p class="mt-1 text-sm text-slate-400">For regulated and global organizations.</p>
            <p class="mt-6"><span class="text-4xl font-extrabold text-slate-900">Custom</span></p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600 flex-1">
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Everything in Full Suite</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>SSO / SAML &amp; audit logs</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Data residency options</li>
                <li class="flex gap-2.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500 mt-0.5"></i>Dedicated success manager</li>
            </ul>
            <a href="contact" class="btn-ghost justify-center mt-8">Talk to sales</a>
        </div>
    </div>
    <p class="mt-8 text-center text-xs text-slate-400 reveal">All plans: free 14 day trial · no credit card · cancel anytime. Prices in USD.</p>
</section>

<!-- COMPARISON STRIP -->
<section class="max-w-5xl mx-auto px-6 py-14">
    <div class="grid sm:grid-cols-3 gap-6 text-center reveal">
        <div class="card !p-6"><i data-lucide="piggy-bank" class="w-8 h-8 mx-auto text-emerald-500"></i><p class="mt-3 font-extrabold text-slate-900">38% cheaper</p><p class="text-xs text-slate-400 mt-1">vs. buying the equivalent standalone tools</p></div>
        <div class="card !p-6"><i data-lucide="refresh-cw" class="w-8 h-8 mx-auto text-sky-500"></i><p class="mt-3 font-extrabold text-slate-900">Free migration</p><p class="text-xs text-slate-400 mt-1">from 30+ platforms on annual plans</p></div>
        <div class="card !p-6"><i data-lucide="shield-check" class="w-8 h-8 mx-auto text-violet-500"></i><p class="mt-3 font-extrabold text-slate-900">No lock in</p><p class="text-xs text-slate-400 mt-1">one click export, standard formats</p></div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-6 pb-4">
    <div class="rounded-3xl bg-gradient-to-r from-sky-500 to-violet-600 p-12 text-center text-white reveal">
        <h2 class="text-3xl font-extrabold">Try the full suite free for 14 days</h2>
        <p class="mt-3 text-sky-100">Every app, every AI agent, no credit card.</p>
        <a href="contact" class="mt-7 inline-flex items-center gap-2 bg-white text-indigo-700 font-bold px-7 py-3 rounded-xl hover:-translate-y-0.5 transition shadow-lg">Get started <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const m = document.getElementById('billMonthly'), a = document.getElementById('billAnnual');
    const swap = annual => {
        document.querySelectorAll('[data-monthly]').forEach(el => el.textContent = annual ? el.dataset.annual : el.dataset.monthly);
        a.className = 'px-5 py-2 rounded-full transition ' + (annual ? 'bg-white shadow text-slate-900' : 'text-slate-500');
        m.className = 'px-5 py-2 rounded-full transition ' + (!annual ? 'bg-white shadow text-slate-900' : 'text-slate-500');
    };
    m.addEventListener('click', () => swap(false));
    a.addEventListener('click', () => swap(true));
});
</script>

<?php include 'partials/footer.php'; ?>

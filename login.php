<?php
$page = 'login';
$title = 'Log in | Gofeit';
include 'partials/header.php';
?>

<section class="hero-glow min-h-[calc(100vh-4rem)] flex items-center">
    <div class="max-w-6xl mx-auto px-6 py-16 grid lg:grid-cols-2 gap-14 items-center w-full relative">
        <div class="hidden lg:block reveal">
            <h1 class="text-4xl font-extrabold text-slate-900 leading-tight">Welcome back to <span class="bg-gradient-to-r from-sky-500 to-violet-500 bg-clip-text text-transparent">your whole business</span></h1>
            <p class="mt-4 text-slate-500 leading-relaxed max-w-md">One login opens CRM, marketing, finance, HR, ERP, and monitoring | everything exactly where you left it.</p>
            <div class="mt-10 max-w-md opacity-90"><?php include 'partials/dashboard-mockup.php'; ?></div>
        </div>
        <div class="max-w-md w-full mx-auto reveal">
            <div class="card !p-8">
                <h2 class="text-2xl font-extrabold text-slate-900">Log in to Gofeit</h2>
                <p class="mt-1 text-sm text-slate-400">Use your work email or a connected account.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button class="btn-ghost justify-center !py-2.5 text-sm"><i data-lucide="chrome" class="w-4 h-4"></i>Google</button>
                    <button class="btn-ghost justify-center !py-2.5 text-sm"><i data-lucide="app-window" class="w-4 h-4"></i>Microsoft</button>
                </div>
                <div class="my-6 flex items-center gap-3 text-xs font-semibold text-slate-300"><span class="h-px flex-1 bg-slate-200"></span>or<span class="h-px flex-1 bg-slate-200"></span></div>
                <form method="post" class="space-y-4">
                    <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">Email</label><input required type="email" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400" placeholder="you@company.com"></div>
                    <div><div class="flex justify-between items-baseline"><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">Password</label><a href="#" class="text-xs font-bold text-sky-600">Forgot?</a></div><input required type="password" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400" placeholder="••••••••"></div>
                    <button type="submit" class="btn-primary w-full justify-center">Log in <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
                </form>
                <p class="mt-6 text-center text-sm text-slate-400">New to Gofeit? <a href="contact" class="font-bold text-sky-600">Start a free trial</a></p>
            </div>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

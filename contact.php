<?php
$page = 'contact';
$title = 'Contact | Gofeit';
$desc = 'Talk to the Gofeit team | get a demo, start a trial, or ask about migration.';
$role = trim((string)($_GET['role'] ?? ''));
include 'partials/header.php';
?>

<section class="hero-glow">
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-20 pb-16 grid lg:grid-cols-2 gap-14 items-start relative">
        <div class="reveal">
            <p class="section-eyebrow">Contact</p>
            <h1 class="mt-3 text-4xl sm:text-5xl font-extrabold text-slate-900">Let's put your business <span class="bg-gradient-to-r from-sky-500 to-violet-500 bg-clip-text text-transparent">on one platform</span></h1>
            <p class="mt-5 text-lg text-slate-500 leading-relaxed">Tell us a bit about your team and stack. We'll reply within one business day | usually much faster.</p>
            <div class="mt-10 space-y-4">
                <div class="flex items-center gap-4"><span class="icon-chip bg-sky-500"><i data-lucide="mail" class="w-5 h-5"></i></span><div><p class="font-bold text-sm text-slate-900">Email us</p><p class="text-sm text-slate-500">support@gofeit.com</p></div></div>
                <div class="flex items-center gap-4"><span class="icon-chip bg-violet-500"><i data-lucide="message-circle" class="w-5 h-5"></i></span><div><p class="font-bold text-sm text-slate-900">Live chat</p><p class="text-sm text-slate-500">Mon–Fri, 9:00–18:00 UTC</p></div></div>
                <div class="flex items-center gap-4"><span class="icon-chip bg-emerald-500"><i data-lucide="globe" class="w-5 h-5"></i></span><div><p class="font-bold text-sm text-slate-900">Offices</p><p class="text-sm text-slate-500">London HQ · teammates worldwide</p></div></div>
            </div>
        </div>
        <div class="card !p-8 reveal">
            <form class="js-formsubmit space-y-5" data-thanks="Message sent. We reply within one business day." autocomplete="off">
                <input type="hidden" name="_subject" value="New website enquiry">
                <input type="hidden" name="_template" value="table">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_honey" value="">
                <?php if ($role !== ''): ?><input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>"><?php endif; ?>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">First name</label><input required type="text" name="first" autocomplete="off" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400"></div>
                    <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">Last name</label><input required type="text" name="last" autocomplete="off" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400"></div>
                </div>
                <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">Work email</label><input required type="email" name="email" autocomplete="off" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400"></div>
                <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">I'm interested in</label>
                    <select name="topic" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400">
                        <option>A demo of the full suite</option><option>Starting a free trial</option><option>Migrating from another tool</option><option>Enterprise / security questions</option><option>Something else</option>
                    </select>
                </div>
                <div><label class="text-xs font-bold text-slate-600 uppercase tracking-wide">Message</label><textarea name="message" rows="4" autocomplete="off" class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400"></textarea></div>
                <button type="submit" class="btn-primary w-full justify-center">Send message <i data-lucide="send" class="w-4 h-4"></i></button>
                <p class="text-[11px] text-slate-400 text-center">By submitting, you agree to our <a href="privacy-policy" class="text-sky-600 font-semibold">privacy policy</a>.</p>
            </form>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>

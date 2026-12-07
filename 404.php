<?php
http_response_code(404);
$page = '';
$title = 'Page not found | Gofeit';
include 'partials/header.php';
?>
<section class="hero-glow min-h-[70vh] flex items-center">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-3xl mx-auto px-6 py-24 text-center relative">
        <p class="font-display font-extrabold text-[8rem] leading-none grad-text grad-anim reveal">404</p>
        <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 reveal reveal-delay-1">This page wandered off</h1>
        <p class="mt-4 text-slate-500 reveal reveal-delay-2">Happens to the best of links. The rest of the site is exactly where you left it.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4 reveal reveal-delay-3">
            <a href="index" class="btn-primary">Back home <i data-lucide="home" class="w-4 h-4"></i></a>
            <a href="demo" class="btn-ghost"><i data-lucide="mouse-pointer-click" class="w-4 h-4 text-violet-500"></i> Play with the demo</a>
        </div>
    </div>
</section>
<?php include 'partials/footer.php'; ?>

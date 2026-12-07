<?php
$page = $page ?? '';
$title = $title ?? 'Gofeit | The All-in-One Business Cloud';
$desc = $desc ?? 'Gofeit brings CRM, marketing, finance, HR, and cloud monitoring together in one suite your whole team will actually enjoy using.';
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($reqPath && substr($reqPath, -4) === '.php') {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . preg_replace('/\.php$/', '', $reqPath) . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}
?><!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($base)): ?><base href="<?= htmlspecialchars($base) ?>"><?php endif; ?>
    <title><?= htmlspecialchars($title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($desc) ?>">
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg?v=2">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($desc) ?>">
    <meta property="og:image" content="images/blog/cover-platform.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0ea5e9">
    <script src="js/vendor/tailwind.js"></script>
    <script src="js/vendor/lucide.js"></script>
    <script src="js/vendor/three.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-white text-slate-800 antialiased">
<div id="preloader">
    <div class="pre-inner">
        <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-400 to-violet-500 grid place-items-center text-white shadow-xl shadow-violet-300"><i data-lucide="layers" class="w-6 h-6"></i></span>
        <span class="pre-word">Gofeit</span>
        <div class="pre-bar"><div class="pre-fill"></div></div>
    </div>
</div>
<header id="siteHeader" class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-lg border-b border-slate-200/70 transition-transform duration-300">
    <nav class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="index" class="flex items-center gap-2 font-extrabold text-xl text-slate-900">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-violet-500 grid place-items-center text-white"><i data-lucide="layers" class="w-5 h-5"></i></span>
            Gofeit
        </a>
        <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
            <div class="relative group">
                <a href="features" class="nav-link transition inline-flex items-center gap-1 <?= $page==='features'?'active':'' ?>">Platform <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i></a>
                <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 translate-y-2 group-hover:translate-y-0">
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-2xl shadow-slate-200 p-3 w-64 grid gap-1">
                        <?php foreach ([['crm','users','sky','Gofeit CRM'],['marketing','megaphone','violet','Gofeit Marketing'],['finance','wallet','emerald','Gofeit Finance'],['people','briefcase','amber','Gofeit People'],['erp','boxes','rose','Gofeit ERP'],['monitor','activity','indigo','Gofeit Monitor']] as [$href,$icon,$col,$name]): ?>
                        <a href="<?= $href ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition">
                            <span class="w-8 h-8 rounded-lg bg-<?= $col ?>-100 text-<?= $col ?>-600 grid place-items-center"><i data-lucide="<?= $icon ?>" class="w-4 h-4"></i></span>
                            <span class="font-bold text-slate-700 text-sm"><?= $name ?></span>
                        </a>
                        <?php endforeach; ?>
                        <a href="compare" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition border-t border-slate-100 mt-1 pt-3">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 grid place-items-center"><i data-lucide="scale" class="w-4 h-4"></i></span>
                            <span class="font-bold text-slate-700 text-sm">Gofeit vs the rest</span>
                        </a>
                    </div>
                </div>
            </div>
            <a href="pricing" class="nav-link transition <?= $page==='pricing'?'active':'' ?>">Pricing</a>
            <a href="customers" class="nav-link transition">Customers</a>
            <a href="resources" class="nav-link transition">Resources</a>
            <a href="about" class="nav-link transition <?= $page==='about'?'active':'' ?>">About</a>
            <a href="contact" class="nav-link transition <?= $page==='contact'?'active':'' ?>">Contact</a>
        </div>
        <div class="hidden md:flex items-center gap-3">
            <a href="demo" class="text-sm font-bold text-violet-600 hover:text-violet-700 transition inline-flex items-center gap-1.5"><i data-lucide="mouse-pointer-click" class="w-4 h-4"></i>Live demo</a>
            <a href="contact" class="btn-primary text-sm">Get a demo</a>
        </div>
        <button id="menuBtn" class="md:hidden p-2 text-slate-700"><i data-lucide="menu" class="w-6 h-6"></i></button>
    </nav>
    <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-3 text-sm font-semibold text-slate-700">
        <a href="features" class="block py-1">Platform</a>
        <a href="crm" class="block py-1 pl-4 text-slate-500">Gofeit CRM</a>
        <a href="marketing" class="block py-1 pl-4 text-slate-500">Gofeit Marketing</a>
        <a href="finance" class="block py-1 pl-4 text-slate-500">Gofeit Finance</a>
        <a href="people" class="block py-1 pl-4 text-slate-500">Gofeit People</a>
        <a href="erp" class="block py-1 pl-4 text-slate-500">Gofeit ERP</a>
        <a href="monitor" class="block py-1 pl-4 text-slate-500">Gofeit Monitor</a>
        <a href="demo" class="block py-1 text-violet-600">Live demo</a>
        <a href="pricing" class="block py-1">Pricing</a>
        <a href="customers" class="block py-1">Customers</a>
        <a href="resources" class="block py-1">Resources</a>
        <a href="about" class="block py-1">About</a>
        <a href="contact" class="block py-1">Contact</a>
    </div>
</header>
<main class="pt-16">

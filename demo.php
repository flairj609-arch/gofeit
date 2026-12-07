<?php
$page = '';
$title = 'Live Demo | Gofeit';
$desc = 'Click around a live Gofeit workspace. No signup, no email gate, just the product.';
include 'partials/header.php';
?>

<section class="hero-glow">
    <canvas id="hero3d" class="scene-3d"></canvas>
    <div class="absolute inset-0 grid-bg"></div>
    <div class="max-w-7xl mx-auto px-6 pt-16 pb-6 text-center relative">
        <p class="section-eyebrow reveal"><i data-lucide="mouse-pointer-click" class="w-3.5 h-3.5"></i> Live playground</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 reveal">This is the product. <span class="grad-text grad-anim">Go ahead, touch it.</span></h1>
        <p class="mt-4 max-w-xl mx-auto text-slate-500 reveal reveal-delay-1">A live Gofeit workspace running on demo data. Things happen on their own here, just like the real thing. Press <kbd class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-xs font-bold text-slate-600">K</kbd> anywhere for the command bar.</p>
    </div>
</section>

<section class="max-w-[88rem] mx-auto px-4 sm:px-6 pb-20" data-tabs>
    <div class="card !p-0 overflow-hidden reveal depth-shadow card-glow rounded-3xl">
        <!-- Topbar -->
        <div class="flex items-center gap-3 px-4 sm:px-5 py-3 border-b border-slate-100 bg-gradient-to-r from-sky-50 via-white to-violet-50">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-400 to-violet-500 grid place-items-center text-white shrink-0"><i data-lucide="layers" class="w-4 h-4"></i></span>
            <span class="font-extrabold text-sm text-slate-800 hidden sm:block">Acme Corp <span class="text-slate-300 font-semibold">/ demo</span></span>
            <button id="cmdkBtn" class="ml-2 flex items-center gap-2 flex-1 max-w-sm rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-400 hover:border-sky-300 transition">
                <i data-lucide="search" class="w-3.5 h-3.5"></i> Search or command…
                <span class="ml-auto flex gap-0.5"><kbd class="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-bold text-slate-500">K</kbd></span>
            </button>
            <div class="ml-auto flex items-center gap-2.5">
                <div class="relative">
                    <button id="bellBtn" class="w-9 h-9 rounded-xl border border-slate-200 bg-white grid place-items-center text-slate-500 hover:border-sky-300 transition"><i data-lucide="bell" class="w-4 h-4"></i></button>
                    <span id="bellDot" class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white text-[9px] font-extrabold grid place-items-center">3</span>
                </div>
                <img class="avatar !w-9 !h-9 !border-2" src="images/team/samantha-hill.jpg" alt="Charlotte">
            </div>
        </div>

        <div class="grid md:grid-cols-[220px_1fr]">
            <!-- Sidebar -->
            <div class="hidden md:flex flex-col gap-1 p-4 border-r border-slate-100 bg-slate-50/60">
                <?php
                $demoTabs = [
                    ['home','layout-dashboard','sky','Home'],
                    ['deals','users','violet','CRM'],
                    ['mkt','megaphone','amber','Marketing'],
                    ['money','wallet','emerald','Finance'],
                    ['infra','activity','indigo','Monitor'],
                ];
                foreach ($demoTabs as $i => [$id,$icon,$color,$name]): ?>
                <button class="suite-tab <?= $i===0?'active':'' ?>" data-target="demo-<?= $id ?>">
                    <span class="w-8 h-8 rounded-lg bg-<?= $color ?>-100 text-<?= $color ?>-600 grid place-items-center shrink-0"><i data-lucide="<?= $icon ?>" class="w-4 h-4"></i></span>
                    <span><?= $name ?></span>
                </button>
                <?php endforeach; ?>
                <div class="mt-auto pt-4 border-t border-slate-200/70 space-y-2">
                    <div class="flex items-center gap-2 px-3 py-2 text-xs font-bold text-slate-500"><span class="w-2 h-2 rounded-full bg-emerald-500 pulse-dot"></span>Agents working<span id="agentCount" class="ml-auto text-violet-600">3</span></div>
                    <div class="rounded-xl bg-gradient-to-br from-sky-500 to-violet-600 p-3 text-white">
                        <p class="text-[11px] font-extrabold">Trial day 7 of 14</p>
                        <div class="mt-2 h-1.5 rounded-full bg-white/25"><div class="h-full w-1/2 rounded-full bg-white"></div></div>
                    </div>
                </div>
            </div>

            <div class="min-h-[560px] bg-white">
                <!-- HOME -->
                <div id="demo-home" class="tab-panel active p-5 sm:p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div><p class="font-extrabold text-slate-900 text-lg">Good morning, Charlotte</p><p class="text-xs text-slate-400">Your business, right this second</p></div>
                        <div class="flex gap-2">
                            <button id="simLead" class="btn-primary !py-2 !px-4 text-xs"><i data-lucide="zap" class="w-3.5 h-3.5"></i>Simulate lead</button>
                            <button id="simPayment" class="btn-ghost !py-2 !px-4 text-xs"><i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-500"></i>Simulate payment</button>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="rounded-2xl border border-slate-100 bg-gradient-to-br from-sky-50 to-white p-4"><div class="flex items-center justify-between"><p class="text-[11px] font-bold text-slate-500 uppercase">Revenue</p><i data-lucide="wallet" class="w-4 h-4 text-sky-400"></i></div><p class="text-2xl font-extrabold text-slate-900 mt-1" id="revCounter">$482,140</p><p class="text-[11px] font-semibold text-emerald-600 mt-0.5">up 18% this quarter</p></div>
                        <div class="rounded-2xl border border-slate-100 bg-gradient-to-br from-violet-50 to-white p-4"><div class="flex items-center justify-between"><p class="text-[11px] font-bold text-slate-500 uppercase">Pipeline</p><i data-lucide="users" class="w-4 h-4 text-violet-400"></i></div><p class="text-2xl font-extrabold text-slate-900 mt-1"><span id="dealCounter">126</span> deals</p><p class="text-[11px] font-semibold text-violet-600 mt-0.5" id="pipeCounter">$1.21M open</p></div>
                        <div class="rounded-2xl border border-slate-100 bg-gradient-to-br from-amber-50 to-white p-4"><div class="flex items-center justify-between"><p class="text-[11px] font-bold text-slate-500 uppercase">Health</p><i data-lucide="activity" class="w-4 h-4 text-amber-400"></i></div><p class="text-2xl font-extrabold text-slate-900 mt-1">99.98%</p><p class="text-[11px] font-semibold text-emerald-600 mt-0.5">all systems normal</p></div>
                    </div>
                    <!-- live chart -->
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <div class="flex items-center justify-between mb-1"><p class="text-xs font-bold text-slate-600">Revenue, live</p><span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600"><span class="w-2 h-2 rounded-full bg-emerald-500 pulse-dot"></span>streaming</span></div>
                        <svg viewBox="0 0 600 120" class="w-full h-24" preserveAspectRatio="none">
                            <defs><linearGradient id="lg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#38bdf8" stop-opacity=".35"/><stop offset="1" stop-color="#38bdf8" stop-opacity="0"/></linearGradient></defs>
                            <path id="revArea" fill="url(#lg)"/>
                            <path id="revLine" class="line-chart" fill="none" stroke="#0ea5e9" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2.5">Agent inbox</p>
                            <div id="agentFeed" class="space-y-2"></div>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2.5">Activity</p>
                            <div id="actFeed" class="space-y-2"></div>
                        </div>
                    </div>
                </div>

                <!-- CRM -->
                <div id="demo-deals" class="tab-panel p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between">
                        <p class="font-extrabold text-slate-900">Pipeline <span class="text-slate-300 font-semibold">/ click a deal to advance it</span></p>
                        <span class="text-xs font-bold text-violet-600 bg-violet-50 px-3 py-1.5 rounded-full" id="pipeTotal">$0 open</span>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3 text-xs">
                        <?php foreach (['New','Talking','Won'] as $ci => $col): ?>
                        <div class="rounded-2xl bg-slate-50/80 p-3 min-h-[200px]">
                            <p class="font-extrabold text-slate-500 uppercase text-[10px] tracking-wider mb-3 flex items-center justify-between"><?= $col ?><span class="w-2 h-2 rounded-full <?= ['bg-sky-400','bg-amber-400','bg-emerald-400'][$ci] ?>"></span></p>
                            <div class="space-y-2" data-col="<?= $ci ?>"></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="rounded-2xl border border-slate-100 overflow-hidden">
                        <p class="px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-100">Hot accounts</p>
                        <?php foreach ([['Figma','$86k','96%','violet'],['Shopify','$64k','91%','sky'],['Linear','$41k','87%','amber']] as [$n,$v,$p,$col]): ?>
                        <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-50 text-xs hover:bg-slate-50/50 transition">
                            <span class="w-7 h-7 rounded-lg bg-<?= $col ?>-100 text-<?= $col ?>-700 grid place-items-center font-extrabold text-[10px]"><?= $n[0] ?></span>
                            <span class="font-extrabold text-slate-800 w-24"><?= $n ?></span>
                            <span class="text-slate-400 font-semibold"><?= $v ?></span>
                            <div class="ml-auto flex items-center gap-2 w-32"><div class="h-1.5 flex-1 rounded-full bg-slate-100"><div class="h-full rounded-full bg-<?= $col ?>-400" style="width:<?= $p ?>"></div></div><span class="font-bold text-slate-500"><?= $p ?></span></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- MARKETING -->
                <div id="demo-mkt" class="tab-panel p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between">
                        <p class="font-extrabold text-slate-900">Campaigns</p>
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-full">4.6x blended return</span>
                    </div>
                    <div id="campaignList" class="space-y-2.5">
                        <?php foreach ([['Spring launch journey','running','amber','62%','4,210 contacts'],['Newsletter · weekly','running','sky','41% open','18,400 subs'],['Webinar follow ups','paused','slate','paused','820 contacts'],['Re-engagement drip','running','violet','23% reply','2,900 contacts']] as [$n,$st,$col,$m1,$m2]): ?>
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-100 px-4 py-3.5 hover:border-<?= $col==='slate'?'sky':$col ?>-200 transition" data-campaign>
                            <span class="w-9 h-9 rounded-xl bg-<?= $col ?>-100 text-<?= $col ?>-600 grid place-items-center shrink-0"><i data-lucide="megaphone" class="w-4 h-4"></i></span>
                            <div class="flex-1 min-w-0"><p class="text-sm font-extrabold text-slate-800"><?= $n ?></p><p class="text-[11px] text-slate-400 font-semibold"><?= $m1 ?> · <?= $m2 ?></p></div>
                            <span class="camp-status text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full <?= $st==='running'?'text-emerald-600 bg-emerald-50':'text-slate-400 bg-slate-100' ?>" data-state="<?= $st ?>"><?= $st ?></span>
                            <button class="camp-toggle text-xs font-bold text-slate-400 hover:text-slate-700 border border-slate-200 rounded-lg px-3 py-1.5 transition"><?= $st==='running'?'Pause':'Resume' ?></button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="rounded-2xl border border-slate-100 p-5">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-4">Funnel this month</p>
                        <div class="space-y-2.5">
                            <?php foreach ([['Visitors','124,000',100,'sky'],['Leads','38,210',34,'violet'],['Qualified','9,840',14,'amber'],['Customers','1,204',7,'emerald']] as [$l,$n,$w,$col]): ?>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="w-20 font-bold text-slate-500"><?= $l ?></span>
                                <div class="flex-1 h-7 rounded-lg bg-slate-50 overflow-hidden"><div class="h-full rounded-lg bg-gradient-to-r from-<?= $col ?>-400 to-<?= $col ?>-500 grid place-items-center" style="width:<?= $w ?>%"><span class="text-[10px] font-extrabold text-white"><?= $n ?></span></div></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- FINANCE -->
                <div id="demo-money" class="tab-panel p-5 sm:p-6 space-y-5">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="rounded-2xl border border-slate-100 bg-emerald-50/60 p-4"><p class="text-[10px] font-bold text-slate-500 uppercase">Cash</p><p class="text-xl font-extrabold text-slate-900 mt-1" id="cashCounter">$482,140</p></div>
                        <div class="rounded-2xl border border-slate-100 bg-sky-50/60 p-4"><p class="text-[10px] font-bold text-slate-500 uppercase">Awaiting</p><p class="text-xl font-extrabold text-slate-900 mt-1">$61,300</p></div>
                        <div class="rounded-2xl border border-slate-100 bg-violet-50/60 p-4"><p class="text-[10px] font-bold text-slate-500 uppercase">Expenses</p><p class="text-xl font-extrabold text-slate-900 mt-1">$38,920</p></div>
                        <div class="rounded-2xl border border-slate-100 bg-amber-50/60 p-4"><p class="text-[10px] font-bold text-slate-500 uppercase">Overdue</p><p class="text-xl font-extrabold text-slate-900 mt-1">$7,410</p></div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2.5">Unmatched transactions <span class="text-emerald-600 normal-case font-semibold">· click to let the agent match</span></p>
                        <div id="txnFeed" class="space-y-2"></div>
                    </div>
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <p class="text-xs font-bold text-slate-600 mb-2">Cash flow, trailing 12 weeks</p>
                        <svg viewBox="0 0 600 100" class="w-full h-20" preserveAspectRatio="none"><path class="line-chart" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" d="M0,80 C50,75 80,55 120,60 S200,40 250,45 S340,20 390,30 S480,15 540,22 L600,18"/></svg>
                    </div>
                </div>

                <!-- MONITOR -->
                <div id="demo-infra" class="tab-panel p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between">
                        <p class="font-extrabold text-slate-900">Platform health</p>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full">99.98% uptime</span>
                    </div>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <?php foreach ([['checkout-api','Checkout API',38],['auth','Auth service',22],['web-app','Web app',64],['worker','Job workers',12]] as $i=>[$svc,$label,$lat]): ?>
                        <div class="rounded-2xl border border-slate-100 p-3.5" data-svc="<?= $svc ?>">
                            <div class="flex items-center justify-between"><p class="text-[10px] font-bold text-slate-400 uppercase"><?= $label ?></p><span class="svc-dot w-2 h-2 rounded-full bg-emerald-500 pulse-dot"></span></div>
                            <p class="mt-1.5 text-lg font-extrabold text-slate-900 svc-lat"><?= $lat ?>ms</p>
                            <div class="mt-1 flex gap-0.5"><?php for($b=0;$b<12;$b++): ?><span class="w-full h-3 rounded-sm bg-emerald-300 blink" style="animation-delay:<?= $b*0.12 ?>s"></span><?php endfor; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="incidentBox" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 flex items-start gap-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
                        <div class="flex-1"><p class="text-sm font-extrabold text-slate-800">Checkout API is 340ms slower than usual</p><p class="text-xs text-slate-500 mt-0.5">Probably the deploy at 14:02. 12 customers affected, roughly $4.2k/hr at stake. Figma and Shopify are in there.</p></div>
                        <button id="resolveIncident" class="text-xs font-bold text-white bg-amber-500 hover:bg-amber-600 px-3.5 py-2 rounded-xl transition shrink-0">Acknowledge</button>
                    </div>
                    <div class="rounded-2xl border border-slate-100 p-4">
                        <p class="text-xs font-bold text-slate-600 mb-2">Response time, last hour</p>
                        <svg viewBox="0 0 600 100" class="w-full h-20" preserveAspectRatio="none"><path class="line-chart" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" d="M0,60 C60,55 90,30 140,45 S230,20 280,50 S380,10 430,35 S530,25 600,40"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile tab strip -->
    <div class="md:hidden flex gap-2 mt-4 overflow-x-auto pb-2">
        <?php foreach ($demoTabs as $i => [$id,$icon,$color,$name]): ?>
        <button class="suite-tab !w-auto whitespace-nowrap <?= $i===0?'active':'' ?>" data-target="demo-<?= $id ?>"><?= $name ?></button>
        <?php endforeach; ?>
    </div>

    <div class="mt-12 text-center reveal">
        <p class="text-slate-500 text-sm">You just used about 8% of the real thing.</p>
        <div class="mt-4 flex flex-wrap justify-center gap-4">
            <a href="contact" class="btn-primary">Get the full trial <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            <a href="features" class="btn-ghost">Read the feature tour</a>
        </div>
    </div>
</section>

<!-- Command palette -->
<div id="cmdk" class="cmdk">
    <div class="cmdk-box">
        <div class="flex items-center gap-3 px-4 py-3.5 border-b border-slate-100">
            <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
            <input id="cmdkInput" type="text" placeholder="Type a command or search…" class="flex-1 text-sm font-semibold text-slate-800 placeholder-slate-300 focus:outline-none bg-transparent">
            <kbd class="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-bold text-slate-400">ESC</kbd>
        </div>
        <div id="cmdkList" class="max-h-72 overflow-y-auto py-2"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const companies = ['Shopify','Notion','Figma','Duolingo','Linear','Loom','Airtable','Vercel','Webflow','Intercom'];
    const rand = a => a[Math.floor(Math.random()*a.length)];
    const fmt = n => '$' + n.toLocaleString();
    let revenue = 482140, deals = 126, pipeline = 1210000, cash = 482140;

    // ---------- feeds ----------
    const agentFeed = document.getElementById('agentFeed');
    const actFeed = document.getElementById('actFeed');
    const addAgent = (icon,color,text) => {
        const row = document.createElement('div');
        row.className = 'feed-row flex items-center gap-3 rounded-xl border border-slate-100 px-4 py-3 text-xs bg-white hover:border-violet-200 transition';
        row.innerHTML = `<i data-lucide="${icon}" class="w-4 h-4 text-${color}-500 shrink-0"></i><span class="font-semibold text-slate-700 flex-1">${text}</span><button class="approve font-bold text-${color}-600 bg-${color}-50 hover:bg-${color}-100 px-3 py-1.5 rounded-lg transition">Approve</button><button class="dismiss font-bold text-slate-400 hover:text-slate-600 px-2 transition">Dismiss</button>`;
        row.querySelector('.approve').addEventListener('click', () => { remove(row); gofeitToast('check-circle-2','Agent action approved','emerald'); });
        row.querySelector('.dismiss').addEventListener('click', () => { remove(row); });
        agentFeed.prepend(row); lucide.createIcons();
    };
    const addAct = (icon,color,text,time='just now') => {
        const row = document.createElement('div');
        row.className = 'feed-row flex items-center gap-3 px-2 py-2 text-xs';
        row.innerHTML = `<span class="w-7 h-7 rounded-lg bg-${color}-50 text-${color}-500 grid place-items-center shrink-0"><i data-lucide="${icon}" class="w-3.5 h-3.5"></i></span><span class="font-semibold text-slate-600 flex-1">${text}</span><span class="text-slate-300 font-semibold shrink-0">${time}</span>`;
        actFeed.prepend(row);
        while (actFeed.children.length > 6) actFeed.lastChild.remove();
        lucide.createIcons();
    };
    const remove = row => { row.style.transition='all .4s'; row.style.opacity='0'; row.style.transform='translateX(24px)'; setTimeout(()=>row.remove(),400); };

    addAgent('bot','violet','Drafted a reply to Figma asking about pricing');
    addAgent('bot','emerald','Matched 14 bank transactions to invoices');
    addAgent('bot','amber','3 tickets look like the same bug. Merge them?');
    [['users','violet','Deal moved to Proposal: Figma','4m'],['banknote','emerald','Invoice #2041 paid, $12,400','9m'],['user-plus','sky','Priya finished onboarding','22m'],['alert-triangle','amber','Checkout latency elevated','31m']].forEach(a=>addAct(...a));

    // ---------- revenue chart ----------
    const data = Array.from({length:24},(_,i)=> 40+Math.sin(i/2.6)*18+Math.random()*10);
    const draw = () => {
        const max = Math.max(...data), min = Math.min(...data);
        const pts = data.map((v,i)=>[i*(600/(data.length-1)), 105-((v-min)/(max-min))*90]);
        const d = pts.map((p,i)=> (i? 'L':'M')+p[0].toFixed(0)+','+p[1].toFixed(0)).join(' ');
        document.getElementById('revLine').setAttribute('d',d);
        document.getElementById('revArea').setAttribute('d', d+` L600,120 L0,120 Z`);
    };
    draw();
    setInterval(()=>{ data.push(40+Math.sin(data.length/2.6)*18+Math.random()*10); data.shift(); draw(); }, 2200);

    // ---------- pipeline ----------
    const dealCols = document.querySelectorAll('#demo-deals [data-col]');
    const pipeTotal = document.getElementById('pipeTotal');
    const updatePipe = () => { let t=0; dealCols.forEach(c=>c.querySelectorAll('[data-val]').forEach(e=>t+=+e.dataset.val)); pipeTotal.textContent = fmt(t)+' open'; };
    const addDeal = (d, col) => {
        const el = document.createElement('div');
        el.className = 'feed-row rounded-xl bg-white border border-slate-200 p-3 cursor-pointer hover:border-violet-300 hover:-translate-y-0.5 hover:shadow-md transition';
        el.dataset.val = d.val;
        el.innerHTML = `<p class="font-extrabold text-slate-800">${d.name}</p><p class="text-slate-400 font-semibold mt-0.5">${fmt(d.val)}</p>`;
        el.addEventListener('click', () => {
            const cur = +el.parentElement.dataset.col;
            if (cur < 2) { el.remove(); addDeal(d, cur+1); gofeitToast('arrow-right-circle', d.name+' moved forward','violet'); }
            else { el.classList.add('!border-emerald-300','bg-emerald-50'); revenue += d.val; paint(); gofeitToast('party-popper', d.name+' closed, '+fmt(d.val),'emerald'); }
            updatePipe();
        });
        dealCols[col].appendChild(el);
    };
    [{name:'Shopify',val:48000},{name:'Duolingo',val:22000},{name:'Airtable',val:15000}].forEach(d=>addDeal(d,0));
    [{name:'Figma',val:86000},{name:'Linear',val:41000}].forEach(d=>addDeal(d,1));
    [{name:'Notion',val:120000}].forEach(d=>addDeal(d,2));
    updatePipe();

    const paint = () => {
        document.getElementById('revCounter').textContent = fmt(revenue);
        document.getElementById('dealCounter').textContent = deals;
        document.getElementById('pipeCounter').textContent = '$'+(pipeline/1000000).toFixed(2)+'M open';
        document.getElementById('cashCounter').textContent = fmt(cash);
    };

    // ---------- simulate ----------
    document.getElementById('simLead').addEventListener('click', () => {
        const c = rand(companies), v = Math.floor(Math.random()*60000+10000);
        addDeal({name:c,val:v},0); deals++; pipeline+=v; paint(); updatePipe();
        addAgent('sparkles','sky',`New lead from ${c} scored ${88+Math.floor(Math.random()*10)}. Intro email drafted.`);
        addAct('user-plus','sky',`Lead captured: ${c}`);
        gofeitToast('user-plus',`New lead: ${c}`,'sky');
    });
    document.getElementById('simPayment').addEventListener('click', () => {
        const c = rand(companies), v = Math.floor(Math.random()*18000+3000);
        revenue+=v; cash+=v; paint();
        addAct('banknote','emerald',`Payment received: ${c} sent ${fmt(v)}`);
        gofeitToast('banknote',`${c} paid ${fmt(v)}`,'emerald');
    });

    // ---------- campaigns ----------
    document.querySelectorAll('.camp-toggle').forEach(btn => btn.addEventListener('click', () => {
        const badge = btn.closest('[data-campaign]').querySelector('.camp-status');
        const running = badge.dataset.state==='running';
        badge.dataset.state = running?'paused':'running';
        badge.textContent = running?'paused':'running';
        badge.className = 'camp-status text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full ' + (running?'text-slate-400 bg-slate-100':'text-emerald-600 bg-emerald-50');
        btn.textContent = running?'Resume':'Pause';
        gofeitToast(running?'pause-circle':'play-circle', 'Campaign '+(running?'paused':'resumed'), running?'amber':'emerald');
    }));

    // ---------- transactions ----------
    const txn = document.getElementById('txnFeed');
    const addTxn = (n,v) => {
        const row = document.createElement('div');
        row.className = 'feed-row flex items-center gap-3 rounded-xl border border-slate-100 px-4 py-3 text-xs cursor-pointer hover:border-emerald-300 transition bg-white';
        row.innerHTML = `<i data-lucide="circle-dot" class="w-4 h-4 text-slate-300"></i><span class="font-semibold text-slate-700 flex-1">${n}</span><span class="font-extrabold text-slate-800">${v}</span>`;
        row.addEventListener('click', () => {
            if (row.dataset.done) return;
            row.dataset.done = 1;
            row.classList.add('!border-emerald-200','bg-emerald-50/60','!cursor-default');
            row.firstElementChild.outerHTML = '<i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>';
            row.insertAdjacentHTML('beforeend','<span class="text-[10px] font-bold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded ml-2">Matched</span>');
            lucide.createIcons(); gofeitToast('check','Agent matched '+n,'emerald');
        });
        txn.appendChild(row); lucide.createIcons();
    };
    [['Stripe payout','$8,412'],['AWS invoice','$2,180'],['Vendor payment','$14,900'],['Stripe payout','$6,202']].forEach(t=>addTxn(...t));

    // ---------- incident ----------
    document.getElementById('resolveIncident').addEventListener('click', function() {
        const box = document.getElementById('incidentBox');
        box.className = 'rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex items-start gap-3';
        box.querySelector('.font-extrabold').textContent = 'On it. Team paged, status page updated, affected customers notified.';
        box.querySelector('.text-xs').textContent = 'Watch the checkout-api latency drop as the rollback lands.';
        this.remove();
        document.querySelector('[data-svc="checkout-api"] .svc-dot').className = 'svc-dot w-2 h-2 rounded-full bg-amber-500 blink';
        let i = 0; const lat = document.querySelector('[data-svc="checkout-api"] .svc-lat');
        const tick = setInterval(()=>{ lat.textContent = (380-i*30)+'ms'; if(++i>12){clearInterval(tick);lat.textContent='41ms';document.querySelector('[data-svc="checkout-api"] .svc-dot').className='svc-dot w-2 h-2 rounded-full bg-emerald-500 pulse-dot';gofeitToast('heart-pulse','Checkout API healthy again','emerald');} },400);
        gofeitToast('siren','Incident acknowledged','amber');
        lucide.createIcons();
    });

    // ---------- ambient events ----------
    const ambient = [
        () => addAct('message-circle','sky',`${rand(companies)} replied to a campaign`),
        () => addAct('user-plus','violet',`${rand(companies)} started a trial`),
        () => addAgent('bot','emerald',`Matched ${3+Math.floor(Math.random()*20)} transactions`),
        () => addAct('rocket','indigo','Deploy v4.2.1 finished, all checks green'),
        () => addAct('star','amber',`${rand(companies)} left a 5 star review`),
    ];
    setInterval(() => rand(ambient)(), 9000);

    // ---------- bell ----------
    document.getElementById('bellBtn').addEventListener('click', () => {
        const d = document.getElementById('bellDot');
        d.textContent = '0'; d.classList.add('opacity-0');
        gofeitToast('bell-off','Notifications cleared','slate');
    });

    // ---------- command palette ----------
    const cmdk = document.getElementById('cmdk'), input = document.getElementById('cmdkInput'), list = document.getElementById('cmdkList');
    const actions = [
        ['layout-dashboard','sky','Go to Home',()=>switchTab('demo-home')],
        ['users','violet','Go to CRM',()=>switchTab('demo-deals')],
        ['megaphone','amber','Go to Marketing',()=>switchTab('demo-mkt')],
        ['wallet','emerald','Go to Finance',()=>switchTab('demo-money')],
        ['activity','indigo','Go to Monitor',()=>switchTab('demo-infra')],
        ['zap','sky','Simulate a new lead',()=>document.getElementById('simLead').click()],
        ['banknote','emerald','Simulate a payment',()=>document.getElementById('simPayment').click()],
        ['check-check','violet','Approve all agents',()=>{agentFeed.querySelectorAll('.approve').forEach(b=>b.click());}],
    ];
    const switchTab = id => document.querySelector(`.suite-tab[data-target="${id}"]`)?.click();
    const renderCmdk = q => {
        list.innerHTML = '';
        actions.filter(a=>a[2].toLowerCase().includes(q)).forEach((a,i)=>{
            const b = document.createElement('button');
            b.className='cmdk-item'+(i===0?' sel':'');
            b.innerHTML = `<span class="w-7 h-7 rounded-lg bg-${a[1]}-100 text-${a[1]}-600 grid place-items-center"><i data-lucide="${a[0]}" class="w-3.5 h-3.5"></i></span>${a[2]}`;
            b.addEventListener('click',()=>{cmdk.classList.remove('open');a[3]();});
            list.appendChild(b);
        });
        lucide.createIcons();
    };
    const openCmdk = () => { cmdk.classList.add('open'); input.value=''; renderCmdk(''); input.focus(); };
    document.getElementById('cmdkBtn').addEventListener('click', openCmdk);
    input.addEventListener('input', ()=>renderCmdk(input.value.toLowerCase()));
    input.addEventListener('keydown', e=>{ if(e.key==='Enter') list.querySelector('.cmdk-item')?.click(); });
    cmdk.addEventListener('click', e=>{ if(e.target===cmdk) cmdk.classList.remove('open'); });
    addEventListener('keydown', e=>{
        if(e.key==='Escape') cmdk.classList.remove('open');
        else if((e.key==='k'||e.key==='K') && !/input|textarea/i.test(document.activeElement.tagName)) { e.preventDefault(); openCmdk(); }
    });
});
</script>

<?php include 'partials/footer.php'; ?>

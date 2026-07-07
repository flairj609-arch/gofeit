import os

services_dir = "/Users/asomughachibuikestephen/cc/vasgroup-site/services"
os.makedirs(services_dir, exist_ok=True)

services = [
    {
        "slug": "cloud-security",
        "icon": "cloud",
        "en": {
            "title": "Cloud & Infrastructure Security",
            "subtitle": "Enterprise-grade protection for hybrid, multi-cloud, and on-premise environments.",
            "p1": "VAS Group delivers enterprise-grade cloud and infrastructure security solutions designed to protect hybrid, multi-cloud, and on-premise environments. We help organizations secure workloads, networks, and data across AWS, Azure, and hybrid environments.",
            "p2": "Modern infrastructure spans cloud platforms, data centers, and distributed systems—each introducing unique risks. Our security approach focuses on visibility, access control, and continuous monitoring to reduce exposure and strengthen resilience.",
            "features": [
                ("Cloud Workload Protection", "Secure virtual machines, containers, and cloud-native services across AWS, Azure, and hybrid environments."),
                ("Network Security", "Protect infrastructure using segmentation, firewalls, intrusion detection, and traffic monitoring."),
                ("Identity & Access Management", "Enforce least-privilege access and strong authentication across cloud and on-premise systems."),
                ("Continuous Monitoring", "Maintain visibility into cloud configurations, events, and potential misconfigurations."),
            ]
        },
        "fr": {
            "title": "Sécurité du cloud et de l'infrastructure",
            "subtitle": "Protection de niveau entreprise pour les environnements hybrides, multi-cloud et sur site.",
            "p1": "VAS Group fournit des solutions de sécurité cloud et infrastructure de niveau entreprise, conçues pour protéger les environnements hybrides, multi-cloud et sur site. Nous aidons les organisations à sécuriser les charges de travail, les réseaux et les données sur AWS, Azure et les environnements hybrides.",
            "p2": "L'infrastructure moderne s'étend sur des plateformes cloud, des centres de données et des systèmes distribués, chacun introduisant des risques uniques. Notre approche de sécurité met l'accent sur la visibilité, le contrôle d'accès et la surveillance continue pour réduire l'exposition et renforcer la résilience.",
            "features": [
                ("Protection des charges de travail cloud", "Sécurisez les machines virtuelles, les conteneurs et les services cloud natifs sur AWS, Azure et les environnements hybrides."),
                ("Sécurité réseau", "Protégez l'infrastructure grâce à la segmentation, les pare-feu, la détection d'intrusion et la surveillance du trafic."),
                ("Gestion des identités et des accès", "Appliquez le principe du moindre privilège et une authentification forte sur les systèmes cloud et sur site."),
                ("Surveillance continue", "Maintenez une visibilité sur les configurations cloud, les événements et les éventuelles mauvaises configurations."),
            ]
        }
    },
    {
        "slug": "incident-response",
        "icon": "search",
        "en": {
            "title": "Incident Response & Digital Forensics",
            "subtitle": "Rapid response, investigation, and recovery for enterprise security incidents.",
            "p1": "VAS Group delivers rapid incident response and digital forensics services to help organizations contain security incidents, investigate breaches, and restore operational integrity. We support enterprises before, during, and after security incidents.",
            "p2": "Cyber incidents demand immediate, coordinated action. Our incident response and forensic capabilities are designed to minimize impact, preserve evidence, and support informed decision-making during critical events.",
            "features": [
                ("Incident Triage", "Rapid identification, classification, and prioritization of security incidents to limit exposure and damage."),
                ("Containment", "Immediate actions to isolate affected systems, stop active threats, and prevent further compromise."),
                ("Digital Forensics", "Collect and analyze evidence to determine root cause, scope, and impact."),
                ("Recovery & Hardening", "Restore systems safely and implement controls to reduce recurrence risk."),
            ]
        },
        "fr": {
            "title": "Réponse aux incidents et forensique numérique",
            "subtitle": "Réponse rapide, investigation et récupération après des incidents de sécurité d'entreprise.",
            "p1": "VAS Group fournit des services de réponse rapide aux incidents et de forensique numérique pour aider les organisations à contenir les incidents de sécurité, enquêter sur les violations et restaurer l'intégrité opérationnelle. Nous accompagnons les entreprises avant, pendant et après les incidents de sécurité.",
            "p2": "Les incidents cybernétiques exigent une action immédiate et coordonnée. Nos capacités de réponse aux incidents et de forensique sont conçues pour minimiser l'impact, préserver les preuves et soutenir la prise de décision éclairée lors d'événements critiques.",
            "features": [
                ("Tri des incidents", "Identification, classification et hiérarchisation rapides des incidents de sécurité pour limiter l'exposition et les dommages."),
                ("Containment", "Actions immédiates pour isoler les systèmes affectés, arrêter les menaces actives et prévenir d'autres compromissions."),
                ("Forensique numérique", "Collecte et analyse des preuves pour déterminer la cause racine, la portée et l'impact."),
                ("Récupération et renforcement", "Restauration sécurisée des systèmes et mise en place de contrôles pour réduire le risque de récidive."),
            ]
        }
    },
    {
        "slug": "mssp",
        "icon": "eye",
        "en": {
            "title": "Managed Security Services (MSSP)",
            "subtitle": "Continuous protection, visibility, and response for modern enterprises.",
            "p1": "VAS Group delivers fully managed security services designed to provide continuous protection, visibility, and response across enterprise infrastructure, cloud environments, and digital assets. Our MSSP services integrate people, processes, and technology.",
            "p2": "Managing security internally is complex, resource-intensive, and difficult to scale. Our Managed Security Services provide continuous monitoring, expert analysis, and rapid response—allowing your team to focus on core business objectives.",
            "features": [
                ("24/7 Monitoring", "Continuous monitoring and analysis by security professionals to detect threats in real time."),
                ("Threat Detection", "Advanced analytics and intelligence to identify suspicious activity and reduce false positives."),
                ("Incident Response", "Coordinated response to contain and remediate security events quickly."),
                ("Security Reporting", "Regular reporting and dashboards to communicate risk and performance to stakeholders."),
            ]
        },
        "fr": {
            "title": "Services de sécurité gérés (MSSP)",
            "subtitle": "Protection, visibilité et réponse continues pour les entreprises modernes.",
            "p1": "VAS Group fournit des services de sécurité entièrement gérés, conçus pour offrir une protection, une visibilité et une réponse continues sur l'infrastructure d'entreprise, les environnements cloud et les actifs numériques. Nos services MSSP intègrent les personnes, les processus et la technologie.",
            "p2": "Gérer la sécurité en interne est complexe, gourmand en ressources et difficile à faire évoluer. Nos services de sécurité gérés assurent une surveillance continue, une analyse experte et une réponse rapide, permettant à votre équipe de se concentrer sur les objectifs commerciaux principaux.",
            "features": [
                ("Surveillance 24h/24 et 7j/7", "Surveillance et analyse continues par des professionnels de la sécurité pour détecter les menaces en temps réel."),
                ("Détection des menaces", "Analyses avancées et renseignement pour identifier les activités suspectes et réduire les faux positifs."),
                ("Réponse aux incidents", "Réponse coordonnée pour contenir et remédier rapidement aux événements de sécurité."),
                ("Rapports de sécurité", "Rapports réguliers et tableaux de bord pour communiquer le risque et les performances aux parties prenantes."),
            ]
        }
    },
    {
        "slug": "grc",
        "icon": "clipboard-check",
        "en": {
            "title": "Risk, Governance & Compliance",
            "subtitle": "Align security practices with governance frameworks and regulatory expectations.",
            "p1": "VAS Group helps organizations identify, manage, and reduce cybersecurity risk while aligning security practices with governance frameworks and regulatory expectations. Our services support enterprises in building security programs that are accountable and auditable.",
            "p2": "Effective cybersecurity requires more than technical controls—it demands structured risk management, clear governance, and compliance-aware security practices. We help organizations build security programs that integrate with enterprise operations.",
            "features": [
                ("Risk Assessment", "Identify threats, vulnerabilities, and business impact across infrastructure, cloud, and digital assets."),
                ("Governance Design", "Develop and refine governance structures, policies, and controls aligned with organizational risk appetite."),
                ("Compliance Support", "Prepare for audits and align security controls with recognized frameworks and regulations."),
                ("Security Roadmap", "Build prioritized plans to reduce risk and improve maturity over time."),
            ]
        },
        "fr": {
            "title": "Risque, gouvernance et conformité",
            "subtitle": "Alignez les pratiques de sécurité sur les cadres de gouvernance et les attentes réglementaires.",
            "p1": "VAS Group aide les organisations à identifier, gérer et réduire les risques de cybersécurité tout en alignant les pratiques de sécurité sur les cadres de gouvernance et les attentes réglementaires. Nos services accompagnent les entreprises dans la construction de programmes de sécurité responsables et auditables.",
            "p2": "Une cybersécurité efficace exige plus que des contrôles techniques : elle nécessite une gestion structurée des risques, une gouvernance claire et des pratiques de sécurité conscientes de la conformité. Nous aidons les organisations à construire des programmes de sécurité intégrés aux opérations de l'entreprise.",
            "features": [
                ("Évaluation des risques", "Identifiez les menaces, les vulnérabilités et l'impact commercial sur l'infrastructure, le cloud et les actifs numériques."),
                ("Conception de la gouvernance", "Développez et affinez les structures, politiques et contrôles de gouvernance alignés sur l'appétit pour le risque de l'organisation."),
                ("Accompagnement conformité", "Préparez les audits et alignez les contrôles de sécurité sur les cadres et réglementations reconnus."),
                ("Feuille de route sécurité", "Construisez des plans priorisés pour réduire les risques et améliorer la maturité au fil du temps."),
            ]
        }
    },
    {
        "slug": "soc",
        "icon": "radar",
        "en": {
            "title": "Security Operations Center (SOC)",
            "subtitle": "24/7 detection, analysis, and response to cyber threats.",
            "p1": "VAS Group provides continuous Security Operations Center (SOC) services designed to detect, analyze, and respond to cyber threats across enterprise infrastructure, cloud environments, and digital assets. Our SOC combines skilled analysts, structured processes, and intelligence-driven tools.",
            "p2": "Modern threats move fast and often go unnoticed without continuous monitoring. Our SOC operates around the clock to detect suspicious activity early, reduce response time, and support informed decision-making.",
            "features": [
                ("Real-time Monitoring", "Real-time monitoring of logs, events, and telemetry across networks, cloud platforms, and critical systems."),
                ("Threat Analysis", "Advanced correlation and contextual analysis to identify genuine threats while minimizing false positives."),
                ("Incident Escalation", "Structured escalation processes to ensure timely response and resolution."),
                ("Threat Intelligence", "Integrate intelligence feeds to stay ahead of emerging attack patterns."),
            ]
        },
        "fr": {
            "title": "Centre des opérations de sécurité (SOC)",
            "subtitle": "Détection, analyse et réponse aux cybermenaces 24h/24 et 7j/7.",
            "p1": "VAS Group fournit des services de centre des opérations de sécurité (SOC) continus, conçus pour détecter, analyser et répondre aux cybermenaces sur l'infrastructure d'entreprise, les environnements cloud et les actifs numériques. Notre SOC combine des analystes qualifiés, des processus structurés et des outils pilotés par l'intelligence.",
            "p2": "Les menaces modernes évoluent rapidement et passent souvent inaperçues sans surveillance continue. Notre SOC fonctionne 24h/24 et 7j/7 pour détecter précocement les activités suspectes, réduire le temps de réponse et soutenir la prise de décision éclairée.",
            "features": [
                ("Surveillance en temps réel", "Surveillance en temps réel des journaux, événements et télémétrie sur les réseaux, plateformes cloud et systèmes critiques."),
                ("Analyse des menaces", "Corrélation avancée et analyse contextuelle pour identifier les véritables menaces tout en minimisant les faux positifs."),
                ("Escalade des incidents", "Processus d'escalade structurés pour garantir une réponse et une résolution rapides."),
                ("Renseignement sur les menaces", "Intégration de flux de renseignement pour anticiper les nouveaux modèles d'attaque."),
            ]
        }
    },
    {
        "slug": "blockchain-security",
        "icon": "bitcoin",
        "en": {
            "title": "Blockchain & Virtual Asset Security",
            "subtitle": "Specialized protection for blockchain infrastructure, wallets, and smart contracts.",
            "p1": "VAS Group delivers specialized cybersecurity solutions designed to protect blockchain infrastructure, cryptocurrency assets, and decentralized environments. We help enterprises secure wallets, smart contracts, nodes, and digital asset operations.",
            "p2": "Blockchain environments introduce unique risks—from key compromise and smart contract flaws to infrastructure attacks and insider threats. Our security approach is designed to safeguard digital assets across public, private, and hybrid blockchain networks.",
            "features": [
                ("Wallet Security", "Secure hot and cold wallets with access controls, key management strategies, and continuous monitoring."),
                ("Smart Contract Review", "Identify vulnerabilities through code review, threat modeling, and risk analysis before and after deployment."),
                ("Node & Infrastructure", "Protect blockchain nodes, validators, and supporting infrastructure from attacks."),
                ("Transaction Monitoring", "Detect suspicious on-chain activity and investigate potential threats to digital assets."),
            ]
        },
        "fr": {
            "title": "Sécurité blockchain et des actifs virtuels",
            "subtitle": "Protection spécialisée pour l'infrastructure blockchain, les portefeuilles et les contrats intelligents.",
            "p1": "VAS Group fournit des solutions de cybersécurité spécialisées pour protéger l'infrastructure blockchain, les actifs de cryptomonnaie et les environnements décentralisés. Nous aidons les entreprises à sécuriser les portefeuilles, les contrats intelligents, les nœuds et les opérations sur actifs numériques.",
            "p2": "Les environnements blockchain introduisent des risques uniques, allant du compromis de clés et des failles de contrats intelligents aux attaques sur l'infrastructure et aux menaces internes. Notre approche de sécurité est conçue pour protéger les actifs numériques sur les réseaux blockchain publics, privés et hybrides.",
            "features": [
                ("Sécurité des portefeuilles", "Sécurisez les portefeuilles chauds et froids avec des contrôles d'accès, des stratégies de gestion des clés et une surveillance continue."),
                ("Revue des contrats intelligents", "Identifiez les vulnérabilités par l'examen du code, la modélisation des menaces et l'analyse des risques avant et après le déploiement."),
                ("Nœuds et infrastructure", "Protégez les nœuds blockchain, les validateurs et l'infrastructure de support contre les attaques."),
                ("Surveillance des transactions", "Détectez les activités on-chain suspectes et enquêtez sur les menaces potentielles contre les actifs numériques."),
            ]
        }
    },
]


template = """<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{en_title} | VAS Group</title>
    <meta name="description" content="{en_subtitle}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="../index.html" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">VAS Group</span>
                </a>
                <div class="hidden md:flex items-center gap-8">
                    <a href="../index.html#services" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors" data-i18n="nav.services">Services</a>
                    <a href="../index.html#about" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors" data-i18n="nav.about">About</a>
                    <a href="../index.html#approach" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors" data-i18n="nav.approach">Approach</a>
                    <a href="../contact.html" class="text-sm font-medium text-slate-300 hover:text-cyan-400 transition-colors" data-i18n="nav.contact">Contact</a>
                    <a href="../contact.html" class="px-5 py-2.5 text-sm font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="nav.cta">Get in Touch</a>
                    <div class="flex items-center bg-slate-800 rounded-full p-1 border border-slate-700">
                        <button class="lang-btn px-3 py-1 text-xs font-semibold rounded-full transition-colors" data-lang="en" data-i18n="lang.en">EN</button>
                        <button class="lang-btn px-3 py-1 text-xs font-semibold rounded-full transition-colors" data-lang="fr" data-i18n="lang.fr">FR</button>
                    </div>
                </div>
                <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-300 hover:text-white">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-slate-900 border-b border-slate-800">
            <div class="px-4 py-4 space-y-3">
                <a href="../index.html#services" class="block text-sm font-medium text-slate-300 hover:text-cyan-400" data-i18n="nav.services">Services</a>
                <a href="../index.html#about" class="block text-sm font-medium text-slate-300 hover:text-cyan-400" data-i18n="nav.about">About</a>
                <a href="../index.html#approach" class="block text-sm font-medium text-slate-300 hover:text-cyan-400" data-i18n="nav.approach">Approach</a>
                <a href="../contact.html" class="block text-sm font-medium text-slate-300 hover:text-cyan-400" data-i18n="nav.contact">Contact</a>
                <div class="flex items-center gap-2 pt-2">
                    <button class="lang-btn px-3 py-1 text-xs font-semibold rounded-full transition-colors" data-lang="en" data-i18n="lang.en">EN</button>
                    <button class="lang-btn px-3 py-1 text-xs font-semibold rounded-full transition-colors" data-lang="fr" data-i18n="lang.fr">FR</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-cyan-900/20 via-slate-950 to-slate-950"></div>
        <div class="absolute inset-0 bg-grid-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="../index.html#services" class="inline-flex items-center gap-2 text-cyan-400 text-sm font-medium mb-6 hover:text-cyan-300 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> <span data-i18n="nav.services">Services</span>
            </a>
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-cyan-500/10 flex items-center justify-center">
                    <i data-lucide="{icon}" class="w-8 h-8 text-cyan-400"></i>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-sm font-medium">
                    <span data-i18n="services.label">What We Do</span>
                </div>
            </div>
            <div class="lang-content" data-lang-content="en">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">{en_title}</h1>
                <p class="text-xl text-slate-400 mb-10 max-w-3xl">{en_subtitle}</p>
                <p class="text-lg text-slate-400 mb-6 leading-relaxed max-w-4xl">{en_p1}</p>
                <p class="text-lg text-slate-400 mb-12 leading-relaxed max-w-4xl">{en_p2}</p>
                <div class="grid md:grid-cols-2 gap-6">
                    {en_features}
                </div>
            </div>
            <div class="lang-content hidden" data-lang-content="fr">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">{fr_title}</h1>
                <p class="text-xl text-slate-400 mb-10 max-w-3xl">{fr_subtitle}</p>
                <p class="text-lg text-slate-400 mb-6 leading-relaxed max-w-4xl">{fr_p1}</p>
                <p class="text-lg text-slate-400 mb-12 leading-relaxed max-w-4xl">{fr_p2}</p>
                <div class="grid md:grid-cols-2 gap-6">
                    {fr_features}
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 relative">
        <div class="absolute inset-0 bg-gradient-to-br from-cyan-900/20 to-blue-900/20"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6" data-i18n="contact.title">Don't Hesitate to Reach Out</h2>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="../contact.html" class="px-8 py-4 text-base font-semibold text-slate-950 bg-cyan-400 rounded-full hover:bg-cyan-300 transition-colors" data-i18n="contact.email">Email Us</a>
                <a href="tel:+33752964450" class="px-8 py-4 text-base font-semibold text-white border border-slate-700 rounded-full hover:bg-slate-800 transition-colors" data-i18n="contact.call">Call +33 7 52 96 44 50</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-12 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-lg font-bold text-white">VAS Group</span>
                </div>
                <div class="flex gap-8 text-sm text-slate-400">
                    <a href="../index.html#services" class="hover:text-cyan-400 transition-colors" data-i18n="nav.services">Services</a>
                    <a href="../index.html#about" class="hover:text-cyan-400 transition-colors" data-i18n="nav.about">About</a>
                    <a href="../index.html#approach" class="hover:text-cyan-400 transition-colors" data-i18n="nav.approach">Approach</a>
                    <a href="../contact.html" class="hover:text-cyan-400 transition-colors" data-i18n="nav.contact">Contact</a>
                </div>
                <div class="text-sm text-slate-500" data-i18n="footer.copy">© 2026 VAS Group. All rights reserved.</div>
            </div>
        </div>
    </footer>

    <script src="../js/i18n.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
"""


def build_features(features, lang):
    cards = []
    for title, desc in features:
        cards.append(f'''<div class="p-6 rounded-2xl bg-slate-900/50 border border-slate-800 hover:border-cyan-500/30 transition-colors">
                        <div class="w-10 h-10 rounded-lg bg-cyan-500/10 flex items-center justify-center mb-4">
                            <i data-lucide="check-circle" class="w-5 h-5 text-cyan-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">{title}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">{desc}</p>
                    </div>''')
    return "\n".join(cards)


for service in services:
    en = service["en"]
    fr = service["fr"]
    html = template.format(
        icon=service["icon"],
        en_title=en["title"],
        en_subtitle=en["subtitle"],
        en_p1=en["p1"],
        en_p2=en["p2"],
        en_features=build_features(en["features"], "en"),
        fr_title=fr["title"],
        fr_subtitle=fr["subtitle"],
        fr_p1=fr["p1"],
        fr_p2=fr["p2"],
        fr_features=build_features(fr["features"], "fr"),
    )
    path = os.path.join(services_dir, f"{service['slug']}.html")
    with open(path, "w", encoding="utf-8") as f:
        f.write(html)
    print(f"Created {path}")

print("Done.")

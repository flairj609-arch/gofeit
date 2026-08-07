let translations = {};
// Sync from dashboard language if vasgroup-lang not set directly
const dashLang = localStorage.getItem('vas_language');
const dashToCode = { English: 'en', Español: 'es', Français: 'fr', Deutsch: 'de' };
let currentLang = localStorage.getItem('vasgroup-lang') || (dashLang && dashToCode[dashLang]) || 'en';

async function loadTranslations() {
    try {
        // Determine the base path relative to the current page
        const scriptEl = document.querySelector('script[src*="i18n.js"]');
        const scriptSrc = scriptEl ? scriptEl.getAttribute('src') : '';
        const basePath = scriptSrc.replace('i18n.js', 'i18n.json');
        const response = await fetch(basePath);
        translations = await response.json();
        applyLanguage(currentLang);
    } catch (error) {
        console.error('Failed to load translations:', error);
    }
}

const footerTranslations = {
    fr: {
        'Enterprise Cybersecurity for a Secure Digital Future': 'Cybersécurité d’entreprise pour un avenir numérique sécurisé',
        'Quick Link': 'Liens rapides', 'Home': 'Accueil', 'About Us': 'À propos de nous', 'Security Approach': 'Approche de sécurité', 'Resources': 'Ressources', 'Services': 'Services', 'Policy': 'Politiques', 'Disclaimer': 'Avertissement', 'Terms & Conditions': 'Conditions générales', 'Privacy Policy': 'Politique de confidentialité', 'Cookies Policy': 'Politique relative aux cookies', 'Blockchain & Virtual Asset Security': 'Sécurité blockchain et actifs virtuels', 'Cloud & Infrastructure Security': 'Sécurité du cloud et de l’infrastructure', 'Incident Response & Digital Forensics': 'Réponse aux incidents et forensique numérique', 'Managed Security Services': 'Services de sécurité gérés', 'Risk, Governance & Compliance': 'Risque, gouvernance et conformité', 'Security Operations Center': 'Centre des opérations de sécurité'
    },
    es: {
        'Enterprise Cybersecurity for a Secure Digital Future': 'Ciberseguridad empresarial para un futuro digital seguro',
        'Quick Link': 'Enlaces rápidos', 'Home': 'Inicio', 'About Us': 'Sobre nosotros', 'Security Approach': 'Enfoque de seguridad', 'Resources': 'Recursos', 'Services': 'Servicios', 'Policy': 'Políticas', 'Disclaimer': 'Aviso legal', 'Terms & Conditions': 'Términos y condiciones', 'Privacy Policy': 'Política de privacidad', 'Cookies Policy': 'Política de cookies', 'Blockchain & Virtual Asset Security': 'Seguridad de blockchain y activos virtuales', 'Cloud & Infrastructure Security': 'Seguridad de nube e infraestructura', 'Incident Response & Digital Forensics': 'Respuesta a incidentes y análisis forense digital', 'Managed Security Services': 'Servicios de seguridad gestionados', 'Risk, Governance & Compliance': 'Riesgo, gobierno y cumplimiento', 'Security Operations Center': 'Centro de operaciones de seguridad'
    },
    de: {
        'Enterprise Cybersecurity for a Secure Digital Future': 'Unternehmens-Cybersicherheit für eine sichere digitale Zukunft',
        'Quick Link': 'Schnelllinks', 'Home': 'Startseite', 'About Us': 'Über uns', 'Security Approach': 'Sicherheitsansatz', 'Resources': 'Ressourcen', 'Services': 'Dienstleistungen', 'Policy': 'Richtlinien', 'Disclaimer': 'Haftungsausschluss', 'Terms & Conditions': 'Allgemeine Geschäftsbedingungen', 'Privacy Policy': 'Datenschutzerklärung', 'Cookies Policy': 'Cookie-Richtlinie', 'Blockchain & Virtual Asset Security': 'Blockchain- und Sicherheit virtueller Vermögenswerte', 'Cloud & Infrastructure Security': 'Cloud- und Infrastruktursicherheit', 'Incident Response & Digital Forensics': 'Incident Response und digitale Forensik', 'Managed Security Services': 'Managed Security Services', 'Risk, Governance & Compliance': 'Risiko, Governance und Compliance', 'Security Operations Center': 'Security Operations Center'
    }
};

function translateFooter(lang) {
    const footer = document.querySelector('footer');
    const replacements = footerTranslations[lang] || {};
    if (!footer) return;
    footer.querySelectorAll('p, h4, a').forEach(el => {
        const source = el.dataset.footerSource || el.textContent.trim();
        if (!el.dataset.footerSource) el.dataset.footerSource = source;
        if (replacements[source]) el.textContent = replacements[source];
        else if (lang === 'en') el.textContent = source;
    });
}

function applyLanguage(lang) {
    if (!translations[lang]) return;
    currentLang = lang;
    localStorage.setItem('vasgroup-lang', lang);
    // Sync with dashboard language key
    const langMap = { en: 'English', fr: 'Français', es: 'Español', de: 'Deutsch' };
    if (langMap[lang]) localStorage.setItem('vas_language', langMap[lang]);
    document.documentElement.lang = lang;

    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (translations[lang][key]) {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                el.placeholder = translations[lang][key];
            } else {
                el.textContent = translations[lang][key];
            }
        }
    });

    document.querySelectorAll('[data-i18n-alt]').forEach(el => {
        const key = el.getAttribute('data-i18n-alt');
        if (translations[lang][key]) {
            el.alt = translations[lang][key];
        }
    });

    translateFooter(lang);

    const hasRequestedLanguageContent = !!document.querySelector(`.lang-content[data-lang-content="${lang}"]`);
    document.querySelectorAll('.lang-content').forEach(el => {
        const contentLanguage = el.getAttribute('data-lang-content');
        const showFallback = !hasRequestedLanguageContent && contentLanguage === 'en';
        if (contentLanguage === lang || showFallback) {
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    });

    updateLangToggle(lang);

    // Re-initialize icons since language changes may affect icon-containing text
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function updateLangToggle(lang) {
    document.querySelectorAll('.lang-btn').forEach(btn => {
        if (btn.getAttribute('data-lang') === lang) {
            btn.classList.add('bg-cyan-500', 'text-slate-950');
            btn.classList.remove('text-slate-300', 'hover:text-white');
        } else {
            btn.classList.remove('bg-cyan-500', 'text-slate-950');
            btn.classList.add('text-slate-300', 'hover:text-white');
        }
    });

    const labels = { en: 'EN', fr: 'FR', es: 'ES', de: 'DE' };
    document.querySelectorAll('#site-current-language, #mobile-site-current-language, .site-current-language').forEach(el => {
        el.textContent = labels[lang] || 'EN';
    });
}

function toggleLanguage(lang) {
    applyLanguage(lang);
}

function replaceHorizontalLanguageSelectors() {
    const groups = [...new Set([...document.querySelectorAll('.lang-btn')].map(btn => btn.parentElement))];
    groups.forEach(group => {
        const options = [...group.querySelectorAll('.lang-btn')];
        if (!options.length) return;

        const wrapper = document.createElement('div');
        wrapper.className = 'relative';
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'site-language-toggle flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-800/40 border border-slate-700/40 text-xs font-semibold text-slate-300 hover:bg-slate-700/40';
        toggle.innerHTML = '<i data-lucide="globe" class="w-4 h-4 text-slate-500"></i><span class="site-current-language">EN</span><i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-500"></i>';
        const menu = document.createElement('div');
        menu.className = 'site-language-menu hidden absolute right-0 top-full mt-2 w-36 overflow-hidden rounded-xl border border-slate-700/50 bg-slate-900 shadow-2xl z-50';
        menu.innerHTML = '<button class="site-language-option w-full px-3 py-2 text-left text-xs text-slate-300 hover:bg-slate-800" data-lang="en">English</button><button class="site-language-option w-full px-3 py-2 text-left text-xs text-slate-300 hover:bg-slate-800" data-lang="fr">Français</button><button class="site-language-option w-full px-3 py-2 text-left text-xs text-slate-300 hover:bg-slate-800" data-lang="es">Español</button><button class="site-language-option w-full px-3 py-2 text-left text-xs text-slate-300 hover:bg-slate-800" data-lang="de">Deutsch</button>';
        wrapper.append(toggle, menu);
        group.replaceWith(wrapper);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    replaceHorizontalLanguageSelectors();
    loadTranslations();

    document.querySelectorAll('.lang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            toggleLanguage(this.getAttribute('data-lang'));
        });
    });

    document.querySelectorAll('.site-language-toggle').forEach(toggle => {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            toggle.parentElement.querySelector('.site-language-menu')?.classList.toggle('hidden');
        });
    });

    [['site-language-toggle', 'site-language-menu'], ['mobile-site-language-toggle', 'mobile-site-language-menu']].forEach(([toggleId, menuId]) => {
        const toggle = document.getElementById(toggleId);
        const menu = document.getElementById(menuId);
        if (!toggle || !menu) return;
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            menu.classList.toggle('hidden');
        });
    });

    document.querySelectorAll('.site-language-option').forEach(btn => {
        btn.addEventListener('click', () => {
            toggleLanguage(btn.getAttribute('data-lang'));
            document.querySelectorAll('#site-language-menu, #mobile-site-language-menu, .site-language-menu').forEach(menu => menu.classList.add('hidden'));
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('#site-language-menu, #mobile-site-language-menu, .site-language-menu').forEach(menu => menu.classList.add('hidden'));
    });
});

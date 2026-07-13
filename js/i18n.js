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

    // Toggle bilingual content blocks
    document.querySelectorAll('.lang-content').forEach(el => {
        if (el.getAttribute('data-lang-content') === lang) {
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
}

function toggleLanguage(lang) {
    applyLanguage(lang);
}

document.addEventListener('DOMContentLoaded', function() {
    loadTranslations();

    document.querySelectorAll('.lang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            toggleLanguage(this.getAttribute('data-lang'));
        });
    });
});

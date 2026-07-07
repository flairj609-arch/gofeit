let translations = {};
let currentLang = localStorage.getItem('vasgroup-lang') || 'en';

async function loadTranslations() {
    try {
        const response = await fetch('js/i18n.json');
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
    document.documentElement.lang = lang === 'fr' ? 'fr' : 'en';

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

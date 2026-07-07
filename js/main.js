document.addEventListener('DOMContentLoaded', function() {
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    // Navbar background on scroll
    const nav = document.querySelector('nav');
    if (nav) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                nav.classList.add('bg-slate-950/95');
                nav.classList.remove('bg-slate-950/80');
            } else {
                nav.classList.remove('bg-slate-950/95');
                nav.classList.add('bg-slate-950/80');
            }
        });
    }

    // Contact form handling
    const contactFormEn = document.getElementById('contact-form-en');
    const contactFormFr = document.getElementById('contact-form-fr');

    function handleFormSubmit(form, successId) {
        if (!form) return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            const name = formData.get('name');
            const email = formData.get('email');
            const subject = formData.get('subject');
            const message = formData.get('message');

            const body = `Name: ${name}%0D%0AEmail: ${email}%0D%0A%0D%0A${message}`;
            const mailtoUrl = `mailto:contact@vasgroup.it.com?subject=${encodeURIComponent(subject)}&body=${body}`;

            window.location.href = mailtoUrl;

            form.classList.add('hidden');
            const successDiv = document.getElementById(successId);
            if (successDiv) {
                successDiv.classList.remove('hidden');
            }
        });
    }

    handleFormSubmit(contactFormEn, 'form-success-en');
    handleFormSubmit(contactFormFr, 'form-success-fr');

    // Intersection Observer for fade-in animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('section h2, section h3, .group, .lang-content').forEach(el => {
        observer.observe(el);
    });
});

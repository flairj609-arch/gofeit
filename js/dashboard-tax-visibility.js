import { listenToUser, onUserAuthChange } from './firebase-users.js';

function setTaxCenterVisibility(visible) {
    document.querySelectorAll('a[href="tax-center.html"]').forEach((link) => {
        link.classList.toggle('hidden', !visible);
    });
}

onUserAuthChange(async (user) => {
    if (!user) return;

    const username = user.email?.split('@')[0];
    if (!username) return;

    listenToUser(username, (userData) => {
        const hasTaxRate = Number(userData?.totalTaxPercent) > 0;
        setTaxCenterVisibility(hasTaxRate);

        if (!hasTaxRate && window.location.pathname.endsWith('/tax-center')) {
            window.location.replace('dashboard-overview.html');
        }
    });
});

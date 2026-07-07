import { listenToUser, getVerification, signOutUser } from "./firebase-users.js";

let userDataCache = null;
let verificationCache = null;
let unsubscribeUser = null;

function getCurrentUsername() {
    const raw = localStorage.getItem('vas_current_user');
    if (!raw) return null;
    try {
        return JSON.parse(raw).username;
    } catch {
        return null;
    }
}

export function getCurrentUserData() {
    return userDataCache;
}

export function getCurrentVerification() {
    return verificationCache;
}

export function initDashboardCommon(convertAndDisplay, savedCurrency, onVerificationLoaded) {
    const username = getCurrentUsername();
    if (!username) return;

    const userNameEl = document.getElementById('user-name');
    const securityNotice = document.getElementById('security-notice-text');
    const headerBalance = document.getElementById('header-balance');
    const portfolioBalance = document.getElementById('portfolio-balance');
    const profileName = document.getElementById('profile-name');
    const profileEmail = document.getElementById('profile-email');
    const profileBalance = document.getElementById('profile-balance');

    if (userNameEl) userNameEl.textContent = username;
    if (profileName) profileName.textContent = username;

    unsubscribeUser = listenToUser(username, (data) => {
        userDataCache = data;

        if (securityNotice && data.alert) {
            securityNotice.textContent = data.alert;
        }

        if (data.totalUsd) {
            if (headerBalance) headerBalance.setAttribute('data-usd-value', data.totalUsd);
            if (portfolioBalance) portfolioBalance.setAttribute('data-usd-value', data.totalUsd);
            if (profileBalance) profileBalance.setAttribute('data-usd-value', data.totalUsd);
            if (convertAndDisplay && savedCurrency) convertAndDisplay(savedCurrency);
        }
    });

    getVerification(username).then(verification => {
        verificationCache = verification;
        if (verification && verification.email && profileEmail) {
            profileEmail.textContent = verification.email;
        }
        if (onVerificationLoaded) onVerificationLoaded(verification);
    }).catch(console.error);

    // Sign out link
    const signOutLink = document.querySelector('a[href="login.html"]');
    if (signOutLink) {
        signOutLink.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await signOutUser();
            } catch (err) {
                console.error(err);
            }
            localStorage.removeItem('vas_current_user');
            window.location.href = 'login.html';
        });
    }
}

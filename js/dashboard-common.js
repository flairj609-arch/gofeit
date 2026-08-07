import "./dashboard-content-i18n.js";
import { listenToUser, getVerification, signOutUser } from "./firebase-users.js";
import { startPriceUpdates, subscribePrices, getPrice } from "./crypto-prices.js";

let userDataCache = null;
let verificationCache = null;
let unsubscribeUser = null;
let convertAndDisplay = null;
let savedCurrency = null;

function calculateLiveTotal(assets) {
    if (!assets || !Array.isArray(assets)) {
        console.log('calculateLiveTotal: Invalid assets data', assets);
        return 0;
    }
    console.log('calculateLiveTotal: Processing assets', assets);
    if (assets.length === 0) {
        console.log('calculateLiveTotal: No assets found, returning 0');
        return 0;
    }
    return assets.reduce((total, asset) => {
        const symbolMap = { BTC: 'bitcoin', SOL: 'solana', USDT: 'tether', USDC: 'usd-coin', XRP: 'ripple', ADA: 'cardano', BNB: 'binancecoin', SUI: 'sui', ETH: 'ethereum' };
        const coinId = symbolMap[asset.symbol] || asset.symbol?.toLowerCase();
        const price = coinId ? getPrice(coinId) : (asset.price || 0);
        console.log(`Asset ${asset.symbol}: amount=${asset.amount}, coinId=${coinId}, price=${price}`);
        return total + (asset.amount || 0) * price;
    }, 0);
}

function updateBalanceDisplays(totalUsd) {
    document.querySelectorAll('[data-usd-value]').forEach(el => {
        el.setAttribute('data-usd-value', totalUsd);
    });
    if (convertAndDisplay && savedCurrency) convertAndDisplay(savedCurrency);
}

export function updatePortfolioValueLabels(currency) {
    document.querySelectorAll('#portfolio-value-label').forEach(el => {
        el.textContent = `Live Portfolio Value (${currency})`;
    });
    document.querySelectorAll('#pnl-label').forEach(el => {
        el.textContent = `P&L Today (${currency})`;
    });
}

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

export function initDashboardCommon(convertFn, currency, onVerificationLoaded) {
    const username = getCurrentUsername();
    if (!username) return;

    convertAndDisplay = convertFn;
    savedCurrency = currency;

    const userNameEl = document.getElementById('user-name');
    const securityNotice = document.getElementById('security-notice-text');
    const profileName = document.getElementById('profile-name');
    const profileEmail = document.getElementById('profile-email');

    if (userNameEl) userNameEl.textContent = username;
    if (profileName) profileName.textContent = username;
    if (profileEmail) profileEmail.textContent = '';
    document.querySelectorAll('[data-usd-value]').forEach(el => {
        el.textContent = 'Loading...';
    });

    unsubscribeUser = listenToUser(username, (data) => {
        userDataCache = data;
        document.dispatchEvent(new CustomEvent('vas:user-data', { detail: data }));

        if (securityNotice && data.alert) {
            securityNotice.textContent = data.alert;
        }

        const liveTotal = calculateLiveTotal(data.assets);
        updateBalanceDisplays(liveTotal);
    });

    startPriceUpdates();
    subscribePrices(() => {
        if (userDataCache) {
            const liveTotal = calculateLiveTotal(userDataCache.assets);
            updateBalanceDisplays(liveTotal);
        }
    });

    getVerification(username).then(verification => {
        verificationCache = verification;
        if (verification && verification.email && profileEmail) {
            profileEmail.textContent = verification.email;
        }
        if (onVerificationLoaded) onVerificationLoaded(verification);
    }).catch(console.error);

    document.querySelectorAll('a[href="login.html"]').forEach(signOutLink => {
        signOutLink.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await signOutUser();
            } catch (err) {
                console.error(err);
            }
            localStorage.removeItem('vas_current_user');
            window.location.replace('login.html');
        });
    });
}

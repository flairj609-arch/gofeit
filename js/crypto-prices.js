const COINS = [
    { id: 'bitcoin', symbol: 'BTC', name: 'Bitcoin' },
    { id: 'solana', symbol: 'SOL', name: 'Solana' },
    { id: 'tether', symbol: 'USDT', name: 'Tether' },
    { id: 'usd-coin', symbol: 'USDC', name: 'USD Coin' },
    { id: 'ripple', symbol: 'XRP', name: 'XRP' },
    { id: 'cardano', symbol: 'ADA', name: 'Cardano' },
    { id: 'binancecoin', symbol: 'BNB', name: 'BNB' },
    { id: 'sui', symbol: 'SUI', name: 'Sui' },
    { id: 'ethereum', symbol: 'ETH', name: 'Ethereum' }
];

const FALLBACK_PRICES = {
    bitcoin: 63316,
    solana: 81.41,
    tether: 0.99907,
    'usd-coin': 0.999891,
    ripple: 1.13,
    cardano: 0.179022,
    binancecoin: 578.29,
    sui: 0.742628,
    ethereum: 1779.53
};

let livePrices = {};
let coinImages = {};
let listeners = [];
let imageListeners = [];
let intervalId = null;

export function getCoinList() {
    return COINS;
}

export function getFallbackPrices() {
    return { ...FALLBACK_PRICES };
}

export function getPrice(coinId) {
    return livePrices[coinId] || FALLBACK_PRICES[coinId] || 0;
}

export function getAllPrices() {
    const prices = { ...FALLBACK_PRICES };
    Object.keys(livePrices).forEach(id => {
        prices[id] = livePrices[id];
    });
    return prices;
}

export function getCoinImage(coinId) {
    return coinImages[coinId] || '';
}

export function subscribeImages(callback) {
    imageListeners.push(callback);
    if (Object.keys(coinImages).length > 0) {
        callback({ ...coinImages });
    }
    return () => {
        imageListeners = imageListeners.filter(fn => fn !== callback);
    };
}

function notifyImageListeners() {
    const images = { ...coinImages };
    imageListeners.forEach(fn => {
        try { fn(images); } catch (err) { console.error(err); }
    });
}

export function getCoinBySymbol(symbol) {
    return COINS.find(c => c.symbol.toLowerCase() === symbol.toLowerCase()) || null;
}

export function formatPrice(price) {
    if (price >= 1000) return price.toLocaleString('en-US', { maximumFractionDigits: 0 });
    if (price >= 1) return price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 5 });
    return price.toFixed(6);
}

export function subscribePrices(callback) {
    listeners.push(callback);
    // Immediately call with current prices if available
    if (Object.keys(livePrices).length > 0) {
        callback(getAllPrices());
    }
    return () => {
        listeners = listeners.filter(fn => fn !== callback);
    };
}

function notifyListeners() {
    const prices = getAllPrices();
    listeners.forEach(fn => {
        try { fn(prices); } catch (err) { console.error(err); }
    });
}

export async function fetchCoinImages() {
    const ids = COINS.map(c => c.id).join(',');
    try {
        const res = await fetch(`https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&ids=${ids}&order=market_cap_desc&per_page=250&page=1&sparkline=false`);
        if (!res.ok) throw new Error('CoinGecko image request failed');
        const data = await res.json();
        data.forEach(coin => {
            coinImages[coin.id] = coin.image || '';
        });
        notifyImageListeners();
    } catch (err) {
        console.error('Failed to fetch coin images:', err);
    }
}

export async function fetchPrices() {
    const ids = COINS.map(c => c.id).join(',');
    try {
        const res = await fetch(`https://api.coingecko.com/api/v3/simple/price?ids=${ids}&vs_currencies=usd`);
        if (!res.ok) throw new Error('CoinGecko request failed');
        const data = await res.json();
        COINS.forEach(c => {
            livePrices[c.id] = data[c.id]?.usd || FALLBACK_PRICES[c.id];
        });
        notifyListeners();
        return getAllPrices();
    } catch (err) {
        console.error('Failed to fetch live prices:', err);
        COINS.forEach(c => {
            if (!livePrices[c.id]) livePrices[c.id] = FALLBACK_PRICES[c.id];
        });
        notifyListeners();
        return getAllPrices();
    }
}

export function startPriceUpdates(intervalMs = 60000) {
    if (intervalId) clearInterval(intervalId);
    fetchPrices();
    fetchCoinImages();
    intervalId = setInterval(fetchPrices, intervalMs);
    return intervalId;
}

export function stopPriceUpdates() {
    if (intervalId) {
        clearInterval(intervalId);
        intervalId = null;
    }
}

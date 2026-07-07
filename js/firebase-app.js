import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";
import { getStorage } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-storage.js";

const firebaseConfig = {
    apiKey: "AIzaSyDrdV2crrpkzUswVFSSCRHAbygpTIhf-pk",
    authDomain: "vas-group-prod.firebaseapp.com",
    projectId: "vas-group-prod",
    storageBucket: "vas-group-prod.firebasestorage.app",
    messagingSenderId: "370525632619",
    appId: "1:370525632619:web:74cc06494ed4807df5d92e",
    measurementId: "G-K8RFR7HB05"
};

const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);
export const db = getFirestore(app);
export const storage = getStorage(app);
export default app;

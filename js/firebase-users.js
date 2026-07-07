import {
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    signOut,
    onAuthStateChanged
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import {
    doc,
    setDoc,
    getDoc,
    collection,
    getDocs,
    updateDoc,
    deleteDoc,
    onSnapshot
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";
import { getStorage, ref, uploadBytes, getDownloadURL } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-storage.js";
import { auth, db, storage } from "./firebase-app.js";

const API_KEY = "AIzaSyDrdV2crrpkzUswVFSSCRHAbygpTIhf-pk";

export function userEmail(username) {
    return username.toLowerCase().trim() + "@vas.local";
}

export async function createFirebaseAuthUser(username, password) {
    const email = userEmail(username);
    const res = await fetch(`https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=${API_KEY}`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password, returnSecureToken: false })
    });
    const data = await res.json();
    if (!res.ok) {
        throw new Error(data.error?.message || "Failed to create auth user");
    }
    return data;
}

export async function saveUserToFirestore(username, userData) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await setDoc(ref, {
        ...userData,
        username: username.toLowerCase().trim(),
        updatedAt: new Date().toISOString()
    });
}

export async function updateUserInFirestore(username, updates) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await updateDoc(ref, {
        ...updates,
        updatedAt: new Date().toISOString()
    });
}

export async function getUserFromFirestore(username) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    const snap = await getDoc(ref);
    return snap.exists() ? snap.data() : null;
}

export async function listUsersFromFirestore() {
    const snap = await getDocs(collection(db, "users"));
    return snap.docs.map(d => d.data());
}

export async function signInUser(username, password) {
    const email = userEmail(username);
    return await signInWithEmailAndPassword(auth, email, password);
}

export async function signOutUser() {
    return await signOut(auth);
}

export function onUserAuthChange(callback) {
    return onAuthStateChanged(auth, callback);
}

export function listenToUser(username, callback) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    return onSnapshot(ref, (snap) => {
        if (snap.exists()) callback(snap.data());
    });
}

export async function uploadFile(file, path) {
    const fileRef = ref(storage, path);
    await uploadBytes(fileRef, file);
    return await getDownloadURL(fileRef);
}

export async function saveVerification(username, verificationData) {
    const ref = doc(db, "verifications", username.toLowerCase().trim());
    await setDoc(ref, {
        ...verificationData,
        username: username.toLowerCase().trim(),
        updatedAt: new Date().toISOString()
    });
}

export async function getVerification(username) {
    const ref = doc(db, "verifications", username.toLowerCase().trim());
    const snap = await getDoc(ref);
    return snap.exists() ? snap.data() : null;
}

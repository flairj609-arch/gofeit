import {
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    signOut,
    onAuthStateChanged,
    getAuth
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import { initializeApp, deleteApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import {
    doc,
    setDoc,
    getDoc,
    collection,
    getDocs,
    query,
    where,
    updateDoc,
    deleteDoc,
    onSnapshot,
    arrayUnion
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";
import { auth, db, firebaseConfig } from "./firebase-app.js?v=20260717-2";

export function userEmail(username) {
    return username.toLowerCase().trim() + "@vas.local";
}

export async function createFirebaseAuthUser(username, password) {
    const secondaryApp = initializeApp(firebaseConfig, `client-creation-${Date.now()}`);
    const secondaryAuth = getAuth(secondaryApp);

    try {
        return await createUserWithEmailAndPassword(secondaryAuth, userEmail(username), password);
    } finally {
        await deleteApp(secondaryApp);
    }
}

export async function saveUserToFirestore(username, userData, createdBy = null) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await setDoc(ref, {
        ...userData,
        username: username.toLowerCase().trim(),
        createdBy: createdBy,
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

export async function deleteUserFromFirestore(username) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await deleteDoc(ref);
}

export async function getUserFromFirestore(username) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    const snap = await getDoc(ref);
    return snap.exists() ? snap.data() : null;
}

export async function listUsersFromFirestore(createdBy = null) {
    const usersRef = collection(db, "users");
    const source = createdBy ? query(usersRef, where("createdBy", "==", createdBy)) : usersRef;
    const snap = await getDocs(source);
    return snap.docs.map(d => {
        const user = d.data();
        return {
            ...user,
            createdAt: user.createdAt || d.createTime?.toDate().toISOString() || null
        };
    });
}

export async function signInUser(username, password) {
    const email = userEmail(username);
    return await signInWithEmailAndPassword(auth, email, password);
}

export async function signInAdmin(email, password) {
    return await signInWithEmailAndPassword(auth, email, password);
}

export async function getCurrentUserIdToken() {
    if (!auth.currentUser) {
        throw new Error('Not signed in');
    }
    return await auth.currentUser.getIdToken();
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

export async function addTransaction(username, transaction) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await updateDoc(ref, {
        transactions: arrayUnion(transaction),
        updatedAt: new Date().toISOString()
    });
}

export async function recordWithdrawal(username, transaction, newAssets, totalUsd) {
    const ref = doc(db, "users", username.toLowerCase().trim());
    await updateDoc(ref, {
        transactions: arrayUnion(transaction),
        assets: newAssets,
        totalUsd: totalUsd,
        updatedAt: new Date().toISOString()
    });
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

export async function markVerificationEmailSent(username) {
    const ref = doc(db, "verifications", username.toLowerCase().trim());
    await updateDoc(ref, {
        emailSent: true,
        emailSentAt: new Date().toISOString()
    });
}

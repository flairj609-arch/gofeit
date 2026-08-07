require('dotenv').config();
const express = require('express');
const fs = require('fs');
const nodemailer = require('nodemailer');
const admin = require('firebase-admin');

let firebaseAdminReady = false;
try {
    const serviceAccountSource = process.env.FIREBASE_SERVICE_ACCOUNT_JSON ||
        (process.env.FIREBASE_SERVICE_ACCOUNT_PATH && fs.readFileSync(process.env.FIREBASE_SERVICE_ACCOUNT_PATH, 'utf8'));
    if (serviceAccountSource) {
        admin.initializeApp({
            credential: admin.credential.cert(JSON.parse(serviceAccountSource))
        });
        firebaseAdminReady = true;
    }
} catch (err) {
    console.error('Firebase Admin initialization failed:', err.message);
}

const app = express();
app.use(express.json({ limit: '1mb' }));

const ALLOWED_ORIGINS = [
    'https://vasgroup.cc',
    'https://www.vasgroup.cc',
    'http://vasgroup.cc',
    'http://www.vasgroup.cc',
    'https://vasgroup.world',
    'https://www.vasgroup.world',
    'http://vasgroup.world',
    'http://www.vasgroup.world',
    'http://localhost',
    'http://127.0.0.1'
];
const ADMIN_EMAILS = new Set(
    (process.env.ADMIN_EMAILS || '')
        .split(',')
        .map(email => email.trim().toLowerCase())
        .filter(Boolean)
);

function originAllowed(req) {
    const origin = req.headers.origin || req.headers.referer || '';
    return ALLOWED_ORIGINS.some(allowed => origin.startsWith(allowed));
}

app.use('/api/send-verification-email', (req, res, next) => {
    if (!originAllowed(req)) {
        return res.status(403).json({ error: 'Forbidden origin' });
    }
    next();
});

app.post('/api/admin/reset-user-password', async (req, res) => {
    if (!originAllowed(req)) {
        return res.status(403).json({ error: 'Forbidden origin' });
    }
    if (!firebaseAdminReady) {
        return res.status(503).json({ error: 'Password reset service is not configured' });
    }

    try {
        const token = req.headers.authorization?.startsWith('Bearer ')
            ? req.headers.authorization.slice(7)
            : '';
        if (!token) {
            return res.status(401).json({ error: 'Authentication required' });
        }

        const caller = await admin.auth().verifyIdToken(token);
        const superadminEmail = (process.env.SUPERADMIN_EMAIL || '').toLowerCase();
        if ((caller.email || '').toLowerCase() !== superadminEmail || !superadminEmail) {
            return res.status(403).json({ error: 'Superadmin access required' });
        }

        const { username, targetEmail, newPassword } = req.body || {};
        const normalizedUsername = typeof username === 'string' ? username.toLowerCase().trim() : '';
        const normalizedTargetEmail = typeof targetEmail === 'string' ? targetEmail.toLowerCase().trim() : '';
        if (typeof newPassword !== 'string' || newPassword.length < 6) {
            return res.status(400).json({ error: 'A password of at least 6 characters is required' });
        }

        let email;
        let auditTarget;
        let action;
        if (normalizedTargetEmail) {
            const superadminEmail = (process.env.SUPERADMIN_EMAIL || '').toLowerCase();
            if (!ADMIN_EMAILS.has(normalizedTargetEmail) || normalizedTargetEmail === superadminEmail) {
                return res.status(400).json({ error: 'Only non-superadmin admin accounts can be reset' });
            }
            email = normalizedTargetEmail;
            auditTarget = normalizedTargetEmail;
            action = 'reset_admin_password';
        } else if (normalizedUsername) {
            email = `${normalizedUsername}@vas.local`;
            auditTarget = normalizedUsername;
            action = 'reset_user_password';
        } else {
            return res.status(400).json({ error: 'A user or admin account is required' });
        }

        const user = await admin.auth().getUserByEmail(email);
        await admin.auth().updateUser(user.uid, { password: newPassword });
        await admin.firestore().collection('adminAuditLogs').add({
            action,
            target: auditTarget,
            performedBy: caller.email,
            createdAt: new Date().toISOString()
        });

        res.json({ success: true });
    } catch (err) {
        console.error('Password reset failed:', err.code || err.message);
        const status = err.code === 'auth/user-not-found' ? 404 : 500;
        res.status(status).json({ error: status === 404 ? 'User login account not found' : 'Failed to reset password' });
    }
});

app.post('/api/send-verification-email', async (req, res) => {
    try {
        const { to, firstName, lastName, message } = req.body || {};
        if (!to || !message) {
            return res.status(400).json({ error: 'Missing recipient or message' });
        }

        const transporter = nodemailer.createTransport({
            host: process.env.SMTP_HOST,
            port: Number(process.env.SMTP_PORT) || 587,
            secure: Number(process.env.SMTP_PORT) === 465,
            auth: {
                user: process.env.SMTP_USER,
                pass: process.env.SMTP_PASS
            }
        });

        const safeHtml = message.replace(/</g, '&lt;').replace(/\n/g, '<br>');

        await transporter.sendMail({
            from: process.env.SMTP_FROM || 'support@vasgroup.world',
            to: to.trim(),
            subject: 'Identity Verification Complete - VAS Group',
            text: message,
            html: `<div style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;max-width:640px;margin:0 auto;padding:24px;font-size:15px;line-height:1.6;white-space:pre-wrap;">${safeHtml}</div>`
        });

        res.json({ success: true });
    } catch (err) {
        console.error('Email send failed:', err);
        res.status(500).json({ error: 'Failed to send email', detail: err.message });
    }
});

app.listen(3000, '127.0.0.1', () => {
    console.log('VAS Group email server listening on http://127.0.0.1:3000');
});

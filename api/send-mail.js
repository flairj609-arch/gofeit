// Serverless contact/newsletter form endpoint — relays submissions over SMTP (mailcow).
// Configure env vars in Vercel: SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, MAIL_FROM, MAIL_TO.
import nodemailer from 'nodemailer';

export default async function handler(req, res) {
    res.setHeader('Content-Type', 'application/json');
    res.setHeader('Cache-Control', 'no-store');

    if (req.method !== 'POST') {
        res.status(405).json({ success: false, message: 'method not allowed' });
        return;
    }

    const { SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, MAIL_FROM, MAIL_TO } = process.env;
    if (!SMTP_HOST || !SMTP_USER || !SMTP_PASS || !MAIL_FROM || !MAIL_TO) {
        res.status(500).json({ success: false, message: 'mail config missing' });
        return;
    }

    const in_ = typeof req.body === 'object' && req.body !== null ? req.body : {};

    // honeypot — pretend success
    if (in_._honey) {
        res.status(200).json({ success: true });
        return;
    }

    const clean = (v) => String(v ?? '').replace(/[\r\n]/g, ' ').trim();
    const first = clean(in_.first);
    const last = clean(in_.last);
    const email = clean(in_.email);
    const subject = clean(in_._subject || 'New website enquiry');
    const role = clean(in_.role);
    const topic = clean(in_.topic);
    const message = String(in_.message ?? '').trim();

    if (!first || !last || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        res.status(422).json({ success: false, message: 'missing or invalid fields' });
        return;
    }

    const body = `Name: ${first} ${last}\nEmail: ${email}\n`
        + (topic ? `Topic: ${topic}\n` : '')
        + (role ? `Role: ${role}\n` : '')
        + `\n${message}\n`;

    try {
        const port = Number(SMTP_PORT || 587);
        const transport = nodemailer.createTransport({
            host: SMTP_HOST,
            port,
            secure: port === 465,
            requireTLS: port !== 465,
            auth: { user: SMTP_USER, pass: SMTP_PASS },
        });

        await transport.sendMail({
            from: `Gofeit Website <${MAIL_FROM}>`,
            to: MAIL_TO,
            replyTo: email,
            subject: role ? `${subject} — ${role}` : subject,
            text: body,
        });

        res.status(200).json({ success: true });
    } catch (e) {
        console.error('send-mail failed:', e.message);
        res.status(502).json({ success: false, message: 'mail send failed' });
    }
}

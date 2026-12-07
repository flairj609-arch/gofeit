<?php
$page = '';
$title = 'Privacy Policy | Gofeit';
include 'partials/header.php';
$sections = [
    'Information we collect' => 'We collect account details (name, work email, company), usage data from the apps you enable, and billing information processed by our payment providers. We never sell your data.',
    'How we use data' => 'To operate the suite, sync records between your enabled apps, run AI agent workflows you configure, provide support, and improve reliability. AI agents process data only within your workspace and under your approval controls.',
    'Data sharing' => 'We share data with subprocessors needed to run the service (cloud hosting, payment processing, email delivery) under strict contractual safeguards. A current subprocessor list is available on request.',
    'Data residency & retention' => 'Enterprise plans can choose data residency region. You may export or delete your data at any time; backups are purged within 30 days of deletion.',
    'Your rights' => 'Depending on your jurisdiction (GDPR, CCPA, and others), you may request access, correction, portability, or deletion of your personal data by contacting privacy@gofeit.com.',
    'Security' => 'Encryption in transit and at rest, SSO/SAML support, audit logging, and regular third-party penetration testing. SOC 2 Type II and ISO 27001 certified.',
    'Cookies' => 'We use essential cookies to run the service and optional analytics cookies you can decline. See our cookie preferences in account settings.',
    'Contact' => 'Questions about this policy: privacy@gofeit.com or Gofeit, Data Protection Office, London, UK.',
];
?>
<section class="max-w-3xl mx-auto px-6 pt-20 pb-10">
    <p class="section-eyebrow">Legal</p>
    <h1 class="mt-3 text-4xl font-extrabold text-slate-900">Privacy Policy</h1>
    <p class="mt-3 text-sm text-slate-400">Last updated: <?= date('F j, Y') ?></p>
    <div class="mt-10 space-y-8">
        <?php foreach ($sections as $h => $body): ?>
        <div class="reveal"><h2 class="font-extrabold text-lg text-slate-900"><?= $h ?></h2><p class="mt-2 text-sm text-slate-500 leading-relaxed"><?= $body ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'partials/footer.php'; ?>

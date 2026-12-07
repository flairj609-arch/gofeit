<?php
$page = '';
$title = 'Terms & Conditions | Gofeit';
include 'partials/header.php';
$sections = [
    'The service' => 'Gofeit provides a cloud software suite (CRM, Marketing, ERP, Finance, People, Monitor) on a subscription basis. We may improve and update the service over time; material changes to functionality you pay for will be communicated in advance.',
    'Accounts' => 'You are responsible for the accuracy of account information and for activity under your account. Keep credentials secure and notify us promptly of unauthorized use.',
    'Subscriptions & billing' => 'Plans are billed monthly or annually in advance. Trials convert to paid plans only when you add payment details. You can cancel anytime; access continues to the end of the paid period.',
    'Acceptable use' => 'You may not use the service to break the law, send spam, infringe IP rights, or probe other customers\' data. We may suspend accounts that create security or legal risk.',
    'AI agents' => 'AI agents act only within workflows you enable and under approval controls you set. You are responsible for reviewing agent actions in regulated workflows.',
    'Your data' => 'You retain all rights to your data. We process it to provide the service as described in our Privacy Policy. Export anytime | no lock in fees.',
    'Liability' => 'The service is provided "as is" with the SLAs stated in your plan. To the extent permitted by law, our aggregate liability is capped at fees paid in the prior 12 months.',
    'Governing law' => 'These terms are governed by the laws of England and Wales, unless your agreement specifies otherwise.',
    'Contact' => 'Questions about these terms: legal@gofeit.com.',
];
?>
<section class="max-w-3xl mx-auto px-6 pt-20 pb-10">
    <p class="section-eyebrow">Legal</p>
    <h1 class="mt-3 text-4xl font-extrabold text-slate-900">Terms &amp; Conditions</h1>
    <p class="mt-3 text-sm text-slate-400">Last updated: <?= date('F j, Y') ?></p>
    <div class="mt-10 space-y-8">
        <?php foreach ($sections as $h => $body): ?>
        <div class="reveal"><h2 class="font-extrabold text-lg text-slate-900"><?= $h ?></h2><p class="mt-2 text-sm text-slate-500 leading-relaxed"><?= $body ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'partials/footer.php'; ?>

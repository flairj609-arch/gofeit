<?php
$base = '/';
$page = 'about';
$jobs = require dirname(__DIR__) . '/partials/job-postings.php';
$job = null;
foreach ($jobs as $j) {
    if ($j['slug'] === 'site-reliability-engineer') { $job = $j; break; }
}
if (!$job) { http_response_code(404); exit('Not found'); }
$title = $job['title'] . ' | Careers | Gofeit';
$desc = $job['summary'];
include dirname(__DIR__) . '/partials/header.php';
include dirname(__DIR__) . '/partials/job-page.php';
include dirname(__DIR__) . '/partials/footer.php';

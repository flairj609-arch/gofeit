<?php
$page = 'features';
$title = 'Gofeit Marketing | Campaigns that prove where every lead came from';
$desc = 'Gofeit Marketing builds journeys, emails, and landing pages wired straight into your CRM, so attribution is never a guess.';
$p = [
    'slug' => 'marketing', 'name' => 'Gofeit Marketing', 'icon' => 'megaphone', 'color' => 'violet',
    'headline' => 'Marketing that knows which dollar came from where',
    'sub' => 'Journeys, emails, landing pages, and ads data wired into your CRM. When a lead closes, you see the exact path that got them there. Attribution stops being a debate.',
    'mock' => [
        'stat' => 'Active journeys', 'big' => '24', 'sub' => '38,210 contacts enrolled',
        'bars' => [55,40,72,60,88,48,90,64,76,95],
        'rows' => [
            ['route','Welcome journey converted 14% this week','Live','violet'],
            ['mail','Newsletter open rate hit 41%','Sent','sky'],
            ['target','Webinar campaign sourced $62k pipeline','ROI','emerald'],
        ],
    ],
    'perksHeadline' => 'Everything a growth team needs, nothing extra',
    'perks' => [
        ['route','Journey builder that stays simple','Drag steps onto a canvas, set delays and branches, publish. No certification required.'],
        ['pen-line','AI drafts in your voice','Feed it three past emails and it writes like your team. You edit, approve, and ship.'],
        ['layout-template','Pages and forms in minutes','Landing pages that match your brand without waiting on a developer. Forms drop leads straight into CRM.'],
        ['target','Attribution that ends arguments','First touch, last touch, and everything between, tied to real revenue instead of vanity metrics.'],
        ['users-2','Segments that stay fresh','Audiences update themselves as customer data changes. No stale exports, ever.'],
        ['flask-conical','Testing built in','Subject lines, send times, page variants. Winners roll out automatically when the data is clear.'],
    ],
    'steps' => [
        ['Connect your audience','Sync contacts from CRM or import a list. Segments build themselves around the data you already have.'],
        ['Launch a journey','Pick a template, swap in your copy and pages, press go. Drafts from AI if you want a head start.'],
        ['Watch the money trail','Every send, click, and conversion lands on the customer record. Revenue attribution shows up on its own.'],
    ],
    'stats' => [['4.6','x','average campaign return'],['41','%','median email open rate'],['3','','minutes to publish a page'],['38','k','leads captured monthly']],
    'personas' => [
        ['rocket','Growth marketers','Ship campaigns without a developer queue. Journeys, pages, and tests in one place.'],
        ['mic','Content teams','AI drafts in your brand voice, SEO hints while you write, and proof of what each piece earned.'],
        ['users','Sales leaders','See which campaigns actually created pipeline, not just clicks. Marketing finally reads the same scoreboard.'],
    ],
    'faqs' => [
        ['Do I need CRM to use Marketing?','No. It works standalone, though pairing it with CRM is what unlocks revenue attribution end to end.'],
        ['Can I send from my own domain?','Yes. Guided DNS setup for DKIM and SPF, usually done in ten minutes.'],
        ['What happens to my Mailchimp data?','The importer brings lists, tags, and campaign history. Your templates come along too.'],
    ],
    'cta' => 'Launch a campaign you can actually measure',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

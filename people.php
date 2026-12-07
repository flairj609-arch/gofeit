<?php
$page = 'features';
$title = 'Gofeit People | HR that grows with your team';
$desc = 'Gofeit People covers employee records, time off, onboarding, and reviews in one HR app people actually log into.';
$p = [
    'slug' => 'people', 'name' => 'Gofeit People', 'icon' => 'briefcase', 'color' => 'amber',
    'headline' => 'HR software your team actually opens',
    'sub' => 'Records, onboarding, time off, and reviews in one place. The org chart draws itself, checklists run themselves, and nobody hunts for the PTO spreadsheet again.',
    'mock' => [
        'stat' => 'Team overview', 'big' => '180', 'sub' => 'people, 4 offices',
        'bars' => [70,55,82,64,90,48,75,88,60,92],
        'rows' => [
            ['user-plus','Priya completed onboarding day one','Done','emerald'],
            ['calendar','3 time off requests waiting','Review','amber'],
            ['award','Q4 review cycle is 82% complete','Live','amber'],
        ],
    ],
    'perksHeadline' => 'People ops without the paper trail',
    'perks' => [
        ['user-plus','Onboarding that runs itself','Checklists fire when an offer is signed. Accounts, equipment, and intros handled before day one.'],
        ['calendar-days','Time off without the math','Requests, approvals, balances, and holidays in one calendar everyone can see.'],
        ['network','An org chart that stays true','Built live from your employee records. Reorgs are a drag, literally.'],
        ['award','Reviews people do not dread','Cycles, goals, and feedback in a flow that takes minutes a week, not a quarterly panic.'],
        ['clock','Attendance and shifts','Clock ins, schedules, and overtime tracking for teams that need it, invisible for those that do not.'],
        ['folder-lock','Records kept safe','Contracts, docs, and personal data behind role based access and a full audit trail.'],
    ],
    'steps' => [
        ['Import your team','Spreadsheet in, org chart out. Roles, managers, and locations fall into place automatically.'],
        ['Set your policies','Time off rules, onboarding checklists, review cadence. Templates get you 90% there.'],
        ['Let it run','Requests route to the right manager, reminders nudge themselves, and you get the summary.'],
    ],
    'stats' => [['64','%','faster onboarding'],['96','%','of requests approved same day'],['4','','minutes to book time off'],['180','','happy humans on average']],
    'personas' => [
        ['users','HR teams','One system of record instead of five spreadsheets and a shared drive.'],
        ['briefcase','Managers','Approve, review, and plan in minutes. Your team, their time off, and their goals on one page.'],
        ['smile','Everyone else','Book holiday, find a colleague, update your details. Self serve that actually serves.'],
    ],
    'faqs' => [
        ['Does it handle payroll?','It prepares everything payroll needs and exports clean to providers like Gusto, Deel, and ADP.'],
        ['Can employees self serve?','Yes, that is the point. Time off, documents, profile updates, and payslip access without pinging HR.'],
        ['How does it handle sensitive data?','Role based access, full audit logs, data residency options, and encryption everywhere.'],
    ],
    'cta' => 'Give HR their spreadsheet-free life',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

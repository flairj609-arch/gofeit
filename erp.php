<?php
$page = 'features';
$title = 'Gofeit ERP | Inventory, orders, and operations that keep up';
$desc = 'Gofeit ERP connects inventory, purchasing, and fulfillment to your live sales pipeline across every location.';
$p = [
    'slug' => 'erp', 'name' => 'Gofeit ERP', 'icon' => 'boxes', 'color' => 'rose',
    'headline' => 'Operations that know what sales just promised',
    'sub' => 'Inventory, purchasing, orders, and fulfillment across every location, planned against the real pipeline. When a big deal moves to closing, stock planning already knows.',
    'mock' => [
        'stat' => 'Orders this week', 'big' => '1,847', 'sub' => '97% shipped on time',
        'bars' => [60,45,80,55,90,68,84,52,76,95],
        'rows' => [
            ['warehouse','Warehouse B restocked 340 units','Done','rose'],
            ['truck','Order #88214 shipped to Figma','Transit','sky'],
            ['bell-ring','SKU-1142 hits reorder point Friday','Planned','amber'],
        ],
    ],
    'perksHeadline' => 'From purchase order to porch, tracked',
    'perks' => [
        ['warehouse','Inventory everywhere, one view','Stock levels across warehouses, stores, and in transit. Counts sync the moment anything moves.'],
        ['file-text','Purchasing without the chains','POs raise themselves at reorder points. Vendors, terms, and history all in one place.'],
        ['package','Orders that route themselves','Fulfillment picks the best location automatically. Split shipments and backorders handled without drama.'],
        ['line-chart','Demand forecasts tied to sales','The pipeline you already have becomes your demand signal. Stock what is actually about to sell.'],
        ['scan-barcode','Barcodes and scanning','Receive, pick, and count with phones or scanners. No proprietary hardware to buy.'],
        ['repeat','Returns that do not sting','RMAs, restocking, and refunds wired into Finance automatically.'],
    ],
    'steps' => [
        ['Map your locations','Add warehouses and stores, import your SKUs, set reorder points. The importer eats supplier spreadsheets for breakfast.'],
        ['Connect the flow','Orders from CRM and your storefronts land in one queue, routed to the right location automatically.'],
        ['Stop guessing stock','Forecasts blend sales velocity with the live pipeline. Purchasing suggestions arrive before the shortage does.'],
    ],
    'stats' => [['97','%','orders shipped on time'],['64','%','less dead stock on shelves'],['1240','','SKUs tracked on average'],['38','k','orders routed monthly']],
    'personas' => [
        ['package-search','Ops managers','Every location, every SKU, every order in one view. Firefighting becomes planning.'],
        ['store','Retail and ecommerce','Storefront orders, warehouse stock, and returns in one loop that never loses count.'],
        ['factory','Makers and distributors','Purchase orders, bills of materials, and vendor lead times without the ERP price tag.'],
    ],
    'faqs' => [
        ['Is this real ERP or just inventory tracking?','Real order to cash: inventory, purchasing, fulfillment, vendors, and financials wiring into Gofeit Finance. Manufacturing BOMs included on the suite plan.'],
        ['Can it talk to my online store?','Shopify, WooCommerce, and a REST API for anything custom. Orders sync in seconds.'],
        ['What about multiple warehouses?','Unlimited locations on every plan. Transfers, splits, and per-location reorder points built in.'],
    ],
    'cta' => 'Run operations on facts, not hunches',
];
include 'partials/header.php';
include 'partials/product-page.php';
include 'partials/footer.php';

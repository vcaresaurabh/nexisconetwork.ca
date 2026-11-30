<?php
declare(strict_types=1);
/**
 * Nexisco Network — Pricing Plans
 * Five monthly tiers spanning web, marketing & ecommerce.
 * Dual-currency: USD and CAD. By default CAD mirrors USD — the owner can
 * set different CAD values here if desired (see OWNER TO-DO).
 * No security / monitoring / backup / IT-support line items.
 *
 * Every line below is something the business delivers to every client on that
 * plan (reworded 1 Dec 2026 — see docs/compliance-changes-2026-12-01.md).
 * Do not add items that cannot be shown to a client: no "enterprise platform",
 * "priority support", "unlimited", "advanced/custom analytics dashboard".
 * Ad spend is never included in a plan. Exact page counts, update allowances
 * and timelines are fixed in the client's written quote.
 */

$PRICING_PLANS = [
  [
    'id'       => 'starter',
    'name'     => 'Starter',
    'tagline'  => 'A simple website for a new business.',
    'featured' => false,
    'price'    => ['usd' => 99, 'cad' => 99],
    'features' => [
      '5-page website built from our design templates, in your branding',
      'Mobile-friendly layout',
      'Contact form',
      'Basic SEO setup (page titles, descriptions, sitemap)',
      'Small content updates each month',
    ],
  ],
  [
    'id'       => 'basic',
    'name'     => 'Basic',
    'tagline'  => 'More pages and a small online store.',
    'featured' => false,
    'price'    => ['usd' => 149, 'cad' => 149],
    'features' => [
      '10-page website built from our design templates, in your branding',
      'On-page SEO for every page',
      'Speed optimization',
      'Google Analytics set up in your own account',
      'Small online store (starter catalogue)',
      'Content updates each month',
    ],
  ],
  [
    'id'       => 'pro',
    'name'     => 'Pro',
    'tagline'  => 'A custom-designed site with a store.',
    'featured' => true,
    'badge'    => 'Recommended',
    'price'    => ['usd' => 549, 'cad' => 549],
    'features' => [
      'Custom website design (not a template)',
      'On-page SEO and a keyword plan',
      'Online store with up to 50 products',
      'Analytics and conversion tracking in your own accounts',
      'Email marketing setup',
      'Monthly report',
      'Single point of contact',
    ],
  ],
  [
    'id'       => 'advanced',
    'name'     => 'Advanced',
    'tagline'  => 'Website, store and ad campaign setup.',
    'featured' => false,
    'price'    => ['usd' => 999, 'cad' => 999],
    'features' => [
      'Custom website design (not a template)',
      'Ongoing SEO: on-page work and a content plan',
      'Online store with no fixed product limit',
      'Ad campaign setup on one platform (ad spend not included)',
      'Landing pages for your campaigns',
      'Analytics and conversion tracking in your own accounts',
      'Monthly report',
      'Single point of contact',
    ],
  ],
  [
    'id'       => 'enterprise', // id kept so existing /start-project?plan=enterprise links still work
    'name'     => 'Complete',
    'tagline'  => 'Website, SEO and ads management together.',
    'featured' => false,
    'price'    => ['usd' => 1299, 'cad' => 1299],
    'features' => [
      'Everything in Advanced',
      'Ongoing ads management on one platform (ad spend not included)',
      'Ongoing SEO: on-page work and new content',
      'Landing-page improvements based on campaign results',
      'Monthly report and review call',
      'Single point of contact',
    ],
  ],
];

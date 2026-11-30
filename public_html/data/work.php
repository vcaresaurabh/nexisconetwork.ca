<?php
declare(strict_types=1);
/**
 * Nexisco Network — Client work (portfolio)
 *
 * REAL, CLIENT-APPROVED WORK ONLY. This list is empty until the owner supplies
 * real entries; while it is empty the /work page does not exist (404), nothing
 * links to it, and /portfolio keeps redirecting to /services.
 *
 * Rules for every entry (see CLAUDE.md, Google Ads compliance rules):
 *   - The client is real, Nexisco Network Inc. did the work described, and the
 *     client has agreed in writing to be shown. Set 'approved' => true only then.
 *   - 'summary' and 'scope' state what was done. No results, percentages,
 *     rankings, revenue or quotes unless the client supplied them in writing.
 *   - 'image' is a real screenshot of the delivered work, saved under
 *     /assets/img/work/. Never a stock photo or a mock-up.
 *   - 'url' is the client's live site, only if the work is still live there.
 *
 * Example (copy, fill in, and remove the comment marks):
 *
 *   [
 *     'client'   => 'Client business name',
 *     'location' => 'City, Province/State',
 *     'year'     => '2026',
 *     'services' => ['Web Development'],
 *     'summary'  => 'One or two plain sentences on what we built.',
 *     'scope'    => ['5-page marketing website', 'Contact form', 'Launch on the client\'s domain'],
 *     'url'      => 'https://client-site.example',
 *     'image'    => '/assets/img/work/client-name.png',
 *     'image_alt'=> 'Home page of the client\'s website',
 *     'approved' => true,
 *   ],
 */

$WORK_ITEMS = [
];

/** Entries that may be shown: approved, with a client name and a summary. */
function work_items(): array {
    global $WORK_ITEMS;
    return array_values(array_filter($WORK_ITEMS, static fn(array $w): bool =>
        ($w['approved'] ?? false) === true
        && trim((string)($w['client'] ?? '')) !== ''
        && trim((string)($w['summary'] ?? '')) !== ''
    ));
}

function work_available(): bool {
    return work_items() !== [];
}

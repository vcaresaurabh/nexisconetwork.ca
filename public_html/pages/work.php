<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../data/work.php';

// The router only sends visitors here when work_available() is true.
$work = work_items();

$page_title       = 'Our Work — Client Projects | Nexisco Network';
$page_description = 'Client projects delivered by ' . business('legal_name') . ', shown with each client\'s permission.';
$page_canonical   = 'https://nexisconetwork.ca/work';

require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<section class="relative overflow-hidden grain" style="background:var(--bg-primary)">
  <div class="relative z-10 container-wide pb-12 pt-40">
    <div class="label-tag mb-4" data-anim="fade-up">Our Work</div>
    <h1 class="text-display mb-4 max-w-3xl">Client projects</h1>
    <p class="text-xl max-w-2xl" style="color:var(--text-secondary)" data-anim="fade-up">
      Work we have delivered, shown with each client's permission. We describe what we built, not results we cannot prove.
    </p>
  </div>
</section>

<section class="relative section-padding overflow-hidden" style="background:var(--bg-secondary)">
  <div class="relative z-10 container-wide">
    <div class="grid md:grid-cols-2 gap-8">
      <?php foreach ($work as $w): ?>
      <article class="glass rounded-3xl overflow-hidden" data-anim="fade-up">
        <?php if (!empty($w['image'])): ?>
        <img src="<?= e($w['image']) ?>" alt="<?= e($w['image_alt'] ?? ('Screenshot of work for ' . $w['client'])) ?>"
             loading="lazy" style="width:100%;height:auto;display:block;border-bottom:1px solid var(--border-subtle)">
        <?php endif; ?>
        <div class="p-8">
          <h2 class="text-h2 mb-1"><?= e($w['client']) ?></h2>
          <p class="text-sm mb-4" style="color:var(--text-tertiary)">
            <?= e(implode(' · ', array_filter([
                $w['location'] ?? '',
                $w['year'] ?? '',
                implode(', ', $w['services'] ?? []),
            ]))) ?>
          </p>
          <p class="mb-4" style="color:var(--text-secondary)"><?= e($w['summary']) ?></p>
          <?php if (!empty($w['scope'])): ?>
          <ul class="space-y-1.5 text-sm mb-5" style="color:var(--text-secondary)">
            <?php foreach ($w['scope'] as $s): ?>
            <li>✓ <?= e($s) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <?php if (!empty($w['url'])): ?>
          <a href="<?= e($w['url']) ?>" class="underline hover:text-slate-900 text-sm" rel="noopener" target="_blank">
            Visit <?= e(parse_url($w['url'], PHP_URL_HOST) ?: $w['url']) ?>
          </a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <p class="text-center text-sm mt-12" style="color:var(--text-secondary)">
      Want something similar? <a href="/start-project" class="underline hover:text-slate-900">Get a free quote</a>.
    </p>
  </div>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

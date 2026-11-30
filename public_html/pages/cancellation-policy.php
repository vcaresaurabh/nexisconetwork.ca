<?php
require_once __DIR__ . '/../includes/helpers.php';
$page_title       = 'Cancellation Policy | Nexisco Network';
$page_description = 'How to cancel a project engagement or monthly retainer with Nexisco Network, an ' . business('positioning') . '. Notice periods, fees for work in progress, deposits, and how cancellation relates to refunds.';
$page_canonical   = 'https://nexisconetwork.ca/cancellation-policy';
$last_updated     = 'December 1, 2026';
require_once __DIR__ . '/../partials/head.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<section class="relative pt-36 pb-6 overflow-hidden" style="background:var(--bg-primary)">
  <div class="glow-orb glow-orb-cyan" style="width:400px;height:400px;top:-5%;right:5%;opacity:0.10" aria-hidden="true"></div>
  <div class="relative z-10 container-narrow">
    <div class="label-tag mb-4">Legal</div>
    <h1 class="text-h1 mb-2">Cancellation Policy</h1>
    <p class="text-sm" style="color:var(--text-tertiary)">Last updated: <?= e($last_updated) ?></p>
  </div>
</section>

<section class="relative py-16 overflow-hidden" style="background:var(--bg-primary)">
  <div class="bg-grid absolute inset-0 z-0 opacity-20" aria-hidden="true"></div>
  <div class="relative z-10 container-narrow">
    <div class="glass rounded-3xl p-8 md:p-12 prose-legal">

      <p><em>This Cancellation Policy ("Policy") is issued by <?= e(business_identity()) ?>. We are an <?= e(business('positioning')) ?>, and our work is delivered online. This Policy forms part of our <a href="/terms">Terms of Service</a> and should be read together with our <a href="/refund-policy">Refund Policy</a>. Capitalized terms used here have the meanings given in the Terms of Service.</em></p>

      <h2>1. Scope</h2>
      <p>This Policy explains how you may cancel an engagement with us and what happens to fees, deposits, and work in progress when you do. It applies to two kinds of engagement:</p>
      <ul>
        <li><strong>Project engagements:</strong> fixed-scope work such as a web development build, an ecommerce development project, or a defined digital marketing campaign, governed by a signed proposal or statement of work ("SOW").</li>
        <li><strong>Monthly plans and retainers:</strong> ongoing services billed on a recurring monthly basis, such as continuing digital marketing, maintenance, or optimization work, with a minimum term of <?= e(business('min_term')) ?>.</li>
      </ul>
      <p>Where a specific SOW or order form sets different cancellation terms, the terms of that document control to the extent of any conflict with this Policy.</p>

      <h2>2. How to Cancel</h2>
      <p>To cancel a project engagement or a monthly plan or retainer, send written notice to <a href="<?= e(business_mailto()) ?>"><?= e(business('email')) ?></a> from the email address associated with your account, and quote your project name or invoice number. Cancellation takes effect on the date we receive your written notice (or a later date that you specify in that notice). For a monthly plan or retainer, that date starts the notice period in Section 4, and the plan or retainer stays active until the notice period ends. Verbal or phone cancellations are not effective until confirmed by us in writing.</p>

      <h2>3. Cancelling a Project Engagement</h2>
      <ul>
        <li><strong>Work already completed or in progress is payable.</strong> When you cancel a project, you remain responsible for all services delivered up to the effective cancellation date, plus any work that is genuinely in progress at that time and any non-recoverable costs we have committed to on your behalf (for example, paid licenses, stock assets, or third-party services purchased for your project).</li>
        <li><strong>Deposits.</strong> Project work typically begins after an upfront deposit. Deposits reserve time on our schedule and cover early-stage work such as discovery, planning, and design. Unless your SOW states otherwise, once project work has commenced, deposits are non-refundable to the extent that effort has been spent, and they are credited against the fees you owe for work completed.</li>
        <li><strong>Final reconciliation.</strong> After cancellation, we will issue a final statement that reconciles amounts already paid against the value of work delivered and committed costs. If you have paid more than the amount owed, the difference is handled under our <a href="/refund-policy">Refund Policy</a>. If you have paid less, the balance becomes due on the final invoice.</li>
        <li><strong>Deliverables and ownership.</strong> For a one-time project engagement, transfer of any work product, files, or accounts is subject to full payment of amounts owed, as set out in our <a href="/terms">Terms of Service</a>.</li>
      </ul>

      <h2>4. Cancelling a Monthly Plan or Retainer</h2>
      <ul>
        <li><strong>Minimum term.</strong> Monthly plans and retainers have a minimum term of <?= e(business('min_term')) ?>.</li>
        <li><strong>Notice period.</strong> Either party may cancel a monthly plan or retainer by giving at least <?= e(business('cancellation_notice')) ?>' written notice. Your plan or retainer remains active, and fees remain payable, through the end of the notice period.</li>
        <li><strong>Final billing cycle.</strong> Monthly fees are not pro-rated for partial months unless your agreement says so. You will be billed in full for the billing cycle in which the notice period ends, and we will complete the agreed work for that cycle.</li>
        <li><strong>Work in progress.</strong> Any campaign, build, or task already underway at the cancellation date will be completed or responsibly paused, and the time spent remains payable.</li>
        <li><strong>Website ownership.</strong> A website delivered under a monthly plan is <?= e(business('site_ownership')) ?>. When ownership transfers, we send you the website files by email or transfer the relevant accounts to you. If you cancel before 12 monthly payments and choose not to pay the balance, nothing further is owed beyond amounts already due, and your licence to use the website ends at the end of the notice period. See our <a href="/terms">Terms of Service</a>.</li>
        <li><strong>No auto-renewal traps.</strong> After the minimum term, plans and retainers continue month to month until cancelled. We will not lock you into a long-term renewal without your written agreement.</li>
      </ul>

      <h2>5. Fees, Deposits, and Currency</h2>
      <p>We invoice in either U.S. dollars (USD) or Canadian dollars (CAD), as stated on your proposal, order form, or invoice. Any amounts payable on cancellation — including completed work, in-progress work, committed third-party costs, and the final plan or retainer cycle — are charged in the same currency as your original engagement. Applicable taxes are added where required by law.</p>

      <h2>6. How Cancellation Relates to Refunds</h2>
      <p>Cancellation and refunds are related but separate. This Policy governs <em>how and when</em> an engagement ends and which fees remain payable. Whether any amount you have already paid is returned to you is determined by our <a href="/refund-policy">Refund Policy</a>. In general, fees for work already completed, work in progress, deposits applied to delivered work, and non-recoverable third-party costs are not refundable. Where you have prepaid for work that was not started or delivered, that portion is assessed for refund under the <a href="/refund-policy">Refund Policy</a>. Approved refunds are issued in your original payment currency (USD or CAD) to the original payment method.</p>

      <h2>7. Cancellation by Us</h2>
      <p>We may cancel or suspend an engagement, on written notice, where there is non-payment of undisputed invoices, a material breach of our <a href="/terms">Terms of Service</a>, abusive conduct toward us, a request to perform work that is unlawful or violates third-party rights, or circumstances beyond our reasonable control. If we cancel for these reasons, fees for work already completed and committed costs remain payable. If we cancel for our own convenience and no fault of yours, we will refund any prepaid fees for work not yet performed, in line with the <a href="/refund-policy">Refund Policy</a>.</p>

      <h2>8. Pausing Instead of Cancelling</h2>
      <p>If your circumstances change, you may ask to pause a project or retainer rather than cancel it. Pauses are arranged on a case-by-case basis in writing and may affect timelines, scheduling, and previously quoted pricing. Costs already committed for the paused work remain payable.</p>

      <h2>9. Governing Law</h2>
      <p>This Policy is governed by the laws of the Province of Alberta and the federal laws of Canada applicable therein, without regard to conflict-of-laws principles. Nothing in this Policy limits any non-waivable rights you may have under the mandatory consumer-protection laws of your own jurisdiction.</p>

      <h2>10. Questions and Notices</h2>
      <p>To cancel, request a pause, or ask a question about this Policy, contact us:</p>
      <?php $reg_office = business('registered_office'); ?>
      <address class="not-italic">
        <strong><?= e(business('legal_name')) ?></strong><br>
        <?= e($reg_office['street']) ?><br>
        <?= e($reg_office['city']) ?>, <?= e($reg_office['region']) ?> <?= e($reg_office['postal_code']) ?><br>
        <?= e($reg_office['country']) ?><br>
        Phone: <a href="<?= e(business_tel_href()) ?>"><?= e(business('phone')) ?></a><br>
        Email: <a href="<?= e(business_mailto()) ?>"><?= e(business('email')) ?></a>
      </address>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
<?php require_once __DIR__ . '/../partials/scripts.php'; ?>

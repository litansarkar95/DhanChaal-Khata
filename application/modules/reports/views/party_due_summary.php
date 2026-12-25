<?php
$todayFormatted = date('d-m-Y');
$dateVal        = !empty($as_on_date) ? date('d-m-Y', strtotime((string) $as_on_date)) : $todayFormatted;
$activeRole     = $summary['party_role'] ?? ($party_role ?? 'Customer');
$rows           = $summary['rows'] ?? [];
$totalRows      = count($rows);
$totReceivable  = (float) ($summary['total_receivable'] ?? 0);
$totPayable     = (float) ($summary['total_payable'] ?? 0);
$netBalance     = (float) ($summary['net_balance'] ?? abs($totReceivable - $totPayable));
$companyName    = $setting->company_name ?? $setting->title ?? 'Due Summary';
$roleOptions    = ['Customer', 'Supplier', 'Broker', 'Both'];
?>

<style>
.ds-total-row td {
  background: #f1f5f9 !important;
  font-weight: 700;
  border-top: 2px solid #1e3a8a !important;
}
.ds-print-head { display: none; }
@media print {
  .no-print { display: none !important; }
  .ds-print-head { display: block; text-align: center; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid #cbd5e1; }
  .card { border: none !important; box-shadow: none !important; }
  .table-responsive { overflow: visible !important; }
  body { background: #fff !important; }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <h1 class="page-title mb-0 mt-1"><?= html_escape($activeRole); ?> Due Summary</h1>
  <div class="d-flex flex-wrap gap-2 align-items-center">
    <div class="btn-group" role="group">
      <?php foreach ($roleOptions as $rTab): ?>
        <?php $tabUrl = site_url('reports/ledger_reports/due_summary?party_role=' . urlencode($rTab) . '&as_on_date=' . urlencode($dateVal)); ?>
        <a href="<?= html_escape($tabUrl); ?>"
           class="btn btn-sm <?= ($activeRole === $rTab) ? 'btn-primary' : 'btn-light border'; ?>">
          <?= html_escape($rTab); ?>
        </a>
      <?php endforeach; ?>
    </div>
    <button type="button" onclick="window.print();" class="btn btn-primary btn-sm">
      <i class="bi bi-printer"></i> Print / PDF
    </button>
  </div>
</div>

<div class="card">
  <div class="card-body border-bottom no-print">
    <form class="filter-form" method="get" action="<?= site_url('reports/ledger_reports/due_summary'); ?>">
      <div class="ff">
        <label class="form-label" for="fRole">Party Type</label>
        <select class="form-select" id="fRole" name="party_role">
          <?php foreach ($roleOptions as $rOpt): ?>
            <option value="<?= html_escape($rOpt); ?>" <?= ($activeRole === $rOpt) ? 'selected' : ''; ?>>
              <?= html_escape($rOpt); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="ff">
        <label class="form-label" for="fAsOnDate">As On Date</label>
        <input type="text"
               class="form-control datepicker"
               id="fAsOnDate"
               name="as_on_date"
               value="<?= html_escape($dateVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>

      <div class="ff ff-search">
        <label class="form-label" for="fDueSearch">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search"
                 class="form-control"
                 id="fDueSearch"
                 name="q"
                 value="<?= html_escape($q ?? ''); ?>"
                 placeholder="Name, code or phone"
                 autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?= site_url('reports/ledger_reports/due_summary?party_role=' . urlencode($activeRole)); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="card-body py-2 border-bottom">
    <div class="ds-print-head">
      <h4 class="mb-1"><?= html_escape($companyName); ?></h4>
      <div class="small text-muted">
        <strong><?= html_escape($activeRole); ?> Due Summary</strong> | As on: <strong><?= html_escape($dateVal); ?></strong>
      </div>
    </div>
    <div class="small text-muted">
      Showing all <strong><?= $totalRows; ?></strong> <?= html_escape(strtolower($activeRole)); ?> records
      &nbsp;|&nbsp; Receivable: <strong>&#2547; <?= number_format($totReceivable, 2); ?></strong>
      &nbsp;|&nbsp; Payable: <strong>&#2547; <?= number_format($totPayable, 2); ?></strong>
      &nbsp;|&nbsp; Net: <strong>&#2547; <?= number_format($netBalance, 2); ?></strong>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack" id="dueSummaryTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Party Name</th>
          <th>Phone</th>
          <th>Type</th>
          <th>Side</th>
          <th class="text-end">Balance (&#2547;)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rows)): ?>
          <?php foreach ($rows as $idx => $r): ?>
            <?php
            $ledgerUrl = site_url('reports/ledger_reports/party_ledger?party_role=' . urlencode($activeRole) . '&party_id=' . (int) $r->id);
            $side      = $r->balance_side ?? 'Receivable';
            $badge     = ($side === 'Payable') ? 'warning' : 'success';
            ?>
            <tr>
              <td data-label="#"><div class="cv"><?= (int) ($idx + 1); ?></div></td>
              <td class="cell-title" data-label="Party Name">
                <div class="cv"><a href="<?= html_escape($ledgerUrl); ?>" class="fw-semibold"><?= html_escape($r->party_name); ?></a></div>
              </td>
              <td data-label="Phone"><div class="cv"><?= html_escape($r->phone ?: '—'); ?></div></td>
              <td data-label="Type"><div class="cv"><span class="badge-soft info"><?= html_escape($r->party_type); ?></span></div></td>
              <td data-label="Side"><div class="cv"><span class="badge-soft <?= html_escape($badge); ?>"><?= html_escape($side); ?></span></div></td>
              <td data-label="Balance" class="text-end"><div class="cv fw-bold"><?= number_format((float) $r->balance, 2); ?></div></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">No <?= html_escape(strtolower($activeRole)); ?> records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
      <?php if (!empty($rows)): ?>
        <tfoot>
          <tr class="ds-total-row">
            <td colspan="5" class="text-end">
              Receivable: &#2547; <?= number_format($totReceivable, 2); ?> | Payable: &#2547; <?= number_format($totPayable, 2); ?> &rarr; Net Balance
            </td>
            <td class="text-end">&#2547; <?= number_format($netBalance, 2); ?></td>
          </tr>
        </tfoot>
      <?php endif; ?>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && window.jQuery.fn.datepicker) {
    window.jQuery('.datepicker').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true
    });
  }
});
</script>
<?php
$todayFormatted = date('d-m-Y');
$fromVal        = !empty($from_date) ? date('d-m-Y', strtotime((string) $from_date)) : $todayFormatted;
$toVal          = !empty($to_date) ? date('d-m-Y', strtotime((string) $to_date)) : $todayFormatted;
$repFromDisp    = !empty($report['from_date']) ? date('d-m-Y', strtotime((string) $report['from_date'])) : $fromVal;
$repToDisp      = !empty($report['to_date']) ? date('d-m-Y', strtotime((string) $report['to_date'])) : $toVal;
$entries        = $report['entries'] ?? [];
$totalEntries   = count($entries);
$totalDebit     = (float) ($report['total_debit'] ?? 0);
$totalCredit    = (float) ($report['total_credit'] ?? 0);
?>

<style>
.db-report-banner {
  background: #f8fafc;
}
.db-total-row td {
  background: #f1f5f9 !important;
  font-weight: 700;
}
@media print {
  .no-print { display: none !important; }
  .card { border: none !important; box-shadow: none !important; }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <h1 class="page-title mb-0 mt-1">Day Book Report</h1>
  <div class="d-flex flex-wrap gap-2 align-items-center">
    <a href="<?= site_url('reports/ledger_reports/party_ledger'); ?>" class="btn btn-light border">
      <i class="bi bi-people"></i> Party Ledger
    </a>
    <button type="button" onclick="window.print();" class="btn btn-primary">
      <i class="bi bi-printer"></i> Print Report
    </button>
  </div>
</div>

<div class="card">
  <!-- Filter: dates + voucher type + search, with Search and Reset buttons separate -->
  <div class="card-body border-bottom no-print">
    <form class="filter-form" method="get" action="<?= site_url('reports/ledger_reports/day_book'); ?>">
      <div class="ff">
        <label class="form-label" for="fFromDate">From Date</label>
        <input type="text"
               class="form-control datepicker"
               id="fFromDate"
               name="from_date"
               value="<?= html_escape($fromVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fToDate">To Date</label>
        <input type="text"
               class="form-control datepicker"
               id="fToDate"
               name="to_date"
               value="<?= html_escape($toVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fVoucherType">Voucher Type</label>
        <select class="form-select" id="fVoucherType" name="voucher_type" data-placeholder="All voucher types" data-clear="1">
          <option value="">All Voucher Types</option>
          <?php foreach (['Journal', 'Contra', 'Receipt', 'Payment', 'Broker_Payment', 'Sales', 'Purchase'] as $vt): ?>
            <option value="<?= html_escape($vt); ?>" <?= (($voucher_type ?? '') === $vt) ? 'selected' : ''; ?>>
              <?= html_escape($vt); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="ff ff-search">
        <label class="form-label" for="fDayBookSearch">Quick Filter</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search"
                 class="form-control"
                 id="fDayBookSearch"
                 placeholder="Voucher no, account or narration"
                 autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?= site_url('ledger_reports/day_book'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <!-- Toolbar -->
  <div class="card-body pb-3 d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
 

    <div class="small text-muted">
      <strong><?= html_escape($setting->company_name ?? $setting->title ?? 'Day Book Statement'); ?></strong>
      &nbsp;|&nbsp;
      Period: <strong><?= html_escape($repFromDisp); ?></strong> to <strong><?= html_escape($repToDisp); ?></strong>
      <?php if (!empty($report['voucher_type'])): ?>
        &nbsp;|&nbsp; Type: <span class="badge-soft info"><?= html_escape($report['voucher_type']); ?></span>
      <?php endif; ?>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table mb-0 table-stack" id="dayBookTable">
      <thead>
        <tr>
          <th style="width:44px"><input type="checkbox" class="form-check-input" id="dbCheckAll" aria-label="Select all"></th>
          <th>#</th>
          <th>Date</th>
          <th>Voucher No</th>
          <th>Type</th>
          <th>Account Head</th>
          <th>Narration / Particulars</th>
          <th class="text-end">Debit (&#2547;)</th>
          <th class="text-end">Credit (&#2547;)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($entries)): ?>
          <?php foreach ($entries as $idx => $row): ?>
            <?php
            $vType = (string) ($row->voucher_type ?? '');
            $badgeClass = 'gray';
            if (in_array($vType, ['Receipt', 'Sales'], true)) {
                $badgeClass = 'success';
            } elseif (in_array($vType, ['Payment', 'Broker_Payment', 'Purchase'], true)) {
                $badgeClass = 'warning';
            } elseif ($vType === 'Contra') {
                $badgeClass = 'info';
            }
            $dispDate = !empty($row->txn_date) ? date('d-m-Y', strtotime((string) $row->txn_date)) : '—';
            $debitVal = (float) ($row->debit ?? 0);
            $creditVal = (float) ($row->credit ?? 0);
            ?>
            <tr class="db-row">
              <td class="cell-check" data-label=""><input type="checkbox" class="form-check-input db-row-check"></td>
              <td data-label="#"><div class="cv"><?= (int) ($idx + 1); ?></div></td>
              <td data-label="Date"><div class="cv"><?= html_escape($dispDate); ?></div></td>
              <td class="cell-title" data-label="Voucher No">
                <div class="cv">
                  <strong><?= html_escape($row->voucher_no ?? ''); ?></strong>
                  <?php if (!empty($row->reference_no)): ?>
                    <div class="small text-muted">Ref: <?= html_escape($row->reference_no); ?></div>
                  <?php endif; ?>
                </div>
              </td>
              <td data-label="Type">
                <div class="cv"><span class="badge-soft <?= html_escape($badgeClass); ?>"><?= html_escape($vType); ?></span></div>
              </td>
              <td data-label="Account Head">
                <div class="cv">
                  <?php if (!empty($row->account_code)): ?>
                    <span class="text-muted">[<?= html_escape($row->account_code); ?>]</span>
                  <?php endif; ?>
                  <?= html_escape($row->account_name ?? ''); ?>
                </div>
              </td>
              <td data-label="Narration"><div class="cv"><?= html_escape($row->narration ?? '—'); ?></div></td>
              <td data-label="Debit" class="text-end"><div class="cv fw-semibold"><?= $debitVal > 0 ? number_format($debitVal, 2) : '-'; ?></div></td>
              <td data-label="Credit" class="text-end"><div class="cv fw-semibold"><?= $creditVal > 0 ? number_format($creditVal, 2) : '-'; ?></div></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">No day book entries found for this period.</td>
          </tr>
        <?php endif; ?>
      </tbody>
      <?php if (!empty($entries)): ?>
        <tfoot>
          <tr class="db-total-row">
            <td colspan="7" class="text-end">Total</td>
            <td class="text-end"><?= number_format($totalDebit, 2); ?></td>
            <td class="text-end"><?= number_format($totalCredit, 2); ?></td>
          </tr>
        </tfoot>
      <?php endif; ?>
    </table>
  </div>

  <!-- Footer -->
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="text-muted" id="dbEntrySummary">
      <?= $totalEntries > 0 ? "Show 1 to {$totalEntries} of {$totalEntries} entries" : "Show 0 to 0 of 0 entries"; ?>
    </span>
    <ul class="pagination mb-0">
      <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
      <li class="page-item active"><a class="page-link" href="#">1</a></li>
      <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
    </ul>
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

  var checkAll = document.getElementById('dbCheckAll');
  if (checkAll) {
    checkAll.addEventListener('change', function () {
      document.querySelectorAll('.db-row-check').forEach(function (cb) {
        cb.checked = checkAll.checked;
      });
    });
  }

  var searchInput = document.getElementById('fDayBookSearch');
  var perPageSel  = document.getElementById('dbRowsPerPage');
  var summaryEl   = document.getElementById('dbEntrySummary');
  var rows        = Array.from(document.querySelectorAll('#dayBookTable tbody tr.db-row'));

  function applyClientView() {
    if (!rows.length) return;
    var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    var limit = perPageSel ? parseInt(perPageSel.value, 10) : 25;
    var matched = rows.filter(function (tr) {
      return q === '' || tr.textContent.toLowerCase().indexOf(q) !== -1;
    });
    var visibleCount = 0;
    rows.forEach(function (tr) {
      var isMatch = matched.indexOf(tr) !== -1;
      var show = isMatch && visibleCount < limit;
      tr.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });
    if (summaryEl) {
      summaryEl.textContent = matched.length > 0
        ? 'Show 1 to ' + visibleCount + ' of ' + matched.length + ' entries'
        : 'Show 0 to 0 of 0 entries';
    }
  }

  if (searchInput) searchInput.addEventListener('input', applyClientView);
  if (perPageSel) perPageSel.addEventListener('change', applyClientView);
  applyClientView();
});

function exportDayBookCsv() {
  var table = document.getElementById('dayBookTable');
  if (!table) return;
  var csv = [];
  table.querySelectorAll('tr').forEach(function (tr) {
    if (tr.style.display === 'none') return;
    var cols = Array.from(tr.querySelectorAll('th, td')).slice(1);
    var line = cols.map(function (td) {
      var txt = td.textContent.replace(/\s+/g, ' ').trim();
      return '"' + txt.replace(/"/g, '""') + '"';
    });
    if (line.length) csv.push(line.join(','));
  });
  var blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
  var a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'day_book_<?= html_escape($fromVal); ?>_to_<?= html_escape($toVal); ?>.csv';
  a.click();
}
</script>
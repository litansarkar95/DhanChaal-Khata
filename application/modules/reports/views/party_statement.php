<?php
$todayFormatted = date('d-m-Y');
$monthFirst     = date('01-m-Y');
$fromVal        = !empty($from_date) ? date('d-m-Y', strtotime((string) $from_date)) : $monthFirst;
$toVal          = !empty($to_date) ? date('d-m-Y', strtotime((string) $to_date)) : $todayFormatted;

$repFromDisp    = !empty($ledger['from_date']) ? date('d-m-Y', strtotime((string) $ledger['from_date'])) : $fromVal;
$repToDisp      = !empty($ledger['to_date']) ? date('d-m-Y', strtotime((string) $to_date)) : $toVal;
$activeRole     = $ledger['party_role'] ?? ($party_role ?? 'Customer');
$selectedParty  = $ledger['selected_party'] ?? null;
$entries        = $ledger['entries'] ?? [];
$totalEntries   = count($entries);
$openingBal     = (float) ($ledger['opening_balance'] ?? 0);
$totalDebit     = (float) ($ledger['total_debit'] ?? 0);
$totalCredit    = (float) ($ledger['total_credit'] ?? 0);
$closingBal     = (float) ($ledger['closing_balance'] ?? 0);

$shopName    = $setting->company_name ?? $setting->shop_name ?? $setting->site_name ?? $setting->title ?? 'Business Statement';
$shopAddress = $setting->address ?? $setting->company_address ?? '';
$shopPhone   = $setting->phone ?? $setting->mobile ?? $setting->company_phone ?? '';
?>

<style>
.pld-opening-row td { background: #f8fafc !important; font-weight: 700; }
.pld-total-row td { background: #f1f5f9 !important; font-weight: 700; }
.stmt-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 14px 16px;
}
.stmt-shop-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 2px 0;
}
@media print {
  .no-print { display: none !important; }
  .card { border: none !important; box-shadow: none !important; }
  .stmt-box { background: #fff !important; border: 1px solid #cbd5e1 !important; }
  .table-responsive { overflow: visible !important; }
  body { background: #fff !important; }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <h1 class="page-title mb-0 mt-1">Party Statement / Ledger</h1>
  <div class="d-flex flex-wrap gap-2 align-items-center">
    <a href="<?= site_url('reports/ledger_reports/due_summary'); ?>" class="btn btn-light border">
      <i class="bi bi-card-list"></i> Due Summary
    </a>
    <button type="button" onclick="window.print();" class="btn btn-primary">
      <i class="bi bi-printer"></i> Print / Save PDF
    </button>
  </div>
</div>

<div class="card">
  <!-- ফিল্টার ফর্ম -->
  <div class="card-body border-bottom no-print">
    <form class="filter-form" id="partyLedgerFilterForm" method="get" action="<?= site_url('reports/ledger_reports/party_ledger'); ?>">
      <div class="ff">
        <label class="form-label" for="party_role">Party Type</label>
        <select class="form-select" id="party_role" name="party_role">
          <?php foreach (['Customer', 'Supplier', 'Broker', 'Both'] as $role): ?>
            <option value="<?= html_escape($role); ?>" <?= ($activeRole === $role) ? 'selected' : ''; ?>>
              <?= html_escape($role); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="ff">
        <label class="form-label" for="party_id">Select <?= html_escape($activeRole); ?></label>
        <select class="form-select" id="party_id" name="party_id" data-placeholder="All <?= html_escape($activeRole); ?>" data-clear="1" data-search="1">
          <option value="" <?= ((int) ($party_id ?? 0) === 0) ? 'selected' : ''; ?>>All <?= html_escape($activeRole); ?></option>
          <?php if (!empty($parties)): ?>
            <?php foreach ($parties as $p): ?>
              <?php $pid = (int) $p->id; ?>
              <option value="<?= $pid; ?>" <?= ((int) ($party_id ?? 0) === $pid) ? 'selected' : ''; ?>>
                <?= html_escape($p->name . (!empty($p->meta) ? ' (' . $p->meta . ')' : '')); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="ff">
        <label class="form-label" for="fPlFromDate">From Date</label>
        <input type="text"
               class="form-control datepicker"
               id="fPlFromDate"
               name="from_date"
               value="<?= html_escape($fromVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fPlToDate">To Date</label>
        <input type="text"
               class="form-control datepicker"
               id="fPlToDate"
               name="to_date"
               value="<?= html_escape($toVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?= site_url('reports/ledger_reports/party_ledger'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <!-- স্টেটমেন্ট হেডার: দোকানের তথ্য, পার্টির তথ্য ও তারিখ সীমা -->
  <div class="card-body border-bottom">
    <div class="stmt-box">
      <div class="text-center pb-2 mb-3 border-bottom">
        <h2 class="stmt-shop-title"><?= html_escape($shopName); ?></h2>
        <?php if (!empty($shopAddress)): ?>
          <div class="small text-muted"><?= html_escape($shopAddress); ?></div>
        <?php endif; ?>
        <?php if (!empty($shopPhone)): ?>
          <div class="small text-muted">Phone: <?= html_escape($shopPhone); ?></div>
        <?php endif; ?>
        <div class="fw-semibold mt-1">ACCOUNT STATEMENT — <?= html_escape(strtoupper($activeRole)); ?> LEDGER</div>
      </div>

      <div class="row g-2 small">
        <div class="col-md-7">
          <div><strong>Party Name:</strong>
            <?php if (!empty($selectedParty)): ?>
              <?= html_escape($selectedParty->name); ?>
              <?php if (!empty($selectedParty->party_code)): ?>
                <span class="text-muted">(Code: <?= html_escape($selectedParty->party_code); ?>)</span>
              <?php endif; ?>
            <?php else: ?>
              All <?= html_escape($activeRole); ?> Parties
            <?php endif; ?>
          </div>
          <div><strong>Mobile No:</strong>
            <?= !empty($selectedParty->meta) ? html_escape($selectedParty->meta) : '—'; ?>
          </div>
          <?php if (!empty($selectedParty->address)): ?>
            <div><strong>Address:</strong> <?= html_escape($selectedParty->address); ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-5 text-md-end">
          <div><strong>Party Type:</strong> <?= html_escape($selectedParty->party_type ?? $activeRole); ?></div>
          <div><strong>Statement Period:</strong>
            <strong><?= html_escape($repFromDisp); ?></strong> to <strong><?= html_escape($repToDisp); ?></strong>
          </div>
          <div><strong>Print / Statement Date:</strong> <?= html_escape($todayFormatted); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- লেজার টেবিল -->
  <div class="table-responsive">
    <table class="table mb-0 table-stack" id="partyLedgerTable">
      <thead>
        <tr>
          <th>Date</th>
          <th>Voucher No</th>
          <th>Type</th>
          <th>Account</th>
          <th>Narration</th>
          <th class="text-end">Debit (&#2547;)</th>
          <th class="text-end">Credit (&#2547;)</th>
          <th class="text-end">Balance (&#2547;)</th>
        </tr>
      </thead>
      <tbody>
        <tr class="pld-opening-row">
          <td data-label="Date"><div class="cv"><?= html_escape($repFromDisp); ?></div></td>
          <td class="cell-title" data-label="Voucher No"><div class="cv">Opening</div></td>
          <td data-label="Type"><div class="cv"><span class="badge-soft gray">Opening</span></div></td>
          <td data-label="Account"><div class="cv"><?= html_escape($activeRole); ?> Ledger</div></td>
          <td data-label="Narration"><div class="cv">Opening Balance (as on <?= html_escape($repFromDisp); ?>)</div></td>
          <td data-label="Debit" class="text-end"><div class="cv">-</div></td>
          <td data-label="Credit" class="text-end"><div class="cv">-</div></td>
          <td data-label="Balance" class="text-end"><div class="cv fw-bold"><?= number_format($openingBal, 2); ?></div></td>
        </tr>

        <?php if (!empty($entries)): ?>
          <?php foreach ($entries as $row): ?>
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
            $dispDate  = !empty($row->txn_date) ? date('d-m-Y', strtotime((string) $row->txn_date)) : '—';
            $debitVal  = (float) ($row->debit ?? 0);
            $creditVal = (float) ($row->credit ?? 0);
            $runBal    = (float) ($row->running_balance ?? 0);
            ?>
            <tr>
              <td data-label="Date"><div class="cv"><?= html_escape($dispDate); ?></div></td>
              <td class="cell-title" data-label="Voucher No">
                <div class="cv">
                  <strong><?= html_escape($row->voucher_no ?? ''); ?></strong>
                  <?php if (!empty($row->reference_no)): ?>
                    <div class="small text-muted">Ref: <?= html_escape($row->reference_no); ?></div>
                  <?php endif; ?>
                </div>
              </td>
              <td data-label="Type"><div class="cv"><span class="badge-soft <?= html_escape($badgeClass); ?>"><?= html_escape($vType); ?></span></div></td>
              <td data-label="Account"><div class="cv"><?= html_escape($row->account_name ?? ''); ?></div></td>
              <td data-label="Narration"><div class="cv"><?= html_escape($row->narration ?? '—'); ?></div></td>
              <td data-label="Debit" class="text-end"><div class="cv fw-semibold"><?= $debitVal > 0 ? number_format($debitVal, 2) : '-'; ?></div></td>
              <td data-label="Credit" class="text-end"><div class="cv fw-semibold"><?= $creditVal > 0 ? number_format($creditVal, 2) : '-'; ?></div></td>
              <td data-label="Balance" class="text-end"><div class="cv fw-bold"><?= number_format($runBal, 2); ?></div></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">No transactions found for this party in this period.</td>
          </tr>
        <?php endif; ?>
      </tbody>
      <tfoot>
        <tr class="pld-total-row">
          <td colspan="5" class="text-end">Total &amp; Closing Balance (as on <?= html_escape($repToDisp); ?>)</td>
          <td class="text-end"><?= number_format($totalDebit, 2); ?></td>
          <td class="text-end"><?= number_format($totalCredit, 2); ?></td>
          <td class="text-end"><?= number_format($closingBal, 2); ?></td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
    <span class="text-muted">Show <?= $totalEntries > 0 ? "1 to {$totalEntries}" : "0 to 0"; ?> of <?= $totalEntries; ?> entries</span>
    <span class="small text-muted">Closing Balance: <strong>&#2547; <?= number_format($closingBal, 2); ?></strong></span>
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

  var roleEl = document.getElementById('party_role');
  var partyEl = document.getElementById('party_id');
  var formEl = document.getElementById('partyLedgerFilterForm');
  if (roleEl && formEl) {
    roleEl.addEventListener('change', function () {
      if (partyEl) {
        partyEl.value = '';
        if (window.jQuery && window.jQuery(partyEl).hasClass('select2-hidden-accessible')) {
          window.jQuery(partyEl).val('').trigger('change.select2');
        }
      }
      formEl.submit();
    });
  }
});
</script>
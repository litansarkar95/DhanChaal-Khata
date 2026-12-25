<?php
$todayFormatted  = date('d-m-Y');
$dateVal         = !empty($as_on_date) ? date('d-m-Y', strtotime((string) $as_on_date)) : $todayFormatted;
$summaryDateDisp = !empty($summary['as_on_date']) ? date('d-m-Y', strtotime((string) $summary['as_on_date'])) : $dateVal;
$asOnSql         = !empty($summary['as_on_date']) ? $summary['as_on_date'] : date('Y-m-d', strtotime($dateVal));
$monthStartSql   = !empty($summary['month_start']) ? $summary['month_start'] : date('Y-m-01', strtotime($asOnSql));

$totalAssets      = (float) ($summary['total_assets'] ?? 0);
$cashBankBal      = (float) ($summary['cash_bank_balance'] ?? 0);
$customerReceiv   = (float) ($summary['customer_receivable'] ?? 0);
$supplierPayable  = (float) ($summary['supplier_payable'] ?? 0);
$totalLiabilities = (float) ($summary['total_liabilities'] ?? 0);
$totalEquity      = (float) ($summary['total_equity'] ?? 0);
$totalLiabEq      = (float) ($summary['total_liab_eq'] ?? 0);
$mtdIncome        = (float) ($summary['mtd_income'] ?? 0);
$mtdExpense       = (float) ($summary['mtd_expense'] ?? 0);
$mtdNetProfit     = (float) ($summary['mtd_net_profit'] ?? 0);
$isMtdProfit      = !empty($summary['is_mtd_profit']);

$denomPosition    = max(abs($totalAssets) + abs($totalLiabilities) + abs($totalEquity), 1);
$assetPct         = min(100, max(0, (int) round((abs($totalAssets) / $denomPosition) * 100)));
$liabPct          = min(100, max(0, (int) round((abs($totalLiabilities) / $denomPosition) * 100)));
$equityPct        = min(100, max(0, (int) round((abs($totalEquity) / $denomPosition) * 100)));
$cashSharePct     = $totalAssets > 0 ? min(100, max(0, (int) round((max(0, $cashBankBal) / $totalAssets) * 100))) : 0;
?>

<style>
.quick-card {
  display: block;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 12px 14px;
  background: #f8fafc;
  color: #0f172a;
  text-decoration: none;
  transition: all 0.15s ease;
  height: 100%;
}
.quick-card:hover {
  background: #eff6ff;
  border-color: #3b82f6;
  color: #0f172a;
}
.quick-title {
  font-weight: 700;
  font-size: 14px;
  margin-bottom: 3px;
}
.quick-desc {
  font-size: 12px;
  color: #475569;
}
</style>

<h1 class="page-title">Accounting Overview</h1>

<div class="card mb-3">
  <div class="card-body py-3">
    <form method="get" action="<?= site_url('accounting'); ?>" class="row g-2 align-items-end">
      <div class="col-sm-6 col-md-4">
        <label class="form-label mb-1" for="fSummaryDate">Summary As On Date</label>
        <input type="text"
               id="fSummaryDate"
               name="as_on_date"
               class="form-control form-control-sm datepicker"
               value="<?= html_escape($dateVal); ?>"
               placeholder="dd-mm-yyyy"
               autocomplete="off">
      </div>
      <div class="col-sm-6 col-md-8 d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-primary btn-sm">
          <i class="bi bi-arrow-repeat"></i> Update Summary
        </button>
        <a href="<?= site_url('accounting'); ?>" class="btn btn-light border btn-sm">
          <i class="bi bi-arrow-counterclockwise"></i> Today (<?= html_escape($todayFormatted); ?>)
        </a>
        <span class="ms-auto small text-muted align-self-center">
          As on: <strong><?= html_escape($summaryDateDisp); ?></strong>
        </span>
      </div>
    </form>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3">
    <div class="card stat-card">
      <div class="stat-icon bg-soft-blue"><i class="bi bi-wallet2"></i></div>
      <div>
        <h3>&#2547; <?= number_format($totalAssets, 2); ?></h3>
        <p>Total Assets (মোট সম্পদ)</p>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card stat-card">
      <div class="stat-icon bg-soft-green"><i class="bi bi-bank"></i></div>
      <div>
        <h3>&#2547; <?= number_format($cashBankBal, 2); ?></h3>
        <p>Cash &amp; Bank (নগদ ও ব্যাংক)</p>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card stat-card">
      <div class="stat-icon bg-soft-orange"><i class="bi bi-person-lines-fill"></i></div>
      <div>
        <h3>&#2547; <?= number_format($customerReceiv, 2); ?></h3>
        <p>Customer Receivable (কাস্টমার বকেয়া)</p>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card stat-card">
      <div class="stat-icon bg-soft-purple"><i class="bi bi-truck"></i></div>
      <div>
        <h3>&#2547; <?= number_format($supplierPayable, 2); ?></h3>
        <p>Supplier Payable (সাপ্লায়ার বকেয়া)</p>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Monthly Income vs Expense (Last 6 Months)</span>
        <span class="badge-soft <?= $isMtdProfit ? 'success' : 'danger'; ?>">
          MTD <?= $isMtdProfit ? 'Profit' : 'Loss'; ?>: &#2547; <?= number_format($mtdNetProfit, 2); ?>
        </span>
      </div>
      <div class="card-body">
        <canvas id="incomeChart" height="110"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Financial Position (As on <?= html_escape($summaryDateDisp); ?>)</div>
      <div class="card-body">
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>Total Assets</span>
            <span>&#2547; <?= number_format($totalAssets, 2); ?></span>
          </div>
          <div class="progress mt-1">
            <div class="progress-bar bg-primary" style="width:<?= $assetPct; ?>%"></div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>Total Liabilities</span>
            <span>&#2547; <?= number_format($totalLiabilities, 2); ?></span>
          </div>
          <div class="progress mt-1">
            <div class="progress-bar bg-warning" style="width:<?= $liabPct; ?>%"></div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>Total Equity</span>
            <span>&#2547; <?= number_format($totalEquity, 2); ?></span>
          </div>
          <div class="progress mt-1">
            <div class="progress-bar bg-success" style="width:<?= $equityPct; ?>%"></div>
          </div>
        </div>

        <div>
          <div class="d-flex justify-content-between">
            <span>Cash Share in Assets</span>
            <span><?= $cashSharePct; ?>%</span>
          </div>
          <div class="progress mt-1">
            <div class="progress-bar bg-info" style="width:<?= $cashSharePct; ?>%"></div>
          </div>
        </div>

        <hr class="my-3">
        <div class="d-flex justify-content-between small text-muted">
          <span>Liabilities + Equity</span>
          <strong>&#2547; <?= number_format($totalLiabEq, 2); ?></strong>
        </div>
        <div class="d-flex justify-content-between small text-muted mt-1">
          <span>MTD Inc / Exp</span>
          <span>&#2547; <?= number_format($mtdIncome, 2); ?> / &#2547; <?= number_format($mtdExpense, 2); ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header">Quick Accounting Reports</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('balance_sheet?as_on_date=' . urlencode($asOnSql)); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-file-earmark-spreadsheet"></i> Balance Sheet</div>
          <div class="quick-desc">Assets, Liabilities ও Equity-এর পূর্ণাঙ্গ বিবরণ</div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('accounting_reports/profit_loss?from_date=' . urlencode($monthStartSql) . '&to_date=' . urlencode($asOnSql)); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-graph-up-arrow"></i> Profit &amp; Loss Statement</div>
          <div class="quick-desc">নির্দিষ্ট সময়ের আয়, ব্যয় ও নিট লাভ/ক্ষতি</div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('trial_cashbook_reports/trial_balance?from_date=' . urlencode($monthStartSql) . '&to_date=' . urlencode($asOnSql)); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-list-check"></i> Trial Balance</div>
          <div class="quick-desc">Opening, Period Movement ও Closing জের</div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('trial_cashbook_reports/cash_bank_book?from_date=' . urlencode($monthStartSql) . '&to_date=' . urlencode($asOnSql)); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-bank2"></i> Cash / Bank Book</div>
          <div class="quick-desc">ক্যাশ ও ব্যাংকের Receipt, Payment ও ব্যালেন্স</div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('daybook_partyledger_reports/day_book?from_date=' . urlencode($asOnSql) . '&to_date=' . urlencode($asOnSql)); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-calendar-check"></i> Day Book</div>
          <div class="quick-desc">দৈনিক সব ভাউচার ও লেজার এন্ট্রির তালিকা</div>
        </a>
      </div>
      <div class="col-sm-6 col-md-4">
        <a href="<?= site_url('daybook_partyledger_reports/party_ledger'); ?>" class="quick-card">
          <div class="quick-title"><i class="bi bi-people"></i> Party Ledger</div>
          <div class="quick-desc">Customer, Supplier ও Staff লেজার বিবরণী</div>
        </a>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Recent Approved Ledger Entries</span>
    <a href="<?= site_url('supplier_payments/create'); ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg"></i> New Payment
    </a>
  </div>
  <div class="table-responsive">
    <table class="table plain mb-0 table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th>Voucher No</th>
          <th>Date</th>
          <th>Account Head</th>
          <th>Narration</th>
          <th class="text-end">Debit</th>
          <th class="text-end">Credit</th>
          <th>Type</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($summary['recent_entries'])): ?>
          <?php foreach ($summary['recent_entries'] as $idx => $e): ?>
            <?php
            $rawTxn = trim((string) ($e->txn_date ?? ''));
            $dispTxn = ($rawTxn !== '' && $rawTxn !== '0000-00-00') ? date('d-m-Y', strtotime($rawTxn)) : '—';
            $isDr = ((float) ($e->debit ?? 0)) > 0;
            ?>
            <tr>
              <td class="cell-title" data-label="#"><a href="#"><?= (int) ($idx + 1); ?></a></td>
              <td data-label="Voucher No"><div class="cv fw-semibold"><?= html_escape($e->voucher_no ?? ''); ?></div></td>
              <td data-label="Date"><div class="cv"><?= html_escape($dispTxn); ?></div></td>
              <td data-label="Account Head"><div class="cv"><?= html_escape($e->account_name ?? ''); ?></div></td>
              <td data-label="Narration"><div class="cv"><?= html_escape($e->narration ?? '—'); ?></div></td>
              <td data-label="Debit" class="text-end"><div class="cv"><?= ((float) ($e->debit ?? 0) > 0) ? '&#2547; ' . number_format((float) $e->debit, 2) : '-'; ?></div></td>
              <td data-label="Credit" class="text-end"><div class="cv"><?= ((float) ($e->credit ?? 0) > 0) ? '&#2547; ' . number_format((float) $e->credit, 2) : '-'; ?></div></td>
              <td data-label="Type">
                <div class="cv">
                  <span class="badge-soft <?= $isDr ? 'success' : 'warning'; ?>"><?= html_escape($e->voucher_type ?? 'Ledger'); ?></span>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">No recent ledger entries found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && window.jQuery.fn.datepicker) {
    window.jQuery('.datepicker').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true
    });
  }

  var canvas = document.getElementById('incomeChart');
  if (!canvas || typeof Chart === 'undefined') return;

  var labels  = <?= json_encode($summary['monthly_chart']['labels'] ?? []); ?>;
  var income  = <?= json_encode($summary['monthly_chart']['income'] ?? []); ?>;
  var expense = <?= json_encode($summary['monthly_chart']['expense'] ?? []); ?>;

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Income',
          data: income,
          backgroundColor: 'rgba(13, 148, 136, 0.78)',
          borderColor: 'rgb(13, 148, 136)',
          borderWidth: 1,
          borderRadius: 4
        },
        {
          label: 'Expense',
          data: expense,
          backgroundColor: 'rgba(220, 38, 38, 0.75)',
          borderColor: 'rgb(220, 38, 38)',
          borderWidth: 1,
          borderRadius: 4
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: { legend: { position: 'top' } },
      scales: { y: { beginAtZero: true } }
    }
  });
});
</script>
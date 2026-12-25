<?php
$todayFormatted = date('d-m-Y');
$dateVal        = !empty($as_on_date) ? date('d-m-Y', strtotime((string) $as_on_date)) : $todayFormatted;
$reportDateDisp = !empty($report['as_on_date']) ? date('d-m-Y', strtotime((string) $report['as_on_date'])) : $dateVal;
$netProfitLoss  = (float) ($report['equity']['net_profit_loss'] ?? 0);
?>

<style>
.filter-form {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 12px;
}
.filter-form .ff {
  min-width: 180px;
  flex: 1 1 180px;
}
.filter-form .ff-check {
  padding-bottom: 6px;
}
.filter-form .ff-btns {
  display: flex;
  gap: 8px;
}
.bs-header-box {
  text-align: center;
  padding: 16px 18px;
  border-bottom: 1px solid #e5e7eb;
  background: #f8fafc;
}
.bs-title {
  margin: 0;
  font-size: 19px;
  font-weight: 700;
  color: #0f172a;
}
.bs-sub {
  font-size: 13px;
  color: #475569;
  margin-top: 5px;
}
.bs-sec-head {
  background: #1e293b;
  color: #ffffff;
  padding: 10px 14px;
  font-weight: 700;
  font-size: 14px;
  letter-spacing: 0.3px;
}
.bs-sub-head td {
  background: #f1f5f9 !important;
  font-weight: 700;
  color: #1e293b;
}
.bs-total-row td {
  background: #e2e8f0 !important;
  font-weight: 700;
  font-size: 14px;
  color: #0f172a;
}
.bs-grand-row td {
  background: #dbeafe !important;
  font-weight: 700;
  font-size: 14.5px;
  color: #0f172a;
}
.status-ok {
  color: #15803d;
  font-weight: 700;
}
.status-warn {
  color: #b91c1c;
  font-weight: 700;
}
@media print {
  .no-print {
    display: none !important;
  }
  .card {
    border: none !important;
    box-shadow: none !important;
  }
  .bs-sec-head,
  .bs-sub-head td,
  .bs-total-row td,
  .bs-grand-row td {
    print-color-adjust: exact;
    -webkit-print-color-adjust: exact;
  }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <h1 class="page-title mb-0 mt-1">Financial Balance Sheet</h1>
  <button type="button" onclick="window.print();" class="btn btn-light border btn-sm">
    <i class="bi bi-printer"></i> Print Report
  </button>
</div>

<div class="card mb-3">
  <div class="card-body border-bottom no-print">
    <form class="filter-form" method="get" action="<?= site_url('reports/balance_sheet'); ?>">
      <div class="ff">
        <label class="form-label" for="fAsOnDate">As On Date</label>
        <input
          type="text"
          class="form-control datepicker"
          id="fAsOnDate"
          name="as_on_date"
          value="<?= html_escape($dateVal); ?>"
          placeholder="dd-mm-yyyy"
          autocomplete="off"
        >
      </div>

      <div class="ff ff-check">
        <div class="form-check">
          <input
            class="form-check-input"
            type="checkbox"
            id="fShowZero"
            name="show_zero"
            value="1"
            <?= !empty($show_zero) ? 'checked' : ''; ?>
          >
          <label class="form-check-label" for="fShowZero">Show Zero Balance Accounts</label>
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Generate
        </button>
        <a href="<?= site_url('balance_sheet'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Today
        </a>
      </div>
    </form>
  </div>

  <div class="bs-header-box">
    <h2 class="bs-title">
      <?= html_escape($setting->company_name ?? $setting->title ?? 'Statement of Financial Position (Balance Sheet)'); ?>
    </h2>
    <div class="bs-sub">
      As on <strong><?= html_escape($reportDateDisp); ?></strong>
      &nbsp;|&nbsp;
      <?php if (!empty($report['is_balanced'])): ?>
        <span class="status-ok"><i class="bi bi-check-circle"></i> Balanced (Assets = Liabilities + Equity)</span>
      <?php else: ?>
        <span class="status-warn">
          <i class="bi bi-exclamation-triangle"></i> Difference: <?= number_format((float) ($report['difference'] ?? 0), 2); ?> &#2547;
        </span>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- বাম কলাম: ASSETS -->
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="bs-sec-head">ASSETS</div>
      <div class="table-responsive">
        <table class="table mb-0 table-bordered table-hover table-stack">
          <thead>
            <tr>
              <th style="width:18%">Code</th>
              <th>Account Head</th>
              <th style="width:26%" class="text-end">Amount (&#2547;)</th>
            </tr>
          </thead>
          <tbody>
            <tr class="bs-sub-head">
              <td colspan="3">Cash &amp; Bank Accounts</td>
            </tr>
            <?php if (!empty($report['assets']['cash_bank'])): ?>
              <?php foreach ($report['assets']['cash_bank'] as $row): ?>
                <tr>
                  <td data-label="Code"><div class="cv"><?= html_escape($row->account_code ?? ''); ?></div></td>
                  <td data-label="Account Head"><div class="cv"><?= html_escape($row->account_name ?? ''); ?></div></td>
                  <td data-label="Amount" class="text-end"><div class="cv"><?= number_format((float) ($row->balance ?? 0), 2); ?></div></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-3">No Cash/Bank balance</td>
              </tr>
            <?php endif; ?>

            <tr class="bs-sub-head">
              <td colspan="3">Other Assets (Receivables, Stock, etc.)</td>
            </tr>
            <?php if (!empty($report['assets']['other_assets'])): ?>
              <?php foreach ($report['assets']['other_assets'] as $row): ?>
                <tr>
                  <td data-label="Code"><div class="cv"><?= html_escape($row->account_code ?? ''); ?></div></td>
                  <td data-label="Account Head"><div class="cv"><?= html_escape($row->account_name ?? ''); ?></div></td>
                  <td data-label="Amount" class="text-end"><div class="cv"><?= number_format((float) ($row->balance ?? 0), 2); ?></div></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-3">No other asset balance</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr class="bs-grand-row">
              <td colspan="2">Total Assets</td>
              <td class="text-end"><?= number_format((float) ($report['assets']['total'] ?? 0), 2); ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <!-- ডান কলাম: LIABILITIES & EQUITY -->
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="bs-sec-head">LIABILITIES</div>
      <div class="table-responsive">
        <table class="table mb-0 table-bordered table-hover table-stack">
          <thead>
            <tr>
              <th style="width:18%">Code</th>
              <th>Account Head</th>
              <th style="width:26%" class="text-end">Amount (&#2547;)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($report['liabilities']['items'])): ?>
              <?php foreach ($report['liabilities']['items'] as $row): ?>
                <tr>
                  <td data-label="Code"><div class="cv"><?= html_escape($row->account_code ?? ''); ?></div></td>
                  <td data-label="Account Head"><div class="cv"><?= html_escape($row->account_name ?? ''); ?></div></td>
                  <td data-label="Amount" class="text-end"><div class="cv"><?= number_format((float) ($row->balance ?? 0), 2); ?></div></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-3">No liability balance</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr class="bs-total-row">
              <td colspan="2">Total Liabilities</td>
              <td class="text-end"><?= number_format((float) ($report['liabilities']['total'] ?? 0), 2); ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="bs-sec-head">EQUITY &amp; CAPITAL</div>
      <div class="table-responsive">
        <table class="table mb-0 table-bordered table-hover table-stack">
          <thead>
            <tr>
              <th style="width:18%">Code</th>
              <th>Account Head</th>
              <th style="width:26%" class="text-end">Amount (&#2547;)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($report['equity']['items'])): ?>
              <?php foreach ($report['equity']['items'] as $row): ?>
                <tr>
                  <td data-label="Code"><div class="cv"><?= html_escape($row->account_code ?? ''); ?></div></td>
                  <td data-label="Account Head"><div class="cv"><?= html_escape($row->account_name ?? ''); ?></div></td>
                  <td data-label="Amount" class="text-end"><div class="cv"><?= number_format((float) ($row->balance ?? 0), 2); ?></div></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
            <tr>
              <td data-label="Code"><div class="cv">-</div></td>
              <td data-label="Account Head">
                <div class="cv">
                  <?= ($netProfitLoss >= 0) ? 'Net Profit (Income - Expense)' : 'Net Loss (Income - Expense)'; ?>
                </div>
              </td>
              <td data-label="Amount" class="text-end">
                <div class="cv"><?= number_format($netProfitLoss, 2); ?></div>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr class="bs-total-row">
              <td colspan="2">Total Equity</td>
              <td class="text-end"><?= number_format((float) ($report['equity']['total'] ?? 0), 2); ?></td>
            </tr>
            <tr class="bs-grand-row">
              <td colspan="2">Total Liabilities &amp; Equity</td>
              <td class="text-end"><?= number_format((float) ($report['total_liabilities_and_equity'] ?? 0), 2); ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && $.fn.datepicker) {
    $('.datepicker').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true
    });
  }
});
</script>
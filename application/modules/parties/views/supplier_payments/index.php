<?php
$todayFormatted = date('d-m-Y');
$fromVal = !empty($from_date) ? date('d-m-Y', strtotime((string) $from_date)) : $todayFormatted;
$toVal   = !empty($to_date) ? date('d-m-Y', strtotime((string) $to_date)) : $todayFormatted;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1">Supplier Payments</h1>
  <a href="<?= site_url('parties/supplier_payments/create'); ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Payment
  </a>
</div>

<div class="card">
  <div class="card-body border-bottom">
    <form class="filter-form d-flex flex-wrap align-items-end gap-2" method="get" action="<?= site_url('parties/supplier_payments'); ?>">
      <div class="ff">
        <label class="form-label" for="fFromDate">From Date</label>
        <input type="text" class="form-control datepicker" id="fFromDate" name="from_date" value="<?= html_escape($fromVal); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fToDate">To Date</label>
        <input type="text" class="form-control datepicker" id="fToDate" name="to_date" value="<?= html_escape($toVal); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fPaymentType">Payment Type</label>
        <select class="form-select" id="fPaymentType" name="payment_type">
          <option value="">All types</option>
          <option value="Due_Payment" <?= (($filters['payment_type'] ?? '') === 'Due_Payment') ? 'selected' : ''; ?>>Due Payment</option>
          <option value="Advance" <?= (($filters['payment_type'] ?? '') === 'Advance') ? 'selected' : ''; ?>>Advance</option>
        </select>
      </div>

      <div class="ff">
        <label class="form-label" for="fAccount">Payment Account</label>
        <select class="form-select" id="fAccount" name="pay_account_id">
          <option value="">All accounts</option>
          <?php if (!empty($accounts)): ?>
            <?php foreach ($accounts as $acc): ?>
              <?php $accId = (string) $acc->id; ?>
              <option value="<?= html_escape($accId); ?>" <?= (($filters['pay_account_id'] ?? '') === $accId) ? 'selected' : ''; ?>>
                <?= html_escape($acc->account_name); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="ff ff-search">
        <label class="form-label" for="fQuery">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search" class="form-control" id="fQuery" name="q" value="<?= html_escape($filters['q'] ?? ''); ?>" placeholder="Payment no, supplier or phone" autocomplete="off">
        </div>
      </div>

      <div class="ff-btns d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?= site_url('parties/supplier_payments'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th>Payment No</th>
          <th>Date</th>
          <th>Supplier</th>
          <th>Payment Account</th>
          <th>Type</th>
          <th class="text-end">Opening Bal.</th>
          <th class="text-end">Current Bal.</th>
          <th class="text-end">Amount</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($payments)): ?>
          <?php $sl = isset($offset) ? (int) $offset + 1 : 1; ?>
          <?php foreach ($payments as $row): ?>
            <?php
            $id = (int) $row->id;
            $pType = $row->payment_type ?? 'Due_Payment';
            $typeLabel = ($pType === 'Advance') ? 'Advance' : 'Due Payment';
            $typeBadge = ($pType === 'Advance') ? 'info' : 'warning';
            $editUrl = site_url('parties/supplier_payments/edit/' . $id);
            $deleteUrl = site_url('parties/supplier_payments/delete/' . $id);

            $rawDate = trim((string) ($row->payment_date ?? ''));
            $isValidSqlDate = ($rawDate !== '' && $rawDate !== '0000-00-00' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate));
            $displayDate = $isValidSqlDate ? date('d-m-Y', strtotime($rawDate)) : '—';
            ?>
            <tr>
              <td data-label="#"><div class="cv"><?= $sl++; ?></div></td>
              <td class="cell-title" data-label="Payment No">
                <div class="cv">
                  <div><a href="<?= html_escape($editUrl); ?>" class="fw-semibold"><?= html_escape($row->payment_no); ?></a></div>
                  <?php if (!empty($row->narration)): ?>
                    <div class="small text-muted"><?= html_escape($row->narration); ?></div>
                  <?php endif; ?>
                </div>
              </td>
              <td data-label="Date"><div class="cv"><?= html_escape($displayDate); ?></div></td>
              <td data-label="Supplier">
                <div class="cv">
                  <div><?= html_escape($row->supplier_name ?: '—'); ?></div>
                  <?php if (!empty($row->phone)): ?>
                    <small class="text-muted"><?= html_escape($row->phone); ?></small>
                  <?php endif; ?>
                </div>
              </td>
              <td data-label="Payment Account"><div class="cv"><?= html_escape($row->account_name ?: '—'); ?></div></td>
              <td data-label="Type"><div class="cv"><span class="badge bg-<?= html_escape($typeBadge); ?> text-dark"><?= html_escape($typeLabel); ?></span></div></td>
              <td data-label="Opening Bal." class="text-end"><div class="cv"><?= number_format((float) ($row->opening_balance ?? 0), 2); ?></div></td>
              <td data-label="Current Bal." class="text-end"><div class="cv fw-semibold"><?= number_format((float) ($row->current_balance ?? 0), 2); ?></div></td>
              <td data-label="Amount" class="text-end"><div class="cv fw-bold"><?= number_format((float) $row->amount, 2); ?></div></td>
              <td class="cell-action" data-label="Action">
                <div class="cv d-flex gap-1">
                  <a class="btn btn-light border btn-sm" href="<?= html_escape($editUrl); ?>">Edit</a>
                  <button type="button" class="btn btn-outline-danger btn-sm" onclick="deletePayment('<?= html_escape($deleteUrl, true); ?>');">Delete</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="10" class="text-center py-4 text-muted">No supplier payment records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="text-muted">
      <?php
      $total = isset($total_rows) ? (int) $total_rows : count($payments ?? []);
      $start = (!empty($payments)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
      $end   = (!empty($payments)) ? ($start + count($payments) - 1) : 0;
      echo "Show {$start} to {$end} of {$total} entries";
      ?>
    </span>
    <?php if (!empty($pagination_links)): ?>
      <?= $pagination_links; ?>
    <?php endif; ?>
  </div>
</div>

<script>
function deletePayment(url) {
  if (typeof Swal === "undefined") {
    if (confirm("Delete this supplier payment?")) {
      window.location.href = url;
    }
    return;
  }
  Swal.fire({
    title: "Are you sure?",
    text: "This will also remove its ledger entry and recalculate supplier balance.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc3545",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, delete it",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}
</script>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1">Journal Voucher List</h1>
  <a href="<?= base_url('accounts/journal_voucher/create'); ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Voucher
  </a>
</div>



<div class="card">
  <div class="card-body border-bottom">
    <form class="filter-form" method="get" action="<?php echo base_url('accounts/journal_voucher'); ?>">
      <div class="ff">
        <label class="form-label" for="fFromDate">From Date</label>
        <input type="text" class="form-control datepicker" id="fFromDate" name="from_date"
               value="<?php echo html_escape($filters['from_date'] ?? ''); ?>" placeholder="DD-MM-YYYY" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fToDate">To Date</label>
        <input type="text" class="form-control datepicker" id="fToDate" name="to_date"
               value="<?php echo html_escape($filters['to_date'] ?? ''); ?>" placeholder="DD-MM-YYYY" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fVoucherNo">Voucher No.</label>
        <input type="text" class="form-control" id="fVoucherNo" name="voucher_no"
               value="<?php echo html_escape($filters['voucher_no'] ?? ''); ?>" placeholder="e.g. 2612001" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fStatus">Status</label>
        <select class="form-select" id="fStatus" name="is_active" data-placeholder="All status" data-clear="1">
          <option value=""></option>
          <option value="1" <?php echo (($filters['is_active'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
          <option value="0" <?php echo (($filters['is_active'] ?? '') === '0') ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>

      <div class="ff ff-search">
        <label class="form-label" for="fQuery">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search" class="form-control" id="fQuery" name="q"
                 value="<?php echo html_escape($filters['q'] ?? ''); ?>" placeholder="Voucher no or description" autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
        <a href="<?= base_url('accounts/journal_voucher'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack">
      <thead>
        <tr>
          <th style="width:44px"><input type="checkbox" class="form-check-input" id="selectAllVouchers"></th>
          <th>#</th>
          <th>Voucher No.</th>
          <th>Date</th>
          <th>Description</th>
          <th class="text-end">Total Debit</th>
          <th class="text-end">Total Credit</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($allPdt)): ?>
          <?php $sl = isset($offset) ? (int) $offset + 1 : 1; ?>
          <?php foreach ($allPdt as $row): ?>
            <?php
            $id       = (int) $row->id;
            $isActive = (int) ($row->is_active ?? 1) === 1;
            $vDate    = !empty($row->voucher_date)
                ? (is_numeric($row->voucher_date) ? date('d-m-Y', (int) $row->voucher_date) : date('d-m-Y', strtotime($row->voucher_date)))
                : '-';
            ?>
            <tr>
              <td class="cell-check" data-label="">
                <input type="checkbox" class="form-check-input row-check" value="<?php echo $id; ?>">
              </td>
              <td data-label="#">
                <div class="cv"><?php echo $sl++; ?></div>
              </td>
              <td class="cell-title" data-label="Voucher No.">
                <div>
                  <a href="<?php echo base_url('accounts/journal_voucher/view/' . $id); ?>">
                    <?php echo html_escape($row->voucher_no); ?>
                  </a>
                  <div class="small text-muted row-actions">
                    <a href="<?php echo base_url('accounts/journal_voucher/view/' . $id); ?>">View</a>
                    <a href="<?php echo base_url('accounts/journal_voucher/edit/' . $id); ?>" class="ms-1">Edit</a>
                    <button type="button" class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1"
                            onclick="deleteVoucher('<?php echo base_url('accounts/journal_voucher/delete/' . $id); ?>');">
                      Delete
                    </button>
                  </div>
                </div>
              </td>
              <td data-label="Date">
                <div class="cv">
                  <span class="badge-soft info"><?php echo html_escape($vDate); ?></span>
                </div>
              </td>
              <td data-label="Description">
                <div class="cv"><?php echo html_escape($row->description ?? ''); ?></div>
              </td>
              <td data-label="Total Debit" class="text-end">
                <div class="cv"><?php echo number_format((float) ($row->total_debit ?? 0), 2); ?></div>
              </td>
              <td data-label="Total Credit" class="text-end">
                <div class="cv fw-semibold"><?php echo number_format((float) ($row->total_credit ?? 0), 2); ?></div>
              </td>
              <td data-label="Status">
                <div class="cv">
                  <?php if ($isActive): ?>
                    <span class="badge-soft success">Active</span>
                  <?php else: ?>
                    <span class="badge-soft danger">Inactive</span>
                  <?php endif; ?>
                </div>
              </td>
              <td class="cell-action" data-label="Action">
                <div class="cv">
                  <div class="dropdown act-dd">
                    <button type="button" class="btn btn-light border btn-sm dropdown-toggle" data-bs-toggle="dropdown"
                            data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                      <i class="bi bi-three-dots"></i> Action
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li>
                        <a class="dropdown-item" href="<?php echo base_url('accounts/journal_voucher/view/' . $id); ?>">
                          <i class="bi bi-eye"></i> View
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?php echo base_url('accounts/journal_voucher/edit/' . $id); ?>">
                          <i class="bi bi-pencil-square"></i> Edit / Update
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <button type="button" class="dropdown-item danger"
                                onclick="deleteVoucher('<?php echo base_url('accounts/journal_voucher/delete/' . $id); ?>');">
                          <i class="bi bi-trash"></i> Delete
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">No journal voucher records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="text-muted">
      <?php
      $total = isset($total_rows) ? (int) $total_rows : count($allPdt ?? []);
      $start = (!empty($allPdt)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
      $end   = (!empty($allPdt)) ? ($start + count($allPdt) - 1) : 0;
      echo "Show {$start} to {$end} of {$total} entries";
      ?>
    </span>
    <?php if (!empty($pagination_links)): ?>
      <?php echo $pagination_links; ?>
    <?php endif; ?>
  </div>
</div>

<script>
function deleteVoucher(url) {
  if (typeof Swal === "undefined") {
    if (confirm("Delete this journal voucher?")) {
      window.location.href = url;
    }
    return;
  }
  Swal.fire({
    title: "Are you sure?",
    text: "Delete this journal voucher and its ledger entries?",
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

document.addEventListener("DOMContentLoaded", function() {
  const selectAll = document.getElementById("selectAllVouchers");
  if (selectAll) {
    selectAll.addEventListener("change", function() {
      document.querySelectorAll(".row-check").forEach(function(cb) {
        cb.checked = selectAll.checked;
      });
    });
  }

  if (typeof $ !== "undefined" && $.fn && $.fn.datepicker) {
    $("#fFromDate, #fToDate").datepicker({
      dateFormat: 'dd-mm-yy',
      changeYear: true,
      yearRange: "1900:2100"
    });
  }
});
</script>

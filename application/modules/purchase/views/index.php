<?php
$searchVal = $search ?? '';
$totalRows = isset($total_rows) ? (int) $total_rows : count($purchases ?? []);
$startRow  = (!empty($purchases)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
$endRow    = (!empty($purchases)) ? ($startRow + count($purchases) - 1) : 0;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1">Purchase List</h1>
  <a href="<?php echo base_url('purchase/create'); ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Purchase
  </a>
</div>


<div class="card">
  <div class="card-body border-bottom">
    <form class="filter-form" method="get" action="<?php echo base_url('purchase'); ?>">
      <div class="ff ff-search">
        <label class="form-label" for="fPurchaseSearch">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search"
                 class="form-control"
                 id="fPurchaseSearch"
                 name="search"
                 value="<?php echo html_escape($searchVal); ?>"
                 placeholder="Invoice no or supplier name"
                 autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?php echo base_url('purchase'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack" id="purchaseListTable">
      <thead>
        <tr>
          <th style="width:44px"><input type="checkbox" class="form-check-input" id="selectAllPurchases"></th>
          <th>#</th>
          <th>Invoice / Supplier</th>
          <th>Date</th>
          <th>Warehouse</th>
          <th class="text-end">Bags</th>
          <th class="text-end">Net Total (&#2547;)</th>
          <th class="text-end">Due (&#2547;)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($purchases)): ?>
          <?php $sl = isset($offset) ? ((int) $offset + 1) : 1; ?>
          <?php foreach ($purchases as $row): ?>
            <?php
            $id       = (int) ($row->id ?? 0);
            $invDate  = !empty($row->purchase_date) ? date('d-m-Y', strtotime((string) $row->purchase_date)) : '—';
            $netTotal = (float) ($row->net_total ?? ((float) ($row->items_subtotal ?? 0) + (float) ($row->adjustment_amount ?? 0)));
            $paidAmt  = (float) ($row->paid_amount ?? 0);
            $dueAmt   = round($netTotal - $paidAmt, 2);
            $dueBadge = ($dueAmt > 0) ? 'warning' : 'success';
            ?>
            <tr>
              <td class="cell-check" data-label="">
                <input type="checkbox" class="form-check-input row-check" value="<?php echo $id; ?>">
              </td>
              <td data-label="#">
                <div class="cv"><?php echo $sl++; ?></div>
              </td>
              <td class="cell-title" data-label="Invoice / Supplier">
                <div>
                  <a href="<?php echo base_url('purchase/view/' . $id); ?>" class="fw-semibold">
                    <?php echo html_escape($row->invoice_no ?? ''); ?>
                  </a>
                  <div class="small text-muted">
                    <?php echo html_escape($row->supplier_name ?? '—'); ?>
                    <?php if (!empty($row->contact_no)): ?>
                      &bull; <?php echo html_escape($row->contact_no); ?>
                    <?php endif; ?>
                  </div>
                  <div class="small text-muted row-actions">
                    <a href="<?php echo base_url('purchase/view/' . $id); ?>">View</a>
                    <a href="<?php echo base_url('purchase/edit/' . $id); ?>">Edit</a>
                    <button type="button"
                            class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1"
                            onclick="deletePurchase('<?php echo base_url('purchase/delete/' . $id); ?>');">
                      Delete
                    </button>
                  </div>
                </div>
              </td>
              <td data-label="Date">
                <div class="cv"><?php echo html_escape($invDate); ?></div>
              </td>
              <td data-label="Warehouse">
                <div class="cv">
                  <span class="badge-soft info"><?php echo html_escape($row->warehouse_name ?? '—'); ?></span>
                </div>
              </td>
              <td data-label="Bags" class="text-end">
                <div class="cv"><?php echo number_format((float) ($row->total_bags ?? 0), 2); ?></div>
              </td>
              <td data-label="Net Total" class="text-end">
                <div class="cv fw-bold"><?php echo number_format($netTotal, 2); ?></div>
              </td>
              <td data-label="Due" class="text-end">
                <div class="cv">
                  <span class="badge-soft <?php echo $dueBadge; ?>"><?php echo number_format($dueAmt, 2); ?></span>
                </div>
              </td>
              <td class="cell-action" data-label="Action">
                <div class="cv">
                  <div class="dropdown act-dd">
                    <button type="button"
                            class="btn btn-light border btn-sm dropdown-toggle"
                            data-bs-toggle="dropdown"
                            data-bs-popper-config='{"strategy":"fixed"}'
                            aria-expanded="false">
                      <i class="bi bi-three-dots"></i> Action
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li>
                        <a class="dropdown-item" href="<?php echo base_url('purchase/view/' . $id); ?>">
                          <i class="bi bi-eye"></i> View Invoice
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?php echo base_url('purchase/edit/' . $id); ?>">
                          <i class="bi bi-pencil-square"></i> Edit / Update
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <button type="button"
                                class="dropdown-item danger"
                                onclick="deletePurchase('<?php echo base_url('purchase/delete/' . $id); ?>');">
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
            <td colspan="9" class="text-center py-4 text-muted">No purchase records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="text-muted">
      <?php echo "Show {$startRow} to {$endRow} of {$totalRows} entries"; ?>
    </span>
    <?php if (!empty($pagination_links)): ?>
      <?php echo $pagination_links; ?>
    <?php endif; ?>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var selectAll = document.getElementById("selectAllPurchases");
  if (selectAll) {
    selectAll.addEventListener("change", function () {
      document.querySelectorAll("#purchaseListTable .row-check").forEach(function (chk) {
        chk.checked = selectAll.checked;
      });
    });
  }
});

function deletePurchase(url) {
  if (typeof Swal === "undefined") {
    if (confirm("Delete this purchase invoice?")) {
      window.location.href = url;
    }
    return;
  }
  Swal.fire({
    title: "Are you sure?",
    text: "Delete this purchase invoice and reverse stock & ledger entries?",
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
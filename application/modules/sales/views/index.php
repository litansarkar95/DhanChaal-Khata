<?php
$salesList = !empty($allPdt) ? $allPdt : (!empty($sales) ? $sales : []);
$searchVal = $search ?? '';
$totalRows = isset($total_rows) ? (int) $total_rows : count($salesList);
$startRow  = (!empty($salesList)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
$endRow    = (!empty($salesList)) ? ($startRow + count($salesList) - 1) : 0;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1">Sales List</h1>
  <a href="<?php echo base_url('sales/create'); ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Sale
  </a>
</div>



<div class="card">
  <div class="card-body border-bottom">
    <form class="filter-form" method="get" action="<?php echo base_url('sales'); ?>">
      <div class="ff ff-search">
        <label class="form-label" for="fSalesSearch">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search"
                 class="form-control"
                 id="fSalesSearch"
                 name="search"
                 value="<?php echo html_escape($searchVal); ?>"
                 placeholder="Invoice no, customer or broker name"
                 autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Search
        </button>
        <a href="<?php echo base_url('sales'); ?>" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack" id="salesListTable">
      <thead>
        <tr>
          <th style="width:44px"><input type="checkbox" class="form-check-input" id="selectAllSales"></th>
          <th>#</th>
          <th>Invoice / Customer</th>
          <th>Date</th>
          <th>Warehouse</th>
          <th class="text-end">Items / Bags</th>
          <th class="text-end">Net Total (&#2547;)</th>
          <th class="text-end">Due (&#2547;)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($salesList)): ?>
          <?php $sl = isset($offset) ? ((int) $offset + 1) : 1; ?>
          <?php foreach ($salesList as $row): ?>
            <?php
            $id        = (int) ($row->id ?? 0);
            $saleDate  = !empty($row->sale_date) ? date('d-m-Y', strtotime((string) $row->sale_date)) : '—';
            $itemCount = (int) ($row->item_count ?? 0);
            $totalBags = (float) ($row->total_bags ?? 0);
            $netTotal  = (float) ($row->net_total ?? ((float) ($row->items_subtotal ?? 0) + (float) ($row->transport_charge ?? 0) + (float) ($row->labor_charge ?? 0) + (float) ($row->adjustment_amount ?? 0)));
            $paidAmt   = (float) ($row->received_amount ?? 0);
            $dueAmt    = round($netTotal - $paidAmt, 2);
            $dueBadge  = ($dueAmt > 0) ? 'warning' : 'success';
            ?>
            <tr>
              <td class="cell-check" data-label="">
                <input type="checkbox" class="form-check-input row-check" value="<?php echo $id; ?>">
              </td>
              <td data-label="#">
                <div class="cv"><?php echo $sl++; ?></div>
              </td>
              <td class="cell-title" data-label="Invoice / Customer">
                <div>
                  <a href="<?php echo base_url('sales/view/' . $id); ?>" class="fw-semibold">
                    <?php echo html_escape($row->invoice_no ?? ''); ?>
                  </a>
                  <div class="small text-muted">
                    <?php echo html_escape($row->customer_name ?? '—'); ?>
                    <?php if (!empty($row->contact_no)): ?>
                      &bull; <?php echo html_escape($row->contact_no); ?>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($row->broker_name)): ?>
                    <div class="small text-muted">Broker: <?php echo html_escape($row->broker_name); ?></div>
                  <?php endif; ?>
                  <div class="small text-muted row-actions">
                    <a href="<?php echo base_url('sales/view/' . $id); ?>">View</a>
                    <a href="<?php echo base_url('sales/edit/' . $id); ?>">Edit</a>
                    <button type="button"
                            class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1"
                            onclick="deleteSale('<?php echo base_url('sales/delete/' . $id); ?>');">
                      Delete
                    </button>
                  </div>
                </div>
              </td>
              <td data-label="Date">
                <div class="cv"><?php echo html_escape($saleDate); ?></div>
              </td>
              <td data-label="Warehouse">
                <div class="cv">
                  <span class="badge-soft info"><?php echo html_escape($row->warehouse_name ?? '—'); ?></span>
                </div>
              </td>
              <td data-label="Items / Bags" class="text-end">
                <div class="cv">
                  <div class="fw-semibold"><?php echo number_format($totalBags, 2); ?> Bags</div>
                  <div class="small text-muted"><?php echo $itemCount; ?> Items</div>
                </div>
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
                        <a class="dropdown-item" href="<?php echo base_url('sales/view/' . $id); ?>">
                          <i class="bi bi-eye"></i> View Invoice
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?php echo base_url('sales/edit/' . $id); ?>">
                          <i class="bi bi-pencil-square"></i> Edit / Update
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <button type="button"
                                class="dropdown-item danger"
                                onclick="deleteSale('<?php echo base_url('sales/delete/' . $id); ?>');">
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
            <td colspan="9" class="text-center py-4 text-muted">No sales records found.</td>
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
  var selectAll = document.getElementById("selectAllSales");
  if (selectAll) {
    selectAll.addEventListener("change", function () {
      document.querySelectorAll("#salesListTable .row-check").forEach(function (chk) {
        chk.checked = selectAll.checked;
      });
    });
  }
});

function deleteSale(url) {
  if (typeof Swal === "undefined") {
    if (confirm("Delete this sales invoice?")) {
      window.location.href = url;
    }
    return;
  }
  Swal.fire({
    title: "Are you sure?",
    text: "Delete this sales invoice and reverse stock & ledger entries?",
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
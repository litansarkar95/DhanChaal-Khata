<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1">Products List</h1>
  <a href="<?= base_url(); ?>products/create" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> New Product
  </a>
</div>


<div class="card">
  <div class="card-body border-bottom">
    <form class="filter-form" method="get" action="<?php echo base_url('products'); ?>">
      <div class="ff">
        <label class="form-label" for="fUnitId">Unit</label>
        <select class="form-select" id="fUnitId" name="unit_id" data-placeholder="All units" data-clear="1">
          <option value=""></option>
          <?php if (!empty($units)): ?>
            <?php foreach ($units as $u): ?>
              <?php $uid = (string) $u->id; ?>
              <option value="<?php echo $uid; ?>" <?php echo (($filters['unit_id'] ?? '') === $uid) ? 'selected' : ''; ?>>
                <?php echo html_escape($u->unit_name . ' (' . $u->short_name . ')'); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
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
          <input type="search" class="form-control" id="fQuery" name="q" value="<?php echo html_escape($filters['q'] ?? ''); ?>" placeholder="Product name, code or unit" autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
        <a href="<?= base_url(); ?>products" class="btn btn-light border">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack">
      <thead>
        <tr>
          <th style="width:44px"><input type="checkbox" class="form-check-input" id="selectAllProducts"></th>
          <th>#</th>
          <th>Product Name</th>
          <th>Unit</th>
          <th class="text-end">Purchase Price</th>
          <th class="text-end">Sale Price</th>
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
            $isActive = (int) ($row->is_active ?? 0) === 1;
            ?>
            <tr>
              <td class="cell-check" data-label="">
                <input type="checkbox" class="form-check-input row-check" value="<?php echo $id; ?>">
              </td>
              <td data-label="#">
                <div class="cv"><?php echo $sl++; ?></div>
              </td>
              <td class="cell-title" data-label="Product Name">
                <div>
                  <a href="<?php echo base_url('products/edit/' . $id); ?>">
                    <?php echo html_escape($row->product_name); ?>
                  </a>
                  <?php if (!empty($row->product_code) || !empty($row->description)): ?>
                    <div class="small text-muted">
                      <?php
                      $sub = [];
                      if (!empty($row->product_code)) {
                          $sub[] = html_escape($row->product_code);
                      }
                      if (!empty($row->description)) {
                          $sub[] = html_escape($row->description);
                      }
                      echo implode(' • ', $sub);
                      ?>
                    </div>
                  <?php endif; ?>
                  <div class="small text-muted row-actions">
                    <a href="<?php echo base_url('products/edit/' . $id); ?>">Edit</a>
                    <button type="button" class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1" onclick="deleteProduct('<?php echo base_url('products/delete/' . $id); ?>');">
                      Delete
                    </button>
                  </div>
                </div>
              </td>
              <td data-label="Unit">
                <div class="cv">
                  <span class="badge-soft info">
                    <?php echo html_escape($row->unit_name ?? ('Unit #' . $row->unit_id)); ?>
                    <?php if (!empty($row->short_name)): ?>
                      (<?php echo html_escape($row->short_name); ?>)
                    <?php endif; ?>
                  </span>
                </div>
              </td>
              <td data-label="Purchase Price" class="text-end">
                <div class="cv"><?php echo number_format((float) $row->default_purchase_price, 2); ?></div>
              </td>
              <td data-label="Sale Price" class="text-end">
                <div class="cv fw-semibold"><?php echo number_format((float) $row->default_sale_price, 2); ?></div>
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
                    <button type="button" class="btn btn-light border btn-sm dropdown-toggle" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                      <i class="bi bi-three-dots"></i> Action
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li><a class="dropdown-item" href="<?php echo base_url('products/edit/' . $id); ?>"><i class="bi bi-pencil-square"></i> Edit / Update</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <button type="button" class="dropdown-item danger" onclick="deleteProduct('<?php echo base_url('products/delete/' . $id); ?>');">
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
            <td colspan="8" class="text-center py-4 text-muted">No product records found.</td>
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
function deleteProduct(url) {
  if (typeof Swal === "undefined") {
    if (confirm("Delete this product?")) {
      window.location.href = url;
    }
    return;
  }
  Swal.fire({
    title: "Are you sure?",
    text: "Delete this product?",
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
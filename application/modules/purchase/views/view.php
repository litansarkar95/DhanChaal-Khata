<?php
$p          = $purchase ?? (object) [];
$id         = (int) ($p->id ?? 0);
$invNoVal   = (string) ($p->invoice_no ?? '');
$dateVal    = !empty($p->purchase_date) ? date('d-m-Y', strtotime((string) $p->purchase_date)) : '—';
$whName     = (string) ($p->warehouse_name ?? '—');
$supName    = (string) ($p->supplier_name ?? '—');
$supPhone   = (string) ($p->supplier_phone ?? '');
$supAddr    = (string) ($p->supplier_address ?? '');
$tMode      = (string) ($p->transport_mode ?? 'By Truck');
$vehNo      = (string) ($p->vehicle_no ?? '—');
$gateNo     = (string) ($p->gate_pass_no ?? '—');
$totalBags  = (float) ($p->total_bags ?? 0);
$subTotal   = (float) ($p->items_subtotal ?? 0);
$tCharge    = (float) ($p->transport_charge ?? 0);
$lCharge    = (float) ($p->labor_charge ?? 0);
$adjAmt     = (float) ($p->adjustment_amount ?? 0);
$netTotal   = (float) ($p->net_total ?? ($subTotal + $adjAmt));
$paidAmt    = (float) ($p->paid_amount ?? 0);
$dueAmt     = round($netTotal - $paidAmt, 2);
$noteVal    = (string) ($p->narration ?? '');
$rows       = !empty($details) ? $details : [];

// Company Info (Controller থেকে না পাঠালে নিচের মান ব্যবহার হবে)
$compName    = (string) ($company_name ?? ($this->config->item('company_name') ?: 'Your Company / Rice Mill Name'));
$compAddress = (string) ($company_address ?? ($this->config->item('company_address') ?: 'Your Company Address, Tangail, Bangladesh'));
$compPhone   = (string) ($company_phone ?? ($this->config->item('company_phone') ?: ''));
?>

<style>
@media print {
  .no-print {
    display: none !important;
  }
  .mx-auto {
    max-width: 100% !important;
  }
  .card.form-card {
    box-shadow: none !important;
    border: 1px solid #dee2e6 !important;
  }
}
</style>

<div class="mx-auto" style="max-width: 980px;">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
      <a href="<?php echo base_url('purchase'); ?>" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left"></i> Purchase List
      </a>
      <h1 class="page-title mb-0 mt-1">Purchase Invoice Details</h1>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <button type="button" class="btn btn-light border" onclick="window.print();">
        <i class="bi bi-printer"></i> Print
      </button>
      <a href="<?php echo base_url('purchase/edit/' . $id); ?>" class="btn btn-primary">
        <i class="bi bi-pencil-square"></i> Edit
      </a>
    </div>
  </div>


  <div class="card form-card">
    <div class="card-header">
      <span class="ico"><i class="bi bi-receipt"></i></span>
      <div>
        <h2><?php echo html_escape($compName); ?></h2>
        <small>
          <?php echo html_escape($compAddress); ?>
          <?php if ($compPhone !== ''): ?>
            &bull; <i class="bi bi-telephone"></i> <?php echo html_escape($compPhone); ?>
          <?php endif; ?>
        </small>
      </div>
    </div>

    <div class="card-body">
      <!-- Invoice Meta & Supplier Info -->
      <div class="row g-3">
        <div class="col-md-6">
          <div class="small text-muted">Supplier (Mill)</div>
          <div class="fw-semibold"><?php echo html_escape($supName); ?></div>
          <?php if ($supPhone !== ''): ?>
            <div class="small text-muted"><i class="bi bi-telephone"></i> <?php echo html_escape($supPhone); ?></div>
          <?php endif; ?>
          <?php if ($supAddr !== ''): ?>
            <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?php echo html_escape($supAddr); ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6 text-md-end">
          <div class="small text-muted">Purchase Invoice</div>
          <div class="fw-bold fs-6">#<?php echo html_escape($invNoVal); ?></div>
          <div class="small text-muted">
            Date: <span class="text-body"><?php echo html_escape($dateVal); ?></span>
            &bull; Warehouse: <span class="text-body"><?php echo html_escape($whName); ?></span>
          </div>
          <div class="small text-muted">
            Transport: <span class="text-body"><?php echo html_escape($tMode); ?></span>
            &bull; Vehicle: <span class="text-body"><?php echo html_escape($vehNo !== '' ? $vehNo : '—'); ?></span>
            &bull; Gate Pass: <span class="text-body"><?php echo html_escape($gateNo !== '' ? $gateNo : '—'); ?></span>
          </div>
        </div>
      </div>

      <hr class="my-4">

      <!-- Line Items Table -->
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th style="width:5%">#</th>
              <th>Product</th>
              <th style="width:14%">Unit</th>
              <th style="width:14%" class="text-end">Bags</th>
              <th style="width:16%" class="text-end">Price / Bag (&#2547;)</th>
              <th style="width:18%" class="text-end">Line Total (&#2547;)</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rows)): ?>
              <?php $sl = 1; ?>
              <?php foreach ($rows as $d): ?>
                <?php
                $dBags  = (float) ($d->bags ?? 0);
                $dPrice = (float) ($d->price_per_bag ?? 0);
                $dTotal = (float) ($d->line_total ?? round($dBags * $dPrice, 2));
                ?>
                <tr>
                  <td><?php echo $sl++; ?></td>
                  <td class="fw-semibold"><?php echo html_escape($d->product_name ?? '—'); ?></td>
                  <td><?php echo html_escape($d->unit_name ?? '—'); ?></td>
                  <td class="text-end"><?php echo number_format($dBags, 2); ?></td>
                  <td class="text-end"><?php echo number_format($dPrice, 2); ?></td>
                  <td class="text-end fw-semibold"><?php echo number_format($dTotal, 2); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-3">No items found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Charges & Totals -->
      <div class="row justify-content-between g-3 mt-3">
        <div class="col-md-6">
          <?php if ($tCharge > 0 || $lCharge > 0): ?>
            <div class="small text-muted mb-1">Additional Charges (Reference)</div>
            <div class="small">
              <?php if ($tCharge > 0): ?>
                <div>Transport Charge: <strong>&#2547; <?php echo number_format($tCharge, 2); ?></strong></div>
              <?php endif; ?>
              <?php if ($lCharge > 0): ?>
                <div>Labor Charge: <strong>&#2547; <?php echo number_format($lCharge, 2); ?></strong></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if ($noteVal !== ''): ?>
            <div class="mt-2">
              <div class="small text-muted">Note</div>
              <div class="small text-body"><?php echo nl2br(html_escape($noteVal)); ?></div>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-5 col-lg-4">
          <div class="border rounded-3 p-3 bg-light small">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Total Bags</span>
              <span class="fw-semibold"><?php echo number_format($totalBags, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Items Subtotal</span>
              <span class="fw-semibold">&#2547; <?php echo number_format($subTotal, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Adjustment</span>
              <span><?php echo ($adjAmt < 0 ? '- ' : '') . '&#2547; ' . number_format(abs($adjAmt), 2); ?></span>
            </div>
            <div class="d-flex justify-content-between border-top pt-2 mb-1">
              <span class="fw-bold">Net Total</span>
              <span class="fw-bold">&#2547; <?php echo number_format($netTotal, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Paid Amount</span>
              <span class="text-success fw-semibold">&#2547; <?php echo number_format($paidAmt, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between border-top pt-2">
              <span class="fw-bold text-danger">Due Amount</span>
              <span class="fw-bold text-danger">&#2547; <?php echo number_format($dueAmt, 2); ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="form-actions no-print">
    <a href="<?php echo base_url('purchase'); ?>" class="btn btn-light border">Back to List</a>
    <a href="<?php echo base_url('purchase/edit/' . $id); ?>" class="btn btn-primary">
      <i class="bi bi-pencil-square"></i> Edit Purchase
    </a>
  </div>
</div>
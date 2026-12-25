<?php
$saleRow     = $sale ?? null;
$detailsList = $details ?? [];

$saleId          = (int) ($saleRow->id ?? 0);
$invoiceNo       = $saleRow->invoice_no ?? '';
$saleDateDisp    = !empty($saleRow->sale_date) ? date('d-m-Y', strtotime((string) $saleRow->sale_date)) : '';
$customerName    = $saleRow->customer_name ?? ($saleRow->party_name ?? ('Customer #' . (int) ($saleRow->customer_id ?? 0)));
$customerPhone   = $saleRow->customer_phone ?? ($saleRow->phone ?? '');
$customerAddr    = $saleRow->customer_address ?? ($saleRow->address ?? '');
$brokerName      = $saleRow->broker_name ?? (!empty($saleRow->broker_id) ? ('Broker #' . (int) $saleRow->broker_id) : '-');
$warehouseName   = $saleRow->warehouse_name ?? ('Warehouse #' . (int) ($saleRow->warehouse_id ?? 1));
$transportMode   = $saleRow->transport_mode ?? '-';
$vehicleNo       = $saleRow->vehicle_no ?? '-';
$gatePassNo      = $saleRow->gate_pass_no ?? '-';
$itemsSubtotal   = (float) ($saleRow->items_subtotal ?? 0);
$transportCharge = (float) ($saleRow->transport_charge ?? 0);
$laborCharge     = (float) ($saleRow->labor_charge ?? 0);
$adjustmentAmt   = (float) ($saleRow->adjustment_amount ?? 0);
$brokerRate      = (float) ($saleRow->broker_rate ?? 0);
$brokerComm      = (float) ($saleRow->broker_commission ?? 0);
$netTotal        = (float) ($saleRow->net_total ?? 0);
$receivedAmt     = (float) ($saleRow->received_amount ?? 0);
$dueBeforeSale   = (float) ($saleRow->due_before_sale ?? 0);
$currentDue      = $netTotal - $receivedAmt;
$paymentAcctName = $saleRow->payment_account_name ?? ($saleRow->account_name ?? (!empty($saleRow->payment_account_id) ? ('Account #' . (int) $saleRow->payment_account_id) : '-'));
$narration       = $saleRow->narration ?? '';
$showDueOnPrint  = !empty($saleRow->show_due_on_print);

$totalBagsSum = 0.0;
foreach ($detailsList as $dItem) {
    $totalBagsSum += (float) ($dItem->bags ?? 0);
}
if ($totalBagsSum <= 0 && !empty($saleRow->total_bags)) {
    $totalBagsSum = (float) $saleRow->total_bags;
}
?>

<style>
  @media print {
    .no-print { display: none !important; }
    .card { border: 1px solid #dee2e6 !important; box-shadow: none !important; }
  }
</style>

<div class="mx-auto" style="max-width: 1140px;">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
      <a href="<?php echo base_url('sales'); ?>" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left"></i> Sales List
      </a>
      <h1 class="page-title mb-0 mt-1">Sales Invoice - <?php echo html_escape($invoiceNo); ?></h1>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <button type="button" class="btn btn-outline-secondary" onclick="window.print();">
        <i class="bi bi-printer"></i> Print
      </button>
      <a href="<?php echo base_url('sales/edit/' . $saleId); ?>" class="btn btn-outline-primary">
        <i class="bi bi-pencil-square"></i> Edit
      </a>
      <a href="<?php echo base_url('sales'); ?>" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>
  </div>

  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success no-print"><?php echo html_escape($this->session->flashdata('success')); ?></div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger no-print"><?php echo html_escape($this->session->flashdata('error')); ?></div>
  <?php endif; ?>

  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <div class="text-muted small">Invoice No</div>
          <div class="fw-bold fs-6"><?php echo html_escape($invoiceNo); ?></div>
          <div class="text-muted small mt-2">Sale Date</div>
          <div class="fw-semibold"><?php echo html_escape($saleDateDisp); ?></div>
          <div class="text-muted small mt-2">Warehouse</div>
          <div class="fw-semibold"><?php echo html_escape($warehouseName); ?></div>
        </div>

        <div class="col-md-4">
          <div class="text-muted small">Customer</div>
          <div class="fw-bold fs-6"><?php echo html_escape($customerName); ?></div>
          <?php if ($customerPhone !== ''): ?>
            <div class="small text-muted mt-1"><i class="bi bi-telephone"></i> <?php echo html_escape($customerPhone); ?></div>
          <?php endif; ?>
          <?php if ($customerAddr !== ''): ?>
            <div class="small text-muted mt-1"><i class="bi bi-geo-alt"></i> <?php echo html_escape($customerAddr); ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <div class="text-muted small">Broker</div>
          <div class="fw-semibold"><?php echo html_escape($brokerName); ?></div>
          <div class="text-muted small mt-2">Transport / Vehicle / Gate Pass</div>
          <div class="small">
            <strong><?php echo html_escape($transportMode); ?></strong>
            <?php if ($vehicleNo !== '-' && $vehicleNo !== ''): ?>
              &middot; Truck: <strong><?php echo html_escape($vehicleNo); ?></strong>
            <?php endif; ?>
            <?php if ($gatePassNo !== '-' && $gatePassNo !== ''): ?>
              &middot; Token: <strong><?php echo html_escape($gatePassNo); ?></strong>
            <?php endif; ?>
          </div>
          <div class="text-muted small mt-2">Receive Account</div>
          <div class="small fw-semibold"><?php echo html_escape($paymentAcctName); ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header fw-semibold">Sold Items</div>
    <div class="table-responsive">
      <table class="table table-bordered mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:5%" class="text-center">#</th>
            <th>Product</th>
            <th style="width:12%">Unit</th>
            <th style="width:12%" class="text-end">Bags</th>
            <th style="width:15%" class="text-end">Price / Bag (&#2547;)</th>
            <th style="width:14%" class="text-end">Labor / Bag (&#2547;)</th>
            <th style="width:15%" class="text-end">Labor Total (&#2547;)</th>
            <th style="width:17%" class="text-end">Line Total (&#2547;)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($detailsList)): ?>
            <?php $sl = 1; foreach ($detailsList as $d): ?>
              <?php
              $prodLabel = $d->product_name ?? ('Product #' . (int) ($d->product_id ?? 0));
              $unitLabel = $d->unit_name ?? (!empty($d->unit_id) ? ('Unit #' . (int) $d->unit_id) : '-');
              $bagsQty   = (float) ($d->bags ?? 0);
              $rateBag   = (float) ($d->price_per_bag ?? 0);
              $labBag    = (float) ($d->labor_per_bag ?? 0);
              $labTotal  = isset($d->total_labor) ? (float) $d->total_labor : round($bagsQty * $labBag, 2);
              $lineTotal = isset($d->line_total) ? (float) $d->line_total : round($bagsQty * $rateBag, 2);
              ?>
              <tr>
                <td class="text-center"><?php echo $sl++; ?></td>
                <td class="fw-semibold"><?php echo html_escape($prodLabel); ?></td>
                <td><?php echo html_escape($unitLabel); ?></td>
                <td class="text-end"><?php echo number_format($bagsQty, 2); ?></td>
                <td class="text-end"><?php echo number_format($rateBag, 2); ?></td>
                <td class="text-end"><?php echo number_format($labBag, 2); ?></td>
                <td class="text-end"><?php echo number_format($labTotal, 2); ?></td>
                <td class="text-end fw-semibold"><?php echo number_format($lineTotal, 2); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-3">No items found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="text-muted small mb-1">Narration / Remarks</div>
          <div><?php echo $narration !== '' ? nl2br(html_escape($narration)) : '<span class="text-muted">-</span>'; ?></div>

          <hr>
          <div class="small text-muted">
            Total Bags: <strong class="text-dark"><?php echo number_format($totalBagsSum, 2); ?></strong>
            <?php if ($brokerComm > 0): ?>
              &middot; Broker Commission<?php echo $brokerRate > 0 ? ' (' . number_format($brokerRate, 2) . '/bag)' : ''; ?>:
              <strong class="text-warning"><?php echo number_format($brokerComm, 2); ?></strong>
            <?php endif; ?>
          </div>
          <div class="small text-muted mt-1">
            Show Due in Invoice: <strong><?php echo $showDueOnPrint ? 'Yes' : 'No'; ?></strong>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <table class="table table-sm mb-0">
            <tr>
              <td class="text-muted">Items Subtotal</td>
              <td class="text-end fw-semibold">&#2547; <?php echo number_format($itemsSubtotal, 2); ?></td>
            </tr>
            <tr>
              <td class="text-muted">Transport Charge</td>
              <td class="text-end">&#2547; <?php echo number_format($transportCharge, 2); ?></td>
            </tr>
            <tr>
              <td class="text-muted">Labor Charge</td>
              <td class="text-end">&#2547; <?php echo number_format($laborCharge, 2); ?></td>
            </tr>
            <tr>
              <td class="text-muted">Adjustment (+/-)</td>
              <td class="text-end"><?php echo ($adjustmentAmt >= 0 ? '+' : '') . number_format($adjustmentAmt, 2); ?></td>
            </tr>
            <tr class="table-light">
              <td class="fw-bold">Net Total</td>
              <td class="text-end fw-bold text-success">&#2547; <?php echo number_format($netTotal, 2); ?></td>
            </tr>
            <tr>
              <td class="text-muted">Received Amount</td>
              <td class="text-end fw-semibold text-primary">&#2547; <?php echo number_format($receivedAmt, 2); ?></td>
            </tr>
            <tr>
              <td class="fw-bold text-danger">Invoice Due</td>
              <td class="text-end fw-bold text-danger">&#2547; <?php echo number_format($currentDue, 2); ?></td>
            </tr>
            <?php if ($dueBeforeSale > 0): ?>
              <tr>
                <td class="text-muted small">Previous Due (Before Sale)</td>
                <td class="text-end small">&#2547; <?php echo number_format($dueBeforeSale, 2); ?></td>
              </tr>
            <?php endif; ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
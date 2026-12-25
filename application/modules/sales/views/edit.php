<?php
$saleRow     = $sale ?? null;
$detailsList = $details ?? [];

$saleId          = (int) ($saleRow->id ?? 0);
$invoiceNo       = $saleRow->invoice_no ?? '';
$saleDate        = !empty($saleRow->sale_date) ? date('d-m-Y', strtotime((string) $saleRow->sale_date)) : date('d-m-Y');
$customerId      = (int) ($saleRow->customer_id ?? 0);
$brokerId        = (int) ($saleRow->broker_id ?? 0);
$warehouseId     = (int) ($saleRow->warehouse_id ?? 1);
$paymentCoaId    = (int) ($saleRow->payment_account_id ?? 0);
$transportMode   = $saleRow->transport_mode ?? 'By Truck';
$vehicleNo       = $saleRow->vehicle_no ?? '';
$gatePassNo      = $saleRow->gate_pass_no ?? '';
$itemsSubtotal   = (float) ($saleRow->items_subtotal ?? 0);
$transportCost   = (float) ($saleRow->transport_charge ?? 0);
$laborCost       = (float) ($saleRow->labor_charge ?? 0);
$rawAdjustment   = (float) ($saleRow->adjustment_amount ?? 0);
$adjType         = ($rawAdjustment > 0) ? '+' : '-';
$adjAbsVal       = abs($rawAdjustment);
$netTotal        = (float) ($saleRow->net_total ?? 0);
$receivedAmt     = (float) ($saleRow->received_amount ?? 0);
$brokerCommTotal = (float) ($saleRow->broker_commission ?? 0);
$brokerRateVal   = (float) ($saleRow->broker_rate ?? 0);
$totalBagsVal    = (float) ($saleRow->total_bags ?? 0);
if ($brokerRateVal <= 0 && $totalBagsVal > 0 && $brokerCommTotal > 0) {
    $brokerRateVal = round($brokerCommTotal / $totalBagsVal, 2);
}
$showDueChecked = !isset($saleRow->show_due_on_print) || !empty($saleRow->show_due_on_print);
?>

<style>
  .labor-total-col { display: none; }
  #itemTable th, #itemTable td { vertical-align: middle; }
  #itemTable .form-control, #itemTable .form-select { min-width: 90px; }
</style>

<div class="mx-auto" style="max-width: 1140px;">
  <div class="mb-3">
    <a href="<?php echo base_url('sales'); ?>" class="text-decoration-none small text-muted">
      <i class="bi bi-arrow-left"></i> Sales List
    </a>
    <h1 class="page-title mb-0 mt-1">Edit Rice Sales &amp; Receipt Entry</h1>
  </div>



  <form method="post" action="<?php echo base_url('sales/update/' . $saleId); ?>" id="salesForm">
    <?php if ($this->security->get_csrf_token_name()): ?>
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
    <?php endif; ?>

    <div class="card form-card">
      <div class="card-header">
        <span class="ico"><i class="bi bi-cart-check"></i></span>
        <div>
          <h2>Sales Details</h2>
          <small>Invoice, customer, broker, transport, items and payment summary</small>
        </div>
      </div>

      <div class="card-body">
        <!-- Basic Information -->
        <div class="row g-3">
          <div class="col-md-3 field">
            <label class="form-label" for="invoice_no"><span class="req">*</span>Invoice No</label>
            <input type="text" class="form-control bg-light" name="invoice_no" id="invoice_no" value="<?php echo html_escape($invoiceNo); ?>" readonly required>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="sale_date"><span class="req">*</span>Sale Date</label>
            <div class="input-group">
              <input type="text" class="form-control datepicker" name="sale_date" id="sale_date" value="<?php echo html_escape($saleDate); ?>" placeholder="dd-mm-yyyy" autocomplete="off" required>
              <button class="btn btn-icon" type="button" aria-label="Pick date">
                <i class="bi bi-calendar3"></i>
              </button>
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="warehouse_id"><span class="req">*</span>Warehouse</label>
            <select class="form-select select2" name="warehouse_id" id="warehouse_id" data-placeholder="Select warehouse" required>
              <?php foreach ($warehouses as $wh): ?>
                <option value="<?php echo (int) $wh->id; ?>" <?php echo ((int) $wh->id === $warehouseId) ? 'selected' : ''; ?>>
                  <?php echo html_escape($wh->warehouse_name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="customer_select"><span class="req">*</span>Customer</label>
            <div class="input-group">
              <select class="form-select select2" name="customer_id" id="customer_select" data-placeholder="Select customer" required>
                <option value=""></option>
                <?php foreach ($customers as $cus): ?>
                  <option value="<?php echo (int) $cus->id; ?>"
                          data-balance="<?php echo html_escape($cus->current_balance ?? 0); ?>"
                          data-side="<?php echo html_escape($cus->current_balance_side ?? 'Receivable'); ?>"
                          <?php echo ((int) $cus->id === $customerId) ? 'selected' : ''; ?>>
                    <?php echo html_escape($cus->party_name); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-icon" data-bs-toggle="modal" data-bs-target="#customerModal" data-toggle="modal" data-target="#customerModal" title="Add New Customer">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="customer_balance_display">Current Balance</label>
            <input type="text" id="customer_balance_display" name="previous_due" class="form-control bg-light" readonly value="">
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="broker_select">Broker</label>
            <div class="input-group">
              <select class="form-select select2" name="broker_id" id="broker_select" data-placeholder="Select broker (Optional)">
                <option value=""></option>
                <?php foreach ($brokers as $bro): ?>
                  <option value="<?php echo (int) $bro->id; ?>"
                          data-balance="<?php echo html_escape($bro->current_balance ?? 0); ?>"
                          data-side="<?php echo html_escape($bro->current_balance_side ?? 'Payable'); ?>"
                          <?php echo ((int) $bro->id === $brokerId) ? 'selected' : ''; ?>>
                    <?php echo html_escape($bro->party_name); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-icon" data-bs-toggle="modal" data-bs-target="#brokerModal" data-toggle="modal" data-target="#brokerModal" title="Add New Broker">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
            <div class="mt-1" style="display: none;">
              <input type="text" id="broker_balance_display" class="form-control form-control-sm bg-light fw-bold text-center" readonly value="">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="broker_commission_rate">
              Broker Commission (প্রতি বস্তা) <span id="broker_comm_display" class="badge bg-warning text-dark ms-1"></span>
            </label>
            <select name="broker_commission_rate" id="broker_commission_rate" class="form-select">
              <?php
              $rates = ['0','1','1.5','2','2.5','3','4','5','6','7','8','9','10','11','12'];
              $matchedRate = false;
              foreach ($rates as $rate):
                  $isSel = ((float) $rate === (float) $brokerRateVal);
                  if ($isSel) $matchedRate = true;
              ?>
                <option value="<?php echo $rate; ?>" <?php echo $isSel ? 'selected' : ''; ?>><?php echo $rate; ?></option>
              <?php endforeach; ?>
              <?php if (!$matchedRate && $brokerRateVal > 0): ?>
                <option value="<?php echo html_escape((string) $brokerRateVal); ?>" selected><?php echo html_escape((string) $brokerRateVal); ?></option>
              <?php endif; ?>
            </select>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="total_broker_commission">Broker Commission Total</label>
            <input type="text" name="total_broker_commission" id="total_broker_commission" class="form-control bg-light" readonly value="<?php echo $brokerCommTotal > 0 ? html_escape((string) $brokerCommTotal) : ''; ?>">
          </div>

          <div class="col-md-12 field">
            <div class="form-check mt-1">
              <input type="checkbox" class="form-check-input" id="show_due_in_invoice" name="show_due_in_invoice" value="1" <?php echo $showDueChecked ? 'checked' : ''; ?>>
              <label class="form-check-label fw-semibold" for="show_due_in_invoice">Show Due in Invoice</label>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- Transport Info -->
        <div class="row g-3">
          <div class="col-md-4 field">
            <label class="form-label" for="transport_type">Transport Type</label>
            <select name="transport_type" id="transport_type" class="form-select">
              <option value="By Truck" <?php echo ($transportMode === 'By Truck') ? 'selected' : ''; ?>>By Truck</option>
              <option value="Self" <?php echo ($transportMode === 'Self') ? 'selected' : ''; ?>>Self</option>
            </select>
          </div>

          <div class="col-md-4 field" id="truck_field_container" style="<?php echo ($transportMode === 'Self') ? 'display:none;' : ''; ?>">
            <label class="form-label" for="truck_no">Truck No</label>
            <input type="text" name="truck_no" id="truck_no" class="form-control" placeholder="যেমন: ঢাকা মেট্রো-ট-১২৩৪" value="<?php echo html_escape($vehicleNo); ?>">
          </div>

          <div class="col-md-4 field">
            <label class="form-label" for="token_no">Token / Gate Pass No</label>
            <input type="text" name="token_no" id="token_no" class="form-control" placeholder="টোকেন নম্বর" value="<?php echo html_escape($gatePassNo); ?>">
          </div>
        </div>

        <hr class="my-4">

        <!-- Product Items: Product -> Unit -> Stock -> Bags Qty -> Price / Bag -> Labor / Bag -> Total Price -->
        <div class="table-responsive mb-2">
          <table class="table table-bordered mb-0" id="itemTable" style="min-width: 980px;">
            <thead>
              <tr>
                <th style="width:20%">Product</th>
                <th style="width:13%">Unit</th>
                <th style="width:13%" class="text-end">Total Stock</th>
                <th style="width:13%" class="text-end">Bags Qty</th>
                <th style="width:15%" class="text-end">Price / Bag</th>
                <th style="width:12%" class="text-end">Labor / Bag</th>
                <th style="width:13%" class="text-end labor-total-col">Total Labor</th>
                <th style="width:18%" class="text-end">Total Price</th>
                <th style="width:8%" class="text-center"><i class="bi bi-trash"></i></th>
              </tr>
            </thead>
            <tbody id="product_rows">
              <?php if (!empty($detailsList)): ?>
                <?php foreach ($detailsList as $d): ?>
                  <?php
                  $dProdId  = (int) ($d->product_id ?? 0);
                  $dUnitId  = (int) ($d->unit_id ?? 0);
                  $dBags    = (float) ($d->bags ?? 0);
                  $dPrice   = (float) ($d->price_per_bag ?? 0);
                  $dLabor   = (float) ($d->labor_per_bag ?? 0);
                  $dLineTot = (float) ($d->line_total ?? ($dBags * $dPrice));
                  $dRowLab  = (float) ($d->total_labor ?? ($dBags * $dLabor));
                  ?>
                  <tr data-old-product-id="<?php echo $dProdId; ?>" data-old-bags="<?php echo html_escape((string) $dBags); ?>">
                    <td>
                      <select name="product_id[]" class="form-select select2-product product-select" data-placeholder="Select product" required>
                        <option value=""></option>
                        <?php foreach ($products as $prod): ?>
                          <?php $pUnitId = (int) ($prod->unit_id ?? ($prod->default_unit_id ?? 0)); ?>
                          <option value="<?php echo (int) $prod->id; ?>"
                                  data-price="<?php echo html_escape($prod->sale_price ?? ''); ?>"
                                  data-unit="<?php echo $pUnitId; ?>"
                                  <?php echo ((int) $prod->id === $dProdId) ? 'selected' : ''; ?>>
                            <?php echo html_escape($prod->product_name); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                    <td>
                      <select name="unit_id[]" class="form-select unit-select" required>
                        <option value="">Select Unit</option>
                        <?php foreach ($units as $u): ?>
                          <option value="<?php echo (int) $u->id; ?>" <?php echo ((int) $u->id === $dUnitId) ? 'selected' : ''; ?>>
                            <?php echo html_escape($u->unit_name); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                    <td>
                      <input type="text" class="form-control text-end stock-field bg-light text-danger fw-bold" readonly value="">
                    </td>
                    <td>
                      <input type="text" name="bags[]" class="form-control text-end bags" placeholder="Qty" value="<?php echo $dBags > 0 ? html_escape((string) $dBags) : ''; ?>" required>
                    </td>
                    <td>
                      <input type="text" name="price_per_bag[]" class="form-control text-end price" placeholder="Price" value="<?php echo $dPrice > 0 ? html_escape((string) $dPrice) : ''; ?>" required>
                    </td>
                    <td>
                      <input type="text" name="labor_per_bag[]" class="form-control text-end labor-per-bag" placeholder="Labor / Bag" value="<?php echo $dLabor > 0 ? html_escape((string) $dLabor) : ''; ?>">
                    </td>
                    <td class="labor-total-col">
                      <input type="text" name="row_labor_total[]" class="form-control text-end row-labor-total bg-light" value="<?php echo $dRowLab > 0 ? html_escape((string) $dRowLab) : ''; ?>" readonly>
                    </td>
                    <td>
                      <input type="text" class="form-control text-end row-total bg-light fw-semibold" value="<?php echo $dLineTot > 0 ? html_escape((string) $dLineTot) : ''; ?>" readonly>
                    </td>
                    <td class="text-center">
                      <button type="button" class="btn btn-light border btn-sm text-danger remove-row" title="Remove">
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <button type="button" class="btn btn-light border btn-sm" id="addRow">
          <i class="bi bi-plus-lg"></i> Add More Product
        </button>

        <hr class="my-4">

        <!-- Costs & Payment Details -->
        <div class="row g-3">
          <div class="col-md-3 field">
            <label class="form-label" for="transport_cost">Transport Cost (গাড়ি ভাড়া)</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" name="transport_cost" id="transport_cost" class="form-control" placeholder="0.00" value="<?php echo $transportCost > 0 ? html_escape((string) $transportCost) : ''; ?>">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="labor_cost">Labor Cost (লেবার খরচ)</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" name="labor_cost" id="labor_cost" class="form-control" placeholder="0.00" value="<?php echo $laborCost > 0 ? html_escape((string) $laborCost) : ''; ?>">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="adjustment">Adjustment (+/-)</label>
            <div class="input-group">
              <select id="adjustment_type" class="form-select" style="max-width:82px;">
                <option value="-" <?php echo ($adjType === '-') ? 'selected' : ''; ?>>-</option>
                <option value="+" <?php echo ($adjType === '+') ? 'selected' : ''; ?>>+</option>
              </select>
              <input type="text" name="adjustment" id="adjustment" class="form-control" placeholder="0.00" value="<?php echo $adjAbsVal > 0 ? html_escape((string) $adjAbsVal) : ''; ?>">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="paid_amount">Paid Amount (নগদ গ্রহণ)</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" name="paid_amount" id="paid_amount" class="form-control text-success fw-bold" placeholder="0.00" value="<?php echo $receivedAmt > 0 ? html_escape((string) $receivedAmt) : ''; ?>">
            </div>
          </div>

          <div class="col-md-6 field" id="payment_method_container" style="<?php echo ($receivedAmt > 0) ? '' : 'display: none;'; ?>">
            <label class="form-label" for="payment_coa_id"><span class="req">*</span>Receive Account / Method</label>
            <select name="payment_coa_id" id="payment_coa_id" class="form-select select2" data-placeholder="Select cash or bank account">
              <option value=""></option>
              <?php if (!empty($cash_bank_accounts)): foreach ($cash_bank_accounts as $acc): ?>
                <option value="<?php echo (int) $acc->id; ?>" <?php echo ((int) $acc->id === $paymentCoaId) ? 'selected' : ''; ?>>
                  <?php echo html_escape(($acc->account_code ? $acc->account_code . ' - ' : '') . $acc->account_name); ?>
                </option>
              <?php endforeach; endif; ?>
            </select>
          </div>
        </div>

        <!-- Summary Box -->
        <div class="border rounded-3 p-3 bg-light mt-4">
          <div class="row g-2 align-items-center small">
            <div class="col-sm-3">
              <div class="text-muted">Total Bags</div>
              <div class="fw-bold fs-6 text-break"><span id="lbl_total_bags">0</span></div>
              <input type="hidden" name="total_bags" id="total_bags" value="">
            </div>
            <div class="col-sm-3 text-sm-center">
              <div class="text-muted">Sub Total</div>
              <div class="fw-bold fs-6 text-break">&#2547; <span id="lbl_sub_total">0.00</span></div>
              <input type="hidden" name="sub_total_amount" id="sub_total_amount" value="">
            </div>
            <div class="col-sm-3 text-sm-center">
              <div class="text-muted">Broker Comm</div>
              <div class="fw-bold fs-6 text-warning text-break">&#2547; <span id="lbl_broker_commission">0.00</span></div>
            </div>
            <div class="col-sm-3 text-sm-end">
              <div class="text-muted">Grand Total / Due</div>
              <div class="fw-bold fs-6 text-success text-break">Grand: &#2547; <span id="lbl_grand_total">0.00</span></div>
              <input type="hidden" name="grand_total" id="grand_total" value="">
              <div class="fw-bold fs-6 text-danger text-break">Due: &#2547; <span id="lbl_due_amount">0.00</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a href="<?php echo base_url('sales'); ?>" class="btn btn-light border">Cancel</a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Update Sale &amp; Receipt
      </button>
    </div>
  </form>
</div>

<!-- AJAX Modal for Customer -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="customerForm">
          <div class="mb-3 field">
            <label class="form-label" for="cus_name"><span class="req">*</span>Customer Name</label>
            <input type="text" id="cus_name" class="form-control" required>
          </div>
          <div class="mb-3 field">
            <label class="form-label" for="cus_contact">Contact No</label>
            <input type="text" id="cus_contact" class="form-control">
          </div>
          <div class="mb-0 field">
            <label class="form-label" for="cus_address">Address</label>
            <textarea id="cus_address" class="form-control" rows="2"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
        <button type="button" id="saveCustomer" class="btn btn-primary">
          <i class="bi bi-check2"></i> Save Customer
        </button>
      </div>
    </div>
  </div>
</div>

<!-- AJAX Modal for Broker -->
<div class="modal fade" id="brokerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Broker</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="brokerForm">
          <div class="mb-3 field">
            <label class="form-label" for="bro_name"><span class="req">*</span>Broker Name</label>
            <input type="text" id="bro_name" class="form-control" required>
          </div>
          <div class="mb-0 field">
            <label class="form-label" for="bro_contact">Contact No</label>
            <input type="text" id="bro_contact" class="form-control">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
        <button type="button" id="saveBroker" class="btn btn-primary">
          <i class="bi bi-check2"></i> Save Broker
        </button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var oldWarehouseId = <?php echo $warehouseId; ?>;

  function initSelectClean($el) {
    if (!$.fn.select2) return;
    $el.each(function() {
      var $s = $(this);
      if ($s.hasClass('select2-hidden-accessible')) {
        $s.select2('destroy');
      }
      $s.next('.select2-container').remove();
      $s.select2({
        width: '100%',
        placeholder: $s.data('placeholder') || ''
      });
    });
  }

  initSelectClean($('#warehouse_id, #customer_select, #broker_select, #payment_coa_id, .select2-product'));

  if ($.fn.datepicker && $.fn.datepicker.dates) {
    $('.datepicker').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true
    });
  } else if ($.fn.datepicker) {
    $("#sale_date").datepicker({
      dateFormat: 'dd-mm-yy',
      changeMonth: true,
      changeYear: true
    });
  }

  var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
  var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

  function withCsrf(obj) {
    if (csrfName && csrfHash) {
      obj[csrfName] = csrfHash;
    }
    return obj;
  }

  function notify(message, type) {
    type = type || 'error';
    if (typeof toastr !== 'undefined') {
      if (type === 'success') toastr.success(message);
      else if (type === 'warning') toastr.warning(message);
      else toastr.error(message);
    }
  }

  function parseNum(val) {
    if (val === '' || val === null || val === undefined) return 0;
    var cleaned = String(val).replace(/,/g, '').trim();
    var num = Number(cleaned);
    return isFinite(num) ? num : 0;
  }

  function formatBigNumber(num, decimals) {
    if (!isFinite(num)) return '0';
    var factor = Math.pow(10, decimals);
    var rounded = Math.round(num * factor) / factor;
    var fixedStr = rounded.toFixed(decimals);
    var parts = fixedStr.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    if (decimals === 0) {
      return parts[0];
    }
    return parts[0] + '.' + parts[1];
  }

  function formatCleanNumber(val) {
    if (val === '' || val === null || val === undefined) return '';
    var cleaned = String(val).replace(/,/g, '').trim();
    var num = Number(cleaned);
    if (!isFinite(num)) return '';
    var rounded = Math.round(num * 100) / 100;
    return Number.isInteger(rounded) ? rounded.toFixed(0) : String(rounded);
  }

  function autoSelectRowUnit(row, unitId) {
    var $unit = row.find('.unit-select');
    if (!unitId || String(unitId) === '0') {
      return;
    }
    var targetVal = String(unitId).trim();
    var matched = false;
    $unit.find('option').each(function() {
      if (String($(this).val()).trim() === targetVal) {
        matched = true;
        return false;
      }
    });
    if (matched) {
      $unit.val(targetVal).trigger('change');
    }
  }

  function getRowStock(row) {
    return parseNum(row.find('.stock-field').val());
  }

  function enforceStockLimit(row, showToast) {
    var stock = getRowStock(row);
    var bagsInput = row.find('.bags');
    var rawVal = bagsInput.val();
    if (rawVal === '' || rawVal === null) return 0;
    var bags = parseNum(rawVal);
    if (bags < 0) {
      bags = 0;
      bagsInput.val('');
    }
    if (stock > 0 && bags > stock) {
      bags = stock;
      bagsInput.val(formatCleanNumber(stock));
      if (showToast) {
        notify('Total Stock (' + formatBigNumber(stock, 2) + ') এর চেয়ে বেশি Bags Qty দেওয়া যাবে না!', 'error');
      }
    }
    return bags;
  }

  function getAdjustmentValue() {
    var raw = ($('#adjustment').val() || '').toString().replace(/^[+-]\s*/, '').trim();
    if (!raw) return 0;
    var num = parseNum(raw);
    if (num === 0) return 0;
    var type = $('#adjustment_type').val();
    return (type === '+') ? Math.abs(num) : -Math.abs(num);
  }

  function isDuplicateProduct(currentSelect, productId) {
    if (!productId) return false;
    var currentRow = currentSelect.closest('tr');
    var duplicate = false;
    $('#product_rows tr').each(function() {
      var row = $(this);
      if (row.is(currentRow)) return true;
      var otherVal = row.find('.product-select').val();
      if (otherVal && String(otherVal) === String(productId)) {
        duplicate = true;
        return false;
      }
    });
    return duplicate;
  }

  function fetchRowStock(row, showToast, isInitialLoad) {
    var product_id = row.find('.product-select').val();
    var warehouse_id = $('#warehouse_id').val() || 1;
    if (!product_id) {
      row.find('.stock-field').val('');
      row.find('.bags').val('');
      calculateSummary(true);
      return;
    }

    var oldProdId = parseNum(row.attr('data-old-product-id'));
    var oldBags = parseNum(row.attr('data-old-bags'));

    $.ajax({
      url: "<?php echo base_url('sales/get_stock_ajax'); ?>",
      type: "POST",
      data: withCsrf({
        product_id: product_id,
        warehouse_id: warehouse_id
      }),
      dataType: "json",
      success: function(response) {
        var stock = parseNum(response.stock);
        if (String(product_id) === String(oldProdId) && String(warehouse_id) === String(oldWarehouseId)) {
          stock += oldBags;
        }
        row.find('.stock-field').val(formatBigNumber(stock, 2));
        if (!isInitialLoad) {
          enforceStockLimit(row, showToast);
        }
        calculateSummary(!isInitialLoad);
      }
    });
  }

  $('#transport_type').change(function() {
    if ($(this).val() === 'Self') {
      $('#truck_field_container').hide();
    } else {
      $('#truck_field_container').show();
    }
  });

  $('#warehouse_id').change(function() {
    $('#product_rows tr').each(function() {
      if ($(this).find('.product-select').val()) {
        fetchRowStock($(this), false, false);
      }
    });
  });

  $(document).on('change', '.product-select', function() {
    var selectEl = $(this);
    var product_id = selectEl.val();
    var row = selectEl.closest('tr');

    if (product_id && isDuplicateProduct(selectEl, product_id)) {
      notify('এই প্রোডাক্টটি ইতিমধ্যে অন্য একটি লাইনে নেওয়া হয়েছে! একই প্রোডাক্ট একাধিক লাইনে নেওয়া যাবে না।', 'error');
      selectEl.val('').trigger('change');
      row.find('.stock-field').val('');
      row.find('.unit-select').val('').trigger('change');
      row.find('.price').val('');
      row.find('.labor-per-bag').val('');
      row.find('.row-labor-total').val('');
      row.find('.bags').val('');
      row.find('.row-total').val('');
      calculateSummary(true);
      return;
    }

    var $selected = selectEl.find('option:selected');
    var rawPrice = $selected.attr('data-price') || $selected.data('price') || '';
    var unit_id = $selected.attr('data-unit') || $selected.data('unit') || '';

    if (parseNum(rawPrice) > 0) {
      row.find('.price').val(formatCleanNumber(rawPrice));
    }
    autoSelectRowUnit(row, unit_id);
    fetchRowStock(row, true, false);
  });

  $(document).on('input keyup change', '.bags', function() {
    var row = $(this).closest('tr');
    enforceStockLimit(row, true);
    calculateSummary(true);
  });

  $(document).on('input keyup change', '.labor-per-bag', function() {
    calculateSummary(true);
  });

  $(document).on('input', '#labor_cost', function() {
    calculateSummary(false);
  });

  $(document).on('change', '#adjustment_type', function() {
    calculateSummary(false);
  });

  function calculateSummary(syncLaborFromRows) {
    if (typeof syncLaborFromRows === 'undefined') {
      syncLaborFromRows = true;
    }

    var total_bags = 0;
    var sub_total = 0;
    var rows_labor_total = 0;
    var hasItemInput = false;

    $('#product_rows tr').each(function() {
      var row = $(this);
      var bagsRaw = (row.find('.bags').val() || '').toString().trim();
      var priceRaw = (row.find('.price').val() || '').toString().trim();
      var laborPerBagRaw = (row.find('.labor-per-bag').val() || '').toString().trim();

      var bags = enforceStockLimit(row, false);
      var price = parseNum(priceRaw);
      var laborPerBag = parseNum(laborPerBagRaw);
      if (laborPerBag < 0) laborPerBag = 0;

      var rowHasAny = (bagsRaw !== '') || (priceRaw !== '');
      if (rowHasAny) {
        hasItemInput = true;
        var row_total = bags * price;
        row.find('.row-total').val(row_total > 0 ? formatBigNumber(row_total, 2) : '');
        total_bags += bags;
        sub_total += row_total;
      } else {
        row.find('.row-total').val('');
      }

      if (bags > 0 && laborPerBagRaw !== '') {
        var row_labor = bags * laborPerBag;
        row.find('.row-labor-total').val(row_labor > 0 ? formatBigNumber(row_labor, 2) : '');
        rows_labor_total += row_labor;
      } else {
        row.find('.row-labor-total').val('');
      }
    });

    if (syncLaborFromRows) {
      $('#labor_cost').val(rows_labor_total > 0 ? formatCleanNumber(rows_labor_total) : '');
    }

    $('#lbl_total_bags').text(hasItemInput && total_bags > 0 ? formatBigNumber(total_bags, 2) : '0');
    $('#total_bags').val(hasItemInput && total_bags > 0 ? formatCleanNumber(total_bags) : '');

    $('#lbl_sub_total').text(hasItemInput && sub_total > 0 ? formatBigNumber(sub_total, 2) : '0.00');
    $('#sub_total_amount').val(hasItemInput && sub_total > 0 ? formatCleanNumber(sub_total) : '');

    var commission_rate = parseNum($('#broker_commission_rate').val());
    var total_broker_commission = total_bags * commission_rate;
    $('#lbl_broker_commission').text(total_broker_commission > 0 ? formatBigNumber(total_broker_commission, 2) : '0.00');
    $('#total_broker_commission').val(total_broker_commission > 0 ? formatCleanNumber(total_broker_commission) : '');

    var transport = parseNum($('#transport_cost').val());
    var labor = parseNum($('#labor_cost').val());
    var adjustment = getAdjustmentValue();
    var hasCostOrAdj = ($('#transport_cost').val().trim() !== '') || ($('#labor_cost').val().trim() !== '') || ($('#adjustment').val().trim() !== '');

    var grand_total = sub_total + transport + labor + adjustment;
    $('#lbl_grand_total').text((hasItemInput || hasCostOrAdj) ? formatBigNumber(grand_total, 2) : '0.00');
    $('#grand_total').val((hasItemInput || hasCostOrAdj) ? formatCleanNumber(grand_total) : '');

    var paidRaw = $('#paid_amount').val().trim();
    var paid = parseNum(paidRaw);
    var due = grand_total - paid;
    $('#lbl_due_amount').text((hasItemInput || hasCostOrAdj || paidRaw !== '') ? formatBigNumber(due, 2) : '0.00');

    if (paid > 0) {
      $('#payment_method_container').show();
      $('#payment_coa_id').prop('required', true);
    } else {
      $('#payment_method_container').hide();
      $('#payment_coa_id').prop('required', false);
    }
  }

  $('#addRow').click(function() {
    var html = `<tr>
      <td>
        <select name="product_id[]" class="form-select select2-product product-select" data-placeholder="Select product" required>
          <option value=""></option>
          <?php foreach ($products as $prod): ?>
            <?php $pUnitId = (int) ($prod->unit_id ?? ($prod->default_unit_id ?? 0)); ?>
            <option value="<?php echo (int) $prod->id; ?>" data-price="<?php echo html_escape($prod->sale_price ?? ''); ?>" data-unit="<?php echo $pUnitId; ?>">
              <?php echo html_escape($prod->product_name); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </td>
      <td>
        <select name="unit_id[]" class="form-select unit-select" required>
          <option value="">Select Unit</option>
          <?php foreach ($units as $u): ?>
            <option value="<?php echo (int) $u->id; ?>"><?php echo html_escape($u->unit_name); ?></option>
          <?php endforeach; ?>
        </select>
      </td>
      <td>
        <input type="text" class="form-control text-end stock-field bg-light text-danger fw-bold" readonly value="">
      </td>
      <td>
        <input type="text" name="bags[]" class="form-control text-end bags" placeholder="Qty" value="" required>
      </td>
      <td>
        <input type="text" name="price_per_bag[]" class="form-control text-end price" placeholder="Price" value="" required>
      </td>
      <td>
        <input type="text" name="labor_per_bag[]" class="form-control text-end labor-per-bag" placeholder="Labor / Bag" value="">
      </td>
      <td class="labor-total-col">
        <input type="text" name="row_labor_total[]" class="form-control text-end row-labor-total bg-light" value="" readonly>
      </td>
      <td>
        <input type="text" class="form-control text-end row-total bg-light fw-semibold" value="" readonly>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-light border btn-sm text-danger remove-row" title="Remove">
          <i class="bi bi-x-lg"></i>
        </button>
      </td>
    </tr>`;
    $('#product_rows').append(html);
    initSelectClean($('#product_rows tr:last .select2-product'));
    calculateSummary(true);
  });

  $(document).on('input', '.price, #transport_cost, #adjustment, #paid_amount, #broker_commission_rate', function() {
    calculateSummary(false);
  });

  $('#salesForm').on('submit', function(e) {
    var rawAdj = ($('#adjustment').val() || '').toString().trim();
    var adjVal = getAdjustmentValue();
    if (rawAdj !== '' && adjVal !== 0) {
      $('#adjustment').val(formatCleanNumber(adjVal));
    } else {
      $('#adjustment').val('');
    }
    if ($('#transport_cost').val().trim() !== '') {
      $('#transport_cost').val(formatCleanNumber($('#transport_cost').val()));
    }
    if ($('#labor_cost').val().trim() !== '') {
      $('#labor_cost').val(formatCleanNumber($('#labor_cost').val()));
    }
    if ($('#paid_amount').val().trim() !== '') {
      $('#paid_amount').val(formatCleanNumber($('#paid_amount').val()));
    }

    var seenProducts = {};
    var hasDuplicate = false;
    var hasInvalidQty = false;

    $('#product_rows tr').each(function() {
      var row = $(this);
      var prodId = row.find('.product-select').val();
      var stock = getRowStock(row);
      var bagsRaw = row.find('.bags').val();
      var priceRaw = row.find('.price').val();
      var laborRaw = row.find('.labor-per-bag').val();
      var bags = parseNum(bagsRaw);

      if (bagsRaw !== '') row.find('.bags').val(formatCleanNumber(bagsRaw));
      if (priceRaw !== '') row.find('.price').val(formatCleanNumber(priceRaw));
      if (laborRaw !== '') row.find('.labor-per-bag').val(formatCleanNumber(laborRaw));

      if (prodId) {
        if (seenProducts[prodId]) {
          hasDuplicate = true;
          return false;
        }
        seenProducts[prodId] = true;
      }

      if (bags <= 0 || (stock > 0 && bags > stock) || (stock <= 0 && bags > 0)) {
        hasInvalidQty = true;
        enforceStockLimit(row, false);
        row.find('.bags').focus();
        return false;
      }
    });

    if (hasDuplicate) {
      e.preventDefault();
      notify('একই প্রোডাক্ট একাধিক লাইনে রাখা যাবে না।', 'error');
      return false;
    }

    if (hasInvalidQty) {
      e.preventDefault();
      calculateSummary(true);
      notify('দয়া করে সঠিক Bags Qty দিন (0-এর বেশি এবং Total Stock-এর সমান বা কম হতে হবে)।', 'error');
      return false;
    }
  });

  $(document).on('click', '.remove-row', function() {
    if ($('#product_rows tr').length > 1) {
      $(this).closest('tr').remove();
      calculateSummary(true);
    } else {
      notify('অন্তত একটি প্রোডাক্ট আইটেম থাকা আবশ্যক!', 'warning');
    }
  });

  $('#saveCustomer').click(function() {
    var name = $('#cus_name').val().trim();
    var contact = $('#cus_contact').val().trim();
    var address = $('#cus_address').val().trim();
    if (!name) {
      notify('Customer name is required!', 'warning');
      return;
    }
    $.ajax({
      url: "<?php echo base_url('sales/ajax_add_customer'); ?>",
      type: "POST",
      data: withCsrf({ name: name, contact_no: contact, address: address }),
      dataType: "json",
      success: function(res) {
        if (res.status === 'success') {
          var opt = new Option(res.name, res.id, true, true);
          $(opt).attr('data-balance', 0).attr('data-side', 'Receivable');
          $('#customer_select').append(opt).trigger('change');
          if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var el = document.getElementById('customerModal');
            var m = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            m.hide();
          } else if ($.fn.modal) {
            $('#customerModal').modal('hide');
          }
          $('#customerForm')[0].reset();
          notify('নতুন কাস্টমার সফলভাবে যুক্ত হয়েছে।', 'success');
        }
      }
    });
  });

  $('#saveBroker').click(function() {
    var name = $('#bro_name').val().trim();
    var contact = $('#bro_contact').val().trim();
    if (!name) {
      notify('Broker name is required!', 'warning');
      return;
    }
    $.ajax({
      url: "<?php echo base_url('sales/ajax_add_broker'); ?>",
      type: "POST",
      data: withCsrf({ name: name, contact_no: contact }),
      dataType: "json",
      success: function(res) {
        if (res.status === 'success') {
          var opt = new Option(res.name, res.id, true, true);
          $(opt).attr('data-balance', 0).attr('data-side', 'Payable');
          $('#broker_select').append(opt).trigger('change');
          if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var el = document.getElementById('brokerModal');
            var m = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            m.hide();
          } else if ($.fn.modal) {
            $('#brokerModal').modal('hide');
          }
          $('#brokerForm')[0].reset();
          notify('নতুন ব্রোকার সফলভাবে যুক্ত হয়েছে।', 'success');
        }
      }
    });
  });

  $('#customer_select').change(function() {
    var sel = $('option:selected', this);
    var balance = sel.attr('data-balance');
    var side = sel.attr('data-side') || '';
    if (balance !== undefined && balance !== '') {
      $('#customer_balance_display').val(formatBigNumber(parseNum(balance), 2) + (side ? ' (' + side + ')' : ''));
    } else {
      $('#customer_balance_display').val('');
    }
  });

  $('#broker_select').change(function() {
    var sel = $('option:selected', this);
    var balance = sel.attr('data-balance');
    var side = sel.attr('data-side') || '';
    if (balance !== undefined && balance !== '') {
      $('#broker_balance_display').val(formatBigNumber(parseNum(balance), 2) + (side ? ' (' + side + ')' : ''));
    } else {
      $('#broker_balance_display').val('');
    }
  });

  if ($('#customer_select').val()) {
    $('#customer_select').trigger('change');
  }
  if ($('#broker_select').val()) {
    $('#broker_select').trigger('change');
  }

  var initialRows = $('#product_rows tr');
  if (initialRows.length > 0) {
    initialRows.each(function() {
      var row = $(this);
      if (row.find('.product-select').val()) {
        fetchRowStock(row, false, true);
      }
    });
  }
  calculateSummary(false);
});
</script>
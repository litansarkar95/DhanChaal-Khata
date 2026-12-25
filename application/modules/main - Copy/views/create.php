<?php
$invNoVal = $invoice_no ?? '';
$dateVal  = date('d-m-Y');
?>

<div class="mx-auto" >
  <div class="mb-3">
    <a href="<?php echo base_url('purchase'); ?>" class="text-decoration-none small text-muted">
      <i class="bi bi-arrow-left"></i> Purchase List
    </a>
    <h1 class="page-title mb-0 mt-1">New Rice Purchase &amp; Payment Entry</h1>
  </div>


  <form method="post" action="<?php echo base_url('purchase/save'); ?>" id="purchaseForm">
    <?php if ($this->security->get_csrf_token_name()): ?>
      <input type="hidden"
             name="<?php echo $this->security->get_csrf_token_name(); ?>"
             value="<?php echo $this->security->get_csrf_hash(); ?>">
    <?php endif; ?>

    <div class="card form-card">
      <div class="card-header">
        <span class="ico"><i class="bi bi-cart-plus"></i></span>
        <div>
          <h2>Purchase Details</h2>
          <small>Invoice, supplier, transport, items and payment summary</small>
        </div>
      </div>

      <div class="card-body">
        <!-- Basic Information -->
        <div class="row g-3">
          <div class="col-md-3 field">
            <label class="form-label" for="invoice_no"><span class="req">*</span>Invoice No</label>
            <input type="text"
                   class="form-control bg-light"
                   name="invoice_no"
                   id="invoice_no"
                   value="<?php echo html_escape($invNoVal); ?>"
                   readonly
                   required>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="purchase_date"><span class="req">*</span>Purchase Date</label>
            <div class="input-group">
              <input type="text"
                     class="form-control datepicker"
                     name="purchase_date"
                     id="purchase_date"
                     value="<?php echo html_escape($dateVal); ?>"
                     placeholder="dd-mm-yyyy"
                     autocomplete="off"
                     required>
              <button class="btn btn-icon" type="button" aria-label="Pick date">
                <i class="bi bi-calendar3"></i>
              </button>
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="warehouse_id"><span class="req">*</span>Warehouse</label>
            <select class="form-select select2" name="warehouse_id" id="warehouse_id" data-placeholder="Select warehouse" required>
              <?php if (!empty($warehouses)): ?>
                <?php foreach ($warehouses as $wh): ?>
                  <option value="<?php echo (int) $wh->id; ?>"><?php echo html_escape($wh->warehouse_name); ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="supplier_select"><span class="req">*</span>Supplier (Mill)</label>
            <div class="input-group">
            <select class="form-select select2" name="supplier_id" id="supplier_select" data-placeholder="Select supplier" required>
  <option value=""></option>
  <?php if (!empty($suppliers)): ?>
    <?php foreach ($suppliers as $sup): ?>
      <?php $supDue = $sup->current_balance ?? ($sup->balance ?? ($sup->opening_balance ?? 0)); ?>
      <option value="<?php echo (int) $sup->id; ?>"
              data-due="<?php echo html_escape($supDue); ?>">
        <?php echo html_escape($sup->party_name); ?>
      </option>
    <?php endforeach; ?>
  <?php endif; ?>
</select>

              <button type="button"
                      class="btn btn-icon"
                      data-bs-toggle="modal"
                      data-bs-target="#supplierModal"
                      data-toggle="modal"
                      data-target="#supplierModal"
                      title="Add New Supplier">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>
    
<div class="col-md-3 field">
  <label class="form-label" for="supplier_due_input">Current Due</label>
  <div class="input-group">
    <span class="input-group-text">&#2547;</span>
    <input type="text"
           id="supplier_due_input"
           class="form-control text-danger fw-semibold bg-light"
           value="0.00"
           readonly>
  </div>
</div>
     
          <div class="col-md-4 field">
            <label class="form-label" for="transport_type">Transport Type</label>
            <select class="form-select" name="transport_type" id="transport_type">
              <option value="By Truck" selected>By Truck</option>
              <option value="Self">Self</option>
            </select>
          </div>

          <div class="col-md-4 field" id="truck_field_container">
            <label class="form-label" for="truck_no">Truck No</label>
            <input type="text"
                   class="form-control"
                   name="truck_no"
                   id="truck_no"
                   placeholder="Truck number">
          </div>

          <div class="col-md-4 field">
            <label class="form-label" for="token_no">Token / Gate Pass No</label>
            <input type="text"
                   class="form-control"
                   name="token_no"
                   id="token_no"
                   placeholder="Token number">
          </div>
        </div>

        <hr class="my-4">

        <!-- Product Items -->
        <div class="table-responsive mb-2">
          <table class="table table-bordered mb-0" id="itemTable">
            <thead>
              <tr>
                <th style="width:28%">Product</th>
                <th style="width:20%">Unit</th>
                <th style="width:15%" class="text-end">Bags Qty</th>
                <th style="width:16%" class="text-end">Price / Bag</th>
                <th style="width:15%" class="text-end">Total Price</th>
                <th style="width:6%" class="text-center"><i class="bi bi-trash"></i></th>
              </tr>
            </thead>
            <tbody id="product_rows">
              <tr>
                <td>
                  <select name="product_id[]" class="form-select product-select" data-placeholder="Select product" required>
                    <option value=""></option>
                    <?php if (!empty($products)): ?>
                      <?php foreach ($products as $prod): ?>
                        <?php $pPrice = $prod->default_purchase_price ?? ($prod->purchase_price ?? 0); ?>
                        <option value="<?php echo (int) $prod->id; ?>"
                                data-price="<?php echo html_escape($pPrice); ?>"
                                data-unit="<?php echo (int) $prod->unit_id; ?>">
                          <?php echo html_escape($prod->product_name); ?>
                        </option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </td>
                <td>
                  <select name="unit_id[]" class="form-select unit-select" required>
                    <option value="">Select Unit</option>
                    <?php if (!empty($units)): ?>
                      <?php foreach ($units as $u): ?>
                        <option value="<?php echo (int) $u->id; ?>"><?php echo html_escape($u->unit_name); ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </td>
                <td>
                  <input type="text" name="bags[]" class="form-control text-end bags" placeholder="0" value="">
                </td>
                <td>
                  <input type="text" name="price_per_bag[]" class="form-control text-end price" placeholder="0.00" value="">
                </td>
                <td>
                  <input type="text" class="form-control text-end row-total" value="" placeholder="0.00" readonly>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-light border btn-sm text-danger remove-row" title="Remove">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <button type="button" class="btn btn-light border btn-sm" id="addRow">
          <i class="bi bi-plus-lg"></i> Add More Product
        </button>

        <hr class="my-4">

        <!-- Costs & Payment -->
        <div class="row g-3">
          <div class="col-md-3 field">
            <label class="form-label" for="transport_cost">Transport Cost</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" class="form-control" name="transport_cost" id="transport_cost" placeholder="0.00" value="">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="labor_cost">Labor Cost</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" class="form-control" name="labor_cost" id="labor_cost" placeholder="0.00" value="">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="adjustment">Adjustment (+/-)</label>
            <div class="input-group">
              <select id="adjustment_type" class="form-select" style="max-width:82px;">
                <option value="-" selected>-</option>
                <option value="+">+</option>
              </select>
              <input type="text" class="form-control" name="adjustment" id="adjustment" placeholder="0.00" value="">
            </div>
          </div>

          <div class="col-md-3 field">
            <label class="form-label" for="paid_amount">Paid Amount</label>
            <div class="input-group">
              <span class="input-group-text">&#2547;</span>
              <input type="text" class="form-control" name="paid_amount" id="paid_amount" placeholder="0.00" value="">
            </div>
          </div>

          <div class="col-md-6 field" id="payment_method_container" style="display: none;">
            <label class="form-label" for="payment_coa_id"><span class="req">*</span>Payment Account</label>
            <select class="form-select select2" name="payment_coa_id" id="payment_coa_id" data-placeholder="Select cash or bank account">
              <option value=""></option>
              <?php if (!empty($cash_bank_accounts)): ?>
                <?php foreach ($cash_bank_accounts as $acc): ?>
                  <option value="<?php echo (int) $acc->id; ?>">
                    <?php echo html_escape(($acc->account_code ? $acc->account_code . ' - ' : '') . $acc->account_name); ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="col-md-12 field">
            <label class="form-label" for="narration">Note</label>
            <textarea class="form-control" name="narration" id="narration" rows="2" placeholder="Optional note"></textarea>
          </div>
        </div>

        <!-- Summary -->
        <div class="border rounded-3 p-3 bg-light mt-4">
          <div class="row g-2 align-items-center small">
            <div class="col-sm-3">
              <div class="text-muted">Total Bags</div>
              <div class="fw-bold fs-6"><span id="lbl_total_bags">0</span></div>
              <input type="hidden" name="total_bags" id="total_bags" value="">
            </div>
            <div class="col-sm-3 text-sm-center">
              <div class="text-muted">Sub Total</div>
              <div class="fw-bold fs-6">&#2547; <span id="lbl_sub_total">0.00</span></div>
              <input type="hidden" name="sub_total_amount" id="sub_total_amount" value="">
            </div>
            <div class="col-sm-3 text-sm-center">
              <div class="text-muted">Grand Total</div>
              <div class="fw-bold fs-6">&#2547; <span id="lbl_grand_total">0.00</span></div>
            </div>
            <div class="col-sm-3 text-sm-end">
              <div class="text-muted">Due Amount</div>
              <div class="fw-bold fs-6 text-danger">&#2547; <span id="lbl_due_amount">0.00</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a href="<?php echo base_url('purchase'); ?>" class="btn btn-light border">Cancel</a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2"></i> Save Purchase
      </button>
    </div>
  </form>
</div>

<!-- AJAX Supplier Modal -->
<div class="modal fade" id="supplierModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Supplier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="ajaxSupplierForm">
          <div class="mb-3 field">
            <label class="form-label" for="modal_sup_name"><span class="req">*</span>Supplier Name</label>
            <input type="text" id="modal_sup_name" class="form-control" required>
          </div>
          <div class="mb-3 field">
            <label class="form-label" for="modal_sup_mobile"><span class="req">*</span>Phone</label>
            <input type="text" id="modal_sup_mobile" class="form-control" required>
          </div>
          <div class="mb-0 field">
            <label class="form-label" for="modal_sup_address">Address</label>
            <textarea id="modal_sup_address" class="form-control" rows="2"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
        <button type="button" id="saveSupplierAjaxBtn" class="btn btn-primary">
          <i class="bi bi-check2"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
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
$('#supplier_select').on('change', function() {
  var $opt = $(this).find(':selected');
  if (!$opt.val()) {
    $('#supplier_due_input').val('0.00');
    return;
  }
  var dueVal = parseFloat($opt.attr('data-due') || $opt.data('due') || 0) || 0;
  $('#supplier_due_input').val(formatMoney(dueVal));
});
  initSelectClean($('#warehouse_id, #supplier_select, #payment_coa_id, .product-select'));

  if ($.fn.datepicker && $.fn.datepicker.dates) {
    $('.datepicker').datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true
    });
  } else if ($.datepicker) {
    $('#purchase_date').datepicker({
      dateFormat: 'dd-mm-yy',
      changeMonth: true,
      changeYear: true,
      yearRange: '1900:2100'
    });
  }

  function formatMoney(val) {
    if (val === '' || val === null || val === undefined || isNaN(parseFloat(val))) return '0.00';
    return (Math.round(parseFloat(val) * 100) / 100).toFixed(2);
  }

  function formatQty(val) {
    if (val === '' || val === null || val === undefined || isNaN(parseFloat(val))) return '0';
    var num = parseFloat(val);
    return Number.isInteger(num) ? String(num) : String(Math.round(num * 100) / 100);
  }

  function formatCleanRaw(val) {
    if (val === '' || val === null || val === undefined || isNaN(parseFloat(val))) return '';
    var num = parseFloat(val);
    return Number.isInteger(num) ? String(num) : String(Math.round(num * 100) / 100);
  }

  $('#transport_type').on('change', function() {
    if ($(this).val() === 'Self') {
      $('#truck_field_container').hide();
      $('#truck_no').val('');
    } else {
      $('#truck_field_container').show();
    }
  });

  function parseAdjustmentValue(rawVal) {
    var trimmed = (rawVal || '').toString().replace(/^[+-]\s*/, '').trim();
    if (!trimmed) return 0;
    var num = parseFloat(trimmed);
    if (isNaN(num) || num === 0) return 0;
    return ($('#adjustment_type').val() === '+') ? Math.abs(num) : -Math.abs(num);
  }

  $('#purchaseForm').on('submit', function() {
    var rawAdj = ($('#adjustment').val() || '').toString().trim();
    var signedAdj = parseAdjustmentValue(rawAdj);
    $('#adjustment').val((rawAdj !== '' && signedAdj !== 0) ? formatCleanRaw(signedAdj) : '');
  });

  function calculateTotal() {
    var subTotal = 0;
    var totalBags = 0;

    $('#product_rows tr').each(function() {
      var bagsRaw = $(this).find('.bags').val();
      var priceRaw = $(this).find('.price').val();
      var bags = parseFloat(bagsRaw) || 0;
      var price = parseFloat(priceRaw) || 0;

      if ((bagsRaw !== '' && !isNaN(parseFloat(bagsRaw))) || (priceRaw !== '' && !isNaN(parseFloat(priceRaw)))) {
        var rowTotal = bags * price;
        $(this).find('.row-total').val(rowTotal > 0 ? formatCleanRaw(rowTotal) : '');
        subTotal += rowTotal;
        totalBags += bags;
      } else {
        $(this).find('.row-total').val('');
      }
    });

    var adjustment = parseAdjustmentValue($('#adjustment').val());
    var paidAmount = parseFloat($('#paid_amount').val()) || 0;
    var grandTotal = subTotal + adjustment;
    var dueAmount = grandTotal - paidAmount;

    $('#lbl_total_bags').text(formatQty(totalBags));
    $('#total_bags').val(totalBags > 0 ? formatCleanRaw(totalBags) : '');

    $('#lbl_sub_total').text(formatMoney(subTotal));
    $('#sub_total_amount').val(subTotal > 0 ? formatCleanRaw(subTotal) : '');

    $('#lbl_grand_total').text(formatMoney(grandTotal));
    $('#lbl_due_amount').text(formatMoney(dueAmount));
  }

 $(document).on('change', '.product-select', function() {
  var selectedOption = $(this).find(':selected');
  var unitId = selectedOption.attr('data-unit') || selectedOption.data('unit') || '';
  var price  = selectedOption.attr('data-price') || selectedOption.data('price') || '';
  var row    = $(this).closest('tr');
  var $unit  = row.find('.unit-select');

  if (unitId && String(unitId) !== '0') {
    var valStr = String(unitId).trim();
    if ($unit.find('option[value="' + valStr + '"]').length) {
      $unit.val(valStr).trigger('change');
    }
  }

  if (!row.find('.price').val() && price && parseFloat(price) > 0) {
    row.find('.price').val(formatCleanRaw(price));
  }

  calculateTotal();
});

  $(document).on('input', '.bags, .price, #transport_cost, #labor_cost, #adjustment, #paid_amount', function() {
    calculateTotal();
  });

  $(document).on('change', '#adjustment_type', function() {
    calculateTotal();
  });

  $('#paid_amount').on('input', function() {
    var paid = parseFloat($(this).val()) || 0;
    if (paid > 0) {
      $('#payment_method_container').show();
      $('#payment_coa_id').prop('required', true);
      initSelectClean($('#payment_coa_id'));
    } else {
      $('#payment_method_container').hide();
      $('#payment_coa_id').prop('required', false);
      $('#payment_coa_id').val('').trigger('change');
    }
  });

  $('#addRow').on('click', function() {
    var newRowHtml = `<tr>
      <td>
        <select name="product_id[]" class="form-select product-select" data-placeholder="Select product" required>
          <option value=""></option>
          <?php if (!empty($products)): ?>
            <?php foreach ($products as $prod): ?>
              <?php $pPrice = $prod->default_purchase_price ?? ($prod->purchase_price ?? 0); ?>
              <option value="<?php echo (int) $prod->id; ?>"
                      data-price="<?php echo html_escape($pPrice); ?>"
                      data-unit="<?php echo (int) $prod->unit_id; ?>">
                <?php echo html_escape($prod->product_name); ?>
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </td>
      <td>
        <select name="unit_id[]" class="form-select unit-select" required>
          <option value="">Select Unit</option>
          <?php if (!empty($units)): ?>
            <?php foreach ($units as $u): ?>
              <option value="<?php echo (int) $u->id; ?>"><?php echo html_escape($u->unit_name); ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </td>
      <td>
        <input type="text" name="bags[]" class="form-control text-end bags" placeholder="0" value="">
      </td>
      <td>
        <input type="text" name="price_per_bag[]" class="form-control text-end price" placeholder="0.00" value="">
      </td>
      <td>
        <input type="text" class="form-control text-end row-total" value="" placeholder="0.00" readonly>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-light border btn-sm text-danger remove-row" title="Remove">
          <i class="bi bi-x-lg"></i>
        </button>
      </td>
    </tr>`;

    $('#product_rows').append(newRowHtml);
    initSelectClean($('#product_rows tr:last .product-select'));
    calculateTotal();
  });

  $(document).on('click', '.remove-row', function() {
    if ($('#product_rows tr').length > 1) {
      $(this).closest('tr').remove();
      calculateTotal();
    } else {
      alert('At least one item is required!');
    }
  });

  $('#ajaxSupplierForm').on('submit', function(e) {
    e.preventDefault();
    $('#saveSupplierAjaxBtn').trigger('click');
  });

  $('#saveSupplierAjaxBtn').on('click', function() {
    var name = $('#modal_sup_name').val().trim();
    var contact_no = $('#modal_sup_mobile').val().trim();
    var address = $('#modal_sup_address').val().trim();

    if (!name || !contact_no) {
      alert('Please enter Supplier Name and Phone!');
      return;
    }

    var postData = {
      name: name,
      contact_no: contact_no,
      address: address,
      party_type: 'Supplier'
    };

    <?php if ($this->security->get_csrf_token_name()): ?>
      postData['<?php echo $this->security->get_csrf_token_name(); ?>'] = '<?php echo $this->security->get_csrf_hash(); ?>';
    <?php endif; ?>

    $.ajax({
      url: "<?php echo base_url('purchase/ajax_store_supplier'); ?>",
      type: "POST",
      dataType: "json",
      data: postData,
      success: function(response) {
        if (response.status) {
          var newOption = new Option(response.data.name, response.data.id, true, true);
          $('#supplier_select').append(newOption).trigger('change');
          if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modalEl = document.getElementById('supplierModal');
            var bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            bsModal.hide();
          } else if ($.fn.modal) {
            $('#supplierModal').modal('hide');
          }
          $('#ajaxSupplierForm')[0].reset();
        } else {
          alert('Failed to add supplier: ' + response.message);
        }
      },
      error: function() {
        alert('Server error occurred while adding supplier!');
      }
    });
  });

  calculateTotal();
});
</script>
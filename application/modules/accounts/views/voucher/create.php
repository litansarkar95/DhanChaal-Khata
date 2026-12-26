<div class="mx-auto" style="max-width: 980px;">
    <div class="mb-3">
        <a href="<?php echo base_url('accounts/journal-voucher'); ?>" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left"></i> Journal Voucher List
        </a>
        <h1 class="page-title mb-0 mt-1">Create Journal Voucher</h1>
    </div>

    <?php
    $flash_error = $this->session->flashdata('error');
    $val_errors  = validation_errors('<li>', '</li>');
    if (!empty($flash_error) || !empty($val_errors)):
    ?>
        <div class="form-alert">
            <i class="bi bi-exclamation-octagon-fill"></i>
            <div>
                <strong>Please fix the following:</strong>
                <ul>
                    <?php if (!empty($flash_error)): ?>
                        <li><?php echo $flash_error; ?></li>
                    <?php endif; ?>
                    <?php if (!empty($val_errors)): ?>
                        <?php echo $val_errors; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form action="<?php echo base_url('accounts/journal_voucher/store'); ?>" method="post" id="journalForm">
        <input type="hidden" name="total_debit" id="totalDebit_val">
        <input type="hidden" name="total_credit" id="totalCredit_val">

        <!-- Card 1: Voucher & Payment Details -->
        <div class="card form-card">
            <div class="card-header">
                <span class="ico"><i class="bi bi-receipt-cutoff"></i></span>
                <div>
                    <h2>Journal Voucher</h2>
                    <small>Voucher number, payment method and transaction date</small>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4 field">
                        <label class="form-label" for="voucher_no">Voucher No.</label>
                        <input type="text" class="form-control" name="voucher_no" id="voucher_no" value="<?php echo isset($next_voucher_no) ? $next_voucher_no : '2612001'; ?>" readonly style="background-color:#f0f0f0; font-weight:600;">
                    </div>

                    <div class="col-md-4 field">
                        <label class="form-label" for="payment_method"><span class="req">*</span>Payment Method (Cash / Bank)</label>
                        <select name="payment_method" id="payment_method" class="form-select select2" required>
                            <option value="">-- Select Cash/Bank --</option>
                            <?php foreach ($all_pmethod as $pm): ?>
                                <option value="<?php echo $pm->id; ?>" <?php echo set_select('payment_method', $pm->id); ?>>
                                    <?php echo $pm->account_code . " - " . $pm->account_name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error">Please select a payment method.</div>
                    </div>

                    <div class="col-md-4 field">
                        <label class="form-label" for="voucher_date"><span class="req">*</span>Date</label>
                        <div class="input-group">
                            <input type="text" id="voucher_date" class="form-control datepicker" name="voucher_date" value="<?php echo set_value('voucher_date'); ?>" required readonly style="background:#fff;">
                            <button class="btn btn-icon" type="button" aria-label="Pick date" onclick="$('#voucher_date').datepicker('show');">
                                <i class="bi bi-calendar3"></i>
                            </button>
                        </div>
                        <div class="field-error">Date is required.</div>
                    </div>

                    <div class="col-md-6 field">
                        <label class="form-label" for="voucher_subtype">Voucher Purpose</label>
                        <select name="voucher_subtype" id="voucher_subtype" class="form-select">
                            <option value="General" <?php echo set_select('voucher_subtype', 'General', true); ?>>General</option>
                            <option value="Receipt" <?php echo set_select('voucher_subtype', 'Receipt'); ?>>Receipt</option>
                            <option value="Payment" <?php echo set_select('voucher_subtype', 'Payment'); ?>>Payment</option>
                            <option value="Contra" <?php echo set_select('voucher_subtype', 'Contra'); ?>>Contra</option>
                            <option value="Journal" <?php echo set_select('voucher_subtype', 'Journal'); ?>>Journal</option>
                        </select>
                    </div>

                    <div class="col-md-6 field">
                        <label class="form-label" for="reference_no">Reference No.</label>
                        <input type="text" class="form-control" name="reference_no" id="reference_no" value="<?php echo set_value('reference_no'); ?>" placeholder="Optional reference no.">
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Description -->
        <div class="card form-card">
            <div class="card-header">
                <span class="ico"><i class="bi bi-card-text"></i></span>
                <div>
                    <h2>Description</h2>
                    <small>Transaction notes and narration</small>
                </div>
            </div>
            <div class="card-body">
                <textarea name="description" class="form-control" rows="3" placeholder="Enter transaction details..."><?php echo set_value('description'); ?></textarea>
            </div>
        </div>

        <!-- Card 3: Journal Entries -->
        <div class="card form-card">
            <div class="card-header">
                <span class="ico"><i class="bi bi-journal-check"></i></span>
                <div>
                    <h2>Voucher Entries</h2>
                    <small>Select accounts and enter debit or credit amounts</small>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="entryTable" class="table table-bordered table-hover">
                        <thead>
                            <tr class="success">
                                <th width="45%">Account Name</th>
                                <th width="20%">Debit</th>
                                <th width="20%">Credit</th>
                                <th width="15%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select class="form-select select2 acc_select" name="entries[0][account_id]" required onchange="handleAccountType(this)">
                                        <option value="">Select</option>
                                        <?php foreach ($allAcc as $acc): ?>
                                            <option value="<?php echo $acc->id; ?>" data-type="<?php echo $acc->root_type; ?>">
                                                <?php echo $acc->account_code . " - " . $acc->account_name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="entries[0][debit]" class="debit form-control" value="0" step="0.01" min="0" oninput="calculateTotals()" readonly style="background:#f9f9f9;">
                                </td>
                                <td>
                                    <input type="number" name="entries[0][credit]" class="credit form-control" value="0" step="0.01" min="0" oninput="calculateTotals()" readonly style="background:#f9f9f9;">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm removeRow">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="info">
                                <td class="text-end"><strong>Total:</strong></td>
                                <td><input type="text" id="totalDebit" class="form-control text-end" readonly value="0.00" style="background-color:#f0f0f0; font-weight:bold;"></td>
                                <td><input type="text" id="totalCredit" class="form-control text-end" readonly value="0.00" style="background-color:#f0f0f0; font-weight:bold;"></td>
                                <td class="text-center">
                                    <button type="button" id="addRow" class="btn btn-success btn-sm">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="<?php echo base_url('accounts/journal-voucher'); ?>" class="btn btn-light border">Cancel</a>
            <button type="reset" class="btn btn-warning">Reset</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Save</button>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    $("#voucher_date, #deadline, #date_of_leaving").datepicker({
        dateFormat: 'dd-mm-yy',
        changeYear: true,
        yearRange: "1900:2100"
    });

    if (!$("#voucher_date").val()) {
        var today = $.datepicker.formatDate('dd-mm-yy', new Date());
        $("#voucher_date").val(today);
    }

    if ($.fn.select2) {
        $('.select2').select2({ width: '100%' });
    }
});

function notifyUser(msg, icon = 'info') {
    if (typeof Swal !== "undefined") {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: msg,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    } else if (typeof showNotification === "function") {
        showNotification(msg, icon);
    } else {
        alert(msg);
    }
}

function handleAccountType(select) {
    const row = $(select).closest('tr');
    const type = $(select).find(':selected').data('type');
    const debit = row.find('.debit');
    const credit = row.find('.credit');

    debit.prop('readonly', true).css('background', '#f9f9f9').val(0);
    credit.prop('readonly', true).css('background', '#f9f9f9').val(0);
    row.find('.help-text').remove();

    if (type === 'Income') {
        credit.prop('readonly', false).css('background', '#fff');
    } else if (type === 'Expense') {
        debit.prop('readonly', false).css('background', '#fff');
    } else if (type === 'Assets' || type === 'Liabilities' || type === 'Equity') {
        row.find('td:first').append(`
            <div class="help-text" style="margin-top:10px; display: flex; gap: 10px;">
                <button type="button" class="btn btn-sm btn-receive" style="border: 2px solid #17a2b8; background: #e1f5f7; color: #17a2b8; font-weight: bold; padding: 5px 15px; border-radius: 20px;" onclick="setLoanMode(this, 'received')">
                    <i class="bi bi-arrow-down"></i> Receive Loan
                </button>
                <button type="button" class="btn btn-sm btn-pay" style="border: 2px solid #ffc107; background: #fff9e6; color: #856404; font-weight: bold; padding: 5px 15px; border-radius: 20px;" onclick="setLoanMode(this, 'paid')">
                    <i class="bi bi-clock-history"></i> Pay Installment
                </button>
            </div>
        `);
    }
    calculateTotals();
}

function setLoanMode(btn, mode) {
    const row = $(btn).closest('tr');
    const debit = row.find('.debit');
    const credit = row.find('.credit');

    debit.prop('readonly', true).css('background', '#f9f9f9').val(0);
    credit.prop('readonly', true).css('background', '#f9f9f9').val(0);

    if (mode === 'received') {
        credit.prop('readonly', false).css('background', '#fff').focus();
        notifyUser("লোনের পরিমাণ এখন Credit ঘরে লিখুন।", 'info');
    } else {
        debit.prop('readonly', false).css('background', '#fff').focus();
        notifyUser("কিস্তির পরিমাণ এখন Debit ঘরে লিখুন।", 'info');
    }
    calculateTotals();
}

function calculateTotals() {
    let totalD = 0;
    let totalC = 0;

    $('.debit').each(function() {
        totalD += parseFloat($(this).val()) || 0;
    });
    $('.credit').each(function() {
        totalC += parseFloat($(this).val()) || 0;
    });

    $('#totalDebit').val(totalD.toFixed(2));
    $('#totalCredit').val(totalC.toFixed(2));
    $('#totalDebit_val').val(totalD.toFixed(2));
    $('#totalCredit_val').val(totalC.toFixed(2));
}

$('#addRow').click(function() {
    const rowCount = $('#entryTable tbody tr').length;
    const newRow = `
        <tr>
            <td>
                <select class="form-select select2 acc_select" name="entries[${rowCount}][account_id]" required onchange="handleAccountType(this)">
                    <option value="">Select</option>
                    <?php foreach ($allAcc as $acc): ?>
                        <option value="<?php echo $acc->id; ?>" data-type="<?php echo $acc->root_type; ?>">
                            <?php echo $acc->account_code . " - " . $acc->account_name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" name="entries[${rowCount}][debit]" class="debit form-control" value="0" step="0.01" min="0" oninput="calculateTotals()">
            </td>
            <td>
                <input type="number" name="entries[${rowCount}][credit]" class="credit form-control" value="0" step="0.01" min="0" oninput="calculateTotals()">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm removeRow">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        </tr>
    `;
    $('#entryTable tbody').append(newRow);
    if ($.fn.select2) {
        $('.select2').select2({ width: '100%' });
    }
});

$(document).on('click', '.removeRow', function() {
    if ($('#entryTable tbody tr').length > 1) {
        $(this).closest('tr').remove();
        calculateTotals();
    }
});

$('#journalForm').on('submit', function(e) {
    calculateTotals();
    const pmVal = $('#payment_method').val();
    if (!pmVal) {
        notifyUser("Payment Method (Cash / Bank) অবশ্যই সিলেক্ট করতে হবে।", 'warning');
        $('#payment_method').focus();
        e.preventDefault();
        return false;
    }

    const tDebit = parseFloat($('#totalDebit_val').val());
    const tCredit = parseFloat($('#totalCredit_val').val());
    if (tDebit <= 0 && tCredit <= 0) {
        notifyUser("Please enter at least one amount.", 'warning');
        e.preventDefault();
        return false;
    }
});
</script>

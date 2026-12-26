<div class="mx-auto" style="max-width: 980px;">
    <div class="mb-3">
        <a href="<?php echo base_url('accounts/journal_voucher'); ?>" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left"></i> Journal Voucher List
        </a>
        <h1 class="page-title mb-0 mt-1">Edit Journal Voucher</h1>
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

    <?php
    $voucherIdVal   = (int) ($voucher->id ?? 0);
    $voucherNoVal   = (string) set_value('voucher_no', $voucher->voucher_no ?? '');
    $selSubtype     = (string) set_value('voucher_subtype', $voucher->voucher_subtype ?? 'General');
    $refNoVal       = (string) set_value('reference_no', $voucher->reference_no ?? '');
    $descVal        = (string) set_value('description', $voucher->description ?? '');
    $voucherDateVal = (string) set_value(
        'voucher_date',
        !empty($voucher->voucher_date)
            ? (is_numeric($voucher->voucher_date) ? date('d-m-Y', (int) $voucher->voucher_date) : date('d-m-Y', strtotime($voucher->voucher_date)))
            : date('d-m-Y')
    );
    ?>

    <form action="<?php echo base_url('accounts/journal_voucher/update/' . $voucherIdVal); ?>" method="post" id="journalForm">
        <?php if ($this->security->get_csrf_token_name()): ?>
            <input type="hidden"
                   name="<?php echo $this->security->get_csrf_token_name(); ?>"
                   value="<?php echo $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>
        <input type="hidden" name="journal_id" value="<?php echo $voucherIdVal; ?>">
        <input type="hidden" name="total_debit" id="totalDebit_val" value="<?php echo number_format((float) ($voucher->total_debit ?? 0), 2, '.', ''); ?>">
        <input type="hidden" name="total_credit" id="totalCredit_val" value="<?php echo number_format((float) ($voucher->total_credit ?? 0), 2, '.', ''); ?>">

        <!-- Card 1: Voucher Details -->
        <div class="card form-card">
            <div class="card-header">
                <span class="ico"><i class="bi bi-receipt-cutoff"></i></span>
                <div>
                    <h2>Journal Voucher</h2>
                    <small>Voucher number, purpose and transaction date</small>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 field">
                        <label class="form-label" for="voucher_no">Voucher No.</label>
                        <input type="text" class="form-control" name="voucher_no" id="voucher_no" value="<?php echo htmlspecialchars($voucherNoVal, ENT_QUOTES, 'UTF-8'); ?>" readonly style="background-color:#f0f0f0; font-weight:600;">
                    </div>

                    <div class="col-md-6 field">
                        <label class="form-label" for="voucher_date"><span class="req">*</span>Date</label>
                        <div class="input-group">
                            <input type="text" id="voucher_date" class="form-control datepicker" name="voucher_date" value="<?php echo htmlspecialchars($voucherDateVal, ENT_QUOTES, 'UTF-8'); ?>" required readonly style="background:#fff;">
                            <button class="btn btn-icon" type="button" aria-label="Pick date" onclick="$('#voucher_date').datepicker('show');">
                                <i class="bi bi-calendar3"></i>
                            </button>
                        </div>
                        <div class="field-error">Date is required.</div>
                    </div>

                    <div class="col-md-6 field">
                        <label class="form-label" for="voucher_subtype">Voucher Purpose</label>
                        <select name="voucher_subtype" id="voucher_subtype" class="form-select">
                            <option value="General" <?php echo ($selSubtype === 'General') ? 'selected' : ''; ?>>General</option>
                            <option value="Receipt" <?php echo ($selSubtype === 'Receipt') ? 'selected' : ''; ?>>Receipt</option>
                            <option value="Payment" <?php echo ($selSubtype === 'Payment') ? 'selected' : ''; ?>>Payment</option>
                            <option value="Contra" <?php echo ($selSubtype === 'Contra') ? 'selected' : ''; ?>>Contra</option>
                            <option value="Journal" <?php echo ($selSubtype === 'Journal') ? 'selected' : ''; ?>>Journal</option>
                            <option value="Opening" <?php echo ($selSubtype === 'Opening') ? 'selected' : ''; ?>>Opening</option>
                        </select>
                    </div>

                    <div class="col-md-6 field">
                        <label class="form-label" for="reference_no">Reference No.</label>
                        <input type="text" class="form-control" name="reference_no" id="reference_no" value="<?php echo htmlspecialchars($refNoVal, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Optional reference no.">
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
                <textarea name="description" class="form-control" rows="3" placeholder="Enter transaction details..."><?php echo htmlspecialchars($descVal, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>

        <!-- Card 3: Journal Entries -->
        <div class="card form-card">
            <div class="card-header">
                <span class="ico"><i class="bi bi-journal-check"></i></span>
                <div>
                    <h2>Voucher Entries</h2>
                    <small>Edit debit and credit rows in the table</small>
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
                            <?php
                            $rowsToRender = [];
                            if (!empty($details)) {
                                foreach ($details as $d) {
                                    $rowsToRender[] = [
                                        'account_id' => (int) ($d->coa_id ?? 0),
                                        'debit'      => (float) ($d->debit ?? 0),
                                        'credit'     => (float) ($d->credit ?? 0),
                                    ];
                                }
                            }
                            if (empty($rowsToRender)) {
                                $rowsToRender[] = ['account_id' => 0, 'debit' => 0, 'credit' => 0];
                            }
                            ?>
                            <?php foreach ($rowsToRender as $idx => $r): ?>
                                <tr>
                                    <td>
                                        <select class="form-select select2 acc_select" name="entries[<?php echo $idx; ?>][account_id]" required onchange="handleAccountType(this)">
                                            <option value="">Select</option>
                                            <?php foreach ($allAcc as $acc): ?>
                                                <option value="<?php echo $acc->id; ?>" data-type="<?php echo $acc->root_type; ?>" <?php echo ((int) $r['account_id'] === (int) $acc->id) ? 'selected' : ''; ?>>
                                                    <?php echo $acc->account_code . " - " . $acc->account_name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="entries[<?php echo $idx; ?>][debit]" class="debit form-control" value="<?php echo number_format((float) $r['debit'], 2, '.', ''); ?>" step="0.01" min="0" oninput="calculateTotals()">
                                    </td>
                                    <td>
                                        <input type="number" name="entries[<?php echo $idx; ?>][credit]" class="credit form-control" value="<?php echo number_format((float) $r['credit'], 2, '.', ''); ?>" step="0.01" min="0" oninput="calculateTotals()">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removeRow">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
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
            <a href="<?php echo base_url('accounts/journal_voucher'); ?>" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Update</button>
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

    calculateTotals();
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

    debit.prop('readonly', false).css('background', '#fff');
    credit.prop('readonly', false).css('background', '#fff');
    row.find('.help-text').remove();

    if (type === 'Assets' || type === 'Liabilities' || type === 'Equity') {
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
    const tDebit = parseFloat($('#totalDebit_val').val());
    const tCredit = parseFloat($('#totalCredit_val').val());
    if (tDebit <= 0 || tCredit <= 0) {
        notifyUser("Debit এবং Credit উভয় পাশে পরিমাণ দিন।", 'warning');
        e.preventDefault();
        return false;
    }
    if (Math.abs(tDebit - tCredit) >= 0.01) {
        notifyUser("Total Debit এবং Total Credit সমান হতে হবে।", 'warning');
        e.preventDefault();
        return false;
    }
});
</script>

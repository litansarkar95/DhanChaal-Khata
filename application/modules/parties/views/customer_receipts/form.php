<?php
$is_edit = isset($receipt) && !empty($receipt);
$action_url = $is_edit
    ? site_url('parties/customer_receipts/update/' . (int) $receipt->id)
    : site_url('parties/customer_receipts/store');

$page_heading = $is_edit ? 'Edit Customer Received' : 'Create Customer Received';
$page_subtext = $is_edit
    ? 'Update Customer Received details & ledger sync'
    : 'Add a Customer Received';

$rawDate = $is_edit ? trim((string) ($receipt->receipt_date ?? '')) : '';
$hasValidDate = ($rawDate !== '' && $rawDate !== '0000-00-00' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate));
$defaultDateDmy = $hasValidDate ? date('d-m-Y', strtotime($rawDate)) : date('d-m-Y');
$dateVal = set_value('receipt_date', $defaultDateDmy);

$rtype = set_value('receipt_type', $is_edit ? ($receipt->receipt_type ?? 'Due') : 'Due');
$cid   = (int) set_value('customer_id', $is_edit ? ($receipt->customer_id ?? 0) : 0);
$selectedAccountId = (string) set_value('receive_account_id', $is_edit ? ($receipt->receive_account_id ?? '') : '');
$amountVal = set_value('amount', $is_edit ? (string) ($receipt->amount ?? '') : '');
$narrationVal = set_value('narration', $is_edit ? (string) ($receipt->narration ?? '') : '');
?>

<div class="mx-auto">
    <form method="post" action="<?= html_escape($action_url); ?>">
        <?php if ($this->security->get_csrf_token_name()): ?>
            <input type="hidden"
                   name="<?= html_escape($this->security->get_csrf_token_name()); ?>"
                   value="<?= html_escape($this->security->get_csrf_hash()); ?>">
        <?php endif; ?>

        <div class="card form-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="ico d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-people"></i>
                    </span>
                    <div>
                        <h2 class="mb-0"><?= html_escape($page_heading); ?></h2>
                        <small class="text-muted"><?= html_escape($page_subtext); ?></small>
                    </div>
                </div>

                <a href="<?= site_url('parties/customer_receipts'); ?>" class="btn btn-sm btn-success">
                    <i class="bi bi-list-ul"></i> Customer Received List
                </a>
            </div>

            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors(); ?>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4 field">
                        <label class="form-label" for="receipt_no">Invoice No <span class="req">*</span></label>
                        <input type="text"
                               name="receipt_no"
                               id="receipt_no"
                               class="form-control"
                               readonly
                               value="<?= html_escape($is_edit ? $receipt->receipt_no : ($receipt_no ?? '')); ?>">
                        <div class="field-error"><?= form_error('receipt_no', '', ''); ?></div>
                    </div>

                    <?php $err_date = form_error('receipt_date', '', ''); ?>
                    <div class="col-md-4 field <?= $err_date ? 'has-error' : ''; ?>">
                        <label class="form-label" for="receipt_date">Date <span class="req">*</span></label>
                        <div class="input-group">
                            <input type="text"
                                   class="form-control datepicker"
                                   name="receipt_date"
                                   id="receipt_date"
                                   value="<?= html_escape($dateVal); ?>"
                                   placeholder="dd-mm-yyyy"
                                   autocomplete="off"
                                   required>
                            <button class="btn btn-icon" type="button" aria-label="Open calendar">
                                <i class="bi bi-calendar3"></i>
                            </button>
                        </div>
                        <div class="field-error"><?= $err_date ?: 'Date is required.'; ?></div>
                    </div>

                    <?php $err_type = form_error('receipt_type', '', ''); ?>
                    <div class="col-md-4 field <?= $err_type ? 'has-error' : ''; ?>">
                        <label class="form-label" for="receipt_type">Receipt Type <span class="req">*</span></label>
                        <select class="form-select" name="receipt_type" id="receipt_type" required>
                            <option value="Due" <?= $rtype === 'Due' ? 'selected' : ''; ?>>Due (বকেয়া আদায়)</option>
                            <option value="Advance" <?= $rtype === 'Advance' ? 'selected' : ''; ?>>Advance (অগ্রিম গ্রহণ)</option>
                        </select>
                        <div class="field-error"><?= $err_type ?: 'Receipt type is required.'; ?></div>
                    </div>

                    <?php $err_customer = form_error('customer_id', '', ''); ?>
                    <div class="col-md-6 field <?= $err_customer ? 'has-error' : ''; ?>">
                        <label class="form-label" for="customer_id">Customer <span class="req">*</span></label>
                        <select class="form-select" name="customer_id" id="customer_id" required data-placeholder="Select and start typing" data-search="1">
                            <option value="">-- Select Customer --</option>
                            <?php foreach ($customers as $cus): ?>
                                <?php $cusId = (int) $cus->id; ?>
                                <option value="<?= $cusId; ?>" <?= $cid === $cusId ? 'selected' : ''; ?>>
                                    <?= html_escape($cus->party_name); ?> (<?= html_escape($cus->phone); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error"><?= $err_customer ?: 'Customer is required.'; ?></div>
                    </div>

                    <?php $err_receive_account = form_error('receive_account_id', '', ''); ?>
                    <div class="col-md-6 field <?= $err_receive_account ? 'has-error' : ''; ?>">
                        <label for="receive_account_id" class="form-label">
                            Receive Account <span class="req">*</span>
                        </label>
                        <select name="receive_account_id" id="receive_account_id" class="form-select" required>
                            <option value="">-- Select Account --</option>
                            <?php foreach ($accounts as $acc): ?>
                                <?php $accIdStr = (string) $acc->id; ?>
                                <option value="<?= (int) $acc->id; ?>"
                                    <?= set_select('receive_account_id', $accIdStr, ($accIdStr === $selectedAccountId)); ?>>
                                    <?= html_escape($acc->account_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error"><?= $err_receive_account ?: 'Receive account is required.'; ?></div>
                    </div>

                    <?php if ($is_edit && isset($receipt->is_active)): ?>
                        <div class="col-md-6 field">
                            <label class="form-label" for="is_active">Status <span class="req">*</span></label>
                            <?php $statusVal = (string) set_value('is_active', (string) $receipt->is_active); ?>
                            <select class="form-select" name="is_active" id="is_active">
                                <option value="1" <?= $statusVal === '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?= $statusVal === '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    <?php endif; ?>

                    <?php $err_amount = form_error('amount', '', ''); ?>
                    <div class="col-md-6 field <?= $err_amount ? 'has-error' : ''; ?>">
                        <label class="form-label" for="amount">Amount <span class="req">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">৳</span>
                            <input type="number"
                                   min="0.01"
                                   step="any"
                                   class="form-control"
                                   name="amount"
                                   id="amount"
                                   value="<?= html_escape($amountVal); ?>"
                                   placeholder="0.00"
                                   required>
                        </div>
                        <div class="field-error"><?= $err_amount ?: 'Amount is required.'; ?></div>
                    </div>

                    <div class="col-md-12 field">
                        <label class="form-label" for="narration">Narration / Note</label>
                        <textarea class="form-control"
                                  name="narration"
                                  id="narration"
                                  rows="3"
                                  placeholder="Add note / narration"><?= html_escape($narrationVal); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('parties/customer_receipts'); ?>" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save'; ?>
                </button>
            </div>
        </div>
    </form>
</div>
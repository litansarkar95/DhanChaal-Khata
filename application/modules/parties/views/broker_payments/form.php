<?php
$is_edit = isset($payment) && !empty($payment);
$action_url = $is_edit
    ? site_url('parties/broker_payments/update/' . (int) $payment->id)
    : site_url('parties/broker_payments/store');

$page_heading = $is_edit ? 'Edit Broker Payment' : 'Create Broker Payment';
$page_subtext = $is_edit
    ? 'Update Broker Payment details & ledger sync'
    : 'Add a Broker Payment';

$rawDate = $is_edit ? trim((string) ($payment->payment_date ?? '')) : '';
$hasValidDate = ($rawDate !== '' && $rawDate !== '0000-00-00' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate));
$defaultDateDmy = $hasValidDate ? date('d-m-Y', strtotime($rawDate)) : date('d-m-Y');
$dateVal = set_value('payment_date', $defaultDateDmy);

$ptype = set_value('payment_type', $is_edit ? ($payment->payment_type ?? 'Due') : 'Due');
$bid   = (int) set_value('broker_id', $is_edit ? ($payment->broker_id ?? 0) : 0);
$selectedAccountId = (string) set_value('pay_account_id', $is_edit ? ($payment->pay_account_id ?? '') : '');
$amountVal = set_value('amount', $is_edit ? (string) ($payment->amount ?? '') : '');
$narrationVal = set_value('narration', $is_edit ? (string) ($payment->narration ?? '') : '');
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

                <a href="<?= site_url('parties/broker_payments'); ?>" class="btn btn-sm btn-success">
                    <i class="bi bi-list-ul"></i> Broker Payment List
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
                        <label class="form-label" for="payment_no">Voucher No <span class="req">*</span></label>
                        <input type="text"
                               name="payment_no"
                               id="payment_no"
                               class="form-control"
                               readonly
                               value="<?= html_escape($is_edit ? $payment->payment_no : ($payment_no ?? '')); ?>">
                        <div class="field-error"><?= form_error('payment_no', '', ''); ?></div>
                    </div>

                    <?php $err_date = form_error('payment_date', '', ''); ?>
                    <div class="col-md-4 field <?= $err_date ? 'has-error' : ''; ?>">
                        <label class="form-label" for="payment_date">Date <span class="req">*</span></label>
                        <div class="input-group">
                            <input type="text"
                                   class="form-control datepicker"
                                   name="payment_date"
                                   id="payment_date"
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

                    <?php $err_type = form_error('payment_type', '', ''); ?>
                    <div class="col-md-4 field <?= $err_type ? 'has-error' : ''; ?>">
                        <label class="form-label" for="payment_type">Payment Type <span class="req">*</span></label>
                        <select class="form-select" name="payment_type" id="payment_type" required>
                            <option value="Due" <?= $ptype === 'Due' ? 'selected' : ''; ?>>Due (বকেয়া পরিশোধ)</option>
                            <option value="Advance" <?= $ptype === 'Advance' ? 'selected' : ''; ?>>Advance (অগ্রিম প্রদান)</option>
                        </select>
                        <div class="field-error"><?= $err_type ?: 'Payment type is required.'; ?></div>
                    </div>

                    <?php $err_broker = form_error('broker_id', '', ''); ?>
                    <div class="col-md-6 field <?= $err_broker ? 'has-error' : ''; ?>">
                        <label class="form-label" for="broker_id">Broker <span class="req">*</span></label>
                        <select class="form-select" name="broker_id" id="broker_id" required data-placeholder="Select and start typing" data-search="1">
                            <option value="">-- Select Broker --</option>
                            <?php foreach ($brokers as $brk): ?>
                                <?php $brkId = (int) $brk->id; ?>
                                <option value="<?= $brkId; ?>" <?= $bid === $brkId ? 'selected' : ''; ?>>
                                    <?= html_escape($brk->party_name); ?> (<?= html_escape($brk->phone); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error"><?= $err_broker ?: 'Broker is required.'; ?></div>
                    </div>

                    <?php $err_pay_account = form_error('pay_account_id', '', ''); ?>
                    <div class="col-md-6 field <?= $err_pay_account ? 'has-error' : ''; ?>">
                        <label for="pay_account_id" class="form-label">
                            Pay From Account <span class="req">*</span>
                        </label>
                        <select name="pay_account_id" id="pay_account_id" class="form-select" required>
                            <option value="">-- Select Account --</option>
                            <?php foreach ($accounts as $acc): ?>
                                <?php $accIdStr = (string) $acc->id; ?>
                                <option value="<?= (int) $acc->id; ?>"
                                    <?= set_select('pay_account_id', $accIdStr, ($accIdStr === $selectedAccountId)); ?>>
                                    <?= html_escape($acc->account_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="field-error"><?= $err_pay_account ?: 'Payment account is required.'; ?></div>
                    </div>

                    <?php if ($is_edit && isset($payment->is_active)): ?>
                        <div class="col-md-6 field">
                            <label class="form-label" for="is_active">Status <span class="req">*</span></label>
                            <?php $statusVal = (string) set_value('is_active', (string) $payment->is_active); ?>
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
                <a href="<?= site_url('parties/broker_payments'); ?>" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2"></i> <?= $is_edit ? 'Update' : 'Save'; ?>
                </button>
            </div>
        </div>
    </form>
</div>
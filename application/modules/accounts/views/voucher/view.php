<?php
$voucherIdVal   = (int) ($voucher->id ?? 0);
$voucherNoVal   = (string) ($voucher->voucher_no ?? '');
$voucherDateVal = !empty($voucher->voucher_date)
    ? (is_numeric($voucher->voucher_date) ? date('d-m-Y', (int) $voucher->voucher_date) : date('d-m-Y', strtotime($voucher->voucher_date)))
    : '-';
$descVal        = (string) ($voucher->description ?? '');
$totalDebitVal  = (float) ($voucher->total_debit ?? 0);
$totalCreditVal = (float) ($voucher->total_credit ?? 0);
$isActive       = (int) ($voucher->is_active ?? 1) === 1;
$companyName    = !empty($setting->store_name)
    ? $setting->store_name
    : (!empty($setting->title) ? $setting->title : 'Accounts & Ledger');
?>

<style>
@media print {
    .no-print, .btn, .form-actions {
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
            <a href="<?php echo base_url('accounts/journal-voucher'); ?>" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left"></i> Journal Voucher List
            </a>
            <h1 class="page-title mb-0 mt-1">Journal Voucher #<?php echo htmlspecialchars($voucherNoVal, ENT_QUOTES, 'UTF-8'); ?></h1>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-light border" onclick="window.print();">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="<?php echo base_url('accounts/journal-voucher/edit/' . $voucherIdVal); ?>" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
        </div>
    </div>

    <!-- Card 1: Voucher Details -->
    <div class="card form-card">
        <div class="card-header">
            <span class="ico"><i class="bi bi-receipt-cutoff"></i></span>
            <div>
                <h2><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></h2>
                <small>Journal voucher summary and metadata</small>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="small text-muted">Voucher No.</div>
                    <div class="fw-semibold"><?php echo htmlspecialchars($voucherNoVal, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Date</div>
                    <div class="fw-semibold"><?php echo htmlspecialchars($voucherDateVal, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Status</div>
                    <div>
                        <?php if ($isActive): ?>
                            <span class="badge-soft success">Active</span>
                        <?php else: ?>
                            <span class="badge-soft danger">Inactive</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Voucher ID</div>
                    <div class="fw-semibold">#<?php echo $voucherIdVal; ?></div>
                </div>
                <div class="col-md-12">
                    <div class="small text-muted">Description / Narration</div>
                    <div><?php echo $descVal !== '' ? htmlspecialchars($descVal, ENT_QUOTES, 'UTF-8') : '-'; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Ledger Entries -->
    <div class="card form-card">
        <div class="card-header">
            <span class="ico"><i class="bi bi-journal-text"></i></span>
            <div>
                <h2>Ledger Entries</h2>
                <small>Posted debit and credit lines for this voucher</small>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr class="success">
                            <th width="6%">#</th>
                            <th width="16%">Code</th>
                            <th width="38%">Account Name</th>
                            <th width="20%" class="text-end">Debit</th>
                            <th width="20%" class="text-end">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sumDr = 0.0;
                        $sumCr = 0.0;
                        ?>
                        <?php if (!empty($transactions)): ?>
                            <?php $sl = 1; ?>
                            <?php foreach ($transactions as $tx): ?>
                                <?php
                                $dr = (float) ($tx->debit_amount ?? ($tx->debit ?? 0));
                                $cr = (float) ($tx->credit_amount ?? ($tx->credit ?? 0));
                                $sumDr = round($sumDr + $dr, 2);
                                $sumCr = round($sumCr + $cr, 2);
                                ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo htmlspecialchars((string) ($tx->code ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <div class="fw-medium"><?php echo htmlspecialchars((string) ($tx->coa_name ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                        <?php if (!empty($tx->narration)): ?>
                                            <div class="small text-muted"><?php echo htmlspecialchars((string) $tx->narration, ENT_QUOTES, 'UTF-8'); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?php echo number_format($dr, 2); ?></td>
                                    <td class="text-end"><?php echo number_format($cr, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">No ledger entries found for this voucher.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="info">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td class="text-end"><strong><?php echo number_format($sumDr > 0 ? $sumDr : $totalDebitVal, 2); ?></strong></td>
                            <td class="text-end"><strong><?php echo number_format($sumCr > 0 ? $sumCr : $totalCreditVal, 2); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="form-actions no-print">
        <a href="<?php echo base_url('accounts/journal-voucher'); ?>" class="btn btn-light border">Back to List</a>
        <button type="button" class="btn btn-primary" onclick="window.print();">
            <i class="bi bi-printer"></i> Print Voucher
        </button>
    </div>
</div>

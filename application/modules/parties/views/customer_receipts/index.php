<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="page-title mb-0 mt-1">Customer Receipts</h1>
    <a href="<?= site_url('parties/customer_receipts/create'); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Receipt
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
    <form class="filter-form" method="get" action="<?= site_url('parties/customer_receipts'); ?>">
    <?php
    $todayFormatted = date('d-m-Y');
    $fromVal = !empty($filters['from_date'])
        ? date('d-m-Y', strtotime(to_sql_date($filters['from_date'])))
        : $todayFormatted;
    $toVal = !empty($filters['to_date'])
        ? date('d-m-Y', strtotime(to_sql_date($filters['to_date'])))
        : $todayFormatted;
    ?>

    <div class="ff">
        <label class="form-label" for="fFromDate">From Date</label>
        <input type="text" class="form-control datepicker" id="fFromDate" name="from_date"
               value="<?= html_escape($fromVal); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
    </div>

    <div class="ff">
        <label class="form-label" for="fToDate">To Date</label>
        <input type="text" class="form-control datepicker" id="fToDate" name="to_date"
               value="<?= html_escape($toVal); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
    </div>

    <div class="ff">
        <label class="form-label" for="fReceiptType">Receipt Type</label>
        <select class="form-select" id="fReceiptType" name="receipt_type" data-placeholder="All types" data-clear="1">
            <option value=""></option>
            <option value="Due" <?= (($filters['receipt_type'] ?? '') === 'Due') ? 'selected' : ''; ?>>Due</option>
            <option value="Advance" <?= (($filters['receipt_type'] ?? '') === 'Advance') ? 'selected' : ''; ?>>Advance</option>
        </select>
    </div>

    <div class="ff">
        <label class="form-label" for="fAccount">Receive Account</label>
        <select class="form-select" id="fAccount" name="receive_account_id" data-placeholder="All accounts" data-clear="1">
            <option value=""></option>
            <?php if (!empty($accounts)): ?>
                <?php foreach ($accounts as $acc): ?>
                    <?php $accId = (string) $acc->id; ?>
                    <option value="<?= html_escape($accId); ?>"
                            <?= (($filters['receive_account_id'] ?? '') === $accId) ? 'selected' : ''; ?>>
                        <?= html_escape($acc->account_name); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="ff ff-search">
        <label class="form-label" for="fQuery">Search</label>
        <div class="input-group search-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="fQuery" name="q"
                   value="<?= html_escape($filters['q'] ?? ''); ?>"
                   placeholder="Receipt no, customer or phone" autocomplete="off">
        </div>
    </div>

    <div class="ff-btns">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Search
        </button>
        <a href="<?= site_url('parties/customer_receipts'); ?>" class="btn btn-light border">
            <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
    </div>
</form>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 table-stack">
            <thead>
                <tr>
                    <th style="width:44px">
                        <input type="checkbox" class="form-check-input" id="selectAllReceipts">
                    </th>
                    <th>#</th>
                    <th>Receipt No</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Receive Account</th>
                    <th>Type</th>
                    <th class="text-end">Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($receipts)): ?>
                    <?php $sl = isset($offset) ? (int) $offset + 1 : 1; ?>
                    <?php foreach ($receipts as $row): ?>
                        <?php
                            $id        = (int) $row->id;
                            $rType     = $row->receipt_type ?? 'Due';
                            $typeBadge = ($rType === 'Advance') ? 'info' : 'success';
                            $editUrl   = site_url('parties/customer_receipts/edit/' . $id);
                            $deleteUrl = site_url('parties/customer_receipts/delete/' . $id);
                            $viewUrl   = site_url('parties/customer_receipts/view/' . $id);
                        ?>
                        <tr>
                            <td class="cell-check" data-label="">
                                <input type="checkbox" class="form-check-input row-check" value="<?= $id; ?>">
                            </td>
                            <td data-label="#">
                                <div class="cv"><?= $sl++; ?></div>
                            </td>
                            <td class="cell-title" data-label="Receipt No">
                                <div class="cv">
                                    <div>
                                        <a href="<?= html_escape($editUrl); ?>" class="fw-semibold">
                                            <?= html_escape($row->receipt_no); ?>
                                        </a>
                                    </div>
                                    <?php if (!empty($row->narration)): ?>
                                        <div class="small text-muted"><?= html_escape($row->narration); ?></div>
                                    <?php endif; ?>
                                    <div class="small text-muted row-actions">
                                        <a href="<?= html_escape($editUrl); ?>">Edit</a>
                                        <button type="button"
                                                class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1"
                                                onclick="deleteReceipt('<?= html_escape($deleteUrl, true); ?>');">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <?php
$rawDate = trim((string) ($row->receipt_date ?? ''));
$isValidSqlDate = ($rawDate !== '' && $rawDate !== '0000-00-00' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate));
$displayDate = $isValidSqlDate ? date('d-m-Y', strtotime($rawDate)) : '—';
?>
<td data-label="Date">
    <div class="cv"><?= html_escape($displayDate); ?></div>
</td>
                            <td data-label="Customer">
                                <div class="cv">
                                    <div><?= html_escape($row->customer_name ?: '—'); ?></div>
                                    <?php if (!empty($row->phone)): ?>
                                        <small class="text-muted"><?= html_escape($row->phone); ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td data-label="Receive Account">
                                <div class="cv"><?= html_escape($row->account_name ?: '—'); ?></div>
                            </td>
                            <td data-label="Type">
                                <div class="cv">
                                    <span class="badge-soft <?= html_escape($typeBadge); ?>"><?= html_escape($rType); ?></span>
                                </div>
                            </td>
                            <td data-label="Amount" class="text-end">
                                <div class="cv fw-semibold"><?= number_format((float) $row->amount, 2); ?></div>
                            </td>
                            <td class="cell-action" data-label="Action">
                                <div class="cv">
                                    <div class="dropdown act-dd">
                                        <button type="button"
                                                class="btn btn-light border btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown"
                                                data-bs-popper-config='{"strategy":"fixed"}'
                                                aria-expanded="false">
                                            <i class="bi bi-three-dots"></i> Action
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="<?= html_escape($editUrl); ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit / Update
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item danger"
                                                        onclick="deleteReceipt('<?= html_escape($deleteUrl, true); ?>');">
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
                        <td colspan="9" class="text-center py-4 text-muted">No customer receipt records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="text-muted">
            <?php
                $total = isset($total_rows) ? (int) $total_rows : count($receipts ?? []);
                $start = (!empty($receipts)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
                $end   = (!empty($receipts)) ? ($start + count($receipts) - 1) : 0;
                echo "Show {$start} to {$end} of {$total} entries";
            ?>
        </span>
        <?php
            $pagerHtml = $pagination_links ?? ($links ?? '');
            if (!empty($pagerHtml)):
                echo $pagerHtml;
            endif;
        ?>
    </div>
</div>

<script>
function deleteReceipt(url) {
    if (typeof Swal === "undefined") {
        if (confirm("Delete this customer receipt?")) {
            window.location.href = url;
        }
        return;
    }

    Swal.fire({
        title: "Are you sure?",
        text: "This will also remove its ledger entry and recalculate party balance.",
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
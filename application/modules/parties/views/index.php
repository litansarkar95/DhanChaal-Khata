<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="page-title mb-0 mt-1">Parties List</h1>
    <a href="<?= base_url(); ?>parties/create" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Parties
    </a>
</div>

      <div class="card">
        <div class="card-body border-bottom">
          <form class="filter-form" method="get" action="<?php echo base_url('main/parties'); ?>">
    <div class="ff">
        <label class="form-label" for="fPartyType">Party Type</label>
        <select class="form-select" id="fPartyType" name="party_type" data-placeholder="All types" data-clear="1">
            <option value=""></option>
            <option value="Customer" <?php echo (($filters['party_type'] ?? '') === 'Customer') ? 'selected' : ''; ?>>Customer</option>
            <option value="Supplier" <?php echo (($filters['party_type'] ?? '') === 'Supplier') ? 'selected' : ''; ?>>Supplier</option>
            <option value="Both" <?php echo (($filters['party_type'] ?? '') === 'Both') ? 'selected' : ''; ?>>Both</option>
            <option value="Broker" <?php echo (($filters['party_type'] ?? '') === 'Broker') ? 'selected' : ''; ?>>Broker</option>
        </select>
    </div>

    <div class="ff">
        <label class="form-label" for="fStatus">Status</label>
        <select class="form-select" id="fStatus" name="is_active" data-placeholder="All status" data-clear="1">
            <option value=""></option>
            <option value="1" <?php echo (($filters['is_active'] ?? '') === '1') ? 'selected' : ''; ?>>Active</option>
            <option value="0" <?php echo (($filters['is_active'] ?? '') === '0') ? 'selected' : ''; ?>>Inactive</option>
        </select>
    </div>

    <div class="ff ff-search">
        <label class="form-label" for="fQuery">Search</label>
        <div class="input-group search-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="fQuery" name="q"
                   value="<?php echo html_escape($filters['q'] ?? ''); ?>"
                   placeholder="Party name or phone" autocomplete="off">
        </div>
    </div>

        <div class="ff-btns">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
            <a href="<?= base_url(); ?>parties" class="btn btn-light border">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </div>
    </form>
        </div>

      

      <div class="table-responsive">
    <table class="table mb-0 table-stack">
        <thead>
            <tr>
                <th style="width:44px"><input type="checkbox" class="form-check-input" id="selectAllParties"></th>
                <th>#</th>
                <th>Party Name</th>
                <th>Phone</th>
                <th>Type</th>
                <th>Current Balance</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($allPdt)): ?>
                <?php $sl = isset($offset) ? (int) $offset + 1 : 1; ?>
                <?php foreach ($allPdt as $row): ?>
                    <?php
                        $id = (int) $row->id;
                        $type = $row->party_type ?? 'Customer';
                        switch ($type) {
                            case 'Supplier':
                                $typeClass = 'info';
                                break;
                            case 'Both':
                                $typeClass = 'warning';
                                break;
                            case 'Broker':
                                $typeClass = 'danger';
                                break;
                            case 'Customer':
                            default:
                                $typeClass = 'gray';
                                break;
                        }

                        $isActive = (int) ($row->is_active ?? 0) === 1;
                        $side = $row->current_balance_side ?? 'Receivable';
                        $sideColor = ($side === 'Payable') ? 'text-danger' : 'text-success';

                        $photoUrl = !empty($row->photo)
                            ? base_url('uploads/parties/' . rawurlencode($row->photo))
                            : base_url('img/avatar.svg');
                    ?>
                    <tr>
                        <td class="cell-check" data-label="">
                            <input type="checkbox" class="form-check-input row-check" value="<?php echo $id; ?>">
                        </td>
                        <td data-label="#">
                            <div class="cv">
                                <a href="<?php echo base_url('main/parties/view/' . $id); ?>"><?php echo $sl++; ?></a>
                            </div>
                        </td>
                        <td class="cell-title" data-label="Party Name">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-sm">
                                    <img src="<?php echo base_url(); ?>backend/assets/img/avatar.svg" alt="<?php echo html_escape($row->party_name); ?>">
                                </div>
                                <div>
                                    <a href="<?php echo base_url('main/parties/view/' . $id); ?>">
                                        <?php echo html_escape($row->party_name); ?>
                                    </a>
                                    <?php if (!empty($row->party_code) || !empty($row->business_name)): ?>
                                        <div class="small text-muted">
                                            <?php
                                                $sub = [];
                                                if (!empty($row->party_code)) {
                                                    $sub[] = html_escape($row->party_code);
                                                }
                                                if (!empty($row->business_name)) {
                                                    $sub[] = html_escape($row->business_name);
                                                }
                                                echo implode(' • ', $sub);
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="small text-muted row-actions">
                            <a href="<?php echo base_url('parties/view/' . $id); ?>">View</a>
                            <a href="<?php echo base_url('parties/edit/' . $id); ?>">Edit</a>
                            <button type="button"
                                    class="link-btn text-danger p-0 border-0 bg-transparent align-baseline ms-1"
                                    onclick="deleteParty('<?php echo base_url('parties/delete/' . $id); ?>');">
                                Delete
                            </button>
                        </div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Phone">
                            <div class="cv"><?php echo html_escape($row->phone ?: '—'); ?></div>
                        </td>
                        <td data-label="Type">
                            <div class="cv">
                                <span class="badge-soft <?php echo $typeClass; ?>"><?php echo html_escape($type); ?></span>
                            </div>
                        </td>
                        <td data-label="Current Balance">
                            <div class="cv">
                                <div><?php echo number_format((float) $row->current_balance, 2); ?></div>
                                <small class="<?php echo $sideColor; ?>"><?php echo html_escape($side); ?></small>
                            </div>
                        </td>
                        <td data-label="Status">
                            <div class="cv">
                                <?php if ($isActive): ?>
                                    <span class="badge-soft success">Active</span>
                                <?php else: ?>
                                    <span class="badge-soft danger">Inactive</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="cell-action" data-label="Action">
                            <div class="cv">
                                <div class="dropdown act-dd">
                                    <button type="button" class="btn btn-light border btn-sm dropdown-toggle" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                        <i class="bi bi-three-dots"></i> Action
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><h6 class="dropdown-header">Set status</h6></li>
                                      
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('parties/view/' . $id); ?>"><i class="bi bi-person-circle"></i> Ledger / Details</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('parties/edit/' . $id); ?>"><i class="bi bi-pencil-square"></i> Edit / Update</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                   <button type="button"
        class="dropdown-item danger"
        onclick="deleteParty('<?php echo base_url('parties/delete/' . $id); ?>');">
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
                    <td colspan="8" class="text-center py-4 text-muted">No party records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="text-muted">
        <?php
            $total = isset($total_rows) ? (int) $total_rows : count($allPdt ?? []);
            $start = (!empty($allPdt)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
            $end   = (!empty($allPdt)) ? ($start + count($allPdt) - 1) : 0;
            echo "Show {$start} to {$end} of {$total} entries";
        ?>
    </span>
    <?php if (!empty($pagination_links)): ?>
        <?php echo $pagination_links; ?>
    <?php endif; ?>
</div>


<script>
function deleteParty(url) {
    if (typeof Swal === "undefined") {
        if (confirm("Delete this party?")) {
            window.location.href = url;
        }
        return;
    }

    Swal.fire({
        title: "Are you sure?",
        text: "Delete this party?",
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
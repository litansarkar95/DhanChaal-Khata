<?php
$is_edit = isset($party) && !empty($party);
$action_url = $is_edit
    ? site_url('parties/update/' . (int)$party->id)
    : site_url('parties/store');

?>

<div class="mx-auto" >

        <form method="post" action="<?= $action_url; ?>" enctype="multipart/form-data">
          <?php if ($this->security->get_csrf_token_name()): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <?php endif; ?>

          <div class="card form-card">
            <?php
$page_heading = $is_edit ? 'Edit Party Profile' : 'Create Party Profile';
$page_subtext = $is_edit
    ? 'Update party details, opening balance & status'
    : 'Add a customer, supplier, broker or both with opening ledger';
?>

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

    <a href="<?= site_url('parties'); ?>" class="btn btn-sm btn-success">
        <i class="bi bi-list-ul"></i> Parties List
    </a>
</div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6 field">
                  <label class="form-label" for="party_name">Name<span class="req">*</span></label>
                  <input type="text"  name="party_name" class="form-control" required
                   value="<?= set_value('party_name', $is_edit ? $party->party_name : ''); ?>" >
                  <div class="field-error">Name is required.</div>
                </div>
                <div class="col-md-6 field">
                  <label class="form-label" for="phone">Mobile Number <span class="req">*</span></label>
                  <input type="text" name="phone" class="form-control" required pattern="[0-9+\- ]{6,20}" placeholder="01XXX-XXXXXX"
                   value="<?= set_value('phone', $is_edit ? $party->phone : ''); ?>">
                   <div class="field-error">Mobile Number is required.</div>
                </div>
            
                
                <div class="col-md-6 field">
                  <label class="form-label" for="party_type">Party Type<span class="req">*</span></label>
                  <?php $ptype = set_value('party_type', $is_edit ? $party->party_type : 'Customer'); ?>
                  <select class="form-select" name="party_type" id="party_type" >
                      <option value="Customer" <?= $ptype === 'Customer' ? 'selected' : ''; ?>>Customer</option>
                <option value="Supplier" <?= $ptype === 'Supplier' ? 'selected' : ''; ?>>Supplier</option>
                <option value="Both" <?= $ptype === 'Both' ? 'selected' : ''; ?>>Both (Customer & Supplier)</option>
                <option value="Broker" <?= $ptype === 'Broker' ? 'selected' : ''; ?>>Broker</option>
            
            </select>
                </div>

                <div class="col-md-6 field">
                <label class="form-label" for="is_active">Status<span class="req">*</span></label>
                <?php
                    $defaultActive = $is_edit ? (string) ($party->is_active ?? 1) : '1';
                    $statusVal = (string) set_value('is_active', $defaultActive);
                ?>
                <select class="form-select" name="is_active" id="is_active">
                    <option value="1" <?= $statusVal === '1' ? 'selected' : ''; ?>>Active</option>
                    <option value="0" <?= $statusVal === '0' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

                     <div class="col-md-6 field">
                  <label class="form-label" for="opening_balance">Opening Balance</label>
                  <div class="input-group"><span class="input-group-text">৳</span><input type="number" min="0" step="1" class="form-control" name="opening_balance" id="opening_balance" value="<?= set_value('opening_balance', $is_edit ? $party->opening_balance : ''); ?>" placeholder="0"></div>
                  <div class="field-error">Salary cannot be negative.</div>
                </div>

                 <div class="col-md-6 field">
                  <label class="form-label" for="phone">Opening Side<span class="req">*</span></label>
                   <?php $oside = set_value('opening_balance_side', $is_edit ? $party->opening_balance_side : 'Receivable'); ?>
                 <select name="opening_balance_side" class="form-control">
                <option value="Receivable" <?= $oside === 'Receivable' ? 'selected' : ''; ?>>Receivable (পাওনা)</option>
                <option value="Payable" <?= $oside === 'Payable' ? 'selected' : ''; ?>>Payable (দেনা)</option>
            </select>
                </div>

                        <?php if ($is_edit): ?>
                                    <div class="col-md-6 field">
                                    <label class="form-label" for="phone">Current Balance (Auto Calculated) <span class="req">*</span></label>
                                    <input type="text" readonly  class="form-control" 
                                    value="<?= number_format((float)$party->current_balance, 2) . ' (' . $party->current_balance_side . ')'; ?>">
                                    </div>

                        <?php endif; ?>



                <div class="col-md-12 field">
                  <label class="form-label" for="address">Address</label>
                  <textarea class="form-control" name="address" rows="3" placeholder="Add Address"><?= set_value('address', $is_edit ? $party->address : ''); ?></textarea>
                </div>

              </div>
            </div>
              <div class="form-actions">
            <a href="<?= site_url('parties'); ?>" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i><?= $is_edit ? 'Update Party' : 'Save Party'; ?>   </button>
          </div>
          </div>

       
        

        
        </form>
      </div>
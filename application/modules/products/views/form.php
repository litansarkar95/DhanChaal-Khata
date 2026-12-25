<?php
$isEdit    = !empty($product);
$actionUrl = $isEdit ? base_url('products/update/' . (int) $product->id) : base_url('products/store');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="page-title mb-0 mt-1"><?php echo $isEdit ? 'Edit Product' : 'Create New Product'; ?></h1>
  <a href="<?= base_url(); ?>products" class="btn btn-light border">Back to List</a>
</div>



<div class="card">
  <div class="card-body">
    <form method="post" action="<?php echo $actionUrl; ?>">
      <?php if ($this->security->get_csrf_token_name()): ?>
        <input type="hidden"
               name="<?php echo $this->security->get_csrf_token_name(); ?>"
               value="<?php echo $this->security->get_csrf_hash(); ?>">
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label" for="product_code">Product Code</label>
          <input type="text" class="form-control" id="product_code" name="product_code"
                 value="<?php echo html_escape(set_value('product_code', $product->product_code ?? '')); ?>">
        </div>

        <div class="col-md-8">
          <label class="form-label" for="product_name">Product Name *</label>
          <input type="text" class="form-control" id="product_name" name="product_name" required
                 value="<?php echo html_escape(set_value('product_name', $product->product_name ?? '')); ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label" for="unit_id">Unit *</label>
          <select class="form-select" id="unit_id" name="unit_id" required>
            <option value="">Select Unit</option>
            <?php $selUnit = (int) set_value('unit_id', $product->unit_id ?? 0); ?>
            <?php if (!empty($units)): ?>
              <?php foreach ($units as $u): ?>
                <option value="<?php echo (int) $u->id; ?>" <?php echo ($selUnit === (int) $u->id) ? 'selected' : ''; ?>>
                  <?php echo html_escape($u->unit_name . ' (' . $u->short_name . ')'); ?>
                </option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label" for="default_purchase_price">Default Purchase Price</label>
          <input type="number" step="0.01" class="form-control" id="default_purchase_price" name="default_purchase_price"
                 value="<?php echo html_escape(set_value('default_purchase_price', $product->default_purchase_price ?? '0.00')); ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label" for="default_sale_price">Default Sale Price</label>
          <input type="number" step="0.01" class="form-control" id="default_sale_price" name="default_sale_price"
                 value="<?php echo html_escape(set_value('default_sale_price', $product->default_sale_price ?? '0.00')); ?>">
        </div>

        <div class="col-md-4">
          <label class="form-label" for="is_active">Status</label>
          <?php $selStatus = (string) set_value('is_active', isset($product->is_active) ? (string) $product->is_active : '1'); ?>
          <select class="form-select" id="is_active" name="is_active">
            <option value="1" <?php echo ($selStatus === '1') ? 'selected' : ''; ?>>Active</option>
            <option value="0" <?php echo ($selStatus === '0') ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>

        <div class="col-md-8">
          <label class="form-label" for="description">Description</label>
          <textarea class="form-control" id="description" name="description" rows="2"><?php echo html_escape(set_value('description', $product->description ?? '')); ?></textarea>
        </div>
      </div>

      <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?php echo $isEdit ? 'Update Product' : 'Save Product'; ?></button>
        <a href="<?= base_url(); ?>products" class="btn btn-light border">Cancel</a>
      </div>
    </form>
  </div>
</div>
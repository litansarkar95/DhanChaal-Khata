
    <aside class="sidebar" id="sidebar">
      <div class="brand">
        <i class="bi bi-layers-fill logo"></i><span class="brand-text">MyAdmin</span>
        <button class="sidebar-close" id="closeSidebar" aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
      </div>
      <ul class="menu">
        <li><a class="menu-link <?php echo ($active == 'dashboard') ? 'active' : ''; ?>" href="<?= base_url(); ?>admin"><i class="icon bi bi-house-fill" ></i><span class="label">Panel</span></a></li>
           <?php 
                    $sales_setup = ['sales_list', 'create_sales' ];
                    $is_active = in_array($active, $sales_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-sales" aria-expanded="true">
            <i class="icon bi bi-receipt-cutoff"></i><span class="label">Sales</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-sales">
            <li><a href="<?= base_url(); ?>sales" class="<?php echo ($active == 'sales_list') ? 'active' : ''; ?>" >Sales List</a></li>
            <li><a href="<?= base_url(); ?>sales/create" class="<?php echo ($active == 'create_sales') ? 'active' : ''; ?>" >Create Sales</a></li>
          
         
          </ul>
        </li>
        <!-- <li>
          <a class="menu-link active" data-bs-toggle="collapse" href="#sub-sales" aria-expanded="true">
            <i class="icon bi bi-receipt-cutoff"></i><span class="label">Sales</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse show" id="sub-sales">
            <li><a href="#">Proposals</a></li>
            <li><a href="#">Estimates</a></li>
            <li><a href="invoices.html" class="active">Invoices</a></li>
            <li><a href="#">Payments</a></li>
            <li><a href="#">Credit Notes</a></li>
            <li><a href="#">Items</a></li>
          </ul>
        </li> -->
        <?php 
                    $purchase_setup = ['purchase_list', 'create_purchase' ];
                    $is_active = in_array($active, $purchase_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-purchase" aria-expanded="true">
            <i class="icon bi bi-bar-chart-steps"></i><span class="label">Purchase</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-purchase">
            <li><a href="<?= base_url(); ?>purchase" class="<?php echo ($active == 'purchase_list') ? 'active' : ''; ?>" >Purchase List</a></li>
            <li><a href="<?= base_url(); ?>purchase/create" class="<?php echo ($active == 'create_purchase') ? 'active' : ''; ?>" >Create Purchase</a></li>
          
         
          </ul>
        </li>
        <?php 
                    $id_card_setup = ['parties_list', 'create_parties','customer_receipts','supplier_payments','broker_payments' ];
                    $is_active = in_array($active, $id_card_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-sales" aria-expanded="true">
            <i class="icon bi bi-person"></i><span class="label">Parties</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-sales">
            <li><a href="<?= base_url(); ?>parties" class="<?php echo ($active == 'parties_list') ? 'active' : ''; ?>" >Parties List</a></li>
            <li><a href="<?= base_url(); ?>parties/create" class="<?php echo ($active == 'create_parties') ? 'active' : ''; ?>" >Create Parties</a></li>
            <li><a href="<?= base_url(); ?>parties/customer_receipts" class="<?php echo ($active == 'customer_receipts') ? 'active' : ''; ?>" >Customer Receipts</a></li>
            <li><a href="<?= base_url(); ?>parties/supplier_payments" class="<?php echo ($active == 'supplier_payments') ? 'active' : ''; ?>" >Supplier Payments</a></li>
            <li><a href="<?= base_url(); ?>parties/broker_payments" class="<?php echo ($active == 'broker_payments') ? 'active' : ''; ?>" >Broker Payments</a></li>
          
         
          </ul>
        </li>
   <?php 
                    $products_setup = ['products_list', 'create_product' ];
                    $is_active = in_array($active, $products_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-products" aria-expanded="true">
            <i class="icon bi bi-folder2-open"></i><span class="label">Products</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-products">
            <li><a href="<?= base_url(); ?>products" class="<?php echo ($active == 'products_list') ? 'active' : ''; ?>" >Products List</a></li>
            <li><a href="<?= base_url(); ?>products/create" class="<?php echo ($active == 'create_product') ? 'active' : ''; ?>" >Create Product</a></li>
          
         
          </ul>
        </li>
         <?php 
                    $id_reports_setup = ['audit_logs', 'day_book_ledger','party_ledger','balance_sheet' ];
                    $is_active = in_array($active, $id_reports_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-id_reports_setup" aria-expanded="true">
            <i class="icon bi bi-bar-chart-line"></i><span class="label">Reports</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-id_reports_setup">
            <li><a href="<?= base_url(); ?>reports/audit_logs" class="<?php echo ($active == 'audit_logs') ? 'active' : ''; ?>" >Audit Logs</a></li>
            <li><a href="<?= base_url(); ?>reports/ledger_reports" class="<?php echo ($active == 'day_book_ledger') ? 'active' : ''; ?>" > Day Book Ledger</a></li>
            <li><a href="<?= base_url(); ?>reports/ledger_reports/party_ledger" class="<?php echo ($active == 'party_ledger') ? 'active' : ''; ?>" > Parties Ledger</a></li>
            <li><a href="<?= base_url(); ?>reports/balance_sheet" class="<?php echo ($active == 'balance_sheet') ? 'active' : ''; ?>" >Balance Sheet</a></li>
          
         
          </ul>
        </li>
        <li><a class="menu-link" href="#"><i class="icon bi bi-gear-fill"></i><span class="label">Definitions</span></a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="foot-text"><strong>V-1.0.1</strong><small>25-12-2026</small></div>
        <div class="storage-bar"><span></span></div>
      </div>
    </aside>
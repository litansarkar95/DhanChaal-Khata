
    <aside class="sidebar" id="sidebar">
      <div class="brand">
        <i class="bi bi-layers-fill logo"></i><span class="brand-text">MyAdmin</span>
        <button class="sidebar-close" id="closeSidebar" aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
      </div>
      <ul class="menu">
        <li><a class="menu-link" href="index.html"><i class="icon bi bi-house-fill"></i><span class="label">Panel</span></a></li>
       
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
       
        <li><a class="menu-link" href="#"><i class="icon bi bi-arrow-repeat"></i><span class="label">Subscriptions</span></a></li>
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
                    $id_reports_setup = ['audit_logs', 'create_parties','customer_receipts' ];
                    $is_active = in_array($active, $id_reports_setup);
                ?>
          <li>
          <a class="menu-link <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="collapse" href="#sub-id_reports_setup" aria-expanded="true">
            <i class="icon bi bi-bar-chart-line"></i><span class="label">Reports</span><i class="bi bi-chevron-left chev"></i>
          </a>
          <ul class="submenu collapse <?php echo $is_active ? 'show' : ''; ?>" id="sub-id_reports_setup">
            <li><a href="<?= base_url(); ?>reports/audit_logs" class="<?php echo ($active == 'audit_logs') ? 'active' : ''; ?>" >Audit Logs</a></li>
            <li><a href="<?= base_url(); ?>parties/create" class="<?php echo ($active == 'create_parties') ? 'active' : ''; ?>" >Create Parties</a></li>
            <li><a href="<?= base_url(); ?>parties/customer_receipts" class="<?php echo ($active == 'customer_receipts') ? 'active' : ''; ?>" >Customer Receipts</a></li>
          
         
          </ul>
        </li>
        <li><a class="menu-link" href="#"><i class="icon bi bi-gear-fill"></i><span class="label">Definitions</span></a></li>
      </ul>
      <div class="sidebar-footer">
        <div class="foot-text"><strong>efer</strong><small>ABC</small></div>
        <div class="storage-bar"><span></span></div>
      </div>
    </aside>
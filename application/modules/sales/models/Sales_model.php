<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('parties/Party_ledger_model');
    }

    public function get_all_sales($search = null)
    {
        $this->db->select(
                'sales.*, ' .
                'customer.party_name AS customer_name, ' .
                'customer.phone AS contact_no, ' .
                'broker.party_name AS broker_name, ' .
                'warehouses.warehouse_name, ' .
                'COALESCE(SUM(sale_details.bags), 0) AS total_bags, ' .
                'COUNT(sale_details.id) AS item_count'
            )
            ->from('sales')
            ->join('parties AS customer', 'customer.id = sales.customer_id', 'left')
            ->join('parties AS broker', 'broker.id = sales.broker_id', 'left')
            ->join('warehouses', 'warehouses.id = sales.warehouse_id', 'left')
            ->join('sale_details', 'sale_details.sale_id = sales.id', 'left');

        $search = trim((string) $search);
        if ($search !== '') {
            $this->db->group_start()
                ->like('sales.invoice_no', $search)
                ->or_like('customer.party_name', $search)
                ->or_like('customer.phone', $search)
                ->or_like('broker.party_name', $search)
                ->group_end();
        }

        return $this->db->group_by('sales.id')
            ->order_by('sales.id', 'DESC')
            ->get()
            ->result();
    }

    public function get_sale_by_id($id)
    {
        $id = (int) $id;

        $data['sale'] = $this->db->select(
                'sales.*, ' .
                'customer.party_name AS customer_name, ' .
                'customer.phone AS customer_phone, ' .
                'customer.address AS customer_address, ' .
                'broker.party_name AS broker_name, ' .
                'warehouses.warehouse_name, ' .
                'COALESCE(SUM(sale_details.bags), 0) AS total_bags, ' .
                'COUNT(sale_details.id) AS item_count'
            )
            ->from('sales')
            ->join('parties AS customer', 'customer.id = sales.customer_id', 'left')
            ->join('parties AS broker', 'broker.id = sales.broker_id', 'left')
            ->join('warehouses', 'warehouses.id = sales.warehouse_id', 'left')
            ->join('sale_details', 'sale_details.sale_id = sales.id', 'left')
            ->where('sales.id', $id)
            ->group_by('sales.id')
            ->get()
            ->row();

        $data['details'] = $this->db->select('sale_details.*, products.product_name, units.unit_name')
            ->from('sale_details')
            ->join('products', 'products.id = sale_details.product_id', 'left')
            ->join('units', 'units.id = sale_details.unit_id', 'left')
            ->where('sale_details.sale_id', $id)
            ->order_by('sale_details.id', 'ASC')
            ->get()
            ->result();

        return $data;
    }

    private function delete_sale_ledger_entries($sale_id, $invoice_no = '')
    {
        $sale_id    = (int) $sale_id;
        $invoice_no = trim((string) $invoice_no);

        $this->db->where('source_id', $sale_id);
        if ($invoice_no !== '') {
            $this->db->group_start()
                ->where('reference_no', $invoice_no)
                ->or_where('voucher_no', $invoice_no)
                ->or_where_in('voucher_type', ['Sale', 'Sales', 'Broker_Commission', 'Receive'])
                ->group_end();
        } else {
            $this->db->where_in('voucher_type', ['Sale', 'Sales', 'Broker_Commission', 'Receive']);
        }

        return $this->db->delete('ledger_entries');
    }

    public function get_customers()
    {
        return $this->db->where_in('party_type', ['Customer', 'Both'])
            ->where('is_active', 1)
            ->order_by('party_name', 'ASC')
            ->get('parties')
            ->result();
    }

    public function get_brokers()
    {
        return $this->db->where_in('party_type', ['Broker', 'Both'])
            ->where('is_active', 1)
            ->order_by('party_name', 'ASC')
            ->get('parties')
            ->result();
    }

    public function get_warehouses()
    {
        return $this->db->get_where('warehouses', ['is_active' => 1])->result();
    }

    public function get_units()
    {
        return $this->db->get_where('units', ['is_active' => 1])->result();
    }

    public function get_products()
    {
        return $this->db->select('products.*, units.unit_name')
            ->from('products')
            ->join('units', 'units.id = products.unit_id', 'left')
            ->where('products.is_active', 1)
            ->order_by('products.product_name', 'ASC')
            ->get()
            ->result();
    }

    public function get_cash_bank_accounts()
    {
        return $this->db->from('chart_of_accounts')
            ->where_in('system_tag', ['Cash', 'Bank'])
            ->where('is_posting_allowed', 1)
            ->where('is_active', 1)
            ->order_by('account_code', 'ASC')
            ->get()
            ->result();
    }

    public function get_product_current_stock($product_id, $warehouse_id = 1)
    {
        $product_id   = (int) $product_id;
        $warehouse_id = (int) $warehouse_id;

        if ($warehouse_id > 0) {
            $row = $this->db->select('COALESCE(SUM(total_bags), 0) AS total_bags', false)
                ->from('inventory_stocks')
                ->where('product_id', $product_id)
                ->where('warehouse_id', $warehouse_id)
                ->get()
                ->row();

            if ($row && (float) $row->total_bags > 0) {
                return (float) $row->total_bags;
            }
        }

        $all = $this->db->select('COALESCE(SUM(total_bags), 0) AS total_bags', false)
            ->from('inventory_stocks')
            ->where('product_id', $product_id)
            ->get()
            ->row();

        return $all ? (float) $all->total_bags : 0.0;
    }

    private function get_coa_id($slugs, $fallback_tag = null)
    {
        $slug_list = is_array($slugs) ? $slugs : [$slugs];

        foreach ($slug_list as $slug) {
            $row = $this->db->get_where('chart_of_accounts', [
                'account_slug'       => $slug,
                'is_posting_allowed' => 1,
                'is_active'          => 1,
            ])->row();

            if ($row) {
                return (int) $row->id;
            }
        }

        if ($fallback_tag) {
            $tag_row = $this->db->where('system_tag', $fallback_tag)
                ->where('is_posting_allowed', 1)
                ->where('is_active', 1)
                ->order_by('id', 'ASC')
                ->get('chart_of_accounts')
                ->row();

            if ($tag_row) {
                return (int) $tag_row->id;
            }
        }

        return null;
    }

    private function get_fiscal_year_id($date)
    {
        if (!$this->db->table_exists('fiscal_years')) {
            return null;
        }

        $row = $this->db->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->where('is_closed', 0)
            ->get('fiscal_years')
            ->row();

        return $row ? (int) $row->id : null;
    }

    private function get_stock_row($product_id, $warehouse_id)
    {
        $stock = $this->db->get_where('inventory_stocks', [
            'product_id'   => (int) $product_id,
            'warehouse_id' => (int) ($warehouse_id ?: 1),
        ])->row();

        if (!$stock) {
            $stock = $this->db->get_where('inventory_stocks', [
                'product_id' => (int) $product_id,
            ])->row();
        }

        return $stock;
    }

    public function insert_sale($master_data, $details_data)
    {
        $this->db->trans_begin();

        try {
            $sale_date    = $master_data['sale_date'] ?? date('Y-m-d');
            $warehouse_id = (int) ($master_data['warehouse_id'] ?? 1);
            $user_id      = (int) ($master_data['created_by'] ?? 1);

            foreach ($details_data as $nd) {
                $current_stock = $this->get_product_current_stock((int) $nd['product_id'], $warehouse_id);
                if ((float) $nd['bags'] > $current_stock) {
                    throw new Exception('স্টকে পর্যাপ্ত মাল নেই! কাঙ্ক্ষিত পণ্যটির বর্তমান স্টক: ' . $current_stock . ' ব্যাগ।');
                }
            }

            if (empty($master_data['invoice_no'])) {
                $master_data['invoice_no'] = $this->generate_next_invoice_no('SAL-');
            }

            $this->db->insert('sales', $master_data);
            $sale_id = (int) $this->db->insert_id();
            if (!$sale_id) {
                throw new Exception('Failed to insert into sales table!');
            }

            $total_cogs = 0.0;
            foreach ($details_data as $row) {
                $pid        = (int) $row['product_id'];
                $bags       = round((float) $row['bags'], 2);
                $price      = round((float) $row['price_per_bag'], 2);
                $l_bag      = round((float) ($row['labor_per_bag'] ?? 0), 2);
                $t_lab      = round($bags * $l_bag, 2);
                $t_prc      = round($bags * $price, 2);
                $stock      = $this->get_stock_row($pid, $warehouse_id);
                $avg_cost   = $stock ? (float) $stock->avg_price_per_bag : 0.0;
                $total_cost = round($bags * $avg_cost, 2);
                $total_cogs += $total_cost;

                $detail_row = [
                    'sale_id'       => $sale_id,
                    'product_id'    => $pid,
                    'unit_id'       => (int) ($row['unit_id'] ?? 1),
                    'bags'          => $bags,
                    'price_per_bag' => $price,
                    'cost_per_bag'  => round($avg_cost, 2),
                    'labor_per_bag' => $l_bag,
                    'total_labor'   => $t_lab,
                    'line_total'    => $t_prc,
                    'profit_loss'   => round($t_prc - $total_cost, 2),
                ];

                $this->db->insert('sale_details', $detail_row);
                $this->update_stock_subtract(
                    $pid,
                    $warehouse_id,
                    $bags,
                    $price,
                    $sale_date,
                    $master_data['invoice_no'],
                    $sale_id,
                    'Sale',
                    $user_id
                );
            }

            $this->insert_accounting_entries($master_data, $sale_id, $total_cogs);

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on sale insert');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('INSERT', 'sales', $sale_id, [
                    'module_name' => 'sales',
                    'new_values'  => [
                        'master'  => $master_data,
                        'details' => $details_data,
                    ],
                    'description' => 'Sale created: ' . $master_data['invoice_no'],
                ]);
            }

            return $sale_id;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', $e->getMessage());
            return false;
        }
    }

    public function update_sale($id, $new_master, $new_details)
    {
        $id = (int) $id;
        $this->db->trans_begin();

        try {
            $old_data = $this->get_sale_by_id($id);
            if (empty($old_data['sale'])) {
                throw new Exception('Sale record not found!');
            }

            $old_sale        = $old_data['sale'];
            $old_customer_id = (int) $old_sale->customer_id;
            $old_broker_id   = (int) $old_sale->broker_id;
            $old_warehouse   = (int) ($old_sale->warehouse_id ?? 1);
            $new_warehouse   = (int) ($new_master['warehouse_id'] ?? 1);
            $sale_date       = $new_master['sale_date'] ?? date('Y-m-d');
            $user_id         = (int) ($new_master['created_by'] ?? 1);

            if (empty($new_master['invoice_no'])) {
                $new_master['invoice_no'] = $old_sale->invoice_no;
            }

            foreach ($old_data['details'] as $od) {
                $this->update_stock_add(
                    (int) $od->product_id,
                    $old_warehouse,
                    (float) $od->bags,
                    (float) $od->price_per_bag,
                    $sale_date,
                    $new_master['invoice_no'],
                    $id,
                    'Sale_Edit',
                    $user_id
                );
            }

            foreach ($new_details as $nd) {
                $current_stock = $this->get_product_current_stock((int) $nd['product_id'], $new_warehouse);
                if ((float) $nd['bags'] > $current_stock) {
                    throw new Exception('স্টকে পর্যাপ্ত মাল নেই! বর্তমান স্টক: ' . $current_stock . ' ব্যাগ।');
                }
            }

            $this->delete_sale_ledger_entries($id, $old_sale->invoice_no);
            $this->db->where('sale_id', $id)->delete('sale_details');

            $this->db->where('id', $id)->update('sales', $new_master);

            $total_cogs = 0.0;
            foreach ($new_details as $row) {
                $pid        = (int) $row['product_id'];
                $bags       = round((float) $row['bags'], 2);
                $price      = round((float) $row['price_per_bag'], 2);
                $l_bag      = round((float) ($row['labor_per_bag'] ?? 0), 2);
                $t_lab      = round($bags * $l_bag, 2);
                $t_prc      = round($bags * $price, 2);
                $stock      = $this->get_stock_row($pid, $new_warehouse);
                $avg_cost   = $stock ? (float) $stock->avg_price_per_bag : 0.0;
                $total_cost = round($bags * $avg_cost, 2);
                $total_cogs += $total_cost;

                $detail_row = [
                    'sale_id'       => $id,
                    'product_id'    => $pid,
                    'unit_id'       => (int) ($row['unit_id'] ?? 1),
                    'bags'          => $bags,
                    'price_per_bag' => $price,
                    'cost_per_bag'  => round($avg_cost, 2),
                    'labor_per_bag' => $l_bag,
                    'total_labor'   => $t_lab,
                    'line_total'    => $t_prc,
                    'profit_loss'   => round($t_prc - $total_cost, 2),
                ];

                $this->db->insert('sale_details', $detail_row);
                $this->update_stock_subtract(
                    $pid,
                    $new_warehouse,
                    $bags,
                    $price,
                    $sale_date,
                    $new_master['invoice_no'],
                    $id,
                    'Sale_Edit',
                    $user_id
                );
            }

            $this->insert_accounting_entries($new_master, $id, $total_cogs);

            $new_customer_id = (int) $new_master['customer_id'];
            $new_broker_id   = (int) $new_master['broker_id'];

            if ($old_customer_id > 0 && $old_customer_id !== $new_customer_id) {
                $this->Party_ledger_model->recalculate_party_balance($old_customer_id);
            }
            if ($old_broker_id > 0 && $old_broker_id !== $new_broker_id) {
                $this->Party_ledger_model->recalculate_party_balance($old_broker_id);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on sale update');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('UPDATE', 'sales', $id, [
                    'module_name' => 'sales',
                    'old_values'  => [
                        'master'  => (array) $old_sale,
                        'details' => $old_data['details'],
                    ],
                    'new_values'  => [
                        'master'  => $new_master,
                        'details' => $new_details,
                    ],
                    'description' => 'Sale updated: ' . $new_master['invoice_no'],
                ]);
            }

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', $e->getMessage());
            return false;
        }
    }

    public function delete_sale($id)
    {
        $id = (int) $id;
        $this->db->trans_begin();

        try {
            $old_data = $this->get_sale_by_id($id);
            if (empty($old_data['sale'])) {
                throw new Exception('Sale record not found!');
            }

            $old_sale     = $old_data['sale'];
            $customer_id  = (int) $old_sale->customer_id;
            $broker_id    = (int) $old_sale->broker_id;
            $warehouse_id = (int) ($old_sale->warehouse_id ?? 1);
            $delete_date  = date('Y-m-d');
            $user_id      = (int) ($this->session->userdata('user_id') ?: 1);

            foreach ($old_data['details'] as $d) {
                $this->update_stock_add(
                    (int) $d->product_id,
                    $warehouse_id,
                    (float) $d->bags,
                    (float) $d->price_per_bag,
                    $delete_date,
                    $old_sale->invoice_no,
                    $id,
                    'Sale_Edit',
                    $user_id
                );
            }

            $this->delete_sale_ledger_entries($id, $old_sale->invoice_no);
            $this->db->where('sale_id', $id)->delete('sale_details');
            $this->db->where('id', $id)->delete('sales');

            if ($customer_id > 0) {
                $this->Party_ledger_model->recalculate_party_balance($customer_id);
            }
            if ($broker_id > 0) {
                $this->Party_ledger_model->recalculate_party_balance($broker_id);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on sale delete');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('DELETE', 'sales', $id, [
                    'module_name' => 'sales',
                    'old_values'  => [
                        'master'  => (array) $old_sale,
                        'details' => $old_data['details'],
                    ],
                    'description' => 'Sale deleted: ' . $old_sale->invoice_no,
                ]);
            }

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', $e->getMessage());
            return false;
        }
    }

    private function update_stock_subtract($product_id, $warehouse_id, $bags_to_sub, $sale_price, $date, $ref_no, $source_id, $movement_type, $user_id = 1)
    {
        $product_id   = (int) $product_id;
        $warehouse_id = (int) ($warehouse_id ?: 1);
        $bags_to_sub  = round((float) $bags_to_sub, 2);

        $stock = $this->get_stock_row($product_id, $warehouse_id);
        if ($stock) {
            $old_bags       = (float) $stock->total_bags;
            $avg_price      = (float) $stock->avg_price_per_bag;
            $actual_sub     = round(min($old_bags, $bags_to_sub), 2);
            $remaining_bags = round(max(0.0, $old_bags - $bags_to_sub), 2);
            $new_value      = round($remaining_bags * $avg_price, 2);
            $sub_value      = round($actual_sub * $avg_price, 2);

            $this->db->where('id', (int) $stock->id)->update('inventory_stocks', [
                'total_bags'      => $remaining_bags,
                'last_sale_price' => round((float) $sale_price, 2),
                'stock_value'     => $new_value,
            ]);

            $this->db->insert('stock_movements', [
                'movement_date' => $date,
                'product_id'    => $product_id,
                'warehouse_id'  => (int) $stock->warehouse_id,
                'movement_type' => $movement_type,
                'reference_no'  => $ref_no,
                'source_id'     => (int) $source_id,
                'bags_in'       => 0.00,
                'bags_out'      => $actual_sub,
                'unit_cost'     => round($avg_price, 2),
                'total_value'   => $sub_value,
                'narration'     => "{$movement_type} - {$ref_no}",
                'created_by'    => (int) $user_id,
            ]);
        }
    }

    private function update_stock_add($product_id, $warehouse_id, $bags_to_add, $unit_price, $date, $ref_no, $source_id, $movement_type, $user_id = 1)
    {
        $product_id   = (int) $product_id;
        $warehouse_id = (int) ($warehouse_id ?: 1);
        $bags_to_add  = round((float) $bags_to_add, 2);

        $stock = $this->get_stock_row($product_id, $warehouse_id);
        if ($stock) {
            $old_bags   = (float) $stock->total_bags;
            $avg_price  = (float) $stock->avg_price_per_bag;
            $total_bags = round($old_bags + $bags_to_add, 2);
            $new_value  = round($total_bags * $avg_price, 2);
            $add_value  = round($bags_to_add * $avg_price, 2);

            $this->db->where('id', (int) $stock->id)->update('inventory_stocks', [
                'total_bags'  => $total_bags,
                'stock_value' => $new_value,
            ]);

            $this->db->insert('stock_movements', [
                'movement_date' => $date,
                'product_id'    => $product_id,
                'warehouse_id'  => (int) $stock->warehouse_id,
                'movement_type' => $movement_type,
                'reference_no'  => $ref_no,
                'source_id'     => (int) $source_id,
                'bags_in'       => $bags_to_add,
                'bags_out'      => 0.00,
                'unit_cost'     => round($avg_price, 2),
                'total_value'   => $add_value,
                'narration'     => "Reverse {$movement_type} - {$ref_no}",
                'created_by'    => (int) $user_id,
            ]);
        }
    }

    private function insert_accounting_entries($master_data, $sale_id, $total_cogs)
    {
        $customer_id = !empty($master_data['customer_id']) ? (int) $master_data['customer_id'] : 0;
        $broker_id   = !empty($master_data['broker_id']) ? (int) $master_data['broker_id'] : 0;

        $sub_total      = round((float) ($master_data['items_subtotal'] ?? 0), 2);
        $transport_cost = round((float) ($master_data['transport_charge'] ?? 0), 2);
        $labor_cost     = round((float) ($master_data['labor_charge'] ?? 0), 2);
        $adjustment     = round((float) ($master_data['adjustment_amount'] ?? 0), 2);
        $grand_total    = round((float) ($master_data['net_total'] ?? 0), 2);
        $paid_amount    = round((float) ($master_data['received_amount'] ?? 0), 2);
        $broker_comm    = round((float) ($master_data['broker_commission'] ?? 0), 2);
        $total_cogs     = round((float) ($total_cogs ?? 0), 2);

        $voucher_no = $master_data['invoice_no'];
        $entry_date = $master_data['sale_date'];
        $user_id    = (int) ($master_data['created_by'] ?? 1);
        $fy_id      = $this->get_fiscal_year_id($entry_date);

        $receivable_coa_id = $this->get_coa_id(['accounts_receivable'], 'Receivable');
        $inventory_coa_id  = $this->get_coa_id(['inventory_stock'], 'Inventory');
        $advance_cust_id   = $this->get_coa_id(['advance_from_customers']);
        $broker_pay_id     = $this->get_coa_id(['broker_payable']);
        $sales_coa_id      = $this->get_coa_id(['sales_revenue'], 'Sales');
        $cogs_coa_id       = $this->get_coa_id(['cogs'], 'COGS');
        $labor_coa_id      = $this->get_coa_id(['labor_cost']);
        $broker_exp_id     = $this->get_coa_id(['broker_commission_expense']);
        $transport_coa_id  = $this->get_coa_id(['freight_transport']);
        $sales_adj_coa_id  = $this->get_coa_id(['sales_adjustment']);
        $payment_coa_id    = !empty($master_data['payment_account_id'])
            ? (int) $master_data['payment_account_id']
            : $this->get_coa_id(['cash_in_hand'], 'Cash');

        $advance_adjusted = 0.00;
        if ($customer_id > 0 && $advance_cust_id) {
            $adv_row = $this->db->select('COALESCE(SUM(credit_amount - debit_amount), 0) AS net_adv', false)
                ->from('ledger_entries')
                ->where('party_id', $customer_id)
                ->where('account_id', $advance_cust_id)
                ->where('approval_status', 'approved')
                ->get()
                ->row();

            $existing_advance = $adv_row ? max(0.00, round((float) $adv_row->net_adv, 2)) : 0.00;
            if ($existing_advance > 0 && $grand_total > 0) {
                $advance_adjusted = min($grand_total, $existing_advance);
            }
        }

        $rows = [];

        if ($grand_total > 0 && $receivable_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $receivable_coa_id,
                'party_id'        => $customer_id > 0 ? $customer_id : null,
                'party_role'      => $customer_id > 0 ? 'Customer' : 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $grand_total,
                'credit_amount'   => 0.00,
                'narration'       => 'Customer Receivable - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];

            if ($sub_total > 0 && $sales_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Sale',
                    'account_id'      => $sales_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $sale_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $sub_total,
                    'narration'       => 'Rice Sales Revenue - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            }

            if ($transport_cost > 0 && $transport_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Sale',
                    'account_id'      => $transport_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $sale_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $transport_cost,
                    'narration'       => 'Freight / Transport Billed - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            }

            if ($labor_cost > 0 && $labor_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Sale',
                    'account_id'      => $labor_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $sale_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $labor_cost,
                    'narration'       => 'Labour Cost Billed - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            }
        } elseif ($sub_total > 0 && $sales_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $sales_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $sub_total,
                'narration'       => 'Rice Sales Revenue - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($adjustment != 0) {
            $abs_adj = round(abs($adjustment), 2);
            if ($adjustment < 0 && $sales_adj_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Sale',
                    'account_id'      => $sales_adj_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $sale_id,
                    'debit_amount'    => $abs_adj,
                    'credit_amount'   => 0.00,
                    'narration'       => 'Sales Adjustment (-) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            } elseif ($adjustment > 0 && $sales_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Sale',
                    'account_id'      => $sales_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $sale_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $abs_adj,
                    'narration'       => 'Sales Adjustment (+) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            }
        }

        if ($transport_cost > 0 && $transport_coa_id && $payment_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $transport_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $transport_cost,
                'credit_amount'   => 0.00,
                'narration'       => 'Freight / Transport Cost - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $payment_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $transport_cost,
                'narration'       => 'Cash/Bank Paid for Transport - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($labor_cost > 0 && $labor_coa_id && $payment_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $labor_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $labor_cost,
                'credit_amount'   => 0.00,
                'narration'       => 'Labour Cost - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $payment_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $labor_cost,
                'narration'       => 'Cash/Bank Paid for Labor - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($advance_adjusted > 0 && $advance_cust_id && $receivable_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $advance_cust_id,
                'party_id'        => $customer_id,
                'party_role'      => 'Customer',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $advance_adjusted,
                'credit_amount'   => 0.00,
                'narration'       => 'Clearing Customer Advance - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $receivable_coa_id,
                'party_id'        => $customer_id,
                'party_role'      => 'Customer',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $advance_adjusted,
                'narration'       => 'Advance Adjusted against Bill - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($total_cogs > 0 && $cogs_coa_id && $inventory_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $cogs_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $total_cogs,
                'credit_amount'   => 0.00,
                'narration'       => 'COGS - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Sale',
                'account_id'      => $inventory_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $total_cogs,
                'narration'       => 'Inventory Reduction - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($broker_id > 0 && $broker_comm > 0 && $broker_exp_id && $broker_pay_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Broker_Commission',
                'account_id'      => $broker_exp_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $broker_comm,
                'credit_amount'   => 0.00,
                'narration'       => 'Broker Commission Expense - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Broker_Commission',
                'account_id'      => $broker_pay_id,
                'party_id'        => $broker_id,
                'party_role'      => 'Broker',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $broker_comm,
                'narration'       => 'Broker Commission Payable - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($paid_amount > 0 && $payment_coa_id && $receivable_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Receive',
                'account_id'      => $payment_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => $paid_amount,
                'credit_amount'   => 0.00,
                'narration'       => 'Cash/Bank Received - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Receive',
                'account_id'      => $receivable_coa_id,
                'party_id'        => $customer_id > 0 ? $customer_id : null,
                'party_role'      => $customer_id > 0 ? 'Customer' : 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $sale_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $paid_amount,
                'narration'       => 'Instant Received - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if (!empty($rows)) {
            $this->db->insert_batch('ledger_entries', $rows);
        }

        if ($customer_id > 0) {
            $this->Party_ledger_model->recalculate_party_balance($customer_id);
        }
        if ($broker_id > 0) {
            $this->Party_ledger_model->recalculate_party_balance($broker_id);
        }
    }

    public function generate_next_invoice_no($prefix = 'SAL-')
    {
        $prefix_len = strlen($prefix) + 1;
        $pattern    = '^' . preg_quote($prefix, '/') . '[0-9]+$';

        $row = $this->db->select("MAX(CAST(SUBSTRING(invoice_no, {$prefix_len}) AS UNSIGNED)) AS max_num", false)
            ->from('sales')
            ->where("invoice_no REGEXP " . $this->db->escape($pattern), null, false)
            ->get()
            ->row();

        $next_num = ($row && !empty($row->max_num)) ? ((int) $row->max_num + 1) : 1;
        return $prefix . str_pad($next_num, 4, '0', STR_PAD_LEFT);
    }
}
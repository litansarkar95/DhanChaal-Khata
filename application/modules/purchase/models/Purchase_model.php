<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_model extends CI_Model
{
    /** @var string|null */
    public $last_error = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('parties/Party_ledger_model');
    }

    public function get_last_error()
    {
        return $this->last_error;
    }

    public function get_all_purchases($search = null)
    {
        $this->db->select('purchases.*, parties.party_name AS supplier_name, parties.phone AS contact_no, warehouses.warehouse_name');
        $this->db->from('purchases');
        $this->db->join('parties', 'parties.id = purchases.supplier_id', 'left');
        $this->db->join('warehouses', 'warehouses.id = purchases.warehouse_id', 'left');

        $search = trim((string) $search);
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('purchases.invoice_no', $search);
            $this->db->or_like('parties.party_name', $search);
            $this->db->group_end();
        }

        $this->db->order_by('purchases.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_purchase_by_id($id)
    {
        $id = (int) $id;

        $data['purchase'] = $this->db->select('purchases.*, parties.party_name AS supplier_name, parties.phone AS supplier_phone, parties.address AS supplier_address, warehouses.warehouse_name')
            ->from('purchases')
            ->join('parties', 'parties.id = purchases.supplier_id', 'left')
            ->join('warehouses', 'warehouses.id = purchases.warehouse_id', 'left')
            ->where('purchases.id', $id)
            ->get()
            ->row();

        $data['details'] = $this->db->select('purchase_details.*, products.product_name, units.unit_name')
            ->from('purchase_details')
            ->join('products', 'products.id = purchase_details.product_id', 'left')
            ->join('units', 'units.id = purchase_details.unit_id', 'left')
            ->where('purchase_details.purchase_id', $id)
            ->order_by('purchase_details.id', 'ASC')
            ->get()
            ->result();

        return $data;
    }

    public function get_warehouses()
    {
        return $this->db->get_where('warehouses', ['is_active' => 1])->result();
    }

    public function get_suppliers()
    {
        return $this->db->where_in('party_type', ['Supplier', 'Both'])
            ->where('is_active', 1)
            ->order_by('party_name', 'ASC')
            ->get('parties')
            ->result();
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

    private function get_coa_id($slug, $fallback_tag = null)
    {
        $row = $this->db->get_where('chart_of_accounts', [
            'account_slug' => $slug,
            'is_active'    => 1,
        ])->row();

        if ($row) {
            return (int) $row->id;
        }

        if ($fallback_tag) {
            $tag_row = $this->db->get_where('chart_of_accounts', [
                'system_tag' => $fallback_tag,
                'is_active'  => 1,
            ])->row();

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

    /**
     * Format: YYMM + 3-digit sequence -> e.g. 2612001, 2612002
     */
    public function generate_next_invoice_no($date = null)
    {
        $ts = (!empty($date) && strtotime((string) $date) !== false) ? strtotime((string) $date) : time();
        $prefix = date('ym', $ts);

        $row = $this->db->select("MAX(CAST(SUBSTRING(invoice_no, " . (strlen($prefix) + 1) . ") AS UNSIGNED)) AS max_num", false)
            ->from('purchases')
            ->like('invoice_no', $prefix, 'after')
            ->where("invoice_no REGEXP '^{$prefix}[0-9]+$'", null, false)
            ->get()
            ->row();

        $next_num = ($row && !empty($row->max_num)) ? ((int) $row->max_num + 1) : 1;
        return $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Block reversing/deleting/editing a purchase if its items were already sold
     * or if a Sale occurred at/after this purchase.
     */
    private function assert_can_reverse_purchase_items($details, $purchase)
    {
        foreach ($details as $item) {
            $product_id   = (int) $item->product_id;
            $warehouse_id = (int) ($item->warehouse_id ?? ($purchase->warehouse_id ?? 1));
            $bags_needed  = round((float) $item->bags, 2);

            $stock = $this->db->get_where('inventory_stocks', [
                'product_id'   => $product_id,
                'warehouse_id' => $warehouse_id,
            ])->row();

            $current_bags = $stock ? round((float) $stock->total_bags, 2) : 0.00;

            if ($current_bags < $bags_needed) {
                throw new Exception(
                    "এই পারচেজ ইনভয়েস ({$purchase->invoice_no}) ডিলিট বা এডিট করা যাবে না। " .
                    "এর পণ্য ইতিমধ্যে সেল হয়ে গেছে। আগে সংশ্লিষ্ট সেলস ইনভয়েস ডিলিট বা এডিট করুন।"
                );
            }

            $later_sale = $this->db->where('product_id', $product_id)
                ->where('warehouse_id', $warehouse_id)
                ->where('movement_type', 'Sale')
                ->where('created_at >=', $purchase->created_at)
                ->limit(1)
                ->get('stock_movements')
                ->row();

            if ($later_sale) {
                throw new Exception(
                    "এই পারচেজ ইনভয়েস ({$purchase->invoice_no}) ডিলিট বা এডিট করা যাবে না, " .
                    "কারণ এরপর সেলস ইনভয়েস ({$later_sale->reference_no}) তৈরি হয়েছে। আগে সেলস ইনভয়েস ডিলিট করুন।"
                );
            }
        }
    }

    public function insert_purchase($master_data, $details_data)
    {
        $this->last_error = null;
        $this->db->trans_begin();

        try {
            $purchase_date = $master_data['purchase_date'] ?? date('Y-m-d');
            if (empty($master_data['invoice_no'])) {
                $master_data['invoice_no'] = $this->generate_next_invoice_no($purchase_date);
            }

            $warehouse_id = (int) ($master_data['warehouse_id'] ?? 1);
            $supplier_id  = (int) ($master_data['supplier_id'] ?? 0);
            $user_id      = (int) ($master_data['created_by'] ?? 1);

            $this->db->insert('purchases', $master_data);
            $purchase_id = (int) $this->db->insert_id();
            if (!$purchase_id) {
                throw new Exception('Failed to insert purchase master');
            }

            foreach ($details_data as $row) {
                $bags  = round((float) $row['bags'], 2);
                $price = round((float) $row['price_per_bag'], 2);

                $detail_row = [
                    'purchase_id'   => $purchase_id,
                    'warehouse_id'  => (int) ($row['warehouse_id'] ?? $warehouse_id),
                    'supplier_id'   => (int) ($row['supplier_id'] ?? $supplier_id),
                    'product_id'    => (int) $row['product_id'],
                    'unit_id'       => (int) ($row['unit_id'] ?? 1),
                    'bags'          => $bags,
                    'price_per_bag' => $price,
                    'line_total'    => round($bags * $price, 2),
                ];

                $this->db->insert('purchase_details', $detail_row);

                $this->update_stock_add(
                    $detail_row['product_id'],
                    $detail_row['warehouse_id'],
                    $bags,
                    $price,
                    $purchase_date,
                    $master_data['invoice_no'],
                    $purchase_id,
                    'Purchase',
                    $user_id
                );
            }

            $this->insert_accounting_entries($master_data, $purchase_id);

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on insert');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('INSERT', 'purchases', $purchase_id, [
                    'module_name' => 'purchase',
                    'new_values'  => [
                        'master'  => $master_data,
                        'details' => $details_data,
                    ],
                    'description' => 'Purchase created: ' . $master_data['invoice_no'],
                ]);
            }

            return $purchase_id;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    public function update_purchase($id, $master_data, $details_data)
    {
        $id = (int) $id;
        $this->last_error = null;
        $this->db->trans_begin();

        try {
            $old_data = $this->get_purchase_by_id($id);
            if (empty($old_data['purchase'])) {
                throw new Exception('Purchase not found');
            }

            $old_purchase    = $old_data['purchase'];
            $this->assert_can_reverse_purchase_items($old_data['details'], $old_purchase);

            $old_supplier_id = (int) $old_purchase->supplier_id;
            $old_warehouse   = (int) ($old_purchase->warehouse_id ?? 1);
            $purchase_date   = $master_data['purchase_date'] ?? date('Y-m-d');
            $user_id         = (int) ($master_data['created_by'] ?? 1);

            if (empty($master_data['invoice_no'])) {
                $master_data['invoice_no'] = $old_purchase->invoice_no;
            }

            foreach ($old_data['details'] as $old_row) {
                $this->update_stock_subtract(
                    (int) $old_row->product_id,
                    (int) ($old_row->warehouse_id ?? $old_warehouse),
                    (float) $old_row->bags,
                    $purchase_date,
                    $master_data['invoice_no'],
                    $id,
                    'Purchase_Edit',
                    $user_id
                );
            }

            $this->db->where('source_id', $id)
                ->where_in('voucher_type', ['Purchase', 'Payment', 'Journal'])
                ->delete('ledger_entries');

            $this->db->where('purchase_id', $id)->delete('purchase_details');
            $this->db->where('id', $id)->update('purchases', $master_data);

            $new_warehouse = (int) ($master_data['warehouse_id'] ?? 1);
            $new_supplier  = (int) ($master_data['supplier_id'] ?? 0);

            foreach ($details_data as $row) {
                $bags  = round((float) $row['bags'], 2);
                $price = round((float) $row['price_per_bag'], 2);

                $detail_row = [
                    'purchase_id'   => $id,
                    'warehouse_id'  => (int) ($row['warehouse_id'] ?? $new_warehouse),
                    'supplier_id'   => (int) ($row['supplier_id'] ?? $new_supplier),
                    'product_id'    => (int) $row['product_id'],
                    'unit_id'       => (int) ($row['unit_id'] ?? 1),
                    'bags'          => $bags,
                    'price_per_bag' => $price,
                    'line_total'    => round($bags * $price, 2),
                ];

                $this->db->insert('purchase_details', $detail_row);

                $this->update_stock_add(
                    $detail_row['product_id'],
                    $detail_row['warehouse_id'],
                    $bags,
                    $price,
                    $purchase_date,
                    $master_data['invoice_no'],
                    $id,
                    'Purchase_Edit',
                    $user_id
                );
            }

            $this->insert_accounting_entries($master_data, $id);

            if ($old_supplier_id > 0 && $old_supplier_id !== $new_supplier) {
                $this->Party_ledger_model->recalculate_party_balance($old_supplier_id);
            }
            if ($new_supplier > 0) {
                $this->Party_ledger_model->recalculate_party_balance($new_supplier);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on update');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('UPDATE', 'purchases', $id, [
                    'module_name' => 'purchase',
                    'old_values'  => [
                        'master'  => (array) $old_purchase,
                        'details' => $old_data['details'],
                    ],
                    'new_values'  => [
                        'master'  => $master_data,
                        'details' => $details_data,
                    ],
                    'description' => 'Purchase updated: ' . $master_data['invoice_no'],
                ]);
            }

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    public function delete_purchase($id)
    {
        $id = (int) $id;
        $this->last_error = null;
        $this->db->trans_begin();

        try {
            $old_data = $this->get_purchase_by_id($id);
            if (empty($old_data['purchase'])) {
                throw new Exception('Purchase not found');
            }

            $old_purchase = $old_data['purchase'];

            // Block deletion if sold or subsequent sales exist
            $this->assert_can_reverse_purchase_items($old_data['details'], $old_purchase);

            $supplier_id  = (int) $old_purchase->supplier_id;
            $warehouse_id = (int) ($old_purchase->warehouse_id ?? 1);
            $delete_date  = date('Y-m-d');
            $user_id      = (int) ($this->session->userdata('user_id') ?: 1);

            foreach ($old_data['details'] as $item) {
                $this->update_stock_subtract(
                    (int) $item->product_id,
                    (int) ($item->warehouse_id ?? $warehouse_id),
                    (float) $item->bags,
                    $delete_date,
                    $old_purchase->invoice_no,
                    $id,
                    'Purchase_Edit',
                    $user_id
                );
            }

            $this->db->where('source_id', $id)
                ->where_in('voucher_type', ['Purchase', 'Payment', 'Journal'])
                ->delete('ledger_entries');

            $this->db->where('purchase_id', $id)->delete('purchase_details');
            $this->db->where('id', $id)->delete('purchases');

            if ($supplier_id > 0) {
                $this->Party_ledger_model->recalculate_party_balance($supplier_id);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed on delete');
            }

            $this->db->trans_commit();

            if (function_exists('audit_log')) {
                audit_log('DELETE', 'purchases', $id, [
                    'module_name' => 'purchase',
                    'old_values'  => [
                        'master'  => (array) $old_purchase,
                        'details' => $old_data['details'],
                    ],
                    'description' => 'Purchase deleted: ' . $old_purchase->invoice_no,
                ]);
            }

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->last_error = $e->getMessage();
            return false;
        }
    }

    private function update_stock_add($product_id, $warehouse_id, $new_bags, $new_price, $date, $ref_no, $source_id, $movement_type, $user_id = 1)
    {
        $product_id   = (int) $product_id;
        $warehouse_id = (int) ($warehouse_id ?: 1);
        $new_bags     = round((float) $new_bags, 2);
        $new_price    = round((float) $new_price, 2);
        $add_value    = round($new_bags * $new_price, 2);

        $stock = $this->db->get_where('inventory_stocks', [
            'product_id'   => $product_id,
            'warehouse_id' => $warehouse_id,
        ])->row();

        if ($stock) {
            $old_bags  = (float) $stock->total_bags;
            $old_price = (float) $stock->avg_price_per_bag;
            $old_value = ($stock->stock_value !== null) ? (float) $stock->stock_value : round($old_bags * $old_price, 2);

            $total_bags = round($old_bags + $new_bags, 2);
            $new_value  = round($old_value + $add_value, 2);
            $avg_price  = ($total_bags > 0) ? round($new_value / $total_bags, 2) : $new_price;

            $this->db->where('id', (int) $stock->id)->update('inventory_stocks', [
                'total_bags'          => $total_bags,
                'avg_price_per_bag'   => $avg_price,
                'last_purchase_price' => $new_price,
                'stock_value'         => $new_value,
            ]);
        } else {
            $this->db->insert('inventory_stocks', [
                'product_id'          => $product_id,
                'warehouse_id'        => $warehouse_id,
                'total_bags'          => $new_bags,
                'reserved_bags'       => 0.00,
                'avg_price_per_bag'   => $new_price,
                'last_purchase_price' => $new_price,
                'last_sale_price'     => 0.00,
                'stock_value'         => $add_value,
            ]);
        }

        $this->db->insert('stock_movements', [
            'movement_date' => $date,
            'product_id'    => $product_id,
            'warehouse_id'  => $warehouse_id,
            'movement_type' => $movement_type,
            'reference_no'  => $ref_no,
            'source_id'     => (int) $source_id,
            'bags_in'       => $new_bags,
            'bags_out'      => 0.00,
            'unit_cost'     => $new_price,
            'total_value'   => $add_value,
            'narration'     => "{$movement_type} - {$ref_no}",
            'created_by'    => (int) $user_id,
        ]);
    }

    private function update_stock_subtract($product_id, $warehouse_id, $bags_to_subtract, $date, $ref_no, $source_id, $movement_type, $user_id = 1)
    {
        $product_id       = (int) $product_id;
        $warehouse_id     = (int) ($warehouse_id ?: 1);
        $bags_to_subtract = round((float) $bags_to_subtract, 2);

        $stock = $this->db->get_where('inventory_stocks', [
            'product_id'   => $product_id,
            'warehouse_id' => $warehouse_id,
        ])->row();

        if ($stock) {
            $old_bags       = (float) $stock->total_bags;
            $avg_price      = (float) $stock->avg_price_per_bag;
            $actual_sub     = round(min($old_bags, $bags_to_subtract), 2);
            $remaining_bags = round(max(0.0, $old_bags - $bags_to_subtract), 2);
            $new_value      = round($remaining_bags * $avg_price, 2);
            $sub_value      = round($actual_sub * $avg_price, 2);

            $this->db->where('id', (int) $stock->id)->update('inventory_stocks', [
                'total_bags'  => $remaining_bags,
                'stock_value' => $new_value,
            ]);

            $this->db->insert('stock_movements', [
                'movement_date' => $date,
                'product_id'    => $product_id,
                'warehouse_id'  => $warehouse_id,
                'movement_type' => $movement_type,
                'reference_no'  => $ref_no,
                'source_id'     => (int) $source_id,
                'bags_in'       => 0.00,
                'bags_out'      => $actual_sub,
                'unit_cost'     => round($avg_price, 2),
                'total_value'   => $sub_value,
                'narration'     => "Reverse {$movement_type} - {$ref_no}",
                'created_by'    => (int) $user_id,
            ]);
        }
    }

    private function insert_accounting_entries($master_data, $purchase_id)
    {
        $supplier_id       = (int) $master_data['supplier_id'];
        $sub_total         = round((float) ($master_data['items_subtotal'] ?? 0), 2);
        $transport_cost    = round((float) ($master_data['transport_charge'] ?? 0), 2);
        $labor_cost        = round((float) ($master_data['labor_charge'] ?? 0), 2);
        $paid_amount       = round((float) ($master_data['paid_amount'] ?? 0), 2);
        $adjustment_amount = round((float) ($master_data['adjustment_amount'] ?? 0), 2);
        $voucher_no        = $master_data['invoice_no'];
        $entry_date        = $master_data['purchase_date'];
        $user_id           = (int) ($master_data['created_by'] ?? 1);
        $fy_id             = $this->get_fiscal_year_id($entry_date);

        $inventory_coa_id = $this->get_coa_id('inventory_stock', 'Inventory');
        $payable_coa_id   = $this->get_coa_id('accounts_payable', 'Payable');
        $transport_coa_id = $this->get_coa_id('transport_cost', 'Expense');
        $labor_coa_id     = $this->get_coa_id('labor_cost', 'Expense');
        $adj_expense_coa  = $this->get_coa_id('purchase_adjustment', 'Expense');
        $pay_coa_id       = !empty($master_data['payment_account_id']) ? (int) $master_data['payment_account_id'] : $this->get_coa_id('cash_in_hand', 'Cash');

        $rows = [];

        if ($sub_total > 0 && $inventory_coa_id && $payable_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $inventory_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => $sub_total,
                'credit_amount'   => 0.00,
                'narration'       => 'Rice Purchase Stock - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $payable_coa_id,
                'party_id'        => $supplier_id > 0 ? $supplier_id : null,
                'party_role'      => $supplier_id > 0 ? 'Supplier' : 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $sub_total,
                'narration'       => 'Supplier Bill Payable - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($adjustment_amount != 0 && $payable_coa_id) {
            $abs_adj = round(abs($adjustment_amount), 2);
            if ($adjustment_amount > 0 && $adj_expense_coa) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Journal',
                    'account_id'      => $adj_expense_coa,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $purchase_id,
                    'debit_amount'    => $abs_adj,
                    'credit_amount'   => 0.00,
                    'narration'       => 'Purchase Adjustment (+) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Journal',
                    'account_id'      => $payable_coa_id,
                    'party_id'        => $supplier_id > 0 ? $supplier_id : null,
                    'party_role'      => $supplier_id > 0 ? 'Supplier' : 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $purchase_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $abs_adj,
                    'narration'       => 'Supplier Payable Adjustment (+) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            } elseif ($adjustment_amount < 0 && $inventory_coa_id) {
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Journal',
                    'account_id'      => $payable_coa_id,
                    'party_id'        => $supplier_id > 0 ? $supplier_id : null,
                    'party_role'      => $supplier_id > 0 ? 'Supplier' : 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $purchase_id,
                    'debit_amount'    => $abs_adj,
                    'credit_amount'   => 0.00,
                    'narration'       => 'Supplier Payable Adjustment (-) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
                $rows[] = [
                    'entry_date'      => $entry_date,
                    'fiscal_year_id'  => $fy_id,
                    'voucher_no'      => $voucher_no,
                    'voucher_type'    => 'Journal',
                    'account_id'      => $inventory_coa_id,
                    'party_id'        => null,
                    'party_role'      => 'None',
                    'reference_no'    => $voucher_no,
                    'source_id'       => $purchase_id,
                    'debit_amount'    => 0.00,
                    'credit_amount'   => $abs_adj,
                    'narration'       => 'Inventory Cost Reduction Adjustment (-) - Inv: ' . $voucher_no,
                    'approval_status' => 'approved',
                    'created_by'      => $user_id,
                ];
            }
        }

        if ($transport_cost > 0 && $transport_coa_id && $pay_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $transport_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => $transport_cost,
                'credit_amount'   => 0.00,
                'narration'       => 'Transport Cost - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $pay_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $transport_cost,
                'narration'       => 'Transport Cost Paid - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($labor_cost > 0 && $labor_coa_id && $pay_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $labor_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => $labor_cost,
                'credit_amount'   => 0.00,
                'narration'       => 'Labor Cost - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Purchase',
                'account_id'      => $pay_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $labor_cost,
                'narration'       => 'Labor Cost Paid - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if ($paid_amount > 0 && $payable_coa_id && $pay_coa_id) {
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Payment',
                'account_id'      => $payable_coa_id,
                'party_id'        => $supplier_id > 0 ? $supplier_id : null,
                'party_role'      => $supplier_id > 0 ? 'Supplier' : 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => $paid_amount,
                'credit_amount'   => 0.00,
                'narration'       => 'Instant Payment for Purchase - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
            $rows[] = [
                'entry_date'      => $entry_date,
                'fiscal_year_id'  => $fy_id,
                'voucher_no'      => $voucher_no,
                'voucher_type'    => 'Payment',
                'account_id'      => $pay_coa_id,
                'party_id'        => null,
                'party_role'      => 'None',
                'reference_no'    => $voucher_no,
                'source_id'       => $purchase_id,
                'debit_amount'    => 0.00,
                'credit_amount'   => $paid_amount,
                'narration'       => 'Cash/Bank Paid for Purchase - Inv: ' . $voucher_no,
                'approval_status' => 'approved',
                'created_by'      => $user_id,
            ];
        }

        if (!empty($rows)) {
            $this->db->insert_batch('ledger_entries', $rows);
        }

        if ($supplier_id > 0) {
            $this->Party_ledger_model->recalculate_party_balance($supplier_id);
        }
    }
}

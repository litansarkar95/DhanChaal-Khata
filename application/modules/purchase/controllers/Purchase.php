<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Purchase_model');
    }

    public function index()
    {
        $data['title']  = 'Purchase List';
        $data['active'] = 'purchase_list';

        $search         = trim((string) $this->input->get('search', TRUE));
        $data['search'] = $search;
        $all_purchases  = $this->Purchase_model->get_all_purchases($search);
        $total_rows     = count($all_purchases);

        $base_action = base_url('purchase') . ($search !== '' ? '?search=' . urlencode($search) : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination        = $this->pagination->get_data();
        $data['purchases'] = array_slice($all_purchases, (int) $pagination['offset'], (int) $pagination['per_page']);
        $data              = array_merge($data, $pagination);

        $this->render('purchase/index', $data);
    }

    public function ajax_store_supplier()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $this->load->model('parties/Party_ledger_model', 'Party_ledger_model');
        $party_data = [
            'party_name'           => trim((string) $this->input->post('name', TRUE)),
            'phone'                => trim((string) $this->input->post('contact_no', TRUE)),
            'address'              => trim((string) $this->input->post('address', TRUE)),
            'party_type'           => 'Supplier',
            'opening_balance'      => 0.00,
            'opening_balance_side' => 'Payable',
            'is_active'            => 1,
            'created_by'           => (int) ($this->session->userdata('user_id') ?: 1),
        ];

        if (empty($party_data['party_name']) || empty($party_data['phone'])) {
            echo json_encode([
                'status'  => false,
                'message' => 'Supplier name and contact number are required!',
            ]);
            return;
        }

        $insert_id = $this->Party_ledger_model->create_party_with_opening($party_data);
        if ($insert_id) {
            echo json_encode([
                'status'  => true,
                'message' => 'Supplier added successfully!',
                'data'    => [
                    'id'   => (int) $insert_id,
                    'name' => $party_data['party_name'],
                ],
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'Database insert failed!',
            ]);
        }
    }

    public function create()
    {
        $data = [
            'title'              => 'Create Purchase',
            'active'             => 'create_purchase',
            'warehouses'         => $this->Purchase_model->get_warehouses(),
            'suppliers'          => $this->Purchase_model->get_suppliers(),
            'units'              => $this->Purchase_model->get_units(),
            'products'           => $this->Purchase_model->get_products(),
            'cash_bank_accounts' => $this->Purchase_model->get_cash_bank_accounts(),
            'invoice_no'         => $this->Purchase_model->generate_next_invoice_no(date('Y-m-d')),
        ];

        $this->render('purchase/create', $data);
    }

    public function view($id)
    {
        $data = $this->Purchase_model->get_purchase_by_id((int) $id);
        if (empty($data['purchase'])) {
            show_404();
        }

        $data['title']  = 'Purchase Invoice Details';
        $data['active'] = 'purchase_list';

        $this->render('purchase/view', $data);
    }

    public function edit($id)
    {
        $data = $this->Purchase_model->get_purchase_by_id((int) $id);
        if (empty($data['purchase'])) {
            show_404();
        }

        $data['warehouses']         = $this->Purchase_model->get_warehouses();
        $data['suppliers']          = $this->Purchase_model->get_suppliers();
        $data['units']              = $this->Purchase_model->get_units();
        $data['products']           = $this->Purchase_model->get_products();
        $data['cash_bank_accounts'] = $this->Purchase_model->get_cash_bank_accounts();
        $data['title']              = 'Edit Purchase';
        $data['active']             = 'purchase_list';

        $this->render('purchase/edit', $data);
    }

    public function save()
    {
        $this->process_save_update('insert');
    }

    public function update($id)
    {
        $this->process_save_update('update', (int) $id);
    }

    private function process_save_update($action, $id = null)
    {
        $raw_date      = trim((string) $this->input->post('purchase_date', TRUE));
        $purchase_date = date('Y-m-d');
        if ($raw_date !== '') {
            $dt            = DateTime::createFromFormat('d-m-Y', $raw_date);
            $purchase_date = $dt ? $dt->format('Y-m-d') : date('Y-m-d', strtotime($raw_date));
        }

        $warehouse_id = (int) $this->input->post('warehouse_id') ?: 1;
        $supplier_id  = (int) $this->input->post('supplier_id');

        $product_ids = $this->input->post('product_id');
        $unit_ids    = $this->input->post('unit_id');
        $bags        = $this->input->post('bags');
        $prices      = $this->input->post('price_per_bag');

        $details_data = [];
        $calc_bags    = 0.0;
        $calc_sub     = 0.0;

        if (!empty($product_ids) && is_array($product_ids)) {
            $count = count($product_ids);
            for ($i = 0; $i < $count; $i++) {
                $pid = isset($product_ids[$i]) ? (int) $product_ids[$i] : 0;
                $b   = isset($bags[$i]) ? (float) $bags[$i] : 0.0;
                $p   = isset($prices[$i]) ? (float) $prices[$i] : 0.0;

                if ($pid > 0 && $b > 0) {
                    $line_total     = round($b * $p, 2);
                    $details_data[] = [
                        'product_id'    => $pid,
                        'warehouse_id'  => $warehouse_id,
                        'supplier_id'   => $supplier_id,
                        'unit_id'       => isset($unit_ids[$i]) ? (int) $unit_ids[$i] : 1,
                        'bags'          => round($b, 2),
                        'price_per_bag' => round($p, 2),
                        'line_total'    => $line_total,
                    ];
                    $calc_bags += $b;
                    $calc_sub  += $line_total;
                }
            }
        }

        $posted_sub        = (float) ($this->input->post('items_subtotal') ?? $this->input->post('sub_total_amount'));
        $items_subtotal    = round($calc_sub > 0 ? $calc_sub : $posted_sub, 2);
        $posted_bags       = (float) $this->input->post('total_bags');
        $total_bags        = round($calc_bags > 0 ? $calc_bags : $posted_bags, 2);
        $transport_charge  = round((float) ($this->input->post('transport_charge') ?? $this->input->post('transport_cost')), 2);
        $labor_charge      = round((float) ($this->input->post('labor_charge') ?? $this->input->post('labor_cost')), 2);
        $adjustment_amount = round((float) ($this->input->post('adjustment_amount') ?? $this->input->post('adjustment')), 2);
        $paid_amount       = round((float) $this->input->post('paid_amount'), 2);
        $net_total         = round($items_subtotal + $adjustment_amount, 2);

        $posted_inv = trim((string) $this->input->post('invoice_no', TRUE));
        if ($action === 'insert') {
            $invoice_no = $this->Purchase_model->generate_next_invoice_no($purchase_date);
        } else {
            $invoice_no = $posted_inv;
        }

        $transport_mode = $this->input->post('transport_mode', TRUE) ?: ($this->input->post('transport_type', TRUE) ?: 'By Truck');
        if (!in_array($transport_mode, ['By Truck', 'Self'], true)) {
            $transport_mode = 'By Truck';
        }

        $vehicle_no   = trim((string) ($this->input->post('vehicle_no', TRUE) ?? $this->input->post('truck_no', TRUE)));
        $gate_pass_no = trim((string) ($this->input->post('gate_pass_no', TRUE) ?? $this->input->post('token_no', TRUE)));
        $pay_acc_raw  = $this->input->post('payment_account_id') ?? $this->input->post('payment_coa_id');

        $master_data = [
            'purchase_date'      => $purchase_date,
            'invoice_no'         => $invoice_no,
            'warehouse_id'       => $warehouse_id,
            'supplier_id'        => $supplier_id,
            'transport_mode'     => $transport_mode,
            'vehicle_no'         => $vehicle_no !== '' ? $vehicle_no : null,
            'gate_pass_no'       => $gate_pass_no !== '' ? $gate_pass_no : null,
            'total_bags'         => $total_bags,
            'items_subtotal'     => $items_subtotal,
            'transport_charge'   => $transport_charge,
            'labor_charge'       => $labor_charge,
            'adjustment_amount'  => $adjustment_amount,
            'net_total'          => $net_total,
            'paid_amount'        => $paid_amount,
            'payment_account_id' => !empty($pay_acc_raw) ? (int) $pay_acc_raw : null,
            'narration'          => trim((string) $this->input->post('narration', TRUE)) ?: null,
            'created_by'         => (int) ($this->session->userdata('user_id') ?: 1),
        ];

        if (empty($master_data['supplier_id']) || empty($details_data)) {
            $this->session->set_flashdata('error', 'দয়া করে সাপ্লায়ার এবং অন্তত একটি প্রোডাক্টের সঠিক তথ্য দিন!');
            redirect(base_url($action === 'insert' ? 'purchase/create' : 'purchase/edit/' . $id), 'refresh');
            return;
        }

        if ($action === 'insert') {
            $result = $this->Purchase_model->insert_purchase($master_data, $details_data);
            $msg    = 'Purchase recorded successfully!';
        } else {
            $result = $this->Purchase_model->update_purchase((int) $id, $master_data, $details_data);
            $msg    = 'Purchase updated successfully!';
        }

        if ($result) {
            $this->session->set_flashdata('success', $msg);
            redirect(base_url('purchase'), 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Operation failed! Please check inputs.');
            redirect(base_url($action === 'insert' ? 'purchase/create' : 'purchase/edit/' . $id), 'refresh');
        }
    }

    public function delete($id)
    {
        $id       = (int) $id;
        $purchase = $this->db->get_where('purchases', ['id' => $id])->row();
        if (!$purchase) {
            $this->session->set_flashdata('error', 'Purchase invoice not found!');
            redirect(base_url('purchase'), 'refresh');
            return;
        }

        $deleted = $this->Purchase_model->delete_purchase($id);
        if ($deleted) {
            $this->session->set_flashdata('success', 'Purchase invoice deleted successfully, and all stock/accounts have been reversed!');
        } else {
            $db_error = $this->db->error();
            $this->session->set_flashdata('error', 'Failed to delete purchase invoice! ' . ($db_error['message'] ?? ''));
        }

        redirect(base_url('purchase'), 'refresh');
    }
}
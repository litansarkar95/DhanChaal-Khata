<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sales_model');
        $this->load->model('Party_ledger_model');
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $data['title']  = 'Sales List';
        $data['active'] = 'sales_list';

        $search         = trim((string) $this->input->get('search', TRUE));
        $data['search'] = $search;

        $all_sales  = $this->Sales_model->get_all_sales($search);
        $total_rows = count($all_sales);

        $base_action = base_url('sales') . ($search !== '' ? '?search=' . urlencode($search) : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination     = $this->pagination->get_data();
        $data['allPdt'] = array_slice($all_sales, (int) $pagination['offset'], (int) $pagination['per_page']);
        $data['sales']  = $data['allPdt'];
        $data           = array_merge($data, $pagination);

        $this->render('sales/index', $data);
    }

    public function create()
    {
        $data = [
            'title'              => 'Create Sales',
            'active'             => 'create_sales',
            'customers'          => $this->Sales_model->get_customers(),
            'brokers'            => $this->Sales_model->get_brokers(),
            'warehouses'         => $this->Sales_model->get_warehouses(),
            'products'           => $this->Sales_model->get_products(),
            'units'              => $this->Sales_model->get_units(),
            'cash_bank_accounts' => $this->Sales_model->get_cash_bank_accounts(),
            'invoice_no'         => $this->Sales_model->generate_next_invoice_no('SAL-'),
        ];

        $this->render('sales/create', $data);
    }

    public function get_stock_ajax()
    {
        $product_id   = (int) $this->input->post('product_id');
        $warehouse_id = (int) ($this->input->post('warehouse_id') ?: 1);
        $stock        = $this->Sales_model->get_product_current_stock($product_id, $warehouse_id);

        echo json_encode(['stock' => $stock]);
    }

    public function ajax_add_customer()
    {
        $name    = trim((string) $this->input->post('name', TRUE));
        $contact = trim((string) $this->input->post('contact_no', TRUE));
        $address = trim((string) $this->input->post('address', TRUE));

        if ($name === '') {
            echo json_encode(['status' => 'error', 'message' => 'Customer name is required']);
            return;
        }

        $insert_id = $this->Party_ledger_model->create_party_with_opening([
            'party_name'           => $name,
            'phone'                => $contact ?: 'N/A',
            'address'              => $address,
            'party_type'           => 'Customer',
            'opening_balance'      => 0.00,
            'opening_balance_side' => 'Receivable',
            'is_active'            => 1,
            'created_by'           => (int) ($this->session->userdata('user_id') ?: 1),
        ]);

        if ($insert_id) {
            echo json_encode(['status' => 'success', 'id' => (int) $insert_id, 'name' => $name]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function ajax_add_broker()
    {
        $name    = trim((string) $this->input->post('name', TRUE));
        $contact = trim((string) $this->input->post('contact_no', TRUE));

        if ($name === '') {
            echo json_encode(['status' => 'error', 'message' => 'Broker name is required']);
            return;
        }

        $insert_id = $this->Party_ledger_model->create_party_with_opening([
            'party_name'           => $name,
            'phone'                => $contact ?: 'N/A',
            'party_type'           => 'Broker',
            'opening_balance'      => 0.00,
            'opening_balance_side' => 'Payable',
            'is_active'            => 1,
            'created_by'           => (int) ($this->session->userdata('user_id') ?: 1),
        ]);

        if ($insert_id) {
            echo json_encode(['status' => 'success', 'id' => (int) $insert_id, 'name' => $name]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    private function clean_num($raw)
    {
        $cleaned = str_replace(',', '', trim((string) $raw));
        return is_numeric($cleaned) ? (float) $cleaned : 0.0;
    }

    private function format_db_date($raw_date)
    {
        if (!empty($raw_date) && strpos($raw_date, '-') !== false) {
            $date_parts = explode('-', trim((string) $raw_date));
            if (count($date_parts) === 3 && strlen($date_parts[0]) === 2) {
                return $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
            }
            return $raw_date;
        }

        return date('Y-m-d');
    }

    private function build_payload()
    {
        $sale_date    = $this->format_db_date($this->input->post('sale_date', TRUE));
        $invoice_no   = trim((string) $this->input->post('invoice_no', TRUE));
        $customer_id  = (int) $this->input->post('customer_id');
        $broker_id    = (int) $this->input->post('broker_id');
        $warehouse_id = (int) ($this->input->post('warehouse_id') ?: 1);

        $products       = $this->input->post('product_id');
        $units          = $this->input->post('unit_id');
        $bags           = $this->input->post('bags');
        $prices         = $this->input->post('price_per_bag');
        $labor_per_bags = $this->input->post('labor_per_bag');

        $details_data = [];
        $calc_bags    = 0.0;
        $calc_sub     = 0.0;
        $calc_labor   = 0.0;

        if (!empty($products) && is_array($products)) {
            $count = count($products);
            for ($i = 0; $i < $count; $i++) {
                $pid       = isset($products[$i]) ? (int) $products[$i] : 0;
                $b_qty     = isset($bags[$i]) ? $this->clean_num($bags[$i]) : 0.0;
                $p_prc     = isset($prices[$i]) ? $this->clean_num($prices[$i]) : 0.0;
                $l_per_bag = isset($labor_per_bags[$i]) ? $this->clean_num($labor_per_bags[$i]) : 0.0;

                if ($pid > 0 && $b_qty > 0) {
                    $row_labor      = round($b_qty * $l_per_bag, 2);
                    $row_total      = round($b_qty * $p_prc, 2);
                    $details_data[] = [
                        'product_id'    => $pid,
                        'unit_id'       => isset($units[$i]) && (int) $units[$i] > 0 ? (int) $units[$i] : 1,
                        'bags'          => round($b_qty, 2),
                        'price_per_bag' => round($p_prc, 2),
                        'cost_per_bag'  => 0.00,
                        'labor_per_bag' => round($l_per_bag, 2),
                        'total_labor'   => $row_labor,
                        'line_total'    => $row_total,
                        'profit_loss'   => 0.00,
                    ];

                    $calc_bags  += $b_qty;
                    $calc_sub   += $row_total;
                    $calc_labor += $row_labor;
                }
            }
        }

        $posted_sub       = round($this->clean_num($this->input->post('sub_total_amount')), 2);
        $items_subtotal   = round($calc_sub > 0 ? $calc_sub : $posted_sub, 2);
        $transport_charge = round($this->clean_num($this->input->post('transport_cost')), 2);
        $posted_labor     = round($this->clean_num($this->input->post('labor_cost')), 2);
        $labor_charge     = round($calc_labor > 0 ? $calc_labor : $posted_labor, 2);
        $adjustment_amt   = round($this->clean_num($this->input->post('adjustment')), 2);
        $broker_rate      = round($this->clean_num($this->input->post('broker_commission_rate')), 2);
        $calc_comm        = round($calc_bags * $broker_rate, 2);
        $posted_comm      = round($this->clean_num($this->input->post('total_broker_commission')), 2);
        $broker_comm      = ($calc_comm > 0) ? $calc_comm : $posted_comm;
        $posted_net       = round($this->clean_num($this->input->post('grand_total')), 2);
        $net_total        = round($posted_net > 0 ? $posted_net : ($items_subtotal + $transport_charge + $labor_charge + $adjustment_amt), 2);
        $received_amount  = round($this->clean_num($this->input->post('paid_amount')), 2);
        $payment_acc_id   = $this->input->post('payment_coa_id');
        $due_before_sale  = round($this->clean_num($this->input->post('previous_due')), 2);
        $transport_mode   = trim((string) ($this->input->post('transport_mode', TRUE) ?: $this->input->post('transport_type', TRUE)));

        $master_data = [
            'invoice_no'            => $invoice_no,
            'sale_date'             => $sale_date,
            'customer_id'           => $customer_id,
            'broker_id'             => $broker_id > 0 ? $broker_id : NULL,
            'warehouse_id'          => $warehouse_id,
            'transport_mode'        => $transport_mode !== '' ? $transport_mode : 'By Truck',
            'vehicle_no'            => trim((string) $this->input->post('truck_no', TRUE)) ?: NULL,
            'gate_pass_no'          => trim((string) $this->input->post('token_no', TRUE)) ?: NULL,
            'items_subtotal'        => $items_subtotal,
            'transport_charge'      => $transport_charge,
            'labor_charge'          => $labor_charge,
            'adjustment_amount'     => $adjustment_amt,
            'broker_rate'           => $broker_rate,
            'broker_commission'     => $broker_comm,
            'net_total'             => $net_total,
            'received_amount'       => $received_amount,
            'due_before_sale'       => $due_before_sale,
            'payment_account_id'    => ($received_amount > 0 && !empty($payment_acc_id)) ? (int) $payment_acc_id : NULL,
            'show_balance_on_print' => $this->input->post('show_balance_in_invoice') ? 1 : 0,
            'show_due_on_print'     => $this->input->post('show_due_in_invoice') ? 1 : 0,
            'narration'             => $this->input->post('narration', TRUE),
            'created_by'            => (int) ($this->session->userdata('user_id') ?: 1),
        ];

        return [$master_data, $details_data];
    }

    public function store()
    {
        try {
            list($master_data, $details_data) = $this->build_payload();
            $master_data['invoice_no'] = $this->Sales_model->generate_next_invoice_no('SAL-');

            if (empty($master_data['customer_id']) || empty($details_data)) {
                $this->session->set_flashdata('error', 'দয়া করে কাস্টমার এবং অন্তত একটি পণ্যের সঠিক পরিমাণ দিন!');
                redirect('sales/create');
                return;
            }

            $result = $this->Sales_model->insert_sale($master_data, $details_data);
            if ($result) {
                $this->session->set_flashdata('success', 'Sales invoice created successfully!');
                redirect('sales');
            } else {
                $this->session->set_flashdata('error', $this->session->flashdata('error') ?: 'Failed to create sales invoice!');
                redirect('sales/create');
            }
        } catch (Exception $ex) {
            $this->session->set_flashdata('error', $ex->getMessage());
            redirect('sales/create');
        }
    }

    public function view($id)
    {
        $result = $this->Sales_model->get_sale_by_id((int) $id);
        if (empty($result['sale'])) {
            show_404();
        }

        $data = [
            'title'   => 'Sales Invoice Details',
            'active'  => 'sales_list',
            'sale'    => $result['sale'],
            'details' => $result['details'],
        ];

        $this->render('sales/view', $data);
    }

    public function edit($id)
    {
        $result = $this->Sales_model->get_sale_by_id((int) $id);
        if (empty($result['sale'])) {
            show_404();
        }

        $data = [
            'active'             => 'create_sales',
            'title'              => 'Edit Sales Invoice',
            'customers'          => $this->Sales_model->get_customers(),
            'brokers'            => $this->Sales_model->get_brokers(),
            'warehouses'         => $this->Sales_model->get_warehouses(),
            'products'           => $this->Sales_model->get_products(),
            'units'              => $this->Sales_model->get_units(),
            'cash_bank_accounts' => $this->Sales_model->get_cash_bank_accounts(),
            'sale'               => $result['sale'],
            'details'            => $result['details'],
        ];

        $this->render('sales/edit', $data);
    }

    public function update($id)
    {
        try {
            $id       = (int) $id;
            $existing = $this->db->get_where('sales', ['id' => $id])->row();
            if (!$existing) {
                show_404();
            }

            list($master_data, $details_data) = $this->build_payload();
            $master_data['invoice_no'] = !empty($master_data['invoice_no']) ? $master_data['invoice_no'] : $existing->invoice_no;

            if (empty($master_data['customer_id']) || empty($details_data)) {
                $this->session->set_flashdata('error', 'দয়া করে কাস্টমার এবং অন্তত একটি পণ্যের সঠিক পরিমাণ দিন!');
                redirect('sales/edit/' . $id);
                return;
            }

            $result = $this->Sales_model->update_sale($id, $master_data, $details_data);
            if ($result) {
                $this->session->set_flashdata('success', 'Sales invoice updated successfully!');
                redirect('sales');
            } else {
                $this->session->set_flashdata('error', $this->session->flashdata('error') ?: 'Failed to update sales invoice!');
                redirect('sales/edit/' . $id);
            }
        } catch (Exception $ex) {
            $this->session->set_flashdata('error', $ex->getMessage());
            redirect('sales/edit/' . $id);
        }
    }

    public function delete($id)
    {
        $result = $this->Sales_model->delete_sale((int) $id);
        if ($result) {
            $this->session->set_flashdata('success', 'Sales invoice deleted and stock/ledger reversed successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete sales invoice!');
        }

        redirect('sales');
    }
}
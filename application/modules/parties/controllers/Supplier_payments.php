<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_payments extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Supplier_payment_model');
    }

    public function index()
    {
        $data['title'] = 'Supplier Payments';
        $data['active'] = 'supplier_payments';

        $filters = [
            'q'              => trim((string) $this->input->get('q', true)),
            'from_date'      => trim((string) $this->input->get('from_date', true)),
            'to_date'        => trim((string) $this->input->get('to_date', true)),
            'payment_type'   => trim((string) $this->input->get('payment_type', true)),
            'pay_account_id' => trim((string) $this->input->get('pay_account_id', true)),
        ];
        $data['filters'] = $filters;

        $total_rows = $this->Supplier_payment_model->count_payments($filters);
        $query_params = http_build_query(array_filter($filters, function ($v) {
            return $v !== '';
        }));
        $base_action = site_url('parties/supplier_payments') . ($query_params ? '?' . $query_params : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination = $this->pagination->get_data();
        $data['payments'] = $this->Supplier_payment_model->get_payments(
            $pagination['per_page'],
            $pagination['offset'],
            $filters
        );
        $data['accounts'] = $this->_form_dropdowns()['accounts'];
        $data = array_merge($data, $pagination);

        $this->render('supplier_payments/index', $data);
    }

    public function create()
    {
        $data = $this->_form_dropdowns();
        $data['title'] = 'Supplier Payments';
        $data['active'] = 'supplier_payments';
        $data['payment_no'] = $this->Supplier_payment_model->generate_payment_no();
        $this->render('supplier_payments/form', $data);
    }

    public function store()
    {
        $this->_set_rules();
        if ($this->form_validation->run() === FALSE) {
            return $this->create();
        }

        $id = $this->Supplier_payment_model->create_payment($this->_post_data());
        if ($id) {
            $this->session->set_flashdata('success', 'সাপ্লায়ার পেমেন্ট সংরক্ষণ ও লেজার আপডেট হয়েছে।');
            redirect(base_url() . "parties/supplier_payments", "refresh");
        } else {
            $this->session->set_flashdata('error', 'পেমেন্ট সংরক্ষণ করা যায়নি।');
            redirect(base_url() . "parties/supplier_payments/create", "refresh");
        }
    }

    public function edit($id)
    {
        $payment = $this->Supplier_payment_model->get_payment((int) $id);
        if (!$payment) {
            show_404();
        }

        $data = $this->_form_dropdowns();
        $data['title'] = 'Supplier Payments';
        $data['active'] = 'supplier_payments';
        $data['payment'] = $payment;
        $this->render('supplier_payments/form', $data);
    }

    public function update($id)
    {
        $id = (int) $id;
        $payment = $this->Supplier_payment_model->get_payment($id);
        if (!$payment) {
            show_404();
        }

        $this->_set_rules();
        if ($this->form_validation->run() === FALSE) {
            $data = $this->_form_dropdowns();
            $data['payment'] = $payment;
            return $this->edit($id);
        }

        $ok = $this->Supplier_payment_model->update_payment($id, $this->_post_data());
        if ($ok) {
            $this->session->set_flashdata('success', 'সাপ্লায়ার পেমেন্ট আপডেট ও ব্যালেন্স পুনরায় হিসাব হয়েছে।');
            redirect(base_url() . "parties/supplier_payments", "refresh");
        } else {
            $this->session->set_flashdata('error', 'পেমেন্ট আপডেট করা যায়নি।');
            redirect('parties/supplier_payments/edit/' . $id);
        }
    }

    public function delete($id)
    {
        $ok = $this->Supplier_payment_model->delete_payment((int) $id);
        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'পেমেন্ট ডিলিট ও ব্যালেন্স আপডেট হয়েছে।' : 'ডিলিট করা যায়নি।'
        );
        redirect(base_url() . "parties/supplier_payments", "refresh");
    }

    private function _form_dropdowns()
    {
        $suppliers = $this->db->where_in('party_type', ['Supplier', 'Both'])
            ->where('is_active', 1)
            ->order_by('party_name', 'ASC')
            ->get('parties')
            ->result();

        $accounts = $this->db->where('is_posting_allowed', 1)
            ->where('is_active', 1)
            ->where_in('system_tag', ['Cash', 'Bank'])
            ->order_by('account_name', 'ASC')
            ->get('chart_of_accounts')
            ->result();

        return [
            'suppliers' => $suppliers,
            'accounts'  => $accounts,
        ];
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'required|trim');
        $this->form_validation->set_rules('supplier_id', 'Supplier', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('pay_account_id', 'Payment Account', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('payment_type', 'Payment Type', 'required|in_list[Due_Payment,Advance]');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric|greater_than[0]');
    }

    private function _post_data()
    {
        return [
            'payment_no'     => $this->input->post('payment_no', TRUE),
            'payment_date'   => $this->input->post('payment_date', TRUE),
            'supplier_id'    => (int) $this->input->post('supplier_id'),
            'pay_account_id' => (int) $this->input->post('pay_account_id'),
            'payment_type'   => $this->input->post('payment_type', TRUE),
            'amount'         => $this->input->post('amount', TRUE),
            'narration'      => $this->input->post('narration', TRUE),
            'created_by'     => (int) ($this->session->userdata('user_id') ?: 1),
        ];
    }
}
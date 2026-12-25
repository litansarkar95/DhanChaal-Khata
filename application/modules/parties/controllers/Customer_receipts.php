<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_receipts extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('customer_receipt_model');
    }

  public function index()
{
    $data['title']  = 'Customer Receipts';
    $data['active'] = 'customer_receipts';

    $filters = [
        'q'                  => trim((string) $this->input->get('q', true)),
        'from_date'          => trim((string) $this->input->get('from_date', true)),
        'to_date'            => trim((string) $this->input->get('to_date', true)),
        'receipt_type'       => trim((string) $this->input->get('receipt_type', true)),
        'receive_account_id' => trim((string) $this->input->get('receive_account_id', true)),
    ];
    $data['filters'] = $filters;

    $total_rows   = $this->customer_receipt_model->count_receipts($filters);
    $query_params = http_build_query(array_filter($filters, function ($v) {
        return $v !== '';
    }));
    $base_action  = site_url('parties/customer_receipts') . ($query_params ? '?' . $query_params : '');

    $this->pagination->initialize([
        'total_rows' => $total_rows,
        'per_page'   => 10,
        'action'     => $base_action,
        'page_field' => 'page',
        'label'      => 'entries',
    ]);

    $pagination       = $this->pagination->get_data();
    $data['receipts'] = $this->customer_receipt_model->get_receipts(
        $pagination['per_page'],
        $pagination['offset'],
        $filters
    );
    $data['accounts'] = $this->_form_dropdowns()['accounts'];
    $data             = array_merge($data, $pagination);

    $this->render('customer_receipts/index', $data);
}

    public function create()
    {
       $data = array( );
       $data = $this->_form_dropdowns();
       $data['title']  = 'customer_receipt_model';
       $data['active'] = 'customer_receipts' ;
       $data['receipt_no'] = $this->customer_receipt_model->generate_receipt_no();
       
       $this->render('customer_receipts/form', $data);
    }

    public function store()
    {
        $this->_set_rules();
        if ($this->form_validation->run() === FALSE) {
            return $this->create();
        }

        $id = $this->customer_receipt_model->create_receipt($this->_post_data());
        if ($id) {
            $this->session->set_flashdata('success', 'কাস্টমার রিসিট সংরক্ষণ ও লেজার আপডেট হয়েছে।');
            redirect(base_url() . "parties/customer_receipts", "refresh");
        } else {
            $this->session->set_flashdata('error', 'রিসিট সংরক্ষণ করা যায়নি।');
            redirect(base_url() . "parties/customer_receipts/create", "refresh");
        }
    }

    public function edit($id)
    {
        $receipt = $this->customer_receipt_model->get_receipt((int)$id);
        if (!$receipt) {
            show_404();
        }
       $data = array( );
       $data = $this->_form_dropdowns();
       $data['title']  = 'customer_receipt_model';
       $data['active'] = 'customer_receipts' ;
        $data['receipt'] = $receipt;
        $this->render('customer_receipts/form', $data);
    }

    public function update($id)
    {
        $id = (int)$id;
        $receipt = $this->customer_receipt_model->get_receipt($id);
        if (!$receipt) {
            show_404();
        }

        $this->_set_rules();
        if ($this->form_validation->run() === FALSE) {
            $data = $this->_form_dropdowns();
            $data['receipt'] = $receipt;
            return $this->edit($id);
        }

        $ok = $this->customer_receipt_model->update_receipt($id, $this->_post_data());
        if ($ok) {
            $this->session->set_flashdata('success', 'কাস্টমার রিসিট আপডেট ও ব্যালেন্স পুনরায় হিসাব হয়েছে।');
             redirect(base_url() . "parties/customer_receipts", "refresh");
        } else {
            $this->session->set_flashdata('error', 'রিসিট আপডেট করা যায়নি।');
            redirect('parties/customer_receipts/edit/' . $id);
        }
    }

    public function delete($id)
    {
        $ok = $this->customer_receipt_model->delete_receipt((int)$id);
        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'রিসিট ডিলিট ও ব্যালেন্স আপডেট হয়েছে।' : 'ডিলিট করা যায়নি।');
         redirect(base_url() . "parties/customer_receipts", "refresh");
    }

    private function _form_dropdowns()
    {
        $customers = $this->db->where_in('party_type', ['Customer', 'Both'])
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
            'customers' => $customers,
            'accounts'  => $accounts
        ];
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('receipt_date', 'Receipt Date', 'required|trim');
        $this->form_validation->set_rules('customer_id', 'Customer', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('receive_account_id', 'Receive Account', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('receipt_type', 'Receipt Type', 'required|in_list[Due,Advance]');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric|greater_than[0]');
    }

    private function _post_data()
    {
        return [
            'receipt_no'         => $this->input->post('receipt_no', TRUE),
            'receipt_date'       => $this->input->post('receipt_date', TRUE),
            'customer_id'        => (int)$this->input->post('customer_id'),
            'receive_account_id' => (int)$this->input->post('receive_account_id'),
            'receipt_type'       => $this->input->post('receipt_type', TRUE),
            'amount'             => $this->input->post('amount', TRUE) ,
            'narration'          => $this->input->post('narration', TRUE),
            'created_by'         => (int)($this->session->userdata('user_id') ?: 1)
        ];
    }
}
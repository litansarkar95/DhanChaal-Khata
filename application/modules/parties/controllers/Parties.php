<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parties extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('party_ledger_model');
    }

   public function index()
{
    $data['title']  = 'Party List';
    $data['active'] = 'parties_list';

    $filters = [
        'q'          => trim((string) $this->input->get('q', true)),
        'party_type' => trim((string) $this->input->get('party_type', true)),
        'is_active'  => trim((string) $this->input->get('is_active', true)),
    ];
    $data['filters'] = $filters;

    $total_rows = $this->party_ledger_model->count_parties($filters);

    $query_params = http_build_query(array_filter($filters, function ($v) {
        return $v !== '';
    }));
    $base_action = base_url('parties') . ($query_params ? '?' . $query_params : '');

    $this->pagination->initialize([
        'total_rows' => $total_rows,
        'per_page'   => 10,
        'action'     => $base_action,
        'page_field' => 'page',
        'label'      => 'entries',
    ]);

    $pagination = $this->pagination->get_data();
    $data['allPdt'] = $this->party_ledger_model->get_parties(
        $pagination['per_page'],
        $pagination['offset'],
        $filters
    );
    $data = array_merge($data, $pagination);

    $this->render('parties/index', $data);
}

    public function create()
    {
       $data = array( );
       $data['title']  = 'Create New Parties';
       $data['active'] = 'create_parties' ;
       $this->render('parties/form', $data);
    }

    public function store()
    {
        $this->_set_validation_rules();

        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('parties/form');
        }

        $post = $this->_collect_post_data();
        $party_id = $this->party_ledger_model->create_party_with_opening($post);

        if ($party_id) {
            $this->session->set_flashdata('success', 'পার্টি ও ওপেনিং ব্যালেন্স সফলভাবে সংরক্ষণ হয়েছে।');
            redirect(base_url() . "parties/create", "refresh");
        } else {
            $this->session->set_flashdata('error', 'পার্টি সংরক্ষণ করা যায়নি; Chart of Accounts যাচাই করুন।');
            redirect(base_url() . "parties/create", "refresh");
        }
    }

    public function edit($id)
    {
        $party = $this->db->get_where('parties', ['id' => (int)$id])->row();
        if (!$party) {
            show_404();
        }
       $data = array( );
       $data['title']  = 'Edit  Parties';
       $data['active'] = 'create_parties' ;
       $data['party'] = $party;
       $this->render('parties/form', $data);

    
    }

    public function update($id)
    {
        $id = (int)$id;
        $party = $this->db->get_where('parties', ['id' => $id])->row();
        if (!$party) {
            show_404();
        }

        $this->_set_validation_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['party'] = $party;
            return $this->load->view('parties/form', $data);
        }

        $post = $this->_collect_post_data();
        $updated = $this->party_ledger_model->update_party_with_opening($id, $post);

        if ($updated) {
            $this->session->set_flashdata('success', 'পার্টি আপডেট হয়েছে এবং ওপেনিং ব্যালেন্স অনুযায়ী কারেন্ট ব্যালেন্স হিসাব করা হয়েছে।');
            redirect(base_url() . "parties", "refresh");
        } else {
            $this->session->set_flashdata('error', 'পার্টি আপডেট করা যায়নি।');
            redirect(base_url() . "parties/edit/$id", "refresh");
        }
    }

    public function delete($id)
    {
        $result = $this->party_ledger_model->delete_party_safe((int)$id);
        $this->session->set_flashdata($result['status'] ? 'success' : 'error', $result['message']);
     
        redirect(base_url() . "parties", "refresh");
    }

    private function _set_validation_rules()
    {
        $this->form_validation->set_rules('party_name', 'Party Name', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('party_type', 'Party Type', 'required|in_list[Customer,Supplier,Both,Broker]');
        $this->form_validation->set_rules('opening_balance', 'Opening Balance', 'numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('opening_balance_side', 'Opening Side', 'required|in_list[Receivable,Payable]');
    }

    private function _collect_post_data()
    {
        return [
            'party_name'           => $this->input->post('party_name', TRUE),
            'phone'                => $this->input->post('phone', TRUE),
            'party_type'           => $this->input->post('party_type', TRUE),
            'opening_balance'      => (float)$this->input->post('opening_balance'),
            'opening_balance_side' => $this->input->post('opening_balance_side', TRUE),
            'opening_date'         => $this->input->post('opening_date', TRUE) ?: date('Y-m-d'),
            'is_active'              => $this->input->post('is_active', TRUE),
            'address'              => $this->input->post('address', TRUE),
            'created_by'           => (int)($this->session->userdata('user_id') ?: 1)
        ];
    }
}
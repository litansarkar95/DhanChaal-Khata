<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('product_model');
    }

    public function index()
    {
        $data['title']  = 'Products List';
        $data['active'] = 'products_list';

        $filters = [
            'q'         => trim((string) $this->input->get('q', true)),
            'unit_id'   => trim((string) $this->input->get('unit_id', true)),
            'is_active' => trim((string) $this->input->get('is_active', true)),
        ];
        $data['filters'] = $filters;
        $data['units']   = $this->product_model->get_active_units();

        $total_rows   = $this->product_model->count_products($filters);
        $query_params = http_build_query(array_filter($filters, function ($v) {
            return $v !== '';
        }));
        $base_action = base_url('products') . ($query_params ? '?' . $query_params : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination     = $this->pagination->get_data();
        $data['allPdt'] = $this->product_model->get_products(
            $pagination['per_page'],
            $pagination['offset'],
            $filters
        );
        $data = array_merge($data, $pagination);

        $this->render('products/index', $data);
    }

    public function create()
    {
        $data = [
            'title'  => 'Create New Product',
            'active' => 'create_product',
            'units'  => $this->product_model->get_active_units(),
        ];
        $this->render('products/form', $data);
    }

    public function store()
    {
        $this->_set_validation_rules();
        if ($this->form_validation->run() === FALSE) {
            $data = [
                'title'  => 'Create New Product',
                'active' => 'create_product',
                'units'  => $this->product_model->get_active_units(),
            ];
            return $this->render('products/form', $data);
        }

        $post       = $this->_collect_post_data();
        $product_id = $this->product_model->create_product($post);

        if ($product_id) {
            $this->session->set_flashdata('success', 'প্রোডাক্ট সফলভাবে সংরক্ষণ হয়েছে।');
            redirect(base_url('products/create'), 'refresh');
        } else {
            $this->session->set_flashdata('error', 'প্রোডাক্ট সংরক্ষণ করা যায়নি।');
            redirect(base_url('products/create'), 'refresh');
        }
    }

    public function edit($id)
    {
        $product = $this->product_model->get_product_by_id((int) $id);
        if (!$product) {
            show_404();
        }

        $data = [
            'title'   => 'Edit Product',
            'active'  => 'create_product',
            'product' => $product,
            'units'   => $this->product_model->get_active_units(),
        ];
        $this->render('products/form', $data);
    }

    public function update($id)
    {
        $id      = (int) $id;
        $product = $this->product_model->get_product_by_id($id);
        if (!$product) {
            show_404();
        }

        $this->_set_validation_rules($id);
        if ($this->form_validation->run() === FALSE) {
            $data = [
                'title'   => 'Edit Product',
                'active'  => 'create_product',
                'product' => $product,
                'units'   => $this->product_model->get_active_units(),
            ];
            return $this->render('products/form', $data);
        }

        $post    = $this->_collect_post_data();
        $updated = $this->product_model->update_product($id, $post);

        if ($updated) {
            $this->session->set_flashdata('success', 'প্রোডাক্ট সফলভাবে আপডেট হয়েছে।');
            redirect(base_url('products'), 'refresh');
        } else {
            $this->session->set_flashdata('error', 'প্রোডাক্ট আপডেট করা যায়নি।');
            redirect(base_url("products/edit/$id"), 'refresh');
        }
    }

    public function delete($id)
    {
        $result = $this->product_model->delete_product((int) $id);
        $this->session->set_flashdata($result['status'] ? 'success' : 'error', $result['message']);
        redirect(base_url('products'), 'refresh');
    }

    private function _set_validation_rules($ignore_id = 0)
    {
        $code_rule = 'trim|max_length[50]';
        if ($ignore_id > 0) {
            $code_rule .= '|edit_unique[products.product_code.' . (int) $ignore_id . ']';
        } else {
            $code_rule .= '|is_unique[products.product_code]';
        }

        $this->form_validation->set_rules('product_code', 'Product Code', $code_rule);
        $this->form_validation->set_rules('product_name', 'Product Name', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('unit_id', 'Unit', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('default_purchase_price', 'Purchase Price', 'numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('default_sale_price', 'Sale Price', 'numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('description', 'Description', 'trim');
    }

    private function _collect_post_data()
    {
        $is_active_raw = $this->input->post('is_active', TRUE);
        $is_active     = ($is_active_raw === NULL || $is_active_raw === '') ? 1 : (int) $is_active_raw;

        return [
            'product_code'           => trim((string) $this->input->post('product_code', TRUE)),
            'product_name'           => trim((string) $this->input->post('product_name', TRUE)),
            'unit_id'                => (int) $this->input->post('unit_id', TRUE),
            'default_purchase_price' => (float) $this->input->post('default_purchase_price', TRUE),
            'default_sale_price'     => (float) $this->input->post('default_sale_price', TRUE),
            'description'            => trim((string) $this->input->post('description', TRUE)) ?: null,
            'is_active'              => $is_active,
        ];
    }
}
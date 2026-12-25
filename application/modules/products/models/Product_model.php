<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
    private $table = 'products';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _apply_filters(array $filters = [])
    {
        if (!empty($filters['unit_id'])) {
            $this->db->where('p.unit_id', (int) $filters['unit_id']);
        }

        if (isset($filters['is_active']) && ($filters['is_active'] === '1' || $filters['is_active'] === '0')) {
            $this->db->where('p.is_active', (int) $filters['is_active']);
        }

        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                ->like('p.product_name', $q)
                ->or_like('p.product_code', $q)
                ->or_like('u.unit_name', $q)
                ->or_like('u.short_name', $q)
                ->group_end();
        }
    }

    public function count_products(array $filters = [])
    {
        $this->db->from($this->table . ' p')
            ->join('units u', 'u.id = p.unit_id', 'left');
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_products($limit = 10, $offset = 0, array $filters = [])
    {
        $this->db->select('p.*, u.unit_name, u.short_name')
            ->from($this->table . ' p')
            ->join('units u', 'u.id = p.unit_id', 'left');
        $this->_apply_filters($filters);
        $this->db->order_by('p.id', 'DESC');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }

    public function get_product_by_id($id)
    {
        return $this->db->select('p.*, u.unit_name, u.short_name')
            ->from($this->table . ' p')
            ->join('units u', 'u.id = p.unit_id', 'left')
            ->where('p.id', (int) $id)
            ->get()
            ->row();
    }

    public function get_active_units()
    {
        if (!$this->db->table_exists('units')) {
            return [];
        }
        return $this->db->from('units')
            ->where('is_active', 1)
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    public function create_product(array $data)
    {
        $this->db->trans_start();

        $insert_data = [
            'product_code'           => !empty($data['product_code']) ? $data['product_code'] : null,
            'product_name'           => $data['product_name'],
            'unit_id'                => (int) $data['unit_id'],
            'default_purchase_price' => round((float) ($data['default_purchase_price'] ?? 0), 2),
            'default_sale_price'     => round((float) ($data['default_sale_price'] ?? 0), 2),
            'description'            => $data['description'] ?? null,
            'is_active'              => isset($data['is_active']) ? (int) $data['is_active'] : 1,
        ];

        $this->db->insert($this->table, $insert_data);
        $product_id = (int) $this->db->insert_id();

        $this->db->trans_complete();

        $ok = (bool) $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('INSERT', $this->table, $product_id, [
                'module_name' => 'product',
                'new_values'  => $insert_data,
                'description' => 'New product created: ' . $insert_data['product_name'],
            ]);
        }

        return $ok ? $product_id : false;
    }

    public function update_product($id, array $data)
    {
        $id      = (int) $id;
        $product = $this->db->get_where($this->table, ['id' => $id])->row();
        if (!$product) {
            return false;
        }

        $this->db->trans_start();

        $update_data = [
            'product_code'           => array_key_exists('product_code', $data)
                ? (!empty($data['product_code']) ? $data['product_code'] : null)
                : $product->product_code,
            'product_name'           => $data['product_name'] ?? $product->product_name,
            'unit_id'                => isset($data['unit_id']) ? (int) $data['unit_id'] : (int) $product->unit_id,
            'default_purchase_price' => isset($data['default_purchase_price'])
                ? round((float) $data['default_purchase_price'], 2)
                : (float) $product->default_purchase_price,
            'default_sale_price'     => isset($data['default_sale_price'])
                ? round((float) $data['default_sale_price'], 2)
                : (float) $product->default_sale_price,
            'description'            => array_key_exists('description', $data) ? $data['description'] : $product->description,
            'is_active'              => array_key_exists('is_active', $data) ? (int) $data['is_active'] : (int) $product->is_active,
        ];

        $this->db->where('id', $id)->update($this->table, $update_data);
        $this->db->trans_complete();

        $ok = (bool) $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('UPDATE', $this->table, $id, [
                'module_name' => 'product',
                'old_values'  => (array) $product,
                'new_values'  => $update_data,
                'description' => 'Product updated: ' . $update_data['product_name'],
            ]);
        }

        return $ok;
    }

    public function delete_product($id)
    {
        $id      = (int) $id;
        $product = $this->db->get_where($this->table, ['id' => $id])->row();
        if (!$product) {
            return [
                'status'  => false,
                'message' => 'প্রোডাক্ট খুঁজে পাওয়া যায়নি।',
            ];
        }

        $this->db->trans_start();
        $this->db->where('id', $id)->delete($this->table);
        $this->db->trans_complete();

        $ok = (bool) $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('DELETE', $this->table, $id, [
                'module_name' => 'product',
                'old_values'  => (array) $product,
                'description' => 'Product deleted: ' . $product->product_name,
            ]);
        }

        return [
            'status'  => $ok,
            'message' => $ok ? 'প্রোডাক্ট ডিলিট হয়েছে।' : 'ডিলিট করা যায়নি।',
        ];
    }
}
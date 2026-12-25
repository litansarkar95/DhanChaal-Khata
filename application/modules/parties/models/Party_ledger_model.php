<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Party_ledger_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
private $table = 'parties';

    private function _apply_filters(array $filters = [])
    {
        if (!empty($filters['party_type'])) {
            $this->db->where('party_type', $filters['party_type']);
        }

        if (isset($filters['is_active']) && ($filters['is_active'] === '1' || $filters['is_active'] === '0')) {
            $this->db->where('is_active', (int) $filters['is_active']);
        }

        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                     ->like('party_name', $q)
                     ->or_like('phone', $q)
                     ->group_end();
        }
    }

    public function count_parties(array $filters = [])
    {
        $this->db->from($this->table);
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_parties($limit = 10, $offset = 0, array $filters = [])
    {
        $this->db->from($this->table);
        $this->_apply_filters($filters);
        $this->db->order_by('id', 'DESC');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }
    /**
     * Signed balance: Receivable = +amount, Payable = -amount
     */
    private function to_signed($amount, $side)
    {
        $amt = abs((float)$amount);
        return ($side === 'Payable') ? -$amt : $amt;
    }

    private function from_signed($signed)
    {
        $val = (float)$signed;
        return [
            'balance' => round(abs($val), 2),
            'side'    => ($val < 0) ? 'Payable' : 'Receivable'
        ];
    }

    /**
     * Party type ও side অনুযায়ী সঠিক COA account_id বের করা
     */
    public function resolve_party_coa_id($party_type, $side)
    {
        $slug = null;

        if ($party_type === 'Customer') {
            $slug = ($side === 'Payable') ? 'advance_from_customers' : 'accounts_receivable';
        } elseif ($party_type === 'Supplier') {
            $slug = ($side === 'Receivable') ? 'advance_to_suppliers' : 'accounts_payable';
        } elseif ($party_type === 'Both') {
            $slug = ($side === 'Payable') ? 'accounts_payable' : 'accounts_receivable';
        } elseif ($party_type === 'Broker') {
            $slug = ($side === 'Receivable') ? 'advance_to_brokers' : 'broker_payable';
        }

        $row = $this->db->get_where('chart_of_accounts', ['account_slug' => $slug, 'is_active' => 1])->row();
        return $row ? (int)$row->id : null;
    }

    private function get_opening_equity_coa_id()
    {
        $row = $this->db->get_where('chart_of_accounts', ['account_slug' => 'opening_balance_equity', 'is_active' => 1])->row();
        return $row ? (int)$row->id : null;
    }

    private function get_active_fiscal_year_id($date)
    {
        $row = $this->db->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->where('is_closed', 0)
            ->get('fiscal_years')
            ->row();
        return $row ? (int)$row->id : null;
    }

    /**
     * Opening Balance-এর ডাবল-এন্ট্রি (OPN-...) সিঙ্ক করা
     */
   private function sync_opening_ledger($party_id, $party_name, $party_type, $opening_amount, $opening_side, $entry_date, $user_id = 1)
{
    $party_id   = (int) $party_id;
    $voucher_no = 'OPN-' . date('Y', strtotime($entry_date)) . '-' . str_pad($party_id, 4, '0', STR_PAD_LEFT);

    // আগের Opening_Balance-এর Party row এবং Equity Offset row—উভয়টিই ডিলিট করা
    $this->db->group_start()
             ->where('party_id', $party_id)
             ->or_where('source_id', $party_id)
             ->group_end()
             ->where('voucher_type', 'Opening_Balance')
             ->delete('ledger_entries');

    $amt = round(abs((float) $opening_amount), 2);
    if ($amt <= 0) {
        return true;
    }

    $party_coa_id  = $this->resolve_party_coa_id($party_type, $opening_side);
    $equity_coa_id = $this->get_opening_equity_coa_id();
    if (!$party_coa_id || !$equity_coa_id) {
        return false;
    }

    $fy_id = $this->get_active_fiscal_year_id($entry_date);
    $role  = ($party_type === 'Both') ? (($opening_side === 'Payable') ? 'Supplier' : 'Customer') : $party_type;

    if ($opening_side === 'Receivable') {
        $party_dr = $amt;
        $party_cr = 0.00;
        $eq_dr    = 0.00;
        $eq_cr    = $amt;
    } else {
        $party_dr = 0.00;
        $party_cr = $amt;
        $eq_dr    = $amt;
        $eq_cr    = 0.00;
    }

    $entries = [
        [
            'entry_date'      => $entry_date,
            'fiscal_year_id'  => $fy_id,
            'voucher_no'      => $voucher_no,
            'voucher_type'    => 'Opening_Balance',
            'account_id'      => $party_coa_id,
            'party_id'        => $party_id,
            'party_role'      => $role,
            'reference_no'    => $voucher_no,
            'source_id'       => $party_id,
            'debit_amount'    => $party_dr,
            'credit_amount'   => $party_cr,
            'narration'       => "Opening Balance ({$opening_side}) for {$party_name}",
            'approval_status' => 'approved',
            'created_by'      => (int) $user_id
        ],
        [
            'entry_date'      => $entry_date,
            'fiscal_year_id'  => $fy_id,
            'voucher_no'      => $voucher_no,
            'voucher_type'    => 'Opening_Balance',
            'account_id'      => $equity_coa_id,
            'party_id'        => null,
            'party_role'      => 'None',
            'reference_no'    => $voucher_no,
            'source_id'       => $party_id,
            'debit_amount'    => $eq_dr,
            'credit_amount'   => $eq_cr,
            'narration'       => "Opening Balance Equity Offset for {$party_name}",
            'approval_status' => 'approved',
            'created_by'      => (int) $user_id
        ]
    ];

    return $this->db->insert_batch('ledger_entries', $entries);
}

    public function recalculate_party_balance($party_id)
    {
        $party = $this->db->get_where('parties', ['id' => (int)$party_id])->row();
        if (!$party) {
            return false;
        }

        $opening_signed = $this->to_signed($party->opening_balance, $party->opening_balance_side);

        // Opening_Balance বাদ দিয়ে বাকি approved লেজার এন্ট্রির নিট প্রভাব (Debit - Credit)
        $row = $this->db->select('COALESCE(SUM(debit_amount - credit_amount), 0) AS net_txn')
            ->where('party_id', (int)$party_id)
            ->where('voucher_type !=', 'Opening_Balance')
            ->where('approval_status', 'approved')
            ->get('ledger_entries')
            ->row();

        $txn_signed   = $row ? (float)$row->net_txn : 0.00;
        $total_signed = $opening_signed + $txn_signed;
        $formatted    = $this->from_signed($total_signed);

        return $this->db->where('id', (int)$party_id)->update('parties', [
            'current_balance'      => $formatted['balance'],
            'current_balance_side' => $formatted['side']
        ]);
    }

    public function create_party_with_opening(array $data)
    {
        $this->db->trans_start();

        $opn_amt  = round(abs((float)($data['opening_balance'] ?? 0)), 2);
        $opn_side = (($data['opening_balance_side'] ?? 'Receivable') === 'Payable') ? 'Payable' : 'Receivable';

        $party_insert = [
            'party_code'           => $data['party_code'] ?? null,
            'party_name'           => $data['party_name'],
            'phone'                => $data['phone'],
            'email'                => $data['email'] ?? null,
            'party_type'           => $data['party_type'] ?? 'Customer',
            'commission_type'      => $data['commission_type'] ?? 'Per_Bag',
            'commission_rate'      => (float)($data['commission_rate'] ?? 0),
            'business_name'        => $data['business_name'] ?? null,
            'address'              => $data['address'] ?? null,
            'opening_balance'      => $opn_amt,
            'opening_balance_side' => $opn_side,
            'current_balance'      => $opn_amt,
            'current_balance_side' => $opn_side,
            'is_active'            => 1,
            'created_by'           => (int)($data['created_by'] ?? 1)
        ];

        $this->db->insert('parties', $party_insert);
        $party_id = (int)$this->db->insert_id();

        $entry_date = $data['opening_date'] ?? date('Y-m-d');
        $this->sync_opening_ledger($party_id, $party_insert['party_name'], $party_insert['party_type'], $opn_amt, $opn_side, $entry_date, $party_insert['created_by']);
        $this->recalculate_party_balance($party_id);

        $this->db->trans_complete();

        if ($this->db->trans_status() && function_exists('audit_log')) {
            audit_log('INSERT', 'parties', $party_id, [
                'module_name' => 'party',
                'new_values'  => $party_insert,
                'description' => 'New party created: ' . $party_insert['party_name'],
            ]);
        }

        return $this->db->trans_status() ? $party_id : false;
    }

    public function update_party_with_opening($party_id, array $data)
    {
        $party = $this->db->get_where('parties', ['id' => (int)$party_id])->row();
        if (!$party) {
            return false;
        }

        $this->db->trans_start();

        $opn_amt  = isset($data['opening_balance']) ? round(abs((float)$data['opening_balance']), 2) : (float)$party->opening_balance;
        $opn_side = isset($data['opening_balance_side']) ? (($data['opening_balance_side'] === 'Payable') ? 'Payable' : 'Receivable') : $party->opening_balance_side;
        $p_name   = $data['party_name'] ?? $party->party_name;
        $p_type   = $data['party_type'] ?? $party->party_type;

        $update_data = [
            'party_name'           => $p_name,
            'phone'                => $data['phone'] ?? $party->phone,
            'email'                => array_key_exists('email', $data) ? $data['email'] : $party->email,
            'party_type'           => $p_type,
            'commission_type'      => $data['commission_type'] ?? $party->commission_type,
            'commission_rate'      => isset($data['commission_rate']) ? (float)$data['commission_rate'] : $party->commission_rate,
            'business_name'        => array_key_exists('business_name', $data) ? $data['business_name'] : $party->business_name,
            'is_active'            => array_key_exists('is_active', $data) ? $data['is_active'] : $party->is_active,
            'address'              => array_key_exists('address', $data) ? $data['address'] : $party->address,
            'opening_balance'      => $opn_amt,
            'opening_balance_side' => $opn_side
        ];

        $this->db->where('id', (int)$party_id)->update('parties', $update_data);

        $entry_date = $data['opening_date'] ?? date('Y-m-d', strtotime($party->created_at));
        $user_id    = (int)($data['created_by'] ?? $party->created_by ?? 1);

        $this->sync_opening_ledger($party_id, $p_name, $p_type, $opn_amt, $opn_side, $entry_date, $user_id);
        $this->recalculate_party_balance($party_id);

        $this->db->trans_complete();

        $ok = $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('UPDATE', 'parties', (int) $party_id, [
                'module_name' => 'party',
                'old_values'  => (array) $party,
                'new_values'  => $update_data,
                'description' => 'Party updated: ' . $p_name,
            ]);
        }

        return $ok;
    }

public function delete_party_safe($party_id)
{
    $party_id = (int)$party_id;

    // Opening_Balance
    $other_txn = $this->db->group_start()
                          ->where('party_id', $party_id)
                          ->or_where('source_id', $party_id)
                          ->group_end()
                          ->where('voucher_type !=', 'Opening_Balance')
                          ->count_all_results('ledger_entries');

    if ($other_txn > 0) {
        return [
            'status'  => false,
            'message' => 'এই পার্টির লেনদেন রয়েছে, তাই ডিলিট করা যাবে না; Inactive করুন।'
        ];
    }

    $this->db->trans_start();

    // Party row এবং Equity Offset row—উভয় Opening_Balance এন্ট্রি ডিলিট করা
    $this->db->group_start()
             ->where('party_id', $party_id)
             ->or_where('source_id', $party_id)
             ->group_end()
             ->where('voucher_type', 'Opening_Balance')
             ->delete('ledger_entries');

    $this->db->where('id', $party_id)->delete('parties');

    $this->db->trans_complete();
    $ok = $this->db->trans_status();
        if ($ok && function_exists('audit_log')) {
            audit_log('DELETE', 'parties', $party_id, [
                'module_name' => 'party',
                'old_values'  => (array) $party,
                'description' => 'Party deleted: ' . $party->party_name,
            ]);
        }

    return [
        'status'  => $this->db->trans_status(),
        'message' => $this->db->trans_status() ? 'পার্টি ডিলিট হয়েছে।' : 'ডিলিট করা যায়নি।'
    ];
}
}
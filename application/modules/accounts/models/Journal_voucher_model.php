<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Journal_voucher_model extends CI_Model
{
    private $table = 'acc_journal_vouchers';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _write_audit($action, $record_id, array $extra = [])
    {
        if (!function_exists('audit_log')) {
            return;
        }

        $payload = array_merge([
            'module_name' => 'journal_voucher',
        ], $extra);

        audit_log($action, $this->table, (int) $record_id, $payload);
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

    public function get_share_profit_accounts()
    {
        return $this->db->from('chart_of_accounts')
            ->where_in('root_type', ['Equity', 'Liabilities', 'Income', 'Expense', 'Assets'])
            ->where('is_posting_allowed', 1)
            ->where('is_active', 1)
            ->order_by('account_code', 'ASC')
            ->get()
            ->result();
    }

    public function get_posting_accounts()
    {
        return $this->db->from('chart_of_accounts')
            ->where_in('root_type', ['Assets', 'Liabilities', 'Equity', 'Income', 'Expense'])
            ->where('is_posting_allowed', 1)
            ->where('is_active', 1)
            ->order_by('account_code', 'ASC')
            ->get()
            ->result();
    }

    private function get_fiscal_year_id($date)
    {
        $row = $this->db->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->where('is_closed', 0)
            ->get('fiscal_years')
            ->row();
        return $row ? (int)$row->id : null;
    }

    public function generate_voucher_no($date = null)
{
    $date = $date ?: date('Y-m-d');
    $ym   = date('ym', strtotime($date));

    $last = $this->db->select('voucher_no')
        ->from($this->table)
        ->like('voucher_no', $ym, 'after')
        ->order_by('id', 'DESC')
        ->limit(1)
        ->get()
        ->row();

    $next_seq = 1;
    if ($last && !empty($last->voucher_no)) {
        $suffix = substr($last->voucher_no, strlen($ym));
        if (ctype_digit($suffix)) {
            $next_seq = ((int) $suffix) + 1;
        } else {
            $max_row = $this->db->select('id')->order_by('id', 'DESC')->limit(1)->get($this->table)->row();
            $next_seq = $max_row ? ((int) $max_row->id + 1) : 1;
        }
    }

    return "JV-".$ym . str_pad($next_seq, 3, '0', STR_PAD_LEFT);
}


    public function save_journal_voucher($payload)
    {
        $this->db->trans_begin();
        try {
            $entry_date     = $payload['entry_date'];
            $subtype        = $payload['voucher_subtype'] ?? 'General';
            $voucher_no     = $this->generate_voucher_no($entry_date);
            $description    = $payload['description'] ?? '';
            $reference_no   = $payload['reference_no'] ?? $voucher_no;
            $payment_method = !empty($payload['payment_method']) ? (int)$payload['payment_method'] : null;
            $total_debit    = round((float)$payload['total_debit'], 2);
            $total_credit   = round((float)$payload['total_credit'], 2);
            $entries        = $payload['entries'] ?? [];
            $user_id        = (int)($payload['created_by'] ?? 1);
            $fy_id          = $this->get_fiscal_year_id($entry_date);
            $voucher_type   = ($subtype === 'Opening') ? 'Opening' : 'Journal';
            $full_narration = ($subtype !== 'General' ? "[{$subtype}] " : "") . ($description ?: $voucher_no);

            $voucher_data = [
                'voucher_no'   => $voucher_no,
                'voucher_date' => strtotime($entry_date),
                'description'  => $full_narration,
                'total_debit'  => $total_debit,
                'total_credit' => $total_credit,
                'is_active'    => 1,
            ];

            if ($this->db->field_exists('payment_method_id', $this->table)) {
                $voucher_data['payment_method_id'] = $payment_method;
            } elseif ($this->db->field_exists('payment_method', $this->table)) {
                $voucher_data['payment_method'] = $payment_method;
            }

            $this->db->insert($this->table, $voucher_data);
            $journal_id = (int)$this->db->insert_id();
            if (!$journal_id) {
                throw new Exception('Failed to insert journal voucher');
            }

            $ledger_rows = [];
            foreach ($entries as $entry) {
                $coa_id = (int)$entry['account_id'];
                $debit  = round((float)$entry['debit'], 2);
                $credit = round((float)$entry['credit'], 2);
                if ($coa_id > 0 && ($debit > 0 || $credit > 0)) {
                    $this->db->insert('acc_jv_details', [
                        'journal_id' => $journal_id,
                        'coa_id'     => $coa_id,
                        'debit'      => $debit,
                        'credit'     => $credit,
                        'remark'     => $full_narration,
                    ]);
                    $ledger_rows[] = [
                        'entry_date'      => $entry_date,
                        'fiscal_year_id'  => $fy_id,
                        'voucher_no'      => $voucher_no,
                        'voucher_type'    => $voucher_type,
                        'account_id'      => $coa_id,
                        'party_id'        => null,
                        'party_role'      => 'None',
                        'reference_no'    => $reference_no ?: $voucher_no,
                        'source_id'       => $journal_id,
                        'debit_amount'    => $debit,
                        'credit_amount'   => $credit,
                        'narration'       => $full_narration,
                        'approval_status' => 'approved',
                        'created_by'      => $user_id,
                    ];
                }
            }

            if (!empty($ledger_rows)) {
                $this->db->insert_batch('ledger_entries', $ledger_rows);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed while saving journal voucher');
            }

            $this->db->trans_commit();

            $created_row = $this->get_voucher_by_id($journal_id);
            $this->_write_audit('CREATE', $journal_id, [
                'new_values'  => $created_row ? (array) $created_row : array_merge($voucher_data, ['id' => $journal_id]),
                'description' => 'Journal voucher created: ' . $voucher_no,
            ]);

            return $voucher_no;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function update_journal_voucher($journal_id, $voucher_no, $payload)
    {
        $journal_id = (int)$journal_id;
        $this->db->trans_begin();
        try {
            $existing = $this->get_voucher_by_id($journal_id);
            if (!$existing) {
                throw new Exception('Journal voucher not found');
            }
            $old_values     = (array) $existing;
            $v_no           = !empty($voucher_no) ? $voucher_no : $existing->voucher_no;
            $entry_date     = $payload['entry_date'];
            $subtype        = $payload['voucher_subtype'] ?? 'General';
            $description    = $payload['description'] ?? '';
            $reference_no   = $payload['reference_no'] ?? $v_no;
            $payment_method = !empty($payload['payment_method']) ? (int)$payload['payment_method'] : null;
            $total_debit    = round((float)$payload['total_debit'], 2);
            $total_credit   = round((float)$payload['total_credit'], 2);
            $entries        = $payload['entries'] ?? [];
            $user_id        = (int)($payload['created_by'] ?? 1);
            $fy_id          = $this->get_fiscal_year_id($entry_date);
            $full_narration = ($subtype !== 'General' ? "[{$subtype}] " : "") . ($description ?: $v_no);

            $update_data = [
                'voucher_no'   => $v_no,
                'voucher_date' => strtotime($entry_date),
                'description'  => $full_narration,
                'total_debit'  => $total_debit,
                'total_credit' => $total_credit,
            ];

            if ($this->db->field_exists('payment_method_id', $this->table)) {
                $update_data['payment_method_id'] = $payment_method;
            } elseif ($this->db->field_exists('payment_method', $this->table)) {
                $update_data['payment_method'] = $payment_method;
            }

            $this->db->where('id', $journal_id)->update($this->table, $update_data);
            $this->db->where('journal_id', $journal_id)->delete('acc_jv_details');
            $this->db->group_start()
                ->where('source_id', $journal_id)
                ->or_where('voucher_no', $v_no)
                ->group_end()
                ->where_in('voucher_type', ['Journal', 'Opening'])
                ->delete('ledger_entries');

            $ledger_rows = [];
            foreach ($entries as $entry) {
                $coa_id = (int)$entry['account_id'];
                $debit  = round((float)$entry['debit'], 2);
                $credit = round((float)$entry['credit'], 2);
                if ($coa_id > 0 && ($debit > 0 || $credit > 0)) {
                    $this->db->insert('acc_jv_details', [
                        'journal_id' => $journal_id,
                        'coa_id'     => $coa_id,
                        'debit'      => $debit,
                        'credit'     => $credit,
                        'remark'     => $full_narration,
                    ]);
                    $ledger_rows[] = [
                        'entry_date'      => $entry_date,
                        'fiscal_year_id'  => $fy_id,
                        'voucher_no'      => $v_no,
                        'voucher_type'    => 'Journal',
                        'account_id'      => $coa_id,
                        'party_id'        => null,
                        'party_role'      => 'None',
                        'reference_no'    => $reference_no ?: $v_no,
                        'source_id'       => $journal_id,
                        'debit_amount'    => $debit,
                        'credit_amount'   => $credit,
                        'narration'       => $full_narration,
                        'approval_status' => 'approved',
                        'created_by'      => $user_id,
                    ];
                }
            }

            if (!empty($ledger_rows)) {
                $this->db->insert_batch('ledger_entries', $ledger_rows);
            }

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed while updating journal voucher');
            }

            $this->db->trans_commit();

            $updated_row = $this->get_voucher_by_id($journal_id);
            $this->_write_audit('UPDATE', $journal_id, [
                'old_values'  => $old_values,
                'new_values'  => $updated_row ? (array) $updated_row : array_merge($old_values, $update_data),
                'description' => 'Journal voucher updated: ' . $v_no,
            ]);

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function delete_voucher($id, $voucher_no = null)
    {
        $id = (int)$id;
        $this->db->trans_begin();
        try {
            $voucher = $this->get_voucher_by_id($id);
            if (!$voucher && empty($voucher_no)) {
                throw new Exception('Voucher not found');
            }
            $old_values = $voucher ? (array) $voucher : ['id' => $id, 'voucher_no' => $voucher_no];
            $v_no       = $voucher ? $voucher->voucher_no : $voucher_no;

            $this->db->group_start();
            $this->db->where('source_id', $id);
            if (!empty($v_no)) {
                $this->db->or_where('voucher_no', $v_no);
            }
            $this->db->group_end();
            $this->db->where_in('voucher_type', ['Journal', 'Opening']);
            $this->db->delete('ledger_entries');

            $this->db->where('journal_id', $id)->delete('acc_jv_details');
            $this->db->where('id', $id)->delete($this->table);

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to delete voucher');
            }

            $this->db->trans_commit();

            $this->_write_audit('DELETE', $id, [
                'old_values'  => $old_values,
                'description' => 'Journal voucher deleted: ' . $v_no,
            ]);

            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function get_voucher_by_id($id)
    {
        return $this->db->where('id', (int)$id)->get($this->table)->row();
    }

    public function get_details_by_journal_id($journal_id)
    {
        return $this->db->select('d.*, c.account_code AS code, c.account_name AS coa_name, c.root_type')
            ->from('acc_jv_details d')
            ->join('chart_of_accounts c', 'c.id = d.coa_id', 'left')
            ->where('d.journal_id', (int)$journal_id)
            ->order_by('d.id', 'ASC')
            ->get()
            ->result();
    }

    public function get_transactions_by_voucher($voucher_no)
    {
        return $this->db->select('l.*, c.account_code AS code, c.account_name AS coa_name, c.system_tag')
            ->from('ledger_entries l')
            ->join('chart_of_accounts c', 'c.id = l.account_id', 'left')
            ->where('l.voucher_no', $voucher_no)
            ->order_by('l.id', 'ASC')
            ->get()
            ->result();
    }

    private function _apply_filters(array $filters = [])
    {
        if (!empty($filters['voucher_no'])) {
            $this->db->like('jv.voucher_no', $filters['voucher_no']);
        }

        if (!empty($filters['from_date'])) {
            $from_ts = strtotime(date('Y-m-d', strtotime($filters['from_date'])) . ' 00:00:00');
            if ($from_ts !== false) {
                $this->db->where('jv.voucher_date >=', $from_ts);
            }
        }

        if (!empty($filters['to_date'])) {
            $to_ts = strtotime(date('Y-m-d', strtotime($filters['to_date'])) . ' 23:59:59');
            if ($to_ts !== false) {
                $this->db->where('jv.voucher_date <=', $to_ts);
            }
        }

        if (isset($filters['is_active']) && ($filters['is_active'] === '1' || $filters['is_active'] === '0')) {
            $this->db->where('jv.is_active', (int) $filters['is_active']);
        }

        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                ->like('jv.voucher_no', $q)
                ->or_like('jv.description', $q)
                ->group_end();
        }
    }

    public function count_vouchers(array $filters = [])
    {
        $this->db->from($this->table . ' jv');
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_vouchers($limit = 10, $offset = 0, array $filters = [])
    {
        $this->db->select('jv.*')
            ->from($this->table . ' jv');
        $this->_apply_filters($filters);
        $this->db->order_by('jv.id', 'DESC');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get()->result();
    }

    public function journalvoucherList($from_date = null, $to_date = null, $voucher_no = null)
    {
        return $this->get_vouchers(1000, 0, [
            'from_date'  => $from_date,
            'to_date'    => $to_date,
            'voucher_no' => $voucher_no,
        ]);
    }
}

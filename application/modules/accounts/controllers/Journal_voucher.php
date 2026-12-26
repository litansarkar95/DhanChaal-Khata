<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Journal_voucher extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('journal_voucher_model');
    }

    public function index()
    {
        $data['title']  = 'Journal Voucher List';
        $data['active'] = 'journal_voucher';

        $filters = [
            'q'          => trim((string) $this->input->get('q', true)),
            'voucher_no' => trim((string) $this->input->get('voucher_no', true)),
            'from_date'  => trim((string) $this->input->get('from_date', true)),
            'to_date'    => trim((string) $this->input->get('to_date', true)),
            'is_active'  => trim((string) $this->input->get('is_active', true)),
        ];
        $data['filters']    = $filters;
        $data['from_date']  = $filters['from_date'];
        $data['to_date']    = $filters['to_date'];
        $data['voucher_no'] = $filters['voucher_no'];

        $total_rows   = $this->journal_voucher_model->count_vouchers($filters);
        $query_params = http_build_query(array_filter($filters, function ($v) {
            return $v !== '';
        }));
        $base_action = base_url('accounts/journal_voucher') . ($query_params ? '?' . $query_params : '');

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => $base_action,
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination     = $this->pagination->get_data();
        $data['allPdt'] = $this->journal_voucher_model->get_vouchers(
            $pagination['per_page'],
            $pagination['offset'],
            $filters
        );
        $data = array_merge($data, $pagination);

        $this->render('voucher/index', $data);
    }

    public function create()
    {
        $data = [
            'title'           => 'Create Journal Voucher',
            'active'          => 'journal_voucher',
            'next_voucher_no' => $this->journal_voucher_model->generate_voucher_no(date('Y-m-d')),
            'all_pmethod'     => $this->journal_voucher_model->get_cash_bank_accounts(),
            'cashBankAcc'     => $this->journal_voucher_model->get_cash_bank_accounts(),
            'shareProfitAcc'  => $this->journal_voucher_model->get_share_profit_accounts(),
            'allAcc'          => $this->journal_voucher_model->get_posting_accounts(),
        ];

        $this->render('voucher/create', $data);
    }

    public function store()
    {
        $this->_set_validation_rules();

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            $data = [
                'title'           => 'Create Journal Voucher',
                'active'          => 'journal_voucher',
                'next_voucher_no' => $this->journal_voucher_model->generate_voucher_no(date('Y-m-d')),
                'all_pmethod'     => $this->journal_voucher_model->get_cash_bank_accounts(),
                'cashBankAcc'     => $this->journal_voucher_model->get_cash_bank_accounts(),
                'shareProfitAcc'  => $this->journal_voucher_model->get_share_profit_accounts(),
                'allAcc'          => $this->journal_voucher_model->get_posting_accounts(),
            ];
            return $this->render('voucher/create', $data);
        }

        $parsed = $this->_collect_post_data();
        if (!$parsed['ok']) {
            $this->session->set_flashdata('error', $parsed['message']);
            redirect(base_url('accounts/journal_voucher/create'), 'refresh');
            return;
        }

        $saved = $this->journal_voucher_model->save_journal_voucher($parsed['payload']);
        if ($saved) {
            $this->session->set_flashdata('success', "Journal Voucher ({$saved}) সফলভাবে সংরক্ষণ হয়েছে।");
            redirect(base_url('accounts/journal_voucher'), 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Journal Voucher সংরক্ষণ করা যায়নি।');
            redirect(base_url('accounts/journal_voucher/create'), 'refresh');
        }
    }

    public function edit($id)
    {
        $id = (int) $id;
        $voucher = $this->journal_voucher_model->get_voucher_by_id($id);
        if (!$voucher) {
            show_404();
        }

        $data = [
            'title'          => 'Edit Journal Voucher',
            'active'         => 'journal_voucher',
            'voucher'        => $voucher,
            'details'        => $this->journal_voucher_model->get_details_by_journal_id($id),
            'all_pmethod'    => $this->journal_voucher_model->get_cash_bank_accounts(),
            'cashBankAcc'    => $this->journal_voucher_model->get_cash_bank_accounts(),
            'shareProfitAcc' => $this->journal_voucher_model->get_share_profit_accounts(),
            'allAcc'         => $this->journal_voucher_model->get_posting_accounts(),
        ];

        $this->render('voucher/edit', $data);
    }

    public function update($id = null)
    {
        $journal_id = (int) ($id ?: $this->input->post('journal_id', true));
        $voucher = $this->journal_voucher_model->get_voucher_by_id($journal_id);
        if (!$voucher) {
            show_404();
        }

        $this->_set_validation_rules();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            $data = [
                'title'          => 'Edit Journal Voucher',
                'active'         => 'journal_voucher',
                'voucher'        => $voucher,
                'details'        => $this->journal_voucher_model->get_details_by_journal_id($journal_id),
                'all_pmethod'    => $this->journal_voucher_model->get_cash_bank_accounts(),
                'cashBankAcc'    => $this->journal_voucher_model->get_cash_bank_accounts(),
                'shareProfitAcc' => $this->journal_voucher_model->get_share_profit_accounts(),
                'allAcc'         => $this->journal_voucher_model->get_posting_accounts(),
            ];
            return $this->render('voucher/edit', $data);
        }

        $parsed = $this->_collect_post_data();
        if (!$parsed['ok']) {
            $this->session->set_flashdata('error', $parsed['message']);
            redirect(base_url("accounts/journal_voucher/edit/{$journal_id}"), 'refresh');
            return;
        }

        $voucher_no = trim((string) $this->input->post('voucher_no', true)) ?: $voucher->voucher_no;
        $updated = $this->journal_voucher_model->update_journal_voucher($journal_id, $voucher_no, $parsed['payload']);
        if ($updated) {
            $this->session->set_flashdata('success', "Voucher {$voucher_no} সফলভাবে আপডেট হয়েছে।");
            redirect(base_url('accounts/journal_voucher'), 'refresh');
        } else {
            $this->session->set_flashdata('error', 'Voucher আপডেট করা যায়নি।');
            redirect(base_url("accounts/journal_voucher/edit/{$journal_id}"), 'refresh');
        }
    }

    public function delete($id)
    {
        $id = (int) $id;
        $voucher = $this->journal_voucher_model->get_voucher_by_id($id);
        if (!$voucher) {
            $this->session->set_flashdata('error', 'Voucher পাওয়া যায়নি।');
            redirect(base_url('accounts/journal_voucher'), 'refresh');
            return;
        }

        $ok = $this->journal_voucher_model->delete_voucher($id, $voucher->voucher_no);
        if ($ok) {
            $this->session->set_flashdata('success', "Voucher {$voucher->voucher_no} এবং এর সব লেজার এন্ট্রি ডিলিট হয়েছে।");
        } else {
            $this->session->set_flashdata('error', 'Voucher ডিলিট করা যায়নি।');
        }
        redirect(base_url('accounts/journal_voucher'), 'refresh');
    }

    public function view($id)
    {
        $id = (int) $id;
        $voucher = $this->journal_voucher_model->get_voucher_by_id($id);
        if (!$voucher) {
            show_404();
        }

        $data = [
            'title'        => 'Journal Voucher - ' . $voucher->voucher_no,
            'active'       => 'journal_voucher',
            'voucher'      => $voucher,
            'transactions' => $this->journal_voucher_model->get_transactions_by_voucher($voucher->voucher_no),
            'setting'      => $this->db->get('settings')->row(),
        ];

        $this->render('accounts/voucher/view', $data);
    }

   private function _set_validation_rules()
{
    $this->form_validation->set_rules('voucher_date', 'Date', 'required|trim|max_length[30]');
    $this->form_validation->set_rules('voucher_subtype', 'Voucher Purpose', 'trim|max_length[50]');
    $this->form_validation->set_rules('reference_no', 'Reference No', 'trim|max_length[100]');
    $this->form_validation->set_rules('description', 'Description', 'trim');
}


    private function _format_db_date($raw_date)
    {
        $raw_date = trim((string) $raw_date);
        if ($raw_date !== '' && strpos($raw_date, '-') !== false) {
            $parts = explode('-', $raw_date);
            if (count($parts) === 3 && strlen($parts[0]) === 2) {
                return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }
            if (strtotime($raw_date) !== false) {
                return date('Y-m-d', strtotime($raw_date));
            }
        }
        return date('Y-m-d');
    }

    private function _collect_post_data()
    {
        $entry_date      = $this->_format_db_date($this->input->post('voucher_date', true));
        $payment_method  = (int) $this->input->post('payment_method', true);
        $voucher_subtype = trim((string) $this->input->post('voucher_subtype', true)) ?: 'General';
        $reference_no    = trim((string) $this->input->post('reference_no', true));
        $description     = trim((string) $this->input->post('description', true));
        $raw_entries     = $this->input->post('entries');

//         if ($payment_method <= 0) {
//             return [
//                 'ok'      => false,
//                 'message' => 'Payment Method (Cash / Bank) অবশ্যই সিলেক্ট করতে হবে।',
//             ];
//         }

        $clean_entries = [];
        $sum_debit     = 0.0;
        $sum_credit    = 0.0;

        if (!empty($raw_entries) && is_array($raw_entries)) {
            foreach ($raw_entries as $entry) {
                $acc_id = isset($entry['account_id']) ? (int) $entry['account_id'] : 0;
                $debit  = round(max(0.0, (float) ($entry['debit'] ?? 0)), 2);
                $credit = round(max(0.0, (float) ($entry['credit'] ?? 0)), 2);

                if ($acc_id <= 0 || ($debit <= 0 && $credit <= 0)) {
                    continue;
                }

                if ($debit > 0 && $credit > 0) {
                    return [
                        'ok'      => false,
                        'message' => 'একই লাইনে Debit এবং Credit দুটো দেওয়া যাবে না।',
                    ];
                }

                $clean_entries[] = [
                    'account_id' => $acc_id,
                    'debit'      => $debit,
                    'credit'     => $credit,
                ];

                $sum_debit  = round($sum_debit + $debit, 2);
                $sum_credit = round($sum_credit + $credit, 2);
            }
        }

        if (empty($clean_entries)) {
            return [
                'ok'      => false,
                'message' => 'অন্তত ১টি লাইনে অ্যাকাউন্ট এবং Debit অথবা Credit পরিমাণ দিন।',
            ];
        }

        if (count($clean_entries) === 1 && $payment_method > 0) {
            $single = $clean_entries[0];
            if ($single['account_id'] === $payment_method) {
                return [
                    'ok'      => false,
                    'message' => 'Payment Method এবং Entry Account একই হতে পারবে না।',
                ];
            }

            if ($single['debit'] > 0) {
                $amt = $single['debit'];
                $clean_entries[] = [
                    'account_id' => $payment_method,
                    'debit'      => 0.0,
                    'credit'     => $amt,
                ];
                $sum_credit = round($sum_credit + $amt, 2);
            } elseif ($single['credit'] > 0) {
                $amt = $single['credit'];
                $clean_entries[] = [
                    'account_id' => $payment_method,
                    'debit'      => $amt,
                    'credit'     => 0.0,
                ];
                $sum_debit = round($sum_debit + $amt, 2);
            }
        }

        if ($sum_debit <= 0 || $sum_credit <= 0) {
            return [
                'ok'      => false,
                'message' => 'Debit এবং Credit উভয় পাশে পরিমাণ থাকতে হবে।',
            ];
        }

        if (abs($sum_debit - $sum_credit) >= 0.01) {
            return [
                'ok'      => false,
                'message' => 'Total Debit এবং Total Credit সমান হতে হবে।',
            ];
        }

        $user_id = (int) ($this->session->userdata('user_id') ?: 1);

        return [
            'ok' => true,
            'payload' => [
                'entry_date'      => $entry_date,
                'payment_method'  => $payment_method,
                'voucher_subtype' => $voucher_subtype,
                'reference_no'    => $reference_no,
                'description'     => $description,
                'total_debit'     => $sum_debit,
                'total_credit'    => $sum_credit,
                'entries'         => $clean_entries,
                'created_by'      => $user_id,
            ],
        ];
    }
}

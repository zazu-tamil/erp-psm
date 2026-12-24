<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment extends CI_Controller
{
    public function customer_invoice_recipt()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        // Dynamically ensure columns exist in tender_receipt_info
        if (!$this->db->field_exists('is_without_bill', 'tender_receipt_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tender_receipt_info', [
                'is_without_bill' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ]
            ]);
        }
        if (!$this->db->field_exists('without_bill_amount', 'tender_receipt_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tender_receipt_info', [
                'without_bill_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '14,3',
                    'default' => 0.000
                ]
            ]);
        }
        if (!$this->db->field_exists('cash_category_id', 'tender_receipt_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tender_receipt_info', [
                'cash_category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
     
        if (!$this->db->field_exists('bill_type', 'tender_receipt_invoice_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tender_receipt_invoice_info', [
                'bill_type' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'default' => 'Invoice'
                ]
            ]);
        }

        $data['js'] = 'payment/customer-invoice-receipt.inc';
        $data['title'] = 'Tender Receipt List';

        if ($this->input->post('mode') == 'Add') {

            $this->db->trans_start();

            $receipt_mode = $this->input->post('receipt_mode');
            $cash_category_id = ($receipt_mode == 'Cash') ? ($this->input->post('cash_category_id') ?: NULL) : NULL;

            $ins = array(
                'receipt_date' => $this->input->post('receipt_date'),
                'customer_id' => $this->input->post('customer_id'),
                'receipt_mode' => $receipt_mode,
                'bank_id' => $this->input->post('bank_id'),
                'cash_category_id' => $cash_category_id,
                'receipt_type' => $this->input->post('receipt_type'),
                'cheque_date' => $this->input->post('cheque_date'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cheque_bank' => $this->input->post('cheque_bank'),
                'amount' => $this->input->post('amount'),
                'is_without_bill' => $this->input->post('is_without_bill') ? 1 : 0,
                'without_bill_amount' => $this->input->post('without_bill_amount') ?: 0.000,
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'created_date' => date('Y-m-d H:i:s')
            );
            $this->db->insert('tender_receipt_info', $ins);
            $tender_receipt_id = $this->db->insert_id();

            // Ensure receipt_no is auto-generated based on receipt id (if not set by trigger)
            $rec_chk = $this->db->select('receipt_no')->where('tender_receipt_id', $tender_receipt_id)->get('tender_receipt_info')->row_array();
            if (empty($rec_chk['receipt_no'])) {
                $auto_receipt_no = str_pad($tender_receipt_id, 4, '0', STR_PAD_LEFT);
                $this->db->where('tender_receipt_id', $tender_receipt_id)->update('tender_receipt_info', ['receipt_no' => $auto_receipt_no]);
            }

            $selected_idxs = $this->input->post('selected_items') ?? [];
            $tender_enq_invoice_id = $this->input->post('tender_enq_invoice_id') ?? [];
            $tender_enquiry_id = $this->input->post('tender_enquiry_id') ?? [];
            $inv_amount = $this->input->post('inv_amount') ?? [];
            $bill_type = $this->input->post('bill_type') ?? [];

            if (!empty($selected_idxs)) {
                foreach ($selected_idxs as $idx) {
                    $item_data = [
                        'tender_receipt_id' => $tender_receipt_id,
                        'tender_enquiry_id' => $tender_enquiry_id[$idx] ?? 0,
                        'tender_enq_invoice_id' => $tender_enq_invoice_id[$idx] ?? 0,
                        'inv_amount' => $inv_amount[$idx] ?? 0.000,
                        'bill_type' => $bill_type[$idx] ?? 'Invoice',
                        'status' => 'Active',
                    ];
                    $this->db->insert('tender_receipt_invoice_info', $item_data);
                }
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Error saving data. Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Customer Receipt saved successfully.');
            }

            redirect('customer-invoice-receipt');
        }

        // ===================== EDIT =====================
        if ($this->input->post('mode') == 'Edit') {

            $this->db->trans_start();

            $tender_receipt_id = $this->input->post('tender_receipt_id'); // ✅ SINGLE VALUE

            $receipt_mode = $this->input->post('receipt_mode');
            $cash_category_id = ($receipt_mode == 'Cash') ? ($this->input->post('cash_category_id') ?: NULL) : NULL;

            $upd = array(
                'receipt_date' => $this->input->post('receipt_date'),
                'customer_id' => $this->input->post('customer_id'),
                'receipt_mode' => $receipt_mode,
                'bank_id' => $this->input->post('bank_id'),
                'cash_category_id' => $cash_category_id,
                'receipt_type' => $this->input->post('receipt_type'),
                'cheque_date' => $this->input->post('cheque_date'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cheque_bank' => $this->input->post('cheque_bank'),
                'amount' => $this->input->post('amount'),
                'is_without_bill' => $this->input->post('is_without_bill') ? 1 : 0,
                'without_bill_amount' => $this->input->post('without_bill_amount') ?: 0.000,
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'updated_date' => date('Y-m-d H:i:s')
            );

            $this->db->where('tender_receipt_id', $tender_receipt_id);
            $this->db->update('tender_receipt_info', $upd);

            // Ensure receipt_no exists on edited record
            $rec_chk = $this->db->select('receipt_no')->where('tender_receipt_id', $tender_receipt_id)->get('tender_receipt_info')->row_array();
            if (empty($rec_chk['receipt_no'])) {
                $auto_receipt_no = str_pad($tender_receipt_id, 4, '0', STR_PAD_LEFT);
                $this->db->where('tender_receipt_id', $tender_receipt_id)->update('tender_receipt_info', ['receipt_no' => $auto_receipt_no]);
            }

            // ✅ POST ARRAYS
            $selected_idxs = $this->input->post('selected_items') ?? [];
            $tender_receipt_invoice_id = $this->input->post('tender_receipt_invoice_id') ?? [];
            $tender_enq_invoice_id = $this->input->post('tender_enq_invoice_id') ?? [];
            $tender_enquiry_id = $this->input->post('tender_enquiry_id') ?? [];
            $inv_amount = $this->input->post('inv_amount') ?? [];
            $bill_type = $this->input->post('bill_type') ?? [];

            $checked_existing_ids = [];

            // ✅ LOOP ONLY SELECTED ITEMS
            foreach ($selected_idxs as $idx) {

                $item_data = [
                    'tender_receipt_id' => $tender_receipt_id, // ✅ FIXED
                    'tender_enquiry_id' => $tender_enquiry_id[$idx] ?? 0,
                    'tender_enq_invoice_id' => $tender_enq_invoice_id[$idx] ?? 0,
                    'inv_amount' => $inv_amount[$idx] ?? 0.000,
                    'bill_type' => $bill_type[$idx] ?? 'Invoice',
                    'status' => 'Active',
                ];

                if (!empty($tender_receipt_invoice_id[$idx])) {

                    // ✅ UPDATE
                    $this->db->where('tender_receipt_invoice_id', $tender_receipt_invoice_id[$idx]);
                    $this->db->update('tender_receipt_invoice_info', $item_data);

                    $checked_existing_ids[] = $tender_receipt_invoice_id[$idx];

                } else {

                    // ✅ INSERT
                    $this->db->insert('tender_receipt_invoice_info', $item_data);
                }
            }

            // ✅ GET ALL EXISTING IDS (FROM FORM)
            $all_existing_ids = array_filter($tender_receipt_invoice_id, function ($v) {
                return !empty($v) && $v != 'null';
            });

            // ✅ FIND UNCHECKED → DELETE
            $ids_to_delete = array_diff($all_existing_ids, $checked_existing_ids);

            if (!empty($ids_to_delete)) {
                $this->db->where_in('tender_receipt_invoice_id', $ids_to_delete);
                $this->db->update('tender_receipt_invoice_info', ['status' => 'Deleted']);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Error updating data. Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Customer Receipt updated successfully.');
            }

            redirect('customer-invoice-receipt');
        }

        $where = "1=1";

        // ===================== SEARCH FILTERS =====================
        if ($this->input->post('srch_customer_id') !== null) {
            $data['srch_customer_id'] = $srch_customer_id = $this->input->post('srch_customer_id');
            $this->session->set_userdata('srch_customer_id', $srch_customer_id);
        } elseif ($this->session->userdata('srch_customer_id')) {
            $data['srch_customer_id'] = $srch_customer_id = $this->session->userdata('srch_customer_id');
        } else {
            $data['srch_customer_id'] = $srch_customer_id = '';
        }

        if (!empty($srch_customer_id)) {
            $where .= " AND a.customer_id = '" . $this->db->escape_str($srch_customer_id) . "'";
        }

        if ($this->input->post('srch_receipt_no') !== null) {
            $data['srch_receipt_no'] = $srch_receipt_no = $this->input->post('srch_receipt_no');
            $this->session->set_userdata('cust_rcpt_srch_receipt_no', $srch_receipt_no);
        } elseif ($this->session->userdata('cust_rcpt_srch_receipt_no')) {
            $data['srch_receipt_no'] = $srch_receipt_no = $this->session->userdata('cust_rcpt_srch_receipt_no');
        } else {
            $data['srch_receipt_no'] = $srch_receipt_no = '';
        }

        if (!empty($srch_receipt_no)) {
            $where .= " AND (a.receipt_no LIKE '%" . $this->db->escape_like_str($srch_receipt_no) . "%' OR a.tender_receipt_id = '" . $this->db->escape_str($srch_receipt_no) . "')";
        }

        if ($this->input->post('srch_enquiry_no') !== null) {
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->input->post('srch_enquiry_no');
            $this->session->set_userdata('cust_rcpt_srch_enquiry_no', $srch_enquiry_no);
        } elseif ($this->session->userdata('cust_rcpt_srch_enquiry_no')) {
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->session->userdata('cust_rcpt_srch_enquiry_no');
        } else {
            $data['srch_enquiry_no'] = $srch_enquiry_no = '';
        }

        if ($this->input->post('tender_enquiry_id_value_id') !== null) {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = $this->input->post('tender_enquiry_id_value_id');
            $this->session->set_userdata('cust_rcpt_tender_enquiry_id_value_id', $tender_enquiry_id_value_id);
        } elseif ($this->session->userdata('cust_rcpt_tender_enquiry_id_value_id')) {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = $this->session->userdata('cust_rcpt_tender_enquiry_id_value_id');
        } else {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = '';
        }

        if (!empty($tender_enquiry_id_value_id)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM tender_receipt_invoice_info trii_e
                LEFT JOIN tender_enq_invoice_info tei_e ON tei_e.tender_enq_invoice_id = trii_e.tender_enq_invoice_id AND trii_e.bill_type = 'Invoice'
                WHERE trii_e.tender_receipt_id = a.tender_receipt_id
                AND trii_e.status != 'Delete' AND trii_e.status != 'Deleted'
                AND COALESCE(trii_e.tender_enquiry_id, tei_e.tender_enquiry_id) = '" . $this->db->escape_str($tender_enquiry_id_value_id) . "'
            )";
        } elseif (!empty($srch_enquiry_no)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM tender_receipt_invoice_info trii_e
                LEFT JOIN tender_enq_invoice_info tei_e ON tei_e.tender_enq_invoice_id = trii_e.tender_enq_invoice_id AND trii_e.bill_type = 'Invoice'
                LEFT JOIN tender_enquiry_info te_info ON te_info.tender_enquiry_id = COALESCE(trii_e.tender_enquiry_id, tei_e.tender_enquiry_id)
                WHERE trii_e.tender_receipt_id = a.tender_receipt_id
                AND trii_e.status != 'Delete' AND trii_e.status != 'Deleted'
                AND (
                    te_info.enquiry_no LIKE '%" . $this->db->escape_like_str($srch_enquiry_no) . "%'
                    OR get_tender_info(COALESCE(trii_e.tender_enquiry_id, tei_e.tender_enquiry_id)) LIKE '%" . $this->db->escape_like_str($srch_enquiry_no) . "%'
                )
            )";
        }

        if ($this->input->post('srch_invoice_no') !== null) {
            $data['srch_invoice_no'] = $srch_invoice_no = $this->input->post('srch_invoice_no');
            $this->session->set_userdata('cust_rcpt_srch_invoice_no', $srch_invoice_no);
        } elseif ($this->session->userdata('cust_rcpt_srch_invoice_no')) {
            $data['srch_invoice_no'] = $srch_invoice_no = $this->session->userdata('cust_rcpt_srch_invoice_no');
        } else {
            $data['srch_invoice_no'] = $srch_invoice_no = '';
        }

        if (!empty($srch_invoice_no)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM tender_receipt_invoice_info trii_i
                LEFT JOIN tender_enq_invoice_info tei_i ON tei_i.tender_enq_invoice_id = trii_i.tender_enq_invoice_id AND trii_i.bill_type = 'Invoice'
                LEFT JOIN customer_opening_balance_info cob_i ON cob_i.opening_id = trii_i.tender_enq_invoice_id AND trii_i.bill_type = 'Opening Balance'
                WHERE trii_i.tender_receipt_id = a.tender_receipt_id
                AND trii_i.status != 'Delete' AND trii_i.status != 'Deleted'
                AND (
                    tei_i.invoice_no LIKE '%" . $this->db->escape_like_str($srch_invoice_no) . "%'
                    OR CONCAT('OB-', LPAD(cob_i.opening_id, 3, '0')) LIKE '%" . $this->db->escape_like_str($srch_invoice_no) . "%'
                )
            )";
        }

        if ($this->input->post('srch_receipt_mode') !== null) {
            $data['srch_receipt_mode'] = $srch_receipt_mode = $this->input->post('srch_receipt_mode');
            $this->session->set_userdata('cust_rcpt_srch_receipt_mode', $srch_receipt_mode);
        } elseif ($this->session->userdata('cust_rcpt_srch_receipt_mode')) {
            $data['srch_receipt_mode'] = $srch_receipt_mode = $this->session->userdata('cust_rcpt_srch_receipt_mode');
        } else {
            $data['srch_receipt_mode'] = $srch_receipt_mode = '';
        }

        if (!empty($srch_receipt_mode)) {
            $where .= " AND a.receipt_mode = '" . $this->db->escape_str($srch_receipt_mode) . "'";
        }

        if ($this->input->post('srch_receipt_type') !== null) {
            $data['srch_receipt_type'] = $srch_receipt_type = $this->input->post('srch_receipt_type');
            $this->session->set_userdata('cust_rcpt_srch_receipt_type', $srch_receipt_type);
        } elseif ($this->session->userdata('cust_rcpt_srch_receipt_type')) {
            $data['srch_receipt_type'] = $srch_receipt_type = $this->session->userdata('cust_rcpt_srch_receipt_type');
        } else {
            $data['srch_receipt_type'] = $srch_receipt_type = '';
        }

        if (!empty($srch_receipt_type)) {
            $where .= " AND a.receipt_type = '" . $this->db->escape_str($srch_receipt_type) . "'";
        }

        if ($this->input->post('srch_cash_category_id') !== null) {
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->input->post('srch_cash_category_id');
            $this->session->set_userdata('cust_rcpt_srch_cash_category_id', $srch_cash_category_id);
        } elseif ($this->session->userdata('cust_rcpt_srch_cash_category_id')) {
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->session->userdata('cust_rcpt_srch_cash_category_id');
        } else {
            $data['srch_cash_category_id'] = $srch_cash_category_id = '';
        }

        if (!empty($srch_cash_category_id)) {
            $where .= " AND a.cash_category_id = '" . $this->db->escape_str($srch_cash_category_id) . "'";
        }

        if ($this->input->post('srch_bank_id') !== null) {
            $data['srch_bank_id'] = $srch_bank_id = $this->input->post('srch_bank_id');
            $this->session->set_userdata('cust_rcpt_srch_bank_id', $srch_bank_id);
        } elseif ($this->session->userdata('cust_rcpt_srch_bank_id')) {
            $data['srch_bank_id'] = $srch_bank_id = $this->session->userdata('cust_rcpt_srch_bank_id');
        } else {
            $data['srch_bank_id'] = $srch_bank_id = '';
        }

        if (!empty($srch_bank_id)) {
            $where .= " AND a.bank_id = '" . $this->db->escape_str($srch_bank_id) . "'";
        }

        // ===================== PAGINATION =====================
        $this->load->library('pagination');

        $cnt_sql = "SELECT COUNT(*) as cnt FROM tender_receipt_info as a WHERE a.status != 'Delete' AND $where";
        $cnt_query = $this->db->query($cnt_sql);
        $cnt_row = $cnt_query->row_array();
        $data['total_records'] = $cnt = (int) ($cnt_row['cnt'] ?? 0);

        $offset = (int) ($this->uri->segment(3) ? $this->uri->segment(3) : $this->uri->segment(2, 0));
        $data['sno'] = $offset;

        $config['base_url'] = site_url('customer-invoice-receipt');
        $config['total_rows'] = $cnt;
        $config['per_page'] = 50;
        $config['uri_segment'] = 2;
        $config['attributes'] = array('class' => 'page-link');
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a href="#" class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['prev_link'] = "Prev";
        $config['next_link'] = "Next";
        $this->pagination->initialize($config);

        $limit = (int) $config['per_page'];

        $data['record_list'] = array();

        $sql = "
            SELECT
                a.tender_receipt_id,
                a.receipt_no,
                date_format(a.receipt_date, '%d-%m-%Y') as receipt_date,
                a.customer_id,
                cust.customer_name,
                a.receipt_mode,
                a.receipt_type,
                a.amount,
                a.cheque_no,
                a.cheque_date,
                a.cheque_bank,
                b.bank_name,
                c.category_name,
                bills.invoice_nos,
                bills.enquiry_nos
            FROM tender_receipt_info AS a
            LEFT JOIN company_bank_info AS b ON b.bank_id = a.bank_id AND b.status = 'Active'
            LEFT JOIN cash_category AS c ON c.cash_category_id = a.cash_category_id AND c.status = 'Active'
            LEFT JOIN customer_info AS cust ON cust.customer_id = a.customer_id AND cust.status = 'Active'
            LEFT JOIN (
                SELECT 
                    trii.tender_receipt_id,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT(
                            CASE 
                                WHEN trii.bill_type = 'Invoice' THEN tei.invoice_no
                                WHEN trii.bill_type = 'Opening Balance' THEN CONCAT('OB-', LPAD(cob.opening_id, 3, '0'))
                                ELSE tei.invoice_no
                            END,
                            '    [ ',
                            FORMAT(trii.inv_amount, 3),
                            ' ] '
                        )
                        SEPARATOR '<br>'
                    ) AS invoice_nos,
                    GROUP_CONCAT(DISTINCT 
                        CASE 
                            WHEN trii.tender_enquiry_id > 0 THEN get_tender_info(trii.tender_enquiry_id)
                            WHEN tei.tender_enquiry_id > 0 THEN get_tender_info(tei.tender_enquiry_id)
                            ELSE NULL
                        END
                        SEPARATOR '<br>'
                    ) AS enquiry_nos
                FROM tender_receipt_invoice_info trii
                LEFT JOIN tender_enq_invoice_info tei ON tei.tender_enq_invoice_id = trii.tender_enq_invoice_id AND trii.bill_type = 'Invoice'
                LEFT JOIN customer_opening_balance_info cob ON cob.opening_id = trii.tender_enq_invoice_id AND trii.bill_type = 'Opening Balance'
                WHERE trii.status != 'Delete' AND trii.status != 'Deleted'
                GROUP BY trii.tender_receipt_id
            ) AS bills ON bills.tender_receipt_id = a.tender_receipt_id
            WHERE a.status = 'Active'
            AND $where
            ORDER BY a.tender_receipt_id DESC
            LIMIT ?, ?
        ";

        $query = $this->db->query($sql, array($offset, $limit));
        $data['record_list'] = $query->result_array();

        // ===================== DROPDOWNS =====================
        $data['customer_opt'] = [];
        $data['receipt_mode_opt'] = ['' => 'Select Receipt Type', 'Cash' => 'Cash', 'Bank' => 'Bank'];

        $sql = "
            SELECT customer_id, customer_name
            FROM customer_info
            WHERE status = 'Active'
            ORDER BY customer_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['customer_opt'][$row['customer_id']] = $row['customer_name'];
        }

        $data['bank_opt'] = [];
        $sql = "
            SELECT bank_id, bank_name
            FROM company_bank_info
            WHERE status = 'Active'
            ORDER BY bank_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['bank_opt'][$row['bank_id']] = $row['bank_name'];
        }

        $data['cash_categories_opt'] = [];
        $sql = "
            SELECT cash_category_id, category_name
            FROM cash_category
            WHERE status = 'Active'
            AND category_type IN ('Inward', 'Both', 'Cash')
            ORDER BY category_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['cash_categories_opt'][$row['cash_category_id']] = $row['category_name'];
        }

        $data['pagination'] = $this->pagination->create_links();

        $this->load->view('page/payment/customer-invoice-receipt', $data);
    }


    private function _customer_invoice_advance_join($customer_id)
    {
        if (!$this->db->table_exists('customer_advance_payment_info')) {
            return '';
        }
        $cid = (int) $customer_id;
        return "
            LEFT JOIN (
                SELECT 
                    tei.tender_enq_invoice_id,
                    SUM(
                        CASE
                            WHEN cap.invoice_ids IS NOT NULL AND TRIM(cap.invoice_ids) != '' THEN
                                cap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(cap.invoice_ids, ' ', '')) - LENGTH(REPLACE(REPLACE(cap.invoice_ids, ' ', ''), ',', '')) + 1))
                            ELSE
                                cap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(cap.invoice_no, ' ', '')) - LENGTH(REPLACE(REPLACE(cap.invoice_no, ' ', ''), ',', '')) + 1))
                        END
                    ) AS adv_paid
                FROM customer_advance_payment_info cap
                JOIN tender_enq_invoice_info tei
                    ON tei.status = 'Active'
                    AND tei.customer_id = {$cid}
                    AND (
                        (cap.invoice_ids IS NOT NULL AND TRIM(cap.invoice_ids) != '' AND FIND_IN_SET(tei.tender_enq_invoice_id, REPLACE(cap.invoice_ids, ' ', '')) > 0)
                        OR ((cap.invoice_ids IS NULL OR TRIM(cap.invoice_ids) = '') AND cap.invoice_no IS NOT NULL AND TRIM(cap.invoice_no) != '' AND FIND_IN_SET(TRIM(tei.invoice_no), REPLACE(cap.invoice_no, ' ', '')) > 0)
                    )
                WHERE cap.status = 'Active'
                  AND cap.customer_id = {$cid}
                GROUP BY tei.tender_enq_invoice_id
            ) AS adv ON adv.tender_enq_invoice_id = f.tender_enq_invoice_id AND f.bill_type = 'Invoice'
        ";
    }

    public function get_customer_invoice_list_ajax()
    {

        $customer_id = $this->input->post('customer_id');
        $has_adv = $this->db->table_exists('customer_advance_payment_info');
        $adv_join = $this->_customer_invoice_advance_join($customer_id);
        $adv_col = $has_adv ? "IFNULL(adv.adv_paid, 0)" : "0";

        $sql = "
            SELECT 
                f.tender_enq_invoice_id,
                f.tender_enquiry_id,
                DATE_FORMAT(f.invoice_date, '%d-%m-%Y') AS invoice_date,
                f.invoice_no,
                get_tender_info(f.tender_enquiry_id) as tender_details,
                f.total_amount,
                f.customer_name,
                f.bill_type,
                (IFNULL(SUM(c.inv_amount), 0) + {$adv_col}) AS paid,
                (f.total_amount - IFNULL(SUM(c.inv_amount), 0) - {$adv_col}) AS balance_amount,
                CASE 
                    WHEN f.total_amount <= (IFNULL(SUM(c.inv_amount), 0) + {$adv_col}) THEN 'Paid'
                    ELSE 'Unpaid'
                END AS payment_status
            FROM (
                -- Invoice
                SELECT
                    a.tender_enq_invoice_id,
                    a.tender_enquiry_id,
                    a.invoice_date,
                    a.invoice_no,
                    b.customer_name,
                    a.total_amount,
                    'Invoice' AS bill_type
                FROM tender_enq_invoice_info AS a
                LEFT JOIN customer_info AS b
                    ON a.customer_id = b.customer_id
                    AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.customer_id = ?

                UNION ALL

                -- Opening Balance
                SELECT
                    a.opening_id AS tender_enq_invoice_id,
                    0 AS tender_enquiry_id,
                    a.opening_date AS invoice_date,
                    CONCAT('OB-', LPAD(a.opening_id, 3, '0')) AS invoice_no,
                    b.customer_name,
                    a.opening_amount AS total_amount,
                    'Opening Balance' AS bill_type
                FROM customer_opening_balance_info AS a
                LEFT JOIN customer_info AS b
                    ON a.customer_id = b.customer_id
                    AND b.status = 'Active'
                WHERE a.customer_id = ? AND a.balance_type = 'DR'
            ) AS f
            LEFT JOIN tender_receipt_invoice_info AS c 
                ON f.tender_enq_invoice_id = c.tender_enq_invoice_id 
                AND c.bill_type = f.bill_type
                AND c.status = 'Active'
            {$adv_join}
            GROUP BY 
                f.tender_enq_invoice_id,
                f.tender_enquiry_id,
                f.invoice_date,
                f.invoice_no,
                f.customer_name,
                f.bill_type,
                f.total_amount" . ($has_adv ? ", adv.adv_paid" : "") . "
            HAVING (f.total_amount - IFNULL(SUM(c.inv_amount), 0) - {$adv_col}) > 0
            ORDER BY f.invoice_date ASC, f.tender_enq_invoice_id DESC
        ";

        $query = $this->db->query($sql, array($customer_id, $customer_id));
        $data['record_list'] = $query->result_array();
        echo json_encode($data['record_list']);
    }


    public function load_receipt_customer_invoice_data()
    {
        $tender_receipt_id = $this->input->post('tender_receipt_id');
        $customer_id = $this->input->post('customer_id');
        $has_adv = $this->db->table_exists('customer_advance_payment_info');
        $adv_join = $this->_customer_invoice_advance_join($customer_id);
        $adv_col = $has_adv ? "IFNULL(adv.adv_paid, 0)" : "0";

        $sql = "
            SELECT
                f.tender_enq_invoice_id,
                f.tender_enquiry_id,
                MAX(br.tender_receipt_id) AS tender_receipt_id,
                MAX(br.tender_receipt_invoice_id) AS tender_receipt_invoice_id,
                get_tender_info(f.tender_enquiry_id) AS tender_details,
                f.customer_id,
                f.invoice_no,
                DATE_FORMAT(f.invoice_date, '%d-%m-%Y') AS invoice_date,
                f.total_amount,
                f.bill_type,
                (IFNULL(SUM(b.inv_amount), 0) + {$adv_col}) AS paid_amount,
                MAX(IFNULL(br.inv_amount, 0)) AS current_paid_amount,
                (f.total_amount - IFNULL(SUM(b.inv_amount), 0) - {$adv_col}) AS balance
            FROM (
                -- Invoice
                SELECT
                    a.tender_enq_invoice_id,
                    a.tender_enquiry_id,
                    a.customer_id,
                    a.invoice_no,
                    a.invoice_date,
                    a.total_amount,
                    'Invoice' AS bill_type
                FROM tender_enq_invoice_info AS a
                WHERE a.status = 'Active' AND a.customer_id = ?

                UNION ALL

                -- Opening Balance
                SELECT
                    a.opening_id AS tender_enq_invoice_id,
                    0 AS tender_enquiry_id,
                    a.customer_id,
                    CONCAT('OB-', LPAD(a.opening_id, 3, '0')) AS invoice_no,
                    a.opening_date AS invoice_date,
                    a.opening_amount AS total_amount,
                    'Opening Balance' AS bill_type
                FROM customer_opening_balance_info AS a
                WHERE a.customer_id = ? AND a.balance_type = 'DR'
            ) AS f
            LEFT JOIN tender_receipt_invoice_info AS b 
                ON f.tender_enq_invoice_id = b.tender_enq_invoice_id 
                AND b.bill_type = f.bill_type
                AND b.status = 'Active'
            LEFT JOIN tender_receipt_invoice_info AS br 
                ON f.tender_enq_invoice_id = br.tender_enq_invoice_id 
                AND br.bill_type = f.bill_type
                AND br.tender_receipt_id = ?
                AND br.status = 'Active'
            {$adv_join}
            GROUP BY
                f.tender_enq_invoice_id,
                f.tender_enquiry_id,
                f.customer_id,
                f.invoice_no,
                f.invoice_date,
                f.total_amount,
                f.bill_type" . ($has_adv ? ", adv.adv_paid" : "") . "
            HAVING balance > 0 OR MAX(br.tender_receipt_id) = ?
            ORDER BY f.invoice_date ASC, f.tender_enq_invoice_id DESC;
        ";

        $query = $this->db->query($sql, array($customer_id, $customer_id, $tender_receipt_id, $tender_receipt_id));
        $data['data'] = $query->result_array();
        echo json_encode($data['data']);
    }


    public function get_data()
    {
        $table = $this->input->post('tbl');
        $rec_id = $this->input->post('id');

        $this->db->query('SET SQL_BIG_SELECTS=1');
        $rec_list = array();

        if ($table == 'vendor_payment_list_info_ajax') {

            $vendor_payment_id = $this->input->post('vendor_payment_id');

            $sql = "
                SELECT
                   a.*
                FROM vendor_payment_info AS a
                WHERE a.status = 'Active'
                AND a.vendor_payment_id = ?
                ORDER BY a.vendor_payment_id DESC
            ";

            $query = $this->db->query($sql, array($vendor_payment_id));
            $rec_list = $query->result_array();
        }
        if ($table == 'tender_receipt_info_invoice_list') {

            $tender_receipt_id = $this->input->post('tender_receipt_id');

            $sql = "
                SELECT
                    a.*
                FROM tender_receipt_info AS a
                WHERE a.status = 'Active'
                AND a.tender_receipt_id = ?
                ORDER BY a.tender_receipt_id DESC
            ";

            $query = $this->db->query($sql, array($tender_receipt_id));
            $rec_list = $query->result_array();
        }

        echo json_encode($rec_list);
    }

    public function tender_enquiry_id_search()
    {
        $term = $this->input->post('search');


        $sql = "      
            SELECT 
            concat(a.tender_enquiry_id , ' || ', ifnull(b.company_code,'') , ' || ', ifnull(a.company_sno,'') ,  ' || ' , ifnull(c.customer_code,'') ,  ' || ' , ifnull(a.customer_sno,''),  ' || ' , ifnull(a.enquiry_no,'')) as tender_ref,
            concat(ifnull(b.company_code,'') , '/', ifnull(a.company_sno,'') ,  '/' , ifnull(c.customer_code,'') ,  '/' , ifnull(a.customer_sno,''),  '/' , ifnull(a.enquiry_no,'')) as enq1,
            concat(ifnull(b.company_code,'') , '/', ifnull(a.company_sno,'') ,  '/' , ifnull(c.customer_code,'') ,  '/' , ifnull(a.customer_sno,''),  '/' , DATE_FORMAT(a.enquiry_date,'%Y') ) as enq,
            a.company_id,
            a.customer_id,
            a.tender_enquiry_id,
            c.customer_name,
            a.enquiry_no
            FROM tender_enquiry_info AS a
            LEFT JOIN company_info AS b ON a.company_id = b.company_id AND b.status = 'Active'
            LEFT JOIN customer_info AS c ON a.customer_id = c.customer_id AND c.status = 'Active'
            WHERE a.`status` = 'Active' 
            HAVING enq LIKE '%" . $this->db->escape_like_str($term) . "%'
                OR tender_ref LIKE '%" . $this->db->escape_like_str($term) . "%'
                OR enquiry_no LIKE '%" . $this->db->escape_like_str($term) . "%'
            ORDER BY a.tender_enquiry_id desc, a.enquiry_no ASC  
        ";
        //and a.enquiry_no like '%" . $this->db->escape_like_str($term) . "%'

        $query = $this->db->query($sql);

        $result = [];

        foreach ($query->result() as $row) {
            $result[] = [
                'label' => $row->enq,       // what user sees 
                //'value' => $row->enq . ' [ ' . $row->enquiry_no . ' ]',        // filled in textbox
                'value' => $row->enq,        // filled in textbox
                'company_id' => $row->company_id,
                'customer_id' => $row->customer_id,
                'tender_enquiry_id' => $row->tender_enquiry_id,
                'customer_name' => $row->customer_name,
                'enquiry_no' => $row->enquiry_no
            ];
        }
        echo json_encode($result);

    }


    public function vendor_payment_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        // Dynamically ensure columns exist in vendor_payment_info
        if (!$this->db->field_exists('is_without_bill', 'vendor_payment_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('vendor_payment_info', [
                'is_without_bill' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ]
            ]);
        }
        if (!$this->db->field_exists('without_bill_amount', 'vendor_payment_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('vendor_payment_info', [
                'without_bill_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '14,3',
                    'default' => 0.000
                ]
            ]);
        }
        if (!$this->db->field_exists('cash_category_id', 'vendor_payment_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('vendor_payment_info', [
                'cash_category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }

        $data['js'] = 'payment/vendor-payment-list.inc';
        $data['title'] = 'Supplier Payment List';

        // ===================== ADD =====================
        if ($this->input->post('mode') == 'Add') {
            // echo '<pre>';
            // print_r($_POST);
            // echo '</pre>';
            // exit;
            $this->db->trans_start();

            $payment_mode = $this->input->post('payment_mode');
            $cash_category_id = ($payment_mode == 'Cash') ? ($this->input->post('cash_category_id') ?: NULL) : NULL;
            $bank_id = ($payment_mode == 'Bank') ? ($this->input->post('bank_id') ?: NULL) : NULL;
            $payment_type = ($payment_mode == 'Bank') ? ($this->input->post('payment_type') ?: NULL) : NULL;
            $is_cheque = ($payment_mode == 'Bank' && in_array($payment_type, ['Cheque', 'Check']));
            $cheque_date = $is_cheque ? ($this->input->post('cheque_date') ?: NULL) : NULL;
            $cheque_no = $is_cheque ? ($this->input->post('cheque_no') ?: NULL) : NULL;
            $cheque_bank = $is_cheque ? ($this->input->post('cheque_bank') ?: NULL) : NULL;

            $ins = array(
                'payment_date' => $this->input->post('payment_date'),
                'vendor_id' => $this->input->post('vendor_id'),
                'payment_mode' => $payment_mode,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'payment_type' => $payment_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'amount' => $this->input->post('amount'),
                'is_without_bill' => $this->input->post('is_without_bill') ? 1 : 0,
                'without_bill_amount' => $this->input->post('without_bill_amount') ?: 0.000,
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'created_date' => date('Y-m-d H:i:s')
            );
            $this->db->insert('vendor_payment_info', $ins);
            $vendor_payment_id = $this->db->insert_id();

            $selected_idxs = $this->input->post('selected_items') ?? [];
            $bill_id = $this->input->post('bill_id') ?? [];
            $bill_type = $this->input->post('bill_type') ?? [];
            $bill_amount = $this->input->post('bill_amount') ?? [];

            if (!empty($selected_idxs)) {
                foreach ($selected_idxs as $idx) {
                    $item_data = [
                        'vendor_payment_id' => $vendor_payment_id,
                        'bill_id' => $bill_id[$idx] ?? 0,
                        'bill_type' => $bill_type[$idx] ?? '',
                        'bill_amount' => $bill_amount[$idx] ?? 0.000,
                        'status' => 'Active',
                    ];
                    $this->db->insert('vendor_payment_bill_info', $item_data);
                }
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Error saving data. Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Supplier payment saved successfully.');
            }

            redirect('vendor-payment-list');
        }

        // ===================== EDIT =====================
        if ($this->input->post('mode') == 'Edit') {

            // echo '<pre>';
            // print_r($_POST);
            // echo '</pre>';
            // exit;

            $this->db->trans_start();

            $vendor_payment_id = $this->input->post('vendor_payment_id');

            $payment_mode = $this->input->post('payment_mode');
            $cash_category_id = ($payment_mode == 'Cash') ? ($this->input->post('cash_category_id') ?: NULL) : NULL;
            $bank_id = ($payment_mode == 'Bank') ? ($this->input->post('bank_id') ?: NULL) : NULL;
            $payment_type = ($payment_mode == 'Bank') ? ($this->input->post('payment_type') ?: NULL) : NULL;
            $is_cheque = ($payment_mode == 'Bank' && in_array($payment_type, ['Cheque', 'Check']));
            $cheque_date = $is_cheque ? ($this->input->post('cheque_date') ?: NULL) : NULL;
            $cheque_no = $is_cheque ? ($this->input->post('cheque_no') ?: NULL) : NULL;
            $cheque_bank = $is_cheque ? ($this->input->post('cheque_bank') ?: NULL) : NULL;

            $upd = array(
                'payment_date' => $this->input->post('payment_date'),
                'vendor_id' => $this->input->post('vendor_id'),
                'payment_mode' => $payment_mode,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'payment_type' => $payment_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'amount' => $this->input->post('amount'),
                'is_without_bill' => $this->input->post('is_without_bill') ? 1 : 0,
                'without_bill_amount' => $this->input->post('without_bill_amount') ?: 0.000,
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'created_date' => date('Y-m-d H:i:s')
            );
            $this->db->where('vendor_payment_id', $vendor_payment_id);
            $this->db->update('vendor_payment_info', $upd);

            $selected_idxs = $this->input->post('selected_items') ?? [];
            $vendor_payment_bill_id = $this->input->post('vendor_payment_bill_id') ?? [];
            $bill_id = $this->input->post('bill_id') ?? [];
            $bill_type = $this->input->post('bill_type') ?? [];
            $bill_amount = $this->input->post('inv_amount') ?? [];

            // Collect the IDs that were checked (selected) and already exist in DB
            $checked_existing_ids = [];

            foreach ($selected_idxs as $idx) {
                $item_data = [
                    'vendor_payment_id' => $vendor_payment_id,
                    'bill_id' => $bill_id[$idx] ?? 0,
                    'bill_type' => $bill_type[$idx] ?? '',
                    'bill_amount' => $bill_amount[$idx] ?? 0.000,
                    'status' => 'Active',
                ];

                if (!empty($vendor_payment_bill_id[$idx])) {
                    // Existing row → UPDATE
                    $this->db->where('vendor_payment_bill_id', $vendor_payment_bill_id[$idx]);
                    $this->db->update('vendor_payment_bill_info', $item_data);

                    $checked_existing_ids[] = $vendor_payment_bill_id[$idx];
                } else {
                    // New row → INSERT
                    $this->db->insert('vendor_payment_bill_info', $item_data);
                }
            }


            $all_existing_ids = array_filter($vendor_payment_bill_id, function ($v) {
                return !empty($v);
            });

            $ids_to_delete = array_diff($all_existing_ids, $checked_existing_ids);

            if (!empty($ids_to_delete)) {
                $this->db->where_in('vendor_payment_bill_id', array_values($ids_to_delete));
                $this->db->update('vendor_payment_bill_info', ['status' => 'Deleted']);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Error updating data. Please try again.');
            } else {
                $this->session->set_flashdata('success', 'Supplier payment updated successfully.');
            }

            redirect('vendor-payment-list');
        }

        $where = "1=1";

        // ===================== SEARCH FILTERS =====================
        if ($this->input->post('srch_vendor_id') !== null) {
            $data['srch_vendor_id'] = $srch_vendor_id = $this->input->post('srch_vendor_id');
            $this->session->set_userdata('srch_vendor_id', $srch_vendor_id);
        } elseif ($this->session->userdata('srch_vendor_id')) {
            $data['srch_vendor_id'] = $srch_vendor_id = $this->session->userdata('srch_vendor_id');
        } else {
            $data['srch_vendor_id'] = $srch_vendor_id = '';
        }

        if (!empty($srch_vendor_id)) {
            $where .= " AND a.vendor_id = '" . $this->db->escape_str($srch_vendor_id) . "'";
        }

        if ($this->input->post('srch_enquiry_no') !== null) {
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->input->post('srch_enquiry_no');
            $this->session->set_userdata('vendor_payment_srch_enquiry_no', $srch_enquiry_no);
        } elseif ($this->session->userdata('vendor_payment_srch_enquiry_no')) {
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->session->userdata('vendor_payment_srch_enquiry_no');
        } else {
            $data['srch_enquiry_no'] = $srch_enquiry_no = '';
        }

        if ($this->input->post('tender_enquiry_id_value_id') !== null) {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = $this->input->post('tender_enquiry_id_value_id');
            $this->session->set_userdata('vendor_payment_tender_enquiry_id_value_id', $tender_enquiry_id_value_id);
        } elseif ($this->session->userdata('vendor_payment_tender_enquiry_id_value_id')) {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = $this->session->userdata('vendor_payment_tender_enquiry_id_value_id');
        } else {
            $data['tender_enquiry_id_value_id'] = $tender_enquiry_id_value_id = '';
        }

        if (!empty($tender_enquiry_id_value_id)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM vendor_payment_bill_info vpbi_f
                LEFT JOIN vendor_purchase_invoice_info vpi_f ON vpi_f.vendor_purchase_invoice_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Purchase Invoice'
                LEFT JOIN vendor_purchase_multiple_invoice_item_info vpmii_f ON vpmii_f.vendor_purchase_multiple_invoice_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Multiple Purchase Invoice' AND vpmii_f.status = 'Active'
                LEFT JOIN local_purchase_bill_info lpb_f ON lpb_f.local_purchase_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Local Bill'
                LEFT JOIN dp_bill_info dpb_f ON dpb_f.dp_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Delivery Bill'
                LEFT JOIN customs_bill_info cb_f ON cb_f.customs_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Customs Bill'
                WHERE vpbi_f.vendor_payment_id = a.vendor_payment_id
                AND vpbi_f.status = 'Active'
                AND COALESCE(vpi_f.tender_enquiry_id, vpmii_f.tender_enquiry_id, lpb_f.tender_enquiry_id, dpb_f.tender_enquiry_id, cb_f.tender_enquiry_id) = '" . $this->db->escape_str($tender_enquiry_id_value_id) . "'
            )";
        } elseif (!empty($srch_enquiry_no)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM vendor_payment_bill_info vpbi_f
                LEFT JOIN vendor_purchase_invoice_info vpi_f ON vpi_f.vendor_purchase_invoice_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Purchase Invoice'
                LEFT JOIN vendor_purchase_multiple_invoice_item_info vpmii_f ON vpmii_f.vendor_purchase_multiple_invoice_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Multiple Purchase Invoice' AND vpmii_f.status = 'Active'
                LEFT JOIN local_purchase_bill_info lpb_f ON lpb_f.local_purchase_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Local Bill'
                LEFT JOIN dp_bill_info dpb_f ON dpb_f.dp_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Delivery Bill'
                LEFT JOIN customs_bill_info cb_f ON cb_f.customs_bill_id = vpbi_f.bill_id AND vpbi_f.bill_type = 'Customs Bill'
                LEFT JOIN tender_enquiry_info tei_f ON tei_f.tender_enquiry_id = COALESCE(vpi_f.tender_enquiry_id, vpmii_f.tender_enquiry_id, lpb_f.tender_enquiry_id, dpb_f.tender_enquiry_id, cb_f.tender_enquiry_id)
                WHERE vpbi_f.vendor_payment_id = a.vendor_payment_id
                AND vpbi_f.status = 'Active'
                AND (
                    tei_f.enquiry_no LIKE '%" . $this->db->escape_like_str($srch_enquiry_no) . "%'
                    OR get_tender_info(COALESCE(vpi_f.tender_enquiry_id, vpmii_f.tender_enquiry_id, lpb_f.tender_enquiry_id, dpb_f.tender_enquiry_id, cb_f.tender_enquiry_id)) LIKE '%" . $this->db->escape_like_str($srch_enquiry_no) . "%'
                )
            )";
        }

        if ($this->input->post('srch_voucher_no') !== null) {
            $data['srch_voucher_no'] = $srch_voucher_no = trim((string) $this->input->post('srch_voucher_no'));
            $this->session->set_userdata('vendor_payment_srch_voucher_no', $srch_voucher_no);
        } elseif ($this->session->userdata('vendor_payment_srch_voucher_no')) {
            $data['srch_voucher_no'] = $srch_voucher_no = $this->session->userdata('vendor_payment_srch_voucher_no');
        } else {
            $data['srch_voucher_no'] = $srch_voucher_no = '';
        }

        if (!empty($srch_voucher_no)) {
            $esc_vno = $this->db->escape_like_str($srch_voucher_no);
            $where .= " AND (a.payment_no LIKE '%{$esc_vno}%' OR LPAD(CAST(a.payment_no AS UNSIGNED), 4, '0') LIKE '%{$esc_vno}%')";
        }

        if ($this->input->post('srch_bill_no') !== null) {
            $data['srch_bill_no'] = $srch_bill_no = $this->input->post('srch_bill_no');
            $this->session->set_userdata('vendor_payment_srch_bill_no', $srch_bill_no);
        } elseif ($this->session->userdata('vendor_payment_srch_bill_no')) {
            $data['srch_bill_no'] = $srch_bill_no = $this->session->userdata('vendor_payment_srch_bill_no');
        } else {
            $data['srch_bill_no'] = $srch_bill_no = '';
        }

        if (!empty($srch_bill_no)) {
            $where .= " AND EXISTS (
                SELECT 1 FROM vendor_payment_bill_info vpbi_b
                LEFT JOIN vendor_purchase_invoice_info vpi_b ON vpi_b.vendor_purchase_invoice_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Purchase Invoice'
                LEFT JOIN vendor_purchase_multiple_invoice_info vpmi_b ON vpmi_b.vendor_purchase_multiple_invoice_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Multiple Purchase Invoice'
                LEFT JOIN local_purchase_bill_info lpb_b ON lpb_b.local_purchase_bill_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Local Bill'
                LEFT JOIN dp_bill_info dpb_b ON dpb_b.dp_bill_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Delivery Bill'
                LEFT JOIN customs_bill_info cb_b ON cb_b.customs_bill_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Customs Bill'
                LEFT JOIN vendor_opening_balance_info vob_b ON vob_b.opening_id = vpbi_b.bill_id AND vpbi_b.bill_type = 'Opening Balance'
                WHERE vpbi_b.vendor_payment_id = a.vendor_payment_id
                AND vpbi_b.status = 'Active'
                AND (
                    vpi_b.invoice_no LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                    OR vpmi_b.invoice_no LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                    OR lpb_b.invoice_no LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                    OR dpb_b.invoice_no LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                    OR cb_b.invoice_no LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                    OR CONCAT('OB-', LPAD(vob_b.opening_id, 3, '0')) LIKE '%" . $this->db->escape_like_str($srch_bill_no) . "%'
                )
            )";
        }

        if ($this->input->post('srch_payment_mode') !== null) {
            $data['srch_payment_mode'] = $srch_payment_mode = $this->input->post('srch_payment_mode');
            $this->session->set_userdata('vendor_payment_srch_payment_mode', $srch_payment_mode);
        } elseif ($this->session->userdata('vendor_payment_srch_payment_mode')) {
            $data['srch_payment_mode'] = $srch_payment_mode = $this->session->userdata('vendor_payment_srch_payment_mode');
        } else {
            $data['srch_payment_mode'] = $srch_payment_mode = '';
        }

        if (!empty($srch_payment_mode)) {
            $where .= " AND a.payment_mode = '" . $this->db->escape_str($srch_payment_mode) . "'";
        }

        if ($this->input->post('srch_payment_type') !== null) {
            $data['srch_payment_type'] = $srch_payment_type = $this->input->post('srch_payment_type');
            $this->session->set_userdata('vendor_payment_srch_payment_type', $srch_payment_type);
        } elseif ($this->session->userdata('vendor_payment_srch_payment_type')) {
            $data['srch_payment_type'] = $srch_payment_type = $this->session->userdata('vendor_payment_srch_payment_type');
        } else {
            $data['srch_payment_type'] = $srch_payment_type = '';
        }

        if (!empty($srch_payment_type)) {
            $where .= " AND a.payment_type = '" . $this->db->escape_str($srch_payment_type) . "'";
        }

        if ($this->input->post('srch_cash_category_id') !== null) {
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->input->post('srch_cash_category_id');
            $this->session->set_userdata('vendor_payment_srch_cash_category_id', $srch_cash_category_id);
        } elseif ($this->session->userdata('vendor_payment_srch_cash_category_id')) {
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->session->userdata('vendor_payment_srch_cash_category_id');
        } else {
            $data['srch_cash_category_id'] = $srch_cash_category_id = '';
        }

        if (!empty($srch_cash_category_id)) {
            $where .= " AND a.cash_category_id = '" . $this->db->escape_str($srch_cash_category_id) . "'";
        }

        if ($this->input->post('srch_bank_id') !== null) {
            $data['srch_bank_id'] = $srch_bank_id = $this->input->post('srch_bank_id');
            $this->session->set_userdata('vendor_payment_srch_bank_id', $srch_bank_id);
        } elseif ($this->session->userdata('vendor_payment_srch_bank_id')) {
            $data['srch_bank_id'] = $srch_bank_id = $this->session->userdata('vendor_payment_srch_bank_id');
        } else {
            $data['srch_bank_id'] = $srch_bank_id = '';
        }

        if (!empty($srch_bank_id)) {
            $where .= " AND a.bank_id = '" . $this->db->escape_str($srch_bank_id) . "'";
        }

        $this->load->library('pagination');

        $cnt_sql = "SELECT COUNT(*) as cnt FROM vendor_payment_info as a WHERE a.status != 'Delete' AND $where";
        $cnt_query = $this->db->query($cnt_sql);
        $cnt_row = $cnt_query->row_array();
        $data['total_records'] = $cnt = (int) ($cnt_row['cnt'] ?? 0);

        $offset = (int) ($this->uri->segment(3) ? $this->uri->segment(3) : $this->uri->segment(2, 0));
        $data['sno'] = $offset;

        $config['base_url'] = site_url('vendor-payment-list');
        $config['total_rows'] = $cnt;
        $config['per_page'] = 50;
        $config['uri_segment'] = 2;
        $config['attributes'] = array('class' => 'page-link');
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a href="#" class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['prev_link'] = "Prev";
        $config['next_link'] = "Next";
        $this->pagination->initialize($config);

        $limit = (int) $config['per_page'];


        $data['record_list'] = array();

        $sql = "
            SELECT
                date_format(a.payment_date, '%d-%m-%Y') as payment_date,
                a.payment_no,
                c.vendor_name,
                a.vendor_payment_id,
                a.payment_mode,
                a.payment_type,
                a.cheque_date,
                a.cheque_no,
                a.cheque_bank,
                a.amount,
                a.remarks,
                a.status,  
                b.bank_name,
                cc.category_name,
                bills.bill_nos,
                bills.enquiry_nos
            FROM vendor_payment_info AS a
            LEFT JOIN company_bank_info AS b ON b.bank_id = a.bank_id AND b.status = 'Active'
            LEFT JOIN cash_category AS cc ON cc.cash_category_id = a.cash_category_id AND cc.status = 'Active'
            LEFT JOIN vendor_info AS c ON c.vendor_id = a.vendor_id AND c.status = 'Active'
            LEFT JOIN (
                SELECT 
                    vpbi.vendor_payment_id,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT(
                            CASE 
                                WHEN vpbi.bill_type = 'Purchase Invoice' THEN vpi.invoice_no
                                WHEN vpbi.bill_type = 'Multiple Purchase Invoice' THEN vpmi.invoice_no
                                WHEN vpbi.bill_type = 'Local Bill' THEN lpb.invoice_no
                                WHEN vpbi.bill_type = 'Delivery Bill' THEN dpb.invoice_no
                                WHEN vpbi.bill_type = 'Customs Bill' THEN cb.invoice_no
                                WHEN vpbi.bill_type = 'Opening Balance' THEN CONCAT('OB-', LPAD(vob.opening_id, 3, '0'))
                                ELSE NULL
                            END,
                            ' [ ',
                            FORMAT(vpbi.bill_amount, 3),
                            ' ] '
                        )
                        SEPARATOR '<br>'
                    ) AS bill_nos,
                    GROUP_CONCAT(DISTINCT 
                        CASE 
                            WHEN vpbi.bill_type = 'Purchase Invoice' AND vpi.tender_enquiry_id > 0 THEN get_tender_info(vpi.tender_enquiry_id)
                            WHEN vpbi.bill_type = 'Multiple Purchase Invoice' THEN (SELECT GROUP_CONCAT(DISTINCT get_tender_info(mi.tender_enquiry_id) SEPARATOR '<br>') FROM vendor_purchase_multiple_invoice_item_info mi WHERE mi.vendor_purchase_multiple_invoice_id = vpbi.bill_id AND mi.status = 'Active' AND mi.tender_enquiry_id > 0)
                            WHEN vpbi.bill_type = 'Local Bill' AND lpb.tender_enquiry_id > 0 THEN get_tender_info(lpb.tender_enquiry_id)
                            WHEN vpbi.bill_type = 'Delivery Bill' AND dpb.tender_enquiry_id > 0 THEN get_tender_info(dpb.tender_enquiry_id)
                            WHEN vpbi.bill_type = 'Customs Bill' AND cb.tender_enquiry_id > 0 THEN get_tender_info(cb.tender_enquiry_id)
                            ELSE NULL
                        END
                        SEPARATOR '<br>'
                    ) AS enquiry_nos
                FROM vendor_payment_bill_info vpbi
                LEFT JOIN vendor_purchase_invoice_info vpi ON vpi.vendor_purchase_invoice_id = vpbi.bill_id AND vpbi.bill_type = 'Purchase Invoice' AND vpi.status = 'Active'
                LEFT JOIN vendor_purchase_multiple_invoice_info vpmi ON vpmi.vendor_purchase_multiple_invoice_id = vpbi.bill_id AND vpbi.bill_type = 'Multiple Purchase Invoice' AND vpmi.status = 'Active'
                LEFT JOIN local_purchase_bill_info lpb ON lpb.local_purchase_bill_id = vpbi.bill_id AND vpbi.bill_type = 'Local Bill' AND lpb.status = 'Active'
                LEFT JOIN dp_bill_info dpb ON dpb.dp_bill_id = vpbi.bill_id AND vpbi.bill_type = 'Delivery Bill' AND dpb.status = 'Active'
                LEFT JOIN customs_bill_info cb ON cb.customs_bill_id = vpbi.bill_id AND vpbi.bill_type = 'Customs Bill' AND cb.status = 'Active'
                LEFT JOIN vendor_opening_balance_info vob ON vob.opening_id = vpbi.bill_id AND vpbi.bill_type = 'Opening Balance'
                WHERE vpbi.status = 'Active'
                GROUP BY vpbi.vendor_payment_id
            ) AS bills ON bills.vendor_payment_id = a.vendor_payment_id
            WHERE a.status = 'Active'
            AND $where
            ORDER BY a.vendor_payment_id DESC
            LIMIT ?, ?
        ";

        $query = $this->db->query($sql, array($offset, $limit));
        $data['record_list'] = $query->result_array();

        $data['customer_opt'] = [];
        $data['vendor_opt'] = [];
        $data['receipt_mode_opt'] = ['' => 'Select Receipt Type', 'Cash' => 'Cash', 'Bank' => 'Bank'];


        $data['bank_opt'] = [];
        $sql = "
            SELECT bank_id, bank_name
            FROM company_bank_info
            WHERE status = 'Active'
            ORDER BY bank_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['bank_opt'][$row['bank_id']] = $row['bank_name'];
        }

        $data['cash_categories_opt'] = [];
        $sql = "
            SELECT cash_category_id, category_name
            FROM cash_category
            WHERE status = 'Active'
            AND category_type IN ('Outward', 'Both', 'Cash')
            ORDER BY category_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['cash_categories_opt'][$row['cash_category_id']] = $row['category_name'];
        }

        $sql = "
            SELECT vendor_id, vendor_name
            FROM vendor_info
            WHERE status = 'Active'
            ORDER BY vendor_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['vendor_opt'][$row['vendor_id']] = $row['vendor_name'];
        }

        $data['pagination'] = $this->pagination->create_links();

        $this->load->view('page/payment/vendor-payment-list', $data);
    }

    public function get_vendor_list_tender_enquiry_id()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode([]);
            return;
        }

        $tender_enquiry_id = $this->input->post('srch_tender_enquiry_id') ?: $this->input->post('tender_enquiry_id');
        $customer_id = $this->input->post('srch_customer_id');

        if (empty($tender_enquiry_id)) {
            echo json_encode([]);
            return;
        }

        $where_cust = "";
        $params = [$tender_enquiry_id, $tender_enquiry_id, $tender_enquiry_id, $tender_enquiry_id, $tender_enquiry_id, $tender_enquiry_id];
        if (!empty($customer_id)) {
            $where_cust = " AND a.customer_id = " . (int) $customer_id;
        }

        $sql = "
            SELECT 
                vendor_id,
                vendor_name
            FROM (
                -- Vendor Purchase Invoices
                SELECT a.vendor_id, b.vendor_name
                FROM vendor_purchase_invoice_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust

                UNION

                -- Multiple Customer Vendor Purchase Invoices
                SELECT a.vendor_id, b.vendor_name
                FROM vendor_purchase_multiple_invoice_info a
                JOIN vendor_purchase_multiple_invoice_item_info mi ON mi.vendor_purchase_multiple_invoice_id = a.vendor_purchase_multiple_invoice_id AND mi.status = 'Active'
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND mi.tender_enquiry_id = ? " . (!empty($customer_id) ? " AND mi.customer_id = " . (int) $customer_id : "") . "

                UNION

                -- Local Purchase Bills
                SELECT a.vendor_id, b.vendor_name
                FROM local_purchase_bill_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust

                UNION

                -- DP Bills
                SELECT a.vendor_id, b.vendor_name
                FROM dp_bill_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust

                UNION

                -- Customs Bills
                SELECT a.vendor_id, b.vendor_name
                FROM customs_bill_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust

                UNION

                -- Purchase Orders
                SELECT a.vendor_id, b.vendor_name
                FROM vendor_po_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust

                UNION

                -- Vendor Rate Enquiries
                SELECT a.vendor_id, b.vendor_name
                FROM vendor_rate_enquiry_info a
                JOIN vendor_info b ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' AND a.tender_enquiry_id = ? $where_cust
            ) AS v
            WHERE vendor_id IS NOT NULL AND vendor_id > 0
            ORDER BY vendor_name ASC
        ";

        $query = $this->db->query($sql, $params);

        echo json_encode($query->result_array());
    }

    private function _vendor_bill_advance_join($vendor_id)
    {
        if (!$this->db->table_exists('vendor_advance_payment_info')) {
            return '';
        }
        $vid = (int) $vendor_id;
        return "
            LEFT JOIN (
                SELECT 
                    bill_id,
                    bill_type,
                    SUM(adv_amount) AS adv_paid
                FROM (
                    SELECT 
                        vpi.vendor_purchase_invoice_id AS bill_id,
                        'Purchase Invoice' AS bill_type,
                        CASE
                            WHEN vap.invoice_ids IS NOT NULL AND TRIM(vap.invoice_ids) != '' THEN
                                vap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(vap.invoice_ids, ' ', '')) - LENGTH(REPLACE(REPLACE(vap.invoice_ids, ' ', ''), ',', '')) + 1))
                            ELSE
                                vap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(vap.invoice_no, ' ', '')) - LENGTH(REPLACE(REPLACE(vap.invoice_no, ' ', ''), ',', '')) + 1))
                        END AS adv_amount
                    FROM vendor_advance_payment_info vap
                    JOIN vendor_purchase_invoice_info vpi
                        ON vpi.status = 'Active'
                        AND vpi.vendor_id = {$vid}
                        AND (
                            (vap.invoice_ids IS NOT NULL AND TRIM(vap.invoice_ids) != '' AND FIND_IN_SET(vpi.vendor_purchase_invoice_id, REPLACE(vap.invoice_ids, ' ', '')) > 0)
                            OR ((vap.invoice_ids IS NULL OR TRIM(vap.invoice_ids) = '') AND vap.invoice_no IS NOT NULL AND TRIM(vap.invoice_no) != '' AND FIND_IN_SET(TRIM(vpi.invoice_no), REPLACE(vap.invoice_no, ' ', '')) > 0)
                        )
                    WHERE vap.status = 'Active'
                      AND vap.vendor_id = {$vid}

                    UNION ALL

                    SELECT 
                        vpmi.vendor_purchase_multiple_invoice_id AS bill_id,
                        'Multiple Purchase Invoice' AS bill_type,
                        CASE
                            WHEN vap.invoice_ids IS NOT NULL AND TRIM(vap.invoice_ids) != '' THEN
                                vap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(vap.invoice_ids, ' ', '')) - LENGTH(REPLACE(REPLACE(vap.invoice_ids, ' ', ''), ',', '')) + 1))
                            ELSE
                                vap.adv_payment_amt / GREATEST(1, (LENGTH(REPLACE(vap.invoice_no, ' ', '')) - LENGTH(REPLACE(REPLACE(vap.invoice_no, ' ', ''), ',', '')) + 1))
                        END AS adv_amount
                    FROM vendor_advance_payment_info vap
                    JOIN vendor_purchase_multiple_invoice_info vpmi
                        ON vpmi.status = 'Active'
                        AND vpmi.vendor_id = {$vid}
                        AND (
                            (vap.invoice_ids IS NOT NULL AND TRIM(vap.invoice_ids) != '' AND FIND_IN_SET(vpmi.vendor_purchase_multiple_invoice_id, REPLACE(vap.invoice_ids, ' ', '')) > 0)
                            OR ((vap.invoice_ids IS NULL OR TRIM(vap.invoice_ids) = '') AND vap.invoice_no IS NOT NULL AND TRIM(vap.invoice_no) != '' AND FIND_IN_SET(TRIM(vpmi.invoice_no), REPLACE(vap.invoice_no, ' ', '')) > 0)
                        )
                    WHERE vap.status = 'Active'
                      AND vap.vendor_id = {$vid}
                ) AS adv_combined
                GROUP BY bill_id, bill_type
            ) AS adv ON adv.bill_id = f.bill_id AND adv.bill_type = f.bill_type
        ";
    }

    public function get_vendor_payment_blil_list()
    {

        $vendor_id = (int) $this->input->post('vendor_id');
        $has_adv = $this->db->table_exists('vendor_advance_payment_info');
        $adv_join = $this->_vendor_bill_advance_join($vendor_id);
        $adv_col = $has_adv ? "IFNULL(adv.adv_paid, 0)" : "0";

        $sql = "
            SELECT 
                f.bill_id, 
                date_format(f.invoice_date, '%d-%m-%Y') as bill_date,
                f.invoice_no as bill_no,
                f.vendor_name,
              get_tender_info(f.tender_enquiry_id) as tender_details,
                f.bill_type,
                f.total_amount, 

                (IFNULL(SUM(vrb.bill_amount), 0) + {$adv_col}) AS paid_amount, 
                (f.total_amount - IFNULL(SUM(vrb.bill_amount), 0) - {$adv_col}) AS balance_amount, 

                CASE 
                    WHEN (f.total_amount - IFNULL(SUM(vrb.bill_amount), 0) - {$adv_col}) <= 0 THEN 'Paid'
                    ELSE 'Unpaid'
                END AS payment_status

            FROM (

                -- Purchase Bill
                SELECT
                    a.vendor_purchase_invoice_id AS bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no,
                    b.vendor_name,
                    COALESCE(a.total_amount_inc_addl, a.total_amount) AS total_amount,
                    'Purchase Invoice' AS bill_type
                FROM vendor_purchase_invoice_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Local Bill
                SELECT
                    a.local_purchase_bill_id,
                    a.invoice_date, 
                    a.tender_enquiry_id,
                    a.invoice_no,
                    b.vendor_name,
                    a.tot_amt_with_tax,
                    'Local Bill'
                FROM local_purchase_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Delivery Bill
                SELECT
                    a.dp_bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no,
                    b.vendor_name,
                    a.g_total,
                    'Delivery Bill'
                FROM dp_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Customs Bill (For Accountable bills: bill_amount + vat_amt)
                SELECT
                    a.customs_bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no,
                    b.vendor_name,
                    a.customs_payable AS customs_tot_amt,
                    'Customs Bill'
                FROM customs_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.ac_type_opt = 'Accountable'
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Multiple Customer Purchase Bill
                SELECT
                    a.vendor_purchase_multiple_invoice_id AS bill_id,
                    a.invoice_date,
                    (SELECT mi.tender_enquiry_id FROM vendor_purchase_multiple_invoice_item_info mi WHERE mi.vendor_purchase_multiple_invoice_id = a.vendor_purchase_multiple_invoice_id AND mi.status = 'Active' LIMIT 1) AS tender_enquiry_id,
                    a.invoice_no,
                    b.vendor_name,
                    COALESCE(a.total_amount_inc_addl, a.total_amount) AS total_amount,
                    'Multiple Purchase Invoice' AS bill_type
                FROM vendor_purchase_multiple_invoice_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Opening Balance
                SELECT
                    a.opening_id AS bill_id,
                    a.opening_date AS invoice_date,
                    0 AS tender_enquiry_id,
                    CONCAT('OB-', LPAD(a.opening_id, 3, '0')) AS invoice_no,
                    b.vendor_name,
                    a.opening_amount AS total_amount,
                    'Opening Balance' AS bill_type
                FROM vendor_opening_balance_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.vendor_id = $vendor_id AND a.balance_type = 'CR'

            ) AS f

            LEFT JOIN vendor_payment_bill_info vrb 
                ON vrb.bill_id = f.bill_id 
                AND vrb.bill_type = f.bill_type
                AND vrb.status = 'Active'
            {$adv_join}

            GROUP BY 
                f.bill_id,
                f.invoice_date,
                f.invoice_no,
                f.vendor_name,
                f.bill_type,
                f.total_amount" . ($has_adv ? ", adv.adv_paid" : "") . "
 				HAVING (f.total_amount - IFNULL(SUM(vrb.bill_amount), 0) - {$adv_col}) > 0
            ORDER BY f.invoice_date ASC, f.bill_id DESC;
        ";

        $query = $this->db->query($sql);
        echo json_encode($query->result_array());
    }
    public function load_vendor_payment_bill_edit_list_ajax()
    {

        $vendor_id = (int) $this->input->post('vendor_id');
        $vendor_payment_id = (int) $this->input->post('vendor_payment_id');
        $has_adv = $this->db->table_exists('vendor_advance_payment_info');
        $adv_join = $this->_vendor_bill_advance_join($vendor_id);
        $adv_col = $has_adv ? "IFNULL(adv.adv_paid, 0)" : "0";

        $sql = "
            SELECT 
                f.bill_id, 
                get_tender_info(f.tender_enquiry_id) as tender_details,
                DATE_FORMAT(f.invoice_date, '%d-%m-%Y') AS bill_date,
                f.invoice_no as bill_no,
                f.vendor_name,
                f.bill_type,
                f.total_amount,  
                (IFNULL(SUM(vrb_total.bill_amount), 0) + {$adv_col}) AS paid_amount, 
                MAX(vrb_current.bill_amount) AS current_paid_amount, 
                (f.total_amount - IFNULL(SUM(vrb_total.bill_amount), 0) - {$adv_col}) AS balance_amount,  
                MAX(vrb_current.vendor_payment_bill_id) AS vendor_payment_bill_id
                
            FROM (

                -- Purchase Bill
                SELECT
                    a.vendor_purchase_invoice_id AS bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no, 
                    b.vendor_name,
                    COALESCE(a.total_amount_inc_addl, a.total_amount) AS total_amount,
                    'Purchase Invoice' AS bill_type
                FROM vendor_purchase_invoice_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Local Bill
                SELECT
                    a.local_purchase_bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no, 
                    b.vendor_name,
                    a.tot_amt_with_tax,
                    'Local Bill'
                FROM local_purchase_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Delivery Bill
                SELECT
                    a.dp_bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no, 
                    b.vendor_name,
                    a.g_total,
                    'Delivery Bill'
                FROM dp_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Customs Bill (For Accountable bills: bill_amount + vat_amt)
                SELECT
                    a.customs_bill_id,
                    a.invoice_date,
                    a.tender_enquiry_id,
                    a.invoice_no, 
                    b.vendor_name,
                    a.customs_payable AS customs_tot_amt,
                    'Customs Bill'
                FROM customs_bill_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.ac_type_opt = 'Accountable'
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Multiple Customer Purchase Bill
                SELECT
                    a.vendor_purchase_multiple_invoice_id AS bill_id,
                    a.invoice_date,
                    (SELECT mi.tender_enquiry_id FROM vendor_purchase_multiple_invoice_item_info mi WHERE mi.vendor_purchase_multiple_invoice_id = a.vendor_purchase_multiple_invoice_id AND mi.status = 'Active' LIMIT 1) AS tender_enquiry_id,
                    a.invoice_no, 
                    b.vendor_name,
                    COALESCE(a.total_amount_inc_addl, a.total_amount) AS total_amount,
                    'Multiple Purchase Invoice' AS bill_type
                FROM vendor_purchase_multiple_invoice_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.status = 'Active' 
                    AND a.vendor_id = $vendor_id

                UNION ALL

                -- Opening Balance
                SELECT
                    a.opening_id AS bill_id,
                    a.opening_date AS invoice_date,
                    0 AS tender_enquiry_id,
                    CONCAT('OB-', LPAD(a.opening_id, 3, '0')) AS invoice_no,
                    b.vendor_name,
                    a.opening_amount AS total_amount,
                    'Opening Balance' AS bill_type
                FROM vendor_opening_balance_info a
                LEFT JOIN vendor_info b 
                    ON a.vendor_id = b.vendor_id AND b.status = 'Active'
                WHERE a.vendor_id = $vendor_id AND a.balance_type = 'CR'

            ) AS f 
            LEFT JOIN vendor_payment_bill_info vrb_total
                ON vrb_total.bill_id = f.bill_id 
                AND vrb_total.bill_type = f.bill_type
                AND vrb_total.status = 'Active' 
            LEFT JOIN vendor_payment_bill_info vrb_current
                ON vrb_current.bill_id = f.bill_id 
                AND vrb_current.bill_type = f.bill_type
                AND vrb_current.status = 'Active'
                AND vrb_current.vendor_payment_id = $vendor_payment_id
            {$adv_join}

            GROUP BY 
                f.bill_id,
                f.invoice_date,
                f.invoice_no,
                f.vendor_name,
                f.bill_type,
                f.total_amount" . ($has_adv ? ", adv.adv_paid" : "") . "
                
				HAVING 
				    (f.total_amount - IFNULL(SUM(vrb_total.bill_amount), 0) - {$adv_col}) > 0 
				    OR MAX(vrb_current.vendor_payment_bill_id) IS NOT NULL 
            ORDER BY f.invoice_date ASC, f.bill_id DESC
            ";
        $query = $this->db->query($sql);
        echo json_encode($query->result_array());
    }


    public function get_vendor_balance_summary()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $vendor_id = $this->input->post('vendor_id');
        if (empty($vendor_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Vendor ID']);
            exit;
        }

        $esc_vendor = $this->db->escape_str($vendor_id);
        $payment_date = $this->input->post('payment_date');

        $date_filter_bills = "";
        $date_filter_paid = "";
        $date_filter_adv = "";
        $date_filter_note = "";

        if (!empty($payment_date)) {
            $esc_date = $this->db->escape_str($payment_date);
            $date_filter_bills = " AND invoice_date <= '$esc_date'";
            $date_filter_paid = " AND payment_date <= '$esc_date'";
            $date_filter_adv = " AND adv_payment_date <= '$esc_date'";
            $date_filter_note = " AND note_date <= '$esc_date'";
        }

        // 1. Opening Balance
        $opening_amount = 0;
        $opening_type = 'CR';
        $op_query = $this->db->get_where('vendor_opening_balance_info', ['vendor_id' => $vendor_id]);
        if ($op_query->num_rows() > 0) {
            $op_row = $op_query->row_array();
            $opening_amount = (float) $op_row['opening_amount'];
            $opening_type = $op_row['balance_type'];
        }
        // CR = we owe vendor (positive balance), DR = vendor owes us
        $signed_opening = ($opening_type === 'CR') ? $opening_amount : -$opening_amount;

        // 2. Total Bills (all purchase types + supplier credit notes)
        $has_notes = $this->db->table_exists('credit_debit_note_info');
        $note_credit_union = $has_notes ? "
                UNION ALL

                SELECT total_amount
                FROM credit_debit_note_info
                WHERE status != 'Delete' AND party_type = 'Supplier' AND note_type = 'Credit' AND supplier_id = '$esc_vendor' {$date_filter_note}" : "";

        $bill_sql = "
            SELECT IFNULL(SUM(total_amount), 0) AS total_bills
            FROM (
                SELECT COALESCE(total_amount_inc_addl, total_amount) AS total_amount
                FROM vendor_purchase_invoice_info
                WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_bills}

                UNION ALL

                SELECT COALESCE(total_amount_inc_addl, total_amount) AS total_amount
                FROM vendor_purchase_multiple_invoice_info
                WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_bills}

                UNION ALL

                SELECT tot_amt_with_tax AS total_amount
                FROM local_purchase_bill_info
                WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_bills}

                UNION ALL

                SELECT g_total AS total_amount
                FROM dp_bill_info
                WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_bills}

                UNION ALL

                SELECT customs_payable AS total_amount
                FROM customs_bill_info
                WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND vendor_id = '$esc_vendor' {$date_filter_bills}
                {$note_credit_union}
            ) AS bills
        ";
        $bill_row = $this->db->query($bill_sql)->row_array();
        $total_bills = (float) ($bill_row['total_bills'] ?? 0);

        // 3. Total Bill Payments (vendor_payment_info) + Supplier Debit Notes
        $paid_sql = "SELECT IFNULL(SUM(amount), 0) AS total_paid
                        FROM vendor_payment_info
                        WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_paid}";
        $paid_row = $this->db->query($paid_sql)->row_array();
        $total_paid = (float) ($paid_row['total_paid'] ?? 0);

        $total_debit_notes = 0;
        if ($has_notes) {
            $dn_sql = "SELECT IFNULL(SUM(total_amount), 0) AS total_dn
                       FROM credit_debit_note_info
                       WHERE status != 'Delete' AND party_type = 'Supplier' AND note_type = 'Debit' AND supplier_id = '$esc_vendor' {$date_filter_note}";
            $total_debit_notes = (float) ($this->db->query($dn_sql)->row('total_dn') ?? 0);
        }

        // 4. Total Advance Payments (vendor_advance_payment_info)
        $adv_sql = "SELECT IFNULL(SUM(adv_payment_amt), 0) AS total_advance
                        FROM vendor_advance_payment_info
                        WHERE status = 'Active' AND vendor_id = '$esc_vendor' {$date_filter_adv}";
        $adv_row = $this->db->query($adv_sql)->row_array();
        $total_advance = (float) ($adv_row['total_advance'] ?? 0);

        // 5. Current Balance = Opening + Bills - Paid - Debit Notes - Advance
        $current_balance = $signed_opening + $total_bills - $total_paid - $total_debit_notes - $total_advance;

        echo json_encode([
            'status' => 'success',
            'opening_balance' => number_format($opening_amount, 3),
            'opening_type' => $opening_type,
            'total_bills' => number_format($total_bills, 3),
            'total_paid' => number_format($total_paid, 3),
            'total_advance' => number_format($total_advance, 3),
            'current_balance' => number_format($current_balance, 3),
            'is_credit' => ($current_balance >= 0),
        ]);
        exit;
    }

    public function get_customer_balance_summary()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $customer_id = $this->input->post('customer_id');
        if (empty($customer_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Customer ID']);
            exit;
        }

        $esc_customer = $this->db->escape_str($customer_id);
        $payment_date = $this->input->post('payment_date');

        $date_filter_inv = "";
        $date_filter_rec = "";
        $date_filter_adv = "";
        $date_filter_note = "";

        if (!empty($payment_date)) {
            $esc_date = $this->db->escape_str($payment_date);
            $date_filter_inv = " AND invoice_date <= '$esc_date'";
            $date_filter_rec = " AND receipt_date <= '$esc_date'";
            $date_filter_adv = " AND adv_payment_date <= '$esc_date'";
            $date_filter_note = " AND note_date <= '$esc_date'";
        }

        // 1. Opening Balance
        $opening_amount = 0;
        $opening_type = 'DR'; // Default to Debit (customer owes us)
        $op_query = $this->db->get_where('customer_opening_balance_info', ['customer_id' => $customer_id]);
        if ($op_query->num_rows() > 0) {
            $op_row = $op_query->row_array();
            $opening_amount = (float) $op_row['opening_amount'];
            $opening_type = $op_row['balance_type'];
        }
        // DR = customer owes us (positive balance), CR = we owe customer
        $signed_opening = ($opening_type === 'DR') ? $opening_amount : -$opening_amount;

        // 2. Total Invoices (Sales)
        $inv_sql = "SELECT IFNULL(SUM(total_amount), 0) AS total_invoices
                        FROM tender_enq_invoice_info
                        WHERE status = 'Active' AND customer_id = '$esc_customer' {$date_filter_inv}";
        $inv_row = $this->db->query($inv_sql)->row_array();
        $total_invoices = (float) ($inv_row['total_invoices'] ?? 0);

        // 3. Total Received (Receipts)
        $rec_sql = "SELECT IFNULL(SUM(amount), 0) AS total_receipts
                        FROM tender_receipt_info
                        WHERE status = 'Active' AND customer_id = '$esc_customer' {$date_filter_rec}";
        $rec_row = $this->db->query($rec_sql)->row_array();
        $total_receipts = (float) ($rec_row['total_receipts'] ?? 0);

        // 4. Total Advance Payments (customer_advance_payment_info) & Customer Credit/Debit Notes
        $total_advance = 0;
        if ($this->db->table_exists('customer_advance_payment_info')) {
            $adv_sql = "SELECT IFNULL(SUM(adv_payment_amt), 0) AS total_advance
                            FROM customer_advance_payment_info
                            WHERE status = 'Active' AND customer_id = '$esc_customer' {$date_filter_adv}";
            $adv_row = $this->db->query($adv_sql)->row_array();
            $total_advance = (float) ($adv_row['total_advance'] ?? 0);
        }

        $total_debit_notes = 0;
        $total_credit_notes = 0;
        if ($this->db->table_exists('credit_debit_note_info')) {
            $dn_sql = "SELECT IFNULL(SUM(total_amount), 0) AS amt
                       FROM credit_debit_note_info
                       WHERE status != 'Delete' AND party_type = 'Customer' AND note_type = 'Debit' AND customer_id = '$esc_customer' {$date_filter_note}";
            $total_debit_notes = (float) ($this->db->query($dn_sql)->row('amt') ?? 0);

            $cn_sql = "SELECT IFNULL(SUM(total_amount), 0) AS amt
                       FROM credit_debit_note_info
                       WHERE status != 'Delete' AND party_type = 'Customer' AND note_type = 'Credit' AND customer_id = '$esc_customer' {$date_filter_note}";
            $total_credit_notes = (float) ($this->db->query($cn_sql)->row('amt') ?? 0);
        }

        // 5. Current Balance = Signed Opening + Invoices + Debit Notes - Receipts - Advance - Credit Notes
        $current_balance = $signed_opening + $total_invoices + $total_debit_notes - $total_receipts - $total_advance - $total_credit_notes;

        echo json_encode([
            'status' => 'success',
            'opening_balance' => number_format($opening_amount, 3),
            'opening_type' => $opening_type,
            'total_invoices' => number_format($total_invoices, 3),
            'total_receipts' => number_format($total_receipts, 3),
            'total_advance' => number_format($total_advance, 3),
            'current_balance' => number_format($current_balance, 3),
            'is_debit' => ($current_balance >= 0),
        ]);
        exit;
    }

    public function get_account_opening_balance()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $payment_date = $this->input->post('payment_date') ?: ($this->input->post('receipt_date') ?: date('Y-m-d'));
        $payment_mode = $this->input->post('payment_mode') ?: $this->input->post('receipt_mode'); // 'Bank' or 'Cash'
        $bank_id = $this->input->post('bank_id') ? (int) $this->input->post('bank_id') : 0;
        $cash_category_id = $this->input->post('cash_category_id') ? (int) $this->input->post('cash_category_id') : 0;
        $exclude_payment_id = $this->input->post('exclude_payment_id') ? (int) $this->input->post('exclude_payment_id') : 0;
        $exclude_receipt_id = $this->input->post('exclude_receipt_id') ? (int) $this->input->post('exclude_receipt_id') : 0;

        $esc_date = $this->db->escape_str($payment_date);

        $account_name = '';
        $base_op = 0.000;
        $total_inward = 0.000;
        $total_outward = 0.000;
        $opening_balance = 0.000;

        if ($payment_mode === 'Bank') {
            if ($bank_id > 0) {
                $bank_row = $this->db->get_where('company_bank_info', ['bank_id' => $bank_id])->row_array();
                $account_name = $bank_row ? $bank_row['bank_name'] . (!empty($bank_row['branch']) ? ' (' . $bank_row['branch'] . ')' : '') : 'Bank #' . $bank_id;

                // 1. Base Opening Balance from cb_opening_balance_info
                $w_bank_op = "(bank_id = $bank_id OR bank_id IS NULL OR bank_id = 0)";
                $has_specific_bank_op = (int) $this->db->query("SELECT COUNT(*) AS c FROM cb_opening_balance_info WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Bank' AND bank_id = $bank_id")->row('c');
                if ($has_specific_bank_op > 0) {
                    $w_bank_op = "bank_id = $bank_id";
                }
                $sql_op = "SELECT COALESCE(SUM(amount), 0) AS base_amount 
                           FROM cb_opening_balance_info 
                           WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Bank' AND $w_bank_op";
                $base_op = (float) $this->db->query($sql_op)->row('base_amount');

                // 2. Inwards before payment_date
                $w_tr_exclude = $exclude_receipt_id ? " AND tender_receipt_id != $exclude_receipt_id" : "";
                $tr_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Bank' AND bank_id = $bank_id AND receipt_date < '$esc_date' $w_tr_exclude")->row('amt');
                $cin_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $bank_id AND IF(bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cheque_cleared_date, '0000-00-00'), inward_date), inward_date) < '$esc_date'")->row('amt');
                $pt_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM petty_cash_transactions WHERE status != 'Deleted' AND ac_type = 'Bank' AND bank_id = $bank_id AND transaction_type IN ('Inward', 'Income') AND transaction_date < '$esc_date'")->row('amt');
                $contra_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Bank' AND to_bank_id = $bank_id AND entry_date < '$esc_date'")->row('amt');
                $cap_in = 0.0;
                if ($this->db->table_exists('customer_advance_payment_info')) {
                    $cap_in = (float) $this->db->query("SELECT COALESCE(SUM(adv_payment_amt), 0) AS amt FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $bank_id AND adv_payment_date < '$esc_date'")->row('amt');
                }

                $total_inward = $tr_in + $cin_in + $pt_in + $contra_in + $cap_in;

                // 3. Outwards before payment_date
                $w_vp_exclude = $exclude_payment_id ? " AND vendor_payment_id != $exclude_payment_id" : "";
                $vp_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Bank' AND bank_id = $bank_id AND payment_date < '$esc_date' $w_vp_exclude")->row('amt');
                $vap_out = (float) $this->db->query("SELECT COALESCE(SUM(adv_payment_amt), 0) AS amt FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $bank_id AND adv_payment_date < '$esc_date'")->row('amt');
                $cout_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $bank_id AND IF(bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cheque_cleared_date, '0000-00-00'), outward_date), outward_date) < '$esc_date'")->row('amt');
                $pt_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM petty_cash_transactions WHERE status != 'Deleted' AND ac_type = 'Bank' AND bank_id = $bank_id AND transaction_type IN ('Outward', 'Cash', 'Expense') AND transaction_date < '$esc_date'")->row('amt');
                $contra_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Bank' AND from_bank_id = $bank_id AND entry_date < '$esc_date'")->row('amt');

                $total_outward = $vp_out + $vap_out + $cout_out + $pt_out + $contra_out;
                $opening_balance = $base_op + $total_inward - $total_outward;
            } else {
                $account_name = 'Bank (Please select a bank)';
            }
        } elseif ($payment_mode === 'Cash') {
            $w_cat_op = "";
            $w_cat_tr = "";
            $w_cat_cin = "";
            $w_cat_pt = "";
            $w_cat_ce_to = "";
            $w_cat_ce_from = "";
            $w_cat_vp = "";
            $w_cat_vap = "";
            $w_cat_cout = "";

            if ($cash_category_id > 0) {
                $cat_row = $this->db->get_where('cash_category', ['cash_category_id' => $cash_category_id])->row_array();
                $account_name = $cat_row ? $cat_row['category_name'] : 'Cash Category #' . $cash_category_id;

                $has_specific_cash_op = (int) $this->db->query("SELECT COUNT(*) AS c FROM cb_opening_balance_info WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Cash' AND cash_category_id = $cash_category_id")->row('c');
                if ($has_specific_cash_op > 0) {
                    $w_cat_op = " AND cash_category_id = $cash_category_id";
                } else {
                    $w_cat_op = " AND (cash_category_id = $cash_category_id OR cash_category_id IS NULL OR cash_category_id = 0)";
                }
                $w_cat_tr = " AND cash_category_id = $cash_category_id";
                $w_cat_cin = " AND cash_category_id = $cash_category_id";
                $w_cat_pt = " AND cash_category_id = $cash_category_id";
                $w_cat_ce_to = " AND to_cash_category_id = $cash_category_id";
                $w_cat_ce_from = " AND from_cash_category_id = $cash_category_id";
                $w_cat_vp = " AND cash_category_id = $cash_category_id";
                $w_cat_vap = " AND cash_category_id = $cash_category_id";
                $w_cat_cout = " AND cash_category_id = $cash_category_id";
            } else {
                $account_name = 'All Cash';
            }

            // 1. Base Opening Balance
            $sql_op = "SELECT COALESCE(SUM(amount), 0) AS base_amount 
                       FROM cb_opening_balance_info 
                       WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Cash' $w_cat_op";
            $base_op = (float) $this->db->query($sql_op)->row('base_amount');

            // 2. Inwards before payment_date
            $w_tr_exclude = $exclude_receipt_id ? " AND tender_receipt_id != $exclude_receipt_id" : "";
            $tr_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Cash' $w_cat_tr AND receipt_date < '$esc_date' $w_tr_exclude")->row('amt');
            $cin_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Cash' $w_cat_cin AND inward_date < '$esc_date'")->row('amt');
            $pt_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM petty_cash_transactions WHERE status != 'Deleted' AND ac_type = 'Cash' $w_cat_pt AND transaction_type IN ('Inward', 'Income') AND transaction_date < '$esc_date'")->row('amt');
            $contra_in = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Cash' $w_cat_ce_to AND entry_date < '$esc_date'")->row('amt');
            $cap_in = 0.0;
            if ($this->db->table_exists('customer_advance_payment_info')) {
                $w_cat_cap = ($cash_category_id > 0) ? " AND cash_category_id = $cash_category_id" : "";
                $cap_in = (float) $this->db->query("SELECT COALESCE(SUM(adv_payment_amt), 0) AS amt FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' $w_cat_cap AND adv_payment_date < '$esc_date'")->row('amt');
            }

            $total_inward = $tr_in + $cin_in + $pt_in + $contra_in + $cap_in;

            // 3. Outwards before payment_date
            $w_vp_exclude = $exclude_payment_id ? " AND vendor_payment_id != $exclude_payment_id" : "";
            $vp_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Cash' $w_cat_vp AND payment_date < '$esc_date' $w_vp_exclude")->row('amt');
            $vap_out = (float) $this->db->query("SELECT COALESCE(SUM(adv_payment_amt), 0) AS amt FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' $w_cat_vap AND adv_payment_date < '$esc_date'")->row('amt');
            $cout_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Cash' $w_cat_cout AND outward_date < '$esc_date'")->row('amt');
            $pt_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM petty_cash_transactions WHERE status != 'Deleted' AND ac_type = 'Cash' $w_cat_pt AND transaction_type IN ('Outward', 'Cash', 'Expense') AND transaction_date < '$esc_date'")->row('amt');
            $contra_out = (float) $this->db->query("SELECT COALESCE(SUM(amount), 0) AS amt FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Cash' $w_cat_ce_from AND entry_date < '$esc_date'")->row('amt');

            $total_outward = $vp_out + $vap_out + $cout_out + $pt_out + $contra_out;
            $opening_balance = $base_op + $total_inward - $total_outward;
        }

        echo json_encode([
            'status' => 'success',
            'payment_mode' => $payment_mode,
            'account_name' => $account_name,
            'payment_date' => date('d-m-Y', strtotime($payment_date)),
            'opening_balance' => number_format($opening_balance, 3),
            'raw_opening_balance' => (float) $opening_balance,
            'is_positive' => ($opening_balance >= 0)
        ]);
        exit;
    }

    public function delete_record()
    {

        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        date_default_timezone_set("Asia/Calcutta");


        $table = $this->input->post('tbl');
        $rec_id = $this->input->post('id');


        if ($table == 'vendor_payment_info_list') {

            $this->db->where('vendor_payment_id', $rec_id);
            $this->db->update('vendor_payment_info', array('status' => 'Delete'));

            $this->db->where('vendor_payment_id', $rec_id);
            $this->db->update('vendor_payment_bill_info', array('status' => 'Delete'));
            echo "Record Deleted Successfully";
        }

        if ($table == 'customer_invoice_receipt_info') {

            $this->db->where('tender_receipt_id', $rec_id);
            $this->db->update('tender_receipt_info', array('status' => 'Delete'));

            $this->db->where('tender_receipt_id', $rec_id);
            $this->db->update('tender_receipt_invoice_info', array('status' => 'Delete'));
            echo "Record Deleted Successfully";
        }

    }

    public function vendor_payment_print($vendor_payment_id)
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $vendor_payment_id = (int) $vendor_payment_id;

        $sql = "
            SELECT 
                a.vendor_payment_id,
                a.payment_no,
                DATE_FORMAT(a.payment_date, '%d-%m-%Y') AS payment_date,
                a.payment_mode,
                a.payment_type,
                a.cheque_no,
                a.cheque_date,
                a.cheque_bank,
                a.amount,
                a.remarks,
                b.bank_name,
                c.category_name,
                v.vendor_name,
                bills.bill_nos,
                bills.enquiry_nos,
                bills.currency_code,
                bills.currency_symbol,
                comp.company_name,
                comp.address AS company_address
            FROM vendor_payment_info AS a
            LEFT JOIN company_bank_info AS b ON b.bank_id = a.bank_id AND b.status = 'Active'
            LEFT JOIN cash_category AS c ON c.cash_category_id = a.cash_category_id AND c.status = 'Active'
            LEFT JOIN vendor_info AS v ON v.vendor_id = a.vendor_id AND v.status = 'Active'
            LEFT JOIN (
                SELECT 
                    vpbi.vendor_payment_id,
                    MAX(curr.currency_code) AS currency_code,
                    MAX(curr.symbol) AS currency_symbol,
                    MAX(COALESCE(vpi.company_id, vpo.company_id, vpmi.company_id)) AS company_id,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT(
                            CASE 
                                WHEN vpbi.bill_type = 'Purchase Invoice' THEN vpi.invoice_no
                                WHEN vpbi.bill_type = 'Multiple Purchase Invoice' THEN vpmi.invoice_no
                                WHEN vpbi.bill_type = 'Local Bill' THEN lpb.invoice_no
                                WHEN vpbi.bill_type = 'Opening Balance' THEN CONCAT('OB-', LPAD(vob.opening_id, 3, '0'))
                                ELSE vpbi.bill_id
                            END,
                            ' [ ',
                            FORMAT(vpbi.bill_amount, 3),
                            ' ] '
                        )
                        SEPARATOR '<br>'
                    ) AS bill_nos,
                    GROUP_CONCAT(DISTINCT 
                        CASE 
                            WHEN vpbi.bill_type = 'Purchase Invoice' THEN get_tender_info(vpi.tender_enquiry_id)
                            WHEN vpbi.bill_type = 'Multiple Purchase Invoice' THEN (SELECT GROUP_CONCAT(DISTINCT get_tender_info(mi.tender_enquiry_id) SEPARATOR '<br>') FROM vendor_purchase_multiple_invoice_item_info mi WHERE mi.vendor_purchase_multiple_invoice_id = vpbi.bill_id AND mi.status = 'Active' AND mi.tender_enquiry_id > 0)
                            WHEN vpbi.bill_type = 'Local Bill' THEN get_tender_info(lpb.tender_enquiry_id)
                            ELSE NULL
                        END
                        SEPARATOR '<br>'
                    ) AS enquiry_nos
                FROM vendor_payment_bill_info vpbi
                LEFT JOIN vendor_purchase_invoice_info vpi ON vpi.vendor_purchase_invoice_id = vpbi.bill_id AND vpbi.bill_type = 'Purchase Invoice' AND vpi.status = 'Active'
                LEFT JOIN vendor_purchase_multiple_invoice_info vpmi ON vpmi.vendor_purchase_multiple_invoice_id = vpbi.bill_id AND vpbi.bill_type = 'Multiple Purchase Invoice' AND vpmi.status = 'Active'
                LEFT JOIN vendor_po_info vpo ON vpo.vendor_po_id = vpi.vendor_po_id
                LEFT JOIN currencies_info curr ON curr.currency_id = vpo.currency_id
                LEFT JOIN local_purchase_bill_info lpb ON lpb.local_purchase_bill_id = vpbi.bill_id AND vpbi.bill_type = 'Local Bill' AND lpb.status = 'Active'
                LEFT JOIN vendor_opening_balance_info vob ON vob.opening_id = vpbi.bill_id AND vpbi.bill_type = 'Opening Balance'
                WHERE vpbi.status != 'Delete' AND vpbi.status != 'Deleted'
                GROUP BY vpbi.vendor_payment_id
            ) AS bills ON bills.vendor_payment_id = a.vendor_payment_id
            LEFT JOIN company_info AS comp ON comp.company_id = bills.company_id AND comp.status = 'Active'
            WHERE a.vendor_payment_id = ?
        ";

        $query = $this->db->query($sql, array($vendor_payment_id));
        $data['payment'] = $query->row_array();

        if (empty($data['payment'])) {
            show_404();
        }

        if (empty($data['payment']['company_name']) || empty($data['payment']['company_address'])) {
            $default_comp = $this->db->select('company_name, address')->where('status', 'Active')->get('company_info')->row_array();
            if (empty($data['payment']['company_name'])) {
                $data['payment']['company_name'] = $default_comp['company_name'] ?? 'AL HILLO TRADING CO W.L.L';
            }
            if (empty($data['payment']['company_address'])) {
                $data['payment']['company_address'] = $default_comp['address'] ?? '';
            }
        }

        $this->load->view('page/payment/voucher-print', $data);
    }

    public function customer_receipt_print($tender_receipt_id)
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $tender_receipt_id = (int) $tender_receipt_id;

        $sql = "
            SELECT 
                a.tender_receipt_id,
                a.receipt_no,
                DATE_FORMAT(a.receipt_date, '%d-%m-%Y') AS receipt_date,
                a.receipt_mode,
                a.receipt_type,
                a.cheque_no,
                a.cheque_date,
                a.cheque_bank,
                a.amount,
                a.remarks,
                b.bank_name,
                c.category_name,
                cust.customer_name,
                bills.invoice_nos,
                bills.enquiry_nos,
                bills.currency_code,
                bills.currency_symbol,
                comp.company_name,
                comp.address AS company_address
            FROM tender_receipt_info AS a
            LEFT JOIN company_bank_info AS b ON b.bank_id = a.bank_id AND b.status = 'Active'
            LEFT JOIN cash_category AS c ON c.cash_category_id = a.cash_category_id AND c.status = 'Active'
            LEFT JOIN customer_info AS cust ON cust.customer_id = a.customer_id AND cust.status = 'Active'
            LEFT JOIN (
                SELECT 
                    trii.tender_receipt_id,
                    MAX(curr.currency_code) AS currency_code,
                    MAX(curr.symbol) AS currency_symbol,
                    MAX(tei.company_id) AS company_id,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT(
                            CASE 
                                WHEN trii.bill_type = 'Invoice' THEN tei.invoice_no
                                WHEN trii.bill_type = 'Opening Balance' THEN CONCAT('OB-', LPAD(cob.opening_id, 3, '0'))
                                ELSE tei.invoice_no
                            END,
                            ' [ ',
                            FORMAT(trii.inv_amount, 3),
                            ' ] '
                        )
                        SEPARATOR '<br>'
                    ) AS invoice_nos,
                    GROUP_CONCAT(DISTINCT 
                        CASE 
                            WHEN trii.tender_enquiry_id > 0 THEN get_tender_info(trii.tender_enquiry_id)
                            WHEN tei.tender_enquiry_id > 0 THEN get_tender_info(tei.tender_enquiry_id)
                            ELSE NULL
                        END
                        SEPARATOR '<br>'
                    ) AS enquiry_nos
                FROM tender_receipt_invoice_info trii
                LEFT JOIN tender_enq_invoice_info tei ON tei.tender_enq_invoice_id = trii.tender_enq_invoice_id AND trii.bill_type = 'Invoice'
                LEFT JOIN tender_enquiry_info te ON te.tender_enquiry_id = COALESCE(trii.tender_enquiry_id, tei.tender_enquiry_id)
                LEFT JOIN tender_quotation_info tq ON tq.tender_enquiry_id = te.tender_enquiry_id
                LEFT JOIN currencies_info curr ON curr.currency_id = tq.currency_id
                LEFT JOIN customer_opening_balance_info cob ON cob.opening_id = trii.tender_enq_invoice_id AND trii.bill_type = 'Opening Balance'
                WHERE trii.status != 'Delete' AND trii.status != 'Deleted'
                GROUP BY trii.tender_receipt_id
            ) AS bills ON bills.tender_receipt_id = a.tender_receipt_id
            LEFT JOIN company_info AS comp ON comp.company_id = bills.company_id AND comp.status = 'Active'
            WHERE a.tender_receipt_id = ?
        ";

        $query = $this->db->query($sql, array($tender_receipt_id));
        $data['receipt'] = $query->row_array();

        if (empty($data['receipt'])) {
            show_404();
        }

        if (empty($data['receipt']['company_name']) || empty($data['receipt']['company_address'])) {
            $default_comp = $this->db->select('company_name, address')->where('status', 'Active')->get('company_info')->row_array();
            if (empty($data['receipt']['company_name'])) {
                $data['receipt']['company_name'] = $default_comp['company_name'] ?? 'AL HILLO TRADING CO W.L.L';
            }
            if (empty($data['receipt']['company_address'])) {
                $data['receipt']['company_address'] = $default_comp['address'] ?? '';
            }
        }

        $this->load->view('page/payment/voucher-print', $data);
    }

    public function customer_adv_payment_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        // Dynamically ensure customer_advance_payment_info table exists
        if (!$this->db->table_exists('customer_advance_payment_info')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS `customer_advance_payment_info` (
                `adv_payment_id` INT(11) NOT NULL AUTO_INCREMENT,
                `receipt_no` VARCHAR(50) NULL DEFAULT NULL,
                `ac_type_opt` VARCHAR(50) NULL DEFAULT 'Bank',
                `bank_id` INT(11) NULL DEFAULT NULL,
                `cash_category_id` INT(11) NULL DEFAULT NULL,
                `pay_type` VARCHAR(20) NULL DEFAULT NULL,
                `cheque_date` DATE NULL DEFAULT NULL,
                `cheque_no` VARCHAR(50) NULL DEFAULT NULL,
                `cheque_bank` VARCHAR(100) NULL DEFAULT NULL,
                `tender_enquiry_id` INT(11) NULL DEFAULT NULL,
                `customer_id` INT(11) NULL DEFAULT NULL,
                `tender_po_id` INT(11) NULL DEFAULT NULL,
                `invoice_ids` TEXT NULL DEFAULT NULL,
                `invoice_no` VARCHAR(255) NULL DEFAULT NULL,
                `adv_payment_date` DATE NULL DEFAULT NULL,
                `adv_payment_amt` DECIMAL(15,3) NULL DEFAULT '0.000',
                `remarks` TEXT NULL DEFAULT NULL,
                `status` ENUM('Active','Inactive','Delete') NULL DEFAULT 'Active',
                `created_by` INT(11) NULL DEFAULT NULL,
                `created_date` DATETIME NULL DEFAULT NULL,
                `updated_by` INT(11) NULL DEFAULT NULL,
                `updated_date` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`adv_payment_id`),
                INDEX (`customer_id`),
                INDEX (`tender_enquiry_id`),
                INDEX (`adv_payment_date`),
                INDEX (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
        }

        // Dynamically ensure columns exist in customer_advance_payment_info
        $c_extra_cols = [
            'receipt_no' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'pay_type' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE, 'default' => NULL],
            'cheque_date' => ['type' => 'DATE', 'null' => TRUE, 'default' => NULL],
            'cheque_no' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'cheque_bank' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
        ];
        foreach ($c_extra_cols as $fld => $fld_def) {
            if (!$this->db->field_exists($fld, 'customer_advance_payment_info')) {
                $this->load->dbforge();
                $this->dbforge->add_column('customer_advance_payment_info', [$fld => $fld_def]);
            }
        }

        // Ensure menu_info and role_permission exist for customer-adv-payment under Tender -> Tender Receipt List
        if ($this->db->table_exists('menu_info')) {
            $tender_parent = $this->db->select('menu_id')->where(['menu_title' => 'Tender', 'parent_id' => 0, 'status !=' => 'Delete'])->get('menu_info')->row('menu_id');
            $parent_id = !empty($tender_parent) ? (int)$tender_parent : 7;

            $receipt_menu = $this->db->where('menu_slug', 'customer-invoice-receipt')->where('status !=', 'Delete')->get('menu_info')->row_array();
            $target_parent_id = !empty($receipt_menu['parent_id']) ? (int)$receipt_menu['parent_id'] : $parent_id;
            $target_sort = !empty($receipt_menu['sort_order']) ? ((int)$receipt_menu['sort_order'] + 1) : 21;

            $m_chk = $this->db->get_where('menu_info', ['menu_slug' => 'customer-adv-payment'])->row_array();
            if (!$m_chk) {
                $this->db->insert('menu_info', [
                    'parent_id' => $target_parent_id,
                    'menu_title' => 'Customer Advance Payment',
                    'menu_slug' => 'customer-adv-payment',
                    'menu_icon' => 'fa fa-list',
                    'is_header' => 0,
                    'sort_order' => $target_sort,
                    'status' => 'Active'
                ]);
                $new_menu_id = $this->db->insert_id();

                if ($this->db->table_exists('role_permission') && $this->db->table_exists('role_info') && $new_menu_id) {
                    $roles = $this->db->select('role_id')->where('status !=', 'Delete')->get('role_info')->result_array();
                    foreach ($roles as $r) {
                        $exists = $this->db->get_where('role_permission', ['role_id' => $r['role_id'], 'menu_id' => $new_menu_id])->num_rows();
                        if (!$exists) {
                            $this->db->insert('role_permission', [
                                'role_id' => $r['role_id'],
                                'menu_id' => $new_menu_id,
                                'can_view' => 1,
                                'can_add' => 1,
                                'can_edit' => 1,
                                'can_delete' => 1
                            ]);
                        }
                    }
                }
            } else {
                $this->db->where('menu_id', $m_chk['menu_id'])->update('menu_info', [
                    'parent_id' => $target_parent_id,
                    'sort_order' => $target_sort,
                    'status' => 'Active'
                ]);
            }
        }

        $data['js'] = 'payment/customer-advance-payment.inc';
        $data['title'] = 'Customer Advance Payment';

        if ($this->input->post('mode') == 'Add') {
            $ac_type_opt = $this->input->post('ac_type_opt') ?: 'Bank';
            $bank_id = ($ac_type_opt == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type_opt == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $pay_type = ($ac_type_opt == 'Bank') ? ($this->input->post('pay_type') ?: 'Online') : null;
            $cheque_date = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque' && $this->input->post('cheque_date')) ? date('Y-m-d', strtotime($this->input->post('cheque_date'))) : null;
            $cheque_no = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque') ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque') ? ($this->input->post('cheque_bank') ?: null) : null;

            $invoice_ids = $this->input->post('invoice_ids');
            $invoice_ids_str = '';
            $invoice_no_str = '';
            if (!empty($invoice_ids) && is_array($invoice_ids)) {
                $clean_ids = array_filter(array_map('intval', $invoice_ids));
                if (!empty($clean_ids)) {
                    $invoice_ids_str = implode(',', $clean_ids);
                    $invoices_res = $this->db->select('invoice_no')
                        ->from('tender_enq_invoice_info')
                        ->where_in('tender_enq_invoice_id', $clean_ids)
                        ->get()
                        ->result_array();
                    $invoice_nos = array_column($invoices_res, 'invoice_no');
                    $invoice_no_str = implode(', ', $invoice_nos);
                }
            }

            $ins = array(
                'ac_type_opt' => $ac_type_opt,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'pay_type' => $pay_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id') ?: null,
                'customer_id' => $this->input->post('customer_id'),
                'tender_po_id' => $this->input->post('tender_po_id') ?: null,
                'invoice_ids' => !empty($invoice_ids_str) ? $invoice_ids_str : null,
                'invoice_no' => !empty($invoice_no_str) ? $invoice_no_str : null,
                'adv_payment_date' => $this->input->post('adv_payment_date') ? date('Y-m-d', strtotime($this->input->post('adv_payment_date'))) : null,
                'adv_payment_amt' => $this->input->post('adv_payment_amt'),
                'remarks' => $this->input->post('remarks') ?: null,
                'status' => $this->input->post('status') ? $this->input->post('status') : 'Active',
                'created_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'created_date' => date('Y-m-d H:i:s'),
                'updated_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'updated_date' => date('Y-m-d H:i:s')
            );

            $this->db->insert('customer_advance_payment_info', $ins);
            $this->session->set_flashdata('success', 'Customer Advance Payment added successfully.');
            redirect('customer-adv-payment');
        }

        if ($this->input->post('mode') == 'Edit') {
            $ac_type_opt = $this->input->post('ac_type_opt') ?: 'Bank';
            $bank_id = ($ac_type_opt == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type_opt == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $pay_type = ($ac_type_opt == 'Bank') ? ($this->input->post('pay_type') ?: 'Online') : null;
            $cheque_date = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque' && $this->input->post('cheque_date')) ? date('Y-m-d', strtotime($this->input->post('cheque_date'))) : null;
            $cheque_no = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque') ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type_opt == 'Bank' && $pay_type == 'Cheque') ? ($this->input->post('cheque_bank') ?: null) : null;

            $invoice_ids = $this->input->post('invoice_ids');
            $invoice_ids_str = '';
            $invoice_no_str = '';
            if (!empty($invoice_ids) && is_array($invoice_ids)) {
                $clean_ids = array_filter(array_map('intval', $invoice_ids));
                if (!empty($clean_ids)) {
                    $invoice_ids_str = implode(',', $clean_ids);
                    $invoices_res = $this->db->select('invoice_no')
                        ->from('tender_enq_invoice_info')
                        ->where_in('tender_enq_invoice_id', $clean_ids)
                        ->get()
                        ->result_array();
                    $invoice_nos = array_column($invoices_res, 'invoice_no');
                    $invoice_no_str = implode(', ', $invoice_nos);
                }
            }

            $receipt_no = trim((string) $this->input->post('receipt_no'));
            if ($receipt_no !== '' && ctype_digit($receipt_no)) {
                $receipt_no = str_pad($receipt_no, 4, '0', STR_PAD_LEFT);
            }

            $upd = array(
                'ac_type_opt' => $ac_type_opt,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'pay_type' => $pay_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id') ?: null,
                'customer_id' => $this->input->post('customer_id'),
                'tender_po_id' => $this->input->post('tender_po_id') ?: null,
                'invoice_ids' => !empty($invoice_ids_str) ? $invoice_ids_str : null,
                'invoice_no' => !empty($invoice_no_str) ? $invoice_no_str : null,
                'adv_payment_date' => $this->input->post('adv_payment_date') ? date('Y-m-d', strtotime($this->input->post('adv_payment_date'))) : null,
                'adv_payment_amt' => $this->input->post('adv_payment_amt'),
                'remarks' => $this->input->post('remarks') ?: null,
                'status' => $this->input->post('status') ? $this->input->post('status') : 'Active',
                'updated_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'updated_date' => date('Y-m-d H:i:s')
            );
            if ($receipt_no !== '') {
                $upd['receipt_no'] = $receipt_no;
            }

            $this->db->where('adv_payment_id', $this->input->post('adv_payment_id'));
            $this->db->update('customer_advance_payment_info', $upd);
            $this->session->set_flashdata('success', 'Customer Advance Payment updated successfully.');
            redirect('customer-adv-payment');
        }

        if ($this->input->post('mode') == 'Delete') {
            $id = (int) $this->input->post('del_id');
            $this->db->where('adv_payment_id', $id)->update('customer_advance_payment_info', [
                'status' => 'Delete',
                'updated_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'updated_date' => date('Y-m-d H:i:s')
            ]);
            echo json_encode(['status' => true]);
            exit;
        }

        $where = "1=1";

        if ($this->uri->segment(2) == 'clear_filter') {
            $this->session->unset_userdata('srch_cust_adv_customer_id');
            $this->session->unset_userdata('srch_cust_adv_from_date');
            $this->session->unset_userdata('srch_cust_adv_to_date');
            redirect('customer-adv-payment');
        }

        // Date Filter
        if ($this->input->post('srch_from_date') !== null) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $this->session->set_userdata('srch_cust_adv_from_date', $srch_from_date);
            $this->session->set_userdata('srch_cust_adv_to_date', $srch_to_date);
        } elseif ($this->session->userdata('srch_cust_adv_from_date')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('srch_cust_adv_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('srch_cust_adv_to_date');
        } else {
            $data['srch_from_date'] = $srch_from_date = '';
            $data['srch_to_date'] = $srch_to_date = '';
        }
        if (!empty($srch_from_date) && !empty($srch_to_date)) {
            $where .= " AND a.adv_payment_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'";
        }

        if ($this->input->post('srch_customer_id') !== null) {
            $data['srch_customer_id'] = $srch_customer_id = $this->input->post('srch_customer_id');
            $this->session->set_userdata('srch_cust_adv_customer_id', $srch_customer_id);
        } elseif ($this->session->userdata('srch_cust_adv_customer_id')) {
            $data['srch_customer_id'] = $srch_customer_id = $this->session->userdata('srch_cust_adv_customer_id');
        } else {
            $data['srch_customer_id'] = $srch_customer_id = '';
        }
        if (!empty($srch_customer_id)) {
            $where .= " AND a.customer_id = '" . $this->db->escape_str($srch_customer_id) . "'";
        }

        $this->load->library('pagination');

        $this->db->where('status != ', 'Delete');
        if (!empty($srch_customer_id)) {
            $this->db->where('customer_id', $srch_customer_id);
        }
        if (!empty($srch_from_date) && !empty($srch_to_date)) {
            $this->db->where('adv_payment_date >=', $srch_from_date);
            $this->db->where('adv_payment_date <=', $srch_to_date);
        }
        $this->db->from('customer_advance_payment_info as a');
        $data['total_records'] = $cnt = $this->db->count_all_results();

        $data['sno'] = $this->uri->segment(2, 0);

        $config['base_url'] = site_url('customer-adv-payment');
        $config['total_rows'] = $cnt;
        $config['per_page'] = 50;
        $config['uri_segment'] = 2;
        $config['attributes'] = array('class' => 'page-link');
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a href="#" class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></a></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['prev_link'] = "Prev";
        $config['next_link'] = "Next";
        $this->pagination->initialize($config);

        $sql = "
            SELECT 
                a.*,  
                c.customer_name,
                po.customer_po_no as po_no,
                get_tender_info(a.tender_enquiry_id) as tender_info,
                b.bank_name,
                cc.category_name
            FROM customer_advance_payment_info as a   
            LEFT JOIN company_bank_info as b on b.bank_id = a.bank_id and b.status = 'Active'
            LEFT JOIN cash_category as cc on cc.cash_category_id = a.cash_category_id and cc.status = 'Active'
            LEFT JOIN customer_info as c on c.customer_id = a.customer_id and c.status = 'Active' 
            LEFT JOIN customer_tender_po_info as po on po.tender_po_id = a.tender_po_id
            WHERE a.status != 'Delete' 
            AND $where   
            ORDER BY a.adv_payment_id DESC
            LIMIT " . (int)$this->uri->segment(2, 0) . "," . (int)$config['per_page'] . "                
        ";

        $query = $this->db->query($sql);
        $raw_records = $query->result_array();

        $all_inv_ids = [];
        foreach ($raw_records as $r) {
            if (!empty($r['invoice_ids'])) {
                foreach (explode(',', $r['invoice_ids']) as $iid) {
                    $iid = (int) trim($iid);
                    if ($iid > 0) {
                        $all_inv_ids[$iid] = $iid;
                    }
                }
            }
        }

        $inv_map = [];
        if (!empty($all_inv_ids)) {
            $inv_rows = $this->db->select('tender_enq_invoice_id, invoice_no')
                ->from('tender_enq_invoice_info')
                ->where_in('tender_enq_invoice_id', array_values($all_inv_ids))
                ->get()
                ->result_array();
            foreach ($inv_rows as $ir) {
                $inv_map[$ir['tender_enq_invoice_id']] = $ir['invoice_no'];
            }
        }

        $data['record_list'] = array();
        foreach ($raw_records as $row) {
            if (empty($row['invoice_no']) && !empty($row['invoice_ids'])) {
                $mapped = [];
                foreach (explode(',', $row['invoice_ids']) as $iid) {
                    $iid = (int) trim($iid);
                    if (isset($inv_map[$iid])) {
                        $mapped[] = $inv_map[$iid];
                    }
                }
                $row['invoice_no'] = implode(', ', $mapped);
            }
            $data['record_list'][] = $row;
        }

        // Dropdown: Customers
        $sql = "
            SELECT customer_id, customer_name 
            FROM customer_info 
            WHERE status = 'Active' 
            ORDER BY customer_name ASC";
        $query = $this->db->query($sql);
        $data['customer_opt'] = ['' => 'Select Customer'];
        foreach ($query->result_array() as $row) {
            $data['customer_opt'][$row['customer_id']] = $row['customer_name'];
        }

        // Dropdown: Tender Enquiries
        $sql = "
            SELECT 
                a.tender_enquiry_id, 
                get_tender_info(a.tender_enquiry_id) as tender_details
            FROM tender_enquiry_info AS a 
            WHERE a.status = 'Active'  
            ORDER BY a.tender_enquiry_id DESC
        ";
        $query = $this->db->query($sql);
        $data['tender_enquiry_opt'] = ['' => 'Select Tender Enquiry'];
        foreach ($query->result_array() as $row) {
            $data['tender_enquiry_opt'][$row['tender_enquiry_id']] = $row['tender_details'];
        }

        // Dropdown: Banks
        $data['bank_opt'] = [];
        $sql = "
            SELECT bank_id, bank_name
            FROM company_bank_info
            WHERE status = 'Active'
            ORDER BY bank_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['bank_opt'][$row['bank_id']] = $row['bank_name'];
        }

        // Dropdown: Cash Categories
        $data['cash_categories_opt'] = [];
        $sql = "
            SELECT cash_category_id, category_name
            FROM cash_category
            WHERE status = 'Active'
            AND category_type IN ('Inward', 'Both', 'Cash')
            ORDER BY category_name ASC
        ";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            $data['cash_categories_opt'][$row['cash_category_id']] = $row['category_name'];
        }

        $data['ac_type_opt_list'] = [
            '' => 'Select Account Type',
            'Bank' => 'Bank',
            'Cash' => 'Cash'
        ];

        $data['pagination'] = $this->pagination->create_links();

        $this->load->view('page/payment/customer-adv-payment-list', $data);
    }

    public function customer_adv_payment_print($adv_payment_id)
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $adv_payment_id = (int) $adv_payment_id;

        $sql = "
            SELECT 
                a.adv_payment_id,
                a.receipt_no,
                DATE_FORMAT(a.adv_payment_date, '%d-%m-%Y') AS adv_payment_date,
                a.adv_payment_amt,
                a.ac_type_opt,
                a.pay_type,
                a.cheque_no,
                a.cheque_date,
                a.cheque_bank,
                a.invoice_no,
                a.invoice_ids,
                a.remarks,
                a.tender_enquiry_id,
                get_tender_info(a.tender_enquiry_id) AS tender_details,
                c.customer_name,
                b.bank_name,
                cc.category_name,
                po.customer_po_no AS po_no,
                COALESCE(po.company_id, te.company_id) AS po_company_id,
                curr.currency_code,
                curr.symbol AS currency_symbol,
                comp.company_name,
                comp.address AS company_address
            FROM customer_advance_payment_info a
            LEFT JOIN customer_info c ON c.customer_id = a.customer_id AND c.status = 'Active'
            LEFT JOIN company_bank_info b ON b.bank_id = a.bank_id AND b.status = 'Active'
            LEFT JOIN cash_category cc ON cc.cash_category_id = a.cash_category_id AND cc.status = 'Active'
            LEFT JOIN customer_tender_po_info po ON po.tender_po_id = a.tender_po_id
            LEFT JOIN tender_enquiry_info te ON te.tender_enquiry_id = a.tender_enquiry_id
            LEFT JOIN tender_quotation_info tq ON tq.tender_enquiry_id = a.tender_enquiry_id
            LEFT JOIN currencies_info curr ON curr.currency_id = COALESCE(po.currency_id, tq.currency_id)
            LEFT JOIN company_info comp ON comp.company_id = COALESCE(po.company_id, te.company_id) AND comp.status = 'Active'
            WHERE a.adv_payment_id = ?
        ";

        $query = $this->db->query($sql, array($adv_payment_id));
        $data['customer_advance'] = $query->row_array();

        if (empty($data['customer_advance'])) {
            show_404();
        }

        // If invoice_no is empty but invoice_ids exists, look up invoice numbers
        if (empty($data['customer_advance']['invoice_no']) && !empty($data['customer_advance']['invoice_ids'])) {
            $inv_ids = array_filter(array_map('intval', explode(',', $data['customer_advance']['invoice_ids'])));
            if (!empty($inv_ids)) {
                $inv_rows = $this->db->select('invoice_no')
                    ->from('tender_enq_invoice_info')
                    ->where_in('tender_enq_invoice_id', $inv_ids)
                    ->get()
                    ->result_array();
                $data['customer_advance']['invoice_no'] = implode(', ', array_column($inv_rows, 'invoice_no'));
            }
        }

        if (empty($data['customer_advance']['company_name']) || empty($data['customer_advance']['company_address'])) {
            $default_comp = $this->db->select('company_name, address')->where('status', 'Active')->get('company_info')->row_array();
            if (empty($data['customer_advance']['company_name'])) {
                $data['customer_advance']['company_name'] = $default_comp['company_name'] ?? 'AL HILLO TRADING CO W.L.L';
            }
            if (empty($data['customer_advance']['company_address'])) {
                $data['customer_advance']['company_address'] = $default_comp['address'] ?? '';
            }
        }

        $this->load->view('page/payment/voucher-print', $data);
    }

    public function get_customer_by_tender_id_ajax()
    {
        $tender_enquiry_id = $this->input->post('tender_enquiry_id');
        $sql = "
            SELECT DISTINCT c.customer_id, c.customer_name 
            FROM tender_enquiry_info te
            JOIN customer_info c ON te.customer_id = c.customer_id
            WHERE te.tender_enquiry_id = ? AND c.status = 'Active'
        ";
        $query = $this->db->query($sql, [$tender_enquiry_id]);
        $customer = $query->row_array();

        echo json_encode($customer ?: null);
        exit;
    }

    public function get_customer_po_by_customer_ajax()
    {
        $tender_enquiry_id = $this->input->post('tender_enquiry_id');
        $customer_id = $this->input->post('customer_id');

        $this->db->select('po.tender_po_id, po.customer_po_no as po_no');
        $this->db->from('customer_tender_po_info po');
        if (!empty($tender_enquiry_id)) {
            $this->db->where('po.tender_enquiry_id', $tender_enquiry_id);
        } elseif (!empty($customer_id)) {
            $this->db->join('tender_enquiry_info te', 'te.tender_enquiry_id = po.tender_enquiry_id');
            $this->db->where('te.customer_id', $customer_id);
        }
        $this->db->where('po.status !=', 'Delete');
        $query = $this->db->get();
        $pos = $query->result_array();

        echo json_encode($pos);
        exit;
    }

    public function get_customer_invoices_ajax()
    {
        $customer_id = $this->input->post('customer_id');
        $tender_enquiry_id = $this->input->post('tender_enquiry_id');
        $tender_po_id = $this->input->post('tender_po_id');
        $selected_invoices = $this->input->post('selected_invoices');

        if (empty($customer_id) && empty($selected_invoices)) {
            echo json_encode([]);
            exit;
        }

        $this->db->select('tender_enq_invoice_id, invoice_no, invoice_date, total_amount, tender_po_id, tender_enquiry_id');
        $this->db->from('tender_enq_invoice_info');

        $this->db->group_start();
        $this->db->where('status !=', 'Delete');
        if (!empty($customer_id)) {
            $this->db->where('customer_id', $customer_id);
        }
        if (!empty($tender_po_id)) {
            $this->db->where('tender_po_id', $tender_po_id);
        } elseif (!empty($tender_enquiry_id)) {
            $this->db->group_start();
            $this->db->where('tender_enquiry_id', $tender_enquiry_id);
            $this->db->or_where('tender_enquiry_id', 0);
            $this->db->or_where('tender_enquiry_id IS NULL');
            $this->db->group_end();
        }
        $this->db->group_end();

        if (!empty($selected_invoices)) {
            $selArr = array_filter(array_map('intval', explode(',', $selected_invoices)));
            if (!empty($selArr)) {
                $this->db->or_where_in('tender_enq_invoice_id', $selArr);
            }
        }

        $this->db->order_by('invoice_date', 'DESC');
        $this->db->order_by('tender_enq_invoice_id', 'DESC');
        $query = $this->db->get();
        $invoices = $query->result_array();

        echo json_encode($invoices);
        exit;
    }
}
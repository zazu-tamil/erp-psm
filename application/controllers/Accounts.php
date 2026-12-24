<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Accounts extends CI_Controller
{

    // public function project_list()
    // {
    //     if(!$this->session->userdata(SESS_HD .'logged_in'))  redirect(); 

    //     if (!authorize_page())
    //     { 
    //         echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
    //     }  

    //     $data['js'] = 'accounts/project.inc';  

    //     if($this->input->post('mode') == 'Add')
    //     {
    //         $ins = array(
    //                 'project_name' => $this->input->post('project_name'),
    //                 'project_desc' => $this->input->post('project_desc'), 
    //                 'status' => $this->input->post('status'),
    //                 'created_by' => $this->session->userdata('cr_user_id'),                          
    //                 'created_datetime' => date('Y-m-d H:i:s')                            
    //         );

    //         //print_r($ins); exit;

    //         $this->db->insert('project_info', $ins); 
    //         redirect('project-list');
    //     }

    //     if($this->input->post('mode') == 'Edit')
    //     {
    //         $upd = array(
    //                 'project_name' => $this->input->post('project_name'),
    //                 'project_desc' => $this->input->post('project_desc'), 
    //                 'status' => $this->input->post('status'),
    //                 'updated_by' => $this->session->userdata('cr_user_id'),                          
    //                 'updated_datetime' => date('Y-m-d H:i:s')              
    //         );

    //         $this->db->where('project_id', $this->input->post('project_id'));
    //         $this->db->update('project_info', $upd); 

    //         redirect('project-list/' . $this->uri->segment(2, 0)); 
    //     } 



    //     $this->load->library('pagination'); 


    //     $this->db->where('a.status != ', 'Delete');  
    //     $this->db->from('project_info as a');         
    //     $data['total_records'] = $cnt  = $this->db->count_all_results();  

    //     $data['sno'] = $this->uri->segment(2, 0);		

    //     $config['base_url'] = trim(site_url('account-head-list/'), '/'. $this->uri->segment(2, 0));
    //     $config['total_rows'] = $cnt;
    //     $config['per_page'] = 25;
    //     $config['uri_segment'] = 2;
    //     //$config['num_links'] = 2; 
    //     $config['attributes'] = array('class' => 'page-link');
    //     $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
    //     $config['full_tag_close'] = '</ul>';
    //     $config['num_tag_open'] = '<li class="page-item">';
    //     $config['num_tag_close'] = '</li>';
    //     $config['cur_tag_open'] = '<li class="page-item active"><a href="#" class="page-link">';
    //     $config['cur_tag_close'] = '<span class="sr-only">(current)</span></a></li>';
    //     $config['prev_tag_open'] = '<li class="page-item">';
    //     $config['prev_tag_close'] = '</li>';
    //     $config['next_tag_open'] = '<li class="page-item">';
    //     $config['next_tag_close'] = '</li>';
    //     $config['first_tag_open'] = '<li class="page-item">';
    //     $config['first_tag_close'] = '</li>';
    //     $config['last_tag_open'] = '<li class="page-item">';
    //     $config['last_tag_close'] = '</li>';
    //     $config['prev_link'] =  "Prev";
    //     $config['next_link'] =  "Next";
    //     $this->pagination->initialize($config);   

    //     $sql = "
    //             select 
    //             a.*
    //             from project_info as a 
    //             where status != 'Delete' 
    //             order by a.status asc , a.work_name asc 
    //             limit ". $this->uri->segment(2, 0) .",". $config['per_page'] ."                
    //     ";



    //     $query = $this->db->query($sql);

    //     $data['record_list'] = array();

    //     foreach ($query->result_array() as $row)
    //     {
    //         $data['record_list'][] = $row;     
    //     }

    //     $data['pagination'] = $this->pagination->create_links();

    //     $this->load->view('page/accounts/project-list',$data); 
    // }

    public function account_head_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        $data['js'] = 'accounts/account-head.inc';

        if ($this->input->post('mode') == 'Add') {
            $ins = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'account_head_name' => $this->input->post('account_head_name'),
                'nature_type' => $this->input->post('nature_type'),
                'type' => $this->input->post('type'),
                'ac_table' => ($this->input->post('ac_table') == 1 ? '1' : '0'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('cr_user_id'),
                'created_datetime' => date('Y-m-d H:i:s')
            );

            //print_r($ins); exit;

            $this->db->insert('cb_account_head_info', $ins);
            redirect('account-head-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $upd = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'account_head_name' => $this->input->post('account_head_name'),
                'nature_type' => $this->input->post('nature_type'),
                'type' => $this->input->post('type'),
                'ac_table' => ($this->input->post('ac_table') == 1 ? '1' : '0'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            );

            $this->db->where('account_head_id', $this->input->post('account_head_id'));
            $this->db->update('cb_account_head_info', $upd);

            redirect('account-head-list/' . $this->uri->segment(2, 0));
        }


        if (isset($_POST['srch_type'])) {
            $data['srch_type'] = $srch_type = $this->input->post('srch_type');
            $this->session->set_userdata('srch_type', $this->input->post('srch_type'));
        } elseif ($this->session->userdata('srch_type')) {
            $data['srch_type'] = $srch_type = $this->session->userdata('srch_type');
        } else {
            $data['srch_type'] = $srch_type = '';
        }

        if (isset($_POST['nature_type'])) {
            $data['nature_type'] = $nature_type = $this->input->post('nature_type');
            $this->session->set_userdata('nature_type', $this->input->post('nature_type'));
        } elseif ($this->session->userdata('nature_type')) {
            $data['nature_type'] = $nature_type = $this->session->userdata('nature_type');
        } else {
            $data['nature_type'] = $nature_type = '';
        }

        if ($srch_type != '') {
            $where = 'a.type = "' . $srch_type . '"';
        } else {
            $where = "1=1";
        }

        if ($nature_type != '') {
            $where .= ' and a.nature_type = "' . $nature_type . '"';
        }

        $sql = "
                select 
                a.*
                from cb_account_head_info as a 
                where a.status != 'Delete'
                and $where
                order by a.status asc , a.account_head_name asc 
         ";



        $query = $this->db->query($sql);

        $data['record_list'] = array();

        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }


        $data['nature_opt'] = array(
            '' => 'All',
            'Asset' => 'Asset',
            'Liability' => 'Liability',
            'Income' => 'Income',
            'Expense' => 'Expense'
        );


        $this->load->view('page/accounts/account-head-list', $data);
    }

    public function sub_account_head_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        $data['js'] = 'accounts/sub-account-head.inc';

        if ($this->input->post('mode') == 'Add') {
            $ins = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_name' => $this->input->post('sub_account_head_name'),
                'type' => $this->input->post('type'),
                'nature_type' => $this->input->post('nature_type'),
                'ac_table' => ($this->input->post('ac_table') == 1 ? '1' : '0'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('cr_user_id'),
                'created_datetime' => date('Y-m-d H:i:s')
            );

            //print_r($ins); exit;

            $this->db->insert('cb_sub_account_head_info', $ins);
            redirect('sub-account-head-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $upd = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_name' => $this->input->post('sub_account_head_name'),
                'type' => $this->input->post('type'),
                'nature_type' => $this->input->post('nature_type'),
                'ac_table' => ($this->input->post('ac_table') == 1 ? '1' : '0'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            );

            $this->db->where('sub_account_head_id', $this->input->post('sub_account_head_id'));
            $this->db->update('cb_sub_account_head_info', $upd);

            redirect('sub-account-head-list/' . $this->uri->segment(2, 0));
        }


        if (isset($_POST['srch_type'])) {
            $data['srch_type'] = $srch_type = $this->input->post('srch_type');
            $this->session->set_userdata('srch_type', $this->input->post('srch_type'));
        } elseif ($this->session->userdata('srch_type')) {
            $data['srch_type'] = $srch_type = $this->session->userdata('srch_type');
        } else {
            $data['srch_type'] = $srch_type = '';
        }

        if (isset($_POST['nature_type'])) {
            $data['nature_type'] = $nature_type = $this->input->post('nature_type');
            $this->session->set_userdata('nature_type', $this->input->post('nature_type'));
        } elseif ($this->session->userdata('nature_type')) {
            $data['nature_type'] = $nature_type = $this->session->userdata('nature_type');
        } else {
            $data['nature_type'] = $nature_type = '';
        }
        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
            $this->session->set_userdata('srch_account_head_id', $this->input->post('srch_account_head_id'));
        } elseif ($this->session->userdata('srch_account_head_id')) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->session->userdata('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }

        $where = "1=1";
        if ($srch_account_head_id != '') {
            $where .= ' and a.account_head_id = "' . $srch_account_head_id . '"';
        }

        if ($nature_type != '') {
            $where .= ' and a.nature_type = "' . $nature_type . '"';
        }

        if ($srch_type != '') {
            $where .= ' and a.type = "' . $srch_type . '"';
        }






        $data['nature_opt'] = array(
            '' => 'All',
            'Asset' => 'Asset',
            'Liability' => 'Liability',
            'Income' => 'Income',
            'Expense' => 'Expense'
        );

        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active'  
                 order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }



        $sql = "
                select 
                a.*,
                b.account_head_name
                from cb_sub_account_head_info as a 
                left join cb_account_head_info as b on b.account_head_id = a.account_head_id
                where a.status != 'Delete' and b.status != 'Delete'
                and $where
                order by a.status asc , b.account_head_name , a.sub_account_head_name asc 
         ";

        $query = $this->db->query($sql);

        $data['record_list'] = array();

        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }
        $this->load->view('page/accounts/sub-account-head-list', $data);
    }

    public function account_head_for_list()
    {

        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        $data['js'] = 'accounts/account-head-for-list.inc';

        if ($this->input->post('mode') == 'Add') {
            $ins = array(
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_name' => $this->input->post('sub_account_headlvl3_name'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('cr_user_id'),
                'created_datetime' => date('Y-m-d H:i:s')
            );

            //print_r($ins); exit;

            $this->db->insert('cb_sub_account_head_lvl3_info', $ins);
            redirect('account-head-for-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $upd = array(
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_name' => $this->input->post('sub_account_headlvl3_name'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            );

            $this->db->where('sub_account_headlvl3_id', $this->input->post('sub_account_headlvl3_id'));
            $this->db->update('cb_sub_account_head_lvl3_info', $upd);

            redirect('account-head-for-list/' . $this->uri->segment(2, 0));
        }

        $this->db->where('status != ', 'Delete');
        $this->db->from('cb_sub_account_head_lvl3_info');

        $sql = "
                select 
                a.*,
                b.account_head_name,
                c.sub_account_head_name
                from cb_sub_account_head_lvl3_info as a 
                left join cb_account_head_info as b on b.account_head_id = a.account_head_id
                left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
                where a.status != 'Delete' and b.status != 'Delete'
                order by a.status asc , b.account_head_name , c.sub_account_head_name , a.sub_account_headlvl3_name asc 
         ";

        $query = $this->db->query($sql);

        $data['record_list'] = array();

        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }
        $this->load->view('page/accounts/account-head-for-list', $data);

    }

    public function cash_inward_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        // Dynamically ensure columns exist in cb_cash_inward_info
        $this->load->dbforge();
        if (!$this->db->field_exists('cash_category_id', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'cash_category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('bank_type', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'bank_type' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_date', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'cheque_date' => [
                    'type' => 'DATE',
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_no', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'cheque_no' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_bank', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'cheque_bank' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_cleared_date', 'cb_cash_inward_info')) {
            $this->dbforge->add_column('cb_cash_inward_info', [
                'cheque_cleared_date' => [
                    'type' => 'DATE',
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }

        $data['js'] = 'accounts/cash-inward.inc';

        if ($this->input->post('mode') == 'Add') {
            $ac_type = $this->input->post('ac_type');
            $bank_type = ($ac_type == 'Bank') ? ($this->input->post('bank_type') ?: null) : null;
            $bank_id = ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $inward_date = $this->input->post('inward_date');
            $cheque_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_date') ?: null) : null;
            $cheque_cleared_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_cleared_date') ?: $inward_date ?: null) : null;
            $cheque_no = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_bank') ?: null) : null;

            $ins = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'cash_inward_id ' => $this->input->post('cash_inward_id '),
                'company_id' => $this->input->post('company_id'),
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id'),
                'agent_id' => $this->input->post('agent_id'),

                'vno' => $this->input->post('vno'),
                'ac_type' => $ac_type,
                'bank_type' => $bank_type,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'inward_date' => $inward_date,
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_id' => $this->input->post('sub_account_headlvl3_id'),
                'amount' => $this->input->post('amount'),
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('cr_user_id'),
                'created_datetime' => date('Y-m-d H:i:s')
            );

            //print_r($ins); exit;

            $this->db->insert('cb_cash_inward_info', $ins);
            redirect('inward-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $ac_type = $this->input->post('ac_type');
            $bank_type = ($ac_type == 'Bank') ? ($this->input->post('bank_type') ?: null) : null;
            $bank_id = ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $inward_date = $this->input->post('inward_date');
            $cheque_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_date') ?: null) : null;
            $cheque_cleared_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_cleared_date') ?: $inward_date ?: null) : null;
            $cheque_no = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_bank') ?: null) : null;

            $upd = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'cash_inward_id ' => $this->input->post('cash_inward_id'),
                'company_id' => $this->input->post('company_id'),
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id'),
                'agent_id' => $this->input->post('agent_id'),
                'vno' => $this->input->post('vno'),
                'ac_type' => $ac_type,
                'bank_type' => $bank_type,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'inward_date' => $inward_date,
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_id' => $this->input->post('sub_account_headlvl3_id'),
                'amount' => $this->input->post('amount'),
                'remarks' => $this->input->post('remarks'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            );

            $this->db->where('cash_inward_id', $this->input->post('cash_inward_id'));
            $this->db->update('cb_cash_inward_info', $upd);

            redirect('inward-list/' . $this->uri->segment(2, 0));
        }

        $where = " a.franchise_id = '" . ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')) . "'";


        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->input->post('srch_enquiry_no');
            $data['srch_remarks'] = $srch_remarks = $this->input->post('srch_remarks');
            $this->session->set_userdata('srch_from_date', $this->input->post('srch_from_date'));
            $this->session->set_userdata('srch_to_date', $this->input->post('srch_to_date'));
            $this->session->set_userdata('srch_enquiry_no', $this->input->post('srch_enquiry_no'));
            $this->session->set_userdata('srch_inward_remarks', $srch_remarks);

        } elseif ($this->session->userdata('srch_from_date') || $this->session->userdata('srch_enquiry_no') || $this->session->userdata('srch_inward_remarks')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('srch_to_date');
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->session->userdata('srch_enquiry_no');
            $data['srch_remarks'] = $srch_remarks = $this->session->userdata('srch_inward_remarks');
        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m-') . '01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
            $data['srch_enquiry_no'] = $srch_enquiry_no = '';
            $data['srch_remarks'] = $srch_remarks = '';
        }

        if (!empty($srch_from_date) && !empty($srch_to_date)) {
            $where .= " and a.inward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "'";
        }

        if (!empty($srch_enquiry_no)) {
            $where .= " and ( concat(ifnull(f.company_code,'') , '/', ifnull(g.company_sno,'') ,  '/' , ifnull(h.customer_code,'') ,  '/' , ifnull(g.customer_sno,''),  '/' , DATE_FORMAT(g.enquiry_date,'%Y') ) like '%" . $this->db->escape_str($srch_enquiry_no) . "%' ) ";
        }

        if (!empty($srch_remarks)) {
            $where .= " AND a.remarks LIKE '%" . $this->db->escape_str($srch_remarks) . "%'";
        }


        $this->load->library('pagination');


        $this->db->where('a.status != ', 'Delete');
        $this->db->join('company_info as f', "f.company_id = a.company_id and f.status='Active'", 'left');
        $this->db->join('tender_enquiry_info as g', "g.tender_enquiry_id = a.tender_enquiry_id and f.status='Active'", 'left');
        $this->db->join('customer_info as h', "h.customer_id = g.customer_id and h.status='Active'", 'left');
        $this->db->where($where);
        $this->db->from('cb_cash_inward_info as a');
        $data['total_records'] = $cnt = $this->db->count_all_results();

        $data['sno'] = $this->uri->segment(2, 0);

        $config['base_url'] = trim(site_url('cash-inward-list/'), '/' . $this->uri->segment(2, 0));
        $config['total_rows'] = $cnt;
        $config['per_page'] = 25;
        $config['uri_segment'] = 2;
        //$config['num_links'] = 2; 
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
                select 
                a.*,
                f.company_name, 
                g.tender_enquiry_id, 
                b.account_head_name,
                c.sub_account_head_name,
                g.enquiry_no,
                DATEDIFF(current_date(), a.inward_date) as days,
                get_tender_info(a.tender_enquiry_id) as tender_details,
                e.sub_account_headlvl3_name as in_from,
                bank.bank_name,
                cc.category_name
                from cb_cash_inward_info as a 
                left join cb_account_head_info as b on b.account_head_id = a.account_head_id and b.status != 'Delete'
                left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id and c.status != 'Delete' 
                left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id = a.sub_account_headlvl3_id and e.status != 'Delete'
                left JOIN company_info as f on f.company_id = a.company_id and f.status='Active'
                left JOIN tender_enquiry_info as g on g.tender_enquiry_id = a.tender_enquiry_id and f.status='Active'
                left join customer_info as h on h.customer_id = g.customer_id and h.status='Active'
                left join company_bank_info as bank on bank.bank_id = a.bank_id and bank.status != 'Delete'
                left join cash_category as cc on cc.cash_category_id = a.cash_category_id and cc.status = 'Active'
                 
                where a.status != 'Delete' and $where   
                order by  a.inward_date desc , a.cash_inward_id desc
                limit " . $this->uri->segment(2, 0) . "," . $config['per_page'] . "                
        ";

        $query = $this->db->query($sql);

        $data['record_list'] = array();

        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }



        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' and a.type = 'Inward'
                and a.franchise_id = '" . ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')) . "'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $sql = "
                select 
                a.voucher_type_id,                
                a.voucher_type_name ,
                a.prefix            
                from cb_voucher_type_info as a  
                where a.status = 'Active' and a.h_type = 'Inward'
                order by a.voucher_type_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['voucher_type_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['voucher_type_opt'][$row['voucher_type_id']] = $row['voucher_type_name'] . "[ " . $row['prefix'] . " ]";
        }


        $sql = "
               select 
                a.company_id,                
                a.company_name            
                from company_info as a  
                where a.status = 'Active'
                order by a.company_name asc             
        ";

        $query = $this->db->query($sql);

        $data['company_name_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['company_name_opt'][$row['company_id']] = $row['company_name'];
        }

        $sql = "
              SELECT a.tender_enquiry_id
                FROM tender_enquiry_info AS a
                INNER JOIN company_info as b
                on b.company_id = a.company_id
                WHERE a.status = 'Active'  
                AND b.status= 'Active'      
        ";

        $query = $this->db->query($sql);

        $data['project_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['project_opt'][$row['tender_enquiry_id']] = $row['tender_enquiry_id'];
        }



        $data['pagination'] = $this->pagination->create_links();

        $sql = "
                select 
                a.bank_id,                
                a.bank_name             
                from company_bank_info as a  
                where a.status = 'Active'
                order by a.bank_name asc                 
        ";
        $query = $this->db->query($sql);
        $data['bank_opt'] = array();
        foreach ($query->result_array() as $row) {
            $data['bank_opt'][$row['bank_id']] = $row['bank_name'];
        }

        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');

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

        $this->load->view('page/accounts/cash-inward-list', $data);
    }


    public function tender_enquiry_id_search()
    {
        $term = $this->input->post('search');
        $company_id = $this->input->post('company_id');

        $where = "a.status = 'Active'";
        if (!empty($company_id)) {
            $where .= " AND a.company_id = '" . $this->db->escape_str($company_id) . "'";
        }

        $sql = "      
            SELECT 
            concat(ifnull(b.company_code,'') , '/', ifnull(a.company_sno,'') ,  '/' , ifnull(c.customer_code,'') ,  '/' , ifnull(a.customer_sno,''),  '/' , DATE_FORMAT(a.enquiry_date,'%Y') ) as enq,
            a.company_id,
            a.customer_id,
            a.tender_enquiry_id,
            c.customer_name,
            a.enquiry_no,
            a.customer_contact_id
            FROM tender_enquiry_info AS a
            LEFT JOIN company_info AS b ON a.company_id = b.company_id AND b.status = 'Active'
            LEFT JOIN customer_info AS c ON a.customer_id = c.customer_id AND c.status = 'Active'
            WHERE $where 
            having enq like '%" . $this->db->escape_like_str($term) . "%'
            ORDER BY a.tender_enquiry_id desc, a.enquiry_no ASC  
        ";

        $query = $this->db->query($sql);

        $result = [];

        foreach ($query->result() as $row) {
            $result[] = [
                'label' => $row->enq,
                'value' => $row->tender_enquiry_id,
                'company_id' => $row->company_id
            ];
        }
        echo json_encode($result);

    }
    public function cash_outward_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        // Dynamically ensure columns exist in cb_cash_outward_info
        $this->load->dbforge();
        if (!$this->db->field_exists('cash_category_id', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'cash_category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('bank_type', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'bank_type' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_date', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'cheque_date' => [
                    'type' => 'DATE',
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_no', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'cheque_no' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_bank', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'cheque_bank' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cheque_cleared_date', 'cb_cash_outward_info')) {
            $this->dbforge->add_column('cb_cash_outward_info', [
                'cheque_cleared_date' => [
                    'type' => 'DATE',
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }

        $data['js'] = 'accounts/cash-outward.inc';

        if ($this->input->post('mode') == 'Add') {

            // Dynamic upload folder
            $upload_path = 'bill_photo/' . COMPANY . '/' . $this->session->userdata('cr_franchise_id');

            // Create folder if it doesn't exist
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $photo_path = ''; // Default empty

            // Only try upload if a file is selected
            if (!empty($_FILES['bill_photo']['name'])) {

                $config['upload_path'] = $upload_path;
                $config['file_name'] = $this->input->post('tender_enquiry_id') . "_bill_" . date('YmdHis');
                $config['allowed_types'] = 'gif|jpg|png|jpeg';

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('bill_photo')) {
                    $file_array = $this->upload->data();

                    $photo_path = $upload_path . '/' . $file_array['file_name'];
                } else {

                    echo $this->upload->display_errors();
                }
            }

            $ac_type = $this->input->post('ac_type');
            $bank_type = ($ac_type == 'Bank') ? ($this->input->post('bank_type') ?: null) : null;
            $bank_id = ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $outward_date = $this->input->post('outward_date');
            $cheque_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_date') ?: null) : null;
            $cheque_cleared_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_cleared_date') ?: $outward_date ?: null) : null;
            $cheque_no = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_bank') ?: null) : null;

            // Prepare data for insert
            $ins = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id'),
                'company_id' => $this->input->post('company_id'),
                'voucher_type_id' => $this->input->post('voucher_type_id'),
                'outward_date' => $outward_date,
                'ac_type' => $ac_type,
                'bank_type' => $bank_type,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_id' => $this->input->post('sub_account_headlvl3_id'),
                'amount' => $this->input->post('amount'),
                'remarks' => $this->input->post('remarks'),
                'bill_type' => $this->input->post('bill_type'),
                'bill_photo' => $photo_path,
                'status' => $this->input->post('status'),
                'created_by' => $this->session->userdata('cr_user_id'),
                'created_datetime' => date('Y-m-d H:i:s')
            );

            $this->db->insert('cb_cash_outward_info', $ins);

            redirect('outward-list');
        }

        if ($this->input->post('mode') == 'Edit') {

            // Dynamic upload folder
            $upload_path = 'bill_photo/' . COMPANY . '/' . $this->session->userdata('cr_franchise_id');

            // Create folder if it doesn't exist
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $photo_path = $this->input->post('bill_photo_path'); // Default to existing file

            // Check if a new file is uploaded
            if (!empty($_FILES['bill_photo']['name'])) {

                $config['upload_path'] = $upload_path;
                $config['file_name'] = $this->input->post('tender_enquiry_id') . "_bill_" . date('YmdHis');
                $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('bill_photo')) {
                    $file_array = $this->upload->data();
                    $photo_path = $upload_path . '/' . $file_array['file_name'];
                } else {
                    // Optional: show upload error
                    echo $this->upload->display_errors();
                }
            }

            $ac_type = $this->input->post('ac_type');
            $bank_type = ($ac_type == 'Bank') ? ($this->input->post('bank_type') ?: null) : null;
            $bank_id = ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null;
            $cash_category_id = ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null;
            $outward_date = $this->input->post('outward_date');
            $cheque_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_date') ?: null) : null;
            $cheque_cleared_date = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_cleared_date') ?: $outward_date ?: null) : null;
            $cheque_no = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_no') ?: null) : null;
            $cheque_bank = ($ac_type == 'Bank' && in_array($bank_type, ['Cheque', 'Check'])) ? ($this->input->post('cheque_bank') ?: null) : null;

            // Prepare data for update
            $upd = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'tender_enquiry_id' => $this->input->post('tender_enquiry_id'),
                'company_id' => $this->input->post('company_id'),
                'voucher_type_id' => $this->input->post('voucher_type_id'),
                'outward_date' => $outward_date,
                'ac_type' => $ac_type,
                'bank_type' => $bank_type,
                'bank_id' => $bank_id,
                'cash_category_id' => $cash_category_id,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'vno' => $this->input->post('vno'),
                'account_head_id' => $this->input->post('account_head_id'),
                'sub_account_head_id' => $this->input->post('sub_account_head_id'),
                'sub_account_headlvl3_id' => $this->input->post('sub_account_headlvl3_id'),
                'amount' => $this->input->post('amount'),
                'remarks' => $this->input->post('remarks'),
                'bill_type' => $this->input->post('bill_type'),
                'bill_photo' => $photo_path,
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            );

            // Update the record
            $this->db->where('cash_outward_id', $this->input->post('cash_outward_id'));
            $this->db->update('cb_cash_outward_info', $upd);

            redirect('outward-list/' . $this->uri->segment(2, 0));
        }

        $where = " a.franchise_id = '" . ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')) . "'";


        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->input->post('srch_enquiry_no');

            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
            $data['srch_account_group_id'] = $srch_account_group_id = $this->input->post('srch_account_group_id');
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
            $data['srch_bank_type'] = $srch_bank_type = $this->input->post('srch_bank_type');
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->input->post('srch_cash_category_id');
            $data['srch_remarks'] = $srch_remarks = $this->input->post('srch_remarks');

            $this->session->set_userdata('srch_outward_from_date', $srch_from_date);
            $this->session->set_userdata('srch_outward_to_date', $srch_to_date);
            $this->session->set_userdata('srch_outward_enquiry_no', $srch_enquiry_no);

            $this->session->set_userdata('srch_outward_account_head_id', $srch_account_head_id);
            $this->session->set_userdata('srch_outward_sub_account_head_id', $srch_sub_account_head_id);
            $this->session->set_userdata('srch_outward_account_group_id', $srch_account_group_id);
            $this->session->set_userdata('srch_outward_ac_type', $srch_ac_type);
            $this->session->set_userdata('srch_outward_bank_type', $srch_bank_type);
            $this->session->set_userdata('srch_outward_cash_category_id', $srch_cash_category_id);
            $this->session->set_userdata('srch_outward_remarks', $srch_remarks);

        } elseif ($this->session->userdata('srch_outward_from_date') || $this->session->userdata('srch_outward_enquiry_no') || $this->session->userdata('srch_outward_remarks')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('srch_outward_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('srch_outward_to_date');
            $data['srch_enquiry_no'] = $srch_enquiry_no = $this->session->userdata('srch_outward_enquiry_no');

            $data['srch_account_head_id'] = $srch_account_head_id = $this->session->userdata('srch_outward_account_head_id');
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->session->userdata('srch_outward_sub_account_head_id');
            $data['srch_account_group_id'] = $srch_account_group_id = $this->session->userdata('srch_outward_account_group_id');
            $data['srch_ac_type'] = $srch_ac_type = $this->session->userdata('srch_outward_ac_type');
            $data['srch_bank_type'] = $srch_bank_type = $this->session->userdata('srch_outward_bank_type');
            $data['srch_cash_category_id'] = $srch_cash_category_id = $this->session->userdata('srch_outward_cash_category_id');
            $data['srch_remarks'] = $srch_remarks = $this->session->userdata('srch_outward_remarks');
        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m-') . '01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
            $data['srch_enquiry_no'] = $srch_enquiry_no = '';

            $data['srch_account_head_id'] = $srch_account_head_id = '';
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
            $data['srch_account_group_id'] = $srch_account_group_id = '';
            $data['srch_ac_type'] = $srch_ac_type = '';
            $data['srch_bank_type'] = $srch_bank_type = '';
            $data['srch_cash_category_id'] = $srch_cash_category_id = '';
            $data['srch_remarks'] = $srch_remarks = '';
        }

        if (!empty($srch_from_date) && !empty($srch_to_date)) {
            $where .= " and a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "'";
        }

        if (!empty($srch_enquiry_no)) {
            $where .= " and ( concat(ifnull(f.company_code,'') , '/', ifnull(g.company_sno,'') ,  '/' , ifnull(h.customer_code,'') ,  '/' , ifnull(g.customer_sno,''),  '/' , DATE_FORMAT(g.enquiry_date,'%Y') ) like '%" . $this->db->escape_str($srch_enquiry_no) . "%' ) ";
        }

        if (!empty($srch_remarks)) {
            $where .= " AND a.remarks LIKE '%" . $this->db->escape_str($srch_remarks) . "%'";
        }

        if (!empty($srch_account_head_id)) {
            $where .= " AND a.account_head_id = '" . $this->db->escape_str($srch_account_head_id) . "'";
        }
        if (!empty($srch_sub_account_head_id)) {
            $where .= " AND a.sub_account_head_id = '" . $this->db->escape_str($srch_sub_account_head_id) . "'";
        }
        if (!empty($srch_account_group_id)) {
            $where .= " AND a.sub_account_headlvl3_id = '" . $this->db->escape_str($srch_account_group_id) . "'";
        }
        if (!empty($srch_ac_type)) {
            $where .= " AND a.ac_type = '" . $this->db->escape_str($srch_ac_type) . "'";
            if ($srch_ac_type == 'Bank' && !empty($srch_bank_type)) {
                $where .= " AND a.bank_type = '" . $this->db->escape_str($srch_bank_type) . "'";
            }
            if ($srch_ac_type == 'Cash' && !empty($srch_cash_category_id)) {
                $where .= " AND a.cash_category_id = '" . $this->db->escape_str($srch_cash_category_id) . "'";
            }
        }
        $this->load->library('pagination');


        $this->db->where('a.status != ', 'Delete');
        $this->db->join('company_info as f', "f.company_id = a.company_id and f.status='Active'", 'left');
        $this->db->join('tender_enquiry_info as g', "g.tender_enquiry_id = a.tender_enquiry_id and f.status='Active'", 'left');
        $this->db->join('customer_info as h', "h.customer_id = g.customer_id and h.status='Active'", 'left');
        $this->db->where($where);
        $this->db->from('cb_cash_outward_info as a');
        $data['total_records'] = $cnt = $this->db->count_all_results();

        $data['sno'] = $this->uri->segment(2, 0);

        $config['base_url'] = trim(site_url('outward-list/'), '/' . $this->uri->segment(2, 0));
        $config['total_rows'] = $cnt;
        $config['per_page'] = 100;
        $config['uri_segment'] = 2;
        //$config['num_links'] = 2; 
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
                select 
                a.*,
                b.account_head_name,
                c.sub_account_head_name,
                DATEDIFF(current_date(), a.outward_date) as days ,
                d.voucher_type_name,
                d.prefix,
                e.sub_account_headlvl3_name as out_for, 
                g.enquiry_no,
                get_tender_info(a.tender_enquiry_id) as tender_details,
                bank.bank_name,
                cc.category_name
                from cb_cash_outward_info as a 
                left join cb_account_head_info as b on b.account_head_id = a.account_head_id and b.status != 'Delete'
                left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id and c.status != 'Delete'
                left join cb_voucher_type_info as d on d.voucher_type_id = a.voucher_type_id and d.status != 'Delete'
                left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id = a.sub_account_headlvl3_id and e.status != 'Delete'
                left JOIN company_info as f on f.company_id = a.company_id and f.status='Active'
                left JOIN tender_enquiry_info as g on g.tender_enquiry_id = a.tender_enquiry_id and g.status != 'Delete'
                left join customer_info as h on h.customer_id = g.customer_id and h.status='Active'
                left join company_bank_info as bank on bank.bank_id = a.bank_id and bank.status != 'Delete'
                left join cash_category as cc on cc.cash_category_id = a.cash_category_id and cc.status = 'Active'
                where a.status != 'Delete' and $where  
                order by a.outward_date desc , a.cash_outward_id desc
                limit " . $this->uri->segment(2, 0) . "," . $config['per_page'] . "                
        ";

        $query = $this->db->query($sql);

        $data['record_list'] = array();

        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }

        $sql = "
              SELECT a.tender_enquiry_id, a.enquiry_no
                FROM tender_enquiry_info AS a
                INNER JOIN company_info as b
                on b.company_id = a.company_id
                WHERE a.status = 'Active'  
                AND b.status= 'Active'      
        ";


        $query = $this->db->query($sql);

        $data['project_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['project_opt'][$row['tender_enquiry_id']] = $row['enquiry_no'];
        }


        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' and a.type = 'Outward'
                and a.franchise_id = '" . ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')) . "'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }

        $sql = "
                select 
                a.sub_account_head_id,                
                a.sub_account_head_name             
                from cb_sub_account_head_info as a  
                where a.status = 'Active' and a.type = 'Outward'
                order by a.sub_account_head_name asc                 
        ";
        $query = $this->db->query($sql);
        $data['sub_account_head_opt'] = array();
        foreach ($query->result_array() as $row) {
            $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
        }

        $sql = "
                select 
                a.sub_account_headlvl3_id,                
                a.sub_account_headlvl3_name             
                from cb_sub_account_head_lvl3_info as a  
                where a.status = 'Active' and a.type = 'Outward'
                order by a.sub_account_headlvl3_name asc                 
        ";
        $query = $this->db->query($sql);
        $data['account_group_opt'] = array();
        foreach ($query->result_array() as $row) {
            $data['account_group_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
        }

        $sql = "
                select 
                a.voucher_type_id,                
                a.voucher_type_name ,
                a.prefix            
                from cb_voucher_type_info as a  
                where a.status = 'Active' and a.h_type = 'Outward'
                order by a.voucher_type_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['voucher_type_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['voucher_type_opt'][$row['voucher_type_id']] = $row['voucher_type_name'] . "[ " . $row['prefix'] . " ]";
        }



        $sql = "
               select 
                a.company_id,                
                a.company_name            
                from company_info as a  
                where a.status = 'Active'
                order by a.company_name asc             
        ";

        $query = $this->db->query($sql);

        $data['company_name_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['company_name_opt'][$row['company_id']] = $row['company_name'];
        }



        $data['pagination'] = $this->pagination->create_links();

        $sql = "
                select 
                a.bank_id,                
                a.bank_name             
                from company_bank_info as a  
                where a.status = 'Active'
                order by a.bank_name asc                 
        ";
        $query = $this->db->query($sql);
        $data['bank_opt'] = array();
        foreach ($query->result_array() as $row) {
            $data['bank_opt'][$row['bank_id']] = $row['bank_name'];
        }

        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');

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

        $this->load->view('page/accounts/cash-outward-list', $data);
    }

    public function print_voucher($cash_outward_id)
    {
        $cash_outward_id = (int) $cash_outward_id;
        $sql = "
            SELECT 
                a.cash_outward_id,
                a.vno,
                DATE_FORMAT(a.outward_date, '%d-%m-%Y') AS outward_date,
                a.ac_type,
                a.bank_type,
                a.cheque_date,
                a.cheque_no,
                a.cheque_bank,
                a.amount,
                a.remarks,
                b.account_head_name,
                c.sub_account_head_name,
                d.voucher_type_name,
                d.prefix,
                e.sub_account_headlvl3_name AS out_for, 
                g.enquiry_no,
                get_tender_info(a.tender_enquiry_id) AS tender_details,
                bank.bank_name,
                cc.category_name,
                comp.company_name,
                comp.address AS company_address
            FROM cb_cash_outward_info AS a 
            LEFT JOIN cb_account_head_info AS b ON b.account_head_id = a.account_head_id AND b.status != 'Delete'
            LEFT JOIN cb_sub_account_head_info AS c ON c.sub_account_head_id = a.sub_account_head_id AND c.status != 'Delete'
            LEFT JOIN cb_voucher_type_info AS d ON d.voucher_type_id = a.voucher_type_id AND d.status != 'Delete'
            LEFT JOIN cb_sub_account_head_lvl3_info AS e ON e.sub_account_headlvl3_id = a.sub_account_headlvl3_id AND e.status != 'Delete'
            LEFT JOIN company_info AS comp ON comp.company_id = a.company_id AND comp.status = 'Active'
            LEFT JOIN tender_enquiry_info AS g ON g.tender_enquiry_id = a.tender_enquiry_id AND g.status != 'Delete'
            LEFT JOIN company_bank_info AS bank ON bank.bank_id = a.bank_id AND bank.status != 'Delete'
            LEFT JOIN cash_category AS cc ON cc.cash_category_id = a.cash_category_id AND cc.status = 'Active'
            WHERE a.status != 'Delete' AND a.cash_outward_id = ?
        ";

        $query = $this->db->query($sql, array($cash_outward_id));
        $data['outward'] = $query->row_array();

        if (empty($data['outward'])) {
            show_404();
        }

        if (empty($data['outward']['company_name']) || empty($data['outward']['company_address'])) {
            $default_comp = $this->db->select('company_name, address')->where('status', 'Active')->get('company_info')->row_array();
            if (empty($data['outward']['company_name'])) {
                $data['outward']['company_name'] = $default_comp['company_name'] ?? 'AL HILLO TRADING CO W.L.L';
            }
            if (empty($data['outward']['company_address'])) {
                $data['outward']['company_address'] = $default_comp['address'] ?? '';
            }
        }

        $this->load->view('page/payment/voucher-print', $data);
    }

    public function print_receipt($cash_inward_id)
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $cash_inward_id = (int) $cash_inward_id;

        $sql = "
            SELECT 
                a.*,
                fiscal_year(a.inward_date) AS fyr,
                b.account_head_name,
                c.sub_account_head_name,
                comp.company_name,
                comp.address AS company_address,
                bank.bank_name,
                cc.category_name
            FROM cb_cash_inward_info AS a 
            LEFT JOIN cb_account_head_info AS b ON b.account_head_id = a.account_head_id AND b.status != 'Delete'
            LEFT JOIN cb_sub_account_head_info AS c ON c.sub_account_head_id = a.sub_account_head_id AND c.status != 'Delete'
            LEFT JOIN company_info AS comp ON comp.company_id = a.company_id AND comp.status = 'Active'
            LEFT JOIN company_bank_info AS bank ON bank.bank_id = a.bank_id AND bank.status != 'Delete'
            LEFT JOIN cash_category AS cc ON cc.cash_category_id = a.cash_category_id AND cc.status = 'Active'
            WHERE a.status != 'Delete' AND a.cash_inward_id = ?
        ";

        $query = $this->db->query($sql, array($cash_inward_id));
        $data['inward'] = $query->row_array();

        if (empty($data['inward'])) {
            show_404();
        }

        if (empty($data['inward']['company_name']) || empty($data['inward']['company_address'])) {
            $default_comp = $this->db->select('company_name, address')->where('status', 'Active')->get('company_info')->row_array();
            if (empty($data['inward']['company_name'])) {
                $data['inward']['company_name'] = $default_comp['company_name'] ?? 'AL HILLO TRADING CO W.L.L';
            }
            if (empty($data['inward']['company_address'])) {
                $data['inward']['company_address'] = $default_comp['address'] ?? '';
            }
        }

        $this->load->view('page/payment/voucher-print', $data);
    }

    public function cash_ledger()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        $data['js'] = 'accounts/cash-ledger.inc';

        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m-') . '01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }


        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');

        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }







        $data['record_list'] = array();

        //if(!empty($srch_agent_id)) 
        {

            /*  
            $sql_op = "

               select 

               '" . $srch_from_date . "' as t_date,

               '' as vno,

               'Opening Balance' as particular,

               (sum(z.cash_in) - sum(z.cash_out)) as cash_in,

               0 as cash_out

               from 

               (
                   (
                      select  
                      sum(a.received_amount) as cash_in ,
                      0 as cash_out
                      from receipt_info as a 
                      where a.`status` = 'Active'
                      and a.receipt_date > '2023-10-01'
                      and a.receipt_date < '" . $srch_from_date . "'  

                   ) union all ( 
                      select  
                      sum(a.amount) as cash_in, 
                      0 as cash_out 
                      from cb_cash_inward_info as a  
                      where a.inward_date < '" . $srch_from_date . "'   
                      and a.status='Active'
                   )   union all ( 
                      select    
                      0 as cash_in, 
                      sum(a.amount) as cash_out 
                      from cb_cash_outward_info as a   
                      where a.outward_date < '" . $srch_from_date . "'  
                      and a.status='Active' 
                    )

                ) as z



              ";


              $sql_tr = "

               select 

               z.t_date,

               z.vno,

               z.particular,

               (z.cash_in) as cash_in,

               (z.cash_out) as cash_out

               from 

               (

                  (
                      select 
                      0 as sort,
                      a.receipt_date as t_date,
                      0 as vno,
                      c.company_name as particular,
                      sum(a.received_amount) as cash_in ,
                      0 as cash_out
                      from receipt_info as a
                      left join invoice_info as b on b.invoice_id = a.invoice_id 
                      left join client_info as c on c.client_id = b.client_id 
                      where a.`status` = 'Active'
                      and a.receipt_date > '2023-10-01'
                      and a.receipt_date between '" . $srch_from_date . "' and  '" . $srch_to_date .  "'
                      group by a.receipt_date , b.client_id
                      order by a.receipt_date desc

                   ) union all (

                     select 

                      1 as sort,

                      a.inward_date as t_date,

                      concat(d.prefix , a.vno) as vno,

                      CONCAT(a.ac_type , ' : ', b.account_head_name,' - ', c.sub_account_head_name , '<br>', a.remarks ) as particular,

                      a.amount as cash_in,

                      0 as cash_out

                      from cb_cash_inward_info as a

                      left join cb_account_head_info as b on b.account_head_id = a.account_head_id

                      left join cb_sub_account_head_info as c on c.sub_account_head_id  = a.sub_account_head_id

                      left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id

                      where a.inward_date between '" . $srch_from_date . "' and  '" . $srch_to_date .  "'

                      and a.status='Active'

                      order by a.inward_date asc , a.cash_inward_id 

                   ) union all (

                      select 

                      4 as sort,

                      a.outward_date as t_date,

                      concat(d.prefix , a.vno) as vno,

                      CONCAT(a.ac_type , ' : ', b.account_head_name,' - ', c.sub_account_head_name , '<br>', a.remarks ) as particular,

                      0 as cash_in,

                      a.amount as cash_out

                      from cb_cash_outward_info as a

                      left join cb_account_head_info as b on b.account_head_id = a.account_head_id

                      left join cb_sub_account_head_info as c on c.sub_account_head_id  = a.sub_account_head_id

                      left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id

                      where a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date .  "' 

                      and a.status='Active'

                      order by a.outward_date asc , a.cash_outward_id 

                    )

                ) as z

                order by z.t_date asc , z.sort asc             

              ";


             $sql = "

              select 

               q.t_date,

               q.vno,

               q.particular,

               (q.cash_in) as cash_in,

               (q.cash_out) as cash_out

               from (

                      (" . $sql_op . ") union all (" . $sql_tr . ") 

                    ) as q

               order by q.t_date asc      

                  ";

               */


            if (!empty($srch_ac_type)) {
                $where = " and a.ac_type = '" . $srch_ac_type . "'";
            } else {
                $where = " and 1=1 ";
            }


            /*

             $sql_op = "

             select 

             z1.ac_type,

             '" . $srch_from_date . "' as t_date,

             '' as vno, 

             'Opening Balance' as particular,

             (sum(z1.cash_in) - sum(z1.cash_out)) as cash_in,

             0 as cash_out

             from 

             (
                 ( 
                    select  
                    a.ac_type,
                    sum(a.amount) as cash_in, 
                    0 as cash_out 
                    from cb_cash_inward_info as a  
                    where a.inward_date < '" . $srch_from_date . "'   
                    and a.status='Active'
                    $where
                    group by a.ac_type
                 )   union all ( 
                    select  
                    a.ac_type, 
                    0 as cash_in, 
                    sum(a.amount) as cash_out 
                    from cb_cash_outward_info as a   
                    where a.outward_date < '" . $srch_from_date . "'  
                    and a.status='Active' 
                    $where
                    group by a.ac_type
                  )

              ) as z1

              group by z1.ac_type              

            "; */



            $sql_op = "

         select 
         
         z1.ac_type,

         '" . $srch_from_date . "' as t_date,
         
         '' as vno, 

         'Opening Balance' as particular,

         (sum(z1.cash_in) - sum(z1.cash_out)) as cash_in,

         0 as cash_out

         from 

         (
             (
                select  
                w1.ac_type,
                sum(w1.amount) as cash_in, 
                0 as cash_out 
                from cb_opening_balance_info as w1
                where w1.status != 'Delete'
                and w1.opening_date <= '" . $srch_from_date . "'
                $where
                group by w1.ac_type 
             
             )   union all (  
                select  
                a.ac_type,
                sum(a.amount) as cash_in, 
                0 as cash_out 
                from cb_cash_inward_info as a  
                where a.inward_date between (
                	ifnull((
                	select min(w.opening_date)
                	from cb_opening_balance_info as w
                	where w.ac_type = a.ac_type and w.status != 'Delete'
                	and w.opening_date <= '" . $srch_from_date . "')
                	,'2024-04-01') 
                ) and DATE_SUB('" . $srch_from_date . "',INTERVAL 1 day)  
                and a.status='Active'
                $where
                group by a.ac_type
             )   union all ( 
                select  
                a.ac_type, 
                0 as cash_in, 
                sum(a.amount) as cash_out 
                from cb_cash_outward_info as a   
                where a.outward_date between (
                	ifnull((
                	select min(w.opening_date)
                	from cb_opening_balance_info as w
                	where w.ac_type = a.ac_type and w.status != 'Delete'
                	and w.opening_date <= '" . $srch_from_date . "')
                	,'2024-04-01') 
                ) and DATE_SUB('" . $srch_from_date . "',INTERVAL 1 day)    
                and a.status='Active' 
                $where
                group by a.ac_type
              )

          ) as z1

          group by z1.ac_type              

        ";


            $sql_tr = "

         select 
         
         z.ac_type,

         z.t_date,
         
         z.vno,

         z.particular,

         (z.cash_in) as cash_in,

         (z.cash_out) as cash_out

         from 

         (

             (

               select 

                1 as sort,
                
                a.ac_type,

                a.inward_date as t_date,
                
                concat(d.prefix , a.vno) as vno,

                CONCAT(b.account_head_name,' - ', c.sub_account_head_name , '<br>', ifnull(e.sub_account_headlvl3_name,\"-\") , '<br>', a.remarks  ) as particular,

                a.amount as cash_in,

                0 as cash_out

                from cb_cash_inward_info as a

                left join cb_account_head_info as b on b.account_head_id = a.account_head_id

                left join cb_sub_account_head_info as c on c.sub_account_head_id  = a.sub_account_head_id
                
                left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
                
                left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id

                where a.inward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "'
                
                and a.status='Active' 
                
                $where
                  
                order by a.ac_type , a.inward_date asc , a.cash_inward_id 

             ) union all (

                select 

                4 as sort,
                
                a.ac_type,

                a.outward_date as t_date,
                
                concat(d.prefix , a.vno) as vno,

                CONCAT( b.account_head_name,' - ', c.sub_account_head_name  , '<br>', ifnull(e.sub_account_headlvl3_name,\"-\") , '<br>', a.remarks ) as particular,

                0 as cash_in,

                a.amount as cash_out

                from cb_cash_outward_info as a

                left join cb_account_head_info as b on b.account_head_id = a.account_head_id

                left join cb_sub_account_head_info as c on c.sub_account_head_id  = a.sub_account_head_id
                
                left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
                
                left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id

                where a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
                
                and a.status='Active'
                
                $where
                
                order by a.ac_type , a.outward_date asc , a.cash_outward_id 

              )

          ) as z

          order by z.ac_type , z.t_date asc , z.sort asc             

        ";


            $sql = "

        select 

         q.ac_type, 
            
         q.t_date,
         
         q.vno,

         q.particular,

         (q.cash_in) as cash_in,

         (q.cash_out) as cash_out

         from (

                (" . $sql_op . ") union all (" . $sql_tr . ") 

              ) as q

         order by q.ac_type, q.t_date asc      

            ";






            $query = $this->db->query($sql);



            foreach ($query->result_array() as $row) {

                $data['record_list'][$row['ac_type']][] = $row;

            }

            // echo "<pre>";    
            // print_r($sql_tr);
            // print_r($data['record_list']); 
            // echo "</pre>";    

        }

        $data['ac_type_opt'] = array('' => 'All', 'Bank' => 'Bank', 'Cash' => 'Cash');

        $this->load->view('page/accounts/cash-ledger', $data);
    }

    public function cash_in_statement()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/cash-in-statement.inc';

        if ($this->session->userdata('cr_level') != 'Admin') {
            $data['min_date'] = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            ;
            $data['max_date'] = date('Y-m-d');
        } else {
            $data['min_date'] = $data['max_date'] = '';
        }


        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            if ($this->session->userdata('cr_level') != 'Admin')
                $data['srch_from_date'] = $srch_from_date = $data['min_date'];
            else
                $data['srch_from_date'] = $srch_from_date = date('Y-m') . '-01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }

        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_inward_from'])) {
            $data['srch_inward_from'] = $srch_inward_from = $this->input->post('srch_inward_from');
        } else {
            $data['srch_inward_from'] = $srch_inward_from = '';
        }



        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Inward'
                and a.ac_table = '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['inward_from_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');



        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }


        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_inward_from)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_inward_from . "'";
        } else {
            $where .= " and 1=1 ";
        }



        $sql = "
            select 
            a.inward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            e.sub_account_headlvl3_name
            from cb_cash_inward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            where a.`status` = 'Active'
            and b.ac_table = '1' and c.ac_table = '1'
            and a.inward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.inward_date , a.cash_inward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {
            $sql = "
                    select 
                    a.sub_account_head_id,
                    a.sub_account_head_name
                    from cb_sub_account_head_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Inward'
                    and a.ac_table = '1'
                    and a.account_head_id = '" . $srch_account_head_id . "'
                    order by a.sub_account_head_name asc                 
            ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }

        }

        if (!empty($srch_sub_account_head_id)) {
            $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Inward'  
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['inward_from_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
            }

        }

        $this->load->view('page/accounts/cash-in-statement', $data);
    }


    public function na_cash_in_statement()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/cash-in-statement.inc';

        if ($this->session->userdata('cr_level') != 'Admin') {
            $data['min_date'] = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            ;
            $data['max_date'] = date('Y-m-d');
        } else {
            $data['min_date'] = $data['max_date'] = '';
        }


        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            if ($this->session->userdata('cr_level') != 'Admin')
                $data['srch_from_date'] = $srch_from_date = $data['min_date'];
            else
                $data['srch_from_date'] = $srch_from_date = date('Y-m') . '-01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }

        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_inward_from'])) {
            $data['srch_inward_from'] = $srch_inward_from = $this->input->post('srch_inward_from');
        } else {
            $data['srch_inward_from'] = $srch_inward_from = '';
        }



        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Inward'
                and a.ac_table != '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['inward_from_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');



        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }


        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_inward_from)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_inward_from . "'";
        } else {
            $where .= " and 1=1 ";
        }



        $sql = "
            select 
            a.inward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            e.sub_account_headlvl3_name
            from cb_cash_inward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            where a.`status` = 'Active'
            and b.ac_table != '1' and c.ac_table != '1'
            and a.inward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.inward_date , a.cash_inward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {
            $sql = "
                    select 
                    a.sub_account_head_id,
                    a.sub_account_head_name
                    from cb_sub_account_head_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Inward'
                    and a.ac_table != '1'
                    and a.account_head_id = '" . $srch_account_head_id . "'
                    order by a.sub_account_head_name asc                 
            ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }

        }

        if (!empty($srch_sub_account_head_id)) {
            $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Inward'  
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['inward_from_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
            }

        }

        $this->load->view('page/accounts/na-cash-in-statement', $data);
    }

    public function cash_out_statement()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/cash-out-statement.inc';

        if ($this->session->userdata('cr_level') != 'Admin') {
            $data['min_date'] = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            ;
            $data['max_date'] = date('Y-m-d');
        } else {
            $data['min_date'] = $data['max_date'] = '';
        }





        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            if ($this->session->userdata('cr_level') != 'Admin')
                $data['srch_from_date'] = $srch_from_date = $data['min_date'];
            else
                $data['srch_from_date'] = $srch_from_date = date('Y-m') . '-01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }
        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_outward_for'])) {
            $data['srch_outward_for'] = $srch_outward_for = $this->input->post('srch_outward_for');
        } else {
            $data['srch_outward_for'] = $srch_outward_for = '';
        }

        if (isset($_POST['srch_project_id'])) {
            $data['srch_project_id'] = $srch_project_id = $this->input->post('srch_project_id');
        } else {
            $data['srch_project_id'] = $srch_project_id = '';
        }




        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Outward'
                and a.ac_table = '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['outward_for_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $sql = "
                select 
                a.tender_enquiry_id,
                a.enquiry_no
                from tender_enquiry_info as a  
                where a.status = 'Active'  
                order by a.enquiry_no desc                 
        ";

        $query = $this->db->query($sql);

        $data['project_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['project_opt'][$row['tender_enquiry_id']] = $row['enquiry_no'];
        }


        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_outward_for)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_outward_for . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_project_id)) {
            $where .= " and a.tender_enquiry_id = '" . $srch_project_id . "'";
        } else {
            $where .= " and 1=1 ";
        }





        $sql = "
            select 
            a.outward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            a.bill_photo,
            e.sub_account_headlvl3_name as outward_for ,
            f.enquiry_no
            from cb_cash_outward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            left join tender_enquiry_info as f on f.tender_enquiry_id  = a.tender_enquiry_id
            where a.`status` = 'Active'
            and b.ac_table = '1'
            and c.ac_table = '1'
            and a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.outward_date , a.cash_outward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {

            $sql = "
                select 
                a.sub_account_head_id,
                a.sub_account_head_name
                from cb_sub_account_head_info as a
                where a.`status` = 'Active'
                and a.`type` = 'Outward'
                and a.ac_table = '1'
                and a.account_head_id = '" . $srch_account_head_id . "'
                order by a.sub_account_head_name asc                 
        ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }


            if (!empty($srch_sub_account_head_id)) {
                $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Outward'
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

                $query = $this->db->query($sql);

                foreach ($query->result_array() as $row) {
                    $data['outward_for_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
                }

            }

        }

        $this->load->view('page/accounts/cash-out-statement', $data);
    }


    public function na_cash_out_statement()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/cash-out-statement.inc';

        if ($this->session->userdata('cr_level') != 'Admin') {
            $data['min_date'] = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            ;
            $data['max_date'] = date('Y-m-d');
        } else {
            $data['min_date'] = $data['max_date'] = '';
        }





        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            if ($this->session->userdata('cr_level') != 'Admin')
                $data['srch_from_date'] = $srch_from_date = $data['min_date'];
            else
                $data['srch_from_date'] = $srch_from_date = date('Y-m') . '-01';
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }
        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_outward_for'])) {
            $data['srch_outward_for'] = $srch_outward_for = $this->input->post('srch_outward_for');
        } else {
            $data['srch_outward_for'] = $srch_outward_for = '';
        }

        if (isset($_POST['srch_project_id'])) {
            $data['srch_project_id'] = $srch_project_id = $this->input->post('srch_project_id');
        } else {
            $data['srch_project_id'] = $srch_project_id = '';
        }


        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Outward'
                and a.ac_table != '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['outward_for_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $sql = "
                select 
                a.tender_enquiry_id,
                a.enquiry_no
                from tender_enquiry_info as a  
                where a.status = 'Active'  
                order by a.enquiry_no desc                 
        ";

        $query = $this->db->query($sql);

        $data['project_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['project_opt'][$row['tender_enquiry_id']] = $row['enquiry_no'];
        }

        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_outward_for)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_outward_for . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_project_id)) {
            $where .= " and a.tender_enquiry_id = '" . $srch_project_id . "'";
        } else {
            $where .= " and 1=1 ";
        }


        $sql = "
            select 
            a.outward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            a.bill_photo,
            e.sub_account_headlvl3_name as outward_for 
            from cb_cash_outward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            where a.`status` = 'Active'
            and b.ac_table != '1'
            and c.ac_table != '1'
            and a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.outward_date , a.cash_outward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {

            $sql = "
                select 
                a.sub_account_head_id,
                a.sub_account_head_name
                from cb_sub_account_head_info as a
                where a.`status` = 'Active'
                and a.`type` = 'Outward'
                and a.ac_table != '1'
                and a.account_head_id = '" . $srch_account_head_id . "'
                order by a.sub_account_head_name asc                 
        ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }


            if (!empty($srch_sub_account_head_id)) {
                $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Outward'
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

                $query = $this->db->query($sql);

                foreach ($query->result_array() as $row) {
                    $data['outward_for_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
                }

            }

        }

        $this->load->view('page/accounts/na-cash-out-statement', $data);
    }



    public function inward_summary()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/inward-summary.inc';

        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m');
            $data['srch_to_date'] = $srch_to_date = date('Y-m');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }



        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $data['record_list'] = array();

        $where = "";


        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }






        $sql = "  
            select 
            a.account_head_id as id,
            DATE_FORMAT(a.inward_date,'%Y%m') num_mon, 
            DATE_FORMAT(a.inward_date,'%b - %Y') as ap_mon, 
            a.ac_type ,  
            b.account_head_name as account_head,
            sum(a.amount) as inward 
            from cb_cash_inward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            where a.`status` != 'Delete' and b.`status` != 'Delete'
            and b.ac_table = '1'
            and DATE_FORMAT(a.inward_date,'%Y-%m') between '" . $srch_from_date . "' and '" . $srch_to_date . "'
            $where
            group by DATE_FORMAT(a.inward_date,'%Y%m') , a.ac_type , a.account_head_id 
            order by DATE_FORMAT(a.inward_date,'%Y%m') , a.ac_type , a.account_head_id;
            
        ";
        $query = $this->db->query($sql);

        $data['inward_rec'] = array();
        $data['ap_mon'] = array();

        foreach ($query->result_array() as $row) {
            $data['inward_rec'][$row['ac_type']][$row['account_head']][$row['ap_mon']] = $row;
            $data['ap_mon'][$row['num_mon']] = $row['ap_mon'];
        }


        $this->load->view('page/accounts/inward-summary', $data);
    }


    public function outward_summary()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/outward-summary.inc';

        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');

        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m');
            $data['srch_to_date'] = $srch_to_date = date('Y-m');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }



        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $data['record_list'] = array();

        $where = "";


        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }



        $sql = " 
        
            select 
            a.account_head_id as id,
            DATE_FORMAT(a.outward_date,'%Y%m') num_mon, 
            DATE_FORMAT(a.outward_date,'%b - %Y') as ap_mon, 
            a.ac_type ,  
            b.account_head_name as account_head,
            sum(a.amount) as outward 
            from cb_cash_outward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            where a.`status` != 'Delete' and b.`status` != 'Delete'
            and b.ac_table = '1'
            and DATE_FORMAT(a.outward_date,'%Y-%m') between '" . $srch_from_date . "' and '" . $srch_to_date . "'
            $where
            group by DATE_FORMAT(a.outward_date,'%Y%m') , a.ac_type , a.account_head_id 
            order by DATE_FORMAT(a.outward_date,'%Y%m') , a.ac_type , a.account_head_id;
            
        ";


        $query = $this->db->query($sql);

        $data['outward_rec'] = array();
        $data['ap_mon'] = array();

        foreach ($query->result_array() as $row) {
            $data['outward_rec'][$row['ac_type']][$row['account_head']][$row['ap_mon']] = $row;
            $data['ap_mon'][$row['num_mon']] = $row['ap_mon'];
        }


        $this->load->view('page/accounts/outward-summary', $data);
    }

    public function voucher_type_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }


        $data['js'] = 'accounts/voucher-type.inc';

        if ($this->input->post('mode') == 'Add') {
            $ins = array(
                'voucher_type_name' => $this->input->post('voucher_type_name'),
                'prefix' => $this->input->post('prefix'),
                'h_type' => $this->input->post('h_type'),
                'status' => $this->input->post('status'),
            );

            $this->db->insert('cb_voucher_type_info', $ins);
            redirect('voucher-type-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $upd = array(
                'voucher_type_name' => $this->input->post('voucher_type_name'),
                'prefix' => $this->input->post('prefix'),
                'h_type' => $this->input->post('h_type'),
                'status' => $this->input->post('status'),
            );

            $this->db->where('voucher_type_id', $this->input->post('voucher_type_id'));
            $this->db->update('cb_voucher_type_info', $upd);

            redirect('voucher-type-list/' . $this->uri->segment(2, 0));
        }





        $this->db->where('status != ', 'Delete');
        $this->db->from('cb_voucher_type_info');



        $sql = "
                select 
                a.voucher_type_id,
                a.voucher_type_name,   
                a.prefix,
                a.h_type,             
                a.status
                from cb_voucher_type_info as a 
                where a.status != 'Delete'
                order by a.status asc , a.h_type, a.voucher_type_name asc 
         ";

        //a.status = 'Booked'  

        $query = $this->db->query($sql);

        $data['record_list'] = array();
        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }


        $this->load->view('page/accounts/voucher-type-list', $data);
    }


    public function opening_balance_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }


        if (!$this->db->field_exists('bank_id', 'cb_opening_balance_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('cb_opening_balance_info', [
                'bank_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('cash_category_id', 'cb_opening_balance_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('cb_opening_balance_info', [
                'cash_category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        }
        if (!$this->db->field_exists('remarks', 'cb_opening_balance_info')) {
            $this->load->dbforge();
            $this->dbforge->add_column('cb_opening_balance_info', [
                'remarks' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                    'default' => NULL
                ]
            ]);
        } 

        $data['js'] = 'accounts/opening-balance.inc';

        if ($this->input->post('mode') == 'Add') {
            $ac_type = $this->input->post('ac_type');
            $amount = ($this->input->post('amount') !== null && $this->input->post('amount') !== '') ? (float) $this->input->post('amount') : 0;
            $ins = array(
                'opening_date' => $this->input->post('opening_date'),
                'ac_type' => $ac_type,
                'bank_id' => ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null,
                'cash_category_id' => ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null,
                'amount' => $amount,
                'remarks' => $this->input->post('remarks') ?: null,
                'status' => 'Active',
            );

            $this->db->insert('cb_opening_balance_info', $ins);
            redirect('opening-balance-list');
        }

        if ($this->input->post('mode') == 'Edit') {
            $ac_type = $this->input->post('ac_type');
            $amount = ($this->input->post('amount') !== null && $this->input->post('amount') !== '') ? (float) $this->input->post('amount') : 0;
            $upd = array(
                'opening_date' => $this->input->post('opening_date'),
                'ac_type' => $ac_type,
                'bank_id' => ($ac_type == 'Bank') ? ($this->input->post('bank_id') ?: null) : null,
                'cash_category_id' => ($ac_type == 'Cash') ? ($this->input->post('cash_category_id') ?: null) : null,
                'amount' => $amount,
                'remarks' => $this->input->post('remarks') ?: null,
            );

            $this->db->where('opening_balance_id', $this->input->post('opening_balance_id'));
            $this->db->update('cb_opening_balance_info', $upd);

            redirect('opening-balance-list/' . $this->uri->segment(2, 0));
        }

        $sql = "
            SELECT 
                a.*,
                b.bank_name,
                b.branch,
                cc.category_name AS cash_category_name
            FROM cb_opening_balance_info AS a 
            LEFT JOIN company_bank_info AS b ON b.bank_id = a.bank_id
            LEFT JOIN cash_category AS cc ON cc.cash_category_id = a.cash_category_id
            WHERE a.status != 'Delete'
            ORDER BY a.opening_date DESC, a.opening_balance_id DESC 
        ";

        $query = $this->db->query($sql);

        $data['record_list'] = array();
        foreach ($query->result_array() as $row) {
            $data['record_list'][] = $row;
        }

        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');

        // Active Banks
        $sql_banks = "SELECT bank_id, bank_name, branch FROM company_bank_info WHERE status = 'Active' ORDER BY bank_name ASC";
        $data['bank_list'] = $this->db->query($sql_banks)->result_array();
        $data['bank_opt'] = ['' => 'Select Bank'];
        foreach ($data['bank_list'] as $b) {
            $data['bank_opt'][$b['bank_id']] = $b['bank_name'] . (!empty($b['branch']) ? ' (' . $b['branch'] . ')' : '');
        }

        // Active Cash Categories
        $sql_cash = "SELECT cash_category_id, category_name FROM cash_category WHERE status = 'Active' ORDER BY category_name ASC";
        $data['cash_categories'] = $this->db->query($sql_cash)->result_array();
        $data['cash_category_opt'] = ['' => 'Select Cash Category'];
        foreach ($data['cash_categories'] as $c) {
            $data['cash_category_opt'][$c['cash_category_id']] = $c['category_name'];
        }

        $this->load->view('page/accounts/opening-balance-list', $data);
    }

    public function account_trial_balance()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $data['title'] = 'Trial Balance (Accounts Book)';
        $data['js'] = 'accounts/account-trial-balance.inc';

        // ---------- DATE FILTERS ----------
        $get_from = $this->input->get('srch_from_date');
        $get_to = $this->input->get('srch_to_date');

        if (!empty($get_from) && !empty($get_to)) {
            $data['srch_from_date'] = $srch_from_date = $get_from;
            $data['srch_to_date'] = $srch_to_date = $get_to;
            $this->session->set_userdata('tb_srch_from_date', $srch_from_date);
            $this->session->set_userdata('tb_srch_to_date', $srch_to_date);
        } elseif (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $this->session->set_userdata('tb_srch_from_date', $srch_from_date);
            $this->session->set_userdata('tb_srch_to_date', $srch_to_date);
        } elseif ($this->session->userdata('tb_srch_from_date')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('tb_srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('tb_srch_to_date');
        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-01-01');
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        // ---------- AC TYPE FILTER ----------
        $get_ac = $this->input->get('srch_ac_type');
        if ($get_ac !== null) {
            $data['srch_ac_type'] = $srch_ac_type = $get_ac;
            $this->session->set_userdata('tb_srch_ac_type', $srch_ac_type);
        } elseif (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
            $this->session->set_userdata('tb_srch_ac_type', $srch_ac_type);
        } elseif ($this->session->userdata('tb_srch_ac_type')) {
            $data['srch_ac_type'] = $srch_ac_type = $this->session->userdata('tb_srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        $data['ac_type_opt'] = [
            '' => 'All Accounts (Comprehensive)',
            'Bank' => 'Bank Accounts Only',
            'Cash' => 'Cash in Hand Only'
        ];

        // ---------- VIEW & DISPLAY PREFERENCES ----------
        $data['view_mode'] = $this->input->post('view_mode') ?: ($this->input->get('view_mode') ?: 'detailed');
        $data['col_mode'] = $this->input->post('col_mode') ?: ($this->input->get('col_mode') ?: '6col');
        $data['hide_zero'] = ($this->input->post('hide_zero') !== null) ? $this->input->post('hide_zero') : ($this->input->get('hide_zero') !== null ? $this->input->get('hide_zero') : '0');

        // Build data records using double-entry accounting engine
        $data['record_list'] = $this->_build_trial_balance_records($srch_from_date, $srch_to_date, $srch_ac_type);

        // Check for Excel Export
        $is_excel = ($this->input->post('export_excel') == '1' || $this->input->get('export') == 'excel');
        if ($is_excel) {
            $filename = "Trial_Balance_[" . $srch_from_date . "_to_" . $srch_to_date . "].xls";
            header("Content-Type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header("Pragma: no-cache");
            header("Expires: 0");
            $data['is_excel'] = true;
        }

        $this->load->view('page/accounts/account-trial-balance', $data);
    }

    /**
     * Helper to query a single float value from SQL
     */
    private function _tb_query_float($sql)
    {
        $query = $this->db->query($sql);
        if ($query && $query->num_rows() > 0) {
            $row = $query->row_array();
            return (float) reset($row);
        }
        return 0.0;
    }

    /**
     * Double-Entry Engine: Aggregates Opening Balances, Period Transactions, and Closing Balances
     */
    private function _build_trial_balance_records($from_date, $to_date, $srch_ac_type = '')
    {
        $esc_from = $this->db->escape_str($from_date);
        $esc_to = $this->db->escape_str($to_date);

        $record_list = [];

        // =========================================================================
        // 1. CASH & BANK ACCOUNTS (ASSETS)
        // =========================================================================
        $cb_op = [];
        $cb_op_query = $this->db->query("SELECT ac_type, bank_id, amount, opening_date FROM cb_opening_balance_info WHERE status != 'Delete'");
        if ($cb_op_query) {
            foreach ($cb_op_query->result_array() as $r) {
                $k = ($r['ac_type'] == 'Cash') ? 'cash' : 'bank_' . $r['bank_id'];
                $cb_op[$k] = [
                    'amt' => (float) $r['amount'],
                    'date' => $r['opening_date'],
                    'ac_type' => $r['ac_type'],
                    'bank_id' => $r['bank_id']
                ];
            }
        }

        // 1A. Cash in Hand
        if (empty($srch_ac_type) || $srch_ac_type == 'Cash') {
            $cash_base_op = $cb_op['cash']['amt'] ?? 0.0;

            $cash_prior_in = $this->_tb_query_float("SELECT SUM(amount) FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Cash' AND receipt_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' AND adv_payment_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Cash' AND inward_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Cash' AND entry_date < '$esc_from'");

            $cash_prior_out = $this->_tb_query_float("SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Cash' AND payment_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' AND adv_payment_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Cash' AND outward_date < '$esc_from'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Cash' AND entry_date < '$esc_from'");

            $cash_op_bal = $cash_base_op + $cash_prior_in - $cash_prior_out;

            $cash_period_in = $this->_tb_query_float("SELECT SUM(amount) FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Cash' AND receipt_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Cash' AND inward_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Cash' AND entry_date BETWEEN '$esc_from' AND '$esc_to'");

            $cash_period_out = $this->_tb_query_float("SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Cash' AND payment_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Cash' AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Cash' AND outward_date BETWEEN '$esc_from' AND '$esc_to'")
                + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Cash' AND entry_date BETWEEN '$esc_from' AND '$esc_to'");

            $cash_cl_bal = $cash_op_bal + $cash_period_in - $cash_period_out;

            $record_list[] = [
                'account_category' => 'ASSETS',
                'account_head_name' => 'Cash & Bank Accounts',
                'sub_account_head_name' => 'Cash-in-Hand',
                'nature_type' => 'Asset',
                'opening_debit' => ($cash_op_bal >= 0) ? $cash_op_bal : 0.0,
                'opening_credit' => ($cash_op_bal < 0) ? -$cash_op_bal : 0.0,
                'period_debit' => $cash_period_in,
                'period_credit' => $cash_period_out,
                'closing_debit' => ($cash_cl_bal >= 0) ? $cash_cl_bal : 0.0,
                'closing_credit' => ($cash_cl_bal < 0) ? -$cash_cl_bal : 0.0,
                'drilldown_url' => site_url('cash_ledger?srch_ac_type=Cash&srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
                'account_head_id' => 0,
                'sub_account_head_id' => 0
            ];
        }

        // 1B. Bank Accounts
        if (empty($srch_ac_type) || $srch_ac_type == 'Bank') {
            $banks = $this->db->query("SELECT bank_id, bank_name, account_name, account_number FROM company_bank_info WHERE status = 'Active'")->result_array();
            foreach ($banks as $b) {
                $b_id = (int) $b['bank_id'];
                $key = 'bank_' . $b_id;
                $b_base_op = $cb_op[$key]['amt'] ?? 0.0;

                $b_prior_in = $this->_tb_query_float("SELECT SUM(amount) FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Bank' AND bank_id = $b_id AND receipt_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $b_id AND adv_payment_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $b_id AND inward_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Bank' AND to_bank_id = $b_id AND entry_date < '$esc_from'");

                $b_prior_out = $this->_tb_query_float("SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Bank' AND bank_id = $b_id AND payment_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $b_id AND adv_payment_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $b_id AND outward_date < '$esc_from'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Bank' AND from_bank_id = $b_id AND entry_date < '$esc_from'");

                $b_op_bal = $b_base_op + $b_prior_in - $b_prior_out;

                $b_period_in = $this->_tb_query_float("SELECT SUM(amount) FROM tender_receipt_info WHERE status = 'Active' AND receipt_mode = 'Bank' AND bank_id = $b_id AND receipt_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM customer_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $b_id AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_inward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $b_id AND inward_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND to_ac_type = 'Bank' AND to_bank_id = $b_id AND entry_date BETWEEN '$esc_from' AND '$esc_to'");

                $b_period_out = $this->_tb_query_float("SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_mode = 'Bank' AND bank_id = $b_id AND payment_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND ac_type_opt = 'Bank' AND bank_id = $b_id AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_cash_outward_info WHERE status = 'Active' AND ac_type = 'Bank' AND bank_id = $b_id AND outward_date BETWEEN '$esc_from' AND '$esc_to'")
                    + $this->_tb_query_float("SELECT SUM(amount) FROM cb_contra_entry_info WHERE status = 'Active' AND from_ac_type = 'Bank' AND from_bank_id = $b_id AND entry_date BETWEEN '$esc_from' AND '$esc_to'");

                $b_cl_bal = $b_op_bal + $b_period_in - $b_period_out;

                $bank_title = trim($b['bank_name']);
                if (!empty($b['account_number'])) {
                    $bank_title .= ' (' . trim($b['account_number']) . ')';
                }

                $record_list[] = [
                    'account_category' => 'ASSETS',
                    'account_head_name' => 'Cash & Bank Accounts',
                    'sub_account_head_name' => $bank_title,
                    'nature_type' => 'Asset',
                    'opening_debit' => ($b_op_bal >= 0) ? $b_op_bal : 0.0,
                    'opening_credit' => ($b_op_bal < 0) ? -$b_op_bal : 0.0,
                    'period_debit' => $b_period_in,
                    'period_credit' => $b_period_out,
                    'closing_debit' => ($b_cl_bal >= 0) ? $b_cl_bal : 0.0,
                    'closing_credit' => ($b_cl_bal < 0) ? -$b_cl_bal : 0.0,
                    'drilldown_url' => site_url('cash_ledger?srch_ac_type=Bank&srch_bank_id=' . $b_id . '&srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
                    'account_head_id' => 0,
                    'sub_account_head_id' => 0
                ];
            }
        }

        // If Cash or Bank filter is applied, return only Cash & Bank records
        if (!empty($srch_ac_type)) {
            return $record_list;
        }

        // =========================================================================
        // 2. SUNDRY DEBTORS (TRADE RECEIVABLES - ASSET)
        // =========================================================================
        $deb_base_op = $this->_tb_query_float("
            SELECT SUM(CASE WHEN balance_type = 'DR' THEN opening_amount ELSE -opening_amount END) 
            FROM customer_opening_balance_info c 
            JOIN customer_info ci ON ci.customer_id = c.customer_id 
            WHERE ci.status = 'Active'
        ");

        $deb_prior_inv = $this->_tb_query_float("
            SELECT SUM(total_amount) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date < '$esc_from'
        ");

        $deb_prior_rec = $this->_tb_query_float("
            SELECT SUM(amount) 
            FROM tender_receipt_info 
            WHERE status = 'Active' AND receipt_date < '$esc_from'
        ") + $this->_tb_query_float("
            SELECT SUM(adv_payment_amt) 
            FROM customer_advance_payment_info 
            WHERE status = 'Active' AND adv_payment_date < '$esc_from'
        ");

        $deb_op_bal = $deb_base_op + $deb_prior_inv - $deb_prior_rec;

        $deb_period_dr = $this->_tb_query_float("
            SELECT SUM(total_amount) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
        ");

        $deb_period_cr = $this->_tb_query_float("
            SELECT SUM(amount) 
            FROM tender_receipt_info 
            WHERE status = 'Active' AND receipt_date BETWEEN '$esc_from' AND '$esc_to'
        ") + $this->_tb_query_float("
            SELECT SUM(adv_payment_amt) 
            FROM customer_advance_payment_info 
            WHERE status = 'Active' AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'
        ");

        $deb_cl_bal = $deb_op_bal + $deb_period_dr - $deb_period_cr;

        $record_list[] = [
            'account_category' => 'ASSETS',
            'account_head_name' => 'Sundry Debtors',
            'sub_account_head_name' => 'Trade Receivables (Customers)',
            'nature_type' => 'Asset',
            'opening_debit' => ($deb_op_bal >= 0) ? $deb_op_bal : 0.0,
            'opening_credit' => ($deb_op_bal < 0) ? -$deb_op_bal : 0.0,
            'period_debit' => $deb_period_dr,
            'period_credit' => $deb_period_cr,
            'closing_debit' => ($deb_cl_bal >= 0) ? $deb_cl_bal : 0.0,
            'closing_credit' => ($deb_cl_bal < 0) ? -$deb_cl_bal : 0.0,
            'drilldown_url' => site_url('customer-balance-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // =========================================================================
        // 3. SUNDRY CREDITORS (TRADE PAYABLES - LIABILITY)
        // =========================================================================
        $cred_base_op = $this->_tb_query_float("
            SELECT SUM(CASE WHEN balance_type = 'CR' THEN opening_amount ELSE -opening_amount END) 
            FROM vendor_opening_balance_info v 
            JOIN vendor_info vi ON vi.vendor_id = v.vendor_id 
            WHERE vi.status = 'Active'
        ");

        $cred_prior_bills = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_amount_inc_addl, total_amount)) FROM (
                SELECT total_amount_inc_addl, total_amount FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
                UNION ALL
                SELECT total_amount_inc_addl, total_amount FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
            ) as t
        ")
        + $this->_tb_query_float("SELECT SUM(tot_amt_with_tax) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'")
        + $this->_tb_query_float("SELECT SUM(g_total) FROM dp_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'")
        + $this->_tb_query_float("SELECT SUM(bill_amount + vat_amt) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date < '$esc_from'");

        $cred_prior_pmts = $this->_tb_query_float("
            SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_date < '$esc_from'
        ") + $this->_tb_query_float("
            SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND adv_payment_date < '$esc_from'
        ");

        $cred_op_bal = $cred_base_op + $cred_prior_bills - $cred_prior_pmts;

        $cred_period_cr = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_amount_inc_addl, total_amount)) FROM (
                SELECT total_amount_inc_addl, total_amount FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
                UNION ALL
                SELECT total_amount_inc_addl, total_amount FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
            ) as t
        ")
        + $this->_tb_query_float("SELECT SUM(tot_amt_with_tax) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'")
        + $this->_tb_query_float("SELECT SUM(g_total) FROM dp_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'")
        + $this->_tb_query_float("SELECT SUM(bill_amount + vat_amt) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'");

        $cred_period_dr = $this->_tb_query_float("
            SELECT SUM(amount) FROM vendor_payment_info WHERE status = 'Active' AND payment_date BETWEEN '$esc_from' AND '$esc_to'
        ") + $this->_tb_query_float("
            SELECT SUM(adv_payment_amt) FROM vendor_advance_payment_info WHERE status = 'Active' AND adv_payment_date BETWEEN '$esc_from' AND '$esc_to'
        ");

        $cred_cl_bal = $cred_op_bal + $cred_period_cr - $cred_period_dr;

        $record_list[] = [
            'account_category' => 'LIABILITIES',
            'account_head_name' => 'Sundry Creditors',
            'sub_account_head_name' => 'Trade Payables (Vendors & Service Providers)',
            'nature_type' => 'Liability',
            'opening_debit' => ($cred_op_bal < 0) ? -$cred_op_bal : 0.0,
            'opening_credit' => ($cred_op_bal >= 0) ? $cred_op_bal : 0.0,
            'period_debit' => $cred_period_dr,
            'period_credit' => $cred_period_cr,
            'closing_debit' => ($cred_cl_bal < 0) ? -$cred_cl_bal : 0.0,
            'closing_credit' => ($cred_cl_bal >= 0) ? $cred_cl_bal : 0.0,
            'drilldown_url' => site_url('vendor-balance-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // =========================================================================
        // 4. DUTIES & TAXES (VAT - OUTPUT & INPUT)
        // =========================================================================
        // Output VAT (Liability)
        $vat_out_prior = $this->_tb_query_float("
            SELECT SUM(tax_amount) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date < '$esc_from'
        ");

        $vat_out_pr = $this->_tb_query_float("
            SELECT SUM(tax_amount) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
        ");

        $vat_out_cl = $vat_out_prior + $vat_out_pr;

        $record_list[] = [
            'account_category' => 'LIABILITIES',
            'account_head_name' => 'Duties & Taxes',
            'sub_account_head_name' => 'Output VAT (Sales Invoices)',
            'nature_type' => 'Liability',
            'opening_debit' => 0.0,
            'opening_credit' => $vat_out_prior,
            'period_debit' => 0.0,
            'period_credit' => $vat_out_pr,
            'closing_debit' => 0.0,
            'closing_credit' => $vat_out_cl,
            'drilldown_url' => site_url('sales-nbr-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // Input VAT (Asset)
        $vat_in_prior = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_tax_amount_inc_addl, tax_amount, 0)) FROM (
                SELECT total_tax_amount_inc_addl, tax_amount FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
                UNION ALL
                SELECT total_tax_amount_inc_addl, tax_amount FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
            ) as t
        ")
        + $this->_tb_query_float("SELECT SUM(vat_amt) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'")
        + $this->_tb_query_float("SELECT SUM(custom_vat_amt + dp_vat_amt) FROM dp_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'")
        + $this->_tb_query_float("SELECT SUM(vat_amt) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date < '$esc_from'");

        $vat_in_pr = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_tax_amount_inc_addl, tax_amount, 0)) FROM (
                SELECT total_tax_amount_inc_addl, tax_amount FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
                UNION ALL
                SELECT total_tax_amount_inc_addl, tax_amount FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
            ) as t
        ")
        + $this->_tb_query_float("SELECT SUM(vat_amt) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'")
        + $this->_tb_query_float("SELECT SUM(custom_vat_amt + dp_vat_amt) FROM dp_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'")
        + $this->_tb_query_float("SELECT SUM(vat_amt) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'");

        $vat_in_cl = $vat_in_prior + $vat_in_pr;

        $record_list[] = [
            'account_category' => 'ASSETS',
            'account_head_name' => 'Duties & Taxes',
            'sub_account_head_name' => 'Input VAT (Recoverable on Purchases/Bills)',
            'nature_type' => 'Asset',
            'opening_debit' => $vat_in_prior,
            'opening_credit' => 0.0,
            'period_debit' => $vat_in_pr,
            'period_credit' => 0.0,
            'closing_debit' => $vat_in_cl,
            'closing_credit' => 0.0,
            'drilldown_url' => site_url('purchase-nbr-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // =========================================================================
        // 5. SALES TURNOVER & REVENUE (INCOME)
        // =========================================================================
        $sales_prior = $this->_tb_query_float("
            SELECT SUM(total_amount - IFNULL(tax_amount, 0)) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date < '$esc_from'
        ");

        $sales_pr = $this->_tb_query_float("
            SELECT SUM(total_amount - IFNULL(tax_amount, 0)) 
            FROM tender_enq_invoice_info 
            WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
        ");

        $sales_cl = $sales_prior + $sales_pr;

        $record_list[] = [
            'account_category' => 'REVENUE',
            'account_head_name' => 'Sales Accounts',
            'sub_account_head_name' => 'Sales Turnover (Taxable Turnover)',
            'nature_type' => 'Income',
            'opening_debit' => 0.0,
            'opening_credit' => $sales_prior,
            'period_debit' => 0.0,
            'period_credit' => $sales_pr,
            'closing_debit' => 0.0,
            'closing_credit' => $sales_cl,
            'drilldown_url' => site_url('sales-nbr-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // =========================================================================
        // 6. PURCHASES & COGS (DIRECT EXPENSES)
        // =========================================================================
        // Vendor Purchases (excl tax)
        $purch_prior = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_amount_wo_tax_inc_addl, total_amount_wo_tax, 0)) FROM (
                SELECT total_amount_wo_tax_inc_addl, total_amount_wo_tax FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
                UNION ALL
                SELECT total_amount_wo_tax_inc_addl, total_amount_wo_tax FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date < '$esc_from'
            ) as t
        ");

        $purch_pr = $this->_tb_query_float("
            SELECT SUM(COALESCE(total_amount_wo_tax_inc_addl, total_amount_wo_tax, 0)) FROM (
                SELECT total_amount_wo_tax_inc_addl, total_amount_wo_tax FROM vendor_purchase_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
                UNION ALL
                SELECT total_amount_wo_tax_inc_addl, total_amount_wo_tax FROM vendor_purchase_multiple_invoice_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'
            ) as t
        ");

        $purch_cl = $purch_prior + $purch_pr;

        $record_list[] = [
            'account_category' => 'EXPENSES',
            'account_head_name' => 'Purchases & Direct Costs',
            'sub_account_head_name' => 'Vendor Purchases (Goods)',
            'nature_type' => 'Expense',
            'opening_debit' => $purch_prior,
            'opening_credit' => 0.0,
            'period_debit' => $purch_pr,
            'period_credit' => 0.0,
            'closing_debit' => $purch_cl,
            'closing_credit' => 0.0,
            'drilldown_url' => site_url('purchase-nbr-report?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // Local Purchases (excl tax)
        $loc_prior = $this->_tb_query_float("SELECT SUM(tot_amt_wo_tax) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'");
        $loc_pr = $this->_tb_query_float("SELECT SUM(tot_amt_wo_tax) FROM local_purchase_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'");
        $loc_cl = $loc_prior + $loc_pr;

        $record_list[] = [
            'account_category' => 'EXPENSES',
            'account_head_name' => 'Purchases & Direct Costs',
            'sub_account_head_name' => 'Local Purchase Bills',
            'nature_type' => 'Expense',
            'opening_debit' => $loc_prior,
            'opening_credit' => 0.0,
            'period_debit' => $loc_pr,
            'period_credit' => 0.0,
            'closing_debit' => $loc_cl,
            'closing_credit' => 0.0,
            'drilldown_url' => site_url('local-purchase-bill-list?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // Delivery Partner (DP) & Clearing Charges
        $dp_prior = $this->_tb_query_float("SELECT SUM(dp_charges + custom_duty + custom_stamp_fee) FROM dp_bill_info WHERE status = 'Active' AND invoice_date < '$esc_from'");
        $dp_pr = $this->_tb_query_float("SELECT SUM(dp_charges + custom_duty + custom_stamp_fee) FROM dp_bill_info WHERE status = 'Active' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'");
        $dp_cl = $dp_prior + $dp_pr;

        $record_list[] = [
            'account_category' => 'EXPENSES',
            'account_head_name' => 'Purchases & Direct Costs',
            'sub_account_head_name' => 'Delivery Partner (DP) & Clearing Charges',
            'nature_type' => 'Expense',
            'opening_debit' => $dp_prior,
            'opening_credit' => 0.0,
            'period_debit' => $dp_pr,
            'period_credit' => 0.0,
            'closing_debit' => $dp_cl,
            'closing_credit' => 0.0,
            'drilldown_url' => site_url('dp-bill-list?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // Customs Clearing Agent Charges (Accountable)
        $cust_prior = $this->_tb_query_float("SELECT SUM(bill_amount) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date < '$esc_from'");
        $cust_pr = $this->_tb_query_float("SELECT SUM(bill_amount) FROM customs_bill_info WHERE status = 'Active' AND ac_type_opt = 'Accountable' AND invoice_date BETWEEN '$esc_from' AND '$esc_to'");
        $cust_cl = $cust_prior + $cust_pr;

        $record_list[] = [
            'account_category' => 'EXPENSES',
            'account_head_name' => 'Purchases & Direct Costs',
            'sub_account_head_name' => 'Customs Clearing Agent Charges',
            'nature_type' => 'Expense',
            'opening_debit' => $cust_prior,
            'opening_credit' => 0.0,
            'period_debit' => $cust_pr,
            'period_credit' => 0.0,
            'closing_debit' => $cust_cl,
            'closing_credit' => 0.0,
            'drilldown_url' => site_url('customs-bill-list?srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
            'account_head_id' => 0,
            'sub_account_head_id' => 0
        ];

        // =========================================================================
        // 7. OPERATING EXPENSES, LOANS & ASSETS (from cb_cash_outward / inward)
        // =========================================================================
        $sql_heads = "
            SELECT 
                k.account_head_id,
                k.sub_account_head_id,
                h.account_head_name,
                h.nature_type,
                COALESCE(s.sub_account_head_name, '[General]') AS sub_account_head_name,
                COALESCE(op_out.amt, 0) AS op_outward,
                COALESCE(pr_out.amt, 0) AS pr_outward,
                COALESCE(op_in.amt, 0) AS op_inward,
                COALESCE(pr_in.amt, 0) AS pr_inward
            FROM (
                SELECT DISTINCT account_head_id, sub_account_head_id FROM cb_cash_outward_info WHERE status = 'Active'
                UNION
                SELECT DISTINCT account_head_id, sub_account_head_id FROM cb_cash_inward_info WHERE status = 'Active'
            ) k
            JOIN cb_account_head_info h ON h.account_head_id = k.account_head_id
            LEFT JOIN cb_sub_account_head_info s ON s.sub_account_head_id = k.sub_account_head_id
            LEFT JOIN (
                SELECT account_head_id, sub_account_head_id, SUM(amount) AS amt 
                FROM cb_cash_outward_info 
                WHERE status = 'Active' AND outward_date < '$esc_from'
                GROUP BY account_head_id, sub_account_head_id
            ) op_out ON op_out.account_head_id = k.account_head_id AND op_out.sub_account_head_id = k.sub_account_head_id
            LEFT JOIN (
                SELECT account_head_id, sub_account_head_id, SUM(amount) AS amt 
                FROM cb_cash_outward_info 
                WHERE status = 'Active' AND outward_date BETWEEN '$esc_from' AND '$esc_to'
                GROUP BY account_head_id, sub_account_head_id
            ) pr_out ON pr_out.account_head_id = k.account_head_id AND pr_out.sub_account_head_id = k.sub_account_head_id
            LEFT JOIN (
                SELECT account_head_id, sub_account_head_id, SUM(amount) AS amt 
                FROM cb_cash_inward_info 
                WHERE status = 'Active' AND inward_date < '$esc_from'
                GROUP BY account_head_id, sub_account_head_id
            ) op_in ON op_in.account_head_id = k.account_head_id AND op_in.sub_account_head_id = k.sub_account_head_id
            LEFT JOIN (
                SELECT account_head_id, sub_account_head_id, SUM(amount) AS amt 
                FROM cb_cash_inward_info 
                WHERE status = 'Active' AND inward_date BETWEEN '$esc_from' AND '$esc_to'
                GROUP BY account_head_id, sub_account_head_id
            ) pr_in ON pr_in.account_head_id = k.account_head_id AND pr_in.sub_account_head_id = k.sub_account_head_id
            WHERE h.status = 'Active'
            ORDER BY h.nature_type, h.account_head_name, sub_account_head_name
        ";

        $res_heads = $this->db->query($sql_heads);
        if ($res_heads) {
            foreach ($res_heads->result_array() as $h) {
                $nat = $h['nature_type'];
                $op_out = (float) $h['op_outward'];
                $pr_out = (float) $h['pr_outward'];
                $op_in = (float) $h['op_inward'];
                $pr_in = (float) $h['pr_inward'];

                if ($op_out == 0 && $pr_out == 0 && $op_in == 0 && $pr_in == 0) {
                    continue;
                }

                $cat = 'EXPENSES';
                if ($nat == 'Asset') {
                    $cat = 'ASSETS';
                } elseif ($nat == 'Liability') {
                    $cat = 'LIABILITIES';
                } elseif ($nat == 'Income') {
                    $cat = 'REVENUE';
                }

                if ($nat == 'Asset' || $nat == 'Expense') {
                    $net_op = $op_out - $op_in;
                    $op_dr = ($net_op >= 0) ? $net_op : 0.0;
                    $op_cr = ($net_op < 0) ? -$net_op : 0.0;
                    $pr_dr = $pr_out;
                    $pr_cr = $pr_in;
                    $net_cl = ($op_out + $pr_out) - ($op_in + $pr_in);
                    $cl_dr = ($net_cl >= 0) ? $net_cl : 0.0;
                    $cl_cr = ($net_cl < 0) ? -$net_cl : 0.0;
                } else {
                    $net_op = $op_in - $op_out;
                    $op_cr = ($net_op >= 0) ? $net_op : 0.0;
                    $op_dr = ($net_op < 0) ? -$net_op : 0.0;
                    $pr_dr = $pr_out;
                    $pr_cr = $pr_in;
                    $net_cl = ($op_in + $pr_in) - ($op_out + $pr_out);
                    $cl_cr = ($net_cl >= 0) ? $net_cl : 0.0;
                    $cl_dr = ($net_cl < 0) ? -$net_cl : 0.0;
                }

                $record_list[] = [
                    'account_category' => $cat,
                    'account_head_name' => $h['account_head_name'],
                    'sub_account_head_name' => $h['sub_account_head_name'],
                    'nature_type' => $nat,
                    'opening_debit' => $op_dr,
                    'opening_credit' => $op_cr,
                    'period_debit' => $pr_dr,
                    'period_credit' => $pr_cr,
                    'closing_debit' => $cl_dr,
                    'closing_credit' => $cl_cr,
                    'drilldown_url' => site_url('cash-out-statement?srch_account_head_id=' . $h['account_head_id'] . '&srch_sub_account_head_id=' . $h['sub_account_head_id'] . '&srch_from_date=' . $from_date . '&srch_to_date=' . $to_date),
                    'account_head_id' => $h['account_head_id'],
                    'sub_account_head_id' => $h['sub_account_head_id']
                ];
            }
        }

        // =========================================================================
        // 8. BALANCING LINE: Retained Earnings / Opening Equity Reserve
        // =========================================================================
        $tot_op_dr = 0.0; $tot_op_cr = 0.0;
        $tot_pr_dr = 0.0; $tot_pr_cr = 0.0;

        foreach ($record_list as $r) {
            $tot_op_dr += $r['opening_debit'];
            $tot_op_cr += $r['opening_credit'];
            $tot_pr_dr += $r['period_debit'];
            $tot_pr_cr += $r['period_credit'];
        }

        $op_diff = $tot_op_dr - $tot_op_cr;

        // Opening Equity Reserve balances Total Opening Dr and Total Opening Cr
        if (abs($op_diff) > 0.0001) {
            $record_list[] = [
                'account_category' => 'EQUITY & RESERVES',
                'account_head_name' => 'Capital & Reserves',
                'sub_account_head_name' => 'Historical Retained Earnings / Opening Equity Reserve',
                'nature_type' => 'Equity',
                'opening_debit' => ($op_diff < 0) ? -$op_diff : 0.0,
                'opening_credit' => ($op_diff > 0) ? $op_diff : 0.0,
                'period_debit' => 0.0,
                'period_credit' => 0.0,
                'closing_debit' => ($op_diff < 0) ? -$op_diff : 0.0,
                'closing_credit' => ($op_diff > 0) ? $op_diff : 0.0,
                'drilldown_url' => '',
                'account_head_id' => 0,
                'sub_account_head_id' => 0
            ];
        }

        // If fractional fils period rounding exists (e.g. <= 1 BHD across 2M BHD due to decimal rounding in bills),
        // provide a clean Rounding Adjustment line so Closing Dr strictly equals Closing Cr.
        $pr_diff = $tot_pr_dr - $tot_pr_cr;
        if (abs($pr_diff) > 0.0001 && abs($pr_diff) <= 1.000) {
            $record_list[] = [
                'account_category' => 'EQUITY & RESERVES',
                'account_head_name' => 'Capital & Reserves',
                'sub_account_head_name' => 'Period Rounding & Fractional Reconciliation',
                'nature_type' => 'Equity',
                'opening_debit' => 0.0,
                'opening_credit' => 0.0,
                'period_debit' => ($pr_diff < 0) ? -$pr_diff : 0.0,
                'period_credit' => ($pr_diff > 0) ? $pr_diff : 0.0,
                'closing_debit' => ($pr_diff < 0) ? -$pr_diff : 0.0,
                'closing_credit' => ($pr_diff > 0) ? $pr_diff : 0.0,
                'drilldown_url' => '',
                'account_head_id' => 0,
                'sub_account_head_id' => 0
            ];
        }

        return $record_list;
    }

    public function tds_report()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();


        if ($this->input->post('mode') == 'Update TDS') {
            /*
            echo "<pre>";
            print_r($_POST);
            echo "</pre>"; 
            */

            $cash_outward_id = $this->input->post('cash_outward_id');
            $tds_prt = $this->input->post('tds_prt');
            $tds_amt = $this->input->post('tds_amt');
            $tds_updt_by = $this->input->post('tds_updt_by');

            foreach ($cash_outward_id as $key => $co_id) {
                if (!empty($tds_prt[$co_id])) {
                    $upd = array(

                        'tds_prt' => $tds_prt[$co_id],
                        'tds_amt' => $tds_amt[$co_id],
                        'tds_updt_by' => $tds_updt_by,
                        'updated_by' => $this->session->userdata('cr_user_id'),
                        'updated_datetime' => date('Y-m-d H:i:s')
                    );

                    $this->db->where('cash_outward_id', $co_id);
                    $this->db->update('cb_cash_outward_info', $upd);
                }
            }

            redirect('tds-report');
        }

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/tds-report.inc';


        $data['min_date'] = $data['max_date'] = '';





        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $this->session->set_userdata('srch_from_date', $this->input->post('srch_from_date'));
            $this->session->set_userdata('srch_to_date', $this->input->post('srch_to_date'));
        } elseif ($this->session->userdata('srch_from_date')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('srch_to_date');
        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m-01');
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
            $this->session->set_userdata('srch_ac_type', $this->input->post('srch_ac_type'));
        } elseif ($this->session->userdata('srch_ac_type')) {
            $data['srch_ac_type'] = $srch_ac_type = $this->session->userdata('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
            $this->session->set_userdata('srch_account_head_id', $this->input->post('srch_account_head_id'));
        } elseif ($this->session->userdata('srch_account_head_id')) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->session->userdata('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }
        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
            $this->session->set_userdata('srch_sub_account_head_id', $this->input->post('srch_sub_account_head_id'));
        } elseif ($this->session->userdata('srch_sub_account_head_id')) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->session->userdata('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_outward_for'])) {
            $data['srch_outward_for'] = $srch_outward_for = $this->input->post('srch_outward_for');
            $this->session->set_userdata('srch_outward_for', $this->input->post('srch_outward_for'));
        } elseif ($this->session->userdata('srch_outward_for')) {
            $data['srch_outward_for'] = $srch_outward_for = $this->session->userdata('srch_outward_for');
        } else {
            $data['srch_outward_for'] = $srch_outward_for = '';
        }




        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Outward'
                and a.ac_table = '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['outward_for_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_outward_for)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_outward_for . "'";
        } else {
            $where .= " and 1=1 ";
        }





        $sql = "
            select 
            a.cash_outward_id,
            a.outward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            a.bill_photo,
            e.sub_account_headlvl3_name as outward_for ,
            a.tds_amt,
            a.tds_prt,
            a.tds_updt_by
            from cb_cash_outward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            where a.`status` = 'Active'
            and b.ac_table = '1'
            and c.ac_table = '1'
            and a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.outward_date , a.cash_outward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {

            $sql = "
                select 
                a.sub_account_head_id,
                a.sub_account_head_name
                from cb_sub_account_head_info as a
                where a.`status` = 'Active'
                and a.`type` = 'Outward'
                and a.ac_table = '1'
                and a.account_head_id = '" . $srch_account_head_id . "'
                order by a.sub_account_head_name asc                 
        ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }


            if (!empty($srch_sub_account_head_id)) {
                $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Outward'
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

                $query = $this->db->query($sql);

                foreach ($query->result_array() as $row) {
                    $data['outward_for_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
                }

            }

        }

        $data['tds_prt_opt'] = array(
            '' => 'Select',
            '0.5' => '0.5',
            '1.00' => '1.00',
            '2.00' => '2.00',
            '3.00' => '3.00',
            '4.00' => '4.00',
            '5.00' => '5.00',
            '6.00' => '6.00',
            '7.00' => '7.00',
            '8.00' => '8.00',
            '9.00' => '9.00',
            '10.00' => '10.00',
        );

        $this->load->view('page/accounts/tds-report', $data);
    }


    public function bills_report()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();


        if ($this->input->post('mode') == 'Update Bills Verification') {
            /*
            echo "<pre>";
            print_r($_POST);
            echo "</pre>"; 
            */

            $upd = array(
                'bill_status' => $this->input->post('bill_status'),
                'bill_remarks' => $this->input->post('bill_remarks'),
                // 'updated_by' => $this->session->userdata('cr_user_id'),                          
                // 'updated_datetime' => date('Y-m-d H:i:s')              
            );

            $this->db->where('cash_outward_id', $this->input->post('cash_outward_id'));
            $this->db->update('cb_cash_outward_info', $upd);

            redirect('bills-report');
        }

        /*if($this->session->userdata('m_is_admin') != USER_ADMIN) 
        {
            echo "<h3 style='color:red;'>Permission Denied</h3>"; exit;
        }  */

        $data['js'] = 'accounts/bills-report.inc';

        $data['min_date'] = $data['max_date'] = '';




        if (isset($_POST['srch_from_date'])) {
            $data['srch_from_date'] = $srch_from_date = $this->input->post('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->input->post('srch_to_date');
            $this->session->set_userdata('srch_from_date', $this->input->post('srch_from_date'));
            $this->session->set_userdata('srch_to_date', $this->input->post('srch_to_date'));
        } elseif ($this->session->userdata('srch_from_date')) {
            $data['srch_from_date'] = $srch_from_date = $this->session->userdata('srch_from_date');
            $data['srch_to_date'] = $srch_to_date = $this->session->userdata('srch_to_date');
        } else {
            $data['srch_from_date'] = $srch_from_date = date('Y-m-01');
            $data['srch_to_date'] = $srch_to_date = date('Y-m-d');
        }

        if (isset($_POST['srch_ac_type'])) {
            $data['srch_ac_type'] = $srch_ac_type = $this->input->post('srch_ac_type');
            $this->session->set_userdata('srch_ac_type', $this->input->post('srch_ac_type'));
        } elseif ($this->session->userdata('srch_ac_type')) {
            $data['srch_ac_type'] = $srch_ac_type = $this->session->userdata('srch_ac_type');
        } else {
            $data['srch_ac_type'] = $srch_ac_type = '';
        }

        if (isset($_POST['srch_account_head_id'])) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->input->post('srch_account_head_id');
            $this->session->set_userdata('srch_account_head_id', $this->input->post('srch_account_head_id'));
        } elseif ($this->session->userdata('srch_account_head_id')) {
            $data['srch_account_head_id'] = $srch_account_head_id = $this->session->userdata('srch_account_head_id');
        } else {
            $data['srch_account_head_id'] = $srch_account_head_id = '';
        }
        if (isset($_POST['srch_sub_account_head_id'])) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->input->post('srch_sub_account_head_id');
            $this->session->set_userdata('srch_sub_account_head_id', $this->input->post('srch_sub_account_head_id'));
        } elseif ($this->session->userdata('srch_sub_account_head_id')) {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = $this->session->userdata('srch_sub_account_head_id');
        } else {
            $data['srch_sub_account_head_id'] = $srch_sub_account_head_id = '';
        }

        if (isset($_POST['srch_outward_for'])) {
            $data['srch_outward_for'] = $srch_outward_for = $this->input->post('srch_outward_for');
            $this->session->set_userdata('srch_outward_for', $this->input->post('srch_outward_for'));
        } elseif ($this->session->userdata('srch_outward_for')) {
            $data['srch_outward_for'] = $srch_outward_for = $this->session->userdata('srch_outward_for');
        } else {
            $data['srch_outward_for'] = $srch_outward_for = '';
        }




        $sql = "
                select 
                a.account_head_id,                
                a.account_head_name             
                from cb_account_head_info as a  
                where a.status = 'Active' 
                and a.type = 'Outward'
                and a.ac_table = '1'
                order by a.account_head_name asc                 
        ";

        $query = $this->db->query($sql);

        $data['account_head_opt'] = array();
        $data['sub_account_head_opt'] = array();
        $data['outward_for_opt'] = array();

        foreach ($query->result_array() as $row) {
            $data['account_head_opt'][$row['account_head_id']] = $row['account_head_name'];
        }


        $data['ac_type_opt'] = array('Bank' => 'Bank', 'Cash' => 'Cash');


        $data['record_list'] = array();

        $where = "";

        if (!empty($srch_account_head_id)) {
            $where .= " and a.account_head_id = '" . $srch_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_sub_account_head_id)) {
            $where .= " and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_ac_type)) {
            $where .= " and a.ac_type = '" . $srch_ac_type . "'";
        } else {
            $where .= " and 1=1 ";
        }

        if (!empty($srch_outward_for)) {
            $where .= " and a.sub_account_headlvl3_id = '" . $srch_outward_for . "'";
        } else {
            $where .= " and 1=1 ";
        }





        $sql = "
            select 
            a.cash_outward_id,
            a.outward_date,
            a.ac_type,
            concat(d.prefix , a.vno) as vno,
            b.account_head_name as account_head,
            c.sub_account_head_name as sub_account_head,
            a.amount,
            a.remarks,
            a.bill_photo,
            e.sub_account_headlvl3_name as outward_for ,
            a.bill_status,
            a.bill_remarks 
            from cb_cash_outward_info as a
            left join cb_account_head_info as b on b.account_head_id = a.account_head_id
            left join cb_sub_account_head_info as c on c.sub_account_head_id = a.sub_account_head_id
            left join cb_voucher_type_info as d on d.voucher_type_id  = a.voucher_type_id
            left join cb_sub_account_head_lvl3_info as e on e.sub_account_headlvl3_id  = a.sub_account_headlvl3_id
            where a.`status` = 'Active'
            and b.ac_table = '1'
            and c.ac_table = '1'
            and a.bill_photo != ''
            and a.outward_date between '" . $srch_from_date . "' and  '" . $srch_to_date . "' 
            $where
            order by a.outward_date , a.cash_outward_id asc  
            ";




        $query = $this->db->query($sql);



        foreach ($query->result_array() as $row) {

            $data['record_list'][$row['ac_type']][] = $row;

        }

        if (!empty($srch_account_head_id)) {

            $sql = "
                select 
                a.sub_account_head_id,
                a.sub_account_head_name
                from cb_sub_account_head_info as a
                where a.`status` = 'Active'
                and a.`type` = 'Outward'
                and a.ac_table = '1'
                and a.account_head_id = '" . $srch_account_head_id . "'
                order by a.sub_account_head_name asc                 
        ";

            $query = $this->db->query($sql);

            foreach ($query->result_array() as $row) {
                $data['sub_account_head_opt'][$row['sub_account_head_id']] = $row['sub_account_head_name'];
            }


            if (!empty($srch_sub_account_head_id)) {
                $sql = "
                    select 
                    a.sub_account_headlvl3_id,
                    a.sub_account_headlvl3_name
                    from cb_sub_account_head_lvl3_info as a
                    where a.`status` = 'Active'
                    and a.`type` = 'Outward'
                    and a.sub_account_head_id = '" . $srch_sub_account_head_id . "'
                    order by a.sub_account_headlvl3_name asc                 
            ";

                $query = $this->db->query($sql);

                foreach ($query->result_array() as $row) {
                    $data['outward_for_opt'][$row['sub_account_headlvl3_id']] = $row['sub_account_headlvl3_name'];
                }

            }

        }

        $data['tds_prt_opt'] = array(
            '' => 'Select',
            '0.5' => '0.5',
            '1.00' => '1.00',
            '2.00' => '2.00',
            '3.00' => '3.00',
            '4.00' => '4.00',
            '5.00' => '5.00',
            '6.00' => '6.00',
            '7.00' => '7.00',
            '8.00' => '8.00',
            '9.00' => '9.00',
            '10.00' => '10.00',
        );

        $this->load->view('page/accounts/bills-report', $data);
    }

    public function company_bank_list($page = 1)
    {
        // Check if user is logged in
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        // Check user permissions
        if (!authorize_page()) {
            echo "<h3 style='color:red;'>Permission Denied</h3>";
            exit;
        }

        // Include JavaScript file
        $data['js'] = 'accounts/company-bank.inc';

        // Handle Add
        if ($this->input->post('mode') == 'Add') {

            $upload_path = './bank_qr_code/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            $qr_code_img = ''; // initialize properly

            if (!empty($_FILES['qr_code']['name'])) {
                if ($this->upload->do_upload('qr_code')) {
                    $qr_code_img = $this->upload->data('file_name');
                } else {
                    // Log upload error if needed
                    log_message('error', 'QR Upload failed: ' . $this->upload->display_errors());
                }
            }

            $ins = array(
                'company' => $this->input->post('company'),
                'bank_name' => $this->input->post('bank_name'),
                'branch' => $this->input->post('branch'),
                'account_type' => $this->input->post('account_type'),
                'account_no' => $this->input->post('account_no'),
                'IFSC_code' => $this->input->post('IFSC_code'),
                'remarks' => $this->input->post('remarks'),
                'qr_code' => $qr_code_img,
                'status' => $this->input->post('status') ?: 'Active'
            );

            $this->db->insert('company_bank_info', $ins);
            redirect('company-bank-list');
        }


        /* -------------------------------
           EDIT MODE
        -------------------------------- */
        if ($this->input->post('mode') == 'Edit') {

            $upload_path = './bank_qr_code/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            $qr_code_img = $this->input->post('existing_qr_code') ?? ''; // optional hidden field

            if (!empty($_FILES['qr_code']['name'])) {
                if ($this->upload->do_upload('qr_code')) {
                    $qr_code_img = $this->upload->data('file_name');
                } else {
                    log_message('error', 'QR Upload failed: ' . $this->upload->display_errors());
                }
            }

            $upd = array(
                'company' => $this->input->post('company'),
                'bank_name' => $this->input->post('bank_name'),
                'branch' => $this->input->post('branch'),
                'account_type' => $this->input->post('account_type'),
                'account_no' => $this->input->post('account_no'),
                'IFSC_code' => $this->input->post('IFSC_code'),
                'remarks' => $this->input->post('remarks'),
                'qr_code' => $qr_code_img,
                'status' => $this->input->post('status') ?: 'Active'
            );

            $this->db->where('bank_id', $this->input->post('bank_id'));
            $this->db->update('company_bank_info', $upd);
            redirect('company-bank-list');
        }


        // Handle Search Filter
        if ($this->input->post('srch_company')) {
            $data['srch_company'] = $srch_company = $this->input->post('srch_company');
            $this->session->set_userdata('srch_company', $srch_company);
        } elseif ($this->session->userdata('srch_company')) {
            $data['srch_company'] = $srch_company = $this->session->userdata('srch_company');
        } else {
            $data['srch_company'] = $srch_company = '';
        }

        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = site_url('company-bank-list');
        $config['per_page'] = 10; // Adjust as needed
        $config['uri_segment'] = 2;
        $config['total_rows'] = $this->db->where('status !=', 'Delete')->count_all_results('company_bank_info');
        $this->pagination->initialize($config);

        $data['pagination'] = $this->pagination->create_links();
        $offset = ($page - 1) * $config['per_page'];

        // Build where condition
        $where = $srch_company != '' ? "AND a.company = '" . $this->db->escape_str($srch_company) . "'" : '';

        // Fetch Records
        $sql = "
            SELECT 
                a.*,
                b.company_name,
                CASE 
                    WHEN a.account_type = 1 THEN 'Savings'
                    WHEN a.account_type = 2 THEN 'Current'
                    WHEN a.account_type = 3 THEN 'OD Account'
                    ELSE 'N/A'
                END AS account_type_name
            FROM company_bank_info AS a 
            LEFT JOIN company_info AS b ON b.company_id = a.company
            WHERE a.status != 'Delete' 
            AND b.status != 'Delete'
            $where
            ORDER BY b.company_name, a.bank_name ASC
            LIMIT $offset, {$config['per_page']}
        ";

        $query = $this->db->query($sql);
        $data['record_list'] = $query->result_array();

        // Account Type Options
        $data['account_types'] = array(
            '' => 'Select Account Type',
            '1' => 'Savings',
            '2' => 'Current',
            '3' => 'OD Account'
        );

        // Fetch Company Dropdown Options
        $sql = "
            SELECT 
                company_id,
                company_name       
            FROM company_info
            WHERE status = 'Active'  
            ORDER BY company_name ASC
        ";

        $query = $this->db->query($sql);
        $data['company_opt'] = array('' => 'Select Company');
        foreach ($query->result_array() as $row) {
            $data['company_opt'][$row['company_id']] = $row['company_name'];
        }

        // Fetch Companies for Search Filter
        $sql_search = "
            SELECT 
                company_id,
                company_name       
            FROM company_info
            WHERE status = 'Active'  
            ORDER BY company_name ASC
        ";

        $query_search = $this->db->query($sql_search);
        $data['companies'] = $query_search->result_array();

        $this->load->view('page/accounts/company-bank-list', $data);
    }

    public function delete_record()
    {

        if (!$this->session->userdata(SESS_HD . 'logged_in'))
            redirect();

        date_default_timezone_set("Asia/Calcutta");


        $table = $this->input->post('tbl');
        $rec_id = $this->input->post('id');

        if ($table == 'cash_inward_info' || $table == 'cash_intward_info_delet') {
            $this->db->where('cash_inward_id', $rec_id);
            $this->db->update('cb_cash_inward_info', array(
                'status' => 'Delete',
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            ));
            echo 'Record Successfully deleted';
        }

        if ($table == 'cash_outward_info' || $table == 'cash_outward_info_delet') {
            $this->db->where('cash_outward_id', $rec_id);
            $this->db->update('cb_cash_outward_info', array(
                'status' => 'Delete',
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            ));
            echo 'Record Successfully deleted';
        }

        if ($table == 'account_head_info') {
            $this->db->where('account_head_id', $rec_id);
            $this->db->update('cb_account_head_info', array(
                'status' => 'Delete',
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            ));
            echo 'Record Successfully deleted';
        }


        if ($table == 'sub_account_head_info') {
            $this->db->where('sub_account_head_id', $rec_id);
            $this->db->update('cb_sub_account_head_info', array(
                'status' => 'Delete',
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            ));
            echo 'Record Successfully deleted';
        }
        if ($table == 'cb_sub_account_head_lvl3_info') {
            $this->db->where('sub_account_headlvl3_id', $rec_id);
            $this->db->update('cb_sub_account_head_lvl3_info', array(
                'status' => 'Delete',
                'updated_by' => $this->session->userdata('cr_user_id'),
                'updated_datetime' => date('Y-m-d H:i:s')
            ));
            echo 'Record Successfully deleted';
        }

        if ($table == 'voucher_type_info') {
            $this->db->where('voucher_type_id', $rec_id);
            $this->db->update('cb_voucher_type_info', array('status' => 'Delete'));

            echo 'Record Successfully deleted';
        }


        if ($table == 'cb_opening_balance_info_delet') {
            $this->db->where('opening_balance_id', $rec_id);
            $this->db->update('cb_opening_balance_info', array('status' => 'Delete'));

            echo 'Record Successfully deleted';
        }

        if ($table == 'sub_account_head_lvl3_info') {
            $this->db->where('sub_account_headlvl3_id', $rec_id);
            $this->db->update('sub_account_head_lvl3_info', array('status' => 'Delete'));

            echo 'Record Successfully deleted';
        }


    }

    public function get_data()
    {

        date_default_timezone_set("Asia/Calcutta");

        $table = $this->input->post('tbl');
        $rec_id = $this->input->post('id');

        $rec_list = [];


        if ($table == 'sub_account_head_info') {

            $query = $this->db->query("
                SELECT *
                FROM cb_sub_account_head_info
                WHERE sub_account_head_id = '" . $rec_id . "'
                and `status` = 'Active'
                order by sub_account_head_id asc 

            ");

            $rec_list = $query->result_array();


        }

        if ($table == 'account_head_info') {
            $query = $this->db->query("
                SELECT *
                FROM cb_account_head_info
                WHERE account_head_id = '" . $this->db->escape_str($rec_id) . "'
                LIMIT 1
            ");
            $rec_list = $query->row_array();
        }

        if ($table == 'cash_inward_info') {
            $query = $this->db->query("
                SELECT 
                    a.*,
                    concat(ifnull(b.company_code,'') , '/', ifnull(g.company_sno,'') ,  '/' , ifnull(h.customer_code,'') ,  '/' , ifnull(g.customer_sno,''),  '/' , DATE_FORMAT(g.enquiry_date,'%Y') ) as enquiry_name,
                    sub.sub_account_head_name,
                    lvl3.sub_account_headlvl3_name
                FROM cb_cash_inward_info as a
                LEFT JOIN company_info as b ON a.company_id = b.company_id
                LEFT JOIN tender_enquiry_info as g ON a.tender_enquiry_id = g.tender_enquiry_id
                LEFT JOIN customer_info as h ON g.customer_id = h.customer_id
                LEFT JOIN cb_sub_account_head_info as sub ON a.sub_account_head_id = sub.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info as lvl3 ON a.sub_account_headlvl3_id = lvl3.sub_account_headlvl3_id
                WHERE a.cash_inward_id = '" . $this->db->escape_str($rec_id) . "'
            ");
            $rec_list = $query->row_array();
        }

        if ($table == 'cash_outward_info') {
            $query = $this->db->query("
                SELECT 
                    a.*,
                    concat(ifnull(b.company_code,'') , '/', ifnull(g.company_sno,'') ,  '/' , ifnull(h.customer_code,'') ,  '/' , ifnull(g.customer_sno,''),  '/' , DATE_FORMAT(g.enquiry_date,'%Y') ) as enquiry_name,
                    sub.sub_account_head_name,
                    lvl3.sub_account_headlvl3_name
                FROM cb_cash_outward_info as a
                LEFT JOIN company_info as b ON a.company_id = b.company_id
                LEFT JOIN tender_enquiry_info as g ON a.tender_enquiry_id = g.tender_enquiry_id
                LEFT JOIN customer_info as h ON g.customer_id = h.customer_id
                LEFT JOIN cb_sub_account_head_info as sub ON a.sub_account_head_id = sub.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info as lvl3 ON a.sub_account_headlvl3_id = lvl3.sub_account_headlvl3_id
                WHERE a.cash_outward_id = '" . $this->db->escape_str($rec_id) . "'
            ");
            $rec_list = $query->row_array();
        }

        if ($table == 'get-account-head-type') {
            $query = $this->db->query(" 
                select 
                a.account_head_id,
                a.account_head_name 
                from cb_account_head_info as a
                where a.type = '" . $rec_id . "' 
                and a.`status` = 'Active' 
                order by a.account_head_name asc
                 
            ");

            $rec_list = $query->result_array();
        }

        if ($table == 'opening_balance_info') {
            $query = $this->db->query("
                SELECT a.*
                FROM cb_opening_balance_info as a
                WHERE a.opening_balance_id = '" . $this->db->escape_str($rec_id) . "'
                LIMIT 1
            ");
            $rec_list = $query->row_array() ?: [];
            header('Content-Type: application/json');
            echo json_encode($rec_list);
            exit;
        }

        // ✅ CLEAN OUTPUT
        header('Content-Type: application/json');
        echo json_encode($rec_list);
        exit;   // ⭐ VERY IMPORTANT
    }

    public function cash_in_out_statement()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $data['js'] = 'accounts/cash-in-out-statement.inc';

        // Get bank list for filter dropdown
        $sql_banks = "SELECT bank_id, bank_name, branch FROM company_bank_info WHERE status = 'Active' ORDER BY bank_name ASC";
        $data['bank_list'] = $this->db->query($sql_banks)->result_array();

        // Build bank options for the filter dropdown
        $bank_cash_options = array(
            'all' => 'All Bank Accounts'
        );
        foreach ($data['bank_list'] as $bank) {
            $bank_cash_options['bank_' . $bank['bank_id']] = $bank['bank_name'] . ' (' . $bank['branch'] . ')';
        }
        $data['bank_cash_options'] = $bank_cash_options;

        // Fetch opening dates for banks from cb_opening_balance_info
        $sql_all_bank_ops = "
            SELECT bank_id, MIN(opening_date) AS op_date
            FROM cb_opening_balance_info
            WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Bank'
            GROUP BY bank_id
        ";
        $all_bank_ops = $this->db->query($sql_all_bank_ops)->result_array();
        $bank_op_dates = array();
        $min_global_op_date = null;
        $general_op_date = null;

        foreach ($all_bank_ops as $bop) {
            if (!empty($bop['op_date'])) {
                if (empty($bop['bank_id'])) {
                    $general_op_date = $bop['op_date'];
                } else {
                    $bank_op_dates['bank_' . $bop['bank_id']] = $bop['op_date'];
                }
                if ($min_global_op_date === null || $bop['op_date'] < $min_global_op_date) {
                    $min_global_op_date = $bop['op_date'];
                }
            }
        }
        $bank_op_dates['all'] = $min_global_op_date;
        $bank_op_dates['general'] = $general_op_date;

        $srch_bank_cash = $this->input->post('srch_bank_cash') ?: 'all';
        $srch_payment_type = $this->input->post('srch_payment_type') ?: '';

        // Determine relevant opening balance date based on selected bank
        if ($srch_bank_cash === 'all') {
            $op_date = $bank_op_dates['all'] ?? null;
        } else {
            $op_date = $bank_op_dates[$srch_bank_cash] ?? $bank_op_dates['general'] ?? $bank_op_dates['all'] ?? null;
        }

        if (isset($_POST['srch_from_date'])) {
            $srch_from_date = $this->input->post('srch_from_date');
            $srch_to_date = $this->input->post('srch_to_date');
        } else {
            // Default to opening date if configured so report displays from opening balance date onwards
            $srch_from_date = !empty($op_date) ? $op_date : (date('Y-m-') . '01');
            $srch_to_date = date('Y-m-d');
        }

        // Enforce that from_date cannot be earlier than opening_date
        if (!empty($op_date)) {
            if (empty($srch_from_date) || $srch_from_date < $op_date) {
                $srch_from_date = $op_date;
            }
            if (!empty($srch_to_date) && $srch_to_date < $op_date) {
                $srch_to_date = $op_date;
            }
        }
        if (!empty($srch_from_date) && !empty($srch_to_date) && $srch_to_date < $srch_from_date) {
            $srch_to_date = $srch_from_date;
        }

        $data['srch_from_date'] = $srch_from_date;
        $data['srch_to_date'] = $srch_to_date;
        $data['srch_bank_cash'] = $srch_bank_cash;
        $data['srch_payment_type'] = $srch_payment_type;
        $data['op_date'] = $op_date;
        $data['bank_op_dates'] = $bank_op_dates;

        // Build precise table-specific where clauses for filter (Bank Only)
        $w_tr = "tr.status = 'Active' AND tr.receipt_mode = 'Bank'";
        $w_vp = "vp.status = 'Active' AND vp.payment_mode = 'Bank'";
        $w_vap = "vap.status = 'Active' AND vap.ac_type_opt = 'Bank'";
        $w_cap = "cap.status = 'Active' AND cap.ac_type_opt = 'Bank'";
        $w_pt = "pt.status != 'Deleted' AND pt.ac_type = 'Bank'";
        $w_cin = "cin.status = 'Active' AND cin.ac_type = 'Bank'";
        $w_cout = "cout.status = 'Active' AND cout.ac_type = 'Bank'";
        $w_op = "(status != 'Delete' OR status IS NULL) AND ac_type = 'Bank'";
        $w_op_main = "(op.status != 'Delete' OR op.status IS NULL) AND op.ac_type = 'Bank'";

        if (strpos($srch_bank_cash, 'bank_') === 0) {
            $bank_id = (int) str_replace('bank_', '', $srch_bank_cash);
            $w_tr .= " AND tr.bank_id = $bank_id";
            $w_vp .= " AND vp.bank_id = $bank_id";
            $w_vap .= " AND vap.bank_id = $bank_id";
            $w_cap .= " AND cap.bank_id = $bank_id";
            $w_pt .= " AND pt.bank_id = $bank_id";
            $w_cin .= " AND cin.bank_id = $bank_id";
            $w_cout .= " AND cout.bank_id = $bank_id";
            
            $has_specific_bank_op = (int)$this->db->query("SELECT COUNT(*) AS c FROM cb_opening_balance_info WHERE (status != 'Delete' OR status IS NULL) AND ac_type = 'Bank' AND bank_id = $bank_id")->row('c');
            if ($has_specific_bank_op > 0) {
                $w_op .= " AND bank_id = $bank_id";
            } else {
                $w_op .= " AND (bank_id = $bank_id OR bank_id IS NULL OR bank_id = 0)";
            }
        }

        $w_ce_to = "1=1";
        $w_ce_from = "1=1";
        if (strpos($srch_bank_cash, 'bank_') === 0) {
            $bank_id = (int) str_replace('bank_', '', $srch_bank_cash);
            $w_ce_to = "ce.to_bank_id = $bank_id";
            $w_ce_from = "ce.from_bank_id = $bank_id";
        }

        if (!empty($srch_payment_type)) {
            $w_tr .= " AND tr.receipt_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_vp .= " AND vp.payment_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_cin .= " AND cin.bank_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_cout .= " AND cout.bank_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_vap .= " AND vap.pay_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_cap .= " AND cap.pay_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_ce_to .= " AND ce.to_pay_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_ce_from .= " AND ce.from_pay_type = '" . $this->db->escape_str($srch_payment_type) . "'";
            $w_pt .= " AND 1=0";
            $w_op .= " AND 1=0";
        }

        // 1. Calculate Opening Balance:
        // A. Base Opening Balances from cb_opening_balance_info
        $sql_cb_op = "SELECT COALESCE(SUM(amount), 0) AS op_amount 
                      FROM cb_opening_balance_info 
                      WHERE $w_op";
        $cb_op = (float) $this->db->query($sql_cb_op)->row('op_amount');

        // B. Combined transactions before srch_from_date (only transactions on or after opening_date)
        $w_date_before = "t.tr_date < '" . $this->db->escape_str($srch_from_date) . "'";
        if (!empty($op_date)) {
            $w_date_before = "t.tr_date >= '" . $this->db->escape_str($op_date) . "' AND " . $w_date_before;
        }

        $sql_tr_before = "
            SELECT COALESCE(SUM(amount_in), 0) AS total_in, COALESCE(SUM(amount_out), 0) AS total_out
            FROM (
                SELECT receipt_date AS tr_date, amount AS amount_in, 0 AS amount_out FROM tender_receipt_info tr WHERE $w_tr
                UNION ALL
                SELECT payment_date AS tr_date, 0 AS amount_in, amount AS amount_out FROM vendor_payment_info vp WHERE $w_vp
                UNION ALL
                SELECT adv_payment_date AS tr_date, 0 AS amount_in, adv_payment_amt AS amount_out FROM vendor_advance_payment_info vap WHERE $w_vap
                UNION ALL
                SELECT adv_payment_date AS tr_date, adv_payment_amt AS amount_in, 0 AS amount_out FROM customer_advance_payment_info cap WHERE $w_cap
                UNION ALL
                SELECT transaction_date AS tr_date, amount AS amount_in, 0 AS amount_out FROM petty_cash_transactions pt WHERE $w_pt AND pt.transaction_type IN ('Inward', 'Income')
                UNION ALL
                SELECT transaction_date AS tr_date, 0 AS amount_in, amount AS amount_out FROM petty_cash_transactions pt WHERE $w_pt AND pt.transaction_type IN ('Outward', 'Cash', 'Expense')
                UNION ALL
                SELECT IF(cin.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cin.cheque_cleared_date, '0000-00-00'), cin.inward_date), cin.inward_date) AS tr_date, amount AS amount_in, 0 AS amount_out FROM cb_cash_inward_info cin WHERE $w_cin
                UNION ALL
                SELECT IF(cout.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cout.cheque_cleared_date, '0000-00-00'), cout.outward_date), cout.outward_date) AS tr_date, 0 AS amount_in, amount AS amount_out FROM cb_cash_outward_info cout WHERE $w_cout
                UNION ALL
                SELECT entry_date AS tr_date, amount AS amount_in, 0 AS amount_out FROM cb_contra_entry_info ce WHERE ce.status = 'Active' AND ce.to_ac_type = 'Bank' AND $w_ce_to
                UNION ALL
                SELECT entry_date AS tr_date, 0 AS amount_in, amount AS amount_out FROM cb_contra_entry_info ce WHERE ce.status = 'Active' AND ce.from_ac_type = 'Bank' AND $w_ce_from
            ) t
            WHERE $w_date_before
        ";
        $tr_before_res = $this->db->query($sql_tr_before)->row_array();
        $total_tr_in_before = (float) $tr_before_res['total_in'];
        $total_tr_out_before = (float) $tr_before_res['total_out'];

        $data['opening_balance'] = $cb_op + $total_tr_in_before - $total_tr_out_before;

        // 2. Fetch main transaction list within date range
        $sql_main = "
            SELECT * FROM (
                -- Tender Receipts
                SELECT 
                    tr.tender_receipt_id AS record_id,
                    CONVERT('Tender Receipt' USING utf8) AS tr_type, 
                    CONVERT(tr.receipt_no USING utf8) AS ref_no, 
                    tr.receipt_date AS tr_date, 
                    tr.amount AS amount_in, 
                    0 AS amount_out, 
                    CONVERT(tr.receipt_mode USING utf8) AS mode, 
                    tr.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(c.customer_name USING utf8) AS party_name, 
                    CONVERT(tr.remarks USING utf8) AS remarks,
                    tr.created_date,
                    CONVERT(tr.receipt_type USING utf8) AS bank_type,
                    CONVERT(tr.cheque_no USING utf8) AS cheque_no,
                    tr.cheque_date,
                    CONVERT(tr.cheque_bank USING utf8) AS cheque_bank
                FROM tender_receipt_info tr
                LEFT JOIN customer_info c ON c.customer_id = tr.customer_id
                LEFT JOIN company_bank_info b ON b.bank_id = tr.bank_id
                WHERE $w_tr AND tr.receipt_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Vendor Payments
                SELECT 
                    vp.vendor_payment_id AS record_id,
                    CONVERT('Vendor Payment' USING utf8) AS tr_type, 
                    CONVERT(vp.payment_no USING utf8) AS ref_no, 
                    vp.payment_date AS tr_date, 
                    0 AS amount_in, 
                    vp.amount AS amount_out, 
                    CONVERT(vp.payment_mode USING utf8) AS mode, 
                    vp.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(v.vendor_name USING utf8) AS party_name, 
                    CONVERT(vp.remarks USING utf8) AS remarks,
                    vp.created_date,
                    CONVERT(vp.payment_type USING utf8) AS bank_type,
                    CONVERT(vp.cheque_no USING utf8) AS cheque_no,
                    vp.cheque_date,
                    CONVERT(vp.cheque_bank USING utf8) AS cheque_bank
                FROM vendor_payment_info vp
                LEFT JOIN vendor_info v ON v.vendor_id = vp.vendor_id
                LEFT JOIN company_bank_info b ON b.bank_id = vp.bank_id
                WHERE $w_vp AND vp.payment_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Vendor Advance Payments (Bank)
                SELECT 
                    vap.adv_payment_id AS record_id,
                    CONVERT('Supplier Adv Payment' USING utf8) AS tr_type, 
                    CONVERT(COALESCE(vap.payment_no, '') USING utf8) AS ref_no, 
                    vap.adv_payment_date AS tr_date, 
                    0 AS amount_in, 
                    vap.adv_payment_amt AS amount_out, 
                    CONVERT(vap.ac_type_opt USING utf8) AS mode, 
                    vap.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(v.vendor_name USING utf8) AS party_name, 
                    CONVERT(COALESCE(NULLIF(vap.remarks, ''), 'Advance Payment') USING utf8) AS remarks,
                    vap.created_date,
                    CONVERT(vap.pay_type USING utf8) AS bank_type,
                    CONVERT(vap.cheque_no USING utf8) AS cheque_no,
                    vap.cheque_date,
                    CONVERT(vap.cheque_bank USING utf8) AS cheque_bank
                FROM vendor_advance_payment_info vap
                LEFT JOIN vendor_info v ON v.vendor_id = vap.vendor_id
                LEFT JOIN company_bank_info b ON b.bank_id = vap.bank_id
                WHERE $w_vap AND vap.adv_payment_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Customer Advance Payments (Bank)
                SELECT 
                    cap.adv_payment_id AS record_id,
                    CONVERT('Customer Advance' USING utf8) AS tr_type, 
                    CONVERT(COALESCE(NULLIF(cap.receipt_no, ''), CONCAT('CADV-', cap.adv_payment_id)) USING utf8) AS ref_no, 
                    cap.adv_payment_date AS tr_date, 
                    cap.adv_payment_amt AS amount_in, 
                    0 AS amount_out, 
                    CONVERT(cap.ac_type_opt USING utf8) AS mode, 
                    cap.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(c.customer_name USING utf8) AS party_name, 
                    CONVERT(COALESCE(cap.remarks, 'Advance Receipt') USING utf8) AS remarks,
                    cap.created_date,
                    CONVERT(cap.pay_type USING utf8) AS bank_type,
                    CONVERT(cap.cheque_no USING utf8) AS cheque_no,
                    cap.cheque_date,
                    CONVERT(cap.cheque_bank USING utf8) AS cheque_bank
                FROM customer_advance_payment_info cap
                LEFT JOIN customer_info c ON c.customer_id = cap.customer_id
                LEFT JOIN company_bank_info b ON b.bank_id = cap.bank_id
                WHERE $w_cap AND cap.adv_payment_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Petty Cash Inward
                SELECT 
                    pt.id AS record_id,
                    CONVERT('Petty Cash Inward' USING utf8) AS tr_type, 
                    CONVERT('' USING utf8) AS ref_no, 
                    pt.transaction_date AS tr_date, 
                    pt.amount AS amount_in, 
                    0 AS amount_out, 
                    CONVERT(pt.ac_type USING utf8) AS mode, 
                    pt.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT('Petty Cash' USING utf8) AS party_name, 
                    CONVERT(pt.remarks USING utf8) AS remarks,
                    pt.created_at AS created_date,
                    CONVERT(NULL USING utf8) AS bank_type,
                    CONVERT(NULL USING utf8) AS cheque_no,
                    NULL AS cheque_date,
                    CONVERT(NULL USING utf8) AS cheque_bank
                FROM petty_cash_transactions pt
                LEFT JOIN company_bank_info b ON b.bank_id = pt.bank_id
                WHERE $w_pt AND pt.transaction_type IN ('Inward', 'Income') AND pt.transaction_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Petty Cash Outward
                SELECT 
                    pt.id AS record_id,
                    CONVERT('Petty Cash Outward' USING utf8) AS tr_type, 
                    CONVERT('' USING utf8) AS ref_no, 
                    pt.transaction_date AS tr_date, 
                    0 AS amount_in, 
                    pt.amount AS amount_out, 
                    CONVERT(pt.ac_type USING utf8) AS mode, 
                    pt.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT('Petty Cash' USING utf8) AS party_name, 
                    CONVERT(pt.remarks USING utf8) AS remarks,
                    pt.created_at AS created_date,
                    CONVERT(NULL USING utf8) AS bank_type,
                    CONVERT(NULL USING utf8) AS cheque_no,
                    NULL AS cheque_date,
                    CONVERT(NULL USING utf8) AS cheque_bank
                FROM petty_cash_transactions pt
                LEFT JOIN company_bank_info b ON b.bank_id = pt.bank_id
                WHERE $w_pt AND pt.transaction_type IN ('Outward', 'Cash', 'Expense') AND pt.transaction_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Cash Inward Info
                SELECT 
                    cin.cash_inward_id AS record_id,
                    CONVERT('Cash Inward Entry' USING utf8) AS tr_type, 
                    CONVERT(cin.vno USING utf8) AS ref_no, 
                    IF(cin.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cin.cheque_cleared_date, '0000-00-00'), cin.inward_date), cin.inward_date) AS tr_date, 
                    cin.amount AS amount_in, 
                    0 AS amount_out, 
                    CONVERT(cin.ac_type USING utf8) AS mode, 
                    cin.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(COALESCE(e.sub_account_headlvl3_name, sh.sub_account_head_name, ah.account_head_name) USING utf8) AS party_name, 
                    CONVERT(cin.remarks USING utf8) AS remarks,
                    cin.created_datetime AS created_date,
                    CONVERT(cin.bank_type USING utf8) AS bank_type,
                    CONVERT(cin.cheque_no USING utf8) AS cheque_no,
                    cin.cheque_date,
                    CONVERT(cin.cheque_bank USING utf8) AS cheque_bank
                FROM cb_cash_inward_info cin
                LEFT JOIN cb_account_head_info ah ON ah.account_head_id = cin.account_head_id
                LEFT JOIN cb_sub_account_head_info sh ON sh.sub_account_head_id = cin.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info e ON e.sub_account_headlvl3_id = cin.sub_account_headlvl3_id
                LEFT JOIN company_bank_info b ON b.bank_id = cin.bank_id
                WHERE $w_cin AND IF(cin.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cin.cheque_cleared_date, '0000-00-00'), cin.inward_date), cin.inward_date) BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Cash Outward Info
                SELECT 
                    cout.cash_outward_id AS record_id,
                    CONVERT('Cash Outward Entry' USING utf8) AS tr_type, 
                    CONVERT(CONCAT(vt.prefix, cout.vno) USING utf8) AS ref_no, 
                    IF(cout.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cout.cheque_cleared_date, '0000-00-00'), cout.outward_date), cout.outward_date) AS tr_date, 
                    0 AS amount_in, 
                    cout.amount AS amount_out, 
                    CONVERT(cout.ac_type USING utf8) AS mode, 
                    cout.bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(COALESCE(e.sub_account_headlvl3_name, sh.sub_account_head_name, ah.account_head_name) USING utf8) AS party_name, 
                    CONVERT(cout.remarks USING utf8) AS remarks,
                    cout.created_datetime AS created_date,
                    CONVERT(cout.bank_type USING utf8) AS bank_type,
                    CONVERT(cout.cheque_no USING utf8) AS cheque_no,
                    cout.cheque_date,
                    CONVERT(cout.cheque_bank USING utf8) AS cheque_bank
                FROM cb_cash_outward_info cout
                LEFT JOIN cb_account_head_info ah ON ah.account_head_id = cout.account_head_id
                LEFT JOIN cb_sub_account_head_info sh ON sh.sub_account_head_id = cout.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info e ON e.sub_account_headlvl3_id = cout.sub_account_headlvl3_id
                LEFT JOIN cb_voucher_type_info vt ON vt.voucher_type_id = cout.voucher_type_id
                LEFT JOIN company_bank_info b ON b.bank_id = cout.bank_id
                WHERE $w_cout AND IF(cout.bank_type IN ('Cheque', 'Check'), COALESCE(NULLIF(cout.cheque_cleared_date, '0000-00-00'), cout.outward_date), cout.outward_date) BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Contra Entry Inward (To Bank)
                SELECT 
                    ce.contra_entry_id AS record_id,
                    CONVERT('Contra Inward' USING utf8) AS tr_type, 
                    CONVERT('' USING utf8) AS ref_no, 
                    ce.entry_date AS tr_date, 
                    ce.amount AS amount_in, 
                    0 AS amount_out, 
                    CONVERT('Bank' USING utf8) AS mode, 
                    ce.to_bank_id AS bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(IF(ce.from_ac_type = 'Bank', fb.bank_name, CONCAT('Cash (', fcc.category_name, ')')) USING utf8) AS party_name, 
                    CONVERT(ce.to_remarks USING utf8) AS remarks,
                    ce.created_at AS created_date,
                    CONVERT(ce.to_pay_type USING utf8) AS bank_type,
                    CONVERT(ce.to_cheque_no USING utf8) AS cheque_no,
                    ce.to_cheque_date AS cheque_date,
                    CONVERT(ce.to_cheque_bank USING utf8) AS cheque_bank
                FROM cb_contra_entry_info ce
                LEFT JOIN company_bank_info b ON b.bank_id = ce.to_bank_id
                LEFT JOIN company_bank_info fb ON fb.bank_id = ce.from_bank_id
                LEFT JOIN cash_category fcc ON fcc.cash_category_id = ce.from_cash_category_id
                WHERE ce.status = 'Active' AND ce.to_ac_type = 'Bank' AND $w_ce_to AND ce.entry_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'

                UNION ALL

                -- Contra Entry Outward (From Bank)
                SELECT 
                    ce.contra_entry_id AS record_id,
                    CONVERT('Contra Outward' USING utf8) AS tr_type, 
                    CONVERT('' USING utf8) AS ref_no, 
                    ce.entry_date AS tr_date, 
                    0 AS amount_in, 
                    ce.amount AS amount_out, 
                    CONVERT('Bank' USING utf8) AS mode, 
                    ce.from_bank_id AS bank_id, 
                    CONVERT(COALESCE(b.bank_name, 'Cash') USING utf8) AS bank_name,
                    CONVERT(IF(ce.to_ac_type = 'Bank', tb.bank_name, CONCAT('Cash (', tcc.category_name, ')')) USING utf8) AS party_name, 
                    CONVERT(ce.from_remarks USING utf8) AS remarks,
                    ce.created_at AS created_date,
                    CONVERT(ce.from_pay_type USING utf8) AS bank_type,
                    CONVERT(ce.from_cheque_no USING utf8) AS cheque_no,
                    ce.from_cheque_date AS cheque_date,
                    CONVERT(ce.from_cheque_bank USING utf8) AS cheque_bank
                FROM cb_contra_entry_info ce
                LEFT JOIN company_bank_info b ON b.bank_id = ce.from_bank_id
                LEFT JOIN company_bank_info tb ON tb.bank_id = ce.to_bank_id
                LEFT JOIN cash_category tcc ON tcc.cash_category_id = ce.to_cash_category_id
                WHERE ce.status = 'Active' AND ce.from_ac_type = 'Bank' AND $w_ce_from AND ce.entry_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'
            ) t
            ORDER BY t.tr_date ASC, t.created_date ASC
        ";

        $data['records'] = $this->db->query($sql_main)->result_array();

        $this->load->view('page/accounts/cash-in-out-statement', $data);
    }

    public function get_statement_record_ajax()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $tr_type = trim((string) $this->input->post('tr_type'));
        $record_id = (int) $this->input->post('record_id');
        if (empty($tr_type) || $record_id <= 0) {
            echo json_encode(['status' => false, 'message' => 'Invalid record reference.']);
            exit;
        }

        $res = null;
        if ($tr_type === 'Tender Receipt') {
            $row = $this->db->query("
                SELECT tr.tender_receipt_id AS record_id, tr.receipt_no AS ref_no, tr.receipt_date AS tr_date,
                       tr.bank_id, tr.receipt_type AS bank_type, tr.cheque_date, tr.cheque_no, tr.cheque_bank,
                       tr.amount, tr.remarks, c.customer_name AS party_name
                FROM tender_receipt_info tr
                LEFT JOIN customer_info c ON c.customer_id = tr.customer_id
                WHERE tr.tender_receipt_id = ? AND tr.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $alloc = (int) $this->db->query("SELECT COUNT(*) AS cnt FROM tender_receipt_invoice_info WHERE tender_receipt_id = ? AND status = 'Active'", [$record_id])->row('cnt');
                $row['has_bill_allocations'] = ($alloc > 0);
                $row['full_edit_url'] = site_url('customer-invoice-receipt');
                $res = $row;
            }
        } elseif ($tr_type === 'Vendor Payment') {
            $row = $this->db->query("
                SELECT vp.vendor_payment_id AS record_id, vp.payment_no AS ref_no, vp.payment_date AS tr_date,
                       vp.bank_id, vp.payment_type AS bank_type, vp.cheque_date, vp.cheque_no, vp.cheque_bank,
                       vp.amount, vp.remarks, v.vendor_name AS party_name
                FROM vendor_payment_info vp
                LEFT JOIN vendor_info v ON v.vendor_id = vp.vendor_id
                WHERE vp.vendor_payment_id = ? AND vp.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $alloc = (int) $this->db->query("SELECT COUNT(*) AS cnt FROM vendor_payment_bill_info WHERE vendor_payment_id = ? AND status = 'Active'", [$record_id])->row('cnt');
                $row['has_bill_allocations'] = ($alloc > 0);
                $row['full_edit_url'] = site_url('vendor-payment-list');
                $res = $row;
            }
        } elseif ($tr_type === 'Supplier Adv Payment') {
            $row = $this->db->query("
                SELECT vap.adv_payment_id AS record_id, vap.payment_no AS ref_no, vap.adv_payment_date AS tr_date,
                       vap.bank_id, vap.pay_type AS bank_type, vap.cheque_date, vap.cheque_no, vap.cheque_bank,
                       vap.adv_payment_amt AS amount, vap.remarks, v.vendor_name AS party_name
                FROM vendor_advance_payment_info vap
                LEFT JOIN vendor_info v ON v.vendor_id = vap.vendor_id
                WHERE vap.adv_payment_id = ? AND vap.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $row['full_edit_url'] = site_url('vendor-adv-payment');
                $res = $row;
            }
        } elseif ($tr_type === 'Customer Advance') {
            $row = $this->db->query("
                SELECT cap.adv_payment_id AS record_id, cap.receipt_no AS ref_no, cap.adv_payment_date AS tr_date,
                       cap.bank_id, cap.pay_type AS bank_type, cap.cheque_date, cap.cheque_no, cap.cheque_bank,
                       cap.adv_payment_amt AS amount, cap.remarks, c.customer_name AS party_name
                FROM customer_advance_payment_info cap
                LEFT JOIN customer_info c ON c.customer_id = cap.customer_id
                WHERE cap.adv_payment_id = ? AND cap.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $row['full_edit_url'] = site_url('customer-adv-payment');
                $res = $row;
            }
        } elseif ($tr_type === 'Cash Inward Entry') {
            $row = $this->db->query("
                SELECT cin.cash_inward_id AS record_id, cin.vno AS ref_no, cin.inward_date AS tr_date,
                       cin.bank_id, cin.bank_type, cin.cheque_date, cin.cheque_cleared_date, cin.cheque_no, cin.cheque_bank,
                       cin.amount, cin.remarks,
                       COALESCE(e.sub_account_headlvl3_name, sh.sub_account_head_name, ah.account_head_name) AS party_name
                FROM cb_cash_inward_info cin
                LEFT JOIN cb_account_head_info ah ON ah.account_head_id = cin.account_head_id
                LEFT JOIN cb_sub_account_head_info sh ON sh.sub_account_head_id = cin.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info e ON e.sub_account_headlvl3_id = cin.sub_account_headlvl3_id
                WHERE cin.cash_inward_id = ? AND cin.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $res = $row;
            }
        } elseif ($tr_type === 'Cash Outward Entry') {
            $row = $this->db->query("
                SELECT cout.cash_outward_id AS record_id, cout.vno AS ref_no, cout.outward_date AS tr_date,
                       cout.bank_id, cout.bank_type, cout.cheque_date, cout.cheque_cleared_date, cout.cheque_no, cout.cheque_bank,
                       cout.amount, cout.remarks,
                       COALESCE(e.sub_account_headlvl3_name, sh.sub_account_head_name, ah.account_head_name) AS party_name
                FROM cb_cash_outward_info cout
                LEFT JOIN cb_account_head_info ah ON ah.account_head_id = cout.account_head_id
                LEFT JOIN cb_sub_account_head_info sh ON sh.sub_account_head_id = cout.sub_account_head_id
                LEFT JOIN cb_sub_account_head_lvl3_info e ON e.sub_account_headlvl3_id = cout.sub_account_headlvl3_id
                WHERE cout.cash_outward_id = ? AND cout.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $res = $row;
            }
        } elseif ($tr_type === 'Contra Inward' || $tr_type === 'Contra Outward') {
            $is_in = ($tr_type === 'Contra Inward');
            $row = $this->db->query("
                SELECT ce.contra_entry_id AS record_id, '' AS ref_no, ce.entry_date AS tr_date,
                       " . ($is_in ? "ce.to_bank_id AS bank_id, ce.to_pay_type AS bank_type, ce.to_cheque_date AS cheque_date, ce.to_cheque_no AS cheque_no, ce.to_cheque_bank AS cheque_bank, ce.to_remarks AS remarks" : "ce.from_bank_id AS bank_id, ce.from_pay_type AS bank_type, ce.from_cheque_date AS cheque_date, ce.from_cheque_no AS cheque_no, ce.from_cheque_bank AS cheque_bank, ce.from_remarks AS remarks") . ",
                       ce.amount, 'Contra Entry' AS party_name
                FROM cb_contra_entry_info ce
                WHERE ce.contra_entry_id = ? AND ce.status = 'Active'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $res = $row;
            }
        } elseif ($tr_type === 'Petty Cash Inward' || $tr_type === 'Petty Cash Outward') {
            $row = $this->db->query("
                SELECT pt.id AS record_id, '' AS ref_no, pt.transaction_date AS tr_date,
                       pt.bank_id, 'Online' AS bank_type, '' AS cheque_date, '' AS cheque_no, '' AS cheque_bank,
                       pt.amount, pt.remarks, 'Petty Cash' AS party_name
                FROM petty_cash_transactions pt
                WHERE pt.id = ? AND pt.status != 'Deleted'
            ", [$record_id])->row_array();
            if ($row) {
                $row['has_bill_allocations'] = false;
                $res = $row;
            }
        }

        if (!$res) {
            echo json_encode(['status' => false, 'message' => 'Record not found.']);
            exit;
        }

        $res['tr_type'] = $tr_type;
        echo json_encode(['status' => true, 'data' => $res]);
        exit;
    }

    public function update_statement_record_ajax()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $tr_type = trim((string) $this->input->post('tr_type'));
        $record_id = (int) $this->input->post('record_id');
        $ref_no = trim((string) $this->input->post('ref_no'));
        $tr_date = $this->input->post('tr_date') ? date('Y-m-d', strtotime($this->input->post('tr_date'))) : null;
        $bank_id = $this->input->post('bank_id') ? (int) $this->input->post('bank_id') : null;
        $bank_type = $this->input->post('bank_type') ?: 'Online';
        $cheque_date = ($bank_type === 'Cheque' && $this->input->post('cheque_date')) ? date('Y-m-d', strtotime($this->input->post('cheque_date'))) : null;
        $cheque_cleared_date = ($bank_type === 'Cheque' && $this->input->post('cheque_cleared_date')) ? date('Y-m-d', strtotime($this->input->post('cheque_cleared_date'))) : ($bank_type === 'Cheque' ? $tr_date : null);
        $cheque_no = ($bank_type === 'Cheque') ? (trim((string) $this->input->post('cheque_no')) ?: null) : null;
        $cheque_bank = ($bank_type === 'Cheque') ? (trim((string) $this->input->post('cheque_bank')) ?: null) : null;
        $amount = $this->input->post('amount');
        $remarks = trim((string) $this->input->post('remarks'));
        $user_id = $this->session->userdata(SESS_HD . 'user_id');
        $now = date('Y-m-d H:i:s');

        if (empty($tr_type) || $record_id <= 0 || empty($tr_date)) {
            echo json_encode(['status' => false, 'message' => 'Missing required fields.']);
            exit;
        }

        if ($ref_no !== '' && ctype_digit($ref_no)) {
            $ref_no = str_pad($ref_no, 4, '0', STR_PAD_LEFT);
        }

        $ok = false;
        if ($tr_type === 'Tender Receipt') {
            $upd = [
                'receipt_date' => $tr_date,
                'bank_id' => $bank_id,
                'receipt_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_date' => $now,
            ];
            if ($ref_no !== '') {
                $upd['receipt_no'] = $ref_no;
            }
            $alloc = (int) $this->db->query("SELECT COUNT(*) AS cnt FROM tender_receipt_invoice_info WHERE tender_receipt_id = ? AND status = 'Active'", [$record_id])->row('cnt');
            if ($alloc === 0 && $amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('tender_receipt_id', $record_id)->update('tender_receipt_info', $upd);
        } elseif ($tr_type === 'Vendor Payment') {
            $upd = [
                'payment_date' => $tr_date,
                'bank_id' => $bank_id,
                'payment_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_date' => $now,
            ];
            if ($ref_no !== '') {
                $upd['payment_no'] = $ref_no;
            }
            $alloc = (int) $this->db->query("SELECT COUNT(*) AS cnt FROM vendor_payment_bill_info WHERE vendor_payment_id = ? AND status = 'Active'", [$record_id])->row('cnt');
            if ($alloc === 0 && $amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('vendor_payment_id', $record_id)->update('vendor_payment_info', $upd);
        } elseif ($tr_type === 'Supplier Adv Payment') {
            $upd = [
                'adv_payment_date' => $tr_date,
                'bank_id' => $bank_id,
                'pay_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks ?: null,
                'updated_by' => $user_id,
                'updated_date' => $now,
            ];
            if ($ref_no !== '') {
                $upd['payment_no'] = $ref_no;
            }
            if ($amount !== null && $amount !== '') {
                $upd['adv_payment_amt'] = (float) $amount;
            }
            $ok = $this->db->where('adv_payment_id', $record_id)->update('vendor_advance_payment_info', $upd);
        } elseif ($tr_type === 'Customer Advance') {
            $upd = [
                'adv_payment_date' => $tr_date,
                'bank_id' => $bank_id,
                'pay_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks ?: null,
                'updated_by' => $user_id,
                'updated_date' => $now,
            ];
            if ($ref_no !== '') {
                $upd['receipt_no'] = $ref_no;
            }
            if ($amount !== null && $amount !== '') {
                $upd['adv_payment_amt'] = (float) $amount;
            }
            $ok = $this->db->where('adv_payment_id', $record_id)->update('customer_advance_payment_info', $upd);
        } elseif ($tr_type === 'Cash Inward Entry') {
            $upd = [
                'inward_date' => $tr_date,
                'bank_id' => $bank_id,
                'bank_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_datetime' => $now,
            ];
            if ($ref_no !== '' && ctype_digit($ref_no)) {
                $upd['vno'] = (int) $ref_no;
            }
            if ($amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('cash_inward_id', $record_id)->update('cb_cash_inward_info', $upd);
        } elseif ($tr_type === 'Cash Outward Entry') {
            $upd = [
                'outward_date' => $tr_date,
                'bank_id' => $bank_id,
                'bank_type' => $bank_type,
                'cheque_date' => $cheque_date,
                'cheque_cleared_date' => $cheque_cleared_date,
                'cheque_no' => $cheque_no,
                'cheque_bank' => $cheque_bank,
                'remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_datetime' => $now,
            ];
            if ($ref_no !== '' && ctype_digit($ref_no)) {
                $upd['vno'] = (int) $ref_no;
            }
            if ($amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('cash_outward_id', $record_id)->update('cb_cash_outward_info', $upd);
        } elseif ($tr_type === 'Contra Inward') {
            $upd = [
                'entry_date' => $tr_date,
                'to_bank_id' => $bank_id,
                'to_pay_type' => $bank_type,
                'to_cheque_date' => $cheque_date,
                'to_cheque_no' => $cheque_no,
                'to_cheque_bank' => $cheque_bank,
                'to_remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_at' => $now,
            ];
            if ($amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('contra_entry_id', $record_id)->update('cb_contra_entry_info', $upd);
        } elseif ($tr_type === 'Contra Outward') {
            $upd = [
                'entry_date' => $tr_date,
                'from_bank_id' => $bank_id,
                'from_pay_type' => $bank_type,
                'from_cheque_date' => $cheque_date,
                'from_cheque_no' => $cheque_no,
                'from_cheque_bank' => $cheque_bank,
                'from_remarks' => $remarks,
                'updated_by' => $user_id,
                'updated_at' => $now,
            ];
            if ($amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('contra_entry_id', $record_id)->update('cb_contra_entry_info', $upd);
        } elseif ($tr_type === 'Petty Cash Inward' || $tr_type === 'Petty Cash Outward') {
            $upd = [
                'transaction_date' => $tr_date,
                'bank_id' => $bank_id,
                'remarks' => $remarks,
            ];
            if ($amount !== null && $amount !== '') {
                $upd['amount'] = (float) $amount;
            }
            $ok = $this->db->where('id', $record_id)->update('petty_cash_transactions', $upd);
        }

        echo json_encode([
            'status' => (bool) $ok,
            'message' => $ok ? 'Record updated successfully.' : 'Failed to update record.',
        ]);
        exit;
    }

    /* ---------------------------------------------------------------
       CASH CATEGORY MASTER
       Table: cash_category (cash_category_id, category_name,
                              category_type [Inward|Outward|Both],
                              description, status, created_at)
    --------------------------------------------------------------- */
    public function cash_category_list()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        $data['js'] = 'accounts/cash-category.inc';

        // ── ADD ──────────────────────────────────────────────────────
        if ($this->input->post('mode') == 'Add') {
            $ins = array(
                'category_name' => $this->input->post('category_name'),
                'category_type' => $this->input->post('category_type'),
                'description' => $this->input->post('description'),
                'status' => $this->input->post('status') ?: 'Active',
                'created_at' => date('Y-m-d H:i:s'),
            );
            $this->db->insert('cash_category', $ins);
            redirect('cash-category-list');
        }

        // ── EDIT ─────────────────────────────────────────────────────
        if ($this->input->post('mode') == 'Edit') {
            $upd = array(
                'category_name' => $this->input->post('category_name'),
                'category_type' => $this->input->post('category_type'),
                'description' => $this->input->post('description'),
                'status' => $this->input->post('status') ?: 'Active',
            );
            $this->db->where('cash_category_id', $this->input->post('cash_category_id'));
            $this->db->update('cash_category', $upd);
            redirect('cash-category-list');
        }

        // ── FETCH LIST ───────────────────────────────────────────────
        $sql = "
            SELECT *
            FROM cash_category
            WHERE status != 'Delete'
            ORDER BY category_type, category_name ASC
        ";
        $data['record_list'] = $this->db->query($sql)->result_array();

        $this->load->view('page/accounts/cash-category-list', $data);
    }

    public function contra_entry()
    {
        if (!$this->session->userdata(SESS_HD . 'logged_in')) {
            redirect();
        }

        // Setup DB table dynamically if not exists
        $query = $this->db->query("SHOW TABLES LIKE 'cb_contra_entry_info'");
        if ($query->num_rows() == 0) {
            $this->db->query("
                CREATE TABLE `cb_contra_entry_info` (
                    `contra_entry_id` INT AUTO_INCREMENT PRIMARY KEY,
                    `franchise_id` INT(11) NOT NULL DEFAULT 0,
                    `entry_date` DATE NOT NULL,
                    `from_ac_type` VARCHAR(50) NOT NULL,
                    `from_bank_id` INT(11) NULL DEFAULT NULL,
                    `from_cash_category_id` INT(11) NULL DEFAULT NULL,
                    `from_pay_type` VARCHAR(20) NULL DEFAULT NULL,
                    `from_cheque_date` DATE NULL DEFAULT NULL,
                    `from_cheque_no` VARCHAR(50) NULL DEFAULT NULL,
                    `from_cheque_bank` VARCHAR(100) NULL DEFAULT NULL,
                    `from_remarks` TEXT NULL,
                    `to_ac_type` VARCHAR(50) NOT NULL,
                    `to_bank_id` INT(11) NULL DEFAULT NULL,
                    `to_cash_category_id` INT(11) NULL DEFAULT NULL,
                    `to_pay_type` VARCHAR(20) NULL DEFAULT NULL,
                    `to_cheque_date` DATE NULL DEFAULT NULL,
                    `to_cheque_no` VARCHAR(50) NULL DEFAULT NULL,
                    `to_cheque_bank` VARCHAR(100) NULL DEFAULT NULL,
                    `to_remarks` TEXT NULL,
                    `amount` DECIMAL(10,3) NOT NULL,
                    `status` ENUM('Active', 'Delete') NOT NULL DEFAULT 'Active',
                    `created_by` INT(11) NOT NULL,
                    `created_at` DATETIME NOT NULL,
                    `updated_by` INT(11) NULL DEFAULT NULL,
                    `updated_at` DATETIME NULL DEFAULT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        // Dynamically ensure columns exist in cb_contra_entry_info
        $contra_extra_cols = [
            'from_pay_type' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE, 'default' => NULL],
            'from_cheque_date' => ['type' => 'DATE', 'null' => TRUE, 'default' => NULL],
            'from_cheque_no' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'from_cheque_bank' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'to_pay_type' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE, 'default' => NULL],
            'to_cheque_date' => ['type' => 'DATE', 'null' => TRUE, 'default' => NULL],
            'to_cheque_no' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'to_cheque_bank' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
        ];
        foreach ($contra_extra_cols as $fld => $fld_def) {
            if (!$this->db->field_exists($fld, 'cb_contra_entry_info')) {
                $this->load->dbforge();
                $this->dbforge->add_column('cb_contra_entry_info', [$fld => $fld_def]);
            }
        }

        // ── ADD ──────────────────────────────────────────────────────
        if ($this->input->post('mode') == 'Add') {
            $from_ac_type = $this->input->post('from_ac_type');
            $to_ac_type = $this->input->post('to_ac_type');

            $from_pay_type = ($from_ac_type == 'Bank') ? ($this->input->post('from_pay_type') ?: 'Online') : null;
            $from_cheque_date = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque' && $this->input->post('from_cheque_date')) ? date('Y-m-d', strtotime($this->input->post('from_cheque_date'))) : null;
            $from_cheque_no = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque') ? ($this->input->post('from_cheque_no') ?: null) : null;
            $from_cheque_bank = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque') ? ($this->input->post('from_cheque_bank') ?: null) : null;

            $to_pay_type = ($to_ac_type == 'Bank') ? ($this->input->post('to_pay_type') ?: 'Online') : null;
            $to_cheque_date = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque' && $this->input->post('to_cheque_date')) ? date('Y-m-d', strtotime($this->input->post('to_cheque_date'))) : null;
            $to_cheque_no = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque') ? ($this->input->post('to_cheque_no') ?: null) : null;
            $to_cheque_bank = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque') ? ($this->input->post('to_cheque_bank') ?: null) : null;

            $ins = array(
                'franchise_id' => ($this->session->userdata('cr_franchise_id') == '' ? 0 : $this->session->userdata('cr_franchise_id')),
                'entry_date' => $this->input->post('entry_date'),
                'from_ac_type' => $from_ac_type,
                'from_bank_id' => ($from_ac_type == 'Bank') ? ($this->input->post('from_bank_id') ?: null) : null,
                'from_cash_category_id' => ($from_ac_type == 'Cash') ? ($this->input->post('from_cash_category_id') ?: null) : null,
                'from_pay_type' => $from_pay_type,
                'from_cheque_date' => $from_cheque_date,
                'from_cheque_no' => $from_cheque_no,
                'from_cheque_bank' => $from_cheque_bank,
                'from_remarks' => $this->input->post('from_remarks'),
                'to_ac_type' => $to_ac_type,
                'to_bank_id' => ($to_ac_type == 'Bank') ? ($this->input->post('to_bank_id') ?: null) : null,
                'to_cash_category_id' => ($to_ac_type == 'Cash') ? ($this->input->post('to_cash_category_id') ?: null) : null,
                'to_pay_type' => $to_pay_type,
                'to_cheque_date' => $to_cheque_date,
                'to_cheque_no' => $to_cheque_no,
                'to_cheque_bank' => $to_cheque_bank,
                'to_remarks' => $this->input->post('to_remarks'),
                'amount' => $this->input->post('amount'),
                'status' => 'Active',
                'created_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'created_at' => date('Y-m-d H:i:s'),
            );
            $this->db->insert('cb_contra_entry_info', $ins);
            redirect('contra-entry');
        }

        // ── EDIT ─────────────────────────────────────────────────────
        if ($this->input->post('mode') == 'Edit') {
            $from_ac_type = $this->input->post('from_ac_type');
            $to_ac_type = $this->input->post('to_ac_type');

            $from_pay_type = ($from_ac_type == 'Bank') ? ($this->input->post('from_pay_type') ?: 'Online') : null;
            $from_cheque_date = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque' && $this->input->post('from_cheque_date')) ? date('Y-m-d', strtotime($this->input->post('from_cheque_date'))) : null;
            $from_cheque_no = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque') ? ($this->input->post('from_cheque_no') ?: null) : null;
            $from_cheque_bank = ($from_ac_type == 'Bank' && $from_pay_type == 'Cheque') ? ($this->input->post('from_cheque_bank') ?: null) : null;

            $to_pay_type = ($to_ac_type == 'Bank') ? ($this->input->post('to_pay_type') ?: 'Online') : null;
            $to_cheque_date = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque' && $this->input->post('to_cheque_date')) ? date('Y-m-d', strtotime($this->input->post('to_cheque_date'))) : null;
            $to_cheque_no = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque') ? ($this->input->post('to_cheque_no') ?: null) : null;
            $to_cheque_bank = ($to_ac_type == 'Bank' && $to_pay_type == 'Cheque') ? ($this->input->post('to_cheque_bank') ?: null) : null;

            $upd = array(
                'entry_date' => $this->input->post('entry_date'),
                'from_ac_type' => $from_ac_type,
                'from_bank_id' => ($from_ac_type == 'Bank') ? ($this->input->post('from_bank_id') ?: null) : null,
                'from_cash_category_id' => ($from_ac_type == 'Cash') ? ($this->input->post('from_cash_category_id') ?: null) : null,
                'from_pay_type' => $from_pay_type,
                'from_cheque_date' => $from_cheque_date,
                'from_cheque_no' => $from_cheque_no,
                'from_cheque_bank' => $from_cheque_bank,
                'from_remarks' => $this->input->post('from_remarks'),
                'to_ac_type' => $to_ac_type,
                'to_bank_id' => ($to_ac_type == 'Bank') ? ($this->input->post('to_bank_id') ?: null) : null,
                'to_cash_category_id' => ($to_ac_type == 'Cash') ? ($this->input->post('to_cash_category_id') ?: null) : null,
                'to_pay_type' => $to_pay_type,
                'to_cheque_date' => $to_cheque_date,
                'to_cheque_no' => $to_cheque_no,
                'to_cheque_bank' => $to_cheque_bank,
                'to_remarks' => $this->input->post('to_remarks'),
                'amount' => $this->input->post('amount'),
                'updated_by' => $this->session->userdata(SESS_HD . 'user_id'),
                'updated_at' => date('Y-m-d H:i:s'),
            );
            $this->db->where('contra_entry_id', $this->input->post('contra_entry_id'));
            $this->db->update('cb_contra_entry_info', $upd);
            redirect('contra-entry');
        }

        // ── DELETE ───────────────────────────────────────────────────
        if ($this->input->post('mode') == 'Delete') {
            $this->db->where('contra_entry_id', $this->input->post('contra_entry_id'));
            $this->db->update('cb_contra_entry_info', array('status' => 'Delete'));
            redirect('contra-entry');
        }

        // Filters (session-persisted so Add/Edit/Delete redirects preserve active filters)
        if ($this->input->post('srch_from_date') !== null) {
            $srch_from_date = $this->input->post('srch_from_date');
            $srch_to_date = $this->input->post('srch_to_date');
            $srch_remarks = trim((string) ($this->input->post('srch_remarks') ?? ''));
            $this->session->set_userdata('srch_contra_from_date', $srch_from_date);
            $this->session->set_userdata('srch_contra_to_date', $srch_to_date);
            $this->session->set_userdata('srch_contra_remarks', $srch_remarks);
        } elseif ($this->session->userdata('srch_contra_from_date') !== null || $this->session->userdata('srch_contra_remarks') !== null) {
            $srch_from_date = $this->session->userdata('srch_contra_from_date') ?: date('Y-m-') . '01';
            $srch_to_date = $this->session->userdata('srch_contra_to_date') ?: date('Y-m-d');
            $srch_remarks = trim((string) ($this->session->userdata('srch_contra_remarks') ?? ''));
        } else {
            $srch_from_date = date('Y-m-') . '01';
            $srch_to_date = date('Y-m-d');
            $srch_remarks = '';
        }
        $data['srch_from_date'] = $srch_from_date;
        $data['srch_to_date'] = $srch_to_date;
        $data['srch_remarks'] = $srch_remarks;

        $w_ce = "ce.status = 'Active'";
        if ($srch_from_date && $srch_to_date) {
            $w_ce .= " AND ce.entry_date BETWEEN '" . $this->db->escape_str($srch_from_date) . "' AND '" . $this->db->escape_str($srch_to_date) . "'";
        }
        if ($srch_remarks !== '') {
            $esc_rem = $this->db->escape_str($srch_remarks);
            $w_ce .= " AND (ce.from_remarks LIKE '%{$esc_rem}%' OR ce.to_remarks LIKE '%{$esc_rem}%')";
        }

        // Fetch Contra Entries
        $sql = "
            SELECT 
                ce.*,
                fb.bank_name AS from_bank_name,
                tb.bank_name AS to_bank_name,
                fcc.category_name AS from_cash_category_name,
                tcc.category_name AS to_cash_category_name
            FROM cb_contra_entry_info ce
            LEFT JOIN company_bank_info fb ON fb.bank_id = ce.from_bank_id
            LEFT JOIN company_bank_info tb ON tb.bank_id = ce.to_bank_id
            LEFT JOIN cash_category fcc ON fcc.cash_category_id = ce.from_cash_category_id
            LEFT JOIN cash_category tcc ON tcc.cash_category_id = ce.to_cash_category_id
            WHERE $w_ce
            ORDER BY ce.entry_date DESC, ce.contra_entry_id DESC
        ";
        $data['record_list'] = $this->db->query($sql)->result_array();

        // Active Banks
        $sql_banks = "SELECT bank_id, bank_name, branch FROM company_bank_info WHERE status = 'Active' ORDER BY bank_name ASC";
        $data['bank_list'] = $this->db->query($sql_banks)->result_array();

        // Active Cash Categories
        $sql_cash = "SELECT cash_category_id, category_name FROM cash_category WHERE status = 'Active' ORDER BY category_name ASC";
        $data['cash_categories'] = $this->db->query($sql_cash)->result_array();

        $data['js'] = 'accounts/contra-entry.inc';

        $this->load->view('page/accounts/contra-entry-list', $data);
    }
}
?>

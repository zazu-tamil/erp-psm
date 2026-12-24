<?php include_once(VIEWPATH . '/inc/header.php'); 
// echo '<pre>';
// print_r($_FILES);
// echo '</pre>';

?>
<section class="content-header">
    <h1>Outward List</h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cubes"></i> Accounts</a></li>
        <li class="active">Outward List</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title text-white">Search Filter</h3>
        </div>
        <div class="box-body">
            <form method="post" action="<?php echo site_url('outward-list') ?>" id="frmsearch">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>From Date</label>
                        <div class="input-group date">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input type="date" class="form-control pull-right" id="srch_from_date" name="srch_from_date"
                                value="<?php echo set_value('srch_from_date', $srch_from_date); ?>" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group col-md-2">
                        <label>To Date</label>
                        <div class="input-group date">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input type="date" class="form-control pull-right" id="srch_to_date" name="srch_to_date"
                                value="<?php echo set_value('srch_to_date', $srch_to_date); ?>" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Search Enquiry No</label>
                        <input type="text" class="form-control" id="srch_enquiry_no" name="srch_enquiry_no"
                            value="<?php echo set_value('srch_enquiry_no', $srch_enquiry_no); ?>"
                            placeholder="Search Enquiry No">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Account Head</label>
                        <?php echo form_dropdown('srch_account_head_id', ['' => 'All'] + $account_head_opt, set_value('srch_account_head_id', $srch_account_head_id ?? ''), 'id="srch_account_head_id" class="form-control select2"'); ?>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Sub Account Head</label>
                        <?php echo form_dropdown('srch_sub_account_head_id', ['' => 'All'] + $sub_account_head_opt, set_value('srch_sub_account_head_id', $srch_sub_account_head_id ?? ''), 'id="srch_sub_account_head_id" class="form-control select2"'); ?>
                    </div>
                    
                    <div class="clearfix"></div>
                    
                    <div class="form-group col-md-3">
                        <label>Account Group</label>
                        <?php echo form_dropdown('srch_account_group_id', ['' => 'All'] + $account_group_opt, set_value('srch_account_group_id', $srch_account_group_id ?? ''), 'id="srch_account_group_id" class="form-control select2"'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Account Type</label>
                        <?php echo form_dropdown('srch_ac_type', ['' => 'All', 'Bank' => 'Bank', 'Cash' => 'Cash'], set_value('srch_ac_type', $srch_ac_type ?? ''), 'id="srch_ac_type" class="form-control" onchange="toggleOutwardFilters()"'); ?>
                    </div>
                    <div class="form-group col-md-2" id="div_srch_bank_type" style="display: <?php echo (!empty($srch_ac_type) && $srch_ac_type == 'Bank') ? 'block' : 'none'; ?>;">
                        <label>Bank Type</label>
                        <?php echo form_dropdown('srch_bank_type', ['' => 'All', 'Online' => 'Online', 'Cheque' => 'Cheque'], set_value('srch_bank_type', $srch_bank_type ?? ''), 'id="srch_bank_type" class="form-control"'); ?>
                    </div>
                    <div class="form-group col-md-2" id="div_srch_cash_category" style="display: <?php echo (!empty($srch_ac_type) && $srch_ac_type == 'Cash') ? 'block' : 'none'; ?>;">
                        <label>Cash Category</label>
                        <?php echo form_dropdown('srch_cash_category_id', ['' => 'All'] + $cash_categories_opt, set_value('srch_cash_category_id', $srch_cash_category_id ?? ''), 'id="srch_cash_category_id" class="form-control select2"'); ?>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Remarks</label>
                        <input type="text" class="form-control" id="srch_remarks" name="srch_remarks"
                            value="<?php echo set_value('srch_remarks', $srch_remarks ?? ''); ?>"
                            placeholder="Search Remarks">
                    </div>

                    <div class="form-group col-md-2 text-left">
                        <br />
                        <button class="btn btn-success" name="btn_show" value="Show"><i class="fa fa-search"></i> Show</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="box box-info">
        <div class="box-header with-border">
            <button type="button" class="btn btn-success mb-1" data-toggle="modal" data-target="#add_modal"><span
                    class="fa fa-plus-circle"></span> Add New </button>

        </div>
        <div class="box-body table-responsive">
            <table class="table table-hover table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th class="text-center">Voucher No</th>
                        <th class="text-center">Enquiry Num </th>
                        <th>Outward Date</th>
                        <th>Account Head</th>
                        <th>Sub Account Head</th>
                        <th>Outward For</th>
                        <th>Amount</th>
                        <th>Remarks</th>
                        <th>Bill Photo</th>
                        <th colspan="3" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($record_list as $j => $ls) { ?>
                        <tr>
                            <td class="text-center"><?php echo ($j + 1 + $sno); ?></td>
                            <td class="text-center"><b><?php echo !empty($ls['vno']) ? str_pad((int)$ls['vno'], 4, '0', STR_PAD_LEFT) : ''; ?></b></td>
                            <td class="text-center">  
                                    <i class="label label-success"><?php echo $ls['tender_details'] ?></i></td>
                            <td><?php echo date('d-m-Y', strtotime($ls['outward_date'])) ?><br />
                                <?php 
                                    $ac_details = '<span class="label label-success">' . $ls['ac_type'] . '</span>';
                                    if ($ls['ac_type'] == 'Bank') {
                                        if (!empty($ls['bank_type'])) {
                                            $ac_details .= ' <span class="label label-info">' . $ls['bank_type'] . '</span>';
                                        }
                                        $ac_details .= '<br>(' . ($ls['bank_name'] ?? '') . ')';
                                        
                                        if ($ls['bank_type'] == 'Cheque' && !empty($ls['cheque_no'])) {
                                            $ac_details .= "<br><small class='text-muted'>Chq: " . htmlspecialchars($ls['cheque_no']);
                                            if(!empty($ls['cheque_date']) && $ls['cheque_date'] != '0000-00-00') {
                                                $ac_details .= " | Dt: " . date('d-m-Y', strtotime($ls['cheque_date']));
                                            }
                                            if(!empty($ls['cheque_bank'])) {
                                                $ac_details .= " | Bk: " . htmlspecialchars($ls['cheque_bank']);
                                            }
                                            if(!empty($ls['cheque_cleared_date']) && $ls['cheque_cleared_date'] != '0000-00-00') {
                                                $ac_details .= " | Clr: " . date('d-m-Y', strtotime($ls['cheque_cleared_date']));
                                            }
                                            $ac_details .= "</small>";
                                        }
                                    } elseif ($ls['ac_type'] == 'Cash' && !empty($ls['category_name'])) {
                                        $ac_details .= '<br>(' . htmlspecialchars($ls['category_name']) . ')';
                                    }
                                    echo $ac_details;
                                ?>
                            </td>
                            <td><?php echo $ls['account_head_name'] ?></td>
                            <td><?php echo $ls['sub_account_head_name'] ?></td>
                            <td><?php echo $ls['out_for'] ?></td>
                            <td><?php echo $ls['amount'] ?></td>
                            <td><?php echo $ls['remarks'] ?></td>
                            <td class="text-center">
                                <?php if (!empty($ls['bill_photo']))
                                    echo "<a href='" . base_url($ls['bill_photo']) . "' target='_blank'>View</a><br><i class='badge'>" . $ls['bill_type'] . "</i>"; ?>
                            </td>

                            <td class="text-center">
                                <?php if (($this->session->userdata(SESS_HD . 'level') == "Admin")) { ?>
                                    <button data-toggle="modal" data-target="#edit_modal"
                                        value="<?php echo $ls['cash_outward_id'] ?>" class="edit_record btn btn-primary btn-xs"
                                        title="Edit"><i class="fa fa-edit"></i></button>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo site_url('print-voucher/' . $ls['cash_outward_id']); ?>"
                                    target="_blank" class="btn btn-info btn-xs" title="Print Voucher"><i
                                        class="fa fa-print"></i></a>
                            </td>

                            <td class="text-center">
                                <?php if (($this->session->userdata(SESS_HD . 'level') == "Admin")) { ?>
                                    <button value="<?php echo $ls['cash_outward_id'] ?>" class="del_record btn btn-danger btn-xs"
                                        title="Delete"><i class="fa fa-remove"></i></button>
                                <?php } ?>
                            </td>

                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>

            <div class="modal fade" id="add_modal" role="dialog" aria-labelledby="scrollmodalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <form method="post" action="" id="frmadd" enctype="multipart/form-data">
                            <div class="modal-header">

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <h3 class="modal-title" id="scrollmodalLabel">Add Cash Outward Info</h3>
                                <input type="hidden" name="mode" value="Add" />
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Date</label>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input class="form-control" type="date" name="outward_date"
                                                id="outward_date" value="<?php echo date('Y-m-d'); ?>" required="true" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Company</label>
                                        <?php echo form_dropdown('company_id',$company_name_opt, set_value('company_id', 1), 'id="company_id" class="form-control select2" required'); ?>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Tender Enquiry Id</label>
                                        <input type="text" class="form-control" id="tender_enquiry_id"
                                            value="<?php echo set_value('tender_enquiry_id'); ?>"
                                            placeholder="Search Enquiry No">
                                        <input type="hidden" name="tender_enquiry_id" id="tender_enquiry_hidden">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Account Group</label>
                                        <?php echo form_dropdown('ac_type', array('' => 'Select') + $ac_type_opt, set_value('ac_type'), ' id="ac_type" class="form-control" required="true"'); ?>
                                    </div>
                                    <div class="form-group col-md-6" id="bank_type_div" style="display: none;">
                                        <label>Bank Type <span class="text-red">*</span></label><br>
                                        <label class="radio-inline">
                                            <input type="radio" name="bank_type" value="Online"> Online
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="bank_type" value="Cheque"> Cheque
                                        </label>
                                    </div>
                                    <div class="form-group col-md-6" id="bank_div" style="display: none;">
                                        <label>Bank <span class="text-red">*</span></label>
                                        <?php echo form_dropdown('bank_id', array('' => 'Select Bank') + $bank_opt, set_value('bank_id'), ' id="bank_id" class="form-control select2"'); ?>
                                    </div>
                                    <div class="form-group col-md-6" id="cash_category_div" style="display: none;">
                                        <label>Cash Category <span class="text-red">*</span></label>
                                        <?php echo form_dropdown('cash_category_id', array('' => 'Select Cash Category') + $cash_categories_opt, set_value('cash_category_id'), ' id="cash_category_id" class="form-control select2"'); ?>
                                    </div>
                                    <div id="cheque_details_div" style="display: none;">
                                        <div class="form-group col-md-6">
                                            <label>Cheque Date <span class="text-red">*</span></label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input class="form-control" type="date" name="cheque_date" id="cheque_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque No <span class="text-red">*</span></label>
                                            <input class="form-control" type="text" name="cheque_no" id="cheque_no" placeholder="Ex: 0001">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque Bank <span class="text-red">*</span></label>
                                            <input class="form-control" type="text" name="cheque_bank" id="cheque_bank" placeholder="Ex: SBI / NBB / BBK">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque Cleared Date <span class="text-red">*</span></label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input class="form-control" type="date" name="cheque_cleared_date" id="cheque_cleared_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Account Head</label>
                                        <?php echo form_dropdown('account_head_id', array('' => 'Select') + $account_head_opt, set_value('account_head_id'), ' id="account_head_id" class="form-control" required="true"'); ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Sub-Account Head</label>
                                        <?php echo form_dropdown('sub_account_head_id', array('' => 'Select'), set_value('sub_account_head_id'), ' id="sub_account_head_id" class="form-control" required="true"'); ?>
                                    </div> 
                                    <div class="form-group col-md-6">
                                        <label>Amount</label>
                                        <input class="form-control text-right" type="number" step="any" name="amount"
                                            id="amount" value="">
                                    </div> 
                                    <div class="form-group col-md-6">
                                        <label>Bill Photo Upload</label>
                                        <input class="form-control" type="file" name="bill_photo" id="bill_photo" acc accept="image/*">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Bill Type</label>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="bill_type" value="Tax" checked="true" /> Tax
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="bill_type" value="Non-Tax" /> Non-Tax
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-4 hide">
                                        <label>Status</label>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="Active" checked="true" />
                                                Active
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="InActive" /> InActive
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Remarks</label>
                                        <?php echo form_textarea('remarks', '', 'class="form-control" id="remarks"') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <input type="submit" name="Save" value="Save" class="btn btn-primary" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="edit_modal" role="dialog" aria-labelledby="scrollmodalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <form method="post" action="" id="frmedit" enctype="multipart/form-data">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <h3 class="modal-title" id="scrollmodalLabel">Edit Cash Outward Info</h3>
                                <input type="hidden" name="mode" value="Edit" />
                                <input type="hidden" name="cash_outward_id" id="cash_outward_id" />
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Date</label>
                                        <div class="input-group date">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input class="form-control" type="date" name="outward_date"
                                                id="edit_outward_date" value="" required="true" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Company</label>
                                        <?php echo form_dropdown('company_id',  $company_name_opt, set_value('company_id'), 'id="company_id" class="form-control select2" required'); ?>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Tender Enquiry Id</label>
                                        <input type="text" class="form-control" id="edit_tender_enquiry_id"
                                            placeholder="Search Enquiry No">
                                        <input type="hidden" name="tender_enquiry_id" id="edit_tender_enquiry_hidden">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Account Group</label>
                                        <?php echo form_dropdown('ac_type', array('' => 'Select') + $ac_type_opt, set_value('ac_type'), ' id="ac_type" class="form-control" required="true"'); ?>
                                    </div>
                                    <div class="form-group col-md-6" id="edit_bank_type_div" style="display: none;">
                                        <label>Bank Type <span class="text-red">*</span></label><br>
                                        <label class="radio-inline">
                                            <input type="radio" name="bank_type" value="Online"> Online
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="bank_type" value="Cheque"> Cheque
                                        </label>
                                    </div>
                                    <div class="form-group col-md-6" id="edit_bank_div" style="display: none;">
                                        <label>Bank <span class="text-red">*</span></label>
                                        <?php echo form_dropdown('bank_id', array('' => 'Select Bank') + $bank_opt, set_value('bank_id'), ' id="bank_id" class="form-control select2"'); ?>
                                    </div>
                                    <div class="form-group col-md-6" id="edit_cash_category_div" style="display: none;">
                                        <label>Cash Category <span class="text-red">*</span></label>
                                        <?php echo form_dropdown('cash_category_id', array('' => 'Select Cash Category') + $cash_categories_opt, set_value('cash_category_id'), ' id="cash_category_id" class="form-control select2"'); ?>
                                    </div>
                                    <div id="edit_cheque_details_div" style="display: none;">
                                        <div class="form-group col-md-6">
                                            <label>Cheque Date <span class="text-red">*</span></label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input class="form-control" type="date" name="cheque_date" id="edit_cheque_date" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque No <span class="text-red">*</span></label>
                                            <input class="form-control" type="text" name="cheque_no" id="edit_cheque_no" placeholder="Ex: 0001">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque Bank <span class="text-red">*</span></label>
                                            <input class="form-control" type="text" name="cheque_bank" id="edit_cheque_bank" placeholder="Ex: SBI / NBB / BBK">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Cheque Cleared Date <span class="text-red">*</span></label>
                                            <div class="input-group date">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input class="form-control" type="date" name="cheque_cleared_date" id="edit_cheque_cleared_date" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Account Head</label>
                                        <?php echo form_dropdown('account_head_id', array('' => 'Select') + $account_head_opt, set_value('account_head_id'), ' id="account_head_id" class="form-control" required="true"'); ?>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Sub-Account Head</label>
                                        <?php echo form_dropdown('sub_account_head_id', array('' => 'Select'), set_value('sub_account_head_id'), ' id="sub_account_head_id" class="form-control" required="true"'); ?>
                                    </div> 
                                    <div class="form-group col-md-6">
                                        <label>Amount</label>
                                        <input class="form-control text-right" type="number" step="any" name="amount"
                                            id="amount" value="">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Bill Photo Upload</label>
                                        <input class="form-control" type="file" name="bill_photo" id="bill_photo">
                                        <input class="form-control" type="hidden" name="bill_photo_path"
                                            id="bill_photo_path">
                                    </div> 
                                    <div class="form-group col-md-6">
                                        <label>Bill Type</label>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="bill_type" value="Tax" checked="true" /> Tax
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="bill_type" value="Non-Tax" /> Non-Tax
                                            </label>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group col-md-4 hide">
                                        <label>Status</label>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="Active" checked="true" />
                                                Active
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="InActive" /> InActive
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Remarks</label>
                                        <?php echo form_textarea('remarks', '', 'class="form-control" id="remarks"') ?>
                                    </div>

                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <input type="submit" name="Save" value="Update" class="btn btn-primary" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="form-group col-sm-6">
                <label>Total Records : <?php echo $total_records; ?></label>
            </div>
            <div class="form-group col-sm-6">
                <?php echo $pagination; ?>
            </div>
        </div>
        <!-- /.box-footer-->
    </div>
    <!-- /.box -->

</section>
<!-- /.content -->
<script>
    function toggleOutwardFilters() {
        var ac_type = document.getElementById('srch_ac_type').value;
        if (ac_type === 'Bank') {
            document.getElementById('div_srch_bank_type').style.display = 'block';
            document.getElementById('div_srch_cash_category').style.display = 'none';
            document.getElementById('srch_cash_category_id').value = '';
        } else if (ac_type === 'Cash') {
            document.getElementById('div_srch_bank_type').style.display = 'none';
            document.getElementById('div_srch_cash_category').style.display = 'block';
            document.getElementById('srch_bank_type').value = '';
        } else {
            document.getElementById('div_srch_bank_type').style.display = 'none';
            document.getElementById('div_srch_cash_category').style.display = 'none';
            document.getElementById('srch_bank_type').value = '';
            document.getElementById('srch_cash_category_id').value = '';
        }
    }


</script>
<?php include_once(VIEWPATH . 'inc/footer.php'); ?>
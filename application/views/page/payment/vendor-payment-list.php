<?php include_once(VIEWPATH . '/inc/header.php');

// echo '<pre>';
// print_r($_POST);
// echo '</pre>'; 

?>

<section class="content-header">
    <h1><?php echo $title; ?></h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-cubes"></i> Master</a></li>
        <li class="active"><?php echo $title; ?></li>
    </ol>
</section>

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Pass vendor data to JS for balance auto-load -->
<script>
    var vendorOpt = <?php echo json_encode($vendor_opt); ?>;
    var preselectedVendorId = <?php echo json_encode($srch_vendor_id); ?>;
</script>

<!-- Main content -->
<section class="content">

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <!-- Search Filter Box -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title text-white">Search Filter</h3>
        </div>
        <div class="box-body">
            <form method="post" action="<?php echo site_url('vendor-payment-list'); ?>" id="frmsearch">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Vendor</label>
                        <?php echo form_dropdown('srch_vendor_id', ['' => 'All'] + $vendor_opt, $srch_vendor_id, 'id="srch_vendor_id" class="form-control select2"'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="srch_enquiry_no">Our Enquiry No</label>
                        <input type="text" name="srch_enquiry_no" id="srch_enquiry_no" class="form-control"
                            value="<?php echo set_value('srch_enquiry_no', $srch_enquiry_no ?? ''); ?>"
                            placeholder="Search the Our Enquiry No">
                        <input type="hidden" name="tender_enquiry_id_value_id" id="tender_enquiry_id_value_id"
                            class="tender_enquiry_id_value_id"
                            value="<?php echo set_value('tender_enquiry_id_value_id', $tender_enquiry_id_value_id ?? ''); ?>">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="srch_voucher_no">Voucher No</label>
                        <input type="text" name="srch_voucher_no" id="srch_voucher_no" class="form-control"
                            value="<?php echo set_value('srch_voucher_no', $srch_voucher_no ?? ''); ?>"
                            placeholder="Search Voucher No">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="srch_bill_no">Bill No</label>
                        <input type="text" name="srch_bill_no" id="srch_bill_no" class="form-control"
                            value="<?php echo set_value('srch_bill_no', $srch_bill_no ?? ''); ?>"
                            placeholder="Search Bill No">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="srch_payment_mode">Payment Mode</label>
                        <?php echo form_dropdown('srch_payment_mode', ['' => 'All', 'Cash' => 'Cash', 'Bank' => 'Bank'], $srch_payment_mode ?? '', 'id="srch_payment_mode" class="form-control" onchange="togglePaymentModeFilters()"'); ?>
                    </div>
                    <div class="form-group col-md-2 srch_payment_type_div" style="display: <?php echo (($srch_payment_mode ?? '') == 'Bank') ? 'block' : 'none'; ?>;">
                        <label for="srch_payment_type">Payment Type</label>
                        <?php echo form_dropdown('srch_payment_type', ['' => 'All', 'Online' => 'Online', 'Cheque' => 'Cheque'], $srch_payment_type ?? '', 'id="srch_payment_type" class="form-control"'); ?>
                    </div>
                    <div class="form-group col-md-2 srch_bank_div" style="display: <?php echo (($srch_payment_mode ?? '') == 'Bank') ? 'block' : 'none'; ?>;">
                        <label>Bank</label>
                        <?php echo form_dropdown('srch_bank_id', ['' => 'All'] + $bank_opt, $srch_bank_id ?? '', 'id="srch_bank_id" class="form-control"'); ?>
                    </div>
                    <div class="form-group col-md-2 srch_cash_category_div" style="display: <?php echo (($srch_payment_mode ?? '') == 'Cash') ? 'block' : 'none'; ?>;">
                        <label>Cash Category</label>
                        <?php echo form_dropdown('srch_cash_category_id', ['' => 'All'] + $cash_categories_opt, $srch_cash_category_id ?? '', 'id="srch_cash_category_id" class="form-control"'); ?>
                    </div>

                    <div class="form-group col-md-2 text-left">
                        <br>
                        <button type="submit" class="btn btn-success"><i class="fa fa-search"></i> Show</button>
                    </div>
                </div>
            </form>
            <script>
                function togglePaymentModeFilters() {
                    var mode = document.getElementById('srch_payment_mode').value;
                    var typeDiv = document.querySelector('.srch_payment_type_div');
                    var bankDiv = document.querySelector('.srch_bank_div');
                    var cashDiv = document.querySelector('.srch_cash_category_div');
                    
                    if (mode === 'Bank') {
                        if(typeDiv) typeDiv.style.display = 'block';
                        if(bankDiv) bankDiv.style.display = 'block';
                        if(cashDiv) {
                            cashDiv.style.display = 'none';
                            document.getElementById('srch_cash_category_id').value = '';
                        }
                    } else if (mode === 'Cash') {
                        if(cashDiv) cashDiv.style.display = 'block';
                        if(typeDiv) {
                            typeDiv.style.display = 'none';
                            document.getElementById('srch_payment_type').value = '';
                        }
                        if(bankDiv) {
                            bankDiv.style.display = 'none';
                            document.getElementById('srch_bank_id').value = '';
                        }
                    } else {
                        if(typeDiv) {
                            typeDiv.style.display = 'none';
                            document.getElementById('srch_payment_type').value = '';
                        }
                        if(bankDiv) {
                            bankDiv.style.display = 'none';
                            document.getElementById('srch_bank_id').value = '';
                        }
                        if(cashDiv) {
                            cashDiv.style.display = 'none';
                            document.getElementById('srch_cash_category_id').value = '';
                        }
                    }
                }
            </script>
        </div>
    </div>



    <!-- Main List Box -->
    <div class="box box-success">
        <div class="box-header with-border">
            <button type="button" class="btn btn-success mb-1" data-toggle="modal" data-target="#add_modal">
                <span class="fa fa-plus-circle"></span> Add New
            </button>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-hover table-bordered" id="company_list">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th class="text-center">Voucher No</th>
                        <th>Date</th>
                        <th>Enquiry No</th>
                        <th>Bill No</th>
                        <th>Vendor Name</th>
                        <th>Payment Mode</th>
                        <th class="text-right">Amount</th>
                        <th colspan="3" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($record_list as $j => $ls): ?>
                        <tr>
                            <td class="text-center"><?php echo (($sno ?? 0) + $j + 1); ?></td>
                            <td class="text-center">
                                <b><?php echo !empty($ls['payment_no']) ? str_pad((int) $ls['payment_no'], 4, '0', STR_PAD_LEFT) : '-'; ?></b>
                            </td>
                            <td><?php echo $ls['payment_date'] ?? ''; ?></td>
                            <td><?php echo !empty($ls['enquiry_nos']) ? $ls['enquiry_nos'] : '-'; ?></td>
                            <td><?php echo !empty($ls['bill_nos']) ? $ls['bill_nos'] : '-'; ?></td>
                            <td><?php echo $ls['vendor_name'] ?? ''; ?></td>
                            <td>
                                <?php if ($ls['payment_mode'] == 'Bank'): ?>
                                    <span class="label label-success"><?php echo $ls['payment_mode']; ?></span>
                                    <?php if (!empty($ls['payment_type'])): ?>
                                        <span class="label label-info"><?php echo $ls['payment_type']; ?></span>
                                    <?php endif; ?>
                                    <br>(<?php echo $ls['bank_name'] ?? ''; ?>)
                                    <?php if ($ls['payment_type'] == 'Cheque' && !empty($ls['cheque_no'])): ?>
                                        <br><small class='text-muted'>Chq: <?php echo htmlspecialchars($ls['cheque_no']); ?>
                                        <?php if(!empty($ls['cheque_date']) && $ls['cheque_date'] != '0000-00-00'): ?> | Dt: <?php echo date('d-m-Y', strtotime($ls['cheque_date'])); ?><?php endif; ?>
                                        <?php if(!empty($ls['cheque_bank'])): ?> | Bk: <?php echo htmlspecialchars($ls['cheque_bank']); ?><?php endif; ?>
                                        </small>
                                    <?php endif; ?>
                                <?php elseif ($ls['payment_mode'] == 'Cash'): ?>
                                    <span class="label label-success"><?php echo $ls['payment_mode']; ?></span>
                                    <?php if (!empty($ls['category_name'])): ?>
                                        <br>(<?php echo htmlspecialchars($ls['category_name']); ?>)
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-right"><?php echo number_format((float) ($ls['amount'] ?? 0), 3); ?></td>

                            <td class="text-center">
                                <a href="<?php echo site_url('vendor-payment-print/' . ($ls['vendor_payment_id'] ?? '')); ?>"
                                    target="_blank" class="btn btn-info btn-xs" title="Print Voucher">
                                    <i class="fa fa-print"></i>
                                </a>
                            </td>

                            <td class="text-center">
                                <button type="button" data-toggle="modal" data-target="#edit_modal"
                                    data-id="<?php echo $ls['vendor_payment_id'] ?? ''; ?>"
                                    data-customer-id="<?php echo $ls['customer_id'] ?? ''; ?>"
                                    class="edit_record btn btn-primary btn-xs" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <button type="button" value="<?php echo $ls['vendor_payment_id'] ?? ''; ?>"
                                    class="del_record btn btn-danger btn-xs" title="Delete">
                                    <i class="fa fa-remove"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($record_list)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted">No records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="box-footer">
            <div class="form-group col-sm-6">
                <label>Total Records : <?php echo $total_records; ?></label>
            </div>
            <div class="form-group col-sm-6">
                <?php echo $pagination; ?>
            </div>
        </div>
    </div>


    <!-- ===================== ADD MODAL ===================== -->
    <div class="modal fade" id="add_modal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="post" action="<?php echo site_url('vendor-payment-list'); ?>" id="frmadd"
                    enctype="multipart/form-data">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h3 class="modal-title" id="addModalLabel"><strong>Add Vendor Payment</strong></h3>
                        <input type="hidden" name="mode" value="Add" />
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label>Search Enquiry No</label>
                                <div class="input-group">
                                    <input type="text" name="srch_enq_no" id="add_srch_enq_no"
                                        class="form-control srch_enq_id" placeholder="Search Enquiry No..."
                                        autocomplete="off">
                                    <input type="hidden" name="tender_enquiry_id" id="add_tender_enquiry_id" value="">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default" id="add_clear_enq_btn"
                                            title="Clear Enquiry Filter">
                                            <i class="fa fa-times text-danger"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Payment Date <span class="text-red">*</span></label>
                                <input type="date" name="payment_date" id="add_payment_date" class="form-control"
                                    required value="<?php echo date('Y-m-d') ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Vendor <span class="text-red">*</span></label>
                                <?php echo form_dropdown('vendor_id', ['' => 'Select Vendor'] + $vendor_opt, set_value('vendor_id'), 'id="add_vendor_id" class="form-control select2" required="true" style="width:100%"'); ?>
                            </div>
                        </div>

                        <!-- Vendor Balance Summary (inside Add Modal) -->
                        <div id="add_vendor_balance_panel" style="display:none; margin-bottom:12px;">
                            <div
                                style="background:#f0f4ff; border:1px solid #c5cae9; border-radius:6px; padding:8px 14px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                                <span style="font-size:12px; font-weight:700; color:#1a237e;">
                                    <i class="fa fa-bar-chart"></i>&nbsp; Current Balance
                                    (<span id="add_bal_vendor_name" style="color:#283593;"></span>) :
                                </span>
                                <span id="add_bal_current"
                                    style="font-size:20px; font-weight:800; color:#c62828;">0.000</span>
                                <span id="add_bal_current_label"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Payment Mode <span class="text-red">*</span></label>
                                <?php echo form_dropdown('payment_mode', ['' => 'Select Receipt Mode', 'Cash' => 'Cash', 'Bank' => 'Bank'], set_value('payment_mode'), 'id="add_payment_mode" class="form-control" required="true"'); ?>
                            </div>
                            <div class="form-group col-md-4" id="add_payment_type_container">
                                <label>Payment Type</label><br>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_type" value="Online"> Online
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_type" value="Cheque">Cheque
                                </label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6" id="add_bank_div" style="display:none;">
                                <label>Select Bank <span class="text-red">*</span></label>
                                <?php echo form_dropdown('bank_id', ['' => 'Select Bank'] + $bank_opt, set_value('bank_id'), 'id="add_bank_id" class="form-control"'); ?>
                            </div>
                            <div class="form-group col-md-6" id="add_cash_category_div" style="display:none;">
                                <label>Cash Category <span class="text-red">*</span></label>
                                <?php echo form_dropdown('cash_category_id', ['' => 'Select Cash Category'] + $cash_categories_opt, set_value('cash_category_id'), 'id="add_cash_category_id" class="form-control"'); ?>
                            </div>
                            <div id="add_payment_type_div" style="display:none;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque Date <span class="text-red">*</span></label>
                                        <input type="date" name="cheque_date" id="add_cheque_date" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque No <span class="text-red">*</span></label>
                                        <input type="text" name="cheque_no" id="add_cheque_no" class="form-control"
                                            placeholder="Ex: 0001 ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque Bank <span class="text-red">*</span></label>
                                        <input type="text" name="cheque_bank" id="add_cheque_bank" class="form-control"
                                            placeholder="Ex: SBI">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Opening Balance Panel (Bank / Cash as of Payment Date) -->
                        <div id="add_account_balance_panel" style="display:none; margin-bottom:14px;">
                            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:6px; padding:10px 14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                                <div>
                                    <span style="font-size:13px; font-weight:700; color:#166534;">
                                        <i class="fa fa-university" id="add_acc_icon"></i>&nbsp; <span id="add_acc_bal_title">Opening Balance</span>
                                        (<span id="add_acc_bal_name" style="color:#15803d;"></span> as of <span id="add_acc_bal_date"></span>) :
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span id="add_acc_bal_amount" style="font-size:20px; font-weight:800; color:#16a34a;">0.000</span>
                                    <span style="font-size:12px; font-weight:700; color:#166534;">BHD</span>
                                    <div id="add_acc_bal_status"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea name="remarks" id="add_remarks" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Status</label><br>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="Active" checked> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="InActive"> InActive
                                </label>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Amount <span class="text-red">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="any" name="amount" id="add_grand_total_amount"
                                        class="form-control text-right" placeholder="0.000">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-warning btn-sm" id="add_auto_allocate_btn"
                                            title="Auto allocate payment oldest bill first"
                                            style="height:34px; white-space:nowrap;">
                                            <i class="fa fa-magic"></i> Auto Allocate
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-3" style="display: none;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px; cursor: pointer;">
                                    <input type="checkbox" name="is_without_bill" id="add_is_without_bill" value="1">
                                    Without Bill Amount
                                </label>
                                <input type="text" name="without_bill_amount" id="add_without_bill_amount"
                                    class="form-control text-right" placeholder="0.000" style="display: none;">
                            </div>
                        </div>
                        <div id="add_allocate_info" style="display:none; margin-bottom:8px;">
                            <div
                                style="background:#fffde7; border:1px solid #f9a825; border-radius:5px; padding:7px 14px; font-size:13px;">
                                <i class="fa fa-info-circle text-warning"></i>
                                &nbsp;<strong id="add_allocate_msg"></strong>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="add_vendor_payment_list_table">
                                <thead class="bg-info">
                                    <tr>
                                        <th class="text-center" style="width:40px;">
                                            <input type="checkbox" id="add_select_all_items">
                                        </th>
                                        <th>Date</th>
                                        <th>Bill No</th>
                                        <th>Enquiry No</th>
                                        <th>Bill Type</th>
                                        <th class="text-right">Bill Amount</th>
                                        <th>Pay Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="add_item_container"></tbody>
                                <tfoot id="add_alloc_tfoot" style="display:none;">
                                    <tr style="background:#e8f5e9; font-weight:bold;">
                                        <td colspan="5" class="text-right">Total Auto Allocated :</td>
                                        <td></td>
                                        <td class="text-right text-success" id="add_alloc_total">0.000</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fa fa-times"></i> Cancel
                        </button>
                        <input type="submit" name="Save" value="Save" class="btn btn-primary" />
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit_modal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form method="post" action="<?php echo site_url('vendor-payment-list'); ?>" id="frmedit"
                    enctype="multipart/form-data">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h3 class="modal-title" id="editModalLabel"><strong>Edit Vendor Payment</strong></h3>
                        <input type="hidden" name="mode" value="Edit" />
                        <input type="hidden" name="vendor_payment_id" id="edit_vendor_payment_id" value="" />
                    </div>
                    <div class="modal-body">


                        <div class="row">
                            <div class="form-group col-md-4">
                                <label>Search Enquiry No</label>
                                <div class="input-group">
                                    <input type="text" name="srch_enq_no" id="edit_srch_enq_no"
                                        class="form-control srch_enq_id" placeholder="Search Enquiry No..."
                                        autocomplete="off">
                                    <input type="hidden" name="tender_enquiry_id" id="edit_tender_enquiry_id" value="">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default" id="edit_clear_enq_btn"
                                            title="Clear Enquiry Filter">
                                            <i class="fa fa-times text-danger"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Payment Date <span class="text-red">*</span></label>
                                <input type="date" name="payment_date" id="edit_payment_date" class="form-control"
                                    required value="<?php echo date('Y-m-d') ?>">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Vendor <span class="text-red">*</span></label>
                                <?php echo form_dropdown('vendor_id', ['' => 'Select Vendor'] + $vendor_opt, set_value('vendor_id'), 'id="edit_vendor_id" class="form-control select2" required="true" style="width:100%"'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Payment Mode <span class="text-red">*</span></label>
                                <?php echo form_dropdown('payment_mode', ['' => 'Select Payment Mode', 'Cash' => 'Cash', 'Bank' => 'Bank'], set_value('payment_mode'), 'id="edit_payment_mode" class="form-control" required="true"'); ?>
                            </div>
                            <div class="form-group col-md-4" id="edit_payment_type_container">
                                <label>Payment Type</label><br>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_type" value="Online"> Online
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_type" value="Cheque">Cheque
                                </label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6" id="edit_bank_div" style="display:none;">
                                <label>Select Bank <span class="text-red">*</span></label>
                                <?php echo form_dropdown('bank_id', ['' => 'Select Bank'] + $bank_opt, set_value('bank_id'), 'id="edit_bank_id" class="form-control"'); ?>
                            </div>
                            <div class="form-group col-md-6" id="edit_cash_category_div" style="display:none;">
                                <label>Cash Category <span class="text-red">*</span></label>
                                <?php echo form_dropdown('cash_category_id', ['' => 'Select Cash Category'] + $cash_categories_opt, set_value('cash_category_id'), 'id="edit_cash_category_id" class="form-control"'); ?>
                            </div>
                            <div id="edit_payment_type_div" style="display:none;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque Date <span class="text-red">*</span></label>
                                        <input type="date" name="cheque_date" id="edit_cheque_date"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque No <span class="text-red">*</span></label>
                                        <input type="text" name="cheque_no" id="edit_cheque_no" class="form-control"
                                            placeholder="Ex: 0001 ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cheque Bank <span class="text-red">*</span></label>
                                        <input type="text" name="cheque_bank" id="edit_cheque_bank" class="form-control"
                                            placeholder="Ex: SBI">
                                    </div>
                                </div>
                            </div>


                        </div>

                        <!-- Account Opening Balance Panel (Bank / Cash as of Payment Date) -->
                        <div id="edit_account_balance_panel" style="display:none; margin-bottom:14px;">
                            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:6px; padding:10px 14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                                <div>
                                    <span style="font-size:13px; font-weight:700; color:#166534;">
                                        <i class="fa fa-university" id="edit_acc_icon"></i>&nbsp; <span id="edit_acc_bal_title">Opening Balance</span>
                                        (<span id="edit_acc_bal_name" style="color:#15803d;"></span> as of <span id="edit_acc_bal_date"></span>) :
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span id="edit_acc_bal_amount" style="font-size:20px; font-weight:800; color:#16a34a;">0.000</span>
                                    <span style="font-size:12px; font-weight:700; color:#166534;">BHD</span>
                                    <div id="edit_acc_bal_status"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea name="remarks" id="edit_remarks" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-3">
                                <label>Status</label><br>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="Active" checked> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="InActive"> InActive
                                </label>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Amount <span class="text-red">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="amount" id="edit_grand_total_amount"
                                        class="form-control text-right" placeholder="0.000">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-warning btn-sm" id="edit_auto_allocate_btn"
                                            title="Auto allocate payment oldest bill first"
                                            style="height:34px; white-space:nowrap;">
                                            <i class="fa fa-magic"></i> Auto Allocate
                                        </button>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group col-md-3" style="display: none;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px; cursor: pointer;">
                                    <input type="checkbox" name="is_without_bill" id="edit_is_without_bill" value="1">
                                    Without Bill Amount
                                </label>
                                <input type="text" name="without_bill_amount" id="edit_without_bill_amount"
                                    class="form-control text-right" placeholder="0.000" style="display: none;">
                            </div>
                        </div>

                        <br>
                        <!-- Auto Allocate Info Panel -->
                        <div id="edit_allocate_info" style="display:none; margin-bottom:8px;">
                            <div
                                style="background:#fffde7; border:1px solid #f9a825; border-radius:5px; padding:7px 14px; font-size:13px;">
                                <i class="fa fa-info-circle text-warning"></i>
                                &nbsp;<strong id="edit_allocate_msg"></strong>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="eidt_vendor_payment_list">
                                <thead class="bg-info">
                                    <tr>
                                        <th class="text-center">
                                            <input type="checkbox" id="edit_select_all_items">
                                        </th>
                                        <th>Date</th>
                                        <th>Bill No</th>
                                        <th>Enquiry No</th>
                                        <th>Bill Type</th>
                                        <th class="text-right">Bill Amount</th>
                                        <th>Pay Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="edit_item_container"></tbody>
                                <tfoot id="edit_alloc_tfoot" style="display:none;">
                                    <tr style="background:#e8f5e9; font-weight:bold;">
                                        <td colspan="5" class="text-right">Total Auto Allocated :</td>
                                        <td></td>
                                        <td class="text-right text-success" id="edit_alloc_total">0.000</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fa fa-times"></i> Cancel
                        </button>
                        <input type="submit" name="Update" value="Update" class="btn btn-primary" />
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>

<?php include_once(VIEWPATH . '/inc/footer.php'); ?>
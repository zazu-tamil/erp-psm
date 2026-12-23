<!-- Select2 -->
<script src="<?php echo base_url() ?>asset/bower_components/select2/dist/js/select2.full.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url() ?>asset/bower_components/select2/dist/css/select2.min.css">
<!-- bootstrap datepicker -->
<link rel="stylesheet" href="<?php echo base_url() ?>asset/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
<!-- bootstrap datepicker -->
<script src="<?php echo base_url() ?>asset/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="<?php echo base_url() ?>asset/bower_components/excelexport.js"></script>  
<script>
jQuery(function($) { 
    $(".select2").select2({
        width: "100%"
    });
    $(".btnexp").click(function() {
        var ee = excelExport("statement-table").parseToCSV().parseToXLS('Cash Statement'); 
        location.href = ee.getXLSDataURI();
    });

    var cashOpDates = <?php echo !empty($cash_op_dates) ? json_encode($cash_op_dates) : '{}'; ?>;

    $('#srch_cash_category_id').on('change', function() {
        var selected = $(this).val();
        var key = selected ? ('cat_' + selected) : 'all';
        var opDate = cashOpDates[key] || cashOpDates['general'] || cashOpDates['all'] || '';
        if (opDate) {
            $('#srch_from_date, #srch_to_date').attr('min', opDate);
            var currentFrom = $('#srch_from_date').val();
            if (!currentFrom || currentFrom < opDate) {
                $('#srch_from_date').val(opDate);
            }
            var currentTo = $('#srch_to_date').val();
            if (!currentTo || currentTo < opDate) {
                $('#srch_to_date').val(opDate);
            }
        } else {
            $('#srch_from_date, #srch_to_date').removeAttr('min');
        }
    });

    $(document).on('click', '.btn-edit-pc-stmt', function() {
        var tr_type = $(this).data('tr-type');
        var record_id = $(this).data('id');

        $.ajax({
            url: '<?php echo site_url("PettyCash/get_petty_cash_statement_record_ajax"); ?>',
            type: 'POST',
            data: { tr_type: tr_type, record_id: record_id },
            dataType: 'json',
            success: function(res) {
                if (!res || !res.status) {
                    alert(res && res.message ? res.message : 'Unable to load record.');
                    return;
                }
                var d = res.data;
                $('#pc_stmt_tr_type').val(d.tr_type);
                $('#pc_stmt_record_id').val(d.record_id);
                $('#pc_stmt_disp_tr_type').text(d.tr_type);
                $('#pc_stmt_disp_party').text(d.party_name || '-');
                $('#pc_stmt_ref_no').val(d.ref_no || '');
                $('#pc_stmt_tr_date').val(d.tr_date || '');
                $('#pc_stmt_cash_category_id').val(d.cash_category_id || '');
                $('#pc_stmt_remarks').val(d.remarks || '');

                $('#pc_stmt_amount').val(parseFloat(d.amount || 0).toFixed(3));
                if (d.has_bill_allocations) {
                    $('#pc_stmt_amount').prop('readonly', true);
                    $('#pc_stmt_amount_note').show();
                } else {
                    $('#pc_stmt_amount').prop('readonly', false);
                    $('#pc_stmt_amount_note').hide();
                }

                if (d.full_edit_url) {
                    $('#pc_stmt_full_edit_link').attr('href', d.full_edit_url).show();
                } else {
                    $('#pc_stmt_full_edit_link').hide();
                }

                $('#pcStmtEditModal').modal('show');
            },
            error: function() {
                alert('Error fetching record details.');
            }
        });
    });

    $('#frmPcStmtEdit').on('submit', function(e) {
        e.preventDefault();
        $('#btnPcStmtSave').prop('disabled', true);
        $.ajax({
            url: '<?php echo site_url("PettyCash/update_petty_cash_statement_record_ajax"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                $('#btnPcStmtSave').prop('disabled', false);
                if (res && res.status) {
                    $('#pcStmtEditModal').modal('hide');
                    alert(res.message || 'Record updated successfully.');
                    $('#frmsearch').submit();
                } else {
                    alert(res && res.message ? res.message : 'Failed to update record.');
                }
            },
            error: function() {
                $('#btnPcStmtSave').prop('disabled', false);
                alert('Error saving record.');
            }
        });
    });
});
</script>

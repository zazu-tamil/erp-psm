<!-- bootstrap datepicker -->
<link rel="stylesheet" href="<?php echo base_url() ?>asset/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
<!-- bootstrap datepicker -->
<script src="<?php echo base_url() ?>asset/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="<?php echo base_url() ?>asset/bower_components/excelexport.js"></script>  
<script>
jQuery(function($) { 
    $(".btnexp").click(function() {
        var ee = excelExport("statement-table").parseToCSV().parseToXLS('Cash In & Out Statement'); 
        location.href = ee.getXLSDataURI();
    });

    var bankOpDates = <?php echo !empty($bank_op_dates) ? json_encode($bank_op_dates) : '{}'; ?>;

    $('#srch_bank_cash').on('change', function() {
        var selected = $(this).val();
        var opDate = bankOpDates[selected] || bankOpDates['general'] || bankOpDates['all'] || '';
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

    function toggleStmtCheque(type) {
        if (type && type.toLowerCase() === 'cheque') {
            $('#stmt_cheque_div').show();
        } else {
            $('#stmt_cheque_div').hide();
        }
    }

    $('input[name="bank_type"]').on('change', function() {
        toggleStmtCheque($(this).val());
    });

    $(document).on('click', '.btn-edit-stmt', function() {
        var tr_type = $(this).data('tr-type');
        var record_id = $(this).data('id');

        $.ajax({
            url: '<?php echo site_url("accounts/get_statement_record_ajax"); ?>',
            type: 'POST',
            data: { tr_type: tr_type, record_id: record_id },
            dataType: 'json',
            success: function(res) {
                if (!res || !res.status) {
                    alert(res && res.message ? res.message : 'Unable to load record.');
                    return;
                }
                var d = res.data;
                $('#stmt_tr_type').val(d.tr_type);
                $('#stmt_record_id').val(d.record_id);
                $('#stmt_disp_tr_type').text(d.tr_type);
                $('#stmt_disp_party').text(d.party_name || '-');
                $('#stmt_ref_no').val(d.ref_no || '');
                $('#stmt_tr_date').val(d.tr_date || '');
                $('#stmt_bank_id').val(d.bank_id || '');
                $('#stmt_remarks').val(d.remarks || '');

                var bType = (d.bank_type && d.bank_type.toLowerCase() === 'cheque') ? 'Cheque' : 'Online';
                $('input[name="bank_type"][value="' + bType + '"]').prop('checked', true);
                $('#stmt_cheque_date').val(d.cheque_date && d.cheque_date !== '0000-00-00' ? d.cheque_date : '');
                $('#stmt_cheque_cleared_date').val(d.cheque_cleared_date && d.cheque_cleared_date !== '0000-00-00' ? d.cheque_cleared_date : (d.tr_date || ''));
                $('#stmt_cheque_no').val(d.cheque_no || '');
                $('#stmt_cheque_bank').val(d.cheque_bank || '');
                toggleStmtCheque(bType);

                $('#stmt_amount').val(parseFloat(d.amount || 0).toFixed(3));
                if (d.has_bill_allocations) {
                    $('#stmt_amount').prop('readonly', true);
                    $('#stmt_amount_note').show();
                } else {
                    $('#stmt_amount').prop('readonly', false);
                    $('#stmt_amount_note').hide();
                }

                if (d.full_edit_url) {
                    $('#stmt_full_edit_link').attr('href', d.full_edit_url).show();
                } else {
                    $('#stmt_full_edit_link').hide();
                }

                $('#stmtEditModal').modal('show');
            },
            error: function() {
                alert('Error fetching record details.');
            }
        });
    });

    $('#frmStmtEdit').on('submit', function(e) {
        e.preventDefault();
        $('#btnStmtSave').prop('disabled', true);
        $.ajax({
            url: '<?php echo site_url("accounts/update_statement_record_ajax"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                $('#btnStmtSave').prop('disabled', false);
                if (res && res.status) {
                    $('#stmtEditModal').modal('hide');
                    alert(res.message || 'Record updated successfully.');
                    $('#frmsearch').submit();
                } else {
                    alert(res && res.message ? res.message : 'Failed to update record.');
                }
            },
            error: function() {
                $('#btnStmtSave').prop('disabled', false);
                alert('Error saving record.');
            }
        });
    });
});
</script>

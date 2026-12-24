<link
	rel="stylesheet"
	href="<?php echo base_url() ?>asset/bower_components/select2/dist/css/select2.min.css"
/>
<link
  rel="stylesheet"
  href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"
/>
<!-- jQuery UI for autocomplete -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="<?php echo base_url() ?>asset/bower_components/select2/dist/js/select2.full.min.js"></script>
<style>
  .select2-container {
    width: 100% !important;
  }
  .select2-container--default .select2-selection--single {
    height: 34px !important;
    padding: 6px 12px !important;
    border: 1px solid #d2d6de !important;
    border-radius: 0 !important;
    background-color: #fff !important;
  }
  .select2-selection__rendered {
    line-height: 22px !important;
  }
  .select2-selection__arrow {
    height: 32px !important;
  }
  .select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0 !important;
    padding-right: 0 !important;
    height: auto !important;
  }
  .input-group.date .input-group-addon {
    cursor: pointer;
  }
</style>

<script>
	jQuery(function ($) {
		$("#add_modal .select2").select2({
			dropdownParent: $("#add_modal"),
			width: "100%",
		});
		$("#edit_modal .select2").select2({
			dropdownParent: $("#edit_modal"),
			width: "100%",
		});

		function updateAddBankTypeFields() {
			var acType = $("#add_modal #ac_type").val();
			if (acType === "Bank") {
				$("#add_modal #bank_type_div").show();
				$("#add_modal #cash_category_div").hide();
				$("#add_modal #cash_category_id").val("").trigger("change.select2").prop("required", false);

				var bankType = $("#add_modal input[name='bank_type']:checked").val();
				if (bankType === "Online") {
					$("#add_modal #bank_div").show();
					$("#add_modal #bank_id").prop("required", true);
					$("#add_modal #cheque_details_div").hide();
					$("#add_modal #cheque_date, #add_modal #cheque_no, #add_modal #cheque_bank, #add_modal #cheque_cleared_date").prop("required", false);
				} else if (bankType === "Cheque") {
					$("#add_modal #bank_div").show();
					$("#add_modal #bank_id").prop("required", true);
					$("#add_modal #cheque_details_div").show();
					$("#add_modal #cheque_date, #add_modal #cheque_no, #add_modal #cheque_bank, #add_modal #cheque_cleared_date").prop("required", true);
					if (!$("#add_modal #cheque_cleared_date").val()) {
						$("#add_modal #cheque_cleared_date").val($("#add_modal #outward_date").val() || "");
					}
				} else {
					$("#add_modal #bank_div").hide();
					$("#add_modal #bank_id").val("").trigger("change.select2").prop("required", false);
					$("#add_modal #cheque_details_div").hide();
					$("#add_modal #cheque_date, #add_modal #cheque_no, #add_modal #cheque_bank, #add_modal #cheque_cleared_date").prop("required", false);
				}
			} else if (acType === "Cash") {
				$("#add_modal #bank_type_div").hide();
				$("#add_modal input[name='bank_type']").prop("checked", false);
				$("#add_modal #bank_div").hide();
				$("#add_modal #bank_id").val("").trigger("change.select2").prop("required", false);
				$("#add_modal #cheque_details_div").hide();
				$("#add_modal #cheque_date, #add_modal #cheque_no, #add_modal #cheque_bank, #add_modal #cheque_cleared_date").val("").prop("required", false);

				$("#add_modal #cash_category_div").show();
				$("#add_modal #cash_category_id").prop("required", true);
			} else {
				$("#add_modal #bank_type_div").hide();
				$("#add_modal input[name='bank_type']").prop("checked", false);
				$("#add_modal #bank_div").hide();
				$("#add_modal #bank_id").val("").trigger("change.select2").prop("required", false);
				$("#add_modal #cheque_details_div").hide();
				$("#add_modal #cheque_date, #add_modal #cheque_no, #add_modal #cheque_bank, #add_modal #cheque_cleared_date").val("").prop("required", false);

				$("#add_modal #cash_category_div").hide();
				$("#add_modal #cash_category_id").val("").trigger("change.select2").prop("required", false);
			}
		}

		$("#add_modal #outward_date").change(function () {
			var bankType = $("#add_modal input[name='bank_type']:checked").val();
			if ($("#add_modal #ac_type").val() === "Bank" && bankType === "Cheque") {
				$("#add_modal #cheque_cleared_date").val($(this).val());
			}
		});

		$("#add_modal #ac_type").change(function () {
			updateAddBankTypeFields();
		});

		$("#add_modal input[name='bank_type']").change(function () {
			updateAddBankTypeFields();
		});

		function updateEditBankTypeFields() {
			var acType = $("#edit_modal #ac_type").val();
			if (acType === "Bank") {
				$("#edit_modal #edit_bank_type_div").show();
				$("#edit_modal #edit_cash_category_div").hide();
				$("#edit_modal #cash_category_id").val("").trigger("change.select2").prop("required", false);

				var bankType = $("#edit_modal input[name='bank_type']:checked").val();
				if (bankType === "Online") {
					$("#edit_modal #edit_bank_div").show();
					$("#edit_modal #bank_id").prop("required", true);
					$("#edit_modal #edit_cheque_details_div").hide();
					$("#edit_modal #edit_cheque_date, #edit_modal #edit_cheque_no, #edit_modal #edit_cheque_bank, #edit_modal #edit_cheque_cleared_date").prop("required", false);
				} else if (bankType === "Cheque") {
					$("#edit_modal #edit_bank_div").show();
					$("#edit_modal #bank_id").prop("required", true);
					$("#edit_modal #edit_cheque_details_div").show();
					$("#edit_modal #edit_cheque_date, #edit_modal #edit_cheque_no, #edit_modal #edit_cheque_bank, #edit_modal #edit_cheque_cleared_date").prop("required", true);
				} else {
					$("#edit_modal #edit_bank_div").hide();
					$("#edit_modal #bank_id").val("").trigger("change.select2").prop("required", false);
					$("#edit_modal #edit_cheque_details_div").hide();
					$("#edit_modal #edit_cheque_date, #edit_modal #edit_cheque_no, #edit_modal #edit_cheque_bank, #edit_modal #edit_cheque_cleared_date").prop("required", false);
				}
			} else if (acType === "Cash") {
				$("#edit_modal #edit_bank_type_div").hide();
				$("#edit_modal input[name='bank_type']").prop("checked", false);
				$("#edit_modal #edit_bank_div").hide();
				$("#edit_modal #bank_id").val("").trigger("change.select2").prop("required", false);
				$("#edit_modal #edit_cheque_details_div").hide();
				$("#edit_modal #edit_cheque_date, #edit_modal #edit_cheque_no, #edit_modal #edit_cheque_bank, #edit_modal #edit_cheque_cleared_date").val("").prop("required", false);

				$("#edit_modal #edit_cash_category_div").show();
				$("#edit_modal #cash_category_id").prop("required", true);
			} else {
				$("#edit_modal #edit_bank_type_div").hide();
				$("#edit_modal input[name='bank_type']").prop("checked", false);
				$("#edit_modal #edit_bank_div").hide();
				$("#edit_modal #bank_id").val("").trigger("change.select2").prop("required", false);
				$("#edit_modal #edit_cheque_details_div").hide();
				$("#edit_modal #edit_cheque_date, #edit_modal #edit_cheque_no, #edit_modal #edit_cheque_bank, #edit_modal #edit_cheque_cleared_date").val("").prop("required", false);

				$("#edit_modal #edit_cash_category_div").hide();
				$("#edit_modal #cash_category_id").val("").trigger("change.select2").prop("required", false);
			}
		}

		$("#edit_modal #ac_type").change(function () {
			updateEditBankTypeFields();
		});

		$("#edit_modal input[name='bank_type']").change(function () {
			updateEditBankTypeFields();
		});

		$('#add_modal').on('hidden.bs.modal', function () {
			$(this).find('form')[0].reset();
			$(this).find('.select2').val('').trigger('change.select2');
			updateAddBankTypeFields();
		});

		$("#add_modal").on("shown.bs.modal", function () {
			$("#tender_enquiry_id").autocomplete({
				source: function (request, response) {
					$.ajax({
						url: "<?php echo base_url('accounts/tender_enquiry_id_search'); ?>",
						type: "POST",
						data: {
							search: request.term,
							company_id: $("#add_modal #company_id").val()
						},
						dataType: "json",
						success: function (data) {
							response(data);
						},
					});
				},
				minLength: 1,
				appendTo: "#add_modal",
				select: function (event, ui) {
					console.log(ui.item);

					$("#tender_enquiry_id").val(ui.item.label);
					$("#tender_enquiry_hidden").val(ui.item.value);

					return false;
				},
			});
		});

		$("#edit_modal").on("shown.bs.modal", function () {
			$("#edit_tender_enquiry_id").autocomplete({
				source: function (request, response) {
					$.ajax({
						url: "<?php echo base_url('accounts/tender_enquiry_id_search'); ?>",
						type: "POST",
						data: {
							search: request.term,
							company_id: $("#edit_modal #company_id").val()
						},
						dataType: "json",
						success: function (data) {
							response(data);
						},
					});
				},
				minLength: 1,
				appendTo: "#edit_modal",
				select: function (event, ui) {
					console.log(ui.item);

					$("#edit_tender_enquiry_id").val(ui.item.label);
					$("#edit_tender_enquiry_hidden").val(ui.item.value);

					return false;
				},
			});
		});


		$("#srch_enquiry_no").autocomplete({
			source: function (request, response) {
				$.ajax({
					url: "<?php echo base_url('tender/tender_enquiry_id_search'); ?>",
					type: "POST",
					data: { search: request.term },
					dataType: "json",
					success: function (data) {
						response(data);
					},
				});
			},
			minLength: 1,
			select: function (event, ui) {
				console.log(ui);
			},
		});

	 

		$(document).on("click", ".input-group.date .input-group-addon", function () {
			var input = $(this).closest(".input-group.date").find("input")[0];
			if (input) {
				if (typeof input.showPicker === 'function') {
					try { input.showPicker(); } catch (e) { input.focus(); }
				} else {
					input.focus();
				}
			}
		});

		$("#add_modal #account_head_id").change(function () {
			$("#add_modal #sub_account_head_id > option").remove();
			$.ajax({
				url: "<?php echo site_url('get-data');?>",
				type: "post",
				data: { tbl: "get-sub-account-head", id: $(this).val() },
				success: function (d) {
					var opt1 = $("<option />");
					opt1.val("");
					opt1.text("Select Sub-Account Head");
					$("#add_modal #sub_account_head_id").append(opt1);

					$.each(d, function (key, info) {
						var opt1 = $("<option />");
						opt1.val(info.sub_account_head_id);
						opt1.text(info.sub_account_head_name);
						$("#add_modal #sub_account_head_id").append(opt1);
					});
				},
			});
		});

		$("#add_modal #sub_account_head_id").change(function () {
			$("#add_modal #sub_account_headlvl3_id > option").remove();
			$.ajax({
				url: "<?php echo site_url('get-data');?>",
				type: "post",
				data: { tbl: "get_sub_account_headlvl3", id: $(this).val() },
				success: function (d) {
					var opt1 = $("<option />");
					opt1.val("");
					opt1.text("Select Outward For");
					$("#add_modal #sub_account_headlvl3_id").append(opt1);

					$.each(d, function (key, info) {
						var opt1 = $("<option />");
						opt1.val(info.id);
						opt1.text(info.val);
						$("#add_modal #sub_account_headlvl3_id").append(opt1);
					});
				},
			});
		});

		$("#edit_modal #account_head_id").change(function () {
			$("#edit_modal #sub_account_head_id > option").remove();
			$.ajax({
				url: "<?php echo site_url('get-data');?>",
				type: "post",
				data: { tbl: "get-sub-account-head", id: $(this).val() },
				success: function (d) {
					var opt1 = $("<option />");
					opt1.val("");
					opt1.text("Select Sub-Account Head");
					$("#edit_modal #sub_account_head_id").append(opt1);

					$.each(d, function (key, info) {
						var opt1 = $("<option />");
						opt1.val(info.sub_account_head_id);
						opt1.text(info.sub_account_head_name);
						$("#edit_modal #sub_account_head_id").append(opt1);
					});
				},
			});
		});

		$("#edit_modal #sub_account_head_id").change(function () {
			$("#edit_modal #sub_account_headlvl3_id > option").remove();
			$.ajax({
				url: "<?php echo site_url('get-data');?>",
				type: "post",
				data: { tbl: "get_sub_account_headlvl3", id: $(this).val() },
				success: function (d) {
					var opt1 = $("<option />");
					opt1.val("");
					opt1.text("Select Outward For");
					$("#edit_modal #sub_account_headlvl3_id").append(opt1);

					$.each(d, function (key, info) {
						var opt1 = $("<option />");
						opt1.val(info.id);
						opt1.text(info.val);
						$("#edit_modal #sub_account_headlvl3_id").append(opt1);
					});
				},
			});
		});

		$(".edit_record").click(function () {
			$.ajax({
				url: "<?php echo site_url('get-data');?>",
				type: "post",
				data: { tbl: "cash_outward_info", id: $(this).val() },
				success: function (d1) {
					//  alert(d1.cash_outward_id);
					$("#edit_modal #cash_outward_id").val(d1.cash_outward_id);
					// $('#edit_modal #agent_id').val(d1.agent_id) ;
					$("#edit_modal #edit_outward_date").val(d1.outward_date || "");
					$("#edit_modal #ac_type").val(d1.ac_type);
					if (d1.ac_type === "Bank" && d1.bank_type) {
						$("#edit_modal input[name='bank_type'][value='" + d1.bank_type + "']").prop("checked", true);
					} else {
						$("#edit_modal input[name='bank_type']").prop("checked", false);
					}
					$("#edit_modal #edit_cheque_date").val(d1.cheque_date || "");
					$("#edit_modal #edit_cheque_no").val(d1.cheque_no || "");
					$("#edit_modal #edit_cheque_bank").val(d1.cheque_bank || "");
					$("#edit_modal #edit_cheque_cleared_date").val(d1.cheque_cleared_date && d1.cheque_cleared_date !== "0000-00-00" ? d1.cheque_cleared_date : (d1.outward_date || ""));
					$("#edit_modal #bank_id").val(d1.bank_id).trigger("change.select2");
					$("#edit_modal #cash_category_id").val(d1.cash_category_id).trigger("change.select2");
					updateEditBankTypeFields();
					$("#edit_modal #vno").val(d1.vno);
					$("#edit_modal #company_id")
						.val(d1.company_id)
						.trigger("change.select2")
						.trigger("change");
					$("#edit_modal #edit_tender_enquiry_id").val(d1.enquiry_name);
					$("#edit_modal #edit_tender_enquiry_hidden").val(d1.tender_enquiry_id);
					$("#edit_modal #account_head_id").val(d1.account_head_id);
					//$('#edit_modal #sub_account_headlvl3_id').val(d1.sub_account_headlvl3_id);
					$("#edit_modal #amount").val(d1.amount);
					$("#edit_modal #remarks").val(d1.remarks);
					$("#edit_modal #bill_photo_path").val(d1.bill_photo);
					$("#edit_modal input:radio[value=" + d1.bill_type + "]").prop(
						"checked",
						true
					);
					$("#edit_modal input:radio[value=" + d1.status + "]").prop(
						"checked",
						true
					);

					$("#edit_modal #sub_account_head_id > option").remove();
					$.ajax({
						url: "<?php echo site_url('get-data');?>",
						type: "post",
						data: { tbl: "get-sub-account-head", id: d1.account_head_id },
						success: function (d) {
							var opt1 = $("<option />");
							opt1.val("");
							opt1.text("Select Sub-Account Head");
							$("#edit_modal #sub_account_head_id").append(opt1);

							var found = false;
							$.each(d, function (key, info) {
								var opt1 = $("<option />");
								opt1.val(info.sub_account_head_id);
								opt1.text(info.sub_account_head_name);
								if (d1.sub_account_head_id == info.sub_account_head_id) {
									opt1.attr("selected", "selected");
									found = true;
								}
								$("#edit_modal #sub_account_head_id").append(opt1);
							});

							if (!found && d1.sub_account_head_id && d1.sub_account_head_name) {
								var opt1 = $("<option />");
								opt1.val(d1.sub_account_head_id);
								opt1.text(d1.sub_account_head_name);
								opt1.attr("selected", "selected");
								$("#edit_modal #sub_account_head_id").append(opt1);
							}
						},
					});

					$("#edit_modal #sub_account_headlvl3_id > option").remove();
					$.ajax({
						url: "<?php echo site_url('get-data');?>",
						type: "post",
						data: {
							tbl: "get_sub_account_headlvl3",
							id: d1.sub_account_head_id,
						},
						success: function (w) {
							var opt1 = $("<option />");
							opt1.val("");
							opt1.text("Select Outward For");
							$("#edit_modal #sub_account_headlvl3_id").append(opt1);

							var found = false;
							$.each(w, function (key, info) {
								var opt1 = $("<option />");
								opt1.val(info.id);
								opt1.text(info.val);
								if (d1.sub_account_headlvl3_id == info.id) {
									opt1.attr("selected", "selected");
									found = true;
								}
								$("#edit_modal #sub_account_headlvl3_id").append(opt1);
							});

							if (!found && d1.sub_account_headlvl3_id && d1.sub_account_headlvl3_name) {
								var opt1 = $("<option />");
								opt1.val(d1.sub_account_headlvl3_id);
								opt1.text(d1.sub_account_headlvl3_name);
								opt1.attr("selected", "selected");
								$("#edit_modal #sub_account_headlvl3_id").append(opt1);
							}
						},
					});
				},
			});
		});

		$(".del_record").click(function () {
			if (confirm("Are U sure want to delete ??")) {
				$.ajax({
					url: "<?php echo site_url('delete-record');?>",
					type: "post",
					data: { tbl: "cash_outward_info_delet", id: $(this).val() },
					success: function (d) {
						alert(d);
						location.reload();
					},
				});
			}
		});

		$("#add_modal #company_id").change(function () {
			$("#tender_enquiry_id").val("");
			$("#tender_enquiry_hidden").val("");
		});

		$("#edit_modal #company_id").change(function () {
			$("#edit_tender_enquiry_id").val("");
		$("#edit_tender_enquiry_hidden").val("");
		});

        $('#srch_account_head_id').change(function() {
            var id = $(this).val();
            var targetId = '#srch_sub_account_head_id';
            var defaultText = 'All';
            
            $(targetId).html('<option value="">' + defaultText + '</option>');
            
            if (id != '') {
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('general/get_data') ?>",
                    data: { tbl: 'get-sub-account-head', id: id },
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $(targetId).append('<option value="' + value.sub_account_head_id + '">' + value.sub_account_head_name + '</option>');
                        });
                        $(targetId).trigger('change');
                    }
                });
            } else {
                $(targetId).trigger('change');
            }
        });

        $('#srch_sub_account_head_id').change(function() {
            var id = $(this).val();
            var targetId = '#srch_account_group_id';
            var defaultText = 'All';
            
            $(targetId).html('<option value="">' + defaultText + '</option>');
            
            if (id != '') {
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('general/get_data') ?>",
                    data: { tbl: 'get_sub_account_headlvl3', id: id },
                    dataType: "json",
                    success: function(data) {
                        $.each(data, function(key, value) {
                            $(targetId).append('<option value="' + value.id + '">' + value.val + '</option>');
                        });
                        $(targetId).trigger('change');
                    }
                });
            } else {
                $(targetId).trigger('change');
            }
        });
	});
</script>

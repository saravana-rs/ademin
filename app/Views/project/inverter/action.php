<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
<style>
	.formRow.newformrow {
		width: 80%
	}
</style>
<div id="content" style="width:100%;margin-left:0px;">
	<?php
	$site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';

	$inverter_id = isset($id) ? $id : '';

	$name = isset($result['name']) ? $result['name'] : '';
	if(!empty($name)){

		$edit_id =$inverter_id;
	}else{
		$edit_id ="";
	}
	$site = isset($result['site']) ? $result['site'] : '';
	$manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
	$serial_number = isset($result['serial_number']) ? $result['serial_number'] : '';
	$type = isset($result['type']) ? $result['type'] : '';
	$supplier = isset($result['supplier']) ? $result['supplier'] : '';
	$notes = isset($result['notes']) ? $result['notes'] : '';
	$InvSummary = isset($result['InvSummary']) ? $result['InvSummary'] : '';
	$InvOpt = isset($result['InvOpt']) ? $result['InvOpt'] : '';
	$string = isset($result['string']) ? $result['string'] : '';
  // print_r($supplier);die;
  // print_r($supplier_option);die;
  // $string_s = isset($result['string']) ? $result['string'] : '';
	
  // $string = isset($result['string']) ? explode(',', $result['string']) : '';
	$w_start_val = isset($result['warranty_start']) ? date("d.m.Y", strtotime($result['warranty_start'])) : '';
	$warranty_start = isset($result['warranty_start']) ? $result['warranty_start'] : '';
	$w_end_val = isset($result['warranty_end']) ? date("d.m.Y", strtotime($result['warranty_end'])) : '';
	$warranty_end = isset($result['warranty_end']) ? $result['warranty_end'] : '';

if($page_type==4){
	$string='';
	$InvSummary='';
	$InvOpt='';
}
	?>
	<style>
		.InvOpt.read_only,
		.InvSummary.read_only {
			background-color: #eeff41;
		}
	</style>
	<div class="bread-crumb">
		ITEMS
	</div>
	<?php $this->endSection(); ?>
	<?php $this->section('content') ?>
	<div id="content" style="width:100%;margin-left:0px;">
		<div class="wrapper">
			<div class="widget action_form">
				<div class="fluid">

					<div class="widget fluid">
						<div class="whead">
							<h6><?= lang('messages.' . $page); ?></h6>
							<div class="clear"></div>
						</div>
						<form class="form action_form" name="addinvdb" id="usualValidate" method="post"
						action="<?php echo base_url("project/inverter/action") ?>" enctype="multipart/form-data">
						<div class="formRow">
							<div class="grid3">
								<label><?= lang('messages.InverterID') . ':'; ?></label>
							</div>
							<div class="grid9">
							<input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
								<input type="text" class="required" readonly="y" name="inverter_id" id="inverter_id"
								value="<?php echo $inverter_id; ?>" />
							</div>
							<div class="clear"></div>
						</div>


						<div class="formRow">
							<div class="grid3">
								<label><?= lang('messages.Site') . ':'; ?><span class="req">*</span></label>
							</div>
							<div class="grid9">
								<select name="site_id" id="site_id">
									<option value=""> <?php echo lang('messages.Please select'); ?></option>
									<?php foreach ($site_option as $value): ?>
										<option value="<?php echo $value['id']; ?>" data-date="<?php echo $value['date']; ?>" <?php if ($site == $value['id']) {
											echo "Selected";
										} ?>>
										<?php echo $value['name']; ?>
									</option>
								<?php endforeach; ?>
							</select>
							<span class="error1"></span>

						</div>
						<div class="clear"></div>
					</div>


					<div class="formRow">
						<div class="grid3">
							<label><?= lang('messages.Type') . ':'; ?><span class="req">*</span></label>
						</div>
						<div class="grid9">

							<select name="type" id="type" class="type">
								<option value="">Please Select</option>
								<?php foreach ($type_option as $value): ?>
									<option value="<?php echo $value['invdb_id']; ?>" data-warranty="<?php echo $value['warrant']; ?>" <?php if ($type == $value['invdb_id']) {
										echo "Selected";
									} ?>>
									<?php echo $value['name']; ?>
								</option>
							<?php endforeach; ?>
						</select>
						<span class="error1"></span> <!-- Add this line -->

					</div>
					<div class="clear"></div>
				</div>

				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.Name') . ':'; ?><span class="req">*</span></label>
					</div>
					<div class="grid9">
						<input type="text" name="name" id="name" value="<?php echo $name; ?>" />
						<span class="error1"></span> <!-- Add this line -->

					</div>
					<div class="clear"></div>
				</div>


				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.Serialnumber') . ':'; ?></label>
					</div>
					<div class="grid9">
						<!-- class="required"-->
						<input type="text" name="serial_number" id="serial_number" value="<?php echo $serial_number; ?>" />
					</div>
					<div class="clear"></div>
				</div>



				<div class="formRow">
					<div class="grid3">
						<label>String<span class="req">*</span></label>
					</div>
					<div class="grid9 units string_drop">
					</div>
					<div class="clear"></div>
				</div>




				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.Supplier') . ':'; ?> </label>
					</div>
					<div class="grid9 units">
						<!-- class="required number"-->
						<?php echo form_dropdown('supplier', $supplier_option, $supplier, 'id="supplier"'); ?>
					</div>
					<div class="clear"></div>
				</div>


				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.Warranty_start') . ':'; ?> </label>
					</div>
					<div class="grid9 units">




						<input type="text" class="" name="warranty_st" id="warranty_st" value="<?php echo $w_start_val; ?>" />
						<input type="hidden" name="warranty_start" id="warranty_start" value="<?php echo $warranty_start; ?>">

					</div>
					<div class="clear"></div>
				</div>


				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.Warranty_end') . ':'; ?> </label>
					</div>
					<div class="grid9 units">
						<!-- class="required number"-->
						<input type="text" class="" name="warranty_ed" id="warranty_ed" value="<?php echo $w_end_val; ?>" />
						<input type="hidden" name="warranty_end" id="warranty_end" value="<?php echo $warranty_end; ?>">

					</div>
					<div class="clear"></div>
				</div>

				<div class="formRow">
					<div class="grid3">
						<label class="textarea_hg"><?= lang('messages.Notes') . ':'; ?></label>
					</div>
					<div class="grid9">
						<textarea rows="5" class="" name="notes" id="notes"><?php echo $notes; ?></textarea>
					</div>
				</div>


				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.InvOpt') . ':'; ?></label>
					</div>
					<div class="grid9">

						<input type="text" class="InvOpt read_only" name="InvOpt" id="InvOpt" value="<?php echo $InvOpt; ?>"
						readonly>

					</div>
				</div>


				<div class="formRow">
					<div class="grid3">
						<label><?= lang('messages.InvSummary') . ':'; ?></label>
					</div>
					<div class="grid9">
						<input type="text" class="InvSummary read_only" name="InvSummary" id="InvSummary"
						value="<?php echo $InvSummary; ?>" readonly>


					</div>
				</div>


				<div class="formRow fullrow">
					<input type="submit" name="add_inveter" value="<?= lang('messages.Save'); ?>"
					class="buttonM bBlue formSubmit" style="margin-left:10px;" />
					<a href="<?php echo base_url("project/view_inverter"); ?>"
						class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
						<div class="clear"></div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
</div>
<div class="clear"></div>
<?php $this->endSection(); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php $this->section('js') ?>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
	var site_lang = '<?php echo $site_lang; ?>';
	var string         = '<?php echo $string; ?>';
	var inverter_id         = '<?php echo $edit_id; ?>';

	console.log(site_lang);

    // Validation messages for different languages
	var validationMessages = {
		en: {
			site_id: {
				required: "Pvsite field is required."
			},
			type: {
				required: "Type field is required."
			},
			name: {
				required: "Name field is required."
			},
			'string[]': {
				selectNotEmpty: "String field is required."
			}
		},
		ge: {
			site_id: {
				required: "Das Feld „Pvsite“ ist erforderlich."
			},
			type: {
				required: "Das Feld „Typ“ ist erforderlich."
			},
			name: {
				required: "Das Namensfeld ist erforderlich."
			},
			'string[]': {
				selectNotEmpty: "String-Feld ist erforderlich."
			}
		}
	};



	$('#site_id').on('change', function () {
		var selected = $(this).find('option:selected');
		var selectedtype = $('#type').find('option:selected');
		var warranty = selectedtype.data('warranty');
		var date = selected.data('date');
		var date_split = date.split('-');
		$('#warranty_st').val(date_split[2] + '.' + date_split[1] + '.' + date_split[0]);
		$('#warranty_start').val(date_split[0] + '-' + date_split[1] + '-' + date_split[2]);
		site_startup_date = date;
		if (warranty != undefined) {
			console.log(warranty);
			if (parseInt(warranty) > 0) {
				var year = parseInt(date_split[0]) + parseInt(warranty);
			} else {
				var year = parseInt(date_split[0]);
			}
			$('#warranty_ed').val(date_split[2] + '.' + date_split[1] + '.' + year);
			$('#warranty_end').val(year + '.' + date_split[1] + '.' + date_split[2]);
		}
		var site_val = $(this).val();
		add_string();
	});


	$('#type').on('change', function () {
		var type = $('#type').val();
		var date = $('#warranty_st').val();
		if (type != '') {
			var selectedtype = $('#type').find('option:selected');
			var warranty = selectedtype.data('warranty');
			if (date != '') {
				console.log(date)
				console.log(warranty)
				var date_split = date.split('.');
				if (warranty != null) {
					var year = parseInt(date_split[2]) + parseInt(warranty);
				} else {
					var year = date_split[2];
				}
				$('#warranty_ed').val(date_split[0] + '.' + date_split[1] + '.' + year);
				$('#warranty_end').val(year + '.' + date_split[1] + '.' + date_split[2]);
			}

		}
	})


	$(function () {
		$('#supplier, #site_id, #type').select2();

		$('#warranty_st').datepicker({
        dateFormat: 'dd.mm.yy',  // Set date format to dd.mm.yyyy
        onSelect: function (dateText) {
          // Convert the selected date to YYYY-MM-DD format
        	var dateParts = dateText.split('.');
          var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd

          // Set the hidden input value for form submission
          $('#warranty_start').val(formattedDate);
      }
  });
		$('#warranty_ed').datepicker({
        dateFormat: 'dd.mm.yy',  // Set date format to dd.mm.yyyy
        onSelect: function (dateText) {
          // Convert the selected date to YYYY-MM-DD format
        	var dateParts = dateText.split('.');
          var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd

          // Set the hidden input value for form submission
          $('#warranty_end').val(formattedDate);
      }
  });



		var messages = validationMessages[site_lang] || validationMessages['en'];

      // Custom method to ensure dropdowns are not empty
		$.validator.addMethod("selectNotEmpty", function (value, element) {
        // Check if the Select2 value is selected
			return $(element).val() && $(element).val().length > 0;
      }, messages['string[]'].selectNotEmpty); // Use localized message

		$("#usualValidate").validate({
			ignore: [], 
			rules: {
				site_id: {
					required: true 
				},
				type: {
					required: true 
				},
				name: {
					required: true 
				},
				'string[]': {
					selectNotEmpty: true 
				}
			},
			messages: messages,
			errorPlacement: function (error, element) {
				var errorContainer = element.closest('.grid9');
          errorContainer.find('.error1').remove(); // Clear previous errors
          error.addClass('error1'); // Add custom class to error messages
          error.appendTo(errorContainer); // Append new error message
      },
      success: function (label) {
          label.remove(); // Remove the error label when input is valid
      },
      submitHandler: function (form) {
          // Code to execute on form submission, e.g., AJAX request
      	console.log("Form is valid, ready to submit.");
          form.submit(); // or use AJAX to submit
      }
  });

		$(document).on('change','.string', function() {
			if ($(this).valid()) {  
				var errorContainer = $(this).closest('.grid9');
				errorContainer.find('.error1').remove();
			}
		});

      // Clear error message on input change or selection change
		$('.form input, .form select, .form textarea').on('change', function () {
			if ($(this).valid()) {
				var errorContainer = $(this).closest('.grid9');
          errorContainer.find('.error1').remove(); // Remove error message if the input becomes valid
      }
  });

		$('#warranty_st').datepicker({
			dateFormat: 'dd.mm.yy',  
			onSelect: function (dateText) {
          // Convert the selected date to YYYY-MM-DD format
				var dateParts = dateText.split('.');
          var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd

          // Set the hidden input value for form submission
          $('#warranty_start').val(formattedDate);
      }
  });
		$('#warranty_ed').datepicker({
        dateFormat: 'dd.mm.yy',  // Set date format to dd.mm.yyyy
        onSelect: function (dateText) {
          // Convert the selected date to YYYY-MM-DD format
        	var dateParts = dateText.split('.');
          var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd

          // Set the hidden input value for form submission
          $('#warranty_end').val(formattedDate);
      }
  });

		add_string();
	});



	function add_string(){
		var site    = $('#site_id').val();

		if (site != '') {
			var action  = '<?php echo base_url() . "ajax/site_linked_string"; ?>';
			$.ajax({
				url  : action,
				type : 'POST',
				data : {site_id : site ,inverter_id:inverter_id,string_id:string},
				dataType: 'json',
				success: function(data){
					console.log(data)
					$('.string_drop').empty().append(data.string_drop);
                    // $('#string_id').val(string_id);
                    // $('#string_id').select2();
					$('#string').chosen("destroy"); 
					$('#string').chosen(config['.chosen-select']);
					console.log(string);
					var preselectedValues = string.split(',');
					$('#string').val(preselectedValues);
					$('#string').trigger("chosen:updated");   
				},
			});
		}
	}

	
	function site_startup_date(site_id) {
		$.ajax({
			url: '<?php echo base_url() . "/ajax/site_startup_date"; ?>',
			type: 'POST',
			data: { site_id: site_id },
			success: function (response) {
				try {
					var data = JSON.parse(response);
					if (data && data.warranty_start) {
						$('#warranty_start').val(data.warranty_start).trigger("change");
					}
				} catch (e) {
					console.error("Failed to parse response:", e);
				}


			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error("Error fetching startup date:", textStatus, errorThrown);
			}
		});
	}


</script>
<script type="">
	var config = {
		'.chosen-select'           : {},
		'.chosen-select-deselect'  : {allow_single_deselect:true},
		'.chosen-select-no-single' : {disable_search_threshold:10},
		'.chosen-select-no-results': {no_results_text:'Oops, nothing found!'},
		'.chosen-select-width'     : {width:"95%"}
	}
	for (var selector in config) {
		$(selector).chosen(config[selector]);
	}
</script>

<?php $this->endSection(); ?>
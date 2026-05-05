<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Add String
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>	
<?php
// print_r($page_type);exit();
$string_id  = isset($id) ? $id : '';
$site_lang  = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pv_site    = isset($pvsite) ? $pvsite : '';
$pvmodule   = isset($pvmodule) ? $pvmodule : '';
$optimizer  = isset($optimizer) ? $optimizer : '';
$contacts   = isset($contact) ? $contact : '';
$page_type  = isset($page_type) ? $page_type : '';
$site       = isset($result['site']) ? $result['site'] : '';
$name       = isset($result['name']) ? $result['name'] : '';
$notes      = isset($result['notes']) ? $result['notes'] : '';
$stinv      = isset($result['stinv']) ? $result['stinv'] : '';
$quantity   = isset($result['quantity']) ? $result['quantity'] : '';
$type       = isset($result['type']) ? $result['type'] : '';
$supplier   = isset($result['supplier']) ? $result['supplier'] : '';
$copy_id    = isset($copy_id) ? $copy_id : '';
if ($page_type == 4) {
    $stinv  = '';
}
?>
<div id="content" style="width:100%;margin-left:0px;">
	<div class="wrapper">
        <div class="widget pro-string-form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="common_sec">
                        <div class="string_sec">
                            <div class="whead"><h6><?= lang('messages.'.$page.'string'); ?></h6>
                                <div class="clear"></div>
                            </div>
                            <form name="addstring " class="form" id="usualValidate" method="post" action="<?php echo base_url();?>project/string/action" enctype="multipart/form-data" />
                                <input type="hidden" name="copy_id" class="copy_id" id="copy_id" value="<?php echo $copy_id; ?>">
                                <div class="formRow">
                                    <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                                    <div class="grid3">
                                      <label><?= lang('messages.String_id'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="required" readonly="y" name="string_id" id="string_id" value="<?php echo $string_id;?>" />  
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Selectsite'); ?><span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <?php echo form_dropdown('pvsite', $pv_site, $site, ['id' => 'pvsite']); ?>
                                    
                                    </div>
                                 <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Name'); ?><span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="required" name="string_name" id="string_name" value="<?php echo $name; ?>" /> 
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Pvmodule'); ?><span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <div class="pvmodule_dropdown">
                                            <textarea class="pvmodule_list" name="pvmodule" readonly></textarea>
                                        </div>
                                        <button type="button" id="add_pv_module"><?= lang('messages.Addpvmodule'); ?></button>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Notes'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <div class="notes">
                                            <textarea class="notes" name="notes"><?php echo $notes; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Stpower'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="disabled" name="stpower" id="stpower" readonly value=""   /> 
                                        <span class="unit_sec">kWp</span>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Stuoc'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="disabled" name="stuoc" id="stuoc" readonly value=""  /> 
                                        <span class="unit_sec">V</span>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Stinv'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="disabled" name="stinv" id="stinv" readonly value="<?php echo $stinv; ?>"  /> 
                                        <span class="unit_sec"></span>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Stopt'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="text" class="disabled" name="stopt" id="stopt" readonly value=""  /> 
                                        <span class="unit_sec"></span>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow save-cancel-btn">
                                    <div class="grid3">
                                        <input type="submit"  name="add_string" value="<?= lang('messages.Save'); ?>" class="" style="margin-left:10px;" />
                                    </div>
                                    <div class="grid9">
                                        <a href="<?php echo base_url(); ?>project/view_string" class=""><?= lang('messages.Cancel'); ?></a>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="pvmodule_section">
                                    <input type="hidden" name="quantity" value="<?php echo $quantity; ?>" >
                                    <input type="hidden" name="type" value="<?php echo $type; ?>" >
                                    <input type="hidden" name="supplier" value="<?php echo $supplier; ?>" >
                                </div>
                            </form>
                        </div>
                        <div class="pvmodule_sec displaynone">
                            <div class="whead"><h6><?= lang('messages.Addpvmodule'); ?></h6><div class="clear"></div></div>
                            <form name="addpvmodule " id="pvmodule_form" method="post" action="<?php echo base_url(); ?>project/pvmodule/action" enctype="multipart/form-data">
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Quantity'); ?><span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <input type="number" class="required" name="quantity" id="quantity" value="<?php echo $quantity; ?>" /> 
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Type'); ?><span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <?php echo form_dropdown('type', $pvmodule, $type, ['id' => 'type', 'class' => 'module_type required']); ?>
                                    
                                    </div>
                                 <div class="clear"></div>
                                </div>
                                <div class="formRow">
                                    <div class="grid3">
                                        <label><?= lang('messages.Supplier'); ?></label>
                                    </div>
                                    <div class="grid9">
                                        <?php echo form_dropdown('supplier', $contacts , $supplier, ['id' => 'supplier']); ?>
                                    
                                    </div>
                                 <div class="clear"></div>
                                </div>
                                <!-- <div class="formRow">
                                    <div class="grid3">
                                        <label>Optimizer<span class="req">*</span></label>
                                    </div>
                                    <div class="grid9">
                                        <?php echo form_dropdown('optimizer', $optimizer, '', ['id' => 'optimizer']); ?>
                                    
                                    </div>
                                 <div class="clear"></div>
                                </div> -->
                                <div class="formRow">
                                    <div class="grid3">
                                    </div>
                                    <div class="grid9">
                                        <input type="button" name="save" class="pvmodule" value="<?= lang('messages.Generatepvmodule'); ?>">
                                    </div>
                                 <div class="clear"></div>
                                </div>
                            </form>
                            <div class="table_sec">
                                <table width="100%" id="pv_module_table" cellspacing="0" cellpadding="0" border="0" class="pv_module_table datatables">
                                    <thead>
                                        <tr class="whead">
                                            <th><?= lang('messages.Name'); ?></th>
                                            <th><?= lang('messages.Type'); ?></th>
                                            <th><?= lang('messages.Supplier'); ?></th>
                                            <th><?= lang('messages.Optimizer'); ?></th>
                                            <th><?= lang('messages.Action'); ?></th>
                                         </tr>
                                    </thead>
                                </table> 
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>   
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
    
    <script>
        var site_lang           = '<?php echo $site_lang; ?>';
        var page_type           = '<?php echo $page_type; ?>';
        var validationMessages  = {
            en: {
                pvsite: {
                    required: "Pvsite field is required."
                },
                string_name: {
                    required: "Name field is required."
                },
                pvmodule: {
                    required: "Pvmodule field is required."
                }
            },
            ge: {
                pvsite: {
                    required: "Das Feld „Pvsite“ ist erforderlich."
                },
                string_name: {
                    required: "Das Namensfeld ist erforderlich.",
                },
                pvmodule: {
                    required: "Das Feld „Pvmodule“ ist erforderlich."
                }
               
            }
        };
        jQuery(function($) {
            $('.module_type').select2();
            $('#supplier,#pvsite').select2();
            var messages = validationMessages[site_lang];
            $.validator.addMethod("decimal", function(value, element) {
                return this.optional(element) || /^-?\d*(\.\d+)?$/.test(value);
            }, "Please enter a valid number.");
            $(".form").validate({
                rules: {
                    pvsite: {
                        required: true
                    },
                    string_name: {
                        required: true
                    },
                    pvmodule: {
                        required: true
                    }
                },
                messages: messages,
                errorPlacement: function(error, element) {
                    var errorContainer = element.closest('.grid9');
                    errorContainer.find('.error1').remove();
                    error.removeClass('error');
                    error.addClass('error1'); // Add custom class to error messages
                    error.appendTo(element.closest('.grid9'));
                }
            });
            $('.form input, .form select, .form textarea').on('change', function() {
                if ($(this).valid()) {  
                    var errorContainer = $(this).closest('.grid9');
                    errorContainer.find('.error1').remove();  
                }
            });
        });
        $('.pvmodule').on('click', function(){
            $('.error-message').remove();
            var isValid = true;

            $('#pvmodule_form .required').each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    if (site_lang =='en') {
                        $(this).after('<span class="error-message" style="color: red;">This field is required</span>');
                    }else {
                        $(this).after('<span class="error-message" style="color: red;">Dieses Feld ist erforderlich</span>');
                    }
                }
            });
            if (isValid) {
                var form_data   = $('#pvmodule_form').serialize();
                var action      = '<?php echo base_url('project/string/pvmodule'); ?>';
                var string_id   = $('#string_id').val();
                var name        = $('#string_name').val();
                var pvsite      = $('#pvsite').val();
                var quantity    = $('#quantity').val();
                var type        = $('#type').val();
                var supplier    = $('#supplier').val();
                $.ajax({
                    url  : action,
                    type : 'POST',
                    data : {data : form_data,id : string_id,name : name,site : pvsite},
                    success: function(data){
                        datatable(1);
                        $('.pvmodule_section').empty();
                        $('.pvmodule_section').append('<input type="hidden" name="quantity" value="'+quantity+'" >');
                        $('.pvmodule_section').append('<input type="hidden" name="type" value="'+type+'" >');
                        $('.pvmodule_section').append('<input type="hidden" name="supplier" value="'+supplier+'" >');
                    },
                });
            }
        })
        function datatable(value){
            var copy_id     = '';
            var string_id   = $('#string_id').val();
            var options = {
                url         :   '<?php echo base_url()."project/string/DTpvmodule"; ?>',
                data        :   { 'page' : 'pvmodule', 'id' : string_id},
                columns     :   [
                                    { 'data' : 'name' },
                                    { 'data' : 'type' },
                                    { 'data' : 'supplier' },
                                    { 'data' : 'optimizer' },
                                    { 'data' : 'action' },
                                ],
                // columndefs  :   [{ 'targets' : 11, 'sortable' : false }],
                order       :   [[1, 'desc']],
                destroy     :   value,
                drawCallback: function () {
                     
                }
            };
            
            ajaxdatatables('.datatables', options);
            setTimeout(function () {
                $('#pv_module_table .type').each(function () {
                    $(this).select2({
                        width: '100%' 
                    });
                });

                // Loop through each .supplier dropdown within #pv_module_table and initialize Select2
                $('#pv_module_table .supplier').each(function () {
                    $(this).select2({
                        width: '100%' 
                    });
                });

                // Loop through each .optimizer dropdown within #pv_module_table and initialize Select2
                $('#pv_module_table .optimizer').each(function () {
                    $(this).select2({
                        width: '100%' 
                    });
                });
            }, 3000);
        }
        $(document).on('change', '.type, .supplier, .optimizer', function(){
            var value   = $(this).val();
            console.log(value);
            var id      = $(this).attr('data-id');
            var type    = $(this).attr('data-type');
            update_pvmodule(value,id,type);
            
        });

        $(document).on('blur', '.name', function(){
            var value   = $(this).val();
            var id      = $(this).attr('data-id');
            var type    = $(this).attr('id');
            update_pvmodule(value,id,type);
        });

        function update_pvmodule(value,id,type)
        {
            var site    = $('#pvsite').val();
            console.log(site);
            $.ajax({
                url  : '<?php echo base_url()."project/string/update_pvmodule"; ?>',
                type : 'POST',
                data : {value : value,id : id,type : type,site :site},
                success: function(data){
                    // datatable();
                },
            });
        }

        $(document).on('click', '.add_pvm', function(){
            pvmodule(1);
        })

        function pvmodule(id)
        {
            var copy_id     = $('#copy_id').val();
            var string_id   = $('#string_id').val();
            var pvsite      = $('#pvsite').val();
            $.ajax({
                    url  : '<?php echo base_url()."project/string/pvmodule_dropdown"; ?>',
                    type : 'POST',
                    dataType: 'json',
                    data : {id : string_id,site : pvsite,copy_id : copy_id,update : id},
                    success: function(data){
                        // console.log(data);
                        $('.pvmodule_list').empty().append(data.pvmodule);
                        $('#stpower').empty().val(data.pvpower);
                        $('#stuoc').empty().val(data.pvuoc);
                        $('#stopt').empty().val(data.opt);
                    },
                });
        }

        $(function(){
            if (page_type != 4) {
                pvmodule(0);
                  
            }
            datatable(0);
        });

        $('#add_pv_module').on('click', function(){
            add_pvmodule(1);
        });

        $('#pvsite').on('change', function(){
            pvmodule(0);
            add_pvmodule(0);
        });

        $('#string_name').on('keyup', function(){
            add_pvmodule(0);
        })

        function add_pvmodule(id){
            var name        = $('#string_name').val();
            var pvsite      = $('#pvsite').val();
            var hasErrors = false;

            // Error placement logic
            function errorPlacement(errorMessage, element) {
                var errorContainer = element.closest('.grid9');
                errorContainer.find('label.error1').remove();  // Remove previous error
                var error = $('<label>').addClass('error1').attr('for', element.attr('id')).text(errorMessage);  // Create error message label
                error.appendTo(errorContainer);  // Append error message to container
            }

            // Clear previous error messages
            $('label.error1').remove();

            // Validate name field
            if (name == '') {
                if (site_lang == 'en') {
                    errorPlacement('String Name is required.', $('#string_name'));
                }else {
                    errorPlacement('Der String-Name ist erforderlich.', $('#string_name'));
                }
                hasErrors = true;
            }

            // Validate pvsite field
            if (pvsite == '') {
                if (site_lang == 'en') {
                    errorPlacement('PV Site is required.', $('#pvsite'));
                }else {
                    errorPlacement('PV-Standort ist erforderlich.', $('#pvsite'));
                }
                hasErrors = true;
            }

            // Show or hide the pvmodule section based on validation
            if (!hasErrors && id == '1') {
                $('.pvmodule_sec').removeClass('displaynone');
            } else {
                $('.pvmodule_sec').addClass('displaynone');
            }
        }

    </script>
<?php $this->endSection(); ?>
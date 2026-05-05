<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$mountsyst_id   = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pv_site        = isset($pvsite) ? $pvsite : '';
$type           = isset($type) ? $type : '';
$contacts       = isset($contacts) ? $contacts : '';
// print_r($result);exit();
$site_val       = isset($result['site']) ? $result['site'] : '';
$type_val       = isset($result['type']) ? $result['type'] : ''; 
$name           = isset($result['name']) ? $result['name'] : '';
$supplier       = isset($result['supplier']) ? $result['supplier'] : '';
$w_start        = isset($result['warranty_start']) ? $result['warranty_start'] : '';
$w_start_val    = isset($result['warranty_start']) ? date("d.m.Y", strtotime($result['warranty_start'])) : '';
$w_end          = isset($result['warranty_end']) ? $result['warranty_end'] : '';
$w_end_val      = isset($result['warranty_end']) ? date("d.m.Y", strtotime($result['warranty_end'])) : '';
$notes          = isset($result['notes']) ? $result['notes'] : '';
$msmanu         = isset($result['msmanu']) ? $result['msmanu'] : '';
$mstype         = isset($result['mstype']) ? $result['mstype'] : '';
$mssummary      = isset($result['mssummary']) ? $result['mssummary'] : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'mountsyst'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="form" name="addmountsyst" id="addmountsyst" method="post" action="<?php echo base_url();?>project/mountsyst/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                            <div class="grid3">
                                <label><?= lang('messages.Mountsystid').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="mountsyst_id" id="mountsyst_id" value="<?php echo $mountsyst_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.pvsite').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">

                                <select name="site" id="site">
                                    <option value="">Please Select</option>
                                    <?php foreach ($pv_site as $value): ?>
                                        <option value="<?php echo $value['id']; ?>" data-date="<?php echo $value['date']; ?>" <?php if ($site_val == $value['id']){ echo "Selected"; }  ?>>
                                            <?php echo $value['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Type').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <select name="type" id="type" class="type">
                                    <option value="">Please Select</option>
                                    <?php foreach ($type as $value): ?>
                                        <option value="<?php echo $value['id']; ?>" data-warranty="<?php echo $value['warrant']; ?>" <?php if ($type_val == $value['id']){ echo "Selected"; }  ?>>
                                            <?php echo $value['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Name').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="" name="name" id="name" value="<?php echo $name; ?>" />  

                            </div>
                            <div class="clear"></div>
                        </div>
                        
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Supplier').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <?php echo form_dropdown('supplier', $contacts, $supplier, ['id' => 'supplier']); ?>   

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty_start').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="" name="warranty_st" id="warranty_st" value="<?php echo $w_start_val; ?>" />  
                                <input type="hidden" class="" name="warranty_start" id="warranty_start" value="<?php echo $w_start; ?>" />  

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty_end').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="" name="warranty_ed" id="warranty_ed" value="<?php echo $w_end_val; ?>" />
                                <input type="hidden" class="" name="warranty_end" id="warranty_end" value="<?php echo $w_end; ?>" />

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="textarea_hg"><?= lang('messages.Notes').':'; ?></label>
                            </div>
                            <div class="grid9" >
                                <textarea rows="5" class="" name="notes" id="notes"><?php echo $notes; ?></textarea>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Msmanu').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="msmanu" id="msmanu" value="<?php echo $msmanu; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Mstype').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="mstype" id="mstype" value="<?php echo $mstype; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Mssummary').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="mssummary" id="mssummary" value="<?php echo $mssummary; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <input type="submit" name="add_pvmoduledb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>project/view_mountsyst" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
                            <div class="clear"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>   
<?php $this->endSection(); ?>

<?php $this->section('js') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript">
    var site_lang           = '<?php echo $site_lang; ?>';
    var validationMessages  = {
        en: {
            site: {
                required: "Pvsite field is required."
            },
            type: {
                required: "Type field is required."
            },
            name: {
                required: "Name field is required."
            }
        },
        ge: {
            site: {
                required: "Das Feld „Pvsite“ ist erforderlich."
            },
            type: {
                required: "Das Feld „Typ“ ist erforderlich.",
            },
            name: {
                required: "Das Namensfeld ist erforderlich."
            }
           
        }
    };
    $(document).ready(function() {
        $('#supplier, #site, #type').select2();
        $('#warranty_st').datepicker({
            dateFormat: 'dd.mm.yy',  // Set date format to dd.mm.yyyy
            onSelect: function(dateText) {
                // Convert the selected date to YYYY-MM-DD format
                var dateParts = dateText.split('.');
                var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd
                
                // Set the hidden input value for form submission
                $('#warranty_start').val(formattedDate);
            }
        });
        $('#warranty_ed').datepicker({
            dateFormat: 'dd.mm.yy',  // Set date format to dd.mm.yyyy
            onSelect: function(dateText) {
                // Convert the selected date to YYYY-MM-DD format
                var dateParts = dateText.split('.');
                var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0]; // yyyy-mm-dd
                
                // Set the hidden input value for form submission
                $('#warranty_end').val(formattedDate);
            }
        });
    });

    $('#site').on('change', function(){
        var selected    = $(this).find('option:selected');
        var selectedtype= $('#type').find('option:selected');
        var warranty    = selectedtype.data('warranty');  
        var date        = selected.data('date'); 
        var date_split  = date.split('-');
        $('#warranty_st').val(date_split[2]+'.'+date_split[1]+'.'+date_split[0]);
        $('#warranty_start').val(date_split[0]+'-'+date_split[1]+'-'+date_split[2]);
        site_startup_date   = date;
        if(warranty != undefined) {
            if (parseInt(warranty) > 0) {
                var year = parseInt(date_split[0]) + parseInt(warranty);
            }else {
                var year = parseInt(date_split[0]);
            }
            $('#warranty_ed').val(date_split[2]+'.'+date_split[1]+'.'+year);
            $('#warranty_end').val(year+'-'+date_split[1]+'-'+date_split[0]);
        }
    });
    $('#type,#name').on('change', function(){
        var type    = $('#type').val();
        var date    = $('#warranty_st').val();
        var name    = $('#name').val();
        if (type != '') {
            var selectedtype= $('#type').find('option:selected');
            var warranty    = selectedtype.data('warranty'); 
            var action      = '<?php echo base_url('project/mountsyst/calculation'); ?>';
            if (date != '') {
                var date_split = date.split('.');
                if (warranty != null) {
                    var year    = parseInt(date_split[2])+parseInt(warranty);
                }else {
                    var year    = date_split[2];
                }
                $('#warranty_ed').val(date_split[0]+'.'+date_split[1]+'.'+year);
                $('#warranty_end').val(year+'-'+date_split[1]+'-'+date_split[2]);
            }
            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : type},
                dataType: 'json',
                success: function(data){
                    console.log(data)  
                    $('#msmanu').val(data.msmanu);
                    $('#mstype').val(data.mstype);
                    if (name != '') {
                        $('#mssummary').val(name+' '+data.msmanu+' '+data.mstype);
                    }
                },
            });
            
        }
    })
   $(function() {
    var messages = validationMessages[site_lang]; // Assuming validationMessages is already defined
    // Initialize the jQuery Validation
    var validator = $(".form").validate({
        rules: {
            site: {
                required: true
            },
            type: {
                required: true
            },
            name: {
                required: true
            }
        },
        messages: messages,  
        errorPlacement: function(error, element) {
            var errorContainer = element.closest('.grid9');
            errorContainer.find('.error1').remove();
            error.removeClass('error');
            error.addClass('error1');
            error.appendTo(element.closest('.grid9'));  
        },
        submitHandler: function(form) {
            if ($(".form").valid()) {
                form.submit();  // Submit form if validation passes
            }
        }
    });

    $('.form input, .form select, .form textarea').on('change', function() {
        if ($(this).valid()) {  
            var errorContainer = $(this).closest('.grid9');
            errorContainer.find('.error1').remove();  
        }
    });
});

</script>
<?php $this->endSection(); ?>
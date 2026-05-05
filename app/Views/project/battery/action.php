<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$battery_id     = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pv_site        = isset($pvsite) ? $pvsite : '';
$type           = isset($type) ? $type : '';
// print_r($result);exit();
$name           = isset($result['name']) ? $result['name'] : '';
$serial_number  = isset($result['serial_number']) ? $result['serial_number'] : '';
$nrofbat        = isset($result['nrofbat']) ? $result['nrofbat'] : '';
$site_val       = isset($result['site']) ? $result['site'] : '';
$type_val       = isset($result['type']) ? $result['type'] : '';
$inverter_id    = isset($result['inverter']) ? $result['inverter'] : ''; 
$notes          = isset($result['notes']) ? $result['notes'] : '';
$bamanu         = isset($result['bamanu']) ? $result['bamanu'] : '';
$batype         = isset($result['batype']) ? $result['batype'] : '';
$bacap          = isset($result['bacap']) ? $result['bacap'] : '';
$basummary      = isset($result['basummary']) ? $result['basummary'] : '';
$w_start        = isset($result['warranty_start']) ? $result['warranty_start'] : '';
$w_start_val    = isset($result['warranty_start']) ? date("d.m.Y", strtotime($result['warranty_start'])) : '';
$w_end          = isset($result['warranty_end']) ? $result['warranty_end'] : '';
$w_end_val      = isset($result['warranty_end']) ? date("d.m.Y", strtotime($result['warranty_end'])) : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'battery'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="form" name="addbattery" id="addbattery" method="post" action="<?php echo base_url();?>project/battery/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                            <div class="grid3">
                                <label><?= lang('messages.Batteryid').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="battery_id" id="battery_id" value="<?php echo $battery_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Pvsite').':'; ?><span class="req">*</span></label>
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
                                <label><?= lang('messages.Name').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" name="name" id="name" value="<?php echo $name;?>"/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Serialnumber').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="" name="serialnumber" id="serialnumber" value="<?php echo $serial_number;?>"/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Nrofbat').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="number" class="required" name="nrofbat" id="nrofbat" value="<?php echo $nrofbat;?>"/>  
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
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Inverter').':'; ?></label>
                            </div>                      
                            <div class="grid9 units inverter_drop">
                                 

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
                                <label><?= lang('messages.Bamanu').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="bamanu" id="bamanu" value="<?php echo $bamanu; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Batype').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="batype" id="batype" value="<?php echo $batype; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Bacap').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="bacap" id="bacap" value="<?php echo $bacap; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Basummary').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="basummary" id="basummary" value="<?php echo $basummary; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <input type="submit" name="add_battery" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>project/view_battery" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript">
    var site_lang           = '<?php echo $site_lang; ?>';
    var inverter_id         = '<?php echo $inverter_id; ?>';
    var validationMessages  = {
        en: {
            name: {
                required: "Name field is required."
            },
            site: {
                required: "Pvsite field is required."
            },
            nrofbat: {
                required: "Nrofbat field is required."
            },
            type: {
                required: "Type field is required."
            }
        },
        ge: {
            name: {
                required: "Das Namensfeld ist erforderlich."
            },
            pvsite: {
                required: "Das Feld „Pvsite“ ist erforderlich."
            },
            nrofbat: {
                required: "Das Feld „Anzahl der Batteriemodule“ ist erforderlich."
            },
            type: {
                required: "Das Typ ist erforderlich.",
            }
           
        }
    };
    $(document).ready(function() {
        $('#site,#type').select2();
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
        add_inverter();
    });
    $('#site').on('change',function(){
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
            $('#warranty_end').val(year+'-'+date_split[1]+'-'+date_split[2]);
        }
        add_inverter();
    })

    $('#type,#name,#nrofbat').on('change', function(){
        var type    = $('#type').val();
        var date    = $('#warranty_st').val();
        var name    = $('#name').val();
        var nrofbat = $('#nrofbat').val();
        if (type != '') {
            var selectedtype= $('#type').find('option:selected');
            var warranty    = selectedtype.data('warranty'); 
            var action      = '<?php echo base_url('project/battery/calculation'); ?>';
            if (date != '') {
                var date_split = date.split('.');
                if (warranty != null) {
                    var year    = parseInt(date_split[2])+parseInt(warranty);
                }else {
                    var year    = date_split[2];
                }
                $('#warranty_ed').val(date_split[0]+'.'+date_split[1]+'.'+year);
                $('#warranty_end').val(year+'-'+date_split[1]+'-'+date_split[0]);
            }
            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : type},
                dataType: 'json',
                success: function(data){
                    console.log(data)  
                    $('#bamanu').val(data.bamanu);
                    $('#batype').val(data.batype);
                    if (nrofbat != '') {
                        var result = (nrofbat * data.nominal) / 1000
                        $('#bacap').val(result);
                        if (name != '') {
                            $('#basummary').val(name+' '+data.bamanu+' '+data.batype+' '+result+'kWh');
                        }
                    }
                    
                },
            });
            
        }
    })
    function add_inverter(){
        var site    = $('#site').val();
        if (site != '') {
            var action  = '<?php echo base_url('project/battery/addinverter'); ?>';

            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : site},
                dataType: 'json',
                success: function(data){
                    console.log(data)
                    $('.inverter_drop').empty().append(data.inverter_drop);
                    // $('#string_id').val(string_id);
                    // $('#string_id').select2();
                    $('#inverter').chosen("destroy"); 
                    $('#inverter').chosen(config['.chosen-select']);
                    var preselectedValues = inverter_id.split(',');
                    $('#inverter').val(preselectedValues);
                    $('#inverter').trigger("chosen:updated");   
                },
            });
        }
    }
   $(function() {
    var messages = validationMessages[site_lang]; 
    
    var validator = $(".form").validate({
        ignore: [],
        rules: {
            name: {
                required: true
            },
            site: {
                required: true
            },
            nrofbat: {
                required: true
            },
            type: {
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
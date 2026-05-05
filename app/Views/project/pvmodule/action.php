<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    PvModule
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$pvmodule_id= isset($id) ? $id : '';
$site_lang  = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pv_site    = isset($pvsite) ? $pvsite : '';
$pvmodule   = isset($pvmodule) ? $pvmodule : '';
$string     = isset($string) ? $string : '';
$contacts   = isset($contact) ? $contact : '';
$optimizer  = isset($optimizer) ? $optimizer : '';
// print_r($result);exit();
$type       = isset($result['type']) ? $result['type'] : '';
$site       = isset($result['site']) ? $result['site'] : '';
$string_id  = isset($result['string_id']) ? $result['string_id'] : '';
$name       = isset($result['name']) ? $result['name'] : '';
$supplier   = isset($result['supplier']) ? $result['supplier'] : '';
$optimizers = isset($result['optimizer']) ? $result['optimizer'] : '';
$w_start    = isset($result['warranty_start']) ? $result['warranty_start'] : '';
$w_start_val= ($w_start != '') ? date("d.m.Y", strtotime($result['warranty_start'])) : '';
$w_end      = isset($result['warranty_end']) ? $result['warranty_end'] : '';
$w_end_val  = ($w_end != '') ? date("d.m.Y", strtotime($result['warranty_end'])) : '';
$note       = isset($result['note']) ? $result['note'] : '';
$pvmanu     = isset($result['pvmanu']) ? $result['pvmanu'] : '';
$pvtype     = isset($result['pvtype']) ? $result['pvtype'] : '';
$pvstring   = isset($result['pvstring']) ? $result['pvstring'] : '';
$pvpower    = isset($result['pvpower']) ? $result['pvpower'] : '';
$pvumpp     = isset($result['pvumpp']) ? $result['pvumpp'] : '';
$pvimpp     = isset($result['pvimpp']) ? $result['pvimpp'] : '';
$pvuoc      = isset($result['pvuoc']) ? $result['pvuoc'] : '';
$pvisc      = isset($result['pvisc']) ? $result['pvisc'] : '';
$pvtcvoc    = isset($result['pvtcvoc']) ? $result['pvtcvoc'] : '';
$pvlen      = isset($result['pvlen']) ? $result['pvlen'] : '';
$pvwid      = isset($result['pvwid']) ? $result['pvwid'] : '';
$pvhei      = isset($result['pvhei']) ? $result['pvhei'] : '';
$pvoptmanu  = isset($result['pvoptmanu']) ? $result['pvoptmanu'] : '';
$pvopttype  = isset($result['pvopttype']) ? $result['pvopttype'] : '';
$pvsummary  = isset($result['pvsummary']) ? $result['pvsummary'] : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form new-act">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'pvmodule'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="add_pvmodule form" name="addPvmoduledb" id="addPvmoduledb" method="post" action="<?php echo base_url();?>project/pvmodule/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                            <div class="grid3">
                                <label><?= lang('messages.Pvmoduleid'); ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="pvmodule_id" id="pvmodule_id" value="<?php echo $pvmodule_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectsite'); ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <!-- <?php echo form_dropdown('site', $pv_site, $site, ['id' => 'pvsite']); ?> -->
                                <select name="site" id="pvsite">
                                    <option value="">Please Select</option>
                                    <?php foreach ($pv_site as $value): ?>
                                        <option value="<?php echo $value['id']; ?>" data-date="<?php echo $value['date']; ?>" <?php if ($site == $value['id']){ echo "Selected"; }  ?>>
                                            <?php echo $value['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Type'); ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <select name="type" id="type" class="type">
                                    <option value="">Please Select</option>
                                    <?php foreach ($pvmodule as $value): ?>
                                        <option value="<?php echo $value['id']; ?>" data-warranty="<?php echo $value['warrant']; ?>" <?php if ($type == $value['id']){ echo "Selected"; }  ?>>
                                            <?php echo $value['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Name'); ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" name="name" class="name" id="name"  value="<?php echo $name; ?>" > 
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.String'); ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units string_drop">
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Supplier'); ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <?php echo form_dropdown('supplier', $contacts , $supplier, ['id' => 'supplier', 'class' => 'supplier']); ?>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Optimizer'); ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <select name="optimizer" id="optimizer" class="optimizer">
                                    <option value="">Please Select</option>
                                    <?php foreach ($optimizer as $value): ?>
                                        <option value="<?php echo $value['id']; ?>" data-manufacturer="<?php echo $value['manufacturer']; ?>" data-optname="<?php echo $value['name']; ?>" <?php if ($optimizers == $value['id']){ echo "Selected"; } ?>>
                                            <?php echo $value['value']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty_start'); ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="" name="warranty_st" id="warranty_st" value="<?php echo $w_start_val; ?>" />  
                                <input type="hidden" class="" name="warranty_start" id="warranty_start" value="<?php echo $w_start; ?>" /> 
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty_end'); ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="" name="warranty_ed" id="warranty_ed" value="<?php echo $w_end_val; ?>" />
                                <input type="hidden" class="" name="warranty_end" id="warranty_end" value="<?php echo $w_end; ?>" />
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Notes'); ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <textarea name="note" class="notes" id="notes"><?php echo $note; ?></textarea>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvpower'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvpower" class="pvpower read_only" value="<?php echo $pvpower; ?>" readonly>
                                <span class="unit_sec">Wp</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvumpp'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvumpp" class="pvumpp read_only" value="<?php echo $pvumpp; ?>" readonly>
                                <span class="unit_sec">V</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvimpp'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvimpp" class="pvimpp read_only" value="<?php echo $pvimpp; ?>" readonly>
                                <span class="unit_sec">A</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvuoc'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvuoc" class="pvuoc read_only" value="<?php echo $pvuoc; ?>" readonly>
                                <span class="unit_sec">V</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvisc'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvisc" class="pvisc read_only" value="<?php echo $pvisc; ?>" readonly>
                                <span class="unit_sec">A</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvtcvoc'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvtcvoc" class="pvtcvoc read_only" value="<?php echo $pvtcvoc; ?>" readonly>
                                <span class="unit_sec">%/°C</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvlen'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvlen" class="pvlen read_only" value="<?php echo $pvlen; ?>" readonly>
                                <span class="unit_sec">mm</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvwid'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvwid" class="pvwid read_only" value="<?php echo $pvwid; ?>" readonly>
                                <span class="unit_sec">mm</span>
                            </div>                        
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label class="lab-txt"><?= lang('messages.Pvhei'); ?></label>
                            </div>
                            <div class="grid9" >
                                <input type="text" name="pvhei" class="pvhei read_only" value="<?php echo $pvhei; ?>" readonly>
                                <span class="unit_sec">mm</span>
                            </div>                        
                        </div>
                        <input type="hidden" name="pvmanu" class="pvmanu " value="<?php echo $pvmanu; ?>" >
                        <input type="hidden" name="pvtype" class="pvtype " value="<?php echo $pvtype; ?>" >
                        <input type="hidden" name="pvstring" class="pvstring " value="<?php echo $pvstring; ?>" >
                        <input type="hidden" name="pvopttype" class="pvopttype" value="<?php echo $pvopttype; ?>" >
                        <input type="hidden" name="pvoptmanu" class="pvoptmanu" value="<?php echo $pvoptmanu; ?>" >
                        <input type="hidden" name="pvsummary" class="pvsummary" value="<?php echo $pvsummary; ?>" >
                        <div class="formRow fullrow">
                            <input type="submit" name="add_optimizerdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>project/view_pvmodule" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
    var string_id           = '<?php echo $string_id; ?>';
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
            },
            string: {
                required: "String field is required.",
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
            },
            string: {
                required: "Das String-Feld ist erforderlich.",
            }
           
        }
    };
    var site_startup_date   = '';
    $(function(){
        $('#pvsite, #type, #supplier,#optimizer').select2();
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
        var messages = validationMessages[site_lang];
        $(".form").validate({
            rules: {
                site: {
                    required: true
                },
                type: {
                    required: true
                },
                name: {
                    required: true,
                },
                string: {
                    required: true,
                }
            },
            messages: messages,
            errorPlacement: function(error, element) {
                var errorContainer = element.closest('.grid9');
                errorContainer.find('.error1').remove();
                error.removeClass('error');
                error.addClass('error1'); // Add custom class to error messages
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
        add_string();
        optimizer();
    });
    $('#pvsite').on('change', function(){
        add_string();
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
    });

    $(document).on('change', '#string_id', function(){
        var string = $(this).find('option:selected').text();
        $('.pvstring').empty().val(string);
    })

    $(document).on('change', '#optimizer', function(){
        optimizer();
    })

    function optimizer() {
        var optimizer = $('#optimizer').find('option:selected');
        var manu    = optimizer.data('manufacturer');
        var name    = optimizer.data('optname');
        $('.pvoptmanu').val(manu);
        $('.pvopttype').val(name);
    }

    function add_string(){
        var site    = $('#pvsite').val();
        if (site != '') {
            var action  = '<?php echo base_url('project/pvmodule/addstring'); ?>';

            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : site},
                dataType: 'json',
                success: function(data){
                    $('.string_drop').empty().append(data.string_drop);
                    $('#string_id').val(string_id);
                    $('#string_id').select2();
                },
            });
        }
    }

    $('#type').on('change', function(){
        var type    = $('#type').val();
        var date    = $('#warranty_st').val();
        if (type != '') {
            var action  = '<?php echo base_url('project/pvmodule/addpvmoduledb'); ?>';

            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : type},
                dataType: 'json',
                success: function(data){

                    var pv_mod  = data.pvmoduledb;
                    console.log(pv_mod)
                    $('.pvpower').empty().val(pv_mod.pmpp);
                    $('.pvumpp').empty().val(pv_mod.umpp);
                    $('.pvimpp').empty().val(pv_mod.impp);
                    $('.pvuoc').empty().val(pv_mod.uoc);
                    $('.pvisc').empty().val(pv_mod.isc);
                    $('.pvtcvoc').empty().val(pv_mod.tcvoc);
                    $('.pvlen').empty().val(pv_mod.length);
                    $('.pvwid').empty().val(pv_mod.width);
                    $('.pvhei').empty().val(pv_mod.height);
                    $('.pvmanu').empty().val(pv_mod.manufacturer);
                    $('.pvtype').empty().val(pv_mod.name);
                    if (date != '') {
                        var date_split = date.split('.');
                        if (pv_mod.product_warranty != null) {
                            console.log(pv_mod.product_warranty);
                            var year    = parseInt(date_split[2])+parseInt(pv_mod.product_warranty);
                        }else {
                            var year    = date_split[2];
                        }
                        $('#warranty_ed').val(date_split[0]+'.'+date_split[1]+'.'+year);
                        $('#warranty_end').val(year+'-'+date_split[1]+'-'+date_split[0]);
                    }
                },
            });
        }
    })
</script>
<?php $this->endSection(); ?>
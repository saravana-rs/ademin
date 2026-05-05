<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$pvmoduldb_id   = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$name           = isset($result['name']) ? $result['name'] : '';
$manufacturer   = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$umpp           = isset($result['umpp']) ? $result['umpp'] : '';
$impp           = isset($result['impp']) ? $result['impp'] : '';
$uoc            = isset($result['uoc']) ? $result['uoc'] : '';
$isc            = isset($result['isc']) ? $result['isc'] : '';
$pmpp           = isset($result['pmpp']) ? $result['pmpp'] : '';
$tcvoc          = isset($result['tcvoc']) ? $result['tcvoc'] : '';
$length         = isset($result['length']) ? $result['length'] : '';
$width          = isset($result['width']) ? $result['width'] : '';
$height         = isset($result['height']) ? $result['height'] : '';
$warranty       = isset($result['product_warranty']) ? $result['product_warranty'] : '';
$notes          = isset($result['notes']) ? $result['notes'] : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="form" name="addPvmoduledb" id="addPvmoduledb" method="post" action="<?php echo base_url();?>items/pvmodule/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.PvmoduledbId').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="Pvmoduledb_id" id="Pvmoduledb_id" value="<?php echo $pvmoduldb_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Name').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" name="name" id="name" value="<?php echo $name; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Manufacturer').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" name="manufacturer" id="manufacturer" value="<?php echo $manufacturer; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Umpp').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="required number" name="umpp" id="umpp" value="<?php echo $umpp; ?>" />  
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Impp').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="required number" name="impp" id="impp" value="<?php echo $impp; ?>" />
                                <span class="unit_sec">A</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Uoc').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="required number" name="uoc" id="uoc" value="<?php echo $uoc; ?>" />  
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Isc').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="required number" name="isc" id="isc" value="<?php echo $isc; ?>" />  
                                <span class="unit_sec">A</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Pmpp').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="required number" name="pmpp" id="pmpp" value="<?php echo $pmpp; ?>" />
                                <span class="unit_sec">Wp</span>
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Tcvoc').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="text" class="required number" name="tcvoc" id="tcvoc" value="<?php echo $tcvoc; ?>" />
                                <span class="unit_sec">%/°C</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Length').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="required number" name="length" id="length" value="<?php echo $length; ?>" />  
                                <span class="unit_sec">mm</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Width').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="required number" name="width" id="width" value="<?php echo $width; ?>" />  
                                <span class="unit_sec">mm</span>
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Height').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="height" id="height" value="<?php echo $height; ?>" />  
                                <span class="unit_sec">mm</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="warranty" id="warranty" value="<?php echo $warranty; ?>" />  
                                <span class="unit_sec"><?= lang('messages.Years'); ?></span>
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
                            <input type="submit" name="add_pvmoduledb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>items/view_pvmoduledb" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
<script type="text/javascript">
    var site_lang           = '<?php echo $site_lang; ?>';
    console.log(site_lang);
    var validationMessages  = {
        en: {
            name: {
                required: "Name field is required."
            },
            manufacturer: {
                required: "Manufacturer field is required."
            },
            umpp: {
                required: "Umpp field is required.",
                number: "Umpp must be a number."
            },
            impp: {
                required: "Impp field is required.",
                number: "Impp must be a number."
            },
            uoc: {
                required: "Uoc field is required.",
                number: "Uoc must be a number."
            },
            isc: {
                required: "Isc field is required.",
                number: "Isc must be a number."
            },
            pmpp: {
                required: "Pmpp field is required.",
                digits: "Pmpp must be a number."
            },
            tcvoc: {
                required: "Tcvoc field is required.",
                number: "Tcvoc must be a number."
            },
            length: {
                required: "Length field is required.",
                digits: "Length must be a number."
            },
            width: {
                required: "Width field is required.",
                digits: "Width must be a number."
            },
            height: {
                required: "Height field is required.",
                digits: "Height must be a number."
            },
            warranty: {
                required: "Product warranty field is required.",
                digits: "Product warranty must be a number."
            },
        },
        ge: {
            name: {
                required: "Typ ist erforderlich."
            },
            manufacturer: {
                required: "Hersteller ist erforderlich."
            },
            umpp: {
                required: "Umpp ist erforderlich.",
                number: "Umpp muss eine Zahl sein."
            },
            impp: {
                required: "Impp ist erforderlich.",
                number: "Impp muss eine Zahl sein."
            },
            uoc: {
                required: "Uoc ist erforderlich.",
                number: "Uoc muss eine Zahl sein."
            },
            isc: {
                required: "Isc ist erforderlich.",
                number: "Isc muss eine Zahl sein."
            },
            pmpp: {
                required: "Pmpp ist erforderlich.",
                digits: "Pmpp muss eine Zahl sein."
            },
            tcvoc: {
                required: "Tcvoc ist erforderlich.",
                number: "Tcvoc muss eine Zahl sein."
            },
            length: {
                required: "Länge ist erforderlich.",
                digits: "Länge muss eine Zahl sein."
            },
            width: {
                required: "Breite ist erforderlich.",
                digits: "Breite muss eine Zahl sein."
            },
            height: {
                required: "Das Feld „Höhe“ ist erforderlich.",
                digits: "Die Höhe muss eine Zahl sein."
            },
            warranty: {
                required: "Das Feld „Produktgarantie“ ist erforderlich.",
                digits: "Die Produktgarantie muss eine Nummer sein."
            },
        }
    };
    // jQuery.noConflict();
   $(function() {
    var messages = validationMessages[site_lang]; // Assuming validationMessages is already defined

    // Initialize the jQuery Validation
    var validator = $(".form").validate({
        rules: {
            name: {
                required: true
            },
            manufacturer: {
                required: true
            },
            umpp: {
                required: true,
                number: true
            },
            impp: {
                required: true,
                number: true
            },
            uoc: {
                required: true,
                number: true
            },
            isc: {
                required: true,
                number: true
            },
            pmpp: {
                required: true,
                digits: true
            },
            tcvoc: {
                required: true,
                number: true
            },
            length: {
                required: true,
                digits: true
            },
            width: {
                required: true,
                digits: true
            },
            height: {
                required: true,
                digits: true
            },
            warranty: {
                required: true,
                digits: true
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
<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
// print_r($result);exit();
$optimizerdb_id = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$name           = isset($result['name']) ? $result['name'] : '';
$manufacturer   = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$uinmin         = isset($result['uinmin']) ? $result['uinmin'] : '';
$uinmax         = isset($result['uinmax']) ? $result['uinmax'] : '';
$iinmax         = isset($result['iinmax']) ? $result['iinmax'] : '';
$uoutmax        = isset($result['uoutmax']) ? $result['uoutmax'] : '';
$ioutmax        = isset($result['ioutmax']) ? $result['ioutmax'] : '';
$uoutlim        = isset($result['uoutlim']) ? $result['uoutlim'] : '';
$pmax           = isset($result['pmax']) ? $result['pmax'] : '';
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
                    <form class="add_pvmodule form" name="addPvmoduledb" id="addPvmoduledb" method="post" action="<?php echo base_url();?>items/optimizer/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Optimizerdb').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="optimizerdb_id" id="optimizerdb_id" value="<?php echo $optimizerdb_id; ?>" />  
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
                                <label><?= lang('messages.Uinmin').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="uinmin" id="uinmin" value="<?php echo $uinmin; ?>" />  
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Uinmax').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="uinmax" id="uinmax" value="<?php echo $uinmax; ?>" />
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Iinmax').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="iinmax" id="iinmax" value="<?php echo $iinmax; ?>" />  
                                <span class="unit_sec">A</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Uoutmax').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="uoutmax" id="uoutmax" value="<?php echo $uoutmax; ?>" />  
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Ioutmax').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="ioutmax" id="ioutmax" value="<?php echo $ioutmax; ?>" />
                                <span class="unit_sec">A</span>
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Uoutlim').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="uoutlim" id="uoutlim" value="<?php echo $uoutlim; ?>" />
                                <span class="unit_sec">V</span>
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Pmax').':'; ?></label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="number" name="pmax" id="pmax" value="<?php echo $pmax; ?>" />
                                <span class="unit_sec">W</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Warranty').':'; ?></label>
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
                        <div class="formRow fullrow">
                            <input type="submit" name="add_optimizerdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>items/optimizerdb" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
    console.log(site_lang)
    var validationMessages  = {
        en: {
            name: {
                required: "Name field is required."
            },
            manufacturer: {
                required: "Manufacturer field is required."
            }
        },
        ge: {
            name: {
                required: "Das Typnsfeld ist erforderlich."
            },
            manufacturer: {
                required: "Das Herstellerfeld ist erforderlich."
            }
        }
    };

    jQuery.noConflict();
    jQuery(function($) {
        $.validator.addMethod("decimal", function(value, element) {
            return this.optional(element) || /^-?\d*(\.\d+)?$/.test(value);
        }, "Please enter a valid number.");
        console.log(site_lang)
        // var messages = validationMessages['ge'];
        $(".form").validate({
            rules: {
                name: {
                    required: true
                },
                manufacturer: {
                    required: true
                }
            },
            onfocusout: function(element) {
                $(element).valid();
            },
            messages:validationMessages[site_lang],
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
</script>
<?php $this->endSection(); ?>
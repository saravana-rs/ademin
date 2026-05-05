<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$log_id         = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pvsite         = isset($pvsite) ? $pvsite : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'logbook'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="form" name="addlogbook" id="addlogbook" method="post" action="<?php echo base_url();?>various/logbook/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                            <div class="grid3">
                                <label><?= lang('messages.Pvsite').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <?php echo form_dropdown('pvsite', $pvsite, '', ['id' => 'pvsite']); ?> 
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Entry').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <textarea rows="5" class="" name="entry" id="entry"></textarea>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Notes').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <textarea rows="5" class="" name="notes" id="notes"></textarea>
                            </div>
                        </div>
                        
                        <div class="formRow">
                            <input type="submit" name="add_logbook" value="<?= lang('messages.Createnewentry'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>various/view_logbook" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
            pvsite: {
                required: "Pvsite field is required."
            },
            entry: {
                required: "Entry field is required."
            }
        },
        ge: {
            pvsite: {
                required: "Das Feld „Pvsite“ ist erforderlich."
            },
            entry: {
                required: "Das Feld „Eintrag“ ist erforderlich.",
            }
           
        }
    };
    $(document).ready(function() {
        $('#pvsite').select2();
    });
   $(function() {
    var messages = validationMessages[site_lang]; // Assuming validationMessages is already defined
    // Initialize the jQuery Validation
    var validator = $(".form").validate({
        rules: {
            pvsite: {
                required: true
            },
            entry: {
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
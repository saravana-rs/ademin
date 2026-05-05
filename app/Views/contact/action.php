<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Contact
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
// print_r($result);exit();
$contact_id     = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$contact_type   = isset($contacttype) ? $contacttype : '';
$type           = isset($result['type']) ? explode(',', $result['type']) : '';
// print_r($type);exit();
$name           = isset($result['name']) ? $result['name'] : '';
$first_name     = isset($result['first_name']) ? $result['first_name'] : '';
$surname        = isset($result['surname']) ? $result['surname'] : '';
$street         = isset($result['street']) ? $result['street'] : '';
$zipcode        = isset($result['zipcode']) ? $result['zipcode'] : '';
$location       = isset($result['location']) ? $result['location'] : '';
$telnumber      = isset($result['telnumber']) ? $result['telnumber'] : '';
$email          = isset($result['email']) ? $result['email'] : '';
$notes          = isset($result['notes']) ? $result['notes'] : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'contact'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="add_contact form" name="add_contact" id="add_contact" method="post" action="<?php echo base_url();?>contact/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Contactid').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="contact_id" id="contact_id" value="<?php echo $contact_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Type').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <?php echo form_dropdown('type[]', $contact_type, $type, ['id' => 'type', 'class' => 'chosen-select', 'multiple' => 'multiple']); ?> 
                               
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Contactname').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="" name="name" id="name" value="<?php echo $name; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Firstname').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="" name="first_name" id="first_name" value="<?php echo $first_name; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Surname').':'; ?></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="text" class=" " name="surname" id="surname" value="<?php echo $surname; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Street').':'; ?></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="text" class=" " name="street" id="street" value="<?php echo $street; ?>" />
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Zipcode').':'; ?></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="text" class=" " name="zipcode" id="zipcode" value="<?php echo $zipcode; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Location').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="text" class=" " name="location" id="location" value="<?php echo $location; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Telephone').':'; ?></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="text" class=" " name="telnumber" id="telnumber" value="<?php echo $telnumber; ?>" />
                            </div>
                            <div class="clear"></div>
                        </div> 
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Emailid').':'; ?></label>
                            </div>                      
                            <div class="grid9 ">
                                <input type="email" class=" " name="email" id="email" value="<?php echo $email; ?>" />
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
                            <input type="submit" name="add_contact" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>contact/view_contact" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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

<script type="text/javascript">

    var site_lang = '<?php echo $site_lang; ?>';
    var validationMessages = {
        en: {

            location: {
                required: "Location field is required"
            },
            'type[]': {
                selectNotEmpty: "Type field is required."
            },
        },
        ge: {

            location: {
                required: "Das Feld „Standort“ ist erforderlich"
            },
            'type[]': {
                selectNotEmpty: "Das Feld „Typ“ ist erforderlich."
            },
        }
    };
    $(document).ready(function() {
    // $(function() {
        var messages = validationMessages[site_lang]; 
        $.validator.addMethod("selectNotEmpty", function (value, element) {
            console.log('validator triggered for', $(element).attr('name')); // Log the name of the element
            if ($(element).is('select')) {
                return $(element).val() && $(element).val().length > 0;  // For multi-select
            } else if ($(element).is(':checkbox')) {
                return $('input[name="type[]"]:checked').length > 0;  // For checkboxes
            }
            return false;
        }, messages['type[]'].selectNotEmpty);
        $(".form").validate({
            ignore: [],
            rules: {
                location: {
                    required: true,
                },
                'type[]': {
                    selectNotEmpty: true,
                },
                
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
<script type="text/javascript">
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
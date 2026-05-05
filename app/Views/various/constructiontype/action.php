<?php $this->extend('common/layout/layout') ?>

<?php $this->section('pageheading') ?>    

    Contact Type

<?php $this->endSection(); ?>

    

<?php $this->section('content') ?>    

<?php

$constructiontype_id     = isset($id) ? $id : '';

$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';

$status         = isset($status) ? $status : '';

$english_name   = isset($result['english_name']) ? $result['english_name'] : '';

$german_name    = isset($result['germany_name']) ? $result['germany_name'] : '';

$result_status  = isset($result['status']) ? $result['status'] : '';



?>

<div id="content" style="width:100%;margin-left:0px;">

    <div class="wrapper">

        <div class="widget action_form">

            <div class="fluid">

                <div class="widget fluid">

                    <div class="whead"><h6><?= lang('messages.'.$page); ?></h6>

                        <div class="clear"></div>

                    </div> 

                    <form class="add_contacttype form" name="addcontacttype" id="addcontacttype" method="post" action="<?php echo base_url();?>various/constructiontype/action" enctype="multipart/form-data">

                        <div class="formRow">

                            <div class="grid3">

                                <label><?= lang('messages.ConstructiontypeID').':'; ?><span class="req">*</span></label>

                            </div>                      

                            <div class="grid9">

                                <input type="text" class="required" readonly="y" name="constype_id" id="constype_id" value="<?php echo $constructiontype_id; ?>" />  

                            </div>

                            <div class="clear"></div>

                        </div>

                        <div class="formRow">

                            <div class="grid3">

                                <label><?= lang('messages.Englishname').':'; ?><span class="req">*</span></label>

                            </div>                      

                            <div class="grid9">

                                <input type="text" class="required" name="english_name" id="english_name" value="<?php echo $english_name; ?>" />

                            </div>

                            <div class="clear"></div>

                        </div>

                        <div class="formRow">

                            <div class="grid3">

                                <label><?= lang('messages.Germanname').':'; ?><span class="req">*</span></label>

                            </div>                      

                            <div class="grid9">

                                <input type="text" class="required" name="germany_name" id="germany_name" value="<?php echo $german_name; ?>" />  

                            </div>

                            <div class="clear"></div>

                        </div>

                        <div class="formRow">

                            <div class="grid3">

                                <label><?= lang('messages.Status').':'; ?><span class="req">*</span></label>

                            </div>                      

                            <div class="grid9 units">

                                <?php echo form_dropdown('status', $status, $result_status, ['id' => 'status']); ?>

                            </div>

                            <div class="clear"></div>

                        </div>

                        

                        <div class="formRow fullrow">

                            <input type="submit" name="add_optimizerdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />

                            <a href="<?php echo base_url(); ?>various/view_constructiontype" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>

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

    var validationMessages  = {

        en: {

            construction_type_id: {

                required: "Id is required."

            },

            english_name: {

                required: "English Name field is required."

            },

            germany_name: {

                required: "German Name field is required.",

            },

            status: {

                required: "Status field is required.",

            }

        },

        ge: {

            contact_type_id: {

                required: "Eine ID ist erforderlich."

            },

            english_name: {

                required: "Das englische Namensfeld ist erforderlich."

            },

            germany_name: {

                required: "Das Feld Deutscher Name ist erforderlich.",

            },

            status: {

                required: "Das Statusfeld ist erforderlich.",

            }

        }

    };

    $(function(){



        var messages = validationMessages[site_lang];

        $(".form").validate({

            rules: {

                contact_type_id: {

                    required: true

                },

                english_name: {

                    required: true

                },

                german_name: {

                    required: true,

                },

                status: {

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

    });

</script>

<?php $this->endSection(); ?>
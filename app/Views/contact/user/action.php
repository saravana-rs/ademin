<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    User
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
// print_r($id);exit();
$user_id    = isset($id) ? $id : '';
$site_lang  = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$staff_list = isset($staff_list) ? $staff_list : '';
$status_list= isset($status) ? $status : '';
$type       = isset($page_type) ? $page_type : '';
$name       = isset($name) ? $name : '';
$status     = isset($status_val) ? $status_val : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <?php if ($type == '1') { ?>
                        <div class="whead"><h6><?= lang('messages.AddUser'); ?></h6>
                            <div class="clear"></div>
                        </div> 
                        <form class="add_user form" name="add_user" id="add_user" method="post" action="<?php echo base_url();?>contact/user/action" enctype="multipart/form-data">
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.Userid'); ?></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="text" class="required" readonly="y" name="user_id" id="user_id" value="<?php echo $user_id; ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.StaffName'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <?php echo form_dropdown('staff_name', $staff_list, '', ['id' => 'staff_name', 'name' => 'staff_name', 'class' => '']); ?> 
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.Username'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="text" class="" name="u_name" id="u_name" value="<?php  ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.Password'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="password" class="" name="password" id="password" value="<?php  ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.UserStatus'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9 ">
                                    <?php echo form_dropdown('status', $status_list, '', ['id' => 'status', 'name' => 'status', 'class' => 'status']); ?> 
                                </div>
                                <div class="clear"></div>
                            </div>
                            
                            <div class="formRow fullrow">
                                <input type="submit" name="add_user" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                                <a href="<?php echo base_url(); ?>contact/view_user" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
                                <div class="clear"></div>
                            </div>
                        </form>
                    <?php } elseif ($type == '2') { ?>
                        <div class="whead"><h6><?= lang('messages.UserPasswordChange'); ?></h6>
                            <div class="clear"></div>
                        </div> 
                        <form class="change_password" name="change_password" id="change_password" method="post" action="<?php echo base_url();?>contact/user/password" enctype="multipart/form-data">
                            <input type="hidden" class="required" readonly="y" name="user_id" id="user_id" value="<?php echo $user_id; ?>" />  
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.Username'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="text" readonly class="" name="u_name" id="u_name" value="<?php echo $name ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.NewPassword'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="password" class="" name="password" id="password" value="<?php  ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.ConfirmPassword'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="password" class="" name="c_password" id="c_password" value="<?php  ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            
                            <div class="formRow fullrow">
                                <input type="submit" name="change_password" value="<?= lang('messages.ChangePassword'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                                <div class="clear"></div>
                            </div>
                        </form>
                    <?php } elseif ($type == '3') { ?>
                        <div class="whead"><h6><?= lang('messages.UserStatusChange'); ?></h6>
                            <div class="clear"></div>
                        </div> 
                        <form class="change_status" name="change_status" id="change_status" method="post" action="<?php echo base_url();?>contact/user/status" enctype="multipart/form-data">
                            <input type="hidden" class="required" readonly="y" name="user_id" id="user_id" value="<?php echo $user_id; ?>" />  
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.Username'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9">
                                    <input type="text" readonly class="" name="u_name" id="u_name" value="<?php echo $name ?>" />  
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.UserStatus'); ?><span class="req">*</span></label>
                                </div>                      
                                <div class="grid9 ">
                                    <?php echo form_dropdown('status', $status_list, $status, ['id' => 'status', 'name' => 'status', 'class' => 'status']); ?> 
                                </div>
                                <div class="clear"></div>
                            </div>
                            <div class="formRow fullrow">
                                <input type="submit" name="change_status" value="<?= lang('messages.UserStatusChange'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                                <div class="clear"></div>
                            </div>
                        </form>
                    <?php } ?>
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
            staff_name: {
                selectNotEmpty: "Staff Name is required."
            },
            u_name: {
                required: "User name is required."
            },
            password: {
                required: "Password is required."
            },
            status: {
                selectNotEmpty: "Status is required."
            }
        },
        ge: {
            staff_name: {
                selectNotEmpty: "Mitarbeitername ist erforderlich."
            },
            u_name: {
                required: "Benutzername ist erforderlich."
            },
            password: {
                required: "Passwort ist erforderlich."
            },
            status: {
                selectNotEmpty: "Status ist erforderlich."
            }
        }
    };
    var passwordMessages  = {
        en: {
            password: {
                required: "Password is required.",
                minlength: "Password must be at least 6 characters long."
            },
            c_password: {
                required: "Confirm New password.",
                equalTo: "Passwords do not match."
            },
        },
        ge: {
            password: {
                required: "Passwort ist erforderlich.",
                minlength: "Das Passwort muss mindestens 6 Zeichen lang sein."
            },
            c_password: {
                required: "Neues Passwort bestätigen.",
                equalTo: "Die Passwörter stimmen nicht überein."
            },
        }
    };

    var statusMessages  = {
        en: {
            status: {
                selectNotEmpty: "Status is required."
            }
        },
        ge: {
            status: {
                selectNotEmpty: "Status ist erforderlich."
            }
        }
    };
    jQuery.noConflict();
    jQuery(function($) {
        $.validator.addMethod("selectNotEmpty", function(value, element) {
            return value !== " ";
        }, "");
        $(".form").validate({
            rules: {
                staff_name: {
                    selectNotEmpty: true
                },
                u_name: {
                    required: true
                },
                password: {
                    required: true
                },
                status: {
                    selectNotEmpty: true
                }
                // Specify other fields and their validation rules
            },
            messages: validationMessages[site_lang],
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

        $(".change_status").validate({
            rules: {
                status: {
                    selectNotEmpty: true
                }
                // Specify other fields and their validation rules
            },
            messages: statusMessages[site_lang],
            errorPlacement: function(error, element) {
                var errorContainer = element.closest('.grid9');
                errorContainer.find('.error1').remove();
                error.removeClass('error');
                error.addClass('error1'); // Add custom class to error messages
                error.appendTo(element.closest('.grid9'));
            }
        });
        $('.change_status input, .change_status select, .change_status textarea').on('change', function() {
            if ($(this).valid()) {  
                var errorContainer = $(this).closest('.grid9');
                errorContainer.find('.error1').remove();  
            }
        });
        $(".change_password").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 6
                },
                c_password: {
                    required: true,
                    equalTo: "#password"
                }
                // Specify other fields and their validation rules
            },
            messages: passwordMessages[site_lang],
            errorPlacement: function(error, element) {
                var errorContainer = element.closest('.grid9');
                errorContainer.find('.error1').remove();
                error.removeClass('error');
                error.addClass('error1'); // Add custom class to error messages
                error.appendTo(element.closest('.grid9'));
            }
        });
        $('.change_password input, .change_password select, .change_password textarea').on('change', function() {
            if ($(this).valid()) {  
                var errorContainer = $(this).closest('.grid9');
                errorContainer.find('.error1').remove();  
            }
        });
    });
</script>
<?php $this->endSection(); ?>
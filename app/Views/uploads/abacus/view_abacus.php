<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Contact Type
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$contact_id     = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
?>
<?php if (session()->getFlashdata('success_message')): ?>
    <div class="alert alert-info" role="alert">
        <?= session()->getFlashdata('success_message'); ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error_message')): ?>
    <div cclass="alert alert-info" role="alert">
        <?= session()->getFlashdata('error_message'); ?>
    </div>
<?php endif; ?>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6>Uploading Abacus File</h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="export form" name="export" id="export" method="post" action="<?php echo base_url("uploads/abacus/action");?>" enctype="multipart/form-data">
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Fileupload').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="file" class="inputfile inputfile-2" name="word_file" id="file-2" accept=".csv" /> 
                            </div>
                            <div class="clear"></div>
                        </div>
                        
                        <div class="formRow fullrow ">
                            <input type="submit" name="export" id="export_btn" value="Submit" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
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
<script type="text/javascript">
    var site_lang           = '<?php echo $site_lang; ?>';
    var validationMessages  = {
        en: {
            pvsite: {
                required: "Pvsite is required."
            },
            word_file: {
                required: "Please Upload a file",
                extension: "Only odt,ods & odg files are allowed.",
            }
        },
        ge: {
            pvsite: {
                required: "Eine ID ist erforderlich."
            },
            word_file: {
                required: "Bitte laden Sie eine Datei hoch",
                extension: "Nur Odt, Ods & Odg-Dateien sind erlaubt.",
            }
        }
    };
    $(function(){
        $('#pvsite').select2();
        var messages = validationMessages[site_lang];
        $(".form").validate({
            rules: {
                pvsite: {
                    required: true
                },
                word_file: {
                    required: true,
                    extension: "csv"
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
    });
    $(document).on('change', '#pvsite', function(){
        var site    = $(this).val();
        if (site != '') {
            var action  = '<?php echo base_url('export/add_type'); ?>';

            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : site},
                dataType: 'json',
                success: function(data){
                    console.log(data)
                    $('.inverter_drop').empty().append(data.inverter_drop);
                    $('.string_drop').empty().append(data.string_drop);
                    $('.pvmodule_drop').empty().append(data.pvmodule_drop);
                    $('.mountsyst_drop').empty().append(data.mountsyst_drop);
                    $('.battery_drop').empty().append(data.battery_drop);
                    $('.cstation_drop').empty().append(data.c_station_drop);
                    $('.ems_drop').empty().append(data.ems_drop);
                    $('#inverter,#string,#pvmodule,#mountsyst,#battery,#c_station,#ems').select2();
                    $('#export_btn').removeClass('displaynone');
                },
            });
        }else {
            $('#export_btn').addClass('displaynone');
        }
    });
</script>
<?php $this->endSection(); ?>
<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Contact Type
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$contact_id     = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$status         = isset($status) ? $status : '';
$pv_site        = isset($pv_site) ? $pv_site : '';
?>
<style>
.side_noted.wrapper {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom:40px;
}

</style>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper side_noted">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.Viewexport'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="export form" name="export" id="export" method="post" action="<?php echo base_url();?>export/index" enctype="multipart/form-data">
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectpvsite').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <?php echo form_dropdown('pvsite',$pv_site, '',['id' => 'pvsite', 'class' => 'pvsite']); ?>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedstring').':'; ?></label>
                            </div>                      
                            <div class="grid9 string_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedpvmodule').':'; ?></label>
                            </div>                      
                            <div class="grid9 pvmodule_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedinverter').':'; ?></label>
                            </div>                      
                            <div class="grid9 inverter_drop">
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.SelectedGenerator').':'; ?></label>
                            </div>                      
                            <div class="grid9 generator_drop">
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedmountsyst').':'; ?></label>
                            </div>                      
                            <div class="grid9 mountsyst_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedbattery').':'; ?></label>
                            </div>                      
                            <div class="grid9 battery_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedcstation').':'; ?></label>
                            </div>                      
                            <div class="grid9 cstation_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Selectedems').':'; ?></label>
                            </div>                      
                            <div class="grid9 ems_drop">

                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Fileupload').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="file" class="inputfile inputfile-2" name="word_file" id="file-2" accept=".odt,.ods,.odg" /> 
                            </div>
                            <div class="clear"></div>
                        </div>
                        
                        <div class="formRow fullrow ">
                            <input type="submit" name="export" id="export_btn" value="<?= lang('messages.Generateword'); ?>" class="buttonM bBlue formSubmit displaynone" style="margin-left:10px;" />
                            <div class="clear"></div>
                        </div>


                    </form>
                </div>
                <p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>export/export_logbook"><?= lang('messages.Exporthistory'); ?></a></p>
            </div>
          
        </div>
        <div class='noted_cron'>
        <label class="wrap">Please note the cron job link provided here. Before exporting, click the link to update the PV site computed values in the system. Once everything is live, we will schedule the cron job.</label>
<a target="_blank" href="https://ademin.itfhrm.com/site_computervalues">Click here</a>
</div>
    </div>

    <div align="center">
        <img src="<?=base_url()?>assets/public/images/template_variable_Format.png"  />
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
                    extension: "odt|ods|odg"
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
                    $('.generator_drop').empty().append(data.generator_drop);
                    $('#inverter,#string,#pvmodule,#mountsyst,#battery,#c_station,#ems,#generator').select2();
                    $('#export_btn').removeClass('displaynone');
                },
            });
        }else {
            $('#export_btn').addClass('displaynone');
        }
    });
</script>
<?php $this->endSection(); ?>
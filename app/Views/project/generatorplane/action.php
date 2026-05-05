<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>    
    Add String
<?php $this->endSection(); ?>
    
<?php $this->section('content') ?>    
<?php
$generatorplane_id   = isset($id) ? $id : '';
$site_lang      = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$pv_site        = isset($pvsite) ? $pvsite : '';
$page_type      = isset($page_type) ? $page_type : '';
$type           = isset($type) ? $type : '';
$contacts       = isset($contacts) ? $contacts : '';
// print_r($result);exit();
$name           = isset($result['name']) ? $result['name'] : '';
$site_val       = isset($result['pvsite']) ? $result['pvsite'] : '';
$string_id      = isset($result['string_id']) ? $result['string_id'] : ''; 
$pvmodule_id    = isset($result['pvmodule_id']) ? $result['pvmodule_id'] : ''; 
// $sittype_val    = isset($result['site_type']) ? $result['site_type'] : '';
$elevation      = isset($result['elevation']) ? $result['elevation'] : '';
$azimut         = isset($result['azimut']) ? $result['azimut'] : '';
$yield          = isset($result['yield']) ? $result['yield'] : '';
$notes          = isset($result['notes']) ? $result['notes'] : '';
$gpyield        = isset($result['gpmodyield']) ? $result['gpmodyield'] : '';
$gplist         = isset($result['gpmodlist']) ? $result['gpmodlist'] : '';
$gpsummary      = isset($result['gpsummary']) ? $result['gpsummary'] : '';
?>
<style>
.grid9.units.import_pvgis_api {
    flex-flow: row;
}

.grid9.units.import_pvgis_api span.unit_sec {
    position: unset;
}
</style>
<div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
        <div class="widget action_form">
            <div class="fluid">
                <div class="widget fluid">
                    <div class="whead"><h6><?= lang('messages.'.$page.'generator'); ?></h6>
                        <div class="clear"></div>
                    </div> 
                    <form class="form" name="addgeneratorplane" id="addgeneratorplane" method="post" action="<?php echo base_url();?>project/generatorplane/action" enctype="multipart/form-data">
                        <div class="formRow">
                            <input type="hidden" name="page_type" id="page_type" value="<?php echo $page_type;?>"/>
                            <div class="grid3">
                                <label><?= lang('messages.Generatorid').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" readonly="y" name="generatorplane_id" id="generatorplane_id" value="<?php echo $generatorplane_id; ?>" />  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Generatorname').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="required" name="name" id="name" value="<?php echo $name;?>"/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Pvsite').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <?php echo form_dropdown('pvsite', $pv_site, $site_val, ['id' => 'pvsite']); ?>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Pvmodule').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9 units pvmodule_drop">
                            </div>
                            <div class="clear"></div>
                        </div>
                        <!-- <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Sitetype').':'; ?><span class="req">*</span></label>
                            </div>                      
                            <div class="grid9">
                                <?php //echo form_dropdown('site_type', $sitetype, $sittype_val , ['id' => 'site_type']); ?>  
                            </div>

                        </div> -->
                        
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Elevation').':'; ?><span class="req">*</label>
                            </div>                      
                            <div class="grid9 units ">
                                <input type="text" class="required" name="elevation" id="elevation" value="<?php echo $elevation; ?>" />    
                                <span class="unit_sec">°</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Azimut').':'; ?><span class="req">*</label>
                            </div>                      
                            <div class="grid9 units">
                                <input type="number" class="required" name="azimut" id="azimut" value="<?php echo $azimut; ?>" />  
                                <span class="unit_sec"> E -90° W +90°</span>
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Yield').':'; ?><span class="req">*</label>
                            </div>                      
                            <div class="grid9 units import_pvgis_api">
                                <input type="number" class="required" name="yield" id="yield" value="<?php echo $yield; ?>" />
                                <span class="unit_sec">kWh/kWp/a</span>
                                <button type="button" id="import_yield">Import PVGIS</button>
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
                                <label><?= lang('messages.Gpmodyield').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="gpmodyield" id="gpmodyield" value="<?php echo $gpyield; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                            
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Gpmodlist').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="gpmodlist" id="gpmodlist" value="<?php echo $gplist; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Gpsummary').':'; ?></label>
                            </div>                      
                            <div class="grid9">
                                <input type="text" class="read_only" name="gpsummary" id="gpsummary" value="<?php echo $gpsummary; ?>" readonly/>  
                            </div>
                            <div class="clear"></div>
                        </div>
                        <div class="formRow">
                            <input type="submit" name="add_generatorplane" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                            <a href="<?php echo base_url(); ?>project/view_generatorplane" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
    var site_lang           = '<?php echo $site_lang; ?>';
    var pvmodule_id         = '<?php echo $pvmodule_id; ?>';
    var string_id           = '<?php echo $string_id; ?>';
    var globalyield         ="";
    var globalazimut        ="";
    var globalelevation     ="";
    
    var validationMessages  = {
        en: {
            name: {
                required: "Name field is required."
            },
            pvsite: {
                required: "Pvsite field is required."
            },
            'pvmodule[]': {
                selectNotEmpty: "Pvmodule field is required."
            },
            elevation: {
                required: "Elevation field is required.",
                number: "Please enter a valid number for elevation"
            },
            azimut: {
                required: "Azimut field is required."
            },
            yield: {
                required: "Yield field is required."
            }
        },
        ge: {
            name: {
                required: "Das Namensfeld ist erforderlich."
            },
            pvsite: {
                required: "Das Feld „Pvsite“ ist erforderlich."
            },
            'pvmodule[]': {
                selectNotEmpty: "Das Feld „Pvmodule“ ist erforderlich."
            },
            elevation: {
                required: "Das Höhenfeld ist erforderlich.",
                number: "Bitte geben Sie eine gültige Zahl für die Höhe ein"
            },
            azimut: {
                required: "Das Feld „Azimut“ ist erforderlich."
            },
            yield: {
                required: "Das Feld „Ertrag“ ist erforderlich."
            }
           
        }
    };
    
    $(document).ready(function() {
        $('#pvsite,#site_type').select2();
        // calculation();
    });
    $('#pvsite').on('change',function(){
        add_string(1);        
        // sent_pvgis($(this).val());
        
        
    })
    $(document).on('click', '.string_list', function() {
        var string  = $(this).val();
        var g_id    = $('#generatorplane_id').val();
        if ($(this).is(':checked')) {
            // console.log(string);
            var action  = '<?php echo base_url('project/generatorplane/addpvmodule'); ?>';
            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : string,g_id: g_id},
                dataType: 'json',
                success: function(data){
                    console.log(data)
                    $('#string_'+string).empty().append(data.pvmod_drop);
                },
            });
        }else {
            $('#string_'+string).empty();
        }
    })
    $(document).on('change','#pvmodule,#yield,#name,#elevation,#azimut', function() {
        calculation();
    })
    function calculation() {

        var pvmodule    = $('#pvmodule').val();
        var yields      = $('#yield').val();
        var name        = $('#name').val();
        var elevation   = $('#elevation').val();
        var azimut      = $('#azimut').val();
        var action  = '<?php echo base_url('project/generatorplane/calculation'); ?>';
        if (yields != '' && pvmodule != '') {
            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : pvmodule},
                dataType: 'json',
                success: function(data){
                    console.log(data)  
                    var gpmodyield  = data.gpmodyield * yields;
                    $('#gpmodyield').val(gpmodyield);
                    $('#gpmodlist').val(data.gpmodlist);
                    if (name != '' && elevation !='' && azimut!='') {
                        var summary = name + ' ' + azimut + '° ' + elevation + '° ' + data.gpmodlist + ' ' + yields + 'kWh/kWp/a ' + gpmodyield + 'kWh/a';
                        $('#gpsummary').val(summary);
                    }
                },
            });
        }
        
    }
    function add_string(pvmod){
        var site    = $('#pvsite').val();
        var page_type   = '<?php echo $page_type; ?>';
        if (site != '') {
            var action  = '<?php echo base_url('project/generatorplane/addstring'); ?>';

            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : site},
                dataType: 'json',
                success: function(data){
                    $('.pvmodule_drop').empty().append(data.string_drop);
                    // $('#string_id').val(string_id);
                    // $('#string_id').select2();
                    // $('#pvmodule').chosen("destroy"); 
                    // $('#pvmodule').chosen(config['.chosen-select']);
                    // console.log(pvmodule_id);
                    if (page_type != '4') {
                        var preselectedValues = string_id.split(',');
                        $('.string_list').each(function() {
                            if (preselectedValues.indexOf($(this).val()) !== -1) {
                                $(this).prop('checked', true);
                            }
                        });
                    }
                    
                    // $('#pvmodule').val(preselectedValues);
                    // $('#pvmodule').trigger("chosen:updated");   
                    document.querySelector('.check_dropdown button').addEventListener('click', function (e) {
                        e.preventDefault();
                        this.parentElement.classList.toggle('active');
                    });

                        // Close dropdown when clicking outside
                    document.addEventListener('click', function (e) {
                        const dropdown = document.querySelector('.check_dropdown');
                        if (!dropdown.contains(e.target)) {
                            dropdown.classList.remove('active');
                        }
                    });
                },
            });
            if (pvmod == 0) {
                setTimeout(function() {
                    pvmodule_preselect();
                }, 2000);
            }
        }
    }
    function pvmodule_preselect(){
        var g_id    = $('#generatorplane_id').val();
        $('.string_list:checked').each(function() {
            var string  = $(this).val();
            var action  = '<?php echo base_url('project/generatorplane/addpvmodule'); ?>';
            $.ajax({
                url  : action,
                type : 'POST',
                data : {id : string,g_id: g_id},
                dataType: 'json',
                success: function(data){
                    $('#string_'+string).empty().append(data.pvmod_drop);
                    var preselectedValues = pvmodule_id.split(',');
                    $('.pvmodule_list').each(function() {
                        if (preselectedValues.indexOf($(this).val()) !== -1) {
                            $(this).prop('checked', true);
                        }else {
                            $(this).prop('checked', false);
                        }
                    });
                },
            });
        });
    }

    const importYieldButton = document.getElementById("import_yield");
    importYieldButton.addEventListener("click", function () {
    const elevation = $('#elevation').val();
    const azimut = $('#azimut').val();
    const site = $('#pvsite').val();

    const action = '<?php echo base_url('ajax/pvsite_coordinates'); ?>';
    
    $.ajax({
        url: action,
        type: 'POST',
        data: { id: site, azimut: azimut, elevation: elevation },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                const data = response.data;
                globalyield = data.yield;
                updateYieldField(globalyield);
            } else {
                alert(response.message);
            }
        }
    });

    if (!azimut || !elevation) {
        alert("Fill in the azimuth and elevation, then click 'Import Yield'");
    }
    });

   function updateYieldField(yieldValue) {
    if (yieldValue !== null && yieldValue !== undefined) {
        const yieldElement = document.getElementById('yield');
        yieldElement.value = yieldValue;
    } else {
        alert("Yield data is unavailable or not traceable.");
    }
   }

    $(function() {
        var messages = validationMessages[site_lang]; 
        $.validator.addMethod("selectNotEmpty", function (value, element) {
            console.log('validator')
            return $(element).val() && $(element).val().length > 0;
          }, messages['pvmodule[]'].selectNotEmpty);
        var validator = $(".form").validate({
            ignore: [],
            rules: {
                name: {
                    required: true
                },
                pvsite: {
                    required: true
                },
                'pvmodule[]': {
                    selectNotEmpty: true
                },
                elevation: {
                    required: true,
                    number: true
                },
                azimut: {
                    required: true
                },
                yield: {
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
        $(document).on('change','.pvmodule', function() {
            if ($(this).valid()) {  
                  var errorContainer = $(this).closest('.grid9');
                errorContainer.find('.error1').remove();
            }
        });

        $('.form input, .form select, .form textarea').on('change', function() {
            if ($(this).valid()) {  
                var errorContainer = $(this).closest('.grid9');
                errorContainer.find('.error1').remove();  
            }
        });
        add_string(0);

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
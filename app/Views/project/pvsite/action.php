<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
Pv Site
<?php $this->endSection(); ?>
<?php $this->section('content') ?>

<style>
    .pvmodule_sec.new_location_form {
        margin-top: 50px;
        position: absolute;
        top: 50rem;
        padding: 20px 10px;
        background: #ffffff;
    }

    .pvmodule_sec.new_location_form {
        margin-top: 50px;
        position: absolute;
        top: 50rem;
        padding: 20px 10px;
        background: #ffffff;
    }

    .new_contact_form {
        background: #ffffff;
    }

    .pvmodule_sec {
        position: absolute;
        right: -400px;


    }

    .common_sec .string_sec {
        width: 100%;
        padding: 0;
    }

    .common_sec span.unit_sec {
        position: unset;
    }


    .formRow.newformrow {
        width: 80%
    }

    .common_sec {
        display: flex;
        width: 100%;
        justify-content: space-between;
        /* Ensures the sections are evenly distributed */
    }

    .string_sec,
    .pvmodule_sec {
        width: 50%;
        /* Each section takes up 50% of the container's width */
        box-sizing: border-box;
        /* Ensures padding and borders don't affect the width */
        padding: 0 10px;
        /* Optional: Adds padding for better spacing */
    }


    option.db_customer_option {
        background-color: #fc8700a3;
    }

    option.db_location_option {
        background-color: #fc8700a3;
    }

    option.api_customer_option {
        background-color: #f1d0a6;
    }


    option.api_location_option {
        background-color: #f1d0a6;
    }

    /* ADDED ON 18-09-24 START */

    .action_sec button {
        color: #ffffff;
        border-radius: 0 !important;
        background: #00ff00;
        border-color: #9e9e9e !important;
        border: 1px solid #9e9e9e !important;
    }

    .action_sec {
        min-width: 45%;
    }

    .action_sec button {
        border: 1px solid #9e9e9e !important;
        width: 100%;
        padding: 3px 0px;
        flex: 1;
        width: 50%;
    }

    .btn_geo {
        color: #ffffff;
        background: #6aa84f !important;
        border: 1px solid #9e9e9e !important;
    }

    .action_sec {
        position: unset;
        display: flex;
        border: none;
    }

    span.unit_sec {
        position: unset;
        min-width: 15%;
        max-width: 15%;
    }

    .action_form .formRow .grid9 {
        flex-flow: row;
        flex-wrap: nowrap;
    }

    .pv_site-action .selectstyle div#select_style {
        width: -webkit-fill-available !important;
    }

    form#usualValidate {
        position: relative;
    }

    div#addLocationForm {
        top: 70vh;
        padding: 0;
        right: 0;
        left: 103%;
    }

    .btn_dulbul {
        background: #45818e !important;
    }

    select#customer {}

    .action_form .formRow>.grid9>select {
        height: unset;
    }

    .action_form .formRow input {
        height: unset;
    }

    .form_ptimary_btn {
        min-width: 40%;
        color: #ffffff;
        padding: 7px 15px;
        background: #ff8700;
        border: 1px solid #9e9e9e !important;
    }

    .save_action {
        display: flex;
    }

    .pv_site-action {
        margin-bottom: 20px;
    }

    .pvmodule_sec.new_contact_form {
        padding: 0;
        left: 103%;
        right: 0;
        top:0;
    }

    /* ADDED ON 18-09-24 END */


    label.error {
        position: static;
    }


    .action_form .formRow .grid9 {
        flex-wrap: wrap;
    }

    .action_form .formRow .grid9 select,
    .action_form .formRow .grid9 .unit_sec,
    .action_form .formRow .grid9 .action_sec,
    .action_form .formRow input {
        flex: 1;
    }

    .pv_site-action .formRow.unit-row .unit_sec {
        max-width: 15%;
    }

    .action_sec {
        max-width: 45%;
    }


    .eturnity_id_error {
        color: red;
        width: 100%;
    }


    .action_form .formRow input.read_only {
        background-color: #eeff41
    }



    /* Change the appearance of the disabled button */
    button:disabled {
        background-color: #000000;
        /* Light grey background */
        color: #a9a9a9;
        /* Dark grey text */
        cursor: not-allowed;
        /* Change cursor to 'not-allowed' */
        opacity: 0.7;
        /* Add a slight opacity */
        border: 1px solid #a9a9a9;
        /* Optional: Add border */
    }







    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        /* For Chrome, Safari, and Opera */
        margin: 0;
        /* Remove default margin */
    }

    input[type="number"] {
        /* Optional: Customize the input field style */
        appearance: none;
        /* For Firefox */
        padding: 10px;
        width: 100%;
        font-size: 16px;
    }




    .select2-results__option--highlighted {
        background-color: #5897fb !important;
        /* Hover background color */
        color: black !important;
        /* Text color on hover */
    }



    /* div#addcontact div#type_chosen {
        width: 200px !important;
    } */
/* 
    div#addLocationForm div#location_type_chosen {
        width: 200px !important;
    } */


</style>
<div id="content" style="width:100%;margin-left:0px;">


    <?php
    $site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
    // Initialize variables with empty strings if not set
    $site_id = isset($id) ? $id : '';
    $contact_id = isset($contact_id) ? $contact_id : '';

    if (isset($contact_id) && is_numeric($contact_id)) {
        $location_id = $contact_id + 1;
    } else {
        $location_id = '';
    }


    // print_r($location_id);die;

    $eturnity_id = isset($result['eturnity_id']) ? $result['eturnity_id'] : '';
    $api_reference_key = isset($result['api_reference_key']) ? $result['api_reference_key'] : '';
    $eturnity_selected = isset($eturnity_selected) ? $eturnity_selected : '';

    $eturnity_select = isset($eturnity_selected['display_text']) ? $eturnity_selected['display_text'] : '';

    $eturnity_variant = isset($result['eturnity_variant']) ? $result['eturnity_variant'] : '';
    $responsible = isset($result['responsible']) ? $result['responsible'] : '';
    $vendor = isset($result['vendor']) ? $result['vendor'] : '';
    $admin = isset($result['admin']) ? $result['admin'] : '';
    $partner = isset($result['partner']) ? $result['partner'] : '';
    $partner = explode(',', $partner);
    $controller = isset($result['controller']) ? $result['controller'] : '';
    $customer = isset($result['customer']) ? $result['customer'] : '';
    $project_name = isset($result['name']) ? $result['name'] : '';
    $location = isset($result['location']) ? $result['location'] : '';
    $constructiontype = isset($result['constructiontype']) ? $result['constructiontype'] : '';
    $site_startup_date = isset($result['site_startup_date']) ? $result['site_startup_date'] : '';
    $lot_number = isset($result['lot_number']) ? $result['lot_number'] : '';
    $longitude = isset($result['longitude']) ? $result['longitude'] : '';
    $latitude = isset($result['latitude']) ? $result['latitude'] : '';
    $altitude = isset($result['altitude']) ? $result['altitude'] : '';
    $height_correction = isset($result['height_correction']) ? $result['height_correction'] : '';
    $status_eturnity = isset($result['status_eturnity']) ? $result['status_eturnity'] : '';
    $status_abacus = isset($result['status_abacus']) ? $result['status_abacus'] : '';
    $abacus_id = isset($result['abacus_id']) ? $result['abacus_id'] : '';
    $revenue_abacus = isset($result['revenue_abacus']) ? $result['revenue_abacus'] : '';
    $notes = isset($result['notes']) ? $result['notes'] : '';
    $revenue = isset($result['revenue']) ? $result['revenue'] : '';
    // $altitude_geo = isset($result['altitude_geo']) ? $result['altitude_geo'] : '';
    
    // Computer calculation
    $SiAcpower = isset($result['SiAcpower']) ? $result['SiAcpower'] : '';
    $SiDcpower = isset($result['SiDcpower']) ? $result['SiDcpower'] : '';
    $SiNuofinv = isset($result['SiNuofinv']) ? $result['SiNuofinv'] : '';
    $SiYield   = isset($result['SiYield']) ? $result['SiYield'] : '';
    $SiNuofmod = isset($result['SiNuofmod']) ? $result['SiNuofmod'] : '';
    $SiNuofstrings = isset($result['SiNuofstrings']) ? $result['SiNuofstrings'] : '';
    $SiSurface = isset($result['SiSurface']) ? $result['SiSurface'] : '';
    $SiElev = isset($result['SiElev']) ? $result['SiElev'] : '';
    $SiAzim = isset($result['SiAzim']) ? $result['SiAzim'] : '';
    $SiBatcap = isset($result['SiBatcap']) ? $result['SiBatcap'] : '';
    $SiBattype = isset($result['SiBattype']) ? $result['SiBattype'] : '';
    $SiNominvpower = isset($result['SiNominvpower']) ? $result['SiNominvpower'] : '';
    $SiInvtype = isset($result['SiInvtype']) ? $result['SiInvtype'] : '';
    $SiInvserial = isset($result['SiInvserial']) ? $result['SiInvserial'] : '';
    $SiModtype = isset($result['SiModtype']) ? $result['SiModtype'] : '';
    $SiMountsystype = isset($result['SiMountsystype']) ? $result['SiMountsystype'] : '';
    $SiString = isset($result['SiString']) ? $result['SiString'] : '';
    $SiOpttype = isset($result['SiOpttype']) ? $result['SiOpttype'] : '';
    $SiCstype = isset($result['SiCstype']) ? $result['SiCstype'] : '';
    $SiEmstype = isset($result['SiEmstype']) ? $result['SiEmstype'] : '';
    $SiModheight = isset($result['SiModheight']) ? $result['SiModheight'] : '';
    $SiModwidth = isset($result['SiModwidth']) ? $result['SiModwidth'] : '';
    $SiModlength = isset($result['SiModlength']) ? $result['SiModlength'] : '';
    $SiConstype = isset($result['SiConstype']) ? $result['SiConstype'] : '';


    $preselectedValues = ['1']; 
    $preselectedlocation = ['4']; 

    ?>


    <link href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" rel="stylesheet" />

    <!-- Main content -->

    <div class="wrapper">
        <div class="widget action_form pv_site-action">
            <div class="fluid">

                <div class="widget fluid">

                    <div class="whead">
                        <h6><?= lang('messages.' . $page); ?> </h6>
                        <div class="clear"></div>
                    </div>
                    <form name="addpvsite" id="usualValidate" class="form_pvsite" method="post"
                    action="<?php echo base_url("project/pvsite/action"); ?>" enctype="multipart/form-data">


                    <div class="formRow">
                        <div class="grid3">
                            <label><?= lang('messages.site_id') . ':'; ?><span class="req">*</span></label>
                        </div>

                        <div class="grid9">
                            <input type="text" class="required" readonly="y" name="site_id" id="site_id"
                            value="<?php echo $id ?>" />
                        </div>
                        <div class="clear"></div>
                    </div>


                    <div class="formRow">
                        <div class="grid3">
                            <label> Eturnity ID:<span class="req">*</span></label>
                        </div>
                        <div class="grid9">
                            <select class="required select2" name="eturnity_id" id="eturnity_id" style="width: 100%;">

                                <option value=""></option>
                                <?php if (isset($projects)): ?>
                                    <?php foreach ($projects as $project): ?>
                                        <option value="<?php echo $project['reference']; ?>"
                                            data-api_reference_id="<?php echo $project['api_reference_id']; ?>"
                                            data-select_display="<?php echo $project['display_text']; ?>"
                                            data-project_name="<?php echo $project['project_name']; ?>" <?php echo $project['reference'] == $eturnity_id ? 'selected' : ''; ?>>
                                            <?php echo $project['display_text']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div id="select_style_text">No project selected</div>
                                <?php endif; ?>
                            </select>
                            <div class="eturnity_id_error"></div>


                        </div>
                        <div class="clear"></div>
                    </div>

                    <div class="formRow">
                        <div class="grid3">
                            <label> <?= lang('messages.eturnity_variant') . ':'; ?></label>
                        </div>
                        <div class="grid9">
                            <select class="" name="eturnity_variant" id="eturnity_variant">
                                <option value=""><?= lang('messages.selectprojectvariant'); ?></option>
                                <option value="<?php echo ($eturnity_variant); ?>" <?php echo ($eturnity_variant) ? 'selected' : ''; ?>>
                                    <?php echo ($eturnity_variant); ?>
                                </option>


                            </select>
                        </div>
                        <div class="clear"></div>
                    </div>



                    <div class="formRow">
                        <div class="grid3">
                            <label>Abacus ID:<span class="req">*</span></label>
                        </div>
                        <div class="grid9">
                            <input type="text" readonly="y" class="abacus_id read_only" name="abacus_id" id="abacus_id" value="<?php echo $abacus_id; ?> " />
                        </div>
                        <div class="clear"></div>
                    </div>

                    <div class="formRow">
                        <div class="grid3">
                            <label><?= lang('messages.project_name') . ':'; ?><span class="req">*</span></label>
                        </div>
                        <div class="grid9">
                            <input type="text" name="project_name" id="project_name" value="<?php echo $project_name; ?>">
                            <div class="action_sec">
                                <button type="button" id="import_project_name"><?= lang('messages.importproject'); ?></button>
                            </div>
                        </div>
                        <div class="clear"></div>
                    </div>

                    <div class="common_sec">
                        <div class="string_sec">
                            <div class="formRow">
                                <div class="grid3">
                                    <label><?= lang('messages.customer') . ':'; ?> <span class="req">*</span></label>
                                </div>
                                <div class="grid9">
                                    <select class="customer_select2_dropdown  custom_customer_select" name="customer" id="customer">
                                        <option class="default_customer" value=""><?= lang('messages.selectcustomer'); ?></option>
                                        <?php foreach ($contact as $contactItem): ?>
                                            <?php
                                            $types = explode(',', $contactItem['type']);
                                            if (in_array("1", $types)):

                                                
                                                ?>
                                                <option class="db_customer_option" value="<?php echo $contactItem['contact_id']; ?>" <?php echo ($customer == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                                    <?php 
                   $name = isset($contactItem['name']) && !empty($contactItem['name']) ? $contactItem['name'] : '';
                   $first_name = isset($contactItem['first_name']) && !empty($contactItem['first_name']) ? $contactItem['first_name'] : '';
                   $surname = isset($contactItem['surname']) && !empty($contactItem['surname']) ? $contactItem['surname'] : '';
                   $location_item = isset($contactItem['location']) && !empty($contactItem['location']) ? $contactItem['location'] : '';
                   
                   $fullString = '';
                   
                   if ($name) {
                       $fullString .= $name;
                   }
                   if ($first_name) {
                       if ($fullString) $fullString .= ', ';
                       $fullString .= $first_name;
                   }
                   if ($surname) {
                       if ($fullString) $fullString .= ' ';
                       $fullString .= $surname;
                   }
                   if ($location_item) {
                       if ($fullString) $fullString .= ', ';
                       $fullString .= $location_item;
                   }
                   
                   echo htmlspecialchars($fullString);
                                                    
      
                                                    ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>

                                    <div class="action_sec pv-butt-grid">
                                        <button type="button" id="import_customer"><?= lang('messages.importcustomer'); ?></button>
                                        <button type="button" id="create_new_contact"><?= lang('messages.createnewcontact'); ?></button>
                                        <button type="button" id="view_contact"  >View</button>
                                    </div>
                                </div>
                                <div class="clear"></div>
                                <div class="pvmodule_sec new_contact_form">
                                    <div id="addcontact" style="display:none;">
                                        <div class="formRow">
                                            <div class="grid3">
                                                <label>ID: <span class="req">*</span></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][contact_id]" id="contact_id"
                                                value="<?php echo htmlspecialchars($contact_id); ?>" readonly="y" >
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.type') . ':'; ?> <span class="req">*</span></label>
                                            </div>
                                            <div class="grid9">
                                                <select class="" name="contact[0][type][]" id="type" data-placeholder="<?= lang('messages.selecttypes'); ?>" multiple="multiple" >
                                                    <?php if (!empty($contacttype)): ?>
                                                        <?php foreach ($contacttype as $key => $label): ?>
                                                            <option  value="<?= htmlspecialchars($key); ?>" 
                                                                <?= in_array($key, $preselectedValues) ? 'selected' : ''; ?>>
                                                                <?= htmlspecialchars($label); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <option disabled><?= lang('messages.no_options_available'); ?></option>
                                                    <?php endif; ?>
                                                </select>

                                                
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.names') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][name]" id="name">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.first_name') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][first_name]" id="first_name">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.surname') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][surname]" id="surname">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.street') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][street]" id="street" value="">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.Postal code') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][zipcode]" id="zipcode" value="">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.location') . ':'; ?> <span class="req">*</span></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][location_name]" id="location_name" value="">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.telnumber') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="text" name="contact[0][telnumber]" id="telnumber">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.email') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <input type="email" name="contact[0][email]" id="email">
                                            </div>
                                        </div>

                                        <div class="formRow">
                                            <div class="grid3">
                                                <label><?= lang('messages.Notes') . ':'; ?></label>
                                            </div>
                                            <div class="grid9">
                                                <textarea name="contact[0][notes]" id="notes" rows="4"></textarea>
                                            </div>
                                        </div>
                                        <div class="save_action">
                                            <input type="hidden" name="contact[0][true_customer_form]" id="true_customer_form" value='0'>
                                            <button type="button" class="form_ptimary_btn"
                                            id="savecontact"><?= lang('messages.Save'); ?></button>
                                            <button type="button" class="form_ptimary_btn"
                                            id="cancelcontact"><?= lang('messages.Cancel'); ?></button>
                                        </div>
                                        <div class="clear"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Responsible contact from db -->
                    <div class="formRow">
                        <div class="grid3">
                            <label><?= lang('messages.responsible') . ':'; ?> <span class="req">*</span></label>
                        </div>
                        <div class="grid9">
                            <select class="select2-dropdown" name="responsible" id="responsible">
                                <option value=""><?= lang('messages.selectresponsible'); ?></option>
                                <?php foreach ($contact as $contactItem): ?>
                                    <?php
                                    $types = explode(',', $contactItem['type']);
                                    if (in_array("2", $types)):
                                        ?>
                                        <option value="<?php echo $contactItem['contact_id']; ?>" <?php echo ($responsible == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                            <?php echo $contactItem['first_name'] . " " . $contactItem['surname']; ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="clear"></div>
                    </div>

                    <!--  vendor -->
                    <div class="formRow">
                        <div class="grid3">
                            <label><?= lang('messages.vendor') . ':'; ?></label>
                        </div>
                        <div class="grid9">
                            <select class="select2-dropdown" name="vendor" id="vendor">
                                <option value=""><?= lang('messages.selectvendor'); ?></option>
                                <?php foreach ($contact as $contactItem): ?>
                                    <?php
                                        // Split the type field into an array
                                    $types = explode(',', $contactItem['type']);

                                        // Check if "2" exists in the type array
                                    if (in_array("2", $types)):
                                        ?>
                                        <option value="<?php echo $contactItem['contact_id']; ?>" <?php echo ($vendor == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($contactItem['first_name'] . ' ' . $contactItem['surname']); ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <div class="action_sec">
                                <button type="button" id="import_vendor"><?= lang('messages.importvendor'); ?></button>
                            </div>
                        </div>
                        <div class="clear"></div>
                    </div>


                    <!-- Admin -->
                    <div class="formRow">
                        <div class="grid3">
                            <label>Admin :</label>
                        </div>
                        <div class="grid9">
                            <select class="select2-dropdown" name="admin" id="admin">
                                <option value=""><?= lang('messages.selectadmin'); ?></option>
                                <?php foreach ($contact as $contactItem): ?>
                                    <?php
                                        // Split the type field into an array
                                    $types = explode(',', $contactItem['type']);

                                        // Check if "2" exists in the type array
                                    if (in_array("2", $types)):
                                        ?>
                                        <option value="<?php echo $contactItem['contact_id']; ?>" <?php echo ($admin == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($contactItem['first_name'] . ' ' . $contactItem['surname']); ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>

                        </div>
                        <div class="clear"></div>
                    </div>

                    <!-- Partner -->
                    <div class="formRow">
                        <div class="grid3">
                            <label>Partner :<span class="req">*</span></label>
                        </div>
                        <div class="grid9">
                            <select class="chosen-select" name="partner[]" id="partner" data-placeholder="Select partners"
                            multiple="multiple">
                            <?php foreach ($contact as $contactItem): ?>
                                <?php
                                $types = explode(',', $contactItem['type']);
                                if (in_array("6", $types) || in_array("5", $types)):
                                    ?>
                                    <option value="<?php echo $contactItem['contact_id']; ?>" <?php echo (in_array($contactItem['contact_id'], $partner)) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($contactItem['name'] . ' ' . $contactItem['location']); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="clear"></div>
                </div>


                <!-- Controller -->
                <div class="formRow">
                    <div class="grid3">
                        <label><?= lang('messages.controller') . ':'; ?></label>
                    </div>
                    <div class="grid9">
                        <select class="select2-dropdown" name="controller" id="controller">
                            <option value=""><?= lang('messages.selectcontroller'); ?></option>
                            <?php foreach ($contact as $contactItem): ?>
                                <?php
                                $types = explode(',', $contactItem['type']);
                                if (in_array("6", $types)):
                                    ?>
                                    <option value="<?php echo $contactItem['contact_id']; ?>" <?php echo ($controller == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                        <?php echo $contactItem['name'] . ' ' . $contactItem['location']; ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>


                <div class="common_sec">
                    <div class="string_sec">
                        <div class="formRow">
                            <div class="grid3 ">
                                <label><?= lang('messages.locations') . ':'; ?> <span class="req">*</span> </label>
                            </div>
                            <div class="grid9">
                                <select class="locations_select2_dropdown" name="locations" id="location">
                                    <option class="default_locations" value=""><?= lang('messages.selectlocation'); ?></option>
                                    <?php foreach ($contact as $contactItem): ?>
                                        <?php 
                                        $types = explode(',', $contactItem['type']);
                                        if (in_array("4", $types)): ?>
                                            <option class="db_location_option" data-custom-id="<?php echo $contactItem['contact_id']; ?>" value="<?php echo $contactItem['contact_id']; ?>" 
                                                <?php echo ($location == $contactItem['contact_id']) ? 'selected' : ''; ?>>
                                                <?php echo $contactItem['street'] . $contactItem['location']; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <div class="action_sec pv-butt-grid">
                                    <button type="button" id="import_location"><?= lang('messages.importlocation'); ?></button>
                                    <button type="button" id="addLocationBtn"><?= lang('messages.createnewlocation'); ?></button>
                                    <button type="button" id="view_location">View</button>
                                </div>
                            </div>
                        </div>
                        <div class="clear"></div>
                    </div>
                </div>
                <div class="pvmodule_sec new_location_form " id="addLocationForm" style="display:none;">
                    <div>
                        <div>
                            <div class="formRow">
                                <div class="grid3">
                                    <label>ID: <span class="req">*</span></label>
                                </div>
                                <div class="grid9">
                                    <input type="text" name="location[0][contact_id]" id="location_contact_id"
                                    value="<?php echo htmlspecialchars($location_id); ?>" readonly="y">
                                </div>
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.type') . ':'; ?><span class="req">*</span></label>
                            </div>
                            <div class="grid9">
                                <select class="" name="location[0][type][]" id="location_type" data-placeholder="<?= lang('messages.selecttypes'); ?>" multiple="multiple">
                                    <?php if (!empty($contacttype)): ?>
                                        <?php foreach ($contacttype as $key => $label): ?>
                                            <option value="<?= htmlspecialchars($key); ?>"
                                                <?= in_array($key, $preselectedlocation) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($label); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option disabled><?= lang('messages.no_options_available'); ?></option>
                                    <?php endif; ?>
                                </select>

                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.names') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][name]" id="locationname">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.first_name') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][first_name]" id="location_first_name">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.surname') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][surname]" id="location_surname">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.street') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][street]" id="location_street" value="">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Postal code') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][zipcode]" id="location_zipcode" value="">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.location') . ':'; ?> <span class="req">*</span></label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][location_name]" id="location_location_name" value="">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.telnumber') . ':'; ?> </label>
                            </div>
                            <div class="grid9">
                                <input type="text" name="location[0][telnumber]" id="location_telnumber">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.email') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <input type="email" name="location[0][email]" id="location_email">
                            </div>
                        </div>

                        <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Notes') . ':'; ?></label>
                            </div>
                            <div class="grid9">
                                <textarea name="location[0][notes]" id="location_notes" rows="4"></textarea>
                            </div>
                        </div>
                        <div class="save_action">
                            <input type="hidden" name="location[0][true_location_form]" id="true_location_form" value='0'>
                            <button type="button" class="form_ptimary_btn"
                            id="saveLocationBtn"><?= lang('messages.Save'); ?></button>
                            <button type="button" class="form_ptimary_btn"
                            id="cancelLocationBtn"><?= lang('messages.Cancel'); ?></button>
                        </div>
                        <div class="clear"></div>
                    </div>
                </div>
            </div>



            <div class="formRow">
                <div class="grid3">
                    <label><?php echo lang('messages.Constructiontype'); ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                    <select class="" name="constructiontype" id="constructiontype">
                        <option value=""><?= lang('messages.selectconstructiontype'); ?></option>
                        <?php foreach ($constructiontype_option as $Item): ?>
                            <option value="<?= htmlspecialchars($Item['value']); ?>" 
                                <?= ($constructiontype == $Item['value']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($Item['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="clear"></div>
            </div>

            <div class="formRow">
                <div class="grid3 units">
                    <label><?= lang('messages.longitude') . ':'; ?></label>
                </div>
                <div class="grid9">
                    <input type="number" class="longitude" name="longitude" id="longitude" value="<?php echo $longitude; ?>"
                    min="0" step="0.01" />
                    <span class="unit_sec">°</span> 
                    <div class="action_sec">
                        <!-- <button type="button" id="import_longitude"><?= lang('messages.Import eturnity'); ?></button> -->
                        <button type="button" id="import_geo_admin_longitude"
                        class="btn_geo"><?= lang('messages.Import geo.admin.ch'); ?></button>
                    </div>
                </div>
            </div>


            <div class="formRow">
                <div class="grid3 units">
                    <label><?= lang('messages.latitude') . ':'; ?></label>
                </div>
                <div class="grid9">
                    <input type="text" class="latitude" name="latitude" id="latitude" value="<?php echo $latitude; ?>" />
                    <span class="unit_sec">°</span>
                    <div class="action_sec">
                        <!-- <button type="button" id="import_latitude"><?= lang('messages.Import eturnity'); ?></button> -->
                        <button type="button" id="import_geo_admin_latitude"
                        class="btn_geo"><?= lang('messages.Import geo.admin.ch'); ?></button>
                    </div>
                </div>
            </div>

            <div class="formRow">
                <div class="grid3">
                    <label><?= lang('messages.lot_number') . ':'; ?></label>
                </div>
                <div class="grid9">
                    <input type="number" class="lot_number" name="lot_number" id="lot_number" 
                    value="<?php echo $lot_number; ?>" />
                    <div class="action_sec">
                        <button type="button" id="import_geo_admin_lotnumber" class="btn_geo"><?= lang('messages.Import geo.admin.ch'); ?>
                    </button>
                </div>
            </div>
        </div>



				
				<div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.altitude') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="number" class="altitude" name="altitude" id="altitude" value="<?php echo $altitude; ?>"/>
            <div class="action_sec">
                <button type="button" id="import_altitude"
                class="btn_dulbul"><?= lang('messages.Import dlubal.com'); ?></button>
            </div>
        </div>
    </div>

   


    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.height_correction') . ':'; ?></label>
        </div>
        <div class="grid9">

            <input type="text" class="height_correction" name="height_correction" id="height_correction"  value="<?php echo $height_correction; ?>" />
            <span class="unit_sec">m</span>
            <div class="action_sec">
                <button type="button" class="btn_dulbul"
                id="import_dlubal"><?= lang('messages.Import dlubal.com'); ?></button>
            </div>

        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.Eturnity Status') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="status_eturnity read_only" name="status_eturnity" id="status_eturnity"
            value="<?php echo $status_eturnity; ?>" readonly>
        </div>
    </div>

    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.Abacus Status') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="status_abacus read_only" name="status_abacus" id="status_abacus"
            value="<?php echo $status_abacus; ?>" />
        </div>
    </div>

    <div class="formRow">
        <div class="grid3">
            <label> Revenue Abacus:</label>
        </div>
        <div class="grid9">
            <input type="text" class="revenue_abacus read_only" name="revenue_abacus" id="revenue_abacus"
            value="<?php echo $revenue_abacus; ?>" />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.site_startup_date') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="date" class="site_startup_date" name="site_startup_date" id="site_startup_date"
            value="<?php echo $site_startup_date; ?>" />
            <div class="action_sec">
                <button type="button" id="import_site_startup_date"><?= lang('messages.Import eturnity'); ?></button>
            </div>
        </div>
    </div>






    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.revenue') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="number" class="revenue" name="revenue" id="revenue" min="0" step="0.01"
            value="<?php echo $revenue; ?>" />
            <div class="action_sec">
                <button type="button" id="import_revenue"><?= lang('messages.Import eturnity'); ?></button>
            </div>
        </div>
    </div>





    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.Notes') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="notes " name="notes" id="notes" value="<?php echo $notes; ?>" />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiAcpower') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiAcpower read_only" name="SiAcpower" id="SiAcpower" value="<?php echo  $SiAcpower; ?>" readonly>
            <span class="unit_sec">kVA</span>
        </div>
    </div>




    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiDcpower') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiDcpower read_only" name="SiDcpower" id="SiDcpower" value="<?php echo  $SiDcpower; ?>" readonly />
            <span class="unit_sec">kWp
            </span>
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiNuofinv') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiNuofinv read_only" name="SiNuofinv" id="SiNuofinv" value="<?php echo  $SiNuofinv; ?>" readonly />
        </div>
    </div>


    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiNuofmod') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiNuofmod read_only" name="SiNuofmod" id="SiNuofmod" value="<?php echo  $SiNuofmod; ?>" readonly />
        </div>
    </div>

    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiNuofstrings') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiNuofstrings read_only" name="SiNuofstrings" id="SiNuofstrings" value="<?php echo  $SiNuofstrings; ?>"
            readonly />
        </div>
    </div>







    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiSurface') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiSurface read_only" name="SiSurface" id="SiSurface" value="<?php echo  $SiSurface; ?>" readonly />
            <span class="unit_sec">m2</span>
        </div>
    </div>




    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiYield') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiYield read_only" name="SiYield" id="SiYield" value="<?php echo  $SiYield; ?>" readonly />
            <span class="unit_sec">kWh/a
            </span>
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiElev') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiElev read_only" name="SiElev" id="SiElev" value="<?php echo  $SiElev; ?>" readonly />
        </div>
    </div>


    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiAzim') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiAzim read_only" name="SiAzim" id="SiAzim" value="<?php echo  $SiAzim; ?>" readonly />
        </div>
    </div>

    


    <div class="formRow">
        <div class="grid3">
            <label>SiBatcap</label>
        </div>
        <div class="grid9">
            <input type="text" class="SiBatcap read_only" name="SiBatcap" id="SiBatcap" value="<?php echo  $SiBatcap; ?>" readonly />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiBattype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiBattype read_only" name="SiBattype" id="SiBattype" value="<?php echo  $SiBattype; ?>" readonly />
        </div>
    </div>


    
    <div class="formRow">
        <div class="grid3">
            <label>SiNominvpower</label>
        </div>
        <div class="grid9">
            <input type="text" class="SiBattype read_only" name="SiBattype" id="SiBattype" value="<?php echo  $SiNominvpower; ?>" readonly />
        </div>
    </div>

    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiInvtype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiInvtype read_only" name="SiInvtype" id="SiInvtype" value="<?php echo  $SiInvtype; ?>" readonly />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiInvserial') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiInvserial read_only" name="SiInvserial" id="SiInvserial" value="<?php echo  $SiInvserial; ?>" readonly />
        </div>
    </div>





    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiModtype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiModtype read_only" name="SiModtype" id="SiModtype" value="<?php echo  $SiModtype; ?>" readonly />
        </div>
    </div>




    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiModlength') . ':'; ?></label>
        </div>
        <div class="grid9">

            <input type="text" class="SiModlength read_only" name="SiModlength" id="SiModlength" value="<?php echo  $SiModlength; ?>" readonly />
            <span class="unit_sec">mm
            </span>
        </div>
    </div>




    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiModwidth') . ':'; ?></label>
        </div>
        <div class="grid9">

            <input type="text" class="SiModwidth read_only " name="SiModwidth" id="SiModwidth" value="<?php echo  $SiModwidth; ?>" readonly />
            <span class="unit_sec">mm
            </span>
        </div>
    </div>





    <div class="formRow">
        <div class="grid3 units">
            <label><?= lang('messages.SiModheight') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiModheight read_only" name="SiModheight" id="SiModheight" value="<?php echo  $SiModheight; ?>" readonly />
            <span class="unit_sec">mm
            </span>
        </div>
    </div>





    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiString') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiString read_only" name="SiString" id="SiString" value="<?php echo  $SiString; ?>" readonly />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiOpttype') . ':'; ?> </label>
        </div>
        <div class="grid9">
            <input type="text" class="SiOpttype read_only" name="SiOpttype" id="SiOpttype" value="<?php echo  $SiOpttype; ?>" readonly />
        </div>
    </div>





    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiMountsystype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiMountsystype read_only" name="SiMountsystype" id="SiMountsystype" value="<?php echo  $SiMountsystype; ?>"
            readonly />
        </div>
    </div>




    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiCstype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiCstype read_only" name="SiCstype" id="SiCstype" value="<?php echo $SiCstype ;?>" readonly />
        </div>
    </div>



    <div class="formRow">
        <div class="grid3">
            <label><?= lang('messages.SiEmstype') . ':'; ?></label>
        </div>
        <div class="grid9">
            <input type="text" class="SiEmstype read_only" name="SiEmstype" id="SiEmstype" value="<?php echo $SiEmstype ;?>" readonly />
        </div>
    </div>


    <div class="formRow">
        <div class="grid3">
            <label>SiConstype</label>
        </div>
        <div class="grid9">
            <input type="text" class="SiConstype read_only" name="SiConstype" id="SiConstype" value="<?php echo $SiConstype ;?>" readonly />
        </div>
    </div>


    <div class="formRow botom-btn-sec">
        <input type="hidden" name="api_reference_key" value="<?php echo $api_reference_key; ?>"
        class="api_reference_key" id="api_reference_key" />
        <input type="hidden" name="page_type" value="<?php echo $page_type; ?>"
        class="api_reference_key" id="api_reference_key" />
        <input type="submit" name="add_pvsite" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit"
        style="margin-left:10px;" />
        <input type="hidden" name="customer_location_inter_same" id="customer_location_same" value="0">
        <a href="<?php echo base_url(); ?>index.php/project/view_pvsite"
            class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
            <div class="clear"></div>
        </div>
    </form>
</div>
</div>
</div>
</div>

<div class="clear"></div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>

<script>


    var globalCustomerInfo = {};
    var globalLocationInfo = {};
    var globalProjectSettings = {};
    var globalProjectRevenue = {};
    var globalLat =null;
    var globallon =null;
    // var customerSelected = '<?php echo $customer; ?>';
    // var locationSelected = '<?php echo $location; ?>';
    var preselectedVariantId = '<?php echo $eturnity_variant; ?>';
    var form_contact_id = '<?php echo $contact_id; ?>';
    var form_location_id = '<?php echo $location_id; ?>';
    var customerdropdownstored = {};
    var locationdropdownstored = {};
    var eturnity_select = '<?php echo $eturnity_select; ?>';
    


    $(document).ready(function(){

        $('#view_contact').hide();
        $('#view_location').hide();

        $('#eturnity_id').select2({
            placeholder: "Select a project",
            allowClear: true
        });

        var site_lang = '<?php echo $site_lang; ?>';

        if(site_lang == "en"){
            var customname="Customer";
        }else{
            var customname="Kunde";
        }

        console.log("site_lang:",site_lang);

        var validationMessages = {
            en: {
                eturnity_id: {
                    required: "Please select a project.",
                    notEqual: "Please select a valid project."
                },
                project_name: {
                    required: "Please enter the project name or import."
                },
                customer: {
                    required: "Please select a customer.",
                    notEqual: "Please select a valid customer."
                },
                responsible: {
                    required: "Please select a responsible person.",
                    notEqual: "Please select a valid responsible person."
                },
                'partner[]': {
                    required: "Please select at least one partner."
                },
                locations: {
                    required: "Please select a location."
                }
            },
            ge: {
                eturnity_id: {
                    required: "Bitte wählen Sie ein Projekt aus.",
                    notEqual: "Bitte wählen Sie ein gültiges Projekt aus."
                },
                project_name: {
                    required: "Bitte geben Sie den Projektnamen oder Import an."
                },
                customer: {
                    required: "Bitte wählen Sie einen Kunden aus."
                },
                responsible: {
                    required: "Bitte wählen Sie eine verantwortliche Person aus.",
                    notEqual: "Bitte wählen Sie eine gültige verantwortliche Person aus."
                },
                'partner[]': {
                    required: "Bitte wählen Sie mindestens einen Partner aus."
                },
                locations: {
                    required: "Bitte wählen Sie einen Standort aus."
                }
            }
        };


        $('form_pvsite').submit(function (e) {
            let isValid = true;

            if (!validateEturnityId()) {
                isValid = false;
            }
            if (!isValid) {
                preventDefault();
            } else {
                console.log('Form is valid, submitting...');
                this.submit();
            }

        });


        var initialApiReferenceId = $('#eturnity_id').val();
        var initialSelectedOption = $('#eturnity_id').find('option:selected');
        var initialProjectName = initialSelectedOption.data('project-name');


        var text_d = (site_lang === "ge") ? "wählen Sie das projekt aus" : "select the project";

        if (typeof eturnity_select !== 'undefined' && eturnity_select) {
            initialProjectName = eturnity_select;
        }

        if (initialProjectName) {
            $('#select_style_text').text(initialProjectName);
        } else {
            $('#select_style_text').text(text_d);
        }


        $('#eturnity_id').on('change', function () {
            const project_id = $(this).val();
            const selectedOption = $(this).find('option:selected');

            console.log('Selected project ID:', project_id);
            console.log('Selected option:', selectedOption);

            if (project_id !== "-1") {
                selectedApiReferenceId = selectedOption.data('api_reference_id');
                console.log('Selected API Reference ID:', selectedApiReferenceId);

                $('#select_style_text').text(selectedOption.data('select_display') || 'Please select a project');
                $("#api_reference_key").val(selectedApiReferenceId);

                getProjectvariant(selectedApiReferenceId); 
            } else {

                $('#customer').val('');
                $('#location').val('');
                $('#addcontact').hide();
                $('#addLocationForm').hide();
                resetting_mainfrom();
                $("#api_reference_key").val('');
            }

            validateEturnityId();
            resetting_mainfrom();
        });


        jQuery.noConflict();
        jQuery(function ($) {
            $.validator.addMethod("notEqual", function (value, element, param) {
                return this.optional(element) || value !== param;
            });

            $('#constructiontype').select2();

    // Common form validation
            $(".form_pvsite").validate({
                ignore: [],
                rules: {
                    project_name: {
                        required: true
                    },
                    customer: {
                        required: true,
                        notEqual: ""
                    },
                    responsible: {
                        required: true,
                        notEqual: ""
                    },
                    'partner[]': {
                        required: true,
                        minlength: 1
                    },
                    locations: {
                        required: true,
                        notEqual: ""
                    }
                },
                messages: site_lang === 'ge' ? validationMessages.ge : validationMessages.en,
                errorPlacement: function (error, element) {
                    if (element.attr('id') === 'partner') {
                        error.insertAfter('#partner_chosen');
                    } else {
                        const sanitizedFieldName = element.attr('name').replace(/\[\]/g, '');
                        const errorContainer = element.closest('.grid9');
                        errorContainer.find(`#${sanitizedFieldName}-error`).remove();
                        error.addClass('error1').appendTo(errorContainer);
                    }
                },
                submitHandler: function (form) {
                    if (validateEturnityId() && validateConstructionType()) {
                        console.log('Form is valid, submitting...');
                        form.submit();
                    }
                }
            });

    // Separate validation for 'constructiontype'
            function validateConstructionType() {
                const constructiontype = $('#constructiontype').val();
                if (!constructiontype || constructiontype === "") {
                    const errorMessage = site_lang === 'ge' 
                    ? "Bitte wählen Sie eine Bauart aus." 
                    : "Please select a construction type.";
                    
            $('#constructiontype-error').remove(); // Remove any existing error
            $('<label id="constructiontype-error" class="error1">')
            .text(errorMessage)
            .insertAfter('#constructiontype');
            
            return false;
        } else {
            $('#constructiontype-error').remove(); // Clear any errors when valid
            return true;
        }
    }

    // Event handler for 'constructiontype' changes
    $('#constructiontype').change(function () {
        validateConstructionType(); // Revalidate on change
    });

    // Clear and revalidate constructiontype on form reset or clear action
    $('#constructiontype').on('select2:clear', function () {
        // alertt(1)
        validateConstructionType(); // Revalidate after clear
    });

    // Revalidate all fields on input/select changes
    $(".form_pvsite input, .form_pvsite select").change(function () {
        const fieldName = $(this).attr('name');
        const sanitizedFieldName = fieldName.replace(/\[\]/g, '');
        const errorLabel = $(`#${sanitizedFieldName}-error`);
        if (errorLabel.length) {
            errorLabel.remove();
        }

        $(this).valid();
    });

    $('#partner').chosen().change(function () {
        $(this).valid();
    });
});

        $('#eturnity_id').trigger('change');
        
        $('#eturnity_variant').change(function () {
            var apiReferenceId = $("#eturnity_id").find(":selected").data('api_reference_id'); 
            var project_variant_id = $("#eturnity_variant").find(":selected").data('project_variant_id'); 

            console.log("Selected project_variant_id:", project_variant_id);
            console.log("Current apiReferenceId:", apiReferenceId);

            if (apiReferenceId && project_variant_id) {
                console.log("get_project_revenue",true);
                get_project_revenue(apiReferenceId, project_variant_id);
            } else {
                console.error('Missing apiReferenceId or project_variant_id.');
            }

        });


        function validateEturnityId() {
            const eturnityId = $('#eturnity_id').val(); 
            const errorContainer = $('.eturnity_id_error');

            if (eturnityId === "-1" || eturnityId === "") { 
                errorContainer.text("Please select a project.").show(); 
                return false;
            } else {
                errorContainer.hide(); 
            }

            return true; 
        }


        $('select').on('change', function() {
            console.log('Change event triggered');
        });

        
        $('.select2-dropdown').select2();
        $('.customer_select2_dropdown').select2();
        $('.locations_select2_dropdown').select2();

        function getProjectvariant(apiReferenceId) {
            $.ajax({
                url: '<?php echo base_url() . "/ajax/get_project_variant"; ?>',
                type: 'POST',
                data: { api_reference_id: apiReferenceId },
                success: function (response) {
                    
                    var variantDropdown = $('#eturnity_variant');

                    if (site_lang == "ge") {
                        variant_de = "Projektvariante auswählen";
                    } else {
                        variant_de = "Select project variant";
                    }
                    variantDropdown.empty().append(new Option(variant_de, '')); 

                    if (response.variants && Array.isArray(response.variants)) {
                        response.variants.forEach(function (variant) {
                            var option = new Option(variant.name, variant.name);
                            $(option).data('project_variant_id', variant.project_variant_id);
                            variantDropdown.append(option);
                        });
                    } else {
                        console.error('Variants data is missing or malformed.');
                    }

                    if (response.project_status) {
                        $('#status_eturnity').val(response.project_status.status); 
                    } else {

                        console.error('Project status data is missing or malformed.');
                    }

                // Store values globally
                    if (response.customer_info) {
                        globalCustomerInfo = response.customer_info;
                    } else {
                        console.error('Customer info data is missing or malformed.');
                    }

                    // if (response.customer_info && response.customer_info.customer_address) {
                    //     globalLocationInfo.form_contact_id;
                    //     globalLocationInfo = response.customer_info.customer_address;
                    // } else {
                    //     console.error('Location info data is missing or malformed.');
                    // }
                    if (response.customer_info && response.customer_info.customer_address) {
                       globalLocationInfo = response.customer_info.customer_address;
                      autoImportLocation(response.customer_info.customer_address);
                   } else {
                     console.error('Location info data is missing or malformed.');
                     }


                    if (response.project_settings) {
                        globalProjectSettings = response.project_settings;
                    } else {
                        console.error('Project settings data is missing or malformed.');
                    }
                    if (response.building_info) {
                         const building = response.building_info;

                         // Set latitude and longitude
                          $('#latitude').val(building.lat || '');
                          $('#longitude').val(building.lon || '');

    
                         console.log("Lat:", building.lat, "Lon:", building.lon);
                    } else {
                         console.warn("No building_info in response.");
                    }


                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error: ' + textStatus);
                }
            });
        }

        function resetting_mainfrom() {
            $('#addLocationForm').hide();
            reset_locationform();
            $('#addcontact').hide();
            reset_contactform();

        // Enable import buttons
            $('#import_customer').prop('disabled', false);
            $('#import_location').prop('disabled', false);
            $('#create_new_contact').prop('disabled', false);
            $('#addLocationBtn').prop('disabled', false);

        // Clear select options
            $('#location option.api_location_option').remove();
            $('#customer option.api_customer_option').remove();

        // Reset input fields
            $('#customer, #location, #project_name, #status_eturnity, #status_abacus, #revenue, #vendor,#controller,#longitude,#latitude, #status_abacus,#altitude,#notes,#height_correction ,#lot_number').val('');
        }


         
        let chosenCustomerTypes  = []; 

        $("#type").chosen().change(function() {
          chosenCustomerTypes = $("#type").chosen().val() || []; 
          console.log("Updated selectedValues chosenCustomerTypes:", chosenCustomerTypes);
        });

        let chosenlocationTypes  = []; 

        $("#location_type").chosen().change(function() {
            chosenlocationTypes = $("#location_type").chosen().val() || []; 
          console.log("Updated selectedValues chosenlocationTypes:",chosenlocationTypes);
        });


        let isChanging = false;

        // Customer dropdown
        $('#customer').on('change', function () {
            if (isChanging) return;  
            isChanging = true; 
            var selectedValue = $(this).val();
            var selectedOption = $('#customer option:selected');
            $(this).closest('form').find('label.error[for="customer"]').remove();
            if (selectedOption.hasClass('db_customer_option')) {
                $('#location').val(selectedValue).trigger('change');  
                $(this).closest('form').find('label.error[for="location"]').remove();
                $('#addcontact').hide();
            } else {
                $('#addcontact').show();
            }

            isChanging = false; 
        });

function autoImportLocation(locationInfo) {
    $('#true_location_form').val("1");
    $('#location option.manual_location_option').remove();

    if (locationInfo) {
        const locationDropdown = document.getElementById('location');
        const locationID = form_contact_id; // Replace with real ID if available
        const locationText = `${locationInfo.street} ${locationInfo.street_number}, ${locationInfo.locality}`.trim();

        let isLocationPresent = false;

        $('#location option').each(function () {
            if ($(this).val() === locationID || $(this).text().trim() === locationText.trim()) {
                isLocationPresent = true;
            }
        });

        if (!isLocationPresent) {
            const newOption = new Option(locationText, locationID);
            newOption.className = "api_location_option";
            locationDropdown.add(newOption);
        }

        locationDropdown.value = locationID;

        // Remove previous errors and trigger geolocation logic
        $('#location').trigger('change');
        $('label.error[for="location"]').remove();

        const searchText = `${locationInfo.street} ${locationInfo.postal_code} ${locationInfo.locality}`;
        if (searchText.trim() !== '') {
            coordinates_get_geoadmin(searchText);
        }
        $('#location').on('change', function () {
    const selectedOption = $('#location option:selected');

    // Get location text from the selected option
    const locationText = selectedOption.text().trim();

    // Optional: Remove errors
    $('label.error[for="location"]').remove();

    if (locationText && locationText !== '') {
        // Extract parts or pass full text for geocoding
        coordinates_get_geoadmin(locationText);
    }
});

    } else {
        console.error('Location info missing during auto import.');
    }
}

        let import_customer_click = false;
        
        //  Importing Customer
        $('#import_customer').on('click', function () {
            $('#true_customer_form').val(""); 
            $('#true_customer_form').val("1"); 
            $('#create_new_contact').prop('disabled', true);
            
            $('#customer option.manual_customer_option').remove();
            console.log('test');
            if (globalCustomerInfo) {
                console.log("globalCustomerInfo", globalCustomerInfo);

                const customerDropdown = document.getElementById('customer');
                const customerInfoText = `${globalCustomerInfo.company_name}, ${globalCustomerInfo.first_name} ${globalCustomerInfo.last_name} (${globalCustomerInfo.customer_address.locality})`;
                const customerID = form_contact_id;  
                let isCustomerPresent = false;
                
                $('#customer option').each(function () {
                    if ($(this).val() === customerID || $(this).text().trim() === customerInfoText.trim()) {
                        isCustomerPresent = true; 
                    }
                });

                if (!isCustomerPresent) {
                    const newOption = new Option(customerInfoText, customerID);
                    newOption.className = "api_customer_option"; 
                    customerDropdown.add(newOption); 
                    customerdropdownstored = customerID; 
                    customerDropdown.value = customerID; 
                    $('#savecontact').prop('disabled', false); 
                    import_customer_click = true;
                    

                } else {
                    customerDropdown.value = customerID;
                }

                updatecontact_formfields(globalCustomerInfo);
                $('#addcontact').show();


            } else {
                console.error('No customer information available.');
            }
        });


        function updatecontact_formfields(customerInfo) {
            console.log('customerInfo', customerInfo);
            var customname = (site_lang === "en") ? "Customer" : "Kunde";
            $('#first_name').val('');
            $('#name').val('');
            $('#surname').val('');
            $('#location_name').val('');
            $('#street').val('');
            $('#zipcode').val('');
            $('#email').val('');
            $('#notes').val('');
            $('#telnumber').val('');

            $('#contact_id').val(form_contact_id);
            $('#name').val(customerInfo.company_name || '');
            $('#first_name').val(customerInfo.first_name || '');
            $('#surname').val(customerInfo.last_name || '');
            $('#location_name').val(customerInfo.customer_address.locality || '');
            $('#street').val(
                (customerInfo.customer_address.street || '') +
                ' ' +
                (customerInfo.customer_address.street_number || ''));
            $('#zipcode').val(customerInfo.customer_address.postal_code || '');
            $('#email').val(customerInfo.customer_contact.email_address || '');
            $('#notes').val(`${customname}: ${customerInfo.company_name || ''}, 
                    ${customerInfo.first_name || ''} ${customerInfo.last_name || ''}, 
                    ${customerInfo.customer_address.street || ''} ${customerInfo.customer_address.street_number || ''}, 
                    ${customerInfo.customer_address.postal_code || ''} ${customerInfo.customer_address.locality || ''}, 
                    ${customerInfo.customer_contact.email_address || ''}`);
            $('#telnumber').val(customerInfo.customer_contact.phone_number_mobile || customerInfo.customer_contact.phone_number_work || customerInfo.customer_contact.phone_number || '');
            $('#addcontact').show();


        }



        $('#view_contact').on('click', function () {
            $('#addcontact').show();
            $('#addLocationForm').hide();
        });


    
        $('#view_location').on('click', function () {
            $('#addLocationForm').show();
            $('#addcontact').hide();
        });

        let create_new_contact_click = false;

    // Create New Contact
        $('#create_new_contact').on('click', function () {
            $('#manually_customer').val("1");
            $('#import_customer').prop('disabled', true);
            reset_contactform();
            $('#addcontact').show();
            $('#addLocationForm').hide();
            $('#customer option.api_customer_option').remove();
            $('#contact_id').val(form_contact_id || '');
            $('#view_contact').hide();
            create_new_contact_click =true;

        });






function updateLocationForm(userInfo) {
    $('#location_contact_id').val(userInfo.contact_id);
    $('#location_first_name').val(userInfo.firstName);
    $('#location_surname').val(userInfo.surname);
    $('#location_location_name').val(userInfo.location_name);
    $('#location_street').val(userInfo.street);
    $('#location_zipcode').val(userInfo.zipcode);
    $('#location_email').val(userInfo.email);
    $('#location_notes').val(userInfo.notes);
    $('#location_telnumber').val(userInfo.telnumber);
    $('#locationname').val(userInfo.name);
}

$('#savecontact').on('click', function (event) {
    
    event.preventDefault(); 
    const userInfo = {
        contact_id: $('#contact_id').val(),
        firstName: $('#first_name').val(),
        name: $('#name').val(),
        surname: $('#surname').val(),
        location_name: $('#location_name').val(),
        street: $('#street').val(),
        zipcode: $('#zipcode').val(),
        email: $('#email').val(),
        notes: $('#notes').val(),
        telnumber: $('#telnumber').val()
    };

    const customerInfoText = `${userInfo.firstName} ${userInfo.surname}, ${userInfo.location_name}`;
    let isCustomerPresent = false;

    $('#customer option').each(function () {
        if ($(this).val() === userInfo.contact_id || $(this).text().trim() === customerInfoText.trim()) {
            isCustomerPresent = true;
            return false; // Exit loop
        }
    });

    if (!isCustomerPresent) {
        const newOption = new Option(customerInfoText, userInfo.contact_id);
        newOption.className = "manual_customer_option";
        $('#customer').append(newOption).val(userInfo.contact_id); 
    }

    if (contactform_validation()) {
        $('#addcontact').hide();
        $('#true_customer_form').val("1");
       $('#view_contact').show();
        if (chosenCustomerTypes.includes('1') && chosenCustomerTypes.includes('4')) {
            $("#customer_location_same").val('1');
            if (import_customer_click) {
              
                $('#view_location').show();
                updateLocationForm(userInfo); 
                if (!validateForm()) return;

                const locationInfoText = `${userInfo.street} ${userInfo.location_name}, ${userInfo.name}`;
                let isLocationPresent = false;

                $('#location option').each(function () {
                    if ($(this).val() === userInfo.contact_id || $(this).text().trim() === locationInfoText.trim()) {
                        isLocationPresent = true;
                        return false;
                    }
                });

                if (!isLocationPresent && userInfo.contact_id && locationInfoText.trim() !== "") {
                    const newOption = new Option(locationInfoText, userInfo.contact_id);
                    newOption.className = "manual_location_option";
                    $('#location').append(newOption).val(userInfo.contact_id);
                }

                $('#true_location_form').val("1");
                const searchText = `${userInfo.street} ${userInfo.zipcode} ${userInfo.location_name}`;
                coordinates_get_geoadmin(searchText);
                $('#location_type').val(chosenCustomerTypes).trigger('chosen:updated');

              
                $('#view_location').show();
            } else if (create_new_contact_click) {
               
                $('#view_location').show();
                updateLocationForm(userInfo); // Update location form with user info
                if (!validateForm()) return;

                const locationInfoText = `${userInfo.street} ${userInfo.location_name}, ${userInfo.name}`;
                let isLocationPresent = false;

                $('#location option').each(function () {
                    if ($(this).val() === userInfo.contact_id || $(this).text().trim() === locationInfoText.trim()) {
                        isLocationPresent = true;
                        return false;
                    }
                });

                if (!isLocationPresent && userInfo.contact_id && locationInfoText.trim() !== "") {
                    const newOption = new Option(locationInfoText, userInfo.contact_id);
                    newOption.className = "manual_location_option";
                    $('#location').append(newOption).val(userInfo.contact_id);
                }

                $('#true_location_form').val("1");
                const searchText = `${userInfo.street} ${userInfo.zipcode} ${userInfo.location_name}`;
                coordinates_get_geoadmin(searchText);

                $('#location_type').val(chosenCustomerTypes).trigger('chosen:updated');
            }
        } else {
            $("#customer_location_same").val('0');

            reset_locationform();
        $('#addLocationForm').hide();
        $('#location option.api_location_option').remove(); 
        $('#location option.manual_location_option').remove(); 
        $('#location').val('');
        $('#true_location_form').val(""); 
        $('#true_location_form').val("0"); 
        $('#import_location').prop('disabled', false);
        $('#addLocationBtn').prop('disabled', false);
        $('#view_location').hide();
        const initialSelectedValues = $('#location_type').val() || [];
        $('#location_type').val(initialSelectedValues).trigger('chosen:updated');

        }
    }
});

$('#cancelcontact').on('click', function () {
    // Reset form fields
    $('#first_name, #name, #surname, #location_name, #street, #zipcode, #email, #notes, #telnumber').val('');
    $('#addcontact').hide();
    $('#customer option.api_customer_option, #customer option.manual_customer_option').remove();
    $('#import_customer, #create_new_contact').prop('disabled', false);
    $('#true_customer_form').val("0");
    create_new_contact_click = false;
    import_customer_click = false;
    $('#view_contact').hide();
    // Reset customer type
    const initialSelectedValues = $('#type').val() || [];
    $('#type').val(initialSelectedValues).trigger('chosen:updated');
});


        function reset_contactform() {
            $('#first_name').val('');
            $('#name').val('');
            $('#surname').val('');
            $('#location_name').val('');
            $('#street').val('');
            $('#zipcode').val('');
            $('#email').val('');
            $('#notes').val('');
            $('#telnumber').val('');


        }


       




        $('#responsible').on('change', function () {
            $(this).closest('form').find('label.error[for="responsible"]').remove();
        });


       // Location Dropdown
        $('#location').on('change', function () {
            var selectedValue = $(this).val();
            var selectedOption = $('#location option:selected');
            if (selectedOption.hasClass('db_location_option')) {
                // $('#customer').val(selectedValue).trigger('change');
                
                $('#location option.api_location_option').remove();
                $('#addLocationForm').hide();
            } else {
                $('#addLocationForm').show();
            }
        });

     // Import Location
        $('#import_location').on('click', function () {
            $('#true_location_form').val(""); 
            $('#true_location_form').val("1"); 
            $('#customer option.manual_location_option').remove();
            $('#addLocationBtn').prop('disabled', true);
            if (globalCustomerInfo) {
                console.log("globalCustomerInfo", globalCustomerInfo);

                const customerDropdown = document.getElementById('location');
                const customerInfoText = `${globalCustomerInfo.locality}, ${globalCustomerInfo.street}`;
                const customerID = form_contact_id; 
                let isCustomerPresent = false;

                $('#location option').each(function () {
                    if ($(this).val() === customerID || $(this).text().trim() === customerInfoText.trim()) {
                        isCustomerPresent = true; 
                    }
                });

            if (!isCustomerPresent && customerID && customerInfoText.trim() !== "" && customerInfoText !== "undefined, undefined") {  // Ensure values are valid
                const newOption = new Option(customerInfoText, customerID);
                newOption.className = "api_location_option";
                customerDropdown.add(newOption); 
                locationdropdownstored = customerID; 
                customerDropdown.value = customerID; 
                $('#saveLocationBtn').prop('disabled', false); 
            } else {
                customerDropdown.value = customerID;
            }

            updatelocationFields(globalCustomerInfo);
            $('#addLocationForm').show();
            

        } else {
            console.error('No location information available.');
        }
    });

        function updatelocationFields(globalCustomerInfo) {
           
            var customname = (site_lang === "en") ? "Customer" : "Kunde";

            $('#location_first_name').val(globalCustomerInfo.first_name || '');
            $('#location_contact_id').val(form_location_id || '');
            $('#locationname').val(globalCustomerInfo.company_name || '');
            $('#location_surname').val(globalCustomerInfo.last_name || '');
            $('#location_location_name').val(globalCustomerInfo.customer_address.locality || '');
            $('#location_street').val(
                (globalCustomerInfo.customer_address.street || '') + " " +
                (globalCustomerInfo.customer_address.street_number || '')
                );
            $('#location_zipcode').val(globalCustomerInfo.customer_address.postal_code || '');
            $('#location_email').val(globalCustomerInfo.customer_contact.email_address || '');
            
            $('#location_notes').val(
         `${customname}: ${globalCustomerInfo.company_name}, 
        ${globalCustomerInfo.first_name} ${globalCustomerInfo.last_name}, 
        ${(globalCustomerInfo.customer_address.street || '')} ${(globalCustomerInfo.customer_address.street_number || '')}, 
        ${(globalCustomerInfo.customer_address.postal_code || '')} ${(globalCustomerInfo.customer_address.locality || '')}, 
        ${globalCustomerInfo.customer_contact.email_address || ''}`
         );
            
            $('#location_telnumber').val(globalCustomerInfo.customer_contact.phone_number_mobile || globalCustomerInfo.customer_contact.phone_number_work || globalCustomerInfo.customer_contact.phone_number || '');
          
            if (chosenCustomerTypes.includes('1') && chosenCustomerTypes.includes('4')) {
               
                $('#addLocationForm').hide();
            }else{
                $('#addLocationForm').show();
            }
        }

        // Reset location form
        function reset_locationform() {
            $('#location_first_name').val('');
            $('#location_name').val('');
            $('#locationname').val('');
            $('#location_surname').val('');
            $('#location_location_name').val('');
            $('#location_street').val('');
            $('#location_zipcode').val('');
            $('#location_email').val('');
            $('#location_notes').val('');
            $('#location_telnumber').val('');
        }

        // Create New Location
        $('#addLocationBtn').on('click', function () {
             reset_locationform();
            $('#location option.api_location_option').remove();
            $('#location').val('');
            $('#import_location').prop('disabled', true);
            $('#addLocationForm').show();
            $('#addcontact').hide();
            $('#location_contact_id').val(form_location_id || '');
            const initialSelected = $('#location_type').val() || [];
            $('#location_type').val(initialSelected).trigger('chosen:updated');
        });




        
       

        // Save Location
        $('#saveLocationBtn').on('click', function (event) {
            $('#customer option.manual_location_option').remove();
            event.preventDefault();

            const location_street = $('#location_street').val();
            const new_location_id = $('#location_contact_id').val();
            const location_location_name = $('#location_location_name').val();
            const location_name = $('#location_name').val();
            const location_zipcode = $('#location_zipcode').val();
            const location_email = $('#location_email').val();
            const location_notes = $('#location_notes').val();
            const location_telnumber = $('#location_telnumber').val();
            const customerDropdown = $('#location');
            const customerInfoText = `${location_street} ${location_location_name}, ${location_name}`;

            
            let isCustomerPresent = false;
            customerDropdown.find('option').each(function () {
                if ($(this).val() === new_location_id || $(this).text().trim() === customerInfoText.trim()) {
                isCustomerPresent = true; // Customer is already in the list
                return false; // Exit the loop
            }
          });


            if (!isCustomerPresent && new_location_id && customerInfoText.trim() !== "" && customerInfoText !== "undefined, undefined") {
                const newOption = new Option(customerInfoText, new_location_id);
                newOption.className = "manual_location_option";
                customerDropdown.append(newOption);
            }
            
            
            if (validateForm()) {
                $('#addLocationForm').hide(); 
                $('#true_location_form').val(""); 
                $('#true_location_form').val("1"); 
                $('#location option.api_location_option').remove();
                $('#location').val(new_location_id);
                $(this).closest('form').find('label.error[for="location"]').remove();
                const searchText = `${location_street} ${location_zipcode} ${location_name}`;
                coordinates_get_geoadmin(searchText);
            }
        });


        // Getting coordinates from geoadmin.ch
        function coordinates_get_geoadmin(searchText) {
         $.ajax({
            url: '<?php echo base_url("ajax/getting_coordinates"); ?>',
            type: 'POST',
            data: { searchText, origins: 'address,zipcode', type: 'locations' },
            dataType: 'json',
            success: function (response) {
			  if (typeof response.results[0].attrs.lat === 'number' && typeof response.results[0].attrs.lon === 'number') {
                const lat = response.results[0].attrs.lat;
                const lon = response.results[0].attrs.lon;
                globalLat = lat;
                globalLon = lon;
                 $('#latitude').val(lat);//
                $('#longitude').val(lon);//
                console.log('Latitude on GeoAdmin:', globalLat);
                console.log('Longitude on GeoAdmin:', globalLon);
              } else {
                  alert("Missing street number or fuzzy location.");
              }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching coordinates:', status, error);
            }
        });
     } 


      // Cancel Location Creation
     $('#cancelLocationBtn').on('click', function () {
        reset_locationform();
        $('#addLocationForm').hide();
        $('#location option.api_location_option').remove(); 
        $('#location option.manual_location_option').remove(); 
        $('#location').val('');
        $('#true_location_form').val(""); 
        $('#true_location_form').val("0"); 
        $('#import_location').prop('disabled', false);
        $('#addLocationBtn').prop('disabled', false);
        $('#view_location').hide();
        const initialSelected = $('#location_type').val() || [];
            $('#location_type').val(initialSelected).trigger('chosen:updated');
    });

     function validateForm() {

        if (site_lang == 'ge') {
            var contactids = "Kontakt-ID ist erforderlich";
            var Locationts = "Standortname ist erforderlich";
            var Type = "Mindestens eine Auswahl ist erforderlich"; 
        } else {
            var contactids = "Contact ID is required";
            var Locationts = "Location name is required";
            var Type = "At least one selection is required";
        }

        const requiredFields = [
            { selector: '#location_contact_id', errorMessage: contactids, type: 'input' },
            { selector: '#location_location_name', errorMessage: Locationts, type: 'input' },
        { selector: '#location_type', errorMessage: Type, type: 'multiselect' } // Added dropdown validation
        ];

        let isValid = true; 

// Clear previous error messages
        $('.error-message').remove();

        requiredFields.forEach(field => {
            const $field = $(field.selector); 

        // Validation logic
            if (field.type === 'input') {
                if ($field.val().trim() === '') {
                    isValid = false;
                    $field.addClass('error'); 
                    $field.after(`<div class="error-message" style="color: red; margin-top: 5px;">${field.errorMessage}</div>`);
                } else {
                    $field.removeClass('error');
                }
            } else if (field.type === 'multiselect') {
                if ($field.val() === null || $field.val().length === 0) { 
                    isValid = false; 
                    $field.addClass('error'); 
                    $field.after(`<div class="error-message" style="color: red; margin-top: 5px;">${field.errorMessage}</div>`);
                } else {
                    $field.removeClass('error');
                }
            }

            $field.on('change input', function() {
                $field.removeClass('error');
                $field.next('.error-message').remove(); 
            });
        });

        return isValid; 
    }


    function contactform_validation() {
    // Language-based error messages
        if (site_lang == 'ge') {
            var contactids = "Kontakt-ID ist erforderlich";
            var Locationts = "Standortname ist erforderlich";
            var Type = "Mindestens eine Auswahl ist erforderlich"; 
        } else {
            var contactids = "Contact ID is required";
            var Locationts = "Location name is required";
            var Type = "At least one selection is required";
        }

    // Fields to validate
        const requiredFields = [
            { selector: '#contact_id', errorMessage: contactids, type: 'input' },
            { selector: '#location_name', errorMessage: Locationts, type: 'input' },
            { selector: '#type', errorMessage: Type, type: 'multiselect' } 
            ];

        let isValid = true; 

    // Clear previous error messages
        $('.error-message').remove();

        requiredFields.forEach(field => {
            const $field = $(field.selector); 

        // Validation logic
            if (field.type === 'input') {
                if ($field.val().trim() === '') {
                    isValid = false;
                    $field.addClass('error'); 
                    $field.after(`<div class="error-message" style="color: red; margin-top: 5px;">${field.errorMessage}</div>`);
                } else {
                    $field.removeClass('error');
                }
            } else if (field.type === 'multiselect') {
                if ($field.val() === null || $field.val().length === 0) { 
                    isValid = false; 
                    $field.addClass('error'); 
                    $field.after(`<div class="error-message" style="color: red; margin-top: 5px;">${field.errorMessage}</div>`);
                } else {
                    $field.removeClass('error');
                }
            }

            $field.on('change input', function() {
                $field.removeClass('error');
                $field.next('.error-message').remove(); 
            });
        });

        return isValid; 
    }
   

    // Importing  Project  site_startup_date   
    const import_site_startup_date = document.getElementById("import_site_startup_date");

    import_site_startup_date.addEventListener("click", function () {
        if (globalProjectSettings) {

            // commissioning_date
            const site_startup_date = document.getElementById('site_startup_date');
            const commissioning_date = globalProjectSettings.commissioning_date || '';

            site_startup_date.value = commissioning_date;
        }
    });




    
// Importing Longitude
    const import_geo_admin_longitude = document.getElementById("import_geo_admin_longitude");
    import_geo_admin_longitude.addEventListener("click", function () {
        if (globalLat != null && globalLat !== "") {
            const longitude = document.getElementById('longitude');
            longitude.value = globalLon;
        } else {
            alert("Geolocation data is unavailable or not traceable.");
        }
    });



    // Importing Latitude
    const import_geo_admin_latitude = document.getElementById("import_geo_admin_latitude");
    import_geo_admin_latitude.addEventListener("click", function () {
        if (globalLat != null && globalLat !== "") {
            const latitude = document.getElementById('latitude');
            latitude.value = globalLat;
        } else {
            alert("Geolocation data is unavailable or not traceable.");
        }
    });


    // Import high_correction fropm  dlubal
    const import_dlubal = document.getElementById("import_dlubal");
    import_dlubal.addEventListener("click", function () {
        const latitude = document.getElementById("latitude");
        const longitude = document.getElementById("longitude");
        const lat = latitude.value; 
        const lon = longitude.value;  
        if (!lat || !lon) {
            alert("Latitude and Longitude require.");
            return;
        }
        $.ajax({
            url: '<?php echo base_url("ajax/getting_high_correction"); ?>',
            type: 'POST',
            data: { lat: lat, lon: lon },
            dataType: 'json',
            success: function (response) {
                console.log("response on Dlubal API", response);
                if (response.success && response.height_correction) {
                    const formattedValue = response.height_correction.replace("m", "").trim();
                const height_correction = document.getElementById('height_correction');
                height_correction.value = formattedValue;
            } else {
                alert("Height correction not found in the response.");
            }
        },
        error: function (xhr, status, error) {
        console.error('Error fetching coordinates:', status, error);
        }
      });

    });


    // Importing Lot number
    const import_geo_admin_lotnumber = document.getElementById("import_geo_admin_lotnumber");
      import_geo_admin_lotnumber.addEventListener("click", function () {
        const latitude = document.getElementById("latitude");
        const longitude = document.getElementById("longitude");
        const lat = latitude.value; 
        const lon = longitude.value;  
        if (!lat || !lon) {
            alert("Latitude and Longitude are not available.");
            return;
        }
        $.ajax({
            url: '<?php echo base_url("ajax/getting_lotnumber"); ?>',
            type: 'POST',
            data: { lat: lat, lon: lon },
            dataType: 'json',
            success: function (response) {

			if (response.lot_number) {
                console.log("response on lot number API", response);
                const lot_numbers = document.getElementById('lot_number');
                lot_numbers.value = response.lot_number;  
            } else {
                alert("Lot number not found");
            }

        },
        error: function (xhr, status, error) {
        console.error('Error fetching coordinates:', status, error);
        }
      });

    });


    // Importing altitude
    const import_altitude = document.getElementById("import_altitude");
        import_altitude.addEventListener("click", function () {
        const latitude = document.getElementById("latitude");
        const longitude = document.getElementById("longitude");
        const lat = latitude.value; 
        const lon = longitude.value;  
        if (!lat || !lon) {
            alert("Latitude and Longitude are not available.");
            return;
        }
        $.ajax({
            url: '<?php echo base_url("ajax/getting_high_correction"); ?>',
            type: 'POST',
            data: { lat: lat, lon: lon },
            dataType: 'json',
            success: function (response) {
			if (response.elevation) {
                console.log("Response on elevation API from dlubal:", response);
                const altitude = document.getElementById('altitude');
                altitude.value = response.elevation; 
            } else {
                alert("Altitude not found");
            }
        },
        error: function (xhr, status, error) {
        console.error('Error fetching coordinates:', status, error);
        }
      });

    });

    // Importing  Project vendor 
    const vendorButton = document.getElementById("import_vendor");

    vendorButton.addEventListener("click", function () {
        if (globalProjectSettings) {
            const vendorDropdown = document.getElementById('vendor');
            const vendorName = globalProjectSettings.project_manager_full_name || '';

            if (vendorName) {
                let isVendorPresent = false;
                $('#vendor option').each(function () {
                    if ($(this).text() === vendorName) {
                        isVendorPresent = true;
                    }
                });

                if (!isVendorPresent) {
                    const newOption = new Option(vendorName, vendorName);
                    vendorDropdown.add(newOption);
                    vendorDropdown.value = vendorName;
                }
            } else {
                console.error('No vendor information available.');
            }
        }
    });



    //Importing Project  revenue
    const import_revenue = document.getElementById("import_revenue");

    import_revenue.addEventListener("click", function () {

        console.log("Current ProjectRevenue:",globalProjectRevenue);

        if (globalProjectRevenue) {
            const revenue = document.getElementById('revenue');
            const total_investment_costs = globalProjectRevenue.total_investment_costs || '';
            revenue.value = total_investment_costs;
        }
    });

    const button = document.getElementById("import_project_name");
    button.addEventListener("click", function () {
        var selectElement = document.getElementById('eturnity_id');
        var selectedIndex = selectElement.selectedIndex;
        $(this).closest('form').find('label.error[for="project_name"]').remove();
        // Check if an option is selected
        if (selectedIndex === -1) {
            console.log("No option selected");
            return;
        }

        var selectedOption = selectElement.options[selectedIndex];
        var projectName = selectedOption.getAttribute('data-project_name');


        document.getElementById('project_name').value = projectName || '';
        console.log("Selected option:", selectedOption);
        console.log("Project Name:", projectName);
    });

    // getting  project_revenue
    function get_project_revenue(apiReferenceId, project_variant_id) {

        console.log("apiReferenceId",project_variant_id);
        console.log("project_variant_id",project_variant_id);
        $.ajax({
            url: '<?php echo base_url() . "/ajax/get_project_revenue"; ?>',
            type: 'POST',
            data: { api_reference_id: apiReferenceId, project_variant_id: project_variant_id },
            success: function (response) {
                console.log("revenue", response);
                if (response) {
                    globalProjectRevenue = response;
                } else {
                    console.error('Customer info data is missing or malformed.');
                }
                // $('#revenue').val(response.total_investment_costs);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus);
            }
        });
    }

});

</script>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
<script type="text/javascript">

    var site_lang = '<?php echo $site_lang; ?>'; 
    console.log(site_lang);

    var config = {
        '.chosen-select': {},
        '.chosen-select-deselect': { allow_single_deselect: true },
        '.chosen-select-no-single': { disable_search_threshold: 10 },
        '.chosen-select-no-results': { no_results_text: 'Oops, nothing found!' }, 
        '.chosen-select-width': { width: "95%" }
    };

    function updatePlaceholder(selector, newPlaceholder) {
        $(selector).attr('data-placeholder', newPlaceholder);

        $(selector).chosen("destroy");

        $(selector).chosen(config[selector]);
    }

    var placeholderText;

    if (site_lang === 'ge') {
        placeholderText = 'wählen sie einen partner aus';
    } else {
        placeholderText = 'select a partners';
    }

    for (var selector in config) {
        $(selector).chosen(config[selector]);
    }

    updatePlaceholder('.chosen-select', placeholderText);

</script>
<?php $this->endSection(); ?>
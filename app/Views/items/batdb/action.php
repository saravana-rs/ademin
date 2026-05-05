<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
<style>
  .formRow.newformrow {
    width: 80%
  }
</style>
<div id="content" style="width:100%;margin-left:0px;">
  <?php
  $site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';

  $batdb_id = isset($id) ? $id : '';
  $name = isset($result['name']) ? $result['name'] : '';
  $manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
  $nominal_capacity = isset($result['nominal_capacity']) ? $result['nominal_capacity'] : '';
  $voltage = isset($result['voltage']) ? $result['voltage'] : '';
  $warranty = isset($result['product_warranty']) ? $result['product_warranty'] : '';
  $notes = isset($result['notes']) ? $result['notes'] : '';

  ?>
  <!-- <div class="wrapper"> -->
  <div class="bread-crumb">
    ITEMS
  </div>
  <?php $this->endSection(); ?>
  <?php $this->section('content') ?>
  <div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
      <div class="widget action_form">
        <div class="fluid">

          <div class="widget fluid">
            <div class="whead">
              <h6><?= lang('messages.'.$page); ?></h6>
              <div class="clear"></div>
            </div>
            <form name="addinvdb" id="usualValidate" method="post" action="<?php echo base_url("items/add_batdb") ?>"
              enctype="multipart/form-data">
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.BatdbID') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" readonly="y" name="batdb_id" id="batdb_id"
                    value="<?php echo $id; ?>" />
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Name') . ':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" name="name" id="name" value="<?php echo $name; ?>" />
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Manufacturer') . ':'; ?> <span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <!-- class="required"-->
                  <input type="text" name="manufacturer" id="manufacturer" value="<?php echo $manufacturer; ?>" />
                </div>
                <div class="clear"></div>
              </div>



              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.NominalCapacity') . ':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="nominal_capacity" id="nominal_capacity"
                    value="<?php echo $nominal_capacity; ?>" /><span class="unit_sec">Wh</span>
                </div>
                <div class="clear"></div>
              </div>




              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Voltage') . ':'; ?> </label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="voltage" id="voltage" value="<?php echo $voltage; ?>"/><span class="unit_sec">V</span>

                </div>
                <div class="clear"></div>
              </div>





              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Warranty') . ':'; ?> </label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="product_warranty" id="product_warranty"
                    value="<?php echo $warranty; ?>" /><span class="unit_sec"><?= lang('messages.Years') . ':'; ?>
                  </span>
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label class="textarea_hg"><?= lang('messages.Notes') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <textarea rows="5" class="" name="notes" id="notes"><?php echo $notes; ?></textarea>
                </div>
              </div>


              <div class="formRow fullrow">
                <input type="submit" name="add_invdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit"
                  style="margin-left:10px;" />
                <input type="hidden" name="delete_status" value="1" />
                <a href="<?php echo base_url("items/view_batdb"); ?>" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
                <div class="clear"></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="clear"></div>
  <?php $this->endSection(); ?>
  <?php $this->section('js') ?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
  <script>
    var site_lang = '<?php echo $site_lang; ?>'; // PHP echo used for injecting the server-side language
    console.log(site_lang); // Logs the selected language for debugging purposes

    var validationMessages = {
      en: {
        name: {
          required: "Name field is required."
        },
        manufacturer: {
          required: "Manufacturer field is required."
        },
        nominal_capacity: {
          required: "Nominal Capacity field is required.",
          digits: "Nominal Capacity  must be a number."
        },
        voltage: {
          digits: "Stromspannung must be a number."
        },
        product_warranty: {
          digits: "Product warranty must be a number."
        }
      },
      ge: { // Assuming "ge" refers to German
        name: {
          required: "Typ ist erforderlich."
        },
        manufacturer: {
          required: "Hersteller ist erforderlich."
        },
        nominal_capacity: {
           required: "Nominale Kapazität ist erforderlich.",
           digits: "Nominale Kapazität muss eine Nummer sein."
        },
        voltage: {
          digits: "Stromspannung muss eine Nummer sein."
        },
        product_warranty: {
          digits: "Die Produktgarantie muss eine Nummer sein."
        }
      }
    };

    $(function () {
      // Get validation messages for the current language
      var messages = validationMessages[site_lang] || validationMessages['en']; // Fallback to 'en' if language not defined

      // Initialize the jQuery Validation
      $("#usualValidate").validate({
        rules: {
          name: {
            required: true
          },
          manufacturer: {
            required: true
          },
          nominal_capacity: {
            required:true,
            digits: true // Only digits allowed
          },
          voltage: {
            number: true // Allows floating-point numbers
          },
          product_warranty: {
            digits: true // Only digits allowed
          }
        },
        messages: messages, // Language-specific error messages
        errorPlacement: function (error, element) {
          var errorContainer = element.closest('.grid9'); // Container for the error message
          errorContainer.find('.error1').remove(); // Remove any existing error message
          error.addClass('error1'); // Add a custom error class
          error.appendTo(errorContainer); // Append error message to container
        },
        submitHandler: function (form) {
          form.submit(); // Submit the form when all validations are correct
        }
      });

      // Clear error message on input change or selection change
      $('.form input, .form select, .form textarea').on('change', function () {
        if ($(this).valid()) {
          var errorContainer = $(this).closest('.grid9');
          errorContainer.find('.error1').remove(); // Remove error message if the input becomes valid
        }
      });
    });
  </script>
  <?php $this->endSection(); ?>
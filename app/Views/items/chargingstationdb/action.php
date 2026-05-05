<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
<style>
  .formRow.newformrow {
    width: 80%
  }
</style>

<?php

$site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';

$chargingstationdb_id = isset($id) ? $id : '';
$name = isset($result['name']) ? $result['name'] : '';
$manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$maxpower = isset($result['maxpower']) ? $result['maxpower'] : '';
$warranty = isset($result['product_warranty']) ? $result['product_warranty'] : '';
$notes = isset($result['notes']) ? $result['notes'] : '';
// print_r($site_lang);die;

?>
<div id="content" style="width:100%;margin-left:0px;">

  <div class="wrapper">
    <div class="bread-crumb">
      ITEMS
    </div>
    <?php $this->endSection(); ?>
    <?php $this->section('content') ?>
    <div class="wrapper">
      <div class="widget action_form">
        <div class="fluid">
  
          <div class="widget fluid">
            <div class="whead">
            <h6><?= lang('messages.'.$page); ?></h6>
              <div class="clear"></div>
            </div>
            <form name="addinvdb" id="usualValidate" method="post" action="<?php echo  base_url("items/add_chargingstationdb") ?>" enctype="multipart/form-data">
  
  
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.ChargingstationdbID') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" readonly="y" name="chargingstationdb_id" id="chargingstationdb_id"
                    value="<?php echo $chargingstationdb_id; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Name') . ':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" name="name" id="name" value="<?php echo $name; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Manufacturer') . ':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <!-- class="required"-->
                  <input type="text" class="required" name="manufacturer" id="manufacturer"
                    value="<?php echo $manufacturer; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Maxpower') . ':'; ?><span class="req"></span></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number"  name="maxpower" id="maxpower" value="<?php echo $maxpower; ?>" /><span
                    class="unit_sec">kW</span>
                </div>
                <div class="clear"></div>
              </div>
  
             
  
            
              <div class="formRow">
                <div class="grid3">
                  <label> <?= lang('messages.Warranty') . ':'; ?></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" class="number" name="product_warranty" id="product_warranty" value="<?php echo $warranty; ?>" /><span
                    class="unit_sec"><?= lang('messages.Years'); ?></span>
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label class="textarea_hg"><?= lang('messages.Notes') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <textarea rows="5" class="" name="notes" id="notes" ><?php echo $notes; ?></textarea>
                </div>
              </div>
  
  
              <div class="formRow">
  
                <input type="submit" name="add_invdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" />
                <input type="hidden" class="required" name="delete_status" id="delete_status" value="1" />
                <a href="<?php echo base_url(); ?>items/view_chargingstationdb" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
  <script type="text/javascript">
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
        maxpower: {
          digits: "maxpower must be a number."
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
        maxpower: {
          digits: "Maximale Leistung muss eine Nummer sein."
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
          maxpower: {
            digits: true // Only digits allowed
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
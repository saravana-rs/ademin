<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>


<?php
$site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$invdb_id = isset($id) ? $id : '';
$name = isset($result['name']) ? $result['name'] : '';
$manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$dc_max_v = isset($result['dc_max_v']) ? $result['dc_max_v'] : '';
$pac = isset($result['pac']) ? $result['pac'] : '';
$dc_spd_type = isset($result['dc_spd_type']) ? $result['dc_spd_type'] : '';
$ac_spd_type = isset($result['ac_spd_type']) ? $result['ac_spd_type'] : '';
$warranty = isset($result['product_warranty']) ? $result['product_warranty'] : '';
$notes = isset($result['notes']) ? $result['notes'] : '';
// print_r($result);die;
?>
<style>
  .formRow.newformrow {
    width: 80%
  }

  label.error {
    position: static;
  }
</style>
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
              <h6><?= lang('messages.' . $page); ?> </h6>
              <div class="clear"></div>
            </div>
            <form name="addinvdb" id="usualValidate" method="post" action="<?php echo base_url("items/add_invdb") ?>"
              enctype="multipart/form-data">


              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.InvdbId') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <input type="text" readonly="y" name="invdb_id" id="invdb_id" value="<?php echo $invdb_id; ?>" />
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
                  <label><?= lang('messages.Manufacturer') . ':'; ?> </label>
                </div>
                <div class="grid9">
                  <!-- class="required"-->
                  <input type="text" name="manufacturer" id="manufacturer" value="<?php echo $manufacturer; ?>" />
                </div>
                <div class="clear"></div>
              </div>





              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Pac') . ':'; ?></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="pac" id="pac" value="<?php echo $pac; ?>" />
                  <span class="unit_sec">VA</span>
                </div>
                <div class="clear"></div>
              </div>



              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.DC_MAX_V') . ':'; ?></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="dc_max_v" id="dc_max_v"  value="<?php echo $dc_max_v; ?>" /><span
                    class="unit_sec">V</span>
                </div>
                <div class="clear"></div>
              </div>


              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.DC_SPD_Type') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <select name="dc_spd_type" id="dc_spd_type">
                    <?php foreach ($ac_dc_type as $type): ?>
                      <option value="<?= $type['spdtype_id']; ?>" <?= $type['spdtype_id'] == $dc_spd_type ? 'selected' : ''; ?>>
                        <?= $type['name']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.AC_SPD_Type') . ':'; ?></label>
                </div>
                <div class="grid9">
                  <select name="ac_spd_type" id="ac_spd_type">
                    <?php foreach ($ac_dc_type as $type): ?>

                      <option value="<?= $type['spdtype_id']; ?>" <?= $type['spdtype_id'] == $ac_spd_type ? 'selected' : ''; ?>>
                        <?= $type['name']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Warranty') . ':' ?></label>
                </div>
                <div class="grid9 units">
                  <!-- class="required number"-->
                  <input type="number" name="product_warranty" id="product_warranty"
                    value="<?php echo $warranty; ?>" /><span class="unit_sec"><?= lang('messages.Years') . ':' ?></span>
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label class="textarea_hg"><?= lang('messages.Notes') . ':' ?></label>
                </div>
                <div class="grid9">
                  <textarea rows="5" class="" name="notes" id="notes"><?php echo $notes; ?></textarea>
                </div>
              </div>


              <div class="formRow fullrow">

                <input type="submit" name="add_invdb" value="<?= lang('messages.Save') ?>"
                  class="buttonM bBlue formSubmit" style="margin-left:10px;" />
                <input type="hidden" class="required" name="delete_status" id="delete_status" value="1" />
                <a href="<?php echo base_url(); ?>items/view_invdb"
                  class="buttonM bBlue formSubmit"><?= lang('messages.Cancel') ?></a>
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
      pac: {
        digits: "Pac must be a number."
      },
      dc_max_v: {
        digits: "DC Max Voltage must be a number."
      },
      product_warranty: {
        digits: "Product warranty must be a number."
      },
      dc_spd_type: {
        min: "Please select a valid DC SPD type."
      },
      ac_spd_type: {
        min: "Please select a valid AC SPD type."
      }
    },
    ge: { // Assuming "ge" refers to German
      name: {
        required: "Typ ist erforderlich."
      },
      pac: {
        digits: "AC muss eine Nummer sein."
      },
      dc_max_v: {
        digits: "DC Max Spannung muss eine Nummer sein."
      },
      product_warranty: {
        digits: "Die Produktgarantie muss eine Nummer sein."
      },
      dc_spd_type: {
        min: "Bitte wählen Sie einen gültigen DC SPD-Typ aus."
      },
      ac_spd_type: {
        min: "Bitte wählen Sie einen gültigen AC SPD-Typ aus."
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
        product_warranty: {
          digits: true // Only digits allowed
        },
        dc_max_v: {
          digits: true // Only digits allowed
        },
        pac: {
          digits: true // Only digits allowed
        },
        dc_spd_type: {
          min: 1 // The value must be greater than 0
        },
        ac_spd_type: {
          min: 1 // The value must be greater than 0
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
<?php $this->extend('common/layout/layout'); ?>
<?php $this->section('pageheading'); ?>
<style>
  .formRow.newformrow {
    width: 80%;
  }
</style>

<?php
$site_lang = isset($site_lang) ? (($site_lang == '1') ? 'en' : 'ge') : '';
$mountsystdb_id = isset($id) ? $id : '';
$name = isset($result['name']) ? $result['name'] : '';
$manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$warranty = isset($result['product_warranty']) ? $result['product_warranty'] : '';
$notes = isset($result['notes']) ? $result['notes'] : '';
?>
<div id="content" style="width:100%;margin-left:0px;">
  <div class="wrapper">
    <div class="bread-crumb">
      ITEMS
    </div>

    <?php $this->endSection(); ?>
    <?php $this->section('content'); ?>
    <div class="wrapper">
      <div class="widget action_form">
        <div class="fluid">
          <div class="widget fluid">
            <div class="whead">
              <h6><?= lang('messages.'.$page); ?></h6>
              <div class="clear"></div>
            </div>
            <form class="form" name="mountsystdb form" id="usualValidate" method="post"
              action="<?php echo base_url(); ?>items/add_mountsystdb" enctype="multipart/form-data" >
              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.MountsystdbId').':'; ?></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" readonly="y" name="mountsystdb_id" id="mountsystdb_id"
                    value="<?php echo $id; ?>" />
                </div>
                <div class="clear"></div>
              </div>




              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Name').':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" name="name" id="name" value="<?php echo $name; ?>" />
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Manufacturer').':'; ?><span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" name="manufacturer" id="manufacturer"
                    value="<?php echo $manufacturer; ?>" />
                </div>
                <div class="clear"></div>
              </div>


              <div class="formRow">
                <div class="grid3">
                  <label><?= lang('messages.Warranty').':' ?></label>
                </div>
                <div class="grid9 units">
                  <input type="number" name="product_warranty" id="product_warranty"
                    value="<?php echo $warranty; ?>" />
                  <span class="unit_sec"><?= lang('messages.Years'); ?></span>
                </div>
                <div class="clear"></div>
              </div>

              <div class="formRow">
                <div class="grid3">
                  <label class="textarea_hg"><?= lang('messages.Notes').':'; ?></label>
                </div>
                <div class="grid9">
                  <textarea rows="5" name="notes" id="notes"><?php echo $notes; ?></textarea>
                </div>
              </div>

              <div class="formRow fullrow">
                <input type="submit" name="add_invdb" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit"
                  style="margin-left:10px;" />
                <input type="hidden" class="required" name="delete_status" id="delete_status" value="1" />
                <a href="<?php echo base_url(); ?>items/view_mountsystdb" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>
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
  <?php $this->section('js'); ?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
  <script>
      var site_lang = '<?php echo $site_lang; ?>';
      var validationMessages = {
        en: {
          name: {
            required: "Name field is required."
          },
          manufacturer: {
            required: "Manufacturer field is required."
          },
          product_warranty: {
            digits: "Product warranty must be a number."
          }
        },
        ge: {
          name: {
            required: "Typ ist erforderlich."
          },
          manufacturer: {
            required: "Hersteller ist erforderlich."
          },
          product_warranty: {
            digits: "Die Produktgarantie muss eine Nummer sein."
          }
        }
      };

      $(function () {
        var messages = validationMessages[site_lang];
        // Initialize the jQuery Validation
        var validator = $("#usualValidate").validate({
          rules: {
            name: {
              required: true
            },
            manufacturer: {
              required: true
            },
            product_warranty: {
              digits: true // Corrected field name
            }
          },
          messages: messages,
          errorPlacement: function (error, element) {
            var errorContainer = element.closest('.grid9');
            errorContainer.find('.error1').remove();
            error.removeClass('error');
            error.addClass('error1');
            error.appendTo(errorContainer);
          },
          submitHandler: function (form) {
            form.submit(); // Submit the form
          }
        });

        // Clear error message on input change
        $('.form input, .form select, .form textarea').on('change', function () {
          if ($(this).valid()) {
            var errorContainer = $(this).closest('.grid9');
            errorContainer.find('.error1').remove();
          }
        });
      });
  </script>
  <?php $this->endSection(); ?>
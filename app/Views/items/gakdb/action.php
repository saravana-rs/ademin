<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
<style>
  .formRow.newformrow {
    width: 80%
  }
</style>

<?php

$invdb_id = isset($id) ? $id : '';
$conection_box_name = isset($result['conection_box_name']) ? $result['conection_box_name'] : '';
$manufacturer = isset($result['manufacturer']) ? $result['manufacturer'] : '';
$spdtype_id = isset($result['spdtype_id']) ? $result['spdtype_id'] : '';
$warranty = isset($result['product_warranty']) ? $result['product_warranty'] : '';
$notes = isset($result['notes']) ? $result['notes'] : '';

// print_r($result);die;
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
              <h6>Add Gakdb </h6>
              <div class="clear"></div>
            </div>
            <form name="addinvdb" id="usualValidate" method="post"  action="<?php echo base_url();?>items/add_gakdb"  enctype="multipart/form-data">
              <div class="formRow">
                <div class="grid3">
                  <label>GakdbId:</label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" readonly="y" name="gakdb_id" id="gakdb_id"
                    value="<?php echo $id; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label>Connection Box Name:<span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" name="conection_box_name" id="conection_box_name" value="<?php echo $conection_box_name; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label>Manufacturer:<span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <input type="text" class="required" name="manufacturer" id="manufacturer" value="<?php echo $manufacturer; ?>" />
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label>Speed Type:<span class="req">*</span></label>
                </div>
                <div class="grid9">
                  <select name="spdtype_id" id="spdtype_id">
                    <option value="">Select Speed Type </option>
                    <?php foreach ($ac_dc_type as $type): ?>
                      <option value="<?= $type['spdtype_id']; ?>" <?= ($type['spdtype_id'] == $spdtype_id) ? 'selected' : ''; ?>>
                      <?= ucfirst($type['spdtype_id']); ?>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label>Warranty:</label>
                </div>
                <div class="grid9 units">
                  <input type="text" class="number" name="product_warranty" id="product_warranty" value="<?php echo $warranty; ?>" />
                  <span class="unit_sec">years</span>
                </div>
                <div class="clear"></div>
              </div>
  
              <div class="formRow">
                <div class="grid3">
                  <label class="textarea_hg">Notes:</label>
                </div>
                <div class="grid9">
                  <textarea rows="5" name="notes" id="notes"><?php echo $notes; ?></textarea>
                </div>
              </div>
  
              <div class="formRow fullrow">
                <input type="submit" name="add_invdb" value="CreateNewEntr" class="buttonM bBlue formSubmit"
                  style="margin-left:10px;" />
                <a href="<?php echo base_url(); ?>items/view_gakdb" class="buttonM bBlue formSubmit">Cancel</a>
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
    $(function () {
      $("#usualValidate").validate({
        rules: {
          conection_box_name: {
            required: true
          },
          manufacturer: {
            required: true
          },
          spdtype_id: {
            required: true
          }
        },
        messages: {
          conection_box_name: {
            required: "Please enter the connection box name"
          },
          manufacturer: {
            required: "Please enter the manufacturer name."
          },
          spdtype_id: {
            required: "Please select a speed type from. "
          }
        },
        submitHandler: function (form) {
          form.submit();
        },
        errorPlacement: function (error, element) {
          var errorContainer = element.closest('.grid9');
          errorContainer.find('.error1').remove();
          error.removeClass('error');
          error.addClass('error1'); // Add custom class to error messages
          error.appendTo(errorContainer);
        }
      });
    });




  </script>
  <?php $this->endSection(); ?>
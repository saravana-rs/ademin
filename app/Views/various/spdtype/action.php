<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
<style>
  .formRow.newformrow {
    width: 80%;
  }
</style>
<div id="content" style="width:100%; margin-left:0;">
<?php 

$spdtype_id = $id ?? '';
$germany_name = $result['germany_name'] ?? '';
$english_name = $result['name'] ?? '';
$status = $result['status'] ?? '';

?>
  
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
        <h6><?= lang('messages.' . $page); ?></h6>
          <div class="clear"></div>
        </div>
        <form name="add_spdtype" id="usualValidate" method="post" action="<?= base_url('various/add_spdtype') ?>" enctype="multipart/form-data">
          <div class="formRow">
            <div class="grid3">
              <label> <?= lang('messages.SPDTypeID') . ':'; ?>  </label>
            </div>
            <div class="grid9">
              <input type="text" readonly name="spdtype_id" id="spdtype_id" value="<?= esc($spdtype_id) ?>" />
            </div>
          </div>

          <div class="formRow">
            <div class="grid3">
              <label> English Name:<span class="req">*</span></label>
            </div>
            <div class="grid9">
              <input type="text" name="english_name" id="english_name" value="<?= esc($english_name) ?>" required />
            </div>
          </div>

          <div class="formRow">
            <div class="grid3">
              <label> <?= lang('messages.GermanName') . ':'; ?> <span class="req">*</span></label>
            </div>
            <div class="grid9">
              <input type="text" name="germany_name" id="germany_name" value="<?= esc($germany_name) ?>" required />
            </div>
          </div>
          
          <div class="formRow">
            <div class="grid3">
              <label>Status: <span class="req">*</span></label>
            </div>
            <div class="grid9">
              <select name="status" id="status" required>
                <option value=""><?= lang('messages.Please select'); ?></option>
                <option value="1" <?= ($status == '1') ? 'selected' : ''; ?>><?= lang('messages.Active'); ?></option>
                <option value="0" <?= ($status == '0') ? 'selected' : ''; ?>><?= lang('messages.Inactive'); ?></option>
              </select>
            </div>
          </div>
          
          <div class="formRow">
            <input type="submit" name="add_spdtype" value="<?= lang('messages.Save'); ?>" class="buttonM bBlue formSubmit" style="margin-left:10px;" />
            <a href="<?= base_url("various/view_spdtype"); ?>" class="buttonM bBlue formSubmit"><?= lang('messages.Cancel'); ?></a>      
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
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
<script>
  jQuery.noConflict();
  const site_lang = '<?= $site_lang; ?>';
console.log(site_lang);
  const validationMessages = {
    en: {
      english_name: {
        required: "English name is required."
      },
      germany_name: {
        required: "German name is required."
      },
      status: {
        required: "Please select a status."
      }
    },
    ge: {
      english_name: {
        required: "Der englische Name ist erforderlich."
      },
      germany_name: {
        required: "Der deutsche Name ist erforderlich."
      },
      status: {
        required: "Bitte wählen Sie einen Status aus."
      }
    }
  };

  jQuery(function ($) {
    $("#usualValidate").validate({
      rules: {
        english_name: {
          required: true
        },
        german_name: {
          required: true
        },
        status: {
          required: true
        }
      },
      messages: site_lang === '2' ? validationMessages.ge : validationMessages.en,
      errorPlacement: function (error, element) {
        element.closest('.grid9').append(error.addClass('error1'));
      }
    });
  });
</script>
<?php $this->endSection(); ?>

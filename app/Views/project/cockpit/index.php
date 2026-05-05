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

  $site = isset($result['site']) ? $result['site'] : '';

  // print_r($string_option);die;
  
  // 
  
  ?>


  <div class="bread-crumb">

    ITEMS

  </div>

  <?php $this->endSection(); ?>

  <?php $this->section('content') ?>



  <style>
    .InvOpt.read_only,

    .InvSummary.read_only {

      background-color: #eeff41;

    }

    .cockpit_form {
      display: flex;
    }

    .cockpit_form>div:first-child {
      flex: 1;
    }

    .cockpit_form button {
      background: #fe8c0c;
      width: 66px;
      border: 1px solid #000;
    }

    .widget.action_form {
      margin-bottom: 20px;
    }

    input#site_startup_date {
      flex: 1;
    }

    #site_id+span.select2.select2-container.select2-container--default.select2-container--below {
      flex: 1;
    }
  </style>

  <div id="content" style="width:100%;margin-left:0px;">
    <div class="wrapper">
      <div class="widget action_form">
        <div class="fluid">
          <div class="widget fluid">
            <div class="whead">
              <h6><?= lang('messages.' . $page); ?> Cockpit</h6>
              <div class="clear"></div>
            </div>


            <div class="formRow">
              <div class="grid3">
                <label><?= lang('messages.Site') . ':'; ?></label>
              </div>
              <div class="grid9">
                <select name="site_id" id="site_id">
                  <option value=""> <?php echo lang('messages.Please select'); ?></option>
                  <?php foreach ($site_option as $value): ?>
                    <option value="<?php echo $value['id']; ?>" data-date="<?php echo $value['date']; ?>" <?php if ($site == $value['id']) {

                            echo "Selected";

                          } ?>>
                      <?php echo $value['name']; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="error1"></span>
              </div>
              <div class="clear"></div>
            </div>

            <br>

            <div class="pvsite cockpit_form " style="display:none;">
              <div class="pvsite_inputs">
                <div class="formRow">
                  <div class="grid3">
                    <label> <?= lang('messages.customer') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="customer" name="customer" id="customer" value="" readonly>
                  </div>
                </div>

                <div class="formRow ">
                  <div class="grid3">
                    <label><?= lang('messages.responsible') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="responsible" name="responsible" id="responsible" value="" readonly>
                  </div>
                </div>


                <div class="formRow">
                  <div class="grid3">
                    <label>Admin:</label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="admin" name="admin" id="admin" value="" readonly>
                  </div>
                </div>

                <div class="formRow">
                  <div class="grid3">
                    <label><?= lang('messages.Electrician') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="electrician" name="electrician" id="electrician" value="" readonly>
                  </div>
                </div>




                <div class="formRow ">
                  <div class="grid3">
                    <label> <?= lang('messages.locations') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="locations" name="locations" id="locations" value="" readonly>
                  </div>
                </div>

                <div class="formRow ">
                  <div class="grid3">
                    <label><?= lang('messages.site_startup_date') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="date" class="site_startup_date" name="site_startup_date" id="site_startup_date"
                      readonly>
                  </div>
                </div>




                <div class="formRow">
                  <div class="grid3">
                    <label><?= lang('messages.Abacus Status') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="status_abacus" name="status_abacus" id="status_abacus" value="" readonly>
                  </div>
                </div>



                <div class="formRow">
                  <div class="grid3">
                    <label>Eturnity Status :</label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="status_eturnity" name="status_eturnity" id="status_eturnity" readonly>
                  </div>
                </div>


                <div class="formRow ">
                  <div class="grid3">
                    <label><?= lang('messages.revenue') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="number" class="revenue" name="revenue" id="revenue" min="0" step="0.01" value=""
                      readonly>
                  </div>
                </div>


                <div class="formRow">
                  <div class="grid3">
                    <label><?= lang('messages.SiAcpower') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="SiAcpower read_only" name="SiAcpower" id="SiAcpower" value="" readonly>
                    <span class="unit_sec">kVA</span>
                  </div>
                </div>

                <div class="formRow ">
                  <div class="grid3 units">
                    <label><?= lang('messages.SiDcpower') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="SiDcpower read_only" name="SiDcpower" id="SiDcpower" value="" readonly />
                    <span class="unit_sec">kWp</span>
                  </div>
                </div>


                <div class="formRow">
                  <div class="grid3 units">
                    <label><?= lang('messages.SiSurface') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="SiSurface read_only" name="SiSurface" id="SiSurface" value="" readonly />
                    <span class="unit_sec">m2</span>
                  </div>
                </div>


                <div class="formRow ">
                  <div class="grid3 units">
                    <label><?= lang('messages.SiModtype') . ':'; ?></label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="SiModtype read_only" name="SiModtype" id="SiModtype" value="" readonly />
                  </div>
                </div>

                <div class="formRow">
                  <div class="grid3">
                    <label><?= lang('messages.SiOpttype') . ':'; ?> </label>
                  </div>
                  <div class="grid9">
                    <input type="text" class="SiOpttype read_only" name="SiOpttype" id="SiOpttype" value="" readonly />
                  </div>
                </div>
              </div>
              <button class="pvsite_edit" id="pvsite_edit"><?php echo lang('messages.Edit'); ?></button>
              <input type="hidden" class="pvsite_id" id="pvsite_id">
            </div>


            <br>
            <div class="other_form">

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="clear"></div>

  <?php $this->endSection(); ?>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <?php $this->section('js') ?>
  <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.19.3/jquery.validate.min.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
    $(function () {
      const base_url = "<?php echo base_url(); ?>";
      $('#site_id').select2(); // Initialize Select2 on the dropdown

      function showLoadingMessage() {
        $('.other_form').html('<p>Loading site data...</p>');
      }

      function clearContent() {
        $('.other_form').html("");
      }

      function createComponentHTML(componentType, data, index) {
        return `
      <div class="${componentType} cockpit_form cockpit_string" id="${componentType}_${index}">
        <div class="${componentType}_inputs">
          <div class="formRow">
            <div class="grid3">
              <label>${data.label}:</label>
            </div>
            <div class="grid9">
              <input type="text" class="${data.className} read_only" name="${data.name}_${index}" id="${data.id}_${index}" value="${data.value}" readonly>
              <input type="hidden" name="${componentType}_id_${index}" id="${componentType}_id_${index}" value="${data.idValue}">
            </div>
          </div>
        </div>
        <button class="${componentType} edit" id="${componentType}_edit_${index}" data-index="${index}">${data.editText}</button>
      </div>
    `;
      }

      // Fetch and display site data
      function fetchSiteData(site_id) {
        showLoadingMessage();

        $.ajax({
          url: `${base_url}cockpit/overview_project`,
          type: 'POST',
          data: { site_id },
          success: function (response) {
            console.log('response', response.status_eturnity);
            console.log('site_id', response.site_id);
            clearContent();
            $('.pvsite').show();

            $('#customer').val(response.customer || "");
            $('#responsible').val(response.responsible || "");
            $('#admin').val(response.admin || "");
            $('#electrician').val(response.electrician || "");
            $('#status_abacus').val(response.status_abacus || "");
            $('#status_eturnity').val(response.status_eturnity);
            $('#locations').val(response.location || "");
            $('#site_startup_date').val(response.site_startup_date || "");
            $('#revenue').val(response.revenue || "");
            $('#SiAcpower').val(response.SiAcpower || "");
            $('#SiDcpower').val(response.SiDcpower || "");
            $('#SiSurface').val(response.SiSurface || "");
            $('#SiModtype').val(response.SiModtype || "");
            $('#SiOpttype').val(response.SiOpttype || "");
            $('#pvsite_id').val(response.site_id || "");

            const components = {
              string: { label: '<?php echo lang('messages.StringMenu'); ?> ', className: 'StSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              inverter: { label: '<?php echo lang('messages.InverterMenu'); ?> ', className: 'InvSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              mountsyst: { label: '<?php echo lang('messages.MountsystMenu'); ?>  ', className: 'MsSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              generatorplane: { label: '<?php echo lang('messages.GeneratorMenu'); ?> ', className: 'GPSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              battery: { label: '<?php echo lang('messages.BatteryMenu'); ?> ', className: 'BaSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              chargingstation: { label: '<?php echo lang('messages.ChargingstationMenu'); ?>', className: 'CsSummary', editText: '<?php echo lang('messages.Edit'); ?>' },
              ems: { label: '<?php echo lang('messages.EmsMenu'); ?> ', className: 'EmSummary', editText: '<?php echo lang('messages.Edit'); ?>' }
            };



            // Generate HTML for each component type
            // Generate HTML for each component type
            $.each(components, function (type, dataConfig) {
              if (response[type]) {
                $.each(response[type], function (index, item) {
                  const label = `${dataConfig.label} ${index + 1}`;
                  const componentHTML = createComponentHTML(type, {
                    label: label,
                    className: dataConfig.className,
                    name: dataConfig.className,
                    id: dataConfig.className,
                    value: item[dataConfig.className] || "",
                    idValue: item[`${type}_id`] || "",  // Dynamically adapt the ID field
                    editText: dataConfig.editText
                  }, index);

                  // Append the component HTML
                  $('.other_form').append(componentHTML);

                  // Add a <br> after the last item in each group
                  if (index === response[type].length - 1) {
                    $('.other_form').append('<br>');
                  }
                });
              }
            });

          },
          error: function (jqXHR, textStatus, errorThrown) {
            console.error("AJAX Error: " + textStatus + " - " + errorThrown);
            $('.other_form').html("<p class='text-danger'>Error loading site data. Please try again later.</p>");
          }
        });
      }



      $(document).on('click', '.pvsite_edit', function () {
        var id = $('#pvsite_id').val();
        if (id) {
          window.location.href = `${base_url}project/pvsite/action/${id}`;
        } else {
          console.error("No site_id found. Please select a valid site.");
        }
      });


      $(document).on('click', '.edit', function () {
        const componentType = $(this).attr('class').split(" ")[0];
        const index = $(this).data('index');
        const componentId = $(`#${componentType}_id_${index}`).val();
          if (componentId) {
            window.location.href = `${base_url}project/${componentType}/action/${componentId}`;
          } else {
            console.error(`No component ID found for '${componentType}'.`);
          }
      });


      $('#site_id').on('change', function () {
        const site_id = $(this).val();
        if (site_id) {
          fetchSiteData(site_id);
        }
      });
    });
  </script>
  <?php $this->endSection(); ?>
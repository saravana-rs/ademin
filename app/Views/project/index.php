<?php $this->extend('common/layout/layout') ?>
<?php $this->section('content') ?>




<style>
  .scroll_data {
    display: block;
  }
</style>

 <div id="content" style="width:100%;margin-left:0px;">

  <!-- Main content -->
  <div class="wrapper">
  
    <div class="widget">
      <div class="fluid">

        <p class="btn-center"><a class="buttonM bBlue"
            href="<?= base_url() ?>project/add_project">Add Project</a></p>
      </div>
    </div>
  </div>


  <div class="clear"></div>

  <? include ('footer.php'); ?>
  <script>
    /* oTable = $('.view_project_desc').dataTable({
  "bJQueryUI": false,
  "bAutoWidth": false,
  "sPaginationType": "full_numbers",
  "aLengthMenu": [[100, 150, 175, -1], [100, 150, 175, "All"]],  
  "sDom": '<"H"fl>t<"F"ip>',
  "aoColumnDefs": [{"bSortable": false, "aTargets": [-1]}],
  "aaSorting": [[ 0, "desc" ]],"iDisplayLength": 100   
  }); */

    addclassbody();
    function addclassbody() {
      var lang = $('ul.nav > li:first-child').find('span').text();
      //alert(lang);
      if (lang == 'KOMPONENTEN') {
        //alert('Hi');
        $('body').addClass('ger_lang');
        germandata();
      } else {
        engdata();
      }

    }

    //===== Dynamic data table =====//
    function germandata() {
      oTable = $('.view_project_desc').dataTable({
        "bJQueryUI": false,
        "bAutoWidth": false,
        "sPaginationType": "full_numbers",
        "aLengthMenu": [[100, 150, 175, -1], [100, 150, 175, "Alle"]],
        "sDom": '<"H"fl>t<"F"ip>',
        "aoColumnDefs": [{ "bSortable": false, "aTargets": [0] }],
        "aaSorting": [[0, "desc"]], "iDisplayLength": 100,
        "oLanguage": {
          "sUrl": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/German.json",
          //search: "_INPUT_",
          searchPlaceholder: "Typ zu filtern ..."

        }
      });
      setTimeout(function () {//alert("Hello"); 
        $('#append_search_filter input').attr('placeholder', 'Typ zu filtern ...');
      }, 1000);

      //$('.error').text('Dieses Feld wird benötigt.');
    }

    function engdata() {
      oTable = $('.view_project_desc').dataTable({
        "bJQueryUI": false,
        "bAutoWidth": false,
        "sPaginationType": "full_numbers",
        "aLengthMenu": [[100, 150, 175, -1], [100, 150, 175, "All"]],
        "sDom": '<"H"fl>t<"F"ip>',
        "aoColumnDefs": [{ "bSortable": false, "aTargets": [0] }],
        "aaSorting": [[0, "desc"]], "iDisplayLength": 100

      });
      $('#append_search_filter input').attr('placeholder', 'type to filter...');
    }

    //===== Dynamic table toolbars =====//
  </script>

  <style>
    .view_project_desc {
      display: block;
    }
  </style>


  <?php $this->endSection(); ?>
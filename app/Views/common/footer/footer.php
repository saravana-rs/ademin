

<div id="footer">
    <!-- Static JS URLs -->

    <script type="text/javascript" src="<?php echo base_url() ?>/assets/js/jquery-1.3.2.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/ui.spinner.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/public/js/plugins/forms/jquery.mousewheel.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/jquery-ui.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/tables/jquery.dataTables.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/tables/jquery.sortable.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/tables/jquery.resizable.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/tables/jquery.dataTables.columnFilter.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/autogrowtextarea.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.uniform.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.inputlimiter.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.tagsinput.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.maskedinput.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.autotab.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.chosen.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.dualListBox.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.cleditor.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.ibutton.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.validationEngine-en.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/forms/jquery.validationEngine.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/uploader/plupload.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/uploader/plupload.html4.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/uploader/plupload.html5.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/uploader/jquery.plupload.queue.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/wizards/jquery.form.wizard.js"></script>
    <script type="text/javascript" src="<?php echo base_url('assets/public/js/plugins/wizards/jquery.validate.js'); ?>"></script>
    <script type="text/javascript"  src="<?php echo base_url('assets/public/js/plugins/wizards/jquery.form.js');?>" ></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.collapsible.min.js"></script>
    <script type="text/javascript"src="<?php echo base_url('/assets/public/js/plugins/ui/jquery.breadcrumbs.js');?>"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.tipsy.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.progress.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.timeentry.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.colorpicker.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.jgrowl.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.fancybox.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/ui/jquery.sourcerer.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/others/jquery.fullcalendar.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/public/js/plugins/others/jquery.elfinder.js"></script>
    <script type="text/javascript" src="<?php echo base_url('/assets/public/js/plugins/ui/jquery.easytabs.min.js'); ?>  " ></script>
    <script type="text/javascript" src="<?php echo base_url('/assets/public/js/check/bootstrap.js'); ?>"></script>
   <script type="text/javascript" src="<?php echo base_url('/assets/public/js/check/functions.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('/assets/public/js/prism.js'); ?>" ></script>

    <script type="text/javascript">
        $( ".sub-menu li" ).hover(
            function() {
                $( this ).parent().parent().addClass("active");
            }, function() {
                $( this ).parent().parent().removeClass("active");
            }
        );

        var config = {
            '.chosen-select': {},
            '.chosen-select-deselect': {allow_single_deselect:true},
            '.chosen-select-no-single': {disable_search_threshold:10},
            '.chosen-select-no-results': {no_results_text:'Oops, nothing found!'},
            '.chosen-select-width': {width:"95%"}
        };
        for (var selector in config) {
            $(selector).chosen(config[selector]);
        }
    </script>
</body>
</html>
<script type="text/javascript" src="<?= base_url('assets/public/js/check/bootstrap.js') ?>"></script>

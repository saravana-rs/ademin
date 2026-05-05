<!DOCTYPE html>
<html>
<head>
	<link href="<?php echo base_url(); ?>assets/css/selectstyle.css" rel="stylesheet" type="text/css">
	<link href="<?= base_url() ?>/assets/public/css/styles.css?q=0.11" rel="stylesheet" type="text/css" />
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
	<link rel="stylesheet" href="https://harvesthq.github.io/chosen/chosen.css">
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
</head>
<body>
	<?php echo $this->include('common/header/header') ?>
	<?= $this->renderSection('content') ?>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/ui/1.12.1/jquery-ui.js"></script>
	<!-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/custom.js?ver=2.6"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url() ?>/assets/js/jquery.chosen.min.js"></script>
	<?= $this->renderSection('js') ?>
</body>
</html>


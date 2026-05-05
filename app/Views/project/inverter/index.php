<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>
PvSite
<?php $this->endSection(); ?>

<?php $this->section('content') ?>


<?php
$site_lang = isset($site_lang) ? $site_lang : '';
?>

<?php if (session()->getFlashdata('message')):
	$message = session()->getFlashdata('message');
	?>

	<div class="alert alert-info">

		<?php
		if ($message == 'update') {
			echo lang('messages.InverterMenu') . ' ' . lang('messages.Updatedm');
		} else {
			echo lang('messages.InverterMenu') . ' ' . lang('messages.Createdm');
		}
		?>
	</div>
<?php endif; ?>

<div id="content" style="width:100%;margin-left:0px;">
	<div class="wrapper">
		<div class="widget">
			<div class="fluid">
				<div class="widget fluid">

					<div class="whead">
						<h6><?= lang('messages.' . $page); ?></h6>
						<div class="clear"></div>
					</div>

					<div class="table-sec">
						<table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0"
							class="view_string_desc datatables">
							<thead>
								<tr class="whead">
									<td>
										<h6><?= lang('messages.Options'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.InverterID'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.site_id'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Name'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Type'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Serialnumber'); ?></h6>
									</td>
									<td>
										<h6>String</h6>
									</td>
									<td>
										<h6><?= lang('messages.Supplier'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Warranty_start'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Warranty_end'); ?></h6>
									</td>
									<td>
										<h6><?= lang('messages.Notes'); ?></h6>
									</td>
									<td>
										<h6>InvManu</h6>
									</td>
									<td>
										<h6>InvType</h6>
									</td>
									<td>
										<h6>InvPower</h6>
									</td>
									<td>
										<h6>InvDcpower</h6>
									</td>
									<td>
										<h6>InvModmanuf</h6>
									</td>
									<td>
										<h6>InvModtype</h6>
									</td>
									<td>
										<h6>InvModlist</h6>
									</td>
									<td>
										<h6>InvStrlist</h6>
									</td>
									<td>
										<h6>InvModuoc</h6>
									</td>
									<td>
										<h6>InvModumpp</h6>
									</td>
									<td>
										<h6>InvModisc</h6>
									</td>
									<td>
										<h6>InvModtcvoc</h6>
									</td>
									<td>
										<h6>InvModimpp</h6>
									</td>
									<td>
										<h6>InvOptmanuf</h6>
									</td>
									<td>
										<h6>InvOpttype</h6>
									</td>
									<td>
										<h6><?= lang('messages.InvOpt'); ?></h6>
									</td>
									<td>
										<h6>InvStrname1</h6>
									</td>
									<td>
										<h6>InvStrname2</h6>
									</td>
									<td>
										<h6>InvStrname3</h6>
									</td>
									<td>
										<h6>InvStrname4</h6>
									</td>
									<td>
										<h6>InvStrname5</h6>
									</td>
									<td>
										<h6>InvStrname6</h6>
									</td>
									<td>
										<h6>InvStrname7</h6>
									</td>
									<td>
										<h6>InvStrname8</h6>
									</td>
									<td>
										<h6>InvStrname9</h6>
									</td>
									<td>
										<h6>InvStrname10</h6>
									</td>
									<td>
										<h6>InvStrname11</h6>
									</td>
									<td>
										<h6>InvStrname12</h6>
									</td>
									<td>
										<h6>InvStrnrmod1</h6>
									</td>
									<td>
										<h6>InvStrnrmod2</h6>
									</td>
									<td>
										<h6>InvStrnrmod3</h6>
									</td>
									<td>
										<h6>InvStrnrmod4</h6>
									</td>
									<td>
										<h6>InvStrnrmod5</h6>
									</td>
									<td>
										<h6>InvStrnrmod6</h6>
									</td>
									<td>
										<h6>InvStrnrmod7</h6>
									</td>
									<td>
										<h6>InvStrnrmod8</h6>
									</td>
									<td>
										<h6>InvStrnrmod9</h6>
									</td>
									<td>
										<h6>InvStrnrmod10</h6>
									</td>
									<td>
										<h6>InvStrnrmod11</h6>
									</td>
									<td>
										<h6>InvStrnrmod12</h6>
									</td>
									<td>
										<h6>InvStrpow1</h6>
									</td>
									<td>
										<h6>InvStrpow2</h6>
									</td>
									<td>
										<h6>InvStrpow3</h6>
									</td>
									<td>
										<h6>InvStrpow4</h6>
									</td>
									<td>
										<h6>InvStrpow5</h6>
									</td>
									<td>
										<h6>InvStrpow6</h6>
									</td>
									<td>
										<h6>InvStrpow7</h6>
									</td>
									<td>
										<h6>InvStrpow8</h6>
									</td>
									<td>
										<h6>InvStrpow9</h6>
									</td>
									<td>
										<h6>InvStrpow10</h6>
									</td>
									<td>
										<h6>InvStrpow11</h6>
									</td>
									<td>
										<h6>InvStrpow12</h6>
									</td>
									<td>
										<h6>InvStruoc1</h6>
									</td>
									<td>
										<h6>InvStruoc2</h6>
									</td>
									<td>
										<h6>InvStruoc3</h6>
									</td>
									<td>
										<h6>InvStruoc4</h6>
									</td>
									<td>
										<h6>InvStruoc5</h6>
									</td>
									<td>
										<h6>InvStruoc6</h6>
									</td>
									<td>
										<h6>InvStruoc7</h6>
									</td>
									<td>
										<h6>InvStruoc8</h6>
									</td>
									<td>
										<h6>InvStruoc9</h6>
									</td>
									<td>
										<h6>InvStruoc10</h6>
									</td>
									<td>
										<h6>InvStruoc11</h6>
									</td>
									<td>
										<h6>InvStruoc12</h6>
									</td>
									<td>
										<h6>InvStrnropt1</h6>
									</td>
									<td>
										<h6>InvStrnropt2</h6>
									</td>
									<td>
										<h6>InvStrnropt3</h6>
									</td>
									<td>
										<h6>InvStrnropt4</h6>
									</td>
									<td>
										<h6>InvStrnropt5</h6>
									</td>
									<td>
										<h6>InvStrnropt6</h6>
									</td>
									<td>
										<h6>InvStrnropt7</h6>
									</td>
									<td>
										<h6>InvStrnropt8</h6>
									</td>
									<td>
										<h6>InvStrnropt9</h6>
									</td>
									<td>
										<h6>InvStrnropt10</h6>
									</td>
									<td>
										<h6>InvStrnropt11</h6>
									</td>
									<td>
										<h6>InvStrnropt12</h6>
									</td>
									<td>
										<h6><?= lang('messages.InvSummary'); ?></h6>
									</td>
								</tr>
							</thead>
							<tbody>

							</tbody>
						</table>
					</div>
				</div>
				<p class="btn-center"><a class="buttonM bBlue"
						href="<?= base_url() ?>project/inverter/action/"><?= lang('messages.Addinverter'); ?></a></p>
			</div>
		</div>
	</div>
</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
	$(function () {

		var site_lang = '<?php echo $site_lang; ?>';
		var options = {
			url: '<?php echo base_url() . "project/inverter/DTinverter"; ?>',
			data: { 'page': 'inverter', 'status': '1' },
			columns: [
				{ 'data': 'options' },
				{ 'data': 'inverter_id' },
				{ 'data': 'site' },
				{ 'data': 'name' },
				{ 'data': 'type' },
				{ 'data': 'serial_number' },
				{ 'data': 'string' },
				{ 'data': 'supplier' },
				{ 'data': 'warranty_start' },
				{ 'data': 'warranty_end' },
				{ 'data': 'notes' },
				{ 'data': 'invManu' },
				{ 'data': 'InvType' },
				{ 'data': 'InvPower' },
				{ 'data': 'InvDcpower' },
				{ 'data': 'InvModmanuf' },
				{ 'data': 'InvModtype' },
				{ 'data': 'InvModlist' },
				{ 'data': 'InvStrlist' },
				{ 'data': 'InvModuoc' },
				{ 'data': 'InvModumpp' },
				{ 'data': 'InvModisc' },
				{ 'data': 'InvModtcvoc' },
				{ 'data': 'InvModimpp' },
				{ 'data': 'InvOptmanuf' },
				{ 'data': 'InvOpttype' },
				{ 'data': 'invopt' },
				{ 'data': 'InvStrname1' },
				{ 'data': 'InvStrname2' },
				{ 'data': 'InvStrname3' },
				{ 'data': 'InvStrname4' },
				{ 'data': 'InvStrname5' },
				{ 'data': 'InvStrname6' },
				{ 'data': 'InvStrname7' },
				{ 'data': 'InvStrname8' },
				{ 'data': 'InvStrname9' },
				{ 'data': 'InvStrname10' },
				{ 'data': 'InvStrname11' },
				{ 'data': 'InvStrname12' },
				{ 'data': 'invStrnrmod1' },
				{ 'data': 'invStrnrmod2' },
				{ 'data': 'invStrnrmod3' },
				{ 'data': 'invStrnrmod4' },
				{ 'data': 'invStrnrmod5' },
				{ 'data': 'invStrnrmod6' },
				{ 'data': 'invStrnrmod7' },
				{ 'data': 'invStrnrmod8' },
				{ 'data': 'invStrnrmod9' },
				{ 'data': 'invStrnrmod10' },
				{ 'data': 'invStrnrmod11' },
				{ 'data': 'invStrnrmod12' },
				{ 'data': 'InvStrpow1' },
				{ 'data': 'InvStrpow2' },
				{ 'data': 'InvStrpow3' },
				{ 'data': 'InvStrpow4' },
				{ 'data': 'InvStrpow5' },
				{ 'data': 'InvStrpow6' },
				{ 'data': 'InvStrpow7' },
				{ 'data': 'InvStrpow8' },
				{ 'data': 'InvStrpow9' },
				{ 'data': 'InvStrpow10' },
				{ 'data': 'InvStrpow11' },
				{ 'data': 'InvStrpow12' },
				{ 'data': 'InvStruoc1' },
				{ 'data': 'InvStruoc2' },
				{ 'data': 'InvStruoc3' },
				{ 'data': 'InvStruoc4' },
				{ 'data': 'InvStruoc5' },
				{ 'data': 'InvStruoc6' },
				{ 'data': 'InvStruoc7' },
				{ 'data': 'InvStruoc8' },
				{ 'data': 'InvStruoc9' },
				{ 'data': 'InvStruoc10' },
				{ 'data': 'InvStruoc11' },
				{ 'data': 'InvStruoc12' },
				{ 'data': 'InvStrnropt1' },
				{ 'data': 'InvStrnropt2' },
				{ 'data': 'InvStrnropt3' },
				{ 'data': 'InvStrnropt4' },
				{ 'data': 'InvStrnropt5' },
				{ 'data': 'InvStrnropt6' },
				{ 'data': 'InvStrnropt7' },
				{ 'data': 'InvStrnropt8' },
				{ 'data': 'InvStrnropt9' },
				{ 'data': 'InvStrnropt10' },
				{ 'data': 'InvStrnropt11' },
				{ 'data': 'InvStrnropt12' },
				{ 'data': 'invsummary' }

			],
			columndefs: [{
				"targets": [1, 3, 2, 4, 8, 9, 87],
				"orderable": true // Enables sorting
			},
			{
				"targets": "_all",
				"orderable": false // Disables sorting on all other columns
			}],
			order: [[1, 'desc']],
			language: site_lang,
		};
		console.log(options);

		ajaxdatatables('.datatables', options);
	})
	function sweetalert(action, id) {
		Swal.fire({
			title: '<?= lang('messages.Areyousure') ?>',
			text: "<?= lang('messages.Proceed') ?>",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: '<?= lang('messages.Yes') ?>',
			cancelButtonText: '<?= lang('messages.No') ?>'
		}).then((result) => {
			if (result.value) {
				$.ajax({
					url: action,
					type: 'POST',
					data: { id: id },
					success: function (data) {
						if (data) {
							Swal.fire({
								title: "<?= lang('messages.Deleted') ?>",
								icon: "success",
								showConfirmButton: false
							});
						}
						setTimeout(function () {
							location.reload();
						}, 3000);
					},
				});
			}


		})
	}
	setTimeout(function () {
		$('.alert').hide();
	}, 10000); 
</script>
<?php $this->endSection(); ?>
<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	VARIA / SPD Typ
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
			echo lang('messages.SPDType') . ' ' . lang('messages.Updatedm');
		} else {
			echo lang('messages.SPDType') . ' ' . lang('messages.Createdm');
		}
		?>
	</div>
<?php endif; ?>


	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.ListingSPDType'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
										
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.SPDTypeID'); ?></h6></td>
			                            <td><h6><?= lang('messages.SPDTypeName'); ?></h6></td>
										              <td><h6>Status</h6></td>
										              <td><h6><?= lang('messages.Options'); ?></h6></td>
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?= base_url('various/add_spdtype') ?>"><?= lang('messages.SPDTypeAdd'); ?></a></p>
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		$(function(){
      // alert(1);
			var site_lang = '<?php echo $site_lang; ?>';
			var options = {
				url 		: 	'<?php echo base_url()."various/spdtype/DTspdtype"; ?>',
				data		:	{ 'page' : 'spdtype' },
				columns 	: 	[
									{ 'data' : 'spdtype_id' },
									{ 'data' : 'name' },
									{ 'data' : 'status' },
									{ 'data' : 'options' }
								],
				columndefs	:	[{ 'targets' : 3, 'sortable' : false }],
				order 		:	[[1, 'desc']],
				language: site_lang,
			};
			
			ajaxdatatables('.datatables', options);
		});
		
	</script>
<?php $this->endSection(); ?>
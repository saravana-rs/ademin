<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Pvmoduledb
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>
	<?php 
		$site_lang = isset($site_lang) ? $site_lang : '';
	?>
	<?php if (session()->getFlashdata('message')):
			$message = session()->getFlashdata('message');
		 ?>

	    <div class="alert alert-info">
	        <?php if ($message == 'created') {
	        	echo lang('messages.Logbookcreate');
	        }?>
	    </div>
	<?php endif; ?>	
		
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Listlogbook'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Logbookid'); ?></h6></td>
			                            <td><h6><?= lang('messages.Pvsite'); ?></h6></td>
										<td><h6><?= lang('messages.Date'); ?></h6></td>
			                            <td><h6><?= lang('messages.Event'); ?></h6></td>
			                            <td><h6><?= lang('messages.Formattedentry'); ?></h6></td>
										<td><h6><?= lang('messages.User'); ?></h6></td>
										<td><h6><?= lang('messages.Notes'); ?></h6></td>
			                            <td><h6><?= lang('messages.Mode'); ?></h6></td>
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>various/logbook/action"><?= lang('messages.Addlogbook'); ?></a></p>
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		var site_lang 	= '<?php echo $site_lang; ?>';
		console.log(site_lang);
		$(function(){
			var options = {
				url 		: 	'<?php echo base_url()."various/logbook/DTlogbook"; ?>',
				data		:	{ 'page' : 'pvmodule' },
				columns 	: 	[
									{ 'data' : 'logbook_id' },
									{ 'data' : 'pvsite' },
									{ 'data' : 'date' 	},
									{ 'data' : 'event' 	},
									{ 'data' : 'formattedentry' },
									{ 'data' : 'user' },
									{ 'data' : 'notes' },
									{ 'data' : 'mode' },
								],
				columndefs	:	[{ 'targets' : [7], 'sortable' : false }],
				order 		:	[[0, 'desc']],
				language 	: 	site_lang,
			};
			
			ajaxdatatables('.datatables', options);
		});
		setTimeout(function() {
            $('.alert').hide();
        }, 10000); 
	</script>
<?php $this->endSection(); ?>
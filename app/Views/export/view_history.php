<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Pvmoduledb
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>
<?php 
	$site_lang = isset($site_lang) ? $site_lang : '';
?>
	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Logbookdownload'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Logbookid'); ?></h6></td>
			                            <td><h6><?= lang('messages.User'); ?></h6></td>
										<td><h6><?= lang('messages.Sitename'); ?></h6></td>
			                            <td><h6><?= lang('messages.Date'); ?></h6></td>
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
	<script>
		var site_lang 	= '<?php echo $site_lang; ?>';
		$(function(){
			var options = {
				url 		: 	'<?php echo base_url()."export/DThistory"; ?>',
				data		:	{ 'page' : 'pvmodule' },
				columns 	: 	[
									{ 'data' : 'logbookid' },
									{ 'data' : 'user' },
									{ 'data' : 'site' },
									{ 'data' : 'date' 	},
								],
				columndefs	:	[{ 'targets' : [], 'sortable' : false }],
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
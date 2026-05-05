<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Optimizerdb
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>	
<?php 
	$site_lang = isset($site_lang) ? $site_lang : '';
?>
	<?php if (session()->getFlashdata('message')):
			$message = session()->getFlashdata('message');
		 ?>

	    <div class="alert alert-info">
	        <?php if ($message == 'update') {
	        	echo lang('messages.OptUpdatedmsg');
	        }else {
	        	echo lang('messages.OptCreatedmsg');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.ListOptimizerDB'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.Optimizerdb'); ?></h6></td>
										<td><h6><?= lang('messages.Name'); ?></h6></td>
										<td><h6><?= lang('messages.Manufacturer'); ?></h6></td>
			                            <td><h6><?= lang('messages.Uinmin'); ?></h6></td>
			                            <td><h6><?= lang('messages.Uinmax'); ?></h6></td>
			                            <td><h6><?= lang('messages.Iinmax'); ?></h6></td>
			                            <td><h6><?= lang('messages.Uoutmax'); ?></h6></td>
			                            <td><h6><?= lang('messages.Ioutmax'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Uoutlim'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pmax'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Warranty'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>items/optimizer/action"><?= lang('messages.Addoptimizerdb'); ?></a></p>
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

		console.log(site_lang)
		$(function(){
			var options = {
				url 		: 	'<?php echo base_url()."items/optimizer/DToptimizerdb"; ?>',
				data		:	{ 'page' : 'optimizer' },
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'pvmoduledb_id' },
									{ 'data' : 'name' },
									{ 'data' : 'manufacturer' },
									{ 'data' : 'uinmin' },
									{ 'data' : 'uinmax' },
									{ 'data' : 'iinmax' },
									{ 'data' : 'uoutmax'},
									{ 'data' : 'ioutmax'},
									{ 'data' : 'outlim'},
									{ 'data' : 'pmax' 	},
									{ 'data' : 'warranty' },
									{ 'data' : 'notes' 	},
								],
				columndefs	:	[{ 'targets' : [0,12], 'sortable' : false }],
				order 		:	[[1, 'desc']],
				language 	: 	site_lang,

			};
			
			ajaxdatatables('.datatables', options);
		});
		function sweetalert(action,id){
			Swal.fire({
	            title: '<?= lang('messages.Areyousure')?>',
	            text: "<?= lang('messages.Proceed')?>",
	            icon: 'warning',
	            showCancelButton: true,
	            confirmButtonColor: '#3085d6',
	            cancelButtonColor: '#d33',
	            confirmButtonText: '<?= lang('messages.Yes')?>',
	            cancelButtonText:'<?= lang('messages.No')?>'
	        }).then((result) => {
	            if (result.value) {
	                $.ajax({
	                	url  : action,
	                	type : 'POST',
	                	data : {id : id},
			            success: function(data){
			            	if (data) {
							    Swal.fire({	
							    	title:"<?= lang('messages.Deleted')?>", 
									icon:"success", 
									showConfirmButton: false
							    });
							}
							setTimeout(function() {
					            location.reload();
					        }, 3000);
			            },
			        });
	            }
	            
	            
	        })
		}
		setTimeout(function() {
            $('.alert').hide();
        }, 10000); 
	</script>
<?php $this->endSection(); ?>
<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
Mountsystdb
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
        echo lang('messages.Mountsystdb') . ' ' . lang('messages.Updatedm');
    } else {
        echo lang('messages.Mountsystdb') . ' ' . lang('messages.Createdm');
    } 
    ?>
	    </div>
	<?php endif; ?>	


	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6>	<?= lang('messages.'.'ListingMountsystdb'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
									
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options');?></h6></td>
			                            <td><h6><?= lang('messages.MountsystdbId'); ?></h6></td>
										              <td><h6><?= lang('messages.name'); ?></h6></td>
										              <td><h6><?= lang('messages.Manufacturer'); ?></h6></td>
                                  <td><h6><?= lang('messages.Warranty'); ?></h6></td>
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td> 
	
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?= base_url('items/add_mountsystdb') ?>" ><?= lang('messages.AddMountsystdb')?> </a></p>
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
				var site_lang 	= '<?php echo $site_lang; ?>';

		$(function(){
      // alert(1);
			console.log('options');
		
			var options = {
				url 		: 	'<?php echo base_url()."items/mountsystdb/DTmountsystdb"; ?>',
				data		:	{ 'page' : 'mountsystdb' ,'delete_status':"1"},
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'mountsystdb_id' },
									{ 'data' : 'name' },
									{ 'data' : 'manufacturer' },
									{ 'data' : 'product_warranty'},
									{ 'data' : 'notes'},
								],
				columndefs	:	[{ 'targets' : [0,5], 'sortable' : false }],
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
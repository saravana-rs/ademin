<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Invdb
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
        echo lang('messages.Chargingstationdb') . ' ' . lang('messages.Updatedm');
    } else {
        echo lang('messages.Chargingstationdb') . ' ' . lang('messages.Createdm');
    } 
    ?>
	    </div>
	<?php endif; ?>	


	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.ListingChargingstationdb'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.ChargingstationdbID'); ?></h6></td>
										              <td><h6><?= lang('messages.Name'); ?></h6></td>
										              <td><h6><?= lang('messages.Manufacturer'); ?></h6></td>
			                            <td><h6><?= lang('messages.Maxpower'); ?></h6></td>
			                            <td><h6><?= lang('messages.Warranty'); ?></h6></td>
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td> 
	
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?= base_url('items/add_chargingstationdb') ?>" ><?= lang('messages.AddChargingstationdb'); ?></a></p>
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
			
			var site_lang 	= '<?php echo $site_lang; ?>';
			console.log(site_lang);

			var options = {
				url 		: 	'<?php echo base_url()."items/chargingstationdb/DTchargingstationdb"; ?>',
				data		:	{ 'page' : 'chargingstationdb' ,'status' : 1 },
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'chargingstationdb_id' },
									{ 'data' : 'name' },
									{ 'data' : 'manufacturer' },
									{ 'data' : 'maxpower' },
									{ 'data' : 'product_warranty'},
									{ 'data' : 'notes'},
								],
				columndefs	:	[{ 'targets' : [0,6], 'sortable' : false }],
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
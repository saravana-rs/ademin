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
        echo lang('messages.pvsite') . ' ' . lang('messages.Updatedm');
    } else {
        echo lang('messages.pvsite') . ' ' . lang('messages.Createdm');
    } 
    ?>
	    </div>
	<?php endif; ?>	

	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.'.$page); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.site_id'); ?></h6></td>
										              <td><h6>Eturnity ID</h6></td>
			                            <td><h6><?= lang('messages.eturnity_variant'); ?></h6></td>
			                            <td><h6>Abacus ID</h6></td>
			                            <td><h6><?= lang('messages.Name'); ?></h6></td>
			                            <td><h6><?= lang('messages.responsible'); ?></h6></td>
			                            <td><h6><?= lang('messages.vendor'); ?></h6></td> 
			                            <td><h6><?= lang('messages.admin'); ?></h6></td> 
			                            <td><h6><?= lang('messages.partner'); ?></h6></td> 
			                            <td><h6><?= lang('messages.controller'); ?></h6></td> 
			                            <td><h6><?= lang('messages.customer'); ?></h6></td> 
			                            <td><h6><?= lang('messages.location'); ?></h6></td> 
			                            <td><h6><?= lang('messages.lot_number'); ?></h6></td> 
			                            <td><h6><?= lang('messages.longitude'); ?></h6></td> 
			                            <td><h6><?= lang('messages.latitude'); ?></h6></td> 
			                            <td><h6><?= lang('messages.altitude'); ?></h6></td> 
			                            <td><h6><?= lang('messages.height_correction'); ?></h6></td> 
			                            <td><h6><?= lang('messages.status_eturnity'); ?></h6></td> 
			                            <td><h6><?= lang('messages.status_abacus'); ?></h6></td> 
			                            <td><h6>Revenue Abacus</h6></td> 
			                            <td><h6><?= lang('messages.site_startup_date'); ?></h6></td> 
			                            <td><h6><?= lang('messages.revenue'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td>  
			                            <td><h6><?= lang('messages.SiAcpower'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiDcpower'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiNuofinv'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiYield'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiNuofmod'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiNuofstrings'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiSurface'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiElev'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiAzim'); ?></h6></td>   
			                            <td><h6>SiBatcap</h6></td>   
			                            <td><h6><?= lang('messages.SiBattype'); ?></h6></td>   
			                            <td><h6>SiNominvpower</h6></td>   
			                            <td><h6><?= lang('messages.SiInvtype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiInvserial'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiModtype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiMountsystype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiString'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiOpttype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiCstype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiEmstype'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiModlength'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiModwidth'); ?></h6></td>   
			                            <td><h6><?= lang('messages.SiModheight'); ?></h6></td>   
			                            <td><h6>SiConstype</h6></td> 
			                            <td><h6>SiCorrection</h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>project/pvsite/action"><?= lang('messages.pvsite_add'); ?></a></p>
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script type="text/javascript">
		$(function(){
			$('[data-toggle="tooltip"]').tooltip();
			var site_lang 	= '<?php echo $site_lang; ?>';
			var options = {
                url         :   '<?php echo base_url()."project/pvsite/DTpvsite"; ?>',
                data        :   { 'page' : 'pvsite','status':'1' },
                columns     :   [
                                    { 'data' : 'options' },
                                    { 'data' : 'site_id' },
                                    { 'data' : 'eturnity_id' },
                                    { 'data' : 'eturnity_variant' },
                                    { 'data' : 'abacus_id' },
                                    { 'data' : 'name' },
                                    { 'data' : 'responsible' },
                                    { 'data' : 'vendor' },
                                    { 'data' : 'admin' },
                                    { 'data' : 'partner' },
                                    { 'data' : 'controller' },
                                    { 'data' : 'customer' },
                                    { 'data' : 'location' },
                                    { 'data' : 'lot_number' },
                                    { 'data' : 'longitude' },
                                    { 'data' : 'latitude' },
                                    { 'data' : 'altitude' },
                                    { 'data' : 'height_correction' },
                                    { 'data' : 'status_eturnity' },
                                    { 'data' : 'status_abacus' },
                                    { 'data' : 'revenue_abacus' },
                                    { 'data' : 'site_startup_date'},
                                    { 'data' : 'revenue' },
                                    { 'data' : 'notes' },
                                    { 'data' : 'SiAcpower' },
                                    { 'data' : 'SiDcpower' },
                                    { 'data' : 'SiNuofinv' },
                                    { 'data' : 'SiYield' },
                                    { 'data' : 'SiNuofmod' },
                                    { 'data' : 'SiNuofstrings' },
                                    { 'data' : 'SiSurface' },
                                    { 'data' : 'SiElev' },
                                    { 'data' : 'SiAzim' },
                                    { 'data' : 'SiBatcap' },
                                    { 'data' : 'SiBattype' },
                                    { 'data' : 'SiNominvpower' },
                                    { 'data' : 'SiInvtype' },
                                    { 'data' : 'SiInvserial' },
                                    { 'data' : 'SiModtype' },
                                    { 'data' : 'SiMountsystype' },
                                    { 'data' : 'SiString' },
                                    { 'data' : 'SiOpttype' },
                                    { 'data' : 'SiCstype' },
                                    { 'data' : 'SiEmstype' },
                                    { 'data' : 'SiModlength' },
                                    { 'data' : 'SiModwidth' },
                                    { 'data' : 'SiModheight' },
                                    { 'data' : 'SiConstype' },
                                    { 'data' : 'SiCorrection' }

               
                                ],
                columndefs  :   [{ 'targets' : [0,2,4,10,11], 'sorting' : false }],
                order       :   [[1, 'desc']],
								language 	: 	site_lang,
            };
            console.log(options);

            ajaxdatatables('.datatables', options);
		})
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
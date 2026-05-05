<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	PvModule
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
	        	echo lang('messages.Pvmoduleupdate');
	        }else {
	        	echo lang('messages.Pvmodulecreate');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Listpvmodule'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.Pvmoduleid'); ?></h6></td>
										<td><h6><?= lang('messages.Type'); ?></h6></td>
										<td><h6><?= lang('messages.Site'); ?></h6></td>
										<td><h6><?= lang('messages.Name'); ?></h6></td>
			                            <td><h6><?= lang('messages.Supplier'); ?></h6></td>
			                            <td><h6><?= lang('messages.Warranty_start'); ?></h6></td>
			                            <td><h6><?= lang('messages.Warranty_end'); ?></h6></td>
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td>
			                            <td><h6><?= lang('messages.Pvmanu'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvtype'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvstring'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvpower'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvumpp'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvimpp'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvuoc'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvisc'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvtcvoc'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvlen'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvwid'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvhei'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvopttype'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Pvoptmanu'); ?></h6></td> 
			                            <td><h6> PvSummary</h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>project/pvmodule/action"><?= lang('messages.Addpvmodule'); ?></a></p>
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script type="text/javascript">
		var site_lang 	= '<?php echo $site_lang; ?>';
		$(function(){
			var options = {
                url         :   '<?php echo base_url()."project/pvmodule/DTpvmodule"; ?>',
                data        :   { 'page' : 'pvmodule' },
                columns     :   [
                                    { 'data' : 'options' },
                                    { 'data' : 'pvmodule' },
                                    { 'data' : 'type' },
                                    { 'data' : 'site' },
                                    { 'data' : 'name' },
                                    { 'data' : 'supplier' },
                                    { 'data' : 'w_start' },
                                    { 'data' : 'w_end' },
                                    { 'data' : 'notes' },
                                    { 'data' : 'pvmanu' },
                                    { 'data' : 'pvtype' },
                                    { 'data' : 'pvstring' },
                                    { 'data' : 'pvpower' },
                                    { 'data' : 'pvumpp' },
                                    { 'data' : 'pvimpp' },
                                    { 'data' : 'pvuoc' },
                                    { 'data' : 'pvisc' },
                                    { 'data' : 'pvtcvoc' },
                                    { 'data' : 'pvlen' },
                                    { 'data' : 'pvwid' },
                                    { 'data' : 'pvhei' },
                                    { 'data' : 'pvopttype' },
                                    { 'data' : 'pvoptmanu' },
                                    { 'data' : 'pvsummary' },
                                ],
                columndefs  :   [{ 'targets' : [0,2,5], 'sorting' : false }],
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
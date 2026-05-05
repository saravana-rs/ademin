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
	        <?php if ($message == 'update') {
	        	echo lang('messages.Updatedmsg');
	        }else {
	        	echo lang('messages.Createdmsg');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.ListingPvmoduledb'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.PvmoduledbId'); ?></h6></td>
										<td><h6><?= lang('messages.Name'); ?></h6></td>
										<td><h6><?= lang('messages.Manufacturer'); ?></h6></td>
			                            <td><h6><?= lang('messages.Umpp'); ?></h6></td>
			                            <td><h6><?= lang('messages.Impp'); ?></h6></td>
			                            <td><h6><?= lang('messages.Uoc'); ?></h6></td>
			                            <td><h6><?= lang('messages.Isc'); ?></h6></td>
			                            <td><h6><?= lang('messages.Pmpp'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Tcvoc'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Length'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Width'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Height'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Warranty'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>items/pvmodule/action"><?= lang('messages.AddPvmoduledb'); ?></a></p>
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
		$(function(){
			// console.log('options');
			//  function getLanguageSettings(site_lang) {
			//  	console.log(site_lang)
		    //     var languageUrl = "//cdn.datatables.net/plug-ins/1.11.5/i18n/English.json";
		        
		    //     if (site_lang === '2') { 

		    //         languageUrl = "//cdn.datatables.net/plug-ins/1.11.5/i18n/German.json";
		    //     }
		        
		    //     return {
		    //         "url": languageUrl
		    //     };
		    // }
			var options = {
				url 		: 	'<?php echo base_url()."items/pvmodule/DTpvmoduledb"; ?>',
				data		:	{ 'page' : 'pvmodule' },
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'pvmoduledb_id' },
									{ 'data' : 'name' },
									{ 'data' : 'manufacturer' },
									{ 'data' : 'umpp' 	},
									{ 'data' : 'impp' 	},
									{ 'data' : 'uoc' 	},
									{ 'data' : 'isc' 	},
									{ 'data' : 'pmpp' 	},
									{ 'data' : 'tcvoc' 	},
									{ 'data' : 'length' },
									{ 'data' : 'width'  },
									{ 'data' : 'height' },
									{ 'data' : 'warranty' },
									{ 'data' : 'notes' 	},
								],
				columndefs	:	[{ 'targets' : [0,14], 'sortable' : false }],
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
<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Add String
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
	        	echo lang('messages.Stringupdate');
	        }else {
	        	echo lang('messages.Stringcreate');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Liststring'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.String_id'); ?></h6></td>
										<td><h6><?= lang('messages.Site'); ?></h6></td>
										<td><h6><?= lang('messages.Name'); ?></h6></td>
										<td><h6><?= lang('messages.Notes'); ?></h6></td>
			                            <td><h6><?= lang('messages.Stpower'); ?></h6></td>
			                            <td><h6><?= lang('messages.Stnrmod'); ?></h6></td>
			                            <td><h6><?= lang('messages.Stinv'); ?></h6></td>
			                            <td><h6><?= lang('messages.Stopt'); ?></h6></td>
			                            <td><h6><?= lang('messages.Stuoc'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Stpvmodule'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Stsummary'); ?></h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>project/string/action"><?= lang('messages.Addstring'); ?></a></p>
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
                url         :   '<?php echo base_url()."project/string/DTstring"; ?>',
                data        :   { 'page' : 'string' },
                columns     :   [
                                    { 'data' : 'options' },
                                    { 'data' : 'string_id' },
                                    { 'data' : 'site' },
                                    { 'data' : 'name' },
                                    { 'data' : 'notes' },
                                    { 'data' : 'stpower' },
                                    { 'data' : 'stnrmod' },
                                    { 'data' : 'stinv' },
                                    { 'data' : 'stopt' },
                                    { 'data' : 'stuoc' },
                                    { 'data' : 'stpvmodule' },
                                    { 'data' : 'stsummary' },
                                ],
                columndefs  :   [{ 'targets' : [0], 'sorting' : false }],
                order       :   [[1, 'desc']],
                language 	: 	site_lang,
            };

            ajaxdatatables('.datatables', options);
		})
		function sweetalert(action,id){
			Swal.fire({
	            title: 'Are you sure?',
	            text: "You want to proceed?",
	            icon: 'warning',
	            showCancelButton: true,
	            confirmButtonColor: '#3085d6',
	            cancelButtonColor: '#d33',
	            confirmButtonText: 'Yes',
	            cancelButtonText:'No'
	        }).then((result) => {
	            if (result.value) {
	                $.ajax({
	                	url  : action,
	                	type : 'POST',
	                	data : {id : id},
			            success: function(data){
			            	location.reload();
			            },
			        });
	            }
	            
	            
	        })
		}
		setTimeout(function() {
            $('.alert').hide();
        }, 3000);
	</script>
<?php $this->endSection(); ?>
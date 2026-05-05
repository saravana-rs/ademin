<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Contacts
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
	        	echo lang('messages.Contactupdate');
	        }else {
	        	echo lang('messages.Contactcreate');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Listcontact'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.Contactid'); ?></h6></td>
										<td><h6><?= lang('messages.Type'); ?></h6></td>
										<td><h6><?= lang('messages.Contactname'); ?></h6></td>
			                            <td><h6><?= lang('messages.Firstname'); ?></h6></td>
			                            <td><h6><?= lang('messages.Surname'); ?></h6></td>
			                            <td><h6><?= lang('messages.Street'); ?></h6></td>
			                            <td><h6><?= lang('messages.Zipcode'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Location'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Telephone'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Emailid'); ?></h6></td> 
			                            <td><h6><?= lang('messages.Notes'); ?></h6></td> 
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>   
	                <p class="btn-center"></p>             
	               	<p class="btn-center sync_button"><a class="buttonM bBlue sync" href="<?=base_url()?>googlecontacts/add" ><?= lang('messages.Synccontacts'); ?></a><a class="buttonM bBlue" href="<?=base_url()?>contact/action"><?= lang('messages.Addcontact'); ?></a></p>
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
			var options = {
				url 		: 	'<?php echo base_url()."contact/DTcontact"; ?>',
				data		:	{ 'page' : 'contact' },
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'contact_id' },
									{ 'data' : 'type' },
									{ 'data' : 'name' },
									{ 'data' : 'first_name' },
									{ 'data' : 'surname'},
									{ 'data' : 'street' },
									{ 'data' : 'zipcode'},
									{ 'data' : 'location' },
									{ 'data' : 'telnumber'},
									{ 'data' : 'email' },
									{ 'data' : 'notes' 	},
								],
				columndefs	:	[{ 'targets' : 11, 'sortable' : false }],
				order 		:	[[1, 'desc']],
				language 	: 	site_lang,
			};
			
			ajaxdatatables('.datatables', options);
		});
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
		// $('.sync').on('click', function(){
		// 	$.ajax({
        //     	url  : '<?php echo base_url('contact/export') ?>',
        //     	type : 'POST',
	    //         success: function(data){
	            	
	    //         },
	    //     });
		// })
		setTimeout(function() {
            $('.alert').hide();
        }, 5000); 
	</script>
<?php $this->endSection(); ?>
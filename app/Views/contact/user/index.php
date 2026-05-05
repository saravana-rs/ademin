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
	        <?php if ($message == 'user') {
	        	echo lang('messages.UserSaveDetails');
	        }elseif ($message == 'password') {
	        	echo lang('messages.UserPasswordChanged');
	        }elseif ($message == 'status') {
	        	echo lang('messages.UserStatusChanged');
	        } ?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.TotalNumberofUser'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Options'); ?></h6></td>
			                            <td><h6><?= lang('messages.Userid'); ?></h6></td>
										<td><h6><?= lang('messages.Username'); ?></h6></td>
										<td><h6><?= lang('messages.LastLoginDate'); ?></h6></td>
			                            <td><h6><?= lang('messages.UserStatus'); ?></h6></td>
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>              
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>contact/user/action"><?= lang('messages.AddUser'); ?></a></p>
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
				url 		: 	'<?php echo base_url()."contact/user/DTuser"; ?>',
				data		:	{ 'page' : 'user' },
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'user_id' },
									{ 'data' : 'user_name' },
									{ 'data' : 'last_login_date'},
									{ 'data' : 'status' }
								],
				columndefs	:	[{ 'targets' : 0, 'sortable' : false }],
				order 		:	[[1, 'desc']], 
				language 	: 	site_lang,
			};
			
			ajaxdatatables('.datatables', options);
		});
		 function confirmAction(url) {
	        Swal.fire({
	            title: '<?= lang('messages.Areyousure')?>',
	            text: "<?= lang('messages.Proceed')?>",
	            icon: 'warning',
	            showCancelButton: true,
	            confirmButtonColor: '#3085d6',
	            cancelButtonColor: '#d33',
	            confirmButtonText: '<?= lang('messages.Yes')?>',
	            cancelButtonText: '<?= lang('messages.No')?>'
	        }).then((result) => {
	            if (result.isConfirmed) {
	                window.location.href = url;
	            }
	        });
	    }
		setTimeout(function() {
            $('.alert').hide();
        }, 10000); 
	</script>
<?php $this->endSection(); ?>
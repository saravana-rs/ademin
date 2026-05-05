<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Contacttype
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>	
	<?php 
		$site_lang = isset($site_lang) ? $site_lang : '';
	?>
	<?php if (session()->getFlashdata('message')):
			$message = session()->getFlashdata('message');
		 ?>

	    <div class="alert alert-info">
	        <?php if ($message == 'created') {
	        	echo lang('messages.Contacttypecreate');
	        }else {
	        	echo lang('messages.Contacttypeupdate');
	        }?>
	    </div>
	<?php endif; ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6><?= lang('messages.Listcontacttype'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6><?= lang('messages.Contacttypeid'); ?></h6></td>
			                            <td><h6><?= lang('messages.Contacttypename'); ?></h6></td>
										<td><h6><?= lang('messages.Status'); ?></h6></td>
										<td><h6><?= lang('messages.Options'); ?></h6></td>
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                 
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?=base_url()?>various/contact_type/action"><?= lang('messages.Addcontacttype'); ?></a></p>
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
                url         :   '<?php echo base_url()."various/contact_type/DTcontact_type"; ?>',
                data        :   { 'page' : 'contact_type' },
                columns     :   [
                                    { 'data' : 'contact_id' },
                                    { 'data' : 'name' },
                                    { 'data' : 'status' },
                                    { 'data' : 'options' },
                                ],
                columndefs  :   [{ 'targets' : [3], 'sorting' : false }],
                order       :   [[1, 'desc']],
                language 	: 	site_lang,
            };
            console.log(options);

            ajaxdatatables('.datatables', options);
		})
		setTimeout(function() {
            $('.alert').hide();
        }, 3000);
	</script>
<?php $this->endSection(); ?>
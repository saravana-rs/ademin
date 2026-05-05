<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Invdb
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>	
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget">
	            <div class="fluid">
	                <div class="widget fluid">
		
	                    <div class="whead"><h6>List Gakdb</h6>
	                    	<div class="clear"></div>
	                	</div>
	                    
					    <div class="table-sec">
		                    <table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="view_string_desc datatables">
		                      	<thead>
			                        <tr class="whead">
			                       		<td><h6>Options</h6></td>
			                            <td><h6>Gakdb Id</h6></td>
										              <td><h6>Connection Box Name</h6></td>
										              <td><h6>Manufacturer</h6></td>
			                            <td><h6> Speed Type</h6></td>
                                  <td><h6>Warranty</h6></td>
			                            <td><h6>Notes</h6></td> 
	
			                         </tr>
		                      	</thead>
			                    <tbody>
			                      
			                    </tbody>
		                	</table> 
						</div>                
	                </div>                
	               	<p class="btn-center"><a class="buttonM bBlue" href="<?= base_url('items/add_gakdb') ?>" >Add Gakdb</a></p>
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
			console.log('options');
			
			var options = {
				url 		: 	'<?php echo base_url()."gakdb/DTgakdb"; ?>',
				data		:	{ 'page' : 'gakdb' ,'delete_status':"1"},
				columns 	: 	[
									{ 'data' : 'options' },
									{ 'data' : 'gakdb_id' },
									{ 'data' : 'conection_box_name' },
									{ 'data' : 'manufacturer' },
									{ 'data' : 'spdtype_id' },
									{ 'data' : 'product_warranty'},
									{ 'data' : 'notes'},
								],
				columndefs	:	[{ 'targets' : 6, 'sortable' : false }],
				order 		:	[[1, 'desc']]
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
	</script>
<?php $this->endSection(); ?>
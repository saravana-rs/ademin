<?php $this->extend('common/layout/layout') ?>
<?php $this->section('pageheading') ?>	
	Settings
<?php $this->endSection(); ?>
	
<?php $this->section('content') ?>	
<?php 
	$site_lang = isset($admin_lang) ? $admin_lang : '';
?>
	<?php if (session()->getFlashdata('message')): ?>
	    <div class="alert alert-info">
	        <?= session()->getFlashdata('message') ?>
	    </div>
	<?php endif; ?>
	<div id="content" style="width:100%;margin-left:0px;"> 
		<div class="wrapper">
	        <div class="widget action_form">
	            <div class="fluid">
	                <div class="widget fluid">
						<div class="whead"><h6><?= lang('messages.Listingsubtables'); ?></h6>
	                    	<div class="clear"></div>
	                	</div>
	                    <div class="formRow">
                            <div class="grid3">
                                <label><?= lang('messages.Language').':'; ?></label>
                            </div>
                            <div class="grid9">
                                <?php echo form_dropdown('language', $language, $admin_lang, ['id' => 'language']); ?>
                            
                            </div>
                         <div class="clear"></div>
                        </div>  
                        <div class="table-sec table-sec1">
                     		<table width="100%" id="append_search" cellspacing="0" cellpadding="0" border="0" class="dTable">
			                    <thead>
			                        <tr class="whead">
			                            <td><h6><?= lang('messages.Tablename'); ?></h6></td>                            
			                                              
			                            <td><?= lang('messages.Options'); ?></td>
			                         </tr>
			                    </thead>
			                    <tbody>
			                      <?php 
			                        $result = $sub_tables; 
			                        if (count($result) > 0)
			                        { 
			                        foreach ($result as $key=>$sub_tables)
			                         {
			                          $sub_tables1=$sub_tables;
			                          //$link = base_url()."/ademin/various/view_".$b[$i];
			                          $get_result =$key;
			                                       
			                       ?>
			                                <tr class="gradeX">
			                                <td ><?= lang('messages.'.$get_result); ?></td> 
			                                
			                                <td><a href="<?=base_url()?>various/view_<?=$sub_tables1?>"><?= lang('messages.View'); ?></a> </td>
			                                </tr>
			                                <?php 
			                            }
			                        }
			                        ?>
			                    </tbody>
                			</table> 
						</div>               
	                </div>         
	            </div>
	        </div>
	    </div>
	</div>
<?php $this->endSection(); ?>
<?php $this->section('js') ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

	<script type="text/javascript">
		var site_lang = '<?php echo $site_lang; ?>';
		if (site_lang == '1') {
			var LanguageSettings = {
		        "decimal": ".",
		        "thousands": ",",
		        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
		        "infoEmpty": "No entries available",
		        "infoFiltered": "(filtered from _MAX_ total entries)",
		        "lengthMenu": "_MENU_ Show entries",
		        "loadingRecords": "Loading...",
		        "processing": "Processing...",
		        "search": "Search:",
		        "searchPlaceholder": "Type of filter...",
		        "zeroRecords": "No matching records found",
		        "paginate": {
		            "first": "First",
		            "last": "Last",
		            "next": "Next",
		            "previous": "Previous"
		        }
		    };
		}else if (site_lang == '2') {
			var LanguageSettings = {
		        "decimal": ",",
		        "thousands": ".",
		        "info": "Zeige _START_ bis _END_ von _TOTAL_ Einträgen",
		        "infoEmpty": "Keine Einträge vorhanden",
		        "infoFiltered": "(gefiltert von _MAX_ Einträgen)",
		        "lengthMenu": "_MENU_ Einträge anzeigen",
		        "loadingRecords": "Wird geladen...",
		        "processing": "Verarbeite...",
		        "search": "Suchen:",
		        "searchPlaceholder"	: "tippen um zu filtern",
		        "zeroRecords": "Keine passenden Einträge gefunden",
		        "paginate": {
		            "first": "Erste",
		            "last": "Letzte",
		            "next": "Nächste",
		            "previous": "Zurück"
		        }
		    };
		}
		$('#append_search').DataTable({
	        paging: true,
	        ordering: true,
	        info: true,
	        language: (site_lang) ? LanguageSettings : {}
	    });
	    console.log(site_lang);
		$('#language').on('change', function(){
			var val = $('#language').val();
			$.ajax({
            	url  : '<?php echo base_url('settings/viewsettings'); ?>',
            	type : 'POST',
            	data : {language : val},
	            success: function(data){
	            	console.log(data);
	            	if (data) {
	            		if (data == 1) {
	            			var name 	= "Language changed to English";
	            		}else if(data == 2) {
	            			var name 	= "Sprache auf Deutsch geändert";
	            		}
					    Swal.fire({	
					    	title 	: name, 
							icon	: "success", 
							showConfirmButton: false
					    });
					}
					setTimeout(function() {
			            location.reload();
			        }, 3000);
	            },
	        });
		});
		
		// function sweetalert(action,id){
		// 	Swal.fire({
	    //         title: 'Are you sure?',
	    //         text: "You want to proceed?",
	    //         icon: 'warning',
	    //         showCancelButton: true,
	    //         confirmButtonColor: '#3085d6',
	    //         cancelButtonColor: '#d33',
	    //         confirmButtonText: 'Yes',
	    //         cancelButtonText:'No'
	    //     }).then((result) => {
	    //         if (result.value) {
	    //             $.ajax({
	    //             	url  : action,
	    //             	type : 'POST',
	    //             	data : {id : id},
		// 	            success: function(data){
		// 	            	location.reload();
		// 	            },
		// 	        });
	    //         }
	            
	            
	    //     })
		// }
		// setTimeout(function() {
        //     $('.alert').hide();
        // }, 3000);
	</script>
<?php $this->endSection(); ?>
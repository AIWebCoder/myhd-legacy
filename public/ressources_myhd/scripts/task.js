var loader_modal_html = "<center style='color:#444868;'><i style='font-size:20px;' class='fa fa-spinner fa-spin'></i> Traitement en cours ...</center>";
var form1 = $('#TASK_FORM');
var error1 = $('.alert-danger', form1);
var success1 = $('.alert-success', form1);
//$('#modal_loading_body').hide();
var table_tasks = $('#table_taches');
form1.validate({
       errorElement: 'span', //default input error message container
       errorClass: 'help-block help-block-error', // default input error message class
       focusInvalid: true, // do not focus the last invalid input
       ignore: ".ignore :input",  // validate all fields including form hidden input
       messages: {
 //      	"ID_ENSEIGNE": '<span class="col-md-12 alert alert-warning" ><i class="fa fa-warning"></i> Veuillez sélectionner d\'abord une boutique.</span>',
       },
       rules: {
	/*        'ID_ENSEIGNE': {
          	 	required: true
	        },*/
	        'Type':{
               required: true
           },
           'Sujet' : {
         	 	required: true
	        },
           'Date' : {
          	 	required: true
	        },
	        'DateEcheance' : {
          	 	required: true
	        },
	  /*      'Client' : {
          	 	required: true
	        },*/
	        'ExpertCode' : {
          	 	required: true
	        }
       },

       invalidHandler: function (event, validator) { //display error alert on form submit              
           success1.hide();
           error1.show();
           Metronic.scrollTo(error1, -200);
           for (var i=0;i<validator.errorList.length;i++){
           	$(validator.errorList[i].element).parents('.tab-pane').each( function(){
           		var id = $(this).attr('id');
           		$("#span_errors_"+id).html('<span class="label label-danger"><i class="fa fa-warning"></i></span>');//<i class="fa fa-times alert-danger"></i>
           		
           	});
           }
	       
       },

       highlight: function (element) { // hightlight error inputs
           $(element)
               .closest('.form-group').addClass('has-error'); // set error class to the control group
       },

       unhighlight: function (element) { // revert the change done by hightlight
           $(element)
               .closest('.form-group').removeClass('has-error'); // set error class to the control group
       },

       success: function (label) {
           label
               .closest('.form-group').removeClass('has-error'); // set success class to the control group
       },

       submitHandler: function (form) {
        	error1.hide();
        	$(form).attr('action', "/get_task_form/AddTask/0");	
 			var formData = $(form).serializeArray();
 			var msg='';
 		//	console.log(formData[0].value);
 			if(formData[0].value==0)
 				msg = '<br><br><br><textarea class="form-control" id="newComment" type="text" placeholder="Commentaire ..." rows="4"></textarea>';
 			
 			bootbox.confirm('Voulez-vous vraiment continuer à exécuter cette action ?'+msg, function(result) {
 				var comment = $('#newComment').val();
 				if(comment!=null)
 					formData.push({name: "newComment", value: comment.replace(/\r?\n/g,'<br/>')});
 	//			console.log(formData);
 				if(result==true){
 					bootbox.hideAll()
 					$('#modal_loading_body').show().html(loader_modal_html);
         			$.ajax({			
	          	        url: $(form).attr("action"),          
	          	        type : "POST",
	          	      	dataType: 'json',
	          	        data:  formData,
	          	        success : function(response) {
	          	        	click_rafraichir();
	          		       	setTimeout(function(){
	          	        		$('#modal_loading_body').html(response.message);
				        	}, 100);
							if(response.success){
								reload_table_tasks();
		          	        	setTimeout(function(){
		          	        		$('#modal_loading_body').hide();
		          	        		$('#modal_transmission').modal('hide');
		          	        /*		alert(response.newTask);*/
		          	        		if(response.newTask > 0)
		    			        		getFormTask(response.newTask,0);
		          	        	//	table_tasks.DataTable().ajax.reload();
					        	}, 500);
		          	    /*    	setTimeout(function(){
		          	        		if(response.newTask > 0)
		    			        		getFormTask(response.newTask,0);
		          	        	//	table_tasks.DataTable().ajax.reload();
					        	}, 50);*/
							}
	          	        }
         			});         			
         			return false;
 				}else{
 					click_rafraichir();
 				}
 			});
       }
   });
$('#btn-send').click(function(){
//	var data = CKEDITOR.instances.editor_tpl_mail.getData();
	CKEDITOR.instances.editor_tpl_mail.updateElement();
	var formData = $("#TASK_FORM").serializeArray();
	$('#modal_loading_body').show().html(loader_modal_html);
//	console.log(formData);
	$.ajax({			        
      type : "POST",
      dataType: 'json',
      data: formData,
      url: "/get_task_form/SendMail/0",
     	 success : function(response) {
     		$('#modal_loading_body').html(response.message);
     		if(response.success)
  	        	setTimeout(function(){
  	        		$('#modal_loading_body').hide();
  	        		$('#modal_transmission').modal('hide');
	        	}, 1000);
	     },
	     error : function(){
	        		
	        	}
      
	});
});
$('#table_taches').on('click', ' tbody td .row-details', function () {
	
    var nTr = $(this).parents('tr')[0];
    if (oTable.fnIsOpen(nTr)) {

        /* This row is already open - close it */
        $(this).addClass("row-details-close").removeClass("row-details-open");
        oTable.fnClose(nTr);
		
    } else {
        /* Open this row 
        var idFacture=this.id;*/
        //alert(this.id);
		getDevisTache(null,$(this).attr('dataid'));
        $(this).addClass("row-details-open").removeClass("row-details-close");
        oTable.fnOpen(nTr, fnFormatDetails(oTable, nTr), 'details details2');
    }
});
function getFormTask(id,type,info=0){
	$('#btn-save').show();
	$('#btn-send').hide();
	var $groupes = $('#modal_body');
	$('#modal_loading_body').hide();
	if(type==0)
			 type='Add';
	else if(type==1)
		 	type='Report';
	else if(type==2)
			 type='Transfert';
	else if(type==3)
			 type='AddRDV';
	else if(type==4){
		type='HistoriqueReport';
		$('#btn-save').hide();
	}else if(type==5){
		type='SendMail';
		$('#btn-save').hide();
		$('#btn-send').show();
	}else if(type==6){
		type='CRM';
		$groupes.html('');
		$('#modal_transmission').modal('show');
		$('#modal_loading_body').show().html(loader_modal_html);
	}
	$.ajax({
		        url: '/get_task_form/'+type+'/'+id+'/'+info,
		        success: function(response) {
		        	$groupes.html(response);
		        	$('#modal_loading_body').hide();
		        	$('#modal_transmission').modal('show');
		        	//getContacts($( "#FILTER_CLIENT2" ).value);
		        	$("#FILTER_CLIENT2").select2({
		        		language: "fr",
		        	    placeholder: "--- Choisissez un client ---",
		        	    minimumInputLength: 1,
		        	    ajax: { // instead of writing the function to execute the request we use Select2's convenient helper
		        	        url: "/get_customers_filtre",
		        	        dataType: 'json',
		        	        data: function (term, page) {
		        	            return {
		        	                q: term, // search term
		        	                page_limit: 10
		        	            };
		        	        },
		        	        results: function (data, page) { // parse the results into the format expected by Select2.
		        	            // since we are using custom formatting functions we do not need to alter remote JSON data
		        	            return {
		        	                results: data.results,
		        	                pagination: {
		        	                    more: (page) < data.total_count
		        	                }
		        	            };
		        	        }
		        	    },
		        	    initSelection: function (element, callback) {
		        	    	
		        	    },
			        });
		        }
		    });

}


var actionsDevisCounter = 0;
window.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'callParentFunction') {
        if (event.data.functionName === 'getFormTask') {


			if (actionsDevisCounter === 0) {
                // ACTIONS_DEVIS(event.data.idDevis, event.data.numero, event.data.variante, event.data.typeAction);
				getFormTask(event.data.id, event.data.param);
                actionsDevisCounter++;

                // Reset the counter to 0 after one second
                setTimeout(() => {
                    actionsDevisCounter = 0;
                    //console.log('ACTIONS_DEVIS counter reset to 0.');
                }, 1000);
            } else {
                //console.log('ACTIONS_DEVIS already executed once. Ignoring additional calls.');
            }
        }

        if (event.data.functionName === 'ACTIONS_DEVIS') {
            if (actionsDevisCounter === 0) {
                // console.log('ACTIONS_DEVIS called with data:', event.data);
                ACTIONS_DEVIS(event.data.idDevis, event.data.numero, event.data.variante, event.data.typeAction);
                actionsDevisCounter++;

                // Reset the counter to 0 after one second
                setTimeout(() => {
                    actionsDevisCounter = 0;
                 //   console.log('ACTIONS_DEVIS counter reset to 0.');
                }, 1000);
            } else {
               // console.log('ACTIONS_DEVIS already executed once. Ignoring additional calls.');
            }
        }
    }
}, false);



function closeTask(elem,id){
	// $(elem).html("<i class='fa fa-spinner fa-spin'></i>");
	var TableauIdProcess = new Array();
	var j = 0;
	if(id>0){
		TableauIdProcess[0]=id;
		msg = "Voulez-vous terminer cette tache ?";
	}else{	
		msg = "Voulez-vous terminer l'ensemble des taches sélectionnées ?";
		
		table_tasks.$('input[class="checkboxes"]').each(function(){
		var checked = jQuery(this).is(":checked");
		if(checked){
			TableauIdProcess[j] = jQuery(this).val();
			j++;
		}
		});
		
	}

	console.log(
		document.getElementById('FILTER_CLIENT3').value
	);

	var client3 = document.getElementById('FILTER_CLIENT3').value;
	var client3_id = document.getElementById('FILTER_CLIENT3').getAttribute("data-id");;
	var contact2 = document.getElementById('SELECT_CONTACT2').innerHTML;
	var phone4 = document.getElementById('Phone').value;
	var action = document.getElementById('Action').innerHTML;
	var statut = document.getElementById('Statut').innerHTML;
	var type = document.getElementById('Type').innerHTML;
	var sujet = document.getElementById('Sujet').innerHTML;
	
	console.log(client3,phone4,client3_id);

	console.log('contact2',contact2 ? "true": 'false');

	if(!contact2){
		setTimeout(() => {
	 		contact2 = document.getElementById('SELECT_CONTACT2').innerHTML;
			document.getElementById('ajax_contact').innerHTML = contact2;
		}, 2000);
	}
	
	msg += '<br><br><br><input class="form-control" id="Commentaire" type="text" placeholder="Commentaire" />';
	if(id>0)
		msg += `<br>
		<div class="md-checkbox md-checkbox-inline has-success">
		<input type="checkbox" id="same_customer" class="md-check">
		<label for="same_customer" ><span class="inc"></span>
		<span class="check"></span>
		<span class="box" id="create_new_task_same_customer" data-iiid="${id}"></span>
		Créer une nouvelle tâche pour le même client
		</label>
	 </div>
	 <div id='myform_same_customer' style="display: none;">
		<span class='text-danger d-none'>En cours de développement</span>
		<div class="col-md-12" >
		   <div class="form-group form-md-line-input has-info form-md-floating-label  col-md-6">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-unlink"></i>
				 </span>
				 <select  class="form-control edited" id="ajax_action" >
					${action}
				 </select>
				 <label for="form_control_1">Action</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label  col-md-6">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-stumbleupon-circle"></i>
				 </span>
				 <select  class="form-control edited" id="ajax_statut">
					${statut}
				 </select>
				 <label for="form_control_1">Statut</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label  col-md-6">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-spotify"></i>
				 </span>
				 <select  class="form-control edited" id="ajax_type">
					${type}
				 </select>
				 <label for="form_control_1">Type</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label  col-md-6">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-stack-exchange"></i>
				 </span>
				 <select class="form-control edited" id="ajax_source" >
					<option value=""></option>
					<option value="Appel client">Appel client</option>
					<option value="Appel vers client">Appel vers le client</option>
					<option value="Manuel">Manuel</option>
					<option value="Auto" selected="">Auto</option>
					<option value="RDV">RDV</option>
					<option value="Opération marketing">Opération marketing</option>
				 </select>
				 <label for="form_control_1">Source</label>
			  </div>
		   </div>
		</div>
		<div class="col-md-12">
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-6" style="display: inline-flex;">
			  <div id="div-expert" class="input-group left-addon col-md-5" style="display: none;">
				 <span class="input-group-addon"> <i class="fa fa-user-secret"></i>
				 </span>
				 <select id="Expert-transfert" class="form-control edited" name="ExpertCode">
				 </select>
				 <label for="form_control_1">Expert</label>
			  </div>
			  <div class="input-group left-addon pull-right" style="width: 100%;margin-left: 15px;">
				 <span class="input-group-addon"> <i class="fa fa-book"></i>
				 </span>
				 <select  class="form-control edited" id="ajax_sujet">
				 	${sujet}
				 </select>
				 <label for="form_control_1">Sujet</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-6">
			  <div class="input-group input-medium " style="width: 100%!important;border-bottom: 2px #31708f solid;border-bottom-right-radius: 5px;" data-date="" data-date-start-date="+0d" data-date-format="dd-mm-yyyy" data-date-viewmode="years">
				 <input type="date" class="form-control" id="ajax_date" autocomplete="off" value="${new Date().toISOString().split('T')[0]}">
			  </div>
		   </div>
		</div>
		<div class="col-md-12">
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-12">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-pencil"></i>
				 </span>
				 <textarea name="Descriptif" id="ajax_descriptif" onkeyup="auto_grow(this)" style="max-height: 400px" class="form-control " rows="1"></textarea>
				 <label for="form_control_1">Descriptif</label>
			  </div>
		   </div>
		   <!--	<div class="form-group form-md-line-input has-info form-md-floating-label col-md-3">
			  <div class="input-group left-addon">
			  <span class="input-group-addon"> <i class="fa fa-comment"></i>
			  </span>
			  <textarea name="Commentaire" onkeyup="auto_grow(this)" class="form-control " rows="1"></textarea>
			  <label for="form_control_1">Commentaire</label>
			  </div> 
			  </div>-->
		</div>
		<div class="col-md-12">
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-6">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-building"></i>
				 </span><input name="" type="text" class="form-control edited" data-id="${client3_id}" id="ajax_client" value="${client3}">
				 <label for="form_control_1">Client</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-6 gtask">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-user"></i>
				 </span> 
				 <select name="Contact" id="ajax_contact" class="form-control input-sm edited" style="padding: 0px">
					${contact2}
				 </select>
				 <label for="form_control_1">Contact</label>
			  </div>
		   </div>
		   <div class="form-group form-md-line-input has-info form-md-floating-label col-md-12 gtask">
			  <div class="input-group left-addon">
				 <span class="input-group-addon"> <i class="fa fa-phone"></i>
				 </span> <input name="Phone" type="text" class="form-control input-sm edited" id="ajax_phone" value="${phone4}"> <label for="form_control_1">Téléphone.</label>
			  </div>
		   </div>
		   <div>
		   </div>
		   <div class="col-md-12" style="display: flex; justify-content: end;margin-top: 30px;">
		   <button type="button" class="btn btn-primary" id="ajax_confirm">Créer la tache pour le client</button>  
		   </div>
		</div>
	 </div>
	 <script>
		$(document).ready(function () {
			$("#same_customer").on("click", function () {
				var isChecked = $(this).prop("checked");
				
				if (isChecked) {
					$("#myform_same_customer").show();
				} else {
					$("#myform_same_customer").hide();
				}
			});

			$("#ajax_confirm").on("click", function() {
				// var task_id = $('#create_new_task_same_customer').data('iiid');
				// console.log("task_id")
				// $('[id^="ajax_"]').each(function() {
				// 	// Extract and display values
				// 	console.log($(this).attr('id') + ': ' + $(this).val());
				// });


	  			if ($('#same_customer').prop('checked')) {

					var action = $('#ajax_action').val();
					var statut = $('#ajax_statut').val();
					var type = $('#ajax_type').val();
					var source = $('#ajax_source').val();
					var sujet = $('#ajax_sujet').val();
					var date_debut = $('#ajax_date').val();
					var descriptif = $('#ajax_descriptif').val();
					var client = $('#ajax_client').data('id');
					var contact = $('#ajax_contact').val();
					var phone = $('#ajax_phone').val();

					var formData = {action,
						statut,
						type,
						source,
						sujet,
						date_debut,
						descriptif,
						client,
						contact,
						phone
					};

					console.log(formData)
					$('#ajax_confirm').html('loading ...');
					$('#ajax_confirm').prop('disabled', true);

					var modalBody = document.getElementById('ajax_confirm').closest('.modal-body');

					console.log(modalBody)

					// Get the sibling modal-footer button
					var footerBtn = modalBody.nextElementSibling.querySelector('.btn-primary');
			
					// Now you can work with footerBtn
					console.log('Footer Button:', footerBtn);
					
					$.ajax({
						type: "POST",
						url: "https://task.havetdigital.fr/tasks/create-task.php", 
						data: formData,
						success: function (data) {
							// Handle success response
							$('#ajax_confirm').removeClass('btn-primary');
							$('#ajax_confirm').addClass('btn-srch11');
							$('#ajax_confirm').html('Tache bien creer <i class="fa fa-check"></i>');
							console.log(data);
							alert('Tâche bien créée');
							footerBtn.click();
							// location.reload();
							$('#terminer_la_tache').html('Terminé <i class="fa fa-check"></i>')
							document.getElementById('myIframe').src = 'https://task.havetdigital.fr/tasks'
						},
						error: function (error) {
							// Handle error response
							console.error("Error:", error);
						}
					}); 
				}
			});
		});
	 </script>
		`;
	if(TableauIdProcess.length<1){
		bootbox.dialog({
	                title: "<i class='fa fa-warning'></i> Avertissement",
	                message: 'Attention aucune ligne n\'est sélectionnée',
	                buttons: {CANCEL: {label: "<i class='fa fa-times'></i> Ok"}}
	            });
		$(elem).html("<i class='fa fa-check'></i> Terminer");
	}else{
		bootbox.confirm(msg, function(result) {
			if(result==true){
				var comment = $('#Commentaire').val();
				var sameCustomer = $('#same_customer').is(":checked");
				$.ajax({
			        url: "/get_task_form/CloseTask/"+id,
			        type : "POST",
			      	dataType: 'json',
			      	data: {selection:TableauIdProcess,commentaire:comment,sameCustomer:sameCustomer},
			        success : function(response) {
			        	if(response.info)
			        		getFormTask(0,0,response.info);
			        	setTimeout(function(){
			        		reload_table_tasks();
			        	}, 10);
			        	
			        	if(id==0)//TableauIdProcess.length>1)
			        		$(elem).html("<i class='fa fa-check'></i> Terminer");
			    //    	table_tasks.DataTable().ajax.reload();
			        }
				});
			}else if(id==0){
				$(elem).html("<i class='fa fa-check'></i> Terminer");
			}else{
				// $(elem).html("<i class='fa fa-check'></i>");
			}
		});
	}
}
function sendTaskComment(idTask,idCustomer=0){
//	$('#comments_history').html(loader_block);
	var msg = $('#message').val();
	if(msg=='' || msg == undefined)
		msg = $('#fs_message').val();
//	alert(msg);
	var span = "<span class='badge badge-primary span_loader' style='margin-top: 20px;'><i class='fa fa-spinner fa-spin'></i> Ajout du commentaire encours</span>";
//	$("#scroller").animate({ scrollTop: $('#scroller').prop("scrollHeight")}, 10);
	if(msg!=''){
		msg = msg.replace(/\r?\n/g,'<br/>');
		$('#comment_loader,#fs_comment_loader').html('<i class="fa fa-spinner fa-spin"></i>');
		$("#scroller,#clScroller").animate({scrollTop: 0}, 10);
		$('#chats_body,#cl_chats_body').prepend(span);
		$.ajax({
				type : "POST",
				data:  {'COMMENT':msg},
				url : '/get_task_form/manageComment/'+idTask+'/'+idCustomer,
				 success : function(data){
					 $('.span_loader').html('');
					// $("#scroller").animate({ scrollTop: $('#scroller').prop("scrollHeight")}, 1);
					 setTimeout(function(){
						 $('#chats_body,#cl_chats_body').prepend(data);
						 $('#message,#fs_message').val('');
						 $('#comment_loader,#fs_comment_loader').html('');
						// 	$(".scroller").animate({ scrollTop: $('.scroller').prop("scrollHeight")}, 1000);
			        	}, 10);
				/*	 var wtf    = $('.scroller');
					  var height = wtf[0].scrollHeight;
					  wtf.scrollTop(height);*/
				 }
			});
	}else{
		$('#comment_loader,#fs_comment_loader').html('<i class="badge badge-danger fa fa-times"></i>');
		$('#chats_body,#cl_chats_body').prepend("<span class='badge badge-danger span_loader'><i class='fa fa-times'></i> Champs obligatoire</span> ");
	}
}
function deleteComment(id){
	$.ajax({
		url : '/get_task_form/deleteComment/'+id,
		dataType: 'json',
		success : function(data){
			 if(data.success){
				 $('#modal_transmission').modal('hide');
				 $('#cl_chats_body').html('<center style="margin-top: 30px;"><span class="badge badge-primary"><i class="fa fa-spinner fa-spin"></i> Veuillez actualiser toute la page<span></center>');
			 }
		}
	});
}
function reload_table_tasks(){//id='',startDate='',endDate=''){
	table_tasks.DataTable().ajax.reload();
}

function getContacts(idCustomer,select,idcontact=0,idfrs=0){
//	var select = $('#SELECT_CONTACT,#SELECT_CONTACT2');
//	var select_renvoi = $('#SELECT_CONTACT_RENVOI');		
	$.ajax({
        url: '/get_contacts/'+idCustomer+'/'+idfrs,
        dataType: 'json',
        success: function(json) {
        	select.empty();
        	select.html('<option  value="0">-- Veuillez sélectionner un contact --</option>');
            $.each(json, function(index, value) {
            	var selected='';
            	if('"'+idcontact+'"'==index){
            		selected='selected="selected"';
				}
            	if(value !== 'Autre')
            		select.append('<option '+selected+' value='+ index +'>'+ value +'</option>');
            });
        }
    }).done(function( data ) {
    	
	});
}
getRepresentativesList($('#SELECT_REPRESENTATIVE'));
function getRepresentativesList(select,codeCommercial=0,filtre=0){
//	var select = $('#SELECT_REPRESENTATIVE');
	$.ajax({
        url: '/get_representatives',
        dataType: 'json',
        success: function(json) {
        	select.empty();
        	select.html('<option  value="">-- Commercial --</option>');
            $.each(json, function(index, value) {
            	var selected='';
            	if('"'+codeCommercial+'"'==index){
            		selected='selected="selected"';
				}
            	if(value.length>3){
            /*		if(filtre>0)
            			select.append('<ul><li data-jstree="{'+'id'+' : '+ index +'}">'+ value.slice(0, value.indexOf(" ")) +'</li></ul>');
            		else*/
            			select.append('<option '+selected+' value='+ index +'>'+ value.slice(0, value.indexOf(" ")) +'</option>');
            	}
            });
           
        }
    });
}
function getDevisTache(idTache,idDevis){
	$('.table_devis').html('');
	 $.ajax({
	        url: '/get_task_form/DetailDevis/'+idDevis,
	        success: function(data) {
	        	$('#table_devis_'+idDevis).html(data);
	        }
	    });
}
function fnFormatDetails(oTable, nTr) {
   var aData = oTable.fnGetData(nTr);
   var sOut = '<div id="table_devis_' + aData[1] + '" class="table_devis"></div>';
   return sOut;
}



function ACTIONS_DEVIS(idDevis,numero,variante,type){
	if(idDevis>0){
	var param=0;
	var msg="Voulez vous vraiment faire cette action sur le devis n° ";
	var htmlMessageAction='<div class="row"><div class="col-md-12"></div></div>';
	if(type=='VALIDATION'){
		var msg="Voulez vous vraiment renvoyer le client pour le devis n° ";
		param=1;
	}else if(type=='REFUS'){
		var msg="Voulez vous vraiment refuser le devis n° ";

		var htmlniveauRefus='<div class="row"><div class="col-md-12"><div class="form-group"><label>Niveau de refus</label><select id="SELECT_TYPE_REFUS" class="form-control"></select></div></div></div>';
		var jsScriptForLoadingTypeRefus='<script type="text/javascript">getNiveauRefusDevis();<\/script>';
		
		htmlMessageAction=htmlniveauRefus+jsScriptForLoadingTypeRefus+'<div class="row">' +
        '<div class="col-md-12"> ' +
        '<div class="alert alert-info">Veuillez expliquer la ou les raisons de refus du devis</div>'+                       
        '<ul class="media-list">'+
				'<li class="media">'+
					'<div class="media-body">'+
						'<textarea id="CONFIRM_COMMENT" placeholder="Ajouter un commentaire" rows="4"'+
								'class="form-control todo-taskbody-taskdesc"></textarea>'+
					'</div></li></ul></div></div>';
	}else if(type=='ANNULATION'){
		var msg="Voulez vous vraiment annuler le devis n° ";
		htmlMessageAction='<div class="row">  ' +
        '<div class="col-md-12"> ' +
        '<div class="alert alert-info">Veuillez expliquer la ou les raisons d\'annulation du devis</div>'+                       
        '<ul class="media-list">'+
				'<li class="media">'+
					'<div class="media-body">'+
						'<textarea id="CONFIRM_COMMENT" placeholder="Ajouter un commentaire" rows="4"'+
								'class="form-control todo-taskbody-taskdesc"></textarea>'+
					'</div></li></ul></div></div>';
	}

	bootbox.dialog({
        title: msg+numero+"/"+variante+" ?",
        message:htmlMessageAction,
        buttons: {
        	CONFIRM: {
                label: "<i class='fa fa-check'></i> Confirmer",
                className: "btn-success",
                callback: function () {

                	var confirm_comment ='';
                	if(type=='ACCEPTATION' || type=='REFUS' || type=='ANNULATION'){                       	
                    	confirm_comment = $('#CONFIRM_COMMENT').val();
                	}

                	var select_type_refus='';
                	if(type=='REFUS'){                       	
                		select_type_refus = $('#SELECT_TYPE_REFUS').val();
                	}
               	
                	$('#modal_loading_body2').html(loader_modal_html);
        			$('#modal_loading').modal('show');
        			$.ajax({
        				type : "POST",
        		        dataType:'json',
        		        data:  {TYPE_ACTION:type,ID_DEVIS:idDevis,PARAM:param,COMMENT_ACTION:confirm_comment,TYPE_REFUS:select_type_refus},
        				url : "/manage_actions_devis",
        				success : function(data){
        					if(data.success){
        						$('#modal_loading_body2').html('');
        						$('#modal_loading').modal('hide');
        						toastr.success('Action effectuée avec succès', 'Succès');
        						getDevisTache(null,idDevis);
        					}else {
        						toastr.error(data.message,'Erreur');
        						$('#modal_loading_body2').html('');
        						$('#modal_loading').modal('hide');
        						
        					}
        				}
        			});
                    
                }
            },
            CANCEL: {
                label: "<i class='fa fa-times'></i> Annuler"
            }
        }
    });


	}
		
}
function getNiveauRefusDevis(){
	var select = $('#SELECT_TYPE_REFUS');
	$.ajax({
        url: '/get_type_refus_devis',
        dataType: 'json',
        success: function(json) {
        	select.empty();
            $.each(json, function(index, value) {
            	var selected='';
            	select.append('<option '+selected+' value='+ index +'>'+ value +'</option>');
            });
        }
    }).done(function( data ) {
    	
	});
}
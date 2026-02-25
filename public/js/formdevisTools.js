function START_ACTIONS_DEVIS(type, idDevis) {
	if (idDevis > 0) {
		var htmlMessageAction = '<div class="row"><div class="col-md-12"></div></div>';
		var msg = "Voulez vous vraiment faire cette action ?";
		if (type == 'VALIDATION') {
			var msg = "Voulez vous vraiment valider et transmettre le devis au client?";
		} else if (type == 'ACCEPTATION') {
			var jsScriptForLoadingQtesVars = '<script type="text/javascript">getQtesVariantes(' + idDevis + ');<\/script>';
			var msg = "Voulez vous vraiment accepter le devis ?";
			htmlMessageAction = '<div class="row">  ' +
				'<div class="col-md-12"> ' +
				'<div class="alert alert-info"><p><strong><i class="fa fa-info-circle"></i> En confirmant le devis vous allez le transformer en commande.</strong></p><p>Vous pouvez ajouter des commentaires pour l\'acceptation de ce devis.</p></div>' +
				jsScriptForLoadingQtesVars + '<div class="row"><div class="col-md-12" id="BLOCK_VARIANTES"></div></div>' +
				'<ul class="media-list">' +
				'<li class="media">' +
				'<div class="media-body">' +
				'<textarea id="CONFIRM_COMMENT" placeholder="Ajouter un commentaire" rows="4"' +
				'class="form-control todo-taskbody-taskdesc"></textarea>' +
				'</div></li></ul></div></div>';

		} else if (type == 'REFUS') {
			var msg = "Voulez vous vraiment refuser le devis ?";

			var htmlniveauRefus = '<div class="row"><div class="col-md-12"><div class="form-group"><label>Niveau de refus</label><select id="SELECT_TYPE_REFUS" class="form-control"></select></div></div></div>';
			var jsScriptForLoadingTypeRefus = '<script type="text/javascript">getNiveauRefusDevis();<\/script>';

			htmlMessageAction = htmlniveauRefus + jsScriptForLoadingTypeRefus + '<div class="row">  ' +
				'<div class="col-md-12"> ' +
				'<div class="alert alert-info">Veuillez expliquer la ou les raisons de refus du devis</div>' +
				'<ul class="media-list">' +
				'<li class="media">' +
				'<div class="media-body">' +
				'<textarea id="CONFIRM_COMMENT" placeholder="Ajouter un commentaire" rows="4"' +
				'class="form-control todo-taskbody-taskdesc"></textarea>' +
				'</div></li></ul></div></div>';

		}

		bootbox.dialog({
			title: msg,
			message: htmlMessageAction,
			buttons: {
				CONFIRM: {
					label: "<i class='fa fa-check'></i> Confirmer",
					className: "btn-success btn-sm",
					callback: function () {

						var confirm_comment = '';
						if (type == 'ACCEPTATION' || type == 'REFUS') {
							confirm_comment = $('#CONFIRM_COMMENT').val();
						}

						var select_type_refus = '';
						if (type == 'REFUS') {
							select_type_refus = $('#SELECT_TYPE_REFUS').val();
						}

						//Récupérer id du quantité sélectionnee
						var idSelectedQte = 0;//la quantité par défaut du devis
						if (type == 'ACCEPTATION') {
							idSelectedQte = $('input[type=radio][name=RADIO_QTE_VAR]:checked').val();
						}

						Metronic.setAssetsPath("/ressources_myhd/assets/");
						Metronic.blockUI({
							message: 'Action en cours. Veuillez patienter...',
							boxed: true
						});
						console.log('eeeeee');
						$.ajax({
							type: "POST",
							dataType: 'json',
							data: { TYPE_ACTION: type, ID_DEVIS: idDevis, COMMENT_ACTION: confirm_comment, TYPE_REFUS: select_type_refus, RENVOI_AU_CONTACT: $("#SELECT_CONTACT_RENVOI").val(), ID_SELECTED_QTE_VAR: idSelectedQte },
							url: "/manage_actions_devis",
							success: function (data) {
								//console.log('taha here success');
								//console.log(data);
								// if (type == 'VALIDATION' || type == 'ACCEPTATION') {
								// 	$('#BTN_SAVE').click();//Forcer le suavegard du formulaire devis
								// }
								if (data.success == true) {

									location.reload();
									toastr.success('Action effectuée avec succès', 'Succès');
								} else {
									var message = data.message;
									toastr.error(message, 'Erreur');
								}
							},
							error: function (xhr, status, error) {
								//console.log('taha here error');

								console.log(xhr.responseText);
								console.log({ xhr, status, error });
								console.log('Une erreur est survenue lors de la requête AJAX : ' + error, 'Erreur AJAX');
								Metronic.unblockUI();
							}
						}).done(function (data) {
							Metronic.unblockUI();
						});

					}
				},
				CANCEL: {
					label: "<i class='fa fa-times'></i> Annuler",
					className: "btn-danger btn-sm",
				}
			}
		});
	}
}
function getQtesVariantes(id) {
	$('#BLOCK_VARIANTES').html('<i class="fa fa-spinner fa-spin"></i>');
	$.ajax({
		url: "/get_qtes_vars_for_accept/" + id,
		success: function (data) {
			$('#BLOCK_VARIANTES').html(data);
		}
	});
}

function getNiveauRefusDevis() {
	var select = $('#SELECT_TYPE_REFUS');
	$.ajax({
		url: '/get_type_refus_devis',
		dataType: 'json',
		success: function (json) {
			select.empty();
			$.each(json, function (index, value) {
				var selected = '';
				select.append('<option ' + selected + ' value=' + index + '>' + value + '</option>');
			});
		}
	}).done(function (data) {

	});
}
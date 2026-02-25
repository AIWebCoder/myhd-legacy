//Chargement valeur par défault
InitValues(1);

function InitValues(idCat){
	var larg=lang=gInter=gExter=nbEx=nbPages=0;
	var unit = 'cm';	
	unit=$('input[type=radio][name=RADIO_MESURE]:checked').val();

	if(idCat==1){
		larg=(unit=='cm')?5.40:(convertTo(5.40,'cm','mc'));
		lang=(unit=='cm')?8.50:(convertTo(8.50,'cm','mc'));
		gInter=135;
		gExter=0;
		nbEx=100;
		nbPages=0;
		
	}
	if(idCat==2){
		larg=(unit=='cm')?21.00:(convertTo(21.00,'cm','mc'));
		lang=(unit=='cm')?29.70:(convertTo(29.70,'cm','mc'));
		gInter=135;
		gExter=0;
		nbEx=100;
		nbPages=0;
	}
	if(idCat==3){
		larg=(unit=='cm')?21.00:(convertTo(21.00,'cm','mc'));
		lang=(unit=='cm')?29.70:(convertTo(29.70,'cm','mc'));
		gInter=0;
		gExter=350;
		nbEx=100;
		nbPages=0;
	}
	if(idCat==4){
		larg=(unit=='cm')?21.00:(convertTo(21.00,'cm','mc'));
		lang=(unit=='cm')?29.70:(convertTo(29.70,'cm','mc'));
		gInter=135;
		gExter=350;
		nbEx=100;
		nbPages=100;
	}
	
	$('#INPUT_LARGEUR').val(larg);
	//$('#HIDDEN_INPUT_LARGEUR').val(larg);
	//INPUT_LONGUEUR
	$('#INPUT_LONGUEUR').val(lang);
	//$('#HIDDEN_INPUT_LONGUEUR').val(lang);
	//INPUT_G_INTERIEUR
	$('#INPUT_G_INTERIEUR').val(gInter);
	//INPUT_G_EXTERIEUR
	$('#INPUT_G_EXTERIEUR').val(gExter);
	//INPUT_NB_EX
	$('#INPUT_NB_EX').val(nbEx);
	//INPUT_NB_PAGES
	$('#INPUT_NB_PAGES').val(nbPages);
}

$( "#SELECT_CATEGORIES" ).change(function() {
	  var idCat = $(this).val();
	  
	  if(idCat==3){
		  $('#BLOCK_INFOS_COUVERTURE').hide();
		  
		  $('#COL_G_INTERIEUR').hide();		  
		  $('#COL_NB_PAGES').hide();
		  $('#COL_G_EXTERIEUR').show();
	  }else if(idCat==4){
		  $('#BLOCK_INFOS_COUVERTURE').show();
		 
		  $('#COL_G_INTERIEUR').show();
		  $('#COL_G_EXTERIEUR').show();
		  $('#COL_NB_PAGES').show();
	  }else {
		  $('#BLOCK_INFOS_COUVERTURE').hide();
		  
		  $('#COL_G_INTERIEUR').show();
		  $('#COL_G_EXTERIEUR').hide();
		  $('#COL_NB_PAGES').hide();
	  }
	  
	  InitValues(idCat);
	  
});
function convertTo(v,unit,unitToConvert){
	var r=0;
	if(unit=='cm' && unitToConvert=='mc'){
		r=v/100;
	}
	if(unit=='mc' && unitToConvert=='cm'){
		r=v*100;
	}
	//return r.toFixed(3);
	return r;
}

$('input[type=radio][name=RADIO_MESURE]').change(function() {
	var idCat=$('#SELECT_CATEGORIES option:selected').val();
	//var unit=this.value;
	//alert(idCat);
	changeValues(idCat);
});

$('input[type=radio][name=RADIO_COUVERTURE]').change(function() {
	var v=this.value;
	majGExterieur(v);
});

function majGExterieur(v){
	if(v=='sc'){
		$('#COL_G_EXTERIEUR').hide();
	}else if(v=='ac'){
		$('#COL_G_EXTERIEUR').show();
	}
}

function changeValues(idCat){
	//var larg=lang=gInter=gExter=nbEx=nbPages=0;
	
	var larg=$('#INPUT_LARGEUR').val();
	var lang=$('#INPUT_LONGUEUR').val();
	
	//var hiddenLarg=$('#HIDDEN_INPUT_LARGEUR').val();
	//var hiddenLang=$('#HIDDEN_INPUT_LONGUEUR').val();
	
	
	var gInter=$('#INPUT_G_INTERIEUR').val();
	var gExter=$('#INPUT_G_EXTERIEUR').val();
	var nbEx=$('#INPUT_NB_EX').val();
	var nbPages=$('#INPUT_NB_PAGES').val();
	
	var unit = 'cm';	
	unit=$('input[type=radio][name=RADIO_MESURE]:checked').val();
	
	//alert(unit);
	if(!isNaN(larg)){
		larg=(unit=='cm')?convertTo(larg,'mc','cm'):(convertTo(larg,'cm','mc'));
		//alert('LARG = '+larg);
	}
	if(!isNaN(lang)){
		lang=(unit=='cm')?convertTo(lang,'mc','cm'):(convertTo(lang,'cm','mc'));
	}
	
	$('#INPUT_LARGEUR').val(larg.toFixed(2));
	//$('#HIDDEN_INPUT_LARGEUR').val(larg);
	//INPUT_LONGUEUR
	$('#INPUT_LONGUEUR').val(lang.toFixed(2));
	//$('#HIDDEN_INPUT_LONGUEUR').val(lang);
	//INPUT_G_INTERIEUR
	$('#INPUT_G_INTERIEUR').val(gInter);
	//INPUT_G_EXTERIEUR
	$('#INPUT_G_EXTERIEUR').val(gExter);
	//INPUT_NB_EX
	$('#INPUT_NB_EX').val(nbEx);
	//INPUT_NB_PAGES
	$('#INPUT_NB_PAGES').val(nbPages);
}


function calculate(){
	
	$('#poidsTotalUnite,#poidsTotalQte').html("<i class='fa fa-spinner fa-spin'></i>");

	block_id='content_modal_iweight_by_hd';
	Metronic.setAssetsPath("/ressources_myhd/assets/");
	Metronic.blockUI({
					target: '#'+block_id,
					message: 'Calcule encours ...',
					boxed: true
	});
	var largeur=$('#INPUT_LARGEUR').val();
	var langueur=$('#INPUT_LONGUEUR').val();
	var gInter=$('#INPUT_G_INTERIEUR').val();
	var gExter=$('#INPUT_G_EXTERIEUR').val();
	var nbEx=$('#INPUT_NB_EX').val();
	var nbrpage=$('#INPUT_NB_PAGES').val();
	
	var idCat=$('#SELECT_CATEGORIES option:selected').val();

    uniteval = $('input[type=radio][name=RADIO_MESURE]:checked').val();
    couverval = $('input[type=radio][name=RADIO_COUVERTURE]:checked').val();
    
    
      grammage=gInter;
	  couverture=gExter;
	  quantite=nbEx;
    
    if (idCat == 4) {
    	
      
  	  
      if (uniteval == 'cm') {
    	  
        if (couverval == 'sc') {	
          poidUnite = largeur * langueur * (grammage / 10000) * (nbrpage / 2);
          poidTotal = largeur * langueur * (grammage / 10000) * (nbrpage / 2) * quantite;
        }
        else {
          poidUnite = largeur * langueur * (grammage / 10000) * (nbrpage / 2) + (largeur * langueur * (couverture / 10000) * 2);
          poidTotal = largeur * langueur * (grammage / 10000) * (nbrpage / 2) * quantite + (largeur * langueur * ((couverture / 10000) * 2) * quantite);
        }

      }
      else {
        poidUnite = largeur * langueur * grammage * (nbrpage / 2) + ((largeur / 1000) * (langueur / 1000) * (couverture) * 2);
        poidTotal = largeur * langueur * grammage * (nbrpage / 2) * quantite + ((largeur / 1000) * (langueur / 1000) * ((couverture) * 2) * quantite);
      }

    } else if (idCat == 3) {
      if (uniteval == 'cm') {
        poidUnite = largeur * langueur * (couverture / 10000) * 2;
        poidTotal = largeur * langueur * ((couverture / 10000) * 2) * quantite;

      }
      else {
        poidUnite = (largeur / 1000) * (langueur / 1000) * (couverture) * 2;
        poidTotal = (largeur / 1000) * (langueur / 1000) * ((couverture) * 2) * quantite;
      }

    }

    else {
      if (uniteval == 'cm') {
        poidUnite = largeur * langueur * (grammage / 10000);
        poidTotal = largeur * langueur * (grammage / 10000) * quantite
      }
      else {
        poidUnite = largeur * langueur * grammage;
        poidTotal = largeur * langueur * grammage * quantite
      }
    }


    poidsTotalUnite = poidUnite.toFixed(2);
    tot = poidTotal / 1000;
    poidsTotalQte = tot.toFixed(2);

	Metronic.unblockUI('#'+block_id);
	
	//Résultat
	$('#poidsTotalUnite').html(poidsTotalUnite+' g');
	$('#poidsTotalQte').html(poidsTotalQte+' kg');
	$('#BLOCK_RESULTAT_CALCULE').show();
}

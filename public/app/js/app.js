/* MyHd App */
var MyHdApp = angular.module("MyHdApp", [
    "ngRoute",
    "oc.lazyLoad",
]);

/* Configure ocLazyLoader(refer: https://github.com/ocombe/ocLazyLoad) */
MyHdApp.config(['$ocLazyLoadProvider', function($ocLazyLoadProvider) {
    $ocLazyLoadProvider.config({
        // global configs go here
    });
}]);

MyHdApp.config(['$locationProvider', function($locationProvider) {
	  $locationProvider.hashPrefix('');
}]);

MyHdApp.config(function($routeProvider) {
	$routeProvider
	.when('/',{
		templateUrl: "views/dashboard.html",            
        controller: "DashboardController",
	}).when('/fournisseurs',{
		templateUrl: "views/suppliers.html",            
        controller: "SuppliersController",
	}).when('/fournisseur/:id',{
		templateUrl: "views/form_fournisseur.html",            
        controller: "formSupplierController",
	});
});

MyHdApp.controller('DashboardController', function($scope) {
	$scope.versionAngular='1.7.2';
    $scope.listTechnologies=['Tableau de bord','PHP','Angular js','CRUD'];
});
MyHdApp.controller('SuppliersController', function($scope,$ocLazyLoad) {
	$("#form_search_suppliers").submit(function(event){
        $("#id_block_icone_search").html('<i class="fa fa-spinner fa-spin"></i>');			
		$('#form_search_suppliers').attr('action', "/ws_sourcedatatable_suppliers");	  								
			var formData = $(this).serializeArray();
			$.ajax({			        
	        type : "POST",
	        dataType: 'json',
	        data:  formData,
	        url: $(this).attr("action"),
	        success : function(response) {
	        		$("#id_block_icone_search").html('<i class="m-icon-swapright m-icon-white"></i>');
		        	if (response.aaData.length==0) {
		        		$('#table_suppliers').dataTable().fnClearTable();
		        		return 0;
		        	}  	    
	        		$('#table_suppliers').dataTable().fnClearTable();
					$("#table_suppliers").dataTable().fnAddData(response.aaData, true);
	   	     },
	   	     error : function(){
	   	    		$("#id_block_icone_search").html('<i class="m-icon-swapright m-icon-white"></i>');
	   	        		$('#table_suppliers').dataTable().fnClearTable();
	   	        	}
			});
			return false;
		});
});
MyHdApp.controller('formSupplierController', function($scope,$http,$routeParams) {
	
	$scope.idSupplier=$routeParams.id;
	$scope.textForm='Nouveau';
	
	$scope.supplierObj='';
	if($scope.idSupplier>0){
		$scope.textForm='Edition';
		$http({
			url:'/ws_get_single_supplier/'+$scope.idSupplier,
			params:$scope.idSupplier,
			method:'get',
		}).then(function(response){
			console.log(response.data[0].adressone);
			$scope.supplierObj=response.data[0];
		});
	}
	
	//JQUERY VALIDATION FORM
	  var form2 = $('#FORM_SUPPLIER');
	  var error2 = $('.alert-danger', form2);
	  var success2 = $('.alert-success', form2);
		
	  form2.validate({
	      errorElement: 'span', //default input error message container
	      errorClass: 'help-block help-block-error', // default input error message class
	      focusInvalid: false, // do not focus the last invalid input
	      ignore: "",  // validate all fields including form hidden input
	      messages: {
	      },
	      rules: {
	    	  SOCIAL_RAISON: {
	              required: true,
	          },
	          SIRET:{
	              required: true,
	          },
	          SIREN:{
	              required: true,
	          },
	          TVA:{
	              required: true,
	          },
	          FIRSTNAME:{
	              required: true,
	          },
	          LASTNAME:{
	              required: true,
	          },
	          EMAIL:{
	              required: true,
	          },
	          TEL:{
	              required: true,
	          },
	          ADRESS1:{
	              required: true,
	          },
	          CITY:{
	              required: true,
	          },
	          COUNTRY:{
	              required: true,
	          },
	          
	      },

	      invalidHandler: function (event, validator) { //display error alert on form submit              
	          success2.hide();
	          error2.show();
	          //Metronic.scrollTo(error2, -200);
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
	          //success1.show();
	          error2.hide();
	         $(form).attr('action', "/form_supplier_processing");
				$('#modal_loading_body').html(loader_modal_html);
				$('#modal_loading').modal('show');	
				var formData = $(form).serializeArray();
				$.ajax({			
			        url: $(form).attr("action"),          
			        type : "POST",
			        dataType:'json',
			        data:  formData,
			        success : function(data) {
			        	if(data.success==true){
	    	        		$('#modal_loading').modal('hide');
	    	        		$('#title_response_actions_message,#modal_title').html(data.title);
	    	        		$('#details_response_actions_message').html(data.message);
	    	        		$('#modal_response_actions').modal('show');
	    	        		$( "#btn_close_modal_response_actions").click(function() {
	    	        			window.location.href = "/fournisseur/"+data.id;
	    	  				});
	    	        		setTimeout(function(){ window.location.href = "/fournisseur/"+data.id; }, 2000);
			        	}
			         },
			        error:function(err){
			        	$('#modal_loading').modal('hide');
			        	$('#modal_note_bordered').removeClass('note-success');
			        	$('#modal_note_bordered').addClass('note-danger');
			        	$('#title_response_actions_message,#modal_title').html('<i class="fa fa-times"></i> Erreur');
		        		$('#details_response_actions_message').html("<p>Erreur d'enregistrement. Veuillez réessayer<p>");
		        		$('#modal_response_actions').modal('show');
		        		setTimeout(function(){ location.reload(); }, 3000);
				    }
					});     			
				return false;
	          
	      }
	  });
});
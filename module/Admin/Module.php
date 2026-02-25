<?php

namespace Admin;

use Zend\Mvc\ModuleRouteListener;
use Zend\Mvc\MvcEvent;
use Zend\Authentication\AuthenticationService;

class Module {
	public function onBootstrap(MvcEvent $event) {
		$eventManager = $event->getApplication ()->getEventManager ();
		$moduleRouteListener = new ModuleRouteListener ();
		$moduleRouteListener->attach ( $eventManager );
		// add function authPreDispatch before every action in every module
		$eventManager->attach ( MvcEvent::EVENT_DISPATCH, array (
				$this,
				'authPreDispatch' 
		), 1 );
		$eventManager->attach(MvcEvent::EVENT_DISPATCH_ERROR, function($e) {
			$result = $e->getResult();
			$result->setTerminal(TRUE);
		});

		$viewModel = $event->getApplication()->getMvcEvent()->getViewModel();
		$config = $event->getApplication()->getServiceManager()->get('Config');
		$viewModel->isPreProd = $config["module_config"]["is_preprod"];
	}
	/**
	 * redirect not autentificated user to login route
	 */
	public function authPreDispatch(MvcEvent $event) {
		$authenticationService = new AuthenticationService ();
		$authenticationService_u = new AuthenticationService ();
		// La liste des routes non sécurisé
		$routes_non_secured = array (
			"apitest",
			"forgot_password",
			"reset-password",
			"update_newpassword",
			"sourcedatatablesuppliers",
			"api_rest_get_suppliers",
			"show_pdf_devis",
			"exec_pdf_devis",
			"call_web_service_synchro_bat",
			"link",//les actions qui vienent du mail
			"header_pdf_devis",
			"footer_pdf_devis",
			//URL FLIPBOOK 
			//"files",
			"visualisation",
			//"source_datatable_files",
			//"get_plupload_files",
			//"upload_files_processing",
			//"delete_files_global",
			"contact",
			"form_contact_processing",
			//"get_form_send_newsletter",
			//"form_send_newsletter_processing",
			//"get_form_edit_file",
			//"form_edit_file_processing",
			// 
			"exec_pdf_ordre_fab",
			"show_pdf_ordre_fab",
			"newjobwebtoprint",
			//
			"pdf_orderfab",
			"get_app_configs",
			"get_json_quotes_jobs_from_preprod",
			"insert_json_quotes_jobs",
			"qs_get_answer",
			"qs_get_questions",
			"qz_satisfaction",
			"qz_get_infos_user",
			"qz_start_quiz",
			"run_script_auto_bat",
			"send_mail",
			"iwhd_rating_mobile_app",
			"send_mail_notifications_offres_prix_frs",
			"relance_Devis_DemandesPrix_Frs",
			"relance_jobs_frs_retard_livraison"
			,"api_jobs","api_quotes","api_my_jobs","api_my_jobs_encours","tache_dmd_prix","api_familles","service_login","api_my_commercial",
			"api_child","api_last_child","api_my_statistique_commande","get_global_config_for_produit","api_top_catgorie"
			,"api_last_vente","api_recommande_by_client","api_all_my_commandes","api_get_my_products","api_user_profil","api_get_promotions",
			"api_last_realisation","get_product_elements",
			"call_api_wc"
		);
		
		if (! in_array ( $event->getRouteMatch ()->getMatchedRouteName (), $routes_non_secured )) {
			
			$identity = $authenticationService->getIdentity ();
			// var_dump($event->getRouteMatch ());
			// var_dump($identity->getIdfkprofil()->getNameprofil());
			
			if ($identity) {
				$authenticationService_u = $event->getApplication ()->getServiceManager ()->get ( 'Zend\Authentication\AuthenticationService' );
				$loggedUser = $authenticationService_u->getIdentity ();
				// publish identity to viewmodel for use in layout
				$event->getViewModel ()->setVariable ( 'loggedUser', $loggedUser );
				$event->getViewModel ()->setVariable ( 'identity', $identity );
				// get username from MyAuthStorage to publish to viewmodel
				$event->getViewModel ()->setVariable ( 'username', $event->getApplication ()->getServiceManager ()->get ( 'Admin\Model\MyAuthStorage' )->read () );
			}
			
			// redirect if not logged in and not in route 'login'
			if (! $identity && $event->getRouteMatch ()->getMatchedRouteName () != "login" && $event->getRouteMatch ()->getMatchedRouteName () != "auto_login") {
				$url = $event->getRouter ()->assemble ( array (), array (
						'name' => 'login' 
				) );
				
				$response = $event->getResponse ();
				$response->getHeaders ()->addHeaderLine ( 'Location', $url );
				$response->setStatusCode ( 302 );
				$response->sendHeaders ();
				exit ();
			}
		}
	}
	public function getConfig() {
		return include __DIR__ . '/config/module.config.php';
	}
	public function getAutoloaderConfig() {
		return array (
			'Zend\Loader\StandardAutoloader' => array (
				'namespaces' => array (
					__NAMESPACE__ => __DIR__ . '/src/' . __NAMESPACE__,
					'Lib' => __DIR__ . '/../../vendor/Lib' 
				) 
			) 
		);
	}
	public function getServiceConfig() {
		return array (
			"factories" => array (
				"Admin\Model\MyAuthStorage" => function ($serviceManager) {
					return new \Admin\Model\MyAuthStorage ( "myauthstorage" );
				},
				'Zend\Authentication\AuthenticationService' => function ($serviceManager) {
					// If you are using DoctrineORMModule:
					return $serviceManager->get ( 'doctrine.authenticationservice.orm_default' );
				} 
			) 
		);
	}
}

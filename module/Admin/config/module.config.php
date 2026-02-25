<?php

namespace Admin;

use Admin\Entity\User;
return array (
		'controllers' => array (
				'invokables' => array (
						'Admin\Controller\Index' => 'Admin\Controller\IndexController',
						'Admin\Controller\ServiceLoginAuth' => 'Admin\Controller\ServiceLoginAuthController',
						'Admin\Controller\Fournisseur' => 'Admin\Controller\FournisseurController',
						'Admin\Controller\Devis' => 'Admin\Controller\DevisController',
						'Admin\Controller\ApiRest' => 'Admin\Controller\ApiRestController',
				        'Admin\Controller\Commande' => 'Admin\Controller\CommandeController',
				        'Admin\Controller\Synchro' => 'Admin\Controller\SynchroController',
						'Admin\Controller\Print' => 'Admin\Controller\PrintController',
						'Admin\Controller\Facturation' => 'Admin\Controller\FacturationController',
						'Admin\Controller\Task' => 'Admin\Controller\TaskController',
						'Admin\Controller\Marketing' => 'Admin\Controller\MarketingController',
						'Admin\Controller\Flipbook' => 'Admin\Controller\FlipbookController',
						'Admin\Controller\Catalogue' => 'Admin\Controller\CatalogueController',
				        'Admin\Controller\Signature' => 'Admin\Controller\SignatureController',
						'Admin\Controller\Statistique' => 'Admin\Controller\StatistiqueController',
						'Admin\Controller\Websocket' => 'Admin\Controller\WebsocketController',
						'Admin\Controller\Crm' => 'Admin\Controller\CrmController',
				        'Admin\Controller\News' => 'Admin\Controller\NewsController',
				) 
		),
		
		'router' => array (
				'routes' => array (
				    
				    // 'regroupement_mode' => array (
				    //     'type' => 'segment',
				    //     'options' => array (
				    //         'route' => '/regroupement_mode[/:action][/:id]',
				    //         'constraints' => array (
				    //             'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				    //             'id' => '[a-zA-Z0-9_-]*'
				    //         ),
				    //         'defaults' => array (
				    //             '__NAMESPACE__' => 'Admin\Controller',
				    //             'controller' => 'Commande',
				    //             'action' => 'regroupementmode'
				    //         )
				    //     )
				    // ),
				    'create_devis_mail' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/create_devis_mail[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'createdevisemail'
				            )
				        )
				    ),
				    'get_form_commetaire' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_commetaire[/:type][/:id]',
				            'constraints' => array (
				                'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getForm'
				            )
				        )
				    ),
				    //renvoyermailcommande
				    'renvoyermailcommande' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/renvoyermailcommande[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'renvoyermailcommande'
				            )
				        )
				    ),
				    'dt_clients_commandes' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/dt_clients_commandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourceDtclientcommandes'
				            )
				        )
				    ),
				    'clients_commande' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/clients_commande',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'clientscommande'
				            )
				        )
				    ),
				    'clients_document_signe' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/clients_document_signe',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'clientsdocumentsigne'
				            )
				        )
				    ),
				    'commande_affire' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/commande_affire[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Synchro',
				                'action' => 'commandeaffire'
				            )
				        )
				    ),
				  //gettypecontactf
				    'get_type_contactf' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_type_contactf[/:action]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Fournisseur',
				                'action' => 'gettypecontactf'
				            )
				        )
				    ),
				    
				    'get_form_send_mail' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_form_send_mail',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Fournisseur',
				                'action' => 'getformsendmail'
				            )
				        )
				    ),
				    'form_email_processing' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_email_processing',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Devis',
				                'action' => 'formemailprocessing'
				            )
				        )
				    ),
				    'synchro_client_adresse' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/synchro_client_adresse[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'synchroclientadresse'
				            )
				        )
				    ),
				    'bons_preparations' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/bons_preparations[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'bonspreparations'
				            )
				        )
				    ),
				  // get_document_attache
				    'get_document_attache'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_document_attache[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getdocumentattache'
				            )
				        )
				    ),
				    
				    'sourcedatatabledocumentattache'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatabledocumentattache[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatabledocumentattache'
				            )
				        )
				    ),
				    
					//********************************************electronic_signature
				    //add_save_sign
				    'save_sign' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/save_sign[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'savesign'
				            )
				        )
				    ),
				    //add_pdf_signe
				    'add_pdf_signe' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/add_pdf_signe[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'addpdfsigne'
				            )
				        )
				    ),
				    // <li ><a href="/identity">Identité</a></li> 
                    'identity' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/identity[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'identity'
				            )
				        )
				    ),
				    // <li ><a href="/statistics">statistics</a></li>
				    'statistics' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/statistics[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'statistics'
				            )
				        )
				    ),
				    // <li ><a href="/documents_signed">Je fais signer</a></li>
				    'documents_signed' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/documents_signed[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'documentssigned'
				            )
				        )
				    ),
				    // 				    <li><a href="/electronic_signature">Mes collectes</a></li>
				    'electronic_signature' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/electronic_signature[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Signature',
				                'action' => 'electronicsignature'
				            )
				        )
				    ),
				    //gestion user
				    'user_action' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/user_action[/:action][/:idUser][/:typeAction][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'idUser' => '[0-9]+',
				                'typeAction' => '[a-zA-Z][a-zA-Z0-9_-]+',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'usersAction'
				            )
				        )
				    ),
				    'get_form_user' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_user[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formuser'
				            )
				        )
				    ),
				    'users' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/users[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formcompte'
				            )
				        )
				    ),
				    'manage_user' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/manage_user[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[a-zA-Z][a-zA-Z0-9_-]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'manageUser'
				            )
				        )
				    ),
				    'users_datatable' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/users_datatable[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'usersDatatable'
				            )
				        )
				    ),
				    //config mail
				    'get_form_template'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_template[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getformtemplate'
				            )
				        )
				    ),
				 
				    'manage_templat_email' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/manage_templat_email[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[a-zA-Z][a-zA-Z0-9_-]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'managetemplatemail'
				            )
				        )
				    ),
				    'get_templat_email' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_templat_email[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'gettemplatemail'
				            )
				        )
				    ),
				    //bon expidition
				    'pdf_preparation' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/pdf_preparation[/:action][/:id][/:t]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                't' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'bonpreparation'
				            )
				        )
				    ),
				    //
				    
				    'pdfdossierfab' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/pdfdossierfab[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'pdfdossierfab'
				            )
				        )
				    ),
				    //order fabrication
				    'pdf_orderfab' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/pdf_orderfab[/:action][/:id][/:t]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                't' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'pdforderfab'
				            )
				        )
				    ),
				    'get_contact_client' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_contact_client[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getcontactclient'
				            )
				        )
				    ),  
				    'get_contact_from_client' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_contact_from_client[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getcontactfromclient'
				            )
				        )
				    ),
				    
				    //

				'change_expidie_commande_adresse' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/change_expidie_commande_adresse[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'changeexpidiecommandeadresse'
										)
								)
					),
				    'get_contact_livraison' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_contact_livraison[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getcontactlivraison'
				            )
				        )
				    ),
				    'get_datail_livraison_adresse'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_datail_livraison_adresse[/:action][/:id][/:idetat]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'idetat' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'detaillivraisonadresse'
				            )
				        )
				    ),
				    'regroupement_mode' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/regroupement_mode',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'regroupementmode'
				            )
				        )
				    ),
				    'call_web_service_synchro_bat' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/call_web_service_synchro_bat[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Synchro',
				                'action' => 'webservicesynchrobat'
				            )
				        )
				    ),
				    'newjobwebtoprint' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/newjobwebtoprint[/:idwtp]',
				            'constraints' => array (
				                'idwtp' => '[0-9]+',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Synchro',
				                'action' => 'newjobwebtoprint'
				            )
				        )
				    ),
				    
				    'clientwebtoprint' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/clientwebtoprint',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Synchro',
				                'action' => 'clientwebtoprint'
				            )
				        )
				    ),
					/* 'newjobwebtoprint' => array (
										'type' => 'Literal',
										'options' => array (
											'route' => '/newjobwebtoprint',
											'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'newjobwebtoprint'
											)
										)
									),
					*/ //client
				    'clients' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/clients[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formclients'
				            )
				        )
				    ),
				    //contacts
				    'contacts' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/contacts[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formcontacts'
				            )
				        )
				    ),
				    
				    //adresse livraison
				    'livraisons' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/livraisons[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formlivraison'
				            )
				        )
				    ),
				    
				    'getinfoshdCommandeHasAdresseLivraison' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/getinfoshdCommandeHasAdresseLivraison[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getinfoshdCommandeHasAdresseLivraison'
				            )
				        )
				    ),
				    
				    'deletehdexpeditionquantite' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/deletehdexpeditionquantite[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deletehdexpeditionquantite'
				            )
				        )
				    ),
				    'deletehdCommandeHasAdresseLivraison' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/deletehdCommandeHasAdresseLivraison[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deletehdCommandeHasAdresseLivraison'
				            )
				        )
				    ),
				    
				    'generatepriview' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/generatepriview',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'generatepriview'
				            )
				        )
				    ),
				    'deleteAdresseLivraison' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/deleteAdresseLivraison',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deleteAdresseLivraison'
				            )
				        )
				    ),
				    'get_bon_preparation'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_bon_preparation[/:action][/:id][/:idcostomer]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'idcostomer' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getbonpreparation'
				            )
				        )
				    ),
				    'get_add_livraison_adresse'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_add_livraison_adresse[/:action][/:id][/:idcostomer]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'idcostomer' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getaddlivraisonadresse'
				            )
				        )
				    ),
			
				    
				    'get_assos_livraison_adresse'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_assos_livraison_adresse[/:action][/:id][/:idcostomer]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'idcostomer' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getassoslivraisonadresse'
				            )
				        )
				    ),
				    
				    'getformallpriviewbat'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/getformallpriviewbat[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getformallpriviewbat'
				            )
				        )
				    ),
				    //IMPRESSION PDF BON COMMANDE
				    'show_pdf_ordre_fab' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/show_pdf_ordre_fab[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Print',
				                'action' => 'pdfordrefab'
				            )
				        )
				    ),
				    'exec_pdf_ordre_fab' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/exec_pdf_ordre_fab[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Print',
				                'action' => 'executeGeneratePdfordrefab'
				            )
				        )
				    ),
				    //auto login
				    // 'auto_login' => array (
				    //     'type' => 'literal',
				    //     'options' => array (
				    //         'route' => '/auto_login',
				    //         'defaults' => array (
				    //             '__NAMESPACE__' => 'Admin\Controller',
				    //             'controller' => 'ServiceLoginAuth',
				    //             'action' => 'autologin'
				    //         )
				    //     )
				    // ),
				    'auto_login' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/auto_login/:token/:idcommande',
				            'constraints' => array (
				                'token' => '.*?',//token
				                'idcommande'=>'[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ServiceLoginAuth',
				                'action' => 'autologin'
				            )
				        )
				    ),
				    //commande
				    //pour le filtre
				    'get_fournisseurs_filtre' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_fournisseurs_filtre',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getfournisseurs'
				            )
				        )
				    ),
				    'get_customers_filtre' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_customers_filtre',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getCustomers'
				            )
				        )
				    ),
				    'get_adresse_client' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_adresse_client',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getadresseclient'
				            )
				        )
				    ),
				    
				    'get_adresse_client2' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_adresse_client2[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getadresseclient2'
				            )
				        )
				    ),
				    'get_adresse_contact' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_adresse_contact[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getadressecontact'
				            )
				        )
				    ),
				    'get_adresse_contact2' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_adresse_contact2[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getadressecontact2'
				            )
				        )
				    ),
				    'save_expeditionquantite' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/save_expeditionquantite',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'saveexpeditionquantite'
				            )
				        )
				    ),
				    'save_cmd_adresse_quantite' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/save_cmd_adresse_quantite',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'savecmdadressequantite'
				            )
				        )
				    ),
				    'commandes' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/commandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'Index'
				            )
				        )
				    ),
				    'sourcedatatablecommandes' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/sourcedatatablecommandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablecommandes'
				            )
				        )
				    ),
					'follow_source_commandes' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/follow_source_commandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'followsourcecommandes'
				            )
				        )
				    ),
					'details_follow_source_commandes' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/details_follow_source_commandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'detailsfollowsourcecommandes'
				            )
				        )
				    ),
				    'commande' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/commande[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formcommande'
				            )
				        )
				    ),
				    'commande2' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/commande2[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formcommande2'
				            )
				        )
				    ),
				    'source_datatable_files_commande'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/source_datatable_files_commande[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablefilescommande'
				            )
				        )
				    ),			    
				    'sourcedatatable_contacts'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_contacts[/:action][/:idclient][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'idclient' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablecontacts'
				            )
				        )
				    ),
					'get_list_contacts' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_list_contacts[/:action][/:id]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Commande',
										'action' => 'getContacts'
								)
						)
					),
				    'sourcedatatable_clients'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_clients[/:action][/:idclient][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'idclient' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatableclients'
				            )
				        )
				    ),
				    'sourcedatatable_contact_adresse'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_contact_adresse[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablecontactadresse'
				            )
				        )
				    ),
				    'sourcedatatable_adresse_livraison'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_adresse_livraison[/:action][/:idclient][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'idclient' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatableadresselivraison'
				            )
				        )
				    ),
				    'sourcedatatable_bon_livraison'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_bon_livraison[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablebonlivraison'
				            )
				        )
				    ),
				    'sourcedatatable_table_livraison_expedition'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_table_livraison_expedition[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatabletablelivraisonexpedition'
				            )
				        )
				    ),
				    
				    'sourcedatatable_adresse_livraison_commande'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/sourcedatatable_adresse_livraison_commande[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatableadresselivraisoncommande'
				            )
				        )
				    ),
				    //
				    'get_pluploaddocattach'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_pluploaddocattach[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getpluploaddocattach'
				            )
				        )
				    ),
				    'get_plupload_bat'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_plupload_bat[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getpluploadbat'
				            )
				        )
				    ),
				    
				    'get_form_contact_liv'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_contact_liv[/:action][/:id][/:adresse][/:client]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'adresse' => '[0-9]*',
				                'client' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getformcontact'
				            )
				        )
				    ),
				    'form_contact_processing_liv' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_contact_processing_liv',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formcontactprocessingliv'
				            )
				        )
				    ),
				    'form_client_processing_liv' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_client_processing_liv',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formclientprocessingliv'
				            )
				        )
				    ),
				    'get_form_client'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_client[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getformclient'
				            )
				        )
				    ),
				    'upload_files_bat'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/upload_files_bat[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'uploadfilesbat'
				            )
				        )
				    ),
				    'upload_docattach'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/upload_docattach[/:action][/:id][/:type]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                'type' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'uploaddocattach'
				            )
				        )
				    ),
				    'delete_files_bat' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/delete_files_bat',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deletefilesbat'
				            )
				        )
				    ),
				    'delete_commentaire' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/delete_commentaire',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deletecommentaire'
				            )
				        )
				    ),
				    'delete_contact' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/delete_contact',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deletecontact'
				            )
				        )
				    ),
				    'delete_client' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/delete_client',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'deleteclient'
				            )
				        )
				    ),
				    
				    'activate_document' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/activate_document',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'activatedocument'
				            )
				        )
				    ),
				    'activate_client' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/activate_client',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'activateclient'
				            )
				        )
				    ),
				    'activate_contact' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/activate_contact',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'activatecontact'
				            )
				        )
				    ),
				    'activate_commande' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/activate_commande',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'activatecommande'
				            )
				        )
				    ),
				    'change_etat_commande' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/change_etat_commande',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'changeetatcommande'
				            )
				        )
				    ),
				    
				    'source_datatable_historique_commande'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/source_datatable_historique_commande[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablehistoriquecommande'
				            )
				        )
				    ),
				    'source_datatable_comment_commande'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/source_datatable_comment_commande[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablecommentcommande'
				            )
				        )
				    ),
				    'source_datatable_comment_commande_prod'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/source_datatable_comment_commande_prod[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'sourcedatatablecommentcommandeprod'
				            )
				        )
				    ),
				    
				    'form_add_comment' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_add_comment',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formaddcomment'
				            )
				        )
				    ),
				    
				    'form_add_adresse_deatail' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_add_adresse_deatail',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formaddadressedeatail'
				            )
				        )
				    ),
				    'form_add_adresse' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_add_adresse',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'formaddadresse'
				            )
				        )
				    ),
				    
				    'priseencharge_commande' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/priseencharge_commande[/:action]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'priseenchargecommande'
				            )
				        )
				    ),
				    'traiter_bat_commande' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/traiter_bat_commande[/:action]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'traiterbatcommande'
				            )
				        )
				    ),
				    'getdetail_info_bat' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/getdetail_info_bat[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getdetailinfobat'
				            )
				        )
				    ),
				    
				    'getpreviewcontentbat' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/getpreviewcontentbat[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getpreviewcontentbat'
				            )
				        )
				    ),
				    'getdetail_bat' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/getdetail_bat[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+',
				                
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getdetailbat'
				            )
				        )
				    ),
				    'getetatbat' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/getetatbat',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getetatbat'
				            )
				        )
				    ),
				    'getetatcommande' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/getetatcommande',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'getetatcommande'
				            )
				        )
				    ),
				    'pdf_bon_commande'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/pdf_bon_commande[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Commande',
				                'action' => 'pdfboncommande'
				            )
				        )
				    ),
				    //end commande
				    //marketing
					'marketing' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/marketing',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Marketing',
											'action' => 'Index'
									)
							)
					),
					'dt_campagne' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/dt_campagne[/:id][/:type]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Marketing',
											'action' => 'dtCampagne'
									)
							)
					),
					'info_campagne' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/info_campagne[/:type][/:id]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Marketing',
											'action' => 'getInfoCampagne'
									)
							)
					),
					'set_mark_action' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/set_mark_action[/:type][/:id][/:info]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'info' => '[a-zA-Z0-9_.:-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Marketing',
											'action' => 'setMarkAction'
									)
							)
					),
					'get_form_marketing_template'=> array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_marketing_template[/:id][/:type]',
				            'constraints' => array (
				                'id' => '[0-9]*',
				                'type' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Marketing',
				                'action' => 'getformmarketingtemplate'
				            )
				        )
				    ),
				    // Menu das taches
					'agenda' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/agenda',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Task',
												'action' => 'Agenda'
										)
								)
					),
					'taches' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/taches',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Task',
											'action' => 'Index'
									)
							)
					),
					'dt_tache' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/dt_tache[/:id]',
									'constraints' => array (
											'id' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Task',
											'action' => 'dtTache'
									)
							)
					),
					'follow_dt_tache' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/follow_dt_tache[/:id]',
								'constraints' => array (
										'id' => '[0-9]*'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Task',
										'action' => 'followdtTache'
								)
						)
					),
					'show_follow_dt_tache' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/show_follow_dt_tache[/:id]',
								'constraints' => array (
										'id' => '[0-9]*'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Task',
										'action' => 'showfollowdtTache'
								)
						)
					),
					'show_rdv' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/show_rdv[/:id]',
								'constraints' => array (
										'id' => '[0-9]*'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Task',
										'action' => 'showrdv'
								)
						)
					),
					'details_show_rdv' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/details_show_rdv[/:id]',
								'constraints' => array (
										'id' => '[0-9]*'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Task',
										'action' => 'detailsshowrdv'
								)
						)
					),
					'lien' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/lien[/:val]',
									'constraints' => array (
											'val' => '[A-Za-z0-9+/]+={0,2}$'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Marketing',
											'action' => 'Track'
									)
							)
					),
					'get_task_form' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/get_task_form[/:type][/:id][/:info]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'info' => '[a-zA-Z0-9_.:-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Task',
											'action' => 'getTaskForm'
									)
							)
					),
					'add_rdv_from_site' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/add_rdv_from_site',
								'constraints' => array (
										'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'info' => '[a-zA-Z0-9_.:-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Task',
										'action' => 'AddRdvFromSite'
								)
						)
				),
					'get_rdv_json' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/get_rdv_json',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Task',
											'action' => 'getRdvCalendar'
									)
							)
					),
				    // Menu Facturation
					'commande_frs' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/commande_frs[/:type]',
									'constraints' => array (
											'type' => '[a-zA-Z0-9_-]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'CmdFacture'
									)
							)
					),
					'facture_frs' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/facture_frs',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'ListeFacture'
									)
							)
					),
					'dt_facture' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/dt_facture',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'dtFacture'
									)
							)
					),
					'dt_commande' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/dt_commande[/:selected][/:checked]',
									'constraints' => array (
											'selected' => '[0-9]+',
											'checked' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'dtCommande'
									)
							)
					),
					'get_commandes_facture' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/get_commandes_facture[/:id]',
									'constraints' => array (
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'getcommandesfacture'
									)
							)
					),
					'dt_commandes_facture' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/dt_commandes_facture[/:id]',
									'constraints' => array (
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'dtCommandesFacture'
									)
							)
					),
					'get_form' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/get_form[/:type][/:id]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'getForm'
									)
							)
					),
					'set_action' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/set_action[/:type][/:id]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'setAction'
									)
							)
					),
					'search' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/search[/:type][/:num]',
									'constraints' => array (
											'type' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'num' => '[a-zA-Z0-9+]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Facturation',
											'action' => 'search'
									)
							)
					),
					'Dashboard' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/index',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'Index' 
										) 
								) 
						),
						
						'login' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'Index' 
										) 
								) 
						),
						'service_login' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/ServiceLoginAuth',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'authenticate' 
										) 
								),
								'may_terminate' => true,
								'child_routes' => array (
										'process' => array (
												'type' => 'Segment',
												'options' => array (
														'route' => '/[:action]',
														'constraints' => array (
																'route' => array (
																		'controller' => '[a-zA-Z][a-zA-Z0-9_-]*',
																		'action' => '[a-zA-Z][a-zA-Z0-9_-]*' 
																),
																'defaults' => array () 
														) 
												) 
										) 
								) 
						),
						// forgot_password
						'forgot_password' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/forgot_password',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'forgotpassword'
										)
								)
						),
						//reset
						'reset-password' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/reset-password/:t',
										'constraints' => array (
												't' => '.*?'//token
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'resetpassword'
										)
								)
						),
						//tester le mail
						'tester_mail' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/tester_mail',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'testmail'
										)
								)
						),
						'test' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/test',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'test'
										)
								)
						),
						'apitest' => array (
							'type' => 'Literal',
							'options' => array (
									'route' => '/apitest',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'ApiRest',
											'action' => 'test'
									)
							)
						),
						'update_newpassword' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/update_newpassword',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'updatenewpassword'
										)
								)
						),
						'logout' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/logout',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ServiceLoginAuth',
												'action' => 'logout' 
										) 
								) 
						),
						//LES ROUTES FOURNISSEURS
						'fournisseurs' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/fournisseurs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'Index'
										)
								)
						),
						'sourcedatatablesuppliers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sourcedatatablesuppliers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'sourcedatatablesuppliers'
										)
								)
						),
						//NOUVEAU FOURNISSEUR
						'fournisseur' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/fournisseur[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formfournisseur'
										)
								)
						),
						'form_supplier_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_supplier_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formsupplierprocessing'
										)
								)
						),
						'source_datatable_supplier_contacts' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_supplier_contacts[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'sourcedatatablesuppliercontacts'
										)
								)
						),
						'get_form_contact' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_contact[/:action][/:id][/:idS]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idS' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formcontact'
										)
								)
						),
						'get_types_contact' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_types_contact',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'gettypescontact'
										)
								)
						),
						'form_contact_fournisseur_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_contact_fournisseur_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formcontactprocessing'
										)
								)
						),
						'source_datatable_files_supplier'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_files_supplier[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'sourcedatatablefilessupplier'
										)
								)
						),
						'get_plupload'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_plupload[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'getplupload'
										)
								)
						),
						'upload_files'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/upload_files[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'uploadfiles'
										)
								)
						),
						'delete_files_supplier' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_files_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'deletefilessupplier'
										)
								)
						),
						'source_datatable_products_supplier'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_products_supplier[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'sourcedatatableproductssupplier'
										)
								)
						),
						//dissocier_product_supplier
						'dissocier_product_supplier' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/dissocier_product_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'dissocierproductsupplier'
										)
								)
						),
						'source_datatable_products_to_associate'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_products_to_associate[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'sourcedatatableproductstoassociate'
										)
								)
						),
						'add_products_supplier' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/add_products_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'addproductssupplier'
										)
								)
						),
						'get_form_edit_qtes'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_qtes[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formeditqtes'
										)
								)
						),
						'update_qtes_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/update_qtes_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'updateqtesprocessing'
										)
								)
						),
						'delete_supplier' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'deletesupplier'
										)
								)
						),
						'activation_supplier' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/activation_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'activationsupplier'
										)
								)
						),
						'import_suppliers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/import_suppliers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'importsuppliers'
										)
								)
						),
						'export_suppliers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_suppliers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'exportsuppliers'
										)
								)
						),
						'export_contacts' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_contacts',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'exportcontacts'
										)
								)
						),
						'import_contacts'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/import_contacts[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'importcontacts'
										)
								)
						),
						'get_form_edit_description'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_description[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formeditdescription'
										)
								)
						),
						'update_desc_file_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/update_desc_file_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'updatedescfileprocessing'
										)
								)
						),
						'fiche'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/fiche[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'fichesupplier'
										)
								)
						),
						
						'get_types_societe' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_types_societe',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'gettypessociete'
										)
								)
						),
						'get_types_file' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_types_file',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'getTypesFile'
										)
								)
						),
						
						'check_exist_email'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/check_exist_email[/:action][/:op]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'op' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'checkexistemail'
										)
								)
						),
						'userprofil' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/profil',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'userprofil'
										)
								)
						),
						'edit_profil_user' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/edit_profil_user',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'editprofiluser'
										)
								)
						),
						'check_old_password'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/check_old_password[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'checkoldpassword'
										)
								)
						),
						'edit_password_user' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/edit_password_user',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'editpassworduser'
										)
								)
						),
						'edit_avatar_user'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/edit_avatar_user[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'editavataruser'
										)
								)
						),
						'pdf'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/pdf[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'ficheSynthesePdfSupplier'
										)
								)
						),
						//API REST 
						'api_rest_get_suppliers'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/api_rest_get_suppliers[/:action][/:id][/:key]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'key' => '[a-zA-Z][a-zA-Z0-9_-]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'Index'
										)
								)
						),
						//CONFIGS
						'configs' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/configs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'configs'
										)
								)
						),
						'source_datatable_type_societe' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_type_societe',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourcedatatabletypesociete'
										)
								)
						),
						'get_form_type_societe'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_type_societe[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getformtypesociete'
										)
								)
						),
						'form_type_societe_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_type_societe_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'formtypesocieteprocessing'
										)
								)
						),
						'source_datatable_type_file' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_type_file',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourcedatatabletypefile'
										)
								)
						),
				    
				    'source_datatable_app_news' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/source_datatable_app_news',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'sourcedatatableappnews'
				            )
				        )
				    ),
				    
				    'source_datatable_app_news_user' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/source_datatable_app_news_user',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'sourcedatatableappnewsuser'
				            )
				        )
				    ),
				    
				    
				    'actions_users_actif_news' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/actions_users_actif_news',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'actionsUserActif'
				            )
				        )
				    ),
				    
				    
				    
				    
				    
						'get_form_type_file'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_type_file[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getformtypefile'
										)
								)
						),
						'form_type_file_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_type_file_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'formtypefileprocessing'
										)
								)
						),
				    
				    'form_app_news_processing' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/form_app_news_processing',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'formappnewsprocessing'
				            )
				        )
				    ),
				    
				    
						'dt_config_commision' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/dt_config_commision',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'dtConfigCommission'
										)
								)
						),

						'sdt_config_commision' => array (
							'type' => 'literal',
							'options' => array (
									'route' => '/sdt_config_commision',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Index',
											'action' => 'sdtConfigCommission'
									)
							)
					),

						'getform_config_commission'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/getform_config_commission[/:id]',
										'constraints' => array (
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getformConfigCommission'
										)
								)
						),
						//DEVIS
						'devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'Index'
										)
								)
						),
						'clients_devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/clients_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'clientsdevis'
										)
								)
						),
    				    'clients_commande' => array (
    				        'type' => 'literal',
    				        'options' => array (
    				            'route' => '/clients_commande',
    				            'defaults' => array (
    				                '__NAMESPACE__' => 'Admin\Controller',
    				                'controller' => 'Commande',
    				                'action' => 'clientscommande'
    				            )
    				        )
    				    ),
						'edit_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/edit_devis[/:action][/:id][/:copy][/:var]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'copy' => '[0-9]+',
												'var' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formdevis'
										)
								)
						),
						'edit_devis2' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/edit_devis2[/:action][/:id][/:p][/:copy][/:var]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'p' => '[0-9]+',
												'copy' => '[0-9]+',
												'var' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formdevis2'
										)
								)
						),
						'get_customers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_customers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getCustomers'
										)
								)
						),
						'get_types_produits' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_types_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getTypesProduits'
										)
								)
						),
						'get_contacts' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_contacts[/:action][/:id][/:idfrs]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idfrs' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getContacts'
										)
								)
						),
						'form_devis_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_devis_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formdevisprocessing'
										)
								)
						),
						'form_devis_processing_v2' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_devis_processing_v2',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formdevisprocessingV2'
										)
								)
						),
						'get_infos_contact' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_contact[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getInfosContact'
										)
								)
						),
						'form_search_client_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_search_client_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formSearchClientProcessing'
										)
								)
						),
						'get_form_search_clients'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_form_search_clients',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formsearchclients'
										)
								)
						),
						'source_datatable_search_results' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_search_results[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableSearchResults'
										)
								)
						),
						//Source datatable demandes / offres prix
						'source_datatable_demandes_offres_prix' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_demandes_offres_prix[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableDemandesOffresPrix'
										)
								)
						),
						'get_form_new_rfq' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_new_rfq[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formnewrfq'
										)
								)
						),
						'source_datatable_fournisseurs_demandes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_fournisseurs_demandes[/:action][/:id][/:idD]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idD' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableFournisseursDemandes'
										)
								)
						),
						'add_new_rfq_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/add_new_rfq_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'addNewRfqProcessing'
										)
								)
						),
						//get_history_offres_rfq
						'source_datatable_history_offres_prix' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_history_offres_prix[/:action][/:idS][/:idR]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idS' => '[0-9]+',
												'idR' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableHistoryOffresPrix'
										)
								)
						),
						//source_datatable_devis
						'source_datatable_devis'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_devis[/:id]',
										'constraints' => array (
												'id' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableDevis'
										)
								)
						),
						//suivi de la relation 
						'follow_source_datatable_devis'=> array (
							'type' => 'segment',
							'options' => array (
									'route' => '/follow_source_datatable_devis[/:id]',
									'constraints' => array (
											'id' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Devis',
											'action' => 'followSourceDatatableDevis'
									)
							)
						),
						//suivi de la relation 
						'details_follow_source_devis'=> array (
							'type' => 'segment',
							'options' => array (
									'route' => '/details_follow_source_devis[/:id]',
									'constraints' => array (
											'id' => '[0-9]*'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Devis',
											'action' => 'DetailsfollowSourceDevis'
									)
							)
						),
						//check_offre_supplier
						'check_offre_supplier'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/check_offre_supplier',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'checkOffreSupplier'
										)
								)
						),
						//
						/*'get_papers'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_papers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getPapers'
										)
								)
						),*/
						'get_papers' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_papers[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getPapers'
										)
								)
						),
						//getGrammagePaper
						'get_grammages_paper' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_grammages_paper[/:action][/:id][/:idEc]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idEc' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getGrammagePaper'
										)
								)
						),
						'get_form_element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_element[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formelement'
										)
								)
						),
						'get_types_conditions_paiement'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_types_conditions_paiement',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getTypesConditionsPaiement'
										)
								)
						),
						'source_datatable_files_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_files_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableFilesDevis'
										)
								)
						),
						'get_form_new_file' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_new_file[/:action][/:id][/:idO]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idO' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formnewfile'
										)
								)
						),
						'add_new_file_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/add_new_file_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formNewfileProcessing'
										)
								)
						),
						'delete_files_devis'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_files_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'deleteFilesDevis'
										)
								)
						),
						//manage_actions_offres_suppliers
						'manage_actions_offres_suppliers'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/manage_actions_offres_suppliers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'manageActionsOffresSuppliers'
										)
								)
						),
						'manage_actions_devis'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/manage_actions_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'manageActionsDevis'
										)
								)
						),
						'get_comments_discussion' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_comments_discussion[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getcommentsdiscussion'
										)
								)
						),
						'get_form_new_msg' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_new_msg[/:action][/:idO][/:idR][/:idD]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idO' => '[0-9]+',
												'idR' => '[0-9]+',
												'idD' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getformnewmsg'
										)
								)
						),
						'add_new_comment_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/add_new_comment_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'addNewCommentProcessing'
										)
								)
						),
						//IMPRESSION PDF DEVIS
						'show_pdf_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/show_pdf_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'pdfdevis'
										)
								)
						),
						'exec_pdf_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/exec_pdf_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'executeGeneratePdfDevis'
										)
								)
						),
						//PROFIL FOURNISSEUR
						'fdevis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/fdevis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'listdevisfournisseur'
										)
								)
						),
						'source_datatable_fdevis_demandes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_fdevis_demandes[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableFDevisDemandes'
										)
								)
						),
						'get_form_add_offre_prix' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_form_add_offre_prix',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getformaddoffreprix'
										)
								)
						),
						//form_add_offre_processing
						'form_add_offre_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_add_offre_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'addOffreProcessing'
										)
								)
						),
						//get_details_devis
						'get_details_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_details_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'modaldetailsdevis'
										)
								)
						),
						'print_details_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/print_details_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'printdetailsdevis'
										)
								)
						),
						//source_datatable_offres_prix_frs
						'source_datatable_offres_prix_frs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_offres_prix_frs[/:action][/:idS][/:idQ]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idS' => '[0-9]+',
												'idQ' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableOffresPrixFrs'
										)
								)
						),
						//source_datatable_flux_discussion_frs
						'source_datatable_flux_discussion_frs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_flux_discussion_frs[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableFluxDiscussionFrs'
										)
								)
						),
						'get_infos_adresses_customer' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_adresses_customer[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getInfosAdressesCustomer'
										)
								)
						),
						//ESPACE DEVIS PROFIL CLIENT
						'cdevis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/cdevis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'listdevisclient'
										)
								)
						),
						'source_datatable_cdevis_demandes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_cdevis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableClientDevis'
										)
								)
						),
						//manageActionsFromMailDevis
						'link' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/link/:token/:id/:t',
										'constraints' => array (
												'token' => '.*?',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'manageActionsFromMailDevis'
										)
								)
						),
						'details_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/details_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'showdetailsdevis'
										)
								)
						),
    				    'details_devis2' => array (
    				        'type' => 'segment',
    				        'options' => array (
    				            'route' => '/details_devis2[/:action][/:id]',
    				            'constraints' => array (
    				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
    				                'id' => '[0-9]+',
    				            ),
    				            'defaults' => array (
    				                '__NAMESPACE__' => 'Admin\Controller',
    				                'controller' => 'Devis',
    				                'action' => 'showdetailsdevis2'
    				            )
    				        )
    				    ),
						'source_datatable_history_mails' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_history_mails[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableHistoryMails'
										)
								)
						),
						'source_datatable_events' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_events[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDatatableEvents'
										)
								)
						),
						//testClients
						'test_clients' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/test_clients',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'testClients'
										)
								)
						),
						'header_pdf_devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/header_pdf_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'header'
										)
								)
						),
						'footer_pdf_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/footer_pdf_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'footer'
										)
								)
						),
						'get_customer_margin_code' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_customer_margin_code[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getCustomerMarginCode'
										)
								)
						),
						'get_infos_adresses_contact' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_adresses_contact[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getInfosAdressesContact'
										)
								)
						),
						'source_datatable_papers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_papers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourceDatatablePapers'
										)
								)
						),
						//importXlsPapers
						'import_xls_papers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/import_xls_papers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'importXlsPapers'
										)
								)
						),
						'get_form_paper' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_paper[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getformpaper'
										)
								)
						),
				    
				    
				    'get_form_hd_news' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_form_hd_news[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Index',
				                'action' => 'getformappnews'
				            )
				        )
				    ),
				    
				    
						'form_paper_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_paper_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'formpaperprocessing'
										)
								)
						),
						'export_papers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_papers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'exportPapers'
										)
								)
						),
						//Désactiver / activer papier
						'actions_papers' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/actions_papers',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'actionsPapers'
										)
								)
						),
				    
				    'actions_app_news' => array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/actions_app_news',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'actionsAppNews'
				            )
				        )
				    ),
				    
				    
						'get_last_events_dashboard' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_last_events_dashboard',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'lasteventsdashboard'
										)
								)
						),
						'get_stats_dashboard' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_stats_dashboard',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getStatsDashboard'
										)
								)
						),
						//sourceStatsDevisAmchartPie
						'source_Stats_Devis_Amchart_Pie' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_Stats_Devis_Amchart_Pie',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourceStatsDevisAmchartPie'
										)
								)
						),
						'source_Stats_Mouvements_Devis_Amchart' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_Stats_Mouvements_Devis_Amchart',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourceStatsMouvementsDevisAmchart'
										)
								)
						),
						//AMCHART 3D
						'source_Stats_Amchart' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_Stats_Amchart[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourceStatsAmchart'
										)
								)
						),
						'get_infos_fournisseur' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_fournisseur[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getinfosfournisseur'
										)
								)
						),
						'get_infos_customer' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_customer[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getinfoscustomer'
										)
								)
						),
						//listdevisordered
						'dt_clients_devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/dt_clients_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDtDevisOrdered'
										)
								)
						),
						'get_list_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_list_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'listdevis'
										)
								)
						),
						'source_dt_devis_clients' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_dt_devis_clients[/:action][/:id][/:idD]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idD' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sourceDtDevisClients'
										)
								)
						),
						'form_search_devis_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_search_devis_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formSearchDevisProcessing'
										)
								)
						),
						//FLIPBOOK OUTILS VISUALISATION DES CATALOGUES
						'files' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/files',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'files'
										)
								)
						),
						'visualisation' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/visualisation',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'Index'
										)
								)
						),
						'source_datatable_files'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_files',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sourceDatatableFiles'
										)
								)
						),
						//getpluploadfiles
								'get_plupload_files'=> array (
										'type' => 'literal',
										'options' => array (
												'route' => '/get_plupload_files',
												'defaults' => array (
														'__NAMESPACE__' => 'Admin\Controller',
														'controller' => 'Flipbook',
														'action' => 'getpluploadfiles'
												)
										)
								),
								'upload_files_processing'=> array (
										'type' => 'literal',
										'options' => array (
												'route' => '/upload_files_processing',
												'defaults' => array (
														'__NAMESPACE__' => 'Admin\Controller',
														'controller' => 'Flipbook',
														'action' => 'uploadFilesProcessing'
												)
										)
								),
						//delete_files_global
						'delete_files_global'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_files_global',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'deleteFilesGlobal'
										)
								)
						),
						'contact'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/contact',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formulairecontact'
										)
								)
						),
						//form_contact_processing
						'form_contact_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_contact_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formContactProcessing'
										)
								)
						),
						//FORMULAIRE DE RENVOI NEWSLETTER
						'get_form_send_newsletter'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_send_newsletter[/:source]',
										'constraints' => array (
												'source' => '[a-zA-Z0-9_-]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formsendnewsletter'
										)
								)
						),
						//form_send_newsletter_processing
						'form_send_newsletter_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_send_newsletter_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formSendNewsletterProcessing'
										)
								)
						),
						'get_form_edit_file' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_file[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formeditfile'
										)
								)
						),
						'form_edit_file_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_edit_file_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formEditFileProcessing'
										)
								)
						),
						'source_datatable_histo_form_contact'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_histo_form_contact',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sourceDatatableHistoFormContact'
										)
								)
						),
						//sourceDatatableHistoRenvoieNewsletter
						'source_datatable_histo_renvoie_newsletter'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_histo_renvoie_newsletter',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sourceDatatableHistoRenvoieNewsletter'
										)
								)
						),
						//import_xls_mails_customer
						'import_xls_mails_customer'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/import_xls_mails_customer',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'importXlsMailsCustomer'
										)
								)
						),
						'source_datatable_searched_clients_contacts'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_datatable_searched_clients_contacts',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sourceDatatableSearchedClientsContacts'
										)
								)
						),
						'get_form_edit_comment_call' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_comment_call[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formeditcommentcall'
										)
								)
						),
						//form_edit_comment_call_processing
						'form_edit_comment_call_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_edit_comment_call_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formEditCommentCallProcessing'
										)
								)
						),
						'call_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/call_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'callProcessing'
										)
								)
						),
						//systemnotification
						'fetch'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/fetch',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'systemnotification'
										)
								)
						),
						'get_notifications' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_notifications[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'notifications'
										)
								)
						),
						//source_datatable_notifications
						'source_datatable_notifications' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_datatable_notifications[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sourceDatatableNotifications'
										)
								)
						),
						//marquer_notification_lu
						'marquer_notification_lu'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/marquer_notification_lu',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'marquerNotificationLu'
										)
								)
						),
						'pdf_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/pdf_devis[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'tcpdfDevis'
										)
								)
						),
						'pdf_devis_wtp' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/pdf_devis_wtp[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Print',
												'action' => 'tcpdfDevisWtp'
										)
								)
						),
						'get_form_synch_client' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_form_synch_client',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formsynchroclient'
										)
								)
						),
						/**
						 * Synchro Vtiger
						 */
						'sync_jobs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_jobs[/:id]',
										'constraints' => array (
												'id' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchroJobToCrm'
										)
								)
						),
						'sync_client' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_client/:c/:l',
										'constraints' => array (
												'c' => '.*?',
												'l' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchroClientsCrm'
										)
								)
						),
						'sync_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchroQuoteToCrm'
										)
								)
						),
						'sync_representative' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_representative[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchroRepresentativesCrm'
										)
								)
						),
						'get_new_customer_code' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_new_customer_code[/:c]',
										'constraints' => array (
												'c' => '[a-zA-Z0-9]*',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'generateNewCustomerCode'
										)
								)
						),
						'sync_one_client' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_one_client/:c',
										'constraints' => array (
												'c' => '.*?',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchronisationClientCrm'
										)
								)
						),
						'sync_nb_devis_cmd_client' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_nb_devis_cmd_client/:c',
										'constraints' => array (
												'c' => '.*?',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchronisationNbDevisCommandeCrm'
										)
								)
						),
						'delete_prospects'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_prospects',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'deleteProspectsMyHd'
										)
								)
						),
						//synchroCommercialDevisFromCrm
						'sync_commercial_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sync_commercial_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Synchro',
												'action' => 'synchroCommercialDevisFromCrm'
										)
								)
						),
						//Récupérer le prix pour devis avec qte et idProduit
						'get_price' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_price[/:action][/:id][/:q]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'q' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getPriceForQuote'
										)
								)
						),
						'add_technical_groups'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/add_technical_groups',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'addTechnicalGroups'
										)
								)
						),
						'index_catalogue'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/index_catalogue',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'index'
										)
								)
						),
						'product' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/product[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formproduct'
										)
								)
						),
						'dp_product' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/dp_product[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'duplicateProductProcessing'
										)
								)
						),
						'family' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/family[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formfamily'
										)
								)
						),
						'form_family_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_family_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formFamilyProcessing'
										)
								)
						),
						'get_families'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_families',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getFamilies'
										)
								)
						),
						'form_product_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_product_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formproductprocessing'
										)
								)
						),
						//GROUPE TECHNIQUES
						'form_tg_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_tg_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formTechnicalGroupsProcessing'
										)
								)
						),
						'source_Datatable_Configured_Options_Product' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_Datatable_Configured_Options_Product[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sourceDatatableConfiguredOptionsProduct'
										)
								)
						),
						'get_list_options' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_list_options[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'listoptionsproduct'
										)
								)
						),
						'source_Datatable_All_Options' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/source_Datatable_All_Options[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sourceDatatableAllOptions'
										)
								)
						),
						'add_configs_options_lines' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/add_configs_options_lines[/:action][/:id][/:idE]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idE' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'addConfigsOptionsProduct'
										)
								)
						),
						'manage_actions_configs_options_product'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/manage_actions_configs_options_product',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'manageActionsConfigsOptionsProduct'
										)
								)
						),
						'get_elements_product' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_elements_product[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formelementsproduct'
										)
								)
						),
						'sdt_Configured_Options_Element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_Configured_Options_Element[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtConfiguredOptionsElement'
										)
								)
						),
						'get_list_options_element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_list_options_element[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'listoptionselement'
										)
								)
						),
						'sdt_All_Options_Element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_All_Options_Element[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtAllOptionsElement'
										)
								)
						),
						'sdt_Configured_Papers_Element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_Configured_Papers_Element[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtConfiguredPapersElement'
										)
								)
						),
						'get_list_papers' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_list_papers[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'listpapers'
										)
								)
						),
						//sdt_All_Papers_Element
						'sdt_All_Papers_Element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_All_Papers_Element[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtAllPapersElement'
										)
								)
						),
						//
						'add_configs_papers_lines' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/add_configs_papers_lines[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'addConfigsPapers'
										)
								)
						),
						'get_associed_products' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_associed_products[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'listassociedproduts'
										)
								)
						),
						//sdtAssociedProducts
						'sdt_associed_products' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_associed_products[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtAssociedProducts'
										)
								)
						),
						//manageActionsConfigsOptionsElement
						'manage_actions_configs_options_element'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/manage_actions_configs_options_element',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'manageActionsConfigsOptionsElement'
										)
								)
						),
						//manageActionsConfigsPapersElement
						'manage_actions_configs_papers_element'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/manage_actions_configs_papers_element',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'manageActionsConfigsPapersElement'
										)
								)
						),
						//get_form_edition_element
						'get_form_edition_element' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edition_element[/:action][/:id][/:idE]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idE' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formeditionelement'
										)
								)
						),
						//form_element_processing
						'form_element_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_element_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formElementProcessing'
										)
								)
						),
						'gestion_produits'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/gestion_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'gestionproduits'
										)
								)
						),
						'sdt_produits'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtProduits'
										)
								)
						),
						'gestion_familles'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/gestion_familles',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'gestionfamilles'
										)
								)
						),
						'sdt_familles_produits'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_familles_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtFamillesProduits'
										)
								)
						),
						//get_familles_produits
						'get_familles_produits'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_familles_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'famillesproduitsforselect'
										)
								)
						),
						'update_paths_img_products_families' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/update_paths_img_products_families[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'updatePathImgProductsFamilies'
										)
								)
						),
						//TEST WORD
						'test_word'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/test_word',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'convertWordToText'
										)
								)
						),
						//
						'insert_familles_prods'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/insert_familles_prods',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'updateFamillesProduitsIntraprintToMyhd'
										)
								)
						),
						//sdtChoixFournisseurs
						'sdt_choix_frs'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_choix_frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sdtChoixFournisseurs'
										)
								)
						),
						//La vue vuedemandesoffresprixadmin
						'demandes'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/demandes',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'vuedemandesoffresprixadmin'
										)
								)
						),
						//sdtDemandesOffresPrixAdmin
						'sdt_Demandes_Offres_Prix_Admin'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_Demandes_Offres_Prix_Admin',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sdtDemandesOffresPrixAdmin'
										)
								)
						),
						'get_infos_json_customer' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_infos_json_customer[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getInfosCustomer'
										)
								)
						),
						'get_type_refus_devis'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_type_refus_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getTypeRefusDevis'
										)
								)
						),
						'delete_offre_prix'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_offre_prix',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'deleteOffrePrix'
										)
								)
						),
						//Configuration des produit 
						/*
						 * t = 1 => quantité
						 * t = 2 => modèles
						 * t = 3 => assemblage
						 */
						'get_global_config_tg_produit_for_select' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_global_config_tg_produit_for_select[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getGlobalConfigTgProduitForSelect'
										)
								)
						),
						'get_form_element2' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_element2[/:action][/:id][/:t][/:ide]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+',
												'ide' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formelement2'
										)
								)
						),
						/*
						 * Les stats com
						 */
						'statistiques'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/statistiques',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'index'
										)
								)
						),
						'sdt_stats_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsCom'
										)
								)
						),
						'sdt_stats_cmd_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_cmd_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsCommandesCom'
										)
								)
						),
						'sdt_stats_representative'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_stats_representative',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsRepresentatives'
										)
								)
						),
						/**
						 * WTP
						 */
						'sdt_stats_recapitulatif_cmd' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_recapitulatif_cmd[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsRecapitulatifCmd'
										)
								)
						),
						//sdtIndividualStatsCom
						'sdt_individual_stats_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_individual_stats_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtIndividualStatsCom'
										)
								)
						),
						'sdt_individual_stats_com_devis_encours' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_individual_stats_com_devis_encours[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtIndividualStatsComDevisEncours'
										)
								)
						),
						'sdt_Individual_Stats_Objectifs_Primes_Com'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_Individual_Stats_Objectifs_Primes_Com',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtIndividualStatsObjectifsPrimesCom'
										)
								)
						),
						//sdtIndividualStatsCommandesCom
						'sdt_individual_stats_commandes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_individual_stats_commandes[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtIndividualStatsCommandesCom'
										)
								)
						),
						'gestion_groupes_techniques'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/gestion_groupes_techniques',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'gestiontgs'
										)
								)
						),
						'sdt_technicals_groups'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_technicals_groups',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtTechnicalsGroups'
										)
								)
						),
						//getCodesTechnicalsGroups
						'get_codes_tg'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_codes_tg',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getCodesTechnicalsGroups'
										)
								)
						),
						'get_form_groupes_techniques' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_groupes_techniques[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formgroupetechnique'
										)
								)
						),
						/**
						 * Récupérer la configuration myehcg
						 */
						'synchro_old_configs_products_myehcg'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/synchro_old_configs_products_myehcg',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'synchroOldConfigsroductsMyEhcg'
										)
								)
						),
						//la configurations des elements du produit la selections
						'get_configured_tg_elements_for_select' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_configured_tg_elements_for_select[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getConfiguredTgElementsForSelect'
										)
								)
						),
						'get_default_configured_tg_elements' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_default_configured_tg_elements[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getDefaultConfiguredTgElements'
										)
								)
						),
						//getAppConfigs
						'get_app_configs'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_app_configs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'getAppConfigs'
										)
								)
						),
						'download_file' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/download_file[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'downloadFile'
										)
								)
						),
						//Form edit ordre affichage
						'get_form_edit_order' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_order[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formeditorder'
										)
								)
						),
						'form_edit_order_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_edit_order_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formEditOrderProcessing'
										)
								)
						),
						'get_select_familles_produits' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_select_familles_produits[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getFamillesProduitsSelection'
										)
								)
						),
						'delete_family'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_family',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'deleteFamily'
										)
								)
						),
						'delete_tg'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_tg',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'deleteTg'
										)
								)
						),
						//synchroOrdreShowQtes
						'synchro_Ordre_Show_Qtes'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/synchro_Ordre_Show_Qtes',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'synchroOrdreShowQtes'
										)
								)
						),
						//Pour la selection filtre stats
						'get_representatives'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_representatives',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'getRepresentatives'
										)
								)
						),
						'source_stats_ca_amchart' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/source_stats_ca_amchart',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sourceStatsCaAmchart'
										)
								)
						),
						'export_devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'exportDevis'
										)
								)
						),
						'activation_compte_contact' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/activation_compte_contact',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'activationCompteContact'
										)
								)
						),
						'change_etat_devis' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/change_etat_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'changeEtatDevis'
										)
								)
						),
						'delete_element_product' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/delete_element_product[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'deleteElementProduct'
										)
								)
						),
						'delete_product' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_product',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'deleteProduct'
										)
								)
						),
						'get_catalogue_produits' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_catalogue_produits[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'catalogueproduits'
										)
								)
						),
						'sdt_stats_deviseur' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/sdt_stats_deviseur',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsDeviseur'
										)
								)
						),
						'export_tg' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_tg',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'exportTg'
										)
								)
						),
						'reset_rfq' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/reset_rfq',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'resetRfq'
										)
								)
						),
						/**
						 * Pour récupérer la saisie des devis preprod et inséere dans la base prod
						 */
						'get_json_quotes_jobs_from_preprod' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_json_quotes_jobs_from_preprod[/:action][/:idMin][/:idMax]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idMin' => '[0-9]+',
												'idMax' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'getEncodeJsonDevisFromPreprod'
										)
								)
						),
						'insert_json_quotes_jobs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/insert_json_quotes_jobs[/:action][/:idMin][/:idMax]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idMin' => '[0-9]+',
												'idMax' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'insertJsonQuotesJobsInProd'
										)
								)
						),
						'maj_variables_session' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/maj_variables_session',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'majVariablesSession'
										)
								)
						),
						'bats_job_view' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/bats_job_view',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'batsjobview'
										)
								)
						),
						'sdt_bats_job' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_bats_job',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'sourceDatatableBatJobs'
										)
								)
						),
						'relance_job_bat' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/relance_job_bat',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'relanceJobBat'
										)
								)
						),
						'get_stats_dashboard_frs'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_stats_dashboard_frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'getStatsDashboardFrs'
										)
								)
						),
						'get_sdt_dashboard_rfqs_frs'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_sdt_dashboard_rfqs_frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'getSdtDashboardRfqsFrs'
										)
								)
						),
						//Statistiques client
						'get_stats_dashboard_clients'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_stats_dashboard_clients',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'getStatsDashboardClient'
										)
								)
						),
						//sdt_stats_jobs_client
						'sdt_stats_jobs_client'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_stats_jobs_client',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsJobsClient'
										)
								)
						),
						//sourceStatsCaClientAmchart
						'source_Stats_Ca_Client_Amchart'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/source_Stats_Ca_Client_Amchart',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sourceStatsCaClientAmchart'
										)
								)
						),
						//Stats frs
						'stats_frs' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/stats_frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'statsfrs'
										)
								)
						),
						'sdt_stats_jobs_frs_admin'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_stats_jobs_frs_admin',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsFrsForAdmin'
										)
								)
						),
						'fiche_client' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/fiche_client[/:action][/:id][/:contact]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'contact' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'fichesyntheses'
										)
								)
						),
						'sdt_fiche_synthese' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_fiche_synthese[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sdtFicheSynthese'
										)
								)
						),
						'sdt_fiche_synthese_actions' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_fiche_synthese_actions[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sdtFicheSyntheseEncours'
										)
								)
						),
						'sdt_fiche_synthese_devis_jobs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_fiche_synthese_devis_jobs[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sdtFicheSyntheseDevisJobs'
										)
								)
						),
						'sdt_table_contacts' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_table_contacts[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sdtTableContacts'
										)
								)
						),
						'sdt_table_events_customer' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_table_events_customer[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'sdtTableEventsCustomer'
										)
								)
						),
						'follow_sdt_events_customer' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/follow_sdt_events_customer[/:action][/:id]',
									'constraints' => array (
											'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Index',
											'action' => 'followsdtEventsCustomer'
									)
							)
						),
						'show_follow_sdt_events_customer' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/show_follow_sdt_events_customer[/:action][/:id]',
									'constraints' => array (
											'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Index',
											'action' => 'showfollowsdtEventsCustomer'
									)
							)
						),
						'show_follow_sdt_comment_customer' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/show_follow_sdt_comment_customer[/:action][/:id]',
									'constraints' => array (
											'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Index',
											'action' => 'showfollowsdtCommentCustomer'
									)
							)
						),
						'check_Unique_CodeRapid_Tg' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/check_Unique_CodeRapid_Tg[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'checkUniqueCodeRapidTg'
										)
								)
						),
						'get_form_edit_order_frs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_edit_order_frs[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Fournisseur',
												'action' => 'formeditorderfrs'
										)
								)
						),
						//Goodies
						'get_plupload_goodies'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_plupload_goodies',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'pluploadgoodies'
										)
								)
						),
						'upload_goodies'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/upload_goodies',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'uploadGoodies'
										)
								)
						),
						'reactjs'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/reactjs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'reactjs'
										)
								)
						),
						'sdt_stats_refus_devis'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_stats_refus_devis',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsRefusDevis'
										)
								)
						),
						'sdt_stats_Frs_rfq_annulation'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_stats_Frs_rfq_annulation',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsFrsRfqAnnulation'
										)
								)
						),
						'get_Global_ConfigTgProduit_ForInputRequired' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_Global_ConfigTgProduit_ForInputRequired[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getGlobalConfigTgProduitForInputRequired'
										)
								)
						),
						//Web socket controller
						'ws_chat_index'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/chat_index',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Websocket',
												'action' => 'chat'
										)
								)
						),
						'ws_notification_index'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/notification_index',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Websocket',
												'action' => 'notification'
										)
								)
						),
						'ws_chat_emit'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/chat_emit',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Websocket',
												'action' => 'emit'
										)
								)
						),
						//Api app quiz
						'app_qs_get_questions'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/qs_get_questions',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'getQuestionsQuiz'
										)
								)
						),
						'app_qs_get_answer'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/qs_get_answer',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'getAnswerQuiz'
										)
								)
						),
						'qz_satisfaction' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/satisfaction/:idT/:token',
										'constraints' => array (
												'idT' => '[0-9]*',
												'token' => '.*?',//token
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formsatisfaction'
										)
								)
						),
						'qz_get_infos_user'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_infos_user',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'satisfactioninfosvue'
										)
								)
						),
						'qz_start_quiz'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/start_quiz',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'quizquestions'
										)
								)
						),
						//Liste des testes passé
						'qz_questionnaires'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/questionnaires',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'listtest'
										)
								)
						),
						//sdtDTests
						/*''=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_tests',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtDTests'
										)
								)
						),*/
						
						'qz_sdt_tests' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_tests[/:action][/:idC]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idC' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtDTests'
										)
								)
						),
						'qz_get_modal_result_test' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_modal_result_test[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'modaltestresult'
										)
								)
						),
						'qz_get_qthemes'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_qthemes',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'getQthemes'
										)
								)
						),
						//get_stats_theme
						'qz_get_stats_theme' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_stats_theme[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'statstheme'
										)
								)
						),
						'qz_sdt_servey' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_servey[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtServey'
										)
								)
						),
						//get_form_invitation
						'qz_get_form_invitation' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_invitation[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'forminvitation'
										)
								)
						),
						//form_invitation_processing
						'qz_form_invitation_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_invitation_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formInvitationProcessing'
										)
								)
						),
						//sdt_invitations
						'qz_sdt_invitations' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_invitations[/:action][/:idC]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'idC' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtInvitations'
										)
								)
						),						
						'qz_get_modal_details_invitation' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_modal_details_invitation[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'modaldetailsinvitation'
										)
								)
						),
						'get_form_multi_invitation'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_form_multi_invitation',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formmultipleinvitation'
										)
								)
						),
						'form_multi_invitation_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_multi_invitation_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'formMultiInvitationProcessing'
										)
								)
						),
						'questions_datatable' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/questions_datatable[/:idTh]',
										'constraints' => array (
												'idTh' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtQuestions'
										)
								)
						),
						'qz_serveys'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/serveys',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'configservys'
										)
								)
						),
						'qz_get_form' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/qz_get_form[/:t]',
										'constraints' => array (
											't' => '[0-9]+'
										),
										'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Flipbook',
											'action' => 'qform'
										)
								)
						),
						'qz_sdt_taux' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_taux[/:id]',
										'constraints' => array (
											'id' => '[0-9]+'
										),
										'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Flipbook',
											'action' => 'sdtTaux'
										)
								)
						),
						'export_clients' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/export_clients',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'exportClients'
										)
								)
						),
						'follow_relation' => array (
							'type' => 'segment',
							'options' => array (
									'route' => '/follow_relation[/:action][/:id]',
									'constraints' => array (
											'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
											'id' => '[0-9]+'
									),
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Crm',
											'action' => 'followrelation'
									)
							)
						),
						'form_client' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_client[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formclient'
										)
								)
						),
						'form_newclient_processing' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_newclient_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formNewclientProcessing'
										)
								)
						),
						'get_options' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_options[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'getOptions'
										)
								)
						),
						'get_experts'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_experts',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'getExperts'
										)
								)
						),
						'new_client'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/new_client',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'newclient'
										)
								)
						),
						'check_exist_siret'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/check_exist_siret',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'checkExistSiret'
										)
								)
						),
						'get_form_new_adress'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_new_adress[/:action][/:id][/:idC]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												'idC' => '[0-9]*',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formnewadress'
										)
								)
						),
						'get_form_new_contact'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_form_new_contact[/:action][/:id][/:idC]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]*',
												'idC' => '[0-9]*',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formnewcontact'
										)
								)
						),
						
						'check_client_exist'=> array (
							'type' => 'literal',
							'options' => array (
									'route' => '/check_client_exist',
									'defaults' => array (
											'__NAMESPACE__' => 'Admin\Controller',
											'controller' => 'Crm',
											'action' => 'checkClientExist'
									)
							)
					),
						'form_new_contact_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_new_contact_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formNewContactProcessing'
										)
								)
						),
						'delete_contact_general' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_contact_general',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'deleteContactGeneral'
										)
								)
						),
						'delete_doublon_user'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_doublon_user',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'deleteDoublonAcountUser'
										)
								)
						),
						'sdt_events_customer' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_events_customer[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'sdtEventsCustomer'
										)
								)
						),
						//Synchro auto bat
						'run_script_auto_bat'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/run_script_auto_bat',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'synchroBat'
										)
								)
						),
						'representatives'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/representatives',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'listrepresentatives'
										)
								)
						),
						//sdt_representatives
						'sdt_representatives'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_representatives',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'sdtRepresentatives'
										)
								)
						),
						'form_representative' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_representative[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formrepresentative'
										)
								)
						),
						'form_representative_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_representative_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formRepresentativeProcessing'
										)
								)
						),
						'delete_rep'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_rep',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'deleteRepresentative'
										)
								)
						),
						'gestion_catalogues'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/gestion_catalogues',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'gestioncatalogues'
										)
								)
						),
						'sdt_catalogues_produits'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_catalogues_produits',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtCataloguesProduits'
										)
								)
						),
						'form_cat' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_cat[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formcatalogue'
										)
								)
						),
						//getParentsCatalogue
						'get_parents_cat' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_parents_cat[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getParentsCatalogue'
										)
								)
						),
						'form_catalogue_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_catalogue_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formCatalogueProcessing'
										)
								)
						),
						'form_association_products' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_association_products[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'formassociationproducts'
										)
								)
						),
						//
						'sdt_Produits_For_Association_Catalogue' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_Produits_For_Association_Catalogue[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtProduitsForAssociationCatalogue'
										)
								)
						),
						'sdt_Produits_Catalogue' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_Produits_Catalogue[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'sdtProduitsCatalogue'
										)
								)
						),
						//getJsonCatalogues
						'load_json_catalogues' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/load_json_catalogues[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getJsonCatalogues'
										)
								)
						),
						//getJsonFamilies
						'load_json_families' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/load_json_families[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Catalogue',
												'action' => 'getJsonFamilies'
										)
								)
						),
						//update_prices_quote
						'update_prices_quote'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/update_prices_quote',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'updatePricesQuote'
										)
								)
						),
						//getrfqoffresfrs
						'get_rfq_offres_frs' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_rfq_offres_frs[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'getrfqoffresfrs'
										)
								)
						),
						'send_mail' => array (
								'type' => 'literal',
								'options' => array (
										'route' => '/send_mail',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'sendMail'
										)
								)
						),
						//generatePochetteDevis
						'generate_pochette_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/generate_pochette_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'generatePochetteDevis'
										)
								)
						),
						'generate_pochette_devis2' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/generate_pochette_devis2[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'generatePochetteDevis2'
										)
								)
						),
						//Télécharger le bon a tirer
						'download_bat' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/download_bat[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'downloadFileBat'
										)
								)
						),
						'agenda_commandes'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/agenda_commandes',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'viewagendacommandes'
										)
								)
						),
						'get_jobs_fullcalendar'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_jobs_fullcalendar',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'getJobsFullcalendar'
										)
								)
						),
						'maj_jobs_dateexpedition'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/maj_jobs_dateexpedition',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'majDateExpeditionJobs'
										)
								)
						),
						'mobile_apps'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/mobile_apps',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'mobileapps'
										)
								)
						),
						//sdt_history_mobile_apps
						'sdt_history_mobile_apps'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_history_mobile_apps',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'sdtHistoryMobileApps'
										)
								)
						),
						'get_modal_details_mailapps' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_modal_details_mailapps[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Flipbook',
												'action' => 'modaldetailsmailapps'
										)
								)
						),
						'get_form_app'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/get_form_app',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Index',
												'action' => 'formappcalculepoids'
										)
								)
						),
				    'get_hd_news'=> array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_hd_news',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'News',
				                'action' => 'Index'
				            )
				        )
				    ),
					'iwhd_rating_mobile_app'=> array (
								'type' => 'segment',
								'options' => array (
										'route' => '/iwhd_rating_mobile_app[/:action][/:t][/:key]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]+',
												'key' => '[a-f0-9]{32}',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'iWeightHdRatingMobileApp'
										)
								)
					),
					'sdt_teams'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_teams',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'sdtTeams'
										)
								)
					),
					'form_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_team[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formteam'
										)
								)
					),
					'form_team_processing'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/form_team_processing',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formTeamProcessing'
										)
								)
					),
					//deleteTeam
					'delete_team'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_team',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'deleteTeam'
										)
								)
					),
					//form_add_to_team
					'form_add_to_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_add_to_team[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'formaddtoteam'
										)
								)
					),
					'sdt_rep_to_associate'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/sdt_rep_to_associate',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'sdtRepToAssociate'
										)
								)
					),
					'get_list_reps' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_list_reps[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'listreps'
										)
								)
					),
					//sdt_ls_reps
					'sdt_ls_reps' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_ls_reps[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'sdtLsReps'
										)
								)
					),
					'delete_member_from_team'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_member_from_team',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Crm',
												'action' => 'deleteMemberFromTeam'
										)
								)
					),
					//vuequantitesvariantes
					'get_vue_quantites_variantes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_vue_quantites_variantes[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'vuequantitesvariantes'
										)
								)
					),
					'sdt_qtes_variantes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_qtes_variantes[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sdtQtesVariantes'
										)
								)
					),
						'delete_qtes_vars'=> array (
								'type' => 'literal',
								'options' => array (
										'route' => '/delete_qtes_vars',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'deleteQtesVars'
										)
								)
						),
						'sdt_stats_team_cmd_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_team_cmd_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsTeamCommandesCom'
										)
								)
						),
						'get_stats_list_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_stats_list_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'statslistrepsbyteam'
										)
								)
						),
						'sdt_stats_ls_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_ls_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsComByTeam'
										)
								)
						),
						'sdt_stats_team_devis_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_team_devis_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsTeamDevisCom'
										)
								)
						),
						'get_stats_devis_list_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_stats_devis_list_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'statsdevislistrepsbyteam'
										)
								)
						),
						'sdt_stats_devis_ls_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_devis_ls_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsDevisByTeam'
										)
								)
						),
						'source_stats_ca_amchart_team' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/source_stats_ca_amchart_team',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sourceStatsCaAmchartByTeam'
										)
								)
						),
						'form_edit_multiqtes' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/form_edit_multiqtes[/:action][/:id][/:idD][/:isNew]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												'idD' => '[0-9]+',
												'isNew' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'formeditmultiqtes'
										)
								)
						),
						'get_qtes_vars_for_accept' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_qtes_vars_for_accept[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'qtesvarsforaccept'
										)
								)
						),
						//get_recap_stats_list_reps_by_team
						'get_recap_stats_list_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_recap_stats_list_reps_by_team[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'recapstatslistrepsbyteam'
										)
								)
						),
						//sdt_recap_stats_ls_reps_by_team
						'sdt_recap_stats_ls_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_recap_stats_ls_reps_by_team[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtRecapStatsLsRepsByTeam'
										)
								)
						),
						'sdt_clients_files_devis' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_clients_files_devis[/:action][/:id]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sdtClientsFilesDevis'
										)
								)
						),
						
						'sdt_stats_team_fact_com' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_team_fact_com[/:action][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												't' => '[0-9]*'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtStatsTeamFactCom'
										)
								)
						),
						
						'get_stats_fact_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/get_stats_fact_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'statsfacturationrepsbyteam'
										)
								)
						),
						//sdt_stats_ls_fact_reps_by_team
						'sdt_stats_ls_fact_reps_by_team' => array (
								'type' => 'segment',
								'options' => array (
										'route' => '/sdt_stats_ls_fact_reps_by_team[/:action][/:id][/:t]',
										'constraints' => array (
												'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
												'id' => '[0-9]+',
												't' => '[0-9]+'
										),
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Statistique',
												'action' => 'sdtstatslsfactrepsbyteam'
										)
								)
						),
						//sendMailNotificationsOffresPrixFrs
						'send_mail_notifications_offres_prix_frs' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/send_mail_notifications_offres_prix_frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'sendMailNotificationsOffresPrixFrs'
										)
								)
						),
						'relance_Devis_DemandesPrix_Frs' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/relance_Devis_DemandesPrix_Frs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Devis',
												'action' => 'relanceDevisDemandesPrixFrs'
										)
								)
						),
						//
						'relance_jobs_frs_retard_livraison' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/relance_jobs_frs_retard_livraison',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'Commande',
												'action' => 'relanceJobsFrsRetardLivraison'
										)
								)
						),
						//getApiJobs
						'api_jobs' => array (
								'type' => 'Literal',
								'options' => array (
										'route' => '/api_jobs',
										'defaults' => array (
												'__NAMESPACE__' => 'Admin\Controller',
												'controller' => 'ApiRest',
												'action' => 'getApiJobs'
										)
								)
						),
				    
				    //getApiChildrenAction
				    
				
				   'api_child' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_child',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiChildren'
				            )
				        )
				    ),
				    
				    
				    
				    'api_top_catgorie' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_top_catgorie',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyTopCategorie'
				            )
				        )
				    ),
				    
				    
				    'api_last_realisation' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_last_realisation',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiLastRealisation'
				            )
				        )
				    ),
				    
				    
				    
				    
				    'api_last_vente' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_last_vente',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getLastVente'
				            )
				        )
				    ),
				    
				    'api_get_my_products' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_get_my_products',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getMyProducts'
				            )
				        )
				    ),
				    
				    
				    
				    
				    'api_recommande_by_client' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_recommande_by_client',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getRecommandationClient'
				            )
				        )
				    ),
				    
				    
				    'api_all_my_commandes' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_all_my_commandes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getAllMyCommandes'
				            )
				        )
				    ),
				    
				    
				    
				    
				    
				    'get_global_config_for_produit' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_global_config_for_produit[/:action][/:id][/:t]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                't' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Devis',
				                'action' => 'getProductAllElements'
				            )
				        )
				    ),
				    
				    
				    'get_product_elements' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_product_elements[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]*',
				                't' => '[0-9]*'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiProductElements'
				            )
				        )
				    ),
				    
				    
				    
				    
				     /*'api_child' => array (
    				     'type' => 'segment',
    				     'options' => array (
        				     'route' => '/api_child[/:idParent]',
        				     'constraints' => array (
        				     'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
        				     'id' => '[0-9]+'
        				     ),
        				     'defaults' => array (
            				     '__NAMESPACE__' => 'Admin\Controller',
            				     'controller' => 'ApiRest',
            				     'action' => 'getApiChildren'
        				     )
    				     )
				     ),*/
				    
				    
				    
				    //getApiLastChildProducts
				    
				    'api_child_products' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_child_products',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiLastChildProducts'
				            )
				        )
				    ),
				    
				    //getApiLastChild
				    
				    'api_last_child' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_last_child',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiLastChild'
				            )
				        )
				    ),
				    
				    
				    /*'api_last_child' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/api_last_child[/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiLastChild'
				            )
				        )
				    ),*/
				    
				    
				    
				    
				   
				    
				    
						//getApiQuotes
				    'api_quotes' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_quotes',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiQuotes'
				            )
				        )
				    ),
				    
				    //getMyProfil
				    
				    'api_user_profil' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_user_profil',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getMyProfil'
				            )
				        )
				    ),
				    
				    
				    'api_get_promotions' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_get_promotions',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiPromotion'
				            )
				        )
				    ),
				    
				    
				    
				    
				    //getMyCommercial
				    'api_my_commercial' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_commercial',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyCommercial'
				            )
				        )
				    ),
				    
				    
				    
				    //getFamille
				    'api_familles' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_familles',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiFamille'
				            )
				        )
				    ),
				    //getApiMyJobsAction
				    
				    'api_my_jobs' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_jobs',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyJobs'
				            )
				        )
				    ),
				    
				    
				    //getApiJobsEnCoursAction
				    
				    'api_my_jobs_encours' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_jobs_encours',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiJobsEnCours'
				            )
				        )
				    ),
				    
				    //GenerateTacheDmdPrixAction
				    
				    'tache_dmd_prix' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/tache_dmd_prix',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'GenerateTacheDmdPrix'
				            )
				        )
				    ),
				    
				
				    
				    
				    //getApiMyStatistiqueCommandes
				    
				    'api_my_statistique_commande' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_commande',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueCommande'
				            )
				        )
				    ),
				    
				    
				    
				    'api_my_statistique_terminer' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_terminer',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueTerminer'
				            )
				        )
				    ),
				    
				    'api_my_statistique_experider' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_experider',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueExpedier'
				            )
				        )
				    ),
				    
				    
				    'api_my_statistique_encours' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_encours',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueEncours'
				            )
				        )
				    ),
				    
				    
				    'api_my_statistique_production' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_production',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueEnproduction'
				            )
				        )
				    ),
				    
				    
				    'api_my_statistique_enregistrer' => array (
				        'type' => 'Literal',
				        'options' => array (
				            'route' => '/api_my_statistique_enregistrer',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'ApiRest',
				                'action' => 'getApiMyStatistiqueSavedQuotes'
				            )
				        )
				    ),
				    'get_currencies'=> array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_currencies',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Crm',
				                'action' => 'getCurrencies'
				            )
				        )
				    ),
				    'get_customer_currency' => array (
				        'type' => 'segment',
				        'options' => array (
				            'route' => '/get_customer_currency[/:action][/:id]',
				            'constraints' => array (
				                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
				                'id' => '[0-9]+'
				            ),
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Devis',
				                'action' => 'getCustomerCurrency'
				            )
				        )
					),
					'sdt_currencies' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/sdt_currencies',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'sdtCurrencies'
								)
						)
					),
				    'get_form_currency'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_form_currency[/:action][/:id]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formcurrency'
								)
						)
					),
					'form_currency_processing' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/form_currency_processing',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formcurrencyprocessing'
								)
						)
					),
					'call_api_wc'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/call_api_wc[/:action][/:idwc]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'idwc' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Commande',
										'action' => 'callApiWc'
								)
						)
					),
					///sdt_wc_settings
					'sdt_wc_settings' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/sdt_wc_settings',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'sdtWcSettings'
								)
						)
					),
					'get_form_wc_settings'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_form_wc_settings[/:action][/:id]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formwcsetting'
								)
						)
					),
					'get_json_selects_wc_settings'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_json_selects_wc_settings[/:action][/:param]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'param' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'getJsonSelectsWcSettings'
								)
						)
					),
					'form_wc_settings_processing' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/form_wc_settings_processing',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formWcSettingsProcessing'
								)
						)
					),
					'sdt_wc_products' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/sdt_wc_products',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'sdtwcProducts'
								)
						)
					),
					'get_json_project_managers'=> array (
				        'type' => 'literal',
				        'options' => array (
				            'route' => '/get_json_project_managers',
				            'defaults' => array (
				                '__NAMESPACE__' => 'Admin\Controller',
				                'controller' => 'Crm',
				                'action' => 'getJsonProjectManagers'
				            )
				        )
					),
					'get_form_wc_qte_prix'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_form_wc_qte_prix[/:action][/:id]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formwcqteprix'
								)
						)
					),
					//form_wc_qte_prix_processing
					'form_wc_qte_prix_processing' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/form_wc_qte_prix_processing',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formWcQtePrixProcessing'
								)
						)
					),
					'import_xls_wc' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/import_xls_wc',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'importXlsWc'
								)
						)
					),
					'export_xls_wc' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/export_xls_wc',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'exportWc'
								)
						)
					),
					//sdt_project_managers
					'sdt_project_managers' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/sdt_project_managers',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'sdtProjectManagers'
								)
						)
					),
					'get_form_project_manager'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/get_form_project_manager[/:action][/:id]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'id' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'getformprojectmanager'
								)
						)
					),
					'form_project_manager_processing' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/form_project_manager_processing',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Index',
										'action' => 'formProjectManagerProcessing'
								)
						)
					),
					'associate_jobs_invoices_from_xls' => array (
						'type' => 'literal',
						'options' => array (
								'route' => '/associate_jobs_invoices_from_xls',
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Commande',
										'action' => 'associateJobsInvoicesFromXls'
								)
						)
					),
					'vue_quote_history' => array (
						'type' => 'segment',
						'options' => array (
								'route' => '/vue_quote_history[/:action][/:idcustomer][/:idProduct]',
								'constraints' => array (
										'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
										'idcustomer' => '[0-9]+',
										'idProduct' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Devis',
										'action' => 'vuequotehistory'
								)
						)
					),
					'sdt_quotes_by_customer'=> array (
						'type' => 'segment',
						'options' => array (
								'route' => '/sdt_quotes_by_customer[/:idcustomer][/:idProduct]',
								'constraints' => array (
									'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
									'idcustomer' => '[0-9]+',
									'idProduct' => '[0-9]+'
								),
								'defaults' => array (
										'__NAMESPACE__' => 'Admin\Controller',
										'controller' => 'Devis',
										'action' => 'sdtquotesbycustomer'
								)
						)
					),
				)
				 
		),

		'service_manager' => array(
				'abstract_factories' => array(
						'Zend\Cache\Service\StorageCacheAbstractServiceFactory',
						'Zend\Log\LoggerAbstractServiceFactory',
				),
				'factories' => array(
						'translator' => 'Zend\Mvc\Service\TranslatorServiceFactory',
				),
		),

		'translator' => array(
				'locale' => 'fr_FR',
				'translation_file_patterns' => array(
						array(
								'type'     => 'gettext',
								'base_dir' => __DIR__ . '/../language',
								'pattern'  => '%s.mo',
						),
				),
		),

		'view_manager' => array (
				'display_not_found_reason' => true,
				'display_exceptions'       => true,
				'doctype'                  => 'HTML5',
				'not_found_template'       => 'error/404',
				'exception_template'       => 'error/index',
				'template_map' => array(
						'layout/layout'           => __DIR__ . '/../view/layout/layout.phtml',
						'navigation_bo_mywebtoprint' => __DIR__ . '/../view/navigation/navigation.phtml',
						'footer_app'           => __DIR__ . '/../view/layout/footer-app.phtml',
						'application/index/index' => __DIR__ . '/../view/application/index/index.phtml',
						'error/404'               => __DIR__ . '/../view/error/404.phtml',
						'error/index'             => __DIR__ . '/../view/error/index.phtml',
						'template_mail' => __DIR__ . '/../view/mail-templates/layout.phtml',
						'template_mail_newsletter' => __DIR__ . '/../view/mail-templates/layout_newsletter.phtml',
				),
				'template_path_stack' => array (
						'admin' => __DIR__ . '/../view' 
				),
				'strategies' => array (
						'ViewJsonStrategy' 
				) 
		),
		
		'module_config' => array (
				'upload_location' => 'uploads/documents',
				'excel_location' => 'public/export',
				'avatar_location' => 'public/img',
				'path_depot_pdf_facture' => 'ressources_myhd/PDF_PRINT/FACTURE'
		),

		'controller_plugins' => array (
				'invokables' => array (
					 	'AdminTools' => 'Admin\Tools\AdminTools',
				        'PdftopngTools'=>'Admin\Tools\PdftopngTools',
				        'OrderTools'=>'Admin\Tools\OrderTools',
						'CatalogueTools'=>'Admin\Tools\CatalogueTools',
				    	'SignatureTools'=>'Admin\Tools\SignatureTools',
						'VtigerTools'=>'Admin\Tools\VtigerTools',
						'StatistiquesTools'=>'Admin\Tools\StatistiquesTools',
				)
		),

		/**
		 * La configuration doctrine pour le module Admin
		 */
		'doctrine' => array (
			'driver' => array (
					__NAMESPACE__ . '_driver' => array (
							'class' => 'Doctrine\ORM\Mapping\Driver\AnnotationDriver',
							'cache' => 'array',
							'paths' => array (
									__DIR__ . '/../src/' . __NAMESPACE__ . '/Entity'
							)
					),
					'orm_default' => array (
							'drivers' => array (
									__NAMESPACE__ . '\Entity' => __NAMESPACE__ . '_driver'
							)
					)
			),
			'authentication' => array (
				'orm_default' => array (
					'object_manager' => 'Doctrine\ORM\EntityManager',
					'identity_class' => 'Admin\Entity\User',
					'identity_property' => 'loginuser',
					'credential_property' => 'passworduser',
					'credential_callable' => function (User $user, $passwordGiven) {
						if ($user->getPassworduser () == sha1 ( $passwordGiven ) || $user->getPassworduser () ==  $passwordGiven ) {
							return true;
						}
						return false;
					}
				)
			)
		)
);
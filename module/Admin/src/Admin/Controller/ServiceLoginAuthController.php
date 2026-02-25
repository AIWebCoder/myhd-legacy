<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Zend\Session\Container;
use Exception;
use Admin\Entity\User;

class ServiceLoginAuthController extends AbstractActionController {
	protected $storage;
	protected $authservice;
	protected $em = null;
	
	/**
	 * getEntityManager
	 */
	
	 public function getEntityManager() {
		if (null === $this->em) {
			$this->em = $this->getServiceLocator ()->get ( 'doctrine.entitymanager.orm_default' );
		}
		return $this->em;
	}
	
	public function getAuthService() {
		if (! $this->authservice) {
			$this->authservice = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		}
		return $this->authservice;
	}
	public function getSessionStorage() {
		if (! $this->storage) {
			$this->storage = $this->getServiceLocator ()->get ( 'Admin\Model\MyAuthStorage' );
		}
		return $this->storage;
	}
	
	/**
	 * Formulaire de login
	 *
	 * {@inheritDoc}
	 *
	 * @see \Zend\Mvc\Controller\AbstractActionController::indexAction()
	 */
	
	 public function indexAction() {
		$this->getSessionStorage ()->forgetMe ();
		$this->getAuthService ()->clearIdentity ();
		
		$config = $this->getServiceLocator ()->get ( 'config' );
		$isPreProd = $config ['module_config'] ['is_preprod'];
		
		return (new ViewModel (array(
            'isPreProd' => $isPreProd
        )))->setTerminal ( true );
	}
	/**
	 * Formulaire de login
	 *
	 * {@inheritDoc}
	 *
	 * @see \Zend\Mvc\Controller\AbstractActionController::indexAction()
	 */
	
	 public function autologinAction() {
		$redirect = "login";
		$tokenUser = $this->getEvent ()->getRouteMatch ()->getParam ( 'token' );
		$idcommande = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idcommande' );
		if ($tokenUser != null) {
			
			// $users = $this->getEntityManager ()->find ( 'Admin\Entity\User', $tokenUser );
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.tokenbat like :values' )->setParameter ( 'values', $tokenUser )->setMaxResults ( 1 );
			// $user = new User ();
			$users = $qb->getQuery ()->getResult ();
			
			if (count ( $users ) > 0) {
				$user = $users [0];
				// check authentification
				$this->getAuthService ()->getAdapter ()->setIdentity ( $user->getLoginuser () )->setCredential ( $user->getPassworduser () );
				$result = $this->getAuthService ()->authenticate ();
				if ($result->isValid ()) {
					// redirect to home route, Todo: remember orginal route and redirect there after authentification
					$authenticationService = new AuthenticationService ();
					$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
					$loggedUser = $authenticationService->getIdentity ();
					// Si le user est blocker
					if ($loggedUser->getIsactiveuser () != 0) {
						$redirect = 'Dashboard';
						$rankUser = $loggedUser->getRankuser ();
						// Last login date
						
						$this->getEntityManager ()->persist ( $loggedUser );
						$this->getEntityManager ()->flush ();
						switch ($rankUser) {
							
							case 0 :
								{
									if ($idcommande > 0) {
										// $redirect = 'commande/'.$idcommande;
										return $this->redirect ()->toRoute ( 'commande', array (
												'controller' => 'Commande',
												'action' => 'formcommande',
												'id' => $idcommande 
										) );
									} else {
										$redirect = 'commandes';
									}
									break;
								}
							case 3 :
								{
									if ($idcommande > 0) {
										// $redirect = 'commande/'.$idcommande;
										return $this->redirect ()->toRoute ( 'commande', array (
												'controller' => 'Commande',
												'action' => 'formcommande',
												'id' => $idcommande 
										) );
									} else {
										$redirect = 'commandes';
									}
									
									break;
								}
							case 11 :
								{
									
									$redirect = 'commandes';
									
									break;
								}
						}
						// $this->getSessionStorage ()->write ( $data ['login'] );
						$responseJson = array (
								'success' => true,
								'redirect' => $redirect 
						);
					}
				}
			}
		}
		return $this->redirect ()->toRoute ( $redirect );
	}
	
	/**
	 * Formulaire de login operator
	 *
	 * {@inheritDoc}
	 *
	 * @see \Zend\Mvc\Controller\AbstractActionController::indexAction()
	 */
	
	 public function connexionAction() {
		return (new ViewModel ())->setTerminal ( true );
	}
	
	/**
	 * La fonction authenticate
	 */
	
	// public function authenticateAction() {
	//     header('Access-Control-Allow-Headers: *');
	//     header("Access-Control-Allow-Origin: *");
	//     header('Access-Control-Allow-Methods:  POST, GET');
	    
	//     $redirect = "login";
	//     $success=false;
	//     $rankUser=0;
	//     $idUser=0;
	//     $url_ecatalogue='';
	    
	//     $request = $this->getRequest ();
	//     $dataUser = array ();
	//     if ($request->isPost ()) {
	//         $data = $this->getRequest ()->getPost ();
	//         // check authentification
	//         $this->getAuthService ()->getAdapter ()->setIdentity ( $data ['login'] )->setCredential ( $data ['password'] );
	//         $result = $this->getAuthService ()->authenticate ();
	//         if ($result->isValid ()) {
	//             // redirect to home route, Todo: remember orginal route and redirect there after authentification
	//             $authenticationService = new AuthenticationService ();
	//             $authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
	//             $loggedUser = $authenticationService->getIdentity ();
	//             // Si le user est blocker
	//             if ($loggedUser->getIsactiveuser () != 0) {
	//                 $idUser=$loggedUser->getIduser();
	//                 $rankUser = $loggedUser->getRankuser ();
	//                 if ($loggedUser->getRankuser () == 0 && $loggedUser->getIduser() == 3906) {
	//                    //$redirect = '/cd6e6efa.ngrok.io/?id='.$idUser;
	//                 	$config = $this->getServiceLocator ()->get ( 'config' );
	//                 	$url_ecatalogue = $config ['module_config'] ['url_ecatalogue'];
	                	
	//                    $redirect = $url_ecatalogue.'/?id='.$idUser;
	//                 }else{
	//                     $redirect = 'index';
	//                 }
	//                 $this->getSessionStorage ()->write ( $data ['login'] );
	//                 // Last login date
	//                 $loggedUser->setDatelastloginuser ( time () );
	//                 $this->getEntityManager ()->persist ( $loggedUser );
	//                 $this->getEntityManager ()->flush ();
	//                 $success=true;
	//             }
	//         }
	//     }
	//     $responseJson = array (
	//         'success' => $success,
	//         'redirect' => $redirect,
	//         'idUser' => $idUser,
	//     	'username' => $idUser,
	//     	'rankUser' => $rankUser,
	//     	'url_ecatalogue'=>$url_ecatalogue
	//     );
	    
	//     return new JsonModel ( $responseJson );
	// }
	public function authenticateAction() {
		header('Access-Control-Allow-Headers: *');
		header("Access-Control-Allow-Origin: *");
		header('Access-Control-Allow-Methods:  POST, GET');
	
		$logFile = __DIR__ . '/../../../../../public/log/servic_log.log';
	
		$redirect = "login";
		$success = false;
		$rankUser = 0;
		$idUser = 0;
		$url_ecatalogue = '';
	
		$request = $this->getRequest();
		$dataUser = array();
	
		try {
			file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] authenticateAction called\n", FILE_APPEND);
	
			if ($request->isPost()) {
				$data = $this->getRequest()->getPost();
	
				file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] POST data received: " . json_encode($data) . "\n", FILE_APPEND);
	
				$this->getAuthService()->getAdapter()
					->setIdentity($data['login'])
					->setCredential($data['password']);
	
				$result = $this->getAuthService()->authenticate();
	
				if ($result->isValid()) {
					file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Authentication successful for user: {$data['login']}\n", FILE_APPEND);
	
					$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
					$loggedUser = $authenticationService->getIdentity();
	
					if ($loggedUser->getIsactiveuser() != 0) {
						$idUser = $loggedUser->getIduser();
						$rankUser = $loggedUser->getRankuser();
	
						file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] User ID: $idUser | Rank: $rankUser is active\n", FILE_APPEND);
	
						if ($rankUser == 0 && $idUser == 3906) {
							$config = $this->getServiceLocator()->get('config');
							$url_ecatalogue = $config['module_config']['url_ecatalogue'];
							$redirect = $url_ecatalogue . '/?id=' . $idUser;
	
							file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Redirecting special user $idUser to $redirect\n", FILE_APPEND);
						} else {
							$redirect = 'index';
							file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Redirecting user $idUser to $redirect\n", FILE_APPEND);
						}
	
						$this->getSessionStorage()->write($data['login']);
	
						// Last login date
						$loggedUser->setDatelastloginuser(time());
						$this->getEntityManager()->persist($loggedUser);
						$this->getEntityManager()->flush();
	
						$success = true;
						file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Last login updated for user $idUser\n", FILE_APPEND);
					} else {
						file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] User {$data['login']} is blocked\n", FILE_APPEND);
					}
				} else {
					file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Authentication FAILED for user: {$data['login']}\n", FILE_APPEND);
				}
			} else {
				file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] No POST request received\n", FILE_APPEND);
			}
		} catch (\Exception $e) {
			file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] ERROR: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString() . "\n", FILE_APPEND);
		}
	
		$responseJson = array(
			'success' => $success,
			'redirect' => $redirect,
			'idUser' => $idUser,
			'username' => $idUser,
			'rankUser' => $rankUser,
			'url_ecatalogue' => $url_ecatalogue
		);
	
		file_put_contents($logFile, "[".date("Y-m-d H:i:s")."] Response: " . json_encode($responseJson) . "\n", FILE_APPEND);
	
		return new JsonModel($responseJson);
	}
	
	public function connexionmyehcgAction() {
		$idUser = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$redirect = "login";
		
		$request = $this->getRequest ();
		
		// if ($request->isPost ()) {
		// $data = $this->getRequest ()->getPost ();
		
		if ($idUser > 0) {
			
			$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
			// $user = new User ();
			if ($user) {
				// check authentification
				$this->getAuthService ()->getAdapter ()->setIdentity ( $user->getLoginuser () )->setCredential ( $user->getPassworduser () );
				$result = $this->getAuthService ()->authenticate ();
				if ($result->isValid ()) {
					// redirect to home route, Todo: remember orginal route and redirect there after authentification
					$authenticationService = new AuthenticationService ();
					$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
					$loggedUser = $authenticationService->getIdentity ();
					// Si le user est blocker
					if ($loggedUser->getIsactiveuser () != 0) {
						$redirect = 'Dashboard';
						$rankUser = $loggedUser->getRankuser ();
						switch ($rankUser) {
							case 10 :
								$redirect = 'suivi_postes';
								break;
						}
						$this->getSessionStorage ()->write ( $data ['login'] );
						$responseJson = array (
								'success' => true,
								'redirect' => $redirect 
						);
					}
				}
			}
		}
		// }
		
		return $this->redirect ()->toRoute ( $redirect );
	}
	
	public function forgotpasswordAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$configs = $this->getServiceLocator ()->get ( 'config' );
			//Infos ste
			$company_name=$configs ['site_config'] ['name'];
			$company_adress_l_1=$configs ['site_config'] ['adresse_l_1'];
			$company_adress_l_2=$configs ['site_config'] ['adresse_l_2'];
			$company_tel=$configs ['site_config'] ['tel'];
			// Récupérer le user by email
			$user = new User ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.emailuser = :emailuser' )->setParameter ( 'emailuser', $data_posted ['email'] );
			$query = $qb->getQuery ();
			$results = $query->getResult ();
			if (count ( $results ) > 0) {
				$user = $results [0];
				// génération du token
				$token = $admin_tools->generateToken ( 48 );
				// modification du champ token de la base de données
				try {
					$user->setToken ( $token );
					// $user->setSenddatepassword ( new \DateTime () );
					$this->getEntityManager ()->persist ( $user );
					$this->getEntityManager ()->flush ();
					$success = true;
				} catch ( Exception $e ) {
					$success = false;
				}
				// Envoyer le mail
				if ($success == true) {
					$mail_to_array = array (
							$data_posted ['email'] 
					);
					$mail_bcc_array = array (
						'lhavet@havetdigital.fr',
						'hbriere@havetdigital.fr'
					);
					$mail_subject = 'Réinitialisation du mot de passe';
					$template = 'template_mail';
					/*
					 * $data=array(
					 * 'type_mail'=>'PASSWORD',
					 * 'full_name' => $user->getFirstnameuser() . ' ' . $user->getLastnameuser(),
					 * 'link' => "http://" . $_SERVER ['HTTP_HOST'] . "/reset-password/" . $token
					 * );
					 */
					
					$newBodyMail = '';
					$datas_template = $admin_tools->getContentTemplateMail ( 'PASSWORD' );
					if (count ( $datas_template ) > 0) {
						$templateHtmlMail = $datas_template ["contentEmail"];
						$keyword = array (
								"{header_mail_img}",
								"{link}",
								"{full_name}",
								"{company_name}",
								"{company_adress_l_1}",
								"{company_adress_l_2}",
								"{company_tel}",
						);
						$keyreplace = array (
								$datas_template ["urlImage"],
								"http://" . $_SERVER ['HTTP_HOST'] . "/reset-password/" . $token,
								$user->getFirstnameuser () . ' ' . $user->getLastnameuser (),
								$company_name,
								$company_adress_l_1,
								$company_adress_l_2,
								$company_tel
						)
						;
						$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
					}
					
					if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
						$data = array (
								'body_mail' => $newBodyMail,
								'title_mail' => $mail_subject 
						);
						$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data );
					} else {
						$success = false;
					}
				}
			} else {
				$success = false;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		// exit ();
	}

	// public function resetpasswordAction() {
	// 	$token = $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
	// 	if (isset ( $token ) && ! empty ( $token )) {
	// 		$user = new User ();
	// 		$qb = $this->getEntityManager ()->createQueryBuilder ();
	// 		$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.token = :token' )->setParameter ( 'token', $token );
	// 		$query = $qb->getQuery ();
	// 		$results = $query->getResult ();
	// 		if (count ( $results ) > 0) {
	// 			$user = $results [0];
	// 			// echo $user->getEmailuser ();
	// 		} else {
	// 			return $this->redirect ()->toRoute ( 'login' );
	// 		}
	// 	}
	// 	return (new ViewModel ( array (
	// 			'user' => $user 
	// 	) ))->setTerminal ( true );
	// }


	public function resetpasswordAction() {
		$logFile = __DIR__ . '/../../../../../public/log/servic_log.log';
		$user = null;
	
		// Fetch token from URL
		$token = $this->getEvent()->getRouteMatch()->getParam('t');
	
		// Log the token immediately
		if (!empty($token)) {
			error_log("resetpasswordAction called with token: {$token}\n", 3, $logFile);
		} else {
			error_log("resetpasswordAction called with NO token\n", 3, $logFile);
			return $this->redirect()->toRoute('login');
		}
	
		try {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('u')
			   ->from('Admin\Entity\User', 'u')
			   ->where('u.token = :token')
			   ->setParameter('token', $token);
	
			$user = $qb->getQuery()->getOneOrNullResult();
	
			if (!$user) {
				error_log("No user found for token: {$token}\n", 3, $logFile);
				return $this->redirect()->toRoute('login');
			}
		} catch (\Exception $e) {
			error_log("resetpasswordAction error: " . $e->getMessage() . "\n", 3, $logFile);
			return $this->redirect()->toRoute('login');
		}
	
		return (new ViewModel(['user' => $user]))->setTerminal(true);
	}
	
	// public function updatenewpasswordAction() {
	// 	$request = $this->getRequest ();
	// 	$success = false;
	// 	if ($request->isPost ()) {
	// 		$data_posted = $request->getPost ();
	// 		$token = $data_posted ['token'];
	// 		$newpassword = $data_posted ['password'];
	// 		if (isset ( $token ) && ! empty ( $token )) {
	// 			$user = new User ();
	// 			$qb = $this->getEntityManager ()->createQueryBuilder ();
	// 			$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.token = :tokenpassword' )->setParameter ( 'tokenpassword', $token );
	// 			$query = $qb->getQuery ();
	// 			$results = $query->getResult ();
	// 			if (count ( $results ) > 0) {
	// 				$user = $results [0];
	// 				// Mettre a jour le password
	// 				try {
	// 					$user->setPassworduser ( sha1 ( $newpassword ) );
	// 					$user->setToken ( '' );
	// 					$this->getEntityManager ()->persist ( $user );
	// 					$this->getEntityManager ()->flush ();
	// 					$success = true;
	// 				} catch ( Exception $e ) {
	// 					$success = false;
	// 				}
	// 			} else {
	// 				$success = false;
	// 			}
	// 		}
	// 	}
	// 	$responseJson = array (
	// 			'success' => $success 
	// 	);
	// 	return new JsonModel ( $responseJson );
	// 	// exit ();
	// }

	public function updatenewpasswordAction() {
		$logFile = __DIR__ . '/../../../../../public/log/servic_log.log';
		$success = false;
	
		$request = $this->getRequest();
		error_log("updatenewpasswordAction called at " . date('Y-m-d H:i:s') . "\n", 3, $logFile);
	
		if ($request instanceof \Zend\Http\PhpEnvironment\Request) {
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				$token = isset($data_posted['token']) ? $data_posted['token'] : null;
				$newpassword = isset($data_posted['password']) ? $data_posted['password'] : null;
	
				error_log("Received POST data - token: " . ($token ?: 'NULL') . ", password set: " . (!empty($newpassword) ? 'YES' : 'NO') . "\n", 3, $logFile);
	
				if (!empty($token) && !empty($newpassword)) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('u')
					   ->from('Admin\Entity\User', 'u')
					   ->where('u.token = :tokenpassword')
					   ->setParameter('tokenpassword', $token);
	
					try {
						$results = $qb->getQuery()->getResult();
	
						if (count($results) > 0) {
							$user = $results[0];
							$user->setPassworduser(sha1($newpassword));
							$user->setToken('');
							$this->getEntityManager()->persist($user);
							$this->getEntityManager()->flush();
	
							$success = true;
							error_log("Password successfully updated for user ID: {$user->getIduser()}\n", 3, $logFile);
						} else {
							error_log("No user found with token: {$token}\n", 3, $logFile);
						}
					} catch (Exception $e) {
						error_log("Exception during password update: " . $e->getMessage() . "\n", 3, $logFile);
					}
				} else {
					error_log("Missing token or password in POST data\n", 3, $logFile);
				}
			} else {
				error_log("Request is not POST\n", 3, $logFile);
			}
		} else {
			error_log("Request is not an HTTP request\n", 3, $logFile);
		}
	
		return new JsonModel(['success' => $success]);
	}

	/**
	 * La fonction logout
	 */
	public function logoutAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$redirect = $this->redirect ()->toRoute ( "login" );
		if ($loggedUser->getRankuser () == 10) {
			$redirect = $this->redirect ()->toRoute ( "connexion" );
		}
		$this->getSessionStorage ()->forgetMe ();
		$this->getAuthService ()->clearIdentity ();
		$user_session = new Container ( 'user' );
		$user_session->bip_etat = null;
		$user_session->bip_code = null;
		$user_session->bip_poste = null;
		$user_session->bip_machine = null;
		
		$this->flashMessenger ()->addMessage ( "You have been logged out!" );
		return $redirect;
	}
}


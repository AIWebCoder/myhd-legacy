<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\User;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\HdConfCommission;
use Admin\Entity\Customer;
use Admin\Entity\RfqPaper;
use Admin\Entity\HdFacture;
use Admin\Entity\HdNotification;
use Admin\Entity\HdNotifUser;
use Admin\Entity\Jobstate;
use Admin\Entity\Jobstatus;
use Admin\Entity\HdFactureEtat;
use Admin\Entity\Configuration;
use Zend\Session\Container;
use Admin\Entity\HdQuote;
use Admin\Entity\HdAppNews;
use Admin\Entity\HdWcSettings;
use Admin\Entity\HdWcProductVariations;

class IndexController extends AbstractActionController {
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
	public function indexAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$nameProfil = '';
		if ($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );
		if ($loggedUser->getRankuser () != null) {
			$nameProfil = $admin_tools->getNamespaceProfil ( $loggedUser->getRankuser () );
		}
		
		$dateNow = new \DateTime ();
		$dLastDay = new \DateTime ( $dateNow->format ( 'd-m-Y' ) );
		$dLastDay->add ( new \DateInterval ( 'P1D' ) );
		
		$date2 = new \DateTime ();
		$format1 = $date2->format ( 'Y-m' );
		$dateNow2 = new \DateTime ( $format1 . '-01' );
		$dLast2 = new \DateTime ( $dateNow2->format ( 'Y-m-d' ) );
		$dLast2->add ( new \DateInterval ( 'P1M' ) );
		
		// $dateNow2=new \DateTime();
		// $dLast2=new \DateTime($dateNow2->format('Y-m-d'));
		// $dLast2->add(new \DateInterval('P1D'));
		
		// $date = new \DateTime ();
		// $format1 = $date->format ( 'Y-m' );
		// $date = new \DateTime ( $format1 . '-01' );
		// $date_first = $date->format ( 'Y-m-d' );
		// $dLast = new \DateTime ( $date_first );
		// error_log("INTERVAL1 :".$dLast->format ( 'Y-m-d' ));
		$dLast = new \DateTime ();
		$dLast->add ( new \DateInterval ( 'P1M' ) );
		$date_last = $dLast->format ( 'Y-m-d' );
		
		$format3 = '2018-11';
		$date = new \DateTime ( $format3 . '-01' );
		$date_first = $date->format ( 'Y-m-d' );
		$dateNow3 = $date;
		
		$date3 = new \DateTime ();
		$date3->add ( new \DateInterval ( 'P1M' ) );
		$format12 = $date3->format ( 'Y-m' );
		$dLast3 = new \DateTime ( $format12 . '-01' );
		
		$month_start = new \DateTime ( 'first day of this month' );
		$month_end = new \DateTime ( 'last day of this month' );
		
		$tmp_week = $admin_tools->getWeek ( date ( 'Y-m-d' ) );
		$ws = new \DateTime ( $tmp_week [0] );
		$week_start = new \DateTime ( $tmp_week [0] );
		$week_end = $ws->add ( new \DateInterval ( 'P4D' ) );
		
		return new ViewModel ( array (
				'loggedUser' => $loggedUser,
				'nameProfil' => $nameProfil,
				'dateNow' => $dateNow,
				'dateLast' => $dLast,
				'dLastDay' => $dLastDay,
				'dateNow2' => $dateNow2,
				'dateLast2' => $dLast2,
				'dateNow3' => $dateNow3,
				'dateLast3' => $dLast3,
				// Tableau de bord Fournisseur
				'month_start' => $month_start,
				'month_end' => $month_end,
				'week_start' => $week_start,
				'week_end' => $week_end 
		) );
	}
	public function userprofilAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		return new ViewModel ( array (
				'loggedUser' => $loggedUser 
		) );
	}
	public function editprofiluserAction() {
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$id = $data_posted ["USER_ID"];
			$data_user = array (
					"id" => $id,
					"genderUser" => (isset ( $data_posted ["CIVILITE"] )) ? $data_posted ["CIVILITE"] : null,
					"firstnameUser" => (isset ( $data_posted ["FIRSTNAME"] )) ? $data_posted ["FIRSTNAME"] : null,
					"lastnameUser" => (isset ( $data_posted ["LASTNAME"] )) ? $data_posted ["LASTNAME"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id_user = $admin_tools->manageUser ( $data_user );
			
			if ($tools_id_user > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function checkoldpasswordAction() {
		$idUser = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$success = false;
		if ($idUser > 0) {
			$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
			if ($user) {
				$request = $this->getRequest ();
				if ($request->isPost ()) {
					$data_posted = $request->getPost ();
					$req_password = $data_posted ['password_old'];
					$encod_password = sha1 ( $req_password );
					if ($encod_password == $user->getPassworduser ()) {
						$success = true;
					}
				}
			}
		}
		echo json_encode ( $success );
		exit ();
	}
	/**
	 * EDITION PASSWORD
	 */
	public function editpassworduserAction() {
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$id = $data_posted ["USER_ID"];
			$data_user = array (
					"id" => $id,
					"passwordUser" => (isset ( $data_posted ["password"] )) ? sha1 ( $data_posted ["password"] ) : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id_user = $admin_tools->manageUser ( $data_user );
			
			if ($tools_id_user > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	/**
	 * EDIT AVATAR USER
	 */
	public function editavataruserAction() {
		$idUser = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data_files = $request->getFiles ()->toArray ();
			if (count ( $data_files ) > 0) {
				$file_name = $data_files ['UPLOADED_FILES'] ['name'];
				$config = $this->getServiceLocator ()->get ( 'config' );
				$uploadPath = $config ['module_config'] ['avatar_location'];
				$_destinationPath = $uploadPath . '/avatar/';
				if (! file_exists ( $_destinationPath )) {
					if (! mkdir ( $_destinationPath, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
					}
				}
				$path_avatar = $_destinationPath . $file_name;
				
				$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
				$newNameImg = 'AV_' . $idUser . '_' . $file_name;
				
				$pathRootNewNameAvatar = $_destinationPath . '/' . $newNameImg;
				
				if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_avatar )) {
					if (rename ( $path_avatar, $pathRootNewNameAvatar )) {
						
						$tab = explode ( 'public/', $pathRootNewNameAvatar );
						
						$data_user = array (
								"id" => $idUser,
								"userAvatarPath" => ($tab [1]) ? base64_encode ( $tab [1] ) : null 
						);
						$tools_user = $admin_tools->manageUser ( $data_user );
						if ($tools_user != null) {
							$success = true;
						}
					}
				}
			}
		}
		
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function configsAction() {
		return new ViewModel ();
	}
	// Type de societes
	public function sourcedatatabletypesocieteAction() {
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		// new HdTypeFrs();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeFrs', 't' )->orderBy ( 't.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				// $t=new HdTypeFrs();
				
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId () . '" />';
				// <th>Code</th>
				$tabvalues [] = $t->getCode ();
				// <th>Libellé</th>
				$tabvalues [] = $t->getLabel ();
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDITTYPESOCIETE(' . $t->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$tabvalues [] = $btn_edit;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function getformtypesocieteAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = null;
		if ($id > 0) {
			$type = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeFrs', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'type' => $type 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formtypesocieteprocessingAction() {
		$request = $this->getRequest ();
		$success = true;
		$tools_id = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$data_type = array (
					"ID" => $data_posted ["ID_TYPE"],
					"CODE_TYPE" => (isset ( $data_posted ["CODE_TYPE"] )) ? $data_posted ["CODE_TYPE"] : null,
					"LABEL_TYPE" => (isset ( $data_posted ["LABEL_TYPE"] )) ? $data_posted ["LABEL_TYPE"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id = $admin_tools->manageTypeSociete ( $data_type );
			
			if ($tools_id > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>contact créer avec succès.<p>';
			}
		}
		$responseJson = array (
				'success' => $success,
				'title' => $title,
				'message' => $message,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	// Type de fichier
	public function sourcedatatabletypefileAction() {
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		new HdTypeFiles ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeFiles', 't' )->orderBy ( 't.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				// $t=new HdTypeFrs();
				
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId () . '" />';
				// <th>Code</th>
				$tabvalues [] = $t->getCode ();
				// <th>Libellé</th>
				$tabvalues [] = $t->getLabel ();
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDITTYPEFILE(' . $t->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$tabvalues [] = $btn_edit;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function getformtypefileAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = null;
		if ($id > 0) {
			$type = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeFiles', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'type' => $type 
		) )->setTerminal ( true );
		return $viewModel;
	}
	
	
	public function getformappnewsAction() {
	    $id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	    $type = null;
	    $pathImg =  null;
	    if ($id > 0) {
	        $type = $this->getEntityManager ()->find ( 'Admin\Entity\HdAppNews', $id );
	        
	        if ($type->getImages () != '') {
	            $pathImg = base64_decode ( $type->getImages () );
	        }
	        
	        
	    }
	    $viewModel = new ViewModel ();
	    $viewModel->setVariables ( array (
	        'type' => $type,
	        'pathImg' => $pathImg,
	    ) )->setTerminal ( true );
	    return $viewModel;
	}
	
	
	
	
	
	public function formtypefileprocessingAction() {
		$request = $this->getRequest ();
		$success = true;
		$tools_id = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$data_type = array (
					"ID" => $data_posted ["ID_TYPE"],
					"CODE_TYPE" => (isset ( $data_posted ["CODE_TYPE"] )) ? $data_posted ["CODE_TYPE"] : null,
					"LABEL_TYPE" => (isset ( $data_posted ["LABEL_TYPE"] )) ? $data_posted ["LABEL_TYPE"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id = $admin_tools->manageTypeFile ( $data_type );
			
			if ($tools_id > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>contact créer avec succès.<p>';
			}
		}
		$responseJson = array (
				'success' => $success,
				'title' => $title,
				'message' => $message,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	// Type de fichier
	public function dtConfigCommissionAction() {
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		new HdTypeFiles ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdConfCommission', 'c' );
		$conf = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $conf ) > 0) {
			foreach ( $conf as $c ) {
				// $t=new HdTypeFrs();
				
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getId () . '" />';
				// <th>Fournisseur</th>
				$tabvalues [] = $c->getIdsupplier () != null ? $c->getIdsupplier ()->getName () : '';
				// <th>Taux sur vente</th>
				$tabvalues [] = $c->getTauxvente ();
				// <th>Taux sur vente hors PAO</th>
				$tabvalues [] = $c->getTauxventehorspao ();
				// <th>Taux sur achat</th>
				$tabvalues [] = $c->getTauxachat ();
				// <th>Taux sur marge</th>
				$tabvalues [] = $c->getTauxmarge ();
				// <th>Taux sur marge hors PAO</th>
				$tabvalues [] = $c->getTauxmargehorspao ();
				// <th>Fixe</th>
				$tabvalues [] = $c->getFixe ();
				// <th>Délai</th>
				$tabvalues [] = $c->getDelaipaiement ().'j';
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="config_commission(' . $c->getId () . ')" class="btn btn-warning btn-xs" title="Editer"><i class="fa fa-edit"></i></button>';
				$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_CONF_COMMISSION(' . $c->getId () . ')" data-toggle="tooltip" title="Supprimer" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] = $btn_edit.$btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function sdtConfigCommissionAction() {

		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdConfCommission', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
		}
	}

	public function getformConfigCommissionAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$conf = null;
		if ($id > 0) {
			$conf = $this->getEntityManager ()->find ( 'Admin\Entity\HdConfCommission', $id );
		}
		$request = $this->getRequest ();
		$success = true;
		$tools_id = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data = $request->getPost ();
			
			// $data_type = array (
			// "ID" => $data_posted ["ID_TYPE"],
			// "CODE_TYPE" => (isset ( $data_posted ["CODE_TYPE"] )) ? $data_posted ["CODE_TYPE"] : null,
			// "LABEL_TYPE" => (isset ( $data_posted ["LABEL_TYPE"] )) ? $data_posted ["LABEL_TYPE"] : null
			// );
			// $admin_tools = $this->AdminTools ();
			// $tools_id = $admin_tools->manageTypeFile ( $data_type );
			$f = new HdConfCommission ();
			if (isset ( $data ['ID_CONF'] ) && $data ['ID_CONF'] > 0) {
				$message = '<p>Modifiée avec succès.<p>';
				$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdConfCommission', $data ['ID_CONF'] );
			} else {
				$message = '<p>Crée avec succès.<p>';
				$fournisseur = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $data ['FOURNISSEUR'] );
				(isset ( $data ['FOURNISSEUR'] )) ? $f->setIdsupplier ( $fournisseur ) : '';
			}
			
			isset ( $data ['T_VENTE'] ) ? $f->setTauxvente ( $data ['T_VENTE'] ) : '';
			isset ( $data ['T_VENTE_PAO'] ) ? $f->setTauxventehorspao ( $data ['T_VENTE_PAO'] ) : '';
			isset ( $data ['T_ACHAT'] ) ? $f->setTauxachat ( $data ['T_ACHAT'] ) : '';
			isset ( $data ['T_MARGE'] ) ? $f->setTauxmarge ( $data ['T_MARGE'] ) : '';
			isset ( $data ['T_MARGE_PAO'] ) ? $f->setTauxmargehorspao ( $data ['T_MARGE_PAO'] ) : '';
			isset ( $data ['FIXE'] ) ? $f->setFixe ( $data ['FIXE'] ) : '';
			isset ( $data ['DELAI'] ) ? $f->setDelaipaiement ( $data ['DELAI'] ) : '';
			
			$this->getEntityManager ()->persist ( $f );
			$this->getEntityManager ()->flush ();
			$tools_id = $f->getId ();
			
			if ($tools_id > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
			}
			$responseJson = array (
					'success' => $success,
					'title' => $title,
					'message' => $message,
					'id' => $tools_id 
			);
			return new JsonModel ( $responseJson );
		}
		$fournisseurs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdSupplier' )->findBy ( [ 
				'isactive' => 1 
		], [ 
				'name' => 'ASC' 
		] );
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'fournisseurs' => $fournisseurs,
				'conf' => $conf 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function sourceDatatablePapersAction() {
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		new RfqPaper ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.isactifmyhd = :isactifmyhd' )->setParameter ( 'isactifmyhd', 1 )->orderBy ( 'p.idpaper', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $p ) {
				// $p=new RfqPaper();
				
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $p->getIdpaper () . '" />';
				// <th>codePaper</th>
				$tabvalues [] = $p->getCodepaper ();
				// <th>cfamPaper</th>
				$tabvalues [] = $p->getCfampaper ();
				// <th>lfamPaper</th>
				$tabvalues [] = $p->getLfampaper ();
				// <th>coulPaper</th>
				$tabvalues [] = $p->getCoulpaper ();
				// <th>lcoulpaper</th>
				$tabvalues [] = $p->getLcoulpaper ();
				// <th>grammPaper</th>
				$tabvalues [] = $p->getGrammpaper ();
				// <th>crapidePaper</th>
				$tabvalues [] = $p->getCrapidepaper ();
				// <th>ctypePaper</th>
				$tabvalues [] = $p->getCtypepaper ();
				// <th>ltypePaper</th>
				$tabvalues [] = $p->getLtypepaper ();
				// Etat
				$spanActif = '<span class="badge badge-danger">Désactivé</span>';
				$fa = 'fa-eye';
				$tooltipTxt = 'Activer';
				if ($p->getEnabled () == 1) {
					$tooltipTxt = 'Désactiver';
					$spanActif = '<span class="badge badge-success">Activé</span>';
					$fa = 'fa-eye-slash';
				}
				$tabvalues [] = $spanActif;
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDIT_PAPER(' . $p->getIdpaper () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_active = '<button type="button" data-toggle="tooltip" title="' . $tooltipTxt . ' le papier" onclick="ACTIF_PAPER(' . $p->getIdpaper () . ')" class="btn btn-xs red"><i class="fa ' . $fa . '"></i></button>';
				$tabvalues [] = $btn_edit . $btn_active;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function getformpaperAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$p = null;
		if ($id > 0) {
			$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqPaper', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'p' => $p 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formpaperprocessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump($data_posted);
			$enabled = 0;
			if (isset ( $data_posted ["enabled"] ) && ! empty ( $data_posted ["enabled"] )) {
				$enabled = 1;
			}
			
			$data_paper = array (
					"idPaper" => $data_posted ["idPaper"],
					"labelPersoPaper" => '',
					"labelPaper" => '',
					"descPaper" => '',
					"codePaper" => $data_posted ["codePaper"],
					"cfamPaper" => $data_posted ["cfamPaper"],
					"lfamPaper" => $data_posted ["lfamPaper"],
					"coulPaper" => $data_posted ["coulPaper"],
					"lcoulpaper" => $data_posted ["lcoulpaper"],
					"grammPaper" => $data_posted ["grammPaper"],
					"crapidePaper" => $data_posted ["crapidePaper"],
					"ctypePaper" => $data_posted ["ctypePaper"],
					"ltypePaper" => $data_posted ["ltypePaper"],
					"certificationPaper" => 0,
					"xmlPaper" => '',
					"enabled" => $enabled,
					"isactifmyhd" => 1 
			);
			$tools_id_paper = $admin_tools->managePapers ( $data_paper );
			if ($tools_id_paper > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function importXlsPapersAction() {
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$success = true;
		$error = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data_files = $request->getFiles ()->toArray ();
			if (count ( $data_files ) > 0) {
				$file_name = $data_files ['UPLOADED_FILES'] ['name'];
				$config = $this->getServiceLocator ()->get ( 'config' );
				$uploadPath = $config ['module_config'] ['excel_location'];
				$_destinationPath = $uploadPath . '/Importation/';
				if (! file_exists ( $_destinationPath )) {
					if (! mkdir ( $_destinationPath, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les exports xlxs...' );
					}
				}
				$path_xlsx = $_destinationPath . $file_name;
				if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_xlsx )) {
					$headerRow = 1;
					$globalArray = $admin_tools->getXlsData ( $path_xlsx, $headerRow );
					foreach ( $globalArray as $data ) {
						
						$idPaper = (isset ( $data ["idPaper"] ) && ! empty ( $data ["idPaper"] )) ? $data ["idPaper"] : 0;
						
						$actif = 0;
						if (isset ( $data ["enabled"] ) && $data ["enabled"] == 1) {
							$actif = 1;
						}
						
						$isactifmyhd = 0;
						if (isset ( $data ["isactifmyhd"] ) && $data ["isactifmyhd"] == 1) {
							$isactifmyhd = 1;
						}
						$data_paper = array (
								"idPaper" => $idPaper,
								"labelPersoPaper" => $data ["labelPersoPaper"],
								"labelPaper" => $data ["labelPaper"],
								"descPaper" => $data ["descPaper"],
								"codePaper" => $data ["codePaper"],
								"cfamPaper" => $data ["cfamPaper"],
								"lfamPaper" => $data ["lfamPaper"],
								"coulPaper" => $data ["coulPaper"],
								"lcoulpaper" => $data ["lcoulpaper"],
								"grammPaper" => $data ["grammPaper"],
								"crapidePaper" => $data ["crapidePaper"],
								"ctypePaper" => $data ["ctypePaper"],
								"ltypePaper" => $data ["ltypePaper"],
								"certificationPaper" => $data ["certificationPaper"],
								"xmlPaper" => $data ["xmlPaper"],
								"enabled" => $actif,
								"isactifmyhd" => $isactifmyhd 
						);
						// var_dump($data_paper);
						// die();
						
						$tools_id_paper = $admin_tools->managePapers ( $data_paper );
						
						if ($tools_id_paper > 0) {
							$success = true;
						} else {
							$error ++;
						}
					}
				}
			}
		}
		if ($error > 0) {
			$success = false;
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function exportPapersAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			
			$data_posted = $request->getPost ();
			$headerXls = array (
					"idPaper",
					"labelPersoPaper",
					"labelPaper",
					"descPaper",
					"codePaper",
					"cfamPaper",
					"lfamPaper",
					"coulPaper",
					"lcoulpaper",
					"grammPaper",
					"crapidePaper",
					"ctypePaper",
					"ltypePaper",
					"certificationPaper",
					"xmlPaper",
					"enabled",
					"isactifmyhd" 
			);
			
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqPaper', $id );
					$bodyXls [] = array (
							$p->getIdpaper (),
							$p->getLabelpersopaper (),
							$p->getLabelpaper (),
							$p->getDescpaper (),
							$p->getCodepaper (),
							$p->getCfampaper (),
							$p->getLfampaper (),
							$p->getCoulpaper (),
							$p->getLcoulpaper (),
							$p->getGrammpaper (),
							$p->getCrapidepaper (),
							$p->getCtypepaper (),
							$p->getLtypepaper (),
							$p->getCertificationpaper (),
							"",
							( int ) $p->getEnabled (),
							( int ) $p->getIsactifmyhd () 
					);
				}
				
				if (count ( $bodyXls ) > 0) {
					$admin_tools->getExportXls ( $headerXls, $bodyXls );
				}
			}
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	/**
	 * Désactiver / activer papier
	 */
	public function actionsPapersAction() {
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqPaper', $id );
					$enabled = 0;
					if ($p->getEnabled () == 0) {
						$enabled = 1;
					}
					$data_paper = array (
							"idPaper" => $id,
							"enabled" => $enabled 
					);
					$tools_id_paper = $admin_tools->managePapers ( $data_paper );
					if ($tools_id_paper > 0) {
						$success = true;
					} else {
						$error ++;
					}
				}
			}
		}
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function getStatsDashboardAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$codeCommercial = 0;
		if ($loggedUser->getRankuser () == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode ();
		}
		
		$nbDevis = $nbCommandes = $nbFactures = $nbClients = 0;
		
		// Devis
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($codeCommercial > 0) {
			$qb->select ( 'COUNT(q.id) as TOTAL_DEVIS' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $codeCommercial );
		} else {
			$qb->select ( 'COUNT(q.id) as TOTAL_DEVIS' )->from ( 'Admin\Entity\HdQuote', 'q' );
		}
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			$nbDevis = $results [0] ['TOTAL_DEVIS'];
		}
		// Commandes
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($codeCommercial > 0) {
			$qb->select ( 'COUNT(j.idjob) as TOTAL_JOB' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $codeCommercial );
		} else {
			$qb->select ( 'COUNT(j.idjob) as TOTAL_JOB' )->from ( 'Admin\Entity\Job', 'j' );
		}
		
		$res = $qb->getQuery ()->getResult ();
		if (count ( $res ) > 0) {
			$nbCommandes = $res [0] ['TOTAL_JOB'];
		}
		// Factures
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'COUNT(f.id) as TOTAL_FACTURE' )->from ( 'Admin\Entity\HdFacture', 'f' );
		$res = $qb->getQuery ()->getResult ();
		if (count ( $res ) > 0) {
			$nbFactures = $res [0] ['TOTAL_FACTURE'];
		}
		// Clients
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($codeCommercial > 0) {
			$qb->select ( 'COUNT(c.idcustomer) as TOTAL_CLIENT' )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.representative = :representative' )->setParameter ( 'representative', $codeCommercial );
		} else {
			$qb->select ( 'COUNT(c.idcustomer) as TOTAL_CLIENT' )->from ( 'Admin\Entity\Customer', 'c' );
		}
		$res = $qb->getQuery ()->getResult ();
		if (count ( $res ) > 0) {
			$nbClients = $res [0] ['TOTAL_CLIENT'];
		}
		
		$data = array (
				'nbDevis' => $nbDevis,
				'nbCommandes' => $nbCommandes,
				'nbFactures' => $nbFactures,
				'nbClients' => $nbClients 
		);
		return new JsonModel ( $data );
		exit ();
	}
	public function lasteventsdashboardAction() {
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->orderBy ( 'h.id', 'DESC' )->setMaxResults ( 100 );
		$results = $qb->getQuery ()->getResult ();
		$tab = array ();
		$tabClassEvent = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $e ) {
				$tab [$e->getId ()] = $admin_tools->formatageDate ( $e->getDateevent ()->format ( 'd-m-Y H:i:s' ) );
				$tabClassEvent [$e->getId ()] = $admin_tools->getClassTypeEvents ( $e->getTypeevent () );
			}
		}
		
		// var_dump($tabClassEvent);
		$viewModel = new ViewModel ( array (
				'events' => $results,
				'tab' => $tab,
				'tabClassEvent' => $tabClassEvent 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sourceStatsDevisAmchartPieAction() {
		$dataSet = array ();
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$codeCommercial = 0;
		if ($loggedUser->getRankuser () == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode ();
		}
		
		$tabStatesDevis = array (
				$admin_tools::DEVIS_ENREGISTRE => '#428bca',
				$admin_tools::DEVIS_TRANSMIS => '#dfba49',
				$admin_tools::DEVIS_REFUSE => '#F3565D',
				$admin_tools::DEVIS_ACCEPTE => '#45B6AF',
				'Annulé' => '#b00535' 
		);
		
		if (count ( $tabStatesDevis ) > 0) {
			foreach ( $tabStatesDevis as $s => $color ) {
				$nb = $admin_tools->getNbDevisByStates ( $s, $codeCommercial );
				$dataSet [] = array (
						"etat" => $s,
						"nb" => $nb,
						"color" => $color 
				);
			}
		}
		
		echo json_encode ( $dataSet );
		exit ();
	}
	/**
	 * AM CHART 3 D
	 */
	public function sourceStatsAmchartAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$dataSet = array ();
		/**
		 * $type==1 ==> BAT
		 * $type==2 ==> COMMANDE
		 * $type==3 ==> FACTURE
		 */
		$dataSet = array ();
		$admin_tools = $this->AdminTools ();
		
		$tabColorsStatsJob = array (
				'BAT_TRT' => '#428bca',
				'BAT_AEL' => '#428bca',
				'BAT_ENV' => '#dfba49',
				'BAT_RET' => '#F3565D',
				'BAT_VAL' => '#45B6AF',
				
				'WORK_IN_PROGRESS' => '#428bca',
				'DELIVERED_NOT_INVOICED' => '#dfba49',
				'INVOICED' => '#45B6AF',
				'DISPATCH' => '#F3565D',
				'PRE_IN_PROGRESS' => '#428bca',
				'IN_PRODUCTION' => '#428bca',
				'CANCELLED' => '#F3565D',
				
				'ATTENTE' => '#428bca',
				'EMISE' => '#dfba49',
				'REGLEE' => '#45B6AF',
				'LITIGE' => '#F3565D' 
		);
		
		if ($type == 1) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'js' )->from ( 'Admin\Entity\Jobstate', 'js' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $js ) {
					$nb = $admin_tools->getNbJobsByIdStatesOrStatus ( $js->getId (), $type );
					$dataSet [] = array (
							"etat" => $js->getNamestate (),
							"nb" => $nb,
							"color" => $tabColorsStatsJob [$js->getCode ()] 
					);
				}
			}
		} elseif ($type == 2) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			
			$qb->select ( 'js' )->from ( 'Admin\Entity\Jobstatus', 'js' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $js ) {
					// $js=new Jobstatus();
					$nb = $admin_tools->getNbJobsByIdStatesOrStatus ( $js->getId (), $type );
					$dataSet [] = array (
							"etat" => $js->getNamestatus (),
							"nb" => $nb,
							"color" => $tabColorsStatsJob [$js->getCode ()] 
					);
				}
			}
		} elseif ($type == 3) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdFactureEtat', 'e' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $e ) {
					// $e=new HdFactureEtat();
					$nb = $admin_tools->getNbFacturesByState ( $e->getId () );
					$dataSet [] = array (
							"etat" => $e->getName (),
							"nb" => $nb,
							"color" => $tabColorsStatsJob [$e->getCode ()] 
					);
				}
			}
		}
		echo json_encode ( $dataSet );
		exit ();
	}
	public function sourceStatsMouvementsDevisAmchartAction() {
		$dataSet = array ();
		$admin_tools = $this->AdminTools ();
		$headers = $admin_tools->getHeaderCalendarForChart ();
		$datas = array ();
		if (count ( $headers ) > 0) {
			foreach ( $headers as $h ) {
				
				$dt = new \DateTime ( $h . '/01' );
				// var_dump($dt);
				
				$total = $admin_tools->getTotalDevisAccepteParDate ( $dt->format ( 'Y-m-d' ), $admin_tools::DEVIS_ACCEPTE );
				$datas [] = array (
						$h,
						$total 
				);
			}
		}
		echo json_encode ( $datas );
		exit ();
	}
	public function getinfosfournisseurAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$infosFournisseur = array ();
		if ($idSupplier > 0) {
			$infosFournisseur = $admin_tools->getInfosSupplierProfil ( $idSupplier );
		}
		$viewModel = new ViewModel ( array (
				'infosFournisseur' => $infosFournisseur 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function getinfoscustomerAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$infosCustomer = array ();
		if ($idCustomer > 0) {
			// $infosCustomer = $admin_tools->getInfosSupplierProfil ( $idCustomer );
			// new Customer();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.intraprintcode',
					'c.namecustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$infosCustomer = $results [0];
			}
		}
		$viewModel = new ViewModel ( array (
				'infosCustomer' => $infosCustomer 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	/**
	 * CHARGER LES NOTIFICATIONS DU SYSTEM
	 */
	public function systemnotificationAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$notifications = $tab_formatage_date = array ();
		$idUser = $rankUser = 0;
		if ($loggedUser != null){
			$idUser = $loggedUser->getIduser ();
			// error_log('UTILISATEUR = '.$idUser);
			$rankUser = $loggedUser->getRankuser ();
		}
		$type_notifs_array = array (
				'CREATION_DEVIS',
				'ACCEPTATION_DEVIS',
				'DEMANDE_PRIX_FOURNISSEUR',
				'OFFRE_PRIX_FOURNISSEUR',
				'REFUS_DEVIS',
				'TRANSMISSION_DEVIS' 
		);
		
		$type_demandes_offres_array = array (
				'DEMANDE_PRIX_FOURNISSEUR',
				'OFFRE_PRIX_FOURNISSEUR' 
		);
		
		if ($idUser > 0) {
			// new HdNotifUser();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'n' )->from ( 'Admin\Entity\HdNotifUser', 'n' )->where ( 'n.idfkuser = :idfkuser' )->setParameter ( 'idfkuser', $idUser )->andWhere ( 'n.isread = :isread' )->setParameter ( 'isread', 0 )->orderBy ( 'n.id', 'DESC' )->setMaxResults ( 10 );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $n ) {
					if ($n->getIdfknotification () != null) {
						$notifications [] = $n;
						$tab_formatage_date [$n->getIdfknotification ()->getId ()] = $admin_tools->formatageDate ( $n->getIdfknotification ()->getDatenotification ()->format ( 'd-m-Y H:i:s' ) );
					}
				}
			}
		}
		// var_dump($tab_formatage_date);
		$viewModel = new ViewModel ( array (
				'notifications' => $notifications,
				'tab_formatage_date' => $tab_formatage_date,
				'rankUser' => $rankUser,
				'type_notifs_array' => $type_notifs_array,
				'type_demandes_offres_array' => $type_demandes_offres_array 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function notificationsAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ( array (
				'id' => $id 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sourceDatatableNotificationsAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$idUser = $loggedUser->getIduser ();
		
		$tabjson = array ();
		if ($idUser > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if ($id > 0) {
				// MARQUER LA NOTIFICATION COMME LU
				$ss = $admin_tools->MarquerNotifUserLu ( $id );
				
				$qb->select ( 'n' )->from ( 'Admin\Entity\HdNotifUser', 'n' )->where ( 'n.id = :id' )->setParameter ( 'id', $id )->orderBy ( 'n.id', 'DESC' )->setMaxResults ( 1 );
			} else {
				$qb->select ( 'n' )->from ( 'Admin\Entity\HdNotifUser', 'n' )->where ( 'n.idfkuser = :idfkuser' )->setParameter ( 'idfkuser', $idUser )->orderBy ( 'n.id', 'DESC' )->setMaxResults ( 200 );
			}
			
			$results = $qb->getQuery ()->getResult ();
			
			if (count ( $results ) > 0) {
				foreach ( $results as $nu ) {
					$n = $nu->getIdfknotification ();
					$tabvalues = array ();
					$class = 'info';
					if ($nu->getIsread () == 1) {
						$class = 'default';
					}
					$tabvalues [] = $class;
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $nu->getId () . '" />';
					// <th>notification</th>
					$tabvalues [] = $n->getTextnotification ();
					// <th>date</th>
					$tabvalues [] = $n->getDatenotification ()->format ( 'd-m-Y H:i:s' );
					
					// <th>Action</th>
					$btn_action = '<button type="button" onclick="MARQUER_COMME_LU(' . $nu->getId () . ')" class="btn btn-xs blue"><i class="fa fa-eye"></i></button>';
					$tabvalues [] = $btn_action;
					
					$tabjson [] = $tabvalues;
				}
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function marquerNotificationLuAction() {
		$admin_tools = $this->AdminTools ();
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$ss = $admin_tools->MarquerNotifUserLu ( $id );
					if ($ss == false) {
						$error ++;
					}
				}
			}
		}
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	
	/**
	 * TESTER ENVOIE DE MAIL
	 */
	public function testmailAction() {
		$admin_tools = $this->AdminTools ();
		$mail_to_array = array (
				'lhavet@havetdigital.fr',
				'hbriere@havetdigital.fr'
		);
		$mailfrom = '';
		$mail_bcc_array = array ();
		$mail_subject = 'TEST ENVOIE DE MAIL MYHD';
		$template = 'template_mail';
		$data = array (
				'type_mail' => 'TEST' 
		);
		$sucess = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null );
		exit ();
	}
	public function testClientsAction() {
		
		// SELECT `idCustomer`,`intraprintcode`,`namecustomer` FROM customer WHERE `intraprintcode` IS NOT NULL AND `namecustomer` IS NOT NULL group by `intraprintcode` having count(*) >= 2
		/*
		 * $qb = $this->getEntityManager ()->createQueryBuilder ();
		 * $qb->select ( array (
		 * 'c.intraprintcode','c.namecustomer'
		 * ) )->from ( 'Admin\Entity\Customer', 'c' )
		 * //->where ( 'c.intraprintcode IS NOT NULL' )
		 * //->andWhere ( 'c.namecustomer IS NOT NULL' )
		 * ->groupBy ( 'c.namecustomer' )
		 * ->having ( 'count(c.idcustomer) >= 2' );
		 * $rs_duplicated = $qb->getQuery ()->getResult ();
		 */
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer' 
		) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.intraprintcode IS NULL' )->orWhere ( 'c.namecustomer IS NULL' );
		$rs_duplicated = $qb->getQuery ()->getResult ();
		
		$TABS_DUPLICATED = array ();
		echo 'TOTAL DES CODES CLIENTS = ' . count ( $rs_duplicated );
		if (count ( $rs_duplicated )) {
			foreach ( $rs_duplicated as $c ) {
				$TABS_DUPLICATED [] = $c ['idcustomer'];
			}
		}
		
		// die();
		$TAB_CLIENTS_SUPPRESSION = array ();
		if (count ( $TABS_DUPLICATED ) > 0) {
			$admin_tools = $this->AdminTools ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.idcustomer',
					'c.intraprintcode',
					'c.namecustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer IN (:TABS)' )->setParameter ( 'TABS', $TABS_DUPLICATED )->orderBy ( 'c.intraprintcode', 'ASC' );
			
			$customers = $qb->getQuery ()->getResult ();
			echo '<br>TOTAL DES CLIENTS DUPLIQUE DANS LA BASE = ' . count ( $customers );
			if (count ( $customers ) > 0) {
				foreach ( $customers as $c ) {
					
					// total des contacts
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'COUNT(c.idcontact) as TOTAL_CONTACTS' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.customerid = :customerid' )->setParameter ( 'customerid', $c ['idcustomer'] );
					$rs_contacts = $qb->getQuery ()->getResult ();
					$total = 0;
					if (count ( $rs_contacts ) > 0) {
						$total = $rs_contacts [0] ['TOTAL_CONTACTS'];
					}
					// total des jobs
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'COUNT(j.idjob) as TOTAL_JOBS' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.customerid = :customerid' )->setParameter ( 'customerid', $c ['idcustomer'] );
					$rs_jobs = $qb->getQuery ()->getResult ();
					$total_job = 0;
					if (count ( $rs_jobs ) > 0) {
						$total_job = $rs_jobs [0] ['TOTAL_JOBS'];
					}
					
					if ($total == 0 && $total_job == 0) {
						$TAB_CLIENTS_SUPPRESSION [] = $c ['idcustomer'];
					}
					
					echo '<p><strong>ID = ' . $c ['idcustomer'] . '</strong> -- CODE = ' . $c ['intraprintcode'] . ' -- CLIENT = ' . $c ['namecustomer'] . ' --> <strong>TOTAL DES CONTACTS = ' . $total . '</strong> --> <strong>TOTAL DES JOBS = ' . $total_job . '</strong></p>';
				}
			}
		}
		echo '<p>NOMBRE DE CLIENT A SUPPRIMER = ' . count ( $TAB_CLIENTS_SUPPRESSION ) . '</p>';
		if (count ( $TAB_CLIENTS_SUPPRESSION ) > 0) {
			foreach ( $TAB_CLIENTS_SUPPRESSION as $id ) {
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $id );
				if ($customer != null) {
					try {
						$this->getEntityManager ()->remove ( $customer );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
		}
		
		exit ();
	}
	// Récupérer dynamiquement la configuration MYHD
	public function getAppConfigsAction() {
		$version = '';
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c.valueconfiguration' )->from ( 'Admin\Entity\Configuration', 'c' )->where ( 'c.keyconfiguration = :keyconfiguration' )->setParameter ( 'keyconfiguration', 'APP_VERSION' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			$version = $results [0] ['valueconfiguration'];
		}
		$responseJson = array (
				'APP_VERSION' => $version 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	/**
	 */
	public function majVariablesSessionAction() {
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$success = true;
			$data_posted = $request->getPost ();
			$type = '';
			if (isset ( $data_posted ["TYPE"] ) && ! empty ( $data_posted ["TYPE"] )) {
				$type = $data_posted ["TYPE"];
			}
			$valeur = '';
			if (isset ( $data_posted ["VALEUR"] ) && ! empty ( $data_posted ["VALEUR"] )) {
				$valeur = $data_posted ["VALEUR"];
			}
			$param = '';
			if (isset ( $data_posted ["PARAM"] ) && ! empty ( $data_posted ["PARAM"] )) {
				$param = $data_posted ["PARAM"];
			}
			if ($type != '' && $valeur != '' && $param != '') {
				
				// Store username in session
				$devis_session = new Container ( $type );
				$devis_session->type = $type;
				$devis_session->valeur = $valeur;
				$devis_session->param = $param;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function fichesynthesesAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idContact = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'contact' );
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		if($loggedUser == NULL || ($loggedUser != NULL && !in_array($loggedUser->getRankuser(), [3,6,5])))
			return $this->redirect ()->toRoute ( "login" );
		$customer = $representative = $rdv = $comments = null;
		if ($idCustomer > 0) {
			$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idCustomer );
			$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $idContact );
			if ($customer == null) {
				$this->getResponse ()->setStatusCode ( 404 );
				return;
			}
			$code = $customer->getRepresentative ();
			if ($code > 0) {
				$representative = $admin_tools->getRepresentative ( $code );
			}
			$rdv = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['action'=>$admin_tools::TACHE_RDV,'idCustomer'=>$idCustomer],['dateDebut'=>'DESC']);
			$qbc = $this->getEntityManager ()->createQueryBuilder ();
			$qbc->select ( 'c' )->from ( 'Admin\Entity\HdTacheComment', 'c' )->where ( 'c.idCustomer = :idCustomer' )->setParameter ( 'idCustomer', $idCustomer )
			->andWhere ( 'c.isActive = :isActive' )->setParameter ( 'isActive', '1' )->andWhere ( 'c.idUser IS NOT NULL' )->orderBy ( 'c.dateComment', 'DESC' );
			$comments = $qbc->getQuery ()->getResult ();
		//	$comments = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTacheComment' )->findBy ( ['idCustomer' => $idCustomer,'isActive'=>1],['dateComment'=>'ASC'] );
		}
		if ($customer == null) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
		}
		$years=[];
		$year=(new \DateTime())->format('Y');
		while($year){
			$years[]=$year--;
			if($year<2018)
				break;
		}
		$years[]="All";
		//	var_dump($years);exit;
		return new ViewModel ( array (
				'customer' => $customer,
				'years'=>$years,
				'c' => $customer,
				'contact' => $contact,
				'rdv'=>$rdv,
				'representative' => $representative,
				'loggedUser' => $loggedUser,
				'comments'=>$comments
		) );
	}
	public function sdtFicheSyntheseAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type=1 ===> dt devis
		 * $type=2 ===> dt commandes
		 */
		
		$tools = $this->StatistiquesTools ();
		$admin_tools = $this->AdminTools ();
		$date_first = $date_last = null;
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (isset ( $data_posted ['START_DATE'] ) && ! empty ( $data_posted ['START_DATE'] )) {
				$df = $data_posted ['START_DATE'];
				$df_time = new \DateTime ( $df );
				$date_first = $df_time->format ( 'Y-m-d H:i:s' );
			}
			if (isset ( $data_posted ['END_DATE'] ) && ! empty ( $data_posted ['END_DATE'] )) {
				$dl = $data_posted ['END_DATE'] . ' 23:59:59.999999';
				$dl_time = new \DateTime ( $dl );
				$date_last = $dl_time->format ( 'Y-m-d H:i:s' );
			}
		}
		
		// error_log($date_first.'===>'.$date_last);
		// die();
		$tabjson = array ();
		
		if ($type == 1) {
			$TABLEAU_STATUS_QUOTE = array (
					'ENREGISTRE' => 'Enregistré',
					'TRANSMIS' => 'Transmis',
					'TOTAL_ENCOURS' => 'Total encours devis',
					'REFUSE' => 'Refusé',
					'ACCEPTE' => 'Accepté',
					'ANNULE' => 'Annulé' 
			);
			if (count ( $TABLEAU_STATUS_QUOTE ) > 0) {
				foreach ( $TABLEAU_STATUS_QUOTE as $K => $V ) {
					
					$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
					
					if ($K != 'TOTAL_ENCOURS') {
						$etatArray = array (
								$V 
						);
					} else {
						$etatArray = array (
								'Enregistré',
								'Transmis' 
						);
					}
					
					$RESULT = $tools->get_stats_fiche_synthese ( $idCustomer, $etatArray, $date_first, $date_last, $type );
					
					if (count ( $RESULT ) > 0) {
						$NB_DEVIS = $RESULT ['NB'];
						$MONTANT_DEVIS = ($RESULT ['M'] > 0) ? $RESULT ['M'] : 0;
						$CA_MYHD = ($RESULT ['CA_MYHD'] > 0) ? $RESULT ['CA_MYHD'] : 0;
					}
					
					$tabvalues = array ();
					$tabvalues [] = $V;
					$tabvalues [] = '<span class="badge badge-primary">' . $NB_DEVIS . '</span>';
					$tabvalues [] = '<span class="badge badge-primary">' . number_format ( $MONTANT_DEVIS, 2 ) . ' &euro;</span>';
					$tabvalues [] = '<span class="badge badge-success">' . number_format ( $CA_MYHD, 2 ) . ' &euro;</span>';
					$tabjson [] = $tabvalues;
				}
			}
		} else if ($type == 2) {
			$TABLEAU_STATUS_JOBS = array (
					5 => 'A prendre en charge', // 5
					1 => 'Encours', // 1
					6 => 'En production', // 6
					4 => 'Expédiée', // 4
					0 => 'Total encours commandes', // 0
					3 => 'Terminée', // 3
					7 => 'Annulée' 
			); // 7

			if (count ( $TABLEAU_STATUS_JOBS ) > 0) {
				foreach ( $TABLEAU_STATUS_JOBS as $K => $V ) {
					$NB_JOB = $MONTANT_JOB = $CA_MYHD = 0;
					
					if ($K != 0) {
						$etatArray = array (
								$K 
						);
					} else {
						$etatArray = array (
								1,
								4,
								5,
								6 
						);
					}
					
					$RESULT = $tools->get_stats_fiche_synthese ( $idCustomer, $etatArray, $date_first, $date_last, $type );
					
					if (count ( $RESULT ) > 0) {
						$NB_JOB = $RESULT ['NB'];
						$MONTANT_JOB = ($RESULT ['M'] > 0) ? $RESULT ['M'] : 0;
						$CA_MYHD = ($RESULT ['CA_MYHD'] > 0) ? $RESULT ['CA_MYHD'] : 0;
					}
					
					$tabvalues = array ();
					$tabvalues [] = $V;
					$tabvalues [] = '<span class="badge badge-primary">' . $NB_JOB . '</span>';
					$tabvalues [] = '<span class="badge badge-primary">' . number_format ( $MONTANT_JOB, 2 ) . ' &euro;</span>';
					$tabvalues [] = '<span class="badge badge-success">' . number_format ( $CA_MYHD, 2 ) . ' &euro;</span>';
					$tabjson [] = $tabvalues;
				}
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	/**
	 * sdtFicheSyntheseEncours
	 */
	public function sdtFicheSyntheseEncoursAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$dateNow = new \DateTime ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$request = $this->getRequest ();
		$type = 0;
		$date_first = $date_last = null;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			// Cas export
			// if (isset ( $data_posted ['EXPORT'] ) && ! empty ( $data_posted ['EXPORT'] )) {}
			
			if (isset ( $data_posted ['TYPE'] ) && ! empty ( $data_posted ['TYPE'] )) {
				$type = $data_posted ['TYPE'];
			}
			
			if (isset ( $data_posted ['START_DATE'] ) && ! empty ( $data_posted ['START_DATE'] )) {
				$df = $data_posted ['START_DATE'];
				$df_time = new \DateTime ( $df );
				$date_first = $df_time->format ( 'Y-m-d H:i:s' );
			}
			if (isset ( $data_posted ['END_DATE'] ) && ! empty ( $data_posted ['END_DATE'] )) {
				$dl = $data_posted ['END_DATE'] . ' 23:59:59.999999';
				$dl_time = new \DateTime ( $dl );
				$date_last = $dl_time->format ( 'Y-m-d H:i:s' );
			}
		}
		
		$codeCommercial = 0;
		
		$tabjson = array ();
		if (in_array ( $type, array (
				0,
				1 
		) )) {
			$etat = array (
					'Enregistré',
					'Transmis' 
			);
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer )->andWhere ( 'q.quotestatus IN (:quotestatus)' )->setParameter ( 'quotestatus', $etat );
			
			if ($date_first != null && $date_last != null) {
				$qb->andWhere ( 'q.datecreationquote BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
			}
			
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $q ) {
					
					// $q=new HdQuote();
					$nbJours = 0;
					if ($q->getQuotestatus () == 'Enregistré' && $q->getDatecreationquote () != null) {
						$d1 = $q->getDatecreationquote ();
						$d2 = $q->getDatecreationquote ();
						if ($d1 != null && $d2 != null) {
							$interval = date_diff ( $d2, $dateNow );
							
							$nbJours = $interval->days;
							// error_log($nbJours);
							
							// create an iterateable period of date (P1D equates to 1 day)
							$period = new \DatePeriod ( $d2, new \DateInterval ( 'P1D' ), $dateNow );
							// error_log(print_r($period,true));
							foreach ( $period as $dt ) {
								$curr = $dt->format ( 'D' );
								// substract if Saturday or Sunday
								if ($curr == 'Sat' || $curr == 'Sun') {
									$nbJours --;
								}
							}
						}
					} else if ($q->getQuotestatus () == 'Transmis') {
						$d1 = $admin_tools->getSendDateDevis ( $q->getId (), 'TRANSMISSION_DEVIS', $typeOrder = 'ASC' );
						$d2 = $admin_tools->getSendDateDevis ( $q->getId (), 'TRANSMISSION_DEVIS', $typeOrder = 'DESC' );
						if ($d1 != null && $d2 != null) {
							$interval = date_diff ( $d2, $dateNow );
							
							$nbJours = $interval->days;
							// error_log($nbJours);
							
							// create an iterateable period of date (P1D equates to 1 day)
							$period = new \DatePeriod ( $d2, new \DateInterval ( 'P1D' ), $dateNow );
							// error_log(print_r($period,true));
							foreach ( $period as $dt ) {
								$curr = $dt->format ( 'D' );
								// substract if Saturday or Sunday
								if ($curr == 'Sat' || $curr == 'Sun') {
									$nbJours --;
								}
							}
						}
					}
					
					$tabvalues = array ();
					
					// <th></th>
					$tabvalues [] = '';
					// <th>RETARD</th>
					$tabvalues [] = $nbJours;
					// <th class="info">TYPE</th>
					$tabvalues [] = 'DEVIS';
					// <th class="info">ETAT</th>
					$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
					$spanEtat = '<p style="margin-bottom:0px;">ETAT DEVIS : <span class="badge badge-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span></p>';
					
					$tabvalues [] = $spanEtat;
					// <th class="info">NUM</th>
					$spanRetard = '';
					if ($nbJours) {
						$spanRetard = '<p><span class="badge badge-danger"><i class="fa fa-bell"></i> Retard : ' . $nbJours . ' jour(s)</span></p>';
					}
					$idProductQuote=($q->getIdproductquote ()!=null)?$q->getIdproductquote ():0;
					$href="/edit_devis/".$q->getId ();
					if ($idProductQuote>0){
						$href="/edit_devis2/".$q->getId ()."/".$idProductQuote;
					}
					$tabvalues [] = '<p><a href="' . $href . '"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '/' . $q->getVarnumber () . '</span></a></p>' . $spanRetard;
					// <th class="info">TITRE</th>
					$titre = $q->getQuotetitle ();
					if (strlen ( $q->getQuotetitle () ) > 30) {
						$titre = mb_substr($q->getQuotetitle (),0,30, "utf-8"). ' ...';
					}
					
					$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
					$tabvalues [] = $spanTitre;
					// <th class="info">DATE</th>
					$dateCreateDevis = ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
					$spanDate = '';
					if ($q->getQuotestatus () == 'Transmis') {
						$dr1 = $d1!=null?'<span class="label label-info">' . $d1->format ( 'd-m-Y H:i:s' ) . '</span>':'';
						$dr2 = $d2!=null?'<span class="label label-primary">' . $d2->format ( 'd-m-Y H:i:s' ) . '</span>':'';
						$spanDate = '<p style="margin-bottom:5px;"> Date première relance BAT : ' . $dr1 . '</p><p style="margin-bottom:0px;"> Date dernière relance BAT : ' . $dr2 . '</p>';
					}
					$tabvalues [] = '<p style="margin-bottom:5px;"> Date création : ' . $dateCreateDevis . '</p>' . $spanDate;
					// <th class="info">QTE</th>
					$qte = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qte = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qte = $q->getQuantity ();
					}
					$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $qte . '</span>';
					// <th class="info">PRIX</th>
					$prixPropose = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () . '</span>';
					$prixPao = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () . '</span>';
					$pf = ($q->getPrixfournisseur () != '') ? $q->getPrixfournisseur () : '0.00';
					$prixFrs = '<span class="badge badge-' . $class_etat_devis . '">' . $pf . '</span>';
					$pvalid = ($q->getPrixvalide () != '') ? $q->getPrixvalide () : '0.00';
					$prixValide = '<span class="badge badge-' . $class_etat_devis . '">' . $pvalid . '</span>';
					
					$tabvalues [] = '<p style="margin-bottom:0px;">Prix vente : ' . $prixPropose . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix achat : ' . $prixFrs . '</p><p style="margin-bottom:0px;">Prix validé : ' . $prixValide . '</p>';
					// <th class="info">CONTACT</th>
					$spanContact = '';
					if ($q->getIdfkcontact () > 0) {
						$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $q->getIdfkcontact () );
						if ($contact != null) {
							// $contact=new Contact();
							$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname () . ' ' . $contact->getLastname () . '</span></p>';
						}
					}
					$tabvalues [] = $spanContact;
					// <th class="info">FRS</th>
					$frs = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '';
					$spanFrs = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Fournisseur : ' . $frs . '</span></p>';
					
					$deviseur = '';
					if ($q->getIdfkuser () > 0) {
						$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
					}
					$spanComDeviseur = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Deviseur : ' . $deviseur . '</span></p><p style="margin-bottom:0px;"><span class="badge badge-primary">Chargé d\'affaire : ' . $q->getCommercialname () . ' (' . $q->getCommercialcode () . ')</span></p>';
					
					$tabvalues [] = $spanFrs . $spanComDeviseur;
					
					// <th class="info">INFORMATION</th>
					$spanInfos = '';
					if ($nbJours > 0) {
						$spanInfos = '<div class="alert alert-danger"><i class="fa fa-warning"></i> ' . $nbJours . ' jour(s) de retard après l\'enregistrement du devis</div>';
						if ($q->getQuotestatus () == 'Transmis') {
							$spanInfos = '<div class="alert alert-danger"><i class="fa fa-warning"></i> ' . $nbJours . ' jour(s) de retard après l \'envoi du devis au client</div>';
						}
					}
					$tabvalues [] = $spanInfos;
					
					$tabjson [] = $tabvalues;
				}
			}
		}
		if (in_array ( $type, array (
				0,
				2 
		) )) {
			$list_ids_job = $admin_tools->getListBatsJobsRelance ( $codeCommercial, $idCustomer, $date_first, $date_last );
			
			$tabColorsStatsJob = array (
					'BAT_TRT' => 'end',
					'BAT_AEL' => 'primary',
					'BAT_ENV' => 'warning',
					'BAT_RET' => 'danger',
					'BAT_VAL' => 'success',
					
					'WORK_IN_PROGRESS' => 'success',
					'DELIVERED_NOT_INVOICED' => 'default',
					'INVOICED' => 'success',
					'DISPATCH' => 'warning',
					'PRE_IN_PROGRESS' => 'primary',
					'IN_PRODUCTION' => 'info',
					'CANCELLED' => 'danger' 
			);
			
			if (count ( $list_ids_job ) > 0) {
				foreach ( $list_ids_job as $idJob ) {
					
					$job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $idJob );
					
					$codeStateBat = '';
					if ($job->getJobstatesid () != NULL) {
						$codeStateBat = $job->getJobstatesid ()->getCode ();
					}
					
					// Bat en attente élement
					if ($codeStateBat == 'BAT_AEL') {
						$d1 = $job->getDate ();
						$d2 = $job->getDate ();
					} else {
						$d1 = $admin_tools->getSendDateBatJob ( $idJob, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'ASC' );
						$d2 = $admin_tools->getSendDateBatJob ( $idJob, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'DESC' );
					}
					if ($d1 != null && $d2 != null) {
						$interval = date_diff ( $d2, $dateNow );
						
						$nbJours = $interval->days;
						// error_log($nbJours);
						
						// create an iterateable period of date (P1D equates to 1 day)
						$period = new \DatePeriod ( $d2, new \DateInterval ( 'P1D' ), $dateNow );
						// error_log(print_r($period,true));
						foreach ( $period as $dt ) {
							$curr = $dt->format ( 'D' );
							// substract if Saturday or Sunday
							if ($curr == 'Sat' || $curr == 'Sun') {
								$nbJours --;
							}
						}
						
						// error_log($interval->days.'==>change to ===>'.$nbJours);
						
						// if ($nbJours>2){
						
						// $job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $idJob );
						
						$states = $status = "--";
						$classState = $classStatus = 'default';
						if ($job->getJobstatesid () != NULL) {
							$classState = $tabColorsStatsJob [$job->getJobstatesid ()->getCode ()];
							$states = '<span class="badge badge-' . $classState . '">' . $job->getJobstatesid ()->getNamestate () . '</span>';
						}
						if ($job->getJobstatusid () != null) {
							$classStatus = $tabColorsStatsJob [$job->getJobstatusid ()->getCode ()];
							$status = '<span class="badge badge-' . $classStatus . '">' . $job->getJobstatusid ()->getNamestatus () . '</span>';
						}
						
						$tabvalues = array ();
						// <th></th>
						$tabvalues [] = '';
						// <th>RETARD</th>
						$tabvalues [] = $nbJours;
						// <th class="info">TYPE</th>
						$tabvalues [] = 'CDE';
						// <th class="info">ETAT</th>
						$states = $status = "--";
						$classState = $classStatus = 'default';
						if ($job->getJobstatesid () != NULL) {
							$classState = $tabColorsStatsJob [$job->getJobstatesid ()->getCode ()];
							$states = '<span class="badge badge-' . $classState . '">' . $job->getJobstatesid ()->getNamestate () . '</span>';
						}
						if ($job->getJobstatusid () != null) {
							$classStatus = $tabColorsStatsJob [$job->getJobstatusid ()->getCode ()];
							$status = '<span class="badge badge-' . $classStatus . '">' . $job->getJobstatusid ()->getNamestatus () . '</span>';
						}
						$tabvalues [] = '<p style="margin-bottom:5px;"> ETAT BAT : ' . $states . '</p><p style="margin-bottom:0px;">STATUS CDE : ' . $status . '</p>';
						// <th class="info">NUM</th>
						$spanRetard = '';
						if ($nbJours > 0) {
							$spanRetard = '<p><span class="badge badge-danger"><i class="fa fa-bell"></i> Retard : ' . $nbJours . ' jour(s)</span></p>';
						}
						$tabvalues [] = '<a target="_blank" data-toggle="tooltip" href="/commande/' . $job->getIdjob () . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur la commande">' . $job->getJobnumber () . '</a>' . $spanRetard;
						// <th class="info">TITRE</th>
						$titre = $job->getTitle ();
						if (strlen ( $job->getTitle () ) > 30) {
							$titre = mb_substr($job->getTitle (),0,30, "utf-8"). ' ...';
						}
						
						$spanTitre = '<a href="/commande/' . $job->getIdjob () . '" data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $job->getTitle () . '" data-original-title="Titre" class="popovers" style="color:#333333;">' . $titre . '</a>';
						$tabvalues [] = $spanTitre;
						// <th class="info">DATE</th>
						$dateCde = ($job->getDate () != null) ? $job->getDate ()->format ( 'd-m-Y' ) : '--';
						$dr1 = '<span class="label label-info">' . $d1->format ( 'd-m-Y H:i:s' ) . '</span>';
						$dr2 = '<span class="label label-primary">' . $d2->format ( 'd-m-Y H:i:s' ) . '</span>';
						$tabvalues [] = '<p style="margin-bottom:5px;"> Date création : ' . $dateCde . '</p><p style="margin-bottom:5px;"> Date première relance BAT : ' . $dr1 . '</p><p style="margin-bottom:0px;"> Date dernière relance BAT : ' . $dr2 . '</p>';
						// $tabvalues[] = $dateCde;
						// <th class="info">QTE</th>
						$tabvalues [] = $job->getQuantity ();
						// <th class="info">PRIX</th>
						$prix = '<span class="badge badge-primary">' . $job->getPrice () . '</span>';
						$prixCommission = '<span class="badge badge-success">' . $job->getPricecommission () . '</span>';
						$prixPao = '<span class="badge badge-success">' . $job->getPricepao () . '</span>';
						$pf = ($job->getPricefournisseur () > 0) ? $job->getPricefournisseur () : '0.00';
						$prixFrs = '<span class="badge badge-danger">' . $pf . '</span>';
						
						$tabvalues [] = '<p style="margin-bottom:0px;">Prix vente: ' . $prix . '</p><p style="margin-bottom:0px;">Prix commission : ' . $prixCommission . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix achat : ' . $prixFrs . '</p>';
						// <th class="info">CONTACT</th>
						$spanContact = '';
						if ($job->getContactsid () > 0) {
							$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid () );
							if ($contact != null) {
								// $contact=new Contact();
								$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname () . ' ' . $contact->getLastname () . '</span></p>';
							}
						}
						$tabvalues [] = $spanContact;
						// <th class="info">FRS</th>
						$frs = ($job->getIdfksupplier () != null) ? $job->getIdfksupplier ()->getName () . ' (' . $job->getIdfksupplier ()->getCode () . ')' : '';
						$spanFrs = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Fournisseur : ' . $frs . '</span></p>';
						
						$deviseur = $com = '';
						if ($job->getIfkquote () != null) {
							if ($job->getIfkquote ()->getIdfkuser () > 0) {
								$deviseur = $admin_tools->getNameUser ( $job->getIfkquote ()->getIdfkuser () );
								$com = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Chargé d\'affaire : ' . $job->getIfkquote ()->getCommercialname () . ' (' . $job->getIfkquote ()->getCommercialcode () . ')</span></p>';
							}
						}
						$spanComDeviseur = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Deviseur : ' . $deviseur . '</span></p>' . $com;
						
						$tabvalues [] = $spanFrs . $spanComDeviseur;
						// <th class="info">INFORMATION</th>
						$spanInfos = '';
						if ($nbJours > 0) {
							$spanInfos = '<div class="alert alert-danger"><i class="fa fa-warning"></i> ' . $nbJours . ' jour(s) de retard pour la validation du BAT</div>';
							if ($codeStateBat == 'BAT_AEL') {
								$spanInfos = '<div class="alert alert-danger"><i class="fa fa-warning"></i> ' . $nbJours . ' jour(s) de retard pour BAT en attente d\'élement</div>';
							}
						}
						$tabvalues [] = $spanInfos;
						
						$tabjson [] = $tabvalues;
						// }
					}
				}
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	/**
	 * Devis et commandes client
	 */
	public function sdtFicheSyntheseDevisJobsAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$dateNow = new \DateTime ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$request = $this->getRequest ();
		$type = 0;
		$date_first = $date_last = null;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			// Cas export
			// if (isset ( $data_posted ['EXPORT'] ) && ! empty ( $data_posted ['EXPORT'] )) {}
			
			if (isset ( $data_posted ['TYPE'] ) && ! empty ( $data_posted ['TYPE'] )) {
				$type = $data_posted ['TYPE'];
			}
			
			if (isset ( $data_posted ['START_DATE'] ) && ! empty ( $data_posted ['START_DATE'] )) {
				$df = $data_posted ['START_DATE'];
				$df_time = new \DateTime ( $df );
				$date_first = $df_time->format ( 'Y-m-d H:i:s' );
			}
			if (isset ( $data_posted ['END_DATE'] ) && ! empty ( $data_posted ['END_DATE'] )) {
				$dl = $data_posted ['END_DATE'] . ' 23:59:59.999999';
				$dl_time = new \DateTime ( $dl );
				$date_last = $dl_time->format ( 'Y-m-d H:i:s' );
			}
		}
		
		$codeCommercial = 0;
		
		$tabjson = array ();
		if (in_array ( $type, array (
				0,
				1 
		) )) {
			$etat = array (
					'Accepté',
					'Refusé' 
			);
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer )->andWhere ( 'q.quotestatus IN (:quotestatus)' )->setParameter ( 'quotestatus', $etat );
			
			if ($date_first != null && $date_last != null) {
				$qb->andWhere ( 'q.datecreationquote BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
			}
			
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $q ) {
					
					// $q=new HdQuote();
					$nbJours = 0;
					
					$tabvalues = array ();
					
					// <th></th>
					$tabvalues [] = '';
					// <th class="info">TYPE</th>
					$tabvalues [] = 'DEVIS';
					// <th class="info">ETAT</th>
					$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
					$spanEtat = '<p style="margin-bottom:0px;">ETAT DEVIS : <span class="badge badge-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span></p>';
					
					$tabvalues [] = $spanEtat;
					// <th class="info">NUM</th>
					$idProductQuote=($q->getIdproductquote ()!=null)?$q->getIdproductquote ():0;
					$href="/edit_devis/".$q->getId ();
					if ($idProductQuote>0){
						$href="/edit_devis2/".$q->getId ()."/".$idProductQuote;
					}
					$tabvalues [] = '<p><a href="' . $href . '"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '/' . $q->getVarnumber () . '</span></a></p>';
					// <th class="info">TITRE</th>
					$titre = $q->getQuotetitle ();
					if (strlen ( $q->getQuotetitle () ) > 30) {
						//$titre = substr ( $q->getQuotetitle (), 0, 30 ) . ' ...';
						$titre = mb_substr($q->getQuotetitle (),0,30, "utf-8"). ' ...';
					}
					
					$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
					$tabvalues [] = $spanTitre;
					// <th class="info">DATE</th>
					$dateCreateDevis = ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
					$tabvalues [] = '<p style="margin-bottom:5px;"> Date création : ' . $dateCreateDevis . '</p>';
					// <th class="info">QTE</th>
					$qte = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qte = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qte = $q->getQuantity ();
					}
					$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $qte . '</span>';
					// <th class="info">PRIX</th>
					$prixPropose = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () . '</span>';
					$prixPao = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () . '</span>';
					$pf = ($q->getPrixfournisseur () != '') ? $q->getPrixfournisseur () : '0.00';
					$prixFrs = '<span class="badge badge-' . $class_etat_devis . '">' . $pf . '</span>';
					$pvalid = ($q->getPrixvalide () != '') ? $q->getPrixvalide () : '0.00';
					$prixValide = '<span class="badge badge-' . $class_etat_devis . '">' . $pvalid . '</span>';
					
					$tabvalues [] = '<p style="margin-bottom:0px;">Prix vente : ' . $prixPropose . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix achat : ' . $prixFrs . '</p><p style="margin-bottom:0px;">Prix validé : ' . $prixValide . '</p>';
					// <th class="info">CONTACT</th>
					$spanContact = '';
					if ($q->getIdfkcontact () > 0) {
						$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $q->getIdfkcontact () );
						if ($contact != null) {
							// $contact=new Contact();
							$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname () . ' ' . $contact->getLastname () . '</span></p>';
						}
					}
					$tabvalues [] = $spanContact;
					// <th class="info">FRS</th>
					$frs = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '';
					$spanFrs = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Fournisseur : ' . $frs . '</span></p>';
					
					$deviseur = '';
					if ($q->getIdfkuser () > 0) {
						$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
					}
					$spanComDeviseur = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Deviseur : ' . $deviseur . '</span></p><p style="margin-bottom:0px;"><span class="badge badge-primary">Chargé d\'affaire : ' . $q->getCommercialname () . ' (' . $q->getCommercialcode () . ')</span></p>';
					
					$tabvalues [] = $spanFrs . $spanComDeviseur;
					
					$tabjson [] = $tabvalues;
				}
			}
		}
		if (in_array ( $type, array (
				0,
				2 
		) )) {
			
			$list_ids_job = array ();
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'j.idjob' 
			) )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.jobstatusid IN (:ids)' )->setParameter ( 'ids', array (
					3,
					4 
			) )->andWhere ( 'j.jobstatesid IS NOT NULL' )->andWhere ( 'j.isactiveCmd = 1' )->andWhere ( 'j.customerid = :customerid' )->setParameter ( 'customerid', $idCustomer )->orderBy ( 'j.idjob', 'ASC' );
			
			if ($date_first != null && $date_last != null) {
				$qb->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
			}
			
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $j ) {
					$list_ids_job [] = $j ['idjob'];
				}
			}
			
			$tabColorsStatsJob = array (
					'BAT_TRT' => 'end',
					'BAT_AEL' => 'primary',
					'BAT_ENV' => 'warning',
					'BAT_RET' => 'danger',
					'BAT_VAL' => 'success',
					
					'WORK_IN_PROGRESS' => 'success',
					'DELIVERED_NOT_INVOICED' => 'default',
					'INVOICED' => 'success',
					'DISPATCH' => 'warning',
					'PRE_IN_PROGRESS' => 'primary',
					'IN_PRODUCTION' => 'info',
					'CANCELLED' => 'danger' 
			);
			
			if (count ( $list_ids_job ) > 0) {
				foreach ( $list_ids_job as $idJob ) {
					
					$job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $idJob );
					
					$codeStateBat = '';
					if ($job->getJobstatesid () != NULL) {
						$codeStateBat = $job->getJobstatesid ()->getCode ();
					}
					
					$states = $status = "--";
					$classState = $classStatus = 'default';
					if ($job->getJobstatesid () != NULL) {
						$classState = $tabColorsStatsJob [$job->getJobstatesid ()->getCode ()];
						$states = '<span class="badge badge-' . $classState . '">' . $job->getJobstatesid ()->getNamestate () . '</span>';
					}
					if ($job->getJobstatusid () != null) {
						$classStatus = $tabColorsStatsJob [$job->getJobstatusid ()->getCode ()];
						$status = '<span class="badge badge-' . $classStatus . '">' . $job->getJobstatusid ()->getNamestatus () . '</span>';
					}
					
					$tabvalues = array ();
					// <th></th>
					$tabvalues [] = '';
					// <th class="info">TYPE</th>
					$tabvalues [] = 'CDE';
					// <th class="info">ETAT</th>
					$states = $status = "--";
					$classState = $classStatus = 'default';
					if ($job->getJobstatesid () != NULL) {
						$classState = $tabColorsStatsJob [$job->getJobstatesid ()->getCode ()];
						$states = '<span class="badge badge-' . $classState . '">' . $job->getJobstatesid ()->getNamestate () . '</span>';
					}
					if ($job->getJobstatusid () != null) {
						$classStatus = $tabColorsStatsJob [$job->getJobstatusid ()->getCode ()];
						$status = '<span class="badge badge-' . $classStatus . '">' . $job->getJobstatusid ()->getNamestatus () . '</span>';
					}
					$tabvalues [] = '<p style="margin-bottom:5px;"> ETAT BAT : ' . $states . '</p><p style="margin-bottom:0px;">STATUS CDE : ' . $status . '</p>';
					// <th class="info">NUM</th>
					$spanRetard = '';
					if ($nbJours > 0) {
						$spanRetard = '<p><span class="badge badge-danger"><i class="fa fa-bell"></i> Retard : ' . $nbJours . ' jour(s)</span></p>';
					}
					$tabvalues [] = '<a target="_blank" data-toggle="tooltip" href="/commande/' . $job->getIdjob () . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur la commande">' . $job->getJobnumber () . '</a>' . $spanRetard;
					// <th class="info">TITRE</th>
					$titre = $job->getTitle ();
					if (strlen ( $job->getTitle () ) > 30) {
						//$titre = substr ( $job->getTitle (), 0, 30 ) . ' ...';
						$titre = mb_substr($job->getTitle (),0,30, "utf-8"). ' ...';
					}
					
					$spanTitre = '<a href="/commande/' . $job->getIdjob () . '" data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $job->getTitle () . '" data-original-title="Titre" class="popovers" style="color:#333333;">' . $titre . '</a>';
					$tabvalues [] = $spanTitre;
					// <th class="info">DATE</th>
					$dateCde = ($job->getDate () != null) ? $job->getDate ()->format ( 'd-m-Y' ) : '--';
					
					$tabvalues [] = '<p style="margin-bottom:5px;"> Date création : ' . $dateCde . '</p>';
					// $tabvalues[] = $dateCde;
					// <th class="info">QTE</th>
					$tabvalues [] = $job->getQuantity ();
					// <th class="info">PRIX</th>
					$prix = '<span class="badge badge-primary">' . $job->getPrice () . '</span>';
					$prixCommission = '<span class="badge badge-success">' . $job->getPricecommission () . '</span>';
					$prixPao = '<span class="badge badge-success">' . $job->getPricepao () . '</span>';
					$pf = ($job->getPricefournisseur () > 0) ? $job->getPricefournisseur () : '0.00';
					$prixFrs = '<span class="badge badge-danger">' . $pf . '</span>';
					
					$tabvalues [] = '<p style="margin-bottom:0px;">Prix vente: ' . $prix . '</p><p style="margin-bottom:0px;">Prix commission : ' . $prixCommission . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix achat : ' . $prixFrs . '</p>';
					// <th class="info">CONTACT</th>
					$spanContact = '';
					if ($job->getContactsid () > 0) {
						$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid () );
						if ($contact != null) {
							// $contact=new Contact();
							$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname () . ' ' . $contact->getLastname () . '</span></p>';
						}
					}
					$tabvalues [] = $spanContact;
					// <th class="info">FRS</th>
					$frs = ($job->getIdfksupplier () != null) ? $job->getIdfksupplier ()->getName () . ' (' . $job->getIdfksupplier ()->getCode () . ')' : '';
					$spanFrs = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Fournisseur : ' . $frs . '</span></p>';
					
					$deviseur = $com = '';
					if ($job->getIfkquote () != null) {
						if ($job->getIfkquote ()->getIdfkuser () > 0) {
							$deviseur = $admin_tools->getNameUser ( $job->getIfkquote ()->getIdfkuser () );
							$com = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Chargé d\'affaire : ' . $job->getIfkquote ()->getCommercialname () . ' (' . $job->getIfkquote ()->getCommercialcode () . ')</span></p>';
						}
					}
					$spanComDeviseur = '<p style="margin-bottom:0px;"><span class="badge badge-primary">Deviseur : ' . $deviseur . '</span></p>' . $com;
					
					$tabvalues [] = $spanFrs . $spanComDeviseur;
					
					$tabjson [] = $tabvalues;
					// }
					// }
				}
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function sdtTableContactsAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		
		$tabjson = array ();
		if ($id > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->Where ( 'c.customerid = :idclient' )->setParameter ( 'idclient', $id )
			//->andWhere ( 'c.isActive = 1' )
			//->groupBy ( 'c.emailcontact' )
			;
			
			$param=1;
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				if (isset($data_posted['param']) && !empty($data_posted['param'])){
					$param=$data_posted['param'];
				}
			}
			
			if ($param==1){
				$qb->andWhere ( 'c.isActive = 1' );
			}
			
			$qb->orderBy ( 'c.isfirst', 'DESC' )->addOrderBy ( 'c.isActive', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			// var_dump($results);
			if (count ( $results ) > 0) {
				foreach ( $results as $c ) {
					$tabvalues = array ();
					
					$spanActif='';
					if ($c->getIsActive()==0){
						$spanActif=' <span class="badge badge-danger"><i class="fa fa-eye-slash"></i> Non actif</span>';
					}
				/*	$spanFonction='<span class="badge" style="background-color: #673AB7;">Achat</span> ';
					if ($c->getTypecontact() != null){
						$spanFonction='<span class="badge" style="background-color: #673AB7;">'.$c->getTypecontact().'</span> ';
					}*/
					
					$spanIsFirst='';
					if ($c->getIsfirst()==1){
						$spanIsFirst=' <span class="badge badge-success"><i class="fa fa-user"></i> Principale</span>';
					}
					
					//Chercher si le contact associé a un devis ...pour le supprimer
					$r=$admin_tools->checkIfAssociedContact($c->getIdcontact());
					$btn_delete='';
					if ($r==0){
						$btn_delete = '<a  onclick="DLcontact('.$c->getIdcontact().')" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Supprimer le contact"> <i class="fa fa-trash"></i></a>';
					}
					
					$str = '<p style="margin-bottom:5px;">'.$c->getFirstname() . ' ' . $c->getLastname().$spanActif.$spanIsFirst.'</p>';
					
					$mobile = $c->getPhone();
					$phone = $mobile!=null ?' <span class="badge" style="background-color: #607D8B;"><i class="fa fa-phone" style="font-size: 11px;"></i>| '.$c->getPhone().'</span>':'';//$c->getPhone();
				/*	if ($phone != '') {
						$str .= '<p style="margin-bottom:5px;"><i class="fa fa-phone"></i> ' . $phone.'</p>';
					}*/
					$mobile = $c->getMobile();
					$mobile = $mobile!=null ?' <span class="badge" style="background-color: #607D8B;"><i class="fa fa-mobile" style="font-size: 11px;"></i>| '.$c->getMobile().'</span>':'';
					$msg='';$otherContacts=null;
					if($c->getPhone()!=null || $c->getMobile()!=null ){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' );
						if($c->getPhone()!=null && $c->getMobile()!=null)
							$qb->Where ( 'c.phone = :phone OR c.mobile = :mobile' )->setParameter ( 'phone', $c->getPhone() )->setParameter ( 'mobile', $c->getMobile() );	
						elseif($c->getPhone()!=null)
							$qb->Where ( 'c.phone = :phone' )->setParameter ( 'phone', $c->getPhone() );
						else 
							$qb->Where ( 'c.mobile = :mobile' )->setParameter ( 'mobile', $c->getMobile() );
							
						$qb->andWhere ( 'c.customerid != :customerid' )->setParameter ( 'customerid', $c->getCustomerid() )->groupBy('c.customerid');
						$otherContacts = $qb->getQuery ()->getResult ();
					}

					if($c->getFirstname()!=null || $c->getLastname()!=null ){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' );
						if($c->getFirstname()!=null && $c->getLastname()!=null)
							$qb->Where ( 'c.firstname = :firstname OR c.lastname = :lastname' )->setParameter ( 'firstname', $c->getFirstname() )->setParameter ( 'lastname', $c->getLastname() );
						elseif($c->getFirstname()!=null)
							$qb->Where ( 'c.firstname = :firstname' )->setParameter ( 'firstname', $c->getFirstname() );
						else 
							$qb->Where ( 'c.lastname = :lastname' )->setParameter ( 'lastname', $c->getLastname() );
							
						$qb->andWhere ( 'c.customerid != :customerid' )->setParameter ( 'customerid', $c->getCustomerid() )->groupBy('c.customerid');
						$otherContacts = $qb->getQuery ()->getResult ();
					}
					
					if($c->getEmailcontact()!=null ){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' );
						if($c->getEmailcontact()!=null)
							$qb->Where ( 'c.emailcontact = :emailcontact ')->setParameter ( 'emailcontact', $c->getEmailcontact() );
							
						$qb->andWhere ( 'c.customerid != :customerid' )->setParameter ( 'customerid', $c->getCustomerid() )->groupBy('c.customerid');
						$otherContacts = $qb->getQuery ()->getResult ();
					}
					

					if($otherContacts!=null){
						$msg ='<table>';
						foreach($otherContacts as $r){
							$customer = $this->getEntityManager()->find('Admin\Entity\Customer',$r->getCustomerid());
							$msg .= "<tr><td><a  target='_blank' href='/fiche_client/".$r->getCustomerid()."' style='color: #337ab7;'>".$customer->getNamecustomer()." <i class='fa fa-external-link' style='font-size: 11px;'></i></a></td><td> *** ".$r->getFirstname() . ' ' . $r->getLastname()."</td></tr>";
							// $msg .= "<tr><td><a  target='_blank' href='/fiche_client/".$r->getCustomerid()."' style='color: #337ab7;'>"." <i class='fa fa-external-link' style='font-size: 11px;'></i></a></td><td> *** ".$r->getFirstname() . ' ' . $r->getLastname()."</td></tr>";
						}
						$msg .='</table>';
						$msg = '<button type="button" class="btn btn-circle btn-xs red popovers" id="resultSearch"  data-container="body" data-trigger="click" data-html="true"  data-placement="bottom"  data-content="<b>Autres sociétés avec le même num :</b><br>' . $msg . '"><i class="fa fa-warning" style=""></i></button>';
					}
				/*	if ($mobile != '') {
						$str .= '<p style="margin-bottom:5px;"><i class="fa fa-phone"></i> ' . $mobile.'</p>';
					}*/
					$mail = $c->getEmailcontact();
			/*		if ($mail != '') {
						$str .= '<p style="margin-bottom:5px;"><i class="fa fa-envelope-o"></i> ' . $mail.'</p>';
					}*/
					// contact
					$tabvalues [] = $str;
					$tabvalues [] = $c->getTypecontact() != null?$c->getTypecontact():'Achat';
					$tabvalues [] = $phone.$mobile.$msg;
			//		$tabvalues [] = $mobile;
					$tabvalues [] = "<a href='mailto:$mail' style='color: #337ab7'>$mail</a>";
					$contact_compt = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy(['idcontactuser' => $c->getIdcontact()], []);
					$autologin = $contact_compt != null ? '<a href="' . $domaine . '/auto_login/' . $contact_compt[0]->getTokenbat() . '/0" class="btn btn-xs red pull-right" target="_blank" title="Se connecter à l\'espace client"> <i class="fa fa-sign-in"></i></a>':'';
					$task = '<a  onclick="getFormTask(0,0,'.$c->getCustomerid().'.'.$c->getIdcontact().')" class="btn btn-xs btn-primary" target="_blank" title="Créer une tache pour ce contact"> <i class="fa fa-text-width"></i></a>';
					$btn_mail = '<a onclick="getFormTask(0,5,'.$c->getIdcontact().')" data-toggle="tooltip" title="Envoi de mail" class="btn btn-xs btn-warning purple"><i class="fa fa-mail-forward"></i></a>';
					$btn_news = '<a onclick="FORM_RESEND_NEWS(this)" data-mail="'.$mail.'" data-toggle="tooltip" title="Envoyer la Newsletter" class="btn btn-xs btn-warning green"><i class="fa fa-xing"></i></a>';
						
					$btn_edit = '<a  onclick="getFormEditContact('.$c->getIdcontact().','.$c->getCustomerid().')" class="btn btn-xs btn-primary" data-toggle="tooltip" title="Editer le contact"> <i class="fa fa-edit"></i></a>';
					
					$btn_activate='';
					$title='Activer le contact';
					$classFaIcon='fa-eye';
					if ($c->getIsActive()==1){
						$title='Désactiver le contact';
						$classFaIcon='fa-eye-slash';
					}
					$btn_activate= '<a data-toggle="tooltip" title="'.$title.'" onclick="ADcontact(' . $c->getIdcontact() . ')" class="btn btn-xs yellow"><i class="fa '.$classFaIcon.'"></i></a>';
					
					$tabvalues [] = $task. $btn_mail . $autologin.$btn_edit.$btn_activate.$btn_news.$btn_delete;
					
					$tabjson [] = $tabvalues;
				}
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	// Fil d'actualité
	public function sdtTableEventsCustomerAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$tabjson = array ();
		if ($id > 0) {
			
			$IDS = array ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'u.iduser' 
			) )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $id );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $u ) {
					$IDS [] = $u ['iduser'];
				}
			}
			
			if (count ( $IDS ) > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->Where ( 'h.iduser IN (:ids)' )->setParameter ( 'ids', $IDS )->orderBy ( 'h.id', 'DESC' )->setMaxResults ( 100 );
				
				$results = $qb->getQuery ()->getResult ();
				// var_dump($results);
				if (count ( $results ) > 0) {
					foreach ( $results as $e ) {
						$tabvalues = array ();
						
						$str = '<div class="label label-sm label-info"><i class="fa fa-clock-o"></i> ' . $e->getDateevent ()->format ( 'd-m-Y H:i:s' ) . '</div> - ' . $e->getContentevent ();
						// Event
						$tabvalues [] = $str;
						
						$tabjson [] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function followsdtEventsCustomerAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );

		$tabjson = array ();
		if ($id > 0) {
			$IDS = array ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'u.iduser' 
			) )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $id );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $u ) {
					$IDS [] = $u ['iduser'];
				}
			}
			
			if (count ( $IDS ) > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->Where ( 'h.iduser IN (:ids)' )->setParameter ( 'ids', $IDS )->orderBy ( 'h.id', 'DESC' )->setMaxResults ( 100 );
				$results = $qb->getQuery ()->getResult ();
				
				$qbc = $this->getEntityManager ()->createQueryBuilder ();
				$qbc->select ( 'c' )->from ( 'Admin\Entity\HdTacheComment', 'c' )->where ( 'c.idCustomer = :idCustomer' )->setParameter ( 'idCustomer', $id )
				->andWhere ( 'c.isActive = :isActive' )->setParameter ( 'isActive', '1' )->andWhere ( 'c.idUser IS NOT NULL' )->orderBy ( 'c.dateComment', 'DESC' );
				$comments = $qbc->getQuery ()->getResult ();

				$tabevent = array ();
				$tabcomment = array ();

				if (count ( $results ) > 0) {
					foreach ( $results as $e ) {

						$tabevent[] = array(
							'idComment' => ($e->getId () != null) ? $e->getId () : '',   
							'idjob' => ($e->getContentevent () != null) ? $e->getContentevent () : '',   
							'date' => ($e->getDateevent () != null) ? $e->getDateevent ()->format ( 'd-m-Y' ) : '', 
							'type'=> "evenement"
						);
						
					}
				}

				if (count ( $comments ) > 0) {
					foreach ( $comments as $e ) {
						$tabcomment[] = array(
							'idOfcomment' => ($e->getId () != null) ? $e->getId () : '',   
							'comment' => ($e->getCommentaire () != null) ? $e->getCommentaire () : '',   
							'date' => ($e->getDateComment () != null) ? $e->getDateComment ()->format ( 'd-m-Y' ) : '', 
							'nameUser' => ($e->getNameUser () != null) ? $e->getNameUser () : '', 
							'type'=> "commentaire"
						);
						
					}
				}

			}
		}
		$resultsajax = array (
				"result" => $tabevent ,
				"comment" => $tabcomment
		);
		
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function showfollowsdtEventsCustomerAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	
		$tabjson = array ();
		if ($id > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->where ( 'h.id = :id' )->setParameter ( 'id', $id );
			
			$results = $qb->getQuery ()->getResult ();

			if (count ( $results ) > 0) {
				foreach ( $results as $e ) {
					$tabvalues = array ();

					$tabjson[] = array(
						'idComment' => ($e->getId () != null) ? $e->getId () : '',   
						'idjob' => ($e->getContentevent () != null) ? $e->getContentevent () : '',   
						'date' => ($e->getDateevent () != null) ? $e->getDateevent ()->format ( 'd-m-Y' ) : '', 
					);
					
				}
			}
		}
		$resultsajax = array (
				"result" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function showfollowsdtCommentCustomerAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	
		$tabjson = array ();
		if ($id > 0) {
			$qbc = $this->getEntityManager ()->createQueryBuilder ();
			$qbc->select ( 'c' )->from ( 'Admin\Entity\HdTacheComment', 'c' )->where ( 'c.id = :id' )->setParameter ( 'id', $id );
			$comments = $qbc->getQuery ()->getResult ();

			$tabcomment = array ();

			if (count ( $comments ) > 0) {
				foreach ( $comments as $e ) {
					$tabcomment[] = array(
						'idOfcomment' => ($e->getId () != null) ? $e->getId () : '',   
						'comment' => ($e->getCommentaire () != null) ? $e->getCommentaire () : '',   
						'date' => ($e->getDateComment () != null) ? $e->getDateComment ()->format ( 'd-m-Y' ) : '', 
						'nameUser' => ($e->getNameUser () != null) ? $e->getNameUser () : '', 
					);
					
				}
			}
		}
		$resultsajax = array (
				"comment" => $tabcomment
		);

		echo json_encode ( $resultsajax );
		exit ();
	}

	/**
	 * TUTO REACT JS PAGE
	 */
	public function reactjsAction() {
		$articles = array (
				0 => array (
						'title' => 'Titre article 1',
						'introduction' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
						'likes'=>5,
						'isLiked'=>1,
				),
				1 => array (
						'title' => 'Titre article 2',
						'introduction' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
						'likes'=>0,
						'isLiked'=>0,
				),
				2 => array (
						'title' => 'Titre article 3',
						'introduction' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
						'likes'=>3,
						'isLiked'=>1,
				) 
		);
		
		$viewModel = new ViewModel ( array (
				'articles' => $articles 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	//formappcalculepoids
	public function formappcalculepoidsAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sdtCurrenciesAction() {

		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCurrencies', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
		}

		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdCurrencies', 'c' )->orderBy ( 'c.code', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getId () . '" />';
				// <th>Code</th>
				$tabvalues [] = $c->getCode ();
				// <th>Libellé</th>
				$tabvalues [] = $c->getLabel ();
				// <th>Symbole</th>
				$tabvalues [] = $c->getSymbol ();
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDIT_CURRENCY(' . $c->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_delete='';
				if($admin_tools->canDeleteCurrency($c->getId ())){
					$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_CURRENCY(' . $c->getId () . ')" data-toggle="tooltip" title="Supprimer la devise" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				}
				$tabvalues [] = $btn_edit.$btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formcurrencyAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$c = null;
		if ($id > 0) {
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCurrencies', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'c' => $c 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formcurrencyprocessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data = array (
					"ID" => $data_posted ["ID"],
					"CODE" => (isset ( $data_posted ["CODE"] )) ? $data_posted ["CODE"] : null,
					"LABEL" => (isset ( $data_posted ["LABEL"] )) ? $data_posted ["LABEL"] : null, 
					"SYMBOL" => (isset ( $data_posted ["SYMBOL"] )) ? $data_posted ["SYMBOL"] : null,
			);
			$tools_id = $admin_tools->manageCurrencies ( $data );
			if ($tools_id > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sdtWcSettingsAction() {
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdWcSettings', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
		}
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdWcSettings', 'c' )->orderBy ( 'c.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getId () . '" />';
				// <th>Type</th>
				$tabvalues [] = $c->getType();														
				// <th>ID WC produit</th>
				$tabvalues [] = $c->getWcIdProduct();
				// <th>produit</th>
				$tabvalues [] = $c->getWcNameProduct();
				//<th>Fournisseur</th>
				$s=$admin_tools->getSupplierByCode($c->getCodeFrs());
				$frs=($s)?$s->getName().'('.$s->getCode().')':'';
				$tabvalues [] = $frs;
				//<th>Client</th>
				$nameCustomer=$admin_tools->getNameCustomerByCode($c->getCodeClient());
				$tabvalues [] = $nameCustomer.'('.$c->getCodeClient().')';
				//<th>Sous-traitant</th>
				$st=$admin_tools->getSupplierByCode($c->getCodeFrsSousTraitant());
				$frs_st=($st)?$st->getName().'('.$st->getCode().')':'';
				$tabvalues [] = $frs_st;
				//<th>Entité manager</th>
				$p=$admin_tools->getProjectManager($c->getCodeProjectManager());
				$em=($p)?$p->getName().'('.$p->getCode().')':'';
				$tabvalues [] = $em;
				//<th>Devise</th>
				$tabvalues [] = $admin_tools->getCurrencyById($c->getCurrencyId());
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDIT_WC_SETTING(' . $c->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_SETTING(' . $c->getId () . ')" data-toggle="tooltip" title="Supprimer" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] = $btn_edit.$btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formwcsettingAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$row = null;
		if ($id > 0) {
			$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdWcSettings', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'row' => $row 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function getJsonSelectsWcSettingsAction() {
		$param = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'param' );
		$json = array ();
		$admin_tools = $this->AdminTools ();
		if($param>0){
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if($param==1){
				$qb->select ('r')->from ( 'Admin\Entity\hdSupplier', 'r' )->where ( 'r.isactive = 1' );
			}elseif($param==2){
				$qb->select ('r')->from ( 'Admin\Entity\Customer', 'r' )->where ( 'r.intraprintcode IN(:codes)' )->setParameter ( 'codes', array('CH19284','CD19283') );
			}elseif($param==3){
				$qb->select ('r')->from ( 'Admin\Entity\hdSupplier', 'r' )->where ( 'r.isactive = 1' );
			}elseif($param==4){
				$qb->select ('r')->from ( 'Admin\Entity\hdProjectManagers', 'r' );
			}elseif($param==5){
				$qb->select ('r')->from ( 'Admin\Entity\HdWcProductVariations', 'r' )->groupBy('r.wcIdProduct');
			}elseif($param==6){
				$qb->select ('r')->from ( 'Admin\Entity\HdWcProductVariations', 'r' )->groupBy('r.quantity');
			}
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $c ) {
					if($param==2){
						$json ['"' . $c->getIntraprintcode() . '"'] = $c->getNamecustomer().' ('.$c->getIntraprintcode().')';
					}elseif($param==5){
						$devise=$admin_tools->getCurrencyById($c->getCurrencyId());
						$json ['"' . $c->getWcIdProduct() . '"'] = $c->getWcNameProduct().' ('.$devise.')';	
					}elseif($param==6){
						$json ['"' . $c->getQuantity() . '"'] = $c->getQuantity();	
					}else{
						$json ['"' . $c->getCode() . '"'] = $c->getName().' ('.$c->getCode().')';
					}
				}
			}
		}
	    echo json_encode ( $json );
	    exit ();
	}
	public function formWcSettingsProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data = array (
					"id" => (isset ( $data_posted ["id"] )) ? $data_posted ["id"] : 0,
					"type" => (isset ( $data_posted ["type"] )) ? $data_posted ["type"] : null,
					"wc_id_product" => (isset ( $data_posted ["wc_id_product"] )) ? $data_posted ["wc_id_product"] : null, 
					"wc_name_product" => (isset ( $data_posted ["wc_name_product"] )) ? $data_posted ["wc_name_product"] : null,
					"code_frs" => (isset ( $data_posted ["code_frs"] )) ? $data_posted ["code_frs"] : null,
					"code_client" => (isset ( $data_posted ["code_client"] )) ? $data_posted ["code_client"] : null,
					"code_frs_sous_traitant" => (isset ( $data_posted ["code_frs_sous_traitant"] )) ? $data_posted ["code_frs_sous_traitant"] : null,
					"code_project_manager" => (isset ( $data_posted ["code_project_manager"] )) ? $data_posted ["code_project_manager"] : null,
					"currency_id" => (isset ( $data_posted ["currency_id"] )) ? $data_posted ["currency_id"] : null,
			);
			$tools_id = $admin_tools->manageWcSettings ( $data );
			if ($tools_id > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sdtwcProductsAction() {
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdWcProductVariations', 'c' );
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdWcProductVariations', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}elseif($typeAction == 'filter'){
				//var_dump($data_posted);
				$wc_id_product = (isset ( $data_posted ['wc_id_product'] ) && ! empty ( $data_posted ['wc_id_product'] )) ? $data_posted ['wc_id_product'] : 0;
				$qte = (isset ( $data_posted ['quantity'] ) && ! empty ( $data_posted ['quantity'] )) ? $data_posted ['quantity'] : 0;
				if($wc_id_product>0){
					$qb->where ( 'c.wcIdProduct = :wcIdProduct' )->setParameter ( 'wcIdProduct', $wc_id_product );
				}
				if($qte>0){
					$qb->andWhere ( 'c.quantity = :quantity' )->setParameter ( 'quantity', $qte );
				}
			}
		}
		
		$qb->orderBy ( 'c.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getId () . '" />';											
				// <th>ID WC produit</th>
				$tabvalues [] = $c->getWcIdProduct();
				// <th>Produit</th>
				$tabvalues [] = $c->getWcNameProduct();
				// <th>Quantity</th>
				$tabvalues [] = $c->getQuantity();
				//<th>Pa</th>
				$tabvalues [] = $c->getPa();
				//<th>Pae</th>
				$tabvalues [] = $c->getPae();
				//<th>Devise</th>
				$tabvalues [] = $admin_tools->getCurrencyById($c->getCurrencyId());
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDIT_WC_VARIATION(' . $c->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_WC_VARIATION(' . $c->getId () . ')" data-toggle="tooltip" title="Supprimer" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] = $btn_edit.$btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formwcqteprixAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$row = null;
		if ($id > 0) {
			$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdWcProductVariations', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'row' => $row 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formWcQtePrixProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data = array (
					"id" => (isset ( $data_posted ["id"] )) ? $data_posted ["id"] : 0,
					"wc_id_product" => (isset ( $data_posted ["wc_id_product"] )) ? $data_posted ["wc_id_product"] : null, 
					"wc_name_product" => (isset ( $data_posted ["wc_name_product"] )) ? $data_posted ["wc_name_product"] : null,
					"quantity" => (isset ( $data_posted ["quantity"] )) ? $data_posted ["quantity"] : null,
					"pa" => (isset ( $data_posted ["pa"] )) ? $data_posted ["pa"] : null,
					"pae" => (isset ( $data_posted ["pae"] )) ? $data_posted ["pae"] : null,
					"currency_id" => (isset ( $data_posted ["currency_id"] )) ? $data_posted ["currency_id"] : null,
			);
			$tools_id = $admin_tools->manageWcProductVariations ( $data );
			if ($tools_id > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function importXlsWcAction() {
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$success = true;
		$error = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data_files = $request->getFiles ()->toArray ();
			if (count ( $data_files ) > 0) {
				$file_name = $data_files ['UPLOADED_FILES'] ['name'];
				$config = $this->getServiceLocator ()->get ( 'config' );
				$uploadPath = $config ['module_config'] ['excel_location'];
				$_destinationPath = $uploadPath . '/Importation/';
				if (! file_exists ( $_destinationPath )) {
					if (! mkdir ( $_destinationPath, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les exports xlxs...' );
					}
				}
				$path_xlsx = $_destinationPath . $file_name;
				if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_xlsx )) {
					$headerRow = 1;
					$globalArray = $admin_tools->getXlsData ( $path_xlsx, $headerRow );
					foreach ( $globalArray as $row ) {
						$id=$admin_tools->getWcProductVariations($row['wc_id_product'],$row['quantity'],$row['currency_id']);
						$data_wc=array(
							'id'=>$id,
							'wc_id_product'=>$row['wc_id_product'],
							'wc_name_product'=>$row['wc_name_product'],
							'quantity'=>$row['quantity'],
							'pa'=>$row['pa'],
							'pae'=>$row['pae'],
							'currency_id'=>$row['currency_id']
						);
						$var_id=$admin_tools->manageWcProductVariations($data_wc);

						if ($var_id > 0) {
							$success = true;
						} else {
							$error ++;
						}
					}
				}
			}
		}
		if ($error > 0) {
			$success = false;
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
public function exportWcAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			
			$data_posted = $request->getPost ();
			$headerXls = array (
					"wc_id_product",
					"wc_name_product",
					"quantity",
					"pa", 
					"pae",
					"currency_id" 
			);
			
			if (count ( $data_posted ['selection'] ) > 0) {
				$ids_array=$data_posted ['selection'];
				sort($ids_array);
				foreach ( $ids_array as $id ) {
					
					$p = $this->getEntityManager ()->find ( 'Admin\Entity\HdWcProductVariations', $id );
					$bodyXls [] = array (
							$p->getWcIdProduct (),
							$p->getWcNameProduct (),
							$p->getQuantity (),
							$p->getPa (),
							$p->getPae (),
							$p->getCurrencyId (),
					);
				}
				
				if (count ( $bodyXls ) > 0) {
					$admin_tools->getExportXls ( $headerXls, $bodyXls );
				}
			}
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function sdtProjectManagersAction() {
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdProjectManagers', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
		}
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdProjectManagers', 'c' )->orderBy ( 'c.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getId () . '" />';											
				// <th>NOM</th>
				$tabvalues [] = $c->getName().' ('.$c->getCode().')';
				// <th>Gérant</th>
				$tabvalues [] = $c->getManagerName();
				// <th>Téléphone</th>
				$tabvalues [] = $c->getPhoneNumber();
				//<th>Adresse</th>
				$adr=$c->getAdressOne().' '.$c->getAdressTwo();
				$tabvalues [] = $adr;
				//<th>Pays</th>
				$tabvalues [] = $c->getCountry();
				// <th>Action</th>
				$btn_edit = '<button type="button" onclick="EDIT_PROJECT_MANAGER(' . $c->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_PROJECT_MANAGER(' . $c->getId () . ')" data-toggle="tooltip" title="Supprimer" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] = $btn_edit.$btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function getformprojectmanagerAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$row = null;
		if ($id > 0) {
			$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdProjectManagers', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'c' => $row 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formProjectManagerProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data = array (
					"id" => (isset ( $data_posted ["id"] )) ? $data_posted ["id"] : 0,
					"code" => (isset ( $data_posted ["code"] )) ? $data_posted ["code"] : null, 
					"name" => (isset ( $data_posted ["name"] )) ? $data_posted ["name"] : null,
					"manager_name" => (isset ( $data_posted ["manager_name"] )) ? $data_posted ["manager_name"] : null,
					"phone_number" => (isset ( $data_posted ["phone_number"] )) ? $data_posted ["phone_number"] : null,
					"adress_one" => (isset ( $data_posted ["adress_one"] )) ? $data_posted ["adress_one"] : null,
					"adress_two" => (isset ( $data_posted ["adress_two"] )) ? $data_posted ["adress_two"] : null,
					"country" => (isset ( $data_posted ["country"] )) ? $data_posted ["country"] : null,
					"pdf_header" => (isset ( $data_posted ["pdf_header"] )) ? $data_posted ["pdf_header"] : null, 
			);
			$tools_id = $admin_tools->manageProjectManager ( $data );
			if ($tools_id > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function testAction() {
		//error_log('okkkkkkkkkkkkkkkk');
		$admin_tools = $this->AdminTools ();
		$idDevis=6692;
		$product_id=276;
		$sst=$admin_tools->isSousTraitance($product_id,'00042','HD');
		var_dump($sst);
		exit();
		$admin_tools->createJobFromQuoteForSst($idDevis);
		exit ();
	}
}


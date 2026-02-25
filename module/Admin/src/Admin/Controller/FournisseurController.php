<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\ViewModel;
use Admin\Entity\HdSupplier;
use Zend\View\Model\JsonModel;
use Exception;
use Admin\Entity\Contact;
use Admin\Entity\HdTypeContact;
use Admin\Entity\HdFilesSupplier;
use Admin\Entity\HdProductSupplier;
use Admin\Entity\RfqFamily;
use Admin\Entity\Profile;
use Admin\Entity\Lang;
use Libraries\fpdf\FPDF;
use Admin\Tools\PDFtools;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\Hdcontacthastype;
use Admin\Entity\Supplier;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\User;

class FournisseurController extends AbstractActionController {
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
	    $authenticationService = new AuthenticationService();
	    $authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
	    $loggedUser = $authenticationService->getIdentity();
	    if (! in_array ( $loggedUser->getRankuser (), array (
	        3,6
	    ) )) {
	        $this->getResponse ()->setStatusCode ( 404 );
	        return;
	    }
		return new ViewModel ();
	}
	public function getformsendmailAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'id' => $id 
		) )->setTerminal ( true );
		return $viewModel;
	}
	// get type contact
	public function gettypecontactfAction() {
		$json = array ();
		//
		$typs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTypeContact' )->findBy ( [ 
				'isConfigMail' => 0 
		] );
		// var_dump($typs);
		if (count ( $typs )) {
			foreach ( $typs as $typ ) {
				$json [] = array (
						'nom' => $typ->getCode (),
						'id' => $typ->getId () 
				);
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function sourcedatatablesuppliersAction() {
		$admin_tools = $this->AdminTools ();
		$tools = $this->StatistiquesTools ();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$filtre = $request->getPost ();
			if (isset ( $filtre ['search_value'] ) && ! empty ( $filtre ['search_value'] )) {
				$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.archived = 0' )->andWhere ( 's.code LIKE :code' )->orWhere ( 's.name LIKE :name' )->orWhere ( 's.firstnamecontact LIKE :firstnamecontact' )->orWhere ( 's.lastnamecontact LIKE :lastnamecontact' )->setParameter ( 'code', '%' . trim ( $filtre ['search_value'] ) . '%' )->setParameter ( 'name', '%' . trim ( $filtre ['search_value'] ) . '%' )->setParameter ( 'firstnamecontact', '%' . trim ( $filtre ['search_value'] ) . '%' )->setParameter ( 'lastnamecontact', '%' . trim ( $filtre ['search_value'] ) . '%' );
			}
		//Traitement edition ordre d'affichage
		  $idSupplier =(isset($filtre ["SUPPLIER_ID"]) && !empty($filtre ["SUPPLIER_ID"]))?$filtre ["SUPPLIER_ID"]:0;
		  $success=false;
		  if ($idSupplier>0){
		  	$data_supplier = array (
		  			"SUPPLIER_ID" => $idSupplier,
		  			"SUPPLIER_ORDRE_SHOW" => (isset ( $filtre ["SUPPLIER_ORDRE_SHOW"] )) ? $filtre ["SUPPLIER_ORDRE_SHOW"] : 0,
		  	);
		  	$tools_id_supplier = $admin_tools->manageSupplier ( $data_supplier );
		  	if ($tools_id_supplier>0){
		  		$success=true;
		  	}
		  	return new JsonModel ( array('success'=>$success) );
		  	exit();
		  }

			
			
		} else {
			$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.archived = 0' );
		}
		
		$qb->orderBy ( 's.ordre', 'ASC' );
		$suppliers = $qb->getQuery ()->getResult ();
		
		$START_DATE='2018-05-01 00:00:00';
		$dateNow = new \DateTime ();
		$END_DATE=$dateNow->format('Y-m-d H:i:s');
		
		$tabjson = array ();
		if (count ( $suppliers ) > 0) {
			foreach ( $suppliers as $s ) {
				// $s=new HdSupplier();
				
				$tabvalues = array ();
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $s->getId () . '" />';
				// <th>Ordre</th>
				$tabvalues [] = '<span class="label label-primary"><a style="cursor:pointer;" onclick="GET_MODAL_UPDATE_ORDER('.$s->getId ().')">'.$s->getOrdre ().' <i class="fa fa-pencil"></i></a></span>';
				// <th>Code</th>
				$tabvalues [] = $s->getCode ();
				// <th>Date de création</th>
				$tabvalues [] = $s->getCreationdate ()->format ( 'd-m-Y h:i:s' );
				// <th>Nom</th>
				$tabvalues [] = $s->getName ();
				// <th>Tél</th>
				$tabvalues [] = $s->getTel ();
				// <th>Email</th>
				$tabvalues [] = $s->getEmailcontact ();
				// <th>Contact</th>
				$tabvalues [] = $s->getGendercontact () . '. ' . $s->getFirstnamecontact () . ' ' . $s->getLastnamecontact ();
				// <th>Actif</th>
				$span_active = '<span class="label label-sm label-danger">Non</span>';
				$action = 'Activer';
				$fa = "fa-eye";
				if ($s->getIsactive () == 1) {
					$span_active = '<span class="label label-sm label-success">Oui</span>';
					$action = "Désactiver";
					$fa = "fa-eye-slash";
				}
				$tabvalues [] = $span_active;
				//Statistiques
				$TAB = $tools->get_stats_rfqs_frs ( $START_DATE, $END_DATE, $s->getId () );
				$STATS_NB_JOBS = $TAB ['STATS_NB_JOBS'];
				$STATS_TOTAL_RFQS = $TAB ['STATS_TOTAL_RFQS'];
				$STATS_ANNULATION_RFQS = $TAB ['STATS_ANNULATION_RFQS'];
				$STATS_ATT_RFQS = $TAB ['STATS_ATT_RFQS'];
				$STATS_TRTR_RFQS = $TAB ['STATS_TRTR_RFQS'];
				$STATS_TRTNR_RFQS = $TAB ['STATS_TRTNR_RFQS'];
				$STATS_REPENDU_RFQS= $TAB ['STATS_REPENDU_RFQS'];
				
				$span_infos='<p>Nombre de commandes : <span class="badge badge-success">'.$STATS_NB_JOBS.'</span></p>';
				$span_infos.='<p>Nombre de demandes : <span class="badge badge-info">'.$STATS_TOTAL_RFQS.'</span></p>';
				$span_infos.='<p>Demandes répondues : <span class="badge badge-success">'.$STATS_REPENDU_RFQS.'</span></p>';
				$span_infos.='<p>Demandes à traiter : <span class="badge badge-info">'.$STATS_ATT_RFQS.'</span></p>';
				$span_infos.='<p>Demandes traitées retenues : <span class="badge badge-success">'.$STATS_TRTR_RFQS.'</span></p>';
				$span_infos.='<p>Demandes traitées non retenues : <span class="badge badge-warning">'.$STATS_TRTNR_RFQS.'</span></p>';
				$span_infos.='<p>Demandes annulées : <span class="badge badge-danger">'.$STATS_ANNULATION_RFQS.'</span></p>';
				$tabvalues [] = $span_infos;
				// <th>Action</th>
				$btn_edit = '<a title="modifier fournisseur" href="/fournisseur/' . $s->getId () . '"  class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				$btn_delete = '<a title="supprimer fournisseur" onclick="DLF(' . $s->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$btn_activer_desactiver = '<button title="activer/désactiver fournisseur" onclick="ACTIVATION(' . $s->getId () . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i></button>';
				$btn_fiche_synthese = '<a title="voir fiche de renseignement fournisseur" target="__blank" href="/pdf/' . $s->getId () . '"  class="btn btn-xs yellow"><i class="fa fa-file"></i></a>';
				//connexion
				$btnAutoLogin='';
				$idUser = $admin_tools->checkUserSupplierByEmailOrIdContact ( $s->getId (), $s->getEmailcontact(), 0 );
				if ($idUser>0){
					$user=$this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
			//		if ($user->getTokenbat()==md5($idUser)){
						$btnAutoLogin = '<a title="visualiser commande" href="' . $domaine . '/auto_login/' . $user->getTokenbat() . '/0" class="btn default red btn-xs pull-right" target="_incognito"> <i class="fa fa-sign-in"></i></a>';
			//		}
				}
				$tabvalues [] = $btn_edit . $btn_delete . $btn_activer_desactiver . $btn_fiche_synthese . $btnAutoLogin;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formfournisseurAction() {
		$admin_tools = $this->AdminTools ();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		if (! in_array ( $loggedUser->getRankuser (), array (
		    3
		) )) {
		    $this->getResponse ()->setStatusCode ( 404 );
		    return;
		}
		$supplier = null;
		$spanConnexion='<i class="fa fa-warning"></i> Pas de compte (Principal) MYHD. Merci de vérifier les contacts.';
		if ($idSupplier > 0) {
			// $supplier = new HdSupplier();
			$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );
			$btnAutoLogin='';
			$idUser = $admin_tools->checkUserSupplierByEmailOrIdContact ( $idSupplier, $supplier->getEmailcontact(), 0 );
			error_log($idUser);
			if ($idUser>0){
				$user=$this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
				if ($user->getTokenbat()==md5($idUser)){
					$btnAutoLogin = '<a href="' . $domaine . '/auto_login/' . $user->getTokenbat() . '/0" class="btn default blue-stripe btn-xs" target="_incognito"> <i class="fa fa-sign-in"></i> Autologin </a>';
				}
				$spanConnexion='<strong><i class="fa fa-info-circle"></i> Informations de connexion MYHD :</strong><p style="margin-top:5px;"> Login : '.$user->getLoginuser().' '.$btnAutoLogin.'</p>';
			}
			
		}
		return new ViewModel ( array (
				'supplier' => $supplier,
				'spanConnexion'=>$spanConnexion
		) );
	}
	public function formsupplierprocessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = true;
		$tools_id_supplier = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idSupplier = $data_posted ["SUPPLIER_ID"];

			$data_supplier = array (
					"SUPPLIER_ID" => $idSupplier,
					"SUPPLIER_DATE_CREATION" => ($idSupplier == 0) ? new \DateTime () : null,
					"SUPPLIER_DATE_UPDATE" => ($idSupplier > 0) ? new \DateTime () : null,
					"SUPPLIER_ACTIF" => (isset ( $data_posted ["SUPPLIER_ACTIF"] )) ? $data_posted ["SUPPLIER_ACTIF"] : 0,
					"SUPPLIER_ORDRE_SHOW" => (isset ( $data_posted ["SUPPLIER_ORDRE_SHOW"] )) ? $data_posted ["SUPPLIER_ORDRE_SHOW"] : 0,
					"SUPPLIER_TYPE_SOCIETE" => (isset ( $data_posted ["TYPE_SOCIETE"] )) ? $data_posted ["TYPE_SOCIETE"] : null,
					"SUPPLIER_SOCIAL_RAISON" => (isset ( $data_posted ["SOCIAL_RAISON"] )) ? $data_posted ["SOCIAL_RAISON"] : null,
					"SUPPLIER_SIRET" => (isset ( $data_posted ["SIRET"] )) ? $data_posted ["SIRET"] : null,
					"SUPPLIER_SIREN" => (isset ( $data_posted ["SIREN"] )) ? $data_posted ["SIREN"] : null,
					"SUPPLIER_TVA" => (isset ( $data_posted ["TVA"] )) ? $data_posted ["TVA"] : null,
					"SUPPLIER_WEBSITE" => (isset ( $data_posted ["WEBSITE"] )) ? $data_posted ["WEBSITE"] : null,
					"SUPPLIER_CIVILITE" => (isset ( $data_posted ["CIVILITE"] )) ? $data_posted ["CIVILITE"] : null,
					"SUPPLIER_FIRSTNAME" => (isset ( $data_posted ["FIRSTNAME"] )) ? $data_posted ["FIRSTNAME"] : null,
					"SUPPLIER_LASTNAME" => (isset ( $data_posted ["LASTNAME"] )) ? $data_posted ["LASTNAME"] : null,
					"SUPPLIER_EMAIL" => (isset ( $data_posted ["EMAIL"] )) ? $data_posted ["EMAIL"] : null,
					"SUPPLIER_TEL" => (isset ( $data_posted ["TEL"] )) ? $data_posted ["TEL"] : null,
					"SUPPLIER_MOBILE" => (isset ( $data_posted ["PORTABLE"] )) ? $data_posted ["PORTABLE"] : null,
					"SUPPLIER_FAX" => (isset ( $data_posted ["FAX"] )) ? $data_posted ["FAX"] : null,
					"SUPPLIER_ADRESS1" => (isset ( $data_posted ["ADRESS1"] )) ? $data_posted ["ADRESS1"] : null,
					"SUPPLIER_ADRESS2" => (isset ( $data_posted ["ADRESS2"] )) ? $data_posted ["ADRESS2"] : null,
					"SUPPLIER_ADRESS3" => (isset ( $data_posted ["ADRESS3"] )) ? $data_posted ["ADRESS3"] : null,
					"SUPPLIER_CP" => (isset ( $data_posted ["CP"] )) ? $data_posted ["CP"] : null,
					"SUPPLIER_CITY" => (isset ( $data_posted ["CITY"] )) ? $data_posted ["CITY"] : null,
					"SUPPLIER_COUNTRY" => (isset ( $data_posted ["COUNTRY"] )) ? $data_posted ["COUNTRY"] : null 
			);

			$tools_id_supplier = $admin_tools->manageSupplier ( $data_supplier );
		
			if ($tools_id_supplier > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Fournisseur créer avec succès.<p>';
				
				// Creation du compte fournisseur
				$idUser = $admin_tools->checkUserSupplier ( $tools_id_supplier );
				if ($idUser == 0) {
					$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $tools_id_supplier );
					if ($supplier) {
						$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
						$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
						$login = $admin_tools->generatedLoginUser ( $supplier->getCode (), $supplier->getName () );
						$data_user = array (
								"id" => 0,
								"langIdlang" => $lang,
								"genderUser" => $supplier->getGendercontact (),
								"firstnameUser" => $supplier->getFirstnamecontact (),
								"lastnameUser" => $supplier->getLastnamecontact (),
								"emailUser" => $supplier->getEmailcontact (),
								"dateRegisterUser" => time (),
								"ipUser" => $_SERVER ['REMOTE_ADDR'],
								"loginUser" => $login,
								"passwordUser" => sha1 ( 'myhd' ),
								"rankUser" => 11,
								"isActiveUser" => 1,
								"profileid" => $profileid,
								"idCustomer" => 0,
								"idContactUser" => 0,
								"idFkSupplier" => $tools_id_supplier 
						);
						$tools_id_user = $admin_tools->manageUser ( $data_user );
					}
				}
			}
			// var_dump($tools_id_supplier);
			// die();
		}
		$responseJson = array (
				'success' => $success,
				'title' => $title,
				'message' => $message,
				'id' => $tools_id_supplier 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sourcedatatablesuppliercontactsAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$tabjson = array ();
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'c.idcontact', 'DESC' );
			$contacts = $qb->getQuery ()->getResult ();
			if (count ( $contacts ) > 0) {
				foreach ( $contacts as $c ) {
					// $c=new Contact();
					
					$tabvalues = array ();
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getIdcontact () . '" />';
					// <th>Contact</th>
					$tabvalues [] = $c->getGendercontact () . ' ' . $c->getFirstname () . ' ' . $c->getLastname ();
					// <th>Fonction</th>
					$tabvalues [] = $c->getFonction ();
					// <th>Type</th>
					// $tabvalues [] = $c->getTypecontact ();
					// <th>Tél - Fax - Portable</th>
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 't' )->from ( 'Admin\Entity\Hdcontacthastype', 't' )->where ( 't.idcontact = :contact' )->setParameter ( 'contact', $c->getIdcontact () )->orderBy ( 't.id', 'ASC' );
					$query = $qb->getQuery ();
					$types = $query->getResult ();
					$typescontact = "";
					if (count ( $types ) > 0) {
						foreach ( $types as $t ) {
							
							$typ = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeContact', $t->getIdtype () );
							// $typ=new HdTypeContact();
							$typescontact .= '<span class="label label-warning" title="' . $typ->getLabel () . '">  ' . $typ->getCode () . '</span>&nbsp;';
						}
					}
					$tabvalues [] = $typescontact;
					$spanPhone = '';
					if ($c->getPhone ())
						$spanPhone = '<span class="label label-info"> <i class="fa fa-phone"></i> ' . $c->getPhone () . '</span>&nbsp;';
					
					$spanFax = '';
					if ($c->getFax ())
						$spanFax = '<span class="label label-info"> <i class="fa fa-fax"></i> ' . $c->getFax () . '</span>&nbsp;';
					
					$spanMobile = '';
					if ($c->getMobile ())
						$spanMobile = '<span class="label label-info"> <i class="fa fa-mobile"></i> ' . $c->getMobile () . '</span>';
					
					$tabvalues [] = $spanPhone . $spanFax . $spanMobile;
					// <th>Email</th>
					$tabvalues [] = $c->getEmailcontact ();
					//<th>Connexion User</th>
					$btn_activate_compte='';
					$bloquedAccount='';
					$spanConnexion='<span class="badge badge-warning"><i class="fa fa-warning"></i> Pas de compte</span>';
					$idUser = $admin_tools->checkUserSupplierByEmailOrIdContact ( $c->getIdfksupplier (), $c->getEmailcontact (), $c->getIdcontact () );
					if ($idUser>0){
						$user=$this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
						$btnAutoLogin='';
						if ($user->getTokenbat()==md5($idUser) && $user->getIsactiveuser()==1){
							$btnAutoLogin = '<a href="' . $domaine . '/auto_login/' . $user->getTokenbat() . '/0" class="btn default blue-stripe btn-xs" target="_incognito"> <i class="fa fa-sign-in"></i> Autologin </a>';
						}
						$spanConnexion='<span class="label label-primary">Login : '.$user->getLoginuser().'</span> '.$btnAutoLogin;
						//Compte bloqué isactiveuser
						$bloquedAccount='<badge class="badge badge-danger">Compte désactivé</span>';
						$title='Activer le compte';
						$classFaIcon='fa-eye';
						if ($user->getIsactiveuser()==1){
							$bloquedAccount='<badge class="badge badge-success">Compte activé</span>';
							$title='Désactiver le compte';
							$classFaIcon='fa-eye-slash';
						}
						$btn_activate_compte= '<a data-toggle="tooltip" title="'.$title.'" onclick="ADACCOUNT(' . $idUser . ')" class="btn btn-xs purple"><i class="fa '.$classFaIcon.'"></i></a>';
					}
					$tabvalues [] =$spanConnexion.$bloquedAccount;
					// <th>Action</th>
					$btn_edit = '<a data-toggle="tooltip" title="Editer le contact" onclick="EDITCONTACT(' . $c->getIdcontact () . ',' . $c->getIdfksupplier () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
					$btn_delete = '<a data-toggle="tooltip" title="Supprimer le contact" onclick="DLcontact(' . $c->getIdcontact () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
					
					$tabvalues [] = $btn_edit . $btn_delete.$btn_activate_compte;
					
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

	public function formcontactAction() {
		$idContact = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idS' );
		$contact = null;
		$typescontact = null;
		if ($idContact > 0) {
			$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $idContact );
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 't' )->from ( 'Admin\Entity\Hdcontacthastype', 't' )->where ( 't.idcontact = :contact' )->setParameter ( 'contact', $idContact )->orderBy ( 't.id', 'ASC' );
			$query = $qb->getQuery ();
			$types = $query->getResult ();
			
			if (count ( $types ) > 0) {
				foreach ( $types as $t ) {
					$typ = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeContact', $t->getIdtype () );
					
					$typescontact [] = $typ;
				}
			}
		}
		// var_dump($typescontact);
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'contact' => $contact,
				'idSupplier' => $idSupplier,
				'typescontact' => $typescontact 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function gettypescontactAction() {
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeContact', 't' )->where ( 't.isConfigMail=0' )->orderBy ( 't.code', 'ASC' );
		$query = $qb->getQuery ();
		$types = $query->getResult ();
		
		if (count ( $types ) > 0) {
			foreach ( $types as $t ) {
				// $t=new HdTypeContact();
				$json ['"' . $t->getCode () . '"'] = $t->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function gettypessocieteAction() {
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeFrs', 't' )->orderBy ( 't.code', 'ASC' );
		$query = $qb->getQuery ();
		$types = $query->getResult ();
		
		if (count ( $types ) > 0) {
			foreach ( $types as $t ) {
				// $t=new HdTypeContact();
				$json ['"' . $t->getCode () . '"'] = $t->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function getTypesFileAction() {
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeFiles', 't' )->orderBy ( 't.code', 'ASC' );
		$query = $qb->getQuery ();
		$types = $query->getResult ();
		
		if (count ( $types ) > 0) {
			foreach ( $types as $t ) {
				// $t=new HdTypeContact();
				$json ['"' . $t->getCode () . '"'] = $t->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function formcontactprocessingAction() {
		$request = $this->getRequest ();
		$success = true;
		$tools_id_contact = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idContact = $data_posted ["CONTACT_ID"];
			$idSupplier = $data_posted ["SUPPLIER_ID"];
			$data_contact = array (
					"CONTACT_ID" => $idContact,
					"CONTACT_FKSUPPLIER_ID" => $idSupplier,
					"CONTACT_CIVILITE" => (isset ( $data_posted ["CONTACT_CIVILITE"] )) ? $data_posted ["CONTACT_CIVILITE"] : null,
					"CONTACT_FIRSTNAME" => (isset ( $data_posted ["CONTACT_FIRSTNAME"] )) ? $data_posted ["CONTACT_FIRSTNAME"] : null,
					"CONTACT_LASTNAME" => (isset ( $data_posted ["CONTACT_LASTNAME"] )) ? $data_posted ["CONTACT_LASTNAME"] : null,
					"CONTACT_FONCTION" => (isset ( $data_posted ["CONTACT_FONCTION"] )) ? $data_posted ["CONTACT_FONCTION"] : null,
					"CONTACT_TYPE" => (isset ( $data_posted ["CONTACT_TYPE"] )) ? $data_posted ["CONTACT_TYPE"] : null,
					"CONTACT_TEL" => (isset ( $data_posted ["CONTACT_TEL"] )) ? $data_posted ["CONTACT_TEL"] : null,
					"CONTACT_FAX" => (isset ( $data_posted ["CONTACT_FAX"] )) ? $data_posted ["CONTACT_FAX"] : null,
					"CONTACT_MOBILE" => (isset ( $data_posted ["CONTACT_MOBILE"] )) ? $data_posted ["CONTACT_MOBILE"] : null,
					"CONTACT_EMAIL" => (isset ( $data_posted ["CONTACT_EMAIL"] )) ? $data_posted ["CONTACT_EMAIL"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id_contact = $admin_tools->manageContact ( $data_contact );
			
			if ($tools_id_contact > 0) {
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 't' )->from ( 'Admin\Entity\Hdcontacthastype', 't' )->where ( 't.idcontact = :contact' )->setParameter ( 'contact', $idContact )->orderBy ( 't.id', 'ASC' );
				$query = $qb->getQuery ();
				$types = $query->getResult ();
				
				if (count ( $types ) > 0) {
					foreach ( $types as $t ) {
						try {
							$this->getEntityManager ()->remove ( $t );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
						// $typ = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeContact', $t->getId() );
						// $typescontact[]=$typ;
					}
				}
				
				if ($data_posted ["select2_typecontact"] != '') {
					$idtype = explode ( ',', $data_posted ["select2_typecontact"] );
					foreach ( $idtype as $idtype ) {
						$data_contact_type = array (
								"CONTACT_ID" => $tools_id_contact,
								"CONTACT_TYPE_ID" => $idtype 
						);
						$tools_id_contacttype = $admin_tools->manageContactType ( $data_contact_type );
					}
				}
				
				// Creation d'un compte pour connexion
				$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
				$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
				
				$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $tools_id_contact );
				if ($contact != null && $idSupplier > 0) {
					
					$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );
					
					$idUser = $admin_tools->checkUserSupplierByEmailOrIdContact ( $idSupplier, $contact->getEmailcontact (), $tools_id_contact );
					if ($idUser == 0) {//Cas de creation user
						$nameContact=$contact->getFirstname ().$contact->getLastname ().$supplier->getName();
						$login = $admin_tools->generatedLoginUser ( $supplier->getCode (), $nameContact );
						$data_user = array (
								"id" => $idUser,
								"langIdlang" => $lang,
								"genderUser" => $contact->getGendercontact (),
								"firstnameUser" => $contact->getFirstname (),
								"lastnameUser" => $contact->getLastname (),
								"emailUser" => $contact->getEmailcontact (),
								"dateRegisterUser" => time (),
								"ipUser" => $_SERVER ['REMOTE_ADDR'],
								"loginUser" => $login,
								"passwordUser" => sha1 ( 'myhd18*' ),
								"rankUser" => 11,
								"isActiveUser" => 1,
								"profileid" => $profileid,
								"idCustomer" => 0,
								"idContactUser" => 0,
								"idFkSupplier" => $idSupplier,
								"idcontactsupplier" => $tools_id_contact 
						);
					}else {
						//Cas de mise a jour user
						$data_user = array (
								"id" => $idUser,
								"genderUser" => $contact->getGendercontact (),
								"firstnameUser" => $contact->getFirstname (),
								"lastnameUser" => $contact->getLastname (),
								"emailUser" => $contact->getEmailcontact (),
								"idFkSupplier" => $idSupplier,
								"idcontactsupplier" => $tools_id_contact
						);
					}
					$tools_user = $admin_tools->manageUser ( $data_user );
				}
				
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>contact créer avec succès.<p>';
			}
		}
		$responseJson = array (
				'success' => $success,
				'title' => $title,
				'message' => $message,
				'id' => $tools_id_contact 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sourcedatatablefilessupplierAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$tabjson = array ();
		
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			
			$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesSupplier', 'f' )->where ( 'f.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'f.id', 'DESC' );
			$query = $qb->getQuery ();
			$fichiers = $query->getResult ();
			if (count ( $fichiers ) > 0) {
				foreach ( $fichiers as $f ) {
					
					// $f = new HdFilesSupplier ();
					
					$tabvalues = array ();
					// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $f->getId () . '" />';
					// <th>Type</th>
					$tabvalues [] = $f->getTypefile ();
					// <th>Description</th>
					$spanNameFile = '<p>Fichier : <span class="label label-info">' . $f->getNamefile () . '</span></p>';
					$tabvalues [] = $spanNameFile . '<p>Déscription : ' . $f->getDescription () . '</p>';
					// <th>Fichier</th>
					// $tabvalues [] = $f->getNamefile ();
					
					// <th>Date</th>
					$tabvalues [] = ($f->getUploaddate () != null) ? $f->getUploaddate ()->format ( 'd-m-Y h:i:s' ) : '';
					// <th>Action</th>
					$path = base64_decode ( $f->getPath () );
					
					$fileName = $f->getNamefile ();
					$tab = explode ( '.', $fileName );
					$extension = null;
					$btn_show = '';
					if (count ( $tab ) > 0) {
						$extension = strtolower ( $tab [1] );
					}
					
					if ($extension != null) {
						if (in_array ( $extension, array (
								'jpg',
								'gif',
								'png' 
						) )) {
							$btn_show = '<a href="/' . $path . '" class="fancybox-button btn btn-xs yellow" rel="gallery" data-rel="fancybox-button"><i class="fa fa-search"></i></a>';
						}
						if ($extension == 'pdf') {
							$btn_show = '<a href="/' . $path . '" class="fancybox-button btn btn-xs blue" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
						}
					}
					
					// $btn_show_pdf = '<a href="/' . $path_pdf . '" class="fancybox-button btn btn-xs blue" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
					$btn_delete = '<button type="button" onclick="DLF(' . $f->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					$btn_edit = '<button type="button" onclick="EDIT_DESC(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
					$tabvalues [] = $btn_edit . $btn_delete . $btn_show;
					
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
	public function getpluploadAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'idSupplier' => $idSupplier 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function uploadfilesAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		if ($this->getRequest ()->isPost ()) {
			if ($idSupplier > 0) {
				
				$dateNow = new \DateTime ();
				$folderYear = $dateNow->format ( 'Y' );
				
				$config = $this->getServiceLocator ()->get ( 'config' );
				$path_upload = $config ['module_config'] ['upload_location'];
				// var_dump($path_upload);
				$_destinationPath = 'public/' . $path_upload . "/" . $folderYear;
				
				// var_dump($_destinationPath);
				// Get the original file name from $_FILES
				$file_name = $_FILES ['file'] ['name'];
				// Remove any characters you don't want
				// The below code will remove anything that is not a-z, 0-9 or a dot.
				$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
				$newNamePdf = 'F_' . $idSupplier . '_' . $file_name;
				
				$pathRootOldPdf = $_destinationPath . '/' . $file_name;
				$pathRootNewNamePdf = $_destinationPath . '/' . $newNamePdf;
				
				$path_a_encoder = $path_upload . "/" . $folderYear . '/' . $newNamePdf;
				
				// var_dump($pathRootOldPdf.' '.$pathRootNewNamePdf);
				// die();
				
				// Create target dir
				if (! file_exists ( $_destinationPath )) {
					if (! mkdir ( $_destinationPath, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les pdf...' );
					}
				}
				
				if (move_uploaded_file ( $_FILES ["file"] ["tmp_name"], $_destinationPath . '/' . $file_name )) {
					if (rename ( $pathRootOldPdf, $pathRootNewNamePdf )) {
						
						// $tab=explode('public', $pathRootNewNamePdf);
						
						// 1 - stocker dans la table hd_files_supplier
						$data_file = array (
								'PATH_FILE' => base64_encode ( $path_a_encoder ),
								'UPLOAD_DATE' => $dateNow,
								'FILE_TYPE' => 'AUTRE',
								'NAME_FILE' => $newNamePdf,
								'ID_SUPPLIER' => $idSupplier 
						);
						$admin_tools = $this->AdminTools ();
						$tools_id_file = $admin_tools->manageFile ( $data_file );
					}
				}
			}
		}
		exit ();
	}
	public function deletefilessupplierAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$fichier = $this->getEntityManager ()->find ( 'Admin\Entity\HdFilesSupplier', $id );
					// $fichier=new HdFilesSupplier();
					$chemin_vers_fichier = 'public/' . base64_decode ( $fichier->getPath () );
					
					// 2 -Supprimer la ligne fichier
					try {
						$this->getEntityManager ()->remove ( $fichier );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
					
					$Message = "The file does not exist";
					if (file_exists ( $chemin_vers_fichier )) {
						if (! unlink ( $chemin_vers_fichier )) {
							$Message = "Error deleting";
						} else {
							$Message = "Deleted";
						}
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function sourcedatatableproductssupplierAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$tabjson = array ();
		
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdProductSupplier', 'p' )->leftJoin ( 'Admin\Entity\RfqFamily', 'f', \Doctrine\ORM\Query\Expr\Join::WITH, 'p.idfkfamilyproduct = f.idfamily' )->where ( 'p.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'p.id', 'DESC' );
			
			$query = $qb->getQuery ();
			$results = $query->getResult ();
			
			// var_dump($results);
			
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					
					// $f = new HdProductSupplier();
					
					$tabvalues = array ();
					// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $f->getId () . '" />';
					// <th>Produit</th>
					$tabvalues [] = $f->getIdfkfamilyproduct ()->getNamefamily ();
					// <th>Code</th>
					$tabvalues [] = $f->getIdfkfamilyproduct ()->getCodefamily ();
					// <th>Qte Min</th>
					$tabvalues [] = $f->getQtemin ();
					// <th>Qte Max</th>
					$tabvalues [] = $f->getQtemax ();
					// <th>Action</th>
					$btn_edit = '<button type="button" onclick="EDIT_QTES(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
					$btn_delete = '<button type="button" onclick="DISSOCIER(' . $f->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					$tabvalues [] = $btn_edit . $btn_delete;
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
	public function dissocierproductsupplierAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$ps = $this->getEntityManager ()->find ( 'Admin\Entity\HdProductSupplier', $id );
					try {
						$this->getEntityManager ()->remove ( $ps );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function getproductstoassociateAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'idSupplier' => $idSupplier 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function sourcedatatableproductstoassociateAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$tabjson = array ();
		
		if ($idSupplier > 0) {
			
			$ids = $admin_tools->getIdsProductsSupplier ( $idSupplier );
			//
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$select = $qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' )->where ( 'f.idparentfamily IS NULL' )->

			orderBy ( 'f.idfamily', 'DESC' );
			
			if (count ( $ids ) > 0) {
				$select->andWhere ( 'f.idfamily NOT IN (:ids)' )->setParameter ( 'ids', $ids );
			}
			
			$query = $qb->getQuery ();
			$results = $query->getResult ();
			
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					
					// $f =new RfqFamily();
					
					$tabvalues = array ();
					// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
					$tabvalues [] = '<input type="checkbox" name="DT_ID_FAMILY_PRODUCT" class="checkboxes" value="' . $f->getIdfamily () . '" /><input type="hidden" id="DT_ID_SUPPLIER_' . $f->getIdfamily () . '" name="DT_ID_SUPPLIER" value="' . $idSupplier . '" />';
					// <th>Produit</th>
					$tabvalues [] = $f->getNamefamily ();
					// <th>Code</th>
					$tabvalues [] = $f->getCodefamily ();
					// <th>Qte Min</th>
					$tabvalues [] = '<input type="text" name="DT_QTE_MIN" id="DT_QTE_MIN_' . $f->getIdfamily () . '" class="form-control input-small" value="0">';
					// <th>Qte Max</th>
					$tabvalues [] = '<input type="text" name="DT_QTE_MAX" id="DT_QTE_MAX_' . $f->getIdfamily () . '" class="form-control input-small" value="0">';
					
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
	public function addproductssupplierAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $tab ) {
					$data = $tab;
					$admin_tools = $this->AdminTools ();
					$tools_id = $admin_tools->manageProductSupplier ( $data );
					if (! $tools_id > 0) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function formeditqtesAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$p = null;
		if ($id > 0) {
			$p = $this->getEntityManager ()->find ( 'Admin\Entity\HdProductSupplier', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'p' => $p 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function updateqtesprocessingAction() {
		$request = $this->getRequest ();
		$success = true;
		$tools_id_contact = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$id = $data_posted ["PS_ID"];
			$data = array (
					"ID" => $id,
					"qteMin" => (isset ( $data_posted ["QTE_MIN"] )) ? $data_posted ["QTE_MIN"] : null,
					"qteMax" => (isset ( $data_posted ["QTE_MAX"] )) ? $data_posted ["QTE_MAX"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id = $admin_tools->manageProductSupplier ( $data );
			
			if ($tools_id > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Mise a jour avec succès.<p>';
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
	/**
	 * Supprimer un fournisseur
	 * Notez bien que le fournisseur ne peut pas etre supprimer mais archiver
	 * Champ archived
	 */
	public function deletesupplierAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$data = array (
							'SUPPLIER_ID' => $id,
							'SUPPLIER_ARCHIVED' => 1 
					);
					$admin_tools = $this->AdminTools ();
					$tools_id = $admin_tools->manageSupplier ( $data );
					
					if (! $tools_id > 0) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function activationsupplierAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $id );
					$param = 0;
					if ($supplier->getIsactive () == 0) {
						$param = 1;
					}
					
					$data = array (
							'SUPPLIER_ID' => $id,
							'SUPPLIER_ACTIF' => $param 
					);
					$admin_tools = $this->AdminTools ();
					$tools_id = $admin_tools->manageSupplier ( $data );
					
					if (! $tools_id > 0) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function importsuppliersAction() {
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
						
						$idSupplier = $data ["ID"];
						
						$actif = 0;
						if (isset ( $data ["ACTIF"] ) && $data ["ACTIF"] == 'Oui') {
							$actif = 1;
						}
						
						$data_supplier = array (
								"SUPPLIER_ID" => $idSupplier,
								"SUPPLIER_DATE_CREATION" => ($idSupplier == 0) ? new \DateTime () : null,
								"SUPPLIER_DATE_UPDATE" => ($idSupplier > 0) ? new \DateTime () : null,
								"SUPPLIER_ACTIF" => $actif,
								"SUPPLIER_SOCIAL_RAISON" => (isset ( $data ["RAISON SOCIAL"] )) ? $data ["RAISON SOCIAL"] : null,
								"SUPPLIER_SIRET" => (isset ( $data ["SIRET"] )) ? $data ["SIRET"] : null,
								"SUPPLIER_SIREN" => (isset ( $data ["SIREN"] )) ? $data ["SIREN"] : null,
								"SUPPLIER_TVA" => (isset ( $data ["NUMÉRO DE TVA"] )) ? $data ["NUMÉRO DE TVA"] : null,
								
								"SUPPLIER_WEBSITE" => (isset ( $data ["SITE WEB"] )) ? $data ["SITE WEB"] : null,
								"SUPPLIER_CIVILITE" => (isset ( $data ["CIVILITÉ"] )) ? $data ["CIVILITÉ"] : null,
								
								"SUPPLIER_FIRSTNAME" => (isset ( $data ["PRÉNOM DU CONTACT"] )) ? $data ["PRÉNOM DU CONTACT"] : null,
								"SUPPLIER_LASTNAME" => (isset ( $data ["NOM DU CONTACT"] )) ? $data ["NOM DU CONTACT"] : null,
								
								"SUPPLIER_EMAIL" => (isset ( $data ["EMAIL DU CONTACT"] )) ? $data ["EMAIL DU CONTACT"] : null,
								"SUPPLIER_TEL" => (isset ( $data ["TEL"] )) ? $data ["TEL"] : null,
								"SUPPLIER_PORTABLE" => (isset ( $data ["PORTABLE"] )) ? $data ["PORTABLE"] : null,
								"SUPPLIER_FAX" => (isset ( $data ["FAX"] )) ? $data ["FAX"] : null,
								"SUPPLIER_ADRESS1" => (isset ( $data ["ADRESSE 1"] )) ? $data ["ADRESSE 1"] : null,
								"SUPPLIER_ADRESS2" => (isset ( $data ["ADRESSE 2"] )) ? $data ["ADRESSE 2"] : null,
								"SUPPLIER_ADRESS3" => (isset ( $data ["ADRESSE 3"] )) ? $data ["ADRESSE 3"] : null,
								"SUPPLIER_CP" => (isset ( $data ["CP"] )) ? $data ["CP"] : null,
								"SUPPLIER_CITY" => (isset ( $data ["VILLE"] )) ? $data ["VILLE"] : null,
								"SUPPLIER_COUNTRY" => (isset ( $data ["PAYS"] )) ? $data ["PAYS"] : null 
						);
						
						$tools_id_supplier = $admin_tools->manageSupplier ( $data_supplier );
						
						if ($tools_id_supplier > 0) {
							// Creation du compte fournisseur
							$idUser = $admin_tools->checkUserSupplier ( $tools_id_supplier );
							if ($idUser == 0) {
								$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $tools_id_supplier );
								if ($supplier) {
									$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
									$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
									$login = $admin_tools->generatedLoginUser ( $supplier->getCode (), $supplier->getName () );
									$data_user = array (
											"id" => 0,
											"langIdlang" => $lang,
											"genderUser" => $supplier->getGendercontact (),
											"firstnameUser" => $supplier->getFirstnamecontact (),
											"lastnameUser" => $supplier->getLastnamecontact (),
											"emailUser" => $supplier->getEmailcontact (),
											"dateRegisterUser" => time (),
											"ipUser" => $_SERVER ['REMOTE_ADDR'],
											"loginUser" => $login,
											"passwordUser" => sha1 ( 'myhd' ),
											"rankUser" => 11,
											"isActiveUser" => 1,
											"profileid" => $profileid,
											"idCustomer" => 0,
											"idContactUser" => 0,
											"idFkSupplier" => $tools_id_supplier 
									);
									$tools_id_user = $admin_tools->manageUser ( $data_user );
								}
							}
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
	public function exportsuppliersAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			
			$data_posted = $request->getPost ();
			$headerXls = array (
					"ID",
					'CODE',
					'RAISON SOCIAL',
					'SIRET',
					"SIREN",
					"NUMÉRO DE TVA",
					"SITE WEB",
					"CIVILITÉ",
					"PRÉNOM DU CONTACT",
					"NOM DU CONTACT",
					"EMAIL DU CONTACT",
					"TEL",
					"FAX",
					"ADRESSE 1",
					"ADRESSE 2",
					"ADRESSE 3",
					"CP",
					"VILLE",
					"PAYS",
					"ACTIF" 
			);
			
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$supplier = new HdSupplier ();
					$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $id );
					
					$active = 'Non';
					if ($supplier->getIsactive () > 0) {
						$active = 'Oui';
					}
					
					$bodyXls [] = array (
							$supplier->getId (),
							$supplier->getCode (),
							$supplier->getName (),
							$supplier->getSiret (),
							$supplier->getSiren (),
							$supplier->getTva (),
							$supplier->getWebsiteadress (),
							$supplier->getGendercontact (),
							$supplier->getFirstnamecontact (),
							$supplier->getLastnamecontact (),
							$supplier->getEmailcontact (),
							$supplier->getTel (),
							$supplier->getFax (),
							$supplier->getAdressone (),
							$supplier->getAdresstwo (),
							$supplier->getAdressthree (),
							$supplier->getZipcode (),
							$supplier->getCity (),
							$supplier->getCountry (),
							$active 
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
	public function exportcontactsAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		if ($request->isPost ()) {
			
			$data_posted = $request->getPost ();
			$headerXls = array (
					"ID",
					"CIVILITÉ",
					"PRÉNOM",
					"NOM",
					"FONCTION",
					"TYPE",
					"TEL",
					"FAX",
					"PORTABLE",
					"EMAIL" 
			);
			
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$c = new Contact ();
					$c = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $id );
					
					$bodyXls [] = array (
							$c->getIdcontact (),
							$c->getGendercontact (),
							$c->getFirstname (),
							$c->getLastname (),
							$c->getFonction (),
							$c->getTypecontact (),
							$c->getPhone (),
							$c->getFax (),
							$c->getMobile (),
							$c->getEmailcontact () 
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
	public function importcontactsAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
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
						
						$idContact = $data ["ID"];
						
						$data_contact = array (
								"CONTACT_ID" => $idContact,
								"CONTACT_FKSUPPLIER_ID" => $idSupplier,
								"CONTACT_CIVILITE" => (isset ( $data ["CIVILITÉ"] )) ? $data ["CIVILITÉ"] : null,
								"CONTACT_FIRSTNAME" => (isset ( $data ["PRÉNOM"] )) ? $data ["PRÉNOM"] : null,
								"CONTACT_LASTNAME" => (isset ( $data ["NOM"] )) ? $data ["NOM"] : null,
								"CONTACT_FONCTION" => (isset ( $data ["FONCTION"] )) ? $data ["FONCTION"] : null,
								"CONTACT_TYPE" => (isset ( $data ["TYPE"] )) ? $data ["TYPE"] : null,
								"CONTACT_TEL" => (isset ( $data ["TEL"] )) ? $data ["TEL"] : null,
								"CONTACT_FAX" => (isset ( $data ["FAX"] )) ? $data ["FAX"] : null,
								"CONTACT_MOBILE" => (isset ( $data ["PORTABLE"] )) ? $data ["PORTABLE"] : null,
								"CONTACT_EMAIL" => (isset ( $data ["EMAIL"] )) ? $data ["EMAIL"] : null 
						);
						
						$tools_id = $admin_tools->manageContact ( $data_contact );
						if (! $tools_id > 0) {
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
	public function formeditdescriptionAction() {
		$idFile = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$f = null;
		if ($idFile > 0) {
			$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdFilesSupplier', $idFile );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'f' => $f 
		) )->setTerminal ( true );
		return $viewModel;
	}
	// updatedescfileprocessing
	public function updatedescfileprocessingAction() {
		$request = $this->getRequest ();
		$success = true;
		$tools_id_contact = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$id = $data_posted ["FILE_ID"];
			$data = array (
					"ID" => $id,
					"FILE_DESC" => (isset ( $data_posted ["FILE_DESC"] )) ? $data_posted ["FILE_DESC"] : null,
					"FILE_TYPE" => (isset ( $data_posted ["FILE_TYPE"] )) ? $data_posted ["FILE_TYPE"] : null 
			);
			$admin_tools = $this->AdminTools ();
			$tools_id = $admin_tools->manageFile ( $data );
			
			if ($tools_id > 0) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Mise a jour avec succès.<p>';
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
	// Fiche de renseignements fournisseur
	public function fichesupplierAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$supplier = null;
		if ($idSupplier > 0) {
			// $supplier = new HdSupplier();
			$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );
		}
		return new ViewModel ( array (
				'supplier' => $supplier 
		) );
	}
	public function checkexistemailAction() {
		$op = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'op' );
		$success = true;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if ($op == 1) {
				$requestedEmail = $data_posted ['EMAIL'];
			} else if ($op == 2) {
				$requestedEmail = $data_posted ['CONTACT_EMAIL'];
				$emailContact = $data_posted ['EMAIL_CONTACT'];
			}else if ($op == 3) {
				$requestedEmail = $data_posted ['representativemail'];
				$emailRep = $data_posted ['EMAIL_REP'];
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if ($op == 1) {
				$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.emailcontact = :emailcontact' )->setParameter ( 'emailcontact', $requestedEmail );
			} elseif ($op == 2) {
				
				if ($emailContact==$requestedEmail){
					echo json_encode ( $success );
					exit ();
				}
				
				$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.emailcontact = :emailcontact' )->setParameter ( 'emailcontact', $requestedEmail );
			}elseif ($op == 3) {
				
				if ($emailRep==$requestedEmail){
					echo json_encode ( $success );
					exit ();
				}
				
				$qb->select ( 'r' )->from ( 'Admin\Entity\Representative', 'r' )->where ( 'r.representativemail = :representativemail' )->setParameter ( 'representativemail', $requestedEmail );
			}
			$query = $qb->getQuery ();
			$results = $query->getResult ();
			
			if (count ( $results ) > 0) {
				$success = false;
			}
		}
		echo json_encode ( $success );
		exit ();
	}
	public function ficheSynthesePdfSupplierAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		if ($idSupplier > 0) {
			$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );
			// $supplier=new HdSupplier();
			// Creation pdf
			$pdf = new PDFtools ();
			$titre = 'FICHE DE RENSEIGNEMENTS FOURNISSEUR';
			$pdf->SetTitle ( $titre );
			$pdf->SetTitreHeader ( $titre );
			$pdf->AliasNbPages ();
			$pdf->AddPage ();
			$pdf->SetAuthor ( 'HAVET DIGITAL' );
			// $pdf->SetFont ( 'Arial', '', 20 );
			// Informations
			$pdf->TitreChapitre ( 'INFORMATIONS' );
			$pdf->SetFont ( '', '', 9 );
			
			$txt = 'Code : ' . $supplier->getCode () . "\n" . 'Type de société : ' . $supplier->getTypefrs () . "\n" . 'Raison sociale : ' . $supplier->getName () . "\n" . 'SIRET : ' . $supplier->getSiret () . "\n" . 'SIREN : ' . $supplier->getSiren () . "\n" . 'Numéro de TVA : ' . $supplier->getTva () . "\n" . 'Site web : ' . $supplier->getWebsiteadress () . "\n" . 'Contact : ' . $supplier->getGendercontact () . ' ' . $supplier->getFirstnamecontact () . ' ' . $supplier->getLastnamecontact () . "\n" . 'Email : ' . $supplier->getEmailcontact () . "\n" . 'Tél - Fax : ' . $supplier->getTel () . ' - ' . $supplier->getFax () . "\n" . 'Adresse : ' . $supplier->getAdressone () . ' ' . $supplier->getAdresstwo () . ' ' . $supplier->getAdressthree () . "\n" . 'CP - Ville - Pays : ' . $supplier->getZipcode () . ' - ' . $supplier->getCity () . ' - ' . $supplier->getCountry ();
			
			// $pdf->MultiCell(95,10,$txt,1,0,'L');
			$pdf->PrintChapter ( utf8_decode ( $txt ) );
			$pdf->Ln ( 2 );
			
			// List des contacts
			$pdf->TitreChapitre ( 'CONTACTS' );
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'c.idcontact', 'DESC' );
			$contacts = $qb->getQuery ()->getResult ();
			
			$data = array ();
			if (count ( $contacts ) > 0) {
				foreach ( $contacts as $c ) {
					$data [] = array (
							utf8_decode ( $c->getGendercontact () . ' ' . $c->getFirstname () . ' ' . $c->getLastname () ),
							utf8_decode ( $c->getFonction () ),
							utf8_decode ( $c->getTypecontact () ),
							utf8_decode ( $c->getEmailcontact () ),
							utf8_decode ( $c->getPhone () . ' - ' . $c->getFax () . ' - ' . $c->getMobile () ) 
					);
				}
			}
			
			if (count ( $data ) > 0) {
				// Titres des colonnes
				$header = array (
						'Contact',
						'Fonction',
						'Type',
						'Email',
						utf8_decode ( 'Tél - Fax - Portable' ) 
				);
				$pdf->FancyTable ( $header, $data, 'TABLE_CONTACTS' );
			} else {
				$pdf->SetFont ( '', '', 9 );
				$pdf->Cell ( 0, 5, utf8_decode ( 'Pas de contact' ), 0, 1 );
				$pdf->Ln ( 2 );
			}
			
			$pdf->TitreChapitre ( 'DOCUMENTS' );
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesSupplier', 'f' )->where ( 'f.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'f.id', 'DESC' );
			$query = $qb->getQuery ();
			$fichiers = $query->getResult ();
			$data = array ();
			if (count ( $fichiers ) > 0) {
				foreach ( $fichiers as $f ) {
					$data [] = array (
							utf8_decode ( $f->getTypefile () ),
							utf8_decode ( $f->getDescription () ),
							utf8_decode ( ($f->getUploaddate () != null) ? $f->getUploaddate ()->format ( 'd-m-Y' ) : '' ) 
					);
				}
			}
			
			if (count ( $data ) > 0) {
				// Titres des colonnes
				$header = array (
						'Type',
						utf8_decode ( 'Déscription' ),
						'Date' 
				);
				$pdf->FancyTable ( $header, $data, 'TABLE_FILES' );
			} else {
				$pdf->SetFont ( '', '', 9 );
				$pdf->Cell ( 0, 5, utf8_decode ( 'Pas de fichier' ), 0, 1 );
				$pdf->Ln ( 2 );
			}
			
			$pdf->TitreChapitre ( 'PRODUITS' );
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdProductSupplier', 'p' )->leftJoin ( 'Admin\Entity\RfqFamily', 'f', \Doctrine\ORM\Query\Expr\Join::WITH, 'p.idfkfamilyproduct = f.idfamily' )->where ( 'p.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'p.id', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			$data = array ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					$data [] = array (
							utf8_decode ( $f->getIdfkfamilyproduct ()->getNamefamily () ),
							utf8_decode ( ($f->getIdfkfamilyproduct ()->getCodefamily ()) ? $f->getIdfkfamilyproduct ()->getCodefamily () : '--' ),
							utf8_decode ( ($f->getQtemin ()) ? $f->getQtemin () : '--' ),
							utf8_decode ( ($f->getQtemax ()) ? $f->getQtemax () : '--' ) 
					);
				}
			}
			
			if (count ( $data ) > 0) {
				$header = array (
						'Produit',
						'Code',
						utf8_decode ( 'Quantité Min' ),
						utf8_decode ( 'Quantité Max' ) 
				);
				$pdf->FancyTable ( $header, $data, 'TABLE_PRODUITS' );
			} else {
				$pdf->SetFont ( '', '', 9 );
				$pdf->Cell ( 0, 5, utf8_decode ( 'Pas de produit' ), 0, 1 );
				$pdf->Ln ( 2 );
			}
			
			$pdf->Output ();
		}
		exit ();
	}
	public function activationCompteContactAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $id );
					$param = 0;
					if ($user->getIsactiveuser () == 0) {
						$param = 1;
					}
						
					$data = array (
							'id' => $id,
							'isActiveUser' => $param
					);
					$admin_tools = $this->AdminTools ();
					$tools_id = $admin_tools->manageUser ( $data );
						
					if (! $tools_id > 0) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error > 0) {
			$success = false;
		}
		$response = array (
				'success' => $success
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function formeditorderfrsAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$supplier = null;
		if ($idSupplier > 0) {
			$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );	
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'supplier' => $supplier,
		) )->setTerminal ( true );
		return $viewModel;
	}
}


<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\Contact;
use Admin\Entity\User;
use Admin\Entity\Customer;
use Admin\Entity\HdEvents;
use Admin\Entity\Representative;
use Admin\Entity\HdTeam;
use Admin\Entity\HdRepresentativeTeam;
use Admin\Entity\HdProjectManagers;

class CrmController extends AbstractActionController {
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
	public function newclientAction() {
		$viewModel = new ViewModel ();
		return $viewModel;
	}
	
	public function followrelationAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$c = null;
		$mt = array ();
		if ($idCustomer > 0) {
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idCustomer );
			if ($c->getMetiersmyhd () != '') {
				$mt = explode ( ';', $c->getMetiersmyhd () );
			}
		}
		$viewModel = new ViewModel ( array (
				'c' => $c,
				'mt' => $mt,
				'loggedUser' => $loggedUser 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function formclientAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$c = null;
		$mt = array ();
		if ($idCustomer > 0) {
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idCustomer );
			// $c=new Customer();
			if ($c->getMetiersmyhd () != '') {
				$mt = explode ( ';', $c->getMetiersmyhd () );
			}
		}
		$viewModel = new ViewModel ( array (
				'c' => $c,
				'mt' => $mt,
				'loggedUser' => $loggedUser 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function checkClientExistAction() {
		$admin_tools = $this->AdminTools ();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$request = $this->getRequest ();
		$success = false;

		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$fname=$data_posted ["namecustomer"].' '.$data_posted ["lastnamecustomer"];
			// $lname=$data_posted ["lastnamecustomer"];
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer = :fname')->setParameter ('fname', $fname);
			$query = $qb->getQuery ();
			$results = $query->getResult ();

			if (count ( $results ) > 0) {
				$success = true;
			}
		}
	
		$responseJson = array (
				'success' => $success
		);
		
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function formNewclientProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$tools_id_customer = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump ( $data_posted );
			// die ();
			
			$idCustomer = $data_posted ["idcustomer"];
			$firstnamecustomer = (isset ( $data_posted ["namecustomer"] ) && ! empty ( $data_posted ["namecustomer"] )) ? $data_posted ["namecustomer"] : null;
			$lastnamecustomer = (isset ( $data_posted ["lastnamecustomer"] ) && ! empty ( $data_posted ["lastnamecustomer"] )) ? $data_posted ["lastnamecustomer"] : null;
			
			$namecustomer = $firstnamecustomer . ' ' . $lastnamecustomer;

			$isdealer = (isset ( $data_posted ["isdealer"] ) && ! empty ( $data_posted ["isdealer"] )) ? $data_posted ["isdealer"] : 0;
			$isactive = (isset ( $data_posted ["isactive"] ) && ! empty ( $data_posted ["isactive"] )) ? $data_posted ["isactive"] : 0;
			
			$dNow = new \DateTime ();
			
			$metiersmyhd = '';
			if (isset ( $data_posted ["MT_MYHD"] ) && ! empty ( $data_posted ["MT_MYHD"] )) {
				if (count ( $data_posted ["MT_MYHD"] ) > 0) {
					$i = count ( $data_posted ["MT_MYHD"] );
					foreach ( $data_posted ["MT_MYHD"] as $k => $M ) {
						$pv = ($i - 1 != $k) ? ';' : '';
						$metiersmyhd .= $M . $pv;
					}
				}
			}
			
			$currency_id=(isset ( $data_posted ["currency"] ) && ! empty ( $data_posted ["currency"] )) ? $data_posted ["currency"] : null;
			
			$data = array (
					'idcustomer' => $idCustomer,
					'creationdate' => ($idCustomer < 1) ? $dNow : null,
					'updatedate' => ($idCustomer > 0) ? $dNow : null,
					'namecustomer' => $namecustomer,
					'lastnamecustomer' => $lastnamecustomer,
					'siret' => (isset ( $data_posted ["siret"] ) && ! empty ( $data_posted ["siret"] )) ? $data_posted ["siret"] : null,
					
					'adresse' => (isset ( $data_posted ["adresse"] ) && ! empty ( $data_posted ["adresse"] )) ? $data_posted ["adresse"] : null,
					'city' => (isset ( $data_posted ["city"] ) && ! empty ( $data_posted ["city"] )) ? $data_posted ["city"] : null,
					'zipcode' => (isset ( $data_posted ["zipcode"] ) && ! empty ( $data_posted ["zipcode"] )) ? $data_posted ["zipcode"] : null,
					'country' => (isset ( $data_posted ["country"] ) && ! empty ( $data_posted ["country"] )) ? $data_posted ["country"] : null,
					
					'phone' => (isset ( $data_posted ["phone"] ) && ! empty ( $data_posted ["phone"] )) ? $data_posted ["phone"] : null,
					'emailprincipal' => (isset ( $data_posted ["emailprincipal"] ) && ! empty ( $data_posted ["emailprincipal"] )) ? $data_posted ["emailprincipal"] : null,
					'secteur' => (isset ( $data_posted ["secteur"] ) && ! empty ( $data_posted ["secteur"] )) ? $data_posted ["secteur"] : null,
					'effectif' => (isset ( $data_posted ["effectif"] ) && ! empty ( $data_posted ["effectif"] )) ? $data_posted ["effectif"] : null,
					'formsociete' => (isset ( $data_posted ["formsociete"] ) && ! empty ( $data_posted ["formsociete"] )) ? $data_posted ["formsociete"] : null,
					'caannuel' => (isset ( $data_posted ["caannuel"] ) && ! empty ( $data_posted ["caannuel"] )) ? $data_posted ["caannuel"] : null,
					'nbvisites' => (isset ( $data_posted ["nbvisites"] ) && ! empty ( $data_posted ["nbvisites"] )) ? $data_posted ["nbvisites"] : null,
					'tauxmarge' => (isset ( $data_posted ["tauxmarge"] ) && ! empty ( $data_posted ["tauxmarge"] )) ? $data_posted ["tauxmarge"] : null,
					
					'typeclient' => (isset ( $data_posted ["typeclient"] ) && ! empty ( $data_posted ["typeclient"] )) ? $data_posted ["typeclient"] : null,
					
					'expert' => (isset ( $data_posted ["expert"] ) && ! empty ( $data_posted ["expert"] )) ? $data_posted ["expert"] : null,
					'fax' => (isset ( $data_posted ["fax"] ) && ! empty ( $data_posted ["fax"] )) ? $data_posted ["fax"] : null,
					'siteweb' => (isset ( $data_posted ["siteweb"] ) && ! empty ( $data_posted ["siteweb"] )) ? $data_posted ["siteweb"] : null,
					
					'domaineactivites' => (isset ( $data_posted ["domaineactivites"] ) && ! empty ( $data_posted ["domaineactivites"] )) ? $data_posted ["domaineactivites"] : null,
					'filiale' => (isset ( $data_posted ["filiale"] ) && ! empty ( $data_posted ["filiale"] )) ? $data_posted ["filiale"] : null,
					'siren' => (isset ( $data_posted ["siren"] ) && ! empty ( $data_posted ["siren"] )) ? $data_posted ["siren"] : null,
					
					'secteurgeo' => (isset ( $data_posted ["secteurgeo"] ) && ! empty ( $data_posted ["secteurgeo"] )) ? $data_posted ["secteurgeo"] : null,
					'codeape' => (isset ( $data_posted ["codeape"] ) && ! empty ( $data_posted ["codeape"] )) ? $data_posted ["codeape"] : null,
					'nbvisitesarealise' => (isset ( $data_posted ["nbvisitesarealise"] ) && ! empty ( $data_posted ["nbvisitesarealise"] )) ? $data_posted ["nbvisitesarealise"] : null,
					'notegenerale' => (isset ( $data_posted ["notegenerale"] ) && ! empty ( $data_posted ["notegenerale"] )) ? $data_posted ["notegenerale"] : null,
					
					'limitCsafe' => (isset ( $data_posted ["limitCsafe"] ) && ! empty ( $data_posted ["limitCsafe"] )) ? $data_posted ["limitCsafe"] : null,
					
					'lastvisite' => (isset ( $data_posted ["lastvisite"] ) && ! empty ( $data_posted ["lastvisite"] )) ? new \DateTime ( $data_posted ["lastvisite"] ) : null,
					'notecreditsafe' => (isset ( $data_posted ["notecreditsafe"] ) && ! empty ( $data_posted ["notecreditsafe"] )) ? $data_posted ["notecreditsafe"] : null,
					
					'datecreditsafe' => (isset ( $data_posted ["datecreditsafe"] ) && ! empty ( $data_posted ["datecreditsafe"] )) ? new \DateTime ( $data_posted ["datecreditsafe"] ) : null,
					'tva' => (isset ( $data_posted ["tva"] ) && ! empty ( $data_posted ["tva"] )) ? $data_posted ["tva"] : null,
					
					// 'codebp' => (isset ( $data_posted ["codebp"] ) && ! empty ( $data_posted ["codebp"] )) ? $data_posted ["codebp"] : null,
					// 'numerocpt' => (isset ( $data_posted ["numerocpt"] ) && ! empty ( $data_posted ["numerocpt"] )) ? $data_posted ["numerocpt"] : null,
					// 'domiciliation' => (isset ( $data_posted ["domiciliation"] ) && ! empty ( $data_posted ["domiciliation"] )) ? $data_posted ["domiciliation"] : null,
					// 'codeguichet' => (isset ( $data_posted ["codeguichet"] ) && ! empty ( $data_posted ["codeguichet"] )) ? $data_posted ["codeguichet"] : null,
					// 'clerib' => (isset ( $data_posted ["clerib"] ) && ! empty ( $data_posted ["clerib"] )) ? $data_posted ["clerib"] : null,
					// 'domiciliationiban' => (isset ( $data_posted ["domiciliationiban"] ) && ! empty ( $data_posted ["domiciliationiban"] )) ? $data_posted ["domiciliationiban"] : null,
					
					'tvaintra' => (isset ( $data_posted ["tvaintra"] ) && ! empty ( $data_posted ["tvaintra"] )) ? $data_posted ["tvaintra"] : null,
					'representative' => (isset ( $data_posted ["representative"] ) && ! empty ( $data_posted ["representative"] )) ? $data_posted ["representative"] : null,
					'methodeReglement' => (isset ( $data_posted ["methodeReglement"] ) && ! empty ( $data_posted ["methodeReglement"] )) ? $data_posted ["methodeReglement"] : null,
					'modeReglement' => (isset ( $data_posted ["modeReglement"] ) && ! empty ( $data_posted ["modeReglement"] )) ? $data_posted ["modeReglement"] : null,
					'delaiReglement' => (isset ( $data_posted ["delaiReglement"] ) && ! empty ( $data_posted ["delaiReglement"] )) ? $data_posted ["delaiReglement"] : null,
					'name_contact_facturation' => (isset ( $data_posted ["name_contact_facturation"] ) && ! empty ( $data_posted ["name_contact_facturation"] )) ? $data_posted ["name_contact_facturation"] : null,
					'tel_contact_facturation' => (isset ( $data_posted ["tel_contact_facturation"] ) && ! empty ( $data_posted ["tel_contact_facturation"] )) ? $data_posted ["tel_contact_facturation"] : null,
					'mail_contact_facturation' => (isset ( $data_posted ["mail_contact_facturation"] ) && ! empty ( $data_posted ["mail_contact_facturation"] )) ? $data_posted ["mail_contact_facturation"] : null,
					
					'adresse_facturation' => (isset ( $data_posted ["adresse_facturation"] ) && ! empty ( $data_posted ["adresse_facturation"] )) ? $data_posted ["adresse_facturation"] : null,
					'city_facturation' => (isset ( $data_posted ["city_facturation"] ) && ! empty ( $data_posted ["city_facturation"] )) ? $data_posted ["city_facturation"] : null,
					'zipcode_facturation' => (isset ( $data_posted ["zipcode_facturation"] ) && ! empty ( $data_posted ["zipcode_facturation"] )) ? $data_posted ["zipcode_facturation"] : null,
					'country_facturation' => (isset ( $data_posted ["country_facturation"] ) && ! empty ( $data_posted ["country_facturation"] )) ? $data_posted ["country_facturation"] : null,
					'descgeneral' => (isset ( $data_posted ["descgeneral"] ) && ! empty ( $data_posted ["descgeneral"] )) ? $data_posted ["descgeneral"] : null,
					'isdealer' => $isdealer,
					// 'enabled' => ($data_posted ["country_facturation"] == 'Actif') ? 1 : 0,
					// 'customerMarginCode' => $client->cf_1259,
					'fabname' => (isset ( $data_posted ["expert"] ) && ! empty ( $data_posted ["expert"] )) ? $data_posted ["expert"] : null,
					
					'caprevisionnel' => (isset ( $data_posted ["caprevisionnel"] ) && ! empty ( $data_posted ["caprevisionnel"] )) ? $data_posted ["caprevisionnel"] : null,
					'remfinancier' => (isset ( $data_posted ["remfinancier"] ) && ! empty ( $data_posted ["remfinancier"] )) ? $data_posted ["remfinancier"] : null,
					'isglobalblocked' => (isset ( $data_posted ["isglobalblocked"] ) && ! empty ( $data_posted ["isglobalblocked"] )) ? $data_posted ["isglobalblocked"] : 0,
					'metiersmyhd' => $metiersmyhd,
					'isactive' => $isactive,
			        'currencyId' => $currency_id,
			);
			
			$tools_id_customer = $admin_tools->manageCustomer ( $data );
			if($data_posted ["formsociete"]=='Autre / Particulier'){
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.customerid = :id' )->setParameter ( 'id', $idCustomer);
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) == 0) {
					$this->formNewContactProcessing1Action ($tools_id_customer,$data);
				}
			}

			if ($tools_id_customer > 0) {
				
				$code = null;
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array (
						'c.intraprintcode' 
				) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $tools_id_customer );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0) {
					$code = $rs [0] ['intraprintcode'];
				}
				
				if ($idCustomer < 1 || empty ( $code )) {
					$intraprintcode = $admin_tools->generateCodeClient ( $namecustomer, $tools_id_customer );
					// var_dump($intraprintcode);
					if (isset ( $intraprintcode ) && ! empty ( $intraprintcode )) {
						$data = array (
								'idcustomer' => $tools_id_customer,
								'intraprintcode' => $intraprintcode 
						);
						
						$tools_id = $admin_tools->manageCustomer ( $data );
					}
				}
				
				// Ajouter une adresse de livraison principal cas nouveau client
				
				if ($idCustomer == 0) {
					$dataadresseL = array (
							"ID" => 0,
							"Libelle" => (isset ( $data_posted ["adresse"] ) && ! empty ( $data_posted ["adresse"] )) ? $data_posted ["adresse"] : null,
							"Adresse1" => (isset ( $data_posted ["adresse"] ) && ! empty ( $data_posted ["adresse"] )) ? $data_posted ["adresse"] : null,
							"CodePostal" => (isset ( $data_posted ["zipcode"] ) && ! empty ( $data_posted ["zipcode"] )) ? $data_posted ["zipcode"] : null,
							"Ville" => (isset ( $data_posted ["city"] ) && ! empty ( $data_posted ["city"] )) ? $data_posted ["city"] : null,
							"Pays" => (isset ( $data_posted ["country"] ) && ! empty ( $data_posted ["country"] )) ? $data_posted ["country"] : null,
							
							"IsAdresseFacture" => 0,
							"IsDefault" => 1,
							"IdCostomer" => $tools_id_customer 
					);
					$tools_ad = $admin_tools->manageAdresseLivraison ( $dataadresseL );
				}
				
				// ENREGISTRER UN EVENEMENT
				$authenticationService = new AuthenticationService ();
				$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
				$loggedUser = $authenticationService->getIdentity ();
				
				$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
				
				$typeEvent = 'CREATION_CLIENT';
				$contentEvent = 'Client (' . $namecustomer . ') crée avec succès par ' . $nameUser;
				if ($idCustomer > 0) {
					$typeEvent = 'MODIFICATION_CLIENT';
					$contentEvent = 'Client (' . $namecustomer . ') mis à jour avec succès par ' . $nameUser;
				}
				
				$data_event = array (
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime (),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_COMMENT' => '',
						'EVENT_ID_CUSTOMER' => $tools_id_customer,
						'EVENT_ID_USER' => $loggedUser->getIduser () 
				);
				$tools_id_event = $admin_tools->manageEvents ( $data_event );
				
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id_customer 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function getOptionsAction() {
		$param = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$tab = array (
				1 => 'HD_OPT_SECTEUR',
				2 => 'HD_OPT_EFFECTIF',
				3 => 'HD_OPT_FORMS',
				4 => 'HD_OPT_CA_ANNUEL',
				5 => 'HD_OPT_TYPE',
				6 => 'HD_OPT_DELAI_PAIEMENT',
				7 => 'HD_OPT_TVA',
				8 => 'HD_OPT_MT_REGLEMENT',
				9 => 'HD_OPT_MODE_REGLEMENT',
				10 => 'HD_OPT_DAS',
				11 => 'HD_OPT_SECTEUR_GEO',
				12 => 'HD_OPT_FONCTIONS_CONTACT',
				13 => 'HD_OPT_SERVICE' 
		);
		
		$typeoption = $tab [$param];
		
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'o.valeuroption' 
		) )->from ( 'Admin\Entity\HdCustomerOptions', 'o' )->where ( 'o.typeoption = :typeoption' )->setParameter ( 'typeoption', $typeoption )->orderBy ( 'o.ordershow', 'ASC' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $r ) {
				$json ['"' . $r ['valeuroption'] . '"'] = $r ['valeuroption'];
			}
		}
		
		echo json_encode ( $json );
		exit ();
	}
	public function getExpertsAction() {
		$json = array ();
		// new Representative();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'r.representativecode',
				'r.representativename' 
		) )->from ( 'Admin\Entity\Representative', 'r' )->
		// ->where ( 'r.representativeactive = 1' )
		where ( 'r.isexpert = 1' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $r ) {
				$json ['"' . $r ['representativename'] . '"'] = $r ['representativename'];
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function checkExistSiretAction() {
		$success = true;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$req_siret = $data_posted ['siret'];
			$SIRET_CLIENT = $data_posted ['SIRET_CLIENT'];
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.idcustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.siret = :siret' )->setParameter ( 'siret', $req_siret );
			$rs = $qb->getQuery ()->getResult ();
			
			if ($req_siret != $SIRET_CLIENT && count ( $rs ) > 0) {
				$idCustomer = $rs [0] ['idcustomer'];
				if ($idCustomer > 0) {
					$success = false;
				}
			}
		}
		echo json_encode ( $success );
		exit ();
	}
	public function formnewadressAction() {
		$idAdresse = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idC' );
		$adr = null;
		if ($idAdresse > 0) {
			// $adressse=new HdAdresseLivraison();
			$adr = $this->getEntityManager ()->find ( 'Admin\Entity\HdAdresseLivraison', $idAdresse );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'adresse' => $adr,
				'idCustomer' => $idCustomer 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formnewcontactAction() {
		$idContact = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idC' );
		$contact = $user = null;
		$admin_tools = $this->AdminTools ();
		$mt = array ();
		if ($idContact > 0) {
			$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $idContact );
			
			if ($idCustomer > 0) {
				$idUser = $admin_tools->getIdUser ( $idCustomer, $idContact );
				if ($idUser > 0) {
					$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
				}
			}
			
			if ($contact->getMetiersmyhd () != '') {
			    $mt = explode ( ';', $contact->getMetiersmyhd () );
		    }
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
			'contact' => $contact,
		    'mt_ct' => $mt,
			'idCustomer' => $idCustomer,
			'user' => $user 
		) )->setTerminal ( true );

		return $viewModel;
	}

	public function formNewContactProcessingAction() {
		$request = $this->getRequest ();
		$success = false;
		$tools_id_contact = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idContact = $data_posted ["CONTACT_ID"];
			$idCustomer = (isset ( $data_posted ["CLIENT_ID"] )) ? $data_posted ["CLIENT_ID"] : 0;
			
			$metiersmyhd = '';
			if (isset ( $data_posted ["MT_CT_MYHD"] ) && ! empty ( $data_posted ["MT_CT_MYHD"] )) {
			    if (count ( $data_posted ["MT_CT_MYHD"] ) > 0) {
			        $i = count ( $data_posted ["MT_CT_MYHD"] );
			        foreach ( $data_posted ["MT_CT_MYHD"] as $k => $M ) {
			            $pv = ($i - 1 != $k) ? ';' : '';
			            $metiersmyhd .= $M . $pv;
			        }
			    }
			}
			
			$data_contact = array (
					"CONTACT_ID" => $idContact,
					"CONTACT_CIVILITE" => (isset ( $data_posted ["CONTACT_CIVILITE"] )) ? $data_posted ["CONTACT_CIVILITE"] : null,
					"CONTACT_FIRSTNAME" => (isset ( $data_posted ["CONTACT_FIRSTNAME"] )) ? $data_posted ["CONTACT_FIRSTNAME"] : null,
					"CONTACT_LASTNAME" => (isset ( $data_posted ["CONTACT_LASTNAME"] )) ? $data_posted ["CONTACT_LASTNAME"] : null,
					"CONTACT_Islivraison" => (isset ( $data_posted ["CONTACT_Islivraison"] )) ? $data_posted ["CONTACT_Islivraison"] : null,
					"CONTACT_FONCTION" => (isset ( $data_posted ["CONTACT_FONCTION"] )) ? $data_posted ["CONTACT_FONCTION"] : null,
					"CONTACT_TYPE" => (isset ( $data_posted ["CONTACT_TYPE"] )) ? $data_posted ["CONTACT_TYPE"] : null,
					"CONTACT_TEL" => (isset ( $data_posted ["CONTACT_TEL"] )) ? $data_posted ["CONTACT_TEL"] : null,
					"CONTACT_FAX" => (isset ( $data_posted ["CONTACT_FAX"] )) ? $data_posted ["CONTACT_FAX"] : null,
					"CONTACT_MOBILE" => (isset ( $data_posted ["CONTACT_MOBILE"] )) ? $data_posted ["CONTACT_MOBILE"] : null,
					"CONTACT_EMAIL" => (isset ( $data_posted ["CONTACT_EMAIL"] )) ? $data_posted ["CONTACT_EMAIL"] : null,
					
					"CONTACT_ADRESSE" => (isset ( $data_posted ["CONTACT_ADRESSE"] )) ? $data_posted ["CONTACT_ADRESSE"] : null,
					"CONTACT_ZIPCODE" => (isset ( $data_posted ["CONTACT_ZIPCODE"] )) ? $data_posted ["CONTACT_ZIPCODE"] : null,
					"CONTACT_CITY" => (isset ( $data_posted ["CONTACT_CITY"] )) ? $data_posted ["CONTACT_CITY"] : null,
					"CONTACT_COUNTRY" => (isset ( $data_posted ["CONTACT_COUNTRY"] )) ? $data_posted ["CONTACT_COUNTRY"] : null,
					"CONTACT_LINKEDIN" => (isset ( $data_posted ["CONTACT_LINKEDIN"] )) ? $data_posted ["CONTACT_LINKEDIN"] : null,
					"CONTACT_IS_ACTIVE" => (isset ( $data_posted ["CONTACT_IS_ACTIVE"] )) ? $data_posted ["CONTACT_IS_ACTIVE"] : 0,
					"CONTACT_IS_FIRST" => (isset ( $data_posted ["CONTACT_IS_FIRST"] )) ? $data_posted ["CONTACT_IS_FIRST"] : 0,
					
			        'metiersmyhd' => $metiersmyhd,
					"CONTACT_ID_CUSTOMER" => $idCustomer 
			);
			// var_dump($data_contact);die();
			$admin_tools = $this->AdminTools ();
			$tools_id_contact = $admin_tools->manageContact ( $data_contact );
			
			if ($tools_id_contact > 0) {
				$success = true;
				// Creation d'un compte pour connexion
				
				$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
				$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
				
				$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $tools_id_contact );
				if ($contact != null && $idCustomer > 0) {
					// $contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $tools_id_contact );
					$idUser = $admin_tools->getIdUser ( $idCustomer, $tools_id_contact );
					$thirdpartycode = $admin_tools->getCodeCustomer ( $idCustomer );
					if ($idUser == 0) { // Cas de creation user
					                    // $nameContact=$contact->getFirstname ().$contact->getLastname ().$supplier->getName();
					                    // $login = $admin_tools->generatedLoginUser ( $supplier->getCode (), $nameContact );
						$login = $admin_tools->generatedLoginClientUser ( $thirdpartycode, $contact->getFirstname (), $contact->getLastname () );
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
								"rankUser" => 0,
								"isActiveUser" => 1,
								"profileid" => $profileid,
								"idCustomer" => $idCustomer,
								"idContactUser" => $tools_id_contact 
						);
						// "idFkSupplier" => null,
						// "idcontactsupplier" => null
						
					} else {
						// Cas de mise a jour user
						$data_user = array (
								"id" => $idUser,
								"genderUser" => $contact->getGendercontact (),
								"firstnameUser" => $contact->getFirstname (),
								"lastnameUser" => $contact->getLastname (),
								"emailUser" => $contact->getEmailcontact (),
								"idCustomer" => $idCustomer,
								"idContactUser" => $tools_id_contact 
						);
					}
					$tools_user = $admin_tools->manageUser ( $data_user );
					
					// ENREGISTRER UN EVENEMENT
					$authenticationService = new AuthenticationService ();
					$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
					$loggedUser = $authenticationService->getIdentity ();
					
					$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
					$nameCustomer = $admin_tools->getNameCustomer ( $idCustomer );
					
					$typeEvent = 'CREATION_CONTACT';
					$nameContact = $contact->getFirstname () . ' ' . $contact->getLastname ();
					$contentEvent = 'Contact (' . $nameContact . ') crée avec succès pour le client ' . $nameCustomer . ' par ' . $nameUser;
					if ($idContact > 0) {
						$typeEvent = 'MODIFICATION_CONTACT';
						$contentEvent = 'Contact (' . $nameContact . ') mis à jour avec succès pour le client ' . $nameCustomer . ' par ' . $nameUser;
					}
					
					$data_event = array (
							'ID' => 0,
							'EVENT_TYPE' => $typeEvent,
							'EVENT_DATE' => new \DateTime (),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_COMMENT' => '',
							'EVENT_ID_CUSTOMER' => $idCustomer,
							'EVENT_ID_USER' => $loggedUser->getIduser () 
					);
					$tools_id_event = $admin_tools->manageEvents ( $data_event );
				}
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function formNewContactProcessing1Action($idCustomer,$data_contact) {
		$success = false;
		$tools_id_contact = 0;
		$idContact = 0;
		$data = array (
				"CONTACT_ID" => 0,
				"CONTACT_FIRSTNAME" => $data_contact["namecustomer"],
				"CONTACT_LASTNAME" => $data_contact["lastnamecustomer"],
				"CONTACT_TEL" => $data_contact["phone"],
				"CONTACT_FAX" => (isset ( $data_contact["fax"] )) ? $data_contact["fax"] : null,
				"CONTACT_EMAIL" => (isset ( $data_contact["emailprincipal"] )) ? $data_contact["emailprincipal"] : null,
				"CONTACT_ADRESSE" => (isset ( $data_contact["adresse"] )) ? $data_contact["adresse"] : null,
				"CONTACT_ZIPCODE" => (isset ( $data_contact["zipcode"] )) ? $data_contact["zipcode"] : null,
				"CONTACT_CITY" => (isset ( $data_contact["city"] )) ? $data_contact["city"] : null,
				"CONTACT_COUNTRY" => (isset ( $data_contact["country"] )) ? $data_contact["country"] : null,
				"CONTACT_ID_CUSTOMER" => (isset ( $idCustomer )) ? $idCustomer : null,
		);

		$admin_tools = $this->AdminTools ();
		$tools_id_contact = $admin_tools->manageContact ( $data );
	

		$responseJson = array (
			'success' => $success,
			'id' => $tools_id_contact 
	    );
	    return new JsonModel ( $responseJson );
	    exit ();
    
	}

	public function deleteContactGeneralAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$admin_tools = $this->AdminTools ();
			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
			$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
			
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idcontact = :id' )->setParameter ( 'id', $id );
					$contact = $qb->getQuery ()->getResult ();
					if (count ( $contact ) > 0) {
						foreach ( $contact as $c ) {
							
							$idContact = $c->getIdcontact ();
							// $c=new Contact();
							$id_customer = $c->getCustomerid ();
							$typeEvent = 'SUPPRESSION_CONTACT';
							$contentEvent = 'Le contact (' . $idContact . ' - ' . $c->getFirstname () . ' ' . $c->getLastname () . ') a été supprimé par ' . $nameUser;
							
							try {
								$this->getEntityManager ()->remove ( $c );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
							
							// Si on supprime le contact on supprime son compte User
							if ($idContact > 0) {
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.idcontactuser = :idcontactuser' )->setParameter ( 'idcontactuser', $idContact );
								$results = $qb->getQuery ()->getResult ();
								if (count ( $results ) > 0) {
									foreach ( $results as $u ) {
										try {
											$this->getEntityManager ()->remove ( $u );
											$this->getEntityManager ()->flush ();
										} catch ( Exception $e ) {
											$error ++;
										}
									}
								}
							}
							
							// ENREGISTRER UN EVENEMENT
							$data_event = array (
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime (),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_COMMENT' => '',
									'EVENT_ID_CUSTOMER' => $id_customer,
									'EVENT_ID_USER' => $loggedUser->getIduser () 
							);
							$tools_id_event = $admin_tools->manageEvents ( $data_event );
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
	
	/**
	 * Supprimer les doublons de la table user
	 */
	public function deleteDoublonAcountUserAction() {
		$config = $this->getServiceLocator ()->get ( 'config' );
		$connection = $config ['doctrine'] ['connection'] ['orm_default'] ['params'];
		
		$hostname_mysql = $connection ['host'];
		$username_mysql = $connection ['user'];
		$password_mysql = $connection ['password'];
		$database_mysql = $connection ['dbname'];
		
		$db = mysqli_connect ( $hostname_mysql, $username_mysql, $password_mysql, $database_mysql ) or die ( mysql_error () );
		mysqli_set_charset ( $db, 'utf8' );
		$db_selected = mysqli_select_db ( $db, $database_mysql );
		if (! $db_selected) {
			die ( 'Can\'t use database ' . $db . ' : ' . mysql_error () . '<br>' );
		}
		
		$sql = "SELECT `idUser`,idContactUser,COUNT(*) FROM `user` WHERE rankUser = 0 GROUP BY idContactUser HAVING COUNT(*)>1 ORDER BY COUNT(*) DESC";
		$result = mysqli_query ( $db, $sql );
		
		if ($result = mysqli_query ( $db, $sql )) {
			/* fetch associative array */
			while ( $row = mysqli_fetch_assoc ( $result ) ) {
				echo $row ["idContactUser"] . " ---> NB REPEAT = " . $row ["COUNT(*)"] . "<br />";
				// var_dump($row["idContactUser"]);
				$idContactUser = $row ["idContactUser"];
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.idcontactuser = :idcontactuser' )->setParameter ( 'idcontactuser', $idContactUser );
				$query = $qb->getQuery ();
				$results = $query->getResult ();
				if (count ( $results ) > 0) {
					foreach ( $results as $user ) {
						// $user=new User();
						echo 'ID USER : ' . $user->getIduser () . ' ==> Contact : ' . $idContactUser . ' ==> CLIENT : ' . $user->getIdcustomer () . "<br />";
						$idCustomer = $user->getIdcustomer ();
						if ($idCustomer > 0) {
							new Customer ();
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( array (
									'c.idcustomer' 
							) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
							$query = $qb->getQuery ();
							$rsc = $query->getResult ();
							if (count ( $rsc ) > 0) {
								echo '<p style="color:green;"> ' . $user->getIduser () . '==============================> A GARDER</p>' . "<br />";
							} else {
								echo '<p style="color:red;"> ' . $user->getIduser () . '==============================> A SUPPRIMER</p>' . "<br />";
								
								// supprimer user
								try {
									$this->getEntityManager ()->remove ( $user );
									$this->getEntityManager ()->flush ();
								} catch ( Exception $e ) {
									error_log ( print_r ( $e, true ) );
								}
							}
						}
					}
				}
			}
			/* free result set */
			mysqli_free_result ( $result );
		}
		/* close connection */
		mysqli_close ( $db );
		
		// var_dump($result);
		
		exit ();
	}
	public function sdtEventsCustomerAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->where ( 'h.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer )->orderBy ( 'h.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $h ) {
				// $h=new HdEvents();
				$tabvalues = array ();
				
				$type = $h->getTypeevent ();
				$fa = 'fa-bullhorn';
				$cssClass = 'info';
				if (in_array ( $type, array (
						'CREATION_CLIENT',
						'MODIFICATION_CLIENT' 
				) )) {
					$fa = 'fa-bank';
					$cssClass = 'primary';
				}
				
				if (in_array ( $type, array (
						'CREATION_CONTACT',
						'MODIFICATION_CONTACT',
						'SUPPRESSION_CONTACT' 
				) )) {
					$fa = 'fa-user';
					$cssClass = 'success';
					($type == 'SUPPRESSION_CONTACT') ? $cssClass = 'danger' : '';
				}
				
				($type == 'SUPPRESSION_ADRESSE') ? $cssClass = 'danger' : '';
				
				$date = (null != $h->getDateevent ()) ? $h->getDateevent ()->format ( 'd-m-Y H:i:s' ) : '';
				$str = '<div class="label label-sm label-' . $cssClass . '"><i class="fa ' . $fa . '"></i></div> ' . $h->getContentevent ();
				$tabvalues [] = '<span class="badge badge-' . $cssClass . '">' . $date . '</span>';
				$tabvalues [] = $type;
				$tabvalues [] = $str;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function listrepresentativesAction() {
		$viewModel = new ViewModel ();
		return $viewModel;
	}
	public function sdtRepresentativesAction() {
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\Representative', 'r' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$dt = (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) ? $data_posted ['search_value'] : '';
			if ($dt != '') {
				$qb->where ( 'r.representativecode LIKE :representativecode' )->setParameter ( 'representativecode', '%' . trim ( $dt ) . '%' )->orWhere ( 'r.representativename LIKE :representativename' )->setParameter ( 'representativename', '%' . trim ( $dt ) . '%' )->orWhere ( 'r.representativemail LIKE :representativemail' )->setParameter ( 'representativemail', '%' . trim ( $dt ) . '%' );
			}
		}
		
		$qb->orderBy ( 'r.representativecode', 'DESC' );
		
		$results = $qb->getQuery ()->getResult ();
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $r ) {
				// $r=new Representative();
				$tabvalues = array ();
				
				$rResult = $admin_tools->checkIfAssociedRepresentatives ( $r->getRepresentativecode () );
				
				$checkbox = '';
				if ($rResult == 0 && $r->getIsexpert () != 1) {
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $r->getIdrepresentative () . '" />';
				}
				
				$tabvalues [] = $checkbox;
				
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode () . '</span>';
				
				$spanActif = ' <span class="badge badge-danger">Non actif</span>';
				if ($r->getRepresentativeactive () == 1) {
					$spanActif = ' <span class="badge badge-success">Actif</span>';
				}
				
				$spanExpert = '';
				if ($r->getIsexpert () == 1) {
					$spanExpert = ' <span class="badge badge-success">Expert</span>';
				}
				
				$spanAdmin = '';
				if ($r->getRepcomm () == 1) {
					$spanAdmin = ' <span class="badge badge-primary">Responsable</span>';
				}
				
				$tabvalues [] = $r->getIdrepresentative ();
				$tabvalues [] = $spanCode . ' ' . $r->getRepresentativename () . $spanActif . $spanExpert . $spanAdmin;
				$tabvalues [] = $r->getRepresentativemail ();
				
				$btn_edit = '<button type="button" data-toggle="tooltip" title="Editer le commerciale" onclick="GET_EDIT_REP(' . $r->getIdrepresentative () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				
				$btn_delete = '';
				
				if ($rResult == 0 && $r->getIsexpert () != 1) {
					$btn_delete = '<button type="button" data-toggle="tooltip" title="Supprimer le commerciale" onclick="DLR(' . $r->getIdrepresentative () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				}
				$tabvalues [] = $btn_edit . $btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formrepresentativeAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$r = $user = null;
		$admin_tools = $this->AdminTools ();
		if ($id > 0) {
			$r = $this->getEntityManager ()->find ( 'Admin\Entity\Representative', $id );
			if ($r != null) {
				$user = $admin_tools->checkUserCommercial ( $r->getRepresentativecode () );
			}
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'r' => $r,
				'user' => $user 
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function formRepresentativeProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_rep = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idRep = (isset ( $data_posted ["idrepresentative"] ) && ! empty ( $data_posted ["idrepresentative"] )) ? $data_posted ["idrepresentative"] : 0;
			// $name=(isset ( $data_posted ["representativename"] ) && ! empty ( $data_posted ["representativename"] )) ? $data_posted ["representativename"] : null;
			$email = (isset ( $data_posted ["representativemail"] ) && ! empty ( $data_posted ["representativemail"] )) ? $data_posted ["representativemail"] : null;
			
			$gender = (isset ( $data_posted ["gender"] ) && ! empty ( $data_posted ["gender"] )) ? $data_posted ["gender"] : null;
			$firstname = (isset ( $data_posted ["firstname"] ) && ! empty ( $data_posted ["firstname"] )) ? $data_posted ["firstname"] : null;
			$lastname = (isset ( $data_posted ["lastname"] ) && ! empty ( $data_posted ["lastname"] )) ? $data_posted ["lastname"] : null;
			
			$name = $firstname . ' ' . $lastname;
			
			$representativecode = null;
			if ($idRep == 0) {
				// Generation d'un code representant
				$representativecode = $admin_tools->generateCodeRepresentative ( $name );
			}
			
			$representativeactive = (isset ( $data_posted ["representativeactive"] ) && ! empty ( $data_posted ["representativeactive"] )) ? $data_posted ["representativeactive"] : 0;
			$autoSendMail = (isset ( $data_posted ["autoSendMail"] ) && ! empty ( $data_posted ["autoSendMail"] )) ? $data_posted ["autoSendMail"] : 0;
			// $repcomm = (isset ( $data_posted ["repcomm"] ) && ! empty ( $data_posted ["repcomm"] )) ? $data_posted ["repcomm"] : 0;
			
			$data_rep = array (
					"ID" => $idRep,
					"representativeseq" => $representativecode,
					"representativecode" => $representativecode,
					"gender" => $gender,
					"firstname" => $firstname,
					"lastname" => $lastname,
					"representativename" => $firstname . ' ' . $lastname,
					"representativemail" => $email,
					"representativeactive" => $representativeactive,
					"autoSendMail" => $autoSendMail,
					"adress" => (isset ( $data_posted ["adress"] ) && ! empty ( $data_posted ["adress"] )) ? $data_posted ["adress"] : null,
					"city" => (isset ( $data_posted ["city"] ) && ! empty ( $data_posted ["city"] )) ? $data_posted ["city"] : null,
					"zipcode" => (isset ( $data_posted ["zipcode"] ) && ! empty ( $data_posted ["zipcode"] )) ? $data_posted ["zipcode"] : null,
					"country" => (isset ( $data_posted ["country"] ) && ! empty ( $data_posted ["country"] )) ? $data_posted ["country"] : null,
					"phone" => (isset ( $data_posted ["phone"] ) && ! empty ( $data_posted ["phone"] )) ? $data_posted ["phone"] : null,
					"fax" => (isset ( $data_posted ["fax"] ) && ! empty ( $data_posted ["fax"] )) ? $data_posted ["fax"] : null,
					"company" => null,
					"establishment" => null,
					"repcomm" => 0,
					"idcrm" => null 
			);
			$tools_id_rep = $admin_tools->manageRepresentative ( $data_rep );
			
			if ($tools_id_rep > 0) {
				$success = true;
				
				// Creer un compte user
				$idUser = 0;
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.representativecode = :representativecode' )->setParameter ( 'representativecode', $representativecode );
				$query = $qb->getQuery ();
				$res = $query->getResult ();
				if (count ( $res ) > 0) {
					$idUser = $res [0]->getIduser ();
				}
				// error_log('ID USER = '.$idUser);
				if ($idUser == 0) {
					
					$r = $this->getEntityManager ()->find ( 'Admin\Entity\Representative', $tools_id_rep );
					$representativecode = $r->getRepresentativecode ();
					
					if ($representativecode>0) {
						$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
						$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
						
						$login = $admin_tools->generatedLoginRepresentativeUser ( $name, $representativecode );
						//error_log ( 'LOGIN = ' . $login );
						
						if ($login != '') {
							$data_user = array (
									"id" => $idUser,
									"langIdlang" => $lang,
									"genderUser" => $gender,
									"firstnameUser" => $firstname,
									"lastnameUser" => $lastname,
									"emailUser" => $email,
									"dateRegisterUser" => time (),
									"ipUser" => $_SERVER ['REMOTE_ADDR'],
									"loginUser" => $login,
									"passwordUser" => sha1 ( 'myhd18*' ),
									"rankUser" => 5,
									"isActiveUser" => 1,
									"profileid" => $profileid,
									"representativecode" => $representativecode,
									"idCustomer" => 0,
									"idContactUser" => null 
							);
							$tools_user = $admin_tools->manageUser ( $data_user );
						}
					}
					// var_dump($tools_user);
				}
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function deleteRepresentativeAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$admin_tools = $this->AdminTools ();
			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
			
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'r' )->from ( 'Admin\Entity\Representative', 'r' )->where ( 'r.idrepresentative = :idrepresentative' )->setParameter ( 'idrepresentative', $id );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0 ) {
						foreach ( $rs as $r ) {
							
							$code = $r->getRepresentativecode ();
							try {
								$this->getEntityManager ()->remove ( $r );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
							
							if ($code > 0) {
								
							// should remove hd_representative_team when we delete a representative
								$qb1 = $this->getEntityManager ()->createQueryBuilder ();
								$qb1->select ( 'rt' )->from ( 'Admin\Entity\HdRepresentativeTeam', 'rt' )->where ( 'rt.idrepresentative = :idrepresentative' )->setParameter ( 'idrepresentative', $id );
								$results1 = $qb1->getQuery ()->getResult ();
								if (count ( $results1 ) > 0) {
									foreach ( $results1 as $r1 ) {
										try {
											$this->getEntityManager ()->remove ( $r1 );
											$this->getEntityManager ()->flush ();
										} catch ( Exception $e ) {
											$error ++;
										}
									}
								}
								
							// Si on supprime le commerciale on supprime son compte User
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.representativecode = :representativecode' )->setParameter ( 'representativecode', $code );
								$results = $qb->getQuery ()->getResult ();
								if (count ( $results ) > 0) {
									foreach ( $results as $u ) {
										try {
											$this->getEntityManager ()->remove ( $u );
											$this->getEntityManager ()->flush ();
										} catch ( Exception $e ) {
											$error ++;
										}
									}
								}
							}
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
	public function formteamAction() { 
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$t = null;
		$admin_tools = $this->AdminTools ();
		if ($id > 0) {
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdTeam', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				't' => $t,
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function sdtTeamsAction() {
		$admin_tools = $this->AdminTools ();

		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTeam', 't' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
		}
		$qb->orderBy ( 't.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
	
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $t ) {
				//$t=new HdTeam();
				$tabvalues = array ();
				// <th width="10"></th>
				$tabvalues [] = '<span class="row-details row-details-close" dataid="' . $t->getId() . '" id="' . $t->getId() . '"></span>';
				$checkbox = '';
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $t->getId() . '" />';
				$tabvalues [] = $checkbox;
				$spanActif = ' <span class="badge badge-danger">Non actif</span>';
				if ($t->getIsactive()== 1) {
					$spanActif = ' <span class="badge badge-success">Actif</span>';
				}
				$tabvalues [] = $t->getId();
				$tabvalues [] = $t->getTeamname() . $spanActif;
				$btn_edit = '<button type="button" data-toggle="tooltip" title="Editer équipe" onclick="GET_EDIT_TEAM(' . $t->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_add = '<button type="button" data-toggle="tooltip" title="Ajouter membres" onclick="ADD_USER_TEAM(' . $t->getId () . ')" class="btn btn-xs green"><i class="fa fa-link"></i></button>';
				$btn_delete = '<button type="button" data-toggle="tooltip" title="Supprimer équipe" onclick="DL_TEAM(' . $t->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				$tabvalues [] = $btn_edit .$btn_add. $btn_delete;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formTeamProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_rep = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
				
			$idTeam = (isset ( $data_posted ["idTeam"] ) && ! empty ( $data_posted ["idTeam"] )) ? $data_posted ["idTeam"] : 0;
			$teamName=(isset ( $data_posted ["teamName"] ) && ! empty ( $data_posted ["teamName"] )) ? $data_posted ["teamName"] : null;
			$isActiveTeam = (isset ( $data_posted ["isActiveTeam"] ) && ! empty ( $data_posted ["isActiveTeam"] )) ? $data_posted ["isActiveTeam"] : 0;
			$data = array (
					"ID" => $idTeam,
					"teamName" => $teamName,
					"isActiveTeam" => $isActiveTeam
			);
			$tools_id_team = $admin_tools->manageTeam ( $data );
				
			if ($tools_id_team > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function deleteTeamAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$admin_tools = $this->AdminTools ();
			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
				
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					new HdRepresentativeTeam();
					//1 Supprimer les membres
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'r' )->from ( 'Admin\Entity\HdRepresentativeTeam', 'r' )->where ( 'r.idteam = :idteam' )->setParameter ( 'idteam', $id );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $r ) {
							try {
								$this->getEntityManager ()->remove ( $r );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
						}
					}
					//2 Supprimer team
					new HdTeam();
					$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdTeam', $id );
					try {
						$this->getEntityManager ()->remove ( $t );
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
	public function formaddtoteamAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$t = null;
		$admin_tools = $this->AdminTools ();
		if ($id > 0) {
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdTeam', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				't' => $t,
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function sdtRepToAssociateAction() {
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\Representative', 'r' )
		->where ( 'r.representativeactive = 1');
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$success=false;
			$data_posted = $request->getPost ();
			$idTeam=(isset ( $data_posted ["idTeam"] ) && ! empty ( $data_posted ["idTeam"] )) ? $data_posted ["idTeam"] : 0;
			$IDS_REPS=(isset ( $data_posted ["IDS_REPS"] ) && ! empty ( $data_posted ["IDS_REPS"] )) ? $data_posted ["IDS_REPS"] : null;
			if (count ( $IDS_REPS ) > 0 && $idTeam>0) {
				foreach ( $IDS_REPS as $id ) {
					//new HdRepresentativeTeam();
					$data = array (
							"ID" => 0,
							"idrepresentative" => $id,
							"idteam" => $idTeam
					);
					$tools_id = $admin_tools->manageRepresentativeTeam ( $data );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
			$response = array (
					'success' => $success
			);
			return new JsonModel ( $response );
			exit ();
		}
		$qb->orderBy ( 'r.representativecode', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $r ) {
				// $r=new Representative();
				$tabvalues = array ();
				//Vérifier si le commerciale affecté a une autre équipe
				$rResult = $admin_tools->checkIfAssociedToTeam ( $r->getIdrepresentative () );
				$checkbox = '';
				if ($rResult != 1) {
					$checkbox = '<input name="IDS_REPS[]" type="checkbox" class="checkboxes" value="' . $r->getIdrepresentative () . '" />';
				}
				$tabvalues [] = $checkbox;
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode () . '</span>';
				$spanActif = ' <span class="badge badge-danger">Non actif</span>';
				if ($r->getRepresentativeactive () == 1) {
					$spanActif = ' <span class="badge badge-success">Actif</span>';
				}
				$tabvalues [] = $r->getIdrepresentative ();
				$tabvalues [] = $spanCode . ' ' . $r->getRepresentativename () . $spanActif;
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function listrepsAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$t = null;
		$admin_tools = $this->AdminTools ();
		if ($id > 0) {
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdTeam', $id );
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				't' => $t,
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function sdtLsRepsAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		new HdRepresentativeTeam();
		new Representative();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\HdRepresentativeTeam', 'r' )
		->where ( 'r.idteam = :idteam' )->setParameter ( 'idteam', $id );
		$request = $this->getRequest ();
		if ($request->isPost ()) {}
		//$qb->orderBy ( 'r.representativecode', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $rt ) {
				//var_dump($rt->getIdrepresentative());exit();
				$r = $this->getEntityManager ()->find ( 'Admin\Entity\Representative', $rt->getIdrepresentative() );
				//var_dump($r);exit();
				// $r=new Representative();
				if(isset($r)){
					$tabvalues = array ();
					$tabvalues [] ='';
					$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode () . '</span>';
					$spanActif = ' <span class="badge badge-danger">Non actif</span>';
					if ($r->getRepresentativeactive () == 1) {
						$spanActif = ' <span class="badge badge-success">Actif</span>';
					}
					$tabvalues [] = '';
					$tabvalues [] = $spanCode . ' ' . $r->getRepresentativename () . $spanActif;
					//Action supprimer l'association
					$btn_delete = '<button type="button" data-toggle="tooltip" title="Supprimer le membre de l\'équipe" onclick="DL_MEMBER_FROM_TEAM(' . $rt->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					$tabvalues [] =$btn_delete;
					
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
	public function deleteMemberFromTeamAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$admin_tools = $this->AdminTools ();
			
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					//var_dump($id);exit();	
					//new HdRepresentativeTeam();
					$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdRepresentativeTeam', $id );
					//1 Supprimer la ligne
					try {
						$this->getEntityManager ()->remove ( $row );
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
	public function getCurrenciesAction() {
	    $json = array ();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $qb->select ('c')->from ( 'Admin\Entity\HdCurrencies', 'c' )->where ( 'c.active = 1' );
	    $results = $qb->getQuery ()->getResult ();
	    if (count ( $results ) > 0) {
	        foreach ( $results as $c ) {
	            $json ['"' . $c->getId() . '"'] = $c->getLabel().' ('.$c->getSymbol().')';
	        }
	    }
	    echo json_encode ( $json );
	    exit ();
	}
	public function getJsonProjectManagersAction() {
	    $json = array ();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $qb->select ('c')->from ( 'Admin\Entity\HdProjectManagers', 'c' );
	    $results = $qb->getQuery ()->getResult ();
	    if (count ( $results ) > 0) {
	        foreach ( $results as $c ) {
	            $json ['"' . $c->getId() . '"'] = $c->getName();
	        }
	    }
	    echo json_encode ( $json );
	    exit ();
	}
}


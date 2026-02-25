<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\ViewModel;
use Admin\Entity\HdQuote;
use Admin\Entity\Customer;
use Admin\Entity\Productfamily;
use Admin\Entity\RfqFamily;
use Admin\Entity\Contact;
// use Zend\Filter\Null;
use Zend\View\Model\JsonModel;
use Admin\Entity\HdElementsQuote;
use Admin\Entity\HdRfq;
use Admin\Entity\HdSupplier;
use Admin\Entity\HdProductSupplier;
use Admin\Entity\HdHistoryOffre;
use Admin\Entity\HdOffrePrix;
use Admin\Entity\RfqPaper;
use Admin\Entity\Rfq;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdConditionsPaiement;
use Admin\Entity\HdFilesQuote;
use Doctrine\ORM\Utility\IdentifierFlattener;
use Admin\Entity\HdFluxDiscussionDevis;
use Admin\Entity\HdHistoryMail;
use Admin\Entity\HdEvents;
use Admin\Entity\Representative;
use Admin\Entity\User;
use Admin\Tools\DocxConversion;
use Admin\Entity\Job;
use Admin\Entity\HdTypeRefusQuote;
use Admin\Entity\RfqProduct;
use Admin\Entity\HdLineTg;
use Admin\Entity\RfqProductElement;
use Admin\Entity\RfqProductElementPaper;
use Zend\Session\Container;
use Admin\Entity\HdQtesVars;
use Admin\Entity\HdOffresQtesVars;
use Admin\Entity\HdCatProduct;
use Zend\Debug\Debug;

class DevisController extends AbstractActionController {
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
		$devis_session = new Container ( 'DEVIS' );
		$type = $devis_session->type;
		$valeur = $devis_session->valeur;
		$param = $devis_session->param;
		// var_dump($type.' => '.$valeur.' => '.$param);
		unset ( $_SESSION ['DEVIS'] );
		// die();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if ($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );
		if (! in_array ( $loggedUser->getRankuser (), array (
				3,
				5,
				6 
		) )) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
		}
		
		return new ViewModel ( array (
				'loggedUser' => $loggedUser,
				'typeSession' => $type,
				'valeurSession' => $valeur,
				'paramSession' => $param 
		) );
	}

	/**
	 * La liste des demandes de prix fournisseurs
	 * Vue admin
	 */
	public function vuedemandesoffresprixadminAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		if (! in_array ( $loggedUser->getRankuser (), array (
				3,
				5,
				6 
		) )) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
		}
		
		return new ViewModel ();
	}

	public function clientsdevisAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		if (! in_array ( $loggedUser->getRankuser (), array (
				3,
				5,
				6 
		) )) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
		}
		
		return new ViewModel ();
	}

	public function formdevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$actionCopy = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'copy' );
		$isVariante = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'var' );
		
		$t = (isset ( $_GET ["t"] )) ? $_GET ["t"] : 0;
		$idNotifUser = (isset ( $_GET ["n"] )) ? $_GET ["n"] : 0;
		/**
		 * $t==1 Activer onglais DEMANDES / OFFRES FRS
		 */
		$admin_tools = $this->AdminTools ();
		$catalogue_tools = $this->CatalogueTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if ($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );
		if (! in_array ( $loggedUser->getRankuser (), array (
				3,
				5,
				6 
		) )) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
			exit ();
		}
		
		if ($idNotifUser > 0) {
			$admin_tools->MarquerNotifUserLu ( $idNotifUser );
		}
		
		$d = null;
		$elements = array ();
		$autoriseDemandePrix = true;
		$defaultDateExperation = new \DateTime ();
		$interval = new \DateInterval ( 'P1M' );
		$defaultDateExperation->add ( $interval );
		$class_etat_devis = 'default';
		$nbDemandes = 0;
		$htmlFileArian='';
		$currency='';
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			// new HdElementsQuote();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			
			$autoriseDemandePrix = $admin_tools->getAutoriseDemandePrix ( $idDevis );
			$class_etat_devis = $admin_tools->getClassEtatDevis ( $d->getQuotestatus () );
			
			$tab_infos = $admin_tools->getNbDemandesOffres ( $d->getId () );
			$nbDemandes = $tab_infos [0];
			
			if ($d->getIdfkfamilyproduct()>0){
				$htmlFileArian = $catalogue_tools->RECURSIVE_CHEMIN_FAMILY( $d->getIdfkfamilyproduct() );
			}

			$currency= $admin_tools->getCurrencyById($d->getCurrencyId());
			
		}
		return new ViewModel ( array (
			'd' => $d,
			'elements' => $elements,
			'autoriseDemandePrix' => $autoriseDemandePrix,
			'defaultDateExperation' => $defaultDateExperation->format ( 'd-m-Y' ),
			'actionCopy' => $actionCopy,
			'isVariante' => $isVariante,
			'class_etat_devis' => $class_etat_devis,
			't' => $t,
			'nbDemandes' => $nbDemandes,
			'loggedUser' => $loggedUser,
			'htmlFileArian' => $htmlFileArian,
			'currency' => $currency,
		) );
	}

	public function formdevis2Action() {
		$logFile = 'public/log/controller_devis_form2_log.log';
		ini_set ( 'error_log', $logFile );
		error_log ( '+++++++++++++++ START FORM DEVIS 2 +++++++++++++++' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'p' );
		$actionCopy = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'copy' );
		$isVariante = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'var' );
		
		$t = (isset ( $_GET ["t"] )) ? $_GET ["t"] : 0;
		$idNotifUser = (isset ( $_GET ["n"] )) ? $_GET ["n"] : 0;
		/**
		 * $t==1 Activer onglais DEMANDES / OFFRES FRS
		 */
		$admin_tools = $this->AdminTools ();
		$catalogue_tools = $this->CatalogueTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if ($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );
		if (! in_array ( $loggedUser->getRankuser (), array (
				3,
				5,
				6 
		) )) {
			$this->getResponse ()->setStatusCode ( 404 );
			return;
			exit ();
		}
		
		if ($idNotifUser > 0) {
			$admin_tools->MarquerNotifUserLu ( $idNotifUser );
		}
		
		$produit = null;
		$idFamily = 0;
		$htmlFileArian='';
		// $idProduit=163;//163;//33;//Carte de visite simple
		$LIST_PACKINGS_CONFIGURED = array ();
		$DEFAULT_CONFIGURED_DETAILS_PAO = $DEFAULT_CONFIGURED_PAO = $DEFAULT_CONFIGURED_DESC = $DEFAULT_CONFIGURED_QTE = $DEFAULT_CONFIGURED_TITLE = $DEFAULT_CONFIGURED_ELEMENTS = $DEFAULT_CONFIGURED_ASSEMBLAGE = $DEFAULT_CONFIGURED_NBMODEL = $DEFAULT_CONFIGURED_TRANSPORT = $DEFAULT_CONFIGURED_FINITION = $REQUIRED_CONFIGURED_ASSEMBLAGE = $REQUIRED_CONFIGURED_FINITION = null;
		$DEFAULT_CONFIGURED_DELAI = 0;
		if ($idProduit > 0) {
			// new RfqProduct();
			$produit = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
			if ($idDevis == 0) {
				$DEFAULT_CONFIGURED_TITLE = $produit->getNameproduct ();
				$DEFAULT_CONFIGURED_DELAI = $produit->getDelai ();
				$DEFAULT_CONFIGURED_DESC = $produit->getDescproduct ();
				$DEFAULT_CONFIGURED_DETAILS_PAO = $produit->getDetailspaoproduct ();
				// Default value Congiguration des qtes code=HD_QTE table hd_line_tg
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_QTE' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					$row = $rs_lines [0];
					$DEFAULT_CONFIGURED_QTE = $row->getIdfktg ()->getValeur ();
				}
				// rfq_product_element List des éléments configurée
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'e' )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idfkrfqproduct = :idfkrfqproduct' )->setParameter ( 'idfkrfqproduct', $idProduit )->andWhere ( 'e.visibleelement = 1' );
				$rs_elements = $qb->getQuery ()->getResult ();
				if (count ( $rs_elements ) > 0) {
					foreach ( $rs_elements as $e ) {
						// $e=new RfqProductElement();
						$DEFAULT_CONFIGURED_ELEMENTS [] = $e;
					}
				}
				// DEFAULT VALUE NB MODEL
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_MODEL' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					$row = $rs_lines [0];
					$DEFAULT_CONFIGURED_NBMODEL = $row->getIdfktg ()->getValeur ();
				}
				// Default value Congiguration des assemblages code=HD_G_ASSEMBLAGE table hd_line_tg
				$TAB_DEFAULT_CONFIGURED_ASSEMBLAGE = $TAB_REQUIRED_CONFIGURED_ASSEMBLAGE = array ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					foreach ( $rs_lines as $row ) {
						$TAB_DEFAULT_CONFIGURED_ASSEMBLAGE [] = $row->getIdfktg ()->getValeur ();
					}
					// $row = $rs_lines [0];
					$DEFAULT_CONFIGURED_ASSEMBLAGE = implode ( ';', $TAB_DEFAULT_CONFIGURED_ASSEMBLAGE );
				}
				// OBLIGATOIRE ASSEMBLAGE
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )->andWhere ( 'g.isrequiredvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					foreach ( $rs_lines as $row ) {
						$TAB_REQUIRED_CONFIGURED_ASSEMBLAGE [] = $row->getIdfktg ()->getValeur ();
					}
					// $row = $rs_lines [0];
					$REQUIRED_CONFIGURED_ASSEMBLAGE = implode ( ';', $TAB_REQUIRED_CONFIGURED_ASSEMBLAGE );
				}
				// Default value Congiguration des finitons code=HD_G_FINITION table hd_line_tg
				$TAB_DEFAULT_CONFIGURED_FINITION = array ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_FINITION' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					foreach ( $rs_lines as $row ) {
						$TAB_DEFAULT_CONFIGURED_FINITION [] = $row->getIdfktg ()->getValeur ();
					}
					$DEFAULT_CONFIGURED_FINITION = implode ( ';', $TAB_DEFAULT_CONFIGURED_FINITION );
				}
				$TAB_REQUIRED_CONFIGURED_FINITION = array ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_FINITION' )->andWhere ( 'g.isrequiredvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					foreach ( $rs_lines as $row ) {
						$TAB_REQUIRED_CONFIGURED_FINITION [] = $row->getIdfktg ()->getValeur ();
					}
					$REQUIRED_CONFIGURED_FINITION = implode ( ';', $TAB_REQUIRED_CONFIGURED_FINITION );
				}
				// DEFAULT VALEUR TRANSPORT
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_TRANSPORT' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					$row = $rs_lines [0];
					$DEFAULT_CONFIGURED_TRANSPORT = $row->getIdfktg ()->getValeur ();
				}
				
				// DEFAULT VALEUR PAO
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_PAO' )->andWhere ( 'g.isdefaultvalue = 1' );
				$rs_lines = $qb->getQuery ()->getResult ();
				if (count ( $rs_lines ) > 0) {
					$row = $rs_lines [0];
					$DEFAULT_CONFIGURED_PAO = $row->getIdfktg ()->getValeur ();
				}
			}
			// PACKING INFOS
			$rs_lines = $catalogue_tools->getLinesTechnicalGroups ( $idProduit, 'HD_G_EMBALLAGE', 0 );
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					$LIST_PACKINGS_CONFIGURED [] = $row;
				}
			}
			
			/**
			 * Famille de produit
			 */
			if ($produit->getIdfkfamily () != null) {
				//$idFamily = $catalogue_tools->getParentFamilyProductRecursive ( $produit->getIdfkfamily ()->getIdfamily () );
				$idFamily = $produit->getIdfkfamily ()->getIdfamily ();
			}
			//Catalogue de produit
			    /* 
				$idCatalogue=0;
				new HdCatProduct();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatProduct', 'p' )
				->where ( 'p.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit );
				$rs = $qb->getQuery ()->getResult ();
				if (count($rs)>0){
					$idCatalogue=$rs[0]->getIdfkcat()->getId();
				}
				if ($idCatalogue>0){
					$htmlFileArian = $catalogue_tools->RECURSIVE_CHEMIN_CATALOGUE( $idCatalogue ).' '.$produit->getNameproduct();
				}*/
				
			$htmlFileArian=$catalogue_tools->getFileArianProductHtml($idProduit);
			
		}
		
		$TAB_PACKINGS = $TAB_SELECTED_ASSEMBLAGE = array ();
		$d = null;
		$elements = array ();
		$autoriseDemandePrix = true;
		$defaultDateExperation = new \DateTime ();
		$interval = new \DateInterval ( 'P1M' );
		$defaultDateExperation->add ( $interval );
		$class_etat_devis = 'default';
		$nbDemandes = 0;
		$currency='';
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			// new HdElementsQuote();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			
			$autoriseDemandePrix = $admin_tools->getAutoriseDemandePrix ( $idDevis );
			$class_etat_devis = $admin_tools->getClassEtatDevis ( $d->getQuotestatus () );
			
			$tab_infos = $admin_tools->getNbDemandesOffres ( $d->getId () );
			$nbDemandes = $tab_infos [0];
			$TAB_PACKINGS = $admin_tools->getInfosPackingsQuote ( $d->getId (), $d->getTypeemballage () );
			
			$tAssemblageSelect = $d->getTxtassemblageselect ();
			if ($tAssemblageSelect != 'AUTRE' && $tAssemblageSelect != '') {
				$TAB_EXPLODE = explode ( ';', $tAssemblageSelect );
				if (count ( $TAB_EXPLODE ) > 0) {
					foreach ( $TAB_EXPLODE as $vf ) {
						if ($vf != '') {
							$TAB_SELECTED_ASSEMBLAGE [] = $vf;
						}
					}
				}
			}
			
			// OBLIGATOIRE ASSEMBLAGE
			$TAB_REQUIRED_CONFIGURED_ASSEMBLAGE = array ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )->andWhere ( 'g.isrequiredvalue = 1' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					$TAB_REQUIRED_CONFIGURED_ASSEMBLAGE [] = $row->getIdfktg ()->getValeur ();
				}
				// $row = $rs_lines [0];
				$REQUIRED_CONFIGURED_ASSEMBLAGE = implode ( ';', $TAB_REQUIRED_CONFIGURED_ASSEMBLAGE );
			}
			// Obligatoire finitions
			$TAB_REQUIRED_CONFIGURED_FINITION = array ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_FINITION' )->andWhere ( 'g.isrequiredvalue = 1' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					$TAB_REQUIRED_CONFIGURED_FINITION [] = $row->getIdfktg ()->getValeur ();
				}
				$REQUIRED_CONFIGURED_FINITION = implode ( ';', $TAB_REQUIRED_CONFIGURED_FINITION );
			}
			$currency= $admin_tools->getCurrencyById($d->getCurrencyId());
		}
		
		
		return new ViewModel ( array (
				'd' => $d,
				'elements' => $elements,
				'autoriseDemandePrix' => $autoriseDemandePrix,
				'defaultDateExperation' => $defaultDateExperation->format ( 'd-m-Y' ),
				'actionCopy' => $actionCopy,
				'isVariante' => $isVariante,
				'class_etat_devis' => $class_etat_devis,
				't' => $t,
				'nbDemandes' => $nbDemandes,
				'loggedUser' => $loggedUser,
				'produit' => $produit,
				'DEFAULT_CONFIGURED_DETAILS_PAO' => $DEFAULT_CONFIGURED_DETAILS_PAO,
				'DEFAULT_CONFIGURED_PAO' => $DEFAULT_CONFIGURED_PAO,
				'DEFAULT_CONFIGURED_DESC' => $DEFAULT_CONFIGURED_DESC,
				'DEFAULT_CONFIGURED_QTE' => $DEFAULT_CONFIGURED_QTE,
				'DEFAULT_CONFIGURED_TITLE' => $DEFAULT_CONFIGURED_TITLE,
				'DEFAULT_CONFIGURED_DELAI' => $DEFAULT_CONFIGURED_DELAI,
				'DEFAULT_CONFIGURED_ELEMENTS' => $DEFAULT_CONFIGURED_ELEMENTS,
				'DEFAULT_CONFIGURED_ASSEMBLAGE' => $DEFAULT_CONFIGURED_ASSEMBLAGE,
				'REQUIRED_CONFIGURED_ASSEMBLAGE' => $REQUIRED_CONFIGURED_ASSEMBLAGE,
				'DEFAULT_CONFIGURED_NBMODEL' => $DEFAULT_CONFIGURED_NBMODEL,
				'DEFAULT_CONFIGURED_TRANSPORT' => $DEFAULT_CONFIGURED_TRANSPORT,
				'LIST_PACKINGS_CONFIGURED' => $LIST_PACKINGS_CONFIGURED,
				'TAB_PACKINGS' => $TAB_PACKINGS,
				'TAB_SELECTED_ASSEMBLAGE' => $TAB_SELECTED_ASSEMBLAGE,
				'DEFAULT_CONFIGURED_FINITION' => $DEFAULT_CONFIGURED_FINITION,
				'REQUIRED_CONFIGURED_FINITION' => $REQUIRED_CONFIGURED_FINITION,
				'idFamily' => $idFamily,
				'currency' => $currency,
				'htmlFileArian' => $htmlFileArian
		) );
	}

	public function getCustomersAction() {
		
		// parametre de recherche /get_customers?q=CA&page_limit=10;
		$q = $this->params ()->fromQuery ( 'q' );
		$page_limit = $this->params ()->fromQuery ( 'page_limit' );
		$idcustomer = $this->params ()->fromQuery ( 'id' );
		
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($idcustomer > 0) {
			$qb->select ( array (
					'c.idcustomer',
					'c.intraprintcode',
					'c.namecustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idcustomer );
		} elseif (isset ( $q ) && ! empty ( $q )) {
			$qb->select ( array (
					'c.idcustomer',
					'c.intraprintcode',
					'c.namecustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer LIKE :namecustomer' )->setParameter ( 'namecustomer', '%' . trim ( $q ) . '%' )->orWhere ( 'c.intraprintcode LIKE :intraprintcode' )->setParameter ( 'intraprintcode', '%' . trim ( $q ) . '%' )->orderBy ( 'c.intraprintcode', 'ASC' );
		} else {
			$qb->select ( array (
					'c.idcustomer',
					'c.intraprintcode',
					'c.namecustomer' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer IS NOT NULL' )->
			// ->orWhere('c.intraprintcode IS NOT NULL')
			orderBy ( 'c.intraprintcode', 'ASC' );
		}
		
		$customers = $qb->getQuery ()->getResult ();
		
		$total_count = count ( $customers );
		
		$tb = array ();
		if (count ( $customers ) > 0) {
			foreach ( $customers as $c ) {
				$tb [] = array (
						'id' => $c ['idcustomer'],
						'text' => $c ['namecustomer'] . ' (' . $c ['intraprintcode'] . ')' 
				);
				// $c=new Customer();
				$json ['"' . $c ['idcustomer'] . '"'] = $c ['namecustomer'] . ' (' . $c ['intraprintcode'] . ')';
				// $json[] = ['id'=>$c['idcustomer'], 'text'=>$c['namecustomer']. ' (' . $c['intraprintcode'] . ')'];
			}
		}
		
		$rs = array (
				'results' => $tb,
				'pagination' => array (
						'more' => true 
				),
				'total_count' => $total_count 
		);
		echo json_encode ( $rs );
		// echo json_encode ( $json );
		exit ();
	}

	public function getTypesProduitsAction() {
		$json = array ();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$code = '';
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['ID_PRODUIT'] ) && ! empty ( $data_posted ['ID_PRODUIT'] )) {
				$id = $data_posted ['ID_PRODUIT'];
				if ($id > 0) {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'p.codefamily' )->from ( 'Admin\Entity\RfqFamily', 'p' )->where ( 'p.idfamily = :idfamily' )->setParameter ( 'idfamily', $id );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$code = $rs [0] ['codefamily'];
					}
				}
			}
			return new JsonModel ( array (
					'CODE' => $code 
			) );
			exit ();
		}
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' )->where ( 'p.idparentfamily IS NULL' )->andWhere ( 'p.enabledfamily = 1' )->orderBy ( 'p.namefamily', 'ASC' );
		$rs = $qb->getQuery ()->getResult ();
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $p ) {
				// $p=new RfqFamily();
				$json ['"' . $p->getIdfamily () . '"'] = $p->getNamefamily ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	public function getContactsAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idFrs = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idfrs' );
		$json = array ();
		$param = 0;
		//		var_dump($idFrs);exit;
		// new Contact();
		if ($idCustomer > 0) {
			
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				if (isset ( $data_posted ['param'] ) && ! empty ( $data_posted ['param'] )) {
					$param = $data_posted ['param'];
				}
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.customerid = :idCustomer' )->andWhere ( 'c.isActive = 1' )->setParameter ( 'idCustomer', $idCustomer )->orderBy ( 'c.firstname', 'ASC' );
			$rs = $qb->getQuery ()->getResult ();
			// $json ['" "'] = '-- Veuillez sélectionner un contact --';
			if (count ( $rs ) > 0) {
				foreach ( $rs as $c ) {
					$nameContact = $c->getGendercontact () . ' ' . $c->getFirstname () . ' ' . $c->getLastname ();
					$gender = $admin_tools->getNameGender ( $c->getGendercontact () );
					if (! empty ( $gender ) && isset ( $gender )) {
						$nameContact = $gender . ' ' . $c->getFirstname () . ' ' . $c->getLastname ();
					}
					
					$txtEmail = '';
					if ($param == 1) {
						$txtEmail = ' (' . $c->getEmailcontact () . ')';
					}
					
					$json ['"' . $c->getIdcontact () . '"'] = $nameContact . $txtEmail;
				}
			}
			if ($param != 1) {
				$json ['"' . 0 . '"'] = 'Autre';
			}
		}elseif($idFrs>0){
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idfksupplier = :idFrs' )->andWhere ( 'c.isActive = 1' )->setParameter ( 'idFrs', $idFrs )->orderBy ( 'c.firstname', 'ASC' );
			$rs = $qb->getQuery ()->getResult ();
			// $json ['" "'] = '-- Veuillez sélectionner un contact --';
			if (count ( $rs ) > 0) {
				foreach ( $rs as $c ) {
					$nameContact = $c->getGendercontact () . ' ' . $c->getFirstname () . ' ' . $c->getLastname ();
					$gender = $admin_tools->getNameGender ( $c->getGendercontact () );
					if (! empty ( $gender ) && isset ( $gender )) {
						$nameContact = $gender . ' ' . $c->getFirstname () . ' ' . $c->getLastname ();
					}
					
					$json ['"' . $c->getIdcontact () . '"'] = $nameContact;
				}
			}
		}
		echo json_encode ( $json );
		
		exit ();
	}

	public function formdevisprocessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = true;
		$tools_id_devis = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();

			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
			
			//IS_VARIANTE == 1 ===> NOUVELLE VARIANTE
			$IS_VARIANTE = (isset ( $data_posted ["IS_VARIANTE"] )) ? $data_posted ["IS_VARIANTE"] : 0;
			$DEVIS_QUOTENUMBER = (isset ( $data_posted ["DEVIS_QUOTENUMBER"] )) ? $data_posted ["DEVIS_QUOTENUMBER"] : '';
			$DEVIS_VARNUMBER='';

			if ($DEVIS_QUOTENUMBER>0){
				$DEVIS_VARNUMBER = $admin_tools->getQuoteVarNumber($DEVIS_QUOTENUMBER);
			}
		
			$idDevis = $data_posted ["DEVIS_ID"];
			$idUser = null;
			
			if ($idDevis == 0) {
				$idUser = $loggedUser->getIduser ();
			}
			
			$DEVIS_TYPE_PRODUIT = (isset ( $data_posted ["DEVIS_TYPE_PRODUIT"] )) ? $data_posted ["DEVIS_TYPE_PRODUIT"] : null;
			
			$comName=(isset ( $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] )) ? $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] : Null;
			$comCode=(isset ( $data_posted ["DEVIS_COMMERCIAL_CODE"] )) ? $data_posted ["DEVIS_COMMERCIAL_CODE"] : Null;
			
			$idClient=(isset ( $data_posted ["DEVIS_CLIENT"] )) ? $data_posted ["DEVIS_CLIENT"] : Null;
			if ($idClient>0){
				$tR=$admin_tools->getRepresentativeCodeByIdclient($idClient);
				if (count($tR)>0){
					$comCode=$tR[0];
					$comName=$tR[1];
				}
			}
			
			$DEVIS_URGENT = (isset ( $data_posted ["DEVIS_URGENT"] )) ? $data_posted ["DEVIS_URGENT"] : 0;
			
			$DEVIS_QTES_VARIANTES = (isset ( $data_posted ["DEVIS_QTES_VARIANTES"] )) ? $data_posted ["DEVIS_QTES_VARIANTES"] : null;
			$pv=(isset ( $data_posted ["DEVIS_PRIX_PROPOSE"] )) ? $data_posted ["DEVIS_PRIX_PROPOSE"] : null;
			$pao=(isset ( $data_posted ["DEVIS_PRIX_PAO"] )) ? $data_posted ["DEVIS_PRIX_PAO"] : null;
			$qte=(isset ( $data_posted ["DEVIS_QUANTITE"] )) ? $data_posted ["DEVIS_QUANTITE"] : null;
			$currency_id=(isset ( $data_posted ["DEVIS_CURRENCY_ID"] ) && ! empty ( $data_posted ["DEVIS_CURRENCY_ID"] )) ? $data_posted ["DEVIS_CURRENCY_ID"] : null;
			
			$data_devis = array (
				"ID" => $idDevis,
				
				"IS_VARIANTE" => $IS_VARIANTE,
				"DEVIS_QUOTENUMBER" => $DEVIS_QUOTENUMBER,
				"DEVIS_VARNUMBER" => $DEVIS_VARNUMBER,
				
				"DEVIS_DATE_CREATION" => ($idDevis == 0) ? new \DateTime () : null,
				"DEVIS_DATE_UPDATE" => ($idDevis > 0) ? new \DateTime () : null,
				"DEVIS_CLIENT" => (isset ( $data_posted ["DEVIS_CLIENT"] )) ? $data_posted ["DEVIS_CLIENT"] : Null,
				"DEVIS_CONTACT" => (isset ( $data_posted ["DEVIS_CONTACT"] )) ? $data_posted ["DEVIS_CONTACT"] : null,
				"DEVIS_PAS_ENVOI_AUTO" => (isset ( $data_posted ["DEVIS_PAS_ENVOI_AUTO"] )) ? $data_posted ["DEVIS_PAS_ENVOI_AUTO"] : 0,
				"DEVIS_CONTACT_AUTRE" => (isset ( $data_posted ["DEVIS_CONTACT_AUTRE"] )) ? $data_posted ["DEVIS_CONTACT_AUTRE"] : null,
				"DEVIS_TYPE_PRODUIT" => $DEVIS_TYPE_PRODUIT,
				"DEVIS_TITRE" => (isset ( $data_posted ["DEVIS_TITRE"] )) ? $data_posted ["DEVIS_TITRE"] : null,
				"DEVIS_QUANTITE" => $qte,
				
				"DEVIS_VAR_QUANTITIES" => $DEVIS_QTES_VARIANTES,
				
				"DEVIS_DELAI" => (isset ( $data_posted ["DEVIS_DELAI"] )) ? $data_posted ["DEVIS_DELAI"] : null,
				"DEVIS_CONTACT_EMAIL" => (isset ( $data_posted ["DEVIS_CONTACT_EMAIL"] )) ? $data_posted ["DEVIS_CONTACT_EMAIL"] : null,
				"DEVIS_CONTACT_TEL" => (isset ( $data_posted ["DEVIS_CONTACT_TEL"] )) ? $data_posted ["DEVIS_CONTACT_TEL"] : null,
				"DEVIS_CONTACT_MOBILE" => (isset ( $data_posted ["DEVIS_CONTACT_MOBILE"] )) ? $data_posted ["DEVIS_CONTACT_MOBILE"] : null,
				"DEVIS_DESCRIPTION" => (isset ( $data_posted ["DEVIS_DESCRIPTION"] )) ? $data_posted ["DEVIS_DESCRIPTION"] : null,
				"DEVIS_PAO_OPTION" => (isset ( $data_posted ["DEVIS_PAO_OPTION"] )) ? $data_posted ["DEVIS_PAO_OPTION"] : null,
				"DEVIS_TXT_PREPRESS_PAO" => (isset ( $data_posted ["DEVIS_TXT_PREPRESS_PAO"] )) ? $data_posted ["DEVIS_TXT_PREPRESS_PAO"] : null,
				"DEVIS_TXT_EMBALLAGE" => (isset ( $data_posted ["DEVIS_TXT_EMBALLAGE"] )) ? $data_posted ["DEVIS_TXT_EMBALLAGE"] : null,
				"DEVIS_TXT_EXPEDITION" => (isset ( $data_posted ["DEVIS_TXT_EXPEDITION"] )) ? $data_posted ["DEVIS_TXT_EXPEDITION"] : null,
				"DEVIS_TXT_ASSEMBLAGE" => (isset ( $data_posted ["DEVIS_TXT_ASSEMBLAGE"] )) ? $data_posted ["DEVIS_TXT_ASSEMBLAGE"] : null,
				"DEVIS_TXT_REM_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_REM_GENERAL"] )) ? $data_posted ["DEVIS_TXT_REM_GENERAL"] : null,
				
				"DEVIS_TXT_FACONNAGE_FIN_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] )) ? $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] : null,
				
				"DEVIS_PRIX_PROPOSE" => $pv,
				"DEVIS_PRIX_PAO" => $pao,
				"DEVIS_PRIX_FOURNISSEUR" => (isset ( $data_posted ["DEVIS_PRIX_FOURNISSEUR"] )) ? $data_posted ["DEVIS_PRIX_FOURNISSEUR"] : null,
				"DEVIS_PRIX_VALIDE" => (isset ( $data_posted ["DEVIS_PRIX_VALIDE"] )) ? $data_posted ["DEVIS_PRIX_VALIDE"] : null,
				
				"DEVIS_DATE_EXPIRATION" => (isset ( $data_posted ["DEVIS_DATE_EXPIRATION"] )) ? new \DateTime ( $data_posted ["DEVIS_DATE_EXPIRATION"] ) : Null,
				"DEVIS_CONDITIONS_PAIEMENT" => (isset ( $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] )) ? $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] : Null,
				
				"DEVIS_TXT_ADRESSE_FACTURATION_1" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] : Null,
				"DEVIS_TXT_ADRESSE_FACTURATION_2" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] : Null,
				"DEVIS_CP_FACTURATION" => (isset ( $data_posted ["DEVIS_CP_FACTURATION"] )) ? $data_posted ["DEVIS_CP_FACTURATION"] : Null,
				"DEVIS_CITY_FACTURATION" => (isset ( $data_posted ["DEVIS_CITY_FACTURATION"] )) ? $data_posted ["DEVIS_CITY_FACTURATION"] : Null,
				"DEVIS_TXT_PRECISIONS" => (isset ( $data_posted ["DEVIS_TXT_PRECISIONS"] )) ? $data_posted ["DEVIS_TXT_PRECISIONS"] : Null,
				
				"DEVIS_PROJECT_MANAGER_ID" => (isset ( $data_posted ["DEVIS_PROJECT_MANAGER_ID"] )) ? $data_posted ["DEVIS_PROJECT_MANAGER_ID"] : Null,
				
				"DEVIS_CUSTOMER_MARGIN_CODE" => $comName,
				"DEVIS_COMMERCIAL_CODE" => $comCode,
				"DEVIS_USER" => $idUser,
				
				"DEVIS_URGENT" => $DEVIS_URGENT,
				"DEVIS_CURRENCY_ID" => $currency_id,
				"DEVIS_STATUS" => ($idDevis == 0) ? $admin_tools::DEVIS_ENREGISTRE : null 
			);

			$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
			
			if ($tools_id_devis > 0) {
				
				$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $tools_id_devis );
				if ($q) {
					$ELEMENTS = (isset ( $data_posted ["DEVIS_ELEMENT"] )) ? $data_posted ["DEVIS_ELEMENT"] : null;

					$idFamilyGeneric = $admin_tools->getIdFamilyByCode('GENERIC');
					
					if (count ( $ELEMENTS ) > 0 && $q->getIdfkfamilyproduct()!=$idFamilyGeneric) {
						foreach ( $ELEMENTS as $E ) {
							$idElement = 0;
							if ($idDevis > 0) {
								$idElement = $E ['ID'];
							}
							
							$data_element_devis = array (
								"ID" => $idElement,
								"ELEMENT_TITRE" => (isset ( $E ["TITRE"] )) ? $E ["TITRE"] : Null,
								"ELEMENT_FORMAT" => (isset ( $E ["FORMAT"] )) ? $E ["FORMAT"] : null,
								"ELEMENT_IMPRESSION" => (isset ( $E ["IMPRESSION"] )) ? $E ["IMPRESSION"] : null,
								"ELEMENT_SUPPORT" => (isset ( $E ["SUPPORT"] )) ? $E ["SUPPORT"] : null,
								"ELEMENT_GRAMMAGE" => (isset ( $E ["GRAMMAGE"] )) ? $E ["GRAMMAGE"] : null,
								"ELEMENT_AUTRE_SUPPORT" => (isset ( $E ["AUTRE_SUPPORT"] )) ? $E ["AUTRE_SUPPORT"] : null,
								"ELEMENT_FACONNAGE" => (isset ( $E ["FACONNAGE"] )) ? $E ["FACONNAGE"] : null,
								"ELEMENT_FINITION" => (isset ( $E ["FINITION"] )) ? $E ["FINITION"] : null,
								"ELEMENT_DESC" => (isset ( $E ["DESC"] )) ? $E ["DESC"] : null,
								"QUOTE" => $q 
							);

							$tools_id_element = $admin_tools->manageQuoteElements ( $data_element_devis );
						}
					}
				}
				
				// ENREGISTRER UN EVENEMENT
				$quoteNumber = $q->getQuotenumber ();
				$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
				$typeEvent = 'CREATION_DEVIS';
				$contentEvent = 'Devis n° ' . $quoteNumber . ' crée avec succès par ' . $nameUser;
				if ($idDevis > 0) {
					$typeEvent = 'MODIFICATION_DEVIS';
					$contentEvent = 'Devis n° ' . $quoteNumber . ' mis à jour avec succès par ' . $nameUser;
				}
				$data_event = array (
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime (),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_DEVIS' => $tools_id_devis,
					'EVENT_ID_USER' => $loggedUser->getIduser () 
				);
				$tools_id_event = $admin_tools->manageEvents ( $data_event );

				// Ajouter une notification systeme
				if ($idDevis == 0) {
					$contentNotif = 'Devis n° ' . $quoteNumber . ' crée par ' . $nameUser;
					$data_notifications = array (
						'ID' => 0,
						'NOTIF_DATE' => new \DateTime (),
						'NOTIF_TYPE' => $typeEvent,
						'NOTIF_TEXT' => $contentNotif,
						'NOTIF_ID_QUOTE' => $tools_id_devis 
					);
					$tools_id_notif = $admin_tools->manageNotifications ( $data_notifications );
					if ($tools_id_notif != null) {
						$s = $admin_tools->addNotifUsers ( $tools_id_notif, array ( 3,6 ));
					}
				}

				$id_qtvar = 0;

				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array ('qv.id') )->from ( 'Admin\Entity\HdQtesVars', 'qv' )
					->where ( 'qv.qte = :qte' )->setParameter ( 'qte', $qte )
					->andWhere ( 'qv.iddevis = :iddevis' )->setParameter ( 'iddevis', $tools_id_devis );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0){
					$id_qtvar=$rs[0]['id'];
				}
				
				$data_qv = array (
					"pv"  => $pv,
					"qte" => $qte,
					"pao" => $pao,
					"ID"  => $id_qtvar,
					"iddevis" => $tools_id_devis,
				);
				$tools_idqte = $admin_tools->manageQteVar ( $data_qv );

				if (isset($DEVIS_QTES_VARIANTES) && !empty($DEVIS_QTES_VARIANTES)){
					$tabQtesVariantes=explode(',', $DEVIS_QTES_VARIANTES);
					if (count($tabQtesVariantes)>0){
						$admin_tools->processQuoteVariantes($tabQtesVariantes, $data_devis, $tools_id_devis);
					}
				}
			}
		}
		$responseJson = array (
			'title'   => $title,
			'success' => $success,
			'message' => $message,
			'id' 	  => $tools_id_devis 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function getInfosContactAction() {
		$idContact = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		//echo($idContact);
		$json = array ();
		// new Contact();
		if ($idContact > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idcontact = :idcontact' )->setParameter ( 'idcontact', $idContact );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$contact = $rs [0];
				$json = array (
						'email' => $contact->getEmailcontact (),
						'tel' => $contact->getPhone (),
						'mobile' => $contact->getMobile () 
				);
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	public function formSearchClientProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = true;
		$resultat = array ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump ( $data_posted );
			
			$choix = (isset ( $data_posted ["SEARCH_CHOIX"] )) ? $data_posted ["SEARCH_CHOIX"] : Null;
			$value = (isset ( $data_posted ["SEARCH_VALUE"] )) ? $data_posted ["SEARCH_VALUE"] : Null;
			
			if (isset ( $choix ) && isset ( $value )) {
				if ($choix == 'CLIENT') {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'c.idcustomer' 
					) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer IS NOT NULL' )->andWhere ( 'c.namecustomer LIKE :namecustomer' )->setParameter ( 'namecustomer', '%' . trim ( $value ) . '%' )->orWhere ( 'c.intraprintcode LIKE :intraprintcode' )->setParameter ( 'intraprintcode', '%' . trim ( $value ) . '%' )->orderBy ( 'c.intraprintcode', 'ASC' );
					$customers = $qb->getQuery ()->getResult ();
					
					if (count ( $customers ) > 0) {
						foreach ( $customers as $c ) {
							$resultat [] = $c ['idcustomer'];
						}
					}
				} elseif ($choix == 'CONTACT') {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'c.idcontact' 
					) )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.isActive = 1' )->andWhere ( 'c.firstname LIKE :firstname' )->setParameter ( 'firstname', '%' . trim ( $value ) . '%' )->orWhere ( 'c.lastname LIKE :lastname' )->setParameter ( 'lastname', '%' . trim ( $value ) . '%' )->orWhere ( 'c.emailcontact LIKE :emailcontact' )->setParameter ( 'emailcontact', '%' . trim ( $value ) . '%' )->orderBy ( 'c.firstname', 'ASC' );
					$contacts = $qb->getQuery ()->getResult ();
					
					if (count ( $contacts ) > 0) {
						foreach ( $contacts as $c ) {
							$resultat [] = $c ['idcontact'];
						}
					}
					
					// var_dump('CONTACT =====>'.count($resultat));
				}
			}
		}
		// return new JsonModel( $resultat );
		echo json_encode ( $resultat );
		exit ();
	}

	public function formsearchclientsAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sourceDatatableSearchResultsAction() {
		/**
		 * $type = 1 ==>client
		 * $type = 2 ==>contact
		 */
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$request = $this->getRequest ();
		$ids = array ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['data'] )) {
				if (count ( $data_posted ['data'] ) > 0) {
					$ids = $data_posted ['data'];
				}
			}
		}
		// var_dump($ids_customers);
		// die();
		$tabjson = array ();
		if (count ( $ids ) > 0) {
			foreach ( $ids as $id ) {
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				if ($type == 1) {
					$qb->select ( array (
							'c.idcustomer',
							'c.intraprintcode',
							'c.namecustomer' 
					) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $id );
				} else if ($type == 2) {
					$qb->select ( array (
							'c.idcontact',
							'c.firstname',
							'c.lastname',
							'c.emailcontact',
							'c.customerid' 
					) )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idcontact = :idcontact' )->setParameter ( 'idcontact', $id );
				}
				
				$rs = $qb->getQuery ()->getResult ();
				
				if (count ( $rs ) > 0) {
					foreach ( $rs as $c ) {
						
						if ($type == 1) {
							$tabvalues = array ();
							// id
							$tabvalues [] = $c ['idcustomer'];
							// <th>Code client</th>
							$tabvalues [] = $c ['intraprintcode'];
							// <th>Nom client</th>
							$tabvalues [] = $c ['namecustomer'];
							// <th>Action</th>
							$btn_add = '<button onclick="ADD_CUSTOMER(' . $c ['idcustomer'] . ')" class="btn btn-xs blue"><i class="fa fa-plus"></i></button>';
							$tabvalues [] = $btn_add;
							$tabjson [] = $tabvalues;
						} else if ($type == 2) {
							$tabvalues = array ();
							// id
							$tabvalues [] = $c ['idcontact'];
							// <th>Nom contact</th>
							$tabvalues [] = $c ['firstname'] . ' ' . $c ['lastname'];
							// <th>Email contact</th>
							$tabvalues [] = $c ['emailcontact'];
							// Client
							$tabvalues [] = $admin_tools->getNameCustomer ( $c ['customerid'] );
							// <th>Action</th>
							$btn_add = '<button onclick="ADD_CONTACT(' . $c ['customerid'] . ',' . $c ['idcontact'] . ')" class="btn btn-xs blue"><i class="fa fa-plus"></i></button>';
							$tabvalues [] = $btn_add;
							$tabjson [] = $tabvalues;
						}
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

	public function sourceDatatableDemandesOffresPrixAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.ifkquote = :ifkquote' )->setParameter ( 'ifkquote', $id )->orderBy ( 'r.idRfq', 'DESC' );
		$rfqs = $qb->getQuery ()->getResult ();
		// TRAITEMENT MEILLEUR OFFRE
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		$idMeilleurOffre = $admin_tools->getMeilleurOffreDePrix ( $id );
		// error_log('MEILLEUR OFFRE =>'.$idMeilleurOffre);
		
		$tabjson = array ();
		if (count ( $rfqs ) > 0) {
			foreach ( $rfqs as $r ) {
				// $r=new HdRfq();
				$spanMeilleurOffreDePrix = '';
				$idOffrePrix = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getId ()) ? $r->getIdfkoffreprix ()->getId () : 0;
				if ($idOffrePrix > 0) {
					if ($idMeilleurOffre == $idOffrePrix) {
						$spanMeilleurOffreDePrix = '<span class="badge badge-danger"><i class="fa fa-certificate"></i> Recommandé</span>';
					}
				}
				$class_label_offre = 'default';
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix ()) {
					$class_label_offre = $admin_tools->getClassEtatDemandeOffrePrix ( $r->getIdfkoffreprix ()->getEtatoffreprix () );
				}
				
				$tabvalues = array ();
				
				/**
				 * Si offre de prix retenue ==> pas de checkbox
				 */
				$spanIndiceOffreRetenu = '';
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $r->getIdRfq () . '" />';
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
					$spanIndiceOffreRetenu = '<span class="badge badge-success"><i class="fa fa-check"></i> Offre retenue</span>';
					// $checkbox = '';
					$spanMeilleurOffreDePrix = '';
				} elseif ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'En attente') {
					// $checkbox = '';
				}
				
				$tabvalues [] = $checkbox;
				// <th>N° DEMANDE</th>
				$tabvalues [] = $r->getIdRfq () . ' ' . $spanIndiceOffreRetenu . ' ' . $spanMeilleurOffreDePrix;
				// <th>Fournisseur</th>
				$spanTelFrs = ' <span class="badge badge-info">Tél :' . $r->getIdfksupplier ()->getTel () . '</span>';
				$tabvalues [] = $r->getIdfksupplier ()->getName () . $spanTelFrs;
				// <th>Date demande</th>
				$tabvalues [] = (null != $r->getDatecreationrfq ()) ? $r->getDatecreationrfq ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Etat demande</th>
				$tabvalues [] = '<span class="badge badge-' . $admin_tools->getClassEtatDemandeOffrePrix ( $r->getEtatdemande () ) . '">' . $r->getEtatdemande () . '</span>';
				// <th>Offre de prix</th>
				$btn_historique_offres = '';
				$spanPrix = '--';
				$btn_comment = '';
				$NbMessages = 0;
				$delaiLivraisonOffre = 0;
				$histoQtesVars=$spanCaMyHD = '';
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getPrix ()) {
					
					$delaiLivraisonOffre = $r->getIdfkoffreprix ()->getLivraison ();
					
					$spanManqueElements = '';
					if ($r->getIdfkoffreprix ()->getIsoffreelementsmanquants () == 1) {
						$spanManqueElements = '<span class="badge badge-danger">Eléments manquants</span>';
					}
					
					$btn_historique_offres = '<button type="button" onclick="GET_OFFRE_HISTORY(' . $r->getIdfksupplier ()->getId () . ',' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Historique des offres de prix fournisseur" class="btn btn-xs blue"><i class="fa fa-history"></i></button>';
					$spanPrix = '<span class="label label-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getPrix () . ' &euro;</span> ' . $spanManqueElements;
					$NbMessages = $admin_tools->getNbMessagesComments ( $r->getIdfkoffreprix ()->getId () );
					$btn_comment = '<a data-toggle="tooltip" title="Cliquer pour afficher les messages." style="height: 40px;min-width: 45px;margin-bottom:5px;" class="icon-btn" onclick="SHOW_CHATS(' . $r->getIdfkoffreprix ()->getId () . ',' . $r->getIdRfq () . ',' . $r->getIfkquote ()->getId () . ')" href="javascript:;"><i class="fa fa-comments-o"></i><span class="badge badge-danger">' . $NbMessages . ' </span></a>';
					
					// Calcule CAMYHD
					$caMyhd = 0;
					$idSupplier = $r->getIdfksupplier ()->getId ();
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $id );
					if ($conf != null) {
						$data = array (
								'PV' => $q->getPrixpropose (),
								'PA' => $r->getIdfkoffreprix ()->getPrix (),
								'PAO' => $q->getPrixpao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe'] 
						);
						$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}
					$currency= $admin_tools->getCurrencyById($q->getCurrencyId());
					//$spanCaMyHD = '<span class="badge badge-info">Ca Myhd : ' . $caMyhd . ' &euro;</span>';
					
					$qte = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qte = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qte = $q->getQuantity ();
					}
					
					
					$histoQtesVars='<ul class="list-group">';
					
					//$qte=($r->getIdfkoffreprix ()->getQte ()>0)?$r->getIdfkoffreprix ()->getQte ():$qte;
					
					$histoQtesVars.='<li class="list-group-item list-group-item-info">Prix pour '.$qte.' ex : '.$r->getIdfkoffreprix ()->getPrix ().' '.$currency.' <span class="badge badge-success">Ca Myhd : ' . $caMyhd . ' &euro;</span></li>';
					
					//Histo offre de prix qtes variantes
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'r' )->from ( 'Admin\Entity\HdOffresQtesVars', 'r' )
					->where ( 'r.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $r->getIdfkoffreprix ()->getId () )
					->orderBy ( 'r.qte', 'ASC' );
					$rs_oQtesVars = $qb->getQuery ()->getResult ();
					if (count($rs_oQtesVars)>0){
						$histoQtesVars='<ul class="list-group">';
						foreach ($rs_oQtesVars as $ro){
							//$ro=new HdOffresQtesVars();
							$qteVar = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $ro->getIdqtevar() );
							//$qteVar=new HdQtesVars();
							$classAcceptation=$spanAccepte='';
							if ($qteVar!=null && $qteVar->getEtatacceptclient()==1){
								$classAcceptation='list-group-item-success';
								$spanAccepte='<span class="badge badge-success">Accepté</span>';
							}
							$histoQtesVars.='<li class="list-group-item '.$classAcceptation.'">Prix pour '.$ro->getQte().' ex : '.$ro->getPa().' '.$currency.' '.$spanAccepte.'</li>';
						}
					}
					
					$histoQtesVars.='</ul>';
					
					
				}
				
				$tabvalues [] = $btn_historique_offres . ' ' . $btn_comment.$histoQtesVars;
				// <th>Livraison</th>
				$delaiLivraisonDevis = $r->getIfkquote ()->getDelai ();
				
				$spanAlertDelai = '';
				if ($delaiLivraisonOffre > $delaiLivraisonDevis) {
					$spanAlertDelai = ' <a style="cursor:pointer;" data-toggle="tooltip" title="Attention ! le délai de livraison de l\'offre ' . $delaiLivraisonOffre . ' jour(s) est supérieure au délai souhaité sur le devis ' . $delaiLivraisonDevis . ' jour(s)." style="margin-top:5px;"><span class="badge badge-danger"><i class="fa fa-warning"></i></span></a>';
				}
				$livraison = ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getLivraison ()) ? '<span class="badge badge-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getLivraison () . '</span>' : '--';
				
				$tabvalues [] = $livraison . $spanAlertDelai;
				// $tabvalues [] = ($r->getIdfkoffreprix()!=null && $r->getIdfkoffreprix()->getLivraison())?$r->getIdfkoffreprix()->getLivraison():'--';
				// <th>Date offre</th>
				
				$spanRemarqueForcage = '';
				if ($r->getIdfkoffreprix () != null) {
					if (null != $r->getIdfkoffreprix ()->getRemarqueforcage ()) {
						$spanRemarqueForcage = ' <p>Remarque : ' . $r->getIdfkoffreprix ()->getRemarqueforcage () . '</p>';
					}
				}
				
				$spanDate = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getDateoffreprix ()) ? 'Date : ' . $r->getIdfkoffreprix ()->getDateoffreprix ()->format ( 'd-m-Y H:i:s' ) : '';
				
				$tabvalues [] = $spanDate . $spanRemarqueForcage;
				// <th>Etat offre</th>
				$tabvalues [] = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getEtatoffreprix ()) ? '<span class="badge badge-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getEtatoffreprix () . '</span>' : '';
				// <th>Action</th>
				// $btn_delete = '<button type="button" onclick="SUPPRIMER_DEMANDE(' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Supprimer la demande de prix" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				$typeActionSupprimer = "'SUPPRIMER'";
				$btn_delete = '<button type="button" onclick="ACTION_MANAGE_DEMANDE_OFFRE_FRS(' . $r->getIfkquote ()->getId () . ',' . $r->getIdRfq () . ',' . $idOffrePrix . ',' . $typeActionSupprimer . ')" data-toggle="tooltip" title="Supprimer la demande de prix" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				
				$typeActionRetenir = "'RETENIR'";
				$btn_choisir = '<button type="button" onclick="ACTION_MANAGE_DEMANDE_OFFRE_FRS(' . $r->getIfkquote ()->getId () . ',' . $r->getIdRfq () . ',' . $idOffrePrix . ',' . $typeActionRetenir . ')" data-toggle="tooltip" title="Retenir l\'offre de prix fournisseur" class="btn btn-xs green"><i class="fa fa-check"></i></button>';
				
				// $btn_refuser = '<button type="button" onclick="REFUSER_OFFRE_FOURNISSEUR(' . $idOffrePrix . ')" data-toggle="tooltip" title="Refuser l\'offre de prix fournisseur" class="btn btn-xs red"><i class="fa fa-times"></i></button>';
				$typeActionRefuser = "'REFUSER'";
				$btn_refuser = '<button type="button" onclick="ACTION_MANAGE_DEMANDE_OFFRE_FRS(' . $r->getIfkquote ()->getId () . ',' . $r->getIdRfq () . ',' . $idOffrePrix . ',' . $typeActionRefuser . ')" data-toggle="tooltip" title="Refuser l\'offre de prix fournisseur" class="btn btn-xs red"><i class="fa fa-times"></i></button>';
				
				$typeActionRenvoyer = "'RENVOYER_DEMANDE'";
				$btn_renvoyer = '<button type="button" onclick="ACTION_MANAGE_DEMANDE_OFFRE_FRS(' . $r->getIfkquote ()->getId () . ',' . $r->getIdRfq () . ',' . $idOffrePrix . ',' . $typeActionRenvoyer . ')" data-toggle="tooltip" title="Renvoyer la demande de prix au fournisseur" class="btn btn-xs yellow"><i class="fa fa-mail-reply"></i></button>';
				
				// fa-check-square-o
				$btn_forcer = '<button type="button" onclick="FORCER_OFFRE_PRIX(' . $r->getIdfksupplier ()->getId () . ',' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Forçer une offre de prix pour ce fournisseur" class="btn btn-xs purple"><i class="fa fa-bolt"></i></button>';
				
				if ($r->getIdfkoffreprix () == null) {
					// $r=new HdRfq();
					if ($r->getEtatdemande () == 'Annulée') {
						$tabvalues [] = $btn_delete . $btn_forcer;
					} else {
						$tabvalues [] = $btn_renvoyer . $btn_delete . $btn_forcer;
					}
				} elseif ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'En attente') {
					if ($r->getIdfkoffreprix ()->getIsoffreelementsmanquants () != 1) {
						$tabvalues [] = $btn_choisir . $btn_refuser;
					} else {
						$tabvalues [] = $btn_forcer . $btn_refuser;
					}
				} elseif ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
					$tabvalues [] = $btn_forcer;
				} elseif ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Refusé') {
					$tabvalues [] = $btn_renvoyer . $btn_forcer;
				} else {
					$tabvalues [] = $btn_forcer;
				}
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function formnewrfqAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$devis = null;
		if ($idDevis > 0) {
			$devis = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
		}
		$viewModel = new ViewModel ( array (
				'devis' => $devis 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	/**
	 * METHODE QUI CHARGE LES FRS QUI ONT ASSOCIER AU TYPE DE PRODUIT DU DEVIS
	 */
	public function sourceDatatableFournisseursDemandesAction() {
		$idfamilyproduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idD' );
		$admin_tools = $this->AdminTools ();
		$TAB_IDS_SUPPLIER = $admin_tools->getIdsFournisseurRfq ( $idDevis );
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		// $qb->select ( 'p.idfksupplier' )->from ( 'Admin\Entity\HdProductSupplier', 'p' )->where ( 'p.idfkfamilyproduct = :idfkfamilyproduct' )->setParameter ( 'idfkfamilyproduct', $idfamilyproduct );
		// $results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		// traitement a remettre plus tard
		/*
		 * if (count ( $results ) > 0) {
		 * foreach ( $results as $p ) {
		 * $qb = $this->getEntityManager ()->createQueryBuilder ();
		 * $qb->select ( array (
		 * 's.id',
		 * 's.code',
		 * 's.typefrs',
		 * 's.name'
		 * ) )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.id = :id' )->setParameter ( 'id', $p ['idfksupplier'] );
		 * $rs_qb = $qb->getQuery ()->getResult ();
		 * if (count ( $rs_qb ) > 0) {
		 * foreach ( $rs_qb as $s ) {
		 * $tabvalues = array ();
		 * $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $s ['id'] . '" />';
		 * // <th>CODE</th>
		 * $tabvalues [] = $s ['code'];
		 * // <th>NOM FRS</th>
		 * $tabvalues [] = $s ['name'];
		 * // <th>Type</th>
		 * $tabvalues [] = $s ['typefrs'];
		 *
		 * $tabjson [] = $tabvalues;
		 * }
		 * }
		 * }
		 * }
		 */
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				's.id',
				's.code',
				's.typefrs',
				's.name' 
		) )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.isactive = 1' )->andWhere ( 's.archived = 0' )->orderBy ( 's.ordre', 'ASC' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $s ) {
				$tabvalues = array ();
				
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $s ['id'] . '" />';
				$span = '';
				$optionForcerOffrePrix = '<span><input type="radio" onclick="handleClickOnChange(this);" name="OPTION_FORCER_OFFRE" id="optionsRadios' . $s ['id'] . '" value="' . $s ['id'] . '"> Forçer offre</span>';
				$formForcerOffrePrix = '<div id="BLOCK_FORM_FORCER_OFFRE_' . $s ['id'] . '" style="margin-bottom:0px;display:none;" class="alert alert-info div-form-forcer-offre"><div class="margin-bottom-5"><input type="text" name="OFFRE_PRIX" id="INPUT_OFFRE_PRIX_' . $s ['id'] . '" placeholder="Prix" class="form-control form-filter input-sm" value=""></div><div class="margin-bottom-5"><input type="text" name="OFFRE_DELAI" id="INPUT_OFFRE_DELAI_' . $s ['id'] . '" placeholder="Délai de livraison (J)" class="form-control form-filter input-sm" value=""></div>
						<input type="text" name="OFFRE_REFERENCE" id="INPUT_OFFRE_REFERENCE_' . $s ['id'] . '" placeholder="Référence" class="form-control form-filter input-sm" value="">
						</div>';
				
				if (in_array ( $s ['id'], $TAB_IDS_SUPPLIER )) {
					$checkbox = '';
					$span = ' <span class="badge badge-primary"> Demande de prix envoyé</span>';
					$optionForcerOffrePrix = '';
					$formForcerOffrePrix = '';
				}
				$tabvalues [] = $checkbox;
				// <th>NOM FRS CODE</th>
				$tabvalues [] = $s ['name'] . ' (' . $s ['code'] . ')' . $span;
				// <th>FORCER OFFRE PRIX</th>
				$tabvalues [] = $optionForcerOffrePrix . $formForcerOffrePrix;
				// <th>Type</th>
				$tabvalues [] = $s ['typefrs'];
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function addNewRfqProcessingAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = true;
		$tools_id_devis = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idDevis = $data_posted ["DEVIS_ID"];
			$ids_suppliers = $data_posted ["SELECTION"];
			$data_offre_prix_forcage = (isset ( $data_posted ["DATA_OFFRE_PRIX_FORCAGE"] )) ? $data_posted ["DATA_OFFRE_PRIX_FORCAGE"] : null;
			// var_dump($data_posted);
			// die();
			
			if (count ( $ids_suppliers ) > 0) {
				foreach ( $ids_suppliers as $id ) {
					
					// Methode pour vérifier : si une demande exist pour un devis et frs pour empecher les doublons des demandes de prix
					// 1 demande par frs
					$rAutorised = true;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'r.idRfq' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.ifkquote = :ifkquote' )->setParameter ( 'ifkquote', $idDevis )->andWhere ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $id );
					$rs_rfqs = $qb->getQuery ()->getResult ();
					
					if (count ( $rs_rfqs ) > 0) {
						$rAutorised = false;
					}
					
					if ($rAutorised) {
						
						$q=$this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
						$s = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $id );
						$data_rfq = array (
							"ID" => 0,
							"RFQ_DATE_CREATION_DEMANDE" => new \DateTime (),
							"RFQ_ETAT_DEMANDE" => 'Envoyé',
							"RFQ_QUOTE" => $q,
							"RFQ_SUPPLIER" => $s 
						);
						$tools_id_rfq = $admin_tools->manageRfq ( $data_rfq );
						
						if ($tools_id_rfq > 0) {
							$isForcage = 0;
							// On vérifie s il ya forcage offre de prix
							if ($data_offre_prix_forcage != null && count ( $data_offre_prix_forcage ) > 0) {
								$row = $data_offre_prix_forcage [0];
								$id_supplier_for_forcage = $row ['ID_SUPPLIER'];
								
								if ($id_supplier_for_forcage > 0 && $id_supplier_for_forcage == $id) {
									$isForcage = 1;
									$prix = ($row ["OFFRE_PRIX"]) ? $row ["OFFRE_PRIX"] : null;
									$delai = ($row ["OFFRE_DELAI"]) ? $row ["OFFRE_DELAI"] : null;
									$reference = ($data_posted ["OFFRE_REFERENCE"]) ? $data_posted ["OFFRE_REFERENCE"] : null;
									if ($prix > 0 && $delai > 0) {
										$data_offre = array (
											"ID" 				  => 0,
											"OFFRE_ETAT" 		  => 'En attente',
											"OFFRE_PRIX" 		  => $prix,
											"OFFRE_DELAI" 		  => $delai,
											"OFFRE_ID_RFQ" 		  => $tools_id_rfq,
											"OFFRE_REFERENCE" 	  => $reference,
											"OFFRE_ID_SUPPLIER"   => $id_supplier_for_forcage,
											"OFFRE_DATE_CREATION" => new \DateTime (),
										);
										$tools_id_offre = $admin_tools->manageOffre ( $data_offre );
										
										if ($tools_id_offre > 0) {
											$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $tools_id_rfq );
											$offre = $this->getEntityManager ()->find ( 'Admin\Entity\HdOffrePrix', $tools_id_offre );
											
											$rfq->setIdfkoffreprix ( $offre );
											$this->getEntityManager ()->persist ( $rfq );
											$this->getEntityManager ()->flush ();
											
											
											$qte = $q->getQuantity ();
											if ($q->getQuantityselect () > 0) {
												$qte = $q->getQuantityselect ();
											} elseif ($q->getQuantityselect () == 'AUTRE') {
												$qte = $q->getQuantity ();
											}
											
											$id_qtvar=0;
											//new HdQtesVars();
											$qb = $this->getEntityManager ()->createQueryBuilder ();
											$qb->select ( array ('qv.id') )->from ( 'Admin\Entity\HdQtesVars', 'qv' )
											->where ( 'qv.qte = :qte' )->setParameter ( 'qte', $qte )
											->andWhere ( 'qv.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis );
											$rs = $qb->getQuery ()->getResult ();
											if (count ( $rs ) > 0){
												$id_qtvar=$rs[0]['id'];
											}
											
											if ($id_qtvar>0){
												$data_offreqtesvars=array(
														'ID'=>0,
														'PA'=>$prix,
														'QTE'=>$qte,
														'ID_QTE_VAR'=>$id_qtvar,
														'ID_OFFRE_PRIX'=>$tools_id_offre,
														'ID_DEVIS'=>$idDevis,
														'ID_FRS'=>$id_supplier_for_forcage,
												);
												//error_log(print_r($data_offreqtesvars,true));
												$tools_idO = $admin_tools->manageOffresQtesVars ( $data_offreqtesvars );
											}
											
											// RETENIR OFFRE DE PRIX
											$success_retenir = $admin_tools->manageActionDemandeOffrePrixTools ( $idDevis, $tools_id_rfq, $tools_id_offre, 'RETENIR', 1 );
											if ($success_retenir == true) {
												// ENREGISTRER UN EVENEMENT
												$s = $rfq->getIdfksupplier ();
												$nameFrs = $s->getName () . ' (' . $s->getCode () . ')';
												$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
												$typeEvent = 'FORCAGE_OFFRE_PRIX';
												$detail_ref = '';
												if (isset ( $reference )) {
													$detail_ref = ', Référence : ' . $reference;
												}
												$contentEvent = '(Forçage) Offre de prix n° ' . $tools_id_offre . ' ajouté par : ' . $nameUser . 'pour le fournisseur ' . $nameFrs . '. Offre (Prix : ' . $prix . ', Délai : ' . $delai . $detail_ref . ')';
												$data_event = array (
														'ID' => 0,
														'EVENT_TYPE' => $typeEvent,
														'EVENT_DATE' => new \DateTime (),
														'EVENT_CONTENT' => $contentEvent,
														'EVENT_ID_DEVIS' => $idDevis,
														'EVENT_ID_USER' => $loggedUser->getIduser () 
												);
												$tools_id_event = $admin_tools->manageEvents ( $data_event );
											}
										}
									}
								}
							} else {
								$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $tools_id_rfq );
								$numDevis = '';
								
								if ($rfq != null) {
									$numDevis = $rfq->getIfkquote ()->getQuotenumber ();
								}
								$contentNotif = 'Nouvelle demande de prix n° ' . $tools_id_rfq . ' pour le devis n° ' . $numDevis;
								$typeNotif = 'DEMANDE_PRIX_FOURNISSEUR';
								$data_notifications = array (
										'ID' => 0,
										'NOTIF_DATE' => new \DateTime (),
										'NOTIF_TYPE' => $typeNotif,
										'NOTIF_TEXT' => $contentNotif,
										'NOTIF_ID_QUOTE' => $idDevis 
								);
								$tools_id_notif = $admin_tools->manageNotifications ( $data_notifications );
								if ($tools_id_notif != null) {
									// User concernée
									$succ = $admin_tools->addNotifUsers ( $tools_id_notif, array (), $s->getId () );
								}
							}
							
							// ENREGISTRER UN EVENEMENT
							/*
							 * $nameFrs = $s->getName () . ' (' . $s->getCode () . ')';
							 * $nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
							 * $typeEvent = 'DEMANDE_PRIX_FOURNISSEUR';
							 * $contentEvent = 'Demande de prix n° ' . $tools_id_rfq . ' envoyé par ' . $nameUser . ' au fournisseur : ' . $nameFrs;
							 * $data_event = array (
							 * 'ID' => 0,
							 * 'EVENT_TYPE' => $typeEvent,
							 * 'EVENT_DATE' => new \DateTime (),
							 * 'EVENT_CONTENT' => $contentEvent,
							 * 'EVENT_ID_DEVIS' => $idDevis,
							 * 'EVENT_ID_USER' => $loggedUser->getIduser ()
							 * );
							 * $tools_id_event = $admin_tools->manageEvents ( $data_event );
							 */
							$success = true;
							// $admin_tools->sendmailFrs ( $tools_id_rfq, $idDevis );
							if ($isForcage == 0) {
								$success_demande = $admin_tools->manageActionDemandeOffrePrixTools ( $idDevis, $tools_id_rfq, 0, 'ENVOYER_DEMANDE', 0 );
							}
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

	public function sourceDatatableHistoryOffresPrixAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idS' );
		$idRfq = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idR' );
		$admin_tools = $this->AdminTools ();
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'h' )->from ( 'Admin\Entity\HdOffrePrix', 'h' )->where ( 'h.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->andWhere ( 'h.idfkrfq = :idfkrfq' )->setParameter ( 'idfkrfq', $idRfq )->orderBy ( 'h.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $h ) {
				
				$idDevis = $qte=0;
				if ($idRfq > 0) {
					$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
					$idDevis = $rfq->getIfkquote ()->getId ();
					
					$qte = $rfq->getIfkquote ()->getQuantity ();
					if ($rfq->getIfkquote ()->getQuantityselect () > 0) {
						$qte = $rfq->getIfkquote ()->getQuantityselect ();
					} elseif ($rfq->getIfkquote ()->getQuantityselect () == 'AUTRE') {
						$qte = $rfq->getIfkquote ()->getQuantity ();
					}
					
				}
				
				// Chercher le fichier uploader pour l'offre
				$btn_show_file = $btn_delete_file = '';
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $h->getId () );
				$rsFiles = $qb->getQuery ()->getResult ();
				$autorize = true;
				if (count ( $rsFiles ) > 0) {
					$autorize = false;
					$f = $rsFiles [0];
					$path = base64_decode ( $f->getFilepath () );
					$fileName = $f->getFilename ();
					$tab = explode ( '.', $fileName );
					$extension = null;
					
					if (count ( $tab ) > 0) {
						$extension = $tab [1];
					}
					
					if ($extension != null) {
						if (in_array ( $extension, array (
								'jpg',
								'gif',
								'png' 
						) )) {
							$btn_show_file = '<a href="/' . $path . '" data-toggle="tooltip" class="fancybox-button btn btn-xs yellow tooltips" rel="gallery" title="Visualiser le fichier" data-rel="fancybox-button"><i class="fa fa-search"></i></a>';
						}
						if ($extension == 'pdf') {
							$btn_show_file = '<a href="/' . $path . '" data-toggle="tooltip" class="fancybox-button btn btn-xs blue" rel="gallery" title="Visualiser le fichier" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
						}
					}
					
					if ($f->getId () > 0 && $loggedUser->getRankuser () == 11) {
						$btn_delete_file = '<button type="button" onclick="DELETE_FILE_OFFRE(' . $f->getId () . ',' . $idSupplier . ',' . $idRfq . ')" data-toggle="tooltip" title="Supprimer le fichier" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></button>';
					}
				}
				
				// $h=new HdOffrePrix();
				$tabvalues = array ();
				$class_label_offre = $admin_tools->getClassEtatDemandeOffrePrix ( $h->getEtatoffreprix () );
				// <th>n</th>
				$spanIndiceOffreRetenu = '';
				if ($h->getEtatoffreprix () == 'Retenue') {
					$spanIndiceOffreRetenu = '<span class="badge badge-' . $class_label_offre . '"><i class="fa fa-check"></i> Offre retenue</span>';
				} elseif ($h->getEtatoffreprix () == 'Refusé') {
					$spanIndiceOffreRetenu = '<span class="badge badge-' . $class_label_offre . '"><i class="fa fa-times"></i> Offre Refusé</span>';
				}
				
				$tabvalues [] = $h->getId () . ' ' . $spanIndiceOffreRetenu . ' ' . $btn_show_file . ' ' . $btn_delete_file;
				// <th>Date</th>
				$tabvalues [] = (null != $h->getDateoffreprix ()) ? $h->getDateoffreprix ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Prix</th>
				
				$histoQtesVars='<ul class="list-group">';
				
				//$qte=($h->getQte ()>0)?$h->getQte ():$qte;
				
				$histoQtesVars.='<li class="list-group-item list-group-item-info">Prix pour '.$qte.' ex : '.$h->getPrix ().' &euro;</li>';
				
				//Histo offre de prix qtes variantes
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'r' )->from ( 'Admin\Entity\HdOffresQtesVars', 'r' )
				->where ( 'r.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $h->getId () )
				->orderBy ( 'r.qte', 'ASC' );
				$rs_oQtesVars = $qb->getQuery ()->getResult ();
				if (count($rs_oQtesVars)>0){
					$histoQtesVars='<ul class="list-group">';
					foreach ($rs_oQtesVars as $ro){
						//$ro=new HdOffresQtesVars();
						
						$qteVar = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $ro->getIdqtevar() );
						
						//$qteVar=new HdQtesVars();
						$classAcceptation=$spanAccepte='';
						if ($qteVar->getEtatacceptclient()==1){
							$classAcceptation='list-group-item-success';
							$spanAccepte='<span class="badge badge-success">Accepté</span>';
						}
						
						$histoQtesVars.='<li class="list-group-item '.$classAcceptation.'">Prix pour '.$ro->getQte().' ex : '.$ro->getPa().' &euro; '.$spanAccepte.'</li>';
					}
				}
				
				$histoQtesVars.='</ul>';
				
				$tabvalues [] =$histoQtesVars;
				//$tabvalues [] = '<span class="badge badge-' . $class_label_offre . '">' . $h->getPrix () . ' &euro;</span>';
				// <th>Livraison</th>
				$tabvalues [] = '<span class="badge badge-' . $class_label_offre . '">' . $h->getLivraison () . '</span>';
				// <th>Référence</th>
				
				$spanRemarqueForcage = '';
				if (null != $h->getRemarqueforcage ()) {
					$spanRemarqueForcage = '<p>Remarque : ' . $h->getRemarqueforcage () . '</p>';
				}
				
				$spanRef = ($h->getReferencefrs ()) ? 'Référence : ' . $h->getReferencefrs () : '';
				
				$tabvalues [] = $spanRef . $spanRemarqueForcage;
				// <th>Etat</th>
				
				$btn_comment = '';
				if ($h->getId () > 0) {
					$NbMessages = $admin_tools->getNbMessagesComments ( $h->getId () );
					$btn_comment = '<a data-toggle="tooltip" title="Cliquer pour afficher les messages." style="height: 40px;min-width: 45px;" class="icon-btn" onclick="SHOW_CHATS(' . $h->getId () . ',' . $idRfq . ',' . $idDevis . ')" href="javascript:;"><i class="fa fa-comments-o"></i><span class="badge badge-danger">' . $NbMessages . ' </span></a>';
				}
				
				$btn_add_file = '';
				if ($autorize && $loggedUser->getRankuser () == 11) {
					$btn_add_file = '<button type="button" onclick="NEW_FILE(' . $idDevis . ',' . $h->getId () . ')" data-toggle="tooltip" title="Ajouter un fichier" class="btn btn-xs btn-' . $class_label_offre . '"><i class="fa fa-plus"></i></button>';
				}
				
				$btn_delete_offre = '';
				if ($h->getEtatoffreprix () == 'En attente' && $loggedUser->getRankuser () == 11 && $idSupplier > 0) {
					$btn_delete_offre = '<button type="button" onclick="DELETE_OFFRE(' . $h->getId () . ',' . $idSupplier . ',' . $idRfq . ')" data-toggle="tooltip" title="Supprimer l\'offre de prix" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>';
				}
				
				$tabvalues [] = '<span class="label label-' . $class_label_offre . '">' . $h->getEtatoffreprix () . '</span> ' . $btn_add_file . $btn_comment . $btn_delete_offre;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function sourceDatatableDevisAction() {
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$dNow = new \DateTime ();
		
		$idCustomer = $idCurrency=0;
		$isFiche=0;
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->orderBy ( 'd.datecreationquote', 'DESC' );

		$qb1 = $this->getEntityManager ()->createQueryBuilder ();
		$qb1->select ( 'job' )->from ( 'Admin\Entity\Job', 'job' );
		if ($idDevis > 0)
			$qb->andWhere ( 'd.id = :id' )->setParameter ( 'id', $idDevis );
		$request = $this->getRequest ();

		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump($data_posted); die;
			
			if (isset ( $data_posted ['id_customer'] ) && ! empty ( $data_posted ['id_customer'] )) {
				$idCustomer = $data_posted ['id_customer'];
			}
			//Currency
			if (isset ( $data_posted ['idCurrency'] ) && ! empty ( $data_posted ['idCurrency'] )) {
			    $idCurrency = $data_posted ['idCurrency'];
			    $qb = $this->getEntityManager ()->createQueryBuilder ();
			    $qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )
			    ->where ( 'd.currencyId = :currencyId' )
			    ->setParameter ( 'currencyId', $idCurrency )->orderBy ( 'd.datecreationquote', 'DESC' )->setMaxResults ( 200 );
			}
			// if ($idCustomer==0){
			// $qb = $this->getEntityManager ()->createQueryBuilder ();
			// }
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				// RECHERCHE PAR CLIENT
				$ids_customers = array ();
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				// var_dump($ids_customers);
				
				// Cas de recherche par n° demande RFQ
				$ids_devis = $admin_tools->getIdsDevisByValueFromRfq ( $data_posted ['search_value'] );
				// error_log(print_r($ids_devis,true));
				
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.quotenumber LIKE :quotenumber' )->setParameter ( 'quotenumber', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.quotetitle LIKE :quotetitle' )->setParameter ( 'quotetitle', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.quantity LIKE :quantity' )->setParameter ( 'quantity', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.idfkclient IN (:ids_customers)' )->setParameter ( 'ids_customers', $ids_customers )->orWhere ( 'd.id IN (:ids_devis)' )->setParameter ( 'ids_devis', $ids_devis )->orderBy ( 'd.datecreationquote', 'DESC' );
			}
			// FILTRE PAR STATUS
			if (isset ( $data_posted ['STATUS_DEVIS'] ) && ! empty ( $data_posted ['STATUS_DEVIS'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.quotestatus = :quotestatus' )->setParameter ( 'quotestatus', $data_posted ['STATUS_DEVIS'] )->orderBy ( 'd.datecreationquote', 'DESC' );
			}
			// FILTRE AVANCE IS_FILTRE_AVANCE
			$isFiltreAvance = (isset ( $data_posted ['IS_FILTRE_AVANCE'] ) && ! empty ( $data_posted ['IS_FILTRE_AVANCE'] )) ? $data_posted ['IS_FILTRE_AVANCE'] : 0;
			
			// var_dump($data_posted);die();
			
			if ($isFiltreAvance > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$codeCommercial = 0;
				$date_debut = (isset ( $data_posted ['FILTRE_DATE_DU'] ) && ! empty ( $data_posted ['FILTRE_DATE_DU'] )) ? $data_posted ['FILTRE_DATE_DU'] : null;
				$date_fin = (isset ( $data_posted ['FILTRE_DATE_AU'] ) && ! empty ( $data_posted ['FILTRE_DATE_AU'] )) ? $data_posted ['FILTRE_DATE_AU'] : null;
				$idClientFiltre = (isset ( $data_posted ['FILTER_CLIENT'] ) && ! empty ( $data_posted ['FILTER_CLIENT'] )) ? $data_posted ['FILTER_CLIENT'] : null;
				$idFrsFiltre = (isset ( $data_posted ['FILTER_ID_FOURNISSEUR'] ) && ! empty ( $data_posted ['FILTER_ID_FOURNISSEUR'] )) ? $data_posted ['FILTER_ID_FOURNISSEUR'] : null;
				$tabquotestatus = (isset ( $data_posted ['FILTER_SELECT_STATUS_DEVIS'] ) && ! empty ( $data_posted ['FILTER_SELECT_STATUS_DEVIS'] )) ? $data_posted ['FILTER_SELECT_STATUS_DEVIS'] : null;
				$codeCommercial = (isset ( $data_posted ['FILTER_COMMERCIAL'] ) && ! empty ( $data_posted ['FILTER_COMMERCIAL'] )) ? $data_posted ['FILTER_COMMERCIAL'] : 0;
				
				if ($codeCommercial == "TOUT") {
					$codeCommercial = 0;
				}
				
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' );
				if ($idClientFiltre > 0) {
					$qb->where ( 'd.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idClientFiltre );
				}
				if ($idFrsFiltre > 0) {
					$qb->andWhere ( 'd.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFrsFiltre );
				}
				
				if (count ( $tabquotestatus ) > 0) {
					$qb->andWhere ( 'd.quotestatus IN (:quotestatus)' )->setParameter ( 'quotestatus', $tabquotestatus );
				}
				
				if ($codeCommercial > 0) {
					$qb->andWhere ( 'd.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $codeCommercial );
				}
				
				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime ( $date_debut );
					$dF = new \DateTime ( $date_fin );
					
					$date_debut = $dD->format ( 'Y-m-d' );
					$date_fin = $dF->format ( 'Y-m-d' );
					
					$qb->andWhere ( 'd.datecreationquote >= :dateDebut' )->andWhere ( 'd.datecreationquote <= :dateFin' )->setParameter ( 'dateDebut', $date_debut )->setParameter ( 'dateFin', $date_fin );
				}
				$qb->orderBy ( 'd.datecreationquote', 'DESC' );
			}
			
			//Si demande depuis fiche client
			if (isset ( $data_posted ['isFiche'] ) && ! empty ( $data_posted ['isFiche'] )) {
				$isFiche = $data_posted ['isFiche'];
			}
			if(isset($data_posted ['plafond'])){
				$qb->setMaxResults ( 200 );
			}
		}else{
			$qb->setMaxResults ( 50 );
		}
		
		if ($isFiche==0){
			if ($loggedUser != null && $loggedUser->getRankuser () == 5 && $loggedUser->getRepresentativecode () != null)
				$qb->andWhere ( 'd.commercialcode = :code' )->setParameter ( 'code', $loggedUser->getRepresentativecode () );
		}
		if ($idCustomer > 0) {
			$qb->andWhere ( 'd.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer );
			$qb1->where ( 'job.customerid = :customerid' )->setParameter ( 'customerid', $idCustomer );
		}
	    //	$qb->setMaxResults ( 500 );
		$devis = $qb->getQuery ()->getResult ();

		$job = $qb1->getQuery ()->getResult ();

		$tabjson = array ();
		if (count ( $devis ) > 0) {
			foreach ( $devis as $q ) {
				// $q=new HdQuote();
				$spanExpiration = '';
				if ($q->getDateexpiration () != null && in_array ( $q->getQuotestatus (), [ 
						$admin_tools::DEVIS_TRANSMIS,
						$admin_tools::DEVIS_ENREGISTRE 
				] )) {
					if ($dNow >= $q->getDateexpiration ()) {
						$spanExpiration = ' <span class="badge badge-danger">Devis expiré</span>';
					}
				}
				
				$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
				// var_dump($q->getPrixfournisseur ());
				// die();
				$tabvalues = array ();
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $q->getId () . '" />';
				$btn_pdf = '';
				$status = $q->getQuotestatus ();
				if ($q->getPrixpropose () > 0 && in_array ( $status, array (
						$admin_tools::DEVIS_TRANSMIS,
						$admin_tools::DEVIS_ACCEPTE 
				) )) {
					$btn_pdf = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '/1" data-toggle="tooltip" title="Télecharger PDF du devis" class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';
				}
				
				$spanUrgent='';
				if ($q->getIsurgent()==1 && $status!=$admin_tools::DEVIS_ACCEPTE){
					$spanUrgent='<p style="margin-top:5px;margin-bottom:0px;"><span class="badge badge-danger"><i class="fa fa-warning"></i> Urgent</span></p>';
				}
				
				$tabvalues [] = $checkbox .$spanUrgent. $btn_pdf;
				// <th>Date création</th>
				$tabvalues [] = ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>N° devis</th>
				/*
				 * if ($q->getQuotestatus () == 'Annulé') {
				 * $tabvalues [] = '<a style="cursor:pointer;"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '/' . $q->getVarnumber () . '</span></a>' . $spanExpiration;
				 * } else {
				 * $tabvalues [] = '<a href="/edit_devis/' . $q->getId () . '"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '/' . $q->getVarnumber () . '</span></a>' . $spanExpiration;
				 * }
				 */
				$spanCrm = '';
				if ($q->getIsinjectedincrm () == 1) {
					$spanCrm = ' <p style="margin-top:5px;margin-bottom:0px;"><span class="badge badge-success"><i class="fa fa-check"></i> Synchronisation CRM</span></p>';
				}
				
				$idProductQuote = ($q->getIdproductquote () != null) ? $q->getIdproductquote () : 0;
				$btn_edit = $btn_copy =$btn_copy_variante= $btn_edit_V2 = '';
				$href = "/edit_devis/" . $q->getId ();
				if ($idProductQuote > 0) {
					$href = "/edit_devis2/" . $q->getId () . "/" . $idProductQuote;
					$btn_edit_V2 = '<a style="/*display:none;*/" href="' . $href . '" data-toggle="tooltip" title="Editer le devis V2" class="btn btn-xs blue"><i class="fa fa-edit"></i> V2</a>';
					$btn_copy = '<a href="' . $href . '/1" data-toggle="tooltip" title="Copier le devis" class="btn btn-xs purple"><i class="fa fa-copy"></i></a>';
					$btn_copy_variante = '<a style="display:none;" href="' . $href . '/1/1" data-toggle="tooltip" title="Nouvelle variante pour ce devis" class="btn btn-xs yellow-gold"><i class="fa fa-sitemap"></i></a>';
				} else {
					$btn_copy = '<a href="' . $href . '/1" data-toggle="tooltip" title="Copier le devis" class="btn btn-xs purple"><i class="fa fa-copy"></i></a>';
					$btn_edit = '<a href="' . $href . '" data-toggle="tooltip" title="Editer le devis" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
					$btn_copy_variante = '<a style="display:none;" href="' . $href . '/1/1" data-toggle="tooltip" title="Nouvelle variante pour ce devis" class="btn btn-xs yellow-gold"><i class="fa fa-sitemap"></i></a>';
				}
				
				//Span variante
				$spanVariante='';
				if ($q->getVarnumber ()>0){
					$spanVariante='<p style="margin-top:5px;margin-bottom:0px;"><span class="badge bg-yellow-gold"><i class="fa fa-sitemap"></i> variante</span></p>';
				}
				$tabvalues [] = '<a href="' . $href . '"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '</span></a>' . $spanExpiration . $spanCrm.$spanVariante;
				// <th>Client</th>
				
				$nameContact = '';
				if ($q->getIdfkcontact () > 0) {
					$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $q->getIdfkcontact () );
					if ($contact != null) {
						// $contact=new Contact();
						$nameContact = '<p style="margin-bottom:0px;"><span class="badge badge-' . $class_etat_devis . '">' . $contact->getFirstname () . ' ' . $contact->getLastname () . '</span></p>';
					}
				}
				
				$telContact = '';
				if ($q->getTelcontact () != '') {
					$telContact = '<p><span class="badge badge-' . $class_etat_devis . '">' . $q->getTelcontact () . '</span></p>';
				}
				
				$spanEnvoiAuto = '';
				if ($q->getOptionpasenvoiauto () == 1) {
					$spanEnvoiAuto = ' <span class="badge badge-danger">Pas d\'envoi automatique</span>';
				}
				$btn_show_fiche_client = '';
				if ($idCustomer == 0) {
					$btn_show_fiche_client = ' <a target="_blank" href="/fiche_client/' . $q->getIdfkclient () . '" data-toggle="tooltip" title="Afficher la fiche client" class="btn btn-xs blue"><i class="fa fa-external-link"></i> fiche</a>';
				}
				$tabvalues [] = $admin_tools->getNameCustomer ( $q->getIdfkclient () ) . $btn_show_fiche_client . $spanEnvoiAuto . $nameContact . $telContact;
				// <th>Titre</th>
				$titre = $q->getQuotetitle ();
				if (strlen ( $q->getQuotetitle () ) > 30) {
					// $titre = substr ( $q->getQuotetitle (), 0, 30 ,"utf-8") . ' ...';
					$titre = mb_substr ( $q->getQuotetitle (), 0, 30, "utf-8" ) . ' ...';
				}
				
				$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
				$tabvalues [] = $spanTitre;
				// <th>Quantité</th>
				$qte = $q->getQuantity ();
				if ($q->getQuantityselect () > 0) {
					$qte = $q->getQuantityselect ();
				} elseif ($q->getQuantityselect () == 'AUTRE') {
					$qte = $q->getQuantity ();
				}
				
				//$qteInit=$q->getInitqte();
					
				//$qte=($qteInit>0)?$qteInit:$qte;
				
				//Traiter les variantes
				$spanQtesVars='<ul class="list-group">';
				$spanQtesVars.='<li class="list-group-item list-group-item-info">'.$qte.' ex</li>';
				//new HdQtesVars();
				$qtesVars='';
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array('h.qte','h.etatacceptclient') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
				->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $q->getId () )->orderBy ( 'h.qte', 'ASC' );
				$rqtesVars = $qb->getQuery ()->getResult ();
				if (count($rqtesVars)>0){
					$spanQtesVars='<ul class="list-group">';
					//$spanQtesVars.='<li class="list-group-item list-group-item-info">Variantes</li>';
					foreach ($rqtesVars as $qv){
						$classAcceptation=$spanAccepte='';
						if ($qv['etatacceptclient']==1){
							$classAcceptation='list-group-item-success';
							$spanAccepte='<i class="fa fa-check"></i>';
						}
						$spanQtesVars.='<li class="list-group-item '.$classAcceptation.'">'.$qv['qte'].' ex '.$spanAccepte.'</li>';
					}
				}
				$spanQtesVars.='</ul>';
				$tabvalues [] =$spanQtesVars;
				//$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $qte . '</span>';
				// <th>Infos</th>
				$tab_infos = $admin_tools->getNbDemandesOffres ( $q->getId () );
				$nbDemandes = $tab_infos [0];
				$nbOffres = $tab_infos [1];
				$nbDemandes = '<p style="margin-bottom:0px;"><span class="badge badge-' . $class_etat_devis . '">' . $nbDemandes . ' demande(s)</span></p>';
				$nbOffre = '<p style="margin-bottom:0px;"><span class="badge badge-' . $class_etat_devis . '">' . $nbOffres . ' offre(s)</span></p>';
				$tabvalues [] = $nbDemandes . $nbOffre;
				// <th>Fournisseur</th>
				
				$currency= $admin_tools->getCurrencyById($q->getCurrencyId());
				
				$frs = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '';
				
				$pf = ($q->getPrixfournisseur () != '') ? $q->getPrixfournisseur () : '0.00';
				$prixFrs = '<span class="badge badge-' . $class_etat_devis . '">' . $pf .' '.$currency.'</span>';
				
				$spanPrixFrs = '<p style="margin-bottom:0px;">Prix fournisseur : ' . $prixFrs .'</p>';
				
				$tabvalues [] = $frs . $spanPrixFrs;
				// <th>Prix proposé (&euro;) + PAO + Frs +Validé</th>
				
				$prixPropose = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () .' '.$currency.'</span>';
				$prixPao = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () .' '.$currency.'</span>';
				
				$pvalid = ($q->getPrixvalide () != '') ? $q->getPrixvalide () : '0.00';
				$prixValide = '<span class="badge badge-' . $class_etat_devis . '">' . $pvalid .' '.$currency.'</span>';
				
				$caMyhd = 0;
				if ($q->getIdfksupplier () != null) {
					$idSupplier = $q->getIdfksupplier ()->getId ();
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					if ($conf != null) {
						$data = array (
								'PV' => $q->getPrixpropose (),
								'PA' => $q->getPrixfournisseur (),
								'PAO' => $q->getPrixpao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe'] 
						);
						$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}
				}
				
				/*if (count ( $job ) > 0) {
					foreach ( $job as $item ) {
						$spanCaMyhd = '<span class="badge badge-success">' . $item->getPricecommission () .' '.$currency.'</span>';
					}
				}*/
				 $spanCaMyhd = '<span class="badge badge-success">' . $caMyhd .' '.$currency.'</span>';
				if($currency=="MAD"){
					$spanCaMyhd = '<span class="badge badge-success">'  . $pvalid .' '.$currency.'</span>';
				}else{
					$spanCaMyhd = '<span class="badge badge-success">' . number_format ( $caMyhd, 2 ) .' '.$currency.'</span>';
				}
				$tabvalues [] = '<p style="margin-bottom:0px;">Prix proposé : ' . $prixPropose . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix validé : ' . $prixValide . '</p><p style="margin-bottom:0px;">CA MYHD : ' . $spanCaMyhd . '</p>';
				
				// <th>Infos</th>
				// $q=new HdQuote();
				$deviseur = '';
				if ($q->getIdfkuser () > 0) {
					$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
				}
				$tabvalues [] = '<p style="margin-bottom:0px;">Deviseur : <span class="badge badge-primary">' . $deviseur . '</span></p><p style="margin-bottom:0px;"> Chargé d\'affaire : <span class="badge badge-primary">' . $q->getCommercialname () . ' (' . $q->getCommercialcode () . ')</span></p>';
				
				// <th>Etat</th>
				$spanCmd = '';
				// Récupérer le num de la commande
				if ($q->getQuotestatus () == 'Accepté') {
					// new Job();
					
					$idCmd = 0;
					$numCmd = '';
					$tab_job = $admin_tools->getInfosJobByIdQuote ( $q->getId () );
					if (count ( $tab_job ) > 0) {
						$idCmd = $tab_job ['idjob'];
						$numCmd = $tab_job ['jobnumber'];
					}
					if ($idCmd > 0) {
						$linkCmd = '<a data-toggle="tooltip" target="_blank" href="/commande/' . $idCmd . '"  style="cursor: pointer;color:#fff" title="Cliquer pour plus de details de la commande">CMD N° : ' . $numCmd . ' <i class="fa fa-external-link"></i></a> ';
						$spanCmd = '<p style="margin-top:5px;"><span class="badge badge-success">' . $linkCmd . '</span></p>';
					}
				}
				
				$tabvalues [] = '<span class="label label-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span>' . $spanCmd;
				// <th>Action</th>
				
				/*
				 * $idProductQuote=($q->getIdproductquote ()!=null)?$q->getIdproductquote ():0;
				 * $btn_edit=$btn_copy=$btn_edit_V2='';
				 * $href="/edit_devis/".$q->getId ();
				 * if ($idProductQuote>0){
				 * $href="/edit_devis2/".$q->getId ()."/".$idProductQuote;
				 * $btn_edit_V2 = '<a style="" href="' . $href. '" data-toggle="tooltip" title="Editer le devis V2" class="btn btn-xs blue"><i class="fa fa-edit"></i> V2</a>';
				 * }else {
				 * $btn_copy = '<a href="' . $href . '/1" data-toggle="tooltip" title="Copier le devis" class="btn btn-xs purple"><i class="fa fa-copy"></i></a>';
				 * $btn_edit = '<a href="' . $href . '" data-toggle="tooltip" title="Editer le devis" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				 * }
				 */
				
				$btn_print = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '" data-toggle="tooltip" title="Imprimer le devis" class="btn btn-xs green"><i class="fa fa-print"></i></a>';
				$typeActionRefus = "'REFUS'";
				$typeActionRenvoyer = "'VALIDATION'";
				
				$typeActionAnnulation = "'ANNULATION'";
				$btn_annuler = '';
				if (in_array ( $status, array (
						'Transmis',
						'Enregistré' 
				) )) {
					if ($loggedUser != null && in_array ( $loggedUser->getRankuser (), array (
							3,
							6 
					) )) {
						$btn_annuler = '<button type="button" onclick="ACTIONS_DEVIS(' . $q->getId () . ',' . $q->getQuotenumber () . ',' . $q->getVarnumber () . ',' . $typeActionAnnulation . ')" data-toggle="tooltip" title="Annuler le devis" class="btn btn-xs red"><i class="fa fa-times-circle-o"></i></button>';
					}
				}
				
				$btn_renvoyer = '';
				if ($q->getPrixpropose () > 0 && $status == 'Transmis') {
					$btn_renvoyer = '<button type="button" onclick="ACTIONS_DEVIS(' . $q->getId () . ',' . $q->getQuotenumber () . ',' . $q->getVarnumber () . ',' . $typeActionRenvoyer . ')" data-toggle="tooltip" title="Renvoyer le devis" class="btn btn-xs yellow"><i class="fa fa-refresh"></i></button>';
				}
				$btn_refuser = '';
				if (in_array ( $status, array (
						'Transmis' 
				) )) 
				// 'Accepté'
				{
					$btn_refuser = '<button type="button" onclick="ACTIONS_DEVIS(' . $q->getId () . ',' . $q->getQuotenumber () . ',' . $q->getVarnumber () . ',' . $typeActionRefus . ')" data-toggle="tooltip" title="Refuser le devis" class="btn btn-xs red"><i class="fa fa-times"></i></button>';
				}
				
				$btn_pochette ='<a data-toggle="tooltip" target="_blank" class="btn btn-primary btn-xs" title="Télécharger la pochette devis.." href="/generate_pochette_devis/'.$q->getId ().'"><i class="fa fa-folder-open-o"></i></a>';
				
				if ($q->getQuotestatus () == 'Annulé') {
					$tabvalues [] = $btn_edit;
				} else {
					$tabvalues [] = $btn_edit . $btn_renvoyer . $btn_refuser . $btn_print . $btn_copy . $btn_annuler . $btn_edit_V2.$btn_pochette.$btn_copy_variante;
				}
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function followSourceDatatableDevisAction() {
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$dNow = new \DateTime ();
		
		$idCustomer = $idCurrency=0;
		$isFiche=0;
		$namesupp= '';
		$codesupp= '';
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->orderBy ( 'd.datecreationquote', 'DESC' );
		if ($idDevis > 0)
			$qb->andWhere ( 'd.id = :id' )->setParameter ( 'id', $idDevis );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();

			if (isset ( $data_posted ['id_customer'] ) && ! empty ( $data_posted ['id_customer'] )) {
				$idCustomer = $data_posted ['id_customer'];
			}

			// Filter by date
			$date_debut = (isset ( $data_posted ['datedebut'] ) && ! empty ( $data_posted ['datedebut'] )) ? $data_posted ['datedebut'] : null;
			$date_fin = (isset ( $data_posted ['datefin'] ) && ! empty ( $data_posted ['datefin'] )) ? $data_posted ['datefin'] : null;

			if ($date_debut != null && $date_fin != null) {
				$dD = new \DateTime ( $date_debut );
				$dF = new \DateTime ( $date_fin );
				
				$date_debut = $dD->format ( 'Y-m-d' );
				$date_fin = $dF->format ( 'Y-m-d' );

				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.datecreationquote >= :dateDebut' )->andWhere ( 'd.datecreationquote <= :dateFin' )
				->setParameter ( 'dateDebut', $date_debut )->setParameter ( 'dateFin', $date_fin );
			}
		}else{
			$qb->setMaxResults ( 50 );
		}
		
		if ($idCustomer > 0) {
			$qb->andWhere ( 'd.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer );
		}
		
		$devis = $qb->getQuery ()->getResult ();

		$tabjson = array ();
		if (count ( $devis ) > 0) {
			foreach ( $devis as $q ) {
				$idCmd = 0;
				$numCmd = '';
				$deviseur = '';
				$caMyhd = 0;
				$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $q->getIdfkcontact () );

				$tab_infos = $admin_tools->getNbDemandesOffres ( $q->getId () );
				$currency= $admin_tools->getCurrencyById($q->getCurrencyId());

				if ($q->getIdfksupplier () != null) {
					$idSupplier = $q->getIdfksupplier ()->getId ();
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					if ($conf != null) {
						$data = array (
								'PV' => $q->getPrixpropose (),
								'PA' => $q->getPrixfournisseur (),
								'PAO' => $q->getPrixpao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe'] 
						);
						$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}
				}

				if ($q->getIdfkuser () > 0) {
					$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
				}

				if ($q->getQuotestatus () == 'Accepté') {
					$tab_job = $admin_tools->getInfosJobByIdQuote ( $q->getId () );
					if (count ( $tab_job ) > 0) {
						$idCmd = $tab_job ['idjob'];
						$numCmd = $tab_job ['jobnumber'];
					}	
				}

				if ($q->getIdfksupplier () != null) {
					$namesupp=$q->getIdfksupplier ()->getName ();
					$codesupp=$q->getIdfksupplier ()->getCode ();
				}
			
				$tabjson[] = array(
					'id' => ($q->getId () != null) ? $q->getId () : '',
					'idfkclient' => ($q->getIdFkClient () != null) ? $q->getIdFkClient () : '',
					'qte' => ($q->getQuantity () != null) ? $q->getQuantity () : '', 
					'date' => ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y' ) : '---', 
					'modificationDate' => ($q->getDateupdatequote () != null) ? $q->getDateupdatequote ()->format ( 'd-m-Y' ) : '---', 
					'expirationDate' => ($q->getDateexpiration () != null) ? $q->getDateexpiration ()->format ( 'd-m-Y' ) : '---', 
					'tel' => ($contact->getPhone () != null) ? $contact->getPhone () : '',
					'fname' =>  ($contact->getFirstname () != null) ? $contact->getFirstname () : '',
					'lname' => ($contact->getLastname () != null) ? $contact->getLastname () : '', 	
					'commercialecode' => ($q->getCommercialcode () != null) ? $q->getCommercialcode () : '',
					'commercialename' => ($q->getCommercialname () != null) ? $q->getCommercialname () : '',
					'price' => ($q->getPrixpropose () != null) ? $q->getPrixpropose () : '', 
					'urgaent' => ($q->getIsurgent() != null) ? $q->getIsurgent() : '', 
					'nbOffre' => $tab_infos [1], 
					'nbDemandes' => $tab_infos [0], 
					'quotenumber' => ($q->getQuotenumber () != null) ? $q->getQuotenumber () : '', 
					'quotestatus' => ($q->getQuotestatus () != null) ? $q->getQuotestatus () : '',
					'namecustomer' => $admin_tools->getNameCustomer ($q->getIdfkclient ()), 
					'tittre' => ($q->getQuotetitle () != null) ? $q->getQuotetitle () : '', 
					'currency' => $currency, 
					'suppliername' => $namesupp, 
					'suppliercode' => $codesupp, 
					'prixfrs' => ($q->getPrixfournisseur () != null) ? $q->getPrixfournisseur () : '', 
					'prixPropose' => ($q->getPrixpropose () != null) ? $q->getPrixpropose () : '', 
					'prixPao' =>  ($q->getPrixpao () != null) ? $q->getPrixpao () : '', 
					'pvalid' => ($q->getPrixvalide () != null) ? $q->getPrixvalide () : '', 
					'camyhd' => $caMyhd , 
					'deviseur' => $deviseur, 
					'idcmd' => $idCmd, 
					'numcmd' => $numCmd,
					"type" => "devis"
				);
			}
		}
	
		$resultsajax = array (
			"result" => $tabjson 
		);

		echo json_encode ( $resultsajax );
		exit ();
	}

	public function DetailsfollowSourceDevisAction() {
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$idDevis=0;
		
		$request = $this->getRequest ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();

		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (isset ( $data_posted ['id'] ) && ! empty ( $data_posted ['id'] )) {
				$idDevis = $data_posted ['id'];
			}

			$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->Where ( 'd.id = :id' )->setParameter ( 'id', $idDevis );
			$devis = $qb->getQuery ()->getResult ();
		}

		$idDevis=0;
		$idCustomer = $idCurrency=0;
		$isFiche=0;
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (isset ( $data_posted ['id'] ) && ! empty ( $data_posted ['id'] )) {
				$idDevis = $data_posted ['id'];
			}

			$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->Where ( 'd.id = :id' )->setParameter ( 'id', $idDevis );
		}
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (isset ( $data_posted ['id_customer'] ) && ! empty ( $data_posted ['id_customer'] )) {
				$idCustomer = $data_posted ['id_customer'];
			}
			//Currency
			if (isset ( $data_posted ['idCurrency'] ) && ! empty ( $data_posted ['idCurrency'] )) {
			    $idCurrency = $data_posted ['idCurrency'];
			    $qb = $this->getEntityManager ()->createQueryBuilder ();
			    $qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )
			    ->where ( 'd.currencyId = :currencyId' )
			    ->setParameter ( 'currencyId', $idCurrency )->orderBy ( 'd.datecreationquote', 'DESC' )->setMaxResults ( 200 );
			}

			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				// RECHERCHE PAR CLIENT
				$ids_customers = array ();
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				
				// Cas de recherche par n° demande RFQ
				$ids_devis = $admin_tools->getIdsDevisByValueFromRfq ( $data_posted ['search_value'] );
				
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.quotenumber LIKE :quotenumber' )->setParameter ( 'quotenumber', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.quotetitle LIKE :quotetitle' )->setParameter ( 'quotetitle', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.quantity LIKE :quantity' )->setParameter ( 'quantity', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'd.idfkclient IN (:ids_customers)' )->setParameter ( 'ids_customers', $ids_customers )->orWhere ( 'd.id IN (:ids_devis)' )->setParameter ( 'ids_devis', $ids_devis )->orderBy ( 'd.datecreationquote', 'DESC' );
			}

			// FILTRE PAR STATUS
			if (isset ( $data_posted ['STATUS_DEVIS'] ) && ! empty ( $data_posted ['STATUS_DEVIS'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.quotestatus = :quotestatus' )->setParameter ( 'quotestatus', $data_posted ['STATUS_DEVIS'] )->orderBy ( 'd.datecreationquote', 'DESC' );
			}
			// FILTRE AVANCE IS_FILTRE_AVANCE
			$isFiltreAvance = (isset ( $data_posted ['IS_FILTRE_AVANCE'] ) && ! empty ( $data_posted ['IS_FILTRE_AVANCE'] )) ? $data_posted ['IS_FILTRE_AVANCE'] : 0;
			
			if ($isFiltreAvance > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$codeCommercial = 0;
				$date_debut = (isset ( $data_posted ['FILTRE_DATE_DU'] ) && ! empty ( $data_posted ['FILTRE_DATE_DU'] )) ? $data_posted ['FILTRE_DATE_DU'] : null;
				$date_fin = (isset ( $data_posted ['FILTRE_DATE_AU'] ) && ! empty ( $data_posted ['FILTRE_DATE_AU'] )) ? $data_posted ['FILTRE_DATE_AU'] : null;
				$idClientFiltre = (isset ( $data_posted ['FILTER_CLIENT'] ) && ! empty ( $data_posted ['FILTER_CLIENT'] )) ? $data_posted ['FILTER_CLIENT'] : null;
				$idFrsFiltre = (isset ( $data_posted ['FILTER_ID_FOURNISSEUR'] ) && ! empty ( $data_posted ['FILTER_ID_FOURNISSEUR'] )) ? $data_posted ['FILTER_ID_FOURNISSEUR'] : null;
				$tabquotestatus = (isset ( $data_posted ['FILTER_SELECT_STATUS_DEVIS'] ) && ! empty ( $data_posted ['FILTER_SELECT_STATUS_DEVIS'] )) ? $data_posted ['FILTER_SELECT_STATUS_DEVIS'] : null;
				$codeCommercial = (isset ( $data_posted ['FILTER_COMMERCIAL'] ) && ! empty ( $data_posted ['FILTER_COMMERCIAL'] )) ? $data_posted ['FILTER_COMMERCIAL'] : 0;
				
				if ($codeCommercial == "TOUT") {
					$codeCommercial = 0;
				}
				
				$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' );
				if ($idClientFiltre > 0) {
					$qb->where ( 'd.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idClientFiltre );
				}
				if ($idFrsFiltre > 0) {
					$qb->andWhere ( 'd.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFrsFiltre );
				}
				
				if (count ( $tabquotestatus ) > 0) {
					$qb->andWhere ( 'd.quotestatus IN (:quotestatus)' )->setParameter ( 'quotestatus', $tabquotestatus );
				}
				
				if ($codeCommercial > 0) {
					$qb->andWhere ( 'd.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $codeCommercial );
				}
				
				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime ( $date_debut );
					$dF = new \DateTime ( $date_fin );
					
					$date_debut = $dD->format ( 'Y-m-d' );
					$date_fin = $dF->format ( 'Y-m-d' );
					
					$qb->andWhere ( 'd.datecreationquote >= :dateDebut' )->andWhere ( 'd.datecreationquote <= :dateFin' )->setParameter ( 'dateDebut', $date_debut )->setParameter ( 'dateFin', $date_fin );
				}
				$qb->orderBy ( 'd.datecreationquote', 'DESC' );
			}
			
			//Si demande depuis fiche client
			if (isset ( $data_posted ['isFiche'] ) && ! empty ( $data_posted ['isFiche'] )) {
				$isFiche = $data_posted ['isFiche'];
			}
			if(isset($data_posted ['plafond'])){
				$qb->setMaxResults ( 200 );
			}
		}else{
			$qb->setMaxResults ( 50 );
		}
		
		if ($isFiche==0){
			if ($loggedUser != null && $loggedUser->getRankuser () == 5 && $loggedUser->getRepresentativecode () != null)
				$qb->andWhere ( 'd.commercialcode = :code' )->setParameter ( 'code', $loggedUser->getRepresentativecode () );
		}
		if ($idCustomer > 0) {
			$qb->andWhere ( 'd.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer );
		}
		
		$devis = $qb->getQuery ()->getResult ();

		$tabjson = array ();
		if (count ( $devis ) > 0) {
			foreach ( $devis as $q ) {
				$idCmd = 0;
				$numCmd = '';
				$deviseur = '';
				$caMyhd = 0;
				$namesupp= '';
				$codesupp= '';
				$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $q->getIdfkcontact () );
				$tab_infos = $admin_tools->getNbDemandesOffres ( $q->getId () );
				$currency= $admin_tools->getCurrencyById($q->getCurrencyId());

				if ($q->getIdfksupplier () != null) {
					$idSupplier = $q->getIdfksupplier ()->getId ();
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					if ($conf != null) {
						$data = array (
								'PV' => $q->getPrixpropose (),
								'PA' => $q->getPrixfournisseur (),
								'PAO' => $q->getPrixpao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe'] 
						);
						$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}
				}

				if ($q->getIdfkuser () > 0) {
					$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
				}

				if ($q->getQuotestatus () == 'Accepté') {
					$tab_job = $admin_tools->getInfosJobByIdQuote ( $q->getId () );
					if (count ( $tab_job ) > 0) {
						$idCmd = $tab_job ['idjob'];
						$numCmd = $tab_job ['jobnumber'];
					}	
				}
			
				if ($q->getIdfksupplier () != null) {
					$namesupp=$q->getIdfksupplier ()->getName ();
					$codesupp=$q->getIdfksupplier ()->getCode ();
				}

				$tabjson[] = array(
					'id' => ($q->getId () != null) ? $q->getId () : '',
					'idfkclient' => ($q->getIdFkClient () != null) ? $q->getIdFkClient () : '',
					'qte' => ($q->getQuantity () != null) ? $q->getQuantity () : '', 
					'date' => ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y' ) : '---', 
					'modificationDate' => ($q->getDateupdatequote () != null) ? $q->getDateupdatequote ()->format ( 'd-m-Y' ) : '---', 
					'expirationDate' => ($q->getDateexpiration () != null) ? $q->getDateexpiration ()->format ( 'd-m-Y' ) : '---', 
					'tel' => ($contact->getPhone () != null) ? $contact->getPhone () : '',
					'fname' =>  ($contact->getFirstname () != null) ? $contact->getFirstname () : '',
					'lname' => ($contact->getLastname () != null) ? $contact->getLastname () : '', 		
					'commercialecode' => ($q->getCommercialcode () != null) ? $q->getCommercialcode () : '',
					'commercialename' => ($q->getCommercialname () != null) ? $q->getCommercialname () : '',
					'price' => ($q->getPrixpropose () != null) ? $q->getPrixpropose () : '', 
					'urgaent' => ($q->getIsurgent() != null) ? $q->getIsurgent() : '', 
					'nbOffre' => $tab_infos [1], 
					'nbDemandes' => $tab_infos [0], 
					'quotenumber' => ($q->getQuotenumber () != null) ? $q->getQuotenumber () : '', 
					'quotestatus' => ($q->getQuotestatus () != null) ? $q->getQuotestatus () : '',
					'namecustomer' => $admin_tools->getNameCustomer ($q->getIdfkclient ()), 
					'tittre' => ($q->getQuotetitle () != null) ? $q->getQuotetitle () : '', 
					'currency' => $currency, 
					'suppliername' => $namesupp, 
					'suppliercode' => $codesupp, 
					'prixfrs' => ($q->getPrixfournisseur () != null) ? $q->getPrixfournisseur () : '', 
					'prixPropose' => ($q->getPrixpropose () != null) ? $q->getPrixpropose () : '', 
					'prixPao' =>  ($q->getPrixpao () != null) ? $q->getPrixpao () : '', 
					'pvalid' => ($q->getPrixvalide () != null) ? $q->getPrixvalide () : '', 
					'camyhd' => $caMyhd , 
					'deviseur' => $deviseur, 
					'idcmd' => $idCmd, 
					'numcmd' => $numCmd
				);
			}
		}
	
		$resultsajax = array (
			"result" => $tabjson[0]
		);

		echo json_encode ( $resultsajax );
		exit ();
	}

	/*
	 * public function checkOffreSupplierAction() {
	 * $admin_tools = $this->AdminTools ();
	 * $request = $this->getRequest ();
	 * $success = false;
	 * if ($request->isPost ()) {
	 * $data_posted = $request->getPost ();
	 *
	 * // var_dump($data_posted);
	 *
	 * $idDevis = $data_posted ["ID_DEVIS"];
	 * $idRfq = $data_posted ["ID_RFQ"];
	 *
	 * if ($idDevis > 0 && $idRfq) {
	 * $rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
	 * if ($rfq) {
	 * // $rfq=new HdRfq();
	 * $data_devis = array (
	 * "ID" => $idDevis,
	 * "DEVIS_PRIX_FOURNISSEUR" => ($rfq->getIdfkoffreprix ()) ? $rfq->getIdfkoffreprix ()->getPrix () : 0,
	 * "DEVIS_FOURNISSEUR" => ($rfq->getIdfkoffreprix ()) ? $rfq->getIdfksupplier () : null,
	 * "DEVIS_RFQ_RETENU" => $rfq->getIdRfq (),
	 * "DEVIS_STATUS" => 'Encours'
	 * );
	 * $tools_id_devis = $admin_tools->manageQuote ( $data_devis );
	 * if ($tools_id_devis > 0) {
	 *
	 * if ($rfq->getIdfkoffreprix () != null && $rfq->getIdfkoffreprix ()->getId ()) {
	 * $offre = $rfq->getIdfkoffreprix ();
	 * $offre->setEtatoffreprix ( 'Retenue' );
	 * $this->getEntityManager ()->persist ( $offre );
	 * $this->getEntityManager ()->flush ();
	 *
	 * // Si une offre est retenue, il faut passer les autres offre en "non Retenu" et empecher l'ajout de nouveaux fournisseur.
	 * $idSupplier = $rfq->getIdfksupplier ()->getId ();
	 * $idRfq = $rfq->getIdRfq ();
	 * $idOffrePrixRetenu = $rfq->getIdfkoffreprix ()->getId ();
	 * // error_log('OFFRE RETENUE =>'.print_r($idOffrePrixRetenu,true));
	 * if ($idSupplier > 0 && $idRfq > 0 && $idOffrePrixRetenu > 0) {
	 * // 1- charger tous les demandes de prix du devis
	 * $qb = $this->getEntityManager ()->createQueryBuilder ();
	 * $qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.ifkquote = :ifkquote' )->setParameter ( 'ifkquote', $idDevis );
	 * $rfqs = $qb->getQuery ()->getResult ();
	 * $tabs_idsrfqs = array ();
	 * if (count ( $rfqs ) > 0) {
	 * foreach ( $rfqs as $d ) {
	 * $tabs_idsrfqs [] = $d->getIdRfq ();
	 * // Changer etat de la demande a Terminé
	 * $d->setEtatdemande ( 'Terminé' );
	 * $this->getEntityManager ()->persist ( $d );
	 * $this->getEntityManager ()->flush ();
	 * }
	 * }
	 * // 2- charger tous les offres de prix liée aux demandes
	 * if (count ( $tabs_idsrfqs ) > 0) {
	 * // error_log('RFQS =>'.print_r($tabs_idsrfqs,true));
	 * $qb = $this->getEntityManager ()->createQueryBuilder ();
	 * $qb->select ( 'o' )->from ( 'Admin\Entity\HdOffrePrix', 'o' )->where ( 'o.idfkrfq IN (:IDS_RFQ)' )->andWhere ( 'o.id NOT IN (:id)' )->setParameter ( 'IDS_RFQ', $tabs_idsrfqs )->setParameter ( 'id', array (
	 * $idOffrePrixRetenu
	 * ) );
	 * $rs_offres = $qb->getQuery ()->getResult ();
	 * if (count ( $rs_offres ) > 0) {
	 * foreach ( $rs_offres as $o ) {
	 * // error_log('OFFRES =>'.print_r($o->getId(),true));
	 * // 3 - On mets à jour les états des offres de prix a 'Non retenue'
	 * $o->setEtatoffreprix ( 'Non retenue' );
	 * $this->getEntityManager ()->persist ( $o );
	 * $this->getEntityManager ()->flush ();
	 * }
	 * }
	 * }
	 * }
	 * }
	 *
	 * $success = true;
	 * }
	 * }
	 * }
	 * }
	 * $responseJson = array (
	 * 'success' => $success
	 * );
	 * return new JsonModel ( $responseJson );
	 * }
	 */
	 
	 public function manageActionsOffresSuppliersAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			// var_dump($data_posted);die();
			
			$TYPE_ACTION = ($data_posted ["TYPE_ACTION"]) ? $data_posted ["TYPE_ACTION"] : null;
			$ID_DEVIS = ($data_posted ["ID_DEVIS"]) ? $data_posted ["ID_DEVIS"] : 0;
			if ($TYPE_ACTION != null && $ID_DEVIS > 0) {
				$ID_RFQ = ($data_posted ["ID_RFQ"]) ? $data_posted ["ID_RFQ"] : 0;
				$ID_OFFRE = ($data_posted ["ID_OFFRE"]) ? $data_posted ["ID_OFFRE"] : 0;
				
				// COMMENTAIRE REFUS OU ACCEPTATION OFFRE DE PRIX
				$COMMENT_ACTION = ($data_posted ["COMMENT_ACTION"]) ? $data_posted ["COMMENT_ACTION"] : '';
				$TYPE_REFUS = ($data_posted ["TYPE_REFUS"]) ? $data_posted ["TYPE_REFUS"] : '';
				if ($ID_OFFRE > 0 && in_array ( $TYPE_ACTION, array (
						'RETENIR',
						'REFUSER' 
				) )) {
					$data_offre = array (
							"ID" => $ID_OFFRE,
							"OFFRE_TXT_CODE_REFUS" => $TYPE_REFUS,
							"OFFRE_COMMENT" => $COMMENT_ACTION 
					);
					$tools_id = $admin_tools->manageOffre ( $data_offre );
				}
				$success = $admin_tools->manageActionDemandeOffrePrixTools ( $ID_DEVIS, $ID_RFQ, $ID_OFFRE, $TYPE_ACTION );
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
	}

	public function getPapersAction() {
		$idElementConfig = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idPaper = $idElement = $idSupport = 0;
			if (isset ( $data_posted ['ID_PAPER'] ) && ! empty ( $data_posted ['ID_PAPER'] )) {
				$idPaper = $data_posted ['ID_PAPER'];
			}
			if (isset ( $data_posted ['ID_ELEMENT'] ) && ! empty ( $data_posted ['ID_ELEMENT'] )) {
				$idElement = $data_posted ['ID_ELEMENT'];
			}
			
			// error_log(' ------ PAPIER ELEMENT : '.$idPaper.' ---- ELEMENT : '.$idElement);
			
			if ($idPaper > 0 && $idElement > 0) {
				$ids_p = array ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElement )->orderBy ( 'p.orderconfigpaper', 'ASC' );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0) {
					foreach ( $rs as $row ) {
						$ids_p [] = $row->getIdfkrfqpaper ()->getIdpaper ();
					}
				}
				if (count ( $ids_p ) > 0) {
					
					// Récupérer le code
					$cfampaper = '';
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'p.cfampaper' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.idpaper = :id' )->setParameter ( 'id', $idPaper );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$cfampaper = $rs [0] ['cfampaper'];
					}
					
					// error_log(' ------ PAPIER ELEMENT : '.$idPaper.' CODE FAMILLE : '.$cfampaper.'---- ELEMENT : '.$idElement);
					
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'p.idpaper' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.idpaper IN (:ids)' )->setParameter ( 'ids', $ids_p )->andWhere ( 'p.cfampaper = :cfampaper' )->setParameter ( 'cfampaper', $cfampaper )->andWhere ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->groupBy ( 'p.cfampaper' )->orderBy ( 'p.cfampaper', 'ASC' );
					$rs_papers = $qb->getQuery ()->getResult ();
					if (count ( $rs_papers ) > 0) {
						$idSupport = $rs_papers [0] ['idpaper'];
						// error_log(' ------ PAPIER ELEMENT : '.$idPaper.' CODE FAMILLE : '.$cfampaper.'---- ELEMENT : '.$idElement.'====> RESULTAT ID SUPPORT : '.$idSupport);
					}
				}
			}
			$responseJson = array (
					'ID' => $idSupport 
			);
			return new JsonModel ( $responseJson );
			exit ();
		}
		
		$json = array ();
		$papers = array ();
		if ($idElementConfig > 0) {
			$ids_p = array ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElementConfig )->orderBy ( 'p.orderconfigpaper', 'ASC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $row ) {
					// $row=new RfqProductElementPaper();
					$ids_p [] = $row->getIdfkrfqpaper ()->getIdpaper ();
				}
			}
			if (count ( $ids_p ) > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.idpaper IN (:ids)' )->setParameter ( 'ids', $ids_p )->andWhere ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->groupBy ( 'p.cfampaper' )->orderBy ( 'p.cfampaper', 'ASC' );
				$papers = $qb->getQuery ()->getResult ();
			}
		} else {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->groupBy ( 'p.cfampaper' )->orderBy ( 'p.cfampaper', 'ASC' );
			$papers = $qb->getQuery ()->getResult ();
		}
		
		// AUTRE PAPIER
		if (count ( $papers ) > 0) {
			foreach ( $papers as $p ) {
				$LtypePaper = ($p->getLtypePaper () != '') ? ' - ' . $p->getLtypePaper () : '';
				// $json ['"' . $p->getIdpaper () . '"'] = '(' . $p->getCfamPaper () . ') ' . $p->getLfampaper () . $LtypePaper;
				$json ['"' . $p->getIdpaper () . '"'] = $p->getLfampaper () . $LtypePaper;
			}
		}
		$json ['"AUTRE"'] = 'Autre';
		echo json_encode ( $json );
		exit ();
	}

	public function getGrammagePaperAction() {
		$idPaper = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idElementConfig = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idEc' );
		$json = array ();
		
		if ($idPaper > 0) {
			new RfqPaper ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'p.cfampaper',
					'p.ltypepaper' 
			) )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.idpaper = :id' )->setParameter ( 'id', $idPaper );
			$results = $qb->getQuery ()->getResult ();
			$paper = $results [0];
			if (count ( $paper ) > 0) {
				$cfampaper = $paper ['cfampaper'];
				$ltypepaper = $paper ['ltypepaper'];
				
				if ($idElementConfig > 0) {
					$ids_p = array ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElementConfig )->orderBy ( 'p.orderconfigpaper', 'ASC' );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $row ) {
							$ids_p [] = $row->getIdfkrfqpaper ()->getIdpaper ();
						}
					}
					if (count ( $ids_p ) > 0) {
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( array (
								'p.idpaper',
								'p.grammpaper',
								'p.lcoulpaper' 
						) )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.idpaper IN (:ids)' )->setParameter ( 'ids', $ids_p )->andWhere ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->andWhere ( 'p.cfampaper = :cfampaper' )->setParameter ( 'cfampaper', $cfampaper )->andWhere ( 'p.ltypepaper = :ltypepaper' )->setParameter ( 'ltypepaper', $ltypepaper )->groupBy ( 'p.grammpaper', 'p.lcoulpaper' )->orderBy ( 'p.idpaper', 'ASC' );
					}
				} else {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'p.idpaper',
							'p.grammpaper',
							'p.lcoulpaper' 
					) )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->andWhere ( 'p.cfampaper = :cfampaper' )->setParameter ( 'cfampaper', $cfampaper )->andWhere ( 'p.ltypepaper = :ltypepaper' )->setParameter ( 'ltypepaper', $ltypepaper )->groupBy ( 'p.grammpaper', 'p.lcoulpaper' )->
					// ->orderBy ( 'p.lcoulpaper', 'ASC' );
					orderBy ( 'p.idpaper', 'ASC' );
				}
				$grammages = $qb->getQuery ()->getResult ();
				if (count ( $grammages ) > 0) {
					foreach ( $grammages as $p ) {
						$json ['"' . $p ['idpaper'] . '"'] = '(' . $p ['lcoulpaper'] . ') ' . str_pad ( $p ['grammpaper'], 3, ' ', STR_PAD_LEFT ) . ' g/m2 ';
					}
				}
			}
		}
		
		echo json_encode ( $json );
		exit ();
	}

	public function formelementAction() {
		$number = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/*
		 * type= 1 Cas normal idElement exist
		 * type= 2 nouveau element
		 */
		$e = null;
		if ($type == 1 && $number > 0) {
			new HdElementsQuote ();
			$e = $this->getEntityManager ()->find ( 'Admin\Entity\HdElementsQuote', $number );
		}
		$viewModel = new ViewModel ( array (
				'number' => $number,
				'e' => $e 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	/**
	 * PROFIL FOURNISSEUR
	 */
	public function listdevisfournisseurAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		return new ViewModel ( array (
				'loggedUser' => $loggedUser 
		) );
	}

	public function sourceDatatableFDevisDemandesAction() {
		
		$idFksupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$optionSansOffre = 0;
		// new HdRfq();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFksupplier );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$ids_devis = $admin_tools->getIdsQuoteByValue ( $data_posted ['search_value'], $idFksupplier, 0, 'FRS' );
				
				$qb->select ( 'rfq' )->from ( 'Admin\Entity\HdRfq', 'rfq' )->where ( 'rfq.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFksupplier )->andWhere ( 'rfq.ifkquote IN (:ids_quote)' )->setParameter ( 'ids_quote', $ids_devis );
			}
			
			// FILTRE AVANCE IS_FILTRE_AVANCE
			$isFiltreAvance = (isset ( $data_posted ['IS_FILTRE_AVANCE'] ) && ! empty ( $data_posted ['IS_FILTRE_AVANCE'] )) ? $data_posted ['IS_FILTRE_AVANCE'] : 0;
			
			// var_dump($data_posted);die();
			
			if ($isFiltreAvance > 0) {
				
				$date_debut = (isset ( $data_posted ['FILTRE_DATE_DU'] ) && ! empty ( $data_posted ['FILTRE_DATE_DU'] )) ? $data_posted ['FILTRE_DATE_DU'] : null;
				$date_fin = (isset ( $data_posted ['FILTRE_DATE_AU'] ) && ! empty ( $data_posted ['FILTRE_DATE_AU'] )) ? $data_posted ['FILTRE_DATE_AU'] : null;
				$optionSansOffre = (isset ( $data_posted ['FILTER_SANS_OFFRE'] ) && ! empty ( $data_posted ['FILTER_SANS_OFFRE'] )) ? $data_posted ['FILTER_SANS_OFFRE'] : 0;
				$tabrfqstatus = (isset ( $data_posted ['FILTER_SELECT_STATUS_RFQ'] ) && ! empty ( $data_posted ['FILTER_SELECT_STATUS_RFQ'] )) ? $data_posted ['FILTER_SELECT_STATUS_RFQ'] : null;
				
				// var_dump($tabrfqstatus);
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFksupplier );
				
				if (count ( $tabrfqstatus ) > 0) {
					$qb->andWhere ( 'r.etatdemande IN (:etatdemandes)' )->setParameter ( 'etatdemandes', $tabrfqstatus );
				}
				
				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime ( $date_debut );
					$dF = new \DateTime ( $date_fin );
					
					$date_debut = $dD->format ( 'Y-m-d' );
					$date_fin = $dF->format ( 'Y-m-d' );
					
					$qb->andWhere ( 'r.datecreationrfq >= :dateDebut' )->andWhere ( 'r.datecreationrfq <= :dateFin' )->setParameter ( 'dateDebut', $date_debut )->setParameter ( 'dateFin', $date_fin );
				}
			}
		}
		$qb->orderBy ( 'r.datecreationrfq', 'DESC' );
		$qb->setMaxResults ( 500 );
		$rfqs = $qb->getQuery ()->getResult ();
		
		if ($optionSansOffre > 0) {
			$tabs_ids_rfq = array ();
			if (count ( $rfqs ) > 0) {
				foreach ( $rfqs as $r ) {
					$nbOffres = $admin_tools->getNbOffresByRfq ( $r->getIdRfq () );
					// var_dump($r->getIdRfq ().'===>'.$nbOffres);
					if ($nbOffres == 0) {
						$tabs_ids_rfq [] = $r->getIdRfq ();
					}
				}
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFksupplier )->andWhere ( 'r.idRfq IN (:ids_rfq)' )->setParameter ( 'ids_rfq', $tabs_ids_rfq )->orderBy ( 'r.datecreationrfq', 'DESC' );
			$rfqs = $qb->getQuery ()->getResult ();
		}
		
		$tabjson = array ();
		if (count ( $rfqs ) > 0) {
			foreach ( $rfqs as $r ) {
				$ifkquote = $r->getIfkquote();
				if ($ifkquote !== null) {
					try {
						$quotestatus = $ifkquote->getQuotestatus();
						if ($quotestatus !== null) {
							// $r=new HdRfq();
							$tabvalues = array ();
							$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $r->getIdRfq () . '" />';
							// <th>N° demande</th>
							$spanIndiceOffreRetenu = '';
							$class_label_offre = 'default';
							if ($r->getIdfkoffreprix () != null) {
								$class_label_offre = $admin_tools->getClassEtatDemandeOffrePrix ( $r->getIdfkoffreprix ()->getEtatoffreprix () );
								if ($r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
									$spanIndiceOffreRetenu = ' <span class="badge badge-success"><i class="fa fa-check"></i> Offre retenue</span>';
								} elseif ($r->getIdfkoffreprix ()->getEtatoffreprix () == 'Refusé') {
									$typeRefus = $admin_tools->getTypeRefusQuoteByCode ( $r->getIdfkoffreprix ()->getTxtcoderefus () );
									$pTxtCommentRefus = 'Commentaire : ' . $r->getIdfkoffreprix ()->getComment ();
									$codeColor = '#F3565D';
									$classRefus = '';
									if ($r->getIdfkoffreprix ()->getTxtcoderefus () == 'CANCELED_UPDATE_DEVIS') {
										$codeColor = '#E87E04';
										$classRefus = 'bg-yellow-gold';
									}
									
									$spanTxtRefus = '<p><a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $pTxtCommentRefus . '" data-original-title="' . $typeRefus . '" class="popovers" style="cursor:pointer;color:' . $codeColor . ';"> <i class="fa fa-warning"></i> Type : ' . $typeRefus . '</a></p>';
									
									$spanIndiceOffreRetenu = ' <span class="badge badge-danger ' . $classRefus . '"><i class="fa fa-times"></i> Offre Refusé</span>' . $spanTxtRefus;
								}
							}
							// Cas d'une demande anuulée
							$btn_new = '<button type="button" onclick="ADD_OFFRE_PRIX(' . $r->getIdfksupplier ()->getId () . ',' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Nouvel offre de prix" class="btn btn-xs blue"><i class="fa fa-plus-circle"></i></button>';
							if ($r->getEtatdemande () == 'Annulée') {
								$spanIndiceOffreRetenu = ' <span class="badge badge-danger"><i class="fa fa-times"></i> Demande annulée</span>';
								$class_label_offre = 'danger';
								$btn_new = '';
							}
							
							$tabvalues [] = $r->getIdRfq () . $spanIndiceOffreRetenu;
							// <th>Etat demande</th>
							$class_label_demande = $admin_tools->getClassEtatDemandeOffrePrix ( $r->getEtatdemande () );
							$tabvalues [] = '<span class="badge badge-' . $class_label_demande . '">' . $r->getEtatdemande () . '</span>';
							;
							// <th>Date demande</th>
							$tabvalues [] = ($r->getDatecreationrfq () != null) ? $r->getDatecreationrfq ()->format ( 'd-m-Y H:i:s' ) : '';
							// <th>N° devis</th>
							$class_etat_devis = $admin_tools->getClassEtatDevis ( $r->getIfkquote ()->getQuotestatus () );
							$etatDevis = ' <span class="badge badge-' . $class_etat_devis . '">Devis ' . $r->getIfkquote ()->getQuotestatus () . '</span>';
							
							// Récupérer le num de la commande
							$spanCmd = '';
							if ($r->getIdfkoffreprix () != null) {
								if ($r->getIfkquote ()->getQuotestatus () == 'Accepté' && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
									// new Job();
									
									$idCmd = 0;
									$numCmd = '';
									$tab_job = $admin_tools->getInfosJobByIdQuote ( $r->getIfkquote ()->getId () );
									if (count ( $tab_job ) > 0) {
										$idCmd = $tab_job ['idjob'];
										$numCmd = $tab_job ['jobnumber'];
									}
									if ($idCmd > 0) {
										$linkCmd = '<a data-toggle="tooltip" target="_blank" href="/commande/' . $idCmd . '"  style="cursor: pointer;color:#fff" title="Cliquer pour plus de details de la commande">CMD N° : ' . $numCmd . ' <i class="fa fa-external-link"></i></a> ';
										$spanCmd = '<p><span class="badge badge-success">' . $linkCmd . '</span></p>';
									}
								}
							}
							
							$spanUrgent='';
							if ($r->getIfkquote ()->getIsurgent()==1 && $r->getEtatdemande ()=='Envoyé'){
								$spanUrgent='<p style="margin-top:5px;margin-bottom:0px;"><span class="badge badge-danger"><i class="fa fa-warning"></i> Urgent</span></p>';
							}
							
							$tabvalues [] = '<span class="badge badge-' . $class_label_offre . '">' . $r->getIfkquote ()->getQuotenumber () . '</span>' . $etatDevis.$spanUrgent. $spanCmd;
							// <th>Client</th>
							// $tabvalues [] = $admin_tools->getNameCustomer ( $r->getIfkquote ()->getIdfkclient () );
							// <th>Titre</th>
							
							$titre = $r->getIfkquote ()->getQuotetitle ();
							if (strlen ( $r->getIfkquote ()->getQuotetitle () ) > 30) {
								// $titre = substr ( $r->getIfkquote ()->getQuotetitle (), 0, 30 ) . ' ...';
								$titre = mb_substr ( $r->getIfkquote ()->getQuotetitle (), 0, 30, "utf-8" ) . ' ...';
							}
							$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $r->getIfkquote ()->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
							$tabvalues [] = $spanTitre;
							
							// <th>Quantité</th>
							
							$qte = $r->getIfkquote ()->getQuantity ();
							if ($r->getIfkquote ()->getQuantityselect () > 0) {
								$qte = $r->getIfkquote ()->getQuantityselect ();
							} elseif ($r->getIfkquote ()->getQuantityselect () == 'AUTRE') {
								$qte = $r->getIfkquote ()->getQuantity ();
							}
							
							//$qteInit=$r->getIfkquote ()->getInitqte();
							
							//$qte=($qteInit>0)?$qteInit:$qte;
							
							//Traiter les variantes
							$spanQtesVars='<ul class="list-group">';
							$spanQtesVars.='<li class="list-group-item list-group-item-info">'.$qte.' ex</li>';
							//new HdQtesVars();
							$qtesVars='';
							$idDevis = $r->getIfkquote ()->getId ();
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( array('h.qte') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
							->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
							$rqtesVars = $qb->getQuery ()->getResult ();
							if (count($rqtesVars)>0){
								$spanQtesVars='<ul class="list-group">';
								//$spanQtesVars.='<li class="list-group-item list-group-item-info">Variantes</li>';
								//$qtesVars='<p class="badge badge-info"> Variantes : ';
								foreach ($rqtesVars as $qv){
									//$qtesVars.=$qv['qte'].' ex; ';
									$spanQtesVars.='<li class="list-group-item">'.$qv['qte'].' ex</li>';
								}
								//$qtesVars.='</p>';
							}
							
							$spanQtesVars.='</ul>';
							
							$tabvalues [] = $spanQtesVars;
							// <th>Offre de prix</th>
							$btn_historique_offres = '';
							//$spanPrix = '';
							$NbMessages = 0;
							$btn_comment = '';
							$histoQtesVars='';
							// if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getPrix () > 0) {
							if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getPrix ()) {
								
								$spanManqueElements = '';
								if ($r->getIdfkoffreprix ()->getIsoffreelementsmanquants () == 1) {
									$spanManqueElements = '<span class="badge badge-danger">Eléments manquants</span>';
								}
								
								$btn_historique_offres = '<button type="button" onclick="GET_OFFRE_HISTORY(' . $r->getIdfksupplier ()->getId () . ',' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Historique des offres de prix fournisseur" class="btn btn-xs blue"><i class="fa fa-history"></i></button>';
								//$spanPrix = '<span class="label label-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getPrix () . ' &euro;</span> ' . $spanManqueElements;
								
								$NbMessages = $admin_tools->getNbMessagesComments ( $r->getIdfkoffreprix ()->getId () );
								$btn_comment = '<a data-toggle="tooltip" title="Cliquer pour afficher les messages." style="height: 40px;min-width: 45px;margin-bottom:5px;" class="icon-btn" onclick="SHOW_CHATS(' . $r->getIdfkoffreprix ()->getId () . ',' . $r->getIdRfq () . ',' . $r->getIfkquote ()->getId () . ')" href="javascript:;"><i class="fa fa-comments-o"></i><span class="badge badge-danger">' . $NbMessages . ' </span></a>';
								
								$histoQtesVars.='<ul class="list-group">';
								//$qte=($r->getIdfkoffreprix ()->getQte ()>0)?$r->getIdfkoffreprix ()->getQte ():$qte;
								$histoQtesVars.='<li class="list-group-item list-group-item-info">Prix pour '.$qte.' ex : '.$r->getIdfkoffreprix ()->getPrix ().' &euro;</li>';
								
								//Histo offre de prix qtes variantes
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( 'r' )->from ( 'Admin\Entity\HdOffresQtesVars', 'r' )
								->where ( 'r.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $r->getIdfkoffreprix ()->getId () )
								->orderBy ( 'r.qte', 'ASC' );
								$rs_oQtesVars = $qb->getQuery ()->getResult ();
								if (count($rs_oQtesVars)>0){
									$histoQtesVars='<ul class="list-group">';
									foreach ($rs_oQtesVars as $ro){
										//$ro=new HdOffresQtesVars();
										$qteVar = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $ro->getIdqtevar() );
										//$qteVar=new HdQtesVars();
										$classAcceptation=$spanAccepte='';
										if ($qteVar!=null && $qteVar->getEtatacceptclient()==1){
											$classAcceptation='list-group-item-success';
											$spanAccepte='<span class="badge badge-success">Accepté</span>';
										}
										$histoQtesVars.='<li class="list-group-item '.$classAcceptation.'">Prix pour '.$ro->getQte().' ex : '.$ro->getPa().' &euro; '.$spanAccepte.'</li>';
									}
								}
								
								$histoQtesVars.='</ul>';
							}
							

							$tabvalues [] = $btn_historique_offres . ' ' . $btn_comment.$histoQtesVars;
							// <th>Livraison</th>
							$tabvalues [] = ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getLivraison ()) ? '<span class="badge badge-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getLivraison () . '</span>' : '--';
							// <th>Etat offre</th>
							$tabvalues [] = ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix ()) ? '<span class="badge badge-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getEtatoffreprix () . '</span>' : '--';
							// <th>Action</th>
							
							$btn_details = '<button type="button" onclick="SHOW_DETAILS_DEVIS(' . $r->getIfkquote ()->getId () . ')" data-toggle="tooltip" title="Détail du devis" class="btn btn-xs green"><i class="fa fa-search"></i></button>';
							
							
							if ($r->getIdfkoffreprix () != null) {
								if (in_array ( $r->getIdfkoffreprix ()->getEtatoffreprix (), array (
										'Retenue',
										'Non retenue' 
								) )) {
									$btn_new = '';
								}
							}
							if ($r->getIfkquote ()->getQuotestatus () == 'Annulé') {
								$tabvalues [] = '';
							} else {
								$tabvalues [] = $btn_new . $btn_details;
							}
							
							$tabjson [] = $tabvalues;
							// var_dump($tabvalues);
							// die();
						}
					}catch (\Doctrine\ORM\EntityNotFoundException $e) {
						continue;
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

	public function getformaddoffreprixAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$request = $this->getRequest ();
		$idSupplier = 0;
		$idRfq = 0;
		$qtesVars=null;
		$qte=null;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idSupplier = $data_posted ["ID_SUPPLIER"];
			$idRfq = $data_posted ["ID_RFQ"];
			
			if ($idRfq>0){
				$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
				$idDevis = $rfq->getIfkquote ()->getId ();
				$d=$rfq->getIfkquote ();
				//Les variantes
				//new HdQtesVars();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'h' )->from ( 'Admin\Entity\HdQtesVars', 'h' )
				->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
				$qtesVars = $qb->getQuery ()->getResult ();
				//Qte initiale
				$qte = $d->getQuantity ();
				if ($d->getQuantityselect () > 0) {
					$qte = $d->getQuantityselect ();
				} elseif ($d->getQuantityselect () == 'AUTRE') {
					$qte = $d->getQuantity ();
				}
				
			}
			
		}
		$viewModel = new ViewModel ( array (
				'idSupplier' => $idSupplier,
				'idRfq' => $idRfq,
				'qte' => $qte,
				'qtesVars' => $qtesVars,
				'loggedUser' => $loggedUser 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function addOffreProcessingAction() {
		$admin_tools = $this->AdminTools ();
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		$isForcageOffrePrix = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$isOffreElementsManquants = ($data_posted ["OFFRE_ELEMENTS_MANQUANT"]) ? $data_posted ["OFFRE_ELEMENTS_MANQUANT"] : 0;
			$isForcageOffrePrix = ($data_posted ["OFFRE_IS_FORCAGE"]) ? $data_posted ["OFFRE_IS_FORCAGE"] : 0;
			
			$remarqueForcage = ($data_posted ["OFFRE_REMARQUE"]) ? $data_posted ["OFFRE_REMARQUE"] : null;
			
			if ($isOffreElementsManquants == 0) {
				$prix = ($data_posted ["OFFRE_PRIX"]) ? $data_posted ["OFFRE_PRIX"] : null;
				$delai = ($data_posted ["OFFRE_DELAI"]) ? $data_posted ["OFFRE_DELAI"] : null;
			} else {
				$prix = 0;
				$delai = 0;
			}
			
			$reference = ($data_posted ["OFFRE_REFERENCE"]) ? $data_posted ["OFFRE_REFERENCE"] : null;
			$idFrs = ($data_posted ["OFFRE_ID_SUPPLIER"]) ? $data_posted ["OFFRE_ID_SUPPLIER"] : 0;
			$qte=($data_posted ["OFFRE_QTE"]) ? $data_posted ["OFFRE_QTE"] : null;
			
			$data_offre = array (
					"ID" => 0,
					"OFFRE_DATE_CREATION" => new \DateTime (),
					"OFFRE_ETAT" => 'En attente',
					"OFFRE_ELEMENTS_MANQUANTS" => $isOffreElementsManquants,
					"OFFRE_QTE" => $qte,
					"OFFRE_PRIX" => $prix,
					"OFFRE_DELAI" => $delai,
					"OFFRE_REMARQUE" => $remarqueForcage,
					"OFFRE_REFERENCE" => $reference,
					"OFFRE_ID_RFQ" => $data_posted ["OFFRE_ID_RFQ"],
					"OFFRE_ID_SUPPLIER" => $data_posted ["OFFRE_ID_SUPPLIER"] 
			);
			// var_dump($data_offre);die();
			$tools_id = $admin_tools->manageOffre ( $data_offre );
			
			if ($tools_id > 0) {
				$idOffrePrix=$tools_id;
				$id_rfq = $data_posted ["OFFRE_ID_RFQ"];
				$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $id_rfq );
				$idDevis = $rfq->getIfkquote ()->getId ();
				
				//Quantité initial
				
				$id_qtvar=0;
				//new HdQtesVars();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array ('qv.id') )->from ( 'Admin\Entity\HdQtesVars', 'qv' )
				->where ( 'qv.qte = :qte' )->setParameter ( 'qte', $qte )
				->andWhere ( 'qv.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0){
					$id_qtvar=$rs[0]['id'];
				}
				
				if ($id_qtvar>0){
					$data_offreqtesvars=array(
							'ID'=>0,
							'PA'=>$prix,
							'QTE'=>$qte,
							'ID_QTE_VAR'=>$id_qtvar,
							'ID_OFFRE_PRIX'=>$idOffrePrix,
							'ID_DEVIS'=>$idDevis,
							'ID_FRS'=>$idFrs,
					);
					//error_log(print_r($data_offreqtesvars,true));
					$tools_idO = $admin_tools->manageOffresQtesVars ( $data_offreqtesvars );
				}
				
				//Enregistrer les valeurs des qtes variantes
				$listPaPosted = (isset($data_posted ["PA"]) && !empty($data_posted ["PA"])) ? $data_posted ["PA"] : null;
				if (count($listPaPosted)>0){
					foreach ($listPaPosted as $idQteVar=>$pa){
						$qV = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $idQteVar );
						//hd_offres_qtes_vars
						$data_offre_qtes_vars=array(
								'ID'=>0,
								'PA'=>$pa,
								'QTE'=>$qV->getQte(),
								'ID_QTE_VAR'=>$idQteVar,
								'ID_OFFRE_PRIX'=>$idOffrePrix,
								'ID_DEVIS'=>$idDevis,
								'ID_FRS'=>$idFrs,
						);
						$tools_idO = $admin_tools->manageOffresQtesVars ( $data_offre_qtes_vars );
						
						if ($isForcageOffrePrix == 1 && $tools_idO>0){
							$data_qv = array (
									"ID" => $idQteVar,
									"pa" => $pa,
										
							);
							$tools_idq = $admin_tools->manageQteVar ( $data_qv );
						}
						
					}
				}
				
				if ($isForcageOffrePrix == 1) {
					$success = $admin_tools->functionForcageOffrePrix ( $idDevis, $id_rfq, $tools_id, null, $loggedUser->getIduser () );
				} else {
					
					// $rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $data_posted ["OFFRE_ID_RFQ"] );
					$offre = $this->getEntityManager ()->find ( 'Admin\Entity\HdOffrePrix', $tools_id );
					
					$rfq->setIdfkoffreprix ( $offre );
					$rfq->setEtatdemande ( 'Répondu' );
					$this->getEntityManager ()->persist ( $rfq );
					$this->getEntityManager ()->flush ();
					
					// ENREGISTRER UN EVENEMENT
					$idDevis = $rfq->getIfkquote ()->getId ();
					$s = $rfq->getIdfksupplier ();
					$nameFrs = $s->getName () . ' (' . $s->getCode () . ')';
					$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
					$typeEvent = 'OFFRE_PRIX_FOURNISSEUR';
					$detail_ref = '';
					if (isset ( $reference )) {
						$detail_ref = ', Référence : ' . $reference;
					}
					$contentEvent = 'Offre de prix n° ' . $tools_id . ' ajouté par le fournisseur : ' . $nameFrs . '. Offre (Prix : ' . $prix . ', Délai : ' . $delai . $detail_ref . ')';
					$data_event = array (
							'ID' => 0,
							'EVENT_TYPE' => $typeEvent,
							'EVENT_DATE' => new \DateTime (),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_ID_DEVIS' => $idDevis,
							'EVENT_ID_USER' => $loggedUser->getIduser () 
					);
					$tools_id_event = $admin_tools->manageEvents ( $data_event );
					// GERER NOTIFICATIONS
					$numDevis = '';
					if ($rfq != null) {
						$numDevis = $rfq->getIfkquote ()->getQuotenumber ();
					}
					$contentNotif = 'Nouvelle offre de prix n° ' . $tools_id . ' (Prix : ' . $prix . ', Délai : ' . $delai . $detail_ref . ' ) pour le devis n° ' . $numDevis;
					$typeNotif = 'OFFRE_PRIX_FOURNISSEUR';
					$data_notifications = array (
							'ID' => 0,
							'NOTIF_DATE' => new \DateTime (),
							'NOTIF_TYPE' => $typeNotif,
							'NOTIF_TEXT' => $contentNotif,
							'NOTIF_ID_QUOTE' => $idDevis 
					);
					$tools_id_notif = $admin_tools->manageNotifications ( $data_notifications );
					if ($tools_id_notif != null) {
						// User concernée
						$succ = $admin_tools->addNotifUsers ( $tools_id_notif, array (
								3,
								6 
						), $s->getId () );
					}
					
					// le cas d ajout de fichier
					$data_files = $request->getFiles ()->toArray ();
					// var_dump($data_files);
					if (count ( $data_files ) > 0) {
						$file_name = $data_files ['UPLOADED_FILES'] ['name'];
						$config = $this->getServiceLocator ()->get ( 'config' );
						$uploadPath = $config ['module_config'] ['upload_location'];
						
						$dateNow = new \DateTime ();
						$folderYear = $dateNow->format ( 'Y' );
						
						$_destinationPath = 'public/' . $uploadPath . '/devis/' . $folderYear . '/' . $idDevis . '/';
						if (! file_exists ( $_destinationPath )) {
							if (! mkdir ( $_destinationPath, 0777, true )) {
								error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
							}
						}
						$path_file = $_destinationPath . $file_name;
						
						$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
						
						$newNameFile = 'FILE_' . $idDevis . '_' . $file_name;
						if ($tools_id > 0) {
							$newNameFile = 'FILE_' . $idDevis . '_' . $tools_id . '_' . $file_name;
						}
						
						$pathRootNewNameFile = $_destinationPath . '/' . $newNameFile;
						
						if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_file )) {
							if (rename ( $path_file, $pathRootNewNameFile )) {
								
								$authenticationService = new AuthenticationService ();
								$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
								$loggedUser = $authenticationService->getIdentity ();
								// user qui a uploader le fichier
								$idUser = $loggedUser->getIduser ();
								
								$tab = explode ( 'public/', $pathRootNewNameFile );
								
								$data_file = array (
										"ID" => 0,
										"FILE_NAME" => $newNameFile,
										"FILE_DATE" => new \DateTime (),
										"FILE_PATH" => ($tab [1]) ? base64_encode ( $tab [1] ) : null,
										"FILE_TYPE" => $data_posted ["FILE_TYPE"],
										"FILE_DESC" => $data_posted ["FILE_DESC"],
										"FILE_ID_DEVIS" => $idDevis,
										"FILE_ID_OFFRE" => $tools_id,
										"FILE_ID_USER" => $idUser 
								);
								$tools_id = $admin_tools->manageQuoteFile ( $data_file );
								if ($tools_id > 0) {
									$success = true;
								}
							}
						}
					}
					
					$success = true;
				}
				
				
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function modaldetailsdevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$admin_tools = $this->AdminTools ();
		$catalogue_tools = $this->CatalogueTools ();
		
		$d = null;
		$p = null;
		$customer=$rqtesVars=null;
		$adrFacturation = $txtEmballage = $txtEmballageV2 = '';
		$elements = array ();
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			if ($d->getIdfkfamilyproduct () > 0) {
				// new RfqFamily();
				$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $d->getIdfkfamilyproduct () );
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment ()) {
				$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode ( $d->getConditionpaiment () );
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			$TAB_PAPERS = array ();
			if (count ( $elements ) > 0) {
				foreach ( $elements as $e ) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport () == "AUTRE") {
						$TAB_PAPERS [$e->getId ()] = $e->getTxtautresupport ();
					} elseif ($e->getTxtsupport () > 0 && $e->getTxtgrammage ()) {
						$TAB_PAPERS [$e->getId ()] = $admin_tools->getPaperById ( $e->getTxtsupport (), $e->getTxtgrammage () );
					}
				}
			}
			
			// Infos client
			$nameCustomer = '';
			if ($d->getIdfkclient ()) {
				$nameCustomer = $admin_tools->getNameCustomer ( $d->getIdfkclient () );
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $d->getIdfkclient () );
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact ()) {
				$contact = $admin_tools->getContact ( $d->getIdfkcontact () );
			}
			$optionPaoPrepress = array (
					'FPF' => 'Fichier PDF fourni',
					'FC' => 'Fichier PDF à composer',
					'FR' => 'Fichier réimpression sans changement',
					'RM' => 'Fichier réimpression avec modification' 
			);
			
			// Adresse de facturation
			$adrFacturation = $d->getAdressfacturationone () . ' ' . $d->getAdressfacturationtwo () . ' ' . $d->getZipcodefacturation () . ' ' . $d->getCityfacturation ();
			
			if ($d->getTypeemballage () != null) {
				$TAB_TXT_PACKING = $admin_tools->formatagePackingsQuoteForPdf ( $d->getId (), $d->getTypeemballage () );
				if ($d->getTypeemballage () == 1) {
					$txtEmballageV2 = 'au mieux : ';
				}
				if (count ( $TAB_TXT_PACKING ) > 0) {
					$nbTotal = count ( $TAB_TXT_PACKING );
					foreach ( $TAB_TXT_PACKING as $k => $txt ) {
						$virgule = ($k == $nbTotal - 1) ? '' : ', ';
						$txtEmballageV2 .= $txt . $virgule;
					}
				}
			}
			$txtEmballage = $txtEmballageV2 . $d->getTxtemballage ();
			
			//Quantités variantes
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('h') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
			->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
			$rqtesVars = $qb->getQuery ()->getResult ();
			
			
			//file details devis
			$htmlFileArian='';
			if ($d->getIdproductquote () > 0) {
			    $htmlFileArian=$catalogue_tools->getFileArianProductHtml($d->getIdproductquote ());
			}
			
			
		}
		
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'customer' => $customer,
				'labelConditionsPaiement' => $labelConditionsPaiement,
				'p' => $p,
				'elements' => $elements,
				'TAB_PAPERS' => $TAB_PAPERS,
				'nameCustomer' => $nameCustomer,
				'contact' => $contact,
				'optionPaoPrepress' => $optionPaoPrepress,
				'loggedUser' => $loggedUser,
				'adrFacturation' => $adrFacturation,
				'txtEmballage' => $txtEmballage,
				'rqtesVars' => $rqtesVars,
		        'htmlFileArian' =>$htmlFileArian
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function printdetailsdevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$admin_tools = $this->AdminTools ();
		
		$d = null;
		$p = null;
		$customer=$rqtesVars=null;
		$adrFacturation = $txtEmballage = $txtEmballageV2 = '';
		$elements = array ();
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			if ($d->getIdfkfamilyproduct () > 0) {
				// new RfqFamily();
				$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $d->getIdfkfamilyproduct () );
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment ()) {
				$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode ( $d->getConditionpaiment () );
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			$TAB_PAPERS = array ();
			if (count ( $elements ) > 0) {
				foreach ( $elements as $e ) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport () == "AUTRE") {
						$TAB_PAPERS [$e->getId ()] = $e->getTxtautresupport ();
					} elseif ($e->getTxtsupport () > 0 && $e->getTxtgrammage ()) {
						$TAB_PAPERS [$e->getId ()] = $admin_tools->getPaperById ( $e->getTxtsupport (), $e->getTxtgrammage () );
					}
				}
			}
			
			// Infos client
			$nameCustomer = '';
			if ($d->getIdfkclient ()) {
				$nameCustomer = $admin_tools->getNameCustomer ( $d->getIdfkclient () );
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $d->getIdfkclient () );
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact ()) {
				$contact = $admin_tools->getContact ( $d->getIdfkcontact () );
			}
			$optionPaoPrepress = array (
				'FPF' => 'Fichier PDF fourni',
				'FC' => 'Fichier PDF à composer',
				'FR' => 'Fichier réimpression sans changement',
				'RM' => 'Fichier réimpression avec modification' 
			);
			
			$TAB_FOURNISSEURS = array ();
			if (in_array ( $loggedUser->getRankuser (), array (
					3,
					6,
					5 
			) )) {
				// Liste des fournisseurs
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array (
						's.id',
						's.code',
						's.typefrs',
						's.name' 
				) )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.isactive = 1' )->andWhere ( 's.archived = 0' );
				$results = $qb->getQuery ()->getResult ();
				$TAB_FOURNISSEURS = $results;
			}
			
			// Adresse de facturation
			$adrFacturation = $d->getAdressfacturationone () . ' ' . $d->getAdressfacturationtwo () . ' ' . $d->getZipcodefacturation () . ' ' . $d->getCityfacturation ();
			
			if ($d->getTypeemballage () != null) {
				$TAB_TXT_PACKING = $admin_tools->formatagePackingsQuoteForPdf ( $d->getId (), $d->getTypeemballage () );
				if ($d->getTypeemballage () == 1) {
					$txtEmballageV2 = 'au mieux : ';
				}
				if (count ( $TAB_TXT_PACKING ) > 0) {
					$nbTotal = count ( $TAB_TXT_PACKING );
					foreach ( $TAB_TXT_PACKING as $k => $txt ) {
						$virgule = ($k == $nbTotal - 1) ? '' : ', ';
						$txtEmballageV2 .= $txt . $virgule;
					}
				}
			}
			$txtEmballage = $txtEmballageV2 . $d->getTxtemballage ();
			//Quantités variantes
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('h') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
			->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
			$rqtesVars = $qb->getQuery ()->getResult ();
		}
		
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'labelConditionsPaiement' => $labelConditionsPaiement,
				'p' => $p,
				'customer' =>$customer,
				'elements' => $elements,
				'TAB_PAPERS' => $TAB_PAPERS,
				'nameCustomer' => $nameCustomer,
				'contact' => $contact,
				'optionPaoPrepress' => $optionPaoPrepress,
				'loggedUser' => $loggedUser,
				'TAB_FOURNISSEURS' => $TAB_FOURNISSEURS,
				'adrFacturation' => $adrFacturation,
				'txtEmballage' => $txtEmballage,
				'rqtesVars' => $rqtesVars
		) );
		// $viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sourceDatatableOffresPrixFrsAction() {
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idS' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idQ' );
		$tabjson = array ();
		if ($idDevis > 0 && $idSupplier > 0) {
			
			$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			
			
			
			$qte = $q->getQuantity ();
			if ($q->getQuantityselect () > 0) {
				$qte = $q->getQuantityselect ();
			} elseif ($q->getQuantityselect () == 'AUTRE') {
				$qte = $q->getQuantity ();
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r.idRfq' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->andWhere ( 'r.ifkquote = :ifkquote' )->setParameter ( 'ifkquote', $idDevis )->orderBy ( 'r.idRfq', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $t ) {
					$idRfq = $t ['idRfq'];
					$admin_tools = $this->AdminTools ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'h' )->from ( 'Admin\Entity\HdOffrePrix', 'h' )->where ( 'h.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->andWhere ( 'h.idfkrfq = :idfkrfq' )->setParameter ( 'idfkrfq', $idRfq )->orderBy ( 'h.id', 'DESC' );
					$results = $qb->getQuery ()->getResult ();
					
					
					
					
					if (count ( $results ) > 0) {
						foreach ( $results as $h ) {
							// $h=new HdOffrePrix();
							$tabvalues = array ();
							$class_label_offre = $admin_tools->getClassEtatDemandeOffrePrix ( $h->getEtatoffreprix () );
							// <th>n</th>
							$spanIndiceOffreRetenu = '';
							if ($h->getEtatoffreprix () == 'Retenue') {
								$spanIndiceOffreRetenu = '<span class="badge badge-' . $class_label_offre . '"><i class="fa fa-check"></i> Offre retenue</span>';
							} elseif ($h->getEtatoffreprix () == 'Refusé') {
								$spanIndiceOffreRetenu = '<span class="badge badge-' . $class_label_offre . '"><i class="fa fa-times"></i> Offre Refusé</span>';
							}
							
							$tabvalues [] = $h->getId () . ' ' . $spanIndiceOffreRetenu;
							// <th>Date réponse</th>
							$tabvalues [] = (null != $h->getDateoffreprix ()) ? $h->getDateoffreprix ()->format ( 'd/m/Y' ) : '';
							// <th>Votre offre</th>
							$spanManqueElements = '';
							if ($h->getIsoffreelementsmanquants () == 1) {
								$spanManqueElements = '<span class="badge badge-danger">Eléments manquants</span>';
							}
							//$tabvalues [] = '<span class="badge badge-' . $class_label_offre . '">' . $h->getPrix () . ' &euro;</span> ' . $spanManqueElements;
							
							$histoQtesVars='<ul class="list-group">';
							//$qte=($h->getQte ()>0)?$h->getQte ():$qte;
							
							$histoQtesVars.='<li class="list-group-item list-group-item-info">Prix pour '.$qte.' ex : '.$h->getPrix ().' &euro;</li>';
							
							//Histo offre de prix qtes variantes
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'r' )->from ( 'Admin\Entity\HdOffresQtesVars', 'r' )
							->where ( 'r.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $h->getId () )
							->orderBy ( 'r.qte', 'ASC' );
							$rs_oQtesVars = $qb->getQuery ()->getResult ();
							if (count($rs_oQtesVars)>0){
								$histoQtesVars='<ul class="list-group">';
								foreach ($rs_oQtesVars as $ro){
									//$ro=new HdOffresQtesVars();
									$qteVar = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $ro->getIdqtevar() );
									//$qteVar=new HdQtesVars();
									$classAcceptation=$spanAccepte='';
									if ($qteVar->getEtatacceptclient()==1){
										$classAcceptation='list-group-item-success';
										$spanAccepte='<span class="badge badge-success">Accepté</span>';
									}
									$histoQtesVars.='<li class="list-group-item '.$classAcceptation.'">Prix pour '.$ro->getQte().' ex : '.$ro->getPa().' &euro; '.$spanAccepte.'</li>';
								}
							}
							
							$histoQtesVars.='</ul>';
							
							$tabvalues [] =$spanManqueElements.$histoQtesVars;
							
							// <th>Délai de réalisation (Après BAT)</th>
							$tabvalues [] = '<span class="badge badge-' . $class_label_offre . '">' . $h->getLivraison () . ' jours</span>';
							// <th>Référence</th>
							$tabvalues [] = $h->getReferencefrs ();
							
							$tabjson [] = $tabvalues;
						}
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
	// sourceDatatableFluxDiscussionFrs
	public function sourceDatatableFluxDiscussionFrsAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$admin_tools = $this->AdminTools ();
		$tabjson = array ();
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdFluxDiscussionDevis', 'h' )->where ( 'h.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis )->orderBy ( 'h.id', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $h ) {
					
					// Cas fournisseur il faut qu'il voie pas les commentaires des autres frs
					$userComment = ($h->getIdfkuser () > 0) ? $this->getEntityManager ()->find ( 'Admin\Entity\User', $h->getIdfkuser () ) : null;
					
					if ($userComment != null) {
						if ($userComment->getRankuser () == 11 && $userComment->getIduser () != $loggedUser->getIduser ()) {
							continue;
						}
					}
					
					// $h=new HdFluxDiscussionDevis();
					$tabvalues = array ();
					// <th>Devis / Offre n°</th>
					
					$tabvalues [] = '<span class="label label-primary">' . $d->getQuotenumber () . '/' . $h->getIdfkoffreprix () . '</span>';
					// <th>Date</th>
					$tabvalues [] = (null != $h->getDatemsg ()) ? $h->getDatemsg ()->format ( 'd-m-Y H:i:s' ) : '';
					// <th>De</th>
					$tabvalues [] = $admin_tools->getNameUser ( $h->getIdfkuser () );
					// <th>Commentaire</th>
					/*
					 * $Contenu = $h->getContentmsg();
					 * if (strlen ( $Contenu ) > 30) {
					 * $Contenu = substr ( $Contenu, 0, 30 ) . ' ...';
					 * }
					 * $spanContent = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $h->getContentmsg() . '" data-original-title="Message" class="popovers" style="cursor:pointer;color:#333333;">' . $Contenu . '</a>';
					 */
					$tabvalues [] = $h->getContentmsg ();
					
					$tabvalues [] = $h->getContentmsg ();
					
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

	public function getTypesConditionsPaiementAction() {
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\HdConditionsPaiement', 'p' )->orderBy ( 'p.id', 'ASC' );
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $p ) {
				$json ['"' . $p->getCode () . '"'] = $p->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	public function sourceDatatableFilesDevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$select = $qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
		// Si le cas client on affiche que ses fichiers
		// $loggedUser=new User();
		if ($loggedUser->getRankuser () == 0) {
			// les fichiers partagé a
			$select
			//->andWhere ( 'f.idfkuser = :idfkuser' )->setParameter ( 'idfkuser', $loggedUser->getIduser () )
			->andWhere ( 'f.ispartageclient IN (:tab)' )->setParameter ( 'tab', array (0,1 ) );
		}
		$select->orderBy ( 'f.id', 'DESC' );
		$files = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $files ) > 0) {
			foreach ( $files as $f ) {
				// $f=new HdFilesQuote();
				$autorisation = true;
				if ($loggedUser->getRankuser () == 11) {
					if ($f->getIdfkuser () > 0) {
						$rankUserFile = null;
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'u.rankuser' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.iduser = :iduser' )->setParameter ( 'iduser', $f->getIdfkuser () );
						$query = $qb->getQuery ();
						$results = $query->getResult ();
						if (count ( $results ) > 0) {
							$user = $results [0];
							$rankUserFile = $user ['rankuser'];
						}
						if (isset ( $rankUserFile )) {
							if (in_array ( $rankUserFile, array (
									0,
									11 
							) )) {
								if ($f->getIdfkuser () != $loggedUser->getIduser ()) {
									$autorisation = false;
								}
							}
						}
					}
				}
				if ($autorisation == true) {
					$tabvalues = array ();
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $f->getId () . '" />';
					if ($loggedUser->getRankuser () == 11 || ($loggedUser->getRankuser () == 0 && $loggedUser->getIduser () != $f->getIdfkuser ())) {
						$checkbox = $f->getId ();
					}
					
					$tabvalues [] = $checkbox;
					// <th>Documents</th>
					//
					$etatActivePartage = '';
					$actionclt = 'Activer le partage client';
					$faclt = "fa-eye";
					if ($f->getIspartageclient () == 1 && $loggedUser->getRankuser () != 0) {
						$etatActivePartage = ' <span class="badge badge-success">Partagé avec le client</span>';
						$actionclt = "Désactiver le partage client";
						$faclt = "fa-eye-slash";
					}
					
					$tabvalues [] = $f->getFilename () . $etatActivePartage;
					// <th>Description</th>
					$tabvalues [] = $f->getFiledesc ();
					// <th>Type</th>
					$tabvalues [] = $f->getFiletype ();
					// <th>Emetteur</th>
					$nameUser = '';
					if ($f->getIdfkuser () > 0) {
						$nameUser = $admin_tools->getNameUser ( $f->getIdfkuser () );
					}
					$tabvalues [] = $nameUser;
					// <th>Date</th>
					$tabvalues [] = ($f->getFiledate () != null) ? $f->getFiledate ()->format ( 'd-m-Y H:i:s' ) : '';
					// <th>Action</th>
					
					// <th>Action</th>
					$path = base64_decode ( $f->getFilepath () );
					
					$fileName = $f->getFilename ();
					$tab = explode ( '.', $fileName );
					$extension = null;
					$btn_show = '';
					if (count ( $tab ) > 0) {
						$extension = $tab [1];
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
					
					$btn_delete = '<button type="button" onclick="DLFILES(' . $f->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					// $btn_edit = '<button type="button" onclick="EDIT_DESC(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
					
					if ($loggedUser->getRankuser () == 11) {
						$btn_delete = '';
					}
					
					if ($loggedUser->getRankuser () == 0 && $loggedUser->getIduser () != $f->getIdfkuser ()) {
						$btn_delete = '';
					}
					
					$btn_partage_clt = '';
					if ($loggedUser->getRankuser () != 0) {
						$btn_partage_clt = ' <button type="button" title="' . $actionclt . '" onclick="PARTAGE_FILE(' . $f->getId () . ',1,1)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $faclt . '"></i> </button><br>';
					}
					
					$btn_download = '<a href="/download_file/' . $f->getId () . '" class="btn btn-xs red"><i class="fa fa-download"></i></a>';
					$tabvalues [] = $btn_delete . $btn_show . $btn_download . $btn_partage_clt;
					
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

	public function sdtClientsFilesDevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
	
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
	
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$select = $qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
		$select->orderBy ( 'f.id', 'DESC' );
		$files = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $files ) > 0) {
			foreach ( $files as $f ) {
				// $f=new HdFilesQuote();
				$autorisation = false;
				
				if ($f->getIdfkuser ()==$loggedUser->getIduser () || $f->getIspartageclient()==1){
					$autorisation = true;
				}
				
				if ($autorisation == true) {
					
					$tabvalues = array ();
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $f->getId () . '" />';
					if ($loggedUser->getRankuser () == 11 || ($loggedUser->getRankuser () == 0 && $loggedUser->getIduser () != $f->getIdfkuser ())) {
						$checkbox = $f->getId ();
					}
						
					$tabvalues [] = $checkbox;
					// <th>Documents</th>
					//
					$etatActivePartage = '';
					$actionclt = 'Activer le partage client';
					$faclt = "fa-eye";
					if ($f->getIspartageclient () == 1 && $loggedUser->getRankuser () != 0) {
						$etatActivePartage = ' <span class="badge badge-success">Partagé avec le client</span>';
						$actionclt = "Désactiver le partage client";
						$faclt = "fa-eye-slash";
					}
						
					$tabvalues [] = $f->getFilename () . $etatActivePartage;
					// <th>Description</th>
					$tabvalues [] = $f->getFiledesc ();
					// <th>Type</th>
					$tabvalues [] = $f->getFiletype ();
					// <th>Emetteur</th>
					$nameUser = '';
					if ($f->getIdfkuser () > 0) {
						$nameUser = $admin_tools->getNameUser ( $f->getIdfkuser () );
					}
					$tabvalues [] = $nameUser;
					// <th>Date</th>
					$tabvalues [] = ($f->getFiledate () != null) ? $f->getFiledate ()->format ( 'd-m-Y H:i:s' ) : '';
					// <th>Action</th>
						
					// <th>Action</th>
					$path = base64_decode ( $f->getFilepath () );
						
					$fileName = $f->getFilename ();
					$tab = explode ( '.', $fileName );
					$extension = null;
					$btn_show = '';
					if (count ( $tab ) > 0) {
						$extension = $tab [1];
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
						
					$btn_delete = '<button type="button" onclick="DLFILES(' . $f->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					// $btn_edit = '<button type="button" onclick="EDIT_DESC(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
						
					if ($loggedUser->getRankuser () == 11) {
						$btn_delete = '';
					}
						
					if ($loggedUser->getRankuser () == 0 && $loggedUser->getIduser () != $f->getIdfkuser ()) {
						$btn_delete = '';
					}
						
					$btn_partage_clt = '';
					if ($loggedUser->getRankuser () != 0) {
						$btn_partage_clt = ' <button type="button" title="' . $actionclt . '" onclick="PARTAGE_FILE(' . $f->getId () . ',1,1)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $faclt . '"></i> </button><br>';
					}
						
					$btn_download = '<a href="/download_file/' . $f->getId () . '" class="btn btn-xs red"><i class="fa fa-download"></i></a>';
					$tabvalues [] = $btn_delete . $btn_show . $btn_download . $btn_partage_clt;
						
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

	public function formnewfileAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idOffre = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idO' );
		$devis = null;
		if ($idDevis > 0) {
			$devis = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
		}
		$viewModel = new ViewModel ( array (
				'devis' => $devis,
				'idOffre' => $idOffre 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function formNewfileProcessingAction() {
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$data_files = $request->getFiles ()->toArray ();
			// var_dump($data_files);
			// die();
			$idDevis = 0;
			if (isset ( $data_posted ["FILE_ID_DEVIS"] )) {
				$idDevis = $data_posted ["FILE_ID_DEVIS"];
			}
			
			$idOffrePrix = 0;
			if (isset ( $data_posted ["FILE_ID_OFFRE"] ) && $data_posted ["FILE_ID_OFFRE"] > 0) {
				$idOffrePrix = $data_posted ["FILE_ID_OFFRE"];
			}
			
			if ($idDevis == 0) {
				$responseJson = array (
						'success' => $success 
				);
				return new JsonModel ( $responseJson );
				exit ();
			}
			
			if (count ( $data_files ) > 0) {
				$file_name = $data_files ['UPLOADED_FILES'] ['name'];
				$config = $this->getServiceLocator ()->get ( 'config' );
				$uploadPath = $config ['module_config'] ['upload_location'];
				
				$dateNow = new \DateTime ();
				$folderYear = $dateNow->format ( 'Y' );
				
				$_destinationPath = 'public/' . $uploadPath . '/devis/' . $folderYear . '/' . $idDevis . '/';
				if (! file_exists ( $_destinationPath )) {
					if (! mkdir ( $_destinationPath, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
					}
				}
				$path_file = $_destinationPath . $file_name;
				
				$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
				
				$newNameFile = 'FILE_' . $idDevis . '_' . $file_name;
				if ($idOffrePrix > 0) {
					$newNameFile = 'FILE_' . $idDevis . '_' . $idOffrePrix . '_' . $file_name;
				}
				
				$pathRootNewNameFile = $_destinationPath . $newNameFile;
				
				if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_file )) {
					if (rename ( $path_file, $pathRootNewNameFile )) {
						
						$authenticationService = new AuthenticationService ();
						$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
						$loggedUser = $authenticationService->getIdentity ();
						// user qui a uploader le fichier
						$idUser = $loggedUser->getIduser ();
						
						$tab = explode ( 'public/', $pathRootNewNameFile );
						$FILE_DESC = ($data_posted ["FILE_DESC"] != null) ? $data_posted ["FILE_DESC"] : '--';
						$data_file = array (
								"ID" => 0,
								"FILE_NAME" => $newNameFile,
								"FILE_DATE" => new \DateTime (),
								"FILE_PATH" => ($tab [1]) ? base64_encode ( $tab [1] ) : null,
								"FILE_TYPE" => $data_posted ["FILE_TYPE"],
								"FILE_DESC" => $data_posted ["FILE_DESC"],
								"FILE_ID_DEVIS" => $data_posted ["FILE_ID_DEVIS"],
								"FILE_ID_OFFRE" => $idOffrePrix,
								"FILE_PARTAGE_CLIENT" => ($loggedUser->getRankuser () == 0) ? 1 : 0,
								"FILE_PARTAGE_FRS" => 0,
								"FILE_ID_USER" => $idUser 
						);
						$tools_id = $admin_tools->manageQuoteFile ( $data_file );
						if ($tools_id > 0) {
							$success = true;
							
							$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
							$quoteNumber = $q->getQuotenumber ();
							
							// ENREGISTRER UN EVENEMENT
							$quoteNumber = $q->getQuotenumber ();
							$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
							
							$typeEvent = 'UPLOAD_FILE_DEVIS';
							$contentEvent = $nameUser . ' a envoyé un nouveau fichier ' . $newNameFile . ' pour le devis n° ' . $quoteNumber;
							$data_event = array (
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime (),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_COMMENT' => '',
									'EVENT_ID_DEVIS' => $idDevis,
									'EVENT_ID_USER' => $loggedUser->getIduser () 
							);
							$tools_id_event = $admin_tools->manageEvents ( $data_event );
							
							// Envoyer un mail si un fournisseur ou client qui a mets le fichier
							if (in_array ( $loggedUser->getRankuser (), array (
									0,
									11 
							) )) {
								
								$configs = $this->getServiceLocator ()->get ( 'config' );
								// Les emails ADMIN
								$admin1_mail = $configs ['mail_config'] ['admin1_mail'];
								$admin2_mail = $configs ['mail_config'] ['admin2_mail'];
								// Les emails DEV
								$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
								$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
								$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
								// Les emails fab,pao,support
								$fab_mail = $configs ['mail_config'] ['fab_mail'];
								$pao_mail = $configs ['mail_config'] ['pao_mail'];
								$support_mail = $configs ['mail_config'] ['support_mail'];
								
								// Infos ste
								$link_myhd = $configs ['module_config'] ['domaine'];
								$company_name = $configs ['site_config'] ['name'];
								$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
								$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
								$company_tel = $configs ['site_config'] ['tel'];
								$company_gerant = $configs ['site_config'] ['gerant'];
								
								// Envoyer un mail de notification HD
								$dNow = new \DateTime ();
								$mail_subject = 'Nouveau fichier pour le devis n° ' . $quoteNumber;
								$newBodyMail = '';
								$datas_template = $admin_tools->getContentTemplateMail ( 'UPLOAD_FILE_DEVIS' );
								if (count ( $datas_template ) > 0) {
									
									$templateHtmlMail = $datas_template ["contentEmail"];
									$from_mail = ($datas_template ["sourceMail"]) ? $datas_template ["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									$template_name = $datas_template ["nameEmail"];
									$keyword = array (
											"{header_mail_img}",
											"{titre}",
											"{quoteTitle}",
											"{quoteNumber}",
											"{customerName}",
											"{nameUser}",
											"{dateUploadFile}",
											"{nameUploadFile}",
											"{descUploadFile}",
											"{quantity}",
											"{prix}",
											
											"{commercial_name}",
											"{company_name}",
											"{company_adress_l_1}",
											"{company_adress_l_2}",
											"{company_tel}" 
									);
									$commercial_name = ($q->getCommercialname () != '') ? $q->getCommercialname () : $company_gerant;
									$customerName = '';
									if ($q->getIdfkclient () > 0) {
										$customerName = $admin_tools->getNameCustomer ( $q->getIdfkclient (), 0 );
									}
									$prix = $q->getPrixpropose ();
									
									$keyreplace = array (
											$datas_template ["urlImage"],
											$mail_subject,
											$q->getQuotetitle (),
											$quoteNumber,
											$customerName,
											$nameUser,
											$dNow->format ( 'd-m-Y' ) . ' à ' . $dNow->format ( 'H:i:s' ),
											$newNameFile,
											$FILE_DESC,
											$q->getQuantity () . ' ex',
											number_format ( $prix, 2 ),
											
											$commercial_name,
											$company_name,
											$company_adress_l_1,
											$company_adress_l_2,
											$company_tel 
									);
									$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
									
									if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
										
										$data = array (
												'body_mail' => $newBodyMail,
												'title_mail' => $mail_subject 
										);
										$template = 'template_mail';
										// l'email d'envoi de fichier devis doit partir aussi à fab@havetdigital.fr ['mail_config']['fab_mail']
										$mail_to_array = array (
												$fab_mail 
										);
										
										$mail_bcc_array = array (
												$dev1_mail,
												$dev2_mail,
												$dev3_mail 
										);
										
										/**
										 * RECUPERER LA CONFIGURATION TEMPLATE
										 */
										$idTemplateMail = $datas_template ["id"];
										$TAB_CONFIGS_TEMPLATE = $admin_tools->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS ( $idTemplateMail );
										// concernant HD
										if (count ( $TAB_CONFIGS_TEMPLATE ["CONFIG_HD"] ) > 0) {
											foreach ( $TAB_CONFIGS_TEMPLATE ["CONFIG_HD"] as $typeContact ) {
												if (! in_array ( $typeContact, array (
														'CHARGE AFFAIRE',
														'DEVISEUR' 
												) )) {
													$mail_bcc_array [] = $admin_tools->getAdresseMailTypeContactHD ( $typeContact );
												} else {
													// Cas deviseur
													if ($typeContact == 'DEVISEUR') {
														if ($q->getIdfkuser () > 0) {
															$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $q->getIdfkuser () );
															if ($user->getEmailuser () != '') {
																$mail_bcc_array [] = $user->getEmailuser ();
															}
														}
													}
													// Cas chargé d'affaire
													if ($typeContact == 'CHARGE AFFAIRE') {
														if ($q->getCommercialcode () > 0) {
															$representative = $admin_tools->getRepresentative ( $q->getCommercialcode () );
															if ($representative->getRepresentativemail () != '') {
																$mail_bcc_array [] = $representative->getRepresentativemail ();
															}
														}
													}
												}
											}
										}
										
										$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
										
										// STOCKER LE MAIL HD_HISTORY_MAIL
										$content_mail = $contentEvent;
										$data_history_mail = array (
												'from_mail' => $from_mail,
												'type_mail' => $typeEvent,
												'Content_mail' => $content_mail,
												'IdJob' => null,
												'IdBat' => null,
												'IdDevis' => $idDevis,
												'Subject_mail' => $mail_subject,
												'SendDate' => new \DateTime (),
												'SendState' => ($success) ? 1 : 0,
												'BccMail' => implode ( ",", $mail_bcc_array ),
												'RecipientMail' => implode ( ",", $mail_to_array ),
												'TemplateName' => $template_name 
										);
										$tool_h_mail = $admin_tools->manageMailhisrorique ( $data_history_mail );
									}
								}
							}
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

	public function deleteFilesDevisAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$fichier = $this->getEntityManager ()->find ( 'Admin\Entity\HdFilesQuote', $id );
					
					$idDevis = $fichier->getIdfkquote ();
					
					// $fichier=new HdFilesQuote();
					$chemin_vers_fichier = 'public/' . base64_decode ( $fichier->getFilepath () );
					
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
					
					if ($idDevis) {
						// new HdQuote();
						$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
						$quoteNumber = $q->getQuotenumber ();
						$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
						$typeEvent = 'SUPPRESSION_FICHIER_DEVIS';
						$contentEvent = 'Un fichier n° ' . $id . ' supprimé par ' . $nameUser . '. Devis n° ' . $quoteNumber;
						$data_event = array (
								'ID' => 0,
								'EVENT_TYPE' => $typeEvent,
								'EVENT_DATE' => new \DateTime (),
								'EVENT_CONTENT' => $contentEvent,
								'EVENT_COMMENT' => null,
								'EVENT_TXT_CODE_REFUS' => null,
								'EVENT_ID_DEVIS' => $idDevis,
								'EVENT_ID_USER' => $loggedUser->getIduser () 
						);
						$tools_id_event = $admin_tools->manageEvents ( $data_event );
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

	public function manageActionsDevisAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$message = 'Erreur';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			// COMMENTAIRE REFUS OU ACCEPTATION DEVIS
			$COMMENT_ACTION = (isset($data_posted ["COMMENT_ACTION"]) && !empty($data_posted ["COMMENT_ACTION"])) ? $data_posted ["COMMENT_ACTION"] : '';
			$TYPE_REFUS = (isset($data_posted ["TYPE_REFUS"]) && !empty($data_posted ["TYPE_REFUS"])) ? $data_posted ["TYPE_REFUS"] : '';
			
			if (isset($data_posted ['selection']) && !empty($data_posted ['selection'])) {
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$data_devis = array (
							"ID" => $id,
							"DEVIS_TXT_CODE_REFUS" => $TYPE_REFUS,
							"DEVIS_TXT_COMMENT_ACTIONS" => $COMMENT_ACTION
						);
						$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
						$success = $admin_tools->manageActionDevisTools ( $id, 'REFUS', 0, 0 );
					}
				}
				$responseJson = array (
					'success' => $success,
				);
				return new JsonModel ( $responseJson );
			}

			$TYPE_ACTION = ($data_posted ["TYPE_ACTION"]) ? $data_posted ["TYPE_ACTION"] : null;
			$ID_DEVIS = ($data_posted ["ID_DEVIS"]) ? $data_posted ["ID_DEVIS"] : 0;
			$PARAM = ($data_posted ["PARAM"]) ? $data_posted ["PARAM"] : 0;
			
			$ID_SELECTED_QTE_VAR=($data_posted ["ID_SELECTED_QTE_VAR"]>0) ? $data_posted ["ID_SELECTED_QTE_VAR"] : 0;
			error_log('ID SELECTED QTE :'.$ID_SELECTED_QTE_VAR);
			$RENVOI_AU_CONTACT = ($data_posted ["RENVOI_AU_CONTACT"]) ? $data_posted ["RENVOI_AU_CONTACT"] : 0;
			
			if ($TYPE_ACTION != null && $ID_DEVIS > 0) {
				// On met a jour le champs txtCmtActionsRefusOrAcceptation du devis (ACTION REFUS OU ACCEPTATION DEVIS)
				// if (isset($COMMENT_ACTION) && !empty($COMMENT_ACTION)) {
				$data_devis = array (
					"ID" => $ID_DEVIS,
					"DEVIS_TXT_CODE_REFUS" => $TYPE_REFUS,
					"DEVIS_TXT_COMMENT_ACTIONS" => $COMMENT_ACTION 
				);
				$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
				// }
				$success = $admin_tools->manageActionDevisTools ( $ID_DEVIS, $TYPE_ACTION, $PARAM, $RENVOI_AU_CONTACT,$ID_SELECTED_QTE_VAR );
				//var_dump($success); exit;
				if ($success === 'INVALID_ADRESS_MAIL') {
					$success = false;
					$message = 'L\'adresse mail du contact est invalide. Merci bien de la vérifier !';
				} elseif ($success === 'INVALID_PRICE' && $TYPE_ACTION === "VALIDATION") {
					$message = 'Merci bien de vérifier le prix du devis !';
				}
			}
		}
		$responseJson = array (
			'success' => $success,
			'message' => $message ,
			"data_posted" => $data_posted,
			'sus' => $success 
		);
		return new JsonModel ( $responseJson );
	}

	public function getcommentsdiscussionAction() {
		$idOffrePrix = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdFluxDiscussionDevis', 'c' )->where ( 'c.idfkoffreprix = :idfkoffreprix' )->setParameter ( 'idfkoffreprix', $idOffrePrix )->orderBy ( 'c.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$comments = array ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				// $c=new HdFluxDiscussionDevis();
				$pathImgAvatar = '';
				if ($c->getIdfkuser () > 0) {
					$user = $this->getEntityManager ()->find ( 'Admin\Entity\User', $c->getIdfkuser () );
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'u.useravatarpath' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.iduser = :iduser' )->setParameter ( 'iduser', $c->getIdfkuser () );
					$result = $qb->getQuery ()->getResult ();
					$pathImgAvatar = (isset ( $result [0] ["useravatarpath"] )) ? $result [0] ["useravatarpath"] : '';
				}
				// Infos user
				$nameUser = $admin_tools->getNameUser ( $c->getIdfkuser () );
				$comments [] = array (
						'ID' => $c->getId (),
						'DATE' => $c->getDatemsg ()->format ( 'd-m-Y H:i:s' ),
						'CONTENT' => $c->getContentmsg (),
						'IDUSER' => $c->getIdfkuser (),
						'AVATAR_USER' => $pathImgAvatar,
						'NAMEUSER' => $nameUser 
				);
			}
		}
		
		$viewModel = new ViewModel ( array (
				'comments' => $comments,
				'loggedUser' => $loggedUser 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function getformnewmsgAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$idOffrePrix = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idO' );
		$idRfq = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idR' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idD' );
		
		$viewModel = new ViewModel ( array (
				'idOffrePrix' => $idOffrePrix,
				'idRfq' => $idRfq,
				'idDevis' => $idDevis,
				'loggedUser' => $loggedUser 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function addNewCommentProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
			
			$COMMENT_DATE=new \DateTime ();
			$idOffrePrix=$data_posted ["HIDDEN_ID_OFFREPRIX"];
			$idRfq=$data_posted ["HIDDEN_ID_RFQ"];
			$idDevis=$data_posted ["HIDDEN_ID_DEVIS"];
			$contentComment=$data_posted ["COMMENT"];
			
			
			$data_comment = array (
					"ID" => 0,
					"COMMENT_DATE" => $COMMENT_DATE,
					"COMMENT_CONTENT" => $contentComment,
					"ID_USER" => $loggedUser->getIduser (),
					"ID_OFFRE_PRIX" => $idOffrePrix,
					"ID_RFQ" => $idRfq,
					"ID_DEVIS" => $idDevis 
			);
			$tools_id = $admin_tools->manageFluxDiscussionDevis ( $data_comment );
			
			if ($tools_id > 0) {
				//envoyer un mail de notification
				
				$newBodyMail = '';
				$datas_template = $admin_tools->getContentTemplateMail ( 'NOTIFS_COMMENTS_OFFRES_PRIX' );
				if (count ( $datas_template ) > 0) {
						
					$configs = $this->getServiceLocator ()->get ( 'config' );
					// Les emails DEV
					$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
					$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
					$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
						
					$fab_mail = $configs ['mail_config'] ['fab_mail'];
					$admin_mail=$configs ['mail_config'] ['admin1_mail'];
						
					// Infos ste
					$link_myhd = $configs ['module_config'] ['domaine'];
					$company_name = $configs ['site_config'] ['name'];
					$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
					$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
					$company_tel = $configs ['site_config'] ['tel'];
					$company_gerant = $configs ['site_config'] ['gerant'];
						
					$from_mail = $datas_template ["sourceMail"];
					$templateHtmlMail = $datas_template ["contentEmail"];
					$keyword = array (
							"{header_mail_img}",
							"{titre}",
							'{user}',
							"{dateComment}",
							'{numDevis}',
							'{idRfq}',
							'{idOffre}',
							'{contentComment}',
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}"
					);
					//$d=new HdQuote();
					$mail_subject=$datas_template ["subjectEmail"];
					$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
					$keyreplace = array (
							$datas_template ["urlImage"],
							$mail_subject,
							$loggedUser->getFirstnameuser (),
							$COMMENT_DATE->format('d-m-Y').' à '.$COMMENT_DATE->format('H:i:s'),
							$d->getQuotenumber(),
							$idRfq,
							$idOffrePrix,
							$contentComment,
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel
					);
					$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
					if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
						$data = array (
								'body_mail' => $newBodyMail,
								'title_mail' => $mail_subject
						);
						$template = 'template_mail';
							
						
						if ($loggedUser->getRankuser ()!=11){
							
							$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
							$idSupplier=$rfq->getIdfksupplier()->getId();
							if ($idSupplier>0){
								$idTemplateMail = $datas_template ["id"];
								$mail_to_array=$admin_tools->getEmailFournisseursByConfigsTemplate($idSupplier,$idTemplateMail);
								//error_log(print_r($mail_to_array,true));
							}
						}else {
							$mail_to_array [] = $fab_mail;
						}

						$mail_bcc_array [] = $dev1_mail;

							
						$mail_to_array = array_unique ( $mail_to_array );
						$mail_bcc_array = array_unique ( $mail_bcc_array );
						if (count($mail_to_array)>0){
							$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
						}
					}
						
				}
				
				
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	// getInfosAdressesCustomer
	public function getInfosAdressesCustomerAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$adresse = '';
		$cp = '';
		$city = '';
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.adresse',
					'c.city',
					'c.zipcode',
					'c.country',
					'c.adresseFacturation',
					'c.cityFacturation',
					'c.zipcodeFacturation',
					'c.countryFacturation' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$c = $rs [0];
				$adresse = (isset ( $c ['adresse'] )) ? $c ['adresse'] : '';
				$cp = (isset ( $c ['zipcode'] )) ? $c ['zipcode'] : '';
				$city = (isset ( $c ['city'] )) ? $c ['city'] : '';
				$country = (isset ( $c ['country'] )) ? $c ['country'] : '';
				
				// Facturation
				$adresse_facturation = (isset ( $c ['adresseFacturation'] )) ? $c ['adresseFacturation'] : '';
				$cp_facturation = (isset ( $c ['zipcodeFacturation'] )) ? $c ['zipcodeFacturation'] : '';
				$city_facturation = (isset ( $c ['cityFacturation'] )) ? $c ['cityFacturation'] : '';
				$country_facturation = (isset ( $c ['countryFacturation'] )) ? $c ['countryFacturation'] : '';
			}
		}
		return new JsonModel ( array (
				'adresse' => $adresse,
				'cp' => $cp,
				'city' => $city,
				'country' => $country,
				'adresse_facturation' => $adresse_facturation,
				'cp_facturation' => $cp_facturation,
				'city_facturation' => $city_facturation,
				'country_facturation' => $country_facturation 
		) );
		exit ();
	}
	public function listdevisclientAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		return new ViewModel ( array (
				'loggedUser' => $loggedUser 
		) );
	}

	public function sourceDatatableClientDevisAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$tabjson = array ();
		
		$arrayStatusDevis = array (
				$admin_tools::DEVIS_TRANSMIS,
				$admin_tools::DEVIS_REFUSE,
				$admin_tools::DEVIS_ACCEPTE 
		);
		
		if ($idCustomer > 0) {
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer )->andWhere ( 'q.quotestatus IN (:arrayStatusDevis)' )->setParameter ( 'arrayStatusDevis', $arrayStatusDevis )->orderBy ( 'q.datecreationquote', 'DESC' );
			
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
					
					$value = $data_posted ['search_value'];
					$ids = $admin_tools->getIdsQuoteByValue ( $value, 0, $idCustomer, 'CLIENT' );
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.id IN (:ids_quots)' )->setParameter ( 'ids_quots', $ids )->andWhere ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idCustomer )->andWhere ( 'q.quotestatus IN (:arrayStatusDevis)' )->setParameter ( 'arrayStatusDevis', $arrayStatusDevis )->orderBy ( 'q.datecreationquote', 'DESC' );
				}
			}
			
			$devis = $qb->getQuery ()->getResult ();
			
			$tabjson = array ();
			if (count ( $devis ) > 0) {
				foreach ( $devis as $q ) {
					$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
					
					$tabvalues = array ();
					$btn_pdf = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '/1" data-toggle="tooltip" title="Télecharger PDF du devis" class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';
					$tabvalues [] = $btn_pdf;
					// <th>Date création</th>
					$tabvalues [] = ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
					// <th>N° devis</th>
					$tabvalues [] = '<span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '</span>';
					// <th>Titre</th>
					$titre = $q->getQuotetitle ();
					if (strlen ( $q->getQuotetitle () ) > 30) {
						// $titre = substr ( $q->getQuotetitle (), 0, 30 ) . ' ...';
						$titre = mb_substr ( $q->getQuotetitle (), 0, 30, "utf-8" ) . ' ...';
					}
					
					$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
					$tabvalues [] = $spanTitre;
					// <th>Quantité</th>
					$qte = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qte = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qte = $q->getQuantity ();
					}
					
					$spanQtesVars='<ul class="list-group">';
					$spanQtesVars.='<li class="list-group-item list-group-item-info">Prix pour '.$qte.' ex : '.$q->getPrixpropose ().' &euro;</li>';
					//new HdQtesVars();
					$qtesVars='';
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array('h.qte','h.pv','h.etatacceptclient') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
					->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $q->getId () )->orderBy ( 'h.qte', 'ASC' );
					$rqtesVars = $qb->getQuery ()->getResult ();
					if (count($rqtesVars)>0){
						$spanQtesVars='<ul class="list-group">';
						foreach ($rqtesVars as $qv){
							//$qteVar=new HdQtesVars();
							$classAcceptation=$spanAccepte='';
							if ($qv['etatacceptclient']==1 && $q->getQuotestatus ()==$admin_tools::DEVIS_ACCEPTE){
								$classAcceptation='list-group-item-success';
								$spanAccepte='<span class="badge badge-success">Accepté</span>';
							}
							
							$spanQtesVars.='<li class="list-group-item '.$classAcceptation.'">Prix pour '.$qv['qte'].' ex : '.$qv['pv'].' &euro; '.$spanAccepte.'</li>';
						}
					}
					$spanQtesVars.='</ul>';
					$tabvalues [] =$spanQtesVars;
					
					//$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $qte . '</span>';
					// <th>Fournisseur</th>
					// $tabvalues [] = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '--';
					// <th>Prix proposé (&euro;)</th>
					//$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () . '</span>';
					// <th>Délai</th>
					$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getDelai () . '</span>';
					// <th>Etat</th>
					$tabvalues [] = '<span class="label label-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span>';
					// <th>Action</th>
					$btn_print = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '/1" data-toggle="tooltip" title="Imprimer le devis" class="btn btn-xs green"><i class="fa fa-print"></i></a>';
					$btn_details = '<a target="_blank" href="/details_devis/' . $q->getId () . '" data-toggle="tooltip" title="Afficher les détails du devis" class="btn btn-xs blue"><i class="fa fa-search"></i></a>';
					
					$typeActionRefus = "'REFUS'";
					$typeActionValider = "'ACCEPTATION'";
					$btn_refuser = '';
					$btn_valider = '';
					if (in_array ( $q->getQuotestatus (), array (
							$admin_tools::DEVIS_TRANSMIS 
					) )) {
						$btn_refuser = '<button type="button" onclick="START_ACTIONS_DEVIS(' . $typeActionRefus.','.$q->getId () . ')" data-toggle="tooltip" title="Refuser le devis" class="btn btn-xs red"><i class="fa fa-times"></i></button>';
					}
					if (in_array ( $q->getQuotestatus (), array (
							$admin_tools::DEVIS_TRANSMIS,
							$admin_tools::DEVIS_REFUSE 
					) )) {
						$btn_valider = '<button type="button" onclick="START_ACTIONS_DEVIS(' . $typeActionValider.',' .$q->getId () . ')" data-toggle="tooltip" title="Valider le devis" class="btn btn-xs green"><i class="fa fa-check"></i></button>';
					}
					
					$tabvalues [] = $btn_valider . $btn_refuser . $btn_details . $btn_print;
					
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

	public function manageActionsFromMailDevisAction() {
		$tokenUser = $this->getEvent ()->getRouteMatch ()->getParam ( 'token' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$typeAction = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		
		$redirect = "login";
		/**
		 * MAIL DEVIS CLIENT
		 * Accèder à votre devis ==> $typeAction=='1'
		 * Confirmer et valider mon devis ==> $typeAction=='2'
		 */
		$admin_tools = $this->AdminTools ();
		if ($tokenUser != null) {
			$success = $admin_tools->autoLoginTools ( $tokenUser );
			
			if ($success) {
				$authenticationService = new AuthenticationService ();
				$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
				$loggedUser = $authenticationService->getIdentity ();
				$rankUser = $loggedUser->getRankuser ();
				if ($typeAction == 11) {
				    return $this->redirect ()->toRoute ( 'get_task_form', array (
				        'controller' => 'Task',
				        'action' => 'getTaskForm',
				        'id' => $idDevis,
				        'type'=>'suiviSEO',
				        'info'=>'1'
				    ) );
				}elseif ($typeAction == 12) {
				    return $this->redirect ()->toRoute ( 'get_task_form', array (
				        'controller' => 'Devis',
				        'action' => 'showdetailsdevis',
				        'id' => $idDevis,
				        'type'=>'suiviSEO',
				        'info'=>'2'
				    ) );
				}elseif ($typeAction == 13) {
				    return $this->redirect ()->toRoute ( 'get_task_form', array (
				        'controller' => 'Devis',
				        'action' => 'showdetailsdevis',
				        'id' => $idDevis,
				        'type'=>'suiviSEO',
				        'info'=>'3'
				    ) );
				}
				if ($rankUser == 0 && $idDevis > 0) {
					if ($typeAction == 1) {
						return $this->redirect ()->toRoute ( 'details_devis', array (
								'controller' => 'Devis',
								'action' => 'showdetailsdevis',
								'id' => $idDevis 
						) );
					} elseif ($typeAction == 2) {
						$s = $admin_tools->manageActionDevisTools ( $idDevis, 'ACCEPTATION' );
						if ($s) {
							return $this->redirect ()->toRoute ( 'details_devis', array (
									'controller' => 'Devis',
									'action' => 'showdetailsdevis',
									'id' => $idDevis 
							) );
						}
					}
					// FOURNISSEUR
				} elseif ($rankUser == 11 && $idDevis > 0) {
					if ($typeAction == 3) {
						return $this->redirect ()->toRoute ( 'fdevis', array (
								'controller' => 'Devis',
								'action' => 'listdevisfournisseur' 
						) );
						// 'id' => $idDevis
					}
				}
			}
		}
		return $this->redirect ()->toRoute ( $redirect );
		exit ();
	}

	public function showdetailsdevis2Action() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$admin_tools = $this->AdminTools ();
		$dNow = new \DateTime ();
		
		$d = null;
		$p = null;
		$elements = array ();
		$TAB_PAPERS = array ();
		$supplier = null;
		$class_etat_devis = 'default';
		$adrFacturation = '';
		
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			if ($d->getIdfkfamilyproduct () > 0) {
				$p = $this->getEntityManager ()->find ( 'Admin\Entity\Productfamily', $d->getIdfkfamilyproduct () );
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment ()) {
				$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode ( $d->getConditionpaiment () );
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			
			if (count ( $elements ) > 0) {
				foreach ( $elements as $e ) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport () == "AUTRE") {
						$TAB_PAPERS [$e->getId ()] = $e->getTxtautresupport ();
					} elseif ($e->getTxtsupport () > 0 && $e->getTxtgrammage ()) {
						$TAB_PAPERS [$e->getId ()] = $admin_tools->getPaperById ( $e->getTxtsupport (), $e->getTxtgrammage () );
					}
				}
			}
			
			// Infos client
			$nameCustomer = '';
			if ($d->getIdfkclient ()) {
				$nameCustomer = $admin_tools->getNameCustomer ( $d->getIdfkclient () );
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact ()) {
				$contact = $admin_tools->getContact ( $d->getIdfkcontact () );
			}
			// PREPRESS
			$optionPaoPrepress = array (
					'FPF' => 'Fichier PDF fourni',
					'FC' => 'Fichier PDF à composer',
					'FR' => 'Fichier réimpression sans changement',
					'RM' => 'Fichier réimpression avec modification' 
			);
			if ($d->getIdfksupplier () != null) {
				$supplier = $d->getIdfksupplier ();
			}
			$class_etat_devis = $admin_tools->getClassEtatDevis ( $d->getQuotestatus () );
			// Adresse de facturation
			$adrFacturation = $d->getAdressfacturationone () . ' ' . $d->getAdressfacturationtwo () . ' ' . $d->getZipcodefacturation () . ' ' . $d->getCityfacturation ();
		}
		
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'labelConditionsPaiement' => $labelConditionsPaiement,
				'p' => $p,
				'elements' => $elements,
				'TAB_PAPERS' => $TAB_PAPERS,
				'nameCustomer' => $nameCustomer,
				'contact' => $contact,
				'dNow' => $dNow,
				'optionPaoPrepress' => $optionPaoPrepress,
				'class_etat_devis' => $class_etat_devis,
				'supplier' => $supplier,
				'adrFacturation' => $adrFacturation 
		) );
		// $viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function showdetailsdevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$admin_tools = $this->AdminTools ();
		$dNow = new \DateTime ();
		
		$d = null;
		$p = null;
		$elements = array ();
		$TAB_PAPERS = array ();
		$supplier = null;
		$rsVariantes=null;
		$class_etat_devis = 'default';
		$adrFacturation = $txtEmballage = $txtEmballageV2 = '';
		
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			if ($d->getIdfkfamilyproduct () > 0) {
				$p = $this->getEntityManager ()->find ( 'Admin\Entity\Productfamily', $d->getIdfkfamilyproduct () );
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment ()) {
				$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode ( $d->getConditionpaiment () );
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			$elements = $qb->getQuery ()->getResult ();
			
			if (count ( $elements ) > 0) {
				foreach ( $elements as $e ) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport () == "AUTRE") {
						$TAB_PAPERS [$e->getId ()] = $e->getTxtautresupport ();
					} elseif ($e->getTxtsupport () > 0 && $e->getTxtgrammage ()) {
						$TAB_PAPERS [$e->getId ()] = $admin_tools->getPaperById ( $e->getTxtsupport (), $e->getTxtgrammage () );
					}
				}
			}
			
			// Infos client
			$nameCustomer = '';
			if ($d->getIdfkclient ()) {
				$nameCustomer = $admin_tools->getNameCustomer ( $d->getIdfkclient () );
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact ()) {
				$contact = $admin_tools->getContact ( $d->getIdfkcontact () );
			}
			// PREPRESS
			$optionPaoPrepress = array (
					'FPF' => 'Fichier PDF fourni',
					'FC' => 'Fichier PDF à composer',
					'FR' => 'Fichier réimpression sans changement',
					'RM' => 'Fichier réimpression avec modification' 
			);
			if ($d->getIdfksupplier () != null) {
				$supplier = $d->getIdfksupplier ();
			}
			$class_etat_devis = $admin_tools->getClassEtatDevis ( $d->getQuotestatus () );
			// Adresse de facturation
			$adrFacturation = $d->getAdressfacturationone () . ' ' . $d->getAdressfacturationtwo () . ' ' . $d->getZipcodefacturation () . ' ' . $d->getCityfacturation ();
			
			if ($d->getTypeemballage () != null) {
				$TAB_TXT_PACKING = $admin_tools->formatagePackingsQuoteForPdf ( $d->getId (), $d->getTypeemballage () );
				if ($d->getTypeemballage () == 1) {
					$txtEmballageV2 = 'au mieux : ';
				}
				if (count ( $TAB_TXT_PACKING ) > 0) {
					$nbTotal = count ( $TAB_TXT_PACKING );
					foreach ( $TAB_TXT_PACKING as $k => $txt ) {
						$virgule = ($k == $nbTotal - 1) ? '' : ', ';
						$txtEmballageV2 .= $txt . $virgule;
					}
				}
			}
			$txtEmballage = $txtEmballageV2 . $d->getTxtemballage ();
			//Les variantes
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdQtesVars', 'h' )
			->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
			$rsVariantes = $qb->getQuery ()->getResult ();
			
		}
		
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'labelConditionsPaiement' => $labelConditionsPaiement,
				'p' => $p,
				'elements' => $elements,
				'TAB_PAPERS' => $TAB_PAPERS,
				'nameCustomer' => $nameCustomer,
				'contact' => $contact,
				'dNow' => $dNow,
				'optionPaoPrepress' => $optionPaoPrepress,
				'class_etat_devis' => $class_etat_devis,
				'supplier' => $supplier,
				'adrFacturation' => $adrFacturation,
				'txtEmballage' => $txtEmballage,
				'rsVariantes' => $rsVariantes
		) );
		// $viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sourceDatatableHistoryMailsAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		
		$tabjson = array ();
		if ($idDevis > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdHistoryMail', 'h' )->where ( 'h.idDevis = :idDevis' )->setParameter ( 'idDevis', $idDevis )->orderBy ( 'h.id', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $h ) {
					// $h=new HdHistoryMail();
					$tabvalues = array ();
					// <th>Type de mail</th>
					$tabvalues [] = $h->getTypeMail ();
					// <th>Date</th>
					$tabvalues [] = (null != $h->getSendDate ()) ? $h->getSendDate ()->format ( 'd-m-Y H:i:s' ) : '';
					// <th>Etat</th>
					$etat = 'Non envoyé';
					$class = 'danger';
					if ($h->getSendState () == 1) {
						$etat = 'Envoyé';
						$class = 'success';
					}
					$tabvalues [] = '<span class="badge badge-' . $class . '">' . $etat . '</span>';
					// <th>Expéditeur</th>
					$tabvalues [] = $h->getFromMail ();
					// <th>Destinataire</th>
					$tabvalues [] = $h->getRecipientMail ();
					// <th>Sujet</th>
					$tabvalues [] = $h->getSubject ();
					// <th>Contenu</th>
					$tabvalues [] = $h->getContent ();
					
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

	public function sourceDatatableEventsAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'h' )->from ( 'Admin\Entity\HdEvents', 'h' )->where ( 'h.iddevis = :idDevis' )->setParameter ( 'idDevis', $idDevis )->orderBy ( 'h.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $h ) {
				// $h=new HdEvents();
				$tabvalues = array ();
				// <th>Type d'événement</th>
				$tabvalues [] = $h->getTypeevent ();
				// <th>Date d'événement</th>
				$tabvalues [] = (null != $h->getDateevent ()) ? $h->getDateevent ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Contenu</th>
				// Niveau de refus getTypeRefusQuoteByCode($code)
				$spantxtNiveauRefus = '';
				if ($h->getTxtcoderefus () != '') {
					if (in_array ( $h->getTypeevent (), array (
							'REFUS_DEVIS',
							'REFUS_OFFRE_PRIX' 
					) )) {
						$txt = $admin_tools->getTypeRefusQuoteByCode ( $h->getTxtcoderefus () );
						$label = 'Raison de refus : ' . $txt;
						$classBadge = 'danger';
						$spantxtNiveauRefus = '<p style="margin-bottom:0px;"><span class="badge badge-' . $classBadge . '">' . $label . '</span></p>';
					}
				}
				
				$comment = '';
				if ($h->getComment () != '') {
					$label = 'Commentaire :';
					$classBadge = 'success';
					if (in_array ( $h->getTypeevent (), array (
							'REFUS_DEVIS',
							'REFUS_OFFRE_PRIX' 
					) )) {
						$label = 'Commentaire : ';
						$classBadge = 'danger';
					}
					$comment = '<p style="margin-bottom:0px;"><span class="badge badge-' . $classBadge . '">' . $label . $h->getComment () . '</span></p>';
				}
				
				$tabvalues [] = $h->getContentevent () . $spantxtNiveauRefus . $comment;
				// <th>Utilisateur</th>
				$tabvalues [] = $admin_tools->getNameUser ( $h->getIduser () );
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function getCustomerMarginCodeAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$commercialName = $commercialCode = '';
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.customermargincode',
					'c.representative' 
			) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$c = $rs [0];
				
				$representative = $c ['representative'];
				if ($representative > 0) {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					// new Representative();
					$qb->select ( array (
							'r.representativecode',
							'r.representativename' 
					) )->from ( 'Admin\Entity\Representative', 'r' )->where ( 'r.representativecode = :representativecode' )->setParameter ( 'representativecode', $representative );
					$rs_r = $qb->getQuery ()->getResult ();
					if (count ( $rs_r ) > 0) {
						$r = $rs_r [0];
						$commercialName = $r ['representativename'];
						$commercialCode = $r ['representativecode'];
					}
				}
			}
		}
		return new JsonModel ( array (
			'commercialName' => $commercialName,
			'commercialCode' => $commercialCode 
		) );
		exit ();
	}
	public function getInfosAdressesContactAction() {
		$idContact = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$adresse = '';
		$cp = '';
		$city = '';
		if ($idContact > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'c.adress',
					'c.zipcode',
					'c.city' 
			) )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idcontact = :idcontact' )->setParameter ( 'idcontact', $idContact );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$c = $rs [0];
				$adresse = (isset ( $c ['adress'] )) ? $c ['adress'] : '';
				$cp = (isset ( $c ['zipcode'] )) ? $c ['zipcode'] : '';
				$city = (isset ( $c ['city'] )) ? $c ['city'] : '';
			}
		}
		return new JsonModel ( array (
				'adresse' => $adresse,
				'cp' => $cp,
				'city' => $city 
		) );
		exit ();
	}
	public function sourceDtDevisOrderedAction() {
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->groupBy ( 'q.idfkclient' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				// RECHERCHE PAR CLIENT
				$ids_customers = array ();
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.quotenumber LIKE :quotenumber' )->setParameter ( 'quotenumber', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'q.quotetitle LIKE :quotetitle' )->setParameter ( 'quotetitle', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'q.quantity LIKE :quantity' )->setParameter ( 'quantity', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'q.idfkclient IN (:ids_customers)' )->setParameter ( 'ids_customers', $ids_customers );
			}
			if (isset ( $data_posted ['ID_CLIENT'] ) && ! empty ( $data_posted ['ID_CLIENT'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient IN (:ids_customers)' )->setParameter ( 'ids_customers', array (
						$data_posted ['ID_CLIENT'] 
				) );
			}
		}
		$select->groupBy ( 'q.idfkclient' )->orderBy ( 'q.id', 'DESC' );
		$devis = $qb->getQuery ()->getResult ();
		
		$tabjson = array ();
		if (count ( $devis ) > 0) {
			foreach ( $devis as $q ) {
				// $q=new HdQuote();
				$tabvalues = array ();
				// <th width="10"></th>
				$tabvalues [] = '<span class="row-details row-details-close" dataid="' . $q->getIdfkclient () . '" id="' . $q->getIdfkclient () . '"></span>';
				// <th>ID</th>
				$tabvalues [] = $q->getIdfkclient ();
				// <th>Client</th>
				$tabvalues [] = $admin_tools->getNameCustomer ( $q->getIdfkclient () );
				// <th>Nombre devis</th>
				$stats = $admin_tools->getStatsDevisByIdClient ( $q->getIdfkclient () );
				$tabvalues [] = '<span class="label label-primary">' . $stats ['NB_DEVIS'] . '</span>';
				// <th>Total prix proposé (&euro;)</th>
				$tabvalues [] = '<span class="label label-warning">' . $stats ['TOTAL_PRIX_PROPOSE'] . ' €</span>';
				// <th>Total prix PAO (&euro;)</th>
				$tabvalues [] = '<span class="label label-warning">' . $stats ['TOTAL_PRIX_PAO'] . ' €</span>';
				// <th>Total prix frs (&euro;)</th>
				$tabvalues [] = '<span class="label label-danger">' . $stats ['TOTAL_PRIX_FRS'] . ' €</span>';
				// <th>Total prix validé (&euro;)</th>
				$tabvalues [] = '<span class="label label-success">' . $stats ['TOTAL_PRIX_VALIDE'] . ' €</span>';
				// <th></th>
				
				$spanNbDevisE = '<span class="badge badge-' . $admin_tools->getClassEtatDevis ( 'Enregistré' ) . '">' . $stats ['NB_DEVIS_E'] . '</span>';
				$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis ( 'Transmis' ) . '">' . $stats ['NB_DEVIS_V'] . '</span>';
				$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis ( 'Refusé' ) . '">' . $stats ['NB_DEVIS_R'] . '</span>';
				$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis ( 'Accepté' ) . '">' . $stats ['NB_DEVIS_A'] . '</span>';
				
				$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
						<tbody>
							<tr><td>Enregistré</td><td>Validé</td><td>Refusé</td><td>Accepté</td></tr>
							<tr><td>' . $spanNbDevisE . '</td><td>' . $spanNbDevisV . '</td><td>' . $spanNbDevisR . '</td><td>' . $spanNbDevisA . '</td></tr>
						</tbody>
						</table>';
				$tabvalues [] = $spanInfos;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function listdevisAction() {
		$idClient = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ( array (
				'idClient' => $idClient 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sourceDtDevisClientsAction() {
		$idClient = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idD' );
		$admin_tools = $this->AdminTools ();
		
		$dNow = new \DateTime ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		
		$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idClient );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// FILTRE PAR STATUS
			if (isset ( $data_posted ['STATUS_DEVIS'] ) && ! empty ( $data_posted ['STATUS_DEVIS'] )) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idClient )->andWhere ( 'q.quotestatus = :quotestatus' )->setParameter ( 'quotestatus', $data_posted ['STATUS_DEVIS'] );
			}
		}
		
		if ($idDevis > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$select = $qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.id = :id' )->setParameter ( 'id', $idDevis )->andWhere ( 'q.idfkclient = :idfkclient' )->setParameter ( 'idfkclient', $idClient );
		}
		
		$select->orderBy ( 'q.id', 'DESC' );
		$devis = $qb->getQuery ()->getResult ();
		
		// var_dump(count ( $devis ));
		
		$tabjson = array ();
		if (count ( $devis ) > 0) {
			foreach ( $devis as $q ) {
				// $q=new HdQuote();
				$spanExpiration = '';
				if ($q->getDateexpiration () != null && in_array ( $q->getQuotestatus (), [ 
						$admin_tools::DEVIS_TRANSMIS,
						$admin_tools::DEVIS_ENREGISTRE 
				] )) {
					if ($dNow >= $q->getDateexpiration ()) {
						$spanExpiration = ' <span class="badge badge-danger">Devis expiré</span>';
					}
				}
				
				$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
				
				$tabvalues = array ();
				// $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $q->getId () . '" />';
				$btn_pdf = '';
				$status = $q->getQuotestatus ();
				if ($q->getPrixpropose () > 0 && in_array ( $status, array (
						$admin_tools::DEVIS_TRANSMIS,
						$admin_tools::DEVIS_ACCEPTE 
				) )) {
					$btn_pdf = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '/1" data-toggle="tooltip" title="Télecharger PDF du devis" class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';
				}
				
				$spanEnvoiAuto = '';
				if ($q->getOptionpasenvoiauto () == 1) {
					$spanEnvoiAuto = ' <span class="badge badge-danger">Pas d\'envoi automatique</span>';
				}
				
				$tabvalues [] = $btn_pdf . $spanEnvoiAuto;
				// <th>N° devis</th>
				$tabInfosJob = $admin_tools->getNumCommandeDevis ( $q->getId () );
				$spanNCommande = '';
				/*
				 * if (isset ( $tabInfosJob ['numCommande'] ) && ! empty ( $tabInfosJob ['numCommande'] )) {
				 * $spanNCommande = ' <a target="_blank" href="/commande/' . $tabInfosJob ['idCommande'] . '"><span class="badge badge-' . $class_etat_devis . '">N° cmde : ' . $tabInfosJob ['numCommande'] . ' <i class="fa fa-external-link"></i></span></a>';
				 * }
				 */
				$tabvalues [] = '<a href="/edit_devis/' . $q->getId () . '"><span class="badge badge-' . $class_etat_devis . '">' . $q->getQuotenumber () . '</span></a>' . $spanExpiration . $spanNCommande;
				// <th>Date création</th>
				$tabvalues [] = ($q->getDatecreationquote () != null) ? $q->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
				
				// <th>Client</th>
				// $tabvalues [] = $admin_tools->getNameCustomer ( $q->getIdfkclient () );
				// <th>Titre</th>
				$titre = $q->getQuotetitle ();
				if (strlen ( $q->getQuotetitle () ) > 30) {
					// $titre = substr ( $q->getQuotetitle (), 0, 30 ) . ' ...';
					$titre = mb_substr ( $q->getQuotetitle (), 0, 30, "utf-8" ) . ' ...';
				}
				
				$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
				$tabvalues [] = $spanTitre;
				// <th>Quantité</th>
				$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getQuantity () . '</span>';
				// <th>Infos</th>
				$tab_infos = $admin_tools->getNbDemandesOffres ( $q->getId () );
				$nbDemandes = $tab_infos [0];
				$nbOffres = $tab_infos [1];
				$nbDemandes = '<p style="margin-bottom:0px;"><span class="badge badge-' . $class_etat_devis . '">' . $nbDemandes . ' demande(s)</span></p>';
				$nbOffre = '<p style="margin-bottom:0px;"><span class="badge badge-' . $class_etat_devis . '">' . $nbOffres . ' offre(s)</span></p>';
				$tabvalues [] = $nbDemandes . $nbOffre;
				// <th>Fournisseur</th>
				$frs = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '';
				$tabvalues [] = $frs;
				// <th>Prix proposé (&euro;)</th>
				
				$prixPropose = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () . '</span>';
				$prixPao = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () . '</span>';
				$pf = ($q->getPrixfournisseur () != '') ? $q->getPrixfournisseur () : '0.00';
				$prixFrs = '<span class="badge badge-' . $class_etat_devis . '">' . $pf . '</span>';
				$pvalid = ($q->getPrixvalide () != '') ? $q->getPrixvalide () : '0.00';
				$prixValide = '<span class="badge badge-' . $class_etat_devis . '">' . $pvalid . '</span>';
				
				$tabvalues [] = '<p style="margin-bottom:0px;">Prix proposé : ' . $prixPropose . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix fournisseur : ' . $prixFrs . '</p><p style="margin-bottom:0px;">Prix validé : ' . $prixValide . '</p>';
				
				// $tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () . '</span>';
				// <th>Prix PAO (&euro;)</th>
				// $tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () . '</span>';
				// <th>Prix fournisseur (&euro;)</th>
				// $tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixfournisseur () . '</span>';
				// <th>Prix validé (&euro;)</th>
				// $tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixvalide () . '</span>';
				
				// <th>Infos</th>
				// $q=new HdQuote();
				$deviseur = '';
				if ($q->getIdfkuser () > 0) {
					$deviseur = $admin_tools->getNameUser ( $q->getIdfkuser () );
				}
				$tabvalues [] = '<p style="margin-bottom:0px;">Deviseur : <span class="badge badge-primary">' . $deviseur . '</span></p><p style="margin-bottom:0px;"> Chargé d\'affaire : <span class="badge badge-primary">' . $q->getCommercialname () . ' (' . $q->getCommercialcode () . ')</span></p>';
				
				// <th>Etat</th>
				$spanCmd = '';
				// Récupérer le num de la commande
				if ($q->getQuotestatus () == 'Accepté') {
					// new Job();
					
					$idCmd = 0;
					$numCmd = '';
					$tab_job = $admin_tools->getInfosJobByIdQuote ( $q->getId () );
					if (count ( $tab_job ) > 0) {
						$idCmd = $tab_job ['idjob'];
						$numCmd = $tab_job ['jobnumber'];
					}
					if ($idCmd > 0) {
						$linkCmd = '<a data-toggle="tooltip" target="_blank" href="/commande/' . $idCmd . '"  style="cursor: pointer;color:#fff" title="Cliquer pour plus de details de la commande">CMD N° : ' . $numCmd . ' <i class="fa fa-external-link"></i></a> ';
						$spanCmd = '<p style="margin-top:5px;"><span class="badge badge-success">' . $linkCmd . '</span></p>';
					}
				}
				
				$tabvalues [] = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span>' . $spanCmd;
				// <th>Action</th>
				$btn_copy = '<a href="/edit_devis/' . $q->getId () . '/1" data-toggle="tooltip" title="Copier le devis" class="btn btn-xs purple"><i class="fa fa-copy"></i></a>';
				$btn_edit = '<a href="/edit_devis/' . $q->getId () . '" data-toggle="tooltip" title="Editer le devis" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				$btn_print = '<a target="_blank" href="/pdf_devis/' . $q->getId () . '" data-toggle="tooltip" title="Imprimer le devis" class="btn btn-xs green"><i class="fa fa-print"></i></a>';
				$typeActionRefus = "'REFUS'";
				$typeActionRenvoyer = "'VALIDATION'";
				$btn_renvoyer = '';
				if ($q->getPrixpropose () > 0 && $status == 'Transmis') {
					$btn_renvoyer = '<button type="button" onclick="ACTIONS_DEVIS(' . $q->getId () . ',' . $q->getQuotenumber () . ',' . $q->getVarnumber () . ',' . $typeActionRenvoyer . ')" data-toggle="tooltip" title="Renvoyer le devis" class="btn btn-xs yellow"><i class="fa fa-refresh"></i></button>';
				}
				$btn_annuler = '';
				if (in_array ( $status, array (
						'Transmis' 
				) )) 
				// 'Accepté'
				{
					$btn_annuler = '<button type="button" onclick="ACTIONS_DEVIS(' . $q->getId () . ',' . $q->getQuotenumber () . ',' . $q->getVarnumber () . ',' . $typeActionRefus . ')" data-toggle="tooltip" title="Refuser le devis" class="btn btn-xs red"><i class="fa fa-times"></i></button>';
				}
				$tabvalues [] = $btn_edit . $btn_renvoyer . $btn_annuler . $btn_print . $btn_copy;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formSearchDevisProcessingAction() {
		$request = $this->getRequest ();
		$idDevis = $idClient = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// DEVIS_NUMERO
			// DEVIS_VAR
			$numeroDevis = 0;
			$varDevis = 0;
			if (isset ( $data_posted ['DEVIS_NUMERO'] ) && ! empty ( $data_posted ['DEVIS_NUMERO'] )) {
				$numeroDevis = $data_posted ['DEVIS_NUMERO'];
			}
			if (isset ( $data_posted ['DEVIS_VAR'] ) && ! empty ( $data_posted ['DEVIS_VAR'] )) {
				$varDevis = ( int ) $data_posted ['DEVIS_VAR'];
			}
			// var_dump($numeroDevis.' ==== '.$varDevis);
			if ($numeroDevis > 0) {
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array (
						'q.id',
						'q.idfkclient' 
				) )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.quotenumber = :quotenumber' )->setParameter ( 'quotenumber', $numeroDevis )->andWhere ( 'q.varnumber = :varnumber' )->setParameter ( 'varnumber', $varDevis );
				$rs = $qb->getQuery ()->getResult ();
				
				if (count ( $rs ) > 0) {
					$idDevis = $rs [0] ['id'];
					$idClient = $rs [0] ['idfkclient'];
				}
			}
		}
		
		$responseJson = array (
				'idDevis' => $idDevis,
				'idClient' => $idClient 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function formsynchroclientAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function getPriceForQuoteAction() {
		$admin_tools = $this->AdminTools ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$q = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'q' );
		$price = $admin_tools->calculatePriceForQuote ( $q, $id );
		$responseJson = array (
			'price' => $price 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function addTechnicalGroupsAction() {
		$admin_tools = $this->AdminTools ();
		$success = true;
		
		$path_xlsx = 'D:/GIT/MYHD_MASTER/public/data_emballage.xlsx';
		$headerRow = 1;
		$globalArray = $admin_tools->getXlsData ( $path_xlsx, $headerRow );
		foreach ( $globalArray as $data ) {
			
			$data_groups = array (
					'ID' => 0,
					'CODE' => $data ['CODE'],
					'VALEUR' => $data ['VALEUR'],
					'TYPE' => $data ['TYPE'] 
			);
			
			// var_dump($data_groups);
			$tools_id = $admin_tools->manageTechnicalGroups ( $data_groups );
		}
		
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function convertWordToTextAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$idUser = $loggedUser->getIduser ();
		// $filename='D:/DIVERS_PROJETS/DIGITAL_HAVET_PROJET_INFORMATIQUE/LIST_ANCIEN_DEVIS/Devis 201809.032.docx';
		$dir = 'D:/DIVERS_PROJETS/DIGITAL_HAVET_PROJET_INFORMATIQUE/LIST_ANCIEN_DEVIS';
		$files = scandir ( $dir );
		if (count ( $files ) > 0) {
			// var_dump($files);
			foreach ( $files as $file ) {
				if ($file != "." && $file != "..") {
					
					$filename = 'D:/DIVERS_PROJETS/DIGITAL_HAVET_PROJET_INFORMATIQUE/LIST_ANCIEN_DEVIS/' . $file;
					
					// echo date ("m/d/Y", filemtime($filename))."\r\n";
					// echo "Last modified: ".date("d-m-Y H:i:s",filectime($filename)).'<br>';
					$dCreation = date ( "Y-m-d H:i:s", filectime ( $filename ) );
					// $d=stat($filename);
					// var_dump($d);
					
					$fileArray = pathinfo ( $filename );
					$file_name = $fileArray ['filename'];
					$tab = explode ( 'Devis', $file_name );
					$str = $tab [1];
					$text = str_replace ( ' ', '', $str );
					$NumDevis = str_replace ( '.', '', $text );
					// var_dump($NumDevis);
					echo '<b>NUMERO DEVIS : ' . $NumDevis . '</b><br>';
					$docObj = new DocxConversion ( $filename );
					$docText = $docObj->convertToText ();
					// echo $docText;
					
					$txtdescription = $docText;
					
					$TITRE = $this->get_string_between ( $docText, 'Devis', 'Format' );
					echo 'TITRE : ' . $TITRE . '<br>';
					
					$t = explode ( 'Prix HT pour', $docText );
					$chPrix = $t [1];
					$chPrix = str_replace ( ' ', '', $chPrix );
					$t2 = explode ( '€HT', $chPrix );
					$chPrix2 = $t2 [0];
					// var_dump($chPrix2);
					$t3 = explode ( 'ex', $chPrix2 );
					$QTE = $t3 [0];
					$tPrix = str_replace ( ' ', '', $t3 [1] );
					$PRIX = floatval ( $tPrix );
					// $PRIX = (float) $PRIX;
					// var_dump($QTE);
					echo 'QUANTITE DEVIS : ' . $QTE . '<br>';
					// var_dump($PRIX);
					echo 'PRIX DEVIS : ' . $PRIX . '<br>';
					
					$txtclient = '';
					$DATA = explode ( 'Lesquin', $docText );
					if (count ( $DATA ) == 2) {
						$txtclient = $DATA [0];
					} else {
						$DATA = explode ( 'LESQUIN', $docText );
						if (count ( $DATA ) == 2) {
							$txtclient = $DATA [0];
						} else {
							$DATA = explode ( 'Sailly sur la Lys', $docText );
							if (count ( $DATA ) == 2) {
								$txtclient = $DATA [0];
							}
						}
					}
					// var_dump($txtclient);
					
					$parts = explode ( "<br />", $txtclient );
					// var_dump($parts);
					$txtclient = trim ( $parts [1] );
					// $txtclient=$D2[0];
					
					if ($txtclient != '') {
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( array (
								'c.idcustomer' 
						) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer LIKE :namecustomer' )->setParameter ( 'namecustomer', '%' . trim ( $txtclient ) . '%' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							$txtclient = $rs [0] ['idcustomer'];
						} else {
							$txtclient = 955; // Par default CA0002
						}
					}
					
					echo 'CLIENT = ' . $txtclient . '<br>';
					
					// die();
					$data_devis = array (
							"ID" => 0,
							"DEVIS_DATE_CREATION" => ($dCreation == '') ? new \DateTime () : new \DateTime ( $dCreation ),
							"DEVIS_DATE_UPDATE" => ($dCreation == '') ? new \DateTime () : new \DateTime ( $dCreation ),
							"DEVIS_CLIENT" => $txtclient,
							"DEVIS_CONTACT" => 0,
							// "DEVIS_PAS_ENVOI_AUTO" => (isset ( $data_posted ["DEVIS_PAS_ENVOI_AUTO"] )) ? $data_posted ["DEVIS_PAS_ENVOI_AUTO"] : null,
							// "DEVIS_CONTACT_AUTRE" => (isset ( $data_posted ["DEVIS_CONTACT_AUTRE"] )) ? $data_posted ["DEVIS_CONTACT_AUTRE"] : null,
							"DEVIS_TYPE_PRODUIT" => 5,
							"DEVIS_TITRE" => strip_tags ( $TITRE ),
							"DEVIS_QUANTITE" => $QTE,
							"DEVIS_DELAI" => 10,
							// "DEVIS_CONTACT_EMAIL" => (isset ( $data_posted ["DEVIS_CONTACT_EMAIL"] )) ? $data_posted ["DEVIS_CONTACT_EMAIL"] : null,
							// "DEVIS_CONTACT_TEL" => (isset ( $data_posted ["DEVIS_CONTACT_TEL"] )) ? $data_posted ["DEVIS_CONTACT_TEL"] : null,
							// "DEVIS_CONTACT_MOBILE" => (isset ( $data_posted ["DEVIS_CONTACT_MOBILE"] )) ? $data_posted ["DEVIS_CONTACT_MOBILE"] : null,
							"DEVIS_DESCRIPTION" => $txtdescription,
							"DEVIS_PAO_OPTION" => 'FPF',
							// "DEVIS_TXT_PREPRESS_PAO" => (isset ( $data_posted ["DEVIS_TXT_PREPRESS_PAO"] )) ? $data_posted ["DEVIS_TXT_PREPRESS_PAO"] : null,
							// "DEVIS_TXT_EMBALLAGE" => (isset ( $data_posted ["DEVIS_TXT_EMBALLAGE"] )) ? $data_posted ["DEVIS_TXT_EMBALLAGE"] : null,
							// "DEVIS_TXT_EXPEDITION" => (isset ( $data_posted ["DEVIS_TXT_EXPEDITION"] )) ? $data_posted ["DEVIS_TXT_EXPEDITION"] : null,
							// "DEVIS_TXT_ASSEMBLAGE" => (isset ( $data_posted ["DEVIS_TXT_ASSEMBLAGE"] )) ? $data_posted ["DEVIS_TXT_ASSEMBLAGE"] : null,
							// "DEVIS_TXT_REM_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_REM_GENERAL"] )) ? $data_posted ["DEVIS_TXT_REM_GENERAL"] : null,
							
							// "DEVIS_TXT_FACONNAGE_FIN_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] )) ? $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] : null,
							
							"DEVIS_PRIX_PROPOSE" => ($PRIX > 0) ? $PRIX : null,
							"DEVIS_PRIX_PAO" => 0,
							// "DEVIS_PRIX_FOURNISSEUR" => (isset ( $data_posted ["DEVIS_PRIX_FOURNISSEUR"] )) ? $data_posted ["DEVIS_PRIX_FOURNISSEUR"] : null,
							// "DEVIS_PRIX_VALIDE" => (isset ( $data_posted ["DEVIS_PRIX_VALIDE"] )) ? $data_posted ["DEVIS_PRIX_VALIDE"] : null,
							
							// "DEVIS_DATE_EXPIRATION" => (isset ( $data_posted ["DEVIS_DATE_EXPIRATION"] )) ? new \DateTime ( $data_posted ["DEVIS_DATE_EXPIRATION"] ) : Null,
							// "DEVIS_CONDITIONS_PAIEMENT" => (isset ( $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] )) ? $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] : Null,
							
							// "DEVIS_TXT_ADRESSE_FACTURATION_1" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] : Null,
							// "DEVIS_TXT_ADRESSE_FACTURATION_2" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] : Null,
							// "DEVIS_CP_FACTURATION" => (isset ( $data_posted ["DEVIS_CP_FACTURATION"] )) ? $data_posted ["DEVIS_CP_FACTURATION"] : Null,
							// "DEVIS_CITY_FACTURATION" => (isset ( $data_posted ["DEVIS_CITY_FACTURATION"] )) ? $data_posted ["DEVIS_CITY_FACTURATION"] : Null,
							// "DEVIS_TXT_PRECISIONS" => (isset ( $data_posted ["DEVIS_TXT_PRECISIONS"] )) ? $data_posted ["DEVIS_TXT_PRECISIONS"] : Null,
							
							// "DEVIS_CUSTOMER_MARGIN_CODE" => (isset ( $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] )) ? $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] : Null,
							"DEVIS_COMMERCIAL_CODE" => 6,
							"DEVIS_USER" => $idUser,
							"DEVIS_STATUS" => $admin_tools::DEVIS_ENREGISTRE 
					);
					
					// $tools_id_devis = $admin_tools->manageQuote ( $data_devis );
					
					/*
					 * if ($tools_id_devis>0){
					 * $q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $tools_id_devis );
					 * $q->setQuotenumber ( $NumDevis );
					 * }
					 */
				}
			}
		}
		
		exit ();
	}
	function get_string_between($string, $start, $end) {
		$string = ' ' . $string;
		$ini = strpos ( $string, $start );
		if ($ini == 0)
			return '';
		$ini += strlen ( $start );
		$len = strpos ( $string, $end, $ini ) - $ini;
		return substr ( $string, $ini, $len );
	}
	
	public function sdtChoixFournisseursAction() {
		$tabjson = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				's.id',
				's.code',
				's.typefrs',
				's.name' 
		) )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.isactive = 1' )->andWhere ( 's.archived = 0' )->orderBy ( 's.ordre', 'ASC' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $s ) {
				$tabvalues = array ();
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $s ['id'] . '" />';
				$tabvalues [] = $checkbox;
				// <th>NOM FRS CODE</th>
				$tabvalues [] = $s ['name'] . ' (' . $s ['code'] . ')';
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function sdtDemandesOffresPrixAdminAction() {
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' );
		$request = $this->getRequest ();
		
		$optionSansOffre = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump($data_posted);
			
			$ids_devis = array ();
			
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				// RECHERCHE PAR CLIENT
				$ids_customers = array ();
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				// var_dump($ids_customers);
				$ids_devis = $admin_tools->getIdsDevisByValue ( $data_posted ['search_value'], $ids_customers );
			}
			
			// FILTRE AVANCE IS_FILTRE_AVANCE
			$isFiltreAvance = (isset ( $data_posted ['IS_FILTRE_AVANCE'] ) && ! empty ( $data_posted ['IS_FILTRE_AVANCE'] )) ? $data_posted ['IS_FILTRE_AVANCE'] : 0;
			
			// var_dump($data_posted);die();
			
			if ($isFiltreAvance > 0) {
				
				$date_debut = (isset ( $data_posted ['FILTRE_DATE_DU'] ) && ! empty ( $data_posted ['FILTRE_DATE_DU'] )) ? $data_posted ['FILTRE_DATE_DU'] : null;
				$date_fin = (isset ( $data_posted ['FILTRE_DATE_AU'] ) && ! empty ( $data_posted ['FILTRE_DATE_AU'] )) ? $data_posted ['FILTRE_DATE_AU'] : null;
				$idClientFiltre = (isset ( $data_posted ['FILTER_CLIENT'] ) && ! empty ( $data_posted ['FILTER_CLIENT'] )) ? $data_posted ['FILTER_CLIENT'] : null;
				$idFrsFiltre = (isset ( $data_posted ['FILTER_ID_FOURNISSEUR'] ) && ! empty ( $data_posted ['FILTER_ID_FOURNISSEUR'] )) ? $data_posted ['FILTER_ID_FOURNISSEUR'] : null;
				$optionSansOffre = (isset ( $data_posted ['FILTER_SANS_OFFRE'] ) && ! empty ( $data_posted ['FILTER_SANS_OFFRE'] )) ? $data_posted ['FILTER_SANS_OFFRE'] : 0;
				
				$tabrfqstatus = (isset ( $data_posted ['FILTER_SELECT_STATUS_RFQ'] ) && ! empty ( $data_posted ['FILTER_SELECT_STATUS_RFQ'] )) ? $data_posted ['FILTER_SELECT_STATUS_RFQ'] : null;
				
				// var_dump($tabrfqstatus);
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' );
				
				if ($idClientFiltre > 0) {
					$idsrfq = $admin_tools->getIdsRfqByIdcustomer ( $idClientFiltre );
					// var_dump($idsrfq);
					if (count ( $idsrfq ) > 0) {
						$qb->where ( 'r.idRfq IN (:idsrfq)' )->setParameter ( 'idsrfq', $idsrfq );
					}
				}
				
				if ($idFrsFiltre > 0) {
					$qb->andWhere ( 'r.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFrsFiltre );
				}
				
				if (count ( $tabrfqstatus ) > 0) {
					$qb->andWhere ( 'r.etatdemande IN (:etatdemandes)' )->setParameter ( 'etatdemandes', $tabrfqstatus );
				}
				
				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime ( $date_debut );
					$dF = new \DateTime ( $date_fin );
					
					$date_debut = $dD->format ( 'Y-m-d' );
					$date_fin = $dF->format ( 'Y-m-d' );
					
					$qb->andWhere ( 'r.datecreationrfq >= :dateDebut' )->andWhere ( 'r.datecreationrfq <= :dateFin' )->setParameter ( 'dateDebut', $date_debut )->setParameter ( 'dateFin', $date_fin );
				}
			}
			
			if (count ( $ids_devis ) > 0) {
				$qb->where ( 'r.ifkquote IN (:ids_devis)' )->setParameter ( 'ids_devis', $ids_devis );
			}
		}
		// trier par les dernieres offre reçu
		// $qb->orderBy ( 'r.datecreationrfq', 'DESC' );
		// $qb->orderBy ( 'r.idfkoffreprix','r.datecreationrfq','DESC' );
		$qb->orderBy ( 'r.idfkoffreprix', 'DESC' )->addOrderBy ( 'r.datecreationrfq', 'DESC' );
		$qb->setMaxResults ( 1000 );
		$rfqs = $qb->getQuery ()->getResult ();
		
		if ($optionSansOffre > 0) {
			$tabs_ids_rfq = array ();
			if (count ( $rfqs ) > 0) {
				foreach ( $rfqs as $r ) {
					$nbOffres = $admin_tools->getNbOffresByRfq ( $r->getIdRfq () );
					// var_dump($r->getIdRfq ().'===>'.$nbOffres);
					if ($nbOffres == 0) {
						$tabs_ids_rfq [] = $r->getIdRfq ();
					}
				}
			}
			
			// if (count ( $tabs_ids_rfq ) > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.idRfq IN (:ids_rfq)' )->setParameter ( 'ids_rfq', $tabs_ids_rfq )->orderBy ( 'r.idRfq', 'DESC' );
			$qb->setMaxResults ( 1000 );
			$rfqs = $qb->getQuery ()->getResult ();
			// }
		}
		
		$tabjson = array ();
		if (count ( $rfqs ) > 0) {
			foreach ( $rfqs as $r ) {
				// $r=new HdRfq();
				$spanMeilleurOffreDePrix = '';
				$idOffrePrix = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getId ()) ? $r->getIdfkoffreprix ()->getId () : 0;
				
				$class_label_offre = 'default';
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix ()) {
					$class_label_offre = $admin_tools->getClassEtatDemandeOffrePrix ( $r->getIdfkoffreprix ()->getEtatoffreprix () );
				}
				
				$tabvalues = array ();
				
				/**
				 * Si offre de prix retenue ==> pas de checkbox
				 */
				$spanIndiceOffreRetenu = '';
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $r->getIdRfq () . '" />';
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
					$spanIndiceOffreRetenu = '<span class="label label-success"><i class="fa fa-check"></i> Offre retenue</span>';
					$checkbox = '';
				} elseif ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'En attente') {
					$checkbox = '';
				}
				
				// $tabvalues [] = $checkbox;
				// <th>N° devis</th>
				// $r=new HdRfq();
				$spanNumDevis = $client = $statusQuote = $spanCmd = '';
				if ($r->getIfkquote () != null) {
					
					// Récupérer le num de la commande
					if ($r->getIdfkoffreprix () != null) {
						if ($r->getIfkquote ()->getQuotestatus () == 'Accepté' && $r->getIdfkoffreprix ()->getEtatoffreprix () == 'Retenue') {
							// new Job();
							
							$idCmd = 0;
							$numCmd = '';
							$tab_job = $admin_tools->getInfosJobByIdQuote ( $r->getIfkquote ()->getId () );
							if (count ( $tab_job ) > 0) {
								$idCmd = $tab_job ['idjob'];
								$numCmd = $tab_job ['jobnumber'];
							}
							if ($idCmd > 0) {
								$linkCmd = '<a data-toggle="tooltip" target="_blank" href="/commande/' . $idCmd . '"  style="cursor: pointer;color:#fff" title="Cliquer pour plus de details de la commande">CMD N° : ' . $numCmd . ' <i class="fa fa-external-link"></i></a> ';
								$spanCmd = '<p><span class="badge badge-success">' . $linkCmd . '</span></p>';
							}
						}
					}
					
					$numDevis = $r->getIfkquote ()->getQuotenumber ();
					// $spanNumDevis='<span class="label label-primary">'.$numDevis.'</span>';
					
					$spanNumDevis = '<a data-toggle="tooltip" target="_blank" href="/edit_devis/' . $r->getIfkquote ()->getId () . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur le Devis">' . $numDevis . ' <i class="fa fa-external-link"></i></a> ';
					
					$client = $admin_tools->getNameCustomer ( $r->getIfkquote ()->getIdfkclient () );
					$class_etat_devis = $admin_tools->getClassEtatDevis ( $r->getIfkquote ()->getQuotestatus () );
					$statusQuote = ' <span class="badge badge-' . $class_etat_devis . '">' . $r->getIfkquote ()->getQuotestatus () . '</span>';
				}
				$tabvalues [] = $spanNumDevis . $statusQuote . $spanCmd;
				// <th>Client</th>
				$tabvalues [] = $client;
				// <th>Date demande</th>
				$tabvalues [] = (null != $r->getDatecreationrfq ()) ? $r->getDatecreationrfq ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>N° DEMANDE</th>
				$tabvalues [] = '<span class="label label-' . $admin_tools->getClassEtatDemandeOffrePrix ( $r->getEtatdemande () ) . '">' . $r->getIdRfq () . '</span>';
				// <th>Fournisseur</th>
				$tabvalues [] = $r->getIdfksupplier ()->getName ();
				
				// <th>Etat demande</th>
				$tabvalues [] = '<span class="label label-' . $admin_tools->getClassEtatDemandeOffrePrix ( $r->getEtatdemande () ) . '">' . $r->getEtatdemande () . '</span>';
				// <th>Offre de prix</th>
				$btn_historique_offres = '';
				$spanPrix = '--';
				$btn_comment = '';
				$NbMessages = 0;
				if ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getPrix ()) {
					
					$spanManqueElements = '';
					if ($r->getIdfkoffreprix ()->getIsoffreelementsmanquants () == 1) {
						$spanManqueElements = '<span class="badge badge-danger">Eléments manquants</span>';
					}
					
					$btn_historique_offres = '<button type="button" onclick="GET_OFFRE_HISTORY(' . $r->getIdfksupplier ()->getId () . ',' . $r->getIdRfq () . ')" data-toggle="tooltip" title="Historique des offres de prix fournisseur" class="btn btn-xs blue"><i class="fa fa-history"></i></button>';
					$spanPrix = '<span class="label label-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getPrix () . ' &euro;</span> ' . $spanManqueElements;
					$NbMessages = $admin_tools->getNbMessagesComments ( $r->getIdfkoffreprix ()->getId () );
					$btn_comment = '<a data-toggle="tooltip" title="Cliquer pour afficher les messages." style="height: 40px;min-width: 45px;" class="icon-btn" onclick="SHOW_CHATS(' . $r->getIdfkoffreprix ()->getId () . ',' . $r->getIdRfq () . ',' . $r->getIfkquote ()->getId () . ')" href="javascript:;"><i class="fa fa-comments-o"></i><span class="badge badge-danger">' . $NbMessages . ' </span></a>';
				}
				
				$tabvalues [] = $spanPrix . ' ' . $btn_historique_offres . ' ' . $btn_comment;
				// <th>Livraison</th>
				$tabvalues [] = ($r->getIdfkoffreprix () != null && $r->getIdfkoffreprix ()->getLivraison ()) ? '<span class="label label-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getLivraison () . '</span>' : '--';
				// $tabvalues [] = ($r->getIdfkoffreprix()!=null && $r->getIdfkoffreprix()->getLivraison())?$r->getIdfkoffreprix()->getLivraison():'--';
				// <th>Date offre</th>
				$tabvalues [] = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getDateoffreprix ()) ? $r->getIdfkoffreprix ()->getDateoffreprix ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Etat offre</th>
				$tabvalues [] = ($r->getIdfkoffreprix () != null && null != $r->getIdfkoffreprix ()->getEtatoffreprix ()) ? '<span class="label label-' . $class_label_offre . '">' . $r->getIdfkoffreprix ()->getEtatoffreprix () . '</span>' : '';
				// <th>Action</th>
				// $tabvalues [] = '';
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function getInfosCustomerAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$json = array ();
		// new Contact();
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c.intraprintcode' )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$c = $rs [0];
				$json = array (
						'intraprintcode' => $c ['intraprintcode'] 
				);
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	/**
	 * TypeRefusDevis
	 */
	public function getTypeRefusDevisAction() {
		$json = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTypeRefusQuote', 't' )->orderBy ( 't.ordershow', 'ASC' );
		$rs = $qb->getQuery ()->getResult ();
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				// $t=new HdTypeRefusQuote();
				$json ['"' . $t->getCode () . '"'] = $t->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	public function deleteOffrePrixAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$offre = $this->getEntityManager ()->find ( 'Admin\Entity\HdOffrePrix', $id );
					
					$idRfq = $offre->getIdfkrfq ();
					$idDevis = 0;
					if ($idRfq > 0) {
						$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
						if ($rfq->getIfkquote () != null) {
							$idDevis = $rfq->getIfkquote ()->getId ();
							// $rfq=new HdRfq();
							// Supprimer idoffre depuis rfq
							if ($rfq->getIdfkoffreprix () != null) {
								if ($id == $rfq->getIdfkoffreprix ()->getId ()) {
									$rfq->setIdfkoffreprix ( null );
									$this->getEntityManager ()->persist ( $rfq );
									$this->getEntityManager ()->flush ();
								}
							}
						}
					}
					
					try {
						$this->getEntityManager ()->remove ( $offre );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
					// Supprimer les commentaires de l'offre
					// new HdFluxDiscussionDevis();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'c' )->from ( 'Admin\Entity\HdFluxDiscussionDevis', 'c' )->where ( 'c.idfkoffreprix = :idfkoffreprix' )->setParameter ( 'idfkoffreprix', $id );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $fl ) {
							try {
								$this->getEntityManager ()->remove ( $fl );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
						}
					}
					// Supprimer le fichier
					// new HdFilesQuote();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $id );
					$rsf = $qb->getQuery ()->getResult ();
					if (count ( $rsf ) > 0) {
						foreach ( $rsf as $file ) {
							
							$chemin_vers_fichier = 'public/' . base64_decode ( $file->getFilepath () );
							
							try {
								$this->getEntityManager ()->remove ( $file );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
							
							if (file_exists ( $chemin_vers_fichier )) {
								if (! unlink ( $chemin_vers_fichier )) {
									$Message = "Error deleting";
								}
							}
						}
					}
					
					// ENREGISTRER UN EVENEMENT
					$prix = $offre->getPrix ();
					$delai = $offre->getLivraison ();
					
					$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
					$typeEvent = 'SUPPRESSION_OFFRE_PRIX';
					$contentEvent = 'Offre de prix n° ' . $id . ' supprimée par ' . $nameUser . '. Détails offre (Prix : ' . $prix . ', Délai : ' . $delai . ')';
					$data_event = array (
							'ID' => 0,
							'EVENT_TYPE' => $typeEvent,
							'EVENT_DATE' => new \DateTime (),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_COMMENT' => null,
							'EVENT_TXT_CODE_REFUS' => null,
							'EVENT_ID_DEVIS' => $idDevis,
							'EVENT_ID_USER' => $loggedUser->getIduser () 
					);
					$tools_id_event = $admin_tools->manageEvents ( $data_event );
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
	 * Elements
	 */
	public function formelement2Action() {
		$number = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$idElementConfigure = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'ide' );
		$admin_tools = $this->AdminTools ();
		/*
		 * type= 1 Cas normal idElement exist
		 * type= 2 nouveau element
		 */
		$elconf = null;
		$manageFormatOuvert = $autorizedModifNbPli = $isActiveNbPage = 0;
		$DEFAULT_ID_CONFIGURED_PAPER = 0;
		$TAB_SELECTED_IMPRESSION_ELEMENT = $TAB_SELECTED_FINITION_ELEMENT = $TAB_SELECTED_FACONNAGE_ELEMENT = array ();
		$TAB_CONFIGURED_FORMATS = $TAB_CONFIGURED_FORMATS_OUVERT = $TAB_CONFIGURED_IMPRESSIONS = $TAB_CONFIGURED_FACONNAGES = $TAB_CONFIGURED_FINITIONS = $TAB_CONFIGURED_NBPAGES = array ();
		if ($idElementConfigure > 0) {
			$elconf = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $idElementConfigure );
			
			$TAB = $admin_tools->getConfigsElement ( $idElementConfigure );
			// FORMATS
			$TAB_CONFIGURED_FORMATS = $TAB ['HD_FORMAT'];
			// FORMAT OUVERT
			$TAB_CONFIGURED_FORMATS_OUVERT = $TAB ['HD_FORMAT_OUVERT'];
			// IMPRESSION
			$TAB_CONFIGURED_IMPRESSIONS = $TAB ['HD_PRINT'];
			// FACONNAGE
			$TAB_CONFIGURED_FACONNAGES = $TAB ['HD_FACONNAGE'];
			// FINITION
			$TAB_CONFIGURED_FINITIONS = $TAB ['HD_FINITION'];
			// NBPAGES
			$TAB_CONFIGURED_NBPAGES = $TAB ['HD_PAGE'];
			
			// $DEFAULT_ID_CONFIGURED_PAPER=0;
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.selected = 1' )->andWhere ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElementConfigure )->orderBy ( 'p.idproductElementPaper', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $row ) {
					$DEFAULT_ID_CONFIGURED_PAPER = $row->getIdfkrfqpaper ()->getIdpaper ();
				}
			}
			//
			if ($elconf != null) {
				$isActiveNbPage = $elconf->getIsactivenbpage ();
				if ($elconf->getIdfkrfqproduct () != null) {
					$manageFormatOuvert = $elconf->getIdfkrfqproduct ()->getManageformatouvert ();
					$autorizedModifNbPli = $elconf->getIdfkrfqproduct ()->getIsupdatenbpli ();
				}
			}
		}
		$e = null;
		if ($type == 1 && $number > 0 && $idElementConfigure < 1) {
			// new HdElementsQuote ();
			$e = $this->getEntityManager ()->find ( 'Admin\Entity\HdElementsQuote', $number );
			$idElementConfigure = $e->getIdconfiguredelement ();
			if ($idElementConfigure > 0) {
				$TAB = $admin_tools->getConfigsElement ( $idElementConfigure );
				// FORMATS
				$TAB_CONFIGURED_FORMATS = $TAB ['HD_FORMAT'];
				// FORMAT OUVERT
				$TAB_CONFIGURED_FORMATS_OUVERT = $TAB ['HD_FORMAT_OUVERT'];
				// IMPRESSION
				$TAB_CONFIGURED_IMPRESSIONS = $TAB ['HD_PRINT'];
				// FACONNAGE
				$TAB_CONFIGURED_FACONNAGES = $TAB ['HD_FACONNAGE'];
				// FINITION
				$TAB_CONFIGURED_FINITIONS = $TAB ['HD_FINITION'];
				// NBPAGES
				$TAB_CONFIGURED_NBPAGES = $TAB ['HD_PAGE'];
				// $DEFAULT_ID_CONFIGURED_PAPER=0;
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.selected = 1' )->andWhere ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElementConfigure )->orderBy ( 'p.idproductElementPaper', 'DESC' );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0) {
					foreach ( $rs as $row ) {
						$DEFAULT_ID_CONFIGURED_PAPER = $row->getIdfkrfqpaper ()->getIdpaper ();
					}
				}
				//
				$elconf2 = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $idElementConfigure );
				// error_log('========>element cas 2='.$idElementConfigure);
				if ($elconf2 != null) {
					$isActiveNbPage = $elconf2->getIsactivenbpage ();
				}
				//
				if ($e->getIdfkquote () != null) {
					if ($e->getIdfkquote ()->getIdproductquote () > 0) {
						// $p=new RfqProduct();
						$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $e->getIdfkquote ()->getIdproductquote () );
						$manageFormatOuvert = $p->getManageformatouvert ();
						$autorizedModifNbPli = $p->getIsupdatenbpli ();
					}
				}
				
				// Les impression
				$tPrintSelect = $e->getTxtprintselect ();
				if (! in_array ( $tPrintSelect, array ( 'AUTRE', 'SANS'  )) && $tPrintSelect != '') {
					$TAB_EXPLODE = explode ( ';', $tPrintSelect );
					if (count ( $TAB_EXPLODE ) > 0) {
						foreach ( $TAB_EXPLODE as $vf ) {
							if ($vf != '') {
								$TAB_SELECTED_IMPRESSION_ELEMENT [] = $vf;
							}
						}
					}
				}
				
				// $TAB_SELECTED_FINITION_ELEMENT
				// $e=new HdElementsQuote();
				$tfinSelect = $e->getTxtfinitionselect ();
				if (! in_array ( $tfinSelect, array ( 'AUTRE', 'SANS'  )) && $tfinSelect != '') {
					$TAB_EXPLODE = explode ( ';', $tfinSelect );
					if (count ( $TAB_EXPLODE ) > 0) {
						foreach ( $TAB_EXPLODE as $vf ) {
							if ($vf != '') {
								$TAB_SELECTED_FINITION_ELEMENT [] = $vf;
							}
						}
					}
				}
				// $TAB_SELECTED_FACONNAGE_ELEMENT
				// $e=new HdElementsQuote();
				$tfaconnageSelect = $e->getTxtfaconnageselect ();
				if (! in_array ( $tfaconnageSelect, array ( 'AUTRE', 'SANS' )) && $tfaconnageSelect != '') {
					$TAB_EXPLODE = explode ( ';', $tfaconnageSelect );
					if (count ( $TAB_EXPLODE ) > 0) {
						foreach ( $TAB_EXPLODE as $vf ) {
							if ($vf != '') {
								$TAB_SELECTED_FACONNAGE_ELEMENT [] = $vf;
							}
						}
					}
				}
			}
		}
		
		$viewModel = new ViewModel ( array (
			'number' => $number,
			'e' => $e,
			'elconf' => $elconf,
			'TAB_CONFIGURED_FORMATS' => $TAB_CONFIGURED_FORMATS,
			'TAB_CONFIGURED_FORMATS_OUVERT' => $TAB_CONFIGURED_FORMATS_OUVERT,
			'TAB_CONFIGURED_IMPRESSIONS' => $TAB_CONFIGURED_IMPRESSIONS,
			'TAB_CONFIGURED_FACONNAGES' => $TAB_CONFIGURED_FACONNAGES,
			'TAB_CONFIGURED_FINITIONS' => $TAB_CONFIGURED_FINITIONS,
			'TAB_CONFIGURED_NBPAGES' => $TAB_CONFIGURED_NBPAGES,
			'DEFAULT_ID_CONFIGURED_PAPER' => $DEFAULT_ID_CONFIGURED_PAPER,
			'manageFormatOuvert' => $manageFormatOuvert,
			'autorizedModifNbPli' => $autorizedModifNbPli,
			'isActiveNbPage' => $isActiveNbPage,
			'TAB_SELECTED_IMPRESSION_ELEMENT' => $TAB_SELECTED_IMPRESSION_ELEMENT,
			'TAB_SELECTED_FINITION_ELEMENT' => $TAB_SELECTED_FINITION_ELEMENT,
			'TAB_SELECTED_FACONNAGE_ELEMENT' => $TAB_SELECTED_FACONNAGE_ELEMENT 
		));
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function formdevisprocessingV2Action() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = true;
		$tools_id_devis = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// error_log ( print_r ( $data_posted, true ) );
			// var_dump ( $data_posted );
			// die ();
			
			$authenticationService = new AuthenticationService ();
			$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
			$loggedUser = $authenticationService->getIdentity ();
			
			//IS_VARIANTE == 1 ===> NOUVELLE VARIANTE
			$IS_VARIANTE = (isset ( $data_posted ["IS_VARIANTE"] )) ? $data_posted ["IS_VARIANTE"] : 0;
			$DEVIS_QUOTENUMBER = (isset ( $data_posted ["DEVIS_QUOTENUMBER"] )) ? $data_posted ["DEVIS_QUOTENUMBER"] : '';
			$DEVIS_VARNUMBER='';
			if ($DEVIS_QUOTENUMBER>0){
				$DEVIS_VARNUMBER = $admin_tools->getQuoteVarNumber($DEVIS_QUOTENUMBER);
			}
			
			$idDevis = $data_posted ["DEVIS_ID"];
			$idUser = null;
			
			if ($idDevis == 0) {
				// user qui a fait le devis
				$idUser = $loggedUser->getIduser ();
			}
			$typeEmballage = (isset ( $data_posted ["OPTION_CHOICE_PACKING_RFQ"] )) ? $data_posted ["OPTION_CHOICE_PACKING_RFQ"] : 0;
			$qteglobal = null;
			if ($typeEmballage == 1) {
				// EMBALLAGE AU MIEUX
				$qteglobal = (isset ( $data_posted ["DEVIS_EMBALLAGE_QTE_GLOBAL_1"] )) ? $data_posted ["DEVIS_EMBALLAGE_QTE_GLOBAL_1"] : null;
			} elseif ($typeEmballage == 2) {
				// EMBALLAGE IMPOSE
				$qteglobal = (isset ( $data_posted ["DEVIS_EMBALLAGE_QTE_GLOBAL_2"] )) ? $data_posted ["DEVIS_EMBALLAGE_QTE_GLOBAL_2"] : null;
			}
			
			/**
			 * Les assemblages multiselect
			 */
			$txtAssembSelect = '';
			$isSelectAutreAssemblage = $isSelectSansAssemblage = 0;
			$tabAssemblageSelect = (isset ( $data_posted ["DEVIS_SELECT_TXT_ASSEMBLAGE"] )) ? $data_posted ["DEVIS_SELECT_TXT_ASSEMBLAGE"] : null;
			if (count ( $tabAssemblageSelect ) > 0) {
				foreach ( $tabAssemblageSelect as $v ) {
					if ($v == 'AUTRE') {
						$isSelectAutreAssemblage = 1;
					} elseif ($v == 'SANS') {
						$isSelectSansAssemblage = 1;
					} else {
						// error_log(print_r(md5($v),true));
						$rField = '';
						if (isset ( $data_posted ['TAB_REQUIRED_FIELDS'] )) {
							if (isset ( $data_posted ['TAB_REQUIRED_FIELDS'] [md5 ( $v )] )) {
								$rField = ': ' . $data_posted ['TAB_REQUIRED_FIELDS'] [md5 ( $v )];
							}
						}
						
						$txtAssembSelect .= $v . $rField . ';';
					}
				}
			}
			// error_log(print_r($txtAssembSelect,true));
			// die();
			
			if ($isSelectAutreAssemblage == 1) {
				$txtAssembSelect = 'AUTRE';
			} elseif ($isSelectSansAssemblage == 1) {
				$txtAssembSelect = 'SANS';
			}
			
			/**
			 * Les finitions global multiselect
			 */
			$txtFinSelect = '';
			$isSelectAutreFin = $isSelectSansFin = 0;
			$tabFinSelect = (isset ( $data_posted ["DEVIS_SELECT_TXT_FININITION_GLOBAL"] )) ? $data_posted ["DEVIS_SELECT_TXT_FININITION_GLOBAL"] : null;
			if (count ( $tabFinSelect ) > 0) {
				foreach ( $tabFinSelect as $v ) {
					if ($v == 'AUTRE') {
						$isSelectAutreFin = 1;
					} elseif ($v == 'SANS') {
						$isSelectSansFin = 1;
					} else {
						
						$rField = '';
						if (isset ( $data_posted ['TAB_REQUIRED_FIELDS'] )) {
							if (isset ( $data_posted ['TAB_REQUIRED_FIELDS'] [md5 ( $v )] )) {
								$rField = ': ' . $data_posted ['TAB_REQUIRED_FIELDS'] [md5 ( $v )];
							}
						}
						
						$txtFinSelect .= $v . $rField . ';';
					}
				}
			}
			if ($isSelectAutreFin == 1) {
				$txtFinSelect = 'AUTRE';
			} elseif ($isSelectSansFin == 1) {
				$txtFinSelect = 'SANS';
			}
			
			$DEVIS_TYPE_PRODUIT = (isset ( $data_posted ["DEVIS_TYPE_PRODUIT"] )) ? $data_posted ["DEVIS_TYPE_PRODUIT"] : null;
			
			$comName=(isset ( $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] )) ? $data_posted ["DEVIS_CUSTOMER_MARGIN_CODE"] : Null;
			$comCode=(isset ( $data_posted ["DEVIS_COMMERCIAL_CODE"] )) ? $data_posted ["DEVIS_COMMERCIAL_CODE"] : Null;
				
			$idClient=(isset ( $data_posted ["DEVIS_CLIENT"] )) ? $data_posted ["DEVIS_CLIENT"] : Null;
			if ($idClient>0){
				$tR=$admin_tools->getRepresentativeCodeByIdclient($idClient);
				if (count($tR)>0){
					$comCode=$tR[0];
					$comName=$tR[1];
				}
			}
			
			$DEVIS_URGENT = (isset ( $data_posted ["DEVIS_URGENT"] )) ? $data_posted ["DEVIS_URGENT"] : 0;
			$DEVIS_QTES_VARIANTES = (isset ( $data_posted ["DEVIS_QTES_VARIANTES"] )) ? $data_posted ["DEVIS_QTES_VARIANTES"] : null;
			
			$DEVIS_SELECT_QUANTITIES=(isset ( $data_posted ["DEVIS_SELECT_QUANTITIES"] )) ? $data_posted ["DEVIS_SELECT_QUANTITIES"] : null;
			$DEVIS_QUANTITE = (isset ( $data_posted ["DEVIS_QUANTITE"] )) ? $data_posted ["DEVIS_QUANTITE"] : null;
			
			$pv=(isset ( $data_posted ["DEVIS_PRIX_PROPOSE"] )) ? $data_posted ["DEVIS_PRIX_PROPOSE"] : null;
			$pao=(isset ( $data_posted ["DEVIS_PRIX_PAO"] )) ? $data_posted ["DEVIS_PRIX_PAO"] : null;
			
			$idProductQuote=(isset ( $data_posted ["DEVIS_ID_PRODUIT_QUOTE"] )) ? $data_posted ["DEVIS_ID_PRODUIT_QUOTE"] : null;
			$currency_id=(isset ( $data_posted ["DEVIS_CURRENCY_ID"] ) && ! empty ( $data_posted ["DEVIS_CURRENCY_ID"] )) ? $data_posted ["DEVIS_CURRENCY_ID"] : null;
			
			$data_devis = array (
					"ID" => $idDevis,
					
					"IS_VARIANTE" => $IS_VARIANTE,
					"DEVIS_QUOTENUMBER" => $DEVIS_QUOTENUMBER,
					"DEVIS_VARNUMBER" => $DEVIS_VARNUMBER,
					
					"DEVIS_DATE_CREATION" => ($idDevis == 0) ? new \DateTime () : null,
					"DEVIS_DATE_UPDATE" => ($idDevis > 0) ? new \DateTime () : null,
					"DEVIS_CLIENT" => (isset ( $data_posted ["DEVIS_CLIENT"] )) ? $data_posted ["DEVIS_CLIENT"] : Null,
					"DEVIS_CONTACT" => (isset ( $data_posted ["DEVIS_CONTACT"] )) ? $data_posted ["DEVIS_CONTACT"] : null,
					"DEVIS_PAS_ENVOI_AUTO" => (isset ( $data_posted ["DEVIS_PAS_ENVOI_AUTO"] )) ? $data_posted ["DEVIS_PAS_ENVOI_AUTO"] : 0,
					"DEVIS_CONTACT_AUTRE" => (isset ( $data_posted ["DEVIS_CONTACT_AUTRE"] )) ? $data_posted ["DEVIS_CONTACT_AUTRE"] : null,
					"DEVIS_TYPE_PRODUIT" => $DEVIS_TYPE_PRODUIT, // FAMILLE
					"DEVIS_ID_PRODUIT_QUOTE" => $idProductQuote, // PRODUIT
					"DEVIS_TITRE" => (isset ( $data_posted ["DEVIS_TITRE"] )) ? $data_posted ["DEVIS_TITRE"] : null,
					
					"DEVIS_SELECT_NB_MODELES" => (isset ( $data_posted ["DEVIS_SELECT_NB_MODELES"] )) ? $data_posted ["DEVIS_SELECT_NB_MODELES"] : null,
					"DEVIS_AUTRE_NB_MODELES" => (isset ( $data_posted ["DEVIS_AUTRE_NB_MODELES"] )) ? $data_posted ["DEVIS_AUTRE_NB_MODELES"] : null,
					
					"DEVIS_SELECT_QUANTITIES" => $DEVIS_SELECT_QUANTITIES,
					"DEVIS_QUANTITE" => $DEVIS_QUANTITE,
					"DEVIS_VAR_QUANTITIES" => $DEVIS_QTES_VARIANTES,
					"DEVIS_DELAI" => (isset ( $data_posted ["DEVIS_DELAI"] )) ? $data_posted ["DEVIS_DELAI"] : null,
					"DEVIS_CONTACT_EMAIL" => (isset ( $data_posted ["DEVIS_CONTACT_EMAIL"] )) ? $data_posted ["DEVIS_CONTACT_EMAIL"] : null,
					"DEVIS_CONTACT_TEL" => (isset ( $data_posted ["DEVIS_CONTACT_TEL"] )) ? $data_posted ["DEVIS_CONTACT_TEL"] : null,
					"DEVIS_CONTACT_MOBILE" => (isset ( $data_posted ["DEVIS_CONTACT_MOBILE"] )) ? $data_posted ["DEVIS_CONTACT_MOBILE"] : null,
					"DEVIS_DESCRIPTION" => (isset ( $data_posted ["DEVIS_DESCRIPTION"] )) ? $data_posted ["DEVIS_DESCRIPTION"] : null,
					"DEVIS_PAO_OPTION" => (isset ( $data_posted ["DEVIS_PAO_OPTION"] )) ? $data_posted ["x"] : null,
					"DEVIS_TXT_PREPRESS_PAO" => (isset ( $data_posted ["DEVIS_TXT_PREPRESS_PAO"] )) ? $data_posted ["DEVIS_TXT_PREPRESS_PAO"] : null,
					"DEVIS_TXT_EMBALLAGE" => (isset ( $data_posted ["DEVIS_TXT_EMBALLAGE"] )) ? $data_posted ["DEVIS_TXT_EMBALLAGE"] : null,
					"DEVIS_TXT_EXPEDITION" => (isset ( $data_posted ["DEVIS_TXT_EXPEDITION"] )) ? $data_posted ["DEVIS_TXT_EXPEDITION"] : null,
					
					// "DEVIS_SELECT_TXT_ASSEMBLAGE" => (isset ( $data_posted ["DEVIS_SELECT_TXT_ASSEMBLAGE"] )) ? $data_posted ["DEVIS_SELECT_TXT_ASSEMBLAGE"] : null,
					"DEVIS_SELECT_TXT_ASSEMBLAGE" => $txtAssembSelect,
					"DEVIS_SELECT_TXT_FININITION_GLOBAL" => $txtFinSelect,
					"DEVIS_TXT_ASSEMBLAGE" => (isset ( $data_posted ["DEVIS_TXT_ASSEMBLAGE"] )) ? $data_posted ["DEVIS_TXT_ASSEMBLAGE"] : null,
					"DEVIS_TXT_REM_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_REM_GENERAL"] )) ? $data_posted ["DEVIS_TXT_REM_GENERAL"] : null,
					
					"DEVIS_TXT_FACONNAGE_FIN_GENERAL" => (isset ( $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] )) ? $data_posted ["DEVIS_TXT_FACONNAGE_FIN_GENERAL"] : null,
					
					"DEVIS_PRIX_PROPOSE" => $pv,
					"DEVIS_PRIX_PAO" => $pao,
					"DEVIS_PRIX_FOURNISSEUR" => (isset ( $data_posted ["DEVIS_PRIX_FOURNISSEUR"] )) ? $data_posted ["DEVIS_PRIX_FOURNISSEUR"] : null,
					"DEVIS_PRIX_VALIDE" => (isset ( $data_posted ["DEVIS_PRIX_VALIDE"] )) ? $data_posted ["DEVIS_PRIX_VALIDE"] : null,
					
					"DEVIS_DATE_EXPIRATION" => (isset ( $data_posted ["DEVIS_DATE_EXPIRATION"] )) ? new \DateTime ( $data_posted ["DEVIS_DATE_EXPIRATION"] ) : Null,
					"DEVIS_CONDITIONS_PAIEMENT" => (isset ( $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] )) ? $data_posted ["DEVIS_CONDITIONS_PAIEMENT"] : Null,
					
					"DEVIS_TXT_ADRESSE_FACTURATION_1" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_1"] : Null,
					"DEVIS_TXT_ADRESSE_FACTURATION_2" => (isset ( $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] )) ? $data_posted ["DEVIS_TXT_ADRESSE_FACTURATION_2"] : Null,
					"DEVIS_CP_FACTURATION" => (isset ( $data_posted ["DEVIS_CP_FACTURATION"] )) ? $data_posted ["DEVIS_CP_FACTURATION"] : Null,
					"DEVIS_CITY_FACTURATION" => (isset ( $data_posted ["DEVIS_CITY_FACTURATION"] )) ? $data_posted ["DEVIS_CITY_FACTURATION"] : Null,
					"DEVIS_TXT_PRECISIONS" => (isset ( $data_posted ["DEVIS_TXT_PRECISIONS"] )) ? $data_posted ["DEVIS_TXT_PRECISIONS"] : Null,
					
					"DEVIS_SELECT_TYPE_TRANSPORT" => (isset ( $data_posted ["DEVIS_SELECT_TYPE_TRANSPORT"] )) ? $data_posted ["DEVIS_SELECT_TYPE_TRANSPORT"] : Null,
					"DEVIS_PROJECT_MANAGER_ID" => (isset ( $data_posted ["DEVIS_PROJECT_MANAGER_ID"] )) ? $data_posted ["DEVIS_PROJECT_MANAGER_ID"] : Null,
					"DEVIS_CUSTOMER_MARGIN_CODE" => $comName,
					"DEVIS_COMMERCIAL_CODE" => $comCode,
					"DEVIS_USER" => $idUser,
					"DEVIS_URGENT" => $DEVIS_URGENT,
					"DEVIS_STATUS" => ($idDevis == 0) ? $admin_tools::DEVIS_ENREGISTRE : null,
					
					"DEVIS_TYPE_EMBALLAGE" => $typeEmballage,
					"DEVIS_QTE_GLOBAL_EMBALLAGE" => $qteglobal,
			        "DEVIS_CURRENCY_ID" => $currency_id
			);
			$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
			
			if ($tools_id_devis > 0) {
				
				$isGenericProduct=0;
				if ($idProductQuote>0){
					$product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProductQuote );
					if ($product!=null){
						$isGenericProduct=$product->getIsgeneric();
					}
				}
				
				$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $tools_id_devis );
				if ($q && $isGenericProduct!=1) {
					$ELEMENTS = (isset ( $data_posted ["DEVIS_ELEMENT"] )) ? $data_posted ["DEVIS_ELEMENT"] : null;
					// var_dump($ELEMENTS);
					
					//Si produit générique j'enregistre pas les élements
					
					
					//$idFamilyGeneric=$admin_tools->getIdFamilyByCode('GENERIC');
					
					//if (count ( $ELEMENTS ) > 0 && $q->getIdfkfamilyproduct()!=$idFamilyGeneric) {
					if (count ( $ELEMENTS ) > 0 && $isGenericProduct!=1) {
						foreach ( $ELEMENTS as $E ) {
							$idElement = 0;
							if ($idDevis > 0) {
								$idElement = $E ['ID'];
							}
							/**
							 * Les impressions multiselect
							 */
							$txtPrintSelect = '';
							$isSelectAutrePrint = 0;
							$tabPrintSelect = (isset ( $E ["IMPRESSION_SELECT"] )) ? $E ["IMPRESSION_SELECT"] : null;
							if (count ( $tabPrintSelect ) > 0) {
								foreach ( $tabPrintSelect as $v ) {
									if ($v == 'AUTRE') {
										$isSelectAutrePrint = 1;
									} else {
										$txtPrintSelect .= $v . ';';
									}
								}
							}
							if ($isSelectAutrePrint == 1) {
								$txtPrintSelect = 'AUTRE';
							}
							
							/**
							 * Les finitions multiselect
							 */
							$txtFinitionSelect = '';
							$isSelectAutreFin = $isSelectSansFin = 0;
							$tabFinitionSelect = (isset ( $E ["FINITION_SELECT"] )) ? $E ["FINITION_SELECT"] : null;
							if (count ( $tabFinitionSelect ) > 0) {
								foreach ( $tabFinitionSelect as $v ) {
									if ($v == 'AUTRE') {
										$isSelectAutreFin = 1;
									} elseif ($v == 'SANS') {
										$isSelectSansFin = 1;
									} else {
										$txtFinitionSelect .= $v . ';';
									}
								}
							}
							if ($isSelectAutreFin == 1) {
								$txtFinitionSelect = 'AUTRE';
							} elseif ($isSelectSansFin == 1) {
								$txtFinitionSelect = 'SANS';
							}
							/**
							 * Les façonnages multiselect
							 */
							$txtFaconnageSelect = '';
							$isSelectAutreFaconnage = $isSelectSansFaconnage = 0;
							$tabFaconnageSelect = (isset ( $E ["FACONNAGE_SELECT"] )) ? $E ["FACONNAGE_SELECT"] : null;
							if (count ( $tabFaconnageSelect ) > 0) {
								foreach ( $tabFaconnageSelect as $v ) {
									if ($v == 'AUTRE') {
										$isSelectAutreFaconnage = 1;
									} elseif ($v == 'SANS') {
										$isSelectSansFaconnage = 1;
									} else {
										$txtFaconnageSelect .= $v . ';';
									}
								}
							}
							if ($isSelectAutreFaconnage == 1) {
								$txtFaconnageSelect = 'AUTRE';
							} elseif ($isSelectSansFaconnage == 1) {
								$txtFaconnageSelect = 'SANS';
							}
							
							$data_element_devis = array (
									"ID" => $idElement,
									"ELEMENT_TITRE" => (isset ( $E ["TITRE"] )) ? $E ["TITRE"] : Null,
									"ELEMENT_FORMAT_SELECT" => (isset ( $E ["FORMAT_SELECT"] )) ? $E ["FORMAT_SELECT"] : null,
									"ELEMENT_FORMAT" => (isset ( $E ["FORMAT"] )) ? $E ["FORMAT"] : null,
									// "ELEMENT_IMPRESSION_SELECT" => (isset ( $E ["IMPRESSION_SELECT"] )) ? $E ["IMPRESSION_SELECT"] : null,
									"ELEMENT_IMPRESSION_SELECT" => $txtPrintSelect,
									"ELEMENT_IMPRESSION" => (isset ( $E ["IMPRESSION"] )) ? $E ["IMPRESSION"] : null,
									"ELEMENT_SUPPORT" => (isset ( $E ["SUPPORT"] )) ? $E ["SUPPORT"] : null,
									"ELEMENT_GRAMMAGE" => (isset ( $E ["GRAMMAGE"] )) ? $E ["GRAMMAGE"] : null,
									"ELEMENT_AUTRE_SUPPORT" => (isset ( $E ["AUTRE_SUPPORT"] )) ? $E ["AUTRE_SUPPORT"] : null,
									// "ELEMENT_FACONNAGE_SELECT" => (isset ( $E ["FACONNAGE_SELECT"] )) ? $E ["FACONNAGE_SELECT"] : null,
									"ELEMENT_FACONNAGE_SELECT" => $txtFaconnageSelect,
									"ELEMENT_FACONNAGE" => (isset ( $E ["FACONNAGE"] )) ? $E ["FACONNAGE"] : null,
									// "ELEMENT_FINITION_SELECT" => (isset ( $E ["FINITION_SELECT"] )) ? $E ["FINITION_SELECT"] : null,
									"ELEMENT_FINITION_SELECT" => $txtFinitionSelect,
									"ELEMENT_FINITION" => (isset ( $E ["FINITION"] )) ? $E ["FINITION"] : null,
									"ELEMENT_DESC_SELECT" => (isset ( $E ["DESC_SELECT"] )) ? $E ["DESC_SELECT"] : null,
									"ELEMENT_DESC" => (isset ( $E ["DESC"] )) ? $E ["DESC"] : null,
									"ELEMENT_ID_CONFIGURED_ELEMENT" => (isset ( $E ["ID_CONFIGURED_ELEMENT"] )) ? $E ["ID_CONFIGURED_ELEMENT"] : null,
									// Nb pli et format ouvert
									"ELEMENT_NB_PLI" => (isset ( $E ["NB_PLI"] )) ? $E ["NB_PLI"] : null,
									"ELEMENT_FORMAT_OUVERT_SELECT" => (isset ( $E ["FORMAT_OUVERT_SELECT"] )) ? $E ["FORMAT_OUVERT_SELECT"] : null,
									"ELEMENT_FORMAT_OUVERT" => (isset ( $E ["FORMAT_OUVERT"] )) ? $E ["FORMAT_OUVERT"] : null,
									"QUOTE" => $q 
							);
							//if ($DEVIS_TYPE_PRODUIT != 120) { // Si produit générique j'enregistre pas les élements
								$tools_id_element = $admin_tools->manageQuoteElements ( $data_element_devis );
							//}
						}
					}
				}
				
				// Supprimer les emballages du devis
				$tools_success = $admin_tools->deletePackingsQuote ( $tools_id_devis );
				// AJOUT DES EMBALLAGES
				if ($typeEmballage > 0 && $isGenericProduct!=1) {
					if ($qteglobal > 0) {
						if ($typeEmballage == 1) {
							// EMBALLAGE AU MIEUX
							if (isset ( $data_posted ["DEVIS_EMBALLAGE_CHECKBOX_1"] )) {
								$tabGroupsEmballage = $data_posted ["DEVIS_EMBALLAGE_CHECKBOX_1"] [1];
								if (count ( $tabGroupsEmballage ) > 0) {
									foreach ( $tabGroupsEmballage as $idTg ) {
										$data_packing = array (
												'ID' => 0,
												'typeEmballage' => $typeEmballage,
												'idGroupeEmballage' => $idTg,
												'qteEmballageImpos' => null,
												'idQuote' => $tools_id_devis 
										);
										$tools_id_pk = $admin_tools->manageEmballageQuote ( $data_packing );
									}
								}
							}
						} elseif ($typeEmballage == 2) {
							// EMBALLAGE IMPOSE
							if (isset ( $data_posted ["DEVIS_EMBALLAGE_CHECKBOX_2"] )) {
								$tabGroupsEmballage = $data_posted ["DEVIS_EMBALLAGE_CHECKBOX_2"];
								if (count ( $tabGroupsEmballage ) > 0) {
									foreach ( $tabGroupsEmballage as $k => $idTg ) {
										if (isset ( $data_posted ["DEVIS_EMBALLAGE_QTE_IMPOSE"] )) {
											$qteEmballageImpos = $data_posted ["DEVIS_EMBALLAGE_QTE_IMPOSE"] [$k];
											if ($qteEmballageImpos > 0) {
												$data_packing = array (
														'ID' => 0,
														'typeEmballage' => $typeEmballage,
														'idGroupeEmballage' => $idTg,
														'qteEmballageImpos' => $qteEmballageImpos,
														'idQuote' => $tools_id_devis 
												);
												$tools_id_pk = $admin_tools->manageEmballageQuote ( $data_packing );
											}
										}
									}
								}
							}
						}
					}
				}
				
				// ENREGISTRER UN EVENEMENT
				$quoteNumber = $q->getQuotenumber ();
				$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
				$typeEvent = 'CREATION_DEVIS';
				$contentEvent = 'Devis n° ' . $quoteNumber . ' crée avec succès par ' . $nameUser;
				if ($idDevis > 0) {
					$typeEvent = 'MODIFICATION_DEVIS';
					$contentEvent = 'Devis n° ' . $quoteNumber . ' mis à jour avec succès par ' . $nameUser;
				}
				$data_event = array (
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime (),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_DEVIS' => $tools_id_devis,
					'EVENT_ID_USER' => $loggedUser->getIduser () 
				);
				$tools_id_event = $admin_tools->manageEvents ( $data_event );
				// Ajouter une notification systeme
				if ($idDevis == 0) {
					$contentNotif = 'Devis n° ' . $quoteNumber . ' crée par ' . $nameUser;
					$data_notifications = array (
							'ID' => 0,
							'NOTIF_DATE' => new \DateTime (),
							'NOTIF_TYPE' => $typeEvent,
							'NOTIF_TEXT' => $contentNotif,
							'NOTIF_ID_QUOTE' => $tools_id_devis 
					);
					$tools_id_notif = $admin_tools->manageNotifications ( $data_notifications );
					if ($tools_id_notif != null) {
						// Ranks concernée
						$s = $admin_tools->addNotifUsers ( $tools_id_notif, array (
								3,
								6 
						) );
					}
				}
				
				//Insérer la quantité par default dans la table quantité des variantes cas de creation devis ET MODIFS
				if ($idDevis == 0){
					$qte=($DEVIS_SELECT_QUANTITIES>0)?$DEVIS_SELECT_QUANTITIES:$DEVIS_QUANTITE;
					$id_qtvar=0;
					//new HdQtesVars();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array ('qv.id') )->from ( 'Admin\Entity\HdQtesVars', 'qv' )
					->where ( 'qv.qte = :qte' )->setParameter ( 'qte', $qte )
					->andWhere ( 'qv.iddevis = :iddevis' )->setParameter ( 'iddevis', $tools_id_devis );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0){
						$id_qtvar=$rs[0]['id'];
					}
						
					$data_qv = array (
							"ID" => $id_qtvar,
							"qte" => $qte,
							"pv" => $pv,
							"pao" => $pao,
							"iddevis" => $tools_id_devis,
					
					);
					$tools_idqte = $admin_tools->manageQteVar ( $data_qv );
				}
				//Creation des variantes en process background juste enregistrement pour process DEVIS_QTES_VARIANTES
				if (isset($DEVIS_QTES_VARIANTES) && !empty($DEVIS_QTES_VARIANTES)){
					$tabQtesVariantes=explode(',', $DEVIS_QTES_VARIANTES);
					if (count($tabQtesVariantes)>0){
						$admin_tools->processQuoteVariantes($tabQtesVariantes, $data_devis, $tools_id_devis);
					}
				}
				
			}
		}
		$responseJson = array (
				'success' => $success,
				'title' => $title,
				'message' => $message,
				'id' => $tools_id_devis 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	/**
	 * La configuration des elements
	 */
	public function getConfiguredTgElementsForSelectAction() {
		$idElementConfigure = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$admin_tools = $this->AdminTools ();
		
		// type= 1 format
		// type= 2 impression
		// type= 3 faconnage
		// type= 4 finition
		// type= 5 nbpage
		
		$elconf = null;
		$TAB_CONFIGURED_FORMATS = $TAB_CONFIGURED_IMPRESSIONS = $TAB_CONFIGURED_FACONNAGES = $TAB_CONFIGURED_FINITIONS = $TAB_CONFIGURED_NBPAGES = array ();
		if ($idElementConfigure > 0) {
			$TAB = $admin_tools->getConfigsElement ( $idElementConfigure );
			// FORMATS
			$TAB_CONFIGURED_FORMATS = $TAB ['HD_FORMAT'];
			// IMPRESSION
			$TAB_CONFIGURED_IMPRESSIONS = $TAB ['HD_PRINT'];
			// FACONNAGE
			$TAB_CONFIGURED_FACONNAGES = $TAB ['HD_FACONNAGE'];
			// FINITION
			$TAB_CONFIGURED_FINITIONS = $TAB ['HD_FINITION'];
			// NBPAGES
			$TAB_CONFIGURED_NBPAGES = $TAB ['HD_PAGE'];
		}
		$json = array ();
		if ($type == 1) {
			if (count ( $TAB_CONFIGURED_FORMATS ) > 0) {
				foreach ( $TAB_CONFIGURED_FORMATS as $k => $v ) {
					$json ['"' . $v ['valeur'] . '"'] = $v ['valeur'];
				}
			}
		} else if ($type == 2) {
			if (count ( $TAB_CONFIGURED_IMPRESSIONS ) > 0) {
				foreach ( $TAB_CONFIGURED_IMPRESSIONS as $k => $v ) {
					$json ['"' . $v ['valeur'] . '"'] = $v ['valeur'];
				}
			}
		} else if ($type == 3) {
			if (count ( $TAB_CONFIGURED_FACONNAGES ) > 0) {
				foreach ( $TAB_CONFIGURED_FACONNAGES as $k => $v ) {
					$json ['"' . $v ['valeur'] . '"'] = $v ['valeur'];
				}
			}
		} else if ($type == 4) {
			if (count ( $TAB_CONFIGURED_FINITIONS ) > 0) {
				foreach ( $TAB_CONFIGURED_FINITIONS as $k => $v ) {
					$json ['"' . $v ['valeur'] . '"'] = $v ['valeur'];
				}
			}
		} else if ($type == 5) {
			if (count ( $TAB_CONFIGURED_NBPAGES ) > 0) {
				foreach ( $TAB_CONFIGURED_NBPAGES as $k => $v ) {
					$json ['"' . $v ['valeur'] . '"'] = $v ['valeur'];
				}
			}
		}
		$json ['"AUTRE"'] = 'Autre';
		echo json_encode ( $json );
		exit ();
	}

	public function getDefaultConfiguredTgElementsAction() {
		$idElementConfigure = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$admin_tools = $this->AdminTools ();
		// type= 1 format
		// type= 2 impression
		// type= 3 faconnage
		// type= 4 finition
		// type= 5 nbpage
		$elconf = null;
		$DEFAULT_CONFIGURED_VALUE = '';
		if ($idElementConfigure > 0) {
			if ($type == 1) {
				$code = 'HD_FORMAT';
			} else if ($type == 2) {
				$code = 'HD_PRINT';
			} else if ($type == 3) {
				$code = 'HD_FACONNAGE';
			} else if ($type == 4) {
				$code = 'HD_FINITION';
			} else if ($type == 5) {
				$code = 'HD_PAGE';
			}
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkelement = :idfkelement' )->setParameter ( 'idfkelement', $idElementConfigure )->andWhere ( 'g.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'g.isdefaultvalue = :isdefaultvalue' )->setParameter ( 'isdefaultvalue', 1 );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					$DEFAULT_CONFIGURED_VALUE = $row->getIdfktg ()->getValeur ();
				}
			}
		}
		return new JsonModel ( array (
				'DEFAULT_VALUE' => $DEFAULT_CONFIGURED_VALUE 
		) );
		exit ();
	}

	/**
	 * Télécharger les documents attachées
	 * Download
	 */
	public function downloadFileAction() {
		
		$idFile = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$config = $this->getServiceLocator ()->get ( 'config' );
		$root_dir = $config ['tools_config'] ['ROOT_DIR'];
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdFilesQuote', $idFile );
		// $f = new HdFilesQuote();ROOT_DIR
		$filename = $root_dir . 'public/' . base64_decode ( $f->getFilepath () );
		//echo $filename;
		if ($filename!='' && $f!=null) {
			//echo 'okkkk -> '.$filename;
			header ( 'Content-Description: File Transfer' );
			header ( 'Content-Type: application/octet-stream' );
			header ( 'Content-Disposition: attachment; filename=' . $f->getFilename () );
			header ( 'Content-Transfer-Encoding: binary' );
			header ( 'Expires: 0' );
			header ( 'Cache-Control: must-revalidate' );
			header ( 'Pragma: public' );
			header ( 'Content-Length: ' . filesize ( $filename ) ); // $file));
			ob_clean ();
			flush ();
			// readfile($file);
			readfile ( $filename );
			exit ();
		}
		exit ();
	}
	/**
	 * get_global_config_tg_produit_for_select
	 * t = 1 => quantité
	 * t = 2 => modèles
	 * t = 3 => assemblage
	 */
	public function getGlobalConfigTgProduitForSelectAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$product = null;
		if ($idProduit > 0) {
			$product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
		}
		
		$json = array ();
		// if ($idProduit > 0) {
		if ($type == 1) {
			// Congiguration des qtes code=HD_QTE table hd_line_tg
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_QTE' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
			
			$json ['"AUTRE"'] = 'Autre';
		} elseif ($type == 2) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_MODEL' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
			
			$json ['"SANS"'] = 'Sans modèles';
			$json ['"AUTRE"'] = 'Autre';
		} elseif ($type == 3) {
			
			// Congiguration des assemblages code=HD_G_ASSEMBLAGE table hd_line_tg
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
			$a = 1;
			if ($product != null) {
				$a = $product->getIsshowautreassemblagefaconnange ();
			}
			if ($a == 1) {
				$json ['"AUTRE"'] = 'Autre';
			}
		} elseif ($type == 4) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_TRANSPORT' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
			
			$json ['"SANS"'] = 'Sans transport';
		} elseif ($type == 12) {
			
			// Congiguration des finitions code=HD_G_FINITION table hd_line_tg
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_FINITION' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
			$a = 1;
			if ($product != null) {
				$a = $product->getIsshowautrefinition ();
			}
			if ($a == 1) {
				$json ['"AUTRE"'] = 'Autre';
			}
		} elseif ($type == 13) {
			
			// Congiguration des PAO code=HD_PAO table hd_line_tg
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_PAO' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$json ['"' . $row->getIdfktg ()->getValeur () . '"'] = $row->getIdfktg ()->getValeur ();
				}
			}
		}
		// }
		echo json_encode ( $json );
		exit ();
	}

	/**
	 * Export des devis
	 */
	public function exportDevisAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$tools = $this->StatistiquesTools ();
		if ($request->isPost ()) {
			
			$data_posted = $request->getPost ();
			$tab_champsSelection = $data_posted ['champsSelection'];
			
			$headerXls = array ();
			// 'ID',
			// 'N° DEVIS',
			// 'DATE CREATION',
			// 'CLIENT',
			// "TITRE",
			// "QUANTITE",
			// "INFOS",
			// "FOURNISSEUR",
			// "PRIX PROPOSE",
			// "PRIX PAO",
			// "PRIX ACHAT",
			// "PRIX VALIDE",
			// "CA MYHD",
			// "DEVISEUR",
			// "CAHRGE D'AFFAIRE",
			// "ETAT"
			
			(in_array ( 0, $tab_champsSelection )) ? $headerXls [] = 'ID' : '';
			(in_array ( 1, $tab_champsSelection )) ? $headerXls [] = 'N° DEVIS' : '';
			(in_array ( 2, $tab_champsSelection )) ? $headerXls [] = 'DATE CREATION' : '';
			(in_array ( 3, $tab_champsSelection )) ? $headerXls [] = 'CLIENT' : '';
			
			(in_array ( 16, $tab_champsSelection )) ? $headerXls [] = 'CONTACT' : '';
			(in_array ( 17, $tab_champsSelection )) ? $headerXls [] = 'TEL' : '';
			
			(in_array ( 4, $tab_champsSelection )) ? $headerXls [] = 'TITRE' : '';
			(in_array ( 5, $tab_champsSelection )) ? $headerXls [] = 'QUANTITE' : '';
			(in_array ( 6, $tab_champsSelection )) ? $headerXls [] = 'INFOS' : '';
			(in_array ( 7, $tab_champsSelection )) ? $headerXls [] = 'FOURNISSEUR' : '';
			(in_array ( 8, $tab_champsSelection )) ? $headerXls [] = 'PRIX PROPOSE' : '';
			(in_array ( 9, $tab_champsSelection )) ? $headerXls [] = 'PRIX PAO' : '';
			(in_array ( 10, $tab_champsSelection )) ? $headerXls [] = 'PRIX ACHAT' : '';
			(in_array ( 11, $tab_champsSelection )) ? $headerXls [] = 'PRIX VALIDE' : '';
			(in_array ( 12, $tab_champsSelection )) ? $headerXls [] = 'CA MYHD' : '';
			$headerXls [] = 'DEVISE';
			$headerXls [] = 'PAYS';
			(in_array ( 13, $tab_champsSelection )) ? $headerXls [] = 'DEVISEUR' : '';
			(in_array ( 14, $tab_champsSelection )) ? $headerXls [] = 'CAHRGE D\'AFFAIRE' : '';
			(in_array ( 15, $tab_champsSelection )) ? $headerXls [] = 'ETAT' : '';
			
			if (count ( $data_posted ['selection'] ) > 0) {
			    $tab_total_by_devis=array();
				$totalPrixPropose = $totalPrixAchat = $totalCaMyhd = 0;
				foreach ( $data_posted ['selection'] as $id ) {
					
					$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $id );
					
					$num = $d->getQuotenumber ();
					$dateCreation = ($d->getDatecreationquote () != null) ? $d->getDatecreationquote ()->format ( 'd-m-Y H:i:s' ) : '';
					$client = $admin_tools->getNameCustomer ( $d->getIdfkclient () );
					$country = $admin_tools->getCountryCustomer ( $d->getIdfkclient () );
					$titre = $d->getQuotetitle ();
					
					$tab_infos = $admin_tools->getNbDemandesOffres ( $d->getId () );
					$nbDemandes = $tab_infos [0];
					$nbOffres = $tab_infos [1];
					
					$infos = $nbDemandes . ' demande(s) - ' . $nbOffres . ' offre(s)';
					$frs = ($d->getIdfksupplier () != null) ? $d->getIdfksupplier ()->getName () . ' (' . $d->getIdfksupplier ()->getCode () . ')' : '--';
					//currency
					$currency= $admin_tools->getCurrencyById($d->getCurrencyId());
					
					//first
					if (!array_key_exists($d->getCurrencyId(),$tab_total_by_devis))
					{
					    $tab_total_by_devis[$d->getCurrencyId()]['pv']=0;
					    $tab_total_by_devis[$d->getCurrencyId()]['caMyhd']=0;
					    $tab_total_by_devis[$d->getCurrencyId()]['pa']=0;
					}
					
					$prixPropose = ($d->getPrixpropose () != '') ? $d->getPrixpropose () : '0.00';
					$totalPrixPropose += $prixPropose;
					$tab_total_by_devis[$d->getCurrencyId()]['pv'] +=$prixPropose;
					$prixPao = ($d->getPrixpao () != '') ? $d->getPrixpao () : '0.00';
					$prixFrs = ($d->getPrixfournisseur () != '') ? $d->getPrixfournisseur () : '0.00';
					$totalPrixAchat += $prixFrs;
					$tab_total_by_devis[$d->getCurrencyId()]['pa'] +=$prixFrs;
					$prixValide = ($d->getPrixvalide () != '') ? $d->getPrixvalide () : '0.00';
					
					$caMyhd = 0;
					if ($d->getIdfksupplier () != null) {
						$idSupplier = $d->getIdfksupplier ()->getId ();
						if ($idSupplier > 0) {
							$conf = $tools->getConfigsCommissionSupplierForStats ( $idSupplier );
							if ($conf != null) {
								$data = array (
										'PV' => $prixPropose,
										'PA' => $prixFrs,
										'PAO' => $prixPao,
										'TxPVtot' => $conf ['TxPVtot'],
										'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
										'TxPA' => $conf ['TxPA'],
										'TxMgtot' => $conf ['TxMgtot'],
										'TxMghorsPAO' => $conf ['TxMghorsPAO'],
										'Fixe' => $conf ['Fixe'] 
								);
								$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
							}
						}
					}
					$totalCaMyhd += $caMyhd;
					$tab_total_by_devis[$d->getCurrencyId()]['caMyhd'] +=$caMyhd;
					$deviseur = '';
					if ($d->getIdfkuser () > 0) {
						$deviseur = $admin_tools->getNameUser ( $d->getIdfkuser () );
					}
					
					$commercial = $d->getCommercialname () . ' (' . $d->getCommercialcode () . ')';
					
					$nameContact = '';
					if ($d->getIdfkcontact () > 0) {
						$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $d->getIdfkcontact () );
						if ($contact != null) {
							// $contact=new Contact();
							$nameContact = $contact->getFirstname () . ' ' . $contact->getLastname ();
						}
					}
					
					$telContact = '';
					if ($d->getTelcontact () != '') {
						$telContact = $d->getTelcontact ();
					}
					
					$qte = $d->getQuantity ();
					if ($d->getQuantityselect () > 0) {
						$qte = $d->getQuantityselect ();
					} elseif ($d->getQuantityselect () == 'AUTRE') {
						$qte = $d->getQuantity ();
					}
					
					/*
					 * $bodyXls [] = array (
					 * //$d->getId(),
					 * //$num,
					 * //$dateCreation,
					 * //$client,
					 * //$titre,
					 * //$d->getQuantity (),
					 * //$infos,
					 * //$frs,
					 * //$prixPropose,
					 * //$prixPao,
					 * //$prixFrs,
					 * //$prixValide,
					 * //$caMyhd,
					 * //$deviseur,
					 * //$commercial,
					 * //$d->getQuotestatus ()
					 * );
					 */
					$arrayBodyXls = array ();
					
					(in_array ( 0, $tab_champsSelection )) ? $arrayBodyXls [] = $d->getId () : '';
					(in_array ( 1, $tab_champsSelection )) ? $arrayBodyXls [] = $num : '';
					(in_array ( 2, $tab_champsSelection )) ? $arrayBodyXls [] = $dateCreation : '';
					(in_array ( 3, $tab_champsSelection )) ? $arrayBodyXls [] = $client : '';
					
					(in_array ( 16, $tab_champsSelection )) ? $arrayBodyXls [] = $nameContact : '';
					(in_array ( 17, $tab_champsSelection )) ? $arrayBodyXls [] = $telContact : '';
					
					(in_array ( 4, $tab_champsSelection )) ? $arrayBodyXls [] = $titre : '';
					(in_array ( 5, $tab_champsSelection )) ? $arrayBodyXls [] = $qte : '';
					(in_array ( 6, $tab_champsSelection )) ? $arrayBodyXls [] = $infos : '';
					(in_array ( 7, $tab_champsSelection )) ? $arrayBodyXls [] = $frs : '';
					(in_array ( 8, $tab_champsSelection )) ? $arrayBodyXls [] = $prixPropose : '';
					(in_array ( 9, $tab_champsSelection )) ? $arrayBodyXls [] = $prixPao : '';
					(in_array ( 10, $tab_champsSelection )) ? $arrayBodyXls [] = $prixFrs : '';
					(in_array ( 11, $tab_champsSelection )) ? $arrayBodyXls [] = $prixValide : '';
					(in_array ( 12, $tab_champsSelection )) ? $arrayBodyXls [] = $caMyhd : '';
					$arrayBodyXls [] = $currency;
					$arrayBodyXls [] = $country;
					(in_array ( 13, $tab_champsSelection )) ? $arrayBodyXls [] = $deviseur : '';
					(in_array ( 14, $tab_champsSelection )) ? $arrayBodyXls [] = $commercial : '';
					(in_array ( 15, $tab_champsSelection )) ? $arrayBodyXls [] = $d->getQuotestatus () : '';
					
					$bodyXls [] = $arrayBodyXls;
				}
				
				$arrayBodyXls = array ();
				
				(in_array ( 0, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 1, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 2, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 3, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 16, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 17, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 4, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 5, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 6, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 7, $tab_champsSelection )) ? $arrayBodyXls [] = 'TOTAL : ' : '';
				(in_array ( 8, $tab_champsSelection )) ? $arrayBodyXls [] = $totalPrixPropose : '';
				(in_array ( 9, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 10, $tab_champsSelection )) ? $arrayBodyXls [] = $totalPrixAchat : '';
				(in_array ( 11, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 12, $tab_champsSelection )) ? $arrayBodyXls [] = $totalCaMyhd : '';
				$arrayBodyXls [] = '';
				$arrayBodyXls [] = '';
				(in_array ( 13, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 14, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 15, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				
				//$bodyXls [] = $arrayBodyXls;
				
				
				//ligne vide pour écrire total :
				$arrayBodyXls = array ();
				(in_array ( 0, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 1, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 2, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 3, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 16, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 17, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 4, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 5, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 6, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 7, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 8, $tab_champsSelection )) ? $arrayBodyXls [] = 'TOTAL : ' : '';
				(in_array ( 9, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 10, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 11, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 12, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				$arrayBodyXls [] = '';
				$arrayBodyXls [] = '';
				(in_array ( 13, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 14, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				(in_array ( 15, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				$bodyXls [] = $arrayBodyXls;
				
				//var_dump($tab_total_by_devis);exit();
				if(count($tab_total_by_devis)>0){
				    foreach ($tab_total_by_devis as $k=>$v){
				        $currencySymbol= $admin_tools->getCurrencyById($k);
				        //var_dump($v);
				        $arrayBodyXls = array ();
				        (in_array ( 0, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 1, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 2, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 3, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 16, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 17, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 4, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 5, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 6, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 7, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 8, $tab_champsSelection )) ? $arrayBodyXls [] = $v['pv'] : '';
				        (in_array ( 9, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 10, $tab_champsSelection )) ? $arrayBodyXls [] = $v['pa'] : '';
				        (in_array ( 11, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 12, $tab_champsSelection )) ? $arrayBodyXls [] = $v['caMyhd'] : '';
				        $arrayBodyXls [] = 'Total ('.$currencySymbol.')';
				        $arrayBodyXls [] = '';
				        (in_array ( 13, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 14, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        (in_array ( 15, $tab_champsSelection )) ? $arrayBodyXls [] = '' : '';
				        $bodyXls [] = $arrayBodyXls;
				    }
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

	public function changeEtatDevisAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$etatDevis = (isset ( $data_posted ['ETAT_DEVIS'] )) ? $data_posted ['ETAT_DEVIS'] : null;
			
			if (count ( $data_posted ['selection'] ) > 0 && isset ( $etatDevis )) {
				foreach ( $data_posted ['selection'] as $idDevis ) {
					$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
					$data_devis = array (
							"ID" => $idDevis,
							"DEVIS_STATUS" => $etatDevis 
					);
					$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
					// ENREGISTRER UN EVENEMENT
					$quoteNumber = $q->getQuotenumber ();
					$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
					$typeEvent = 'CHANGEMENT_ETAT_DEVIS';
					$contentEvent = 'L\'etat du devis n° ' . $quoteNumber . ' a été changer à ' . $etatDevis . ' par ' . $nameUser;
					$data_event = array (
							'ID' => 0,
							'EVENT_TYPE' => $typeEvent,
							'EVENT_DATE' => new \DateTime (),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_ID_DEVIS' => $idDevis,
							'EVENT_ID_USER' => $loggedUser->getIduser () 
					);
					$tools_id_event = $admin_tools->manageEvents ( $data_event );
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

	// resetRfq
	public function resetRfqAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$iError = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idDevis = (isset ( $data_posted ['ID_DEVIS'] )) ? $data_posted ['ID_DEVIS'] : 0;
			if (count ( $data_posted ['selection'] ) > 0 && $idDevis > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					// Changer l'etat a Envoyé
					$data_rfq = array (
							"ID" => $id,
							"RFQ_ETAT_DEMANDE" => 'Envoyé' 
					);
					$tools_id_rfq = $admin_tools->manageRfq ( $data_rfq );
					if ($tools_id_rfq > 0) {
						$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $id );
						if ($rfq->getIdfkoffreprix () != null) {
							$idOffre = $rfq->getIdfkoffreprix ()->getId ();
							if ($idOffre > 0) {
								$data_offre = array (
										"ID" => $idOffre,
										"OFFRE_ETAT" => 'En attente' 
								);
								$tools_id_offre = $admin_tools->manageOffre ( $data_offre );
							}
						}
					} else {
						$iError ++;
					}
				}
				$data_devis = array (
						"ID" => $idDevis,
						"DEVIS_RFQ_RETENU" => 0 
				);
				$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
				// Enregistrer un evenement
				$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
				$quoteNumber = $q->getQuotenumber ();
				$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
				$typeEvent = 'RENINTIALISATION_DEMANDES_OFFRES_PRIX';
				$contentEvent = 'Les demandes fournisseurs du devis n° ' . $quoteNumber . ' ont été réinitialisé par ' . $nameUser;
				$data_event = array (
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime (),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_ID_DEVIS' => $idDevis,
						'EVENT_ID_USER' => $loggedUser->getIduser () 
				);
				$tools_id_event = $admin_tools->manageEvents ( $data_event );
			}
		}
		if ($iError == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}

	public function pluploadgoodiesAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function uploadGoodiesAction() {
		$admin_tools = $this->AdminTools ();
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$success = false;
		if ($this->getRequest ()->isPost ()) {
			if (isset ( $_FILES )) {
				$tabError = array ();
				// var_dump($_FILES);
				$file_name = $_FILES ['file'] ['name'];
				$tmp_path_file = $_FILES ['file'] ['tmp_name'];
				$TAB = $admin_tools->formatMailGoodiees ( $tmp_path_file );
				// var_dump($TAB);
				// echo $TAB["COMPANY"];
				$customerName = $TAB ["COMPANY"];
				$customerName = 'EASILYPRINT';
				
				$commercialName = $commercialCode = '';
				
				$contactFirstName = $TAB ["FIRSTNAME"];
				$contactLastName = $TAB ["LASTNAME"];
				
				$contactMail = $TAB ["EMAIL"];
				$contactMail = 'chavet@ehcg.fr';
				
				$tel = $TAB ["TEL"];
				$adresse = $TAB ["ADRESS"];
				$zipCode = $TAB ["ZIPCODE"];
				$city = $TAB ["CITY"];
				$country = $TAB ["COUNTRY"];
				
				$customerid = 0;
				if (null != $customerName) {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'c.idcustomer',
							'c.representative' 
					) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer = :namecustomer' )->setParameter ( 'namecustomer', $customerName );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$customerid = $rs [0] ['idcustomer'];
						// var_dump($customerName.'=====> ID : '.$customerid);
						
						$representative = $rs [0] ['representative'];
						if ($representative > 0) {
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( array (
									'r.representativecode',
									'r.representativename' 
							) )->from ( 'Admin\Entity\Representative', 'r' )->where ( 'r.representativecode = :representativecode' )->setParameter ( 'representativecode', $representative );
							$rs_r = $qb->getQuery ()->getResult ();
							if (count ( $rs_r ) > 0) {
								$r = $rs_r [0];
								$commercialName = $r ['representativename'];
								$commercialCode = $r ['representativecode'];
							}
						}
					} else {
						// $tabError[] = [$customerName,'Client introuvable : '.$customerName];
						// var_dump($customerName.'=====> CLIENT INTROUVABLE');
					}
				}
				
				if ($customerid > 0) {
					
					// chercher le contact
					$idcontact = 0;
					if (isset ( $contactMail ) && ! empty ( $contactMail )) {
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( array (
								'c.idcontact' 
						) )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.emailcontact = :emailcontact' )->setParameter ( 'emailcontact', $contactMail )->andWhere ( 'c.customerid = :customerid' )->setParameter ( 'customerid', $customerid )->andWhere ( 'c.isActive = 1' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							$idcontact = $rs [0] ['idcontact'];
							// var_dump($contactMail.'=====> ID : '.$idcontact);
						} else {
							// var_dump($contactMail.'=====> CONTACT INTROUVABLE');
						}
					}
					
					if ($idcontact > 0) {
						$idDevis = 0;
						$TYPE_PRODUIT = 0;
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'p.idfamily' )->from ( 'Admin\Entity\RfqFamily', 'p' )->where ( 'p.codefamily = :codefamily' )->setParameter ( 'codefamily', 'GENERIC' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							$TYPE_PRODUIT = $rs [0] ['idfamily'];
						}
						
						$titre = $DEVIS_DESCRIPTION = '';
						$QUANTITE = 0;
						$prix = 0;
						$TAB_PRODUCTS = $TAB ["PRODUCTS"];
						if (count ( $TAB_PRODUCTS ) > 0) {
							$taille = count ( $TAB_PRODUCTS );
							foreach ( $TAB_PRODUCTS as $k => $t ) {
								$strCamma = ($k == $taille) ? '' : ', ';
								$titre .= $t ['DESC'] . ' (Ref.' . $t ['REF'] . ')' . $strCamma;
								$QUANTITE += $t ['QUANTITES'];
								$strBr = ($k == $taille) ? '' : '<br>';
								$DEVIS_DESCRIPTION .= 'Produit ' . $k . ': ' . $t ['DESC'] . ' - Ref : ' . $t ['REF'] . ' - Quantité : ' . $t ['QUANTITES'] . ' - Déclinaison : ' . $t ['DECLINAISON'] . ' - ' . $t ['PRIX'] . $strBr;
								$strPrix = $t ['PRIX'];
								if (isset ( $strPrix ) && ! empty ( $strPrix )) {
									$tExplode = explode ( 'Prix Total HT :', $strPrix );
									if (count ( $tExplode ) > 0) {
										$p = (isset ( $tExplode [1] )) ? trim ( rtrim ( $tExplode [1], 'PAD' ) ) : 0;
										$p = floatval ( str_replace ( ',', '.', str_replace ( '.', '', $p ) ) );
										
										if ($p > 0) {
											$prix += $p;
										}
									}
								}
							}
						}
						$DEVIS_TITRE = $titre;
						$DEVIS_DELAI = 5;
						
						$adresse = $TAB ["ADRESS"];
						$zipCode = $TAB ["ZIPCODE"];
						$city = $TAB ["CITY"];
						$country = $TAB ["COUNTRY"];
						
						$dNow = new \DateTime ();
						// Date expiration
						$dExpiration = new \DateTime ();
						$interval = new \DateInterval ( 'P1M' );
						$dExpiration->add ( $interval );
						
						$data_devis = array (
								"ID" => $idDevis,
								"DEVIS_DATE_CREATION" => ($idDevis == 0) ? $dNow : null,
								"DEVIS_DATE_UPDATE" => ($idDevis > 0) ? $dNow : null,
								"DEVIS_CLIENT" => $customerid,
								"DEVIS_CONTACT" => $idcontact,
								"DEVIS_TYPE_PRODUIT" => $TYPE_PRODUIT,
								"DEVIS_TITRE" => $DEVIS_TITRE,
								"DEVIS_QUANTITE" => $QUANTITE,
								"DEVIS_DELAI" => $DEVIS_DELAI,
								"DEVIS_CONTACT_EMAIL" => $contactMail,
								"DEVIS_CONTACT_TEL" => $tel,
								"DEVIS_DESCRIPTION" => $DEVIS_DESCRIPTION,
								
								"DEVIS_TXT_EXPEDITION" => $adresse . ' ' . $zipCode . ' ' . $city . ' ' . $country,
								
								"DEVIS_PRIX_PROPOSE" => $prix,
								"DEVIS_PRIX_PAO" => 0.00,
								"DEVIS_PRIX_VALIDE" => $prix,
								
								"DEVIS_DATE_EXPIRATION" => $dExpiration,
								
								"DEVIS_TXT_ADRESSE_FACTURATION_1" => $adresse,
								
								"DEVIS_CP_FACTURATION" => $zipCode,
								"DEVIS_CITY_FACTURATION" => $city . ' ' . $country,
								
								"DEVIS_CUSTOMER_MARGIN_CODE" => $commercialName,
								"DEVIS_COMMERCIAL_CODE" => $commercialCode,
								
								"DEVIS_USER" => $loggedUser->getIduser (),
								
								"DEVIS_STATUS" => ($idDevis == 0) ? $admin_tools::DEVIS_ENREGISTRE : null 
						);
						// var_dump($data_devis);
						$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
						
						if ($tools_id_devis > 0) {
							
							$idDevis = $tools_id_devis;
							
							$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $tools_id_devis );
							// ENREGISTRER UN EVENEMENT
							$quoteNumber = $q->getQuotenumber ();
							$nameUser = $loggedUser->getFirstnameuser () . ' ' . $loggedUser->getLastnameuser () . ' (' . $loggedUser->getLoginuser () . ')';
							$typeEvent = 'CREATION_DEVIS';
							$contentEvent = 'Devis goodiees n° ' . $quoteNumber . ' crée avec succès par ' . $nameUser;
							
							$data_event = array (
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime (),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_ID_DEVIS' => $tools_id_devis,
									'EVENT_ID_USER' => $loggedUser->getIduser () 
							);
							$tools_id_event = $admin_tools->manageEvents ( $data_event );
							
							// Envoyer une demande de prix pour FORMAGRAPHIQUE 00041
							$s = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdSupplier' )->findBy ( [ 
									'code' => '00041' 
							] );
							
							$data_rfq = array (
									"ID" => 0,
									"RFQ_DATE_CREATION_DEMANDE" => new \DateTime (),
									"RFQ_ETAT_DEMANDE" => 'Envoyé',
									"RFQ_QUOTE" => $q,
									"RFQ_SUPPLIER" => $s [0] 
							);
							$tools_id_rfq = $admin_tools->manageRfq ( $data_rfq );
							// Ajouter un document attaché
							$config = $this->getServiceLocator ()->get ( 'config' );
							$uploadPath = $config ['module_config'] ['upload_location'];
							
							$dateNow = new \DateTime ();
							$folderYear = $dateNow->format ( 'Y' );
							
							$_destinationPath = 'public/' . $uploadPath . '/devis/' . $folderYear . '/' . $idDevis . '/';
							if (! file_exists ( $_destinationPath )) {
								if (! mkdir ( $_destinationPath, 0777, true )) {
									error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
								}
							}
							$path_file = $_destinationPath . $file_name;
							
							$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
							
							$newNameFile = 'FILE_' . $idDevis . '_' . $file_name;
							
							$pathRootNewNameFile = $_destinationPath . '/' . $newNameFile;
							
							if (move_uploaded_file ( $tmp_path_file, $path_file )) {
								if (rename ( $path_file, $pathRootNewNameFile )) {
									$idUser = $loggedUser->getIduser ();
									$tab = explode ( 'public/', $pathRootNewNameFile );
									$data_file = array (
											"ID" => 0,
											"FILE_NAME" => $newNameFile,
											"FILE_DATE" => new \DateTime (),
											"FILE_PATH" => ($tab [1]) ? base64_encode ( $tab [1] ) : null,
											"FILE_TYPE" => 'DEVIS',
											"FILE_DESC" => 'Fichier source du mail goodies',
											"FILE_ID_DEVIS" => $idDevis,
											"FILE_ID_OFFRE" => null,
											"FILE_ID_USER" => $idUser 
									);
									$tools_id = $admin_tools->manageQuoteFile ( $data_file );
								}
							}
						}
					}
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
	 * getGlobalConfigTgProduitForInputRequired
	 */
	public function getGlobalConfigTgProduitForInputRequiredAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$admin_tools = $this->AdminTools ();
		$tab = array ();
		$codeValeur = '';
		// if ($idProduit > 0) {
		if ($type == 3) {
			$codeValeur = 'HD_G_ASSEMBLAGE';
			$tab = $admin_tools->getRequiredTxtFields ( $codeValeur, $idProduit );
		} elseif ($type == 12) {
			$codeValeur = 'HD_G_FINITION';
		}
		if ($codeValeur != '' && $idProduit > 0) {
			$tab = $admin_tools->getRequiredTxtFields ( $codeValeur, $idProduit );
		}
		// }
		echo json_encode ( $tab );
		exit ();
	}

	public function updatePricesQuoteAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_devis = 0;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump ( $data_posted );
			// die ();
			$idDevis = $data_posted ["DEVIS_ID"];
			$data_devis = array (
					"ID" => $idDevis,
					"DEVIS_DATE_UPDATE" => ($idDevis > 0) ? new \DateTime () : null,
					"DEVIS_DELAI" => (isset ( $data_posted ["DEVIS_DELAI"] )) ? $data_posted ["DEVIS_DELAI"] : null,
					"DEVIS_PRIX_PROPOSE" => (isset ( $data_posted ["DEVIS_PRIX_PROPOSE"] )) ? $data_posted ["DEVIS_PRIX_PROPOSE"] : null,
					"DEVIS_PRIX_PAO" => (isset ( $data_posted ["DEVIS_PRIX_PAO"] )) ? $data_posted ["DEVIS_PRIX_PAO"] : null 
			);
			$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
			
			if ($tools_id_devis > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function getrfqoffresfrsAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$d = null;
		$autoriseDemandePrix=true;
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			$autoriseDemandePrix = $admin_tools->getAutoriseDemandePrix ( $idDevis );
		}
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'autoriseDemandePrix' => $autoriseDemandePrix,
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function generatePochetteDevisAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$success=false;
		if ($idDevis > 0) {
			$success=$admin_tools->createPdfPochetteDevis ( $idDevis );
		}
		
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		return $viewModel;
	}
	
	public function generatePochetteDevis2Action() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$success=false;
		if ($idDevis > 0) {
			$success=$admin_tools->createPdfPochetteDevis2 ( $idDevis );
		}
		
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		return $viewModel;
	}

	public function vuequantitesvariantesAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$d = null;
		$nbRowsQtesVars=0;
		if ($idDevis > 0) {
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			$nbRowsQtesVars = $admin_tools->getCountQtesVars($idDevis);
		}
		$viewModel = new ViewModel ( array (
				'd' => $d,
				'nbRowsQtesVars' => $nbRowsQtesVars
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sdtQtesVariantesAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$success = false;
			$data_posted = $request->getPost ();
			//error_log(print_r($data_posted,true));
			
			//$idQteVar = (isset ( $data_posted ["QTE_VAR_ID"] )) ? $data_posted ["QTE_VAR_ID"] : 0;
			$iddevis=(isset ( $data_posted ["ID_DEVIS"] )) ? $data_posted ["ID_DEVIS"] : null;
			
			$qteInitialeDevis=0;
			if ($iddevis>0){
				$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
				
				//new HdQuote();
				$qteInitialeDevis = $q->getQuantity ();
				if ($q->getIdproductquote()>0){
					$qteInitialeDevis = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qteInitialeDevis = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qteInitialeDevis = $q->getQuantity ();
					}
				}
			}
			
			$tab_datas=(isset ( $data_posted ["TAB"] )) ? $data_posted ["TAB"] : null;
			$nb_success=0;
			if (count($tab_datas)>0){
				foreach ($tab_datas as $idQteVar=>$v){
					
					$data_qv = array (
							"ID" => $idQteVar,
							"qte" => $v[0],
							"pv" => $v[2],
							"pao" => $v[3],
							"iddevis" => $iddevis,
							
					);
					//error_log(print_r($data_qv,true));
					//Nb maximum de variantes = 5
					$nbRowsQtesVars = $admin_tools->getCountQtesVars($iddevis);
					if ($nbRowsQtesVars<5 || $idQteVar>0){
						//var_dump($qteInitialeDevis);
						if ($qteInitialeDevis==$v[0]){
							
							if ($q->getIdproductquote()<1){
								$q->setQuantityselect (null);
								$this->getEntityManager ()->persist ( $q );
								$this->getEntityManager ()->flush ();
							}
							
							$data_devis = array (
									"ID" => $iddevis,
									"DEVIS_PRIX_FOURNISSEUR" => $v[1],
									"DEVIS_PRIX_PROPOSE" => $v[2],
									"DEVIS_PRIX_VALIDE" => $v[2],
									"DEVIS_PRIX_PAO" => $v[3],
							);
							$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
						}
						
						$tools_id = $admin_tools->manageQteVar ( $data_qv );
						$nb_success++;
					}
				}
			}
			if ($nb_success > 0) {
				$success = true;
			}
			$responseJson = array (
					'success' => $success
			);
			return new JsonModel ( $responseJson );
			exit ();
		}
		
		
		
		$tabjson = array ();
		if ($idDevis > 0) {
			
			$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdQtesVars', 'h' )->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $qv ) {
					//$qv=new HdQtesVars();
					$tabvalues = array ();
					//Checkbox
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $qv->getId () . '" />';
					$tabvalues [] = $checkbox;
					// <th>Quantité</th>
					
					//etatacceptclient
					$spanEtatAccepted='';
					if ($qv->getEtatacceptclient ()==1){
						$spanEtatAccepted=' <span class="badge badge-success"><i class="fa fa-check"></i></span>';
					}
					
					$tabvalues [] = $qv->getQte().$spanEtatAccepted;
					// <th>Prix pao</th>
					$tabvalues [] =$qv->getPao ();
					// <th>Prix d achat</th>
					$tabvalues [] = $qv->getPa();
					// <th>Prix de vente</th>
					
					// Calcule CAMYHD
					$caMyhd = 0;
					$idSupplier = ($q->getIdfksupplier ()!=null)?$q->getIdfksupplier ()->getId ():0;
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					
					if ($conf != null) {
						$data = array (
								'PV' => $qv->getPv(),
								'PA' => $qv->getPa(),
								'PAO' => $qv->getPao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe']
						);
						$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}

					$currency= $admin_tools->getCurrencyById($q->getCurrencyId());
					
					$spanCaMyhd=' <span class="badge badge-success pull-right">'.$caMyhd.' '.$currency.'</span>';
					
					$tabvalues [] = $qv->getPv().$spanCaMyhd;
					// <th>Action</th>
					$btn_edit=$btn_delete='';
					if(in_array($q->getQuotestatus(), array('Enregistré'))){
						$btn_edit = '<button type="button" data-toggle="tooltip" title="Editer la quantité" onclick="EDIT_QTES(' . $qv->getId () . ','.$qv->getIddevis().',0)" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
						$btn_delete = '<button type="button" data-toggle="tooltip" title="Supprimer la quantité" onclick="DLQ(' . $qv->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
					}
					$tabvalues [] = $btn_edit.$btn_delete;
						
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

	public function deleteQtesVarsAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {	
					$qte = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $id );
					// 2 -Supprimer la ligne
					try {
						$this->getEntityManager ()->remove ( $qte );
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

	public function formeditmultiqtesAction() {
		$idQte = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idD' );
		$isNew = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'isNew' );
		$admin_tools = $this->AdminTools ();
		$rs = null;
		if ($idDevis>0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ('q')->from ( 'Admin\Entity\HdQtesVars', 'q' )
			->where ( 'q.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis );
			
			if ($idQte>0){
				$qb->andWhere ( 'q.id = :id' )->setParameter ( 'id', $idQte );
			}
			
			$rs = $qb->getQuery ()->getResult ();
			
			//Cas d'une nouvelle qte
			if ($isNew==1){
				$rs = null;
			}
		}
		$viewModel = new ViewModel ( array (
				'listQvs' => $rs,
				'idDevis' => $idDevis,
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function qtesvarsforacceptAction(){
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$d=$rsVariantes=null;
		if ($idDevis>0){
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdQtesVars', 'h' )
			->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $idDevis )->orderBy ( 'h.qte', 'ASC' );
			$rsVariantes = $qb->getQuery ()->getResult ();
		}
		$viewModel = new ViewModel ( array (
				'rsVariantes' => $rsVariantes,
				'd'=>$d
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	/**
	 * Envoyer une notifications mail a la fab pour lister les offres de prix reçu de la part des fournisseurs
	 */
	public function sendMailNotificationsOffresPrixFrsAction() {
		$admin_tools = $this->AdminTools ();
		$success=false;
		//SELECT * FROM `hd_offre_prix` WHERE `etatOffrePrix` LIKE 'En attente'
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array ('o.id','o.qte','o.prix','o.livraison','o.dateoffreprix','o.idfkrfq','s.name') )->from ( 'Admin\Entity\HdOffrePrix', 'o' )
		->join ( 'Admin\Entity\HdSupplier', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 's.id = o.idfksupplier' )
		->where ( 'o.etatoffreprix LIKE :etatoffreprix' )->setParameter ( 'etatoffreprix', 'En attente' )->orderBy ( 'o.id', 'DESC' );
		$rsOffres = $qb->getQuery ()->getResult ();
		
		$nbOffresPrix=0;
		$htmlTableOffres='';
		// var_dump(count($rsOffres));
		// die();
		if (count($rsOffres)>0){
			//$nbOffresPrix=count($rsOffres);
			$htmlTableOffres='<table style="font-size: 12px;" class="table table-striped table-hover">';
			//echo 'Nb = '.$nbOffresPrix.' offres<br>';
			//$htmlTableHead='<thead>';
			/*
			$htmlTableHead='';
				$htmlTableHead.='<tr style="background-color: #E6E7E8;">';
					$htmlTableHead.='<th>DEVIS</th>';
					$htmlTableHead.='<th>INFOS</th>';
					$htmlTableHead.='<th>PRIX</th>';
				$htmlTableHead.='</tr>';
			*/
			
			$htmlTableBody='';
			foreach ($rsOffres as $o){
				if ($o['idfkrfq']>0){
					$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $o['idfkrfq'] );
					//$o=new HdOffrePrix();
					//echo $o->getId().'<br>';
					if ($rfq != null) {
						
						//$rfq=new HdRfq();
						//Si devis != Accepté
						if (!in_array($rfq->getIfkquote ()->getQuotestatus(), array('Accepté','Annulé'))){
						
							$nbOffresPrix++;
						
							$client=$admin_tools->getNameCustomer($rfq->getIfkquote ()->getIdfkclient(),0);
							$idDevis=$rfq->getIfkquote ()->getId();
							$numDevis = $rfq->getIfkquote ()->getQuotenumber ();
							$commercial=$rfq->getIfkquote ()->getCommercialname();
							
							$qte = $rfq->getIfkquote ()->getQuantity ();
							if ($rfq->getIfkquote ()->getQuantityselect () > 0) {
								$qte = $rfq->getIfkquote ()->getQuantityselect ();
							} elseif ($rfq->getIfkquote ()->getQuantityselect () == 'AUTRE') {
								$qte = $rfq->getIfkquote ()->getQuantity ();
							}
							
							$histoQtesVars='Prix pour '.$qte.' ex : '.$o['prix'].' &euro;';
							//Histo offre de prix qtes variantes
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'r' )->from ( 'Admin\Entity\HdOffresQtesVars', 'r' )
							->where ( 'r.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $o['id'] )
							->orderBy ( 'r.qte', 'ASC' );
							$rs_oQtesVars = $qb->getQuery ()->getResult ();
							if (count($rs_oQtesVars)>0){
								$histoQtesVars='';
								foreach ($rs_oQtesVars as $ro){
									//$ro=new HdOffresQtesVars();
									$qteVar = $this->getEntityManager ()->find ( 'Admin\Entity\HdQtesVars', $ro->getIdqtevar() );
									$histoQtesVars.='Prix pour '.$ro->getQte().' ex : '.$ro->getPa().' &euro; </br>';
								}
							}
							
							
							
							$htmlTableBody.='<tr>';
							$htmlTableBody.='<td>'.$numDevis.' </br> '.$client.'</br>'.$commercial.'</td>';
							$htmlTableBody.='<td>Frs : '.$o['name'].'</br>Demande N°: '.$o['idfkrfq'].'</br>Offre N° :'.$o['id'].'</td>';
							$htmlTableBody.='<td>'.$histoQtesVars.'</td>';
							//$htmlTableBody.='<td>'.$o['name'].'</td>';
							//$htmlTableBody.='<td>'.$client.'</td>';
							//$htmlTableBody.='<td>'.$commercial.'</td>';
							$htmlTableBody.='</tr>';
						}
					}
				}
			}
			//$htmlTableBody.='</tbody>';
			//$htmlTableOffres.=$htmlTableHead.$htmlTableBody.'</table>';
			$htmlTableOffres.=$htmlTableBody.'</table>';
		}
		
		//var_dump($htmlTableOffres);
		//error_log($htmlTableOffres);
		//echo $htmlTableOffres;die();

		$newBodyMail = '';
		$datas_template = $admin_tools->getContentTemplateMail ( 'NOTIFS_OFFRES_PRIX_FRS' );
		if (count ( $datas_template ) > 0) {
			
			$configs = $this->getServiceLocator ()->get ( 'config' );
			// Les emails DEV
			$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
			$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
			$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
			
			$fab_mail = $configs ['mail_config'] ['fab_mail'];
			
			// Infos ste
			$link_myhd = $configs ['module_config'] ['domaine'];
			$company_name = $configs ['site_config'] ['name'];
			$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
			$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
			$company_tel = $configs ['site_config'] ['tel'];
			$company_gerant = $configs ['site_config'] ['gerant'];
			
			$from_mail = $datas_template ["sourceMail"];
			$templateHtmlMail = $datas_template ["contentEmail"];
			$keyword = array (
					"{header_mail_img}",
					"{titre}",
					"{nbNotifs}",
					'{htmlTableOffres}',
					"{company_name}",
					"{company_adress_l_1}",
					"{company_adress_l_2}",
					"{company_tel}"
			);

			
			$keyreplace = array (
					$datas_template ["urlImage"],
					$datas_template ["subjectEmail"],
					$nbOffresPrix,
					$htmlTableOffres,
					$company_name,
					$company_adress_l_1,
					$company_adress_l_2,
					$company_tel
			);
			$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
			//error_log($newBodyMail);
			if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
				$mail_subject=$nbOffresPrix.' nouvelle(s) offre(s) prix fournisseurs';
				$data = array (
						'body_mail' => $newBodyMail,
						'title_mail' => $mail_subject
				);
				$template = 'template_mail';
				
				$mail_to_array [] = $fab_mail;//A LA FAB
				$mail_bcc_array [] = $dev1_mail;
				
				$mail_to_array = array_unique ( $mail_to_array );
				$mail_bcc_array = array_unique ( $mail_bcc_array );
					
				$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
			}
		
		}
		$responseJson = array (
			'success' => $success
		);
		return new JsonModel ( $responseJson );
		exit();
	}

	/**
	 * Relancer tous les fournisseurs qui n'ont pas répondu a une demande de prix
	 */
	public function relanceDevisDemandesPrixFrsAction() {
		$logFile = 'public/log/relance_demandes_prix_log.log';
		ini_set ( 'error_log', $logFile );
		
		$admin_tools = $this->AdminTools ();
		$success=false;
		
		$tabFrs=array();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array ('r') )->from ( 'Admin\Entity\HdRfq', 'r' )
		->where ( 'r.etatdemande LIKE :etatdemande' )->setParameter ( 'etatdemande', 'Envoyé' )
		->andWhere('r.idfkoffreprix IS NULL')->orderBy ( 'r.idRfq', 'DESC' );
		$rsRfqs = $qb->getQuery ()->getResult ();
		if (count($rsRfqs)>0){
			foreach ($rsRfqs as $r){
				$tabFrs[$r->getIdfksupplier()->getId()][]=$r->getIdRfq();
			}
		}
		// $tbi = [];
		// foreach ($rsRfqs as $r){
		// 	$tbi[]=$r->getIdRfq();
		// }
		// var_dump($tbi);
		// die();
		if (count($tabFrs)>0){
			
			$htmlTableMailRecap='';
			$nbRecapNotifs=0;
			
			foreach ($tabFrs as $idSupplier=>$v){
				//echo 'Fournisseur n° : '.$idSupplier.'<br>';
				//error_log('Fournisseur n° : '.$idSupplier);
				$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idSupplier );
				$frsName=$supplier->getName();
				
				$htmlTableMailRecap.='<p><strong>'.$frsName.'</strong></p>';
				
				$nbNotifs=0;
				if (count($v)>0){
					$htmlTableRfq='<table style="font-size: 12px;" class="table table-striped table-hover">';
					$htmlTableBody='';
					foreach ($v as $idRfq){
						
						$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $idRfq );
						
						if (!in_array($rfq->getIfkquote ()->getQuotestatus(), array('Accepté','Annulé'))){
							$nbNotifs++;$nbRecapNotifs++;
							$numDevis = $rfq->getIfkquote ()->getQuotenumber ();
							$titleDevis = $rfq->getIfkquote ()->getQuotetitle ();
							
							$htmlTableBody.='<tr>';
							$htmlTableBody.='<td><p>Devis N°: '.$numDevis.'</p><p>'.$titleDevis.'</p></td>';
							$htmlTableBody.='<td>Demande N°: '.$idRfq.'</td>';
							$htmlTableBody.='<td> Date de la demande : '.$rfq->getDatecreationrfq()->format('d-m-Y H:i:s').'</td>';
							$htmlTableBody.='</tr>';
						}
					}
					$htmlTableRfq.=$htmlTableBody.'</table>';
					
					
					$newBodyMail = '';
					$datas_template = $admin_tools->getContentTemplateMail ( 'RELANCE_DEMANDE_PRIX_FRS' );
					if (count ( $datas_template ) > 0 && $nbNotifs>0) {
					
						$configs = $this->getServiceLocator ()->get ( 'config' );
						// Les emails DEV
						$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
						$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
						$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
					
						$fab_mail = $configs ['mail_config'] ['fab_mail'];
						$admin_mail=$configs ['mail_config'] ['admin1_mail'];
					
						// Infos ste
						$link_myhd = $configs ['module_config'] ['domaine'];
						$company_name = $configs ['site_config'] ['name'];
						$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
						$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
						$company_tel = $configs ['site_config'] ['tel'];
						$company_gerant = $configs ['site_config'] ['gerant'];
					
						$from_mail = $datas_template ["sourceMail"];
						$templateHtmlMail = $datas_template ["contentEmail"];
						$keyword = array (
								"{header_mail_img}",
								"{titre}",
								'{Fournisseur}',
								"{nbNotifs}",
								'{htmlTableRfq}',
								"{company_name}",
								"{company_adress_l_1}",
								"{company_adress_l_2}",
								"{company_tel}"
						);

						$keyreplace = array (
								$datas_template ["urlImage"],
								$datas_template ["subjectEmail"],
								$frsName,
								$nbNotifs,
								$htmlTableRfq,
								$company_name,
								$company_adress_l_1,
								$company_adress_l_2,
								$company_tel
						);
						$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
						if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
							$mail_subject=$nbNotifs.' nouvelle(s) demande(s) de prix';
							$data = array (
									'body_mail' => $newBodyMail,
									'title_mail' => $mail_subject
							);
							$template = 'template_mail';
							
							$mail_to_array=array();
							if ($idSupplier>0){
								$idTemplateMail = $datas_template ["id"];
								$mail_to_array=$admin_tools->getEmailFournisseursByConfigsTemplate($idSupplier,$idTemplateMail);
							}
							//error_log(print_r($mail_to_array,true));
							//$mail_to_array=array($dev1_mail);
							
							
							$mail_bcc_array [] = $dev1_mail;
							//$mail_bcc_array [] = $admin_mail;//gh cc
							//$mail_bcc_array [] = $fab_mail;//fab cc
					
							$mail_to_array = array_unique ( $mail_to_array );
							$mail_bcc_array = array_unique ( $mail_bcc_array );
							
							if (count($mail_to_array)>0){	
								$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
							}
							
						}
					
					}
					//echo $htmlTableRfq;
					$htmlTableMailRecap.=$htmlTableRfq;
					
				}
				
			}
			//Envoyer un mail de récap qui regroupe tous les fournisseurs au lieu d'un mail par frs
			$newBodyMail = '';
			$datas_template = $admin_tools->getContentTemplateMail ( 'RELANCE_DEMANDE_PRIX_FRS' );
			if (count ( $datas_template ) > 0 && $nbRecapNotifs>0) {
					
				$configs = $this->getServiceLocator ()->get ( 'config' );
				// Les emails DEV
				$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
				$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
				$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
					
				$fab_mail = $configs ['mail_config'] ['fab_mail'];
				$admin_mail=$configs ['mail_config'] ['admin1_mail'];
					
				// Infos ste
				$link_myhd = $configs ['module_config'] ['domaine'];
				$company_name = $configs ['site_config'] ['name'];
				$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
				$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
				$company_tel = $configs ['site_config'] ['tel'];
				$company_gerant = $configs ['site_config'] ['gerant'];
					
				$from_mail = $datas_template ["sourceMail"];
				$templateHtmlMail = $datas_template ["contentEmail"];
				$keyword = array (
						"{header_mail_img}",
						"{titre}",
						'{Fournisseur}',
						"{nbNotifs}",
						'{htmlTableRfq}',
						"{company_name}",
						"{company_adress_l_1}",
						"{company_adress_l_2}",
						"{company_tel}"
				);
			
				$keyreplace = array (
						$datas_template ["urlImage"],
						$datas_template ["subjectEmail"],
						'',
						$nbRecapNotifs,
						$htmlTableMailRecap,
						$company_name,
						$company_adress_l_1,
						$company_adress_l_2,
						$company_tel
				);
				$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );
				if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {
					$mail_subject='Mail récapitulatif frournisseurs: '.$nbRecapNotifs.' nouvelle(s) demande(s) de prix';
					$data = array (
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject
					);
					$template = 'template_mail';
						
					$mail_to_array=array($admin_mail);
						
						
					$mail_bcc_array [] = $dev1_mail;
					$mail_bcc_array [] = $fab_mail;//fab cc
						
					$mail_to_array = array_unique ( $mail_to_array );
					$mail_bcc_array = array_unique ( $mail_bcc_array );
						
					if (count($mail_to_array)>0){
						$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
					}
						
				}
					
			}
		}
		
		$responseJson = array (
				'success' => $success
		);
		return new JsonModel ( $responseJson );
		exit();
	}
	
	public function getProductAllElementsAction() {
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
	    $idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	    $product = null;
	    if ($idProduit > 0) {
	        $product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
	    }
	    
	    $json = array ();
	    
	    
	    // if ($idProduit > 0) {
	    if ($type == 1) {
	        // Congiguration des qtes code=HD_QTE table hd_line_tg
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	        ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	        ->setParameter ( 'code', 'HD_QTE' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $data[]=array(
	                    'quantite'=>$row->getIdfktg ()->getValeur (),
	                );
	                
	               // $json [$row->getIdfktg ()->getValeur ()] = $row->getIdfktg ()->getValeur ();
	            }
	        }
	        
	        $json ['"AUTRE"'] = 'Autre';
	    } elseif ($type == 2) {
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' 
	            )->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	        ->setParameter ( 'code', 'HD_G_MODEL' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                //$json [$row->getIdfktg ()->getValeur ()] = $row->getIdfktg ()->getValeur ();
	                
	                $data[]=array(
	                    'modeles'=>$row->getIdfktg ()->getValeur (),
	                );
	                
	                
	            }
	        }
	        
	        $json ['"SANS"'] = 'Sans modèles';
	        $json ['"AUTRE"'] = 'Autre';
	    } elseif ($type == 3) {
	        
	        // Congiguration des assemblages code=HD_G_ASSEMBLAGE table hd_line_tg
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	        ->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )
	        ->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )
	        ->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                //$json [$row->getIdfktg ()->getValeur ()] = $row->getIdfktg ()->getValeur ();
	                
	                $data[]=array(
	                    'assemblages'=>$row->getIdfktg ()->getValeur (),
	                );
	                
	                
	            }
	        }
	        $a = 1;
	        if ($product != null) {
	            $a = $product->getIsshowautreassemblagefaconnange ();
	        }
	        if ($a == 1) {
	            $json ['"AUTRE"'] = 'Autre';
	        }
	    } elseif ($type == 4) {
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	        ->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )
	        ->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_TRANSPORT' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $data[]=array(
	                    'transport'=>$row->getIdfktg ()->getValeur (),
	                );
	            }
	        }
	        
	        $json ['"SANS"'] = 'Sans transport';
	    
		} elseif ($type == 5) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
			->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )
			->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_G_EMBALLAGE' )->orderBy ( 'g.ordreshow', 'ASC' );
			$rs_lines = $qb->getQuery ()->getResult ();
			$data = array ();
			if (count ( $rs_lines ) > 0) {
				foreach ( $rs_lines as $row ) {
					// $row=new HdLineTg();
					$data[]=array(
						'emballage'=>$row->getIdfktg ()->getValeur (),
					);
				}
			}
			
			$json ['"SANS"'] = 'Sans transport';
		}elseif ($type == 12) {
	        
	        // Congiguration des finitions code=HD_G_FINITION table hd_line_tg
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	        ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	        ->setParameter ( 'code', 'HD_G_FINITION' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $data[]=array(
	                    'finition'=>$row->getIdfktg ()->getValeur (),
	                );
	            }
	        }
	        $a = 1;
	        if ($product != null) {
	            $a = $product->getIsshowautrefinition ();
	        }
	        if ($a == 1) {
	            $json ['"AUTRE"'] = 'Autre';
	        }
	    }elseif ($type == 16) {
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	        ->where ( 'g.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit )
	        ->andWhere ( 'g.code = :code' )->setParameter ( 'code', 'HD_FACONNAGE' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $data[]=array(
	                    'faconnage'=>$row->getIdfktg ()->getValeur (),
	                );
	            }
	        }
	        
	        $json ['"SANS"'] = 'Sans transport';
	    }elseif ($type == 13) {
	        
	        // Congiguration des PAO code=HD_PAO table hd_line_tg
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	        ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	        ->setParameter ( 'code', 'HD_PAO' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $data[]=array(
	                    'pao'=>$row->getIdfktg ()->getValeur (),
	                );
	            }
	        }
	    }elseif ($type == 14) {
	        
	        // Congiguration des PAO code=HD_PAO table hd_line_tg
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkelement = :idfkelement' )
	        ->setParameter ( 'idfkelement', $idProduit )->andWhere ( 'g.code = :code' )
	        ->setParameter ( 'code', 'HD_FORMAT' )->orderBy ( 'g.ordreshow', 'ASC' );
	        $rs_lines = $qb->getQuery ()->getResult ();
	        if (count ( $rs_lines ) > 0) {
	            foreach ( $rs_lines as $row ) {
	                // $row=new HdLineTg();
	                $json [$row->getIdfktg ()->getValeur ()] = $row->getIdfktg ()->getValeur ();
	            }
	        }
	    }
	    // }
	  
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}

	public function getCustomerCurrencyAction() {
	    $idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	    $admin_tools = $this->AdminTools ();
	    $currency_id = 0;
	    if ($idCustomer > 0) {
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( array ('c.currencyId',) )->from ( 'Admin\Entity\Customer', 'c' )
	        ->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
	        $rs = $qb->getQuery ()->getResult ();
	        if (count ( $rs ) > 0) {
	            $c = $rs [0];
	            $currency_id = $c ['currencyId'];
	        }
	    }
	    return new JsonModel ( array (
	        'currency_id' => $currency_id,
	    ) );
	    exit ();
	}

	public function vuequotehistoryAction() {
		$admin_tools = $this->AdminTools ();
		$idcustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idcustomer' );
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idProduct' );

		$namecustomer='';
		$nameProduct=$admin_tools->getNameRfqProductById($idProduct);
		if ($idcustomer > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array ('c.idcustomer','c.intraprintcode','c.namecustomer' ) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idcustomer );
			$rs = $qb->getQuery ()->getResult ();
			if(count($rs)>0){
				foreach ($rs as $c) {
					$namecustomer=$c ['namecustomer'] . ' (' . $c ['intraprintcode'] . ')';
				}
			}
			
			$tabMinMaxMoy=$admin_tools->getPvMinMaxFromQuotesByCustomer($idcustomer,$idProduct);
		}
		
		//on va chercher tous les devis par client et produit
		$viewModel = new ViewModel (array(
			'namecustomer'=>$namecustomer,
			'nameProduct'=>$nameProduct,
			'idcustomer'=>$idcustomer,
			'idProduct'=>$idProduct,
			'tabMinMaxMoy'=>$tabMinMaxMoy,
		));
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sdtquotesbycustomerAction(){
		$admin_tools = $this->AdminTools ();
		$idcustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idcustomer' );
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idProduct' );
		$status=array('Transmis','Refusé','Accepté');
		$tabjson = array ();
		if($idcustomer>0){
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'd' )->from ( 'Admin\Entity\HdQuote', 'd' )
			->where ( 'd.idfkclient = :idcustomer' )->setParameter ( 'idcustomer', $idcustomer )
			->andWhere ( 'd.quotestatus IN (:status)' )->setParameter ( 'status', $status )
			;
			if($idProduct>0){
				$qb->andWhere ( 'd.idproductquote = :idproductquote' )->setParameter ( 'idproductquote', $idProduct );
			}
			$qb->orderBy ( 'd.datecreationquote', 'DESC' );
			$rsdevis = $qb->getQuery ()->getResult ();
			if (count ( $rsdevis ) > 0) {
				foreach ( $rsdevis as $q ) {
					$tabvalues = array ();
					$class_etat_devis = $admin_tools->getClassEtatDevis ( $q->getQuotestatus () );
					// <th>N°</th>
					$idProductQuote = ($q->getIdproductquote () != null) ? $q->getIdproductquote () : 0;
					$href = "/edit_devis/" . $q->getId ();
					if ($idProductQuote > 0) {
						$href = "/edit_devis2/" . $q->getId () . "/" . $idProductQuote;
					}
					$spanVariante='';
					if ($q->getVarnumber ()>0){
						$spanVariante='<p style="margin-top:5px;margin-bottom:0px;"><span class="badge bg-yellow-gold"><i class="fa fa-sitemap"></i> variante</span></p>';
					}
					$tabvalues [] = '<a href="' . $href . '"><span class="label label-' . $class_etat_devis . '">' . $q->getQuotenumber () . '</span></a>' . $spanVariante;
					// <th>Titre</th>
					$titre = $q->getQuotetitle ();
					if (strlen ( $q->getQuotetitle () ) > 30) {
						// $titre = substr ( $q->getQuotetitle (), 0, 30 ,"utf-8") . ' ...';
						$titre = mb_substr ( $q->getQuotetitle (), 0, 30, "utf-8" ) . ' ...';
					}
					
					$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $q->getQuotetitle () . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
					$tabvalues [] = $spanTitre;
					// <th>Quantité</th>
					$qte = $q->getQuantity ();
					if ($q->getQuantityselect () > 0) {
						$qte = $q->getQuantityselect ();
					} elseif ($q->getQuantityselect () == 'AUTRE') {
						$qte = $q->getQuantity ();
					}
					//Traiter les variantes
					$spanQtesVars='<ul class="list-group">';
					$spanQtesVars.='<li class="list-group-item list-group-item-info">'.$qte.' ex</li>';
					//new HdQtesVars();
					$qtesVars='';
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array('h.qte','h.etatacceptclient') )->from ( 'Admin\Entity\HdQtesVars', 'h' )
					->where ( 'h.iddevis = :iddevis' )->setParameter ( 'iddevis', $q->getId () )->orderBy ( 'h.qte', 'ASC' );
					$rqtesVars = $qb->getQuery ()->getResult ();
					if (count($rqtesVars)>0){
						$spanQtesVars='<ul class="list-group">';
						//$spanQtesVars.='<li class="list-group-item list-group-item-info">Variantes</li>';
						foreach ($rqtesVars as $qv){
							$classAcceptation=$spanAccepte='';
							if ($qv['etatacceptclient']==1){
								$classAcceptation='list-group-item-success';
								$spanAccepte='<i class="fa fa-check"></i>';
							}
							$spanQtesVars.='<li class="list-group-item '.$classAcceptation.'">'.$qv['qte'].' ex '.$spanAccepte.'</li>';
						}
					}
					$spanQtesVars.='</ul>';
					$tabvalues [] =$spanQtesVars;
					// <th>Produit</th>
					//$tabvalues []=$admin_tools->getNameRfqProductById($idProductQuote);
					//fournisseur
					$frs = ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getName () . ' (' . $q->getIdfksupplier ()->getCode () . ')' : '';
					$tabvalues [] = $frs;
					// <th>PA</th>
					$currency= $admin_tools->getCurrencyById($q->getCurrencyId());
					$pf = ($q->getPrixfournisseur () != '') ? $q->getPrixfournisseur () : '0.00';
					$prixFrs = '<span class="badge badge-' . $class_etat_devis . '">' . $pf .' '.$currency.'</span>';
					$spanPrixFrs = '<p style="margin-bottom:0px;">' . $prixFrs .'</p>';
					$tabvalues [] = $spanPrixFrs;
					// <th>PV</th>
					$prixPropose = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpropose () .' '.$currency.'</span>';
					$tabvalues []=$prixPropose;
					// <th>PAO</th>
					$prixPao = '<span class="badge badge-' . $class_etat_devis . '">' . $q->getPrixpao () .' '.$currency.'</span>';
					$tabvalues []=$prixPao;
					// <th>Status</th>
					$spanCmd = '';
					// Récupérer le num de la commande
					if ($q->getQuotestatus () == 'Accepté') {
						$idCmd = 0;
						$numCmd = '';
						$tab_job = $admin_tools->getInfosJobByIdQuote ( $q->getId () );
						if (count ( $tab_job ) > 0) {
							$idCmd = $tab_job ['idjob'];
							$numCmd = $tab_job ['jobnumber'];
						}
						if ($idCmd > 0) {
							$linkCmd = '<a data-toggle="tooltip" target="_blank" href="/commande/' . $idCmd . '"  style="cursor: pointer;color:#fff" title="Cliquer pour plus de details de la commande">CMD N° : ' . $numCmd . ' <i class="fa fa-external-link"></i></a> ';
							$spanCmd = '<p style="margin-top:5px;"><span class="badge badge-success">' . $linkCmd . '</span></p>';
						}
					}
					$tabvalues [] = '<span class="label label-' . $class_etat_devis . '">' . $q->getQuotestatus () . '</span>' . $spanCmd;

					$tabjson[]=$tabvalues;
				}
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
}


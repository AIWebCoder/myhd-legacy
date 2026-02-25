<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\JsonModel;
use Admin\Entity\HdSupplier;
use Admin\Entity\Contact;
use Admin\Entity\HdFilesSupplier;
use Admin\Entity\HdProductSupplier;
use Admin\Entity\HdQuote;
use Admin\Entity\HdElementsQuote;
use Admin\Entity\HdFilesQuote;
use Admin\Entity\HdRfq;
use Admin\Entity\HdOffrePrix;
use Admin\Entity\HdEvents;
use Admin\Entity\HdHistoryMail;
use Admin\Entity\HdFluxDiscussionDevis;
use Admin\Entity\Job;
use Admin\Entity\HdElementsJob;
use Admin\Entity\Jobstate;
use Admin\Entity\Jobstatus;
use Admin\Entity\Media;
use Admin\Entity\Jobbat;
use Admin\Entity\Comment;
use Admin\Entity\HdCommandeHasAdresseLivraison;
use Admin\Entity\HdExpeditionCmdHasAdress;
use Admin\Entity\User;
use Admin\Entity\HdCatalogue;
use Admin\Entity\HdCatProduct;
use Admin\Entity\RfqProduct;
use Admin\Entity\HdAppNews;
use Admin\Entity\Customer;
use Admin\Entity\RfqProductElementPaper;
use Admin\Entity\RfqProductElement;
use Admin\Entity\RfqPaper;

class ApiRestController extends AbstractActionController {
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
	public function testAction() {
		header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
		$responseJson[] = array ('success' => true,'mail'=> 'ywendter','password'=> '12345');
		return new JsonModel (array('results' => $responseJson));
		exit ();
	}
	public function indexAction() {
		$admin_tools = $this->AdminTools ();
		$idSupplier = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$key = $this->getEvent ()->getRouteMatch ()->getParam ( 'key' );
		
		// var_dump($key);
		// error_log("ici fournisseur liste");
		$salt = '9kb2N1bWVudHM';
		$tabAuthorizedKey = array (
				md5 ( 'all' . $salt ),
				md5 ( 'crm' . $salt ),
				md5 ( 'wtp' . $salt ) 
		);
		// var_dump($tabAuthorizedKey);
		if (! in_array ( md5 ( $key . $salt ), $tabAuthorizedKey )) {
			return new JsonModel ( array (
					'success' => false 
			) );
		}
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		
		if ($idSupplier > 0) {
			$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.archived = 0' )->andWhere ( 's.id =:id' )->setParameter ( 'id', $idSupplier )->orderBy ( 's.id', 'DESC' );
		} else {
			
			$select = $qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.archived = 0' )->orderBy ( 's.id', 'DESC' );
			if ($key == 'crm') {
				$select->andWhere ( 's.issynchronisedcrm = 0' );
			} else if ($key == 'wtp') {
				// $select->andWhere ( 's.issynchronisedwtp = 0' );
			}
		}
		
		$suppliers = $qb->getQuery ()->getResult ();
		
		// var_dump(count ( $suppliers ));die();
		
		$tabjson = array ();
		if (count ( $suppliers ) > 0) {
			foreach ( $suppliers as $s ) {
				// $s = new HdSupplier ();
				$tabvalues = array (
						"SUPPLIER_ID" => $s->getId (),
						"SUPPLIER_CODE" => $s->getCode (),
						"SUPPLIER_DATE_CREATION" => ($s->getCreationdate ()) ? $s->getCreationdate ()->format ( 'Y-m-d H:i:s' ) : '',
						"SUPPLIER_DATE_UPDATE" => ($s->getUpdatedate ()) ? $s->getUpdatedate ()->format ( 'Y-m-d H:i:s' ) : '',
						"SUPPLIER_ACTIF" => $s->getIsactive (),
						"SUPPLIER_SOCIAL_RAISON" => $s->getName (),
						"SUPPLIER_SIRET" => $s->getSiret (),
						"SUPPLIER_SIREN" => $s->getSiren (),
						"SUPPLIER_TVA" => $s->getTva (),
						"SUPPLIER_WEBSITE" => $s->getWebsiteadress (),
						"SUPPLIER_CIVILITE" => $s->getGendercontact (),
						"SUPPLIER_FIRSTNAME" => $s->getFirstnamecontact (),
						"SUPPLIER_LASTNAME" => $s->getLastnamecontact (),
						"SUPPLIER_EMAIL" => $s->getEmailcontact (),
						"SUPPLIER_TEL" => $s->getTel (),
						"SUPPLIER_TEL" => $s->getPortable (),
						"SUPPLIER_FAX" => $s->getFax (),
						"SUPPLIER_ADRESS1" => $s->getAdressone (),
						"SUPPLIER_ADRESS2" => $s->getAdresstwo (),
						"SUPPLIER_ADRESS3" => $s->getAdressthree (),
						"SUPPLIER_CP" => $s->getZipcode (),
						"SUPPLIER_CITY" => $s->getCity (),
						"SUPPLIER_COUNTRY" => $s->getCountry (),
						"SUPPLIER_CONTACTS" => $this->getContactsSupplier ( $s->getId () ),
						"SUPPLIER_DOCUMENTS" => $this->getDocumentsSupplier ( $s->getId () ),
						"SUPPLIER_PRODUCTS" => $this->getProductsSupplier ( $s->getId () ) 
				);
				$tabjson [] = $tabvalues;
				
				// METTRE A JOUR LE STATUS SYNCHRO CRM ET WTP
				if ($key == 'crm' || $key == 'wtp') {
					$data = array (
							'SUPPLIER_ID' => $s->getId (),
							'SUPPLIER_IS_SYNCH_CRM' => ($key == 'crm') ? 1 : null,
							'SUPPLIER_IS_SYNCH_WTP' => ($key == 'wtp') ? 1 : null 
					);
					$tools_id = $admin_tools->manageSupplier ( $data );
				}
			}
		}
		return new JsonModel ( $tabjson );
		exit ();
	}
	public function getContactsSupplier($idSupplier) {
		$tabcontacts = array ();
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'c.idcontact', 'DESC' );
			$contacts = $qb->getQuery ()->getResult ();
			if (count ( $contacts ) > 0) {
				foreach ( $contacts as $c ) {
					$data_contact = array (
							"CONTACT_ID" => $c->getIdcontact (),
							"CONTACT_CIVILITE" => $c->getGendercontact (),
							"CONTACT_FIRSTNAME" => $c->getFirstname (),
							"CONTACT_LASTNAME" => $c->getLastname (),
							"CONTACT_FONCTION" => $c->getFonction (),
							"CONTACT_TYPE" => $c->getTypecontact (),
							"CONTACT_TEL" => $c->getPhone (),
							"CONTACT_FAX" => $c->getFax (),
							"CONTACT_MOBILE" => $c->getMobile (),
							"CONTACT_EMAIL" => $c->getEmailcontact () 
					);
					$tabcontacts [] = $data_contact;
				}
			}
		}
		return $tabcontacts;
	}
	public function getDocumentsSupplier($idSupplier) {
		$tabdocuments = array ();
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesSupplier', 'f' )->where ( 'f.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'f.id', 'DESC' );
			$query = $qb->getQuery ();
			$fichiers = $query->getResult ();
			if (count ( $fichiers ) > 0) {
				foreach ( $fichiers as $f ) {
					// $f=new HdFilesSupplier();
					$data_file = array (
							'FILE_ID' => $f->getId (),
							'FILE_PATH' => $f->getPath (),
							'FILE_TYPE' => $f->getTypefile (),
							'FILE_UPLOAD_DATE' => ($f->getUploaddate ()) ? $f->getUploaddate ()->format ( 'Y-m-d H:i:s' ) : '',
							'FILE_NAME' => $f->getNamefile (),
							'FILE_DESCRIPTION' => $f->getDescription () 
					);
					$tabdocuments [] = $data_file;
				}
			}
		}
		return $tabdocuments;
	}
	public function getProductsSupplier($idSupplier) {
		$tabproducts = array ();
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdProductSupplier', 'p' )->leftJoin ( 'Admin\Entity\RfqFamily', 'f', \Doctrine\ORM\Query\Expr\Join::WITH, 'p.idfkfamilyproduct = f.idfamily' )->where ( 'p.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idSupplier )->orderBy ( 'p.id', 'DESC' );
			$query = $qb->getQuery ();
			$results = $query->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					// $f = new HdProductSupplier ();
					$data = array (
							"PRODUCT_ID" => $f->getId (),
							"PRODUCT_NAME" => $f->getIdfkfamilyproduct ()->getNamefamily (),
							"PRODUCT_QTE_MIN" => $f->getQtemin (),
							"PRODUCT_QTE_MAX" => $f->getQtemax () 
					);
					$tabproducts [] = $data;
				}
			}
		}
		return $tabproducts;
	}
	/**
	 * Récupérer tous les devis saisi dans la base preprod
	 */
	public function getEncodeJsonDevisFromPreprodAction() {
		$idMin = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idMin' );
		$idMax = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idMax' );
		$tabjson = array ();
		if ($idMin > 0 && $idMax > 0) {
			
			$config = $this->getServiceLocator ()->get ( 'config' );
			$str_date_devis_recuperation = $config ['module_config'] ['str_date_devis_recuperation'];
			$str_month = $config ['module_config'] ['str_month'];
			$str_year = $config ['module_config'] ['str_year'];
			
			// $idDevis = 530;
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.id BETWEEN :first AND :last' )->setParameter ( 'first', $idMin )->setParameter ( 'last', $idMax );
			$results = $qb->getQuery ()->getResult ();
			$TAB_DEVIS = array ();
			if (count ( $results ) > 0) {
				foreach ( $results as $q ) {
					// $q=new HdQuote();
					// $e = new HdElementsQuote ();
					$quoteNumber = $q->getQuotenumber ();
					// changer le numero du devis au mois 05/2018
					$dateCreation = $q->getDatecreationquote ();
					$strDateToReplace = $dateCreation->format ( 'Ym' );
					$strDay = $dateCreation->format ( 'd' );
					$strHoursMin = $dateCreation->format ( 'H:i:s' );
					// echo $strDateToReplace;
					$newQuoteNumber = str_replace ( $strDateToReplace, $str_date_devis_recuperation, $quoteNumber );
					$newCreationDateQuote = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDay . ' ' . $strHoursMin );
					/*
					 * $DATA_HISTORY_MAIL = array ();
					 * $qb = $this->getEntityManager ()->createQueryBuilder ();
					 * $qb->select ( 'h' )->from ( 'Admin\Entity\HdHistoryMail', 'h' )->where ( 'h.idDevis = :idDevis' )->setParameter ( 'idDevis', $q->getId () );
					 * $rs_hs = $qb->getQuery ()->getResult ();
					 * if (count ( $rs_hs ) > 0) {
					 * foreach ( $rs_hs as $h ) {
					 * // $h=new HdHistoryMail();
					 * $dateCreationHistory=$h->getSendDate ();
					 * $strHoursMinHistory=$dateCreationHistory->format('H:i:s');
					 * $strDayHistory=$dateCreationHistory->format('d');
					 * $newCreationDateHistory=new \DateTime($str_year.'-'.$str_month.'-'.$strDayHistory.' '.$strHoursMinHistory);
					 * $DATA_HISTORY_MAIL [] = array (
					 * 'ID' => $h->getId (),
					 * 'from_mail' => $h->getFromMail (),
					 * 'type_mail' => $h->getTypeMail (),
					 * 'Content_mail' => $h->getContent (),
					 * 'IdJob' => $h->getIdJob (),
					 * 'IdBat' => $h->getIdBat (),
					 * 'IdDevis' => $h->getIdDevis (),
					 * 'IdFacture' => $h->getIdFacture (),
					 * 'Subject_mail' => $h->getSubject (),
					 * 'SendDate' => $newCreationDateHistory,//$h->getSendDate (),
					 * 'SendState' => $h->getSendState (),
					 * 'RecipientMail' => $h->getRecipientMail (),
					 * 'BccMail' => $h->getBccMail (),
					 * 'SendError' => $h->getSendError (),
					 * 'TemplateName' => $h->getTemplateName ()
					 * );
					 * }
					 * }
					 */
					
					/**
					 * Récupération des evenements hd_events
					 */
					$DATA_EVENTS = array ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'e' )->from ( 'Admin\Entity\HdEvents', 'e' )->where ( 'e.iddevis = :iddevis' )->setParameter ( 'iddevis', $q->getId () );
					$rs_events = $qb->getQuery ()->getResult ();
					if (count ( $rs_events ) > 0) {
						foreach ( $rs_events as $ev ) {
							// $ev=new HdEvents();
							$dateCreationEvent = $ev->getDateevent ();
							$strHoursMinEvent = $dateCreationEvent->format ( 'H:i:s' );
							$strDayEvent = $dateCreationEvent->format ( 'd' );
							$newCreationDateEvent = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayEvent . ' ' . $strHoursMinEvent );
							
							// Remplacer le numero devis dans event content
							$NEW_EVENT_CONTENT = str_replace ( $quoteNumber, $newQuoteNumber, $ev->getContentevent () );
							$DATA_EVENTS [] = array (
									'ID' => $ev->getId (),
									'EVENT_TYPE' => $ev->getTypeevent (),
									'EVENT_DATE' => $newCreationDateEvent->format ( 'Y-m-d H:i:s' ), // $ev->getDateevent (),
									'EVENT_CONTENT' => $NEW_EVENT_CONTENT, // $ev->getContentevent (),
									'EVENT_COMMENT' => $ev->getComment (),
									'EVENT_TXT_CODE_REFUS' => $ev->getTxtcoderefus (),
									'EVENT_ID_DEVIS' => $ev->getIddevis (),
									'EVENT_ID_USER' => $ev->getIduser (),
									'EVENT_ID_JOB' => $ev->getIdjob () 
							);
						}
					}
					
					/**
					 * Récupération des demandes de prix hd_rfq
					 */
					
					$DATA_RFQ = array ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'r' )->from ( 'Admin\Entity\HdRfq', 'r' )->where ( 'r.ifkquote = :ifkquote' )->setParameter ( 'ifkquote', $q->getId () );
					$rs_rfqs = $qb->getQuery ()->getResult ();
					if (count ( $rs_rfqs ) > 0) {
						foreach ( $rs_rfqs as $r ) {
							// $r=new HdRfq();
							
							$DATA_OFFRE = array ();
							// new HdOffrePrix();
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'o' )->from ( 'Admin\Entity\HdOffrePrix', 'o' )->where ( 'o.idfkrfq = :idfkrfq' )->setParameter ( 'idfkrfq', $r->getIdRfq () );
							$rs_offres = $qb->getQuery ()->getResult ();
							if (count ( $rs_offres ) > 0) {
								foreach ( $rs_offres as $o ) {
									
									// hd_flux_discussion_devis
									$TAB_COMMENTS = array ();
									$qb = $this->getEntityManager ()->createQueryBuilder ();
									$qb->select ( 'c' )->from ( 'Admin\Entity\HdFluxDiscussionDevis', 'c' )->where ( 'c.idfkoffreprix = :idfkoffreprix' )->setParameter ( 'idfkoffreprix', $o->getId () );
									$rs_cmts = $qb->getQuery ()->getResult ();
									if (count ( $rs_cmts ) > 0) {
										foreach ( $rs_cmts as $c ) {
											// $c=new HdFluxDiscussionDevis();
											
											$dateCreationComment = $c->getDatemsg ();
											$strHoursMinComment = $dateCreationComment->format ( 'H:i:s' );
											$strDayComment = $dateCreationComment->format ( 'd' );
											$newCreationDateComment = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayComment . ' ' . $strHoursMinComment );
											
											$TAB_COMMENTS [] = array (
													'ID' => $c->getId (),
													'COMMENT_DATE' => $newCreationDateComment->format ( 'Y-m-d H:i:s' ), // $c->getDatemsg (),
													'COMMENT_CONTENT' => $c->getContentmsg (),
													'ID_USER' => $c->getIdfkuser (),
													'ID_OFFRE_PRIX' => $c->getIdfkoffreprix (),
													'ID_RFQ' => $c->getIdfkrfq (),
													'ID_DEVIS' => $c->getIdfkquote () 
											);
										}
									}
									
									$DATA_FILES_OFFRE = array ();
									$qb = $this->getEntityManager ()->createQueryBuilder ();
									$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idoffreprix = :idoffreprix' )->setParameter ( 'idoffreprix', $o->getId () );
									$rs_files_offres = $qb->getQuery ()->getResult ();
									if (count ( $rs_files_offres ) > 0) {
										foreach ( $rs_files_offres as $f ) {
											
											$dateCreationFile = $f->getFiledate ();
											$strHoursMinFile = $dateCreationFile->format ( 'H:i:s' );
											$strDayFile = $dateCreationFile->format ( 'd' );
											$newCreationDateFile = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayFile . ' ' . $strHoursMinFile );
											
											$FILE_PATH = base64_decode ( $f->getFilepath () );
											$NEW_FILE_PATH = base64_encode ( 'uploads_preprod/documents_' . $str_month . '_' . $str_year . '/' . $FILE_PATH );
											
											$DATA_FILES_OFFRE [] = array (
													'ID' => $f->getId (),
													'FILE_NAME' => $f->getFilename (),
													'FILE_DATE' => $newCreationDateFile->format ( 'Y-m-d H:i:s' ), // $f->getFiledate (),
													'FILE_PATH' => $NEW_FILE_PATH, // $f->getFilepath (),
													'FILE_TYPE' => $f->getFiletype (),
													'FILE_DESC' => $f->getFiledesc (),
													'FILE_ID_OFFRE' => $f->getIdoffreprix (),
													'FILE_ID_USER' => $f->getIdfkuser (),
													'FILE_ID_DEVIS' => $f->getIdfkquote () 
											);
										}
									}
									
									$dateCreationOffre = $o->getDateoffreprix ();
									$strHoursMinOffre = $dateCreationOffre->format ( 'H:i:s' );
									$strDayOffre = $dateCreationOffre->format ( 'd' );
									$newCreationDateOffre = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayOffre . ' ' . $strHoursMinOffre );
									
									$DATA_OFFRE [] = array (
											'ID' => $o->getId (),
											'OFFRE_OLD_ID' => $o->getId (),
											'OFFRE_ELEMENTS_MANQUANTS' => $o->getIsoffreelementsmanquants (),
											'OFFRE_DATE_CREATION' => $newCreationDateOffre->format ( 'Y-m-d H:i:s' ), // $o->getDateoffreprix (),
											'OFFRE_ETAT' => $o->getEtatoffreprix (),
											'OFFRE_PRIX' => $o->getPrix (),
											'OFFRE_DELAI' => $o->getLivraison (),
											'OFFRE_REFERENCE' => $o->getReferencefrs (),
											'OFFRE_TXT_CODE_REFUS' => $o->getTxtcoderefus (),
											'OFFRE_COMMENT' => $o->getComment (),
											'OFFRE_ID_RFQ' => $o->getIdfkrfq (),
											'OFFRE_ID_SUPPLIER' => $o->getIdfksupplier (),
											'TAB_COMMENTS' => $TAB_COMMENTS,
											'DATA_FILES_OFFRE' => $DATA_FILES_OFFRE 
									);
								}
							}
							
							$dateCreationRfq = $r->getDatecreationrfq ();
							$strHoursMinRfq = $dateCreationRfq->format ( 'H:i:s' );
							$strDayRfq = $dateCreationRfq->format ( 'd' );
							$newCreationDateRfq = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayRfq . ' ' . $strHoursMinRfq );
							
							$DATA_RFQ [] = array (
									'ID' => $r->getIdRfq (),
									'RFQ_OLD_ID' => $r->getIdRfq (),
									'RFQ_DATE_CREATION_DEMANDE' => $newCreationDateRfq->format ( 'Y-m-d H:i:s' ), // $r->getDatecreationrfq (),
									'RFQ_ETAT_DEMANDE' => $r->getEtatdemande (),
									'RFQ_FK_OFFRE' => ($r->getIdfkoffreprix () != null) ? $r->getIdfkoffreprix ()->getId () : null,
									'RFQ_QUOTE' => $r->getIfkquote ()->getId (),
									'RFQ_SUPPLIER' => $r->getIdfksupplier ()->getId (),
									'OFFRES' => $DATA_OFFRE 
							);
						}
					}
					
					/**
					 * Récupération des documents hd_files_quote
					 */
					$DATA_FILES = array ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesQuote', 'f' )->where ( 'f.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $q->getId () )->andWhere ( 'f.idoffreprix = 0' );
					$rs_files = $qb->getQuery ()->getResult ();
					if (count ( $rs_files ) > 0) {
						foreach ( $rs_files as $f ) {
							
							$dateCreationFile = $f->getFiledate ();
							$strHoursMinFile = $dateCreationFile->format ( 'H:i:s' );
							$strDayFile = $dateCreationFile->format ( 'd' );
							$newCreationDateFile = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayFile . ' ' . $strHoursMinFile );
							
							$FILE_PATH = base64_decode ( $f->getFilepath () );
							$NEW_FILE_PATH = base64_encode ( 'uploads_preprod/documents_' . $str_month . '_' . $str_year . '/' . $FILE_PATH );
							
							$DATA_FILES [] = array (
									'ID' => $f->getId (),
									'FILE_NAME' => $f->getFilename (),
									'FILE_DATE' => $newCreationDateFile->format ( 'Y-m-d H:i:s' ), // $f->getFiledate (),
									'FILE_PATH' => $NEW_FILE_PATH, // $f->getFilepath (),
									'FILE_TYPE' => $f->getFiletype (),
									'FILE_DESC' => $f->getFiledesc (),
									'FILE_ID_OFFRE' => $f->getIdoffreprix (),
									'FILE_ID_USER' => $f->getIdfkuser (),
									'FILE_ID_DEVIS' => $f->getIdfkquote () 
							);
						}
					}
					
					/**
					 * Récupération des élements hd_elements_quote
					 */
					$DATA_ELEMENT = array ();
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $q->getId () );
					$rs_els = $qb->getQuery ()->getResult ();
					if (count ( $rs_els ) > 0) {
						foreach ( $rs_els as $e ) {
							$DATA_ELEMENT [] = array (
									'ID' => $e->getId (),
									'ELEMENT_TITRE' => $e->getElementtitle (),
									'ELEMENT_FORMAT_SELECT' => $e->getTxtformatselect (),
									'ELEMENT_FORMAT' => $e->getTxtformat (),
									'ELEMENT_IMPRESSION_SELECT' => $e->getTxtprintselect (),
									'ELEMENT_IMPRESSION' => $e->getTxtprint (),
									'ELEMENT_SUPPORT' => $e->getTxtsupport (),
									'ELEMENT_GRAMMAGE' => $e->getTxtgrammage (),
									'ELEMENT_AUTRE_SUPPORT' => $e->getTxtautresupport (),
									'ELEMENT_FACONNAGE_SELECT' => $e->getTxtfaconnageselect (),
									'ELEMENT_FACONNAGE' => $e->getTxtfaconnage (),
									'ELEMENT_FINITION_SELECT' => $e->getTxtfinitionselect (),
									'ELEMENT_FINITION' => $e->getTxtfinition (),
									'ELEMENT_DESC_SELECT' => $e->getTxtelementdescriptionselect (),
									'ELEMENT_DESC' => $e->getTxtelementdescription (),
									'ELEMENT_ID_CONFIGURED_ELEMENT' => $e->getIdconfiguredelement (),
									'ELEMENT_NB_PLI' => $e->getTxtelementnbpli (),
									'ELEMENT_FORMAT_OUVERT' => $e->getTxtelementformatouvert (),
									'ELEMENT_FORMAT_OUVERT_SELECT' => $e->getTxtelementformatouvertselect (),
									'QUOTE' => $e->getIdfkquote ()->getId () 
							);
						}
					}
					/**
					 * Récupération devis hd_quote
					 */
					$NEW_DEVIS_DATE_EXPIRATION = new \DateTime ( $newCreationDateQuote->format ( 'Y-m-d H:i:s' ) );
					$interval = new \DateInterval ( 'P1M' );
					$NEW_DEVIS_DATE_EXPIRATION->add ( $interval );
					
					$DATA_QUOTE = array (
							'ID' => $q->getId (),
							'DEVIS_NUM' => $newQuoteNumber, // $q->getQuotenumber(),
							'DEVIS_CLIENT' => $q->getIdfkclient (),
							'DEVIS_DATE_CREATION' => $newCreationDateQuote->format ( 'Y-m-d H:i:s' ), // $q->getDatecreationquote (),
							'DEVIS_DATE_UPDATE' => $newCreationDateQuote->format ( 'Y-m-d H:i:s' ), // $q->getDateupdatequote (),
							'DEVIS_CONTACT' => $q->getIdfkcontact (),
							'DEVIS_PAS_ENVOI_AUTO' => $q->getOptionpasenvoiauto (),
							'DEVIS_CONTACT_AUTRE' => $q->getAutrecontact (),
							'DEVIS_TYPE_PRODUIT' => $q->getIdfkfamilyproduct (),
							'DEVIS_ID_PRODUIT_QUOTE' => $q->getIdproductquote (),
							'DEVIS_TITRE' => $q->getQuotetitle (),
							'DEVIS_SELECT_QUANTITIES' => $q->getQuantityselect (),
							'DEVIS_QUANTITE' => $q->getQuantity (),
							'DEVIS_DELAI' => $q->getDelai (),
							'DEVIS_CONTACT_EMAIL' => $q->getEmailcontact (),
							'DEVIS_CONTACT_TEL' => $q->getTelcontact (),
							'DEVIS_CONTACT_MOBILE' => $q->getMobilecontact (),
							'DEVIS_SELECT_NB_MODELES' => $q->getTxtnbmodel (),
							'DEVIS_AUTRE_NB_MODELES' => $q->getTxtautrenbmodel (),
							'DEVIS_DESCRIPTION' => $q->getTxtdescription (),
							'DEVIS_PAO_OPTION' => $q->getTxtoptionpao (),
							'DEVIS_TXT_PREPRESS_PAO' => $q->getTxtprepresspao (),
							'DEVIS_TXT_EMBALLAGE' => $q->getTxtemballage (),
							'DEVIS_TXT_EXPEDITION' => $q->getTxtexpedition (),
							'DEVIS_SELECT_TXT_ASSEMBLAGE' => $q->getTxtassemblageselect (),
							'DEVIS_TXT_ASSEMBLAGE' => $q->getTxtassemblage (),
							'DEVIS_TXT_REM_GENERAL' => $q->getTxtremgeneral (),
							'DEVIS_SELECT_TXT_FININITION_GLOBAL' => $q->getTxtfinitiongenralselect (),
							'DEVIS_TXT_FACONNAGE_FIN_GENERAL' => $q->getTxtfaconnagefingenral (),
							'DEVIS_PRIX_PROPOSE' => $q->getPrixpropose (),
							'DEVIS_PRIX_PAO' => $q->getPrixpao (),
							'DEVIS_PRIX_FOURNISSEUR' => $q->getPrixfournisseur (),
							'DEVIS_PRIX_VALIDE' => $q->getPrixvalide (),
							'DEVIS_STATUS' => $q->getQuotestatus (),
							'DEVIS_FOURNISSEUR' => ($q->getIdfksupplier () != null) ? $q->getIdfksupplier ()->getId () : '',
							'DEVIS_RFQ_RETENU' => $q->getIdrfqretenu (),
							'DEVIS_DATE_EXPIRATION' => $NEW_DEVIS_DATE_EXPIRATION->format ( 'Y-m-d H:i:s' ), // $q->getDateexpiration (),
							'DEVIS_CONDITIONS_PAIEMENT' => $q->getConditionpaiment (),
							'DEVIS_TXT_ADRESSE_FACTURATION_1' => $q->getAdressfacturationone (),
							'DEVIS_TXT_ADRESSE_FACTURATION_2' => $q->getAdressfacturationtwo (),
							'DEVIS_CP_FACTURATION' => $q->getZipcodefacturation (),
							'DEVIS_CITY_FACTURATION' => $q->getCityfacturation (),
							'DEVIS_TXT_PRECISIONS' => $q->getTxtprecisionfacturation (),
							'DEVIS_CUSTOMER_MARGIN_CODE' => $q->getCommercialname (),
							'DEVIS_COMMERCIAL_CODE' => $q->getCommercialcode (),
							'DEVIS_TXT_CODE_REFUS' => $q->getTxtcoderefus (),
							'DEVIS_TXT_COMMENT_ACTIONS' => $q->getTxtcmtactionsrefusoracceptation (),
							'DEVIS_IS_INJECTED_CRM' => $q->getIsinjectedincrm (),
							'DEVIS_USER' => $q->getIdfkuser (),
							'DEVIS_SELECT_TYPE_TRANSPORT' => $q->getTxttransportselect (),
							'DEVIS_TYPE_EMBALLAGE' => $q->getTypeemballage (),
							'DEVIS_QTE_GLOBAL_EMBALLAGE' => $q->getQteglobalemballage () 
					);
					$TAB_DEVIS [] = array (
							'DATA_QUOTE' => $DATA_QUOTE,
							'DATA_ELEMENTS' => $DATA_ELEMENT,
							'DATA_FILES' => $DATA_FILES,
							'DATA_RFQS' => $DATA_RFQ,
							'DATA_EVENTS' => $DATA_EVENTS,
							// 'DATA_HISTORY_MAIL' => $DATA_HISTORY_MAIL
							'DATA_JOB_INFOS' => $this->getJobInfos ( $q->getId () ) 
					);
				}
			}
			
			$tabjson [] = array (
					'QUOTE' => $TAB_DEVIS 
			);
		}
		echo json_encode ( $tabjson );
		exit ();
	}
	/**
	 * Cette méthode appelle le get du preprod
	 */
	public function insertJsonQuotesJobsInProdAction() {
		$idMin = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idMin' );
		$idMax = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idMax' );
		if ($idMin > 0 && $idMax > 0) {
			$admin_tools = $this->AdminTools ();
			$config = $this->getServiceLocator ()->get ( 'config' );
			$url = $config ['module_config'] ['url_preprod_base'];
			$urlPreprodBase = $url . '/get_json_quotes_jobs_from_preprod/' . $idMin . '/' . $idMax;
			
			// Initiate curl
			$ch = curl_init ();
			// Will return the response, if false it print the response
			curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// Set the url
			curl_setopt ( $ch, CURLOPT_URL, $urlPreprodBase );
			// Execute
			$result = curl_exec ( $ch );
			// Closing
			curl_close ( $ch );
			
			$data = json_decode ( $result, true );
			
			// var_dump($data);
			// die();
			
			if (count ( $data ) > 0) {
				foreach ( $data as $d ) {
					$TAB_QUOTES = $d ['QUOTE'];
					if (count ( $TAB_QUOTES ) > 0) {
						foreach ( $TAB_QUOTES as $TQ ) {
							// Traitement devis
							$DATA_QUOTE = $TQ ['DATA_QUOTE'];
							$DATA_ELEMENTS = $TQ ['DATA_ELEMENTS'];
							$DATA_FILES = $TQ ['DATA_FILES'];
							$DATA_EVENTS = $TQ ['DATA_EVENTS'];
							$DATA_RFQS = $TQ ['DATA_RFQS'];
							
							$quoteNumber = $DATA_QUOTE ["DEVIS_NUM"];
							$ID_QUOTE = $admin_tools->getIdQuoteByQuoteNumber ( $quoteNumber );
							
							$DATA_QUOTE ["ID"] = $ID_QUOTE;
							$DATA_QUOTE ["DEVIS_DATE_CREATION"] = new \DateTime ( $DATA_QUOTE ["DEVIS_DATE_CREATION"] );
							$DATA_QUOTE ["DEVIS_DATE_UPDATE"] = new \DateTime ( $DATA_QUOTE ["DEVIS_DATE_UPDATE"] );
							$DATA_QUOTE ["DEVIS_DATE_EXPIRATION"] = new \DateTime ( $DATA_QUOTE ["DEVIS_DATE_EXPIRATION"] );
							$DEVIS_RFQ_RETENU = $DATA_QUOTE ["DEVIS_RFQ_RETENU"];
							
							$idFrs = $DATA_QUOTE ["DEVIS_FOURNISSEUR"];
							if ($idFrs > 0) {
								$frs = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idFrs );
								$DATA_QUOTE ["DEVIS_FOURNISSEUR"] = $frs;
							}
							
							$ID_QUOTE = $admin_tools->manageQuoteMigration ( $DATA_QUOTE );
							if ($ID_QUOTE > 0) {
								$q = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $ID_QUOTE );
								// Traitement des éléments
								if (count ( $DATA_ELEMENTS ) > 0) {
									foreach ( $DATA_ELEMENTS as $DATA_EL ) {
										$DATA_EL ['ID'] = $admin_tools->getIdElementByIdQuoteAndTitle ( $ID_QUOTE, $DATA_EL ['ELEMENT_TITRE'] );
										$DATA_EL ['QUOTE'] = $q;
										$ID_ELEMENT = $admin_tools->manageQuoteElements ( $DATA_EL );
									}
								}
								// Traitement des fichiers devis
								if (count ( $DATA_FILES ) > 0) {
									foreach ( $DATA_FILES as $DATA_FILE ) {
										// var_dump($DATA_FILE);
										$DATA_FILE ['ID'] = $admin_tools->getIdFileByIdQuoteAndNameFile ( $ID_QUOTE, $DATA_FILE ['FILE_NAME'] );
										$DATA_FILE ['FILE_ID_DEVIS'] = $ID_QUOTE;
										$DATA_FILE ["FILE_DATE"] = new \DateTime ( $DATA_FILE ["FILE_DATE"] );
										$ID_FILE = $admin_tools->manageQuoteFile ( $DATA_FILE );
									}
								}
								// Traitement des events
								if (count ( $DATA_EVENTS ) > 0) {
									foreach ( $DATA_EVENTS as $DATA_EVENT ) {
										$DATA_EVENT ['ID'] = $admin_tools->getIdEventByIdQuoteAndContentEvent ( $ID_QUOTE, $DATA_EVENT ['EVENT_CONTENT'] );
										$DATA_EVENT ['EVENT_ID_DEVIS'] = $ID_QUOTE;
										$DATA_EVENT ["EVENT_DATE"] = new \DateTime ( $DATA_EVENT ["EVENT_DATE"] );
										$ID_EVENT = $admin_tools->manageEvents ( $DATA_EVENT );
									}
								}
								// Traitement des rfqs
								if (count ( $DATA_RFQS ) > 0) {
									foreach ( $DATA_RFQS as $DATA_RFQ ) {
										// var_dump($DATA_RFQ);
										$DATA_RFQ ['ID'] = $admin_tools->getIdRfqByIdQuoteAndOldId ( $ID_QUOTE, $DATA_RFQ ['RFQ_OLD_ID'] );
										$DATA_RFQ ['RFQ_QUOTE'] = $q;
										$DATA_RFQ ["RFQ_DATE_CREATION_DEMANDE"] = new \DateTime ( $DATA_RFQ ["RFQ_DATE_CREATION_DEMANDE"] );
										$RFQ_FK_OFFRE = $DATA_RFQ ["RFQ_FK_OFFRE"];
										$DATA_RFQ ["RFQ_FK_OFFRE"] = null;
										$idFrsRfq = $DATA_RFQ ["RFQ_SUPPLIER"];
										if ($idFrsRfq > 0) {
											$frs_rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $idFrsRfq );
											$DATA_RFQ ["RFQ_SUPPLIER"] = $frs_rfq;
										}
										$ID_RFQ = $admin_tools->manageRfq ( $DATA_RFQ );
										if ($ID_RFQ > 0) {
											// On met a jour le champ idRfqRetenu de hd_quote
											if ($DEVIS_RFQ_RETENU == $DATA_RFQ ['RFQ_OLD_ID']) {
												// $q=new HdQuote();
												$q->setIdrfqretenu ( $ID_RFQ );
												$this->getEntityManager ()->persist ( $q );
												$this->getEntityManager ()->flush ();
											}
											
											$DATA_OFFRES = $DATA_RFQ ['OFFRES'];
											if (count ( $DATA_OFFRES ) > 0) {
												foreach ( $DATA_OFFRES as $DATA_OFFRE ) {
													$DATA_OFFRE ['ID'] = $admin_tools->getIdOffreByIdRfqAndOldId ( $ID_RFQ, $DATA_OFFRE ['OFFRE_OLD_ID'] );
													$DATA_OFFRE ['OFFRE_ID_RFQ'] = $ID_RFQ;
													$DATA_OFFRE ["OFFRE_DATE_CREATION"] = new \DateTime ( $DATA_OFFRE ["OFFRE_DATE_CREATION"] );
													// var_dump($DATA_OFFRE['ID']);
													$ID_OFFRE = $admin_tools->manageOffre ( $DATA_OFFRE );
													if ($ID_OFFRE > 0) {
														$offre = $this->getEntityManager ()->find ( 'Admin\Entity\HdOffrePrix', $ID_OFFRE );
														// Mettre a jour rfq
														if ($RFQ_FK_OFFRE == $DATA_OFFRE ['OFFRE_OLD_ID']) {
															$rfq = $this->getEntityManager ()->find ( 'Admin\Entity\HdRfq', $ID_RFQ );
															$rfq->setIdfkoffreprix ( $offre );
															$this->getEntityManager ()->persist ( $rfq );
															$this->getEntityManager ()->flush ();
														}
														// Insérer les fichiers de l'offre
														$DATA_FILES_OFFRE = $DATA_OFFRE ['DATA_FILES_OFFRE'];
														if (count ( $DATA_FILES_OFFRE ) > 0) {
															foreach ( $DATA_FILES_OFFRE as $DATA_FILE ) {
																$DATA_FILE ['ID'] = $admin_tools->getIdFileByIdQuoteAndNameFile ( $ID_QUOTE, $DATA_FILE ['FILE_NAME'], $ID_OFFRE );
																$DATA_FILE ['FILE_ID_DEVIS'] = $ID_QUOTE;
																$DATA_FILE ["FILE_DATE"] = new \DateTime ( $DATA_FILE ["FILE_DATE"] );
																$DATA_FILE ["FILE_ID_OFFRE"] = $ID_OFFRE;
																$ID_FILE = $admin_tools->manageQuoteFile ( $DATA_FILE );
															}
														}
														// Insérer les commentaires hd_flux_discussion
														$DATA_COMMENTS = $DATA_OFFRE ['TAB_COMMENTS'];
														if (count ( $DATA_COMMENTS ) > 0) {
															foreach ( $DATA_COMMENTS as $DATA_COMMENT ) {
																// var_dump($DATA_COMMENT);
																$DATA_COMMENT ['ID'] = $admin_tools->getIdCommentByInfos ( $ID_QUOTE, $ID_RFQ, $ID_OFFRE, $DATA_COMMENT ['COMMENT_CONTENT'] );
																$DATA_COMMENT ['COMMENT_DATE'] = new \DateTime ( $DATA_COMMENT ["COMMENT_DATE"] );
																$DATA_COMMENT ['ID_DEVIS'] = $ID_QUOTE;
																$DATA_COMMENT ['ID_RFQ'] = $ID_RFQ;
																$DATA_COMMENT ['ID_OFFRE_PRIX'] = $ID_OFFRE;
																$ID_COMMENT = $admin_tools->manageFluxDiscussionDevis ( $DATA_COMMENT );
															}
														}
													}
												}
											}
										}
									}
								}
								
								// Insérer la partie job
								$DATA_JOB_INFOS = $TQ ['DATA_JOB_INFOS'];
								// var_dump($DATA_JOB_INFOS);
								if (count ( $DATA_JOB_INFOS ) > 0) {
									$DATA_JOB = $DATA_JOB_INFOS ['DATA_JOB'];
									// var_dump($DATA_JOB);
									if (count ( $DATA_JOB ) > 0) {
										$JOBNUMBER = $DATA_JOB ['JOB_NUMBER'];
										// echo $JOBNUMBER.'<br>';
										$DATA_JOB ['JOB_ID'] = $admin_tools->getIdJobByJobNumberAndQuote ( $JOBNUMBER, $ID_QUOTE );
										// echo $DATA_JOB['JOB_ID'];
										// die();
										
										$DATA_JOB ['DATE_CREATE'] = new \DateTime ( $DATA_JOB ["DATE_CREATE"] );
										$DATA_JOB ['JOB_IFKQUOTE'] = $ID_QUOTE;
										$jobstate = null;
										if ($DATA_JOB ['JOB_STATEID']) {
											$jobstate = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstate', $DATA_JOB ['JOB_STATEID'] );
										}
										$jobstatus = null;
										if ($DATA_JOB ['JOB_JOBSTATUSID']) {
											// $jobstatus = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', $DATA_JOB ['JOB_JOBSTATUSID'] );
											// Passer tous en terminé 3
											$jobstatus = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', 3 );
										}
										
										$DATA_JOB ['JOB_STATEID'] = $jobstate;
										$DATA_JOB ['JOB_JOBSTATUSID'] = $jobstatus;
										
										$frs = null;
										if ($DATA_JOB ["JOB_IDFKSUPPLIER"] > 0) {
											$frs = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $DATA_JOB ["JOB_IDFKSUPPLIER"] );
										}
										$DATA_JOB ["JOB_IDFKSUPPLIER"] = $frs;
										
										if ($DATA_JOB ["JOB_DAT_BAT"] != null) {
											$DATA_JOB ['JOB_DAT_BAT'] = new \DateTime ( $DATA_JOB ["JOB_DAT_BAT"] );
										}
										
										$DATA_JOB ["JOB_IFKQUOTE"] = $q;
										
										if ($DATA_JOB ["JOB_IDFKUSER"] > 0) {
											$DATA_JOB ["JOB_IDFKUSER"] = $this->getEntityManager ()->find ( 'Admin\Entity\User', $DATA_JOB ["JOB_IDFKUSER"] );
										}
										
										$ID_JOB = $admin_tools->manageJobMigration ( $DATA_JOB );
										// echo $ID_JOB;
										
										if ($ID_JOB > 0) {
											$JOB = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $ID_JOB );
											// Insérer les élements hd_elements_job
											$DATA_ELEMENTS_JOB = $DATA_JOB ['DATA_ELEMENTS_JOB'];
											// var_dump($DATA_ELEMENTS_JOB);
											if (count ( $DATA_ELEMENTS_JOB ) > 0) {
												foreach ( $DATA_ELEMENTS_JOB as $DATA_ELEMENT ) {
													$DATA_ELEMENT ['ID'] = $admin_tools->getIdElementByIdJobAndTitle ( $ID_JOB, $DATA_ELEMENT ['ELEMENT_TITRE'] );
													// echo $ID_JOB.'====>'.$DATA_ELEMENT['ID'];
													// die();
													$DATA_ELEMENT ['JOB'] = $JOB;
													// new HdElementsJob();
													$ID_EL = $admin_tools->manageElementsJobMigration ( $DATA_ELEMENT );
													// echo $ID_EL;
												}
											}
											// Insérer les commentaires DATA_COMMENTS_JOB
											$DATA_COMMENTS_JOB = $DATA_JOB ['DATA_COMMENTS_JOB'];
											if (count ( $DATA_COMMENTS_JOB ) > 0) {
												foreach ( $DATA_COMMENTS_JOB as $DATA_COMMENT ) {
													$DATA_COMMENT ['ID'] = $admin_tools->getIdCommentByIdJobAndContent ( $ID_JOB, $DATA_COMMENT ['COMMENT_CONTENT'] );
													$DATA_COMMENT ['COMMENT_IDJOB'] = $ID_JOB;
													$DATA_COMMENT ["COMMENT_DATE_CREATION"] = new \DateTime ( $DATA_COMMENT ["COMMENT_DATE_CREATION"] );
													$COMMENT = $admin_tools->manageComment ( $DATA_COMMENT );
												}
											}
											// Insérer les évenements DATA_HISTORY_JOB
											$DATA_EVENTS_JOB = $DATA_JOB ['DATA_HISTORY_JOB'];
											if (count ( $DATA_EVENTS_JOB ) > 0) {
												foreach ( $DATA_EVENTS_JOB as $DATA_EVENT ) {
													$DATA_EVENT ['ID'] = $admin_tools->getIdEventByIdJobAndContentEvent ( $ID_JOB, $DATA_EVENT ['EVENT_CONTENT'] );
													$DATA_EVENT ['EVENT_ID_JOB'] = $ID_JOB;
													$DATA_EVENT ["EVENT_DATE"] = new \DateTime ( $DATA_EVENT ["EVENT_DATE"] );
													$ID_EVENT = $admin_tools->manageEvents ( $DATA_EVENT );
												}
											}
											// Insérer dans la table DATA_MEDIA_JOB
											$DATA_MEDIA_JOB = $DATA_JOB ['DATA_MEDIA_JOB'];
											if (count ( $DATA_MEDIA_JOB ) > 0) {
												foreach ( $DATA_MEDIA_JOB as $DATA_MEDIA ) {
													$DATA_MEDIA ['ID'] = $admin_tools->getIdMediaByIdJobAndPathNameAndIsProdFile ( $ID_JOB, $DATA_MEDIA ['PATHNAME'], $DATA_MEDIA ['MEDIANAMEBAT'], $DATA_MEDIA ['ISPRODFILE'] );
													$DATA_MEDIA ["DATE"] = new \DateTime ( $DATA_MEDIA ["DATE"] );
													$DATA_MEDIA ["IDJOBS"] = $JOB;
													$MEDIA = $admin_tools->manageMedia ( $DATA_MEDIA );
													
													// Inserer JOBBAT
													if ($MEDIA != null) {
														$ID_MEDIA = $MEDIA->getId ();
														$DATA_JOB_BAT = $DATA_MEDIA ['DATA_JOB_BAT'];
														if (count ( $DATA_JOB_BAT ) > 0) {
															foreach ( $DATA_JOB_BAT as $DATA_JOBBAT ) {
																$DATA_JOBBAT ['ID'] = $admin_tools->getIdJobBatByIdJobAndIdMedia ( $ID_JOB, $ID_MEDIA, $DATA_JOBBAT ['VERSIONBAT'] );
																$DATA_JOBBAT ['IDJOB'] = $JOB;
																$DATA_JOBBAT ['IDMEDIA'] = $MEDIA;
																$JOBBAT = $admin_tools->manageFileBat ( $DATA_JOBBAT );
															}
														}
													}
												}
											}
											
											// Insérer les adresses livraison DATA_CMD_HAS_ADRESS_LIVRAISON
											$DATA_CMD_HAS_ADRESS_LIVRAISON = $DATA_JOB ['DATA_CMD_HAS_ADRESS_LIVRAISON'];
											// var_dump($DATA_CMD_HAS_ADRESS_LIVRAISON);
											if (count ( $DATA_CMD_HAS_ADRESS_LIVRAISON ) > 0) {
												foreach ( $DATA_CMD_HAS_ADRESS_LIVRAISON as $DATA_CMD_HAS ) {
													
													// Insérer d'abord hd_adresse_livraison DATA_ADRESS_LIVRAISON
													$DATA_ADRESS_LIVRAISON = $DATA_CMD_HAS ['DATA_ADRESS_LIVRAISON'];
													$DATA_ADRESS_LIVRAISON ['ID'] = $admin_tools->getIdAdressLivraisonByLabelAndIdCustomer ( $DATA_ADRESS_LIVRAISON ['Libelle'], $DATA_ADRESS_LIVRAISON ['IdCostomer'] );
													$adresseL = $admin_tools->manageAdresseLivraison ( $DATA_ADRESS_LIVRAISON );
													if ($adresseL != null) {
														$idAdress = $adresseL->getId ();
														$qte = $DATA_CMD_HAS ['quantite'];
														$DATA_CMD_HAS ['ID'] = $admin_tools->getIdLineAdressJob ( $idAdress, $ID_JOB, $qte );
														$DATA_CMD_HAS ['adresse'] = $adresseL;
														$DATA_CMD_HAS ['idcommande'] = $JOB;
														
														if (isset ( $DATA_CMD_HAS ['DATE_Prevu'] )) {
															$DATA_CMD_HAS ['DATE_Prevu'] = new \DateTime ( $DATA_CMD_HAS ["DATE_Prevu"] );
														}
														if (isset ( $DATA_CMD_HAS ['DATE_expedition'] )) {
															$DATA_CMD_HAS ['DATE_expedition'] = new \DateTime ( $DATA_CMD_HAS ["DATE_expedition"] );
														}
														if (isset ( $DATA_CMD_HAS ['Daterecu'] )) {
															$DATA_CMD_HAS ['Daterecu'] = new \DateTime ( $DATA_CMD_HAS ["Daterecu"] );
														}
														
														if ($DATA_CMD_HAS ['contact'] > 0) {
															// new Contact();
															$DATA_CMD_HAS ['contact'] = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $DATA_CMD_HAS ['contact'] );
														} else {
															$DATA_CMD_HAS ['contact'] = null;
														}
														
														// var_dump($DATA_CMD_HAS);
														$idCmdHasAdr = $admin_tools->manageHdCommandeHasAdresseLivraison ( $DATA_CMD_HAS );
														// echo $idCmdHasAdr;
														// DATA_EXPEDITIONS hd_expedition_cmd_has_adress
														if ($idCmdHasAdr > 0) {
															$DATA_EXPEDITIONS = $DATA_CMD_HAS ['DATA_EXPEDITIONS'];
															if (count ( $DATA_EXPEDITIONS ) > 0) {
																foreach ( $DATA_EXPEDITIONS as $E ) {
																	$E ['ID'] = $admin_tools->getIdLineExpedition ( $idCmdHasAdr, $E ['quantite_liv'] );
																	$E ['id_cmd_has_adresse'] = $this->getEntityManager ()->find ( 'Admin\Entity\HdCommandeHasAdresseLivraison', $idCmdHasAdr );
																	if (isset ( $E ['DATE_expedition'] )) {
																		$E ['DATE_expedition'] = new \DateTime ( $E ["DATE_expedition"] );
																	}
																	$idExp = $admin_tools->manageExpeditionquantiteMigration ( $E );
																	// echo $idExp;
																}
															}
														}
													}
												}
											}
										}
									}
								}
							}
							// var_dump($ID_QUOTE);
						}
					}
				}
			}
		}
		// var_dump($data);
		exit ();
	}
	public function getJobInfos($idDevis) {
		$config = $this->getServiceLocator ()->get ( 'config' );
		$str_date_job_recuperation = $config ['module_config'] ['str_date_devis_recuperation'];
		$str_month = $config ['module_config'] ['str_month'];
		$str_year = $config ['module_config'] ['str_year'];
		$DATA_JOB_INFOS = array ();
		if ($idDevis > 0) {
			
			$rs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Job' )->findBy ( [ 
					'ifkquote' => $idDevis 
			], [ ] );
			if (count ( $rs ) > 0) {
				
				$job = $rs [0];
				
				// $job=new Job();
				
				$jobNumber = $job->getJobnumber ();
				// changer le numero du job au mois 05/2018
				$dateCreation = $job->getDate ();
				$strDateToReplace = $dateCreation->format ( 'Ym' );
				$strDay = $dateCreation->format ( 'd' );
				$strHoursMin = $dateCreation->format ( 'H:i:s' );
				// echo $strDateToReplace;
				$newJobNumber = str_replace ( $strDateToReplace, $str_date_job_recuperation, $jobNumber );
				$newCreationDateQuote = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDay . ' ' . $strHoursMin );
				
				$jobDateBat = $job->getBatdate ();
				$newJobDateBat = null;
				if ($jobDateBat != null) {
					$strBatDateToReplace = $jobDateBat->format ( 'Ym' );
					$strDayBat = $jobDateBat->format ( 'd' );
					$strBatHoursMin = $jobDateBat->format ( 'H:i:s' );
					$newJobDateBat = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayBat . ' ' . $strBatHoursMin );
				}
				
				$DATA_EVENTS = array ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'e' )->from ( 'Admin\Entity\HdEvents', 'e' )->where ( 'e.idjob = :idjob' )->setParameter ( 'idjob', $job->getIdjob () );
				$rs_events = $qb->getQuery ()->getResult ();
				if (count ( $rs_events ) > 0) {
					foreach ( $rs_events as $ev ) {
						// $ev=new HdEvents();
						$dateCreationEvent = $ev->getDateevent ();
						$strHoursMinEvent = $dateCreationEvent->format ( 'H:i:s' );
						$strDayEvent = $dateCreationEvent->format ( 'd' );
						$newCreationDateEvent = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayEvent . ' ' . $strHoursMinEvent );
						
						// Remplacer le numero devis dans event content
						$NEW_EVENT_CONTENT = str_replace ( $jobNumber, $newJobNumber, $ev->getContentevent () );
						$DATA_EVENTS [] = array (
								'ID' => $ev->getId (),
								'EVENT_TYPE' => $ev->getTypeevent (),
								'EVENT_DATE' => $newCreationDateEvent->format ( 'Y-m-d H:i:s' ), // $ev->getDateevent (),
								'EVENT_CONTENT' => $NEW_EVENT_CONTENT, // $ev->getContentevent (),
								'EVENT_COMMENT' => $ev->getComment (),
								'EVENT_TXT_CODE_REFUS' => $ev->getTxtcoderefus (),
								'EVENT_ID_DEVIS' => $ev->getIddevis (),
								'EVENT_ID_USER' => $ev->getIduser (),
								'EVENT_ID_JOB' => $ev->getIdjob () 
						);
					}
				}
				
				$DATA_ELEMENT_JOB = array ();
				// new HdElementsJob();
				$rs_elements = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdElementsJob' )->findBy ( [ 
						'idfkjob' => $job->getIdjob () 
				], [ ] );
				if (count ( $rs_elements ) > 0) {
					foreach ( $rs_elements as $e ) {
						
						$DATA_ELEMENT_JOB [] = array (
								'ID' => $e->getId (),
								'ELEMENT_TITRE' => $e->getElementtitle (),
								'ELEMENT_FORMAT' => $e->getTxtformat (),
								'ELEMENT_IMPRESSION' => $e->getTxtprint (),
								'ELEMENT_SUPPORT' => $e->getTxtsupport (),
								'ELEMENT_GRAMMAGE' => $e->getTxtgrammage (),
								'ELEMENT_AUTRE_SUPPORT' => $e->getTxtautresupport (),
								'ELEMENT_FACONNAGE' => $e->getTxtfaconnage (),
								'ELEMENT_FINITION' => $e->getTxtfinition (),
								'ELEMENT_DESC' => $e->getTxtelementdescription (),
								'JOB' => $job->getIdjob () 
						);
					}
				}
				
				$DATA_MEDIA_JOB = array ();
				$rs_medias = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Media' )->findBy ( [ 
						'idjobs' => $job->getIdjob () 
				], [ ] );
				if (count ( $rs_medias ) > 0) {
					foreach ( $rs_medias as $m ) {
						
						$NEW_PATH_NAME = 'uploads_preprod/documents_' . $str_month . '_' . $str_year . '/' . $m->getPathname ();
						// $NEW_MEDIA_NAME_BAT = str_replace ( $jobNumber, $newJobNumber, $m->getMedianamebat () );
						$NEW_MEDIA_NAME_BAT = $m->getMedianamebat ();
						
						$strDayBat = $m->getDate ()->format ( 'd' );
						$strBatHoursMin = $m->getDate ()->format ( 'H:i:s' );
						$newMeiaDate = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayBat . ' ' . $strBatHoursMin );
						
						$DATA_JOB_BAT = array ();
						
						$rs_jobbat = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Jobbat' )->findBy ( [ 
								'idmedia' => $m->getId () 
						], [ ] );
						if (count ( $rs_jobbat ) > 0) {
							foreach ( $rs_jobbat as $jb ) {
								// $jb=new Jobbat();
								$DATA_JOB_BAT [] = array (
										'ID' => $jb->getIdjobbat (),
										'VERSIONBAT' => $jb->getVersionbat (),
										'IDJOB' => $job->getIdjob (),
										'IDMEDIA' => $m->getId () 
								);
							}
						}
						
						$DATA_MEDIA_JOB [] = array (
								'ID' => $m->getId (),
								'PATHNAME' => $NEW_PATH_NAME,
								'DATE' => $newMeiaDate->format ( 'Y-m-d H:i:s' ),
								'TOKENMEDIABAT' => md5 ( $NEW_MEDIA_NAME_BAT ),
								'MEDIANAMEBAT' => $NEW_MEDIA_NAME_BAT,
								'IDJOBS' => $job->getIdjob (),
								'COMMENTSID' => $m->getCommentsid (),
								'ISPRODFILE' => $m->getIsProdfile (),
								'MEDIANAMEBATCLIENT' => $m->getMedianamebatclient (),
								'MEDIANAMEBATSIGNEE' => $m->getMedianamebatsigne (),
								'DATA_JOB_BAT' => $DATA_JOB_BAT 
						);
					}
				}
				
				$DATA_COMMENT_JOB = array ();
				// new Comment();
				$rs_comments = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Comment' )->findBy ( [ 
						'idjob' => $job->getIdjob () 
				], [ ] );
				if (count ( $rs_comments ) > 0) {
					foreach ( $rs_comments as $c ) {
						
						$strDayComment = $c->getDatecomment ()->format ( 'd' );
						$strBatHoursMin = $m->getDate ()->format ( 'H:i:s' );
						$newCommentDate = new \DateTime ( $str_year . '-' . $str_month . '-' . $strDayComment . ' ' . $strBatHoursMin );
						
						$DATA_COMMENT_JOB [] = array (
								'ID' => $c->getIdcomment (),
								'COMMENT_DATE_CREATION' => $newCommentDate->format ( 'Y-m-d H:i:s' ),
								'COMMENT_ID_USER' => $c->getUseriduser (),
								'COMMENT_CONTENT' => $c->getContentcomment (),
								'COMMENT_IDJOB' => $c->getIdjob (),
								'COMMENT_Frs' => $c->getIsfournisseur (),
								'COMMENT_CLient' => $c->getIsclientcmt (),
								'COMMENT_isready_admin' => $c->getIsreadyadmin (),
								'COMMENT_readyclient' => $c->getIsreadyclient (),
								'COMMENT_readyfrs' => $c->getIsreadyfrs () 
						);
					}
				}
				
				// hd_commande_has_adresse_livraison
				$DATA_CMD_HAS_ADRESS_LIVRAISON = array ();
				$res = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdCommandeHasAdresseLivraison' )->findBy ( [ 
						'idCommande' => $job->getIdjob () 
				], [ ] );
				if (count ( $res ) > 0) {
					foreach ( $res as $cl ) {
						// $cl=new HdCommandeHasAdresseLivraison();
						$DATA_ADRESS_LIVRAISON = array ();
						if ($cl->getIdAdresseLivraison () != null) {
							$adr = $cl->getIdAdresseLivraison ();
							
							$DATA_ADRESS_LIVRAISON = array (
									'ID' => $adr->getId (),
									'Libelle' => $adr->getLibelle (),
									'Adresse1' => $adr->getAdresse1 (),
									'Adresse2' => $adr->getAdresse2 (),
									'Adresse3' => $adr->getAdresse3 (),
									'Adresse4' => $adr->getAdresse4 (),
									'CodePostal' => $adr->getCodePostal (),
									'Ville' => $adr->getVille (),
									'Pays' => $adr->getPays (),
									'Fax' => $adr->getFax (),
									'Email' => $adr->getEmail (),
									'IsAdresseFacture' => $adr->getIsAdresseFacture (),
									'IsDefault' => $adr->getIsDefault (),
									'IdCostomer' => $adr->getIdCostomer (),
									'Codeclient' => $adr->getCodeclient (),
									'Nomclient' => $adr->getNomclient (),
									'Nomcontact' => $adr->getNomcontact (),
									'Telephone' => $adr->getTelephone (),
									'Prenomcontact' => $adr->getPrenomcontact () 
							);
						}
						
						$DATA_EXPEDITIONS = array ();
						
						$res_exp = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdExpeditionCmdHasAdress' )->findBy ( [ 
								'idCmdHasAdresse' => $cl->getId () 
						], [ ] );
						if (count ( $res_exp ) > 0) {
							foreach ( $res_exp as $ex ) {
								// $ex=new HdExpeditionCmdHasAdress();
								$DATA_EXPEDITIONS [] = array (
										'ID' => $ex->getId (),
										'id_cmd_has_adresse' => $cl->getId (),
										'quantite_liv' => $ex->getQuantite (),
										'num_bon_liv' => $ex->getNumBl (),
										'id_Transporteur' => $ex->getTransporteur (),
										'DATE_expedition' => ($ex->getDateExpidition () != null) ? $ex->getDateExpidition ()->format ( 'Y-m-d H:i:s' ) : null 
								);
							}
						}
						
						$DATA_CMD_HAS_ADRESS_LIVRAISON [] = array (
								'ID' => $cl->getId (),
								'adresse' => 0,
								'contact' => ($cl->getIdContact () != null) ? $cl->getIdContact ()->getIdcontact () : '',
								'txtcontact' => $cl->getTxtcontact (),
								'idcommande' => $job->getIdjob (),
								'quantite' => $cl->getQuantite (),
								'DATE_Prevu' => ($cl->getDateprevue () != null) ? $cl->getDateprevue ()->format ( 'Y-m-d H:i:s' ) : null,
								'DATE_expedition' => ($cl->getDateexpedie () != null) ? $cl->getDateexpedie ()->format ( 'Y-m-d H:i:s' ) : null,
								'num_bon_liv' => $cl->getIdbl (),
								'Transporteur' => $cl->getTransporteur (),
								'Daterecu' => ($cl->getDaterecu () != null) ? $cl->getDaterecu ()->format ( 'Y-m-d H:i:s' ) : null,
								'Idcustomer' => $cl->getIdcustomer (),
								'Etatexpdie' => $cl->getEtatexpdie (),
								'qte_recu' => $cl->getQuantiteRecu (),
								'qte_expedie' => $cl->getQuantiteExpedie (),
								'blfournisseur' => $cl->getBlfournisseur (),
								'DATA_ADRESS_LIVRAISON' => $DATA_ADRESS_LIVRAISON,
								'DATA_EXPEDITIONS' => $DATA_EXPEDITIONS 
						);
					}
				}
				
				$DATA_JOB = array (
						'JOB_ID' => $job->getIdjob (),
						'JOB_NUMBER' => $newJobNumber, // $job->getJobnumber (),
						'JOB_STATEID' => ($job->getJobstatesid () != null) ? $job->getJobstatesid ()->getId () : null,
						'JOB_JOBSTATUSID' => ($job->getJobstatusid () != null) ? $job->getJobstatusid ()->getId () : null,
						'QuantiteExpedieJob' => $job->getQuantiteExpedieJob (),
						'JOB_DAT_BAT' => ($newJobDateBat != null) ? $newJobDateBat->format ( 'Y-m-d H:i:s' ) : null,
						'DATE_CREATE' => $newCreationDateQuote->format ( 'Y-m-d H:i:s' ), // $job->getDate(),
						'JOB_TITLE' => $job->getTitle (),
						'JOB_PRODUCT' => $job->getProduct (),
						'JOB_QUANTITY' => $job->getQuantity (),
						'JOB_BATSENDMAILDATE' => $job->getBatsendmaildate (),
						'JOB_BATFIRSTREVIVALMAILDATE' => $job->getBatfirstrevivalmaildate (),
						'JOB_BATLASTREVIVALMAILDATE' => $job->getBatlastrevivalmaildate (),
						'JOB_SUCCESSSENDMAILBAT' => $job->getSuccesssendmailbat (),
						'JOB_DEPARTUREDATE' => $job->getDeparturedate (),
						'JOB_PRINTDATE' => $job->getPrintdate (),
						'JOB_PRINTSTATE' => $job->getPrintstate (),
						'JOB_FINISHINGDATE' => $job->getFinishingdate (),
						'JOB_FINISHINGSTATE' => $job->getFinishingstate (),
						'JOB_FABNAME' => $job->getFabname (),
						'JOB_TOKEN' => $job->getToken (),
						'JOB_CONTACTSID' => $job->getContactsid (),
						'JOB_CUSTOMERID' => $job->getCustomerid (),
						'JOB_NBMODELS' => $job->getNbmodels (),
						'JOB_ESTIMATE_PRICE' => $job->getEstimateprice (),
						'JOB_PRICE' => $job->getPrice (),
						'JOB_PRICE_FOURNISSEUR' => $job->getPricefournisseur (),
						'JOB_PRICE_PAO' => $job->getPricepao (),
						'JOB_PRICE_COMMISSION' => $job->getPricecommission (),
						'JOB_ESTIMATE_NUMBER' => $job->getEstimatenumber (),
						'JOB_ESTIMATE_VARNUMBER' => $job->getEstimatevariantnumber (),
						'JOB_DELIVERYDATE' => $job->getDeliverydate (),
						'JOB_DELIVERYNAME' => $job->getDeliveryname (),
						'JOB_DATEETATCMD' => $job->getDateEtatCmd (),
						'JOB_PACKINGID' => $job->getPackingid (),
						'JOB_IDFKSUPPLIER' => ($job->getIdfksupplier () != null) ? $job->getIdfksupplier ()->getId () : null,
						'JOB_IDJOBSTATUSPRODUCTION' => $job->getIdJobstatusproduction (),
						'JOB_IFKQUOTE' => $idDevis,
						'JOB_IS_MYHDCMD' => $job->getIsMyhdcommande (),
						'JOB_DELAILIVRAISON_FR' => $job->getDelailivraisonfr (),
						'PRODUCTID' => $job->getProductid (),
						'WEBTOEASILY' => $job->getWebtoeasily (),
						'COMMANDE_CODE_IMPUTATION' => $job->getCodeimputation (),
						'COMMANDE_NUM_BDC_EXTERNE' => $job->getNumbdcexterne (),
						'COMMANDE_PRIX_LIVRAISON' => $job->getPrixlivraison (),
						'COMMANDE_LINK_SM' => $job->getLinkvisualsm (),
						'COMMANDE_LINK_MD' => $job->getLinkvisualmd (),
						'COMMANDE_LINK_LG' => $job->getLinkvisuallg (),
						'COMMANDE_LINK_PDF' => $job->getLinkvisualpdf (),
						'COMMANDE_LINK_PDF_BAT' => $job->getLinkpdfbat (),
						'COMMERCIALNAME' => $job->getCommercialname (),
						'COMMERCIALCODE' => $job->getCommercialcode (),
						'JOB_IDFKUSER' => ($job->getIdfkuser () != null) ? $job->getIdfkuser ()->getIduser () : null,
						'JOB_PRISEENCHARGE' => $job->getPriseencharge (),
						'JOB_PRISEENCHARGEFrs' => $job->getPriseenchargefrs (),
						'JOB_PRISEENCHARGEdate' => $job->getPriseenchargedate (),
						'DATA_ELEMENTS_JOB' => $DATA_ELEMENT_JOB,
						'DATA_HISTORY_JOB' => $DATA_EVENTS,
						'DATA_MEDIA_JOB' => $DATA_MEDIA_JOB,
						'DATA_COMMENTS_JOB' => $DATA_COMMENT_JOB,
						'DATA_CMD_HAS_ADRESS_LIVRAISON' => $DATA_CMD_HAS_ADRESS_LIVRAISON 
				);
				
				$DATA_JOB_INFOS = array (
						'DATA_JOB' => $DATA_JOB 
				);
			}
		}
		return $DATA_JOB_INFOS;
	}
	public function getQuestionsQuizAction() {
		$data = array ();
		
		$data [] = array (
				'question' => "Comment avez-vous trouvé votre expérience avec le service commercial d'Havet Digital ?",
				'answers' => array (
						0 => array (
								'type' => '1',
								'content' => '1' 
						),
						1 => array (
								'type' => '2',
								'content' => '2' 
						),
						2 => array (
								'type' => '3',
								'content' => '3' 
						),
						3 => array (
								'type' => '4',
								'content' => '4' 
						),
						4 => array (
								'type' => '5',
								'content' => '5' 
						) 
				) 
		);
		
		/*
		 * $data[]=array(
		 * 'questionParent' => "Comment avez-vous trouvé votre expérience avec le service commercial d'Havet Digital ?",
		 * 'questions'=>array(
		 * 0=>array(
		 * 'id'=>1,
		 * 'text'=>'Sens de l\'écoute',
		 * 'answers'=>array(0=>array('type'=>'1','content'=>'1'),1=>array('type'=>'2','content'=>'2'),2=>array('type'=>'3','content'=>'3'),3=>array('type'=>'4','content'=>'4'),4=>array('type'=>'5','content'=>'5'))
		 * ),
		 * 1=>array(
		 * 'id'=>2,
		 * 'text'=>'Amabilité',
		 * 'answers'=>array(0=>array('type'=>'1','content'=>'1'),1=>array('type'=>'2','content'=>'2'),2=>array('type'=>'3','content'=>'3'),3=>array('type'=>'4','content'=>'4'),4=>array('type'=>'5','content'=>'5'))
		 * ),
		 * 2=>array(
		 * 'id'=>3,
		 * 'text'=>'Compréhension du besoin',
		 * 'answers'=>array(0=>array('type'=>'1','content'=>'1'),1=>array('type'=>'2','content'=>'2'),2=>array('type'=>'3','content'=>'3'),3=>array('type'=>'4','content'=>'4'),4=>array('type'=>'5','content'=>'5'))
		 * ),
		 * 3=>array(
		 * 'id'=>4,
		 * 'text'=>'Rapidité de la réponse aux besoin',
		 * 'answers'=>array(0=>array('type'=>'1','content'=>'1'),1=>array('type'=>'2','content'=>'2'),2=>array('type'=>'3','content'=>'3'),3=>array('type'=>'4','content'=>'4'),4=>array('type'=>'5','content'=>'5'))
		 * )
		 * ),
		 * );
		 */
		
		$data [] = array (
				'question' => "2 What franchise would you rather play a game from?",
				'answers' => array (
						0 => array (
								'type' => 'Microsoft',
								'content' => 'Halo' 
						),
						1 => array (
								'type' => 'Nintendo',
								'content' => 'Pokemon' 
						) 
				) 
		);
		
		header ( 'Content-Type: application/json' );
		header ( "Access-Control-Allow-Origin: *" );
		echo json_encode ( $data );
		exit ();
	}
	public function getAnswerQuizAction() {
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			var_dump ( $data_posted );
		}
		exit ();
	}
	public function iWeightHdRatingMobileAppAction() {
		//error_log('*********************DEBUG MOBILE APP ************************');
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$key = $this->getEvent ()->getRouteMatch ()->getParam ( 'key' );
		/**
		 * $type == 1 ==> GET INFOS
		 * $type == 2 ==> INSERT RATING RESULT
		 */
		$tab = array ();
		$admin_tools = $this->AdminTools ();
		// $tab=$admin_tools->getDatasForRatingMobileApp();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if ($key == md5 ( 'iw2019' )) {
				if ($type == 2) {
					$success = false;
					$id = (isset ( $data_posted ['ID'] ) && ! empty ( $data_posted ['ID'] )) ? $data_posted ['ID'] : 0;
					$resultRating = (isset ( $data_posted ['RATING'] ) && ! empty ( $data_posted ['RATING'] )) ? $data_posted ['RATING'] : 0;
					//error_log('TYPE = '.$type.' + ID = '.$id.' + RESULT = '.$resultRating);
					if ($id > 0) {
						$data_history = array (
								'ID' => $id,
								'IS_SATISFACTION' => $resultRating 
						);
						$idTools = $admin_tools->manageAppHistory ( $data_history );
						if ($idTools > 0) {
							$success = true;
						}
					}
					return new JsonModel ( array (
							'success' => $success 
					) );
				}
			}
		}
		if ($key == md5 ( 'iw2019' )) {
			if ($type == 1) {
				$tab = $admin_tools->getDatasForRatingMobileApp ();
				return new JsonModel ( $tab );
			}
		}
		
		exit ();
	}
	public function sendMailAction() {
		$logFile = 'public/log/mobile_app.log';
		ini_set ( 'error_log', $logFile );
		
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$success = false;
			// var_dump($data_posted);
			//error_log(print_r($data_posted,true));
			$mail_subject = (isset ( $data_posted ['SUBJECT'] )) ? $data_posted ['SUBJECT'] : null;
			$bodyMail = (isset ( $data_posted ['MAIL_BODY'] )) ? $data_posted ['MAIL_BODY'] : null;
			$to = (isset ( $data_posted ['MAIL_TO'] )) ? $data_posted ['MAIL_TO'] : null;
			$format = (isset ( $data_posted ['FORMAT'] )) ? $data_posted ['FORMAT'] : null;
			$unit = (isset ( $data_posted ['UNITE'] )) ? $data_posted ['UNITE'] : null;
			$largeur = (isset ( $data_posted ['LARGEUR'] )) ? $data_posted ['LARGEUR'] : null;
			$longueur = (isset ( $data_posted ['LONGUEUR'] )) ? $data_posted ['LONGUEUR'] : null;
			$quantite = (isset ( $data_posted ['QUANTITE'] )) ? $data_posted ['QUANTITE'] : null;
			$gInterieur = (isset ( $data_posted ['GRAMMAGE_INTERIEUR'] )) ? $data_posted ['GRAMMAGE_INTERIEUR'] : null;
			$gExterieur = (isset ( $data_posted ['GRAMMAGE_EXTERIEUR'] )) ? $data_posted ['GRAMMAGE_EXTERIEUR'] : null;
			$couverture = (isset ( $data_posted ['COUVERTURE'] )) ? $data_posted ['COUVERTURE'] : null;
			$nbrPages = (isset ( $data_posted ['NOMBRE_PAGES'] )) ? $data_posted ['NOMBRE_PAGES'] : null;
			$userFirstname = (isset ( $data_posted ['USER_PRENOM'] )) ? $data_posted ['USER_PRENOM'] : null;
			$userLastname = (isset ( $data_posted ['USER_NOM'] )) ? $data_posted ['USER_NOM'] : null;
			$userPhone = (isset ( $data_posted ['USER_PHONE'] )) ? $data_posted ['USER_PHONE'] : null;
			$userSociety = (isset ( $data_posted ['USER_SOCIETY'] )) ? $data_posted ['USER_SOCIETY'] : null;
			$poidsUnite = (isset ( $data_posted ['POIDS_UNITE'] )) ? $data_posted ['POIDS_UNITE'] : null;
			$poidsQuantite = (isset ( $data_posted ['POIDS_QUANTITE'] )) ? $data_posted ['POIDS_QUANTITE'] : null;
			$ipAdress = (isset ( $data_posted ['IPADRESSE'] )) ? $data_posted ['IPADRESSE'] : null;
			$isSatisfaction = (isset ( $data_posted ['IS_SATISFACTION'] )) ? $data_posted ['IS_SATISFACTION'] : 0;
			
			//Le cas du besoin impression user mobile app
			$isBesoinPrint = (isset ( $data_posted ['IS_BESOIN'] )) ? $data_posted ['IS_BESOIN'] : 0;
			
			if (isset ( $to )) {
				
				if ($isBesoinPrint!=1 && isset ( $bodyMail ) && isset ( $mail_subject )){
					$configs = $this->getServiceLocator ()->get ( 'config' );
					// Les emails DEV
					$dev1_mail = $configs ['mail_config'] ['dev1_mail'];
					$dev2_mail = $configs ['mail_config'] ['dev2_mail'];
					$dev3_mail = $configs ['mail_config'] ['dev3_mail'];
					
					// Infos ste
					$link_myhd = $configs ['module_config'] ['domaine'];
					$company_name = $configs ['site_config'] ['name'];
					$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
					$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
					$company_tel = $configs ['site_config'] ['tel'];
					$company_gerant = $configs ['site_config'] ['gerant'];
					
					$mail_send_array = array (
							$to 
					);
					$mail_bcc_array = array (
							$dev1_mail 
					);
					
					$from_mail = 'service@havetdigital.fr';
					
					$keyword = array (
							"{header_mail_img}",
							"{img_mail_g}",
							"{img_mail_kg}",
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}" 
					);
					$keyreplace = array (
							$link_myhd . "/img/HEADER_MAIL_DEVIS.png",
							$link_myhd . "/img/gramme.png",
							$link_myhd . "/img/Kg.png",
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel 
					);
					$newBodyMail = str_replace ( $keyword, $keyreplace, $bodyMail );
					
					$data = array (
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject 
					);
					$template = 'template_mail';
					//if ($isBesoinPrint!=1){
						$success = $admin_tools->generalSendMail ( $mail_send_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail );
					//}
				}
				// Rechercher idClient et idContact
				$idContact = $idClient = null;
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.emailcontact = :emailcontact' )->setParameter ( 'emailcontact', $to );
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs ) > 0) {
					$c = $rs [0];
					// $c=new Contact();
					if ($c != null) {
						$idContact = $c->getIdcontact ();
						$idClient = $c->getCustomerid ();
					}
				}
				
				// Enregistrement tache
				$idTache = 0;
				if ($idClient == null && $isSatisfaction == 0) {
					// error_log('DEBUT CREATION TACHE ---->');
					$userInfo = '';
					if (isset ( $userSociety ) || isset ( $userSociety )) {
						$userInfo .= 'Société : ' . $userSociety;
					}
					
					if (isset ( $userFirstname ) || isset ( $userLastname )) {
						$userInfo .= ' - Nom : ' . $userFirstname . ' ' . $userLastname;
					}
					
					if (isset ( $userPhone ) && ! empty ( $userPhone )) {
						$userInfo .= ' - Tél : ' . $userPhone;
					}
					
					if (isset ( $to ) && ! empty ( $to )) {
						$userInfo .= ' - Mail : ' . $to;
					}
					
					if (isset ( $ipAdress ) && ! empty ( $ipAdress )) {
						$userInfo .= ' - Ip : ' . $ipAdress;
					}
					
					//$idTache=$admin_tools->createAutoAnomalie($admin_tools::TACHE_APPEL, '(I WEIGH) Nouveau suspect',$userInfo,0,0,$userPhone);
				}
				
				
				//si un client a des besoins en impression
				if ($isBesoinPrint==1){
					//$idTache=$admin_tools->createAutoAnomalie($admin_tools::TACHE_APPEL, '(I WEIGH) Client a des besoins en impression',$userInfo,0,0,$userPhone);
				}
				// var_dump($idTache);
				// exit();
				// error_log('TACHE NUMERO = '.$idTache);
				// Enregistrer un évenement
				$dt = new \DateTime ();
				$data_history = array (
						'ID' => 0,
						'DATE' => $dt,
						'APP_NAME' => 'I weigh by HD',
						'IP_ADRESS' => $ipAdress,
						'MAIL_TO' => $to,
						'USER_SOCIETY' => $userSociety,
						'USER_PRENOM' => $userFirstname,
						'USER_NOM' => $userLastname,
						'USER_PHONE' => $userPhone,
						'SUBJECT' => $mail_subject,
						'MAIL_BODY' => $bodyMail,
						'FORMAT' => $format,
						'UNITE' => $unit,
						'LARGEUR' => $largeur,
						'LONGUEUR' => $longueur,
						'QUANTITE' => $quantite,
						'GRAMMAGE_INTERIEUR' => $gInterieur,
						'GRAMMAGE_EXTERIEUR' => $gExterieur,
						'COUVERTURE' => $couverture,
						'NOMBRE_PAGES' => $nbrPages,
						'POIDS_UNITE' => $poidsUnite,
						'POIDS_QUANTITE' => $poidsQuantite,
						'ID_CONTACT' => $idContact,
						'ID_CLIENT' => $idClient,
						'IS_SATISFACTION' => $isSatisfaction,
						'SUCCESS_SEND_MAIL' => $success,
						'ID_TACHE' => $idTache 
				);
				if ($isBesoinPrint!=1){//Si c'est un besoin pas d'insersion
					$id = $admin_tools->manageAppHistory ( $data_history );
				}
			}
		}
		exit ();
	}
	/**
	 * METHODE LISTING JOBS API
	 */
	public function getApiJobsAction() {
	    
		
		header('Access-Control-Allow-Headers: *');
		header("Access-Control-Allow-Origin: *");
		header('Access-Control-Allow-Methods:  POST, GET');
		
		$request = $this->getRequest ();
		$user_id = 0;
		$config = $this->getServiceLocator ()->get ( 'config' );
		$domaine = $config ['module_config'] ['domaineExterieure'];
		
		if ($request->isPost ()) {
		    $data_posted = $request->getPost ();
		    $success = false;
		    //var_dump($data_posted);
		    $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
		}
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product', 'j.quantity', 's.namestatus','s.id',
		    'c.intraprintcode', 'u.iduser','c.namecustomer'
		) )
		->from ( 'Admin\Entity\Job', 'j' )
		->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
		->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
		->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
		//->where('u.iduser = 3906') 
		->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
		->andWhere('j.jobstatusid = s.id')  //->andWhere('j.jobstatusid = 1')
		//->andWhere('s.id = 1')  
		->orderBy ( 'j.idjob', 'DESC' )
		->setMaxResults(2);
		$result = $qb->getQuery ()->getResult ();
		$data = array ();
		
		if (count($result)>0){
			foreach ($result as $j){
			    
			    $cacheId = time ();
			    $privieuw_large = null;
			    $privieuw_smal = null;
			    $qbat = $this->getEntityManager ()->createQueryBuilder ();
			    $qbat->select ( 'jb' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )
			    ->setParameter ( 'id', $j['idjob'] )->orderBy ( 'jb.versionbat', 'DESC' );
			    $medias = $qbat->getQuery ()->getResult ();
			    
			    if (count ( $medias ) > 0) {
			        
			        $media = $this->getEntityManager ()->find ( 'Admin\Entity\Media', $medias [0]->getIdmedia () );
			        
			        // var_dump($ROOT_DIR.'public/'.$media->getPathname()."/".$j->getJobnumber().'-01-large.jpg');exit();
			        //if (file_exists ( $ROOT_DIR . 'https://my.havetdigital.fr/' . $media->getPathname () . "/" . $j['jobnumber'] . '-01-large.jpg' )) {
			        $privieuw_large = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-large.jpg?" . $cacheId;
			        $privieuw_smal = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-small.jpg?" . $cacheId;
			        //}
			        // $mediapdf=$domaine.'/'.$media->getPathname().'/'.$media->getMediaNameBat()."?".$cacheId;
			        //$privieuw_large = 'https://my.havetdigital.fr/uploads/documents/2020/F_51/BAT/C2020010196-01-large.jpg?1580466054';
			    }
			    $img_bat = (($privieuw_large != null) ? $privieuw_large : '');
				$data[]=array(
						'id'=>$j['idjob'],
						'jobnumber'=>$j['jobnumber'],
						'jobtitle'=>$j['title'],
						'jobprice'=>$j['price'],
						'product'=>$j['product'],
				        'jobquantity'=>$j['quantity'],
				        'jobBAT'=>$img_bat,
				        'Status'=>$j['namestatus'],
				        'intraprintcode'=>$j['intraprintcode'],
				        'iduser'=>$j['iduser'],
				        'namecustomer'=>$j['namecustomer'],
				        'userID'=>$user_id,
				    
				);
			}
		}
		return new JsonModel ( array (
				'results' => $data
		) );
	}
	
	//All commandes a afficher dans la page (mes-commandes)
	
	public function getApiJobsEnCoursAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $config = $this->getServiceLocator ()->get ( 'config' );
	    $domaine = $config ['module_config'] ['domaineExterieure'];
	    $ROOT_DIR = $config ['tools_config'] ['ROOT_DIR'];

	    $request = $this->getRequest ();
	    $user_id = 0;
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product','j.quantity','j.date','j.commercialname',
	        'j.commercialcode','j.expeditionprevuedate','j.contactsid','j.customerid','s.namestatus','s.id',
	        'c.intraprintcode', 'u.iduser','c.namecustomer'
	    ) )
	    ->from ( 'Admin\Entity\Job', 'j' )
	    ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	    ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	    
	    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	    ->andWhere('j.jobstatusid = s.id')  //->andWhere('j.jobstatusid = 1')
	    ->andWhere('s.id = 1')  
	    ->orderBy ( 'j.idjob', 'DESC' );
	    $result = $qb->getQuery ()->getResult ();
	    
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $j){
	            $cacheId = time ();
	            $privieuw_large = null;
	            $privieuw_smal = null;
	            $qbat = $this->getEntityManager ()->createQueryBuilder ();
	            $qbat->select ( 'jb' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )->setParameter ( 'id', $j['idjob'] )->orderBy ( 'jb.versionbat', 'DESC' );
	            $medias = $qbat->getQuery ()->getResult ();
	            
	            if (count ( $medias ) > 0) {
	                
	                $media = $this->getEntityManager ()->find ( 'Admin\Entity\Media', $medias [0]->getIdmedia () );
	                
	                // var_dump($ROOT_DIR.'public/'.$media->getPathname()."/".$j->getJobnumber().'-01-large.jpg');exit();
	                //if (file_exists ( $ROOT_DIR . 'https://my.havetdigital.fr/' . $media->getPathname () . "/" . $j['jobnumber'] . '-01-large.jpg' )) {
	                $privieuw_large = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-large.jpg?" . $cacheId;
	                $privieuw_smal = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-small.jpg?" . $cacheId;
	               //}
	                // $mediapdf=$domaine.'/'.$media->getPathname().'/'.$media->getMediaNameBat()."?".$cacheId;
	                //$privieuw_large = 'https://my.havetdigital.fr/uploads/documents/2020/F_51/BAT/C2020010196-01-large.jpg?1580466054';
	            }
	            
	            $img_bat = (($privieuw_large != null) ? $privieuw_large : '');
	            
	            $data[]=array(
	                'jobid'=>$j['idjob'],
	                'jobnumber'=>$j['jobnumber'],
	                'jobtitle'=>$j['title'],
	                'jobprice'=>$j['price'],
	                'product'=>$j['product'],
	                'jobquantity'=>$j['quantity'],
	                'jobdate'=>$j['date'],
	                'jobcommercialname'=>$j['commercialname'],
	                'jobcommercialcode'=>$j['commercialcode'],
	                'jobexpeditionprevuedate'=>$j['expeditionprevuedate'],
	                'jobcontactsid'=>$j['contactsid'],
	                'jobcustomerid'=>$j['customerid'],
	                'jobBAT'=>$img_bat,
	                'status'=>$j['namestatus'],
	                'iduser'=>$j['iduser'],
	            );
	        }
	    }
	    
	    
	   
	    
	    
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	
	public function getAllMyCommandesAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $config = $this->getServiceLocator ()->get ( 'config' );
	    $domaine = $config ['module_config'] ['domaineExterieure'];
	    $ROOT_DIR = $config ['tools_config'] ['ROOT_DIR'];
	    
	    $request = $this->getRequest ();
	    $user_id = 0;
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product','j.quantity','j.date','j.commercialname',
	        'j.commercialcode','j.expeditionprevuedate','j.contactsid','j.customerid','s.namestatus','s.id',
	        'c.intraprintcode', 'u.iduser','c.namecustomer'
	    ) )
	    ->from ( 'Admin\Entity\Job', 'j' )
	    ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	    ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	    
	    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	    ->andWhere('j.jobstatusid = s.id')  //->andWhere('j.jobstatusid = 1')
	
	    ->orderBy ( 'j.idjob', 'DESC' );
	    $result = $qb->getQuery ()->getResult ();
	    
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $j){
	            $cacheId = time ();
	            $privieuw_large = null;
	            $privieuw_smal = null;
	            $qbat = $this->getEntityManager ()->createQueryBuilder ();
	            $qbat->select ( 'jb' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )->setParameter ( 'id', $j['idjob'] )->orderBy ( 'jb.versionbat', 'DESC' );
	            $medias = $qbat->getQuery ()->getResult ();
	            
	            if (count ( $medias ) > 0) {
	                
	                $media = $this->getEntityManager ()->find ( 'Admin\Entity\Media', $medias [0]->getIdmedia () );
	                
	                // var_dump($ROOT_DIR.'public/'.$media->getPathname()."/".$j->getJobnumber().'-01-large.jpg');exit();
	                //if (file_exists ( $ROOT_DIR . 'https://my.havetdigital.fr/' . $media->getPathname () . "/" . $j['jobnumber'] . '-01-large.jpg' )) {
	                $privieuw_large = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-large.jpg?" . $cacheId;
	                $privieuw_smal = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-small.jpg?" . $cacheId;
	                //}
	                // $mediapdf=$domaine.'/'.$media->getPathname().'/'.$media->getMediaNameBat()."?".$cacheId;
	                //$privieuw_large = 'https://my.havetdigital.fr/uploads/documents/2020/F_51/BAT/C2020010196-01-large.jpg?1580466054';
	            }
	            
	            $img_bat = (($privieuw_large != null) ? $privieuw_large : '');
	            
	            $data[]=array(
	                'jobid'=>$j['idjob'],
	                'jobnumber'=>$j['jobnumber'],
	                'jobtitle'=>$j['title'],
	                'jobprice'=>$j['price'],
	                'product'=>$j['product'],
	                'jobquantity'=>$j['quantity'],
	                'jobdate'=>$j['date'],
	                'jobcommercialname'=>$j['commercialname'],
	                'jobcommercialcode'=>$j['commercialcode'],
	                'jobexpeditionprevuedate'=>$j['expeditionprevuedate'],
	                'jobcontactsid'=>$j['contactsid'],
	                'jobcustomerid'=>$j['customerid'],
	                'jobBAT'=>$img_bat,
	                'status'=>$j['namestatus'],
	                'iduser'=>$j['iduser'],
	            );
	        }
	    }
	    
	    
	    
	    
	    
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	//My Last Commande commercial
	
	public function getApiMyCommercialAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    
	    $request = $this->getRequest ();
	    $user_id = 3906;
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product','j.quantity','j.date','j.commercialname',
	        'j.commercialcode','j.expeditionprevuedate',
	        'j.contactsid','j.customerid'
	    ) )
	    ->from ( 'Admin\Entity\Job', 'j' )
	    ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	    //->where('j.jobstatusid = 3')  //->andWhere('j.jobstatusid = 1')
	    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	    ->orderBy ( 'j.idjob', 'DESC' )
	    ->setMaxResults(1);
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $j){
	            $data[]=array(
	                'jobid'=>$j['idjob'],
	                'jobnumber'=>$j['jobnumber'],
	                'jobtitle'=>$j['title'],
	                'jobprice'=>$j['price'],
	                'product'=>$j['product'],
	                'jobquantity'=>$j['quantity'],
	                'jobdate'=>$j['date'],
	                //'jobexpeditiondate'=>$j['expeditionPrevueDate'],
	                'jobcommercialname'=>$j['commercialname'],
	                'jobcommercialcode'=>$j['commercialcode'],
	                'jobexpeditionprevuedate'=>$j['expeditionprevuedate'],
	                'jobcontactsid'=>$j['contactsid'],
	                'jobcustomerid'=>$j['customerid'],
	            );
	        }
	    }
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	/////////////
	
	///Devis
	public function getApiQuotesAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $user_id=0;
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    
	    $select = $qb->select ( array('q.id','q.prixpropose','q.quotestatus','q.quotetitle', 'q.quantity', 'q.commercialname',
	        'q.commercialcode','q.idproductquote','p.nameproduct','p.imagepathproduct','cat.name','clt.intraprintcode'))
	        ->from ( 'Admin\Entity\HdQuote', 'q' )
	        ->orderBy ( 'q.id', 'DESC' )
	        ->leftJoin ( 'Admin\Entity\HdCatProduct', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idproductquote = c.idfkproduct' )
	        ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	        ->leftJoin ( 'Admin\Entity\HdCatalogue', 'cat', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkcat =  cat.id' )
	        
	        ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	        ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	        
	        ->where('p.imagepathproduct IS NOT NULL')
	        ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	        ->setMaxResults(3);
	        //->groupBy ( 'p.nameproduct' );
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'id'=>$q['id'],
	                    'quotetitle'=>$q['quotetitle'],
	                    'idproductquote'=>$q['idproductquote'],
	                    'nameproduct'=>$q['nameproduct'],
	                    'imagepathproduct'=>$q['imagepathproduct'],
	                    'name'=>$q['name'],
	                    'prixpropose'=>$q['prixpropose'],
	                    'quotestatus'=>$q['quotestatus'],
	                    'quantity'=>$q['quantity'],
	                    'commercialName'=>$q['commercialname'],
	                    'commercialCode'=>$q['commercialcode'],
	                    'commercialCode'=>$q['commercialcode'],
	                    'intraprintcode'=>$q['intraprintcode'],
	                );
	            }
	        }
	        
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	////Mes Produits
	public function getApiMyJobsAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    //$rest_json = file_get_contents("php://input");
	    //$_POST = json_decode($rest_json, true);
	    //error_log(print_r($_POST,true));
	    
	    $request = $this->getRequest ();
	    //$body = $this->getRequest()->getRawBody();
	    //$data = Zend_Json::decode($body);
	    //error_log(print_r($request,true));
	    //exit();
	    
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product, j.quantity') )->from ( 'Admin\Entity\Job', 'j' )->where('j.customerid = 1910')
	   // ->andWhere('j.jobstatusid = 3')	
	    ->orderBy ( 'j.idjob', 'DESC' )
	    ->setMaxResults(5);
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $j){
	            $data[]=array(
	                'id'=>$j['idjob'],
	                'jobnumber'=>$j['jobnumber'],
	                'jobtitle'=>$j['title'],
	                'jobprice'=>$j['price'],
	                'product'=>$j['product'],
	                'jobquantity'=>$j['quantity'],
	                'jobBAT'=>'https://my.havetdigital.fr/uploads/documents/2020/F_51/BAT/C2020010196-01-large.jpg?1580466054',
	            );
	        }
	    }
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	
	
	////// Tache au moment d'une demande de prix ////////////
	
	public function GenerateTacheDmdPrixAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $logFile = 'public/log/e-catalogue.log';
	    ini_set ( 'error_log', $logFile );
	    
	    $admin_tools = $this->AdminTools ();
	    $request = $this->getRequest ();
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        // var_dump($data_posted);
	        $job_number =  $data_posted ['JOB_NUMBER'];
	        $contact_id = (isset ( $data_posted ['JOB_CONTACT'] )) ? $data_posted ['JOB_CONTACT'] : null;
	        $customer_id = (isset ( $data_posted ['JOB_CUSTOMER'] )) ? $data_posted ['JOB_CUSTOMER'] : null;
	        $job_commercial_code = (isset ( $data_posted ['JOB_COMMERCIAL_CODE'] )) ? $data_posted ['JOB_COMMERCIAL_CODE'] : null;
	        $job_commercial_name = (isset ( $data_posted ['JOB_COMMERCIAL_NAME'] )) ? $data_posted ['JOB_COMMERCIAL_NAME'] : null;
	        $job_id = (isset ( $data_posted ['JOB_ID'] )) ? $data_posted ['JOB_ID'] : null;
	      
	       
	        $commandeInfo = '';
	        
	        if (isset ( $job_id )   && ! empty ( $job_id )) {
	            $commandeInfo .= 'Number : ' . $job_id;
	        }
	        
	        if (isset ( $job_commercial_name )   && ! empty ( $job_commercial_name )) {
	            $commandeInfo .= 'Commercial Name : ' . $job_commercial_name;
	        }
	        
	        
	        if (isset ( $job_commercial_code )   && ! empty ( $job_commercial_code )) {
	            $commandeInfo .= 'Commercial Code : ' . $job_commercial_code;
	        }
	        
	        // Rechercher idClient et idContact
	        $idContact = $idClient = $phoneContact = 'null';
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'c' )->from ( 'Admin\Entity\Contact', 'c' )
	        ->where ( 'c.idcontact = :idContact' )->setParameter ( 'idContact', $contact_id );
	        $rs = $qb->getQuery ()->getResult ();
	        if (count ( $rs ) > 0) {
	            $c = $rs [0];
	            // $c=new Contact();
	            if ($c != null) {
	                $idContact = $c->getIdcontact ();
	                $idClient = $c->getCustomerid ();
	                $phoneContact = $c->getPhone ();
	            }
	        }
	      
	            // Enregistrement tache
	            $idTache = 0;
	         
	            $idTache=$admin_tools->createAutoTaskEcatalogue($admin_tools::TACHE_APPEL, 'Demande via E-Catalogue',$job_id,$idContact,$idClient,$phoneContact);
	        
	                
	            }
	    exit ();
	}
	/////////////////////////////////////////////////////////////////////////////////////////
	
	
	///Get Famille
	public function getApiFamilleAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    //$rest_json = file_get_contents("php://input");
	    //$_POST = json_decode($rest_json, true);
	    //error_log(print_r($_POST,true));
	    
	    $request = $this->getRequest ();
	    //$body = $this->getRequest()->getRawBody();
	    //$data = Zend_Json::decode($body);
	    //error_log(print_r($request,true));
	    //exit();
	    
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('c.id','c.code','c.name','c.isactive', 'c.isvisibleclient','c.ordershow','(c.idparent) AS parents') )
	    ->from ( 'Admin\Entity\HdCatalogue', 'c' )->where('c.isactive = 1')->andWhere('c.isvisibleclient = 1')
	    ->andWhere ('c.idparent IS NULL')
	   // ->andWhere ( 'c.idparent = :idparent' )->setParameter ( 'idparent', null )
	    ->orderBy ( 'c.ordershow', 'DESC' );
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $c){
	            $data[]=array(
	                'idFamille'=>$c['id'],
	                'name'=>$c['name'],
	                'isactive'=>$c['isactive'],
	                'isvisibleclient'=>$c['isvisibleclient'],
	                'parents'=>$c['parents'],
	                'ordershow'=>$c['ordershow'],
	            );
	        }
	    }
	    
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	
	///Get Child
	public function getApiChildrenAction() {
	    
	    ///$idCatalogue = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idParent' );
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    //$rest_json = file_get_contents("php://input");
	    //$_POST = json_decode($rest_json, true);
	    //error_log(print_r($_POST,true));
	    
	    $request = $this->getRequest ();
	    //$body = $this->getRequest()->getRawBody();
	    //$data = Zend_Json::decode($body);
	    //error_log(print_r($request,true));
	    //exit();
	    
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('c.id','c.code','c.name','c.isactive', 'c.isvisibleclient','c.ordershow','c.img','(c.idparent) AS parents') )
	    ->from ( 'Admin\Entity\HdCatalogue', 'c' )->where('c.isactive = 1')->andWhere('c.isvisibleclient = 1')
	    // ->andWhere ( 'c.idparent = :idparent' )->setParameter ( 'idparent', null )
	    ->orderBy ( 'c.ordershow', 'DESC' );
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    //$data2 = array ();
	    //$data3 = array ();
	    //$datas = [];
	    if (count($result)>0){
	        foreach ($result as $c){
	            $data[]=array(
	                'idFamille'=>$c['id'],
	                'name'=>$c['name'],
	                'isactive'=>$c['isactive'],
	                'isvisibleclient'=>$c['isvisibleclient'],
	                'parents'=>$c['parents'],
	                'ordershow'=>$c['ordershow'],
	                'imageChild'=>$c['img'],
	            );
	        }
	    }
	    
	    //get produits
	    /*$products=array();
	    if ($idCatalogue > 0) {
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select (  array('p.id','(p.idfkcat) AS categories','(p.idfkproduct) AS produits')  )->from ( 'Admin\Entity\HdCatProduct', 'p' )
	        ->where ( 'p.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idCatalogue );
	        
	        $rs = $qb->getQuery ()->getResult ();
	        if (count($rs)>0){
	            foreach ($rs as $p){
	                //$row=new HdCatProduct();
	                
	                $products[]=array(
	                    $products[]=$p->getIdfkproduct(),
	                );
	                
	                
	            }
	        }
	    }*/
	    
	    return new JsonModel ( array (
	        'results' => $data,
	        //'list_produits' => $products,
	    ) );
	}
	
	
	
	///Get Child Product ID
	public function getApiLastChildAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $request = $this->getRequest ();
	    if ($request->isPost ()) {
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('c.id','(c.idfkcat) AS categories','(c.idfkproduct) AS produits',
	        'p.idproduct','p.nameproduct', 'p.imagepathproduct', 'el.elementcode', 'p.nbelementproduct') )
	    ->from ( 'Admin\Entity\HdCatProduct', 'c' )
	    ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	    ->leftJoin ( 'Admin\Entity\RfqProductElement', 'el', \Doctrine\ORM\Query\Expr\Join::WITH, 'p.idproduct = el.idfkrfqproduct' );
	   
	    
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    $datas=array();
	    if (count($result)>0){
	        foreach ($result as $c){
	            $data[]=array(
	                'idFK'=>$c['id'],
	                'idCategorie'=>$c['categories'],
	                'idProduit'=>$c['produits'],
	                'idProduitJoint'=>$c['idproduct'],
	                'nameProduitJoint'=>$c['nameproduct'],
	                'imageProduitJoint'=>$c['imagepathproduct'],
	                'elementcode'=>$c['elementcode'],
	                'nbelementproduct'=>$c['nbelementproduct'],
	            );
	        }
	    }
	     
	    
	    return new JsonModel ( array (
	        'results' => $data,
	       
	    ) );
	}
	
	
	///Get Child Product ID
	public function getApiProductElementsAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	    $product = null;
	    if ($idProduit > 0) {
	        $product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
	    }
	    
	    
	    //Get Quantity (Global) :
	    
	    $qb1 = $this->getEntityManager ()->createQueryBuilder ();
	    $qb1->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	    ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	    ->setParameter ( 'code', 'HD_QTE' )->orderBy ( 'g.ordreshow', 'ASC' );
	    $rs_lines = $qb1->getQuery ()->getResult ();
	    $dataQ = array ();
	    if (count ( $rs_lines ) > 0) {
	        foreach ( $rs_lines as $row ) {
	            // $row=new HdLineTg();
	            $dataQ[]=array(
	                'quantite'=>$row->getIdfktg ()->getValeur (),
	            );
	        }
	    }
	    //////////////////
	    
	    
	    //Get Assemblage (Global) :
	    
	    $qb2 = $this->getEntityManager ()->createQueryBuilder ();
	    $qb2->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	    ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	    ->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )->orderBy ( 'g.ordreshow', 'ASC' );
	    $rs_lines = $qb2->getQuery ()->getResult ();
	    $dataAss = array ();
	    if (count ( $rs_lines ) > 0) {
	        foreach ( $rs_lines as $row ) {
	            // $row=new HdLineTg();
	            $dataAss[]=array(
	                'assemblage'=>$row->getIdfktg ()->getValeur (),
	            );
	        }
	    }
	    //////////////////
	    
	    
	    //Get Model (Global) :
	    
	    $qb3 = $this->getEntityManager ()->createQueryBuilder ();
	    $qb3->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )->where ( 'g.idfkproduct = :idfkproduct' )
	    ->setParameter ( 'idfkproduct', $idProduit )->andWhere ( 'g.code = :code' )
	    ->setParameter ( 'code', 'HD_G_MODEL' )->orderBy ( 'g.ordreshow', 'ASC' );
	    $rs_lines = $qb3->getQuery ()->getResult ();
	    $dataModel = array ();
	    if (count ( $rs_lines ) > 0) {
	        foreach ( $rs_lines as $row ) {
	            // $row=new HdLineTg();
	            $dataModel[]=array(
	                'model'=>$row->getIdfktg ()->getValeur (),
	            );
	        }
	    }
	    //////////////////
	    
	    /// Build The Global Array /////
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('c.id','(c.idfkcat) AS categories','(c.idfkproduct) AS produits',
	        'p.idproduct','p.nameproduct', 'p.imagepathproduct', 'el.elementcode', 'p.nbelementproduct','el.idproductelement',
	        'p.delai',
	       
	    ) )
	        ->from ( 'Admin\Entity\HdCatProduct', 'c' )
	        ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	        ->leftJoin ( 'Admin\Entity\RfqProductElement', 'el', \Doctrine\ORM\Query\Expr\Join::WITH, 'p.idproduct = el.idfkrfqproduct' )
	        ->where ( 'p.idproduct = :idproduct' )
	        ->setParameter ( 'idproduct', $idProduit );
	        $result = $qb->getQuery ()->getResult ();
	        
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $c){
	                //Format
	                $qbf = $this->getEntityManager ()->createQueryBuilder ();
	                $qbf->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_FORMAT' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbf->getQuery ()->getResult ();
	                $dataF = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataF[]=array(
	                            'format'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ///////
	                
	                //Print
	                $qbp = $this->getEntityManager ()->createQueryBuilder ();
	                $qbp->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_PRINT' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbp->getQuery ()->getResult ();
	                $dataP = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataP[]=array(
	                            'print'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ////////
	                
	                //Pages
	                $qbpg = $this->getEntityManager ()->createQueryBuilder ();
	                $qbpg->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_PAGE' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbpg->getQuery ()->getResult ();
	                $dataPG = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataPG[]=array(
	                            'page'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ////////
	                
	                //Finition
	                $qbfnt = $this->getEntityManager ()->createQueryBuilder ();
	                $qbfnt->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_FINITION' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbfnt->getQuery ()->getResult ();
	                $dataFinition = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataFinition[]=array(
	                            'finition'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ////////
	                
	                
	                //Faconnage
	                $qbfac = $this->getEntityManager ()->createQueryBuilder ();
	                $qbfac->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_FACONNAGE' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbfac->getQuery ()->getResult ();
	                $dataFaconnage = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataFaconnage[]=array(
	                            'faconnage'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ////////
	                
	                //Assemblage
	                $qbAss = $this->getEntityManager ()->createQueryBuilder ();
	                $qbAss->select ( 'g' )->from ( 'Admin\Entity\HdLineTg', 'g' )
	                ->where ( 'g.idfkelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] )
	                ->andWhere ( 'g.code = :code' )
	                ->setParameter ( 'code', 'HD_G_ASSEMBLAGE' )
	                ->orderBy ( 'g.ordreshow', 'ASC' );
	                $rs_lines = $qbAss->getQuery ()->getResult ();
	                $dataAssemblage = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataAssemblage[]=array(
	                            'faconnage'=>$row->getIdfktg ()->getValeur (),
	                        );
	                    }
	                }
	                ////////
	                
	                
	                
	                //Support
	                $qbpp = $this->getEntityManager ()->createQueryBuilder ();
	                $select = $qbpp->select ( array('IDENTITY(ep.idfkrfqpaper)', 'pa.idpaper',
	                    'IDENTITY(ep.idfkproductelement)','pa.labelpaper'
	                ) )
	                
	                ->from ( 'Admin\Entity\RfqProductElementPaper', 'ep')
	                ->leftJoin ( 'Admin\Entity\RfqPaper', 'pa',
	                  \Doctrine\ORM\Query\Expr\Join::WITH, 'pa.idpaper = ep.idfkrfqpaper' )
	                 ->where('ep.idfkproductelement = :idfkelement' )
	                ->setParameter ( 'idfkelement', $c['idproductelement'] );
	              
	                $rs_lines = $qbpp->getQuery ()->getResult ();
	                $dataPaper = array ();
	                if (count ( $rs_lines ) > 0) {
	                    foreach ( $rs_lines as $row ) {
	                        $dataPaper[]=array(
	                            'support'=>$row['labelpaper'],
	                        );
	                    }
	                }
	                ////////
	                
	                $data[]=array(
	                    'elementID'=> $c['idproductelement'],
	                    'elementcode'=>$c['elementcode'],
	                    'nbelementproduct'=>$c['nbelementproduct'],
	                    'delai'=>$c['delai'],
	                    'format'=>$dataF,
	                    'print'=>$dataP,
	                    'pages'=>$dataPG,
	                    'finition'=>$dataFinition,
	                    'faconnage'=>$dataFaconnage,
	                    'assemblage'=>$dataAssemblage,
	                    'support'=>$dataPaper,
	                    
	                );
	            }
	        }
	        
	        
	        return new JsonModel ( array (
	            'results' => $data,
	            
	        ) );
	}
	
	
	///Get Products By Child
	public function getApiLastChildProductsAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('p.idproduct','p.codeproduct','p.nameproduct', 'p.imagepathproduct') )
	    ->from ( 'Admin\Entity\RfqProduct', 'p' );
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $p){
	            $data[]=array(
	                'idProduct'=>$p['idproduct'],
	                'codeProduct'=>$p['codeproduct'],
	                'nameProduct'=>$p['nameproduct'],
	                'imgProduct'=>$p['imagepathproduct'],
	            );
	        }
	    }
	    return new JsonModel ( array (
	        'results' => $data,
	    ) );
	}
	
	
//mes stat terminer 
	
	public function getApiMyStatistiqueTerminerAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	        's.id','s.namestatus', 'COUNT(s.id) AS jobTerminer') )
	        ->from ( 'Admin\Entity\Job', 'j' )
	        ->join('Admin\Entity\Jobstatus' ,'s')
	        ->where('j.customerid = 1910')
	        ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 3');
	        
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'statusterminer'=>$q['namestatus'],
	                    'customerterminer'=>$q['customerid'],
	                    'jobTerminer'=>$q['jobTerminer'],
	                );
	            }
	        }
	        
	        return new JsonModel ( array (
	            'results' => $data,
	        ) );
	}
	
	
	public function getApiMyStatistiqueExpedierAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    
	    $qb1 = $this->getEntityManager ()->createQueryBuilder ();
	    $select1 = $qb1->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	        's.id','s.namestatus', 'COUNT(s.id) AS jobExpedier') )
	        ->from ( 'Admin\Entity\Job', 'j' )
	        ->join('Admin\Entity\Jobstatus' ,'s')
	        ->where('j.customerid = 1910')
	        ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 4');
	        
	        $result1 = $qb1->getQuery ()->getResult ();
	        $data1 = array ();
	        if (count($result1)>0){
	            foreach ($result1 as $q){
	                $data1[]=array(
	                    'statusexpedier'=>$q['namestatus'],
	                    'customerexpedier'=>$q['customerid'],
	                    'jobExpedier'=>$q['jobExpedier'],
	                );
	            }
	        }
	        
	        
	        return new JsonModel ( array (
	            'results' => $data1,
	        ) );
	}
	
	public function getApiMyStatistiqueEncoursAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    
	    $qb2 = $this->getEntityManager ()->createQueryBuilder ();
	    $select2 = $qb2->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	        's.id','s.namestatus', 'COUNT(s.id) AS jobEnCours') )
	        ->from ( 'Admin\Entity\Job', 'j' )
	        ->join('Admin\Entity\Jobstatus' ,'s')
	        ->where('j.customerid = 1910')
	        ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 1');
	        
	        $result2 = $qb2->getQuery ()->getResult ();
	        $data2 = array ();
	        if (count($result2)>0){
	            foreach ($result2 as $q){
	                $data2[]=array(
	                    'statusencours'=>$q['namestatus'],
	                    'customerencours'=>$q['customerid'],
	                    'jobEnCours'=>$q['jobEnCours'],
	                );
	            }
	        }
	        
	        return new JsonModel ( array (
	            'results' => $data2,
	        ) );
	}
	
	public function getApiMyStatistiqueEnproductionAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    
	    $qb3 = $this->getEntityManager ()->createQueryBuilder ();
	    $select3 = $qb3->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	        's.id','s.namestatus', 'COUNT(s.id) AS jobEnProduction') )
	        ->from ( 'Admin\Entity\Job', 'j' )
	        ->join('Admin\Entity\Jobstatus' ,'s')
	        ->where('j.customerid = 1910')
	        ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 6');
	        
	        $result3 = $qb3->getQuery ()->getResult ();
	        $data3 = array ();
	        if (count($result3)>0){
	            foreach ($result3 as $q){
	                $data3[]=array(
	                    'statusproduction'=>$q['namestatus'],
	                    'customerproduction'=>$q['customerid'],
	                    'jobEnProduction'=>$q['jobEnProduction'],
	                );
	            }
	        }
	        
	        return new JsonModel ( array (
	            'results' => $data3,
	        ) );
	}
	
	public function getApiMyStatistiqueSavedQuotesAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    
	    $qb4 = $this->getEntityManager ()->createQueryBuilder ();
	    $select4 = $qb4->select ( array('q.id','q.quotestatus','q.idfkclient', 'COUNT(q.id) AS devisSaved' ) )
	    ->from ( 'Admin\Entity\HdQuote', 'q' )->where('q.idfkclient = 1910')->andWhere("q.quotestatus = 'Enregistré' ");
	    $result4 = $qb4->getQuery ()->getResult ();
	    $data4 = array ();
	    if (count($result4)>0){
	        foreach ($result4 as $q){
	            $data4[]=array(
	                'quoteStatus'=>$q['quotestatus'],
	                'quoteClient'=>$q['idfkclient'],
	                'quoteEnregistre'=>$q['devisSaved'],
	            );
	        }
	    }
	        
	        return new JsonModel ( array (
	            'results' => $data4,
	        ) );
	}
	
	
	public function getApiMyTopCategorieAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	   
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('q.id','q.prixpropose','q.quotestatus','q.quotetitle', 'q.quantity', 'q.commercialname',
	        'q.commercialcode','q.idproductquote','p.nameproduct','p.imagepathproduct','cat.name',
	        'q.id' => 'SUM(q.id) AS SOMME'))
	    ->from ( 'Admin\Entity\HdQuote', 'q' )
	    ->groupBy('cat.id')
	    ->orderBy ( 'q.id', 'DESC' )
	    ->leftJoin ( 'Admin\Entity\HdCatProduct', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idproductquote = c.idfkproduct' )
	    ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	    ->leftJoin ( 'Admin\Entity\HdCatalogue', 'cat', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkcat =  cat.id' )
	    ->where('p.imagepathproduct IS NOT NULL')
	    ->setMaxResults(4);
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $q){
	            $data[]=array(
	                'id'=>$q['id'],
	                'quotetitle'=>$q['quotetitle'],
	                'idproductquote'=>$q['idproductquote'],
	                'nameproduct'=>$q['nameproduct'],
	                'imagepathproduct'=>$q['imagepathproduct'],
	                'name'=>$q['name'],
	                'somme'=>$q['SOMME'],
	            );
	        }
	    }
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	
	
	public function getApiLastRealisationAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('q.id','q.prixpropose','q.quotestatus','q.quotetitle', 'q.quantity', 'q.commercialname',
	        'q.commercialcode','q.idproductquote','p.nameproduct','p.imagepathproduct','cat.name'))
	        ->from ( 'Admin\Entity\HdQuote', 'q' )
	        ->orderBy ( 'q.id', 'DESC' )
	        ->leftJoin ( 'Admin\Entity\HdCatProduct', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idproductquote = c.idfkproduct' )
	        ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	        ->leftJoin ( 'Admin\Entity\HdCatalogue', 'cat', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkcat =  cat.id' )
	        ->where('p.imagepathproduct IS NOT NULL')
	        ->setMaxResults(4)
	        ->groupBy ( 'p.nameproduct' );
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'id'=>$q['id'],
	                    'quotetitle'=>$q['quotetitle'],
	                    'idproductquote'=>$q['idproductquote'],
	                    'nameproduct'=>$q['nameproduct'],
	                    'imagepathproduct'=>$q['imagepathproduct'],
	                    'name'=>$q['name'],
	                );
	            }
	        }
	        return new JsonModel ( array (
	            'results' => $data
	        ) );
	}
	
	
	public function getLastVenteAction() {
	    
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $request = $this->getRequest ();
	    
	    $config = $this->getServiceLocator ()->get ( 'config' );
	    $domaine = $config ['module_config'] ['domaineExterieure'];
	    
	    $request = $this->getRequest ();
	    
	    
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','j.jobnumber','j.title','j.price','j.product', 'j.quantity') )
	    ->from ( 'Admin\Entity\Job', 'j' )
	    ->andWhere('j.jobstatusid = 3')
	    ->orderBy ( 'j.idjob', 'DESC' )
	    ->groupBy( 'j.product' )
	    ->setMaxResults(4);
	    $result = $qb->getQuery ()->getResult ();
	    $data = array ();
	    if (count($result)>0){
	        foreach ($result as $j){
	            
	            $cacheId = time ();
	            $privieuw_large = null;
	            $privieuw_smal = null;
	            $qbat = $this->getEntityManager ()->createQueryBuilder ();
	            $qbat->select ( 'jb' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )
	         
	            ->setParameter ( 'id', $j['idjob'] )
	           
	            ->orderBy ( 'jb.versionbat', 'DESC' );
	            $medias = $qbat->getQuery ()->getResult ();
	            
	            if (count ( $medias ) > 0) {
	                
	                $media = $this->getEntityManager ()->find ( 'Admin\Entity\Media', $medias [0]->getIdmedia ()
	                   );
	                
	                // var_dump($ROOT_DIR.'public/'.$media->getPathname()."/".$j->getJobnumber().'-01-large.jpg');exit();
	                //if (file_exists ( $ROOT_DIR . 'https://my.havetdigital.fr/' . $media->getPathname () . "/" . $j['jobnumber'] . '-01-large.jpg' )) {
	                $privieuw_large = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-large.jpg?" . $cacheId;
	                $privieuw_smal = $domaine . '/' . $media->getPathname () . "/" . $j['jobnumber'] . "-01-small.jpg?" . $cacheId;
	                //}
	                // $mediapdf=$domaine.'/'.$media->getPathname().'/'.$media->getMediaNameBat()."?".$cacheId;
	                //$privieuw_large = 'https://my.havetdigital.fr/uploads/documents/2020/F_51/BAT/C2020010196-01-large.jpg?1580466054';
	            }
	            

	            $img_bat = (($privieuw_large != null) ? $privieuw_large : '');
	            
	            if($img_bat != '')
	            {
	                $data[]=array(
	                'id'=>$j['idjob'],
	                'jobnumber'=>$j['jobnumber'],
	                'jobtitle'=>$j['title'],
	                'jobprice'=>$j['price'],
	                'product'=>$j['product'],
	                'jobquantity'=>$j['quantity'],
	                'jobBAT'=>$img_bat,
	            );
	            }
	            
	        }
	    }
	    return new JsonModel ( array (
	        'results' => $data
	    ) );
	}
	
	
	public function getRecommandationClientAction() {
	    
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $user_id=0;
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('q.id','q.prixpropose','q.quotestatus','q.quotetitle', 'q.quantity', 'q.commercialname',
	        'q.commercialcode','q.idproductquote','p.nameproduct','p.imagepathproduct','cat.name',
	        'q.id' => 'sum(q.id)'))
	        ->from ( 'Admin\Entity\HdQuote', 'q' )
	        ->orderBy ( 'q.id', 'DESC' )
	        ->leftJoin ( 'Admin\Entity\HdCatProduct', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idproductquote = c.idfkproduct' )
	        ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	        ->leftJoin ( 'Admin\Entity\HdCatalogue', 'cat', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkcat =  cat.id' )
	        
	        ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	        ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	        
	        ->where('p.imagepathproduct IS NOT NULL')
	        ->andWhere('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	       ->setMaxResults(3)
	        ->groupBy ( 'p.nameproduct' );
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'id'=>$q['id'],
	                    //'quotetitle'=>$q['quotetitle'],
	                    //'idproductquote'=>$q['idproductquote'],
	                    //'nameproduct'=>$q['nameproduct'],
	                    'imagepathproduct'=>$q['imagepathproduct'],
	                    'name'=>$q['name'],
	                    //'prixpropose'=>$q['prixpropose'],
	                    //'quotestatus'=>$q['quotestatus'],
	                    //'quantity'=>$q['quantity'],
	                    //'commercialName'=>$q['commercialname'],
	                    //'commercialCode'=>$q['commercialcode'],
	                    //'commercialCode'=>$q['commercialcode'],
	                );
	            }
	        }
	        return new JsonModel ( array (
	            'results' => $data
	        ) );
	}
	
	
	public function getMyProductsAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $user_id=0;
	    $request = $this->getRequest ();
	    
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    
	    $select = $qb->select ( array('q.id','q.prixpropose','q.quotestatus','q.quotetitle', 'q.quantity', 'q.commercialname',
	        'q.commercialcode','q.idproductquote','p.nameproduct','p.imagepathproduct','cat.name','clt.intraprintcode','clt.namecustomer',
	        'COUNT(cat.name) AS SOMME', 'SUM(q.prixpropose) AS MONTANT'
	    ))
	        ->from ( 'Admin\Entity\HdQuote', 'q' )
	        ->orderBy ( 'q.id', 'DESC' )
	        ->leftJoin ( 'Admin\Entity\HdCatProduct', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idproductquote = c.idfkproduct' )
	        ->leftJoin ( 'Admin\Entity\RfqProduct', 'p', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkproduct =  p.idproduct' )
	        ->leftJoin ( 'Admin\Entity\HdCatalogue', 'cat', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idfkcat =  cat.id' )
	        
	        ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	        ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	        
	        ->where('p.imagepathproduct IS NOT NULL')
	        ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	        //->setMaxResults(3);
	        ->groupBy ( 'cat.name' );
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'id'=>$q['id'],
	                    'quotetitle'=>$q['quotetitle'],
	                    'idproductquote'=>$q['idproductquote'],
	                    'nameproduct'=>$q['nameproduct'],
	                    'imagepathproduct'=>$q['imagepathproduct'],
	                    'name'=>$q['name'],
	                    'prixpropose'=>$q['prixpropose'],
	                    'quotestatus'=>$q['quotestatus'],
	                    'quantity'=>$q['quantity'],
	                    'commercialName'=>$q['commercialname'],
	                    'commercialCode'=>$q['commercialcode'],
	                    'commercialCode'=>$q['commercialcode'],
	                    'intraprintcode'=>$q['intraprintcode'],
	                    'namecustomer'=>$q['namecustomer'],
	                    'SOMME'=>$q['SOMME'],
	                    'MONTANT'=>$q['MONTANT'],
	                );
	            }
	        }
	        return new JsonModel ( array (
	            'results' => $data
	        ) );
	}
	        
	// Mes Statistiques Commandes (terminer, expedier, en cours, en production) / Devis Enregistré
	
	public function getApiMyStatistiqueCommandeAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    $user_id = 0;
	    
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        //var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	    }
	    
	    //Mes Commandes Terminer
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	        's.id','s.namestatus', 'COUNT(s.id) AS jobTerminer') )
	        ->from ( 'Admin\Entity\Job', 'j' )
	        ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	        ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	        ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	        ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	        ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 3');
	        
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'statusterminer'=>$q['namestatus'],
	                    'customerterminer'=>$q['customerid'],
	                    'jobTerminer'=>$q['jobTerminer'],
	                    'customerid'=>$q['customerid'],
	                    'user_id'=>$user_id,
	                );
	            }
	        }
	        
	        //Mes Commandes Expedier
	        
	        $qb1 = $this->getEntityManager ()->createQueryBuilder ();
	        $select1 = $qb1->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	            's.id','s.namestatus', 'COUNT(s.id) AS jobExpedier') )
	            ->from ( 'Admin\Entity\Job', 'j' )
	            ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	            ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	            ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	            ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	            ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 4');
	            
	            $result1 = $qb1->getQuery ()->getResult ();
	            $data1 = array ();
	            if (count($result1)>0){
	                foreach ($result1 as $q){
	                    $data1[]=array(
	                        'statusexpedier'=>$q['namestatus'],
	                        'customerexpedier'=>$q['customerid'],
	                        'jobExpedier'=>$q['jobExpedier'],
	                        
	                    );
	                }
	            }
	           
	            //Mes Commandes En Cours
	            
	            $qb2 = $this->getEntityManager ()->createQueryBuilder ();
	            $select2 = $qb2->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	                's.id','s.namestatus', 'COUNT(s.id) AS jobEnCours') )
	                ->from ( 'Admin\Entity\Job', 'j' )
	                ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	                ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	                ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	                ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	                ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 1');
	                
	                $result2 = $qb2->getQuery ()->getResult ();
	                $data2 = array ();
	                if (count($result2)>0){
	                    foreach ($result2 as $q){
	                        $data2[]=array(
	                            'statusencours'=>$q['namestatus'],
	                            'customerencours'=>$q['customerid'],
	                            'jobEnCours'=>$q['jobEnCours'],
	                            'customerid'=>$q['customerid'],
	                            'user_id'=>$user_id,
	                        );
	                    }
	                }
	                
	                //  //Mes Commandes En Production
	                
	                $qb3 = $this->getEntityManager ()->createQueryBuilder ();
	                $select3 = $qb3->select ( array('j.idjob','IDENTITY (j.jobstatusid)','j.customerid',
	                    's.id','s.namestatus', 'COUNT(s.id) AS jobEnProduction') )
	                    ->from ( 'Admin\Entity\Job', 'j' )
	                    ->leftJoin ( 'Admin\Entity\Jobstatus', 's', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.jobstatusid = s.id' )
	                    ->leftJoin ( 'Admin\Entity\Customer', 'c', \Doctrine\ORM\Query\Expr\Join::WITH, 'j.customerid = c.idcustomer' )
	                    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = c.intraprintcode' )
	                    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	                    ->andWhere('j.jobstatusid = s.id')->andWhere('s.id = 6');
	                    
	                    $result3 = $qb3->getQuery ()->getResult ();
	                    $data3 = array ();
	                    if (count($result3)>0){
	                        foreach ($result3 as $q){
	                            $data3[]=array(
	                                'statusproduction'=>$q['namestatus'],
	                                'customerproduction'=>$q['customerid'],
	                                'jobEnProduction'=>$q['jobEnProduction'],
	                            );
	                        }
	                    }
	                    
	                    
	                    // Devis Enregistré // devis en attents
	                    $qb4 = $this->getEntityManager ()->createQueryBuilder ();
	                    $select4 = $qb4->select ( array('q.id','q.quotestatus','q.idfkclient', 'COUNT(q.id) AS devisSaved' ) )
	                    ->from ( 'Admin\Entity\HdQuote', 'q' )
	                    ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	                    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	                    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	                    ->andWhere("q.quotestatus = 'Enregistré' ");
	                    $result4 = $qb4->getQuery ()->getResult ();
	                    $data4 = array ();
	                    if (count($result4)>0){
	                        foreach ($result4 as $q){
	                            $data4[]=array(
	                                'quoteStatus'=>$q['quotestatus'],
	                                'quoteClient'=>$q['idfkclient'],
	                                'quoteEnregistre'=>$q['devisSaved'],
	                            );
	                        }
	                    }
	                    
	                    // Devis Refusé
	                    $qb5 = $this->getEntityManager ()->createQueryBuilder ();
	                    $select5 = $qb5->select ( array('q.id','q.quotestatus','q.idfkclient', 'COUNT(q.id) AS devisReused' ) )
	                    ->from ( 'Admin\Entity\HdQuote', 'q' )
	                    ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	                    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	                    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	                    ->andWhere("q.quotestatus = 'Refusé' ");
	                    $result5 = $qb5->getQuery ()->getResult ();
	                    $data5 = array ();
	                    if (count($result5)>0){
	                        foreach ($result5 as $q){
	                            $data5[]=array(
	                                'quoteStatus'=>$q['quotestatus'],
	                                'quoteClient'=>$q['idfkclient'],
	                                'devisReused'=>$q['devisReused'],
	                            );
	                        }
	                    }
	                    
	                    // Devis Accepté
	                    $qb6 = $this->getEntityManager ()->createQueryBuilder ();
	                    $select6 = $qb6->select ( array('q.id','q.quotestatus','q.idfkclient', 'COUNT(q.id) AS devisAcepted' ) )
	                    ->from ( 'Admin\Entity\HdQuote', 'q' )
	                    ->leftJoin ( 'Admin\Entity\Customer', 'clt', \Doctrine\ORM\Query\Expr\Join::WITH, 'q.idfkclient = clt.idcustomer' )
	                    ->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.loginuser = clt.intraprintcode' )
	                    ->where('u.iduser = :idUser') -> setParameter('idUser', $user_id)
	                    ->andWhere("q.quotestatus = 'Accepté' ");
	                    $result6 = $qb6->getQuery ()->getResult ();
	                    $data6 = array ();
	                    if (count($result6)>0){
	                        foreach ($result6 as $q){
	                            $data6[]=array(
	                                'quoteStatus'=>$q['quotestatus'],
	                                'quoteClient'=>$q['idfkclient'],
	                                'devisAcepted'=>$q['devisAcepted'],
	                            );
	                        }
	                    }
	        array_push($data, $data1, $data2, $data3, $data4, $data5, $data6);
	        return new JsonModel ( array (
	            'results' => $data,
	        ) );
	}
	
	
	public function getApiPromotionAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    
	    $request = $this->getRequest ();
	    if ($request->isPost ()) {
	        //$data_posted = $request->getPost ();
	        $rest_json = file_get_contents("php://input");
	        $data_posted = json_decode($rest_json, true);
	        error_log(print_r($data_posted,true));
	        $success = true;
	        return new JsonModel ( array (
	            'success' => $success
	        ) );
	    }
	    //exit();
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $select = $qb->select ( array('p.id','p.images'))
	        ->from ( 'Admin\Entity\HdAppNews', 'p' )
	        ->orderBy ( 'p.id', 'DESC' )
	        ->setMaxResults(1);
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'id'=>$q['id'],
	                    'images'=>$q['images'],
	                );
	            }
	        }
	        return new JsonModel ( array (
	            'results' => $data
	        ) );
	}
	
	
	
	
	public function getMyProfilAction() {
	    
	    header('Access-Control-Allow-Headers: *');
	    header("Access-Control-Allow-Origin: *");
	    header('Access-Control-Allow-Methods:  POST, GET');
	    $request = $this->getRequest ();
	    
	    $suc = 0;
	    //$user_id = 0;
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $success = false;
	        // var_dump($data_posted);
	        $user_id = (isset ( $data_posted ['userId'] )) ? $data_posted ['userId'] : null;
	        $suc = 1;
	        
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $select = $qb->select ( array('u.iduser','u.firstnameuser','u.lastnameuser','u.loginuser', 'u.emailuser', 'u.rankuser','c.namecustomer'))
	        ->from ( 'Admin\Entity\User', 'u' )
	        ->join ( 'Admin\Entity\Customer', 'c') 
	        ->where ( 'u.iduser = :idUser' )->setParameter ( 'idUser', $user_id )
	        ->andWhere('u.idcustomer = c.idcustomer');
	        
	        $result = $qb->getQuery ()->getResult ();
	        $data = array ();
	        if (count($result)>0){
	            foreach ($result as $q){
	                $data[]=array(
	                    'iduser'=>$q['iduser'],
	                    'firstnameuser'=>$q['firstnameuser'],
	                    'lastnameuser'=>$q['lastnameuser'],
	                    'loginuser'=>$q['loginuser'],
	                    'emailuser'=>$q['emailuser'],
	                    'rankuser'=>$q['rankuser'],
	                    'namecustomer'=>$q['namecustomer'],
	                );
	            }
	        }else{
	            $data = 0;
	        }
	    }
	        return new JsonModel ( array (
	            'results' => $data
	        ) );
	   
	    //exit ();
	}
	
}


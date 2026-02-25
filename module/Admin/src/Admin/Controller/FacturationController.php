<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\User;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\HdFacture;
use Admin\Entity\HdFactureLigne;
use Admin\Entity\HdTemplateMailConf;
use Admin\Entity\HdHistoryMail;
use Admin\Entity\HdQuote;
use Admin\Entity\Job;
use Zend\Session\Container;
use Admin\Entity\HdFactureEtat;

class FacturationController extends AbstractActionController {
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
		return new ViewModel ();
	}
	
	public function CmdFactureAction(){
		$admin_tools = $this->AdminTools ();
		
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$ids = $request->getPost ();
			//Traitement de la génération des factures
			if($ids['type'] == 'generateInv'){
				$fournisseurs = $clients = $versCsp2 = [];
				$isDevConnect = $ids["isDevConnect"]=='true';
				$isMontantDH = $ids["isMontantDH"]=='true';
				$isLastAcompte = $ids["isLastAcompte"]=='true';
				// var_dump($ids["acompte"]>0);exit();
				$typeIndex = $isDevConnect?'FACTURE DVC':'FACTURE';
				$descriptif = '';
				$isMasque = $dtCrea = false;
				if(count($ids['selection'])>0){
					foreach($ids['selection'] as $id){
						$cmd = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $id );
						$dup = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['jobnumber'=>$cmd->getJobnumber(),'versioncsp'=>2],[]);
						if($dup != null && $cmd->getVersioncsp ()==1){
							if($cmd->getCustomerid () != null){
								$isMontantDH = ($cmd->getCurrencyId()==2);
								$isDevConnect = ($cmd->getProjectManagerId()==2);
								$typeIndex = $isDevConnect?'FACTURE DVC':'FACTURE';
								$clients[$cmd->getCustomerid ()][] = $cmd;
								$versCsp2[] = $dup[0];
							}
						}else{
							if($cmd->getIdfksupplier () != null){
								$fournisseurs[$cmd->getIdfksupplier ()->getId()][] = $cmd;
							}
						}
						
						if($descriptif=='' && $cmd->getIfkquote()!=null){
							$quote = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $cmd->getIfkquote() );
							$descriptif = $quote->getTxtdescription();
						}
					}//var_dump($descriptif);exit;
					$jobStatus = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', 3 );
					if(count($clients) != null){
						foreach($clients as $k => $c){
							$facture = new HdFacture();
							$dNow = new \DateTime();
							$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $k );
							$etats = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureEtat')->findBy(['code'=>'ATTENTE'],[]);
							$numFacture = $admin_tools->getIndexNumber($typeIndex);
							$numFact = 'F'.$numFacture['number'];
							if($ids["numFact"] != null){
								$num = $ids["numFact"];
								if($numFacture["number"] <= substr($num,1)){
									$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
								}elseif(strlen($num) === 11){
									$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['numfacture'=>$num,'isdevconnect'=>$isDevConnect],[]);
									if($factures == null){
										$numFact = $num;
									}else{
										$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
									}
								}else{
									$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
								}
							}
							if($ids["dateCrea"] != null){
								$dtCrea = \DateTime::createFromFormat ( "d/m/Y", $ids["dateCrea"] );
							}
							//var_dump($numFacture);//exit;
							$setData = [
									'id'=>null,
									'customer'=>$customer,
									'num'=>$numFact,
									'isDevConnect'=>(int)$isDevConnect,
									'isMontantDH'=>(int)$isMontantDH,
									'date_creation'=>$dtCrea?$dtCrea:$dNow,
									'etat'=>$etats[0],
									'date_etat'=>$dNow,
									'type'=>'client',
									'description'=>$descriptif,
									'txt_facture'=>"Facture ".lcfirst($ids['txt'])." pour un montant total de"//lcfirst($ids['txt'])
							];
							$facture = $admin_tools->manageInvoice($setData);
							
							$total = 0;
							$idJobs=null;
							
							foreach ($c as $cm){
								if($cm->getIfkquote()!=null && $cm->getIfkquote()->getIdProductQuote()>0 && in_array($cm->getIfkquote()->getIdProductQuote(),[276,277])){
									$isMasque = true;
								}
								$total += $cm->getPrice();
								if($ids["acompte"]==0){
									$cm->setJobstatusid($jobStatus);
									$cm->setIdfacture($facture);
									$this->getEntityManager ()->persist ( $cm );
									$this->getEntityManager ()->flush ();
									if($isLastAcompte){
										$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['idJob'=>$cm->getIdjob()],[]);
										foreach($factures as $f){
											$total -= $f->getMontantht ();
											$ligne = new HdFactureLigne();
											$ligne->setDescription("Acompte de la facture N° ".$f->getNumfacture()." du ".$f->getDatecreation()->format("d/m/Y"));
											$ligne->setMontant(-$f->getMontantht ());
											$ligne->setDate(new \DateTime());
											$ligne->setIdfacture($facture);
											$this->getEntityManager ()->persist ( $ligne );
											$this->getEntityManager ()->flush ();
										}
									}
								}else{
									$idJobs .= $cm->getIdjob().'-';
								}
							}
							if($ids["acompte"]>0 && count($clients)==1){
								$total = $ids["acompte"];
								$facture->setIdJob(substr($idJobs,0,-1));
							}
							$montantTVA = $total * $admin_tools::TVA;
							if($isDevConnect){
								$facture->setTva(0);
								$montantTVA=0;
							}elseif($isMasque){
								$facture->setTva($admin_tools::MasqueTVA * 100);
								$montantTVA=$total * $admin_tools::MasqueTVA;
							}
							$totalTTC = $montantTVA + $total;
							$facture->setMontantht($total);
							$facture->setMontanttva($montantTVA);
							$facture->setMontantttc($totalTTC);
							$this->getEntityManager ()->persist ( $facture );
							$this->getEntityManager ()->flush ();
						}
						// mettre en terminer toutes les cmd de sous traitance
						foreach ($versCsp2 as $cmde){
							$cmde->setJobstatusid($jobStatus);
							$this->getEntityManager ()->persist ( $cmde );
							$this->getEntityManager ()->flush ();
							$contentEvent = "Le status de la commande n° " . $cmde->getJobnumber () . ' a été changé au (Status ' . $jobStatus->getNamestatus () . ' ) suite à la facturation de la cde principale';
							$data_event = array (
									'ID' => 0,
									'EVENT_TYPE' => 'CHANGE_JOB_STATUS',
									'EVENT_DATE' => new \DateTime (),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_ID_JOB' => $cmde->getIdjob (),
									'EVENT_ID_USER' => $loggedUser->getIduser ()
							);
							$admin_tools->manageEvents ( $data_event );
						}
					}else{
						foreach($fournisseurs as $k => $f){
							$facture = new HdFacture();
							$dNow = new \DateTime();
							$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $k );
							$etats = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureEtat')->findBy(['code'=>'ATTENTE'],[]);
							$numFacture = $admin_tools->getIndexNumber($typeIndex);
							$numFact = 'F'.$numFacture['number'];
							if($ids["numFact"] != null){
								$num = $ids["numFact"];
								if($numFacture["number"] <= substr($num,1)){
									$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
								}elseif(strlen($num) === 11){
									$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['numfacture'=>$num,'isdevconnect'=>$isDevConnect],[]);
									if($factures == null){
										$numFact = $num;
									}else{
										$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
									}
								}else{
									$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
								}
							}
							if($ids["dateCrea"] != null){
								$dtCrea = \DateTime::createFromFormat ( "d/m/Y", $ids["dateCrea"] );
							}
							//var_dump($numFacture);//exit;
							$setData = [
									'id'=>null,
									'supplier'=>$supplier,
									'num'=>$numFact,
									'isDevConnect'=>(int)$isDevConnect,
									'isMontantDH'=>(int)$isMontantDH,
									'date_creation'=>$dtCrea?$dtCrea:$dNow,
									'etat'=>$etats[0],
									'date_etat'=>$dNow,
									'type'=>'fournisseur',
									'description'=>$descriptif,
									'txt_facture'=>"Commission d'Apporteur d'Affaire ".lcfirst($ids['txt'])." pour un montant total de"//lcfirst($ids['txt'])
							];
							$facture = $admin_tools->manageInvoice($setData);
							// $admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
							$total = 0;
							$idJobs=null;
							$jobStatus = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', 3 );
							foreach ($f as $cm){
								if($cm->getIfkquote()!=null && $cm->getIfkquote()->getIdProductQuote()>0 && in_array($cm->getIfkquote()->getIdProductQuote(),[276,277])){
									$isMasque = true;
								}
								$total += $cm->getPricecommission();
								if($ids["acompte"]==0){
									$cm->setJobstatusid($jobStatus);
									$cm->setIdfacture($facture);
									$this->getEntityManager ()->persist ( $cm );
									$this->getEntityManager ()->flush ();
									if($isLastAcompte){
										$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['idJob'=>$cm->getIdjob()],[]);
										foreach($factures as $f){
											$total -= $f->getMontantht ();
											$ligne = new HdFactureLigne();
											$ligne->setDescription("Acompte de la facture N° ".$f->getNumfacture()." du ".$f->getDatecreation()->format("d/m/Y"));
											$ligne->setMontant(-$f->getMontantht ());
											$ligne->setDate(new \DateTime());
											$ligne->setIdfacture($facture);
											$this->getEntityManager ()->persist ( $ligne );
											$this->getEntityManager ()->flush ();
										}
									}
								}else{
									$idJobs .= $cm->getIdjob().'-';
								}
							}
							if($ids["acompte"]>0 && count($fournisseurs)==1){
								$total = $ids["acompte"];
								$facture->setIdJob(substr($idJobs,0,-1));
							}
							$montantTVA = $total * $admin_tools::TVA;
							if($isDevConnect){
								$facture->setTva(0);
								$montantTVA=0;
							}elseif($isMasque){
								$facture->setTva($admin_tools::MasqueTVA * 100);
								$montantTVA=$total * $admin_tools::MasqueTVA;
							}
							$totalTTC = $montantTVA + $total;
							$facture->setMontantht($total);
							$facture->setMontanttva($montantTVA);
							$facture->setMontantttc($totalTTC);
							$this->getEntityManager ()->persist ( $facture );
							$this->getEntityManager ()->flush ();
							$config = $this->getServiceLocator ()->get ( 'config' );
							$path_depot_pdf_facture = $config ['module_config'] ['path_depot_pdf_facture'];
							/*		if (! mkdir ( $path_depot_pdf_facture, 0777, true )) {
							 error_log ( 'Echec lors de la création des répertoires qui contient les factures...' );
							 var_dump ( 'Erreur de création du repertoire' );
							 }*/
						}//exit;
					}
				}else{
					$facture = new HdFacture();
					$dNow = new \DateTime();
					$etats = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureEtat')->findBy(['code'=>'ATTENTE'],[]);
					$numFacture = $admin_tools->getIndexNumber($typeIndex);
					$numFact = 'F'.$numFacture['number'];
					if($ids["numFact"] != null){
						$num = $ids["numFact"];
						if($numFacture["number"] <= substr($num,1)){
							$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
						}elseif(strlen($num) === 11){
							$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['numfacture'=>$num,'isdevconnect'=>$isDevConnect],[]);
							if($factures == null){
								$numFact = $num;
							}else{
								$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
							}
						}else{
							$admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
						}
					}
					if($ids["dateCrea"] != null){
						$dtCrea = \DateTime::createFromFormat ( "d/m/Y H:i:s", $ids["dateCrea"].' 00:00:00' );
					}
					//var_dump($numFacture);//exit;
					$setData = [
							'id'=>null,
							'supplier'=>null,
							'num'=>$numFact,
							'isDevConnect'=>(int)$isDevConnect,
							'isMontantDH'=>(int)$isMontantDH,
							'date_creation'=>$dtCrea?$dtCrea:$dNow,
							'etat'=>$etats[0],
							'date_etat'=>$dNow,
							'type'=>'fournisseur',
							'txt_facture'=>"Commission d'Apporteur d'Affaire".lcfirst($ids['txt'])."pour un montant total de"
					];
					$facture = $admin_tools->manageInvoice($setData);
					// $admin_tools->setIndexNumber($numFacture['indice'],$typeIndex);
					$total = 0;
					$montantTVA = $total * $admin_tools::TVA;
					$totalTTC = $montantTVA + $total;
					$facture->setMontantht($total);
					$facture->setMontanttva($montantTVA);
					$facture->setMontantttc($totalTTC);
					$this->getEntityManager ()->persist ( $facture );
				}
				
			}
			// suppression des commandes de la pré-sélection
			$isSelected = 1;
			if($ids['type'] == 'delete')// || $ids['type'] == 'generateInv'
				$isSelected=0;
			//var_dump($ids);exit;
			if($ids['selection'] != null)
				foreach($ids['selection'] as $id){
					$cmd = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $id );
					$cmd->setSelected($isSelected);
					$this->getEntityManager ()->persist ( $cmd );
					$this->getEntityManager ()->flush ();
				}
			
			die( json_encode ( ['success' => true] ));
		}
		// $fournisseurs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdSupplier' )->findBy(['isactive' => 1],['name' => 'ASC']);
		// $clients = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy(['enabled' => 1],['namecustomer' => 'ASC']);
		$etats = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Jobstatus' )->findBy([],['namestatus' => 'ASC']);
		$numFactureHD = $admin_tools->getIndexNumber('FACTURE');
		$numFactureDVC = $admin_tools->getIndexNumber('FACTURE DVC');
		$dateNextFact = (new \DateTime())->format('d/m/Y');
		// var_dump($type);exit;
		return new ViewModel ( array (
				// 'fournisseurs' => $fournisseurs,
				// 'clients' => $clients,
				'dateNextFact'=>$dateNextFact,
				'numNextFactHD'=>'F'.$numFactureHD['number'],
				'numNextFactDVC'=>'F'.$numFactureDVC['number'],
				'etats'=>$etats,
				'loggedUser' => $loggedUser,
				'selection' => $type == 'pre' ? 1 : 0
		) );
	}
	
	public function ListeFactureAction(){
		$admin_tools = $this->AdminTools ();
		
		$facture_session = new Container('FACTURE');
		$type = $facture_session->type;
		$valeur=$admin_tools->getIdEtatFacture($facture_session->valeur);
		$param = $facture_session->param;
		unset($_SESSION['FACTURE']);
	
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL&& $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
			$nameProfil='';
			if ($loggedUser->getRankuser()){
				$nameProfil = $admin_tools->getNamespaceProfil ( $loggedUser->getRankuser() );
			}
		$fournisseurs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdSupplier' )->findBy(['isactive' => 1],['name' => 'ASC']);
		$clients = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy(['enabled' => 1],['namecustomer' => 'ASC']);
		$etats = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdFactureEtat' )->findBy([],['ordre' => 'ASC']);
			return new ViewModel ( array (
					'fournisseurs' => $fournisseurs,
					'clients' => $clients,
					'etats'=>$etats,
					'loggedUser' => $loggedUser,
					'nameProfil' => $nameProfil,
					'typeSession'=>$type,
					'valeurSession'=>$valeur,
					'paramSession'=>$param
			) );
	}
	
	public function dtCommandeAction() {
		$admin_tools = $this->AdminTools ();
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		$isSelected = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'selected' );
		$getChecked = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'checked' );
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'j' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.jobnumber is NOT NULL' )->andWhere ( 'j.isactiveCmd = :isactive' )->setParameter ( 'isactive', 1 );//->andWhere ( 'j.idfacture is NULL' );
		if($isSelected == 1){
			$qb->andWhere ( 'j.selected = :selected' )->setParameter ( 'selected', $isSelected );
		}
		$request = $this->getRequest ();
		$partiel=null;
		if ($request->isPost ()) {
			$filtre = $request->getPost ();
			
			if (isset ( $filtre ['fournisseur'] ) && ! empty ( $filtre ['fournisseur'] )) {
				//var_dump($filtre ['fournisseur']);exit;
				$qb->andWhere ( 'j.idfksupplier = :fournisseur' )->setParameter ( 'fournisseur', $filtre ['fournisseur'] );
			}
			if (isset ( $filtre ['client'] ) && ! empty ( $filtre ['client'] )) {
				$qb->andWhere ( 'j.customerid = :customer' )->setParameter ( 'customer', $filtre ['client'] );
			}
			if (isset ( $filtre ['FILTER_COMMERCIAL'] ) && ! empty ( $filtre ['FILTER_COMMERCIAL'] )) {
				$qb->andWhere ( 'j.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $filtre ['FILTER_COMMERCIAL'] );
			}
			if (isset ( $filtre ['FILTER_CURRENCY'] ) && ! empty ( $filtre ['FILTER_CURRENCY'] )) {
				$qb->andWhere ( 'j.currencyId = :curr' )->setParameter ( 'curr', $filtre ['FILTER_CURRENCY'] );
			}
			if (isset ( $filtre ['etat'] ) && ! empty ( $filtre ['etat'] )) {
				$qb->andWhere ( 'j.jobstatusid IN (:etat)' )->setParameter ( 'etat', $filtre ['etat'] );
			}else{
				$qb->andWhere ( 'j.jobstatusid != :etat' )->setParameter ( 'etat', 7 );
			}
			// filtre date de creation
			if (isset ( $filtre ['creation_from'] ) &&  $filtre ['creation_from'] != null && isset ( $filtre ['creation_to'] ) &&  $filtre ['creation_to'] != null) {
				$date1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_from'].' 00:00:00' );
				$date2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_to'].' 23:59:59' );
				$qb->andWhere ( 'j.date BETWEEN :date1 AND :date2' )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
			}elseif (isset ( $filtre ['creation_from'] ) &&  $filtre ['creation_from'] != null){
				$date1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_from'].' 00:00:00' );
				$qb->andWhere ( 'j.date >= :date1' )->setParameter ( 'date1', $date1 );
			}elseif(isset ( $filtre ['creation_to'] ) &&  $filtre ['creation_to'] != null) {
				$date2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_to'].' 23:59:59' );
				$qb->andWhere ( 'j.date <= :date2' )->setParameter ( 'date2', $date2 );
			}
			// date Etat
			if (isset ( $filtre ['state_from'] ) &&  $filtre ['state_from'] != null && isset ( $filtre ['state_to'] ) &&  $filtre ['state_to'] != null) {
				$dateState1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_from'].' 00:00:00' );
				$dateState2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_to'].' 23:59:59' );
				$qb->andWhere ( 'j.dateEtatCmd BETWEEN :dateState1 AND :dateState2' )->setParameter ( 'dateState1', $dateState1 )->setParameter ( 'dateState2', $dateState2 );
			}elseif (isset ( $filtre ['state_from'] ) &&  $filtre ['state_from'] != null){
				$dateState1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_from'].' 00:00:00' );
				$qb->andWhere ( 'j.dateEtatCmd >= :dateState1' )->setParameter ( 'dateState1', $dateState1 );
			}elseif(isset ( $filtre ['state_to'] ) &&  $filtre ['state_to'] != null) {
				$dateState2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_to'].' 23:59:59' );
				$qb->andWhere ( 'j.dateEtatCmd <= :dateState2' )->setParameter ( 'dateState2', $dateState2 );
			}
			
			// Etats : Tout - Facturée - Non facturée
			if (isset ( $filtre ['radio'] ) && ! empty ( $filtre ['radio'] )) {
				//var_dump($filtre ['radio']);exit;
				if( $filtre ['radio'] == 'facturee')
					$qb->andWhere ( 'j.idfacture is NOT NULL' );
				elseif( $filtre ['radio'] == 'partiellement'){
					$qbp = $this->getEntityManager ()->createQueryBuilder ();
					$qbp->select ( 'f.idJob' )->from ( 'Admin\Entity\HdFacture', 'f' )->where ( 'f.idJob is NOT NULL' );
					$partiel = $qbp->getQuery ()->getResult ();
					$qb->andWhere ( 'j.idjob IN (:idsPart)' )->setParameter ( 'idsPart', $partiel );
				//	var_dump($partiel);exit;
				}
				else
					$qb->andWhere ( 'j.idfacture is NULL' )->andWhere ( 'j.versioncsp = 1 or j.versioncsp IS NULL' );
			}
			//date facture
			if (isset ( $filtre ['facture_from'] ) &&  $filtre ['facture_from'] != null && isset ( $filtre ['facture_to'] ) &&  $filtre ['facture_to'] != null) {
				$dateState1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['facture_from'].' 00:00:00' );
				$dateState2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['facture_to'].' 23:59:59' );
				$qbp = $this->getEntityManager ()->createQueryBuilder ();
				$qbp->select ( 'f.id' )->from ( 'Admin\Entity\HdFacture', 'f' )->where ( 'f.datecreation BETWEEN :dateState1 AND :dateState2' )
				->setParameter ( 'dateState1', $dateState1 )->setParameter ( 'dateState2', $dateState2 );
				$tabIdsFactures = $qbp->getQuery ()->getResult ();
				//		var_dump($tabIdsFactures);exit;
				if($tabIdsFactures!=null && $partiel==null)
					$qb->andWhere ( 'j.idfacture IN (:idsFactures)' )->setParameter ( 'idsFactures', $tabIdsFactures );
				
				$qbp = $this->getEntityManager ()->createQueryBuilder ();
				$qbp->select ( 'f.idJob' )->from ( 'Admin\Entity\HdFacture', 'f' )->where ( 'f.datecreation BETWEEN :dateState1 AND :dateState2' )
				->setParameter ( 'dateState1', $dateState1 )->setParameter ( 'dateState2', $dateState2 )->andWhere ( 'f.idJob is NOT NULL' );
				$tabIdsJob = $qbp->getQuery ()->getResult ();
				//			var_dump($tabIdsFactures,$tabIdsJob);exit;
				if($tabIdsJob!=null)
					$qb->andWhere ( 'j.idjob IN (:idsJob)' )->setParameter ( 'idsJob', $tabIdsJob );
			}
		}else{
			$qb->andWhere ( 'j.idfacture is NULL' )->andWhere ( 'j.versioncsp = 1 or j.versioncsp IS NULL' )->andWhere ( 'j.jobstatusid != :etat' )->setParameter ( 'etat', 7 );
		}
		$cmd = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		
		$totalPriceEur = $totalPriceFrsEur = $totalPricePaoEur = $totalPriceCommissionEur = $totalPriceDh = $totalPartielEur = $totalPartielDh = $totalPriceFrsDh = $totalPricePaoDh = $totalPriceCommissionDh = 0;
		// var_dump(count ( $cmd ),$cmd[0]->getCustomerid ());exit;
		if (count ( $cmd ) > 0) {
			$tabjson[0]=[];
			$tabjson[1]=[];
			foreach ( $cmd as $c ) {
				
				$tabvalues = array ();$checked='';
				if($getChecked == 1 && ($c->getJobstatusid ()->getCode () == 'DISPATCH' || $c->getJobstatusid ()->getCode () == 'DELIVERED_NOT_INVOICED') && $c->getIdfacture () == null)
					$checked = 'checked';
				//Cas spécial fin d'année Gonzague demande export total	
				$htmlCheckbox = $c->getIdfacture () != null || ($c->getSelected() == 1 && $isSelected != 1) ?'':'<input type="checkbox" class="checkboxes" '.$checked.' value="' . $c->getIdjob () . '" />';
				//A désactiver la fin de l'export xlsx
				if (isset($loggedUser) && $loggedUser->getRankuser() == 3) {
					$htmlCheckbox = '<input type="checkbox" class="checkboxes" '.$checked.' value="' . $c->getIdjob () . '" />';
				}
				$tabvalues []=$htmlCheckbox;

				// <th>Commande</th>
				$tabvalues [] = '<a href="/commande/' . $c->getIdjob () . '"  style="color:#337ab7" target="_blank">'.$c->getJobnumber ().'</a>';
				// <th>Etat</th>
				$tabvalues [] = $c->getJobstatusid ()->getNamestatus ();
				// <th>Date état</th>
				// $tabvalues [] = $c->getDateEtatCmd () != null ? $c->getDateEtatCmd ()->format ( 'd-m-Y h:i:s' ):'';
				// <th>Facture</th>
				$numFacture='';
				if($c->getIdfacture () != null){
					$numFacture = '<a target="_blank" style="color: #5b9bd1;" href="/set_action/generate_inv/' . $c->getIdfacture ()->getId () . '">'.$c->getIdfacture ()->getNumfacture().'</a>';
				}elseif($partiel != null){
					$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['idJob'=>$c->getIdjob()],[]);
					foreach($factures as $f){
						$numFacture .= '<a target="_blank" style="color: #5b9bd1;" href="/set_action/generate_inv/' . $f->getId () . '">'.$f->getNumfacture().'</a>('.$f->getMontantht ().($f->getIsmontantdh ()?'DH':'&euro;').') ';
					}
				}
				$tabvalues [] = $numFacture;//$c->getName ();
				// <th>Client</th>
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $c->getCustomerid () );
				$tabvalues [] = $customer != null ? $customer->getNamecustomer ():'';
				// <th>Fournisseur</th>
				$tabvalues [] = $c->getIdfksupplier () != null ? $c->getIdfksupplier ()->getName():'';
				// <th>Date validation</th>
				$tabvalues [] = $c->getBatdate () != null && $c->getBatdate ()->format ( 'Y' ) != '-0001' ? $c->getBatdate ()->format ( 'd-m-Y H:i:s' ):'';
				// <th>Prix de vente</th>
				$tabvalues [] = $c->getPrice();
				$totalPriceEur += $c->getCurrencyId()==1?$c->getPrice():0;
				$totalPriceDh += $c->getCurrencyId()==2?$c->getPrice():0;
				// <th>Prix d'achat</th>
				$tabvalues [] = $c->getPricefournisseur();
				$totalPriceFrsEur += $c->getCurrencyId()==1?$c->getPricefournisseur():0;
				$totalPriceFrsDh += $c->getCurrencyId()==2?$c->getPricefournisseur():0;
				$tabvalues [] = $c->getPricepao();
				$totalPricePaoEur += $c->getCurrencyId()==1?$c->getPricepao():0;
				$totalPricePaoDh += $c->getCurrencyId()==2?$c->getPricepao():0;
				// <th>Commission</th>
				$currency= $admin_tools->getCurrencyById($c->getCurrencyId());
				$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['idJob'=>$c->getIdjob()],[]);
				$totalPartiel = 0;
				foreach($factures as $f){
					$totalPartiel += $f->getMontantht ();
					$totalPartielEur += $c->getCurrencyId()==1?$f->getMontantht ():0;
					$totalPartielDh += $c->getCurrencyId()==2?$f->getMontantht ():0;
					$totalPriceCommissionEur -= $c->getCurrencyId()==1?$f->getMontantht ():0;
					$totalPriceCommissionDh -= $c->getCurrencyId()==2?$f->getMontantht ():0;
				}
				$htmlTtlPart = $totalPartiel>0?" (FP: $totalPartiel)":'';
				$tabvalues [] = $c->getRevised() == 1 ?'<span class="badge badge-danger">'.$c->getPricecommission().' '.$currency.'</span> '.$htmlTtlPart:$c->getPricecommission().' '.$currency.$htmlTtlPart;//$c->getName ();
				$totalPriceCommissionEur += $c->getCurrencyId()==1?$c->getPricecommission():0;
				$totalPriceCommissionDh += $c->getCurrencyId()==2?$c->getPricecommission():0;
				// $span_active = '<span class="label label-sm label-danger">Non</span>';
				// $action = 'Activer';
				// $fa = "fa-eye";
				// if ($s->getIsactive () == 1) {
				// 	$span_active = '<span class="label label-sm label-success">Oui</span>';
				// 	$action = "Désactiver";
				// 	$fa = "fa-eye-slash";
				// }
				
				// $tabvalues [] = $currency;
	
				// <th>Action</th>
 				$btn_edit = '<a onclick="getDetails(' . $c->getIdjob () . ')" title="Editer" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				// $btn_delete = '<a onclick="DLF(' . $s->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				// $btn_activer_desactiver = '<button onclick="ACTIVATION(' . $s->getId () . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i></button>';
				// $btn_fiche_synthese = '<a target="__blank" href="/pdf/' . $s->getId () . '"  class="btn btn-xs yellow"><i class="fa fa-file"></i></a>';
				$btn_delete='';
				if($isSelected == 1){
					$btn_delete = '<a onclick="manageInv(' . $c->getIdjob () . ')" title="Supprimer de la sélection" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				}
				$tabvalues [] = $btn_delete . $btn_edit;//$btn_edit . $btn_delete . $btn_activer_desactiver . $btn_fiche_synthese;
	
				$tabjson [] = $tabvalues;
			}
			$totalPriceCommissionEur = number_format($totalPriceCommissionEur, 2, '.', ' ');
			$totalPriceCommissionDh = number_format($totalPriceCommissionDh, 2, '.', ' ');
			$totalPartielEur = number_format($totalPartielEur, 2, '.', ' ');
			$totalPartielDh = number_format($totalPartielDh, 2, '.', ' ');
			$tabjson[0]=['','','','','','',"<b style='color: brown'>Total (&euro;)</b>","<b style='color: brown'>$totalPriceEur</b>","<b style='color: brown'>$totalPriceFrsEur</b>","<b style='color: brown'>$totalPricePaoEur</b>","<b style='color: brown'>$totalPriceCommissionEur &euro;</b>","FP: $totalPartielEur  &euro;"];
			$tabjson[1]=['','','','','','',"<b style='color: brown'>Total (MAD)</b>","<b style='color: brown'>$totalPriceDh</b>","<b style='color: brown'>$totalPriceFrsDh</b>","<b style='color: brown'>$totalPricePaoDh</b>","<b style='color: brown'>$totalPriceCommissionDh MAD</b>","FP: $totalPartielDh MAD"];
		}
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function dtFactureAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdFacture', 'f' )->where ( "f.type IN (:type)" )->setParameter ( 'type', ['fournisseur','client'] );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$filtre = $request->getPost ();
			if (isset ( $filtre ['fournisseur'] ) && ! empty ( $filtre ['fournisseur'] )) {
				$qb->andWhere ( 'f.idsupplier = :fournisseur' )->setParameter ( 'fournisseur', $filtre ['fournisseur'] );
			}
			if (isset ( $filtre ['hd'] ) && $filtre ['hd'] != '') {
				$qb->andWhere ( 'f.isdevconnect = :isdevconnect' )->setParameter ( 'isdevconnect', $filtre ['hd'] );
			}
			if (isset ( $filtre ['client'] ) && ! empty ( $filtre ['client'] )) {
				$qb->leftJoin('Admin\Entity\Job','j',\Doctrine\ORM\Query\Expr\Join::WITH,'f.id = j.idfacture')
					->andWhere ( 'j.isactiveCmd = :isactive' )->setParameter ( 'isactive', 1 )
					->andWhere ( 'j.customerid = :customer' )->setParameter ( 'customer', $filtre ['client'] );
			}
			if (isset ( $filtre ['etat'] ) && ! empty ( $filtre ['etat'] )) {
				$qb->andWhere ( 'f.etat = :etat' )->setParameter ( 'etat', $filtre ['etat'] );
			}
			if (isset ( $filtre ['num_cmd'] ) && ! empty ( $filtre ['num_cmd'] )) {
				$qb->leftJoin('Admin\Entity\Job','j',\Doctrine\ORM\Query\Expr\Join::WITH,'f.id = j.idfacture')
				   ->andWhere('j.jobnumber LIKE :jobnumber')->setParameter('jobnumber', '%'.$filtre ['num_cmd'].'%');
			}
			// filtre date de creation
			if (isset ( $filtre ['creation_from'] ) &&  $filtre ['creation_from'] != null && isset ( $filtre ['creation_to'] ) &&  $filtre ['creation_to'] != null) {
				$date1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_from'].' 00:00:00' );
				$date2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_to'].' 23:59:59' );
				$qb->andWhere ( 'f.datecreation BETWEEN :date1 AND :date2' )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
			}elseif (isset ( $filtre ['creation_from'] ) &&  $filtre ['creation_from'] != null){
				$date1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_from'].' 00:00:00' );
				$qb->andWhere ( 'f.datecreation >= :date1' )->setParameter ( 'date1', $date1 );
			}elseif(isset ( $filtre ['creation_to'] ) &&  $filtre ['creation_to'] != null) {
				$date2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['creation_to'].' 23:59:59' );
				$qb->andWhere ( 'f.datecreation <= :date2' )->setParameter ( 'date2', $date2 );
			}
			// date Etat
			if (isset ( $filtre ['state_from'] ) &&  $filtre ['state_from'] != null && isset ( $filtre ['state_to'] ) &&  $filtre ['state_to'] != null) {
				$dateState1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_from'].' 00:00:00' );
				$dateState2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_to'].' 23:59:59' );
				$qb->andWhere ( 'f.dateetat BETWEEN :dateState1 AND :dateState2' )->setParameter ( 'dateState1', $dateState1 )->setParameter ( 'dateState2', $dateState2 );
			}elseif (isset ( $filtre ['state_from'] ) &&  $filtre ['state_from'] != null){
				$dateState1 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_from'].' 00:00:00' );
				$qb->andWhere ( 'f.dateetat >= :dateState1' )->setParameter ( 'dateState1', $dateState1 );
			}elseif(isset ( $filtre ['state_to'] ) &&  $filtre ['state_to'] != null) {
				$dateState2 = \DateTime::createFromFormat ( "d/m/Y H:i:s", $filtre['state_to'].' 23:59:59' );
				$qb->andWhere ( 'f.dateetat <= :dateState2' )->setParameter ( 'dateState2', $dateState2 );
			}
		}else{
		//	$qb->andWhere ( 'f.isdevconnect = 0' );
		}
		$inv = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		//	var_dump(count ( $cmd ));exit;

		// ---- Une seule requête API pour toutes les factures ----
		$json = file_get_contents("https://task.havetdigital.fr/tasks/get-bank-multiple.php");
		$decoded = json_decode($json, true);

		$factureBankCache = [];

		// On convertit en tableau indexé par facture_id
		foreach ($decoded['factures'] as $row) {
			$factureBankCache[$row['id']] = [
				'isIaWeb'   => $row['isIaWeb'],
				'isIaWebDH' => $row['isIaWebDH']
			];
		}

		if (count ( $inv ) > 0) {
			foreach ( $inv as $i ) {
				// $s=new HdSupplier();
	
				$tabvalues = array ();
				$tabvalues [] = '<span class="row-details row-details-close" dataid="' . $i->getId () . '" id="' . $i->getId () . '"></span>';
				// $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $c->getIdjob () . '" />';
				// 				<th>Commande</th>
				//$tabvalues [] = $c->getJobnumber ();
				$tabvalues [] = $i->getId ();
				// 				<th>Facture</th>
				// $badge=$i->getIsdevconnect()&&0?'<span class="badge pull-right" style="background-color:#9c27b0">DevC</span>':'';
				// $tabvalues [] = $i->getNumfacture ().$badge . ' .. ';
				$tabvalues[] = '
				<div class="facture-item" data-id="' . $i->getId() . '">
					<span class="facture-text" style="margin-right:15px;">' . $i->getNumfacture() . '</span>
					<i class="fa fa-pencil edit-icon" title="Modifier" style="cursor:pointer;"></i>
				
					<div class="edit-form" style="display:none;">
						<input type="text" class="edit-input" value="' . $i->getNumfacture() . '">
						<i class="fa fa-check validate-icon" title="Valider" style="cursor:pointer; color:green;"></i>
						<i class="fa fa-times cancel-icon" title="Annuler" style="cursor:pointer; color:red;"></i>
						<span class="loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i></span>
					</div>
				</div>';
				
				// 				<th>Etat</th>
				$tabvalues [] = $i->getEtat()->getName();//$c->getJobstatusid ()->getNamestatus ();
				// 				<th>Date état</th>
				$tabvalues [] = $i->getDatecreation () != null ? $i->getDatecreation ()->format ( 'd-m-Y H:i:s' ):'';
				// 				<th>Client</th>
				//$tabvalues [] = $c->getCustomerid ();
				// 				<th>Fournisseur</th>
				$tabvalues [] = $i->getIdsupplier () != null ? $i->getIdsupplier ()->getName() : '--';
				$tabvalues [] = $i->getIdCustomer () != null ? $i->getIdCustomer ()->getNamecustomer() : '--';
				// 				<th>Date validation</th>
				//$tabvalues [] = $c->getBatdate () != null && $c->getBatdate ()->format ( 'Y' ) != '-0001' ? $c->getBatdate ()->format ( 'd-m-Y h:i:s' ):'';
				// 				<th>Prix de vente</th>
				//$tabvalues [] = '';//$c->getName ();
				// 				<th>Prix d'achat</th>
				//$tabvalues [] = '';//$c->getName ();
				// 				<th>Date Echeance</th>
				// $tabvalues [] =  $i->getDateecheance () != null ? $i->getDateecheance ()->format ( 'd-m-Y h:i:s' ):'';
				// 				<th>Montant</th>
				$tabvalues [] =  $i->getMontantttc ().($i->getIsmontantdh ()?' (DH)':'');
	
				// 				$span_active = '<span class="label label-sm label-danger">Non</span>';
				// 				$action = 'Activer';
				// 				$fa = "fa-eye";
				// 				if ($s->getIsactive () == 1) {
				// 					$span_active = '<span class="label label-sm label-success">Oui</span>';
				// 					$action = "Désactiver";
				// 					$fa = "fa-eye-slash";
				// 				}
				// 				$tabvalues [] = $span_active;
	
				// <th>Action</th>
				// 				$btn_edit = '<a href="/fournisseur/' . $s->getId () . '"  class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				// 				$btn_delete = '<a onclick="DLF(' . $s->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				// 				$btn_activer_desactiver = '<button onclick="ACTIVATION(' . $s->getId () . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i></button>';
				// 				$btn_fiche_synthese = '<a target="__blank" href="/pdf/' . $s->getId () . '"  class="btn btn-xs yellow"><i class="fa fa-file"></i></a>';
	
				$btn_print = '<a target="_blank" href="/set_action/generate_inv/' . $i->getId () . '" data-toggle="tooltip" title="Facture" class="btn btn-xs btn-warning"><i class="fa fa-file-pdf-o"></i></a>';
				
				$btn_delete=$btn_send_mail=$btn_add_comment='';
				if($i->getEtat()->getCode() == 'ATTENTE'){
					$btn_delete = '<a onclick="manageInv(' . $i->getId () . ')" title="Supprimer la facture" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
					// $btn_send_mail = '<a onclick="sendMailInv(' . $i->getId () . ')" title="Envoyer la facture" class="btn btn-xs btn-success"><i class="fa fa-mail-forward"></i></a>';
					$btn_add_comment = '<a onclick="addInvoiceComment(' . $i->getId () . ')" title="Ajouter des lignes manuelles" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i></a>';
				}
				$facture_id = $i->getId(); // Change dynamically if needed
				$type_num = $i->getIsdevconnect() ? strval($i->getIsdevconnect()) : '0';

				$isIaWeb__ = '0';
				$isIaWebDH = '0';

				// if($i->getIsdevconnect() == '1' || 1){

				// 	$response = file_get_contents("https://task.havetdigital.fr/tasks/get-bank.php?facture_id=$facture_id");
				// 	$data = json_decode($response, true);
				// 	$isIaWeb__ = isset($data['isIaWeb']) ? $data['isIaWeb'] : '0';
				// 	$isIaWebDH = isset($data['isIaWebDH']) ? $data['isIaWebDH'] : '0';
				// }
				// Fetch data from the API

				$facture_id = $i->getId();

				$isIaWeb__ = $factureBankCache[$facture_id]['isIaWeb'] ? $factureBankCache[$facture_id]['isIaWeb']  : 0;
				$isIaWebDH = $factureBankCache[$facture_id]['isIaWebDH'] ? $factureBankCache[$facture_id]['isIaWebDH'] : 0;

				$select_box = "";
				// $select_box = "<select data-id='{$i->getId()}' class='form-control input-sm input-inline banque_type'>
				// 				<option value='0' " . ($type_num == "0" ? " selected" : "") . ">HAVET DIGITAL - WISE</option>
				// 				<option value='1' " . ($type_num == "1" && $isIaWeb__ == "0" ? " selected" : "") . ">HAVET DIGITAL - LCL</option>
				// 				<option value='2' " . ($type_num == "1" && $isIaWeb__ == "1" ? " selected" : "") . ">Iaweb - CFG</option>
				// 			</select>";
				$select_box = "
					<select data-id='{$i->getId()}' class='form-control input-sm input-inline banque_type'>
						<option value='0' " . (($type_num == "0" && $isIaWeb__ == "0") ? " selected" : "") . ">HAVET DIGITAL - WISE</option>
						<option value='1' " . (($type_num == "1" && $isIaWeb__ == "0") ? " selected" : "") . ">HAVET DIGITAL - LCL</option>
						<option value='3' " . (($type_num == "0" && $isIaWeb__ == "1") ? " selected" : "") . ">HAVET DIGITAL - REVOLUT</option>
						<option value='2' " . (($type_num == "1" && $isIaWeb__ == "1") ? " selected" : "") . ">Iaweb - CFG</option>
					</select>";

				if (($type_num == "1" && $isIaWeb__ == "1") || 1) {
					$style = !($type_num == "1" && $isIaWeb__ == "1") ? "display: none; " : "";
					$style .= "margin-left: 10px;";
				
					$select_box .= "<select data-id='{$i->getId()}' class='form-control input-sm input-inline type_devise' style='{$style}'>
										<option value='0'" . ($isIaWebDH == "0" ? " selected" : "") . "> € </option>
										<option value='1'" . ($isIaWebDH == "1" ? " selected" : "") . "> Dh </option>
									</select>";
				}
				$tabvalues[] = $btn_send_mail . $btn_add_comment . $btn_print . $btn_delete . $select_box; //$btn_edit . $btn_delete . $btn_activer_desactiver . $btn_fiche_synthese;

				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function getcommandesfactureAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		$idFacture = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'idFacture' => $idFacture
		) )->setTerminal ( true );
		return $viewModel;
	}
	
	public function getFormAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$admin_tools = $this->AdminTools ();
		$viewModel = new ViewModel ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		if($loggedUser != NULL && $type == 'dt_history_mail'){
			$config = $this->getServiceLocator ()->get ( 'config' );
			$dev1_mail = $config ['mail_config'] ['dev1_mail'];
			$dev2_mail = $config ['mail_config'] ['dev2_mail'];
			$dev3_mail = $config ['mail_config'] ['dev3_mail'];
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'h' )->from ( 'Admin\Entity\HdHistoryMail', 'h' )->orderBy ( 'h.sendDate', 'DESC' )->setMaxResults( 1000 );
			if (isset($loggedUser) && $loggedUser->getRankuser() == 5) {
				// var_dump($filtre ['FILTER_CODE_FOURNISSEUR']);
				/* if ($loggedUser->getRepresentativecode() != null) {
					$qbj = $this->getEntityManager ()->createQueryBuilder ();
					$qbj->select ( 'j.idjob' )->from ( 'Admin\Entity\Job', 'j' )->orderBy ( 'j.idjob', 'DESC' )->setMaxResults( 200 );
					$qbj->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
					$jobs = $qbj->getQuery ()->getResult ();
					$qb->Where ( 'h.idJob IN (:jobs)' )->setParameter('jobs', $jobs);
					
					$qbq = $this->getEntityManager ()->createQueryBuilder ();
					$qbq->select ( 'q.id' )->from ( 'Admin\Entity\HdQuote', 'q' )->orderBy ( 'q.id', 'DESC' )->setMaxResults( 200 );
					$qbq->andWhere('q.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
					$quotes = $qbq->getQuery ()->getResult ();
				//	var_dump($jobs,$quotes);exit;
				}*/
				$qb->leftJoin(
					'Admin\Entity\Job','j',
					\Doctrine\ORM\Query\Expr\Join::WITH,
					'h.idJob = j.idjob'
					)->Where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
				$qb->leftJoin(
					'Admin\Entity\HdQuote','q',
					\Doctrine\ORM\Query\Expr\Join::WITH,
					'h.idDevis = q.id'
					)->orWhere('q.commercialcode = :commercialcode2')->setParameter('commercialcode2', $loggedUser->getRepresentativecode());
			}else{
				$request = $this->getRequest ();
				if ($request->isPost ()) {
					$data = $request->getPost ();
					//var_dump($data);exit;
					$str = '';
					foreach($data as $k => $d){
						//var_dump($k);exit;
						if($k == "devis"){
							$str .= 'h.idDevis > 0 OR ';
							//$qb->orWhere ( 'h.idDevis > 0' );
						}
						if($k == "commande"){
							$str .= 'h.idJob > 0 OR h.idBat > 0 OR ';
							// $qb->orWhere ( 'h.idJob > 0' )->orWhere ( 'h.idBat > 0' );
						}
						if($k == "facture"){
							$str .= 'h.idFacture > 0 OR ';
							// $qb->orWhere ( 'h.idFacture > 0' );
						}
						if($k == "erreur"){
							$qb->andWhere ( 'h.sendState = :sendState' )->setParameter('sendState', 0);
						}
					}
					$str = substr($str,0,-3);
					// var_dump($str);exit;
					if($str != null){
						$qb->andWhere ( $str );
					}
					
				}
			}
			$mails = $qb->getQuery ()->getResult ();
			$tabjson = [];
			if($mails != null){
				foreach ( $mails as $m ) {
					$tabvalues = array ();
					$tabvalues [] = $m->getId();
					$tabvalues [] = $m->getSendDate()->format('d/m/Y H:i');
					$chbox='';
					if(!in_array($m->getTypeMail(), ['REFUS_DEVIS','ADD_COMMENT_BAT','ADD_COMMENT_BAT_FAB','ADD_DOCUMENT_BAT','ACCEPTATION_DEVIS','DEMANDE_PRIX_FOURNISSEUR','DEMANDE_PRIX_RENVOYE','OFFRE_PRIX_RETENUE','BAT_RETOUR','BAT_VALIDE'])){
						$chbox ='<span class="md-checkbox">
							<input type="checkbox" class="md-check checkboxes" name="" id="' . $m->getId () . '" value="' . $m->getId () . '">
							<label for="' . $m->getId () . '">
								<span id="" class="inc"></span> <span class="check"></span> <span class="box"></span>
							</label>
						   </span>';
					}
					if($m->getSendState() == 1){
						$etat = '<span class="label label-sm label-success"><i class="fa fa-check"></i> Envoyé</span>';
					}else{
						$etat = $chbox.'<span class="label label-sm label-danger" title="'.$m->getSendError().'"><i class="fa fa-times"></i> Erreur</span>';
					}
					$tabvalues [] = $etat;
					$tabvalues [] = $m->getTemplateName();
					$tabvalues [] = implode(explode(',',$m->getRecipientMail()),'; ');
					$tabvalues [] = $m->getSubject();
					$bcc = explode(',',$m->getBccMail());
					$bcc = array_diff($bcc , [$dev1_mail,$dev2_mail,$dev3_mail]);
					$tabvalues [] = implode($bcc,'; ');
					$tabvalues [] = $m->getFromMail();
						
					//	$btn='<a onclick="deleteInvLigne(' . $m->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
					//	$tabvalues [] ='';//$btn;
						
					$tabjson [] = $tabvalues;
				}
			} else {
				if ($request->isPost ()) {
					$tabjson = null;
				} else
					$tabjson = array ();
			}
				
			die( json_encode ( ["aaData" => $tabjson]) );
		}elseif($loggedUser != NULL && $type == 'Renvoyer'){
				$succ = $err = 0;
				$request = $this->getRequest ();
				if ($request->isPost ()) {
					$data = $request->getPost ();
					//var_dump($data);exit;
					foreach ( $data ['selection'] as $id ) {
						
						//Cas de renvoie devis au client VALIDATION_DEVIS sauf si etat devis (transmis)
						if ($id){
							$rs = $this->getEntityManager ()->find ( 'Admin\Entity\HdHistoryMail', $id );
							if (count($rs)>0){
								//$rs=new HdHistoryMail();
								$ID_DEVIS=$rs->getIdDevis();
								if ($ID_DEVIS>0){
									$success=true;
									//new HdQuote();
									$qb = $this->getEntityManager ()->createQueryBuilder ();
									$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' )
									->where ( 'q.id = :id' )->setParameter ( 'id', $ID_DEVIS )
									->andWhere ( 'q.quotestatus = :quotestatus' )->setParameter ( 'quotestatus', 'Transmis' );
									$rsQuotes = $qb->getQuery ()->getResult ();
									if (count($rsQuotes)>0){
										$TYPE_ACTION='VALIDATION';
										$success = $admin_tools->manageActionDevisTools ( $ID_DEVIS, $TYPE_ACTION, 0 );
										if($success){
											$succ++;
										}else {
											$err++;
										}
									}
									
									// CHANGER ETAT DU MAIL HD_HISTORY_MAIL
									$data_history_mail = array (
											'ID' => $id,
											'SendState' => ($success) ? 1 : 0,
									);
									$tool_h_mail = $admin_tools->manageMailhisrorique ( $data_history_mail );
								}
								$ID_JOB=$rs->getIdJob();
								if ($ID_JOB>0){
									$success=true;
									//Que BAT ENVOYE
									$rsJob = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['idjob'=>$ID_JOB,'jobstatesid'=>3],[]);
									if (count($rsJob)>0){
										$TYPE_ACTION='';
										$success = $admin_tools->renvoieMailFromHdHistoryTools(0, $ID_JOB, $TYPE_ACTION);
										if($success){
											$succ++;
										}else {
											$err++;
										}
									}
									// CHANGER ETAT DU MAIL HD_HISTORY_MAIL
									$data_history_mail = array (
											'ID' => $id,
											'SendState' => ($success) ? 1 : 0,
									);
									$tool_h_mail = $admin_tools->manageMailhisrorique ( $data_history_mail );
								}
							}
						}
						
					}
					// var_dump($data);exit;
					//die();
				}
				die ( json_encode ( [ 
						'msg' => $succ . ' succès - ' . $err . ' erreurs' 
				] ) );
			}
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		
		if($type == 'EditCmd'){
			$job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $id );
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$success = false;
				$data = $request->getPost ();
				if($data['commission_value'] != $job->getPricecommission()){
					$success=true;
					if($data['commission_value'] == $job->getPriceoldcommission()){
						$job->setPriceoldcommission(null);
						$job->setRevised(0);
					}else{
						$job->getPriceoldcommission() == null ? $job->setPriceoldcommission($job->getPricecommission()):'';
						$job->setRevised(1);
					}
					$job->setPricecommission($data['commission_value']);
					$this->getEntityManager ()->persist ( $job );
					$this->getEntityManager ()->flush ();
				}
				die( json_encode ( ['success' => $success , 'commission' => $job->getPricecommission().' &euro;'] ));
			}
			$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $job->getCustomerid () );
			$viewModel->setVariables ( array (
					'EditCmd'=>1,
					'cmd' => $job,
					'customer' => $customer
			) )->setTerminal ( true );
			return $viewModel;
		}elseif($type == 'AddLigneInv'){
			$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			$jobs = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['idfacture'=>$id]);
			$commandes = [];
			$devise = $facture->getIsmontantdh()?'DH':'&euro;';
			foreach ($jobs as $c){
				$tab = [];
				$tab[] = $c->getJobnumber();
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $c->getCustomerid () );
				$tab [] = $customer != null ? $customer->getNamecustomer ():'';
				$tab[] = $c->getPrice().' &euro;';
				$commandes[] = $tab;
			}
			$viewModel->setVariables ( array (
					'AddLigneInv'=>1,
					'facture' => $facture,
					'devise'=>$devise,
					'commandes'=>$commandes
			) )->setTerminal ( true );
			return $viewModel;
		}elseif($type == 'dt_ligne_facture'){
			// $lignes = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureLigne')->findBy(['idfacture'=>$id]);
			$qb_lignes = $this->getEntityManager ()->createQueryBuilder ();
			$qb_lignes->select ( 'f' )->from ( 'Admin\Entity\HdFactureLigne', 'f' )->where ( 'f.idfacture = :idFacture' )->andWhere ( 'f.montant IS NOT NULL' )->setParameter ( 'idFacture', $id );
			$lignes = $qb_lignes->getQuery ()->getResult ();
			$tabjson = [];
			foreach ( $lignes as $l ) {
				$tabvalues = array ();
				$tabvalues [] = $l->getDescription();
				$tabvalues [] = $l->getMontant();
				$btn='<a onclick="deleteInvLigne(' . $l->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] =$btn;
				
				$tabjson [] = $tabvalues;
			}
			
			die( json_encode ( ["aaData" => $tabjson]) );
		}elseif($type == 'dt_comment_facture'){
			$qb_lignes = $this->getEntityManager ()->createQueryBuilder ();
			$qb_lignes->select ( 'f' )->from ( 'Admin\Entity\HdFactureLigne', 'f' )->where ( 'f.idfacture = :idFacture' )->andWhere ( 'f.montant IS NULL' )->setParameter ( 'idFacture', $id );
			// $lignes = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureLigne')->findBy(['idfacture'=>$id]);
			$lignes = $qb_lignes->getQuery ()->getResult ();
			$tabjson = [];
			foreach ( $lignes as $l ) {
				$tabvalues = array ();
				$tabvalues [] = $l->getDescription();
				$btn='<a onclick="deleteInvLigne(' . $l->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$tabvalues [] =$btn;
				
				$tabjson [] = $tabvalues;
			}
			
			die( json_encode ( ["aaData" => $tabjson]) );
		}elseif($type == 'get_tree_config_mail'){
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data = $request->getPost ();
				$configs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTemplateMailConf' )->findBy ( ['idTemplate' => $id], [ ] );
				foreach ( $configs as $cf ) {
					$this->getEntityManager ()->remove ( $cf );
					$this->getEntityManager ()->flush ();
				}
				foreach($data as $profil => $config){
					foreach ($config as $c){
						$cf = new HdTemplateMailConf();
						$cf->setIdTemplate ( $id );
						$cf->setProfil( $profil );
						$cf->setTypeContact( $c );
						$this->getEntityManager ()->persist ( $cf );
						$this->getEntityManager ()->flush ();
						//var_dump($profil,$c);
					}
				}
				//var_dump($data);
				exit;
			}
			//die('test');
			$type_contacts = $this->getEntityManager()->getRepository('Admin\Entity\HdTypeContact')->findAll();
			
			$confMail = $this->getEntityManager()->getRepository('Admin\Entity\HdTemplateMailConf')->findBy(['idTemplate'=>$id]);
			$confHD = $confFrs = $confClt = [];
			foreach ($confMail as $c){
				if($c->getProfil() == 'HD')
					$confHD [] = $c->getTypeContact();
				elseif($c->getProfil() == 'Client')
					$confClt [] = $c->getTypeContact();
				elseif($c->getProfil() == 'Fournisseur')
					$confFrs [] = $c->getTypeContact();
			}
		
			$childHD = $childFrs = $childClt = [];
			foreach($type_contacts as $t){
				if($t->getIsHd() > 0)
					$childHD [] = array (
						'id' => $t->getCode(),
						'text' => $t->getLabel(),
						'state' => array("opened"=> true,"selected"=> (in_array($t->getCode(), $confHD))?true:false),//,"selected"=> true
						//'children' =>$child
					);
			}
	
			$jsonHD [] = array (
					'id' => 'HD[]',
					'text' => 'HD',
					'state' => array (
							"opened" => true
					),
					'children' => $childHD
			);
			foreach($type_contacts as $t){
				if($t->getIsFrs() > 0)
					$childFrs [] = array (
							'id' => $t->getCode(),
							'text' => $t->getLabel(),
							'state' => array("opened"=> true,"selected"=> (in_array($t->getCode(), $confFrs))?true:false),//,"selected"=> true
							//'children' =>$child
					);
			}
			$jsonFrs [] = array (
					'id' => 'Fournisseur[]',
					'text' => 'Fournisseur',
					'state' => array (
							"opened" => true
					),
					'children' => $childFrs
			);
			foreach($type_contacts as $t){
				if($t->getIsClt() > 0)
					$childClt [] = array (
							'id' => $t->getCode(),
							'text' => $t->getLabel(),
							'state' => array("opened"=> true,"selected"=> (in_array($t->getCode(), $confClt))?true:false),//,"selected"=> true
							//'children' =>$child
					);
			}
		$jsonClt [] = array (
					'id' => 'Client[]',
					'text' => 'Client',
					'state' => array (
							"opened" => true
					),
					'children' => $childClt
			);
			
			$viewModel->setVariables ( array (
					'idTemplate' => $id,
					'treeHD' => $jsonHD,
					'treeFrs' => $jsonFrs,
					'treeClt' => $jsonClt
			) )->setTerminal ( true );
			return $viewModel;
		}
		
		$viewModel->setVariables ( array (
				'idFacture' => $id
		) )->setTerminal ( true );
		return $viewModel;
	}
	
	public function dtCommandesFactureAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		$idFacture = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	
		
		$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $idFacture );
	
		$qb_commandes = $this->getEntityManager ()->createQueryBuilder ();
		$qb_commandes->select ( 'fc' )->from ( 'Admin\Entity\Job', 'fc' )->where ( 'fc.idfacture = :idFacture' )->setParameter ( 'idFacture', $idFacture )->orderBy ( 'fc.idjob', 'DESC' );
	
		$facture_commandes = $qb_commandes->getQuery ()->getResult ();
	
		$totalfacture = 0;
		$tabjson = array ();
		if($facture_commandes != null){
			foreach ( $facture_commandes as $c ) {
				$tabvalues = array ();
				$tabvalues [] = '';
				// <th>Commande</th>
				$tabvalues [] = '<a href="/commande/' . $c->getIdjob () . '"  style="color:#337ab7" target="_blank">'.$c->getJobnumber ().'</a>';
				// <th>Etat</th>
				$tabvalues [] = $c->getJobstatusid ()->getNamestatus ();
				// <th>Date état</th>
				$tabvalues [] = $c->getDateEtatCmd () != null ? $c->getDateEtatCmd ()->format ( 'd-m-Y H:i:s' ):'';
				// <th>Client</th>
				$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $c->getCustomerid () );
				$tabvalues [] = $customer != null ? $customer->getNamecustomer ():'';
				//$tabvalues [] = $c->getCustomerid ();
				// <th>Date validation</th>
				$tabvalues [] = $c->getBatdate () != null && $c->getBatdate ()->format ( 'Y' ) != '-0001' ? $c->getBatdate ()->format ( 'd-m-Y H:i:s' ):'';
				// <th>Prix de vente</th>
				$tabvalues [] = $c->getPrice();
				// <th>Prix d'achat</th>
				$tabvalues [] = $c->getPricefournisseur();
				$tabvalues [] = $c->getPricepao();
				// <th>Commission</th>
				$tabvalues [] = $c->getRevised() == 1 ?'<span class="badge badge-danger">'.$c->getPricecommission().'</span>':$c->getPricecommission();
				//Action
				$btn='';//'<a onclick="getCommandefromId(' . $c->getIdjob () . ')"  class="btn btn-xs blue filter-cancel" target="_blank"><i class="fa fa-search"> </i> Visualiser</a>';
					
				$tabvalues [] =$btn;
					
				if (count ( $c ) > 0) {
					$tabjson [] = $tabvalues;
				}
				
			}
	
		}else {
			$tabjson = array ();
		}
	
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function searchAction() {
		$num = $this->getEvent ()->getRouteMatch ()->getParam ( 'num' );
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$admin_tools = $this->AdminTools ();
		if($type == 'number'){
			echo "<br>Numero de telephone : $num <br><br>";
			if(strlen($num)<4)
				die("<br> Peut etre l'appel est en interne");
			$customer = '';
			$num=str_replace([' ','+'],'',$num);
			$num=str_replace(['O','o'],'0',$num);
			$number='';
			$nbr = 0;
			for($i=0;$i<strlen($num);$i++){
				$number .= $num[$i].'%';
			}
			// var_dump($number);exit;
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ('c')->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.phone LIKE :phone' )->setParameter ( 'phone', '%'.$number );
			$customers = $qb->getQuery ()->getResult ();
			$nbr = count($customers);
			if($customers != null && count($customers)==1){
				return $this->redirect()->toRoute('fiche_client', array(
						'id' => $customers[0]->getIdcustomer()
				));
			}elseif(count($customers)>1){
				$html='<table style="width:70%" border="1">';
				$html .= '<tr><th>Client</th><th>Charge d\'affaires</th><th>Telephone</th><th>Lien vers la fiche client</th></tr>';
				foreach($customers as $c){
					$representative = $this->getEntityManager ()->getRepository ( 'Admin\Entity\representative' )->findBy(['representativecode'=>$c->getRepresentative()]);
					$repName = $representative != null ? $representative[0]->getRepresentativename():'';
					$html .="<tr><td>".$c->getNamecustomer()."</td><td>".$repName."</td><td>".$c->getPhone()."</td><td><a href='/fiche_client/".$c->getIdcustomer()."' target='blank'>Fiche client</a></td></tr>";
				}
				$html .='</table>';
				echo $html;
			}else{
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ('c')->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.phone LIKE :phone' )->orWhere ( 'c.mobile LIKE :phone' )->orWhere ( 'c.fax LIKE :phone' )->setParameter ( 'phone', '%'.$number );
				$contacts = $qb->getQuery ()->getResult ();
				$nbr = count($contacts);
				if($contacts != null && count($contacts)==1 && $contacts[0]->getCustomerid() != null){
					return $this->redirect()->toRoute('fiche_client', array(
							'id' => $contacts[0]->getCustomerid(),
							'contact'=> $contacts[0]->getIdcontact()
					));
				}elseif(count($contacts)>1){
					$html = '<table style="width:70%" border="1">';
					$html .= '<tr><th>Contact</th><th>Charge d\'affaires</th><th>Telephone - Portable - Fax</th><th>Lien vers la fiche client</th></tr>';
					foreach($contacts as $c){
						$customer = $c->getCustomerid() != null ? $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $c->getCustomerid() ):null;
						$representative = $customer != null ? $this->getEntityManager ()->getRepository ( 'Admin\Entity\representative' )->findBy(['representativecode'=>$customer->getRepresentative()]):'';
						$repName = $representative != null ? $representative[0]->getRepresentativename():'';
						$custName = $c->getGendercontact().' '.$c->getFirstname().' '.$c->getLastname().' '.$c->getEmailcontact();
						$link = $customer!=null ?"<a href='/fiche_client/".$customer->getIdcustomer()."' target='blank'>Fiche client</a>":"";
						$phone = $c->getPhone().' - '.$c->getMobile().' - '.$c->getFax();
						$html .="<tr><td>".$custName."</td><td>".$repName."</td><td>".$phone."</td><td>".$link."</td></tr>";
					}
					$html .='</table>';
					echo $html;
				}else{
					echo 'Pas de client';
				}
				
			}
			echo '<br><br>';
			$success = true;
			$response = ['success' => $success,'phoneNumber'=>$num,'nbr'=>$nbr];
			die( json_encode ( $response ));
		}elseif($type == 'global'){
			$request = $this->getRequest ();
			$msg='<table>';$success = true;
			if ($request->isPost ()) {
				// $qb = $this->getEntityManager ()->createQueryBuilder ();
				$filtre = $request->getPost ();
				// var_dump($filtre);exit;
				if (isset ( $filtre ['search_value'] ) && isset ( $filtre ['module'] )) {
					$filtre ['search_value'] = trim($filtre ['search_value']);
					if(is_numeric($filtre ['search_value'])){
						$num=str_replace([' ','+'],'',$filtre ['search_value']);
						$num=str_replace(['O','o'],'0',$num);
						$number='';
						$nbr = 0;
						for($i=0;$i<strlen($num);$i++){
							$number .= $num[$i].'%';
						}
						$filtre ['search_value'] = $number;
					}
					if($filtre['module']=='Customer'){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q' )->from ( 'Admin\Entity\Customer', 'q' );
						$qb->where ( 'q.namecustomer LIKE :search OR q.intraprintcode LIKE :search OR q.phone LIKE :search OR q.fax LIKE :search OR q.city LIKE :search OR q.siret LIKE :search OR q.emailprincipal like :search' )
							->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
						$result = $qb->getQuery ()->getResult ();
						foreach($result as $r){
							$rep = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Representative' )->findBy ( ['representativecode' => $r->getRepresentative()] );
							$commercial = $rep != null ? explode(' ',$rep[0]->getRepresentativename())[0]:'';
							$msg .= "<tr><td style='padding-right: 30px;'><a target='_blank' href='/fiche_client/".$r->getIdcustomer()."' style='color: #337ab7;' data-toggle='tooltip' title='".$r->getNamecustomer()."'>".$r->getNamecustomer()."</a></td><td> ** $commercial</td></tr>";
						}
						
					}elseif($filtre['module']=='Contact'){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q' )->from ( 'Admin\Entity\Contact', 'q' );
						$qb->where ( 'q.lastname LIKE :search OR q.firstname LIKE :search OR q.emailcontact LIKE :search OR q.phone LIKE :search OR q.mobile LIKE :search OR q.fax LIKE :search OR q.city LIKE :search' )
							->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
						$result = $qb->getQuery ()->getResult ();
						// var_dump(count($result));
						if($result==null){
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'q' )->from ( 'Admin\Entity\Contact', 'q' );
							$qb->leftJoin('Admin\Entity\Customer','c',\Doctrine\ORM\Query\Expr\Join::WITH,'c.idcustomer = q.customerid');
							$qb->where ( 'c.namecustomer LIKE :search OR c.intraprintcode LIKE :search' )
							->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
							$result = $qb->getQuery ()->getResult ();
						}
						foreach($result as $r){
							$custLink="";
							if($r->getCustomerid() != null){
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $r->getCustomerid());
								$rep = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Representative' )->findBy ( ['representativecode' => $customer->getRepresentative()] );
								$commercial = $rep != null ? explode(' ',$rep[0]->getRepresentativename())[0]:'';
								$custLink = " ** <a target='_blank' href='/fiche_client/".$customer->getIdcustomer()."' style='color: #337ab7;' data-toggle='tooltip' title='".$customer->getNamecustomer()."'>".$customer->getNamecustomer()."</a>";
							}
							
							$msg .= "<tr><td>".$r->getfirstname().' '.$r->getlastname()."</td><td> ** ".$r->getEmailcontact()."</td><td> ** ".$r->getPhone()."</td><td> ** ".$r->getMobile()."</td><td> ** $commercial</td><td>".$custLink."</td></tr>";
						}
					}elseif($filtre['module']=='HdQuote'){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' );
						$qb->where ( 'q.quotenumber LIKE :search OR q.quotetitle LIKE :search OR q.quantity LIKE :search OR q.emailcontact LIKE :search OR q.telcontact LIKE :search OR q.mobilecontact LIKE :search' )
						->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
						$result = $qb->getQuery ()->getResult ();
						//				var_dump(count($result));
						if($result==null){
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'q' )->from ( 'Admin\Entity\HdQuote', 'q' );
							$qb->leftJoin('Admin\Entity\Customer','c',\Doctrine\ORM\Query\Expr\Join::WITH,'c.idcustomer = q.idfkclient');
							// $qb->leftJoin('Admin\Entity\Contact','ct',\Doctrine\ORM\Query\Expr\Join::WITH,'c.idcustomer = q.idfkcontact');
							$qb->where ( 'c.namecustomer LIKE :search OR c.intraprintcode LIKE :search')// OR ct.lastname LIKE :search OR ct.firstname LIKE :search' )
							->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
							$result = $qb->getQuery ()->getResult ();
						}
						foreach($result as $r){
							$custLink="";
							if($r->getIdfkclient() != null){
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $r->getIdfkclient());
								$custLink = " ** <a target='_blank' href='/fiche_client/".$customer->getIdcustomer()."' style='color: #337ab7;' data-toggle='tooltip' title='".$customer->getNamecustomer()."'>".$customer->getNamecustomer()."</a>";
							}
								
							$msg .= "<tr><td><a  target='_blank' href='/edit_devis/".$r->getId()."' style='color: #337ab7;'>".$r->getQuotenumber()."</a></td><td> ** ".$r->getQuotetitle()."</td><td> ** ".$r->getQuantity()."</td><td>".$custLink."</td></tr>";
						}
					}elseif($filtre['module']=='Job'){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q' )->from ( 'Admin\Entity\Job', 'q' );
						$qb->where ( 'q.jobnumber LIKE :search OR q.title LIKE :search OR q.product LIKE :search OR q.quantity LIKE :search OR q.date LIKE :search OR q.price LIKE :search OR q.pricefournisseur LIKE :search' )
						->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
						$result = $qb->getQuery ()->getResult ();
						//				var_dump(count($result));
						if($result==null){
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'q' )->from ( 'Admin\Entity\Job', 'q' );
							$qb->leftJoin('Admin\Entity\Customer','c',\Doctrine\ORM\Query\Expr\Join::WITH,'c.idcustomer = q.customerid');
							// $qb->leftJoin('Admin\Entity\Contact','ct',\Doctrine\ORM\Query\Expr\Join::WITH,'c.idcustomer = q.idfkcontact');
							$qb->where ( 'c.namecustomer LIKE :search OR c.intraprintcode LIKE :search')// OR ct.lastname LIKE :search OR ct.firstname LIKE :search' )
							->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
							$result = $qb->getQuery ()->getResult ();
						}
						foreach($result as $r){
							$custLink="";
							if($r->getCustomerid() != null){
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $r->getCustomerid());
								$custLink = " ** <a target='_blank' href='/fiche_client/".$customer->getIdcustomer()."' style='color: #337ab7;' data-toggle='tooltip' title='".$customer->getNamecustomer()."'>".$customer->getNamecustomer()."</a>";
							}
								
							$msg .= "<tr><td><a  target='_blank' href='/commande/".$r->getIdjob()."' style='color: #337ab7;'>".$r->getJobnumber()."</a></td><td> ** ".$r->getTitle()."</td><td> ** ".$r->getProduct()."</td><td> ** ".$r->getQuantity()."</td><td>".$custLink."</td></tr>";
						}
					}elseif($filtre['module']=='HdSupplier'){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' );
						$qb->where ( 's.name LIKE :search OR s.code LIKE :search OR s.lastnamecontact LIKE :search OR s.firstnamecontact LIKE :search OR s.emailcontact LIKE :search OR s.tel LIKE :search OR s.fax LIKE :search' )
						->setParameter ( 'search', '%'.$filtre ['search_value'].'%' );
						$result = $qb->getQuery ()->getResult ();
						foreach($result as $r){
							$btnAutoLogin='';
							$idUser = $admin_tools->checkUserSupplierByEmailOrIdContact ( $r->getId(), $r->getEmailcontact(), 0 );
							if ($idUser>0 && $loggedUser->getRankuser () == 3){
								$user=$this->getEntityManager ()->find ( 'Admin\Entity\User', $idUser );
										// if ($user->getTokenbat()==md5($idUser)){
								$btnAutoLogin = "<a href='$domaine/auto_login/" . $user->getTokenbat() . "/0' class='btn default red btn-xs pull-right' target='_incognito'> <i class='fa fa-sign-in'></i></a>";
										// }
							}
							$msg .= "<tr><td><a  target='_blank' href='/fournisseur/".$r->getId()."' style='color: #337ab7;'>".$r->getName()."</a></td><td> ** ".$r->getTel()."</td><td> ** ".$r->getEmailcontact()."</td><td> ** (Fax)".$r->getFax()."</td><td> ** $btnAutoLogin</td></tr>";
						}
					}
					// if(count($result)>2){
					$msg .='</table>';
					$msg = '<button type="button" class="btn btn-circle btn-xs red popovers" id="resultSearch"  data-container="body" data-trigger="click" data-html="true"  data-placement="bottom"  data-content="<b>Résultat de la recherche :</b><br>' . $msg . '"><i class="fa fa-building-o" style=""></i></button>';
					// }
					// var_dump(count($result),$result[0]->getIdcontact(),$result[1]->getIdcontact(),$result[2]->getIdcontact(),$result[3]->getIdcontact(),$result[4]->getIdcontact());die('Fin 2');
				}
			}
			$response = ['success' => $success,'msg'=>$msg];
			die( json_encode ( $response ));
		}
		die('Fin');
	}
	
	public function setActionAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($type == 'search_number'){
			$customer = '';
			$id=str_replace(' ','%',$id);
			$id=str_replace('O','0',$id);
			/*	$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ('c')->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.phone LIKE :phone' )->setParameter ( 'phone', 'C'.$nomClient[0].'%' )->orderBy('c.intraprintcode','DESC');
				$allCustomers = $qb->getQuery ()->getResult ();
			*/	
			$success = true;
			$response = ['success' => $success,'phoneNumber'=>$id];
			die( json_encode ( $response ));
		}
		if($loggedUser == NULL || ($loggedUser != NULL && $loggedUser->getRankuser() != 3))
			return $this->redirect ()->toRoute ( "login" );
		
		$success = false;
		$config = $this->getServiceLocator ()->get ( 'config' );
		$dev1_mail = $config ['mail_config'] ['dev1_mail'];
		$path_depot_pdf_facture = $config ['module_config'] ['path_depot_pdf_facture'];
		$dNow = new \DateTime ();
		$admin_tools = $this->AdminTools ();
		if($type == 'delete_invoice'){
			$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			$cmds = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['idfacture' => $facture->getId()]);
			//var_dump(count($cmds));
			$jobStatus = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', 4 );
			foreach($cmds as $c){
				$c->setJobstatusid($jobStatus);
				$c->setIdfacture(null);
				$this->getEntityManager ()->persist ( $c );
				$this->getEntityManager ()->flush ();
			}
			$lignes = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureLigne')->findBy(['idfacture' => $facture->getId()]);
			//var_dump(count($cmds));
			foreach($lignes as $l){
				$this->getEntityManager ()->remove ( $l );
				$this->getEntityManager ()->flush ();
			}
			$typeIndex = $facture->getIsdevconnect()?'FACTURE DVC':'FACTURE';
			$numFacture = $admin_tools->getIndexNumber($typeIndex);
			if($facture->getNumfacture() == 'F'.($numFacture['number']-1)){
				$admin_tools->setIndexNumber(($numFacture['indice']-2),$typeIndex);
			}
			// var_dump($numFacture,$facture->getNumfacture(),'F'.($numFacture['number']-1),$facture->getNumfacture() == 'F'.($numFacture['number']-1),($numFacture['indice']-1));exit;
			$this->getEntityManager ()->remove ( $facture );
			$this->getEntityManager ()->flush ();
			$success = true;
			$response = ['success' => $success];
		}elseif($type == 'envoi_mail'){
			$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			$templates = $this->getEntityManager()->getRepository('Admin\Entity\HdTemplateEmail')->findBy(['typeEmail'=>'MAIL_ENVOI_FACTURE']);
			
			// error_log("send mail update bat");
			// if($contact!=null){
				$contact = $facture->getIdsupplier();
				$nomcontact=$contact != null ? $contact->getGendercontact().' '.$contact->getFirstnamecontact(). ' '.$contact->getLastnamecontact():'';
				// error_log("nomcontact".$contact->getGenderContact().' '.$contact->getFirstname(). ' '.$contact->getLastname());
				// error_log("mail contact".$contact->getEmailcontact());
				
				$mail_to_array[]=$dev1_mail;//$contact->getEmailcontact();
				$mail_bcc_array[]=$dev1_mail;
				// $mail_bcc_array[]="alafai@havetdigital.fr";$mail_bcc_array[]="mhidaoui@havetdigital.fr";
				 
				// $template="template_mail";
				// $from_mail="Support@havetdigital.fr";
				$date_send=new \DateTime();
				$qb_commandes = $this->getEntityManager ()->createQueryBuilder ();
				$qb_commandes->select ( 'fc' )->from ( 'Admin\Entity\Job', 'fc' )->where ( 'fc.idfacture = :idFacture' )->setParameter ( 'idFacture', $id )->orderBy ( 'fc.idjob', 'DESC' );
				$jobs = $qb_commandes->getQuery ()->getResult ();
				
				$tabfacture = '<table class="items"><thead><tr><th>Client</th><th>N° commande</th><th>Date</th><th style="width: 18%;text-align: right;">Montant</th></tr></thead><tbody>';
				$idCustomer=0;
				foreach($jobs as $j){
					if($idCustomer == $j->getCustomerid ()){
						$nameCustomer='';
					}else{
						$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $j->getCustomerid () );
						$nameCustomer=$customer != null ? $customer->getNamecustomer ():'';
						$idCustomer = $j->getCustomerid ();
					}
					$dateCmd = $j->getDate() != null ? $j->getDate()->format('d/m/Y'):'';
					$tabfacture .= '<tr><td>' .$nameCustomer . '</td><td>' . $j->getJobnumber() . '</td><td>' . $dateCmd . '</td><td align="right">' . number_format($j->getPricecommission(), 2, '.', ',') . '&euro;</td></tr>';
				}
				
				$tabfacture .=	'<tr class="total total-big">
							<td colspan="3" class="total_label">TOTAL TTC</td>
							<td style="text-align: right;"><strong>'.number_format($facture->getMontantttc(), 2, '.', ',').' &euro;</strong></td>
						</tr>';//($sousTotal + $penalite + 40.00)
				//	$tabfacture .= '<tr><td></td><td></td><td></td><th>TOTAL</th><th align="right">' . number_format($total, 2, '.', ',') . '&euro;</th></tr>';
				$tabfacture .= '</tbody></table>';
				
				// error_log("send mail");
				// error_log(print_r($data,true));
				if($templates != null){
					$template = $templates[0];
					$mail_subject=str_replace('{{NUM_FACTURE}}', $facture->getNumfacture(), $template->getSubjectEmail());//"My Havet digital : Facture n° " .$facture->getNumfacture();
					$body_mail=$template->getContentEmail();
					$body_mail=str_replace('{{LISTE_COMMANDES}}', $tabfacture, $body_mail);
					$body_mail=str_replace('{{TOTAL_TTC}}', number_format($facture->getMontantttc(), 2, '.', ','), $body_mail);
					$body_mail=str_replace('{{NOM_CONTACT}}', $nomcontact, $body_mail);
					$body_mail=str_replace('{{TITRE}}', $mail_subject, $body_mail);
					$body_mail=str_replace('{{header_mail_img}}', $template->getUrlImage(), $body_mail);
				}
				$data=array(
						'body_mail'=>$body_mail,
						'titre_mail'=>$mail_subject,
						// 'body'=>$tabfacture,
						// 'totalttc'=>number_format($facture->getMontantttc(), 2, '.', ','),
						// 					'url_cmd'=>$domaine.'/auto_login/'.$user->getTokenbat().'/'.$job->getIdjob(),
						// 'nomcontact'=>(($nomcontact!=null)?$nomcontact:"--"),
						// 					'datetraitement'=>$date_send,
						// 					'usertraitement'=>$loggedUser->getGenderuser().' '.$loggedUser->getFirstnameuser() .' '.$loggedUser->getLastnameuser() .'('.$loggedUser->getEmailuser().')'
				
				);
				$attachement = null;
				$pdf_name = "Facture-" . $facture->getNumfacture() . ".pdf";
				$attachement = $path_depot_pdf_facture . '\\' . $pdf_name;
				$tool_send_mail=false;
				var_dump($attachement);
				if (file_exists ( $attachement )) {
					$tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,"template_mail",$data,$attachement);
				}
				
			
				//end mail
				if($tool_send_mail){
					$success = true;
					$content_mail="notification : mail de facturation a été envoyé avec succès";
					// error_log("Content ".$content_mail);
				}else{
					$content_mail="notification : Erreur d\'envoi de mail";
					// error_log("Content ".$content_mail);
				}
				// STOCKER LE MAIL HD_HISTORY_MAIL
				$data_history_mail = array (
						'from_mail' => 'ne-pas-repondre@havetdigital.fr',
						'type_mail' => 'MAIL_ENVOI_FACTURE',
						'Content_mail' => $body_mail,
						'IdFacture' => $facture,
						'Subject_mail' => $mail_subject,
						'SendDate' => new \DateTime (),
						'SendState' => ($success) ? 1 : 0,
						'RecipientMail' => implode ( ",", $mail_to_array )
				);
				$admin_tools->manageMailhisrorique ( $data_history_mail );
				$response = ['success' => $success];
		}elseif($type == 'edit_inv_num'){
			$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			$request = $this->getRequest ();
			$success = $changed = $msg = false;
			$typeIndex = $facture->getIsdevconnect()?'FACTURE DVC':'FACTURE';
			$numFacture = $admin_tools->getIndexNumber($typeIndex);
			//var_dump($numFacture["number"]);exit;
			if ($request->isPost ()) {
				$data = $request->getPost ();
				$num = $data["inv_num"];//substr($data["inv_num"],1);
				
				if($numFacture["number"] <= substr($num,1)){
					$msg = "<span class='badge badge-danger'>Numéro voulu n'est pas encore présent dans l'annuaire des factures</span>";
				}elseif(strlen($num) === 11){
					$factures = $this->getEntityManager()->getRepository('Admin\Entity\HdFacture')->findBy(['numfacture'=>$num,'isdevconnect'=>$facture->getIsdevconnect()],[]);
					if($factures != null && $factures[0]->getId() != $id){
						if($data["permute"] == 1){
							$factures[0]->setNumfacture($facture->getNumfacture());
							$this->getEntityManager ()->persist ( $factures[0] );
							$this->getEntityManager ()->flush ();
							
							$facture->setNumfacture($num);
							$this->getEntityManager ()->persist ( $facture );
							$this->getEntityManager ()->flush ();
							$success = true;
							$msg = "<span class='badge badge-success'>Modifié avec succès</span>";
						}else{
							$changed = true;
							$msg='Le numéro de facture saisie appartient à une autre facture. Voulez-vous permuter les numéros de ces deux factures ?';
						}
					}else{
						$facture->setNumfacture($num);
						$this->getEntityManager ()->persist ( $facture );
						$this->getEntityManager ()->flush ();
						$success = true;
						$msg = "<span class='badge badge-success'>Modifié avec succès</span>";
					}
					//var_dump(strlen($num));
				}else{
					$msg = "<span class='badge badge-danger'>Numéro invalide. Trop long !</span>";
				}
			}
			$response = ['success' => $success,'changed' => $changed,'msg'=>$msg,'numFacture'=>$num];
		}elseif($type == 'add_inv_ligne'){
			$facture = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$success = true;
				$montantTTC = $facture->getMontantttc();
				$TVA = $facture->getTva();
				$data = $request->getPost ();
				// var_dump($data);exit;
				if(isset($data["txt_facture"]) || isset($data["titre_facture"])){
					 $facture->setTextefacture($data["txt_facture"]);//lcfirst(
					 $facture->setTxttitrefacture($data["titre_facture"]);
				}elseif(isset($data["new_fact_client"])){
				    if($data["new_fact_client"] != null){
				        $customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $data["new_fact_client"] );
				    }else{
				        $cmd = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['idfacture'=>$id]);
				        if($cmd != null){
				            $customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $cmd[0]->getCustomerid());
				        }elseif($facture->getIdJob()!=null){
				            $cmd = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $facture->getIdJob());
				            $customer = $cmd != null ? $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $cmd->getCustomerid()):null;
				        }
				    }
				    $facture->setIdCustomer($customer);
				    $facture->setIdsupplier(null);
				    $facture->setType ( 'client' );
				}elseif(isset($data["val_frs"])){
					$supplier = $this->getEntityManager ()->find ( 'Admin\Entity\HdSupplier', $data["val_frs"] );
					if($supplier != null && $montantTTC <= 0){
					    $facture->setIdsupplier ( $supplier );
					    $facture->setIdCustomer(null);
					    $facture->setType ( 'fournisseur' );
					}
				}elseif(isset($data["description"])){
					$facture->setDescription ( $data["description"] );
				}elseif(isset($data["new_mht"])){
				    $montant = $data["new_mht"];
				    $montantTVA = $montant * ( $facture->getTva() / 100 );//$admin_tools::TVA;
				    $facture->setMontanttva($montantTVA);
				    $facture->setMontantht($montant);
				    $montantTTC = $montant + $montantTVA;
				    $facture->setMontantttc($montantTTC);
				}elseif(isset($data["new_tva"])){
					$montant = $facture->getMontantht();
					$montantTVA = $montant * ( $data["new_tva"] / 100 );//$admin_tools::TVA;
					$facture->setMontanttva($montantTVA);
					$montantTTC = $montant + $montantTVA;
					$facture->setMontantttc($montantTTC);
					$facture->setTva($data["new_tva"]);
					$TVA = $facture->getTva();
					// var_dump($montant,$data["new_tva"],$montantTVA,$montantTTC);exit;
				}elseif(isset($data["CompanyName"])){
					// $txtAddress = $data["CompanyName"]."\n".$data["ContactName"]."\n".$data["Address1"]."\n".$data["Address2"]."\n";
					$txtAddress = isset($data["CompanyName"]) && $data["CompanyName"]!=null?$data["CompanyName"]."\n":'';
					$txtAddress .= isset($data["ContactName"]) && $data["ContactName"]!=null?$data["ContactName"]."\n":'';
					$txtAddress .= isset($data["Address1"]) && $data["Address1"]!=null?$data["Address1"]."\n":'';
					$txtAddress .= isset($data["Address2"]) && $data["Address2"]!=null?$data["Address2"]."\n":'';
					$txtAddress .= isset($data["Address3"]) && $data["Address3"]!=null?$data["Address3"]."\n":'';
					$txtAddress .= isset($data["Address4"]) && $data["Address4"]!=null?$data["Address4"]."\n":'';
					$facture->setTxtadressfacturation($txtAddress);
					// $facture->setIdsupplier(null);
					// var_dump($txtAddress);exit;
				}else{
					$ligne = new HdFactureLigne();
					$ligne->setDescription($data['desc']);
					isset($data['montant'])?$ligne->setMontant($data['montant']):'';
					$ligne->setDate(new \DateTime());
					$ligne->setIdfacture($facture);
					$this->getEntityManager ()->persist ( $ligne );
					$this->getEntityManager ()->flush ();
					
					$montant = $facture->getMontantht() + $data['montant'];
					$facture->setMontantht($montant);
					
					$montantTVA = $montant * ( $facture->getTva() / 100 );//$admin_tools::TVA;
					$facture->setMontanttva($montantTVA);
					$montantTTC = $montant + $montantTVA;
					$facture->setMontantttc($montantTTC);
				}
				$this->getEntityManager ()->persist ( $facture );
				$this->getEntityManager ()->flush ();
			}
			$response = ['success' => $success,'montant' => $montantTTC,'tva'=>$TVA];
		}elseif($type == 'delete_inv_ligne'){
			$ligne = $this->getEntityManager ()->find ( 'Admin\Entity\HdFactureLigne', $id );
			$facture = $ligne->getIdfacture();
			$TVA = $facture->getTva();
			
			$montant = $ligne->getIdfacture()->getMontantht() - $ligne->getMontant();
			$montantTVA = $montant * ( $facture->getTva() / 100 );//$admin_tools::TVA;
			$montantTTC = $montant + $montantTVA;
			
			$facture->setMontantht($montant);
			$facture->setMontantttc($montantTTC);
			$facture->setMontanttva($montantTVA);
			$this->getEntityManager ()->persist ( $facture );
			$this->getEntityManager ()->flush ();
			
			$this->getEntityManager ()->remove ( $ligne );
			$this->getEntityManager ()->flush ();
			$success = true;
			$response = ['success' => $success,'montant' => $montantTTC,'tva'=>$TVA];
		}elseif($type == 'generate_inv'){
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdFacture', $id );
			// create new PDF document
			// $pdf = new \TCPDF( PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false );
			$pdf = new \Admin\Tools\TcPdfTools ( PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false );
			$pdf->setIsFooterInvoice(1);
			$facture_id = $d->getId();

			$response = file_get_contents("https://task.havetdigital.fr/tasks/get-bank.php?facture_id=$facture_id");
			$data = json_decode($response, true);
			$isIaWeb = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';
			
			$pdf->setIsDevConnect($d->getIsdevconnect() && $isIaWeb == 1);
			// if($d->getIsdevconnect() == '0'){
			// 	$pdf->setIsDevConnect($d->getIsdevconnect());
			// } else {
			// 	if($d->getIsdevconnect() == '1' && $isIaWeb == '0'){
			// 		$pdf->setIsDevConnect($d->getIsdevconnect());
			// 	} else {

			// 	}
				
			// }
			// set document information
			$pdf->SetCreator ( PDF_CREATOR );
			$pdf->SetAuthor ( 'Havet Digital' );
			$pdf->SetTitle ( 'FACTURE' );
			$pdf->SetSubject ( 'FACTURE' );
			$pdf->SetKeywords ( 'FACTURE' );
			//$pdf->SetPrintFooter(false);
			// set default header data
			$pdf->SetHeaderData ( PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING );
			
			// set header and footer fonts
			$pdf->setHeaderFont ( Array (
					PDF_FONT_NAME_MAIN,
					'',
					PDF_FONT_SIZE_MAIN
					) );
			$pdf->setFooterFont ( Array (
					PDF_FONT_NAME_DATA,
					'',
					PDF_FONT_SIZE_DATA
					) );
			
			// set default monospaced font
			$pdf->SetDefaultMonospacedFont ( PDF_FONT_MONOSPACED );
			$PDF_MARGIN_TOP = 55;
			// set margins
			// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetMargins ( PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT );
			$pdf->SetHeaderMargin ( PDF_MARGIN_HEADER );
			$pdf->SetFooterMargin ( PDF_MARGIN_FOOTER );
			
			// set auto page breaks
			$pdf->SetAutoPageBreak ( TRUE, PDF_MARGIN_BOTTOM );
			
			// set image scale factor
			$pdf->setImageScale ( PDF_IMAGE_SCALE_RATIO );
			
			// set some language-dependent strings (optional)
			if (@file_exists ( dirname ( __FILE__ ) . '/lang/eng.php' )) {
				require_once (dirname ( __FILE__ ) . '/lang/eng.php');
				$pdf->setLanguageArray ( $l );
			}
			
			// ---------------------------------------------------------
			
			// set font
			$fontname = 'markpro';
			$pdf->SetFont ( $fontname, '', 11 );
			
			// add a page
			$pdf->AddPage ();
			
			// set some text for example
			$txtClient = $nameSupplier = $nameContact = $address = $cpCity = $tvaFrs = $ice = '';
			$delai = 0;
			if ($d->getTxtadressfacturation() != null) {
				$txtClient = $d->getTxtadressfacturation();
			}elseif ($d->getIdCustomer ()){
				$cust = $d->getIdCustomer ();
				$nameSupplier = $cust->getNamecustomer();
				$nameContact = $cust->getNameContactFacturation()!=null?"\n" . $cust->getNameContactFacturation():'';
				//				$nameContact = $nameContact!=null?$nameContact:$cust->getGenderContactFacturation().'. '.$cust->getFirstnameContactFacturation().' '.$cust->getLastnameContactFacturation();
				$address = $cust->getAdresse()!=null? "\n".$cust->getAdresse():'';
				$cpCity = ($cust->getZipcode() !=null || $cust->getCity() != null) ? "\n".$cust->getZipcode() .' '. $cust->getCity():'';
				$country = $cust->getCountry() != null ? "\n".$cust->getCountry():'';
				$facture_id = $d->getId();

				$response = file_get_contents("https://task.havetdigital.fr/tasks/get-bank.php?facture_id=$facture_id");
				$data = json_decode($response, true);
				$isIaWeb = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';

				$ice = ($cust->getSiret() != null && (($d->getIsdevconnect() == '1' && $isIaWeb == '1'))) ? "\nICE ".$cust->getSiret():'';
				//		$tvaFrs = strtolower($d->getIdsupplier ()->getCountry()) == 'belgique' ? 'TVA '.$d->getIdsupplier ()->getTva() : '';
				$txtClient = $nameSupplier. $ice . $nameContact . $address  . $cpCity. $country;//. $d->getEmailcontact();
				//		$config = $this->getEntityManager()->getRepository('Admin\Entity\HdConfCommission')->findBy(['idsupplier' => $d->getIdsupplier ()->getId()]);
				$delai = 0;//$config != null ? $config[0]->getDelaipaiement():0;
			}elseif ($d->getIdsupplier ()){
				if($d->getIsdevconnect()){
					$rsJob = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['idfacture'=>$d->getId()],[]);
					if($d->getIdJob()!=null){
						$rsJob=[];
						$ids = explode('-',$d->getIdJob());
						foreach($ids as $i){
							$rsJob[]=$this->getEntityManager ()->find ( 'Admin\Entity\Job', $i );
						}
					}
					if($rsJob!=null){
						$cust = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $rsJob[0]->getCustomerid () );
						$nameSupplier = $cust->getNamecustomer();
						$nameContact = $cust->getNameContactFacturation();
						// $nameContact = $nameContact!=null?$nameContact:$cust->getGenderContactFacturation().'. '.$cust->getFirstnameContactFacturation().' '.$cust->getLastnameContactFacturation();
						$address = $cust->getAdresse();
						$cpCity = $cust->getZipcode() .' '. $cust->getCity();
						$country = $cust->getCountry();
						// $tvaFrs = strtolower($d->getIdsupplier ()->getCountry()) == 'belgique' ? 'TVA '.$d->getIdsupplier ()->getTva() : '';
						$txtClient = $nameSupplier . "\n" . $nameContact . "\n" . $address . "\n" . $cpCity."\n". $country."\n". $tvaFrs;//. $d->getEmailcontact();
						// $config = $this->getEntityManager()->getRepository('Admin\Entity\HdConfCommission')->findBy(['idsupplier' => $d->getIdsupplier ()->getId()]);
						$delai = 0;//$config != null ? $config[0]->getDelaipaiement():0;
					}
				}else{
					$nameSupplier = $d->getIdsupplier ()->getName();
					$nameContact = $d->getIdsupplier ()->getGendercontact().'. '.$d->getIdsupplier ()->getFirstnamecontact().' '.$d->getIdsupplier ()->getLastnamecontact();
					$address = $d->getIdsupplier ()->getAdressone();
					$cpCity = $d->getIdsupplier ()->getZipcode() .' '. $d->getIdsupplier ()->getCity();
					$tvaFrs = strtolower($d->getIdsupplier ()->getCountry()) == 'belgique' ? 'TVA '.$d->getIdsupplier ()->getTva() : '';
					$txtClient = $nameSupplier . "\n" . $nameContact . "\n" . $address . "\n" . $cpCity."\n". $tvaFrs;//. $d->getEmailcontact();
					$config = $this->getEntityManager()->getRepository('Admin\Entity\HdConfCommission')->findBy(['idsupplier' => $d->getIdsupplier ()->getId()]);
					$delai = $config != null ? $config[0]->getDelaipaiement():0;
				}
			}
			
			$qte='560';//$d->getQuantity();
			$prix='12000';//$d->getPrixpropose();
			$txtPrix = 'PRIX HT POUR '.$qte.' ex ' . "\n" . $prix.' €';
			
			// Multicell test
			// $pdf->MultiCell ( 60, 5, $txtClient, 0, 'L', 0, 0, '', '', true );
			
			// set color for background
			// $pdf->SetFillColor ( 5, 7, 8 );
			// $pdf->SetTextColor ( 255, 255, 255 );
			
			// Fit text on cell by reducing font size
			$pdf->MultiCell ( 55, 1, $txtClient, 0, '', 0, 1, 140, 60, true, 0, false, true, 20, 'M', true );
			
			// print a block of text using Write()
			// $pdf->Write(0, $txt, '', 0, 'C', true, 0, false, false, 0);
			
			$pdf->SetTextColor ( 5, 7, 8 );
			
			$txtDate = 'À LESQUIN LE '.$d->getDatecreation()->format('d/m/Y');//$dNow->format('d/m/Y');
			if($d->getIsdevconnect()){
				$txtDate = 'À MARRAKECH LE '.$d->getDatecreation()->format('d/m/Y');//$dNow->format('d/m/Y');
			}
			$pdf->MultiCell ( 70, 5, $txtDate, 0, 'L', 0, 0, 130, 85, true );
			
			$pdf->SetFont ( $fontname, 'B', 15 );
			$txtF = $d->getMontantttc() > 0 ? 'Facture':'Avoir';
			$txtNfacture = $txtF.' N° '.$d->getNumfacture();//.$d->getQuotenumber().'/'.$d->getvarnumber();
			$pdf->MultiCell ( 70, 5, $txtNfacture, 0, 'L', 0, 1, '', 55, true, 1 );
			$pdf->SetFont ( $fontname, '', 12 );
			
			$txthh = $d->getMontantttc() > 0 ? "FACTURE D'HONORAIRES" : "RÉGULARISATION SUR FACTURE D'HONORAIRES";
			if($d->getIsdevconnect()){
				$txthh = "FACTURE DE PRESTATION DE SERVICES";
			}
			$txthh = $d->getIdCustomer()!=null?'FACTURE':$txthh;
			$txthh = $d->getTxttitrefacture()!=null?$d->getTxttitrefacture():$txthh;
			$pdf->SetFont ( '', 'U', 12 );
			$pdf->MultiCell ( 0, 0, $txthh, 0, 'L', 0, 0, '', 90, true );
			$pdf->SetFont ( $fontname, '', 11 );
			$monnaie = 'Euros';
			$symMonnaie='&euro;';
			if($d->getIsmontantdh()){
				$monnaie = 'Dirhams';
				$symMonnaie='DH';
			}
			if ($d->getIsdevconnect() == 0) { 
			} else if( $d->getIsdevconnect() == 1) {
				$isIaWeb_ = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';
				$isIaWebDH_ = ($response !== false && isset($data['isIaWebDH'])) ? $data['isIaWebDH'] : '0';
				if($isIaWeb_ == 0) {
				} else {
					if($isIaWebDH_ == '1'){
						$monnaie = 'Dirhams';
						$symMonnaie = 'Dh';
					}
				}
			}
			$txtFacture = ($d->getTextefacture()!=null && stristr($d->getTextefacture(), 'montant'))?$d->getTextefacture()." <b>".number_format($d->getMontantttc(), 2, '.', ',')." $monnaie TTC</b>.":$d->getTextefacture();
			/*	$txtApporteur = "Commissions d'Apporteur d'Affaires";
			if($d->getIsdevconnect()){
				$txtApporteur="";
			}*/
			$txtBody = "$txtFacture";
			$pdf->MultiCell ( 0, 0, $txtBody, 0, 'L', 0, 0, '', 100, true, 0, true );
			$pdf->MultiCell ( 0, 0, '', 0, 'L', 0, 0, '', 120, true );
			$contact = $d->getIdsupplier();
			$nomcontact=$contact != null ? $contact->getGendercontact().' '.$contact->getFirstnamecontact(). ' '.$contact->getLastnamecontact():'';
			
			$date_send=new \DateTime();
			$qb_commandes = $this->getEntityManager ()->createQueryBuilder ();
			$qb_commandes->select ( 'fc' )->from ( 'Admin\Entity\Job', 'fc' )->where ( 'fc.idfacture = :idFacture' )->setParameter ( 'idFacture', $id )->orderBy ( 'fc.idjob', 'DESC' );
			$jobs = $qb_commandes->getQuery ()->getResult ();
			$commission=null;
			if($d->getIdJob()!=null){
				$jobs=[];
				$ids = explode('-',$d->getIdJob());//var_dump($ids);exit;
				$commission = $d->getMontantht();
				foreach($ids as $i){
					$jobs[]=$this->getEntityManager ()->find ( 'Admin\Entity\Job', $i );
				}
			}
			//<th>Date</th>
			$trPrix='';//$d->getIsdevconnect()?'':'<tr><th align="center" style="border-bottom: 1px solid #1d1600;font-size: 0.8em;">PV Client</th><th align="center" style="border-bottom: 1px solid #1d1600;font-size: 0.8em;">PA</th><th align="center" style="border-bottom: 1px solid #1d1600;font-size: 0.8em;">PAO</th></tr>';
			$tabfacture = '<div style="font-size: 10px;"><table style="padding:5px;" class="items"><thead><tr><th width="20%" rowspan="2" style="border-bottom: 1px solid #1d1600;">Client</th><th width="13%" rowspan="2" style="border-bottom: 1px solid #1d1600;">N° commande</th><th width="10%" rowspan="2" align="center" style="border-bottom: 1px solid #1d1600;">Qté</th><th width="45%" colspan="3" align="center" style="border-bottom: 1px solid #1d1600;">Description</th><th width="12%" rowspan="2" style="border-bottom: 1px solid #1d1600;text-align: right;">Montant</th></tr>'.$trPrix.'</thead><tbody>';
			$idCustomer=$descriptif=0;
			$isIaWeb_ = 0;

			if ($d->getIsdevconnect() == 0) { 
			} else if( $d->getIsdevconnect() == 1) {
				$isIaWeb_ = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';
				$isIaWebDH_ = ($response !== false && isset($data['isIaWebDH'])) ? $data['isIaWebDH'] : '0';
				if($isIaWeb_ == 0) {
				} else {
					if($isIaWebDH_ == '1'){
						$symMonnaie = 'Dh';
					}
				}
			}
			if($d->getIdCustomer()!=null){
				foreach($jobs as $k=>$j){
					if($idCustomer == $j->getCustomerid ()){
						$nameCustomer='';
					}else{
						$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $j->getCustomerid () );
						$nameCustomer=$customer != null ? $customer->getNamecustomer ():'';
						$idCustomer = $j->getCustomerid ();
					}
					if($d->getIsdevconnect()){
						$descriptif = $d->getDescription();
					}
					$mtt='';
					if($j->getIsassociedwithfacturefromxls() != 1){
						$mtt = number_format($commission!=null?$commission:$j->getPrice(), 2, '.', ',')." $symMonnaie";
					}
					//traitement spécial demande de laurance le 22/12/2021
					if($id==1342){
						$nameCustomer='';
						$mtt=number_format(28668, 2, '.', ',')." $symMonnaie";
					}
					$dateCmd = $j->getDate() != null ? $j->getDate()->format('d/m/Y'):'';
					$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td width="20%" rowspan="2" style="border-top: 1px solid #cccccc;font-size: 0.9em;">' . $nameCustomer .
					'</td><td width="13%" rowspan="2" style="border-top: 1px solid #cccccc;">' . $j->getJobnumber() .
					'</td><td width="10%" align="center" rowspan="2" style="border-top: 1px solid #cccccc;">' . $j->getQuantity() .
					//		'</td><td style="border-top: 1px solid #cccccc;">' . $dateCmd .
					'</td><td width="45%" align="center" colspan="3" style="border-top: 1px solid #cccccc;">' . $j->getTitle() .
					//		'</td><td style="border-top: 1px solid #cccccc;">' . number_format($j->getPrice(), 2, '.', ',') . ' &euro;'.
					//		'</td><td style="border-top: 1px solid #cccccc;">' . number_format($j->getPricefournisseur(), 2, '.', ',') . ' &euro;'.
					//		'</td><td style="border-top: 1px solid #cccccc;">' . ($j->getPricepao()>0?number_format($j->getPricepao(), 2, '.', ','). ' &euro;':'') .
					'</td><td width="12%" rowspan="2" align="right" style="border-top: 1px solid #cccccc;">' . $mtt . "</td></tr>";
					if($d->getIsdevconnect()){
						$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td align="" colspan="4" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . str_replace(['<div><br></div>'],'',$descriptif) .
						'</td></tr>';
					}else{
						$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td></td><td></td><td></td></tr>';
							/* $tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . number_format($j->getPrice(), 2, '.', ',') . " $symMonnaie".
								'</td><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . number_format($j->getPricefournisseur(), 2, '.', ',') . " $symMonnaie".
								'</td><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . ($j->getPricepao()>0?number_format($j->getPricepao(), 2, '.', ','). " $symMonnaie":'') .
								'</td></tr>';*/
					}
				}
			}else{
				foreach($jobs as $k=>$j){
					if($idCustomer == $j->getCustomerid ()){
						$nameCustomer='';
					}else{
						$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $j->getCustomerid () );
						$nameCustomer=$customer != null ? $customer->getNamecustomer ():'';
						$idCustomer = $j->getCustomerid ();
					}
					if($d->getIsdevconnect()){
						$descriptif = $d->getDescription();
					}
					$dateCmd = $j->getDate() != null ? $j->getDate()->format('d/m/Y'):'';
					$mtt='';
					if($d->getIdsupplier()!=null){
						$mtt = number_format($commission!=null?$commission:$j->getPricecommission(), 2, '.', ',') . " $symMonnaie";

						//traitement spécial demande de laurance le 04/01/2022 -> facture id=1351
						if($id==1351){
							$jobAmountArray=array(
								6456=>1328,
								6457=>83.3,
								6458=>83.3,
								6459=>83.3,
								6460=>83.3,
								6464=>122.6,
								6465=>59.4,
								6466=>116.36,
								6467=>388.4,
								6468=>174.8,
								6469=>336.8,
								6470=>273.8,
								6471=>80.6,
								6472=>352.76,
								6473=>636.4,
								6474=>397.4,
								6475=>823,
								6487=>582.6,
								6488=>550.4,
								6490=>851.4,
							);
							$mtt =number_format($jobAmountArray[$j->getIdjob ()], 2, '.', ',') . " $symMonnaie";
						}
						//traitement spécial demande de laurance le 04/02/2022 -> facture id=1383
						if($id==1383){
							$jobAmountArray=array(
								6634=>73.5,
								6635=>126.78,
								6641=>41.7,
								6664=>420,
								6665=>315.6,
								6666=>347.7,
								6673=>435.7,
								6653=>232,
								6653=>232,
								6632=>489,
							);
							$mtt =number_format($jobAmountArray[$j->getIdjob ()], 2, '.', ',') . " $symMonnaie";
						}
						//traitement spécial demande de laurance le 16/03/2022 -> facture id=1440
						if($id==1440){
							$jobAmountArray=array(
								6824=>444.46,
								6823=>267.4,
								6822=>15.53,
							);
							$mtt =number_format($jobAmountArray[$j->getIdjob ()], 2, '.', ',') . " $symMonnaie";
						}

					}
					$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td width="20%" rowspan="2" style="border-top: 1px solid #cccccc;font-size: 0.9em;">' . $nameCustomer . 
									'</td><td width="13%" rowspan="2" style="border-top: 1px solid #cccccc;">' . $j->getJobnumber() . 
									'</td><td width="10%" align="center" rowspan="2" style="border-top: 1px solid #cccccc;">' . $j->getQuantity() . 
									// '</td><td style="border-top: 1px solid #cccccc;">' . $dateCmd . 
									'</td><td width="45%" align="center" colspan="3" style="border-top: 1px solid #cccccc;">' . $j->getTitle() .
									// '</td><td style="border-top: 1px solid #cccccc;">' . number_format($j->getPrice(), 2, '.', ',') . ' &euro;'.
									// '</td><td style="border-top: 1px solid #cccccc;">' . number_format($j->getPricefournisseur(), 2, '.', ',') . ' &euro;'.
									// '</td><td style="border-top: 1px solid #cccccc;">' . ($j->getPricepao()>0?number_format($j->getPricepao(), 2, '.', ','). ' &euro;':'') .
									'</td><td width="12%" rowspan="2" align="right" style="border-top: 1px solid #cccccc;">' .$mtt."</td></tr>";
					if($d->getIsdevconnect()){
						$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td align="" colspan="4" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . str_replace(['<div><br></div>'],'',$descriptif) .
								'</td></tr>';
					}elseif($d->getIdsupplier()!=null){	
						$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . number_format($j->getPrice(), 2, '.', ',') . " $symMonnaie".
						'</td><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . number_format($j->getPricefournisseur(), 2, '.', ',') . " $symMonnaie".
						'</td><td align="center" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . ($j->getPricepao()>0?number_format($j->getPricepao(), 2, '.', ','). " $symMonnaie":'') .
						'</td></tr>';
					}else{
						$tabfacture .= '<tr '.(!($k % 2)?'style="background-color: #f6f6f6;"':'').'><td></td><td></td><td></td></tr>';
					}
				}
			}
			if($jobs==null && $d->getDescription() != null){
				$tabfacture .= '<tr style="background-color: #f6f6f6;"><td colspan="2"></td><td align="" colspan="4" style="border-top: 1px solid #cccccc;font-size: 0.8em;">' . str_replace(['<div><br></div>'],'',$d->getDescription()) .
				'</td><td></td></tr>';
			}
			$comment='';
			$lignes = $this->getEntityManager()->getRepository('Admin\Entity\HdFactureLigne')->findBy(['idfacture' => $id]);
			foreach($lignes as $l){
				if($l->getMontant() != null){
					$tabfacture .='<tr>
								<td colspan="6" class="total_label" style="border-top: 1px solid #aaa;padding-top: 20px;text-align: center;">'.$l->getDescription().'</td>
								<td style="text-align: right;border-top: 1px solid #aaa;padding-top: 20px;"><strong>'. number_format($l->getMontant(), 2, '.', ',')." $symMonnaie</strong></td>
							</tr>";
				}else{
					$comment .= "- ".$l->getDescription()."<br/>";
				}
				
			}
			
			$montantht=number_format($d->getMontantht(), 2, '.', ',');
			$tva=number_format($d->getMontanttva(), 2, '.', ',');
			$ttc=number_format($d->getMontantttc(), 2, '.', ',');
			$isIaWeb_ = 0;
			 if( $d->getIsdevconnect() == 1 || 1) {
				$isIaWeb_ = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';
				$isIaWebDH_ = ($response !== false && isset($data['isIaWebDH'])) ? $data['isIaWebDH'] : '0';
				if($isIaWeb_ == 0) {
				} else {
					if($isIaWebDH_ == '1'){
						$symMonnaie = 'Dh';
					}
				}
			}
			
			$tabfacture .=	'<tr class="total total-first">
								<td width="85%" colspan="6" class="total_label" style="border-top: 1px solid #1d1600;padding-top: 20px;text-align: right;">TOTAL Prestations HT</td>
								<td width="15%" style="text-align: right;border-top: 1px solid #1d1600;padding-top: 20px;"><strong>'. $montantht.' '.$symMonnaie.'</strong></td>
							</tr>
							<tr class="total total-first">
								<td width="85%" colspan="6" class="total_label" style="padding-top: 20px;text-align: right;">TVA à '.$d->getTva().'%</td>
								<td width="15%" style="text-align: right;padding-top: 20px;"><strong>'. $tva.' '.$symMonnaie.'</strong></td>
							</tr>
							<tr class="total total-big" style="padding-top: 20px;font-size: 1.0em;font-weight: bold;">
								<td width="85%" colspan="6" class="total_label" style="text-align: right;">TOTAL TTC</td>
								<td width="15%" style="text-align: right;"><strong>'.$ttc.' '.$symMonnaie.'</strong></td>
							</tr>';//($sousTotal + $penalite + 40.00)
			//	$tabfacture .= '<tr><td></td><td></td><td></td><th>TOTAL</th><th align="right">' . number_format($total, 2, '.', ',') . '&euro;</th></tr>';
			$tabfacture .= '</tbody></table></div>';
			
			// output the HTML content
			$pdf->writeHTML ( $tabfacture, true, false, true, false, '' );
			// $pdf->MultiCell ( 0, 10, "Paiement à réception de facture sans escompte", 0, 'L');
			$infoPaiement = '<p style="line-height:3;">Paiement à réception de facture sans escompte</p>';
			if($delai>0)
				$infoPaiement = '<p style="line-height:3;">Paiement '.$delai.' jours à réception de facture</p>';
			if ($d->getIsdevconnect() == 0 ) { 
				// ibaaaaanLigne
				// $infoPaiement .= "<p>Vous pouvez régler par virement aux coordonnées bancaires de DEV CONNECT DIGITAL  : </p>";
				// $infoPaiement .= "<p><b>IBAN : MA 007 450 000 1752 00000 1121 44 - BIC : BCMAMAMC </b></p>";
				if( $isIaWeb_ == 0){

					$infoPaiement .= "<p>Vous pouvez régler par virement aux coordonnées bancaires de HAVET DIGITAL auprès de WISE : </p>";
					$infoPaiement .= "<p><b>IBAN : BE33 9677 4715 0546 - BIC : TRWIBEB1XXX </b></p>";
				}else {
					$infoPaiement .= "<p>Vous pouvez régler par virement aux coordonnées bancaires de HAVET DIGITAL auprès de REVOLUT Business : </p>";
					$infoPaiement .= "<p><b>IBAN : FR76 2823 3000 0196 0048 9433 908 - BIC : REVOFRP2</b></p>";
				}
			} else if( $d->getIsdevconnect() == 1) {
				$facture_id = $d->getId();
				
				$response = file_get_contents("https://task.havetdigital.fr/tasks/get-bank.php?facture_id=$facture_id");
				$data = json_decode($response, true);
				$isIaWeb_ = ($response !== false && isset($data['isIaWeb'])) ? $data['isIaWeb'] : '0';
				$isIaWebDH_ = ($response !== false && isset($data['isIaWebDH'])) ? $data['isIaWebDH'] : '0';

				if($isIaWeb_ == 0) {
					$infoPaiement .= "<p>Vous pouvez régler par virement aux coordonnées bancaires de HAVET DIGITAL auprès du LCL : </p>";
					$infoPaiement .= "<p><b>IBAN : FR19 3000 2066 4500 0007 0634 V09 - BIC : CRLYFRPP </b></p>"; //FR76 4255 9100 0008 0232 5395 668 - BIC : CCOPFRPPXXX
				} else {
					$infoPaiement .= "<p>Vous pouvez régler par virement aux coordonnées bancaires de IAWEB.DEV auprès du CFG : </p>";
					$infoPaiement .= "<p><b>IBAN : MA64 050 450 00701112761 92001 20 - BIC : CAFGMAMCXXX </b></p>"; //FR76 4255 9100 0008 0232 5395 668 - BIC : CCOPFRPPXXX
				}
			}
			
			// $infoPaiement .= "<p>Ou par chèque à l’ordre de HAVET DIGITAL à l'adresse suivante : HAVET DIGITAL - 9 rue des Bouleaux, Arteparc Bât 4 - 59810 LESQUIN </p>";
			
			$pdf->SetFont ( $fontname, '', 10 );
			// $pdf->MultiCell ( 0, 0, "Paiement à réception de facture", 0, 'L', 0, 240, '', '', true );
			// $infoPaiement = "<p>Voici les coordonnées bancaires de FACTOFRANCE HAVET DIGITAL : </p><p> IBAN : FR76 3007 6029 0310 9735 0020 044 - BIC : NORDFRPP </p>".
			// 				"<p> ou par chèque à l’ordre de FACTOFRANCE HAVET DIGITAL à l'adresse suivante : HAVET DIGITAL - 3725, rue de la Lys - 62840 SAILLY SUR LA LYS</p>";
			// $pdf->MultiCell ( 0, 0, $infoPaiement, 0, 'L', 0, 0, '', 180, true, 0, true );
			$pdf->writeHTML ( $infoPaiement, true, false, true, false, '' );
			
			$txtRemarque = "<br/><br/><br/>Remarques <br/>";
			$pdf->SetFont ( '', 'U', 10 );
			//		$pdf->MultiCell ( 0, 0, $txthh, 0, 'L', 0, 0, '', '', true );
			$pdf->SetFont ( $fontname, '', 9 );
			if($comment != '')
				$pdf->writeHTML ( $txtRemarque.$comment, true, false, true, false, '' );
				//	$pdf->MultiCell ( 0, 0, ($comment != '' ? $txtRemarque.$comment:''), 0, 'L', 0, 0, '', '', true );
				// ---------------------------------------------------------
			
				/* $htmlCdv = '<table border="0" cellspacing="6" cellpadding="4">
        			<tr><td style="border-top: 1px solid #1d1600;">SAS HAVET DIGITAL au capital de 1000 €, R.C.S Lille Métropole 884 634 667</td></tr>
        		</table>';
				$pdf->SetFont($fontname, '', 8);
				$pdf->MultiCell ( 0, 0, $htmlCdv, 0, 'L', 0, 0, '', -40, true, 0, true );*/
				//$pdf->writeHTML ( $htmlCdv, true, false, true, false, '' );
				// Close and output PDF document
			$pdf_name = "Facture-" . $d->getNumfacture() . ".pdf";
			
			//	var_dump($path_depot_pdf_facture);exit;
				//Save file
			//	if (! file_exists ( $outFile )) {
			/*		if (! mkdir ( $path_depot_pdf_facture, 0777, true )) {
						error_log ( 'Echec lors de la création des répertoires qui contient les justifs...' );
						var_dump ( 'erreur de creation du repertoire' );
					}*/
			//	}
			$outFile = $path_depot_pdf_facture .'\\'. $pdf_name;
			$pdf->Output ( $outFile, 'F' );
			$pdf->Output ( $pdf_name, 'I' );
			exit;
		}
		die( json_encode ( $response ));
	}
}


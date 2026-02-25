<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\JsonModel;
use Admin\Tools\VtigerTools;
use Admin\Entity\HdQuote;
use Admin\Entity\Component;
use Admin\Entity\Customer;
use Admin\Entity\Prepresscontact;
use Admin\Entity\HdSearchedCustomer;
use Admin\Entity\Job;

class SynchroController extends AbstractActionController {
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
	}
	public function commandeaffireAction() {
	    var_dump( '+++++++++++++++ START SYNCHRONISATION COMMANDE CHARGER AFFIRE +++++++++++++++' );
	    $message_log = 'SYNCHRONISATION COMMANDE AFFIRE';
	    $success=false;
	    
	    $qb = $this->getEntityManager ()->createQueryBuilder ();
	    $qb->select ( 'j' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.ifkquote IS NOT NULL' );
	    $Commandes = $qb->getQuery ()->getResult ();
	    var_dump(count ( $Commandes ));
	    if (count ( $Commandes ) > 0) {
	       // var_dump($Commandes);
	        foreach ($Commandes as $cmd){
	            // $cmd=new Job();
	            // var_dump($cmd->getIfkquote());
	            // $hdq=$cmd->getIfkquote();
	           
	            //$hdq = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $cmd->getIfkquote() );
	            //$hdq=new HdQuote();            
	            if ($cmd->getIfkquote()!=null){
		            $cmd->setCommercialcode( $cmd->getIfkquote()->getCommercialcode() );
		            $cmd->setCommercialname( $cmd->getIfkquote()->getCommercialname() );
		            $this->getEntityManager ()->persist ( $cmd );
		            $this->getEntityManager ()->flush ();
	            }
	        }
	    }
	    error_log ( $message_log );
	    // var_dump($success);
	    echo json_encode ( $success );
	    exit ();
	}
	public function clientwebtoprintAction() {
		error_log ( '+++++++++++++++ START WEB SERVICE HANDLER : SYNCHRONISATION CLIENT WEB TO PRINT => MYHD +++++++++++++++' );
		
		$logFile = 'public/log/controller_Synchro_wtp_client.log';
		ini_set ( 'error_log', $logFile );
		$success = false;
		$admin_tools = $this->AdminTools ();
		
		$config = $this->getServiceLocator ()->get ( 'config' );
		$tools_config = $config ['tools_config'] ['ROOT_DIR'];
		$dateNow = new \DateTime ();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$contentType = $request->getHeader ( 'Content-Type' );
			$rawBody = $request->getContent ();
			$d1 = unserialize ( $rawBody );
			// error_log(print_r($d1,true));
			$rawBody = base64_decode ( $d1 );
			// error_log(print_r($rawBody,true));
			$json_data = json_decode ( $rawBody, true );
			$arrayclient = $json_data;
			// error_log(print_r($arrayclient, true));
			error_log ( 'NB DE CLIENT =' . count ( $arrayclient ['clients'] ) );
			if (count ( $arrayclient ['clients'] ) > 0) {
				foreach ( $arrayclient ['clients'] as $k => $client ) {
					$CUSTOMERs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy ( [ 
							'intraprintcode' => $client ['CUSTOMER_CODE'] 
					] );
					if (count ( $CUSTOMERs ) > 0) {
						
						$CUSTOMER = $CUSTOMERs [0];
						$customerid = $CUSTOMER->getIdcustomer ();
						error_log ( 'exist CLIENT avec le code = ' . $client ['CUSTOMER_CODE'] );
						
						$CUSTOMER->setIsactivewebtoprint ( 1 );
						$CUSTOMER->setUrlwebtoprint ( $client ['CUSTOMER_URL'] );
						$this->getEntityManager ()->persist ( $CUSTOMER );
						$this->getEntityManager ()->flush ();
						
						if (count ( $client ['CLIENT_CONTACTS'] ) > 0) {
						    $idContact=0;
							error_log ( 'nbr de contact client = ' . count ( $client ['CLIENT_CONTACTS'] ) );
							foreach ($client ['CLIENT_CONTACTS'] as $clients){
							    if(isset( $clients ["email"]) && isset($clients ["prenom"]) && isset($clients ["nom"])){
							        $idContact = $admin_tools->getIdContact ( $customerid, $clients ["email"], $clients ["prenom"], $clients ["nom"]);//var_dump($c->lastname);exit;
							}
							// create contact
							error_log(print_r($clients,true));
							$data_contact = array (
								"CONTACT_ID" => $idContact,
							    "CONTACT_CIVILITE" => (isset ( $clients ["civilite"] )) ? $clients ["civilite"] : null,
							    "CONTACT_FIRSTNAME" => (isset ( $clients ["prenom"] )) ? $clients ["prenom"] : null,
							    "CONTACT_LASTNAME" => (isset ( $clients ["nom"] )) ? $clients ["nom"] : null,
							    "CONTACT_FONCTION" => (isset ( $clients ["fonction"] )) ? $clients ["fonction"] : null,
							//  "CONTACT_TYPE" => (isset ( $clients ["CONTACT_TYPE"] )) ? $clients ["CONTACT_TYPE"] : null,
							    "CONTACT_TEL" => (isset ( $clients ["telephone"] )) ? $clients ["telephone"] : null,
							  //"CONTACT_FAX" => (isset ( $clients ["CONTACT_FAX"] )) ? $clients ["CONTACT_FAX"] : null,
							    "CONTACT_MOBILE" => (isset ( $clients ["portable"] )) ? $clients ["portable"] : null,
							    "CONTACT_EMAIL" => (isset ( $clients ["email"] )) ? $clients ["email"] : null,
							    "CONTACT_IS_ACTIVE" => 1,
							    "CONTACT_ID_CUSTOMER" => ($CUSTOMER->getIdcustomer () != null) ? $CUSTOMER->getIdcustomer () : null 
							);
							// "CONTACT_Islivraison" => (isset ( $data_posted ["CONTACT_Islivraison"] )) ? $data_posted ["CONTACT_Islivraison"] : null,
							
							error_log(print_r($data_contact,true));
							$tools_id_contact = $admin_tools->manageContact ( $data_contact );
							$user_password="myhd19*";
							if ($tools_id_contact > 0 && $idContact==0) {
							    $lang = $this->getEntityManager()->find('Admin\Entity\Lang', 1);
							    $profileid = $this->getEntityManager()->find('Admin\Entity\Profile', 2);
							    
							    $login = $admin_tools->generatedLoginClientUser ( $client ['CUSTOMER_NAME'] , $clients ["prenom"] , $clients ["nom"] );
							    $data_manage_user = array(
							        'id' => 0,
							        "langIdlang" => $lang,
							        'passwordUser' => ($user_password != null) ? sha1($user_password) : null,
							        'genderUser' => (isset ( $clients ["civilite"] )) ? $clients ["civilite"] : null,
							        'lastnameUser' => (isset ( $clients ["nom"] )) ? $clients ["nom"] : null,
							        'firstnameUser' => (isset ( $clients ["prenom"] )) ? $clients ["prenom"] : null,
							        
							        'dateRegisterUser' => time(),
							        'ipUser' => $_SERVER['REMOTE_ADDR'],
							        
							        'emailUser' => (isset ( $clients ["email"] )) ? $clients ["email"] : null,
							        'loginUser' => $login,
							        'rankUser' => 0,
							        'isActiveUser' => 1,
							        // 'tokenbat'=>$data_posted ['tokenbat'],
							        
							        'profileid' => $profileid,
							        'idContactUser' => $tools_id_contact,
							        'idCustomer' => ($CUSTOMER->getIdcustomer () != null) ? $CUSTOMER->getIdcustomer () : null
							    );
							    
							    $id_user = $admin_tools->manageUser($data_manage_user);
							    // var_dump($id_user);
							    // associer contact avec l'adresse
							    
							    $title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
							    $message = '<p>contact créer avec succès.<p>';
							}
							}
						}
					} else {
						error_log ( 'pas de  CLIENT avec le code = ' . $client ['CUSTOMER_CODE'] );
					}
				}
			}
			$success = true;
		}
		$message_log = 'WEB SERVICE WTP => My hd response : SUCCESS KEY';
		error_log ( $message_log );
		// echo json_encode(array('success'=>true));
		
		echo json_encode ( $success );
		exit ();
	}
	// add new job
	public function newjobwebtoprintAction() {
		error_log ( '+++++++++++++++ START WEB SERVICE HANDLER : SYNCHRONISATION WEB TO PRINT => MYHD +++++++++++++++' );
		$idwtp = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idwtp' );
		$config = $this->getServiceLocator ()->get ( 'config' );
		$url = $config ['module_config'] ['url_webservice_myhd'];
		$url_send = $url.'/'.$idwtp ;
		$admin_tools = $this->AdminTools ();

		/*		
			//	var_dump($url_send)
			//;exit;
			$jobs = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy(['webtoeasily'=>1]);
			// var_dump(count($jobs));exit;
			foreach($jobs as $j){
				$SalesRepresentativeCode = 6;
				$SalesRepresentativeName = 'Gonzague HAVET';
				$CUSTOMER = null;
				if (null != $j->getCustomerid()) {
					$CUSTOMER = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $j->getCustomerid() );
					if($CUSTOMER != null && $CUSTOMER->getRepresentative() != null){
						$representative = $admin_tools->getRepresentative ( $CUSTOMER->getRepresentative() );
						$SalesRepresentativeCode = $CUSTOMER->getRepresentative();
						$SalesRepresentativeName = $representative->getRepresentativename();
						$j->setCommercialname ( $SalesRepresentativeName );
						$j->setCommercialcode ( $SalesRepresentativeCode );
						
						$this->getEntityManager ()->persist ( $j );
						$this->getEntityManager ()->flush ();
					}
				}
			}
			die('fin');
		*/		
		
		$ch = curl_init ();

		// Will return the response, if false it print the response
		curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
		// Set the url
		curl_setopt ( $ch, CURLOPT_URL, $url_send );
		// Execute
		$result = curl_exec ( $ch );
		// Closing
		// curl_close ( $ch );
			
		$data = json_decode ( $result, true );
		// var_dump($data);exit;
		$logFile = 'public/log/controller_Synchro_wtp.log';
		ini_set ( 'error_log', $logFile );
		$success = false;
		$msg = 'Erreur de synchronisation ';
		$tabError = $tabSuccess = [];
		
		error_log ('Reponse json : ');
		error_log (print_r ( $data, true ));
		
		$config = $this->getServiceLocator ()->get ( 'config' );
		$path_upload = $config ['module_config'] ['upload_location'];
		$tools_config = $config ['tools_config'] ['ROOT_DIR'];
		$domaine = $config ['module_config'] ['domaine'];
		$mail_bcc_array = $config ['mail_config'] ['dev3_mail'];
		// $mail_pao_array = $config ['mail_config'] ['pao_mail'];
		$mail_admin = $config ['mail_config'] ['admin2_mail'];
		$link_myhd = $config ['module_config'] ['domaine'];
		$company_name = $config ['site_config'] ['name'];
		$company_adress_l_1 = $config ['site_config'] ['adresse_l_1'];
		$company_adress_l_2 = $config ['site_config'] ['adresse_l_2'];
		$company_tel = $config ['site_config'] ['tel'];
		$company_gerant = $config ['site_config'] ['gerant'];
		$dateNow = new \DateTime ();
		// var_dump($mail_pao_array,$mail_bcc_array,$tools_config,$path_upload);
		$folderYear = $dateNow->format ( 'Y' );
		$numfournisseur = 0;
		// $request = $this->getRequest ();

		error_log('===== Results : ====' . print_r($result, true) . '===========');
		error_log('===== id wtp  : ====' . print_r($idwtp, true) . '===========');

		if ($result){
			
			/*		
				//$request->isPost ()) {
				$contentType = $request->getHeader ( 'Content-Type' );
				$rawBody = $request->getContent ();
				$d1 = unserialize ( $rawBody );
				// error_log(print_r($d1,true));
				$rawBody = base64_decode ( $d1 );
				// error_log(print_r($rawBody,true));
				$json_data = json_decode ( $result, true );
				var_dump($data);exit;
				//			error_log ( print_r ( $arraycommande, true ) );
				//			error_log ( 'NB DE COMMANDE =' . count ( $arraycommande ['jobs'] ) );
				
			*/		

			$arraycommande = $data;

			if (count ( $arraycommande) > 0) {
				foreach ( $arraycommande as $k => $job ) {
					if($job ['DATE'] != null){
						$dateCreation = new \DateTime($job ['DATE']);
					}else{
						$tabError[] = [$job ['JOBNUMBER'],'Date de validation introuvable'];
						continue;
					}
					$dtNow = new \DateTime();
					$jobNumber = 0;
					if($dateCreation != null && $dtNow->format('Y-m') > $dateCreation->format('Y-m')){
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'MAX(j.jobnumber)' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.date between :dt1 AND :dt2' )
						->setParameter ( 'dt1', $dateCreation->format('Y-m').'-01' )->setParameter ( 'dt2', $dateCreation->format('Y-m').'-31' );
						$results = $qb->getQuery ()->getResult ();
						// var_dump($results);
						$jobNumber='C'.(substr($results[0][1],1) + 1);
					}else{
						$tab = $admin_tools->getIndexNumber ( "JOB" );
						$indice = $tab ['indice'];
						// $quoteNumber = $tab ['quoteNumber'];
						$jobNumber = 'C' . $tab ['number'];
					}
					// var_dump($dtNow->format('m'),$dateCreation->format('m'),$job ['JOBNUMBER'],$jobNumber);exit;
					$product = null;
					// error_log ( print_r ( $job, true ) );
					error_log ( $k . ' ===' . $job ['JOBNUMBER'] . '===========' );
					error_log ( ' === Insersion de produit===========' );
					// 1-Insersion de produit
					/*				
						$data_product = array (
								'idProduct' => 0,
								'nameProduct' => $job ['PRODUCT_ID'] ['NAMEPRODUCT'],
								'certification' => $job ['PRODUCT_ID'] ['CERTIFICATION'],
								'format' => $job ['PRODUCT_ID'] ['FORMAT'],
								'content' => $job ['PRODUCT_ID'] ['CONTENT'] 
						);
						
						$product = $admin_tools->addProduct ( $data_product );
						error_log ( print_r ( $product, true ) );
					*/			
					// 2-Insersion de packing
					/*
					 * $data_packing = array(
					 * 'idPacking' => 0,
					 * 'packingTxt' => $job['PACKING_ID']['PACKING_TXT'],
					 * 'packingNotes' => $job['PACKING_ID']['PACKING_NOTES']
					 * );
					 * // $obj_packing = new Fo_Model_DbTable_Packing ();
					 * $id_packing = $admin_tools->addPacking($data_packing);
					 */
					
					// 3-Insersion job
					// if (isset ( $product )) {}
					// $obj_job = new Fo_Model_DbTable_Job();
					// $id_job = $obj_job->checkJobEasi($job['JOBNUMBER']);
					$id_job = 0;
					if (null != $job ['JOBNUMBER']){//$job ['JOBNUMBER']) {
						
						$jobs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Job' )->findBy ( [ 
								//'jobnumber' => $jobNumber 
								'numwtp' => $job ['JOBNUMBER']
						] );
						if (count ( $jobs ) > 0) {
							// $CUSTOMER=new Customer();
							// $exjobs = ;
							$id_job = $jobs [0]->getIdjob ();
							$jobNumber = $jobs [0]->getJobnumber ();
						}
					}
					$customerid = null;
					$contactsid = null;
					$SalesRepresentativeCode = 6;
					$SalesRepresentativeName = 'Gonzague HAVET';
					$CUSTOMER = null;
					if (null != $job ['CUSTOMER_CODE']) {
						// $c=new Customer();
						
						$CUSTOMERs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy ( [ 
								'intraprintcode' => $job ['CUSTOMER_CODE'] 
						] );
						if (count ( $CUSTOMERs ) > 0) {
							$CUSTOMER = $CUSTOMERs [0];
							$customerid = $CUSTOMER->getIdcustomer ();
							if($CUSTOMER->getRepresentative() != null){
								$representative = $admin_tools->getRepresentative ( $CUSTOMER->getRepresentative() );
								$SalesRepresentativeCode = $CUSTOMER->getRepresentative();
								$SalesRepresentativeName = $representative->getRepresentativename();
							}
						}else{
							// var_dump('Client introuvable : '.$job ['CUSTOMER_CODE'].' de la commande '.$job ['JOBNUMBER']);
							$tabError[] = [$job ['JOBNUMBER'],'Client introuvable : '.$job ['CUSTOMER_CODE']];
							continue;
						}
					}
					error_log ( "client" . $job ['CUSTOMER_CODE'] );
					if (null != $job ['CONTACT_MAIL'] && $customerid != null) {
						// $c=new Customer();
							
						$contact = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Contact' )->findBy ( [
								'customerid' => $customerid,'emailcontact'=>$job ['CONTACT_MAIL'],//'firstname'=>$job ['CONTACT_FIRSTNAME'],'lastname'=>$job ['CONTACT_LASTNAME']
						] );
						if (count ( $contact ) > 0) {
							$contactsid = $contact [0]->getIdcontact ();
						}else{
							// var_dump('Contact introuvable : '.$job ['CONTACT_MAIL'].' du client '.$customerid.' de la commande '.$job ['JOBNUMBER']);
							$tabError[] = [$job ['JOBNUMBER'],'Contact introuvable : '.$job ['CONTACT_MAIL'].' à créer dans le CRM code client '.$job ['CUSTOMER_CODE'].'-'.$customerid];
							continue;
						}
					}else{
						// var_dump('Contact non envoyé depuis le WTP : '.$job ['CONTACT_MAIL'].' du client '.$customerid.' de la commande '.$job ['JOBNUMBER']);
						$tabError[] = [$job ['JOBNUMBER'],'Contact non envoyé depuis le WTP'];
						continue;
					}
					// error_log ( print_r ( $CUSTOMER, true ) );
					error_log ( 'WEB SERVICE MYEHCG JOB = ' . $id_job . ' ID CLIENT =' . $customerid . ' ID CONTACT = ' . $contactsid . ' REP =' . $SalesRepresentativeName );
					$JOB_STATE = null;
					$JOB_STATUS = null;
					if ($job ['JOB_STATUS'] && $id_job == 0) {
						
						$JOB_STATUS = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstatus', $job ['JOB_STATUS'] );
					}
					if ($job ['JOB_STATE']) {
						
						$JOB_STATE = $this->getEntityManager ()->find ( 'Admin\Entity\Jobstate', $job ['JOB_STATE'] );
					}
					$prixCommission = 0;
					$fournisseur = null;
					if ($job ['COMMANDE_INFOS'] [0] ['COMMANDE_FOURNISSEUR']) {
						error_log ( "commande" );
						error_log ( $job ['COMMANDE_INFOS'] [0] ['COMMANDE_FOURNISSEUR'] ['code'] );
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 's' )->from ( 'Admin\Entity\HdSupplier', 's' )->where ( 's.code = :code' )
						->setParameter ( 'code', $job ['COMMANDE_INFOS'] [0] ['COMMANDE_FOURNISSEUR'] ['code'] );
						$results = $qb->getQuery ()->getResult ();
						if (count ( $results ) > 0) {
							
							$fournisseur = $results [0];
							
							if ($fournisseur != null) {
								error_log ( "fournisseur" . $fournisseur->getId () . " prix" );
								$conf = $admin_tools->getConfigsCommissionSupplier ( $fournisseur->getId () );
								
								if ($conf != null) {
									$data = array (
											'PV' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_PRIX_REMISE'],
											'PA' => $job['COMMANDE_INFOS'][0]['COMMANDE_PRIX_FRS'],
											'PAO' => 0,
											'TxPVtot' => $conf ['TxPVtot'],
											'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
											'TxPA' => $conf ['TxPA'],
											'TxMgtot' => $conf ['TxMgtot'],
											'TxMghorsPAO' => $conf ['TxMghorsPAO'],
											'Fixe' => $conf ['Fixe'] 
									);
									$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
									error_log ( "------------------fournisseur prix" . $prixCommission . " ---------------------" );
								}
							}
						}else{
							// var_dump('Fournisseur introuvable : '.$job ['COMMANDE_INFOS'] [0] ['COMMANDE_FOURNISSEUR'] ['code'].' de la commande '.$job ['JOBNUMBER']);
							$tabError[] = [$job ['JOBNUMBER'],'Fournisseur introuvable : '.$job ['COMMANDE_INFOS'] [0] ['COMMANDE_FOURNISSEUR'] ['code']];
							continue;
						}
					}
					if ($job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BAT'] != null) {
						$batab = base64_decode ( $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BATAB'] );
						error_log ( 'file bat 1 : ' . $batab );
						if (file_exists ( $batab )) {
							error_log ( 'file bat exist ' . $batab );
							$filename = basename ( $batab );
						}else{
							$tabError[] = [$job ['JOBNUMBER'],'BAT introuvable : '.$batab];
							continue;
						}
					}else{
						$tabError[] = [$job ['JOBNUMBER'],'Info BAT non envoyée : '.$job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BAT']];
						continue;
					}
					if($job ['COMMANDE_INFOS'][0]['COMMANDE_PRIX_REMISE'] <= 0){
						$tabError[] = [$job ['JOBNUMBER'],'Prix Vente : '.$job ['COMMANDE_INFOS'][0]['COMMANDE_PRIX_REMISE']];
						continue;
					}
					if($job ['COMMANDE_INFOS'][0]['COMMANDE_PRIX_FRS'] <= 0){
						$tabError[] = [$job ['JOBNUMBER'],'Prix Achat : '.$job ['COMMANDE_INFOS'][0]['COMMANDE_PRIX_FRS']];
						continue;
					}
					$comment = $job ['COMMANDE_INFOS'] [0] ['COMMANDE_COMMENT'];
					$data_job = array (
							'JOB_ID' => $id_job,
							'JOBNUMBERWTP' => $jobNumber,
							'numbercdewtp' => $job ['JOBNUMBER'],
							'DATE_CREATE' => new \DateTime ( $job ['DATE'] ),
							'JOB_DAT_BAT' => new \DateTime ( $job ['DATE'] ),
							'JOB_TITLE' => $job ['TITLE'],
							'JOB_NBMODELS' => $job ['NBMODEL'],
							'JOB_DEPARTUREDATE' => new \DateTime ( $job ['DEPARTURE_DATE'] ),
							'JOB_DELIVERYDATE' => new \DateTime ( $job ['DELIVERY_DATE'] ),
							'ExpeditionPrevueDate' => new \DateTime ( $job ['DEPARTURE_DATE'] ),
							'JOB_PRODUCT' => $job ['PRODUCT'],
							'JOB_REF_PRODUCT' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_PRODUCT_REFERENCE'],
							'JOB_QUANTITY' => $job ['QUANTITY'],
							'JOB_JOBSTATUSID' => $JOB_STATUS,
							'JOB_STATEID' => $JOB_STATE,
							'JOB_CUSTOMERID' => $customerid,
							'JOB_CONTACTSID' => $contactsid,
							'WEBTOEASILY' => 1,
							'JOB_PRICE' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_PRIX_REMISE'],
							'JOB_PRICE_FOURNISSEUR' => $job['COMMANDE_INFOS'][0]['COMMANDE_PRIX_FRS'],
							'printingNotes' => $job['PRINTING_NOTES'],
							'finishingNotes' => $job['FINISHING_NOTES'],
							'finishingInformations' => $job['FINISHING_INFORMATIONS'],
							'txtEmballage'=>$job['PACKING_ID']['PACKING_TXT'] .' '.$job['PACKING_ID']['PACKING_NOTES'],
							'PRODUCTID' => $product,
							'COMMERCIALCODE' => $SalesRepresentativeCode,
							'COMMERCIALNAME' => $SalesRepresentativeName,
							'JOB_PRICE_COMMISSION' => $prixCommission,
							'COMMANDE_NUM_BDC_EXTERNE' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_NUM_BDC_EXTERNE'],
							'COMMANDE_COMMENT' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_COMMENT'],
							'COMMANDE_PRIX_LIVRAISON' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_PRIX_LIVRAISON'],
							'COMMANDE_LINK_SM' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_SM'],
							'COMMANDE_LINK_MD' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_MD'],
							'COMMANDE_LINK_LG' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_LG'],
							'COMMANDE_LINK_PDF' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF'],
							'COMMANDE_LINK_PDF_BAT' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BAT'],
							'COMMANDE_CODE_IMPUTATION' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_CODE_IMPUTATION'],
							'JOB_IDFKSUPPLIER' => $fournisseur,
							'COMMANDE_COMMENT' => $job ['COMMANDE_INFOS'] [0] ['COMMANDE_COMMENT'] 
							// 'packingId' =>"0",
							// 'is_amalgame' => $job['IS_AMALGAME'],
							// 'num_panier' => $job['NUM_PANIER'],
							// 'webserviceWebToEasily' => $job['WEBTOEASILY'],
							// 'path_file_amalgame' => $job['PATHFILEAMALGAME'],
							// 'auto_impression' => $job['AUTO_IMPRESSION'],
					);
					// var_dump($JOB_STATUS->getId(),$customerid);
					// error_log(print_r($data_job, true));
					$cmd = $admin_tools->manageJob ( $data_job );
					// error_log ("tfoooooo 1 :". $cmd );
					// var_dump("--- $jobNumber -- $id_job -- ".($cmd != null));exit;//continue;
					// 4-Insersion bat
					if ($cmd != null) {
						//var_dump($jobNumber,$job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BAT'],$job ['COMPONENTS']);
						//exit;
						$msg = 'Synchroniser avec succès';
						$success = true;
						$tabSuccess[] = $job ['JOBNUMBER'];
						$admin_tools->generatePdfDevisWtp ( $cmd->getIdjob(), 2 );
						if ($cmd->getIdFkSupplier () != null)
							$numfournisseur = $cmd->getIdFkSupplier ()->getId ();
						error_log ( "Insertion du bat" );
						if ($job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BAT'] != null) {
							$batab = base64_decode ( $job ['COMMANDE_INFOS'] [0] ['COMMANDE_LINK_PDF_BATAB'] );
							error_log ( 'file bat' . $batab );
							if (file_exists ( $batab )) {
								error_log ( 'file bat exist ' . $batab );
								$filename = iconv('UTF-8','ASCII//TRANSLIT',basename ( $batab ));
								$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT/';
								error_log ( 'file bat destination ' . $_destinationPath . $filename );
								if (copy ( $batab, $_destinationPath . $filename )) {
									// version
									$qb = $this->getEntityManager ()->createQueryBuilder ();
									$qb->select ( 'MAX(jb.versionbat) AS version' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )->setParameter ( 'id', $cmd->getIdjob () )->orderBy ( 'jb.idjobbat', 'DESC' );
									
									$fichiers = $qb->getQuery ()->getResult ();
									$jobNumber = $cmd->getJobnumber ();
									$version = 0;
									
									if (count ( $fichiers ) > 0) {
										$version = (( int ) $fichiers [0] ["version"]) + 1;
									}
									if ($version > 0) {
										
										$batSansExtention = explode ( '.pdf', $filename );
										
										$file_nametmp = $batSansExtention [0] . '_v' . $version;
										$newNamePdf = $jobNumber . '_' . $file_nametmp . '.pdf';
									} else {
										$newNamePdf = $jobNumber . '_' . $filename;
									}
									$path_a_encoder = $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
									$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
									$pathRootOldPdf = $_destinationPath2 . '/' . $filename;
									$pathRootNewNamePdf = $_destinationPath2 . '/' . $newNamePdf;
									if (rename ( $pathRootOldPdf, $pathRootNewNamePdf )) {
										// 1 - stocker dans la table Media
										$data_media = array (
												'PATHNAME' => $path_a_encoder,
												'DATE' => $dateNow,
												'TOKENMEDIABAT' => md5 ( $newNamePdf ),
												'MEDIANAMEBAT' => $newNamePdf,
												'IDJOBS' => $cmd,
												'COMMENTSID' => null,
												'ISPRODFILE' => 0 
										);
										// error_log(print_r($data_media,true));
										$tools_madia = $admin_tools->manageMedia ( $data_media );
										if ($tools_madia != null) {
											
											// 2 - stocker dans la table Jobbat
											$data_job_bat = array (
													'VERSIONBAT' => $version,
													'IDJOB' => $cmd,
													'IDMEDIA' => $tools_madia 
											);
											// error_log(print_r($data_job_bat,true));
											$tools_id_file_bat = $admin_tools->manageFileBat ( $data_job_bat );
											
											// 3 - update status la table Job
											$Statut = $this->getEntityManager ()->find ( 'Admin\Entity\jobstate', 2 );
											// error_log(print_r($Statut));
											$data_Job = array (
													'JOB_ID' => $cmd->getIdjob (),
													'JOB_STATEID' => $Statut 
											);
											error_log ( "stat" );
											// error_log(print_r($data_Job));
											$tool_job = $admin_tools->manageJob ( $data_Job );
											// 4 - send mail notification type=RECEPTIONNE_ELL_BAT
											
											error_log ( "send mail notification   vers fornisseur + support " );
											if (true) {
												$type_mail = "BAT_VALIDE";
												// Envoyer un mail de notification HD
												$dNow = new \DateTime ();
												$newBodyMail = '';
												$datas_template = $admin_tools->getContentTemplateMail ( $type_mail );
												if (count ( $datas_template ) > 0) {
													$templateHtmlMail = $datas_template ["contentEmail"];
													$mail_subject = "My Havet digital - Validation du BAT (WTP): Commande n° " . $tool_job->getJobnumber ();
													$contact = null;
													$nomcontact = null;
													$user = null;
													$clientinfo = $titreproduit = '';
													$titreproduit = $tool_job->getTitle();
													if ($tool_job->getCustomerid() != null && $tool_job->getCustomerid() > 0) {
														$client = $this->getEntityManager()->find('Admin\Entity\customer', $tool_job->getCustomerid());
														if ($client) {
													
															$clientinfo .= $client->getNamecustomer() . ' (' . $client->getIntraprintcode() . ')';
														}
													}
													
													$keyword = array (
															"{header_mail_img}",
															"{titre}",
															"{nameUser}",
															"{datetraitement}",
															"{jobnumber}",
															"{url_cmd}",
															"{cont_COMMENT_CONTENT}",
															"{usertraitement}",
															"{titreproduit}",
															"{clientinfo}",
															"{company_name}",
															"{company_adress_l_1}",
															"{company_adress_l_2}",
															"{company_tel}"
													);
													$keyreplace = array (
															$datas_template ["urlImage"],
															$mail_subject,
															(($nomcontact != null) ? $nomcontact : ""),
															$dNow->format ( 'd-m-Y' ) . ' à ' . $dNow->format ( 'H:i:s' ),
															$tool_job->getJobnumber (),
															($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat () . '/' . $tool_job->getIdjob ()) : '',
															($comment) ? $comment : "--",
															"la plateforme WTP" ,
															$titreproduit,
															$clientinfo,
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
														
														/* $mail_bcc_array = array (
																	'mhidaoui@havetdigital.fr' 
															);
														*/
														// 'support@havetdigital.fr',
														// 'yves@havetdigital.fr',
														
														$successMail = $admin_tools->generalSendMail ( $mail_admin, $mail_bcc_array, $mail_subject, $template, $data, null );//$_destinationPath . $filename
														// end mail
														if ($successMail) {
															$content_mail = "Le mail de validation de bat a été envoyé avec succès";
															error_log ( "Content " . $content_mail );
														} else {
															$content_mail = "Erreur d\'envoi de  mail de validation de bat";
															error_log ( "Content " . $content_mail );
														}
														$from_mail = "Support@havetdigital.fr";
														$datah = array (
																'from_mail' => $from_mail,
																'type_mail' => $type_mail,
																'Content_mail' => $newBodyMail,
																'IdJob' => $tool_job->getJobnumber (),
																'IdBat' => '',
																'IdDevis' => '',
																'Subject_mail' => $mail_subject,
																'SendDate' => $dNow,
																'SendState' => ($successMail) ? 'envoyé avec succès' : 'Error d\'envoyé',
																'RecipientMail' => $mail_admin //implode ( ",", $mail_pao_array ) 
														);
														$tool_h_mail = $admin_tools->manageMailhisrorique ( $datah );
														
														$success = $admin_tools->validateBAT(["idjob"=>$cmd->getIdjob(),"etat"=>"2","cont_COMMENT_CONTENT"=>"BAT validé via la plateforme WTP"],true);//array(["idjob"]=>"938",["etat"]=>"2",["cont_COMMENT_CONTENT"]=>"Ok, je valide le bon à tirer")
													}
												}
											}
										}
										
										$Pdftopng_tools = $this->PdftopngTools ();
										// delet les vignettes
										foreach ( glob ( $_destinationPath . '/' . $jobNumber . "*.jpg" ) as $elm ) {
											// générer les vignettes
											unlink ( $elm );
										}
										
										if ($Pdftopng_tools->createPdfPreview ( $newNamePdf, $_destinationPath, $jobNumber )) {
											// unlink ( $pathRootOldPdf );
											// return true;
										}
									}
								}else{
									// var_dump('Erreur de deplacement du BAT : '.$batab.' vers '. $_destinationPath . $filename.' de la commande '.$job ['JOBNUMBER']);
									$tabError[] = [$job ['JOBNUMBER'],'Erreur de deplacement du BAT : '.$batab.' vers '. $_destinationPath . $filename];
								}
							}else{
								// var_dump('BAT introuvable : '.$batab.' de la commande '.$job ['JOBNUMBER']);
								$tabError[] = [$job ['JOBNUMBER'],'BAT introuvable : '.$batab];
							}
						}else{
							// var_dump('BAT introuvable pour la commande '.$job ['JOBNUMBER']);
							$tabError[] = [$job ['JOBNUMBER'],'BAT introuvable'];
						}
						error_log ( "Insertion components" );
						error_log ( print_r ( $job ['COMPONENTS'], true ) );
						// Traitement components
						$components = $job ['COMPONENTS'];//var_dump($components);exit;
						if (count ( $components ) > 0) {
							foreach ( $components as $component ) {
								
								error_log ( "elment num " . $component ['NUMELEM'] );
								$componentsid = 0;
								
								$compoms = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdElementsJob' )->findBy ( [ 
										'numelem' => $component ['NUMELEM'],
										'idfkjob' => $cmd->getIdjob () 
								] );
								if (count ( $compoms ) > 0) {
									error_log ( "el " . $component ['NUMELEM'] );
									$componentsid = $compoms [0]->getId ();
								}
								// error_log("components");
								// error_log(print_r($compoms,true));
								$data_component = array (
										'idComponent' => $componentsid,
										'NumElem' => $component ['NUMELEM'],
										'nameComponent' => $component ['NAME_COMPONENT'],
										'poste' => $component ['POSTE'],
										'print' => $component ['FRONTCOLORS'].' '.$component ['FRONTCOLORDESC'].' recto'.($component ['BACKCOLORS']>0?' - '.$component ['BACKCOLORS'].' '.$component ['BACKCOLORDESC'].' verso':''),
										'format' => $job ['PRODUCT_ID'] ['FORMAT'],
										'autre_support'=>'AUTRE',
										'paper' => $component ['PAPER'],
										'quantityFormatPrinting' => $component ['QUNATITY_FORMAT_PRINTING'],
										'finishing' => $component ['FINISHING'],
										'frontColorDesc' => $component ['FRONTCOLORDESC'],
										'backColorDesc' => $component ['BACKCOLORDESC'],
										'frontcolors' => $component ['FRONTCOLORS'],
										'backcolors' => $component ['BACKCOLORS'],
										'job_idJob' => $cmd 
								);
								$id_component = $admin_tools->addComponent ( $data_component );
							}
						}
						// Traitement commande easi_commande
						$list_cmds = $job ['COMMANDE_INFOS'];
						
						error_log ( '*****************LIST DES COMMANDES***************' );
						error_log ( print_r ( $list_cmds, true ) );
						error_log ( '*****************FIN LIST DES COMMANDES***************' );
						// $commande = $job ['COMMANDE_INFOS'];
						$TABLEAU_COMMANDES = array ();
						if (count ( $list_cmds ) > 0) {
							foreach ( $list_cmds as $commande ) {
								$adresses = $commande ['COMMANDE_ADRESSES'];
								
								error_log ( 'COMMANDE  NB ADRESSE = ' . count ( $adresses ) );
								
								if (count ( $adresses ) > 0) {
									foreach ( $adresses as $a ) {
										// $obj_a = new Fo_Model_DbTable_EasiAddressCommande();
										// $id_adresse = $obj_a->checkAddressCommande($a['AD_LIBELLE'], $a['AD_CP'], $a['AD_VILLE'], $a['AD_PAYS'], $id_commande);
										$adid = 0;
										error_log ( 'start ' );
										$ad = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdAdresseLivraison' )->findBy ( [ 
												'libelle' => $a ['AD_LIBELLE'],
												'adresse1'=>$a ['AD_1'],
												'adresse2'=>$a ['AD_2'],
												'ville'=>$a ['AD_VILLE'],
												'idCostomer' => $customerid 
										] );
										if (count ( $ad ) > 0) {
											$adid = $ad [0]->getId ();
										}
										error_log ( 'end ' . count ( $ad ) );
										$data_adresse = array (
												'ID' => $adid,
												// 'ordre' => $a['AD_ORDER'],
												'Nomcontact' => $a ['AD_NOM'],
												'Prenomcontact' => $a ['AD_PRENOM'],
												'Email' => $a ['AD_EMAIL'],
												'Telephone' => $a ['AD_PHONE'],
												'Fax' => $a ['AD_FAX'],
												'Libelle' => $a ['AD_LIBELLE'],
												'Adresse1' => $a ['AD_1'],
												'Adresse2' => $a ['AD_2'],
												'adresse3' => $a ['AD_3'],
												'adresse4' => $a ['AD_4'],
												'CodePostal' => $a ['AD_CP'],
												'Ville' => $a ['AD_VILLE'],
												'Pays' => $a ['AD_PAYS'],
												'IdCostomer' => $customerid,
												'IsAdresseFacture' => $a ['AD_IS_FACTURE'] 
										);
										// 'idFkCommande' => $id_commande
										// 'quantite' => $a['AD_QTE'],
										
										// error_log(print_r($data_adresse, true));
										$id_adresse = $admin_tools->manageAdresseLivraison ( $data_adresse );
										// error_log(print_r($id_adresse, true));
										if (isset ( $id_adresse ) && $a ['AD_QTE'] > 0) {
											$idl = 0;
											error_log ( 'start 1' );
											$adls = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdCommandeHasAdresseLivraison' )->findBy ( [ 
													'idCommande' => $cmd->getIdjob (),
													'idcustomer' => $customerid,
													'idAdresseLivraison' => $id_adresse->getId () 
											] );
											error_log ( 'ends 2' );
											// error_log(print_r($adls, true));
											if (count ( $adls ) > 0) {
												$idl = $adls [0]->getId ();
											}
											$dataadresseL = array (
													"id" => $idl,
													"quantite" => $a ['AD_QTE'],
													"idcommande" => $cmd,
													"adresse" => $id_adresse->getId (),
													"txtcontact"=>$a ['AD_PRENOM'] .' '.$a ['AD_NOM'].' Tél:'.$a['AD_PHONE'].' - '.$a['AD_EMAIL'],
													// "DATE_Prevu" => (isset ( $data_posted ["DATE_Prevu"] )) ? $data_posted ["DATE_Prevu"] : "",
													// "DATE_expedition" => (isset ( $data_posted ["DATE_expedition"] )) ? $data_posted ["DATE_expedition"] : "",
													// "num_bon_liv" => (isset ( $data_posted ["num_bon_liv"] )) ? $data_posted ["num_bon_liv"] : "",
													// "Transporteur" => (isset ( $data_posted ["Transporteur"] )) ? $data_posted ["Transporteur"] : "",
													
													// "Daterecu" => (isset ( $data_posted ["Daterecu"] )) ? $data_posted ["Daterecu"] : "",
													"Idcustomer" => $customerid 
											);
											// "Etatexpdie" => (isset ( $data_posted ["Etatexpdie"] )) ? $data_posted ["Etatexpdie"] : "",
											
											// error_log(print_r($dataadresseL, true));
											$tools = $admin_tools->manageCommandeHasAdresseLivraison ( $dataadresseL );
										}elseif($a ['AD_IS_FACTURE'] == 1){
											$adls = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdCommandeHasAdresseFacturation' )->findBy ( [
													'idCommande' => $cmd->getIdjob (),
													'idcustomer' => $customerid,
													'idAdresseFacturation' => $id_adresse->getId ()
											] );
											$dataadresseF = array (
													"id" => $adls != null > 0 ? $adls [0]->getId ():0,
													"quantite" => $a ['AD_QTE'],
													"idcommande" => $cmd,
													"adresse" => $id_adresse->getId (),
													// "txtcontact"=>$a ['AD_PRENOM'] .' '.$a ['AD_NOM'],
													"Idcustomer" => $customerid
											);
											$tools = $admin_tools->manageCommandeHasAdresseFacturation ( $dataadresseF );
										}
									}
								}else{
									// var_dump('Aucune adresse trouvée pour la commande '.$job ['JOBNUMBER']);
									$tabError[] = [$job ['JOBNUMBER'],'Aucune adresse trouvée pour la commande'];
								}
							}
						}
					}
				}
			}else{
				$msg .= ' - Aucun dossier synchronisé';
			}
		}

		if(count($tabError)>0 || count($tabSuccess)>0){
			$str='';$template = 'template_mail';
			if(count($tabError)>0){
				foreach($tabError as $t){
					$str .= '- Commande WTP N° '.$t[0].' : '.$t[1].'<br>';
				}
				$data = array (
						'body_mail' => $str,
						'title_mail' => 'Liste des commandes non synchronisées depuis WTP'
				);
				$admin_tools->generalSendMail ( $mail_admin, $mail_bcc_array, 'Liste des commandes non synchronisées depuis WTP', $template, $data, null );
			}
			
			$ch = curl_init ( $url_send );
			$data_string = json_encode ([['success'=>false,'ids'=>$tabError],['success'=>true,'ids'=>$tabSuccess]]);
			// Disable SSL verification
			curl_setopt ( $ch, CURLOPT_SSL_VERIFYPEER, false );
			curl_setopt ( $ch, CURLOPT_CUSTOMREQUEST, "POST" );
			curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			curl_setopt ( $ch, CURLOPT_POSTFIELDS, $data_string );
			curl_setopt ( $ch, CURLOPT_FOLLOWLOCATION, 1 );
			curl_setopt ( $ch, CURLOPT_HTTPHEADER, array (
					'Content-Type: application/json',
					'Content-Length: ' . strlen ( $data_string )
			) );
			
			// execute post
			
			$result = curl_exec ( $ch );
			// var_dump($result);
			// exit;
		}

		// var_dump('FIN',$tabError);
		error_log (print_r ( $tabError, true ));
		error_log (print_r ( $tabSuccess, true ));
		$message_log = 'WEB SERVICE MY EHCG => NewJobWebToEasily response : SUCCESS KEY';
		error_log ( $message_log );
		// echo json_encode(array('success'=>true));
		
		echo json_encode ( ['msg'=>$msg,'success'=>$success] );
		exit ();
	}


	public function webservicesynchrobatAction() {
		$logFile = 'public/log/controller_Synchro_BAT.log';
		ini_set ( 'error_log', $logFile );
		
		var_dump ( "Parcourir tous les BAT (En attente de prise en charge)" );
		error_log ( '+++++++++++++++ START WEB SERVICE HANDLER : SYNCHRONISATION BAT +++++++++++++++' );
		error_log ( '+++++++++++++++ Parcourir tous les BAT (En attente de prise en charge)+++++++++++++++' );
		$success = false;
		
		$configs = $this->getServiceLocator ()->get ( 'config' );
		$path_bat_enattente = $configs ['synchro_config'] ['path_bat_enattente'];
		$FLEXPAPER_SPLIT_URL = $configs ['synchro_config'] ['FLEXPAPER_SPLIT_URL'];
		$FLEXPAPER_PDF2SWF = $configs ['synchro_config'] ['FLEXPAPER_PDF2SWF'];
		$FLEXPAPER_PDF_DIR = $configs ['synchro_config'] ['FLEXPAPER_PDF_DIR'];
		
		$path_upload = $configs ['module_config'] ['upload_location'];
		$tools_config = $configs ['tools_config'] ['ROOT_DIR'];
		error_log ( "BAT DIR : " . $path_bat_enattente );
		var_dump ( "BAT DIR : " . $path_bat_enattente );
		
		foreach ( glob ( $path_bat_enattente . '*_*' ) as $curFilepath ) {
			var_dump ( 'TRAITEMENT DU FICHIER : ' . $curFilepath );
			error_log ( 'TRAITEMENT DU FICHIER : ' . $curFilepath );
			// echo "fichier : ".$curFilepath . '<br/>';
			$filename = basename ( $curFilepath );
			$filename_renamed_without_extension = basename ( $filename, '.pdf' );
			
			$tmp = explode ( '_', $filename );
			
			$job_number = $tmp [0];
			$bat_online = false;
			$job = null;
			if ($job_number) {
				var_dump ( 'JOB NUMBER = ' . $job_number );
				error_log ( 'JOB NUMBER = ' . $job_number );
				
				// $job= $this->getEntityManager ()->find ( 'Admin\Entity\Job', $job_number );
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'j' )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.jobnumber like :job_number' )->
				// ->andwhere ( 'j. = :' )
				setParameter ( 'job_number', $job_number )->

				orderBy ( 'j.idjob', 'DESC' )->setMaxResults ( 1 )->getQuery ()->getOneOrNullResult ();
				$jobtmp = $qb->getQuery ()->getResult ();
				// var_dump($jobtmp);
				if (count ( $jobtmp ) > 0) {
					$job = $jobtmp [0];
					$numfournisseur = 0;
					$jobNumber = 0;
					if (isset ( $job )) {
						if ($job->getIdFkSupplier () != null)
							$numfournisseur = $job->getIdFkSupplier ()->getId ();
						$jobNumber = $job->getJobnumber ();
						error_log ( "numfournisseur" . $numfournisseur );
					}
					$dateNow = new \DateTime ();
					$folderYear = $dateNow->format ( 'Y' );
					$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
					if (! is_dir ( $_destinationPath2 )) {
						error_log ( 'crealte folder if not exist = ' . $_destinationPath2 );
						mkdir ( $_destinationPath2 );
					}
					
					// version
					
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'MAX(jb.versionbat) AS version' )->from ( 'Admin\Entity\Jobbat', 'jb' )->where ( 'jb.idjob = :id' )->setParameter ( 'id', $job_number )->orderBy ( 'jb.idjobbat', 'DESC' );
					
					$fichiers = $qb->getQuery ()->getResult ();
					
					$version = 0;
					
					if (count ( $fichiers ) > 0) {
						$version = (( int ) $fichiers [0] ["version"]) + 1;
					}
					if ($version > 0) {
						
						$batSansExtention = explode ( '.pdf', $filename );
						
						$file_nametmp = $batSansExtention [0] . '_v' . $version;
						$newNamePdf = $file_nametmp . '.pdf';
					} else {
						$newNamePdf = $filename;
					}
					$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
					$dest_filename_flexpaper = $FLEXPAPER_PDF_DIR . '/' . $newNamePdf;
					var_dump ( "version file" . $version );
					error_log ( '+++++++++++++++ version file +++++++++++++++' . $version );
					$admin_tools = $this->AdminTools ();
					if (copy ( $curFilepath, $_destinationPath2 . "/" . $newNamePdf )) {
						error_log ( 'Fichier copié ' . $curFilepath . ' vers ' . $_destinationPath2 . "/" . $newNamePdf );
						
						// Suppression des fichiers de prévisualisation
						foreach ( glob ( $FLEXPAPER_PDF_DIR . '/' . $filename_renamed . '*' ) as $curFilepath_to_delete ) {
							error_log ( 'Suppression des vignettes ' . $curFilepath_to_delete );
							@unlink ( $curFilepath_to_delete );
						}
						$path_a_encoder = $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT'; // . $newNamePdf
						                                                                                       // 1 - stocker dans la table Media
						$data_media = array (
								'PATHNAME' => $path_a_encoder,
								'DATE' => $dateNow,
								'TOKENMEDIABAT' => md5 ( $newNamePdf ),
								'MEDIANAMEBAT' => $newNamePdf,
								'IDJOBS' => $job,
								'COMMENTSID' => null,
								'ISPRODFILE' => 0 
						);
						
						var_dump ( "stocker dans la table Media" );
						// var_dump($data_media);
						error_log ( '+++++++++++++++ "stocker dans la table Media" +++++++++++++++' );
						// error_log(print_r($data_media,true));
						$tools_madia = $admin_tools->manageMedia ( $data_media );
						if ($tools_madia != null) {
							
							// 2 - stocker dans la table Jobbat
							$data_job_bat = array (
									'VERSIONBAT' => $version,
									'IDJOB' => $job,
									'IDMEDIA' => $tools_madia 
							);
							var_dump ( "stocker dans la table Jobbat" );
							// var_dump($data_job_bat);
							error_log ( '+++++++++++++++ "stocker dans la table Jobbat" +++++++++++++++' );
							// error_log(print_r($data_job_bat,true));
							$tools_id_file_bat = $admin_tools->manageFileBat ( $data_job_bat );
							
							// 3 - send mail notification type=RECEPTIONNE_ELL_BAT
							var_dump ( "send mail notification   type=RECEPTIONNE_ELL_BAT " );
							error_log ( "send mail notification   type=RECEPTIONNE_ELL_BAT " );
							/*
							 * if($type==0 && isset($job)){
							 * //send mail type BAT VALIDE or RETOUR
							 * $type_mail="RECEPTIONNE_ELL_BAT";
							 * $mail_subject="My Havet digital : Commande n° " .$job->getJobnumber();
							 * if($job->getContactsid()!=null && $job->getContactsid()>0){
							 * $contact=null;
							 * $user=null;
							 * // $contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid() );
							 * $qb = $this->getEntityManager ()->createQueryBuilder ();
							 * $qb->select ( 'c','u' )->from ( 'Admin\Entity\Contact', 'c' )
							 * ->leftJoin(
							 * 'Admin\Entity\User','u',
							 * \Doctrine\ORM\Query\Expr\Join::WITH,
							 * 'c.idcontact = u.idcontactuser'
							 * )
							 * ->where('c.idcontact = :idc')
							 * ->setParameter('idc', $job->getContactsid());
							 * $contacts = $qb->getQuery ()->getResult ();
							 * if(count($contacts)>0){
							 * $contact=$contacts[0];
							 * $user=$contacts[1];
							 * }
							 *
							 * error_log("send mail update bat");
							 * if($contact!=null && $user !=null){
							 * $nomcontact=$contact->getGenderContact().' '.$contact->getFirstname(). ' '.$contact->getLastname();
							 * error_log("nomcontact".$contact->getGenderContact().' '.$contact->getFirstname(). ' '.$contact->getLastname());
							 * error_log("mail contact".$contact->getEmailcontact());
							 * $mail_to_array[]=$contact->getEmailcontact();
							 * $mail_bcc_array[]="alafai@havetdigital.fr";
							 *
							 * $template="template_mail";
							 * $from_mail="Support@havetdigital.fr";
							 * $date_send=new \DateTime();
							 * $data=array(
							 * 'type_mail'=>$type_mail,
							 * 'titre'=>$mail_subject,
							 * 'num_cmd'=>$job->getJobnumber(),
							 * 'url_cmd'=>$domaine.'/auto_login/'.$user->getTokenbat().'/'.$job->getIdjob(),
							 * 'nomcontact'=>(($nomcontact!=null)?$nomcontact:"--"),
							 * 'datetraitement'=>$date_send,
							 * 'usertraitement'=>$loggedUser->getGenderuser().' '.$loggedUser->getFirstnameuser() .' '.$loggedUser->getLastnameuser() .'('.$loggedUser->getEmailuser().')'
							 *
							 * );
							 * error_log("send mail");
							 * error_log(print_r($data,true));
							 * $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
							 *
							 * //end mail
							 * if($tool_send_mail){
							 * $content_mail="notification : mail de transfert bat a été envoyé avec succès";
							 * error_log("Content ".$content_mail);
							 * }else{
							 * $content_mail="notification : Error d\'envoyé mail de transfert bat";
							 * error_log("Content ".$content_mail);
							 * }
							 *
							 * $datah = array (
							 * 'from_mail' => $from_mail,
							 * 'type_mail' => $type_mail,
							 * 'Content_mail' => $content_mail,
							 * 'IdJob' => $job->getJobnumber(),
							 * 'IdBat' => '',
							 * 'IdDevis' => '',
							 * 'Subject_mail' => $mail_subject,
							 * 'SendDate' => $date_send,
							 * 'SendState' => ($tool_send_mail)?'envoyé avec succès':'Error d\'envoyé',
							 * 'RecipientMail' => implode(",", $mail_to_array)
							 * );
							 *
							 * $tool_h_mail=$admin_tools->manageMailhisrorique($datah);
							 * }
							 * }
							 * }
							 */
						}
						
						$Pdftopng_tools = $this->PdftopngTools ();
						// delet les vignettes
						foreach ( glob ( $_destinationPath . '/' . $jobNumber . "*.jpg" ) as $elm ) {
							
							unlink ( $elm );
						}
						// générer les vignettes
						var_dump ( 'générer les vignettes' );
						if ($Pdftopng_tools->createPdfPreview ( $newNamePdf, $_destinationPath, $jobNumber )) {
							// unlink ( $pathRootOldPdf );
							// return true;
						}
						// Génération de vignette flewpaper
						var_dump ( 'Génération de vignette flewpaper' );
						$url_flexpaper_split = $FLEXPAPER_SPLIT_URL . $filename;
						error_log ( "url_flexpaper_split " . $url_flexpaper_split );
						var_dump ( "url_flexpaper_split " . $url_flexpaper_split );
						/*
						 * Connexion curl à l'outil de zoom et d'annotation
						 */
						$ch = curl_init ();
						
						curl_setopt ( $ch, CURLOPT_URL, $url_flexpaper_split );
						
						// return the transfer as a string
						curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
						
						// $output contains the output string
						$output = curl_exec ( $ch );
						
						// close curl resource to free up system resources
						curl_close ( $ch );
						
						// $url_flexpaper_split = $FLEXPAPER_SPLIT_URL .$file_name;
						// error_log("url_flexpaper_split ".$url_flexpaper_split);
					}
				}
			}
			// /* if(intval($job_number)){
			
			// error_log('JOB NUMBER = '.$job_number);
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			// $messageBatLog = 'Intégration du fichier de BAT';
			// $statusBatLog = 1;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// /**** End Logs messages to Suivi Commandes ******/
			
			// $jobInfos = getJobInfosFromIntraprint($job_number,'001');
			// //var_dump($jobInfos);
			
			// if(!is_Object($jobInfos)){
			// $jobInfos = getJobInfosFromIntraprint($job_number,'002');
			// error_log('jobInfos = '.print_r($jobInfos,true));
			// }
			
			// if(!is_Object($jobInfos)){
			
			// error_log('ERREUR GETJOB DOSSIER '.$job_number);
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			// $messageBatLog = 'erreur intraprint';
			// $statusBatLog = 0;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// /**** End Logs messages to Suivi Commandes ******/
			
			// } else {
			
			// $config = new Zend_Config_Ini(APPLICATION_PATH . '/configs/application.ini', 'development');
			// $params = $config->resources->db->params;
			// $db = Zend_Db::factory('PDO_MYSQL', $params);
			// Zend_Db_Table::setDefaultAdapter($db);
			// $application->getBootstrap()->bootstrap(array('Autoload'));
			
			// $objetJob = new Fo_Model_DbTable_Job ();
			// $jobCustomer = $objetJob->getJobJoinCustomerByJobnumber ( $job_number );
			// if (isset ( $jobCustomer )) {
			
			// if($jobCustomer->enabled == 0){
			// error_log("CLIENT (".$jobCustomer->intraprintcode.") NON AUTORISE POUR LE DOSSIER ".$job_number);
			// unlink($curFilepath);
			// //break;
			
			// } else{
			
			// error_log("CLIENT (".$jobCustomer->intraprintcode.") AUTORISE BAT POUR LE DOSSIER ".$job_number);
			
			// if(isset($jobInfos->GlobTechData)){
			// //var_dump($jobInfos->GlobTechData);
			// foreach ( $jobInfos->GlobTechData as $globtech_index => $groups ) {
			// if (isset ( $jobInfos->GlobTechData )) {
			// error_log('TECH GROUPS = '.$groups);
			// $xmlglobtech = simplexml_load_string ( $groups );
			
			// $obj_epreuve_bat = $xmlglobtech->xpath ( "//GROUP[@seq='1534']/FIN[@seq='1572']/ATT[@seq='1765']" );
			// if(isset($obj_epreuve_bat)){
			// error_log('OBJ EPREUVE = '.print_r($obj_epreuve_bat,true));
			// if(is_array($obj_epreuve_bat)){
			// $epreuve_bat = $obj_epreuve_bat[0]->VAL;
			
			// if($epreuve_bat == '1'){
			// $bat_online = true;
			// }
			// }
			// break;
			// }
			// }
			// }
			// }
			
			// if($bat_online == true){
			
			// error_log('DOSSIER AVEC EPREUVE DE CONTROLE');
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			// $messageBatLog = 'Dossier avec épreuve de contrôle';
			// $statusBatLog = 1;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// /**** End Logs messages to Suivi Commandes ******/
			
			// if(!is_dir( __SUIVI_MEDIA_DIR.'/'.$job_number))
			// mkdir( __SUIVI_MEDIA_DIR.'/'.$job_number);
			
			// if(!is_dir(__SUIVI_MEDIA_DIR.'/'.$job_number.'/bat'))
			// mkdir(__SUIVI_MEDIA_DIR.'/'.$job_number.'/bat');
			// if(!is_dir(__SUIVI_MEDIA_DIR.'/'.$job_number.'/files'))
			// mkdir(__SUIVI_MEDIA_DIR.'/'.$job_number.'/files');
			
			// $dest_filename = __SUIVI_MEDIA_DIR.'/'.$job_number.'/bat/'.$filename_renamed;
			// $dest_filename_flexpaper = __FLEXPAPER_PDF_DIR .'/'.$filename_renamed;
			// //echo "dest_filename : ".$dest_filename . '<br/>';
			// error_log('DEST FILENAME : '.$dest_filename);
			
			// //Copie vers le dossier media/<jobnumber>/bat
			// if(copy($curFilepath,$dest_filename)){
			// error_log('Fichier copié '.$curFilepath.' vers '.$dest_filename);
			
			// //Suppression des fichiers de prévisualisation
			// foreach (glob(__FLEXPAPER_DOCS_DIR .'/'.$filename_renamed.'*') as $curFilepath_to_delete) {
			// error_log('Suppression des vignettes '.$curFilepath_to_delete);
			// @unlink($curFilepath_to_delete);
			// }
			
			// //Intégration dans outil de suivi de commandes
			// //$url_manage_bat = __URL_MANAGEBAT . '/jobNumber/'.$job_number.'/filename/'.$filename_renamed.'/key/'.md5('ehcg_manage_bat');
			// //echo $url_manage_bat;
			
			// /*
			// * Connexion curl au suivi de commandes managejobbat
			// */
			
			// /*$ch = curl_init ();
			
			// curl_setopt ( $ch, CURLOPT_URL, $url_manage_bat );
			
			// // return the transfer as a string
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			
			// // $output contains the output string
			// $output = curl_exec ( $ch );
			// error_log("Output : " . $output);*/
			
			// /*************************************************************************/
			// /******** ManageBAT : Intégration et génération des vignettes **********/
			
			// $job = new Fo_Model_DbTable_Job ();
			// $jobInfos = $job->getJobByJobNumber ( $job_number );
			
			// error_log('SYNCHRO JOB : '.$job_number);
			// error_log('SYNCING... ');
			
			// $url_synchro = __URL_SYNCHRO_JOB . '/jobNumber/'.$job_number;
			// error_log('URL : '.$url_synchro);
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_synchro );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// // close curl resource to free up system resources
			// curl_close ( $ch );
			
			// $manageBAT = new Fo_Models_BatTools();
			
			// $key = md5('ehcg_manage_bat');
			
			// $output = $manageBAT->managebatcmd($job_number,$filename_renamed,$key);
			
			// $jsonManageBat = json_decode($output);
			
			// /*********************************************************/
			// /******** Parsing de la réponse de ManageBAT *************/
			
			// if($jsonManageBat->success == false) {
			// error_log("Error : " . $jsonManageBat->message);
			
			// /***** Re génération des vignettes *****/
			
			// $mediaTools = new Fo_Models_MediaTools();
			
			// $configFile = APPLICATION_PATH . '/configs/application.ini';
			// $configSuivi = new Zend_Config_Ini ( $configFile, 'production' );
			
			// $jobBat = new Fo_Model_DbTable_JobBat ();
			
			// $maxVersionBat = $jobBat->getMaxVersionBat ( $jobInfos->idJob );
			
			// // renommer le fichier avec la nouvelle version
			// $batSansExtention = explode ( '.pdf', $filename_renamed );
			
			// $newNamePdf = $batSansExtention [0] . '_v' . $maxVersionBat;
			
			// $newNameBat = '/bat/' . $batSansExtention [0] . '_v' . $maxVersionBat . '.pdf';
			
			// // renommer le fichier en dossier
			// $pathRootNewFile = $configSuivi->suivi->path->resources_job->media . '\\' . $jobNumber . '\\bat\\' . $batSansExtention [0] . '_v' . $maxVersionBat . '.pdf';
			// // générer les vignettes
			// $mediaTools = new Fo_Models_MediaTools ();
			
			// $retour = $mediaTools->createPdfPreview($newNamePdf, $pathRootNewFile, $jobNumber);
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			
			// if($retour == false)
			// $messageBatLog = 'Erreur intégration et génération des vignettes';
			// else
			// $messageBatLog = 'Intégration et génération des vignettes OK';
			
			// $statusBatLog = 0;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// // close curl resource to free up system resources
			// curl_close ( $ch );
			
			// /**** End Logs messages to Suivi Commandes ******/
			
			// } else {
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			// $messageBatLog = 'Intégration et génération des vignettes OK';
			// $statusBatLog = 1;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// // close curl resource to free up system resources
			// curl_close ( $ch );
			
			// /**** End Logs messages to Suivi Commandes ******/
			
			// }
			
			// //Génération de vignette flewpaper
			// //http://flexpaper.ehcg.local/php/split_document.php?doc=79628_BRW_200x270_KAYAK_INT.p1.pdf
			// //Intégration dans outil de suivi de commandes
			// //"C:\Program Files (x86)\SWFTools\pdf2swf.exe" "C:\wamp\www\FlexPaper\pdf\80216_PLA_RV_A4pay_COFIGE.p1.pdf" -o "C:\wamp\www\FlexPaper\docs\80216_PLA_RV_A4pay_COFIGE.p1.pdf_2.swf" -f -T 9 -t -s storeallcharacters -s linknameurl -p 2
			// $url_flexpaper_split = __FLEXPAPER_SPLIT_URL .$filename;
			// error_log("url_flexpaper_split ".$url_flexpaper_split);
			
			// /*
			// * Connexion curl à l'outil de zoom et d'annotation
			// */
			
			// $ch = curl_init ();
			
			// curl_setopt ( $ch, CURLOPT_URL, $url_flexpaper_split );
			
			// // return the transfer as a string
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			
			// // $output contains the output string
			// $output = curl_exec ( $ch );
			
			// // close curl resource to free up system resources
			// curl_close ( $ch );
			
			// $url_flexpaper_split = __FLEXPAPER_SPLIT_URL .$filename;
			// error_log("url_flexpaper_split ".$url_flexpaper_split);
			
			// /*
			// * Connexion curl au suivi de commandes pour l'envoi de mail de BAT
			// *
			// */
			// $ch = curl_init ();
			
			// $url_sendmail_BAT = __URL_SENDMAILBAT . $job_number;
			// curl_setopt ( $ch, CURLOPT_URL, $url_sendmail_BAT );
			
			// // return the transfer as a string
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			
			// // $output contains the output string
			// $output = curl_exec ( $ch );
			
			// // close curl resource to free up system resources
			// curl_close ( $ch );
			
			// //Suppression du fichier
			// unlink($curFilepath);
			// } else
			// error_log('Erreur de copie du fichier '.$curFilepath.' vers '.$dest_filename);
			// } else {
			// error_log('DOSSIER SANS EPREUVE DE CONTROLE');
			// //Suppression du fichier
			// error_log('Suppression du fichier '.$curFilepath.' (Sans épreuve de controle) ');
			
			// /**** Begin Logs messages to Suivi Commandes ******/
			// $messageBatLog = 'erreur : dossier sans épreuve de contrôle';
			// $statusBatLog = 0;
			// $sourceLog = 'SYNCHRO BAT';
			// $posts = array(
			// 'fileBatNameLog'=>$filename,
			// 'sourceLog'=>$sourceLog,
			// 'fileBatNameLog'=>$filename,
			// 'messageLog'=>$messageBatLog,
			// 'statusLog'=>$statusBatLog
			// );
			// $url_log_suivi = __URL_SENDLOGTOSUIVI . '/jobNumber/'.$job_number;
			// //statusLog : Int 0 = echec | 1 = succès
			// //sourceLog : String source du log
			// $ch = curl_init ();
			// curl_setopt ( $ch, CURLOPT_URL, $url_log_suivi );
			// curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
			// curl_setopt($ch, CURLOPT_POST,1);
			// curl_setopt($ch, CURLOPT_POSTFIELDS,$posts);
			// $output = curl_exec ( $ch );
			// /**** End Logs messages to Suivi Commandes ******/
			// unlink($curFilepath);
			// }
			
			// }
			
			// }
			
			// }
			// }*/
		}
		var_dump ( '+++++++++++++++ END WEB SERVICE HANDLER : SYNCHRONISATION BAT +++++++++++++++' );
		error_log ( '+++++++++++++++ END WEB SERVICE HANDLER : SYNCHRONISATION BAT +++++++++++++++' );
		
		echo json_encode ( $success );
		exit ();
	}
	/**
	 * Synchro clients CRM Vtiger dans la base de données MYHD
	 */
	public function synchroClientsCrmAction() {
		$codeClient = $this->getEvent ()->getRouteMatch ()->getParam ( 'c' );
		$admin_tools = $this->AdminTools ();
		$vtigerTools = $this->VtigerTools ();
		$vtigerTools->setGlobalConfigurationVtiger ();
		$success = false;
		$i = 0;
		/**
		 * $codeClient
		 */
		if (isset ( $codeClient ) && ! empty ( $codeClient )) {
			$vtigerTools = $this->VtigerTools ();
			$vtigerTools->setGlobalConfigurationVtiger ();
			$rs = $vtigerTools->getInfosClientByCode ( $codeClient );
			var_dump($rs);die();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $client ) {
					// echo $client->accountname . ' (id=' . $client->id . ')<br>';
					//error_log(print_r($client,true));
					$representativeCode = $representativeMail = '';
					if ($client->assigned_user_id != '') {
						$representativeCode = $admin_tools->getRepresentativeCodeByIdcrm ( $client->assigned_user_id );
					}
					$intraprintcode = $client->cf_715;
					$idCustomer = $admin_tools->getIdCustomerByCode ( $intraprintcode );
					
					$creationdate=$updatedate=$lastvisite=$datecreditsafe=null;
					if ($client->createdtime!='' && $client->createdtime!=null){
						$creationdate=new \DateTime($client->createdtime);
					}
					if ($client->modifiedtime!='' && $client->modifiedtime!=null){
						$updatedate=new \DateTime($client->modifiedtime);
					}
					if ($client->cf_717!='' && $client->cf_717!=null){
						$lastvisite=new \DateTime($client->cf_717);
					}
					
					if ($client->cf_833!='' && $client->cf_833!=null){
						$datecreditsafe=new \DateTime($client->cf_833);
					}
					
					$data = array (
							'idcustomer' => $idCustomer,
							'intraprintcode' => $client->cf_715,
							
							'creationdate' => $creationdate,
							'updatedate' => $updatedate,
							
							'fabname' => $client->cf_835,
							'namecustomer' => $client->accountname,
							'siret' => $client->cf_725,
							'adresse' => $client->ship_street,
							'city' => $client->ship_city,
							'zipcode' => $client->ship_code,
							'country' => $client->ship_country,
							'phone' => $client->phone,
							
							'emailprincipal' => $client->email1,
							'secteur' => $client->industry,
							'effectif' => $client->cf_809,
							'formsociete' => $client->cf_721,
							'caannuel' => $client->cf_827,
							'nbvisites' => $client->cf_971,
							'tauxmarge' => $client->cf_741,
							
							'typeclient' => $client->accounttype,
							'expert' => $client->cf_835,
							'fax' => $client->fax,
							'siteweb' => $client->website,
							
							'domaineactivites' => $client->cf_775,
							'filiale' => $client->cf_931,
							'siren' => $client->cf_829,
							
							'secteurgeo' => $client->cf_723,
							'codeape' => $client->siccode,
							'nbvisitesarealise' => $client->cf_973,
							'notegenerale' => $client->cf_751,
							
							'lastvisite' => $lastvisite,
							'notecreditsafe' => $client->cf_749,
							
							'datecreditsafe' => $datecreditsafe,
							'tva' => $client->cf_843,
							
							'codebp' => $client->cf_753,
							'numerocpt' => $client->cf_757,
							'domiciliation' => $client->cf_761,
							'codeguichet' => $client->cf_755,
							'clerib' => $client->cf_759,
							'domiciliationiban' => $client->cf_763,
							
							
							'tvaintra'=>$client->cf_727,
							'representative' => $representativeCode,
							'methodeReglement' => $client->cf_845,
							'modeReglement' => $client->cf_731,
							'delaiReglement' => $client->cf_739,
							'name_contact_facturation' => $client->cf_1163,
							'tel_contact_facturation' => $client->cf_1165,
							'mail_contact_facturation' => $client->cf_1167,
							
							'adresse_facturation' => $client->bill_street,
							'city_facturation' => $client->bill_city,
							'zipcode_facturation' => $client->bill_code,
							'country_facturation' => $client->bill_country,
							
							'enabled' => ($client->cf_719 == 'Actif') ? 1 : 0,
							'customerMarginCode' => $client->cf_1259,
							'isactive' => ($client->cf_719 == 'Actif') ? 1 : 0 
					);
					$tools_id_customer = $admin_tools->manageCustomer ( $data );
					
					if ($tools_id_customer > 0) {
						$i ++;
						// echo $i . '============>' . $client->accountname . '(ID MYHD : ' . $tools_id_customer . ')==> REP : ' . $representativeCode . '<br>';
						$success = true;
						$idClient = $client->id;
						if (isset ( $idClient ) && ! empty ( $idClient )) {
							$rsc = $vtigerTools->getContactsInfosByClientID ( $idClient );
							// var_dump($rsc);
							
							$TAB_IDS_CONTACTS_SYNCHRONIZED = array ();
							
							if (count ( $rsc ) > 0) {
								foreach ( $rsc as $c ) {
									if($c->email == null)
										continue;
									$idContact = $admin_tools->getIdContact ( $tools_id_customer, $c->email, $c->firstname, $c->lastname);//var_dump($c->lastname);exit;
									// echo '====> ISFIRST (' .$c->reference.') =>'.$c->firstname . '(SEQ=' . $c->cf_823 . ') - ' . $c->email . ' - ' . $c->contact_no . '<br>';
									$data_contact = array (
											"CONTACT_ID" => $idContact,
											"CONTACT_CIVILITE" => $c->salutationtype,
											"CONTACT_FIRSTNAME" => $c->firstname,
											"CONTACT_LASTNAME" => $c->lastname,
											"CONTACT_TEL" => $c->phone,
											"CONTACT_FAX" => $c->fax,
											"CONTACT_MOBILE" => $c->mobile,
											"CONTACT_EMAIL" => $c->email,
											"CONTACT_IS_FIRST" => $c->reference,
											
											"CONTACT_ADRESSE" => $c->mailingstreet,
											"CONTACT_ZIPCODE" => $c->mailingzip,
											"CONTACT_CITY" => $c->mailingcity,
											"CONTACT_COUNTRY" => $c->mailingcountry,
											
											"CONTACT_ID_CUSTOMER" => $tools_id_customer,
											"CONTACT_IS_ACTIVE" => 1 
									);
									// var_dump($data_contact);
									$tools_id_contact = $admin_tools->manageContact ( $data_contact );
									$TAB_IDS_CONTACTS_SYNCHRONIZED[]=$tools_id_contact;
									//var_dump($c);
									// Creation compte user Hd
									//if ($tools_id_contact > 0 && $c->reference == 1 && $client->cf_715 != '') {
									if ($tools_id_contact > 0 && $client->cf_715 != '') {	
										$id_user = $admin_tools->getIdUser ( $tools_id_customer, $tools_id_contact );
										
										if ($id_user == 0) {
											$profileid = $this->getEntityManager ()->find ( 'Admin\Entity\Profile', 2 );
											$lang = $this->getEntityManager ()->find ( 'Admin\Entity\Lang', 1 );
											
											//error_log('SYNCHRO CLIENT CRM => MYHD : -CLIENT ID ('.$tools_id_customer.') '.$client->cf_715.' -FIRST NAME : '.$firstname.' -LAST NAME : '.$lastname);
											$login = $admin_tools->generatedLoginClientUser ( $client->cf_715, $c->firstname, $c->lastname );
											$data_user = array (
													"id" => 0,
													"langIdlang" => $lang,
													"genderUser" => $c->salutationtype,
													"firstnameUser" => $c->firstname,
													"lastnameUser" => $c->lastname,
													"emailUser" => $c->email,
													"dateRegisterUser" => time (),
													"ipUser" => $_SERVER ['REMOTE_ADDR'],
													"loginUser" => $login,
													"passwordUser" => sha1 ( 'myhd18*' ),
													"rankUser" => 0,
													"isActiveUser" => 1,
													"profileid" => $profileid,
													"idCustomer" => $tools_id_customer,
													"idContactUser" => $tools_id_contact 
											);
											//var_dump($data_user);
											$tools_id_user = $admin_tools->manageUser ( $data_user );
										}
									}
								}
							}
							//error_log(print_r($TAB_IDS_CONTACTS_SYNCHRONIZED,true));
							// Si un contact a été supprimer sur le CRM on met a jour celui ci sur MyHD a inactif.
							if (count ( $TAB_IDS_CONTACTS_SYNCHRONIZED ) > 0) {
								
								$TAB_IDS_FOR_DISABLED = array ();
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( array (
										'c.idcontact' 
								) )->from ( 'Admin\Entity\Contact', 'c' )->where ( 'c.customerid = :customerid' )->setParameter ( 'customerid', $tools_id_customer )->andWhere ( 'c.idcontact NOT IN (:ids)' )->setParameter ( 'ids', $TAB_IDS_CONTACTS_SYNCHRONIZED );
								$rscts = $qb->getQuery ()->getResult ();
								if (count ( $rscts ) > 0) {
									foreach ( $rscts as $tc ) {
										$TAB_IDS_FOR_DISABLED [] = $tc ['idcontact'];
									}
								}
								
								if (count ( $TAB_IDS_FOR_DISABLED ) > 0) {
									foreach ( $TAB_IDS_FOR_DISABLED as $idcontact ) {
										$data_contact = array (
												"CONTACT_ID" => $idcontact,
												"CONTACT_IS_ACTIVE" => 0 
										);
										$tools_id_contact = $admin_tools->manageContact ( $data_contact );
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
	/**
	 * synchro des commandes vers le CRM
	 */
	public function synchroJobToCrmAction(){
		$time = microtime ( true );
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$vtigerTools = $this->VtigerTools ();
		$vtigerTools->setGlobalConfigurationVtiger ();
		$admin_tools = $this->AdminTools ();
		$dNow = new \DateTime ();
		// $t = $vtigerTools->getProducts();
		$t = $vtigerTools->getModule('Potentials');
		var_dump($t);exit;
		// $admin_tools->getNameCustomer ( $d->getIdfkclient () );
		if(isset($id) && $id > 0){
			$jobs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Job' )->findBy(['idjob'=>$id]);//,'isactiveCmd'=>1]);
		}else{
			$jobs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Job' )->findAll();//By(['isactiveCmd'=>1]);
		}
		$nb = $err = 0;
		$tab_err = $succ = [];
		//var_dump(count($jobs));exit;
		foreach($jobs as $job){
			//var_dump($job->getJobnumber ());
			$operation = 'create';
			$id_vtiger_job = '';
			if ($job->getJobnumber () != '') {
				//$tq = $vtigerTools->getQuoteByNumber ( $j->getJobnumber () );
				$query = "select * from Potentials where cf_913='".$job->getJobnumber ()."';";
				//$query = "select * from Potentials where cf_913=67692;";
				$rs = $vtigerTools->getQueryInfos ( $query );
				if (isset ( $rs ['results'] )) {
					$results = $rs ['results'];
				
					if (count ( $results ) > 0) {
						$id_vtiger_job = $results [0]->id;
						$operation = 'update';
					}
				}
			}
			$account_id = '';
			$codeClient = '';
			$assigned_user_id = '19x6'; // Par default gonzage
			if ($job->getCustomerid () > 0) {
				$idClient = $job->getCustomerid ();
				$client = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idClient );
				if ($client != null) {
					$codeClient = $client->getIntraprintcode ();
					if (isset ( $codeClient ) && ! empty ( $codeClient )) {
						$vtclient = $vtigerTools->getInfosClientByCode ( $codeClient );
						if (count ( $vtclient ) > 0) {
							$account_id = $vtclient [0]->id;
						}
					}
			
					$codeRepresentative = $client->getRepresentative ();
					if ($codeRepresentative > 0) {
						$r = $admin_tools->getRepresentative ( $codeRepresentative );
						if ($r != null) {
							$assigned_user_id = $r->getIdcrm ();
						}
					}
				}
			}
			$nameContact = '';//$job->getAutrecontact ();
			$emailContact= '';//$job->getEmailcontact ();
			if ($job->getContactsid () > 0) {
				$contact = $admin_tools->getContact ( $job->getContactsid () );
				if ($contact != '') {
					$gender = $admin_tools->getNameGender ( $contact ['gendercontact'] );
					$nameContact = $gender . ' ' . $contact ['firstname'] . ' ' . $contact ['lastname'];
				}
			}
			$quoteNumber = '';
			if($job->getIfkquote() != null){
			//	$quote = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $job->getIfkquote() );
				$quoteNumber = $job->getIfkquote()->getQuotenumber();
			}
			
		//	var_dump($id_vtiger_job,$account_id,$assigned_user_id);exit;
			$dataJob = [
					// "potential_no" => "",//"Affaire NÂ°"
					"potentialname" => '*MyHD* '.$job->getTitle(),//"Nom de l'affaire" **
					"amount" => $job->getPrice(),//Montant
					"related_to" => $account_id,//"Nom du Compte"
					"closingdate" => "2015-04-13",//"Date de fermeture attendue" **
					"opportunity_type" => "",//Type // val : "Existing Business" ; "New Business"
					"leadsource" => "",//"Source du prospect" // val : "Appel entrant" ; "Fichier Marketing" ...
					"sales_stage" => $job->getIsactiveCmd() == 1 ? "Closed Won" : "Closed Lost",//"Phase de vente" ** // val : "Prospecting"; Qualification; Needs Analysis; Closed Lost ...
					"modifiedby" => "",// DerniÃ¨re Modification Par
					"description" => "",// Description
					"isconvertedfromlead" => "",//Est converti d'un Prospect
					"cf_913" => $job->getJobnumber (),//NumÃ©ro Dossier
					"cf_915" => $quoteNumber,//"NumÃ©ro Devis"
					"cf_917" => $codeClient,//Code Client
					"cf_919" => $nameContact,//Nom du contact
					"cf_921" => "",//"Date de dÃ©part"
					"cf_923" => "", // Lettre de confirmation
					"assigned_user_id" => $assigned_user_id,//$assigned_user_id, //"ChargÃ© d'affaire" **
					"createdtime" => "",//($job->getDate() != null) ? $job->getDate ()->format ( 'Y-m-d H:i:s' ) : $dNow->format ( 'Y-m-d H:i:s' ), //Date de crÃ©ation
					"modifiedtime" => $dNow->format ( 'Y-m-d H:i:s' ), //Date de modification
					"cf_927" => "",//Lettre de confirmation Interne
					"cf_929" => "",//Statut // val :"En cours";Facturé..
					"cf_933" => $job->getQuantity(),//Quantité
					"cf_935" => "", //"Suivi Commercial"
					"cf_937" => "", //"Suivi Commercial Int"
					"cf_1023" => ($job->getDate() != null) ? $job->getDate ()->format ( 'Y-m-d H:i:s' ) : $dNow->format ( 'Y-m-d H:i:s' ),//$job->getDate()->format ( 'Y-m-d' ),//Date CrÃ©ation
					"cf_1043" => '',//Famille de produit
					"cf_1065" => $job->getPricecommission(),//Marge Vendue
					"source" => "",//source
					"starred" => "",//starred
					"tags" => "",//tags
					"id" => $id_vtiger_job,//potentialid
			];
			$objectJson = json_encode ( $dataJob );
			
			$t = $vtigerTools->createData ( 'Potentials', $objectJson, $operation );
			$success = $t ['success'];
			if($success){
				$nb++;
				$succ[] = $job->getJobnumber ();
			}else{ 
				$err++;
				$tab_err[] = $job->getJobnumber ();
			}
		//	if($nb>20)
		//		break;
		}
		
		$time = microtime ( true ) - $time;
		var_dump($succ,$tab_err,$time/60);
		return new JsonModel ( ['Nb_sync'=>$nb,'Nb_error'=>$err,'duration'=>$time/60] );
	}
	/**
	 * Synchro injection devis vers crm
	 */
	public function synchroQuoteToCrmAction() {
		set_time_limit(3000000);
		ini_set("default_socket_timeout", 3000000);
		// $client = new \Zend\XmlRpc\Client();
		// $client->getHttpClient()->setOptions(['timeout' => 60]);
		// phpinfo();exit;
		$time = microtime ( true );
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$stats_tools = $this->StatistiquesTools ();
		$TABLEAU_IDS_DEVIS = array ();
		$success = false;
		$nb = $err = 0;
		$tab_err = $succ = [];
		if ($id > 0) {
			$TABLEAU_IDS_DEVIS [] = $id;
		} else {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'q.id' 
			) )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.isinjectedincrm = :isinjectedincrm' )->setParameter ( 'isinjectedincrm', 0 )
									;//->andWhere ( 'q.quotestatus LIKE :quotestatus' )->setParameter ( 'quotestatus', 'Accepté' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $rsq ) {
					$TABLEAU_IDS_DEVIS [] = $rsq ['id'];
				}
			}
		}
		//  var_dump(count($TABLEAU_IDS_DEVIS));
		//  die();
		if (count ( $TABLEAU_IDS_DEVIS ) > 0) {
			foreach ( $TABLEAU_IDS_DEVIS as $id ) {
				
				$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $id );
				// $d=new HdQuote();
				$dNow = new \DateTime ();
				// $vtigerTools = new VtigerTools ();
				$vtigerTools = $this->VtigerTools ();
				$vtigerTools->setGlobalConfigurationVtiger ();
				// $t = $vtigerTools->getQuotes ( '2018100023' );
				// ghavet@ehcg.fr
				$account_id = '';
				$codeClient = '';
				$assigned_user_id = '19x6'; // Par default gonzage
				if ($d->getIdfkclient () > 0) {
					$idClient = $d->getIdfkclient ();
					$client = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idClient );
					if ($client != null) {
						// Récuperer $account_id
						$codeClient = $client->getIntraprintcode ();
						if (isset ( $codeClient ) && ! empty ( $codeClient )) {
							$vtclient = $vtigerTools->getInfosClientByCode ( $codeClient );
							if (count ( $vtclient ) > 0) {
								$account_id = $vtclient [0]->id;
							}
						}
						
						$codeRepresentative = $client->getRepresentative ();
						if ($codeRepresentative > 0) {
							
							// Table Admin\Entity\Representative
							$r = $admin_tools->getRepresentative ( $codeRepresentative );
							if ($r != null) {
								$assigned_user_id = $r->getIdcrm ();
								/*
								 * $emailRepresentative = $r->getRepresentativemail ();
								 * if (isset ( $emailRepresentative ) && ! empty ( $emailRepresentative )) {
								 * $t = $vtigerTools->getUserByEmail ( $emailRepresentative );
								 * if (count ( $t ) > 0 && $t [0]->id != '') {
								 * $assigned_user_id = $t [0]->id;
								 * }
								 * }
								 */
							}
						}
					}
				}
				
				// $d->getAutrecontact()
				$nameContact = $d->getAutrecontact ();
				$emailContact=$d->getEmailcontact ();
				if ($d->getIdfkcontact () > 0) {
					$contact = $admin_tools->getContact ( $d->getIdfkcontact () );
					if ($contact != '') {
						$gender = $admin_tools->getNameGender ( $contact ['gendercontact'] );
						$nameContact = $gender . ' ' . $contact ['firstname'] . ' ' . $contact ['lastname'];
					}
				}
				//Deviseur
				$nameDev = $d->getIdfkuser() > 0 ? $admin_tools->getNameUser($d->getIdfkuser()) : 'MyHD';
				
				$typeProduit = '';
				if ($d->getIdfkfamilyproduct () > 0) {
					// Admin\Entity\RfqFamily
					$prod = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $d->getIdfkfamilyproduct () );
					if ($prod != null) {
						$typeProduit = $prod->getNamefamily ();
					}
				}
				
				$contact_id=0;
				if ($account_id!=''){
					
					$rsc = $vtigerTools->getContactInfos ( $account_id,$emailContact );
					
					if (count ( $rsc ) > 0) {
						$contact_id=$rsc[0]->id;
					}
					
				}
				
				//die();
				// var_dump($t);
				// die();
				// $t = $vtigerTools->getProducts();
				// $t = $vtigerTools->getModule('Quotes');
				// $admin_tools->getNameCustomer ( $d->getIdfkclient () );
				
				// var_dump ( $t );exit;
				$ship_street = $d->getAdressfacturationone () . ' ' . $d->getAdressfacturationtwo ();
				$ship_city = $d->getCityfacturation ();
				$ship_code = $d->getZipcodefacturation ();
				$ship_country = $bill_country = 'France';
				
				$quantity = $d->getQuantity ();
				$prixPropose = $d->getPrixpropose ();
				$prixPao = $d->getPrixpao ();
				$prixFrs = $d->getPrixfournisseur ();
				$prixUnitaire = 1;
				$prixMille = 0;
				if ($quantity > 0) {
					$prixUnitaire = $prixPropose / $quantity;
					// Prix 1000+
					$prixMille = ($prixPropose * 1000) / $quantity;
				}
				// Marge Vendue
				$idSupplier = (null != $d->getIdfksupplier ()) ? $d->getIdfksupplier ()->getId () : 0;
				$prixCommission = 0;
				if ($idSupplier > 0) {
					$conf = $stats_tools->getConfigsCommissionSupplierForStats ( $idSupplier );
					if ($conf != null) {
						$data = array (
								'PV' => $d->getPrixpropose (),
								'PA' => $d->getPrixfournisseur (),
								'PAO' => $d->getPrixpao (),
								'TxPVtot' => $conf ['TxPVtot'],
								'TxPVhorsPAO' => $conf ['TxPVhorsPAO'],
								'TxPA' => $conf ['TxPA'],
								'TxMgtot' => $conf ['TxMgtot'],
								'TxMghorsPAO' => $conf ['TxMghorsPAO'],
								'Fixe' => $conf ['Fixe']
						);
						$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION ( $data );
					}
				}
				$margeVendu = $prixCommission;//($prixPropose + $prixPao) - $prixFrs;
				// Lien vers pdf devis
				$lienPdfDevis = "http://" . $_SERVER ['HTTP_HOST'] . "/pdf_devis/" . $id . "/1";
				$lienDevis = "http://" . $_SERVER ['HTTP_HOST'] . "/edit_devis/" . $id ;
				
				$operation = 'create';
				$id_vtiger_quote = '';
				if ($d->getQuotenumber () != '') {
					$tq = $vtigerTools->getQuoteByNumber ( $d->getQuotenumber () );
					if (count ( $tq ) > 0) {
						$id_vtiger_quote = $tq [0]->id;
						$operation = 'update';
					}
				}
				$statut = "Rejected";
				if($d->getQuotestatus () == 'Accepté')
					$statut = "Accepted";
				elseif($d->getQuotestatus () == 'Transmis')
					$statut = "Delivered";
				elseif($d->getQuotestatus () == 'Enregistré')
					$statut = "Created";
				
				$motifRefus = $labelRefus = '';
				if($d->getTxtcoderefus () != null){
					$typeRefus = $this->getEntityManager()->getRepository('Admin\Entity\HdTypeRefusQuote')->findBy(['code'=>$d->getTxtcoderefus ()]);
					$labelRefus = $motifRefus = $typeRefus != null ? $typeRefus[0]->getLabel():'';
					$motifRefus .= $d->getTxtcmtactionsrefusoracceptation() != null ?  ' : '.$d->getTxtcmtactionsrefusoracceptation():'';
				}
				
				$event = $this->getEntityManager()->getRepository('Admin\Entity\HdEvents')->findBy(['iddevis'=>$d->getId(),'typeevent'=>'TRANSMISSION_DEVIS'],['dateevent'=>'DESC']);
				$dtTransmission = $event != null ? $event[0]->getDateevent()->format ( 'Y-m-d H:i:s' ):'';
				
				$qq = new HdQuote();
			//	var_dump($labelRefus,$motifRefus);
			//	die ();
				$dataQuote = [
						// "quote_no" => "QUO102490",
						"subject" => '*MyHD* ' . $d->getQuotetitle (),
						// "potential_id" => "",
						"quotestage" => $statut,
						"validtill" => '',//($d->getDateexpiration() != null) ? $d->getDateexpiration ()->format ( 'Y-m-d H:i:s' ) : $dNow->format ( 'Y-m-d H:i:s' ),
						"cf_1448"=>$dtTransmission,// date de transmission
						"contact_id" => $contact_id,
						// "carrier" => "",
						// "hdnSubTotal" => "242.00000000",
						// "shipping" => "",
						// "assigned_user_id1" => "19x1",
						// "txtAdjustment" => "0.00000000",
						// "hdnGrandTotal" => "242.00000000",
						"hdnTaxType" => "individual",
						// "discount_percent" => "",
						// "discount_amount" => "",
						// "hdnS_H_Amount" => "0.00000000",
						"account_id" => $account_id, // "11x27949",
						"assigned_user_id" => $assigned_user_id,
						"createdtime" => ($d->getDatecreationquote () != null) ? $d->getDatecreationquote ()->format ( 'Y-m-d H:i:s' ) : $dNow->format ( 'Y-m-d H:i:s' ),
						// "modifiedtime" => "2017-02-03 09:24:20",
						// "modifiedby" => "19x62",
						"currency_id" => "21x1",
						// "conversion_rate" => "1.000",
						"bill_street" => $d->getTxtexpedition (),
						"ship_street" => $ship_street,
						"bill_city" => $ship_city,// à refaire
						"ship_city" => $ship_city,
						// "bill_state" => "",
						// "ship_state" => "",
						"bill_code" => "75009",
						"ship_code" => $ship_code,
						"bill_country" => $bill_country,
						"ship_country" => $ship_country,
						// "bill_pobox" => "",
						// "ship_pobox" => "",
						"description" => $d->getTxtdescription (),
						"terms_conditions" => "Offre valable un mois. Tous nos prix s'entendent Hors Taxes. Paiement par chèque à 30 jours fin de mois.",
						"productid" => "14x17",
						"quantity" => $quantity,
						// "listprice" => "0.00000000",
						"comment" => $d->getTxtprecisionfacturation (),
						// "tax1" => "",
						// "tax2" => "",
						// "tax3" => "",
						// "pre_tax_total" => "0.00000000",
						// "hdnS_H_Percent" => "",
						"cf_849" => $d->getQuotestatus (), // Statut Intraprint
						"cf_911" => $labelRefus,// motif refus
						"cf_1446" => $motifRefus, // commentaire refus
						"cf_851" => $d->getQuotenumber (), // Numéro devis
						                                   // "cf_853" => "0",
						"cf_855" => $codeClient, // Code Client Intraprint
						"cf_857" => $typeProduit, // Type de produit
						"cf_859" => $nameDev, // Deviseur
						                  // "cf_861" => "0",
						"cf_863" => $lienPdfDevis,
						"cf_867" => $nameContact, // Nom du contact
						"cf_871" => $prixPropose, // Prix Vente Conseillé HT
						"cf_873" => $prixMille, // Prix 1000+
						"cf_875" => $margeVendu,
						"cf_879" => $prixPropose, // Prix Vendu HT
						"cf_895" => $lienDevis,
						"cf_901" => $margeVendu, // Marge Vendue // CA MyHD
						"cf_903" => $quantity,
						"cf_905" => $d->getEmailcontact (), // Email Contact
						"cf_907" => $d->getTelcontact (), // Tel Contact
						                                  // "cf_909" => "",
						                                  // 
						"cf_1021" => ($d->getDatecreationquote () != null) ? $d->getDatecreationquote ()->format ( 'Y-m-d H:i:s' ) : $dNow->format ( 'Y-m-d H:i:s' ),
						// "cf_1199" => "",
						// "image" => "",
						// "purchase_cost" => "",
						// "margin" => "",
						// "source" => "",
						// "starred" => "",
						// "tags" => "",
						// "region_id" => "",
						"LineItems" => array (
								[ 
										"productid" => "14x17",
										"listprice" => $prixUnitaire,
										"quantity" => $quantity 
								] 
						),
						"id" => $id_vtiger_quote 
				];
				// var_dump($dataQuote);
				// $dataQuote["subject"]="DEVIS MIS A JOUR";
				// die();
				// encode the object in JSON format to communicate with the server.
				$objectJson = json_encode ( $dataQuote );
				
				$t = $vtigerTools->createData ( 'Quotes', $objectJson, $operation );
				$success = $t ['success'];
				if($success){
					$nb++;
					$succ[] = $d->getQuotenumber ();
				}else{
					$err++;
					$tab_err[] = $d->getQuotenumber ();
				}
			
		/**/	if ($success) {
					$data_devis = array (
							'ID' => $id,
							'DEVIS_IS_INJECTED_CRM' => 1 
					);
					$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
				}
				
				// var_dump($t);
			}
		}
		$time = microtime ( true ) - $time;
		var_dump($succ,$tab_err,$time/60,$nb,$err);
		$responseJson = array (
				'success' => $success,'Nb_sync'=>$nb,'Nb_error'=>$err,'duration'=>$time/60 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	/**
	 * Synchro Representative CRM Vtiger dans la base de données MYHD
	 */
	public function synchroRepresentativesCrmAction() {
		$code = $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$success = false;
		/**
		 * $id = 0 Synchroniser tous les users
		 */
		$id = null;
		if ($code > 0) {
			$id = $admin_tools->getIdCrmByRepCode ( $code );
		}
		
		// if (isset ( $id ) && ! empty ( $id )) {
		// $vtigerTools = new VtigerTools ();
		$vtigerTools = $this->VtigerTools ();
		$vtigerTools->setGlobalConfigurationVtiger ();
		// var_dump($c);
		$rs = $vtigerTools->getUsersInfos ( $id );
		// var_dump($rs);
		if (count ( $rs ) > 0) {
			foreach ( $rs as $rep ) {
				// var_dump($rep);
				// echo $rep->email1.'<br>';
				// die();
				$tab = explode ( 'x', $rep->id );
				$representativecode = 0;
				if ($tab [1] > 0) {
					$representativecode = $tab [1];
				}
				$idRep = $admin_tools->getRepresentativeByIdcrm ( $rep->id );
				// echo $idRep;
				// die();
				$data_rep = array (
						"ID" => $idRep,
						"representativeseq" => $representativecode,
						"representativecode" => $representativecode,
						"representativename" => $rep->first_name . ' ' . $rep->last_name,
						"representativemail" => $rep->email1,
						"representativeactive" => ($rep->status == 'Active') ? 1 : 0,
						"autoSendMail" => 1,
						"adress" => $rep->address_street,
						"city" => $rep->address_city,
						"zipcode" => $rep->address_postalcode,
						"country" => $rep->address_country,
						"phone" => $rep->phone_work,
						"fax" => $rep->phone_fax,
						"company" => null,
						"establishment" => null,
						"repcomm" => 0,
						"idcrm" => $rep->id 
				);
				// var_dump($data_rep);
				$tools_id = $admin_tools->manageRepresentative ( $data_rep );
				// echo $tools_id;
				// die();
				if ($tools_id > 0) {
					$success = true;
				}
			}
		}
		// }
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	/**
	 * Script pour générer un nouveau code client pour les prospets qui deviennent client
	 */
	public function generateNewCustomerCodeAction(){
		$codeClient = $this->getEvent ()->getRouteMatch ()->getParam ( 'c' );
		$admin_tools = $this->AdminTools ();
		$vtigerTools = $this->VtigerTools ();
		$vtigerTools->setGlobalConfigurationVtiger ();
		$nomClient='coop';$id_vtiger='';
		$nb = $err = 0;
		$tab_err = $succ = [];
		if(isset($codeClient)){
			$customers = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy(['intraprintcode'=>$codeClient,'enabled'=>1]);
		}else{
			$customers = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy(['enabled'=>1]);
		}
		foreach ($customers as $k=>$c){
			//	var_dump($c->getIntraprintcode ());
			$result = $admin_tools->getNewCodeClient($c->getIntraprintcode(),$c->getNamecustomer());
			if($result['success']){
				print_r($result);
				if ($c->getIntraprintcode () != '') {
					var_dump($c->getIntraprintcode ());
					$tq = $vtigerTools->getInfosClientByCode ( $result['oldcode'] );
					if (count ( $tq ) > 0) {
						$id_vtiger = $tq [0]->id;
						$operation = 'update';
						/*	$codeRepresentative = $c->getRepresentative ();
						 if ($codeRepresentative > 0) {
						 $r = $admin_tools->getRepresentative ( $codeRepresentative );
						 if ($r != null) {
						 $assigned_user_id = $r->getIdcrm ();
						 }
						 }*/
						var_dump('nouveau : '.$c->getIntraprintcode());
						$dataAccount = [
								"cf_715" => $result['code'],//$c->getIntraprintcode(),//Numero client
								"accountname"=>$tq [0]->accountname,//$c->getNamecustomer(),//Nom compte
								"assigned_user_id"=>$tq [0]->assigned_user_id,//$assigned_user_id,//ChargÃ© d'affaire
								"accounttype"=> in_array($tq[0]->accounttype, ['Prospect','Suspect']) ?'Customer':$tq [0]->accounttype,//Type //Customer
								"cf_705"=>$tq [0]->cf_705,// Mots clés
								"cf_739"=>$tq [0]->cf_739,//DÃ©lai de paiement
								"cf_731"=>$tq [0]->cf_731,//Mode de rÃ¨glement
								"cf_727"=>$tq [0]->cf_727,//TVA Intracommunautaire
								"cf_725"=>$tq [0]->cf_725,//SIRET
								"cf_721"=>$tq [0]->cf_721,//Forme SociÃ©tÃ©
								"cf_773"=>$tq [0]->cf_773,//Assujetti TVA
								"cf_789"=>$tq [0]->cf_789,//Blocage Devis
								"cf_791"=>$tq [0]->cf_791,//Blocage Lancement
								"cf_837"=>$tq [0]->cf_837,//Blocage Volontaire Devis
								"cf_839"=>$tq [0]->cf_839,//Blocage Volontaire Lancement
								"cf_845"=>$tq [0]->cf_845,//MÃ©thode de rÃ¨glement
								"cf_1409"=>$tq [0]->cf_1409,//Adresse
								"cf_1413"=>$tq [0]->cf_1413,//Code Postal
								"cf_1417"=>$tq [0]->cf_1417,//ville
								"cf_1419"=>$tq [0]->cf_1419,//Pays*/
								"id" => $id_vtiger
						];
						$objectJson = json_encode ( $dataAccount );
						var_dump($objectJson);
						//		$t = $vtigerTools->getModule('Accounts');
						$t = $vtigerTools->createData ( 'Accounts', $objectJson, $operation );
						$success = $t ['success'];
						//		var_dump($t);exit;
						if($success){
							$nb++;
							$succ[] = $c->getIntraprintcode();
							$c->setOldCustomerCode($result['oldcode']);
							$c->setIntraprintcode($result['code']);
							$this->getEntityManager ()->persist ( $c );
							$this->getEntityManager ()->flush ();
						}else{
							$err++;
							$tab_err[] = $c->getIntraprintcode();
						}
					}else{
						$err++;
						$tab_err[] = $c->getIntraprintcode();
					}
				}
					
			}
		}
		var_dump($nb,$err,$tab_err,$succ);
		exit;
	}
	/**
	 * Synchronisation client CRM Vtiger dans la base de données MYHD (One client)
	 */
	public function synchronisationClientCrmAction() {
		$codeClient = $this->getEvent ()->getRouteMatch ()->getParam ( 'c' );
		$admin_tools = $this->AdminTools ();
		$time = time();
		// $success = $admin_tools->synchroCustomerCrm($codeClient);
		if($codeClient != null){
			$success = $admin_tools->synchroCustomerCrm($codeClient);
			
		}else{
			// $users = $this->getEntityManager()->getRepository()->findBy([]);
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$users = $qb->select ( 'c' )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.nbOldDevis is NULL' )->getQuery ()->getResult ();//->setParameter ( 'ids', $idclient );//->setMaxResults ( $limit );
			// var_dump(count($users));exit;
			foreach($users as $user){
				$vtigerTools = $this->VtigerTools ();
				$vtigerTools->setGlobalConfigurationVtiger ();
				$rs = $vtigerTools->getIdClientCrmByCode ( $user->getIntraprintcode() );
				if($rs != null && $rs[0]->id != null){
					// var_dump($rs[0]->id);exit;
					$success = $admin_tools->synchroNbDevisCommandeCrm($rs[0]->id,$user);
				}
				
			}
		}
		$responseJson = array (
				'success' => $success,'temps'=>(time()-$time)/60
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function synchronisationNbDevisCommandeCrmAction() {
		$codeClient = $this->getEvent ()->getRouteMatch ()->getParam ( 'c' );
		$admin_tools = $this->AdminTools ();
		$time = time();
		//		$success = $admin_tools->synchroCustomerCrm($codeClient);
		if($codeClient != null){
			$vtigerTools = $this->VtigerTools ();
			$vtigerTools->setGlobalConfigurationVtiger ();
			$user = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy(['intraprintcode'=>$codeClient]);
			//	var_dump($user[0]->getIntraprintcode());exit;
			$rs = $vtigerTools->getIdClientCrmByCode ( $user[0]->getIntraprintcode() );
			if($rs != null && $rs[0]->id != null)
				$success = $admin_tools->synchroNbDevisCommandeCrm($rs[0]->id,$user[0]);
		}else{
			//			$users = $this->getEntityManager()->getRepository()->findBy([]);
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$users = $qb->select ( 'c' )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.nbOldDevis is NULL' )->getQuery ()->getResult ();//->setParameter ( 'ids', $idclient );//->setMaxResults ( $limit );
			//		var_dump(count($users));exit;
			foreach($users as $user){
				$vtigerTools = $this->VtigerTools ();
				$vtigerTools->setGlobalConfigurationVtiger ();
				$rs = $vtigerTools->getIdClientCrmByCode ( $user->getIntraprintcode() );
				if($rs != null && $rs[0]->id != null){
					//			var_dump($rs[0]->id);exit;
					$success = $admin_tools->synchroNbDevisCommandeCrm($rs[0]->id,$user);
				}
	
			}
		}
		$responseJson = array (
				'success' => $success,'temps'=>(time()-$time)/60
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function deleteProspectsMyHdAction() {
		$xml = simplexml_load_file ( "D:/GIT/MYHD_MASTER/public/list_clients_intraprint.xml" ) or die ( "Error: Cannot create object" );
		// print_r($xml);
		// echo $xml->GetThirdPartyListResult->ThirdPartyReference[0]->ThirdPartyCode;
		// var_dump($xml->ThirdPartyReference[1]->ThirdPartyCode);
		
		if (count ( $xml->ThirdPartyReference ) > 0) {
			echo '<p style="">TOTAL = ' . count ( $xml->ThirdPartyReference ) . '</p>';
			foreach ( $xml->ThirdPartyReference as $t ) {
				echo '<p style="color:blue;">' . $t->ThirdPartyCode . '</p>';
				$intraprintcode = $t->ThirdPartyCode;
				
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array (
						'c.idcustomer',
						'c.intraprintcode',
						'c.namecustomer' 
				) )->from ( 'Admin\Entity\Customer', 'c' )->andWhere ( 'c.intraprintcode LIKE :intraprintcode' )->setParameter ( 'intraprintcode', $intraprintcode );
				$results = $qb->getQuery ()->getResult ();
				if (count ( $results ) > 0) {
					foreach ( $results as $c ) {
						echo '<p style="color:green;">-----------> ID MYHD : ' . $c ['idcustomer'] . ' - ' . $c ['intraprintcode'] . ' - ' . $c ['namecustomer'] . '</p>';
					}
				} else {
					echo '<p style="color:red;">-----------> NON TROUVE</p>';
				}
			}
		}
		
		die ();
		$i = $j = $k = 0;
		$codes = array (
				1,
				7,
				8,
				20,
				35,
				36,
				37,
				38 
		);
		$TAB_NOT_EXIST = array ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer',
				'c.representative' 
		) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.representative IN (:codes)' )->setParameter ( 'codes', $codes )->andWhere ( 'c.intraprintcode LIKE :i' )->setParameter ( 'i', 'P%' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $c ) {
				$i ++;
				$codeClient = $c ['intraprintcode'];
				$nameClient = $c ['namecustomer'];
				
				// Existance dans le crm
				$vtigerTools = $this->VtigerTools ();
				$vtigerTools->setGlobalConfigurationVtiger ();
				// $rscrm = $vtigerTools->getInfosClientByCode ( $codeClient );
				$rscrm = $vtigerTools->getInfosClientByCodeOrName ( $codeClient, $nameClient );
				// var_dump($rs);
				$exist = '';
				
				if (count ( $rscrm ) > 0) {
					$exist = '<span style="color:green;"> (Exist sur le CRM) </span>';
					foreach ( $rscrm as $rc ) {
						$k ++;
						// echo '<p style="color:blue;">--CRM => '.$rc->cf_715.' -- '.$rc->accountname.'</p>';
						// echo '<p><b>' . $k . '=>CLIENT : '.$exist.': ' . $c ['idcustomer'] . ' - ' . $codeClient . ' -' . $c ['namecustomer'] . ' ** ' . $c ['representative'] . '</b></p>';
					}
				} else {
					$j ++;
					$exist = '<span style="color:red;"> (Not Exist sur le CRM) </span>';
					echo '<p><b>' . $j . '=>CLIENT : ' . $exist . ': ' . $c ['idcustomer'] . ' - ' . $codeClient . ' -' . $c ['namecustomer'] . ' ** ' . $c ['representative'] . '</b></p>';
					$TAB_NOT_EXIST [] = $c ['idcustomer'];
				}
				
				// echo '<p><b>' . $i . '=>CLIENT : '.$exist.': ' . $c ['idcustomer'] . ' - ' . $codeClient . ' -' . $c ['namecustomer'] . ' ** ' . $c ['representative'] . '</b></p>';
				// die();
			}
		}
		
		die ();
		$i = 0;
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer',
				'c.representative' 
		) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.intraprintcode IS NOT NULL' )->
		// ->andWhere ( 'c.representative IN (:codes)' )->setParameter ( 'codes', $codes )
		andWhere ( 'c.intraprintcode LIKE :i' )->setParameter ( 'i', 'P%' );
		$results = $qb->getQuery ()->getResult ();
		// echo count ( $results ) . ' Prospects <br>';
		if (count ( $results ) > 0) {
			foreach ( $results as $c ) {
				$idProspect = $c ['idcustomer'];
				
				// new HdSearchedCustomer();
				$delete = true;
				$txtLiason = '';
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 's' )->from ( 'Admin\Entity\HdSearchedCustomer', 's' )->where ( 's.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idProspect );
				$rs_SearchedCustomer = $qb->getQuery ()->getResult ();
				if (count ( $rs_SearchedCustomer ) > 0) {
					$delete = false;
					$txtLiason = '<span style="color:green;">(Liée a HdSearchedCustomer)</span>';
				}
				
				$codeClient = $c ['intraprintcode'];
				// echo '========>'.$codeClient.' -- :'.$c['namecustomer'].' <br>';
				
				// Existance dans le crm
				// $vtigerTools = $this->VtigerTools ();
				// $vtigerTools->setGlobalConfigurationVtiger ();
				// $rscrm = $vtigerTools->getInfosClientByCode ( $codeClient );
				// var_dump($rs);
				$exist = '';
				/*
				 * $exist='<span style="color:red;"> (Not Exist sur le CRM) </span>';
				 * if (count ( $rscrm ) > 0) {
				 * $exist='<span style="color:green;"> (Exist sur le CRM) </span>';
				 * }
				 */
				
				// Chercher si on a des clients
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array (
						'c.idcustomer',
						'c.intraprintcode',
						'c.namecustomer',
						'c.representative' 
				) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.namecustomer LIKE :namecustomer' )->setParameter ( 'namecustomer', $c ['namecustomer'] )->andWhere ( 'c.idcustomer != :idcustomer' )->setParameter ( 'idcustomer', $c ['idcustomer'] );
				$rs_clients = $qb->getQuery ()->getResult ();
				
				// echo '+++++++ '.count($rs_clients).' clients.<br>';
				
				if (count ( $rs_clients ) > 0) {
					$i ++;
					echo '<b>' . $i . '=>PROSPECT ' . $txtLiason . ': ' . $c ['idcustomer'] . ' - ' . $codeClient . ' -' . $c ['namecustomer'] . ' ** ' . $c ['representative'] . ' ' . $exist . '</b><br>';
					echo '<p style="color:red;">------> ' . count ( $rs_clients ) . ' clients.</p>';
					foreach ( $rs_clients as $rc ) {
						echo '<p style="color:red;">------> Client : ' . $rc ['idcustomer'] . ' - ' . $rc ['intraprintcode'] . ' - ' . $rc ['namecustomer'] . ' ** ' . $c ['representative'] . '</p>';
					}
					if ($delete) {
						
						// je supprime ses contacts et ses users $idProspect
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'u' )->from ( 'Admin\Entity\User', 'u' )->where ( 'u.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idProspect );
						$rs_users = $qb->getQuery ()->getResult ();
						if (count ( $rs_users ) > 0) {
							foreach ( $rs_users as $u ) {
								echo '----------------------> User : ' . $u->getIdUser () . ' - ' . $u->getLoginuser () . '<br>';
								
								try {
									$this->getEntityManager ()->remove ( $u );
									$this->getEntityManager ()->flush ();
								} catch ( Exception $e ) {
									echo '<p>******Erreur de suppression user********</p>';
								}
							}
						}
						// Je supprime ses contacts
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'ct' )->from ( 'Admin\Entity\Contact', 'ct' )->where ( 'ct.customerid = :customerid' )->setParameter ( 'customerid', $idProspect );
						$rs_contacts = $qb->getQuery ()->getResult ();
						if (count ( $rs_contacts ) > 0) {
							foreach ( $rs_contacts as $contact ) {
								
								// Je supprime prepresscontact
								// new Prepresscontact();
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( 'pc' )->from ( 'Admin\Entity\Prepresscontact', 'pc' )->where ( 'pc.contactcontact = :contactcontact' )->setParameter ( 'contactcontact', $contact->getIdcontact () );
								$rs_prepress_contact = $qb->getQuery ()->getResult ();
								if (count ( $rs_prepress_contact ) > 0) {
									foreach ( $rs_prepress_contact as $pc ) {
										try {
											$this->getEntityManager ()->remove ( $pc );
											$this->getEntityManager ()->flush ();
										} catch ( Exception $e ) {
											echo '<p>******Erreur de suppression prepress contact********</p>';
										}
									}
								}
								
								echo '----------------------> Contact : ' . $contact->getIdcontact () . ' - ' . $contact->getFirstname () . ' - ' . $contact->getLastname () . '<br>';
								try {
									$this->getEntityManager ()->remove ( $contact );
									$this->getEntityManager ()->flush ();
								} catch ( Exception $e ) {
									echo '<p>******Erreur de suppression contact********</p>';
								}
							}
						}
						// Je supprime le prospects
						$prospect = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idProspect );
						try {
							$this->getEntityManager ()->remove ( $prospect );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							echo '<p>******Erreur de suppression prospect********</p>';
						}
					}
					// die ();
				}
			}
		}
		
		exit ();
	}
	/**
	 * Synchro generation code clients CRM Vtiger dans la base de données MYHD
	 */
	public function generateCodeClientsForProspectAction() {
		$code = $this->getEvent ()->getRouteMatch ()->getParam ( 'c' );

		$admin_tools = $this->AdminTools ();
		$success = false;
		$i = 0;
		/**
		 * $codeClient = ALL Synchroniser tous les client
		 */
		//SELECT * FROM `customer` WHERE `intraprintcode` NOT LIKE 'P%' AND `intraprintcode` NOT LIKE 'c%' ORDER BY `namecustomer` ASC
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'c.intraprintcode'
		) )->from ( 'Admin\Entity\Customer', 'c' )->where ( 'c.intraprintcode LIKE :p' )->setParameter ( 'p', 'P%' );
		$results = $qb->getQuery ()->getResult ();
	}
	
	/**
	 * Synchroniser un commercial dans un devis
	 * @return \Zend\View\Model\JsonModel
	 */
	public function synchroCommercialDevisFromCrmAction() {
		$idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$success = false;
		$i = 0;
		if ($idDevis>0){
			$d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $idDevis );
			//$d=new HdQuote();
			$idCustomer=$d->getIdfkclient();
			if ($idCustomer>0){
				$cl = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idCustomer );
				//$cl=new Customer();
				$codeClient=$cl->getIntraprintcode();
				/**
				 * $codeClient
				 */
				if (isset ( $codeClient ) && ! empty ( $codeClient )) {
					$vtigerTools = $this->VtigerTools ();
					$vtigerTools->setGlobalConfigurationVtiger ();
					$rs = $vtigerTools->getInfosClientByCode ( $codeClient );
					// var_dump($rs);
					if (count ( $rs ) > 0) {
						foreach ( $rs as $client ) {
							// echo $client->accountname . ' (id=' . $client->id . ')<br>';
								
							$representativeCode = $representativeMail = '';
							if ($client->assigned_user_id != '') {
								$T = $admin_tools->getRepresentativeInfosByIdcrm ( $client->assigned_user_id );
								if (count($T)>0){
									$representativeCode=$T[0];
									$representativeName=$T[1];
								}
							}
							$intraprintcode = $client->cf_715;
							$idCustomer = $admin_tools->getIdCustomerByCode ( $intraprintcode );
								
							$data = array (
									'idcustomer' => $idCustomer,
									'representative' => $representativeCode,
							);
							$tools_id_customer = $admin_tools->manageCustomer ( $data );
								
							if ($tools_id_customer > 0) {
								$data_devis = array (
										"ID" => $idDevis,										
										"DEVIS_CUSTOMER_MARGIN_CODE" => $representativeName,
										"DEVIS_COMMERCIAL_CODE" => $representativeCode,
								);
								$tools_id_devis = $admin_tools->manageQuote ( $data_devis );
								if ($tools_id_devis>0){
									$success=true;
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
	
}


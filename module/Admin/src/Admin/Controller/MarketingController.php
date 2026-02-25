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
use Admin\Entity\HdMarkCustomer;
use Admin\Entity\HdTemplateEmail;
use Admin\Entity\HdMarketing;
use Admin\Entity\HdMarkLink;
use Admin\Entity\HdMarkTrack;

class MarketingController extends AbstractActionController {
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
	
	public function dtCampagneAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		if($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );

		$admin_tools = $this->AdminTools ();
		$tabjson = array ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type =  $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
	//	var_dump($type,$id);exit;
		if($id!=null){
			if($type=='detailCampagne'){
				$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$id] );
				if (count ( $markCust ) > 0) {
					foreach ( $markCust as $k=>$c ) {
						$tabvalues = array ();
						$checkbox = "";//'<input type="checkbox" title="#'.$c->getId ().'" class="checkboxes" value="' . $c->getId () . '" />';
						$tabvalues [] = $checkbox;
						$tabvalues [] = $c->getNom();
						$tabvalues [] = $c->getEmail();
						$tabvalues [] = $c->getDateEnvoi()!=null?$c->getDateEnvoi()->format('d-m-Y H:i'):'--';
						$marktrack = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkTrack' )->findBy ( ['idMarkCustomer'=>$c->getId()] );
						$tabvalues [] = count($marktrack);
						$vu='<i class="fa fa-times"></i> ';
						if($c->getClicked()){
							$vu='<i class="fa fa-check"></i> ';
							$vu .= $c->getDateLastClic()!=null?'<span class="badge badge-success">'.$c->getDateLastClic()->format('d-m-Y H:i').'</span>':'';
						}
						$tabvalues [] = $vu;
						$tabvalues [] = $marktrack!=null?$marktrack[0]->getAdresseIp():'<i class="fa fa-times"></i>';
						$tabjson [] = $tabvalues;
					}
				}
			}else{
				$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idCustomer'=>$id] );
			//	var_dump(count ( $markCust ));exit;
				if (count ( $markCust ) > 0) {
					foreach ( $markCust as $k=>$c ) {
						$tabvalues = array ();
						$checkbox = "";//'<input type="checkbox" title="#'.$c->getId ().'" class="checkboxes" value="' . $c->getId () . '" />';
						$tabvalues [] = $checkbox;
						$tabvalues [] = $c->getIdMarketing()->getCampagne();
						$tabvalues [] = $c->getNom();
						$tabvalues [] = $c->getEmail();
						$vu='<i class="fa fa-times"></i> ';
						if($c->getClicked()){
							$vu='<i class="fa fa-check"></i> ';
							$vu .= $c->getDateLastClic()!=null?'<span class="badge badge-success">'.$c->getDateLastClic()->format('d-m-Y H:i').'</span>':'';
						}
						$tabvalues [] = $vu;
						//			$tabvalues [] = $c->getDateLastClic()!=null?$c->getDateLastClic()->format('d-m-Y H:i'):'';
						$markLink = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkLink' )->findBy ( ['idMarkCustomer'=>$c->getId ()] );
						$liens='';
						foreach ( $markLink as $l ) {
							$class='';$color='#607D8B';
							$fa='<i class="fa fa-times"></i> ';
							if($l->getClicked()){
								$color='';
								$fa='<i class="fa fa-check"></i> ';
								$class='badge-success';
							}
							$liens .= $fa.'<span class="badge '.$class.'" style="background-color: '.$color.';">'.$l->getName().'</span> <span class="badge badge-success">'.($l->getDateLastClic()!=null?$l->getDateLastClic()->format('d-m-Y H:i'):'').'</span><br>';
						}
						$tabvalues [] = $liens;
						$tabjson [] = $tabvalues;
					}
				}
			}
			
		}else{
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'm' )->from ( 'Admin\Entity\HdMarketing', 'm' );
			$campagne = $qb->getQuery ()->getResult ();
			$request = $this->getRequest ();
			
			
			if (count ( $campagne ) > 0) {
				foreach ( $campagne as $k=>$c ) {
					$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$c->getId ()] );
					$markCust_Clic = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$c->getId (),'clicked'=>1] );
					$btn_lancer=$btn_add_link=$detail='';
					if($markCust!=null){
						$detail = '<span class="row-details row-details-close" id="' . $c->getId () . '"></span> ';
						$btn_add_link = ' <a onclick="addLink('.$c->getId().')" data-toggle="tooltip" title="Ajouter un lien à l\'email de la campagne" class="btn btn-xs green"><i class="fa fa-plus"></i> Lien</a>';
						if($c->getContentEmail()!=null)
							$btn_lancer = '<a onclick="setActionCampagne('.$c->getId().')" data-toggle="tooltip" title="Lancer la campagne" class="btn btn-xs red"><i class="fa fa-rocket"></i> Lancer</a>';
					}
					$tabvalues = array ();
					$checkbox = '<input type="checkbox" title="#'.$c->getId ().'" class="checkboxes" value="' . $c->getId () . '" />';
					$tabvalues [] = $checkbox;
					$tabvalues [] = $c->getId ();
					$tabvalues [] = $detail.$c->getCampagne();
					$tabvalues [] = $c->getType();
					$tabvalues [] = $c->getStatut();
					$tabvalues [] = $c->getDatePlanification()!=null?$c->getDatePlanification()->format('d-m-Y H:i'):'';
					$tabvalues [] = count($markCust);
					$tabvalues [] = count($markCust_Clic);
					$tabvalues [] = 0;
					$btn_edit = ' <a onclick="editContentMail('.$c->getId().')" data-toggle="tooltip" title="Editer le contenue d émail" class="btn btn-xs blue"><i class="fa fa-edit"></i> Editer</a>';
					$tabvalues [] = $btn_lancer.$btn_edit.$btn_add_link;
			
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
	
	public function setMarkActionAction() {
		$admin_tools = $this->AdminTools ();
		$viewModel = new ViewModel ();
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		$info = $this->getEvent ()->getRouteMatch ()->getParam ( 'info' );
		$configs = $this->getServiceLocator ()->get ( 'config' );
		$success=false;
		$msg='Erreur';
		if($type == 'lancerCampagne'){
	//		error_log('wsalt');
	//		var_dump('ffffff');exit;
			$campagne = $this->getEntityManager()->find('Admin\Entity\HdMarketing', $id);
			//	$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$id] );
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'm' )->from ( 'Admin\Entity\HdMarkCustomer', 'm' )->where ( 'm.idMarketing = :idMarketing')->setParameter ( 'idMarketing', $id );
			if($info != 'mail')
				$qb->andWhere ( 'm.dateEnvoi is NULL' );
				$markCust = $qb->getQuery ()->getResult ();
				//		$templates = $this->getEntityManager()->getRepository('Admin\Entity\HdTemplateEmail')->findBy(['typeEmail'=>'MAIL_CAMPAGNE_MARKETING']);
				$mailService=null;
				foreach($markCust as $k=>$c){
					if($k>20)
						break;
					if($k % 20){
						$mailService = $this->getServiceLocator ()->get ( 'acmailer.mailservice.default' );
					}
					//		var_dump();
					//			$content = $templates != null ? $templates[0]->getContentEmail():'';
					$defaultBody = $c->getIdMarketing()->getContentEmail();
					$links = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkLink' )->findBy ( ['idMarkCustomer'=>$c->getId()] );
					$liens='';
					if($links!=null){
						//		$liens .= '<tr><td><p>Envie de d&eacute;velopper votre business d&eacute;couvrez nos services en un seul clic:</p>';
						foreach($links as $l){
							/*	$lien ='<table border="0" cellpadding="15" cellspacing="0" class="templateButton">
							 <tr>
							 <td valign="middle">
							 <div mc:edit="std_content02">
							 <a style="text-decoration: none;color: #1d1600;" href="http://my.havetdigital.fr/lien/'.$l->getTracking().'" target="_blank">'.$l->getName().'</a>
							 </div>
							 </td>
							 </tr>
							 </table>';*/
							$refLink = $info == 'mail'?$l->getLink():"http://my.havetdigital.fr/lien/".$l->getTracking();
							$lien = '<table class="templateButton" style="width: 100%;min-height: 30px;border-radius: 10px;margin-bottom: 10px;"><tr><td><a style="text-decoration: none;color: #1d1600;" href="'.$refLink.'" target="_blank"><span style="height:100%;width:100%">'.$l->getName().'</span></a></td></tr></table><table></table>';
							$liens .= $lien;
							$defaultBody = str_replace ( '{'.$l->getCode().'}', $lien, $defaultBody );
						}
						$liens .= '</td><td>&nbsp;</td></tr>';
							
					}
					$to=$c->getEmail();
					$request = $this->getRequest ();
					if ($request->isPost ()) {
						$data_posted = $request->getPost ();
						$to = $data_posted['mail_test'];
					}
		
					$contactName = $c->getNom()!=null?' '.$c->getNom():'';
					$subject = $c->getIdMarketing()->getSubjectEmail();
					$imgLink = ($info == 'mail')?"http://my.havetdigital.fr/img/marketing/HEADER_MAIL_MARKETING.png":"http://my.havetdigital.fr/lien/".$c->getTracking();
					$img = '<center><img src="'.$imgLink.'" mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext /></center>';
					$imgHeader = '<img src="http://my.havetdigital.fr/img/marketing/HEADER_MAIL_CAMPAGNE.png" style="margin-top: 15px;"
								id="headerImage campaign-icon" mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext />';
					//		var_dump($to);exit;
					$keyword = array (
							"{header_mail_img}",
							"{name}",
							//			"{nameUser}",
							"{liens}",
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}"
					);
					$company_name = $configs ['site_config'] ['name'];
					$company_adress_l_1 = $configs ['site_config'] ['adresse_l_1'];
					$company_adress_l_2 = $configs ['site_config'] ['adresse_l_2'];
					$company_tel = $configs ['site_config'] ['tel'];
					$keyreplace = array (
							$imgHeader,
							$contactName,
							//		$nameUser,
							$liens,
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel
					);
					$newBodyMail = str_replace ( $keyword, $keyreplace, $defaultBody );
					$body = $img.$newBodyMail;
		
					$data = array (
							'body_mail' => $body,
							'title_mail' => $subject//$c->getIdMarketing()->getNom()
					);
					$template = 'template_mail';
					// l'email d'envoi de fichier devis doit partir aussi à fab@havetdigital.fr ['mail_config']['fab_mail']
					$mail_to_array = array (
							$to
					);
					$from = $c->getIdMarketing()->getSourceEmail()!=null?$c->getIdMarketing()->getSourceEmail():'ne-pas-repondre@havetdigital.fr';
					$mail_bcc_array = [];//'mhidaoui@havetdigital.fr'
					//		var_dump($mail_to_array, $mail_bcc_array, $subject, $template, $data);exit;
					$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $subject, $template, $data, null, $from, $mailService );
		
					if($info == 'mail')
						break;
					elseif($success){
						$c->setDateEnvoi(new \DateTime());
						$this->getEntityManager ()->persist ( $c );
						$this->getEntityManager ()->flush ();
					}
				}
				$response = ['success' => $success,'message'=>''];
				die( json_encode ($response));
		}elseif ($type == 'lancerCampagneCmd'){
			$continue=true;
			$i=0;
			while($continue){
				$i++;
				$url = "http://".$_SERVER['SERVER_NAME']."/set_mark_action/lancerCampagne/$id";
				//			$is_ok = http_response($url);
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
				curl_setopt($ch, CURLOPT_URL, $url);
				//			curl_setopt($ch, CURLOPT_HEADER, TRUE);
				//			curl_setopt($ch, CURLOPT_NOBODY, TRUE); // remove body
		
				$head = curl_exec($ch);
				var_dump($url,$head);
				$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				curl_close($ch);
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'm' )->from ( 'Admin\Entity\HdMarkCustomer', 'm' )->where ( 'm.idMarketing = :idMarketing')->setParameter ( 'idMarketing', $id );
				$qb->andWhere ( 'm.dateEnvoi is NULL' );
				$markCust = $qb->getQuery ()->getResult ();
				error_log("reponse curl campagnnne : $i : $httpCode nb client : ".count($markCust));
				if($markCust==null){
					$continue=false;
				}
				if($i % 5 && $i > 2)
					sleep(600);
			}
			die("Fin de la campagne $id");
		}
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		if($loggedUser == NULL)
			return $this->redirect ()->toRoute ( "login" );
		
		if($type == 'importMarkClients'){
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				$campagnes = explode(',',$data_posted['data']);
		//		var_dump($campagnes);exit;
				$compt = 0;
				$datetime = new \DateTime ( 'Y' );
				$config = $this->getServiceLocator ()->get ( 'config' );
				$uploadPath = $config ['module_config'] ['excel_location'];
				// Save Uploaded file
				$adapter = new \Zend\File\Transfer\Adapter\Http ();
				// print_r($adapter->getFileInfo());
				$fileInfo = $adapter->getFileInfo ();
					
				$newUploadPath = $uploadPath . '/Importation/temp.xls';
					
				$adapter->setDestination ( $uploadPath );
				$tab = array ();
				if ($adapter->receive ( $fileInfo ['file'] ['name'] )) {
					$path = $uploadPath . '/' . $fileInfo ['file'] ['name'];
					$globalArray = $admin_tools->getXlsData ( $path,1,true );
					foreach($campagnes as $c){
						$campagne = $this->getEntityManager()->find('Admin\Entity\HdMarketing', $c);
						foreach ( $globalArray[0] as $tabArray ){
							if($tabArray['EMAIL']!=null){
								$client = new HdMarkCustomer();
								$customer = null;
								$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['email' => $tabArray['EMAIL'],'idMarketing'=>$c] );
								if($markCust!=null){
									$client = $markCust[0];
								}else{
									$customers = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy(['intraprintcode'=>$tabArray['NUMERO COMPTE']]);
									$customer = $customers!=null?$customers[0]:null;
									$client->setIdCustomer($customer);
									$tracking=$admin_tools->getTrackingCode('Email');
									$client->setTracking($tracking);
								}
									
								$client->setEmail($tabArray['EMAIL']);
								isset($tabArray['CONTACT'])?$client->setNom($tabArray['CONTACT']):'';
								$client->setIdMarketing($campagne);
								$this->getEntityManager ()->persist ( $client );
								$this->getEntityManager ()->flush ();
							}
						}
					}
				}
			}
			$response = ['success' => $success,'message'=>''];
			die( json_encode ($response));
		}elseif($type == 'editContentMail'){
			
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
		//		var_dump($data_posted);exit;
				$campagne = $this->getEntityManager()->find('Admin\Entity\HdMarketing', $data_posted['ID_CAMPAGNE']);
				if($campagne){
					$campagne->setSourceEmail($data_posted['LABEL_SRC']);
					$campagne->setSubjectEmail($data_posted['LABEL_Subject']);
					$campagne->setContentEmail($data_posted['CONTENT_TPL_EMAIL']);
					$this->getEntityManager ()->persist ( $campagne );
					$this->getEntityManager ()->flush ();
					$msg='Enregistré avec succès';
					$success=true;
				}
			}
			$response = ['success' => $success,'message'=>$msg];
			die( json_encode ($response));
		}elseif($type == 'addImgTemplate'){
			$msg = $success = '';
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				$adapter = new \Zend\File\Transfer\Adapter\Http ();
				$fileInfo = $adapter->getFileInfo ();
				$uploadPath = 'public/img/marketing';
				$adapter->setDestination ( $uploadPath );
				$tab = array ();
				if ($adapter->receive ( $fileInfo ['file'] ['name'] )) {
				//	$path = $uploadPath . '/' . $fileInfo ['file'] ['name'];
					$imgTemplate = '<center><img src="http://'.$_SERVER['SERVER_NAME'].'/img/marketing/'.$fileInfo ['file'] ['name'].'" style="margin-top: 15px;"
								mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext /></center>';
					$campagne = $this->getEntityManager()->find('Admin\Entity\HdMarketing', $id);
					$campagne->setContentEmail($imgTemplate);
					$this->getEntityManager ()->persist ( $campagne );
					$this->getEntityManager ()->flush ();
			//		var_dump($path);
				}
	//			var_dump($id,$data_posted);exit;
			}
			$response = ['success' => $success,'message'=>$msg];
			die( json_encode ($response));
		}elseif($type == 'addLink'){
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
		//		var_dump($data_posted);exit;
		//		$campagne = $this->getEntityManager()->find('Admin\Entity\HdMarketing', $data_posted['ID_CAMPAGNE']);
				$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$data_posted['ID_CAMPAGNE']] );
				foreach($markCust as $c){
					$links = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkLink' )->findBy ( ['idMarkCustomer'=>$c->getId(),'name'=>$data_posted['Name']] );
					if($links == null){
						$links = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkLink' )->findBy ( ['idMarkCustomer'=>$c->getId()],['id'=>'DESC'] );
						$code = 0;
						if($links != null ){
							$code = (int) filter_var($links[0]->getCode(), FILTER_SANITIZE_NUMBER_INT);
						}
						$code++;
						$tracking=$admin_tools->getTrackingCode('Lien');
						
						$link = new HdMarkLink();
						$link->setName($data_posted['Name']);
						$link->setCode("lien$code");
						$link->setLink($data_posted['Link']);
						$link->setTracking($tracking);
						$link->setIdMarkCustomer($c);
						$this->getEntityManager ()->persist ( $link );
						$this->getEntityManager ()->flush ();
						$msg='Crée avec succès';
						$success=true;
					}
				}
			}
			$response = ['success' => $success,'message'=>$msg];
			die( json_encode ($response));
		}elseif($type == 'addCampagne'){
			$request = $this->getRequest ();
			if ($request->isPost ()) {
				$data_posted = $request->getPost ();
				$campagne = new HdMarketing();
				$campagne->setCampagne($data_posted['Campagne']);
				$dt = \DateTime::createFromFormat ( "d-m-Y H:i", $data_posted['DatePlanification'] );
				$campagne->setDatePlanification($dt);
				$campagne->setDateCreation(new \DateTime());
				$campagne->setStatut($data_posted['Statut']);
				$campagne->setType($data_posted['Type']);
				$this->getEntityManager ()->persist ( $campagne );
				$this->getEntityManager ()->flush ();
				$msg='Créée avec succès';
				$success=true;
			}
			$response = ['success' => $success,'message'=>$msg];
			die( json_encode ($response));
		}
		$viewModel->setVariables ( array (
				'id' => ''
		) )->setTerminal ( true );
		return $viewModel;
	}
	
	public function getformmarketingtemplateAction(){
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idMark = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		// var_dump($id);
		$TemplateEmail = $markLink = null;
		$date = new \DateTime ();
		$datenow = $date->format ( 'd-m-Y H:i:s' );
		$TemplateEmail = new HdTemplateEmail();
		if ($id > 0) {
			$TemplateEmail = $this->getEntityManager ()->find ( 'Admin\Entity\hdTemplateEmail', $id );
			$SourceMail=$TemplateEmail->getSourceMail();
			$SubjectEmail=$TemplateEmail->getSubjectEmail();
			$ContentEmail = $TemplateEmail->getContentEmail();
			// $TemplateEmail=new HdTemplateEmail();
			// $TemplateEmail->getContentEmail();
				
			// if($TemplateEmail){
			// $CONTENT_TPL_EMAIL=null;
			// $CONTENT_TPL_EMAIL=str_replace('{{', '<?',$TemplateEmail->getContentEmail());
			// $CONTENT_TPL_EMAIL=str_replace('}}', '? >', $CONTENT_TPL_EMAIL);
			// }
		}else{
			$campagne = $this->getEntityManager ()->find ( 'Admin\Entity\HdMarketing', $idMark );
			$SourceMail=$campagne->getSourceEmail();
			$SubjectEmail=$campagne->getSubjectEmail();
			$ContentEmail = $campagne->getContentEmail();
			$markCust = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkCustomer' )->findBy ( ['idMarketing'=>$idMark] );
			if($markCust!=null){
				$markLink = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdMarkLink' )->findBy ( ['idMarkCustomer'=>$markCust[0]->getId ()] );
			}
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'idCampagne'=>$idMark,
				'markLink'=>$markLink,
				'SourceMail'=>$SourceMail!=null?$SourceMail:'ne-pas-repondre@havetdigital.fr',
				'SubjectEmail'=>$SubjectEmail,
				'ContentEmail'=>$ContentEmail,
				'TemplateEmail' => $TemplateEmail,
				'datenow' => $datenow
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function TrackAction(){
		$admin_tools = $this->AdminTools ();
		$info = $this->getEvent ()->getRouteMatch ()->getParam ( 'val' );
		$track = substr($info,0,1);
		if(strtolower($track) == 'e'){
			header('Content-type: image/png');
			readfile('http://my.havetdigital.fr/img/marketing/HEADER_MAIL_MARKETING.png');
			$customers = $this->getEntityManager()->getRepository('Admin\Entity\HdMarkCustomer')->findBy(['tracking'=>$info]);
			if($customers != null){
				$ip = $admin_tools->getUserIpAddr();
				$customer = $customers[0];
				$customer->setClicked(1);
				$customer->setDateLastClic(new \DateTime());
				$this->getEntityManager ()->persist ( $customer );
				$this->getEntityManager ()->flush ();
					
				$markTrack = new HdMarkTrack();
				$markTrack->setDateClic(new \DateTime());
				$markTrack->setAdresseIp($ip);
				$markTrack->setIdMarkCustomer($customer);
				$this->getEntityManager ()->persist ( $markTrack );
				$this->getEntityManager ()->flush ();
			}
		}elseif(strtolower($track) == 'l'){
			$liens = $this->getEntityManager()->getRepository('Admin\Entity\HdMarkLink')->findBy(['tracking'=>$info]);
			if($liens != null){
				$lien = $liens[0];
				$lien->setClicked(1);
				$lien->setDateLastClic(new \DateTime());
				$this->getEntityManager ()->persist ( $lien );
				$this->getEntityManager ()->flush ();
		
				$markTrack = new HdMarkTrack();
				$markTrack->setDateClic(new \DateTime());
				$markTrack->setIdMarkLink($lien);
				$this->getEntityManager ()->persist ( $markTrack );
				$this->getEntityManager ()->flush ();
				return $this->redirect()->toUrl($lien->getLink());
			}
		}
		die('Fin');
	}
	public function getInfoCampagneAction() {
		$id = $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		if($type == 'list'){
			
		}
		$viewModel = new ViewModel ();
		$viewModel->setVariables ( array (
				'idCampagne'=>$id
		) )->setTerminal ( true );
		return $viewModel;
	}
	public function searchAction() {}
	public function setActionAction() {}
}


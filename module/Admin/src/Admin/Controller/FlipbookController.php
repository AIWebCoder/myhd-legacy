<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\HdFilesGlobal;
use Admin\Entity\HdFormcontactGlobal;
use Admin\Entity\HdHistoryRenvoieMailNews;
use Admin\Entity\HdSearchedCustomer;
use Admin\Entity\QQuestion;
use Admin\Entity\QAnswer;
use Admin\Entity\QTest;
use Admin\Entity\QResponse;
use Admin\Entity\QAvis;
use Admin\Entity\QTheme;
use Admin\Entity\Customer;
use Admin\Entity\User;
use Admin\Entity\QInvitationHistory;
use Admin\Entity\HdAppHistory;
use Admin\Entity\HdTache;

class FlipbookController extends AbstractActionController {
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
		$idFile = $_GET ["k"];
		$pathFile = null;
		if ($idFile > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesGlobal', 'f' )->where ( 'f.id = :id' )->setParameter ( 'id', $idFile )->orderBy ( 'f.id', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				if ($rs [0]->getPath ()) {
					$path = $rs [0]->getPath ();
					$pathFile = base64_decode ( $path );
				}
			}
		}
		
		// var_dump($pathFile);
		if ($pathFile == null) {
			return new JsonModel ( array (
					'ERREUR' 
			) );
			exit ();
		}
		// $pathFile='FLIPBOOK/DEPOT_PDF/CAT.pdf';
		$viewModel = new ViewModel ( array (
				'pathFile' => $pathFile 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function filesAction() {
		$viewModel = new ViewModel ();
		// $viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sourceDatatableFilesAction() {
		$tabjson = array ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesGlobal', 'f' )->orderBy ( 'f.id', 'DESC' );
		
		$fichiers = $qb->getQuery ()->getResult ();
		if (count ( $fichiers ) > 0) {
			foreach ( $fichiers as $f ) {
				
				// $f = new HdFilesGlobal();
				
				$path = base64_decode ( $f->getPath () );
				
				$fileName = $f->getNamefile ();
				$tab = explode ( '.', $fileName );
				$extension = null;
				$btn_show = '';
				if (count ( $tab ) > 0) {
					$extension = strtolower ( $tab [1] );
				}
				$video = false;
				if ($extension != null) {
					if (in_array ( $extension, array (
							'jpg',
							'gif',
							'png'
					) )) {
						$btn_show = '<a data-toggle="tooltip" title="Visualiser le pdf" href="/' . $path . '" class="fancybox-button btn btn-xs yellow" rel="gallery" data-rel="fancybox-button"><i class="fa fa-search"></i></a>';
					}
					if ($extension == 'pdf') {
						$btn_show = '<a data-toggle="tooltip" title="Visualiser le pdf" href="/' . $path . '" class="fancybox-button btn btn-xs blue" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
					}elseif(in_array ( $extension, array ('avi','mp4'))) {
						$video = true;
						$btn_show = '<a data-toggle="tooltip" title="Visualiser la vidéo" href="/' . $path . '" class="fancybox-button btn btn-xs purple" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-video-camera"></i></a>';
					}
				}
				
				$tabvalues = array ();
				// <th class="table-checkbox">
				$spanCheckbox = '';
				if ($f->getUrlnewsletterfile () != '' && $f->getNamenewsletter () != '') {
					$spanCheckbox = '<input type="checkbox" class="checkboxes" name="SELECTION[' . $f->getId () . ']" value="' . $f->getId () . '" />';
				}
				$tabvalues [] = $spanCheckbox;
				// <th>Compagne</th>
				$btn_edit = ' <button title="Editer" type="button" onclick="EDIT_FILE(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button> ';
				$tabvalues [] = $btn_edit . $f->getNamenewsletter ();
				// <th>Fichier</th>
				$tabvalues [] = $f->getNamefile ();
				// <th>Date</th>
				$tabvalues [] = ($f->getUploaddate () != null) ? $f->getUploaddate ()->format ( 'd-m-Y H:i:s' ) : '';
				
				// <th>Action</th>
				
				// <th>Url</th>
		//		$inputUrl = '';
		//		if(!$video){
				$inputUrl = "<div class='input-group'><input class='form-control' value='" . $f->getUrlnewsletterfile () . "' id='url_" . $f->getId () . "'  type='text'><span class='input-group-btn'><button id='lonbtnb' data-clipboard-action='copy' data-toggle='tooltip' title='Copier url' data-clipboard-target='#url_" . $f->getId () . "' class='btn blue clipboard' type='button'><i id='icn-a' class='fa fa-clipboard'></i></button></span></div>";
		//		}
				$tabvalues [] = $inputUrl;

				$btn_delete = '<button title="Supprimer le fichier" type="button" onclick="DLF(' . $f->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				$btn_edit = $btn_url_newsletter = '';
				if(!$video){
					$btn_url_newsletter = '<a title="Visualiser le dépliant" target="_blank" href="' . $f->getUrlnewsletterfile () . '" class="btn btn-xs green"><i class="fa fa-search"></i></a>';
				}
				$btn_renvoyer_news_letter = '';
				
				$tabvalues [] = $btn_edit . $btn_delete . $btn_show . $btn_url_newsletter . $btn_renvoyer_news_letter;
				
				$tabjson [] = $tabvalues;
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function getpluploadfilesAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function uploadFilesProcessingAction() {
		$admin_tools = $this->AdminTools ();
		if ($this->getRequest ()->isPost ()) {
			
			$dateNow = new \DateTime ();
			$folderYear = $dateNow->format ( 'Y' );
			
			$config = $this->getServiceLocator ()->get ( 'config' );
			$path_upload = $config ['module_config'] ['depot_flipbook'];
			// var_dump($path_upload);
			$_destinationPath = 'public/' . $path_upload;
			
			// var_dump($_destinationPath);
			// Get the original file name from $_FILES
			$file_name = $_FILES ['file'] ['name'];
			// Remove any characters you don't want
			// The below code will remove anything that is not a-z, 0-9 or a dot.
			$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
			$newNamePdf = 'G_' . $file_name;
			
			$pathRootOldPdf = $_destinationPath . '/' . $file_name;
			$pathRootNewNamePdf = $_destinationPath . '/' . $newNamePdf;
			
			$path_a_encoder = $path_upload . '/' . $newNamePdf;
			
			// var_dump($pathRootOldPdf.' =====>'.$pathRootNewNamePdf);
			// die();
			
			if (file_exists ( $pathRootNewNamePdf )) {
				unlink ( $pathRootNewNamePdf );
			}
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
							'ID' => 0,
							'PATH_FILE' => base64_encode ( $path_a_encoder ),
							'UPLOAD_DATE' => $dateNow,
							'NAME_FILE' => $newNamePdf 
					);
					
					$tools_id_file = $admin_tools->manageFileGlobal ( $data_file );
					
					if ($tools_id_file > 0) {
						$url = "http://" . $_SERVER ['HTTP_HOST'] . '/visualisation?k=' . $tools_id_file;
						$tab = explode ( '.', $newNamePdf );
						$extension = null;
						if (count ( $tab ) > 0) {
							$extension = strtolower ( $tab [1] );
						}
						if (isset($extension)){
							if(in_array ( $extension, array ('avi','mp4'))) {
								$url =null;
							}
						}
						
						$data_file = array (
								'ID' => $tools_id_file,
								'FILE_URL_NEWSLETTER' => $url 
						);
						$tools_id_file = $admin_tools->manageFileGlobal ( $data_file );
					}
				}
			}
		}
		exit ();
	}
	public function deleteFilesGlobalAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					
					$fichier = $this->getEntityManager ()->find ( 'Admin\Entity\HdFilesGlobal', $id );
					// $fichier=new HdFilesGlobal();
					$chemin_vers_fichier = 'public/' . base64_decode ( $fichier->getPath () );
					
					// var_dump($chemin_vers_fichier);die();
					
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
	public function formsendnewsletterAction() {
		$isFicheSynthese = $this->getEvent ()->getRouteMatch ()->getParam ( 'source' );
		$files_selected = array ();
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$files_selected = $data_posted ['selection'];
		}
		
		/*
		 * $file=null;
		 * if ($idFile>0){
		 * $qb = $this->getEntityManager ()->createQueryBuilder ();
		 * $qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesGlobal', 'f' )
		 * ->where('f.id = :id')->setParameter('id',$idFile)
		 * ->orderBy ( 'f.id', 'DESC' );
		 * $rs = $qb->getQuery ()->getResult ();
		 * if(count($rs)>0){
		 * $file=$rs[0];
		 * }
		 * }
		 */
		
		if ($request->isPost () && count ( $files_selected ) == 0) {
			return new JsonModel ( array (
					'ERREUR' 
			) );
			exit ();
		}
		$viewModel = new ViewModel ( array (
				'ficheSynthese' => $isFicheSynthese, 
				'files_selected' => $files_selected 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function formSendNewsletterProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idFile = (isset ( $data_posted ['FORM_NEWSLETTER_FILE_ID'] )) ? $data_posted ['FORM_NEWSLETTER_FILE_ID'] : 0;
			
			$files_ids = $data_posted ['SELECTION'];
			
			$stringmails = (isset ( $data_posted ['FORM_NEWSLETTER_MAIL'] )) ? $data_posted ['FORM_NEWSLETTER_MAIL'] : '';
			
			$tabMails=explode(',', $stringmails);
			
			//var_dump($tabMails);die();
			
			//$nameVariable = (isset ( $data_posted ['FORM_NEWSLETTER_NAME'] )) ? $data_posted ['FORM_NEWSLETTER_NAME'] : '';
			$content = (isset ( $data_posted ['FORM_NEWSLETTER_CONTENT'] )) ? $data_posted ['FORM_NEWSLETTER_CONTENT'] : '';
			
			if (count ( $files_ids ) > 0 && count ( $tabMails )>0) {
				foreach($tabMails as $tabMail){
					//$successCheckEmail = $admin_tools->checkMailExistance ( $mail );
					$successCheckEmail =true;
					$urls = array ();
					$tabHtmlNewsLetter=array();
					$datas_names_news = '';
					$dynamique_mail_subject='';
					foreach ( $files_ids as $idFile ) {
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesGlobal', 'f' )->where ( 'f.id = :id' )->setParameter ( 'id', $idFile )->orderBy ( 'f.id', 'DESC' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							$file = $rs [0];
							$urlToCatalogue = $file->getUrlnewsletterfile ();
							$compagneNewsLetterName = $file->getNamenewsletter ();
							if ($urlToCatalogue != '') {
								if ($compagneNewsLetterName != '') {
									$dynamique_mail_subject.=$compagneNewsLetterName . ';';
									$urls [$compagneNewsLetterName] = $urlToCatalogue;
									$datas_names_news .= $compagneNewsLetterName . ';';
								}
							}
							
							if ($file->getIshtmlnewsletter()==1){
								$tabHtmlNewsLetter [$idFile] = $file->getCodehtmlnewsletter();
							}
							
						}
					}
					// var_dump($urls);
					// die();
					if ($successCheckEmail == true) {
						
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
						
						$mail_to_array = $tabMail;
						$mail_bcc_array = array (
								$dev1_mail,$dev2_mail,$dev3_mail 
						);
						$mail_subject = $dynamique_mail_subject;
						$template = 'template_mail_newsletter';
						$data = array (
								'type_mail' => 'NEWS_LETTER',
								'titre' => $mail_subject,
								//'nameVariable' => $nameVariable,
								'content' => $content,
								'urls' => $urls,
								'tabHtmlNewsLetter'=>$tabHtmlNewsLetter,
								'urlToContact' => "http://" . $_SERVER ['HTTP_HOST'] . '/contact',
								'company_name'=>$company_name,
								'company_adress_l_1'=>$company_adress_l_1,
								'company_adress_l_2'=>$company_adress_l_2,
								'company_tel'=>$company_tel,
						);
						// var_dump($data);
						// die();
						$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null );
					}
					$success = $successCheckEmail;
					// ENREGISTRER HISTORIQUE
					$dateNow = new \DateTime ();
					$data_history = array (
							'ID' => 0,
							'HISTORY_DATE' => $dateNow,
							'HISTORY_MAIL' => $stringmails,
							//'HISTORY_NAME' => $nameVariable,
							'HISTORY_COMMENT' => $content,
							'HISTORY_IDSFILESNEWS' => $datas_names_news,
							'HISTORY_ETATSEND' => $success 
					);
					
					$tools_id = $admin_tools->manageHistoryRenvoieMailNews ( $data_history );
				}
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function formulairecontactAction() {
		$viewModel = new ViewModel ();
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function formContactProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$request = $this->getRequest ();
		$success = false;
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$data_contact = array (
					"ID" => 0,
					"CONTACT_DATE" => new \DateTime (),
					"CONTACT_SUBJECT" => $data_posted ["FORM_SUBJECT"],
					"CONTACT_SOCIETE" => $data_posted ["FORM_SOCIETE"],
					"FORM_DEJA_CLIENT" => (isset ( $data_posted ["FORM_DEJA_CLIENT"] )) ? $data_posted ["FORM_DEJA_CLIENT"] : '',
					"CONTACT_NOM" => $data_posted ["FORM_NOM"],
					"CONTACT_PRENOM" => $data_posted ["FORM_PRENOM"],
					"CONTACT_EMAIL" => $data_posted ["FORM_EMAIL"],
					"CONTACT_TEL" => $data_posted ["FORM_TEL"],
					"CONTACT_MSG" => $data_posted ["FORM_MSG"] 
			);
			
			$tools_id = $admin_tools->manageFormContactGlobal ( $data_contact );
			
			if ($tools_id > 0) {
				$mail_to_array = array (
						'lhavet@havetdigital.fr',
						'service@havetdigital.fr',
						'studio@havetdigital.fr',
						'hbriere@havetdigital.fr'
				);
				$mail_bcc_array = array (
						'lhavet@havetdigital.fr',
						'hbriere@havetdigital.fr'
				);
				$mail_subject = 'Suivie des données issues du formulaire de contact havet digital';
				$template = 'template_mail_newsletter';
				$data = array (
						'type_mail' => 'FORM_CONTACT',
						'titre' => $mail_subject,
						'id' => $tools_id,
						'sujet' => $data_posted ["FORM_SUBJECT"],
						'client' => $data_posted ["FORM_SOCIETE"],
						'dejaClient' => (isset ( $data_posted ["FORM_DEJA_CLIENT"] )) ? 'Oui' : 'Non',
						'nom' => $data_posted ["FORM_NOM"] . ' ' . $data_posted ["FORM_PRENOM"],
						'mail' => $data_posted ["FORM_EMAIL"],
						'tel' => $data_posted ["FORM_TEL"],
						'msg' => $data_posted ["FORM_MSG"] 
				);
				$success = $admin_tools->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null );
				
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function formeditfileAction() {
		$idFile = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$file = null;
		$extension=null;
		if ($idFile > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\HdFilesGlobal', 'f' )->where ( 'f.id = :id' )->setParameter ( 'id', $idFile )->orderBy ( 'f.id', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$file = $rs [0];
				
				$fileName = $file->getNamefile ();
				$tab = explode ( '.', $fileName );
				if (count ( $tab ) > 0) {
					$extension = strtolower ( $tab [1] );
				}
				
			}
		}
		if ($idFile == null) {
			return new JsonModel ( array (
					'ERREUR' 
			) );
			exit ();
		}
		$viewModel = new ViewModel ( array (
				'file' => $file,
				'extension'=>$extension
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function formEditFileProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$success = true;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$url = (isset ( $data_posted ["FORM_URL"] )) ? $data_posted ["FORM_URL"] : null;
			$isHtml = (isset ( $data_posted ["FORM_IS_HTML"] )) ? $data_posted ["FORM_IS_HTML"] : 0;
			$codeHtml = (isset ( $data_posted ["FORM_CODE_HTML"] )) ? $data_posted ["FORM_CODE_HTML"] : '';
			
			// 1 - stocker dans la table hd_files_supplier
			$data_file = array (
					'ID' => $data_posted ['FILE_ID'],
					'NAME_NEWSLETTER' => $data_posted ['FORM_COMPAGNE'],
					'FILE_URL_NEWSLETTER' => $url,
					'FILE_IS_HTML_NEWSLETTER' => $isHtml,
					'FILE_CODE_HTML_NEWSLETTER' => $codeHtml
			);
			
			$tools_id_file = $admin_tools->manageFileGlobal ( $data_file );
			if ($tools_id_file > 0) {
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sourceDatatableHistoFormContactAction() {
		$tabjson = array ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdFormcontactGlobal', 'f' )->orderBy ( 'f.id', 'DESC' );
		
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $h ) {
				// $h = new HdFormcontactGlobal();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $h->getId () . '" />';
				// <th>Référence</th>
				$tabvalues [] = '#' . $h->getId ();
				// <th>Date</th>
				$tabvalues [] = ($h->getDatecontact () != null) ? $h->getDatecontact ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Sujet</th>
				$tabvalues [] = $h->getSubjectcontact ();
				// <th>Client</th>
				$spanDejaClient = '';
				if ($h->getDejaclient () == 1) {
					$spanDejaClient = ' <span class="badge badge-success">Déjà client</span>';
				}
				$tabvalues [] = $h->getCustomercontact () . $spanDejaClient;
				// <th>Contact</th>
				$tabvalues [] = $h->getFirstnamecontact () . ' ' . $h->getLastnamecontact ();
				// <th>Email</th>
				$tabvalues [] = $h->getEmailcontact ();
				// <th>Tél</th>
				$tabvalues [] = $h->getTelcontact ();
				// <th>Message</th>
				$message = $h->getMsgcontact ();
				if (strlen ( $h->getMsgcontact () ) > 50) {
					$message = substr ( $h->getMsgcontact (), 0, 50 ) . ' ...';
				}
				$spanMessage = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $h->getMsgcontact () . '" data-original-title="Message" class="popovers" style="cursor:pointer;color:#333333;">' . $message . '</a>';
				$tabvalues [] = $spanMessage;
				
				$tabjson [] = $tabvalues;
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function sourceDatatableHistoRenvoieNewsletterAction() {
		$tabjson = array ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdHistoryRenvoieMailNews', 'f' )->orderBy ( 'f.id', 'DESC' );
		
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $h ) {
				// $h = new HdHistoryRenvoieMailNews();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $h->getId () . '" />';
				// <th>Référence</th>
				$tabvalues [] = '#' . $h->getId ();
				// <th>Date</th>
				$tabvalues [] = ($h->getDatesend () != null) ? $h->getDatesend ()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Adresse mail</th>
				$tabvalues [] = $h->getMailsend ();
				// <th>Compagne newletter</th>
				$spanCompagne = '';
				if ($h->getIdsfilesnewsletter () != null && $h->getIdsfilesnewsletter () != '') {
					$spanCompagne = '<span class="badge badge-primary">' . $h->getIdsfilesnewsletter () . '</span>';
				}
				$tabvalues [] = $spanCompagne;
				//Nom
				$tabvalues [] = ($h->getName ()!='')?$h->getName ():'--';
				//Comment
				$tabvalues [] = ($h->getComment ()!='')?$h->getComment ():'--';
				// <th>Etat</th>
				$span = '<span class="badge badge-danger">Mail non envoyé</span>';
				if ($h->getEtatsend () == 1) {
					$span = '<span class="badge badge-success">Mail envoyé</span>';
				}
				$tabvalues [] = $span;
				
				$tabjson [] = $tabvalues;
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function importXlsMailsCustomerAction() {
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
				$ROOT_DIR = $config ['tools_config'] ['ROOT_DIR'];
				//var_dump($data_posted);exit;
				if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_xlsx )) {
					/**
					 * Début de la génération des codes barres
					 */
					if(isset($data_posted['br_qte']) && $data_posted['br_qte'] > 0){
						$x = isset($data_posted['br_x']) && $data_posted['br_x'] > 0 ? $data_posted['br_x']:15;
						$y = isset($data_posted['br_y']) && $data_posted['br_y'] > 0 ?$data_posted['br_y']:30;
						$w = isset($data_posted['br_w']) && $data_posted['br_w'] > 0 ?$data_posted['br_w']:27;
						$n = isset($data_posted['br_n']) && $data_posted['br_n'] > 0 ?$data_posted['br_n']:6;
						$start = $data_posted['br_start'];
						$qte = $data_posted['br_qte'];
						$restart = isset($data_posted['br_restart']) && $data_posted['br_restart'] > 0 ?$data_posted['br_restart']:$qte+$start;
						$pdf_file = $admin_tools->generatePngBR($start,$restart,$n,$qte,$x,$y,$w,$_destinationPath,$ROOT_DIR.$path_xlsx);
						$pdf_file = explode('public/',$pdf_file);
						die(json_encode ( ['url' => $pdf_file[1]] ));
					}
					/**
					 * Fin de la génération des codes barres
					 */
					$headerRow = 1;
					$globalArray = $admin_tools->getXlsData ( $path_xlsx, $headerRow );
					foreach ( $globalArray as $data ) {
						$email = $data ['Email Address'];
						if (isset ( $email )) {
							$tabInfosCustomerContact = $admin_tools->getCustomerContactByEmail ( $email );
							$idSearchedCustomer = $admin_tools->checkSearchedCustomer ( $email );
							
							if (count ( $tabInfosCustomerContact ) > 0) {
								$idContact = $tabInfosCustomerContact ['ID_CONTACT'];
								$idCustomer = $tabInfosCustomerContact ['ID_CUSTOMER'];
								
								$customer = $this->getEntityManager ()->find ( 'Admin\Entity\Customer', $idCustomer );
								$contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $idContact );
								
								$data_searched = array (
										'ID' => $idSearchedCustomer,
										'EMAIL' => $email,
										'ID_CUSTOMER' => $customer,
										'ID_CONTACT' => $contact,
										'ETAT_SEARCHE' => 1 
								);
								$tools_id = $admin_tools->manageSearchedCustomer ( $data_searched );
							} else {
								$data_searched = array (
										'ID' => $idSearchedCustomer,
										'EMAIL' => $email,
										'ID_CUSTOMER' => null,
										'ID_CONTACT' => null,
										'ETAT_SEARCHE' => 0 
								);
								$tools_id = $admin_tools->manageSearchedCustomer ( $data_searched );
							}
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
	
	// sourceDatatableSearchedClientsContacts
	public function sourceDatatableSearchedClientsContactsAction() {
		$tabjson = array ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$select = $qb->select ( 's' )->from ( 'Admin\Entity\HdSearchedCustomer', 's' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$etat_appel = (isset ( $data_posted ['ETAT_APPEL'] )) ? $data_posted ['ETAT_APPEL'] : '';
			// FILTRE PAR STATUS
			if (isset ( $etat_appel ) && ! empty ( $etat_appel )) {
				$iscalled = 2;
				if ($etat_appel == 'APPEL') {
					$iscalled = 1;
				} elseif ($etat_appel == 'NO_APPEL') {
					$iscalled = 0;
				}
				if (in_array($iscalled,array(0,1))) {
					$select->where ( 's.iscalled = :iscalled' )->setParameter ( 'iscalled', $iscalled );
				}
			}
		}
		$select->orderBy ( 's.id', 'DESC' );
		$rs = $select->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $s ) {
				// $s = new HdSearchedCustomer();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $s->getId () . '" />';
				// <th>Référence</th>
				$tabvalues [] = '#' . $s->getId ();
				// <th>Client</th>
				$nameClient = $siret = $telClient = $nameContact = $telContact = '';
				if ($s->getIdcustomer () != null && $s->getEtatsearch () == 1) {
					$nameClient = $s->getIdcustomer ()->getNamecustomer () . ' (' . $s->getIdcustomer ()->getIntraprintcode () . ' )';
					$siret = $s->getIdcustomer ()->getSiret ();
					$telClient = $s->getIdcustomer ()->getPhone ();
				}
				
				if ($s->getIdcontact () != null && $s->getEtatsearch () == 1) {
					$nameContact = $s->getIdcontact ()->getFirstname () . ' ' . $s->getIdcontact ()->getLastname ();
					$telMobileContact = $telFixContact = '';
					if ($s->getIdcontact ()->getMobile () != '') {
						$telMobileContact = '<span class="label label-primary">Mobile : ' . $s->getIdcontact ()->getMobile () . '</span>';
					}
					if ($s->getIdcontact ()->getPhone () != '') {
						$telFixContact = '<span class="label label-primary">Fix : ' . $s->getIdcontact ()->getPhone () . '</span>';
					}
				}
				
				$tabvalues [] = $nameClient;
				// <th>Siret</th>
				// $tabvalues [] = $siret;
				// <th>Tél client</th>
				$tabvalues [] = '<span class="label label-primary">' . $telClient . '</span>';
				// <th>Nom contact</th>
				$tabvalues [] = $nameContact;
				// <th>Email contact</th>
				$tabvalues [] = $s->getMail ();
				// <th>Tél contact</th>
				$tabvalues [] = $telMobileContact . ' ' . $telFixContact;
				// <th>Appel</th>
				$spanCall = '<span class="badge badge-danger"><i class="fa fa-times"></i> Non appelé</span>';
				$date = ($s->getDatecall () != null) ? $s->getDatecall ()->format ( 'd-m-Y H:i:s' ) : '';
				if ($s->getIscalled () == 1) {
					$spanCall = '<span class="badge badge-success"><i class="fa fa-check-square-o"></i> Déjà appelé le ' . $date . '</span>';
				}
				
				$tabvalues [] = $spanCall;
				// <th>Date derniers appel</th>
				// $tabvalues [] = ($s->getDatecall () != null) ? '<span class="badge badge-success">' . $s->getDatecall ()->format ( 'd-m-Y H:i:s' ) . '</span>' : '';
				// <th>Commentaire</th>
				/*$comment = $s->getCommentcall ();
				if (strlen ( $s->getCommentcall () ) > 50) {
					$comment = substr ( $s->getCommentcall (), 0, 50 ) . ' ...';
				}
				
				$spanComment = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $s->getCommentcall () . '" data-original-title="Message" class="popovers" style="cursor:pointer;color:#333333;">' . $comment . '</a>';
				*/
				$spanComment=$s->getCommentcall ();
				$tabvalues [] = $spanComment;
				// <th>Etat</th>
				$span = '<span class="badge badge-danger">Non trouvé</span>';
				if ($s->getEtatsearch () == 1) {
					$span = '<span class="badge badge-success">Trouvé</span>';
				}
				$tabvalues [] = $span;
				// Action
				$btn_edit = ' <button title="Editer le commentaire" type="button" onclick="EDIT_COMMENT_CALL(' . $s->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
				$btn_called = ' <button title="Passer a déjà appelé" type="button" onclick="CALLED(' . $s->getId () . ')" class="btn btn-xs green"><i class="fa fa-check-square-o"></i></button>';
				$tabvalues [] = $btn_edit . $btn_called;
				
				$tabjson [] = $tabvalues;
			}
		}
		
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formeditcommentcallAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$s = null;
		if ($id > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 's' )->from ( 'Admin\Entity\HdSearchedCustomer', 's' )->where ( 's.id = :id' )->setParameter ( 'id', $id )->orderBy ( 's.id', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$s = $rs [0];
			}
		}
		if ($id == null) {
			return new JsonModel ( array (
					'ERREUR' 
			) );
			exit ();
		}
		$viewModel = new ViewModel ( array (
				's' => $s 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	// formEditCommentCallProcessing
	public function formEditCommentCallProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$success = true;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idSearchedCustomer = (isset ( $data_posted ['FORM_ID'] )) ? $data_posted ['FORM_ID'] : 0;
			if ($idSearchedCustomer > 0) {
				$data_searched = array (
						'ID' => $idSearchedCustomer,
						'COMMENT_CALL' => $data_posted ['FORM_COMMENT'] 
				);
				$tools_id = $admin_tools->manageSearchedCustomer ( $data_searched );
				
				if ($tools_id > 0) {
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
	public function callProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					$data_searched = array (
							'ID' => $id,
							'IS_CALL' => 1,
							'DATE_CALL' => new \DateTime () 
					);
					$tools_id = $admin_tools->manageSearchedCustomer ( $data_searched );
					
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
	/**
	 * Formulaire satisfaction
	 */
	public function formsatisfactionAction() {
		$admin_tools = $this->AdminTools ();
		
		$idTheme = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idT' );
		$token = $this->getEvent ()->getRouteMatch ()->getParam ( 'token' );
		
		
		if ($idTheme<1){
			$response = array (
					'msg' => 'Erreur : Pas de thème'
			);
			return new JsonModel ( $response );
			exit ();
		}
		
		$idTest=0;
		$userTab=null;
		if (isset($token) && !empty($token)) {
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('u.iduser','u.idcustomer') )->from ( 'Admin\Entity\User', 'u' )
			->where ( 'u.tokenbat = :token' )->setParameter ( 'token', $token );
			$rsusers = $qb->getQuery ()->getResult ();
			if (count ( $rsusers ) > 0) {
				$userTab['iduser'] = $rsusers [0]['iduser'];
				$userTab['idcustomer'] = $rsusers [0]['idcustomer'];
				//Methode qui vérifier si un utilisateur a passé le test ou pas dans le mois
				$idTest=$admin_tools->QZcheckUserTest($userTab['iduser'], $idTheme);
				if ($idTest>0){
					//User a déjà passer le test
				}else {
					//Créer un test
					$data=array(
							'ID'=>0,
							'creationdate'=>new \DateTime(),
							'lastquestion'=>0,
							//'score'=>'1',
							//'result'=>'1',
							'idfkuser'=>$userTab['iduser'],
							'idfktheme'=>$idTheme
					);
					$idTest=$admin_tools->manageQtest($data);
				}
			}
		}
		//die();
		//if (!$user){
			//$this->getResponse ()->setStatusCode ( 404 );
			//return;
		//}
		
		$viewModel = new ViewModel ( array (
				'userTab' => $userTab,
				'idTheme'=>$idTheme,
				'idTest'=>$idTest
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function satisfactioninfosvueAction() {
		$admin_tools = $this->AdminTools ();
		$idUser=$idTheme=$idTest=0;
		$userTab=null;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idUser=(isset($data_posted['ID_USER']) && !empty($data_posted['ID_USER']))?$data_posted['ID_USER']:0;
			$idTheme=(isset($data_posted['ID_THEME']) && !empty($data_posted['ID_THEME']))?$data_posted['ID_THEME']:0;
			$idTest=(isset($data_posted['ID_TEST']) && !empty($data_posted['ID_TEST']))?$data_posted['ID_TEST']:0;
			
		}
		if ($idUser>0){
			
			$userTab=$admin_tools->getInfosUser($idUser);
			/*
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('u.iduser','u.idcustomer','u.idcontactuser','u.firstnameuser','u.lastnameuser') )->from ( 'Admin\Entity\User', 'u' )
				->where ( 'u.iduser = :iduser' )->setParameter ( 'iduser', $idUser );
				$rsusers = $qb->getQuery ()->getResult ();
				if (count ( $rsusers ) > 0) {
					$userTab['iduser'] = $rsusers [0]['iduser'];
					$userTab['idcustomer'] = $rsusers [0]['idcustomer'];
					$userTab['idcontactuser'] = $rsusers [0]['idcontactuser'];
					$userTab['firstnameuser'] = $rsusers [0]['firstnameuser'];
					$userTab['lastnameuser'] = $rsusers [0]['lastnameuser'];
				}
			*/	
		}

		$viewModel = new ViewModel ( array (
				'userTab' => $userTab,
				'idTheme'=>$idTheme,
				'idTest'=>$idTest
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function quizquestionsAction() {
		$admin_tools = $this->AdminTools ();
		
		$idTheme=$ordreQuestion=$idTest=$ordreNextQuestion=0;
		$tabQuestionsAnswers=null;
		$isResult=false;
		$userTab=null;
		$idUser=$nbQuestions=0;
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$idTheme=(isset($data_posted['ID_THEME']) && !empty($data_posted['ID_THEME']))?$data_posted['ID_THEME']:0;
			$idTest=(isset($data_posted['ID_TEST']) && !empty($data_posted['ID_TEST']))?$data_posted['ID_TEST']:0;
			$ordreQuestion=(isset($data_posted['ORDRE_QUESTION']) && !empty($data_posted['ORDRE_QUESTION']))?$data_posted['ORDRE_QUESTION']:0;
			
			
			
			if (isset($data_posted['TDATA_ANSWERS']) && !empty($data_posted['TDATA_ANSWERS'])){
				//error_log(print_r($data_posted['TDATA_ANSWERS'],true));die();
				
				if (count($data_posted['TDATA_ANSWERS'])>0){
					foreach ($data_posted['TDATA_ANSWERS'] as $idQuestion=>$idAnswer){
						
						
						//Traitement spécific pour les questions qui ont des champs text
						//error_log($idAnswer[0].' et '.$idAnswer.' is string = '.is_numeric($idAnswer[0]));
						if (!is_numeric($idAnswer[0])){
							
							$q = $this->getEntityManager ()->find ( 'Admin\Entity\QQuestion' , $idQuestion);
							$o=$q->getOrdre();
							if ($q->getParentquestion()!=null){
								$o=$q->getParentquestion()->getOrdre();
							}
							$data=array(
									'ID'=>$idTest,
									'lastquestion'=>$o,
							);
							$idTest=$admin_tools->manageQtest($data);
							
							$responsesAvis = $this->getEntityManager()->getRepository ( 'Admin\Entity\QAvis' )->findBy ([
									'idfkquestion'=> $idQuestion,
									'idfktest'=> $idTest
							]);
							if($responsesAvis == null){
								$msg=$idAnswer[0];
								$acceptCondition=0;
								if (isset($idAnswer[1]) && !empty($idAnswer[1])){
									$acceptCondition=$idAnswer[1];
								}
								
								$data=array(
										'id'=>0,
										'msgavis'=>$msg,
										'acceptcondition'=>$acceptCondition,
										'idfkquestion'=>$idQuestion,
										'idfktest'=>$idTest,
								);
								$idAvis=$admin_tools->manageQAvis($data);
								
								if ($idAvis>0){
									//$q = $this->getEntityManager ()->find ( 'Admin\Entity\QQuestion' , $idQuestion);
									$o=$q->getOrdre();
									if ($q->getParentquestion()!=null){
										$o=$q->getParentquestion()->getOrdre();
									}
									$data=array(
											'ID'=>$idTest,
											'lastquestion'=>$o,
									);
									$idTest=$admin_tools->manageQtest($data);
								}
								
								//error_log(print_r($msg.' + '.$acceptCondition,true));die();
							}
							
						}else if ($idAnswer>0){
							//Verification doublement de réponse
							$responses = $this->getEntityManager()->getRepository ( 'Admin\Entity\QResponse' )->findBy ([
									'idfkquestion'=> $idQuestion,
									//'idfkanswer'=>$idAnswer,
									'idfktest'=>$idTest
							]);
							if($responses == null){
								
								$q = $this->getEntityManager ()->find ( 'Admin\Entity\QQuestion' , $idQuestion);
								$a = $this->getEntityManager ()->find ( 'Admin\Entity\QAnswer' , $idAnswer);
								$test = $this->getEntityManager ()->find ( 'Admin\Entity\QTest' , $idTest);
								/**
								 * CREATION ANOMALIE POUR UNE REPONSE NN SATISFAIT
								 */
								if ($a!=null){
									//$a=new QAnswer();
									//$q=new QQuestion();
									//in_array($a->getContent(),array(1,2))
									if (in_array($a->getContent(),array(1,2))){
										
										$userTab=$admin_tools->getInfosUser($test->getIdfkuser());
										$idCustomer=$idContact=0;
										
										if (isset($userTab['idcustomer']) && !empty($userTab['idcustomer'])){
											$idCustomer=$userTab['idcustomer'];
										}
										
										if (isset($userTab['idcontactuser']) && !empty($userTab['idcontactuser'])){
											$idContact=$userTab['idcontactuser'];
										}
										if ($idCustomer>0 && $idContact>0){
											
											$response='';
											if ($a->getContent()==1){
												$response='Pas du tout satisfait';
											}
											if ($a->getContent()==2){
												$response='Pas tout à fait satisfait';
											}
											
											$desc=$q->getContent().' -> '.$response;
											
											$sc=$admin_tools->createAutoAnomalie($admin_tools::TACHE_ANOMALIE, 'Client non satisfait',$desc,$idCustomer,$idContact);
										}
									}
								}
								
								$data=array(
										'idresponse'=>0,
										'istrue'=>1,
										'idfkanswer'=>$a,
										'idfkquestion'=>$q,
										'idfktest'=>$test,
								);
								//error_log(print_r($data,true));
								$idResponse=$admin_tools->manageQResponse($data);
								if ($idResponse>0){
									//$q=new QQuestion();
									//$a=new QAnswer();
									
									
									//Mettre a jour lastQuestion sauf les parents
									$o=$q->getOrdre();
									if ($q->getParentquestion()!=null){
										//$q=new QQuestion();
										$o=$q->getParentquestion()->getOrdre();
									}
									//Dans le cas des questions dépendantes
									if ($q->getLiaisonquestionid()>0 && $a->getContent()=='Non'){
										$o=$o+1;
									}
									
									//if ($q->getParentquestion()==null){
										$data=array(
												'ID'=>$idTest,
												'lastquestion'=>$o,
										);
										$idTest=$admin_tools->manageQtest($data);
									//}
									
								}
							}
						}
					}
				}
				
				
			}
			
		}
		if ($idTheme>0){
			
			if ($idTest>0){
				$test = $this->getEntityManager ()->find ( 'Admin\Entity\QTest' , $idTest);
				$idUser=$test->getIdfkuser();
				$userTab=$admin_tools->getInfosUser($test->getIdfkuser());
				//Cas test non terminé
				$ordreDernierOrdreQuestion=$test->getLastquestion();
				$ordreQuestion=$ordreDernierOrdreQuestion+1;
				
				//error_log('ORDRE QUESTION ACTUEL : '.$ordreQuestion);
			}
			
			$tabQuestionsAnswers=$admin_tools->getQuestionAnswer($ordreQuestion,$idTheme,$idUser);
			
			
			
			$ordreNextQuestion=$ordreQuestion+1;
			
			$ordreLastQuestion=0;
			$tabLastQuestion=$admin_tools->getLastQuestion($idTheme);
			if (count($tabLastQuestion)>0){
				$ordreLastQuestion=$tabLastQuestion['ordre'];
			}
			
			
			if ($ordreLastQuestion>0){
				if ($ordreQuestion>$ordreLastQuestion){
					//var_dump($ordreQuestion.' > '.$ordreLastQuestion);
					$isResult=true;
				}
			}
			
			
			//getNbQuestionsTheme($idTheme)
			$nbQuestions=$admin_tools->getNbQuestionsTheme($idTheme);
			
			
		}
		//error_log(print_r($tabQuestionsAnswers,true));
		$TXT_HEADER='';
		$CLASS_COLOR_HEADER='color-title-1';
		$CLASS_IMG_HEADER='bg-img-header-3';
		$SHOW_HELP=false;
		foreach ($tabQuestionsAnswers as $TB){
				foreach ($TB as $T){
						if ($T['TXT_HEADER']!=''){
							$TXT_HEADER=$T['TXT_HEADER'];
						}
						if ($T['CLASS_COLOR_HEADER']!=''){
							$CLASS_COLOR_HEADER=$T['CLASS_COLOR_HEADER'];
						}
						if ($T['CLASS_IMG_HEADER']!=''){
							$CLASS_IMG_HEADER=$T['CLASS_IMG_HEADER'];
						}
						if ($T['SHOW_HELP']==1){
							$SHOW_HELP=true;
						}
				}
			}
			
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'h' )->from ( 'Admin\Entity\QHelp', 'h' );
		$qHelps = $qb->getQuery ()->getResult ();
			
		
		$viewModel = new ViewModel ( array (
				'userTab' => $userTab,
				'tabQuestionsAnswers' => $tabQuestionsAnswers,
				'idTheme'=>$idTheme,
				'idTest'=>$idTest,
				'ordreQuestion'=>$ordreQuestion,
				'ordreNext'=>$ordreNextQuestion,
				'TXT_HEADER'=>$TXT_HEADER,
				'CLASS_COLOR_HEADER'=>$CLASS_COLOR_HEADER,
				'CLASS_IMG_HEADER'=>$CLASS_IMG_HEADER,
				'isResult'=>$isResult,
				'qHelps'=>$qHelps,
				'SHOW_HELP'=>$SHOW_HELP,
				'NB_QUESTIONS'=>$nbQuestions
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	public function getStatsAnswer($idTheme,$idAnswer){
		$percent=0;
		$nbTest=0;
		$nbResponse=0;
		
		if ($idTheme>0 && $idAnswer>0){
			$idsTest=array();
			new QTest();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('t.idtest') )->from ( 'Admin\Entity\QTest', 't' )
			->where ( 't.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme );
			$rsqs = $qb->getQuery ()->getResult ();
			if (count($rsqs)>0) {
				$nbTest=count($rsqs);
				foreach ($rsqs as $t){
					$idsTest[]=$t['idtest'];
				}
			}
			
			if (count($idsTest)>0){
				//Chercher dans q_response
				new QResponse();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array('count(r.idresponse) as NBRESPONSE') )->from ( 'Admin\Entity\QResponse', 'r' )
				->where ( 'r.idfkanswer = :idfkanswer' )->setParameter ( 'idfkanswer', $idAnswer )
				->andWhere ( 'r.idfktest IN (:ids)' )->setParameter ( 'ids', $idsTest );
				$rs = $qb->getQuery ()->getResult ();
				if (count($rs)>0) {
					$nbResponse=$rs[0]['NBRESPONSE'];
				}
			}
		}
		
		if ($nbTest>0){
			$percent=number_format(100*$nbResponse/$nbTest);
		}
		
		
		return $percent;
	}
	public function getDataAnswerQuestions($idTheme,$idQuestion){
		$admin_tools = $this->AdminTools ();
		$tabAnswers=array();
		$tabHelp=$admin_tools->getAllQHelp();
		$tabColor=array(
				'1'=>'#cf0505',
				'2'=>'#e6b01d',
				'3'=>'#a3d552',
				'4'=>'#138f53',
		);
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array('a') )->from ( 'Admin\Entity\QAnswer', 'a' )
		->where ( 'a.idfkquestion = :idfkquestion' )->setParameter ( 'idfkquestion', $idQuestion );
		$rsAnswers = $qb->getQuery ()->getResult ();
		if (count($rsAnswers)>0) {
			foreach ($rsAnswers as $a){
				//$a=new QAnswer();
		
				$content=$a->getContent();
				if ($a->getContent()>0 && $a->getContent()<5){
					$content=$tabHelp[$a->getContent()];
				}
				$percent=$this->getStatsAnswer($idTheme, $a->getIdanswer());
				$tabAnswers[]=array(
						'ID_ANSWER'=>$a->getIdanswer(),
						'CONTENT_ANSWER'=>$a->getContent(),
						'FORMAT_CONTENT_ANSWER'=>$content,
						'CLASS_ANSWER'=>$a->getColorclass(),
						'PERCENTAGE_ANSWER'=>$percent,
						'COLOR_ANSWER'=>(isset($tabColor[$a->getContent()]))?$tabColor[$a->getContent()]:'',
				);
			}
		}
		return $tabAnswers;
	}
	public function listtestAction() {
		$viewModel = new ViewModel ();		
		return $viewModel;
	}
	public function getNbReponse($idTest){
		$nbResponse=0;
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array('count(r.idresponse) as NB') )->from ( 'Admin\Entity\QResponse', 'r' )
		->where ( 'r.idfktest = :idfktest' )->setParameter ( 'idfktest', $idTest );
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			$nbResponse=$rs[0]['NB'];
		}
		return $nbResponse;
	}
	public function sdtDTestsAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idC' );
		$tabjson = array ();
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\QTest', 't' );
		
		$request = $this->getRequest ();
		$ids_customers =$ids_users= array ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				//par client
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				if (count($ids_customers)>0){
					//new User();
					$qbs = $this->getEntityManager ()->createQueryBuilder ();
					$qbs->select ( array('u.iduser') )->from ( 'Admin\Entity\User', 'u' )
					->where ( 'u.idcustomer IN (:idscustomers)' )->setParameter ( 'idscustomers', $ids_customers );
					$rsc = $qbs->getQuery ()->getResult ();
					if (count($rsc)>0){
						foreach ($rsc as $u){
						$ids_users[]=$u['iduser'];
						}
					}
				}
				
				$qb->where ( 't.idfkuser IN (:idsusers)' )->setParameter ( 'idsusers', $ids_users );
				
			}
		}
		
		if ($idCustomer>0){
			$qbs = $this->getEntityManager ()->createQueryBuilder ();
			$qbs->select ( array('u.iduser') )->from ( 'Admin\Entity\User', 'u' )
			->where ( 'u.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$rsc = $qbs->getQuery ()->getResult ();
			if (count($rsc)>0){
				foreach ($rsc as $u){
					$ids_users[]=$u['iduser'];
				}
			}
			$qb->where ( 't.idfkuser IN (:idsusers)' )->setParameter ( 'idsusers', $ids_users );
		}
		
		
		$qb->orderBy ( 't.idtest', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				//$t = new QTest();
				$tab=$admin_tools->getInfosThemeClient($t->getIdfktheme(),$t->getIdfkuser());
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getIdtest() . '" />';
				// <th>N°</th>
				$tabvalues [] = '<span class="badge badge-primary">#' . $t->getIdtest().'</span>';
				// <th>Date</th>
				$tabvalues [] = ($t->getCreationdate() != null) ? $t->getCreationdate()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Client</th>
				if ($idCustomer==0){
					
					$representative = $admin_tools->getRepresentative ( $tab['representative'] );
					$rep = $representative != null ? '<span class="badge badge-info">'.$representative->getRepresentativename ().'</span>' : '';
					
					$tabvalues [] = '<a target="_blank" href="/fiche_client/'.$tab['idcustomer'].'" style="color: #337ab7;">'.$tab['namecustomer'].' ('.$tab['intraprintcode'].')</a>'.$rep;
				}
				//$tabvalues [] = $tab['namecustomer'].' ('.$tab['intraprintcode'].')';
				// <th>Contact</th>
				$tabvalues [] = $tab['firstname'].' '.$tab['lastname'];
				// <th>Thème</th>
				$tabvalues [] = $tab['NAME'];
				
				//<th>NB REPONSE</th>
				$NB_QUESTIONS=$admin_tools->getNbQuestionsTheme($t->getIdfktheme());
				$nbResponse=$this->getNbReponse($t->getIdtest());
				//Un test terminé si nb de réponse >=10
				$spanEtat='<span class="badge badge-danger">Non terminé</span>';
				$classBadge='danger';
				if ($nbResponse>=10){
					$spanEtat='<span class="badge badge-success">Terminé</span>';
					$classBadge='success';
				}
				
				$tRemplissage=($NB_QUESTIONS>0)?number_format(100*$nbResponse/$NB_QUESTIONS):0;
				
				//Taux de satisfaction
				$tauxSatisfaction=$admin_tools->calculateTauxSatisfactionClient($t->getIdtest());
				$ClassTauxSatisfaction=$admin_tools->getClassCssTaux($tauxSatisfaction);
				$spanTauxSatisfaction='<p><span class="badge badge-'.$ClassTauxSatisfaction.'">Taux de satisfaction : '.$tauxSatisfaction.' %</span></p>';
				$spanTauxRemplissage='<p><span class="badge badge-primary">Taux de remplissage : '.$tRemplissage.' %</span></p>';
				$spanReponses='<p><span class="badge badge-'.$classBadge.'"> Nombre de réponses : '.$nbResponse.'</span></p>';
				
				$tabvalues [] = $spanReponses.$spanTauxSatisfaction.$spanTauxRemplissage;
				// <th>Etat</th>

				$tabvalues [] = $spanEtat;
				// <th>Action</th>
				
				$btn_voir_result = '<a onclick="GET_RESULTS_TEST('.$t->getIdtest().')" data-toggle="tooltip" title="Voir les réponses individuelles" class="btn btn-xs btn-primary"><i class="fa fa-search"></i></a>';
				
				$tabvalues [] = $btn_voir_result;
	
				$tabjson [] = $tabvalues;
			}
		}
	
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function modaltestresultAction() {
		$idTest = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$test = null;
		$tabQuestionsAnswers =$tabInfos= array();
		if ($idTest>0){
			
			$tabHelp=$admin_tools->getAllQHelp();
			
			$test = $this->getEntityManager ()->find ( 'Admin\Entity\QTest' , $idTest);
			$idTheme=$test->getIdfktheme();
			if ($idTheme>0){
				
				$tabInfos=$admin_tools->getInfosThemeClient($idTheme,$test->getIdfkuser());
				

				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array('q') )->from ( 'Admin\Entity\QQuestion', 'q' )
				->where ( 'q.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme );
				$rsqs = $qb->getQuery ()->getResult ();
				
				if (count ( $rsqs ) > 0) {
					foreach ($rsqs as $q){

						$tabAnswers=array();
						
						if ($q->getIdquestion()>0) {
							
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( array('r') )->from ( 'Admin\Entity\QResponse', 'r' )
							->where ( 'r.idfkquestion = :idfkquestion' )->setParameter ( 'idfkquestion', $q->getIdquestion() )
							->andWhere('r.idfktest = :idfktest')->setParameter ( 'idfktest', $idTest );
							$rsRs = $qb->getQuery ()->getResult ();
							if (count($rsRs)>0) {
								foreach ($rsRs as $r){
									//$r=new QResponse();
									//$a=new QAnswer();
									$a=$r->getIdfkanswer();
									$content=$a->getContent();
									if ($a->getContent()>0 && $a->getContent()<5){
										$content=$tabHelp[$a->getContent()];
									}
									
									$tabAnswers[]=array(
											'ID_ANSWER'=>$a->getIdanswer(),
											'CONTENT_ANSWER'=>$content,
											'CLASS_ANSWER'=>$a->getColorclass()
									);
								}
							}
							
						}
						
						//$q=new QQuestion();
						if ($q->getParentquestion()!=null){
							$tabQuestionsAnswers[$q->getParentquestion()->getIdquestion()][]=array(
									'ID_QUESTION'=>$q->getIdquestion(),
									'CONTENT_QUESTION'=>$q->getContent(),
									'CLASS_QUESTION'=>'class_italic',
									//'CLASS_COLOR_HEADER'=>'',
									//'CLASS_IMG_HEADER'=>'',
									'DATAS_AVIS'=>'',
									'ANSWERS'=>$tabAnswers
							);
						}else {
						
							$txtHeaderQuestion = $q->getTxtheaderquestion();
						
							if (strpos($txtHeaderQuestion, '{CM}') !== false) {
								if (!empty($nomCommercial)){
									$txtHeaderQuestion=str_replace("{CM}", $nomCommercial, $txtHeaderQuestion);
								}
							}
						
						
							$data_avis=array();
							if ($q->getRequirefields()==1) {
								//new QAvis();
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( array('a.msgavis','a.acceptcondition') )->from ( 'Admin\Entity\QAvis', 'a' )
								->where ( 'a.idfkquestion = :idfkquestion' )->setParameter ( 'idfkquestion', $q->getIdquestion() )
								->andWhere('a.idfktest = :idfktest')->setParameter ( 'idfktest', $idTest );
								$rsRsAvis = $qb->getQuery ()->getResult ();
								if (count($rsRsAvis)>0){
									$data_avis=array(
											'MSG'=>$rsRsAvis[0]['msgavis'],
											'ACCEPT'=>$rsRsAvis[0]['acceptcondition'],
									);
								}
							}
							
							$tabQuestionsAnswers[$q->getIdquestion()][]=array(
									'ID_QUESTION'=>$q->getIdquestion(),
									'CONTENT_QUESTION'=>$q->getContent(),
									'CLASS_QUESTION'=>'class_normal',
									//'TXT_HEADER'=>$txtHeaderQuestion,
									//'CLASS_COLOR_HEADER'=>$q->getClasscolorheaderquestion(),
									//'CLASS_IMG_HEADER'=>$q->getClassimgheaderquestion(),
									'DATAS_AVIS'=>$data_avis,
									'ANSWERS'=>$tabAnswers
							);
						}
					}
				}
			}
			
			
		}
		$viewModel = new ViewModel ( array (
				'test' => $test,
				'tabQuestionsAnswers' => $tabQuestionsAnswers,
				'tabInfos' => $tabInfos
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	//Stats theme
	public function statsthemeAction() {
		$idTheme = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$admin_tools = $this->AdminTools ();
		$tabQuestionsAnswers=array();
		$date=new \DateTime();
		$tauxSatisfactionGlobal=$nbParticipants=$nbAvis=0;
		$PERCENTAGE_AVIS=0;
		$NB_QUESTIONS=$tRemplissageLastCustomer=0;
		$TAB_LAST_CUSTOMER=array();
		$dateLastTest=null;
		$nameTheme='';
		$classCss='';
		
		if ($idTheme>0){
			
			//Taux de satisfaction global
			$tauxSatisfactionGlobal=$admin_tools->calculateTauxSatisfactionGlobal($idTheme);
			$TAB_CLASS=array(
					'success' =>'green-meadow',
					'danger' => 'red-sunglo',
					'warning' => 'yellow'					
			);

			$classCss=$TAB_CLASS[$admin_tools->getClassCssTaux($tauxSatisfactionGlobal)];
			//new QTheme();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('t.name') )->from ( 'Admin\Entity\QTheme', 't' )
			->andWhere ( 't.idtheme = :idtheme' )->setParameter ( 'idtheme', $idTheme );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$nameTheme=$rs[0]['name'];
			}
			
			
			//new QTest();Dernier client répondu au questionnaire
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('t.idtest','t.idfkuser','t.creationdate') )->from ( 'Admin\Entity\QTest', 't' )
			->andWhere ( 't.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme )
			->orderBy ( 't.idtest', 'DESC' )->setMaxResults ( 1 );
			$rs = $qb->getQuery ()->getResult ();
			if (count($rs)>0){
				if ($rs[0]['idfkuser']>0){
					$TAB_LAST_CUSTOMER=$admin_tools->getInfosThemeClient($idTheme,$rs[0]['idfkuser']);
					
					$NB_QUESTIONS=$admin_tools->getNbQuestionsTheme($idTheme);
					$nbResponse=$this->getNbReponse($rs[0]['idtest']);
					
					$dateLastTest=$rs[0]['creationdate'];
					$tRemplissageLastCustomer=($NB_QUESTIONS>0)?number_format(100*$nbResponse/$NB_QUESTIONS):0;
					
				}
			}
			
			
			$NB_QUESTIONS=$admin_tools->getNbQuestionsTheme($idTheme);
			
			
			$nbParticipants=$admin_tools->getNbParticipants($idTheme);
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('t.idtest') )->from ( 'Admin\Entity\QTest', 't' )
			->andWhere ( 't.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ($rs as $t){
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array('count(t.id) as TOTAL') )->from ( 'Admin\Entity\QAvis', 't' )
					->andWhere ( 't.idfktest = :idfktest' )->setParameter ( 'idfktest', $t['idtest'] );
					$rsa = $qb->getQuery ()->getResult ();
					
					if (count ( $rsa ) > 0) {
						$nbAvis+=$rsa[0]['TOTAL'];
					}
					
				}
			}
			
			//error_log(print_r($nbAvis,true));
			
			if ($nbParticipants>0){
				$PERCENTAGE_AVIS=number_format(100*$nbAvis/$nbParticipants);
			}
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array('q') )->from ( 'Admin\Entity\QQuestion', 'q' )
			->where ( 'q.parentquestion IS NULL' )
			->andWhere ( 'q.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme );
			$rsqs = $qb->getQuery ()->getResult ();
			
		
			if (count ( $rsqs ) > 0) {
				foreach ($rsqs as $q){
					
				
					$tabAnswers=$sousQuestions=array();
					
					if ($q->getIdquestion()>0) {
						
						
						
						//Sous questions
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( array('q') )->from ( 'Admin\Entity\QQuestion', 'q' )
						->where ( 'q.parentquestion = :parentquestion' )->setParameter ( 'parentquestion', $q->getIdquestion() );
						$rs = $qb->getQuery ()->getResult ();
						if (count($rs)>0) {
							foreach ($rs as $sq){
								$tabAnswers=$this->getDataAnswerQuestions($idTheme, $sq->getIdquestion());
								$sousQuestions[]=array(
										'ID_QUESTION'=>$sq->getIdquestion(),
										'CONTENT_QUESTION'=>$sq->getContent(),
										'CLASS_QUESTION'=>'1',
										'REQUIRE_FIELDS'=>$sq->getRequirefields(),
										'PERCENTAGE_AVIS'=>0,
										'ANSWERS'=>$tabAnswers
								);
							}
						}
						
						
						$tabAnswers=$this->getDataAnswerQuestions($idTheme, $q->getIdquestion());
						
					}
										
					
					$tabQuestionsAnswers[$q->getIdquestion()][]=array(
							'ID_QUESTION'=>$q->getIdquestion(),
							'CONTENT_QUESTION'=>$q->getContent(),
							'CLASS_QUESTION'=>'1',
							'REQUIRE_FIELDS'=>$q->getRequirefields(),
							'PERCENTAGE_AVIS'=>$PERCENTAGE_AVIS,
							'ANSWERS'=>$tabAnswers,
							'SOUS_QUESTIONS'=>$sousQuestions
					);
					
				}
				
			}
		}
		//error_log(print_r($tabQuestionsAnswers,true));
		$viewModel = new ViewModel ( array (
				'tabQuestionsAnswers' => $tabQuestionsAnswers,
				'nameTheme'=>$nameTheme,
				'date'=>$date,
				'nbParticipants'=>$nbParticipants,
				'NB_QUESTIONS'=>$NB_QUESTIONS,
				'TAB_LAST_CUSTOMER'=>$TAB_LAST_CUSTOMER,
				 'dateLastTest'=>$dateLastTest,
				'tRemplissageLastCustomer'=>$tRemplissageLastCustomer,
				'tauxSatisfactionGlobal'=>$tauxSatisfactionGlobal,
				'idTheme'=>$idTheme,
				'classCss'=>$classCss
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function getQthemesAction() {
		$json = array ();
		new QTheme();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				't.idtheme',
				't.name'
		) )->from ( 'Admin\Entity\QTheme', 't' )->where ( 't.isactive = 1' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $r ) {
				$json ['"' . $r ['idtheme'] . '"'] = $r ['name'];
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	/**
	 * Liste des questionnaires
	 */
	public function sdtServeyAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		
		/**
		 * t==1 appel from dashboard
		 * t==2 appel from configs
		 */
		
		$tabjson = array ();
		
		$admin_tools = $this->AdminTools ();
	
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\QTheme', 't' );
	
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset($data_posted['ID_USER']) && !empty($data_posted['ID_USER'])){
				$scc=$admin_tools->sendMailThnxQuiz($data_posted['ID_USER']);
				exit ();
			}
		}
	
		$qb->orderBy ( 't.idtheme', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				//$t = new QTheme();
				$tabvalues = array ();
				$NB_QUESTIONS=$admin_tools->getNbQuestionsTheme($t->getIdtheme());
				$nbParticipants=$admin_tools->getNbParticipants($t->getIdtheme());
				
				$spanStatus='<span class="badge badge-danger">Fermé</span>';
				if ($t->getIsactive()==1){
					$spanStatus='<span class="badge badge-success">Ouvert</span>';
				}
				
				$date=($t->getCreationdate() != null) ? '<span class="badge badge-primary">'.$t->getCreationdate()->format ( 'd-m-Y H:i:s' ).'</span>' : '';
				
				if ($type==1){
					// <th>Checkbox</th>
					//$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getIdtheme() . '" />';
					// <th>N°</th>
					//$tabvalues [] = '<span class="badge badge-primary">#' . $t->getIdtheme().'</span>';
					// <th>Nom</th>
					$tabvalues [] =$t->getName();
					//<th>Questions</th>
					$tabvalues [] ='<span class="badge badge-primary">'.$NB_QUESTIONS.'</span>';
					//<th>Réponses</th>
					
					$tabvalues [] ='<span class="badge badge-primary">'.$nbParticipants.'</span>';
					// <th>Status</th>
					$tabvalues [] = $spanStatus;
					// <th>Date</th>
					$tabvalues [] = $date;
					// <th>Action</th>
					//$btn_load_questions = '<a onclick="getQuestions('.$t->getIdtheme().')" data-toggle="tooltip" title="Voir les questions et réponses" class="btn btn-xs btn-primary"><i class="fa fa-search-plus"></i></a>';
					//$tabvalues [] = $btn_load_questions;
				}else if ($type==2){
					$tabvalues [] =$t->getName().' <span class="badge badge-primary">'.$NB_QUESTIONS.' Question(s)</span>'.' <span class="badge badge-primary">'.$nbParticipants.' participant(s)</span> '.$spanStatus.$date;
					$btn_load_questions = '<a onclick="getQuestions('.$t->getIdtheme().')" data-toggle="tooltip" title="Voir les questions et réponses" class="btn btn-xs btn-primary"><i class="fa fa-search-plus"></i></a>';
					$btn_edit= '<a onclick="getFormEdit('.$t->getIdtheme().',1)" data-toggle="tooltip" title="Editer le questionnaire" class="btn btn-xs btn-primary"><i class="fa fa-edit"></i></a>';
					$tabvalues [] = $btn_load_questions.$btn_edit;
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
	public function forminvitationAction() {
		$idUser = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		
		$userTab=null;
		if ($idUser>0){
			$userTab=$admin_tools->getInfosUser($idUser);
			if ($userTab['idcustomer']>0){
				$idcustomer=$userTab['idcustomer'];
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( array('c.intraprintcode','c.namecustomer') )->from ( 'Admin\Entity\Customer', 'c' )
				->where ( 'c.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idcustomer );
				$rsc = $qb->getQuery ()->getResult ();
				if (count ( $rsc ) > 0) {
					$userTab['intraprintcode']=$rsc[0]['intraprintcode'];
					$userTab['namecustomer']=$rsc[0]['namecustomer'];
				}
			}
		}
	
		$viewModel = new ViewModel ( array (
				'userTab' => $userTab,
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function formInvitationProcessingAction() {
		$admin_tools = $this->AdminTools ();
		$success = false;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			//var_dump($data_posted);
			$idTheme=(isset($data_posted['ID_THEME']) && !empty($data_posted['ID_THEME']))?$data_posted['ID_THEME']:0;
			$idUser=(isset($data_posted['ID_USER']) && !empty($data_posted['ID_USER']))?$data_posted['ID_USER']:0;
			
			if ($idTheme>0 && $idUser>0){
				//1 - Envoyer le mail
				$contentmail=$objectmail='';
				$tabResult=$admin_tools->sendMailInvitation($idUser,$idTheme);
				if (count($tabResult)>0){
					$contentmail=$tabResult['INFOS_MAIL']['body_mail'];
					$objectmail=$tabResult['INFOS_MAIL']['title_mail'];
					$success=$tabResult['SUCCESS'];
				}
				//2- enregistrer un event 
				$data=array(
					'id'=>0,
					'dateinvitation'=>new \DateTime(),
					'objectmail'=>$objectmail,
					'contentmail'=>$contentmail,
					'idfkuser'=>$idUser,
					'idfktheme'=>$idTheme,
					'issentmail'=>$success
				);
				$id=$admin_tools->manageQInvitationHistory($data);
				if ($id>0){
					$success=true;
				}
			}

		}
		$responseJson = array (
				'success' => $success
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function sdtInvitationsAction() {
		$idCustomer = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idC' );
		$tabjson = array ();
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\QInvitationHistory', 't' );
	
		$request = $this->getRequest ();
		$ids_customers =$ids_users= array ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				//par client
				$ids_customers = $admin_tools->getIdsCustomersByValue ( $data_posted ['search_value'] );
				if (count($ids_customers)>0){
					//new User();
					$qbs = $this->getEntityManager ()->createQueryBuilder ();
					$qbs->select ( array('u.iduser') )->from ( 'Admin\Entity\User', 'u' )
					->where ( 'u.idcustomer IN (:idscustomers)' )->setParameter ( 'idscustomers', $ids_customers );
					$rsc = $qbs->getQuery ()->getResult ();
					if (count($rsc)>0){
						foreach ($rsc as $u){
							$ids_users[]=$u['iduser'];
						}
					}
				}
	
				$qb->where ( 't.idfkuser IN (:idsusers)' )->setParameter ( 'idsusers', $ids_users );
	
			}
		}
	
		if ($idCustomer>0){
			$qbs = $this->getEntityManager ()->createQueryBuilder ();
			$qbs->select ( array('u.iduser') )->from ( 'Admin\Entity\User', 'u' )
			->where ( 'u.idcustomer = :idcustomer' )->setParameter ( 'idcustomer', $idCustomer );
			$rsc = $qbs->getQuery ()->getResult ();
			if (count($rsc)>0){
				foreach ($rsc as $u){
					$ids_users[]=$u['iduser'];
				}
			}
			$qb->where ( 't.idfkuser IN (:idsusers)' )->setParameter ( 'idsusers', $ids_users );
		}
		
	
		$qb->orderBy ( 't.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				//$t = new QInvitationHistory();
				$tab=$admin_tools->getInfosThemeClient($t->getIdfktheme(),$t->getIdfkuser());
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId() . '" />';
				// <th>N°</th>
				$tabvalues [] = '<span class="badge badge-primary">#' . $t->getId().'</span>';
				// <th>Date</th>
				$tabvalues [] = ($t->getDateinvitation() != null) ? $t->getDateinvitation()->format ( 'd-m-Y H:i:s' ) : '';
				// <th>Client</th>
				if ($idCustomer==0){
					
					$representative = $admin_tools->getRepresentative ( $tab['representative'] );
					$rep = $representative != null ? '<span class="badge badge-info">'.$representative->getRepresentativename ().'</span>' : '';
					
					$tabvalues [] = '<a target="_blank" href="/fiche_client/'.$tab['idcustomer'].'" style="color: #337ab7;">'.$tab['namecustomer'].' ('.$tab['intraprintcode'].')</a>'.$rep;
				}
				// <th>Contact</th>
				$tabvalues [] = $tab['firstname'].' '.$tab['lastname'];
				// <th>Email</th>
				$tabvalues [] = $tab['emailuser'];
				// <th>Thème</th>
				$tabvalues [] = $tab['NAME'];
				//<th>Status mail</th>
				$spanEtat='<span class="badge badge-danger">Non envoyé</span>';
				if ($t->getIssentmail()==1){
					$spanEtat='<span class="badge badge-success">Envoyé</span>';
				}
				$tabvalues [] = $spanEtat;
				// <th>Action</th>
				$btn_details_invitations = '<a onclick="GET_DETAILS_INVITATION('.$t->getId().')" data-toggle="tooltip" title="Voir le détail de l\'invitation" class="btn btn-xs btn-primary"><i class="fa fa-search"></i></a>';
				$tabvalues [] = $btn_details_invitations;
				$tabjson [] = $tabvalues;
			}
		}
	
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function modaldetailsinvitationAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$i = null;
		$tab=array();
		if ($id>0){
			$i = $this->getEntityManager ()->find ( 'Admin\Entity\QInvitationHistory', $id );
			$tab=$admin_tools->getInfosThemeClient($i->getIdfktheme(),$i->getIdfkuser());
		}
		$viewModel = new ViewModel ( array (
				'i' => $i,
				'tab' => $tab
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sdtQuestionsAction()
	{
		$idTheme = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idTh' );
		
		$tabjson=[];
		if($idTheme > 0){
			$questions = $this->getEntityManager ()->getRepository ( 'Admin\Entity\QQuestion' )->findBy (['idfktheme' => $idTheme],[]);
			
			//var_dump($idTheme);exit;
			if ($questions != null) {
				foreach ( $questions as $q ) {
					$tempTab = [];
					$answers = $this->getEntityManager ()->getRepository ( 'Admin\Entity\QAnswer' )->findBy (['idfkquestion' => $q->getIdquestion()],[]);
					$ans = '';
					foreach ($answers as $a)
					{
						$color = $a->getIstrue()==1 ? 'green' : 'red';
						$bgcolor = $a->getIstrue()==1 ? 'beige' : 'antiquewhite';
						$ans .= '<span class="btn default '.$color.'-stripe btn-sm" style="background-color: '.$bgcolor.';white-space: normal;margin-bottom: 2px;text-align: left;width: 100%;">'.$a->getContent().'</span><br>';
					}
					//    			$tempTab [] = '<input type="checkbox" class="checkboxes" value="" />';
					$tempTab [] = $q->getContent ();
					$tempTab [] = $ans;
					//     			$tempTab [] = ($c->getCreationdate () != null) ? $c->getCreationdate ()->format ('d/m/Y') : '--';btn default green-stripe btn-sm
	
					//     			$tempTab [] = ($c->getIsactive () == 1) ? '<span class="label label-sm label-success">Oui</span>' : '<span class="label label-sm label-danger">Non</span>';
	
					$tempTab [] = '<button class="btn btn-xs purple" onclick="getFormQuestion('.$q->getIdquestion().')" title="Editer"> <i class="fa fa-edit"></i> </button>
    						<button class="btn btn-xs red-sunglo" onclick="deleteQuestion('.$q->getIdquestion().')" title="Supprimer"> <i class="fa fa-trash-o"></i> </button>'; // fa-tags fa-superscript
	
					$tabjson [] = $tempTab;
				}
			}
		}
			$resultsajax = array (
					"aaData" => $tabjson
			);
			echo json_encode( $resultsajax );
			exit ();
	}
	public function configservysAction() {
		$viewModel = new ViewModel ();
		return $viewModel;
	}
	public function qformAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * type==1 ==> edition thème questionnaire
		 * type==2 ==> edition questions & response 
		 */
		$admin_tools = $this->AdminTools ();
		$id=0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$id=(isset($data_posted['ID']) && !empty($data_posted['ID']))?$data_posted['ID']:0;
		}
		$theme=null;
		if ($id >0 && $type==1){
			$theme = $this->getEntityManager ()->find ( 'Admin\Entity\QTheme', $id );
		}
		$viewModel = new ViewModel (
				array(
						'type'=>$type,
						'theme'=>$theme
				));
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	public function sdtTauxAction() {
		$idTheme = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$tabjson = array ();
		$admin_tools = $this->AdminTools ();
	
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'q' )->from ( 'Admin\Entity\QQuestion', 'q' )
		->where ( 'q.idfktheme = :idfktheme' )->setParameter ( 'idfktheme', $idTheme )
		->andWhere ( 'q.isshowinresult = :isshowinresult' )->setParameter ( 'isshowinresult', 1 );
		$rs = $qb->getQuery ()->getResult ();
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $q ) {
					//$q = new QQuestion();
					$tabvalues = array ();
					// <th>Q</th>
					$tabvalues [] = $q->getContent();
					// <th>Taux</th>
					$taux=$admin_tools->calculateTauxSatisfactionGlobalQuestion($q->getIdquestion());
					$class=$admin_tools->getClassCssTaux($taux);
					$tabvalues [] = '<span class="badge badge-'.$class.'">'.$taux.' %</span>';
					
					$tabjson [] = $tabvalues;
				
			}
		}
	
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	/**
	 * Formulaire pour envoyer les invitations
	 */
	public function formmultipleinvitationAction() {
		$admin_tools = $this->AdminTools ();
		$dateNow=new \DateTime();
		$viewModel = new ViewModel ( array (
				'dateNow' => $dateNow,
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	//formMultiInvitationProcessing
	public function formMultiInvitationProcessingAction() {
		$logFile = 'public/log/log_multi_invitation_satisfaction.log';
		ini_set ( 'error_log', $logFile );
		$admin_tools = $this->AdminTools ();
		$success = false;
		$request = $this->getRequest ();
		error_log('************************************START SENDING MAIL ***************************************');
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idTheme=(isset($data_posted['ID_THEME']) && !empty($data_posted['ID_THEME']))?$data_posted['ID_THEME']:0;
			$dMonth=(isset($data_posted['DATE_FILTRE_MONTH']) && !empty($data_posted['DATE_FILTRE_MONTH']))?$data_posted['DATE_FILTRE_MONTH']:null;
			
			if (isset ( $dMonth ) && !empty($dMonth)) {
				$f1 = '01-' . $dMonth;
				$date = new \DateTime ( $f1 );
				$date_first_month = $date->format ( 'Y-m-d' );
				$dLast = new \DateTime ( $date_first_month );
				$dLast->modify ( 'last day of this month' );
				$date_last_month = $dLast->format ( 'Y-m-d' );
			}
			
			if ($idTheme>0 && $dMonth!=null){
				//Methode qui récupère tous les clients qui ont commandés sur myhd
				$idsUsers=$admin_tools->getCustomersHasJobs($date_first_month,$date_last_month);
				
				$mailService=null;
				if (count($idsUsers)>0){
					foreach ($idsUsers as $k=>$idUser){
						//$haystack=array(22869,22771,22604,22578,22560,17725,17845,11293,7747,10876,7432,18075,7378,22835,7036);
						//$haystack=array(22604,22560,22403,17727,17725,17716,18682);//
						//if (in_array($idUser, $haystack)){
						
							if($k % 20){
								$mailService = $this->getServiceLocator ()->get ( 'acmailer.mailservice.default' );
							}
						
							//1 - Envoyer le mail
							$contentmail=$objectmail='';
							$tabResult=$admin_tools->sendMailInvitation($idUser,$idTheme,$mailService);
							
							if (count($tabResult)>0){
								$contentmail=$tabResult['INFOS_MAIL']['body_mail'];
								$objectmail=$tabResult['INFOS_MAIL']['title_mail'];
								$success=$tabResult['SUCCESS'];
							}
							//2- enregistrer un event
							$data=array(
									'id'=>0,
									'dateinvitation'=>new \DateTime(),
									'objectmail'=>$objectmail,
									'contentmail'=>$contentmail,
									'idfkuser'=>$idUser,
									'idfktheme'=>$idTheme,
									'issentmail'=>$success
							);
							$id=$admin_tools->manageQInvitationHistory($data);
							if ($id>0){
								$success=true;
							}
						//}
					}
				}
				//exit();
			}
	
		}
		error_log('************************************END SENDING MAIL ***************************************');
		$responseJson = array (
				'success' => $success
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function mobileappsAction() {
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		
		$viewModel = new ViewModel (array('loggedUser'=>$loggedUser));
		return $viewModel;
	}
	//
	public function sdtHistoryMobileAppsAction() {
		$tabjson = array ();
		$admin_tools = $this->AdminTools ();
	
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
			
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdAppHistory', 't' );
	
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			if (count ( $data_posted ['selection'] ) > 0) {
				$error=0;
				$success = true;
				foreach ( $data_posted ['selection'] as $id ) {
					$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdAppHistory', $id );
					// 2 -Supprimer la ligne
					try {
						$this->getEntityManager ()->remove ( $row );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
					
				}
				if ($error > 0) {
					$success = false;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
			
		}
		
		$qb->orderBy ( 't.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $t ) {
				//$t = new HdAppHistory();
					
				
					$tabvalues = array ();
	
					$date=($t->getCreationdate() != null) ? '<span class="badge badge-info">'.$t->getCreationdate()->format ( 'd-m-Y H:i:s' ).'</span>' : '';
					// <th>Checkbox</th>
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId() . '" />';
					// <th>N°</th>
					$tabvalues [] ='#'.$t->getId();
					// <th>Date</th>
					$tabvalues [] = $date;
					// <th>Application</th>
					
					$infoApp='';
					$infoApp.='<p>App : <span class="badge badge-info">'.$t->getAppname().'</span></p>';
					
					$idTache=$t->getIdtache();
					if ($idTache>0){
						
						$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $idTache );
						if ($task!=null){							
							//$task=new HdTache();
							$badge=$admin_tools->getClassStatusTasks($task->getStatut());
							$infoApp.='<p>Tache n° : <a data-toggle="tooltip" title="Afficher la tache" class="badge" onclick="getFormTask('.$idTache.',0)">#'.$idTache.'</a></p>';
							$infoApp.='<p>Status tache : <span class="badge badge-'.$badge.'">'.$task->getStatut().'</span></p>';
							$infoApp.='<p>Chargé : <span class="badge badge-info">'.$task->getCommercialName().'</span></p>';
						}
					}
					
					$tabvalues [] =$infoApp;
					//<th>Utilisateur</th>
					$userInfo='<div style="margin-bottom:0px;" class="alert alert-info">';
					$firstName=$t->getFirstnameuser();
					$lastName=$t->getLastnameuser();
					$phoneName=$t->getPhoneuser();
					$mail=$t->getMailto();
					$sujetMail=$t->getMailsubject();
					$bodyMail=$t->getMailbody();
					
					$adressIp=$t->getIpadress();
					$company=$t->getUsersociety();
					
					if (isset($company) || isset($company)){
						$userInfo.='<p><i class="fa fa-bank"></i> '.$company.'</p>';
					}
					
					if (isset($firstName) || isset($lastName)){
						$userInfo.='<p><i class="fa fa-user"></i> '.$firstName.' '.$lastName.'</p>';
					}
					
					if (isset($phoneName) && !empty($phoneName)){
						$userInfo.='<p><i class="fa fa-phone"></i> '.$phoneName.'</p>';
					}
					
					if (isset($mail) && !empty($mail)){
						$userInfo.='<p><i class="fa fa-envelope"></i> '.$mail.'</p>';
					}
					
					if (isset($adressIp) && !empty($adressIp)){
						$userInfo.='<p><i class="fa fa-globe"></i> '.$adressIp.'</p>';
					}
					
					
					
					
					$idClient=$t->getIdclient();
					$idContact=$t->getIdcontact();
					$linkFiche='';
					$isMyHdCustomer=0;
					$classMyhdCustomer='danger';
					$labelMyhdCustomer='N\'est pas un client MYHD';
					if ($idClient>0 && $idContact){
						$isMyHdCustomer=1;
						$classMyhdCustomer='success';
						$labelMyhdCustomer='C\'est un client MYHD';
						
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $idClient);
						$NOM_CLIENT='';
						if ($customer!=null){
							$NOM_CLIENT = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')';
						}
						
						$linkFiche='<p><a title="Consulter la fiche client" data-toggle="tooltip" target="_blank" href="/fiche_client/'.$idClient.'" style="color: #337ab7;"><i class="fa fa-external-link"></i> '.$NOM_CLIENT.'</a></p>';
						
					}
					
					$spanMyHdCustomer='<p><span class="badge badge-'.$classMyhdCustomer.'">'.$labelMyhdCustomer.'</span></p>';
					$userInfo.=$spanMyHdCustomer;
					$userInfo.=$linkFiche;
					
					$userInfo.='</div>';
					
					$tabvalues [] =$userInfo;
					// <th>Infos du mail</th>
					$label=($t->getIssatisfaction()==1)?'Mail de satisfaction':'Mail de résultat';
					$class=($t->getIssatisfaction()==1)?'primary':'success';
					$spanInfoType='<p><span class="badge badge-'.$class.'">'.$label.'</span></p>';
					
					$mailInfo='';
					if (isset($mail) && !empty($mail)){
						$mailInfo.='<p><strong>À :</strong> '.$mail.'</p>';
					}
					if (isset($sujetMail) && !empty($sujetMail)){
						$mailInfo.='<p><strong>Objet :</strong> '.$sujetMail.'</p>';
					}
					
					if (isset($bodyMail) && !empty($bodyMail)){
					
						$btn_details = '<a onclick="GET_DETAILS_MAIL('.$t->getId().')" style="cursor:pointer;color:#428bca;"><i class="fa fa-info-circle"></i> cliquez ici</a>';
						
						$mailInfo.='<p><strong>Corps :</strong> '.$btn_details.'</p>';
					}
					
					$tabvalues [] = $spanInfoType.$mailInfo;
					// <th>Action</th>
					$btn_delete='';
					if (in_array($loggedUser->getRankuser(),array(3))){
						$btn_delete='<button class="btn btn-xs red-sunglo" onclick="dl_h('.$t->getId().')" title="Supprimer"> <i class="fa fa-trash-o"></i> </button>';
					}
					$tabvalues [] = $btn_delete;
				
	
				$tabjson [] = $tabvalues;
			}
		}
	
		$resultsajax = array (
				"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function modaldetailsmailappsAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$admin_tools = $this->AdminTools ();
		$h = null;
		if ($id>0){
			$h = $this->getEntityManager ()->find ( 'Admin\Entity\HdAppHistory', $id );
		}
		$viewModel = new ViewModel ( array (
				'h' => $h,
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
}
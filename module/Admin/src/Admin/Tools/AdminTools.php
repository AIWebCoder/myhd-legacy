<?php

namespace Admin\Tools;

use Zend\Mvc\Controller\Plugin\AbstractPlugin;
use Exception;
use Admin\Entity\HdSupplier;
use Admin\Entity\Contact;
use Admin\Entity\HdFilesSupplier;
use Admin\Entity\HdProductSupplier;
use Admin\Entity\RfqFamily;
use Admin\Entity\User;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\Media;
use Admin\Entity\Jobbat;
use Admin\Entity\HdQuote;
use Admin\Entity\HdElementsQuote;
use Admin\Entity\HdIndex;
use Admin\Entity\HdRfq;
use Admin\Entity\Comment;
use Admin\Entity\Job;
use Admin\Entity\HdOffrePrix;
use Admin\Entity\Jobevent;
use Admin\Entity\HdConditionsPaiement;
use Admin\Entity\HdFilesQuote;
use Admin\Entity\HdFluxDiscussionDevis;
use Admin\Entity\RfqPaper;
use Admin\Entity\Jobstatus;
use Admin\Entity\HdElementsJob;
use Admin\Entity\Jobstate;
use Admin\Entity\HdHistoryMail;
use Admin\Entity\HdAdresseLivraison;
use Admin\Entity\HdEvents;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdCommandeHasAdresseLivraison;
use Admin\Entity\HdConfCommission;
use Admin\Entity\HdFacture;
use Admin\Entity\HdExpeditionCmdHasAdress;
use Admin\Entity\HdContactLivraison;
use Admin\Entity\HdFilesGlobal;
use Admin\Entity\HdFormcontactGlobal;
use Admin\Entity\HdNotification;
use Admin\Entity\HdNotifUser;
use Admin\Entity\HdHistoryRenvoieMailNews;
use Admin\Entity\HdSearchedCustomer;
use Admin\Entity\HdTemplateEmail;
use Admin\Entity\Representative;
use Admin\Entity\Customer;
// use Admin\Entity\HdPriceList;
// use Admin\Entity\HdTechnicalGroups;
use Admin\Entity\Product;
use Admin\Entity\Component;
use fpdi;
use Admin\Entity\HdBonLivraison;
use Admin\Entity\HdDocumentAttacher;
use Admin\Entity\Hdcontacthastype;
use Admin\Entity\HdTemplateMailConf;
use TCPDF;
use Admin\Entity\HdTypeRefusQuote;
use Admin\Entity\HdTypeContact;
use Admin\Entity\HdSigne;
use Admin\Entity\RfqProductElement;
use Admin\Entity\HdEmballageQuote;
use Admin\Entity\HdTechnicalGroups;
use Admin\Entity\HdCommandeHasAdresseFacturation;
use Admin\Entity\HdLineTg;
use Admin\Entity\HdTache;
use Admin\Entity\HdTacheReport;
use Admin\Entity\HdTacheEvent;
use Admin\Entity\QTest;
use Admin\Entity\QQuestion;
use Admin\Entity\QResponse;
use Admin\Entity\QTheme;
use Admin\Entity\QHelp;
use Admin\Entity\QAvis;
use Admin\Entity\QAnswer;
use Admin\Entity\QInvitationHistory;
use Admin\Entity\HdTacheComment;
use Admin\Entity\HdAppHistory;
use Admin\Entity\HdAppNews;
use Admin\Entity\HdPhoneNumber;
use Admin\Entity\HdProcessingBackground;
use Admin\Entity\HdTeam;
use Admin\Entity\HdRepresentativeTeam;
use Admin\Entity\HdQtesVars;
use Admin\Entity\HdOffresQtesVars;
use Admin\Entity\HdCurrencies;
use Admin\Entity\HdWcProductVariations;
use Admin\Entity\HdWcSettings;
use Admin\Entity\HdProjectManagers;
use Zend\Debug\Debug;

class AdminTools extends AbstractPlugin
{
	protected $em = null;
	protected $authservice;
	// Facturation TVA
	const TVA = 0.2;
	const MasqueTVA = 0.055;

	// Status devis
	const DEVIS_ENREGISTRE = 'Enregistré';
	const DEVIS_TRANSMIS = 'Transmis';
	const DEVIS_REFUSE = 'Refusé';
	const DEVIS_ACCEPTE = 'Accepté';
	const DEVIS_ANNULE = 'Annulé';

	// Status tache
	const TACHE_ENCOURS = 'Encours';
	const TACHE_PLANIFIE = 'Planifié';
	const TACHE_REPORTE = 'Reporté';
	const TACHE_TERMINE = 'Terminé';
	// Type tache
	const TACHE_APPEL = 'Appel';
	const TACHE_RELANCE = 'Relance';
	const TACHE_ANOMALIE = 'Anomalie';
	// Action tache
	const TACHE_TACHE = 'Tache';
	const TACHE_RDV = 'RDV';
	const TACHE_TRANSFERT = 'Transfert';
	// Source tache
	const TACHE_AUTO = 'Auto';
	const TACHE_SOURCE_RDV = 'RDV';
	const TACHE_APPEL_CLIENT = 'Appel client';
	const TACHE_MANUEL = 'Manuel';
	const TACHE_OP_MARKETING = 'Opération marketing';

	// Status commandes
	const COMMANDE_EN_COUR = 'WORK_IN_PROGRESS';
	const COMMANDE_LIVRE = 'DELIVERED_NOT_INVOICED';
	const COMMANDE_TERMINE = 'INVOICED';
	const COMMANDE_EXPEDIE = 'DISPATCH';
	const COMMANDE_APRENDRE_EN_CHARGE = 'PRE_IN_PROGRESS';
	const COMMANDE_EN_PRODUCTION = 'IN_PRODUCTION';

	public function getEntityManager()
	{
		if (null === $this->em) {
			$this->em = $this->getController()->getServiceLocator()->get('doctrine.entitymanager.orm_default');
		}
		return $this->em;
	}

	public function getAuthService()
	{
		if (!$this->authservice) {
			$this->authservice = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		}
		return $this->authservice;
	}

	public function loggedUser()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		return $loggedUser;
	}

	public function formatNombre(array $data)
	{
		// A000001
		$maxRang = ($data[0]) . "";
		$left = $data[1] - strlen($maxRang);
		if ($left > 0) {
			$maxRang = str_repeat("0", $left) . $maxRang;
		}
		return $maxRang;
	}

	public function generatePngBR($start, $restart, $nb_char, $qte, $x_brcode, $y_brcode, $width_brcode, $_destinationPath, $pathpdf)
	{
		$logFile = 'public/log/signe_pdf.log';
		ini_set('error_log', $logFile);
		//
		$pdf = new Fpdi();
		try {
			$pagecount = $pdf->setSourceFile($pathpdf);
		} catch (Exception $e) {

			if (stristr($e->getMessage(), 'File is encrypted')) {
				// echo $e->getMessage();
				return false;
			}
		}

		$pagecount = $pdf->setSourceFile($pathpdf);
		$num = $start;
		for ($j = 0; $j < $qte; $j++) {
			$num = $this->formatNombre([
				$num,
				$nb_char
			]);
			// var_dump($num);
			$bc = new \BarCodeGenrator($num);
			// var_dump($bc);die;
			// set text size
			$bc->barcode_text_size = 5;

			// set barcode bar thickness (thick bars)
			$bc->barcode_bar_thick = 4;

			// set barcode bar thickness (thin bars)
			$bc->barcode_bar_thin = 2;
			$path = $_destinationPath . '/' . $num . '.png';
			$pathimage = $path;
			// save barcode GIF file
			$bc->draw($_destinationPath . '/' . $num . ".png");
			if ($num < $restart)
				$num++;
			else
				$num = $start;

			// var_dump($pagecount);exit;

			for ($i = 1; $i <= $pagecount; $i++) {
				$tplIdx = $pdf->importPage($i);
				$size = $pdf->getTemplateSize($tplIdx);
				// $pdf->AddPage();
				// $pdf->addPage($specs['h'] > $specs['w'] ? 'P' : 'L');

				// if($i == 1){
				$orientation = ($size['h'] > $size['w']) ? 'P' : 'L';
				if ($orientation == "P") {
					$pdf->AddPage($orientation, array(
						$size['w'],
						$size['h']
					));
				} else {
					$pdf->AddPage($orientation, array(
						$size['h'],
						$size['w']
					));
				}
				$pdf->useTemplate($tplIdx, 0, 0, $size['w'], $size['h'], true);
				/*
				 * }else{
				 * $orientation = ($size['h'] > $size['w']) ? 'P' : 'L';
				 * if ($orientation == "P") {
				 * $pdf->AddPage($orientation, array($size['w'], $size['h']));
				 * } else {
				 * $pdf->AddPage($orientation, array($size['h'], $size['w']));
				 * }
				 * $pdf->useTemplate($tplIdx, 0, 0, 0,0, true);
				 * }
				 */

				// $html = '<img src="' . $pathimage . '" width="140px;">';
				// $pdf->writeHTMLCell(0, 0, 10, 20, $html, '', 0, 0, false, $orientation, true);
				// $pdf->setHeaderData();
				// }
				// $pdf->WriteHTML($html);
				// writeHTMLCell($size['w']/3, $size['h']-40, '', '', $html, $border=1);
				// }
				// $x_brcode = 15;
				// $y_brcode = 18;
				// $width_brcode = 27;
				$pdf->Image($pathimage, $x_brcode, $y_brcode, $width_brcode, '');
			}
			unlink($path);
		}
		ob_clean();
		$pdf->Output($pathpdf, 'F');
		return $pathpdf;
	}

	public function sendmailfrs1($idjob, $comment, $ismyhd, $urln = null)
	{
		$dateNow = new \DateTime();
		$folderYear = $dateNow->format('Y');

		$config = $this->getController()->getServiceLocator()->get('config');
		$success = false;
		// Les emails ADMIN
		$admin1_mail = $config['mail_config']['admin1_mail'];
		$admin2_mail = $config['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $config['mail_config']['dev1_mail'];
		$dev2_mail = $config['mail_config']['dev2_mail'];
		$dev3_mail = $config['mail_config']['dev3_mail'];
		// Les emails fab,pao,support
		$fab_mail = $config['mail_config']['fab_mail'];
		$pao_mail = $config['mail_config']['pao_mail'];
		$support_mail = $config['mail_config']['support_mail'];

		$path_upload = $config['module_config']['upload_location'];
		$tools_config = $config['tools_config']['ROOT_DIR'];
		$domaine = $config['module_config']['domaine'];

		// Infos ste
		$company_name = $config['site_config']['name'];
		$company_adress_l_1 = $config['site_config']['adresse_l_1'];
		$company_adress_l_2 = $config['site_config']['adresse_l_2'];
		$company_tel = $config['site_config']['tel'];
		$company_gerant = $config['site_config']['gerant'];

		$mail_bcc_array = array(
			$dev1_mail,
			$dev2_mail,
			$dev3_mail
		);
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$jobNumber = 0;
		$tool_job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
		// var_dump ( "relance mail notification type=RECEPTIONNE_ELL_BAT " );

		if (isset($tool_job)) {

			// ENREGISTRER NOTIFICATION CLIENT
			$contentNotif = 'Nouveau commentaire pour la commande n° ' . $tool_job->getJobnumber();
			if ($ismyhd == 1) {
				$type_mail = "ADD_COMMENT_BAT_FAB";
			} elseif ($ismyhd == 0) {
				$type_mail = "ADD_COMMENT_BAT";
			} else {
				$type_mail = "ADD_DOCUMENT_BAT";
				$contentNotif = 'Nouveau document pour la commande n° ' . $tool_job->getJobnumber();
			}
			$dComment = new \DateTime();
			$data_notifications = array(
				'ID' => 0,
				'NOTIF_DATE' => $dComment,
				'NOTIF_TYPE' => $type_mail,
				'NOTIF_TEXT' => $contentNotif,
				'NOTIF_ID_JOB' => $tool_job->getIdjob()
			);
			$tools_id_notif = $this->manageNotifications($data_notifications);
			$idClient = $tool_job->getContactsid();

			$NOM_CLIENT = $NOM_CONTACT = '';
			if ($tool_job->getCustomerid() != null && $tool_job->getCustomerid() > 0) {
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $tool_job->getCustomerid());
				if ($customer != null) {
					$NOM_CLIENT = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')';
				}
			}
			//error_log($NOM_CLIENT);
			if ($tool_job->getContactsid() > 0) {
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $tool_job->getContactsid());
				if ($contact != null) {
					$NOM_CONTACT = $contact->getFirstname() . ' ' . $contact->getLastname();
				}
			}


			$idFrs = 0;
			$emailFrs = null;

			$titreproduit = $tool_job->getTitle();

			if ($tools_id_notif != null) {
				// idfkclient

				// User concernée
				$succ = $this->addNotifUsers($tools_id_notif, array(
					3,
					6
				), $idFrs);
			}

			// send mail type BAT VALIDE or RETOUR

			// 4 - event

			$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
			$typeEvent = $type_mail;

			$contentEvent = "Nouveau Commentaire pour la commande n° " . $tool_job->getJobnumber() . ' par ' . $nameUser;
			if ($ismyhd == 2) {
				$contentEvent = "Nouveau document pour la commande n° " . $tool_job->getJobnumber() . ' par ' . $nameUser;
			}

			$data_event = array(
				'ID' => 0,
				'EVENT_TYPE' => $typeEvent,
				'EVENT_DATE' => new \DateTime(),
				'EVENT_CONTENT' => $contentEvent,
				'EVENT_ID_JOB' => $tool_job->getIdjob(),
				'EVENT_ID_USER' => $loggedUser->getIduser()
			);
			$tools_id_event = $this->manageEvents($data_event);
			$mail_subject = "My Havet digital : Nouveau Commentaire pour la commande n° " . $tool_job->getJobnumber();
			if ($ismyhd == 2) {
				$mail_subject = "My Havet digital : Nouveau document pour la commande n° " . $tool_job->getJobnumber();
			}
			$dNow = new \DateTime();
			$newBodyMail = '';
			$TemplateName = '';
			$datas_template = $this->getContentTemplateMail($type_mail);
			if (count($datas_template) > 0) {
				$templateHtmlMail = $datas_template["contentEmail"];
				$TemplateName = $datas_template["nameEmail"];
				$from_mail = $datas_template["sourceMail"];

				// start mail

				/**
				 * RECUPERER LA CONFIGURATION TEMPLATE
				 */
				$idTemplateMail = $datas_template["id"];
				$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
				$mail_to_array = array();
				// Concernant Fournisseur je récupère tous les users fournisseur
				// var_dump($idFrs);

				$idFrs = $tool_job->getIdfksupplier();
				$NOM_FRS = '';
				if ($idFrs != null) {
					$NOM_FRS = $tool_job->getIdfksupplier()->getName() . '  (' . $tool_job->getIdfksupplier()->getCode() . ')';
				}

				$NOM_COMMERCIAL = '';
				if ($tool_job->getIfkquote() != null) {
					$q = $tool_job->getIfkquote();
					$NOM_COMMERCIAL = $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')';
				}

				if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0 && $idFrs != null) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
					$query = $qb->getQuery();
					$results = $query->getResult();
					if (count($results) > 0) {
						foreach ($results as $userFrs) {
							if ($userFrs->getIdcontactsupplier() > 0) {
								// je cherche les codes types de contact;
								$code_exist = 0;
								// new Hdcontacthastype();
								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
								$query = $qb->getQuery();
								$types = $query->getResult();
								if (count($types) > 0) {
									foreach ($types as $t) {
										if ($t->getIdtype() > 0) {
											$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
											if ($tc != null) {
												if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
													$code_exist++;
												}
											}
										}
									}
								}

								if ($code_exist > 0) {
									$mail_to_array[] = $userFrs->getEmailuser();
								}
							}
						}
					}
				}

				// var_dump($mail_to_array);
				// concernant HD
				// $tool_job=new Job();
				// $tool_job->getIfkquote();
				if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
					foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
						if (!in_array($typeContact, array(
							'CHARGE AFFAIRE',
							'DEVISEUR'
						))) {
							$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
						} else {
							// Cas deviseur
							if ($tool_job->getIfkquote() != null) {
								if ($typeContact == 'DEVISEUR') {
									if ($tool_job->getIfkquote()->getIdfkuser() > 0) {
										$user = $this->getEntityManager()->find('Admin\Entity\User', $tool_job->getIfkquote()->getIdfkuser());
										if ($user->getEmailuser() != '') {
											$mail_bcc_array[] = $user->getEmailuser();
										}
									}
								}
								// Cas chargé d'affaire
								if ($typeContact == 'CHARGE AFFAIRE') {
									if ($tool_job->getIfkquote()->getCommercialcode() > 0) {
										$representative = $this->getRepresentative($tool_job->getIfkquote()->getCommercialcode());
										if ($representative->getRepresentativemail() != '') {
											$mail_bcc_array[] = $representative->getRepresentativemail();
										}
									}
								}
							}
						}
					}
				}
				if (count($mail_to_array) > 0) { // ref
					$mail_send_array = array();
					$mail_send_array = array_unique($mail_to_array);

					// $mail_send_array[] = $fab_mail;
					// $mail_send_array[] = $pao_mail;
				} else {
					$mail_send_array = array();
					$mail_send_array[] = $fab_mail;
				}
				// var_dump($mail_send_array);var_dump($mail_bcc_array);
				$mail_send_array = array_unique($mail_send_array);
				$mail_bcc_array = array_unique($mail_bcc_array);

				$nomcontact = null;
				$keyword = array(
					"{header_mail_img}",
					"{titre}",
					// "{nameUser}",
					"{datetraitement}",
					"{jobnumber}",
					"{url_cmd}",
					"{DATE_COMMENT}",
					"{NOM_USER}",
					"{cont_COMMENT_CONTENT}",

					"{NOM_CLIENT}",
					"{NOM_CONTACT}",
					"{NOM_FRS}",
					"{NOM_COMMERCIAL}",

					"{usertraitement}",

					"{company_name}",
					"{company_adress_l_1}",
					"{company_adress_l_2}",
					"{company_tel}"
				);
				$url = null;
				if ($urln != null) {
					// $url = $this->get_tiny_url ( $urln );
					$url = $urln;
				}
				$keyreplace = array(
					$datas_template["urlImage"],
					$mail_subject,
					// (($nomcontact != null) ? $nomcontact : ""),
					$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
					$tool_job->getJobnumber(),
					$url,
					$dComment->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
					$nameUser,
					$comment,

					$NOM_CLIENT,
					$NOM_CONTACT,
					$NOM_FRS,
					$NOM_COMMERCIAL,

					$loggedUser->getGenderuser() . ' ' . $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . '(' . $loggedUser->getEmailuser() . ')',

					$company_name,
					$company_adress_l_1,
					$company_adress_l_2,
					$company_tel
				);
				$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
				// }

				if (isset($newBodyMail) && !empty($newBodyMail)) {

					$data = array(
						'body_mail' => $newBodyMail,
						'title_mail' => $mail_subject
					);
					$template = 'template_mail';
					// $mail_to_array = array (
					// 'alafai@havetdigital.fr'
					// );

					//error_log ( "valide bat To " );
					//error_log ( print_r ( $mail_send_array, true ) );
					$success = $this->generalSendMail($mail_send_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
					// end mail
					$SendError = "";
					if ($success) {

						$content_mail = "Le mail de Nouveau commentaire a été envoyé avec succès";
						if ($ismyhd == 2) {
							$content_mail = "Le mail de Nouveau document a été envoyé avec succès";
						}
						//error_log ( "Content " . $content_mail );
					} else {
						$content_mail = "Error d\'envoyé  mail de Nouveau commentaire pour la commande n°";
						$SendError = "Error d\'envoyé  mail de Nouveau commentaire pour la commande n°";
						if ($ismyhd == 2) {
							$content_mail = "Error d\'envoyé  mail de Nouveau document pour la commande n°";
							$SendError = "Error d\'envoyé  mail de Nouveau document pour la commande n°";
						}
						//error_log ( "Content " . $content_mail );
					}
					// $from_mail = "ne-pas-repondre@havetdigital.fr";
					$datah = array(
						'from_mail' => $from_mail,
						'type_mail' => $type_mail,
						'Content_mail' => $newBodyMail,
						'IdJob' => $tool_job->getIdjob(),
						'IdBat' => '',
						'IdDevis' => '',
						'Subject_mail' => $mail_subject,
						'SendDate' => $dNow,
						'SendState' => ($success) ? 1 : 0,
						'RecipientMail' => implode(",", $mail_send_array),
						'BccMail' => implode(",", $mail_bcc_array),
						'SendError' => $SendError,
						'TemplateName' => $TemplateName
					);
					$tool_h_mail = $this->manageMailhisrorique($datah);
				}

				// end mail
			}
		}

		return true;
	}

	public function get_tiny_url($url)
	{
		$ch = curl_init();
		$timeout = 5;
		curl_setopt($ch, CURLOPT_URL, 'http://tinyurl.com/api-create.php?url=' . $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
		$data = curl_exec($ch);
		curl_close($ch);
		return $data;
	}

	public function coverimagepdf($pathimage, $pathpdf, $pathpdfout, $nbrpage = 1)
	{
		$logFile = 'public/log/coverimagepdf.log';
		ini_set('error_log', $logFile);

		$pdf = new Fpdi();
		$files = [
			$pathpdf
		];
		foreach ($files as $file) {
			$pageCount = $pdf->setSourceFile($file);
			// if($nbrpage>$pageCount || $nbrpage==0){
			// $nbrpage=$pageCount;
			// }
			for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

				$pdf->AddPage();
				$pageId = $pdf->importPage($pageNo, '/MediaBox');
				// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
				$s = $pdf->useTemplate($pageId, 10, 10, 200);
				// $img_file = "http://" . $_SERVER ['HTTP_HOST'] .'/img/logo_my_hd.png';

				$bMargin = $pdf->getBreakMargin();
				// get current auto-page-break mode
				$auto_page_break = $pdf->getAutoPageBreak();
				// disable auto-page-break
				$pdf->SetAutoPageBreak(false, 0);

				$pdf->Image($pathimage, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
				// restore auto-page-break status
				$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
				// set the starting point for the page content
				$pdf->setPageMark();
			}
		}
		$pdf->Output($pathpdfout, 'F');
		//
		return true;
	}

	public function manageSigne(array $data)
	{
		$signe = new HdSigne();
		if ($data['ID'] > 0)
			$signe = $this->getEntityManager()->find('Admin\Entity\HdSigne', $data['ID']);

		isset($data['Iduser']) ? $signe->setIduser($data['Iduser']) : '';
		isset($data['Datesigne']) ? $signe->setDatesigne($data['Datesigne']) : '';
		isset($data['Ip']) ? $signe->setIp($data['Ip']) : '';
		isset($data['Macadresse']) ? $signe->setMacadresse($data['Macadresse']) : '';
		isset($data['Telconfirmation']) ? $signe->setTelconfirmation($data['Telconfirmation']) : '';
		isset($data['Codeconfirmation']) ? $signe->setCodeconfirmation($data['Codeconfirmation']) : '';
		isset($data['Pathimgsigne']) ? $signe->setPathimgsigne($data['Pathimgsigne']) : '';

		$this->getEntityManager()->persist($signe);
		$this->getEntityManager()->flush();

		return $signe;
	}

	// ******************************************* Synchro job wtp
	public function addAddressCommande(array $data)
	{
		$Component = new HdElementsJob();
		if ($data['idComponent'] > 0)
			$Component = $this->getEntityManager()->find('Admin\Entity\HdElementsJob', $data['idComponent']);

		try {

			isset($data['job_idJob']) ? $Component->setIdfkjob($data['job_idJob']) : '';
			isset($data['NumElem']) ? $Component->setNumelem($data['NumElem']) : '';
			isset($data['nameComponent']) ? $Component->setElementtitle($data['nameComponent']) : '';
			// isset ( $data ['poste'] ) ? $Component->set( $data ['poste'] ) : '';

			isset($data['print']) ? $Component->setTxtprint($data['print']) : '';
			// isset ( $data ['paper'] ) ? $Component->set( $data ['paper'] ) : '';
			// isset ( $data ['quantityFormatPrinting'] ) ? $Component->set( $data ['quantityFormatPrinting'] ) : '';
			isset($data['finishing']) ? $Component->setTxtfaconnage($data['finishing']) : '';
			// isset ( $data ['frontColorDesc'] ) ? $Component->sett( $data ['frontColorDesc'] ) : '';
			// isset ( $data ['backColorDesc'] ) ? $Component->setContent( $data ['backColorDesc'] ) : '';

			// isset ( $data ['frontcolors'] ) ? $Component->setCertification( $data ['frontcolors'] ) : '';
			// isset ( $data ['backcolors'] ) ? $Component->setFormat( $data ['backcolors'] ) : '';
			// isset ( $data ['backColorDesc'] ) ? $Component->setContent( $data ['backColorDesc'] ) : '';
			isset($data['paper']) ? $Component->setTxtelementdescription($data['paper']) : '';

			$this->getEntityManager()->persist($Component);
			$this->getEntityManager()->flush();
			//$this->manageTaskEvent('AdminTools-addAddressCommande', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['job_idJob']);
			$tools_id = $Component;
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function addProduct(array $data)
	{
		$product = new Product();
		if ($data['idProduct'] > 0)
			$product = $this->getEntityManager()->find('Admin\Entity\Product', $data['idProduct']);
		isset($data['nameProduct']) ? $product->setNameproduct($data['nameProduct']) : '';
		isset($data['certification']) ? $product->setCertification($data['certification']) : '';
		isset($data['format']) ? $product->setFormat($data['format']) : '';
		isset($data['content']) ? $product->setContent($data['content']) : '';

		$this->getEntityManager()->persist($product);
		$this->getEntityManager()->flush();

		return $product;
	}

	public function addComponent(array $data)
	{
		$Component = new HdElementsJob();
		if ($data['idComponent'] > 0)
			$Component = $this->getEntityManager()->find('Admin\Entity\HdElementsJob', $data['idComponent']);

		try {

			isset($data['job_idJob']) ? $Component->setIdfkjob($data['job_idJob']) : '';
			isset($data['NumElem']) ? $Component->setNumelem($data['NumElem']) : '';
			isset($data['nameComponent']) ? $Component->setElementtitle($data['nameComponent']) : '';
			// isset ( $data ['poste'] ) ? $Component->set( $data ['poste'] ) : '';

			isset($data['print']) ? $Component->setTxtprint($data['print']) : '';
			isset($data['format']) ? $Component->setTxtformat($data['format']) : '';
			// isset ( $data ['quantityFormatPrinting'] ) ? $Component->set( $data ['quantityFormatPrinting'] ) : '';
			isset($data['finishing']) ? $Component->setTxtfaconnage($data['finishing']) : '';
			// isset ( $data ['frontColorDesc'] ) ? $Component->sett( $data ['frontColorDesc'] ) : '';
			// isset ( $data ['backColorDesc'] ) ? $Component->setContent( $data ['backColorDesc'] ) : '';

			// isset ( $data ['frontcolors'] ) ? $Component->setCertification( $data ['frontcolors'] ) : '';
			// isset ( $data ['backcolors'] ) ? $Component->setFormat( $data ['backcolors'] ) : '';
			// isset ( $data ['backColorDesc'] ) ? $Component->setContent( $data ['backColorDesc'] ) : '';
			isset($data['paper']) ? $Component->setTxtelementdescription($data['paper']) : '';
			isset($data['autre_support']) ? $Component->setTxtsupport($data['autre_support']) : '';
			isset($data['paper']) ? $Component->setTxtautresupport($data['paper']) : '';

			$this->getEntityManager()->persist($Component);
			$this->getEntityManager()->flush();
			$tools_id = $Component;
			//$this->manageTaskEvent('AdminTools-addComponent', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['job_idJob']);
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function relancermailbat($idjob)
	{
		$dateNow = new \DateTime();
		$folderYear = $dateNow->format('Y');

		$config = $this->getServiceLocator()->get('config');

		// Les emails ADMIN
		$admin1_mail = $config['mail_config']['admin1_mail'];
		$admin2_mail = $config['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $config['mail_config']['dev1_mail'];
		$dev2_mail = $config['mail_config']['dev2_mail'];
		$dev3_mail = $config['mail_config']['dev3_mail'];
		// Les emails fab,pao,support
		$fab_mail = $config['mail_config']['fab_mail'];
		$pao_mail = $config['mail_config']['pao_mail'];
		$support_mail = $config['mail_config']['support_mail'];

		$path_upload = $config['module_config']['upload_location'];
		$tools_config = $config['tools_config']['ROOT_DIR'];
		$domaine = $config['module_config']['domaine'];

		$numfournisseur = 0;
		$jobNumber = 0;
		$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
		error_log("relance mail notification   type=RECEPTIONNE_ELL_BAT ");
		// $job=new Job();
		if (isset($job)) {

			// ENREGISTRER NOTIFICATION CLIENT
			$contentNotif = 'Nouveau élement reçu pour la commande n° ' . $job->getJobnumber();
			$typeNotif = 'RECEPTIONNE_ELL_BAT';
			$data_notifications = array(
				'ID' => 0,
				'NOTIF_DATE' => new \DateTime(),
				'NOTIF_TYPE' => $typeNotif,
				'NOTIF_TEXT' => $contentNotif,
				'NOTIF_ID_JOB' => $job->getIdjob()
			);
			$tools_id_notif = $this->manageNotifications($data_notifications);
			if ($tools_id_notif != null) {
				$succ = $this->addNotifUsers($tools_id_notif, array(), 0, $idClient);
			}

			// send mail type RECPTIONNER ELL BAT
			$type_mail = "RECEPTIONNE_ELL_BAT";
			$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
			$dNow = new \DateTime();
			$newBodyMail = '';
			$datas_template = $this->getContentTemplateMail($type_mail);
			if (count($datas_template) > 0) {
				$templateHtmlMail = $datas_template["contentEmail"];

				$idClient = $job->getCustomerid();
				if ($idClient > 0) {
					// if($job->getContactsid()!=null && $job->getContactsid()>0){
					$contact = null;
					$user = null;

					$idContact = $job->getContactsid();
					if (!$idContact && $job->getIfkquote() != null) {
						// new Contact();
						// $job=new Job();

						$emailContactQuote = $job->getIfkquote()->getEmailcontact();

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('c')->from('Admin\Entity\Contact', 'c')->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')->where('c.customerid = :customerid')->setParameter('customerid', $idClient)->andWhere('c.emailcontact = :emailcontact')->setParameter('emailcontact', $emailContactQuote)->andWhere('c.isActive = :isActive')->setParameter('isActive', 1);
						$contacts = $qb->getQuery()->getResult();
						if (count($contacts) > 0) {
							$contact = $contacts[0];

							foreach ($contacts as $c) {

								if ($c->getIsfirst() == 1) {
									$contact = $c;
								}
							}
							$idContact1 = $contact->getIdcontact();
							if ($idContact1 > 0) {
								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $idContact1);
								$rsusers = $qb->getQuery()->getResult();
								if (count($rsusers) > 0) {
									$user = $rsusers[0];
								}
							}
						}
					} else {

						// $contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid() );
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('c', 'u')->from('Admin\Entity\Contact', 'c')->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')->where('c.idcontact = :idc')->setParameter('idc', $job->getContactsid());
						$contacts = $qb->getQuery()->getResult();
						if (count($contacts) > 0) {
							$contact = $contacts[0];
							$user = $contacts[1];
						}
					}

					error_log("send mail update bat");
					if ($contact != null && $user != null) {
						$nomcontact = $contact->getFirstname() . ' ' . $contact->getLastname();
						$keyword = array(
							"{header_mail_img}",
							"{titre}",
							"{nameUser}",
							"{datetraitement}",
							"{jobnumber}",
							"{url_cmd}",
							"{usertraitement}"
						);
						$keyreplace = array(
							$datas_template["urlImage"],
							$mail_subject,
							(($nomcontact != null) ? $nomcontact : ""),
							$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
							$tool_job->getJobnumber(),
							($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $tool_job->getIdjob()) : '',
							$loggedUser->getGenderuser() . ' ' . $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . '(' . $loggedUser->getEmailuser() . ')'
						);
						$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);

						if (isset($newBodyMail) && !empty($newBodyMail)) {

							$data = array(
								'body_mail' => $newBodyMail,
								'title_mail' => $mail_subject
							);
							$template = 'template_mail';

							error_log("nomcontact" . $contact->getGenderContact() . ' ' . $contact->getFirstname() . ' ' . $contact->getLastname());
							error_log("mail contact" . $contact->getEmailcontact());
							if ($contact->getEmailcontact() != null) {
								$mail_to_array[] = $contact->getEmailcontact();
								error_log('MAIL TO : ' . $contact->getEmailcontact());
							} else {
								error_log("adresse mail invalide");
							}
							// $mail_to_array [] = $dev1_mail;

							$mail_bcc_array = array(
								$dev2_mail,
								$dev3_mail,
								$pao_mail
							);

							$from_mail = $support_mail;
							$date_send = new \DateTime();

							error_log("send mail");
							error_log(print_r($data, true));
							// $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
							$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
							// end mail
							if ($success) {
								$content_mail = "notification : mail de transfert bat a été envoyé avec succès";
								error_log("Content " . $content_mail);
							} else {
								$content_mail = "notification : Error d\'envoyé  mail de transfert bat";
								error_log("Content " . $content_mail);
							}

							$datah = array(
								'from_mail' => $from_mail,
								'type_mail' => $type_mail,
								'Content_mail' => $newBodyMail,
								'IdJob' => $job->getIdjob(),
								'IdBat' => '',
								'IdDevis' => '',
								'Subject_mail' => $mail_subject,
								'SendDate' => $date_send,
								'SendState' => ($success) ? 1 : 0,
								'RecipientMail' => implode(",", $mail_to_array)
							);

							$tool_h_mail = $this->manageMailhisrorique($datah);
						}
					}
				} else {
					// message pas client
				}
			}
		}
	}

	public function managefileattachement(array $data)
	{
		$document = new HdDocumentAttacher();
		if ($data['ID'] > 0)
			$document = $this->getEntityManager()->find('Admin\Entity\HdDocumentAttacher', $data['ID']);

		try {

			isset($data['job_idJob']) ? $document->setIdjob($data['job_idJob']) : '';
			isset($data['Dategenerated']) ? $document->setDategenerated($data['Dategenerated']) : '';
			isset($data['Isimprimer']) ? $document->setIsimprimer($data['Isimprimer']) : '';
			isset($data['Issigne']) ? $document->setIssigne($data['Issigne']) : '';
			isset($data['Namedoc']) ? $document->setNamedoc($data['Namedoc']) : '';
			isset($data['Path']) ? $document->setPath($data['Path']) : '';
			isset($data['Typedocument']) ? $document->setTypedocument($data['Typedocument']) : '';
			isset($data['Usergenerated']) ? $document->setUsergenerated($data['Usergenerated']) : '';
			isset($data['Idfkuser']) ? $document->setIdfkuser($data['Idfkuser']) : '';
			isset($data['idfksupplier']) ? $document->setIdfksupplier($data['idfksupplier']) : '';
			isset($data['Usergenerated']) ? $document->setUsergenerated($data['Usergenerated']) : '';

			isset($data['Ispartageclient']) ? $document->setIspartageclient($data['Ispartageclient']) : '';
			isset($data['Ispartagefrs']) ? $document->setIspartagefrs($data['Ispartagefrs']) : '';
			$this->getEntityManager()->persist($document);
			$this->getEntityManager()->flush();
			$tools_id = $document;
			//$this->manageTaskEvent('AdminTools-managefileattachement', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['job_idJob']);
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function concatinationPdf($file1, $file2, $fileout)
	{
		var_dump("add cgv");
		$config = $this->getController()->getServiceLocator()->get('config');
		$binary_pdftk = $config['module_config']['path_pdftk_binary'];
		$my_file_exec = '"' . $binary_pdftk . '" ';

		$filecopy = null;

		error_log('---- creation concatinationPdf------ -------------: ');

		$my_file_exec .= '"' . $file1 . '" "' . $file2 . '" cat output "' . $fileout . '"';
		var_dump($my_file_exec);

		if (file_exists($fileout)) {

			$my_file_exec .= '"' . $file1 . '" "' . $file2 . '" cat output "' . $fileout . '"';
			error_log('---- my_file_exec2------ -------------: ' . $my_file_exec);

			exec($my_file_exec);
			return true;
		}
		return false;
	}
	// **********************************************General
	public function formatNombreChiffre(array $data)
	{
		// A000001
		$maxRang = ($data['ID']) . "";
		$left = $data['NOMBRE_CHIFFRE'] - strlen($maxRang);
		if ($left > 0) {
			$maxRang = str_repeat("0", $left) . $maxRang;
		}
		return $maxRang;
	}

	// ******************************************* Facturation
	public function manageInvoice(array $data)
	{
		$facture = new HdFacture();
		if ($data['id'] > 0)
			$facture = $this->getEntityManager()->find('Admin\Entity\HdFacture', $data['id']);
		isset($data['supplier']) ? $facture->setIdsupplier($data['supplier']) : '';
		isset($data['customer']) ? $facture->setIdCustomer($data['customer']) : '';
		isset($data['num']) ? $facture->setNumfacture($data['num']) : '';
		isset($data['isDevConnect']) ? $facture->setIsdevconnect($data['isDevConnect']) : '';
		isset($data['isMontantDH']) ? $facture->setIsmontantdh($data['isMontantDH']) : '';
		isset($data['date_creation']) ? $facture->setDatecreation($data['date_creation']) : '';
		isset($data['type']) ? $facture->setType($data['type']) : '';
		isset($data['etat']) ? $facture->setEtat($data['etat']) : '';
		isset($data['date_etat']) ? $facture->setDateetat($data['date_etat']) : '';
		isset($data['date_echeance']) ? $facture->setDateecheance($data['date_echeance']) : '';
		isset($data['date_paiement']) ? $facture->setDatepaiement($data['date_paiement']) : '';
		isset($data['montant_ht']) ? $facture->setMontantht($data['montant_ht']) : '';
		isset($data['montant_ttc']) ? $facture->setMontantttc($data['montant_ttc']) : '';
		isset($data['montant_tva']) ? $facture->setMontanttva($data['montant_tva']) : '';
		isset($data['txt_facture']) ? $facture->setTextefacture($data['txt_facture']) : '';
		isset($data['description']) ? $facture->setDescription($data['description']) : '';

		$this->getEntityManager()->persist($facture);
		$this->getEntityManager()->flush();

		return $facture;
	}
	// ********************************************Commande
	public function manageMedia(array $data)
	{
		$media = new Media();
		if (isset($data['ID']) && $data['ID'] > 0)
			$media = $this->getEntityManager()->find('Admin\Entity\Media', $data['ID']);

		try {

			(isset($data['PATHNAME'])) ? $media->setPathname($data['PATHNAME']) : '';
			(isset($data['DATE'])) ? $media->setDate($data['DATE']) : '';
			(isset($data['TOKENMEDIABAT'])) ? $media->setTokenmediabat($data['TOKENMEDIABAT']) : '';
			(isset($data['MEDIANAMEBAT'])) ? $media->setMedianamebat($data['MEDIANAMEBAT']) : '';
			(isset($data['IDJOBS'])) ? $media->setIdjobs($data['IDJOBS']) : '';
			(isset($data['COMMENTSID'])) ? $media->setCommentsid($data['COMMENTSID']) : '';
			(isset($data['ISPRODFILE'])) ? $media->setIsProdfile($data['ISPRODFILE']) : '';
			(isset($data['MEDIANAMEBATCLIENT'])) ? $media->setMedianamebatclient($data['MEDIANAMEBATCLIENT']) : '';
			(isset($data['MEDIANAMEBATSIGNEE'])) ? $media->setMedianamebatsigne($data['MEDIANAMEBATSIGNEE']) : '';

			$this->getEntityManager()->persist($media);
			$this->getEntityManager()->flush();
			$tools_id_file = $media;
			//$this->manageTaskEvent('AdminTools-manageMedia', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['IDJOBS']);
		} catch (Exception $e) {
			error_log($e->getMessage());
			$tools_id_file = null;
		}

		return $tools_id_file;
	}

	/**
	 * Bat accepté pour commande
	 * Pour la société ACE
	 * En la personne de Mme DERTYUT Laurence
	 * Le 12 /12/2109 à 7 H 20
	 */
	public function getSignatureTextBat($idjob)
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$ligne = null;
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			if ($job) {
				$q = $job->getIfkquote();

				if ($q != null) {
					// $q=new HdQuote();
					$l1 = 'BAT accepté pour la commande ' . $job->getJobnumber();

					$idCustomer = $q->getIdfkclient();
					$nameCustomer = '';
					if ($idCustomer > 0) {
						$nameCustomer = $this->getNameCustomer($idCustomer, 1);
					}
					$l2 = 'Pour la société ' . $nameCustomer;

					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

					$l3 = 'En la personne de ' . $nameUser;

					$dateAcceptation = new \DateTime();

					$l4 = 'Le ' . $dateAcceptation->format('d/m/Y') . ' à ' . $dateAcceptation->format('H:i:s');

					if ($job->getIdfksupplier() != null) {
						$l5 = 'Fabriquer et facturer par ' . $job->getIdfksupplier()->getName();
					} else {
						$l5 = '';
					}
					$l6 = 'Commercialiser par Havetdigital';
					$ligne = array(
						'l1' => $l1,
						'l2' => $l2,
						'l3' => $l3,
						'l4' => $l4,
						'l5' => $l5,
						'l6' => $l6
					);
				}
			}
		}
		return $ligne;
	}

	public function addsignetopdf($pathpdf, $pathimage, $idjob = null)
	{
		$logFile = 'public/log/signe_pdf.log';
		ini_set('error_log', $logFile);

		$pdf = new Fpdi();
		try {
			$pagecount = $pdf->setSourceFile($pathpdf);
		} catch (Exception $e) {

			if (stristr($e->getMessage(), 'File is encrypted')) {
				// echo $e->getMessage();
				return false;
			}
		}

		$pagecount = $pdf->setSourceFile($pathpdf);
		for ($i = 1; $i <= $pagecount; $i++) {
			$tplIdx = $pdf->importPage($i);
			$size = $pdf->getTemplateSize($tplIdx);
			// $pdf->AddPage();
			// $pdf->addPage($specs['h'] > $specs['w'] ? 'P' : 'L');

			// if($i == 1){
			$orientation = ($size['h'] > $size['w']) ? 'P' : 'L';
			if ($orientation == "P") {
				$pdf->AddPage($orientation, array(
					$size['w'],
					$size['h']
				));
			} else {
				$pdf->AddPage($orientation, array(
					$size['h'],
					$size['w']
				));
			}
			$pdf->useTemplate($tplIdx, 20, 0, $size['w'] - 40, $size['h'] - 50, true);
			/*
			 * }else{
			 * $orientation = ($size['h'] > $size['w']) ? 'P' : 'L';
			 * if ($orientation == "P") {
			 * $pdf->AddPage($orientation, array($size['w'], $size['h']));
			 * } else {
			 * $pdf->AddPage($orientation, array($size['h'], $size['w']));
			 * }
			 * $pdf->useTemplate($tplIdx, 0, 0, 0,0, true);
			 * }
			 */
			$pdf->setHeaderData();
			// $pdf->useTemplate($tplIdx);

			// $pdf->MultiCell(0, 5,'$pdf', 0, 'J', 0, 2, '', '', true, 0, false);
			// if($i==1){
			// $pdf->Image($pathimage, $size['w']/2, $size['h']-40, 30, '', '', 'test', '', false, 300);
			// var_dump($idjob);

			// if($i == 1){
			$txtSignature = "";
			if ($idjob != null) {
				$tabLigne = $this->getSignatureTextBat($idjob);

				if (count($tabLigne) > 0) {
					$txtSignature = '<p style="font-size:8px;">' . $tabLigne['l1'] . '<br>' . $tabLigne['l2'] . '<br>' . $tabLigne['l3'] . '<br>' . $tabLigne['l4'] . (($tabLigne['l5'] != '') ? '<br>' . $tabLigne['l5'] : '') . (($tabLigne['l6'] != '') ? '<br>' . $tabLigne['l6'] : '') . '</p>';
				}
			}
			$html = '
                <table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
                	            
                	            
                	            
                	<tr>
                            <td>' . $txtSignature . '</td><td>Signature :  <img src="' . $pathimage . '" width="140px;"></td>
                	</tr>
                                
                </table>
                ';
			$pdf->writeHTMLCell(0, 0, 10, $size['h'] - 50, $html, '', 0, 0, false, $orientation, true);
			// }
			// $pdf->WriteHTML($html);
			// writeHTMLCell($size['w']/3, $size['h']-40, '', '', $html, $border=1);
			// }
			// $pdf->Image($pathimage,$pdfxaxis,$pdfyaxis,$pdfwith,$pdfheight);
		}
		ob_clean();
		$pdf->Output($pathpdf, 'F');
		return true;
		/*
		 * $files = [
		 * $pathpdf
		 * ];
		 * foreach ( $files as $file ) {
		 * $pageCount = $pdf->setSourceFile ( $file );
		 * // if($nbrpage>$pageCount || $nbrpage==0){
		 * // $nbrpage=$pageCount ;
		 * // }
		 * for($pageNo = 1; $pageNo <= $pageCount; $pageNo ++) {
		 *
		 * $pdf->AddPage ();
		 * $pageId = $pdf->importPage ( $pageNo, '/MediaBox' );
		 * // $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
		 * $s = $pdf->useTemplate ( $pageId, 10, 10, 200 );
		 * // $img_file = "http://" . $_SERVER ['HTTP_HOST'] .'/img/logo_my_hd.png';
		 *
		 * $bMargin = $pdf->getBreakMargin();
		 * // get current auto-page-break mode
		 * $auto_page_break = $pdf->getAutoPageBreak();
		 * // disable auto-page-break
		 * $pdf->SetAutoPageBreak(false, 0);
		 *
		 * $pdf->Image($pathimage, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
		 * // restore auto-page-break status
		 * $pdf->SetAutoPageBreak($auto_page_break, $bMargin);
		 * // set the starting point for the page content
		 * $pdf->setPageMark();
		 *
		 * }
		 * }
		 * $pdf->Output ( $pathpdfout, 'F' );
		 * //
		 *
		 *
		 * return true;
		 */
	}

	//
	public function manageExpeditionquantite(array $data)
	{
		$exadresl = new HdExpeditionCmdHasAdress();

		if (isset($data['id']) && $data['id'] > 0)
			$exadresl = $this->getEntityManager()->find('Admin\Entity\HdExpeditionCmdHasAdress', $data['id']);

		try {
			$CommandeHasAdresseLivraiso = null;
			// var_dump($data ['input_id_cmd_adresse']);
			if (isset($data['input_id_cmd_adresse'])) {
				$CommandeHasAdresseLivraiso = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $data['input_id_cmd_adresse']);
				(isset($CommandeHasAdresseLivraiso)) ? $exadresl->setIdCmdHasAdresse($CommandeHasAdresseLivraiso) : '';
			}

			(isset($data['quantite_liv'])) ? $exadresl->setQuantite($data['quantite_liv']) : '';

			(isset($data['num_bon_liv'])) ? $exadresl->setNumBl($data['num_bon_liv']) : '';

			(isset($data['id_Transporteur'])) ? $exadresl->setTransporteur($data['id_Transporteur']) : '';
			(isset($data['DATE_expedition'])) ? $exadresl->setDateExpidition(new \DateTime($data['DATE_expedition'])) : '';

			// (isset ( $data ['Etatexpdie'] )) ? $adresl->setEtatexpdie( $data ['Etatexpdie'] ) : '';

			$this->getEntityManager()->persist($exadresl);

			$this->getEntityManager()->flush();
			$tools_id = $exadresl;
			$Etatexpdie = null;
			$quantiteexpdie = 0;
			// verification des quantite
			if (isset($data['quantite_liv']) && isset($CommandeHasAdresseLivraiso)) {

				if ($CommandeHasAdresseLivraiso->getQuantiteExpedie() > 0) {
					$quantiteexpdie = (int) $CommandeHasAdresseLivraiso->getQuantiteExpedie() + (int) $data['quantite_liv'];
				} else {
					$quantiteexpdie = (int) $data['quantite_liv'];
				}

				if ($quantiteexpdie < $CommandeHasAdresseLivraiso->getQuantite()) {
					$Etatexpdie = "En cours";
				} elseif ($quantiteexpdie == $CommandeHasAdresseLivraiso->getQuantite()) {
					$Etatexpdie = "Éxpedié";
				}
			}
			$data = array(
				"id" => $data['input_id_cmd_adresse'],
				"quantiteExpedie" => $quantiteexpdie,
				"Etatexpdie" => $Etatexpdie
			);

			$id_tools = $this->manageCommandeHasAdresseLivraison($data);
		} catch (Exception $e) {

			$tools_id = null;
		}

		return $tools_id;
	}

	public function manageCommandeHasAdresseFacturation(array $data)
	{
		$address = new HdCommandeHasAdresseFacturation();
		if (isset($data['id']) && $data['id'] > 0)
			$address = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseFacturation', $data['id']);

		try {
			if (isset($data['adresse'])) {
				$adresse = $this->getEntityManager()->find('Admin\Entity\HdAdresseLivraison', $data['adresse']);
				(isset($adresse)) ? $address->setIdAdresseFacturation($adresse) : '';
			}
			if (isset($data['contact'])) {
				$Contact = $this->getEntityManager()->find('Admin\Entity\Contact', $data['contact']);
				(isset($Contact)) ? $address->setIdContact($Contact) : '';
			}
			// txtcontact
			// (isset ( $data ['txtcontact'] )) ? $adresl->setTxtcontact ( $data ['txtcontact'] ) : '';
			(isset($data['idcommande'])) ? $address->setIdCommande($data['idcommande']) : '';

			(isset($data['Idcustomer'])) ? $address->setIdcustomer($data['Idcustomer']) : '';

			$this->getEntityManager()->persist($address);
			$this->getEntityManager()->flush();
			$tools_id = $address;
			//$this->manageTaskEvent('AdminTools-manageCommandeHasAdresseFacturation', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['idcommande']);
		} catch (Exception $e) {
			error_log($e->getMessage());
			$tools_id = null;
		}

		return $tools_id;
	}

	public function manageCommandeHasAdresseLivraison(array $data)
	{
		$adresl = new HdCommandeHasAdresseLivraison();
		if (isset($data['id']) && $data['id'] > 0)
			$adresl = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $data['id']);

		try {
			if (isset($data['adresse'])) {
				$adresse = $this->getEntityManager()->find('Admin\Entity\HdAdresseLivraison', $data['adresse']);
				(isset($adresse)) ? $adresl->setIdAdresseLivraison($adresse) : '';
			}
			if (isset($data['contact'])) {
				// var_dump($data ['contact']);
				// exit();
				$Contact = $this->getEntityManager()->find('Admin\Entity\Contact', $data['contact']);
				(isset($Contact)) ? $adresl->setIdContact($Contact) : '';
			}
			// txtcontact
			(isset($data['txtcontact'])) ? $adresl->setTxtcontact($data['txtcontact']) : '';
			(isset($data['idcommande'])) ? $adresl->setIdCommande($data['idcommande']) : '';

			$job = null;
			if (isset($data['idcommande']) && $data['quantite']) {
				$job = $data['idcommande'];
				$quantite = 0;
				if (isset($job) && $job->getQuantiteExpedieJob() > 0) {
					// (isset ( $data ['quantite'] )) ? $adresl->setQuantiteExpedie ( ( int ) $adresl->getQuantiteExpedie() + ( int ) $data ['quantite'] ) : '';
					// (isset ( $data ['quantite'] )) ? $job->setQuantiteExpedieJob ( ( int ) $adresl->getQuantiteExpedieJob() + ( int ) $data ['quantite'] ) : '';
					$quantite = (int) $data['quantite'] + (int) $job->getQuantiteExpedieJob();

					if ($data['id']) {

						$quantite = (int) $data['quantite'] + (int) $job->getQuantiteExpedieJob() - $adresl->getQuantite();
					}
				} else {
					$quantite = (int) $data['quantite'];
				}
				$data_job = array(
					'JOB_ID' => $job->getIdjob(),
					'QuantiteExpedieJob' => $quantite
				);
				$jobr = $this->manageJob($data_job);
			}

			(isset($data['quantite'])) ? $adresl->setQuantite((int) $data['quantite']) : '';
			(isset($data['DATE_Prevu'])) ? $adresl->setDateprevue(new \DateTime($data['DATE_Prevu'])) : '';

			// var_dump($data ['DATE_expedition'] );
			(isset($data['DATE_expedition'])) ? $adresl->setDateexpedie(new \DateTime($data['DATE_expedition'])) : '';
			(isset($data['num_bon_liv'])) ? $adresl->setIdbl($data['num_bon_liv']) : '';
			// (isset ( $data ['blfournisseur'] )) ? $adresl->setBlfournisseur ( $data ['blfournisseur'] ) : '';
			(isset($data['Transporteur'])) ? $adresl->setTransporteur($data['Transporteur']) : '';

			(isset($data['Daterecu'])) ? $adresl->setDaterecu(new \DateTime($data['Daterecu'])) : '';
			(isset($data['Idcustomer'])) ? $adresl->setIdcustomer($data['Idcustomer']) : '';

			if ($data['id'] == 0 && !isset($data['Etatexpdie'])) {
				$data['Etatexpdie'] = "Non Éxpedié";
			}
			(isset($data['Etatexpdie'])) ? $adresl->setEtatexpdie($data['Etatexpdie']) : '';
			(isset($data['quantiteExpedie'])) ? $adresl->setQuantiteExpedie($data['quantiteExpedie']) : '';

			(isset($data['Idbl'])) ? $adresl->setIdbl($data['Idbl']) : '';
			$this->getEntityManager()->persist($adresl);
			$this->getEntityManager()->flush();
			$tools_id = $adresl;
			//$this->manageTaskEvent('AdminTools-manageCommandeHasAdresseLivraison', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['idcommande']);
		} catch (Exception $e) {
			error_log($e->getMessage());
			$tools_id = null;
		}

		return $tools_id;
	}

	public function isHoliday($date)
	{ // Détermine si un jour (format Y-m-d) est fériés
		$res = 0;
		// Formatage
		$timestampcurr = strtotime($date);
		$j = date('Y-m-d', $timestampcurr);

		// les jours fériés
		$config = $this->getController()->getServiceLocator()->get('config');
		$joursFeries = $config['joursFeries'];

		for ($i = 0; $i < count($joursFeries); $i++)
			if ($j == (substr($j, 0, 4) . $joursFeries[$i])) {
				$res = 1;
			}
		// Si c'est le lundi de paques
		if ($j == date("Y-m-d", strtotime("+1 day", easter_date(substr($j, 0, 4))))) {
			$res = 1;
		}
		// ascension
		if ($j == date("Y-m-d", strtotime("+39 day", easter_date(substr($j, 0, 4))))) {
			$res = 1;
		}
		return $res;
	}

	public function isWeekend($date)
	{
		$res = 0;
		$weekDay = date('w', strtotime($date));
		if ($weekDay == 0 || $weekDay == 6) {
			$res = 1;
		}
		return $res;
	}

	public function addWorkingDays($nbr, $datetraitement)
	{
		$i = 0;
		// var_dump("str ".strtotime ( $datetraitement ));
		$timestampcurr = strtotime($datetraitement);
		while ($i < $nbr) {

			$timestampcurr = strtotime('+1 day', $timestampcurr);

			if ((date('w', $timestampcurr) != 0) && (date('w', $timestampcurr) != 6) && ($this->isHoliday(date('Y-m-d', $timestampcurr)) == 0)) {

				$i++;
			}
		}
		// var_dump( date ( 'Y-m-d', $timestampcurr ));
		// return date ( 'Y-m-d', $timestampcurr );
		return date('Y-m-d H:i:s', $timestampcurr);
	}

	public function manageFileBat(array $data)
	{
		$bat = new Jobbat();
		if (isset($data['ID']) && $data['ID'] > 0)
			$bat = $this->getEntityManager()->find('Admin\Entity\Jobbat', $data['ID']);

		try {

			(isset($data['VERSIONBAT'])) ? $bat->setVersionbat($data['VERSIONBAT']) : '';
			(isset($data['IDJOB'])) ? $bat->setIdjob($data['IDJOB']) : '';
			(isset($data['IDMEDIA'])) ? $bat->setIdmedia($data['IDMEDIA']) : '';

			$this->getEntityManager()->persist($bat);
			$this->getEntityManager()->flush();
			$tools_id_file = $bat;
			//$this->manageTaskEvent('AdminTools-manageFileBat', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$data ['IDJOB']);
		} catch (Exception $e) {
			$tools_id_file = null;
		}

		return $tools_id_file;
	}

	public function manageComment(array $data)
	{
		$cmnt = new Comment();
		if (isset($data['ID']) && $data['ID'] > 0)
			$cmnt = $this->getEntityManager()->find('Admin\Entity\Comment', $data['ID']);
		// var_dump($data);
		try {

			(isset($data['COMMENT_DATE_CREATION'])) ? $cmnt->setDatecomment($data['COMMENT_DATE_CREATION']) : '';
			(isset($data['COMMENT_ID_USER'])) ? $cmnt->setUseriduser($data['COMMENT_ID_USER']) : '';
			(isset($data['COMMENT_CONTENT'])) ? $cmnt->setContentcomment($data['COMMENT_CONTENT']) : '';
			(isset($data['COMMENT_IDJOB'])) ? $cmnt->setIdjob($data['COMMENT_IDJOB']) : '';
			(isset($data['COMMENT_Frs'])) ? $cmnt->setIsfournisseur($data['COMMENT_Frs']) : '';
			(isset($data['COMMENT_CLient'])) ? $cmnt->setIsclientcmt($data['COMMENT_CLient']) : '';
			(isset($data['COMMENT_isready_admin'])) ? $cmnt->setIsreadyadmin($data['COMMENT_isready_admin']) : '';
			(isset($data['COMMENT_readyclient'])) ? $cmnt->setIsreadyclient($data['COMMENT_readyclient']) : '';
			(isset($data['COMMENT_readyfrs'])) ? $cmnt->setIsreadyfrs($data['COMMENT_readyfrs']) : '';

			$this->getEntityManager()->persist($cmnt);
			$this->getEntityManager()->flush();
			$tools = $cmnt;
			//$this->manageTaskEvent('AdminTools-manageComment', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,isset($data ['COMMENT_IDJOB'])?$data ['COMMENT_IDJOB']:0);
		} catch (Exception $e) {
			$tools = null;
		}

		return $tools;
	}

	public function manageJob(array $data)
	{
		$job = new Job();
		if (isset($data['JOB_ID']) && $data['JOB_ID'] > 0)
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $data['JOB_ID']);

		try {
			$dtNow = new \DateTime();
			// Générer le numéro automatiquement
			$JOBNUMBER = 0;
			$indice = 0;
			$type = "JOB";
			if ($data['JOB_ID'] == 0) {
				// $tab = $this->generateQuoteNumber ();
				$tab = $this->getIndexNumber($type);
				$indice = $tab['indice'];
				// $quoteNumber = $tab ['quoteNumber'];
				$JOBNUMBER = 'C' . $tab['number'];
				if (isset($data['JOBNUMBER']) && !empty($data['JOBNUMBER'])) {
					$JOBNUMBER = $data['JOBNUMBER'];
					$indice = 0;
				}
				(isset($JOBNUMBER)) ? $job->setJobnumber($JOBNUMBER) : '';
				if (isset($data['DATE_CREATE']) && isset($data['JOBNUMBERWTP']) && $data['JOBNUMBERWTP'] != null && $dtNow->format('Y-m') > $data['DATE_CREATE']->format('Y-m')) {
					$indice = 0;
				}
			}
			//Custum social protect
			isset($data['JOB_NUM_CSP']) ? $job->setNumcsp($data['JOB_NUM_CSP']) : '';
			isset($data['JOB_VERSION_CSP']) ? $job->setVersioncsp($data['JOB_VERSION_CSP']) : '';

			// WTP
			isset($data['numbercdewtp']) ? $job->setNumwtp($data['numbercdewtp']) : '';
			(isset($data['JOBNUMBERWTP']) && $data['JOBNUMBERWTP'] != null) ? $job->setJobnumber($data['JOBNUMBERWTP']) : '';
			// End WTP
			//changement de l etat du dossier seulement s il est different de terminer ou bien le nouveau etat est annulé
			if (
				isset($data['JOB_JOBSTATUSID']) && $data['JOB_JOBSTATUSID'] != null &&
				($data['JOB_ID'] == 0 || ($job != null && $job->getJobstatusid() != null && ($job->getJobstatusid()->getCode() != 'INVOICED' || $data['JOB_JOBSTATUSID']->getCode() == 'CANCELLED')))
			) {
				$job->setJobstatusid($data['JOB_JOBSTATUSID']);
			}

			(isset($data['JOB_STATEID'])) ? $job->setJobstatesid($data['JOB_STATEID']) : '';
			(isset($data['QuantiteExpedieJob'])) ? $job->setQuantiteExpedieJob($data['QuantiteExpedieJob']) : '';

			(isset($data['JOB_DAT_BAT'])) ? $job->setBatdate($data['JOB_DAT_BAT']) : '';

			// (isset ( $data ['JOBNUMBER'] ) && $data ['JOBNUMBER'] != null) ? $job->setJobnumber ( $data ['JOBNUMBER'] ) : '';
			(isset($data['DATE_CREATE'])) ? $job->setDate($data['DATE_CREATE']) : '';
			(isset($data['JOB_TITLE'])) ? $job->setTitle($data['JOB_TITLE']) : '';
			(isset($data['JOB_PRODUCT'])) ? $job->setProduct($data['JOB_PRODUCT']) : '';
			(isset($data['JOB_REF_PRODUCT'])) ? $job->setProductref($data['JOB_REF_PRODUCT']) : '';
			(isset($data['JOB_QUANTITY'])) ? $job->setQuantity($data['JOB_QUANTITY']) : '';
			(isset($data['JOB_BATSENDMAILDATE'])) ? $job->setBatsendmaildate($data['JOB_BATSENDMAILDATE']) : '';
			(isset($data['JOB_BATFIRSTREVIVALMAILDATE'])) ? $job->setBatfirstrevivalmaildate($data['JOB_BATFIRSTREVIVALMAILDATE']) : '';
			(isset($data['JOB_BATLASTREVIVALMAILDATE'])) ? $job->setBatlastrevivalmaildate($data['JOB_BATLASTREVIVALMAILDATE']) : '';
			(isset($data['JOB_SUCCESSSENDMAILBAT'])) ? $job->setSuccesssendmailbat($data['JOB_SUCCESSSENDMAILBAT']) : '';
			(isset($data['JOB_DEPARTUREDATE'])) ? $job->setDeparturedate($data['JOB_DEPARTUREDATE']) : ''; // expidition
			(isset($data['JOB_PRINTDATE'])) ? $job->setPrintdate($data['JOB_PRINTDATE']) : '';
			(isset($data['JOB_PRINTSTATE'])) ? $job->setPrintstate($data['JOB_PRINTSTATE']) : '';
			(isset($data['JOB_FINISHINGDATE'])) ? $job->setFinishingdate($data['JOB_FINISHINGDATE']) : '';
			(isset($data['JOB_FINISHINGSTATE'])) ? $job->setFinishingstate($data['JOB_FINISHINGSTATE']) : '';
			(isset($data['JOB_FABNAME'])) ? $job->setFabname($data['JOB_FABNAME']) : '';
			(isset($data['JOB_TOKEN'])) ? $job->setToken($data['JOB_TOKEN']) : '';

			(isset($data['JOB_CONTACTSID'])) ? $job->setContactsid($data['JOB_CONTACTSID']) : '';
			(isset($data['JOB_CUSTOMERID'])) ? $job->setCustomerid($data['JOB_CUSTOMERID']) : '';
			(isset($data['JOB_NBMODELS'])) ? $job->setNbmodels($data['JOB_NBMODELS']) : '';

			(isset($data['JOB_ESTIMATE_PRICE'])) ? $job->setEstimateprice($data['JOB_ESTIMATE_PRICE']) : '';
			(isset($data['JOB_PRICE'])) ? $job->setPrice($data['JOB_PRICE']) : '';

			(isset($data['JOB_PRICE_FOURNISSEUR'])) ? $job->setPricefournisseur($data['JOB_PRICE_FOURNISSEUR']) : '';
			(isset($data['JOB_PRICE_PAO'])) ? $job->setPricepao($data['JOB_PRICE_PAO']) : '';
			(isset($data['JOB_PRICE_COMMISSION'])) ? $job->setPricecommission($data['JOB_PRICE_COMMISSION']) : '';

			(isset($data['JOB_ESTIMATE_NUMBER'])) ? $job->setEstimatenumber($data['JOB_ESTIMATE_NUMBER']) : '';
			(isset($data['JOB_ESTIMATE_VARNUMBER'])) ? $job->setEstimatevariantnumber($data['JOB_ESTIMATE_VARNUMBER']) : '';

			(isset($data['ExpeditionPrevueDate'])) ? $job->setExpeditionprevuedate($data['ExpeditionPrevueDate']) : '';
			(isset($data['delaiImperative'])) ? $job->setDelaiImperative($data['delaiImperative']) : '';

			(isset($data['JOB_DELIVERYDATE'])) ? $job->setDeliverydate($data['JOB_DELIVERYDATE']) : '';
			(isset($data['JOB_DELIVERYNAME'])) ? $job->setDeliveryname($data['JOB_DELIVERYNAME']) : '';

			(isset($data['JOB_DATEETATCMD'])) ? $job->setDateEtatCmd($data['JOB_DATEETATCMD']) : '';
			(isset($data['JOB_PACKINGID'])) ? $job->setPackingid($data['JOB_PACKINGID']) : '';

			(isset($data['JOB_IDFKSUPPLIER'])) ? $job->setIdfksupplier($data['JOB_IDFKSUPPLIER']) : '';
			(isset($data['JOB_IDJOBSTATUSPRODUCTION'])) ? $job->setIdJobstatusproduction($data['JOB_IDJOBSTATUSPRODUCTION']) : '';
			(isset($data['JOB_IFKQUOTE'])) ? $job->setIfkquote($data['JOB_IFKQUOTE']) : '';

			(isset($data['JOB_IS_MYHDCMD'])) ? $job->setIsMyhdcommande($data['JOB_IS_MYHDCMD']) : '';

			(isset($data['JOB_DELAILIVRAISON_FR'])) ? $job->setDelailivraisonfr($data['JOB_DELAILIVRAISON_FR']) : '';

			(isset($data['PRODUCTID'])) ? $job->setProductid($data['PRODUCTID']) : '';
			(isset($data['WEBTOEASILY'])) ? $job->setWebtoeasily($data['WEBTOEASILY']) : '';

			(isset($data['printingNotes'])) ? $job->setPrintingnotes($data['printingNotes']) : '';
			(isset($data['finishingNotes'])) ? $job->setFinishingnotes($data['finishingNotes']) : '';
			(isset($data['finishingInformations'])) ? $job->setFinishinginformations($data['finishingInformations']) : '';
			(isset($data['txtEmballage'])) ? $job->setTxtemballage($data['txtEmballage']) : '';

			// $job = new Job ();
			(isset($data['COMMANDE_COMMENT'])) ? $job->setComment($data['COMMANDE_COMMENT']) : '';
			(isset($data['COMMANDE_CODE_IMPUTATION'])) ? $job->setCodeimputation($data['COMMANDE_CODE_IMPUTATION']) : '';
			(isset($data['COMMANDE_NUM_BDC_EXTERNE'])) ? $job->setNumbdcexterne($data['COMMANDE_NUM_BDC_EXTERNE']) : '';
			(isset($data['COMMANDE_PRIX_LIVRAISON'])) ? $job->setPrixlivraison($data['COMMANDE_PRIX_LIVRAISON']) : '';
			(isset($data['COMMANDE_LINK_SM'])) ? $job->setLinkvisualsm($data['COMMANDE_LINK_SM']) : '';
			(isset($data['COMMANDE_LINK_MD'])) ? $job->setLinkvisualmd($data['COMMANDE_LINK_MD']) : '';
			(isset($data['COMMANDE_LINK_LG'])) ? $job->setLinkvisuallg($data['COMMANDE_LINK_LG']) : '';
			(isset($data['COMMANDE_LINK_PDF'])) ? $job->setLinkvisualpdf($data['COMMANDE_LINK_PDF']) : '';
			(isset($data['COMMANDE_LINK_PDF_BAT'])) ? $job->setLinkpdfbat($data['COMMANDE_LINK_PDF_BAT']) : '';

			(isset($data['COMMERCIALNAME'])) ? $job->setCommercialname($data['COMMERCIALNAME']) : '';
			(isset($data['COMMERCIALCODE'])) ? $job->setCommercialcode($data['COMMERCIALCODE']) : '';

			(isset($data['JOB_IDFKUSER'])) ? $job->setIdfkuser($data['JOB_IDFKUSER']) : '';

			(isset($data['JOB_PRISEENCHARGE'])) ? $job->setPriseencharge($data['JOB_PRISEENCHARGE']) : '';
			(isset($data['JOB_PRISEENCHARGEFrs'])) ? $job->setPriseenchargefrs($data['JOB_PRISEENCHARGEFrs']) : '';
			(isset($data['JOB_PRISEENCHARGEdate'])) ? $job->setPriseenchargedate($data['JOB_PRISEENCHARGEdate']) : '';
			(isset($data['CURRENCY_ID'])) ? $job->setCurrencyId($data['CURRENCY_ID']) : '';
			(isset($data['project_manager_id'])) ? $job->setProjectManagerId($data['project_manager_id']) : '';
			(isset($data['totaltaxcsp'])) ? $job->setTotaltaxcsp($data['totaltaxcsp']) : '';



			$this->getEntityManager()->persist($job);
			$this->getEntityManager()->flush();
			//$this->manageTaskEvent('AdminTools-manageJob', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,$job->getIdjob());
			$tools = $job;

			// Réinit index des devis
			if ($tools != null && $indice > 0) {
				$success = $this->setIndexNumber($indice, $type);
			}
			if ($data['JOB_ID'] == 0) {
				/** MAJ du type client Suspect, prospect , ou client  **/
				$data['JOB_CUSTOMERID'] > 0 ? $this->MAJTypeCompte($data['JOB_CUSTOMERID']) : '';
			}
		} catch (Exception $e) {
			error_log(print_r($e->getMessage(), true));
			$tools = null;
		}

		return $tools;
	}

	// manage mail
	public function manageMailhisrorique(array $data)
	{
		$hmail = new HdHistoryMail();
		if (isset($data['ID']) && $data['ID'] > 0)
			$hmail = $this->getEntityManager()->find('Admin\Entity\HdHistoryMail', $data['ID']);

		try {
			// $sucess = $this->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, $attachement );
			(isset($data['from_mail'])) ? $hmail->setFromMail($data['from_mail']) : '';
			(isset($data['type_mail'])) ? $hmail->setTypeMail($data['type_mail']) : '';
			(isset($data['Content_mail'])) ? $hmail->setContent($data['Content_mail']) : '';
			(isset($data['IdJob'])) ? $hmail->setIdJob($data['IdJob']) : '';
			(isset($data['IdBat'])) ? $hmail->setIdBat($data['IdBat']) : '';
			(isset($data['IdDevis'])) ? $hmail->setIdDevis($data['IdDevis']) : '';
			(isset($data['IdFacture'])) ? $hmail->setIdFacture($data['IdFacture']) : '';
			(isset($data['Subject_mail'])) ? $hmail->setSubject($data['Subject_mail']) : '';
			(isset($data['SendDate'])) ? $hmail->setSendDate($data['SendDate']) : '';
			(isset($data['SendState'])) ? $hmail->setSendState($data['SendState']) : '';
			(isset($data['RecipientMail'])) ? $hmail->setRecipientMail($data['RecipientMail']) : '';

			(isset($data['BccMail'])) ? $hmail->setBccMail($data['BccMail']) : '';
			(isset($data['SendError'])) ? $hmail->setSendError($data['SendError']) : '';
			(isset($data['TemplateName'])) ? $hmail->setTemplateName($data['TemplateName']) : '';

			$this->getEntityManager()->persist($hmail);
			$this->getEntityManager()->flush();
			$tools = $hmail;
		} catch (Exception $e) {
			$tools = null;
		}

		return $tools;
	}

	public function getcontactfromadresse($adresse, $codepostal, $ville, $idclient)
	{
		$contact = null;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c')->Where('c.customerid = :idclient')->setParameter('idclient', $idclient);
		if ($adresse != null) {
			$qb->andWhere('c.adress = :adress')->setParameter('adress', $adresse);
			if ($codepostal != null || $ville != null) {
				$qb->andWhere('c.zipcode = :zipcode or c.city = :city')->setParameter('zipcode', $codepostal)->setParameter('city', $ville);
			}
			// if($ville!=null){
			// $qb->andWhere ( 'c.city = :city' )->setParameter ( 'city', $ville);
			// }
		}

		$contactes = $qb->getQuery()->getResult();

		if (count($contactes) > 0) {
			$contact = $contactes;
		}
		return $contact;
	}

	public function formastring($data)
	{
		return ($data != NULL) ? trim(strtolower($data), " \t\n\r\0\x0B") : '';
	}

	// manage adresse livraison
	public function manageAdresseLivraison(array $data)
	{
		$adresseL = new HdAdresseLivraison();
		if (isset($data['ID']) && $data['ID'] > 0)
			$adresseL = $this->getEntityManager()->find('Admin\Entity\HdAdresseLivraison', $data['ID']);

		try {
			// $sucess = $this->generalSendMail ( $mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, $attachement );

			(isset($data['Libelle'])) ? $adresseL->setLibelle($data['Libelle']) : '';
			(isset($data['Adresse1'])) ? $adresseL->setAdresse1($data['Adresse1']) : '';
			(isset($data['Adresse2'])) ? $adresseL->setAdresse2($data['Adresse2']) : '';
			(isset($data['Adresse3'])) ? $adresseL->setAdresse3($data['Adresse3']) : '';
			(isset($data['Adresse4'])) ? $adresseL->setAdresse4($data['Adresse4']) : '';
			(isset($data['CodePostal'])) ? $adresseL->setCodePostal($data['CodePostal']) : '';
			(isset($data['Ville'])) ? $adresseL->setVille($data['Ville']) : '';
			(isset($data['Pays'])) ? $adresseL->setPays($data['Pays']) : '';
			(isset($data['Fax'])) ? $adresseL->setFax($data['Fax']) : '';
			(isset($data['Email'])) ? $adresseL->setEmail($data['Email']) : '';
			(isset($data['IsAdresseFacture'])) ? $adresseL->setIsAdresseFacture($data['IsAdresseFacture']) : '';
			(isset($data['IsDefault'])) ? $adresseL->setIsDefault($data['IsDefault']) : '';
			(isset($data['IdCostomer'])) ? $adresseL->setIdCostomer($data['IdCostomer']) : '';

			(isset($data['Codeclient'])) ? $adresseL->setCodeclient($data['Codeclient']) : ''; //
			(isset($data['Nomclient'])) ? $adresseL->setNomclient($data['Nomclient']) : '';
			(isset($data['Nomcontact'])) ? $adresseL->setNomcontact($data['Nomcontact']) : '';
			(isset($data['Telephone'])) ? $adresseL->setTelephone($data['Telephone']) : '';
			(isset($data['Prenomcontact'])) ? $adresseL->setPrenomcontact($data['Prenomcontact']) : '';
			$this->getEntityManager()->persist($adresseL);
			$this->getEntityManager()->flush();
			//$this->manageTaskEvent('AdminTools-manageAdresseLivraison', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,0,isset($data ['IdCostomer'])?$data ['IdCostomer']:0);
			$tools = $adresseL;
		} catch (Exception $e) {
			$tools = null;
		}

		return $tools;
	}

	// jobevent
	public function manageJobevent(array $data)
	{
		$jobevent = new Jobevent();
		if (isset($data['JOB_ID']) && $data['JOB_ID'] > 0)
			$jobevent = $this->getEntityManager()->find('Admin\Entity\Jobevent', $data['JOB_ID']);

		try {

			(isset($data['IDJOB'])) ? $jobevent->setJobid($data['IDJOB']) : '';
			(isset($data['EVENT_DAT'])) ? $jobevent->setDatetime($data['EVENT_DAT']) : '';
			(isset($data['LABEL'])) ? $jobevent->setLabel($data['LABEL']) : '';

			$this->getEntityManager()->persist($jobevent);
			$this->getEntityManager()->flush();
			$tools = $jobevent;
		} catch (Exception $e) {
			$tools = null;
		}

		return $tools;
	}

	// jobevent
	public function managebathistorique(array $data)
	{
		$jobevent = new Jobevent();
		if (isset($data['JOB_ID']) && $data['JOB_ID'] > 0)
			$jobevent = $this->getEntityManager()->find('Admin\Entity\Jobevent', $data['JOB_ID']);

		try {

			(isset($data['IDJOB'])) ? $jobevent->setJobid($data['IDJOB']) : '';
			(isset($data['EVENT_DAT'])) ? $jobevent->setDatetime($data['EVENT_DAT']) : '';
			(isset($data['LABEL'])) ? $jobevent->setLabel($data['LABEL']) : '';

			$this->getEntityManager()->persist($jobevent);
			$this->getEntityManager()->flush();
			$tools = $jobevent;
		} catch (Exception $e) {
			$tools = null;
		}

		return $tools;
	}

	// ************************************************Supplier
	public function manageSupplier(array $data)
	{
		$s = new HdSupplier();
		if ($data['SUPPLIER_ID'] > 0)
			$s = $this->getEntityManager()->find('Admin\Entity\HdSupplier', $data['SUPPLIER_ID']);
		if ($data['SUPPLIER_ID'] == 0)
			$s = new HdSupplier();
		try {
			(isset($data['SUPPLIER_DATE_CREATION'])) ? $s->setCreationdate($data['SUPPLIER_DATE_CREATION']) : '';
			(isset($data['SUPPLIER_DATE_UPDATE'])) ? $s->setUpdatedate($data['SUPPLIER_DATE_UPDATE']) : '';
			(isset($data['SUPPLIER_ACTIF'])) ? $s->setIsactive($data['SUPPLIER_ACTIF']) : '';
			(isset($data['SUPPLIER_TYPE_SOCIETE'])) ? $s->setTypefrs($data['SUPPLIER_TYPE_SOCIETE']) : '';
			(isset($data['SUPPLIER_SOCIAL_RAISON'])) ? $s->setName($data['SUPPLIER_SOCIAL_RAISON']) : '';
			(isset($data['SUPPLIER_SIRET'])) ? $s->setSiret($data['SUPPLIER_SIRET']) : '';
			(isset($data['SUPPLIER_SIREN'])) ? $s->setSiren($data['SUPPLIER_SIREN']) : '';
			(isset($data['SUPPLIER_TVA'])) ? $s->setTva($data['SUPPLIER_TVA']) : '';
			(isset($data['SUPPLIER_WEBSITE'])) ? $s->setWebsiteadress($data['SUPPLIER_WEBSITE']) : '';
			(isset($data['SUPPLIER_CIVILITE'])) ? $s->setGendercontact($data['SUPPLIER_CIVILITE']) : '';
			(isset($data['SUPPLIER_FIRSTNAME'])) ? $s->setFirstnamecontact($data['SUPPLIER_FIRSTNAME']) : '';
			(isset($data['SUPPLIER_LASTNAME'])) ? $s->setLastnamecontact($data['SUPPLIER_LASTNAME']) : '';
			(isset($data['SUPPLIER_EMAIL'])) ? $s->setEmailcontact($data['SUPPLIER_EMAIL']) : '';
			(isset($data['SUPPLIER_TEL'])) ? $s->setTel($data['SUPPLIER_TEL']) : '';
			(isset($data['SUPPLIER_MOBILE'])) ? $s->setPortable($data['SUPPLIER_MOBILE']) : '';
			(isset($data['SUPPLIER_FAX'])) ? $s->setFax($data['SUPPLIER_FAX']) : '';
			(isset($data['SUPPLIER_ADRESS1'])) ? $s->setAdressone($data['SUPPLIER_ADRESS1']) : '';
			(isset($data['SUPPLIER_ADRESS2'])) ? $s->setAdresstwo($data['SUPPLIER_ADRESS2']) : '';
			(isset($data['SUPPLIER_ADRESS3'])) ? $s->setAdressthree($data['SUPPLIER_ADRESS3']) : '';
			(isset($data['SUPPLIER_CP'])) ? $s->setZipcode($data['SUPPLIER_CP']) : '';
			(isset($data['SUPPLIER_CITY'])) ? $s->setCity($data['SUPPLIER_CITY']) : '';
			(isset($data['SUPPLIER_COUNTRY'])) ? $s->setCountry($data['SUPPLIER_COUNTRY']) : '';
			(isset($data['SUPPLIER_ARCHIVED'])) ? $s->setArchived($data['SUPPLIER_ARCHIVED']) : '';
			(isset($data['SUPPLIER_ORDRE_SHOW'])) ? $s->setOrdre($data['SUPPLIER_ORDRE_SHOW']) : '';

			(isset($data['SUPPLIER_IS_SYNCH_CRM'])) ? $s->setIssynchronisedcrm($data['SUPPLIER_IS_SYNCH_CRM']) : '';
			(isset($data['SUPPLIER_IS_SYNCH_WTP'])) ? $s->setIssynchronisedwtp($data['SUPPLIER_IS_SYNCH_WTP']) : '';

			$this->getEntityManager()->persist($s);
			$this->getEntityManager()->flush();
			$tools_id_supplier = $s->getId();
			// Générer le code automatiquement
			if ($data['SUPPLIER_ID'] == 0 && $tools_id_supplier > 0) {
				$s = $this->getEntityManager()->find('Admin\Entity\HdSupplier', $tools_id_supplier);
				$code = $this->formatNombreChiffre(array(
					'ID' => $tools_id_supplier,
					'NOMBRE_CHIFFRE' => 5
				));
				(isset($code)) ? $s->setCode($code) : '';
				$this->getEntityManager()->persist($s);
				$this->getEntityManager()->flush();
			}
		} catch (Exception $e) {
			$tools_id_supplier = 0;
		}

		return $tools_id_supplier;
	}

	public function manageContactType(array $data)
	{
		$ct = $this->getEntityManager()->getRepository('Admin\Entity\Hdcontacthastype')->findBy([
			'idtype' => ($data['CONTACT_TYPE_ID']),
			'idcontact' => ($data['CONTACT_ID'])
		]);
		if (count($ct) > 0) {
			$c = $ct[0];
			$tools_id = $c->getId();
		} else {
			try {
				$c = new Hdcontacthastype();
				(isset($data['CONTACT_ID'])) ? $c->setIdcontact((int) $data['CONTACT_ID']) : '';
				(isset($data['CONTACT_TYPE_ID'])) ? $c->setIdtype((int) $data['CONTACT_TYPE_ID']) : '';

				$this->getEntityManager()->persist($c);
				$this->getEntityManager()->flush();
				$tools_id = $c->getId();
				//$this->manageTaskEvent('AdminTools-manageContactType', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,0,0,isset($data ['CONTACT_ID'])?$data ['CONTACT_ID']:0);
			} catch (Exception $e) {
				// var_dump($e->getMessage());
				$tools_id = 0;
			}
		}
		return $tools_id;
	}

	public function manageContact(array $data)
	{

		$c = new Contact();
		if ($data['CONTACT_ID'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\Contact', $data['CONTACT_ID']);
		if ($data['CONTACT_ID'] == 0)
			$c = new Contact();
		try {
			(isset($data['CONTACT_FKSUPPLIER_ID'])) ? $c->setIdfksupplier($data['CONTACT_FKSUPPLIER_ID']) : '';
			(isset($data['CONTACT_CIVILITE'])) ? $c->setGendercontact($data['CONTACT_CIVILITE']) : '';
			(isset($data['CONTACT_FIRSTNAME'])) ? $c->setFirstname($data['CONTACT_FIRSTNAME']) : '';
			(isset($data['CONTACT_LASTNAME'])) ? $c->setLastname($data['CONTACT_LASTNAME']) : '';
			(isset($data['CONTACT_FONCTION'])) ? $c->setFonction($data['CONTACT_FONCTION']) : '';
			(isset($data['CONTACT_TYPE'])) ? $c->setTypecontact($data['CONTACT_TYPE']) : '';
			(isset($data['CONTACT_TEL'])) ? $c->setPhone($data['CONTACT_TEL']) : '';
			(isset($data['CONTACT_FAX'])) ? $c->setFax($data['CONTACT_FAX']) : '';
			(isset($data['CONTACT_MOBILE'])) ? $c->setMobile($data['CONTACT_MOBILE']) : '';
			(isset($data['CONTACT_EMAIL'])) ? $c->setEmailcontact($data['CONTACT_EMAIL']) : '';

			(isset($data['CONTACT_LINKEDIN'])) ? $c->setLinkedin($data['CONTACT_LINKEDIN']) : '';

			(isset($data['CONTACT_ADRESSE'])) ? $c->setAdress($data['CONTACT_ADRESSE']) : '';
			(isset($data['CONTACT_ZIPCODE'])) ? $c->setZipcode($data['CONTACT_ZIPCODE']) : '';
			(isset($data['CONTACT_CITY'])) ? $c->setCity($data['CONTACT_CITY']) : '';
			(isset($data['CONTACT_COUNTRY'])) ? $c->setCountry($data['CONTACT_COUNTRY']) : '';

			(isset($data['CONTACT_IS_FIRST'])) ? $c->setIsfirst($data['CONTACT_IS_FIRST']) : '';
			(isset($data['CONTACT_IS_ACTIVE'])) ? $c->setIsActive($data['CONTACT_IS_ACTIVE']) : '';
			(isset($data['CONTACT_ID_CUSTOMER'])) ? $c->setCustomerid($data['CONTACT_ID_CUSTOMER']) : '';
			(isset($data['CONTACT_Islivraison'])) ? $c->setIslivraison($data['CONTACT_Islivraison']) : '';

			(isset($data['metiersmyhd'])) ? $c->setMetiersmyhd($data['metiersmyhd']) : '';

			$c->setStatuscontact(1);

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$tools_id_contact = $c->getIdcontact();
			//$this->manageTaskEvent('AdminTools-manageContact', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,0,isset($data ['CONTACT_ID_CUSTOMER'])?$data ['CONTACT_ID_CUSTOMER']:0,$c->getIdcontact ());
			//error_log ( $tools_id_contact );
		} catch (Exception $e) {
			//error_log ( $e->getMessage () );
			$tools_id_contact = 0;
		}

		return $tools_id_contact;
	}

	public function manageContactrdv(array $data)
	{

		$c = new Contact();
		if ($data['CONTACT_ID'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\Contact', $data['CONTACT_ID']);
		if ($data['CONTACT_ID'] == 0)
			$c = new Contact();
		try {
			(isset($data['namecustomer'])) ? $c->setFirstname($data['namecustomer']) : '';
			(isset($data['lastnamecustomer'])) ? $c->setLastname($data['lastnamecustomer']) : '';
			(isset($data['phone'])) ? $c->setPhone($data['phone']) : '';
			(isset($data['phone'])) ? $c->setMobile($data['phone']) : '';
			(isset($data['emailprincipal'])) ? $c->setEmailcontact($data['emailprincipal']) : '';

			(isset($data['customerid'])) ? $c->setCustomerid($data['customerid']) : '';

			$c->setStatuscontact(1);

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$tools_id_contact = $c->getIdcontact();
			//$this->manageTaskEvent('AdminTools-manageContact', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,0,isset($data ['CONTACT_ID_CUSTOMER'])?$data ['CONTACT_ID_CUSTOMER']:0,$c->getIdcontact ());
			//error_log ( $tools_id_contact );
		} catch (Exception $e) {
			//error_log ( $e->getMessage () );
			$tools_id_contact = 0;
		}

		return $tools_id_contact;
	}

	public function manageContactLivraison(array $data)
	{
		$c = new HdContactLivraison();
		$tools_id_contact = 0;
		// $c = $this->getEntityManager ()->find ( 'Admin\Entity\HdContactLivraison', $data ['ID'] );
		$cl = $this->getEntityManager()->getRepository('Admin\Entity\HdContactLivraison')->findBy([
			'idadresse' => ($data['ADRESSE']),
			'idcontact' => ($data['CONTACT'])
		]);
		if (count($cl) > 0) {
			$c = $cl[0];
			$tools_id_contact = $c->getId();
		} else {

			if ($data['ADRESSE'] > 0 && $data['CONTACT'] > 0) {
				$adresse = $this->getEntityManager()->find('Admin\Entity\HdAdresseLivraison', $data['ADRESSE']);
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $data['CONTACT']);

				try {
					(isset($adresse)) ? $c->setIdadresse($adresse) : '';
					(isset($contact)) ? $c->setIdcontact($contact) : '';

					$this->getEntityManager()->persist($c);
					$this->getEntityManager()->flush();
					$tools_id_contact = $c->getId();
					//$this->manageTaskEvent('AdminTools-manageContactLivraison', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,0,0,isset($data ['CONTACT'])?$data ['CONTACT']:0);

				} catch (Exception $e) {
					// var_dump($e->getMessage());
					$tools_id_contact = 0;
				}
			}
		}
		return $tools_id_contact;
	}

	public function manageFile(array $data)
	{
		$f = new HdFilesSupplier();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdFilesSupplier', $data['ID']);

		try {

			(isset($data['PATH_FILE'])) ? $f->setPath($data['PATH_FILE']) : '';
			(isset($data['UPLOAD_DATE'])) ? $f->setUploaddate($data['UPLOAD_DATE']) : '';
			(isset($data['NAME_FILE'])) ? $f->setNamefile($data['NAME_FILE']) : '';
			(isset($data['FILE_TYPE'])) ? $f->setTypefile($data['FILE_TYPE']) : '';
			(isset($data['FILE_DESC'])) ? $f->setDescription($data['FILE_DESC']) : '';
			(isset($data['ID_SUPPLIER'])) ? $f->setIdfksupplier($data['ID_SUPPLIER']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id_file = $f->getId();
		} catch (Exception $e) {
			$tools_id_file = 0;
		}

		return $tools_id_file;
	}

	public function manageProductSupplier(array $data)
	{
		$p = new HdProductSupplier();
		if (isset($data['ID']) && $data['ID'] > 0)
			$p = $this->getEntityManager()->find('Admin\Entity\HdProductSupplier', $data['ID']);

		try {

			$f = new RfqFamily();
			if (isset($data['idFamily']) && $data['idFamily'] > 0)
				$f = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $data['idFamily']);

			(isset($data['idFamily'])) ? $p->setIdfkfamilyproduct($f) : '';
			(isset($data['idSupplier'])) ? $p->setIdfksupplier($data['idSupplier']) : '';
			(isset($data['qteMin'])) ? $p->setQtemin($data['qteMin']) : '';
			(isset($data['qteMax'])) ? $p->setQtemax($data['qteMax']) : '';

			$this->getEntityManager()->persist($p);
			$this->getEntityManager()->flush();
			$tools_id = $p->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageUser(array $data)
	{
		$u = new User();
		if (isset($data['id']) && $data['id'] > 0)
			$u = $this->getEntityManager()->find('Admin\Entity\User', $data['id']);

		try {

			(isset($data['langIdlang'])) ? $u->setLangidlang($data['langIdlang']) : '';
			(isset($data['genderUser'])) ? $u->setGenderuser($data['genderUser']) : '';
			(isset($data['firstnameUser'])) ? $u->setFirstnameuser($data['firstnameUser']) : '';
			(isset($data['lastnameUser'])) ? $u->setLastnameuser($data['lastnameUser']) : '';
			(isset($data['emailUser'])) ? $u->setEmailuser($data['emailUser']) : '';
			(isset($data['dateRegisterUser'])) ? $u->setDateregisteruser($data['dateRegisterUser']) : '';
			(isset($data['ipUser'])) ? $u->setIpuser($data['ipUser']) : '';
			(isset($data['loginUser'])) ? $u->setLoginuser($data['loginUser']) : '';
			(isset($data['passwordUser'])) ? $u->setPassworduser($data['passwordUser']) : '';
			(isset($data['rankUser'])) ? $u->setRankuser($data['rankUser']) : '';
			(isset($data['isActiveUser'])) ? $u->setIsactiveuser($data['isActiveUser']) : '';
			(isset($data['profileid'])) ? $u->setProfileid($data['profileid']) : '';
			(isset($data['idCustomer'])) ? $u->setIdcustomer($data['idCustomer']) : '';
			(isset($data['idContactUser'])) ? $u->setIdcontactuser($data['idContactUser']) : '';
			(isset($data['idFkSupplier'])) ? $u->setIdfksupplier($data['idFkSupplier']) : '';
			(isset($data['idcontactsupplier'])) ? $u->setIdcontactsupplier($data['idcontactsupplier']) : '';

			(isset($data['representativecode'])) ? $u->setRepresentativecode($data['representativecode']) : '';

			(isset($data['tokenbat'])) ? $u->setTokenbat($data['tokenbat']) : '';

			(isset($data['userAvatarPath'])) ? $u->setUseravatarpath($data['userAvatarPath']) : '';

			$this->getEntityManager()->persist($u);
			$this->getEntityManager()->flush();
			$tools_id = $u;

			if ($tools_id != null) {
				$user = $tools_id;
				$user->setTokenbat(md5($user->getIduser()));
				$this->getEntityManager()->persist($user);
				$this->getEntityManager()->flush();
			}
		} catch (Exception $e) {
			$tools_id = null;
		}

		return $tools_id;
	}

	public function manageTypeSociete(array $data)
	{
		$f = new HdTypeFrs();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdTypeFrs', $data['ID']);

		try {

			(isset($data['CODE_TYPE'])) ? $f->setCode($data['CODE_TYPE']) : '';
			(isset($data['LABEL_TYPE'])) ? $f->setLabel($data['LABEL_TYPE']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id = $f->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageTypeFile(array $data)
	{
		$f = new HdTypeFiles();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdTypeFiles', $data['ID']);

		try {

			(isset($data['CODE_TYPE'])) ? $f->setCode($data['CODE_TYPE']) : '';
			(isset($data['LABEL_TYPE'])) ? $f->setLabel($data['LABEL_TYPE']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id = $f->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageAppNews(array $data)
	{


		$type = new HdAppNews();
		if (isset($data['id']) && $data['id'] > 0)
			$type = $this->getEntityManager()->find('Admin\Entity\HdAppNews', $data['id']);

		try {

			(isset($data['CODE_NEWS'])) ? $type->setCode($data['CODE_NEWS']) : '';
			(isset($data['TITRE_NEWS'])) ? $type->setTitre($data['TITRE_NEWS']) : '';

			(isset($data['TYPE_NEWS'])) ? $type->setType($data['TYPE_NEWS']) : '';
			(isset($data['SONORISATION_NEWS'])) ? $type->setSonorisation($data['SONORISATION_NEWS']) : '';
			(isset($data['DESCRIPTION_NEWS'])) ? $type->setDescription($data['DESCRIPTION_NEWS']) : '';

			(isset($data['IMAGES_NEWS'])) ? $type->setImages($data['IMAGES_NEWS']) : '';

			(isset($data['VIDEO_NEWS'])) ? $type->setVideo($data['VIDEO_NEWS']) : '';
			(isset($data['FILES_NEWS'])) ? $type->setFiles($data['FILES_NEWS']) : '';

			(isset($data['etat'])) ? $type->setEtat($data['etat']) : 0;
			(isset($data['isactifmyhd'])) ? $type->setIsactifmyhd($data['isactifmyhd']) : 0;

			(isset($data['IsActifClients'])) ? $type->setIsActifClients($data['IsActifClients']) : 0;
			(isset($data['IsActifFournisseurs'])) ? $type->setIsActifFournisseurs($data['IsActifFournisseurs']) : 0;
			(isset($data['IsActifAutres'])) ? $type->setIsActifAutres($data['IsActifAutres']) : 0;

			$this->getEntityManager()->persist($type);
			$this->getEntityManager()->flush();
			$tools_id = $type->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}


	public function getIdsProductsSupplier($idSupplier)
	{
		// LES PRODUITS ASSOCIERS AU FOURNISSUER
		$ids = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('p')->from('Admin\Entity\HdProductSupplier', 'p')->where('p.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier);
		$rs = $qb->getQuery()->getResult();

		if (count($rs) > 0) {
			foreach ($rs as $p) {
				$ids[] = $p->getIdfkfamilyproduct()->getIdfamily();
			}
		}

		return $ids;
	}

	/**
	 * Export Excel
	 *
	 * @param array $headerXls        	
	 * @param array $bodyXls        	
	 */
	public function getExportXls(array $headerXls, array $bodyXls)
	{
		$addRowCreate = function (\PHPExcel_Worksheet $sheet, $col = 'A', $row = NULL) {
			return function (array $data) use ($sheet, $col, &$row) {
				if ($row === NULL) {
					$row = $sheet->getHighestRow() + 1;
				}
				$sheet->fromArray(array(
					$data
				), NULL, "$col$row");
				$row++;
			};
		};
		$doc = new \PHPExcel();
		$doc->getProperties()->setCreator("HAVET DIGITAL")->setLastModifiedBy("HAVET DIGITAL")->setTitle("HAVET DIGITAL");

		$alphabet = range('A', 'Z');
		$Z = 'Z';
		if (count($headerXls) < count($alphabet))
			$Z = $alphabet[count($headerXls) - 1];
		foreach (range('A', $Z) as $columnID) {
			$doc->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
		}

		$doc->getActiveSheet()->getRowDimension('1')->setRowHeight(30);
		$doc->getActiveSheet()->getStyle('A1:' . $Z . '1')->getFont()->setBold(true);
		$doc->getActiveSheet()->getStyle('A1:' . $Z . '1')->getFill()->setFillType(\PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('FDC300');

		$sheet = $doc->setActiveSheetIndex(0);
		$sheet->fromArray($headerXls);
		$addRow = $addRowCreate($sheet);

		foreach ($bodyXls as $body) {
			$addRow($body);
		}

		$config = $this->getController()->getServiceLocator()->get('config');
		$newPath = $config['module_config']['excel_location'];
		if (!file_exists($newPath)) {
			if (!mkdir($newPath, 0777, true)) {
				error_log('Echec lors de la création des répertoires qui contient les fichiers temp...');
				var_dump('erreur de creation du repertoire');
			}
		}
		$objWriter = new \PHPExcel_Writer_Excel5($doc);
		ob_start();

		$nameXls = 'Export.xls';
		if (count($headerXls) == 10) {
			$nameXls = 'Export_Contacts.xls';
		}

		$objWriter->save($newPath . '/' . $nameXls);
		$xlsData = ob_get_contents();
		ob_end_clean();
		$newPath = explode('public/', $newPath);
		$response = array(
			'op' => 'ok',
			'file' => $newPath[1] . '/' . $nameXls
		);

		die(json_encode($response));
	}

	/**
	 * return array from xls
	 *
	 * @param string $path        	
	 */
	public function getXlsData($path, $headerRow = 1, $allWorkSheet = false, $isCSV = false)
	{
		$globalArray = null;
		$titres = null;
		if ($isCSV) {
			$objReader = \PHPExcel_IOFactory::createReader('CSV');
			$objPHPExcel = $objReader->load($path);
			$worksheet = $objPHPExcel->getActiveSheet();
			foreach ($worksheet->getRowIterator() as $kRow => $row) {
				//		echo 'Row number: ' . $row->getRowIndex() . "\r\n";
				$rowArray = null;
				$cellIterator = $row->getCellIterator();
				$cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set
				foreach ($cellIterator as $kCell => $cell) {
					if (!is_null($cell)) {
						//		echo 'Cell: ' . $cell->getCoordinate() . ' - ' . $cell->getValue() . "\r\n";
						//		$cell = $worksheet->getCellByColumnAndRow ( $col, $row );
						$val = $cell->getValue();

						if ($kRow == $headerRow) {
							$titres[$kCell] = (string) $val;
						} else if ($titres != null) {
							$rowArray[$titres[$kCell]] = (string) $val;
						}
					}
				}
				if ($rowArray != null)
					$globalArray[] = $rowArray;
			}
			return $globalArray;
		}
		\PHPExcel_Settings::setZipClass(\PHPExcel_Settings::PCLZIP);
		$doc = new \PHPExcel();
		$objPHPExcel = \PHPExcel_IOFactory::load($path);
		$allSheets = null;
		$flag = true;
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
			$worksheetTitle = $worksheet->getTitle();
			$globalArray = null;
			$titres = null;
			$headCol = 0;
			$firstDateRow = 0;
			$dateDebut = array();
			$dateFin = array();
			if ($flag) {
				$highestRow = 0;
				$highestColumn = 'A';
				$flag = false;
			}
			$curRow = $worksheet->getHighestRow();
			$curColumn = $worksheet->getHighestColumn('');
			$curColumnIndex = \PHPExcel_Cell::columnIndexFromString($curColumn);
			$highestRow = ($highestRow < $curRow) ? $curRow : $highestRow;
			$highestColumn = ($highestColumn <= $curColumn) ? $curColumn : $highestColumn;
			$highestColumnIndex = \PHPExcel_Cell::columnIndexFromString($highestColumn);
			for ($row = 0; $row <= $curRow; $row++) {
				$rowArray = null;
				for ($col = 0; $col < $curColumnIndex; $col++) {

					$cell = $worksheet->getCellByColumnAndRow($col, $row);
					$val = $cell->getCalculatedValue();

					if ($row == $headerRow) {
						$titres[$col] = (string) $val;
						if ($titres[$col] === "") {
							$curColumnIndex = $col;
						}
					} else if ($titres != null) {
						$rowArray[$titres[$col]] = (string) $val;
					}
				}

				if ($rowArray != null)
					$globalArray[] = $rowArray;
			}
			if (!$allWorkSheet) {
				unlink($path);
				return $globalArray;
			} else {
				$allSheets[] = $globalArray;
			}
		}
		unlink($path);
		return $allSheets;
	}

	public function getTrackingCode($type)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		if ($type == 'Email') {
			$ids = $qb->select('MAX(m.id) as last')->from('Admin\Entity\HdMarkCustomer', 'm')->getQuery()->getResult();
			$id = $ids[0]['last'] + 1;
		} else {
			$ids = $qb->select('MAX(m.id) as last')->from('Admin\Entity\HdMarkLink', 'm')->getQuery()->getResult();
			$id = $ids[0]['last'] + 1;
		}
		return substr($type, 0, 1) . base64_encode($type . $id);
	}

	public function insert3CXData($data)
	{
		foreach ($data as $d) {
			//		var_dump($d);exit;
			$call = new HdPhoneNumber();
			if ($d["Durée d'appel"] != null) {
				$date = \DateTime::createFromFormat('d/m/Y H:i:s', $d["Durée d'appel"]);
				$duration = \DateTime::createFromFormat('H:i:s', $d["Conversation"]);
				//		var_dump($duration);exit;
				$agent = preg_replace("/[^0-9]/", '', $d["Appelant"]);
				$agentname = preg_replace("/[^a-zA-Z ]/", '', $d["Appelant"]);
				$callNumber = $d["Destination"];
				$callType = 'Sortant';
				//		var_dump($agentname);exit;
				$rep = $this->getEntityManager()->getRepository('Admin\Entity\Representative')->findBy(['tcxcode' => $agent]);
				if ($rep == null) {
					$callNumber = $d["Appelant"];
					$callType = 'Entrant';
					$agent = preg_replace("/[^0-9]/", '', $d["Destination"]);
					$agentname = preg_replace("/[^a-zA-Z ]/", '', $d["Destination"]);
					//		var_dump($agentname);exit;
					$rep = $this->getEntityManager()->getRepository('Admin\Entity\Representative')->findBy(['tcxcode' => $agent]);
				}
				if (!$duration) {
					$callType = 'Manqué';
					$duration = null;
				}
				if ($rep != null) {
					$agent = $rep[0]->getRepresentativecode();
				}
				$qb = $this->getEntityManager()->createQueryBuilder();
				$calls = $qb->select('p')->from('Admin\Entity\HdPhoneNumber', 'p')->where('p.number IN (:number)')->setParameter('number', [$d["Destination"], $d["Appelant"]])
					->andWhere('p.datetime = :dtime')->setParameter('dtime', $date) //->format('Y-m-d H:i:s')
					->getQuery()->getResult();
				if ($calls != null) {
					$call = $calls[0];
				} //else{var_dump($agent);exit;}

				$call->setNumber($callNumber);
				$call->setCalltype($callType);
				$call->setDatetime($date);
				$call->setDuration($duration);
				$call->setIsexcelexport(1);
				$call->setAgent($agent);
				$call->setAgentname($agentname);
				$this->getEntityManager()->persist($call);
				$this->getEntityManager()->flush();
			}

			//	var_dump('dd',$date,$n);exit;
		}
	}

	public function checkUser($loginuser)
	{
		$iduser = 0;
		if (isset($loginuser) && !empty($loginuser)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.loginuser = :loginuser')->setParameter('loginuser', $loginuser);
			$query = $qb->getQuery();
			$results = $query->getResult();
			if (count($results) > 0) {
				$user = $results[0];
				$iduser = $user->getIduser();
			}
		}
		return $iduser;
	}

	public function generatedLoginUser($supplierCode, $name)
	{
		$loginuser = substr($name, 0, 1) . '_' . $supplierCode;
		$namex = 0;
		$namey = 1;
		$max = 16;
		do {
			++$namey;
			if (empty($name)) {
				$loginuser = $supplierCode;
			} else {
				if (strlen($name) < $max) {
					$namex = 0;
					$namey = 1;
					// $loginuser = substr ( $name, $namex, $namey ) . '_' . $supplierCode;
					$loginuser = mb_substr($name, $namex, $namey, "utf-8") . '_' . $supplierCode;
				}

				// $loginuser = substr ( $name, $namex, $namey ) . '_' . $supplierCode;
				$loginuser = mb_substr($name, $namex, $namey, "utf-8") . '_' . $supplierCode;
			}

			$iduser = $this->checkUser($loginuser);
			if (($namey == $max))
				break;
		} while ($iduser > 0);
		return $loginuser;
	}

	public function generatedLoginClientUser($thirdpartycode, $firstname, $lastname)
	{
		// error_log('CLIENT '.$thirdpartycode.' '.$firstname.' '.$lastname);
		// $loginuser = $thirdpartycode . '_' . substr ( $firstname, 0, 1 ) . '' . substr ( $lastname, 0, 1 );
		$loginuser = $thirdpartycode . '_' . mb_substr($firstname, 0, 1, "utf-8") . '' . mb_substr($lastname, 0, 1, "utf-8");

		$firstnamex = 0;
		$firstnamey = 1;
		$lastnamex = 0;
		$lastnamey = 1;
		$max = 4;
		do {
			++$firstnamey;
			++$lastnamey;
			if (empty($firstname)) {
				// $loginuser = $thirdpartycode . '_' . substr ( $lastname, $lastnamex, $lastnamey );
				$loginuser = $thirdpartycode . '_' . mb_substr($lastname, $lastnamex, $lastnamey, "utf-8");
			} else {
				if (strlen($firstname) < $max) {
					$firstnamex = 0;
					$firstnamey = 1;
					// $loginuser = $thirdpartycode . '_' . substr ( $firstname, $firstnamex, $firstnamey ) . '' . substr ( $lastname, $lastnamex, $lastnamey );
					$loginuser = $thirdpartycode . '_' . mb_substr($firstname, $firstnamex, $firstnamey, "utf-8") . '' . mb_substr($lastname, $lastnamex, $lastnamey, "utf-8");
				}

				// $loginuser = $thirdpartycode . '_' . substr ( $firstname, $firstnamex, $firstnamey ) . '' . substr ( $lastname, $lastnamex, $lastnamey );
				$loginuser = $thirdpartycode . '_' . mb_substr($firstname, $firstnamex, $firstnamey, "utf-8") . '' . mb_substr($lastname, $lastnamex, $lastnamey, "utf-8");
			}

			$iduser = $this->checkUser($loginuser);
			if (($firstnamey == $max) && ($lastnamey == $max))
				break;
		} while ($iduser > 0);

		return $loginuser;
	}

	public function checkUserSupplier($idSupplier)
	{
		$iduser = 0;
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier);
			$query = $qb->getQuery();
			$results = $query->getResult();
			if (count($results) > 0) {
				$user = $results[0];
				$iduser = $user->getIduser();
			}
		}
		return $iduser;
	}

	public function checkUserSupplierByEmailOrIdContact($idSupplier, $mail, $idContact)
	{
		$iduser = 0;
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();

			$qb->select(array(
				'u.iduser'
			))->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('u.idcontactsupplier = :idcontactsupplier OR u.emailuser LIKE :emailuser')->setParameter('idcontactsupplier', $idContact)->setParameter('emailuser', $mail);

			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$iduser = $results[0]['iduser'];
			}
		}
		return $iduser;
	}

	public function generateToken($length)
	{
		if (function_exists('openssl_random_pseudo_bytes')) {
			$token = base64_encode(openssl_random_pseudo_bytes($length, $strong));
			if ($strong == TRUE)
				return strtr(substr($token, 0, $length), '+/=', '-_,'); // base64 is about 33% longer, so we need to truncate the result
		}

		// fallback to mt_rand if php < 5.3 or no openssl available
		$characters = '0123456789';
		$characters .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz/+';
		$charactersLength = strlen($characters) - 1;
		$token = '';

		// select some random characters
		for ($i = 0; $i < $length; $i++) {
			$token .= $characters[mt_rand(0, $charactersLength)];
		}

		return $token;
	}

	/**
	 * METHODE DEVIS
	 *
	 * @param array $data        	
	 */
	public function manageQuote(array $data)
	{
		$q = new HdQuote();
		if ($data['ID'] > 0)
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $data['ID']);

		try {

			$IS_VARIANTE = (isset($data["IS_VARIANTE"])) ? $data["IS_VARIANTE"] : 0;

			(isset($data['DEVIS_DATE_CREATION'])) ? $q->setDatecreationquote($data['DEVIS_DATE_CREATION']) : '';
			(isset($data['DEVIS_DATE_UPDATE'])) ? $q->setDateupdatequote($data['DEVIS_DATE_UPDATE']) : '';

			// Générer le numéro automatiquement//
			$quoteNumber = 0;
			$indice = 0;
			$type = "DEVIS";
			if ($data['ID'] == 0 && $IS_VARIANTE != 1) {
				// $tab = $this->generateQuoteNumber ();
				$tab = $this->getIndexNumber($type);
				$indice = $tab['indice'];
				// $quoteNumber = $tab ['quoteNumber'];
				$quoteNumber = $tab['number'];
				(isset($quoteNumber)) ? $q->setQuotenumber($quoteNumber) : '';
			}

			if ($IS_VARIANTE == 1) {
				(isset($data['DEVIS_QUOTENUMBER'])) ? $q->setQuotenumber($data['DEVIS_QUOTENUMBER']) : '';
				(isset($data['DEVIS_VARNUMBER'])) ? $q->setVarnumber($data['DEVIS_VARNUMBER']) : '';
			}

			(isset($data['DEVIS_CLIENT'])) ? $q->setIdfkclient($data['DEVIS_CLIENT']) : '';
			(isset($data['DEVIS_CONTACT'])) ? $q->setIdfkcontact($data['DEVIS_CONTACT']) : '';
			(isset($data['DEVIS_PAS_ENVOI_AUTO'])) ? $q->setOptionpasenvoiauto($data['DEVIS_PAS_ENVOI_AUTO']) : '';
			(isset($data['DEVIS_CONTACT_AUTRE'])) ? $q->setAutrecontact($data['DEVIS_CONTACT_AUTRE']) : '';
			(isset($data['DEVIS_TYPE_PRODUIT'])) ? $q->setIdfkfamilyproduct($data['DEVIS_TYPE_PRODUIT']) : '';
			(isset($data['DEVIS_ID_PRODUIT_QUOTE'])) ? $q->setIdproductquote($data['DEVIS_ID_PRODUIT_QUOTE']) : '';
			(isset($data['DEVIS_TITRE'])) ? $q->setQuotetitle($data['DEVIS_TITRE']) : '';

			(isset($data['DEVIS_SELECT_QUANTITIES'])) ? $q->setQuantityselect($data['DEVIS_SELECT_QUANTITIES']) : '';
			(isset($data['DEVIS_QUANTITE'])) ? $q->setQuantity($data['DEVIS_QUANTITE']) : '';

			(isset($data['DEVIS_VAR_QUANTITIES'])) ? $q->setVarquantities($data['DEVIS_VAR_QUANTITIES']) : '';

			(isset($data['DEVIS_DELAI'])) ? $q->setDelai($data['DEVIS_DELAI']) : '';

			(isset($data['DEVIS_CONTACT_EMAIL'])) ? $q->setEmailcontact($data['DEVIS_CONTACT_EMAIL']) : '';
			(isset($data['DEVIS_CONTACT_TEL'])) ? $q->setTelcontact($data['DEVIS_CONTACT_TEL']) : '';
			(isset($data['DEVIS_CONTACT_MOBILE'])) ? $q->setMobilecontact($data['DEVIS_CONTACT_MOBILE']) : '';

			// (isset ( $data ['DEVIS_SELECT_NB_MODELES'] )) ? $q->setTxtnbmodel( $data ['DEVIS_SELECT_NB_MODELES'] ) : '';

			if (isset($data['DEVIS_SELECT_NB_MODELES'])) {
				$q->setTxtnbmodel($data['DEVIS_SELECT_NB_MODELES']);
			} else {
				$q->setTxtnbmodel(null);
			}

			if (isset($data['DEVIS_AUTRE_NB_MODELES'])) {
				$q->setTxtautrenbmodel($data['DEVIS_AUTRE_NB_MODELES']);
			} else {
				$q->setTxtautrenbmodel(null);
			}

			(isset($data['DEVIS_DESCRIPTION'])) ? $q->setTxtdescription($data['DEVIS_DESCRIPTION']) : '';
			(isset($data['DEVIS_PAO_OPTION'])) ? $q->setTxtoptionpao($data['DEVIS_PAO_OPTION']) : '';
			(isset($data['DEVIS_TXT_PREPRESS_PAO'])) ? $q->setTxtprepresspao($data['DEVIS_TXT_PREPRESS_PAO']) : '';
			(isset($data['DEVIS_TXT_EMBALLAGE'])) ? $q->setTxtemballage($data['DEVIS_TXT_EMBALLAGE']) : '';
			(isset($data['DEVIS_TXT_EXPEDITION'])) ? $q->setTxtexpedition($data['DEVIS_TXT_EXPEDITION']) : '';

			(isset($data['DEVIS_SELECT_TXT_ASSEMBLAGE'])) ? $q->setTxtassemblageselect($data['DEVIS_SELECT_TXT_ASSEMBLAGE']) : '';
			(isset($data['DEVIS_TXT_ASSEMBLAGE'])) ? $q->setTxtassemblage($data['DEVIS_TXT_ASSEMBLAGE']) : '';

			(isset($data['DEVIS_TXT_REM_GENERAL'])) ? $q->setTxtremgeneral($data['DEVIS_TXT_REM_GENERAL']) : '';

			(isset($data['DEVIS_SELECT_TXT_FININITION_GLOBAL'])) ? $q->setTxtfinitiongenralselect($data['DEVIS_SELECT_TXT_FININITION_GLOBAL']) : '';
			(isset($data['DEVIS_TXT_FACONNAGE_FIN_GENERAL'])) ? $q->setTxtfaconnagefingenral($data['DEVIS_TXT_FACONNAGE_FIN_GENERAL']) : '';

			(isset($data['DEVIS_PRIX_PROPOSE'])) ? $q->setPrixpropose($data['DEVIS_PRIX_PROPOSE']) : '';

			(isset($data['DEVIS_PRIX_PAO'])) ? $q->setPrixpao($data['DEVIS_PRIX_PAO']) : '';

			(isset($data['DEVIS_PRIX_FOURNISSEUR'])) ? $q->setPrixfournisseur($data['DEVIS_PRIX_FOURNISSEUR']) : '';
			(isset($data['DEVIS_PRIX_VALIDE'])) ? $q->setPrixvalide($data['DEVIS_PRIX_VALIDE']) : '';
			(isset($data['DEVIS_STATUS'])) ? $q->setQuotestatus($data['DEVIS_STATUS']) : '';

			(isset($data['DEVIS_FOURNISSEUR'])) ? $q->setIdfksupplier($data['DEVIS_FOURNISSEUR']) : '';
			// (isset ( $data ['DEVIS_RFQ_RETENU'] )) ? $q->setIdrfqretenu ( $data ['DEVIS_RFQ_RETENU'] ) : '';
			(isset($data['DEVIS_PROJECT_MANAGER_ID'])) ? $q->setProjectManagerId($data['DEVIS_PROJECT_MANAGER_ID']) : '';

			if (isset($data['DEVIS_RFQ_RETENU'])) {
				if ($data['DEVIS_RFQ_RETENU'] == 0) {
					$q->setIdrfqretenu(null);
				} else {
					$q->setIdrfqretenu($data['DEVIS_RFQ_RETENU']);
				}
			}

			(isset($data['DEVIS_DATE_EXPIRATION'])) ? $q->setDateexpiration($data['DEVIS_DATE_EXPIRATION']) : '';
			(isset($data['DEVIS_CONDITIONS_PAIEMENT'])) ? $q->setConditionpaiment($data['DEVIS_CONDITIONS_PAIEMENT']) : '';

			// Facturation
			(isset($data['DEVIS_TXT_ADRESSE_FACTURATION_1'])) ? $q->setAdressfacturationone($data['DEVIS_TXT_ADRESSE_FACTURATION_1']) : '';
			(isset($data['DEVIS_TXT_ADRESSE_FACTURATION_2'])) ? $q->setAdressfacturationtwo($data['DEVIS_TXT_ADRESSE_FACTURATION_2']) : '';
			(isset($data['DEVIS_CP_FACTURATION'])) ? $q->setZipcodefacturation($data['DEVIS_CP_FACTURATION']) : '';
			(isset($data['DEVIS_CITY_FACTURATION'])) ? $q->setCityfacturation($data['DEVIS_CITY_FACTURATION']) : '';
			(isset($data['DEVIS_TXT_PRECISIONS'])) ? $q->setTxtprecisionfacturation($data['DEVIS_TXT_PRECISIONS']) : '';

			(isset($data['DEVIS_CUSTOMER_MARGIN_CODE'])) ? $q->setCommercialname($data['DEVIS_CUSTOMER_MARGIN_CODE']) : '';

			(isset($data['DEVIS_COMMERCIAL_CODE'])) ? $q->setCommercialcode($data['DEVIS_COMMERCIAL_CODE']) : '';

			(isset($data['DEVIS_TXT_CODE_REFUS'])) ? $q->setTxtcoderefus($data['DEVIS_TXT_CODE_REFUS']) : '';
			(isset($data['DEVIS_TXT_COMMENT_ACTIONS'])) ? $q->setTxtcmtactionsrefusoracceptation($data['DEVIS_TXT_COMMENT_ACTIONS']) : '';

			(isset($data['DEVIS_IS_INJECTED_CRM'])) ? $q->setIsinjectedincrm($data['DEVIS_IS_INJECTED_CRM']) : '';

			(isset($data['DEVIS_USER'])) ? $q->setIdfkuser($data['DEVIS_USER']) : '';

			(isset($data['DEVIS_SELECT_TYPE_TRANSPORT'])) ? $q->setTxttransportselect($data['DEVIS_SELECT_TYPE_TRANSPORT']) : '';

			(isset($data['DEVIS_TYPE_EMBALLAGE'])) ? $q->setTypeemballage($data['DEVIS_TYPE_EMBALLAGE']) : '';
			(isset($data['DEVIS_QTE_GLOBAL_EMBALLAGE'])) ? $q->setQteglobalemballage($data['DEVIS_QTE_GLOBAL_EMBALLAGE']) : '';

			(isset($data['DEVIS_URGENT'])) ? $q->setIsurgent($data['DEVIS_URGENT']) : '';
			(isset($data['DEVIS_CURRENCY_ID'])) ? $q->setCurrencyId($data['DEVIS_CURRENCY_ID']) : '';

			$this->getEntityManager()->persist($q);
			$this->getEntityManager()->flush();
			$tools_id = $q->getId();
			//$this->manageTaskEvent('AdminTools-manageQuote', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),$q->getId ());

			// Réinit index des devis
			if ($tools_id > 0 && $indice > 0) {
				$success = $this->setIndexNumber($indice, $type);
				$this->createAutoTask($this::TACHE_RELANCE, 'Devis en attente', $tools_id);
			}
			if ($data['ID'] == 0) {
				/** MAJ du type client Suspect, prospect , ou client  **/
				$data['DEVIS_CLIENT'] > 0 ? $this->MAJTypeCompte($data['DEVIS_CLIENT']) : '';
			}
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageQuoteElements(array $data)
	{
		$eq = new HdElementsQuote();
		if ($data['ID'] > 0)
			$eq = $this->getEntityManager()->find('Admin\Entity\HdElementsQuote', $data['ID']);

		try {
			(isset($data['ELEMENT_TITRE'])) ? $eq->setElementtitle($data['ELEMENT_TITRE']) : '';
			(isset($data['ELEMENT_FORMAT_SELECT'])) ? $eq->setTxtformatselect($data['ELEMENT_FORMAT_SELECT']) : '';
			(isset($data['ELEMENT_FORMAT'])) ? $eq->setTxtformat($data['ELEMENT_FORMAT']) : '';
			(isset($data['ELEMENT_IMPRESSION_SELECT'])) ? $eq->setTxtprintselect($data['ELEMENT_IMPRESSION_SELECT']) : '';
			(isset($data['ELEMENT_IMPRESSION'])) ? $eq->setTxtprint($data['ELEMENT_IMPRESSION']) : '';
			(isset($data['ELEMENT_SUPPORT'])) ? $eq->setTxtsupport($data['ELEMENT_SUPPORT']) : '';
			(isset($data['ELEMENT_GRAMMAGE'])) ? $eq->setTxtgrammage($data['ELEMENT_GRAMMAGE']) : '';
			(isset($data['ELEMENT_AUTRE_SUPPORT'])) ? $eq->setTxtautresupport($data['ELEMENT_AUTRE_SUPPORT']) : '';
			(isset($data['ELEMENT_FACONNAGE_SELECT'])) ? $eq->setTxtfaconnageselect($data['ELEMENT_FACONNAGE_SELECT']) : '';
			(isset($data['ELEMENT_FACONNAGE'])) ? $eq->setTxtfaconnage($data['ELEMENT_FACONNAGE']) : '';
			(isset($data['ELEMENT_FINITION_SELECT'])) ? $eq->setTxtfinitionselect($data['ELEMENT_FINITION_SELECT']) : '';
			(isset($data['ELEMENT_FINITION'])) ? $eq->setTxtfinition($data['ELEMENT_FINITION']) : '';
			// (isset ( $data ['ELEMENT_DESC_SELECT'] )) ? $eq->setTxtelementdescriptionselect( $data ['ELEMENT_DESC_SELECT'] ) : '';

			if (isset($data['ELEMENT_DESC_SELECT'])) {
				$eq->setTxtelementdescriptionselect($data['ELEMENT_DESC_SELECT']);
			} else {
				$eq->setTxtelementdescriptionselect(null);
			}

			(isset($data['ELEMENT_DESC'])) ? $eq->setTxtelementdescription($data['ELEMENT_DESC']) : '';
			(isset($data['ELEMENT_ID_CONFIGURED_ELEMENT'])) ? $eq->setIdconfiguredelement($data['ELEMENT_ID_CONFIGURED_ELEMENT']) : '';
			// ELEMENT_NB_PLI
			(isset($data['ELEMENT_NB_PLI'])) ? $eq->setTxtelementnbpli($data['ELEMENT_NB_PLI']) : '';
			(isset($data['ELEMENT_FORMAT_OUVERT'])) ? $eq->setTxtelementformatouvert($data['ELEMENT_FORMAT_OUVERT']) : '';

			(isset($data['ELEMENT_FORMAT_OUVERT_SELECT'])) ? $eq->setTxtelementformatouvertselect($data['ELEMENT_FORMAT_OUVERT_SELECT']) : '';
			if (isset($data['ELEMENT_FORMAT_OUVERT_SELECT'])) {
				if ($data['ELEMENT_FORMAT_OUVERT_SELECT'] != 'AUTRE' && $data['ELEMENT_FORMAT_OUVERT_SELECT'] != '') {
					$eq->setTxtelementformatouvert(null);
				}
			}
			(isset($data['QUOTE'])) ? $eq->setIdfkquote($data['QUOTE']) : '';

			$this->getEntityManager()->persist($eq);
			$this->getEntityManager()->flush();
			$tools_id = $eq->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageJobElements(array $data)
	{
		$eq = new HdElementsJob();
		if ($data['ELEMENT_ID_DEVIS'] > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.elementiddevis = :elementiddevis')->setParameter('elementiddevis', $data['ELEMENT_ID_DEVIS']);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$eq = $rs[0];
			}
		}
		try {
			(isset($data['ELEMENT_ID_DEVIS'])) ? $eq->setElementiddevis($data['ELEMENT_ID_DEVIS']) : '';
			(isset($data['ELEMENT_TITRE'])) ? $eq->setElementtitle($data['ELEMENT_TITRE']) : '';
			(isset($data['ELEMENT_FORMAT'])) ? $eq->setTxtformat($data['ELEMENT_FORMAT']) : '';
			(isset($data['ELEMENT_IMPRESSION'])) ? $eq->setTxtprint($data['ELEMENT_IMPRESSION']) : '';
			(isset($data['ELEMENT_SUPPORT'])) ? $eq->setTxtsupport($data['ELEMENT_SUPPORT']) : '';
			(isset($data['ELEMENT_GRAMMAGE'])) ? $eq->setTxtgrammage($data['ELEMENT_GRAMMAGE']) : '';
			(isset($data['ELEMENT_AUTRE_SUPPORT'])) ? $eq->setTxtautresupport($data['ELEMENT_AUTRE_SUPPORT']) : '';
			(isset($data['ELEMENT_FACONNAGE'])) ? $eq->setTxtfaconnage($data['ELEMENT_FACONNAGE']) : '';
			(isset($data['ELEMENT_FINITION'])) ? $eq->setTxtfinition($data['ELEMENT_FINITION']) : '';
			(isset($data['ELEMENT_DESC'])) ? $eq->setTxtelementdescription($data['ELEMENT_DESC']) : '';
			(isset($data['JOB'])) ? $eq->setIdfkjob($data['JOB']) : '';

			$this->getEntityManager()->persist($eq);
			$this->getEntityManager()->flush();
			$tools_id = $eq->getId();
			//$this->manageTaskEvent('AdminTools-manageJobElements', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),0,isset($data ['JOB'])?$data ['JOB']:0);

		} catch (\Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function generateQuoteNumber()
	{
		$quoteNumber = 0;
		$indice = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('q.hdindex')->from('Admin\Entity\HdIndex', 'q')->where('q.typeindex = :typeindex')->setParameter('typeindex', 'DEVIS');
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			if ($results[0]['hdindex'] > 0) {
				$indice = $results[0]['hdindex'];
			}
		}
		$indice++;

		if ($indice > 0) {
			$dNow = new \DateTime();
			$ym = $dNow->format('Y') . $dNow->format('m');
			$num_format = $this->formatNombreChiffre(array(
				'ID' => $indice,
				'NOMBRE_CHIFFRE' => 4
			));
			$quoteNumber = $ym . $num_format;
		}

		return array(
			'indice' => $indice,
			'quoteNumber' => $quoteNumber
		);
	}

	// type : DEVIS - JOB - FACTURE
	public function getIndexNumber($type)
	{
		$Number = 0;
		$indice = 0;
		$dNow = new \DateTime();
		$m = $dNow->format('m');
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('q')->from('Admin\Entity\HdIndex', 'q')->where('q.typeindex = :typeindex')->setParameter('typeindex', $type);
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$index = $results[0];
			$mIndex = $index->getDateindex()->format('m');
			$indice = ($index->getHdindex()) + 1;
			if ($m != $mIndex) {
				$indice = 1;
			}
		}

		if ($indice > 0) {

			$ym = $dNow->format('Y') . $dNow->format('m');
			$num_format = $this->formatNombreChiffre(array(
				'ID' => $indice,
				'NOMBRE_CHIFFRE' => 4
			));
			$Number = $ym . $num_format;
		}

		return array(
			'indice' => $indice,
			'number' => $Number
		);
	}

	public function setIndexNumber($indice, $type)
	{
		$dNow = new \DateTime();
		$success = false;
		$index = $this->getEntityManager()->getRepository('Admin\Entity\HdIndex')->findBy([
			'typeindex' => $type
		]);
		if (count($index) > 0) {
			$success = true;
			$i = $index[0];
			$i->setHdindex($indice);
			$i->setDateindex($dNow);
			$this->getEntityManager()->persist($i);
			$this->getEntityManager()->flush();
		}
		return $success;
	}

	public function getNameCustomer($idCustomer, $type = 0)
	{
		$name = '';
		$c = [];
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idCustomer);
			$rs = $qb->getQuery()->getResult();
			foreach ($rs as $data_item) {
				$c = $data_item;
			}

			if (isset($c['namecustomer']) && !empty($c['namecustomer']) && isset($c['intraprintcode']) && !empty($c['intraprintcode'])) {
				$name = $c['namecustomer'] . ' (' . $c['intraprintcode'] . ')';
				if ($type == 1) {
					$name = $c['namecustomer'];
				}
			}
		}
		return $name;
	}

	public function getCountryCustomer($idCustomer)
	{
		$country = '';
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.country',
			))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idCustomer);
			$rs = $qb->getQuery()->getResult();
			$c = $rs[0];
			$country = $c['country'];
		}
		return $country;
	}

	public function getContact($idContact)
	{
		$c = '';
		if ($idContact > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcontact',
				'c.gendercontact',
				'c.firstname',
				'c.lastname',
				'c.emailcontact',
				'c.phone',
				'c.fax',
				'c.mobile',
				'c.adress',
				'c.zipcode',
				'c.city',
				'c.country'
			))->from('Admin\Entity\Contact', 'c')->where('c.idcontact = :idcontact')->setParameter('idcontact', $idContact);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$c = $rs[0];
			}
		}
		return $c;
	}

	public function getConditionPaiementByCode($code)
	{
		$label = '';
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id',
				'c.label'
			))->from('Admin\Entity\HdConditionsPaiement', 'c')->where('c.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			$c = $rs[0];
			$label = $c['label'];
		}
		return $label;
	}

	public function manageRfq(array $data)
	{
		$rfq = new HdRfq();
		if (isset($data['ID']) && $data['ID'] > 0)
			$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $data['ID']);

		try {
			(isset($data['RFQ_OLD_ID'])) ? $rfq->setOldId($data['RFQ_OLD_ID']) : '';
			(isset($data['RFQ_DATE_CREATION_DEMANDE'])) ? $rfq->setDatecreationrfq($data['RFQ_DATE_CREATION_DEMANDE']) : '';
			(isset($data['RFQ_ETAT_DEMANDE'])) ? $rfq->setEtatdemande($data['RFQ_ETAT_DEMANDE']) : '';
			(isset($data['RFQ_QUOTE'])) ? $rfq->setIfkquote($data['RFQ_QUOTE']) : '';
			(isset($data['RFQ_SUPPLIER'])) ? $rfq->setIdfksupplier($data['RFQ_SUPPLIER']) : '';

			$this->getEntityManager()->persist($rfq);
			$this->getEntityManager()->flush();
			$tools_id = $rfq->getIdRfq();
			//$this->manageTaskEvent('AdminTools-manageRfq', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),isset($data ['RFQ_QUOTE'])?$data ['RFQ_QUOTE']:0);

		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageOffre(array $data)
	{
		$offre = new HdOffrePrix();
		if (isset($data['ID']) && $data['ID'] > 0)
			$offre = $this->getEntityManager()->find('Admin\Entity\HdOffrePrix', $data['ID']);

		try {
			(isset($data['OFFRE_OLD_ID'])) ? $offre->setOldId($data['OFFRE_OLD_ID']) : '';
			(isset($data['OFFRE_ELEMENTS_MANQUANTS'])) ? $offre->setIsoffreelementsmanquants($data['OFFRE_ELEMENTS_MANQUANTS']) : '';
			(isset($data['OFFRE_DATE_CREATION'])) ? $offre->setDateoffreprix($data['OFFRE_DATE_CREATION']) : '';
			(isset($data['OFFRE_ETAT'])) ? $offre->setEtatoffreprix($data['OFFRE_ETAT']) : '';

			(isset($data['OFFRE_QTE'])) ? $offre->setQte($data['OFFRE_QTE']) : '';

			(isset($data['OFFRE_PRIX'])) ? $offre->setPrix($data['OFFRE_PRIX']) : '';

			(isset($data['OFFRE_REMARQUE'])) ? $offre->setRemarqueforcage($data['OFFRE_REMARQUE']) : '';

			(isset($data['OFFRE_DELAI'])) ? $offre->setLivraison($data['OFFRE_DELAI']) : '';
			// OFFRE_REFERENCE
			(isset($data['OFFRE_REFERENCE'])) ? $offre->setReferencefrs($data['OFFRE_REFERENCE']) : '';

			(isset($data['OFFRE_TXT_CODE_REFUS'])) ? $offre->setTxtcoderefus($data['OFFRE_TXT_CODE_REFUS']) : '';
			(isset($data['OFFRE_COMMENT'])) ? $offre->setComment($data['OFFRE_COMMENT']) : '';

			(isset($data['OFFRE_ID_RFQ'])) ? $offre->setIdfkrfq($data['OFFRE_ID_RFQ']) : '';
			(isset($data['OFFRE_ID_SUPPLIER'])) ? $offre->setIdfksupplier($data['OFFRE_ID_SUPPLIER']) : '';

			$this->getEntityManager()->persist($offre);
			$this->getEntityManager()->flush();
			$tools_id = $offre->getId();
			//$this->manageTaskEvent('AdminTools-manageRfq', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),isset($data ['OFFRE_ID_RFQ'])?$data ['OFFRE_ID_RFQ']:0);

		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageQuoteFile(array $data)
	{
		$file = new HdFilesQuote();
		if (isset($data['ID']) && $data['ID'] > 0)
			$file = $this->getEntityManager()->find('Admin\Entity\HdFilesQuote', $data['ID']);

		try {
			(isset($data['FILE_NAME'])) ? $file->setFilename($data['FILE_NAME']) : '';
			(isset($data['FILE_DATE'])) ? $file->setFiledate($data['FILE_DATE']) : '';
			(isset($data['FILE_PATH'])) ? $file->setFilepath($data['FILE_PATH']) : '';
			(isset($data['FILE_TYPE'])) ? $file->setFiletype($data['FILE_TYPE']) : '';
			(isset($data['FILE_DESC'])) ? $file->setFiledesc($data['FILE_DESC']) : '';
			(isset($data['FILE_ID_DEVIS'])) ? $file->setIdfkquote($data['FILE_ID_DEVIS']) : '';
			(isset($data['FILE_ID_OFFRE'])) ? $file->setIdoffreprix($data['FILE_ID_OFFRE']) : '';

			(isset($data['FILE_PARTAGE_CLIENT'])) ? $file->setIspartageclient($data['FILE_PARTAGE_CLIENT']) : '';
			(isset($data['FILE_PARTAGE_FRS'])) ? $file->setIspartagefrs($data['FILE_PARTAGE_FRS']) : '';

			(isset($data['FILE_ID_USER'])) ? $file->setIdfkuser($data['FILE_ID_USER']) : '';

			$this->getEntityManager()->persist($file);
			$this->getEntityManager()->flush();
			$tools_id_file = $file->getId();
			//$this->manageTaskEvent('AdminTools-manageQuoteFile', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),isset($data ['FILE_ID_DEVIS'])?$data ['FILE_ID_DEVIS']:0);

		} catch (Exception $e) {
			$tools_id_file = null;
		}

		return $tools_id_file;
	}

	public function getNamespaceProfil($rank)
	{
		switch ($rank) {
			case 0:
				return 'CLIENT';
				break;
			case 3:
				return 'ADMINISTRATEUR';
				break;
			case 5:
				return 'COMMERCIAL';
				break;
			case 6:
				return 'COMMERCIAL ADMINISTRATEUR';
				break;
			case 7:
				return 'DEVISEUR';
				break;
			case 11:
				return 'FOURNISSEUR';
				break;
		}
	}

	public function getAutoriseDemandePrix($idDevis)
	{
		$a = true;
		// Si une offre est retenue, Empecher l'ajout de nouveaux fournisseur.
		// 1- charger tous les demandes de prix du devis
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
		$rfqs = $qb->getQuery()->getResult();
		$tabs_ids_offres_retenues = array();
		if (count($rfqs) > 0) {
			foreach ($rfqs as $rfq) {
				if ($rfq->getIdfkoffreprix() != null && $rfq->getIdfkoffreprix()->getEtatoffreprix() == 'Retenue') {
					$a = false;
				}
			}
		}
		return $a;
	}

	public function getMeilleurOffreDePrix($idDevis)
	{
		$idMeilleurOffre = 0;
		$ids_offres_prix = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
		$rfqs = $qb->getQuery()->getResult();
		$tabs_ids_offres_retenues = array();
		if (count($rfqs) > 0) {
			foreach ($rfqs as $rfq) {
				if ($rfq->getIdfkoffreprix() != null && $rfq->getIdfkoffreprix()->getId() > 0) {
					$ids_offres_prix[] = $rfq->getIdfkoffreprix()->getId();
				}
			}
		}

		if (count($ids_offres_prix) > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'MIN(o.prix) as PRIX',
				'MIN(o.livraison) as LIVRAISON'
			))->from('Admin\Entity\HdOffrePrix', 'o')->where('o.id IN (:IDS)')->setParameter('IDS', $ids_offres_prix);
			$rs_offres = $qb->getQuery()->getResult();

			if (count($rs_offres) > 0) {
				$PRIX = $rs_offres[0]['PRIX'];
				$LIVRAISON = $rs_offres[0]['LIVRAISON'];
				if ($PRIX && $LIVRAISON) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('o.id')->from('Admin\Entity\HdOffrePrix', 'o')->where('o.id IN (:IDS)')->andWhere('o.prix = :prix')->andWhere('o.livraison = :livraison')->setParameter('IDS', $ids_offres_prix)->setParameter('prix', $PRIX)->setParameter('livraison', $LIVRAISON)->setMaxResults(1);
					$resultat = $qb->getQuery()->getResult();
					if (count($resultat) > 0) {
						$offre = $resultat[0];
						$idMeilleurOffre = $offre['id'];
					}
				}

				// error_log ( 'Meilleur offre de prix => ' . print_r ( $idMeilleurOffre, true ) );
			}
		}
		return $idMeilleurOffre;
	}

	public function getClassEtatDemandeOffrePrix($etat)
	{
		switch ($etat) {
				// Etat offre de prix
			case "En attente":
				return 'primary';
				break;
			case "Refusé":
				return 'danger';
				break;
			case "Retenue":
				return 'success';
				break;
			case "Non retenue":
				return 'warning';
				break;
				// Etat demande de prix
			case "Envoyé":
				return 'primary';
				break;
			case "Répondu":
				return 'success';
				break;
			case "Terminé":
				return 'warning';
				break;
			case "Annulée":
				return 'danger';
				break;
			default:
				return 'default';
				break;
		}
	}

	public function getClassEtatDevis($etat)
	{
		switch ($etat) {
			case $this::DEVIS_ENREGISTRE:
				return 'primary';
				break;
			case $this::DEVIS_REFUSE:
				return 'danger';
				break;
			case $this::DEVIS_ACCEPTE:
				return 'success';
				break;
			case $this::DEVIS_TRANSMIS:
				return 'warning';
				break;
			case $this::DEVIS_ANNULE:
				return 'danger';
				break;
			default:
				return 'default';
				break;
		}
	}

	public function getIdsFournisseurRfq($idDevis)
	{
		$tab_ids = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
		$rfqs = $qb->getQuery()->getResult();
		$tabs_ids_offres_retenues = array();
		if (count($rfqs) > 0) {
			foreach ($rfqs as $rfq) {
				// $rfq=new HdRfq();
				$tab_ids[] = $rfq->getIdfksupplier()->getId();
			}
		}
		return $tab_ids;
	}

	/**
	 * FONCTION GENERALE D ENVOIE DE MAIL
	 *
	 * @return boolean
	 */
	public function generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, $attachement = null, $from = null, $mailService = null)
	{
		// $configs = $this->getController ()->getServiceLocator ()->get ( 'config' );
		$success = false;
		if ($mailService == null)
			$mailService = $this->getController()->getServiceLocator()->get('acmailer.mailservice.default');
		$message = $mailService->getMessage();
		$message->setSubject($mail_subject)->setTo($mail_to_array);
		$message->setBcc($mail_bcc_array);

		if ($from != null) {
			$message->setFrom($from);
		}
		$layout = new \Zend\View\Model\ViewModel($data);
		$layout->setTemplate($template);
		if ($attachement != null) {
			$mailService->addAttachment($attachement);
		}
		$mailService->setTemplate($layout);
		try {
			$result = $mailService->send();
			// error_log ( 'RESULT MAIL :' . $result->isValid () );
			if ($result->isValid() == 1) {
				$success = true;
			} else {
				if ($result->hasException()) {
					error_log('An error occurred. Exception: \n ' . $result->getException()->getTraceAsString());
				} else {
					error_log('An error occurred. Message: ' . $result->getMessage());
				}
			}
		} catch (\Exception $e) {
			error_log("Exception!! " . $e->getMessage());
		}

		return $success;
	}

	public function manageFluxDiscussionDevis(array $data)
	{
		$c = new HdFluxDiscussionDevis();
		if (isset($data['ID']) && $data['ID'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\HdFluxDiscussionDevis', $data['ID']);
		try {
			(isset($data['COMMENT_DATE'])) ? $c->setDatemsg($data['COMMENT_DATE']) : '';
			(isset($data['COMMENT_CONTENT'])) ? $c->setContentmsg($data['COMMENT_CONTENT']) : '';
			(isset($data['ID_USER'])) ? $c->setIdfkuser($data['ID_USER']) : '';
			(isset($data['ID_OFFRE_PRIX'])) ? $c->setIdfkoffreprix($data['ID_OFFRE_PRIX']) : '';
			(isset($data['ID_RFQ'])) ? $c->setIdfkrfq($data['ID_RFQ']) : '';
			(isset($data['ID_DEVIS'])) ? $c->setIdfkquote($data['ID_DEVIS']) : '';

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$tools_id = $c->getId();
			//$this->manageTaskEvent('AdminTools-manageFluxDiscussionDevis', $this->loggedUser()->getFirstnameuser ().': '.json_encode ($data), 0, $this->loggedUser()->getIduser (),isset($data ['ID_DEVIS'])?$data ['ID_DEVIS']:0);

		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function getNbMessagesComments($idOffrePrix)
	{
		$nb = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('COUNT(c.id) as NB')->from('Admin\Entity\HdFluxDiscussionDevis', 'c')->where('c.idfkoffreprix = :idfkoffreprix')->setParameter('idfkoffreprix', $idOffrePrix);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$nb = $rs[0]['NB'];
		}
		return $nb;
	}

	public function getNameUser($idUser)
	{
		$nameUser = '';
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('u.firstnameuser', 'u.lastnameuser')->from('Admin\Entity\User', 'u')->where('u.iduser = :iduser')->setParameter('iduser', $idUser);
		$query = $qb->getQuery();
		$results = $query->getResult();
		if (count($results) > 0) {
			$user = $results[0];
			$nameUser = $user['firstnameuser'] . ' ' . $user['lastnameuser'];
		}
		return $nameUser;
	}

	public function getPaperById($idPaper, $idGrammage)
	{
		$paper = '';
		if ($idPaper > 0 && $idGrammage > 0) {
			new RfqPaper();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'p.cfampaper',
				'p.lfampaper',
				'p.ltypepaper'
			))->from('Admin\Entity\RfqPaper', 'p')->where('p.idpaper = :idpaper')->setParameter('idpaper', $idPaper);
			$rs = $qb->getQuery()->getResult();
			$famillePaper = '';
			if (count($rs) > 0) {
				$p = $rs[0];
				$LtypePaper = ($p['ltypepaper'] != '') ? ' - ' . $p['ltypepaper'] : '';
				// $famillePaper = $p ['cfampaper'] . ' ' . $p ['lfampaper'] . $LtypePaper;
				$famillePaper = $p['lfampaper'] . $LtypePaper;
			}
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'p.grammpaper',
				'p.lcoulpaper'
			))->from('Admin\Entity\RfqPaper', 'p')->where('p.idpaper = :idpaper')->setParameter('idpaper', $idGrammage);
			$rsg = $qb->getQuery()->getResult();
			$gPaper = '';
			if (count($rsg) > 0) {
				$p = $rsg[0];
				$gPaper = $p['lcoulpaper'] . ' ' . str_pad($p['grammpaper'], 3, ' ', STR_PAD_LEFT) . ' g/m2 ';
			}

			$paper = $famillePaper . ' ' . $gPaper;
		}
		return $paper;
	}

	public function generateLinksDevisTools($idDevis, $typeLink, $typeUser, $idSupplier = 0)
	{
		$link = '';
		if ($idDevis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				if ($typeUser == 'CLIENT') {
					// $q = new HdQuote ();
					if ($q->getIdfkcontact() > 0) {
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $q->getIdfkcontact())->setMaxResults(1);
						$users = $qb->getQuery()->getResult();
						if (count($users) > 0) {
							$user = $users[0];
							$token = $user->getTokenbat();
							if ($token == null && empty($token)) {
								$data = array(
									'id' => $user->getIduser(),
									'tokenbat' => md5($user->getIduser())
								);
								$i = $this->manageUser($data);
								$token = $user->getTokenbat();
							}
							if ($token != null && $typeLink > 0) {
								$link = "http://" . $_SERVER['HTTP_HOST'] . '/link/' . $user->getTokenbat() . '/' . $idDevis . '/' . $typeLink;
							}
						}
					}
				} elseif ($typeUser == 'FRS' && $idSupplier > 0) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier);
					$query = $qb->getQuery();
					$results = $query->getResult();
					if (count($results) > 0) {
						$user = $results[0];
						$token = $user->getTokenbat();
						if ($token == null && empty($token)) {
							$data = array(
								'id' => $user->getIduser(),
								'tokenbat' => md5($user->getIduser())
							);
							$i = $this->manageUser($data);
							$token = $user->getTokenbat();
						}
						if ($token != null && $typeLink > 0) {
							$link = "http://" . $_SERVER['HTTP_HOST'] . '/link/' . $user->getTokenbat() . '/' . $idDevis . '/' . $typeLink;
						}
					}
				}
			}
		}
		return $link;
	}

	public function getConfigsCommissionSupplier($idSupplier)
	{
		$data = null;
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('c')->from('Admin\Entity\HdConfCommission', 'c')->where('c.idsupplier = :idsupplier')->setParameter('idsupplier', $idSupplier);
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$config = $results[0];
				if ($config) {
					$data = array(
						'TxPVtot' => $config->getTauxvente(),
						'TxPVhorsPAO' => $config->getTauxventehorspao(),
						'TxPA' => $config->getTauxachat(),
						'TxMgtot' => $config->getTauxmarge(),
						'TxMghorsPAO' => $config->getTauxmargehorspao(),
						'Fixe' => $config->getFixe()
					);
				}
			}
		}
		return $data;
	}

	public function manageActionDevisTools($idDevis, $typeAction, $param = 0, $RENVOI_AU_CONTACT = 0, $ID_SELECTED_QTE_VAR = 0)
	{
		$success = false; //
		$logFile = 'public/log/controller_devis_create.log';
		ini_set('error_log', $logFile);
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$nameUser = '';
		if ($idDevis > 0) {

			/**
			 * Pour chaque Action sur un devis je mets a jour le commerciale 
			*/

			$qb = $this->getEntityManager()->createQueryBuilder();
			$quote = $qb->select(array('q.idfkclient'))->from('Admin\Entity\HdQuote', 'q')
				->where("q.id = :id")->setParameter('id', $idDevis)
				->getQuery()->getResult();

			if (count($quote) > 0) {
				$idClient = $quote[0]['idfkclient'];
				if ($idClient > 0) {
					$tR = $this->getRepresentativeCodeByIdclient($idClient);
					if (count($tR) > 0) {
						$comCode = $tR[0];
						$comName = $tR[1];

						$data_devisUp = array(
							"ID" => $idDevis,
							"DEVIS_CUSTOMER_MARGIN_CODE" => $comName,
							"DEVIS_COMMERCIAL_CODE" => $comCode,
						);
						$toolsid = $this->manageQuote($data_devisUp);
					}
				}
			}


			$configs = $this->getController()->getServiceLocator()->get('config');
			// Les emails ADMIN
			$admin1_mail = $configs['mail_config']['admin1_mail'];
			$admin2_mail = $configs['mail_config']['admin2_mail'];
			// Les emails DEV
			$dev1_mail = $configs['mail_config']['dev1_mail'];
			$dev2_mail = $configs['mail_config']['dev2_mail'];
			$dev3_mail = $configs['mail_config']['dev3_mail'];
			// Les emails fab,pao,support
			$fab_mail = $configs['mail_config']['fab_mail'];
			$pao_mail = $configs['mail_config']['pao_mail'];
			$support_mail = $configs['mail_config']['support_mail'];

			// Infos ste
			$link_myhd = $configs['module_config']['domaine'];
			$company_name = $configs['site_config']['name'];
			$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
			$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
			$company_tel = $configs['site_config']['tel'];
			$company_gerant = $configs['site_config']['gerant'];

			if ($typeAction == 'ACCEPTATION') {
				//error_log ( "ACCEPTATION devis" . $idDevis );
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
				$prix = $q->getPrixpropose();
				if ($q && $prix > 0) {
					// 1- METTRE A JOUR LE STATUS DU DEVIS et la quantité du devis accepté
					$pa = $pv = $qt = $pao = 0;
					if ($ID_SELECTED_QTE_VAR > 0) {
						$qteVar = $this->getEntityManager()->find('Admin\Entity\HdQtesVars', $ID_SELECTED_QTE_VAR);
						//$qteVar=new HdQtesVars();
						$pa = $qteVar->getPa();
						$pv = $qteVar->getPv();
						$pao = $qteVar->getPao();
						$qt = $qteVar->getQte();

						//Mettre a jour le champ etatAcceptClient
						$this->majEtatAcceptedQteVar($ID_SELECTED_QTE_VAR, $idDevis);
					}

					$data_devis = array(
						"ID" => $idDevis,
						"DEVIS_STATUS" => $this::DEVIS_ACCEPTE,
						"DEVIS_PRIX_PROPOSE" => ($pv > 0) ? $pv : null,
						"DEVIS_PRIX_FOURNISSEUR" => ($pa > 0) ? $pa : null,
						"DEVIS_PRIX_VALIDE" => ($pv > 0) ? $pv : $prix,
						"DEVIS_PRIX_PAO" => ($pao > 0) ? $pao : $pao,
						"DEVIS_SELECT_QUANTITIES" => ($qt > 0) ? $qt : null,
						"DEVIS_QUANTITE" => ($qt > 0) ? $qt : null,
					);
					//error_log(print_r($data_devis,true));
					$tools_id_devis = $this->manageQuote($data_devis);

					if ($tools_id_devis > 0) {

						$is_sst = false;
						//Vérifier s'il ya la sous-traitance
						if ($q->getIdproductquote() > 0) {
							$codeSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getCode() : 0;
							$codeProjectManager = $this->getCodeProjectManagerById($q->getProjectManagerId());
							$is_sst = $this->isSousTraitance($q->getIdproductquote(), $codeSupplier, $codeProjectManager);
							if ($is_sst) {
								//traitement sst
								$success = $this->createJobFromQuoteForSst($tools_id_devis);
							}
						}
						// 2 Creer un bon de commande
						//error_log ( "create Job From devis N° " . $idDevis );
						if ($is_sst == false)
							$success = $this->createJobFromQuote($tools_id_devis);

						if ($success) {
							// JobNumber
							$jobnumber = $idJob = null;
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select(array( 'j.idjob', 'j.jobnumber' ))
								->from('Admin\Entity\Job', 'j')
								->where('j.ifkquote = :ifkquote')
								->setParameter('ifkquote', $q->getId());
							$rs = $qb->getQuery()->getResult();
							if (count($rs) > 0) {
								$jobnumber = $rs[0]['jobnumber'];
								$idJob = $rs[0]['idjob'];
							}
							if (isset($jobnumber)) {
								// ENREGISTRER UN EVENEMENT
								$quoteNumber = $q->getQuotenumber();
								$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
								$typeEvent = 'ACCEPTATION_DEVIS';
								$contentEvent = 'Devis n° ' . $quoteNumber . ' accepté par ' . $nameUser . '. Création commande n°: ' . $jobnumber;
								$data_event = array(
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime(),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_COMMENT' => $q->getTxtcmtactionsrefusoracceptation(),
									'EVENT_ID_DEVIS' => $tools_id_devis,
									'EVENT_ID_USER' => $loggedUser->getIduser()
								);
								$tools_id_event = $this->manageEvents($data_event);

								// ENREGISTRER NOTIFICATION
								$contentNotif = $contentEvent;
								$typeNotif = 'ACCEPTATION_DEVIS';
								$data_notifications = array(
									'ID' => 0,
									'NOTIF_DATE' => new \DateTime(),
									'NOTIF_TYPE' => $typeNotif,
									'NOTIF_TEXT' => $contentNotif,
									'NOTIF_ID_QUOTE' => $idDevis,
									'NOTIF_ID_JOB' => $idJob
								);
								$tools_id_notif = $this->manageNotifications($data_notifications);
								if ($tools_id_notif != null) {
									// User concernée
									$succ = $this->addNotifUsers($tools_id_notif, array(
										3,
										6
									), 0, 0);
								}
								// Envoyer un mail de notification HD
								$dNow = new \DateTime();
								$mail_subject = 'Acceptation devis n° ' . $quoteNumber;
								$newBodyMail = '';
								$datas_template = $this->getContentTemplateMail('ACCEPTATION_DEVIS');
								if (count($datas_template) > 0) {

									$templateHtmlMail = $datas_template["contentEmail"];
									$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									$template_name = $datas_template["nameEmail"];
									$keyword = array(
										"{header_mail_img}",
										"{titre}",
										"{quoteTitle}",
										"{quoteNumber}",
										"{customerName}",
										"{nameUser}",
										"{dateAcceptation}",
										"{jobnumber}",
										"{quantity}",
										"{prix}",
										"{delaiLivraison}",
										"{comment}",
										"{commercial_name}",
										"{company_name}",
										"{company_adress_l_1}",
										"{company_adress_l_2}",
										"{company_tel}"
									);
									$commentAcceptation = ($q->getTxtcmtactionsrefusoracceptation() != '') ? $q->getTxtcmtactionsrefusoracceptation() : '--';
									$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
									$customerName = '';
									if ($q->getIdfkclient() > 0) {
										$customerName = $this->getNameCustomer($q->getIdfkclient(), 0);
									}

									$qte = $q->getQuantity();
									if ($q->getIdproductquote() > 0) {
										$qte = $q->getQuantity();
										if ($q->getQuantityselect() > 0) {
											$qte = $q->getQuantityselect();
										} elseif ($q->getQuantityselect() == 'AUTRE') {
											$qte = $q->getQuantity();
										}
									}
									$keyreplace = array(
										$datas_template["urlImage"],
										$mail_subject,
										$q->getQuotetitle(),
										$quoteNumber,
										$customerName,
										$nameUser,
										$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
										$jobnumber,
										$qte . ' ex',
										number_format($prix, 2),
										$q->getDelai() . ' jours',
										$commentAcceptation,
										$commercial_name,
										$company_name,
										$company_adress_l_1,
										$company_adress_l_2,
										$company_tel
									);
									$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
								}
								if (isset($newBodyMail) && !empty($newBodyMail)) {

									$data = array(
										'body_mail' => $newBodyMail,
										'title_mail' => $mail_subject
									);
									$template = 'template_mail';
									// l'email d'accpetation doit partir aussi à fab@havetdigital.fr ['mail_config']['fab_mail']
									$mail_to_array = array(
										$fab_mail
									);

									$mail_bcc_array = array(
										$dev1_mail,
										$dev2_mail,
										$dev3_mail
									);

									/**
									 * RECUPERER LA CONFIGURATION TEMPLATE
									 */
									$idTemplateMail = $datas_template["id"];
									$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
									// concernant HD
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
										foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
											if (!in_array($typeContact, array(
												'CHARGE AFFAIRE',
												'DEVISEUR'
											))) {
												$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
											} else {
												// Cas deviseur
												if ($typeContact == 'DEVISEUR') {
													if ($q->getIdfkuser() > 0) {
														$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
														if ($user->getEmailuser() != '') {
															$mail_bcc_array[] = $user->getEmailuser();
														}
													}
												}
												// Cas chargé d'affaire
												if ($typeContact == 'CHARGE AFFAIRE') {
													if ($q->getCommercialcode() > 0) {
														$representative = $this->getRepresentative($q->getCommercialcode());
														if ($representative->getRepresentativemail() != '') {
															$mail_bcc_array[] = $representative->getRepresentativemail();
														}
													}
												}
											}
										}
									}
									// Demande gonzague 05/12/2018 quand le client accepte le devis notification mail parte chez le fournisseur retenue
									// Concernant Fournisseur je récupère tous les users fournisseur
									$idFournisseur = ($q->getIdfksupplier() != null) ? $q->getIdfksupplier()->getId() : 0;
									if ($idFournisseur > 0) {
										if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {
											$qb = $this->getEntityManager()->createQueryBuilder();
											$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFournisseur);
											$query = $qb->getQuery();
											$results = $query->getResult();
											if (count($results) > 0) {
												foreach ($results as $userFrs) {
													if ($userFrs->getIdcontactsupplier() > 0) {
														// je cherche les codes types de contact;
														$code_exist = 0;
														// new Hdcontacthastype();
														$qb = $this->getEntityManager()->createQueryBuilder();
														$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
														$query = $qb->getQuery();
														$types = $query->getResult();
														if (count($types) > 0) {
															foreach ($types as $t) {
																if ($t->getIdtype() > 0) {
																	$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
																	if ($tc != null) {
																		if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																			$code_exist++;
																		}
																	}
																}
															}
														}

														if ($code_exist > 0) {
															$mail_bcc_array[] = $userFrs->getEmailuser();
														}
													}
												}
											}
										}
									}

									$successMail = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);

									// STOCKER LE MAIL HD_HISTORY_MAIL
									$content_mail = $contentEvent;
									$data_history_mail = array(
										'from_mail' => $from_mail,
										'type_mail' => 'ACCEPTATION_DEVIS',
										'Content_mail' => $content_mail,
										'IdJob' => null,
										'IdBat' => null,
										'IdDevis' => $idDevis,
										'Subject_mail' => $mail_subject,
										'SendDate' => new \DateTime(),
										'SendState' => ($successMail) ? 1 : 0,
										'BccMail' => implode(",", $mail_bcc_array),
										'RecipientMail' => implode(",", $mail_to_array),
										'TemplateName' => $template_name
									);
									$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
								}
							}
						}
					}
				}
			} elseif ($typeAction == 'REFUS') {
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
				// 1- METTRE A JOUR LE STATUS DU DEVIS
				$data_devis = array(
					"ID" => $idDevis,
					"DEVIS_STATUS" => $this::DEVIS_REFUSE
				);
				$tools_id_devis = $this->manageQuote($data_devis);

				if ($tools_id_devis > 0) {

					// ENREGISTRER UN EVENEMENT
					$quoteNumber = $q->getQuotenumber();
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
					$typeEvent = 'REFUS_DEVIS';
					$contentEvent = 'Devis n° ' . $quoteNumber . ' refusé par ' . $nameUser;
					$data_event = array(
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime(),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_COMMENT' => $q->getTxtcmtactionsrefusoracceptation(),
						'EVENT_TXT_CODE_REFUS' => $q->getTxtcoderefus(),
						'EVENT_ID_DEVIS' => $tools_id_devis,
						'EVENT_ID_USER' => $loggedUser->getIduser()
					);
					$tools_id_event = $this->manageEvents($data_event);

					// ENREGISTRER NOTIFICATION
					$contentNotif = $contentEvent;
					$typeNotif = 'REFUS_DEVIS';
					$data_notifications = array(
						'ID' => 0,
						'NOTIF_DATE' => new \DateTime(),
						'NOTIF_TYPE' => $typeNotif,
						'NOTIF_TEXT' => $contentNotif,
						'NOTIF_ID_QUOTE' => $idDevis
					);
					$tools_id_notif = $this->manageNotifications($data_notifications);
					if ($tools_id_notif != null) {
						// User concernée
						$succ = $this->addNotifUsers($tools_id_notif, array(
							3,
							6
						), 0, 0);
					}

					// Envoyer un mail de notification HD
					$dNow = new \DateTime();
					$prix = $q->getPrixpropose();
					$mail_subject = 'Refus devis n° ' . $quoteNumber;
					$newBodyMail = '';
					$datas_template = $this->getContentTemplateMail('REFUS');
					if (count($datas_template) > 0) {
						$templateHtmlMail = $datas_template["contentEmail"];
						$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
						$template_name = $datas_template["nameEmail"];
						$keyword = array(
							"{header_mail_img}",
							"{titre}",
							"{quoteTitle}",
							"{quoteNumber}",

							"{customerName}",

							"{nameUser}",
							"{dateRefus}",
							"{quantity}",
							"{prix}",
							"{delaiLivraison}",
							"{typeRefus}",
							"{comment}",

							"{commercial_name}",
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}"
						);
						$codeRefus = $q->getTxtcoderefus();
						$typeRefus = '--';
						if ($codeRefus != '') {
							$typeRefus = $this->getTypeRefusQuoteByCode($codeRefus);
						}
						$commentRefus = ($q->getTxtcmtactionsrefusoracceptation() != '') ? $q->getTxtcmtactionsrefusoracceptation() : '--';

						$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
						$customerName = '';
						if ($q->getIdfkclient() > 0) {
							$customerName = $this->getNameCustomer($q->getIdfkclient(), 0);
						}
						$qte = $q->getQuantity();
						if ($q->getQuantityselect() > 0) {
							$qte = $q->getQuantityselect();
						} elseif ($q->getQuantityselect() == 'AUTRE') {
							$qte = $q->getQuantity();
						}
						$keyreplace = array(
							$datas_template["urlImage"],
							$mail_subject,
							$q->getQuotetitle(),
							$quoteNumber,
							$customerName,
							$nameUser,
							$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
							$qte . ' ex',
							number_format($prix, 2),
							$q->getDelai() . ' jours',
							$typeRefus,
							$commentRefus,

							$commercial_name,
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel
						);
						$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
					}
					if (isset($newBodyMail) && !empty($newBodyMail)) {

						$data = array(
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject
						);
						$template = 'template_mail';
						//
						$mail_to_array = array(
							$fab_mail
						);

						$mail_bcc_array = array(
							$dev1_mail,
							$dev2_mail,
							$dev3_mail
						);

						/**
						 * RECUPERER LA CONFIGURATION TEMPLATE
						 */
						$idTemplateMail = $datas_template["id"];
						$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
						// concernant HD
						if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
							foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
								if (!in_array($typeContact, array(
									'CHARGE AFFAIRE',
									'DEVISEUR'
								))) {
									$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
								} else {
									// Cas deviseur
									if ($typeContact == 'DEVISEUR') {
										if ($q->getIdfkuser() > 0) {
											$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
											if ($user->getEmailuser() != '') {
												$mail_bcc_array[] = $user->getEmailuser();
											}
										}
									}
									// Cas chargé d'affaire
									if ($typeContact == 'CHARGE AFFAIRE') {
										if ($q->getCommercialcode() > 0) {
											$representative = $this->getRepresentative($q->getCommercialcode());
											if ($representative->getRepresentativemail() != '') {
												$mail_bcc_array[] = $representative->getRepresentativemail();
											}
										}
									}
								}
							}
						}

						$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);

						// STOCKER LE MAIL HD_HISTORY_MAIL
						$content_mail = $contentEvent;
						$data_history_mail = array(
							'from_mail' => $from_mail,
							'type_mail' => 'REFUS_DEVIS',
							'Content_mail' => $content_mail,
							'IdJob' => null,
							'IdBat' => null,
							'IdDevis' => $idDevis,
							'Subject_mail' => $mail_subject,
							'SendDate' => new \DateTime(),
							'SendState' => ($success) ? 1 : 0,
							'BccMail' => implode(",", $mail_bcc_array),
							'RecipientMail' => implode(",", $mail_to_array),
							'TemplateName' => $template_name
						);
						$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
					}
					// Lorsqu'un devis est refusé (pour le client ou HD) il faut modififer les statuts des offres et demandes en conséquences et prévenir les fournisseurs.
					$s_annulation = $this->annulateDemandesOffresPrixDevis($idDevis);
					$success = true;
				}
			} elseif ($typeAction == 'VALIDATION') {
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);

				$optionPasEnvoiAuto = $q->getOptionpasenvoiauto();

				if ($param == 1) {
					$optionPasEnvoiAuto = 0;
				}

				$prix = $q->getPrixpropose();
				if ($prix > 0) {
					// Mail client contact
					$mailContact = $dev1_mail;
					$otherContact = null;
					if ($RENVOI_AU_CONTACT > 0) {
						$otherContact = $this->getEntityManager()->find('Admin\Entity\Contact', $RENVOI_AU_CONTACT);
						$mailContact = $otherContact->getEmailcontact();
					}

					if ($q->getEmailcontact() != '' && $q->getEmailcontact() != null && $otherContact == null) {
						$mailContact = $q->getEmailcontact();
					}
					// Verification Validation de mail
					$checkSuccess = $this->checkMailExistance($mailContact);

					// die();
					// error_log('SUCCESS TEST MAIL : '.$checkSuccess);
					if (!$checkSuccess) {
						return 'INVALID_ADRESS_MAIL';
					}
					// 1- METTRE A JOUR LE STATUS DU DEVIS
					$data_devis = array(
						"ID" => $idDevis,
						"DEVIS_STATUS" => $this::DEVIS_TRANSMIS
					);
					$tools_id_devis = $this->manageQuote($data_devis);

					if ($tools_id_devis > 0) {
						// Forcer le sauvegard du pdf devis
						$this->generatePdfDevis($idDevis, 2);
						//
						$quoteNumber = $q->getQuotenumber();

						// $mailContact = $dev1_mail;
						// 2- Envoyer un mail au client
						$mail_to_array = array(
							$mailContact
						);

						// error_log(print_r($mail_bcc_array,true));

						$mail_subject = 'Votre devis personnalisé n° ' . $quoteNumber;
						$template = 'template_mail';

						$nameContact = '';
						if ($q->getIdfkcontact() > 0) {
							$contact = $this->getContact($otherContact == null ? $q->getIdfkcontact() : $otherContact->getIdcontact());
							if ($contact != null) {
								$gender = $this->getNameGender($contact['gendercontact']);
								$nameContact = $contact['firstname'] . ' ' . $contact['lastname'];
								if (!empty($gender) && isset($gender)) {
									$nameContact = $gender . '. ' . $contact['firstname'] . ' ' . $contact['lastname'];
								}
							}
						}

						/*
						 * $data = array (
						 * 'type_mail' => 'DEVIS_TRANSMIS',
						 * 'nameContact' => $nameContact,
						 * 'titre' => $mail_subject,
						 * 'quoteNumber' => $quoteNumber,
						 * 'quoteTitle' => $q->getQuotetitle (),
						 * 'quantity' => $q->getQuantity () . ' ex',
						 * 'delaiLivraison' => $q->getDelai () . ' jours',
						 * 'prix' => number_format ( $prix, 2 ),
						 * 'link_show_devis' => $this->generateLinksDevisTools ( $tools_id_devis, 1, 'CLIENT' ),
						 * 'link_confirm_devis' => $this->generateLinksDevisTools ( $tools_id_devis, 2, 'CLIENT' )
						 * );
						 // error_log ( print_r ( $data, true ) );
						*/


						$attachement = null;
						$nameFile = 'LettreDevis_' . $idDevis . '.pdf';
						$configs = $this->getController()->getServiceLocator()->get('config');
						$path = $configs['module_config']['path_depot_pdf_devis'];
						// $attachement = $path . '/' . $nameFile;
						// $attachement = 'https://my.havetdigital.fr/ressources_myhd/PDF_PRINT/DEVIS/' . $nameFile; // hereeeee
						$attachement = 'C:\xampp\htdocs\myHD\public\ressources_myhd\PDF_PRINT\\' . $nameFile; // hereeeee
						if (file_exists($attachement)) {

							$success = true;
							if ($optionPasEnvoiAuto != 1) {
								$currency = $this->getCurrencyById($q->getCurrencyId());
								$newBodyMail = '';
								$template_name = '';
								// $from_mail='ne-pas-repondre@havetdigital.fr';
								$datas_template = $this->getContentTemplateMail('DEVIS_TRANSMIS');
								if (count($datas_template) > 0) {
									$mail_bcc_array = array(
										$dev1_mail,
										$dev2_mail,
										$dev3_mail
									);
									/**
									 * RECUPERER LA CONFIGURATION TEMPLATE
									 */
									$idTemplateMail = $datas_template["id"];
									$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
									// concernant HD
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
										foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
											if (!in_array($typeContact, array( 'CHARGE AFFAIRE', 'DEVISEUR' ))) {
												$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
											} else {
												// Cas deviseur
												if ($typeContact == 'DEVISEUR') {
													if ($q->getIdfkuser() > 0) {
														$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
														if ($user->getEmailuser() != '') {
															$mail_bcc_array[] = $user->getEmailuser();
														}
													}
												}
												// Cas chargé d'affaire
												if ($typeContact == 'CHARGE AFFAIRE') {
													if ($q->getCommercialcode() > 0) {
														$representative = $this->getRepresentative($q->getCommercialcode());
														if ($representative->getRepresentativemail() != '') {
															$mail_bcc_array[] = $representative->getRepresentativemail();
														}
													}
												}
											}
										}
									}

									// var_dump($mail_bcc_array);die();

									$templateHtmlMail = $datas_template["contentEmail"];
									$template_name = $datas_template["nameEmail"];
									$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									$keyword = array(
										"{header_mail_img}",
										"{titre}",
										"{nameContact}",
										"{quoteTitle}",
										"{quoteNumber}",
										"{quantity}",
										"{prix}",
										"{spanVariantes}",
										"{delaiLivraison}",
										"{link_show_devis}",
										"{link_confirm_devis}",

										"{link_myhd}",
										"{login}",

										"{commercial_name}",
										"{company_name}",
										"{company_adress_l_1}",
										"{company_adress_l_2}",
										"{company_tel}"
									);

									$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
									$login = $this->getLoginUserForDevis($tools_id_devis, 'CLIENT');

									$qte = $q->getQuantity();
									if ($q->getQuantityselect() > 0) {
										$qte = $q->getQuantityselect();
									} elseif ($q->getQuantityselect() == 'AUTRE') {
										$qte = $q->getQuantity();
									}


									//Le cas des variantes
									$spanVariantes = '';
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('h')->from('Admin\Entity\HdQtesVars', 'h')
										->where('h.iddevis = :iddevis')->setParameter('iddevis', $tools_id_devis)->orderBy('h.qte', 'ASC');
									$results = $qb->getQuery()->getResult();
									if (count($results) > 0) {
										foreach ($results as $qv) {
											//$qv=new HdQtesVars();
											if ($qv->getQte() != $qte) {
												$spanVariantes .= '<p>Prix pour <strong>' . $qv->getQte() . ' ex : ' . number_format($qv->getPv(), 2) . ' ' . $currency . ' H.T</strong></p>';
											}
										}
									}

									$keyreplace = array(
										$datas_template["urlImage"],
										$mail_subject,
										$nameContact,
										$q->getQuotetitle(),
										$quoteNumber,
										$qte . ' ex',
										number_format($prix, 2) . ' ' . $currency,
										$spanVariantes,
										$q->getDelai() . ' jours',
										$this->generateLinksDevisTools($tools_id_devis, 1, 'CLIENT'),
										$this->generateLinksDevisTools($tools_id_devis, 2, 'CLIENT'),

										$link_myhd,
										$login,

										$commercial_name,
										$company_name,
										$company_adress_l_1,
										$company_adress_l_2,
										$company_tel
									);
									$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
								}

								if (isset($newBodyMail) && !empty($newBodyMail)) {

									$data = array(
										'body_mail' => $newBodyMail,
										'title_mail' => $mail_subject
									);

									$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, $attachement, $from_mail);
									error_log('repance mail  :' . $success);
									$content_mail = "Notification : mail de validation du devis n° " . $quoteNumber . " n\' a pas été envoyé au client";
									error_log('contenu mail :' . $content_mail);
									if ($success) {
										$content_mail = "Notification : mail de validation du devis n° " . $quoteNumber . " a été envoyé avec succès";

										// ENREGISTRER UN EVENEMENT
										$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
										$typeEvent = 'TRANSMISSION_DEVIS';
										$contentEvent = 'Devis n° ' . $quoteNumber . ' envoyé au client par ' . $nameUser;
										$data_event = array(
											'ID' => 0,
											'EVENT_TYPE' => $typeEvent,
											'EVENT_DATE' => new \DateTime(),
											'EVENT_CONTENT' => $contentEvent,
											'EVENT_ID_DEVIS' => $tools_id_devis,
											'EVENT_ID_USER' => $loggedUser->getIduser()
										);
										$tools_id_event = $this->manageEvents($data_event);
										// ENREGISTRER NOTIFICATION CLIENT
										$contentNotif = 'Nouveau devis transmis n° ' . $quoteNumber;
										$typeNotif = 'TRANSMISSION_DEVIS';
										$data_notifications = array(
											'ID' => 0,
											'NOTIF_DATE' => new \DateTime(),
											'NOTIF_TYPE' => $typeNotif,
											'NOTIF_TEXT' => $contentNotif,
											'NOTIF_ID_QUOTE' => $idDevis
										);
										$tools_id_notif = $this->manageNotifications($data_notifications);
										if ($tools_id_notif != null) {
											// idfkclient
											$idClient = $q->getIdfkclient();
											// User concernée
											$succ = $this->addNotifUsers($tools_id_notif, array(), 0, $idClient);
										}
									}
									// STOCKER LE MAIL HD_HISTORY_MAIL
									$data_history_mail = array(
										'from_mail' => $from_mail,
										'type_mail' => 'VALIDATION_DEVIS',
										'Content_mail' => $content_mail,
										'IdJob' => null,
										'IdBat' => null,
										'IdDevis' => $idDevis,
										'Subject_mail' => $mail_subject,
										'SendDate' => new \DateTime(),
										'SendState' => ($success) ? 1 : 0,
										'BccMail' => implode(",", $mail_bcc_array),
										'RecipientMail' => implode(",", $mail_to_array),
										'TemplateName' => $template_name
									);
									$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
								}
							}
						}
					}
				} else {
					return 'INVALID_PRICE';
				}
			} elseif ($typeAction == 'ANNULATION') {
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
				// 1- METTRE A JOUR LE STATUS DU DEVIS
				$data_devis = array(
					"ID" => $idDevis,
					"DEVIS_STATUS" => $this::DEVIS_ANNULE
				);
				$tools_id_devis = $this->manageQuote($data_devis);

				if ($tools_id_devis > 0) {

					// ENREGISTRER UN EVENEMENT
					$quoteNumber = $q->getQuotenumber();
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
					$typeEvent = 'ANNULATION_DEVIS';
					$contentEvent = 'Devis n° ' . $quoteNumber . ' annulé par ' . $nameUser;
					$data_event = array(
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime(),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_COMMENT' => $q->getTxtcmtactionsrefusoracceptation(),
						'EVENT_TXT_CODE_REFUS' => $q->getTxtcoderefus(),
						'EVENT_ID_DEVIS' => $tools_id_devis,
						'EVENT_ID_USER' => $loggedUser->getIduser()
					);
					$tools_id_event = $this->manageEvents($data_event);

					// ENREGISTRER NOTIFICATION
					$contentNotif = $contentEvent;
					$typeNotif = 'ANNULATION_DEVIS';
					$data_notifications = array(
						'ID' => 0,
						'NOTIF_DATE' => new \DateTime(),
						'NOTIF_TYPE' => $typeNotif,
						'NOTIF_TEXT' => $contentNotif,
						'NOTIF_ID_QUOTE' => $idDevis
					);
					$tools_id_notif = $this->manageNotifications($data_notifications);
					if ($tools_id_notif != null) {
						// User concernée
						$succ = $this->addNotifUsers($tools_id_notif, array( 3, 6 ), 0, 0);
					}

					// Lorsqu'un devis est annulé (pour le client ou HD) il faut modififer les statuts des offres et demandes en conséquences.
					$s_annulation = $this->annulateDemandesOffresPrixDevis($idDevis);
					$success = true;
				}
			}
			// finalisation auto des taches
			if (in_array($typeAction, ['ANNULATION', 'ACCEPTATION', 'REFUS'])) {
				$cmt = isset($contentNotif) ? $contentNotif . (isset($q) ? ' {*' . $this->getTypeRefusQuoteByCode($q->getTxtcoderefus()) . ' ' . $q->getTxtcmtactionsrefusoracceptation() . '*}' : '') : '';
				$idTache = $this->closeAutoTask(null, $idDevis, $cmt);
				$this->manageTaskEvent('Auto', $nameUser . ': ' . $this::TACHE_TERMINE . '-' . $cmt, $idTache, $loggedUser->getIduser());
			} elseif ($typeAction == 'VALIDATION') {
				$cmt = isset($contentNotif) ? $contentNotif . (isset($q) ? ' {*' . $this->getTypeRefusQuoteByCode($q->getTxtcoderefus()) . ' ' . $q->getTxtcmtactionsrefusoracceptation() . '*}' : '') : '';
				$idTache = $this->closeAutoTask(null, $idDevis, $cmt, $this::TACHE_PLANIFIE);
				$this->manageTaskEvent('Auto', $nameUser . ': ' . $this::TACHE_PLANIFIE . '-' . $cmt, $idTache, $loggedUser->getIduser());
			}
		}

		return $success;
	}

	public function getStatusStateJobByCode($code, $type)
	{
		$s = null;
		if ($type == 'STATUS') {
			if (isset($code) && !empty($code)) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('s')->from('Admin\Entity\Jobstatus', 's')->where('s.code LIKE :code')->setParameter('code', $code);
				$results = $qb->getQuery()->getResult();
				if (count($results) > 0) {
					$s = $results[0];
				}
			}
		} elseif ($type == 'STATE') {
			if (isset($code) && !empty($code)) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('s')->from('Admin\Entity\Jobstate', 's')->where('s.code LIKE :code')->setParameter('code', $code);
				$results = $qb->getQuery()->getResult();
				if (count($results) > 0) {
					$s = $results[0];
				}
			}
		}
		return $s;
	}

	public function getIdStatusStateJobByLabel($namestate, $type)
	{
		$id = 0;
		if ($type == 'STATUS') {
			if (isset($namestate) && !empty($namestate)) {
				new Jobstatus();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					's.id'
				))->from('Admin\Entity\Jobstatus', 's')->where('s.namestatus LIKE :namestatus')->setParameter('namestatus', $namestate);
				$results = $qb->getQuery()->getResult();
				if (count($results) > 0) {
					$id = $results[0]['id'];
				}
			}
		} elseif ($type == 'STATE') {
			if (isset($namestate) && !empty($namestate)) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					's.id'
				))->from('Admin\Entity\Jobstate', 's')->where('s.namestate LIKE :namestate')->setParameter('namestate', $namestate);
				$results = $qb->getQuery()->getResult();
				if (count($results) > 0) {
					$id = $results[0]['id'];
				}
			}
		}
		return $id;
	}

	public function getIdEtatFacture($namestate)
	{
		$id = 0;
		if (isset($namestate) && !empty($namestate)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				's.id'
			))->from('Admin\Entity\HdFactureEtat', 's')->where('s.name LIKE :name')->setParameter('name', $namestate);
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$id = $results[0]['id'];
			}
		}
		return $id;
	}

	public function getProduitRfqFamily($id)
	{
		$p = null;
		if ($id > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('p')->from('Admin\Entity\RfqFamily', 'p')->where('p.idfamily LIKE :idfamily')->setParameter('idfamily', $id);
			$rs = $qb->getQuery()->getResult();
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$p = $results[0];
			}
		}
		return $p;
	}

	public function generateJobNumber($idJob)
	{
		$number = 0;
		if ($idJob > 0) {
			$dNow = new \DateTime();
			$ym = $dNow->format('Y') . $dNow->format('m');
			$num_format = $this->formatNombreChiffre(array(
				'ID' => $idJob,
				'NOMBRE_CHIFFRE' => 4
			));
			$number = "C" . $ym . $num_format;
		}
		return $number;
	}

	public function createJobFromQuote($idDevis)
	{
		$logFile = 'public/log/controller_create_job_devis.log';
		ini_set('error_log', $logFile);
		$success = false;
		if ($idDevis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				// $q = new HdQuote ();
				$idjob = 0;
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('j.idjob')->from('Admin\Entity\Job', 'j')->where('j.ifkquote = :ifkquote')->setParameter('ifkquote', $q->getId());
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					$idjob = $rs[0]['idjob'];
				}
				$codeProduit = '';
				if ($q->getIdfkfamilyproduct() > 0) {
					$p = new RfqFamily();
					$p = $this->getProduitRfqFamily($q->getIdfkfamilyproduct());
					$codeProduit = $p->getCodefamily() . '-' . $p->getNamefamily();
				}

				// 2 Calculer le prix commission
				$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
				$prixCommission = 0;
				if ($idSupplier > 0) {
					$conf = $this->getConfigsCommissionSupplier($idSupplier);
					if ($conf != null) {
						$data = array(
							'PV' => $q->getPrixpropose(),
							'PA' => $q->getPrixfournisseur(),
							'PAO' => $q->getPrixpao(),
							'TxPVtot' => $conf['TxPVtot'],
							'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
							'TxPA' => $conf['TxPA'],
							'TxMgtot' => $conf['TxMgtot'],
							'TxMghorsPAO' => $conf['TxMghorsPAO'],
							'Fixe' => $conf['Fixe']
						);
						$prixCommission = $this->CALCULATE_PRIX_COMMISSION($data);
					}
				}

				$delaiLivraisonFournisseur = 0;
				if ($q->getIdrfqretenu() != null && $q->getIdrfqretenu() > 0) {
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $q->getIdrfqretenu());
					if ($rfq->getIdfkoffreprix() != null) {
						$delaiLivraisonFournisseur = $rfq->getIdfkoffreprix()->getLivraison();
					}
				}
				$qte = $q->getQuantity();
				if ($q->getQuantityselect() > 0) {
					$qte = $q->getQuantityselect();
				} elseif ($q->getQuantityselect() == 'AUTRE') {
					$qte = $q->getQuantity();
				}
				$data_job = array(
					'JOB_ID' => $idjob,
					'JOB_IS_MYHDCMD' => 1,
					'JOBNUMBER' => null,
					'DATE_CREATE' => ($idjob > 0) ? null : new \DateTime(),
					'JOB_TITLE' => $q->getQuotetitle(),
					'JOB_PRODUCT' => $codeProduit,
					'JOB_QUANTITY' => $qte,
					'JOB_CONTACTSID' => $q->getIdfkcontact(),
					'JOB_CUSTOMERID' => $q->getIdfkclient(),
					'JOB_ESTIMATE_PRICE' => $q->getPrixpropose(),
					'JOB_PRICE' => $q->getPrixpropose(),
					'JOB_PRICE_FOURNISSEUR' => $q->getPrixfournisseur(),
					'JOB_PRICE_PAO' => $q->getPrixpao(),
					'JOB_PRICE_COMMISSION' => $prixCommission,
					'JOB_ESTIMATE_NUMBER' => $q->getQuotenumber(),
					'JOB_ESTIMATE_VARNUMBER' => $q->getVarnumber(),
					'JOB_JOBSTATUSID' => ($idjob > 0) ? null : $this->getStatusStateJobByCode('PRE_IN_PROGRESS', 'STATUS'),
					'JOB_STATEID' => ($idjob > 0) ? null : $this->getStatusStateJobByCode('BAT_AEL', 'STATE'), // BAT en cours de traitement
					'JOB_IDFKSUPPLIER' => $q->getIdfksupplier(),
					'JOB_DELAILIVRAISON_FR' => $delaiLivraisonFournisseur,
					'JOB_IFKQUOTE' => $q,
					'COMMERCIALNAME' => $q->getCommercialname(),
					'COMMERCIALCODE' => $q->getCommercialcode(),
					'CURRENCY_ID' => $q->getCurrencyId(),
				);
				$job = $this->manageJob($data_job);
				if ($job != null) {
					// Mettre a jour jobnumber

					error_log("Mettre a jour jobnumber pour devis " . $idDevis);
					/*
					 * $data_job = array (
					 * 'JOB_ID' => $job->getIdjob (),
					 * 'JOBNUMBER' => $this->generateJobNumber ( $job->getIdjob () )
					 * );
					 */
					$j = $job; // $this->manageJob ( $data_job );
					// Les elements du job
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $q->getId());
					$ELEMENTS = $qb->getQuery()->getResult();
					if (count($ELEMENTS) > 0) {

						foreach ($ELEMENTS as $e) {

							$format = $e->getTxtformat();
							if ($e->getTxtFormatSelect() != 'AUTRE' && $e->getTxtFormatSelect() != null) {
								$format = $e->getTxtFormatSelect();
							}
							// Impression txtprintselect
							$print = $e->getTxtprint();
							if ($e->getTxtprintselect() != 'AUTRE' && $e->getTxtprintselect() != null) {

								$stprint = $e->getTxtprintselect();

								if (substr($stprint, -1) == ';') {
									$print = substr_replace($stprint, "", -1);
								} else {
									$print = $stprint;
								}
							}

							//Façonnage
							$txtFaconnage = $e->getTxtfaconnage();
							if ($e->getTxtfaconnageselect() != 'AUTRE' && $e->getTxtfaconnageselect() != null) {

								$stf = $e->getTxtfaconnageselect();

								if (substr($stf, -1) == ';') {
									$txtFaconnage = substr_replace($stf, "", -1);
								} else {
									$txtFaconnage = $stf;
								}
							}

							// Finition
							$txtFinEl = $e->getTxtfinition();
							if ($e->getTxtfinitionselect() != 'AUTRE' && $e->getTxtfinitionselect() != null) {

								$stfin = $e->getTxtfinitionselect();

								if (substr($stfin, -1) == ';') {
									$txtFinEl = substr_replace($stfin, "", -1);
								} else {
									$txtFinEl = $stfin;
								}
							}


							$data_element_job = array(
								"ID" => 0,
								"ELEMENT_ID_DEVIS" => $e->getId(),
								"ELEMENT_TITRE" => $e->getElementtitle(),
								"ELEMENT_FORMAT" => $format,
								"ELEMENT_IMPRESSION" => $print,
								"ELEMENT_SUPPORT" => $e->getTxtsupport(),
								"ELEMENT_GRAMMAGE" => $e->getTxtgrammage(),
								"ELEMENT_AUTRE_SUPPORT" => $e->getTxtautresupport(),
								"ELEMENT_FACONNAGE" => $txtFaconnage,
								"ELEMENT_FINITION" => $txtFinEl,
								"ELEMENT_DESC" => $e->getTxtelementdescription(),
								"JOB" => $job
							);
							$tools_id = $this->manageJobElements($data_element_job);
						}
					}
					$date_expedition = null;
					if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {

						$date_expedition = $this->addWorkingDays($job->getDelailivraisonfr(), $job->getBatdate()->format('Y-m-d H:i:s'));
					}
					$adresse = null;
					$contact = null;

					if ($job->getContactsid() > 0) {
						error_log("contact" . $job->getContactsid());
						$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
						// find adresse

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('cl')->from('Admin\Entity\HdContactLivraison', 'cl')->where('cl.idcontact = :idcontact')->setParameter('idcontact', $contact->getIdcontact());
						$adresses = $qb->getQuery()->getResult();
						if (count($adresses) > 0) {
							$adresse = $adresses[0]->getIdadresse();
						} else {
							error_log("pas d'adresse pour contact" . $job->getContactsid());
						}
					} else {
						error_log("pas de contact");
					}

					$success = true;
				}
			}
		}
		return $success;
	}
	
	/**
	 * METHODE AUTO LOGIN
	 */
	public function autoLoginTools($tokenUser)
	{
		$success = false;
		if ($tokenUser != null) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.tokenbat like :values')->setParameter('values', $tokenUser)->setMaxResults(1);
			$users = $qb->getQuery()->getResult();

			if (count($users) > 0) {
				$user = $users[0];
				// check authentification
				$this->getAuthService()->getAdapter()->setIdentity($user->getLoginuser())->setCredential($user->getPassworduser());
				$result = $this->getAuthService()->authenticate();
				if ($result->isValid()) {
					$success = true;
				}
			}
		}
		return $success;
	}

	public function getNameGender($gender)
	{
		switch ($gender) {
			case "M":
				return 'M';
				break;
			case "MISS":
				return 'Mlle';
				break;
			case "Mme":
				return 'Mme';
				break;
			case "MR":
				return 'M';
				break;
			case "MRS":
				return 'Mme';
				break;
			case "Mr.":
				return 'M';
				break;
			case "Ms.":
				return 'Mme';
				break;
			case "Mrs.":
				return 'Mlle';
				break;
			case "Dr.":
				return 'Dr';
				break;
			case "Prof.":
				return 'Prof';
				break;
			case "OTHER":
				return '';
				break;
		}
	}

	public function droitAction($id, $loggedUser)
	{
		if ($loggedUser->getRankuser() != 3) {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			if ($task->getAction() == $this::TACHE_TRANSFERT && $task->getExpertCode() != $loggedUser->getRepresentativecode())
				die(json_encode(['success' => false, 'message' => "<span class='alert alert-danger'>Vous n'avez plus le droit à modifier cette tache</span>"]));
			if ($task->getAction() != $this::TACHE_TRANSFERT && $task->getCommercialCode() != $loggedUser->getRepresentativecode())
				die(json_encode(['success' => false, 'message' => "<span class='alert alert-danger'>Vous n'avez pas le droit à modifier cette tache</sapn>"]));
		}
	}

	public function closeAutoTask($idTache, $idDevis = null, $msg = '', $statut = '', $idJob = null, $jobSubject = '')
	{
		$taches = null;
		$success = false;
		if ($idJob != null) {
			$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['idJob' => $idJob]);
			foreach ($taches as $t) {
				if ($jobSubject != null && $jobSubject != $t->getSujet()) {
					continue;
				}
				$data = [
					'ID' => $t->getId(),
					'Statut' => $statut != null ? $statut : $this::TACHE_TERMINE,
					'DateModification' => $statut != null ? null : new \DateTime(),
					//		'Commentaire'=>($t->getCommentaire()!=null?$t->getCommentaire()."\n":'') . $msg
				];
				$success = $this->manageTask($data);
				if ($msg != null && $success > 0) {
					$data_comment = array(
						"id" => 0,
						"date" => new \DateTime(),
						"content" => $msg,
						"user_name" => null,
						"customer" => $t->getIdCustomer(),
						"contact" => $t->getIdContact(),
						"user" => null,
						"tache" => $t,
						"devis" => $t->getIdDevis(),
						"job" => $t->getIdJob()
					);
					$comment = $this->manageTaskComment($data_comment);
				}
			}
		} elseif ($idDevis != null) {
			$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['idDevis' => $idDevis]);
			foreach ($taches as $t) {
				$data = [
					'ID' => $t->getId(),
					'Statut' => $statut != null ? $statut : $this::TACHE_TERMINE,
					'Sujet' => $statut == $this::TACHE_PLANIFIE ? 'Relance devis' : null,
					'DateModification' => $statut != null ? null : new \DateTime(),
					//		'Commentaire'=>($t->getCommentaire()!=null?$t->getCommentaire()."\n":'') . $msg
				];
				$success = $this->manageTask($data);
				if ($msg != null && $success > 0) {
					$data_comment = array(
						"id" => 0,
						"date" => new \DateTime(),
						"content" => $msg,
						"user_name" => null,
						"customer" => $t->getIdCustomer(),
						"contact" => $t->getIdContact(),
						"user" => null,
						"tache" => $t,
						"devis" => $t->getIdDevis(),
						"job" => $t->getIdJob()
					);
					$comment = $this->manageTaskComment($data_comment);
				}
			}
		} else {
			$t = $this->getEntityManager()->find('Admin\Entity\HdTache', $idTache);
			$data = [
				'ID' => $idTache,
				'Statut' => $statut != null ? $statut : $this::TACHE_TERMINE,
				'DateModification' => $statut != null ? null : new \DateTime(),
				//			'Commentaire'=>($t->getCommentaire()!=null?$t->getCommentaire()."\n":'') . $msg
			];
			$success = $this->manageTask($data);
			if ($msg != null && $success > 0) {
				$data_comment = array(
					"id" => 0,
					"date" => new \DateTime(),
					"content" => $msg,
					"user_name" => null,
					"customer" => $t->getIdCustomer(),
					"contact" => $t->getIdContact(),
					"user" => null,
					"tache" => $t,
					"devis" => $t->getIdDevis(),
					"job" => $t->getIdJob()
				);
				$comment = $this->manageTaskComment($data_comment);
			}
		}
		return $success;
	}

	public function createAutoTaskEcatalogue($type, $sujet, $desc, $idCustomer, $idContact, $phone)
	{

		$dt = new \DateTime();
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);

		$customer = $contact = $commercialCode = $commercial = null;
		$q = null;
		$statut = $this::TACHE_PLANIFIE;

		if ($idCustomer > 0 && $idContact > 0) {
			$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $idCustomer);
			$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $idContact);
			$phone = '0212154214';
			$representative = $this->getRepresentative($customer->getRepresentative());
			$commercial = explode(' ', $representative->getRepresentativename())[0];
			$commercialCode = $customer->getRepresentative();
		} else {

			$tabCodeRepresentatives = $this->getRepresentativesForTasks();

			//error_log(print_r($tabCodeRepresentatives,true));

			$lastCodeRep = $this->getLastTaskCodeRepresentative($sujet);
			//$lastCodeRep=92;

			if ($lastCodeRep == 0) {
				$commercialCode = $tabCodeRepresentatives[0];
			} else if ($lastCodeRep > 0) {
				$key = array_search($lastCodeRep, $tabCodeRepresentatives);
				$commercialCode = $this->get_next_value($tabCodeRepresentatives, $key);
			}


			$rep = $this->getRepresentative($commercialCode);
			$commercial = ($rep != null) ? $rep->getRepresentativename() : '';
		}

		$data = [
			'ID' => 0,
			'Statut' => $statut,
			'Type' => $type,
			'Source' => $this::TACHE_AUTO,
			'Action' => $this::TACHE_TACHE,
			'Sujet' => $sujet,
			'Date' => $dateDebut,
			'DateCreation' => $dt,
			'Client' => $customer,
			'Contact' => $contact,
			'Phone' => $phone,
			'Descriptif' => $desc,
			'CommercialCode' => $commercialCode,
			'CommercialName' => $commercial,

		];
		error_log(print_r($data, true));
		$idTache = $this->manageTask($data);

		return $idTache;
	}
	
	public function createAutoTask($type, $sujet, $idDevis, $firstContact = false, $idCustomer = 0)
	{
		$dt = new \DateTime();
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);
		$customer = $contact = $phone = $commercialCode = $commercial = '';
		$q = null;
		$statut = $this::TACHE_PLANIFIE;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where("t.type = :type")->setParameter('type', $type)->andWhere('t.sujet = :sujet')->setParameter('sujet', "%$sujet%")
			->andWhere('t.idDevis = :idDevis')->setParameter('idDevis', $idDevis); //->andWhere ( 't.statut != :statut' )->setParameter ( 'statut', $this::TACHE_TERMINE );
		$tasks = $qb->orderBy('t.dateCreation', 'DESC')->getQuery()->getResult();
		if ($tasks == null) {
			if ($idDevis > 0) {
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $q->getIdfkclient());
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $q->getIdfkcontact());
				$phone = $q->getTelcontact() != null ? $q->getTelcontact() : $q->getMobilecontact();
				$representative = $this->getRepresentative($customer->getRepresentative());
				$commercial = explode(' ', $representative->getRepresentativename())[0]; //$q->getCommercialname()
				$commercialCode = $customer->getRepresentative(); //$q->getCommercialcode();
				$statut = $q->getQuotestatus() == 'Enregistré' && !$firstContact ? $this::TACHE_ENCOURS : $this::TACHE_PLANIFIE;
			} elseif ($idCustomer > 0) {
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $idCustomer);
				$contacts = $this->getEntityManager()->getRepository('Admin\Entity\Contact')->findBy(['customerid' => $idCustomer], ['isfirst' => 'DESC']);
				$contact = $contacts != null ? $contacts[0] : null;
				$phone = $contacts != null ? $contacts[0]->getPhone() : $customer->getPhone();
				$representative = $this->getRepresentative($customer->getRepresentative());
				$commercial = explode(' ', $representative->getRepresentativename())[0];
				$commercialCode = $customer->getRepresentative();
			}
			$data = [
				'ID' => 0,
				'Statut' => $statut,
				'Type' => $type,
				'Source' => $this::TACHE_AUTO,
				'Action' => $this::TACHE_TACHE,
				'Sujet' => $sujet,
				'Date' => $dateDebut,
				'DateCreation' => $dt,
				'Client' => $customer,
				'Contact' => $contact,
				'Phone' => $phone,
				'CommercialCode' => $commercialCode,
				'CommercialName' => $commercial,
				'Devis' => $firstContact ? null : $q,
			];
			$this->manageTask($data);
		} else {
			$qbt = $this->getEntityManager()->createQueryBuilder();
			$qbt->select('t')->from('Admin\Entity\HdTache', 't')->where("t.type = :type")->setParameter('type', $type)->andWhere('t.sujet = :sujet')->setParameter('sujet', "%$sujet%")
				->andWhere('t.idDevis = :idDevis')->setParameter('idDevis', $idDevis)->andWhere('t.statut != :statut')->setParameter('statut', $this::TACHE_TERMINE);
			$findTasks = $qb->orderBy('t.dateCreation', 'DESC')->getQuery()->getResult();
			if ($findTasks == null) {
				$data = [
					'ID' => $tasks[0]->getId(),
					'Statut' => $this::TACHE_PLANIFIE,
					'Sujet' => $sujet,
					'Date' => $dateDebut,
				];
				$this->manageTask($data);
			}
		}
	}

	public function manageTaskReport($data)
	{
		$rt = new HdTacheReport();

		$t = $this->getEntityManager()->find('Admin\Entity\HdTache', $data['ID']);
		try {
			(isset($data['Date'])) ? $rt->setDateReport($data['Date']) : '';
			(isset($data['Motif'])) ? $rt->setMotif($data['Motif']) : '';
			$rt->setDateTache($t->getDateDebut());
			$rt->setIdTache($t);

			$this->getEntityManager()->persist($rt);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			// var_dump ( $e->getMessage () );
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageTask($data)
	{
		$t = new HdTache();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdTache', $data['ID']);
		try {
			//		if($t->getStatut()!=$this::TACHE_TERMINE){
			(isset($data['Statut'])) ? $t->setStatut($data['Statut']) : '';
			(isset($data['Date'])) ? $t->setDateDebut($data['Date']) : '';
			//		}
			(isset($data['Type'])) ? $t->setType($data['Type']) : '';
			(isset($data['Source'])) ? $t->setSource($data['Source']) : '';
			(isset($data['Action'])) ? $t->setAction($data['Action']) : '';
			(isset($data['Sujet'])) ? $t->setSujet($data['Sujet']) : '';
			(isset($data['DateCreation'])) ? $t->setDateCreation($data['DateCreation']) : '';
			(isset($data['DateModification'])) ? $t->setDateModification($data['DateModification']) : '';
			(isset($data['DateEcheance']) && $data['DateEcheance'] != null) ? $t->setDateEcheance($data['DateEcheance']) : '';
			(isset($data['Client'])) ? $t->setIdCustomer($data['Client']) : '';
			(isset($data['Contact'])) ? $t->setIdContact($data['Contact']) : '';
			(isset($data['Frs'])) ? $t->setIdSupplier($data['Frs']) : '';
			(isset($data['Info_client'])) ? $t->setInfoCustomer($data['Info_client']) : '';
			(isset($data['Phone'])) ? $t->setPhone($data['Phone']) : '';
			(isset($data['CommercialCode'])) ? $t->setCommercialCode($data['CommercialCode']) : '';
			(isset($data['CommercialName'])) ? $t->setCommercialName($data['CommercialName']) : '';
			(isset($data['ExpertName'])) ? $t->setExpertName($data['ExpertName']) : '';
			(isset($data['ExpertCode'])) ? $t->setExpertCode($data['ExpertCode']) : '';
			(isset($data['Descriptif'])) ? $t->setDescriptif($data['Descriptif']) : '';
			(isset($data['Commentaire'])) ? $t->setCommentaire($data['Commentaire']) : '';
			(isset($data['CompteRendu'])) ? $t->setCompteRendu($data['CompteRendu']) : '';
			(isset($data['Devis'])) ? $t->setIdDevis($data['Devis']) : '';
			(isset($data['Job'])) ? $t->setIdJob($data['Job']) : '';

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			var_dump($e->getMessage());
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageTaskEvent($type, $sujet, $idTache, $idUser = 0, $idDevis = 0, $idJob = 0, $idCustomer = 0, $idContact = 0)
	{
		$t = new HdTacheEvent();
		$date = new \DateTime();
		try {
			$t->setType($type);
			$t->setDateEvent($date);
			$t->setSujet($sujet);
			$t->setIdTache($idTache);
			$t->setIdUser($idUser);
			$t->setIdDevis($idDevis);
			$t->setIdJob($idJob);
			$t->setIdCustomer($idCustomer);
			$t->setIdContact($idContact);

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
		} catch (Exception $e) {
		}
	}
	
	public function manageTaskComment($data)
	{
		$c = new HdTacheComment();
		if (isset($data['id']) && $data['id'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\HdTacheComment', $data['id']);
		$date = new \DateTime();
		try {
			$c->setCommentaire($data['content']);
			$c->setDateComment($data['date']);
			$c->setNameUser($data['user_name']);
			$c->setIdCustomer($data['customer']);
			$c->setIdContact($data['contact']);
			$c->setIdUser($data['user']);
			$c->setIdDevis($data['devis']);
			$c->setIdJob($data['job']);
			$c->setIdTache($data['tache']);

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$comment = $c;
		} catch (Exception $e) {
			$comment = null;
		}
		return $comment;
	}
	
	public function reportOldTasks()
	{
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where("t.dateDebut < :date1")->setParameter('date1', $date1)->andWhere('t.action IN (:action)')->setParameter('action', [
			$this::TACHE_TACHE,
			$this::TACHE_TRANSFERT
		])->andWhere('t.statut IN (:statut)')->setParameter('statut', [$this::TACHE_PLANIFIE, $this::TACHE_REPORTE, $this::TACHE_ENCOURS]);
		$tasks = $qb->getQuery()->getResult();
		foreach ($tasks as $t) {
			$dateTache = $t->getDateDebut();
			$statut = $t->getStatut() == $this::TACHE_ENCOURS ? $this::TACHE_ENCOURS : $this::TACHE_REPORTE;
			$motif = $t->getStatut() == $this::TACHE_ENCOURS ? 'Devis n\'est pas encore transmis au client' : 'Non prise en charge';
			$t->setStatut($statut);
			$t->setDateDebut($dateDebut);
			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();

			$rt = new HdTacheReport();
			$rt->setDateReport($dateDebut);
			$rt->setDateTache($dateTache);
			$rt->setMotif($motif);
			$rt->setIdTache($t);
			$this->getEntityManager()->persist($rt);
			$this->getEntityManager()->flush();
		}
	}
	
	public function MAJTypeCompte($id = 0)
	{
		if ($id > 0) {
			$customers[] = $this->getEntityManager()->find('Admin\Entity\Customer', $id);
		} else {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('c')->from('Admin\Entity\Customer', 'c')->where('c.typeclient != :frs')->setParameter('frs', 'Fournisseur')
				->andWhere("c.isglobalblocked = :isglobalblocked")->setParameter('isglobalblocked', 0);
			$customers = $qb->getQuery()->getResult();
		}
		$i = 0;
		foreach ($customers as $customer) {
			if ($customer->getTypeclient() != 'Fournisseur') {
				$i++;
				$typeClient = 'Suspect';
				$qb = $this->getEntityManager()->createQueryBuilder();
				$jobs = $qb->select('j')->from('Admin\Entity\Job', 'j')->where("j.customerid = :customerid")->setParameter('customerid', $customer->getIdcustomer())
					->andWhere("j.jobstatusid != :jobstatusid")->setParameter('jobstatusid', 7)->getQuery()->getResult();
				if ($jobs != null) {
					$typeClient = 'Client';
				} else {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$quotes = $qb->select('q')->from('Admin\Entity\HdQuote', 'q')->where("q.idfkclient = :idfkclient")->setParameter('idfkclient', $customer->getIdcustomer())
						->getQuery()->getResult();
					if ($quotes != null) {
						$typeClient = 'Prospect';
					}
				}
				//		$customer = new Customer();
				$customer->setTypeclient($typeClient);
				$customer->setIsglobalblocked(1);
				$this->getEntityManager()->persist($customer);
				$this->getEntityManager()->flush();
				//		var_dump($i);exit;
			}
		}
		//	var_dump($i);
	}
	
	public function MAJTacheRelance()
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$quotes = $qb->select('q')->from('Admin\Entity\HdQuote', 'q')->where("q.quotestatus IN (:etats)")->setParameter('etats', [$this::DEVIS_TRANSMIS, $this::DEVIS_ENREGISTRE])
			->getQuery()->getResult();
		//	var_dump(count($quotes));exit;
		foreach ($quotes as $q) {
			$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')
				->findBy(['idDevis' => $q->getId(), 'sujet' => 'Relance devis', 'statut' => $this::TACHE_TERMINE], ['id' => 'DESC']);

			if ($taches != null) {
				$qbtsk = $this->getEntityManager()->createQueryBuilder();
				$tacheRelance = $qbtsk->select('t')->from('Admin\Entity\HdTache', 't')->where("t.sujet LIKE :sujet")->setParameter('sujet', 'Relance devis')
					->andWhere("t.statut IN (:statut)")->setParameter('statut', [$this::TACHE_PLANIFIE, $this::TACHE_REPORTE])
					->andWhere("t.idCustomer = :idCustomer")->setParameter('idCustomer', $taches[0]->getIdCustomer()->getIdcustomer())
					->andWhere("t.source != :source")->setParameter('source', $this::TACHE_AUTO)->getQuery()->getResult();
				//->andWhere ( "t.idDevis IS NULL" )
				//			var_dump($taches[0]->getId().'  --  '.count($tacheRelance));
				if ($tacheRelance == null) {
					$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
					$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);
					$data = [
						'ID' => $taches[0]->getId(),
						'Statut' => $this::TACHE_REPORTE,
						'Date' => $dateDebut,
					];
					//			var_dump($data);exit;
					$success = $this->manageTask($data);
					if ($success > 0) {
						$data_comment = array(
							"id" => 0,
							"date" => new \DateTime(),
							"content" => 'Après vérification, le statut de la tâche est changé de "terminé" vers "reporté" car le devis n\'est pas encore validé',
							"user_name" => null,
							"user" => null,
							"customer" => null,
							"contact" => null,
							"tache" => $taches[0],
							"devis" => $q,
							"job" => null
						);
						$comment = $this->manageTaskComment($data_comment);
					}
				}
			}
			//MAJ quand le client de la tache est different de celui du devis
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$quotes = $qb->select('q')->from('Admin\Entity\HdQuote', 'q')
			->getQuery()->getResult();
		//	var_dump(count($quotes));exit;
		foreach ($quotes as $q) {
			$tachesD = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['idDevis' => $q->getId()]);
			foreach ($tachesD as $t) {
				if ($t->getIdCustomer() != null && $q->getIdfkclient() != $t->getIdCustomer()->getIdcustomer()) {
					$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $q->getIdfkclient());
					$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $q->getIdfkcontact());
					$phone = $q->getTelcontact() != null ? $q->getTelcontact() : $q->getMobilecontact();
					$data = [
						'ID' => $t->getId(),
						'Client' => $customer,
						'Contact' => $contact,
						'Phone' => $phone,
					];
					$this->manageTask($data);
				}
			}
		}
	}
	
	public function aucunContact($nbMonth = 2)
	{
		$dt = date('Y-m-d 00:00:00', strtotime('-' . $nbMonth . ' months'));
		$ids = [];
		$qb = $this->getEntityManager()->createQueryBuilder();
		$quotes = $qb->select('q')->from('Admin\Entity\HdQuote', 'q')->where("q.dateupdatequote > :date")->setParameter('date', $dt) //->groupBy('q.idfkclient')
			->getQuery()->getResult();
		//		var_dump($dt,count($quotes));
		foreach ($quotes as $q) {
			if (!in_array($q->getIdfkclient(), $ids)) {
				$ids[] = $q->getIdfkclient();
			}
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$jobs = $qb->select('q')->from('Admin\Entity\Job', 'q')->where("q.date > :date")->setParameter('date', $dt) //->groupBy('q.customerid')
			->getQuery()->getResult();
		//		var_dump(count($ids),count($jobs));
		foreach ($jobs as $q) {
			if (!in_array($q->getCustomerid(), $ids)) {
				$ids[] = $q->getCustomerid();
			}
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$taches = $qb->select('q')->from('Admin\Entity\HdTache', 'q')->where("q.dateDebut > :date")->setParameter('date', $dt) //->groupBy('q.idCustomer')
			->getQuery()->getResult();
		//		var_dump(count($ids),count($taches));
		foreach ($taches as $q) {
			if ($q->getIdCustomer() != null && !in_array($q->getIdCustomer()->getIdcustomer(), $ids)) {
				$ids[] = $q->getIdCustomer()->getIdcustomer();
			}
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$result = $qb->select('q')->from('Admin\Entity\HdQuote', 'q')->where("q.idfkclient NOT IN (:ids)")->setParameter('ids', $ids)->groupBy('q.idfkclient')
			->getQuery()->getResult();
		//		var_dump(count($result),count($ids));
		foreach ($result as $r) {
			$this->createAutoTask($this::TACHE_APPEL, 'Aucun contact depuis 2 mois', $r->getId(), true);
		}
	}
	
	public function tacheRelanceBAT($nbDay = 1)
	{
		$dt = date('Y-m-d H:i:s', strtotime('-' . $nbDay . ' days'));
		//	$dt = new \DateTime ();
		$date = (new \DateTime())->format("Y-m-d 00:00:00");
		$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date);
		$jobs = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy([
			'jobstatusid' => 1, 'jobstatesid' => [4, 3, 1], 'isactiveCmd' => 1
		]);

		foreach ($jobs as $j) {
			$relanceBAT = false;
			$sujet = 'Relance BAT';
			if ($j->getJobstatesid()->getCode() == 'BAT_AEL')
				$sujet = "BAT en AEL"; //attente d'élément
			elseif ($j->getJobstatesid()->getCode() == 'BAT_RET')
				$sujet = "BAT refusé"; //attente d'élément
			$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['idJob' => $j->getIdjob(), 'sujet' => $sujet]);
			//	var_dump($j->getIdjob(),$sujet,count($taches));exit;
			//		var_dump(count($jobs),$j->getDate()->format ( "Y-m-d 00:00:00" )<$dt,$j->getDate(),$dt);exit;
			if ($taches == null) {
				$events = $this->getEntityManager()->getRepository('Admin\Entity\HdEvents')->findBy(['idjob' => $j->getIdjob(), 'typeevent' => 'RECEPTIONNE_ELL_BAT'], ['dateevent' => 'DESC']);
				//		if($events != null){
				//			var_dump($j->getIdjob(),$events[0]->getDateevent(),$dt,$events[0]->getDateevent()->format('Y-m-d H:i:s')<$dt);//exit;
				if ($events != null && $events[0]->getDateevent() != null && $events[0]->getDateevent()->format('Y-m-d H:i:s') < $dt) {
					$relanceBAT = true;
				}
				if ($j->getDate()->format("Y-m-d 00:00:00") < $dt || $relanceBAT) {
					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $j->getIfkquote());
					$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
					$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
					$phone = $contact != null ? $contact->getPhone() : '';
					$commercial = explode(' ', $j->getCommercialname())[0];
					$commercialCode = $j->getCommercialcode();
					$statut = $this::TACHE_PLANIFIE;
					$type = $this::TACHE_RELANCE; //$this::TACHE_APPEL;

					$data = [
						'ID' => 0,
						'Statut' => $statut,
						'Type' => $type,
						'Source' => $this::TACHE_AUTO,
						'Action' => $this::TACHE_TACHE,
						'Sujet' => $sujet,
						'Date' => $dateDebut,
						'DateCreation' => new \DateTime(), //$dt,
						'Client' => $customer,
						'Contact' => $contact,
						'Phone' => $phone,
						'CommercialCode' => $commercialCode,
						'CommercialName' => $commercial,
						'Devis' => $q,
						'Job' => $j,
					];
					$this->manageTask($data); //exit;
				}
				//			}
			} else {
				$type = $this::TACHE_RELANCE;
				$data = [
					'ID' => $taches[0]->getId(),
					'Type' => $type,
					'Sujet' => $sujet
				];
				$this->manageTask($data);
			}
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$result = $qb->select('t')->from('Admin\Entity\HdTache', 't')->where("t.idJob is NOT NULL")->andWhere("t.statut IN (:statuts)")
			->setParameter('statuts', [$this::TACHE_PLANIFIE, $this::TACHE_REPORTE])->getQuery()->getResult();
		foreach ($result as $t) {
			//		var_dump($t->getId().'  --  '.$t->getIdJob()->getJobnumber().'  --  '.$t->getIdJob()->getJobstatesid()->getId());
			if ($t->getIdJob()->getJobstatesid()->getId() == 2) {
				$this->closeAutoTask($t->getId(), null, 'BAT validé');
			}
		}
	}
	
	public function manageEvents(array $data)
	{
		$ev = new HdEvents();
		if (isset($data['ID']) && $data['ID'] > 0)
			$ev = $this->getEntityManager()->find('Admin\Entity\HdEvents', $data['ID']);
		try {
			(isset($data['EVENT_TYPE'])) ? $ev->setTypeevent($data['EVENT_TYPE']) : '';
			(isset($data['EVENT_DATE'])) ? $ev->setDateevent($data['EVENT_DATE']) : '';
			(isset($data['EVENT_ID_JOB'])) ? $ev->setIdjob($data['EVENT_ID_JOB']) : '';
			(isset($data['EVENT_CONTENT'])) ? $ev->setContentevent($data['EVENT_CONTENT']) : '';
			(isset($data['EVENT_COMMENT'])) ? $ev->setComment($data['EVENT_COMMENT']) : '';
			(isset($data['EVENT_ID_USER'])) ? $ev->setIduser($data['EVENT_ID_USER']) : '';
			(isset($data['EVENT_ID_DEVIS'])) ? $ev->setIddevis($data['EVENT_ID_DEVIS']) : '';
			(isset($data['EVENT_ID_CUSTOMER'])) ? $ev->setIdcustomer($data['EVENT_ID_CUSTOMER']) : '';
			(isset($data['EVENT_TXT_CODE_REFUS'])) ? $ev->setTxtcoderefus($data['EVENT_TXT_CODE_REFUS']) : '';

			$this->getEntityManager()->persist($ev);
			$this->getEntityManager()->flush();
			$tools_id = $ev->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageHdBonLivraison(array $data)
	{
		$bonliv = new HdBonLivraison();
		if (isset($data['ID']) && $data['ID'] > 0)
			$bonliv = $this->getEntityManager()->find('Admin\Entity\HdBonLivraison', $data['ID']);
		try {
			(isset($data['QUANTITELIVRAIS'])) ? $bonliv->setQuantitelivrais($data['QUANTITELIVRAIS']) : '';
			(isset($data['DESCRIPTION'])) ? $bonliv->setDescription($data['DESCRIPTION']) : '';
			(isset($data['ETATBL'])) ? $bonliv->setEtatbl($data['ETATBL']) : '';
			(isset($data['Numbonlivraison'])) ? $bonliv->setNumbonlivraison($data['Numbonlivraison']) : '';

			(isset($data['datecreation'])) ? $bonliv->setDatecreation($data['datecreation']) : '';
			(isset($data['dateedition'])) ? $bonliv->setDateedition($data['dateedition']) : '';
			(isset($data['pathbon'])) ? $bonliv->setPathbon($data['pathbon']) : '';

			(isset($data['contact'])) ? $bonliv->setIdContact($data['contact']) : '';
			(isset($data['supplier'])) ? $bonliv->setIdfksupplier($data['supplier']) : '';
			(isset($data['Adresse'])) ? $bonliv->setAdresse($data['Adresse']) : '';
			$this->getEntityManager()->persist($bonliv);
			$this->getEntityManager()->flush();
			$tools_id = $bonliv;
		} catch (Exception $e) {
			error_log($e->getMessage());
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageNotifications(array $data)
	{
		$n = new HdNotification();
		if (isset($data['ID']) && $data['ID'] > 0)
			$n = $this->getEntityManager()->find('Admin\Entity\HdNotification', $data['ID']);
		try {
			(isset($data['NOTIF_DATE'])) ? $n->setDatenotification($data['NOTIF_DATE']) : '';
			(isset($data['NOTIF_TYPE'])) ? $n->setTypenotification($data['NOTIF_TYPE']) : '';
			(isset($data['NOTIF_TEXT'])) ? $n->setTextnotification($data['NOTIF_TEXT']) : '';
			(isset($data['NOTIF_ID_QUOTE'])) ? $n->setIdfkquote($data['NOTIF_ID_QUOTE']) : '';
			(isset($data['NOTIF_ID_JOB'])) ? $n->setIdjob($data['NOTIF_ID_JOB']) : '';

			$this->getEntityManager()->persist($n);
			$this->getEntityManager()->flush();
			$tools_id = $n->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageNotificationsUsers(array $data)
	{
		$n = new HdNotifUser();
		if (isset($data['ID']) && $data['ID'] > 0)
			$n = $this->getEntityManager()->find('Admin\Entity\HdNotifUser', $data['ID']);
		try {
			(isset($data['NOTIF_USER'])) ? $n->setIdfkuser($data['NOTIF_USER']) : '';
			(isset($data['NOTIF_FKID'])) ? $n->setIdfknotification($data['NOTIF_FKID']) : '';
			(isset($data['NOTIF_IS_READ'])) ? $n->setIsread($data['NOTIF_IS_READ']) : '';

			$this->getEntityManager()->persist($n);
			$this->getEntityManager()->flush();
			$tools_id = $n->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function addNotifUsers($idNotif, $ranks = array(), $idFrs = 0, $idClient = 0)
	{
		$success = false;
		if ($idNotif > 0) {
			$notif = $this->getEntityManager()->find('Admin\Entity\HdNotification', $idNotif);
			$idsUsers = array();

			if ($idFrs > 0) {
				// Chercher idUser
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'u.iduser'
				))->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
				$res = $qb->getQuery()->getResult();
				if (count($res)) {
					$idsUsers[] = $res[0]['iduser'];
				}
			}

			if (count($ranks) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'u.iduser'
				))->from('Admin\Entity\User', 'u')->where('u.rankuser IN (:ranks)')->setParameter('ranks', $ranks);
				$res1 = $qb->getQuery()->getResult();
				if (count($res1)) {
					foreach ($res1 as $ru) {
						$idsUsers[] = $ru['iduser'];
					}
				}
			}

			if ($idClient > 0) {
				// Chercher idUser
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'u.iduser'
				))->from('Admin\Entity\User', 'u')->where('u.idcustomer = :idcustomer')->setParameter('idcustomer', $idClient);
				$res = $qb->getQuery()->getResult();
				if (count($res)) {
					foreach ($res as $u) {
						$idsUsers[] = $u['iduser'];
					}
				}
			}

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'u.iduser'
			))->from('Admin\Entity\User', 'u')->where('u.iduser IN (:idsUser)')->setParameter('idsUser', $idsUsers);
			$results = $qb->getQuery()->getResult();

			// var_dump(count ( $results ));

			if (count($results)) {
				foreach ($results as $idUser) {
					$data_notif_users = array(
						'ID' => 0,
						'NOTIF_USER' => $idUser['iduser'],
						'NOTIF_FKID' => $notif,
						'NOTIF_IS_READ' => 0
					);
					// var_dump($data_notif_users);
					$tools_id = $this->manageNotificationsUsers($data_notif_users);
				}
			}
		}
		return $success;
	}
	
	public function MarquerNotifUserLu($idNotifUser)
	{
		$success = false;
		if ($idNotifUser) {
			$data_notif_users = array(
				'ID' => $idNotifUser,
				'NOTIF_IS_READ' => 1
			);
			$tools_id = $this->manageNotificationsUsers($data_notif_users);
			if ($tools_id > 0) {
				$success = true;
			}
		}
		return $success;
	}

	public function manageActionDemandeOffrePrixTools($idDevis, $idRfq, $idOffre, $typeAction, $isForcageOffrePrix = 0)
	{
		$success = false;

		if ($typeAction != null && $idDevis > 0) {
			$authenticationService = new AuthenticationService();
			$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
			$loggedUser = $authenticationService->getIdentity();

			$configs = $this->getController()->getServiceLocator()->get('config');
			// Les emails ADMIN
			$admin1_mail = $configs['mail_config']['admin1_mail'];
			$admin2_mail = $configs['mail_config']['admin2_mail'];
			// Les emails DEV
			$dev1_mail = $configs['mail_config']['dev1_mail'];
			$dev2_mail = $configs['mail_config']['dev2_mail'];
			$dev3_mail = $configs['mail_config']['dev3_mail'];
			// Les emails fab,pao,support
			$fab_mail = $configs['mail_config']['fab_mail'];
			$pao_mail = $configs['mail_config']['pao_mail'];
			$support_mail = $configs['mail_config']['support_mail'];

			// Infos ste
			$company_name = $configs['site_config']['name'];
			$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
			$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
			$company_tel = $configs['site_config']['tel'];
			$company_gerant = $configs['site_config']['gerant'];

			/**
			 * REFUSER OFFRE DE PRIX
			**/

			if ($typeAction == 'RETENIR') {
				if ($idRfq) {
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
					if ($rfq) {
						$s = $rfq->getIdfksupplier();
						// $rfq=new HdRfq();
						$data_devis = array(
							"ID" => $idDevis,
							"DEVIS_PRIX_FOURNISSEUR" => ($rfq->getIdfkoffreprix()) ? $rfq->getIdfkoffreprix()->getPrix() : 0,
							"DEVIS_FOURNISSEUR" => ($rfq->getIdfkoffreprix()) ? $rfq->getIdfksupplier() : null,
							"DEVIS_RFQ_RETENU" => $rfq->getIdRfq()
						);
						$tools_id_devis = $this->manageQuote($data_devis);
						if ($tools_id_devis > 0) {

							if ($rfq->getIdfkoffreprix() != null && $rfq->getIdfkoffreprix()->getId()) {
								$offre = $rfq->getIdfkoffreprix();
								$offre->setEtatoffreprix('Retenue');
								$this->getEntityManager()->persist($offre);
								$this->getEntityManager()->flush();

								// ENREGISTRER UN EVENEMENT
								$prix = $offre->getPrix();
								$delai = $offre->getLivraison();

								$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
								$typeEvent = 'OFFRE_PRIX_RETENUE';
								$contentEvent = 'Offre de prix n° ' . $idOffre . ' retenue par ' . $nameUser . '. Détails offre (Prix : ' . $prix . ', Délai : ' . $delai . ')';
								$data_event = array(
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime(),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_COMMENT' => $offre->getComment(),
									'EVENT_ID_DEVIS' => $idDevis,
									'EVENT_ID_USER' => $loggedUser->getIduser()
								);
								$tools_id_event = $this->manageEvents($data_event);
								// Email de notification
								$user = null;
								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
								$query = $qb->getQuery();
								$results = $query->getResult();
								if (count($results) > 0) {
									$user = $results[0];
								}

								if ($user) {
									$nameContact = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
									$mailContact = $user->getEmailuser();
									// Ignoration d email quand l offre prix retenue le frs ne reçoi pas notif demande gonzague le 04/11/2018
									$nameContact = '';
									$mailContact = '';

									$newBodyMail = '';
									$mail_subject = 'Offre de prix n° ' . $idOffre . ' accepté';
									$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
									$quoteNumber = $q->getQuotenumber();

									if ($isForcageOffrePrix == 1) {
										$datas_template = $this->getContentTemplateMail('OFFRE_PRIX_RETENUE_FORCAGE');
										$mail_subject = 'Attribution du devis n° ' . $quoteNumber;
										$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									} else {
										$datas_template = $this->getContentTemplateMail('OFFRE_PRIX_RETENUE');
										$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									}
									if (count($datas_template) > 0) {
										$templateHtmlMail = $datas_template["contentEmail"];
										$keyword = array(
											"{header_mail_img}",
											"{titre}",
											"{nameContact}",
											($isForcageOffrePrix == 0) ? "{rfqNumber}" : '',
											($isForcageOffrePrix == 0) ? "{offreNumber}" : '',
											"{quoteTitle}",
											"{quoteNumber}",
											"{quantity}",
											"{prix}",
											"{delaiLivraison}",
											"{link_show_devis}",
											// "{comment}",
											($isForcageOffrePrix == 0) ? "{comment}" : '',
											"{commercial_name}",
											"{company_name}",
											"{company_adress_l_1}",
											"{company_adress_l_2}",
											"{company_tel}"
										);
										$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
										$commentAccept = ($offre->getComment() != '') ? $offre->getComment() : '--';
										$qte = $q->getQuantity();
										if ($q->getQuantityselect() > 0) {
											$qte = $q->getQuantityselect();
										} elseif ($q->getQuantityselect() == 'AUTRE') {
											$qte = $q->getQuantity();
										}
										$keyreplace = array(
											$datas_template["urlImage"],
											$mail_subject,
											$nameContact,
											($isForcageOffrePrix == 0) ? $rfq->getIdRfq() : '',
											($isForcageOffrePrix == 0) ? $idOffre : '',
											$q->getQuotetitle(),
											$quoteNumber,
											$qte . ' ex',
											$prix,
											$delai . ' jours',
											$this->generateLinksDevisTools($q->getId(), 3, 'FRS', $s->getId()),
											($isForcageOffrePrix == 0) ? $commentAccept : '',
											$commercial_name,
											$company_name,
											$company_adress_l_1,
											$company_adress_l_2,
											$company_tel
										);
										$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
										if (isset($newBodyMail) && !empty($newBodyMail)) {

											$data = array(
												'body_mail' => $newBodyMail,
												'title_mail' => $mail_subject
											);

											$mail_to_array = array();
											if (isset($mailContact) && !empty($mailContact)) {
												$mail_to_array = array(
													$mailContact
												);
											}

											$mail_bcc_array = array(
												$dev1_mail,
												$dev2_mail,
												$dev3_mail
											);

											/**
											 * RECUPERER LA CONFIGURATION TEMPLATE
											 */
											$idTemplateMail = $datas_template["id"];
											$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

											// Concernant Fournisseur je récupère tous les users fournisseur
											if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {
												$qb = $this->getEntityManager()->createQueryBuilder();
												$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
												$query = $qb->getQuery();
												$results = $query->getResult();
												if (count($results) > 0) {
													foreach ($results as $userFrs) {
														if ($userFrs->getIdcontactsupplier() > 0) {
															// je cherche les codes types de contact;
															$code_exist = 0;
															// new Hdcontacthastype();
															$qb = $this->getEntityManager()->createQueryBuilder();
															$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
															$query = $qb->getQuery();
															$types = $query->getResult();
															if (count($types) > 0) {
																foreach ($types as $t) {
																	if ($t->getIdtype() > 0) {
																		$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
																		if ($tc != null) {
																			if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																				$code_exist++;
																			}
																		}
																	}
																}
															}

															if ($code_exist > 0) {
																$mail_to_array[] = $userFrs->getEmailuser();
															}
														}
													}
												}
											}

											// concernant HD
											if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
												foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
													if (!in_array($typeContact, array(
														'CHARGE AFFAIRE',
														'DEVISEUR'
													))) {
														$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
													} else {
														// Cas deviseur
														if ($typeContact == 'DEVISEUR') {
															if ($q->getIdfkuser() > 0) {
																$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
																if ($user->getEmailuser() != '') {
																	$mail_bcc_array[] = $user->getEmailuser();
																}
															}
														}
														// Cas chargé d'affaire
														if ($typeContact == 'CHARGE AFFAIRE') {
															if ($q->getCommercialcode() > 0) {
																$representative = $this->getRepresentative($q->getCommercialcode());
																if ($representative->getRepresentativemail() != '') {
																	$mail_bcc_array[] = $representative->getRepresentativemail();
																}
															}
														}
													}
												}
											}
											$mail_to_array = array_unique($mail_to_array);
											$mail_bcc_array = array_unique($mail_bcc_array);
											// var_dump($mail_to_array);
											// var_dump($mail_bcc_array);
											// die();
											$template = 'template_mail';

											if (count($mail_to_array) > 0) {
												$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);

												// STOCKER LE MAIL HD_HISTORY_MAIL
												$template_name = $datas_template["nameEmail"];
												$content_mail = $contentEvent;
												$data_history_mail = array(
													'from_mail' => $from_mail,
													'type_mail' => $typeEvent,
													'Content_mail' => $content_mail,
													'IdJob' => null,
													'IdBat' => null,
													'IdDevis' => $idDevis,
													'Subject_mail' => $mail_subject,
													'SendDate' => new \DateTime(),
													'SendState' => ($success) ? 1 : 0,
													'BccMail' => implode(",", $mail_bcc_array),
													'RecipientMail' => implode(",", $mail_to_array),
													'TemplateName' => $template_name
												);
												$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
											}
										}
									}
								}

								// Si une offre est retenue, il faut passer les autres offre en "non Retenu" et empecher l'ajout de nouveaux fournisseur.
								$idSupplier = $rfq->getIdfksupplier()->getId();
								$idRfq = $rfq->getIdRfq();
								$idOffrePrixRetenu = $rfq->getIdfkoffreprix()->getId();
								// error_log('OFFRE RETENUE =>'.print_r($idOffrePrixRetenu,true));
								if ($idSupplier > 0 && $idRfq > 0 && $idOffrePrixRetenu > 0) {
									// 1- charger tous les demandes de prix du devis
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
									$rfqs = $qb->getQuery()->getResult();
									$tabs_idsrfqs = array();
									if (count($rfqs) > 0) {
										foreach ($rfqs as $d) {
											$tabs_idsrfqs[] = $d->getIdRfq();
											// Changer etat de la demande a Terminé

											$data_rfq_t = array(
												'ID' => $d->getIdRfq(),
												'RFQ_ETAT_DEMANDE' => 'Terminé'
											);
											$tr_id = $this->manageRfq($data_rfq_t);

											// $d->setEtatdemande ( 'Terminé' );
											// $this->getEntityManager ()->persist ( $d );
											// $this->getEntityManager ()->flush ();
										}
									}
									// 2- charger tous les offres de prix liée aux demandes
									if (count($tabs_idsrfqs) > 0) {
										// error_log('RFQS =>'.print_r($tabs_idsrfqs,true));
										$qb = $this->getEntityManager()->createQueryBuilder();
										$qb->select('o')->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq IN (:IDS_RFQ)')->andWhere('o.id NOT IN (:id)')->setParameter('IDS_RFQ', $tabs_idsrfqs)->setParameter('id', array(
											$idOffrePrixRetenu
										));
										$rs_offres = $qb->getQuery()->getResult();
										if (count($rs_offres) > 0) {
											foreach ($rs_offres as $o) {
												// error_log('OFFRES =>'.print_r($o->getId(),true));
												// 3 - On mets à jour les états des offres de prix a 'Non retenue'
												$o->setEtatoffreprix('Non retenue');
												$this->getEntityManager()->persist($o);
												$this->getEntityManager()->flush();
											}
										}
										// Si une offre est retenue et qu'il existe des fournisseurs n'ayant pas répondu il faut interdire les actions sur ce frs et dans le profil frs aussi.
										// cette ligne doit passé en "demande annulée".
										foreach ($tabs_idsrfqs as $r_id) {
											$qb = $this->getEntityManager()->createQueryBuilder();
											$qb->select('o.id')->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq = :ID_RFQ')->setParameter('ID_RFQ', $r_id);
											$rs_ids_offres = $qb->getQuery()->getResult();
											if (count($rs_ids_offres) < 1) {
												$data_rfq = array(
													'ID' => $r_id,
													'RFQ_ETAT_DEMANDE' => 'Annulée'
												);
												$t_id = $this->manageRfq($data_rfq);
											}
										}
									}
								}
								//Si offre retenue il faut mettre a jour les Pa dans table hd_qtes_vars from hd_offres_qtes_vars
								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('r')->from('Admin\Entity\HdOffresQtesVars', 'r')
									->where('r.idoffreprix = :idoffreprix')->setParameter('idoffreprix', $idOffrePrixRetenu)
									->orderBy('r.qte', 'ASC');
								$rs_oQtesVars = $qb->getQuery()->getResult();
								if (count($rs_oQtesVars) > 0) {
									foreach ($rs_oQtesVars as $ro) {
										//$ro=new HdOffresQtesVars();
										$data_qv = array(
											"ID" => $ro->getIdqtevar(),
											"pa" => $ro->getPa(),

										);
										$tools_idq = $this->manageQteVar($data_qv);
									}
								}
							}

							$success = true;
						}
					}
				}
			} elseif ($typeAction == 'REFUSER') {
				if ($idOffre > 0) {
					$offre = $this->getEntityManager()->find('Admin\Entity\HdOffrePrix', $idOffre);
					$offre->setEtatoffreprix('Refusé');
					$this->getEntityManager()->persist($offre);
					$this->getEntityManager()->flush();
					$success = true;

					// Email de notification
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
					if ($rfq) {
						$s = $rfq->getIdfksupplier();
						$user = null;
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
						$query = $qb->getQuery();
						$results = $query->getResult();
						if (count($results) > 0) {
							$user = $results[0];
						}
						if ($user) {

							$nameContact = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
							$mailContact = $user->getEmailuser();
							// Ignoration d email quand l offre prix refuser le frs ne reçoi pas notif demande gonzague le 04/11/2018
							$nameContact = '';
							$mailContact = '';

							$newBodyMail = '';
							$mail_subject = 'Offre de prix n° ' . $idOffre . ' refusé';
							$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
							$quoteNumber = $q->getQuotenumber();
							$prix = $offre->getPrix();
							$delai = $offre->getLivraison();

							$datas_template = $this->getContentTemplateMail('REFUS_OFFRE_PRIX');
							if (count($datas_template) > 0) {
								$templateHtmlMail = $datas_template["contentEmail"];
								$keyword = array(
									"{header_mail_img}",
									"{titre}",
									"{nameContact}",
									"{rfqNumber}",
									"{offreNumber}",
									"{quoteTitle}",
									"{quoteNumber}",
									"{quantity}",
									"{prix}",
									"{delaiLivraison}",
									"{link_show_devis}",
									"{typeRefus}",
									"{comment}",
									"{commercial_name}",
									"{company_name}",
									"{company_adress_l_1}",
									"{company_adress_l_2}",
									"{company_tel}"
								);
								$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;

								$codeRefus = $offre->getTxtcoderefus();
								$typeRefus = '--';
								if ($codeRefus != '') {
									$typeRefus = $this->getTypeRefusQuoteByCode($codeRefus);
								}
								$commentRefus = ($offre->getComment() != '') ? $offre->getComment() : '--';
								$qte = $q->getQuantity();
								if ($q->getQuantityselect() > 0) {
									$qte = $q->getQuantityselect();
								} elseif ($q->getQuantityselect() == 'AUTRE') {
									$qte = $q->getQuantity();
								}
								$keyreplace = array(
									$datas_template["urlImage"],
									$mail_subject,
									$nameContact,
									$rfq->getIdRfq(),
									$idOffre,
									$q->getQuotetitle(),
									$quoteNumber,
									$qte . ' ex',
									$prix,
									$delai . ' jours',
									$this->generateLinksDevisTools($q->getId(), 3, 'FRS', $s->getId()),

									$typeRefus,
									$commentRefus,

									$commercial_name,
									$company_name,
									$company_adress_l_1,
									$company_adress_l_2,
									$company_tel
								);
								$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
								if (isset($newBodyMail) && !empty($newBodyMail)) {

									$data = array(
										'body_mail' => $newBodyMail,
										'title_mail' => $mail_subject
									);

									$mail_to_array = array();
									if (isset($mailContact) && !empty($mailContact)) {
										$mail_to_array = array(
											$mailContact
										);
									}

									$mail_bcc_array = array(
										$dev1_mail,
										$dev2_mail,
										$dev3_mail
									);

									/**
									 * RECUPERER LA CONFIGURATION TEMPLATE
									 */
									$idTemplateMail = $datas_template["id"];
									$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

									// Concernant Fournisseur je récupère tous les users fournisseur
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {
										$qb = $this->getEntityManager()->createQueryBuilder();
										$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
										$query = $qb->getQuery();
										$results = $query->getResult();
										if (count($results) > 0) {
											foreach ($results as $userFrs) {
												if ($userFrs->getIdcontactsupplier() > 0) {
													// je cherche les codes types de contact;
													$code_exist = 0;
													// new Hdcontacthastype();
													$qb = $this->getEntityManager()->createQueryBuilder();
													$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
													$query = $qb->getQuery();
													$types = $query->getResult();
													if (count($types) > 0) {
														foreach ($types as $t) {
															if ($t->getIdtype() > 0) {
																$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
																if ($tc != null) {
																	if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																		$code_exist++;
																	}
																}
															}
														}
													}

													if ($code_exist > 0) {
														$mail_to_array[] = $userFrs->getEmailuser();
													}
												}
											}
										}
									}

									// concernant HD
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
										foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
											if (!in_array($typeContact, array(
												'CHARGE AFFAIRE',
												'DEVISEUR'
											))) {
												$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
											} else {
												// Cas deviseur
												if ($typeContact == 'DEVISEUR') {
													if ($q->getIdfkuser() > 0) {
														$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
														if ($user->getEmailuser() != '') {
															$mail_bcc_array[] = $user->getEmailuser();
														}
													}
												}
												// Cas chargé d'affaire
												if ($typeContact == 'CHARGE AFFAIRE') {
													if ($q->getCommercialcode() > 0) {
														$representative = $this->getRepresentative($q->getCommercialcode());
														if ($representative->getRepresentativemail() != '') {
															$mail_bcc_array[] = $representative->getRepresentativemail();
														}
													}
												}
											}
										}
									}
									$mail_to_array = array_unique($mail_to_array);
									$mail_bcc_array = array_unique($mail_bcc_array);

									// var_dump($mail_to_array);
									// var_dump($mail_bcc_array);
									// die();

									// ENREGISTRER UN EVENEMENT
									$prix = $offre->getPrix();
									$delai = $offre->getLivraison();

									$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
									$typeEvent = 'REFUS_OFFRE_PRIX';
									$contentEvent = 'Offre de prix n° ' . $idOffre . ' refusé par ' . $nameUser . '. Détails offre (Prix : ' . $prix . ', Délai : ' . $delai . ')';
									$data_event = array(
										'ID' => 0,
										'EVENT_TYPE' => $typeEvent,
										'EVENT_DATE' => new \DateTime(),
										'EVENT_CONTENT' => $contentEvent,
										'EVENT_COMMENT' => $offre->getComment(),
										'EVENT_TXT_CODE_REFUS' => $offre->getTxtcoderefus(),
										'EVENT_ID_DEVIS' => $idDevis,
										'EVENT_ID_USER' => $loggedUser->getIduser()
									);
									$tools_id_event = $this->manageEvents($data_event);

									$template = 'template_mail';
									$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
									if (count($mail_to_array) > 0) {
										$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
										// STOCKER LE MAIL HD_HISTORY_MAIL
										$template_name = $datas_template["nameEmail"];
										$content_mail = $contentEvent;
										$data_history_mail = array(
											'from_mail' => $from_mail,
											'type_mail' => $typeEvent,
											'Content_mail' => $content_mail,
											'IdJob' => null,
											'IdBat' => null,
											'IdDevis' => $idDevis,
											'Subject_mail' => $mail_subject,
											'SendDate' => new \DateTime(),
											'SendState' => ($success) ? 1 : 0,
											'BccMail' => implode(",", $mail_bcc_array),
											'RecipientMail' => implode(",", $mail_to_array),
											'TemplateName' => $template_name
										);
										$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
									}
								}
							}
						}
					}
				}
			} elseif ($typeAction == 'SUPPRIMER') {
				/**
				 * SUPPRIMER LA DEMANDE DE PRIX
				**/
				if ($idRfq > 0) {
					$error = 0;
					// 1-Supprimer tout les offres de prix
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('o')->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq = :ID_RFQ')->setParameter('ID_RFQ', $idRfq);
					$rs_ids_offres = $qb->getQuery()->getResult();
					if (count($rs_ids_offres) > 0) {
						foreach ($rs_ids_offres as $o) {
							try {
								$this->getEntityManager()->remove($o);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								$error++;
							}
						}
					}
					// Supprimer la demande
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
					$s = $rfq->getIdfksupplier();
					$nameFrs = $s->getName() . ' (' . $s->getCode() . ')';
					try {
						$this->getEntityManager()->remove($rfq);
						$this->getEntityManager()->flush();
					} catch (Exception $e) {
						$error++;
					}
					if ($error == 0) {
						$success = true;

						// ENREGISTRER UN EVENEMENT
						$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
						$typeEvent = 'SUPPRESSION_DEMANDE_PRIX';
						$contentEvent = 'Demande de prix n° ' . $idRfq . ' du fournisseur ' . $nameFrs . ' supprimé par ' . $nameUser;
						$data_event = array(
							'ID' => 0,
							'EVENT_TYPE' => $typeEvent,
							'EVENT_DATE' => new \DateTime(),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_ID_DEVIS' => $idDevis,
							'EVENT_ID_USER' => $loggedUser->getIduser()
						);
						$tools_id_event = $this->manageEvents($data_event);
					}
				}
			} elseif ($typeAction == 'RENVOYER_DEMANDE') {
				if ($idRfq > 0) {
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
					$s = $rfq->getIdfksupplier();

					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					if ($q != null) {
						$quoteNumber = $q->getQuotenumber();

						$mail_subject = 'Demande de prix pour le devis n° ' . $quoteNumber;
						$template = 'template_mail';

						$nameFrs = $s->getName() . ' (' . $s->getCode() . ')';
						// Contact user et mail
						$user = null;
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
						$query = $qb->getQuery();
						$results = $query->getResult();
						if (count($results) > 0) {
							$user = $results[0];
						}
						if ($user) {
							$nameContact = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
							$mailContact = $user->getEmailuser();
							$mail_to_array = array(
								$mailContact
							);

							$newBodyMail = '';
							$datas_template = $this->getContentTemplateMail('DEVIS_DEMANDE_PRIX');
							if (count($datas_template) > 0) {
								$templateHtmlMail = $datas_template["contentEmail"];
								$keyword = array(
									"{header_mail_img}",
									"{titre}",
									"{nameContact}",
									"{quoteTitle}",
									"{quoteNumber}",
									"{quantity}",
									"{delaiLivraison}",
									"{link_show_devis}",
									"{commercial_name}",
									"{company_name}",
									"{company_adress_l_1}",
									"{company_adress_l_2}",
									"{company_tel}"
								);
								$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
								$qte = $q->getQuantity();
								if ($q->getQuantityselect() > 0) {
									$qte = $q->getQuantityselect();
								} elseif ($q->getQuantityselect() == 'AUTRE') {
									$qte = $q->getQuantity();
								}
								$keyreplace = array(
									$datas_template["urlImage"],
									$mail_subject,
									$nameContact,
									$q->getQuotetitle(),
									$quoteNumber,
									$qte . ' ex',
									$q->getDelai() . ' jours',
									$this->generateLinksDevisTools($q->getId(), 3, 'FRS', $s->getId()),
									$commercial_name,
									$company_name,
									$company_adress_l_1,
									$company_adress_l_2,
									$company_tel
								);
								$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
							}

							if (isset($newBodyMail) && !empty($newBodyMail)) {

								$data = array(
									'body_mail' => $newBodyMail,
									'title_mail' => $mail_subject
								);

								$mail_bcc_array = array(
									$dev1_mail,
									$dev2_mail,
									$dev3_mail
								);

								/**
								 * RECUPERER LA CONFIGURATION TEMPLATE
								 */
								$idTemplateMail = $datas_template["id"];
								$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

								// Concernant Fournisseur je récupère tous les users fournisseur
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
									$query = $qb->getQuery();
									$results = $query->getResult();
									if (count($results) > 0) {
										foreach ($results as $userFrs) {
											if ($userFrs->getIdcontactsupplier() > 0) {
												// je cherche les codes types de contact;
												$code_exist = 0;
												// new Hdcontacthastype();
												$qb = $this->getEntityManager()->createQueryBuilder();
												$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
												$query = $qb->getQuery();
												$types = $query->getResult();
												if (count($types) > 0) {
													foreach ($types as $t) {
														if ($t->getIdtype() > 0) {
															$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
															if ($tc != null) {
																if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																	$code_exist++;
																}
															}
														}
													}
												}

												if ($code_exist > 0) {
													$mail_to_array[] = $userFrs->getEmailuser();
												}
											}
										}
									}
								}

								// concernant HD
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
									foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
										if (!in_array($typeContact, array(
											'CHARGE AFFAIRE',
											'DEVISEUR'
										))) {
											$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
										} else {
											// Cas deviseur
											if ($typeContact == 'DEVISEUR') {
												if ($q->getIdfkuser() > 0) {
													$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
													if ($user->getEmailuser() != '') {
														$mail_bcc_array[] = $user->getEmailuser();
													}
												}
											}
											// Cas chargé d'affaire
											if ($typeContact == 'CHARGE AFFAIRE') {
												if ($q->getCommercialcode() > 0) {
													$representative = $this->getRepresentative($q->getCommercialcode());
													if ($representative->getRepresentativemail() != '') {
														$mail_bcc_array[] = $representative->getRepresentativemail();
													}
												}
											}
										}
									}
								}
								$mail_to_array = array_unique($mail_to_array);
								$mail_bcc_array = array_unique($mail_bcc_array);

								// var_dump($mail_to_array);
								// var_dump($mail_bcc_array);
								// die();

								$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
								$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
								// ENREGISTRER UN EVENEMENT
								$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
								$typeEvent = 'DEMANDE_PRIX_RENVOYE';
								$contentEvent = 'Demande de prix n° ' . $idRfq . ' du fournisseur ' . $nameFrs . ' renvoyé par ' . $nameUser;
								if ($success) {
									$data_event = array(
										'ID' => 0,
										'EVENT_TYPE' => $typeEvent,
										'EVENT_DATE' => new \DateTime(),
										'EVENT_CONTENT' => $contentEvent,
										'EVENT_ID_DEVIS' => $idDevis,
										'EVENT_ID_USER' => $loggedUser->getIduser()
									);
									$tools_id_event = $this->manageEvents($data_event);
								}

								// STOCKER LE MAIL HD_HISTORY_MAIL
								$template_name = $datas_template["nameEmail"];
								$content_mail = $contentEvent;
								$data_history_mail = array(
									'from_mail' => $from_mail,
									'type_mail' => $typeEvent,
									'Content_mail' => $content_mail,
									'IdJob' => null,
									'IdBat' => null,
									'IdDevis' => $idDevis,
									'Subject_mail' => $mail_subject,
									'SendDate' => new \DateTime(),
									'SendState' => ($success) ? 1 : 0,
									'BccMail' => implode(",", $mail_bcc_array),
									'RecipientMail' => implode(",", $mail_to_array),
									'TemplateName' => $template_name
								);
								$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
							}
						}
					}
				}
			} elseif ($typeAction == 'ENVOYER_DEMANDE') {
				if ($idRfq > 0) {
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
					$s = $rfq->getIdfksupplier();

					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					if ($q != null) {
						$quoteNumber = $q->getQuotenumber();

						$mail_subject = 'Demande de prix pour le devis n° ' . $quoteNumber;
						$template = 'template_mail';

						$nameFrs = $s->getName() . ' (' . $s->getCode() . ')';
						// Contact user et mail
						$user = null;
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
						$query = $qb->getQuery();
						$results = $query->getResult();
						if (count($results) > 0) {
							$user = $results[0];
						}
						if ($user) {
							$nameContact = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
							$mailContact = $user->getEmailuser();
							$mail_to_array = array(
								$mailContact
							);

							$newBodyMail = '';
							$datas_template = $this->getContentTemplateMail('DEVIS_DEMANDE_PRIX');
							if (count($datas_template) > 0) {
								$templateHtmlMail = $datas_template["contentEmail"];
								$keyword = array(
									"{header_mail_img}",
									"{titre}",
									"{nameContact}",
									"{quoteTitle}",
									"{quoteNumber}",
									"{quantity}",
									"{delaiLivraison}",
									"{link_show_devis}",
									"{commercial_name}",
									"{company_name}",
									"{company_adress_l_1}",
									"{company_adress_l_2}",
									"{company_tel}"
								);
								$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
								$qte = $q->getQuantity();
								if ($q->getQuantityselect() > 0) {
									$qte = $q->getQuantityselect();
								} elseif ($q->getQuantityselect() == 'AUTRE') {
									$qte = $q->getQuantity();
								}
								$keyreplace = array(
									$datas_template["urlImage"],
									$mail_subject,
									$nameContact,
									$q->getQuotetitle(),
									$quoteNumber,
									$qte . ' ex',
									$q->getDelai() . ' jours',
									$this->generateLinksDevisTools($q->getId(), 3, 'FRS', $s->getId()),
									$commercial_name,
									$company_name,
									$company_adress_l_1,
									$company_adress_l_2,
									$company_tel
								);
								$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
							}

							if (isset($newBodyMail) && !empty($newBodyMail)) {

								$data = array(
									'body_mail' => $newBodyMail,
									'title_mail' => $mail_subject
								);

								$mail_bcc_array = array(
									$dev1_mail,
									$dev2_mail,
									$dev3_mail
								);

								/**
								 * RECUPERER LA CONFIGURATION TEMPLATE
								 */
								$idTemplateMail = $datas_template["id"];
								$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

								// Concernant Fournisseur je récupère tous les users fournisseur
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
									$query = $qb->getQuery();
									$results = $query->getResult();
									if (count($results) > 0) {
										foreach ($results as $userFrs) {
											if ($userFrs->getIdcontactsupplier() > 0) {
												// je cherche les codes types de contact;
												$code_exist = 0;
												// new Hdcontacthastype();
												$qb = $this->getEntityManager()->createQueryBuilder();
												$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
												$query = $qb->getQuery();
												$types = $query->getResult();
												if (count($types) > 0) {
													foreach ($types as $t) {
														if ($t->getIdtype() > 0) {
															$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
															if ($tc != null) {
																if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																	$code_exist++;
																}
															}
														}
													}
												}

												if ($code_exist > 0) {
													$mail_to_array[] = $userFrs->getEmailuser();
												}
											}
										}
									}
								}

								// concernant HD
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
									foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
										if (!in_array($typeContact, array(
											'CHARGE AFFAIRE',
											'DEVISEUR'
										))) {
											$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
										} else {
											// Cas deviseur
											if ($typeContact == 'DEVISEUR') {
												if ($q->getIdfkuser() > 0) {
													$user = $this->getEntityManager()->find('Admin\Entity\User', $q->getIdfkuser());
													if ($user->getEmailuser() != '') {
														$mail_bcc_array[] = $user->getEmailuser();
													}
												}
											}
											// Cas chargé d'affaire
											if ($typeContact == 'CHARGE AFFAIRE') {
												if ($q->getCommercialcode() > 0) {
													$representative = $this->getRepresentative($q->getCommercialcode());
													if ($representative->getRepresentativemail() != '') {
														$mail_bcc_array[] = $representative->getRepresentativemail();
													}
												}
											}
										}
									}
								}
								$mail_to_array = array_unique($mail_to_array);
								$mail_bcc_array = array_unique($mail_bcc_array);

								// var_dump($mail_to_array);
								// var_dump($mail_bcc_array);
								// die();

								$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
								$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
								// ENREGISTRER UN EVENEMENT
								$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
								$typeEvent = 'DEMANDE_PRIX_FOURNISSEUR';
								$contentEvent = 'Demande de prix n° ' . $idRfq . ' du fournisseur ' . $nameFrs . ' envoyé par ' . $nameUser;
								if ($success) {
									$data_event = array(
										'ID' => 0,
										'EVENT_TYPE' => $typeEvent,
										'EVENT_DATE' => new \DateTime(),
										'EVENT_CONTENT' => $contentEvent,
										'EVENT_ID_DEVIS' => $idDevis,
										'EVENT_ID_USER' => $loggedUser->getIduser()
									);
									$tools_id_event = $this->manageEvents($data_event);
								}

								// STOCKER LE MAIL HD_HISTORY_MAIL
								$template_name = $datas_template["nameEmail"];
								$content_mail = $contentEvent;
								$data_history_mail = array(
									'from_mail' => $from_mail,
									'type_mail' => $typeEvent,
									'Content_mail' => $content_mail,
									'IdJob' => null,
									'IdBat' => null,
									'IdDevis' => $idDevis,
									'Subject_mail' => $mail_subject,
									'SendDate' => new \DateTime(),
									'SendState' => ($success) ? 1 : 0,
									'BccMail' => implode(",", $mail_bcc_array),
									'RecipientMail' => implode(",", $mail_to_array),
									'TemplateName' => $template_name
								);
								$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
							}
						}
					}
				}
			}
		}
		return $success;
	}
	
	public function sendmailFrs($idRfq, $idDevis)
	{
		$configs = $this->getController()->getServiceLocator()->get('config');
		// Les emails ADMIN
		$admin1_mail = $configs['mail_config']['admin1_mail'];
		$admin2_mail = $configs['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $configs['mail_config']['dev1_mail'];
		$dev2_mail = $configs['mail_config']['dev2_mail'];

		$support_mail = $configs['mail_config']['support_mail'];

		// Infos ste
		$company_name = $configs['site_config']['name'];
		$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
		$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
		$company_tel = $configs['site_config']['tel'];
		$company_gerant = $configs['site_config']['gerant'];

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		if ($idRfq > 0) {
			$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $idRfq);
			$s = $rfq->getIdfksupplier();

			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				$quoteNumber = $q->getQuotenumber();

				$mail_bcc_array = array(
					$admin2_mail,
					$admin1_mail,
					$dev1_mail,
					$dev2_mail,
					$support_mail
				);

				$mail_subject = 'Demande de prix pour le devis n° ' . $quoteNumber;
				$template = 'template_mail';

				$nameFrs = $s->getName() . ' (' . $s->getCode() . ')';
				// Contact user et mail
				$user = null;
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $s->getId());
				$query = $qb->getQuery();
				$results = $query->getResult();
				if (count($results) > 0) {
					$user = $results[0];
				}
				if ($user) {
					$nameContact = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
					$mailContact = $user->getEmailuser();
					$mail_to_array = array(
						// $dev1_mail
						$mailContact
					);

					$newBodyMail = '';
					$datas_template = $this->getContentTemplateMail('DEVIS_DEMANDE_PRIX');
					if (count($datas_template) > 0) {
						$templateHtmlMail = $datas_template["contentEmail"];
						$keyword = array(
							"{header_mail_img}",
							"{titre}",
							"{nameContact}",
							"{quoteTitle}",
							"{quoteNumber}",
							"{quantity}",
							"{delaiLivraison}",
							"{link_show_devis}",
							"{commercial_name}",
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}"
						);
						$commercial_name = ($q->getCommercialname() != '') ? $q->getCommercialname() : $company_gerant;
						$qte = $q->getQuantity();
						if ($q->getQuantityselect() > 0) {
							$qte = $q->getQuantityselect();
						} elseif ($q->getQuantityselect() == 'AUTRE') {
							$qte = $q->getQuantity();
						}
						$keyreplace = array(
							$datas_template["urlImage"],
							$mail_subject,
							$nameContact,
							$q->getQuotetitle(),
							$quoteNumber,
							$qte . ' ex',
							$q->getDelai() . ' jours',
							$this->generateLinksDevisTools($q->getId(), 3, 'FRS', $s->getId()),
							$commercial_name,
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel
						);
						$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
					}

					if (isset($newBodyMail) && !empty($newBodyMail)) {

						$data = array(
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject
						);

						$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null);
						if ($success) {
							// ENREGISTRER UN EVENEMENT
							$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
							$typeEvent = 'DEMANDE_PRIX_RENVOYE';
							$contentEvent = 'Demande de prix n° ' . $idRfq . ' du fournisseur ' . $nameFrs . ' renvoyé par ' . $nameUser;
							$data_event = array(
								'ID' => 0,
								'EVENT_TYPE' => $typeEvent,
								'EVENT_DATE' => new \DateTime(),
								'EVENT_CONTENT' => $contentEvent,
								'EVENT_ID_DEVIS' => $idDevis,
								'EVENT_ID_USER' => $loggedUser->getIduser()
							);
							$tools_id_event = $this->manageEvents($data_event);

							// STOCKER LE MAIL HD_HISTORY_MAIL
							$data_history_mail = array(
								'from_mail' => 'ne-pas-repondre@havetdigital.fr',
								'type_mail' => 'DEMANDE_PRIX_RENVOYE',
								'Content_mail' => $contentEvent,
								'IdJob' => null,
								'IdBat' => null,
								'IdDevis' => $idDevis,
								'Subject_mail' => $mail_subject,
								'SendDate' => new \DateTime(),
								'SendState' => ($success) ? 1 : 0,
								'RecipientMail' => implode(",", $mail_to_array)
							);
							$tool_h_mail = $this->manageMailhisrorique($data_history_mail);
						}
					}
				}
			}
		}
	}

	public function CALCULATE_PRIX_COMMISSION(array $data)
	{ // <--
		$prixCommission = 0;
		if (count($data) > 0) {
			// DEVIS DATA
			$PV = $data['PV'];
			$PA = $data['PA'];
			$PAO = $data['PAO'];
			// CONFIGURATIONS COMMISSION FRS
			$TxPVtot = $data['TxPVtot'] / 100;
			$TxPVhorsPAO = $data['TxPVhorsPAO'] / 100;
			$TxPA = $data['TxPA'] / 100;
			$TxMgtot = $data['TxMgtot'] / 100;
			$TxMghorsPAO = $data['TxMghorsPAO'] / 100;
			$Fixe = $data['Fixe'];
			// Calculs :
			$PVtot = $PV;
			$PVhorsPAO = $PVtot - $PAO;
			$Mgtot = $PVtot - $PA;
			$MagHorsPAO = $PV - $PAO - $PA;
			// COMMISSION
			$prixCommission = $TxPVtot * $PVtot + $TxPVhorsPAO * $PVhorsPAO + $TxPA * $PA + $TxMgtot * $Mgtot + $TxMghorsPAO * $MagHorsPAO + $Fixe + $PAO;
		}
		return $prixCommission;
	}

	public function getIdsCustomersByValue($value)
	{
		$ids_customers = array();
		if (isset($value) && !empty($value)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.intraprintcode LIKE :intraprintcode')->setParameter('intraprintcode', '%' . trim($value) . '%')->orWhere('c.namecustomer LIKE :namecustomer')->setParameter('namecustomer', '%' . trim($value) . '%');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $c) {
					$ids_customers[] = $c['idcustomer'];
				}
			}
		}
		return $ids_customers;
	}

	public function getIdsQuoteByValue($value, $idFksupplier, $idCustomer, $type)
	{
		$ids_devis = array();
		if (isset($value) && !empty($value)) {
			if ($type == 'FRS') {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('d.id')->from('Admin\Entity\HdQuote', 'd')->where('d.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFksupplier)->andWhere('d.quotenumber LIKE :quotenumber')->setParameter('quotenumber', '%' . trim($value) . '%')->orWhere('d.quotetitle LIKE :quotetitle')->setParameter('quotetitle', '%' . trim($value) . '%')->orWhere('d.quantity LIKE :quantity')->setParameter('quantity', '%' . trim($value) . '%');
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					foreach ($rs as $d) {
						$ids_devis[] = $d['id'];
					}
				}
			} elseif ($type == 'CLIENT') {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('q.id')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer)->andWhere('q.quotenumber LIKE :quotenumber')->setParameter('quotenumber', '%' . trim($value) . '%')->orWhere('q.quotetitle LIKE :quotetitle')->setParameter('quotetitle', '%' . trim($value) . '%')->orWhere('q.quantity LIKE :quantity')->setParameter('quantity', '%' . trim($value) . '%')->orderBy('q.id', 'DESC');
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					foreach ($rs as $d) {
						$ids_devis[] = $d['id'];
					}
				}
			}
		}
		return $ids_devis;
	}

	public function managePapers(array $data)
	{
		$p = new RfqPaper();
		if (isset($data['idPaper']) && $data['idPaper'] > 0)
			$p = $this->getEntityManager()->find('Admin\Entity\RfqPaper', $data['idPaper']);

		try {

			(isset($data['labelPersoPaper'])) ? $p->setLabelpersopaper($data['labelPersoPaper']) : '';
			(isset($data['labelPaper'])) ? $p->setLabelpaper($data['labelPaper']) : '';
			(isset($data['descPaper'])) ? $p->setDescpaper($data['descPaper']) : '';
			(isset($data['codePaper'])) ? $p->setCodepaper($data['codePaper']) : '';
			(isset($data['cfamPaper'])) ? $p->setCfampaper($data['cfamPaper']) : '';
			(isset($data['lfamPaper'])) ? $p->setLfampaper($data['lfamPaper']) : '';
			(isset($data['coulPaper'])) ? $p->setCoulpaper($data['coulPaper']) : '';
			(isset($data['lcoulpaper'])) ? $p->setLcoulpaper($data['lcoulpaper']) : '';
			(isset($data['grammPaper'])) ? $p->setGrammpaper($data['grammPaper']) : '';
			(isset($data['crapidePaper'])) ? $p->setCrapidepaper($data['crapidePaper']) : '';
			(isset($data['ctypePaper'])) ? $p->setCtypepaper($data['ctypePaper']) : '';
			(isset($data['ltypePaper'])) ? $p->setLtypepaper($data['ltypePaper']) : '';
			(isset($data['certificationPaper'])) ? $p->setCertificationpaper($data['certificationPaper']) : '';
			(isset($data['xmlPaper'])) ? $p->setXmlpaper($data['xmlPaper']) : '';
			(isset($data['enabled'])) ? $p->setEnabled($data['enabled']) : 0;
			(isset($data['isactifmyhd'])) ? $p->setIsactifmyhd($data['isactifmyhd']) : 0;

			$this->getEntityManager()->persist($p);
			$this->getEntityManager()->flush();
			$tools_id = $p->getIdpaper();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function formatageDate($date)
	{
		$stringFormat = '';
		if ($date != null && !empty($date)) {
			$DateEvenement = new \DateTime($date);
			$DateNow = new \DateTime(); // aujourd'hui
			$TempsRestant = $DateNow->diff($DateEvenement);

			$jours = $TempsRestant->d;
			$heures = $TempsRestant->h;
			$minutes = $TempsRestant->i;
			$secondes = $TempsRestant->s;

			$stringJour = '';
			if ($jours > 0) {
				$stringJour = $jours . ' jour(s) ';
			}
			$stringHeures = '';
			if ($heures > 0 && $jours == 0) {
				$stringHeures = $heures . ' heure(s) ';
			}

			$stringMinutes = '';
			if ($minutes > 0 && $heures == 0) {
				$stringMinutes = $minutes . ' minute(s) ';
			}

			$stringSeconde = '';
			if ($secondes > 0 && $minutes == 0) {
				$stringSeconde = $secondes . ' seconde(s)';
			}
			$stringFormat = $stringJour . $stringHeures . $stringMinutes . $stringSeconde;
		}
		return $stringFormat;
	}

	public function getClassTypeEvents($type)
	{
		switch ($type) {
			case 'CREATION_DEVIS':
				$tab = array(
					'class' => 'primary',
					'icon' => 'fa-pencil'
				);
				return $tab;
				break;
			case 'MODIFICATION_DEVIS':
				$tab = array(
					'class' => 'primary',
					'icon' => 'fa-pencil'
				);
				return $tab;
				break;
			case 'FORCAGE_OFFRE_PRIX':
				$tab = array(
					'class' => 'primary',
					'icon' => 'fa-flash'
				);
				return $tab;
				break;
			case 'REFUS_DEVIS':
				$tab = array(
					'class' => 'danger',
					'icon' => 'fa-times'
				);
				return $tab;
				break;
			case 'REFUS_OFFRE_PRIX':
				$tab = array(
					'class' => 'danger',
					'icon' => 'fa-times'
				);
				return $tab;
				break;
			case 'SUPPRESSION_DEMANDE_PRIX':
				$tab = array(
					'class' => 'danger',
					'icon' => 'fa-trash-o'
				);
				return $tab;
				break;
			case 'ACCEPTATION_DEVIS':
				$tab = array(
					'class' => 'success',
					'icon' => 'fa-check'
				);
				return $tab;
				break;
			case 'OFFRE_PRIX_RETENUE':
				$tab = array(
					'class' => 'success',
					'icon' => 'fa-check'
				);
				return $tab;
				break;
			case 'DEMANDE_PRIX_RENVOYE':
				$tab = array(
					'class' => 'warning',
					'icon' => 'fa-send-o'
				);
				return $tab;
				break;
			case 'TRANSMISSION_DEVIS':
				$tab = array(
					'class' => 'warning',
					'icon' => 'fa-send-o'
				);
				return $tab;
				break;
			case 'DEMANDE_PRIX_FOURNISSEUR':
				$tab = array(
					'class' => 'info',
					'icon' => 'fa-money'
				);
				return $tab;
				break;
			case 'OFFRE_PRIX_FOURNISSEUR':
				$tab = array(
					'class' => 'info',
					'icon' => 'fa-money'
				);
				return $tab;
			default:
				$tab = array(
					'class' => 'default',
					'icon' => 'fa-thumb-tack'
				);
				return $tab;
				break;
		}
	}

	public function getNbDevisByStates($etat, $codeCommercial)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		if ($codeCommercial > 0) {
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.quotestatus = :quotestatus')->setParameter('quotestatus', $etat)->andWhere('q.commercialcode = :commercialcode')->setParameter('commercialcode', $codeCommercial);
		} else {
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.quotestatus = :quotestatus')->setParameter('quotestatus', $etat);
		}
		$result = $qb->getQuery()->getResult();
		$nb = (isset($result[0]["NB"])) ? $result[0]["NB"] : 0;
		return $nb;
	}

	public function getHeaderCalendarForChart()
	{
		$dNow = new \DateTime();
		$dNow->modify('first day of this month');
		$dNow->modify('-3 month');
		$str = $dNow->format('Y-m-d');

		$start = (new \DateTime($str));
		$end = (new \DateTime())->modify('first day of this month');

		// $end->modify('+6 month');

		$interval = \DateInterval::createFromDateString('1 month');
		$period = new \DatePeriod($start, $interval, $end);

		$tab_period = array();
		foreach ($period as $dt) {
			$tab_period[] = $dt->format("Y/m");
		}

		return $tab_period;
	}

	protected $db = null;

	public function getDbConnexion()
	{
		$config = $this->getController()->getServiceLocator()->get('config');
		$params = $config['doctrine']['connection']['orm_default']['params'];
		$hostname_mysql = $params['host'];
		$username_mysql = $params['user'];
		$password_mysql = $params['password'];
		$database_mysql = $params['dbname'];

		$db = mysqli_connect($hostname_mysql, $username_mysql, $password_mysql, $database_mysql) or die(mysql_error());
		mysqli_set_charset($db, 'utf8');
		$db_selected = mysqli_select_db($db, $database_mysql);
		if (!$db_selected) {
			die('Can\'t use database ' . $db . ' : ' . mysql_error() . '<br>');
		}
		return $db;
	}

	public function getTotalDevisAccepteParDate($date, $etat)
	{
		$db = $this->getDbConnexion();
		$sql_st = "SELECT SUM(`prixPropose`) FROM `hd_quote` WHERE `quoteStatus`='" . $etat . "' AND year(`dateCreationQuote`)=year('" . $date . "') and month(`dateCreationQuote`)=month('" . $date . "')";
		$result = mysqli_query($db, $sql_st);
		$row = mysqli_fetch_array($result);
		$total = (isset($row[0])) ? $row[0] : 0;
		return $total;
	}

	public function getInfosSupplierProfil($idSupplier)
	{
		$infos = array();
		if ($idSupplier > 0) {
			new HdSupplier();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				's.name',
				's.code'
			))->from('Admin\Entity\HdSupplier', 's')->where('s.id = :id')->setParameter('id', $idSupplier);
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				// hd_files_supplier
				$pathLogo = '';
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'f.path',
					'f.namefile'
				))->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('f.typefile = :typefile')->setParameter('typefile', 'LOGO');
				$rs_files = $qb->getQuery()->getResult();
				if (count($rs_files) > 0) {
					$fileName = $rs_files[0]['namefile'];
					$tab = explode('.', $fileName);
					$extension = null;
					$btn_show = '';
					if (count($tab) > 0) {
						$extension = strtolower($tab[1]);
					}
					if ($extension != null) {
						if (in_array($extension, array( 'jpg', 'gif', 'png' ))) { $pathLogo = $rs_files[0]['path']; }
					}
				}
				$infos = array(
					'nameFrs' => $results[0]['name'],
					'codeFrs' => $results[0]['code'],
					'pathLogoFrs' => $pathLogo
				);
			}
		}
		return $infos;
	}

	public function getStatsDevisByIdClient($idClient)
	{
		$infos = array();
		$nbDevis = 0;
		$totalPrixPropose = 0;
		$totalPrixPao = 0;
		$totalPrixFrs = 0;
		$totalPrixValider = 0;

		$nbDevisEnregistre = $this->getNbDevisByStatsIdClient($idClient, $this::DEVIS_ENREGISTRE);
		$nbDevisValide = $this->getNbDevisByStatsIdClient($idClient, $this::DEVIS_TRANSMIS);
		$nbDevisRefuse = $this->getNbDevisByStatsIdClient($idClient, $this::DEVIS_REFUSE);
		$nbDevisAccepte = $this->getNbDevisByStatsIdClient($idClient, $this::DEVIS_ACCEPTE);

		if ($idClient > 0) {
			// NB_DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$nbDevis = (isset($rs[0]['NB'])) ? $rs[0]['NB'] : 0;
			// TOTAL_PRIX_PROPOSE
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixpropose) as PRIX_PROPOSE')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixPropose = (isset($rs[0]['PRIX_PROPOSE'])) ? $rs[0]['PRIX_PROPOSE'] : 0;
			// TOTAL_PRIX_PAO
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixpao) as PRIX_PAO')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixPao = (isset($rs[0]['PRIX_PAO'])) ? $rs[0]['PRIX_PAO'] : 0;
			// TOTAL_PRIX_FRS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixfournisseur) as PRIX_FRS')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixFrs = (isset($rs[0]['PRIX_FRS'])) ? $rs[0]['PRIX_FRS'] : 0;
			// TOTAL_PRIX_VALIDE
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixvalide) as PRIX_VALIDE')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixValider = (isset($rs[0]['PRIX_VALIDE'])) ? $rs[0]['PRIX_VALIDE'] : 0;
		}
		$infos = array(
			'NB_DEVIS' => $nbDevis,
			'TOTAL_PRIX_PROPOSE' => $totalPrixPropose,
			'TOTAL_PRIX_PAO' => $totalPrixPao,
			'TOTAL_PRIX_FRS' => $totalPrixFrs,
			'TOTAL_PRIX_VALIDE' => $totalPrixValider,

			'NB_DEVIS_E' => $nbDevisEnregistre,
			'NB_DEVIS_V' => $nbDevisValide,
			'NB_DEVIS_R' => $nbDevisRefuse,
			'NB_DEVIS_A' => $nbDevisAccepte
		);
		return $infos;
	}

	public function getStatsCommandesByIdClient($idClient, $date_first = null, $date_last = null)
	{
		$infos = array();
		$nbDevis = 0;
		$nbComandes = 0;
		$totalPrixPropose = 0;
		$totalPrixPao = 0;
		$totalPrixFrs = 0;
		$totalPrixValider = 0;

		$nbCommandeEncour = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_EN_COUR, $date_first, $date_last);
		$nbCommandeLivre = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_LIVRE, $date_first, $date_last);
		$nbCommandeTerminer = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_TERMINE, $date_first, $date_last);
		$nbCommandeExpedie = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_EXPEDIE, $date_first, $date_last);
		$nbCommandeAprendeenchargeMyHd = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_APRENDRE_EN_CHARGE, $date_first, $date_last);
		$nbCommandeEnproduction = $this->getNbCommandeByStatsIdClient($idClient, $this::COMMANDE_EN_PRODUCTION, $date_first, $date_last);

		// Status commandes

		if ($idClient > 0) {
			// NB_DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j')->where('j.customerid = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$nbComandes = (isset($rs[0]['NB'])) ? $rs[0]['NB'] : 0;
			// NB_DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			//new HdQuote();
			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs = $qb->getQuery()->getResult();
			$nbDevis = (isset($rs[0]['NB'])) ? $rs[0]['NB'] : 0;
			// TOTAL_PRIX_PROPOSE
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixpropose) as PRIX_PROPOSE')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixPropose = (isset($rs[0]['PRIX_PROPOSE'])) ? $rs[0]['PRIX_PROPOSE'] : 0;
			// TOTAL_PRIX_PAO
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixpao) as PRIX_PAO')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixPao = (isset($rs[0]['PRIX_PAO'])) ? $rs[0]['PRIX_PAO'] : 0;
			// TOTAL_PRIX_FRS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixfournisseur) as PRIX_FRS')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixFrs = (isset($rs[0]['PRIX_FRS'])) ? $rs[0]['PRIX_FRS'] : 0;
			// TOTAL_PRIX_VALIDE
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixvalide) as PRIX_VALIDE')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient);
			$rs = $qb->getQuery()->getResult();
			$totalPrixValider = (isset($rs[0]['PRIX_VALIDE'])) ? $rs[0]['PRIX_VALIDE'] : 0;
		}
		$infos = array(
			'NB_COMMANDES' => $nbComandes,
			'NB_DEVIS' => $nbDevis,
			'TOTAL_PRIX_PROPOSE' => $totalPrixPropose,
			'TOTAL_PRIX_PAO' => $totalPrixPao,
			'TOTAL_PRIX_FRS' => $totalPrixFrs,
			'TOTAL_PRIX_VALIDE' => $totalPrixValider,

			'NB_COMMANDE_EX' => $nbCommandeExpedie,
			'NB_COMMANDE_LV' => $nbCommandeLivre,
			'NB_COMMANDE_EC' => $nbCommandeEncour,
			'NB_COMMANDE_TR' => $nbCommandeTerminer,
			'NB_COMMANDE_ACHD' => $nbCommandeAprendeenchargeMyHd,
			// 'NB_COMMANDE_ACFR' => $nbCommandeAprendeenchargeMyHd,
			'NB_COMMANDE_EP' => $nbCommandeEnproduction
		);

		return $infos;
	}

	public function getNbDevisByStatsIdClient($idClient, $etat)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idClient)->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', $etat);
		$rs = $qb->getQuery()->getResult();
		$nbDevis = (isset($rs[0]['NB'])) ? $rs[0]['NB'] : 0;
		return $nbDevis;
	}

	public function getNbCommandeByStatsIdClient($idClient, $etat, $date_first = null, $date_last = null)
	{
		$status = $this->getStatusStateJobByCode($etat, 'STATUS');
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j')->where('j.customerid = :idfkclient')->setParameter('idfkclient', $idClient)->andWhere('j.jobstatusid = :quotestatus')->setParameter('quotestatus', $status);

		if (isset($date_first) && isset($date_last)) {
			$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}

		$rs = $qb->getQuery()->getResult();
		$nbCmd = (isset($rs[0]['NB'])) ? $rs[0]['NB'] : 0;
		return $nbCmd;
	}

	public function getNumCommandeDevis($idDevis)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'j.jobnumber',
			'j.idjob'
		))->from('Admin\Entity\Job', 'j')->where('j.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
		$rs = $qb->getQuery()->getResult();
		$numCommande = (isset($rs[0]['jobnumber'])) ? $rs[0]['jobnumber'] : '';
		$idCommande = (isset($rs[0]['idjob'])) ? $rs[0]['idjob'] : '';
		$data = array(
			'idCommande' => $idCommande,
			'numCommande' => $numCommande
		);
		return $data;
	}

	public function manageFileGlobal(array $data)
	{
		$f = new HdFilesGlobal();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdFilesGlobal', $data['ID']);

		try {

			(isset($data['PATH_FILE'])) ? $f->setPath($data['PATH_FILE']) : '';
			(isset($data['UPLOAD_DATE'])) ? $f->setUploaddate($data['UPLOAD_DATE']) : '';
			(isset($data['NAME_FILE'])) ? $f->setNamefile($data['NAME_FILE']) : '';
			(isset($data['FILE_URL_NEWSLETTER'])) ? $f->setUrlnewsletterfile($data['FILE_URL_NEWSLETTER']) : '';

			(isset($data['FILE_IS_HTML_NEWSLETTER'])) ? $f->setIshtmlnewsletter($data['FILE_IS_HTML_NEWSLETTER']) : '';
			(isset($data['FILE_CODE_HTML_NEWSLETTER'])) ? $f->setCodehtmlnewsletter($data['FILE_CODE_HTML_NEWSLETTER']) : '';

			(isset($data['NAME_NEWSLETTER'])) ? $f->setNamenewsletter($data['NAME_NEWSLETTER']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id_file = $f->getId();
		} catch (Exception $e) {
			$tools_id_file = 0;
		}

		return $tools_id_file;
	}

	public function manageFormContactGlobal(array $data)
	{
		$f = new HdFormcontactGlobal();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdFormcontactGlobal', $data['ID']);

		try {

			(isset($data['CONTACT_DATE'])) ? $f->setDatecontact($data['CONTACT_DATE']) : '';
			(isset($data['CONTACT_SUBJECT'])) ? $f->setSubjectcontact($data['CONTACT_SUBJECT']) : '';
			(isset($data['CONTACT_SOCIETE'])) ? $f->setCustomercontact($data['CONTACT_SOCIETE']) : '';
			(isset($data['FORM_DEJA_CLIENT'])) ? $f->setDejaclient($data['FORM_DEJA_CLIENT']) : '';
			(isset($data['CONTACT_NOM'])) ? $f->setFirstnamecontact($data['CONTACT_NOM']) : '';
			(isset($data['CONTACT_PRENOM'])) ? $f->setLastnamecontact($data['CONTACT_PRENOM']) : '';
			(isset($data['CONTACT_EMAIL'])) ? $f->setEmailcontact($data['CONTACT_EMAIL']) : '';
			(isset($data['CONTACT_TEL'])) ? $f->setTelcontact($data['CONTACT_TEL']) : '';
			(isset($data['CONTACT_MSG'])) ? $f->setMsgcontact($data['CONTACT_MSG']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id = $f->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	// manageHistoryRenvoieMailNews
	public function manageHistoryRenvoieMailNews(array $data)
	{
		$h = new HdHistoryRenvoieMailNews();
		if (isset($data['ID']) && $data['ID'] > 0)
			$h = $this->getEntityManager()->find('Admin\Entity\HdHistoryRenvoieMailNews', $data['ID']);

		try {
			(isset($data['HISTORY_DATE'])) ? $h->setDatesend($data['HISTORY_DATE']) : '';
			(isset($data['HISTORY_MAIL'])) ? $h->setMailsend($data['HISTORY_MAIL']) : '';

			(isset($data['HISTORY_NAME'])) ? $h->setName($data['HISTORY_NAME']) : '';
			(isset($data['HISTORY_COMMENT'])) ? $h->setComment($data['HISTORY_COMMENT']) : '';

			(isset($data['HISTORY_IDSFILESNEWS'])) ? $h->setIdsfilesnewsletter($data['HISTORY_IDSFILESNEWS']) : '';
			(isset($data['HISTORY_ETATSEND'])) ? $h->setEtatsend($data['HISTORY_ETATSEND']) : '';
			$this->getEntityManager()->persist($h);
			$this->getEntityManager()->flush();
			$tools_id = $h->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function generatePdfDevis($idDevis, $typeAction, $signe = null)
	{
		$config = $this->getController()->getServiceLocator()->get('config');
		$path_depot_pdf_devis = $config['module_config']['path_depot_pdf_devis'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$logFile = 'public/log/controller_devis_createPDF.log';
		ini_set('error_log', $logFile);
		/*
		 * $typeAction = 0 ===> affichage PDF
		 * $typeAction = 1 ===> Sauvegarde + Telechargement PDF
		 * $typeAction = 2 ===> Sauvegarde PDF
		 */
		$dNow = new \DateTime();
		$cgv = $project_manager = null;
		if ($idDevis > 0) {
			
			// error_log("traitement devis num ".$idDevis);
			$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);

			if ($d->getProjectManagerId() > 0) {
				$project_manager = $this->getEntityManager()->find('Admin\Entity\HdProjectManagers', $d->getProjectManagerId());
			}

			if ($d->getIdfkfamilyproduct() > 0) {
				$p = $this->getEntityManager()->find('Admin\Entity\Productfamily', $d->getIdfkfamilyproduct());
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment()) {
				$labelConditionsPaiement = $this->getConditionPaiementByCode($d->getConditionpaiment());
			}

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idDevis);
			$elements = $qb->getQuery()->getResult();

			if (count($elements) > 0) {
				foreach ($elements as $e) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport() == "AUTRE") {
						$TAB_PAPERS[$e->getId()] = $e->getTxtautresupport();
					} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
						$TAB_PAPERS[$e->getId()] = $this->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
					}
				}
			}

			// Infos client
			$nameCustomer = $adressClient = '';
			$delaiPayment = '45 jours fin de mois';
			if ($d->getIdfkclient()) {
				$nameCustomer = $this->getNameCustomer($d->getIdfkclient());

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'c.idcustomer',
					'c.adresse',
					'c.zipcode',
					'c.city',
					'c.delaireglement'
				))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $d->getIdfkclient());
				$rs = $qb->getQuery()->getResult();
				$c = $rs[0];
				$adressClient = $c['adresse'] . ' ' . $c['zipcode'] . ' ' . $c['city'];
				$delaiPayment = $c['delaireglement'];
			}
			// GET CGV
			if ($d->getIdfksupplier() != null) {
				//error_log ( "get CGV " );
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $d->getIdfksupplier()->getId())->setParameter('typefile', "CGV")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
				$query = $qb->getQuery();
				$fichiers = $query->getResult();
				if (count($fichiers) > 0) {
					$csvtmp = base64_decode($fichiers[0]->getPath());
					$cgvfile = $ROOT_DIR . 'public/' . $csvtmp;
					if (file_exists($cgvfile)) {
						$cgv = $cgvfile;
						error_log("file existe " . $cgvfile);
					} else {
						error_log("not existe file " . $cgvfile);
					}
				}
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact()) {
				$contact = $this->getContact($d->getIdfkcontact());
			}
			// PREPRESS
			$optionPaoPrepress = array(
				'à composer' => 'à composer',
				'FPF' => 'Fichier PDF fourni',
				'FC' => 'Fichier PDF à composer',
				'FR' => 'Fichier réimpression sans changement',
				'RM' => 'Fichier réimpression avec modification'
			);
			$supplier = null;
			$infosFournisseur = array();
			if ($d->getIdfksupplier() != null) {
				$supplier = $d->getIdfksupplier();
				$infosFournisseur = $this->getInfosSupplierProfil($supplier->getId());
			}

			$companyName = $config['site_config']['name'];
			$companyTel = $config['site_config']['tel'];
			$companyDirection = $config['site_config']['gerant'];

			$commercialName = ($d->getCommercialname()) ? $d->getCommercialname() : $companyDirection;

			// create new PDF document
			$pdf = new TcPdfTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

			$pdf->setDelaiPayement($delaiPayment);
			$pdf->setEntitymanager($project_manager);
			$pdf->setInfosSupplier($supplier, $infosFournisseur);
			$pdf->setCommercialInfos($commercialName, $companyName, $companyTel);
			// set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor('Hidaoui Mouhssin');
			$pdf->SetTitle('LETTRE DEVIS ' . $d->getQuotenumber());
			$pdf->SetSubject('LETTRE DEVIS ' . $d->getQuotenumber());
			$pdf->SetKeywords('LETTRE DEVIS ' . $d->getQuotenumber());
			// set default header data
			$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

			// set header and footer fonts
			$pdf->setHeaderFont(array( PDF_FONT_NAME_MAIN ,'', PDF_FONT_SIZE_MAIN ));
			$pdf->setFooterFont(array( PDF_FONT_NAME_DATA ,'', PDF_FONT_SIZE_DATA ));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
			$PDF_MARGIN_TOP = 55;
			// set margins
			// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			// set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 56);

			// set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			// set some language-dependent strings (optional)
			if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
				require_once(dirname(__FILE__) . '/lang/eng.php');
				$pdf->setLanguageArray($l);
			}

			// ---------------------------------------------------------

			// set font
			$fontname = 'markpro';
			$pdf->SetFont($fontname, '', 12);

			// add a page
			$pdf->AddPage();

			// set some text for example
			$nameContact = ($contact) ? $contact['firstname'] . ' ' . $contact['lastname'] : '';

			$civiliteContact = 'Bonjour';
			if (isset($contact) && !empty($contact)) {
				$gender = $contact['gendercontact'];
				$arrayMr = array( 'M', 'MR', 'Mr.', 'Dr.', 'Prof.' );
				$arrayMme = array( 'MISS', 'Mme', 'MRS', 'Ms.', 'Mrs.' );
				if (in_array($gender, $arrayMr)) {
					$civiliteContact = 'Monsieur';
				} elseif (in_array($gender, $arrayMme)) {
					$civiliteContact = 'Madame';
				}
			}
			$txtClient = $nameCustomer . "\n" . $nameContact . "\n" . $adressClient . "\n" . $d->getEmailcontact() . "\n" . $d->getTelcontact();

			$qte = $d->getQuantity();
			if ($d->getIdproductquote() > 0) {
				$qte = $d->getQuantity();
				if ($d->getQuantityselect() > 0) {
					$qte = $d->getQuantityselect();
				} elseif ($d->getQuantityselect() == 'AUTRE') {
					$qte = $d->getQuantity();
				}
			}

			$currency = $this->getCurrencyById($d->getCurrencyId());

			$prix = $d->getPrixpropose();
			// $txtPrix = 'PRIX HT POUR '.$qte.' ex ' . "\n" . $prix.' €';
			$txtPrix1 = 'PRIX HT POUR ' . $qte . ' EX ';
			$txtPrix2 = $prix . ' ' . $currency;

			$txtSignature = '';
			if ($d->getQuotestatus() == $this::DEVIS_ACCEPTE) {

				$tabLigne = $this->getSignatureTextDevis($idDevis);
				if (count($tabLigne) > 0) {
					$txtSignature = '<p style="font-size:10px;">' . $tabLigne['l1'] . '<br>' . $tabLigne['l2'] . '<br>' . $tabLigne['l3'] . '<br>' . $tabLigne['l4'] . '</p>';
				}
			}
			if ($txtSignature != '') {
				$pdf->setTxtSignature($txtSignature);
			}
			if ($signe != null) {

				$pdf->setSignaturedevis($signe);
			}
			// Multicell test
			$pdf->SetFont($fontname, '', 10);
			$pdf->MultiCell(120, 6, $txtClient, 0, 'L', 0, 0, '', '', true);

			// set color for background
			$pdf->SetFillColor(5, 7, 8);
			$pdf->SetTextColor(255, 255, 255);

			// Fit text on cell by reducing font size
			$pdf->SetFont($fontname, '', 9);
			$pdf->MultiCell(50, 1, $txtPrix1, 0, 'C', 1, 1, 148, 56, true, 0, false, true, 10, 'M', true);
			$pdf->SetFont($fontname, 'B', 14);
			$pdf->MultiCell(50, 1, $txtPrix2, 0, 'C', 1, 1, 148, 61, true, 0, false, true, 10, 'M', true);
			// print a block of text using Write()
			// $pdf->Write(0, $txt, '', 0, 'C', true, 0, false, false, 0);

			$pdf->SetTextColor(5, 7, 8);
			$pdf->SetFont($fontname, '', 10);
			$txtDate = 'LESQUIN LE ' . $dNow->format('d/m/Y');
			$pdf->MultiCell(60, 5, $txtDate, 0, 'L', 0, 0, '', 85, true);

			$pdf->SetFont($fontname, 'B', 10);
			$txtNdevis = 'Devis n° ' . $d->getQuotenumber();
			$pdf->MultiCell(60, 5, $txtNdevis, 0, 'L', 0, 0, '', 92, true);

			$pdf->SetFont($fontname, '', 9);
			$txtBodyDevis = $civiliteContact . ',' . "\n" . 'Nous vous remercions pour votre demande et vous prions de trouver ci-dessous notre offre pour la réalisation suivante :';
			$pdf->MultiCell(0, 0, $txtBodyDevis, 0, 'L', 0, 0, '', 100, true);

			// create some HTML content
			$txtNbModel = $d->getTxtautrenbmodel();
			if ($d->getTxtnbmodel() != 'AUTRE' && $d->getTxtnbmodel() != null) {
				$txtNbModel = $d->getTxtnbmodel();
			}

			$trNbModel = '';
			if ($txtNbModel != '' && $txtNbModel != 'SANS') {
				$trNbModel = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Modèles : ' . $txtNbModel . '</td></tr>';
			}

			$txtDescGeneral = $d->getTxtdescription();
			/*
			$trDescGeneral = '';
			if ($txtDescGeneral != '') {
				$trDescGeneral = '<tr style="page-break-inside:avoid; page-break-after:auto;"><td style="border-top: 1px solid #ccc;line-height:13px;" colspan="4"><p>Description : </p>' . $txtDescGeneral . '</td></tr>';
			}*/

			$Txtprepresspao = "";
			if ($d->getTxtprepresspao() != '') {
				$Txtprepresspao = '- ' . $d->getTxtprepresspao();
			}

			$trPrepress = '';

			if ($d->getTxtoptionpao() != '') {
				// $trPrepress = '<tr><td colspan="4" style="border-top: 1px solid #ccc;">Prépresse : ' . $optionPaoPrepress[$d->getTxtoptionpao()] . ' ' . $Txtprepresspao . '</td></tr>';
				$trPrepress = '<tr><td colspan="4" style="border-top: 1px solid #ccc;">Prépresse : ' . $optionPaoPrepress['FPF'] . ' ' . $Txtprepresspao . '</td></tr>';
				// $trPrepress = '<tr><td colspan="4" style="border-top: 1px solid #ccc;">Prépresse : ' . $optionPaoPrepress['FPF'] . ' ' . $Txtprepresspao . '</td></tr>';
			}

			$html = '<h2></h2>
						<table style="page-break-inside:auto;" border="0" cellspacing="0" cellpadding="4">
							<tr>
								<th></th>
								<th></th>
								<!--<th></th>
								<th></th>-->
							</tr>
							<tr style="background-color: #E6E7E8;">
								<td colspan="4" style="border-top: 1px solid #ccc;font-size:14px;"><strong>' . $d->getQuotetitle() . '</strong></td>
							</tr>
					' . $trNbModel . $trPrepress;
			//$d=new HdQuote();

			$isGenericProduct = 0;
			$idProductQuote = $d->getIdproductquote();
			if ($idProductQuote > 0) {
				$product = $this->getEntityManager()->find('Admin\Entity\RfqProduct', $idProductQuote);
				if ($product != null) {
					$isGenericProduct = $product->getIsgeneric();
				}
			}

			// Les elements 14 produit de type GENERIC
			$idFamily = $this->getIdFamilyByCode('GENERIC');
			if (count($elements) > 0 && ($d->getIdfkfamilyproduct() != $idFamily || $isGenericProduct != 1)) {
				foreach ($elements as $k => $e) {
					// Faconnage
					$txtFaconnage = $e->getTxtfaconnage();
					if ($e->getTxtfaconnageselect() != 'AUTRE' && $e->getTxtfaconnageselect() != null) {

						$stf = $e->getTxtfaconnageselect();

						if (substr($stf, -1) == ';') {
							$txtFaconnage = substr_replace($stf, "", -1);
						} else {
							$txtFaconnage = $stf;
						}

						//$txtFaconnage = $e->getTxtfaconnageselect ();
					}
					$pFaconnage = '';
					if ($txtFaconnage != '' /*&& $txtFaconnage != 'SANS'*/) {
						$pFaconnage = '<li>Assemblage et façonnage : ' . $txtFaconnage . '</li>';
					}
					// Finition
					$txtFinEl = $e->getTxtfinition();
					if ($e->getTxtfinitionselect() != 'AUTRE' && $e->getTxtfinitionselect() != null) {

						$stfin = $e->getTxtfinitionselect();

						if (substr($stfin, -1) == ';') {
							$txtFinEl = substr_replace($stfin, "", -1);
						} else {
							$txtFinEl = $stfin;
						}
					}
					$pFinition = '';
					if ($txtFinEl != '' /*&& $txtFinEl != 'SANS'*/) {
						$pFinition = '<li>Finition : ' . $txtFinEl . '</li>';
					}
					$ulOprionFinFaconnage = $pFaconnage . $pFinition;

					// txtFormatSelect
					$format = $e->getTxtformat();
					if ($e->getTxtFormatSelect() != 'AUTRE' && $e->getTxtFormatSelect() != null) {
						$format = $e->getTxtFormatSelect();
					}
					// Impression txtprintselect
					$print = $e->getTxtprint();
					if ($e->getTxtprintselect() != 'AUTRE' && $e->getTxtprintselect() != null) {

						$stprint = $e->getTxtprintselect();

						if (substr($stprint, -1) == ';') {
							$print = substr_replace($stprint, "", -1);
						} else {
							$print = $stprint;
						}

						//$print = $e->getTxtprintselect ();
					}
					// Description element nb page ...
					$elementdescription = $e->getTxtelementdescription();
					if ($e->getTxtelementdescriptionselect() != 'AUTRE' && $e->getTxtelementdescriptionselect() != null) {
						$elementdescription = $e->getTxtelementdescriptionselect();
					}

					if ($elementdescription != '') {
						$elementdescription = '<li>' . $elementdescription . '</li>';
					}
					// Format ouvert
					// $e=new HdElementsQuote();
					$fmtOuvert = '';
					$labelFmtFerme = '';
					if ($e->getTxtelementformatouvertselect() != 'AUTRE' && $e->getTxtelementformatouvertselect() != null) {
						$labelFmtFerme = 'fermé ';
						$fmtOuvert = '<li>Format ouvert : ' . $e->getTxtelementformatouvertselect() . '</li>';
					} else if ($e->getTxtelementformatouvert() != null) {
						$labelFmtFerme = 'fermé ';
						$fmtOuvert = '<li>Format ouvert : ' . $e->getTxtelementformatouvert() . '</li>';
					}

					$html .= '<tr>
								<td style="border-top: 1px solid #ccc;width:20%;">' . $e->getElementtitle() . '</td>
								<td style="border-top: 1px solid #ccc;width:80%;">
									<ul>
										<li>Format ' . $labelFmtFerme . ': ' . $format . '</li>
										' . $fmtOuvert . $elementdescription . '		
										<li>Support : ' . $TAB_PAPERS[$e->getId()] . ' </li>
										<li>Impression : ' . $print . '</li>' . $ulOprionFinFaconnage . '
									</ul>
								</td>
							</tr>';
				}
			}

			$txtAssemblage = $d->getTxtassemblage();
			if ($d->getTxtassemblageselect() != 'AUTRE' && $d->getTxtassemblageselect() != null) {
				$txtAssemblage = $d->getTxtassemblageselect();
			}

			$txtFinitionGeneral = $d->getTxtfaconnagefingenral();
			if ($d->getTxtfinitiongenralselect() != 'AUTRE' && $d->getTxtfinitiongenralselect() != null) {
				$txtFinitionGeneral = $d->getTxtfinitiongenralselect();
			}

			// $d=new HdQuote();
			$txtEmballageV2 = '';
			if ($d->getTypeemballage() != null) {
				$TAB_TXT_PACKING = $this->formatagePackingsQuoteForPdf($d->getId(), $d->getTypeemballage());
				if ($d->getTypeemballage() == 1) {
					$txtEmballageV2 = ' : au mieux : ';
				}
				if (count($TAB_TXT_PACKING) > 0) {
					$nbTotal = count($TAB_TXT_PACKING);
					$txtEmballageV2 = ' : ';
					foreach ($TAB_TXT_PACKING as $k => $txt) {
						$virgule = ($k == $nbTotal - 1) ? '' : ', ';
						$txtEmballageV2 .= $txt . $virgule;
					}
				}
			}
			$autreEmballage = ($d->getTxtemballage()) ? ' - ' . $d->getTxtemballage() : '';
			$txtEmballage = $txtEmballageV2;
			if (isset($autreEmballage) && !empty($autreEmballage)) {
				$txtEmballage = $txtEmballageV2 . $autreEmballage;
			}

			//
			if ($isGenericProduct == 1) {
				$txtEmballage = null;
			}

			$txtTransport = '';
			if ($d->getTxttransportselect() != null) {
				$txtTransport = $d->getTxttransportselect() . '<br>';
			}
			$txtExpedition = $txtTransport . $d->getTxtexpedition();

			$txtAdresseFacturation = $d->getAdressfacturationone() . ' ' . $d->getAdressfacturationtwo() . ' ' . $d->getZipcodefacturation() . ' ' . $d->getCityfacturation();
			$txtPrecision = $d->getTxtprecisionfacturation();
			$txtRemGeneral = $d->getTxtremgeneral();

			$trAssemblage = '';
			if ($txtAssemblage != '' && $txtAssemblage != 'SANS') {

				$str = '<ul>';
				$tabAssemblage = explode(';', $txtAssemblage);
				if (count($tabAssemblage) > 0) {
					foreach ($tabAssemblage as $t) {
						if ($t != '') {
							$str .= '<li>' . $t . '</li>';
						}
					}
				}
				$str .= '</ul>';

				$trAssemblage = '<tr><td style="border-top: 1px solid #ccc;" colspan="3">Assemblage et façonnage général : ' . $str . '</td></tr>';
			}

			$trFinitionGeneral = '';
			if ($txtFinitionGeneral != '') {
				$strFin = '<ul>';
				$tabFin = explode(';', $txtFinitionGeneral);
				if (count($tabFin) > 0) {
					foreach ($tabFin as $t) {
						if ($t != '') {
							$strFin .= '<li>' . $t . '</li>';
						}
					}
				}
				$strFin .= '</ul>';

				$trFinitionGeneral = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Finition général : ' . $strFin . '</td></tr>';
			}

			$trEmballage = '';
			if (isset($txtEmballage) && !empty($txtEmballage)) {
				$trEmballage = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Emballage ' . $txtEmballage . '</td></tr>';
			}

			$trRemGeneral = '';
			if ($txtRemGeneral != '') {
				$trRemGeneral = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Remarque générale : ' . $txtRemGeneral . '</td></tr>';
			}

			$trExpedition = '';
			if ($txtExpedition != '') {
				$trExpedition = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Livraison : ' . $txtExpedition . '</td></tr>';
			}

			$trAdresseFacturation = '';
			if (trim($txtAdresseFacturation) != '') {
				$trAdresseFacturation = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Adresse facturation : ' . $txtAdresseFacturation . '</td></tr>';
			}

			$trPrecision = '';
			if ($txtPrecision != '') {
				$trPrecision = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Précision : ' . $txtPrecision . '</td></tr>';
			}

			$html .= $trAssemblage . $trFinitionGeneral . $trEmballage . $trRemGeneral . $trExpedition . $trAdresseFacturation . $trPrecision;

			$html .= '<tr>
						<td colspan="2" style="border-top: 1px solid #ccc;" align="center"><b>Prix HT pour ' . $qte . ' ex: ' . $prix . ' ' . $currency . '</b></td>
					</tr>';


			//Le cas des variantes
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('h')->from('Admin\Entity\HdQtesVars', 'h')
				->where('h.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->orderBy('h.qte', 'ASC');
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				foreach ($results as $qv) {
					//$qv=new HdQtesVars();
					if ($qv->getQte() != $qte) {

						$prixVQT = number_format($qv->getPv(), 2);
						$prixVQT = str_replace(',', '', $prixVQT);

						$html .= '
						<tr>
							<td colspan="2" style="border-top: 1px solid #ccc;" align="center"><b>Prix HT pour ' . $qv->getQte() . ' ex: ' . $prixVQT . ' ' . $currency . ' </b></td>
						</tr>';
					}
				}
			}

			$html .= '</table>';

			// output the HTML content

			$pdf->writeHTML($html, true, false, true, false, '');

			if ($txtDescGeneral != '') {
				$txtDescGeneral = str_replace(['<div><br></div>'], '', $txtDescGeneral);
				$trDescGeneral = '<p><strong style="font-size:14px;">DESCRIPTION : </strong></p>' . $txtDescGeneral;
				$pdf->writeHTML($trDescGeneral, true, false, true, false, '');
			}


			// ---------------------------------------------------------
			$outFilet = null;
			$info = array();
			// Close and output PDF document
			$pdf_name = "LettreDevis_" . $idDevis . ".pdf";
			$pdf_namet = "LettreDevist_" . $idDevis . ".pdf";

			if ($typeAction == 1 || $typeAction == 2) {
				// $outFilet = $path_depot_pdf_devis . '\\' . $pdf_namet;
				$outFilet = 'C:\xampp\htdocs\myHD\public\ressources_myhd\PDF_PRINT\\' . $pdf_namet;
				// $outFile = 'D:\GIT\MYHD_MASTER\public\ressources_myhd\PDF_PRINT\DEVIS\\'.$pdf_name;
				// Save file
				$pdf->Output($outFilet, 'F');
				// var_dump($outFile);
				// Download
				// $pdf->Output ( $pdf_name, 'D' );
				// } elseif ($typeAction == 2) {
				// $outFile = $path_pdf_print . "/DEVIS/" . $pdf_name;
				// $outFilet = $path_depot_pdf_devis . '\\' . $pdf_namet;
				// Save file
				// $pdf->Output ( $outFilet, 'F' );
				// var_dump($outFile);
				// Download
				// $pdf->Output ( $pdf_name, 'D' );
			} else {
				$pdf->Output($pdf_name, 'I');
			}
			// $outFile = $path_depot_pdf_devis . '\\' . $pdf_name;
			$outFile = 'C:\xampp\htdocs\myHD\public\ressources_myhd\PDF_PRINT\\' . $pdf_name;

			if (file_exists($outFilet)) {
				error_log("traitement concatenation de 1 file  " . $outFilet);
				$files = [$outFilet,];
				$pdf = new Fpdi();
				foreach ($files as $file) {
					$pageCount = $pdf->setSourceFile($file);

					for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
						$pdf->AddPage();
						$pageId = $pdf->importPage($pageNo, '/MediaBox');
						// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
						$s = $pdf->useTemplate($pageId, 10, 10, 200);
					}
				}
				// $pdf->Output($outFile , 'FD');
				if ($typeAction == 2) {
					$pdf->Output($outFile, 'F');
					$info["path"] = $outFile;
					$info["name"] = $pdf_name;
				} else {
					$pdf->Output($outFile, 'FD');
				}
			}
			if (file_exists($outFilet) && file_exists($cgv)) {
				error_log("traitement concatenation de 2 file " . $cgvfile . " et " . $outFilet);
				$files = [
					$outFilet,
					$cgv
				];
				$pdf = new Fpdi();
				foreach ($files as $file) {
					$pageCount = $pdf->setSourceFile($file);

					for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
						$pdf->AddPage();
						$pageId = $pdf->importPage($pageNo, '/MediaBox');
						// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
						$s = $pdf->useTemplate($pageId, 10, 10, 200);
					}
				}
				// $pdf->Output($outFile , 'FD');
				if ($typeAction == 2) {
					$pdf->Output($outFile, 'F');
					$info["path"] = $outFile;
					$info["name"] = $pdf_name;
				} else {
					$pdf->Output($outFile, 'FD');
				}
			}
				unlink($outFilet);
			} else {

				// rename($outFilet, $outFile);
				if ($typeAction == 2) {
					$pdf->Output($outFile, 'F');
					$info["path"] = $outFile;
					$info["name"] = $pdf_name;
				} else {
					$pdf->Output($outFile, 'FD');
				}

			// ============================================================+
			// END OF FILE
			// ============================================================+
		}
		// exit ();
		return $info;
	}

	public function generatePdfDevisWtp($idJob, $typeAction, $signe = null)
	{
		$config = $this->getController()->getServiceLocator()->get('config');
		$path_depot_pdf_devis = $config['module_config']['path_depot_pdf_devis'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$logFile = 'public/log/controller_devis_createPDF.log';
		ini_set('error_log', $logFile);
		/*
		 * $typeAction=0 ===> affichage PDF
		 * $typeAction=1 ===> Sauvegarde + Telechargement PDF
		 * $typeAction=2 ===> Sauvegarde PDF
		 */
		$dNow = new \DateTime();
		$cgv = null;
		if ($idJob > 0) {
			// error_log("traitement devis num ".$idDevis);
			$d = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
			$idWTP = $d->getNumwtp();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $d->getIdjob());
			$elements = $qb->getQuery()->getResult();

			if (count($elements) > 0) {
				foreach ($elements as $e) {
					// $e=new HdElementsQuote();
					if ($e->getTxtsupport() == "AUTRE") {
						$TAB_PAPERS[$e->getId()] = $e->getTxtautresupport();
					} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
						$TAB_PAPERS[$e->getId()] = $admin_tools->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
					}
				}
			}
			/*
			 * $qb = $this->getEntityManager ()->createQueryBuilder ();
			 * $qb->select ( 'e' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.idfkquote = :idfkquote' )->setParameter ( 'idfkquote', $idDevis );
			 * $elements = $qb->getQuery ()->getResult ();
			 *
			 * if (count ( $elements ) > 0) {
			 * foreach ( $elements as $e ) {
			 * // $e=new HdElementsQuote();
			 * if ($e->getTxtsupport () == "AUTRE") {
			 * $TAB_PAPERS [$e->getId ()] = $e->getTxtautresupport ();
			 * } elseif ($e->getTxtsupport () > 0 && $e->getTxtgrammage ()) {
			 * $TAB_PAPERS [$e->getId ()] = $this->getPaperById ( $e->getTxtsupport (), $e->getTxtgrammage () );
			 * }
			 * }
			 * }
			 */
			// Infos client
			$nameCustomer = $adressClient = '';
			if ($d->getCustomerid()) {
				$nameCustomer = $this->getNameCustomer($d->getCustomerid());

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'c.idcustomer',
					'c.adresse',
					'c.zipcode',
					'c.city'
				))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $d->getCustomerid());
				$rs = $qb->getQuery()->getResult();
				$c = $rs[0];
				$adressClient = $c['adresse'] . ' ' . $c['zipcode'] . ' ' . $c['city'];
			}
			// GET CGV
			if ($d->getIdfksupplier() != null) {
				error_log("get CGV ");
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $d->getIdfksupplier()->getId())->setParameter('typefile', "CGV")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
				$query = $qb->getQuery();
				$fichiers = $query->getResult();
				if (count($fichiers) > 0) {
					$csvtmp = base64_decode($fichiers[0]->getPath());
					$cgvfile = $ROOT_DIR . 'public/' . $csvtmp;
					if (file_exists($cgvfile)) {
						$cgv = $cgvfile;
						error_log("file existe " . $cgvfile);
					} else {
						error_log("not existe file " . $cgvfile);
					}
				}
			}
			// Infos contact
			$contact = '';
			if ($d->getContactsid()) {
				$contact = $this->getContact($d->getContactsid());
			}
			// PREPRESS
			$optionPaoPrepress = array(
				'FPF' => 'Fichier PDF fourni',
				'FC' => 'Fichier PDF à composer',
				'FR' => 'Fichier réimpression sans changement',
				'RM' => 'Fichier réimpression avec modification'
			);
			$supplier = null;
			$infosFournisseur = array();
			if ($d->getIdfksupplier() != null) {
				$supplier = $d->getIdfksupplier();
				$infosFournisseur = $this->getInfosSupplierProfil($supplier->getId());
			}

			$companyName = $config['site_config']['name'];
			$companyTel = $config['site_config']['tel'];
			$companyDirection = $config['site_config']['gerant'];

			$commercialName = ($d->getCommercialname()) ? $d->getCommercialname() : $companyDirection;

			// create new PDF document
			$pdf = new TcPdfTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
			$pdf->setInfosSupplier($supplier, $infosFournisseur);
			$pdf->setCommercialInfos($commercialName, $companyName, $companyTel);
			// set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor('Havet digital');
			$pdf->SetTitle('LETTRE DEVIS WTP ' . $d->getNumwtp() . '/0');
			$pdf->SetSubject('LETTRE DEVIS WTP ' . $d->getNumwtp() . '/0');
			$pdf->SetKeywords('LETTRE DEVIS WTP ' . $d->getNumwtp() . '/0');

			// set default header data
			$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

			// set header and footer fonts
			$pdf->setHeaderFont(array(
				PDF_FONT_NAME_MAIN,
				'',
				PDF_FONT_SIZE_MAIN
			));
			$pdf->setFooterFont(array(
				PDF_FONT_NAME_DATA,
				'',
				PDF_FONT_SIZE_DATA
			));

			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
			$PDF_MARGIN_TOP = 55;
			// set margins
			// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

			// set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 56);

			// set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

			// set some language-dependent strings (optional)
			if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
				require_once(dirname(__FILE__) . '/lang/eng.php');
				$pdf->setLanguageArray($l);
			}

			// ---------------------------------------------------------

			// set font
			$fontname = 'markpro';
			$pdf->SetFont($fontname, '', 12);

			// add a page
			$pdf->AddPage();

			// set some text for example
			$nameContact = ($contact) ? $contact['firstname'] . ' ' . $contact['lastname'] : '';

			$civiliteContact = 'Bonjour';
			if (isset($contact) && !empty($contact)) {
				$gender = $contact['gendercontact'];
				$arrayMr = array(
					'M',
					'MR',
					'Mr.',
					'Dr.',
					'Prof.'
				);
				$arrayMme = array(
					'MISS',
					'Mme',
					'MRS',
					'Ms.',
					'Mrs.'
				);
				if (in_array($gender, $arrayMr)) {
					$civiliteContact = 'Monsieur';
				} elseif (in_array($gender, $arrayMme)) {
					$civiliteContact = 'Madame';
				}
			}
			$txtClient = $nameCustomer . "\n" . $nameContact . "\n" . $adressClient . "\n" . ($contact != null) ? $contact['emailcontact'] . "\n" . $contact['phone'] : '';

			$qte = $d->getQuantity();
			/*
			 * if ($d->getQuantityselect () > 0) {
			 * $qte = $d->getQuantityselect ();
			 * } elseif ($d->getQuantityselect () == 'AUTRE') {
			 * $qte = $d->getQuantity ();
			 * }
			 */
			$prix = $d->getPrice();
			// $txtPrix = 'PRIX HT POUR '.$qte.' ex ' . "\n" . $prix.' €';
			$txtPrix1 = 'PRIX HT POUR ' . $qte . ' EX ';
			$txtPrix2 = $prix . ' €';

			$txtSignature = '';
			$tabLigne = $this->getSignatureTextDevis($idJob, 1);
			if (count($tabLigne) > 0) {
				$txtSignature = '<p style="font-size:10px;">' . $tabLigne['l1'] . '<br>' . $tabLigne['l2'] . '<br>' . $tabLigne['l3'] . '<br>' . $tabLigne['l4'] . '</p>';
			}

			if ($txtSignature != '') {
				$pdf->setTxtSignature($txtSignature);
			}
			if ($signe != null) {

				$pdf->setSignaturedevis($signe);
			}
			// Multicell test
			$pdf->SetFont($fontname, '', 10);
			$pdf->MultiCell(120, 6, $txtClient, 0, 'L', 0, 0, '', '', true);

			// set color for background
			$pdf->SetFillColor(5, 7, 8);
			$pdf->SetTextColor(255, 255, 255);

			// Fit text on cell by reducing font size
			$pdf->SetFont($fontname, '', 9);
			$pdf->MultiCell(50, 1, $txtPrix1, 0, 'C', 1, 1, 148, 56, true, 0, false, true, 10, 'M', true);
			$pdf->SetFont($fontname, 'B', 14);
			$pdf->MultiCell(50, 1, $txtPrix2, 0, 'C', 1, 1, 148, 61, true, 0, false, true, 10, 'M', true);
			// print a block of text using Write()
			// $pdf->Write(0, $txt, '', 0, 'C', true, 0, false, false, 0);

			$pdf->SetTextColor(5, 7, 8);
			$pdf->SetFont($fontname, '', 10);
			$txtDate = 'LESQUIN LE ' . $dNow->format('d/m/Y');
			$pdf->MultiCell(60, 5, $txtDate, 0, 'L', 0, 0, '', 85, true);

			$pdf->SetFont($fontname, 'B', 10);
			$txtNdevis = 'Commande WTP N° ' . $d->getNumwtp() . '/0';
			$pdf->MultiCell(60, 5, $txtNdevis, 0, 'L', 0, 0, '', 92, true);

			$pdf->SetFont($fontname, '', 9);
			$txtBodyDevis = $civiliteContact . ',' . "\n" . 'Nous vous remercions pour votre demande et vous prions de trouver ci-dessous notre offre pour la réalisation suivante :';
			$pdf->MultiCell(0, 0, $txtBodyDevis, 0, 'L', 0, 0, '', 100, true);

			// create some HTML content
			/*
			 * $txtNbModel = $d->getTxtautrenbmodel ();
			 * if ($d->getTxtnbmodel () != 'AUTRE' && $d->getTxtnbmodel () != null) {
			 * $txtNbModel = $d->getTxtnbmodel ();
			 * }
			 */
			$trNbModel = '';
			$trDescGeneral = '';
			$Txtprepresspao = "";
			/*
			 * if ($txtNbModel != '' && $txtNbModel != 'SANS') {
			 * $trNbModel = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Modèles : ' . $txtNbModel . '</td></tr>';
			 * }
			 *
			 * $txtDescGeneral = $d->getTxtdescription ();
			 *
			 * if ($txtDescGeneral != '') {
			 * $txtDescGeneral = preg_replace('/\<br\b[^>]*>/i', '', $txtDescGeneral);
			 * $trDescGeneral = '<tr><td style="border-top: 1px solid #ccc;line-height:13px;" colspan="4">Description : ' . $txtDescGeneral . '</td></tr>';
			 * }
			 *
			 * if ($d->getTxtprepresspao () != '') {
			 * $Txtprepresspao = '- ' . $d->getTxtprepresspao ();
			 * }
			 */
			$html = '<h2></h2>
						<table border="0" cellspacing="0" cellpadding="4">
							<tr>
								<th></th>
								<th></th>
								<!--<th></th>
								<th></th>-->
							</tr>
							<tr style="background-color: #E6E7E8;">
								<td colspan="4" style="border-top: 1px solid #ccc;font-size:14px;"><strong>' . $d->getTitle() . '</strong></td>
							</tr>
							' . $trDescGeneral . $trNbModel . '    		
							<tr>
							<td colspan="4" style="border-top: 1px solid #ccc;">Prépresse : ' . $optionPaoPrepress['FPF'] . ' ' . $Txtprepresspao . '</td>
							</tr>
						';

			// Les elements
			if (count($elements) > 0) {
				foreach ($elements as $k => $e) {
					// Faconnage
					$txtFaconnage = $e->getTxtfaconnage();
					/*
					 * if ($e->getTxtfaconnageselect () != 'AUTRE' && $e->getTxtfaconnageselect () != null) {
					 * $txtFaconnage = $e->getTxtfaconnageselect ();
					 * }
					 */
					$pFaconnage = '';
					if ($txtFaconnage != '' && $txtFaconnage != 'SANS') {
						$pFaconnage = '<li>Assemblage et façonnage : ' . $txtFaconnage . '</li>';
					}
					// Finition
					$txtFinEl = $e->getTxtfinition();
					/*
					 * if ($e->getTxtfinitionselect () != 'AUTRE' && $e->getTxtfinitionselect () != null) {
					 * $txtFinEl = $e->getTxtfinitionselect ();
					 * }
					 */
					$pFinition = '';
					if ($txtFinEl != '' && $txtFinEl != 'SANS') {
						$pFinition = '<li>Finition : ' . $txtFinEl . '</li>';
					}
					$ulOprionFinFaconnage = $pFaconnage . $pFinition;

					/*
					 * if ($e->getTxtfinition () == '' && $e->getTxtfaconnage () == '') {
					 * $ulOprionFinFaconnage = '';
					 * }
					 */
					// error_log(print_r($ulOprionFinFaconnage,true));

					// txtFormatSelect
					$format = $e->getTxtformat();
					/*
					 * if ($e->getTxtFormatSelect () != 'AUTRE' && $e->getTxtFormatSelect () != null) {
					 * $format = $e->getTxtFormatSelect ();
					 * }
					 */
					// Impression txtprintselect
					$print = $e->getTxtprint();
					/*
					 * if ($e->getTxtprintselect () != 'AUTRE' && $e->getTxtprintselect () != null) {
					 * $print = $e->getTxtprintselect ();
					 * }
					 */
					// Description element nb page ...
					$elementdescription = ''; // $e->getTxtelementdescription ();
					/*
					 * if ($e->getTxtelementdescriptionselect () != 'AUTRE' && $e->getTxtelementdescriptionselect () != null) {
					 * $elementdescription = $e->getTxtelementdescriptionselect ();
					 * }
					 */
					if ($elementdescription != '') {
						$elementdescription = '<li>' . $elementdescription . '</li>';
					}
					// Format ouvert
					// $e=new HdElementsQuote();
					$fmtOuvert = '';
					$labelFmtFerme = '';
					/*
					 * if ($e->getTxtelementformatouvertselect () != 'AUTRE' && $e->getTxtelementformatouvertselect () != null) {
					 * $labelFmtFerme = 'fermé ';
					 * $fmtOuvert = '<li>Format ouvert : ' . $e->getTxtelementformatouvertselect () . '</li>';
					 * } else if ($e->getTxtelementformatouvert () != null) {
					 * $labelFmtFerme = 'fermé ';
					 * $fmtOuvert = '<li>Format ouvert : ' . $e->getTxtelementformatouvert () . '</li>';
					 * }
					 */
					$html .= '<tr>
								<td style="border-top: 1px solid #ccc;width:20%;">' . $e->getElementtitle() . '</td>
								<td style="border-top: 1px solid #ccc;width:80%;">
									<ul>
										<li>Format ' . $labelFmtFerme . ': ' . $format . '</li>
										' . $fmtOuvert . $elementdescription . '		
										<li>Support : ' . $TAB_PAPERS[$e->getId()] . ' </li>
										<li>Impression : ' . $print . '</li>' . $ulOprionFinFaconnage . '
									</ul>
								</td>
							</tr>';
				}
			}

			$txtAssemblage = $txtFinitionGeneral = ''; // $d->getTxtassemblage ();
			/*
			 * if ($d->getTxtassemblageselect () != 'AUTRE' && $d->getTxtassemblageselect () != null) {
			 * $txtAssemblage = $d->getTxtassemblageselect ();
			 * }
			 */
			$txtFinitionGeneral = $d->getFinishingNotes() . ' ' . $d->getFinishingInformations(); // $d->getTxtfaconnagefingenral ();
			/*
			 * if ($d->getTxtfinitiongenralselect () != 'AUTRE' && $d->getTxtfinitiongenralselect () != null) {
			 * $txtFinitionGeneral = $d->getTxtfinitiongenralselect ();
			 * }
			 */
			// $d=new HdQuote();
			$txtEmballageV2 = $txtEmballage = '';
			/*
			 * if ($d->getTypeemballage () != null) {
			 * $TAB_TXT_PACKING = $this->formatagePackingsQuoteForPdf ( $d->getId (), $d->getTypeemballage () );
			 * if ($d->getTypeemballage () == 1) {
			 * $txtEmballageV2 = ' : au mieux : ';
			 * }
			 * if (count ( $TAB_TXT_PACKING ) > 0) {
			 * $nbTotal = count ( $TAB_TXT_PACKING );
			 * $txtEmballageV2 = ' : ';
			 * foreach ( $TAB_TXT_PACKING as $k => $txt ) {
			 * $virgule = ($k == $nbTotal - 1) ? '' : ', ';
			 * $txtEmballageV2 .= $txt . $virgule;
			 * }
			 * }
			 * }
			 */
			$autreEmballage = ($d->getTxtemballage()) ? ' ' . $d->getTxtemballage() : '';
			// $txtEmballage = $txtEmballageV2;
			if (isset($autreEmballage) && !empty($autreEmballage)) {
				$txtEmballage = $txtEmballageV2 . $autreEmballage;
			}
			/*
			 * $txtTransport = '';
			 * if ($d->getTxttransportselect () != null) {
			 * $txtTransport = $d->getTxttransportselect () . '<br>';
			 * }
			 * $txtExpedition = $txtTransport . $d->getTxtexpedition ();
			 */
			$txtExpedition = $txtAdresseFacturation = '';
			$adlivraison = $this->getEntityManager()->getRepository('Admin\Entity\HdCommandeHasAdresseLivraison')->findBy([
				'idCommande' => $d->getIdjob(),
				'idcustomer' => $d->getCustomerid()
			]);
			foreach ($adlivraison as $liv) {
				$adliv = $liv->getIdAdresseLivraison();
				if ($txtExpedition)
					$txtExpedition .= '<br>';
				$txtExpedition .= $adliv->getLibelle() . ' - ' . $liv->getQuantite() . ' ex - ';
				$txtExpedition .= $adliv->getAdresse1() . ' ' . $adliv->getAdresse2() . ' ' . $adliv->getAdresse3() . ' ' . $adliv->getCodePostal() . ' ' . $adliv->getVille();
				$txtExpedition .= '<br>Contact : ' . $adliv->getPrenomcontact() . ' ' . $adliv->getNomcontact() . " - Tél: " . $adliv->getTelephone() . " - " . $adliv->getEmail();
			}
			$adfacturation = $this->getEntityManager()->getRepository('Admin\Entity\HdCommandeHasAdresseFacturation')->findBy([
				'idCommande' => $d->getIdjob(),
				'idcustomer' => $d->getCustomerid()
			]);
			foreach ($adfacturation as $f) {
				$adf = $f->getIdAdresseFacturation();
				$txtAdresseFacturation = $adf->getLibelle() . ' ' . $adf->getAdresse1() . ' ' . $adf->getAdresse2() . ' ' . $adf->getAdresse3() . ' ' . $adf->getCodePostal() . ' ' . $adf->getVille();
				$name_Contact = $adf->getPrenomcontact() . ' ' . $adf->getNomcontact();
				$phone_contact = $adf->getTelephone();
				$mail_contact = $adf->getEmail();
			}
			/*
			 * $ad = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdAdresseLivraison' )->findBy ( [
			 * 'isAdresseFacture' => 1,
			 * 'idCostomer' => $d->getCustomerid()
			 * ] );
			 * $txtAdresseFacturation = $ad != null ? $ad[0]->getLibelle().' '.$ad[0]->getAdresse1 () . ' ' . $ad[0]->getAdresse2 (). ' ' . $ad[0]->getAdresse3 () . ' ' . $ad[0]->getCodePostal () . ' ' . $ad[0]->getVille ():'';
			 * $name_Contact = $ad != null ? $ad[0]->getPrenomcontact() .' '. $ad[0]->getNomcontact():'';
			 * $phone_contact = $ad != null ? $ad[0]->getTelephone():'';
			 * $mail_contact = $ad != null ? $ad[0]->getEmail():'';
			 * /* $txtPrecision = $d->getTxtprecisionfacturation ();
			 */
			$txtRemGeneral = $d->getPrintingNotes();

			$trAssemblage = $trExpedition = $trRemGeneral = $trPrint = $trEmballage = $trFinitionGeneral = '';
			/*
			 * if ($txtAssemblage != '' && $txtAssemblage != 'SANS') {
			 * $trAssemblage = '<tr><td style="border-top: 1px solid #ccc;" colspan="3">Assemblage et façonnage général : ' . $txtAssemblage . '</td></tr>';
			 * }
			 */
			if ($txtRemGeneral != '') {
				$trPrint = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Impression générale : ' . $txtRemGeneral . '</td></tr>';
			}

			if ($txtFinitionGeneral != '') {
				$trFinitionGeneral = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Finition général : ' . $txtFinitionGeneral . '</td></tr>';
			}
			/* */
			if (isset($txtEmballage) && !empty($txtEmballage)) {
				$trEmballage = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Emballage : ' . $txtEmballage . '</td></tr>';
			}
			/*
			 * $trRemGeneral = '';
			 * if ($txtRemGeneral != '') {
			 * $trRemGeneral = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Remarque générale : ' . $txtRemGeneral . '</td></tr>';
			 * }
			 * /*
			 */
			$trExpedition = '';
			if ($txtExpedition != '') {
				$trExpedition = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Livraison : ' . $txtExpedition . '</td></tr>';
			}

			$trAdresseFacturation = '';
			if ($txtAdresseFacturation != '') {
				$trAdresseFacturation = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Adresse facturation : ' . $txtAdresseFacturation; // . '</td></tr>';

				$trAdresseFacturation .= '<br>Contact facturation : ' . $name_Contact . " - Tél: " . $phone_contact . ' - ' . $mail_contact . '</td></tr>'; //
				$trAdresseFacturation .= $d->getCodeimputation() != null || $d->getNumbdcexterne() != null ? '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Code imputation : ' . $d->getCodeimputation() . ' - Réf externe : ' . $d->getNumbdcexterne() . '</td></tr>' : '';
				$trAdresseFacturation .= $d->getComment() != null ? '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Commentaire : ' . $d->getComment() . '</td></tr>' : '';
			}

			$trPrecision = '';
			/*
			 * if ($txtPrecision != '') {
			 * $trPrecision = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Précision : ' . $txtPrecision . '</td></tr>';
			 * }
			 */
			$html .= $trAssemblage . $trPrint . $trFinitionGeneral . $trEmballage . $trRemGeneral . $trExpedition . $trAdresseFacturation . $trPrecision;

			$html .= '<tr><td colspan="2" style="border-top: 1px solid #ccc;" align="center"><b>Prix HT pour ' . $qte . ' ex: ' . $prix . ' €</b></td></tr></table>';

			// output the HTML content
			$pdf->writeHTML($html, true, false, true, false, '');

			// ---------------------------------------------------------
			$outFilet = null;
			$info = array();
			// Close and output PDF document
			$pdf_name = "LettreDevis_W" . $idWTP . ".pdf";
			$pdf_namet = "LettreDevist_W" . $idWTP . ".pdf";

			if ($typeAction == 1 || $typeAction == 2) {
				$outFilet = $path_depot_pdf_devis . '\\' . $pdf_namet;
				// $outFile = 'D:\GIT\MYHD_MASTER\public\ressources_myhd\PDF_PRINT\DEVIS\\'.$pdf_name;
				// Save file
				$pdf->Output($outFilet, 'F');
				// var_dump($outFile);
				// Download
				// $pdf->Output ( $pdf_name, 'D' );
				// } elseif ($typeAction == 2) {
				// $outFile = $path_pdf_print . "/DEVIS/" . $pdf_name;
				// $outFilet = $path_depot_pdf_devis . '\\' . $pdf_namet;
				// Save file
				// $pdf->Output ( $outFilet, 'F' );
				// var_dump($outFile);
				// Download
				// $pdf->Output ( $pdf_name, 'D' );
			} else {
				$pdf->Output($pdf_name, 'I');
			}
			$outFile = $path_depot_pdf_devis . '\\' . $pdf_name;

			if (file_exists($outFilet) && file_exists($cgv)) {
				error_log("traitement concatenation de 2 file " . $cgvfile . " et " . $outFilet);
				$files = [
					$outFilet,
					$cgv
				];
				$pdf = new Fpdi();
				foreach ($files as $file) {
					$pageCount = $pdf->setSourceFile($file);

					for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
						$pdf->AddPage();
						$pageId = $pdf->importPage($pageNo, '/MediaBox');
						// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
						$s = $pdf->useTemplate($pageId, 10, 10, 200);
					}
				}
				// $pdf->Output($outFile , 'FD');
				if ($typeAction == 2) {
					$pdf->Output($outFile, 'F');
					$info["path"] = $outFile;
					$info["name"] = $pdf_name;
				} else {
					$pdf->Output($outFile, 'FD');
				}
				unlink($outFilet);
			} else {

				// rename($outFilet, $outFile);
				if ($typeAction == 2) {
					$pdf->Output($outFile, 'F');
					$info["path"] = $outFile;
					$info["name"] = $pdf_name;
				} else {
					$pdf->Output($outFile, 'FD');
				}
			}
			// ============================================================+
			// END OF FILE
			// ============================================================+
		}
		// exit ();
		return $info;
	}

	public function getCustomerContactByEmail($email)
	{
		$tab = array();
		$idContact = $idCustomer = '';
		if ($email != '') {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcontact',
				'c.customerid'
			))->from('Admin\Entity\Contact', 'c')->where('c.emailcontact = :emailcontact')->setParameter('emailcontact', $email);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$c = $rs[0];
				$idContact = $c['idcontact'];
				$idCustomer = $c['customerid'];
			}
		}
		if ($idContact > 0 && $idCustomer) {
			$tab = array(
				'ID_CONTACT' => $idContact,
				'ID_CUSTOMER' => $idCustomer
			);
		}
		return $tab;
	}

	public function checkSearchedCustomer($email)
	{
		$id = 0;
		if ($email != '') {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdSearchedCustomer', 'c')->where('c.mail = :mail')->setParameter('mail', $email);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$c = $rs[0];
				$id = $c['id'];
			}
		}
		return $id;
	}

	public function manageSearchedCustomer(array $data)
	{
		$f = new HdSearchedCustomer();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdSearchedCustomer', $data['ID']);

		try {
			(isset($data['EMAIL'])) ? $f->setMail($data['EMAIL']) : '';
			(isset($data['ID_CUSTOMER'])) ? $f->setIdcustomer($data['ID_CUSTOMER']) : '';
			(isset($data['ID_CONTACT'])) ? $f->setIdcontact($data['ID_CONTACT']) : '';
			(isset($data['ETAT_SEARCHE'])) ? $f->setEtatsearch($data['ETAT_SEARCHE']) : '';

			(isset($data['IS_CALL'])) ? $f->setIscalled($data['IS_CALL']) : '';
			(isset($data['COMMENT_CALL'])) ? $f->setCommentcall($data['COMMENT_CALL']) : '';
			(isset($data['DATE_CALL'])) ? $f->setDatecall($data['DATE_CALL']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id = $f->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function getNbDemandesOffres($idDevis)
	{
		$nb_demandes = 0;
		$nb_offre = 0;
		if ($idDevis > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idRfq'
			))->from('Admin\Entity\HdRfq', 'c')->where('c.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
			$rs = $qb->getQuery()->getResult();
			$nb_demandes = count($rs);
			if (count($rs) > 0) {
				foreach ($rs as $rfq) {
					$idRfq = $rfq['idRfq'];
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array(
						'COUNT(o.id) as NB_OFFRE'
					))->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq = :idfkrfq')->setParameter('idfkrfq', $idRfq);
					$rs_offre = $qb->getQuery()->getResult();
					if (count($rs_offre) > 0) {
						$nb_offre += $rs_offre[0]['NB_OFFRE'];
					}
				}
			}
			// NB OFFRES
		}
		return array(
			$nb_demandes,
			$nb_offre
		);
	}

	public function getContentTemplateMail($type_email)
	{
		$dataTplMail = '';
		new HdTemplateEmail();
		if (isset($type_email) && !empty($type_email)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id',
				't.subjectEmail',
				't.contentEmail',
				't.nameEmail',
				't.typeEmail',
				't.urlImage',
				't.nameEmail',
				't.sourceMail',
				't.isAutoEnvoi'
			))->from('Admin\Entity\HdTemplateEmail', 't')->where('t.typeEmail = :typeEmail')->setParameter('typeEmail', $type_email);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$dataTplMail = $rs[0];
			}
		}
		return $dataTplMail;
	}

	public function getConfigurationTemplateMail($idtemplate)
	{
		$dataTplMail = null;
		// new HdTemplateMailConf();
		if (isset($idtemplate) && !empty($idtemplate)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('ct')->from('Admin\Entity\HdTemplateMailConf', 'ct')->where('ct.idTemplate = :idtemplate')->setParameter('idtemplate', $idtemplate);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				return $rs;
			}
		}
		return $dataTplMail;
	}

	public function checkMailExistance($email_address)
	{
		$success = true;
		/*
		 * if (isset ( $email_address ) && ! empty ( $email_address )) {
		 *
		 * $config = $this->getController ()->getServiceLocator ()->get ( 'config' );
		 * $access_key = $config ['mailboxlayerAPI_config'] ['access_key'];
		 *
		 * // var_dump($access_key);
		 *
		 * $urlApi = 'http://apilayer.net/api/check?access_key=' . $access_key . '&email=' . $email_address . '&smtp=1&format=1';
		 * // Initialize CURL:
		 * $ch = curl_init ( $urlApi );
		 * curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
		 *
		 * // Store the data:
		 * $json = curl_exec ( $ch );
		 * curl_close ( $ch );
		 *
		 * // Decode JSON response:
		 * $validationResult = json_decode ( $json, true );
		 *
		 * if ($validationResult ['mx_found'] == true && $validationResult ['format_valid'] == true) {
		 * $success = true;
		 * }
		 * }
		 */
		return $success;
	}

	public function manageCustomer(array $data)
	{
		$c = new Customer();
		if (isset($data['idcustomer']) && $data['idcustomer'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\Customer', $data['idcustomer']);
		try {
			(isset($data['intraprintcode'])) ? $c->setIntraprintcode($data['intraprintcode']) : '';
			(isset($data['fabname'])) ? $c->setFabname($data['fabname']) : '';
			(isset($data['namecustomer'])) ? $c->setNamecustomer($data['namecustomer']) : '';
			(isset($data['siret'])) ? $c->setSiret($data['siret']) : '';
			// Adresse expédition
			(isset($data['adresse'])) ? $c->setAdresse($data['adresse']) : '';
			(isset($data['city'])) ? $c->setCity($data['city']) : '';
			(isset($data['zipcode'])) ? $c->setZipcode($data['zipcode']) : '';
			(isset($data['country'])) ? $c->setCountry($data['country']) : '';
			(isset($data['phone'])) ? $c->setPhone($data['phone']) : '';
			(isset($data['tvaintra'])) ? $c->setTvainra($data['tvaintra']) : '';
			(isset($data['representative'])) ? $c->setRepresentative($data['representative']) : '';
			(isset($data['methodeReglement'])) ? $c->setMethodereglement($data['methodeReglement']) : '';
			(isset($data['modeReglement'])) ? $c->setModereglement($data['modeReglement']) : '';
			(isset($data['delaiReglement'])) ? $c->setDelaireglement($data['delaiReglement']) : '';
			(isset($data['name_contact_facturation'])) ? $c->setNameContactFacturation($data['name_contact_facturation']) : '';
			(isset($data['tel_contact_facturation'])) ? $c->setTelContactFacturation($data['tel_contact_facturation']) : '';
			(isset($data['mail_contact_facturation'])) ? $c->setMailContactFacturation($data['mail_contact_facturation']) : '';
			// Adresse de facturation
			(isset($data['adresse_facturation'])) ? $c->setAdresseFacturation($data['adresse_facturation']) : '';
			(isset($data['city_facturation'])) ? $c->setCityFacturation($data['city_facturation']) : '';
			(isset($data['zipcode_facturation'])) ? $c->setZipcodeFacturation($data['zipcode_facturation']) : '';
			(isset($data['country_facturation'])) ? $c->setCountryFacturation($data['country_facturation']) : '';
			(isset($data['enabled'])) ? $c->setEnabled($data['enabled']) : '';
			(isset($data['customerMarginCode'])) ? $c->setCustomermargincode($data['customerMarginCode']) : '';
			(isset($data['isactive'])) ? $c->setIsactive($data['isactive']) : '';
			(isset($data['isactivewebtoprint'])) ? $c->setIsactivewebtoprint($data['isactivewebtoprint']) : '';
			// Les champs ajouter après crm
			(isset($data['creationdate'])) ? $c->setCreationdate($data['creationdate']) : '';
			(isset($data['updatedate'])) ? $c->setUpdatedate($data['updatedate']) : '';
			(isset($data['emailprincipal'])) ? $c->setEmailprincipal($data['emailprincipal']) : '';
			(isset($data['secteur'])) ? $c->setSecteur($data['secteur']) : '';
			(isset($data['effectif'])) ? $c->setEffectif($data['effectif']) : '';
			(isset($data['formsociete'])) ? $c->setFormsociete($data['formsociete']) : '';
			(isset($data['caannuel'])) ? $c->setCaannuel($data['caannuel']) : '';
			(isset($data['nbvisites'])) ? $c->setNbvisites($data['nbvisites']) : '';
			(isset($data['tauxmarge'])) ? $c->setTauxmarge($data['tauxmarge']) : '';
			(isset($data['typeclient'])) ? $c->setTypeclient($data['typeclient']) : '';
			(isset($data['expert'])) ? $c->setExpert($data['expert']) : '';
			(isset($data['fax'])) ? $c->setFax($data['fax']) : '';
			(isset($data['siteweb'])) ? $c->setSiteweb($data['siteweb']) : '';
			(isset($data['domaineactivites'])) ? $c->setDomaineactivites($data['domaineactivites']) : '';
			(isset($data['filiale'])) ? $c->setFiliale($data['filiale']) : '';
			(isset($data['siren'])) ? $c->setSiren($data['siren']) : '';
			(isset($data['secteurgeo'])) ? $c->setSecteurgeo($data['secteurgeo']) : '';
			(isset($data['codeape'])) ? $c->setCodeape($data['codeape']) : '';
			(isset($data['nbvisitesarealise'])) ? $c->setNbvisitesarealise($data['nbvisitesarealise']) : '';
			(isset($data['notegenerale'])) ? $c->setNotegenerale($data['notegenerale']) : '';
			(isset($data['lastvisite'])) ? $c->setLastvisite($data['lastvisite']) : '';
			(isset($data['limitCsafe'])) ? $c->setLimitCsafe($data['limitCsafe']) : '';
			(isset($data['notecreditsafe'])) ? $c->setNotecreditsafe($data['notecreditsafe']) : '';
			(isset($data['datecreditsafe'])) ? $c->setDatecreditsafe($data['datecreditsafe']) : '';
			(isset($data['tva'])) ? $c->setTva($data['tva']) : '';
			(isset($data['codebp'])) ? $c->setCodebp($data['codebp']) : '';
			(isset($data['numerocpt'])) ? $c->setNumerocpt($data['numerocpt']) : '';
			(isset($data['domiciliation'])) ? $c->setDomiciliation($data['domiciliation']) : '';
			(isset($data['codeguichet'])) ? $c->setCodeguichet($data['codeguichet']) : '';
			(isset($data['clerib'])) ? $c->setClerib($data['clerib']) : '';
			(isset($data['domiciliationiban'])) ? $c->setDomiciliationiban($data['domiciliationiban']) : '';

			(isset($data['descgeneral'])) ? $c->setDescgeneral($data['descgeneral']) : '';

			(isset($data['caprevisionnel'])) ? $c->setCaprevisionnel($data['caprevisionnel']) : '';
			(isset($data['remfinancier'])) ? $c->setRemfinancier($data['remfinancier']) : '';
			(isset($data['isglobalblocked'])) ? $c->setIsglobalblocked($data['isglobalblocked']) : '';

			(isset($data['metiersmyhd'])) ? $c->setMetiersmyhd($data['metiersmyhd']) : '';


			(isset($data['isdealer'])) ? $c->setIsdealer($data['isdealer']) : '';
			(isset($data['currencyId'])) ? $c->setCurrencyId($data['currencyId']) : '';

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$tools_id = $c->getIdcustomer();
		} catch (Exception $e) {
			$tools_id = null;
		}

		return $tools_id;
	}

	public function getRepresentativeCode($representativemail)
	{
		$representativecode = 1; // Default gonzague
		if (isset($representativemail) && !empty($representativemail)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			new Representative();
			$qb->select(array(
				'r.representativecode'
			))->from('Admin\Entity\Representative', 'r')->where('r.representativemail = :representativemail')->setParameter('representativemail', $representativemail)->andWhere('r.representativeactive = 1');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['representativecode'] > 0) {
					$representativecode = $rs[0]['representativecode'];
				}
			}
		}
		return $representativecode;
	}

	public function getRepresentativeCodeByIdclient($idCustomer)
	{
		$commercialCode = $commercialName = '';
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.customermargincode',
				'c.representative'
			))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idCustomer);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$c = $rs[0];

				$representative = $c['representative'];
				if ($representative > 0) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					// new Representative();
					$qb->select(array(
						'r.representativecode',
						'r.representativename'
					))->from('Admin\Entity\Representative', 'r')->where('r.representativecode = :representativecode')->setParameter('representativecode', $representative);
					$rs_r = $qb->getQuery()->getResult();
					if (count($rs_r) > 0) {
						$r = $rs_r[0];
						$commercialName = $r['representativename'];
						$commercialCode = $r['representativecode'];
					}
				}
			}
		}
		return array($commercialCode, $commercialName);
	}

	public function getRepresentative($representativecode)
	{
		$representative = null;
		if ($representativecode > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			new Representative();
			$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativecode = :representativecode')->setParameter('representativecode', $representativecode);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$representative = $rs[0];
			}
		}
		return $representative;
	}

	public function getIdCustomerByCode($intraprintcode)
	{
		$idCustomer = 0;
		if (isset($intraprintcode) && !empty($intraprintcode)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.intraprintcode = :intraprintcode')->setParameter('intraprintcode', $intraprintcode);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idCustomer = $rs[0]['idcustomer'];
			}
		}
		return $idCustomer;
	}

	public function getIdContact($customerid, $emailcontact, $firstname = null, $lastname = null)
	{
		$idcontact = 0;
		if ($customerid > 0 && $emailcontact != '') {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcontact'
			))->from('Admin\Entity\Contact', 'c')->where('c.customerid = :customerid')->setParameter('customerid', $customerid)->andWhere('c.emailcontact LIKE :emailcontact')->setParameter('emailcontact', $emailcontact);
			if ($firstname != null && $lastname != null) {
				$qb->andWhere('c.firstname LIKE :firstname')->setParameter('firstname', $firstname)->andWhere('c.lastname LIKE :lastname')->setParameter('lastname', $lastname);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idcontact = $rs[0]['idcontact'];
			}
		}
		return $idcontact;
	}

	public function getIdUser($idCustomer, $idContact)
	{
		$iduser = 0;
		if ($idCustomer > 0 && $idContact > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'u.iduser'
			))->from('Admin\Entity\User', 'u')->where('u.idcustomer = :idcustomer')->setParameter('idcustomer', $idCustomer)->andWhere('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $idContact);
			$query = $qb->getQuery();
			$results = $query->getResult();
			if (count($results) > 0) {
				$iduser = $results[0]['iduser'];
			}
		}
		return $iduser;
	}

	public function calculatePriceForQuote($quantity, $idFamily)
	{
		$price = $priceMax = $qteMax = 0;
		if ($quantity > 0 && $idFamily > 0) {
			// new HdPriceList();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'p.qtemax',
				'p.price'
			))->from('Admin\Entity\HdPriceList', 'p')->where('p.idfkfamily = :idfkfamily')->setParameter('idfkfamily', $idFamily)->andWhere('p.qtemin < :qtemin')->setParameter('qtemin', $quantity)->andWhere('p.qtemax >= :qtemax')->setParameter('qtemax', $quantity);
			$results = $qb->getQuery()->getResult();
			// var_dump(count ( $results ));
			if (count($results) > 0) {
				$priceMax = $results[0]['price'];
				$qteMax = $results[0]['qtemax'];
			} else {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('MAX(p.qtemax) as QTEMAX')->from('Admin\Entity\HdPriceList', 'p')->where('p.idfkfamily = :idfkfamily')->setParameter('idfkfamily', $idFamily);
				$rs = $qb->getQuery()->getResult();
				// var_dump($rs);
				if (count($rs) > 0) {
					$qteMax = $rs[0]['QTEMAX'];
					if ($qteMax > 0) {
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select(array(
							'p.price'
						))->from('Admin\Entity\HdPriceList', 'p')->where('p.idfkfamily = :idfkfamily')->setParameter('idfkfamily', $idFamily)->andWhere('p.qtemax = :qtemax')->setParameter('qtemax', $qteMax);
						$rs_q = $qb->getQuery()->getResult();
						if (count($rs_q) > 0) {
							$priceMax = $rs_q[0]['price'];
						}
					}
				}
			}

			$price = ($quantity * $priceMax) / $qteMax;
		}

		return number_format($price, 2);
	}
	
	public function manageTechnicalGroups(array $data)
	{
		// $t = new HdTechnicalGroups();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdTechnicalGroups', $data['ID']);
		try {
			(isset($data['CODE'])) ? $t->setCode($data['CODE']) : '';
			(isset($data['VALEUR'])) ? $t->setValeur($data['VALEUR']) : '';
			(isset($data['TYPE'])) ? $t->setTypegroup($data['TYPE']) : '';

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}

		return $tools_id;
	}
	
	public function getNbJobsByIdStatesOrStatus($id, $type)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$select = $qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j');
		// ->where ( 'j.jobstatesid = :jobstatesid' )->setParameter ( 'jobstatesid', $id );

		if ($type == 1) {
			$select->where('j.jobstatesid = :jobstatesid')->setParameter('jobstatesid', $id);
		} else if ($type == 2) {
			$select->where('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $id);
		}

		$result = $qb->getQuery()->getResult();
		$nb = (isset($result[0]["NB"])) ? $result[0]["NB"] : 0;
		return $nb;
	}
	
	public function getNbFacturesByState($id)
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$select = $qb->select('COUNT(f.id) as NB')->from('Admin\Entity\HdFacture', 'f')->where('f.etat = :etat')->setParameter('etat', $id);
		$result = $qb->getQuery()->getResult();
		$nb = (isset($result[0]["NB"])) ? $result[0]["NB"] : 0;
		return $nb;
	}
	
	public function getRepresentativeByIdcrm($idcrm)
	{
		$id = 0;
		if (isset($idcrm) && !empty($idcrm)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r.idrepresentative'
			))->from('Admin\Entity\Representative', 'r')->where('r.idcrm = :idcrm')->setParameter('idcrm', $idcrm);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['idrepresentative'] > 0) {
					$id = $rs[0]['idrepresentative'];
				}
			}
		}
		return $id;
	}
	
	public function getRepresentativeCodeByIdcrm($idcrm)
	{
		$representativecode = 6; // Default gonzague
		if (isset($idcrm) && !empty($idcrm)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r.representativecode'
			))->from('Admin\Entity\Representative', 'r')->where('r.idcrm = :idcrm')->setParameter('idcrm', $idcrm);
			// ->andWhere ( 'r.representativeactive = 1' )

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['representativecode'] > 0) {
					$representativecode = $rs[0]['representativecode'];
				}
			}
		}
		return $representativecode;
	}
	
	public function getRepresentativeInfosByIdcrm($idcrm)
	{
		$representativecode = 6; // Default gonzague
		$representativename = 'Gonzague HAVET';
		if (isset($idcrm) && !empty($idcrm)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r.representativecode',
				'r.representativename'
			))->from('Admin\Entity\Representative', 'r')->where('r.idcrm = :idcrm')->setParameter('idcrm', $idcrm);
			// ->andWhere ( 'r.representativeactive = 1' )

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['representativecode'] > 0) {
					$representativecode = $rs[0]['representativecode'];
					$representativename = $rs[0]['representativename'];
				}
			}
		}
		return array(
			$representativecode,
			$representativename
		);
	}
	
	public function getIdCrmByRepCode($code)
	{
		$idCrm = null; // Default gonzague
		if (isset($code) && !empty($code)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r.idcrm'
			))->from('Admin\Entity\Representative', 'r')->where('r.representativecode = :representativecode')->setParameter('representativecode', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['idcrm'] > 0) {
					$idCrm = $rs[0]['idcrm'];
				}
			}
		}
		return $idCrm;
	}

	public function manageRepresentative(array $data)
	{
		$r = new Representative();
		if (isset($data['ID']) && $data['ID'] > 0)
			$r = $this->getEntityManager()->find('Admin\Entity\Representative', $data['ID']);
		try {
			(isset($data['representativeseq'])) ? $r->setRepresentativeseq($data['representativeseq']) : '';
			(isset($data['representativecode'])) ? $r->setRepresentativecode($data['representativecode']) : '';
			(isset($data['representativename'])) ? $r->setRepresentativename($data['representativename']) : '';

			(isset($data['gender'])) ? $r->setGender($data['gender']) : '';
			(isset($data['firstname'])) ? $r->setFirstname($data['firstname']) : '';
			(isset($data['lastname'])) ? $r->setLastname($data['lastname']) : '';

			(isset($data['representativemail'])) ? $r->setRepresentativemail($data['representativemail']) : '';
			(isset($data['representativeactive'])) ? $r->setRepresentativeactive($data['representativeactive']) : '';
			(isset($data['autoSendMail'])) ? $r->setAutoSendMail($data['autoSendMail']) : '';
			(isset($data['adress'])) ? $r->setAdress($data['adress']) : '';
			(isset($data['city'])) ? $r->setCity($data['city']) : '';
			(isset($data['zipcode'])) ? $r->setZipcode($data['zipcode']) : '';
			(isset($data['country'])) ? $r->setCountry($data['country']) : '';
			(isset($data['phone'])) ? $r->setPhone($data['phone']) : '';
			(isset($data['fax'])) ? $r->setFax($data['fax']) : '';
			(isset($data['company'])) ? $r->setCompany($data['company']) : '';
			(isset($data['establishment'])) ? $r->setEstablishment($data['establishment']) : '';
			(isset($data['repcomm'])) ? $r->setRepcomm($data['repcomm']) : '';
			(isset($data['idcrm'])) ? $r->setIdcrm($data['idcrm']) : '';

			$this->getEntityManager()->persist($r);
			$this->getEntityManager()->flush();
			$tools_id = $r->getIdrepresentative();
		} catch (Exception $e) {
			// var_dump ( $e );
			$tools_id = null;
		}

		return $tools_id;
	}

	/**
	 * Devis accepté pour commande
	 * Pour la société ACE
	 * En la personne de Mme DERTYUT Laurence
	 * Le 12 /12/2109 à 7 H 20
	 */
	public function getSignatureTextDevis($idDevis, $isWTP = 0)
	{
		$ligne = null;
		if ($isWTP) {
			$j = $this->getEntityManager()->find('Admin\Entity\Job', $idDevis);
			$l1 = 'Devis accepté pour commande';
			$idCustomer = $j->getCustomerid();
			$nameCustomer = '';
			if ($idCustomer > 0) {
				$nameCustomer = $this->getNameCustomer($idCustomer, 1);
			}
			$l2 = 'Pour la société ' . $nameCustomer;

			// $namePersonne = $this->getUserAcceptationDevis ( $idDevis );
			$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());

			$l3 = $contact != null ? 'En la personne de ' . $contact->getFirstname() . ' ' . $contact->getLastname() : '';
			// $l3 = 'Via la plateforme WTP';

			$dateAcceptation = $j->getDate();

			$l4 = 'Le ' . $dateAcceptation->format('d/m/Y');

			$ligne = array(
				'l1' => $l1,
				'l2' => $l2,
				'l3' => $l3,
				'l4' => $l4
			);
		} elseif ($idDevis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				// $q=new HdQuote();
				if ($q->getQuotestatus() == $this::DEVIS_ACCEPTE) {
					$l1 = 'Devis accepté pour commande';
					$idCustomer = $q->getIdfkclient();
					$nameCustomer = '';
					if ($idCustomer > 0) {
						$nameCustomer = $this->getNameCustomer($idCustomer, 1);
					}
					$l2 = 'Pour la société ' . $nameCustomer;

					$namePersonne = $this->getUserAcceptationDevis($idDevis);

					$l3 = 'En la personne de ' . $namePersonne;

					$dateAcceptation = $this->getDateAcceptationDevis($idDevis);

					$l4 = 'Le ' . $dateAcceptation->format('d/m/Y') . ' à ' . $dateAcceptation->format('H:i:s');

					$ligne = array(
						'l1' => $l1,
						'l2' => $l2,
						'l3' => $l3,
						'l4' => $l4
					);
				}
			}
		}
		return $ligne;
	}
	
	public function getDateAcceptationDevis($idDevis)
	{
		$dt = new \DateTime();
		if ($idDevis > 0) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.dateevent'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.typeevent = :typeevent')->setParameter('typeevent', 'ACCEPTATION_DEVIS')->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->orderBy('e.id', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$dt = $rs[0]['dateevent'];
			}
		}
		return $dt;
	}
	
	public function getUserAcceptationDevis($idDevis)
	{
		$namePersonne = '';
		if ($idDevis > 0) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.iduser'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.typeevent = :typeevent')->setParameter('typeevent', 'ACCEPTATION_DEVIS')->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->orderBy('e.id', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idUser = $rs[0]['iduser'];
				if ($idUser > 0) {
					$user = $this->getEntityManager()->find('Admin\Entity\User', $idUser);
					if ($user != null) {
						$namePersonne = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
					}
				}
			}
		}
		return $namePersonne;
	}
	
	public function getIdsDevisByValue($value, $ids_customers)
	{
		$ids_devis = array();
		if (isset($value) && !empty($value)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'd.id'
			))->from('Admin\Entity\HdQuote', 'd')->where('d.quotenumber LIKE :quotenumber')->setParameter('quotenumber', '%' . trim($value) . '%')->orWhere('d.quotetitle LIKE :quotetitle')->setParameter('quotetitle', '%' . trim($value) . '%')->orWhere('d.quantity LIKE :quantity')->setParameter('quantity', '%' . trim($value) . '%')->orWhere('d.idfkclient IN (:ids_customers)')->setParameter('ids_customers', $ids_customers)->orderBy('d.id', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $c) {
					$ids_devis[] = $c['id'];
				}
			}
		}
		return $ids_devis;
	}
	
	public function getNbOffresByRfq($idRfq)
	{
		$nb_offre = 0;
		if ($idRfq > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(o.id) as NB_OFFRE'
			))->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq = :idfkrfq')->setParameter('idfkrfq', $idRfq);
			$rs_offre = $qb->getQuery()->getResult();
			if (count($rs_offre) > 0) {
				$nb_offre = $rs_offre[0]['NB_OFFRE'];
			}
		}
		return $nb_offre;
	}
	
	public function getIdsRfqByIdcustomer($idcustomer)
	{
		$ids_rfq = array();
		if ($idcustomer > 0) {
			$ids_devis = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'd.id'
			))->from('Admin\Entity\HdQuote', 'd')->where('d.idfkclient = :idcustomer')->setParameter('idcustomer', $idcustomer);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $c) {
					$ids_devis[] = $c['id'];
				}
			}

			if (count($ids_devis) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('r.idRfq')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote IN (:ids_devis)')->setParameter('ids_devis', $ids_devis);
				$rsr = $qb->getQuery()->getResult();
				if (count($rsr) > 0) {
					foreach ($rsr as $r) {
						$ids_rfq[] = $r['idRfq'];
					}
				}
			}
		}
		return $ids_rfq;
	}
	
	public function getInfosJobByIdQuote($idDevis)
	{
		$tab = array();
		if ($idDevis > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.idjob',
				'j.jobnumber'
			))->from('Admin\Entity\Job', 'j')->where('j.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
			$rs_jobs = $qb->getQuery()->getResult();
			if (count($rs_jobs) > 0) {
				$idCmd = $rs_jobs[0]['idjob'];
				$numCmd = $rs_jobs[0]['jobnumber'];

				$tab = array(
					'idjob' => $idCmd,
					'jobnumber' => $numCmd
				);
			}
		}
		return $tab;
	}
	
	public function GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail)
	{
		$tabe_fournisseur_mail = $tabe_hd_mail = $tabe_client_mail = array();
		$configdatas_template = $this->getConfigurationTemplateMail($idTemplateMail);
		if (count($configdatas_template) > 0) {
			foreach ($configdatas_template as $datatmp) {
				if ($datatmp->getProfil() == "Fournisseur") {
					$tabe_fournisseur_mail[] = $datatmp->getTypeContact();
				}
				if ($datatmp->getProfil() == "HD") {
					$tabe_hd_mail[] = $datatmp->getTypeContact();
				}
				if ($datatmp->getProfil() == "Client") {
					$tabe_client_mail[] = $datatmp->getTypeContact();
				}
			}
		}
		return array(
			'CONFIG_HD' => $tabe_hd_mail,
			'CONFIG_FRS' => $tabe_fournisseur_mail,
			'CONFIG_CLIENT' => $tabe_client_mail
		);
	}
	
	public function getAdresseMailTypeContactHD($code)
	{
		$configs = $this->getController()->getServiceLocator()->get('config');
		// Les emails ADMIN
		$admin1_mail = $configs['mail_config']['admin1_mail'];
		$admin2_mail = $configs['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $configs['mail_config']['dev1_mail'];
		$dev2_mail = $configs['mail_config']['dev2_mail'];
		$dev3_mail = $configs['mail_config']['dev3_mail'];
		// Les emails fab,pao,support
		$fab_mail = $configs['mail_config']['fab_mail'];
		$pao_mail = $configs['mail_config']['pao_mail'];
		$support_mail = $configs['mail_config']['support_mail'];
		$service_mail = $configs['mail_config']['service_mail'];
		$compta_mail = $configs['mail_config']['compta_mail'];

		switch ($code) {
			case 'FAB':
				return $fab_mail;
				break;
			case 'COMPTA':
				return $compta_mail;
				break;
			case 'ADMINISTRATIF':
				return $admin1_mail;
				break;
			case 'DIRECTION':
				return $admin1_mail;
				break;
			case 'COMMERCE':
				return $service_mail;
				break;
			case 'ACHATS':
				return $service_mail;
				break;
			case 'PAO':
				return $pao_mail;
				break;
			default:
				return '';
				break;
		}
	}
	
	public function getTypeRefusQuoteByCode($code)
	{
		$label = '';
		if (isset($code) && !empty($code)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.label'
			))->from('Admin\Entity\HdTypeRefusQuote', 't')->where('t.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$label = $rs[0]['label'];
			}
		}
		return $label;
	}
	
	public function annulateDemandesOffresPrixDevis($idDevis)
	{
		$success = true;
		if ($idDevis > 0) {
			// new HdRfq();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r.idRfq')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis);
			$rs_ids_rfq = $qb->getQuery()->getResult();
			if (count($rs_ids_rfq) > 0) {
				foreach ($rs_ids_rfq as $r) {
					$idRfq = $r['idRfq'];
					if ($idRfq > 0) {
						// echo ('<p>DEMANDE N° : '.$idRfq.'====></p>');
						$data_rfq = array(
							'ID' => $idRfq,
							'RFQ_ETAT_DEMANDE' => 'Annulée'
						);
						$t_id = $this->manageRfq($data_rfq);
						if ($t_id > 0) {
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('o.id')->from('Admin\Entity\HdOffrePrix', 'o')->where('o.idfkrfq = :ID_RFQ')->setParameter('ID_RFQ', $t_id);
							$rs_ids_offres = $qb->getQuery()->getResult();
							if (count($rs_ids_offres) > 0) {
								foreach ($rs_ids_offres as $o) {
									$id = $o['id'];
									if ($id > 0) {
										// echo ('<p>=================> OFFRE N° : '.$id.'</p>');
										$data_offre = array(
											'ID' => $id,
											'OFFRE_ETAT' => 'Annulée'
										);
										$t_id_offre = $this->manageOffre($data_offre);
									}
								}
							}
						}
					}
				}
			}
		}
		return $success;
	}
	
	public function getConfigurationTgElement($idElementConfigure, $code)
	{
		$TAB_CONFIGURED = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('g')->from('Admin\Entity\HdLineTg', 'g')->where('g.idfkelement = :idfkelement')->setParameter('idfkelement', $idElementConfigure)->andWhere('g.code = :code')->setParameter('code', $code)->orderBy('g.ordreshow', 'ASC');
		$rs_lines = $qb->getQuery()->getResult();
		if (count($rs_lines) > 0) {
			foreach ($rs_lines as $row) {
				// $row=new HdLineTg();
				$TAB_CONFIGURED[] = array(
					'valeur' => $row->getIdfktg()->getValeur(),
					'isDefault' => $row->getIsdefaultvalue(),
					'isRequired' => $row->getIsrequiredvalue()
				);
			}
		}
		return $TAB_CONFIGURED;
	}
	
	public function getLoginUserForDevis($idDevis, $typeUser)
	{
		$login = '--';
		if ($idDevis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				if ($typeUser == 'CLIENT') {
					// $q = new HdQuote ();
					if ($q->getIdfkcontact() > 0) {
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $q->getIdfkcontact())->setMaxResults(1);
						$users = $qb->getQuery()->getResult();
						if (count($users) > 0) {
							$user = $users[0];
							$login = $user->getLoginuser();
						}
					}
				} elseif ($typeUser == 'FRS') {
				}
			}
		}
		return $login;
	}
	
	public function functionForcageOffrePrix($idDevis, $id_rfq, $id_offre, $reference, $idUser)
	{
		$success = false;
		if ($idDevis > 0 && $id_rfq > 0 && $id_offre > 0 && $idUser > 0) {
			$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $id_rfq);
			$offre = $this->getEntityManager()->find('Admin\Entity\HdOffrePrix', $id_offre);

			$prix = $offre->getPrix();
			$delai = $offre->getLivraison();
			$loggedUser = $this->getEntityManager()->find('Admin\Entity\User', $idUser);

			$rfq->setIdfkoffreprix($offre);
			$this->getEntityManager()->persist($rfq);
			$this->getEntityManager()->flush();

			// RETENIR OFFRE DE PRIX
			$success_retenir = $this->manageActionDemandeOffrePrixTools($idDevis, $id_rfq, $id_offre, 'RETENIR', 1);
			if ($success_retenir == true) {
				$success = true;
				// ENREGISTRER UN EVENEMENT
				$s = $rfq->getIdfksupplier();
				$nameFrs = $s->getName() . ' (' . $s->getCode() . ')';

				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
				$typeEvent = 'FORCAGE_OFFRE_PRIX';
				$detail_ref = '';
				if (isset($reference)) {
					$detail_ref = ', Référence : ' . $reference;
				}
				$contentEvent = '(Forçage) Offre de prix n° ' . $id_offre . ' ajouté par : ' . $nameUser . 'pour le fournisseur ' . $nameFrs . '. Offre (Prix : ' . $prix . ', Délai : ' . $delai . $detail_ref . ')';
				$data_event = array(
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime(),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_DEVIS' => $idDevis,
					'EVENT_ID_USER' => $loggedUser->getIduser()
				);
				$tools_id_event = $this->manageEvents($data_event);
			}
		}
		return $success;
	}
	
	public function getConfigsElement($idElementConfigure)
	{
		$TAB_CONFIGURED_FORMATS = $TAB_CONFIGURED_IMPRESSIONS = $TAB_CONFIGURED_FACONNAGES = $TAB_CONFIGURED_FINITIONS = $TAB_CONFIGURED_NBPAGES = array();
		if ($idElementConfigure > 0) {
			// new RfqProductElement();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\RfqProductElement', 'e')->where('e.idproductelement = :idproductelement')->setParameter('idproductelement', $idElementConfigure)->andWhere('e.visibleelement = 1');
			$rs_elements = $qb->getQuery()->getResult();
			if (count($rs_elements) > 0) {
				$elconf = $rs_elements[0];
			}

			// FORMATS
			$TAB_CONFIGURED_FORMATS = $this->getConfigurationTgElement($idElementConfigure, 'HD_FORMAT');
			// FORMATS OUVERT
			$TAB_CONFIGURED_FORMATS_OUVERT = $this->getConfigurationTgElement($idElementConfigure, 'HD_FORMAT_OUVERT');
			// IMPRESSION
			$TAB_CONFIGURED_IMPRESSIONS = $this->getConfigurationTgElement($idElementConfigure, 'HD_PRINT');
			// FACONNAGE
			$TAB_CONFIGURED_FACONNAGES = $this->getConfigurationTgElement($idElementConfigure, 'HD_FACONNAGE');
			// FINITION
			$TAB_CONFIGURED_FINITIONS = $this->getConfigurationTgElement($idElementConfigure, 'HD_FINITION');
			// NBPAGES
			$TAB_CONFIGURED_NBPAGES = $this->getConfigurationTgElement($idElementConfigure, 'HD_PAGE');
		}
		return array(
			'HD_FORMAT' => $TAB_CONFIGURED_FORMATS,
			'HD_FORMAT_OUVERT' => $TAB_CONFIGURED_FORMATS_OUVERT,
			'HD_PRINT' => $TAB_CONFIGURED_IMPRESSIONS,
			'HD_FACONNAGE' => $TAB_CONFIGURED_FACONNAGES,
			'HD_FINITION' => $TAB_CONFIGURED_FINITIONS,
			'HD_PAGE' => $TAB_CONFIGURED_NBPAGES
		);
	}

	public function manageEmballageQuote(array $data)
	{
		$f = new HdEmballageQuote();
		if (isset($data['ID']) && $data['ID'] > 0)
			$f = $this->getEntityManager()->find('Admin\Entity\HdEmballageQuote', $data['ID']);

		try {

			(isset($data['typeEmballage'])) ? $f->setTypeemballage($data['typeEmballage']) : '';
			(isset($data['idGroupeEmballage'])) ? $f->setIdgroupeemballage($data['idGroupeEmballage']) : '';
			(isset($data['qteEmballageImpos'])) ? $f->setQteemballageimpose($data['qteEmballageImpos']) : '';
			(isset($data['idQuote'])) ? $f->setIdquote($data['idQuote']) : '';

			$this->getEntityManager()->persist($f);
			$this->getEntityManager()->flush();
			$tools_id = $f->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}

	// getInfosPackingsQuote
	public function getInfosPackingsQuote($idQuote, $typeemballage)
	{
		$TAB_PACKINGS = array();

		if ($idQuote > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdEmballageQuote', 'e')->where('e.idquote = :idquote')->setParameter('idquote', $idQuote)->andWhere('e.typeemballage = :typeemballage')->setParameter('typeemballage', $typeemballage);
			$rs_lines = $qb->getQuery()->getResult();
			if (count($rs_lines) > 0) {
				foreach ($rs_lines as $row) {
					if ($row->getIdgroupeemballage() > 0) {
						$TAB_PACKINGS[$row->getIdgroupeemballage()] = array(
							'idgroupeemballage' => $row->getIdgroupeemballage(),
							'qteemballageimpose' => $row->getQteemballageimpose()
						);
					}
				}
			}
		}
		// error_log(print_r($TAB_PACKINGS,true));
		return $TAB_PACKINGS;
	}

	public function deletePackingsQuote($idQuote)
	{
		$success = true;
		$error = 0;
		if ($idQuote > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdEmballageQuote', 'e')->where('e.idquote = :idquote')->setParameter('idquote', $idQuote);
			$rs_lines = $qb->getQuery()->getResult();
			if (count($rs_lines) > 0) {
				foreach ($rs_lines as $row) {
					try {
						$this->getEntityManager()->remove($row);
						$this->getEntityManager()->flush();
					} catch (Exception $e) {
						$error++;
					}
				}
			}
		}
		if ($error > 0) {
			$success = false;
		}
		return $success;
	}

	// get emballage for PDF
	public function formatagePackingsQuoteForPdf($idQuote, $typeemballage)
	{
		$TAB_PACKINGS = array();
		if ($idQuote > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdEmballageQuote', 'e')->where('e.idquote = :idquote')->setParameter('idquote', $idQuote)->andWhere('e.typeemballage = :typeemballage')->setParameter('typeemballage', $typeemballage);
			$rs_lines = $qb->getQuery()->getResult();
			if (count($rs_lines) > 0) {
				foreach ($rs_lines as $row) {
					if ($row->getIdgroupeemballage() > 0) {
						$tg = $this->getEntityManager()->find('Admin\Entity\HdTechnicalGroups', $row->getIdgroupeemballage());
						// $tg=new HdTechnicalGroups();
						$typeEmballage = $tg->getValeur();
						if ($typeemballage == 1) {
							// $TAB_PACKINGS[]='Mise sous '.$typeEmballage;
							$TAB_PACKINGS[] = $typeEmballage;
						} elseif ($typeemballage == 2) {
							// $TAB_PACKINGS[]=$row->getQteemballageimpose().' ex mise sous '.$typeEmballage;
							$TAB_PACKINGS[] = $row->getQteemballageimpose() . ' ex - ' . $typeEmballage;
						}
					}
				}
			}
		}
		return $TAB_PACKINGS;
	}
	
	public function renvoieMailFromHdHistoryTools($idDevis, $idjob, $typeAction)
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$success = false;
		if ($idjob > 0) {

			$dateNow = new \DateTime();
			$folderYear = $dateNow->format('Y');

			$config = $this->getController()->getServiceLocator()->get('config');
			$success = false;
			// Les emails ADMIN
			$admin1_mail = $config['mail_config']['admin1_mail'];
			$admin2_mail = $config['mail_config']['admin2_mail'];
			// Les emails DEV
			$dev1_mail = $config['mail_config']['dev1_mail'];
			$dev2_mail = $config['mail_config']['dev2_mail'];
			$dev3_mail = $config['mail_config']['dev3_mail'];
			// Les emails fab,pao,support
			$fab_mail = $config['mail_config']['fab_mail'];
			$pao_mail = $config['mail_config']['pao_mail'];
			$support_mail = $config['mail_config']['support_mail'];

			$path_upload = $config['module_config']['upload_location'];
			$tools_config = $config['tools_config']['ROOT_DIR'];
			$domaine = $config['module_config']['domaine'];

			// Infos ste
			$company_name = $config['site_config']['name'];
			$company_adress_l_1 = $config['site_config']['adresse_l_1'];
			$company_adress_l_2 = $config['site_config']['adresse_l_2'];
			$company_tel = $config['site_config']['tel'];
			$company_gerant = $config['site_config']['gerant'];

			$mail_bcc_array = array(
				$dev1_mail,
				$dev2_mail,
				$dev3_mail
			);

			$jobNumber = 0;
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			if (isset($job)) {
				$type = 0;
				if ($type == 0 && isset($job)) {
					// send mail type BAT VALIDE or RETOUR
					$type_mail = "RECEPTIONNE_ELL_BAT";

					// 4 - event
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
					$typeEvent = $type_mail;
					$contentEvent = "Nouveau élement reçu pour la commande n° " . $job->getJobnumber() . ' télécharger par ' . $nameUser;
					$data_event = array(
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime(),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_ID_JOB' => $job->getIdjob(),
						'EVENT_ID_USER' => $loggedUser->getIduser()
					);
					$tools_id_event = $this->manageEvents($data_event);
					$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
					$dNow = new \DateTime();
					$newBodyMail = '';
					$TemplateName = '';
					$datas_template = $this->getContentTemplateMail($type_mail);
					if (count($datas_template) > 0) {
						$templateHtmlMail = $datas_template["contentEmail"];
						$TemplateName = $datas_template["nameEmail"];
						$from_mail = $datas_template["sourceMail"];
						$idClient = $job->getCustomerid();
						if ($idClient > 0) {

							$contact = null;
							$user = null;
							// error_log ( "contact" . $job->getContactsid () );
							$idContact = $job->getContactsid();
							if (!$idContact && $job->getIfkquote() != null) {

								$emailContactQuote = $job->getIfkquote()->getEmailcontact();

								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('c')->from('Admin\Entity\Contact', 'c')->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')->where('c.customerid = :customerid')->setParameter('customerid', $idClient)->andWhere('c.emailcontact = :emailcontact')->setParameter('emailcontact', $emailContactQuote)->andWhere('c.isActive = :isActive')->setParameter('isActive', 1);
								$contacts = $qb->getQuery()->getResult();
								if (count($contacts) > 0) {
									$contact = $contacts[0];

									foreach ($contacts as $c) {

										if ($c->getIsfirst() == 1) {
											$contact = $c;
										}
									}
									$idContact1 = $contact->getIdcontact();
									if ($idContact1 > 0) {
										$qb = $this->getEntityManager()->createQueryBuilder();
										$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $idContact1);
										$rsusers = $qb->getQuery()->getResult();
										if (count($rsusers) > 0) {
											$user = $rsusers[0];
										}
									}
								}
							} else {

								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('c', 'u')->from('Admin\Entity\Contact', 'c')->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')->where('c.idcontact = :idc')->setParameter('idc', $job->getContactsid());
								$contacts = $qb->getQuery()->getResult();
								if (count($contacts) > 0) {
									$contact = $contacts[0];
									$user = $contacts[1];
								}
							}

							if ($contact != null && $user != null) {
								$nomcontact = $contact->getFirstname() . ' ' . $contact->getLastname();
								if ($user != null) {
									$data_user = array(
										'id' => $user->getIduser(),
										'tokenbat' => md5($user->getIduser())
									);
									$user = $this->manageUser($data_user);
								}
								$keyword = array(
									"{header_mail_img}",
									"{titre}",
									"{nameUser}",
									"{datetraitement}",
									"{jobnumber}",
									"{url_cmd}",
									"{usertraitement}",

									"{company_name}",
									"{company_adress_l_1}",
									"{company_adress_l_2}",
									"{company_tel}"
								);
								$keyreplace = array(
									$datas_template["urlImage"],
									$mail_subject,
									(($nomcontact != null) ? $nomcontact : ""),
									$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
									$job->getJobnumber(),
									($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $job->getIdjob()) : '',
									$loggedUser->getGenderuser() . ' ' . $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . '(' . $loggedUser->getEmailuser() . ')',

									$company_name,
									$company_adress_l_1,
									$company_adress_l_2,
									$company_tel
								);
								$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);

								if (isset($newBodyMail) && !empty($newBodyMail)) {

									$data = array(
										'body_mail' => $newBodyMail,
										'title_mail' => $mail_subject
									);
									$template = 'template_mail';

									if ($contact->getEmailcontact() != null) {
										$mail_to_array[] = $contact->getEmailcontact();
									} else {
										$mail_to_array[] = $emailContactQuote;
									}

									/**
									 * RECUPERER LA CONFIGURATION TEMPLATE
									 */
									$idTemplateMail = $datas_template["id"];
									$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

									$idFrs = 0;

									if ($job->getIdfksupplier() != null) {
										$idFrs = $job->getIdfksupplier()->getId();
										// $emailFrs = $job->getIdfksupplier()->getEmailcontact();
									}
									// Concernant Fournisseur je récupère tous les users fournisseur
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0 && $idFrs > 0) {
										$qb = $this->getEntityManager()->createQueryBuilder();
										$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
										$query = $qb->getQuery();
										$results = $query->getResult();
										if (count($results) > 0) {
											foreach ($results as $userFrs) {
												if ($userFrs->getIdcontactsupplier() > 0) {
													// je cherche les codes types de contact;
													$code_exist = 0;
													// new Hdcontacthastype();
													$qb = $this->getEntityManager()->createQueryBuilder();
													$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
													$query = $qb->getQuery();
													$types = $query->getResult();
													if (count($types) > 0) {
														foreach ($types as $t) {
															if ($t->getIdtype() > 0) {
																$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
																if ($tc != null) {
																	if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
																		$code_exist++;
																	}
																}
															}
														}
													}

													if ($code_exist > 0) {
														$mail_bcc_array[] = $userFrs->getEmailuser();
													}
												}
											}
										}
									}

									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
										foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
											if (!in_array($typeContact, array(
												'CHARGE AFFAIRE',
												'DEVISEUR'
											))) {
												$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
											} else {
												// Cas deviseur
												if ($job->getIfkquote() != null) {
													if ($typeContact == 'DEVISEUR') {
														if ($job->getIfkquote()->getIdfkuser() > 0) {
															$user = $this->getEntityManager()->find('Admin\Entity\User', $job->getIfkquote()->getIdfkuser());
															if ($user->getEmailuser() != '') {
																$mail_bcc_array[] = $user->getEmailuser();
															}
														}
													}
													// Cas chargé d'affaire
													if ($typeContact == 'CHARGE AFFAIRE') {
														if ($job->getIfkquote()->getCommercialcode() > 0) {
															$representative = $this->getRepresentative($job->getIfkquote()->getCommercialcode());
															if ($representative->getRepresentativemail() != '') {
																$mail_bcc_array[] = $representative->getRepresentativemail();
															}
														}
													}
												}
											}
										}
									}

									$mail_to_array = array_unique($mail_to_array);
									$mail_bcc_array = array_unique($mail_bcc_array);

									$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
								}
							}
						}
					}
				}
			}
		}
		return $success;
	}
	
	public function getIdQuoteByQuoteNumber($quotenumber)
	{
		$id = 0;
		if (isset($quotenumber) && !empty($quotenumber)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'd.id'
			))->from('Admin\Entity\HdQuote', 'd')->where('d.quotenumber LIKE :quotenumber')->setParameter('quotenumber', '%' . trim($quotenumber) . '%');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdElementByIdQuoteAndTitle($idQuote, $title)
	{
		$id = 0;
		if ($idQuote > 0 && $title != null) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdElementsQuote', 'e')->where('e.elementtitle LIKE :elementtitle')->setParameter('elementtitle', '%' . trim($title) . '%')->andWhere('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idQuote);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdFileByIdQuoteAndNameFile($idQuote, $fileName, $id_offre = 0)
	{
		$id = 0;
		if ($idQuote > 0 && $fileName != null) {
			// new HdFilesQuote();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'f.id'
			))->from('Admin\Entity\HdFilesQuote', 'f')->where('f.filename LIKE :filename')->setParameter('filename', '%' . trim($fileName) . '%')->andWhere('f.idfkquote = :idfkquote')->setParameter('idfkquote', $idQuote);

			if ($id_offre > 0) {
				$qb->andWhere('f.idoffreprix = :idoffreprix')->setParameter('idoffreprix', $id_offre);
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdEventByIdQuoteAndContentEvent($idQuote, $eventContent)
	{
		$id = 0;
		if ($idQuote > 0 && $eventContent != null) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.contentevent LIKE :contentevent')->setParameter('contentevent', '%' . trim($eventContent) . '%')->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $idQuote);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdRfqByIdQuoteAndOldId($idQuote, $oldId)
	{
		$id = 0;
		if ($idQuote > 0 && $oldId > 0) {
			new HdRfq();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.idRfq'
			))->from('Admin\Entity\HdRfq', 'e')->where('e.oldId = :oldId')->setParameter('oldId', $oldId)->andWhere('e.ifkquote = :ifkquote')->setParameter('ifkquote', $idQuote);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idRfq'];
			}
		}
		return $id;
	}
	
	public function getIdOffreByIdRfqAndOldId($idRfq, $oldId)
	{
		$id = 0;
		if ($idRfq > 0 && $oldId > 0) {
			// new HdOffrePrix();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdOffrePrix', 'e')->where('e.oldId = :oldId')->setParameter('oldId', $oldId)->andWhere('e.idfkrfq = :idfkrfq')->setParameter('idfkrfq', $idRfq);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdCommentByInfos($idQuote, $ID_RFQ, $ID_OFFRE, $commentContent)
	{
		$id = 0;
		if ($idQuote > 0 && $ID_RFQ > 0 && $ID_OFFRE > 0 && $commentContent != null) {
			// new HdFluxDiscussionDevis();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdFluxDiscussionDevis', 'e')->where('e.contentmsg LIKE :contentmsg')->setParameter('contentmsg', '%' . trim($commentContent) . '%')->andWhere('e.idfkrfq = :idfkrfq')->setParameter('idfkrfq', $ID_RFQ)->andWhere('e.idfkoffreprix = :idfkoffreprix')->setParameter('idfkoffreprix', $ID_OFFRE)->andWhere('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idQuote);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdJobByJobNumberAndQuote($JOBNUMBER, $ID_QUOTE)
	{
		$id = 0;
		if ($ID_QUOTE > 0 && $JOBNUMBER != null) {
			// new Job();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.idjob'
			))->from('Admin\Entity\Job', 'j')->where('j.ifkquote = :ifkquote')->setParameter('ifkquote', $ID_QUOTE)->andWhere('j.jobnumber = :jobnumber')->setParameter('jobnumber', $JOBNUMBER);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idjob'];
			}
		}
		return $id;
	}
	
	public function getIdElementByIdJobAndTitle($idJob, $title)
	{
		$id = 0;
		if ($idJob > 0 && $title != null) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdElementsJob', 'e')->where('e.elementtitle = :elementtitle')->setParameter('elementtitle', $title)->andWhere('e.idfkjob = :idfkjob')->setParameter('idfkjob', $idJob);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdEventByIdJobAndContentEvent($idJob, $eventContent)
	{
		$id = 0;
		if ($idJob > 0 && $eventContent != null) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.contentevent LIKE :contentevent')->setParameter('contentevent', '%' . trim($eventContent) . '%')->andWhere('e.idjob = :idjob')->setParameter('idjob', $idJob);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdMediaByIdJobAndPathNameAndIsProdFile($idJob, $pathMedia, $nameMedia, $isProdFile)
	{
		$id = 0;
		if ($idJob > 0 && $pathMedia != null && $nameMedia != null) {
			new Media();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\Media', 'e')->where('e.pathname = :pathname')->setParameter('pathname', $pathMedia)->andWhere('e.medianamebat = :medianamebat')->setParameter('medianamebat', $nameMedia)->andWhere('e.idjobs = :idjobs')->setParameter('idjobs', $idJob)->andWhere('e.isProdfile = :isProdfile')->setParameter('isProdfile', $isProdFile);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdJobBatByIdJobAndIdMedia($ID_JOB, $ID_MEDIA, $VERSIONBAT)
	{
		$id = 0;
		if ($ID_JOB > 0 && $ID_MEDIA > 0 && $VERSIONBAT > 0) {
			// new Jobbat();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.idjobbat'
			))->from('Admin\Entity\Jobbat', 'e')->where('e.idjob = :idjob')->setParameter('idjob', $ID_JOB)->andWhere('e.idmedia = :idmedia')->setParameter('idmedia', $ID_MEDIA)->andWhere('e.versionbat = :versionbat')->setParameter('versionbat', $VERSIONBAT);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idjobbat'];
			}
		}
		return $id;
	}
	
	public function getIdAdressLivraisonByLabelAndIdCustomer($libelle, $idCustomer)
	{
		$id = 0;
		if ($idCustomer > 0 && $libelle != null) {
			new HdAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.id'
			))->from('Admin\Entity\HdAdresseLivraison', 'e')->where('e.libelle = :libelle')->setParameter('libelle', $libelle)->andWhere('e.idCostomer = :idCostomer')->setParameter('idCostomer', $idCustomer);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getIdCommentByIdJobAndContent($idJob, $commentContent)
	{
		$id = 0;
		if ($idJob > 0 && $commentContent != null) {
			new Comment();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcomment'
			))->from('Admin\Entity\Comment', 'c')->where('c.contentcomment = :contentcomment')->setParameter('contentcomment', $commentContent)->andWhere('c.idjob = :idjob')->setParameter('idjob', $idJob);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idcomment'];
			}
		}
		return $id;
	}
	
	public function getIdLineAdressJob($idAdress, $ID_JOB, $qte)
	{
		$id = 0;
		if ($idAdress > 0 && $ID_JOB > 0 && $qte != null) {
			// new HdCommandeHasAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'c')->where('c.idAdresseLivraison = :idAdresseLivraison')->setParameter('idAdresseLivraison', $idAdress)->andWhere('c.idCommande = :idCommande')->setParameter('idCommande', $ID_JOB)->andWhere('c.quantite = :quantite')->setParameter('quantite', $qte);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}

	public function getIdLineExpedition($idCmdHasAdr, $qte)
	{
		$id = 0;
		if ($idCmdHasAdr > 0 && $qte != null) {
			new HdExpeditionCmdHasAdress();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdExpeditionCmdHasAdress', 'c')->where('c.idCmdHasAdresse = :idCmdHasAdresse')->setParameter('idCmdHasAdresse', $idCmdHasAdr)->andWhere('c.quantite = :quantite')->setParameter('quantite', $qte);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	/**
	 * Methode ajout devis migration
	 * 
	 * @param array $data        	
	 */
	public function manageQuoteMigration(array $data)
	{
		$q = new HdQuote();
		if ($data['ID'] > 0)
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $data['ID']);

		try {
			(isset($data['DEVIS_DATE_CREATION'])) ? $q->setDatecreationquote($data['DEVIS_DATE_CREATION']) : '';
			(isset($data['DEVIS_DATE_UPDATE'])) ? $q->setDateupdatequote($data['DEVIS_DATE_UPDATE']) : '';
			(isset($data['DEVIS_NUM'])) ? $q->setQuotenumber($data['DEVIS_NUM']) : '';
			(isset($data['DEVIS_CLIENT'])) ? $q->setIdfkclient($data['DEVIS_CLIENT']) : '';
			(isset($data['DEVIS_CONTACT'])) ? $q->setIdfkcontact($data['DEVIS_CONTACT']) : '';
			(isset($data['DEVIS_PAS_ENVOI_AUTO'])) ? $q->setOptionpasenvoiauto($data['DEVIS_PAS_ENVOI_AUTO']) : '';
			(isset($data['DEVIS_CONTACT_AUTRE'])) ? $q->setAutrecontact($data['DEVIS_CONTACT_AUTRE']) : '';
			(isset($data['DEVIS_TYPE_PRODUIT'])) ? $q->setIdfkfamilyproduct($data['DEVIS_TYPE_PRODUIT']) : '';
			(isset($data['DEVIS_ID_PRODUIT_QUOTE'])) ? $q->setIdproductquote($data['DEVIS_ID_PRODUIT_QUOTE']) : '';
			(isset($data['DEVIS_TITRE'])) ? $q->setQuotetitle($data['DEVIS_TITRE']) : '';
			(isset($data['DEVIS_SELECT_QUANTITIES'])) ? $q->setQuantityselect($data['DEVIS_SELECT_QUANTITIES']) : '';
			(isset($data['DEVIS_QUANTITE'])) ? $q->setQuantity($data['DEVIS_QUANTITE']) : '';
			(isset($data['DEVIS_DELAI'])) ? $q->setDelai($data['DEVIS_DELAI']) : '';
			(isset($data['DEVIS_CONTACT_EMAIL'])) ? $q->setEmailcontact($data['DEVIS_CONTACT_EMAIL']) : '';
			(isset($data['DEVIS_CONTACT_TEL'])) ? $q->setTelcontact($data['DEVIS_CONTACT_TEL']) : '';
			(isset($data['DEVIS_CONTACT_MOBILE'])) ? $q->setMobilecontact($data['DEVIS_CONTACT_MOBILE']) : '';

			if (isset($data['DEVIS_SELECT_NB_MODELES'])) {
				$q->setTxtnbmodel($data['DEVIS_SELECT_NB_MODELES']);
			} else {
				$q->setTxtnbmodel(null);
			}

			if (isset($data['DEVIS_AUTRE_NB_MODELES'])) {
				$q->setTxtautrenbmodel($data['DEVIS_AUTRE_NB_MODELES']);
			} else {
				$q->setTxtautrenbmodel(null);
			}

			(isset($data['DEVIS_DESCRIPTION'])) ? $q->setTxtdescription($data['DEVIS_DESCRIPTION']) : '';
			(isset($data['DEVIS_PAO_OPTION'])) ? $q->setTxtoptionpao($data['DEVIS_PAO_OPTION']) : '';
			(isset($data['DEVIS_TXT_PREPRESS_PAO'])) ? $q->setTxtprepresspao($data['DEVIS_TXT_PREPRESS_PAO']) : '';
			(isset($data['DEVIS_TXT_EMBALLAGE'])) ? $q->setTxtemballage($data['DEVIS_TXT_EMBALLAGE']) : '';
			(isset($data['DEVIS_TXT_EXPEDITION'])) ? $q->setTxtexpedition($data['DEVIS_TXT_EXPEDITION']) : '';
			(isset($data['DEVIS_SELECT_TXT_ASSEMBLAGE'])) ? $q->setTxtassemblageselect($data['DEVIS_SELECT_TXT_ASSEMBLAGE']) : '';
			(isset($data['DEVIS_TXT_ASSEMBLAGE'])) ? $q->setTxtassemblage($data['DEVIS_TXT_ASSEMBLAGE']) : '';
			(isset($data['DEVIS_TXT_REM_GENERAL'])) ? $q->setTxtremgeneral($data['DEVIS_TXT_REM_GENERAL']) : '';
			(isset($data['DEVIS_SELECT_TXT_FININITION_GLOBAL'])) ? $q->setTxtfinitiongenralselect($data['DEVIS_SELECT_TXT_FININITION_GLOBAL']) : '';
			(isset($data['DEVIS_TXT_FACONNAGE_FIN_GENERAL'])) ? $q->setTxtfaconnagefingenral($data['DEVIS_TXT_FACONNAGE_FIN_GENERAL']) : '';
			(isset($data['DEVIS_PRIX_PROPOSE'])) ? $q->setPrixpropose($data['DEVIS_PRIX_PROPOSE']) : '';
			(isset($data['DEVIS_PRIX_PAO'])) ? $q->setPrixpao($data['DEVIS_PRIX_PAO']) : '';
			(isset($data['DEVIS_PRIX_FOURNISSEUR'])) ? $q->setPrixfournisseur($data['DEVIS_PRIX_FOURNISSEUR']) : '';
			(isset($data['DEVIS_PRIX_VALIDE'])) ? $q->setPrixvalide($data['DEVIS_PRIX_VALIDE']) : '';
			(isset($data['DEVIS_STATUS'])) ? $q->setQuotestatus($data['DEVIS_STATUS']) : '';
			(isset($data['DEVIS_FOURNISSEUR'])) ? $q->setIdfksupplier($data['DEVIS_FOURNISSEUR']) : '';
			if (isset($data['DEVIS_RFQ_RETENU'])) {
				if ($data['DEVIS_RFQ_RETENU'] == 0) {
					$q->setIdrfqretenu(null);
				} else {
					$q->setIdrfqretenu($data['DEVIS_RFQ_RETENU']);
				}
			}
			(isset($data['DEVIS_DATE_EXPIRATION'])) ? $q->setDateexpiration($data['DEVIS_DATE_EXPIRATION']) : '';
			(isset($data['DEVIS_CONDITIONS_PAIEMENT'])) ? $q->setConditionpaiment($data['DEVIS_CONDITIONS_PAIEMENT']) : '';
			// Facturation
			(isset($data['DEVIS_TXT_ADRESSE_FACTURATION_1'])) ? $q->setAdressfacturationone($data['DEVIS_TXT_ADRESSE_FACTURATION_1']) : '';
			(isset($data['DEVIS_TXT_ADRESSE_FACTURATION_2'])) ? $q->setAdressfacturationtwo($data['DEVIS_TXT_ADRESSE_FACTURATION_2']) : '';
			(isset($data['DEVIS_CP_FACTURATION'])) ? $q->setZipcodefacturation($data['DEVIS_CP_FACTURATION']) : '';
			(isset($data['DEVIS_CITY_FACTURATION'])) ? $q->setCityfacturation($data['DEVIS_CITY_FACTURATION']) : '';
			(isset($data['DEVIS_TXT_PRECISIONS'])) ? $q->setTxtprecisionfacturation($data['DEVIS_TXT_PRECISIONS']) : '';
			(isset($data['DEVIS_CUSTOMER_MARGIN_CODE'])) ? $q->setCommercialname($data['DEVIS_CUSTOMER_MARGIN_CODE']) : '';
			(isset($data['DEVIS_COMMERCIAL_CODE'])) ? $q->setCommercialcode($data['DEVIS_COMMERCIAL_CODE']) : '';
			(isset($data['DEVIS_TXT_CODE_REFUS'])) ? $q->setTxtcoderefus($data['DEVIS_TXT_CODE_REFUS']) : '';
			(isset($data['DEVIS_TXT_COMMENT_ACTIONS'])) ? $q->setTxtcmtactionsrefusoracceptation($data['DEVIS_TXT_COMMENT_ACTIONS']) : '';
			(isset($data['DEVIS_IS_INJECTED_CRM'])) ? $q->setIsinjectedincrm($data['DEVIS_IS_INJECTED_CRM']) : '';
			(isset($data['DEVIS_USER'])) ? $q->setIdfkuser($data['DEVIS_USER']) : '';
			(isset($data['DEVIS_SELECT_TYPE_TRANSPORT'])) ? $q->setTxttransportselect($data['DEVIS_SELECT_TYPE_TRANSPORT']) : '';
			(isset($data['DEVIS_TYPE_EMBALLAGE'])) ? $q->setTypeemballage($data['DEVIS_TYPE_EMBALLAGE']) : '';
			(isset($data['DEVIS_QTE_GLOBAL_EMBALLAGE'])) ? $q->setQteglobalemballage($data['DEVIS_QTE_GLOBAL_EMBALLAGE']) : '';
			(isset($data['DEVIS_CURRENCY_ID'])) ? $q->setCurrencyId($data['DEVIS_CURRENCY_ID']) : '';

			$this->getEntityManager()->persist($q);
			$this->getEntityManager()->flush();
			$tools_id = $q->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function manageJobMigration(array $data)
	{
		$job = new Job();
		if (isset($data['JOB_ID']) && $data['JOB_ID'] > 0)
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $data['JOB_ID']);

		try {
			(isset($data['JOB_NUMBER'])) ? $job->setJobnumber($data['JOB_NUMBER']) : '';
			(isset($data['JOB_STATEID'])) ? $job->setJobstatesid($data['JOB_STATEID']) : '';
			(isset($data['JOB_JOBSTATUSID'])) ? $job->setJobstatusid($data['JOB_JOBSTATUSID']) : '';
			(isset($data['QuantiteExpedieJob'])) ? $job->setQuantiteExpedieJob($data['QuantiteExpedieJob']) : '';
			(isset($data['JOB_DAT_BAT'])) ? $job->setBatdate($data['JOB_DAT_BAT']) : '';
			(isset($data['DATE_CREATE'])) ? $job->setDate($data['DATE_CREATE']) : '';
			(isset($data['JOB_TITLE'])) ? $job->setTitle($data['JOB_TITLE']) : '';
			(isset($data['JOB_PRODUCT'])) ? $job->setProduct($data['JOB_PRODUCT']) : '';
			(isset($data['JOB_QUANTITY'])) ? $job->setQuantity($data['JOB_QUANTITY']) : '';
			(isset($data['JOB_BATSENDMAILDATE'])) ? $job->setBatsendmaildate($data['JOB_BATSENDMAILDATE']) : '';
			(isset($data['JOB_BATFIRSTREVIVALMAILDATE'])) ? $job->setBatfirstrevivalmaildate($data['JOB_BATFIRSTREVIVALMAILDATE']) : '';
			(isset($data['JOB_BATLASTREVIVALMAILDATE'])) ? $job->setBatlastrevivalmaildate($data['JOB_BATLASTREVIVALMAILDATE']) : '';
			(isset($data['JOB_SUCCESSSENDMAILBAT'])) ? $job->setSuccesssendmailbat($data['JOB_SUCCESSSENDMAILBAT']) : '';
			(isset($data['JOB_DEPARTUREDATE'])) ? $job->setDeparturedate($data['JOB_DEPARTUREDATE']) : ''; // expidition
			(isset($data['JOB_PRINTDATE'])) ? $job->setPrintdate($data['JOB_PRINTDATE']) : '';
			(isset($data['JOB_PRINTSTATE'])) ? $job->setPrintstate($data['JOB_PRINTSTATE']) : '';
			(isset($data['JOB_FINISHINGDATE'])) ? $job->setFinishingdate($data['JOB_FINISHINGDATE']) : '';
			(isset($data['JOB_FINISHINGSTATE'])) ? $job->setFinishingstate($data['JOB_FINISHINGSTATE']) : '';
			(isset($data['JOB_FABNAME'])) ? $job->setFabname($data['JOB_FABNAME']) : '';
			(isset($data['JOB_TOKEN'])) ? $job->setToken($data['JOB_TOKEN']) : '';
			(isset($data['JOB_CONTACTSID'])) ? $job->setContactsid($data['JOB_CONTACTSID']) : '';
			(isset($data['JOB_CUSTOMERID'])) ? $job->setCustomerid($data['JOB_CUSTOMERID']) : '';
			(isset($data['JOB_NBMODELS'])) ? $job->setNbmodels($data['JOB_NBMODELS']) : '';
			(isset($data['JOB_ESTIMATE_PRICE'])) ? $job->setEstimateprice($data['JOB_ESTIMATE_PRICE']) : '';
			(isset($data['JOB_PRICE'])) ? $job->setPrice($data['JOB_PRICE']) : '';
			(isset($data['JOB_PRICE_FOURNISSEUR'])) ? $job->setPricefournisseur($data['JOB_PRICE_FOURNISSEUR']) : '';
			(isset($data['JOB_PRICE_PAO'])) ? $job->setPricepao($data['JOB_PRICE_PAO']) : '';
			(isset($data['JOB_PRICE_COMMISSION'])) ? $job->setPricecommission($data['JOB_PRICE_COMMISSION']) : '';
			(isset($data['JOB_ESTIMATE_NUMBER'])) ? $job->setEstimatenumber($data['JOB_ESTIMATE_NUMBER']) : '';
			(isset($data['JOB_ESTIMATE_VARNUMBER'])) ? $job->setEstimatevariantnumber($data['JOB_ESTIMATE_VARNUMBER']) : '';
			(isset($data['JOB_DELIVERYDATE'])) ? $job->setDeliverydate($data['JOB_DELIVERYDATE']) : '';
			(isset($data['JOB_DELIVERYNAME'])) ? $job->setDeliveryname($data['JOB_DELIVERYNAME']) : '';
			(isset($data['JOB_DATEETATCMD'])) ? $job->setDateEtatCmd($data['JOB_DATEETATCMD']) : '';
			(isset($data['JOB_PACKINGID'])) ? $job->setPackingid($data['JOB_PACKINGID']) : '';
			(isset($data['JOB_IDFKSUPPLIER'])) ? $job->setIdfksupplier($data['JOB_IDFKSUPPLIER']) : '';
			(isset($data['JOB_IDJOBSTATUSPRODUCTION'])) ? $job->setIdJobstatusproduction($data['JOB_IDJOBSTATUSPRODUCTION']) : '';
			(isset($data['JOB_IFKQUOTE'])) ? $job->setIfkquote($data['JOB_IFKQUOTE']) : '';
			(isset($data['JOB_IS_MYHDCMD'])) ? $job->setIsMyhdcommande($data['JOB_IS_MYHDCMD']) : '';
			(isset($data['JOB_DELAILIVRAISON_FR'])) ? $job->setDelailivraisonfr($data['JOB_DELAILIVRAISON_FR']) : '';
			(isset($data['PRODUCTID'])) ? $job->setProductid($data['PRODUCTID']) : '';
			(isset($data['WEBTOEASILY'])) ? $job->setWebtoeasily($data['WEBTOEASILY']) : '';
			(isset($data['COMMANDE_CODE_IMPUTATION'])) ? $job->setCodeimputation($data['COMMANDE_CODE_IMPUTATION']) : '';
			(isset($data['COMMANDE_NUM_BDC_EXTERNE'])) ? $job->setNumbdcexterne($data['COMMANDE_NUM_BDC_EXTERNE']) : '';
			(isset($data['COMMANDE_PRIX_LIVRAISON'])) ? $job->setPrixlivraison($data['COMMANDE_PRIX_LIVRAISON']) : '';
			(isset($data['COMMANDE_LINK_SM'])) ? $job->setLinkvisualsm($data['COMMANDE_LINK_SM']) : '';
			(isset($data['COMMANDE_LINK_MD'])) ? $job->setLinkvisualmd($data['COMMANDE_LINK_MD']) : '';
			(isset($data['COMMANDE_LINK_LG'])) ? $job->setLinkvisuallg($data['COMMANDE_LINK_LG']) : '';
			(isset($data['COMMANDE_LINK_PDF'])) ? $job->setLinkvisualpdf($data['COMMANDE_LINK_PDF']) : '';
			(isset($data['COMMANDE_LINK_PDF_BAT'])) ? $job->setLinkpdfbat($data['COMMANDE_LINK_PDF_BAT']) : '';
			(isset($data['COMMERCIALNAME'])) ? $job->setCommercialname($data['COMMERCIALNAME']) : '';
			(isset($data['COMMERCIALCODE'])) ? $job->setCommercialcode($data['COMMERCIALCODE']) : '';
			(isset($data['JOB_IDFKUSER'])) ? $job->setIdfkuser($data['JOB_IDFKUSER']) : '';
			(isset($data['JOB_PRISEENCHARGE'])) ? $job->setPriseencharge($data['JOB_PRISEENCHARGE']) : '';
			(isset($data['JOB_PRISEENCHARGEFrs'])) ? $job->setPriseenchargefrs($data['JOB_PRISEENCHARGEFrs']) : '';
			(isset($data['JOB_PRISEENCHARGEdate'])) ? $job->setPriseenchargedate($data['JOB_PRISEENCHARGEdate']) : '';
			$this->getEntityManager()->persist($job);
			$this->getEntityManager()->flush();
			$tools_id = $job->getIdjob();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function manageElementsJobMigration(array $data)
	{
		$eq = new HdElementsJob();
		if (isset($data['ID']) && $data['ID'] > 0)
			$eq = $this->getEntityManager()->find('Admin\Entity\HdElementsJob', $data['ID']);

		try {
			(isset($data['ELEMENT_ID_DEVIS'])) ? $eq->setElementiddevis($data['ELEMENT_ID_DEVIS']) : '';
			(isset($data['ELEMENT_TITRE'])) ? $eq->setElementtitle($data['ELEMENT_TITRE']) : '';
			(isset($data['ELEMENT_FORMAT'])) ? $eq->setTxtformat($data['ELEMENT_FORMAT']) : '';
			(isset($data['ELEMENT_IMPRESSION'])) ? $eq->setTxtprint($data['ELEMENT_IMPRESSION']) : '';
			(isset($data['ELEMENT_SUPPORT'])) ? $eq->setTxtsupport($data['ELEMENT_SUPPORT']) : '';
			(isset($data['ELEMENT_GRAMMAGE'])) ? $eq->setTxtgrammage($data['ELEMENT_GRAMMAGE']) : '';
			(isset($data['ELEMENT_AUTRE_SUPPORT'])) ? $eq->setTxtautresupport($data['ELEMENT_AUTRE_SUPPORT']) : '';
			(isset($data['ELEMENT_FACONNAGE'])) ? $eq->setTxtfaconnage($data['ELEMENT_FACONNAGE']) : '';
			(isset($data['ELEMENT_FINITION'])) ? $eq->setTxtfinition($data['ELEMENT_FINITION']) : '';
			(isset($data['ELEMENT_DESC'])) ? $eq->setTxtelementdescription($data['ELEMENT_DESC']) : '';
			(isset($data['JOB'])) ? $eq->setIdfkjob($data['JOB']) : '';

			$this->getEntityManager()->persist($eq);
			$this->getEntityManager()->flush();
			$tools_id = $eq->getId();
		} catch (\Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function manageHdCommandeHasAdresseLivraison(array $data)
	{
		$adresl = new HdCommandeHasAdresseLivraison();
		if (isset($data['ID']) && $data['ID'] > 0)
			$adresl = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $data['ID']);

		try {
			(isset($data['adresse'])) ? $adresl->setIdAdresseLivraison($data['adresse']) : '';
			(isset($data['contact'])) ? $adresl->setIdContact($data['contact']) : '';
			(isset($data['txtcontact'])) ? $adresl->setTxtcontact($data['txtcontact']) : '';
			(isset($data['idcommande'])) ? $adresl->setIdCommande($data['idcommande']) : '';
			(isset($data['quantite'])) ? $adresl->setQuantite((int) $data['quantite']) : '';
			(isset($data['DATE_Prevu'])) ? $adresl->setDateprevue($data['DATE_Prevu']) : '';
			(isset($data['DATE_expedition'])) ? $adresl->setDateexpedie($data['DATE_expedition']) : '';
			(isset($data['num_bon_liv'])) ? $adresl->setIdbl($data['num_bon_liv']) : '';
			(isset($data['blfournisseur'])) ? $adresl->setBlfournisseur($data['blfournisseur']) : '';
			(isset($data['Transporteur'])) ? $adresl->setTransporteur($data['Transporteur']) : '';
			(isset($data['Daterecu'])) ? $adresl->setDaterecu($data['Daterecu']) : '';
			(isset($data['Idcustomer'])) ? $adresl->setIdcustomer($data['Idcustomer']) : '';
			(isset($data['Etatexpdie'])) ? $adresl->setEtatexpdie($data['Etatexpdie']) : '';
			(isset($data['quantiteExpedie'])) ? $adresl->setQuantiteExpedie($data['quantiteExpedie']) : '';
			(isset($data['Idbl'])) ? $adresl->setIdbl($data['Idbl']) : '';
			$this->getEntityManager()->persist($adresl);
			$this->getEntityManager()->flush();
			$tools_id = $adresl->getId();
		} catch (Exception $e) {
			error_log($e->getMessage());
			$tools_id = 0;
		}

		return $tools_id;
	}

	public function manageExpeditionquantiteMigration(array $data)
	{
		$exadresl = new HdExpeditionCmdHasAdress();

		if (isset($data['ID']) && $data['ID'] > 0)
			$exadresl = $this->getEntityManager()->find('Admin\Entity\HdExpeditionCmdHasAdress', $data['ID']);

		try {
			(isset($data['id_cmd_has_adresse'])) ? $exadresl->setIdCmdHasAdresse($data['id_cmd_has_adresse']) : '';
			(isset($data['quantite_liv'])) ? $exadresl->setQuantite($data['quantite_liv']) : '';
			(isset($data['num_bon_liv'])) ? $exadresl->setNumBl($data['num_bon_liv']) : '';
			(isset($data['id_Transporteur'])) ? $exadresl->setTransporteur($data['id_Transporteur']) : '';
			(isset($data['DATE_expedition'])) ? $exadresl->setDateExpidition($data['DATE_expedition']) : '';
			$this->getEntityManager()->persist($exadresl);
			$this->getEntityManager()->flush();
			$tools_id = $exadresl->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}

		return $tools_id;
	}
	/**
	 * Fonction qui récupère firstSendDateBat (ASC) ou lastSendDateBat (DESC)
	 * 
	 * @param unknown $idJob        	
	 * @param unknown $typeEvent        	
	 * @param string $typeOrder        	
	 * @return NULL|unknown
	 */
	public function getSendDateBatJob($idJob, $typeEvent, $typeOrder = 'ASC')
	{
		$dateSendBat = null;
		if ($idJob > 0) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.dateevent'
			))->from('Admin\Entity\HdEvents', 'j')->where('j.idjob = :idjob')->setParameter('idjob', $idJob)->andWhere('j.typeevent = :typeevent')->setParameter('typeevent', $typeEvent)->orderBy('j.dateevent', $typeOrder);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$dateSendBat = $rs[0]['dateevent'];
			}
		}
		return $dateSendBat;
	}
	
	public function getListBatsJobsRelance($codeCommercial, $idCustomer, $date_first = null, $date_last = null)
	{
		$list_ids = array();
		// new Job();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'j.idjob'
		))->from('Admin\Entity\Job', 'j')->where('j.jobstatusid IN (:ids)')->setParameter('ids', array(
			1
		))->andWhere('j.jobstatesid IS NOT NULL')->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatesid NOT IN (:ids_state)')->setParameter('ids_state', array(
			2,
			4
		));

		if ($idCustomer > 0) {
			$qb->andWhere('j.customerid = :customerid')->setParameter('customerid', $idCustomer);
		}

		if ($codeCommercial > 0) {
			$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $codeCommercial);
		}

		if ($date_first != null && $date_last != null) {
			$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}

		$qb->orderBy('j.idjob', 'ASC');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $j) {
				$list_ids[] = $j['idjob'];
			}
		}

		return $list_ids;
	}
	
	public function getWeek($date)
	{
		$date_stamp = strtotime(date('Y-m-d', strtotime($date)));

		// check date is sunday or monday
		$stamp = date('l', $date_stamp);
		$timestamp = strtotime($date);
		// start week
		if (date('D', $timestamp) == 'Mon') {
			$week_start = $date;
		} else {
			$week_start = date('Y-m-d', strtotime('Last Monday', $date_stamp));
		}
		// end week
		if ($stamp == 'Sunday') {
			$week_end = $date;
		} else {
			$week_end = date('Y-m-d', strtotime('Next Sunday', $date_stamp));
		}
		return array(
			$week_start,
			$week_end
		);
	}
	
	public function getCodeColorJobState($code)
	{
		switch ($code) {
			case "PRE_IN_PROGRESS":
				return '#c6c6c6';
				break;
			case "WORK_IN_PROGRESS":
				return '#428bca';
				break;
			case "IN_PRODUCTION":
				return '#89C4F4';
				break;
			case "INVOICED":
				return '#45B6AF';
				break;
			case "DISPATCH":
				return '#dfba49';
				break;
			case "DELIVERED_NOT_INVOICED":
				return '#c6c6c6';
				break;
			case "CANCELLED":
				return '#F3565D';
				break;
			default:
				return '#dfba49';
				break;
		}
	}
	
	public function getClassJobState($code)
	{
		switch ($code) {
			case "PRE_IN_PROGRESS":
				return 'info';
				break;
			case "WORK_IN_PROGRESS":
				return 'primary';
				break;
			case "IN_PRODUCTION":
				return 'info';
				break;
			case "INVOICED":
				return 'success';
				break;
			case "DISPATCH":
				return 'warning';
				break;
			case "DELIVERED_NOT_INVOICED":
				return 'default';
				break;
			case "CANCELLED":
				return 'danger';
				break;
			default:
				return 'default';
				break;
		}
	}
	
	public function getClassJobBat($code)
	{
		switch ($code) {
			case "BAT_VAL":
				return 'success';
				break;
			case "BAT_AEL":
				return 'primary';
				break;
			case "BAT_ENV":
				return 'warning';
				break;
			case "BAT_RET":
				return 'danger';
				break;
			case "BAT_TRT":
				return 'default';
				break;
			default:
				return 'default';
				break;
		}
	}
	
	public function getSendDateDevis($idDevis, $typeEvent, $typeOrder = 'ASC')
	{
		$dateSendDevis = null;
		if ($idDevis > 0) {
			// new HdEvents();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.dateevent'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->andWhere('e.typeevent = :typeevent')->setParameter('typeevent', $typeEvent)->orderBy('e.dateevent', $typeOrder);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$dateSendDevis = $rs[0]['dateevent'];
			}
		}
		return $dateSendDevis;
	}

	public function getNewCodeClient($codeClient, $nomClient)
	{
		$vtigerTools = $this->getController()->VtigerTools();
		$vtigerTools->setGlobalConfigurationVtiger();
		$success = false;
		$newCode = '';
		// var_dump($codeClient,$nomClient);
		if (strtolower($codeClient[0]) != 'c') {
			// var_dump('prospect');
			$customers = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy([
				'intraprintcode' => $codeClient
			]);
			if ($customers != null) {
				$customer = $customers[0];
				$jobs = $this->getEntityManager()->getRepository('Admin\Entity\Job')->findBy([
					'customerid' => $customer->getIdcustomer()
				]);
				if ($jobs != null) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')->from('Admin\Entity\Customer', 'c')->where('c.intraprintcode LIKE :intraprintcode')->setParameter('intraprintcode', 'C' . $nomClient[0] . '%')->orderBy('c.intraprintcode', 'DESC');
					$allCustomers = $qb->getQuery()->getResult();
					$compt = '';
					foreach ($allCustomers as $ac) {
						if (is_numeric(substr($ac->getIntraprintcode(), 2))) {
							$compt = substr($ac->getIntraprintcode(), 2);
							break;
						}
					}

					$find = true;
					$i = 0;
					$nbChiffre = 4;
					while ($find) {
						$i++;

						$find = false;
						if ($compt != null && $compt < str_repeat("9", $nbChiffre)) {
							$compt++;
						} else {
							$compt = 1;
						}
						if ($i > str_repeat("9", $nbChiffre)) {
							$nbChiffre++;
							$compt = 1;
						}
						$num_format = $this->formatNombreChiffre(array(
							'ID' => $compt,
							'NOMBRE_CHIFFRE' => $nbChiffre
						));
						$newCode = 'C' . strtoupper($nomClient[0]) . $num_format;
						$isCustomers = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy([
							'intraprintcode' => $newCode
						]);
						if ($isCustomers != null) {
							$find = true;
						} else {
							$newQ = $vtigerTools->getInfosClientByCode($newCode);
							var_dump('--- ' . count($newQ));
							if (count($newQ) > 0) {
								$find = true;
							} else {
								$success = true;
							}
						}
						// var_dump($compt);
					}
					// var_dump('nb cust : '.count($allCustomers),$allCustomers[0]->getIdcustomer(),$compt,$newCode,'$num_format :'.$num_format,'$nbChiffre :'.$nbChiffre,'$i : '.$i,'max : '.str_repeat ( "9", $nbChiffre ));
				}
				// var_dump('nb job : '.count($jobs),$customer->getOldCustomerCode(),$customer->getIntraprintcode());
			}
			// var_dump('nb : '.count($customers));
		} else {
			$num = substr($codeClient, 2);
			if (is_numeric($num) && strtolower($codeClient[1]) == strtolower($nomClient[0])) {
				$success = false;
			} else {
				$success = false;
			}
			// var_dump('client',$num,is_numeric($num),$success);
		}
		return [
			'success' => $success,
			'code' => $newCode,
			'oldcode' => $codeClient
		];
	}
	
	/**
	 * Goodiees traitement
	 */
	public function formatMailGoodiees($tmp_path_file)
	{
		$lines = file($tmp_path_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

		$arrGlobal = array();
		$t1 = $tab = $arr = array();
		$flag = false;
		$k = 0;
		// Affiche toutes les lignes du tableau comme code HTML, avec les numéros de ligne
		foreach ($lines as $line_num => $line) {

			$line = utf8_encode($line);

			// echo "Line #<b>{$line_num}</b> --> " . $line . "<br />\n";

			$needle = 'Société :';
			$vCustomer = $this->getSearchedValue($line, $needle);
			// if( $vCustomer != '' ) echo "Line #<b>{$line_num}</b> --> " .$vCustomer.'<br>';

			if ($vCustomer != '')
				$arrGlobal['COMPANY'] = trim($vCustomer);

			$needle = 'Nom :';
			$vNom = $this->getSearchedValue($line, $needle);
			// if( $vNom != '' ) echo "Line #<b>{$line_num}</b> --> " .$vNom.'<br>';

			if ($vNom != '')
				$arrGlobal['LASTNAME'] = trim($vNom);

			$needle = 'Prénom :';
			$vPrenom = $this->getSearchedValue($line, $needle);
			// if( $vPrenom != '' ) echo "Line #<b>{$line_num}</b> --> " .$vPrenom.'<br>';

			if ($vPrenom != '')
				$arrGlobal['FIRSTNAME'] = trim($vPrenom);

			$needle = 'Email :';
			$vMail = $this->getSearchedValue($line, $needle);
			// if( $vMail != '' ) echo "Line #<b>{$line_num}</b> --> " .$vMail.'<br>';

			if ($vMail != '')
				$arrGlobal['EMAIL'] = trim($vMail);

			$needle = 'Tel :';
			$vTel = $this->getSearchedValue($line, $needle);
			// if( $vTel != '' ) echo "Line #<b>{$line_num}</b> --> " .$vTel.'<br>';

			if ($vTel != '')
				$arrGlobal['TEL'] = trim($vTel);

			$needle = 'Adresse :';
			$vAdr = $this->getSearchedValue($line, $needle);
			// if( $vAdr != '' ) echo "Line #<b>{$line_num}</b> --> " .$vAdr.'<br>';

			if ($vAdr != '')
				$arrGlobal['ADRESS'] = trim($vAdr);

			$needle = 'Code postal :';
			$vZipcode = $this->getSearchedValue($line, $needle);
			// if( $vZipcode != '' ) echo "Line #<b>{$line_num}</b> --> " .$vZipcode.'<br>';

			if ($vZipcode != '')
				$arrGlobal['ZIPCODE'] = trim($vZipcode);

			$needle = 'Ville :';
			$vCity = $this->getSearchedValue($line, $needle);
			// if( $vCity != '' ) echo "Line #<b>{$line_num}</b> --> " .$vCity.'<br>';

			if ($vCity != '')
				$arrGlobal['CITY'] = trim($vCity);

			$needle = 'Pays :';
			$vCountry = $this->getSearchedValue($line, $needle);
			// if( $vCountry != '' ) echo "Line #<b>{$line_num}</b> --> " .$vCountry.'<br>';

			if ($vCountry != '')
				$arrGlobal['COUNTRY'] = trim($vCountry);

			$needle = 'Description :';
			$vDesc = $this->getSearchedValue($line, $needle);
			// if( $vDesc != '' ) echo "Line #<b>{$line_num}</b> --> " .$vDesc.'<br>';

			$needle = 'Référence :';
			$vRef = $this->getSearchedValue($line, $needle);
			// if( $vRef != '' ) echo "Line #<b>{$line_num}</b> --> " .$vRef.'<br>';

			if ($vDesc != '')
				$arrGlobal['PRODUCTS'][$k]['DESC'] = trim($vDesc);
			if ($vRef != '')
				$arrGlobal['PRODUCTS'][$k]['REF'] = trim($vRef);

			$needle = 'Description';
			if (strpos($line, $needle) !== false) {
				$t1[] = $line_num;
				$flag = false;
				$tab[$k] = $arr;
				$arr = [];
			}
			if ($flag) {
				$arr[] = $line;
			}
			$needle = 'Prix à partir de';
			if (strpos($line, $needle) !== false) {
				$t1[] = $line_num;
				$flag = true;
				$k++;
			}
		}

		foreach ($tab as $k => $v) {
			$des = $prix = '';
			$f1 = true;
			foreach ($v as $t) {
				if (is_numeric(trim($t))) {
					$arrGlobal['PRODUCTS'][$k]['QUANTITES'] = trim($t);
					$f1 = false;
				} elseif (!$f1) {
					$prix .= $t;
				}
				if ($f1) {
					$des .= $t;
				}
			}
			$arrGlobal['PRODUCTS'][$k]['DECLINAISON'] = trim($des);
			$arrGlobal['PRODUCTS'][$k]['PRIX'] = trim($prix);
		}
		// var_dump($tab);
		// var_dump($arrGlobal);
		return $arrGlobal;
	}
	
	public function getSearchedValue($string, $needle)
	{
		$v = '';
		if (strpos($string, $needle) !== false) {
			$t = explode($needle, $string);
			$v = ($t[1] != '' && $t[1] != null) ? $t[1] : '';
		}
		return $v;
	}

	public function getIdsDevisByValueFromRfq($value)
	{
		$ids_devis = array();
		if (isset($value) && !empty($value)) {
			// $r=new HdRfq();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r'
			))->from('Admin\Entity\HdRfq', 'r')->where('r.idRfq = :idRfq')->setParameter('idRfq', $value);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $r) {
					$ids_devis[] = $r->getIfkquote()->getId();
				}
			}
		}
		return $ids_devis;
	}
	
	function validateBAT($data_posted, $wtp = false)
	{
		$success = false;
		if ($wtp) {
			$loggedUser = $this->getEntityManager()->find('Admin\Entity\User', 1);
		} else {
			$authenticationService = new AuthenticationService();
			$authenticationService = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
			$loggedUser = $authenticationService->getIdentity();
		}

		// $admin_tools = $this->AdminTools();
		$config = $this->getController()->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];

		// Les emails ADMIN
		$admin1_mail = $config['mail_config']['admin1_mail'];
		$admin2_mail = $config['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $config['mail_config']['dev1_mail'];
		$dev2_mail = $config['mail_config']['dev2_mail'];
		$dev3_mail = $config['mail_config']['dev3_mail'];
		// Les emails fab,pao,support
		$fab_mail = $config['mail_config']['fab_mail'];
		$pao_mail = $config['mail_config']['pao_mail'];
		$support_mail = $config['mail_config']['support_mail'];

		// Infos ste
		$company_name = $config['site_config']['name'];
		$company_adress_l_1 = $config['site_config']['adresse_l_1'];
		$company_adress_l_2 = $config['site_config']['adresse_l_2'];
		$company_tel = $config['site_config']['tel'];
		$company_gerant = $config['site_config']['gerant'];

		$mail_send_array = array();
		$mail_bcc_array = array(
			$dev1_mail,
			$dev2_mail,
			$dev3_mail
		);
		$dateNow = new \DateTime();
		/*
		 * if ($request->isPost()) {
		 * // log file
		 * $logFile = 'public/log/mail_valide_bat.log';
		 * ini_set('error_log', $logFile);
		 * $batdate = null;
		 * $data_posted = $request->getPost();
		 */
		if ($data_posted['idjob'] > 0) {
			$Statut = null;
			$data_Job = null;
			if (!$wtp) {
				if ($data_posted['etat'] == 2) {
					$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 2);
					$jobstatus = $this->getEntityManager()->find('Admin\Entity\jobstatus', 6);
					$batdate = new \DateTime();

					$data_Job = array(
						'JOB_ID' => $data_posted['idjob'],
						'JOB_STATEID' => $Statut,
						'JOB_JOBSTATUSID' => $jobstatus,
						'JOB_DAT_BAT' => $batdate,
						'JOB_IDFKUSER' => $loggedUser
					);
					// Cloture de la tache relance BAT
					$this->closeAutoTask(null, null, 'BAT validé', '', $data_posted['idjob']);
				} elseif ($data_posted['etat'] == 4) {
					$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 4);
					$data_Job = array(
						'JOB_ID' => $data_posted['idjob'],
						'JOB_STATEID' => $Statut,
						'JOB_DAT_BAT' => $batdate,
						'JOB_IDFKUSER' => $loggedUser
					);
				}

				$tool_job = $this->manageJob($data_Job);
				//Mettre a jour la date expedition previsionnel dans le cas validation BAT
				if ($tool_job != null && $data_posted['etat'] == 2) {
					//$tool_job=new Job();
					if ($tool_job->getExpeditionprevuedate() == null) {
						$dExpeditionPrevu = $this->getDateExpeditionCommande($data_posted['idjob']);

						$data_Job_1 = array(
							'JOB_ID' => $data_posted['idjob'],
							'ExpeditionPrevueDate' => $dExpeditionPrevu,
						);
						$tool_job_1 = $this->manageJob($data_Job_1);
					}
				}
			} else {
				$tool_job = $this->getEntityManager()->find('Admin\Entity\job', $data_posted['idjob']);
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $tool_job->getContactsid());
			}

			// tool_job=new Job();
			$data = array();

			if ($tool_job != null) {

				if ($data_posted['etat'] == 2) {
					// creat file production
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $data_posted['idjob'])->orderBy('jb.versionbat', 'DESC');

					$medias = $qb->getQuery()->getResult();

					if (count($medias) > 0) {

						$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
						// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;
						// $media=new Media();
						$data_media = array(
							'PATHNAME' => $media->getPathname(),
							'DATE' => $dateNow,
							'TOKENMEDIABAT' => $media->getTokenmediabat(),
							'MEDIANAMEBAT' => $media->getMedianamebat(),
							'IDJOBS' => $media->getIdjobs(),
							'COMMENTSID' => null,
							'ISPRODFILE' => 1
						);

						$tools_madia = $this->manageMedia($data_media);
						// var_dump($tools_madia);
						// 2 - stocker dans la table Jobbat
						// $data_job_bat = array (
						// 'VERSIONBAT' => $version,
						// 'IDJOB' => $tool_job,
						// 'IDMEDIA'=>$tools_madia,
						// );

						// $tools_id_file_bat = $this->manageFileBat ( $data_job_bat );
					}
				}

				$mail_subject = "My Havet digital : Commande n° " . $tool_job->getJobnumber();

				$titreproduit = "";
				$clientinfo = "";
				$type_mail = "CREATION_CMD";
				$lable = "Commande n° " . $tool_job->getJobnumber() . " : L'état du BAT a été changé";
				if ($data_posted['etat'] == 2) {
					$type_mail = "BAT_VALIDE";
					$lable = "Commande n° " . $tool_job->getJobnumber() . " : L'état du BAT a été changé a bat validé par";
					$mail_subject = "My Havet digital - Validation du BAT: Commande n° " . $tool_job->getJobnumber();
				} elseif ($data_posted['etat'] == 4) {
					$lable = "Commande n° " . $tool_job->getJobnumber() . " : L'état du BAT a été changé a bat retour par";
					$type_mail = "BAT_RETOUR";
					$mail_subject = "My Havet digital - Retour du BAT: Commande n° " . $tool_job->getJobnumber();
				}
				/*
				 * $data_job_evnt = array (
				 * 'EVENT_DAT' => new \DateTime(),
				 * 'IDJOB' => $tool_job,
				 * 'LABEL'=>$lable,
				 * );
				 * $tools_id_job_evnt = $this->manageJobevent ( $data_job_evnt );
				 */
				$nameUser = ($wtp && $contact != null) ? ($contact->getFirstname() . ' ' . $contact->getLastname()) : ($loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')');
				$typeEvent = $type_mail;
				// $detail_ref = '';
				// if (isset($reference)) {
				// $detail_ref = ', Référence : ' . $reference;
				// }
				$contentEvent = $lable . ' : ' . $nameUser;
				$data_event = array(
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime(),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_JOB' => $tool_job->getIdjob(),
					'EVENT_ID_USER' => $loggedUser->getIduser()
				);
				$tools_id_event = $this->manageEvents($data_event);
				// Envoyer un mail de notification HD

				$contentNotif = $contentEvent;
				// $typeNotif = 'RECEPTIONNE_ELL_BAT';
				$data_notifications = array(
					'ID' => 0,
					'NOTIF_DATE' => new \DateTime(),
					'NOTIF_TYPE' => $type_mail,
					'NOTIF_TEXT' => $contentNotif,
					'NOTIF_ID_JOB' => $tool_job->getIdjob()
				);
				$tools_id_notif = $this->manageNotifications($data_notifications);
				$idClient = $tool_job->getContactsid();
				$idFrs = 0;
				$emailFrs = null;

				if ($tool_job->getIdfksupplier() != null && $data_posted['etat'] != 4) {
					$idFrs = $tool_job->getIdfksupplier()->getId();
					$emailFrs = $tool_job->getIdfksupplier()->getEmailcontact();
				}
				$titreproduit = $tool_job->getTitle();
				if ($tool_job->getCustomerid() != null && $tool_job->getCustomerid() > 0) {
					$client = $this->getEntityManager()->find('Admin\Entity\customer', $tool_job->getCustomerid());
					if ($client) {

						$clientinfo .= $client->getNamecustomer() . ' (' . $client->getIntraprintcode() . ')';
					}
				}

				$NOM_CONTACT = '';
				if ($tool_job->getContactsid() > 0) {
					$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $tool_job->getContactsid());
					if ($contact != null) {
						$NOM_CONTACT = $contact->getFirstname() . ' ' . $contact->getLastname();
					}
				}


				if ($tools_id_notif != null) {
					// idfkclient

					// User concernée
					$succ = $this->addNotifUsers($tools_id_notif, array(
						3,
						6
					), $idFrs);
				}
				$dNow = new \DateTime();
				$newBodyMail = '';
				/*
				 * $tabe_frs_mail=null;
				 * $tabe_hd_mail=null;
				 * $tabe_client_mail=null;
				 */
				$datas_template = $this->getContentTemplateMail($type_mail);
				// var_dump($datas_template);
				$TemplateName = null;
				// $subjectEmail=null;
				if (count($datas_template) > 0) {
					$templateHtmlMail = $datas_template["contentEmail"];
					// $subjectEmail=$datas_template ["subjectEmail"];
					$TemplateName = $datas_template["nameEmail"];
					$from_mail = $datas_template["sourceMail"];

					/**
					 * RECUPERER LA CONFIGURATION TEMPLATE
					 */
					$idTemplateMail = $datas_template["id"];
					$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
					$mail_to_array = array();
					// Concernant Fournisseur je récupère tous les users fournisseur
					// var_dump($idFrs);
					if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0 && $idFrs > 0) {
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
						$query = $qb->getQuery();
						$results = $query->getResult();
						if (count($results) > 0) {
							foreach ($results as $userFrs) {
								if ($userFrs->getIdcontactsupplier() > 0) {
									// je cherche les codes types de contact;
									$code_exist = 0;
									// new Hdcontacthastype();
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
									$query = $qb->getQuery();
									$types = $query->getResult();
									if (count($types) > 0) {
										foreach ($types as $t) {
											if ($t->getIdtype() > 0) {
												$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
												if ($tc != null) {
													if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
														$code_exist++;
													}
												}
											}
										}
									}

									if ($code_exist > 0) {
										$mail_to_array[] = $userFrs->getEmailuser();
									}
								}
							}
						}
					}

					// var_dump($mail_to_array);
					// concernant HD
					// $tool_job=new Job();
					// $tool_job->getIfkquote();
					if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
						foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
							if (!in_array($typeContact, array(
								'CHARGE AFFAIRE',
								'DEVISEUR'
							))) {
								$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
							} else {
								// Cas deviseur
								if ($tool_job->getIfkquote() != null) {
									if ($typeContact == 'DEVISEUR') {
										if ($tool_job->getIfkquote()->getIdfkuser() > 0) {
											$user = $this->getEntityManager()->find('Admin\Entity\User', $tool_job->getIfkquote()->getIdfkuser());
											if ($user->getEmailuser() != '') {
												$mail_bcc_array[] = $user->getEmailuser();
											}
										}
									}
									// Cas chargé d'affaire
									if ($typeContact == 'CHARGE AFFAIRE') {
										if ($tool_job->getIfkquote()->getCommercialcode() > 0) {
											$representative = $this->getRepresentative($tool_job->getIfkquote()->getCommercialcode());
											if ($representative->getRepresentativemail() != '') {
												$mail_bcc_array[] = $representative->getRepresentativemail();
											}
										}
									}
								}
							}
						}
					}
					if ($emailFrs != null && count($mail_to_array) == 0) { // /vali
						$mail_send_array = array();
						$mail_send_array[] = $emailFrs;
						// $mail_bcc_array[] = $fab_mail;
						// $mail_bcc_array[] = $pao_mail;
					} else if (count($mail_to_array) > 0) { // ref
						$mail_send_array = array();
						$mail_send_array = array_unique($mail_to_array);

						// $mail_send_array[] = $fab_mail;
						// $mail_send_array[] = $pao_mail;
					} else {
						$mail_send_array = array();
						$mail_send_array[] = $fab_mail;
					}
					// var_dump($mail_send_array);var_dump($mail_bcc_array);
					$mail_send_array = array_unique($mail_send_array);
					$mail_bcc_array = array_unique($mail_bcc_array);

					$NOM_FRS = '';
					if ($tool_job->getIdfksupplier() != null) {
						$NOM_FRS = $tool_job->getIdfksupplier()->getName() . '  (' . $tool_job->getIdfksupplier()->getCode() . ')';
					}

					$NOM_COMMERCIAL = '';
					if ($tool_job->getIfkquote() != null) {
						$q = $tool_job->getIfkquote();
						$NOM_COMMERCIAL = $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')';
					}

					$nomcontact = null;
					$keyword = array(
						"{header_mail_img}",
						"{titre}",
						// "{nameUser}",
						"{datetraitement}",
						"{jobnumber}",
						// "{url_cmd}",
						"{cont_COMMENT_CONTENT}",
						"{usertraitement}",

						"{titreproduit}",
						"{clientinfo}",
						"{NOM_CONTACT}",
						"{NOM_FRS}",
						"{NOM_COMMERCIAL}",

						"{company_name}",
						"{company_adress_l_1}",
						"{company_adress_l_2}",
						"{company_tel}"
					);
					$keyreplace = array(
						$datas_template["urlImage"],
						$mail_subject,
						// (($nomcontact != null) ? $nomcontact : ""),
						$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
						$tool_job->getJobnumber(),
						// ($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat () . '/' . $tool_job->getIdjob ()) : '',
						// '',
						$data_posted['cont_COMMENT_CONTENT'],
						($wtp && $contact != null) ? (ucfirst($contact->getGendercontact()) . ' ' . ucfirst($contact->getFirstname()) . ' ' . strtoupper($contact->getLastname())) : ($loggedUser->getGenderuser() . ' ' . $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . '(' . $loggedUser->getEmailuser() . ')'),

						$titreproduit,
						$clientinfo,

						$NOM_CONTACT,
						$NOM_FRS,
						$NOM_COMMERCIAL,

						$company_name,
						$company_adress_l_1,
						$company_adress_l_2,
						$company_tel
					);
					$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
					// }

					if (isset($newBodyMail) && !empty($newBodyMail)) {

						$data = array(
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject
						);
						$template = 'template_mail';
						// $mail_to_array = array (
						// 'alafai@havetdigital.fr'
						// );

						error_log("valide bat To ");
						error_log(print_r($mail_send_array, true));
						$success = $this->generalSendMail($mail_send_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
						// end mail
						$SendError = "";
						if ($success) {
							$content_mail = "Le mail de validation de bat a été envoyé avec succès";
							error_log("Content " . $content_mail);
						} else {
							$content_mail = "Error d\'envoyé  mail de validation de bat";
							$SendError = "Error d\'envoyé  mail de validation de bat";
							error_log("Content " . $content_mail);
						}
						// $from_mail = "ne-pas-repondre@havetdigital.fr";
						$datah = array(
							'from_mail' => $from_mail,
							'type_mail' => $type_mail,
							'Content_mail' => $newBodyMail,
							'IdJob' => $tool_job->getIdjob(),
							'IdBat' => '',
							'IdDevis' => '',
							'Subject_mail' => $mail_subject,
							'SendDate' => $dNow,
							'SendState' => ($success) ? 1 : 0,
							'RecipientMail' => implode(",", $mail_send_array),
							'BccMail' => implode(",", $mail_bcc_array),
							'SendError' => $SendError,
							'TemplateName' => $TemplateName
						);
						$tool_h_mail = $this->manageMailhisrorique($datah);
					}
				}

				$success = true;
			}
		}
		// }
		return $success;
	}
	
	public function getRequiredTxtFields($codeValeur, $idProduit)
	{
		$tab = array();
		if ($idProduit > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('g')->from('Admin\Entity\HdLineTg', 'g')->where('g.idfkproduct = :idfkproduct')->setParameter('idfkproduct', $idProduit)->andWhere('g.code = :code')->setParameter('code', $codeValeur)->orderBy('g.ordreshow', 'ASC');
			$rs_lines = $qb->getQuery()->getResult();
			if (count($rs_lines) > 0) {
				foreach ($rs_lines as $row) {
					// $row=new HdLineTg();
					if ($row->getIdfktg()->getRequiretxtfield() == 1) {
						$tab[] = array(
							'ID' => $row->getIdfktg()->getId(),
							'VALEUR' => $row->getIdfktg()->getValeur(),
							'LABEL' => $row->getIdfktg()->getLabeltxtfield()
						);
					}
				}
			}
		}
		return $tab;
	}
	
	public function synchroNbDevisCommandeCrm($codeClient, $user)
	{
		$success = false;
		$i = 0;
		if (isset($codeClient) && !empty($codeClient)) {
			$vtigerTools = $this->getController()->VtigerTools();
			$vtigerTools->setGlobalConfigurationVtiger();
			$rs = $vtigerTools->getModuleCount($codeClient, 'Q');
			$nbDevis = $rs[0]->count;
			$rs2 = $vtigerTools->getModuleCount($codeClient, 'P');
			$nbCommande = $rs2[0]->count;
			$user->setNbOldDevis($nbDevis);
			$user->setNbOldCommande($nbCommande);
			$this->getEntityManager()->persist($user);
			$this->getEntityManager()->flush();
			$success = true;
		}
		return $success;
	}
	
	public function synchroCustomerCrm($codeClient)
	{
		$success = false;
		$i = 0;
		if (isset($codeClient) && !empty($codeClient)) {
			$vtigerTools = $this->getController()->VtigerTools();
			$vtigerTools->setGlobalConfigurationVtiger();
			$rs = $vtigerTools->getInfosClientByCode($codeClient);
			//var_dump($rs);die();
			if (count($rs) > 0) {
				foreach ($rs as $client) {
					$representativeCode = $representativeMail = '';
					if ($client->assigned_user_id != '') {
						$representativeCode = $this->getRepresentativeCodeByIdcrm($client->assigned_user_id);
					}
					$intraprintcode = $client->cf_715;
					$idCustomer = $this->getIdCustomerByCode($intraprintcode);

					$creationdate = $updatedate = $lastvisite = $datecreditsafe = null;
					if ($client->createdtime != '' && $client->createdtime != null) {
						$creationdate = new \DateTime($client->createdtime);
					}
					if ($client->modifiedtime != '' && $client->modifiedtime != null) {
						$updatedate = new \DateTime($client->modifiedtime);
					}
					if ($client->cf_717 != '' && $client->cf_717 != null) {
						$lastvisite = new \DateTime($client->cf_717);
					}

					if ($client->cf_833 != '' && $client->cf_833 != null) {
						$datecreditsafe = new \DateTime($client->cf_833);
					}

					$data = array(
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


						'tvaintra' => $client->cf_727,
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

						'isactivewebtoprint' => 1,
						'enabled' => ($client->cf_719 == 'Actif') ? 1 : 0,
						'customerMarginCode' => $client->cf_1259,
						'isactive' => ($client->cf_719 == 'Actif') ? 1 : 0
					);
					$tools_id_customer = $this->manageCustomer($data);

					if ($tools_id_customer > 0) {
						$i++;
						// echo $i . '============>' . $client->accountname . '(ID MYHD : ' . $tools_id_customer . ')==> REP : ' . $representativeCode . '<br>';
						$success = true;
						$idClient = $client->id;
						if (isset($idClient) && !empty($idClient)) {
							$rsc = $vtigerTools->getContactsInfosByClientID($idClient);
							// var_dump($rsc);

							$TAB_IDS_CONTACTS_SYNCHRONIZED = array();

							if (count($rsc) > 0) {
								foreach ($rsc as $c) {
									if ($c->email == null)
										continue;
									$idContact = $this->getIdContact($tools_id_customer, $c->email, $c->firstname, $c->lastname); //var_dump($c->lastname);exit;
									// echo '====> ISFIRST (' .$c->reference.') =>'.$c->firstname . '(SEQ=' . $c->cf_823 . ') - ' . $c->email . ' - ' . $c->contact_no . '<br>';
									$data_contact = array(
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
									$tools_id_contact = $this->manageContact($data_contact);
									$TAB_IDS_CONTACTS_SYNCHRONIZED[] = $tools_id_contact;
									//var_dump($c);
									// Creation compte user Hd
									//if ($tools_id_contact > 0 && $c->reference == 1 && $client->cf_715 != '') {
									if ($tools_id_contact > 0 && $client->cf_715 != '') {
										$id_user = $this->getIdUser($tools_id_customer, $tools_id_contact);

										if ($id_user == 0) {
											$profileid = $this->getEntityManager()->find('Admin\Entity\Profile', 2);
											$lang = $this->getEntityManager()->find('Admin\Entity\Lang', 1);

											//error_log('SYNCHRO CLIENT CRM => MYHD : -CLIENT ID ('.$tools_id_customer.') '.$client->cf_715.' -FIRST NAME : '.$firstname.' -LAST NAME : '.$lastname);
											$login = $this->generatedLoginClientUser($client->cf_715, $c->firstname, $c->lastname);
											$data_user = array(
												"id" => 0,
												"langIdlang" => $lang,
												"genderUser" => $c->salutationtype,
												"firstnameUser" => $c->firstname,
												"lastnameUser" => $c->lastname,
												"emailUser" => $c->email,
												"dateRegisterUser" => time(),
												"ipUser" => $_SERVER['REMOTE_ADDR'],
												"loginUser" => $login,
												"passwordUser" => sha1('myhd18*'),
												"rankUser" => 0,
												"isActiveUser" => 1,
												"profileid" => $profileid,
												"idCustomer" => $tools_id_customer,
												"idContactUser" => $tools_id_contact
											);
											//var_dump($data_user);
											$tools_id_user = $this->manageUser($data_user);
										}
									}
								}
							}
							//error_log(print_r($TAB_IDS_CONTACTS_SYNCHRONIZED,true));
							// Si un contact a été supprimer sur le CRM on met a jour celui ci sur MyHD a inactif.
							if (count($TAB_IDS_CONTACTS_SYNCHRONIZED) > 0) {

								$TAB_IDS_FOR_DISABLED = array();
								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select(array(
									'c.idcontact'
								))->from('Admin\Entity\Contact', 'c')->where('c.customerid = :customerid')->setParameter('customerid', $tools_id_customer)->andWhere('c.idcontact NOT IN (:ids)')->setParameter('ids', $TAB_IDS_CONTACTS_SYNCHRONIZED);
								$rscts = $qb->getQuery()->getResult();
								if (count($rscts) > 0) {
									foreach ($rscts as $tc) {
										$TAB_IDS_FOR_DISABLED[] = $tc['idcontact'];
									}
								}

								if (count($TAB_IDS_FOR_DISABLED) > 0) {
									foreach ($TAB_IDS_FOR_DISABLED as $idcontact) {
										$data_contact = array(
											"CONTACT_ID" => $idcontact,
											"CONTACT_IS_ACTIVE" => 0
										);
										$tools_id_contact = $this->manageContact($data_contact);
									}
								}
							}
						}
					}
				}
			}
		}
		return $success;
	}
	
	public function QZcheckUserTest($idUser, $idTeme)
	{
		$idTest = 0;

		if ($idUser > 0 && $idTeme > 0) {
			$dNowFirst = new \DateTime();
			//$dNowFirst->modify ( '-1 month' );

			$dNowLast = new \DateTime();
			//$dNowLast->modify ( '-1 month' );


			$dNowFirst->modify('first day of this month');
			$dNowLast->modify('last day of this month');

			$date_first = $dNowFirst->format('Y-m-d H:i:s');
			$date_last = $dNowLast->format('Y-m-d H:i:s');

			//error_log('QTEST DATE : '.$date_first.' ====> '.$date_last);
			$t = new QTest();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('t.idtest')->from('Admin\Entity\QTest', 't')
				->where('t.idfkuser = :idfkuser')->setParameter('idfkuser', $idUser)
				->andWhere('t.idfktheme = :idfktheme')->setParameter('idfktheme', $idTeme)
				->andWhere('t.creationdate BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs_lines = $qb->getQuery()->getResult();
			if (count($rs_lines) > 0) {
				$idTest = $rs_lines[0]['idtest'];
			}
		}
		//error_log('ID TEST : '.$idTest);
		return $idTest;
	}
	
	public function manageQtest($data)
	{
		//var_dump($data);
		$t = new QTest();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\QTest', $data['ID']);
		try {
			(isset($data['creationdate'])) ? $t->setCreationdate($data['creationdate']) : '';
			(isset($data['lastquestion'])) ? $t->setLastquestion($data['lastquestion']) : '';
			(isset($data['nbquestion'])) ? $t->setNbquestion($data['nbquestion']) : '';
			(isset($data['score'])) ? $t->setScore($data['score']) : '';
			(isset($data['result'])) ? $t->setResult($data['result']) : '';
			(isset($data['idfkuser'])) ? $t->setIdfkuser($data['idfkuser']) : '';
			(isset($data['idfktheme'])) ? $t->setIdfktheme($data['idfktheme']) : '';

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getIdtest();
		} catch (Exception $e) {
			var_dump($e->getMessage());
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageQResponse($data)
	{
		$r = new QResponse();
		if (isset($data['idresponse']) && $data['idresponse'] > 0)
			$r = $this->getEntityManager()->find('Admin\Entity\QResponse', $data['idresponse']);
		try {
			(isset($data['istrue'])) ? $r->setIstrue($data['istrue']) : '';
			(isset($data['idfkanswer'])) ? $r->setIdfkanswer($data['idfkanswer']) : '';
			(isset($data['idfkquestion'])) ? $r->setIdfkquestion($data['idfkquestion']) : '';
			(isset($data['idfktest'])) ? $r->setIdfktest($data['idfktest']) : '';

			$this->getEntityManager()->persist($r);
			$this->getEntityManager()->flush();
			$tools_id = $r->getIdresponse();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function manageQAvis($data)
	{
		$r = new QAvis();
		if (isset($data['id']) && $data['id'] > 0)
			$r = $this->getEntityManager()->find('Admin\Entity\QAvis', $data['id']);
		try {
			(isset($data['msgavis'])) ? $r->setMsgavis($data['msgavis']) : '';
			(isset($data['acceptcondition'])) ? $r->setAcceptcondition($data['acceptcondition']) : '';
			(isset($data['idfkquestion'])) ? $r->setIdfkquestion($data['idfkquestion']) : '';
			(isset($data['idfktest'])) ? $r->setIdfktest($data['idfktest']) : '';

			$this->getEntityManager()->persist($r);
			$this->getEntityManager()->flush();
			$tools_id = $r->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function getQuestionAnswer($ordreQuestion, $idTheme, $idUser = 0)
	{
		$tabQuestionsAnswers = array();
		if ($ordreQuestion > 0 && $idTheme > 0) {

			$nomCommercial = 0;
			if ($idUser > 0) {
				$nomCommercial = $this->getRepresentativeForQuiz($idUser);
			}

			//error_log(print_r($nomCommercial,true));

			$idQuestionPrincipal = 0;
			$ids_questions = array();
			//new QQuestion();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q.idquestion'))->from('Admin\Entity\QQuestion', 'q')
				->where('q.parentquestion IS NULL')
				->andWhere('q.ordre = :ordre')->setParameter('ordre', $ordreQuestion)
				->andWhere('q.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme);
			$rsqsp = $qb->getQuery()->getResult();
			if (count($rsqsp) > 0) {
				foreach ($rsqsp as $q) {
					$idQuestionPrincipal = $q['idquestion'];
					$ids_questions[] = $q['idquestion'];
				}
			}

			if ($idQuestionPrincipal > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('q.idquestion'))->from('Admin\Entity\QQuestion', 'q')
					->where('q.parentquestion = :parentquestion')->setParameter('parentquestion', $idQuestionPrincipal)
					->andWhere('q.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme);
				$rsqsids = $qb->getQuery()->getResult();
				if (count($rsqsids) > 0) {
					foreach ($rsqsids as $tb) {
						$ids_questions[] = $tb['idquestion'];
					}
				}
			}

			//error_log(print_r($ids_questions,true));

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q'))->from('Admin\Entity\QQuestion', 'q')
				->where('q.idquestion IN (:ids)')->setParameter('ids', $ids_questions);
			$rsqs = $qb->getQuery()->getResult();

			if (count($rsqs) > 0) {
				foreach ($rsqs as $q) {
					$tabAnswers = array();

					if ($q->getIdquestion() > 0) {

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select(array('a'))->from('Admin\Entity\QAnswer', 'a')
							->where('a.idfkquestion = :idfkquestion')->setParameter('idfkquestion', $q->getIdquestion());
						$rsAnswers = $qb->getQuery()->getResult();
						if ($rsAnswers > 0) {
							foreach ($rsAnswers as $a) {
								//$a=new QAnswer();
								$tabAnswers[] = array(
									'ID_ANSWER' => $a->getIdanswer(),
									'CONTENT_ANSWER' => $a->getContent(),
									'CLASS_ANSWER' => $a->getColorclass()
								);
							}
						}
					}

					//$q=new QQuestion();
					if ($q->getParentquestion() != null) {
						$tabQuestionsAnswers[$q->getParentquestion()->getIdquestion()][] = array(
							'ID_QUESTION' => $q->getIdquestion(),
							'CONTENT_QUESTION' => $q->getContent(),
							'CLASS_QUESTION' => '2',
							'TXT_HEADER' => '',
							'CLASS_COLOR_HEADER' => '',
							'CLASS_IMG_HEADER' => '',
							'SHOW_HELP' => '',
							'REQUIRE_FIELDS' => '',
							'ANSWERS' => $tabAnswers
						);
					} else {

						$txtHeaderQuestion = $q->getTxtheaderquestion();

						if (strpos($txtHeaderQuestion, '{CM}') !== false) {
							if (!empty($nomCommercial)) {
								$txtHeaderQuestion = str_replace("{CM}", $nomCommercial, $txtHeaderQuestion);
							}
						}


						$tabQuestionsAnswers[$q->getIdquestion()][] = array(
							'ID_QUESTION' => $q->getIdquestion(),
							'CONTENT_QUESTION' => $q->getContent(),
							'CLASS_QUESTION' => '1',
							'TXT_HEADER' => $txtHeaderQuestion,
							'CLASS_COLOR_HEADER' => $q->getClasscolorheaderquestion(),
							'CLASS_IMG_HEADER' => $q->getClassimgheaderquestion(),
							'SHOW_HELP' => $q->getIsshowhelp(),
							'REQUIRE_FIELDS' => $q->getRequirefields(),
							'ANSWERS' => $tabAnswers
						);
					}
				}
			}
		}
		return $tabQuestionsAnswers;
	}
	
	public function getLastQuestion($idTheme)
	{
		$t = array();
		if ($idTheme > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q.idquestion', 'q.ordre'))->from('Admin\Entity\QQuestion', 'q')
				->andWhere('q.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme)->orderBy('q.ordre', 'DESC')->setMaxResults(1);
			$rsqsids = $qb->getQuery()->getResult();
			if (count($rsqsids) > 0) {
				//$idquestion=$rsqsids[0]['idquestion'];
				//$ordre=$rsqsids[0]['ordre'];
				$t = array(
					'idquestion' => $rsqsids[0]['idquestion'],
					'ordre' => $rsqsids[0]['ordre']
				);
			}
		}
		//error_log(print_r($t,true));
		return $t;
	}
	
	public function getInfosUser($idUser)
	{
		$userTab = null;
		if ($idUser > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('u.iduser', 'u.idcustomer', 'u.idcontactuser', 'u.firstnameuser', 'u.lastnameuser', 'u.emailuser', 'u.tokenbat'))->from('Admin\Entity\User', 'u')
				->where('u.iduser = :iduser')->setParameter('iduser', $idUser);
			$rsusers = $qb->getQuery()->getResult();
			if (count($rsusers) > 0) {
				$userTab['iduser'] = $rsusers[0]['iduser'];
				$userTab['idcustomer'] = $rsusers[0]['idcustomer'];
				$userTab['idcontactuser'] = $rsusers[0]['idcontactuser'];
				$userTab['firstnameuser'] = $rsusers[0]['firstnameuser'];
				$userTab['lastnameuser'] = $rsusers[0]['lastnameuser'];
				$userTab['emailuser'] = $rsusers[0]['emailuser'];
				$userTab['tokenbat'] = $rsusers[0]['tokenbat'];
			}
		}
		return $userTab;
	}
	
	public function getRepresentativeForQuiz($idUser)
	{
		$name = '';
		if ($idUser > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('u.idcustomer'))->from('Admin\Entity\User', 'u')
				->where('u.iduser = :iduser')->setParameter('iduser', $idUser);
			$rsusers = $qb->getQuery()->getResult();
			if (count($rsusers) > 0) {
				$idcustomer = $rsusers[0]['idcustomer'];
				if ($idcustomer > 0) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array('c.representative'))->from('Admin\Entity\Customer', 'c')
						->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idcustomer);
					$rscustomer = $qb->getQuery()->getResult();
					if (count($rscustomer) > 0) {
						$codeCommercial = $rscustomer[0]['representative'];

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select(array('r.representativename'))->from('Admin\Entity\Representative', 'r')->where('r.representativecode = :representativecode')->setParameter('representativecode', $codeCommercial);
						$rs = $qb->getQuery()->getResult();
						if (count($rs) > 0) {
							$name = $rs[0]['representativename'];
						}
					}
				}
			}
		}
		return $name;
	}
	
	public function getInfosThemeClient($idTheme, $idUser)
	{
		$tab = array();
		if ($idTheme > 0 && $idUser > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('t.name'))->from('Admin\Entity\QTheme', 't')
				->where('t.idtheme = :idtheme')->setParameter('idtheme', $idTheme);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$tab['NAME'] = $rs[0]['name'];
			}

			//Information client
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('u.idcustomer', 'u.idcontactuser', 'u.emailuser'))->from('Admin\Entity\User', 'u')
				->where('u.iduser = :iduser')->setParameter('iduser', $idUser);
			$rsusers = $qb->getQuery()->getResult();
			if (count($rsusers) > 0) {
				$idcustomer = $rsusers[0]['idcustomer'];
				$idcontactuser = $rsusers[0]['idcontactuser'];
				$tab['emailuser'] = $rsusers[0]['emailuser'];

				if ($idcustomer > 0) {
					//new Customer();
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array('c.intraprintcode', 'c.namecustomer', 'c.representative'))->from('Admin\Entity\Customer', 'c')
						->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idcustomer);
					$rsc = $qb->getQuery()->getResult();
					if (count($rsc) > 0) {
						$tab['idcustomer'] = $idcustomer;
						$tab['intraprintcode'] = $rsc[0]['intraprintcode'];
						$tab['namecustomer'] = $rsc[0]['namecustomer'];
						$tab['representative'] = $rsc[0]['representative'];
					}
				}

				if ($idcontactuser > 0) {
					//new Contact();
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array('c.firstname', 'c.lastname'))->from('Admin\Entity\Contact', 'c')
						->where('c.idcontact = :idcontact')->setParameter('idcontact', $idcontactuser);
					$rsct = $qb->getQuery()->getResult();
					if (count($rsct) > 0) {
						$tab['firstname'] = $rsct[0]['firstname'];
						$tab['lastname'] = $rsct[0]['lastname'];
					}
				}
			}
		}
		return $tab;
	}
	
	public function getAllQHelp()
	{
		$tab = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('h')->from('Admin\Entity\QHelp', 'h');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $h) {
				//$h=new QHelp();
				$tab[$h->getCode()] = $h->getLabel();
			}
		}
		return $tab;
	}
	
	public function getNbQuestionsTheme($idTheme)
	{
		$NB_QUESTIONS = 0;
		//new QQuestion();
		if ($idTheme > 0) {

			$ids = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q.idquestion'))->from('Admin\Entity\QQuestion', 'q')
				->where('q.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $q) {
					$ids[] = $q['idquestion'];
				}
			}

			$i = 0;
			if (count($ids) > 0) {
				foreach ($ids as $id) {
					//new QAnswer();
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array('count(q.idanswer) as NB'))->from('Admin\Entity\QAnswer', 'q')
						->where('q.idfkquestion = :idfkquestion')->setParameter('idfkquestion', $id);
					$rs = $qb->getQuery()->getResult();
					if (count($rs) > 0) {
						$NBANSWER = $rs[0]['NB'];
						if ($NBANSWER > 0) {
							$i++;
						}
					}
				}
			}

			$NB_QUESTIONS = $i;
		}
		return $NB_QUESTIONS;
	}
	
	public function getNbParticipants($idTheme)
	{
		$nbParticipants = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('count(t.idtest) as NB'))->from('Admin\Entity\QTest', 't')
			->andWhere('t.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$nbParticipants = $rs[0]['NB'];
		}
		return $nbParticipants;
	}
	
	public function sendMailInvitation($idUser, $idTheme, $mailService = null)
	{
		$success = false;
		$tabResult = array();
		if ($idUser > 0 && $idTheme > 0) {
			$tabUser = $this->getInfosUser($idUser);
			if (count($tabUser) > 0) {
				$config = $this->getController()->getServiceLocator()->get('config');
				// Les emails ADMIN
				$admin1_mail = $config['mail_config']['admin1_mail'];
				$admin2_mail = $config['mail_config']['admin2_mail'];
				// Les emails DEV
				$dev1_mail = $config['mail_config']['dev1_mail'];
				$dev2_mail = $config['mail_config']['dev2_mail'];
				$dev3_mail = $config['mail_config']['dev3_mail'];
				// Les emails fab,pao,support
				$fab_mail = $config['mail_config']['fab_mail'];
				$pao_mail = $config['mail_config']['pao_mail'];
				$support_mail = $config['mail_config']['support_mail'];

				// Infos ste
				$company_name = $config['site_config']['name'];
				$company_adress_l_1 = $config['site_config']['adresse_l_1'];
				$company_adress_l_2 = $config['site_config']['adresse_l_2'];
				$company_tel = $config['site_config']['tel'];
				$company_gerant = $config['site_config']['gerant'];


				$dNow = new \DateTime();
				$newBodyMail = $mail_subject = '';
				$datas_template = $this->getContentTemplateMail('INVITATION_QS');
				if (count($datas_template) > 0) {
					$mail_subject = $datas_template["subjectEmail"];
					$templateHtmlMail = $datas_template["contentEmail"];
					$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
					$template_name = $datas_template["nameEmail"];

					$name = $tabUser['firstnameuser'] . ' ' . $tabUser['lastnameuser'];
					$link_qs = 'http://' . $_SERVER['HTTP_HOST'] . '/satisfaction/' . $idTheme . '/' . $tabUser['tokenbat'];

					$urlSignature = $config['module_config']['domaine'] . '/img/signature.jpg';
					//$urlSignature='https://my.havetdigital.fr/img/signature.jpg';//
					$commercial_name = $company_gerant;
					$idCustomer = $tabUser['idcustomer'];
					if ($idCustomer > 0) {
						$tabR = $this->getRepresentativeCodeByIdclient($idCustomer);
						if (isset($tabR[1]) && !empty($tabR[1])) {
							$commercial_name = $tabR[1];
						}
					}
					$keyword = array(
						"{header_mail_img}",
						"{name}",
						"{link_qs}",
						"{commercial_name}",
						"{company_name}",
						//"{company_adress_l_1}",
						//"{company_adress_l_2}",
						//"{company_tel}",
						"{img_signature}"
					);

					$keyreplace = array(
						$datas_template["urlImage"],
						$name,
						$link_qs,

						$commercial_name,
						$company_name,
						//$company_adress_l_1,
						//$company_adress_l_2,
						//$company_tel,
						$urlSignature
					);
					$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
				}

				if (isset($newBodyMail) && !empty($newBodyMail)) {

					$data = array(
						'body_mail' => $newBodyMail,
						'title_mail' => $mail_subject
					);

					$tabResult['INFOS_MAIL'] = $data;

					$template = 'template_mail';

					$mail_to_array = array(
						$tabUser['emailuser'],
						//$dev1_mail
					);

					$mail_bcc_array = array(
						$dev1_mail,
						//$dev2_mail
					);
					$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail, $mailService);
					$tabResult['SUCCESS'] = $success;
				}
			}
		}
		return $tabResult;
	}
	
	public function manageQInvitationHistory($data)
	{
		$r = new QInvitationHistory();
		if (isset($data['id']) && $data['id'] > 0)
			$r = $this->getEntityManager()->find('Admin\Entity\QInvitationHistory', $data['id']);
		try {
			(isset($data['dateinvitation'])) ? $r->setDateinvitation($data['dateinvitation']) : '';
			(isset($data['objectmail'])) ? $r->setObjectmail($data['objectmail']) : '';
			(isset($data['contentmail'])) ? $r->setContentmail($data['contentmail']) : '';
			(isset($data['idfkuser'])) ? $r->setIdfkuser($data['idfkuser']) : '';
			(isset($data['idfktheme'])) ? $r->setIdfktheme($data['idfktheme']) : '';
			(isset($data['issentmail'])) ? $r->setIssentmail($data['issentmail']) : '';

			$this->getEntityManager()->persist($r);
			$this->getEntityManager()->flush();
			$tools_id = $r->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function calculateTauxSatisfactionClient($idTest)
	{
		$t = 0;
		$tab = array(
			1 => 0,
			2 => 30,
			3 => 60,
			4 => 100
		);
		if ($idTest > 0) {
			$iTotal = 0;
			$iPercentage = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('r'))->from('Admin\Entity\QResponse', 'r')
				->where('r.idfktest = :idfktest')->setParameter('idfktest', $idTest);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $r) {
					//$r=new QResponse();
					if ($r->getIdfkanswer()->getContent() > 0) {
						$v = $r->getIdfkanswer()->getContent();
						$iTotal++;
						$iPercentage += $tab[$v];
					}
				}
			}

			if ($iTotal > 0) {
				$t = number_format($iPercentage / $iTotal, 2);
			}
		}
		return $t;
	}
	
	public function calculateTauxSatisfactionGlobal($idTheme)
	{
		$tGlobal = 0;
		$iTotal = 0;
		$iTauxPercentage = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('t.idtest'))->from('Admin\Entity\QTest', 't')
			->andWhere('t.idfktheme = :idfktheme')->setParameter('idfktheme', $idTheme);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $t) {
				$idTest = $t['idtest'];
				if ($idTest > 0) {
					$t = $this->calculateTauxSatisfactionClient($idTest);
					if ($t > 0) {
						$iTotal++;
						$iTauxPercentage += $t;
					}
				}
			}
		}
		if ($iTotal > 0) {
			$tGlobal = number_format($iTauxPercentage / $iTotal, 2);
		}
		return $tGlobal;
	}

	public function getClassCssTaux($t)
	{
		$c = '';
		if ($t >= 0 && $t < 30) {
			$c = 'danger';
		}
		if ($t >= 30 && $t < 60) {
			$c = 'warning';
		}
		if ($t >= 60) {
			$c = 'success';
		}
		return $c;
	}
	
	public function calculateTauxSatisfactionGlobalQuestion($idQuestion)
	{
		$t = 0;
		$tab = array(
			1 => 0,
			2 => 30,
			3 => 60,
			4 => 100
		);
		if ($idQuestion > 0) {
			$iTotal = 0;
			$iPercentage = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('r'))->from('Admin\Entity\QResponse', 'r')
				->where('r.idfkquestion = :idfkquestion')->setParameter('idfkquestion', $idQuestion);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $r) {
					//$r=new QResponse();
					if ($r->getIdfkanswer()->getContent() > 0) {
						$v = $r->getIdfkanswer()->getContent();
						$iTotal++;
						$iPercentage += $tab[$v];
					}
				}
			}

			if ($iTotal > 0) {
				$t = number_format($iPercentage / $iTotal, 2);
			}
		}
		return $t;
	}

	public function generateCodeClient($nomClient, $idClient)
	{
		$newCode = '';
		if (isset($nomClient) && !empty($nomClient)) {
			$find = true;
			$nbChiffre = 4;
			$maxCode = 0;
			/*	$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'MAX(c.intraprintcode)' )->from ( 'Admin\Entity\Customer', 'c' )
			->where ( 'c.intraprintcode LIKE :code' )->setParameter ( 'code', 'C'.strtoupper ( $nomClient [0] ).'%' );
			//->orderBy ( 'c.intraprintcode', 'DESC' );
			$rs = $qb->getQuery ()->getResult ();
			var_dump($rs [0]);exit;
			if (count ( $rs ) > 0) {
			    $maxCode = $rs [0] ['intraprintcode'];
			}
			var_dump($maxCode);
			$maxCode = substr($maxCode, 2);*/
			$maxCode++;
			//		var_dump($maxCode);
			while ($find) {

				$find = false;
				$num_format = $this->formatNombreChiffre(array(
					'ID' => $maxCode, //$idClient
					'NOMBRE_CHIFFRE' => $nbChiffre
				));
				$newCode = 'C' . strtoupper($nomClient[0]) . $num_format;
				//		var_dump($newCode);//exit;
				$isCustomers = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy([
					'intraprintcode' => $newCode
				]);
				if ($isCustomers != null) {
					$find = true;
					$maxCode++;
					//	$idClient++;
				}
			}
			//	die('fin');
		}
		return $newCode;
	}
	
	public function checkIfAssociedAdress($idAdress)
	{
		$r = 0;
		$id = $idCF = $idC = 0;
		if ($idAdress > 0) {
			// new HdCommandeHasAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'c')
				->where('c.idAdresseLivraison = :idAdresseLivraison')->setParameter('idAdresseLivraison', $idAdress);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}

			//new HdCommandeHasAdresseFacturation();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdCommandeHasAdresseFacturation', 'c')
				->where('c.idAdresseFacturation = :idAdresseFacturation')->setParameter('idAdresseFacturation', $idAdress);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idCF = $rs[0]['id'];
			}

			new HdContactLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdContactLivraison', 'c')
				->where('c.idadresse = :idadresse')->setParameter('idadresse', $idAdress);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idC = $rs[0]['id'];
			}
		}

		if ($id > 0 || $idCF > 0 || $idC > 0) {
			$r = 1;
		}

		return $r;
	}
	
	public function getCodeCustomer($idCustomer)
	{
		$code = '';
		if ($idCustomer > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.intraprintcode',
			))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idCustomer);
			$rs = $qb->getQuery()->getResult();
			$c = $rs[0];
			$code = $c['intraprintcode'];
		}
		return $code;
	}
	
	public function checkIfAssociedContact($idContact)
	{
		$r = 0;
		$id = $idJob = $idT = $idTC = $idLivC = $idContactHasType = $idBon = $idCHAL = $idCHAF = 0;
		if ($idContact > 0) {
			//Devis
			new HdQuote();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'q.id'
			))->from('Admin\Entity\HdQuote', 'q')
				->where('q.idfkcontact = :idfkcontact')->setParameter('idfkcontact', $idContact);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
			//Commande
			new Job();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.idjob'
			))->from('Admin\Entity\Job', 'j')
				->where('j.contactsid = :contactsid')->setParameter('contactsid', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idJob = $rsj[0]['idjob'];
			}

			//Taches
			new HdTache();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdTache', 't')
				->where('t.idContact = :idContact')->setParameter('idContact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idT = $rsj[0]['id'];
			}

			//Taches comment
			new HdTacheComment();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdTacheComment', 't')
				->where('t.idContact = :idContact')->setParameter('idContact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idTC = $rsj[0]['id'];
			}

			//HD CONTACT LIVRAISON
			new HdContactLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdContactLivraison', 't')
				->where('t.idcontact = :idcontact')->setParameter('idcontact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idLivC = $rsj[0]['id'];
			}

			//HD CONTACT has type
			new Hdcontacthastype();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\Hdcontacthastype', 't')
				->where('t.idcontact = :idcontact')->setParameter('idcontact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idContactHasType = $rsj[0]['id'];
			}

			//HD bon livraison
			new HdBonLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdBonLivraison', 't')
				->where('t.idContact = :idContact')->setParameter('idContact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idBon = $rsj[0]['id'];
			}

			//HdCommandeHasAdresseLivraison
			new HdCommandeHasAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdCommandeHasAdresseLivraison', 't')
				->where('t.idContact = :idContact')->setParameter('idContact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idCHAL = $rsj[0]['id'];
			}
			//HdCommandeHasAdresseFacturation
			new HdCommandeHasAdresseFacturation();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't.id'
			))->from('Admin\Entity\HdCommandeHasAdresseFacturation', 't')
				->where('t.idContact = :idContact')->setParameter('idContact', $idContact);
			$rsj = $qb->getQuery()->getResult();
			if (count($rsj) > 0) {
				$idCHAF = $rsj[0]['id'];
			}
		}

		if ($id > 0 || $idJob > 0 || $idT > 0 || $idTC > 0 || $idLivC > 0 || $idContactHasType > 0 || $idBon > 0 || $idCHAL > 0 || $idCHAF > 0) {
			$r = 1;
		}

		return $r;
	}
	
	public function getVersionBat($idjob)
	{
		$version = 0;
		if ($idjob > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('MAX(jb.versionbat) AS version')
				->from('Admin\Entity\Jobbat', 'jb')
				->where('jb.idjob = :id')
				->setParameter('id', $idjob)
				->orderBy('jb.idjobbat', 'DESC');

			$fichiers = $qb->getQuery()->getResult();

			if (count($fichiers) > 0) {
				$version = ((int) $fichiers[0]["version"]) + 1;
			}
		}
		return $version;
	}
	
	public function sendMailBatAutomatic($type_mail, $mail_subject, $idjob)
	{
		// send mail type BAT VALIDE
		if ($idjob < 1) {
			return false;
		}

		$config = $this->getController()->getServiceLocator()->get('config');

		// Les emails ADMIN
		$admin1_mail = $config['mail_config']['admin1_mail'];
		$admin2_mail = $config['mail_config']['admin2_mail'];
		// Les emails DEV
		$dev1_mail = $config['mail_config']['dev1_mail'];
		$dev2_mail = $config['mail_config']['dev2_mail'];
		$dev3_mail = $config['mail_config']['dev3_mail'];
		// Les emails fab,pao,support
		$fab_mail = $config['mail_config']['fab_mail'];
		$pao_mail = $config['mail_config']['pao_mail'];
		$support_mail = $config['mail_config']['support_mail'];
		$domaine = $config['module_config']['domaine'];

		// Infos ste
		$company_name = $config['site_config']['name'];
		$company_adress_l_1 = $config['site_config']['adresse_l_1'];
		$company_adress_l_2 = $config['site_config']['adresse_l_2'];
		$company_tel = $config['site_config']['tel'];
		$company_gerant = $config['site_config']['gerant'];

		$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
		$dNow = new \DateTime();
		$newBodyMail = '';
		$TemplateName = '';
		$datas_template = $this->getContentTemplateMail($type_mail);
		if (count($datas_template) > 0) {
			$templateHtmlMail = $datas_template["contentEmail"];
			$TemplateName = $datas_template["nameEmail"];
			$from_mail = $datas_template["sourceMail"];
			$idClient = $job->getCustomerid();
			if ($idClient > 0) {

				$mail_to_array = $mail_bcc_array = array();

				// if($job->getContactsid()!=null && $job->getContactsid()>0){
				$contact = null;
				$user = null;
				error_log("contact" . $job->getContactsid());
				$idContact = $job->getContactsid();
				if (!$idContact && $job->getIfkquote() != null) {
					// new Contact();
					// $job=new Job();

					$emailContactQuote = $job->getIfkquote()->getEmailcontact();

					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')
						->from('Admin\Entity\Contact', 'c')
						->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')
						->where('c.customerid = :customerid')
						->setParameter('customerid', $idClient)
						->andWhere('c.emailcontact = :emailcontact')
						->setParameter('emailcontact', $emailContactQuote)
						->andWhere('c.isActive = :isActive')
						->setParameter('isActive', 1);
					$contacts = $qb->getQuery()->getResult();
					if (count($contacts) > 0) {
						$contact = $contacts[0];

						foreach ($contacts as $c) {

							if ($c->getIsfirst() == 1) {
								$contact = $c;
							}
						}
						$idContact1 = $contact->getIdcontact();
						if ($idContact1 > 0) {
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('u')
								->from('Admin\Entity\User', 'u')
								->where('u.idcontactuser = :idcontactuser')
								->setParameter('idcontactuser', $idContact1);
							$rsusers = $qb->getQuery()->getResult();
							if (count($rsusers) > 0) {
								$user = $rsusers[0];
							}
						}
					}
				} else {

					// $contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid() );
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c', 'u')
						->from('Admin\Entity\Contact', 'c')
						->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')
						->where('c.idcontact = :idc')
						->setParameter('idc', $job->getContactsid());
					$contacts = $qb->getQuery()->getResult();
					if (count($contacts) > 0) {
						$contact = $contacts[0];
						$user = $contacts[1];
					}
				}

				error_log("send mail update bat");
				if ($contact != null && $user != null) {
					$nomcontact = $contact->getFirstname() . ' ' . $contact->getLastname();
					if ($user != null) {
						$data_user = array(
							'id' => $user->getIduser(),
							'tokenbat' => md5($user->getIduser())
						);
						$user = $this->manageUser($data_user);
					}
					$keyword = array(
						"{header_mail_img}",
						"{titre}",
						"{nameUser}",
						"{datetraitement}",
						"{jobnumber}",
						"{url_cmd}",
						"{usertraitement}",

						"{company_name}",
						"{company_adress_l_1}",
						"{company_adress_l_2}",
						"{company_tel}"

					);
					$keyreplace = array(
						$datas_template["urlImage"],
						$mail_subject,
						(($nomcontact != null) ? $nomcontact : ""),
						$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
						$job->getJobnumber(),
						($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $job->getIdjob()) : '',
						'ADMIN MYHD',


						$company_name,
						$company_adress_l_1,
						$company_adress_l_2,
						$company_tel
					);
					$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);

					if (isset($newBodyMail) && !empty($newBodyMail)) {

						$data = array(
							'body_mail' => $newBodyMail,
							'title_mail' => $mail_subject
						);
						$template = 'template_mail';

						error_log("nomcontact" . $contact->getGenderContact() . ' ' . $contact->getFirstname() . ' ' . $contact->getLastname());
						error_log("mail contact" . $contact->getEmailcontact());
						if ($contact->getEmailcontact() != null) {
							$mail_to_array[] = $contact->getEmailcontact();
							error_log('MAIL TO : ' . $contact->getEmailcontact());
						} else {

							$mail_to_array[] = $emailContactQuote;
							error_log("adresse mail invalide");
						}

						//


						/**
						 * RECUPERER LA CONFIGURATION TEMPLATE
						 */
						$idTemplateMail = $datas_template["id"];
						$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

						$idFrs = 0;

						if ($job->getIdfksupplier() != null) {
							$idFrs = $job->getIdfksupplier()->getId();
						}
						//Concernant Fournisseur je récupère tous les users fournisseur
						if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0  && $idFrs > 0) {
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('u')->from('Admin\Entity\User', 'u')
								->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
							$query = $qb->getQuery();
							$results = $query->getResult();
							if (count($results) > 0) {
								foreach ($results as $userFrs) {
									if ($userFrs->getIdcontactsupplier() > 0) {
										//je cherche les codes types de contact;
										$code_exist = 0;
										//new Hdcontacthastype();
										$qb = $this->getEntityManager()->createQueryBuilder();
										$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
										$query = $qb->getQuery();
										$types = $query->getResult();
										if (count($types) > 0) {
											foreach ($types as $t) {
												if ($t->getIdtype() > 0) {
													$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
													if ($tc != null) {
														if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
															$code_exist++;
														}
													}
												}
											}
										}

										if ($code_exist > 0) {
											$mail_bcc_array[] = $userFrs->getEmailuser();
										}
									}
								}
							}
						}

						//concernant HD
						//                         $tool_job=new Job();
						//                         $tool_job->getIfkquote();
						if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
							foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
								if (!in_array($typeContact, array('CHARGE AFFAIRE', 'DEVISEUR'))) {
									$mail_bcc_array[] = $this->getAdresseMailTypeContactHD($typeContact);
								} else {
									//Cas deviseur
									if ($job->getIfkquote() != null) {
										if ($typeContact == 'DEVISEUR') {
											if ($job->getIfkquote()->getIdfkuser() > 0) {
												$user = $this->getEntityManager()->find('Admin\Entity\User', $job->getIfkquote()->getIdfkuser());
												if ($user->getEmailuser() != '') {
													$mail_bcc_array[] = $user->getEmailuser();
												}
											}
										}
										//Cas chargé d'affaire
										if ($typeContact == 'CHARGE AFFAIRE') {
											if ($job->getIfkquote()->getCommercialcode() > 0) {
												$representative = $this->getRepresentative($job->getIfkquote()->getCommercialcode());
												if ($representative->getRepresentativemail() != '') {
													$mail_bcc_array[] = $representative->getRepresentativemail();
												}
											}
										}
									}
								}
							}
						}


						$mail_bcc_array = array(
							$dev1_mail,
							$dev2_mail,
							//$pao_mail
						);


						$mail_to_array = array_unique($mail_to_array);
						$mail_bcc_array = array_unique($mail_bcc_array);
						//error_log('MAIL TO : ' );
						//error_log(print_r($mail_to_array,true));
						//error_log('MAIL BCC : ');
						//error_log(print_r($mail_bcc_array,true));
						// $mail_to_array [] = $dev1_mail;

						$date_send = new \DateTime();

						$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
						// end mail
						$SendError = "";
						if ($success) {
							$content_mail = "notification : mail de transfert bat a été envoyé avec succès";
							error_log("Content " . $content_mail);
						} else {
							$content_mail = "notification : Error d\'envoyé  mail de transfert bat";
							$SendError = " Error d\'envoyé  mail de transfert bat";
							error_log("Content " . $content_mail);
						}

						$datah = array(
							'from_mail' => $from_mail,
							'type_mail' => $type_mail,
							'Content_mail' => $newBodyMail,
							'IdJob' => $job->getIdjob(),
							'IdBat' => '',
							'IdDevis' => '',
							'Subject_mail' => $mail_subject,
							'SendDate' => $date_send,
							'SendState' => ($success) ? 1 : 0,
							'RecipientMail' => implode(",", $mail_to_array),
							'BccMail' => implode(",", $mail_bcc_array),
							'SendError' => $SendError,
							'TemplateName' => $TemplateName
						);

						$tool_h_mail = $this->manageMailhisrorique($datah);
					}
				}
			}
		}
	}
	
	public function checkUserCommercial($code)
	{
		$user = null;
		if ($code > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.representativecode = :representativecode')->setParameter('representativecode', $code);
			$query = $qb->getQuery();
			$results = $query->getResult();
			if (count($results) > 0) {
				$user = $results[0];
			}
		}
		return $user;
	}
	
	public function checkIfAssociedRepresentatives($code)
	{
		$r = 0;
		$id = 0;
		if ($code > 0) {
			//client
			new Customer();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idcustomer'
			))->from('Admin\Entity\Customer', 'c')
				->where('c.representative = :representative')->setParameter('representative', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idcustomer'];
			}
		}
		if ($id > 0) {
			$r = 1;
		}
		return $r;
	}
	
	public function generateCodeRepresentative($nom)
	{
		$newCode = '';
		if (isset($nom) && !empty($nom)) {
			$find = true;
			//Rechercher max code
			$maxCode = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r.representativecode')->from('Admin\Entity\Representative', 'r')->orderBy('r.representativecode', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$maxCode = $rs[0]['representativecode'];
			}
			$maxCode++;
			while ($find) {
				$find = false;
				//$newCode = strtoupper ( $nom [0] ).strtoupper ( $nom [1] ).'COM'.$maxCode;
				$newCode = $maxCode;
				$reps = $this->getEntityManager()->getRepository('Admin\Entity\Representative')->findBy([
					'representativecode' => $newCode
				]);

				if ($reps != null) {
					$find = true;
					$maxCode++;
				}
			}
		}
		return $newCode;
	}

	public function generatedLoginRepresentativeUser($nom, $code)
	{
		$newLogin = '';
		if (isset($nom) && !empty($nom) && $code > 0) {
			$find = true;

			while ($find) {
				$find = false;
				$newLogin = strtoupper($nom[0]) . strtoupper($nom[1]) . 'COM' . $code;

				$reps = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy([
					'loginuser' => $newLogin
				]);

				if ($reps != null) {
					$find = true;
					$code++;
				}
			}
		}
		return $newLogin;
	}
	/**
	 * Creation pdf devis blank
	 */
	public function createPdfPochetteDevis2($idDevis)
	{
		$success = false;

		if ($idDevis < 1) {
			return false;
		}

		$dNow = new \DateTime();

		$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);

		$config = $this->getController()->getServiceLocator()->get('config');
		$path = $config['module_config']['path_tmp_pochettes_devis'] . '/';

		// create new PDF document
		$pdf = new TcPdfTools(PDF_PAGE_ORIENTATION, PDF_UNIT, 'A3', true, 'UTF-8', false);

		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('HAVET DIGITAL');
		$pdf->SetTitle('POCHETTE DEVIS ' . $d->getQuotenumber());
		$pdf->SetSubject('POCHETTE DEVIS ' . $d->getQuotenumber());
		$pdf->SetKeywords('POCHETTE DEVIS ' . $d->getQuotenumber());



		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		$pdf->SetMargins(0, 0, 0);
		// remove default header/footer
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(0);


		// set auto page breaks
		$pdf->SetAutoPageBreak(false, 0);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
			require_once(dirname(__FILE__) . '/lang/eng.php');
			$pdf->setLanguageArray($l);
		}

		// ---------------------------------------------------------

		//$pdf->SetDisplayMode('fullpage', 'SinglePage', 'UseNone');

		// set font
		$fontname = 'markpro';
		$pdf->SetFont($fontname, '', 8);

		// add a page
		$pdf->AddPage('L', 'A3');
		//$pdf->AddPage ();


		$numeroDevis = $d->getQuotenumber();
		$titreDevis = $d->getQuotetitle();

		$qte = $d->getQuantity();
		if ($d->getQuantityselect() > 0) {
			$qte = $d->getQuantityselect();
		} elseif ($d->getQuantityselect() == 'AUTRE') {
			$qte = $d->getQuantity();
		}

		$currency = $this->getCurrencyById($d->getCurrencyId());
		$prixV = $d->getPrixpropose();


		$numCmd = '';
		$idJob = 0;
		$job = null;
		$dateCommande = '';
		// Récupérer le num de la commande
		if ($d->getQuotestatus() == 'Accepté') {
			$tab_job = $this->getInfosJobByIdQuote($d->getId());
			if (count($tab_job) > 0) {
				$numCmd = $tab_job['jobnumber'];
				$idJob = $tab_job['idjob'];
				$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
				//$job=new Job();
				if ($job->getDate() != null) {
					$dateCommande = $job->getDate()->format('d/m/Y h:i:s');
				}
			}
		}

		$nameSupplier = '';
		$supplier = null;
		$infosFournisseur = array();
		if ($d->getIdfksupplier() != null) {
			$supplier = $d->getIdfksupplier();
			$infosFournisseur = $this->getInfosSupplierProfil($supplier->getId());

			if (count($infosFournisseur) > 0) {
				$nameSupplier = $infosFournisseur['nameFrs'] . ' (' . $infosFournisseur['codeFrs'] . ')';
			}
		}

		$companyName = $config['site_config']['name'];
		$companyTel = $config['site_config']['tel'];
		$companyDirection = $config['site_config']['gerant'];

		$commercialName = ($d->getCommercialname()) ? $d->getCommercialname() : $companyDirection;

		$txtDateYear = $dNow->format('Y');
		$txtDateMonth = $dNow->format('m');
		$txtDateDay = $dNow->format('d');

		$txtDateHours = $dNow->format('H:i:s');



		$nameCustomer = $codeCustomer = '';
		if ($d->getIdfkclient()) {
			$nameCustomer = $this->getNameCustomer($d->getIdfkclient());
			$codeCustomer = $this->getCodeCustomer($d->getIdfkclient());
		}



		// Infos contact
		$nameContact = $emailContact = $phoneContact = $faxContact = $mobileContact = '';
		if ($d->getIdfkcontact()) {
			$contact = $this->getContact($d->getIdfkcontact());
			$nameContact = ($contact) ? $contact['firstname'] . ' ' . $contact['lastname'] : '';
			$emailContact = ($contact) ? $contact['emailcontact'] : '';
			$phoneContact = ($contact) ? $contact['phone'] : '';
			$faxContact = ($contact) ? $contact['fax'] : '';
			$mobileContact = ($contact) ? $contact['mobile'] : '';
		}

		$codeProduit = '';
		if ($d->getIdfkfamilyproduct() > 0) {
			$p = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $d->getIdfkfamilyproduct());
			//$p=new RfqFamily();
			$codeProduit = $p->getCodefamily();
		}


		$px = $pdf->getPageWidth();
		$ph = $pdf->getPageHeight();

		// set bacground image
		$img_file = $path . 'BACKGROUND_POCHETTE_DEVIS.jpg';
		$pdf->Image($img_file, '', '', $px, $ph, '', '', '', false, 300, 'C', false, false, 0);


		$pdf->MultiCell(5, 5, 'X', 0, '', 1, 0, 331.5, 8.5, true);
		if ($numCmd != '') {
			$pdf->MultiCell(5, 5, 'X', 0, '', 1, 0, 351.5, 8.5, true);
		}

		//DEVIS
		//$d=new HdQuote();
		$dateDevis = $d->getDatecreationquote()->format('d/m/Y h:i:s');
		$pdf->MultiCell(40, 3, $numeroDevis, 0, '', 1, 0, 223, 30.5, true);
		$pdf->MultiCell(40, 3, $dateDevis, 0, '', 1, 0, 223, 35, true);

		$pdf->MultiCell(41, 8, $commercialName, 0, '', 1, 0, 271, 31, true);


		$yDate = 29.8;
		$pdf->MultiCell(10, 5, $txtDateDay, 0, '', 1, 0, 351, $yDate, true);
		$pdf->MultiCell(10, 5, $txtDateMonth, 0, '', 1, 0, 358, $yDate, true);
		$pdf->MultiCell(10, 5, $txtDateYear, 0, '', 1, 0, 367, $yDate, true);
		$pdf->MultiCell(15, 5, $txtDateHours, 0, '', 1, 0, 398, $yDate, true);


		//Numero commande
		$pdf->MultiCell(40, 3, $numCmd, 0, '', 1, 0, 223, 46.5, true);
		//$dateCommande
		$pdf->MultiCell(40, 3, $dateCommande, 0, '', 1, 0, 223, 50.5, true);

		//Qte 
		//$pdf->MultiCell(20, 4, $qte.' EX', 0, '', 1, 0, 333, 50.1, true);
		//Prix vente
		//$pdf->MultiCell(20, 4, number_format($prixV,2).' €', 0, '', 1, 0, 372, 50.1, true);

		$pdf->MultiCell(90, 5, $nameCustomer, 0, '', 1, 0, 242, 62, true);
		$pdf->MultiCell(52, 5, $codeCustomer, 0, '', 1, 0, 362, 60, true);

		$pdf->MultiCell(85, 5, $nameContact, 0, '', 1, 0, 248, 70, true);
		$pdf->MultiCell(52, 5, $phoneContact, 0, '', 1, 0, 362, 66.5, true);

		//$faxContact=$phoneContact;
		//$mobileContact=$phoneContact;

		$pdf->MultiCell(52, 5, $faxContact, 0, '', 1, 0, 362, 72.6, true);
		$pdf->MultiCell(90, 5, $emailContact, 0, '', 1, 0, 243, 78, true);
		$pdf->MultiCell(52, 5, $mobileContact, 0, '', 1, 0, 362, 78.5, true);

		// print a block of text using Write()
		//$pdf->Write(70, $numeroDevis, '', 0, 'C', true, 0, false, false, 0);

		$pdf->MultiCell(129.5, 17, $titreDevis, 0, '', 1, 0, 223, 95, true);

		//Ajout description
		$descDevis = $d->getTxtdescription();

		$pdf->MultiCell(190, 6, 'Description :', 0, '', 1, 0, 6, 7, true);
		$pdf->writeHTMLCell(190, 270, 6, 14, $descDevis, 'LRTB', 1, 0, true, 'L', true);

		//Code produit $codeProduit
		$pdf->MultiCell(32, 5, $codeProduit, 0, '', 1, 0, 382, 88.2, true);

		//Prepresse

		$codePrepress = $d->getTxtoptionpao();

		//$codePrepress='FC';
		//Réimpression sans changement
		if ($codePrepress == 'FR') {
			$xPos = 249.8;
			$yPos = 116;
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, $xPos, $yPos, true);
		}
		//Réimpression avec modification
		if ($codePrepress == 'RM') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 302, 116, true);
		}
		//Fourni en PDF
		if ($codePrepress == 'FPF') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 249.7, 123.5, true);
		}
		//Fichier a composer
		if ($codePrepress == 'FC') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 302, 123.5, true);
		}

		//Les emements du devis
		$tabFormatFerme = $tabFormatOuvert = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idDevis);
		$elements = $qb->getQuery()->getResult();
		if (count($elements) > 0) {

			$xPosElement = 223;
			$yPosElement = 136.5;
			foreach ($elements as $k => $e) {



				// Faconnage
				$txtFaconnage = $e->getTxtfaconnage();
				if ($e->getTxtfaconnageselect() != 'AUTRE' && $e->getTxtfaconnageselect() != null) {

					$stf = $e->getTxtfaconnageselect();

					if (substr($stf, -1) == ';') {
						$txtFaconnage = substr_replace($stf, "", -1);
					} else {
						$txtFaconnage = $stf;
					}

					//$txtFaconnage = $e->getTxtfaconnageselect ();
				}
				$pFaconnage = '';
				if ($txtFaconnage != '') {
					$pFaconnage = '<li>Assemblage et façonnage : ' . $txtFaconnage . '</li>';
				}
				// Finition
				$txtFinEl = $e->getTxtfinition();
				if ($e->getTxtfinitionselect() != 'AUTRE' && $e->getTxtfinitionselect() != null) {

					$stfin = $e->getTxtfinitionselect();

					if (substr($stfin, -1) == ';') {
						$txtFinEl = substr_replace($stfin, "", -1);
					} else {
						$txtFinEl = $stfin;
					}
				}
				$pFinition = '';
				if ($txtFinEl != '') {
					$pFinition = '<li>Finition : ' . $txtFinEl . '</li>';
				}
				$ulOprionFinFaconnage = $pFaconnage . $pFinition;

				// error_log(print_r($ulOprionFinFaconnage,true));

				// txtFormatSelect
				$formatFerme = ' FF : ' . $e->getTxtformat();
				if ($e->getTxtFormatSelect() != 'AUTRE' && $e->getTxtFormatSelect() != null) {
					$formatFerme = ' FF : ' . $e->getTxtFormatSelect();
				}

				$tabFormatFerme[] = $formatFerme;

				// Impression txtprintselect
				$print = $e->getTxtprint();
				if ($e->getTxtprintselect() != 'AUTRE' && $e->getTxtprintselect() != null) {

					$stprint = $e->getTxtprintselect();

					if (substr($stprint, -1) == ';') {
						$print = substr_replace($stprint, "", -1);
					} else {
						$print = $stprint;
					}

					//$print = $e->getTxtprintselect ();
				}
				// Description element nb page ...
				$elementdescription = $e->getTxtelementdescription();
				if ($e->getTxtelementdescriptionselect() != 'AUTRE' && $e->getTxtelementdescriptionselect() != null) {
					$elementdescription = $e->getTxtelementdescriptionselect();
				}

				if ($elementdescription != '') {
					$elementdescription = '<li>' . $elementdescription . '</li>';
				}
				// Format ouvert
				// $e=new HdElementsQuote();
				$formatOuvert = '';
				if ($e->getTxtelementformatouvertselect() != 'AUTRE' && $e->getTxtelementformatouvertselect() != null) {
					$formatOuvert = ' FO : ' . $e->getTxtelementformatouvertselect();
				} else if ($e->getTxtelementformatouvert() != null) {
					$formatOuvert = ' FO : ' . $e->getTxtelementformatouvert();
				}

				$tabFormatOuvert[] = $formatOuvert;


				$paper = '';
				if ($e->getTxtsupport() == "AUTRE") {
					$paper = $e->getTxtautresupport();
				} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
					$paper = $this->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
				}


				$infosTxtElement = $e->getElementtitle() . ' / ' . $formatFerme . $formatOuvert . ' / ' . $paper . ' / ' . $print . ' ' . $txtFaconnage . ' ' . $txtFinEl;
				$pdf->MultiCell(192, 8, $infosTxtElement, 0, '', 1, 0, $xPosElement, $yPosElement, true);

				$yPosElement = $yPosElement + 8;
			}
		}

		//Affichage des formats 

		$tabFormatFerme = array_unique($tabFormatFerme);
		$tabFormatOuvert = array_unique($tabFormatOuvert);


		$xFF = 356;
		$yFF = 100;
		if (count($tabFormatFerme) > 0) {
			foreach ($tabFormatFerme as $ff) {
				$pdf->MultiCell(80, 30, $ff, 0, '', 1, 0, $xFF, $yFF, true);
				$yFF = $yFF + 3;
			}
		}

		$xFO = 356;
		$yFO = 115;
		if (count($tabFormatOuvert) > 0) {
			foreach ($tabFormatOuvert as $fo) {
				$pdf->MultiCell(80, 30, $fo, 0, '', 1, 0, $xFO, $yFO, true);
				$yFO + 5;
			}
		}
		//Faconnage finition assemblage 


		$txtAssemblage = $d->getTxtassemblage();
		if ($d->getTxtassemblageselect() != 'AUTRE' && $d->getTxtassemblageselect() != null) {
			$txtAssemblage = $d->getTxtassemblageselect();
		}

		$txtFinitionGeneral = $d->getTxtfaconnagefingenral();
		if ($d->getTxtfinitiongenralselect() != 'AUTRE' && $d->getTxtfinitiongenralselect() != null) {
			$txtFinitionGeneral = $d->getTxtfinitiongenralselect();
		}

		// $d=new HdQuote();
		$txtEmballageV2 = '';
		if ($d->getTypeemballage() != null) {
			$TAB_TXT_PACKING = $this->formatagePackingsQuoteForPdf($d->getId(), $d->getTypeemballage());
			if ($d->getTypeemballage() == 1) {
				$txtEmballageV2 = ' : au mieux : ';
			}
			if (count($TAB_TXT_PACKING) > 0) {
				$nbTotal = count($TAB_TXT_PACKING);
				$txtEmballageV2 = ' : ';
				foreach ($TAB_TXT_PACKING as $k => $txt) {
					$virgule = ($k == $nbTotal - 1) ? '' : ', ';
					$txtEmballageV2 .= $txt . $virgule;
				}
			}
		}
		$autreEmballage = ($d->getTxtemballage()) ? ' ' . $d->getTxtemballage() : '';
		$txtEmballage = $txtEmballageV2;
		if (isset($autreEmballage) && !empty($autreEmballage)) {
			$txtEmballage = $txtEmballageV2 . $autreEmballage;
		}

		$txtTransport = '';
		if ($d->getTxttransportselect() != null) {
			$txtTransport = $d->getTxttransportselect();
		}
		//$txtExpedition = $txtTransport . $d->getTxtexpedition ();

		$txtAdresseFacturation = $d->getAdressfacturationone() . ' ' . $d->getAdressfacturationtwo() . ' ' . $d->getZipcodefacturation() . ' ' . $d->getCityfacturation();
		$txtPrecision = $d->getTxtprecisionfacturation();
		$txtRemGeneral = $d->getTxtremgeneral();


		$txtFacFinAss = $txtRemGeneral . ' ' . $txtFinitionGeneral . ' ' . $txtAssemblage . ' ' . $txtPrecision;
		//$txtFacFinAss="Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.sed do eiusmod tempor incididunt mouhssin.hidaoui test.";
		//Max size fintxt = 411
		//error_log('MAX SIZE txt fin ='.strlen($txtFacFinAss));

		$txtFacFinAss = $this->formatTxtLenght($txtFacFinAss, 411);

		$pdf->MultiCell(192, 12, $txtFacFinAss, 0, '', 1, 0, 223, 194, true);
		//Emballage
		$pdf->MultiCell(172, 5, $txtEmballage, 0, '', 1, 0, 243, 210, true);

		//Livraison

		//$txtTransport = 'Départ usine';

		//Messagerie 24/48
		if ($txtTransport == 'Transport Normal 24-72 Heures') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 249.4, 217.2, true);
		}
		//Express 24
		if ($txtTransport == 'Transport Express 24 Heures') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 286, 217.2, true);
		}
		//Départ usine
		if ($txtTransport == 'Départ usine') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, 312.5, 217.2, true);
		}

		//Adresse livraison
		$adr = $d->getTxtexpedition();
		//$adr='Adresse livraison Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.mhss.hidaoui';
		//Max = 116
		//error_log('ADR ='.preg_replace('/[^A-Za-z0-9\-]/', ' ', $adr));
		$adr = preg_replace('/[^A-Za-z0-9\-]/', ' ', $adr);
		$adr = $this->formatTxtLenght($adr, 104);
		//error_log('MAX SIZE ='.strlen($adr));
		$pdf->MultiCell(161, 6.5, $adr, 1, '', 1, 0, 254, 223.5, true);

		//Delai de livraison
		$y = 233.4;
		if ($job != null) {

			$date_expedition = null;

			if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {
				$date_expeditiontmp = $this->addWorkingDays($job->getDelailivraisonfr(), $job->getBatdate()->format('Y-m-d H:i:s'));
				$date_expedition = new \DateTime($date_expeditiontmp);
			}

			if ($date_expedition != null) {

				$dld = $date_expedition->format('d');
				$dlM = $date_expedition->format('m');
				$dlY = $date_expedition->format('Y');



				$pdf->MultiCell(10, 5, $dld, 0, '', 1, 0, 274, $y, true);
				$pdf->MultiCell(10, 5, $dlM, 0, '', 1, 0, 286, $y, true);
				$pdf->MultiCell(10, 5, $dlY, 0, '', 1, 0, 297, $y, true);
			}
		}
		//NB DE JOUR(S)
		$nbJours = $d->getDelai();
		$pdf->MultiCell(10, 5, $nbJours, 1, '', 1, 0, 382, $y, true);

		//RFQS

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis)->orderBy('r.idRfq', 'DESC');
		$rfqs = $qb->getQuery()->getResult();
		if (count($rfqs) > 0) {
			$xPosRfq = 258;
			$yPosRfq = 247;
			foreach ($rfqs as $r) {
				$w = 25.8;
				//Frs

				$name = $r->getIdfksupplier()->getName();

				//$name = str_replace("Imprimerie", "I", $name);
				//$name = str_replace("IMPRIMERIE", "I", $name);

				$name = '(' . $r->getIdfksupplier()->getCode() . ') ' . $this->firstLetterFormat($name);

				//error_log('MAX SIZE ='.strlen($name));
				//$name=$this->formatTxtLenght($name,13);
				$pdf->MultiCell($w, 6.5, $name, 0, '', 1, 0, $xPosRfq, $yPosRfq, true);

				//QTE
				$pdf->MultiCell($w, 6.5, $qte, 0, '', 1, 0, $xPosRfq, $yPosRfq + 7.8, true);
				//Prix achat
				$prixAchat = 0;
				if ($r->getIdfkoffreprix() != null && $r->getIdfkoffreprix()->getPrix()) {
					$prixAchat = $r->getIdfkoffreprix()->getPrix();
				}

				if ($prixAchat > 0) {
					$pdf->MultiCell($w, 6.5, number_format($prixAchat, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 15.6, true);
				}
				//Compo
				$pdf->MultiCell($w, 6.5, '', 0, '', 1, 0, $xPosRfq, $yPosRfq + 23.5, true);
				//Prix vente
				if ($prixV > 0) {
					$pdf->MultiCell($w, 6.5, number_format($prixV, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 31.4, true);
					//Prix vente finale
					$pdf->MultiCell($w, 6.5, number_format($prixV, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 39, true);
				}

				$xPosRfq = $xPosRfq + 26.5;
			}
		}




		$pdf_name = 'POCHETTE_DEVIS_' . $d->getQuotenumber() . '.pdf';

		$outFile = $path . '/' . $pdf_name;
		$outFile = $pdf_name;

		$r = $pdf->Output($outFile, 'D');
		//$r=$pdf->Output ( $outFile, 'I' );

		if ($r) {
			$success = true;
		}
		return $success;
	}

	public function createPdfPochetteDevis($idDevis)
	{
		$success = false;

		if ($idDevis < 1) {
			return false;
		}

		$dNow = new \DateTime();

		$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);

		$config = $this->getController()->getServiceLocator()->get('config');
		$path = $config['module_config']['path_tmp_pochettes_devis'] . '/';

		// Debug::dump($path);

		// create new PDF document
		$pdf = new TcPdfTools(PDF_PAGE_ORIENTATION, PDF_UNIT, 'A4', true, 'UTF-8', false);

		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('HAVET DIGITAL');
		$pdf->SetTitle('POCHETTE DEVIS ' . $d->getQuotenumber());
		$pdf->SetSubject('POCHETTE DEVIS ' . $d->getQuotenumber());
		$pdf->SetKeywords('POCHETTE DEVIS ' . $d->getQuotenumber());



		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		$pdf->SetMargins(0, 0, 0);
		// remove default header/footer
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(0);


		// set auto page breaks
		$pdf->SetAutoPageBreak(false, 0);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
			require_once(dirname(__FILE__) . '/lang/eng.php');
			$pdf->setLanguageArray($l);
		}

		// ---------------------------------------------------------

		//$pdf->SetDisplayMode('fullpage', 'SinglePage', 'UseNone');

		// set font
		$fontname = 'markpro';
		$pdf->SetFont($fontname, '', 8);

		// add a page
		$a4_width = 210;
		$a4_height = 297;

		// Ajout d'une nouvelle page A4
		$pdf->AddPage('P', array($a4_width, $a4_height));
		//$pdf->AddPage ();

		$px = $pdf->getPageWidth();
		$ph = $pdf->getPageHeight();

		// set bacground image
		$img_file = $path . 'havet-A4-page-1.jpg';
		$pdf->Image($img_file, '', '', $px, $ph, '', '', '', false, 300, 'C', false, false, 0);

		$numeroDevis = $d->getQuotenumber();
		$titreDevis = $d->getQuotetitle();

		$qte = $d->getQuantity();
		if ($d->getQuantityselect() > 0) {
			$qte = $d->getQuantityselect();
		} elseif ($d->getQuantityselect() == 'AUTRE') {
			$qte = $d->getQuantity();
		}

		$currency = $this->getCurrencyById($d->getCurrencyId());
		$prixV = $d->getPrixpropose();


		$numCmd = '';
		$idJob = 0;
		$job = null;
		$dateCommande = '';
		// Récupérer le num de la commande
		if ($d->getQuotestatus() == 'Accepté') {
			$tab_job = $this->getInfosJobByIdQuote($d->getId());
			if (count($tab_job) > 0) {
				$numCmd = $tab_job['jobnumber'];
				$idJob = $tab_job['idjob'];
				$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
				//$job=new Job();
				if ($job->getDate() != null) {
					$dateCommande = $job->getDate()->format('d/m/Y h:i:s');
				}
			}
		}

		$nameSupplier = '';
		$supplier = null;
		$infosFournisseur = array();
		if ($d->getIdfksupplier() != null) {
			$supplier = $d->getIdfksupplier();
			$infosFournisseur = $this->getInfosSupplierProfil($supplier->getId());

			if (count($infosFournisseur) > 0) {
				$nameSupplier = $infosFournisseur['nameFrs'] . ' (' . $infosFournisseur['codeFrs'] . ')';
			}
		}

		$companyName = $config['site_config']['name'];
		$companyTel = $config['site_config']['tel'];
		$companyDirection = $config['site_config']['gerant'];

		$commercialName = ($d->getCommercialname()) ? $d->getCommercialname() : $companyDirection;

		$txtDateYear = $dNow->format('Y');
		$txtDateMonth = $dNow->format('m');
		$txtDateDay = $dNow->format('d');

		$txtDateHours = $dNow->format('H:i:s');



		$nameCustomer = $codeCustomer = '';
		if ($d->getIdfkclient()) {
			$nameCustomer = $this->getNameCustomer($d->getIdfkclient());
			$codeCustomer = $this->getCodeCustomer($d->getIdfkclient());
		}



		// Infos contact
		$nameContact = $emailContact = $phoneContact = $faxContact = $mobileContact = '';
		if ($d->getIdfkcontact()) {
			$contact = $this->getContact($d->getIdfkcontact());
			$nameContact = ($contact) ? $contact['firstname'] . ' ' . $contact['lastname']  : '';
			$emailContact = ($contact) ? $contact['emailcontact'] : '';
			$phoneContact = ($contact) ? $contact['phone'] : '';
			$faxContact = ($contact) ? $contact['fax'] : '';
			$mobileContact = ($contact) ? $contact['mobile'] : '';
		}

		$codeProduit = '';
		if ($d->getIdfkfamilyproduct() > 0) {
			$p = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $d->getIdfkfamilyproduct());
			//$p=new RfqFamily();
			$codeProduit = $p->getCodefamily();
		}


		// $px=$pdf->getPageWidth();
		// $ph=$pdf->getPageHeight();

		// // set bacground image
		// $img_file = $path.'havet-A4-page-1.jpg';
		// $pdf->Image($img_file, '', '', $px, $ph, '', '', '', false, 300, 'C', false, false, 0);


		$pdf->MultiCell(5, 5, 'X', 0, '', 1, 0, (331.5 - 213), 8.5, true);
		if ($numCmd != '') {
			$pdf->MultiCell(5, 5, 'X', 0, '', 1, 0, (351.5 - 213), 8.5, true);
		}

		//DEVIS
		//$d=new HdQuote();
		$dateDevis = $d->getDatecreationquote()->format('d/m/Y h:i:s');
		$pdf->MultiCell(40, 3, $numeroDevis, 0, '', 1, 0, (223 - 213), 30.5, true);
		$pdf->MultiCell(40, 3, $dateDevis, 0, '', 1, 0, (223 - 213), 35, true);

		$pdf->MultiCell(41, 8, $commercialName, 0, '', 1, 0, (271 - 213), 31, true);


		$yDate = 29.8;
		$pdf->MultiCell(10, 5, $txtDateDay, 0, '', 1, 0, (351 - 213), $yDate, true);
		$pdf->MultiCell(10, 5, $txtDateMonth, 0, '', 1, 0, (358 - 213), $yDate, true);
		$pdf->MultiCell(10, 5, $txtDateYear, 0, '', 1, 0, (367 - 213), $yDate, true);
		$pdf->MultiCell(15, 5, $txtDateHours, 0, '', 1, 0, (398 - 213), $yDate, true);


		//Numero commande
		$pdf->MultiCell(40, 3, $numCmd, 0, '', 1, 0, (223 - 213), 46.5, true);
		//$dateCommande
		$pdf->MultiCell(40, 3, $dateCommande, 0, '', 1, 0, (223 - 213), 50.5, true);

		//Qte 
		//$pdf->MultiCell(20, 4, $qte.' EX', 0, '', 1, 0, 333, 50.1, true);
		//Prix vente
		//$pdf->MultiCell(20, 4, number_format($prixV,2).' €', 0, '', 1, 0, 372, 50.1, true);

		$pdf->MultiCell(90, 5, $nameCustomer, 0, '', 1, 0, (242 - 213), 62, true);
		$pdf->MultiCell(52, 5, $codeCustomer, 0, '', 1, 0, (362 - 213), 60, true);

		$pdf->MultiCell(85, 5, $nameContact, 0, '', 1, 0, (248 - 213), 70, true);
		$pdf->MultiCell(52, 5, $phoneContact, 0, '', 1, 0, (362 - 213), 66.5, true);

		//$faxContact=$phoneContact;
		//$mobileContact=$phoneContact;

		$pdf->MultiCell(52, 5, $faxContact, 0, '', 1, 0, (362 - 213), 72.6, true);
		$pdf->MultiCell(90, 5, $emailContact, 0, '', 1, 0, (243 - 213), 78, true);
		$pdf->MultiCell(52, 5, $mobileContact, 0, '', 1, 0, (362 - 213), 78.5, true);

		// print a block of text using Write()
		//$pdf->Write(70, $numeroDevis, '', 0, 'C', true, 0, false, false, 0);

		$pdf->MultiCell(129.5, 17, $titreDevis, 0, '', 1, 0, (223 - 213), 95, true);





		//Code produit $codeProduit
		$pdf->MultiCell(32, 5, $codeProduit, 0, '', 1, 0, (382 - 213), 88.2, true);

		//Prepresse

		$codePrepress = $d->getTxtoptionpao();

		//$codePrepress='FC';
		//Réimpression sans changement
		if ($codePrepress == 'FR') {
			$xPos = 249.8;
			$yPos = 116;
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, ($xPos - 213), $yPos, true);
		}
		//Réimpression avec modification
		if ($codePrepress == 'RM') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (302 - 213), 116, true);
		}
		//Fourni en PDF
		if ($codePrepress == 'FPF') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (249.7 - 213), 123.5, true);
		}
		//Fichier a composer
		if ($codePrepress == 'FC') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (302 - 213), 123.5, true);
		}

		//Les emements du devis
		$tabFormatFerme = $tabFormatOuvert = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idDevis);
		$elements = $qb->getQuery()->getResult();
		if (count($elements) > 0) {

			$xPosElement = 223;
			$yPosElement = 136.5;
			foreach ($elements as $k => $e) {



				// Faconnage
				$txtFaconnage = $e->getTxtfaconnage();
				if ($e->getTxtfaconnageselect() != 'AUTRE' && $e->getTxtfaconnageselect() != null) {

					$stf = $e->getTxtfaconnageselect();

					if (substr($stf, -1) == ';') {
						$txtFaconnage = substr_replace($stf, "", -1);
					} else {
						$txtFaconnage = $stf;
					}

					//$txtFaconnage = $e->getTxtfaconnageselect ();
				}
				$pFaconnage = '';
				if ($txtFaconnage != '') {
					$pFaconnage = '<li>Assemblage et façonnage : ' . $txtFaconnage . '</li>';
				}
				// Finition
				$txtFinEl = $e->getTxtfinition();
				if ($e->getTxtfinitionselect() != 'AUTRE' && $e->getTxtfinitionselect() != null) {

					$stfin = $e->getTxtfinitionselect();

					if (substr($stfin, -1) == ';') {
						$txtFinEl = substr_replace($stfin, "", -1);
					} else {
						$txtFinEl = $stfin;
					}
				}
				$pFinition = '';
				if ($txtFinEl != '') {
					$pFinition = '<li>Finition : ' . $txtFinEl . '</li>';
				}
				$ulOprionFinFaconnage = $pFaconnage . $pFinition;

				// error_log(print_r($ulOprionFinFaconnage,true));

				// txtFormatSelect
				$formatFerme = ' FF : ' . $e->getTxtformat();
				if ($e->getTxtFormatSelect() != 'AUTRE' && $e->getTxtFormatSelect() != null) {
					$formatFerme = ' FF : ' . $e->getTxtFormatSelect();
				}

				$tabFormatFerme[] = $formatFerme;

				// Impression txtprintselect
				$print = $e->getTxtprint();
				if ($e->getTxtprintselect() != 'AUTRE' && $e->getTxtprintselect() != null) {

					$stprint = $e->getTxtprintselect();

					if (substr($stprint, -1) == ';') {
						$print = substr_replace($stprint, "", -1);
					} else {
						$print = $stprint;
					}

					//$print = $e->getTxtprintselect ();
				}
				// Description element nb page ...
				$elementdescription = $e->getTxtelementdescription();
				if ($e->getTxtelementdescriptionselect() != 'AUTRE' && $e->getTxtelementdescriptionselect() != null) {
					$elementdescription = $e->getTxtelementdescriptionselect();
				}

				if ($elementdescription != '') {
					$elementdescription = '<li>' . $elementdescription . '</li>';
				}
				// Format ouvert
				// $e=new HdElementsQuote();
				$formatOuvert = '';
				if ($e->getTxtelementformatouvertselect() != 'AUTRE' && $e->getTxtelementformatouvertselect() != null) {
					$formatOuvert = ' FO : ' . $e->getTxtelementformatouvertselect();
				} else if ($e->getTxtelementformatouvert() != null) {
					$formatOuvert = ' FO : ' . $e->getTxtelementformatouvert();
				}

				$tabFormatOuvert[] = $formatOuvert;


				$paper = '';
				if ($e->getTxtsupport() == "AUTRE") {
					$paper = $e->getTxtautresupport();
				} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
					$paper = $this->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
				}


				$infosTxtElement = $e->getElementtitle() . ' / ' . $formatFerme . $formatOuvert . ' / ' . $paper . ' / ' . $print . ' ' . $txtFaconnage . ' ' . $txtFinEl;
				$pdf->MultiCell(192, 8, $infosTxtElement, 0, '', 1, 0, ($xPosElement - 213), $yPosElement, true);

				$yPosElement = $yPosElement + 8;
			}
		}

		//Affichage des formats 

		$tabFormatFerme = array_unique($tabFormatFerme);
		$tabFormatOuvert = array_unique($tabFormatOuvert);


		$xFF = 356;
		$yFF = 100;
		if (count($tabFormatFerme) > 0) {
			foreach ($tabFormatFerme as $ff) {
				$pdf->MultiCell(80, 30, $ff, 0, '', 1, 0, ($xFF - 213), $yFF, true);
				$yFF = $yFF + 3;
			}
		}

		$xFO = 356;
		$yFO = 115;
		if (count($tabFormatOuvert) > 0) {
			foreach ($tabFormatOuvert as $fo) {
				$pdf->MultiCell(80, 30, $fo, 0, '', 1, 0, ($xFO - 213), $yFO, true);
				$yFO + 5;
			}
		}
		//Faconnage finition assemblage 


		$txtAssemblage = $d->getTxtassemblage();
		if ($d->getTxtassemblageselect() != 'AUTRE' && $d->getTxtassemblageselect() != null) {
			$txtAssemblage = $d->getTxtassemblageselect();
		}

		$txtFinitionGeneral = $d->getTxtfaconnagefingenral();
		if ($d->getTxtfinitiongenralselect() != 'AUTRE' && $d->getTxtfinitiongenralselect() != null) {
			$txtFinitionGeneral = $d->getTxtfinitiongenralselect();
		}

		// $d=new HdQuote();
		$txtEmballageV2 = '';
		if ($d->getTypeemballage() != null) {
			$TAB_TXT_PACKING = $this->formatagePackingsQuoteForPdf($d->getId(), $d->getTypeemballage());
			if ($d->getTypeemballage() == 1) {
				$txtEmballageV2 = ' : au mieux : ';
			}
			if (count($TAB_TXT_PACKING) > 0) {
				$nbTotal = count($TAB_TXT_PACKING);
				$txtEmballageV2 = ' : ';
				foreach ($TAB_TXT_PACKING as $k => $txt) {
					$virgule = ($k == $nbTotal - 1) ? '' : ', ';
					$txtEmballageV2 .= $txt . $virgule;
				}
			}
		}
		$autreEmballage = ($d->getTxtemballage()) ? ' ' . $d->getTxtemballage() : '';
		$txtEmballage = $txtEmballageV2;
		if (isset($autreEmballage) && !empty($autreEmballage)) {
			$txtEmballage = $txtEmballageV2 . $autreEmballage;
		}

		$txtTransport = '';
		if ($d->getTxttransportselect() != null) {
			$txtTransport = $d->getTxttransportselect();
		}
		//$txtExpedition = $txtTransport . $d->getTxtexpedition ();

		$txtAdresseFacturation = $d->getAdressfacturationone() . ' ' . $d->getAdressfacturationtwo() . ' ' . $d->getZipcodefacturation() . ' ' . $d->getCityfacturation();
		$txtPrecision = $d->getTxtprecisionfacturation();
		$txtRemGeneral = $d->getTxtremgeneral();


		$txtFacFinAss = $txtRemGeneral . ' ' . $txtFinitionGeneral . ' ' . $txtAssemblage . ' ' . $txtPrecision;
		//$txtFacFinAss="Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.sed do eiusmod tempor incididunt mouhssin.hidaoui test.";
		//Max size fintxt = 411
		//error_log('MAX SIZE txt fin ='.strlen($txtFacFinAss));

		$txtFacFinAss = $this->formatTxtLenght($txtFacFinAss, 411);

		$pdf->MultiCell(192, 12, $txtFacFinAss, 0, '', 1, 0, (223 - 213), 194, true);
		//Emballage
		$pdf->MultiCell(172, 5, $txtEmballage, 0, '', 1, 0, (243 - 213), 210, true);

		//Livraison

		//$txtTransport = 'Départ usine';

		//Messagerie 24/48
		if ($txtTransport == 'Transport Normal 24-72 Heures') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (249.4 - 213), 217.2, true);
		}
		//Express 24
		if ($txtTransport == 'Transport Express 24 Heures') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (286 - 213), 217.2, true);
		}
		//Départ usine
		if ($txtTransport == 'Départ usine') {
			$pdf->MultiCell(10, 5, 'X', 0, '', 1, 0, (312.5 - 213), 217.2, true);
		}

		//Adresse livraison
		$adr = $d->getTxtexpedition();
		//$adr='Adresse livraison Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut.mhss.hidaoui';
		//Max = 116
		//error_log('ADR ='.preg_replace('/[^A-Za-z0-9\-]/', ' ', $adr));
		$adr = preg_replace('/[^A-Za-z0-9\-]/', ' ', $adr);
		$adr = $this->formatTxtLenght($adr, 104);
		//error_log('MAX SIZE ='.strlen($adr));
		$pdf->MultiCell(161, 6.5, $adr, 1, '', 1, 0, (254 - 213), 223.5, true);

		//Delai de livraison
		$y = 233.4;
		if ($job != null) {

			$date_expedition = null;

			if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {
				$date_expeditiontmp = $this->addWorkingDays($job->getDelailivraisonfr(), $job->getBatdate()->format('Y-m-d H:i:s'));
				$date_expedition = new \DateTime($date_expeditiontmp);
			}

			if ($date_expedition != null) {

				$dld = $date_expedition->format('d');
				$dlM = $date_expedition->format('m');
				$dlY = $date_expedition->format('Y');



				$pdf->MultiCell(10, 5, $dld, 0, '', 1, 0, (274 - 213), $y, true);
				$pdf->MultiCell(10, 5, $dlM, 0, '', 1, 0, (286 - 213), $y, true);
				$pdf->MultiCell(10, 5, $dlY, 0, '', 1, 0, (297 - 213), $y, true);
			}
		}
		//NB DE JOUR(S)
		$nbJours = $d->getDelai();
		$pdf->MultiCell(10, 5, $nbJours, 1, '', 1, 0, (382 - 213), $y, true);

		//RFQS

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.ifkquote = :ifkquote')->setParameter('ifkquote', $idDevis)->orderBy('r.idRfq', 'DESC');
		$rfqs = $qb->getQuery()->getResult();
		if (count($rfqs) > 0) {
			$xPosRfq = 258 - 213;
			$yPosRfq = 247;
			foreach ($rfqs as $r) {
				$w = 25.8;
				//Frs

				$name = $r->getIdfksupplier()->getName();

				//$name = str_replace("Imprimerie", "I", $name);
				//$name = str_replace("IMPRIMERIE", "I", $name);

				$name = '(' . $r->getIdfksupplier()->getCode() . ') ' . $this->firstLetterFormat($name);

				//error_log('MAX SIZE ='.strlen($name));
				//$name=$this->formatTxtLenght($name,13);
				$pdf->MultiCell($w, 6.5, $name, 0, '', 1, 0, $xPosRfq, $yPosRfq, true);

				//QTE
				$pdf->MultiCell($w, 6.5, $qte, 0, '', 1, 0, $xPosRfq, $yPosRfq + 7.8, true);
				//Prix achat
				$prixAchat = 0;
				if ($r->getIdfkoffreprix() != null && $r->getIdfkoffreprix()->getPrix()) {
					$prixAchat = $r->getIdfkoffreprix()->getPrix();
				}

				if ($prixAchat > 0) {
					$pdf->MultiCell($w, 6.5, number_format($prixAchat, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 15.6, true);
				}
				//Compo
				$pdf->MultiCell($w, 6.5, '', 0, '', 1, 0, $xPosRfq, $yPosRfq + 23.5, true);
				//Prix vente
				if ($prixV > 0) {
					$pdf->MultiCell($w, 6.5, number_format($prixV, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 31.4, true);
					//Prix vente finale
					$pdf->MultiCell($w, 6.5, number_format($prixV, 2) . ' ' . $currency, 0, '', 1, 0, $xPosRfq, $yPosRfq + 39, true);
				}

				$xPosRfq = $xPosRfq + 26.5;
			}
		}

		$a4_width = 210;
		$a4_height = 297;

		// Ajout d'une nouvelle page A4
		$pdf->AddPage('P', array($a4_width, $a4_height));

		// set bacground image
		$img_file = $path . 'havet-A4-page-2.jpg';
		$pdf->Image($img_file, '', '', $px, $ph, '', '', '', false, 300, 'C', false, false, 0);

		//Ajout description
		$descDevis = $d->getTxtdescription();

		$pdf->MultiCell(190, 6, 'Description :', 0, '', 1, 0, 6, 7, true);
		$pdf->writeHTMLCell(190, 270, 6, 14, $descDevis, 'LRTB', 1, 0, true, 'L', true);



		$pdf_name = 'POCHETTE_DEVIS_' . $d->getQuotenumber() . '.pdf';

		$outFile = $path . '/' . $pdf_name;
		$outFile = $pdf_name;

		$r = $pdf->Output($outFile, 'D');
		//$r=$pdf->Output ( $outFile, 'I' );

		if ($r) {
			$success = true;
		}
		return $success;
	}
	
	public function formatTxtLenght($str, $max)
	{

		if (strlen($str) <= $max) {
			return $str;
		} else {
			return mb_substr($str, 0, ($max - 4), "utf-8") . ' ...';
		}
	}
	
	public function firstLetterFormat($str)
	{
		$nstr = '';
		if ($str != '') {
			$tab = explode(' ', $str);
			if (count($tab) > 0) {
				foreach ($tab as $t) {
					$nstr .= mb_substr($t, 0, 1, "utf-8");
				}
			}
		}

		if ($nstr != '') {
			$str = $nstr;
		}

		return $str;
	}

	public function getDateExpeditionCommande($idJob)
	{
		$date_expedition = null;
		if ($idJob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
			if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {
				//error_log('JOB ID = '.$idJob.' ===> Exp : '.$job->getBatdate ()->format ( 'Y-m-d H:i:s' ).' xj = '.$job->getDelailivraisonfr ());
				$delaiJours = $job->getDelailivraisonfr();
				if ($delaiJours > 60) {
					$delaiJours = 60;
				}
				$date_expeditiontmp = $this->addWorkingDays($delaiJours, $job->getBatdate()->format('Y-m-d H:i:s'));
				$date_expedition = new \DateTime($date_expeditiontmp);

				//error_log('JOB ID = '.$idJob.' ===> Exp : '.$date_expedition->format ( 'Y-m-d H:i:s' ));
			}
		}

		return $date_expedition;
	}

	public function getDateExpeditionJob($idJob)
	{
		$arrayExpeditionsInfos = null;

		$expeditionPrevueDate = $deliveryDate = null;
		if ($idJob > 0) {
			//new HdCommandeHasAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('r.id', 'r.dateprevue', 'r.daterecu'))->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'r')
				->where('r.idCommande = :idCommande')->setParameter('idCommande', $idJob)
				->orderBy('r.id', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$expeditionPrevueDate = $rs[0]['dateprevue'];
				$deliveryDate = $rs[0]['daterecu'];

				$arrayExpeditionsInfos = array(
					'EXPEDITION_PREVUE_DATE' => $expeditionPrevueDate,
					'DELEVERY_DATE' => $deliveryDate
				);
			}
		}
		return $arrayExpeditionsInfos;
	}
	
	public function manageAppHistory($data)
	{
		$t = new HdAppHistory();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdAppHistory', $data['ID']);
		try {

			(isset($data['DATE'])) ? $t->setCreationdate($data['DATE']) : '';
			(isset($data['APP_NAME'])) ? $t->setAppname($data['APP_NAME']) : '';
			(isset($data['IP_ADRESS'])) ? $t->setIpadress($data['IP_ADRESS']) : '';


			(isset($data['USER_SOCIETY'])) ? $t->setUsersociety($data['USER_SOCIETY']) : '';
			(isset($data['USER_PRENOM'])) ? $t->setFirstnameuser($data['USER_PRENOM']) : '';
			(isset($data['USER_NOM'])) ? $t->setLastnameuser($data['USER_NOM']) : '';
			(isset($data['USER_PHONE'])) ? $t->setPhoneuser($data['USER_PHONE']) : '';

			(isset($data['MAIL_TO'])) ? $t->setMailto($data['MAIL_TO']) : '';
			(isset($data['SUBJECT'])) ? $t->setMailsubject($data['SUBJECT']) : '';
			(isset($data['MAIL_BODY'])) ? $t->setMailbody($data['MAIL_BODY']) : '';

			(isset($data['FORMAT'])) ? $t->setFormat($data['FORMAT']) : '';
			(isset($data['UNITE'])) ? $t->setUnite($data['UNITE']) : '';
			(isset($data['LARGEUR'])) ? $t->setLargeur($data['LARGEUR']) : '';
			(isset($data['LONGUEUR'])) ? $t->setLongeur($data['LONGUEUR']) : '';
			(isset($data['QUANTITE'])) ? $t->setQuantite($data['QUANTITE']) : '';

			(isset($data['GRAMMAGE_INTERIEUR'])) ? $t->setGinterieur($data['GRAMMAGE_INTERIEUR']) : '';
			(isset($data['GRAMMAGE_EXTERIEUR'])) ? $t->setGexterieur($data['GRAMMAGE_EXTERIEUR']) : '';
			(isset($data['COUVERTURE'])) ? $t->setCouverture($data['COUVERTURE']) : '';
			(isset($data['NOMBRE_PAGES'])) ? $t->setNbrpages($data['NOMBRE_PAGES']) : '';

			(isset($data['POIDS_UNITE'])) ? $t->setPoidunite($data['POIDS_UNITE']) : '';
			(isset($data['POIDS_QUANTITE'])) ? $t->setPoidquantite($data['POIDS_QUANTITE']) : '';
			(isset($data['ID_CONTACT'])) ? $t->setIdcontact($data['ID_CONTACT']) : '';
			(isset($data['ID_CLIENT'])) ? $t->setIdclient($data['ID_CLIENT']) : '';

			(isset($data['IS_SATISFACTION'])) ? $t->setIssatisfaction($data['IS_SATISFACTION']) : '';


			(isset($data['SUCCESS_SEND_MAIL'])) ? $t->setIssendmail($data['SUCCESS_SEND_MAIL']) : '';

			(isset($data['ID_TACHE'])) ? $t->setIdtache($data['ID_TACHE']) : '';


			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = null;
		}
		return $tools_id;
	}
	
	public function getInfosBl($idCmdHasAdressLivraison)
	{
		$row = null;
		if ($idCmdHasAdressLivraison > 0) {
			//new HdExpeditionCmdHasAdress();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('r.id', 'r.transporteur', 'r.numBl', 'r.dateExpidition'))->from('Admin\Entity\HdExpeditionCmdHasAdress', 'r')
				->where('r.idCmdHasAdresse = :idCmdHasAdresse')->setParameter('idCmdHasAdresse', $idCmdHasAdressLivraison)
				->orderBy('r.id', 'DESC');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$row = $rs[0];
			}
		}
		return $row;
	}
	
	public function sendMailThnxQuiz($idUser)
	{
		$success = false;
		if ($idUser > 0) {

			$tabUser = $this->getInfosUser($idUser);
			if (count($tabUser) > 0) {
				$config = $this->getController()->getServiceLocator()->get('config');
				// Les emails ADMIN
				$admin1_mail = $config['mail_config']['admin1_mail'];
				$admin2_mail = $config['mail_config']['admin2_mail'];
				// Les emails DEV
				$dev1_mail = $config['mail_config']['dev1_mail'];
				$dev2_mail = $config['mail_config']['dev2_mail'];
				$dev3_mail = $config['mail_config']['dev3_mail'];
				// Les emails fab,pao,support
				$fab_mail = $config['mail_config']['fab_mail'];
				$pao_mail = $config['mail_config']['pao_mail'];
				$support_mail = $config['mail_config']['support_mail'];

				// Infos ste
				$company_name = $config['site_config']['name'];
				$company_adress_l_1 = $config['site_config']['adresse_l_1'];
				$company_adress_l_2 = $config['site_config']['adresse_l_2'];
				$company_tel = $config['site_config']['tel'];
				$company_gerant = $config['site_config']['gerant'];


				$dNow = new \DateTime();
				$newBodyMail = $mail_subject = '';
				$datas_template = $this->getContentTemplateMail('MAIL_REMERCIEMENT_SATISFACTION');
				if (count($datas_template) > 0) {
					$mail_subject = $datas_template["subjectEmail"];
					$templateHtmlMail = $datas_template["contentEmail"];
					$from_mail = ($datas_template["sourceMail"]) ? $datas_template["sourceMail"] : 'ne-pas-repondre@havetdigital.fr';
					$template_name = $datas_template["nameEmail"];

					$name = $tabUser['firstnameuser'] . ' ' . $tabUser['lastnameuser'];
					//$link_qs='http://'.$_SERVER ['HTTP_HOST'].'/satisfaction/'.$idTheme.'/'.$tabUser['tokenbat'];
					$urlSignature = $config['module_config']['domaine'] . '/img/signature.jpg';
					//$urlSignature='https://my.havetdigital.fr/img/signature.jpg';


					$keyword = array(
						"{header_mail_img}",
						"{name}",
						//"{commercial_name}",
						"{company_name}",
						//"{company_adress_l_1}",
						//"{company_adress_l_2}",
						//"{company_tel}",
						"{img_signature}",
					);
					$commercial_name = $company_gerant;
					$keyreplace = array(
						$datas_template["urlImage"],
						$name,
						//$commercial_name,
						$company_name,
						//$company_adress_l_1,
						//$company_adress_l_2,
						//$company_tel,
						$urlSignature
					);
					$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
				}

				if (isset($newBodyMail) && !empty($newBodyMail)) {

					$data = array(
						'body_mail' => $newBodyMail,
						'title_mail' => $mail_subject
					);

					$tabResult['INFOS_MAIL'] = $data;

					$template = 'template_mail';

					$mail_to_array = array(
						$tabUser['emailuser'],
						//$dev1_mail
					);

					$mail_bcc_array = array(
						$dev1_mail,
						//$dev2_mail
					);
					$success = $this->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
				}
			}
		}
		return $success;
	}

	public function getCustomersHasJobs($date_first, $date_last)
	{
		$idsUsers = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('j.idjob', 'j.customerid', 'j.contactsid', 'u.iduser'))->from('Admin\Entity\Job', 'j')
			//->leftJoin ( 'Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, array('u.idcustomer = j.customerid','u.idcontactuser = j.contactsid') )
			->join('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'u.idcustomer = j.customerid AND u.idcontactuser = j.contactsid')
			->where('j.isactiveCmd = 1')
			->andWhere('j.idfacture IS NOT NULL')
			->andWhere('j.jobstatusid NOT IN (:ids)')->setParameter('ids', array(7))
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->groupBy('j.customerid');
		$rs = $qb->getQuery()->getResult();

		if (count($rs) > 0) {
			//error_log('NOMBRE TOTAL == '.count ( $rs ));
			foreach ($rs as $j) {
				//var_dump($j);
				$idsUsers[] = $j['iduser'];
				//error_log($j['idjob'].'===>'.$j['iduser']);
			}
		}
		//var_dump($idsUsers);
		return $idsUsers;
	}

	/**
	 * 
	 * @param unknown $type
	 * @param unknown $sujet = 'Client non satisfait'
	 * @param number $idCustomer
	 * @param number $idContact
	 * $type = $this::TACHE_ANOMALIE;
	 */
	public function createAutoAnomalie($type, $sujet, $desc, $idCustomer = 0, $idContact = 0, $phone = '')
	{

		$dt = new \DateTime();
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);

		$customer = $contact = $commercialCode = $commercial = null;
		$q = null;
		$statut = $this::TACHE_PLANIFIE;

		if ($idCustomer > 0 && $idContact > 0) {
			$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $idCustomer);
			$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $idContact);
			$phone = $contact->getPhone() != null ? $contact->getPhone() : $customer->getPhone();
			$representative = $this->getRepresentative($customer->getRepresentative());
			$commercial = explode(' ', $representative->getRepresentativename())[0];
			$commercialCode = $customer->getRepresentative();
		} else {

			$tabCodeRepresentatives = $this->getRepresentativesForTasks();

			//error_log(print_r($tabCodeRepresentatives,true));

			$lastCodeRep = $this->getLastTaskCodeRepresentative($sujet);
			//$lastCodeRep=92;

			if ($lastCodeRep == 0) {
				$commercialCode = $tabCodeRepresentatives[0];
			} else if ($lastCodeRep > 0) {
				$key = array_search($lastCodeRep, $tabCodeRepresentatives);
				$commercialCode = $this->get_next_value($tabCodeRepresentatives, $key);
			}


			$rep = $this->getRepresentative($commercialCode);
			$commercial = ($rep != null) ? $rep->getRepresentativename() : '';
		}

		$data = [
			'ID' => 0,
			'Statut' => $statut,
			'Type' => $type,
			'Source' => $this::TACHE_AUTO,
			'Action' => $this::TACHE_TACHE,
			'Sujet' => $sujet,
			'Date' => $dateDebut,
			'DateCreation' => $dt,
			'Client' => $customer,
			'Contact' => $contact,
			'Phone' => $phone,
			'Descriptif' => $desc,
			'CommercialCode' => $commercialCode,
			'CommercialName' => $commercial,
			'Devis' => $q,
		];
		//error_log(print_r($data,true));
		$idTache = $this->manageTask($data);

		return $idTache;
	}
	
	function get_next_value($array, $key)
	{
		$currentKey = key($array);
		//$lastElement = end($array);
		while ($currentKey !== null && $currentKey != $key) {
			next($array);
			$currentKey = key($array);
		}

		$v = next($array);

		if ($currentKey == (count($array) - 1)) {
			$v = $array[0];
		}

		error_log('NEXT VALEUR = ' . $v . ' CURRENT : ' . $currentKey);
		return $v;
	}
	
	public function getLastTaskCodeRepresentative($sujet)
	{
		$code = 0;
		//new HdTache();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('r.commercialCode'))->from('Admin\Entity\HdTache', 'r')
			->where('r.sujet = :sujet')->setParameter('sujet', $sujet)->orderBy('r.id', 'DESC');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$code = $rs[0]['commercialCode'];
		}
		return  $code;
	}
	
	public function getRepresentativesForTasks()
	{
		$tab = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('r.representativename', 'r.representativecode'))->from('Admin\Entity\Representative', 'r')
			->where('r.representativeactive = 1')
			->andWhere('r.representativecode <> 83') //Ran
			->andWhere('r.isexpert = 0')
			->andWhere('r.repcomm <> 1')->orderBy('r.representativecode', 'ASC');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $r) {
				$tab[] = $r['representativecode'];
			}
		}
		return  $tab;
	}
	
	public function getClassStatusTasks($status)
	{
		$class = 'danger';
		if ($status == $this::TACHE_PLANIFIE)
			$class = 'warning';
		elseif ($status == $this::TACHE_ENCOURS)
			$class = 'primary';
		elseif ($status == $this::TACHE_TERMINE)
			$class = 'success';
		return $class;
	}
	
	public function getDatasForRatingMobileApp()
	{
		$tab = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		//new HdAppHistory();
		$qb->select(array('r.id', 'r.mailto'))->from('Admin\Entity\HdAppHistory', 'r')
			->where('r.issatisfaction < 1')->orderBy('r.id', 'DESC');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $r) {
				$tab[] = array('ID' => $r['id'], 'MAIL' => $r['mailto']);
			}
		}
		return  $tab;
	}
	
	public function getQuoteVarNumber($quoteNumber)
	{
		$v = 0;
		new HdQuote();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('MAX(q.varnumber) as MaxVarnumber'))->from('Admin\Entity\HdQuote', 'q')
			->where('q.quotenumber = :quotenumber')->setParameter('quotenumber', $quoteNumber);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$v = $rs[0]['MaxVarnumber'];
			$v++;
		}
		return  $v;
	}
	
	public function convertTimeToSeconds($str_time)
	{
		$time_seconds = 0;
		if ($str_time != '') {
			$str_time = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time);
			sscanf($str_time, "%d:%d:%d", $hours, $minutes, $seconds);
			$time_seconds = $hours * 3600 + $minutes * 60 + $seconds;
		}
		return $time_seconds;
	}
	
	public function manageProcessingBackground(array $data)
	{
		$p = new HdProcessingBackground();
		if (isset($data['id']) && $data['id'] > 0)
			$p = $this->getEntityManager()->find('Admin\Entity\HdProcessingBackground', $data['id']);
		try {
			(isset($data['Datecreation'])) ? $p->setDatecreation($data['Datecreation']) : '';
			(isset($data['Statusprocess'])) ? $p->setStatusprocess($data['Statusprocess']) : '';
			(isset($data['Tentative'])) ? $p->setTentative($data['Tentative']) : '';
			(isset($data['Newqte'])) ? $p->setNewqte($data['Newqte']) : '';
			(isset($data['Isvariante'])) ? $p->setIsvariante($data['Isvariante']) : '';
			(isset($data['Idparentdevis'])) ? $p->setIdparentdevis($data['Idparentdevis']) : '';
			(isset($data['Idfkuser'])) ? $p->setIdfkuser($data['Idfkuser']) : '';
			(isset($data['Successprocess'])) ? $p->setSuccessprocess($data['Successprocess']) : '';

			$this->getEntityManager()->persist($p);
			$this->getEntityManager()->flush();
			$tools_id = $p->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}
		return $tools_id;
	}
	
	public function checkIfExistVariante($DEVIS_QUOTENUMBER, $qty)
	{
		$existVariant = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('q')->from('Admin\Entity\HdQuote', 'q')
			->where('q.quotenumber = :quotenumber')->setParameter('quotenumber', $DEVIS_QUOTENUMBER)
			->andWhere('q.quantity = :quantity')->setParameter('quantity', $qty);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$existVariant = 1;
		}
		return $existVariant;
	}
	
	public function processQuoteVariantes(array $tabQtesVariantes, array $data_devis, $id_parent_devis)
	{
		if (count($tabQtesVariantes) > 0 && $id_parent_devis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $id_parent_devis);
			$DEVIS_QUOTENUMBER = $q->getQuotenumber();
			foreach ($tabQtesVariantes as $qty) {
				if ($qty > 0 && $DEVIS_QUOTENUMBER > 0) {
					//new HdQuote();
					$existVariant = $this->checkIfExistVariante($DEVIS_QUOTENUMBER, $qty);

					if ($existVariant == 0) {

						$DEVIS_VARNUMBER = $this->getQuoteVarNumber($DEVIS_QUOTENUMBER);


						$data_devis['ID'] = 0;
						$data_devis['DEVIS_DATE_CREATION'] = new \DateTime();
						$data_devis['DEVIS_STATUS'] = $this::DEVIS_ENREGISTRE;
						$data_devis['IS_VARIANTE'] = 1;
						$data_devis['DEVIS_QUOTENUMBER'] = $DEVIS_QUOTENUMBER;
						$data_devis['DEVIS_VARNUMBER'] = $DEVIS_VARNUMBER;

						$data_devis['DEVIS_SELECT_QUANTITIES'] = $qty;
						$data_devis['DEVIS_QUANTITE'] = $qty;
						$data_devis['DEVIS_VAR_QUANTITIES'] = '';

						$tools_id_var_devis = $this->manageQuote($data_devis);

						if ($tools_id_var_devis > 0) {
							$qVar = $this->getEntityManager()->find('Admin\Entity\HdQuote', $tools_id_var_devis);
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $id_parent_devis);
							$elements = $qb->getQuery()->getResult();
							if (count($elements) > 0) {
								foreach ($elements as $e) {
									// $e=new HdElementsQuote();
									$data_element_devis = array(
										"ID" => 0,
										"ELEMENT_TITRE" => $e->getElementtitle(),
										"ELEMENT_FORMAT_SELECT" => $e->getTxtformatselect(),
										"ELEMENT_FORMAT" => $e->getTxtformat(),
										"ELEMENT_IMPRESSION_SELECT" => $e->getTxtprintselect(),
										"ELEMENT_IMPRESSION" => $e->getTxtprint(),
										"ELEMENT_SUPPORT" => $e->getTxtsupport(),
										"ELEMENT_GRAMMAGE" => $e->getTxtgrammage(),
										"ELEMENT_AUTRE_SUPPORT" => $e->getTxtautresupport(),
										"ELEMENT_FACONNAGE_SELECT" => $e->getTxtfaconnageselect(),
										"ELEMENT_FACONNAGE" => $e->getTxtfaconnage(),
										"ELEMENT_FINITION_SELECT" => $e->getTxtfinitionselect(),
										"ELEMENT_FINITION" => $e->getTxtfinition(),
										"ELEMENT_DESC_SELECT" => $e->getTxtelementdescriptionselect(),
										"ELEMENT_DESC" => $e->getTxtelementdescription(),
										"ELEMENT_ID_CONFIGURED_ELEMENT" => $e->getIdconfiguredelement(),
										// Nb pli et format ouvert
										"ELEMENT_NB_PLI" => $e->getTxtelementnbpli(),
										"ELEMENT_FORMAT_OUVERT_SELECT" => $e->getTxtelementformatouvertselect(),
										"ELEMENT_FORMAT_OUVERT" => $e->getTxtelementformatouvert(),
										"QUOTE" => $qVar
									);
									$tools_id_element = $this->manageQuoteElements($data_element_devis);
								}
							}

							// ENREGISTRER UN EVENEMENT
							$quoteNumber = $qVar->getQuotenumber();
							$nameUser = $this->loggedUser()->getFirstnameuser() . ' ' . $this->loggedUser()->getLastnameuser() . ' (' . $this->loggedUser()->getLoginuser() . ')';
							$typeEvent = 'CREATION_DEVIS';
							$contentEvent = 'Devis n° ' . $quoteNumber . ' crée avec succès par ' . $nameUser;

							$data_event = array(
								'ID' => 0,
								'EVENT_TYPE' => $typeEvent,
								'EVENT_DATE' => new \DateTime(),
								'EVENT_CONTENT' => $contentEvent,
								'EVENT_ID_DEVIS' => $tools_id_var_devis,
								'EVENT_ID_USER' => $this->loggedUser()->getIduser()
							);
							$tools_id_event = $this->manageEvents($data_event);
						}
					}
				}
			}
		}
	}
	
	public function manageTeam(array $data)
	{
		$t = new HdTeam();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdTeam', $data['ID']);
		try {
			(isset($data['teamName'])) ? $t->setTeamname($data['teamName']) : '';
			(isset($data['isActiveTeam'])) ? $t->setIsactive($data['isActiveTeam']) : '';
			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}
		return $tools_id;
	}
	
	public function checkIfAssociedToTeam($idRep)
	{
		$r = 0;
		$id = 0;
		if ($idRep > 0) {
			new HdRepresentativeTeam();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.id'
			))->from('Admin\Entity\HdRepresentativeTeam', 'c')
				->where('c.idrepresentative = :idrepresentative')->setParameter('idrepresentative', $idRep);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
				if ($id > 0) {
					$r = 1;
				}
			}
		}
		return $r;
	}
	
	public function manageRepresentativeTeam(array $data)
	{
		$t = new HdRepresentativeTeam();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdRepresentativeTeam', $data['ID']);
		try {
			(isset($data['idrepresentative'])) ? $t->setIdrepresentative($data['idrepresentative']) : '';
			(isset($data['idteam'])) ? $t->setIdteam($data['idteam']) : '';
			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}
		return $tools_id;
	}
	
	public function manageQteVar(array $data)
	{
		$t = new HdQtesVars();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdQtesVars', $data['ID']);
		try {
			(isset($data['qte'])) ? $t->setQte($data['qte']) : '';
			(isset($data['pa'])) ? $t->setPa($data['pa']) : '';
			(isset($data['pv'])) ? $t->setPv($data['pv']) : '';
			(isset($data['pao'])) ? $t->setPao($data['pao']) : '';
			(isset($data['etatacceptclient'])) ? $t->setEtatacceptclient($data['etatacceptclient']) : '';
			(isset($data['iddevis'])) ? $t->setIddevis($data['iddevis']) : '';

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}
		return $tools_id;
	}
	
	public function manageOffresQtesVars(array $data)
	{
		$t = new HdOffresQtesVars();
		if (isset($data['ID']) && $data['ID'] > 0)
			$t = $this->getEntityManager()->find('Admin\Entity\HdOffresQtesVars', $data['ID']);
		try {
			(isset($data['PA'])) ? $t->setPa($data['PA']) : '';
			(isset($data['QTE'])) ? $t->setQte($data['QTE']) : '';
			(isset($data['ID_QTE_VAR'])) ? $t->setIdqtevar($data['ID_QTE_VAR']) : '';
			(isset($data['ID_OFFRE_PRIX'])) ? $t->setIdoffreprix($data['ID_OFFRE_PRIX']) : '';
			(isset($data['ID_DEVIS'])) ? $t->setIddevis($data['ID_DEVIS']) : '';
			(isset($data['ID_FRS'])) ? $t->setIdfrs($data['ID_FRS']) : '';

			$this->getEntityManager()->persist($t);
			$this->getEntityManager()->flush();
			$tools_id = $t->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}
		return $tools_id;
	}
	
	public function getCountQtesVars($idDevis)
	{
		$nb = 0;
		//new HdQtesVars();
		if ($idDevis > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(q.id) as NB'))->from('Admin\Entity\HdQtesVars', 'q')
				->where('q.iddevis = :iddevis')->setParameter('iddevis', $idDevis);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$nb = $rs[0]['NB'];
			}
		}
		return $nb;
	}
	
	public function majEtatAcceptedQteVar($idQteVar, $iddevis)
	{
		$tools_id = 0;
		if ($idQteVar > 0 && $iddevis > 0) {

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q'))->from('Admin\Entity\HdQtesVars', 'q')
				->where('q.iddevis = :iddevis')->setParameter('iddevis', $iddevis);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $qt) {
					//$qt=new HdQtesVars();
					$data_qsv = array(
						"ID" => $qt->getId(),
						"etatacceptclient" => 0,

					);
					$this->manageQteVar($data_qsv);
				}
			}

			$data_qv = array(
				"ID" => $idQteVar,
				"etatacceptclient" => 1,

			);
			$tools_id = $this->manageQteVar($data_qv);
		}
		return $tools_id;
	}
	
	public function getEmailFournisseursByConfigsTemplate($idSupplier, $idTemplateMail)
	{
		$mail_to_array = array();
		if ($idSupplier > 0) {
			/**
			 * RECUPERER LA CONFIGURATION TEMPLATE
			 */
			$TAB_CONFIGS_TEMPLATE = $this->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);
			// Concernant Fournisseur je récupère tous les users fournisseur
			if (count($TAB_CONFIGS_TEMPLATE["CONFIG_FRS"]) > 0) {

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('u')->from('Admin\Entity\User', 'u')
					->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier);
				$query = $qb->getQuery();
				$results = $query->getResult();
				if (count($results) > 0) {
					foreach ($results as $userFrs) {
						if ($userFrs->getIdcontactsupplier() > 0) {
							// je cherche les codes types de contact;
							$code_exist = 0;
							// new Hdcontacthastype();
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $userFrs->getIdcontactsupplier());
							$query = $qb->getQuery();
							$types = $query->getResult();
							if (count($types) > 0) {
								foreach ($types as $t) {
									if ($t->getIdtype() > 0) {
										$tc = $this->getEntityManager()->find('Admin\Entity\HdTypeContact', $t->getIdtype());
										if ($tc != null) {
											if (in_array($tc->getCode(), $TAB_CONFIGS_TEMPLATE["CONFIG_FRS"])) {
												$code_exist++;
											}
										}
									}
								}
							}

							if ($code_exist > 0) {
								$mail_to_array[] = $userFrs->getEmailuser();
							}
						}
					}
				}
			}
		}
		return $mail_to_array;
	}
	
	public function getIdFamilyByCode($code)
	{
		$idFamily = 0;
		if (isset($code) && !empty($code)) {
			//new RfqFamily();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('r.idfamily'))->from('Admin\Entity\RfqFamily', 'r')
				->where('r.codefamily = :codefamily')->setParameter('codefamily', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idFamily = $rs[0]['idfamily'];
			}
		}
		return $idFamily;
	}
	
	public function getUserIpAddr()
	{
		//		error_log('tracking infoo :');
		//		error_log(print_r($_SERVER,true));
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
			//ip from share internet
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			//ip pass from proxy
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		} else {
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}
	
	public function getCurrencyById($id)
	{
		$currency = 0;
		if ($id > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.symbol'))->from('Admin\Entity\HdCurrencies', 'c')
				->where('c.id = :id')->setParameter('id', $id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$currency = $rs[0]['symbol'];
			}
		}
		return $currency;
	}
	
	public function getCurrencyByCode($code)
	{
		$id = 1;
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.id'))->from('Admin\Entity\HdCurrencies', 'c')
				->where('c.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getJobByNumCspAndVersion($number, $v)
	{
		$id = 0;
		if ($number > 0 && $v > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.idjob'))->from('Admin\Entity\Job', 'c')
				->where('c.numcsp = :numcsp')->setParameter('numcsp', $number)
				->andWhere('c.versioncsp = :versioncsp')->setParameter('versioncsp', $v);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idjob'];
			}
		}
		return $id;
	}
	
	public function getJobByIdQuoteAndVersion($idQuote, $v)
	{
		$id = 0;
		if ($idQuote > 0 && $v > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.idjob'))->from('Admin\Entity\Job', 'c')
				->where('c.ifkquote = :ifkquote')->setParameter('ifkquote', $idQuote)
				->andWhere('c.versioncsp = :versioncsp')->setParameter('versioncsp', $v);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['idjob'];
			}
		}
		return $id;
	}
	
	public function manageCurrencies(array $data)
	{
		$c = new HdCurrencies();
		if (isset($data['ID']) && $data['ID'] > 0)
			$c = $this->getEntityManager()->find('Admin\Entity\HdCurrencies', $data['ID']);

		try {

			(isset($data['CODE'])) ? $c->setCode($data['CODE']) : '';
			(isset($data['LABEL'])) ? $c->setLabel($data['LABEL']) : '';
			(isset($data['SYMBOL'])) ? $c->setSymbol($data['SYMBOL']) : '';

			$this->getEntityManager()->persist($c);
			$this->getEntityManager()->flush();
			$tools_id = $c->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function canDeleteCurrency($id)
	{
		$success = false;
		if ($id > 0) {
			$a = 0;
			//Chercher dans la table customer
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.idcustomer'))->from('Admin\Entity\Customer', 'c')
				->where('c.currencyId = :id')->setParameter('id', $id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$a = 1;
			}

			//Chercher dans la table hd_quote
			$b = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('q.id'))->from('Admin\Entity\HdQuote', 'q')
				->where('q.currencyId = :id')->setParameter('id', $id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$b = 1;
			}

			//Chercher dans la table job
			$c = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('j.idjob'))->from('Admin\Entity\Job', 'j')
				->where('j.currencyId = :id')->setParameter('id', $id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$c = 1;
			}

			if ($a == 0 && $b == 0 && $c == 0) {
				$success = true;
			}
		}
		return $success;
	}
	
	public function getSupplierByCode($code)
	{
		$s = 0;
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('s')->from('Admin\Entity\HdSupplier', 's')
				->where('s.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$s = $rs[0];
			}
		}
		return $s;
	}
	
	public function getJobComponentByJobAndName($idjob, $productName)
	{
		$id = 0;
		if ($idjob > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.id'))->from('Admin\Entity\HdElementsJob', 'c')
				->where('c.idfkjob = :idfkjob')->setParameter('idfkjob', $idjob)
				->andWhere('c.elementtitle = :elementtitle')->setParameter('elementtitle', $productName);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getProjectManagerByCode($code)
	{
		$id = 1;
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.id'))->from('Admin\Entity\HdProjectManagers', 'c')
				->where('c.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getCodeProjectManagerById($id)
	{
		$code = 1;
		if ($id > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('c.code'))->from('Admin\Entity\HdProjectManagers', 'c')
				->where('c.id = :id')->setParameter('id', $id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$code = $rs[0]['code'];
			}
		}
		return $code;
	}
	
	public function manageWcProductVariations(array $data)
	{
		$row = new HdWcProductVariations();
		if (isset($data['id']) && $data['id'] > 0)
			$row = $this->getEntityManager()->find('Admin\Entity\HdWcProductVariations', $data['id']);

		try {

			(isset($data['wc_id_product'])) ? $row->setWcIdProduct($data['wc_id_product']) : '';
			(isset($data['wc_name_product'])) ? $row->setWcNameProduct($data['wc_name_product']) : '';
			(isset($data['quantity'])) ? $row->setQuantity($data['quantity']) : '';
			(isset($data['pa'])) ? $row->setPa($data['pa']) : '';
			(isset($data['pae'])) ? $row->setPae($data['pae']) : '';
			(isset($data['currency_id'])) ? $row->setCurrencyId($data['currency_id']) : '';

			$this->getEntityManager()->persist($row);
			$this->getEntityManager()->flush();
			$tools_id = $row->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function getWcProductVariations($idwcproduct, $quantity, $currency_id)
	{
		$id = 0;
		if ($idwcproduct > 0 && $quantity > 0 && $currency_id > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('s.id'))->from('Admin\Entity\HdWcProductVariations', 's')
				->where('s.wcIdProduct = :wcIdProduct')->setParameter('wcIdProduct', $idwcproduct)
				->andWhere('s.quantity = :quantity')->setParameter('quantity', $quantity)
				->andWhere('s.currencyId = :currencyId')->setParameter('currencyId', $currency_id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
			}
		}
		return $id;
	}
	
	public function getPriceByIdProductAndQuantityAndCurrency($idwcproduct, $quantity, $currency_id)
	{
		$pa = $pae = 0;
		//echo '*******idp='.$idwcproduct.'*********qte='.$quantity.'**********currency='.$currency_id;
		if ($idwcproduct > 0 && $quantity > 0 && $currency_id > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('s.pa', 's.pae'))->from('Admin\Entity\HdWcProductVariations', 's')
				->where('s.wcIdProduct = :wcIdProduct')->setParameter('wcIdProduct', $idwcproduct)
				->andWhere('s.quantity = :quantity')->setParameter('quantity', $quantity)
				->andWhere('s.currencyId = :currencyId')->setParameter('currencyId', $currency_id);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$pa = $rs[0]['pa'];
				$pae = $rs[0]['pae'];
			}
		}
		return array('pa' => $pa, 'pae' => $pae);
	}
	
	public function getIdCustomerAndIdContactByCode($code)
	{
		$idCustomer = $idContact = 0;
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('s.idcustomer'))->from('Admin\Entity\Customer', 's')
				->where('s.intraprintcode = :intraprintcode')->setParameter('intraprintcode', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$idCustomer = $rs[0]['idcustomer'];
			}


			if ($idCustomer > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('s.idcontact'))->from('Admin\Entity\Contact', 's')
					->where('s.customerid = :customerid')->setParameter('customerid', $idCustomer);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					$idContact = $rs[0]['idcontact'];
				}
			}
		}
		return array('idCustomer' => $idCustomer, 'idContact' => $idContact);
	}
	
	public function getWcProductSettings($idwcproduct, $type = '', $codeProjectManager = null)
	{
		$row = null;
		if ($idwcproduct > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('s')->from('Admin\Entity\HdWcSettings', 's')
				->where('s.wcIdProduct = :wcIdProduct')->setParameter('wcIdProduct', $idwcproduct);
			if (isset($type) && !empty($type)) {
				$qb->andWhere('s.type = :type')->setParameter('type', $type);
			}
			if ($codeProjectManager != null) {
				$qb->andWhere('s.codeProjectManager = :codeProjectManager')->setParameter('codeProjectManager', $codeProjectManager);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$row = $rs[0];
			}
		}
		return $row;
	}
	
	public function isSousTraitance($idProduct, $codeFrs, $codeProjectManager)
	{
		$sst = false;
		if ($idProduct > 0 && $codeFrs && $codeProjectManager) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('s.id'))->from('Admin\Entity\HdWcSettings', 's')
				->where('s.wcIdProduct = :wcIdProduct')->setParameter('wcIdProduct', $idProduct)
				->andWhere('s.codeFrs = :codeFrs')->setParameter('codeFrs', $codeFrs)
				->andWhere('s.codeProjectManager = :codeProjectManager')->setParameter('codeProjectManager', $codeProjectManager)
				->andWhere('s.type = :type')->setParameter('type', 'SST');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$id = $rs[0]['id'];
				if ($id > 0) {
					$sst = true;
				}
			}
		}
		return $sst;
	}
	
	public function manageWcSettings(array $data)
	{
		$row = new HdWcSettings();
		if (isset($data['id']) && $data['id'] > 0)
			$row = $this->getEntityManager()->find('Admin\Entity\HdWcSettings', $data['id']);
		try {
			(isset($data['type'])) ? $row->setType($data['type']) : '';
			(isset($data['wc_id_product'])) ? $row->setWcIdProduct($data['wc_id_product']) : '';
			(isset($data['wc_name_product'])) ? $row->setWcNameProduct($data['wc_name_product']) : '';
			(isset($data['code_frs'])) ? $row->setCodeFrs($data['code_frs']) : '';
			(isset($data['code_client'])) ? $row->setCodeClient($data['code_client']) : '';
			(isset($data['code_frs_sous_traitant'])) ? $row->setCodeFrsSousTraitant($data['code_frs_sous_traitant']) : '';
			(isset($data['code_project_manager'])) ? $row->setCodeProjectManager($data['code_project_manager']) : '';
			(isset($data['currency_id'])) ? $row->setCurrencyId($data['currency_id']) : '';
			$this->getEntityManager()->persist($row);
			$this->getEntityManager()->flush();
			$tools_id = $row->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function getProjectManager($code)
	{
		$row = 0;
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('s')->from('Admin\Entity\HdProjectManagers', 's')
				->where('s.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$row = $rs[0];
			}
		}
		return $row;
	}
	
	public function getNameCustomerByCode($code)
	{
		$name = '';
		if ($code) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('s.namecustomer'))->from('Admin\Entity\Customer', 's')
				->where('s.intraprintcode = :intraprintcode')->setParameter('intraprintcode', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$name = $rs[0]['namecustomer'];
			}
		}
		return $name;
	}
	
	public function manageProjectManager(array $data)
	{
		$row = new HdProjectManagers();
		if (isset($data['id']) && $data['id'] > 0)
			$row = $this->getEntityManager()->find('Admin\Entity\HdProjectManagers', $data['id']);
		try {
			(isset($data['code'])) ? $row->setCode($data['code']) : '';
			(isset($data['name'])) ? $row->setName($data['name']) : '';
			(isset($data['manager_name'])) ? $row->setManagerName($data['manager_name']) : '';
			(isset($data['phone_number'])) ? $row->setPhoneNumber($data['phone_number']) : '';
			(isset($data['adress_one'])) ? $row->setAdressOne($data['adress_one']) : '';
			(isset($data['adress_two'])) ? $row->setAdressTwo($data['adress_two']) : '';
			(isset($data['country'])) ? $row->setCountry($data['country']) : '';
			(isset($data['pdf_header'])) ? $row->setPdfHeader($data['pdf_header']) : '';

			$this->getEntityManager()->persist($row);
			$this->getEntityManager()->flush();
			$tools_id = $row->getId();
		} catch (Exception $e) {
			$tools_id = 0;
		}

		return $tools_id;
	}
	
	public function createJobFromQuoteForSst($idDevis)
	{
		//$logFile = 'public/log/controller_create_job_devis.log';
		//ini_set('error_log', $logFile);
		$success = false;
		if ($idDevis > 0) {
			$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($q != null) {
				//settings
				$codeProjectManager = $this->getCodeProjectManagerById($q->getProjectManagerId());
				$setting = $this->getWcProductSettings($q->getIdproductquote(), 'SST', $codeProjectManager);
				if ($setting != null) {
					$codeSupplier = $setting->getCodeFrs();
					$codeClient = $setting->getCodeClient();
					$codeProjectManager = $setting->getCodeProjectManager();
					$codeSupplierSST = $setting->getCodeFrsSousTraitant();
				}
				//Cas n° 1
				//calcule caMyhd
				//$pv=$pa=$ca=$pao=0;

				$pv = $q->getPrixpropose();
				$pa = $q->getPrixfournisseur();
				$pao = $q->getPrixpao();

				// 2 Calculer le prix commission
				$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
				$ca = 0;
				if ($idSupplier > 0) {
					$conf = $this->getConfigsCommissionSupplier($idSupplier);
					if ($conf != null) {
						$data = array(
							'PV' => $pv,
							'PA' => $pa,
							'PAO' => $pao,
							'TxPVtot' => $conf['TxPVtot'],
							'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
							'TxPA' => $conf['TxPA'],
							'TxMgtot' => $conf['TxMgtot'],
							'TxMghorsPAO' => $conf['TxMghorsPAO'],
							'Fixe' => $conf['Fixe']
						);
						$ca = $this->CALCULATE_PRIX_COMMISSION($data);
					}
				}

				$idjob = $this->getJobByIdQuoteAndVersion($idDevis, 1);
				$codeProduit = '';
				if ($q->getIdfkfamilyproduct() > 0) {
					$p = new RfqFamily();
					$p = $this->getProduitRfqFamily($q->getIdfkfamilyproduct());
					$codeProduit = $p->getCodefamily() . '-' . $p->getNamefamily();
				}
				$delaiLivraisonFournisseur = 0;
				if ($q->getIdrfqretenu() != null && $q->getIdrfqretenu() > 0) {
					$rfq = $this->getEntityManager()->find('Admin\Entity\HdRfq', $q->getIdrfqretenu());
					if ($rfq->getIdfkoffreprix() != null) {
						$delaiLivraisonFournisseur = $rfq->getIdfkoffreprix()->getLivraison();
					}
				}
				$qte = $q->getQuantity();
				if ($q->getQuantityselect() > 0) {
					$qte = $q->getQuantityselect();
				} elseif ($q->getQuantityselect() == 'AUTRE') {
					$qte = $q->getQuantity();
				}
				$data_job = array(
					'JOB_ID' => $idjob,
					'JOB_IS_MYHDCMD' => 1,
					'JOB_NUM_CSP' => '',
					'JOB_VERSION_CSP' => 1,
					'JOBNUMBER' => null,
					'DATE_CREATE' => ($idjob > 0) ? null : new \DateTime(),
					'JOB_TITLE' => $q->getQuotetitle(),
					'JOB_PRODUCT' => $codeProduit,
					'JOB_QUANTITY' => $qte,
					'JOB_CONTACTSID' => $q->getIdfkcontact(),
					'JOB_CUSTOMERID' => $q->getIdfkclient(),
					'JOB_ESTIMATE_PRICE' => $pv,
					'JOB_PRICE' => $pv,
					'JOB_PRICE_FOURNISSEUR' => $pa,
					'JOB_PRICE_PAO' => $pao,
					'JOB_PRICE_COMMISSION' => $ca,
					'JOB_ESTIMATE_NUMBER' => $q->getQuotenumber(),
					'JOB_ESTIMATE_VARNUMBER' => $q->getVarnumber(),
					'JOB_JOBSTATUSID' => ($idjob > 0) ? null : $this->getStatusStateJobByCode('PRE_IN_PROGRESS', 'STATUS'),
					'JOB_STATEID' => ($idjob > 0) ? null : $this->getStatusStateJobByCode('BAT_AEL', 'STATE'), // BAT en cours de traitement
					'JOB_IDFKSUPPLIER' => $q->getIdfksupplier(),
					'JOB_DELAILIVRAISON_FR' => $delaiLivraisonFournisseur,
					'JOB_IFKQUOTE' => $q,
					'COMMERCIALNAME' => $q->getCommercialname(),
					'COMMERCIALCODE' => $q->getCommercialcode(),
					'totaltaxcsp' => '',
					'CURRENCY_ID' => $q->getCurrencyId(),
					'project_manager_id' => $q->getProjectManagerId(),
				);
				$cmd = $this->manageJob($data_job);
				$jobNumber = '';
				if ($cmd) {
					$jobNumber = $cmd->getJobnumber();
					$this->createJobElements($idDevis, $cmd->getIdjob());
				}
				//Cas n° 2
				$pv = $pa;
				$ca = 0;
				$pao = 0;
				$arr = $this->getIdCustomerAndIdContactByCode($codeClient);
				$idclient = $arr['idCustomer'];
				$idcontact = $arr['idContact'];
				//fournisseur de masque
				$frs2 = $this->getSupplierByCode($codeSupplierSST);
				$idjob2 = $this->getJobByIdQuoteAndVersion($idDevis, 2);
				$data_job['JOB_ID'] = $idjob2;
				$data_job['JOBNUMBER'] = $jobNumber;
				$data_job['JOB_VERSION_CSP'] = 2;
				$data_job['JOB_ESTIMATE_PRICE'] = $pv;
				$data_job['JOB_PRICE'] = $pv;
				$data_job['JOB_PRICE_FOURNISSEUR'] = $pa;
				$data_job['JOB_PRICE_PAO'] = $pao;
				$data_job['JOB_PRICE_COMMISSION'] = $ca;
				$data_job['JOB_IDFKSUPPLIER'] = $frs2;
				$data_job['JOB_CONTACTSID'] = $idcontact;
				$data_job['JOB_CUSTOMERID'] = $idclient;
				$cmd2 = $this->manageJob($data_job);
				if ($cmd2) {
					$this->createJobElements($idDevis, $cmd2->getIdjob());
				}
			}
		}
		return $success;
	}
	
	public function createJobElements($idDevis, $idJob)
	{
		if ($idDevis > 0 && $idJob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $idDevis);
			$ELEMENTS = $qb->getQuery()->getResult();
			if (count($ELEMENTS) > 0) {
				foreach ($ELEMENTS as $e) {
					$format = $e->getTxtformat();
					if ($e->getTxtFormatSelect() != 'AUTRE' && $e->getTxtFormatSelect() != null) {
						$format = $e->getTxtFormatSelect();
					}
					// Impression txtprintselect
					$print = $e->getTxtprint();
					if ($e->getTxtprintselect() != 'AUTRE' && $e->getTxtprintselect() != null) {

						$stprint = $e->getTxtprintselect();

						if (substr($stprint, -1) == ';') {
							$print = substr_replace($stprint, "", -1);
						} else {
							$print = $stprint;
						}
					}
					//Façonnage
					$txtFaconnage = $e->getTxtfaconnage();
					if ($e->getTxtfaconnageselect() != 'AUTRE' && $e->getTxtfaconnageselect() != null) {

						$stf = $e->getTxtfaconnageselect();

						if (substr($stf, -1) == ';') {
							$txtFaconnage = substr_replace($stf, "", -1);
						} else {
							$txtFaconnage = $stf;
						}
					}
					// Finition
					$txtFinEl = $e->getTxtfinition();
					if ($e->getTxtfinitionselect() != 'AUTRE' && $e->getTxtfinitionselect() != null) {
						$stfin = $e->getTxtfinitionselect();
						if (substr($stfin, -1) == ';') {
							$txtFinEl = substr_replace($stfin, "", -1);
						} else {
							$txtFinEl = $stfin;
						}
					}

					$data_element_job = array(
						"ID" => 0,
						"ELEMENT_ID_DEVIS" => $e->getId(),
						"ELEMENT_TITRE" => $e->getElementtitle(),
						"ELEMENT_FORMAT" => $format,
						"ELEMENT_IMPRESSION" => $print,
						"ELEMENT_SUPPORT" => $e->getTxtsupport(),
						"ELEMENT_GRAMMAGE" => $e->getTxtgrammage(),
						"ELEMENT_AUTRE_SUPPORT" => $e->getTxtautresupport(),
						"ELEMENT_FACONNAGE" => $txtFaconnage,
						"ELEMENT_FINITION" => $txtFinEl,
						"ELEMENT_DESC" => $e->getTxtelementdescription(),
						"JOB" => $job
					);
					$tools_id = $this->manageJobElements($data_element_job);
				}
			}
		}
	}
	
	public function getPvMinMaxFromQuotesByCustomer($idcustomer, $idProduct)
	{
		$pvMin = $pvMax = $pvMoy = 0;
		$tabMinMaxMoy = array();
		$status = array('Transmis', 'Refusé', 'Accepté');
		if ($idcustomer > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('MIN(d.prixpropose) as PVMIN', 'MAX(d.prixpropose) as PVMAX', 'AVG(d.prixpropose) as PVAVG', 'd.currencyId')->from('Admin\Entity\HdQuote', 'd')
				->where('d.idfkclient = :idcustomer')->setParameter('idcustomer', $idcustomer)
				->andWhere('d.quotestatus IN (:status)')->setParameter('status', $status);
			if ($idProduct > 0) {
				$qb->andWhere('d.idproductquote = :idproductquote')->setParameter('idproductquote', $idProduct);
			}
			$qb->groupBy('d.currencyId');
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $value) {
					$pvMin = $value['PVMIN'];
					$pvMax = $value['PVMAX'];
					$pvMoy = $value['PVAVG'];
					$currency = $this->getCurrencyById($value['currencyId']);

					$tabMinMaxMoy[] = array(
						'pvMin' => number_format($pvMin, 2, '.', ','),
						'pvMax' => number_format($pvMax, 2, '.', ','),
						'pvMoy' => number_format($pvMoy, 2, '.', ','),
						'currency' => $currency,
					);
				}
			}
		}
		return $tabMinMaxMoy;
	}

	public function getNameRfqProductById($idproduct)
	{
		$nameProduct = '';
		if ($idproduct > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('p.nameproduct')->from('Admin\Entity\RfqProduct', 'p')
				->where('p.idproduct = :idproduct')->setParameter('idproduct', $idproduct);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$nameProduct = $rs[0]['nameproduct'];
			}
		}
		return $nameProduct;
	}
}

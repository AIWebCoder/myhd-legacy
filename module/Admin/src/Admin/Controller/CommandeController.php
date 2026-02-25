<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\JsonModel;
use Zend\View\Model\ViewModel;
use Exception;
use Admin\Entity\Job;
use Admin\Entity\Media;
use Admin\Entity\Jobbat;
use Admin\Entity\Comment;
use Admin\Entity\Jobevent;
use Admin\Entity\Jobstatus;
use Admin\Entity\Jobstate;
use Admin\Entity\HdSupplier;
use Admin\Entity\Customer;
use Admin\Tools\PDFtools;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdAdresseLivraison;
use Admin\Entity\HdCommandeHasAdresseLivraison;
use Admin\Entity\Contact;
use Admin\Entity\HdContactLivraison;
use Admin\Entity\HdExpeditionCmdHasAdress;
use Admin\Tools\OrderTools;
// use TCPDF;
// include 'vendor/Libraries/fpdf/fpdi.php';
// use fpdi;
use Admin\Entity\HdQuote;
use Admin\Entity\HdBonLivraison;
use Zend\Form\Element\Email;
use Admin\Entity\HdTemplateEmail;

// require_once 'Zend/Pdf.php';
use fpdi;
use Admin\Entity\User;
use Admin\Entity\HdElementsJob;
use Admin\Entity\Deliveryaddress;
use Admin\Entity\HdDocumentAttacher;
use Admin\Entity\HdRfq;
use Admin\Entity\HdFilesQuote;
use Zend\Session\Container;
use Zend\Debug\Debug;

//Woocommerce api

// require_once("tcpdf/tcpdf.php");
// require_once("fpdi/fpdi.php");
class CommandeController extends AbstractActionController
{
	protected $em = null;

	// public $logFile = 'public/log/controller_commande.log';
	/**
	 * getEntityManager
	 */
	public function getEntityManager()
	{
		if (null === $this->em) {
			$this->em = $this->getServiceLocator()->get('doctrine.entitymanager.orm_default');
		}
		return $this->em;
	}

	public function indexAction()
	{
		$admin_tools = $this->AdminTools();

		$type = $param = '';
		$valeur = 0;

		$bat_session = new Container('BAT');
		$type = $bat_session->type;
		if (isset($type) && !empty($type)) {
			if ($bat_session->valeur != '') {
				$valeur = $admin_tools->getIdStatusStateJobByLabel($bat_session->valeur, 'STATE');
			}
			$param = $bat_session->param;
			unset($_SESSION['BAT']);
		}
		$job_session = new Container('JOB');
		$type1 = $job_session->type;
		if (isset($type1) && !empty($type1)) {
			$type = $type1;
			if ($job_session->valeur != '') {
				$valeur = $admin_tools->getIdStatusStateJobByLabel($job_session->valeur, 'STATUS');
			}
			$param = $job_session->param;
			unset($_SESSION['JOB']);
		}
		// error_log($type.' + '.$valeur.' + '.$param);
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		return new ViewModel(array(
			'loggedUser' => $loggedUser,
			'typeSession' => $type,
			'valeurSession' => $valeur,
			'paramSession' => $param
		));
	}

	public function createdevisAction()
	{
		$logFile = 'public/logs/create_devis_email.log';
		ini_set('error_log', $logFile);
		error_log('+++++++++++++++ START WEB SERVICE CREATE DEVI FROM MAIL +++++++++++++++');
		var_dump('+++++++++++++++ START WEB SERVICE CREATE DEVI FROM MAIL +++++++++++++++');
		$success = false;
		$admin_tools = $this->SignatureTools();

		$configs = $this->getServiceLocator()->get('config');
		$path_files_bo = $configs['module_config']['path_commande_html'];

		// $files=$idml_tools->getComandeMail($idBoutique,$path_files_bo);
		$files = $_FILES;

		foreach ($files as $filetmp) {
			if ($filetmp != "." && $filetmp != ".." && $filetmp != "archives") {
				// error_log (print_r($filetmp,true));
				$file = $filetmp["name"];
				$file_name = $filetmp["tmp_name"];
				$filename_html = $path_files_bo . '/boutique' . $idBoutique . '/archives/' . $filetmp["name"];
				if (copy($file_name, $path_files_bo . '/boutique' . $idBoutique . '/archives/' . $filetmp["name"])) {
					unlink($file_name);
					error_log('copie ok');
				}

				// $tab = explode ( '.html', $filetmp );
				// var_dump ( '+++++++++++++++ TRAITEMENT FILE '.$file_name.' +++++++++++++++' );
				error_log('+++++++++++++++  TRAITEMENT FILE ' . $filename_html . ' +++++++++++++++');
				$html = new \SimpleHtmlDom($filename_html);
				// error_log (print_r($html,true) );
				$i = 0;
				$element = $html->find('#order_lines tr');
				$idEasiUtilisateur = NULL;
				// verification d'utilisateur

				$contact = $html->find('dl dd');
				$contactmail = null;

				if (count($contact) > 0) {
					$contactmail = $contact[1]->innertext;
				}
				// var_dump("mail contact :".$contactmail." ");
				error_log("mail contact :" . $contactmail . " ");
				// $idEasiUtilisateur = $this->getEntityManager ()->find ( 'User\Entity\EasiUtilisateur', 59 );
				$idEasiUtilisateurs = $this->getEntityManager()->getRepository('User\Entity\EasiUtilisateur')->findBy(array(
					'email' => $contactmail
				), []);

				if (count($idEasiUtilisateurs) > 0) {
					var_dump("**user existe deja");
					error_log("**user existe deja");
					$idEasiUtilisateur = $idEasiUtilisateurs[0];
				} else {
					// cree user
					$info = explode("@", $contactmail);
					$data_manage_user = array(
						'USER_ID' => 0,
						'USER_EMAIL' => $contactmail,
						'USER_LOGIN' => $contactmail,
						'USER_PASSWORD' => md5("ehcg2018"),

						'USER_ACTIF' => 1,
						'USER_BOUTIQUE' => $boutique,
						'USER_ENSEIGNE' => $enseigne,
						'USER_GROUPE' => $group,
						'USER_PROFIL' => $profil,

						'USER_NOM' => $info[0],
						'USER_PRENOM' => $info[0]
					);
					//
					var_dump("**new user cree");
					error_log("**new user cree");
					$idEasiUtilisateur = $admin_tools->manageUser($data_manage_user);

					// /add calalogue

					// foreach ( $data_posted ['USER_CATALOGUE'] as $c ) {
					// $catalogue = $this->getEntityManager ()->find ( 'User\Entity\EasiRepertoireCommun', $c );
					// $data_user_catalogue = array (
					// 'idUtilisateur' => $id_user,
					// 'idRepertoireCommun' => $catalogue
					// );
					// $admin_tools->addUserCatalogue ( $data_user_catalogue );
					// }
				}
				// var_dump($idEasiUtilisateur->getId());
				$admin_tools->saverepertoirecommunssoc($idEasiUtilisateur, $idEnseigne);

				$addresses = $html->find('#addresses fieldset');
				$idaddressefacturation = null;
				$idaddresselivraison = null;
				$commantaire = "";
				if (count($addresses) > 0) {
					error_log("****verification adresse livraison");
					//
					// $adresse_livraison= $addresses[0]->innertext;
					$ad = $addresses[0]->find('div');

					// add adresse
					if (count($ad) > 0) {
						$templ = explode(" ", $ad[3]->innertext);
						$commantaire = $ad[4]->innertext;
						// var_dump($templ);
						$ville = "";
						$i = 0;
						foreach ($templ as $t) {
							if ($i != 0)
								$ville .= $t;
							$i++;
						}
						$EasiAdresseLivraisons = $this->getEntityManager()->getRepository('User\Entity\EasiAdresseLivraison')->findBy(array(
							'libelle' => $ad[0]->innertext,
							'adresse1' => $ad[1]->innertext,
							'isAdresseFacture' => 0,
							'codePostal' => $templ[0]
						), []);
						// var_dump($EasiAdresseLivraisons);
						if (count($EasiAdresseLivraisons) > 0) {
							$idaddresselivraison = $EasiAdresseLivraisons[0];
						} else {
							var_dump("1");
							$data_address = array(
								'Id' => 0,
								'Libelle' => (isset($ad[0]->innertext)) ? $ad[0]->innertext : '',
								'Adresse1' => (isset($ad[1]->innertext)) ? $ad[1]->innertext : '',

								'Adresse2' => (isset($ad[2]->innertext)) ? $ad[2]->innertext : '',
								'Adresse3' => (isset($ville)) ? $ville : '',
								'CodePostal' => (isset($templ[0])) ? $templ[0] : '',
								'Ville' => (isset($ville)) ? $ville : '',
								'IsDefault' => 1,
								'IsAdresseFacture' => 0,
								'IdEnseigne' => $enseigne
							);
							$idaddresselivraison = $admin_tools->manageAddress($data_address, 1);
						}
					}
					error_log("****idaddresselivraison " . $idaddresselivraison->getId());

					error_log("verification adresse facturation");
					// $adresse_facturation= $addresses[1]->innertext;
					$adf = $addresses[1]->find('div');

					// add adresse
					if (count($adf) > 0) {
						$tempf = explode(" ", $adf[3]->innertext);
						// var_dump($tempf);
						$ville = "";
						$i = 0;
						foreach ($tempf as $t) {
							if ($i != 0)
								$ville .= $t;
							$i++;
						}
						$EasiAdressef = $this->getEntityManager()->getRepository('User\Entity\EasiAdresseLivraison')->findBy(array(
							'libelle' => $adf[0]->innertext,
							'adresse1' => $adf[1]->innertext,
							'isAdresseFacture' => 1,
							'codePostal' => $tempf[0]
						), []);
						// var_dump($EasiAdressef);
						if (count($EasiAdressef) > 0) {
							$idaddressefacturation = $EasiAdressef[0];
						} else {
							var_dump("2");
							$data_address = array(
								'Id' => 0,
								'Libelle' => (isset($adf[0]->innertext)) ? $adf[0]->innertext : '',
								'Adresse1' => (isset($adf[1]->innertext)) ? $adf[1]->innertext : '',

								'Adresse2' => (isset($adf[2]->innertext)) ? $adf[2]->innertext : '',
								'Adresse3' => (isset($ville)) ? $ville : '',
								'CodePostal' => (isset($tempf[0])) ? $tempf[0] : '',
								'Ville' => (isset($ville)) ? $ville : '',
								'IsDefault' => 1,
								'IsAdresseFacture' => 1,
								'IdEnseigne' => $enseigne
							);
							$idaddressefacturation = $admin_tools->manageAddress($data_address, 1);
						}
						// var_dump($idaddressefacturation);
						error_log("idaddressefacturation " . $idaddressefacturation->getId() . '<br>');
					}

					// adresse facruration
					if (isset($idaddressefacturation)) {
						$data_user_address = array(
							'idUtilisateur' => $idEasiUtilisateur,
							'idAdresseLivraison' => $idaddressefacturation
						);
						$admin_tools->addUserAddress($data_user_address);
					}
					// adresse livraison
					if (isset($idaddresselivraison)) {
						$data_user_address = array(
							'idUtilisateur' => $idEasiUtilisateur,
							'idAdresseLivraison' => $idaddresselivraison
						);
						$admin_tools->addUserAddress($data_user_address);
					}
				}

				$idStatut = $this->getEntityManager()->find('User\Entity\EasiCommandeStatut', 3);
				$idEtat = $this->getEntityManager()->find('User\Entity\EasiCommandeEtat', 4);
				$tabcommande = array();
				$i = 0;
				if (count($element) > 1)
					foreach ($element as $e) {
						if (1/*$i!=0*/) {
							// echo $e->innertext.'<br>';
							error_log("*******************************************************start");
							error_log("**** commnade " . $e->innertext . '<br>');
							$tds = $e->find('td');

							$Description = $tds[1]->innertext;

							$référence = $tds[2]->innertext;
							// /$dateRequise=$tds[3]->innertext;
							$Qté = $tds[4]->innertext;
							$Unité = $tds[5]->innertext;
							$p = $tds[6]->find('span');
							$Prix = $p[0]->innertext;
							// $Prix=$tds[6]->innertext;
							// $PrixTotal=$tds[7]->innertext;
							$p = $tds[7]->find('span');
							$PrixTotal = $p[0]->innertext;
							$produit_commandable = null;
							// verification produit commandable
							// $produit_commandables=$this->getEntityManager ()->getRepository ( 'User\Entity\EasiProduitCommandable' )
							// ->findBy ( array('reference'=>'%' . trim ($référence).'%','idEnseigne'=>$idEnseigne), [] );
							error_log("verification produit commandable");
							$qbpc = $this->getEntityManager()->createQueryBuilder();
							$qbpc->select('pc')->from('User\Entity\EasiProduitCommandable', 'pc');
							$qbpc->where('pc.reference LIKE :reference')->setParameter('reference', '%' . trim($référence) . '%')->andwhere('pc.idEnseigne = :idEnseigne')->setParameter('idEnseigne', $idEnseigne);

							$query_r = $qbpc->getQuery();
							$produit_commandables = $query_r->getResult();
							if (count($produit_commandables) > 0) {
								$produit_commandable = $produit_commandables[0];
							}

							error_log("*******référence" . $référence);
							// error_log("*******produit commandable".count($produit_commandable));
							// error_log(print_r($produit_commandable,true));
							// var_dump($Prix);
							// var_dump($idEnseigne);
							// var_dump($produit_commandable);
							// exit();
							$tools_commande_produit = null;
							if (isset($produit_commandable)) {
								$data_commande_produit = array(
									'ID' => 0,
									'nom' => $produit_commandable->getNom(),
									'reference' => $produit_commandable->getReference(),
									'famille' => "",
									'forme' => ""
								);
								$tools_commande_produit = $admin_tools->addproduitcommande($data_commande_produit);
							}
							$data_commande = array(
								'ID' => 0,
								'prix' => $PrixTotal,
								'prixLivraison' => 0,
								'prixRegroupement' => $PrixTotal,
								'quantite' => $Qté,
								'commentaire' => $Description,
								'idProduitCommandable' => $produit_commandable,
								'idUtilisateur' => $idEasiUtilisateur,
								'idEnseigne' => $idEnseigne,
								'idBoutique' => $idBoutique,
								'idEtat' => $idEtat,
								'idStatut' => $idStatut,
								'idfkadressefacturation' => $idaddressefacturation->getId(),
								'idProduitCommande' => (isset($tools_commande_produit) ? $tools_commande_produit : null)
							);
							$tools_commande = $admin_tools->addcomande($data_commande);

							error_log("tools commande");
							// error_log(print_r($tools_commande,true));
							if (isset($tools_commande)) {
								$tabcommande[] = $tools_commande;
							}
							if (isset($idaddresselivraison) && (isset($tools_commande))) {
								$data_user_address = array(
									'idCommande' => $tools_commande,
									'idAdresseLivraison' => $idaddresselivraison,
									'quantite' => $Qté
								);
								$livraisoncmd = $admin_tools->addcommandeAddress($data_user_address);
								error_log("livraison commande");
								// error_log(print_r($livraisoncmd,true));
							}

							error_log("******************************************************* creat pdf production");

							if ($produit_commandable != null) {
								error_log("id " . $produit_commandable->getId());
								$data_produit = array(
									'ID' => $produit_commandable->getId(),
									'NOMBRE_CHIFFRE' => 8
								);
								$num_produit = $admin_tools->formatNombreChiffre($data_produit);

								$qb = $this->getEntityManager()->createQueryBuilder();
								$qb->select('f')->from('User\Entity\EasiProduitCommandableHasFichiersProd', 'f')->where('f.idProduitCommandable = :idProduitCommandable')->setParameter('idProduitCommandable', $produit_commandable);
								$query = $qb->getQuery();
								$fichiers = $query->getResult();
								var_dump("produit " . $produit_commandable->getId());
								$_sourcePath_fichiers = $path_files_old . "/bout" . $num_boutique . "/enseignes" . $num_enseigne . "/fichiers";

								$filename_comfab_entite = $produit_commandable->getIdProduitOriginal()->getReference();
								$filename_comfab_entite = strtoupper($filename_comfab_entite);
								$filename_comfab_entite = str_replace('_', '', $filename_comfab_entite);

								$filename_comfab_ref = $produit_commandable->getReference();
								$filename_comfab_ref = strtoupper($filename_comfab_ref);
								$filename_comfab_ref = str_replace('_', '', $filename_comfab_ref);

								$filename_comfab = $tools_commande->getId() . '_' . $filename_comfab_entite . '_' . $filename_comfab_ref;

								$_destinationPath = $path_files_old . "/commandes_fab/" . $filename_comfab;
								// path_serveur_commande
								// Create target dir
								if (!file_exists($_destinationPath)) {
									if (!mkdir($_destinationPath, 0777, true)) {
										error_log('Echec lors de la création des répertoires qui contient les pdf...');
									}
								}
								if (count($fichiers) > 0) {
									$i = 1;
									foreach ($fichiers as $f) {
										// $f->getIdFichier ()->getId ()
										$namefichiers = $produit_commandable->getId() . "_" . $f->getIdFichier()->getNomUpload();

										var_dump("source " . $_sourcePath_fichiers . "/" . $namefichiers);
										var_dump("dest " . $_destinationPath . "/" . $filename_comfab . $i . ".pdf");
										if (copy($_sourcePath_fichiers . "/" . $namefichiers, $_destinationPath . "/" . $filename_comfab . $i . ".pdf")) {
											error_log('deplace file prod ');
										} else {
											error_log('Erreur lors de deplace file prod ');
										}
										$i++;
									}
								}
							}
							error_log("****************************** end");
						}
						$i++;
					}

				// var_dump($tabcommande);
				if (count($tabcommande) > 0) {
					$data_panier = array(
						'ID' => 0,
						'descr' => $commantaire,
						'stats' => '',
						'prixLivraison' => $prix_livraison_global,
						'commandes' => $tabcommande
					);
					$admin_tools->addpanier($data_panier);
					error_log("create panier");
					// error_log(print_r($data_panier,true));
				}

				// deplace vers archive
				var_dump('+++++++++++++++  Archive FILE ' . $path_files_bo . '/boutique' . $idBoutique . '/' . $file . ' +++++++++++++++');

				if (copy($file_name, $path_files_bo . '/boutique' . $idBoutique . '/archives/' . $file)) {
					unlink($file_name);
				}
			}
		}

		error_log('+++++++++++++++ END WEB SERVICE HANDLER +++++++++++++++');

		echo json_encode($success);
		exit();
	}

	public function sendmailfrs($idjob, $ishd = 0)
	{

		// var_dump($idjob);
		$dateNow = new \DateTime();
		$folderYear = $dateNow->format('Y');

		$config = $this->getServiceLocator()->get('config');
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
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$jobNumber = 0;
		$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
		// var_dump ( "relance mail notification type=RECEPTIONNE_ELL_BAT " );

		if (isset($job)) {

			// 3 - update status la table Job
			$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 3);

			$data_Job = array(
				'JOB_ID' => $idjob,
				'JOB_STATEID' => $Statut
			);
			// /var_dump($data_Job);
			$tool_job = $admin_tools->manageJob($data_Job);

			if (isset($job)) {

				// ENREGISTRER NOTIFICATION CLIENT
				$contentNotif = 'Nouveau élement reçu pour la commande n° ' . $job->getJobnumber();
				$typeNotif = 'ADD_COMMENT_BAT';
				$data_notifications = array(
					'ID' => 0,
					'NOTIF_DATE' => new \DateTime(),
					'NOTIF_TYPE' => $typeNotif,
					'NOTIF_TEXT' => $contentNotif,
					'NOTIF_ID_JOB' => $job->getIdjob()
				);
				$tools_id_notif = $admin_tools->manageNotifications($data_notifications);
				if ($tools_id_notif != null) {
					// idfkclient
					$idClient = $job->getCustomerid();
					// User concernée ($idNotif, $ranks = array(), $idFrs = 0, $idClient = 0)
					$succ = $admin_tools->addNotifUsers($tools_id_notif, array(), 0, $idClient);
				}
				// send mail type BAT VALIDE or RETOUR
				$type_mail = "ADD_COMMENT_BAT";

				// 4 - event

				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
				$typeEvent = $type_mail;

				$contentEvent = "Nouveau Commentaire pour la commande n° " . $job->getJobnumber() . ' télécharger par ' . $nameUser;
				$data_event = array(
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime(),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_JOB' => $job->getIdjob(),
					'EVENT_ID_USER' => $loggedUser->getIduser()
				);
				$tools_id_event = $admin_tools->manageEvents($data_event);
				$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
				$dNow = new \DateTime();
				$newBodyMail = '';
				$TemplateName = '';
				$datas_template = $admin_tools->getContentTemplateMail($type_mail);
				if (count($datas_template) > 0) {
					$templateHtmlMail = $datas_template["contentEmail"];
					$TemplateName = $datas_template["nameEmail"];
					$from_mail = $datas_template["sourceMail"];
					$idClient = $job->getCustomerid();
					if ($idClient > 0) {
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
							if ($user != null) {
								$data_user = array(
									'id' => $user->getIduser(),
									'tokenbat' => md5($user->getIduser())
								);
								$user = $admin_tools->manageUser($data_user);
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
								$tool_job->getJobnumber(),
								($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $tool_job->getIdjob()) : '',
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
								$TAB_CONFIGS_TEMPLATE = $admin_tools->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

								$idFrs = 0;

								if ($job->getIdfksupplier() != null) {
									$idFrs = $tool_job->getIdfksupplier()->getId();
									// $emailFrs = $tool_job->getIdfksupplier()->getEmailcontact();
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

								// concernant HD
								// $tool_job=new Job();
								// $tool_job->getIfkquote();
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
									foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
										if (
											!in_array($typeContact, array(
												'CHARGE AFFAIRE',
												'DEVISEUR'
											))
										) {
											$mail_bcc_array[] = $admin_tools->getAdresseMailTypeContactHD($typeContact);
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
														$representative = $admin_tools->getRepresentative($job->getIfkquote()->getCommercialcode());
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
								error_log('MAIL TO : ');
								error_log(print_r($mail_to_array, true));
								error_log('MAIL BCC : ');
								error_log(print_r($mail_bcc_array, true));
								// $mail_to_array [] = $dev1_mail;

								//
								$date_send = new \DateTime();

								error_log("send mail");
								error_log(print_r($data, true));
								// $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
								$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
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

								$tool_h_mail = $admin_tools->manageMailhisrorique($datah);
							}
						}
					} else {
						// message pas client
					}
				}
			}
		}

		return true;
	}

	public function sendmailmyhd($idjob)
	{

		// var_dump($idjob);
		$dateNow = new \DateTime();
		$folderYear = $dateNow->format('Y');

		$config = $this->getServiceLocator()->get('config');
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
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$jobNumber = 0;
		$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
		// var_dump ( "relance mail notification type=RECEPTIONNE_ELL_BAT " );

		if (isset($job)) {

			// 3 - update status la table Job
			$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 3);

			$data_Job = array(
				'JOB_ID' => $idjob,
				'JOB_STATEID' => $Statut
			);
			// /var_dump($data_Job);
			$tool_job = $admin_tools->manageJob($data_Job);

			if (isset($job)) {

				// ENREGISTRER NOTIFICATION CLIENT
				$contentNotif = 'Nouveau élement reçu pour la commande n° ' . $job->getJobnumber();
				$typeNotif = 'ADD_COMMENT_BAT';
				$data_notifications = array(
					'ID' => 0,
					'NOTIF_DATE' => new \DateTime(),
					'NOTIF_TYPE' => $typeNotif,
					'NOTIF_TEXT' => $contentNotif,
					'NOTIF_ID_JOB' => $job->getIdjob()
				);
				$tools_id_notif = $admin_tools->manageNotifications($data_notifications);
				if ($tools_id_notif != null) {
					// idfkclient
					$idClient = $job->getCustomerid();
					// User concernée ($idNotif, $ranks = array(), $idFrs = 0, $idClient = 0)
					$succ = $admin_tools->addNotifUsers($tools_id_notif, array(), 0, $idClient);
				}
				// send mail type BAT VALIDE or RETOUR
				$type_mail = "ADD_COMMENT_BAT";

				// 4 - event

				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
				$typeEvent = $type_mail;

				$contentEvent = "Nouveau Commentaire pour la commande n° " . $job->getJobnumber() . ' télécharger par ' . $nameUser;
				$data_event = array(
					'ID' => 0,
					'EVENT_TYPE' => $typeEvent,
					'EVENT_DATE' => new \DateTime(),
					'EVENT_CONTENT' => $contentEvent,
					'EVENT_ID_JOB' => $job->getIdjob(),
					'EVENT_ID_USER' => $loggedUser->getIduser()
				);
				$tools_id_event = $admin_tools->manageEvents($data_event);
				$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
				$dNow = new \DateTime();
				$newBodyMail = '';
				$TemplateName = '';
				$datas_template = $admin_tools->getContentTemplateMail($type_mail);
				if (count($datas_template) > 0) {
					$templateHtmlMail = $datas_template["contentEmail"];
					$TemplateName = $datas_template["nameEmail"];
					$from_mail = $datas_template["sourceMail"];
					$idClient = $job->getCustomerid();
					if ($idClient > 0) {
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
							if ($user != null) {
								$data_user = array(
									'id' => $user->getIduser(),
									'tokenbat' => md5($user->getIduser())
								);
								$user = $admin_tools->manageUser($data_user);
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
								$tool_job->getJobnumber(),
								($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $tool_job->getIdjob()) : '',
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
								$TAB_CONFIGS_TEMPLATE = $admin_tools->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

								$idFrs = 0;

								if ($job->getIdfksupplier() != null) {
									$idFrs = $tool_job->getIdfksupplier()->getId();
									// $emailFrs = $tool_job->getIdfksupplier()->getEmailcontact();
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

								// concernant HD
								// $tool_job=new Job();
								// $tool_job->getIfkquote();
								if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
									foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
										if (
											!in_array($typeContact, array(
												'CHARGE AFFAIRE',
												'DEVISEUR'
											))
										) {
											$mail_bcc_array[] = $admin_tools->getAdresseMailTypeContactHD($typeContact);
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
														$representative = $admin_tools->getRepresentative($job->getIfkquote()->getCommercialcode());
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
								error_log('MAIL TO : ');
								error_log(print_r($mail_to_array, true));
								error_log('MAIL BCC : ');
								error_log(print_r($mail_bcc_array, true));
								// $mail_to_array [] = $dev1_mail;

								//
								$date_send = new \DateTime();

								error_log("send mail");
								error_log(print_r($data, true));
								// $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
								$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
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

								$tool_h_mail = $admin_tools->manageMailhisrorique($datah);
							}
						}
					} else {
						// message pas client
					}
				}
			}
		}

		return true;
	}

	public function renvoyermailcommandeAction()
	{
		$json = null;

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$idjob = $data_posted['idjob'];
			// var_dump($idjob);
			$dateNow = new \DateTime();
			$folderYear = $dateNow->format('Y');

			$config = $this->getServiceLocator()->get('config');
			$success = false;
			$isRenvoiBat = false;

			if (isset($data_posted['idcontact']) && !empty($data_posted['idcontact'])) {
				$idC = $data_posted['idcontact'];
				if ($idC > 0) {
					$isRenvoiBat = true;
				}
			}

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
			$admin_tools = $this->AdminTools();
			$authenticationService = new AuthenticationService();
			$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
			$loggedUser = $authenticationService->getIdentity();

			$jobNumber = 0;
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
			// var_dump ( "relance mail notification type=RECEPTIONNE_ELL_BAT " );

			if (isset($job)) {

				// 3 - update status la table Job
				$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 3);

				$data_Job = array(
					'JOB_ID' => $idjob,
					'JOB_STATEID' => $Statut
				);
				// /var_dump($data_Job);
				$tool_job = $admin_tools->manageJob($data_Job);

				$type = 0;
				// error_log("send mail notification type=RECEPTIONNE_ELL_BAT " . $type);
				if ($type == 0 && isset($job)) {

					// ENREGISTRER NOTIFICATION CLIENT

					$txtNotif = 'Nouveau élement reçu pour la commande n° ' . $job->getJobnumber();
					$txtRenvoiNotif = 'BAT renvoyé pour la commande n° ' . $job->getJobnumber();

					$contentNotif = ($isRenvoiBat) ? $txtRenvoiNotif : $txtNotif;

					$typeNotif = 'RECEPTIONNE_ELL_BAT';
					$data_notifications = array(
						'ID' => 0,
						'NOTIF_DATE' => new \DateTime(),
						'NOTIF_TYPE' => $typeNotif,
						'NOTIF_TEXT' => $contentNotif,
						'NOTIF_ID_JOB' => $job->getIdjob()
					);
					$tools_id_notif = $admin_tools->manageNotifications($data_notifications);
					if ($tools_id_notif != null) {
						// idfkclient
						$idClient = $job->getCustomerid();
						// User concernée ($idNotif, $ranks = array(), $idFrs = 0, $idClient = 0)
						$succ = $admin_tools->addNotifUsers($tools_id_notif, array(), 0, $idClient);
					}
					// send mail type BAT VALIDE or RETOUR
					$type_mail = "RECEPTIONNE_ELL_BAT";
					// 4 - event
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

					$typeEvent = ($isRenvoiBat) ? 'RENVOI_BAT' : $type_mail;

					$txt = "Nouveau élement reçu pour la commande n° " . $job->getJobnumber() . ' télécharger par ' . $nameUser;
					$txtRenvoi = 'BAT de la commande n° ' . $job->getJobnumber() . ' à été renvoyé par ' . $nameUser;

					$contentEvent = ($isRenvoiBat) ? $txtRenvoi : $txt;

					$data_event = array(
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime(),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_ID_JOB' => $job->getIdjob(),
						'EVENT_ID_USER' => $loggedUser->getIduser()
					);
					$tools_id_event = $admin_tools->manageEvents($data_event);
					$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
					$dNow = new \DateTime();
					$newBodyMail = '';
					$TemplateName = '';
					$datas_template = $admin_tools->getContentTemplateMail($type_mail);
					if (count($datas_template) > 0) {
						$templateHtmlMail = $datas_template["contentEmail"];
						$TemplateName = $datas_template["nameEmail"];
						$from_mail = $datas_template["sourceMail"];
						$idClient = $job->getCustomerid();
						if ($idClient > 0) {
							// if($job->getContactsid()!=null && $job->getContactsid()>0){
							$contact = null;
							$user = null;
							// error_log("contact".$job->getContactsid());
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

							// Verification si post renvoi BAT
							if ($isRenvoiBat == true) {
								$idC = $data_posted['idcontact'];
								if ($idC > 0) {
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('c', 'u')->from('Admin\Entity\Contact', 'c')->leftJoin('Admin\Entity\User', 'u', \Doctrine\ORM\Query\Expr\Join::WITH, 'c.idcontact = u.idcontactuser')->where('c.idcontact = :idc')->setParameter('idc', $idC);
									$contacts = $qb->getQuery()->getResult();
									if (count($contacts) > 0) {
										$contact = $contacts[0];
										$user = $contacts[1];
									}
								}
							}

							if ($contact != null && $user != null) {
								$nomcontact = $contact->getFirstname() . ' ' . $contact->getLastname();
								if ($user != null) {
									$data_user = array(
										'id' => $user->getIduser(),
										'tokenbat' => md5($user->getIduser())
									);
									$user = $admin_tools->manageUser($data_user);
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
									$tool_job->getJobnumber(),
									($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $tool_job->getIdjob()) : '',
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

									// error_log("nomcontact" . $contact->getGenderContact() . ' ' . $contact->getFirstname() . ' ' . $contact->getLastname());
									// error_log("mail contact" . $contact->getEmailcontact());
									if ($contact->getEmailcontact() != null) {
										$mail_to_array[] = $contact->getEmailcontact();
										// error_log('MAIL TO : ' . $contact->getEmailcontact());
									} else {

										$mail_to_array[] = $emailContactQuote;
										// error_log("adresse mail invalide");
									}

									//

									/**
									 * RECUPERER LA CONFIGURATION TEMPLATE
									 */
									$idTemplateMail = $datas_template["id"];
									$TAB_CONFIGS_TEMPLATE = $admin_tools->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

									$idFrs = 0;

									if ($job->getIdfksupplier() != null) {
										$idFrs = $tool_job->getIdfksupplier()->getId();
										// $emailFrs = $tool_job->getIdfksupplier()->getEmailcontact();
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

									// concernant HD
									// $tool_job=new Job();
									// $tool_job->getIfkquote();
									if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
										foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
											if (
												!in_array($typeContact, array(
													'CHARGE AFFAIRE',
													'DEVISEUR'
												))
											) {
												$mail_bcc_array[] = $admin_tools->getAdresseMailTypeContactHD($typeContact);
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
															$representative = $admin_tools->getRepresentative($job->getIfkquote()->getCommercialcode());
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
									// error_log('MAIL TO : ' );
									// error_log(print_r($mail_to_array,true));
									// error_log('MAIL BCC : ');
									// error_log(print_r($mail_bcc_array,true));
									// $mail_to_array [] = $dev1_mail;

									//
									$date_send = new \DateTime();

									// error_log("send mail");
									// error_log(print_r($data, true));
									// $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
									$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
									// end mail
									$SendError = "";
									if ($success) {
										$content_mail = "notification : mail de transfert bat a été envoyé avec succès";
										// error_log("Content " . $content_mail);
									} else {
										$content_mail = "notification : Error d\'envoyé  mail de transfert bat";
										$SendError = " Error d\'envoyé  mail de transfert bat";
										// error_log("Content " . $content_mail);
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

									$tool_h_mail = $admin_tools->manageMailhisrorique($datah);
								}
							}
						} else {
							// message pas client
						}
					}
				}
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => '<i style="font-size:22px" class="fa fa-user"></i> &nbsp;&nbsp;'
		);

		return new JsonModel($responseJson);
		exit();
	}

	public function synchroclientadresseAction()
	{
		$json = array();
		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('d')->from('Admin\Entity\Deliveryaddress', 'd')->where('d.customercustomer IS NOT NULL');
		// ->setMaxResults( 200 );

		$Deliveryaddress = $qb->getQuery()->getResult();
		$ad = 0;
		if (count($Deliveryaddress) > 0) {
			$i = 0;
			foreach ($Deliveryaddress as $d) {
				$contact = null;
				$dataadresseL = array(
					"ID" => 0,
					"Libelle" => "",
					"Adresse1" => ($d->getAddress() != null) ? $d->getAddress() : "",
					"Adresse2" => ($d->getAddress2() != null) ? $d->getAddress2() : "",
					"Adresse3" => "",
					"Adresse4" => "",
					"CodePostal" => ($d->getZipcode() != null) ? $d->getZipcode() : "",
					"Ville" => ($d->getCity() != null) ? $d->getCity() : "",
					"Pays" => ($d->getCountry() != null) ? $d->getCountry() : "",

					"IsAdresseFacture" => 0,
					"IsDefault" => 0,
					"IdCostomer" => ($d->getCustomercustomer() != null) ? $d->getCustomercustomer()->getIdcustomer() : "",

					"Codeclient" => ($d->getThirdpartycode() != null) ? $d->getThirdpartycode() : "",
					"Nomclient" => ($d->getCustomercustomer() != null) ? ($d->getCustomercustomer()->getFirstnameContactFacturation() . ' ' . $d->getCustomercustomer()->getLastnameContactFacturation()) : "",
					"Nomcontact" => "",
					"Telephone" => ($d->getTel() != null) ? $d->getTel() : "",
					"Prenomcontact" => "",
					"Email" => "",
					"Fax" => ""
				);

				$ADRESSE = $admin_tools->manageAdresseLivraison($dataadresseL);

				if ($d->getCustomercustomer() != null && $idADRESSE = !null) {
					$ad++;
					$idADRESSE = $ADRESSE->getId();
					$idclient = $d->getCustomercustomer()->getIdcustomer();
					// insert association contact adresse
					// var_dump("adresse : ".$d->getAddress());
					// var_dump("Zipcode : ".$d->getZipcode());
					// var_dump("City : ".$d->getCity());
					// var_dump("idclient : ".$idclient);
					$contacts = $admin_tools->getcontactfromadresse($d->getAddress(), $d->getZipcode(), $d->getCity(), $idclient);
					// var_dump($contact);
					// var_dump($idADRESSE);
					if ($contacts != null) {
						// var_dump("is_synchro ");
						foreach ($contacts as $contact) {
							$contactadresse = array(
								"CONTACT" => $contact->getIdcontact(),
								"ADRESSE" => $idADRESSE
							);
							$tools_id_contact_adresse = $admin_tools->manageContactLivraison($contactadresse);
							if ($tools_id_contact_adresse) {
								var_dump("synchro contact :" . $contact->getIdcontact() . " adresse :" . $idADRESSE);
								$i++;
							}
						}
					}
				}
			}
		}
		var_dump("NBR total des adresse :" . $ad);
		var_dump("NBR total des adresse Contact :" . $i);
		echo json_encode($json);
		exit();
	}

	// template mail
	public function getformtemplateAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		// var_dump($id);
		$TemplateEmail = null;
		$date = new \DateTime();
		$datenow = $date->format('d-m-Y H:i:s');
		$TemplateEmail = new HdTemplateEmail();
		if ($id > 0) {
			$TemplateEmail = $this->getEntityManager()->find('Admin\Entity\hdTemplateEmail', $id);
			// $TemplateEmail=new HdTemplateEmail();
			// $TemplateEmail->getContentEmail();

			// if($TemplateEmail){
			// $CONTENT_TPL_EMAIL=null;
			// $CONTENT_TPL_EMAIL=str_replace('{{', '<?',$TemplateEmail->getContentEmail());
			// $CONTENT_TPL_EMAIL=str_replace('}}', '? >', $CONTENT_TPL_EMAIL);
			// }
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'TemplateEmail' => $TemplateEmail,
			'datenow' => $datenow
		))->setTerminal(true);
		return $viewModel;
	}

	public function managetemplatemailAction()
	{
		$type = $this->getEvent()->getRouteMatch()->getParam('type');
		// /$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );

		$success = false;
		$TemplateEmail = null;
		$message = "no message";

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if ($type == "edite") {

				$TemplateEmail = new HdTemplateEmail();
				if ($data_posted['ID_TemplateEmail'] > 0) {
					$TemplateEmail = $this->getEntityManager()->getRepository('Admin\Entity\hdTemplateEmail')->find($data_posted['ID_TemplateEmail']);
				}

				try {
					// var_dump($data_posted ['LABEL_Subject']);
					$TemplateEmail->setSubjectEmail($data_posted['LABEL_Subject']);
					$TemplateEmail->setNameEmail($data_posted['LABEL_NAME']);
					$TemplateEmail->setTypeEmail($data_posted['LABEL_TYPE']);
					$TemplateEmail->setSourceMail($data_posted['LABEL_SRC']);
					// $TemplateEmail->setUrlImage($data_posted ['ID_TemplateEmail']);
					// $data_posted ["CONTENT_TPL_EMAIL"]=str_replace('{{', '<?',$data_posted ["CONTENT_TPL_EMAIL"]);
					// $data_posted ["CONTENT_TPL_EMAIL"]=str_replace('}}', '? >', $data_posted ["CONTENT_TPL_EMAIL"]);

					$TemplateEmail->setContentEmail($data_posted['CONTENT_TPL_EMAIL']);

					$this->getEntityManager()->persist($TemplateEmail);
					$this->getEntityManager()->flush();
					$success = true;
				} catch (Exception $e) {
					$success = false;
				}
				$message = '<p><i class="fa fa-check"></i> - Edite template</p>';
				$success = true;
			} else if ($type == "Supprimer") {
				$data_posted = $request->getPost();
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$user = $this->getEntityManager()->find('Admin\Entity\hdTemplateEmail', $id);

						$usersCommande = $this->getEntityManager()->getRepository('Admin\Entity\EasiCommande')->findBy([
							'idUtilisateur' => $id
						], []);

						try {
							$this->getEntityManager()->remove($user);
							$this->getEntityManager()->flush();

							$success = true;
							$compt++;
						} catch (Exception $e) {
							$success = false;
						}
					}
					$message = '<p><i class="fa fa-check"></i> - ' . $compt . ' utilisateur(s) supprimé(s) avec succès.</p><p><i class="fa fa-check"></i> - ' . $comptHasCmd . ' utilisateur(s) désactivé(s) avec succès (utilisateur ayant au moins une commande).</p>';
				}
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => '<i style="font-size:22px" class="fa fa-user"></i> &nbsp;&nbsp;',
			'message' => $message,
			'templateEmail' => $TemplateEmail
		);

		return new JsonModel($responseJson);
		exit();
	}

	public function gettemplatemailAction()
	{
		$json = array();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('e')->from('Admin\Entity\hdTemplateEmail', 'e');
		$mails = $qb->getQuery()->getResult();

		if (count($mails) > 0) {
			foreach ($mails as $mail) {

				$json['"' . $mail->getId() . '"'] = $mail->getNameEmail() . '(' . $mail->getTypeEmail() . ')';
			}
		}

		// return new JsonModel ( $json );
		echo json_encode($json);
		exit();
	}

	public function formcompteAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		return new ViewModel(array(
			'loggedUser' => $loggedUser
		));
	}

	// user manager
	// data table user
	public function usersDatatableAction()
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$request = $this->getRequest();
		$config = $this->getServiceLocator()->get('config');
		$limit = $config['module_config']['limit_result'];
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$mediapdf = null;
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		if ($request->isPost()) {
		} else {
			$qb->select('u')->from('Admin\Entity\User', 'u');
		}

		$qb->orderBy('u.iduser', 'DESC'); // ->setMaxResults( $limit )
		$users = $qb->getQuery()->getResult();

		$tabjson = array();
		if (count($users) > 0) {
			foreach ($users as $user) {
				// $user=new User();

				$tabvalues = array();
				$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $user->getIduser() . '" />';
				$tabvalues[] = $user->getFirstnameuser() . ' ' . $user->getLastnameuser();
				$tabvalues[] = $user->getLoginuser();
				$tabvalues[] = ($user->getDatelastloginuser() != null) ? date('d-m-Y', $user->getDatelastloginuser()) : '';
				$tabvalues[] = $user->getEmailuser();
				$profile = "";
				if ($user->getRankuser() != null) {
					if ($user->getRankuser() == 0) {
						$profile = "CLIENT";
					} elseif ($user->getRankuser() == 1) {
						$profile = "PAO";
					} elseif ($user->getRankuser() == 2) {
						$profile = "ADMINISTRATEUR";
					} elseif ($user->getRankuser() == 3) {
						$profile = "SUPER_ADMINISTRATOR";
					} elseif ($user->getRankuser() == 4) {
						$profile = "FAB";
					} elseif ($user->getRankuser() == 5) {
						$profile = "COMMERCIAL NORMAL";
					} elseif ($user->getRankuser() == 6) {
						$profile = "COMMERCIAL ADMIN";
					} elseif ($user->getRankuser() == 7) {
						$profile = "DEVISEUR";
					} elseif ($user->getRankuser() == 8) {
						$profile = "RECOUVREMENT_RELANCE";
					} elseif ($user->getRankuser() == 9) {
						$profile = "USER_RELANCE";
					} elseif ($user->getRankuser() == 11) {
						$profile = "FOURNISSEUR";
					}
				}
				$tabvalues[] = $profile;
				//
				$tabvalues[] = ($user->getIsactiveuser() == 1) ? '<span class="label label-sm label-success">Oui</span>' : '<span class="label label-sm label-danger">Non</span>';
				if ($user->getRankuser() == 3) {
					// admin
					$btn = '';
					$btn = '<a title="Editer" style="cursor:pointer;" class="btn green btn-xs" onclick="FORM_USER(' . $user->getIduser() . ')"> <i class="fa fa-edit"></i></a>';

					$tabvalues[] = $btn;
				} else {

					// get urlboutique
					// $domaine=$user->getIdBoutique()->getDomaine();

					if ($user->getTokenbat() == null) {
						// manage user
						$data = array(
							'id' => $user->getIduser(),
							'tokenbat' => md5($user->getIduser())
						);
						// $i = $admin_tools->manageUser ( $data );
					}
					// <a href="/manage_user/' . $user->getIduser() . '" class="btn default green-stripe btn-sm"> <i class="fa fa-edit"></i> Editer </a>
					$tabvalues[] = '<a href="' . $domaine . '/auto_login/' . $user->getTokenbat() . '/0" class="btn default blue-stripe btn-sm" target="_incognito"> <i class="fa fa-sign-in"></i> Autologin </a>'; // fa-tags fa-superscript
				}
				// ($user!=null)?($domaine.'/auto_login/'.$user->getTokenbat().'/'.$tool_job->getIdjob()):'',
				// <a href="/manage_user/' . $user->getIduser() . '/duplicate" class="btn default red-stripe btn-sm"> <i class="fa fa-code-fork"></i> Dupliquer </a>
				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function usersActionAction()
	{
		$idUser = (int) $this->getEvent()->getRouteMatch()->getParam('idUser');
		$type = $this->getEvent()->getRouteMatch()->getParam('typeAction');
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$message = '';
		$success = false;
		$compt = 0;
		$comptHasCmd = 0;
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		if ($request->isPost()) {
			$message = '<p><i class="fa fa-warning"></i> - Veuillez vérifier les sélections envoyées.<p>';
			if ($type == "Activer") {
				$data_posted = $request->getPost();
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$user = $this->getEntityManager()->find('Admin\Entity\User', $id);

						$param = 0;
						if ($user->getIsactiveuser() == 0) {
							$param = 1;
						}

						try {
							$user->setIsactiveuser($param);
							$this->getEntityManager()->persist($user);
							$this->getEntityManager()->flush();
							$success = true;
							$compt++;
						} catch (Exception $e) {
							$success = false;
						}
					}
					$message = '<p><i class="fa fa-check"></i> - ' . $compt . ' utilisateur(s) activé(s) ou désactivé(s) avec succès.<p>';
				}
			} else if ($type == "Supprimer") {
				$data_posted = $request->getPost();
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$user = $this->getEntityManager()->find('Admin\Entity\User', $id);

						try {
							$this->getEntityManager()->remove($user);
							$this->getEntityManager()->flush();

							$success = true;
							$compt++;
						} catch (Exception $e) {
							$success = false;
						}
					}
					$message = '<p><i class="fa fa-check"></i> - ' . $compt . ' utilisateur(s) supprimé(s) avec succès.</p><p><i class="fa fa-check"></i> - ' . $comptHasCmd . ' utilisateur(s) désactivé(s) avec succès (utilisateur ayant au moins une commande).</p>';
				}
			} else if ($type == "Affecter_cli") {
				$data_posted = $request->getPost();
				if (count($data_posted['selection']) > 0 && $data_posted['codecomm'] > 0) {
					foreach ($data_posted['selection'] as $id) {
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $id);

						try {
							$customer->setRepresentative($data_posted['codecomm']);
							$this->getEntityManager()->persist($customer);
							$this->getEntityManager()->flush();

							$success = true;
							$compt++;
						} catch (Exception $e) {
							$success = false;
						}
					}
					$message = '<p><i class="fa fa-check"></i> - ' . $compt . ' client(s) affecté(s) avec succès.</p>';
				}
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => '<i style="font-size:22px" class="fa fa-user"></i> &nbsp;&nbsp; Gestion des utilisateurs',
			'message' => $message
		);

		return new JsonModel($responseJson);
		exit();
	}

	public function manageUserAction()
	{
		$user = null;
		$index = array();
		$json = array();
		$admin_tools = $this->AdminTools();
		$idUser = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$duplicate = $this->getEvent()->getRouteMatch()->getParam('type');

		$user = $this->getEntityManager()->getRepository('Admin\Entity\User')->find($idUser);

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			if ($data_posted['USER_ID'] == 0 || $data_posted['USER_LOGIN'] != $data_posted['USER_OLD_LOGIN']) { // || $data_posted ['USER_EMAIL'] != $data_posted ['USER_OLD_EMAIL']
				$user_login = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy([
					'loginuser' => $data_posted['USER_LOGIN']
				], []);
				if ($user_login != null) {
					$responseJson = array(
						'success' => false,
						'title' => '<i style="font-size:22px" class="fa fa-check"></i>Gestion des utilisateurs',
						'message' => '<p>Erreur !! Cet utilisateur existe déjà dans votre système. <a href="/manage_user/' . $user_login[0]->getIduser() . '" style="background-color:#F08200;" target="_blank"> <i class="fa fa-edit"></i> Voir profil</a><p>'
					);
					return new JsonModel($responseJson);
				}
				if ($data_posted['USER_PASSWORD'] !== $data_posted['USER_PASSWORD_CONFIRM']) {
					$responseJson = array(
						'success' => false,
						'title' => '<i style="font-size:22px" class="fa fa-check"></i>Gestion des utilisateurs',
						'message' => '<p>Erreur !! Veuillez fournir le même mot de passe dans la confirmation.<p>'
					);
					return new JsonModel($responseJson);
				}
			}

			// USER_duplicate
			// var_dump($profil);exit; //&& $data_posted ['USER_ADRESSE_UNE'] != null
			if ($data_posted['USER_EMAIL'] != null && $data_posted['USER_GENDER'] != null && $data_posted['USER_NOM'] != null && $data_posted['USER_PRENOM'] != null) {
				$data_manage_user = array(
					'USER_ID' => $data_posted['USER_ID'],
					'USER_EMAIL' => $data_posted['USER_EMAIL'],
					'USER_LOGIN' => $data_posted['USER_LOGIN'],
					'USER_PASSWORD' => ($data_posted['USER_PASSWORD'] != null) ? $data_posted['USER_PASSWORD'] : null,
					'USER_GENDER' => $data_posted['USER_GENDER'],
					'USER_NOM' => $data_posted['USER_NOM'],
					'USER_PRENOM' => $data_posted['USER_PRENOM'],
					'USER_FONCTION' => $data_posted['USER_FONCTION'],
					'USER_PHONE' => $data_posted['USER_PHONE'],
					'USER_PORTABLE' => $data_posted['USER_PORTABLE'],
					'USER_ADRESSE_UNE' => $data_posted['USER_ADRESSE_UNE'],
					'USER_ADRESSE_DEUX' => $data_posted['USER_ADRESSE_DEUX'],
					'USER_ADRESSE_TROIS' => $data_posted['USER_ADRESSE_TROIS'],
					'USER_CODE_POSTAL' => $data_posted['USER_CODE_POSTAL'],
					'USER_VILLE' => $data_posted['USER_VILLE'],
					'USER_PAYS' => $data_posted['USER_PAYS'],
					'USER_ACTIF' => $data_posted['USER_ACTIF'],
					'USER_ADMIN' => $data_posted['USER_ADMIN'],
					'USER_INFOS_ENTITES' => $data_posted['USER_INFOS_ENTITES'],
					'USER_MONTANT_MAX_CMD' => $data_posted['USER_MONTANT_MAX_CMD'],
					'USER_SEUIL_VALIDATION' => $data_posted['USER_SEUIL_VALIDATION'],
					'USER_BUDGET_ANNUEL' => $data_posted['USER_BUDGET_ANNUEL'],
					'USER_code_adherent' => $data_posted['USER_code_adherent'],
					'USER_BOUTIQUE' => $boutique,
					'USER_ENSEIGNE' => $enseigne,
					'USER_GROUPE' => $group,
					'USER_PROFIL' => $profil
				);

				$id_user = $admin_tools->manageUser($data_manage_user);

				// if (isset ( $data_posted ['USER_duplicate'] ) && $data_posted ['USER_duplicate'] > 0) {

				// $user_group_value = $this->getEntityManager ()->getRepository ( 'User\Entity\EasiGroupvalueUser' )->findBy ( array (
				// 'iduser' => $data_posted ['USER_duplicate']
				// ), [ ] ); // 'idgroupvalue'=>$idgroup,
				// if (count ( $user_group_value ) > 0) {
				// foreach ( $user_group_value as $grv ) {
				// $group_val = $this->getEntityManager ()->find ( 'User\Entity\EasiGroupValue', $grv->getIdgroupvalue () );
				// $EasiGroupvalueUser = new EasiGroupvalueUser ();
				// try {
				// $EasiGroupvalueUser->setIdgroupvalue ( $group_val );
				// $EasiGroupvalueUser->setIduser ( $id_user );
				// $this->getEntityManager ()->persist ( $EasiGroupvalueUser );
				// $this->getEntityManager ()->flush ();
				// } catch ( Exception $e ) {
				// }
				// }
				// }
				// }
				$responseJson = array(
					'success' => true,
					'title' => '<i style="font-size:22px" class="fa fa-check"></i>Gestion des utilisateurs',
					'message' => '<p>Vos informations sont bien enregistrées .<p>',
					'iduser' => $id_user->getId()
				);
			} else {
				$responseJson = array(
					'success' => 'warning',
					'title' => '<i style="font-size:22px" class="fa fa-check"></i>Gestion des utilisateurs',
					'message' => '<p>Veuillez remplir tous les champs obligatoires (EMAIL, CIVILITE, NOM, PRENOM).<p>'
				);
			}

			return new JsonModel($responseJson);
		}

		return new ViewModel(array(
			'user' => $user,
			'duplicate' => $duplicate
		));
	}

	public function formuserAction()
	{
		$idUser = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$user = null;
		if ($idUser > 0) {
			$user = $this->getEntityManager()->find('Admin\Entity\User', $idUser);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'user' => $user
		))->setTerminal(true);
		return $viewModel;
	}

	public function sourcedatatablecommandesAction()
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$request = $this->getRequest();
		$config = $this->getServiceLocator()->get('config');
		$limit = 0;//$config ['module_config'] ['limit_result'];
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$mediapdf = null;
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$wtp = false;
		$isFiche = 0;
		if ($request->isPost()) {
			$filtre = $request->getPost();

			// var_dump($wtp);exit;
			if (isset($filtre['search_value']) && !empty($filtre['search_value'])) {

				// RECHERCHE PAR CLIENT
				$ids_customers = array();
				$ids_customers = $admin_tools->getIdsCustomersByValue($filtre['search_value']);

				$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.idjob like :values')->orwhere('j.jobnumber like :values')->setParameter('values', '%' . trim($filtre['search_value']) . '%')->orWhere('j.customerid IN (:ids_customers)')->setParameter('ids_customers', $ids_customers);
			}
			if (isset($filtre['TYPE_OPERATION']) && $filtre['TYPE_OPERATION'] == "filtre") {

				$num_cmd = $filtre['FILTER_NUM_COMMANDE'];

				// Cherche plage date de validation
				$date_debut = (isset($filtre['FILTRE_DATE_DU']) && !empty($filtre['FILTRE_DATE_DU'])) ? $filtre['FILTRE_DATE_DU'] : null;
				$date_fin = (isset($filtre['FILTRE_DATE_AU']) && !empty($filtre['FILTRE_DATE_AU'])) ? $filtre['FILTRE_DATE_AU'] : null;
				$date_debut_exp = (isset($filtre['FILTRE_DATE_EXP_DU']) && !empty($filtre['FILTRE_DATE_EXP_DU'])) ? $filtre['FILTRE_DATE_EXP_DU'] : null;
				$date_fin_exp = (isset($filtre['FILTRE_DATE_EXP_AU']) && !empty($filtre['FILTRE_DATE_EXP_AU'])) ? $filtre['FILTRE_DATE_EXP_AU'] : null;
				$array_ids_cmds = array();
				if ($date_debut_exp != null && $date_fin_exp != null) {
					$dD = new \DateTime($date_debut_exp);
					$dF = new \DateTime($date_fin_exp);

					$date_debut_exp = $dD->format('Y-m-d 00:00:00');
					$date_fin_exp = $dF->format('Y-m-d 23:59:59');
					//			var_dump($date_debut,$date_fin);
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.expeditionprevuedate >= :dateDebut')
						->andWhere('c.expeditionprevuedate <= :dateFin')->setParameter('dateDebut', $date_debut_exp)->setParameter('dateFin', $date_fin_exp);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}
				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime($date_debut);
					$dF = new \DateTime($date_fin);

					$date_debut = $dD->format('Y-m-d');
					$date_fin = $dF->format('Y-m-d');
					//			var_dump($date_debut,$date_fin);
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.date >= :dateDebut')->andWhere('c.date <= :dateFin')
						->setParameter('dateDebut', $date_debut)->setParameter('dateFin', $date_fin);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}
				//	var_dump($array_ids_cmds);exit;
				// error_log(print_r($array_ids_cmds,true));
				// cherchre par Client
				$id_client_searched = null;
				if (isset($filtre['FILTER_CLIENT']) && !empty($filtre['FILTER_CLIENT'])) {
					$id_client_searched = $filtre['FILTER_CLIENT'];
				}
				// cherchre par Fournisseur
				$id_Fournisseur_searched = null;
				if (isset($filtre['FILTER_CODE_FOURNISSEUR']) && !empty($filtre['FILTER_CODE_FOURNISSEUR'])) {

					$id_Fournisseur_searched = $filtre['FILTER_CODE_FOURNISSEUR'];
				}
				// Recherche global
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.customerid IS NOT NULL');

				if ($num_cmd != '') {
					$qb->andWhere('j.jobnumber like :jobnumberid')->setParameter('jobnumberid', $num_cmd);
				}
				if (count($array_ids_cmds) > 0) {
					$qb->andWhere('j.idjob IN (:ids)')->setParameter('ids', $array_ids_cmds);
				}

				if ($id_client_searched != null) {
					$qb->andWhere('j.customerid LIKE :customerids')->setParameter('customerids', $id_client_searched);
				}
				if ($id_Fournisseur_searched != null) {

					$qb->andWhere('j.idfksupplier = :idfksupplieri')->setParameter('idfksupplieri', $id_Fournisseur_searched);
				}
				if (isset($filtre['FILTER_ETAT_BAT']) && !empty($filtre['FILTER_ETAT_BAT'])) {

					$qb->andWhere('j.jobstatesid = :FILTER_ETAT_BAT')->setParameter('FILTER_ETAT_BAT', $filtre['FILTER_ETAT_BAT']);
				}
				if (isset($filtre['FILTER_ETAT_COMMANDE']) && !empty($filtre['FILTER_ETAT_COMMANDE'])) {
					//	var_dump( $filtre ['FILTER_ETAT_COMMANDE'] == 'nonPriseEnCharge',$filtre ['FILTER_ETAT_COMMANDE']);exit;
					if ($filtre['FILTER_ETAT_COMMANDE'][0] == 'priseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 1);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} elseif ($filtre['FILTER_ETAT_COMMANDE'][0] == 'nonPriseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 0);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} else {
						$qb->andWhere('j.jobstatusid IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', $filtre['FILTER_ETAT_COMMANDE']);
					}
				}
				if (isset($filtre['retardExpedition']) && !empty($filtre['retardExpedition'])) {
					$qb->andWhere('j.expeditionprevuedate <= :TODAY or j.departuredate <= :TODAY')->setParameter('TODAY', (new \DateTime())->format('Y-m-d 23:59:59'));
					$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);
				}
				$codeCommercial = 0;
				$codeCommercial = (isset($filtre['FILTER_COMMERCIAL']) && !empty($filtre['FILTER_COMMERCIAL'])) ? $filtre['FILTER_COMMERCIAL'] : 0;

				if ($codeCommercial == "TOUT") {
					$codeCommercial = 0;
				}
				if ($codeCommercial > 0) {
					$qb->andWhere('j.commercialcode = :commercialcodea')->setParameter('commercialcodea', $codeCommercial);
				}
			}
			//Currency
			if (isset($filtre['idCurrency']) && !empty($filtre['idCurrency'])) {
				$idCurrency = $filtre['idCurrency'];
				$limit = 200;
				$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.currencyId = :currencyId')->setParameter('currencyId', $idCurrency);
			}
			// Export
			if (isset($filtre['EXPORT']) && !empty($filtre['EXPORT'])) {
				if ($filtre['EXPORT'] == 1) {

					$filtre = $request->getPost();

					$id_fournisseur = 0;
					if (isset($filtre['IDFRS']) && !empty($filtre['IDFRS'])) {
						$id_fournisseur = $filtre['IDFRS'];
					}

					if ($id_fournisseur > 0) {
						$tab_champsSelection = array(
							0,
							1,
							11,
							2,
							3,
							4,
							5,
							6,
							15,
							8,
							9,
							10,
							12,
							14,
							18,
							19,
							20,
						);

						$tab_liste_jobs = array();
						// Chercher que les commandes : BAT VALIDE et commande EN_PRODUCTION
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('j.idjob')->from('Admin\Entity\Job', 'j')->where('j.customerid IS NOT NULL')->andWhere('j.idfksupplier = :idfksupplieri')->setParameter('idfksupplieri', $id_fournisseur)->andWhere('j.jobstatesid = :FILTER_ETAT_BAT')->setParameter('FILTER_ETAT_BAT', 2)->andWhere('j.jobstatusid = :FILTER_ETAT_COMMANDE')->setParameter('FILTER_ETAT_COMMANDE', 6)->andWhere('j.isactiveCmd = 1');
						$rs_ids_jobs = $qb->getQuery()->getResult();
						if (count($rs_ids_jobs) > 0) {
							foreach ($rs_ids_jobs as $t) {
								$tab_liste_jobs[] = $t['idjob'];
							}
						}
						// var_dump($tab_liste_jobs);
					} else {
						$tab_champsSelection = $filtre['champsSelection'];
						$tab_liste_jobs = $filtre['selection'];
					}

					$headerXls = array();

					(in_array(0, $tab_champsSelection)) ? $headerXls[] = 'ID' : '';
					(in_array(1, $tab_champsSelection)) ? $headerXls[] = 'N° COMMANDE' : '';
					(in_array(11, $tab_champsSelection)) ? $headerXls[] = 'N° DEVIS' : '';
					(in_array(2, $tab_champsSelection)) ? $headerXls[] = 'DATE CREATION' : '';

					(in_array(3, $tab_champsSelection)) ? $headerXls[] = 'CLIENT' : '';

					(in_array(16, $tab_champsSelection)) ? $headerXls[] = 'CONTACT' : '';
					(in_array(17, $tab_champsSelection)) ? $headerXls[] = 'TEL' : '';

					(in_array(4, $tab_champsSelection)) ? $headerXls[] = 'TITRE' : '';
					(in_array(5, $tab_champsSelection)) ? $headerXls[] = 'QUANTITE' : '';
					(in_array(6, $tab_champsSelection)) ? $headerXls[] = 'STATUS COMMANDE' : '';
					(in_array(15, $tab_champsSelection)) ? $headerXls[] = 'ETAT BAT' : '';
					(in_array(18, $tab_champsSelection)) ? $headerXls[] = 'DATE VALIDATION BAT' : '';
					(in_array(19, $tab_champsSelection)) ? $headerXls[] = 'DATE D\'EXPEDITION PREVISIONNELLE' : '';
					(in_array(20, $tab_champsSelection)) ? $headerXls[] = 'DATE D\'EXPEDITION REELLE' : '';
					(in_array(7, $tab_champsSelection)) ? $headerXls[] = 'FOURNISSEUR' : '';
					(in_array(8, $tab_champsSelection)) ? $headerXls[] = 'PRIX PROPOSE' : '';
					(in_array(9, $tab_champsSelection)) ? $headerXls[] = 'PRIX PAO' : '';
					(in_array(10, $tab_champsSelection)) ? $headerXls[] = 'PRIX ACHAT' : '';
					// (in_array(11,$tab_champsSelection))?$headerXls[]='PRIX VALIDE':'';
					(in_array(12, $tab_champsSelection)) ? $headerXls[] = 'CA MYHD' : '';
					$headerXls[] = 'DEVISE';
					$headerXls[] = 'PAYS';
					(in_array(13, $tab_champsSelection)) ? $headerXls[] = 'DEVISEUR' : '';
					(in_array(14, $tab_champsSelection)) ? $headerXls[] = 'CAHRGE D\'AFFAIRE' : '';



					if ($id_fournisseur > 0) {
						$headerXls[] = 'ETAT PRODUCTION';
					}

					if (count($tab_liste_jobs) > 0) {
						$tab_total_by_devis = array();
						$totalPrixPropose = $totalPrixAchat = $totalCaMyhd = 0;
						foreach ($tab_liste_jobs as $id) {

							$j = $this->getEntityManager()->find('Admin\Entity\Job', $id);

							// $j=new Job();

							$num = $j->getJobnumber();
							$dateCreation = ($j->getDate() != null) ? $j->getDate()->format('d-m-Y H:i:s') : '';
							$dateBAT = ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : ($j->getNumwtp() > 0 ? $j->getDate()->format('d-m-Y') : '');

							$client = $country = '';
							if ($j->getCustomerid() != null && $j->getCustomerid() > 0) {
								// $customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
								$client = $admin_tools->getNameCustomer($j->getCustomerid());
								$country = $admin_tools->getCountryCustomer($j->getCustomerid());
							}

							$titre = $j->getTitle();

							$frs = ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getName() . ' (' . $j->getIdfksupplier()->getCode() . ')' : '--';
							//currency
							$currency = $admin_tools->getCurrencyById($j->getCurrencyId());

							$prixPropose = ($j->getPrice() != '') ? $j->getPrice() : '0.00';
							$totalPrixPropose += $prixPropose;

							//first
							if (!array_key_exists($j->getCurrencyId(), $tab_total_by_devis)) {
								$tab_total_by_devis[$j->getCurrencyId()]['pv'] = 0;
								$tab_total_by_devis[$j->getCurrencyId()]['caMyhd'] = 0;
								$tab_total_by_devis[$j->getCurrencyId()]['pa'] = 0;
							}

							$tab_total_by_devis[$j->getCurrencyId()]['pv'] += $prixPropose;
							$prixPao = ($j->getPricepao() != '') ? $j->getPricepao() : '0.00';
							$prixFrs = ($j->getPricefournisseur() != '') ? $j->getPricefournisseur() : '0.00';
							$totalPrixAchat += $prixFrs;
							$tab_total_by_devis[$j->getCurrencyId()]['pa'] += $prixFrs;
							// $prixValide = $prixPropose;

							$caMyhd = ($j->getPricecommission() != '') ? $j->getPricecommission() : '0.00';

							$totalCaMyhd += $caMyhd;
							$tab_total_by_devis[$j->getCurrencyId()]['caMyhd'] += $caMyhd;
							$deviseur = $commercial = $numDevis = '';
							if ($j->getIfkquote() != null) {
								$q = $j->getIfkquote();

								$numDevis = $q->getQuotenumber() . '/' . $q->getVarnumber();

								if ($q->getIdfkuser() > 0) {
									$deviseur = $admin_tools->getNameUser($q->getIdfkuser());
								}
								$commercial = $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')';
							} else {
								$commercial = $j->getCommercialname() . ' (' . $j->getCommercialcode() . ')';
							}

							$qte = $j->getQuantity();

							$nameContact = $telContact = '';
							if ($j->getContactsid() > 0) {
								$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
								if ($contact != null) {
									// $contact=new Contact();
									$nameContact = $contact->getFirstname() . ' ' . $contact->getLastname();

									if ($contact->getPhone() != '') {
										$telContact = $contact->getPhone();
									}
								}
							}

							$statusCommande = '';
							if ($j->getJobstatusid() != null) {
								$statusCommande = $j->getJobstatusid()->getNamestatus();
							}

							$stateBat = '';
							if ($j->getJobstatesid() != null) {
								$stateBat = $j->getJobstatesid()->getNamestate();
							}

							$arrayBodyXls = array();

							(in_array(0, $tab_champsSelection)) ? $arrayBodyXls[] = $j->getIdjob() : '';
							(in_array(1, $tab_champsSelection)) ? $arrayBodyXls[] = $num : '';
							(in_array(11, $tab_champsSelection)) ? $arrayBodyXls[] = $numDevis : '';
							(in_array(2, $tab_champsSelection)) ? $arrayBodyXls[] = $dateCreation : '';

							(in_array(3, $tab_champsSelection)) ? $arrayBodyXls[] = $client : '';

							(in_array(16, $tab_champsSelection)) ? $arrayBodyXls[] = $nameContact : '';
							(in_array(17, $tab_champsSelection)) ? $arrayBodyXls[] = $telContact : '';

							(in_array(4, $tab_champsSelection)) ? $arrayBodyXls[] = $titre : '';
							(in_array(5, $tab_champsSelection)) ? $arrayBodyXls[] = $qte : '';
							(in_array(6, $tab_champsSelection)) ? $arrayBodyXls[] = $statusCommande : '';
							(in_array(15, $tab_champsSelection)) ? $arrayBodyXls[] = $stateBat : '';
							(in_array(18, $tab_champsSelection)) ? $arrayBodyXls[] = $dateBAT : '';
							/*
																	  $dateExpedition=$admin_tools->getDateExpeditionCommande($id);
																	  
																	  if($dateExpedition!=null){
																		  $dateExpedition=$dateExpedition->format('d-m-Y');
																	  }elseif($j->getDeparturedate() != null){
																		  $dateExpedition=$j->getDeparturedate()->format('d-m-Y');
																	  }*/
							//DATE LIVRAISON PREVISIONNELLE
							$dateExpedition = '';
							if ($j->getExpeditionprevuedate() != null) {
								$dateExpedition = $j->getExpeditionprevuedate()->format('d-m-Y');
							}
							//DATE LIVRAISON relle
							$dateExpeditionR = '';
							if ($j->getDeliverydate() != null) {
								$dateExpeditionR = $j->getDeliverydate()->format('d-m-Y');
							}

							(in_array(19, $tab_champsSelection)) ? $arrayBodyXls[] = $dateExpedition : '';
							(in_array(20, $tab_champsSelection)) ? $arrayBodyXls[] = $dateExpeditionR : '';

							(in_array(7, $tab_champsSelection)) ? $arrayBodyXls[] = $frs : '';
							(in_array(8, $tab_champsSelection)) ? $arrayBodyXls[] = $prixPropose : '';
							(in_array(9, $tab_champsSelection)) ? $arrayBodyXls[] = $prixPao : '';
							(in_array(10, $tab_champsSelection)) ? $arrayBodyXls[] = $prixFrs : '';
							// (in_array(11,$tab_champsSelection))?$arrayBodyXls[]=$prixValide:'';
							(in_array(12, $tab_champsSelection)) ? $arrayBodyXls[] = $caMyhd : '';
							$arrayBodyXls[] = $currency;
							$arrayBodyXls[] = $country;
							(in_array(13, $tab_champsSelection)) ? $arrayBodyXls[] = $deviseur : '';
							(in_array(14, $tab_champsSelection)) ? $arrayBodyXls[] = $commercial : '';


							if ($id_fournisseur > 0) {
								$arrayBodyXls[] = ($j->getPriseencharge() == 1) ? 'Pris en charge' : 'En attente de prise en charge';
							}

							$bodyXls[] = $arrayBodyXls;
						}

						$arrayBodyXls = array();
						(in_array(0, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(1, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(11, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(2, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(3, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(16, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(17, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(4, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(5, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(6, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(15, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(18, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(19, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(20, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(7, $tab_champsSelection)) ? $arrayBodyXls[] = 'TOTAL : ' : '';
						(in_array(8, $tab_champsSelection)) ? $arrayBodyXls[] = $totalPrixPropose : '';
						(in_array(9, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(10, $tab_champsSelection)) ? $arrayBodyXls[] = $totalPrixAchat : '';
						// (in_array(11,$tab_champsSelection))?$arrayBodyXls[]='':'';
						(in_array(12, $tab_champsSelection)) ? $arrayBodyXls[] = $totalCaMyhd : '';
						$arrayBodyXls[] = '';
						$arrayBodyXls[] = '';
						(in_array(13, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(14, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						//$bodyXls [] = $arrayBodyXls;


						//ligne vide pour écrire total :
						$arrayBodyXls = array();
						(in_array(0, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(1, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(11, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(2, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(3, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(16, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(17, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(4, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(5, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(6, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(15, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(18, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(19, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(20, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(7, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(8, $tab_champsSelection)) ? $arrayBodyXls[] = 'TOTAL :' : '';
						(in_array(9, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(10, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(12, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						$arrayBodyXls[] = '';
						$arrayBodyXls[] = '';
						(in_array(13, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						(in_array(14, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
						$bodyXls[] = $arrayBodyXls;

						//var_dump($tab_total_by_devis);exit();
						if (count($tab_total_by_devis) > 0) {
							foreach ($tab_total_by_devis as $k => $v) {
								$currencySymbol = $admin_tools->getCurrencyById($k);
								//var_dump($v);
								$arrayBodyXls = array();
								(in_array(0, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(1, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(11, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(2, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(3, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(16, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(17, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(4, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(5, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(6, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(15, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(18, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(19, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(20, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(7, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(8, $tab_champsSelection)) ? $arrayBodyXls[] = $v['pv'] : '';
								(in_array(9, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(10, $tab_champsSelection)) ? $arrayBodyXls[] = $v['pa'] : '';
								(in_array(12, $tab_champsSelection)) ? $arrayBodyXls[] = $v['caMyhd'] : '';
								$arrayBodyXls[] = 'Total (' . $currencySymbol . ')';
								$arrayBodyXls[] = '';
								(in_array(13, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								(in_array(14, $tab_champsSelection)) ? $arrayBodyXls[] = '' : '';
								$bodyXls[] = $arrayBodyXls;
							}
						}
						//exit();

						if (count($bodyXls) > 0) {
							$admin_tools->getExportXls($headerXls, $bodyXls);
						}
					}

					$response = array(
						'success' => true
					);
					return new JsonModel($response);
					exit();
				}
			}
			if (isset($filtre['wtp'])) {
				$wtp = true;
				if (isset($filtre['only_wtp'])) {
					// $qb->select('j')->from('Admin\Entity\Job', 'j');
					$qb->andWhere('j.webtoeasily := webtoeasily')->setParameter('webtoeasily', 1);
				}
			}

			if (isset($filtre['IS_FICHE']) && !empty($filtre['IS_FICHE'])) {
				$isFiche = $filtre['IS_FICHE'];
			}
			if (isset($filtre['plafond'])) {
				$limit = 200;
			}



			// $jobs = $qb->getQuery ()->getResult ();
			// var_dump($jobs);
			// die;
		} else {
			$limit = 50;
			$qb->select('j')->from('Admin\Entity\Job', 'j');
		}
		if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
			$limit = 0;
			// var_dump($filtre ['FILTER_CODE_FOURNISSEUR']);
			if ($loggedUser->getIdcustomer() != null) {
				$qb->andWhere('j.customerid = :customerid')->setParameter('customerid', $loggedUser->getIdcustomer());
			}
		}
		if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
			//		$limit=0;
			// var_dump($filtre ['FILTER_CODE_FOURNISSEUR']);
			// if ($loggedUser->getIdfksupplier() != null) {
			$qb->andWhere('j.idfksupplier = :fournisseurid')->setParameter('fournisseurid', $loggedUser->getIdfksupplier());
			$qb->orderBy('j.jobstatusid', 'DESC')->addOrderBy('j.priseencharge', 'ASC')->addOrderBy('j.expeditionprevuedate', 'ASC');
			if (!isset($filtre)) {
				$limit = 0;
				$qb->andWhere('j.jobstatusid NOT IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', [7, 4, 3]);
			}
			// }
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 5 && $isFiche == 0) {
			// var_dump($filtre ['FILTER_CODE_FOURNISSEUR']);
			if ($loggedUser->getRepresentativecode() != null) {
				$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
			}
		}
		/*
		 * if(!$wtp){
		 * $qb->andWhere('j.webtoeasily <> 1');
		 * }
		 */
		$qb->andWhere('j.isactiveCmd = 1');
		if ($limit > 0)
			$qb->setMaxResults($limit);
		$qb->addOrderBy('j.jobnumber', 'DESC');
		// ->orderBy('j.date','DESC')->addOrderBy('j.idjob','DESC');
		$jobs = $qb->getQuery()->getResult();

		$tabjson = array();
		if (count($jobs) > 0) {
			foreach ($jobs as $j) {
				$cacheId = time();
				// $j=new Job();
				$iswtp = false;
				$privieuw_large = null;
				$privieuw_smal = null;
				/*
				 * if($j->getWebtoeasily()==1){
				 * $iswtp=true;
				 * if (null!=$j->getLinkvisualsm()){
				 * $privieuw_large=base64_decode($j->getLinkvisuallg())."?".$cacheId;
				 * $privieuw_smal=base64_decode($j->getLinkvisualsm())."?".$cacheId;
				 * // $img='<img src="'.$lien.'">';
				 * // $privieuw_large=$domaine.'/'.$media->getPathname()."/".$j->getJobnumber()."-01-large.jpg?".$cacheId;
				 * // $privieuw_smal=$domaine.'/'.$media->getPathname()."/".$j->getJobnumber()."-01-small.jpg?".$cacheId;
				 * }
				 * }else{
				 */

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $j->getIdjob())->orderBy('jb.versionbat', 'DESC');

				$medias = $qb->getQuery()->getResult();

				if (count($medias) > 0) {

					$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());

					//Debug::dump($ROOT_DIR.'public/'.$media->getPathname()."/".$j->getJobnumber().'-01-large.jpg');exit();
					if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $j->getJobnumber() . '-01-large.jpg')) {
						$privieuw_large = $domaine . '/' . $media->getPathname() . "/" . $j->getJobnumber() . "-01-large.jpg?" . $cacheId;
						$privieuw_smal = $domaine . '/' . $media->getPathname() . "/" . $j->getJobnumber() . "-01-small.jpg?" . $cacheId;
					}
					// $mediapdf=$domaine.'/'.$media->getPathname().'/'.$media->getMediaNameBat()."?".$cacheId;
				}
				// }
				$tabvalues = array();

				$wtp = "";
				if ($j->getWebtoeasily() == 1) {
					$wtp = ' <img src="img/favicon_wtp.ico" style="width:20px; height: 20px;margin-top: 15px;">';
				}
				$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $j->getIdjob() . '" />' . $wtp;
				// <th>Previsu</th>
				// $img_icone='<i class="fa fa-file-image-o"></i>';
				$class_css = '';
				if (isset($loggedUser) && $loggedUser->getRankuser() != 0) {
					if ($j->getPriseencharge() == 1) {
						$class_css = "success";
					}
				}
				if ($j->getJobstatusid() != null) {
					if ($j->getJobstatusid()->getCode() == 'CANCELLED') {
						$class_css = 'danger';
					}
				}

				$tabvalues[] = $class_css;

				$img_previsu = '<center><i style="font-size:20px;" class="fa fa-file-image-o"></i></center>';

				if ($privieuw_large != null && $privieuw_smal != null) {
					$img_previsu = '<a href="' . (($privieuw_large != null) ? $privieuw_large : '') . '" class="fancybox-button " rel="gallery" data-rel="fancybox-button"><img src="' . (($privieuw_smal != null) ? $privieuw_smal : '/img/no_image_found_fr.png') . '"></a>';
				}
				$tabvalues[] = $img_previsu;
				// <th>Date</th>
				$tabvalues[] = ($j->getDate() != null) ? $j->getDate()->format('d-m-Y') : '';
				// <th>N°</th>
				//$wtpInfo = ($j->getNumwtp () != null ? '<span class="badge badge-info" data-toggle="tooltip" title="W' . $j->getNumwtp () . ($j->getProductref () != null ? ' (' . $j->getProductref () . ')"><i class="fa fa-wordpress"></i></span>' : '') : '');
				$wtpInfo = $j->getNumwtp() != null ? '<br><span class="badge badge-info"><i class="fa fa-wordpress"></i> W' . $j->getNumwtp() . '</span>' : '';
				$wtpInfo .= $j->getProductref() != null ? '<span class="badge badge-info">' . $j->getProductref() . '</span>' : '';

				$sst = '';
				if ($j->getVersioncsp() == 2) {
					$sst = '<p><span class="badge badge-primary">Sous traitance</span></p>';
				}
				$tabvalues[] = '<a data-toggle="tooltip" href="/commande/' . $j->getIdjob() . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur la commande">' . $j->getJobnumber() . '</a>' . $wtpInfo . $sst;
				// $j=new Job();
				if ($j->getIfkquote() != null) {
					$btn_pdf = "";
					if (isset($loggedUser) && $loggedUser->getRankuser() != 0) {
						$btn_pdf = ' <a target="_blank" href="/pdf_devis/' . $j->getIfkquote()->getId() . '/1" data-toggle="tooltip" title="Télecharger PDF du devis ." class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';
					}

					$linkDevis = $j->getIfkquote()->getQuotenumber();
					if ($loggedUser->getRankuser() != 11 && $loggedUser->getRankuser() != 0) {
						$q = $j->getIfkquote();
						if ($q != null) {
							$idProductQuote = ($q->getIdproductquote() != null) ? $q->getIdproductquote() : 0;
							$href = "/edit_devis/" . $q->getId();
							if ($idProductQuote > 0) {
								$href = "/edit_devis2/" . $q->getId() . "/" . $idProductQuote;
							}
							$linkDevis = '<a data-toggle="tooltip" target="_blank" href="' . $href . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur le Devis">' . $j->getIfkquote()->getQuotenumber() . ' <i class="fa fa-external-link"></i></a> ';
						}
					}

					$tabvalues[] = $linkDevis . $btn_pdf;
				} else {
					$tabvalues[] = '';
				}
				// <th>Libelle</th>
				$titre = $j->getTitle();
				if (strlen($j->getTitle()) > 30) {
					$titre = mb_substr($j->getTitle(), 0, 40, "utf-8") . ' ...';
				}

				$spanTitre = '<a href="/commande/' . $j->getIdjob() . '" data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $j->getTitle() . '" data-original-title="Titre" class="popovers" style="color:#333333;">' . $titre . '</a>';

				$qte = '<p><sapn class="badge badge-primary">Quantité : ' . $j->getQuantity() . '</span></p>';

				$tabvalues[] = $spanTitre . $qte;

				// $tabvalues [] = '<a href="/commande/' . $j->getIdjob () . '" style="cursor: pointer;color:#337ab7">'.$j->getTitle ().'</a>' ;

				if (isset($loggedUser) && $loggedUser->getRankuser() != 0) {

					$btn_bon_printA4 = "";
					if ($j->getJobstatusid() != null)
						if ($j->getJobstatusid()->getCode() != 'PRE_IN_PROGRESS' && $loggedUser->getRankuser() != 11) {
							$btn_bon_printA4 = '<a target="__blank" href="/pdf_orderfab/' . $j->getIdjob() . '/1" class="btn btn-xs purple" data-toggle="tooltip" title="Télecharger PDF Order fabrication"><i class="fa  fa-download"></i></a>';
						}
					$fab = count(explode(' ', $j->getFabname())) > 1 ? explode(' ', $j->getFabname())[1] : $j->getFabname();
					$tabvalues[] = '<a href="/commande/' . $j->getIdjob() . '"  style="cursor: pointer;color:#337ab7">' . $fab . '</a> ' . $btn_bon_printA4;

					// $tabvalues [] = '<a href="/commande/' . $j->getIdjob () . '" style="cursor: pointer;color:#337ab7">'.$j->getPrice().'</a>' ;
					// $tabvalues [] = '<a href="/commande/' . $j->getIdjob () . '" style="cursor: pointer;color:#337ab7">'.$j->getPricecommission().'</a>' ;
					// $tabvalues [] = '<a href="/commande/' . $j->getIdjob () . '" style="cursor: pointer;color:#337ab7">'.$j->getPricepao().'</a>' ;
					// $tabvalues [] = '<a href="/commande/' . $j->getIdjob () . '" style="cursor: pointer;color:#337ab7">'.$j->getPricefournisseur().'</a>' ;


					$currency = $admin_tools->getCurrencyById($j->getCurrencyId());

					$prix = '<span class="badge badge-primary">' . $j->getPrice() . ' ' . $currency . '</span>';
					$prixCommission = '<span class="badge badge-success">' . $j->getPricecommission() . ' ' . $currency . '</span>';
					$prixPao = '<span class="badge badge-success">' . $j->getPricepao() . ' ' . $currency . '</span>';
					$pf = ($j->getPricefournisseur() > 0) ? $j->getPricefournisseur() : '0.00';
					$prixFrs = '<span class="badge badge-danger">' . $pf . ' ' . $currency . '</span>';

					$tabvalues[] = '<p style="margin-bottom:0px;">Prix : ' . $prix . '</p><p style="margin-bottom:0px;">CA MYHD : ' . $prixCommission . '</p><p style="margin-bottom:0px;">Prix PAO : ' . $prixPao . '</p><p style="margin-bottom:0px;">Prix Frs : ' . $prixFrs . '</p>';

					// <th>client</th>
					$customer = null;

					if ($j->getCustomerid() != null && $j->getCustomerid() > 0) {
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
					}
					if ($customer != null) {

						$btn_show_fiche_client = '';
						if (
							in_array($loggedUser->getRankuser(), array(
								3,
								5,
								6
							))
						) {
							$btn_show_fiche_client = ' <a target="_blank" href="/fiche_client/' . $customer->getIdcustomer() . '" data-toggle="tooltip" title="Afficher la fiche client" class="btn btn-xs blue"><i class="fa fa-external-link"></i> fiche</a>';
						}

						$spanContact = '';
						if ($j->getContactsid() > 0) {
							$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
							if ($contact != null) {
								// $contact=new Contact();
								$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname() . ' ' . $contact->getLastname() . '</span></p>';

								if ($contact->getEmailcontact() != '') {
									$spanContact .= '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getEmailcontact() . '</span></p>';
								}
								if ($contact->getPhone() != '') {
									$spanContact .= '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Tél : ' . $contact->getPhone() . '</span></p>';
								}
								if ($contact->getMobile() != '') {
									$spanContact .= '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Mobile : ' . $contact->getMobile() . '</span></p>';
								}
							}
						}

						$tabvalues[] = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')' . $btn_show_fiche_client . $spanContact;
					} else {
						$tabvalues[] = "";
					}
					$ref_frs = "";
					if ($j->getIfkquote() != null) {

						$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $j->getIfkquote());

						if ($d->getIdrfqretenu() != null) {
							$Rfqs = $this->getEntityManager()->getRepository('Admin\Entity\HdRfq')->findBy([
								'idRfq' => $d->getIdrfqretenu()
							], []);

							if (count($Rfqs) > 0) {
								$rf = $Rfqs[0];
								if ($rf->getIdfkoffreprix() != null) {
									$ref_frs = $rf->getIdfkoffreprix()->getReferencefrs();
								}
							}
						}
					}
					$tabvalues[] = $ref_frs;

					// <th>fournisseur</th>idFkSupplier
					/*
					 * if($j->getIdfksupplier()!=null ){
					 * // var_dump($j->getIdfksupplier());
					 * // exit();
					 * $tabvalues [] = '<p style="margin-bottom:0px;">'.$j->getIdfksupplier()->getTypefrs().' ('.$j->getIdfksupplier()->getCode().')</p><p style="margin-bottom:0px;">'.$j->getIdfksupplier()->getName().'</p>';
					 * }else{
					 * $tabvalues [] ="--";
					 * }
					 */
					if ($loggedUser->getRankuser() != 11) {
						$spanFrs = "--";
						if ($j->getIdfksupplier() != null) {

							$str_Frs = $j->getIdfksupplier()->getTypefrs() . '  (' . $j->getIdfksupplier()->getCode() . ') ';

							$titre = $j->getIdfksupplier()->getName();
							if (strlen($j->getIdfksupplier()->getName()) > 10) {
								$titre = substr($j->getIdfksupplier()->getName(), 0, 10) . ' ...';
							}

							$spanFrs = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $str_Frs . ' ' . $j->getIdfksupplier()->getName() . '" data-original-title="Titre" class="popovers" style="color:#333333;cursor:pointer;">' . $str_Frs . ' <br>' . $titre . '</a>';
						}
						$tabvalues[] = $spanFrs;
						$spadiv = '';
						if ($j->getIfkquote() != null) {
							$q = $j->getIfkquote();
							$deviseur = '';
							if ($q->getIdfkuser() > 0) {
								$deviseur = $admin_tools->getNameUser($q->getIdfkuser());
							}
							$spadiv = '<p style="margin-bottom:0px;">Deviseur : <span class="badge badge-primary">' . $deviseur . '</span></p><p style="margin-bottom:0px;"> Chargé d\'affaire : <span class="badge badge-primary">' . $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')</span></p>';
						} else {
							$spadiv = '<p style="margin-bottom:0px;"> Chargé d\'affaire : <span class="badge badge-primary">' . $j->getCommercialname() . ' (' . $j->getCommercialcode() . ')</span></p>';
						}
						$tabvalues[] = $spadiv;
					}

					// bl Exist
					$bl = "";
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idCommande = :idCommande')->setParameter('idCommande', $j->getIdjob());
					$adressescmd = $qb->getQuery()->getResult();
					if (count($adressescmd) > 0) {
						foreach ($adressescmd as $dh) {
							if ($dh->getIdbl() != null) {
								// var_dump($dh->getIdbl()->getPathbon());
								// $bl+=$dh->getIdbl()->setPathbon($pathbon);
								$bl .= $dh->getIdbl() . '<br>';
								// $bl .= $dh->getIdbl()->getNumbonlivraison() . ' <a target="_blank" href="' . $dh->getIdbl()->getPathbon() . '" data-toggle="tooltip" class="btn btn-xs yellow" data-original-title="Télecharger PDF du bon de livraison"><i class="fa fa-file-pdf-o"></i> </a><br>';
							}
						}
					}
					$tabvalues[] = $bl;
				}
				// <th>Date de BAT</th>
				$dateBat = ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : '';
				// <th>Statut</th>
				$status = "--";
				$enProd = 0;
				if ($j->getJobstatusid() != null) {
					if ($j->getJobstatusid()->getCode() == 'WORK_IN_PROGRESS') {
						$enProd = 1;
						$status = '<span class="badge badge-success">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} elseif ($j->getJobstatusid()->getCode() == 'DELIVERED_NOT_INVOICED') {
						$status = '<span class="badge badge-default">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} elseif ($j->getJobstatusid()->getCode() == 'INVOICED') {
						$status = '<span class="badge badge-danger">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} elseif ($j->getJobstatusid()->getCode() == 'DISPATCH') {
						$status = '<span class="badge badge-warning">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} elseif ($j->getJobstatusid()->getCode() == 'PRE_IN_PROGRESS') {
						$status = '<span class="badge badge-primary">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} elseif ($j->getJobstatusid()->getCode() == 'CANCELLED') {
						$status = '<span class="badge badge-danger">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					} else {
						$enProd = 1;
						$status = '<span class="badge badge-info">' . $j->getJobstatusid()->getNamestatus() . '</span>';
					}

					// elseif ($j->getJobstatusid ()->getCode () == 'IN_PRODUCTION') {
					// $status = '<span class="badge badge-info">' . $j->getJobstatusid ()->getNamestatus () . '</span>';
					// }
				}
				// $tabvalues [] = $status;
				// <th>Etat BAT</th>
				$states = "--";
				// var_dump($j->getIdjob());
				if ($j->getJobstatesid() != NULL) {
					// var_dump($j->getJobstatesid());
					if ($j->getJobstatesid()->getCode() == 'BAT_AEL') {
						$states = '<span class="badge badge-primary">' . $j->getJobstatesid()->getNamestate() . '</span>';
					} elseif ($j->getJobstatesid()->getCode() == 'BAT_VAL') {
						$states = '<span class="badge badge-success">' . $j->getJobstatesid()->getNamestate() . '</span>';
					} elseif ($j->getJobstatesid()->getCode() == 'BAT_ENV') {
						$states = '<span class="badge badge-warning">' . $j->getJobstatesid()->getNamestate() . '</span>';
					} elseif ($j->getJobstatesid()->getCode() == 'BAT_RET') {
						$states = '<span class="badge badge-danger">' . $j->getJobstatesid()->getNamestate() . '</span>';
					} elseif ($j->getJobstatesid()->getCode() == 'BAT_TRT') {
						$states = '<span class="badge badge-end">' . $j->getJobstatesid()->getNamestate() . '</span>';
					}
				}
				$pDateBat = ($dateBat != '') ? '<p style="margin-bottom:5px;">Date BAT : ' . $dateBat . '</p>' : '';
				//livraison prévisionnel
				$dateLiv = '';
				if ($j->getExpeditionprevuedate() != null) {
					//var_dump((new \DateTime())->diff($j->getExpeditionprevuedate ())->d);exit;
					if ((new \DateTime())->diff($j->getExpeditionprevuedate())->format('%R%a days') > 0 || !$enProd)
						$dateLiv = $j->getExpeditionprevuedate()->format('d-m-Y');
					else
						$dateLiv = '<i class="fa fa-warning" style="color:red" data-toggle="tooltip" title="Retard de livraison"></i> <span class="badge" style="background-color: indianred;">' . $j->getExpeditionprevuedate()->format('d-m-Y') . '</span>';
				}/*elseif ($j->getDeparturedate () != null){
										  if((new \DateTime())->diff($j->getDeparturedate ())->format('%R%a days')>0)
											  $dateLiv =  $j->getDeparturedate ()->format ( 'd-m-Y' );
										  else
											  $dateLiv =  '<i class="fa fa-warning" style="color:red" data-toggle="tooltip" title="Retard de livraison"></i> <span class="badge" style="background-color: indianred;">'.$j->getDeparturedate ()->format ( 'd-m-Y' ).'</span>';
									  }*/

				$dateLivR = '';
				if ($j->getDeliverydate() != null) {
					if ((new \DateTime())->diff($j->getDeliverydate())->format('%R%a days') > 0 || !$enProd)
						$dateLivR = $j->getDeliverydate()->format('d-m-Y');
					else
						$dateLivR = '<i class="fa fa-warning" style="color:red" data-toggle="tooltip" title="Retard de livraison"></i> <span class="badge" style="background-color: indianred;">' . $j->getDeliverydate()->format('d-m-Y') . '</span>';
				}

				$pDateLiv = ($dateLiv != '') ? '<p style="margin-bottom:5px;">Livraison P:' . $dateLiv . '</p>' : '';
				$pDateLivR = ($dateLivR != '') ? '<p style="margin-bottom:5px;">Livraison R:' . $dateLivR . '</p>' : '';

				$tabvalues[] = '<p style="margin-bottom:5px;"> Etat BAT : ' . $states . '</p>' . $pDateBat . $pDateLiv . $pDateLivR . '<p style="margin-bottom:0px;">Statut Cde :' . $status . '</p>';

				// <th>Action</th>
				$btn_detail = '<a style="/*margin: 2px;*/" href="/commande/' . $j->getIdjob() . '"  class="btn btn-xs blue" data-toggle="tooltip" title="Editer commande"><i class="fa fa-edit"></i></a>';
				// $btn_bon_cmd = '<a target="__blank" href="/pdf_bon_commande/' . $j->getIdjob () . '" class="btn btn-xs yellow"><i class="fa fa-file-pdf-o"></i></a>';
				// $btn_show ='<a href="/pdf_bon_commande/' . $j->getIdjob () . '" class="fancybox-button btn btn-xs blue" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
				// $btn_bon_cmd = '<a target="__blank" href="/pdf_orderfab/' . $j->getIdjob () . '/0" class="btn btn-xs yellow"><i class="fa fa-file-pdf-o"></i></a>';
				$btn_frs = "";
				if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
					if ($j->getPriseencharge() == 1) {
						$btn_frs = ' <a   style="/*margin: 2px;*/" onclick="priseencharge(' . $j->getIdjob() . ',0);" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Annuler la prise en charge"><i class="fa fa-times"></i></a>';

						// $btn_frs='<input type="checkbox" class="checkboxes" checked value="' . $j->getIdjob() . '" />';
					} else {
						$btn_frs = ' <a style="/*margin: 2px;*/" onclick="priseencharge(' . $j->getIdjob() . ',1);" class="btn btn-xs btn-success" data-toggle="tooltip" title="À prendre en charge"><i class="fa fa-check"></i></a>';

						// $btn_frs='<input type="checkbox" class="checkboxes" value="' . $j->getIdjob() . '" />';
					}
				}

				$btn_pochette = '';
				if ($j->getIfkquote() != null && !in_array($loggedUser->getRankuser(), array(0, 11))) {
					$btn_pochette = ' <a data-toggle="tooltip" target="_blank" class="btn btn-primary btn-xs" title="Télécharger la pochette devis.." href="/generate_pochette_devis/' . $j->getIfkquote()->getId() . '"><i class="fa fa-folder-open-o"></i></a>';
				}
				$tabvalues[] = $btn_detail . $btn_pochette . $btn_frs; // $btn_bon_cmd
				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function followsourcecommandesAction()
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$request = $this->getRequest();
		$config = $this->getServiceLocator()->get('config');
		$limit = 0;
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$mediapdf = null;
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$isFiche = 0;

		if ($request->isPost()) {
			$filtre = $request->getPost();

			if (isset($filtre['TYPE_OPERATION']) && $filtre['TYPE_OPERATION'] == "filtre") {

				$num_cmd = $filtre['FILTER_NUM_COMMANDE'];

				// Cherche plage date de validation
				$date_debut = (isset($filtre['FILTRE_DATE_DU']) && !empty($filtre['FILTRE_DATE_DU'])) ? $filtre['FILTRE_DATE_DU'] : null;
				$date_fin = (isset($filtre['FILTRE_DATE_AU']) && !empty($filtre['FILTRE_DATE_AU'])) ? $filtre['FILTRE_DATE_AU'] : null;
				$date_debut_exp = (isset($filtre['FILTRE_DATE_EXP_DU']) && !empty($filtre['FILTRE_DATE_EXP_DU'])) ? $filtre['FILTRE_DATE_EXP_DU'] : null;
				$date_fin_exp = (isset($filtre['FILTRE_DATE_EXP_AU']) && !empty($filtre['FILTRE_DATE_EXP_AU'])) ? $filtre['FILTRE_DATE_EXP_AU'] : null;
				$array_ids_cmds = array();
				if ($date_debut_exp != null && $date_fin_exp != null) {
					$dD = new \DateTime($date_debut_exp);
					$dF = new \DateTime($date_fin_exp);

					$date_debut_exp = $dD->format('Y-m-d 00:00:00');
					$date_fin_exp = $dF->format('Y-m-d 23:59:59');
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.expeditionprevuedate >= :dateDebut')
						->andWhere('c.expeditionprevuedate <= :dateFin')->setParameter('dateDebut', $date_debut_exp)->setParameter('dateFin', $date_fin_exp);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}

				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime($date_debut);
					$dF = new \DateTime($date_fin);

					$date_debut = $dD->format('Y-m-d');
					$date_fin = $dF->format('Y-m-d');
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.date >= :dateDebut')->andWhere('c.date <= :dateFin')
						->setParameter('dateDebut', $date_debut)->setParameter('dateFin', $date_fin);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}

				// cherchre par Client
				$id_client_searched = null;
				if (isset($filtre['FILTER_CLIENT']) && !empty($filtre['FILTER_CLIENT'])) {
					$id_client_searched = $filtre['FILTER_CLIENT'];
				}
				// cherchre par Fournisseur
				$id_Fournisseur_searched = null;
				if (isset($filtre['FILTER_CODE_FOURNISSEUR']) && !empty($filtre['FILTER_CODE_FOURNISSEUR'])) {

					$id_Fournisseur_searched = $filtre['FILTER_CODE_FOURNISSEUR'];
				}
				// Recherche global
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.customerid IS NOT NULL');

				if ($num_cmd != '') {
					$qb->andWhere('j.jobnumber like :jobnumberid')->setParameter('jobnumberid', $num_cmd);
				}
				if (count($array_ids_cmds) > 0) {
					$qb->andWhere('j.idjob IN (:ids)')->setParameter('ids', $array_ids_cmds);
				}
				if ($id_client_searched != null) {
					$qb->andWhere('j.customerid LIKE :customerids')->setParameter('customerids', $id_client_searched);
				}
				if ($id_Fournisseur_searched != null) {
					$qb->andWhere('j.idfksupplier = :idfksupplieri')->setParameter('idfksupplieri', $id_Fournisseur_searched);
				}
				if (isset($filtre['FILTER_ETAT_BAT']) && !empty($filtre['FILTER_ETAT_BAT'])) {
					$qb->andWhere('j.jobstatesid = :FILTER_ETAT_BAT')->setParameter('FILTER_ETAT_BAT', $filtre['FILTER_ETAT_BAT']);
				}
				if (isset($filtre['FILTER_ETAT_COMMANDE']) && !empty($filtre['FILTER_ETAT_COMMANDE'])) {
					if ($filtre['FILTER_ETAT_COMMANDE'][0] == 'priseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 1);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} elseif ($filtre['FILTER_ETAT_COMMANDE'][0] == 'nonPriseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 0);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} else {
						$qb->andWhere('j.jobstatusid IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', $filtre['FILTER_ETAT_COMMANDE']);
					}
				}
				if (isset($filtre['retardExpedition']) && !empty($filtre['retardExpedition'])) {
					$qb->andWhere('j.expeditionprevuedate <= :TODAY or j.departuredate <= :TODAY')->setParameter('TODAY', (new \DateTime())->format('Y-m-d 23:59:59'));
					$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);
				}
				$codeCommercial = 0;
				$codeCommercial = (isset($filtre['FILTER_COMMERCIAL']) && !empty($filtre['FILTER_COMMERCIAL'])) ? $filtre['FILTER_COMMERCIAL'] : 0;

				if ($codeCommercial == "TOUT") {
					$codeCommercial = 0;
				}
				if ($codeCommercial > 0) {
					$qb->andWhere('j.commercialcode = :commercialcodea')->setParameter('commercialcodea', $codeCommercial);
				}
			}

			if (isset($filtre['IS_FICHE']) && !empty($filtre['IS_FICHE'])) {
				$isFiche = $filtre['IS_FICHE'];
			}
		} else {
			$limit = 50;
			$qb->select('j')->from('Admin\Entity\Job', 'j');
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
			$limit = 0;
			if ($loggedUser->getIdcustomer() != null) {
				$qb->andWhere('j.customerid = :customerid')->setParameter('customerid', $loggedUser->getIdcustomer());
			}
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
			$qb->andWhere('j.idfksupplier = :fournisseurid')->setParameter('fournisseurid', $loggedUser->getIdfksupplier());
			$qb->orderBy('j.jobstatusid', 'DESC')->addOrderBy('j.priseencharge', 'ASC')->addOrderBy('j.expeditionprevuedate', 'ASC');
			if (!isset($filtre)) {
				$limit = 0;
				$qb->andWhere('j.jobstatusid NOT IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', [7, 4, 3]);
			}
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 5 && $isFiche == 0) {
			if ($loggedUser->getRepresentativecode() != null) {
				$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
			}
		}

		$qb->andWhere('j.isactiveCmd = 1');
		if ($limit > 0)
			$qb->setMaxResults($limit);
		$qb->addOrderBy('j.jobnumber', 'DESC');
		$jobs = $qb->getQuery()->getResult();
		$tabjson = array();

		if (count($jobs) > 0) {
			foreach ($jobs as $j) {
				if ($j->getIfkquote() != null) {
					$linkDevis = $j->getIfkquote()->getQuotenumber();
				}

				$titre = $j->getTitle();
				if (strlen($j->getTitle()) > 30) {
					$titre = mb_substr($j->getTitle(), 0, 40, "utf-8") . ' ...';
				}

				$fab = count(explode(' ', $j->getFabname())) > 1 ? explode(' ', $j->getFabname())[1] : $j->getFabname();
				$currency = $admin_tools->getCurrencyById($j->getCurrencyId());
				$pf = ($j->getPricefournisseur() > 0) ? $j->getPricefournisseur() : '0.00';

				if (isset($loggedUser) && $loggedUser->getRankuser() != 0) {

					if ($j->getCustomerid() != null && $j->getCustomerid() > 0) {
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
					}

					if ($customer != null) {

						$customer->getIdcustomer();

						if ($j->getContactsid() > 0) {
							$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
						}
					}

					$deviseur = '';
					if ($j->getIfkquote() != null) {
						$q = $j->getIfkquote();

						if ($q->getIdfkuser() > 0) {
							$deviseur = $admin_tools->getNameUser($q->getIdfkuser());
						}
					}

					$tabjson[] = array(
						'idjob' => ($j->getIdjob() != null) ? $j->getIdjob() : '',
						'idcmd' => ($j->getIfkquote()->getId() != null) ? $j->getIfkquote()->getId() : '',
						'date' => ($j->getDate() != null) ? $j->getDate()->format('d-m-Y') : '---',
						'wtp' => ($j->getNumwtp() != null) ? $j->getNumwtp() : '',
						'roductref' => ($j->getProductref() != null) ? $j->getProductref() : '',
						'jobnumber' => ($j->getJobnumber() != null) ? $j->getJobnumber() : '',
						'linkdevis' => $linkDevis,
						'titre' => ($j->getTitle() != null) ? $j->getTitle() : '',
						'qte' => ($j->getQuantity() != null) ? $j->getQuantity() : '',
						'fab' => $fab,
						'currency' => $currency,
						'price' => ($j->getPrice() != null) ? $j->getPrice() : '',
						'pricecommision' => ($j->getPricecommission() != null) ? $j->getPricecommission() : '',
						'pricepao' => ($j->getPricepao() != null) ? $j->getPricepao() : '',
						'pricefournisseur' => $pf,
						'idcustomer' => ($customer->getIdcustomer() != null) ? $customer->getIdcustomer() : '',
						'namecustomer' => ($customer->getNamecustomer() != null) ? $customer->getNamecustomer() : '',
						'intraprintcode' => ($customer->getIntraprintcode() != null) ? $customer->getIntraprintcode() : '',
						'fnamecontact' => ($contact->getFirstname() != null) ? $contact->getFirstname() : '',
						'lnamecontact' => ($contact->getLastname() != null) ? $contact->getLastname() : '',
						'emailcontact' => ($contact->getEmailcontact() != null) ? $contact->getEmailcontact() : '',
						'phonecontact' => ($contact->getPhone() != null) ? $contact->getPhone() : '',
						'mobilecontact' => ($contact->getMobile() != null) ? $contact->getMobile() : '',
						'typefrs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getTypefrs() : '',
						'codefrs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getCode() : '',
						'frs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getName() : '',
						'deviseur' => $deviseur,
						'states' => ($j->getJobstatesid() != null) ? $j->getJobstatesid()->getNamestate() : '',
						'datebat' => ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : '---',
						'livraison' => ($j->getDeliveryDate() != null) ? $j->getDeliveryDate()->format('d-m-Y') : '---',
						'statutcde' => ($j->getJobstatusid() != null) ? $j->getJobstatusid()->getNamestatus() : '',
						'product' => ($j->getProduct() != null) ? $j->getProduct() : '',
						"type" => "commande"
					);

					$dateBat = ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : '';

					if ($j->getJobstatusid() != null) {
						if ($j->getJobstatusid()->getCode() == 'WORK_IN_PROGRESS') {
							$status = $j->getJobstatusid()->getNamestatus();
						} elseif ($j->getJobstatusid()->getCode() == 'DELIVERED_NOT_INVOICED') {
							$status = $j->getJobstatusid()->getNamestatus();
						} elseif ($j->getJobstatusid()->getCode() == 'INVOICED') {
							$status = $j->getJobstatusid()->getNamestatus();
						} elseif ($j->getJobstatusid()->getCode() == 'DISPATCH') {
							$status = $j->getJobstatusid()->getNamestatus();
						} elseif ($j->getJobstatusid()->getCode() == 'PRE_IN_PROGRESS') {
							$status = $j->getJobstatusid()->getNamestatus();
						} elseif ($j->getJobstatusid()->getCode() == 'CANCELLED') {
							$status = $j->getJobstatusid()->getNamestatus();
						} else {
							$status = $j->getJobstatusid()->getNamestatus();
						}
					}

					if ($j->getJobstatesid() != NULL) {
						if ($j->getJobstatesid()->getCode() == 'BAT_AEL') {
							$states = $j->getJobstatesid()->getNamestate();
						} elseif ($j->getJobstatesid()->getCode() == 'BAT_VAL') {
							$states = $j->getJobstatesid()->getNamestate();
						} elseif ($j->getJobstatesid()->getCode() == 'BAT_ENV') {
							$states = $j->getJobstatesid()->getNamestate();
						} elseif ($j->getJobstatesid()->getCode() == 'BAT_RET') {
							$states = $j->getJobstatesid()->getNamestate();
						} elseif ($j->getJobstatesid()->getCode() == 'BAT_TRT') {
							$states = $j->getJobstatesid()->getNamestate();
						}
					}

					//livraison prévisionnel
					$dateLiv = '';
					if ($j->getExpeditionprevuedate() != null) {
						if ((new \DateTime())->diff($j->getExpeditionprevuedate())->format('%R%a days') > 0)
							$dateLiv = $j->getExpeditionprevuedate()->format('d-m-Y');
					}
				}
			}
		}

		$resultsajax = array(
			"result" => $tabjson
		);

		echo json_encode($resultsajax);
		exit();
	}

	public function detailsfollowsourcecommandesAction()
	{
		$qb = $this->getEntityManager()->createQueryBuilder();
		$request = $this->getRequest();
		$config = $this->getServiceLocator()->get('config');
		$limit = 0;
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$mediapdf = null;
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$isFiche = 0;

		if ($request->isPost()) {
			$filtre = $request->getPost();

			if (isset($filtre['TYPE_OPERATION']) && $filtre['TYPE_OPERATION'] == "filtre") {

				$num_cmd = $filtre['FILTER_NUM_COMMANDE'];

				// Cherche plage date de validation
				$date_debut = (isset($filtre['FILTRE_DATE_DU']) && !empty($filtre['FILTRE_DATE_DU'])) ? $filtre['FILTRE_DATE_DU'] : null;
				$date_fin = (isset($filtre['FILTRE_DATE_AU']) && !empty($filtre['FILTRE_DATE_AU'])) ? $filtre['FILTRE_DATE_AU'] : null;
				$date_debut_exp = (isset($filtre['FILTRE_DATE_EXP_DU']) && !empty($filtre['FILTRE_DATE_EXP_DU'])) ? $filtre['FILTRE_DATE_EXP_DU'] : null;
				$date_fin_exp = (isset($filtre['FILTRE_DATE_EXP_AU']) && !empty($filtre['FILTRE_DATE_EXP_AU'])) ? $filtre['FILTRE_DATE_EXP_AU'] : null;
				$array_ids_cmds = array();
				if ($date_debut_exp != null && $date_fin_exp != null) {
					$dD = new \DateTime($date_debut_exp);
					$dF = new \DateTime($date_fin_exp);

					$date_debut_exp = $dD->format('Y-m-d 00:00:00');
					$date_fin_exp = $dF->format('Y-m-d 23:59:59');
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.expeditionprevuedate >= :dateDebut')
						->andWhere('c.expeditionprevuedate <= :dateFin')->setParameter('dateDebut', $date_debut_exp)->setParameter('dateFin', $date_fin_exp)->andWhere('j.idjob = :id')->setParameter('id', $filtre['id']);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}

				if ($date_debut != null && $date_fin != null) {
					$dD = new \DateTime($date_debut);
					$dF = new \DateTime($date_fin);

					$date_debut = $dD->format('Y-m-d');
					$date_fin = $dF->format('Y-m-d');
					$qbcv = $this->getEntityManager()->createQueryBuilder();
					$qbcv->select('c.idjob')->from('Admin\Entity\Job', 'c')->where('c.date >= :dateDebut')->andWhere('c.date <= :dateFin')
						->setParameter('dateDebut', $date_debut)->setParameter('dateFin', $date_fin)->andWhere('j.idjob = :id')->setParameter('id', $filtre['id']);
					$query_cmdsv = $qbcv->getQuery();
					$array_cmds = $query_cmdsv->getResult();

					if (count($array_cmds) > 0) {
						foreach ($array_cmds as $c) {
							$array_ids_cmds[] = $c['idjob'];
						}
					}
				}

				// cherchre par Client
				$id_client_searched = null;
				if (isset($filtre['FILTER_CLIENT']) && !empty($filtre['FILTER_CLIENT'])) {
					$id_client_searched = $filtre['FILTER_CLIENT'];
				}
				// cherchre par Fournisseur
				$id_Fournisseur_searched = null;
				if (isset($filtre['FILTER_CODE_FOURNISSEUR']) && !empty($filtre['FILTER_CODE_FOURNISSEUR'])) {

					$id_Fournisseur_searched = $filtre['FILTER_CODE_FOURNISSEUR'];
				}
				// Recherche global
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.customerid IS NOT NULL')->andWhere('j.idjob = :id')->setParameter('id', $filtre['id']);

				if ($num_cmd != '') {
					$qb->andWhere('j.jobnumber like :jobnumberid')->setParameter('jobnumberid', $num_cmd);
				}
				if (count($array_ids_cmds) > 0) {
					$qb->andWhere('j.idjob IN (:ids)')->setParameter('ids', $array_ids_cmds);
				}
				if ($id_client_searched != null) {
					$qb->andWhere('j.customerid LIKE :customerids')->setParameter('customerids', $id_client_searched);
				}
				if ($id_Fournisseur_searched != null) {
					$qb->andWhere('j.idfksupplier = :idfksupplieri')->setParameter('idfksupplieri', $id_Fournisseur_searched);
				}
				if (isset($filtre['FILTER_ETAT_BAT']) && !empty($filtre['FILTER_ETAT_BAT'])) {
					$qb->andWhere('j.jobstatesid = :FILTER_ETAT_BAT')->setParameter('FILTER_ETAT_BAT', $filtre['FILTER_ETAT_BAT']);
				}
				if (isset($filtre['FILTER_ETAT_COMMANDE']) && !empty($filtre['FILTER_ETAT_COMMANDE'])) {
					if ($filtre['FILTER_ETAT_COMMANDE'][0] == 'priseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 1);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} elseif ($filtre['FILTER_ETAT_COMMANDE'][0] == 'nonPriseEnCharge') {
						$qb->andWhere('j.priseencharge = :priseencharge')->setParameter('priseencharge', 0);
						$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);//en production
					} else {
						$qb->andWhere('j.jobstatusid IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', $filtre['FILTER_ETAT_COMMANDE']);
					}
				}
				if (isset($filtre['retardExpedition']) && !empty($filtre['retardExpedition'])) {
					$qb->andWhere('j.expeditionprevuedate <= :TODAY or j.departuredate <= :TODAY')->setParameter('TODAY', (new \DateTime())->format('Y-m-d 23:59:59'));
					$qb->andWhere('j.jobstatusid = :jobstatus')->setParameter('jobstatus', 6);
				}
				$codeCommercial = 0;
				$codeCommercial = (isset($filtre['FILTER_COMMERCIAL']) && !empty($filtre['FILTER_COMMERCIAL'])) ? $filtre['FILTER_COMMERCIAL'] : 0;

				if ($codeCommercial == "TOUT") {
					$codeCommercial = 0;
				}
				if ($codeCommercial > 0) {
					$qb->andWhere('j.commercialcode = :commercialcodea')->setParameter('commercialcodea', $codeCommercial);
				}
			}

			if (isset($filtre['IS_FICHE']) && !empty($filtre['IS_FICHE'])) {
				$isFiche = $filtre['IS_FICHE'];
			}
		} else {
			$limit = 50;
			$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.idjob = :id')->setParameter('id', $filtre['id']);
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
			$limit = 0;
			if ($loggedUser->getIdcustomer() != null) {
				$qb->andWhere('j.customerid = :customerid')->setParameter('customerid', $loggedUser->getIdcustomer());
			}
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
			$qb->andWhere('j.idfksupplier = :fournisseurid')->setParameter('fournisseurid', $loggedUser->getIdfksupplier());
			$qb->orderBy('j.jobstatusid', 'DESC')->addOrderBy('j.priseencharge', 'ASC')->addOrderBy('j.expeditionprevuedate', 'ASC');
			if (!isset($filtre)) {
				$limit = 0;
				$qb->andWhere('j.jobstatusid NOT IN (:FILTER_ETAT_COMMANDE)')->setParameter('FILTER_ETAT_COMMANDE', [7, 4, 3]);
			}
		}

		if (isset($loggedUser) && $loggedUser->getRankuser() == 5 && $isFiche == 0) {
			if ($loggedUser->getRepresentativecode() != null) {
				$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
			}
		}

		$qb->andWhere('j.isactiveCmd = 1');
		if ($limit > 0)
			$qb->setMaxResults($limit);
		$qb->addOrderBy('j.jobnumber', 'DESC');
		$jobs = $qb->getQuery()->getResult();
		$tabjson = array();

		if (count($jobs) > 0) {
			foreach ($jobs as $j) {
				if ($j->getIfkquote() != null) {
					$linkDevis = $j->getIfkquote()->getQuotenumber();
				}

				$fab = count(explode(' ', $j->getFabname())) > 1 ? explode(' ', $j->getFabname())[1] : $j->getFabname();
				$currency = $admin_tools->getCurrencyById($j->getCurrencyId());
				$pf = ($j->getPricefournisseur() > 0) ? $j->getPricefournisseur() : '0.00';

				if (isset($loggedUser) && $loggedUser->getRankuser() != 0) {

					if ($j->getCustomerid() != null && $j->getCustomerid() > 0) {
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
					}

					if ($customer != null) {

						$customer->getIdcustomer();

						if ($j->getContactsid() > 0) {
							$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
						}
					}

					$deviseur = '';
					if ($j->getIfkquote() != null) {
						$q = $j->getIfkquote();

						if ($q->getIdfkuser() > 0) {
							$deviseur = $admin_tools->getNameUser($q->getIdfkuser());
						}
					}

					$tabjson[] = array(
						'idjob' => ($j->getIdjob() != null) ? $j->getIdjob() : '',
						'idcmd' => ($j->getIfkquote()->getId() != null) ? $j->getIfkquote()->getId() : '',
						'date' => ($j->getDate() != null) ? $j->getDate()->format('d-m-Y') : '',
						'wtp' => ($j->getNumwtp() != null) ? $j->getNumwtp() : '',
						'roductref' => ($j->getProductref() != null) ? $j->getProductref() : '',
						'jobnumber' => ($j->getJobnumber() != null) ? $j->getJobnumber() : '',
						'linkdevis' => $linkDevis,
						'titre' => ($j->getTitle() != null) ? $j->getTitle() : '',
						'qte' => ($j->getQuantity() != null) ? $j->getQuantity() : '',
						'fab' => $fab,
						'currency' => $currency,
						'price' => ($j->getPrice() != null) ? $j->getPrice() : '',
						'pricecommision' => ($j->getPricecommission() != null) ? $j->getPricecommission() : '',
						'pricepao' => ($j->getPricepao() != null) ? $j->getPricepao() : '',
						'pricefournisseur' => $pf,
						'idcustomer' => ($customer->getIdcustomer() != null) ? $customer->getIdcustomer() : '',
						'namecustomer' => ($customer->getNamecustomer() != null) ? $customer->getNamecustomer() : '',
						'intraprintcode' => ($customer->getIntraprintcode() != null) ? $customer->getIntraprintcode() : '',
						'fnamecontact' => ($contact->getFirstname() != null) ? $contact->getFirstname() : '',
						'lnamecontact' => ($contact->getLastname() != null) ? $contact->getLastname() : '',
						'emailcontact' => ($contact->getEmailcontact() != null) ? $contact->getEmailcontact() : '',
						'phonecontact' => ($contact->getPhone() != null) ? $contact->getPhone() : '',
						'mobilecontact' => ($contact->getMobile() != null) ? $contact->getMobile() : '',
						'typefrs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getTypefrs() : '',
						'codefrs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getCode() : '',
						'frs' => ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getName() : '',
						'deviseur' => $deviseur,
						'states' => ($j->getJobstatesid() != null) ? $j->getJobstatesid()->getNamestate() : '',
						'datebat' => ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : '',
						'livraison' => ($j->getDeliveryDate() != null) ? $j->getDeliveryDate()->format('d-m-Y') : '',
						'statutcde' => ($j->getJobstatusid() != null) ? $j->getJobstatusid()->getNamestatus() : '',
						'product' => ($j->getProduct() != null) ? $j->getProduct() : '',
					);
				}
			}
		}

		$resultsajax = array(
			"result" => $tabjson
		);

		echo json_encode($resultsajax);
		exit();
	}

	public function clientscommandeAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		if (
			!in_array($loggedUser->getRankuser(), array(
				3,
				5,
				6
			))
		) {
			$this->getResponse()->setStatusCode(404);
			return;
		}

		//Date de début du systeme MYHD
		$dateInitialSystem = new \DateTime('2018-05-01');
		$dateNow = new \DateTime();

		return new ViewModel(array(
			'dateInitialSystem' => $dateInitialSystem,
			'dateNow' => $dateNow,
		));
	}

	public function sourceDtclientcommandesAction()
	{
		$admin_tools = $this->AdminTools();
		$tools = $this->StatistiquesTools();
		$limit = 200;

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('j')->from('Admin\Entity\Job', 'j');

		$date_first = $date_last = null;

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			if (isset($data_posted['search_value']) && !empty($data_posted['search_value'])) {
				// RECHERCHE PAR CLIENT
				$ids_customers = array();
				$ids_customers = $admin_tools->getIdsCustomersByValue($data_posted['search_value']);
				$qb->orWhere('j.customerid IN (:ids_customers)')->setParameter('ids_customers', $ids_customers);
			}

			//Date to date
			if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
				$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');
			}


			// Export
			if (isset($data_posted['EXPORT']) && !empty($data_posted['EXPORT'])) {
				if ($data_posted['EXPORT'] == 1) {
					$df1 = $dl1 = null;
					$stringDatePeriod = null;
					if (isset($data_posted['EXPORT_DATE_RANGE_FROM']) && isset($data_posted['EXPORT_DATE_RANGE_TO'])) {
						$d1 = new \DateTime($data_posted['EXPORT_DATE_RANGE_FROM']);
						$d2 = new \DateTime($data_posted['EXPORT_DATE_RANGE_TO']);
						$df1 = $d1->format('Y-m-d');
						$dl1 = $d2->format('Y-m-d');
						$stringDatePeriod = $d1->format('d-m-Y') . ' AU ' . $d2->format('d-m-Y');
					}

					$headerXls = array();
					$headerXls[] = 'CLIENT';
					$headerXls[] = 'NB DEVIS';
					$headerXls[] = 'NB COMMANDES';
					$headerXls[] = 'CA MYHD';
					$headerXls[] = 'CA CMD';
					$headerXls[] = 'CA FACTURATION';
					$headerXls[] = 'CAHRGE D\'AFFAIRE';

					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('j')->from('Admin\Entity\Job', 'j');
					if (isset($df1) && isset($dl1)) {
						//error_log('Export : '.$df1.' ================> '.$dl1);
						$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $df1)->setParameter('last', $dl1);
					}
					$qb->andWhere('j.isactiveCmd = 1')
						->andWhere('j.jobstatusid != 7')
						->groupBy('j.customerid')->orderBy('j.idjob', 'DESC');

					$tab_liste_jobs = $qb->getQuery()->getResult();

					if (count($tab_liste_jobs) > 0) {
						$totalCaMyhd = $totalCaCmd = $totalCaFact = 0;

						if (isset($stringDatePeriod) && !empty($stringDatePeriod)) {
							$arrayBodyXls = array();
							$arrayBodyXls[] = 'DATE DU : ' . $stringDatePeriod;
							$arrayBodyXls[] = '--';
							$arrayBodyXls[] = '--';
							$arrayBodyXls[] = '--';
							$arrayBodyXls[] = '--';
							$arrayBodyXls[] = '--';
							$arrayBodyXls[] = '--';

							$bodyXls[] = $arrayBodyXls;
						}

						foreach ($tab_liste_jobs as $j) {


							$stats = $admin_tools->getStatsCommandesByIdClient($j->getCustomerid(), $df1, $dl1);
							$newStats = $tools->get_commandes_stats_by_client($j->getCustomerid(), $df1, $dl1);


							$tabR = $admin_tools->getRepresentativeCodeByIdclient($j->getCustomerid());
							$rep = '';
							if (count($tabR) > 0) {
								if ($tabR[0] && $tabR[1]) {
									$rep = $tabR[1] . ' (' . $tabR[0] . ')';
								}
							}

							$client = $admin_tools->getNameCustomer($j->getCustomerid());
							$nbDevis = $stats['NB_DEVIS'];
							$nbCmds = $newStats['NB_CMD'];

							$caMyhd = $newStats['CA_MYHD'];
							$totalCaMyhd += $caMyhd;
							$caCmd = $newStats['M_CMD'];
							$totalCaCmd += $caCmd;
							$caMyhdFacturation = $newStats['CA_MYHD_FACTURATION'];
							$totalCaFact += $caMyhdFacturation;

							$arrayBodyXls = array();

							$arrayBodyXls[] = $client;
							$arrayBodyXls[] = $nbDevis;
							$arrayBodyXls[] = $nbCmds;
							$arrayBodyXls[] = $caMyhd;
							$arrayBodyXls[] = $caCmd;
							$arrayBodyXls[] = $caMyhdFacturation;
							$arrayBodyXls[] = $rep;

							$bodyXls[] = $arrayBodyXls;
						}

						$arrayBodyXls = array();

						$arrayBodyXls[] = '';
						$arrayBodyXls[] = '';
						$arrayBodyXls[] = 'TOTAL :';
						$arrayBodyXls[] = $totalCaMyhd;
						$arrayBodyXls[] = $totalCaCmd;
						$arrayBodyXls[] = $totalCaFact;
						$arrayBodyXls[] = '';



						$bodyXls[] = $arrayBodyXls;

						if (count($bodyXls) > 0) {
							$admin_tools->getExportXls($headerXls, $bodyXls);
						}
					}

					$response = array(
						'success' => true
					);
					return new JsonModel($response);
					exit();
				}
			}



		}

		if (isset($date_first) && isset($date_last)) {
			$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}

		$qb->andWhere('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid != 7')
			->groupBy('j.customerid')->orderBy('j.idjob', 'DESC')->setMaxResults($limit);

		$commande = $qb->getQuery()->getResult();

		$tabjson = array();
		if (count($commande) > 0) {
			foreach ($commande as $j) {

				// $q=new HdQuote();
				$tabvalues = array();
				// <th width="10"></th>
				$tabvalues[] = '<span class="row-details row-details-close" dataid="' . $j->getCustomerid() . '" id="' . $j->getCustomerid() . '"></span>';
				// <th>ID</th>
				$tabvalues[] = $j->getCustomerid();
				$stats = $admin_tools->getStatsCommandesByIdClient($j->getCustomerid(), $date_first, $date_last);

				$newStats = $tools->get_commandes_stats_by_client($j->getCustomerid(), $date_first, $date_last);

				// <th>Client</th>
				$btn_show_fiche_client = ' <a target="_blank" href="/fiche_client/' . $j->getCustomerid() . '" data-toggle="tooltip" title="Afficher la fiche client" class="btn btn-xs blue"><i class="fa fa-external-link"></i> fiche</a>';


				$tabR = $admin_tools->getRepresentativeCodeByIdclient($j->getCustomerid());
				$rep = '';
				if (count($tabR) > 0) {
					if ($tabR[0] && $tabR[1]) {
						$rep = '<p><span class="badge badge-primary">' . $tabR[1] . ' ' . $tabR[0] . '<span></p>';
					}
				}

				$tabvalues[] = $admin_tools->getNameCustomer($j->getCustomerid()) . $btn_show_fiche_client . $rep;

				// <th>Nombre devis</th>
				$tabvalues[] = '<span class="label label-primary">' . $stats['NB_DEVIS'] . '</span>';
				// <th>Nombre Commande</th>

				$tabvalues[] = '<span class="label label-primary">' . $newStats['NB_CMD'] . '</span>';
				// <th>Ca Myhd (&euro;)</th>
				$tabvalues[] = '<span class="label label-success">' . $newStats['CA_MYHD'] . ' €</span>';
				// <th>Ca CMD (&euro;)</th>
				$tabvalues[] = '<span class="label label-primary">' . $newStats['M_CMD'] . ' €</span>';
				// <th>Ca facturation (&euro;)</th>
				$tabvalues[] = '<span class="label label-success">' . $newStats['CA_MYHD_FACTURATION'] . ' €</span>';
				// <th>Total prix validé (&euro;)</th>
				//$tabvalues [] = '<span class="label label-success">' . $stats ['TOTAL_PRIX_VALIDE'] . ' €</span>';
				// <th></th>

				$spanNbCOMMANDE_ACHD = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . $stats['NB_COMMANDE_ACHD'] . '</span>';
				$spanNbCOMMANDE_EC = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Enregistré') . '">' . $stats['NB_COMMANDE_EC'] . '</span>';
				$spanNbCOMMANDE_EP = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Enregistré') . '">' . $stats['NB_COMMANDE_EP'] . '</span>';
				$spanNbCOMMANDE_EX = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . $stats['NB_COMMANDE_EX'] . '</span>';
				$spanNbCOMMANDE_LV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . $stats['NB_COMMANDE_LV'] . '</span>';
				$spanNbCOMMANDE_TR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . $stats['NB_COMMANDE_TR'] . '</span>';

				$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
						<tbody>
							<tr><td>A prendre en charge</td><td>En cours</td><td>En production</td><td>Expédié</td><td>Livré</td><td>Terminé</td></tr>
							<tr><td>' . $spanNbCOMMANDE_ACHD . '</td><td>' . $spanNbCOMMANDE_EC . '</td><td>' . $spanNbCOMMANDE_EP . '</td>
                                <td>' . $spanNbCOMMANDE_EX . '</td><td>' . $spanNbCOMMANDE_LV . '</td><td>' . $spanNbCOMMANDE_TR . '</td></tr>
						</tbody>
						</table>';
				$tabvalues[] = $spanInfos;

				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function formcommande2Action()
	{
		$elements = array();
		$typeproduit = null;
		$quantiteadress = null;
		$quantitenoassocier = null;
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();

		$idNotifUser = (isset($_GET["n"])) ? $_GET["n"] : 0;
		if ($idNotifUser > 0) {
			$admin_tools->MarquerNotifUserLu($idNotifUser);
		}

		$job = null;
		$TAB_PAPERS = array();
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			if (isset($job)) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $job->getIdjob());
				$elements = $qb->getQuery()->getResult();

				if (count($elements) > 0) {
					foreach ($elements as $e) {
						// $e=new HdElementsJob();
						if ($e->getTxtsupport() == "AUTRE") {
							$TAB_PAPERS[$e->getId()] = $e->getTxtautresupport();
						} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
							$TAB_PAPERS[$e->getId()] = $admin_tools->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
						} else {
							$TAB_PAPERS[$e->getId()] = $e->getTxtelementdescription();
						}
					}
				}
				if ($job->getIfkquote() != null) {

					if ($job->getIfkquote()->getIdfkfamilyproduct() > 0) {
						$typeproduit = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $job->getIfkquote()->getIdfkfamilyproduct());
					}
					$dh = new HdCommandeHasAdresseLivraison();
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idCommande = :idCommande')->setParameter('idCommande', $job->getIdjob());
					$adressescmd = $qb->getQuery()->getResult();
					if (count($adressescmd) > 0) {
						$quantiteadress = 0;
						foreach ($adressescmd as $dh) {
							$quantiteadress += $dh->getQuantite();
						}
					}
					$quantitenoassocier = $job->getQuantity() - $job->getQuantiteExpedieJob();
				}
			}
		}

		return new ViewModel(array(
			'job' => $job,
			'elements' => $elements,
			'typeproduit' => $typeproduit,
			'loggedUser' => $loggedUser,
			'quantiteadress' => $quantiteadress,
			'quantitenoassocier' => $quantitenoassocier,
			'TAB_PAPERS' => $TAB_PAPERS
		));
	}

	public function formcommandeAction()
	{
		$elements = array();
		$nbrcomment = 0;
		$typeproduit = null;
		$quantiteadress = null;
		$isreadycomment = null;
		$isready_document = null;
		$quantitenoassocier = null;
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");
		$idNotifUser = (isset($_GET["n"])) ? $_GET["n"] : 0;
		if ($idNotifUser > 0) {
			$admin_tools->MarquerNotifUserLu($idNotifUser);
		}

		$job = $hrefEditDevis = null;
		$TAB_PAPERS = array();
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			//$dt=$admin_tools->getDateExpeditionJob($idjob);
			//error_log(print_r($dt,true));

			if (
				!in_array($loggedUser->getRankuser(), array(
					3,
					5,
					6
				))
			) {

				if (($loggedUser->getRankuser() == 0 && $loggedUser->getIdcustomer() != $job->getCustomerid()) || ($loggedUser->getRankuser() == 11 && $loggedUser->getIdfksupplier() != $job->getIdfksupplier()->getId())) {
					$this->getResponse()->setStatusCode(404);
					return;
				}

				//
			}

			if (isset($job)) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $job->getIdjob());
				$elements = $qb->getQuery()->getResult();

				if (count($elements) > 0) {
					foreach ($elements as $e) {
						// $e=new HdElementsJob();
						if ($e->getTxtsupport() == "AUTRE") {
							$TAB_PAPERS[$e->getId()] = $e->getTxtautresupport();
						} elseif ($e->getTxtsupport() > 0 && $e->getTxtgrammage()) {
							$TAB_PAPERS[$e->getId()] = $admin_tools->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
						} else {
							$TAB_PAPERS[$e->getId()] = $e->getTxtelementdescription();
						}
					}
				}
				if ($job->getIfkquote() != null) {

					if ($job->getIfkquote()->getIdfkfamilyproduct() > 0) {
						$typeproduit = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $job->getIfkquote()->getIdfkfamilyproduct());
					}
					$dh = new HdCommandeHasAdresseLivraison();
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idCommande = :idCommande')->setParameter('idCommande', $job->getIdjob());
					$adressescmd = $qb->getQuery()->getResult();
					if (count($adressescmd) > 0) {
						$quantiteadress = 0;
						foreach ($adressescmd as $dh) {
							$quantiteadress += $dh->getQuantite();
						}
					}
					$quantitenoassocier = $job->getQuantity() - $job->getQuantiteExpedieJob();

					//
					$idProductQuote = ($job->getIfkquote()->getIdproductquote() != null) ? $job->getIfkquote()->getIdproductquote() : 0;
					$hrefEditDevis = "/edit_devis/" . $job->getIfkquote()->getId();
					if ($idProductQuote > 0) {
						$hrefEditDevis = "/edit_devis2/" . $job->getIfkquote()->getId() . "/" . $idProductQuote;
					}


				}
				$currency = '';
				if ($job != null) {
					$isadmin = 0;
					$isfrs = 0;
					$isclient = 0;
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')->from('Admin\Entity\Comment', 'c')->where('c.idjob = :idCommande')->setParameter('idCommande', $job->getIdjob());
					// admin
					if (
						isset($loggedUser) && (in_array($loggedUser->getRankuser(), array(
							3,
							5,
							6,
							7,
							1
						)))
					) {
						$qb->andwhere('c.isreadyadmin = 1');
						$isadmin = 1;
					}
					// frs
					if (isset($loggedUser) && ($loggedUser->getRankuser() == 11)) {
						$qb->andwhere('c.isreadyfrs = 1');
						$isfrs = 1;
					}
					// client
					if (isset($loggedUser) && ($loggedUser->getRankuser() == 0)) {
						$qb->andwhere('c.isreadyclient = 1');
						$isclient = 1;
					}
					$Comments = $qb->getQuery()->getResult();
					// var_dump($Comments);
					if (count($Comments) > 0) {
						$isreadycomment = 1;
						$nbrcomment = count($Comments);
						foreach ($Comments as $cmt) {
							$data_comment = array();
							if (
								isset($loggedUser) && (in_array($loggedUser->getRankuser(), array(
									3,
									5,
									6,
									7,
									1
								)))
							) {
								$data_comment = array(
									"ID" => $cmt->getIdcomment(),
									"COMMENT_isready_admin" => ($isadmin) ? 0 : ""
								);
							}
							if (isset($loggedUser) && ($loggedUser->getRankuser() == 0)) {
								$data_comment = array(
									"ID" => $cmt->getIdcomment(),
									"COMMENT_readyclient" => ($isclient) ? 0 : ""
								);
							}
							if (isset($loggedUser) && ($loggedUser->getRankuser() == 11)) {
								$data_comment = array(
									"ID" => $cmt->getIdcomment(),
									"COMMENT_readyfrs" => ($isfrs) ? 0 : ""
								);
							}

							$tools_id_comment = $admin_tools->manageComment($data_comment);
						}
					}
					$currency = $admin_tools->getCurrencyById($job->getCurrencyId());
				}
			}
		}

		return new ViewModel(array(
			'job' => $job,
			'elements' => $elements,
			'typeproduit' => $typeproduit,
			'loggedUser' => $loggedUser,
			'quantiteadress' => $quantiteadress,
			'quantitenoassocier' => $quantitenoassocier,
			'TAB_PAPERS' => $TAB_PAPERS,
			'currency' => $currency,
			'isreadycomment' => $isreadycomment,
			'isready_document' => $isready_document,
			'nbrcomment' => $nbrcomment,
			'hrefEditDevis' => $hrefEditDevis
		));
	}

	public function updatecommentaireAction()
	{
		$success = false;
		$admin_tools = $this->AdminTools();
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$idprofel = (int) $this->getEvent()->getRouteMatch()->getParam('idprofile');
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
			if ($job != null) {
				$isadmin = 0;
				$isfrs = 0;
				$isclient = 0;
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('c')->from('Admin\Entity\Comment', 'c')->where('c.idjob = :idCommande')->setParameter('idCommande', $job->getIdjob());
				// admin
				if (
					(in_array($idprofel, array(
						3,
						5,
						6,
						7,
						1
					)))
				) {
					$qb->andwhere('c.isreadyadmin = 1');
					$isadmin = 1;
				}
				// frs
				if (($idprofel == 11)) {
					$qb->andwhere('c.isreadyfrs = 1');
					$isfrs = 1;
				}
				// client
				if (($idprofel == 0)) {
					$qb->andwhere('c.isreadyclient = 1');
					$isclient = 1;
				}
				$Comments = $qb->getQuery()->getResult();
				// var_dump($Comments);
				if (count($Comments) > 0) {
					$isreadycomment = 1;
					$nbrcomment = count($Comments);
					foreach ($Comments as $cmt) {
						$data_comment = array();
						if (
							(in_array($idprofel, array(
								3,
								5,
								6,
								7,
								1
							)))
						) {
							$data_comment = array(
								"ID" => $cmt->getIdcomment(),
								"COMMENT_isready_admin" => ($isadmin) ? 0 : ""
							);
						}
						if (($idprofel == 0)) {
							$data_comment = array(
								"ID" => $cmt->getIdcomment(),
								"COMMENT_readyclient" => ($isclient) ? 0 : ""
							);
						}
						if (($idprofel == 11)) {
							$data_comment = array(
								"ID" => $cmt->getIdcomment(),
								"COMMENT_readyfrs" => ($isfrs) ? 0 : ""
							);
						}

						$tools_id_comment = $admin_tools->manageComment($data_comment);
					}
					$success = true;
				}
			}
		}
		$response = array(
			'success' => $success
		);

		echo json_encode($response);
		exit();
	}

	public function formlivraisonAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		return new ViewModel(array(
			'loggedUser' => $loggedUser
		));
	}

	public function bonspreparationsAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		return new ViewModel(array(
			'loggedUser' => $loggedUser
		));
	}

	public function formclientsAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		if (
			!in_array($loggedUser->getRankuser(), array(
				3,
				5,
				6
			))
		) {
			$this->getResponse()->setStatusCode(404);
			return;
		}
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'r'
		))->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1');
		$reps = $qb->getQuery()->getResult();
		$qbd = $this->getEntityManager()->createQueryBuilder();
		$qbd->select('c')->from('Admin\Entity\Customer', 'c')->groupBy('c.secteur');
		$das = $qbd->getQuery()->getResult();
		return new ViewModel(array(
			'loggedUser' => $loggedUser,
			'rep' => $reps,
			'das' => $das
		));
	}

	public function formcontactsAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		if (
			!in_array($loggedUser->getRankuser(), array(
				3,
				5,
				6
			))
		) {
			$this->getResponse()->setStatusCode(404);
			return;
		}
		return new ViewModel(array(
			'loggedUser' => $loggedUser
		));
	}

	public function getFormAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$viewModel = new ViewModel();
		$tabjson = null;
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = $this->getEvent()->getRouteMatch()->getParam('type');

		if ($loggedUser != NULL && $type == 'dt_comment_liste') {
			$config = $this->getServiceLocator()->get('config');
			$dev1_mail = $config['mail_config']['dev1_mail'];
			$dev2_mail = $config['mail_config']['dev2_mail'];
			$dev3_mail = $config['mail_config']['dev3_mail'];

			$qb = $this->getEntityManager()->createQueryBuilder();
			// $qb->select ( 'h' )->from ( 'Admin\Entity\HdHistoryMail', 'h' )->orderBy ( 'h.sendDate', 'DESC' )->setMaxResults( 7000 );
			$qb->select('c')->from('Admin\Entity\Comment', 'c')->orderBy('c.datecomment', 'DESC')->setMaxResults(7000);
			if (isset($loggedUser) && $loggedUser->getRankuser() == 5) {
				// var_dump($filtre ['FILTER_CODE_FOURNISSEUR']);
				/*
				 * if ($loggedUser->getRepresentativecode() != null) {
				 * $qbj = $this->getEntityManager ()->createQueryBuilder ();
				 * $qbj->select ( 'j.idjob' )->from ( 'Admin\Entity\Job', 'j' )->orderBy ( 'j.idjob', 'DESC' )->setMaxResults( 200 );
				 * $qbj->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
				 * $jobs = $qbj->getQuery ()->getResult ();
				 * $qb->Where ( 'h.idJob IN (:jobs)' )->setParameter('jobs', $jobs);
				 *
				 * $qbq = $this->getEntityManager ()->createQueryBuilder ();
				 * $qbq->select ( 'q.id' )->from ( 'Admin\Entity\HdQuote', 'q' )->orderBy ( 'q.id', 'DESC' )->setMaxResults( 200 );
				 * $qbq->andWhere('q.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
				 * $quotes = $qbq->getQuery ()->getResult ();
				 * // var_dump($jobs,$quotes);exit;
				 * }
				 */
				// $qb->leftJoin(
				// 'Admin\Entity\Job','j',
				// \Doctrine\ORM\Query\Expr\Join::WITH,
				// 'h.idJob = j.idjob'
				// )->Where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $loggedUser->getRepresentativecode());
				// $qb->leftJoin(
				// 'Admin\Entity\HdQuote','q',
				// \Doctrine\ORM\Query\Expr\Join::WITH,
				// 'h.idDevis = q.id'
				// )->orWhere('q.commercialcode = :commercialcode2')->setParameter('commercialcode2', $loggedUser->getRepresentativecode());
			} else {
				$request = $this->getRequest();
				if ($request->isPost()) {
					$data = $request->getPost();
					// var_dump($data);exit;
					$str = '';
					foreach ($data as $k => $d) {
						// var_dump($k);
						if ($k == "client") {
							$str .= 'c.isclientcmt > 0 OR ';
							// $qb->orWhere ( 'h.idDevis > 0' );
						}
						// if($k == "commande"){
						// $str .= 'h.idJob > 0 OR h.idBat > 0 OR ';
						// // $qb->orWhere ( 'h.idJob > 0' )->orWhere ( 'h.idBat > 0' );
						// }
						// if($k == "facture"){
						// $str .= 'h.idFacture > 0 OR ';
						// // $qb->orWhere ( 'h.idFacture > 0' );
						// }
					}
					$str = substr($str, 0, -3);
					// var_dump($str);exit;
					if ($str != null) {
						$qb->andWhere($str);
					}
				}
			}
			$mails = $qb->getQuery()->getResult();
			$tabjson = [];
			if ($mails != null) {
				foreach ($mails as $m) {
					$tabvalues = array();
					$tabvalues[] = $m->getId();
					$tabvalues[] = $m->getSendDate()->format('d/m/Y H:i');
					if ($m->getSendState() == 1) {
						$etat = '<span class="label label-sm label-success">Envoyé</span>';
					} else {
						$etat = '<span class="label label-sm label-danger" title="' . $m->getSendError() . '">Erreur</span>';
					}
					$tabvalues[] = $etat;
					$tabvalues[] = $m->getTemplateName();
					$tabvalues[] = implode(explode(',', $m->getRecipientMail()), '; ');
					$tabvalues[] = $m->getSubject();
					$bcc = explode(',', $m->getBccMail());
					$bcc = array_diff($bcc, [
						$dev1_mail,
						$dev2_mail,
						$dev3_mail
					]);
					$tabvalues[] = implode($bcc, '; ');
					$tabvalues[] = $m->getFromMail();

					// $btn='<a onclick="deleteInvLigne(' . $m->getId () . ')" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
					// $tabvalues [] ='';//$btn;

					$tabjson[] = $tabvalues;
				}
			} else {
				if ($request->isPost()) {
					$tabjson = null;
				} else
					$tabjson = array();
			}

			die(json_encode([
				"aaData" => $tabjson
			]));
		}

		die(json_encode([
			"aaData" => $tabjson
		]));
	}

	public function sourcedatatablefilescommandeAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('type');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$cacheId = time();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idjob > 0) {
			if ($type == 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idjob)->orderBy('jb.idjobbat', 'DESC');

				$i = 0;
				$fichiers = $qb->getQuery()->getResult();

				if (count($fichiers) > 0) {
					foreach ($fichiers as $f) {

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('m')->from('Admin\Entity\Media', 'm')->where('m.id = :id')->andwhere('m.isProdfile = :type')->setParameter('id', $f->getIdmedia())->setParameter('type', $type)->orderBy('m.id', 'DESC');
						$medias = $qb->getQuery()->getResult();
						if (count($medias) > 0) {
							$media = $medias[0];
							$tabvalues = array();
							// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
							if ($i == 0) {
								$tabvalues[] = '';
							} else {
								$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $media->getId() . '" />';
							}
							// <th>Date</th>
							$tabvalues[] = ($media->getDate() != null) ? $media->getDate()->format('d-m-Y H:i:s') : '';
							// <th>NOM DE FICHIER</th>
							$spanNameFile = '<p>Fichier : <span class="label label-info">' . $media->getMedianamebat() . '</span></p>';
							$tabvalues[] = $spanNameFile;

							// <th>Version</th>
							$tabvalues[] = $f->getVersionbat();
							$btn_show = "";
							if ($i == 0) {

								if (isset($loggedUser) && ($loggedUser->getRankuser() == 3 || $loggedUser->getRankuser() == 6)) {
									$btn_show = '<button type="button" onclick="generatpriview(' . $media->getId() . ');" class="btn btn-primary btn-sm">
												 <i class="fa fa-refresh"></i> Regénerer prévisu</button>';
								}
							}
							$tabvalues[] = $btn_show;

							$tabjson[] = $tabvalues;
						}
						$i++;
					}
				}
			}
			if ($type == 1) {

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('m')->from('Admin\Entity\Media', 'm')->where('m.idjobs = :id')->andwhere('m.isProdfile = :type')->setParameter('type', $type)->setParameter('id', $idjob)->orderBy('m.id', 'DESC');
				$medias = $qb->getQuery()->getResult();
				if (count($medias) > 0) {
					foreach ($medias as $media) {
						// $media=$medias[0];
						$tabvalues = array();
						// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>

						$tabvalues[] = '';

						// <th>Date</th>
						$tabvalues[] = ($media->getDate() != null) ? $media->getDate()->format('d-m-Y H:i:s') : '';
						// <th>NOM DE FICHIER</th>
						$spanNameFile = '<p>Fichier : <span class="label label-info">' . $media->getMedianamebat() . '</span></p>';
						$tabvalues[] = $spanNameFile;

						// <th>Version</th>
						$mediapdf = $domaine . '/' . $media->getPathname() . '/' . $media->getMediaNameBat() . "?" . $cacheId;
						$tabvalues[] = '<a target="_blank" href="' . $mediapdf . '" data-toggle="tooltip" title="Télecharger PDF du Production" class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';

						$btn_show = '';
						$tabvalues[] = $btn_show;

						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function sourcedatatablecontactsAction()
	{
		$idclient = (int) $this->getEvent()->getRouteMatch()->getParam('idclient');
		$config = $this->getServiceLocator()->get('config');
		$limit = 500;//$config ['module_config'] ['limit_result'];
		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c');

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			if (isset($data_posted['search_value']) && !empty($data_posted['search_value'])) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				// RECHERCHE PAR CLIENT
				$ids_customers = array();
				$ids_customers = $admin_tools->getIdsCustomersByValue($data_posted['search_value']);
				// var_dump($ids_customers);
				//new Contact();
				$qb->select('c')->from('Admin\Entity\Contact', 'c')
					->where('c.firstname LIKE :firstname')
					->setParameter('firstname', '%' . trim($data_posted['search_value']) . '%')
					->orWhere('c.lastname LIKE :lastname')
					->setParameter('lastname', '%' . trim($data_posted['search_value']) . '%')
					->orWhere('c.emailcontact LIKE :emailcontact')->setParameter('emailcontact', '%' . trim($data_posted['search_value']) . '%')
					->orWhere('c.customerid IN (:ids_customers)')
					->setParameter('ids_customers', $ids_customers);
			}

		}

		if ($idclient > 0) {
			$qb->where('c.customerid like :ids')->setParameter('ids', $idclient);
		}
		$qb->orderBy('c.idcontact', 'DESC')->setMaxResults($limit);

		$contacts = $qb->getQuery()->getResult();
		if (count($contacts) > 0) {
			foreach ($contacts as $c) {
				// $c=new Contact();
				$tabvalues = array();

				$idCustomer = ($c->getCustomerid() != null) ? $c->getCustomerid() : 0;
				// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
				$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $c->getIdcontact() . '" />';
				$tabvalues[] = (($c->getFirstname() != null) || ($c->getLastname() != null)) ? $c->getFirstname() . ' ' . $c->getLastname() : '';
				$tabvalues[] = ($c->getEmailcontact() != null) ? $c->getEmailcontact() : '';
				$tabvalues[] = ($c->getPhone() != null) ? $c->getPhone() : '';

				$nameCustomer = $btn_show_fiche_client = '';
				if ($idCustomer > 0) {
					$nameCustomer = $admin_tools->getNameCustomer($idCustomer);
					$btn_show_fiche_client = ' <a target="_blank" href="/fiche_client/' . $idCustomer . '" data-toggle="tooltip" title="Afficher la fiche client" class="btn btn-xs blue"><i class="fa fa-external-link"></i> fiche</a>';
				}

				$tabvalues[] = $nameCustomer . $btn_show_fiche_client;

				$span_activeL = '<span class="label label-sm label-danger">Non</span>';
				$action = 'Activer';
				$fa = "fa-eye";
				if ($c->getIslivraison() == 1) {
					$span_activeL = '<span class="label label-sm label-success">Oui</span>';
					$action = "Désactiver";
					$fa = "fa-eye-slash";
				}

				$tabvalues[] = $span_activeL;
				$span_active = '<span class="label label-sm label-danger">Non</span>';
				$action = 'Activer';
				$fa = "fa-eye";
				if ($c->getIsactive() == 1) {
					$span_active = '<span class="label label-sm label-success">Oui</span>';
					$action = "Désactiver";
					$fa = "fa-eye-slash";
				}
				$tabvalues[] = $span_active;

				$btn_show = '<a href="javascript:;"  onclick="getContactForm(' . $c->getIdcontact() . ',0,' . $idCustomer . ')" class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-edit"></i> Editer</a>';

				$btn_delete_product = '<button onclick="DLcontact(' . $c->getIdcontact() . ')"  class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i> Supprimer</button>';
				$btn_activer_desactiver_product = '<button onclick="ADcontact(' . $c->getIdcontact() . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i> ' . $action . '</button>';
				$tabvalues[] = $btn_show . ' ' . $btn_delete_product . ' ' . $btn_activer_desactiver_product;

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function getContactsAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$tabjson = array();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.customerid = :id')->setParameter('id', $id);

		$contacts = $qb->getQuery()->getResult();
		if (count($contacts) > 0) {
			foreach ($contacts as $c) {
				$tabjson[$c->getIdContact()] = $c->getFirstName() . ' ' . $c->getLastName();
			}
		}

		echo json_encode($tabjson);
		exit();

	}

	public function changeexpidiecommandeadresseAction()
	{
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$logFile = 'public/log/controller_commande_changeexpidiecommandeadresse.log';
		ini_set('error_log', $logFile);
		$success = false;
		$request = $this->getRequest();
		$job = null;
		if ($request->isPost()) {
			$admin_tools = $this->AdminTools();
			$data_posted = $request->getPost();
			$date_expedition = new \DateTime();
			if (count($data_posted['selection']) > 0) {

				if ($idJob > 0) {
					$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
				}
				$qteExp = 0;
				foreach ($data_posted['selection'] as $idCommandeadresse) {
					$commande = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $idCommandeadresse);
					//$commande= new HdCommandeHasAdresseLivraison();
					if ($commande) {
						$DELIVERYDATE = $commande->getDaterecu();
						$qteExp = $qteExp + $commande->getQuantite();
					}
				}
				if ($job != null) {

					//error_log ( "QuantiteExpedieJob " . $job->getQuantiteExpedieJob () . ' quantite ' . $job->getQuantity () );
					//var_dump($qteExp,$job->getQuantity ());exit();
					if ($qteExp == $job->getQuantity()) {
						$success = true;
						$data_job = array(
							'JOB_ID' => $job->getIdjob(),
							'JOB_DELIVERYDATE' => (isset($DELIVERYDATE) && !empty($DELIVERYDATE)) ? $DELIVERYDATE : new \DateTime(),
							'JOB_JOBSTATUSID' => $admin_tools->getStatusStateJobByCode('DISPATCH', 'STATUS')
						);
						$jobr = $admin_tools->manageJob($data_job);
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function sourcedatatableclientsAction()
	{
		$idclient = (int) $this->getEvent()->getRouteMatch()->getParam('idclient');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$limit = $config['module_config']['limit_result'];
		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		if (isset($loggedUser) && ($loggedUser->getRankuser() == 3 || $loggedUser->getRankuser() == 6)) {
		}

		$request = $this->getRequest();
		if ($request->isPost()) {
			$qb->select('c')->from('Admin\Entity\Customer', 'c');
			$filtre = $request->getPost();
			// var_dump($filtre);exit;
			if (isset($filtre['search_value']) && !empty($filtre['search_value'])) {

				$qb->where('c.idcustomer like :values')->orwhere('c.intraprintcode like :values')->orwhere('c.namecustomer like :values')->orwhere('c.siret like :values')
					->orwhere('c.emailprincipal like :values')->orwhere('c.phone like :values')->setParameter('values', '%' . trim($filtre['search_value']) . '%')->setMaxResults($limit);
			}
			if (isset($filtre['commercial']) && !empty($filtre['commercial'])) {
				// $tab=[];
				$tab = $filtre['commercial'];
				if (in_array(0, $filtre['commercial'])) {
					$qbr = $this->getEntityManager()->createQueryBuilder();
					$qbr->select('r.representativecode')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 0');
					// $repOther = $this->getEntityManager()->getRepository('Admin\Entity\Representative')->findBy(['representativeactive'=>0]);
					$repOther = $qbr->getQuery()->getResult();

					foreach ($repOther as $r) {
						array_push($tab, $r['representativecode']);
					}
				}
				$qb->andWhere('c.representative IN (:rep)')->setParameter('rep', $tab);
			} else {
				$qb->setMaxResults($limit);
			}
			if (isset($filtre['type']) && $filtre['type'] != null) {
				$qb->andWhere('c.typeclient = :type')->setParameter('type', $filtre['type']);
			}
			if (isset($filtre['DAS']) && $filtre['DAS'] != null) {
				$qb->andWhere('c.secteur LIKE :secteur')->setParameter('secteur', $filtre['DAS']);
			}
			if (isset($filtre['limite']) && $filtre['limite'] == 1) {
				$qb->setMaxResults(1000);
			}
			if (isset($filtre['creation_from']) && $filtre['creation_from'] != null && isset($filtre['creation_to']) && $filtre['creation_to'] != null) {
				$date1 = \DateTime::createFromFormat("d/m/Y H:i:s", $filtre['creation_from'] . ' 00:00:00');
				$date2 = \DateTime::createFromFormat("d/m/Y H:i:s", $filtre['creation_to'] . ' 23:59:59');
				$qb->andWhere('c.creationdate BETWEEN :date1 AND :date2')->setParameter('date1', $date1)->setParameter('date2', $date2);
			} elseif (isset($filtre['creation_from']) && $filtre['creation_from'] != null) {
				$date1 = \DateTime::createFromFormat("d/m/Y H:i:s", $filtre['creation_from'] . ' 00:00:00');
				$qb->andWhere('c.creationdate >= :date1')->setParameter('date1', $date1);
			} elseif (isset($filtre['creation_to']) && $filtre['creation_to'] != null) {
				$date2 = \DateTime::createFromFormat("d/m/Y H:i:s", $filtre['creation_to'] . ' 23:59:59');
				$qb->andWhere('c.creationdate <= :date2')->setParameter('date2', $date2);
			}
		} else {
			if ($idclient > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('al')->from('Admin\Entity\Customer', 'al')->where('al.idcustomer like :ids')->setParameter('ids', $idclient)->orderBy('al.idcustomer', 'DESC')->setMaxResults($limit);
			} else {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('al')->from('Admin\Entity\Customer', 'al')->orderBy('al.idcustomer', 'DESC')->setMaxResults($limit);
			}
		}
		// end filtre
		$clients = $qb->getQuery()->getResult();
		if (count($clients) > 0) {
			foreach ($clients as $ad) {
				$user_table = $user_urls_table = "";
				// get contact client
				$contact_compt = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy([
					'idcustomer' => $ad->getIdcustomer()
				], []);
				// var_dump($contact_compt);
				// exit;
				if (count($contact_compt) > 0) {
					$user_table .= "<table>";
					$user_urls_table .= "<table>";
					foreach ($contact_compt as $compt) {
						// $compt=new User();
						// $domaine.'/auto_login/'.$user->getTokenbat().'
						$autologin = $loggedUser->getRankuser() == 3 ? '<a href="' . $domaine . '/auto_login/' . $compt->getTokenbat() . '/0" class="btn default blue-stripe btn-xs" target="_blank" title="Autologin"> <i class="fa fa-sign-in"></i> </a>' : '';
						$user_table .= "<tr><td>" . $autologin . "</td><td>" . $compt->getFirstnameuser() . " " . $compt->getLastnameuser() . "</td></tr>";

						$url = 'https://' . $_SERVER['HTTP_HOST'] . '/satisfaction/1/' . $compt->getTokenbat();
						$inputUrlQ = "<div class='input-group'><input class='form-control input-sm' value='" . $url . "' id='url_" . $compt->getIduser() . "'  type='text'><span class='input-group-btn cmd'><button data-clipboard-action='copy' data-toggle='tooltip' title='Copier url' data-clipboard-target='#url_" . $compt->getIduser() . "' class='btn blue clipboard' type='button'><i id='icn-a' class='fa fa-clipboard'></i></button></span></div>";
						$user_urls_table .= "<tr><td>" . $compt->getFirstnameuser() . " " . $compt->getLastnameuser() . "</td><td>" . $inputUrlQ . "</td></tr>";

						$user_urls_table .= '<button onclick="SHOW_MODAL_INVITATION(' . $compt->getIduser() . ')" title="Envoyer invitation pour remplir formulaire de questionnaire."  class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-envelope-o"></i></button>';
					}
					$user_table .= "</table>";
					$user_urls_table .= "</table>";
				}
				// /$ad= new Customer();
				$tabvalues = array();
				// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
				$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $ad->getIdcustomer() . '" />';
				$tabvalues[] = ($ad->getIntraprintcode() != null) ? $ad->getIntraprintcode() : '';
				// $tabvalues[] = ($ad->getNamecustomer() != null) ? $ad->getNamecustomer() : '';
				$customerType = '<span class="badge" style="background-color: #8e5fa2;">C</span>';
				if ($ad->getTypeclient() == 'Prospect')
					$customerType = '<span class="badge">P</span>';
				elseif ($ad->getTypeclient() == 'Suspect')
					$customerType = '<span class="badge">S</span>';
				$tabvalues[] = '<a target="_blank" href="/fiche_client/' . $ad->getIdcustomer() . '" style="color: #337ab7;">' . $customerType . ' ' . $ad->getNamecustomer() . '</a>';
				$tabvalues[] = ($ad->getSiret() != null) ? $ad->getSiret() : '';

				$tabvalues[] = ($ad->getAdresse() != null) ? $ad->getAdresse() : '';
				$representative = $admin_tools->getRepresentative($ad->getRepresentative());
				$tabvalues[] = $representative != null ? $representative->getRepresentativename() : '';

				$span_active = '<span class="label label-sm label-danger">Non</span>';
				$action = 'Activer';
				$fa = "fa-eye";
				if ($ad->getIsactive() == 1) {
					$span_active = '<span class="label label-sm label-success">Oui</span>';
					$action = "Désactiver";
					$fa = "fa-eye-slash";
				}
				$tabvalues[] = $span_active;
				// $tabvalues [] = ($ad->getIsactive() != null) ? $ad->getIsactive(): '';

				// wtp
				// faire la promotion des plateforme WTP
				if ($ad->getIsactivewebtoprint() == 1) {
					$titre = "Votre société dispose de la Plateforme Web To Print
                    mais vous n'y êtes pas pour l'instant référencé.
                    Merci de joindre votre amdinistrateur ";
					$url = "";
					$aotologinwtp = "";
					if ($ad->getUrlwebtoprint() != null) {
						$url = $ad->getUrlwebtoprint();
					}
					$tabvalues[] = '<span class="label label-sm label-success" title="' . $titre . '">WTP</span> <br>' . $url . '<br>' . $aotologinwtp;
				} else {
					$tabvalues[] = '';
				}

				// contact
				$tabvalues[] = $user_table;

				// Lien questionnaire de satisfaction
				$tabvalues[] = $user_urls_table;

				// <th>Version</th>

				$btn_show = '<a href="javascript:;"  onclick="getformaddclient(' . $ad->getIdcustomer() . ')" class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-edit"></i> Editer</a>';

				$btn_delete_product = (isset($loggedUser) && $loggedUser->getRankuser() == 3) ? '<button onclick="Dlclient(' . $ad->getIdcustomer() . ')"  class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i> Supprimer</button>' : '';
				$btn_activer_desactiver_product = (isset($loggedUser) && $loggedUser->getRankuser() == 3) ? '<button onclick="ADClient(' . $ad->getIdcustomer() . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i> ' . $action . '</button>' : '';

				$contact = null;
				$user = null;
				$btn_autologin = "";
				// // $contact = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $job->getContactsid() );
				// $qb = $this->getEntityManager ()->createQueryBuilder ();
				// $qb->select ( 'c','u' )->from ( 'Admin\Entity\Contact', 'c' )
				// ->leftJoin(
				// 'Admin\Entity\User','u',
				// \Doctrine\ORM\Query\Expr\Join::WITH,
				// 'c.idcontact = u.idcontactuser'
				// )
				// ->where('c.idcontact = :idc')
				// ->setParameter('idc', $ad->get());
				// $contacts = $qb->getQuery ()->getResult ();
				// if(count($contacts)>0){
				// $contact=$contacts[0];
				// $user=$contacts[1];
				// }

				// error_log("send mail update bat");
				// if($contact!=null && $user !=null){
				// // ($user!=null)?($domaine.'/auto_login/'.$user->getTokenbat().'/'.$tool_job->getIdjob()):'';
				// $btn_autologin ='<a href="http://' . $domaine . '/index.php?module=autologin&mail='.$user->getEmail().'&t='.$key.'" class="btn default blue-stripe btn-sm" target="_blank"> <i class="fa fa-sign-in"></i> Autologin </a>';
				// }

				$tabvalues[] = ' ' . $btn_delete_product . ' <br>' . $btn_activer_desactiver_product . '<br> ' . $btn_autologin;

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	/**
	 * Activer ou désactiver activateclient(s)
	 */
	public function activateclientAction()
	{
		$success = false;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {
					// $Customer = new Customer();
					$Customer = $this->getEntityManager()->find('Admin\Entity\Customer', $id);

					$param = 0;
					if ($Customer->getIsactive() == 0) {
						$param = 1;
					}
					// Mettre a jour le champs active
					try {
						$Customer->setIsactive($param);
						$this->getEntityManager()->persist($Customer);
						$this->getEntityManager()->flush();
						$success = true;
					} catch (Exception $e) {
						$success = false;
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	/**
	 * Activer ou désactiver activateclient(s)
	 */
	public function activatedocumentAction()
	{
		$success = false;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					if ($data_posted['table'] == 0) {
						$Document = $this->getEntityManager()->find('Admin\Entity\HdDocumentAttacher', $id);
					}
					if ($data_posted['table'] == 1) {
						$Document = $this->getEntityManager()->find('Admin\Entity\HdFilesQuote', $id);
					}
					// $Document = new HdDocumentAttacher();
					$paramfrs = null;
					$paramclt = null;
					// var_dump($data_posted['type']);
					if ($data_posted['type'] == 0) {
						$paramfrs = 0;
						if ($Document->getIspartagefrs() == 0) {
							$paramfrs = 1;
						}
					}
					if ($data_posted['type'] == 1) {
						// var_dump("1".$data_posted['type']);
						$paramclt = 0;
						if ($Document->getIspartageclient() == 0) {
							// var_dump("2".$data_posted['type']);
							$paramclt = 1;
						}
					}
					// var_dump($paramfrs);exit;
					// Mettre a jour le champs active
					try {

						isset($paramfrs) ? $Document->setIspartagefrs($paramfrs) : '';
						isset($paramclt) ? $Document->setIspartageclient($paramclt) : '';
						// var_dump($Document);
						// exit;
						$this->getEntityManager()->persist($Document);
						$this->getEntityManager()->flush();
						$success = true;
					} catch (Exception $e) {
						$success = false;
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	/**
	 * Methode chnagement etat commande + mise a jour expédition
	 */
	public function changeetatcommandeAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$success = false;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser();
			$data_posted = $request->getPost();

			if (isset($data_posted['TYPE']) && !empty($data_posted['TYPE'])) {
				if ($data_posted['TYPE'] == 'EXP') {

					$idJ = (isset($data_posted['JOB_ID']) && !empty($data_posted['JOB_ID'])) ? $data_posted['JOB_ID'] : 0;
					if ($idJ > 0) {

						$ExpeditionPrevueDate = (isset($data_posted['ExpeditionPrevueDate']) && !empty($data_posted['ExpeditionPrevueDate'])) ? $data_posted['ExpeditionPrevueDate'] : null;
						//delaiImperative
						$delaiImperative = (isset($data_posted['delaiImperative']) && !empty($data_posted['delaiImperative'])) ? $data_posted['delaiImperative'] : 0;
						$data_job = array(
							'JOB_ID' => $idJ,
							'delaiImperative' => $delaiImperative,
							'ExpeditionPrevueDate' => ($ExpeditionPrevueDate != null) ? new \DateTime($ExpeditionPrevueDate) : null,
							'JOB_DELAILIVRAISON_FR' => (isset($data_posted['Delailivraisonfr']) && !empty($data_posted['Delailivraisonfr'])) ? $data_posted['Delailivraisonfr'] : null,
						);
						$jobr = $admin_tools->manageJob($data_job);
						if ($jobr != null) {
							$success = true;
						}
					}

					$response = array(
						'success' => $success
					);
					return new JsonModel($response);
					exit();
				}
			}


			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {
					// $Contact = new Contact();
					$job = $this->getEntityManager()->find('Admin\Entity\Job', $id);

					// var_dump($data_posted['type']);
					// var_dump($data_posted['etatbat']);
					// etat bat
					if ($data_posted['type'] == 'bat' && $data_posted['etatbat'] > 0) {
						$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', $data_posted['etatbat']);
						$data_job = array(
							'JOB_ID' => $id,
							'JOB_STATEID' => $Statut
						);
						$jobr = $admin_tools->manageJob($data_job);
						$success = true;

						$contentEvent = "L'etat du BAT de la commande n° " . $job->getJobnumber() . ' à été changer à (BAT ' . $Statut->getNamestate() . ' ) par ' . $nameUser;
						$data_event = array(
							'ID' => 0,
							'EVENT_TYPE' => 'CHANGE_BAT_STATE',
							'EVENT_DATE' => new \DateTime(),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_ID_JOB' => $job->getIdjob(),
							'EVENT_ID_USER' => $loggedUser->getIduser()
						);
						$tools_id_event = $admin_tools->manageEvents($data_event);
					}
					// etat cmd
					if ($data_posted['type'] == 'cmd' && $data_posted['etatcmd'] > 0) {
						$jobstatus = $this->getEntityManager()->find('Admin\Entity\jobstatus', $data_posted['etatcmd']);
						/*		$data_job = array (
																	  'JOB_ID' => $id,
																	  'JOB_JOBSTATUSID' => $jobstatus 
															  );
															  $jobr = $admin_tools->manageJob ( $data_job );*/
						//		$jobr = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $id );
						$job->setJobstatusid($jobstatus);
						$this->getEntityManager()->persist($job);
						$this->getEntityManager()->flush();
						$success = true;

						$contentEvent = "Le status de la commande n° " . $job->getJobnumber() . ' à été changer à (Commande ' . $jobstatus->getNamestatus() . ' ) par ' . $nameUser;
						$data_event = array(
							'ID' => 0,
							'EVENT_TYPE' => 'CHANGE_JOB_STATUS',
							'EVENT_DATE' => new \DateTime(),
							'EVENT_CONTENT' => $contentEvent,
							'EVENT_ID_JOB' => $job->getIdjob(),
							'EVENT_ID_USER' => $loggedUser->getIduser()
						);
						$tools_id_event = $admin_tools->manageEvents($data_event);
					}

					// Mettre a jour
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	/**
	 * Activer ou désactiver activatecontact(s)
	 */
	public function activatecommandeAction()
	{
		$success = false;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {
					// $Contact = new Contact();
					$job = $this->getEntityManager()->find('Admin\Entity\Job', $id);

					$param = 0;
					if ($job->getIsactiveCmd() == 0) {
						$param = 1;
					}
					// Mettre a jour le champs active
					try {
						$job->setIsactiveCmd($param);
						$this->getEntityManager()->persist($job);
						$this->getEntityManager()->flush();
						$success = true;
					} catch (Exception $e) {
						$success = false;
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	/**
	 * Activer ou désactiver activatecontact(s)
	 */
	public function activatecontactAction()
	{
		$success = false;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {
					// $Contact = new Contact();
					$Contact = $this->getEntityManager()->find('Admin\Entity\Contact', $id);

					$param = 0;
					if ($Contact->getIsActive() == 0) {
						$param = 1;
					}
					// Mettre a jour le champs active
					try {
						$Contact->setIsActive($param);
						$this->getEntityManager()->persist($Contact);
						$this->getEntityManager()->flush();
						$success = true;
					} catch (Exception $e) {
						$success = false;
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	// sourcedatatabletablelivraisonexpedition
	public function sourcedatatabletablelivraisonexpeditionAction()
	{
		$idjobadresse = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		// $type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idjobadresse > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('hec')->from('Admin\Entity\HdExpeditionCmdHasAdress', 'hec')->where('hec.idCmdHasAdresse = :id')->setParameter('id', $idjobadresse)->orderBy('hec.id', 'DESC');

			$adresses = $qb->getQuery()->getResult();
			$ad = new HdExpeditionCmdHasAdress();
			if (count($adresses) > 0) {
				foreach ($adresses as $ad) {
					if ($ad->getIdCmdHasAdresse() != null) {
						$tabvalues = array();
						// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
						$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $ad->getId() . '" />';
						$tabvalues[] = ($ad->getDateExpidition() != null) ? $ad->getDateExpidition()->format('d-m-Y') : '';
						$tabvalues[] = ($ad->getQuantite() != null) ? $ad->getQuantite() : '';
						$tabvalues[] = ($ad->getNumBl() != null) ? $ad->getNumBl() : '';
						$tabvalues[] = ($ad->getTransporteur() != null) ? $ad->getTransporteur() : '';

						// <th>Version</th>

						// $btn_edite='<a href="javascript:;" onclick="EDITAMCONFIGQA('.$ad->getId ().')" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
						$btn_del = '<a href="javascript:;"  onclick="DLexpeditionquantite(' . $ad->getId() . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';

						$tabvalues[] = $btn_del . ' '; // . $btn_edite

						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	// get bon livraison commande
	public function sourcedatatablebonlivraisonAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		$qb = $this->getEntityManager()->createQueryBuilder();

		$qb->select('bl')->from('Admin\Entity\HdBonLivraison', 'bl')->
			// ->where ( 'bl.idCommande = :id' )
			// ->setParameter ( 'id', $idjob)
			orderBy('bl.id', 'DESC');

		$bons = $qb->getQuery()->getResult();
		$bl = new HdBonLivraison();
		if (count($bons) > 0) {
			foreach ($bons as $bl) {
				$tabvalues = array();

				// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
				$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $bl->getId() . '" />';
				$tabvalues[] = ($bl->getNumbonlivraison() != null) ? $bl->getNumbonlivraison() : '';
				$tabvalues[] = ($bl->getQuantitelivrais() != null) ? $bl->getQuantitelivrais() : '';
				// adresse
				$adresse = "";
				if ($bl->getAdresse() != null) {
					$adresse = $bl->getAdresse()->getAdresse1() . ' ' . $bl->getAdresse()->getCodePostal() . ' ' . $bl->getAdresse()->getVille();
				}
				$tabvalues[] = $adresse;
				// fournisseur
				$namef = "";
				if ($bl->getIdfksupplier() != null) {
					$namef = $bl->getIdfksupplier()->getName();
				}
				$tabvalues[] = $namef;
				// contact
				$namecontact = "";
				if ($bl->getIdContact() != null) {
					$namecontact = $bl->getIdContact()->getFirstname() . ' ' . $bl->getIdContact()->getLastname();
				}
				$tabvalues[] = $namecontact;

				$path_bl = ($bl->getPathbon() != null) ? '<a target="_blank" href="' . $bl->getPathbon() . '" data-toggle="tooltip" title="" class="btn btn-xs yellow" data-original-title="Télecharger PDF du devis .."><i class="fa fa-file-pdf-o"></i></a>' : "";
				// $tabvalues [] = ($ad->getIdContact() != null) ?( $ad->getIdContact()->getFirstname().' '.$ad->getIdContact()->getLastname()): '--';

				// action
				$btn_del = '<a href="javascript:;"  onclick="DLBL(' . $bl->getId() . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';

				$tabvalues[] = $btn_del . ' ' . $path_bl;

				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	// get adresse livraison commande
	public function sourcedatatableadresselivraisoncommandeAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		// $type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );
		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idjob > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('alc')->from('Admin\Entity\hdCommandeHasAdresseLivraison', 'alc')->where('alc.idCommande = :id')->setParameter('id', $idjob)->orderBy('alc.id', 'DESC');

			$adresses = $qb->getQuery()->getResult();
			$ad = new HdCommandeHasAdresseLivraison();

			$TAB_ETAT_EXPEDITION = array(
				'Non Éxpedié' => 'Non expedié',
				'Éxpedié' => 'Expedié',
			);

			if (count($adresses) > 0) {
				foreach ($adresses as $ad) {
					if ($ad->getIdAdresseLivraison() != null) {
						$tabvalues = array();


						$row = $admin_tools->getInfosBl($ad->getId());

						$idExpedCmdsHasAdress = 0;
						if (isset($row['id']) && !empty($row['id'])) {
							$idExpedCmdsHasAdress = $row['id'];
						}

						$qte = ($ad->getQuantite() != null) ? $ad->getQuantite() : '';

						$inputHidden = '<input type="hidden" value="' . $ad->getId() . '"><input type="hidden" value="' . $idExpedCmdsHasAdress . '"><input type="hidden" value="' . $qte . '">';

						// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
						$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $ad->getId() . '" />' . $inputHidden;
						$contactName = ($ad->getIdContact() != null) ? (($ad->getIdContact()->getFirstname() . ' ' . $ad->getIdContact()->getLastname())) : (($ad->getTxtcontact() != null) ? $ad->getTxtcontact() : '--');

						$spanContact = '<p><i class="fa fa-user"></i> ' . $contactName . '</p>';

						$adress = ($ad->getIdAdresseLivraison() != null) ? ($ad->getIdAdresseLivraison()->getLibelle() . ' ' . $ad->getIdAdresseLivraison()->getAdresse1() . ' ' . $ad->getIdAdresseLivraison()->getAdresse2() . ' ' . $ad->getIdAdresseLivraison()->getCodePostal()) : '';
						$ville = ($ad->getIdAdresseLivraison() != null) ? $ad->getIdAdresseLivraison()->getVille() : '';

						$spanAdresse = '<p><i class="fa fa-map-marker"></i> ' . $adress . ' ' . $ville . '</p>';

						$tabvalues[] = $spanContact . $spanAdresse;
						//$tabvalues [] = ($ad->getIdAdresseLivraison () != null) ? $ad->getIdAdresseLivraison ()->getVille () : '';


						//$tabvalues [] ='<p><i class="fa fa-user"></i> '.$contact.'</p>';



						//id hdCommandeHasAdresseLivraison
						//$tabvalues [] = $ad->getId ();
						//$idExpedCmdsHasAdress
						//$tabvalues [] = $idExpedCmdsHasAdress;




						$tabvalues[] = $qte;



						$numlBl = '';
						if (isset($row['numBl']) && !empty($row['numBl'])) {
							$numlBl = $row['numBl'];
						}

						$transporteur = '';
						if (isset($row['transporteur']) && !empty($row['transporteur'])) {
							$transporteur = $row['transporteur'];
						}

						$tabvalues[] = $numlBl;//BL
						//$tabvalues [] = $idExpedCmdsHasAdress.' -- > '.$numlBl;//BL
						$tabvalues[] = $transporteur;//Transporteur

						$tabvalues[] = ($ad->getDateexpedie() != null) ? $ad->getDateexpedie()->format('d-m-Y') : ''; // EXp
						$tabvalues[] = ($ad->getDaterecu() != null) ? $ad->getDaterecu()->format('d-m-Y') : ''; // recu

						$etatExpedition = ($ad->getEtatexpdie() != null) ? $ad->getEtatexpdie() : '';

						$tabvalues[] = (isset($TAB_ETAT_EXPEDITION[$etatExpedition]) && !empty($TAB_ETAT_EXPEDITION[$etatExpedition])) ? $TAB_ETAT_EXPEDITION[$etatExpedition] : ''; // etat

						// <th>Version</th>
						//<a class="edit color-a-table" href="">Edit</a>
						if ($etatExpedition != null && $etatExpedition == 'Éxpedié') {
							$btn_val = "";
							//$btn_livrais = '<a href="javascript:;"  onclick="getformdetailadresse(' . $ad->getId () . ',1)" class="btn btn-xs green"><i class="fa  fa-truck"></i></a>';
							$btn_livrais = '';
							$groupeActions = $btn_livrais . ' ' . $btn_val;

						} else { // $ad->getEtatexpdie() !=null && ($ad->getEtatexpdie()=='Non Éxpedié' || $ad->getEtatexpdie()=='En cour') )
							$btn_val = "";
							$btn_edite = '<a href="javascript:;"  onclick="EDITAMCONFIGQA(' . $ad->getId() . ')" class="btn btn-xs blue"><i class="fa  fa-edit"></i></a>';
							$btn_del = '<a href="javascript:;"  onclick="DLAMCONFIGQA(' . $ad->getId() . ')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';
							//$btn_livrais = '<a href="javascript:;"  onclick="getformdetailadresse(' . $ad->getId () . ',1)" class="btn btn-xs green"><i class="fa  fa-truck"></i></a>';
							$btn_livrais = '';
							$groupeActions = $btn_del . ' ' . $btn_edite . ' ' . $btn_livrais . ' ' . $btn_val;
						}

						$btnEditSave = ' <a class="edit btn btn-primary btn-xs" href=""><i class="fa fa-truck"></i> BL</a>';

						$tabvalues[] = $btnEditSave;

						//

						if (in_array($loggedUser->getRankuser(), array(11, 0))) {
							$groupeActions = '';
						}

						$tabvalues[] = $groupeActions;

						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function deletehdCommandeHasAdresseLivraisonAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$tools_id_del = 0;
		$success1 = true;
		$admin_tools = $this->AdminTools();
		$quantite_new = 0;
		$quantite_ex = 0;
		if ($id > 0) {
			// $config = new HdCommandeHasAdresseLivraison();
			$config = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $id);
			if (count($config) > 0) {

				// retire quantite expdier
				if ($config->getIdCommande() != null) {
					$jobid = $config->getIdCommande()->getIdjob();
					$quantiteExpedieJob = $config->getIdCommande()->getQuantiteExpedieJob();

					$quantiteliv = $config->getQuantite();
					// var_dump($quantiteExpedieJob);
					// var_dump($quantiteliv);
					$quantite_new = (int) $quantiteExpedieJob - (int) $quantiteliv;
					$quantite_ex = (int) $config->getIdCommande()->getQuantity() - (int) $quantite_new;
				}
				// retire les expidition
				$expeditions = $this->getEntityManager()->getRepository('Admin\Entity\HdExpeditionCmdHasAdress')->findBy([
					'idCmdHasAdresse' => $id
				], []);
				if (count($expeditions) > 0) {
					foreach ($expeditions as $exp) {
						try {
							$this->getEntityManager()->remove($exp);
							$success1 = true;
						} catch (Exception $e) {
							$success1 = false;
						}
					}
				}
				// end
				if ($success1) {
					try {
						$this->getEntityManager()->remove($config);
						$this->getEntityManager()->flush();
						$tools_id_del = 1;
						$success = true;
						$data_job = array(
							'JOB_ID' => $jobid,
							'QuantiteExpedieJob' => $quantite_new
						);
						$jobr = $admin_tools->manageJob($data_job);
					} catch (Exception $e) {
						$success = false;
					}
				}
			}
		}
		if ($tools_id_del > 0) {
			$success = true;
			$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
			$message = 'Suppression avec succès';
		} else {
			$success = false;
			$title = '<i style="font-size:22px" class="fa fa-check"></i> Erreur';
			$message = 'Erreur de Suppression';
		}

		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message,
			'restequantite' => $quantite_ex,
			'quantitenew' => $quantite_new
		);
		return new JsonModel($responseJson);

		exit();
	}

	public function deletehdexpeditionquantiteAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$tools_id_del = 0;
		$admin_tools = $this->AdminTools();
		$quantite_livrais = 0;
		if ($id > 0) {
			// $config = new HdExpeditionCmdHasAdress();
			$config = $this->getEntityManager()->find('Admin\Entity\HdExpeditionCmdHasAdress', $id);
			if (count($config) > 0) {
				$idadressecommande = $config->getIdCmdHasAdresse();
				$quantiteret = $config->getQuantite();

				// var_dump($quantiteret);
				try {
					$this->getEntityManager()->remove($config);
					$this->getEntityManager()->flush();
					$tools_id_del = 1;
					$success = true;
					if ($idadressecommande != null) {
						$quantite_new = (int) $idadressecommande->getQuantiteExpedie() - (int) $quantiteret;
						$data_cmd_l = array(
							'id' => $idadressecommande->getId(),
							'quantiteExpedie' => $quantite_new
						);
						$quantite_livrais = $quantite_new;
						// var_dump($data_cmd_l);
						$cmdadresse = $admin_tools->manageCommandeHasAdresseLivraison($data_cmd_l);
					}
				} catch (Exception $e) {
					$success = false;
				}
			}
		}
		if ($tools_id_del > 0) {
			$success = true;
			$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
			$message = 'Suppression avec succès';
		} else {
			$success = false;
			$title = '<i style="font-size:22px" class="fa fa-check"></i> Erreur';
			$message = 'Erreur de Suppression';
		}

		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message,
			'quantite_livrais' => $quantite_livrais
		);
		return new JsonModel($responseJson);

		exit();
	}

	public function getinfoshdCommandeHasAdresseLivraisonAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		// $tools_id_del=0;
		$responseJson = array(
			'id' => 0,
			'adr' => 0,
			'qte' => 0,
			'qteold' => 0,
			'ctt' => 0,
			'textcontact' => ""
		);
		if ($id > 0) {
			$ad = new HdCommandeHasAdresseLivraison();

			$ad = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $id);
			if ($ad != null) {
				$quantiteadress = 0;
				$dh = new HdCommandeHasAdresseLivraison();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idCommande = :idCommande')->setParameter('idCommande', $ad->getIdCommande()->getIdjob());
				$adressescmd = $qb->getQuery()->getResult();
				if (count($adressescmd) > 0) {
					$quantiteadress = 0;
					foreach ($adressescmd as $dh) {
						$quantiteadress += $dh->getQuantite();
					}
				}
				$responseJson = array(

					'id' => $ad->getId(),
					'adr' => $ad->getIdAdresseLivraison()->getId(),
					'qte' => $ad->getQuantite(),
					'qteold' => $quantiteadress - $ad->getQuantite(), // $ad->getIdCommande()->getQuantity()-
					'ctt' => ($ad->getIdContact() != null) ? $ad->getIdContact()->getIdcontact() : 0,
					'textcontact' => $ad->getTxtcontact()
				);
			}
		}
		return new JsonModel($responseJson);
		exit();
	}

	public function sourcedatatablecontactadresseAction()
	{
		$idadress = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		// $type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idadress > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('cl')->from('Admin\Entity\HdContactLivraison', 'cl')->where('cl.idadresse = :ids')->setParameter('ids', $idadress)->orderBy('cl.id', 'DESC');
		} else {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('cl')->from('Admin\Entity\HdContactLivraison', 'cl')->orderBy('cl.id', 'DESC');
		}

		$contactlivraisons = $qb->getQuery()->getResult();
		if (count($contactlivraisons) > 0) {
			foreach ($contactlivraisons as $ad) {
				// $ad = new HdContactLivraison ();
				$tabvalues = array();
				// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
				$tabvalues[] = '<input type="checkbox" class="checkboxes hidden" value="' . $ad->getId() . '" />';
				$tabvalues[] = ($ad->getIdcontact() != null) ? $ad->getIdcontact()->getFirstname() : '';
				$tabvalues[] = ($ad->getIdcontact() != null) ? $ad->getIdcontact()->getLastname() : '';
				$tabvalues[] = ($ad->getIdcontact() != null) ? $ad->getIdcontact()->getMobile() : '';

				$tabvalues[] = (($client != null) ? $client->getNamecustomer() : '--');
				// $tabvalues [] = ($ad->getIsDefault() != null) ? $ad->getIsDefault(): '';

				// <th>Version</th>

				// $btn_show='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-search-plus"></i></a>';
				// $btn_show='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-edit"></i> Editer</a>';

				$btn_delete = '<button onclick="DLcontactadresse(' . $ad->getId() . ')"  class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i> Supprimer</button>';
				// $btn_edite='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				// $btn_del='<a href="javascript:;" onclick="DLaddadresse('.$ad->getId ().')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';
				$tabvalues[] = $btn_delete;

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	// get all livrason adresse
	public function sourcedatatableadresselivraisonAction()
	{
		$idclient = (int) $this->getEvent()->getRouteMatch()->getParam('idclient');
		// $type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'type' );

		$admin_tools = $this->AdminTools();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idclient > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('al')->from('Admin\Entity\hdAdresseLivraison', 'al')->where('al.idCostomer like :ids')->setParameter('ids', $idclient)->orderBy('al.isDefault', 'DESC')->addOrderBy('al.id', 'DESC');
		} else {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('al')->from('Admin\Entity\hdAdresseLivraison', 'al')->orderBy('al.isDefault', 'DESC')->addOrderBy('al.id', 'DESC');
		}

		$adresses = $qb->getQuery()->getResult();
		// var_dump($adresses);
		// var_dump($idclient);
		$ad = new HdAdresseLivraison();
		if (count($adresses) > 0) {
			foreach ($adresses as $ad) {

				$tabvalues = array();

				$r = $admin_tools->checkIfAssociedAdress($ad->getId());

				// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
				$ckeckBox = '';
				if ($r == 0) {
					$ckeckBox = '<input type="checkbox" class="checkboxes" value="' . $ad->getId() . '" />';
				}

				$tabvalues[] = $ckeckBox;

				$tabvalues[] = ($ad->getIsAdresseFacture() == 1) ? '<span class="badge badge-warning">Adresse de facturation<span>' : '<span class="badge badge-primary">Adresse de livraison</span>';

				$spanDefault = '';
				if ($ad->getIsDefault() == 1) {
					$spanDefault = ' <span class="badge badge-primary"><i class="fa fa-check"></i> Principale<span>';
				}

				$lbl = ($ad->getLibelle() != null) ? $ad->getLibelle() : '';

				$tabvalues[] = $lbl . $spanDefault;

				$ad1 = ($ad->getAdresse1() != null) ? $ad->getAdresse1() : '';
				$ad2 = ($ad->getAdresse2() != null) ? $ad->getAdresse2() : '';
				$ad3 = ($ad->getAdresse3() != null) ? $ad->getAdresse3() : '';
				$ad4 = ($ad->getAdresse4() != null) ? $ad->getAdresse4() : '';

				$tabvalues[] = $ad1 . ' ' . $ad2 . ' ' . $ad3 . ' ' . $ad4 . ' ' . $ad->getCodePostal() . ' ' . $ad->getVille() . ' ' . $ad->getPays();

				$client = null;
				$idCustomer = $ad->getIdCostomer();
				if ($idCustomer > 0) {
					$client = $this->getEntityManager()->find('Admin\Entity\customer', $idCustomer);
				}

				// $tabvalues[] = (($client != null) ? $client->getNamecustomer() : '--');
				// $tabvalues [] = ($ad->getIsDefault() != null) ? $ad->getIsDefault(): '';

				// <th>Version</th>

				// $btn_show='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-search-plus"></i></a>';
				$btn_show = '<a href="javascript:;"  onclick="getformaddadresse(' . $ad->getId() . ',' . $idCustomer . ')" class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-edit"></i></a>';
				$btn_delete = '';
				if ($r == 0) {
					$btn_delete = '<button onclick="DLadresse(' . $ad->getId() . ')"  class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i></button>';
				}
				// $btn_edite='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				// $btn_del='<a href="javascript:;" onclick="DLaddadresse('.$ad->getId ().')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';
				$tabvalues[] = $btn_show . ' ' . $btn_delete;

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function getpluploaddocattachAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('type');
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'idjob' => $idjob,
			'type' => $type,
			'loggedUser' => $loggedUser
		))->setTerminal(true);
		return $viewModel;
	}

	//
	public function getpluploadbatAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('type');
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'idjob' => $idjob,
			'type' => $type
		))->setTerminal(true);
		return $viewModel;
	}

	// getformcontact
	public function getformcontactAction()
	{
		$idContact = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$adresse = (int) $this->getEvent()->getRouteMatch()->getParam('adresse');
		$client = (int) $this->getEvent()->getRouteMatch()->getParam('client');
		$user = null;
		$users = array();
		$contact = null;
		if ($idContact > 0) {
			$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $idContact);

			if ($contact) {
				$users = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy([
					'idcontactuser' => $idContact
				], []);
				if (count($users) > 0) {
					$user = $users[0];
				}
				if ($contact->getCustomerid() != null) {
					$client = $contact->getCustomerid();
				}
			}
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'contact' => $contact,
			'adresse' => $adresse,
			'client' => $client,
			'user' => $user
		))->setTerminal(true);
		return $viewModel;
	}

	// getformclient
	public function getformclientAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'id' => $id
		))->setTerminal(true);
		return $viewModel;
	}

	// formcontactprocessingliv
	public function formcontactprocessinglivAction()
	{
		$request = $this->getRequest();
		$success = true;
		$tools_id_contact = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			// var_dump($data_posted);
			// die();

			if ($data_posted['USER_PASSWORD'] !== $data_posted['USER_PASSWORD_CONFIRM']) {
				$responseJson = array(
					'success' => false,
					'title' => '<i style="font-size:22px" class="fa fa-check"></i>Gestion des utilisateurs',
					'message' => '<p>Erreur !! Veuillez fournir le même mot de passe dans la confirmation.<p>'
				);
				return new JsonModel($responseJson);
			}
			$idContact = $data_posted["CONTACT_ID"];
			$idADRESSE = $data_posted["ADRESSE_ID"];
			$data_contact = array(
				"CONTACT_ID" => $idContact,
				"CONTACT_CIVILITE" => (isset($data_posted["CONTACT_CIVILITE"])) ? $data_posted["CONTACT_CIVILITE"] : null,
				"CONTACT_FIRSTNAME" => (isset($data_posted["CONTACT_FIRSTNAME"])) ? $data_posted["CONTACT_FIRSTNAME"] : null,
				"CONTACT_LASTNAME" => (isset($data_posted["CONTACT_LASTNAME"])) ? $data_posted["CONTACT_LASTNAME"] : null,
				"CONTACT_FONCTION" => (isset($data_posted["CONTACT_FONCTION"])) ? $data_posted["CONTACT_FONCTION"] : null,
				"CONTACT_TYPE" => (isset($data_posted["CONTACT_TYPE"])) ? $data_posted["CONTACT_TYPE"] : null,
				"CONTACT_TEL" => (isset($data_posted["CONTACT_TEL"])) ? $data_posted["CONTACT_TEL"] : null,
				"CONTACT_FAX" => (isset($data_posted["CONTACT_FAX"])) ? $data_posted["CONTACT_FAX"] : null,
				"CONTACT_MOBILE" => (isset($data_posted["CONTACT_MOBILE"])) ? $data_posted["CONTACT_MOBILE"] : null,
				"CONTACT_EMAIL" => (isset($data_posted["CONTACT_EMAIL"])) ? $data_posted["CONTACT_EMAIL"] : null,

				"CONTACT_customerid" => (isset($data_posted["CLIENT_ID"])) ? $data_posted["CLIENT_ID"] : null,
				"CONTACT_Islivraison" => (isset($data_posted["CONTACT_Islivraison"])) ? $data_posted["CONTACT_Islivraison"] : null
			);
			$admin_tools = $this->AdminTools();
			// var_dump($data_contact);
			$tools_id_contact = $admin_tools->manageContact($data_contact);
			if ($tools_id_contact > 0 && $idADRESSE > 0) {
				$contactadresse = array(
					"CONTACT" => $tools_id_contact,
					"ADRESSE" => $idADRESSE
				);
				$tools_id_contact_adresse = $admin_tools->manageContactLivraison($contactadresse);
			}
			// var_dump($tools_id_contact);
			if ($tools_id_contact > 0 && isset($data_posted['USER_PASSWORD'])) {
				$lang = $this->getEntityManager()->find('Admin\Entity\Lang', 1);
				$profileid = $this->getEntityManager()->find('Admin\Entity\Profile', 2);
				$data_manage_user = array(
					'id' => $data_posted['USER_ID'],
					"langIdlang" => $lang,
					'passwordUser' => ($data_posted['USER_PASSWORD'] != null) ? sha1($data_posted['USER_PASSWORD']) : null,
					'genderUser' => $data_posted['CONTACT_CIVILITE'],
					'lastnameUser' => $data_posted['CONTACT_LASTNAME'],
					'firstnameUser' => $data_posted['CONTACT_FIRSTNAME'],

					'dateRegisterUser' => time(),
					'ipUser' => $_SERVER['REMOTE_ADDR'],

					'emailUser' => $data_posted['CONTACT_EMAIL'],
					'loginUser' => $data_posted['USER_LOGIN'],
					'rankUser' => 0,
					'isActiveUser' => 1,
					// 'tokenbat'=>$data_posted ['tokenbat'],

					'profileid' => $profileid,
					'idContactUser' => $tools_id_contact,
					'idCustomer' => (isset($data_posted["CLIENT_ID"])) ? $data_posted["CLIENT_ID"] : null
				);

				$id_user = $admin_tools->manageUser($data_manage_user);
				// var_dump($id_user);
				// associer contact avec l'adresse

				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>contact créer avec succès.<p>';
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message,
			'id' => $tools_id_contact
		);
		return new JsonModel($responseJson);
		exit();
	}

	public function getbonpreparationAction()
	{
		$idbon = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$bon = null;
		$date = new \DateTime();
		$datenow = $date->format('d-m-Y H:i:s');
		if ($idbon > 0) {
			$adressse = $this->getEntityManager()->find('Admin\Entity\HdBonLivraison', $idbon);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'bon' => $bon,
			'datenow' => $datenow
		))->setTerminal(true);
		return $viewModel;
	}

	public function getaddlivraisonadresseAction()
	{
		$idadresse = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$IdCostomer = (int) $this->getEvent()->getRouteMatch()->getParam('idcostomer');
		$adressse = null;
		if ($idadresse > 0) {
			// $adressse=new HdAdresseLivraison();
			$adressse = $this->getEntityManager()->find('Admin\Entity\HdAdresseLivraison', $idadresse);
			if ($adressse) {
				if ($adressse->getIdCostomer() > 0)
					$IdCostomer = $adressse->getIdCostomer();
			}
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'adresse' => $adressse,
			'idcostomer' => $IdCostomer
		))->setTerminal(true);
		return $viewModel;
	}

	// getcontactlivraison
	public function getcontactlivraisonAction()
	{
		$idContact = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$contact = new Contact();
		if ($idContact > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.idcontact = :idcontact')->setParameter('idcontact', $idContact);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$contact = $rs[0];
				$json = array(
					'email' => $contact->getEmailcontact(),
					'tel' => $contact->getPhone(),
					'prenom' => $contact->getFirstname(),
					'nom' => $contact->getLastname(),
					'fax' => $contact->getFax()
				);
			}
		}
		echo json_encode($json);
		exit();
	}

	public function detaillivraisonadresseAction()
	{
		$idadresse = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$idetat = (int) $this->getEvent()->getRouteMatch()->getParam('idetat');
		$datenow = new \Datetime();
		$expedition = array();
		if ($idetat == 1) {
			$action = 'expidition';
		} elseif ($idetat == 2) {
			$action = 'receptions';
		}
		$adressse = null;
		$adresssehascmd = null;
		if ($idadresse > 0) {
			$adresssehascmd = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $idadresse);
			if ($adresssehascmd) {
				$adressse = $adresssehascmd->getIdAdresseLivraison();
				$expedition = $this->getEntityManager()->getRepository('Admin\Entity\HdExpeditionCmdHasAdress')->findBy([
					'idCmdHasAdresse' => $adresssehascmd->getId()
				], []);
			}
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'adresssehascmd' => $adresssehascmd,
			'adresse' => $adressse,
			'action' => $action,
			'datenow' => $datenow,
			'expedition' => $expedition
		))->setTerminal(true);
		return $viewModel;
	}

	public function getdocumentattacheAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		// if ($idjob > 0) {
		// $job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $idjob );
		// $dh = new HdDocumentAttacher();
		// $qb = $this->getEntityManager ()->createQueryBuilder ();
		// $qb->select ( 'd' )->from ( 'Admin\Entity\HdDocumentAttacher', 'd' )
		// ->where ( 'd.idjob = :idjob' )
		// ->setParameter ( 'idjob', $job->getIdjob () );
		// $DocumentAttacher = $qb->getQuery ()->getResult ();
		// if (count ( $DocumentAttacher ) > 0) {
		// foreach ( $DocumentAttacher as $da ) {

		// }
		// }
		// $quantitenoassocier = $job->getQuantity () - $job->getQuantiteExpedieJob ();
		// }
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'idjob' => $idjob
		))->setTerminal(true);
		return $viewModel;
	}

	// get all documentattache
	public function sourcedatatabledocumentattacheAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$cacheId = time();

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$tabjson = array();

		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('d')->from('Admin\Entity\HdDocumentAttacher', 'd')->where('d.idjob = :idjob')->setParameter('idjob', $job->getIdjob())->orderBy('d.id', 'DESC');

			if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
				$qb->andWhere('d.ispartageclient = 1');
			}
			if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
				$qb->andWhere('d.ispartagefrs = 1');
			}

			$DocumentAttacher = $qb->getQuery()->getResult();
			if (count($DocumentAttacher) > 0) {
				foreach ($DocumentAttacher as $da) {
					// /$da=new HdDocumentAttacher();
					$tabvalues = array();
					// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
					$tabvalues[] = '';
					$tabvalues[] = ($da->getNamedoc() != null) ? $da->getNamedoc() : '--';
					$tabvalues[] = ($da->getTypedocument() != null) ? $da->getTypedocument() : '--';
					$tabvalues[] = ($da->getDategenerated() != null) ? $da->getDategenerated()->format('d-m-Y') : '--';
					$tabvalues[] = ($da->getUsergenerated() != null) ? $da->getUsergenerated() : '--';

					$tabvalues[] = (($da->getIssigne() != null) ? $da->getIssigne() : '--');
					// $tabvalues [] = ($ad->getIsDefault() != null) ? $ad->getIsDefault(): '';

					// <th>Version</th>
					$btn_delete = "";
					$btn_show_pdf = "";
					if ($da->getPath() != null) {
						if (file_exists('public/' . $da->getPath() . '/' . $da->getNamedoc())) {
							$mediapdf = $domaine . '/' . $da->getPath() . $da->getNamedoc() . "?" . $cacheId;
							$btn_show_pdf = '<a target="__blank" href="' . $mediapdf . '" class="btn btn-xs green" data-toggle="tooltip" title="Télecharger PDF"><i class="fa fa-file-pdf-o"></i></a>';
						}
					}
					$btn_activer_desactiver_Frs = '';
					$btn_activer_desactiver_clt = '';
					if ($loggedUser->getRankuser() != 0 && $loggedUser->getRankuser() != 11) {
						$span_activeFrs = '<span class="label label-sm label-danger">Non</span>';
						$actionfrs = 'Activer Frs';
						$fafrs = "fa-eye";
						if ($da->getIspartagefrs() == 1) {
							$span_activeFrs = '<span class="label label-sm label-success">Oui</span>';
							$actionfrs = "Désactiver Frs";
							$fafrs = "fa-eye-slash";
						}
						$tabvalues[] = $span_activeFrs;
						$btn_activer_desactiver_Frs = '<button onclick="ADDocument(' . $da->getId() . ',0,0)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fafrs . '"></i> ' . $actionfrs . '</button><br>';

						$span_activeClient = '<span class="label label-sm label-danger">Non</span>';
						$actionclt = 'Activer client';
						$faclt = "fa-eye";
						if ($da->getIspartageclient() == 1) {
							$span_activeClient = '<span class="label label-sm label-success">Oui</span>';
							$actionclt = "Désactiver client";
							$faclt = "fa-eye-slash";
						}
						$tabvalues[] = $span_activeClient;
						$btn_activer_desactiver_clt = '<button onclick="ADDocument(' . $da->getId() . ',1,0)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $faclt . '"></i> ' . $actionclt . '</button><br>';
					}
					// $btn_activer_desactiver_Client = '<button onclick="ADDocument(' . $da->getId() . ')" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fa . '"></i> ' . $action . '</button>';
					// $btn_show='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-search-plus"></i></a>';
					// $btn_show = '<a href="javascript:;" onclick="getformdocument(' . $da->getId() . ',0)" class="btn btn-sm blue filter-cancel btn-xs"><i class="fa fa-edit"></i> Editer</a>';

					// $btn_delete = '<button onclick="DLadresse(' . $da->getId () . ')" class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i> Supprimer</button>';
					// $btn_edite='<a href="javascript:;" onclick="getformaddadresse('.$ad->getId ().',0)" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
					// $btn_del='<a href="javascript:;" onclick="DLaddadresse('.$ad->getId ().')" class="btn btn-xs red"><i class="fa fa-trash-o"></i></a>';
					$tabvalues[] = $btn_activer_desactiver_clt . ' ' . $btn_activer_desactiver_Frs . ' ' . $btn_delete . ' ' . $btn_show_pdf;

					$tabjson[] = $tabvalues;
				}
			}
			// $job=new Job();
			if ($job->getIfkquote() != null && (isset($loggedUser))) {
				$idDevis = $job->getIfkquote()->getId();
				// get document attacher devis
				$qb = $this->getEntityManager()->createQueryBuilder();
				$select = $qb->select('f')->from('Admin\Entity\HdFilesQuote', 'f')->where('f.idfkquote = :idfkquote')->setParameter('idfkquote', $idDevis);
				// Si le cas client on affiche que ses fichiers
				// $loggedUser=new User();
				/*
				 * if ($loggedUser->getRankuser () == 0 || $loggedUser->getRankuser () == 11) {
				 * $select->andWhere ( 'f.idfkuser = :idfkuser' )->setParameter ( 'idfkuser', $loggedUser->getIduser () );
				 * }
				 */
				if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
					$qb->andWhere('f.ispartageclient = 1');
				}
				if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
					$qb->andWhere('f.ispartagefrs = 1');
				}
				$select->orderBy('f.id', 'DESC');
				$files = $qb->getQuery()->getResult();

				if (count($files) > 0) {
					foreach ($files as $f) {
						// $f=new HdFilesQuote();

						$tabvalues = array();
						$tabvalues[] = '';
						// <th>Documents</th>
						$tabvalues[] = $f->getFilename();
						// <th>Type</th>
						$tabvalues[] = $f->getFiletype();
						// <th>date</th>
						$tabvalues[] = ($f->getFiledate() != null) ? $f->getFiledate()->format('d-m-Y') : '--';

						// <th>Emetteur</th>

						$nameUser = '';
						if ($f->getIdfkuser() > 0) {
							$nameUser = $admin_tools->getNameUser($f->getIdfkuser());
						}
						$tabvalues[] = $nameUser;
						$tabvalues[] = '--';
						$btn_activer_desactiver_Frs = '';
						$btn_activer_desactiver_clt = '';
						if ($loggedUser->getRankuser() != 0 && $loggedUser->getRankuser() != 11) {
							$span_activeFrs = '<span class="label label-sm label-danger">Non</span>';
							$actionfrs = 'Activer Frs';
							$fafrs = "fa-eye";
							if ($f->getIspartagefrs() == 1) {
								$span_activeFrs = '<span class="label label-sm label-success">Oui</span>';
								$actionfrs = "Désactiver Frs";
								$fafrs = "fa-eye-slash";
							}
							$tabvalues[] = $span_activeFrs;
							$btn_activer_desactiver_Frs = '<button onclick="ADDocument(' . $f->getId() . ',0,1)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $fafrs . '"></i> ' . $actionfrs . '</button><br>';

							$span_activeClient = '<span class="label label-sm label-danger">Non</span>';
							$actionclt = 'Activer Clt';
							$faclt = "fa-eye";
							if ($f->getIspartageclient() == 1) {
								$span_activeClient = '<span class="label label-sm label-success">Oui</span>';
								$actionclt = "Désactiver Frs";
								$faclt = "fa-eye-slash";
							}
							$tabvalues[] = $span_activeClient;
							$btn_activer_desactiver_clt = '<button onclick="ADDocument(' . $f->getId() . ',1,1)" class="btn btn-sm purple filter-cancel btn-xs"><i class="fa ' . $faclt . '"></i> ' . $actionclt . '</button><br>';
						}
						// <th>Action</th>
						$path = base64_decode($f->getFilepath());
						$fileName = $f->getFilename();
						$tab = explode('.', $fileName);
						$extension = null;
						$btn_show = '';
						if (count($tab) > 0) {
							$extension = $tab[1];
						}

						if ($extension != null) {
							if (
								in_array($extension, array('jpg','gif','png'))
							) {
								$btn_show = '<a href="/' . $path . '" class="fancybox-button btn btn-xs yellow" rel="gallery" data-rel="fancybox-button"><i class="fa fa-search"></i></a>';
								
								/* if ($extension == 'pdf') {
									$btn_show = '<a href="/' . $path . '" class="fancybox-button btn btn-xs blue" rel="gallery" data-fancybox-type="iframe"><i class="fa fa-file-pdf-o"></i></a>';
								}	*/
							} else {
								$btn_show = '<a href="/download_file/' . $f->getId() . '" class="btn btn-xs blue"><i class="fa fa-download"></i></a>';
							}
						}

						$btn_delete = '<button type="button" onclick="DLFILES(' . $f->getId() . ',2)" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
						// $btn_edit = '<button type="button" onclick="EDIT_DESC(' . $f->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
						$tabvalues[] = $btn_activer_desactiver_clt . ' ' . $btn_activer_desactiver_Frs . ' ' . $btn_delete . $btn_show;

						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function getformallpriviewbatAction()
	{
		$idfilebat = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$media = null;
		$tab_img = null;
		$cacheId = time();
		if ($idfilebat > 0) {
			$success = false;
			$Media = $this->getEntityManager()->find('Admin\Entity\Media', $idfilebat);
			$config = $this->getServiceLocator()->get('config');
			$domaine = $config['module_config']['domaine'];
			if ($Media) {
				// $path_upload = $config ['module_config'] ['upload_location'];
				// $Media=new Media();
				$tools_config = $config['tools_config']['ROOT_DIR'];

				$_destinationPath = $tools_config . 'public/' . $Media->getPathname();
				$jobNumber = $Media->getIdjobs()->getJobnumber();
				$newNamePdf = $Media->getMedianamebat();

				$Pdftopng_tools = $this->PdftopngTools();

				// delet les vignettes
				// foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
				// // générer les vignettes
				// unlink($elm);
				// }

				// var_dump($jobNumber);
				// var_dump($_destinationPath);
				// var_dump($newNamePdf);
				if ($Pdftopng_tools->createPdfPreview($newNamePdf, $_destinationPath, $jobNumber, 1)) {
					foreach (glob($_destinationPath . '/' . $jobNumber . "*large.jpg") as $elm) {
						// générer les vignettes

						// $tab_img[]=$elm;
						$tab_imgL[] = $domaine . '/' . $Media->getPathname() . "/" . $jobNumber . "-01-large.jpg?" . $cacheId;
					}
					/*
					 * foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
					 * // générer les vignettes
					 * $tab_img["medium"][]=$elm;
					 * }
					 * foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
					 * // générer les vignettes
					 * $tab_img["small"][]=$elm;
					 * }
					 */
					// foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg large") as $elm) {
					// // générer les vignettes
					// $tab_img[]=$elm;
					// }
					// foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg large") as $elm) {
					// // générer les vignettes
					// $tab_img[]=$elm;
					// }
					$success = true;
				}
			}
		}
		// var_dump($tab_img);
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'idbat' => $idfilebat,
			'tab_img' => $tab_imgL
		))->setTerminal(true);
		return $viewModel;
	}

	public function getassoslivraisonadresseAction()
	{
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$job = null;
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$quantitenoassocier = null;
		$quantiteadress = 0;
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
			$dh = new HdCommandeHasAdresseLivraison();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idCommande = :idCommande')->setParameter('idCommande', $job->getIdjob());
			$adressescmd = $qb->getQuery()->getResult();
			if (count($adressescmd) > 0) {
				$quantiteadress = 0;
				foreach ($adressescmd as $dh) {
					$quantiteadress += $dh->getQuantite();
				}
			}
			$quantitenoassocier = $job->getQuantity() - $job->getQuantiteExpedieJob();
		}
		// var_dump($loggedUser);
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'job' => $job,
			'quantiteadress' => $quantiteadress,
			'quantitenoassocier' => $quantitenoassocier,
			'loggedUser' => $loggedUser
		))->setTerminal(true);
		return $viewModel;
	}

	// uploaddocattach
	public function uploaddocattachAction()
	{
		$logFile = 'public/log/controller_commande_uploaddocattache.log';
		ini_set('error_log', $logFile);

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

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('type');

		$admin_tools = $this->AdminTools();

		if ($this->getRequest()->isPost()) {

			error_log("doc arrache job id " . $idjob);

			if ($idjob > 0) {

				$dateNow = new \DateTime();
				$folderYear = $dateNow->format('Y');

				$jobNumber = 0;

				// $job = $this->getEntityManager ()->find ( 'Admin\Entity\Job', $idjob );

				// if (isset ( $job )) {

				// $jobNumber = $job->getJobnumber ();
				// if ($job->getIdFkSupplier () != null)
				// $numfournisseur = $job->getIdFkSupplier ()->getId ();
				// error_log ( "numfournisseur" . $numfournisseur );
				// }
				// var_dump($path_upload);

				// type =0 pas de signature

				$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/Commandes/' . $idjob . '/';
				$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/Commande/' . $idjob . '/';

				// Get the original file name from $_FILES
				$file_name = $_FILES['file']['name'];
				$file_name = preg_replace("/[^a-zA-Z0-9.]/", "", $file_name);
				$pathRootOldPdf = $_destinationPath2 . '/' . $file_name;

				// Create target dir
				if (!file_exists($_destinationPath2)) {
					if (!mkdir($_destinationPath2, 0777, true)) {
						error_log('Echec lors de la création des répertoires qui contient les pdf...');
						// var_dump('Echec lors de la création des répertoires qui contient les pdf...');
					}
				}
				$nameUser = null;
				if (move_uploaded_file($_FILES["file"]["tmp_name"], $pathRootOldPdf)) {
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
					$_path = $path_upload . "/" . $folderYear . '/Commande/' . $idjob . '/';

					$ext = pathinfo($file_name, PATHINFO_EXTENSION);
					$type = "";
					if ($ext == 'msg') {
						$type = "Email";
					}
					$tabimg = [
						'PPM',
						'PGM',
						'PBM',
						'PNM',
						'tiff',
						'bmp',
						'jpeg',
						'jpg',
						'gif',
						'png'
					];
					if (in_array($ext, $tabimg)) {
						$type = "Image";
					}
					if ($ext == 'zip') {
						$type = "Archive";
					}
					// xls,xlsx,doc,docx
					$tabxls = [
						'xls',
						'xlsx',
						'doc',
						'docx'
					];
					if (in_array($ext, $tabxls)) {
						$type = "Document";
					}
					$ispartagefrs = null;
					$ispartageclient = null;
					// detect si un fornisseur ou si un client qui telecharge document
					if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
						// client
						$ispartageclient = 1;
					}
					if (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
						// Frs
						$ispartagefrs = 1;
					}
					$data = array(
						'ID' => 0,
						'job_idJob' => $idjob,
						'Dategenerated' => $dateNow,
						'Isimprimer' => 0,
						'Issigne' => 0,
						'Namedoc' => $file_name,
						'Path' => $_path,
						'Typedocument' => $type,
						'Usergenerated' => $nameUser,
						'Idfkuser' => $loggedUser->getIduser(),
						'idfksupplier' => 0,
						'Ispartageclient' => $ispartageclient,
						'Ispartagefrs' => $ispartagefrs
					);

					$document = $admin_tools->managefileattachement($data);

					if (($loggedUser->getRankuser() == 11 || $loggedUser->getRankuser() == 0) && $document != null) {
						// relance bat vers fab
						$url = null;
						$cacheId = time();
						if ($document->getPath() != null) {
							if (file_exists('public/' . $document->getPath() . '/' . $document->getNamedoc())) {
								$url = $domaine . '/' . $document->getPath() . $document->getNamedoc() . "?" . $cacheId;
								// $btn_show_pdf = '<a target="__blank" href="' . $mediapdf . '" class="btn btn-xs green" data-toggle="tooltip" title="Télecharger PDF"><i class="fa fa-file-pdf-o"></i></a>';
							}
						}
						$admin_tools->sendmailfrs1($idjob, null, 2, $url);
					}
				} else {
					error_log("No depace file");
				}
			}
		}
		exit();
	}

	public function uploadfilesbatAction()
	{

		$logFile = 'public/log/controller_commande_uploadfiles.log';
		ini_set('error_log', $logFile);

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('type');

		if ($this->getRequest()->isPost()) {
			if ($idjob > 0) {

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

				$from_mail = $support_mail;
				$numfournisseur = 0;
				$jobNumber = 0;
				$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

				if (isset($job)) {

					$jobNumber = $job->getJobnumber();
					if ($job->getIdFkSupplier() != null)
						$numfournisseur = $job->getIdFkSupplier()->getId();
					error_log("numfournisseur" . $numfournisseur);
				}
				// var_dump($path_upload);
				if ($type == 0) {
					$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
					$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
				} else {
					$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/PROD';
					$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/PROD';
				}

				// Get the original file name from $_FILES
				$file_name = $_FILES['file']['name'];
				// Remove any characters you don't want
				// The below code will remove anything that is not a-z, 0-9 or a dot.
				$file_name = preg_replace("/[^a-zA-Z0-9.]/", "", $file_name);

				// version
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('MAX(jb.versionbat) AS version')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idjob)->orderBy('jb.idjobbat', 'DESC');

				$fichiers = $qb->getQuery()->getResult();

				$version = 0;


				if (count($fichiers) > 0) {
					$version = ((int) $fichiers[0]["version"]) + 1;
				}
				$ext = pathinfo($file_name, PATHINFO_EXTENSION);
				if ($version > 0) {
					if ($ext == "pdf") {
						$batSansExtention = explode('.pdf', $file_name);

						$file_nametmp = $batSansExtention[0] . '_v' . $version;
						$newNamePdf = $jobNumber . '_' . $file_nametmp . '.pdf';
					} else {
						$batSansExtention = explode('.' . $ext, $file_name);

						$file_nametmp = $batSansExtention[0] . '_v' . $version;
						$newNamePdf = $jobNumber . '_' . $file_nametmp . '.' . $ext;
					}
				} else {
					$newNamePdf = $jobNumber . '_' . $file_name;
				}
				$pathRootOldPdf = $_destinationPath2 . '/' . $file_name;
				$pathRootNewNamePdf = $_destinationPath2 . '/' . $newNamePdf;
				$pathRootNewNamePdfclient = $_destinationPath . '/CLIENT_' . $newNamePdf;
				if ($type == 0) {
					$path_a_encoder = $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT'; // . $newNamePdf
				} else {
					$path_a_encoder = $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/PROD'; // . $newNamePdf
				}

				// Create target dir
				// error_log ( "Create target dir ".$_destinationPath2);
				if (!file_exists($_destinationPath2)) {
					if (!mkdir($_destinationPath2, 0777, true)) {
						error_log('Echec lors de la création des répertoires qui contient les pdf...');
					}
				}

				$admin_tools = $this->AdminTools();
				if (move_uploaded_file($_FILES["file"]["tmp_name"], $pathRootOldPdf)) {
					/*
					 * if ($type == 0) {
					 * if(file_exists($pathRootOldPdf)){
					 * //add back grand
					 * $img_file = "http://" . $_SERVER ['HTTP_HOST'] .'/img/cover_BAT.png';
					 * error_log('path client '.$pathRootNewNamePdfclient);
					 * $admin_tools->coverimagepdf($img_file,$pathRootOldPdf,$pathRootNewNamePdfclient,$nbrpage=1);
					 *
					 * }
					 * }
					 */

					error_log('rename ' . $pathRootOldPdf);
					error_log('avec ' . $pathRootNewNamePdf);
					if (rename($pathRootOldPdf, $pathRootNewNamePdf)) {

						// 1 - stocker dans la table Media
						$data_media = array(
							'PATHNAME' => $path_a_encoder,
							'DATE' => $dateNow,
							'TOKENMEDIABAT' => md5($newNamePdf),
							'MEDIANAMEBAT' => $newNamePdf,
							// 'MEDIANAMEBATCLIENT' => 'CLIENT_'.$newNamePdf,
							// 'MEDIANAMEBATSIGNEE' => 'SIGNE_'.$newNamePdf,
							'IDJOBS' => $job,
							'COMMENTSID' => null,
							'ISPRODFILE' => $type
						);

						$tools_madia = $admin_tools->manageMedia($data_media);
						// error_log(print_r($tools_madia->getId(),true));
						// error_log('ici');
						if ($tools_madia != null) {

							// 2 - stocker dans la table Jobbat
							$data_job_bat = array(
								'VERSIONBAT' => $version,
								'IDJOB' => $job,
								'IDMEDIA' => $tools_madia
							);

							$tools_id_file_bat = $admin_tools->manageFileBat($data_job_bat);

							// 3 - update status la table Job
							$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 3);

							$data_Job = array(
								'JOB_ID' => $idjob,
								'JOB_STATEID' => $Statut
							);
							$tool_job = $admin_tools->manageJob($data_Job);

							error_log("send mail notification   type=RECEPTIONNE_ELL_BAT " . $type);
							if ($type == 0 && isset($job)) {
								// Cloture de la tache BAT en AEL
								$admin_tools->closeAutoTask(null, null, 'BAT reçu', '', $idjob, 'BAT en AEL');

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
								$tools_id_notif = $admin_tools->manageNotifications($data_notifications);
								if ($tools_id_notif != null) {
									// idfkclient
									$idClient = $job->getCustomerid();
									// User concernée ($idNotif, $ranks = array(), $idFrs = 0, $idClient = 0)
									$succ = $admin_tools->addNotifUsers($tools_id_notif, array(), 0, $idClient);
								}
								// send mail type BAT VALIDE or RETOUR
								$type_mail = "RECEPTIONNE_ELL_BAT";

								// 4 - event

								$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
								$typeEvent = $type_mail;
								// $detail_ref = '';
								// if (isset($reference)) {
								// $detail_ref = ', Référence : ' . $reference;
								// }
								$contentEvent = "Nouveau élement reçu pour la commande n° " . $job->getJobnumber() . ' télécharger par ' . $nameUser;
								$data_event = array(
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime(),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_ID_JOB' => $job->getIdjob(),
									'EVENT_ID_USER' => $loggedUser->getIduser()
								);
								$tools_id_event = $admin_tools->manageEvents($data_event);
								$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
								$dNow = new \DateTime();
								$newBodyMail = '';
								$TemplateName = '';
								$datas_template = $admin_tools->getContentTemplateMail($type_mail);
								if (count($datas_template) > 0) {
									$templateHtmlMail = $datas_template["contentEmail"];
									$TemplateName = $datas_template["nameEmail"];
									$from_mail = $datas_template["sourceMail"];
									$idClient = $job->getCustomerid();
									if ($idClient > 0) {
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
											if ($user != null) {
												$data_user = array(
													'id' => $user->getIduser(),
													'tokenbat' => md5($user->getIduser())
												);
												$user = $admin_tools->manageUser($data_user);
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
												$tool_job->getJobnumber(),
												($user != null) ? ($domaine . '/auto_login/' . $user->getTokenbat() . '/' . $tool_job->getIdjob()) : '',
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
												$TAB_CONFIGS_TEMPLATE = $admin_tools->GET_CONFIG_TYPE_CONTACTS_FOR_MAILS($idTemplateMail);

												$idFrs = 0;

												if ($job->getIdfksupplier() != null) {
													$idFrs = $tool_job->getIdfksupplier()->getId();
													// $emailFrs = $tool_job->getIdfksupplier()->getEmailcontact();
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

												// concernant HD
												// $tool_job=new Job();
												// $tool_job->getIfkquote();
												if (count($TAB_CONFIGS_TEMPLATE["CONFIG_HD"]) > 0) {
													foreach ($TAB_CONFIGS_TEMPLATE["CONFIG_HD"] as $typeContact) {
														if (
															!in_array($typeContact, array(
																'CHARGE AFFAIRE',
																'DEVISEUR'
															))
														) {
															$mail_bcc_array[] = $admin_tools->getAdresseMailTypeContactHD($typeContact);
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
																		$representative = $admin_tools->getRepresentative($job->getIfkquote()->getCommercialcode());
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
												error_log('MAIL TO : ');
												error_log(print_r($mail_to_array, true));
												error_log('MAIL BCC : ');
												error_log(print_r($mail_bcc_array, true));
												// $mail_to_array [] = $dev1_mail;

												//
												$date_send = new \DateTime();

												error_log("send mail");
												error_log(print_r($data, true));
												// $tool_send_mail=$admin_tools->generalSendMail($mail_to_array,$mail_bcc_array,$mail_subject,$template,$data,null,$from_mail);
												$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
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

												$tool_h_mail = $admin_tools->manageMailhisrorique($datah);
											}
										}
									} else {
										// message pas client
									}
								}
							}
						}

						if ($type == 0) {
							$Pdftopng_tools = $this->PdftopngTools();
							// delet les vignettes
							foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
								// générer les vignettes
								unlink($elm);
							}

							if ($Pdftopng_tools->createPdfPreview($newNamePdf, $_destinationPath, $jobNumber)) {
								// unlink ( $pathRootOldPdf );
								// return true;
							}
						}
					} else {
						error_log("erreur renomage");
					}
				} else {
					error_log("no depace file");
				}
			}
		}
		exit();
	}

	public function generatepriviewAction()
	{
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$idfilebat = $data_posted['id'];
			if ($idfilebat > 0) {
				$success = false;
				$Media = $this->getEntityManager()->find('Admin\Entity\Media', $idfilebat);
				$config = $this->getServiceLocator()->get('config');

				if ($Media) {
					// $path_upload = $config ['module_config'] ['upload_location'];
					// $Media=new Media();
					$tools_config = $config['tools_config']['ROOT_DIR'];

					$_destinationPath = $tools_config . 'public/' . $Media->getPathname();
					$jobNumber = $Media->getIdjobs()->getJobnumber();
					$newNamePdf = $Media->getMedianamebat();

					$Pdftopng_tools = $this->PdftopngTools();

					// delete les vignettes
					foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
						// générer les vignettes
						unlink($elm);
					}

					if ($Pdftopng_tools->createPdfPreview($newNamePdf, $_destinationPath, $jobNumber)) {
						// unlink ( $pathRootOldPdf );
						// return true;
						$success = true;
					}
				}
			}
		}
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function deleteAdresseLivraisonAction()
	{
		$success = true;
		$error = 0;
		$request = $this->getRequest();
		if ($request->isPost()) {

			$admin_tools = $this->AdminTools();
			$authenticationService = new AuthenticationService();
			$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
			$loggedUser = $authenticationService->getIdentity();
			$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					// 1 -Supprimer des adresse
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('adl')->from('Admin\Entity\HdAdresseLivraison', 'adl')->where('adl.id = :id')->setParameter('id', $id);
					$adlivs = $qb->getQuery()->getResult();
					if (count($adlivs) > 0) {
						foreach ($adlivs as $adliv) {

							// ENREGISTRER UN EVENEMENT
							// $adliv=new HdAdresseLivraison();
							$id_customer = $adliv->getIdCostomer();

							if ($id_customer > 0) {
								$typeEvent = 'SUPPRESSION_ADRESSE';
								$contentEvent = 'L \'adresse (n° : ' . $adliv->getId() . ') a été supprimé par ' . $nameUser;
								$data_event = array(
									'ID' => 0,
									'EVENT_TYPE' => $typeEvent,
									'EVENT_DATE' => new \DateTime(),
									'EVENT_CONTENT' => $contentEvent,
									'EVENT_COMMENT' => '',
									'EVENT_ID_CUSTOMER' => $id_customer,
									'EVENT_ID_USER' => $loggedUser->getIduser()
								);
								$tools_id_event = $admin_tools->manageEvents($data_event);
							}

							try {
								$this->getEntityManager()->remove($adliv);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								error_log($e);
								$error++;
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
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function deleteclientAction()
	{
		$success = true;
		$error = 0;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :id')->setParameter('id', $id);
					$contact = $qb->getQuery()->getResult();
					if (count($contact) > 0) {
						foreach ($contact as $c) {
							try {
								$this->getEntityManager()->remove($c);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								$error++;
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
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	//
	public function deletecommentaireAction()
	{
		$success = true;
		$error = 0;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')->from('Admin\Entity\Comment', 'c')->where('c.idcomment = :id')->setParameter('id', $id);
					$idcomment = $qb->getQuery()->getResult();
					if (count($idcomment) > 0) {
						foreach ($idcomment as $c) {

							try {
								$this->getEntityManager()->remove($c);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								$error++;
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
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function deletecontactAction()
	{
		$success = true;
		$error = 0;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.idcontact = :id')->setParameter('id', $id);
					$contact = $qb->getQuery()->getResult();
					if (count($contact) > 0) {
						foreach ($contact as $c) {

							$idFkSupplier = $c->getIdfksupplier();
							$idContact = $c->getIdcontact();

							try {
								$this->getEntityManager()->remove($c);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								$error++;
							}

							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('t')->from('Admin\Entity\Hdcontacthastype', 't')->where('t.idcontact = :contact')->setParameter('contact', $id)->orderBy('t.id', 'ASC');
							$query = $qb->getQuery();
							$types = $query->getResult();

							if (count($types) > 0) {
								foreach ($types as $t) {
									try {
										$this->getEntityManager()->remove($t);
										$this->getEntityManager()->flush();
									} catch (Exception $e) {
										$error++;
									}
									// $typ = $this->getEntityManager ()->find ( 'Admin\Entity\HdTypeContact', $t->getId() );
									// $typescontact[]=$typ;
								}
							}

							// Si on supprime le contact on supprime son compte User
							if ($idFkSupplier > 0 && $idContact > 0) {
								$qb = $this->getEntityManager()->createQueryBuilder();

								$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFkSupplier)->andWhere('u.idcontactsupplier = :idcontactsupplier')->setParameter('idcontactsupplier', $idContact);

								$results = $qb->getQuery()->getResult();
								if (count($results) > 0) {
									foreach ($results as $u) {
										try {
											$this->getEntityManager()->remove($u);
											$this->getEntityManager()->flush();
										} catch (Exception $e) {
											$error++;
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
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function deletefilesbatAction()
	{
		$success = true;
		$error = 0;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $id) {

					// 1 -Supprimer association fichier
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idmedia = :id')->setParameter('id', $id);
					$jobbat = $qb->getQuery()->getResult();
					if (count($jobbat) > 0) {
						foreach ($jobbat as $el) {
							try {
								$this->getEntityManager()->remove($el);
								$this->getEntityManager()->flush();
							} catch (Exception $e) {
								$error++;
							}
						}
						$fichier = $this->getEntityManager()->find('Admin\Entity\Media', $id);
						// $fichier=new HdFilesSupplier();
						$chemin_vers_fichier = $fichier->getPathname();

						// 2 -Supprimer la ligne fichier
						try {
							$this->getEntityManager()->remove($fichier);
							$this->getEntityManager()->flush();
						} catch (Exception $e) {
							$error++;
						}

						$Message = "The file does not exist";
						if (file_exists($chemin_vers_fichier)) {
							if (!unlink($chemin_vers_fichier)) {
								$Message = "Error deleting";
							} else {
								$Message = "Deleted";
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
		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}

	public function sourcedatatablecommentcommandeAction()
	{
		// log file
		$logFile = 'public/log/controller_commande.log';
		ini_set('error_log', $logFile);

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idjob > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('cmt')->from('Admin\Entity\Comment', 'cmt')->where('cmt.idjob = :id')->setParameter('id', $idjob)->orderBy('cmt.idcomment', 'DESC');

			$comments = $qb->getQuery()->getResult();

			if (count($comments) > 0) {
				foreach ($comments as $comt) {
					if ($comt->getUseriduser() != null && $loggedUser != null) {
						if (
							($comt->getUseriduser() == $loggedUser->getIduser()) || in_array($loggedUser->getRankuser(), array(
								3,
								5,
								6,
								7,
								1
							)) || ($comt->getIsclientcmt() == 1 && $loggedUser->getRankuser() == 0) || ($comt->getIsfournisseur() == 1 && $loggedUser->getRankuser() == 11)
						) {
							$tabvalues = array();
							// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
							$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $comt->getIdcomment() . '" />';

							$tabvalues[] = ($comt->getDatecomment() != null) ? $comt->getDatecomment()->format('d-m-Y H:i:s') : '--';

							$tabvalues[] = ($comt != null) ? $comt->getContentcomment() : '--';

							$user = null;
							if ($comt->getUseriduser() != null) {
								$user = $this->getEntityManager()->find('Admin\Entity\User', $comt->getUseriduser());
							}
							$tabvalues[] = ($user != null) ? $user->getFirstnameuser() . ' ' . $user->getLastnameuser() : '--';
							$fournisseur = "";
							if ($comt->getIsfournisseur()) {
								$fournisseur = "Fournisseur";
							}
							$tabvalues[] = $fournisseur;

							$btn_delete = "";
							if ($comt->getUseriduser() != null && $loggedUser != null) {
								if (($comt->getUseriduser() == $loggedUser->getIduser()) || ($loggedUser->getRankuser() == 3) || ($loggedUser->getRankuser() == 6) || ($loggedUser->getRankuser() == 5)) {
									$btn_delete = '<button onclick="DLcomantaire(' . $comt->getIdcomment() . ')"  class="btn btn-sm red filter-cancel btn-xs"><i class="fa fa-trash"></i> Supprimer</button>';
								}
							}
							$tabvalues[] = $btn_delete;
							$tabjson[] = $tabvalues;
						}
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	//
	public function sourcedatatablecommentcommandeprodAction()
	{
		// log file
		$logFile = 'public/log/controller_commande.log';
		ini_set('error_log', $logFile);

		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$qb = $this->getEntityManager()->createQueryBuilder();
		$tabjson = array();

		if ($idjob > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('cmt')->from('Admin\Entity\Comment', 'cmt')->where('cmt.idjob = :id')->andwhere('cmt.isfournisseur =1')->setParameter('id', $idjob)->orderBy('cmt.idcomment', 'DESC');

			$comments = $qb->getQuery()->getResult();

			if (count($comments) > 0) {
				foreach ($comments as $comt) {
					$tabvalues = array();
					// <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
					$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $comt->getIdcomment() . '" />';

					$tabvalues[] = ($comt->getDatecomment() != null) ? $comt->getDatecomment()->format('d-m-Y H:i:s') : '--';

					$tabvalues[] = ($comt != null) ? $comt->getContentcomment() : '--';
					$user = null;
					if ($comt->getUseriduser() != null) {
						$user = $this->getEntityManager()->find('Admin\Entity\User', $comt->getUseriduser());
					}
					$tabvalues[] = ($user != null) ? $user->getFirstnameuser() . ' ' . $user->getLastnameuser() : '--';

					$tabjson[] = $tabvalues;
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/*
	 * public function sourcedatatablehistoriquecommandeAction() {
	 * //log file
	 * $logFile = 'public/log/controller_commande.log';
	 * ini_set ( 'error_log', $logFile );
	 *
	 * $idjob = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	 *
	 * $qb = $this->getEntityManager ()->createQueryBuilder ();
	 * $tabjson = array ();
	 *
	 * if ($idjob > 0) {
	 * $qb = $this->getEntityManager ()->createQueryBuilder ();
	 * $qb->select ( 'jev' )->from ( 'Admin\Entity\jobevent', 'jev' )
	 * ->where ( 'jev.jobid = :id' )
	 * ->setParameter ( 'id', $idjob)
	 * ->orderBy('jev.id', 'DESC');
	 *
	 * $events = $qb->getQuery ()->getResult ();
	 *
	 * if (count ( $events ) > 0) {
	 * foreach ( $events as $evnt ) {
	 *
	 * //$evnt = new Jobevent();
	 *
	 *
	 * $tabvalues = array ();
	 * // <th class="table-checkbox"><input type="checkbox" class="group-checkable" data-set="#sample_1 .checkboxes" /></th>
	 * $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $evnt->getId() . '" />';
	 *
	 * $tabvalues [] = ($evnt != null) ? $evnt->getDatetime()->format ( 'd-m-Y h:i:s' ) : '--';
	 *
	 * $tabvalues [] = ($evnt != null) ? $evnt->getLabel(): '--';
	 *
	 * $tabvalues [] = ($evnt->getJobid() != null) ? $evnt->getJobid()->getTitle() : '--';
	 *
	 *
	 * $tabjson [] = $tabvalues;
	 * }
	 * }
	 * }
	 * $resultsajax = array (
	 * "aaData" => $tabjson
	 * );
	 * echo json_encode ( $resultsajax );
	 * exit ();
	 * }
	 */
	public function sourcedatatablehistoriquecommandeAction()
	{
		// $idDevis = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idjob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$job = $this->getEntityManager()->find('Admin\Entity\job', $idjob);
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$tabjson = array();
		if (isset($job)) {
			$admin_tools = $this->AdminTools();
			$qb = $this->getEntityManager()->createQueryBuilder();

			$qb->select('h')->from('Admin\Entity\HdEvents', 'h')->where('h.idjob = :idjob')->setParameter('idjob', $job->getIdjob());

			if ($job->getIfkquote() != null) {
				if (isset($loggedUser) && $loggedUser->getRankuser() == 0) {
					$qb->orwhere('h.iddevis = :idDevis AND h.typeevent in(:typeevent)')->setParameter('idDevis', $job->getIfkquote()->getId())->setParameter('typeevent', [
						"CREATION_DEVIS",
						"ACCEPTATION_DEVIS"
					]);
				} elseif (isset($loggedUser) && $loggedUser->getRankuser() == 11) {
					$qb->orwhere('h.iddevis = :idDevis AND h.typeevent in(:typeevent)')->setParameter('idDevis', $job->getIfkquote()->getId())->setParameter('typeevent', [
						"ACCEPTATION_DEVIS",
						"FORCAGE_OFFRE_PRIX",
						"DEMANDE_PRIX_FOURNISSEUR",
						"DEMANDE_PRIX_RENVOYE",
						"OFFRE_PRIX_FOURNISSEUR",
						"OFFRE_PRIX_RETENUE",
						"REFUS_OFFRE_PRIX",
						"SUPPRESSION_DEMANDE_PRIX",
						"SUPPRESSION_OFFRE_PRIX"
					]);
				} else {
					$qb->orwhere('h.iddevis = :idDevis')->setParameter('idDevis', $job->getIfkquote()->getId());
				}
			}
			$qb->orderBy('h.id', 'DESC');
			$results = $qb->getQuery()->getResult();

			if (count($results) > 0) {
				$findme = null;
				if ($job->getIdfksupplier() != null) {
					$findme = '(' . $job->getIdfksupplier()->getCode() . ')';
				}

				foreach ($results as $h) {
					if (isset($loggedUser) && ($loggedUser->getRankuser() == 0 || $loggedUser->getRankuser() == 11)) {
						if ($h->getTypeevent() == "ACCEPTATION_DEVIS" || $h->getTypeevent() == "CREATION_DEVIS") {

							// $h=new HdEvents();
							$tabvalues = array();
							// <th>Type d'événement</th>
							$tabvalues[] = $h->getTypeevent();
							// <th>Date d'événement</th>
							$tabvalues[] = (null != $h->getDateevent()) ? $h->getDateevent()->format('d-m-Y H:i:s') : '';
							// <th>Contenu</th>
							$tabvalues[] = $h->getContentevent();
							// <th>Utilisateur</th>
							$tabvalues[] = $admin_tools->getNameUser($h->getIduser());
							$tabjson[] = $tabvalues;
						} else {
							if ($findme != null) {
								$mystring = $h->getContentevent();

								$pos = strpos($mystring, $findme);
								if ($pos !== false) {

									$tabvalues = array();
									// <th>Type d'événement</th>
									$tabvalues[] = $h->getTypeevent();
									// <th>Date d'événement</th>
									$tabvalues[] = (null != $h->getDateevent()) ? $h->getDateevent()->format('d-m-Y H:i:s') : '';
									// <th>Contenu</th>
									$tabvalues[] = $h->getContentevent();
									// <th>Utilisateur</th>
									$tabvalues[] = $admin_tools->getNameUser($h->getIduser());
									$tabjson[] = $tabvalues;
								}
							}
						}
					} else {
						// $h=new HdEvents();
						$tabvalues = array();
						// <th>Type d'événement</th>
						$tabvalues[] = $h->getTypeevent();
						// <th>Date d'événement</th>
						$tabvalues[] = (null != $h->getDateevent()) ? $h->getDateevent()->format('d-m-Y H:i:s') : '';
						// <th>Contenu</th>
						$tabvalues[] = $h->getContentevent();
						// <th>Utilisateur</th>
						$tabvalues[] = $admin_tools->getNameUser($h->getIduser());
						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function formaddcommentAction()
	{
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		// var_dump($loggedUser);
		$success = true;
		$tools_id_comment = 0;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$COMMENT_isready_admin = 0;
			$COMMENT_readyclient = 1;
			$COMMENT_readyfrs = 1;
			if ($loggedUser->getRankuser() == 11) {
				$COMMENT_isready_admin = 1;
				$COMMENT_readyclient = 0;
				$COMMENT_readyfrs = 0;
			}
			if ($loggedUser->getRankuser() == 0) {
				$COMMENT_isready_admin = 1;
				$COMMENT_readyclient = 0;
				$COMMENT_readyfrs = 0;
			}

			if ($data_posted["COMMENT_Frs"] == 'on') {
				$COMMENT_readyfrs = 1;
			}
			if ($data_posted["COMMENT_CLient"] == 'on') {
				$COMMENT_readyclient = 1;
			}
			$data_comment = array(
				"ID" => 0,
				"COMMENT_DATE_CREATION" => new \DateTime(),
				"COMMENT_ID_USER" => ($loggedUser) ? $loggedUser->getIduser() : "",
				"COMMENT_CONTENT" => (isset($data_posted["COMMENT_CONTENT"])) ? $data_posted["COMMENT_CONTENT"] : "",
				"COMMENT_IDJOB" => (isset($data_posted["COMMENT_IDJOB"])) ? $data_posted["COMMENT_IDJOB"] : "",
				"COMMENT_Frs" => (isset($data_posted["COMMENT_Frs"])) ? (($data_posted["COMMENT_Frs"] == 'on') ? 1 : 0) : 0,
				"COMMENT_isready_admin" => $COMMENT_isready_admin,
				"COMMENT_readyclient" => $COMMENT_readyclient,
				"COMMENT_readyfrs" => $COMMENT_readyfrs,
				"COMMENT_CLient" => (isset($data_posted["COMMENT_CLient"])) ? (($data_posted["COMMENT_CLient"] == 'on') ? 1 : 0) : 0
			);
			$tools_id_comment = $admin_tools->manageComment($data_comment);

			if ($data_posted["COMMENT_IDJOB"] && $data_posted["COMMENT_Frs"] == 'on') {

				$job = $this->getEntityManager()->find('Admin\Entity\Job', $data_posted["COMMENT_IDJOB"]);
				if ($job->getFrsname()) {
					// relance bat vers frs
					$admin_tools->sendmailfrs1($data_posted["COMMENT_IDJOB"], $data_posted["COMMENT_CONTENT"], 0);
				}
			}
			if ($loggedUser->getRankuser() == 11 || $loggedUser->getRankuser() == 0) {
				// relance bat vers fab
				$admin_tools->sendmailfrs1($data_posted["COMMENT_IDJOB"], $data_posted["COMMENT_CONTENT"], 1);
			}
			if ($tools_id_comment != null) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Commentaire créer avec succès.<p>';
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message
		);
		return new JsonModel($responseJson);
		exit();
	}

	public function formaddadressedeatailAction()
	{
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$success = true;
		$tools = null;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$dataadresseL = array(
				"id" => (isset($data_posted["ID_LIV_COMMANDE_ADRESS"])) ? $data_posted["ID_LIV_COMMANDE_ADRESS"] : "",
				// "quantite_Prevu" => (isset ( $data_posted ["quantite_Prevu"] )) ? $data_posted ["quantite_Prevu"] : "",
				"DATE_Prevu" => (isset($data_posted["DATE_Prevu"])) ? $data_posted["DATE_Prevu"] : "",
				"DATE_expedition" => (isset($data_posted["DATE_expedition"])) ? $data_posted["DATE_expedition"] : "",
				"num_bon_liv" => (isset($data_posted["num_bon_liv"])) ? $data_posted["num_bon_liv"] : "",
				"Transporteur" => (isset($data_posted["Transporteur"])) ? $data_posted["Transporteur"] : "",

				"Daterecu" => (isset($data_posted["Daterecu"])) ? $data_posted["Daterecu"] : "",
				"Idcustomer" => (isset($data_posted["Idcustomer"])) ? $data_posted["Idcustomer"] : "",
				"Etatexpdie" => (isset($data_posted["Etatexpdie"])) ? $data_posted["Etatexpdie"] : ""
			);

			$tools = $admin_tools->manageCommandeHasAdresseLivraison($dataadresseL);

			if ($tools != null) {
				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Adresse créer avec succès.<p>';
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message
		);
		return new JsonModel($responseJson);
		exit();
	}

	public function formaddadresseAction()
	{
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$success = true;
		$tools_id_adresse = 0;
		$tools = null;
		$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
		$message = '<p>Erreur d\'enregistrement.<p>';
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			$idAdr = (isset($data_posted["ID_LIV"])) ? $data_posted["ID_LIV"] : "";

			$dataadresseL = array(
				"ID" => $idAdr,
				"Libelle" => (isset($data_posted["Libelle"])) ? $data_posted["Libelle"] : "",
				"Adresse1" => (isset($data_posted["Adresse1"])) ? $data_posted["Adresse1"] : "",
				"Adresse2" => (isset($data_posted["Adresse2"])) ? $data_posted["Adresse2"] : "",
				"Adresse3" => (isset($data_posted["Adresse3"])) ? $data_posted["Adresse3"] : "",
				"Adresse4" => (isset($data_posted["Adresse4"])) ? $data_posted["Adresse4"] : "",
				"CodePostal" => (isset($data_posted["CodePostal"])) ? $data_posted["CodePostal"] : "",
				"Ville" => (isset($data_posted["Ville"])) ? $data_posted["Ville"] : "",
				"Pays" => (isset($data_posted["Pays"])) ? $data_posted["Pays"] : "",

				"IsAdresseFacture" => (isset($data_posted["IsAdresseFacture"])) ? $data_posted["IsAdresseFacture"] : "",
				"IsDefault" => (isset($data_posted["IsDefault"])) ? $data_posted["IsDefault"] : "",
				"IdCostomer" => (isset($data_posted["IdCostomer"])) ? $data_posted["IdCostomer"] : "",

				"Codeclient" => (isset($data_posted["Codeclient"])) ? $data_posted["Codeclient"] : "",
				"Nomclient" => (isset($data_posted["Nomclient"])) ? $data_posted["Nomclient"] : "",
				"Nomcontact" => (isset($data_posted["Nomcontact"])) ? $data_posted["Nomcontact"] : "",
				"Telephone" => (isset($data_posted["Telephone"])) ? $data_posted["Telephone"] : "",
				"Prenomcontact" => (isset($data_posted["Prenomcontact"])) ? $data_posted["Prenomcontact"] : "",
				"Email" => (isset($data_posted["Email"])) ? $data_posted["Email"] : "",
				"Fax" => (isset($data_posted["Fax"])) ? $data_posted["Fax"] : ""
			);

			$tools = $admin_tools->manageAdresseLivraison($dataadresseL);

			if ($tools != null) {

				$tools_id_adresse = $tools->getId();

				$idCustomer = (isset($data_posted["IdCostomer"])) ? $data_posted["IdCostomer"] : 0;
				if ($idCustomer > 0) {

					$nameCustomer = $admin_tools->getNameCustomer($idCustomer);
					// ENREGISTRER UN EVENEMENT
					$authenticationService = new AuthenticationService();
					$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
					$loggedUser = $authenticationService->getIdentity();
					$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

					$typeEvent = 'CREATION_ADRESSE';
					$contentEvent = 'Nouvelle adresse (n° : ' . $tools_id_adresse . ') ajoutée pour le client ' . $nameCustomer . ' par ' . $nameUser;
					if ($idAdr > 0) {
						$typeEvent = 'MODIFICATION_ADRESSE';
						$contentEvent = 'Adresse (n° : ' . $tools_id_adresse . ') mis à jour avec succès pour le client ' . $nameCustomer . ' par ' . $nameUser;
					}

					$data_event = array(
						'ID' => 0,
						'EVENT_TYPE' => $typeEvent,
						'EVENT_DATE' => new \DateTime(),
						'EVENT_CONTENT' => $contentEvent,
						'EVENT_COMMENT' => '',
						'EVENT_ID_CUSTOMER' => $idCustomer,
						'EVENT_ID_USER' => $loggedUser->getIduser()
					);
					$tools_id_event = $admin_tools->manageEvents($data_event);
				}

				$title = '<i style="font-size:22px" class="fa fa-check"></i> Succès';
				$message = '<p>Adresse créer avec succès.<p>';
			}
		}
		$responseJson = array(
			'success' => $success,
			'title' => $title,
			'message' => $message,

			'idadresse' => $tools_id_adresse
		);
		return new JsonModel($responseJson);
		exit();
	}

	public function priseenchargecommandeAction()
	{
		$success = false;
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$request = $this->getRequest();
		$admin_tools = $this->AdminTools();

		$dateNow = new \DateTime();
		if ($request->isPost()) {
			// log file
			$logFile = 'public/log/priseenchargecommande.log';
			ini_set('error_log', $logFile);
			$batdate = null;
			$data_posted = $request->getPost();
			if ($data_posted['idjob'] > 0) {
				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

				$data_Job = array(
					'JOB_ID' => $data_posted['idjob'],
					'JOB_PRISEENCHARGE' => $data_posted['etat'],
					'JOB_PRISEENCHARGEFrs' => $nameUser,
					'JOB_PRISEENCHARGEdate' => $dateNow
				);

				$tool_job = $admin_tools->manageJob($data_Job);
				$success = true;
			}
		}

		$response = array(
			'success' => $success
		);

		echo json_encode($response);
		exit();
	}

	public function traiterbatcommandeAction()
	{
		$success = false;
		$request = $this->getRequest();
		$admin_tools = $this->AdminTools();
		if ($request->isPost()) {
			// log file
			$logFile = 'public/log/mail_valide_bat.log';
			ini_set('error_log', $logFile);
			$batdate = null;
			$data_posted = $request->getPost();
			$success = $admin_tools->validateBAT($data_posted); // array(["idjob"]=>"938",["etat"]=>"2",["cont_COMMENT_CONTENT"]=>"Ok, je valide le bon à tirer")
		}

		$response = array(
			'success' => $success
		);

		echo json_encode($response);
		exit();
	}

	public function getdetailinfobatAction()
	{
		$idjob = $this->getEvent()->getRouteMatch()->getParam('id');
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$job = null;
		$contact = null;
		$nomclient = null;

		$ref_frs = "";
		$currency = '';
		if ($idjob > 0) {

			// $job = new Job();
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
			if ($job->getContactsid() != null && $job->getContactsid() > 0) {
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
			}
			if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
				$client = $this->getEntityManager()->find('Admin\Entity\customer', $job->getCustomerid());
				if ($client)
					$nomclient = $client->getNamecustomer() . ' (' . $client->getIntraprintcode() . ')';
			}

			if ($job->getIfkquote() != null) {

				$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $job->getIfkquote());

				if ($d->getIdrfqretenu() != null) {
					$Rfqs = $this->getEntityManager()->getRepository('Admin\Entity\HdRfq')->findBy([
						'idRfq' => $d->getIdrfqretenu()
					], []);

					if (count($Rfqs) > 0) {
						$rf = $Rfqs[0];
						if ($rf->getIdfkoffreprix() != null) {
							$ref_frs = $rf->getIdfkoffreprix()->getReferencefrs();
						}
					}
				}
			}
			$currency = $admin_tools->getCurrencyById($job->getCurrencyId());
		}

		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'job' => $job,
			'contact' => $contact,
			'nomclient' => $nomclient,
			'ref_frs' => $ref_frs,
			'loggedUser' => $loggedUser,
			'currency' => $currency
		))->setTerminal(true);
		return $viewModel;
	}

	public function getpreviewcontentbatAction()
	{
		$idjob = $this->getEvent()->getRouteMatch()->getParam('id');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$job = null;
		$mediapdf = null;
		$privieuw_large = null;
		$privieuw_smal = null;
		$cacheId = time();
		if ($idjob > 0) {

			// $supplier = new HdSupplier();
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idjob)->orderBy('jb.versionbat', 'DESC');

			$medias = $qb->getQuery()->getResult();

			if (count($medias) > 0) {

				$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
				// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;

				if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg")) {
					$privieuw_large = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg?" . $cacheId;
					$privieuw_smal = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-small.jpg?" . $cacheId;
				}
				$mediapdf = $domaine . '/' . $media->getPathname() . '/' . $media->getMediaNameBat() . "?" . $cacheId;
			}
		}

		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'versiondoc' => $versiondoc,
			'idJob' => $idJob,
			'idUser' => $idUser,
			'nameBatAvecVersion' => $nameBatAvecVersion
		))->setTerminal(true);
		return $viewModel;
	}

	public function getdetailbatAction()
	{
		$idjob = $this->getEvent()->getRouteMatch()->getParam('id');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();


		$job = null;
		$mediapdf = null;
		$mediaid = null;
		$mediapdfclient = null;
		$mediapdfsigne = null;
		$utilisateur_validebat = null;
		$uservalidequota = null;
		$privieuw_large = null;
		$privieuw_smal = null;
		$iswtp = false;
		$mediavid = null;
		$dateExpeditionPrevu = null;
		$cacheId = time();
		if ($idjob > 0) {

			// $supplier = new HdSupplier();
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);

			if ($job->getIfkquote() != null) {
				if ($job->getIfkquote()->getIdfkuser() > 0) {
					$uservalidequota = $this->getEntityManager()->find('Admin\Entity\User', $job->getIfkquote()->getIdfkuser());
				}
			}
			if ($job->getIdfkuser() != null) {
				$utilisateur_validebat = $job->getIdfkuser();
			}
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idjob)->orderBy('jb.versionbat', 'DESC');

			$medias = $qb->getQuery()->getResult();

			if (count($medias) > 0) {

				$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
				// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;

				if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg")) {
					$privieuw_large = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg?" . $cacheId;
					$privieuw_smal = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-small.jpg?" . $cacheId;
				}
				$mediaid = $media->getId();
				// $ext=explode('.',$media->getMediaNameBat());
				$ext = pathinfo($media->getMediaNameBat(), PATHINFO_EXTENSION);
				if ($ext == "pdf" || $ext == "PDF") {
					$mediapdf = $domaine . '/' . $media->getPathname() . '/' . $media->getMediaNameBat() . "?" . $cacheId;
				} else {
					$mediavid = $domaine . '/' . $media->getPathname() . '/' . $media->getMediaNameBat() . "?" . $cacheId;
				}
				// var_dump($mediavid);
				$mediapdfclient = $domaine . '/' . $media->getPathname() . '/' . $media->getMedianamebatclient() . "?" . $cacheId;
				$mediapdfsigne = $domaine . '/' . $media->getPathname() . '/' . $media->getMedianamebatsigne() . "?" . $cacheId;
			}
			/*
			 * if($job->getWebtoeasily()==1){
			 * $iswtp=true;
			 * if (null!=$job->getLinkvisualsm()){
			 * $privieuw_large=base64_decode($job->getLinkvisuallg())."?".$cacheId;
			 * $privieuw_smal=base64_decode($job->getLinkvisualsm())."?".$cacheId;
			 * // $mediapdf=base64_decode($job->getLinkvisualpdf());
			 * }
			 * }
			 */
			$dateExpeditionPrevu = $admin_tools->getDateExpeditionCommande($idjob);
		}

		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'job' => $job,
			'mediapdf' => $mediapdf,
			'privieuw_large' => $privieuw_large,
			'privieuw_smal' => $privieuw_smal,
			'utilisateur_validebat' => $utilisateur_validebat,
			'uservalidequota' => $uservalidequota,
			'loggedUser' => $loggedUser,
			'mediapdfclient' => $mediapdfclient,
			'mediapdfsigne' => $mediapdfsigne,
			'mediaid' => $mediaid,
			'mediavid' => $mediavid,
			'dateExpeditionPrevu' => $dateExpeditionPrevu
		))->setTerminal(true);

		return $viewModel;
	}

	/**
	 * Charger tous les etats de bat
	 */
	public function getetatbatAction()
	{
		$json = array();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('e')->from('Admin\Entity\Jobstate', 'e');
		$query1 = $qb->getQuery();
		$etats = $query1->getResult();

		if (count($etats) > 0) {
			foreach ($etats as $etat) {

				$json['"' . $etat->getId() . '"'] = $etat->getNamestate();
			}
		}

		// return new JsonModel ( $json );
		echo json_encode($json);
		exit();
	}

	/**
	 * Charger tous les etat des commandes
	 */
	public function getetatcommandeAction()
	{
		$json = array();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('e')->from('Admin\Entity\Jobstatus', 'e')->orderBy('e.namestatus', 'ASC');//->orderBy('FIELD(5,1,6,4,3,7,2)');
		$query1 = $qb->getQuery();
		$etats = $query1->getResult();

		if (count($etats) > 0) {
			foreach ($etats as $etat) {
				$info = '';
				if (in_array($etat->getCode(), ['DELIVERED_NOT_INVOICED', 'CANCELLED']))
					continue;
				if ($loggedUser->getRankuser() == 11 && $etat->getCode() == 'PRE_IN_PROGRESS')
					continue;
				if ($etat->getCode() == 'PRE_IN_PROGRESS')//A prendre en charge
					$info = ' (Attente du BAT)';
				if ($etat->getCode() == 'INVOICED')//Terminé
					$info = 's (Facturé)';
				if ($etat->getCode() == 'WORK_IN_PROGRESS')//En cours
					$info = ' (BAT non validé)';
				if ($etat->getCode() == 'DISPATCH')//Expédié
					$info = 's';
				$json['"' . $etat->getId() . '"'] = 'Dossiers ' . $etat->getNamestatus() . $info;
				if ($loggedUser->getRankuser() == 11 && $etat->getCode() == 'IN_PRODUCTION') {
					$json["nonPriseEnCharge"] = 'Dossiers En production (à traiter)';
					$json["priseEnCharge"] = 'Dossiers En production (non expédiés)';
				}
			}
			$json['"7"'] = 'Dossiers Annulés';
		}

		// return new JsonModel ( $json );
		echo json_encode($json);
		exit();
	}

	/**
	 * creation des bons des commande
	 */
	public function pdfboncommandeAction()
	{
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		if ($idJob > 0) {
			error_log("ici");
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
			$contact = null;
			if ($job->getContactsid() != null && $job->getContactsid() > 0) {
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
			}
			$client = null;
			if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
				$client = $this->getEntityManager()->find('Admin\Entity\customer', $job->getCustomerid());
			}
			// error_log("ici2");
			// $job=new Job();
			// $fournisseur=new HdSupplier();
			$logo = null;
			if ($job->getIdfksupplier() != null) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $job->getIdfksupplier()->getId())->setParameter('typefile', "LOGO")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
				$query = $qb->getQuery();
				$fichiers = $query->getResult();
				if (count($fichiers) > 0) {
					$logo = base64_decode($fichiers[0]->getPath());
				}
			}

			$config = $this->getServiceLocator()->get('config');
			$domaine = $config['module_config']['domaine'];
			$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
			$cacheId = time();
			// get logo

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idJob)->orderBy('jb.versionbat', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();

			$medias = $qb->getQuery()->getResult();
			$privieuw_large = null;

			if (count($medias) > 0) {

				$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
				// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;
				if ($media != null) {
					if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $job->getJobnumber() . '-01-large.jpg'))
						$privieuw_large = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg";
					// $privieuw_large=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-medium.jpg";
				}
			}

			// Creation pdf
			$pdf = new PDFtools();

			$titre = 'BON DE COMMANDE #' . $job->getJobnumber() . (($job->getDate() != null) ? "\n" . 'Créée le ' . $job->getDate()->format('d-m-Y') : '');
			$pdf->SetTitle($titre);
			$pdf->SetTitreHeader($titre);
			$pdf->AliasNbPages();
			// $pdf->SetInHeader(false);
			$pdf->AddPageBon();
			$pdf->SetAuthor('HAVET DIGITAL');
			// $pdf->SetFont ( 'Arial', '', 20 );
			if ($logo != null) {
				$pdf->Header($domaine . '/' . $logo);
			}
			// ********************************************************************************* Informations commande
			$pdf->TitreChapitre(utf8_decode('Informations commande'));
			$pdf->SetFont('', '', 9);

			$txt = 'Référence(s) client : ' . (($client != null) ? $client->getNamecustomer() : '--') . "\n" . 'Type de produit : ' . $job->getProduct() . "\n" . 'Contact : ' . (($job->getIdjob() != null && $contact != null) ? $contact->getFirstname() . ' ' . $contact->getLastname() : '--') . "\n";
			$pdf->PrintChapter(utf8_decode($txt));
			$pdf->Ln(2);

			// ********************************************************************************* Informations devis
			if ($job->getIfkquote() != null) {
				$typeproduit = null;
				$Codefamily = null;
				$Product_type = null;
				$elements = array();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('e')->from('Admin\Entity\HdElementsQuote', 'e')->where('e.idfkquote = :idfkquote')->setParameter('idfkquote', $job->getIfkquote()->getId());
				$elements = $qb->getQuery()->getResult();

				if ($job->getIfkquote()->getIdfkfamilyproduct() > 0) {
					$typeproduit = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $job->getIfkquote()->getIdfkfamilyproduct());
					if ($typeproduit) {
						$Codefamily = $typeproduit->getCodefamily();
						$Product_type = $typeproduit->getNamefamily();
					}
				}

				$pdf->TitreChapitre(utf8_decode('Produit #' . (($Codefamily == null) ? '######' : $Codefamily) . (($Product_type == null) ? "" : ' - ' . $Product_type)));
				$pdf->SetFont('', '', 9);

				$txt2 = 'N° de Devis : ' . (($job->getIfkquote() == null) ? '--' : ($job->getIfkquote()->getQuotenumber() . '/' . $job->getIfkquote()->getvarnumber())) . "\n" . 'Titre : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getQuotetitle()) . "\n" . 'Date d\'expiration : ' . (($job->getIfkquote() == null) ? '--' : (($job->getIfkquote()->getDateexpiration()) ? $job->getIfkquote()->getDateexpiration()->format('d-m-Y') : '')) . "\n" . 'Délai souhaité (Après BAT) : ' . (($job->getIfkquote() == null) ? '--' : ($job->getIfkquote()->getDelai())) . "\n" . 'Description : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtdescription()) . "\n" . 'Prix validé : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getPrixvalide() . '  €') . "\n" . 'Assemblage : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtassemblage()) . "\n" . 'Emballage : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtemballage()) . "\n" . 'Expédition : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtexpedition()) . "\n" . 'Remarque générale : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtremgeneral()) . "\n";
				$pdf->PrintChapter(utf8_decode($txt2));
				$pdf->Ln(2);
				// les element
				$data1 = array();
				if (count($elements) > 0) {
					foreach ($elements as $k => $e) {
						$data1[] = array(
							utf8_decode(($e->getElementtitle() == null) ? 'N/D' : $e->getElementtitle()),
							utf8_decode(($e->getTxtformat() == null) ? 'N/D' : $e->getTxtformat()),
							utf8_decode(($e->getTxtprint() == null) ? 'N/D' : $e->getTxtprint()),
							utf8_decode(($e->getTxtsupport() == null) ? 'N/D' : $e->getTxtsupport()),
							utf8_decode(($e->getTxtgrammage() == null) ? 'N/D' : $e->getTxtgrammage())
						);
					}
				}
				if (count($data1) > 0) {
					$header = array(
						utf8_decode('Titre'),
						utf8_decode('Format'),
						utf8_decode('Impression'),
						utf8_decode('Support'),
						utf8_decode('Grammage')
					);
					$pdf->FancyTablebon($header, $data1, 'INFO_CMD');
				} else {
					$pdf->SetFont('', '', 9);
					$pdf->Cell(0, 6, utf8_decode('Pas de produit'), 0, 1);
					$pdf->Ln(2);
				}

				$pdf->Ln(2);
			} elseif ($job->getNumwtp() != null) {
				$typeproduit = null;
				$Codefamily = null;
				$Product_type = null;
				$elements = array();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $job->getIdjob());
				$elements = $qb->getQuery()->getResult();

				if ($job->getIfkquote()->getIdfkfamilyproduct() > 0) {
					$typeproduit = $this->getEntityManager()->find('Admin\Entity\RfqFamily', $job->getIfkquote()->getIdfkfamilyproduct());
					if ($typeproduit) {
						$Codefamily = $typeproduit->getCodefamily();
						$Product_type = $typeproduit->getNamefamily();
					}
				}

				// $pdf->TitreChapitre(utf8_decode('Produit #' . (($Codefamily == null) ? '######' : $Codefamily) . (($Product_type == null) ? "" : ' - ' . $Product_type)));
				$pdf->TitreChapitre($job->getProduct());
				$pdf->SetFont('', '', 9);

				/*
				 * $txt2 = 'N° de Devis : ' . (($job->getIfkquote() == null) ? '--' : ($job->getIfkquote()->getQuotenumber() . '/' . $job->getIfkquote()->getvarnumber())) . "\n" . 'Titre : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getQuotetitle()) . "\n" . 'Date d\'expiration : ' . (($job->getIfkquote() == null) ? '--' : (($job->getIfkquote()->getDateexpiration()) ? $job->getIfkquote()
				 * ->getDateexpiration()
				 * ->format('d-m-Y') : '')) . "\n" . 'Délai souhaité (Après BAT) : ' . (($job->getIfkquote() == null) ? '--' : ($job->getIfkquote()->getDelai())) . "\n" . 'Description : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtdescription()) . "\n" . 'Prix validé : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getPrixvalide() . ' €') . "\n" . 'Assemblage : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtassemblage()) . "\n" . 'Emballage : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtemballage()) . "\n" . 'Expédition : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtexpedition()) . "\n" . 'Remarque générale : ' . (($job->getIfkquote() == null) ? '--' : $job->getIfkquote()->getTxtremgeneral()) . "\n";
				 * $pdf->PrintChapter(utf8_decode($txt2));
				 */
				$pdf->Ln(2);
				// les element
				$data1 = array();
				if (count($elements) > 0) {
					foreach ($elements as $k => $e) {
						$data1[] = array(
							utf8_decode(($e->getElementtitle() == null) ? 'N/D' : $e->getElementtitle()),
							utf8_decode(($e->getTxtformat() == null) ? 'N/D' : $e->getTxtformat()),
							utf8_decode(($e->getTxtprint() == null) ? 'N/D' : $e->getTxtprint()),
							utf8_decode(($e->getTxtsupport() == null) ? 'N/D' : $e->getTxtsupport()),
							utf8_decode(($e->getTxtgrammage() == null) ? 'N/D' : $e->getTxtgrammage())
						);
					}
				}
				if (count($data1) > 0) {
					$header = array(
						utf8_decode('Titre'),
						utf8_decode('Format'),
						utf8_decode('Impression'),
						utf8_decode('Support'),
						utf8_decode('Grammage')
					);
					$pdf->FancyTablebon($header, $data1, 'INFO_CMD');
				} else {
					$pdf->SetFont('', '', 9);
					$pdf->Cell(0, 6, utf8_decode('Pas de produit'), 0, 1);
					$pdf->Ln(2);
				}

				$pdf->Ln(2);
			}

			// ***************************************************************************** Informations table

			$data1 = array();
			$data1[] = array(
				utf8_decode($job->getJobnumber()),
				utf8_decode((($job->getDate() != null) ? $job->getDate()->format('d-m-Y ') : '--')),
				utf8_decode('--'),
				utf8_decode((($client != null) ? $client->getNamecustomer() : '--')),
				utf8_decode($job->getQuantity())
			);

			if (count($data1) > 0) {
				$header = array(
					utf8_decode('Commandes'),
					utf8_decode('Validation'),
					utf8_decode('Livraison prévue'),
					utf8_decode('Client'),
					utf8_decode('Quantité')
				);
				$pdf->FancyTablebon($header, $data1, 'INFO_CMD');
			} else {
				$pdf->SetFont('', '', 9);
				$pdf->Cell(0, 6, utf8_decode('Pas de produit'), 0, 1);
				$pdf->Ln(2);
			}

			$pdf->Ln(2);
			// ***************************************************************************** Informations BAT
			$data = array();
			$data[] = array(
				utf8_decode((($job->getDate() != null) ? $job->getDate()->format('d-m-Y ') : '--')),
				utf8_decode((($job->getBatdate() != null) ? $job->getBatdate()->format('d-m-Y ') : '--')),
				utf8_decode((($job->getDate() != null) ? $job->getDate()->format('d-m-Y ') : '--')),
				utf8_decode((($job->getDate() != null) ? $job->getDate()->format('d-m-Y ') : '--'))
			);

			if (count($data) > 0) {
				$header = array(
					utf8_decode('Date de création'),
					utf8_decode('Date envoi du BAT'),
					utf8_decode('Date de production'),
					utf8_decode('Date d\'expédition prévue')
				);
				$pdf->FancyTablebon($header, $data, 'TABLE_DATE');
			} else {
				$pdf->SetFont('', '', 9);
				$pdf->Cell(0, 5, utf8_decode('-------'), 0, 1);
			}
			// ***************************************************************************** Informations priview
			$pdf->TitreChapitre('Épreuve de la commande #' . $job->getJobnumber() . ' validé le ' . (($job->getDate() != null) ? $job->getDate()->format('d-m-Y H:i:s') : '--') . ':');
			$pdf->SetFont('', '', 9);
			$pdf->Cell(60, 40, $pdf->Image(($privieuw_large != null) ? $privieuw_large : "http://" . $_SERVER['HTTP_HOST'] . '/img/logo_virt.png', 80, $pdf->GetY(), 40), 0, 0, 'L', false);

			// ***************************************************************************** Réserves :

			$fileName = 'Bon-Commande-' . $job->getJobnumber() . '.pdf';
			$pdf->Output($fileName, 'D');
			// $pdf->Output ();
		}
		exit();
	}

	// pour le filtre
	public function getCustomersAction()
	{

		// parametre de recherche /get_customers?q=CA&page_limit=10;
		$q = $this->params()->fromQuery('q');
		$page_limit = $this->params()->fromQuery('page_limit');
		$idcustomer = $this->params()->fromQuery('id');

		$json = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		if ($idcustomer > 0) {
			$qb->select(array(
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.idcustomer = :idcustomer')->setParameter('idcustomer', $idcustomer);
		} elseif (isset($q) && !empty($q)) {
			$qb->select(array(
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.namecustomer LIKE :namecustomer')->setParameter('namecustomer', '%' . trim($q) . '%')->orWhere('c.intraprintcode LIKE :intraprintcode')->setParameter('intraprintcode', '%' . trim($q) . '%')->orderBy('c.intraprintcode', 'ASC');
		} else {
			$qb->select(array(
				'c.idcustomer',
				'c.intraprintcode',
				'c.namecustomer'
			))->from('Admin\Entity\Customer', 'c')->where('c.namecustomer IS NOT NULL')->
				// ->orWhere('c.intraprintcode IS NOT NULL')
				orderBy('c.intraprintcode', 'ASC');
		}
		$qb->setMaxResults(20);
		$customers = $qb->getQuery()->getResult();

		$total_count = count($customers);

		$tb = array();
		if (count($customers) > 0) {
			foreach ($customers as $c) {
				$tb[] = array(
					'id' => $c['idcustomer'],
					'text' => $c['namecustomer'] . ' (' . $c['intraprintcode'] . ')'
				);
				// $c=new Customer();
				$json['"' . $c['idcustomer'] . '"'] = $c['namecustomer'] . ' (' . $c['intraprintcode'] . ')';
				// $json[] = ['id'=>$c['idcustomer'], 'text'=>$c['namecustomer']. ' (' . $c['intraprintcode'] . ')'];
			}
		}

		$rs = array(
			'results' => $tb,
			'pagination' => array(
				'more' => true
			),
			'total_count' => $total_count
		);
		echo json_encode($rs);
		// echo json_encode ( $json );
		exit();
	}

	// getadresseclient
	public function getadresseclientAction()
	{
		// $id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$id = $this->params()->fromQuery('id');
		$idadresse = $this->params()->fromQuery('idadresse');

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'ad.id',
			'ad.libelle',
			'ad.adresse1',
			'ad.prenomcontact'
		))->from('Admin\Entity\HdAdresseLivraison', 'ad')->where('ad.idCostomer IS NOT NULL')->Andwhere('ad.idCostomer like :val')->setParameter('val', $id);
		if ($idadresse > 0) {
			$qb->Andwhere('ad.id = :id')->setParameter('id', $idadresse);
		}
		$adresses = $qb->getQuery()->getResult();
		// var_dump($id);
		// exit();
		/*
		 * if (count ( $adresses ) > 0) {
		 * foreach ( $adresses as $adr ) {
		 * $json ['"' . $adr ['id'] . '"'] = $adr ['libelle'] . ' (' . $adr ['adresse1'] . ')';
		 * }
		 * }
		 * echo json_encode ( $json );
		 */
		$total_count = count($adresses);

		$tb = array();
		if (count($adresses) > 0) {
			foreach ($adresses as $adr) {
				$tb[] = array(
					'id' => $adr['id'],
					'text' => $adr['libelle'] . ' (' . $adr['adresse1'] . ')'
				);
				// $c=new Customer();
				// $json ['"' . $c ['idcustomer'] . '"'] = $c ['namecustomer'] . ' (' . $c ['intraprintcode'] . ')';
				// $json[] = ['id'=>$c['idcustomer'], 'text'=>$c['namecustomer']. ' (' . $c['intraprintcode'] . ')'];
			}
		}

		$rs = array(
			'results' => $tb,
			'pagination' => array(
				'more' => true
			),
			'total_count' => $total_count
		);
		echo json_encode($rs);
		exit();
	}

	public function getadresseclient2Action()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'ad.id',
			'ad.libelle',
			'ad.adresse1',
			'ad.prenomcontact'
		))->from('Admin\Entity\HdAdresseLivraison', 'ad')->where('ad.idCostomer IS NOT NULL')->Andwhere('ad.idCostomer like :val')->setParameter('val', $id)->setMaxResults(2000);

		$adresses = $qb->getQuery()->getResult();

		if (count($adresses) > 0) {
			foreach ($adresses as $adr) {
				$json['"' . $adr['id'] . '"'] = $adr['libelle'] . ' (' . $adr['adresse1'] . ')';
			}
		}
		echo json_encode($json);
		exit();
	}

	public function getcontactclient2Action()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$contact = new Contact();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.customerid = :id')->setParameter('id', $id)->setMaxResults(200);

		$contacts = $qb->getQuery()->getResult();

		if (count($contacts) > 0) {
			foreach ($contacts as $contact) {

				$json['"' . $contact->getIdcontact() . '"'] = ($contact != null) ? ($contact->getFirstname() . ' ' . $contact->getLastname()) : "--";
			}
		}
		echo json_encode($json);
		exit();
	}

	public function getcontactfromclientAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$contact = new Contact();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.customerid = :id')->setParameter('id', $id)->andWhere('c.isActive = 1')->setMaxResults(200);

		$contacts = $qb->getQuery()->getResult();

		if (count($contacts) > 0) {
			foreach ($contacts as $contact) {

				$json['"' . $contact->getIdcontact() . '"'] = ($contact != null) ? ($contact->getFirstname() . ' ' . $contact->getLastname()) : "--";
			}
		}
		echo json_encode($json);
		exit();
	}

	public function getcontactclientAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$contact = new Contact();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.customerid = :id')->setParameter('id', $id)->setMaxResults(200);

		$contacts = $qb->getQuery()->getResult();

		if (count($contacts) > 0) {
			foreach ($contacts as $contact) {

				$json['"' . $contact->getIdcontact() . '"'] = ($contact != null) ? ($contact->getFirstname() . ' ' . $contact->getLastname()) : "--";
			}
		}
		echo json_encode($json);
		exit();
	}

	public function getadressecontactAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$json = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('ad')->from('Admin\Entity\HdContactLivraison', 'ad')->where('ad.idadresse = :val')->setParameter('val', $id)->setMaxResults(2000);

		$adresses = $qb->getQuery()->getResult();

		if (count($adresses) > 0) {
			foreach ($adresses as $adr) {

				$json['"' . $adr->getIdcontact()->getIdcontact() . '"'] = ($adr->getIdcontact() != null) ? ($adr->getIdcontact()->getFirstname() . ' ' . $adr->getIdcontact()->getLastname()) : "--";
			}
		}
		echo json_encode($json);
		exit();
	}

	public function getfournisseursAction()
	{
		$json = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			's.id',
			's.code',
			's.name'
		))->from('Admin\Entity\HdSupplier', 's')->where('s.name IS NOT NULL')->andWhere('s.isactive = 1')->orderBy('s.code', 'ASC')->setMaxResults(2000);

		$fournisseurs = $qb->getQuery()->getResult();

		if (count($fournisseurs) > 0) {
			foreach ($fournisseurs as $c) {
				$json['"' . $c['id'] . '"'] = $c['name'] . ' (' . $c['code'] . ')';
			}
		}
		echo json_encode($json);
		exit();
	}

	// saveexpeditionquantite
	public function saveexpeditionquantiteAction()
	{
		$logFile = 'public/log/controller_commande.log';
		ini_set('error_log', $logFile);
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$quantite_Expedier = 0;
		$success = false;
		$id_tools = null;
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			$dateExpedition = (isset($data_posted["DATE_expedition"]) && !empty($data_posted["DATE_expedition"])) ? $data_posted["DATE_expedition"] : '';

			$idCmdHasAdrLiv = (isset($data_posted["input_id_cmd_adresse"]) && !empty($data_posted["input_id_cmd_adresse"])) ? $data_posted["input_id_cmd_adresse"] : 0;

			$data = array(
				"id" => (isset($data_posted["id"]) && !empty($data_posted["id"])) ? $data_posted["id"] : 0,
				"input_id_cmd_adresse" => $idCmdHasAdrLiv,
				"quantite_liv" => (isset($data_posted["quantite_liv"]) && !empty($data_posted["quantite_liv"])) ? $data_posted["quantite_liv"] : 0,
				"num_bon_liv" => (isset($data_posted["num_bon_liv"]) && !empty($data_posted["num_bon_liv"])) ? $data_posted["num_bon_liv"] : '',
				"id_Transporteur" => (isset($data_posted["id_Transporteur"]) && !empty($data_posted["id_Transporteur"])) ? $data_posted["id_Transporteur"] : '',
				//"Etatexpdie" => $data_posted ["Etatexpdie"],
				"DATE_expedition" => $dateExpedition
			);
			$id_tools = $admin_tools->manageExpeditionquantite($data);
			if ($id_tools != null) {
				if ($id_tools->getIdCmdHasAdresse() != null) {
					$quantite_Expedier = $id_tools->getIdCmdHasAdresse()->getQuantiteExpedie();

					if ($idCmdHasAdrLiv > 0) {
						$data_1 = array(
							"id" => $idCmdHasAdrLiv,
							"Etatexpdie" => 'Éxpedié',
							"Daterecu" => $dateExpedition,
						);
						$id_tools_1 = $admin_tools->manageCommandeHasAdresseLivraison($data_1);

						//Mettre a jour date éxpédition réel de la commande delivery date
						//$id_tools_1=new HdCommandeHasAdresseLivraison();
						$job = $id_tools_1->getIdCommande();

						if ($job != null) {

							$qteExp = 0;
							$DELIVERYDATE = null;
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('a')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'a')
								->where('a.idCommande = :id')->setParameter('id', $job->getIdjob())
								->orderBy('a.daterecu', 'ASC');
							$adresses = $qb->getQuery()->getResult();
							if (count($adresses) > 0) {
								foreach ($adresses as $commande) {
									if ($commande) {
										$DELIVERYDATE = $commande->getDaterecu();
										$qteExp = $qteExp + $commande->getQuantite();
									}
								}
							}



							//error_log ( "QuantiteExpedieJob " . $job->getQuantiteExpedieJob () . ' quantite ' . $job->getQuantity () );
							//var_dump($qteExp,$job->getQuantity ());exit();
							if ($qteExp == $job->getQuantity()) {
								$success = true;
								$data_job = array(
									'JOB_ID' => $job->getIdjob(),
									'JOB_DELIVERYDATE' => (isset($DELIVERYDATE) && !empty($DELIVERYDATE)) ? $DELIVERYDATE : new \DateTime(),
									'JOB_JOBSTATUSID' => $admin_tools->getStatusStateJobByCode('DISPATCH', 'STATUS')
								);
								$jobr = $admin_tools->manageJob($data_job);
							}
						}



					}

				}
			}
			if ($id_tools != null) {
				$success = true;
			}
		}
		$responseJson = array(
			'success' => $success,
			'quantiteExpedier' => $quantite_Expedier
		);
		return new JsonModel($responseJson);
		exit();
	}

	// savecmdadressequantite
	public function savecmdadressequantiteAction()
	{
		$logFile = 'public/log/controller_commande.log';
		ini_set('error_log', $logFile);
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$success = false;
		$quantiteExp = 0;
		$id_tools = null;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$job = null;
			$date_expedition = null;
			if (isset($data_posted['idcommande'])) {
				$job = $this->getEntityManager()->find('Admin\Entity\Job', $data_posted['idcommande']);
				// $job=new Job();
				if ($job) {
					// var_dump($job->getDelaiLivraisonFr());
					// var_dump($job->getBatdate());
					if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {

						$date_expedition = $admin_tools->addWorkingDays($job->getDelailivraisonfr(), $job->getBatdate()->format('Y-m-d H:i:s'));
					}
					if ($data_posted["id"] > 0) {
						$commandealivraison = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $data_posted["id"]);
						// $commandealivraison=new HdCommandeHasAdresseLivraison();
						if (isset($commandealivraison)) {
							$quantiteExp = $job->getQuantiteExpedieJob() - ($commandealivraison->getQuantite());
						}
					} else {
						$quantiteExp = $job->getQuantiteExpedieJob();
					}
				}
			}
			// var_dump($data_posted ["contact"]);
			// exit();

			$data = array(
				"id" => $data_posted["id"],
				"quantite" => $data_posted["quantite"],
				"adresse" => $data_posted["adresse"],
				"txtcontact" => $data_posted["txtcontact"],
				"idcommande" => (isset($job)) ? $job : '',
				"contact" => $data_posted["contact"],
				"DATE_expedition" => $date_expedition,
				"DATE_Prevu" => $date_expedition
			);

			$id_tools = $admin_tools->manageCommandeHasAdresseLivraison($data);

			if ($id_tools != null) {
				$quantiteExp = $quantiteExp + $data_posted["quantite"];

				$success = true;
			}
		}
		$responseJson = array(
			'success' => $success,
			'quantiteExp' => $quantiteExp
		);
		return new JsonModel($responseJson);
		exit();
	}

	public function regroupementmodeAction()
	{
		$success = true;
		$config = $this->getServiceLocator()->get('config');

		$date = new \Datetime();
		$request = $this->getRequest();
		$adressescommandecostomer = array();
		$adressescommandecontact = array();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$action = $data_posted['action'];
			// var_dump($action );
			// $tablecommande=array();
			$idCommandes = array();
			$adressescommande = array();
			$commandereg = array();
			$adresseexiste = array();
			if (count($data_posted['selection']) > 0) {

				foreach ($data_posted['selection'] as $commandeid) {
					$job = $this->getEntityManager()->find('Admin\Entity\Job', $commandeid);
					$idCommandes[] = $commandeid;
					$adresseexiste[$job->getJobnumber()] = false;

					// reg par commande
					if ($action == "commande") {

						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('a')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'a')->where('a.idCommande = :idCommande')->andwhere('a.idbl IS NULL')->setParameter('idCommande', $commandeid);

						$adresses = $qb->getQuery()->getResult();

						if (count($adresses) > 0) {

							$commandereg[$commandeid] = $adresses;

							foreach ($adresses as $custom) {
								$customername = "";
								if ($custom->getIdCommande()->getCustomerid() != null && $custom->getIdCommande()->getCustomerid() > 0) {
									$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $custom->getIdCommande()->getCustomerid());

									if ($customer != null) {
										// $customername = $customer->getNamecustomer();
										$adressescommandecostomer[$custom->getId()] = $customer->getNamecustomer();
									} else {
										$adressescommandecostomer[$custom->getId()] = null;
									}
								} else {
									$adressescommandecostomer[$custom->getId()] = null;
								}
								if ($custom->getIdContact() != null) {
									$adressescommandecontact[$custom->getId()] = $custom->getIdContact()->getFirstname() . ' ' . $custom->getIdContact()->getLastname();
								} else {
									$adressescommandecontact[$custom->getId()] = null;
								}
							}
						} else {
							$commandereg[$commandeid] = false;
						}
					}
				}
			}

			// reg par adresse
			if ($action == "adresse") {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('a')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'a')->where('a.idCommande in (:idCommande)')->andwhere('a.idbl IS NULL')->setParameter('idCommande', $idCommandes)->groupBy('a.idAdresseLivraison');

				$adresses = $qb->getQuery()->getResult();

				if (count($adresses) > 0) {
					foreach ($adresses as $adrss) {
						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select('e')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'e')->where('e.idAdresseLivraison = :idAdresseLivraison')->andwhere('e.idCommande in (:idCommande)')->setParameter('idCommande', $idCommandes)->setParameter('idAdresseLivraison', $adrss->getIdAdresseLivraison()->getId());

						$adressescommandetmp = $qb->getQuery()->getResult();

						if (count($adressescommandetmp) > 0) {
							$adressescommande[$adrss->getIdAdresseLivraison()->getId()] = $adressescommandetmp;

							// $adressescommandecostomer[$adrss->getIdAdresseLivraison()->getId()]=$adressescommandetmp;
							foreach ($adressescommandetmp as $custom) {

								$customername = "";
								if ($custom->getIdCommande()->getCustomerid() != null && $custom->getIdCommande()->getCustomerid() > 0) {
									$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $custom->getIdCommande()->getCustomerid());

									if ($customer != null) {
										// $customername = $customer->getNamecustomer();
										$adressescommandecostomer[$custom->getId()] = $customer->getNamecustomer();
									} else {
										$adressescommandecostomer[$custom->getId()] = null;
									}
								} else {
									$adressescommandecostomer[$custom->getId()] = null;
								}

								if ($custom->getIdContact() != null) {
									// var_dump("1");
									// var_dump($custom->getIdContact() );
									// var_dump($custom->getIdContact()->getFirstname().' '.$custom->getIdContact()->getLastname());
									$adressescommandecontact[$custom->getId()] = $custom->getIdContact()->getFirstname() . ' ' . $custom->getIdContact()->getLastname();
								} else {
									$adressescommandecontact[$custom->getId()] = null;
								}
								// var_dump($adressescommandecontact);
							}

							/*
							 *
							 */
							$adresseexiste[$custom->getIdCommande()->getJobnumber()] = true;
						}

						// $contact[$adrss->getIdAdresseLivraison()->getId()] = $this->getEntityManager ()->find ( 'Admin\Entity\Contact', $adrss->getIdCommande()->getContactsid() );
					}
				}
			}
			// reg par adresse contact
			if ($action == "adresse_contact") {
			}
		}
		// var_dump($adressescommandecostomer);
		/*
		 * $response = array (
		 * 'success' => $success,
		 * 'adressescommande'=>$adressescommande
		 * );
		 * echo json_encode ( $response );
		 * exit ();
		 */
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			'adressescommande' => $adressescommande,
			'datenow' => new \DateTime(),
			'adresseexiste' => $adresseexiste,
			'commandereg' => $commandereg,
			'action' => $action,
			'adressescommandecostomer' => $adressescommandecostomer,
			'adressescommandecontact' => $adressescommandecontact
		))->setTerminal(true);
		return $viewModel;
	}

	// pdf order fab
	public function pdforderfabAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$logFile = 'public/log/controller_commande_pdforderfab.log';
		ini_set('error_log', $logFile);
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$typeAction = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();

		$border = 1;
		$config = $this->getServiceLocator()->get('config');
		$path_depot_pdf_orderfab = $config['module_config']['path_depot_pdf_orderfab'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];

		$logo = null;
		$cgv = null;
		if ($idJob > 0) {

			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
			// $job=new Job();
			if (isset($job)) {

				// si fournisseur existe
				if ($job->getIdfksupplier() != null) {
				}
				// Info contact job
				$contact = null;
				if ($job->getContactsid() != null && $job->getContactsid() > 0) {
					$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
				}
				// Info Client
				$Customer = null;
				if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
					$Customer = $this->getEntityManager()->find('Admin\Entity\customer', $job->getCustomerid());
				}
				// PREPRESS
				$optionPaoPrepress = array(
					'FPF' => 'Fichier PDF fourni',
					'FC' => 'Fichier PDF à composer',
					'FR' => 'Fichier réimpression sans changement',
					'RM' => 'Fichier réimpression avec modification'
				);
				$phoneFrs = '';
				if ($job->getIdfksupplier() != null) {

					// GET log
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $job->getIdfksupplier()->getId())->setParameter('typefile', "LOGO")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
					$query = $qb->getQuery();
					$fichiers = $query->getResult();

					if (count($fichiers) > 0) {
						$logotmp = base64_decode($fichiers[0]->getPath());
						$logofile = $ROOT_DIR . 'public/' . $logotmp;
						if (file_exists($logofile)) {
							$logo = "http://" . $_SERVER['HTTP_HOST'] . '/' . $logotmp;
						}

						// $frs = $this->getEntityManager()->find('Admin\Entity\HdSupplier', $job->getIdfksupplier());
						// $phoneFrs = $frs != null ? 'Tél: '.$frs->getTel() : '';
					}
					// GET CGV
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $job->getIdfksupplier()->getId())->setParameter('typefile', "CGV")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
					$query = $qb->getQuery();
					$fichiers = $query->getResult();
					if (count($fichiers) > 0) {
						$csvtmp = base64_decode($fichiers[0]->getPath());
						$cgvfile = $ROOT_DIR . 'public/' . $csvtmp;
						if (file_exists($cgvfile)) {
							// $cgv = "http://" . $_SERVER ['HTTP_HOST'] . '/' . $logotmp;
							$cgv = $cgvfile;
						}
					}
				}
				// var_dump($cgv);
				// exit;
				// create new PDF document
				// $pdf = new TcPdfTools ( PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false );
				$pdf = new OrderTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor('HAVET DIGITAL');
				$pdf->SetTitle('ORDER DE FABRICATION');
				$pdf->SetSubject('Order de fabrication');
				$pdf->SetKeywords('Order de fabrication,HAVET DIGITAL,hd');

				// set header logo
				$pdf->setlogoHeader($logo, $phoneFrs);
				if ($job->getJobstatesid() != null) {
					if ($job->getJobstatesid()->getId() == 2) {
						$pdf->setvalidecommande(1);
					}
				}
				$pdf->setnumOrder($job->getJobnumber());

				// set default monospaced font
				$PDF_MARGIN_TOP = 40;
				// set margins
				// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
				$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
				$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
				$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

				// set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, 40);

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
				// // add a page
				$pdf->AddPage();

				// // set some text for example
				$nameCustomer = ($Customer) ? $Customer->getNamecustomer() : '';
				$phoneCustomer = ($Customer) ? $Customer->getPhone() : '';
				$siret = ($Customer) ? $Customer->getSiret() : '';
				$tvaInter = ($Customer) ? $Customer->getTvainra() : '';
				$nameContact = ($contact) ? $contact->getFirstname() . ' ' . $contact->getLastname() : '';
				$mail_contact = ($contact) ? $contact->getEmailcontact() : '';
				$phone_contact = ($contact && $contact->getPhone() != null) ? $contact->getPhone() : '--';
				$txtClient = $nameCustomer . "\n" . $nameContact . "\n" . $mail_contact;

				// GET privieuw
				$privieuw_large = null;
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idJob)->orderBy('jb.versionbat', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();

				$medias = $qb->getQuery()->getResult();

				if (count($medias) > 0) {

					$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
					// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;
					if ($media != null) {
						if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $job->getJobnumber() . '-01-large.jpg'))
							$privieuw_large = "http://" . $_SERVER['HTTP_HOST'] . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg";
						// $privieuw_large=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-medium.jpg";
					}
				}
				// les element
				// $job=new Job();

				$date_expedition = $job->getNumwtp() != null ? $job->getDeliverydate() : null;
				if ($job->getBatdate() != null && $job->getDelaiLivraisonFr() != null) {
					// var_dump($job->getDelailivraisonfr());
					$date_expeditiontmp = $admin_tools->addWorkingDays($job->getDelailivraisonfr(), $job->getBatdate()->format('Y-m-d H:i:s'));
					$date_expedition = new \DateTime($date_expeditiontmp);
					// var_dump($date_expedition->format('d/m/Y'));
				}
				$html = '';

				$ref_frs = "--";
				if ($job->getIfkquote() != null) {

					$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $job->getIfkquote());

					if ($d->getIdrfqretenu() != null) {
						$Rfqs = $this->getEntityManager()->getRepository('Admin\Entity\HdRfq')->findBy([
							'idRfq' => $d->getIdrfqretenu()
						], []);

						if (count($Rfqs) > 0) {
							$rf = $Rfqs[0];
							if ($rf->getIdfkoffreprix() != null) {
								$ref_frs = $rf->getIdfkoffreprix()->getReferencefrs();
							}
						}
					}
				}

				$html .= '<table border="1"  style="color: #000;padding:5px;font-size: 0.8em;"><tr><td>Votre référence </td> <td>' . $ref_frs . '</td></tr></table>';

				$html .= '<table border="1"  style="color: #000;padding:5px;font-size: 0.8em;"><tr><td>' . $job->getTitle() . '</td></tr></table>';
				// /
				//
				// border-top: 1px solid #1d1600;
				$html .= '<table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
					<tr style="background-color: #E6E7E8;">
						<th>Commandes</th>
						<th>Validation</th>
						<th>Livraison prévue</th>
					</tr>

					<tr>
							<td>' . $job->getJobnumber() . '</td>
							<td>' . $job->getDate()->format('d-m-Y') . '</td>
							<td>' . (($date_expedition != null) ? ($date_expedition->format('d-m-Y')) : "ND") . '</td>
					</tr>
									
					<tr style="background-color: #E6E7E8;">
						<th>Quantité</th>
						<th>Prix de vente</th>
						<th>Prix d\'achat</th>
					</tr>

					<tr>
							<td>' . $job->getQuantity() . '</td>
							<td>' . $job->getPrice() . '</td>
							<td>' . $job->getPricefournisseur() . '</td>
					</tr>
									
					<tr style="background-color: #E6E7E8;">
						<th>Client</th>
						<th>SIRET</th>
						<th>TVA Inter</th>
					</tr>

					<tr>
							<td>' . $nameCustomer . '</td>
							<td>' . $siret . '</td>
							<td>' . $tvaInter . '</td>
					</tr>        		
				
				</table>';
				if ($job->getIfkquote() != null) {
					// Les elements
					$elements = array();
					$p = null;
					$TAB_PAPERS = array();
					$adresse_facturation = null;
					$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $job->getIfkquote());
					// / $d=new HdQuote();
					if ($d->getIdfkfamilyproduct() > 0) {
						$p = $this->getEntityManager()->find('Admin\Entity\Productfamily', $d->getIdfkfamilyproduct());
					}
					$labelConditionsPaiement = '';
					if ($d->getConditionpaiment()) {
						$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode($d->getConditionpaiment());
					}
					$adresse_facturation = '';
					if ($d->getAdressfacturationone() != null) {
						$adresse_facturation = ' ' . $d->getAdressfacturationone();
					}
					if ($d->getAdressfacturationtwo() != null) {
						$adresse_facturation .= ' ' . $d->getAdressfacturationtwo();
					}
					if ($d->getCityfacturation() != null) {
						$adresse_facturation .= ' ' . $d->getCityfacturation();
					}
					if ($d->getZipcodefacturation() != null) {
						$adresse_facturation .= ' ' . $d->getZipcodefacturation();
					}
					// var_dump($adresse_facturation);
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $job->getIdjob());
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

					// var_dump($elements);
					if (count($elements) > 0) {
						$html .= '<br /><table border="1" style="padding:5px;font-size: 0.8em;">';
						$html .= '<tr style="background-color: #E6E7E8;"><th colspan="2">Élément</th></tr>';
						foreach ($elements as $e) {
							$pFaconnage = '';
							if ($e->getTxtfaconnage() != '') {
								$pFaconnage = '<li>Assemblage et façonnage : ' . $e->getTxtfaconnage() . '</li>';
							}
							$pFinition = '';
							if ($e->getTxtfinition() != '') {
								$pFinition = '<li>Finition : ' . $e->getTxtfinition() . '</li>';
							}
							$pDescElement = '';
							if ($e->getTxtelementdescription() != '') {
								$pDescElement = '<li>' . $e->getTxtelementdescription() . '</li>';
							}

							$html .= '<tr>
		        				<td style="border-top: 1px solid #1d1600;width:15%;">' . $e->getElementtitle() . '</td>
		        				<td style="border-top: 1px solid #1d1600;width:85%;">
		        					<ul>
		        						<li>Format : ' . $e->getTxtformat() . '</li>
		        						<li>Support : ' . $TAB_PAPERS[$e->getId()] . ' </li>
		        						<li>Impression : ' . $e->getTxtprint() . '</li>
		        						' . $pFaconnage . $pFinition . $pDescElement . '
		        					</ul>
		        				</td>
        					</tr>';
						}

						$txtDescGeneral = $d->getTxtdescription();
						$trDescGeneral = '';
						if ($txtDescGeneral != '') {
							$trDescGeneral = '<tr><td style="border-top: 1px solid #1d1600;" colspan="2">Description : ' . $txtDescGeneral . '</td></tr>';
						}

						$html .= $trDescGeneral;

						$html .= '<tr>
									<td colspan="2" style="border-top: 1px solid #1d1600;">Prépresse : ' . $optionPaoPrepress[$d->getTxtoptionpao()] . '</td>
										</tr>';
						$html .= '</table>';
					}

					$txtAssemblage = $d->getTxtassemblage();
					if ($d->getTxtassemblageselect() != 'AUTRE' && $d->getTxtassemblageselect() != null) {
						$txtAssemblage = $d->getTxtassemblageselect();
					}

					// $txtEmballage = $d->getTxtemballage();

					$txtEmballageV2 = '';
					if ($d->getTypeemballage() != null) {
						$TAB_TXT_PACKING = $admin_tools->formatagePackingsQuoteForPdf($d->getId(), $d->getTypeemballage());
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

					$txtExpedition = $d->getTxtexpedition();
					// $txtfaçonnageg = $d->getTxtfaconnagefingenral ();

					$txtfaçonnageg = $d->getTxtfaconnagefingenral();
					if ($d->getTxtfinitiongenralselect() != 'AUTRE' && $d->getTxtfinitiongenralselect() != null) {
						$txtfaçonnageg = $d->getTxtfinitiongenralselect();
					}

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

					$trFaçonnageg = '';
					if ($txtfaçonnageg != '') {
						$strFin = '<ul>';
						$tabFin = explode(';', $txtfaçonnageg);
						if (count($tabFin) > 0) {
							foreach ($tabFin as $t) {
								if ($t != '') {
									$strFin .= '<li>' . $t . '</li>';
								}
							}
						}
						$strFin .= '</ul>';

						$trFaçonnageg = '<tr><td style="border-top: 1px solid #ccc;" colspan="4">Finition général : ' . $strFin . '</td></tr>';
					}

					$html .= '<br /><table  border="1"  style="color: #000;padding:5px;font-size: 0.8em;">';
					if ($txtAssemblage != '' || $txtEmballage != '' || $txtExpedition != '') {

						/*
						 * $trAssemblage = '';
						 * if ($txtAssemblage != '') {
						 * $trAssemblage = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Assemblage : ' . $txtAssemblage . '</td></tr>';
						 * }
						 *
						 * $trFaçonnageg = '';
						 * if ($txtfaçonnageg != '') {
						 * $trFaçonnageg = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Façonnage et finition général : ' . $txtfaçonnageg . '</td></tr>';
						 * }
						 */

						$trEmballage = '';
						if ($txtEmballage != '') {
							$trEmballage = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Emballage ' . $txtEmballage . '</td></tr>';
						}

						$txtTransport = '';
						if ($d->getTxttransportselect() != null) {
							$txtTransport = $d->getTxttransportselect() . '<br>';
						}

						$trExpedition = '';
						if ($txtExpedition != '') {
							$trExpedition = '<tr>
									<td style="border-top: 1px solid #1d1600;" colspan="4">Livraison : ' . $txtTransport . $txtExpedition . '</td>
								</tr>';
						}

						$html .= $trAssemblage . $trFaçonnageg . $trEmballage . $trExpedition;
					}
					$trFacturation = '';
					if ($adresse_facturation != '') {
						$ctFacturation = '<br>Contact facturation : ' . (($Customer != null) ? ($Customer->getNameContactFacturation() . (($Customer->getTelContactFacturation() != null) ? " - Tél: " . $Customer->getTelContactFacturation() : '') . (($Customer->getMailContactFacturation() != null) ? ' - ' . $Customer->getMailContactFacturation() : '')) : '--');
						$trFacturation = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Facturation : ' . (($adresse_facturation != null) ? $adresse_facturation : '--') . $ctFacturation . '<br>' . 'Contact commande : ' . $nameContact . " - Tél: " . $phone_contact . ' - ' . $mail_contact . ' </td>
				           </tr>';
					}

					$html .= $trFacturation;
					$html .= '</table>';
				} elseif ($job->getNumwtp() != null || $job->getNumcsp() != null) {
					$elements = array();
					$p = null;
					$TAB_PAPERS = array();
					$adresse_facturation = null;
					// $d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $job->getIfkquote());
					/*
					 * $ad = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdAdresseLivraison' )->findBy ( [
					 * 'isAdresseFacture' => 1,
					 * 'idCostomer' => $job->getCustomerid()
					 * ] );
					 */
					$adfacturation = $this->getEntityManager()->getRepository('Admin\Entity\HdCommandeHasAdresseFacturation')->findBy([
						'idCommande' => $job->getIdjob(),
						'idcustomer' => $job->getCustomerid()
					]);
					$adresse_facturation = '';
					foreach ($adfacturation as $f) {
						$adf = $f->getIdAdresseFacturation();
						$adresse_facturation = $adf->getLibelle() . ' ' . $adf->getAdresse1() . ' ' . $adf->getAdresse2() . ' ' . $adf->getAdresse3() . ' ' . $adf->getCodePostal() . ' ' . $adf->getVille();
						$nameContact = $adf->getPrenomcontact() . ' ' . $adf->getNomcontact();
						$phone_contact = $adf->getTelephone();
						$mail_contact = $adf->getEmail();
					}
					/*
					 * if($ad != null){
					 * $d=$ad[0];
					 * if ($d->getLibelle() != null) {
					 * $adresse_facturation = ' ' . $d->getLibelle();
					 * }
					 * if ($d->getAdresse1() != null) {
					 * $adresse_facturation .= ' ' . $d->getAdresse1();
					 * }
					 * if ($d->getAdresse2() != null) {
					 * $adresse_facturation .= ' ' . $d->getAdresse2();
					 * }
					 * if ($d->getAdresse3() != null) {
					 * $adresse_facturation .= ' ' . $d->getAdresse3();
					 * }
					 * if ($d->getCodePostal() != null) {
					 * $adresse_facturation .= ' ' . $d->getCodePostal();
					 * }
					 * if ($d->getVille() != null) {
					 * $adresse_facturation .= ' ' . $d->getVille();
					 * }
					 *
					 * $nameContact = $d->getPrenomcontact() .' '. $d->getNomcontact();
					 * $phone_contact = $d->getTelephone();
					 * $mail_contact = $d->getEmail();
					 * }
					 */
					// var_dump($adresse_facturation);
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('e')->from('Admin\Entity\HdElementsJob', 'e')->where('e.idfkjob = :idfkjob')->setParameter('idfkjob', $job->getIdjob());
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

					// var_dump($elements);
					if (count($elements) > 0) {
						$html .= '<br /><table border="1" style="padding:5px;font-size: 0.8em;">';
						$html .= '<tr style="background-color: #E6E7E8;"><th colspan="2">Les éléments de la commande : </th></tr>';
						foreach ($elements as $e) {
							$pFaconnage = '';
							if ($e->getTxtfaconnage() != '') {
								$pFaconnage = '<li>Façonnage : ' . $e->getTxtfaconnage() . '</li>';
							}
							$pFinition = '';
							if ($e->getTxtfinition() != '') {
								$pFinition = '<li>Finition : ' . $e->getTxtfinition() . '</li>';
							}
							$pDescElement = '';
							/*
							 * if ($e->getTxtelementdescription() != '') {
							 * $pDescElement = '<li>' . $e->getTxtelementdescription() . '</li>';
							 * }
							 */


							$pFormat = '';
							if ($e->getTxtformat() != '') {
								$pFormat = '<li>Format : ' . $e->getTxtformat() . '</li>';
							}
							$pSupport = '';
							$support = (count($TAB_PAPERS) > 0) ? $TAB_PAPERS[$e->getId()] : '';
							if ($support != '') {
								$pSupport = '<li>Support : ' . $support . '</li>';
							}
							$pPrint = '';
							if ($e->getTxtprint() != '') {
								$pPrint = '<li>Impression : ' . $e->getTxtprint() . '</li>';
							}

							$html .= '<tr>
		        				<td style="border-top: 1px solid #1d1600;width:15%;">' . $e->getElementtitle() . '</td>
		        				<td style="border-top: 1px solid #1d1600;width:85%;">
		        					<ul>' . $pFormat . $pSupport . $pPrint . $pFaconnage . $pFinition . $pDescElement . '
		        					</ul>
		        				</td>
        					</tr>';
						}

						$txtDescGeneral = ''; // $d->getTxtdescription ();
						$trDescGeneral = '';
						if ($txtDescGeneral != '') {
							$trDescGeneral = '<tr><td style="border-top: 1px solid #1d1600;" colspan="2">Description : ' . $txtDescGeneral . '</td></tr>';
						}

						$html .= $trDescGeneral;
						/*
						 * $html .= '<tr>
						 * <td colspan="2" style="border-top: 1px solid #1d1600;">Prépresse :</td>
						 * </tr>';
						 */
						$html .= '</table>';
					}
					$html .= '<br /><table  border="1"  style="color: #000;padding:5px;font-size: 0.8em;">';

					$txtAssemblage = ''; // $d->getTxtassemblage();
					$txtPrint = $job->getPrintingNotes();
					$txtEmballage = $job->getTxtemballage();
					$txtExpedition = ''; // $d->getTxtexpedition();
					$txtfaçonnageg = $job->getFinishingNotes() != null || $job->getFinishingInformations() != null ? $job->getFinishingNotes() . ' ' . $job->getFinishingInformations() : '';

					if ($txtAssemblage != '' || $txtEmballage != '' || $txtExpedition != '') {

						$trAssemblage = '';
						if ($txtAssemblage != '') {
							$trAssemblage = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Assemblage : ' . $txtAssemblage . '</td></tr>';
						}
						$trPrint = '';
						if ($txtPrint != '') {
							$trPrint = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Impression générale : ' . $txtPrint . '</td></tr>';
						}
						$trFaçonnageg = '';
						if ($txtfaçonnageg != '') {
							$trFaçonnageg = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Façonnage et finition général : ' . $txtfaçonnageg . '</td></tr>';
						}
						$trEmballage = '';
						if ($txtEmballage != '') {
							$trEmballage = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Emballage : ' . $txtEmballage . '</td></tr>';
						}
						$trExpedition = '';
						if ($txtExpedition != '') {
							$trExpedition = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Livraison : ' . $txtExpedition . '</td></tr>';
						}

						$html .= $trAssemblage . $trPrint . $trFaçonnageg . $trEmballage . $trExpedition;
					}
					$trFacturation = '';
					if ($adresse_facturation != '') {
						$ctFacturation = '<br>Contact facturation : ' . (($Customer != null) ? ($Customer->getNameContactFacturation() . (($Customer->getTelContactFacturation() != null) ? " - Tél: " . $Customer->getTelContactFacturation() : '') . (($Customer->getMailContactFacturation() != null) ? ' - ' . $Customer->getMailContactFacturation() : '')) : '--');
						$trFacturation = '<tr><td style="border-top: 1px solid #1d1600;" colspan="4">Facturation : ' . (($adresse_facturation != null) ? $adresse_facturation : '--') . $ctFacturation . '<br>Contact commande : ' . $nameContact . " - Tél: " . $phone_contact . ' - ' . $mail_contact . ' ';
						$trFacturation .= $job->getCodeimputation() != null || $job->getNumbdcexterne() != null ? '<br>Code imputation : ' . $job->getCodeimputation() . ' - Réf externe : ' . $job->getNumbdcexterne() . '</td></tr>' : '</td></tr>';
					}
					$trFacturation .= $job->getComment() != null ? '<tr><td style="" colspan="4">Commentaire : ' . $job->getComment() . '</td></tr>' : '';

					$html .= $trFacturation;
					$html .= '</table>';
				}
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('a')->from('Admin\Entity\HdCommandeHasAdresseLivraison', 'a')->where('a.idCommande in (:idCommande)')->setParameter('idCommande', $idJob)->groupBy('a.idAdresseLivraison');

				$adresses = $qb->getQuery()->getResult();

				if (count($adresses) > 0) {
					$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
        
                            <tr style="background-color: #E6E7E8;">
                                <td colspan="3" >Livraison</td>
                            </tr>
                            <tr style="background-color: #E6E7E8;">
                                <th style="width:60%;">Adresse</th>
                                <th style="width:10%;">Quantite</th>
                                <th style="width:30%;">Contact</th>
                            </tr>';
					foreach ($adresses as $adrss) {
						$adressehtml = '';
						if ($adrss->getIdAdresseLivraison() != null) {
							$adressehtml = '<address> <strong>' . $adrss->getIdAdresseLivraison()->getLibelle() . '</strong><br> ' . $adrss->getIdAdresseLivraison()->getAdresse1() . '<br>
    			     ' . $adrss->getIdAdresseLivraison()->getAdresse2() . ' ' . $adrss->getIdAdresseLivraison()->getAdresse3() . ' ' . $adrss->getIdAdresseLivraison()->getAdresse4() . ' ' . $adrss->getIdAdresseLivraison()->getCodePostal() . ' -
                     ' . $adrss->getIdAdresseLivraison()->getVille() . ' 
							</address>';
						}
						$html .= '<tr>
    				<td style="border-top: 1px solid #1d1600;width:60%;"><p>' . (($adrss->getIdAdresseLivraison() != null) ? $adressehtml : '--') . '</p></td>
    				<td style="border-top: 1px solid #1d1600;width:10%;">' . $adrss->getQuantite() . '</td>
    				<td style="border-top: 1px solid #1d1600;width:30%;">' . (($adrss->getIdContact() != null) ? ($adrss->getIdContact()->getFirstname() . ' ' . $adrss->getIdContact()->getLastname() . '<br>Tél: ' . $adrss->getIdContact()->getPhone() . ' - ' . $adrss->getIdContact()->getEmailcontact()) : (($adrss->getTxtcontact() != null) ? $adrss->getTxtcontact() : '--')) . '</td>
        		 </tr>';
					}
					$html .= '</table>';
				}
				// priview

				$text_valider_bat = "";
				if ($job->getIdfkuser() != null) {
					$text_valider_bat = " validée par " . $job->getIdfkuser()->getFirstnameuser() . ' ' . $job->getIdfkuser()->getLastnameuser() . (($job->getBatdate() != null) ? " le " . $job->getBatdate()->format('d-m-Y') : "");
				}
				// priview
				if ($privieuw_large != null) {
					$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
	            
                            <tr style="background-color: #E6E7E8;">
                                <td colspan="4" >Épreuve de la commande' . $text_valider_bat . '</td>
                            </tr>
                        	<tr>
                            	<td colspan="4" align="center">
                                    <img src="' . $privieuw_large . '" width="140px;">
                                </td>
                        	</tr>
                        </table>

                        ';
				} elseif ($job->getNumwtp() != null) {
					$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
                	
                            <tr style="background-color: #E6E7E8;">
                                <td colspan="4" >Épreuve de la commande' . $text_valider_bat . '</td>
                            </tr>
                        	<tr>
                            	<td colspan="4" align="center">
                                    BAT WTP
                                </td>
                        	</tr>
                        </table>
                	
                        ';
				} else {
					$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
                        
                            <tr style="background-color: #E6E7E8;">
                                <td colspan="4" >Épreuve de la commande' . $text_valider_bat . '</td>
                            </tr>
                        	<tr>
                            	<td colspan="4" align="center">
                                    BAT en cours de production MyHd
                                </td>
                        	</tr>
                        </table>
                                        
                        ';
				}

				if ($idJob > 0) {
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('cmt')->from('Admin\Entity\Comment', 'cmt')->where('cmt.idjob = :id')->andwhere('cmt.isfournisseur =1')->setParameter('id', $idJob)->orderBy('cmt.idcomment', 'DESC');

					$comments = $qb->getQuery()->getResult();

					if (count($comments) > 0) {
						$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
                            
                            <tr style="background-color: #E6E7E8;">
                                <td colspan="3" >Commentaires</td>
                            </tr>
                            <tr style="background-color: #E6E7E8;">
                                <th style="width:20%;">Date</th>
                                <th style="width:60%;">Commentaire</th>
                                <th style="width:20%;">Utilisateur</th>
                            </tr>';
						foreach ($comments as $comt) {
							$user = null;
							if ($comt->getUseriduser() != null) {
								$user = $this->getEntityManager()->find('Admin\Entity\User', $comt->getUseriduser());
							}
							$html .= '<tr><td style="width:20%;">' . (($comt->getDatecomment() != null) ? ($comt->getDatecomment()->format('d-m-Y H:i')) : "ND") . '</td>
                                      <td style="width:60%;">' . $comt->getContentcomment() . '</td>
                                      <td style="width:20%;">' . (($user != null) ? $user->getFirstnameuser() . ' ' . $user->getLastnameuser() : '--') . '</td></tr>';
						}
						$html .= '</table>';
					}
				}
				// $html .='<div class="row">
				// <div class="col-xs-12">
				// <div style=" border-style: solid;border-width: 1px;height: 120px;width: 100%;">
				// <div style="padding-top: 5px;padding-left: 10px;"><b>Réserves :</b></div>

				// </div>
				// </div>
				// </div>';
				$pdf->writeHTML($html, true, false, true, false, '');
				// ---------------------------------------------------------

				$supplier = null;
				$infosFournisseur = array();

				if ($job->getIdfksupplier() != null) {
					$supplier = $job->getIdfksupplier();
					$infosFournisseur = $admin_tools->getInfosSupplierProfil($supplier->getId());
				}
				// $job=new Job();
				// var_dump($infosFournisseur);exit;
				$pdf->setInfosSupplier($supplier, $infosFournisseur);
				/*
				 * $pdf->AddPage();
				 * $outFileadd = 'C:\Users\admin\Downloads\20180935167_JobTicket2417906_v1.pdf';
				 * $pageTarifs = $pdf->setSourceFile($outFileadd);
				 * $pdf->SetAutoPageBreak(FALSE, 0);
				 * $tplidx = $pdf->ImportPage($pageTarifs);
				 * $pdf->useTemplate($tplidx);
				 */
				// Close and output PDF document
				$pdf_name = "OrderFab_" . $idJob . ".pdf";
				$pdf_namet = "TOrderFab_" . $idJob . ".pdf";
				// $outFilet = $path_depot_pdf_orderfab .'\\'. $pdf_namet;
				$outFile = $path_depot_pdf_orderfab . '\\' . $pdf_name;
				$csssv = $path_depot_pdf_orderfab . '\\scg' . $pdf_namet;

				// insert in the fille attachment
				$data = array();
				// $admin_tools->managefileattachement($data);

				if (isset($job) && isset($loggedUser)) {

					if ($job->getJobstatusid() != null) {
						// var_dump($job->getJobstatusid()->getCode());
						if ($job->getJobstatusid()->getCode() == "PRE_IN_PROGRESS" && $loggedUser->getRankuser() != 11) {
							$stat = $admin_tools->getStatusStateJobByCode('WORK_IN_PROGRESS', 'STATUS');
							// var_dump($stat);

							isset($loggedUser) ? $job->setFabname($loggedUser->getGenderuser() . " " . $loggedUser->getFirstnameuser() . " " . $loggedUser->getLastnameuser()) : "";
							isset($loggedUser) ? $job->setIdfab($loggedUser->getIduser()) : "";

							isset($stat) ? $job->setJobstatusid($stat) : "";
							$this->getEntityManager()->persist($job);
							$this->getEntityManager()->flush();
						}
						if ($job->getFrsname() == null && $loggedUser->getRankuser() == 11) {

							isset($loggedUser) ? $job->setFrsname($loggedUser->getGenderuser() . " " . $loggedUser->getFirstnameuser() . " " . $loggedUser->getLastnameuser()) : "";

							$this->getEntityManager()->persist($job);
							$this->getEntityManager()->flush();
						}
					}
				}
				if ($typeAction == 1) {

					// Save Download file
					$pdf->Output($outFile, 'FD');
					// var_dump($outFile);
					// Download
					// $pdf->Output ( $pdf_name, 'D' );
				} elseif ($typeAction == 2) {
					// $outFile = $path_pdf_print . "/DEVIS/" . $pdf_name;

					// Save file
					$pdf->Output($outFile, 'F');
					// var_dump($outFile);
					// Download
					// $pdf->Output ( $pdf_name, 'D' );
				} else {
					$pdf->Output($pdf_name, 'I');
				}

				/*
										 // sleep(10);
										 // var_dump($outFilet);
										 // var_dump($cgv);
										 // exit();
										 // if(file_exists($outFilet) && file_exists($cgv)){
										 * if(false){
										 * $fullPathToPDF2 = 'C:\wamp\www\fpdi_working\file.pdf';
										 * $files = [$outFilet,$cgv];
										 * $pdf = new Fpdi();
										 * foreach ($files as $file) {
										 * $pageCount = $pdf->setSourceFile($file);
										 *
										 * for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
										 * $pdf->AddPage();
										 * $pageId = $pdf->importPage($pageNo, '/MediaBox');
										 * //$pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
										 * $s = $pdf->useTemplate($pageId, 10, 10, 200);
										 * }
										 * }
										 * $pdf->Output($outFile , 'FD');
										 * unlink($outFilet);
										 * }else{
										 * rename($outFilet, $outFile);
										 * // $pdf->Output($outFile , 'DF');
										 * }
										 // ============================================================+
										 // END OF FILE
										 // ============================================================+
										*/
			}
		}
		exit();
	}

	public function bonpreparationAction()
	{
		$logFile = 'public/log/controller_commande_bonpreparation.log';
		ini_set('error_log', $logFile);
		$config = $this->getServiceLocator()->get('config');
		$path_depot_pdf_BonPreparation = $config['module_config']['path_depot_pdf_BonPreparation'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];

		$domaine = $config['module_config']['domaine'];
		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();
		$success = true;
		$body = "";
		$quantiteBon = 0;
		$num_bon = "BP00000";
		$idBon = 0;
		$supplier = null;
		$adresse = "";
		$contact = null;
		$adressebl = null;

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if ($data_posted["type"] == "adresse" && $data_posted["selection"] != "") {

				// var_dump();
				$adresse_commande = explode("_", $data_posted["selection"]);

				if (count($adresse_commande) > 0) {
					// create bon preparation

					$data_BonLivraison = array(
						'ID' => 0,
						'DESCRIPTION' => 'bon préparation regrepement par adresse',
						'ETATBL' => 0,

						'datecreation' => $dNow
					);

					$Bon = $admin_tools->manageHdBonLivraison($data_BonLivraison);

					if ($Bon) {
						$idBon = $Bon->getId();
					}
					foreach ($adresse_commande as $key => $adrcmd) {

						$adrcmd_full = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $adrcmd);

						if (isset($adrcmd_full)) {
							if ($adrcmd_full->getIdCommande() != null) {
								if ($adrcmd_full->getIdCommande()->getIdfksupplier() != null) {
									$supplier = $adrcmd_full->getIdCommande()->getIdfksupplier();
								}
							}
							if ($key == 0 || $adresse == "") {
								$adresse = ($adrcmd_full->getIdAdresseLivraison() != null) ? ($adrcmd_full->getIdAdresseLivraison()->getLibelle() . ', ' . $adrcmd_full->getIdAdresseLivraison()->getAdresse1() . ' ' . $adrcmd_full->getIdAdresseLivraison()->getAdresse2() . ' ' . $adrcmd_full->getIdAdresseLivraison()->getCodePostal()) : "";
								$adressebl = ($adrcmd_full->getIdAdresseLivraison() != null) ? ($adrcmd_full->getIdAdresseLivraison()) : null;
							}
							$customername = "";
							$namecontact = "";
							if ($adrcmd_full->getIdCommande()->getCustomerid() != null && $adrcmd_full->getIdCommande()->getCustomerid() > 0) {
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $adrcmd_full->getIdCommande()->getCustomerid());

								if ($customer != null) {
									$customername = $customer->getNamecustomer();
								}
							}
							if ($adrcmd_full->getIdContact() != null) {
								$namecontact = $adrcmd_full->getIdContact()->getFirstname() . ' ' . $adrcmd_full->getIdContact()->getLastname();
								$contact = $adrcmd_full->getIdContact();
							}

							$body .= '<tr>
                	                    <td style="width:15%;">' . $customername . '</td>
                	                    <td style="width:15%;">' . $adrcmd_full->getId() . '</td>
                	                    <td style="width:20%;">' . $adrcmd_full->getIdCommande()->getProduct() . '</td>
                	                    <td style="width:20%;">' . $namecontact . '</td>
                	                    <td style="width:20%;">' . (($adrcmd_full->getIdCommande()->getBatdate() != null) ? $adrcmd_full->getIdCommande()->getBatdate()->format('d-m-Y') : '--') . '</td>
                	                    <td style="width:10%;">' . $adrcmd_full->getQuantite() . '</td>
	                               </tr>';
							$quantiteBon += $adrcmd_full->getQuantite();
							if ($Bon) {
								$adrcmd_full->setIdbl($Bon);
								$this->getEntityManager()->persist($adrcmd_full);
								$this->getEntityManager()->flush();
								// error_log(print_r($datab,true));
								// $id_tools = $admin_tools->manageCommandeHasAdresseLivraison ( $datab );
							}
						}
					}
				}
			} elseif ($data_posted["type"] == "commande" && $data_posted["selection"] != "") {
				// var_dump();
				$adresse_commande = explode("_", $data_posted["selection"]);

				if (count($adresse_commande) > 0) {
					// create bon preparation

					$data_BonLivraison = array(
						'ID' => 0,
						'DESCRIPTION' => 'Bon de préparation regroupement par commande',
						'ETATBL' => 0,

						'datecreation' => $dNow
					);

					$Bon = $admin_tools->manageHdBonLivraison($data_BonLivraison);

					if ($Bon) {
						$idBon = $Bon->getId();
					}
					$namecontact = "--";
					foreach ($adresse_commande as $key => $adrcmd) {

						$adrcmd_full = $this->getEntityManager()->find('Admin\Entity\HdCommandeHasAdresseLivraison', $adrcmd);

						if (isset($adrcmd_full)) {
							if ($adrcmd_full->getIdCommande() != null) {
								if ($adrcmd_full->getIdCommande()->getIdfksupplier() != null) {
									$supplier = $adrcmd_full->getIdCommande()->getIdfksupplier();
								}
							}
							// if($key==0 || $adresse==""){
							$adresse = ($adrcmd_full->getIdAdresseLivraison() != null) ? ($adrcmd_full->getIdAdresseLivraison()->getLibelle() . ', ' . $adrcmd_full->getIdAdresseLivraison()->getAdresse1() . ' ' . $adrcmd_full->getIdAdresseLivraison()->getAdresse2() . ' ' . $adrcmd_full->getIdAdresseLivraison()->getCodePostal()) : "";
							// $adressebl= ($adrcmd_full->getIdAdresseLivraison()!=null)?($adrcmd_full->getIdAdresseLivraison()):null;
							// }
							$customername = "";

							if ($adrcmd_full->getIdCommande()->getCustomerid() != null && $adrcmd_full->getIdCommande()->getCustomerid() > 0) {
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $adrcmd_full->getIdCommande()->getCustomerid());

								if ($customer != null) {
									$customername = $customer->getNamecustomer();
								}
							}

							if ($adrcmd_full->getIdContact() != null) {
								$namecontact = $adrcmd_full->getIdContact()->getFirstname() . ' ' . $adrcmd_full->getIdContact()->getLastname();
								$contact = $adrcmd_full->getIdContact();
							}

							$body .= '<tr>
                	                    <td style="width:10%;">' . $customername . '</td>
                	                    <td style="width:10%;">' . $adrcmd_full->getId() . '</td>
                	                    <td style="width:15%;">' . $adrcmd_full->getIdCommande()->getProduct() . '</td>
                                        <td style="width:20%;">' . $adresse . '</td>
                	                    <td style="width:20%;">' . $namecontact . '</td>
                	                    <td style="width:15%;">' . (($adrcmd_full->getIdCommande()->getBatdate() != null) ? $adrcmd_full->getIdCommande()->getBatdate()->format('d-m-Y') : '--') . '</td>
                	                    <td style="width:10%;">' . $adrcmd_full->getQuantite() . '</td>
	                               </tr>';
							$quantiteBon += $adrcmd_full->getQuantite();

							if ($Bon) {
								// $adrcmd_full=new HdCommandeHasAdresseLivraison();
								$adrcmd_full->setIdbl($Bon);
								$this->getEntityManager()->persist($adrcmd_full);
								$this->getEntityManager()->flush();
								// error_log(print_r($datab,true));
								// $id_tools = $admin_tools->manageCommandeHasAdresseLivraison ( $data );
							}
						}
					}
				}
			}
		}

		if ($body != "") {
			// create bon preparation

			if ($idBon > 0) {

				$ym = $dNow->format('Y') . $dNow->format('m');
				$num_format = $admin_tools->formatNombreChiffre(array(
					'ID' => $idBon,
					'NOMBRE_CHIFFRE' => 4
				));
				$num_bon = $ym . $num_format;
			}
			$pdf_name = "BonPreparation_" . $num_bon . ".pdf";
			$outFilelink = $domaine . '\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;
			$data_BonLivraison = array(
				'ID' => $idBon,
				'QUANTITELIVRAIS' => $quantiteBon,
				'pathbon' => $outFilelink,
				'Numbonlivraison' => $num_bon,
				'Adresse' => $adressebl,
				'supplier' => $supplier,
				'contact' => $contact
			);
			// var_dump("start");
			// var_dump($data_BonLivraison);
			// var_dump("aptresr");
			// (isset ( $data ['contact'] )) ? $bonliv->setIdContact( $data ['contact'] ) : '';
			// (isset ( $data ['supplier'] )) ? $bonliv->setIdfksupplier( $data ['supplier'] ) : '';
			// (isset ( $data ['Adresse'] )) ? $bonliv->setAdresse( $data ['Adresse'] ) : '';

			$result = $admin_tools->manageHdBonLivraison($data_BonLivraison);
			// var_dump($result);
		} else {
			$responseJson = array(
				'success' => false,
				'outFile' => null
			);
			return new JsonModel($responseJson);
			exit();
		}

		$pdf = new OrderTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('HAVET DIGITAL');
		$pdf->SetTitle('ORDER DE FABRICATION');
		$pdf->SetSubject('Bon preparation');
		$pdf->SetKeywords('Bon preparation,HAVET DIGITAL,hd');

		$logo = null;
		// set header logo
		if ($supplier != null) {

			// GET log
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $supplier->getId())->setParameter('typefile', "LOGO")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
			$query = $qb->getQuery();
			$fichiers = $query->getResult();
			if (count($fichiers) > 0) {
				$logotmp = base64_decode($fichiers[0]->getPath());
				$logofile = $ROOT_DIR . 'public/' . $logotmp;
				if (file_exists($logofile)) {
					$logo = "http://" . $_SERVER['HTTP_HOST'] . '/' . $logotmp;
				}
			}
		}
		$pdf->setlogoHeaderf($logo);
		// if($job->getJobstatesid()!=null){
		// if($job->getJobstatesid()->getId()==2){
		// $pdf->setvalidecommande(1);
		// }
		// }
		// $pdf->setnumOrder($job->getJobnumber ());
		//
		// /$pdf->setlogoHeaderF($logof);
		$pdf->setNumbon($num_bon);
		$pdf->setIsOrdrefab(0);
		// set default monospaced font
		$PDF_MARGIN_TOP = 40;
		// set margins
		// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

		// set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, 40);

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
		// // add a page
		$pdf->AddPage();
		if ($data_posted["type"] == "adresse") {
			$html = '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
	        
                            <tr style="background-color: #fdc300;">
                                <td >Adresse Livraison:</td>
                            </tr>
                            <tr >
                                <td>' . $adresse . '</td>
                             </tr></table>';
			$html .= '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
	            
                          
                            <tr style="background-color: #fdc300;">
                                <th style="width:15%;">Client</th>
                                <th style="width:15%;">Commande</th>
                                <th style="width:20%;">Produit</th>
                                <th style="width:20%;">Contact</th>
                                <th style="width:20%;">Date de BAT</th>
                                <th style="width:10%;">Quantite</th>
                            </tr>';
			// foreach ($adresses as $adrss){
			// $adressehtml='';
			// if($adrss->getIdAdresseLivraison()!=null){
			// $adressehtml='<address> <strong>'.$adrss->getIdAdresseLivraison()->getLibelle().'</strong><br> '.$adrss->getIdAdresseLivraison()->getAdresse1().'<br>
			// '.$adrss->getIdAdresseLivraison()->getAdresse3().' '.$adrss->getIdAdresseLivraison()->getAdresse4().' '.$adrss->getIdAdresseLivraison()->getCodePostal().'<br>

			// </address>';
			// }

			// }
			if ($body != "") {
				$html .= $body;

				$html .= ' <tr >
                                <td colspan="5" ></td>
                                <td style="background-color: #E6E7E8;">' . $quantiteBon . '</td>
                            </tr>';
			}
			$html .= '</table>';
		} elseif ($data_posted["type"] == "commande") {
			/*
			 * $html = '<h1></h1><table border="1" style="color: #000;padding:5px;font-size: 0.8em;">
			 *
			 * <tr style="background-color: #fdc300;">
			 * <td >Adresse Livraison:</td>
			 * </tr>
			 * <tr >
			 * <td>'.$adresse.'</td>
			 * </tr></table>';
			 */
			$html = '<h1></h1><table border="1"  style="color: #000;padding:5px;font-size: 0.8em;">
	            
	            
                            <tr style="background-color: #fdc300;">
                                <th style="width:10%;">Client</th>
                                <th style="width:10%;">Commande</th>
                                <th style="width:15%;">Produit</th>
                                <th style="width:20%;">Adresse</th>
                                <th style="width:20%;">Contact</th>
                                <th style="width:15%;">Date de BAT</th>
                                <th style="width:10%;">Quantite</th>
                            </tr>';
			// foreach ($adresses as $adrss){
			// $adressehtml='';
			// if($adrss->getIdAdresseLivraison()!=null){
			// $adressehtml='<address> <strong>'.$adrss->getIdAdresseLivraison()->getLibelle().'</strong><br> '.$adrss->getIdAdresseLivraison()->getAdresse1().'<br>
			// '.$adrss->getIdAdresseLivraison()->getAdresse3().' '.$adrss->getIdAdresseLivraison()->getAdresse4().' '.$adrss->getIdAdresseLivraison()->getCodePostal().'<br>

			// </address>';
			// }

			// }
			if ($body != "") {
				$html .= $body;

				$html .= ' <tr >
                                <td colspan="6" ></td>
                                <td style="background-color: #E6E7E8;">' . $quantiteBon . '</td>
                            </tr>';
			}
			$html .= '</table>';
		}
		$pdf->writeHTML($html, true, false, true, false, '');
		// ---------------------------------------------------------

		$infosFournisseur = array();

		if ($supplier != null) {
			$infosFournisseur = $admin_tools->getInfosSupplierProfil($supplier->getId());
			$pdf->setInfosSupplier($supplier, $infosFournisseur);
		}
		// $job=new Job();

		// Close and output PDF document
		$pdf_name = "BonPreparation_" . $num_bon . ".pdf";
		// if ($typeAction==1){
		if (!file_exists($path_depot_pdf_BonPreparation)) {
			if (!mkdir($path_depot_pdf_BonPreparation, 0777, true)) {
				error_log('Echec lors de la création des répertoires qui contient les pdf...');
			}
		}
		// 'C:\Users\admin\git\myHD_local\public\
		$outFile = $ROOT_DIR . 'public\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;
		$domaine = $config['module_config']['domaine'];
		$outFilelink = $domaine . '\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;

		$pdf->Output($outFile, 'F');

		// ============================================================+
		// END OF FILE
		// ============================================================+

		$responseJson = array(
			'success' => $success,
			'outFile' => $outFilelink
		);
		return new JsonModel($responseJson);
		exit();
	}
	public function pdfdossierfabAction()
	{
		$config = $this->getServiceLocator()->get('config');
		$path_depot_pdf_BonPreparation = $config['module_config']['path_depot_pdf_BonPreparation'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];

		$pdf_name = "BATCLIENT.pdf";
		$pathpdfout = $ROOT_DIR . 'public\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;
		$img_file = "http://" . $_SERVER['HTTP_HOST'] . '/img/logo_virt.png';
		$fullPathToPDF2 = 'C:\Users\admin\git\myHD_local\public\PRODUCTION_BAT\97690_516303TRVRV210x297EASILYPRINT_v7.pdf';
		$admin_tools = $this->AdminTools();
		$admin_tools->coverimagepdf($img_file, $fullPathToPDF2, $pathpdfout, $nbrpage = 1);

		exit();
		$logFile = 'public/log/controller_commande_pdfdossierfab.log';
		ini_set('error_log', $logFile);
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$config = $this->getServiceLocator()->get('config');
		$path_depot_pdf_BonPreparation = $config['module_config']['path_depot_pdf_BonPreparation'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];

		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();

		$pdf_name = "DossierFab123.pdf";
		$outFile = $ROOT_DIR . 'public\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;
		var_dump($outFile);

		$domaine = $config['module_config']['domaine'];
		$outFilelink = $domaine . '\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;

		$pdf = new Fpdi();
		$fullPathToPDF2 = 'C:\Users\admin\git\myHD_local\public\PRODUCTION_BAT\97690_516303TRVRV210x297EASILYPRINT_v7.pdf';
		// $fullPathToPDF2 = 'C:\Users\admin\git\myHD_local\public\ressources_myhd\BACKGROUND_POCHETTE_DEVIS.pdf';
		$files = [
			$fullPathToPDF2
		];
		// $pageCount = $pdf->setSourceFile($fullPathToPDF2);
		foreach ($files as $file) {
			$pageCount = $pdf->setSourceFile($file);

			for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
				if ($pageNo == 1) {
					$pdf->AddPage();
					$pageId = $pdf->importPage($pageNo, '/MediaBox');
					// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
					$s = $pdf->useTemplate($pageId, 10, 10, 200);
					$img_file = "http://" . $_SERVER['HTTP_HOST'] . '/img/logo_virt.png';

					$bMargin = $pdf->getBreakMargin();
					// get current auto-page-break mode
					$auto_page_break = $pdf->getAutoPageBreak();
					// disable auto-page-break
					$pdf->SetAutoPageBreak(false, 0);

					$pdf->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
					// restore auto-page-break status
					$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
					// set the starting point for the page content
					$pdf->setPageMark();
				}
			}
		}
		$pdf->Output($outFile, 'F');
		//
		exit();

		$pdf = new OrderTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('Nicola Asuni');
		$pdf->SetTitle('TCPDF Example 051');
		$pdf->SetSubject('TCPDF Tutorial');
		$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

		// set header and footer fonts
		$pdf->setHeaderFont(array(
			PDF_FONT_NAME_MAIN,
			'',
			PDF_FONT_SIZE_MAIN
		));

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(0);

		// remove default footer
		$pdf->setPrintFooter(false);

		// set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
			require_once(dirname(__FILE__) . '/lang/eng.php');
			$pdf->setLanguageArray($l);
		}

		// ---------------------------------------------------------

		// set font
		$pdf->SetFont('times', '', 48);

		// add a page
		$pdf->AddPage();

		// -- set new background ---

		// get the current page break margin
		$bMargin = $pdf->getBreakMargin();
		// get current auto-page-break mode
		$auto_page_break = $pdf->getAutoPageBreak();
		// disable auto-page-break
		$pdf->SetAutoPageBreak(false, 0);
		// set bacground image
		$img_file = "http://" . $_SERVER['HTTP_HOST'] . '/img/logo_virt.png';
		$pdf->Image($img_file, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
		// restore auto-page-break status
		$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
		// set the starting point for the page content
		$pdf->setPageMark();

		// Print a text
		$html = '<span style="color:white;text-align:center;font-weight:bold;font-size:80pt;">PAGE 3</span>';
		$pdf->writeHTML($html, true, false, true, false, '');

		// ---------------------------------------------------------

		// Close and output PDF document
		$pdf->Output('example_051.pdf', 'I');
		exit();

		$pdf = new OrderTools(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		/*
		 * $pdf = new OrderTools ( PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false );
		 * // set document information
		 * $pdf->SetCreator ( PDF_CREATOR );
		 * $pdf->SetAuthor ( 'HAVET DIGITAL' );
		 * $pdf->SetTitle ( 'DOSSIER DE FABRICATION' );
		 * $pdf->SetSubject ( 'DOSSIER FABRICATION' );
		 * $pdf->SetKeywords ( 'DOSSIER FABRICATION,HAVET DIGITAL,hd' );
		 *
		 *
		 * // set default monospaced font
		 * $PDF_MARGIN_TOP = 40;
		 * // set margins
		 * // $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		 * $pdf->SetMargins ( PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT );
		 * $pdf->SetHeaderMargin ( PDF_MARGIN_HEADER );
		 * $pdf->SetFooterMargin ( PDF_MARGIN_FOOTER );
		 *
		 * // set auto page breaks
		 * $pdf->SetAutoPageBreak ( TRUE, 40 );
		 *
		 * // set image scale factor
		 * $pdf->setImageScale ( PDF_IMAGE_SCALE_RATIO );
		 *
		 * // set some language-dependent strings (optional)
		 * if (@file_exists ( dirname ( __FILE__ ) . '/lang/eng.php' )) {
		 * require_once (dirname ( __FILE__ ) . '/lang/eng.php');
		 * $pdf->setLanguageArray ( $l );
		 * }
		 *
		 * // ---------------------------------------------------------
		 *
		 * // set font
		 * $fontname = 'markpro';
		 * $pdf->SetFont ( $fontname, '', 12 );
		 * // // add a page
		 * $pdf->AddPage ();
		 */
		$pdf_name = "DossierFab_" . $idJob . ".pdf";
		$outFile = $ROOT_DIR . 'public\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;
		$domaine = $config['module_config']['domaine'];
		$outFilelink = $domaine . '\\' . $path_depot_pdf_BonPreparation . '\\' . $pdf_name;

		$pdf = new Fpdi();
		$fullPathToPDF2 = 'C:\Users\admin\git\myHD_local\public\ressources_myhd\BACKGROUND_POCHETTE_DEVIS.pdf';
		$files = [
			$fullPathToPDF2
		];
		// $pageCount = $pdf->setSourceFile($fullPathToPDF2);
		foreach ($files as $file) {
			$pageCount = $pdf->setSourceFile($file);

			for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
				$pdf->AddPage();
				$pageId = $pdf->importPage($pageNo, '/MediaBox');
				// $pageId = $pdf->importPage($pageNo, Fpdi\PdfReader\PageBoundaries::ART_BOX);
				$s = $pdf->useTemplate($pageId, 10, 10, 200);
			}
		}
		$pdf->Output($outFile, 'F');
		// ============================================================+
		// END OF FILE
		// ============================================================+

		$responseJson = array(
			'success' => true,
			'outFile' => $outFilelink
		);
		return new JsonModel($responseJson);
		exit();
	}
	public function relanceJobBatAction()
	{
		$admin_tools = $this->AdminTools();

		$dateNow = new \DateTime();

		$list_ids_job = $admin_tools->getListBatsJobsRelance(0, 0);

		if (count($list_ids_job) > 0) {
			foreach ($list_ids_job as $id) {
				echo '*************** JOB N° = ' . $id . ' **************<br>';

				$d1 = $admin_tools->getSendDateBatJob($id, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'ASC');
				$d2 = $admin_tools->getSendDateBatJob($id, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'DESC');
				if ($d1 != null && $d2 != null) {
					echo '-->Date aujourdhuit : ' . $dateNow->format('d-m-Y H:i:s') . '<br>';
					echo '-->First date de relance : ' . $d1->format('d-m-Y H:i:s') . '<br>';
					echo '-->Last date de relance : ' . $d2->format('d-m-Y H:i:s') . '<br>';

					$interval = date_diff($d2, $dateNow);
					echo '<b>-->Difference après première relance : ' . $interval->format('%a jour(s)') . '</b><br>';
				}
			}
		}

		// var_dump($list_ids_job);
		die();
		exit();
	}
	public function batsjobviewAction()
	{
		$viewModel = new ViewModel();
		$viewModel->setTerminal(true);
		return $viewModel;
	}
	public function sourceDatatableBatJobsAction()
	{
		$admin_tools = $this->AdminTools();
		$dateNow = new \DateTime();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$success = false;
			$headerXls = array(
				'ID',
				'N°',
				'TITRE',
				'DATE',
				'CLIENT',
				"CONTACT",
				"TÉL",
				"MOBILE",
				"FOURNISSEUR",
				"CHARGE D'AFFAIRE",
				"ETAT BAT",
				"STATUS",
				"DATE PREMIERE ENVOI BAT",
				"DATE DERNIERE ENVOI BAT",
				"NB DE JOURS"
			);

			if (count($data_posted['selection']) > 0) {
				foreach ($data_posted['selection'] as $idJob) {
					$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);
					$dateCde = ($job->getDate() != null) ? $job->getDate()->format('d-m-Y') : '--';
					$customer = null;
					$spanCustomer = '';
					if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
						$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $job->getCustomerid());
					}
					if ($customer != null) {
						$spanCustomer = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')';
					}

					$nameContact = '';
					if ($job->getContactsid() > 0) {
						$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
						if ($contact != null) {
							$nameContact = $contact->getFirstname() . ' ' . $contact->getLastname();
						}
					}

					$spanTel = $spanMobile = $spanCommercial = '';
					if ($job->getIfkquote() != null) {
						$q = $job->getIfkquote();
						$spanTel = ($q->getTelcontact()) ? $q->getTelcontact() : '';
						$spanMobile = ($q->getMobilecontact()) ? $q->getMobilecontact() : '';

						$spanCommercial = $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')';
					}

					$states = $status = "";
					if ($job->getJobstatesid() != NULL) {
						$states = $job->getJobstatesid()->getNamestate();
					}
					if ($job->getJobstatusid() != null) {
						$status = $job->getJobstatusid()->getNamestatus();
					}

					$spanFrs = '';
					if ($job->getIdfksupplier() != null) {
						$spanFrs = $job->getIdfksupplier()->getName() . '  (' . $job->getIdfksupplier()->getCode() . ')';
					}

					$d1 = $admin_tools->getSendDateBatJob($idJob, 'RECEPTIONNE_ELL_BAT', 'ASC');
					$d2 = $admin_tools->getSendDateBatJob($idJob, 'RECEPTIONNE_ELL_BAT', 'DESC');
					$dateFirstSend = $dateLastSend = '';
					$nbJours = 0;
					if ($d1 != null && $d2 != null) {
						$dateFirstSend = $d1->format('d-m-Y H:i:s');
						$dateLastSend = $d2->format('d-m-Y H:i:s');

						$interval = date_diff($d2, $dateNow);

						$nbJours = $interval->days;
						// error_log($nbJours);

						// create an iterateable period of date (P1D equates to 1 day)
						$period = new \DatePeriod($d2, new \DateInterval('P1D'), $dateNow);
						// error_log(print_r($period,true));
						foreach ($period as $dt) {
							$curr = $dt->format('D');
							// substract if Saturday or Sunday
							if ($curr == 'Sat' || $curr == 'Sun') {
								$nbJours--;
							}
						}
					}

					$bodyXls[] = array(
						$idJob,
						$job->getJobnumber(),
						$job->getTitle(),
						$dateCde,
						$spanCustomer,
						$nameContact,
						$spanTel,
						$spanMobile,
						$spanFrs,
						$spanCommercial,
						$states,
						$status,
						$dateFirstSend,
						$dateLastSend,
						$nbJours . ' jour(s)'
					);
				}
				if (count($bodyXls) > 0) {
					$admin_tools->getExportXls($headerXls, $bodyXls);
				}
			}

			$response = array(
				'success' => $success
			);
			return new JsonModel($response);
			exit();
		}

		$codeCommercial = 0;
		if ($loggedUser->getRankuser() == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode();
		}

		$list_ids_job = $admin_tools->getListBatsJobsRelance($codeCommercial, 0);

		$tabColorsStatsJob = array(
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

		$tabjson = array();
		if (count($list_ids_job) > 0) {
			foreach ($list_ids_job as $idJob) {
				$d1 = $admin_tools->getSendDateBatJob($idJob, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'ASC');
				$d2 = $admin_tools->getSendDateBatJob($idJob, 'RECEPTIONNE_ELL_BAT', $typeOrder = 'DESC');
				if ($d1 != null && $d2 != null) {
					$interval = date_diff($d2, $dateNow);

					$nbJours = $interval->days;
					// error_log($nbJours);

					// create an iterateable period of date (P1D equates to 1 day)
					$period = new \DatePeriod($d2, new \DateInterval('P1D'), $dateNow);
					// error_log(print_r($period,true));
					foreach ($period as $dt) {
						$curr = $dt->format('D');
						// substract if Saturday or Sunday
						if ($curr == 'Sat' || $curr == 'Sun') {
							$nbJours--;
						}
					}

					// error_log($interval->days.'==>change to ===>'.$nbJours);

					if ($nbJours > 2) {

						$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);

						$states = $status = "--";
						$classState = $classStatus = 'default';
						if ($job->getJobstatesid() != NULL) {
							$classState = $tabColorsStatsJob[$job->getJobstatesid()->getCode()];
							$states = '<span class="badge badge-' . $classState . '">' . $job->getJobstatesid()->getNamestate() . '</span>';
						}
						if ($job->getJobstatusid() != null) {
							$classStatus = $tabColorsStatsJob[$job->getJobstatusid()->getCode()];
							$status = '<span class="badge badge-' . $classStatus . '">' . $job->getJobstatusid()->getNamestatus() . '</span>';
						}

						$tabvalues = array();
						$checkbox = '<input type="checkbox" class="checkboxes" value="' . $idJob . '" />';
						$tabvalues[] = $checkbox;
						// <th>N°</th>
						$tabvalues[] = '<a target="_blank" data-toggle="tooltip" href="/commande/' . $job->getIdjob() . '"  style="cursor: pointer;color:#337ab7" title="Cliquer pour plus de details sur la commande">' . $job->getJobnumber() . '</a>';
						// <th>Client</th>
						$customer = null;
						$spanCustomer = '';
						if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
							$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $job->getCustomerid());
						}
						if ($customer != null) {
							$spanCustomer = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')';
						}

						$spadiv = $spanInfosTel = '';
						if ($job->getIfkquote() != null) {
							$q = $job->getIfkquote();
							// $q=new HdQuote();
							// $q->getIdfkcontact();
							// $q->getTelcontact();
							$spanTel = ($q->getTelcontact()) ? 'Tél : ' . $q->getTelcontact() : '';
							$spanMobile = ($q->getMobilecontact()) ? ' - Mobile : ' . $q->getMobilecontact() : '';

							$spanInfosTel = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $spanTel . $spanMobile . '</span></p>';

							$spadiv = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Chargé d\'affaire : ' . $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')</span></p>';
						}
						$spanContact = '';
						if ($job->getContactsid() > 0) {
							$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
							if ($contact != null) {
								// $contact=new Contact();
								$spanContact = '<p style="margin-bottom:0px;"><span class="badge badge-primary">' . $contact->getFirstname() . ' ' . $contact->getLastname() . '</span></p>';
							}
						}

						$tabvalues[] = $spanCustomer . $spanContact . $spanInfosTel . $spadiv;
						// <th>Infos</th>

						$spanFrs = '';
						if ($job->getIdfksupplier() != null) {
							$spanFrs = '<p style="margin-bottom:5px;">Frs : <span class="badge badge-primary">' . $job->getIdfksupplier()->getName() . '  (' . $job->getIdfksupplier()->getCode() . ') </span></p>';
						}

						$dateCde = ($job->getDate() != null) ? $job->getDate()->format('d-m-Y') : '--';
						$tabvalues[] = $spanFrs . '<p style="margin-bottom:5px;"> Date Commande : <span class="badge badge-primary">' . $dateCde . '</span><p style="margin-bottom:5px;"> Etat BAT : ' . $states . '</p><p style="margin-bottom:0px;">Statut Cde : ' . $status . '</p>';
						// <th>Date première envoi BAT</th>
						$dr1 = '<p style="margin-bottom:5px;"><span class="badge badge-info"> Date première envoi BAT :' . $d1->format('d-m-Y H:i:s') . '</span></p>';
						$dr2 = '<p style="margin-bottom:0px;"><span class="badge badge-primary"> Date dernière envoi BAT :' . $d2->format('d-m-Y H:i:s') . '</span></p>';
						$tabvalues[] = $dr1 . $dr2;

						// <th>Nb jours de retard</th>

						$spanNbJours = '<span class="badge badge-danger">' . $nbJours . ' jour(s)</span>';
						$tabvalues[] = $spanNbJours;

						$tabjson[] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function exportClientsAction()
	{
		$success = false;
		$request = $this->getRequest();
		$admin_tools = $this->AdminTools();
		$tools = $this->StatistiquesTools();

		$headerXls = array(
			'ID',
			'NUMERO COMPTE',
			'NOM COMPTE',
			'TYPE',
			'EFFECTIF',
			"CODE COMMERCIAL",
			"REPRESENTANT",
			"SIRET",
			"CONTACT",
			"EMAIL",
			"TELEPHONE",
			// "CONTACT",
			"NB COMMANDES",
			"CA COMMANDES",
			"CA MYHD",
			"NB DEVIS"
		);

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'c.idcustomer',
			'c.intraprintcode',
			'c.namecustomer',
			'c.typeclient',
			'c.representative',
			'c.siret',
			'c.nameContactFacturation',
			'c.emailprincipal',
			'c.phone',
			'c.effectif'
		))->from('Admin\Entity\Customer', 'c');//->setMaxResults ( 50 );
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//		var_dump($data_posted);exit;
			$qb->where('c.idcustomer IN (:ids_customers)')->setParameter('ids_customers', $data_posted["selection"]);
		}
		$rsc = $qb->getQuery()->getResult();
		if (count($rsc) > 0) {
			foreach ($rsc as $r) {

				$TAB = $tools->get_stats_customer($r['idcustomer']);

				// Ne pas exporter les clients qui n'ont pas de devis
				// if ($TAB ['STATS_CLIENT_NB_DEVIS']>0){
				$representative = $admin_tools->getRepresentative($r['representative']);
				$name = $representative != null ? $representative->getRepresentativename() : '';

				$bodyXls[] = array(
					$r['idcustomer'],
					$r['intraprintcode'],
					$r['namecustomer'],
					$r['typeclient'],
					$r['effectif'],
					$r['representative'],
					$name,
					$r['siret'],
					$r['nameContactFacturation'],
					$r['emailprincipal'],
					$r['phone'],
					// '',
					$TAB['STATS_CLIENT_NB_COMMANDES'],
					$TAB['STATS_CLIENT_CA'],
					$TAB['STATS_CLIENT_CAMYHD'],
					$TAB['STATS_CLIENT_NB_DEVIS']
				);
				// }
			}
			if (count($bodyXls) > 0) {
				$admin_tools->getExportXls($headerXls, $bodyXls);
			}
		}

		$response = array(
			'success' => $success
		);
		return new JsonModel($response);
		exit();
	}
	/**
	 * Télécharger le bon à tirer
	 */
	public function downloadFileBatAction()
	{
		$idjob = $this->getEvent()->getRouteMatch()->getParam('id');
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		//ROOT_DIR
		//$path = $config ['module_config'] ['ROOT_DIR'].'/public';
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'] . '/public';

		$file = null;
		if ($idjob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idjob)->orderBy('jb.versionbat', 'DESC');
			$medias = $qb->getQuery()->getResult();

			if (count($medias) > 0) {
				$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
				$mediaid = $media->getId();
				$ext = pathinfo($media->getMediaNameBat(), PATHINFO_EXTENSION);
				if ($ext == "pdf" || $ext == "PDF") {
					$file = $ROOT_DIR . '/' . $media->getPathname() . '/' . $media->getMediaNameBat();
				}
			}
		}

		if ($file != null) {
			ini_set('memory_limit', '20000M');
			$response = new \Zend\Http\Response\Stream();
			$response->setStream(fopen($file, 'r'));
			$response->setStatusCode(200);
			$response->setStreamName(basename($file));
			$headers = new \Zend\Http\Headers();
			$headers->addHeaders(array(
				'Content-Disposition' => 'attachment; filename="' . basename($file) . '"',
				'Content-Type' => 'application/octet-stream',
				'Content-Length' => filesize($file),
				'Expires' => '@0', // @0, because zf2 parses date as string to \DateTime() object
				'Cache-Control' => 'must-revalidate',
				'Pragma' => 'public'
			));
			$response->setHeaders($headers);
			return $response;
		}
		exit();
	}
	/**
	 * Script synchro BAT : Parcourir tous le dossier D:\FTP\BAT_ONLINE et faire le traitement des commandes pdf
	 */
	public function synchroBatAction()
	{
		$logFile = 'public/log/synchro_bat.log';
		ini_set('error_log', $logFile);

		$admin_tools = $this->AdminTools();
		$type = 0; // Traitement fichier BAT

		error_log('########## SYNCHRO BAT  ##########');

		$configs = $this->getServiceLocator()->get('config');
		$PATH_BAT_DIR = $configs['module_config']['path_depot_bat'];
		$tools_config = $configs['tools_config']['ROOT_DIR'];
		$path_upload = $configs['module_config']['upload_location'];

		error_log("BAT DIR : " . $PATH_BAT_DIR);

		foreach (glob($PATH_BAT_DIR . '/*_*') as $curFilepath) {

			error_log('TRAITEMENT DU FICHIER : ' . $curFilepath);
			echo "fichier : " . $curFilepath . '<br/>';
			$file_name = basename($curFilepath);

			$ext = pathinfo($file_name, PATHINFO_EXTENSION);

			if ($ext == 'pdf') {
				$tmp = explode('_', $file_name);
				$job_number = $tmp[0];
				$bat_online = false;
				// echo "Dossier n° : ".$job_number;

				if ($job_number) {
					error_log('JOB NUMBER = ' . $job_number);

					$idjob = 0;
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select(array(
						'j.idjob'
					))->from('Admin\Entity\Job', 'j')->where('j.jobnumber = :jobnumber')->setParameter('jobnumber', $job_number);
					$rs = $qb->getQuery()->getResult();
					if (count($rs) > 0) {
						$idjob = $rs[0]['idjob'];
					}

					if ($idjob > 0) {
						error_log('SEARCHED RESULT : ID JOB = ' . $idjob . ' ==> JOB NUMBER = ' . $job_number);

						$numfournisseur = 0;
						$jobNumber = 0;
						$job = $this->getEntityManager()->find('Admin\Entity\Job', $idjob);
						$codeBatState = '';
						if (isset($job)) {
							$codeBatState = $job->getJobstatesid()->getCode();

							$jobNumber = $job->getJobnumber();
							if ($job->getIdFkSupplier() != null)
								$numfournisseur = $job->getIdFkSupplier()->getId();
							error_log("NUM FOURNISSEUR = " . $numfournisseur);
						}

						if ($codeBatState != 'BAT_VAL') {

							$dateNow = new \DateTime();
							$folderYear = $dateNow->format('Y');

							$_destinationPath = $tools_config . 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';
							$_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';

							error_log('DESTINATION PATH 1 = ' . $_destinationPath . ' ==> DESTINATION PATH 2 = ' . $_destinationPath2);

							if (!file_exists($_destinationPath2)) {
								if (!mkdir($_destinationPath2, 0777, true)) {
									error_log('Echec lors de la création des répertoires qui contient les pdf : ' . $_destinationPath2);
								}
							}

							// exit();

							/**
							 */
							// Copie vers le dossier bat
							if (copy($curFilepath, $_destinationPath . '/' . $file_name)) {
								error_log('Fichier copié ' . $curFilepath . ' vers ' . $_destinationPath);

								$version = $admin_tools->getVersionBat($idjob);
								error_log('VERSION BAT = ' . $version);

								$newNamePdf = $jobNumber . '_' . $file_name;

								error_log("EXTENSION = " . $ext);
								if ($version > 0) {
									if ($ext == "pdf") {
										$batSansExtention = explode('.pdf', $file_name);
										$file_nametmp = $batSansExtention[0] . '_v' . $version;
										$newNamePdf = $jobNumber . '_' . $file_nametmp . '.pdf';
									}
								}

								error_log("NOUVEAU FICHIER = " . $newNamePdf);

								$pathRootOldPdf = $_destinationPath2 . '/' . $file_name;
								$pathRootNewNamePdf = $_destinationPath2 . '/' . $newNamePdf;
								$pathRootNewNamePdfclient = $_destinationPath . '/CLIENT_' . $newNamePdf;

								$path_a_encoder = $path_upload . "/" . $folderYear . '/F_' . $numfournisseur . '/BAT';

								error_log("PATH A ENCODER = " . $path_a_encoder);

								// Renomer
								error_log('RENAME : ' . $pathRootOldPdf . ' BY ' . $pathRootNewNamePdf);
								if (rename($pathRootOldPdf, $pathRootNewNamePdf)) {

									// 1 - stocker dans la table Media
									$data_media = array(
										'PATHNAME' => $path_a_encoder,
										'DATE' => $dateNow,
										'TOKENMEDIABAT' => md5($newNamePdf),
										'MEDIANAMEBAT' => $newNamePdf,
										// 'MEDIANAMEBATCLIENT' => 'CLIENT_'.$newNamePdf,
										// 'MEDIANAMEBATSIGNEE' => 'SIGNE_'.$newNamePdf,
										'IDJOBS' => $job,
										'COMMENTSID' => null,
										'ISPRODFILE' => $type
									);

									$tools_madia = $admin_tools->manageMedia($data_media);

									if ($tools_madia != null) {

										// 2 - stocker dans la table Jobbat
										$data_job_bat = array(
											'VERSIONBAT' => $version,
											'IDJOB' => $job,
											'IDMEDIA' => $tools_madia
										);

										$tools_id_file_bat = $admin_tools->manageFileBat($data_job_bat);

										// 3 - update status la table Job
										$Statut = $this->getEntityManager()->find('Admin\Entity\jobstate', 3);

										$data_Job = array(
											'JOB_ID' => $idjob,
											'JOB_STATEID' => $Statut
										);
										$tool_job = $admin_tools->manageJob($data_Job);

										error_log("LOG MAIL : send mail notification   type=RECEPTIONNE_ELL_BAT " . $type);
										if ($type == 0 && isset($job)) {
											// Cloture de la tache BAT en AEL
											$admin_tools->closeAutoTask(null, null, 'BAT reçu', '', $idjob, 'BAT en AEL');

											$type_mail = "RECEPTIONNE_ELL_BAT";
											// 4 - event
											// $nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
											$typeEvent = $type_mail;
											$contentEvent = "(SYNCHRO BAT AUTOMATIQUE) Nouveau élement reçu pour la commande n° " . $job->getJobnumber() . ' télécharger en automatique';
											$data_event = array(
												'ID' => 0,
												'EVENT_TYPE' => $typeEvent,
												'EVENT_DATE' => new \DateTime(),
												'EVENT_CONTENT' => $contentEvent,
												'EVENT_ID_JOB' => $job->getIdjob(),
												'EVENT_ID_USER' => 1
											);
											$tools_id_event = $admin_tools->manageEvents($data_event);

											// send mail type BAT VALIDE
											$mail_subject = "My Havet digital : Commande n° " . $job->getJobnumber();
											$datas_template = $admin_tools->sendMailBatAutomatic($type_mail, $mail_subject, $idjob);

											// Géneration des vignettes
											$Pdftopng_tools = $this->PdftopngTools();
											// delet les vignettes
											foreach (glob($_destinationPath . '/' . $jobNumber . "*.jpg") as $elm) {
												// générer les vignettes
												unlink($elm);
											}

											if ($Pdftopng_tools->createPdfPreview($newNamePdf, $_destinationPath, $jobNumber)) {
												error_log('GENERATION DES VIGNETTE AVEC SUCCES = ' . $newNamePdf);
											}
											// exit();
										}
									}
								} else {
									error_log('ERREUR DE RENOMMAGE DU FICHIER PDF = ' . $job_number . ' !!!');
								}

								// Suppression du fichier
								unlink($curFilepath);
							}

							// exit();
						} else {
							error_log('LE BAT DU DOSSIER N° = ' . $job_number . ' EST EN ETAT VALIDE. PAS DE TRAITEMENT POUR CE DOSSIER !');
						}
					} else {
						error_log('JOB NUMBER = ' . $job_number . ' NOT FOUND ID JOB !!!');
					}

					// exit();
				}
			}
		}

		error_log('---------------------   Finished synchro jobs BATs ---------------------');
		exit();
	}
	//viewagendacommandes
	public function viewagendacommandesAction()
	{
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$dNow = new \DateTime();


		return new ViewModel(array(
			'loggedUser' => $loggedUser,
			'dNow' => $dNow,
		));
	}
	//
	public function getJobsFullcalendarAction()
	{
		$admin_tools = $this->AdminTools();
		$stats_tools = $this->StatistiquesTools();

		$limit = 1000;

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('j')->from('Admin\Entity\Job', 'j');
		$qb->andWhere('j.isactiveCmd = 1');
		//$qb->andWhere ( 'j.batdate IS NOT NULL' );
		$qb->andWhere('j.idfksupplier > 0');

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			//TYPE_ACTION facturation infos
			if (isset($data_posted['TYPE_ACTION']) && !empty($data_posted['TYPE_ACTION'])) {

				$formatDateM = (isset($data_posted['DATE_MONTH']) && !empty($data_posted['DATE_MONTH'])) ? $data_posted['DATE_MONTH'] : null;
				if ($formatDateM != null) {

					$date = new \DateTime($formatDateM);

					$f1 = $date;
					$f1->modify('first day of this month');
					$date_first = $f1->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');

				}

				//Cas calcule de ca facturation
				if ($data_posted['TYPE_ACTION'] == 'F') {

					if ($date_first != null && $date_last != null) {

						$TAB_RESULT = $stats_tools->get_commandes_for_facturation($date_first, $date_last, $admin_tools);
						$array = array(
							'NB_CMDS' => $TAB_RESULT['NB_CMDS'],
							'TOTAL_PV' => $TAB_RESULT['TOTAL_PV'],
							'TOTAL_PA' => $TAB_RESULT['TOTAL_PA'],
							'TOTAL_CA_MYHD' => $TAB_RESULT['TOTAL_CA_MYHD'],
						);
					}
					return new JsonModel($array);
					exit();

				}

				//Cas export
				if ($data_posted['TYPE_ACTION'] == 'EXPORT') {

					//IS_TOTAL_EXPORT
					$isTotalExport = (isset($data_posted['IS_TOTAL_EXPORT']) && !empty($data_posted['IS_TOTAL_EXPORT'])) ? $data_posted['IS_TOTAL_EXPORT'] : 0;

					$headerXls = array(
						'ID',
						'N° COMMANDE',
						'DATE CREATION',
						'CLIENT',
						'CONTACT',
						'TITRE',
						'QUANTITE',
						'STATUS COMMANDE',
						'DATE D\'EXPEDITION PREVISIONNELLE',
						'DATE D\'EXPEDITION REELLE',
						'ETAT BAT',
						'DATE VALIDATION BAT',
						'FOURNISSEUR',
						'CA MYHD',
						'PRIX PROPOSE',
						'PRIX ACHAT',
						'CAHRGE D\'AFFAIRE'
					);

					$tab_liste_jobs = $stats_tools->get_ids_commandes_for_facturation($date_first, $date_last, $isTotalExport);

					if (count($tab_liste_jobs) > 0) {
						$bodyXls = array();
						$totalPrixPropose = $totalPrixAchat = $totalCaMyhd = 0;
						foreach ($tab_liste_jobs as $id) {

							$j = $this->getEntityManager()->find('Admin\Entity\Job', $id);

							// $j=new Job();

							$num = $j->getJobnumber();
							$dateCreation = ($j->getDate() != null) ? $j->getDate()->format('d-m-Y') : '--';
							$dateBAT = ($j->getBatdate() != null) ? $j->getBatdate()->format('d-m-Y') : '--';

							$client = '';
							if ($j->getCustomerid() != null && $j->getCustomerid() > 0) {
								// $customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
								$client = $admin_tools->getNameCustomer($j->getCustomerid());
							}

							$titre = $j->getTitle();

							$frs = ($j->getIdfksupplier() != null) ? $j->getIdfksupplier()->getName() . ' (' . $j->getIdfksupplier()->getCode() . ')' : '--';

							$prixPropose = ($j->getPrice() != '') ? $j->getPrice() : '0';
							$totalPrixPropose += $prixPropose;
							$prixPao = ($j->getPricepao() != '') ? $j->getPricepao() : '0';
							$prixFrs = ($j->getPricefournisseur() != '') ? $j->getPricefournisseur() : '0';
							$totalPrixAchat += $prixFrs;
							// $prixValide = $prixPropose;

							$caMyhd = ($j->getPricecommission() != '') ? $j->getPricecommission() : '0';

							$totalCaMyhd += $caMyhd;
							$deviseur = $commercial = $numDevis = '';
							if ($j->getIfkquote() != null) {
								$q = $j->getIfkquote();

								$numDevis = $q->getQuotenumber() . '/' . $q->getVarnumber();

								if ($q->getIdfkuser() > 0) {
									$deviseur = $admin_tools->getNameUser($q->getIdfkuser());
								}
								$commercial = $q->getCommercialname() . ' (' . $q->getCommercialcode() . ')';
							}

							$qte = $j->getQuantity();

							$nameContact = $telContact = '';
							if ($j->getContactsid() > 0) {
								$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $j->getContactsid());
								if ($contact != null) {
									// $contact=new Contact();
									$nameContact = $contact->getFirstname() . ' ' . $contact->getLastname();

									if ($contact->getPhone() != '') {
										$telContact = $contact->getPhone();
									}
								}
							}

							$statusCommande = '';
							if ($j->getJobstatusid() != null) {
								$statusCommande = $j->getJobstatusid()->getNamestatus();
							}

							$stateBat = '';
							if ($j->getJobstatesid() != null) {
								$stateBat = $j->getJobstatesid()->getNamestate();
							}

							$delivryDate = null;
							if ($j->getJobstatusid()->getCode() == 'DISPATCH') {
								//$j=new Job();
								$delivryDate = $j->getDeliverydate();
							}

							//$j=new Job();
							$dateExpeditionprevuedate = ($j->getExpeditionprevuedate() != null) ? $j->getExpeditionprevuedate()->format('d-m-Y') : '--';

							$arrayBodyXls = array(
								$j->getIdjob(),
								$num,
								$dateCreation,
								$client,
								$nameContact . ' - ' . $telContact,
								$titre,
								$qte,
								$statusCommande,
								$dateExpeditionprevuedate,
								($delivryDate != null) ? $delivryDate->format('d-m-Y') : '--',
								$stateBat,
								$dateBAT,
								$frs,
								$caMyhd,
								$prixPropose,
								$prixFrs,
								$commercial
							);

							$bodyXls[] = $arrayBodyXls;
						}

						$arrayBodyXls = array(
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'',
							'TOTAL : ',
							$totalCaMyhd,
							$totalPrixPropose,
							$totalPrixAchat,
							'',
						);

						$bodyXls[] = $arrayBodyXls;

						if (count($bodyXls) > 0) {
							$admin_tools->getExportXls($headerXls, $bodyXls);
						}
					}

					$response = array(
						'success' => true
					);
					return new JsonModel($response);
					exit();

				}


			}


			if (isset($data_posted['search_value']) && !empty($data_posted['search_value'])) {
				$searched_value = $data_posted['search_value'];

				$array_ids_cmds = array();

				// RECHERCHE PAR CLIENT
				$ids_customers = array();
				$ids_customers = $admin_tools->getIdsCustomersByValue($searched_value);
				$qbs = $this->getEntityManager()->createQueryBuilder();
				$qbs->select('j.idjob')->from('Admin\Entity\Job', 'j')
					->where('j.idjob like :values')->orwhere('j.jobnumber like :values')
					->setParameter('values', '%' . trim($searched_value) . '%')
					->orWhere('j.customerid IN (:ids_customers)')->setParameter('ids_customers', $ids_customers);
				$rsJobs = $qbs->getQuery()->getResult();
				if (count($rsJobs) > 0) {
					foreach ($rsJobs as $rj) {
						$array_ids_cmds[] = $rj['idjob'];
					}
				}

				if (count($array_ids_cmds) > 0) {
					$qb->andWhere('j.idjob IN (:ids)')->setParameter('ids', $array_ids_cmds);
				}

			}

			//TAB_IDS_STATUS
			if (isset($data_posted['TAB_IDS_STATUS']) && !empty($data_posted['TAB_IDS_STATUS'])) {
				if (count($data_posted['TAB_IDS_STATUS']) > 0) {
					$qb->andWhere('j.jobstatusid IN (:ids_status)')->setParameter('ids_status', $data_posted['TAB_IDS_STATUS']);
				}
			}


			if (isset($data_posted['ID_FRS']) && !empty($data_posted['ID_FRS'])) {
				$idFrs = $data_posted['ID_FRS'];
				if ($idFrs > 0) {
					$qb->andWhere('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs);
				}
			}

			if (isset($data_posted['CODE_REPRESENTATIVE']) && !empty($data_posted['CODE_REPRESENTATIVE'])) {
				$code = $data_posted['CODE_REPRESENTATIVE'];
				if ($code > 0) {
					$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code);
				}
			}

		}


		//$qb->setMaxResults ( $limit )->orderBy ( 'j.jobnumber', 'DESC' );
		$qb->orderBy('j.jobnumber', 'DESC');
		$jobs = $qb->getQuery()->getResult();

		$dNow = new \DateTime();

		$dataJobs = array();
		if (count($jobs) > 0) {
			foreach ($jobs as $j) {

				//$j=new Job();

				$backgroundColor = $admin_tools->getCodeColorJobState($j->getJobstatusid()->getCode());

				$fabbgColor = '';

				$customer = null;
				if ($j->getCustomerid() > 0) {
					$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $j->getCustomerid());
				}

				//En retard 
				$enAlert = 0;
				$bgAlert = '';
				$iconeAlert = '';

				$startDateExpedition = $endDateExpedition = null;

				//Date expédition prévisionnelle
				//$j=new Job();
				//$dateExpedition=$admin_tools->getDateExpeditionCommande($j->getIdjob());
				$dateExpedition = ($j->getExpeditionprevuedate() != null) ? $j->getExpeditionprevuedate() : $j->getDate();

				if ($dateExpedition != null) {
					$startDateExpedition = $dateExpedition->format('Y-m-d H:i');
					$endDateExpedition = $dateExpedition->format('Y-m-d H:i');
					//in_array($j->getJobstatusid()->getCode(),array('PRE_IN_PROGRESS','WORK_IN_PROGRESS','IN_PRODUCTION'))
					if ($j->getJobstatesid() != null) {
						if ($j->getJobstatesid()->getCode() == 'BAT_VAL' && in_array($j->getJobstatusid()->getCode(), array('PRE_IN_PROGRESS', 'WORK_IN_PROGRESS', 'IN_PRODUCTION')) && $dateExpedition < $dNow) {
							$enAlert = 1;
						}
					}
				}


				if ($enAlert > 0) {
					$bgAlert = '#ee3336';
					$iconeAlert = '<i class="fa fa-warning"></i> ';
				}

				$isAEL = 0;
				if ($j->getJobstatesid() != null) {
					if ($j->getJobstatesid()->getCode() == 'BAT_AEL') {
						$isAEL = 1;
					}
				}


				$representativeName = $j->getCommercialname() . ' (' . $j->getCommercialcode() . ')';

				$EnRetard = 0;
				$stringIndicateurs = '';

				$risqueDeRetard = $isVerrouille = 0;

				//$customer=new Customer();
				$dateValidationBat = '';
				if ($j->getBatdate() != null) {
					$dateValidationBat = ' - ' . $j->getBatdate()->format('d-m-Y');
				}

				$clStateBat = $admin_tools->getClassJobBat($j->getJobstatesid()->getCode());
				$etatBAT = ($j->getJobstatesid() != null) ? '<span class="badge badge-' . $clStateBat . '">' . $j->getJobstatesid()->getNamestate() . ' ' . $dateValidationBat . '</span>' : '';
				$clStatus = $admin_tools->getClassJobState($j->getJobstatusid()->getCode());
				$statusCommande = ($j->getJobstatusid() != null) ? '<span class="badge badge-' . $clStatus . '">' . $j->getJobstatusid()->getNamestatus() . '</span>' : '';
				//Cas commande expédié on ajoute date expédition
				if ($j->getJobstatusid()->getCode() == 'DISPATCH') {
					//$j=new Job();
					$delivryDate = $j->getDeliverydate();
					if ($delivryDate != null) {
						$statusCommande .= ' le <span class="badge badge-' . $clStatus . '">' . $delivryDate->format('d-m-Y') . '</span>';
					}
				}

				//Facture 
				//$j=new Job();
				$numFacture = '--';
				if ($j->getIdfacture() != null) {
					$numFacture = '<span class="badge badge-success">' . $j->getIdfacture()->getNumfacture() . '</span>';
				}

				$dataJobs[] = [
					'id' => $j->getIdjob(),
					'dateCreation' => $j->getDate()->format('d-m-Y'),
					'title' => $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')',
					//'title' => $customer->getIntraprintcode(),
					'titreCommande' => $j->getTitle(),
					'qte' => $j->getQuantity(),
					'dossier' => $j->getJobnumber(),
					'statusDossier' => $j->getJobstatusid()->getCode(),
					'client' => $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')',
					'post' => 'LIVRAISON',
					'produit' => ($j->getProduct() != null) ? $j->getProduct() : '--',
					'fab' => ($j->getFabname() != null) ? $j->getFabname() : '--',
					'fournisseur' => $j->getIdfksupplier()->getName() . ' - Tél : ' . $j->getIdfksupplier()->getTel(),
					'codeFournisseur' => $j->getIdfksupplier()->getName(),
					'start' => $startDateExpedition,
					'end' => $endDateExpedition,
					'numFacture' => $numFacture,

					'StatusCommande' => $statusCommande,
					'EtatBat' => $etatBAT,

					'backgroundColor' => $backgroundColor,
					'fabbgColor' => $fabbgColor,
					'bgAlert' => $bgAlert,
					'iconeAlert' => $iconeAlert,
					'stringIndicateurs' => $stringIndicateurs,
					//'stringDelaiImperatif' => $stringDelaiImperatif,
					//'contraintesDebut' => $cDebut,
					//'contraintesFin' => $cFin,
					'isAel' => $isAEL,
					'representativeName' => $representativeName,
					'representativeCode' => 'C : ' . $j->getCommercialcode(),
					//'nbrDeplacementDossier' => $nbrDeplacementDossier,
					'isVerrouille' => $isVerrouille,
					//'EnRetard'=>$EnRetard,
					//'risqueDeRetard'=>$risqueDeRetard,
					'prixPropose' => $j->getPrice(),
					'prixPao' => $j->getPricepao(),
					'prixFrs' => $j->getPricefournisseur(),
					'caMyhd' => $j->getPricecommission(),

				];
			}
		}
		echo json_encode($dataJobs);
		exit();
	}
	/**
	 * Cette fonction va ettre appelé une fois pour mettre a jour les champs :
	 * DeliveryDate
	 * expeditionPrevuDate
	 */
	public function majDateExpeditionJobsAction()
	{
		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('j.idjob')->from('Admin\Entity\Job', 'j')
			->where('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid NOT IN (:ids)')->setParameter('ids', array(7))
			//->andWhere ( 'j.date > :date' )->setParameter ( 'date', '01-01-2019' )
		;
		//->setMaxResults ( 100 );
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $j) {
				$t = $admin_tools->getDateExpeditionJob($j['idjob']);
				if (count($t) > 0) {

					$expeditionPrevueDate = (isset($t['EXPEDITION_PREVUE_DATE']) && !empty($t['EXPEDITION_PREVUE_DATE'])) ? $t['EXPEDITION_PREVUE_DATE'] : null;
					$deliveryDate = (isset($t['DELEVERY_DATE']) && !empty($t['DELEVERY_DATE'])) ? $t['DELEVERY_DATE'] : null;

					if ($expeditionPrevueDate == null) {
						$expeditionPrevueDate = $admin_tools->getDateExpeditionCommande($j['idjob']);
					}

					$data_job = array(
						'JOB_ID' => $j['idjob'],
						'ExpeditionPrevueDate' => ($expeditionPrevueDate != null) ? $expeditionPrevueDate : null,
						'JOB_DELIVERYDATE' => ($deliveryDate != null) ? $deliveryDate : null,
					);
					if ($j['idjob'] > 0) {
						$jobr = $admin_tools->manageJob($data_job);
					}
				}
			}
		}
		exit();
	}
	/**
	 * Relancer tous les fournisseurs qui ont des commandes en retard de livraison
	 */
	public function relanceJobsFrsRetardLivraisonAction()
	{
		$logFile = 'public/log/relance_jobs_log.log';
		ini_set('error_log', $logFile);

		$admin_tools = $this->AdminTools();
		$success = false;



		$tabFrs = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('j'))->from('Admin\Entity\Job', 'j')
			->where('j.jobstatesid = :jobstatesid')->setParameter('jobstatesid', 2)
			->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', 6)
			->andWhere('j.expeditionprevuedate IS NOT NULL')
			->andWhere('j.idfksupplier > 0');
		$rsJobs = $qb->getQuery()->getResult();
		if (count($rsJobs) > 0) {
			foreach ($rsJobs as $j) {
				//$j=new Job();
				$tabFrs[$j->getIdfksupplier()->getId()][] = $j->getIdjob();
			}
		}

		if (count($tabFrs) > 0) {

			$htmlTableMailRecap = '';
			$nbRecapNotifs = 0;
			foreach ($tabFrs as $idSupplier => $v) {
				//echo 'Fournisseur n° : '.$idSupplier.'<br>';
				//error_log('Fournisseur n° : '.$idSupplier);
				$supplier = $this->getEntityManager()->find('Admin\Entity\HdSupplier', $idSupplier);
				$frsName = $supplier->getName();

				$htmlTableMailRecap .= '<p><strong>' . $frsName . '</strong></p>';

				$nbNotifs = 0;
				if (count($v) > 0) {
					$htmlTableRfq = '<table style="font-size: 12px;" class="table table-striped table-hover">';
					$htmlTableBody = '';
					foreach ($v as $idJob) {

						$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);

						if ((new \DateTime())->diff($job->getExpeditionprevuedate())->format('%R%a days') < 0) {
							$nbNotifs++;
							$nbRecapNotifs++;
							$numJob = $job->getJobnumber();
							$title = $job->getTitle();
							$qte = $job->getQuantity();

							$customer = null;
							$nameCustomer = '';
							if ($job->getCustomerid() > 0) {
								$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $job->getCustomerid());
								$nameCustomer = $customer->getNamecustomer() . ' (' . $customer->getIntraprintcode() . ')';
							}


							$nameContact = '';
							if ($job->getContactsid() > 0) {
								$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
								if ($contact != null) {
									$nameContact = $contact->getFirstname() . ' ' . $contact->getLastname();
								}
							}


							$htmlTableBody .= '<tr>';
							$htmlTableBody .= '<td>N°: ' . $numJob . ' - ' . $title . ' - ' . $qte . ' Ex - ' . $nameCustomer . ' - ' . $nameContact . '</td>';
							$htmlTableBody .= '<td>Bat validé le : ' . $job->getBatdate()->format('d-m-Y') . '</td>';
							$htmlTableBody .= '<td> Livraison prévue le : ' . $job->getExpeditionprevuedate()->format('d-m-Y') . '</td>';
							$htmlTableBody .= '</tr>';
						}

					}
					$htmlTableRfq .= $htmlTableBody . '</table>';


					$newBodyMail = '';
					$datas_template = $admin_tools->getContentTemplateMail('RELANCE_RETARD_LIVRAISON_FRS');
					if (count($datas_template) > 0 && $nbNotifs > 0) {

						$configs = $this->getServiceLocator()->get('config');
						// Les emails DEV
						$dev1_mail = $configs['mail_config']['dev1_mail'];
						$dev2_mail = $configs['mail_config']['dev2_mail'];
						$dev3_mail = $configs['mail_config']['dev3_mail'];

						$fab_mail = $configs['mail_config']['fab_mail'];
						$admin_mail = $configs['mail_config']['admin1_mail'];

						// Infos ste
						$link_myhd = $configs['module_config']['domaine'];
						$company_name = $configs['site_config']['name'];
						$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
						$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
						$company_tel = $configs['site_config']['tel'];
						$company_gerant = $configs['site_config']['gerant'];

						$from_mail = $datas_template["sourceMail"];
						$templateHtmlMail = $datas_template["contentEmail"];
						$keyword = array(
							"{header_mail_img}",
							"{titre}",
							'{Fournisseur}',
							"{nbNotifs}",
							'{htmlTableJobs}',
							"{company_name}",
							"{company_adress_l_1}",
							"{company_adress_l_2}",
							"{company_tel}"
						);

						$keyreplace = array(
							$datas_template["urlImage"],
							$datas_template["subjectEmail"],
							$frsName,
							$nbNotifs,
							$htmlTableRfq,
							$company_name,
							$company_adress_l_1,
							$company_adress_l_2,
							$company_tel
						);
						$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
						if (isset($newBodyMail) && !empty($newBodyMail)) {
							$mail_subject = $nbNotifs . ' commande(s) en retard de livraison';
							$data = array(
								'body_mail' => $newBodyMail,
								'title_mail' => $mail_subject
							);
							$template = 'template_mail';

							$mail_to_array = array();
							if ($idSupplier > 0) {
								$idTemplateMail = $datas_template["id"];
								$mail_to_array = $admin_tools->getEmailFournisseursByConfigsTemplate($idSupplier, $idTemplateMail);
								$mail_to_array[] = "lhavet@havetdigital.fr";

							}
							//error_log(print_r($mail_to_array,true));
							//$mail_to_array=array($dev1_mail);


							$mail_bcc_array[] = $dev1_mail;
							$mail_bcc_array[] = "lhavet@havetdigital.fr";
							$mail_bcc_array[] = "hbriere@havetdigital.fr";
							//$mail_bcc_array [] = $admin_mail;//gh cc
							//$mail_bcc_array [] = $fab_mail;//fab cc

							$mail_to_array = array_unique($mail_to_array);
							$mail_bcc_array = array_unique($mail_bcc_array);

							if (count($mail_to_array) > 0) {
								$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
							}

						}

					}
					//echo $htmlTableRfq;
					$htmlTableMailRecap .= $htmlTableRfq;

				}

			}
			//Envoyer un mail de récap qui regroupe tous les fournisseurs au lieu d'un mail par frs
			$newBodyMail = '';
			$datas_template = $admin_tools->getContentTemplateMail('RELANCE_RETARD_LIVRAISON_FRS');
			if (count($datas_template) > 0 && $nbRecapNotifs > 0) {

				$configs = $this->getServiceLocator()->get('config');
				// Les emails DEV
				$dev1_mail = $configs['mail_config']['dev1_mail'];
				$dev2_mail = $configs['mail_config']['dev2_mail'];
				$dev3_mail = $configs['mail_config']['dev3_mail'];

				$fab_mail = $configs['mail_config']['fab_mail'];
				$admin_mail = $configs['mail_config']['admin1_mail'];

				// Infos ste
				$link_myhd = $configs['module_config']['domaine'];
				$company_name = $configs['site_config']['name'];
				$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
				$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
				$company_tel = $configs['site_config']['tel'];
				$company_gerant = $configs['site_config']['gerant'];

				$from_mail = $datas_template["sourceMail"];
				$templateHtmlMail = $datas_template["contentEmail"];
				$keyword = array(
					"{header_mail_img}",
					"{titre}",
					'{Fournisseur}',
					"{nbNotifs}",
					'{htmlTableJobs}',
					"{company_name}",
					"{company_adress_l_1}",
					"{company_adress_l_2}",
					"{company_tel}"
				);

				$keyreplace = array(
					$datas_template["urlImage"],
					$datas_template["subjectEmail"],
					'',
					$nbRecapNotifs,
					$htmlTableMailRecap,
					$company_name,
					$company_adress_l_1,
					$company_adress_l_2,
					$company_tel
				);
				$newBodyMail = str_replace($keyword, $keyreplace, $templateHtmlMail);
				if (isset($newBodyMail) && !empty($newBodyMail)) {
					$mail_subject = 'Mail récapitulatif frournisseurs: ' . $nbRecapNotifs . ' commande(s) en retard de livraison';
					$data = array(
						'body_mail' => $newBodyMail,
						'title_mail' => $mail_subject
					);
					$template = 'template_mail';

					$mail_to_array = array($admin_mail);
					$mail_to_array[] = "lhavet@havetdigital.fr";


					$mail_bcc_array[] = $dev1_mail;
					$mail_bcc_array[] = $fab_mail;//fab cc

					$mail_to_array = array_unique($mail_to_array);
					$mail_bcc_array[] = "hbriere@havetdigital.fr";
					$mail_bcc_array = array_unique($mail_bcc_array);

					if (count($mail_to_array) > 0) {
						$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $mail_subject, $template, $data, null, $from_mail);
					}

				}

			}


		}

		$responseJson = array(
			'success' => $success
		);
		return new JsonModel($responseJson);
		exit();
	}
	public function synchroniseWcProductVariations($idwcproduct)
	{
		$success = false;
		if ($idwcproduct) {
			$admin_tools = $this->AdminTools();
			$config = $this->getServiceLocator()->get('config');

			$url_woocommerce_custom_social_protect = $config['module_config']['url_woocommerce_custom_social_protect'];
			$consumer_key = $config['module_config']['consumer_key'];
			$consumer_secret = $config['module_config']['consumer_secret'];

			$woocommerce = new \Lib\WooCommerce\Client(
				$url_woocommerce_custom_social_protect,
				$consumer_key,
				$consumer_secret,
				[
					'version' => 'wc/v3',
				]
			);
			try {
				$rs_product = $woocommerce->get('products/' . $idwcproduct);
				$codeCurrency = 'EUR';
				if ($rs_product->meta_data[11]) {
					$codeCurrency = $rs_product->meta_data[11]->value;
				}

				$currency_id = $admin_tools->getCurrencyByCode($codeCurrency);
				$results = $woocommerce->get('products/' . $idwcproduct . '/variations');
				if (count($results) > 0) {
					foreach ($results as $row) {
						$idwcvariation = $row->id;
						$quantity = $is_packing = $is_size = $is_custom_logo = 0;
						if ($row->attributes) {
							$quantity = str_replace(" ", "", $row->attributes[0]->option);
							if ($row->attributes[1]->option == "OUI") {
								$is_packing = 1;
							}
						}
						$id = $admin_tools->getWcProductVariations($idwcvariation);
						$data_wc = array(
							'id' => $id,
							'wc_id_product' => $idwcproduct,
							'wc_id_variation' => $idwcvariation,
							'quantity' => $quantity,
							'is_packing' => $is_packing,
							'is_size' => $is_size,
							'is_custom_logo' => $is_custom_logo,
							'price' => $row->price,
							'currency_id' => $currency_id
						);
						$var_id = $admin_tools->manageWcProductVariations($data_wc);
					}
				}

				$success = true;

			} catch (\Lib\WooCommerce\HttpClient\HttpClientException $e) {
				$success = false;
			}

		}
		return $success;
	}
	public function callApiWcAction()
	{
		$idwc = (int) $this->getEvent()->getRouteMatch()->getParam('idwc');

		$logFile = 'public/logs/api_wc_custom_social_protect.log';
		ini_set('error_log', $logFile);


		$admin_tools = $this->AdminTools();
		/*
					$path_xlsx = 'C:\xampp\htdocs\myHDpublic/pa_wc.xlsx';
					$headerRow = 1;
					$globalArray = $admin_tools->getXlsData ( $path_xlsx, $headerRow );
					//var_dump($globalArray);

					if(count($globalArray)>0){
						foreach($globalArray as $row){
							$id=$admin_tools->getWcProductVariations($row['wc_id_product'],$row['quantity'],$row['currency_id']);
							$data_wc=array(
								'id'=>$id,
								'wc_id_product'=>$row['wc_id_product'],
								'quantity'=>$row['quantity'],
								'pa'=>$row['pa'],
								'pae'=>$row['pae'],
								'currency_id'=>$row['currency_id']
							);
							$var_id=$admin_tools->manageWcProductVariations($data_wc);
						}
					}
					exit();
					*/

		$config = $this->getServiceLocator()->get('config');

		$url_woocommerce_custom_social_protect = $config['module_config']['url_woocommerce_custom_social_protect'];
		$consumer_key = $config['module_config']['consumer_key'];
		$consumer_secret = $config['module_config']['consumer_secret'];

		$woocommerce = new \Lib\WooCommerce\Client(
			$url_woocommerce_custom_social_protect,
			$consumer_key,
			$consumer_secret,
			[
				'wp_json' => true,
				'version' => 'wc/v3',
				'query_string_auth' => true,
			]
		);
		try {

			//$results=$woocommerce->get('products/633/variations');
			//var_dump($results);
			//exit();

			// Array of response results.
			if ($idwc > 0) {
				$results[0] = $woocommerce->get('orders/' . $idwc);
			} else {
				$results = $woocommerce->get('orders');
			}
			//echo '<pre><code>' . print_r( $results, true ) . '</code><pre>'; // JSON output.
			//var_dump($results);
			//exit();

			if (count($results) > 0) {
				foreach ($results as $job) {
					echo '<p style="color:green;">Commande id : #' . $job->id . '</p>';
					//var_dump($job);exit();

					echo '<p style="color:blue;">Client : #' . $job->customer_id . '</p>';
					$customerInfo = $woocommerce->get('customers/' . $job->customer_id);
					$currency_id = $admin_tools->getCurrencyByCode($job->currency);
					//var_dump($customerInfo);


					//Affecter a gonzague
					$representativeCode = 6;
					$representativeName = 'Gonzague HAVET';

					$emailContact = $customerInfo->email;
					//chercher dans la table contact
					$tab = $admin_tools->getCustomerContactByEmail($emailContact);
					$ID_CONTACT = $ID_CUSTOMER = 0;
					if (count($tab) > 0) {
						$ID_CONTACT = $tab['ID_CONTACT'];
						$ID_CUSTOMER = $tab['ID_CUSTOMER'];
					} else {
						//creation contact et client

						$namecustomer = $customerInfo->billing->company;

						$siret = '';
						if (count($customerInfo->meta_data) > 0) {
							$siret = $customerInfo->meta_data[1]->value;
						}

						$adresse = $customerInfo->billing->address_1 . ' ' . $customerInfo->billing->address_2;
						$city = $customerInfo->billing->city;
						$zipcode = $customerInfo->billing->postcode;
						$country = $customerInfo->billing->country;
						$phone = $customerInfo->billing->phone;

						$first_name = $customerInfo->billing->first_name;
						$last_name = $customerInfo->billing->last_name;
						$name_contact_facturation = $customerInfo->billing->first_name . ' ' . $customerInfo->billing->last_name;

						$modeReglement = $job->payment_method_title;

						$data = array(
							'idcustomer' => 0,
							'intraprintcode' => null,
							'creationdate' => new \DateTime(),
							'updatedate' => new \DateTime(),
							'fabname' => null,
							'namecustomer' => $namecustomer,
							'siret' => $siret,
							'adresse' => $adresse,
							'city' => $city,
							'zipcode' => $zipcode,
							'country' => $country,
							'phone' => $phone,
							'emailprincipal' => $emailContact,
							'typeclient' => 'Customer',
							'expert' => 'Gonzague Havet',
							'representative' => $representativeCode,
							'methodeReglement' => 'SUR FACTURE',
							'modeReglement' => 'VIREMENT',
							'delaiReglement' => null,
							'name_contact_facturation' => $name_contact_facturation,
							'tel_contact_facturation' => $phone,
							'mail_contact_facturation' => $emailContact,
							'adresse_facturation' => $adresse,
							'city_facturation' => $city,
							'zipcode_facturation' => $zipcode,
							'country_facturation' => $country,
							'currencyId' => $currency_id,
							'enabled' => 1,
							'isactive' => 1
						);
						$tools_id_customer = $admin_tools->manageCustomer($data);
						//Generation du code intraprint
						if ($tools_id_customer > 0) {
							$ID_CUSTOMER = $tools_id_customer;
							$intraprintcode = $admin_tools->generateCodeClient($namecustomer, $tools_id_customer);
							if (isset($intraprintcode) && !empty($intraprintcode)) {
								$data = array(
									'idcustomer' => $tools_id_customer,
									'intraprintcode' => $intraprintcode
								);
								$tools_id = $admin_tools->manageCustomer($data);
							}
							//Création de contact
							$data_contact = array(
								"CONTACT_ID" => 0,
								"CONTACT_CIVILITE" => '',
								"CONTACT_FIRSTNAME" => $first_name,
								"CONTACT_LASTNAME" => $last_name,
								"CONTACT_TEL" => $phone,
								"CONTACT_FAX" => '',
								"CONTACT_MOBILE" => '',
								"CONTACT_EMAIL" => $emailContact,
								"CONTACT_IS_FIRST" => 1,
								"CONTACT_ADRESSE" => $adresse,
								"CONTACT_ZIPCODE" => $zipcode,
								"CONTACT_CITY" => $city,
								"CONTACT_COUNTRY" => $country,
								"CONTACT_ID_CUSTOMER" => $tools_id_customer,
								"CONTACT_IS_ACTIVE" => 1
							);
							$tools_id_contact = $admin_tools->manageContact($data_contact);
							if ($tools_id_contact > 0) {
								$ID_CONTACT = $tools_id_contact;
								// Creation compte user Hd
								$id_user = $admin_tools->getIdUser($tools_id_customer, $tools_id_contact);

								if ($id_user == 0) {
									$profileid = $this->getEntityManager()->find('Admin\Entity\Profile', 2);
									$lang = $this->getEntityManager()->find('Admin\Entity\Lang', 1);
									$login = $admin_tools->generatedLoginClientUser($intraprintcode, $first_name, $last_name);
									$data_user = array(
										"id" => 0,
										"langIdlang" => $lang,
										"genderUser" => null,
										"firstnameUser" => $first_name,
										"lastnameUser" => $last_name,
										"emailUser" => $emailContact,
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
									$tools_id_user = $admin_tools->manageUser($data_user);
								}
							}
						}

					}

					$jobTitle = '(csp) #' . $job->number;

					$productName = $quantity = '';

					$pv = $pa = $ca = $pao = 0;
					$txtEmballage = $finishingNotes = $format = '';
					$avecEmballage = 0;
					if ($job->line_items) {

						$idwcproduct = $job->line_items[0]->product_id;
						/*
															if($idwcproduct){
																$this->synchroniseWcProductVariations($idwcproduct);
															}
															*/

						$productName = $job->line_items[0]->name;
						$meta_data = $job->line_items[0]->meta_data;
						if (count($meta_data) > 0) {
							$quantity = str_replace(" ", "", $meta_data[0]->value);
							$txtEmballage = 'Emballage individuel: ' . $meta_data[1]->value;

							if ($meta_data[1]->value == "OUI") {
								$avecEmballage = 1;
							}
							$format = $meta_data[2]->value;
							$finishingNotes = 'Ajouter logo Fond COVID-19: ' . $meta_data[3]->value;
						}
						$jobTitle .= ' - ' . $productName . ' (' . $quantity . ')';
						$pv = $job->line_items[0]->subtotal;
					}


					//code dev connect masque = 00044 ou havet digital code = 000xx table settings
					$setting = $admin_tools->getWcProductSettings($idwcproduct);
					if ($setting != null) {
						$codeSupplier = $setting->getCodeFrs();
						$codeClient = $setting->getCodeClient();
						$codeProjectManager = $setting->getCodeProjectManager();
					} else {
						$codeSupplier = '00044';//havet digital
						$codeProjectManager = 'HD';
						$codeClient = 'CH19284';//havet digital
						if ($job->currency == "MAD") {
							$codeSupplier = '00042';//devConnect
							$codeProjectManager = 'DVC';//devConnect
							$codeClient = 'CD19283';//devConnect
						}
					}

					$frs = $admin_tools->getSupplierByCode($codeSupplier);
					//havet digital ou dev connect
					$project_manager_id = $admin_tools->getProjectManagerByCode($codeProjectManager);
					//chercher le prix d'achat table hd_wc_product_variations
					//echo '***********qte='.$quantity.'*********<br>';
					$total_tax = $job->total_tax;
					$tabprice = $admin_tools->getPriceByIdProductAndQuantityAndCurrency($idwcproduct, $quantity, $currency_id);
					//echo '***********pa='.$pa.'*********';

					$pa = $tabprice['pa'];
					if ($avecEmballage == 1) {
						$pa = $tabprice['pae'];
					}

					//calcule caMyhd
					$ca = ($pv > $pa) ? $pv - $pa : 0;

					$idjob = $admin_tools->getJobByNumCspAndVersion($job->number, 1);
					$data_job = array(
						'JOB_ID' => $idjob,
						'JOB_IS_MYHDCMD' => 0,
						'JOB_NUM_CSP' => $job->number,
						'JOB_VERSION_CSP' => 1,
						'JOBNUMBER' => null,
						'DATE_CREATE' => new \DateTime($job->date_created),
						'JOB_TITLE' => $jobTitle,
						'JOB_PRODUCT' => $productName,
						'JOB_QUANTITY' => $quantity,
						'JOB_CONTACTSID' => $ID_CONTACT,
						'JOB_CUSTOMERID' => $ID_CUSTOMER,
						'JOB_ESTIMATE_PRICE' => $pv,
						'JOB_PRICE' => $pv,
						'JOB_PRICE_FOURNISSEUR' => $pa,
						'JOB_PRICE_PAO' => $pao,
						'JOB_PRICE_COMMISSION' => $ca,
						'JOB_JOBSTATUSID' => $admin_tools->getStatusStateJobByCode('PRE_IN_PROGRESS', 'STATUS'),
						'JOB_STATEID' => $admin_tools->getStatusStateJobByCode('BAT_AEL', 'STATE'), // BAT en cours de traitement
						'JOB_IDFKSUPPLIER' => $frs,
						'JOB_IFKQUOTE' => null,
						'COMMERCIALNAME' => $representativeName,
						'COMMERCIALCODE' => $representativeCode,
						'txtEmballage' => $txtEmballage,
						'finishingNotes' => $finishingNotes,
						'totaltaxcsp' => $total_tax,
						'CURRENCY_ID' => $currency_id,
						'project_manager_id' => $project_manager_id,
					);
					$cmd = $admin_tools->manageJob($data_job);
					$jobNumber = '';
					if ($cmd) {
						$jobNumber = $cmd->getJobnumber();
						$idComponent = $admin_tools->getJobComponentByJobAndName($cmd->getIdjob(), $productName);
						$data = array(
							'idComponent' => $idComponent,
							'NumElem' => 1,
							'nameComponent' => $productName,
							'print' => '',
							'format' => $format,
							'job_idJob' => $cmd,
							'finishing' => $finishingNotes,
						);
						$jc = $admin_tools->addComponent($data);
					}

					/*
					 * Cas numéro 2
					 */
					$pv = $pa;
					$ca = 0;
					$pao = 0;

					$arr = $admin_tools->getIdCustomerAndIdContactByCode($codeClient);
					$idclient = $arr['idCustomer'];
					$idcontact = $arr['idContact'];
					//fournisseur de masque
					$frs2 = $admin_tools->getSupplierByCode('00034');
					$idjob2 = $admin_tools->getJobByNumCspAndVersion($job->number, 2);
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
					$cmd2 = $admin_tools->manageJob($data_job);
					if ($cmd2) {
						$idComponent = $admin_tools->getJobComponentByJobAndName($cmd2->getIdjob(), $productName);
						$data = array(
							'idComponent' => $idComponent,
							'NumElem' => 1,
							'nameComponent' => $productName,
							'print' => '',
							'format' => $format,
							'job_idJob' => $cmd2,
							'finishing' => $finishingNotes,
						);
						$jc2 = $admin_tools->addComponent($data);
					}
					break;


				}
			}



			// Last request data.
			/*
							  $lastRequest = $woocommerce->http->getRequest();
							  echo '<pre><code>' . print_r( $lastRequest->getUrl(), true ) . '</code><pre>'; // Requested URL (string).
							  echo '<pre><code>' . print_r( $lastRequest->getMethod(), true ) . '</code><pre>'; // Request method (string).
							  echo '<pre><code>' . print_r( $lastRequest->getParameters(), true ) . '</code><pre>'; // Request parameters (array).
							  echo '<pre><code>' . print_r( $lastRequest->getHeaders(), true ) . '</code><pre>'; // Request headers (array).
							  echo '<pre><code>' . print_r( $lastRequest->getBody(), true ) . '</code><pre>'; // Request body (JSON).
						  
							  // Last response data.
							  $lastResponse = $woocommerce->http->getResponse();
							  echo '<pre><code>' . print_r( $lastResponse->getCode(), true ) . '</code><pre>'; // Response code (int).
							  echo '<pre><code>' . print_r( $lastResponse->getHeaders(), true ) . '</code><pre>'; // Response headers (array).
							  echo '<pre><code>' . print_r( $lastResponse->getBody(), true ) . '</code><pre>'; // Response body (JSON).
							  */
		} catch (\Lib\WooCommerce\HttpClient\HttpClientException $e) {
			echo '<pre><code>' . print_r($e->getMessage(), true) . '</code><pre>'; // Error message.
			echo '<pre><code>' . print_r($e->getRequest(), true) . '</code><pre>'; // Last request data.
			echo '<pre><code>' . print_r($e->getResponse(), true) . '</code><pre>'; // Last response data.
		}
		exit();
	}
	public function associateJobsInvoicesFromXlsAction()
	{
		$config = $this->getServiceLocator()->get('config');
		$root_dir = $config['tools_config']['ROOT_DIR'];
		$path_xlsx = $root_dir . '/public/list_commandes_factures.xlsx';

		$admin_tools = $this->AdminTools();
		$headerRow = 1;
		$globalArray = $admin_tools->getXlsData($path_xlsx, $headerRow);
		foreach ($globalArray as $data) {
			//var_dump($data);
			$jobnumber = $data['n° de Commande'];
			$numFacture = $data['n° de facture'];
			$isDevconnect = ($data['PAYS'] == 'MAROC') ? 1 : 0;

			if ($jobnumber && $numFacture) {
				$qbp = $this->getEntityManager()->createQueryBuilder();
				$qbp->select('f.id', 'f.isdevconnect', 'f.montantht')->from('Admin\Entity\HdFacture', 'f')
					->where('f.numfacture = :numfacture')->setParameter('numfacture', $numFacture)
					->andWhere('f.isdevconnect = :isdevconnect')->setParameter('isdevconnect', $isDevconnect);
				$inv = $qbp->getQuery()->getResult();
				//var_dump($inv[0]['id']);
				$idFacture = $inv[0]['id'];
				$montantht = $inv[0]['montantht'];

				if ($idFacture > 0) {
					$jobStatus = $this->getEntityManager()->find('Admin\Entity\Jobstatus', 3);//terminé
					$idJob = 0;
					$qbp = $this->getEntityManager()->createQueryBuilder();
					$qbp->select('f')->from('Admin\Entity\Job', 'f')
						->where('f.jobnumber LIKE :jobnumber')->setParameter('jobnumber', $jobnumber)
						->andWhere('f.isassociedwithfacturefromxls = 0');
					$rsjob = $qbp->getQuery()->getResult();
					if (count($rsjob) > 0) {
						$facture = $this->getEntityManager()->find('Admin\Entity\HdFacture', $idFacture);
						foreach ($rsjob as $job) {
							$idJob = $job->getIdjob();
							$versionCsp = $job->getVersioncsp();
							$priceCommission = $job->getPricecommission();
							$priceV = $job->getPrice();
							$color = 'green';
							if ($priceV != $montantht) {
								$color = 'blue';
							}
							if ($versionCsp != 2) {
								echo '<p style="color:' . $color . ';">' . $jobnumber . ' (' . $idJob . ') - version : ' . $versionCsp . ' - num facture : ' . $numFacture . ' -- id facture : ' . $idFacture . ' - Montant facture HT : ' . $montantht . ' ; ' . $priceV . '-isDevConnect : ' . $isDevconnect . '</p><br>';
								$job->setIdfacture($facture);
							}

							if ($color == 'green') {
								$job->setJobstatusid($jobStatus);
								$job->setIsassociedwithfacturefromxls(1);
								$this->getEntityManager()->persist($job);
								$this->getEntityManager()->flush();
								//Update invoice customer
								if ($job->getCustomerid() && $facture->getIdCustomer() == NULL) {
									$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $job->getCustomerid());
									$facture->setIdCustomer($customer);
									$this->getEntityManager()->persist($facture);
									$this->getEntityManager()->flush();
								} else {
									echo '<p style="color:yellow;"> Facture avec id client : ' . $numFacture . ' (' . $idFacture . ') ----- Commande : ' . $jobnumber . '<br>';
								}

							}

						}
					} else {
						echo '<p style="color:red;"> ***** Facture : ' . $numFacture . ' (' . $idFacture . ') ----- Commande : ' . $jobnumber . '<br>';
					}
				} else {
					echo '<p style="color:red;"> Facture : ' . $numFacture . ' ----- Commande : ' . $jobnumber . '<br>';
				}

			}
		}
		exit();
	}
}


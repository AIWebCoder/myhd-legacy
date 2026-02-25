<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\ViewModel;
use mikehaertl\wkhtmlto\Pdf;
use Admin\Entity\HdElementsQuote;
use Admin\Entity\HdQuote;
use Admin\Tools\TCPDFtools;
use TCPDF;

class PrintController extends AbstractActionController
{
	protected $em = null;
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
		return new ViewModel();
	}
	public function tcpdfDevisAction()
	{
		$idDevis = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$typeAction = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/*
		 * $typeAction=0 ===> affichage PDF
		 * $typeAction=1 ===> Sauvegarde + Telechargement PDF 
		 * $typeAction=2 ===> Sauvegarde PDF
		 */

		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();

		if ($idDevis > 0) {
			$admin_tools->generatePdfDevis($idDevis, $typeAction);
		}
		exit();
	}

	public function tcpdfDevisWtpAction()
	{
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$typeAction = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/*
		 * $typeAction=0 ===> affichage PDF
		 * $typeAction=1 ===> Sauvegarde + Telechargement PDF
		 * $typeAction=2 ===> Sauvegarde PDF
		 */

		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();

		if ($idJob > 0) {
			$admin_tools->generatePdfDevisWtp($idJob, $typeAction);
		}
		exit();
	}
	public function executeGeneratePdfDevisAction()
	{
		$logFile = 'public/log/controller_print_pdfDevis.log';
		ini_set('error_log', $logFile);
		$idDevis = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$success = true;
		$config = $this->getServiceLocator()->get('config');

		$path_pdf_print = $config['module_config']['path_pdf_print'];

		$pdf_name = "LettreDevis_" . $idDevis . ".pdf";
		$image_name = "LettreDevis_" . $idDevis . ".png";

		$url = "http://" . $_SERVER['HTTP_HOST'] . "/show_pdf_devis/" . $idDevis;

		$outFile = $path_pdf_print . "/DEVIS/" . $pdf_name;

		// error_log ( 'URL : ' . $url );
		// error_log ( 'OUTPUT : ' . $outFile );

		if (!file_exists($path_pdf_print . "/DEVIS")) {
			if (!mkdir($path_pdf_print . "/DEVIS", 0777, true)) {
				error_log('Echec lors de la création des répertoires qui contient les fichiers...');
				var_dump('erreur de creation du repertoire');
			}
		}

		$path_pdf_print = $path_pdf_print . "/DEVIS";

		$path_depot_pdf_devis = $config['module_config']['path_depot_pdf_devis'];
		$url_to_header = "http://" . $_SERVER['HTTP_HOST'] . "/header_pdf_devis";
		$url_to_footer = "http://" . $_SERVER['HTTP_HOST'] . "/footer_pdf_devis/" . $idDevis;
		$binary = $config['module_config']['path_wkhtmltopdf'];

		$user = $config['module_config']['server_user'];
		$password = $config['module_config']['server_password'];

		// $runas='Runas /savecred /user:hidaoui\pc /password:1234 "'.$cmd.'"';//

		// wkhtmltopdf --header-html "C:/Users/root/Desktop/wkhtmltopdf_test/header.html" --footer-html "C:/Users/root/Desktop/wkhtmltopdf_test/footer.html" http://my.havetdigital.fr/show_pdf_devis/7 C:/Users/root/Desktop/wkhtmltopdf_test/devis_7.pdf
		// $cmd = "start " . $binary . " --header-html ".$url_to_header." --footer-html ".$url_to_footer." ". $url . " " . $path_depot_pdf_devis . "/" . $pdf_name;
		// $cmd = $binary . " --header-html ".$url_to_header." --footer-html ".$url_to_footer." ". $url . " " . $path_depot_pdf_devis . "/" . $pdf_name;
		// $runas='Runas /savecred /user:'.$user.' /password:'.$password.' "'.$cmd;
		// $cmd = "start " . WKHTMLTOIMAGE_CMD . " " . $page_html_to_convert . " " . $path_pdf_print . "/" . $image_name;
		// error_log($cmd);
		// exec ( $cmd, $lol, $retStatus );
		// echo $retStatus;
		// $cmd = "start " . $binary . " --header-html ".$url_to_header." --footer-html ".$url_to_footer." ". $url . " " . $path_depot_pdf_devis . "/" . $pdf_name;
		// var_dump($runas);
		// system ( $cmd,$retour);
		// error_log ( '---- retour------------------- ' );
		// var_dump($retour);
		// $ftpBAT = $config ['module_config'] ['path_wkhtmltopdf_bat'];
		// $cmd = " --header-html ".$url_to_header." --footer-html ".$url_to_footer." ". $url . " " . $path_depot_pdf_devis . "/" . $pdf_name;
		// $pdfOut=$path_depot_pdf_devis . "/" . $pdf_name;
		// $string_exec = '"' . $ftpBAT . '"' ." $binary ". " $url_to_header ". " $url_to_footer ". " $url "."$pdfOut";
		// try {
		// system("cmd /c ".$string_exec);
		// } catch (Exception $e) {
		// var_dump($e);
		// }

		// $test=shell_exec("runas /user:Administrator C:\windows\system32\cmd.exe /c START $string_exec");
		// exec ( $string_exec );
		// var_dump($test);
		// return true;
		// die();

		// VERSION LOCAL 0.13.0-alpha-7b36694
		// $binary = 'C:\wkhtmltopdf\bin\wkhtmltopdf.exe';
		// $binary = $config ['module_config'] ['path_wkhtmltopdf'];
		// $pdf = new Pdf ( $url);

		// Create a new Pdf object with some global PDF options
		// $pdf = new Pdf ();
		$pdf = new Pdf(array(
			'commandOptions' => [
				'useExec' => true
			],
			'header-html' => $url_to_header,
			'footer-html' => $url_to_footer
		));
		$pdf->addPage($url);
		$pdf->binary = $binary;

		if (!$pdf->saveAs($outFile)) {
			throw new \Exception('Could not create PDF: ' . $pdf->getError());
			$success = false;
		} else {
			header('Content-Description: File Transfer');
			header('Content-Type: application/pdf');
			header('Content-Disposition: attachement; filename=' . $pdf_name);
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate');
			header('Pragma: public');
			header('Content-Length: ' . filesize($outFile));

			ob_clean();
			flush();
			readfile($outFile);
		}

		$response = array(
			'success' => $success
		);
		echo json_encode($response);
		exit();
	}
	public function headerAction()
	{
		$viewModel = new ViewModel();
		$viewModel->setTerminal(true);
		return $viewModel;
	}
	public function footerAction()
	{
		$admin_tools = $this->AdminTools();
		$idDevis = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$supplier = null;
		$infosFournisseur = array();
		if ($idDevis > 0) {
			$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($d->getIdfksupplier() != null) {
				$supplier = $d->getIdfksupplier();
				$infosFournisseur = $admin_tools->getInfosSupplierProfil($supplier->getId());
			}
		}
		$viewModel = new ViewModel(array(
			'supplier' => $supplier,
			'infosFournisseur' => $infosFournisseur
		));
		$viewModel->setTerminal(true);
		return $viewModel;
	}
	public function pdfdevisAction()
	{
		$idDevis = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();

		$d = null;
		$p = null;
		$elements = array();
		$TAB_PAPERS = array();
		$supplier = null;

		if ($idDevis > 0) {
			$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
			if ($d->getIdfkfamilyproduct() > 0) {
				$p = $this->getEntityManager()->find('Admin\Entity\Productfamily', $d->getIdfkfamilyproduct());
			}
			$labelConditionsPaiement = '';
			if ($d->getConditionpaiment()) {
				$labelConditionsPaiement = $admin_tools->getConditionPaiementByCode($d->getConditionpaiment());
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
						$TAB_PAPERS[$e->getId()] = $admin_tools->getPaperById($e->getTxtsupport(), $e->getTxtgrammage());
					}
				}
			}

			// Infos client
			$nameCustomer = '';
			if ($d->getIdfkclient()) {
				$nameCustomer = $admin_tools->getNameCustomer($d->getIdfkclient());
			}
			// Infos contact
			$contact = '';
			if ($d->getIdfkcontact()) {
				$contact = $admin_tools->getContact($d->getIdfkcontact());
			}
			// PREPRESS
			$optionPaoPrepress = array(
				'FPF' => 'Fichier PDF fourni',
				'FC' => 'Fichier PDF à composé',
				'FR' => 'Réimpression sans changement'
			);
			if ($d->getIdfksupplier() != null) {
				$supplier = $d->getIdfksupplier();
			}
		}

		$viewModel = new ViewModel(array(
			'd' => $d,
			'labelConditionsPaiement' => $labelConditionsPaiement,
			'p' => $p,
			'elements' => $elements,
			'TAB_PAPERS' => $TAB_PAPERS,
			'nameCustomer' => $nameCustomer,
			'contact' => $contact,
			'dNow' => $dNow,
			'optionPaoPrepress' => $optionPaoPrepress,
			'supplier' => $supplier
		));
		$viewModel->setTerminal(true);
		return $viewModel;
	}
	public function pdfordrefabAction()
	{
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		// var_dump($idJob);
		// exit();
		$admin_tools = $this->AdminTools();
		$dNow = new \DateTime();
		$config = $this->getServiceLocator()->get('config');
		$domaine = $config['module_config']['domaine'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR'];
		$cacheId = time();
		$devis = null;
		$job = null;
		$logo = null;
		$contact = null;
		$client = null;
		$privieuw_large = null;
		$fournisseur = null;

		// devis
		$typeproduit = null;
		$Codefamily = null;
		$Product_type = null;
		$elements = array();
		$delai_apr_bat = null;
		$defaultDateExperation = null;
		// PREPRESS
		$optionPaoPrepress = array(
			'FPF' => 'Fichier PDF fourni',
			'FC' => 'Fichier PDF à composé',
			'FR' => 'Réimpression sans changement'
		);
		if ($idJob > 0) {
			$job = $this->getEntityManager()->find('Admin\Entity\Job', $idJob);

			if (isset($job)) {
				// si fournisseur existe
				if ($job->getIdfksupplier() != null) {
					// get $fournisseur
					$fournisseur = $job->getIdfksupplier();
					// get contact
					if ($job->getContactsid() != null && $job->getContactsid() > 0) {
						$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $job->getContactsid());
					}
					// get client
					if ($job->getCustomerid() != null && $job->getCustomerid() > 0) {
						$client = $this->getEntityManager()->find('Admin\Entity\customer', $job->getCustomerid());
					}
					// get log
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('f')->from('Admin\Entity\HdFilesSupplier', 'f')->where('f.idfksupplier = :idfksupplier')->andwhere('f.typefile = :typefile')->setParameter('idfksupplier', $job->getIdfksupplier()->getId())->setParameter('typefile', "LOGO")->orderBy('f.id', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();
					$query = $qb->getQuery();
					$fichiers = $query->getResult();
					if (count($fichiers) > 0) {
						$logotmp = base64_decode($fichiers[0]->getPath());
						$logofile = $ROOT_DIR . 'public/' . $logotmp;
						// var_dump($logofile);
						if (file_exists($logofile)) {
							$logo = $domaine . '/' . $logotmp;
						}
					}

					// get privieuw
					$qb = $this->getEntityManager()->createQueryBuilder();
					$qb->select('jb')->from('Admin\Entity\Jobbat', 'jb')->where('jb.idjob = :id')->setParameter('id', $idJob)->orderBy('jb.versionbat', 'DESC')->setMaxResults(1)->getQuery()->getOneOrNullResult();

					$medias = $qb->getQuery()->getResult();

					if (count($medias) > 0) {

						$media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
						// $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;
						if ($media != null) {
							if (file_exists($ROOT_DIR . 'public/' . $media->getPathname() . "/" . $job->getJobnumber() . '-01-large.jpg'))
								$privieuw_large = $domaine . '/' . $media->getPathname() . "/" . $job->getJobnumber() . "-01-large.jpg";
							// $privieuw_large=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-medium.jpg";
						}
					}

					// devi
					if ($job->getIfkquote() != null) {
						$devis = $job->getIfkquote();

						$delai_apr_bat = ($job->getIfkquote()->getDelai() != null) ? ($job->getIfkquote()->getDelai()) : null;

						// var_dump($job->getBatdate());
						if ($job->getBatdate() != null) {
							$defaultDateExperation = $job->getBatdate();
							if ($delai_apr_bat != null) {
								$interval = new \DateInterval('P' . $delai_apr_bat . 'D');
								$defaultDateExperation->add($interval);
							}
						}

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
					}
					// end devis
				}
			}
		}

		$viewModel = new ViewModel(array(
			'job' => $job,
			'logo' => $logo,
			'contact' => $contact,
			'fournisseur' => $fournisseur,
			'client' => $client,
			'privieuw_large' => $privieuw_large,
			'dNow' => $dNow,
			'typeproduit' => $typeproduit,
			'codefamily' => $Codefamily,
			'product_type' => $Product_type,
			'elements' => $elements,
			'optionPaoPrepress' => $optionPaoPrepress,
			'd' => $devis,
			'delai_apr_bat' => $defaultDateExperation
		));
		$viewModel->setTerminal(true);
		return $viewModel;
	}
	public function executeGeneratePdfordrefabAction()
	{
		$logFile = 'public/log/controller_print_pdforder_fab.log';
		ini_set('error_log', $logFile);
		$idJob = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		$success = true;
		$config = $this->getServiceLocator()->get('config');

		$path_pdf_print = $config['module_config']['path_pdf_print'];

		$pdf_name = "OrderFab_" . $idJob . ".pdf";
		$image_name = "OrderFab_" . $idJob . ".png";

		$url = "http://" . $_SERVER['HTTP_HOST'] . "/show_pdf_ordre_fab/" . $idJob;

		$outFile = $path_pdf_print . "/ORDRE_FAB/" . $pdf_name;

		// error_log ( 'URL : ' . $url );
		// error_log ( 'OUTPUT : ' . $outFile );

		if (!file_exists($path_pdf_print . "/ORDRE_FAB")) {
			if (!mkdir($path_pdf_print . "/ORDRE_FAB", 0777, true)) {
				error_log('Echec lors de la création des répertoires qui contient les fichiers ordre de fab...');
				var_dump('erreur de creation du repertoire');
			}
		}

		$path_pdf_print = $path_pdf_print . "/ORDRE_FAB";

		// $path_depot_pdf_devis = $config ['module_config'] ['path_depot_pdf_devis'];
		// $url_to_header = "http://" . $_SERVER ['HTTP_HOST'] . "/header_pdf_orderfab" . $idJob;
		// $url_to_footer = "http://" . $_SERVER ['HTTP_HOST'] . "/footer_pdf_orderfab/" . $idJob;
		$binary = $config['module_config']['path_wkhtmltopdf'];

		// $pdf = new Pdf ( array (
		// 'commandOptions' => [
		// 'useExec' => true
		// ],
		// // 'header-html' => $url_to_header,
		// // 'footer-html' => $url_to_footer
		// ) );
		// $pdf->addPage ( $url );
		// $pdf->binary = $binary;

		$pdf = new Pdf($url);
		$pdf->binary = $binary;

		if (!$pdf->saveAs($outFile)) {
			throw new \Exception('Could not create PDF: ' . $pdf->getError());
			$success = false;
		} else {
			header('Content-Description: File Transfer');
			header('Content-Type: application/pdf');
			header('Content-Disposition: attachement; filename=' . $pdf_name);
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate');
			header('Pragma: public');
			header('Content-Length: ' . filesize($outFile));

			ob_clean();
			flush();
			readfile($outFile);
		}

		$response = array(
			'success' => $success
		);
		echo json_encode($response);
		exit();
	}
}

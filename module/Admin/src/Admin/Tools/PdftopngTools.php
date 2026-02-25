<?php

namespace Admin\Tools;

use Zend\Mvc\Controller\Plugin\AbstractPlugin;

class PdftopngTools extends AbstractPlugin
{

	var $_sousDossierPdf = "produits";

	public function __construct($sousDossierPdf = "produits")
	{
		$this->_sousDossierPdf = $sousDossierPdf;
	}

	private function createPdfToPngContent($pathInput, $jobnumber = 0, $nbr = null)
	{
		$ret = NULL;
		$dpi = 150;

		$paramInput = escapeshellarg($pathInput);

		$config = $this->getController()->getServiceLocator()->get('config');

		$OS_SERVER = $config['tools_config']['OS_SERVER'];
		$PDFTOPPM_CMD = $config['tools_config']['PDFTOPPM_CMD'];
		$PNMTOPNG_CMD = $config['tools_config']['PNMTOPNG_CMD'];
		$PDFINFO_CMD = $config['tools_config']['PDFINFO_CMD'];
		$ROOT_DIR = $config['tools_config']['ROOT_DIR']; //__ROOT_DIR
		$FILES_DIR = $config['tools_config']['FILES_DIR']; //__FILES_DIR

		// 		if ($OS_SERVER == 'WIN') {
		// 			$paramInput = str_replace ( '/', '//', $paramInput );
		// 		}
		$pathRoot = $ROOT_DIR . 'cache/temp/tmp_pdf_preview-' . $jobnumber . '-' . uniqid();

		error_log($pathRoot);
		error_log($paramInput);


		if ($OS_SERVER == 'WIN') {
			if ($nbr == null) {
				$cmd = "start /b " . $PDFTOPPM_CMD . " -l 1 -r $dpi $paramInput $pathRoot";
			} else {
				$cmd = "start /b " . $PDFTOPPM_CMD . " -r $dpi $paramInput $pathRoot";
			}
		} elseif ($OS_SERVER == 'UNIX') {
			$cmd = $PDFTOPPM_CMD . " -r $dpi $paramInput $pathRoot >& /dev/null";
		}
		error_log("CMD createPdfToPngContent = " . $cmd);
		exec($cmd, $lol, $retStatus);
		error_log("retStatus = " . $retStatus);

		if ($retStatus == 0) {
			$ret = array();
			$err = false;
			foreach (glob($ROOT_DIR . 'cache/temp/tmp_pdf_preview-' . $jobnumber . '-*') as $curPath ) {
				if (!$err) {
					$paramInputPng = escapeshellarg($curPath);
					if ($OS_SERVER == 'WIN') {
						$paramInputPng = str_replace('/', '\\', $paramInputPng);
						$paramInputPng = substr_replace($paramInputPng, '\\\\', 3, 1);
						$cmdPng = "start /b " . substr_replace($PNMTOPNG_CMD, '\\\\', 2, 1) . " $paramInputPng";
						$descriptorspec = array(
							0 => array(
								"pipe",
								"r"
							), // // stdin est un pipe où le processus va lire
							1 => array(
								"pipe",
								"w"
							), // stdout est un pipe où le processus va écrire
							2 => array(
								"pipe",
								"r"
							)
						) // stderr est un fichier
							// 2 => array("file", "error-output.txt", "a") // stderr est un fichier
						;

						error_log("curPath = " . $cmdPng);
						$process = proc_open($cmdPng, $descriptorspec, $pipes);
						if (is_resource($process)) {
							$ret[] = stream_get_contents($pipes[1]);
							proc_close($process);
						} else {
							$err = true;
							$ret = NULL;
							break;
						}
					} elseif ($OS_SERVER == 'UNIX') {
						$cmdPng = $PNMTOPNG_CMD . " $paramInputPng 2> /dev/null";
						$f = popen($cmdPng, 'r');
						if ($f) {
							$ret[] = stream_get_contents($f);
							pclose($f);
						} else {
							$err = true;
							$ret = NULL;
							break;
						}
					}
				}
				unlink($curPath);
			}
		}
		return $ret;
	}
	private function createPreviewGetGdFromPngContent($pngContent)
	{
		return imagecreatefromstring($pngContent);
	}
	protected function pathPdfPagePreview($pathInput, $jobNumber, $version = "large", $page = "")
	{
		$page = str_pad($page, 2, '0', STR_PAD_LEFT);
		return sprintf('%s/%s-%s-%s.jpg', $pathInput, $jobNumber, $page, $version);
	}
	protected function pathPdfPagePreviewUpload($nomFichier, $version = "large", $page = "", $folderName = '')
	{
		global $_SESSION;
		$config = $this->getController()->getServiceLocator()->get('config');
		$FILES_DIR = $config['tools_config']['FILES_DIR']; //__FILES_DIR

		$page = str_pad($page, 2, '0', STR_PAD_LEFT);
		return sprintf('%s/%s-%s-%s.jpg', $FILES_DIR . 'tmp/' . $folderName . '/previews', $nomFichier, $page, $version);
	}
	private function createPdfTraitePage($gdIn, $pathInput, $fileName, $jobNumber, $page)
	{
		error_log("gdIn = " . $gdIn);
		error_log("fileName = " . $fileName);
		error_log("jobNumber = " . $jobNumber);

		$ret = false;
		/*
		 * La grande
		 */
		$curPath = $this->pathPdfPagePreview($pathInput, $jobNumber, "large", $page);
		error_log("curPath   ici = " . $curPath);
		error_log("curPath grande = " . $curPath);
		$gdTh = $this->createGdThumb($gdIn, 800, 450);
		if (imagejpeg($gdTh, $curPath, 92) && chmod($curPath, 0755)) {
			/*
			 * La grande
			 */
			$curPath = $this->pathPdfPagePreview($pathInput, $jobNumber, $version = "large", $page);
			error_log("curPath grande = " . $curPath);

			$gdTh = $this->createGdThumb($gdIn, 800, 450);
			if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
				/*
				 * La moyenne
				 */
				$curPath = $this->pathPdfPagePreview($pathInput, $jobNumber, $version = "medium", $page);
				error_log("curPath moyenne = " . $curPath);

				$gdTh = $this->createGdThumb($gdIn, 480, 270);
				if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
					/*
					 * Le thumb
					 */
					$curPath = $this->pathPdfPagePreview($pathInput, $jobNumber, $version = "small", $page);
					error_log("curPath thumb = " . $curPath);

					$gdTh = $this->createGdThumb($gdIn, 80, 450);
					if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
						$ret = true;
					}
				}
			}
		}
		error_log("ret = " . $ret);
		return $ret;
	}
	private function createPdfTraitePageUpload($gdIn, $nomFichier, $page, $folderName = '')
	{
		$ret = false;
		/*
		 * La grande
		 */
		$curPath = $this->pathPdfPagePreviewUpload($nomFichier, "large", $page, $folderName);
		error_log("curPath grande = " . $curPath);
		$gdTh = $this->createGdThumb($gdIn, 800, 450);
		if (imagejpeg($gdTh, $curPath, 92) && chmod($curPath, 0755)) {
			/*
			 * La grande
			 */
			$curPath = $this->pathPdfPagePreviewUpload($nomFichier, $version = "large", $page, $folderName);
			error_log("curPath grande = " . $curPath);

			$gdTh = $this->createGdThumb($gdIn, 800, 450);
			if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
				/*
				 * La moyenne
				 */
				$curPath = $this->pathPdfPagePreviewUpload($nomFichier, $version = "medium", $page, $folderName);
				error_log("curPath moyenne = " . $curPath);

				$gdTh = $this->createGdThumb($gdIn, 480, 270);
				if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
					/*
					 * Le thumb
					 */
					$curPath = $this->pathPdfPagePreviewUpload($nomFichier, $version = "small", $page, $folderName);
					error_log("curPath thumb = " . $curPath);

					$gdTh = $this->createGdThumb($gdIn, 80, 450);
					if (imagejpeg($gdTh, $curPath, 90) && chmod($curPath, 0755)) {
						$ret = true;
					}
				}
			}
		}
		return $ret;
	}
	private function createPdfDirIfNeeded($frevObj, $idBoutique, $idBat)
	{
		$ret = true;

		$pathDir = $frevObj->getPathBatsBoutiqueDir($idBoutique) . $this->relPathBatDir($idBat);

		clearstatcache();
		if (!file_exists($pathDir)) {
			$ret = false;
			if ($frevObj->checkBatsBoutiqueDir($idBoutique)) {
				if (mkdir($pathDir)) {
					$ret = chmod($pathDir, 0777);
				}
			}
		}
		return $ret;
	}
	private function createGdThumb($imInput, $maxW, $maxH)
	{
		$w = imagesx($imInput);
		$h = imagesy($imInput);
		$ratio = $w / $h;

		$newW = $w;
		$newH = $h;
		if ($newW > $maxW || $newH > $maxH) {
			if ($maxW / $maxH > $ratio) {
				$newH = $maxH;
				$newW = $newH * $ratio;
			} else {
				$newW = $maxW;
				$newH = $newW / $ratio;
			}
		}

		$imTh = imagecreatetruecolor($newW, $newH);
		imagecopyresampled($imTh, $imInput, 0, 0, 0, 0, $newW, $newH, $w, $h);

		return $imTh;
	}
	public function getPdfSourcePath($idBoutique, $idEnseigne)
	{
		$config = $this->getController()->getServiceLocator()->get('config');
		$FILES_DIR = $config['tools_config']['FILES_DIR']; //__FILES_DIR
		$dir = $FILES_DIR . ("bout" . str_pad($idBoutique, 7, '0', STR_PAD_LEFT)) . "/" . ("enseignes" . str_pad($idEnseigne, 7, '0', STR_PAD_LEFT)) . "";
		$dir .= "/" . $this->_sousDossierPdf;
		return $dir;
	}
	public function getPdfSourceFilePath($idBoutique, $idEnseigne, $idFichier)
	{
		$dir = $this->getPdfSourcePath($idBoutique, $idEnseigne);
		$dir .= "/" . $idFichier;
		$dir .= ".pdf";
		return $dir;
	}

	public function createPdfPreview($newNamePdf, $pathInput, $jobNumber, $nbr = null)
	{

		$ret = false;

		$tabPagesPng = $this->createPdfToPngContent($pathInput . '/' . $newNamePdf, $jobNumber, $nbr);
		//$nbPages = count ( $tabPagesPng );
		if ($nbr = null) {
			$nbPages = 1;
		} else {
			$nbPages = count($tabPagesPng);
		}
		if ($tabPagesPng) {
			$ret = false;

			$ok = true;
			for ($k = 0; $ok && $k < $nbPages; $k++) {
				$ok = false;
				$gdPage = $this->createPreviewGetGdFromPngContent($tabPagesPng[$k]);

				if ($gdPage) {
					// if ($this->createPdfTraitePage($gdPage, $frevObj, $idBoutique, $k + 1)) {
					if ($this->createPdfTraitePage($gdPage, $pathInput, $newNamePdf, $jobNumber, $k + 1)) {
						$ok = true;
					}
				}
			}
			if ($ok) {
				$ret = true;
			}
		}
		return $ret;
	}
	public function createPdfPreviewUpload($pathInput, $nomFichier, $folderName = '')
	{
		$ret = false;

		$tabPagesPng = $this->createPdfToPngContent($pathInput);
		$nbPages = count($tabPagesPng);

		if ($tabPagesPng) {
			$ret = false;

			$ok = true;
			for ($k = 0; $ok && $k < $nbPages; $k++) {
				$ok = false;
				$gdPage = $this->createPreviewGetGdFromPngContent($tabPagesPng[$k]);

				if ($gdPage) {
					// if ($this->createPdfTraitePage($gdPage, $frevObj, $idBoutique, $k + 1)) {
					if ($this->createPdfTraitePageUpload($gdPage, $nomFichier, $k + 1, $folderName)) {
						$ok = true;
					}
				}
			}
			if ($ok) {
				$ret = true;
			}
		}
		return $ret;
	}
}

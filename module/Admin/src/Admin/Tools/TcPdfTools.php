<?php

namespace Admin\Tools;
use TCPDF;

define ('FONT_PDF', 'markpro');
define ('PATH_LOGO_HD', "http://" . $_SERVER ['HTTP_HOST'] ."/img/header-pdf-devis-1.jpg");
define ('PATH_INFOS_HD', "http://" . $_SERVER ['HTTP_HOST'] ."/img/header-pdf-devis-3.jpg");
define ('PATH_LOGO_DC', "http://" . $_SERVER ['HTTP_HOST'] ."/img/header-devconnect.jpg");
define ('PATH_INFOS_DC', "http://" . $_SERVER ['HTTP_HOST'] ."/img/header-footer.jpg");

class TcPdfTools extends TCPDF {
	protected $supplier;
	protected $infosFournisseur;
	protected $isFooterInvoice=0;
	protected $isDevConnect=0;
	protected $commercialName='';
	protected $companyName='';
	protected $companyTel='';
	protected $txtSignature='';
	protected $last_page_flag = false;
	protected $signaturedevis=null;
	protected $projectManager=null;
	protected $delaiPayment=null;
	//delai de payment
	public function setDelaiPayement($delaiPayment){
	    $this->delaiPayment = $delaiPayment;
	}
	public function setEntitymanager($em){
	    $this->projectManager = $em;
	}
	public function setInfosSupplier($supplier,$infosFournisseur){
		$this->supplier = $supplier;
		$this->infosFournisseur = $infosFournisseur;
	}
	public function setSignaturedevis($v){
	    $this->signaturedevis = $v;
	}
	public function setIsFooterInvoice($v){
		$this->isFooterInvoice = $v;
	}
	public function setIsDevConnect($v){
		$this->isDevConnect = $v;
	}
	public function setTxtSignature($txtSignature){
		$this->txtSignature = $txtSignature;
	}
	public function setCommercialInfos($comName,$companyName,$companyTel){
		$this->commercialName = $comName;
		$this->companyName = $companyName;
		$this->companyTel = $companyTel;
	}
	
    //Page header
    public function Header() {
		$pdf_img_header=$pdf_img_infos_header='';
		if($this->projectManager!=null){
			$pdf_img_header=$this->projectManager->getPdfHeader();
			$pdf_img_infos_header=$this->projectManager->getPdfInfosHeader();
		}
        // Logo
    	if($this->isDevConnect == 1){
    		$image_file = PATH_LOGO_DC;
    		$this->Image($image_file, 3, 5, 205, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    		$image_file_1 = PATH_INFOS_DC;
    		$this->Image($image_file_1, 0, 35, 210, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    	}else{
	        $image_file = ($pdf_img_header)?$pdf_img_header:PATH_LOGO_HD;
	        $this->Image($image_file, 3, 5, 205, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
	        $image_file_1 = ($pdf_img_infos_header)?$pdf_img_infos_header:PATH_INFOS_HD;
	        $this->Image($image_file_1, 0, 35, 210, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    	}
    }
    
    public function Close() {
    	$this->last_page_flag = true;
    	parent::Close();
    }

    // Page footer
    public function Footer() {
    	$supplier=$this->supplier;
    	$infosFournisseur=$this->infosFournisseur;
    	$isFooterInvoice = $this->isFooterInvoice;
    	$commercialName=$this->commercialName;
    	$companyName=$this->companyName;
    	$companyTel=$this->companyTel;
    	$signaturedevis=$this->signaturedevis;
    	// Position at 15 mm from bottom
    	//$this->SetY(-15);
    	if($isFooterInvoice == 0){
    		if ($this->last_page_flag) {
    			// ... footer for the last page ...
    		$Position=-48;
    		
    		if ($supplier!=null){
    			$Position=-70;
    		}
    		$this->SetY($Position);
    		
    		// Set font
    		$this->SetFont(FONT_PDF, '', 8);
    		
    		$txtCommercialName="Suivi par ".$companyName." - ".$commercialName.' - '.$companyTel;
    		$signature='';
    		if($signaturedevis!=null){
    		    $signature='<br><img width="140px" src="'."http://" . $_SERVER ['HTTP_HOST'] .'/'.$signaturedevis.'" />';
    		}
    		$txtBon="Bon pour accord pour commander et facturation";
    		$txtDateCachetSign="Date - Cachet - Signature";
    		 
    		$txtPriseEnCompte="Prise en compte de votre validation ,en cours d’affectaction dans notre réseau.";
    		$txtCd0='Dans l\'attente de vos ordres, nous vous prions de croire en l\'assurance de notre considération.';
    		$txtCd1='<p><strong>Conformément à la loi 2008-776 de modernisation de l\'économie le délai maximal de règlement applicable est précisé dans la description ci dessus et à défaut de '.$this->delaiPayment.' sans escompte.</strong> <br>Nous subissons des hausses de matière première toutes les semaines, nous ne pouvons donc que garantir nos prix dans un délai de 10 jours. (Avril 2022).</p>';
    		 
    		
    		
    		$txtSignature=$this->txtSignature;
    		
    		
    		
    		$trWithoutFrs=$trWithFrsCachet=$txtFrs=$trInfosFrs='';
    		if ($supplier!=null){
    			
    			
    			
    		    $trWithFrsCachet='<tr><td>'.$txtBon.'</td><td align="right">'.$txtDateCachetSign.$signature.'</td></tr>';
    			
    			//$this->MultiCell ( 45, 1, 'Devis accepté pour commande', 0, 'C', 1, 1, 148, 56, true, 0, false, true, 10, 'M', true );
    			 
    			$imgLogoFrs='';
    			// $imgLogoFrs1='';
    			if ($infosFournisseur['pathLogoFrs']){
    				$imgLogoFrs='<img width="80px" src="'."http://" . $_SERVER ['HTTP_HOST'] .'/'.base64_decode($infosFournisseur['pathLogoFrs']).'" />';
					// $imgLogoFrs1 = "http://" . $_SERVER ['HTTP_HOST'] .'/'.base64_decode($infosFournisseur['pathLogoFrs']);
    			}
				if (trim($supplier->getName()) == 'IMPRIME.COM') {
					$imgLogoFrs = '<img width="80px" src="http://' . $_SERVER['HTTP_HOST'] . '/uploads/documents/2018/F_39_logoediprim.png" />';
					// $imgLogoFrs1 = "https://" . $_SERVER['HTTP_HOST'] . "/uploads/documents/2018/F_39_logoediprim.png";
				}
    			//error_log($imgLogoFrs);
    			
    			$txtFrs='<p align="left">'.$supplier->getName().'<br>'.$supplier->getAdressone().' '.$supplier->getAdresstwo().' '.$supplier->getAdressthree().'<br>
					'.$supplier->getZipcode().' '.$supplier->getCity().'<br>
					RCS '.$supplier->getCity().' '.$supplier->getSiren().'</p>';
    			
    			$subtable_frs='<table border="0"><tr><td width="60px;">'.$imgLogoFrs.'</td><td align="right">'.$txtFrs.'</td></tr></table>';
    			 
    			$trInfosFrs='<tr><td>'.$subtable_frs.'</td><td align="right">'.$txtSignature.'</td></tr>';
    		}else {
    			$trWithoutFrs='<tr><td colspan="2">'.$txtPriseEnCompte.'</td></tr>';
    		}
    		
    		 
    		$trConditionsGv0='<tr><td colspan="2">'.$txtCd0.'</td></tr>';
    		$trConditionsGv='<tr><td style="border-top: 1px solid #1d1600;" colspan="2">'.$txtCd1.'</td></tr>';
    		
    		$trCommercialName='<tr><td colspan="2">'.$txtCommercialName.'</td></tr>';
    		 
    		$htmlCdv = '<table border="0" cellspacing="6" cellpadding="4">
        		'.$trCommercialName.$trConditionsGv0.$trWithFrsCachet.$trInfosFrs.$trWithoutFrs.$trConditionsGv.' </table>';
    		 
    		 
    		$this->writeHTML ( $htmlCdv, true, false, true, false, '' );
    	}
    		
    	}elseif($isFooterInvoice == 1){
    		
    		if($this->isDevConnect == '1'){
    			$this->SetY(-15);
    			$htmlCdv = '<table border="0" cellspacing="0" cellpadding="2">
        			<tr><td style="border-top: 1px solid #1d1600;" align="center">Conditions générales de ventes :</td></tr><tr><td align="center">IAWEB.DEV au capital social de 100 000 DH</td></tr><tr><td align="center"> ICE 001517071000049 - RC 44279 - IF 06524957 - CNSS 8561939</td></tr>
        		</table>';
    		}else{
    			$this->SetY(-13);
	    		$htmlCdv = '<table border="0" cellspacing="0" cellpadding="2">
	        			<tr><td style="border-top: 1px solid #1d1600;" align="center">Conditions générales de ventes :</td></tr><tr><td align="center">SAS HAVET DIGITAL au capital de 1000 €, R.C.S Lille Métropole 844 634 667 SIRET 84463466700019 TVA Intra FR76844634667</td></tr>
	        		</table>';
    		}
    		// if($this->isDevConnect == 1){
    		// 	$this->SetY(-15);
    		// 	$htmlCdv = '<table border="0" cellspacing="0" cellpadding="2">
        	// 		<tr><td style="border-top: 1px solid #1d1600;" align="center">Conditions générales de ventes :</td></tr><tr><td align="center">DEV CONNECT DIGITAL au capital social de 210 000 DH</td></tr><tr><td align="center"> ICE 001517071000049 - RC 44279 - IF 06524957 - CNSS 8561939</td></tr>
        	// 	</table>';
    		// }else{
    		// 	$this->SetY(-13);
	    	// 	$htmlCdv = '<table border="0" cellspacing="0" cellpadding="2">
	        // 			<tr><td style="border-top: 1px solid #1d1600;" align="center">Conditions générales de ventes :</td></tr><tr><td align="center">SAS HAVET DIGITAL au capital de 1000 €, R.C.S Lille Métropole 844 634 667 SIRET 84463466700019 TVA Intra FR76844634667</td></tr>
	        // 		</table>';
    		// }
    		// $pdf->SetFont($fontname, '', 8);
    		$this->writeHTML ( $htmlCdv, true, false, true, false, '' );
    		// $this->MultiCell ( 0, 0, $htmlCdv, 0, 'L', 0, 0, '', '', true, 0, true );
    	}
    	
        
        // Page number
        $this->SetFont(FONT_PDF, '', 8);
        $this->Cell(0, 2, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}
<?php

namespace Admin\Tools;
use TCPDF;

define ('FONT_PDF', 'times');
 define ('PATH_LOGO_HD', "http://" . $_SERVER ['HTTP_HOST'] ."/img/logo_virt.png");

class OrderTools extends \TCPDF {
 
    protected $logoHeader=null;
    protected $phoneFrs=null;
    protected $numOrder="C########";
    protected $supplier;
    protected $infosFournisseur;
    protected $isOrdrefab=1;
    protected $validecommande=0;
    protected $numbon="B#######";
    protected $titelpdf=null;
    protected $logoHeaderf=null;
    //Page header
    public function Header() {
        $datenow=new \DateTime();
        $isOrdrefab=$this->isOrdrefab;
        $fontname = 'markpro';
        if($this->titelpdf!=null){
            $this->MultiCell ( 100, 6,  $this->titelpdf. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
        }
        if($isOrdrefab){
            /*
            // Logo
            $this->Image($this->logoHeader, 10, 5, '', 30, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
            
//             $this->Image(PATH_LOGO_HD, 10, 10, 25, '', '', '', 'T', false, 300, '', false, false, 0, false, false, false);
    //         $image_file_1 = PATH_INFOS_HD;
    //         $this->Image($image_file_1, 0, 35, 210, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
            // Set font
            $this->SetFont('markpro', 'B', 15);
           
                if($this->validecommande){
                    $this->MultiCell ( 140, 6,  'Ordre de fabrication'. "\n".$this->numOrder. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
                }else{
                    $this->MultiCell ( 140, 6,  'Élément de fabrication provisoire'. "\n".$this->numOrder. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
                }
          
           // $this->writeHTML ( "<hr>", true, false, true, false, '' );
            $style = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            
            if($this->logoHeaderf != 'PATH_LOGO_HD'){
                $this->Image(PATH_LOGO_HD, 200, 10, 45, '', '', '', 'T', false, 10, '', false, false, 0, false, false, false);
                
            }
            $this->Line(5, 35, 205, 35, $style);
            */
            $this->Image(PATH_LOGO_HD, 10, 10, 45, '', '', '', 'T', false, 300, '', false, false, 0, false, false, false);
            // Set font
            $this->SetFont('markpro', 'B', 15);
            
            if($this->validecommande){
                $this->MultiCell ( 100, 6,  'Ordre de fabrication'. "\n".$this->numOrder. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
            }else{
                $this->MultiCell ( 100, 6,  'Élément de fabrication provisoire'. "\n".$this->numOrder. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
            }
            // $this->writeHTML ( "<hr>", true, false, true, false, '' );
            $style = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            // Logo Frs
            if($this->logoHeader !=null){
                $this->Image($this->logoHeader, 160, 10, 25, '', '', '', 'T', false, 10, '', false, false, 0, false, false, false);
                
                
            }
            // Logo Frs
            if($this->phoneFrs !=null){
            	$this->SetFont('markpro', '', 9);
            	$this->MultiCell( 100, 6,  $this->phoneFrs, 0, 'C', 0, 0, 130, 30, true );
            }
            $this->Line(5, 35, 205, 35, $style);
        }else{
            // Logo MY HD
            //$this->Image($this->logoHeader, 5, 5, 100, 25, '', '', 'T', false, 50, '', false, false, 0, false, false, false);
            
            $this->Image(PATH_LOGO_HD, 10, 10, 45, '', '', '', 'T', false, 300, '', false, false, 0, false, false, false);
            // Set font
            $this->SetFont('markpro', 'B', 15);
         
            $this->MultiCell ( 100, 6,  'BON DE PRÉPARATION'. "\n".$this->numbon. "\n".$datenow->format("d-m-y"), 0, 'C', 0, 0, '', '', true );
            
            // $this->writeHTML ( "<hr>", true, false, true, false, '' );
            $style = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            // Logo Frs
            if($this->logoHeaderf !=null){
                $this->Image($this->logoHeaderf, 160, 10, 25, '', '', '', 'T', false, 10, '', false, false, 0, false, false, false);
               
               
            }
            
            $this->Line(5, 35, 205, 35, $style);
        }
    
    }
    public function setIsOrdrefab($param){
        $this->isOrdrefab = $param;
    }
    public function setNumbon($param){
        $this->numbon = $param;
    }
    public function setvalidecommande($param){
        $this->validecommande = $param;
    }
    public function setInfosSupplier($supplier,$infosFournisseur){
        $this->supplier = $supplier;
        $this->infosFournisseur = $infosFournisseur;
    }
    public function setTitlepdf($text){
        $this->titlepdf = $text;
    }
    public function setLogoHeaderf($text){
        $this->logoHeaderf = $text;
    }
    
    // Page footer
    public function Footer() {
        
        $supplier=$this->supplier;
        $infosFournisseur=$this->infosFournisseur;
        // Position at 15 mm from bottom
        $Position=-38;
        if ($supplier!=null){
            $Position=-56;
        }
        $this->SetY($Position);
        // Set font
        $this->SetFont(FONT_PDF, '', 10);
        $txtBon="<strong>Réserves :</strong>";
        $txtDateCachetSign="";
        
        
        $txtFrs='';
        
        
        $trWithoutFrs=$trWithFrsCachet=$txtFrs=$trInfosFrs='';
        if ($supplier!=null){
            $trWithFrsCachet='<tr><td>'.$txtBon.'</td><td align="right">'.$txtDateCachetSign.'</td></tr>';
            
            $imgLogoFrs='';
            if ($infosFournisseur['pathLogoFrs']){
                $imgLogoFrs='<img width="40px" src="'."http://" . $_SERVER ['HTTP_HOST'] .'/'.base64_decode($infosFournisseur['pathLogoFrs']).'" />';
            }
            //error_log($imgLogoFrs);
            
            $txtFrs=$supplier->getName().' '.$supplier->getAdressone().' '.$supplier->getAdresstwo().' '.$supplier->getAdressthree().' '.$supplier->getZipcode().' '.$supplier->getCity().' RCS '.$supplier->getCity().' '.$supplier->getSiren().' - Tél: '.$supplier->getTel();
            $subtable_frs='<table border="1"><tr><td width="100%;" height="60px"></td></tr></table>';
            
            $trInfosFrs='<tr><td colspan="2">'.$subtable_frs.'</td></tr>';
        }
        
        
        
        
        $trConditionsGv='<tr><td style="border-top: 1px solid #1d1600;" colspan="2">'.$txtFrs.'</td></tr>';
        
        $htmlCdv = '<table border="0" cellspacing="6" cellpadding="4">
        		'.$trWithFrsCachet.$trInfosFrs.$trWithoutFrs.$trConditionsGv.'
        </table>';
        
        
        $this->writeHTML ( $htmlCdv, true, false, true, false, '' );
        
        // Page number
        $this->SetFont(FONT_PDF, '', 8);
        $this->Cell(0, 2, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        
    }
    public function setlogoHeader($param,$phone=null) {
        if($param!=null){
            $this->logoHeader=$param;
        }
        if($phone!=null){
        	$this->phoneFrs=$phone;
        }
    }
    public function setnumOrder($param) {
        if($param!=null){
            $this->numOrder=$param;
        }
        
    }
    
   
}
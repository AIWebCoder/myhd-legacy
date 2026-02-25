<?php

namespace Admin\Tools;

include 'vendor/Libraries/fpdf/fpdf.php';
class PDFtools extends \FPDF {
	protected $col = 0; // Current column
	protected $y0;      // Ordinate of column start
	protected $titre = '';
	function SetTitreHeader($title) {
		// Title of document
		$this->titre = utf8_decode ( $title );
	}
	public function SetInHeader($title) {
	    // Title of document
	    $this->InHeader = $title ;
	}
	// En-tête
	function Header($path=null) {
	    error_log("imageeeeeeeeeeeeeeeeeeeeeeee");
	    error_log($path);
		// Logo
	    if($path!=null){
	        
	        $this->Image ( $path, 10, 6, 30 );
	    }else{
		  $this->Image ( "http://" . $_SERVER ['HTTP_HOST'] .'/img/logo_virt.png', 10, 6, 30 );
	    }
		// Police Arial gras 15
		$this->SetFont ( 'Helvetica', 'B', 12 );
		// Décalage à droite
		$this->Cell ( 80 );
		// Titre
		$this->Cell ( 30, 10, $this->titre, 0, 0, 'C' );
		// Saut de ligne
		$this->Ln ( 12 );
	}
	
	// Pied de page
	function Footer() {
		// Positionnement à 1,5 cm du bas
		$this->SetY ( - 15 );
		// Police Arial italique 8
		$this->SetFont ( 'Helvetica', 'I', 8 );
		// Numéro de page
		$this->Cell ( 0, 10, 'Page ' . $this->PageNo () . '/{nb}', 0, 0, 'C' );
	}
	function TitreChapitre($libelle) {
		// Arial 12
		$this->SetFont ( 'Helvetica', '', 10 );
		// Couleur de fond
		$this->SetFillColor ( 252, 211, 61 );
		// Titre
		$this->Cell ( 0, 6, utf8_decode ( $libelle ), 0, 1, 'L', true );
		// Saut de ligne
		$this->Ln ( 2 );
	}
	// Tableau coloré
	function FancyTable($header, $data,$type) {
		// Couleurs, épaisseur du trait et police grasse
		$this->SetFillColor ( 97, 98, 97 );
		$this->SetTextColor ( 255 );
		$this->SetDrawColor ( 252, 211, 61 );
		$this->SetLineWidth ( .3 );
		$this->SetFont ( '', 'B', 8 );
		// En-tête
		$w = array(45, 20, 20, 40,65);
		if ($type=='TABLE_FILES'){
			$w = array(20,140, 30);
		}elseif ($type=='TABLE_PRODUITS'){
			$w = array(52, 44, 48, 46);
		}

		for($i = 0; $i < count ( $header ); $i ++)
			$this->Cell ( $w [$i], 7, $header [$i], 1, 0, 'C', true );
		$this->Ln ();
		// Restauration des couleurs et de la police
		$this->SetFillColor ( 224, 235, 255 );
		$this->SetTextColor ( 0 );
		$this->SetFont ( '' );
		// Données
		$fill = false;
		if (count ( $data ) > 0) {
			foreach ( $data as $row ) {
				if (count ( $row ) == 5) {
					$this->Cell ( $w [0], 6, $row [0], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [1], 6, $row [1], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [2], 6, $row [2], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [3], 6, $row [3], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [4], 6, $row [4], 'LR', 0, 'L', $fill );
					$this->Ln ();
					$fill = ! $fill;
				} else if (count ( $row ) == 3) {
					$this->Cell ( $w [0], 6, $row [0], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [1], 6, $row [1], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [2], 6, $row [2], 'LR', 0, 'L', $fill );
					$this->Ln ();
					$fill = ! $fill;
				}else if (count ( $row ) == 4) {
					$this->Cell ( $w [0], 6, $row [0], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [1], 6, $row [1], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [2], 6, $row [2], 'LR', 0, 'L', $fill );
					$this->Cell ( $w [3], 6, $row [3], 'LR', 0, 'L', $fill );
					$this->Ln ();
					$fill = ! $fill;
				}
			}
		}
		// Trait de terminaison
		$this->Cell ( array_sum ( $w ), 0, '', 'T' );
		// Saut de ligne
		$this->Ln ( 2 );
	}
	// Tableau coloré
	function FancyTablebon($header, $data,$type) {
	    // Couleurs, épaisseur du trait et police grasse
	    $this->SetFillColor ( 97, 98, 97 );
	    $this->SetTextColor ( 255 );
	    $this->SetDrawColor ( 252, 211, 61 );
	    $this->SetLineWidth ( .3 );
	    $this->SetFont ( '', 'B', 8 );
	    // En-tête
	    $h=6;
	    $w = array(45, 20, 20, 40,65);
	    if ($type=='INFO_PRODUIT'){
	        $w = array(63,64, 63);
	        $h=20;
	    }elseif ($type=='INFO_CMD'){
	        $w = array(20, 50, 50,50, 20);
	    }elseif($type='TABLE_DATE'){
	        $w = array(52, 44, 48, 46);
	    }
	    
	    for($i = 0; $i < count ( $header ); $i ++)
	        $this->Cell ( $w [$i], 7, $header [$i], 1, 0, 'C', true );
	        $this->Ln ();
	        // Restauration des couleurs et de la police
	        $this->SetFillColor ( 224, 235, 255 );
	        $this->SetTextColor ( 0 );
	        $this->SetFont ( '' );
	        // Données
	        $fill = false;
	        if (count ( $data ) > 0) {
	            foreach ( $data as $row ) {
	                if (count ( $row ) == 5) {
	                    $this->Cell ( $w [0], $h, $row [0], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [1], $h, $row [1], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [2], $h, $row [2], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [3], $h, $row [3], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [4], $h, $row [4], 'LR', 0, 'L', $fill );
	                    $this->Ln ();
	                    $fill = ! $fill;
	                } else if (count ( $row ) == 3) {
	                   
	                    $this->Cell ( $w [0], $h, $row [0], 'LR', 0, 'L', $fill );//
	                    $this->Cell ( $w [1], $h, $row [1], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [2], $h, $row [2], 'LR', 0, 'L', $fill );//CellFitScale
	                    $this->Ln ();
	                    $fill = ! $fill;
	                }else if (count ( $row ) == 4) {
	                    $this->Cell ( $w [0], $h, $row [0], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [1], $h, $row [1], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [2], $h, $row [2], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [3], $h, $row [3], 'LR', 0, 'L', $fill );
	                    $this->Ln ();
	                    $fill = ! $fill;
	                }else if (count ( $row ) == 6) {
	                    $this->Cell ( $w [0], $h, $row [0], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [1], $h, $row [1], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [2], $h, $row [2], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [0], $h, $row [0], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [1], $h, $row [1], 'LR', 0, 'L', $fill );
	                    $this->Cell ( $w [2], $h, $row [2], 'LR', 0, 'L', $fill );
	                    $this->Ln ();
	                    $fill = ! $fill;
	                }
	            }
	        }
	        // Trait de terminaison
	        $this->Cell ( array_sum ( $w ), 0, '', 'T' );
	        // Saut de ligne
	        $this->Ln ( 2 );
	}
	//Cell with horizontal scaling only if necessary
	function CellFitScale($w, $h=0, $txt='A', $border=0, $ln=0, $align='', $fill=false, $link='')
	{
	    $this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,true,false);
	}
	//Cell with horizontal scaling if text is too wide
	function CellFit($w, $h=0, $txt=' ', $border=0, $ln=0, $align='', $fill=false, $link='', $scale=false, $force=true)
	{
	    //Get string width
	    $str_width=$this->GetStringWidth($txt);
	    
	    //Calculate ratio to fit cell
	    if($w==0)
	        $w = $this->w-$this->rMargin-$this->x;
	        $ratio = ($w-$this->cMargin*2)/$str_width;
	        
	        $fit = ($ratio < 1 || ($ratio > 1 && $force));
	        if ($fit)
	        {
	            if ($scale)
	            {
	                //Calculate horizontal scaling
	                $horiz_scale=$ratio*100.0;
	                //Set horizontal scaling
	                $this->_out(sprintf('BT %.2F Tz ET',$horiz_scale));
	            }
	            else
	            {
	                //Calculate character spacing in points
	                $char_space=($w-$this->cMargin*2-$str_width)/max($this->MBGetStringLength($txt)-1,1)*$this->k;
	                //Set character spacing
	                $this->_out(sprintf('BT %.2F Tc ET',$char_space));
	            }
	            //Override user alignment (since text will fill up cell)
	            $align='';
	        }
	        
	        //Pass on to Cell method
	        $this->Cell($w,$h,$txt,$border,$ln,$align,$fill,$link);
	        
	        //Reset character spacing/horizontal scaling
	        if ($fit)
	            $this->_out('BT '.($scale ? '100 Tz' : '0 Tc').' ET');
	}
	function SetCol($col) {
		// Set position at a given column
		$this->col = $col;
		$x = 10 + $col * 50;
		$this->SetLeftMargin ( $x );
		$this->SetX ( $x );
	}
	function AcceptPageBreak() {
		if ($this->col < 2) {
			// Go to next column
			$this->SetCol ( $this->col + 2 );
			// Set ordinate to top
			$this->SetY ( $this->y0 );
			// Keep on page
			return false;
		} else {
			// Go back to first column
			$this->SetCol ( 0 );
			// Page break
			return true;
		}
	}
	function ChapterBody($txt) {
		//$this->SetFont ( '', '', 9 );
		$this->MultiCell ( 0, 7, $txt);
		//$this->Ln ();
		$this->SetCol ( 0 );
	}
	function PrintChapter($txt) {
		$this->ChapterBody ( $txt );
	}
	
	// Tableau simple
	function BasicTable($header, $data)
	{
		// En-tête
		foreach($header as $col)
			$this->Cell(95,7,$col,1);
			$this->Ln();
			// Données
			foreach($data as $row)
			{
				foreach($row as $col)
					$this->Cell(95,20,$col,1,0,'C');
					$this->Ln();
			}
	}
	function imageCenterCell($file, $x, $y, $w, $h)
	{
	    if (!file_exists($file))
	    {
	        $this->Error('File does not exist: '.$file);
	    }
	    else
	    {
	        list($width, $height) = getimagesize($file);
	        $ratio=$width/$height;
	        $zoneRatio=$w/$h;
	        // Same Ratio, put the image in the cell
	        if ($ratio==$zoneRatio)
	        {
	            $this->Image($file, $x, $y, $w, $h);
	        }
	        // Image is vertical and cell is horizontal
	        if ($ratio<$zoneRatio)
	        {
	            $neww=$h*$ratio;
	            $newx=$x+(($w-$neww)/2);
	            $this->Image($file, $newx, $y, $neww);
	        }
	        // Image is horizontal and cell is vertical
	        if ($ratio>$zoneRatio)
	        {
	            $newh=$w/$ratio;
	            $newy=$y+(($h-$newh)/2);
	            $this->Image($file, $x, $newy, $w);
	        }
	    }
	}
}
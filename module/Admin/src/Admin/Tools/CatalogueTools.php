<?php

namespace Admin\Tools;

use Zend\Mvc\Controller\Plugin\AbstractPlugin;
use Exception;
use Admin\Entity\RfqProduct;
use Admin\Entity\HdTechnicalGroups;
use Admin\Entity\HdLineTg;
use Admin\Entity\RfqFamily;
use Admin\Entity\RfqProductElementPaper;
use Admin\Entity\RfqProductElement;
use Admin\Entity\HdQuote;
use Admin\Entity\HdCatalogue;
use Admin\Entity\HdCatProduct;
use Doctrine\ORM\Utility\IdentifierFlattener;

class CatalogueTools extends AbstractPlugin {
	protected $em = null;
	protected $authservice;
	public function getEntityManager() {
		if (null === $this->em) {
			$this->em = $this->getController ()->getServiceLocator ()->get ( 'doctrine.entitymanager.orm_default' );
		}
		return $this->em;
	}

	public function getAuthService() {
		if (! $this->authservice) {
			$this->authservice = $this->getController ()->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		}
		return $this->authservice;
	}

	public function manageProduct(array $data) {
		$p = new RfqProduct ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $data ['ID'] );
		try {
			(isset ( $data ['NAME_PRODUCT'] )) ? $p->setNameproduct ( $data ['NAME_PRODUCT'] ) : '';
			(isset ( $data ['NUMORDER_PRODUCT'] )) ? $p->setNumorderproduct ( $data ['NUMORDER_PRODUCT'] ) : '';
			(isset ( $data ['CODE_PRODUCT'] )) ? $p->setCodeproduct ( $data ['CODE_PRODUCT'] ) : '';
			(isset ( $data ['DELAI_PRODUCT'] )) ? $p->setDelai ( $data ['DELAI_PRODUCT'] ) : '';
			(isset ( $data ['ACTIVE_PRODUCT'] )) ? $p->setEnabledproduct ( $data ['ACTIVE_PRODUCT'] ) : '';
			(isset ( $data ['TOPVENTE_PRODUCT'] )) ? $p->setIsbestsellersproduct ( $data ['TOPVENTE_PRODUCT'] ) : '';
			(isset ( $data ['TYPE_PRODUCT'] )) ? $p->setTypeproduct ( $data ['TYPE_PRODUCT'] ) : '';
			(isset ( $data ['DESC_PRODUCT'] )) ? $p->setDescproduct ( $data ['DESC_PRODUCT'] ) : '';
			
			(isset ( $data ['IMG_PRODUCT'] )) ? $p->setImagepathproduct ( $data ['IMG_PRODUCT'] ) : '';
			(isset ( $data ['DETAILS_PAO_PRODUCT'] )) ? $p->setDetailspaoproduct ( $data ['DETAILS_PAO_PRODUCT'] ) : '';
			
			(isset ( $data ['PRICE_MODEL_PRODUCT'] )) ? $p->setPricemodel ( $data ['PRICE_MODEL_PRODUCT'] ) : '';
			
			(isset ( $data ['MANAGE_FORMAT_OUVERT_PRODUCT'] )) ? $p->setManageformatouvert ( $data ['MANAGE_FORMAT_OUVERT_PRODUCT'] ) : '';
			(isset ( $data ['MANAGE_NBPLI_PRODUCT'] )) ? $p->setIsupdatenbpli ( $data ['MANAGE_NBPLI_PRODUCT'] ) : '';
			(isset ( $data ['MANAGE_RAINAGE_PRODUCT'] )) ? $p->setGestionrainage ( $data ['MANAGE_RAINAGE_PRODUCT'] ) : '';
			(isset ( $data ['IS_ACTIVE_NBMODEL_PRODUCT'] )) ? $p->setIsactivenbmodel ( $data ['IS_ACTIVE_NBMODEL_PRODUCT'] ) : '';
			
			(isset ( $data ['IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE'] )) ? $p->setIsshowautreassemblagefaconnange ( $data ['IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE'] ) : '';
			(isset ( $data ['IS_SHOW_AUTRE_FININTION'] )) ? $p->setIsshowautrefinition ( $data ['IS_SHOW_AUTRE_FININTION'] ) : '';
			
			(isset ( $data ['IS_GENERIC'] )) ? $p->setIsGeneric ( $data ['IS_GENERIC'] ) : '';
			
			
			(isset ( $data ['FAMILY_PRODUCT'] )) ? $p->setIdfkfamily ( $data ['FAMILY_PRODUCT'] ) : '';
			
			$this->getEntityManager ()->persist ( $p );
			$this->getEntityManager ()->flush ();
			$tools_id = $p->getIdproduct ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function manageFamily(array $data) {
		$f = new RfqFamily ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $data ['ID'] );
		try {
			(isset ( $data ['CODE_FAMILY'] )) ? $f->setCodefamily ( $data ['CODE_FAMILY'] ) : '';
			(isset ( $data ['NAME_FAMILY'] )) ? $f->setNamefamily ( $data ['NAME_FAMILY'] ) : '';
			(isset ( $data ['DESC_FAMILY'] )) ? $f->setDescfamily ( $data ['DESC_FAMILY'] ) : '';
			(isset ( $data ['IMG_FAMILY'] )) ? $f->setImagepathfamily ( $data ['IMG_FAMILY'] ) : '';
			(isset ( $data ['ICONE_FAMILY'] )) ? $f->setIconepathfamily ( $data ['ICONE_FAMILY'] ) : '';
			(isset ( $data ['NUM_ORDER_FAMILY'] )) ? $f->setNumorderfamily ( $data ['NUM_ORDER_FAMILY'] ) : '';
			(isset ( $data ['DELAI_FAMILY'] )) ? $f->setDelailivraison ( $data ['DELAI_FAMILY'] ) : '';
			(isset ( $data ['ENABLED_FAMILY'] )) ? $f->setEnabledfamily ( $data ['ENABLED_FAMILY'] ) : '';
			(isset ( $data ['SHOW_IN_CATALOGUE_FAMILY'] )) ? $f->setIsshowincatalogue ( $data ['SHOW_IN_CATALOGUE_FAMILY'] ) : '';
			if (isset ( $data ['PARENT_FAMILY'] )) {
				$f->setIdparentfamily ( $data ['PARENT_FAMILY'] );
			} else {
				$f->setIdparentfamily ( null );
			}
			
			$this->getEntityManager ()->persist ( $f );
			$this->getEntityManager ()->flush ();
			$tools_id = $f->getIdfamily ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function getTechnicalGroupByCode($code) {
		$rows = null;
		if (isset ( $code ) && ! empty ( $code )) {
			new HdTechnicalGroups ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'g' )->from ( 'Admin\Entity\HdTechnicalGroups', 'g' )->where ( 'g.code = :code' )->setParameter ( 'code', $code );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$rows = $rs;
			}
		}
		return $rows;
	}

	public function manageLineTechnicalGroups(array $data) {
		$t = new HdLineTg ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdLineTg', $data ['ID'] );
		try {
			(isset ( $data ['CODE'] )) ? $t->setCode ( $data ['CODE'] ) : '';
			(isset ( $data ['ISDEFAULTVALUE'] )) ? $t->setIsdefaultvalue ( $data ['ISDEFAULTVALUE'] ) : '';
			(isset ( $data ['ISREQUIREDVALUE'] )) ? $t->setIsrequiredvalue ( $data ['ISREQUIREDVALUE'] ) : '';
			(isset ( $data ['IDFKELEMENT'] )) ? $t->setIdfkelement ( $data ['IDFKELEMENT'] ) : '';
			(isset ( $data ['IDFKPRODUCT'] )) ? $t->setIdfkproduct ( $data ['IDFKPRODUCT'] ) : '';
			(isset ( $data ['ORDRE_SHOW'] )) ? $t->setOrdreshow ( $data ['ORDRE_SHOW'] ) : '';
			(isset ( $data ['IDFKTG'] )) ? $t->setIdfktg ( $data ['IDFKTG'] ) : '';
			
			$this->getEntityManager ()->persist ( $t );
			$this->getEntityManager ()->flush ();
			$tools_id = $t->getId ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		
		return $tools_id;
	}

	public function getLinesTechnicalGroups($idProduct, $code, $idElement) {
		$results = array ();
		if ($idElement > 0 && ! empty ( $code )) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkelement = :idfkelement' )
				->setParameter ( 'idfkelement', $idElement )->andWhere ( 'q.code = :code' )
				->setParameter ( 'code', $code )->orderBy ( 'q.ordreshow', 'ASC' );
			$results = $qb->getQuery ()->getResult ();
		} elseif ($idProduct > 0 && ! empty ( $code )) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkproduct = :idfkproduct' )
				->setParameter ( 'idfkproduct', $idProduct )->andWhere ( 'q.code = :code' )
				->setParameter ( 'code', $code )->orderBy ( 'q.ordreshow', 'ASC' );
			$results = $qb->getQuery ()->getResult ();
		}
		return $results;
	}

	public function getLinesPapersElement($idElement) {
		$results = array ();
		if ($idElement > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\RfqProductElementPaper', 'q' )->where ( 'q.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElement )->orderBy ( 'q.orderconfigpaper', 'ASC' );
			$results = $qb->getQuery ()->getResult ();
		}
		return $results;
	}

	public function manageLineConfiguredPapers(array $data) {
		$t = new RfqProductElementPaper ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElementPaper', $data ['ID'] );
		try {
			(isset ( $data ['selected'] )) ? $t->setSelected ( $data ['selected'] ) : '';
			(isset ( $data ['displaytype'] )) ? $t->setDisplaytype ( $data ['displaytype'] ) : '';
			(isset ( $data ['enabled'] )) ? $t->setEnabled ( $data ['enabled'] ) : '';
			(isset ( $data ['orderconfigpaper'] )) ? $t->setOrderconfigpaper ( $data ['orderconfigpaper'] ) : '';
			(isset ( $data ['idfkrfqpaper'] )) ? $t->setIdfkrfqpaper ( $data ['idfkrfqpaper'] ) : '';
			(isset ( $data ['idfkproductelement'] )) ? $t->setIdfkproductelement ( $data ['idfkproductelement'] ) : '';
			
			$this->getEntityManager ()->persist ( $t );
			$this->getEntityManager ()->flush ();
			$tools_id = $t->getIdproductElementPaper ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		
		return $tools_id;
	}

	public function getLastNumberElement($idProduct) {
		$i = 0;
		if ($idProduct > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e.numelem' )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idfkrfqproduct = :idfkrfqproduct' )->setParameter ( 'idfkrfqproduct', $idProduct )->orderBy ( 'e.numelem', 'DESC' )->setMaxResults ( 1 );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$i = $results [0] ['numelem'];
			}
		}
		return $i;
	}

	public function manageElement(array $data) {
		$e = new RfqProductElement ();
		if (isset ( $data ['idproductelement'] ) && $data ['idproductelement'] > 0)
			$e = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $data ['idproductelement'] );
		
		try {
			(isset ( $data ['numelem'] )) ? $e->setNumelem ( $data ['numelem'] ) : '';
			(isset ( $data ['elementcode'] )) ? $e->setElementcode ( $data ['elementcode'] ) : '';
			(isset ( $data ['visibleelement'] )) ? $e->setVisibleelement ( $data ['visibleelement'] ) : '';
			(isset ( $data ['titleelement'] )) ? $e->setTitleelement ( $data ['titleelement'] ) : '';
			(isset ( $data ['isactivenbpage'] )) ? $e->setIsactivenbpage ( $data ['isactivenbpage'] ) : '';
			(isset ( $data ['idfkrfqproduct'] )) ? $e->setIdfkrfqproduct ( $data ['idfkrfqproduct'] ) : '';
			
			$this->getEntityManager ()->persist ( $e );
			$this->getEntityManager ()->flush ();
			$tools_id = $e->getIdproductelement ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function get_families() {
		$families = array ();
		$f = new RfqFamily ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' )->
		// ->where ( 'p.idparentfamily IS NULL' )
		andWhere ( 'p.enabledfamily = 1' )->orderBy ( 'p.namefamily', 'ASC' );
		$list = $qb->getQuery ()->getResult ();
		if (count ( $list ) > 0) {
			foreach ( $list as $f ) {
				new RfqProduct ();
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idfkfamily = :id' )->setParameter ( 'id', $f->getIdfamily () )->andWhere ( 'p.enabledproduct = 1' );
				$list_produits = $qb->getQuery ()->getResult ();
				$TAB_PRODUCTS = array ();
				if (count ( $list_produits ) > 0) {
					foreach ( $list_produits as $p ) {
						
						$TAB_PRODUCTS [] = array (
								'product_id' => $p->getIdproduct (),
								'product_name' => $p->getNameproduct () 
						);
					}
				}
				// Calculer nb de parent
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' )->where ( 'f.idparentfamily = :id' )->setParameter ( 'id', $f->getIdfamily () );
				$list_parents = $qb->getQuery ()->getResult ();
				$nb_family_child = (count ( $list_parents ) > 0) ? count ( $list_parents ) : 0;
				// var_dump($TAB_PRODUCTS);
				// $f=new RfqFamily();
				$families [] = array (
						'parent_id' => ($f->getIdparentfamily () != null) ? $f->getIdparentfamily ()->getIdfamily () : 0,
						'family_id' => $f->getIdfamily (),
						'name_family' => $f->getNamefamily (),
						'img_family' => $f->getImagepathfamily (),
						'products' => $TAB_PRODUCTS,
						'nb_family_child' => $nb_family_child 
				);
			}
		}
		return $families;
	}

	public function show_families_hirarchies($parent, $niveau, $array, $for, $idSelected = 0) {
		$html = "";
		if ($for == "CATALOGUE") {
			$niveau_precedent = 0;
			
			if (! $niveau && ! $niveau_precedent)
				$html .= "";
			foreach ( $array as $noeud ) {
				
				if ($parent == $noeud ['parent_id']) {
					if ($niveau_precedent < $niveau)
						$html .= "<ol class='dd-list'>";
						//
					$html .= "<li class='dd-item' data-id='" . $noeud ['family_id'] . "'><div class='dd-handle'><img style='display: inline;' class='img-responsive' width='95px' src='/" . $noeud ['img_family'] . "' alt=''> " . $noeud ['name_family'] . "</div>";
					if (count ( $noeud ['products'] ) > 0) {
						$html .= "<ol class='dd-list'>";
						foreach ( $noeud ['products'] as $T ) {
							// $html .= "<li class='dd-item' data-id='" . $T ['product_id'] . "'><div style='height: 30px !important;border-color:#fdc300;color: #1d1600;' class='dd-handle'><a style='color:#1d1600;cursor:pointer;' href='/edit_devis2/0/".$T ['product_id']."'><i class='fa fa-dot-circle-o'></i> " . $T ['product_name'] . "(" . $T ['product_id'] . ")</a></div></li>";
							$html .= "<li class='' data-id='" . $T ['product_id'] . "'><div style='height: 30px !important;border-color:#fdc300;color: #1d1600;' class=''><a data-toggle='tooltip' title='Cliquer pour faire un devis pour " . $T ['product_name'] . "' style='color:#1d1600;cursor:pointer;' href='/edit_devis2/0/" . $T ['product_id'] . "'><i class='fa fa-dot-circle-o'></i> " . $T ['product_name'] . "(" . $T ['product_id'] . ")</a></div></li>";
						}
						$html .= "</ol>";
					}
					$niveau_precedent = $niveau;
					
					$html .= $this->show_families_hirarchies ( $noeud ['family_id'], ($niveau + 1), $array, $for, $idSelected );
				}
			}
			
			if (($niveau_precedent == $niveau) && ($niveau_precedent != 0))
				$html .= "</ol>\n</li>\n";
			else if ($niveau_precedent == $niveau)
				$html .= "</li>";
			else
				$html .= "</li>";
		} elseif ($for == "PRODUIT") {
			
			$niveau_precedent = 0;
			
			if (! $niveau && ! $niveau_precedent)
				$html .= "";
			foreach ( $array as $noeud ) {
				
				if ($parent == $noeud ['parent_id']) {
					if ($niveau_precedent < $niveau)
						$html .= "<ol class='dd-list'>";
						//
						// <div class="md-radio"><input type="radio" id="radio6" name="radio2" class="md-radiobtn"><label for="radio6"><span></span><span class="check"></span><span class="box"></span> </label></div>
					$radio = '';
					// if (count ( $noeud ['products'] ) > 0) {
					if ($noeud ['nb_family_child'] == 0) {
						$checked = '';
						if ($idSelected == $noeud ['family_id']) {
							// error_log($noeud ['family_id']);
							$checked = 'checked="checked"';
						}
						$radio = '<div class="md-radio"><input type="radio" ' . $checked . ' value="' . $noeud ['family_id'] . '" id="radio' . $noeud ['family_id'] . '" name="RADIO_FAMILY_PRODUCT" class="md-radiobtn"><label for="radio' . $noeud ['family_id'] . '"><span></span><span class="check"></span><span class="box"></span> ' . $noeud ['name_family'] . '</label></div>';
						$html .= $radio;
						// $html .= "<li class='dd-item' data-id='" . $noeud ['family_id'] . "'><div class='dd-handle'> " .$noeud ['name_family'] . "</div>";
					} else {
						$html .= "<li class='dd-item' data-id='" . $noeud ['family_id'] . "'><div class='dd-handle'> " . $noeud ['name_family'] . "</div>";
					}
					$niveau_precedent = $niveau;
					
					$html .= $this->show_families_hirarchies ( $noeud ['family_id'], ($niveau + 1), $array, $for, $idSelected );
				}
			}
			
			if (($niveau_precedent == $niveau) && ($niveau_precedent != 0))
				$html .= "</ol>\n</li>\n";
			else if ($niveau_precedent == $niveau)
				$html .= "</li>";
			else
				$html .= "</li>";
		}
		return $html;
	}

	public function RECURSIVE_FAMILIES_SELECT($id) {
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $id );
		
		if ($f->getIdparentfamily () == null) {
			return $f->getNamefamily ();
		}
		
		$res = $this->RECURSIVE_FAMILIES_SELECT ( $f->getIdparentfamily ()->getIdfamily () ) . '=>' . $f->getNamefamily ();
		
		return $res;
	}

	public function manageTechnicalGroups(array $data) {
		$t = new HdTechnicalGroups ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$t = $this->getEntityManager ()->find ( 'Admin\Entity\HdTechnicalGroups', $data ['ID'] );
		try {
			(isset ( $data ['CODE'] )) ? $t->setCode ( $data ['CODE'] ) : '';
			(isset ( $data ['CODE_RAPID'] )) ? $t->setCodevaleur ( $data ['CODE_RAPID'] ) : '';
			(isset ( $data ['VALEUR'] )) ? $t->setValeur ( $data ['VALEUR'] ) : '';
			(isset ( $data ['TYPE_GROUP'] )) ? $t->setTypegroup ( $data ['TYPE_GROUP'] ) : ''; // ELEMENT OR GLOBAL
			
			(isset ( $data ['REQUIRED_TXT_FIELD'] )) ? $t->setRequiretxtfield ( $data ['REQUIRED_TXT_FIELD'] ) : '';
			(isset ( $data ['LABEL_TXT_FIELD'] )) ? $t->setLabeltxtfield ( $data ['LABEL_TXT_FIELD'] ) : '';
			
			$this->getEntityManager ()->persist ( $t );
			$this->getEntityManager ()->flush ();
			$tools_id = $t->getId ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		
		return $tools_id;
	}

	public function getMaxOrderPapersElement($idElement) {
		$max = 0;
		if ($idElement > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'MAX(q.orderconfigpaper) as M' )->from ( 'Admin\Entity\RfqProductElementPaper', 'q' )->where ( 'q.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElement );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				// error_log($results[0]['M']);
				$max = ($results [0] ['M'] > 0) ? $results [0] ['M'] : 0;
			}
		}
		return $max;
	}

	public function getParentFamilyProductRecursive($id) {
		$idResult = 0;
		if ($id > 0) {
			$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $id );
			if ($f != null) {
				if ($f->getIdparentfamily () == null) {
					return $id;
				}
				return $this->getParentFamilyProductRecursive ( $f->getIdparentfamily ()->getIdfamily () );
			}
		}
		return $idResult;
	}

	public function getNbProductByIdFamily($id) {
		$nb = 0;
		if ($id > 0) {
			new RfqProduct ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(p.idproduct) as T' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idfkfamily = :idfkfamily' )->setParameter ( 'idfkfamily', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nb = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
		}
		return $nb;
	}

	public function getNbFamilleByIdParent($id) {
		$nb = 0;
		if ($id > 0) {
			// new RfqFamily();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(f.idfamily) as T' )->from ( 'Admin\Entity\RfqFamily', 'f' )->where ( 'f.idparentfamily = :idparentfamily' )->setParameter ( 'idparentfamily', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nb = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
		}
		return $nb;
	}

	public function getNbConfiguredTg($id) {
		$nb = 0;
		if ($id > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(f.id) as T' )->from ( 'Admin\Entity\HdLineTg', 'f' )->where ( 'f.idfktg = :idfktg' )->setParameter ( 'idfktg', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nb = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
		}
		return $nb;
	}

	public function getNbDevisByProduct($id) {
		$nb = 0;
		if ($id > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(d.id) as T' )->from ( 'Admin\Entity\HdQuote', 'd' )->where ( 'd.idproductquote = :idproductquote' )->setParameter ( 'idproductquote', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nb = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
		}
		return $nb;
	}

	public function functionDeleteElementProduct($id) {
		$error = 0;
		if ($id > 0) {
			// 1-suprimer les prpier rfq_product_element_paper
			$rs = $this->getLinesPapersElement ( $id );
			if (count ( $rs ) > 0) {
				foreach ( $rs as $ep ) {
					try {
						$this->getEntityManager ()->remove ( $ep );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
			// 2-supprimer les lignes tg (format,pages,impression,finition,façonnage)
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkelement = :idfkelement' )->setParameter ( 'idfkelement', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $l ) {
					try {
						$this->getEntityManager ()->remove ( $l );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
			// 3- suprimer elément
			
			$e = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $id );
			try {
				$this->getEntityManager ()->remove ( $e );
				$this->getEntityManager ()->flush ();
			} catch ( Exception $e ) {
				$error ++;
			}
		}
		return $error;
	}
	
	public function manageCatalogue(array $data) {
		$c = new HdCatalogue ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $data ['ID'] );
		try {
			(isset ( $data ['code'] )) ? $c->setCode ( $data ['code'] ) : '';
			(isset ( $data ['name'] )) ? $c->setName ( $data ['name'] ) : '';
			(isset ( $data ['description'] )) ? $c->setDescription ( $data ['description'] ) : '';
			(isset ( $data ['img'] )) ? $c->setImg ( $data ['img'] ) : '';
			(isset ( $data ['icon'] )) ? $c->setIcon ( $data ['icon'] ) : '';
			(isset ( $data ['ordershow'] )) ? $c->setOrdershow ( $data ['ordershow'] ) : '';
			(isset ( $data ['isactive'] )) ? $c->setIsactive ( $data ['isactive'] ) : '';
			(isset ( $data ['isshowincatalogue'] )) ? $c->setIsshowincatalogue ( $data ['isshowincatalogue'] ) : '';
			(isset ( $data ['isvisibleclient'] )) ? $c->setIsvisibleclient ( $data ['isvisibleclient'] ) : '';
			(isset ( $data ['isvisibleinterne'] )) ? $c->setIsvisibleinterne ( $data ['isvisibleinterne'] ) : '';
			(isset ( $data ['typeshow'] )) ? $c->setTypeshow ( $data ['typeshow'] ) : '';
			
			if (isset ( $data ['parent'] )) {
				$c->setIdparent ( $data ['parent'] );
			} else {
				$c->setIdparent ( null );
			}
			
			$this->getEntityManager ()->persist ( $c );
			$this->getEntityManager ()->flush ();
			$tools_id = $c->getId ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		return $tools_id;
	}

	public function manageCatalogueProduct(array $data) {
		$c = new HdCatProduct ();
		if (isset ( $data ['ID'] ) && $data ['ID'] > 0)
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatProduct', $data ['ID'] );
		try {
			(isset ( $data ['idfkproduct'] )) ? $c->setIdfkproduct ( $data ['idfkproduct'] ) : '';
			(isset ( $data ['idfkcat'] )) ? $c->setIdfkcat ( $data ['idfkcat'] ) : '';
			
			$this->getEntityManager ()->persist ( $c );
			$this->getEntityManager ()->flush ();
			$tools_id = $c->getId ();
		} catch ( Exception $e ) {
			$tools_id = null;
		}
		return $tools_id;
	}
	public function getNbProductsByCat($id) {
		$nbProducts = $nbCat = 0;
		if ($id > 0) {
			// new HdCatProduct();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(d.id) as T' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->where ( 'd.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nbProducts = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
			//
			new HdCatalogue ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(d.id) as P' )->from ( 'Admin\Entity\HdCatalogue', 'd' )->where ( 'd.idparent = :idparent' )->setParameter ( 'idparent', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nbCat = ($results [0] ['P'] > 0) ? $results [0] ['P'] : 0;
			}
		}
		return array (
				'NB_PRD' => $nbProducts,
				'NB_CAT' => $nbCat 
		);
	}
	public function RECURSIVE_FILE_ARIAN_CATALOGUE($id) {
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $id );
		// $f=NEW HdCatalogue();
		if ($f->getIdparent () == null) {
			return '<li><a style="cursor: pointer;" onclick="GET_CATALOGUE_PRODUIT(' . $id . ');">' . $f->getName () . '</a> <i class="fa fa-angle-right"></i></li>';
		}
		
		$html = $this->RECURSIVE_FILE_ARIAN_CATALOGUE ( $f->getIdparent ()->getId () ) . '<li><a style="cursor: pointer;" onclick="GET_CATALOGUE_PRODUIT(' . $id . ');">' . $f->getName () . '</a> <i class="fa fa-angle-right"></i></li>';
		
		return $html;
	}
	public function getHdCatProduct($idfkproduct, $idfkcat) {
		$nb = 0;
		if ($idfkproduct > 0 && $idfkcat > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(d.id) as NB' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->where ( 'd.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idfkproduct )->andWhere ( 'd.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idfkcat );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nb = ($results [0] ['NB'] > 0) ? $results [0] ['NB'] : 0;
			}
		}
		return $nb;
	}
	public function getNbCataloguesByProduct($id) {
		$nbCat = 0;
		if ($id > 0) {
			// new HdCatProduct();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'COUNT(d.id) as T' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->where ( 'd.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $id );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$nbCat = ($results [0] ['T'] > 0) ? $results [0] ['T'] : 0;
			}
		}
		return $nbCat;
	}
	public function deleteHdCatProduct($idfkproduct) {
		$r = 0;
		if ($idfkproduct > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'd' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->where ( 'd.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idfkproduct );
			$results = $qb->getQuery ()->getResult ();
			$error = 0;
			if (count ( $results ) > 0) {
				foreach ( $results as $row ) {
					try {
						$this->getEntityManager ()->remove ( $row );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
			if ($error == 0) {
				$r = 1;
			}
		}
		return $r;
	}
	public function getListIdsCatsProduct($idfkproduct) {
		$listArray = array ();
		if ($idfkproduct > 0) {
			// new HdCatProduct();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'd' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->where ( 'd.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idfkproduct );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $cp ) {
					// $cp=new HdCatProduct();
					$listArray [] = $cp->getIdfkcat ()->getId ();
				}
			}
		}
		return $listArray;
	}
	public function getProductsByCatalogue($idCat) {
		$TAB_PRODUCTS = array ();
		if ($idCat > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'd' )->from ( 'Admin\Entity\HdCatProduct', 'd' )->andWhere ( 'd.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idCat );
			$list_produits = $qb->getQuery ()->getResult ();
			$TAB_PRODUCTS = array ();
			if (count ( $list_produits ) > 0) {
				foreach ( $list_produits as $p ) {
					$TAB_PRODUCTS [] = array (
							'product_id' => $p->getIdfkproduct ()->getIdproduct (),
							'product_name' => $p->getIdfkproduct ()->getNameproduct () 
					);
				}
			}
		}
		return $TAB_PRODUCTS;
	}
	public function categoryChild($id) {}
	public function get_catalogues_products() {}
	public function RECURSIVE_TAB_EXPORT_CATALOGUE($id,$iCell) {
	
		$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $id );
	
		if ($c->getIdparent() == null) {
			return $iCell;
		}
	
		$iCell++;
		return $this->RECURSIVE_TAB_EXPORT_CATALOGUE ( $c->getIdparent()->getId(),$iCell );
	}
	
	public function HAS_A_CHILDRENS($id) {}
	
	public function RECURSIVE_CHILDS_CATALOGUE($id) {}
	public function buildChildsArray($c) {}
	public function buildTree(array $elements, $parentId = 0) {
		$branch = array();
	
		foreach ($elements as $element) {
			if ($element['parent_id'] == $parentId) {
				$children = $this->buildTree($elements, $element['id']);
				if ($children) {
					$element['children'] = $children;
				}
				$branch[] = $element;
			}
		}
	
		return $branch;
	}
	
	public function parseTree($tree, $root = null) {
		$return = array();
		# Traverse the tree and search for direct children of the root
		foreach($tree as $child => $parent) {
			# A direct child is found
			if($parent == $root) {
				# Remove item from tree (we don't need to traverse this again)
				unset($tree[$child]);
				# Append the child into result array and parse its children
				$return[] = array(
				'name' => $child,
				'children' => $this->parseTree($tree, $child)
				);
			}
		}
		return empty($return) ? null : $return;
	}
	
	public function printTree($tree) {}
	public function printTreeRowXls($tree,$i=2) {}
	public function buildTreeChildsCats(array $childrens, $root_parent_id = 0) {}
	
	public function RECURSIVE_CHEMIN_CATALOGUE($id) {
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $id );
		// $f=NEW HdCatalogue();
		if ($f->getIdparent () == null) {
			return $f->getName () . ' > ';
		}
	
		$html = $this->RECURSIVE_CHEMIN_CATALOGUE ( $f->getIdparent ()->getId () ) . $f->getName () . ' > ';
	
		return $html;
	}
	public function RECURSIVE_CHEMIN_FAMILY($id) {
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $id );
	
		if ($f->getIdparentfamily () == null) {
			return $f->getNamefamily (). ' > ';
		}
	
		$html = $this->RECURSIVE_CHEMIN_FAMILY ( $f->getIdparentfamily ()->getIdfamily () ) . $f->getNamefamily (). ' > ';
	
		return $html;
	}
	public function getFileArianProductHtml($idProduit){
	    $htmlFileArian='';
	    if ($idProduit>0) {
	        $idCatalogue=0;
	        $qb = $this->getEntityManager ()->createQueryBuilder ();
	        $qb->select ( 'p' )->from ( 'Admin\Entity\HdCatProduct', 'p' )
	        ->where ( 'p.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduit );
	        $rs = $qb->getQuery ()->getResult ();
	        if (count($rs)>0){
	            $idCatalogue=$rs[0]->getIdfkcat()->getId();
	        }
	        if ($idCatalogue>0){
	            $produit = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
	            $htmlFileArian = $this->RECURSIVE_CHEMIN_CATALOGUE( $idCatalogue ).' '.$produit->getNameproduct();
	        }
	    }
	    return $htmlFileArian;
	}
}
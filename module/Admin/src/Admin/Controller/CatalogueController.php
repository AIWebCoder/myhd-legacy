<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\ViewModel;
use Admin\Entity\RfqFamily;
use Admin\Entity\RfqFamilyProduct;
use Admin\Entity\RfqProduct;
use Zend\View\Model\JsonModel;
use Admin\Entity\HdLineTg;
use Admin\Entity\HdTechnicalGroups;
use Admin\Entity\RfqProductElement;
use Admin\Entity\RfqProductElementPaper;
use Admin\Entity\RfqPaper;
use Admin\Entity\RfqProductConfigQuantity;
use Admin\Entity\RfqPage;
use Admin\Entity\HdCodeTg;
use Admin\Entity\RfqProductQuantity;
use Admin\Entity\RfqFormat;
use Admin\Entity\RfqPrint;
use Admin\Entity\RfqProductElementFormat;
use Admin\Entity\RfqProductElementPrint;
use Admin\Entity\RfqProductElementPage;
use Admin\Entity\HdQuote;
use Admin\Entity\HdElementsQuote;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdCatalogue;
use Admin\Entity\HdCatProduct;

class CatalogueController extends AbstractActionController {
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
		// $catalogue_tools = $this->CatalogueTools ();
		// $families = $catalogue_tools->get_families ();
		// $htmltriFamilies = $catalogue_tools->FAMILIES_SELECT ( 0, 0, $families );
		// echo $htmltriFamilies;
		/*
		 * if (count ( $families)>0){
		 * foreach ($families as $f){
		 * $p = $catalogue_tools->RECURSIVE_FAMILIES_SELECT($f['family_id']);
		 * echo $p.'<br>';
		 * }
		 * }
		 */
		$logFile = 'public/log/controller_catalogue_log.log';
		ini_set ( 'error_log', $logFile );
		error_log ( '+++++++++++++++ START FORM CATALAOGUE +++++++++++++++' );
		$authenticationService = new AuthenticationService ();
		$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
		$loggedUser = $authenticationService->getIdentity ();
		// error_log(print_r($loggedUser->getRankuser (),true));
		// Produits best sellers
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.isbestsellersproduct = 1' )->andWhere ( 'p.enabledproduct = 1' );
		$list_products_best = $qb->getQuery ()->getResult ();
		
		// var_dump($htmltriFamilies['TAB_TRI']);
		// die();
		// $f = new RfqFamily ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' )->
		// ->where ( 'p.idparentfamily IS NULL' )
		andWhere ( 'p.enabledfamily = 1' )->orderBy ( 'p.namefamily', 'ASC' );
		$list = $qb->getQuery ()->getResult ();
		$htmltriFamilies = '';
		$families = array ();
		if (count ( $list ) > 0) {
			foreach ( $list as $f ) {
				// new RfqProduct ();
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
				// var_dump($TAB_PRODUCTS);
				// $f=new RfqFamily();
				$families [] = array (
						'parent_id' => ($f->getIdparentfamily () != null) ? $f->getIdparentfamily ()->getIdfamily () : 0,
						'family_id' => $f->getIdfamily (),
						'name_family' => $f->getNamefamily (),
						'img_family' => base64_decode ( $f->getImagepathfamily () ),
						'products' => $TAB_PRODUCTS 
				);
			}
		}
		if (count ( $families ) > 0) {
			$catalogue_tools = $this->CatalogueTools ();
			// $htmltriFamilies = $catalogue_tools->show_families_hirarchies ( 0, 0, $families, 'CATALOGUE' );
		}
		
		// var_dump($htmltriFamilies);die();
		
		return new ViewModel ( array (
				'list_products_best' => $list_products_best,
				'htmltriFamilies' => $htmltriFamilies 
		) );
	}

	/*
		* public function afficher_menu($parent, $niveau, $array) {
		* $html = "";
		* $niveau_precedent = 0;
		*
		* if (! $niveau && ! $niveau_precedent)
		* $html .= "";
		* foreach ( $array as $noeud ) {
		*
		* if ($parent == $noeud ['parent_id']) {
		* if ($niveau_precedent < $niveau)
		* $html .= "<ol class='dd-list'>";
		* //
		* $html .= "<li class='dd-item' data-id='" . $noeud ['family_id'] . "'><div class='dd-handle'><img style='display: inline;' class='img-responsive' width='50px' src='/" . $noeud ['img_family'] . "' alt=''> " . $noeud ['name_family'] . "</div>";
		* if (count ( $noeud ['products'] ) > 0) {
		* $html .= "<ol class='dd-list'>";
		* foreach ( $noeud ['products'] as $T ) {
		* $html .= "<li class='dd-item' data-id='" . $T ['product_id'] . "'><div style='height: 30px !important;border-color:#fdc300;color: #1d1600;' class='dd-handle'><a style='color:#1d1600;' href='/edit_devis/0'><i class='fa fa-dot-circle-o'></i> " . $T ['product_name'] . "(" . $T ['product_id'] . ")</a></div></li>";
		* }
		* $html .= "</ol>";
		* }
		* $niveau_precedent = $niveau;
		*
		* $html .= self::afficher_menu ( $noeud ['family_id'], ($niveau + 1), $array );
		* }
		* }
		*
		* if (($niveau_precedent == $niveau) && ($niveau_precedent != 0))
		* $html .= "</ol>\n</li>\n";
		* else if ($niveau_precedent == $niveau)
		* $html .= "</li>";
		* else
		* $html .= "</li>";
		*
		* return $html;
		* }
	*/

	public function formproductAction() {
		$idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$p = null;
		$listIdsCats=array();
		$pathImg = '';
		$htmltriFamilies = '';
		if ($idProduit > 0) {
			$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduit );
			
			$catalogue_tools = $this->CatalogueTools ();
			$families = $catalogue_tools->get_families ();
			
			$idSelected = 0;
			if ($p->getIdfkfamily () != null) {
				$idSelected = $p->getIdfkfamily ()->getIdfamily ();
			}
			
			if ($p->getImagepathproduct () != '') {
				$pathImg = base64_decode ( $p->getImagepathproduct () );
			}
			
			$htmltriFamilies = $catalogue_tools->show_families_hirarchies ( 0, 0, $families, 'PRODUIT', $idSelected );
			
			$listIdsCats=$catalogue_tools->getListIdsCatsProduct($idProduit);
			//var_dump($listIdsCats);
			//exit();
		}
		return new ViewModel ( array (
			'p' => $p,
			'pathImg' => $pathImg,
			'htmltriFamilies' => $htmltriFamilies,
			'listIdsCats' => $listIdsCats,
		) );
	}

	public function formproductprocessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_product = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			//var_dump ( $data_posted );
			//error_log(print_r($data_posted,true));
			// var_dump($data_files);
			//die ();
			$idProduct = $data_posted ["ID_PRODUCT"];
			
			$idFamily = (isset ( $data_posted ["RADIO_FAMILY_PRODUCT"] )) ? $data_posted ["RADIO_FAMILY_PRODUCT"] : 0;
			
			$family = null;
			if ($idFamily > 0) {
				$family = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $idFamily );
			}
			
			$isGenericProduct=(isset ( $data_posted ["IS_GENERIC_PRODUCT"] )) ? $data_posted ["IS_GENERIC_PRODUCT"] : 0;
			
			$data_product = array (
					"ID" => $idProduct,
					"NAME_PRODUCT" => (isset ( $data_posted ["NAME_PRODUCT"] )) ? $data_posted ["NAME_PRODUCT"] : Null,
					"NUMORDER_PRODUCT" => (isset ( $data_posted ["NUMORDER_PRODUCT"] )) ? $data_posted ["NUMORDER_PRODUCT"] : Null,
					"CODE_PRODUCT" => (isset ( $data_posted ["CODE_PRODUCT"] )) ? $data_posted ["CODE_PRODUCT"] : Null,
					"DELAI_PRODUCT" => (isset ( $data_posted ["DELAI_PRODUCT"] )) ? $data_posted ["DELAI_PRODUCT"] : Null,
					"ACTIVE_PRODUCT" => (isset ( $data_posted ["ACTIVE_PRODUCT"] )) ? $data_posted ["ACTIVE_PRODUCT"] : 0,
					"TOPVENTE_PRODUCT" => (isset ( $data_posted ["TOPVENTE_PRODUCT"] )) ? $data_posted ["TOPVENTE_PRODUCT"] : 0,
					"TYPE_PRODUCT" => (isset ( $data_posted ["TYPE_PRODUCT"] )) ? $data_posted ["TYPE_PRODUCT"] : Null,
					"DESC_PRODUCT" => (isset ( $data_posted ["DESC_PRODUCT"] )) ? $data_posted ["DESC_PRODUCT"] : Null,
					"PRICE_MODEL_PRODUCT" => (isset ( $data_posted ["PRICE_MODEL_PRODUCT"] )) ? $data_posted ["PRICE_MODEL_PRODUCT"] : Null,
					"MANAGE_FORMAT_OUVERT_PRODUCT" => (isset ( $data_posted ["MANAGE_FORMAT_OUVERT_PRODUCT"] )) ? $data_posted ["MANAGE_FORMAT_OUVERT_PRODUCT"] : 0,
					"MANAGE_NBPLI_PRODUCT" => (isset ( $data_posted ["MANAGE_NBPLI_PRODUCT"] )) ? $data_posted ["MANAGE_NBPLI_PRODUCT"] : 0,
					"MANAGE_RAINAGE_PRODUCT" => (isset ( $data_posted ["MANAGE_RAINAGE_PRODUCT"] )) ? $data_posted ["MANAGE_RAINAGE_PRODUCT"] : 0,
					"IS_ACTIVE_NBMODEL_PRODUCT" => (isset ( $data_posted ["IS_ACTIVE_NBMODEL_PRODUCT"] )) ? $data_posted ["IS_ACTIVE_NBMODEL_PRODUCT"] : 0,
					"DETAILS_PAO_PRODUCT" => (isset ( $data_posted ["DETAILS_PAO_PRODUCT"] )) ? $data_posted ["DETAILS_PAO_PRODUCT"] : Null,
					"IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE" => (isset ( $data_posted ["IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE"] )) ? $data_posted ["IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE"] : 0,
					"IS_SHOW_AUTRE_FININTION" => (isset ( $data_posted ["IS_SHOW_AUTRE_FININTION"] )) ? $data_posted ["IS_SHOW_AUTRE_FININTION"] : 0,
					"IS_GENERIC" => $isGenericProduct,
					"FAMILY_PRODUCT" => $family 
			);
			// var_dump ( $data_product );
			// die ();
			$tools_id_product = $catalogue_tools->manageProduct ( $data_product );
			
			if ($tools_id_product > 0) {
				
				//Supprimer tous les catalogues de ce produit
				$catalogue_tools->deleteHdCatProduct($tools_id_product);
				//Association des catalogues
				if (isset($data_posted['CATALOGUES']) && !empty($data_posted['CATALOGUES'])){
					$list=$data_posted['CATALOGUES'];
					if (count($list)>0){
						foreach ($list as $idCat){
							$nbRows=$catalogue_tools->getHdCatProduct($tools_id_product,$idCat);
							//Pour ne pas avoir des doublons
							if ($nbRows==0){
								$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $idCat );
								$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $tools_id_product );
								// new HdCatProduct();
								$data = array (
										'ID' => 0,
										'idfkproduct' => $p,
										'idfkcat' => $c
								);
								$tools_id_cat_p = $catalogue_tools->manageCatalogueProduct ( $data );
							}
						}
					}
				}
				
				// TRAITEMENT D'IMAGE
				$data_files = $request->getFiles ()->toArray ();
				if (count ( $data_files ) > 0) {
					$file_name = $data_files ['UPLOADED_FILES'] ['name'];
					
					$config = $this->getServiceLocator ()->get ( 'config' );
					$uploadPath = $config ['module_config'] ['img_catalogue_location'];
					$_destinationPath = $uploadPath . '/produits/';
					if (! file_exists ( 'public/' . $_destinationPath )) {
						if (! mkdir ( 'public/' . $_destinationPath, 0777, true )) {
							error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
						}
					}
					
					$path_img = $_destinationPath . $file_name;
					
					$path_img_to_move = 'public/' . $_destinationPath . $file_name;
					
					// error_log('PATH AVANT COPY => '.$path_img);
					
					$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
					$newNameImg = 'IMG_P_' . $tools_id_product . '_' . $file_name;
					
					$pathRootNewName = $_destinationPath . $newNameImg;
					
					if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_img_to_move )) {
						// error_log('PATH AVANT COPY => '.$path_img);
						// die();
						if (rename ( $path_img_to_move, 'public/' . $pathRootNewName )) {
							// error_log('PATH APRES COPY => '.$pathRootNewName);
							$data_product = array (
									"ID" => $tools_id_product,
									"IMG_PRODUCT" => base64_encode ( $pathRootNewName ) 
							);
							// var_dump($data_product);
							$tools_id = $catalogue_tools->manageProduct ( $data_product );
						}
					}
				}
				
				$success = true;
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id_product 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function duplicateProductProcessingAction() {
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$catalogue_tools = $this->CatalogueTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_product = 0;
		
		if ($idProduct > 0) {
			$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduct );
			if ($p != null) {
				// $p=new RfqProduct();
				$data_product = array (
						"ID" => 0,
						"NAME_PRODUCT" => $p->getNameproduct (),
						"NUMORDER_PRODUCT" => $p->getNumorderproduct (),
						"CODE_PRODUCT" => $p->getCodeproduct (),
						"DELAI_PRODUCT" => $p->getDelai (),
						"ACTIVE_PRODUCT" => $p->getEnabledproduct (),
						"TOPVENTE_PRODUCT" => $p->getIsbestsellersproduct (),
						"TYPE_PRODUCT" => $p->getTypeproduct (),
						"DESC_PRODUCT" => $p->getDescproduct (),
						"PRICE_MODEL_PRODUCT" => $p->getPricemodel (),
						"MANAGE_FORMAT_OUVERT_PRODUCT" => $p->getManageformatouvert (),
						"MANAGE_NBPLI_PRODUCT" => $p->getIsupdatenbpli (),
						"MANAGE_RAINAGE_PRODUCT" => $p->getGestionrainage (),
						"IS_ACTIVE_NBMODEL_PRODUCT" => $p->getIsactivenbmodel (),
						"DETAILS_PAO_PRODUCT" => $p->getDetailspaoproduct (),
						"IS_SHOW_AUTRE_ASSEMBLAGE_FACONNAGE" => $p->getIsshowautreassemblagefaconnange (),
						"IS_SHOW_AUTRE_FININTION" => $p->getIsshowautrefinition (),
						"IMG_PRODUCT" => $p->getImagepathproduct (),
						"FAMILY_PRODUCT" => $p->getIdfkfamily () 
				);
				$tools_id_product = $catalogue_tools->manageProduct ( $data_product );
				if ($tools_id_product > 0) {
					// mettre a jour la copie du produit
					$data_product = array (
							"ID" => $tools_id_product,
							"NAME_PRODUCT" => 'Copie' . '_' . $tools_id_product . '_' . $p->getNameproduct (),
							"CODE_PRODUCT" => $p->getCodeproduct () . '_' . $tools_id_product 
					);
					$r_id = $catalogue_tools->manageProduct ( $data_product );
					
					$product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $tools_id_product );
					// Ajout global tg HdLineTg
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							't' 
					) )->from ( 'Admin\Entity\HdLineTg', 't' )->where ( 't.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduct );
					$rstg = $qb->getQuery ()->getResult ();
					// error_log(print_r(count ( $rstg ),true));
					if (count ( $rstg ) > 0) {
						foreach ( $rstg as $line ) {
							// $line=new HdLineTg();
							$data_line = array (
									'ID' => 0,
									'CODE' => $line->getCode (),
									'ISDEFAULTVALUE' => $line->getIsdefaultvalue (),
									'IDFKELEMENT' => null,
									'IDFKPRODUCT' => $tools_id_product,
									'IDFKTG' => $line->getIdfktg (),
									'ORDRE_SHOW' => $line->getOrdreshow () 
							);
							
							$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
						}
					}
					
					// die();
					// Ajout des éléments
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'e' 
					) )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idfkrfqproduct = :idfkrfqproduct' )->setParameter ( 'idfkrfqproduct', $idProduct );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $e ) {
							// $e=new RfqProductElement();
							$idElement = $e->getIdproductelement ();
							$data = array (
									"idproductelement" => 0,
									"numelem" => $e->getNumelem (),
									"elementcode" => $e->getElementcode (),
									"visibleelement" => $e->getVisibleelement (),
									"titleelement" => $e->getTitleelement (),
									"isactivenbpage" => $e->getIsactivenbpage (),
									"idfkrfqproduct" => $product 
							);
							$tools_id_el = $catalogue_tools->manageElement ( $data );
							
							if ($tools_id_el > 0) {
								$element = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $tools_id_el );
								
								// Ajout des papiers
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( array (
										't' 
								) )->from ( 'Admin\Entity\RfqProductElementPaper', 't' )->where ( 't.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElement );
								$rsconfigpaper = $qb->getQuery ()->getResult ();
								if (count ( $rsconfigpaper ) > 0) {
									foreach ( $rsconfigpaper as $line ) {
										// $line=new RfqProductElementPaper();
										$data_line = array (
												'ID' => 0,
												'selected' => $line->getSelected (),
												'displaytype' => $line->getDisplaytype (),
												'enabled' => $line->getEnabled (),
												'orderconfigpaper' => $line->getOrderconfigpaper (),
												'idfkrfqpaper' => $line->getIdfkrfqpaper (),
												'idfkproductelement' => $element 
										);
										$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
									}
								}
								// Ajout des groupe technique configs
								$qb = $this->getEntityManager ()->createQueryBuilder ();
								$qb->select ( array (
										't' 
								) )->from ( 'Admin\Entity\HdLineTg', 't' )->where ( 't.idfkelement = :idfkelement' )->setParameter ( 'idfkelement', $idElement );
								$rstg = $qb->getQuery ()->getResult ();
								if (count ( $rstg ) > 0) {
									foreach ( $rstg as $line ) {
										// $line=new HdLineTg();
										$data_line = array (
												'ID' => 0,
												'CODE' => $line->getCode (),
												'ISDEFAULTVALUE' => $line->getIsdefaultvalue (),
												'IDFKELEMENT' => $tools_id_el,
												'IDFKPRODUCT' => null,
												'IDFKTG' => $line->getIdfktg (),
												'ORDRE_SHOW' => $line->getOrdreshow () 
										);
										$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
									}
								}
							}
						}
					}
					
					$success = true;
				}
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id_product 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	/**
	 * DATATABLE CONFIGURATION OPTIONS GLOBAL
	 */
	public function sourceDatatableConfiguredOptionsProductAction() {
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> quantité HD_QTE
		 * $type = 2 ==> emballage HD_G_EMBALLAGE
		 * $type = 3 ==> Assemblage HD_G_ASSEMBLAGE
		 * $type = 4 ==> Modèle HD_G_MODEL
		 * $type = 5 ==> Transport HD_G_TRANSPORT
		 * $type = 12 ==> Transport HD_G_FINITION
		*/
		$code = 'HD_QTE';
		$param = 0;

		if ($type == 2) {
			$code = 'HD_G_EMBALLAGE';
			$param = 7;
		} elseif ($type == 3) {
			$code = 'HD_G_ASSEMBLAGE';
			$param = 8;
		} elseif ($type == 4) {
			$code = 'HD_G_MODEL';
			$param = 9;
		} elseif ($type == 5) {
			$code = 'HD_G_TRANSPORT';
			$param = 10;
		} elseif ($type == 12) {
			$code = 'HD_G_FINITION';
			$param = 12;
		} elseif ($type == 13) {
			$code = 'HD_PAO';
			$param = 13;
		}

		$catalogue_tools = $this->CatalogueTools ();
		$results = $catalogue_tools->getLinesTechnicalGroups ( $idProduct, $code, 0 );
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $q ) {
				// $q=new HdLineTg();
				$tabvalues = array ();
				// <th>Ordre</th>
				if ($code != 'HD_QTE') {
					$tabvalues [] = '<a style="cursor:pointer;color:#3598dc;" data-toggle="tooltip" title="Cliquer pour editer l\'ordre d\'affichage" onclick="GET_MODAL_UPDATE_ORDER(' . $q->getId () . ',' . $param . ')">' . (($q->getOrdreshow () > 0) ? $q->getOrdreshow () : 0) . ' <i class="fa fa-pencil"></i></a>';
				}
				// <th>Quantité</th>
				$valeur = '';
				if ($q->getIdfktg () != null) {
					$valeur = $q->getIdfktg ()->getValeur ();
				}
				$typeActionDefault = "'DEFAULT'";
				$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS(' . $q->getId () . ',' . $typeActionDefault . ',' . $type . ')" data-toggle="tooltip" title="Choisir comme valeur par défaut" class="btn btn-xs blue"><i class="fa fa-check-square-o"></i></a>';
				
				$defaultValue = $requiredValue = $btn_required = '';
				if ($q->getIsdefaultvalue () == 1) {
					$typeActionDefault = "'NOT_DEFAULT'";
					$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS(' . $q->getId () . ',' . $typeActionDefault . ',' . $type . ')" data-toggle="tooltip" title="Déselectionner la valeur par défaut" class="btn btn-xs red"><i class="fa fa-times"></i></a>';
					$defaultValue = '<span class="badge badge-success"><i class="fa fa-check-square-o"></i> Valeur sélectionné par défaut</span>';
					
					if (in_array ( $type, array ( 3, 12 ))) {
						$typeActionRequired = "'REQUIRED'";
						$btn_required = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS(' . $q->getId () . ',' . $typeActionRequired . ',' . $type . ')" data-toggle="tooltip" title="Choisir comme valeur obligatoire" class="btn btn-xs yellow"><i class="fa fa-lock"></i></a>';
						
						if ($q->getIsrequiredvalue () == 1) {
							$typeActionRequired = "'NOT_REQUIRED'";
							$btn_required = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS(' . $q->getId () . ',' . $typeActionRequired . ',' . $type . ')" data-toggle="tooltip" title="Mettre la valuer non obligatoire" class="btn btn-xs blue"><i class="fa fa-unlock"></i></a>';
							$requiredValue = '<span class="badge badge-primary"><i class="fa fa-lock"></i> Valeur obligatoire</span>';
						}
					}
				}
				$tabvalues [] = $valeur . ' ' . $defaultValue . ' ' . $requiredValue;
				// Action
				$typeActionDelete = "'DELETE'";
				$btn_delete = '<button type="button" onclick="ACTIONS_OPTIONS(' . $q->getId () . ',' . $typeActionDelete . ',' . $type . ')" data-toggle="tooltip" title="Supprimer la ligne" class="btn btn-xs red"><i class="fa fa-trash-o"></i></button>';
				
				$tabvalues [] = $btn_edit . $btn_delete . $btn_required;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function listoptionsproductAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> quantité HD_QTE
		 * $type = 2 ==> emballage HD_G_EMBALLAGE
		 * $type = 3 ==> Assemblage HD_G_ASSEMBLAGE
		 * $type = 4 ==> Modèle HD_G_MODEL
		 * $type = 5 ==> Transport HD_G_TRANSPORT
		 * $type = 12 ==> Transport HD_G_FINITION
		 * $type = 13 ==> Transport HD_PAO
		 */
		$label = 'options';
		if ($type == 1) {
			$label = 'quantités';
		} elseif ($type == 2) {
			$label = 'type d\'emballages';
		} elseif ($type == 3) {
			$label = 'assemblages';
		} elseif ($type == 4) {
			$label = 'modèles';
		} elseif ($type == 5) {
			$label = 'transport';
		} elseif ($type == 12) {
			$label = 'finitions';
		} elseif ($type == 13) {
			$label = 'types de fichier PAO';
		}
		
		$viewModel = new ViewModel ( array (
				'type' => $type,
				'label' => $label 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	public function sourceDatatableAllOptionsAction() {
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> quantité HD_QTE
		 * $type = 2 ==> emballage HD_G_EMBALLAGE
		 * $type = 3 ==> Assemblage HD_G_ASSEMBLAGE
		 * $type = 4 ==> Modèle HD_G_MODEL
		 * $type = 5 ==> Transport HD_G_TRANSPORT
		 * $type = 12 ==> Transport HD_G_FINITION
		 * $type = 13 ==> Transport HD_PAO
		 */
		$code = 'HD_QTE';
		if ($type == 2) {
			$code = 'HD_G_EMBALLAGE';
		} elseif ($type == 3) {
			$code = 'HD_G_ASSEMBLAGE';
		} elseif ($type == 4) {
			$code = 'HD_G_MODEL';
		} elseif ($type == 5) {
			$code = 'HD_G_TRANSPORT';
		} elseif ($type == 12) {
			$code = 'HD_G_FINITION';
		} elseif ($type == 13) {
			$code = 'HD_PAO';
		}
		
		$catalogue_tools = $this->CatalogueTools ();
		$results = $catalogue_tools->getTechnicalGroupByCode ( $code );
		
		$TAB_CONFIGURED = array ();
		if ($idProduct > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduct )->andWhere ( 'q.code = :code' )->setParameter ( 'code', $code );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $l ) {
					// $l=new HdLineTg();
					if ($l->getIdfktg () != null) {
						$TAB_CONFIGURED [] = $l->getIdfktg ()->getId ();
					}
				}
			}
		}
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $q ) {
				// $q=new HdTechnicalGroups();
				$tabvalues = array ();
				// <th></th>
				$checkbox = '<i class="fa fa-check-square-o"></i>';
				if (! in_array ( $q->getId (), $TAB_CONFIGURED )) {
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $q->getId () . '" />';
				}
				$tabvalues [] = $checkbox;
				// <th>Code valeur</th>
				$tabvalues [] = $q->getCodevaleur ();
				// <th>Quantité</th>
				$tabvalues [] = $q->getValeur ();
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function addConfigsOptionsProductAction() {
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idE' );
		
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['SELECTION'] ) > 0) {
				foreach ( $data_posted ['SELECTION'] as $id ) {
					$tg = $this->getEntityManager ()->find ( 'Admin\Entity\HdTechnicalGroups', $id );
					if ($tg != null) {
						$data_line = array (
								'ID' => 0,
								'CODE' => $tg->getCode (),
								'ISDEFAULTVALUE' => 0,
								'IDFKELEMENT' => ($idElement > 0) ? $idElement : null,
								'IDFKPRODUCT' => ($idProduct > 0) ? $idProduct : null,
								'IDFKTG' => $tg,
								'ORDRE_SHOW' => ($tg->getCode () == 'HD_QTE') ? $tg->getValeur () : '' 
						);
						// var_dump ( $data_line );
						// die ();
						$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
						if ($tools_id < 1) {
							$error ++;
						}
					}
				}
			}
		}
		// Succès global
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	
	public function manageActionsConfigsOptionsProductAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$type_options = $data_posted ['TYPE_OPTION'];
			$code = 'HD_QTE';
			if ($type_options == 2) {
				$code = 'HD_G_EMBALLAGE';
			} elseif ($type_options == 3) {
				$code = 'HD_G_ASSEMBLAGE';
			} elseif ($type_options == 4) {
				$code = 'HD_G_MODEL';
			} elseif ($type_options == 5) {
				$code = 'HD_G_TRANSPORT';
			} elseif ($type_options == 12) {
				$code = 'HD_G_FINITION';
			} elseif ($type_options == 13) {
				$code = 'HD_PAO';
			}
			/**
			 * $type_options = 1 ==> quantité HD_QTE
			 * $type_options = 2 ==> emballage HD_G_EMBALLAGE
			 * $type_options = 3 ==> Assemblage HD_G_ASSEMBLAGE
			 * $type_options = 4 ==> Modèle HD_G_MODEL
			 * $type_options = 12 ==> HD_G_FINITION
			 * $type_options = 13 ==> HD_PAO
			 */
			$type = $data_posted ['TYPE_ACTION'];
			$idProduct = $data_posted ['ID_PRODUIT'];
			$idLineTg = $data_posted ['ID_LINE_TG'];
			// var_dump ( $data_posted );
			// die ();
			if ($idProduct > 0 && $idLineTg > 0) {
				
				if ($type == 'DEFAULT') {
					
					// Cas d'une seule valeur par defaut tous sauf emballage
					if ($type_options != 2 && $type_options != 3 && $type_options != 12) {
						// Ignorer ancien valeur par défault
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q.id' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $idProduct )->andWhere ( 'q.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'q.isdefaultvalue = 1' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							foreach ( $rs as $l ) {
								$data_line = array (
										'ID' => $l ['id'],
										'ISDEFAULTVALUE' => 0 
								);
								$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
							}
						}
					}
					//
					
					$data_line = array (
							'ID' => $idLineTg,
							'ISDEFAULTVALUE' => 1 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else if ($type == 'DELETE') {
					// new HdLineTg();
					$lineTg = $this->getEntityManager ()->find ( 'Admin\Entity\HdLineTg', $idLineTg );
					if ($lineTg != null) {
						try {
							$this->getEntityManager ()->remove ( $lineTg );
							$this->getEntityManager ()->flush ();
							$success = true;
						} catch ( Exception $e ) {
						}
					}
				} else if ($type == 'NOT_DEFAULT') {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'q.id' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.id = :id' )->setParameter ( 'id', $idLineTg );
					// ->andWhere ( 'q.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'q.isdefaultvalue = 1' );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $l ) {
							$data_line = array (
									'ID' => $l ['id'],
									'ISDEFAULTVALUE' => 0 
							);
							$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
							if ($tools_id > 0) {
								$success = true;
							}
						}
					}
				} else if ($type == 'REQUIRED') {
					$data_line = array (
							'ID' => $idLineTg,
							'ISREQUIREDVALUE' => 1 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else if ($type == 'NOT_REQUIRED') {
					$data_line = array (
							'ID' => $idLineTg,
							'ISREQUIREDVALUE' => 0 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		$response = array (
			'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	
	//
	public function formelementsproductAction() {
		$idProduct = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$elements = array ();
		$manageformatouvert = 0;
		if ($idProduct > 0) {
			// new RfqProductElement ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idfkrfqproduct = :idfkrfqproduct' )->setParameter ( 'idfkrfqproduct', $idProduct )->andWhere ( 'e.visibleelement = 1' );
			$elements = $qb->getQuery ()->getResult ();
			// format ouvert gestion
			// new RfqProduct();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p.manageformatouvert' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idproduct = :idproduct' )->setParameter ( 'idproduct', $idProduct )->setMaxResults ( 1 );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				$manageformatouvert = $results [0] ['manageformatouvert'];
			}
		}
		$viewModel = new ViewModel ( array (
				'elements' => $elements,
				'idProduct' => $idProduct,
				'manageformatouvert' => $manageformatouvert 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	public function sdtConfiguredOptionsElementAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> HD_FORMAT
		 * $type = 2 ==> HD_PRINT
		 * $type = 3 ==> HD_PAGE
		 * $type = 4 ==> HD_FINITION
		 * $type = 5 ==> HD_FACONNAGE
		 * $type = 6 ==> HD_FORMAT_OUVERT
		 */
		$code = 'HD_FORMAT';
		$param = 1;
		if ($type == 2) {
			$code = 'HD_PRINT';
			$param = 2;
		} elseif ($type == 3) {
			$code = 'HD_PAGE';
			$param = 3;
		} elseif ($type == 4) {
			$code = 'HD_FINITION';
			$param = 4;
		} elseif ($type == 5) {
			$code = 'HD_FACONNAGE';
			$param = 5;
		} elseif ($type == 6) {
			$code = 'HD_FORMAT_OUVERT';
			$param = 11;
		}
		$catalogue_tools = $this->CatalogueTools ();
		$results = $catalogue_tools->getLinesTechnicalGroups ( 0, $code, $idElement );
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $q ) {
				// $q=new HdLineTg();
				$tabvalues = array ();
				// <th>Ordre</th>
				$tabvalues [] = '<a style="cursor:pointer;color:#3598dc;" data-toggle="tooltip" title="Cliquer pour editer l\'ordre d\'affichage" onclick="GET_MODAL_UPDATE_ORDER(' . $q->getId () . ',' . $param . ')">' . (($q->getOrdreshow () > 0) ? $q->getOrdreshow () : 0) . ' <i class="fa fa-pencil"></i></a>';
				// <th>Valeur</th>
				$valeur = '';
				if ($q->getIdfktg () != null) {
					$valeur = $q->getIdfktg ()->getValeur ();
				}
				$typeActionDefault = "'DEFAULT'";
				$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS_ELEMENT(' . $idElement . ',' . $q->getId () . ',' . $typeActionDefault . ',' . $type . ')" data-toggle="tooltip" title="Choisir comme valeur par défaut" class="btn btn-xs blue"><i class="fa fa-check-square-o"></i></a>';
				
				$defaultValue = $requiredValue = $btn_required = '';
				if ($q->getIsdefaultvalue () == 1) {
					$typeActionDefault = "'NOT_DEFAULT'";
					$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS_ELEMENT(' . $idElement . ',' . $q->getId () . ',' . $typeActionDefault . ',' . $type . ')" data-toggle="tooltip" title="Déselectionner la valeur par défaut" class="btn btn-xs red"><i class="fa fa-times"></i></a>';
					$defaultValue = '<span class="badge badge-success"><i class="fa fa-check-square-o"></i> Valeur sélectionné par défaut</span>';
					if (in_array ( $type, array (
							4,
							5 
					) )) {
						$typeActionRequired = "'REQUIRED'";
						$btn_required = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS_ELEMENT(' . $idElement . ',' . $q->getId () . ',' . $typeActionRequired . ',' . $type . ')" data-toggle="tooltip" title="Choisir comme valeur obligatoire" class="btn btn-xs yellow"><i class="fa fa-lock"></i></a>';
						
						if ($q->getIsrequiredvalue () == 1) {
							$typeActionRequired = "'NOT_REQUIRED'";
							$btn_required = '<a style="cursor:pointer;" onclick="ACTIONS_OPTIONS_ELEMENT(' . $idElement . ',' . $q->getId () . ',' . $typeActionRequired . ',' . $type . ')" data-toggle="tooltip" title="Mettre la valuer non obligatoire" class="btn btn-xs blue"><i class="fa fa-unlock"></i></a>';
							$requiredValue = '<span class="badge badge-primary"><i class="fa fa-lock"></i> Valeur obligatoire</span>';
						}
					}
				}
				$tabvalues [] = $valeur . ' ' . $defaultValue . ' ' . $requiredValue;
				// Action
				$typeActionDelete = "'DELETE'";
				$btn_delete = '<button type="button" onclick="ACTIONS_OPTIONS_ELEMENT(' . $idElement . ',' . $q->getId () . ',' . $typeActionDelete . ',' . $type . ')" data-toggle="tooltip" title="Supprimer la valeur" class="btn btn-xs red"><i class="fa fa-trash"></i></button>';
				
				$tabvalues [] = $btn_edit . $btn_delete . $btn_required;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function listoptionselementAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> HD_FORMAT
		 * $type = 2 ==> HD_PRINT
		 * $type = 3 ==> HD_PAGE
		 * $type = 4 ==> HD_FINITION
		 * $type = 5 ==> HD_FACONNAGE
		 */
		$label = 'options';
		if ($type == 1) {
			$label = 'formats';
		} elseif ($type == 2) {
			$label = 'types d\'impressions';
		} elseif ($type == 3) {
			$label = 'pages';
		} elseif ($type == 4) {
			$label = 'finitions';
		} elseif ($type == 5) {
			$code = 'HD_FACONNAGE';
		} elseif ($type == 6) {
			$label = 'formats ouvert';
		}
		
		$viewModel = new ViewModel ( array (
				'idElement' => $idElement,
				'type' => $type,
				'label' => $label 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	// sdtAllOptionsElement
	public function sdtAllOptionsElementAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * $type = 1 ==> HD_FORMAT
		 * $type = 2 ==> HD_PRINT
		 * $type = 3 ==> HD_PAGE
		 * $type = 4 ==> HD_FINITION
		 * $type = 5 ==> HD_FACONNAGE
		 * $type = 6 ==> HD_FORMAT_OUVERT
		 */
		$code = 'HD_FORMAT';
		if ($type == 2) {
			$code = 'HD_PRINT';
		} elseif ($type == 3) {
			$code = 'HD_PAGE';
		} elseif ($type == 4) {
			$code = 'HD_FINITION';
		} elseif ($type == 5) {
			$code = 'HD_FACONNAGE';
		} elseif ($type == 6) {
			$code = 'HD_FORMAT_OUVERT';
		}
		
		$catalogue_tools = $this->CatalogueTools ();
		$results = $catalogue_tools->getTechnicalGroupByCode ( $code );
		
		$TAB_CONFIGURED = array ();
		if ($idElement > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkelement = :idfkelement' )->setParameter ( 'idfkelement', $idElement )->andWhere ( 'q.code = :code' )->setParameter ( 'code', $code );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $l ) {
					// $l=new HdLineTg();
					if ($l->getIdfktg () != null) {
						$TAB_CONFIGURED [] = $l->getIdfktg ()->getId ();
					}
				}
			}
		}
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $q ) {
				// $q=new HdTechnicalGroups();
				$tabvalues = array ();
				// <th></th>
				$checkbox = '<i class="fa fa-check-square-o"></i>';
				if (! in_array ( $q->getId (), $TAB_CONFIGURED )) {
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $q->getId () . '" />';
				}
				$tabvalues [] = $checkbox;
				// <th>Code valeur</th>
				$tabvalues [] = $q->getCodevaleur ();
				// <th>Valeur</th>
				$tabvalues [] = $q->getValeur ();
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	// sdtConfiguredPapersElement
	public function sdtConfiguredPapersElementAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$catalogue_tools = $this->CatalogueTools ();
		$results = $catalogue_tools->getLinesPapersElement ( $idElement );
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $lp ) {
				// $lp=new RfqProductElementPaper();
				if ($lp->getIdfkrfqpaper () != null) {
					if ($lp->getIdfkrfqpaper ()->getIsactifmyhd () == 1) {
						$tabvalues = array ();
						// <th>Ordre</th>
						$tabvalues [] = '<a style="cursor:pointer;color:#3598dc;" data-toggle="tooltip" title="Cliquer pour editer l\'ordre d\'affichage" onclick="GET_MODAL_UPDATE_ORDER(' . $lp->getIdproductElementPaper () . ',6)" id="ID_PAPER_ORDER_' . $lp->getIdproductElementPaper () . '">' . (($lp->getOrderconfigpaper () > 0) ? $lp->getOrderconfigpaper () : 0) . ' <i class="fa fa-pencil"></i></a>';
						// <th>Papier</th>
						$valeur = $grammage = '';
						if ($lp->getIdfkrfqpaper () != null) {
							$grammage = $lp->getIdfkrfqpaper ()->getGrammpaper () . ' g/m2 ';
							$valeur = '(' . $lp->getIdfkrfqpaper ()->getCfamPaper () . ') ' . $lp->getIdfkrfqpaper ()->getLfampaper () . ' - ' . $lp->getIdfkrfqpaper ()->getLtypePaper () . ' - ' . $lp->getIdfkrfqpaper ()->getLcoulPaper () . ' - ' . $lp->getIdfkrfqpaper ()->getCrapidePaper ();
						}
						$typeActionDefault = "'DEFAULT'";
						$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_PAPERS_ELEMENT(' . $idElement . ',' . $lp->getIdproductElementPaper () . ',' . $typeActionDefault . ')"  data-toggle="tooltip" title="Choisir comme valeur par défaut" class="btn btn-xs blue"><i class="fa fa-check-square-o"></i></a>';
						
						$defaultValue = '';
						if ($lp->getSelected () == 1) {
							$typeActionDefault = "'NOT_DEFAULT'";
							$btn_edit = '<a style="cursor:pointer;" onclick="ACTIONS_PAPERS_ELEMENT(' . $idElement . ',' . $lp->getIdproductElementPaper () . ',' . $typeActionDefault . ')"  data-toggle="tooltip" title="Déselectionner la valeur par défaut" class="btn btn-xs red"><i class="fa fa-times"></i></a>';
							$defaultValue = '<span class="badge badge-success"><i class="fa fa-check-square-o"></i> Valeur sélectionné par défaut</span>';
						}
						$tabvalues [] = $valeur . ' ' . $defaultValue;
						// Grammage
						$tabvalues [] = $grammage;
						// Action
						$typeActionDelete = "'DELETE'";
						$btn_delete = '<button type="button" onclick="ACTIONS_PAPERS_ELEMENT(' . $idElement . ',' . $lp->getIdproductElementPaper () . ',' . $typeActionDelete . ')" data-toggle="tooltip" title="Supprimer" class="btn btn-xs red"><i class="fa fa-trash"></i></button>';
						
						$tabvalues [] = $btn_edit . $btn_delete;
						
						$tabjson [] = $tabvalues;
					}
				}
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function listpapersAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$viewModel = new ViewModel ( array (
				'idElement' => $idElement 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function sdtAllPapersElementAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$TAB_CONFIGURED = array ();
		if ($idElement > 0) {
			$catalogue_tools = $this->CatalogueTools ();
			$rs = $catalogue_tools->getLinesPapersElement ( $idElement );
			if (count ( $rs ) > 0) {
				foreach ( $rs as $lp ) {
					if ($lp->getIdfkrfqpaper () != null) {
						// $lp=new RfqProductElementPaper();
						$TAB_CONFIGURED [] = $lp->getIdfkrfqpaper ()->getIdpaper ();
					}
				}
			}
		}
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqPaper', 'p' )->where ( 'p.isactifmyhd = 1' )->andWhere ( 'p.enabled = 1' )->
		// ->groupBy ( 'p.cfampaper' )
		orderBy ( 'p.cfampaper', 'ASC' );
		$results = $qb->getQuery ()->getResult ();
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $p ) {
				// $p=new RfqPaper();
				$tabvalues = array ();
				// <th></th>
				$checkbox = '<i class="fa fa-check-square-o"></i>';
				if (! in_array ( $p->getIdpaper (), $TAB_CONFIGURED )) {
					$checkbox = '<input type="checkbox" class="checkboxes" value="' . $p->getIdpaper () . '" />';
				}
				$tabvalues [] = $checkbox;
				// <th>Papier</th>
				$tabvalues [] = '(' . $p->getCfamPaper () . ') ' . $p->getLfampaper () . ' - ' . $p->getLtypePaper () . ' - ' . $p->getLcoulPaper () . ' - ' . $p->getCrapidePaper ();
				// <th>Grammage</th>
				$tabvalues [] = $p->getGrammpaper () . ' g/m2 ';
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function addConfigsPapersAction() {
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$element = null;
		// new RfqProductElement();
		if ($idElement > 0) {
			$element = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $idElement );
		}
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['SELECTION'] ) > 0) {
				foreach ( $data_posted ['SELECTION'] as $id ) {
					// new RfqPaper ();
					$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqPaper', $id );
					if ($p != null) {
						$max_order = $catalogue_tools->getMaxOrderPapersElement ( $idElement );
						// error_log($max_order++);
						$max_order = $max_order + 1;
						$data_line = array (
								'ID' => 0,
								'selected' => 0,
								'displaytype' => 1,
								'enabled' => 1,
								'orderconfigpaper' => $max_order,
								'idfkrfqpaper' => $p,
								'idfkproductelement' => $element 
						);
						// var_dump ( $data_line );
						// die ();
						$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
						if ($tools_id < 1) {
							$error ++;
						}
					}
				}
			}
		}
		// Succès global
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}

	public function manageActionsConfigsOptionsElementAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$type_options = $data_posted ['TYPE_OPTION'];
			
			$code = 'HD_FORMAT';
			if ($type_options == 2) {
				$code = 'HD_PRINT';
			} elseif ($type_options == 3) {
				$code = 'HD_PAGE';
			} elseif ($type_options == 4) {
				$code = 'HD_FINITION';
			} elseif ($type_options == 5) {
				$code = 'HD_FACONNAGE';
			} elseif ($type_options == 6) {
				$code = 'HD_FORMAT_OUVERT';
			}

			/**
			 * $type_options = 1 ==> HD_FORMAT
			 * $type_options = 2 ==> HD_PRINT
			 * $type_options = 3 ==> HD_PAGE
			 * $type_options = 4 ==> HD_FINITION
			 * $type_options = 5 ==> HD_FACONNAGE
			 * $type_options = 6 ==> HD_FORMAT_OUVERT
			*/

			$type = $data_posted ['TYPE_ACTION'];
			$idElement = $data_posted ['ID_ELEMENT'];
			$idLineTg = $data_posted ['ID_LINE_TG'];
			// var_dump ( $data_posted );
			// die ();
			if ($idElement > 0 && $idLineTg > 0) {
				
				if ($type == 'DEFAULT') {
					
					// Ignorer ancien valeur par défault
					if ($type_options != 2 && $type_options != 4 && $type_options != 5) {
						$qb = $this->getEntityManager ()->createQueryBuilder ();
						$qb->select ( 'q.id' )->from ( 'Admin\Entity\HdLineTg', 'q' )
							->where ( 'q.idfkelement = :idfkelement' )
							->setParameter ( 'idfkelement', $idElement )
							->andWhere ( 'q.code = :code' )
							->setParameter ( 'code', $code )
							->andWhere ( 'q.isdefaultvalue = 1' );
						$rs = $qb->getQuery ()->getResult ();
						if (count ( $rs ) > 0) {
							foreach ( $rs as $l ) {
								$data_line = array (
									'ID' => $l ['id'],
									'ISDEFAULTVALUE' => 0 
								);
								$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
							}
						}
					}
					$data_line = array (
						'ID' => $idLineTg,
						'ISDEFAULTVALUE' => 1 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else if ($type == 'DELETE') {
					// new HdLineTg();
					$lineTg = $this->getEntityManager ()->find ( 'Admin\Entity\HdLineTg', $idLineTg );
					if ($lineTg != null) {
						try {
							$this->getEntityManager ()->remove ( $lineTg );
							$this->getEntityManager ()->flush ();
							$success = true;
						} catch ( Exception $e ) {
						}
					}
				} else if ($type == 'NOT_DEFAULT') {
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'q.id' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.id = :id' )->setParameter ( 'id', $idLineTg );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $l ) {
							$data_line = array (
									'ID' => $l ['id'],
									'ISDEFAULTVALUE' => 0 
							);
							$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
							if ($tools_id > 0) {
								$success = true;
							}
						}
					}
				} else if ($type == 'REQUIRED') {
					$data_line = array (
							'ID' => $idLineTg,
							'ISREQUIREDVALUE' => 1 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else if ($type == 'NOT_REQUIRED') {
					$data_line = array (
							'ID' => $idLineTg,
							'ISREQUIREDVALUE' => 0 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		$response = array (
			'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}

	public function manageActionsConfigsPapersElementAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$type = $data_posted ['TYPE_ACTION'];
			$idElement = $data_posted ['ID_ELEMENT'];
			$idLinePaper = $data_posted ['ID_LINE_P'];
			
			if ($idElement > 0 && $idLinePaper > 0) {
				
				if ($type == 'DEFAULT') {
					
					new RfqProductElementPaper ();
					
					// Ignorer ancien valeur par défault
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'p.idproductElementPaper' )->from ( 'Admin\Entity\RfqProductElementPaper', 'p' )->where ( 'p.idfkproductelement = :idfkproductelement' )->setParameter ( 'idfkproductelement', $idElement )->andWhere ( 'p.selected = 1' );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						foreach ( $rs as $l ) {
							$data_line = array (
									'ID' => $l ['idproductElementPaper'],
									'selected' => 0 
							);
							$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
						}
					}
					
					$data_line = array (
							'ID' => $idLinePaper,
							'selected' => 1 
					);
					$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else if ($type == 'DELETE') {
					// new HdLineTg();
					$linePaper = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElementPaper', $idLinePaper );
					if ($linePaper != null) {
						try {
							$this->getEntityManager ()->remove ( $linePaper );
							$this->getEntityManager ()->flush ();
							$success = true;
						} catch ( Exception $e ) {
						}
					}
				} else if ($type == 'NOT_DEFAULT') {
					$data_line = array (
							'ID' => $idLinePaper,
							'selected' => 0 
					);
					$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}

	// formeditionelement
	public function formeditionelementAction() {
		$idProduit = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idElement = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'idE' );
		$catalogue_tools = $this->CatalogueTools ();
		$e = null;
		$i = 0;
		if ($idElement > 0) {
			$e = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElement', $idElement );
		} else {
			$i = $catalogue_tools->getLastNumberElement ( $idProduit );
			$i ++;
		}
		$viewModel = new ViewModel ( array (
				'idProduit' => $idProduit,
				'e' => $e,
				'i' => $i 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	public function formElementProcessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_product = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idProduct = (isset ( $data_posted ["FORM_HIDDEN_IDPRODUCT"] )) ? $data_posted ["FORM_HIDDEN_IDPRODUCT"] : 0;
			$idElement = (isset ( $data_posted ["FORM_HIDDEN_IDELEMENT"] )) ? $data_posted ["FORM_HIDDEN_IDELEMENT"] : 0;
			// new RfqProductElement();
			if ($idProduct > 0) {
				new RfqProduct ();
				$product = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduct );
				if ($product != null) {
					$data = array (
							"idproductelement" => $idElement,
							"numelem" => (isset ( $data_posted ["FORM_NUM_ELEMENT"] )) ? $data_posted ["FORM_NUM_ELEMENT"] : Null,
							"elementcode" => (isset ( $data_posted ["FORM_CODE_ELEMENT"] )) ? $data_posted ["FORM_CODE_ELEMENT"] : Null,
							"visibleelement" => 1,
							"titleelement" => (isset ( $data_posted ["FORM_TITRE_ELEMENT"] )) ? $data_posted ["FORM_TITRE_ELEMENT"] : Null,
							"isactivenbpage" => (isset ( $data_posted ["IS_ACTIVE_NBPAGES"] )) ? $data_posted ["IS_ACTIVE_NBPAGES"] : 0,
							"idfkrfqproduct" => $product 
					);
					// var_dump($data);
					// die();
					$tools_id = $catalogue_tools->manageElement ( $data );
					
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		$responseJson = array (
				'success' => $success,
				'id' => $tools_id_product 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function gestionproduitsAction() {
		return new ViewModel ();
	}

	public function sdtProduitsAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->orderBy ( 'p.idproduct', 'DESC' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.nameproduct LIKE :nameproduct' )->setParameter ( 'nameproduct', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'p.codeproduct LIKE :codeproduct' )->setParameter ( 'codeproduct', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orderBy ( 'p.idproduct', 'DESC' );
			}
			// FILTRE PAR PARENT
			if (isset ( $data_posted ['ID_FAMILY'] ) && ! empty ( $data_posted ['ID_FAMILY'] )) {
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idfkfamily = :idfkfamily' )->setParameter ( 'idfkfamily', $data_posted ['ID_FAMILY'] )->orderBy ( 'p.idproduct', 'DESC' );
			}
			// FILTRER PAR ACTIVATION
			if (isset ( $data_posted ['PARAM'] ) && ! empty ( $data_posted ['PARAM'] )) {
				$param = ($data_posted ['PARAM'] == 2) ? 0 : $data_posted ['PARAM'];
				$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.enabledproduct = :enabledproduct' )->setParameter ( 'enabledproduct', $param )->orderBy ( 'p.idproduct', 'DESC' );
			}
		}
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $p ) {
				// $p=new RfqProduct();
				$tabvalues = array ();
				$nbDevis = $catalogue_tools->getNbDevisByProduct ( $p->getIdproduct () );
				// <th>Checkbox</th>
				$spanCheckbox = '';
				$btn_delete = '';
				if ($nbDevis == 0) {
					$spanCheckbox = '<input type="checkbox" class="checkboxes" value="' . $p->getIdproduct () . '" />';
					$btn_delete = '<a data-toggle="tooltip" title="Supprimer le produit" onclick="DL_PRODUCT(' . $p->getIdproduct () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				}
				$tabvalues [] = $spanCheckbox;
				// <th>Image</th>
				$img = base64_decode ( $p->getImagepathproduct () );
				$tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
				// <th>Nom</th>
				$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
				if ($p->getEnabledproduct () == 1) {
					$spanActive = ' <span class="badge badge-success">Activé</span>';
				}
				
				//HdCatProduct
				$nbCatalogue=$catalogue_tools->getNbCataloguesByProduct($p->getIdproduct ());
				$classBadge='danger';
				if ($nbCatalogue>0){
					$classBadge='success';
				}
				$spanNbCatalogue=' <span class="badge badge-'.$classBadge.'">Nb catalogues : '.$nbCatalogue.'</span>';
				
				$tabvalues [] = $p->getNameproduct () . $spanActive.$spanNbCatalogue;
				// <th>Code</th>
				$tabvalues [] = $p->getCodeproduct ();
				// <th>Type</th>
				$tabvalues [] = $p->getTypeproduct ();
				// <th>Famille</th>
				$famille = '';
				if ($p->getIdfkfamily () != null) {
					$famille = $p->getIdfkfamily ()->getNamefamily ();
				}
				$tabvalues [] = $famille;
				// <th>Action</th>
				$btn_edit = '<a href="/product/' . $p->getIdproduct () . '" data-toggle="tooltip" title="Editer le produit" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				
				$btn_duplicate = '<a style="cursor:pointer;" onclick="DUPLICATE_PRODUCT(' . $p->getIdproduct () . ')" data-toggle="tooltip" title="Dupliquer le produit" class="btn btn-xs purple"><i class="fa fa-copy"></i></a>';
				
				$tabvalues [] = $btn_edit . $btn_delete . $btn_duplicate;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function famillesproduitsforselectAction() {
		$json = array ();
		$catalogue_tools = $this->CatalogueTools ();
		$families = $catalogue_tools->get_families ();
		if (count ( $families ) > 0) {
			foreach ( $families as $f ) {
				$json [] = $catalogue_tools->RECURSIVE_FAMILIES_SELECT ( $f ['family_id'] );
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	/**
	 * METHODE POUR METTRE A JOUR LES PATHS IMG DES PRODUITS ET FAMILLES
	 */
	public function updatePathImgProductsFamiliesAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		$catalogue_tools = $this->CatalogueTools ();
		
		if ($type == 1) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->orderBy ( 'p.idproduct', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $p ) {
					// $p=new RfqProduct();
					if ($p->getImagepathproduct () != null) {
						$newpath = str_replace ( "resources_catalogue_ehcg/images/", "ressources_myhd/img_catalogue/", $p->getImagepathproduct () );
						if ($newpath != '') {
							$newpathImg = base64_encode ( $newpath );
							echo $newpathImg . '<br>';
							$data_product = array (
									"ID" => $p->getIdproduct (),
									"IMG_PRODUCT" => $newpathImg 
							);
							$tools_id_product = $catalogue_tools->manageProduct ( $data_product );
							
							if ($tools_id_product > 0) {
								$success = true;
							}
						}
					}
				}
			}
		} elseif ($type == 2) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					// $f=new RfqFamily();
					// echo $f->getImagepathfamily().'<br>';
					if ($f->getImagepathfamily () != null) {
						$newpathIcone = str_replace ( "resources_catalogue_ehcg/images/", "ressources_myhd/img_catalogue/", $f->getIconepathfamily () );
						$newpath = str_replace ( "resources_catalogue_ehcg/images/", "ressources_myhd/img_catalogue/", $f->getImagepathfamily () );
						// echo $newpathIcone.'<br>';
						if ($newpath != '' || $newpathIcone) {
							$newpathImgCrypt = base64_encode ( $newpath );
							$newpathIconeCrypt = base64_encode ( $newpathIcone );
							// echo $newpathImg.'<br>';
							$data_family = array (
									"ID" => $f->getIdfamily (),
									"IMG_FAMILY" => $newpathImgCrypt,
									"ICONE_FAMILY" => $newpathIconeCrypt 
							);
							$tools_id = $catalogue_tools->manageFamily ( $data_family );
							
							if ($tools_id > 0) {
								$success = true;
							}
						}
					}
				}
			}
		}
		// $bodytag = str_replace("%body%", "black", "<body text='%body%'>");
		exit ();
	}

	public function updateFamillesProduitsIntraprintToMyhdAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$xml = simplexml_load_file ( "D:/GIT/MYHD_MASTER/public/list_familles_produits.xml" ) or die ( "Error: Cannot create object" );
		// AFR,CAC,CTE,COS,CTE,DEP,ENV,PER,REC,REN,STT,LIA,MAI,MKG,NGF,NUM,NVC,PAC,PAL,PAR,PER,PLA,REC,REN,SOU
		
		$codes = array (
				'AFR',
				'CAC',
				'CTE',
				'PER',
				'REC',
				'REN',
				'STT' 
		);
		
		if (count ( $xml->ProdFamilies->ProdFamily ) > 0) {
			echo '<p style="">TOTAL = ' . count ( $xml->ProdFamilies->ProdFamily ) . '</p>';
			$list = $xml->ProdFamilies->ProdFamily;
			foreach ( $list as $k => $f ) {
				$enabled = 0;
				if (! in_array ( $f->Code, $codes )) {
					$enabled = 1;
					echo '<p style="color:blue;">' . $f->Code . ' - ' . $f->Name . '</p>';
				} else {
					echo '<p style="color:red;">' . $f->Code . ' - ' . $f->Name . '</p>';
				}
				
				$data_family = array (
						'ID' => 0,
						'CODE_FAMILY' => $f->Code,
						'NAME_FAMILY' => $f->Name,
						'DESC_FAMILY' => $f->Name,
						'IMG_FAMILY' => 'cmVzc291cmNlc19teWhkL2ltZ19jYXRhbG9ndWUvZmFtaWxsZXMvQ0FSVEVSSUVfMS5wbmc=',
						'ICONE_FAMILY' => 'cmVzc291cmNlc19teWhkL2ltZ19jYXRhbG9ndWUvZmFtaWxsZXMvaWNvbmVzL0NBUlRFUklFXzEyOF8xLnBuZw==',
						'NUM_ORDER_FAMILY' => $k,
						'ENABLED_FAMILY' => $enabled,
						'PARENT_FAMILY' => null 
				);
				$tools_id = $catalogue_tools->manageFamily ( $data_family );
				
				if ($tools_id > 0) {
					$success = true;
				}
			}
		}
		
		die ();
		exit ();
	}
	/**
	 * Ajouter groupe technique
	 */

	public function formTechnicalGroupsProcessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$data_tg = array (
				'ID' => $data_posted ['TG_ID'],
				'CODE' => $data_posted ['TG_CODE'],
				'CODE_RAPID' => $data_posted ['TG_CODE_RAPID'],
				'VALEUR' => $data_posted ['TG_VALUE'],
				'TYPE_GROUP' => $data_posted ['TG_TYPE_GROUP'],
				'REQUIRED_TXT_FIELD' => (isset ( $data_posted ["TG_REQUIREDTXTFIELD"] )) ? $data_posted ["TG_REQUIREDTXTFIELD"] : 0,
				'LABEL_TXT_FIELD' => $data_posted ['TG_LABELTXTFIELD'] 
			);
			$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
			if ($tools_id > 0) {
				$success = true;
			}
		}
		
		$response = array (
			'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}

	public function gestiontgsAction() {
		return new ViewModel ();
	}

	public function sdtTechnicalsGroupsAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'tg' )->from ( 'Admin\Entity\HdTechnicalGroups', 'tg' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump($data_posted);
			
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				// $qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->
				// ->select ( 'tg' )->from ( 'Admin\Entity\HdTechnicalGroups', 'tg' )
				where ( 'tg.code LIKE :code' )->setParameter ( 'code', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'tg.valeur LIKE :valeur' )->setParameter ( 'valeur', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'tg.typegroup LIKE :typegroup' )->setParameter ( 'typegroup', '%' . trim ( $data_posted ['search_value'] ) . '%' );
			}
			
			// FILTRE PAR CODE
			
			if (isset ( $data_posted ['filtre_value'] ) && ! empty ( $data_posted ['filtre_value'] )) {
				// $qb = $this->getEntityManager ()->createQueryBuilder ();
				
				$qb->
				// ->select ( 'tg' )->from ( 'Admin\Entity\HdTechnicalGroups', 'tg' )
				where ( 'tg.code LIKE :code' )->setParameter ( 'code', '%' . trim ( $data_posted ['filtre_value'] ) . '%' );
			}
			
			// Sans code valeur
			if (isset ( $data_posted ['option'] ) && ! empty ( $data_posted ['option'] )) {
				if ($data_posted ['option'] == 'OUI') {
					$qb->andWhere ( 'tg.codevaleur IS NULL' ); // ->setParameter ( 'code', ' ' );
				}
			}
		}
		$qb->orderBy ( 'tg.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		// var_dump(count ( $results ));
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $tg ) {
				// $tg=new HdTechnicalGroups();
				$tabvalues = array ();
				$nbLineTg = $catalogue_tools->getNbConfiguredTg ( $tg->getId () );
				// <th>Checkbox</th>
				$spanCheckbox = '';
				$btn_delete = '';
				$btn_show_products = '<a data-toggle="tooltip" title="Afficher les produits et élements associées" onclick="SHOW_PRD(' . $tg->getId () . ')"  class="btn btn-xs green"><i class="fa fa-link"></i></a>';
				if ($nbLineTg == 0) {
					$spanCheckbox = '<input type="checkbox" class="checkboxes" value="' . $tg->getId () . '" />';
					$btn_delete = '<a data-toggle="tooltip" title="Supprimer le groupe technique" onclick="DL_TG(' . $tg->getId () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
					$btn_show_products = '';
				}
				$tabvalues [] = $spanCheckbox;
				// <th>Code</th>
				$tabvalues [] = $tg->getCode ();
				// <th>Code valeur</th>
				$tabvalues [] = $tg->getCodevaleur ();
				// <th>Valeur</th>
				
				$spanRequired = '';
				if ($tg->getRequiretxtfield () == 1) {
					$spanRequired = '<div style="margin-top:5px;margin-bottom:0px;" class="alert alert-info"><p><i class="fa fa-info-circle"></i> Champ supplimentaire requis</p><p>Libellé : ' . $tg->getLabeltxtfield () . '</p></div>';
				}
				
				$tabvalues [] = $tg->getValeur () . $spanRequired;
				// <th>Type</th>
				$tabvalues [] = $tg->getTypegroup ();
				
				// <th>Action</th>
				$btn_edit = '<a style="cursor: pointer;"  onclick="GET_FORM_GROUPES_TECHNIQUES(' . $tg->getId () . ');" data-toggle="tooltip" title="Editer le groupe technique" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				
				$tabvalues [] = $btn_edit . $btn_delete . $btn_show_products;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function getCodesTechnicalsGroupsAction() {
		$json = array ();
		// new HdCodeTg();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'c' )->from ( 'Admin\Entity\HdCodeTg', 'c' )->orderBy ( 'c.id', 'DESC' );
		$rs = $qb->getQuery ()->getResult ();
		$json ['"TOUT"'] = 'TOUT';
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				$json ['"' . $c->getCode () . '"'] = $c->getLabel ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}

	public function formgroupetechniqueAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$idCode = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		
		$tg = null;
		if ($id > 0) {
			// $tg=new HdTechnicalGroups();
			$tg = $this->getEntityManager ()->find ( 'Admin\Entity\HdTechnicalGroups', $id );
		}
		$code = null;
		$type = null;
		if ($idCode > 0) {
			// new HdCodeTg();
			$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdCodeTg', $idCode );
			if (count ( $row ) > 0) {
				$code = $row->getCode ();
				$TAB = array (
						2 => 'GLOBAL',
						9 => 'GLOBAL',
						1 => 'ELEMENT',
						8 => 'ELEMENT',
						3 => 'ELEMENT',
						4 => 'ELEMENT',
						5 => 'ELEMENT',
						11 => 'ELEMENT',
						7 => 'GLOBAL',
						6 => 'GLOBAL',
						10 => 'GLOBAL',
						12 => 'GLOBAL',
						13 => 'GLOBAL' 
				);
				$type = $TAB [$idCode];
			}
		}
		$viewModel = new ViewModel ( array (
				'tg' => $tg,
				'code' => $code,
				'type' => $type 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}

	/**
	 * Récupérer toutes les cofigurations des produits MYEHCG
	 */
	public function synchroOldConfigsroductsMyEhcgAction() {
		$catalogue_tools = $this->CatalogueTools ();
		
		$auto = false;
		if ($auto == true) {
			// Ajouter les quantités (PRODUIT)
			$typeGroup = 'GLOBAL';
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q' )->from ( 'Admin\Entity\RfqProductQuantity', 'q' );
			$resultsQtes = $qb->getQuery ()->getResult ();
			if (count ( $resultsQtes ) > 0) {
				foreach ( $resultsQtes as $q ) {
					// $q=new RfqProductQuantity();
					$code = 'HD_QTE';
					$data_tg = array (
							'ID' => 0,
							'CODE' => $code,
							'VALEUR' => $q->getLabelquantity (),
							'TYPE_GROUP' => $typeGroup 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
				}
			}
			
			// Ajouter les formats (ELEMENT)
			$typeGroup = 'ELEMENT';
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFormat', 'f' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					// $f=new RfqFormat();
					$code = 'HD_FORMAT';
					$data_tg = array (
							'ID' => 0,
							'CODE' => $code,
							'VALEUR' => $f->getLabelformat (),
							'TYPE_GROUP' => $typeGroup 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
				}
			}
			
			// Ajouter les prints (ELEMENT)
			$typeGroup = 'ELEMENT';
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\RfqPrint', 'f' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					// $f=new RfqPrint();
					$code = 'HD_PRINT';
					$data_tg = array (
							'ID' => 0,
							'CODE' => $code,
							'VALEUR' => $f->getPrintlabel (),
							'TYPE_GROUP' => $typeGroup 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
				}
			}
			
			// Ajouter les pages (ELEMENT)
			$typeGroup = 'ELEMENT';
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f' )->from ( 'Admin\Entity\RfqPage', 'f' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $f ) {
					// $f=new RfqPage();
					$code = 'HD_PAGE';
					$data_tg = array (
							'ID' => 0,
							'CODE' => $code,
							'VALEUR' => $f->getLabelpage (),
							'TYPE_GROUP' => $typeGroup 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
				}
			}
			
			// Ajouter les configuration qtes de tous les produits
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\RfqProductConfigQuantity', 'r' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $r ) {
					// $r=new RfqProductConfigQuantity();
					echo 'PRODUIT : ' . $r->getIdfkproduct ()->getIdproduct () . ' ==> QTE : ' . $r->getIdfkquantity ()->getLabelquantity () . '<br>';
					$idProduct = $r->getIdfkproduct ()->getIdproduct ();
					$qte = $r->getIdfkquantity ()->getLabelquantity ();
					$code = 'HD_QTE';
					$typegroup = 'GLOBAL';
					$tg = null;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'g' )->from ( 'Admin\Entity\HdTechnicalGroups', 'g' )->where ( 'g.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'g.valeur = :valeur' )->setParameter ( 'valeur', $qte )->andWhere ( 'g.typegroup = :typegroup' )->setParameter ( 'typegroup', $typegroup );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$tg = $rs [0];
					}
					
					$data_line = array (
							'ID' => 0,
							'CODE' => $tg->getCode (),
							'ISDEFAULTVALUE' => 0,
							'IDFKELEMENT' => null,
							'IDFKPRODUCT' => ($idProduct > 0) ? $idProduct : null,
							'IDFKTG' => $tg 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					// var_dump($data_line);
				}
			}
			
			// Ajouter les configuration formats de tous les elements
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\RfqProductElementFormat', 'r' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $r ) {
					// $r=new RfqProductElementFormat();
					echo 'Element : ' . $r->getIdfkproductelement ()->getIdproductelement () . ' ==> Format : ' . $r->getIdfkrfqformat ()->getLabelformat () . '<br>';
					
					$idElement = $r->getIdfkproductelement ()->getIdproductelement ();
					$formatLabel = $r->getIdfkrfqformat ()->getLabelformat ();
					
					$code = 'HD_FORMAT';
					$typegroup = 'ELEMENT';
					$tg = null;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'g' )->from ( 'Admin\Entity\HdTechnicalGroups', 'g' )->where ( 'g.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'g.valeur = :valeur' )->setParameter ( 'valeur', $formatLabel )->andWhere ( 'g.typegroup = :typegroup' )->setParameter ( 'typegroup', $typegroup );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$tg = $rs [0];
					}
					
					$data_line = array (
							'ID' => 0,
							'CODE' => $tg->getCode (),
							'ISDEFAULTVALUE' => 0,
							'IDFKELEMENT' => ($idElement > 0) ? $idElement : null,
							'IDFKPRODUCT' => null,
							'IDFKTG' => $tg 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
				}
			}
			
			// Ajouter les configuration PRINTS de tous les elements
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\RfqProductElementPrint', 'r' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $r ) {
					// $r=new RfqProductElementPrint();
					$idElement = $r->getIdfkrfqproductelement ()->getIdproductelement ();
					$printLabel = $r->getIdfkprint ()->getPrintlabel ();
					echo 'Element : ' . $idElement . ' ==> PRINT : ' . $printLabel . '<br>';
					$code = 'HD_PRINT';
					$typegroup = 'ELEMENT';
					$tg = null;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'g' )->from ( 'Admin\Entity\HdTechnicalGroups', 'g' )->where ( 'g.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'g.valeur = :valeur' )->setParameter ( 'valeur', $printLabel )->andWhere ( 'g.typegroup = :typegroup' )->setParameter ( 'typegroup', $typegroup );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$tg = $rs [0];
					}
					$data_line = array (
							'ID' => 0,
							'CODE' => $tg->getCode (),
							'ISDEFAULTVALUE' => 0,
							'IDFKELEMENT' => ($idElement > 0) ? $idElement : null,
							'IDFKPRODUCT' => null,
							'IDFKTG' => $tg 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
				}
			}
			// Ajouter les configuration PAGES de tous les elements
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'r' )->from ( 'Admin\Entity\RfqProductElementPage', 'r' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $r ) {
					// $r=new RfqProductElementPage();
					$idElement = $r->getIdfkproductelement ()->getIdproductelement ();
					$pageLabel = $r->getIdfkrfqpage ()->getLabelpage ();
					echo 'Element : ' . $idElement . ' ==> Page : ' . $pageLabel . '<br>';
					$code = 'HD_PAGE';
					$typegroup = 'ELEMENT';
					$tg = null;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'g' )->from ( 'Admin\Entity\HdTechnicalGroups', 'g' )->where ( 'g.code = :code' )->setParameter ( 'code', $code )->andWhere ( 'g.valeur = :valeur' )->setParameter ( 'valeur', $pageLabel )->andWhere ( 'g.typegroup = :typegroup' )->setParameter ( 'typegroup', $typegroup );
					$rs = $qb->getQuery ()->getResult ();
					if (count ( $rs ) > 0) {
						$tg = $rs [0];
					}
					$data_line = array (
							'ID' => 0,
							'CODE' => $tg->getCode (),
							'ISDEFAULTVALUE' => 0,
							'IDFKELEMENT' => ($idElement > 0) ? $idElement : null,
							'IDFKPRODUCT' => null,
							'IDFKTG' => $tg 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
				}
			}
		}
		
		// Remplir les groupes techniques Assemblage,Faconnage et finition
		$aurorisation = true;
		if ($aurorisation == true) {
			// 1-ASSEMBLAGE
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'q.txtassemblage' )->from ( 'Admin\Entity\HdQuote', 'q' )->where ( 'q.txtassemblage <> :txtassemblage' )->setParameter ( 'txtassemblage', '' )->groupBy ( 'q.txtassemblage' );
			$rsq = $qb->getQuery ()->getResult ();
			if (count ( $rsq ) > 0) {
				foreach ( $rsq as $row ) {
					// echo $row['txtassemblage'].'<br>';
					$data_tg = array (
							'ID' => 0,
							'CODE' => 'HD_G_ASSEMBLAGE',
							'VALEUR' => $row ['txtassemblage'],
							'TYPE_GROUP' => 'GLOBAL' 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
			// 2-FACONNAGE
			// new HdElementsQuote ();
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e.txtfaconnage' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.txtfaconnage <> :txtfaconnage' )->setParameter ( 'txtfaconnage', '' )->groupBy ( 'e.txtfaconnage' );
			$rse = $qb->getQuery ()->getResult ();
			if (count ( $rse ) > 0) {
				foreach ( $rse as $row ) {
					echo $row ['txtfaconnage'] . '<br>';
					
					$data_tg = array (
							'ID' => 0,
							'CODE' => 'HD_FACONNAGE',
							'VALEUR' => $row ['txtfaconnage'],
							'TYPE_GROUP' => 'ELEMENT' 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
			
			// 2-FINITION
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e.txtfinition' )->from ( 'Admin\Entity\HdElementsQuote', 'e' )->where ( 'e.txtfinition <> :txtfinition' )->setParameter ( 'txtfinition', '' )->groupBy ( 'e.txtfinition' );
			$rse = $qb->getQuery ()->getResult ();
			if (count ( $rse ) > 0) {
				foreach ( $rse as $row ) {
					echo $row ['txtfinition'] . '<br>';
					
					$data_tg = array (
							'ID' => 0,
							'CODE' => 'HD_FINITION',
							'VALEUR' => $row ['txtfinition'],
							'TYPE_GROUP' => 'ELEMENT' 
					);
					$tools_id = $catalogue_tools->manageTechnicalGroups ( $data_tg );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		
		exit ();
	}
	// Edition order d'affichage
	public function formeditorderAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 't' );
		/**
		 * 1 - 5 format,...faconnage
		 * $type==6 table de configuration des papiers
		 * $type==11 format ouvert
		 */
		$rp = $l = null;
		if ($id > 0 && $type == 6) {
			$rp = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProductElementPaper', $id );
		} else if ($id > 0 && $type != 6) {
			// new HdLineTg();
			$l = $this->getEntityManager ()->find ( 'Admin\Entity\HdLineTg', $id );
		}
		$viewModel = new ViewModel ( array (
				'rp' => $rp,
				'l' => $l,
				'type' => $type 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function formEditOrderProcessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$typeOperation = (isset ( $data_posted ["INPUT_HIDDEN_TYPE"] )) ? $data_posted ["INPUT_HIDDEN_TYPE"] : 0;
			$id = (isset ( $data_posted ["INPUT_HIDDEN_ID"] )) ? $data_posted ["INPUT_HIDDEN_ID"] : 0;
			$order = (isset ( $data_posted ["INPUT_ORDRE"] )) ? $data_posted ["INPUT_ORDRE"] : 0;
			if ($typeOperation > 0 && $id > 0) {
				// Cas du papier
				if ($typeOperation == 6) {
					$data_line = array (
							'ID' => $id,
							'orderconfigpaper' => $order 
					);
					$tools_id = $catalogue_tools->manageLineConfiguredPapers ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				} else {
					$data_line = array (
							'ID' => $id,
							'ORDRE_SHOW' => $order 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
					if ($tools_id > 0) {
						$success = true;
					}
				}
			}
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	public function gestionfamillesAction() {
		return new ViewModel ();
	}
	public function sdtFamillesProduitsAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' )->orderBy ( 'f.idfamily', 'DESC' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' )->where ( 'f.namefamily LIKE :namefamily' )->setParameter ( 'namefamily', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'f.codefamily LIKE :codefamily' )->setParameter ( 'codefamily', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orderBy ( 'f.idfamily', 'DESC' );
			}
			// FILTRE PAR PARENT
			if (isset ( $data_posted ['ID_PARENT'] ) && ! empty ( $data_posted ['ID_PARENT'] )) {
				$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' )->where ( 'f.idparentfamily = :idparentfamily' )->setParameter ( 'idparentfamily', $data_posted ['ID_PARENT'] )->orderBy ( 'f.idfamily', 'DESC' );
			}
		}
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $f ) {
				// $f=new RfqFamily();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $f->getIdfamily () . '" />';
				// <th>Image</th>
				$img = base64_decode ( $f->getImagepathfamily () );
				$tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
				// <th>Nom</th>
				$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
				if ($f->getEnabledfamily () == 1) {
					$spanActive = ' <span class="badge badge-success">Activé</span>';
				}
				
				$nbProducts = $catalogue_tools->getNbProductByIdFamily ( $f->getIdfamily () );
				$spanNbProduits = ' <span class="badge badge-info">' . $nbProducts . ' produit(s)</span>';
				
				$tabvalues [] = $f->getNamefamily () . $spanActive . $spanNbProduits;
				// <th>Code</th>
				$tabvalues [] = $f->getCodefamily ();
				// <th>Parent</th>
				$famille = '--';
				if ($f->getIdparentfamily () != null) {
					$famille = $f->getIdparentfamily ()->getNamefamily ();
				}
				$tabvalues [] = $famille;
				// <th>Action</th>
				$btn_edit = '<a style="cursor:pointer;" onclick="GET_EDIT_FAMILY(' . $f->getIdfamily () . ')" data-toggle="tooltip" title="Editer la famille de produit" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				
				$nbfamily = $catalogue_tools->getNbFamilleByIdParent ( $f->getIdfamily () );
				
				$btn_delete = '';
				if ($nbProducts == 0 && $nbfamily == 0) {
					$btn_delete = '<a data-toggle="tooltip" title="Supprimer la famille de produit" onclick="DL_FAMILY(' . $f->getIdfamily () . ')"  class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				}
				
				$tabvalues [] = $btn_edit . $btn_delete;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	public function formfamilyAction() {
		$idFamily = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$f = null;
		$pathImg = $pathIcone = '';
		if ($idFamily > 0) {
			$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $idFamily );
			if ($f->getImagepathfamily () != '') {
				$pathImg = base64_decode ( $f->getImagepathfamily () );
			}
			// $f=new RfqFamily();
			if ($f->getIconepathfamily () != '') {
				$pathIcone = base64_decode ( $f->getIconepathfamily () );
			}
		}		
		$viewModel = new ViewModel (array (
				'f' => $f,
				'pathImg' => $pathImg,
				'pathIcone' => $pathIcone 
		));
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function getFamiliesAction() {
		$json = array ();
		// new RfqFamily ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'f.idfamily',
				'f.namefamily' 
		) )->from ( 'Admin\Entity\RfqFamily', 'f' );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $f ) {
				$json ['"' . $f ['idfamily'] . '"'] = $f ['namefamily'];
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function formFamilyProcessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_family = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			// var_dump ( $data_posted );
			// error_log(print_r($data_posted,true));die();
			// var_dump($data_files);
			// die ();
			$idFamily = $data_posted ["ID_FAMILY"];
			$idParent = (isset ( $data_posted ["PARENT_FAMILY"] )) ? $data_posted ["PARENT_FAMILY"] : 0;
			$parent = null;
			if ($idParent > 0) {
				$parent = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $idParent );
			}
			
			$data_family = array (
				"ID" => $idFamily,
				"CODE_FAMILY" => (isset ( $data_posted ["CODE_FAMILY"] )) ? $data_posted ["CODE_FAMILY"] : Null,
				"NAME_FAMILY" => (isset ( $data_posted ["NAME_FAMILY"] )) ? $data_posted ["NAME_FAMILY"] : Null,
				"DESC_FAMILY" => (isset ( $data_posted ["DESC_FAMILY"] )) ? $data_posted ["DESC_FAMILY"] : Null,
				"NUM_ORDER_FAMILY" => (isset ( $data_posted ["NUMORDER_FAMILY"] )) ? $data_posted ["NUMORDER_FAMILY"] : 0,
				"DELAI_FAMILY" => (isset ( $data_posted ["DELAI_FAMILY"] )) ? $data_posted ["DELAI_FAMILY"] : 0,
				"ENABLED_FAMILY" => (isset ( $data_posted ["ACTIVE_FAMILY"] )) ? $data_posted ["ACTIVE_FAMILY"] : 0,
				"SHOW_IN_CATALOGUE_FAMILY" => (isset ( $data_posted ["SHOW_IN_CATALOGUE_FAMILY"] )) ? $data_posted ["SHOW_IN_CATALOGUE_FAMILY"] : 0,
				"PARENT_FAMILY" => $parent 
			);
			
			// "IMG_FAMILY" => (isset ( $data_posted ["DELAI_PRODUCT"] )) ? $data_posted ["DELAI_PRODUCT"] : Null,
			// "ICONE_FAMILY" => (isset ( $data_posted ["ACTIVE_PRODUCT"] )) ? $data_posted ["ACTIVE_PRODUCT"] : 0,
			
			// var_dump ( $data_product );
			// die ();
			$tools_id_family = $catalogue_tools->manageFamily ( $data_family );
			
			if ($tools_id_family > 0) {
				
				// TRAITEMENT D'IMAGE
				$data_files = $request->getFiles ()->toArray ();
				
				// error_log(print_r($data_files,true));
				// die();
				
				if (count ( $data_files ) > 0) {
					if (isset ( $data_files ['UPLOADED_FILES'] )) {
						$file_name = $data_files ['UPLOADED_FILES'] ['name'];
						
						$config = $this->getServiceLocator ()->get ( 'config' );
						$uploadPath = $config ['module_config'] ['img_catalogue_location'];
						$_destinationPath = $uploadPath . '/familles/';
						if (! file_exists ( 'public/' . $_destinationPath )) {
							if (! mkdir ( 'public/' . $_destinationPath, 0777, true )) {
								error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
							}
						}
						
						$path_img = $_destinationPath . $file_name;
						
						$path_img_to_move = 'public/' . $_destinationPath . $file_name;
						
						// error_log('PATH AVANT COPY => '.$path_img);
						
						$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
						$newNameImg = 'IMG_F_' . $tools_id_family . '_' . $file_name;
						
						$pathRootNewName = $_destinationPath . $newNameImg;
						
						if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_img_to_move )) {
							// error_log('PATH AVANT COPY => '.$path_img);
							// die();
							if (rename ( $path_img_to_move, 'public/' . $pathRootNewName )) {
								// error_log('PATH APRES COPY => '.$pathRootNewName);
								$data_family = array (
										"ID" => $tools_id_family,
										"IMG_FAMILY" => base64_encode ( $pathRootNewName ),
										"PARENT_FAMILY" => $parent 
								);
								// var_dump($data_product);
								$tools_id = $catalogue_tools->manageFamily ( $data_family );
							}
						}
					}
					/*
					 * if (isset ( $data_files ['UPLOADED_FILES_ICONE'] )) {
					 * $file_name = $data_files ['UPLOADED_FILES_ICONE'] ['name'];
					 *
					 * $config = $this->getServiceLocator ()->get ( 'config' );
					 * $uploadPath = $config ['module_config'] ['img_catalogue_location'];
					 * $_destinationPath = $uploadPath . '/familles/icones/';
					 * if (! file_exists ( 'public/' . $_destinationPath )) {
					 * if (! mkdir ( 'public/' . $_destinationPath, 0777, true )) {
					 * error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
					 * }
					 * }
					 *
					 * $path_img = $_destinationPath . $file_name;
					 *
					 * $path_img_to_move = 'public/' . $_destinationPath . $file_name;
					 *
					 * // error_log('PATH AVANT COPY => '.$path_img);
					 *
					 * $file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
					 * $newNameImg = 'ICONE_F_' . $tools_id_family . '_' . $file_name;
					 *
					 * $pathRootNewName = $_destinationPath . $newNameImg;
					 *
					 * if (move_uploaded_file ( $data_files ["UPLOADED_FILES_ICONE"] ["tmp_name"], $path_img_to_move )) {
					 * // error_log('PATH AVANT COPY => '.$path_img);
					 * // die();
					 * if (rename ( $path_img_to_move, 'public/' . $pathRootNewName )) {
					 * // error_log('PATH APRES COPY => '.$pathRootNewName);
					 * $data_family = array (
					 * "ID" => $tools_id_family,
					 * "ICONE_FAMILY" => base64_encode ( $pathRootNewName )
					 * );
					 * // var_dump($data_product);
					 * $tools_id = $catalogue_tools->manageFamily ( $data_family );
					 * }
					 * }
					 * }
					 */
				}
				
				$success = true;
			}
		}
		$responseJson = array (
			'success' => $success,
			'id' => $tools_id_family 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}
	public function getFamillesProduitsSelectionAction() {
		$t = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$catalogue_tools = $this->CatalogueTools ();
		$json = array ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' );
		if ($t == 0) {
			$qb->where ( 'p.idparentfamily IS NULL' );
		}
		$qb->andWhere ( 'p.enabledfamily = 1' )->orderBy ( 'p.idparentfamily', 'ASC' );
		$rs = $qb->getQuery ()->getResult ();
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $p ) {
				$parent_id = $catalogue_tools->getParentFamilyProductRecursive ( $p->getIdfamily () );
				$txtParent = '';
				if ($parent_id > 0 && $parent_id != $p->getIdfamily ()) {
					$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $parent_id );
					$txtParent = '(' . $f->getNamefamily () . ') ';
				}
				$json ['"' . $p->getIdfamily () . '"'] = $txtParent . $p->getNamefamily ();
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	/**
	 * DELETE FAMILY
	 */
	public function deleteFamilyAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					// new RfqFamily();
					$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $id );
					// 2 -Supprimer la ligne famille de produit
					try {
						$this->getEntityManager ()->remove ( $f );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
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
	 * DELETE TG
	 */
	public function deleteTgAction() {
		$success = true;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					// new HdTechnicalGroups();
					$f = $this->getEntityManager ()->find ( 'Admin\Entity\HdTechnicalGroups', $id );
					// 2 -Supprimer la ligne
					try {
						$this->getEntityManager ()->remove ( $f );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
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
	/* Synchroniser ordre affichage des qtes par valeur de la qte */
	public function synchroOrdreShowQtesAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = true;
		$code = 'HD_QTE';
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.code = :code' )->setParameter ( 'code', $code );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $l ) {
				// $l=new HdLineTg();
				if ($l->getIdfktg () != null) {
					$data_line = array (
							'ID' => $l->getId (),
							'ORDRE_SHOW' => $l->getIdfktg ()->getValeur () 
					);
					$tools_id = $catalogue_tools->manageLineTechnicalGroups ( $data_line );
				}
			}
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	/**
	 * Supprimer elemnt produit
	 */
	public function deleteElementProductAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$error = 0;
		if ($id > 0) {
			$error = $catalogue_tools->functionDeleteElementProduct ( $id );
		}
		// Succès global
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	/**
	 * Supprimer le(s) produit(s)
	 */
	public function deleteProductAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$success = false;
		$error = 0;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			if (count ( $data_posted ['selection'] ) > 0) {
				foreach ( $data_posted ['selection'] as $id ) {
					// 1- supprimer ses elements avec ses configurations
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( array (
							'e.idproductelement' 
					) )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idfkrfqproduct = :idfkrfqproduct' )->setParameter ( 'idfkrfqproduct', $id );
					$results = $qb->getQuery ()->getResult ();
					if (count ( $results ) > 0) {
						foreach ( $results as $r ) {
							$error = $catalogue_tools->functionDeleteElementProduct ( $r ['idproductelement'] );
						}
					}
					// 2- supprimer groupe technique global (Emballage,Assemblage,Transport)
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'q' )->from ( 'Admin\Entity\HdLineTg', 'q' )->where ( 'q.idfkproduct = :idfkproduct' )->setParameter ( 'idfkproduct', $id );
					$results = $qb->getQuery ()->getResult ();
					if (count ( $results ) > 0) {
						foreach ( $results as $lp ) {
							try {
								$this->getEntityManager ()->remove ( $lp );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
						}
					}
					
					// 3 -Supprimer la ligne produit
					$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $id );
					try {
						$this->getEntityManager ()->remove ( $p );
						$this->getEntityManager ()->flush ();
					} catch ( Exception $e ) {
						$error ++;
					}
				}
			}
		}
		// Succès global
		if ($error == 0) {
			$success = true;
		}
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	/*
	 * Catalogue de produits
	 */
	public function catalogueproduitsAction() {
		$idCatalogue = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$catalogue_tools = $this->CatalogueTools ();
		$htmlFileArian = '';
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($idCatalogue > 0) {
			
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatalogue', 'p' )
			->where ( 'p.idparent = :idparent' )->setParameter ( 'idparent', $idCatalogue )->andWhere ( 'p.isactive = 1' )->andWhere ( 'p.isshowincatalogue = 1' )->orderBy ( 'p.ordershow', 'ASC' );
		} else {
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatalogue', 'p' )
			->where ( 'p.idparent IS NULL' )->andWhere ( 'p.isactive = 1' )->andWhere ( 'p.isshowincatalogue = 1' )->orderBy ( 'p.ordershow', 'ASC' );
		}
		$list = $qb->getQuery ()->getResult ();
		$catalogues = $products = array ();
		if (count ( $list ) > 0) {
			foreach ( $list as $f ) {
				$catalogues [] = array (
						'parent_id' => ($f->getIdparent() != null) ? $f->getIdparent ()->getId() : 0,
						'family_id' => $f->getId(),
						'name_family' => $f->getName(),
						'img_family' => base64_decode ( $f->getImg() ),
				);
			}
		}
		// Les produits
		if ($idCatalogue > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatProduct', 'p' )
			->where ( 'p.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idCatalogue );
			
			$rs = $qb->getQuery ()->getResult ();
			if (count($rs)>0){
				foreach ($rs as $row){
					//$row=new HdCatProduct();
					$products[]=$row->getIdfkproduct();
				}
			}
				
			$htmlFileArian = $catalogue_tools->RECURSIVE_FILE_ARIAN_CATALOGUE( $idCatalogue );
		}
		
		$viewModel = new ViewModel ( array (
				'list_familles' => $catalogues,
				'list_produits' => $products,
				'htmlFileArian' => $htmlFileArian
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
		
		/*
		$idFamily = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$catalogue_tools = $this->CatalogueTools ();
		$htmlFileArian = '';
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		if ($idFamily > 0) {
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' )->where ( 'p.idparentfamily = :idparentfamily' )->setParameter ( 'idparentfamily', $idFamily )->andWhere ( 'p.enabledfamily = 1' )->andWhere ( 'p.isshowincatalogue = 1' )->orderBy ( 'p.namefamily', 'ASC' );
		} else {
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqFamily', 'p' )->where ( 'p.idparentfamily IS NULL' )->andWhere ( 'p.enabledfamily = 1' )->andWhere ( 'p.isshowincatalogue = 1' )->orderBy ( 'p.namefamily', 'ASC' );
		}
		$list = $qb->getQuery ()->getResult ();
		$families = $products = array ();
		if (count ( $list ) > 0) {
			foreach ( $list as $f ) {
				$families [] = array (
						'parent_id' => ($f->getIdparentfamily () != null) ? $f->getIdparentfamily ()->getIdfamily () : 0,
						'family_id' => $f->getIdfamily (),
						'name_family' => $f->getNamefamily (),
						'img_family' => base64_decode ( $f->getImagepathfamily () ) 
				);
			}
		}
		// Les produits
		if ($idFamily > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idfkfamily = :id' )->setParameter ( 'id', $idFamily )->andWhere ( 'p.enabledproduct = 1' );
			$products = $qb->getQuery ()->getResult ();
			
			$htmlFileArian = $this->RECURSIVE_FILE_ARIAN_FAMILIES ( $idFamily );
		}
		
		$viewModel = new ViewModel ( array (
				'list_familles' => $families,
				'list_produits' => $products,
				'htmlFileArian' => $htmlFileArian 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
		*/
		
	}
	public function RECURSIVE_FILE_ARIAN_FAMILIES($id) {
		$f = $this->getEntityManager ()->find ( 'Admin\Entity\RfqFamily', $id );
		
		if ($f->getIdparentfamily () == null) {
			return '<li><a style="cursor: pointer;" onclick="GET_CATALOGUE_PRODUIT(' . $id . ');">' . $f->getNamefamily () . '</a> <i class="fa fa-angle-right"></i></li>';
		}
		
		$html = $this->RECURSIVE_FILE_ARIAN_FAMILIES ( $f->getIdparentfamily ()->getIdfamily () ) . '<li><a style="cursor: pointer;" onclick="GET_CATALOGUE_PRODUIT(' . $id . ');">' . $f->getNamefamily () . '</a> <i class="fa fa-angle-right"></i></li>';
		
		return $html;
	}
	public function exportTgAction() {
		$success = false;
		$request = $this->getRequest ();
		$admin_tools = $this->AdminTools ();
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 't' )->from ( 'Admin\Entity\HdTechnicalGroups', 't' );
		$rs = $qb->getQuery ()->getResult ();
		
		$headerXls = array (
				'ID',
				'CODE',
				'CODE VALEUR (CODE RAPIDE)',
				'VALEUR',
				'TYPE' 
		);
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $tg ) {
				
				$bodyXls [] = array (
						$tg->getId (),
						$tg->getCode (),
						$tg->getCodevaleur (),
						$tg->getValeur (),
						$tg->getTypegroup () 
				);
			}
			if (count ( $bodyXls ) > 0) {
				$admin_tools->getExportXls ( $headerXls, $bodyXls );
			}
		}
		// }
		$response = array (
				'success' => $success 
		);
		return new JsonModel ( $response );
		exit ();
	}
	/**
	 * Pour vérifier unicité du code rapide groupe technique
	 */
	public function checkUniqueCodeRapidTgAction() {
		$id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$success = true;
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$TG_CODE_RAPID = (isset ( $data_posted ['TG_CODE_RAPID'] )) ? $data_posted ['TG_CODE_RAPID'] : null;
			if (isset ( $TG_CODE_RAPID )) {
				/*
				 * $rs = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTechnicalGroups' )->findBy ( array (
				 * 'codevaleur' => $TG_CODE_RAPID
				 * ), [ ] );
				 */
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 't.id' )->from ( 'Admin\Entity\HdTechnicalGroups', 't' )->where ( 't.codevaleur = :codevaleur' )->setParameter ( 'codevaleur', $TG_CODE_RAPID );
				if ($id > 0) {
					$qb->andWhere ( 't.id != :id' )->setParameter ( 'id', $id );
				}
				$rs = $qb->getQuery ()->getResult ();
				
				if (count ( $rs ) > 0) {
					$success = false;
				}
			}
		}
		echo json_encode ( $success );
		exit ();
	}
	// listassociedproduts
	public function listassociedprodutsAction() {
		$idTg = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$tg = null;
		if ($idTg > 0) {
			$tg = $this->getEntityManager ()->find ( 'Admin\Entity\HdTechnicalGroups', $idTg );
		}
		$viewModel = new ViewModel ( array (
				'idTg' => $idTg,
				'tg' => $tg 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function sdtAssociedProductsAction() {
		$idTg = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$success = true;
			$error = 0;
			if (isset ( $data_posted ['action'] ) && ! empty ( $data_posted ['action'] )) {
				$typeAction = $data_posted ['action'];
				
				if ($typeAction == 'DISSOCIER') {
					if (count ( $data_posted ['selection'] ) > 0) {
						foreach ( $data_posted ['selection'] as $id ) {
							$qb = $this->getEntityManager ()->createQueryBuilder ();
							$qb->select ( 'f' )->from ( 'Admin\Entity\HdLineTg', 'f' )->where ( 'f.idfktg = :idfktg' )->setParameter ( 'idfktg', $idTg )->andWhere ( 'f.idfkproduct = :idfkproduct OR  f.idfkelement = :idfkelement' )->setParameter ( 'idfkproduct', $id )->setParameter ( 'idfkelement', $id );
							$rs = $qb->getQuery ()->getResult ();
							if (count ( $rs ) > 0) {
								foreach ( $rs as $l ) {
									
									try {
										$this->getEntityManager ()->remove ( $l );
										$this->getEntityManager ()->flush ();
									} catch ( Exception $e ) {
										$error ++;
									}
								}
							}
						}
					}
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
		
		$arrayIdsProducts = $arrayIdsElements = array ();
		if ($idTg > 0) {
			// Cas 1 les produits
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f.idfkproduct' )->from ( 'Admin\Entity\HdLineTg', 'f' )->where ( 'f.idfktg = :idfktg' )->setParameter ( 'idfktg', $idTg )->andWhere ( 'f.idfkproduct > 0' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $t ) {
					$arrayIdsProducts [] = $t ['idfkproduct'];
				}
			}
			// Cas 2 les élements
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'f.idfkelement' )->from ( 'Admin\Entity\HdLineTg', 'f' )->where ( 'f.idfktg = :idfktg' )->setParameter ( 'idfktg', $idTg )->andWhere ( 'f.idfkelement > 0' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $t ) {
					$arrayIdsElements [] = $t ['idfkelement'];
				}
			}
		}
		
		$tabjson = array ();
		
		if (count ( $arrayIdsProducts ) > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->where ( 'p.idproduct IN (:ids)' )->setParameter ( 'ids', $arrayIdsProducts )->orderBy ( 'p.idproduct', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $p ) {
					// $p=new RfqProduct();
					$tabvalues = array ();
					// Check
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $p->getIdproduct () . '" />';
					// ID
					$tabvalues [] = $p->getIdproduct ();
					// TYPE produit ou element
					$tabvalues [] = 'PRODUIT';
					// <th>Nom</th>
					$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
					if ($p->getEnabledproduct () == 1) {
						$spanActive = ' <span class="badge badge-success">Activé</span>';
					}
					$tabvalues [] = $p->getNameproduct () . $spanActive;
					// <th>Action</th>
					$btn_edit = '<a target="_blank" href="/product/' . $p->getIdproduct () . '" data-toggle="tooltip" title="Editer le produit" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
					
					$tabvalues [] = $btn_edit;
					
					$tabjson [] = $tabvalues;
				}
			}
		}
		
		if (count ( $arrayIdsElements ) > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'e' )->from ( 'Admin\Entity\RfqProductElement', 'e' )->where ( 'e.idproductelement IN (:ids)' )->setParameter ( 'ids', $arrayIdsElements )->orderBy ( 'e.idproductelement', 'DESC' );
			$results = $qb->getQuery ()->getResult ();
			if (count ( $results ) > 0) {
				foreach ( $results as $e ) {
					// $e=new RfqProductElement();
					$tabvalues = array ();
					// Check
					$tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $e->getIdproductelement () . '" />';
					// ID
					$tabvalues [] = $e->getIdproductelement ();
					// TYPE produit ou element
					$tabvalues [] = 'ELEMENT';
					// <th>Nom</th>
					$spanActive = ' <span class="badge badge-danger">Produit désactivé</span>';
					if ($e->getIdfkrfqproduct ()->getEnabledproduct () == 1) {
						$spanActive = ' <span class="badge badge-success">Produit activé</span>';
					}
					$tabvalues [] = $e->getTitleelement () . ' (Produit : ' . $e->getIdfkrfqproduct ()->getNameproduct () . $spanActive . ' )';
					// <th>Action</th>
					$btn_edit = '<a target="_blank" href="/product/' . $e->getIdfkrfqproduct ()->getIdproduct () . '" data-toggle="tooltip" title="Editer le produit" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
					
					$tabvalues [] = $btn_edit;
					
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
	
	public function gestioncataloguesAction() {
		return new ViewModel ();
	}
	
	public function sdtCataloguesProduitsAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$admin_tools = $this->AdminTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdCatalogue', 'f' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$typeAction = (isset ( $data_posted ['typeAction'] ) && ! empty ( $data_posted ['typeAction'] )) ? $data_posted ['typeAction'] : null;
			
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			if (isset ( $data_posted ['search_value'] ) && ! empty ( $data_posted ['search_value'] )) {
				$qb->select ( 'f' )->from ( 'Admin\Entity\HdCatalogue', 'f' )->where ( 'f.name LIKE :name' )->setParameter ( 'name', '%' . trim ( $data_posted ['search_value'] ) . '%' )->orWhere ( 'f.code LIKE :code' )->setParameter ( 'code', '%' . trim ( $data_posted ['search_value'] ) . '%' );
			}
			// FILTRE PAR PARENT
			if (isset ( $data_posted ['ID_PARENT'] ) && ! empty ( $data_posted ['ID_PARENT'] )) {
				$qb->select ( 'f' )->from ( 'Admin\Entity\HdCatalogue', 'f' )->where ( 'f.idparent = :idparent' )->setParameter ( 'idparent', $data_posted ['ID_PARENT'] );
			}
			
			
			// Export
			if (isset ( $data_posted ['EXPORT'] ) && ! empty ( $data_posted ['EXPORT'] )) {
				if ($data_posted ['EXPORT'] == 1) {
					$success = true;
					

					$doc = new \PHPExcel ();
					$doc->getProperties ()->setCreator ( "HAVET DIGITAL" )->setLastModifiedBy ( "HAVET DIGITAL" )->setTitle ( "HAVET DIGITAL" );
					
					foreach(range('A','Z') as $columnID) {
						$doc->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
					}
					
					$dtNow=new \DateTime();
					$color='fcf8e3';
					//setting column heading
					$doc->getActiveSheet()->setCellValue('A1',"Export catalogues de produits : ");
					$doc->getActiveSheet()->setCellValue('B1',"Date export : ".$dtNow->format('d-m-Y H:i:s'));
					
					$doc->getActiveSheet ()->getStyle ( 'A1:B1' )->getFill ()->setFillType ( \PHPExcel_Style_Fill::FILL_SOLID )->getStartColor ()->setRGB ( $color );
					
					//setting column heading
					$doc->getActiveSheet()->setCellValue('A3',"LISTE DES CATALOGUES");
					$doc->getActiveSheet()->setCellValue('B3',"LISTE DES PRODUITS");
					
					
					$doc->getActiveSheet ()->getStyle ( 'A3:B3' )->getFont ()->setBold ( true );
					$doc->getActiveSheet ()->getStyle ( 'A3:B3' )->getFill ()->setFillType ( \PHPExcel_Style_Fill::FILL_SOLID )->getStartColor ()->setRGB ( $color );
					
					$header=array(
						0=>'A',
						1=>'B',
						2=>'C',
						3=>'D',
						4=>'E',
						5=>'F',
						6=>'G',
						7=>'H',
						8=>'I',
						9=>'J',
						10=>'K',
					);
					$i=4;
					$qb = $this->getEntityManager ()->createQueryBuilder ();
					$qb->select ( 'f' )->from ( 'Admin\Entity\HdCatalogue', 'f' );
					$qb->orderBy ( 'f.ordershow', 'ASC' );
					$list = $qb->getQuery ()->getResult ();
					$tree=array();
					if (count($list)>0){
						foreach ( $list as $c ) {
							
							$parent = null;
							if ($c->getIdparent() != null) {
								$parent = $c->getIdparent()->getId();
							}
							
							
							$arian=$catalogue_tools->RECURSIVE_CHEMIN_CATALOGUE($c->getId());
							
							//$tree[$c->getId()]=$parent;
							$doc->getActiveSheet()->setCellValue($header[0].$i,$arian);
							
							$i++;
							
							$TAB_PRODUCTS = $catalogue_tools->getProductsByCatalogue ( $c->getId () );
													
							if (count($TAB_PRODUCTS)>0){
								//$iCellP=$data[0]+1;
								foreach ($TAB_PRODUCTS as $p){
									$product_name=$p['product_name'];
									$doc->getActiveSheet()->setCellValue($header[1].$i,$product_name);
									$i++;
								}
							}
							
						}
					}
					
					$objWriter = new \PHPExcel_Writer_Excel5 ( $doc );
					ob_start ();
						
					$nameXls = 'Export.xls';
					
					$config = $this->getServiceLocator ()->get ( 'config' );
					$newPath = $config ['module_config'] ['excel_location'];
					if (! file_exists ( $newPath )) {
						if (! mkdir ( $newPath, 0777, true )) {
							error_log ( 'Echec lors de la création des répertoires qui contient les fichiers temp...' );
							var_dump ( 'erreur de creation du repertoire' );
						}
					}
						
					$objWriter->save ( $newPath . '/' . $nameXls );
					$xlsData = ob_get_contents ();
					ob_end_clean ();
					$newPath = explode ( 'public/', $newPath );
					$response = array (
							'op' => 'ok',
							'file' => $newPath [1] . '/' . $nameXls
					);
					return new JsonModel ( $response );
					exit();
				}
			}
			
			if ($typeAction == 'DELETE') {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $id );
						// 2 -Supprimer la ligne
						try {
							$this->getEntityManager ()->remove ( $c );
							$this->getEntityManager ()->flush ();
						} catch ( Exception $e ) {
							$error ++;
						}
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}else if (in_array($typeAction,array('ACTIVATE','DISACTIVATE','SHOW_IN_CATALOGUE','DISABLE_IN_CATALOGUE','SHOW_CLIENTS','DISABLE_SHOW_CLIENTS','SHOW_INTERNE','DISABLE_SHOW_INTERNE','SHOW_MENU','SHOW_CHOIX'))) {
				$error = 0;
				if (count ( $data_posted ['selection'] ) > 0) {
					foreach ( $data_posted ['selection'] as $id ) {
						$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $id );
						
						$isactive=$isshowincatalogue=$isvisibleclient=$isvisibleinterne=$typeshow=null;
						
						if ($typeAction == 'ACTIVATE' || $typeAction == 'DISACTIVATE'){
							if ($typeAction == 'ACTIVATE'){
								$isactive=1;
							}
							if ($typeAction == 'DISACTIVATE'){
								$isactive=0;
							}
							$c->setIsactive( $isactive );
						}else if ($typeAction == 'SHOW_IN_CATALOGUE' || $typeAction == 'DISABLE_IN_CATALOGUE'){
							
							if ($typeAction == 'SHOW_IN_CATALOGUE'){
								$isshowincatalogue=1;
							}
							if ($typeAction == 'DISABLE_IN_CATALOGUE'){
								$isshowincatalogue=0;
							}
							
							$c->setIsshowincatalogue( $isshowincatalogue );
						}else if ($typeAction == 'SHOW_CLIENTS' || $typeAction=='DISABLE_SHOW_CLIENTS'){
						
							if ($typeAction == 'SHOW_CLIENTS'){
								$isvisibleclient=1;
							}
							if ($typeAction == 'DISABLE_SHOW_CLIENTS'){
								$isvisibleclient=0;
							}
							
							$c->setIsvisibleclient( $isvisibleclient );
						}else if ($typeAction == 'SHOW_INTERNE' || $typeAction=='DISABLE_SHOW_INTERNE'){
							
							if ($typeAction == 'SHOW_INTERNE'){
								$isvisibleinterne=1;
							}
							if ($typeAction == 'DISABLE_SHOW_INTERNE'){
								$isvisibleinterne=0;
							}
							
							$c->setIsvisibleinterne( $isvisibleinterne );
						}else if ($typeAction == 'SHOW_MENU'){
							$typeshow=1;
							$c->setTypeshow( $typeshow );
						}else if ($typeAction == 'SHOW_CHOIX'){
							$typeshow=2;
							$c->setTypeshow( $typeshow );
						}												
						
						$this->getEntityManager ()->persist ( $c );
						$this->getEntityManager ()->flush ();
						$tools_id = $c->getId();

						if (!$tools_id){
							$error++;
						}
						
					}
				}
				if ($error == 0) {
					$success = true;
				}
				$response = array (
						'success' => $success 
				);
				return new JsonModel ( $response );
				exit ();
			}
			
		}
		$qb->orderBy ( 'f.id', 'DESC' );
		$results = $qb->getQuery ()->getResult ();
		
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $f ) {
				// $f=new HdCatalogue();
				$tabvalues = array ();
				// <th>Checkbox</th>
				
				$tab = $catalogue_tools->getNbProductsByCat ( $f->getId () );
				// 'NB_PRD'=>$nbProducts,'NB_CAT'=>$nbCat
				$nbProducts = $tab ['NB_PRD'];
				$nbCats = $tab ['NB_CAT'];
				
				$btn_delete = '<a style="cursor: pointer;" onclick="DELETE_CAT(' . $f->getId () . ')" data-toggle="tooltip" title="Supprimer le catalogue de produit" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				$checkbox = '<input type="checkbox" class="checkboxes" value="' . $f->getId () . '" />';
				/*
				if ($nbProducts > 0 || $nbCats > 0) {
					$checkbox = $btn_delete = '';
				}
				*/
				$tabvalues [] = $checkbox;
				// <th>Image </th>
				$img = base64_decode ( $f->getImg () );
				$tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
				
				// <th>Order</th>
				$spanOrderShow = ' <span class="badge badge-primary">Ordre : ' . $f->getOrdershow () . '</span>';
				
				// <th>Nom</th>
				$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
				if ($f->getIsactive () == 1) {
					$spanActive = ' <span class="badge badge-success">Activé</span>';
				}
				
				$spanShowInCat = ' <span class="badge badge-danger">Non afficher dans le catalogue</span>';
				if ($f->getIsshowincatalogue () == 1) {
					$spanShowInCat = ' <span class="badge badge-success">Afficher dans le catalogue</span>';
				}
				
				$spanVisibleClients = ' <span class="badge badge-danger">Non visible clients</span>';
				if ($f->getIsvisibleclient () == 1) {
					$spanVisibleClients = ' <span class="badge badge-success">Visible clients</span>';
				}
				
				$spanVisibleInterne = ' <span class="badge badge-danger">Non visible interne</span>';
				if ($f->getIsvisibleinterne () == 1) {
					$spanVisibleInterne = ' <span class="badge badge-success">Visible interne</span>';
				}
				
				// $nbProducts = $catalogue_tools->getNbProductByIdFamily ( $f->getIdfamily () );
				// $spanNbProduits = ' <span class="badge badge-info">' . $nbProducts . ' produit(s)</span>';
				
				$code = $f->getCode ();
				$classBadge='danger';
				if ($nbProducts > 0) {
					$classBadge='primary';
				}
				$spanNbProduits=' <span class="badge badge-'.$classBadge.'">Nb produits : '.$nbProducts.'</span>';
				
				$tabvalues [] = $f->getName () . ' (' . $code . ')' . $spanOrderShow . $spanActive . $spanShowInCat . $spanVisibleClients . $spanVisibleInterne.$spanNbProduits;
				
				// <th>Parent</th>
				$cat = '--';
				if ($f->getIdparent () != null) {
					$cat = $f->getIdparent ()->getName () . ' (' . $f->getIdparent ()->getCode () . ')';
				}
				$tabvalues [] = $cat;
				// <th>Action</th>
				$btn_edit = '<a style="cursor: pointer;" onclick="GET_EDIT_CAT(' . $f->getId () . ')" data-toggle="tooltip" title="Editer le catalogue de produit" class="btn btn-xs blue"><i class="fa fa-edit"></i></a>';
				
				$btn_assoc_product = '<a style="cursor: pointer;" onclick="GET_PRODUCTS(' . $f->getId () . ')" data-toggle="tooltip" title="Associer des produits" class="btn btn-xs purple"><i class="fa fa-link"></i></a>';
				
				$tabvalues [] = $btn_edit . $btn_assoc_product . $btn_delete;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
			"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	//
	public function formcatalogueAction() {
		$idCat = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$c = null;
		$pathImg = '';
		if ($idCat > 0) {
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $idCat );
			if ($c->getImg () != '') {
				$pathImg = base64_decode ( $c->getImg () );
			}
		}
		
		$viewModel = new ViewModel ( array (
				'c' => $c,
				'pathImg' => $pathImg 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	public function getParentsCatalogueAction() {
		$idCat = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$json = array ();
		// new HdCatalogue ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( array (
				'c.id',
				'c.name',
				'c.code' 
		) )->from ( 'Admin\Entity\HdCatalogue', 'c' )->where ( 'c.id != :id' )->setParameter ( 'id', $idCat );
		$results = $qb->getQuery ()->getResult ();
		if (count ( $results ) > 0) {
			foreach ( $results as $c ) {
				$json ['"' . $c ['id'] . '"'] = $c ['name'] . ' (' . $c ['code'] . ')';
			}
		}
		echo json_encode ( $json );
		exit ();
	}
	public function formCatalogueProcessingAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$request = $this->getRequest ();
		$success = false;
		$tools_id_family = 0;
		
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			
			$idCat = (isset ( $data_posted ["id_cat"] )) ? $data_posted ["id_cat"] : 0;
			$idParent = (isset ( $data_posted ["idparent"] )) ? $data_posted ["idparent"] : 0;
			
			$parent = null;
			if ($idParent > 0) {
				$parent = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $idParent );
			}
			
			$data = array (
				"ID" => $idCat,
				"code" => (isset ( $data_posted ["code"] )) ? $data_posted ["code"] : null,
				"name" => (isset ( $data_posted ["name"] )) ? $data_posted ["name"] : null,
				"description" => (isset ( $data_posted ["description"] )) ? $data_posted ["description"] : null,
				"ordershow" => (isset ( $data_posted ["ordershow"] )) ? $data_posted ["ordershow"] : 0,
				"isactive" => (isset ( $data_posted ["isactive"] )) ? $data_posted ["isactive"] : 0,
				"isshowincatalogue" => (isset ( $data_posted ["isshowincatalogue"] )) ? $data_posted ["isshowincatalogue"] : 0,
				"isvisibleclient" => (isset ( $data_posted ["isvisibleclient"] )) ? $data_posted ["isvisibleclient"] : 0,
				"isvisibleinterne" => (isset ( $data_posted ["isvisibleinterne"] )) ? $data_posted ["isvisibleinterne"] : 0,
				"typeshow" => (isset ( $data_posted ["typeshow"] )) ? $data_posted ["typeshow"] : null,
				"parent" => $parent 
			);
			
			$tools_id = $catalogue_tools->manageCatalogue ( $data );
			
			if ($tools_id > 0) {
				
				// TRAITEMENT D'IMAGE
				$data_files = $request->getFiles ()->toArray ();
				
				// error_log(print_r($data_files,true));
				// die();
				
				if (count ( $data_files ) > 0) {
					if (isset ( $data_files ['UPLOADED_FILES'] )) {
						$file_name = $data_files ['UPLOADED_FILES'] ['name'];
						
						$config = $this->getServiceLocator ()->get ( 'config' );
						$uploadPath = $config ['module_config'] ['img_catalogue_location'];
						$_destinationPath = $uploadPath . '/catalogues/';
						if (! file_exists ( 'public/' . $_destinationPath )) {
							if (! mkdir ( 'public/' . $_destinationPath, 0777, true )) {
								error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
							}
						}
						
						$path_img = $_destinationPath . $file_name;
						
						$path_img_to_move = 'public/' . $_destinationPath . $file_name;
						
						// error_log('PATH AVANT COPY => '.$path_img);
						
						$file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
						$newNameImg = 'IMG_C_' . $tools_id . '_' . $file_name;
						
						$pathRootNewName = $_destinationPath . $newNameImg;
						
						if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_img_to_move )) {
							// error_log('PATH AVANT COPY => '.$path_img);
							// die();
							if (rename ( $path_img_to_move, 'public/' . $pathRootNewName )) {
								// error_log('PATH APRES COPY => '.$pathRootNewName);
								$data = array (
										"ID" => $tools_id,
										"img" => base64_encode ( $pathRootNewName ),
										"parent" => $parent 
								);
								// var_dump($data_product);
								$tools_id = $catalogue_tools->manageCatalogue ( $data );
							}
						}
					}
				}
				
				$success = true;
			}
		}
		$responseJson = array (
			'success' => $success,
			'id' => $tools_id 
		);
		return new JsonModel ( $responseJson );
		exit ();
	}

	public function formassociationproductsAction() {
		$idCat = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		$c = null;
		if ($idCat > 0) {
			$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $idCat );
		}
		
		$viewModel = new ViewModel ( array (
				'c' => $c 
		) );
		$viewModel->setTerminal ( true );
		return $viewModel;
	}
	
	public function sdtProduitsForAssociationCatalogueAction() {
		$idCat = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$tab_ids_products = array ();
		if ($idCat > 0) {
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatProduct', 'p' )->where ( 'p.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idCat );
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				foreach ( $rs as $row ) {
					// $row=new HdCatProduct();
					$tab_ids_products [] = $row->getIdfkproduct ()->getIdproduct ();
				}
			}
		}
		
		$catalogue_tools = $this->CatalogueTools ();
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\RfqProduct', 'p' )->orderBy ( 'p.idproduct', 'DESC' );
		$request = $this->getRequest ();
		if ($request->isPost ()) {
		}
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $p ) {
				// $p=new RfqProduct();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$spanCheckbox = $btn_associate = '';
				if (! in_array ( $p->getIdproduct (), $tab_ids_products )) {
					$spanCheckbox = '<input type="checkbox" class="checkboxes" value="' . $p->getIdproduct () . '" />';
					$btn_associate = '<a style="cursor: pointer;" onclick="ASSOCIATE_PRODUCTS(' . $p->getIdproduct () . ',1)" data-toggle="tooltip" title="Associer le produit" class="btn btn-xs blue pull-right"><i class="fa fa-link"></i></a>';
				}
				$tabvalues [] = $spanCheckbox;
				// <th>Image</th>
				$img = base64_decode ( $p->getImagepathproduct () );
				$tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
				// <th>Nom</th>
				$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
				if ($p->getEnabledproduct () == 1) {
					$spanActive = ' <span class="badge badge-success">Activé</span>';
				}
				$code = $p->getCodeproduct ();
				
				$tabvalues [] = $p->getNameproduct () . '(' . $code . ')' . $spanActive . $btn_associate;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}

	public function sdtProduitsCatalogueAction() {
		$catalogue_tools = $this->CatalogueTools ();
		$idCat = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'p' )->from ( 'Admin\Entity\HdCatProduct', 'p' )->where ( 'p.idfkcat = :idfkcat' )->setParameter ( 'idfkcat', $idCat )->orderBy ( 'p.id', 'DESC' );
		
		$request = $this->getRequest ();
		if ($request->isPost ()) {
			$data_posted = $request->getPost ();
			$typeOperation = (isset ( $data_posted ["typeOp"] )) ? $data_posted ["typeOp"] : null;
			$idCat = (isset ( $data_posted ["idCatalogue"] )) ? $data_posted ["idCatalogue"] : null;
			$success = false;
			if ($idCat > 0) {
				$c = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatalogue', $idCat );
				if ($typeOperation == 1) {
					if (count ( $data_posted ['selection'] ) > 0) {
						foreach ( $data_posted ['selection'] as $idProduct ) {
							// new RfqProduct();
							$nbRows=$catalogue_tools->getHdCatProduct($idProduct,$idCat);
							//Pour ne pas avoir des doublons
							if ($nbRows==0){
								$p = $this->getEntityManager ()->find ( 'Admin\Entity\RfqProduct', $idProduct );
								// new HdCatProduct();
								$data = array (
										'ID' => 0,
										'idfkproduct' => $p,
										'idfkcat' => $c 
								);
								$tools_id = $catalogue_tools->manageCatalogueProduct ( $data );
								
								if ($tools_id > 0) {
									$success = true;
								}
							}
						}
					}
				} elseif ($typeOperation == 2) {
					if (count ( $data_posted ['selection'] ) > 0) {
						$error = 0;
						foreach ( $data_posted ['selection'] as $id ) {
							
							$row = $this->getEntityManager ()->find ( 'Admin\Entity\HdCatProduct', $id );
							
							try {
								$this->getEntityManager ()->remove ( $row );
								$this->getEntityManager ()->flush ();
							} catch ( Exception $e ) {
								$error ++;
							}
						}
					}
					if ($error == 0) {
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
		$results = $qb->getQuery ()->getResult ();
		$tabjson = array ();
		if (count ( $results ) > 0) {
			foreach ( $results as $p ) {
				// $p=new HdCatProduct();
				$tabvalues = array ();
				// <th>Checkbox</th>
				$spanCheckbox = '<input type="checkbox" class="checkboxes" value="' . $p->getId () . '" />';
				$tabvalues [] = $spanCheckbox;
				// <th>Image</th>
				$img = base64_decode ( $p->getIdfkproduct ()->getImagepathproduct () );
				$tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
				// <th>Nom</th>
				$spanActive = ' <span class="badge badge-danger">Désactivé</span>';
				if ($p->getIdfkproduct ()->getEnabledproduct () == 1) {
					$spanActive = ' <span class="badge badge-success">Activé</span>';
				}
				$code = $p->getIdfkproduct ()->getCodeproduct ();
				$btn_unlink = '<a style="cursor: pointer;" onclick="ASSOCIATE_PRODUCTS(' . $p->getId () . ',2)" data-toggle="tooltip" title="Dissocier le produit" class="btn btn-xs red pull-right"><i class="fa fa-unlink"></i></a>';
				$tabvalues [] = $p->getIdfkproduct ()->getNameproduct () . '(' . $code . ')' . $spanActive . $btn_unlink;
				
				$tabjson [] = $tabvalues;
			}
		}
		$resultsajax = array (
				"aaData" => $tabjson 
		);
		echo json_encode ( $resultsajax );
		exit ();
	}
	
	public function getJsonCataloguesAction() {
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		/**
		 * $type==1 ==> jstree load data from catalogue
		 * $type==2 ==> jstree load data from admin gestion
		 * $type==3 ==> jstree load data from filter
		 * $type==4 ==> jstree paramétrage de produits
		 */
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\HdCatalogue', 'f' )
		->where ( 'f.isshowincatalogue = 1' );
		
		if ($type==3){
			//$qb->andWhere ( 'f.idparent IS NULL' );
		}
		
		$qb->orderBy ( 'f.ordershow', 'ASC' );
		$rs = $qb->getQuery ()->getResult ();
		
		$data = array ();
		$states = array (
				"success",
				"info",
				"danger",
				"warning" 
		);
		
		if ($type==3){
			$data [] = array (
				"id" => 0,
				"text" => '<a style="cursor: pointer;" class="jstree-anchor" onclick="FILTER(0)">TOUT</a>',
				"state" => array('opened'=>false),
				"icon" => false,
				"parent" => '#'
			);
		}
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {				
				//$c=new HdCatalogue();
				$fa = 'folder';
				$classCss = 'success';
				$parent = '#';
				if ($c->getIdparent() != null) {
					$parent = $c->getIdparent()->getId();
					$fa = 'file';
					$classCss = 'info';
				}
				
				$text=$c->getName();
				if ($type==1){
					$text='<a style="cursor: pointer;" class="jstree-anchor" onclick="GET_CATALOGUE_PRODUIT('.$c->getId().')">'.$c->getName().'</a>';
				}else if ($type==2){
					$text='<a style="cursor: pointer;" class="jstree-anchor" onclick="GET_EDIT_CAT('.$c->getId().')">'.$c->getName().'</a>';
				}else if ($type==3){
					$text='<a style="cursor: pointer;" class="jstree-anchor" onclick="FILTER('.$c->getId().')">'.$c->getName().'</a>';
				}
				
				$opened=true;
				$icon="fa fa-" . $fa . " icon-lg icon-state-" . $classCss;
				if ($type==3){
					$opened=false;
					$icon=false;
				}
				
				$selected=false;
				//$disabled=true;
				if ($type==4){
					$opened=false;
					//$disabled=false;				
				}
				
				$data [] = array (
					"id" => $c->getId(),
					"text" => $text,
					"state" => array('opened'=>$opened),
					"icon" => $icon,
					"parent" => $parent 
				);
			}
		}
		
		header ( 'Content-type: text/json' );
		header ( 'Content-type: application/json' );
		echo json_encode ( $data );
		exit ();
	}

	public function getJsonFamiliesAction() {
		
		$type = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
		/**
		 * $type==1 ==> jstree load data from famille
		 * $type==3 ==> jstree load data from filter
		 * $type==4 ==> jstree load data for devis
		 */
		
		$qb = $this->getEntityManager ()->createQueryBuilder ();
		$qb->select ( 'f' )->from ( 'Admin\Entity\RfqFamily', 'f' );
		$qb->orderBy ( 'f.idfamily', 'ASC' );
		
		$rs = $qb->getQuery ()->getResult ();
	
		$data = array ();
		$states = array (
				"success",
				"info",
				"danger",
				"warning"
		);
		
		if ($type==3){
			$data [] = array (
					"id" => 0,
					"text" => '<a style="cursor: pointer;" class="jstree-anchor" onclick="FILTER(0)">TOUT</a>',
					"state" => array('opened'=>false),
					"icon" => false,
					"parent" => '#'
			);
		}
		
		if (count ( $rs ) > 0) {
			foreach ( $rs as $c ) {
				//$c=new RfqFamily();
				$fa = 'folder';
				$classCss = 'success';
				$parent = '#';
				if ($c->getIdparentfamily() != null) {
					$parent = $c->getIdparentfamily()->getIdfamily();
					$fa = 'file';
					$classCss = 'info';
				}
	
				$text='<a style="cursor: pointer;" class="jstree-anchor" onclick="GET_EDIT_FAMILY('.$c->getIdfamily().')">'.$c->getNamefamily().'</a>';
				$opened=true;
				$icon="fa fa-" . $fa . " icon-lg icon-state-" . $classCss;
				if ($type==3){
					$text='<a style="cursor: pointer;" class="jstree-anchor" onclick="FILTER('.$c->getIdfamily().')">'.$c->getNamefamily().'</a>';
					$opened=false;
					$icon=false;
				}
				
				if ($type==4){
					$text=$c->getNamefamily();
					$opened=false;
					$icon=false;
				}
				
				//GET_EDIT_FAMILY
				
				$data [] = array (
						"id" => $c->getIdfamily(),
						"text" => $text,
						"state" => array('opened'=>$opened),
						"icon" => $icon,
						"parent" => $parent
				);
			}
		}
	
		header ( 'Content-type: text/json' );
		header ( 'Content-type: application/json' );
		echo json_encode ( $data );
		exit ();
	}
}


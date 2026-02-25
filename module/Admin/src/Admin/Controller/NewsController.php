<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\User;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\HdConfCommission;
use Admin\Entity\Customer;
use Admin\Entity\RfqPaper;
use Admin\Entity\HdFacture;
use Admin\Entity\HdNotification;
use Admin\Entity\HdNotifUser;
use Admin\Entity\Jobstate;
use Admin\Entity\Jobstatus;
use Admin\Entity\HdFactureEtat;
use Admin\Entity\Configuration;
use Zend\Session\Container;
use Admin\Entity\HdQuote;


use Admin\Entity\HdAppNews;


class NewsController extends AbstractActionController
{
    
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

    
    
 
    // Type de fichier
    
    
    public function sourcedatatableappnewsAction() {
        $qb = $this->getEntityManager ()->createQueryBuilder ();
        new HdAppNews ();
        $qb->select ( 't' )->from ( 'Admin\Entity\HdAppNews', 't' )->orderBy ( 't.id', 'DESC' );
        $rs = $qb->getQuery ()->getResult ();
        $tabjson = array ();
        if (count ( $rs ) > 0) {
            foreach ( $rs as $t ) {
                // $t=new HdTypeFrs();
                
                $tabvalues = array ();
                $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId () . '" />';
                // <th>Code</th>
                $tabvalues [] = $t->getCode ();
                // <th>Titre</th>
                $tabvalues [] = $t->getTitre ();
                // <th>Type</th>
                $tabvalues [] = $t->getType();
                // <th>Sonorisation</th>
                $tabvalues [] = $t->getSonorisation();
                // <th>Description</th>
                $tabvalues [] = $t->getDescription();
                // <th>Image</th>
                
                $img = base64_decode ( $t->getImages () );
                $tabvalues [] = '<img width="60px;" src="' . $img . '" alt="">';
                
                
                // <th>Etat</th>
                $spanActifClt = '<span class="badge badge-danger">Désactivé</span>';
                $spanActifFrn = '<span class="badge badge-danger">Désactivé</span>';
                $spanActifAtr = '<span class="badge badge-danger">Désactivé</span>';
                
                $fa = 'fa-eye';
                $tooltipTxt = 'Activer';
                
                
                if ($t->getIsActifClients() == 1) {
                    $tooltipTxt = 'Désactiver';
                    $spanActifClt = '<span class="badge badge-success">Activé</span>';
                    $fa = 'fa-eye-slash';
                }
                if ($t->getIsActifFournisseurs() == 1) {
                    $tooltipTxt = 'Désactiver';
                    $spanActifFrn = '<span class="badge badge-success">Activé</span>';
                    $fa = 'fa-eye-slash';
                }
                if ($t->getIsActifAutres() == 1) {
                    $tooltipTxt = 'Désactiver';
                    $spanActifAtr = '<span class="badge badge-success">Activé</span>';
                    $fa = 'fa-eye-slash';
                }
                
                $tabvalues [] = $spanActifClt;
                $tabvalues [] = $spanActifFrn;
                $tabvalues [] = $spanActifAtr;
                // <th>Action</th>
                $btn_edit = '<button type="button" onclick="EDIT_APP_NEWS(' . $t->getId () . ')" class="btn btn-xs blue"><i class="fa fa-edit"></i></button>';
                //$btn_active = '<button type="button" data-toggle="tooltip" title="' . $tooltipTxt . ' MyHD News" onclick="ACTIF_APP_NEWS(' . $t->getId () . ')" class="btn btn-xs red"><i class="fa ' . $fa . '"></i></button>';
               
                $tabvalues [] = $btn_edit; //. $btn_active;
                
                $tabjson [] = $tabvalues;
            }
        }
        $resultsajax = array (
            "aaData" => $tabjson
        );
        echo json_encode ( $resultsajax );
        exit ();
    }
    
    
    /////// Show MyHD News to Users ///////////////
    
    public function sourcedatatableappnewsuserAction() {
        

        $authenticationService = new AuthenticationService ();
        $authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
        $loggedUser = $authenticationService->getIdentity ();
        
        $ItsClient = 0;
        $ItsFournisseur = 0;
        $ItsOther = 0;
        
        $qb = $this->getEntityManager ()->createQueryBuilder ();
        new HdAppNews ();
        $qb->select ( 't' )->from ( 'Admin\Entity\HdAppNews', 't' )->orderBy ( 't.id', 'DESC' );
        $rs = $qb->getQuery ()->getResult ();
        $tabjson = array ();
        
        if($loggedUser->getRankuser ()==0)
        {
            $ItsClient = 1;
        }
        else if($loggedUser->getRankuser ()==11)
        {
            $ItsFournisseur = 1;
        }
        else
        {
           $ItsOther = 1; 
        }
        
        if (count ( $rs ) > 0) {
            foreach ( $rs as $t ) {
                
                if (($t->getIsActifClients ()==1 && $ItsClient == 1) || ($t->getIsActifFournisseurs() ==1 && $ItsFournisseur == 1) || ($t->getIsActifAutres() ==1 && $ItsOther==1)){
                $tabvalues = array ();
               
                // <th>Image</th>
                $img = base64_decode ( $t->getImages () );
                $tabvalues [] = '<a class="thumbnail fancybox" href="' . $img . '"  title="' . $t->getSonorisation () . '"  data-rel="fancybox">
                                 <img width="60px;" src="' . $img . '" alt="" >
                                 </a>';
                
                
                // <th>Type</th>
                $tabvalues [] = $t->getType();
                // <th>Titre</th>
                $tabvalues [] = $t->getTitre ();
               // $tabvalues [] = ' <label><input type="checkbox" class="checkboxes" value="' . $t->getId () . '" onclick="ACTIF_USER_NEWS(' . $t->getId () . ')"> J\'ai vu</label>';
                $tabvalues [] = '<input type="checkbox" class="checkboxes" value="' . $t->getId () . '" />';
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
    
    ////////////////////////////////////////////////////
    
    
   
    
    
    
    /**
     * Désactiver / activer MyHD News
     */
    public function actionsAppNewsAction() {
        $success = false;
        $error = 0;
        $request = $this->getRequest ();
        $admin_tools = $this->AdminTools ();
        if ($request->isPost ()) {
            $data_posted = $request->getPost ();
            if (count ( $data_posted ['selection'] ) > 0) {
                foreach ( $data_posted ['selection'] as $id ) {
                    $t = $this->getEntityManager ()->find ( 'Admin\Entity\HdAppNews', $id );
                    $etat = 0;
                    $clients = 0;
                    $fournisseurs = 0;
                    $autres = 0;
                  
                    if ($t->getEtat () == 0) {
                        $etat = 1;
                    }
                    
                    if( $data_posted ['clients'] == 1)
                    {
                        $clients =  1;
                    }
                    
                    if( $data_posted ['fournisseurs'] == 2)
                    {
                        $fournisseurs =  1;
                    }
                    
                    if($data_posted ['autres'] == 3)
                    {
                        $autres =  1;
                    }
                    
                   
                    
                    $data_paper = array (
                        "id" => $id,
                        "IsActifClients" => $clients,
                        "IsActifFournisseurs" => $fournisseurs,
                        "IsActifAutres" => $autres
                    );
                    $tools_id_paper = $admin_tools->manageAppNews ( $data_paper );
                    if ($tools_id_paper > 0) {
                        $success = true;
                    } else {
                        $error ++;
                    }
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
    
    
    
    public function formappnewsprocessingAction() {
        $admin_tools = $this->AdminTools ();
        $request = $this->getRequest ();
        $success = false;
        $tools_id = 0;
        $title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
        $message = '<p>Erreur d\'enregistrement.<p>';
        if ($request->isPost ()) {
            $data_posted = $request->getPost ();
           
            $clients = 0;
            $fournisseurs = 0;
            $autres = 0;
            
            if (isset ( $data_posted ["clients"] ) && ! empty ( $data_posted ["clients"] )) {
                $clients = 1;
            }
            if (isset ( $data_posted ["fournisseurs"] ) && ! empty ( $data_posted ["fournisseurs"] )) {
                $fournisseurs = 1;
            } if (isset ( $data_posted ["autres"] ) && ! empty ( $data_posted ["autres"] )) {
                $autres = 1;
            }
            
            
            $data_type = array (
                "id" => $data_posted ["id"],
                "CODE_NEWS" => (isset ( $data_posted ["CODE_NEWS"] )) ? $data_posted ["CODE_NEWS"] : null,
                "TITRE_NEWS" => (isset ( $data_posted ["TITRE_NEWS"] )) ? $data_posted ["TITRE_NEWS"] : null,
                "TYPE_NEWS" => (isset ( $data_posted ["TYPE_NEWS"] )) ? $data_posted ["TYPE_NEWS"] : null,
                "SONORISATION_NEWS" => (isset ( $data_posted ["SONORISATION_NEWS"] )) ? $data_posted ["SONORISATION_NEWS"] : null,
                "DESCRIPTION_NEWS" => (isset ( $data_posted ["DESCRIPTION_NEWS"] )) ? $data_posted ["DESCRIPTION_NEWS"] : null,
                "IMAGES_NEWS" => (isset ( $data_posted ["IMAGES_NEWS"] )) ? $data_posted ["IMAGES_NEWS"] : null,
                "VIDEO_NEWS" => (isset ( $data_posted ["VIDEO_NEWS"] )) ? $data_posted ["VIDEO_NEWS"] : null,
                "FILES_NEWS" => (isset ( $data_posted ["FILES_NEWS"] )) ? $data_posted ["FILES_NEWS"] : null,
                "etat" => 0,
                "IsActifClients" => $clients,
                "IsActifFournisseurs" => $fournisseurs,
                "IsActifAutres" => $autres,
                "isactifmyhd" => 1
            );
            $tools_id = $admin_tools->manageAppNews ( $data_type );
            
            if ($tools_id > 0) {
                
                
                $data_files = $request->getFiles ()->toArray ();
            
                if (count ( $data_files ) > 0) {
                    if (isset ( $data_files ['UPLOADED_FILES'] )) {
                        $file_name = $data_files ['UPLOADED_FILES'] ['name'];
                        
                        $config = $this->getServiceLocator ()->get ( 'config' );
                        $uploadPath = $config ['module_config'] ['img_catalogue_location'];
                        $_destinationPath = $uploadPath . '/news/';
                        if (! file_exists ( 'public/' . $_destinationPath )) {
                            if (! mkdir ( 'public/' . $_destinationPath, 0777, true )) {
                                error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
                            }
                        }
                        
                        $path_img = $_destinationPath . $file_name;
                        
                        $path_img_to_move = 'public/' . $_destinationPath . $file_name;
                        
                        // error_log('PATH AVANT COPY => '.$path_img);
                        
                        $file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
                        $newNameImg = 'IMG_F_' . $tools_id . '_' . $file_name;
                        
                        $pathRootNewName = $_destinationPath . $newNameImg;
                        
                        if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $path_img_to_move )) {
                            // error_log('PATH AVANT COPY => '.$path_img);
                            // die();
                            if (rename ( $path_img_to_move, 'public/' . $pathRootNewName )) {
                                // error_log('PATH APRES COPY => '.$pathRootNewName);
                                $data_type = array (
                                    "id" => $tools_id,
                                    "IMAGES_NEWS" => base64_encode ( $pathRootNewName )
                                );
                                // var_dump($data_product);
                                $tools_id = $admin_tools->manageAppNews ( $data_type );
                            }
                        }
                    }
             
                }
                
               
                $success = true;
            }
            
           
            
        }
        $responseJson = array (
            'success' => $success,
        );
        return new JsonModel ( $responseJson );
        exit ();
    }
    
 
    
    public function actionsUserActifAction() {
        
        
        $authenticationService = new AuthenticationService ();
        $authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
        $loggedUser = $authenticationService->getIdentity ();
        
        $ItsClient = 0;
        $ItsFournisseur = 0;
        $ItsOther = 0;
      
        
        if($loggedUser->getRankuser ()==0)
        {
            $ItsClient = 1;
        }
        else if($loggedUser->getRankuser ()==11)
        {
            $ItsFournisseur = 1;
        }
        else
        {
            $ItsOther = 1;
        }
        
        
        
        $success = false;
        $error = 0;
        $request = $this->getRequest ();
        $admin_tools = $this->AdminTools ();
        if ($request->isPost ()) {
            $data_posted = $request->getPost ();
            if (count ( $data_posted ['selection'] ) > 0) {
                foreach ( $data_posted ['selection'] as $id ) {
                    $p = $this->getEntityManager ()->find ( 'Admin\Entity\HdAppNews', $id );
                    
                    
                    $enabledNewsClient = $p->getIsActifClients ();
                    $enabledNewsFournisseur = $p->getIsActifFournisseurs ();
                    $enabledNewsOthers = $p->getIsActifAutres ();
                    
                    if (($p->getIsActifClients ()==1 && $ItsClient == 1)) {
                        $enabledNewsClient = 0;
                    }
                    else if (($p->getIsActifFournisseurs ()==1 && $ItsFournisseur == 1)) {
                        $enabledNewsFournisseur = 0;
                    }
                    else if (($p->getIsActifAutres ()==1 && $enabledNewsOthers == 1)) {
                        $enabledNewsOthers = 0;
                    }
                    $data_user_news = array (
                        "id" => $id,
                        "IsActifClients" => $enabledNewsClient,
                        "IsActifFournisseurs" => $enabledNewsFournisseur,
                        "IsActifAutres" => $enabledNewsOthers
                    );
                    $tools_id_news = $admin_tools->manageAppNews ( $data_user_news );
                    if ($tools_id_news > 0) {
                        $success = true;
                    } else {
                        $error ++;
                    }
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


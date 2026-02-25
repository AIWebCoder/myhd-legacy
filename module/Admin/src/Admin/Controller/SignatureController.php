<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\JsonModel;
use Zend\View\Model\ViewModel;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdQuote;

class SignatureController extends AbstractActionController {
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
	}
	
	public function savesignAction(){
	    $logFile = 'public/log/controller_commande_signature.log';
	    ini_set ( 'error_log', $logFile );
	    $authenticationService = new AuthenticationService();
	    $authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
	    $loggedUser = $authenticationService->getIdentity ();
	    $request = $this->getRequest ();
	    $admin_tools = $this->AdminTools();
	    error_log ( 'la création des Signatures ...' );
	    $config = $this->getServiceLocator ()->get ( 'config' );
	    $path_files_signe = $config ['module_config'] ['path_files_signe'];
	    $ROOT_DIR = $config ['tools_config'] ['ROOT_DIR'];
	    $path_upload = $config['module_config']['upload_location'];
	    $success = false;
	    $tools_id=null;
	    $signehttp=null;
	    $dateNow=new \DateTime();
	    $folderYear = $dateNow->format('Y');
	    $message="Echec lors de la création des Signatures";
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	        $imagedata = base64_decode($data_posted ['img_data']);
        	    $filename = date("dmYhisA");
        	    $_destinationPath=$ROOT_DIR.'public/'.$path_files_signe.'/img_signs/'.$loggedUser->getIduser();
        	    $_destinationPathhttp=$path_files_signe.'/img_signs/'.$loggedUser->getIduser();
        	    if (! file_exists ( $_destinationPath )) {
        	            if (! mkdir ( $_destinationPath, 0777, true )) {
        	            error_log ( 'Echec lors de la création des répertoires qui contient les Signatures ...' );
        	            $message="Echec lors de la création des répertoires qui contient les Signatures ";
        	            $success = false;
        	        }
        	    }
        	    
        
        	    
            
        	    $signe = $_destinationPath.'/'.$filename.'.png';
            	    error_log ( 'file name' .$signe);
            	    file_put_contents($signe,$imagedata);
            	    $data_comment = array(
            	        "ID" => 0,
            	        "Iduser" => $loggedUser->getIduser(),
            	        "Datesigne" => $dateNow,
            	        "Ip" => $_SERVER['REMOTE_ADDR'],
            	        // "Macadresse" => '',
            	        //"Telconfirmation" => '',
            	        // "Codeconfirmation" => ($loggedUser) ? $loggedUser->getIduser() : "",
            	        "Pathimgsigne" => $_destinationPathhttp
            	    );
            	    $signehttp=$_destinationPathhttp.'/'.$filename.'.png';
            	    $tools_id = $admin_tools->manageSigne($data_comment);
            	    //cree pdf signee
            	   
            	    if($data_posted ["id_job"] >0){
            	    $qb = $this->getEntityManager()->createQueryBuilder();
            	    $qb->select('jb')
            	    ->from('Admin\Entity\Jobbat', 'jb')
            	    ->where('jb.idjob = :id')
            	    ->setParameter('id', $data_posted ['id_job'])
            	    ->orderBy('jb.versionbat', 'DESC');
            	    
            	    $medias = $qb->getQuery()->getResult();
            	    
            	   
            	    if (count($medias) > 0) {
            	        
            	        $media = $this->getEntityManager()->find('Admin\Entity\Media', $medias[0]->getIdmedia());
            	        // $privieuw=$domaine.'/'.$media->getPathname()."/".$job->getJobnumber()."-01-large.jpg?".$cacheId;
            	       // var_dump($media);
            	        $psfsigne=$ROOT_DIR . 'public/' . $media->getPathname() ."/SIGNE_" . $media->getMediaNameBat();
            	      
            	        $pdfbat=$ROOT_DIR . 'public/' . $media->getPathname() . "/" . $media->getMediaNameBat();
            	     
            	        
            	        if (file_exists($pdfbat)) {
            	           
//             	            var_dump("bat".$pdfbat);
//             	            var_dump("bat signe".$psfsigne);
            	            if(copy($pdfbat,$psfsigne )){
            	               $signaturemsg = $admin_tools->addsignetopdf($psfsigne,$signe,$data_posted ['id_job']);
            	               
            	               if($signaturemsg== false){
            	                   $responseJson = array (
            	                       'success' => false,
            	                       'message' => "le fichier bat et proteger par mot de passe",
            	                       'idsigne'=>($tools_id != null)?$tools_id->getId():0
            	                   );
            	                   echo json_encode ( $responseJson );
            	                   // return new JsonModel ( $responseJson );
            	                   exit ();
            	               }
            	                // add to document attacher
            	                $_destinationPath2 = 'public/' . $path_upload . "/" . $folderYear . '/Commande/' . $data_posted ['id_job']  . '/';
            	                $_destinationPath2_signe=$ROOT_DIR . 'public/' . $path_upload . "/" . $folderYear . '/Commande/' . $data_posted ['id_job']  . '/';
            	                $_path = $path_upload . "/" . $folderYear . '/Commande/' . $data_posted ['id_job'] . '/';
            	                $file_name="SIGNE_" . $media->getMediaNameBat();
            	                if (file_exists($psfsigne)) {
            	                    
            	                    if (! file_exists ( $_destinationPath2_signe )) {
            	                        if (! mkdir ( $_destinationPath2_signe, 0777, true )) {
            	                            error_log ( 'Echec lors de la création des répertoires qui contient les pdf...' );
            	                            $message="Echec lors de la création des répertoires qui contient les pdf...";
            	                        }
            	                    }
            	                    if(copy($psfsigne,$_destinationPath2_signe.$file_name )){
                	                $nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
                	               // $_path = $path_upload . "/" . $folderYear . '/Commande/' . $idjob . '/';
                	                $data = array(
                	                    'ID' => 0,
                	                    'job_idJob' => $data_posted ['id_job'],
                	                    'Dategenerated' => new \DateTime(),
                	                    'Isimprimer' => 0,
                	                    'Issigne' => 1,
                	                    'Namedoc' => $file_name,
                	                    'Path' => $_path,
                	                    'Typedocument' => 'BAT',
                	                    'Usergenerated' => $nameUser,
                	                    'Idfkuser'=>$loggedUser->getIduser(),
                	                    'idfksupplier'=>0
                	                );
                	                
                	                $admin_tools->managefileattachement($data);
                	                }
            	               }
            	            }
            	        }
            	        
            	       // $mediapdfsigne = $domaine . '/' . $media->getPathname() . '/' . $media->getMedianamebatsigne() . "?" . $cacheId;
            	    }
            	    
            	    }
            	    //var_dump($data_posted ["devis_id"]);
            	    if($data_posted ["devis_id"] >0){
            	        $idDevis=$data_posted ["devis_id"];
            	        $d = $this->getEntityManager ()->find ( 'Admin\Entity\HdQuote', $data_posted ["devis_id"]);
            	        //var_dump($info);
            	        //get pdf signee
            	        if ($d!=null) {
            	            
            	          //  var_dump($signehttp);
            	        
            	            $info=$admin_tools->generatePdfDevis($data_posted ["devis_id"],2,$signehttp);
            	            if($info!=null){
            	                if (file_exists($info["path"])) {
            	                    $_destinationPath = 'public/' . $path_upload . '/devis/' . $folderYear . '/' . $idDevis . '/';
            	                    if (! file_exists ( $_destinationPath )) {
            	                        if (! mkdir ( $_destinationPath, 0777, true )) {
            	                            error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
            	                        }
            	                    }
            	                    $file_name=$info["name"];
            	                    
            	                    $path_file = $_destinationPath . 'Signe_'.$file_name;
            	                    if(copy($info["path"],$path_file )){
            	                     
            	                            if (! file_exists ( $_destinationPath )) {
            	                                if (! mkdir ( $_destinationPath, 0777, true )) {
            	                                    error_log ( 'Echec lors de la création des répertoires qui contient les avatars...' );
            	                                }
            	                            }
            	                          
            	                            
            	                            // user qui a uploader le fichier
            	                            $idUser = $loggedUser->getIduser ();
            	                            
            	                            $tab = explode ( 'public/', $path_file );
            	                            $nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
            	                            $dNow=new \DateTime ();
            	                            $data_file = array (
            	                                "ID" => 0,
            	                                "FILE_NAME" => $file_name,
            	                                "FILE_DATE" => $dNow,
            	                                "FILE_PATH" => ($tab [1]) ? base64_encode ( $tab [1] ) : null,
            	                                "FILE_TYPE" => "Devis Signé",
            	                                "FILE_DESC" => "Devis Signé par ".$nameUser ." ".$dNow->format ( 'd-m-Y' ) . " à " . $dNow->format ( 'H:i:s' ),
            	                                "FILE_ID_DEVIS" => $idDevis,
            	                                //"FILE_ID_OFFRE" => 0,
            	                                "FILE_ID_USER" => $idUser
            	                            );
            	                            $tools = $admin_tools->manageQuoteFile ( $data_file );
            	                        
//             	                          /  $d=new HdQuote();
            	                            //update quote
            	                            (isset ( $tools )) ? $d->setSigne(1) : '';
            	                            (isset ( $tab [1] )) ? $d->setPathsigne( base64_encode ( $tab [1].'/'.$file_name )) : '';
            	                            $this->getEntityManager ()->persist ( $d );
            	                            $this->getEntityManager ()->flush ();
            	               
            	                    }
            	                }
            	            }
            	           // var_dump($info);
            	           
            	   
            	            
            	            // $mediapdfsigne = $domaine . '/' . $media->getPathname() . '/' . $media->getMedianamebatsigne() . "?" . $cacheId;
            	        }
            	    }
            	    $message="Signature cree avec succès";
            	    $success = true;
	    }
	    
            	   
        	    
	    
	    $responseJson = array (
	        'success' => $success,
	        'message' => $message,
	        'idsigne'=>($tools_id != null)?$tools_id->getId():0
	    );
	    echo json_encode ( $responseJson );
	    // return new JsonModel ( $responseJson );
	    exit ();
	}
	public function documentssignedAction() {
	    
	    $id = ( int ) $this->getEvent ()->getRouteMatch ()->getParam ( 'id' );
	    $authenticationService = new AuthenticationService();
	    $authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
	    $loggedUser = $authenticationService->getIdentity ();
	 
	    
	    return new ViewModel ( array (
	        'id' => $id,
	        'loggedUser' => $loggedUser
	    ) );
	    
	}
	
	
	public function addpdfsigneAction() {
	   
	    $request = $this->getRequest ();
	  
	    $config = $this->getServiceLocator ()->get ( 'config' );
	    $path_files_signe = $config ['module_config'] ['path_files_signe'];
	    $success = false;
	    $message="Erreur";
	    if ($request->isPost ()) {
	        $data_posted = $request->getPost ();
	    
	        
	        $data_files = $request->getFiles ()->toArray ();
	        
	        
// 	            $enseigne = $this->getEntityManager ()->find ( 'User\Entity\EasiEnseigne', $idEnseigne );
// 	            $data_style_enseigne = array (
// 	                "THEME_ID" => $data_posted ["THEME_ID"],
// 	                "THEME_NOM" => $data_posted ["THEME_NOM"],
// 	                "THEME_ORDRE" => $data_posted ["THEME_ORDRE"],
// 	                "THEME_COULEUR_PRIMAIRE" => $data_posted ["THEME_COULEUR_PRIMAIRE"],
// 	                "THEME_COULEUR_SECONDAIRE" => $data_posted ["THEME_COULEUR_SECONDAIRE"],
// 	                "THEME_HEADER" => $data_posted ["THEME_HEADER"],
// 	                "THEME_FOOTER" => $data_posted ["THEME_FOOTER"],
// 	                "THEME_CSS" => $data_posted ["THEME_CSS"],
// 	                "ENSEIGNE_ID" => $enseigne
// 	            );
	            
// 	            $boutique_tools = $this->BoutiqueTools ();
// 	            $id_tools_style_enseigne = $boutique_tools->addStyleEnseigne ( $data_style_enseigne );
// 	            if ($id_tools_style_enseigne > 0) {
	               // $id_boutique = $enseigne->getIdBoutique ()->getId ();
	                if (count ( $data_files ) > 0) {
	                    $file_name = $data_files ['UPLOADED_FILES'] ['name'];
	                  //  $extension = pathinfo ( $file_name, PATHINFO_EXTENSION );
	                    // Remove any characters you don't want
	                    // The below code will remove anything that is not a-z, 0-9 or a dot.
	                   // $file_name = preg_replace ( "/[^a-zA-Z0-9.]/", "", $file_name );
	                    
	                    
	                  
	                    $newNameFile = $path_files_signe . "/" . $file_name;
	                    
	                   
	                    // Create target dir
	                    if (! file_exists ( $path_files_signe )) {
	                        if (! mkdir ( $path_files_signe, 0777, true )) {
	                            error_log ( 'Echec lors de la création des répertoires qui contient les pdf...' );
	                            $message="Echec lors de la création des répertoires qui contient les pdf...";
	                        }
	                    }
	                    
	                    if (move_uploaded_file ( $data_files ["UPLOADED_FILES"] ["tmp_name"], $newNameFile )) {
	                        $message="le chargement de document pdf bien fait...";
	                        $success = true;
	                    }else{
	                            error_log ( 'Echec lors de telechargement du fichier...' );
	                            $message="Echec lors de telechargement du fichier...";
	                    }
	                   
	                }else{
    	                $message="pas de document pdf...";
    	                $success = false;
	                }
// 	            }
	        
	        
	    }
	    $responseJson = array (
	        'success' => $success,
	        'message' => $message
	    );
	    echo json_encode ( $responseJson );
	    // return new JsonModel ( $responseJson );
	    exit ();
	}
}


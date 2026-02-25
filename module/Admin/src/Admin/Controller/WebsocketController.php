<?php


namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\View\Model\ViewModel;
use ElephantIO\Client;
use ElephantIO\Engine\SocketIO\Version2X;
use ElephantIO\Engine\SocketIO\Version1X;
use Zend\Authentication\AuthenticationService;
use Admin\Entity\HdNotifUser;
use Admin\Entity\HdNotification;

class WebsocketController extends AbstractActionController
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
    public function indexAction()
    {
        $viewModel = new ViewModel ();
        $viewModel->setTerminal ( true );
        return $viewModel;
    }
    public function emitAction()
    {
    	$admin_tools = $this->AdminTools ();
    	$request = $this->getRequest ();
    	$success = true;
    	$notifications=array();
    	if ($request->isPost ()) {
    		$data_posted = $request->getPost ();
    		$idUser=(isset($data_posted['ID']) && !empty($data_posted['ID']))?$data_posted['ID']:0;
    		//error_log(print_r($data_posted['ID'],true));
    		if ($idUser>0){
    			
    				$qb = $this->getEntityManager ()->createQueryBuilder ();
    				$qb->select ( 'n' )->from ( 'Admin\Entity\HdNotifUser', 'n' )->where ( 'n.idfkuser = :idfkuser' )->setParameter ( 'idfkuser', $idUser )->andWhere ( 'n.isread = :isread' )->setParameter ( 'isread', 0 )->orderBy ( 'n.id', 'DESC' )->setMaxResults ( 10 );
    				$results = $qb->getQuery ()->getResult ();
    				if (count ( $results ) > 0) {
    					foreach ( $results as $n ) {
    						if ($n->getIdfknotification () != null) {
    							$notif=$n->getIdfknotification ();
    							//$notif= new HdNotification();
    							$notifications [] = array(
    									'id'=>$notif->getId(),
    									'text'=>$notif->getTextnotification(),
    									'strDate'=>$admin_tools->formatageDate ( $notif->getDatenotification ()->format ( 'd-m-Y H:i:s' ) )
    							);
    						}
    					}
    				}
    		}
    	}
    	echo json_encode($notifications);
    	exit();
    	$url='http://localhost:3001';
    	//$engine=new Version1X($url);
    	$engine=new Version2X($url, [
    			'headers' => [
    					'X-My-Header: websocket rocks',
    					'Authorization: Bearer 12b3c4d5e6f7g8h9i'
    			]
    	]);
    	
    	$client = new Client($engine);
    	$client->initialize();
    	$client->emit("new_order", ["FIRSTNAME" => "Mouhssin","LASTNAME" => "Hidaoui"]);
    	$client->close();
    	exit();
    }
    public function notificationAction()
    {
    	$authenticationService = new AuthenticationService();
    	$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
    	$loggedUser = $authenticationService->getIdentity ();
    	
    	$viewModel = new ViewModel (array (
				'loggedUser' => $loggedUser 
		));
    	return $viewModel;
    }
    public function chatAction()
    {
    	$authenticationService = new AuthenticationService();
    	$authenticationService = $this->getServiceLocator ()->get ( 'Zend\Authentication\AuthenticationService' );
    	$loggedUser = $authenticationService->getIdentity ();
    	
    	$viewModel = new ViewModel (array (
				'loggedUser' => $loggedUser 
		));
    	$viewModel->setTerminal ( true );
    	return $viewModel;
    }
}

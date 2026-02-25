<?php

namespace Admin\Tools;

use Zend\Http\Client;
use Zend\Mvc\Controller\Plugin\AbstractPlugin;

/*$GLOBALS = array (
		'urlVtiger' => "http://crm71.ehcg.fr/webservice.php",
		'userName' => "admin",
		'userAccessKey' => "epCBRnM0eiLsnLii" 
);*/
class VtigerTools extends AbstractPlugin {
	protected $glob;
	/*public function __construct() {
		global $GLOBALS;
		$this->glob = & $GLOBALS;
	}*/
	public function setGlobalConfigurationVtiger(){
		$config = $this->getController ()->getServiceLocator ()->get ( 'config' );
		$GLOBALS=$config['vtiger_config'];
		//var_dump($GLOBALS);
		$this->glob =$GLOBALS;
		//return $GLOBALS;
	}
	public function getChallenge() {
		$success = false;
		$challengeToken = null;
		
		$endpointUrl = $this->glob ['urlVtiger'];
		$userName = $this->glob ['userName'];
		
		$client = new Client ( "$endpointUrl?operation=getchallenge&username=$userName", array (
				'maxredirects' => 0,
				'timeout' => 30 
		) );
		$response = $client->send ();
		
		if ($response->isSuccess ()) {
			// the POST was successful
			$bodyResponse = $response->getBody ();
			$jsonResponse = json_decode ( $bodyResponse );
			// var_dump($jsonResponse);
			$success = $jsonResponse->success;
			if ($jsonResponse->success == true) {
				$challengeToken = $jsonResponse->result->token;
				// echo("yes : $challengeToken \n");
			}
		}
		
		return array (
				'success' => $success,
				'challengeToken' => $challengeToken 
		);
	}
	public function login() {
		$success = false;
		$sessionId = $userId = null;
		$configChallenge = $this->getChallenge ();
		if ($configChallenge ['success'] == true) {
			// var_dump($configChallenge);
			
			// access key of the user admin, found on my preferences page.
			$endpointUrl = $this->glob ['urlVtiger'];
			$userName = $this->glob ['userName'];
			$userAccessKey = $this->glob ['userAccessKey'];
			$challengeToken = $configChallenge ['challengeToken'];
			
			// and the challenge token obtained from get challenge result.
			$generatedKey = md5 ( $challengeToken . $userAccessKey );
			
			$client = new Client ();
			$client->setUri ( $endpointUrl );
			$client->setMethod ( 'POST' );
			$client->setParameterPost ( array (
					'operation' => 'login',
					'username' => $userName,
					'accessKey' => $generatedKey 
			) );
			$response = $client->send ();
			
			if ($response->isSuccess ()) {
				$bodyResponse = $response->getBody ();
				$jsonResponse = json_decode ( $bodyResponse );
				$success = $jsonResponse->success;
				if ($jsonResponse->success == true) {
					$sessionId = $jsonResponse->result->sessionName;
					$userId = $jsonResponse->result->userId;
				}
			}
			
			return array (
					'success' => $success,
					'sessionId' => $sessionId,
					'userId' => $userId 
			);
		}
	}
	public function listModules() {
		$success = false;
		$rs = $this->login ();
		if ($rs ['success'] == true) {
			$sessionId = $rs ['sessionId'];
			$userId = $rs ['userId'];
			
			if (isset ( $sessionId ) && isset ( $userId )) {
				$endpointUrl = $this->glob ['urlVtiger'];
				$client = new Client ( "$endpointUrl?sessionName=$sessionId&operation=listtypes", array (
						'maxredirects' => 0,
						'timeout' => 30 
				) );
				$response = $client->send ();
				if ($response->isSuccess ()) {
					// the POST was successful
					$bodyResponse = $response->getBody ();
					$jsonResponse = json_decode ( $bodyResponse );
					$success = $jsonResponse->success;
					if ($jsonResponse->success == true) {
						$modules = $jsonResponse->result->types;
					}
				}
			}
		}
		return array (
				'success' => $success,
				'modules' => $modules 
		);
	}
	public function getModule($moduleName) {
		$success = false;
		$description = null;
		$rs = $this->login ();
		if ($rs ['success'] == true) {
			$sessionId = $rs ['sessionId'];
			$userId = $rs ['userId'];
			
			if (isset ( $sessionId ) && isset ( $userId )) {
				$endpointUrl = $this->glob ['urlVtiger'];
				$params = "sessionName=$sessionId&operation=describe&elementType=$moduleName";
				echo $params . '<br>';
				$client = new Client ( "$endpointUrl?$params", array (
						'maxredirects' => 0,
						'timeout' => 30 
				) );
				$response = $client->send ();
				if ($response->isSuccess ()) {
					// the POST was successful
					$bodyResponse = $response->getBody ();
					
					$jsonResponse = json_decode ( $bodyResponse );
					
					// var_dump($jsonResponse);die();
					
					$success = $jsonResponse->success;
					if ($jsonResponse->success == true) {
						$description = $jsonResponse->result;
					} else {
						echo ('describe object failed: ' . $jsonResponse->error->message . ' - Code : ' . $jsonResponse->error->code);
					}
				}
			}
		}
		return array (
				'success' => $success,
				'description' => $description 
		);
	}
	public function getClientsInfosByCode($code,$first_limit) {
		$results = array ();
		if (isset ( $code ) && $code != 'ALL') {
			$query = "select * from Accounts where cf_715='$code';";
		} elseif ($code = 'ALL') {
			$query = "select * from Accounts where assigned_user_id!='19x91' LIMIT $first_limit,9000;";
		}
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getInfosClientByCode($code) {
		$results = array ();
		if (isset ( $code )) {
			$query = "select * from Accounts where cf_715='$code';";
		}
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getIdClientCrmByCode($code) {
		$results = array ();
		if (isset ( $code )) {
			$query = "select id from Accounts where cf_715='$code';";
		}
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getInfosClientByCodeOrName($code,$name) {
		$results = array ();
		if (isset ( $code )) {
			$query = "select * from Accounts where cf_715='$code' or accountname='$name';";
		}
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	/*
	 * public function getClientInfosByName($accountname) {
	 * $results = array ();
	 * $query = "select * from Accounts where accountname = '$accountname';";
	 * $rs = $this->getQueryInfos ( $query );
	 * if (isset ( $rs ['results'] )) {
	 * $results = $rs ['results'];
	 * }
	 * return $results;
	 * }
	 */
	public function getContactsInfosByClientID($account_id) {
		$results = array ();
		$query = "select * from Contacts where account_id='$account_id';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getContactInfos($account_id,$email) {
		$results = array ();
		$query = "select * from Contacts where account_id='$account_id' and email='$email';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getEmailUserInfosByID($id) {
		$results = array ();
		$query = "select email1 from Users where id='$id';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getUserInfosByID($id) {
		$results = array ();
		$query = "select * from Users where id='$id';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getUsersInfos($id) {
		$results = array ();
		
		if (isset($id)){
			$query = "select * from Users where id='$id';";
		}else{
			$query = "select * from Users;";
		}
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getRDV($sujet,$date,$time,$customer) {
		$results = array ();
		$query = "select * from Calendar where date_start = '$date' ;";
		//$query = "select * from Quotes where id='$num';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getModuleCount($num,$module='P') {
		$results = array ();
		$query = "select count(*) from Potentials where related_to='$num';";
		if($module == 'Q')
			$query = "select count(*) from Quotes where account_id='$num';";
		//	$query = "select count(*) from Potentials as p left join Accounts as a on a.id = p.related_to where a.cf_715='$num';";
		//	
		//$query = "select * from Quotes where id='$num';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getQuotes($num) {
		$results = array ();
		$query = "select ) from Quotes where cf_851='$num';";
		//$query = "select * from Quotes where id='$num';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getQuoteByNumber($num) {
		$results = array ();
		$query = "select * from Quotes where cf_851='$num';";
		//$query = "select * from Quotes where id='$num';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	//
	public function getProducts() {
		$results = array ();
		$query = "select * from Products;";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getUserByEmail($email1) {
		$results = array ();
		$query = "select * from Users where email1='$email1';";
		$rs = $this->getQueryInfos ( $query );
		if (isset ( $rs ['results'] )) {
			$results = $rs ['results'];
		}
		return $results;
	}
	public function getQueryInfos($query) {
		$success = false;
		$results = null;
		if (isset ( $query ) && ! empty ( $query )) {
			$rs = $this->login ();
			if ($rs ['success'] == true) {
				$sessionId = $rs ['sessionId'];
				$userId = $rs ['userId'];
				if (isset ( $sessionId ) && isset ( $userId )) {
					$endpointUrl = $this->glob ['urlVtiger'];
					// urlencode to as its sent over http.
					$queryParam = urlencode ( $query );
					// sessionId is obtained from login result.
					$params = "sessionName=$sessionId&operation=query&query=$queryParam";
					
					$client = new Client ( "$endpointUrl?$params", array (
							'maxredirects' => 0,
							'timeout' => 30 
					) );
					$response = $client->send ();
					if ($response->isSuccess ()) {
						// the POST was successful
						$bodyResponse = $response->getBody ();
						
						$jsonResponse = json_decode ( $bodyResponse );
						
						// var_dump ( $jsonResponse );
						// die ();
						
						$success = $jsonResponse->success;
						if ($jsonResponse->success == true) {
							$results = $jsonResponse->result;
						} else {
							echo ('describe object failed: ' . $jsonResponse->error->message . ' - Code : ' . $jsonResponse->error->code);
						}
					}
				}
			}
		}
		return array (
				'success' => $success,
				'results' => $results 
		);
	}
	public function createData($moduleName, $objectJson, $operation) {
		$success = $results = false;
		$rs = $this->login ();
		if ($rs ['success'] == true) {
			$sessionId = $rs ['sessionId'];
			$userId = $rs ['userId'];
			if (isset ( $sessionId ) && isset ( $userId )) {
				$endpointUrl = $this->glob ['urlVtiger'];
				$params = array (
						"sessionName" => $sessionId,
						"operation" => $operation,
						"element" => $objectJson,
						"elementType" => $moduleName 
				);
				
				//$params = array("sessionName"=>$sessionId, "operation"=>'delete', "id"=>'4x395728');
				
				$client = new Client ();
				$client->setUri ( $endpointUrl );
				$client->setMethod ( 'POST' );
				$client->setParameterPost ( $params );
				$response = $client->send ();
			//	die();
				if ($response->isSuccess ()) {
					$bodyResponse = $response->getBody ();			
					$jsonResponse = json_decode ( $bodyResponse );
					
					$success = $jsonResponse->success;
				//	var_dump($objectJson,$jsonResponse);exit;
					if ($jsonResponse->success == true) {
						$results = $jsonResponse->result;
						//var_dump($results);
					}else{
						error_log($response->getBody ());
					}
					
					//$savedObject = $jsonResponse ['result'];
					//$id = $savedObject ['id'];
				}
			}
		}
		return array (
				'success' => $success,
				'results' => $results
		);
	}
}
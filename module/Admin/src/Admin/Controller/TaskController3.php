<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Zend\View\Model\JsonModel;
use Admin\Entity\User;
use Admin\Entity\HdTypeFrs;
use Admin\Entity\HdTypeFiles;
use Admin\Entity\HdFacture;
use Admin\Entity\HdFactureLigne;
use Admin\Entity\HdTemplateMailConf;
use Admin\Entity\HdHistoryMail;
use Admin\Entity\HdQuote;
use Admin\Entity\Job;
use Zend\Session\Container;
use Admin\Entity\HdFactureEtat;
use Admin\Entity\HdMarkTrack;
use Zend\Debug\Debug;
use Zend\Stdlib\DateTime;



class TaskController extends AbstractActionController
{
	protected $em = null;
	/**
	 * getEntityManager
	 */
	public function getEntityManager()
	{
		if (null === $this->em) {
			$this->em = $this->getServiceLocator()->get('doctrine.entitymanager.orm_default');
		}
		return $this->em;
	}

	public function indexAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");
		$sujets = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['statut' => 5, 'expertCode' => $loggedUser->getRepresentativecode()]);
		$qbTr = $this->getEntityManager()->createQueryBuilder();
		$qbTr->select('t')->from('Admin\Entity\HdTache', 't')->where("t.statut IN (:statuts)")->setParameter('statuts', [$admin_tools::TACHE_PLANIFIE, $admin_tools::TACHE_REPORTE])
			->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TRANSFERT)->andWhere('t.dateDebut = :dateDebut')->setParameter('dateDebut', $date1)
			->andWhere('t.expertCode = :CommercialCode')->setParameter('CommercialCode', $loggedUser->getRepresentativecode());
		$tachesTr = $qbTr->getQuery()->getResult();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'r'
		))->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1');
		$results = $qb->getQuery()->getResult();
		$motifs = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheListeValeur')->findBy(['type' => 'motif'], ['ordre' => 'ASC']);

		return new ViewModel(['loggedUser' => $loggedUser, 'motifs' => $motifs, 'nbTransfert' => count($tachesTr), 'rep' => $results]);
	}

	public function dtTacheAction()
	{
		$cond1 = 0;
		$cond2 = 0;
		$mydata = [];
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCustomer = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		if ($loggedUser == NULL) // || ($loggedUser != NULL && $loggedUser->getRankuser() != 3)
			return $this->redirect()->toRoute("login");
		$isRDV = $isWithoutRDV = $allRDV = $isTransfert = false;
		$task = $tachesTr = [];
		$admin_tools = $this->AdminTools();

		$doq = $this->getEntityManager()->createQueryBuilder();
		$doq->select('ht')->from('Admin\Entity\HdTache', 'ht')->where('ht.action = :action')->setParameter('action', 'Tache')
			->andWhere(
				$doq->expr()->orX(
					$doq->expr()->eq('ht.statut', ':statut1'),
					$doq->expr()->eq('ht.statut', ':statut2')
				)
			)
			->setParameter('statut1', 'Planifié')
			->setParameter('statut2', 'Reporté');

		$result = $doq->getQuery()->getResult();
		foreach ($result as $res) {
			// $sujet = $res->getSujet();
			// $commercial_name = $res->getCommercialName();
			// array_push($mydata, $commercial_name);
			$currentDate = DateTime::createFromFormat('Y-m-d', date('Y-m-d'));

			// Get the current month and year separately
			$currentMonth = $currentDate->format('m');
			$currentYear = $currentDate->format('Y');
			$currentDay = $currentDate->format('d');

			$date = $res->getDateDebut();
			$date_new = $date->format('Y-m-d H:i:s');
			$year = date('Y', strtotime($date_new));
			$month = date('m', strtotime($date_new));
			$day = date('d', strtotime($date_new));

			$date3 = DateTime::createFromFormat('d/m/Y', "$currentDay/$currentMonth/$currentYear");
			$date4 = DateTime::createFromFormat('d/m/Y', "$day/$month/$year");

			// Calculate the difference in days
			$interval = $date3->diff($date4);
			$daysDifference = intval($interval->format('%a'));

			$todayAt00 = new DateTime('now');
			$todayAt00->setTime(0, 0, 0)->format('Y-m-d H:i:s');

			if ($daysDifference > 59 && $daysDifference < 90) {
				$qbrp2 = $this->getEntityManager()->createQueryBuilder();
				$qbrp2->select('r')->from('Admin\Entity\HdTacheReport', 'r')->where('r.idTache = :idTache')->setParameter('idTache', $res->getId())
					->andWhere('r.motif != :motif')->setParameter('motif', 'Non prise en charge')->orderBy('r.dateReport', 'DESC');
				$reports1 = $qbrp2->getQuery()->getResult();
				$reportMotif = $reports1 != null ? $reports1[0]->getMotif() : '';
				$reportDate = $reports1 != null ? $reports1[0]->getDateReport() : '';

				$daysDifference10 = '';
				$counter = 0;
				if ($reportDate) {
					$date10 = $reportDate;
					$date_new10 = $date10->format('Y-m-d H:i:s');
					$year10 = date('Y', strtotime($date_new10));
					$month10 = date('m', strtotime($date_new10));
					$day10 = date('d', strtotime($date_new10));

					$date30 = DateTime::createFromFormat('d/m/Y', "$currentDay/$currentMonth/$currentYear");
					$date40 = DateTime::createFromFormat('d/m/Y', "$day10/$month10/$year10");

					$interval10 = $date30->diff($date40);
					$daysDifference10 = intval($interval10->format('%a'));
					/////
					// if ($counter == 0) {
					// 	if ($daysDifference >= 60 && $daysDifference10 >= 60 && $res->getStatut() == 'Reporté') {
					// 		$todayAt00 = new DateTime('now');
					// 		$todayAt00->setTime(0, 0, 0)->format('Y-m-d H:i:s');

					// 		$res->setDateDebut($todayAt00);
					// 		$this->getEntityManager()->persist($res);
					// 		$this->getEntityManager()->flush();
					// 	}

					// 	// $report_data = ['Date' => $todayAt00, 'Motif' => 'test'];
					// 	// $admin_tools->manageTaskReport($report_data);
					// }

					$counter++;
				}

				// if($res->getId() == 31276){
				$admin_tools->manageTaskReport(['ID' => 31276, 'Date' => $todayAt00, 'Motif' => 'client non contacté']);
				// }

				array_push($mydata, [
					'diffday' => intval($daysDifference), 'statut' => $res->getStatut(),
					'id' => $res->getId(), "reportMotif" => $reportMotif, "reportDate" => $daysDifference10
				]);
			}
			// $mydata = ["$currentDay/$currentMonth/$currentYear", "$day/$month/$year"];

			// if ($daysDifference >= 60 && $res->getStatut() == 'Planifié') {
			// 	$todayAt00 = new DateTime('now');
			// 	$todayAt00->setTime(0, 0, 0)->format('Y-m-d H:i:s');

			// 	$res->setDateDebut($todayAt00);
			// 	$this->getEntityManager()->persist($res);
			// 	$this->getEntityManager()->flush();
			// }
			if (intval($year) == 2022) {
				$statut = "Terminé";
				$res->setStatut($statut);
				$this->getEntityManager()->persist($res);
				$this->getEntityManager()->flush();
			}
			sort($mydata);
		}

		////////////////////////////////////

		$doq2 = $this->getEntityManager()->createQueryBuilder();
		$doq2->select('hdt')->from('Admin\Entity\HdTache', 'hdt')->where('hdt.action = :action')->setParameter('action', 'Tache')
			->andWhere(
				$doq2->expr()->orX(
					$doq2->expr()->eq('hdt.statut', ':statut1'),
					$doq2->expr()->eq('hdt.statut', ':statut2')
				)
			)
			->setParameter('statut1', 'Planifié')
			->setParameter('statut2', 'Reporté');

		$result2 = $doq2->getQuery()->getResult();
		foreach ($result2 as $res2) {

			if ($res2->getStatut() == "Planifié") {

				$date_plan = $res2->getDateDebut();
				$date_new_plan = $date_plan->format('Y-m-d');

				$timestamp_date_debut = strtotime($date_new_plan);

				$year_plan = date('Y', strtotime($date_new_plan));

				$current_date = date('Y-m-d');

				$timestamp_current_date = strtotime($current_date);

				// Comparaison des deux timestamps

				if ($timestamp_current_date > $timestamp_date_debut && intval($year_plan) == 2023) {

					$statut = "Reporté";
					$res2->setStatut($statut);

					$date_new_new = new \DateTime($current_date);

					$res2->setDateDebut($date_new_new);
					$this->getEntityManager()->persist($res2);
					$this->getEntityManager()->flush();
				}
			}
		}

		// reporter toutes les anciennes taches
		//s		$admin_tools->reportOldTasks();
		//		$admin_tools->createAutoTask('Relance','Relance devis',1641);
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$date2 = (new \DateTime)->format("Y-m-d 23:59:59");
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTache', 't')->leftJoin('t.idDevis', 'q');




		if ($idCustomer == 0) {
			$cond1 = 1;

			$qb->where("t.dateDebut BETWEEN :date1 AND :date2")->setParameter('date1', $date1)->setParameter('date2', $date2);
		}




		$request = $this->getRequest();

		// Debug::dump($request->isPost ());


		// Debug::dump($request->isPost ()); || Return true

		if ($request->isPost()) {
			$filtre = $request->getPost();
			if (isset($filtre['START_DATE']) && isset($filtre['END_DATE'])) {
				$date1 = \DateTime::createFromFormat("Y-m-d H:i:s", $filtre['START_DATE'] . ' 00:00:00');
				$date2 = \DateTime::createFromFormat("Y-m-d H:i:s", $filtre['END_DATE'] . ' 23:59:59');
			}
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('t')->from('Admin\Entity\HdTache', 't')->leftJoin('t.idDevis', 'q')->where("t.dateDebut BETWEEN :date1 AND :date2")->andWhere("q.quotestatus <> :status")
				->setParameter('date1', $date1)->setParameter('date2', $date2)->setParameter('status', 'Accepté');
			//			var_dump($filtre,$date1,$date2);exit;


			// $qb->select ( 't' )->from ( 'Admin\Entity\HdTache', 't' );//->where ( "t.dateDebut BETWEEN :date1 AND :date2" )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
			//			var_dump($filtre,$date1,$date2);exit;



			$cond1 = $filtre['START_DATE'];
			$cond1 = $filtre['ignore'];
			if (!isset($filtre['ignore'])) {
				// $qb->where ( "t.dateDebut BETWEEN :date1 AND :date2" )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
				if (isset($filtre['source']) && !empty($filtre['source'])) {
					$qb->andWhere('t.source LIKE :source')->setParameter('source', '%' . $filtre['source'] . '%');
				}

				error_log('$admin_tools::TACHE_TRANSFERT' . $admin_tools::TACHE_TRANSFERT);
				if (isset($filtre['type']) && !empty($filtre['type'])) {
					if (in_array($filtre['type'], [$admin_tools::TACHE_TACHE, $admin_tools::TACHE_TRANSFERT])) {
						if ($filtre['type'] == $admin_tools::TACHE_TRANSFERT)
							$isTransfert = true;
						$qb->andWhere('t.action LIKE :action')->setParameter('action', $filtre['type']);
					} elseif ($filtre['type'] == 'RDV') {
						$allRDV = true;
						$qb->andWhere('t.action LIKE :action')->setParameter('action', $filtre['type']);
					} elseif ($filtre['type'] == 'Téléphonique') {
						$allRDV = true;
						$qb->andWhere('t.type LIKE :type')->setParameter('type', $filtre['type'])->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_RDV);
					} elseif ($filtre['type'] == 'Planifié') {
						$allRDV = true;
						$qb->andWhere('t.statut IN (:statut)')->setParameter('statut', [$filtre['type'], $admin_tools::TACHE_REPORTE])->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_RDV);
					} elseif ($filtre['type'] == 'ACreer') {
						$isRDV = true;
						$qbr = $this->getEntityManager()->createQueryBuilder();
						$qbr->select('t')->from('Admin\Entity\HdTache', 't')->where('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV)
							->andWhere('t.commercialCode = :CommercialCode')->setParameter('CommercialCode', $loggedUser->getRepresentativecode())
							->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_PLANIFIE)->orderBy('t.dateDebut', 'DESC')->groupBy('t.idCustomer');
						$rdv = $qbr->getQuery()->getResult();
						if (count($rdv) > 0) { //var_dump($rdv[0]->getDateDebut()->format('Y-m-d H:i:s'));exit;
							foreach ($rdv as $r) {
								//	var_dump($r->getDateDebut() , date('Y-m-d H:i:s', strtotime('-2 months')),$r->getDateDebut()->format('Y-m-d H:i:s') < date('Y-m-d H:i:s', strtotime('-2 months')));
								if ($r->getDateDebut()->format('Y-m-d H:i:s') < date('Y-m-d H:i:s', strtotime('-2 months'))) {
									$task[] = $r;
								}
							}
						}
						//	$qb->andWhere ( 't.statut LIKE :statut' )->setParameter ( 'statut', $filtre ['type'] )->andWhere ( 't.action LIKE :action' )->setParameter ( 'action', 'RDV' );
					} elseif ($filtre['type'] == 'sansRDV') {
						$isWithoutRDV = true;
						$debutAnnee = \DateTime::createFromFormat("Y-m-d H:i:s", (new \DateTime())->format("Y") . '-01-01 00:00:00');
						$qbt = $this->getEntityManager()->createQueryBuilder();
						$res = $qbt->select('t')
							->from('Admin\Entity\HdTache', 't')
							->where('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV)->andWhere("t.dateDebut >= :date1")->setParameter('date1', $debutAnnee)
							->groupBy('t.idCustomer')->getQuery()->getResult();
						//		var_dump ($res);
						$ids = [];
						foreach ($res as $c) {
							if ($c->getIdCustomer() != null)
								$ids[] = $c->getIdCustomer()->getIdcustomer();
						}
						//		var_dump ($ids);exit;
						$qbc  = $this->getEntityManager()->createQueryBuilder();
						$qbc->select('c')
							->from('Admin\Entity\Customer', 'c')
							->where('c.idcustomer NOT IN (:dql)')->setParameter('dql', $ids)
							->andWhere('c.representative = :CommercialCode')->setParameter('CommercialCode', $loggedUser->getRepresentativecode());
						$task = $qbc->getQuery()->getResult();
						//		var_dump ( count($linked) );
						//		$qb->andWhere ( 't.statut LIKE :statut' )->setParameter ( 'statut', $filtre ['type'] )->andWhere ( 't.action LIKE :action' )->setParameter ( 'action', 'RDV' );
					} elseif ($filtre['type'] == 'Relance BAT') {
						$qb->andWhere('t.type LIKE :type')->setParameter('type', 'Relance')->andWhere('t.sujet LIKE :sujet')->setParameter('sujet', 'Relance BAT');
						// $cond1 = 'baaat';
						// $qb->andWhere('t.type LIKE :type')->setParameter('type', $admin_tools::TACHE_RELANCE)->andWhere('t.idJob IS NOT NULL')
						// 	->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
						// $dqlQuery = $qb->getQuery();
						// // Obtenez le SQL à partir de la requête DQL générée par Doctrine
						// $sql = $dqlQuery->getSQL();
						// $cond2 = [$admin_tools::TACHE_TACHE, $admin_tools::TACHE_RELANCE];
					} elseif ($filtre['type'] == 'Relance devis') {
						$qb->andWhere('t.type LIKE :type')->setParameter('type', 'Relance')->andWhere('t.sujet LIKE :sujet')->setParameter('sujet', 'Relance devis');

						// $qb->andWhere('t.type LIKE :type')->setParameter('type', $admin_tools::TACHE_RELANCE)->andWhere('t.idJob IS NULL')->andWhere('t.idDevis IS NOT NULL')
						// 	->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
					} elseif ($filtre['type'] == 'Anomalie') {
						$qb->andWhere('t.sujet LIKE :sujet')->setParameter('sujet', 'Anomalie');

						// $qb->andWhere('t.type LIKE :type')->setParameter('type', $admin_tools::TACHE_RELANCE)->andWhere('t.idJob IS NULL')->andWhere('t.idDevis IS NOT NULL')
						// 	->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
					} elseif ($filtre['type'] == 'Appel') {
						$qb->andWhere('t.type LIKE :type')->setParameter('type', 'Appel')->andWhere('t.sujet LIKE :sujet')->setParameter('sujet', 'Appel');

						// $qb->andWhere('t.type LIKE :type')->setParameter('type', $admin_tools::TACHE_RELANCE)->andWhere('t.idJob IS NULL')->andWhere('t.idDevis IS NOT NULL')
						// 	->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
					} else {
						$qb->andWhere('t.type LIKE :type')->setParameter('type', $filtre['type'])->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
					}
					//	var_dump($isRDV);exit;
				} else {
					if ($filtre['statut'] == 'Planifié') {
						$qb->where("t.dateDebut BETWEEN :date1 AND :date2")->setParameter('date1', $date1)->setParameter('date2', $date2);
						$qb->andWhere('t.action != :action')->setParameter('action', $admin_tools::TACHE_RDV);
						// var_dump($qb); die;
					} else if ($filtre['statut'] == 'Reporté') {
						$qb->andWhere('t.action != :action')->setParameter('action', $admin_tools::TACHE_RDV);
					}
				}
				if (isset($filtre['statut']) && !empty($filtre['statut'])) {
					$qb->andWhere('t.statut = :statut')->setParameter('statut', $filtre['statut']);
				} elseif (!$allRDV) {
					$qb->andWhere('t.statut not in (:statut)')->setParameter('statut', [$admin_tools::TACHE_TERMINE, $admin_tools::TACHE_ENCOURS]);
				}
				$codeCommercial = (isset($filtre['commercial']) && !empty($filtre['commercial'])) ? $filtre['commercial'] : [];
				//		var_dump($filtre,$codeCommercial);exit;
				if (count($codeCommercial) > 0) {
					$orExpert = '';
					if ($isTransfert)
						$orExpert = ' or t.expertCode IN (:commercialcode)';
					$qb->andWhere('t.commercialCode IN (:commercialcode)' . $orExpert)->setParameter('commercialcode', $codeCommercial);
				}
				if (isset($filtre['client']) && !empty($filtre['client'])) {
					$qb->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $filtre['client']);
				}
				if (isset($filtre['FILTER_CONTACT']) && !empty($filtre['FILTER_CONTACT'])) {
					$qb->andWhere('t.idContact = :idContact')->setParameter('idContact', $filtre['FILTER_CONTACT']);
				}
			} else {
				if (isset($filtre['client']) && !empty($filtre['client'])) {
					$qb->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $filtre['client']);
				} else {
					$qb->setMaxResults(1000);
				}
				if (isset($filtre['FILTER_CONTACT']) && !empty($filtre['FILTER_CONTACT'])) {
					$qb->andWhere('t.idContact = :idContact')->setParameter('idContact', $filtre['FILTER_CONTACT']);
				}
			}

			$qbTr = $this->getEntityManager()->createQueryBuilder();
			$qbTr->select('t')->from('Admin\Entity\HdTache', 't')->where("t.statut IN (:statuts)")->setParameter('statuts', [$admin_tools::TACHE_PLANIFIE, $admin_tools::TACHE_REPORTE])
				->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TRANSFERT)->andWhere('t.dateDebut = :dateDebut')->setParameter('dateDebut', $date1)
				->andWhere('t.expertCode = :CommercialCode')->setParameter('CommercialCode', $loggedUser->getRepresentativecode());
			$tachesTr = $qbTr->getQuery()->getResult();
		} else {
			// var_dump(1); exit;

			$qb->andWhere("q.quotestatus <> :status")->setParameter('status', 'Accepté');

			if ($idCustomer > 0) {
				$qb->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $idCustomer)->andWhere('t.action != :action')->setParameter('action', $admin_tools::TACHE_RDV);
			} else
				$qb->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE)->andWhere('t.statut not in (:statut)')->setParameter('statut', [$admin_tools::TACHE_TERMINE, $admin_tools::TACHE_ENCOURS])->setMaxResults(300);
		}

		if (!$isRDV && !$isWithoutRDV) {
			if ($loggedUser->getRankuser() != 3 && !$allRDV && $idCustomer == null) {
				$orExpert = '';
				if ($isTransfert)
					$orExpert = ' or t.expertCode = :CommercialCode';
				$qb->andWhere('t.commercialCode = :CommercialCode' . $orExpert)->setParameter('CommercialCode', $loggedUser->getRepresentativecode());
			}
			$task = $qb->getQuery()->getResult();
		}
		$tabjson = array();
		//	var_dump(count ( $cmd ));exit;
		if (count($task) > 0) {
			foreach ($task as $k => $t) {
				// $s=new HdSupplier();
				$tabvalues = array();
				if ($isWithoutRDV) {
					$tabvalues[] = '';
					$tabvalues[] = '';
					$tabvalues[] = '';
					$tabvalues[] = '';
					$tabvalues[] = '';
					$tabvalues[] = '';
					$tabvalues[] = '';
					//		$tabvalues [] = '';
					//		$tabvalues [] = $t->getNamecustomer();
					$customerType = '<span class="badge" style="background-color: #8e5fa2;">C</span>';
					if ($t->getTypeclient() == 'Prospect')
						$customerType = '<span class="badge">P</span>';
					elseif ($t->getTypeclient() == 'Suspect')
						$customerType = '<span class="badge">S</span>';
					$tabvalues[] = '<a target="_blank" href="/fiche_client/' . $t->getIdcustomer() . '" style="color: #337ab7;">' . $customerType . ' ' . $t->getNamecustomer() . '</a>'; //->getName()
					$tabvalues[] = '';
					//	$rep = $this->getEntityManager ()->find ( 'Admin\Entity\Representative', $data ['Client'] );
					$tabvalues[] = $t->getRepresentative();
					//		$tabvalues [] = '';
					//		$tabvalues [] = '';
					//		$tabvalues [] = '';
					$tabvalues[] = '';
					$btn_creer = '<a onclick="getFormTask(0,3)" data-toggle="tooltip" title="Créer un rendez-vous" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> Créer RDV</a>';
					//		$btn_historique = '<a target="_blank" href="" data-toggle="tooltip" title="Historique compte-rendus" class="btn btn-xs btn-warning"><i class="fa fa-plus"></i> Compte-rendus</a>';
					//		$btn_historique = '<a target="_blank" href="" data-toggle="tooltip" title="Dupliquer" class="btn btn-xs btn-warning purple"><i class="fa fa-plus"></i> Dupliquer</a>';

					$tabvalues[] = $btn_creer; // . $btn_historique;
				} else {
					$checkbox = $idCustomer > 0 ? '<span title="#' . $t->getId() . '">' . ($k + 1) . '</span>' : ($t->getStatut() != $admin_tools::TACHE_TERMINE ? '<input type="checkbox" title="#' . $t->getId() . '" class="checkboxes" value="' . $t->getId() . '" />' : '');
					$tabvalues[] = $checkbox; //
					$id = $t->getId();
					$devis = $btn_print = $diff = '';

					if ($t->getIdJob() != null) {
						$bgColor = '#007e72';
						//		if($t->getIdDevis ()->getQuotestatus() == $admin_tools::DEVIS_ENREGISTRE)//style="background-color: '.$bgColor.';"
						//			$bgColor = "primary";//'#9e9e9e';

						$devis = ' <span class="badge badge-' . $bgColor . '" style="background-color: ' . $bgColor . ';"><a  target="_blank" href="/commande/' . $t->getIdJob()->getIdjob() . '" style="">' . $t->getIdJob()->getJobnumber() . '</a></span>';
						$btn_print = ' <a target="_blank" href="/pdf_orderfab/' . $t->getIdJob()->getIdjob() . '" data-toggle="tooltip" title="Visualiser ordre de fab" class="btn btn-xs btn-' . $bgColor . ' red"><i class="fa fa-file-pdf-o"></i></a>';
						if ($t->getIdJob()->getJobstatesid()->getId() == 4)
							$devis .= '<span class="badge" style="background-color: bisque;"><i class="fa fa-warning" style="color:red" data-toggle="tooltip" title="BAT refusé"></i></span>';
					} elseif ($t->getIdDevis() != null) {
						$id = $t->getIdDevis()->getId();
						$detail = $idCustomer > 0 ? '' : '<span class="row-details row-details-close" dataid="' . $t->getIdDevis()->getId() . '" id="' . $t->getId() . '"></span>';
						/*	$bgColor = "warning";//'#007e72';
						if($t->getIdDevis ()->getQuotestatus() == $admin_tools::DEVIS_ENREGISTRE)//style="background-color: '.$bgColor.';"
							$bgColor = "primary";//'#9e9e9e';*/
						$bgColor = $admin_tools->getClassEtatDevis($t->getIdDevis()->getQuotestatus());
						$devis = $detail . '<span class="badge badge-' . $bgColor . '" >Devis <a  target="_blank" href="/edit_devis/' . $t->getIdDevis()->getId() . '" style="">' . $t->getIdDevis()->getQuotenumber() . '</a></span>';
						$btn_print = ' <a target="_blank" href="/pdf_devis/' . $t->getIdDevis()->getId() . '" data-toggle="tooltip" title="Visualiser le devis" class="btn btn-xs red"><i class="fa fa-file-pdf-o"></i></a>';
					}
					$tabvalues[] = $id;
					$colorType = "#607D8B";
					if ($t->getType() == $admin_tools::TACHE_ANOMALIE)
						$colorType = "#4caf50";
					elseif ($t->getType() == $admin_tools::TACHE_APPEL)
						$colorType = "#ff5722";
					$tabvalues[] = $t->getAction() . ($t->getType() != null ? ' <i class="fa fa-caret-right"></i> <span class="badge" style="background-color: ' . $colorType . ';">' . $t->getType() . '</span>' : '') . $devis . $btn_print;
					$source = explode(" ", $t->getSource());
					if (count($source) > 1)
						$source[0] = end($source);
					$tabvalues[] = '<div style="max-width: 70px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis" title="' . $t->getSource() . '">' . $source[0] . '</div>';
					$badge = 'danger';
					if ($t->getStatut() == $admin_tools::TACHE_PLANIFIE)
						$badge = 'warning';
					elseif ($t->getStatut() == $admin_tools::TACHE_ENCOURS)
						$badge = 'primary';
					elseif ($t->getStatut() == $admin_tools::TACHE_TERMINE)
						$badge = 'success';
					$crendu = str_replace('"', "'", $t->getCompteRendu());
					$dtDebut = $t->getDateDebut() != null ? $t->getDateDebut()->format('Y-m-d') : '';
					$comment = str_replace('"', "'", $t->getCommentaire());
					if ($t->getAction() == $admin_tools::TACHE_RDV) {
						if ($crendu != null) {
							$crendu = "<div class='margin-bottom-5'><i class='fa fa-pencil'></i> Compte-rendu :</div> <div class='input-group'>$crendu</div>";
							$crendu = '<button type="button" class="btn btn-circle btn-xs purple popovers"  data-container="body" data-trigger="hover" data-html="true"  data-placement="top"  data-content="' . $crendu . '"><i class="icon-pencil"></i></button>';
						}
						$dtDebut = $t->getDateDebut() != null ? $t->getDateDebut()->format('Y-m-d') : '';
						$diff = (new \DateTime())->diff($t->getDateDebut())->format("%a");
						$diff = $diff < 2 && $t->getStatut() != $admin_tools::TACHE_TERMINE ? ' <i class="fa fa-warning danger" style="color: #ff5722;">' . (new \DateTime())->diff($t->getDateDebut())->format("%a") . 'j</i>' : '';
					}
					if ($comment != null) {
						$comment = "<div class='input-group'>$comment</div>";
						$comment = '<button type="button" class="btn btn-circle btn-xs blue-hoki popovers"  data-container="body" data-trigger="hover" data-html="true"  data-placement="top"  data-content="' . $comment . '"><i class="icon-envelope" style="font-size: 10px;"></i></button>';
					}
					$dtCrea = $t->getDateCreation() != null ? $t->getDateCreation()->format("d-m-Y H:i:s") : '--';
					$dtModif = $t->getDateModification() != null ? $t->getDateModification()->format("d-m-Y H:i:s") : '--';
					$nextT = $prevT = '';
					if ($t->getIdCustomer() != null) {
						$qbnext = $this->getEntityManager()->createQueryBuilder();
						$qbnext->select('t')->from('Admin\Entity\HdTache', 't')->where("t.dateDebut > :date1")->setParameter('date1', $t->getDateDebut());
						$qbnext->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $t->getIdCustomer()->getIdcustomer())->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
						$qbnext->orderBy('t.dateDebut', 'ASC')->setMaxResults(1);
						$nextTask = $qbnext->getQuery()->getResult();
						$nextT = $nextTask != null ? '<br>Date de la prochaine : ' . $nextTask[0]->getAction() . ' - ' . $nextTask[0]->getCommercialName() . ' le ' . $nextTask[0]->getDateDebut()->format('d/m/Y') : '';

						$qbprev = $this->getEntityManager()->createQueryBuilder();
						$qbprev->select('t')->from('Admin\Entity\HdTache', 't')->where("t.dateDebut < :date1")->setParameter('date1', $t->getDateDebut());
						$qbprev->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $t->getIdCustomer()->getIdcustomer())->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
						$qbprev->orderBy('t.dateDebut', 'DESC')->setMaxResults(1);
						$prevTask = $qbprev->getQuery()->getResult();
						$prevT = $prevTask != null ? '<br>Date de la précédente : ' . $prevTask[0]->getAction() . ' - ' . $prevTask[0]->getCommercialName() . ' le ' . $prevTask[0]->getDateDebut()->format('d/m/Y') : '';
					}

					$infoDates = "<div class='input-group'>Date création : $dtCrea<br>Date modification : $dtModif $nextT $prevT</div>";
					$infoDates = '<button type="button" class="btn btn-circle btn-xs grey-cascade popovers"  data-container="body" data-trigger="hover" data-html="true"  data-placement="top"  data-content="' . $infoDates . '"><i class="icon-calendar" style="font-size: 10px;"></i></button>';

					$tabvalues[] = '<span class="badge badge-' . $badge . '">' . $t->getStatut() . '</span>';
					$descriptif = str_replace('"', "'", $t->getDescriptif());
					if ($descriptif != null && $t->getSujet() != 'Autres') {
						$descriptif = "<div class='input-group'><b>" . $t->getSujet() . ":</b><br>$descriptif</div>";
						$descriptif = '<button type="button" class="btn btn-circle btn-xs popovers"  data-container="body" data-trigger="hover" data-html="true"  data-placement="top"  data-content="' . $descriptif . '"><i class="fa fa-ellipsis-h"></i></button>';
					}
					$sujet = $t->getSujet() . ' ' . $descriptif;
					if ($t->getSujet() == 'Autres') {
						$sujet = $t->getDescriptif();
						$sujet = '<span style="overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;max-width:300px"  title="' . $sujet . '">' . $sujet . '</span>';
					}
					//			$sujets = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTacheListeValeur' )->findBy ( ['type' => 'sujet','code'=>$t->getSujet()] );
					//			$tabvalues [] = ($sujets!=null && $t->getSujet()!='AUTRES'?$sujets[0]->getLibelle():'') . $descriptif;
					$tabvalues[] = $sujet;
					$tabvalues[] = $dtDebut . $diff;
					//			$tabvalues [] = $t->getDateEcheance () != null ? $t->getDateEcheance ()->format ( 'd-m-Y h:i' ):'';
					$customerType = '<span class="badge" style="background-color: #8e5fa2;" data-toggle="tooltip" title="Client">C</span>';
					if ($t->getIdCustomer() != null && $t->getIdCustomer()->getTypeclient() == 'Prospect')
						$customerType = '<span class="badge" data-toggle="tooltip" title="Prospect">P</span>';
					elseif ($t->getIdCustomer() != null && $t->getIdCustomer()->getTypeclient() == 'Suspect')
						$customerType = '<span class="badge" data-toggle="tooltip" title="Suspect">S</span>';
					$tabvalues[] = $t->getIdCustomer() != null ? '<div style="max-width: ' . ($idCustomer > 0 ? '70' : '220') . 'px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis">' . $customerType . ' <a target="_blank" href="/fiche_client/' . $t->getIdCustomer()->getIdcustomer() . '" style="color: #337ab7;" data-toggle="tooltip" title="' . $t->getIdCustomer()->getNamecustomer() . ' (' . $t->getIdCustomer()->getRepresentative() . ')">' . $t->getIdCustomer()->getNamecustomer() . '</a></div>' : ''; //->getName()
					$phone = '';
					if ($t->getPhone() != null)
						$phone = '<span class="badge" style="background-color: #607D8B;"><i class="fa fa-phone" style="font-size: 11px;"></i>| ' . $t->getPhone() . '</span> ';
					$tabvalues[] = '<div style="display: flex;">' . $phone . ($t->getIdContact() != null ? '<div style="padding-left: 3px;max-width: 130px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis" data-toggle="tooltip" title="' . $t->getIdContact()->getFirstname() . ' ' . $t->getIdContact()->getLastname() . '"> ' . $t->getIdContact()->getFirstname() . ' ' . $t->getIdContact()->getLastname() . '</div>' : '') . '</div>'; //->getName()
					$tabvalues[] = '<span title="(' . $t->getCommercialCode() . ')">' . $t->getCommercialName() . '</span>' . ($t->getExpertName() != null ? ' <i class="fa fa-caret-right"></i> ' . $t->getExpertName() : '');
					//		$tabvalues [] = $t->getPhone();
					//			$tabvalues [] = '';
					//			$tabvalues [] = $t->getDateCreation () != null ? $t->getDateCreation ()->format ( 'd-m-Y h:i:s' ):'';
					$icon_info = "<i class='fa fa-info-circle'></i>";
					$qbrp = $this->getEntityManager()->createQueryBuilder();
					$qbrp->select('r')->from('Admin\Entity\HdTacheReport', 'r')->where('r.idTache = :idTache')->setParameter('idTache', $t->getId())
						->andWhere('r.motif != :motif')->setParameter('motif', 'Non prise en charge')->orderBy('r.dateReport', 'DESC');
					$reports = $qbrp->getQuery()->getResult();
					$lastRep = $reports != null ? '<button type="button" class="btn btn-circle btn-xs red popovers"  data-container="body" data-trigger="hover" data-html="true"  data-placement="top"  data-content="<b>Motif du dernier report :</b><br>' . str_replace('"', "'", $reports[0]->getMotif()) . '"><i class="fa fa-send-o" style="font-size: 10px;"></i></button>' : '';
					$tabvalues[] = $infoDates . $lastRep . $comment . $crendu; //'<span class="purple" title="'.$t->getCommentaire ().'"><i class="fa fa-info-circle"></i></span> '.$connexion;
					//			$btn_print = '<a target="_blank" href="/set_action/generate_inv/' . $t->getId () . '" data-toggle="tooltip" title="Facture" class="btn btn-xs btn-warning"><i class="fa fa-file-pdf-o"></i></a>';
					$btn_reporter = $btn_sync_crm = $btn_editer = $btn_terminer = $btn_detail = $btn_transferer = $btn_historique = $btn_mail = '';
					if ($t->getStatut() != $admin_tools::TACHE_TERMINE)
						$btn_reporter = '<a style="display: none;" target="" onclick="getFormTask(' . $t->getId() . ',1)" data-toggle="tooltip" title="Reporter la tache" class="btn btn-xs red-sunglo"><i class="fa fa-send-o"></i></a>';
					if ($t->getStatut() != $admin_tools::TACHE_TERMINE && $t->getAction() != $admin_tools::TACHE_RDV) {
						$btn_terminer = '<a target="" onclick="closeTask(this,' . $t->getId() . ')" data-toggle="tooltip" title="Terminer la tache" class="btn btn-xs btn-success"><i class="fa fa-check"></i></a>';
						$btn_transferer = '<a  onclick="getFormTask(' . $t->getId() . ',2)" data-toggle="tooltip" title="Transférer la tache vers un expert" class="btn btn-xs btn-info"><i class="fa fa-chain-broken"></i></a>';
					}
					$btn_editer = '<a target="" onclick="getFormTask(' . $t->getId() . ',' . ($t->getAction() == $admin_tools::TACHE_RDV ? 3 : 0) . ')" data-toggle="tooltip" title="Editer la tache" class="btn btn-xs btn-primary"><i class="fa fa-edit"></i></a>';
					//		if($t->getType () == 'Relance')
					//				$btn_detail = '<a target="" href="" data-toggle="tooltip" title="Détail des relances du devis" class="btn btn-xs blue"><i class="fa fa-list"></i></a>';
					//			if($t->getAction () != $admin_tools::TACHE_RDV)
					//				$btn_transferer = '<a  onclick="getFormTask('.$t->getId().',2)" data-toggle="tooltip" title="Transférer la tache vers un expert" class="btn btn-xs btn-info"><i class="fa fa-chain-broken"></i></a>';
					$btn_historique = '<a onclick="getFormTask(' . $t->getId() . ',4)" data-toggle="tooltip" title="Historique du report" class="btn btn-xs btn-warning"><i class="fa fa-list-alt"></i></a>';
					$btn_mail = '<a onclick="getFormTask(' . $t->getId() . ',5)" data-toggle="tooltip" title="Envoi de mail" class="btn btn-xs btn-warning purple"><i class="fa fa-mail-forward"></i></a>';
					if ($t->getAction() == $admin_tools::TACHE_RDV && $t->getIdCrm() == null)
						$btn_sync_crm = '<a target="" onclick="getFormTask(' . $t->getId() . ',6)" data-toggle="tooltip" title="Synchroniser le RDV avec le CRM" class="btn btn-xs btn-success">CRM</a>';

					$btn_delete = $btn_send_mail = $btn_add_comment = '';
					/*		if($t->getEtat()->getCode() == 'ATTENTE'){
						$btn_delete = '<a onclick="manageInv(' . $t->getId () . ')" title="Supprimer la facture" class="btn btn-xs red"><i class="fa fa-trash"></i></a>';
				//		$btn_send_mail = '<a onclick="sendMailInv(' . $t->getId () . ')" title="Envoyer la facture" class="btn btn-xs btn-success"><i class="fa fa-mail-forward"></i></a>';
						$btn_add_comment = '<a onclick="addInvoiceComment(' . $t->getId () . ')" title="Ajouter des lignes manuelles" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i></a>';
					}*/
					$tabvalues[] = $btn_reporter . $btn_editer . $btn_terminer . $btn_detail . $btn_transferer . $btn_historique . $btn_mail . $btn_sync_crm; //$btn_edit . $btn_delete . $btn_activer_desactiver . $btn_fiche_synthese;
				}
				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"nbTransfert" => count($tachesTr),
			"aaData" => $tabjson,
			'cond1' => $cond1,
			'cond2' => $cond2,
			'mydata' => $mydata,
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function followdtTacheAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCustomer = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");

		$admin_tools = $this->AdminTools();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.idCustomer = :idCustomer')->setParameter('idCustomer', $idCustomer)
			->andWhere('t.action != :action')->setParameter('action', $admin_tools::TACHE_RDV)
			->orderBy('t.dateDebut', 'DESC');
		$task = $qb->getQuery()->getResult();

		$tabvalues = array();

		if (count($task) > 0) {
			foreach ($task as $k => $t) {

				$source = explode(" ", $t->getSource());
				$crendu = str_replace('"', "'", $t->getCompteRendu());
				$dtDebut = $t->getDateDebut() != null ? $t->getDateDebut()->format('d-m-Y') : '';
				$comment = str_replace('"', "'", $t->getCommentaire());
				$diff = (new \DateTime())->diff($t->getDateDebut())->format("%a");
				$dtCrea = $t->getDateCreation() != null ? $t->getDateCreation()->format("d-m-Y H:i:s") : '';
				$dtModif = $t->getDateModification() != null ? $t->getDateModification()->format("d-m-Y H:i:s") : '';
				$descriptif = str_replace('"', "'", $t->getDescriptif());

				$tabvalues[] = array(
					'idcustomer' => ($t->getIdcustomer() != null) ? $t->getIdcustomer() : '',
					'id' => ($t->getId() != null) ? $t->getId() : '',
					'idjob' => ($t->getIdJob() != null) ? $t->getIdJob()->getIdjob() : '',
					'statut' => ($t->getStatut() != null) ? $t->getStatut() : '',
					'iddevis' => $t->getIdDevis() ? $t->getIdDevis()->getId() : null,
					'sujet' => ($t->getSujet() != null) ? $t->getSujet() : '',
					'quotenumber' => ($t->getIdDevis() != null) ? $t->getIdDevis()->getQuotenumber() : '---',
					'type' => ($t->getType() != null) ? $t->getType() : '',
					'source' => ($source != null) ? $source : '',
					'crendu' => ($crendu != null) ? $crendu : '',
					'dtDebut' => ($dtDebut != null) ? $dtDebut : '',
					'comment' => ($comment != null) ? $comment : '',
					'diff' => ($diff != null) ? $diff : '',
					'dtCrea' => ($dtCrea != null) ? $dtCrea : '',
					'dtModif' => ($dtModif != null) ? $dtModif : '',
					'descriptif' => ($descriptif != null) ? $descriptif : '',
					'typeclient' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getTypeclient() : '',
					'idcustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getIdcustomer() : '',
					'namecustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getNamecustomer() : '',
					'representative' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getRepresentative() : '',
					'phone' => ($t->getPhone() != null) ? $t->getPhone() : '',
					'idcontact' => ($t->getIdContact() != null) ? $t->getIdContact() : '',
					'fnamecontact' => ($t->getIdContact() != null) ? $t->getIdContact()->getFirstname() : '',
					'lnamecontact' => ($t->getIdContact() != null) ? $t->getIdContact()->getLastname() : '',
					'commercialcode' => ($t->getCommercialCode() != null) ? $t->getCommercialCode() : '',
					'commercialname' => ($t->getCommercialName() != null) ? $t->getCommercialName() : '',
					'expertname' => ($t->getExpertName() != null) ? $t->getExpertName() : '',
					'date' => ($t->getDateCreation() != null) ? $t->getDateCreation()->format("d-m-Y") : '',
					'datemodification' => ($t->getDateModification() != null) ? $t->getDateModification() : '',
					'type' => "tache"
				);
			}
		}

		$resultsajax = array(
			"result" => $tabvalues
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function showfollowdtTacheAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idtache = (int) $this->getEvent()->getRouteMatch()->getParam('id');

		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");

		$admin_tools = $this->AdminTools();

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.id = :id')->setParameter('id', $idtache);
		$task = $qb->getQuery()->getResult();

		$tabvalues = array();

		if (count($task) > 0) {
			foreach ($task as $k => $t) {

				$source = explode(" ", $t->getSource());
				$crendu = str_replace('"', "'", $t->getCompteRendu());
				$dtDebut = $t->getDateDebut() != null ? $t->getDateDebut()->format('d-m-Y') : '';
				$comment = str_replace('"', "'", $t->getCommentaire());
				$diff = (new \DateTime())->diff($t->getDateDebut())->format("%a");
				$dtCrea = $t->getDateCreation() != null ? $t->getDateCreation()->format("d-m-Y") : '';
				$dtModif = $t->getDateModification() != null ? $t->getDateModification()->format("d-m-Y") : '';
				$descriptif = str_replace('"', "'", $t->getDescriptif());

				$tabvalues[] = array(
					'idcustomer' => ($t->getIdcustomer() != null) ? $t->getIdcustomer() : '',
					'id' => ($t->getId() != null) ? $t->getId() : '',
					'idjob' => ($t->getIdJob() != null) ? $t->getIdJob()->getIdjob() : '',
					'statut' => ($t->getStatut() != null) ? $t->getStatut() : '',
					'iddevis' => $t->getIdDevis() ? $t->getIdDevis()->getId() : '',
					'sujet' => ($t->getSujet() != null) ? $t->getSujet() : '',
					'quotenumber' => ($t->getIdDevis() != null) ? $t->getIdDevis()->getQuotenumber() : '---',
					'type' => ($t->getType() != null) ? $t->getType() : '',
					'source' => ($source != null) ? $source : '',
					'crendu' => ($crendu != null) ? $crendu : '',
					'dtDebut' => ($dtDebut != null) ? $dtDebut : '',
					'comment' => ($comment != null) ? $comment : '',
					'diff' => ($diff != null) ? $diff : '',
					'dtCrea' => ($dtCrea != null) ? $dtCrea : '',
					'dtModif' => ($dtModif != null) ? $dtModif : '',
					'descriptif' => ($descriptif != null) ? $descriptif : '',
					'typeclient' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getTypeclient() : '',
					'idcustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getIdcustomer() : '',
					'namecustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getNamecustomer() : '',
					'representative' => ($t->getIdCustomer() != null) ? $t->getIdCustomer()->getRepresentative() : '',
					'phone' => ($t->getPhone() != null) ? $t->getPhone() : '',
					'idcontact' => ($t->getIdContact() != null) ? $t->getIdContact() : '',
					'fnamecontact' => ($t->getIdContact() != null) ? $t->getIdContact()->getFirstname() : '',
					'lnamecontact' => ($t->getIdContact() != null) ? $t->getIdContact()->getLastname() : '',
					'commercialcode' => ($t->getCommercialCode() != null) ? $t->getCommercialCode() : '',
					'commercialname' => ($t->getCommercialName() != null) ? $t->getCommercialName() : '',
					'expertname' => ($t->getExpertName() != null) ? $t->getExpertName() : '',
					'date' => ($t->getDateCreation() != null) ? $t->getDateCreation()->format("d-m-Y") : '',
					'datemodification' => ($t->getDateModification() != null) ? $t->getDateModification() : '',
				);
			}
		}

		$resultsajax = array(
			"result" => $tabvalues
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function showrdvAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCustomer = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$rdv  = null;
		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");

		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();

		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.idCustomer = :idCustomer')->setParameter('idCustomer', $idCustomer)->andWhere('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV);
		$task = $qb->getQuery()->getResult();

		$tabvalues = array();

		if (count($task) > 0) {
			foreach ($task as $k => $t) {
				$tabvalues[] = array(
					'id' => ($t->getId() != null) ? $t->getId() : '',
					'type' => ($t->getType() != null) ? $t->getType() : '',
					'statut' => ($t->getStatut() != null) ? $t->getStatut() : '',
					'action' => ($t->getAction() != null) ? $t->getAction() : '',
					'sujet' => ($t->getSujet() != null) ? $t->getSujet() : '',
					'date' => ($t->getDateDebut() != null) ? $t->getDateDebut()->format('d-m-Y') : '',
					'dateecheance' => ($t->getDateEcheance() != null) ? $t->getDateEcheance()->format('d-m-Y') : '',
					'datecreation' => ($t->getDateCreation() != null) ? $t->getDateCreation()->format('d-m-Y') : '',
					'datemodification' => ($t->getDateModification() != null) ? $t->getDateModification()->format('d-m-Y') : '',
					'idcustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer() : '',
					'idcontact' => ($t->getIdContact() != null) ? $t->getIdContact() : '',
					'phone' => ($t->getPhone() != null) ? $t->getPhone() : '',
					'expertname' => ($t->getExpertName() != null) ? $t->getExpertName() : '',
					'type' => "rdv"
				);
			}
		}

		$resultsajax = array(
			"result" => $tabvalues
		);

		echo json_encode($resultsajax);
		exit();
	}

	public function detailsshowrdvAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idRdv = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$rdv  = null;
		if ($loggedUser == NULL)
			return $this->redirect()->toRoute("login");

		$admin_tools = $this->AdminTools();
		$qb = $this->getEntityManager()->createQueryBuilder();

		$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.id = :idRdv')->setParameter('idRdv', $idRdv);
		$task = $qb->getQuery()->getResult();

		$tabvalues = array();

		if (count($task) > 0) {
			foreach ($task as $k => $t) {
				$tabvalues[] = array(
					'id' => ($t->getId() != null) ? $t->getId() : '',
					'type' => ($t->getType() != null) ? $t->getType() : '',
					'statut' => ($t->getStatut() != null) ? $t->getStatut() : '',
					'action' => ($t->getAction() != null) ? $t->getAction() : '',
					'sujet' => ($t->getSujet() != null) ? $t->getSujet() : '',
					'date' => ($t->getDateDebut() != null) ? $t->getDateDebut()->format('d-m-Y') : '',
					'dateecheance' => ($t->getDateEcheance() != null) ? $t->getDateEcheance()->format('d-m-Y') : '',
					'datecreation' => ($t->getDateCreation() != null) ? $t->getDateCreation()->format('d-m-Y') : '',
					'datemodification' => ($t->getDateModification() != null) ? $t->getDateModification()->format('d-m-Y') : '',
					'idcustomer' => ($t->getIdCustomer() != null) ? $t->getIdCustomer() : '',
					'idcontact' => ($t->getIdContact() != null) ? $t->getIdContact() : '',
					'phone' => ($t->getPhone() != null) ? $t->getPhone() : '',
					'expertname' => ($t->getExpertName() != null) ? $t->getExpertName() : '',
				);
			}
		}

		$resultsajax = array(
			"result" => $tabvalues
		);

		echo json_encode($resultsajax);
		exit();
	}

	public function getTaskFormAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$configs = $this->getServiceLocator()->get('config');
		$dev1_mail = $configs['mail_config']['dev1_mail'];
		$admin_tools = $this->AdminTools();
		$viewModel = new ViewModel();
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = $this->getEvent()->getRouteMatch()->getParam('type');
		$info = $this->getEvent()->getRouteMatch()->getParam('info');
		if ($type == 'tachePlanifiee') {
			/*		$host = 'webmail.ehcg.fr'; 
				$port = '143'; 
				$server = '{81e5211b-0dd0-49bc-90c8-647d8780c495@havetdigital.fr}'; 
				$server = '{' . $host . ':' . $port . '}'; 
				echo "server: ".$server."\n"; 
				$email = '81e5211b-0dd0-49bc-90c8-647d8780c495@havetdigital.fr'; 
				$passw = 'Ilyass18*'; 
				$mbox = imap_open($server, $email, $passw); 
				echo "imap result: ".$mbox."\n"; 
				imap_close($mbox);
				die('fin');*/
			/*		// dddddd
				$dt = new \DateTime();
				$dt->sub(new \DateInterval('P11M'));
		//		var_dump($dt);exit;
				$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ('j')->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.date < :dt' )->setParameter ( 'dt',$dt->format("Y-m-d 00:00:00") );
			//	$qb->andWhere ( 't.action IN (:action)' )->setParameter ( 'action', [$admin_tools::TACHE_TACHE,$admin_tools::TACHE_TRANSFERT] )->andWhere ( 't.statut not in (:statut)' )->setParameter ( 'statut', [$admin_tools::TACHE_TERMINE,$admin_tools::TACHE_ENCOURS] );
				$jobs = $qb->getQuery ()->getResult ();
				var_dump(count($jobs));exit;*/
			/** script changement type client S, P ou C **/
			$admin_tools->MAJTypeCompte();
			exit;
			/** Report des anciennes taches **/
			$admin_tools->reportOldTasks();

			/** non contacté depuis 2 mois **/
			$admin_tools->aucunContact();

			/** Création des taches de relance après 1 jour du transmission du BAT **/
			$admin_tools->tacheRelanceBAT();

			/** Commandes créées avant une année **/

			/** Vérification des taches terminées pour les devis transmis **/
			$admin_tools->MAJTacheRelance();

			die('Taches reportées et taches des clients non contactés depuis 2 mois créées avec succès');
		} elseif ($type == 'suiviSEO') {
			//	    var_dump($info,$id);exit;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.idcontact = :id')->setParameter('id', $id);
			$contacts = $qb->getQuery()->getResult();
			$sujet = 'Rapport SEO';
			$dt = new \DateTime();
			$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
			$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);
			if (count($contacts) > 0) {
				//	$taches = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTache' )->findBy(['source'=>$admin_tools::TACHE_OP_MARKETING,'idContact'=>$contacts[0]->getIdcontact()]);
				$qbTr = $this->getEntityManager()->createQueryBuilder();
				$qbTr->select('t')->from('Admin\Entity\HdTache', 't')->where("t.source = :source")->setParameter('source', $admin_tools::TACHE_OP_MARKETING)
					->andWhere('t.idContact = :idContact')->setParameter('idContact', $contacts[0]->getIdcontact())
					->andWhere('t.sujet = :sujet or t.descriptif LIKE :sujet')->setParameter('sujet', "%$sujet%");
				$taches = $qbTr->getQuery()->getResult();
				//	var_dump(count($taches));exit;
				$customer = $contacts[0]->getCustomerid() != null ? $this->getEntityManager()->find('Admin\Entity\Customer', $contacts[0]->getCustomerid()) : null;
				$phone = $contacts[0]->getPhone() != null ? $contacts[0]->getPhone() : $contacts[0]->getMobile();
				$commercialCode = $commercialName = '';
				if ($customer != null) { // && $taches == null
					$commercial = $admin_tools->getRepresentative($customer->getRepresentative());
					$commercialName = $commercial != null ? explode(' ', $commercial->getRepresentativename())[0] : '';
					$commercialCode = $customer->getRepresentative();
				}
				$comment = 'Non, je ne veux pas être contacté';
				if ($info == 1)
					$comment = 'Oui, je souhaite être rappelé';
				elseif ($info == 2)
					$comment = 'Fixer un créneau';
				$comment = $taches != null ? $comment . '<br>' . $taches[0]->getCommentaire() : $comment;
				$data = [
					'ID' => $taches != null ? $taches[0]->getId() : 0,
					'Statut' => $taches != null ? $taches[0]->getStatut() : $admin_tools::TACHE_PLANIFIE,
					'Type' => $admin_tools::TACHE_APPEL,
					'Source' => $admin_tools::TACHE_OP_MARKETING,
					'Action' => $admin_tools::TACHE_TACHE,
					'Sujet' => 'Autres',
					'Descriptif' => $taches != null ? null : $sujet,
					'Date' => $taches != null ? null : $dateDebut,
					'DateCreation' => $taches != null ? null : $dt,
					'Client' => $customer,
					'Contact' => $contacts[0],
					'Phone' => $phone,
					'Commentaire' => $comment,
					'CommercialCode' => $taches != null ? $taches[0]->getCommercialCode() : $commercialCode,
					'CommercialName' => $taches != null ? $taches[0]->getCommercialName() : $commercialName,
					//		'Devis'=>null,
				];
				$newId = $admin_tools->manageTask($data);
			}
			return $this->redirect()->toRoute('Dashboard');
			//	    return $this->redirect()->toUrl('https://havetdigital.fr');
			var_dump($id, $info);
			exit;
		} elseif ($type == 'tracking') {
			/*	$track = substr($info,0,1);
			if($track == 'E'){
				header('Content-type: image/png');
				readfile('http://my.havetdigital.fr/img/HEADER_MAIL_DEVIS.png');
				$customers = $this->getEntityManager()->getRepository('Admin\Entity\HdMarkCustomer')->findBy(['tracking'=>$info]);
				if($customers != null){
					$customer = $customers[0];
					$customer->setClicked(1);
					$customer->setDateLastClic(new \DateTime());
					$this->getEntityManager ()->persist ( $customer );
					$this->getEntityManager ()->flush ();
					
					$markTrack = new HdMarkTrack();
					$markTrack->setDateClic(new \DateTime());
					$markTrack->setIdMarkCustomer($customer);
					$this->getEntityManager ()->persist ( $markTrack );
					$this->getEntityManager ()->flush ();
				}
			}elseif($track == 'L'){
				$liens = $this->getEntityManager()->getRepository('Admin\Entity\HdMarkLink')->findBy(['tracking'=>$info]);
				if($liens != null){
					$lien = $liens[0];
					$lien->setClicked(1);
					$lien->setDateLastClic(new \DateTime());
					$this->getEntityManager ()->persist ( $lien );
					$this->getEntityManager ()->flush ();
						
					$markTrack = new HdMarkTrack();
					$markTrack->setDateClic(new \DateTime());
					$markTrack->setIdMarkLink($lien);
					$this->getEntityManager ()->persist ( $markTrack );
					$this->getEntityManager ()->flush ();
					return $this->redirect()->toUrl($lien->getLink());
				}
			}
			if (!empty($_GET['email'])) {
			/*	$id = $_GET['id'];
				$checkid = "Id:" . $id;*
				$email = $_GET['email'];
				$sub = $_GET['subject'];
				//date_default_timezone_set('Asia/Kolkata');
				$date = date('d/m/Y h:i:s a');
				$fh = fopen("public/export/email.txt", "a+"); //file handler
				$a = fgets($fh);
				$found = false; // init as false
				while (($buffer = fgets($fh)) !== false) {
					if (strpos($buffer, $checkid) !== false) {
						$found = true;
						break; // Once you find the string, you should break out the loop.
					}
				}
				if ($found == false) {
					$string = $email."opened the mail with subject:".$sub."on%".$date."% with mailId: 5n";
					fwrite($fh, $string);
				}
				fclose($fh);
			}*/
			/*	$filename = basename('https://my.havetdigital.fr/img/HEADER_MAIL_DEVIS.png');
			$file_extension = strtolower(substr(strrchr($filename,"."),1));
			
			switch( $file_extension ) {
				case "gif": $ctype="image/gif"; break;
				case "png": $ctype="image/png"; break;
				case "jpeg":
				case "jpg": $ctype="image/jpeg"; break;
				default:
			}
			
			*/
			die('Fin');
		} elseif ($type == 'mailAutoRecapitulatif') {
			$company_name = $configs['site_config']['name'];
			$dt = new \DateTime();
			$rep = ['90', '92', '93', '94', '88', '89']; //'83','84'
			foreach ($rep as $r) {
				//		$taches = $this->getEntityManager()->getRepository ( 'Admin\Entity\HdTache' )->findBy ( ['commercialCode' => $r, 'dateDebut'=> $dt->format("Y-m-d 00:00:00")] );
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.commercialCode = :code or t.expertCode = :code')->setParameter('code', $r)->andWhere('t.dateDebut = :dt')->setParameter('dt', $dt->format("Y-m-d 00:00:00"));
				$qb->andWhere('t.action IN (:action)')->setParameter('action', [$admin_tools::TACHE_TACHE, $admin_tools::TACHE_TRANSFERT])->andWhere('t.statut not in (:statut)')->setParameter('statut', [$admin_tools::TACHE_TERMINE, $admin_tools::TACHE_ENCOURS]);
				$taches = $qb->getQuery()->getResult();
				//	die(" nb : ".count($taches));
				$user = $this->getEntityManager()->getRepository('Admin\Entity\User')->findBy(['representativecode' => $r]);
				$contactName = $user[0]->getFirstnameuser();
				$content = "Nombre total de taches qui vous restent à faire pendant cette journée : " . count($taches);
				if (count($taches) > 0) {
					$nbRelanceBAT = $nbRelanceDevis = $nbRelance = $nbAnomalie = $nbAppel = 0;
					foreach ($taches as $t) {
						if ($t->getType() == $admin_tools::TACHE_RELANCE) {
							if ($t->getIdJob() != null)
								$nbRelanceBAT++;
							elseif ($t->getIdDevis() != null)
								$nbRelanceDevis++;
							else
								$nbRelance++;
						} elseif ($t->getType() == $admin_tools::TACHE_APPEL) {
							$nbAppel++;
						} elseif ($t->getType() == $admin_tools::TACHE_ANOMALIE) {
							$nbAnomalie++;
						}
					}
					//			$contactName = $taches[0]->getCommercialName();

					$content .= $nbRelanceBAT > 0 ? "<br>- Relances du BAT : $nbRelanceBAT" : "";
					$content .= $nbRelanceDevis > 0 ? "<br>- Relance des devis : $nbRelanceDevis" : "";
					$content .= $nbRelance > 0 ? "<br>- Relances manuelles : $nbRelance" : "";
					$content .= $nbAppel > 0 ? "<br>- Les appels : $nbAppel" : "";
					$content .= $nbAnomalie > 0 ? "<br>- Les anomalies : $nbAnomalie" : "";
				}
				$content .= '<br><br> Récapitulatif de la journée :';

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('t')->from('Admin\Entity\HdTache', 't')->where('t.commercialCode = :code')->setParameter('code', $r)->andWhere('t.dateModification between :dt1 and :dt2')->setParameter('dt1', $dt->format("Y-m-d 00:00:00"))->setParameter('dt2', $dt->format("Y-m-d 23:59:59"));
				$qb->andWhere('t.action IN (:action)')->setParameter('action', [$admin_tools::TACHE_TACHE, $admin_tools::TACHE_TRANSFERT])->andWhere('t.statut = :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
				$tachesTr = $qb->getQuery()->getResult();
				$content .= '<br>- Taches terminées : ' . count($tachesTr);

				$qbt = $this->getEntityManager()->createQueryBuilder();
				$qbt->select('t')->from('Admin\Entity\HdTacheReport', 't')->where('t.dateTache = :dt')->setParameter('dt', $dt->format("Y-m-d 00:00:00"));
				$reports = $qbt->getQuery()->getResult();
				$nbReporté = 0;
				foreach ($reports as $reprot) {
					if ($reprot->getIdTache() != null && $reprot->getIdTache()->getStatut() == $admin_tools::TACHE_REPORTE && $reprot->getIdTache()->getCommercialCode() == $r)
						$nbReporté++;
				}
				//	var_dump($r->getIdTache()->getCommercialCode(),$r);exit;
				$content .= "<br>- Taches reportées ultérieurement : $nbReporté";
				$to = $dev1_mail;
				$subject = "Nombre de taches qui restent à faire pour $contactName";
				$img = '<table border="0" cellpadding="0" cellspacing="0" id="templateHeader" style="width:600px">
						<tbody><tr><td><img src="http://my.havetdigital.fr/get_task_form/tracking?email=' . $to . '&subject=' . $subject . '" style="max-width: 600px; margin-top: 15px;"
								id="headerImage campaign-icon" mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext /></td></tr>';
				$defaultBody = "<tr><td><br>Bonjour $contactName,<br><br>$content<br><br><p>Bien à vous,</p><p>L'équipe commerciale $company_name</p>";
				$defaultBody .= "<em>$company_name</em></td></tr></tbody></table>";
				$body = $img . $defaultBody;

				//			$body .= "<img border='0' src='http://myhd.local.fr/get_task_form/tracking?email=$to&subject=$subject' width='1' height='1' alt='image for email' >";
				//			$body .= "<img border='0' src='http://myhd.local.fr/get_task_form/tracking?email=$to&subject=$subject' style='max-width:600px; margin-top:15px' >";
				$data = array(
					'body_mail' => $body,
					'title_mail' => 'Etat du travail de la journée'
				);
				$template = 'template_mail';
				// l'email d'envoi de fichier devis doit partir aussi à fab@havetdigital.fr ['mail_config']['fab_mail']
				$mail_to_array = array(
					'service@havetdigital.fr'
				);

				$mail_bcc_array = [$dev1_mail];
				//		var_dump($mail_to_array, $mail_bcc_array, $subject, $template, $data);exit;
				$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $subject, $template, $data, null, null);
				//			die($success);
			}
			die('Mails envoyés avec succès');
		}
		if ($loggedUser == NULL) // || ($loggedUser != NULL && $loggedUser->getRankuser() != 3)
			return $this->redirect()->toRoute("login");
		$success = false;
		if ($type == 'Add') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$request = $this->getRequest();
			$customer = $contact = $dateD = null;
			if ($request->isPost()) {
				$success = false;
				$data = $request->getPost();
			}
			$info = explode('.', $info);
			if (count($info) > 0) {
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $info[0]);
			}
			if (count($info) > 1) {
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $info[1]);
			}
			if (count($info) > 2) {
				$dateD = $info[2];
			}
			//		var_dump($dateD);exit;
			$sujets = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheListeValeur')->findBy(['type' => 'sujet'], ['ordre' => 'ASC']);
			$comments = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheComment')->findBy(['idTache' => $id, 'isActive' => 1], ['dateComment' => 'DESC']); //,10
			//		var_dump(count($comments));exit;
			$viewModel->setVariables(array(
				'isAddTask' => 1,
				'task' => $task,
				'sujets' => $sujets,
				'customer' => $customer,
				'dateD' => $dateD,
				'comments' => $comments,
				'loggedUser' => $loggedUser,
				'contact' => $contact
			))->setTerminal(true);
			return $viewModel;
		} elseif ($type == 'HistoriqueReport') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$viewModel->setVariables(array(
				'isHistoriqueReport' => 1,
				'task' => $task,
			))->setTerminal(true);
			return $viewModel;
		} elseif ($type == 'AddRDV') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$sujets = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheListeValeur')->findBy(['type' => 'sujet'], ['ordre' => 'ASC']);
			$comments = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheComment')->findBy(['idTache' => $id, 'isActive' => 1], ['dateComment' => 'DESC']);
			$customer = $contact = $dateD = null;
			$info = explode('.', $info);
			if (count($info) > 0) {
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $info[0]);
			}
			if (count($info) > 1) {
				$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $info[1]);
			}
			if (count($info) > 2) {
				$dateD = $info[2];
			}
			$viewModel->setVariables(array(
				'isAddTask' => 1,
				'isRDV' => 1,
				'task' => $task,
				'comments' => $comments,
				'sujets' => $sujets,
				'dateD' => $dateD,
				'customer' => $customer,
				'loggedUser' => $loggedUser,
				'contact' => $contact
			))->setTerminal(true);
			return $viewModel;
		} elseif ($type == 'DetailDevis') {
			//		$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $id );
			//		$sujets = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTacheListeValeur' )->findBy ( ['type' => 'sujet'],['ordre'=>'ASC'] );
			$viewModel->setVariables(array(
				'isDevisTache' => 1,
				'idDevis' => $id,
				//			'task' => $task,
				//			'sujets'=>$sujets,
			))->setTerminal(true);
			return $viewModel;
		} elseif ($type == 'deleteComment') {
			$comment = $this->getEntityManager()->find('Admin\Entity\HdTacheComment', $id);
			$comment->setIsActive(0);
			$this->getEntityManager()->persist($comment);
			$this->getEntityManager()->flush();
			$response = ['success' => true];
			die(json_encode($response));
		} elseif ($type == 'manageComment') {
			$task = $customer = $contact = $devis = $job = NULL;
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			if ($task != null) {
				$customer = $task->getIdCustomer();
				$contact = $task->getIdContact();
				$devis = $task->getIdDevis();
				$job = $task->getIdJob();
			} else {
				$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $info);
			}
			$request = $this->getRequest();
			$success = false;
			$tools_id = 0;
			$title = '<i style="font-size:22px" class="fa fa-times"></i> Erreur';
			$message = '<p>Erreur d\'enregistrement.<p>';
			if ($request->isPost()) {
				$data_posted = $request->getPost();

				$data_comment = array(
					"id" => 0,
					"date" => new \DateTime(),
					"content" => $data_posted["COMMENT"],
					"user_name" => $loggedUser->getfirstnameuser(),
					"customer" => $customer,
					"contact" => $contact,
					"user" => $loggedUser,
					"tache" => $task,
					"devis" => $devis,
					"job" => $job
				);
				$comment = $admin_tools->manageTaskComment($data_comment);

				if ($comment != null) {
					$success = true;
					$viewModel->setVariables(array(
						'isTaskComment' => 1,
						'loggedUser' => $loggedUser,
						'c' => $comment,
						'task' => $task
					))->setTerminal(true);
				}
			}
		} elseif ($type == 'SendMail') {
			$domaine = $configs['module_config']['domaine'];
			$company_name = $configs['site_config']['name'];
			$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
			$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
			$company_tel = $configs['site_config']['tel'];
			$request = $this->getRequest();
			if ($request->isPost()) {
				$dataPosted = $request->getPost();
				//			var_dump($dataPosted);exit;
				//			$newBodyMail = str_replace ( $keyword, $keyreplace, $templateHtmlMail );

				//			if (isset ( $newBodyMail ) && ! empty ( $newBodyMail )) {

				$data = array(
					'body_mail' => $dataPosted["CONTENT_EMAIL"],
					'title_mail' => $dataPosted["SUBJECT"]
				);
				$template = 'template_mail';
				// l'email d'envoi de fichier devis doit partir aussi à fab@havetdigital.fr ['mail_config']['fab_mail']
				$mail_to_array = array(
					$dataPosted["TO"]
				);

				$mail_bcc_array = [];
				foreach (explode(';', $dataPosted["BCC"]) as $e) {
					if ($e != null)
						$mail_bcc_array[] = $e;
				}
				//			var_dump($mail_bcc_array);exit;

				$success = $admin_tools->generalSendMail($mail_to_array, $mail_bcc_array, $dataPosted["SUBJECT"], $template, $data, null, $dataPosted["FROM"]);
				//			var_dump($success);exit;

				// STOCKER LE MAIL HD_HISTORY_MAIL
				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';

				$content_mail = $nameUser . ' a envoyé un mail vers ' . implode(",", $mail_to_array);
				$data_history_mail = array(
					'from_mail' => $dataPosted["FROM"],
					'type_mail' => 'MAIL_ENVOI_TACHE',
					'Content_mail' => $content_mail,
					'IdJob' => null,
					'IdBat' => null,
					'IdDevis' => null,
					'Subject_mail' => $dataPosted["SUBJECT"],
					'SendDate' => new \DateTime(),
					'SendState' => ($success) ? 1 : 0,
					'BccMail' => implode(",", $mail_bcc_array),
					'RecipientMail' => implode(",", $mail_to_array)
				);
				$tool_h_mail = $admin_tools->manageMailhisrorique($data_history_mail);
				$msg = ($success) ? 'Mail envoyé avec succès' : '<span class="note note-danger">Erreur !!</span>';
				$response = ['success' => $success, 'message' => $msg];
				die(json_encode($response));
			}
			$commercial_name = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser();
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$templates = $this->getEntityManager()->getRepository('Admin\Entity\HdTemplateEmail')->findBy(['typeEmail' => 'ACTIVITES']);
			$contact = $this->getEntityManager()->find('Admin\Entity\Contact', $info);
			$contactMail = $contactName = $token = '';
			if (isset($task) && $task->getIdContact() != null) {
				$contact = $task->getIdContact();
				$contactMail = $task->getIdContact()->getEmailcontact();
				$contactName = $task->getIdContact()->getGendercontact() . " " . $task->getIdContact()->getFirstname() . " " . $task->getIdContact()->getLastname();
			} elseif ($contact != null) {
				$contactMail = $contact->getEmailcontact();
				$contactName = $contact->getGendercontact() . " " . $contact->getFirstname() . " " . $contact->getLastname();
			}
			if ($contact != null) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('u')->from('Admin\Entity\User', 'u')->where('u.idcontactuser = :idcontactuser')->setParameter('idcontactuser', $contact->getIdcontact())->setMaxResults(1);
				$users = $qb->getQuery()->getResult();
				//		    var_dump($contact->getIdcontact (),count($users));exit;
				if (count($users) > 0) {
					$user = $users[0];
				} else {
					$profileid = $this->getEntityManager()->find('Admin\Entity\Profile', 2);
					$lang = $this->getEntityManager()->find('Admin\Entity\Lang', 1);

					$login = $this->generatedLoginClientUser($contact->getCustomerid(), $contact->getFirstname(), $contact->getLastname());
					$data_user = array(
						"id" => 0,
						"langIdlang" => $lang,
						"genderUser" => $contact->getGendercontact(),
						"firstnameUser" => $contact->getFirstname(),
						"lastnameUser" => $contact->getLastname(),
						"emailUser" => $contact->getEmailcontact(),
						"dateRegisterUser" => time(),
						"ipUser" => $_SERVER['REMOTE_ADDR'],
						"loginUser" => $login,
						"passwordUser" => sha1('myhd18*'),
						"rankUser" => 0,
						"isActiveUser" => 1,
						"profileid" => $profileid,
						"idCustomer" => $contact->getCustomerid(),
						"idContactUser" => $contact->getIdcontact()
					);
					//var_dump($data_user);
					$user = $admin_tools->manageUser($data_user);
				}
				if ($user != null) {
					$token = $user->getTokenbat();
					if ($token == null && empty($token)) {
						$data = array(
							'id' => $user->getIduser(),
							'tokenbat' => md5($user->getIduser())
						);
						$i = $admin_tools->manageUser($data);
						$token = $user->getTokenbat();
					}
				}
			}
			if ($token == null) {
				die('Contact n\'a pas de compte Myhd');
			}
			$img = '<table border="0" cellpadding="0" cellspacing="0" id="templateHeader" style="width:600px">
						<tbody><tr>
							<td><img src="http://my.havetdigital.fr/img/HEADER_MAIL_DEVIS.png" style="max-width: 600px; margin-top: 15px;" 
										id="headerImage campaign-icon" mc:label="header_image" mc:edit="header_image" mc:allowdesigner mc:allowtext /></td>
						</tr>';
			$defaultBody = "<tr><td><br>Bonjour $contactName,<br><br>";
			$defaultBody .= "<p>Nous avons analysé votre site web pour détecter ses failles et ses points faibles qui bloqueraient votre positionnement sur Google.</p><br>";
			$defaultBody .= "<p>Plusieurs erreurs sont apparues,  et nous sommes prêts à les analyser avec vous de vive voix ! L’objectif est que votre site soit sur la première page de Google.</p><br>";
			$defaultBody .= "<p>Je suis  à votre disposition pour discuter des solutions préconisées !</p><br>";
			$defaultBody .= "<p>Cliquez sur  « Oui je souhaite être rappelé »   si vous souhaitez analyser votre audit SEO avec un expert, ou sur fixez un RDV en cliquant sur « Fixer un créneau » si vous souhaitez être rappelé plus tard.</p><br>";
			$defaultBody .= "<p><span style='background-color: #26a69a;padding: 10px;margin: 15px 10px;'><a href='$domaine/link/$token/" . $contact->getIdcontact() . "/11' style='color: #fff;'>&emsp; Oui je souhaite être rappelé &emsp;</a></span>&emsp;&emsp;&emsp;<span style='background-color: #cb5a5e;border-bottom: 2px solid #a74c4f;border-top: 2px solid #a74c4f;padding: 0px 4px;margin: 15px 10px;'><a href='$domaine/link/$token/" . $contact->getIdcontact() . "/12' style='text-decoration: none;color: #fff;'>&emsp; Fixer un créneau &emsp;</a></span>&emsp;</p><br>";
			$defaultBody .= "<p><span style='background-color: #428bca;border-bottom: 2px solid #31708f;border-top: 2px solid #31708f;padding: 0px 4px;margin: 15px 10px;'><a href='$domaine/link/$token/" . $contact->getIdcontact() . "/13' style='text-decoration: none;color: #fff;'>&emsp; Non je n’ai pas besoin que mon site soit sur la 1ère page de Google &emsp;</a></span></p><br>";
			$defaultBody .= "<p>Cordialement,</p><p>$commercial_name</p><p>L'équipe commerciale $company_name</p>";
			$defaultBody .= "<em>$company_name<br /> $company_adress_l_1<br />$company_adress_l_2<br /> Tél : $company_tel</em></td></tr></tbody></table>";
			//$domaine . '/auto_login/' . $user->getTokenbat () . '/' . $tool_job->getIdjob ()

			$viewModel->setVariables(array(
				'isToSendMail' => 1,
				'templates' => $templates,
				'task' => $task,
				'defaultBody' => $img . $defaultBody,
				'contactMail' => $contactMail
			))->setTerminal(true);
			return $viewModel;
		} elseif ($type == 'AddTask') {
			//	$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $id );
			$msg = 'Modifié avec succès';
			$newT = $dateEch = 0;
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data = $request->getPost();
				//			var_dump($data);exit;
				if (isset($data['Date']) && $data['Date'] != null) {
					$dt = \DateTime::createFromFormat("d-m-Y H:i", $data['Date']);
					$data['Date'] = (!$dt) ? \DateTime::createFromFormat("d-m-Y H:i:s", $data['Date'] . ' 00:00:00') : $dt;
					// var_dump($dt,$data['Date']);exit;
				}
				$rdvPerso = false;
				if (isset($data['type_client']) && $data['type_client'] == 'aut') {
					$rdvPerso = true;
				}
				if (isset($data['DateEcheance']) && $data['DateEcheance'] != null) {
					$dt = \DateTime::createFromFormat("d-m-Y H:i", $data['DateEcheance']);
					$data['DateEcheance'] = (!$dt) ? \DateTime::createFromFormat("d-m-Y H:i:s", $data['DateEcheance'] . ' 00:00:00') : $dt;
					$diff = $data['DateEcheance']->diff($data['Date']);
					$minutes = $diff->days * 24 * 60;
					$minutes += $diff->h * 60;
					$minutes += $diff->i; //var_dump($minutes);exit;
					if (!$rdvPerso && ($data['Date'] > $data['DateEcheance'] || $minutes > (10 * 60) || $minutes < 5)) { //$diff->format('%R%h')>4||$diff->format('%R%h')<0||$diff->format('%d')>0||$diff->format('%m')>0){
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Merci bien de vérifier la date de fin du RDV (la durée ne peut pas dépasser 1 jour)']));
					}
					$dateEch = $data['DateEcheance'];
				}
				$tache = null;
				if ($data['ID'] == 0) {
					$msg = 'Créé avec succès';
					$data['DateCreation'] = new \DateTime();
					$data['CommercialCode'] = $loggedUser->getRepresentativecode();
					$data['CommercialName'] = $loggedUser->getFirstnameuser();
					//vérification de doublon 
					$qbt = $this->getEntityManager()->createQueryBuilder();
					$qbt->select('t')
						->from('Admin\Entity\HdTache', 't')->where('t.action = :action')->setParameter('action', $data['Action'])
						->andWhere('t.statut = :statut')->setParameter('statut', $data['Statut'])
						//		->andWhere ( 't.commercialCode = :commercialCode' )->setParameter ( 'commercialCode', $data ['CommercialCode'] )
						->andWhere("t.dateDebut like :date1")->setParameter('date1', $data['Date'])
						->andWhere("t.idCustomer = :customerId")->setParameter('customerId', $data['Client'])
						->andWhere("t.sujet = :sujet")->setParameter('sujet', $data['Sujet'])
						->andWhere("t.descriptif = :descriptif")->setParameter('descriptif', $data['Descriptif']);
					$res2 = $qbt->getQuery()->getResult();
					//			var_dump($data ['Client'],count($res2),$data['Date'],$data ['CommercialCode']);exit;
					if ($res2 != null) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Cette tâche est déjà créée dans le système']));
					}
				} else {
					$admin_tools->droitAction($data['ID'], $loggedUser);
					$tache = $this->getEntityManager()->find('Admin\Entity\HdTache', $data['ID']);
				}
				if ((isset($data['Action']) && $data['Action'] == $admin_tools::TACHE_RDV) || ($tache != null && $tache->getAction() == $admin_tools::TACHE_RDV)) {
					if ($dateEch == null) {
						$dateEch = \DateTime::createFromFormat("Y-m-d H:i:s", $data['Date']->format('Y-m-d ' . ($data['Date']->format('H') + 1) . ':i:s'));
						//				var_dump($dateEch,$data['Date']);exit;
					}
					$expertCode = isset($data['ExpertCode']) ? $data['ExpertCode'] : ($tache != null ? $tache->getExpertCode() : null);
					$qbt = $this->getEntityManager()->createQueryBuilder();
					$qbt->select('t')
						->from('Admin\Entity\HdTache', 't')->where('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV)->andWhere('t.statut != :statut')
						->andWhere('t.expertCode = :expertCode')->setParameter('expertCode', $expertCode)->setParameter('statut', $admin_tools::TACHE_TERMINE)
						->andWhere("(t.dateDebut > :date1 AND t.dateDebut < :date2) OR (t.dateEcheance > :date1 AND t.dateEcheance < :date2) OR (t.dateDebut = :date1 AND t.dateEcheance = :date2)")->setParameter('date1', $data['Date'])
						->setParameter('date2', $dateEch);
					if ($tache != null)
						$qbt->andWhere('t.id != :id')->setParameter('id', $tache->getId());
					$res = $qbt->getQuery()->getResult();
					//			var_dump(count($res),$expertCode);exit;
					if ($res != null) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Cette plage est déjà réservée pour un autre RDV']));
					}
					if ($data['Date'] != null && ($data['Date']->format('H') < 7 || $data['Date']->format('H') > 20)) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Merci bien de vérifier l\'heure du RDV (heure non logique)']));
					}
					if (isset($data['Statut']) && $data['Statut'] == $admin_tools::TACHE_TERMINE) {
						//var_dump($data['CompteRendu']);exit;
						if ($tache != null && $tache->getExpertCode() != $loggedUser->getRepresentativecode() && $loggedUser->getRankuser() != 3) {
							die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Action impossible']));
						}
						if (isset($data['CompteRendu']) && $data['CompteRendu'] == null) {
							die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Veuillez renseigner le compte rendu']));
						}
					} elseif (isset($data['CompteRendu']) && $data['CompteRendu'] != null) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Veuillez changer le statut du RDV en terminé (puisque le compte rendu est rempli)']));
					}
					if (isset($data['same_customer']) && $data['same_customer'] != null && $tache != null) {
						//	$newData = $data;
						$newData = [
							"ID" => 0,
							"Action" => $admin_tools::TACHE_TACHE,
							"Statut" => $admin_tools::TACHE_PLANIFIE,
							"Type" => $admin_tools::TACHE_APPEL,
							"Source" => $admin_tools::TACHE_SOURCE_RDV,
							"DateCreation" => new \DateTime(),
							"Sujet" => "Autres",
							"Date" => \DateTime::createFromFormat("Y-m-d H:i:s", (new \DateTime())->format('Y-m-d') . ' 00:00:00'),
							"Descriptif" => "Tâche créée suite au RDV du " . $tache->getDateDebut()->format('d/m/Y à H:i'),
							"CommercialCode" => $tache->getCommercialCode(),
							"CommercialName" => $tache->getCommercialName(),
							"Client" => $tache->getIdCustomer(),
							"Contact" => $tache->getIdContact(),
							"Phone" => $tache->getPhone()
						];
						//					var_dump($newData['Date']);exit;
						$newT = $admin_tools->manageTask($newData);
						if ($newT && $tache->getCompteRendu() != null) {
							$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $newT);
							$data_commentN = array(
								"id" => 0,
								"date" => new \DateTime(),
								"content" => 'Compte rendu : ' . $tache->getCompteRendu(),
								"user_name" => $loggedUser->getfirstnameuser(),
								"customer" => $task->getIdCustomer(),
								"contact" => $task->getIdContact(),
								"user" => $loggedUser,
								"tache" => $task,
								"devis" => $task->getIdDevis(),
								"job" => $task->getIdJob()
							);
							$admin_tools->manageTaskComment($data_commentN);
						}
					}
				}
				if (isset($data['ExpertCode']) && $data['ExpertCode'] > 0) {
					$rep = $this->getEntityManager()->getRepository('Admin\Entity\Representative')->findBy(['representativecode' => $data['ExpertCode']]);
					$data['ExpertName'] = explode(' ', $rep[0]->getRepresentativename())[0];
				}

				if (isset($data['Client']))
					$data['Client'] = $this->getEntityManager()->find('Admin\Entity\Customer', $data['Client']);
				if (isset($data['Contact']))
					$data['Contact'] = $this->getEntityManager()->find('Admin\Entity\Contact', $data['Contact']);

				if (isset($data['Statut']) && $data['Statut'] == $admin_tools::TACHE_REPORTE && isset($data['Motif'])) {
					$msg = 'Reporté avec succès';
					if (isset($data['Motif_suite']) && $data['Motif_suite'] != null) {
						$data['Motif'] .= " : " . str_replace("\"", "'", $data['Motif_suite']);
					}
					if ($data['Date'] < (new \DateTime())) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Date incorrecte']));
					}
					$admin_tools->manageTaskReport($data);
				}
				if (isset($data['Action']) && $data['Action'] == $admin_tools::TACHE_TRANSFERT) {
					$msg = 'Transféré avec succès';
				}
				if ($data['Action'] == 'RDV telephonique') { //isset($data['Telephonique']) && $data['Telephonique'] ==  1 &&
					$data['Action'] = $admin_tools::TACHE_RDV;
					$data['Type'] = 'Téléphonique';
				}
				if (isset($data['Commentaire_trans']) && $data['Commentaire_trans'] != 'Autres') {
					$data['Commentaire_trans'] = str_replace("\"", "'", $data['Commentaire_trans']);
				} elseif (isset($data['Commentaire_suite']) && $data['Commentaire_suite'] != null) {
					$data['Commentaire_trans'] = str_replace("\"", "'", $data['Commentaire_suite']);
				}
				if (isset($data['CODE_FOURNISSEUR']) && $data['CODE_FOURNISSEUR'] > 0) {
					$frs = $this->getEntityManager()->getRepository('Admin\Entity\HdSupplier')->findBy(['code' => $data['CODE_FOURNISSEUR']]);
					$data['Frs'] = $frs != null ? $frs[0] : '';
				}
				//		var_dump($data ['same_customer']);exit;
				$success = $admin_tools->manageTask($data);
				if (((isset($data['Commentaire_trans']) && $data['Commentaire_trans'] != null) || (isset($data['newComment']) && $data['newComment'] != null)) && $success > 0) {
					$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $success);
					if (isset($data['newComment']) && $data['newComment'] != null)
						$content = $data['newComment'];
					else
						$content = 'Action ' . $data['Action'] . ' : ' . $data['Commentaire_trans'];
					$data_comment = array(
						"id" => 0,
						"date" => new \DateTime(),
						"content" => $content,
						"user_name" => $loggedUser->getfirstnameuser(),
						"customer" => $task->getIdCustomer(),
						"contact" => $task->getIdContact(),
						"user" => $loggedUser,
						"tache" => $task,
						"devis" => $task->getIdDevis(),
						"job" => $task->getIdJob()
					);
					$comment = $admin_tools->manageTaskComment($data_comment);
				}
				$admin_tools->manageTaskEvent('AddTask ' . $msg, $loggedUser->getFirstnameuser() . ': ' . json_encode($data), $success, $loggedUser->getIduser());
				//		var_dump($success);exit;
			}
			$response = ['success' => $success, 'message' => $msg, 'newTask' => $newT];
			die(json_encode($response));
		} elseif ($type == 'reportAll') {
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				$dt = \DateTime::createFromFormat("d-m-Y H:i:s", $data_posted['date_report'] . ' 00:00:00');
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$data = [
							'ID' => $id,
							'Statut' => $admin_tools::TACHE_REPORTE,
							'Date' => $dt,
							'Motif' => $data_posted['motif_report']
						];
						$admin_tools->manageTaskReport($data);
						$success = $admin_tools->manageTask($data);
						$admin_tools->manageTaskEvent('reportAll', $loggedUser->getFirstnameuser() . ': ' . json_encode($data), $success, $loggedUser->getIduser());
					}
				}
				//	var_dump($data);exit;
			}
			$response = ['message' => 'Reportées avec succès'];
			die(json_encode($response));
		} elseif ($type == 'Report') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$motifs = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheListeValeur')->findBy(['type' => 'motif'], ['ordre' => 'ASC']);
			$info = explode('T', $info);
			$dt = '';
			if (count($info) > 1) {
				$dt = \DateTime::createFromFormat("Y-m-d H:i:s", $info[0] . ' ' . $info[1]);
				$dt = $dt ? $dt->format('d-m-Y H:i') : '';
				if ($info[1] == '00:00:00') {
					$dt = \DateTime::createFromFormat("Y-m-d", $info[0]);
					$dt = $dt ? $dt->format('d-m-Y') : '';
				}
			}
			//		var_dump();exit;
			$viewModel->setVariables(array(
				'isReport' => 1,
				'motifs' => $motifs,
				'date' => $dt,
				'isRDV' => $task->getAction() == $admin_tools::TACHE_RDV ? 1 : 0,
				'task' => $task,
			))->setTerminal(true);
		} elseif ($type == 'Transfert') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$comments = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheListeValeur')->findBy(['type' => 'commentaire'], ['ordre' => 'ASC']);
			$viewModel->setVariables(array(
				'isTransfert' => 1,
				'comments' => $comments,
				'task' => $task,
			))->setTerminal(true);
		} elseif ($type == 'CloseTask') {
			//	$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $id );
			$success = $info = false;
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				//		var_dump($data_posted);exit;
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$admin_tools->droitAction($id, $loggedUser);
						$t = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
						$data = [
							'ID' => $id,
							'Statut' => $admin_tools::TACHE_TERMINE,
							'DateModification' => new \DateTime(),
							//			'Commentaire'=>($t->getCommentaire()!=null?$t->getCommentaire()."\n":'') . $data_posted ['commentaire']
						];
						$success = $admin_tools->manageTask($data);
						if ($data_posted['commentaire'] != null) {
							$data_comment = array(
								"id" => 0,
								"date" => new \DateTime(),
								"content" => 'Statut ' . $admin_tools::TACHE_TERMINE . ' : ' . $data_posted['commentaire'],
								"user_name" => $loggedUser->getfirstnameuser(),
								"customer" => $t->getIdCustomer(),
								"contact" => $t->getIdContact(),
								"user" => $loggedUser,
								"tache" => $t,
								"devis" => $t->getIdDevis(),
								"job" => $t->getIdJob()
							);
							$comment = $admin_tools->manageTaskComment($data_comment);
						}

						$admin_tools->manageTaskEvent('CloseTask', $loggedUser->getFirstnameuser() . ': ' . json_encode($data), $success, $loggedUser->getIduser());
						if ($data_posted['sameCustomer'] != "false" && $t->getIdCustomer() != null) {
							$info = $t->getIdCustomer()->getIdcustomer();
							$info .= $t->getIdContact() != null ? '.' . $t->getIdContact()->getIdcontact() : '';
						}
					}
				}
			}
			die(json_encode(['success' => $success, 'info' => $info]));
		} elseif ($type == 'deleteTask') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			if ($task != null && ($task->getCommercialCode() == $loggedUser->getRepresentativecode() || $loggedUser->getRankuser() == 3)) { //
				$admin_tools->manageTaskEvent('Suppression RDV', $loggedUser->getFirstnameuser() . ': ' . json_encode($task), $id, $loggedUser->getIduser());
				$this->getEntityManager()->remove($task);
				$this->getEntityManager()->flush();
				die(json_encode(['success' => true, 'message' => '<span class="badge badge-warning"><b>Supprimé avec succès</b></span>']));
			}
			die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger"><b>RDV créé par un autre commercial</b></span>']));
		} elseif ($type == 'importExcelClient') {

			$msg = '';
			$suc = $err = $n = $tt = $idContact = 0;
			$request = $this->getRequest();
			if ($request->isPost()) {
				$compt = 0;
				$datetime = new \DateTime('Y');
				$config = $this->getServiceLocator()->get('config');
				$uploadPath = $config['module_config']['excel_location'];
				// Save Uploaded file
				$adapter = new \Zend\File\Transfer\Adapter\Http();
				// print_r($adapter->getFileInfo());
				$fileInfo = $adapter->getFileInfo();

				$newUploadPath = $uploadPath . '/Importation/temp.xls';

				$adapter->setDestination($uploadPath);
				$tab = array();
				if ($adapter->receive($fileInfo['file']['name'])) {

					$queryArray = array();
					$queryArray1 = array();
					$path = $uploadPath . '/' . $fileInfo['file']['name'];
					$globalArray = $admin_tools->getXlsData($path, 1, true);
					$commerciaux = [88, 89]; //83,84,
					//		var_dump($info,$globalArray);exit;
					foreach ($globalArray[0] as $tabArray) {
						//		var_dump($tabArray);exit;
						if ($info == 'client') {
							//	        var_dump($globalArray);exit;
							$clients = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy(['siret' => $tabArray["SIRET"]]);

							if ($clients != null) {
								$idContact = $admin_tools->getIdContact($clients[0]->getIdcustomer(), $tabArray["MAIL"], $tabArray["PRENOM_DIRIGEANT"], $tabArray["NOM_DIRIGEANT"]);
								if ($idContact != null) {
									continue;
								}
								$msg .= $tabArray["SIRET"] . ' ';
							} else {
								$clients = $this->getEntityManager()->getRepository('Admin\Entity\Customer')->findBy(['siret' => $tabArray["RAISON_SOCIALE"]]);
								if ($clients != null) {
									$msg .= '<br>*** ' . $tabArray["RAISON_SOCIALE"] . ' ***<br>';
								}
							}
							$data = array(
								'idcustomer' => $clients != null ? $clients[0]->getIdcustomer() : 0,
								'creationdate' => $clients != null ? null : new \DateTime(),
								'updatedate' => new \DateTime(),
								'namecustomer' => $tabArray["RAISON_SOCIALE"],
								'siret' => $tabArray["SIRET"],
								'adresse' => $tabArray["L4_VOIE"],
								'city' => $tabArray["VILLE"],
								'zipcode' => $tabArray["CODE_POSTAL"],
								'country' => 'FRANCE',
								'emailprincipal' => $tabArray["MAIL"],
								'typeclient' => 'Suspect',
								'methodeReglement' => 'SUR FACTURE',
								'modeReglement' => 'VIREMENT',
								'enabled' => 1,
								'isactive' => 1
							);
							$tools_id_customer = $admin_tools->manageCustomer($data);
							if ($clients == null) {
								$intraprintcode = $admin_tools->generateCodeClient($tabArray["RAISON_SOCIALE"], 0);
								// var_dump($intraprintcode);
								if (isset($intraprintcode) && !empty($intraprintcode)) {
									$data = array(
										'idcustomer' => $tools_id_customer,
										'intraprintcode' => $intraprintcode
									);
									$tools_id = $admin_tools->manageCustomer($data);
								}
							}

							$data_contact = array(
								"CONTACT_ID" => $idContact,
								"CONTACT_CIVILITE" => $tabArray["CIV_DIRIGEANT"],
								"CONTACT_FIRSTNAME" => $tabArray["PRENOM_DIRIGEANT"],
								"CONTACT_LASTNAME" => $tabArray["NOM_DIRIGEANT"],
								"CONTACT_TEL" => $tabArray["TELEPHONE"],
								"CONTACT_EMAIL" => $tabArray["MAIL"],
								"CONTACT_FONCTION" => $tabArray["FONCTION_DIRIGEANT"],
								"CONTACT_ID_CUSTOMER" => $tools_id_customer,
								"CONTACT_IS_ACTIVE" => 1
							);
							$tools_id_contact = $admin_tools->manageContact($data_contact);
						} elseif ($tabArray["ID"] != null) {
							$customer = $this->getEntityManager()->find('Admin\Entity\Customer', $tabArray["ID"]);
							if ($tabArray["CODE COMMERCIAL"] != $customer->getRepresentative()) {
								$comm = $customer->getRepresentative();
								if (!in_array($customer->getRepresentative(), $commerciaux)) {
									$suc++;

									$customer->setRepresentative($tabArray["CODE COMMERCIAL"]);
									$this->getEntityManager()->persist($customer);
									$this->getEntityManager()->flush();
									if (!in_array($comm, [83, 84])) {
										$n++;
										$admin_tools->createAutoTask($admin_tools::TACHE_APPEL, 'Premier contact avec le client', 0, true, $tabArray["ID"]);
									} else {
										$commercial = $admin_tools->getRepresentative($tabArray["CODE COMMERCIAL"]);
										$commercialName = $commercial != null ? explode(' ', $commercial->getRepresentativename())[0] : '';
										$qbr = $this->getEntityManager()->createQueryBuilder();
										$qbr->select('t')->from('Admin\Entity\HdTache', 't') //->where ( 't.action != :action' )->setParameter ( 'action', $admin_tools::TACHE_RDV )
											->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $tabArray["ID"])
											->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE); //->orderBy ( 't.dateDebut', 'DESC' )->groupBy ( 't.idCustomer' );
										$allTasks = $qbr->getQuery()->getResult();
										foreach ($allTasks as $t) {
											$tt++;
											$data = [
												'ID' => $t->getId(),
												'CommercialName' => $commercialName,
												'CommercialCode' => $tabArray["CODE COMMERCIAL"]
											];
											$success = $admin_tools->manageTask($data);
										}
									}
									//				$msg .= $customer->getIdcustomer().' - success !!! <br>';
								} else {
									$err++;
									$msg .= $customer->getIdcustomer() . ' - ' . $customer->getNamecustomer() . '<br>';
								}
							}
						}
					}
					$msg = '<button type="button" class="btn btn-circle btn-xs red popovers" id="resultSearch2"  data-container="body" data-trigger="click" data-html="true"  data-placement="bottom"  data-content="<b>Résultat de l\'import :</b> ' . $suc . ' succès - ' . $err . ' erreurs(affecté à un autre com) - new :' . $n . ' - tache :' . $tt . '<br>' . $msg . '"><i class="fa fa-building-o" style=""></i></button>';
					//		var_dump($msg);exit;
				}
			}
			$responseJson = array(
				'success' => true,
				'message' => $msg
			);

			return new JsonModel($responseJson);
		} elseif ($type == 'importExcelMarketing') {

			$request = $this->getRequest();
			if ($request->isPost()) {
				$compt = 0;
				$datetime = new \DateTime('Y');
				$config = $this->getServiceLocator()->get('config');
				$uploadPath = $config['module_config']['excel_location'];
				// Save Uploaded file
				$adapter = new \Zend\File\Transfer\Adapter\Http();
				//			 print_r($adapter->getFileInfo());exit();
				$fileInfo = $adapter->getFileInfo();

				$newUploadPath = $uploadPath . '/Importation/temp.xls';

				$adapter->setDestination($uploadPath);
				$tab = array();
				if ($adapter->receive($fileInfo['file']['name'])) {

					$queryArray = array();
					$queryArray1 = array();
					$path = $uploadPath . '/' . $fileInfo['file']['name'];
					if ($info == '3cx') {
						$globalArray = $admin_tools->getXlsData($path, 1, true, true);
						$admin_tools->insert3CXData($globalArray);
						$responseJson = array(
							'success' => true,
							'message' => 'importer avec succès'
						);
						return new JsonModel($responseJson);
					} else
						$globalArray = $admin_tools->getXlsData($path, 1, true);
					$dt = new \DateTime();
					$msg = '';
					$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
					$dateDebut = \DateTime::createFromFormat('Y-m-d H:i:s', $date1);
					$sujet = 'Campagne du 15-10 calendriers et sous-mains';
					$lastSubject = 'Campagne du 16-07 calendriers et sous-mains';
					//					$lastSubject = 'Campagne calendriers et sous-mains';
					if ($globalArray != null) {
						foreach ($globalArray as $tabArray)
							foreach ($tabArray as $tab) {
								//		var_dump($tab);exit;
								if ($tab["Email Address"] != null) {
									$qb = $this->getEntityManager()->createQueryBuilder();
									$qb->select('c')->from('Admin\Entity\Contact', 'c')->where('c.emailcontact LIKE :email')->setParameter('email', $tab["Email Address"]);
									$contacts = $qb->getQuery()->getResult();

									if (count($contacts) > 0) {
										//	$taches = $this->getEntityManager ()->getRepository ( 'Admin\Entity\HdTache' )->findBy(['source'=>$admin_tools::TACHE_OP_MARKETING,'idContact'=>$contacts[0]->getIdcontact()]);
										$qbTr = $this->getEntityManager()->createQueryBuilder();
										$qbTr->select('t')->from('Admin\Entity\HdTache', 't')->where("t.source = :source")->setParameter('source', $admin_tools::TACHE_OP_MARKETING)
											->andWhere('t.idContact = :idContact')->setParameter('idContact', $contacts[0]->getIdcontact())
											->andWhere('t.sujet = :sujet or t.descriptif LIKE :sujet')->setParameter('sujet', "%$sujet%");
										$taches = $qbTr->getQuery()->getResult();
										//	var_dump(count($taches));exit;
										$customer = $contacts[0]->getCustomerid() != null ? $this->getEntityManager()->find('Admin\Entity\Customer', $contacts[0]->getCustomerid()) : null;
										$phone = $contacts[0]->getPhone() != null ? $contacts[0]->getPhone() : $contacts[0]->getMobile();
										$commercialCode = $commercialName = '';
										if ($customer != null) { // && $taches == null
											$commercial = $admin_tools->getRepresentative($customer->getRepresentative());
											$commercialName = $commercial != null ? explode(' ', $commercial->getRepresentativename())[0] : '';
											$commercialCode = $customer->getRepresentative();
										}
										//var_dump(count($customer));exit;
										$data = [
											'ID' => $taches != null ? $taches[0]->getId() : 0,
											'Statut' => $taches != null ? $taches[0]->getStatut() : $admin_tools::TACHE_PLANIFIE,
											'Type' => $admin_tools::TACHE_APPEL,
											'Source' => $admin_tools::TACHE_OP_MARKETING,
											'Action' => $admin_tools::TACHE_TACHE,
											'Sujet' => 'Autres',
											'Descriptif' => $taches != null ? null : $sujet,
											'Date' => $taches != null ? null : $dateDebut,
											'DateCreation' => $taches != null ? null : $dt,
											'Client' => $customer,
											'Contact' => $contacts[0],
											'Phone' => $phone,
											'Commentaire' => $tab["Email Address"],
											'CommercialCode' => $taches != null ? $taches[0]->getCommercialCode() : $commercialCode,
											'CommercialName' => $taches != null ? $taches[0]->getCommercialName() : $commercialName,
											//		'Devis'=>null,
										];
										$newId = $admin_tools->manageTask($data);
										$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $newId);

										//traitement de la dernière compagne
										$qbo = $this->getEntityManager()->createQueryBuilder();
										$qbo->select('t')->from('Admin\Entity\HdTache', 't')->where("t.source = :source")->setParameter('source', $admin_tools::TACHE_OP_MARKETING)
											->andWhere('t.idContact = :idContact')->setParameter('idContact', $contacts[0]->getIdcontact())
											->andWhere('t.sujet = :sujet or t.descriptif LIKE :sujet')->setParameter('sujet', "%$lastSubject%");
										$lastTask = $qbo->getQuery()->getResult();
										if ($lastTask != null) {
											if ($lastTask[0]->getCommentaire() != null) {
												$qbc = $this->getEntityManager()->createQueryBuilder();
												$qbc->select('c')->from('Admin\Entity\HdTacheComment', 'c')->where('c.idTache = :idTache')->setParameter('idTache', $task->getId())
													->andWhere('c.commentaire LIKE :motif')->setParameter('motif', '%' . $lastTask[0]->getCommentaire() . '%');
												$comments = $qbc->getQuery()->getResult();
												$data_comment = array(
													"id" => $comments != null ? $comments[0]->getId() : 0,
													"date" => new \DateTime(),
													"content" => 'Tache ' . $lastTask[0]->getStatut() . 'e : ' . $lastTask[0]->getCommentaire(),
													"user_name" => 'Dernière compagne',
													"customer" => $task->getIdCustomer(),
													"contact" => $task->getIdContact(),
													"user" => null,
													"tache" => $task,
													"devis" => $task->getIdDevis(),
													"job" => $task->getIdJob()
												);
												$comment = $admin_tools->manageTaskComment($data_comment);
											}
											$qb = $this->getEntityManager()->createQueryBuilder();
											$qb->select('r')->from('Admin\Entity\HdTacheReport', 'r')->where('r.idTache = :idTache')->setParameter('idTache', $lastTask[0]->getId())
												->andWhere('r.motif != :motif')->setParameter('motif', 'Non prise en charge')->orderBy('r.id', 'DESC');
											$reports = $qb->getQuery()->getResult();
											foreach ($reports as $r) {
												$qbc = $this->getEntityManager()->createQueryBuilder();
												$qbc->select('c')->from('Admin\Entity\HdTacheComment', 'c')->where('c.idTache = :idTache')->setParameter('idTache', $task->getId())
													->andWhere('c.commentaire LIKE :motif')->setParameter('motif', '%' . $r->getMotif() . '%');
												$comments = $qbc->getQuery()->getResult();
												$data_comment = array(
													"id" => $comments != null ? $comments[0]->getId() : 0,
													"date" => new \DateTime(),
													"content" => 'Reportée du ' . $r->getDateTache()->format('d/m/Y') . ' au ' . $r->getDateReport()->format('d/m/Y') . ' : ' . $r->getMotif(),
													"user_name" => 'Report',
													"customer" => $task->getIdCustomer(),
													"contact" => $task->getIdContact(),
													"user" => null,
													"tache" => $task,
													"devis" => $task->getIdDevis(),
													"job" => $task->getIdJob()
												);
												$comment = $admin_tools->manageTaskComment($data_comment);
											}
										}
										// stats de la dernière compagne
										if ((isset($tab['Clicks']) && $tab['Clicks'] > 0) || (isset($tab['Opens']) && $tab['Opens'] > 0)) {
											if (isset($tab['Clicks']) && $tab['Clicks'] > 0)
												$content = 'Nombre de clics dans cette compagne  : ' . $tab['Clicks'];
											else
												$content = 'Nombre de clics dans cette compagne  : ' . $tab['Opens'];
											$qbc = $this->getEntityManager()->createQueryBuilder();
											$qbc->select('c')->from('Admin\Entity\HdTacheComment', 'c')->where('c.idTache = :idTache')->setParameter('idTache', $task->getId())
												->andWhere('c.commentaire LIKE :motif')->setParameter('motif', 'Nombre de clics dans cette compagne%');
											$comments = $qbc->getQuery()->getResult();
											$data_comment = array(
												"id" => $comments != null ? $comments[0]->getId() : 0,
												"date" => new \DateTime(),
												"content" => $content,
												"user_name" => 'Stats',
												"customer" => $task->getIdCustomer(),
												"contact" => $task->getIdContact(),
												"user" => null,
												"tache" => $task,
												"devis" => $task->getIdDevis(),
												"job" => $task->getIdJob()
											);
											$comment = $admin_tools->manageTaskComment($data_comment);
										}
									} else {
										//			$msg .= '*Ct*'.$tab["Email Address"];
										$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['source' => $admin_tools::TACHE_OP_MARKETING, 'commentaire' => $tab["Email Address"]]);

										$data = [
											'ID' => $taches != null ? $taches[0]->getId() : 0,
											'Statut' => $taches != null ? $taches[0]->getStatut() : $admin_tools::TACHE_PLANIFIE,
											'Type' => $admin_tools::TACHE_APPEL,
											'Source' => $admin_tools::TACHE_OP_MARKETING,
											'Action' => $admin_tools::TACHE_TACHE,
											'Sujet' => 'Autres',
											'Descriptif' => $sujet,
											'Date' => $dateDebut,
											'DateCreation' => $dt,
											'Client' => null,
											'Contact' => null,
											'Phone' => '',
											'Commentaire' => $tab["Email Address"],
											'CommercialCode' => '',
											'CommercialName' => '',
											//		'Devis'=>null,
										];
										$admin_tools->manageTask($data);
									}
								}
							}
					}
					//			var_dump($msg);exit;
					$responseJson = array(
						'success' => true,
						'message' => $msg
					);

					return new JsonModel($responseJson);
				}
			}

			die('ok');
		} elseif ($type == 'AffectationCom') {
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				$commercial = $admin_tools->getRepresentative($id);
				$commercialName = $commercial != null ? explode(' ', $commercial->getRepresentativename())[0] : '';
				$commercialCode = $id;
				if (count($data_posted['selection']) > 0) {
					foreach ($data_posted['selection'] as $id) {
						$admin_tools->droitAction($id, $loggedUser);
						$data = [
							'ID' => $id,
							'CommercialName' => $commercialName,
							'CommercialCode' => $commercialCode
						];
						$success = $admin_tools->manageTask($data);
						$admin_tools->manageTaskEvent('AffectationCom', $loggedUser->getFirstnameuser() . ': ' . json_encode($data), $success, $loggedUser->getIduser());
					}
				}
			}
			die(json_encode(['success' => $success]));
		} elseif ($type == 'stats') {
			/** synchro total client **/
			if ($id == 1) {
				//	$customers = $this->getEntityManager ()->getRepository ( 'Admin\Entity\Customer' )->findBy(['idDevis'=>$q->getId()]);
				$qb = $this->getEntityManager()->createQueryBuilder();
				$customers = $qb->select('c.intraprintcode')->from('Admin\Entity\Customer', 'c')->where("c.intraprintcode IS NOT NULL") //= :intraprintcode")->setParameter ( 'intraprintcode', 'CG0063' )
					->andWhere('c.isactivewebtoprint = :isSynchro')->setParameter('isSynchro', 0)->setMaxResults(1000)->getQuery()->getResult();
				foreach ($customers as $k => $c) {
					//			var_dump($c['intraprintcode']);
					$admin_tools->synchroCustomerCrm($c['intraprintcode']);
				}
				die('Clients synchronisés avec succès');
			}
			/** activité du jour **/
			if ($id == 2) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$quotes = $qb->select('q')->from('Admin\Entity\HdQuote', 'q') //->where ( "q.quotestatus IN (:etats)" )->setParameter ( 'etats', ['Enregistré','Transmis'] )
					->getQuery()->getResult();
				//	var_dump(count($quotes));exit;
				foreach ($quotes as $q) {
					$taches = $this->getEntityManager()->getRepository('Admin\Entity\HdTache')->findBy(['idDevis' => $q->getId()]);
					if ($taches == null && in_array($q->getQuotestatus(), [$admin_tools::DEVIS_TRANSMIS, $admin_tools::DEVIS_ENREGISTRE])) {
						$sujet = 'Relance devis'; //'RELANCE_DEVIS';
						if ($q->getQuotestatus() == $admin_tools::DEVIS_ENREGISTRE)
							$sujet = 'Devis en attente'; //'DEVIS_ENATTENTE';
						$admin_tools->createAutoTask($admin_tools::TACHE_RELANCE, $sujet, $q->getId());
					} elseif ($taches != null && !in_array($q->getQuotestatus(), [$admin_tools::DEVIS_TRANSMIS, $admin_tools::DEVIS_ENREGISTRE])) {
						$admin_tools->closeAutoTask($taches[0]->getId(), $q->getId());
					} elseif ($taches != null && $q->getQuotestatus() == $admin_tools::DEVIS_ENREGISTRE) {
						$taches[0]->setSujet('Devis en attente'); //'DEVIS_ENATTENTE');
						$taches[0]->setStatut($admin_tools::TACHE_ENCOURS);
						$this->getEntityManager()->persist($taches[0]);
						$this->getEntityManager()->flush();
					}
				}/**/
				die('anciennes taches créées avec succès');
			}
			//	$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $id );
			$request = $this->getRequest();
			if ($request->isPost()) {
				$filtre = $request->getPost();
				if (isset($filtre['START_DATE']) && isset($filtre['END_DATE'])) {
					$date1 = \DateTime::createFromFormat("Y-m-d H:i:s", $filtre['START_DATE'] . ' 00:00:00');
					$date2 = \DateTime::createFromFormat("Y-m-d H:i:s", $filtre['END_DATE'] . ' 23:59:59');
				}
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('t')->from('Admin\Entity\HdTache', 't')->where("t.dateDebut BETWEEN :date1 AND :date2")->setParameter('date1', $date1)->setParameter('date2', $date2);
				$codeCommercial = (isset($filtre['commercial']) && !empty($filtre['commercial'])) ? $filtre['commercial'] : [];
				if (count($codeCommercial) > 0) {
					$qb->andWhere('t.commercialCode IN (:commercialcode)')->setParameter('commercialcode', $codeCommercial);
				}
				if ($loggedUser->getRankuser() != 3)
					$qb->andWhere('t.commercialCode = :CommercialCode')->setParameter('CommercialCode', $loggedUser->getRepresentativecode());
				$tasks = $qb->getQuery()->getResult();
				//<span class="badge badge-primary">8</span>
				$auto = $mark = $appel = $manuel = $rdv = 0;
				if ($tasks != null) {
					foreach ($tasks as $t) {
						if ($t->getAction() == $admin_tools::TACHE_RDV) {
							$rdv++;
						} elseif ($t->getSource() == $admin_tools::TACHE_AUTO) {
							$auto++;
						} elseif ($t->getSource() == $admin_tools::TACHE_OP_MARKETING) {
							$mark++;
						} elseif ($t->getSource() == $admin_tools::TACHE_APPEL_CLIENT) {
							$appel++;
						} elseif ($t->getSource() == $admin_tools::TACHE_MANUEL) {
							$manuel++;
						}
					}
				}
				//	echo date_diff('ww', '9 July 2003', '4 March 2004', false);
				//	$datetime1 = new \DateTime('2009-10-11');
				//	$datetime2 = new \DateTime('2009-10-13');
				$interval = date_diff($date1, $date2)->format('%a days');
				//		echo $interval+1;
				$nbTask = ($interval + 1) * 20;
				$nbRDV = ($interval + 1) * 5;
				$infoTask = "Taches : " . count($tasks) . "/$nbTask  ";
				$infoTask .= "<span class='badge badge-danger'>Op: $mark</span>|";
				$infoTask .= "<span class='badge badge-primary'>Au: $auto</span>|";
				$infoTask .= "<span class='badge badge-success'>Ap: $appel</span>|";
				$infoTask .= "<span class='badge badge-warning'>Ma: $manuel</span>";
				$infoTask .= " - RDV : " . $rdv . "/$nbRDV  ";
				//	var_dump(count($tasks));exit;
				die(json_encode(['msg' => $infoTask]));
			}
		} elseif ($type == 'dt_report') {
			//	$task = $this->getEntityManager ()->find ( 'Admin\Entity\HdTache', $id );

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r')->from('Admin\Entity\HdTacheReport', 'r')->where('r.idTache = :idTache')->setParameter('idTache', $id)->orderBy('r.id', 'DESC');

			$reports = $qb->getQuery()->getResult();

			$nbMotif = 0;
			$motif = '';
			$tabjson = array();
			if ($reports != null) {
				foreach ($reports as $r) {
					if ($motif == $r->getMotif()) {
						$nbMotif++;
						$dtTache = $r->getDateTache()->format("d-m-Y");
						//				var_dump(1,$nbMotif,$dtTache,$dtReport,$motif);
						continue;
					} elseif ($nbMotif == 0) {
						$nbMotif = 1;
						$dtTache = $r->getDateTache()->format("d-m-Y");
						$dtReport = $r->getDateReport()->format("d-m-Y");
						$motif = $r->getMotif();
						//			var_dump(2,$nbMotif,$dtTache,$dtReport,$motif);
						continue;
					} else {
						//		var_dump(3,$nbMotif,$dtTache,$dtReport,$motif);
						$tabvalues = array();
						$tabvalues[] = '';
						$tabvalues[] = $dtTache;
						$tabvalues[] = $dtReport;
						$tabvalues[] = ($nbMotif > 1 ? $nbMotif . ' x ' : '') . $motif;
						$tabjson[] = $tabvalues;
						$nbMotif = 1;
						$dtTache = $r->getDateTache()->format("d-m-Y");
						$dtReport = $r->getDateReport()->format("d-m-Y");
						$motif = $r->getMotif();
					}
				}
				$tabvalues = array();
				$tabvalues[] = '';
				$tabvalues[] = $dtTache;
				$tabvalues[] = $dtReport;
				$tabvalues[] = ($nbMotif > 1 ? $nbMotif . ' x ' : '') . $motif;
				$tabjson[] = $tabvalues;
			}

			die(json_encode(["aaData" => $tabjson]));
		} elseif ($type == 'CRM') {
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$vtigerTools = $this->VtigerTools();
			$vtigerTools->setGlobalConfigurationVtiger();
			//		$t = $vtigerTools->getProducts();
			$t = $vtigerTools->getModule('Calendar');
			$query = "select * from Calendar;";
			//$query = "select * from Quotes where id='$num';";
			$rs = $vtigerTools->getQueryInfos($query);
			if (isset($rs['results'])) {
				$results = $rs['results'];
			}
			//		var_dump ($results);exit;

			$account_id = '';
			$codeClient = '';
			$assigned_user_id = '19x6'; // Par default gonzage
			if ($task->getIdCustomer() != null) {
				$idClient = $task->getIdCustomer()->getIdcustomer();
				$client = $this->getEntityManager()->find('Admin\Entity\Customer', $idClient);
				if ($client != null) {
					// Récuperer $account_id
					$codeClient = $client->getIntraprintcode();
					if (isset($codeClient) && !empty($codeClient)) {
						$vtclient = $vtigerTools->getInfosClientByCode($codeClient);
						if (count($vtclient) > 0) {
							$account_id = $vtclient[0]->id;
						}
					}

					$codeRepresentative = $task->getExpertCode();
					if ($codeRepresentative > 0) {
						$r = $admin_tools->getRepresentative($codeRepresentative);
						if ($r != null) {
							$assigned_user_id = $r->getIdcrm();
						}
					}
				}
			}
			$contact_id = "";
			if ($account_id != '' && $task->getIdContact() != null) {

				$rsc = $vtigerTools->getContactInfos($account_id, $task->getIdContact()->getEmailcontact());

				if (count($rsc) > 0) {
					$contact_id = $rsc[0]->id;
				}
			}
			$operation = 'create';
			$id_vtiger_rdv = '';
			if ($task->getIdCrm() != null) {
				//		$tq = $vtigerTools->getRDV ( '405148',"(RDV via MyHD) ".$task->getSujet (),$task->getDateDebut()->format('Y-m-d'),$task->getDateDebut()->modify('+2 hour')->format('H:i:s'),$account_id );
				//	if (count ( $tq ) > 0) {
				$id_vtiger_rdv = $task->getIdCrm(); //$tq [0]->id;
				$operation = 'update';
				//	}
				//	var_dump('kk', $tq );exit;
			}
			$startTime = $task->getDateDebut();
			$startTime = $startTime->modify('-2 hour');
			$dataQuote = [
				"subject" => '(RDV via MyHD) ' . $task->getSujet(),
				"assigned_user_id" => $assigned_user_id,
				"date_start" => $task->getDateDebut()->format('d-m-Y'),
				"time_start" => $startTime->format('H:i:s'),
				"due_date" => $task->getDateDebut()->format('d-m-Y'),
				"parent_id" => $account_id,
				"contact_id" => $contact_id,
				"taskstatus" => "Not Started",
				"eventstatus" => "Planned",
				"taskpriority" => "Medium",
				"cf_1439" => "Autres",
				"cf_1441" => "Visite",
				"activitytype" => "RDV",
				"visibility" => "Public",
				"source" => "CRM",
				"cf_1439" => "Découverte des besoins",
				"cf_1441" => "Appel",
				"id" => $id_vtiger_rdv
			];
			$objectJson = json_encode($dataQuote);
			//		var_dump ( $task->getIdContact ()->getEmailcontact(),$objectJson);exit;
			$t = $vtigerTools->createData('Calendar', $objectJson, $operation);
			$success = $t['success'];
			$msg = '<center><span class="badge badge-danger">Erreur de synchronisation</span></center>';
			if ($success) {
				$task->setIdCrm($t['results']->id);
				$this->getEntityManager()->persist($task);
				$this->getEntityManager()->flush();
				$msg = '<center><span class="badge badge-success">Synchronisé vers le CRM avec succès; Veuillez vérifier la création du RDV dans le CRM</span></center>';
			}

			//		var_dump ( $success ,$t['results']);exit;
			die($msg);
			exit;
			die('CRM');
		} elseif ($type == 'mailForm') {
			$configs = $this->getServiceLocator()->get('config');
			$company_name = $configs['site_config']['name'];
			$company_adress_l_1 = $configs['site_config']['adresse_l_1'];
			$company_adress_l_2 = $configs['site_config']['adresse_l_2'];
			$company_tel = $configs['site_config']['tel'];
			$company_gerant = $configs['site_config']['gerant'];
			$dNow = new \DateTime();
			$task = $this->getEntityManager()->find('Admin\Entity\HdTache', $id);
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data = $request->getPost();
				$template = $this->getEntityManager()->find('Admin\Entity\HdTemplateEmail', $data["idTemplate"]);
				var_dump($data);
				exit;
				$nameUser = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser() . ' (' . $loggedUser->getLoginuser() . ')';
				$mail_subject = $template->getSubjectEmail();
				$newBodyMail = $template->getContentEmail();
				$commercial_name = $loggedUser->getFirstnameuser() . ' ' . $loggedUser->getLastnameuser();
				$customerName = $contactName = $prix = $qte = $qTitle = $quoteNumber = '';
				if ($task->getIdCustomer() != null) {
					$customerName = $admin_tools->getNameCustomer($task->getIdCustomer()->getIdcustomer(), 0);
				}
				if ($task->getIdContact() != null) {
					$contactName = $task->getIdContact()->getFirstname() . ' ' . $task->getIdContact()->getLastname();
				}
				$q = $task->getIdDevis();
				if ($q != null) {
					$quoteNumber = $q->getQuotenumber();
					$mail_subject = $mail_subject . ' n° ' . $quoteNumber;
					$qte = $q->getQuantity() . ' ex';
					$prix = $q->getPrixpropose();
					$qTitle = $q->getQuotetitle();
				}


				$keyword = array(
					"{header_mail_img}",
					"{titre}",
					"{quoteTitle}",
					"{quoteNumber}",
					"{customerName}",
					"{nameContact}",
					"{nameUser}",
					"{dateUploadFile}",
					"{quantity}",
					"{prix}",

					"{commercial_name}",
					"{company_name}",
					"{company_adress_l_1}",
					"{company_adress_l_2}",
					"{company_tel}"
				);

				$keyreplace = array(
					$template->getUrlImage(),
					$mail_subject,
					$qTitle,
					$quoteNumber,
					$customerName,
					$contactName,
					$nameUser,
					$dNow->format('d-m-Y') . ' à ' . $dNow->format('H:i:s'),
					$qte,
					$prix ? number_format($prix, 2) : '',

					$commercial_name,
					$company_name,
					$company_adress_l_1,
					$company_adress_l_2,
					$company_tel
				);
				$newBodyMail = str_replace($keyword, $keyreplace, $newBodyMail);
				$source = $template->getSourceMail() != null ? $template->getSourceMail() : $loggedUser->getEmailuser();
				$response = ['subject' => $template->getSubjectEmail(), 'from' => $source, 'content' => $newBodyMail];
				die(json_encode($response));
			}
			$viewModel->setVariables(array(
				'isToSendMail' => 1,
				'TemplateEmail' => $TemplateEmail,
				'datenow' => $datenow,
				'task' => $task,
			))->setTerminal(true);
			return $viewModel;
		}
		$viewModel->setVariables(array(
			'idFacture' => $id
		))->setTerminal(true);
		return $viewModel;
	}


	public function AddRdvFromSiteAction()
	{
		$admin_tools = $this->AdminTools();
		$request = $this->getRequest();
		$success = false;

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$tools_id_customer = 0;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			$idCustomer = $data_posted["idcustomer"];
			$CONTACT_ID = $data_posted["CONTACT_ID"];
			$firstnamecustomer = (isset($data_posted["namecustomer"]) && !empty($data_posted["namecustomer"])) ? $data_posted["namecustomer"] : null;
			$lastnamecustomer = (isset($data_posted["lastnamecustomer"]) && !empty($data_posted["lastnamecustomer"])) ? $data_posted["lastnamecustomer"] : null;

			$namecustomer = $firstnamecustomer . ' ' . $lastnamecustomer;

			$dNow = new \DateTime();

			$dataCustomer = array(
				'idcustomer' => $idCustomer,
				'CONTACT_ID' => $CONTACT_ID,
				'creationdate' => ($idCustomer < 1) ? $dNow : null,
				'updatedate' => ($idCustomer > 0) ? $dNow : null,
				'namecustomer' => $namecustomer,
				'lastnamecustomer' => $lastnamecustomer,
				'phone' => (isset($data_posted["phone"]) && !empty($data_posted["phone"])) ? $data_posted["phone"] : null,
				'emailprincipal' => (isset($data_posted["emailprincipal"]) && !empty($data_posted["emailprincipal"])) ? $data_posted["emailprincipal"] : null,
				'formsociete' => (isset($data_posted["formsociete"]) && !empty($data_posted["formsociete"])) ? $data_posted["formsociete"] : null,
				'typeclient' => (isset($data_posted["typeclient"]) && !empty($data_posted["typeclient"])) ? $data_posted["typeclient"] : null,
				'expert' => (isset($data_posted["expert"]) && !empty($data_posted["expert"])) ? $data_posted["expert"] : null,
				'representative' => (isset($data_posted["representative"]) && !empty($data_posted["representative"])) ? $data_posted["representative"] : null,
				'methodeReglement' => (isset($data_posted["methodeReglement"]) && !empty($data_posted["methodeReglement"])) ? $data_posted["methodeReglement"] : null,
				'modeReglement' => (isset($data_posted["modeReglement"]) && !empty($data_posted["modeReglement"])) ? $data_posted["modeReglement"] : null,
				'delaiReglement' => (isset($data_posted["delaiReglement"]) && !empty($data_posted["delaiReglement"])) ? $data_posted["delaiReglement"] : null,
			);
			$tools_id_customer = $admin_tools->manageCustomer($dataCustomer);

			$data = array(
				'idcustomer' => $idCustomer,
				'CONTACT_ID' => $CONTACT_ID,
				'creationdate' => ($idCustomer < 1) ? $dNow : null,
				'updatedate' => ($idCustomer > 0) ? $dNow : null,
				'namecustomer' => $namecustomer,
				'lastnamecustomer' => $lastnamecustomer,
				'phone' => (isset($data_posted["phone"]) && !empty($data_posted["phone"])) ? $data_posted["phone"] : null,
				'emailprincipal' => (isset($data_posted["emailprincipal"]) && !empty($data_posted["emailprincipal"])) ? $data_posted["emailprincipal"] : null,
				'formsociete' => (isset($data_posted["formsociete"]) && !empty($data_posted["formsociete"])) ? $data_posted["formsociete"] : null,
				'typeclient' => (isset($data_posted["typeclient"]) && !empty($data_posted["typeclient"])) ? $data_posted["typeclient"] : null,
				'expert' => (isset($data_posted["expert"]) && !empty($data_posted["expert"])) ? $data_posted["expert"] : null,
				'representative' => (isset($data_posted["representative"]) && !empty($data_posted["representative"])) ? $data_posted["representative"] : null,
				'methodeReglement' => (isset($data_posted["methodeReglement"]) && !empty($data_posted["methodeReglement"])) ? $data_posted["methodeReglement"] : null,
				'modeReglement' => (isset($data_posted["modeReglement"]) && !empty($data_posted["modeReglement"])) ? $data_posted["modeReglement"] : null,
				'delaiReglement' => (isset($data_posted["delaiReglement"]) && !empty($data_posted["delaiReglement"])) ? $data_posted["delaiReglement"] : null,
				'customerid' => $tools_id_customer,
			);
			$tools_id_contact = $admin_tools->manageContactrdv($data);

			if ($tools_id_customer > 0 && $tools_id_contact > 0) {
				//call methode of add rdv 

				$msg = 'Modifié avec succès';
				$newT = $dateEch = 0;

				if (isset($data_posted['Date']) && $data_posted['Date'] != null) {
					$dt = \DateTime::createFromFormat("d-m-Y H:i", $data_posted['Date']);
					$data_posted['Date'] = (!$dt) ? \DateTime::createFromFormat("d-m-Y H:i:s", $data_posted['Date'] . ' 00:00:00') : $dt;
				}
				if (isset($data_posted['DateEcheance']) && $data_posted['DateEcheance'] != null) {
					$dt = \DateTime::createFromFormat("d-m-Y H:i", $data_posted['DateEcheance']);
					$data_posted['DateEcheance'] = (!$dt) ? \DateTime::createFromFormat("d-m-Y H:i:s", $data_posted['DateEcheance'] . ' 00:00:00') : $dt;
					$diff = $data_posted['DateEcheance']->diff($data_posted['Date']);
					$minutes = $diff->days * 24 * 60;
					$minutes += $diff->h * 60;
					$minutes += $diff->i; //var_dump($minutes);exit;
					if (($data_posted['Date'] > $data_posted['DateEcheance'] || $minutes > (10 * 60) || $minutes < 5)) { //$diff->format('%R%h')>4||$diff->format('%R%h')<0||$diff->format('%d')>0||$diff->format('%m')>0){
						die(json_encode(['success' => false, 'message' => 'Merci bien de vérifier la date de fin du RDV (la durée ne peut pas dépasser 1 jour)']));
					}
					$dateEch = $data_posted['DateEcheance'];
				}
				$tache = null;
				if ($data_posted['ID'] == 0) {
					$msg = 'Créé avec succès';
					$data_posted['DateCreation'] = new \DateTime();
					$data_posted['CommercialCode'] = $data_posted['ExpertCode'];
					$data['CommercialName'] = $data_posted['CommercialName'];
					//vérification de doublon 
					$qbt = $this->getEntityManager()->createQueryBuilder();
					$qbt->select('t')
						->from('Admin\Entity\HdTache', 't')->where('t.action = :action')->setParameter('action', $data_posted['Action'])
						->andWhere('t.statut = :statut')->setParameter('statut', $data_posted['Statut'])
						->andWhere("t.dateDebut like :date1")->setParameter('date1', $data_posted['Date'])
						->andWhere("t.idCustomer = :customerId")->setParameter('customerId', $tools_id_customer)
						->andWhere("t.sujet = :sujet")->setParameter('sujet', $data_posted['Sujet']);
					$res2 = $qbt->getQuery()->getResult();
					if ($res2 != null) {
						die(json_encode(['success' => false, 'message' => 'Ce Rendez Vous est déjà crée dans le système']));
					}
				} else {
					$tache = $this->getEntityManager()->find('Admin\Entity\HdTache', $data_posted['ID']);
				}
				if ((isset($data_posted['Action']) && $data_posted['Action'] == $admin_tools::TACHE_RDV) || ($tache != null && $tache->getAction() == $admin_tools::TACHE_RDV)) {
					if ($dateEch == null) {
						$dateEch = \DateTime::createFromFormat("Y-m-d H:i:s", $data_posted['Date']->format('Y-m-d ' . ($data_posted['Date']->format('H') + 1) . ':i:s'));
					}
					$expertCode = isset($data_posted['ExpertCode']) ? $data_posted['ExpertCode'] : ($tache != null ? $tache->getExpertCode() : null);
					$qbt = $this->getEntityManager()->createQueryBuilder();
					$qbt->select('t')
						->from('Admin\Entity\HdTache', 't')->where('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV)->andWhere('t.statut != :statut')
						->andWhere('t.expertCode = :expertCode')->setParameter('expertCode', $expertCode)->setParameter('statut', $admin_tools::TACHE_TERMINE)
						->andWhere("(t.dateDebut > :date1 AND t.dateDebut < :date2) OR (t.dateEcheance > :date1 AND t.dateEcheance < :date2) OR (t.dateDebut = :date1 AND t.dateEcheance = :date2)")->setParameter('date1', $data_posted['Date'])
						->setParameter('date2', $dateEch);
					if ($tache != null)
						$qbt->andWhere('t.id != :id')->setParameter('id', $tache->getId());
					$res = $qbt->getQuery()->getResult();
					if ($res != null) {
						die(json_encode(['success' => false, 'message' => 'Cette plage est déjà réservée pour un autre RDV']));
					}
					if ($data_posted['Date'] != null && ($data_posted['Date']->format('H') < 7 || $data_posted['Date']->format('H') > 20)) {
						die(json_encode(['success' => false, 'message' => 'Merci bien de vérifier l\'heure du RDV (heure non logique)']));
					}
				}
				if (isset($data_posted['Client']))
					$data_posted['Client'] = $this->getEntityManager()->find('Admin\Entity\Customer', $data_posted['Client']);
				if (isset($data_posted['Contact']))
					$data_posted['Contact'] = $this->getEntityManager()->find('Admin\Entity\Contact', $data_posted['Contact']);

				if (isset($data_posted['Statut']) && $data_posted['Statut'] == $admin_tools::TACHE_REPORTE && isset($data_posted['Motif'])) {
					$msg = 'Reporté avec succès';
					if (isset($data_posted['Motif_suite']) && $data_posted['Motif_suite'] != null) {
						$data_posted['Motif'] .= " : " . str_replace("\"", "'", $data_posted['Motif_suite']);
					}
					if ($data_posted['Date'] < (new \DateTime())) {
						die(json_encode(['success' => false, 'message' => '<span class="badge badge-danger" style="line-height: 10px;">Erreur</span> !! Date incorrecte']));
					}
					$admin_tools->manageTaskReport($data);
				}
				if (isset($data_posted['Action']) && $data_posted['Action'] == $admin_tools::TACHE_TRANSFERT) {
					$msg = 'Transféré avec succès';
				}
				if ($data_posted['Action'] == 'RDV telephonique') {
					$data_posted['Action'] = $admin_tools::TACHE_RDV;
					$data_posted['Type'] = 'Téléphonique';
				}
				if (isset($data_posted['Commentaire_trans']) && $data_posted['Commentaire_trans'] != 'Autres') {
					$data_posted['Commentaire_trans'] = str_replace("\"", "'", $data_posted['Commentaire_trans']);
				} elseif (isset($data_posted['Commentaire_suite']) && $data['Commentaire_suite'] != null) {
					$data_posted['Commentaire_trans'] = str_replace("\"", "'", $data_posted['Commentaire_suite']);
				}
				if (isset($data_posted['CODE_FOURNISSEUR']) && $data_posted['CODE_FOURNISSEUR'] > 0) {
					$frs = $this->getEntityManager()->getRepository('Admin\Entity\HdSupplier')->findBy(['code' => $data_posted['CODE_FOURNISSEUR']]);
					$data_posted['Frs'] = $frs != null ? $frs[0] : '';
				}
				$success = $admin_tools->manageTask($data_posted);

				$admin_tools->manageTaskEvent('AddTask ' . $msg . ': ', json_encode($data_posted), $success);

				die(json_encode(['success' => true, 'message' => 'Votre Rendez vous a été créé avec succès']));
			} else {
				die(json_encode(['success' => false, 'message' => 'Veillez remplir tous les champs']));
			}
		}
	}

	public function agendaAction()
	{


		return new ViewModel();
	}
	public function getRdvCalendarAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$admin_tools = $this->AdminTools();
		$dataTask = [];
		$dtNow = new \DateTime();
		$date1 = (new \DateTime())->format("Y-m-d 00:00:00");
		$date2 = (new \DateTime)->format("Y-m-d 23:59:59");
		/*		
		$qbt = $this->getEntityManager ()->createQueryBuilder ();
		$qbt->select ( 't' )->from ( 'Admin\Entity\HdTache', 't' );//->where ( "t.dateDebut BETWEEN :date1 AND :date2" )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
		$qbt->where ( 't.expertCode = :expertCode' );*/
		$request = $this->getRequest();
		if ($request->isPost()) {
			$qbt = $this->getEntityManager()->createQueryBuilder();
			$qbt->select('t')->from('Admin\Entity\HdTache', 't'); //->where ( "t.dateDebut BETWEEN :date1 AND :date2" )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
			$filtre = $request->getPost();
			//		var_dump($filtre);exit;
			if (isset($filtre['CODEREPRESENTATIVE']) && $filtre['CODEREPRESENTATIVE'] > 0) {
				$qbt->where('t.expertCode = :expertCode or t.commercialCode = :expertCode')->setParameter('expertCode', $filtre['CODEREPRESENTATIVE']);
			}
			if (isset($filtre['ACTION'])) {
				if ($filtre['ACTION'] == 'RDV') {
					$qbt->andWhere('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV);
					$qbt->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
				} elseif ($filtre['ACTION'] == 'AllRDV') {
					$qbt->andWhere('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV);
				} else {
					$qbt->andWhere('t.action IN (:action)')->setParameter('action', [$admin_tools::TACHE_TACHE, $admin_tools::TACHE_TRANSFERT])
						->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
				}
			}
			//		$qbt->andWhere ( 't.action LIKE :action' )->setParameter ( 'action', $admin_tools::TACHE_RDV );
		} else {
			$qbt = $this->getEntityManager()->createQueryBuilder();
			$qbt->select('t')->from('Admin\Entity\HdTache', 't'); //->where ( "t.dateDebut BETWEEN :date1 AND :date2" )->setParameter ( 'date1', $date1 )->setParameter ( 'date2', $date2 );
			$qbt->where('t.expertCode = :expertCode or t.commercialCode = :expertCode');
			$qbt->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_RDV);
			$qbt->andWhere('t.statut != :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE);
			$qbt->setParameter('expertCode', '61');
		}
		$queryt = $qbt->getQuery();
		$taches = $queryt->getResult();
		if (count($taches) > 0) {
			foreach ($taches as $t) {
				$dt = $t->getDateDebut();
				$dtDebut = $t->getDateDebut()->format('Y-m-d H:i');
				$dtFin = $t->getDateEcheance() != null ? $t->getDateEcheance()->format('Y-m-d H:i') : '';
				$hrDebut = $t->getAction() == $admin_tools::TACHE_RDV ? $t->getDateDebut()->format('H\hi') : '';
				$devis = $btn_print = '';
				if ($t->getIdJob() != null) {
					$bgColor = '#007e72';
					$devis = ' <span class="badge badge-' . $bgColor . '" style="background-color: ' . $bgColor . ';"><a  target="_blank" href="/commande/' . $t->getIdJob()->getIdjob() . '" style="">' . $t->getIdJob()->getJobnumber() . '</a></span>';
					$btn_print = ' <a target="_blank" href="/pdf_orderfab/' . $t->getIdJob()->getIdjob() . '" data-toggle="tooltip" title="Visualiser ordre de fab" class="btn btn-xs btn-' . $bgColor . ' red"><i class="fa fa-file-pdf-o"></i></a>';
					if ($t->getIdJob()->getJobstatesid()->getId() == 4)
						$devis .= '<span class="badge" style="background-color: bisque;"><i class="fa fa-warning" style="color:red" data-toggle="tooltip" title="BAT refusé"></i></span>';
				} elseif ($t->getIdDevis() != null) {
					$id = $t->getIdDevis()->getId();
					$bgColor = "warning"; //'#007e72';
					if ($t->getIdDevis()->getQuotestatus() == $admin_tools::DEVIS_ENREGISTRE) //style="background-color: '.$bgColor.';"
						$bgColor = "primary"; //'#9e9e9e';
					$devis = '<span class="badge badge-' . $bgColor . '" >Devis <a  target="_blank" href="/edit_devis/' . $t->getIdDevis()->getId() . '" style="">' . $t->getIdDevis()->getQuotenumber() . '</a></span>';
					$btn_print = ' <a target="_blank" href="/pdf_devis/' . $t->getIdDevis()->getId() . '" data-toggle="tooltip" title="Visualiser le devis" class="btn btn-xs btn-' . $bgColor . ' red"><i class="fa fa-file-pdf-o"></i></a>';
				}
				$customerName = $t->getIdCustomer() != null ? $t->getIdCustomer()->getNamecustomer() : '';
				$supplierName = $t->getIdSupplier() != null ? $t->getIdSupplier()->getName() : '';
				$otherName = $t->getInfoCustomer() != null ? $t->getInfoCustomer() : '';
				$customerLink = $t->getIdSupplier() != null ? '<a target="_blank" href="/fournisseur/' . $t->getIdSupplier()->getId() . '" style="color: #337ab7;">' . $t->getIdSupplier()->getName() . '</a>' : '';
				$customerLink = $t->getIdCustomer() != null ? '<a target="_blank" href="/fiche_client/' . $t->getIdCustomer()->getIdcustomer() . '" style="color: #337ab7;">' . $t->getIdCustomer()->getNamecustomer() . '</a>' : '';
				$sujet = $t->getSujet();
				if ($t->getSujet() == 'Autres') {
					$sujet = $t->getDescriptif();
					//		$sujet = "<span style='overflow: hidden;display: -webkit-box;-webkit-line-clamp: 2;-webkit-box-orient: vertical;max-width:300px'  title='$sujet'>$sujet</span>";
				}
				$sujet = "$customerName$supplierName$otherName: <b>$hrDebut $sujet</b>";
				$descriptif = $t->getDescriptif() . $devis . $btn_print;
				//			var_dump($dt);
				//			$dtFin = $dt->add(new \DateInterval('PT1H'))->format ( 'Y-m-d H:i' );
				//			var_dump($hrDebut);exit;
				$nameContact = $t->getIdContact() != null ? $t->getIdContact()->getFirstname() . ' ' . $t->getIdContact()->getLastname() . ' ' . $t->getIdContact()->getPhone() : '';
				$adresse = $t->getIdCustomer() != null ? $t->getIdCustomer()->getAdresse() . ' ' . $t->getIdCustomer()->getZipcode() . ' ' . $t->getIdCustomer()->getCity() : '';
				$statut = /*$date1 == $dt->format( "Y-m-d 00:00:00") && $t->getAction() == $admin_tools::TACHE_RDV ? 'today':*/ $t->getStatut();
				$type = $t->getAction() == $admin_tools::TACHE_RDV ? 3 : 0;
				$comments = $this->getEntityManager()->getRepository('Admin\Entity\HdTacheComment')->findBy(['idTache' => $t->getId(), 'isActive' => 1], ['dateComment' => 'DESC']);
				$deleteLink = '';
				if ($t->getAction() == $admin_tools::TACHE_RDV && $t->getStatut() != $admin_tools::TACHE_TERMINE && $t->getCommercialCode() == $loggedUser->getRepresentativecode())
					$deleteLink = ' <a onclick="deleteTask(' . $t->getId() . ')" title="Supprimer" class="btn btn-xs red pull-right" style="margin-left: 10px;"><i class="fa fa-trash"></i></a>';
				$dataTask[] = [
					'id' => $t->getId(),
					'type' => $type,
					'title' => '', //$customer->getNamecustomer () . ' - ' . $t->getIdJob ()->getProduct ().' - ('.$t->getIdPoste ()->getLibelle ().')',
					'dossier' => $sujet, //$t->getIdCustomer ()->getIntraprintcode (),
					'descriptif' => $descriptif,
					'status' => $statut, //$t->getIdJob ()->getJobstatusid()->getCode(),
					'client' => $customerName,
					'frs' => $supplierName,
					'ficheclient' => $customerLink,
					'deleteLink' => $deleteLink,
					'contact' => $nameContact,
					'adresse' => $adresse,
					'comment' => $comments != null ? 'Le ' . $comments[0]->getDateComment()->format('d/m/Y à H:i') . ' - ' . $comments[0]->getCommentaire() : '',
					'start' => $dtDebut,
					'end' => $dtFin,
					'Etat' => $t->getStatut(),
					'backgroundColor' => '', //$backgroundColor,
					'representativeCode' => $t->getExpertName(),
					'EnRetard' => '', //$EnRetard,
					'risqueDeRetard' => '', //$risqueDeRetard
				];
			}
		}
		echo json_encode($dataTask);
		exit();
	}
}

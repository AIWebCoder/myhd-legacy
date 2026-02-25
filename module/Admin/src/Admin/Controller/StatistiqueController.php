<?php

namespace Admin\Controller;

use Zend\Mvc\Controller\AbstractActionController;
use Zend\Authentication\AuthenticationService;
use Zend\View\Model\ViewModel;
use Admin\Entity\Representative;
use Admin\Tools\StatistiquesTools;
use Admin\Entity\HdQuote;
use Zend\View\Model\JsonModel;
use Admin\Entity\HdRfq;
use Admin\Entity\User;
use Admin\Entity\Jobstatus;
use Admin\Entity\Job;
use Admin\Entity\HdTypeRefusQuote;
use Admin\Entity\HdTeam;

class StatistiqueController extends AbstractActionController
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

		if (!in_array($loggedUser->getRankuser(), array(
			3,
			6
		))) {
			$this->getResponse()->setStatusCode(404);
			return;
		}

		//Date de début du systeme MYHD
		$dateInitialSystem = new \DateTime('2018-05-01');

		$dateNow = new \DateTime();
		$dLast = new \DateTime($dateNow->format('Y-m-d'));
		$dLast->add(new \DateInterval('P1D'));

		$date1 = new \DateTime();
		$date_first_1 = new \DateTime();
		$dLast1 = new \DateTime($date1->format('Y-m-d'));
		$dLast1->add(new \DateInterval('P1D'));
		$date_last_1 = $dLast1;

		$date2 = new \DateTime();
		$format1 = $date2->format('Y-m');
		$date_first_2 = new \DateTime($format1 . '-01');
		// $date_first_2 = $date2->format ( 'Y-m-d' );
		$dLast2 = new \DateTime($date_first_2->format('Y-m-d'));
		$dLast2->add(new \DateInterval('P1M'));
		$date_last_2 = $dLast2;

		$date3 = new \DateTime();
		$format3 = $date3->format('Y');
		$date_first_3 = new \DateTime($format3 . '-01-01');
		// $date_first_3 = $date3->format ( 'Y-m-d' );
		$dLast3 = new \DateTime($date_first_3->format('Y-m-d'));
		$dLast3->add(new \DateInterval('P1Y'));
		$date_last_3 = $dLast3;

		$viewModel = new ViewModel(array(
			'dateNow' => $dateNow,
			'dateLast' => $dLast,
			'date_first_1' => $date_first_1,
			'date_last_1' => $date_last_1,
			'date_first_2' => $date_first_2,
			'date_last_2' => $date_last_2,
			'date_first_3' => $date_first_3,
			'date_last_3' => $date_last_3,
			'dateInitialSystem' => $dateInitialSystem
		));
		return $viewModel;
	}
	// Statistiques des fournisseurs
	public function statsfrsAction()
	{
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		if (!in_array($loggedUser->getRankuser(), array(
			3,
			6
		))) {
			$this->getResponse()->setStatusCode(404);
			return;
		}

		$viewModel = new ViewModel();
		return $viewModel;
	}
	/**
	 * Source datatable statistiques commercial devis
	 */
	public function sdtStatsComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$admin_tools = $this->AdminTools();
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$idCurrency = 1;

		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$date = new \DateTime($data_posted['DATE_FILTRE']);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->add(new \DateInterval('P1D'));
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			// $format1 = $date->format ( 'Y-m' );
			$format1 = '2018-11';
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');

			$date2 = new \DateTime();
			$format12 = $date2->format('Y-m');
			$date1 = new \DateTime($format12 . '-01');
			$date_first1 = $date1->format('Y-m-d');
			$dLast = new \DateTime($date_first1);
			// $dLast = new \DateTime ( $date_first );
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->add(new \DateInterval('P1M'));
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->add(new \DateInterval('P1Y'));
					$date_last = $dLast->format('Y-m-d');
				}
			}
		}

		$typeObjectifs = $type;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$filtre = $request->getPost();
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');

				$interval = date_diff($d1, $d2);
				$nbdays = $interval->format('%a');

				if ($nbdays < 2) {
					$typeObjectifs = 1;
				} elseif ($nbdays >= 2 && $nbdays <= 30) {
					$typeObjectifs = 2;
				} elseif ($nbdays > 30) {
					$typeObjectifs = 3;
				}
			}

			// Code rep
			if (isset($filtre['CODE_REP']) && !empty($filtre['CODE_REP'])) {
				if ($filtre['CODE_REP'] > 0) {
					$codeRepresentative = $filtre['CODE_REP'];
				}
			}
		}

		// error_log("INTERVAL :".$date_first.' ===> '.$date_last);

		$CUMULE_OBJECTIF_COM_NB_DEVIS = $CUMULE_OBJECTIF_COM_M_DEVIS = $CUMULE_OBJECTIF_COM_CA_MYHD = 0;
		$CUMULE_NB_TRANSMIS = $CUMULE_M_TRANSMIS = $CUMULE_CAMYHD_TRANSMIS = $CUMULE_NB_REFUSE = $CUMULE_M_REFUSE = $CUMULE_CAMYHD_REFUSE = $CUMULE_NB_ACCEPTE = $CUMULE_M_ACCEPTE = $CUMULE_CAMYHD_ACCEPTE = 0;
		$GLOBAL_CUMULE_NB_TRANSMIS = $GLOBAL_CUMULE_M_TRANSMIS = $GLOBAL_CUMULE_CAMYHD_TRANSMIS = $GLOBAL_CUMULE_NB_REFUSE = $GLOBAL_CUMULE_M_REFUSE = $GLOBAL_CUMULE_CAMYHD_REFUSE = $GLOBAL_CUMULE_NB_ACCEPTE = $GLOBAL_CUMULE_M_ACCEPTE = $GLOBAL_CUMULE_CAMYHD_ACCEPTE = 0;

		// EQUIPE COMMERCIAL ERIC
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 0');

		if ($codeRepresentative > 0) {
			$qb->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeRepresentative);
		}

		$CUMULE_NB_DEVIS = $CUMULE_M_DEVIS = $CUMULE_CA_MYHD = $CUMULE_TAUX_NB_DEVIS = $CUMULE_TAUX_M_DEVIS = $CUMULE_TAUX_CA_MYHD = 0;

		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $r) {
				$tabvalues = array();
				if ($type == 2) {
					$TAB_STATS = $tools->get_stats_devis_encours($r->getRepresentativecode(), $date_first, $date_last, $typeObjectifs, $idCurrency);
				} else {
					$TAB_STATS = $tools->get_stats_devis($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);
				}
				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'DEVIS');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($typeObjectifs == 1) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($typeObjectifs == 2) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($typeObjectifs == 3) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				// $spanObjectifNbDevis=' <span class="badge badge-primary">'.$ObjectifNbDevis.'</span>';
				// $spanObjectifMontantDevis=' <span class="badge badge-primary">'.$ObjectifMontantDevis.'</span>';
				// $spanObjectifCaMyhd=' <span class="badge badge-primary">'.$ObjectifCaMyhd.'</span>';

				$blockObjectifs = '<p>Nb devis : ' . $ObjectifNbDevis . '</p>' . '<p>Montant devis : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB DEVIS</th>
				$nbdevis = $TAB_STATS['NB_DEVIS'];
				$CUMULE_NB_DEVIS += $nbdevis;

				$tabvalues[] = '<span class="label label-warning">' . $nbdevis . '</span>';
				// <th>M DEVIS</th>
				$monatantDevis = $TAB_STATS['M_DEVIS'];
				$CUMULE_M_DEVIS += $monatantDevis;

				$tabvalues[] = '<span class="label label-info">' . number_format($monatantDevis, 2) . ' &euro;</span>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$tabvalues[] = '<span class="label label-success">' . number_format($caMyhd, 2) . ' &euro;</span>';
				// Encours
				$NB_TRANSMIS = $NB_REFUSE = $NB_ACCEPTE = 0;
				if ($type == 3) {

					$NB_TRANSMIS = $TAB_STATS['NB_DEVIS_TR'];
					$MONTANT_TRANSMIS = $TAB_STATS['M_DEVIS_TR'];
					$CAMYHD_TRANSMIS = $TAB_STATS['CA_MYHD_TR'];

					$CUMULE_NB_TRANSMIS += $NB_TRANSMIS;
					$CUMULE_M_TRANSMIS += $MONTANT_TRANSMIS;
					$CUMULE_CAMYHD_TRANSMIS += $CAMYHD_TRANSMIS;

					$GLOBAL_CUMULE_NB_TRANSMIS += $NB_TRANSMIS;
					$GLOBAL_CUMULE_M_TRANSMIS += $MONTANT_TRANSMIS;
					$GLOBAL_CUMULE_CAMYHD_TRANSMIS += $CAMYHD_TRANSMIS;

					$NB_REFUSE = $TAB_STATS['NB_DEVIS_R'];
					$MONTANT_REFUSE = $TAB_STATS['M_DEVIS_R'];
					$CAMYHD_REFUSE = $TAB_STATS['CA_MYHD_R'];

					$CUMULE_NB_REFUSE += $NB_REFUSE;
					$CUMULE_M_REFUSE += $MONTANT_REFUSE;
					$CUMULE_CAMYHD_REFUSE += $CAMYHD_REFUSE;

					$GLOBAL_CUMULE_NB_REFUSE += $NB_REFUSE;
					$GLOBAL_CUMULE_M_REFUSE += $MONTANT_REFUSE;
					$GLOBAL_CUMULE_CAMYHD_REFUSE += $CAMYHD_REFUSE;

					$NB_ACCEPTE = $TAB_STATS['NB_DEVIS_A'];
					$MONTANT_ACCEPTE = $TAB_STATS['M_DEVIS_A'];
					$CAMYHD_ACCEPTE = $TAB_STATS['CA_MYHD_A'];

					$CUMULE_NB_ACCEPTE += $NB_ACCEPTE;
					$CUMULE_M_ACCEPTE += $MONTANT_ACCEPTE;
					$CUMULE_CAMYHD_ACCEPTE += $CAMYHD_ACCEPTE;

					$GLOBAL_CUMULE_NB_ACCEPTE += $NB_ACCEPTE;
					$GLOBAL_CUMULE_M_ACCEPTE += $MONTANT_ACCEPTE;
					$GLOBAL_CUMULE_CAMYHD_ACCEPTE += $CAMYHD_ACCEPTE;

					$spanPercentNbTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($NB_TRANSMIS > 0) ? $NB_TRANSMIS / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($MONTANT_TRANSMIS > 0) ? $MONTANT_TRANSMIS / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CAMYHD_TRANSMIS > 0) ? $CAMYHD_TRANSMIS / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">NB :' . $NB_TRANSMIS . '</span>' . $spanPercentNbTransmis;
					$spanMdevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA :' . $MONTANT_TRANSMIS . ' &euro;</span>' . $spanPercentMTransmis;
					$spanCaMyhdDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA MYHD :' . $CAMYHD_TRANSMIS . ' &euro;</span>' . $spanPercentCAMYHDTransmis;

					$spanPercentNbRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($NB_REFUSE > 0) ? $NB_REFUSE / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($MONTANT_REFUSE > 0) ? $MONTANT_REFUSE / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CAMYHD_REFUSE > 0) ? $CAMYHD_REFUSE / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">NB :' . $NB_REFUSE . '</span>' . $spanPercentNbRefuse;
					$spanMdevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA :' . $MONTANT_REFUSE . ' &euro;</span>' . $spanPercentMRefuse;
					$spanCaMyhdDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA MYHD :' . $CAMYHD_REFUSE . ' &euro;</span>' . $spanPercentCAMYHDRefuse;

					$spanPercentNbAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($NB_ACCEPTE > 0) ? $NB_ACCEPTE / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($MONTANT_ACCEPTE > 0) ? $MONTANT_ACCEPTE / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CAMYHD_ACCEPTE > 0) ? $CAMYHD_ACCEPTE / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">NB :' . $NB_ACCEPTE . '</span>' . $spanPercentNbAccepte;
					$spanMdevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA :' . $MONTANT_ACCEPTE . ' &euro;</span>' . $spanPercentMAccepte;
					$spanCaMyhdDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA MYHD :' . $CAMYHD_ACCEPTE . ' &euro;</span>' . $spanPercentCAMYHDAccepte;

					$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
							<tbody>
								<tr><td>Transmis</td><td>Refusé</td><td>Accepté</td></tr>
								<tr><td><p>' . $spanNbDevisV . '</p><p>' . $spanMdevisV . '</p><p>' . $spanCaMyhdDevisV . '</p></td><td><p>' . $spanNbDevisR . '</p><p>' . $spanMdevisR . '</p><p>' . $spanCaMyhdDevisR . '</p></td><td><p>' . $spanNbDevisA . '</p><p>' . $spanMdevisA . '</p><p>' . $spanCaMyhdDevisA . '</p></td></tr>
							</tbody>
							</table>';
					$tabvalues[] = $spanInfos;
				}
				// <th>NB DEVIS (%)</th>
				$TAUX_NB_DEVIS = $TAB_STATS['TAUX_NB_DEVIS'];
				$CUMULE_TAUX_NB_DEVIS += $TAUX_NB_DEVIS;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_DEVIS, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$TAUX_M_DEVIS = $TAB_STATS['TAUX_M_DEVIS'];
				$CUMULE_TAUX_M_DEVIS += $TAUX_M_DEVIS;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_DEVIS, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
			if ($codeRepresentative == 0) {
				// Ajouter Cumule
				$tabvalues = array();
				// Class
				$tabvalues[] = 'warning';
				// <th>COMERCIAL</th>
				$tabvalues[] = 'Cumule';
				// <th>NB DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_DEVIS . '</span>';
				// <th>M DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_DEVIS, 2) . '</span>';
				// <th>CA MYHD</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD, 2) . '</span>';
				if ($type == 3) {

					$spanPercentNbTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_NB_TRANSMIS > 0) ? $CUMULE_NB_TRANSMIS / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
					$spanPercentMTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_M_TRANSMIS > 0) ? $CUMULE_M_TRANSMIS / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
					$spanPercentCAMYHDTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_CAMYHD_TRANSMIS > 0) ? $CUMULE_CAMYHD_TRANSMIS / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

					$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">NB :' . $CUMULE_NB_TRANSMIS . '</span>' . $spanPercentNbTransmis;
					$spanMdevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA :' . $CUMULE_M_TRANSMIS . ' &euro;</span>' . $spanPercentMTransmis;
					$spanCaMyhdDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA MYHD :' . $CUMULE_CAMYHD_TRANSMIS . ' &euro;</span>' . $spanPercentCAMYHDTransmis;

					$spanPercentNbRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_NB_REFUSE > 0) ? $CUMULE_NB_REFUSE / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
					$spanPercentMRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_M_REFUSE > 0) ? $CUMULE_M_REFUSE / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
					$spanPercentCAMYHDRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_CAMYHD_REFUSE > 0) ? $CUMULE_CAMYHD_REFUSE / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

					$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">NB :' . $CUMULE_NB_REFUSE . '</span>' . $spanPercentNbRefuse;
					$spanMdevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA :' . $CUMULE_M_REFUSE . ' &euro;</span>' . $spanPercentMRefuse;
					$spanCaMyhdDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA MYHD :' . $CUMULE_CAMYHD_REFUSE . ' &euro;</span>' . $spanPercentCAMYHDRefuse;

					$spanPercentNbAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_NB_ACCEPTE > 0) ? $CUMULE_NB_ACCEPTE / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
					$spanPercentMAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_M_ACCEPTE > 0) ? $CUMULE_M_ACCEPTE / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
					$spanPercentCAMYHDAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_CAMYHD_ACCEPTE > 0) ? $CUMULE_CAMYHD_ACCEPTE / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

					$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">NB :' . $CUMULE_NB_ACCEPTE . '</span>' . $spanPercentNbAccepte;
					$spanMdevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA :' . $CUMULE_M_ACCEPTE . ' &euro;</span>' . $spanPercentMAccepte;
					$spanCaMyhdDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA MYHD :' . $CUMULE_CAMYHD_ACCEPTE . ' &euro;</span>' . $spanPercentCAMYHDAccepte;

					$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
							<tbody>
								<tr><td>Transmis</td><td>Refusé</td><td>Accepté</td></tr>
								<tr><td><p>' . $spanNbDevisV . '</p><p>' . $spanMdevisV . '</p><p>' . $spanCaMyhdDevisV . '</p></td><td><p>' . $spanNbDevisR . '</p><p>' . $spanMdevisR . '</p><p>' . $spanCaMyhdDevisR . '</p></td><td><p>' . $spanNbDevisA . '</p><p>' . $spanMdevisA . '</p><p>' . $spanCaMyhdDevisA . '</p></td></tr>
							</tbody>
							</table>';
					$tabvalues[] = $spanInfos;
				}
				// <th>NB DEVIS (%)</th>
				$CUMULE_TAUX_NB_DEVIS = ($CUMULE_OBJECTIF_COM_NB_DEVIS > 0) ? ($CUMULE_NB_DEVIS / $CUMULE_OBJECTIF_COM_NB_DEVIS) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_DEVIS, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$CUMULE_TAUX_M_DEVIS = ($CUMULE_OBJECTIF_COM_M_DEVIS > 0) ? ($CUMULE_M_DEVIS / $CUMULE_OBJECTIF_COM_M_DEVIS) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_DEVIS, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$CUMULE_TAUX_CA_MYHD = ($CUMULE_OBJECTIF_COM_CA_MYHD > 0) ? ($CUMULE_CA_MYHD / $CUMULE_OBJECTIF_COM_CA_MYHD) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}

		// EQUIPE COMMERCIAL ADMINISTRATIF GONZAGUE
		$CUMULE_OBJECTIF_COM_NB_DEVIS_G = $CUMULE_OBJECTIF_COM_M_DEVIS_G = $CUMULE_OBJECTIF_COM_CA_MYHD_G = 0;
		$CUMULE_NB_TRANSMIS = $CUMULE_M_TRANSMIS = $CUMULE_CAMYHD_TRANSMIS = $CUMULE_NB_REFUSE = $CUMULE_M_REFUSE = $CUMULE_CAMYHD_REFUSE = $CUMULE_NB_ACCEPTE = $CUMULE_M_ACCEPTE = $CUMULE_CAMYHD_ACCEPTE = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 1');
		if ($codeRepresentative > 0) {
			$qb->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeRepresentative);
		}
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$CUMULE_NB_DEVIS_G = $CUMULE_M_DEVIS_G = $CUMULE_CA_MYHD_G = $CUMULE_TAUX_NB_DEVIS_G = $CUMULE_TAUX_M_DEVIS_G = $CUMULE_TAUX_CA_MYHD_G = 0;
			foreach ($results as $r) {
				$tabvalues = array();
				if ($type == 2) {
					$TAB_STATS = $tools->get_stats_devis_encours($r->getRepresentativecode(), $date_first, $date_last, $typeObjectifs, $idCurrency);
				} else {
					$TAB_STATS = $tools->get_stats_devis($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);
				}

				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'DEVIS');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($typeObjectifs == 1) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$CUMULE_OBJECTIF_COM_NB_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($typeObjectifs == 2) {
					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';

					$CUMULE_OBJECTIF_COM_NB_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];
				} elseif ($typeObjectifs == 3) {
					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';

					$CUMULE_OBJECTIF_COM_NB_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];
				}

				// $spanObjectifNbDevis=' <span class="badge badge-primary">'.$ObjectifNbDevis.'</span>';
				// $spanObjectifMontantDevis=' <span class="badge badge-primary">'.$ObjectifMontantDevis.'</span>';
				// $spanObjectifCaMyhd=' <span class="badge badge-primary">'.$ObjectifCaMyhd.'</span>';

				$blockObjectifs = '<p>Nb devis : ' . $ObjectifNbDevis . '</p>' . '<p>Montant devis : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB DEVIS</th>
				$nbdevis = $TAB_STATS['NB_DEVIS'];
				$CUMULE_NB_DEVIS += $nbdevis;
				$CUMULE_NB_DEVIS_G += $nbdevis;

				$tabvalues[] = '<span class="label label-warning">' . $nbdevis . '</span>';
				// <th>M DEVIS</th>
				$monatantDevis = $TAB_STATS['M_DEVIS'];
				$CUMULE_M_DEVIS += $monatantDevis;
				$CUMULE_M_DEVIS_G += $monatantDevis;

				$tabvalues[] = '<span class="label label-info">' . number_format($monatantDevis, 2) . ' &euro;</span>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;
				$CUMULE_CA_MYHD_G += $caMyhd;

				$tabvalues[] = '<span class="label label-success">' . number_format($caMyhd, 2) . ' &euro;</span>';
				// Encours
				$NB_TRANSMIS = $NB_REFUSE = $NB_ACCEPTE = 0;
				if ($type == 3) {

					$NB_TRANSMIS = $TAB_STATS['NB_DEVIS_TR'];
					$MONTANT_TRANSMIS = $TAB_STATS['M_DEVIS_TR'];
					$CAMYHD_TRANSMIS = $TAB_STATS['CA_MYHD_TR'];

					$CUMULE_NB_TRANSMIS += $NB_TRANSMIS;
					$CUMULE_M_TRANSMIS += $MONTANT_TRANSMIS;
					$CUMULE_CAMYHD_TRANSMIS += $CAMYHD_TRANSMIS;

					$GLOBAL_CUMULE_NB_TRANSMIS += $NB_TRANSMIS;
					$GLOBAL_CUMULE_M_TRANSMIS += $MONTANT_TRANSMIS;
					$GLOBAL_CUMULE_CAMYHD_TRANSMIS += $CAMYHD_TRANSMIS;

					$NB_REFUSE = $TAB_STATS['NB_DEVIS_R'];
					$MONTANT_REFUSE = $TAB_STATS['M_DEVIS_R'];
					$CAMYHD_REFUSE = $TAB_STATS['CA_MYHD_R'];

					$CUMULE_NB_REFUSE += $NB_REFUSE;
					$CUMULE_M_REFUSE += $MONTANT_REFUSE;
					$CUMULE_CAMYHD_REFUSE += $CAMYHD_REFUSE;

					$GLOBAL_CUMULE_NB_REFUSE += $NB_REFUSE;
					$GLOBAL_CUMULE_M_REFUSE += $MONTANT_REFUSE;
					$GLOBAL_CUMULE_CAMYHD_REFUSE += $CAMYHD_REFUSE;

					$NB_ACCEPTE = $TAB_STATS['NB_DEVIS_A'];
					$MONTANT_ACCEPTE = $TAB_STATS['M_DEVIS_A'];
					$CAMYHD_ACCEPTE = $TAB_STATS['CA_MYHD_A'];

					$CUMULE_NB_ACCEPTE += $NB_ACCEPTE;
					$CUMULE_M_ACCEPTE += $MONTANT_ACCEPTE;
					$CUMULE_CAMYHD_ACCEPTE += $CAMYHD_ACCEPTE;

					$GLOBAL_CUMULE_NB_ACCEPTE += $NB_ACCEPTE;
					$GLOBAL_CUMULE_M_ACCEPTE += $MONTANT_ACCEPTE;
					$GLOBAL_CUMULE_CAMYHD_ACCEPTE += $CAMYHD_ACCEPTE;

					$spanPercentNbTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($NB_TRANSMIS > 0) ? $NB_TRANSMIS / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($MONTANT_TRANSMIS > 0) ? $MONTANT_TRANSMIS / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CAMYHD_TRANSMIS > 0) ? $CAMYHD_TRANSMIS / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">NB :' . $NB_TRANSMIS . '</span>' . $spanPercentNbTransmis;
					$spanMdevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA :' . $MONTANT_TRANSMIS . ' &euro;</span>' . $spanPercentMTransmis;
					$spanCaMyhdDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA MYHD :' . $CAMYHD_TRANSMIS . ' &euro;</span>' . $spanPercentCAMYHDTransmis;

					$spanPercentNbRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($NB_REFUSE > 0) ? $NB_REFUSE / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($MONTANT_REFUSE > 0) ? $MONTANT_REFUSE / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CAMYHD_REFUSE > 0) ? $CAMYHD_REFUSE / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">NB :' . $NB_REFUSE . '</span>' . $spanPercentNbRefuse;
					$spanMdevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA :' . $MONTANT_REFUSE . ' &euro;</span>' . $spanPercentMRefuse;
					$spanCaMyhdDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA MYHD :' . $CAMYHD_REFUSE . ' &euro;</span>' . $spanPercentCAMYHDRefuse;

					$spanPercentNbAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($NB_ACCEPTE > 0) ? $NB_ACCEPTE / $nbdevis * 100 : 0) . '%</span>';
					$spanPercentMAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($MONTANT_ACCEPTE > 0) ? $MONTANT_ACCEPTE / $monatantDevis * 100 : 0) . '%</span>';
					$spanPercentCAMYHDAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CAMYHD_ACCEPTE > 0) ? $CAMYHD_ACCEPTE / $caMyhd * 100 : 0) . '%</span>';

					$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">NB :' . $NB_ACCEPTE . '</span>' . $spanPercentNbAccepte;
					$spanMdevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA :' . $MONTANT_ACCEPTE . ' &euro;</span>' . $spanPercentMAccepte;
					$spanCaMyhdDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA MYHD :' . $CAMYHD_ACCEPTE . ' &euro;</span>' . $spanPercentCAMYHDAccepte;

					$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
							<tbody>
								<tr><td>Transmis</td><td>Refusé</td><td>Accepté</td></tr>
								<tr><td><p>' . $spanNbDevisV . '</p><p>' . $spanMdevisV . '</p><p>' . $spanCaMyhdDevisV . '</p></td><td><p>' . $spanNbDevisR . '</p><p>' . $spanMdevisR . '</p><p>' . $spanCaMyhdDevisR . '</p></td><td><p>' . $spanNbDevisA . '</p><p>' . $spanMdevisA . '</p><p>' . $spanCaMyhdDevisA . '</p></td></tr>
							</tbody>
							</table>';
					$tabvalues[] = $spanInfos;
				}
				// <th>NB DEVIS (%)</th>
				$TAUX_NB_DEVIS = $TAB_STATS['TAUX_NB_DEVIS'];
				$CUMULE_TAUX_NB_DEVIS += $TAUX_NB_DEVIS;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_DEVIS, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$TAUX_M_DEVIS = $TAB_STATS['TAUX_M_DEVIS'];
				$CUMULE_TAUX_M_DEVIS += $TAUX_M_DEVIS;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_DEVIS, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}

			if ($codeRepresentative == 0) {
				// Ajouter Cumule DIRECTION
				$tabvalues = array();
				// Class
				$tabvalues[] = 'warning';
				// <th>COMERCIAL</th>
				$tabvalues[] = 'Cumule direction';
				// <th>NB DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_DEVIS_G . '</span>';
				// <th>M DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_DEVIS_G, 2) . '</span>';
				// <th>CA MYHD</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD_G, 2) . '</span>';
				if ($type == 3) {

					$spanPercentNbTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_NB_TRANSMIS > 0) ? $CUMULE_NB_TRANSMIS / $CUMULE_NB_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentMTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_M_TRANSMIS > 0) ? $CUMULE_M_TRANSMIS / $CUMULE_M_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentCAMYHDTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_CAMYHD_TRANSMIS > 0) ? $CUMULE_CAMYHD_TRANSMIS / $CUMULE_CA_MYHD_G * 100 : 0) . '%</span>';

					$spanPercentNbRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_NB_REFUSE > 0) ? $CUMULE_NB_REFUSE / $CUMULE_NB_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentMRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_M_REFUSE > 0) ? $CUMULE_M_REFUSE / $CUMULE_M_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentCAMYHDRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_CAMYHD_REFUSE > 0) ? $CUMULE_CAMYHD_REFUSE / $CUMULE_CA_MYHD_G * 100 : 0) . '%</span>';

					$spanPercentNbAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_NB_ACCEPTE > 0) ? $CUMULE_NB_ACCEPTE / $CUMULE_NB_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentMAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_M_ACCEPTE > 0) ? $CUMULE_M_ACCEPTE / $CUMULE_M_DEVIS_G * 100 : 0) . '%</span>';
					$spanPercentCAMYHDAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_CAMYHD_ACCEPTE > 0) ? $CUMULE_CAMYHD_ACCEPTE / $CUMULE_CA_MYHD_G * 100 : 0) . '%</span>';

					$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">NB :' . $CUMULE_NB_TRANSMIS . '</span>' . $spanPercentNbTransmis;
					$spanMdevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA :' . $CUMULE_M_TRANSMIS . ' &euro;</span>' . $spanPercentMTransmis;
					$spanCaMyhdDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA MYHD :' . $CUMULE_CAMYHD_TRANSMIS . ' &euro;</span>' . $spanPercentCAMYHDTransmis;

					$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">NB :' . $CUMULE_NB_REFUSE . '</span>' . $spanPercentNbRefuse;
					$spanMdevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA :' . $CUMULE_M_REFUSE . ' &euro;</span>' . $spanPercentMRefuse;
					$spanCaMyhdDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA MYHD :' . $CUMULE_CAMYHD_REFUSE . ' &euro;</span>' . $spanPercentCAMYHDRefuse;

					$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">NB :' . $CUMULE_NB_ACCEPTE . '</span>' . $spanPercentNbAccepte;
					$spanMdevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA :' . $CUMULE_M_ACCEPTE . ' &euro;</span>' . $spanPercentMAccepte;
					$spanCaMyhdDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA MYHD :' . $CUMULE_CAMYHD_ACCEPTE . ' &euro;</span>' . $spanPercentCAMYHDAccepte;

					$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
							<tbody>
								<tr><td>Transmis</td><td>Refusé</td><td>Accepté</td></tr>
								<tr><td><p>' . $spanNbDevisV . '</p><p>' . $spanMdevisV . '</p><p>' . $spanCaMyhdDevisV . '</p></td><td><p>' . $spanNbDevisR . '</p><p>' . $spanMdevisR . '</p><p>' . $spanCaMyhdDevisR . '</p></td><td><p>' . $spanNbDevisA . '</p><p>' . $spanMdevisA . '</p><p>' . $spanCaMyhdDevisA . '</p></td></tr>
							</tbody>
							</table>';
					$tabvalues[] = $spanInfos;
				}
				// <th>NB DEVIS (%)</th>
				$CUMULE_TAUX_NB_DEVIS_G = ($CUMULE_OBJECTIF_COM_NB_DEVIS_G > 0) ? ($CUMULE_NB_DEVIS_G / $CUMULE_OBJECTIF_COM_NB_DEVIS_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_DEVIS_G, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$CUMULE_TAUX_M_DEVIS_G = ($CUMULE_OBJECTIF_COM_M_DEVIS_G > 0) ? ($CUMULE_M_DEVIS_G / $CUMULE_OBJECTIF_COM_M_DEVIS_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_DEVIS_G, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$CUMULE_TAUX_CA_MYHD_G = ($CUMULE_OBJECTIF_COM_CA_MYHD_G > 0) ? ($CUMULE_CA_MYHD_G / $CUMULE_OBJECTIF_COM_CA_MYHD_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD_G, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}
		if ($codeRepresentative == 0) {
			// Ajouter Cumule TOTAL
			$tabvalues = array();
			// Class
			$tabvalues[] = 'success';
			// <th>COMERCIAL</th>
			$tabvalues[] = 'Cumule global';
			// <th>NB DEVIS</th>
			$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_DEVIS . '</span>';
			// <th>M DEVIS</th>
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_DEVIS, 2) . '</span>';
			// <th>CA MYHD</th>
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD, 2) . '</span>';
			if ($type == 3) {

				$spanPercentNbTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_NB_TRANSMIS > 0) ? $CUMULE_NB_TRANSMIS / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
				$spanPercentMTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_M_TRANSMIS > 0) ? $CUMULE_M_TRANSMIS / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
				$spanPercentCAMYHDTransmis = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">' . number_format(($CUMULE_CAMYHD_TRANSMIS > 0) ? $CUMULE_CAMYHD_TRANSMIS / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

				$spanPercentNbRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_NB_REFUSE > 0) ? $CUMULE_NB_REFUSE / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
				$spanPercentMRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_M_REFUSE > 0) ? $CUMULE_M_REFUSE / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
				$spanPercentCAMYHDRefuse = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">' . number_format(($CUMULE_CAMYHD_REFUSE > 0) ? $CUMULE_CAMYHD_REFUSE / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

				$spanPercentNbAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_NB_ACCEPTE > 0) ? $CUMULE_NB_ACCEPTE / $CUMULE_NB_DEVIS * 100 : 0) . '%</span>';
				$spanPercentMAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_M_ACCEPTE > 0) ? $CUMULE_M_ACCEPTE / $CUMULE_M_DEVIS * 100 : 0) . '%</span>';
				$spanPercentCAMYHDAccepte = ' <span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">' . number_format(($CUMULE_CAMYHD_ACCEPTE > 0) ? $CUMULE_CAMYHD_ACCEPTE / $CUMULE_CA_MYHD * 100 : 0) . '%</span>';

				$spanNbDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">NB :' . $GLOBAL_CUMULE_NB_TRANSMIS . '</span>' . $spanPercentNbTransmis;
				$spanMdevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA :' . $GLOBAL_CUMULE_M_TRANSMIS . ' &euro;</span>' . $spanPercentMTransmis;
				$spanCaMyhdDevisV = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Transmis') . '">CA MYHD :' . $GLOBAL_CUMULE_CAMYHD_TRANSMIS . ' &euro;</span>' . $spanPercentCAMYHDTransmis;

				$spanNbDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">NB :' . $GLOBAL_CUMULE_NB_REFUSE . '</span>' . $spanPercentNbRefuse;
				$spanMdevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA :' . $GLOBAL_CUMULE_M_REFUSE . ' &euro;</span>' . $spanPercentMRefuse;
				$spanCaMyhdDevisR = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Refusé') . '">CA MYHD :' . $GLOBAL_CUMULE_CAMYHD_REFUSE . ' &euro;</span>' . $spanPercentCAMYHDRefuse;

				$spanNbDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">NB :' . $GLOBAL_CUMULE_NB_ACCEPTE . '</span>' . $spanPercentNbAccepte;
				$spanMdevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA :' . $GLOBAL_CUMULE_M_ACCEPTE . ' &euro;</span>' . $spanPercentMAccepte;
				$spanCaMyhdDevisA = '<span class="badge badge-' . $admin_tools->getClassEtatDevis('Accepté') . '">CA MYHD :' . $GLOBAL_CUMULE_CAMYHD_ACCEPTE . ' &euro;</span>' . $spanPercentCAMYHDAccepte;

				$spanInfos = '<table style="margin-bottom:0px;" class="table table-bordered table-striped">
							<tbody>
								<tr><td>Transmis</td><td>Refusé</td><td>Accepté</td></tr>
								<tr><td><p>' . $spanNbDevisV . '</p><p>' . $spanMdevisV . '</p><p>' . $spanCaMyhdDevisV . '</p></td><td><p>' . $spanNbDevisR . '</p><p>' . $spanMdevisR . '</p><p>' . $spanCaMyhdDevisR . '</p></td><td><p>' . $spanNbDevisA . '</p><p>' . $spanMdevisA . '</p><p>' . $spanCaMyhdDevisA . '</p></td></tr>
							</tbody>
							</table>';
				$tabvalues[] = $spanInfos;
			}
			// <th>NB DEVIS (%)</th>
			$CUMULE_TAUX_NB_DEVIS = ($CUMULE_OBJECTIF_COM_NB_DEVIS > 0) ? ($CUMULE_NB_DEVIS / $CUMULE_OBJECTIF_COM_NB_DEVIS) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_DEVIS, 2) . '%</span>';
			// <th>M DEVIS (%)</th>
			$CUMULE_TAUX_M_DEVIS = ($CUMULE_OBJECTIF_COM_M_DEVIS > 0) ? ($CUMULE_M_DEVIS / $CUMULE_OBJECTIF_COM_M_DEVIS) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_DEVIS, 2) . '%</span>';
			// <th>CA MYHD (%)</th>
			$CUMULE_TAUX_CA_MYHD = ($CUMULE_OBJECTIF_COM_CA_MYHD > 0) ? ($CUMULE_CA_MYHD / $CUMULE_OBJECTIF_COM_CA_MYHD) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD, 2) . '%</span>';

			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * Source datatable statistiques commercial Commandes
	 */
	public function sdtStatsCommandesComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$isCmdWtp = 0;
		$idCurrency = 1;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			// Code rep
			if (isset($data_posted['CODE_REP']) && !empty($data_posted['CODE_REP'])) {
				if ($data_posted['CODE_REP'] > 0) {
					$codeRepresentative = $data_posted['CODE_REP'];
				}
			}
			//Is web to print cmd
			if (isset($data_posted['IS_WTP']) && !empty($data_posted['IS_WTP'])) {
				if ($data_posted['IS_WTP'] > 0) {
					$isCmdWtp = $data_posted['IS_WTP'];
				}
			}
		}
		//error_log('ISWEBTOPRINT ===>'.$isCmdWtp);
		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$date = new \DateTime($data_posted['DATE_FILTRE']);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1D' ) );
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1M' ) );
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1Y' ) );
					$dLast->modify('last day of december this year');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		}
		// error_log('DATE FIRST : '.$date_first.' ===> DATE LAST :'.$date_last);
		$CUMULE_OBJECTIF_COM_NB_CMD = $CUMULE_OBJECTIF_COM_M_CMD = $CUMULE_OBJECTIF_COM_CA_MYHD = 0;
		// EQUIPE COMMERCIAL ERIC
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 0');

		if ($codeRepresentative > 0) {
			$qb->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeRepresentative);
		}

		$CUMULE_NB_CMD = $CUMULE_M_CMD = $CUMULE_CA_MYHD = $CUMULE_TAUX_NB_CMD = $CUMULE_TAUX_M_CMD = $CUMULE_TAUX_CA_MYHD = 0;
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {

			foreach ($results as $r) {
				$tabvalues = array();
				$TAB_STATS = $tools->get_commandes_stats_by_code_representative($r->getRepresentativecode(), $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS = $tools->get_stats_wtp_commandes($date_first, $date_last, $r->getRepresentativecode(), $idCurrency);

				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'CMD');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($type == 1) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($type == 2) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($type == 3) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				$blockObjectifs = '<p>Nb commandes : ' . $ObjectifNbDevis . '</p>' . '<p>Montant commandes : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB COMMANDE</th>
				$nbcmd = $TAB_STATS['NB_CMD'];
				$CUMULE_NB_CMD += $nbcmd;

				$nbcmdWtp = $TAB_WTP_STATS['NB_CMD'];
				$tabvalues[] = '<p><span class="badge badge-warning">MYHD : ' . $nbcmd . '</span></p><p><span class="badge badge-warning">WTP : ' . $nbcmdWtp . '</span></p>';
				// <th>M COMMANDE</th>
				$monatantCmd = $TAB_STATS['M_CMD'];
				$CUMULE_M_CMD += $monatantCmd;

				$monatantCmdWtp = $TAB_WTP_STATS['M_CMD'];

				$tabvalues[] = '<p><span class="badge badge-info">MYHD : ' . number_format($monatantCmd, 2) . ' &euro;</span></p><p><span class="badge badge-info">WTP : ' . number_format($monatantCmdWtp, 2) . ' &euro;</span></p>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$caMyhdWtp = $TAB_WTP_STATS['CA_MYHD'];

				$tabvalues[] = '<p><span class="badge badge-success">MYHD : ' . number_format($caMyhd, 2) . ' &euro;</span></p><p><span class="badge badge-success">WTP : ' . number_format($caMyhdWtp, 2) . ' &euro;</span></p>';
				// <th>NB COMMANDE (%)</th>
				$TAUX_NB_CMD = $TAB_STATS['TAUX_NB_CMD'];
				$CUMULE_TAUX_NB_CMD += $TAUX_NB_CMD;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_CMD, 2) . '%</span>';
				// <th>M COMMANDE (%)</th>
				$TAUX_M_CMD = $TAB_STATS['TAUX_M_CMD'];
				$CUMULE_TAUX_M_CMD += $TAUX_M_CMD;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_CMD, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
			if ($codeRepresentative == 0) {
				// Ajouter Cumule
				$tabvalues = array();
				// Class
				$tabvalues[] = 'warning';
				// <th>COMERCIAL</th>
				$tabvalues[] = 'CUMULE MYHD';
				// <th>NB DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_CMD . '</span>';
				// <th>M DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_CMD, 2) . '</span>';
				// <th>CA MYHD</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD, 2) . '</span>';
				// <th>NB DEVIS (%)</th>
				$CUMULE_TAUX_NB_CMD = ($CUMULE_OBJECTIF_COM_NB_CMD > 0) ? ($CUMULE_NB_CMD / $CUMULE_OBJECTIF_COM_NB_CMD) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_CMD, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$CUMULE_TAUX_M_CMD = ($CUMULE_OBJECTIF_COM_M_CMD > 0) ? ($CUMULE_M_CMD / $CUMULE_OBJECTIF_COM_M_CMD) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_CMD, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$CUMULE_TAUX_CA_MYHD = ($CUMULE_OBJECTIF_COM_CA_MYHD > 0) ? ($CUMULE_CA_MYHD / $CUMULE_OBJECTIF_COM_CA_MYHD) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}
		//AUTRE
		$nbcmdAutre = $nbcmdWtpAutre = $monatantCmdAutre = $monatantCmdWtpAutre = $caMyhdAutre = $caMyhdWtpAutre = $TAUX_NB_CMD_AUTRE = $TAUX_M_CMD_AUTRE = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('r.representativecode'))->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 0');
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $rp) {
				$TAB_STATS_P = $TAB_WTP_STATS_P = array();
				$TAB_STATS_P = $tools->get_commandes_stats_by_code_representative($rp['representativecode'], $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS_P = $tools->get_stats_wtp_commandes($date_first, $date_last, $rp['representativecode'], $idCurrency);

				$nbcmdAutre += $TAB_STATS_P['NB_CMD'];
				$nbcmdWtpAutre += $TAB_WTP_STATS_P['NB_CMD'];

				$monatantCmdAutre += $TAB_STATS_P['M_CMD'];
				$monatantCmdWtpAutre += $TAB_WTP_STATS_P['M_CMD'];

				$caMyhdAutre += $TAB_STATS_P['CA_MYHD'];
				$caMyhdWtpAutre += $TAB_WTP_STATS_P['CA_MYHD'];

				$TAUX_NB_CMD_AUTRE += $TAB_STATS_P['TAUX_NB_CMD'];
				$TAUX_M_CMD_AUTRE += $TAB_STATS_P['TAUX_M_CMD'];
			}
		}

		$tabvalues = array();
		$tabvalues[] = '';
		$tabvalues[] = 'AUTRE';
		// <th>NB COMMANDE</th>
		$CUMULE_NB_CMD += $nbcmdAutre;
		$tabvalues[] = '<p><span class="badge badge-warning">MYHD : ' . $nbcmdAutre . '</span></p><p><span class="badge badge-warning">WTP : ' . $nbcmdWtpAutre . '</span></p>';

		//CA CMD
		$CUMULE_M_CMD += $monatantCmdAutre;
		$tabvalues[] = '<p><span class="badge badge-info">MYHD : ' . number_format($monatantCmdAutre, 2) . ' &euro;</span></p><p><span class="badge badge-info">WTP : ' . number_format($monatantCmdWtpAutre, 2) . ' &euro;</span></p>';

		// <th>CA MYHD</th>
		$CUMULE_CA_MYHD += $caMyhdAutre;
		$tabvalues[] = '<p><span class="badge badge-success">MYHD : ' . number_format($caMyhdAutre, 2) . ' &euro;</span></p><p><span class="badge badge-success">WTP : ' . number_format($caMyhdWtpAutre, 2) . ' &euro;</span></p>';


		$CUMULE_TAUX_NB_CMD += $TAUX_NB_CMD_AUTRE;
		$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_CMD_AUTRE, 2) . '%</span>';


		$CUMULE_TAUX_M_CMD += $TAUX_M_CMD_AUTRE;
		$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_CMD_AUTRE, 2) . '%</span>';

		// <th>CA MYHD (%)</th>
		$CUMULE_TAUX_CA_MYHD = ($CUMULE_OBJECTIF_COM_CA_MYHD > 0) ? ($CUMULE_CA_MYHD / $CUMULE_OBJECTIF_COM_CA_MYHD) * 100 : 0;
		$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD, 2) . '%</span>';

		//$tabvalues [] =6;
		$tabjson[] = $tabvalues;

		// EQUIPE ADMINISTRATIFS GONZAGUE
		$CUMULE_OBJECTIF_COM_NB_CMD_G = $CUMULE_OBJECTIF_COM_M_CMD_G = $CUMULE_OBJECTIF_COM_CA_MYHD_G = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 1');
		if ($codeRepresentative > 0) {
			$qb->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeRepresentative);
		}
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$CUMULE_NB_CMD_G = $CUMULE_M_CMD_G = $CUMULE_CA_MYHD_G = $CUMULE_TAUX_NB_CMD_G = $CUMULE_TAUX_M_CMD_G = $CUMULE_TAUX_CA_MYHD_G = 0;
			foreach ($results as $r) {
				$tabvalues = array();
				$TAB_STATS = $tools->get_commandes_stats_by_code_representative($r->getRepresentativecode(), $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS = $tools->get_stats_wtp_commandes($date_first, $date_last, $r->getRepresentativecode(), $idCurrency);

				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'CMD');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($type == 1) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$CUMULE_OBJECTIF_COM_NB_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($type == 2) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$CUMULE_OBJECTIF_COM_NB_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($type == 3) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$CUMULE_OBJECTIF_COM_NB_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_CMD_G += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD_G += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				$blockObjectifs = '<p>Nb commandes : ' . $ObjectifNbDevis . '</p>' . '<p>Montant commandes : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB COMMANDE</th>
				$nbcmd = $TAB_STATS['NB_CMD'];
				$CUMULE_NB_CMD += $nbcmd;
				$CUMULE_NB_CMD_G += $nbcmd;
				$nbcmdWtp = $TAB_WTP_STATS['NB_CMD'];
				$tabvalues[] = '<p><span class="badge badge-warning">MYHD : ' . $nbcmd . '</span></p><p><span class="badge badge-warning">WTP : ' . $nbcmdWtp . '</span></p>';
				// <th>M COMMANDE</th>
				$monatantCmd = $TAB_STATS['M_CMD'];
				$CUMULE_M_CMD += $monatantCmd;
				$CUMULE_M_CMD_G += $monatantCmd;
				$monatantCmdWtp = $TAB_WTP_STATS['M_CMD'];
				$tabvalues[] = '<p><span class="badge badge-info">MYHD : ' . number_format($monatantCmd, 2) . ' &euro;</span></p><p><span class="badge badge-info">WTP : ' . number_format($monatantCmdWtp, 2) . ' &euro;</span></p>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;
				$CUMULE_CA_MYHD_G += $caMyhd;
				$caMyhdWtp = $TAB_WTP_STATS['CA_MYHD'];
				$tabvalues[] = '<p><span class="badge badge-success">MYHD : ' . number_format($caMyhd, 2) . ' &euro;</span></p><p><span class="badge badge-success">WTP : ' . number_format($caMyhdWtp, 2) . ' &euro;</span></p>';
				// <th>NB COMMANDE (%)</th>
				$TAUX_NB_CMD = $TAB_STATS['TAUX_NB_CMD'];
				$CUMULE_TAUX_NB_CMD += $TAUX_NB_CMD;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_CMD, 2) . '%</span>';
				// <th>M COMMANDE (%)</th>
				$TAUX_M_CMD = $TAB_STATS['TAUX_M_CMD'];
				$CUMULE_TAUX_M_CMD += $TAUX_M_CMD;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_CMD, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
			if ($codeRepresentative == 0) {
				// Ajouter Cumule
				$tabvalues = array();
				// Class
				$tabvalues[] = 'warning';
				// <th>COMERCIAL</th>
				$tabvalues[] = 'CUMULE MYHD DIRECTION';
				// <th>NB DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_CMD_G . '</span>';
				// <th>M DEVIS</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_CMD_G, 2) . '</span>';
				// <th>CA MYHD</th>
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD_G, 2) . '</span>';
				// <th>NB DEVIS (%)</th>
				$CUMULE_TAUX_NB_CMD_G = ($CUMULE_OBJECTIF_COM_NB_CMD_G > 0) ? ($CUMULE_NB_CMD_G / $CUMULE_OBJECTIF_COM_NB_CMD_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_CMD_G, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$CUMULE_TAUX_M_CMD_G = ($CUMULE_OBJECTIF_COM_M_CMD_G > 0) ? ($CUMULE_M_CMD_G / $CUMULE_OBJECTIF_COM_M_CMD_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_CMD_G, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$CUMULE_TAUX_CA_MYHD_G = ($CUMULE_OBJECTIF_COM_CA_MYHD_G > 0) ? ($CUMULE_CA_MYHD_G / $CUMULE_OBJECTIF_COM_CA_MYHD_G) * 100 : 0;
				$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD_G, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}
		if ($codeRepresentative == 0) {
			//Statistiques WTP

			$TAB_STATS = $tools->get_stats_wtp_commandes($date_first, $date_last);

			// Ajouter Cumule
			$tabvalues = array();
			// Class
			$tabvalues[] = 'info';
			// <th>LABEL</th>
			$tabvalues[] = 'CUMULE WTP';
			// <th>NB DEVIS</th>
			$WTP_NB_CMD = $TAB_STATS['NB_CMD'];
			$WTP_M_CMD = $TAB_STATS['M_CMD'];
			$WTP_CA_MYHD = $TAB_STATS['CA_MYHD'];
			$tabvalues[] = '<span class="label label-success">' . $WTP_NB_CMD . '</span>';
			// <th>M DEVIS</th>
			$tabvalues[] = '<span class="label label-info">' . number_format($WTP_M_CMD, 2) . '</span>';
			// <th>CA MYHD</th>
			$tabvalues[] = '<span class="label label-success">' . number_format($WTP_CA_MYHD, 2) . '</span>';
			// <th>NB DEVIS (%)</th>
			$tabvalues[] = '--';
			// <th>M DEVIS (%)</th>
			$tabvalues[] = '--';
			// <th>CA MYHD (%)</th>
			$tabvalues[] = '--';

			$tabjson[] = $tabvalues;

			// Ajouter Cumule
			$tabvalues = array();
			// Class
			$tabvalues[] = 'success';
			// <th>COMERCIAL</th>
			$tabvalues[] = 'CUMULE GLOBAL';
			// <th>NB DEVIS</th>
			$CUMULE_NB_CMD = $CUMULE_NB_CMD + $WTP_NB_CMD;
			$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_CMD . '</span>';
			// <th>M DEVIS</th>
			$CUMULE_M_CMD = $CUMULE_M_CMD + $WTP_M_CMD;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_CMD, 2) . '</span>';
			// <th>CA MYHD</th>
			$CUMULE_CA_MYHD = $CUMULE_CA_MYHD + $WTP_CA_MYHD;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_CA_MYHD, 2) . '</span>';
			// <th>NB DEVIS (%)</th>
			$CUMULE_TAUX_NB_CMD = ($CUMULE_OBJECTIF_COM_NB_CMD > 0) ? ($CUMULE_NB_CMD / $CUMULE_OBJECTIF_COM_NB_CMD) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_NB_CMD, 2) . '%</span>';
			// <th>M DEVIS (%)</th>
			$CUMULE_TAUX_M_CMD = ($CUMULE_OBJECTIF_COM_M_CMD_G > 0) ? ($CUMULE_M_CMD / $CUMULE_OBJECTIF_COM_M_CMD) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_M_CMD, 2) . '%</span>';
			// <th>CA MYHD (%)</th>
			$CUMULE_TAUX_CA_MYHD = ($CUMULE_OBJECTIF_COM_CA_MYHD > 0) ? ($CUMULE_CA_MYHD / $CUMULE_OBJECTIF_COM_CA_MYHD) * 100 : 0;
			$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_TAUX_CA_MYHD, 2) . '%</span>';

			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * STATISTIQUES RECAPITULATIF DES COMMANDES
	 */
	public function sdtStatsRecapitulatifCmdAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$request = $this->getRequest();
		$idCurrency = 1;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
			// Code rep
			if (isset($data_posted['CODE_REP']) && !empty($data_posted['CODE_REP'])) {
				if ($data_posted['CODE_REP'] > 0) {
					$codeRepresentative = $data_posted['CODE_REP'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);
		//Jour
		$date = new \DateTime();
		$date_first_day = $date->format('Y-m-d');
		$dLast = new \DateTime($date_first_day);
		$dLast->add(new \DateInterval('P1D'));
		$date_last_day = $dLast->format('Y-m-d');
		//Mois
		$date = new \DateTime();
		$format1 = $date->format('Y-m');
		$date = new \DateTime($format1 . '-01');
		$date_first_month = $date->format('Y-m-d');
		$dLast = new \DateTime($date_first_month);
		$dLast->add(new \DateInterval('P1M'));
		$date_last_month = $dLast->format('Y-m-d');
		//Année
		$date = new \DateTime();
		$format1 = $date->format('Y');
		$date = new \DateTime($format1 . '-01-01');
		$date_first_year = $date->format('Y-m-d');
		$dLast = new \DateTime($date_first_year);
		$dLast->add(new \DateInterval('P1Y'));
		$date_last_year = $dLast->format('Y-m-d');



		$request = $this->getRequest();
		if ($request->isPost()) {

			$data_posted = $request->getPost();
			if (isset($data_posted['DATE_FILTRE_DAY'])) {
				$date = new \DateTime($data_posted['DATE_FILTRE_DAY']);
				$date_first_day = $date->format('Y-m-d');
				$dLast = new \DateTime($date_first_day);
				$date_last_day = $dLast->format('Y-m-d');
			}

			if (isset($data_posted['DATE_FILTRE_MONTH'])) {
				$f1 = '01-' . $data_posted['DATE_FILTRE_MONTH'];
				$date = new \DateTime($f1);
				$date_first_month = $date->format('Y-m-d');
				$dLast = new \DateTime($date_first_month);
				$dLast->modify('last day of this month');
				$date_last_month = $dLast->format('Y-m-d');
			}

			if (isset($data_posted['DATE_FILTRE_YEAR'])) {
				$f1 = '01-01-' . $data_posted['DATE_FILTRE_YEAR'];
				$date = new \DateTime($f1);
				$date_first_year = $date->format('Y-m-d');
				$dLast = new \DateTime($date_first_year);
				$dLast->modify('last day of december this year');
				$date_last_year = $dLast->format('Y-m-d');
			}
		}




		$tabvalues = array();
		$TAB_STATS_DAY = $tools->get_recap_commandes_stats($date_first_day, $date_last_day, $idCurrency);
		$TAB_STATS_MONTH = $tools->get_recap_commandes_stats($date_first_month, $date_last_month, $idCurrency);
		$TAB_STATS_YEAR = $tools->get_recap_commandes_stats($date_first_year, $date_last_year, $idCurrency);

		// Class
		$tabvalues[] = '';
		// <th>LABEL</th>
		$tabvalues[] = 'NB CMD';
		// <th>PAR JOUR</th>
		$NB_CMD_DAY = $TAB_STATS_DAY['NB_CMD'];
		$tabvalues[] = '<span class="badge badge-primary">' . $NB_CMD_DAY . '</span>';
		// <th>PAR MOIS</th>
		$NB_CMD_MONTH = $TAB_STATS_MONTH['NB_CMD'];
		$tabvalues[] = '<span class="badge badge-primary">' . $NB_CMD_MONTH . '</span>';
		// <th>PAR ANNEE</th>
		$NB_CMD_YEAR = $TAB_STATS_YEAR['NB_CMD'];
		$tabvalues[] = '<span class="badge badge-primary">' . $NB_CMD_YEAR . '</span>';

		$tabjson[] = $tabvalues;


		$tabvalues = array();
		$M_CMD_DAY = $TAB_STATS_DAY['M_CMD'];
		$M_CMD_MONTH = $TAB_STATS_MONTH['M_CMD'];
		$M_CMD_YEAR = $TAB_STATS_YEAR['M_CMD'];
		// Class
		$tabvalues[] = '';
		// <th>LABEL</th>
		$tabvalues[] = 'CA CMD';
		// <th>PAR JOUR</th>
		$tabvalues[] = '<span class="badge badge-primary">' . number_format($M_CMD_DAY, 2) . ' ' . $currencySymbol . '</span>';
		// <th>PAR MOIS</th>
		$tabvalues[] = '<span class="badge badge-primary">' . number_format($M_CMD_MONTH, 2) . ' ' . $currencySymbol . '</span>';
		// <th>PAR ANNEE</th>
		$tabvalues[] = '<span class="badge badge-primary">' . number_format($M_CMD_YEAR, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		$tabvalues = array();
		// Class
		$tabvalues[] = '';
		// <th>LABEL</th>
		$tabvalues[] = 'CA MYHD';
		// <th>PAR JOUR</th>
		$CA_MYHD_CMD_DAY = $TAB_STATS_DAY['CA_MYHD'];
		$tabvalues[] = '<span class="badge badge-success">' . number_format($CA_MYHD_CMD_DAY, 2) . ' ' . $currencySymbol . '</span>';
		// <th>PAR MOIS</th>
		$CA_MYHD_CMD_MONTH = $TAB_STATS_MONTH['CA_MYHD'];
		$tabvalues[] = '<span class="badge badge-primary">' . number_format($CA_MYHD_CMD_MONTH, 2) . ' ' . $currencySymbol . '</span>';
		// <th>PAR ANNEE</th>
		$CA_MYHD_CMD_YEAR = $TAB_STATS_YEAR['CA_MYHD'];
		$tabvalues[] = '<span class="badge badge-primary">' . number_format($CA_MYHD_CMD_YEAR, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	/**
	 * Source datatable statistiques par commercial devis
	 */
	public function sdtIndividualStatsComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCurrency = 1;
		$codeCommercial = 0;
		if ($loggedUser->getRankuser() == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode();
		}

		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$request = $this->getRequest();
		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
		} elseif ($type == 2) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
		}

		if ($request->isPost()) {
			$filtre = $request->getPost();
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');

				$interval = date_diff($d1, $d2);
				$nbdays = $interval->format('%a');

				if ($nbdays < 2) {
					$type = 1;
				} elseif ($nbdays >= 2 && $nbdays <= 30) {
					$type = 2;
				} elseif ($nbdays > 30) {
					$type = 3;
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);
		// error_log("INTERVAL :".$date_first.' ===> '.$date_last);

		$CUMULE_OBJECTIF_COM_NB_DEVIS = $CUMULE_OBJECTIF_COM_M_DEVIS = $CUMULE_OBJECTIF_COM_CA_MYHD = 0;

		// EQUIPE COMMERCIAL ERIC
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 0')->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeCommercial);

		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$CUMULE_NB_DEVIS = $CUMULE_M_DEVIS = $CUMULE_CA_MYHD = $CUMULE_TAUX_NB_DEVIS = $CUMULE_TAUX_M_DEVIS = $CUMULE_TAUX_CA_MYHD = 0;
			foreach ($results as $r) {
				$tabvalues = array();
				$TAB_STATS = $tools->get_stats_devis($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);

				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'DEVIS');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($type == 1) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($type == 2) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($type == 3) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				$blockObjectifs = '<p>Nb devis : ' . $ObjectifNbDevis . '</p>' . '<p>Montant devis : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB DEVIS</th>
				$nbdevis = $TAB_STATS['NB_DEVIS'];
				$CUMULE_NB_DEVIS += $nbdevis;

				$tabvalues[] = '<span class="label label-warning">' . $nbdevis . '</span>';
				// <th>M DEVIS</th>
				$monatantDevis = $TAB_STATS['M_DEVIS'];
				$CUMULE_M_DEVIS += $monatantDevis;

				$tabvalues[] = '<span class="label label-info">' . number_format($monatantDevis, 2) . ' ' . $currencySymbol . '</span>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$tabvalues[] = '<span class="label label-success">' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span>';
				// <th>NB DEVIS (%)</th>
				$TAUX_NB_DEVIS = $TAB_STATS['TAUX_NB_DEVIS'];
				$CUMULE_TAUX_NB_DEVIS += $TAUX_NB_DEVIS;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_DEVIS, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$TAUX_M_DEVIS = $TAB_STATS['TAUX_M_DEVIS'];
				$CUMULE_TAUX_M_DEVIS += $TAUX_M_DEVIS;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_DEVIS, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function sdtIndividualStatsComDevisEncoursAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCurrency = 1;

		$codeCommercial = 0;
		if ($loggedUser->getRankuser() == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode();
		}

		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$request = $this->getRequest();
		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
		} elseif ($type == 2) {

			// $date = new \DateTime ();
			// $date_first = $date->format ( 'Y-m-d' );
			// $dLast = new \DateTime ( $date_first );
			// $dLast->add ( new \DateInterval ( 'P1M' ) );
			// $date_last = $dLast->format ( 'Y-m-d' );

			$format1 = '2018-11';
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');

			$date2 = new \DateTime();
			$format12 = $date2->format('Y-m');
			$date1 = new \DateTime($format12 . '-01');
			$date_first1 = $date1->format('Y-m-d');
			$dLast = new \DateTime($date_first1);

			// $date = new \DateTime ();
			// $format1 = $date->format ( 'Y-m' );
			// $date = new \DateTime ( $format1 . '-01' );
			// $date_first = $date->format ( 'Y-m-d' );
			// $dLast = new \DateTime ( $date_first );
			// error_log("INTERVAL1 :".$dLast->format ( 'Y-m-d' ));
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			// error_log("INTERVAL2 :".$date_last);
		}

		if ($request->isPost()) {
			$filtre = $request->getPost();
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');

				$interval = date_diff($d1, $d2);
				$nbdays = $interval->format('%a');

				if ($nbdays < 2) {
					$type = 1;
				} elseif ($nbdays >= 2 && $nbdays <= 30) {
					$type = 2;
				} elseif ($nbdays > 30) {
					$type = 3;
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);
		// error_log("INTERVAL :".$date_first.' ===> '.$date_last);

		$CUMULE_OBJECTIF_COM_NB_DEVIS = $CUMULE_OBJECTIF_COM_M_DEVIS = $CUMULE_OBJECTIF_COM_CA_MYHD = 0;

		// EQUIPE COMMERCIAL ERIC
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 0')->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeCommercial);

		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$CUMULE_NB_DEVIS = $CUMULE_M_DEVIS = $CUMULE_CA_MYHD = $CUMULE_TAUX_NB_DEVIS = $CUMULE_TAUX_M_DEVIS = $CUMULE_TAUX_CA_MYHD = 0;
			foreach ($results as $r) {
				$tabvalues = array();
				$TAB_STATS = $tools->get_stats_devis_encours($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);

				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'DEVIS');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($type == 1) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($type == 2) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($type == 3) {
					$CUMULE_OBJECTIF_COM_NB_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_DEVIS += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				$blockObjectifs = '<p>Nb devis : ' . $ObjectifNbDevis . '</p>' . '<p>Montant devis : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB DEVIS</th>
				$nbdevis = $TAB_STATS['NB_DEVIS'];
				$CUMULE_NB_DEVIS += $nbdevis;

				$tabvalues[] = '<span class="label label-warning">' . $nbdevis . '</span>';
				// <th>M DEVIS</th>
				$monatantDevis = $TAB_STATS['M_DEVIS'];
				$CUMULE_M_DEVIS += $monatantDevis;

				$tabvalues[] = '<span class="label label-info">' . number_format($monatantDevis, 2) . ' ' . $currencySymbol . '</span>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$tabvalues[] = '<span class="label label-success">' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span>';
				// <th>NB DEVIS (%)</th>
				$TAUX_NB_DEVIS = $TAB_STATS['TAUX_NB_DEVIS'];
				$CUMULE_TAUX_NB_DEVIS += $TAUX_NB_DEVIS;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_DEVIS, 2) . '%</span>';
				// <th>M DEVIS (%)</th>
				$TAUX_M_DEVIS = $TAB_STATS['TAUX_M_DEVIS'];
				$CUMULE_TAUX_M_DEVIS += $TAUX_M_DEVIS;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_DEVIS, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * Stats par commercial individual
	 */
	public function sdtIndividualStatsCommandesComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCurrency = 1;
		$codeCommercial = 0;
		if ($loggedUser->getRankuser() == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode();
		}
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$request = $this->getRequest();

		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			// $dLast->add ( new \DateInterval ( 'P1D' ) );
			$date_last = $dLast->format('Y-m-d');
		} elseif ($type == 2) {

			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			// $dLast->add ( new \DateInterval ( 'P1M' ) );
			$dLast->modify('last day of this month');
			$date_last = $dLast->format('Y-m-d');
		}

		if ($request->isPost()) {
			$filtre = $request->getPost();
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');

				$interval = date_diff($d1, $d2);
				$nbdays = $interval->format('%a');

				if ($nbdays < 2) {
					$type = 1;
				} elseif ($nbdays >= 2 && $nbdays <= 30) {
					$type = 2;
				} elseif ($nbdays > 30) {
					$type = 3;
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		$CUMULE_OBJECTIF_COM_NB_CMD = $CUMULE_OBJECTIF_COM_M_CMD = $CUMULE_OBJECTIF_COM_CA_MYHD = 0;
		// EQUIPE COMMERCIAL ERIC
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1')->andWhere('r.repcomm = 0')->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeCommercial);
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$CUMULE_NB_CMD = $CUMULE_M_CMD = $CUMULE_CA_MYHD = $CUMULE_TAUX_NB_CMD = $CUMULE_TAUX_M_CMD = $CUMULE_TAUX_CA_MYHD = 0;
			foreach ($results as $r) {
				$tabvalues = array();
				$TAB_STATS = $tools->get_commandes_stats_by_code_representative($r->getRepresentativecode(), $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS = $tools->get_stats_wtp_commandes($date_first, $date_last, $r->getRepresentativecode(), $idCurrency);

				$nbcmdWtp = $TAB_WTP_STATS['NB_CMD'];
				$monatantCmdWtp = $TAB_WTP_STATS['M_CMD'];
				$caMyhdWtp = $TAB_WTP_STATS['CA_MYHD'];


				$dt = new \DateTime($date_first);
				$TAB_OBJECTIFS = $tools->get_objectifs_commercial($r->getRepresentativecode(), 'CMD');
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>
				if ($type == 1) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_JOUR'] . ' / jour';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_JOUR'] . ' € / jour';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_JOUR'] . ' € / jour';
				} elseif ($type == 2) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_MOIS'] . ' / mois';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_MOIS'] . ' € / mois';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_MOIS'] . ' € / mois';
				} elseif ($type == 3) {
					$CUMULE_OBJECTIF_COM_NB_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_M_CMD += $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'];
					$CUMULE_OBJECTIF_COM_CA_MYHD += $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'];

					$ObjectifNbDevis = $TAB_OBJECTIFS['OBJECTIF_COM_NB_DEVIS_YEAR'] . ' / année';
					$ObjectifMontantDevis = $TAB_OBJECTIFS['OBJECTIF_COM_M_DEVIS_YEAR'] . ' € / année';
					$ObjectifCaMyhd = $TAB_OBJECTIFS['OBJECTIF_COM_CAMYHD_YEAR'] . ' € / année';
				}

				$blockObjectifs = '<p>Nb commandes : ' . $ObjectifNbDevis . '</p>' . '<p>Montant commandes : ' . $ObjectifMontantDevis . '</p>' . '<p>Ca MYHD : ' . $ObjectifCaMyhd . '</p>';
				$btn_infos_objectifs = '<a style="cursor:pointer;color:#428bca;" class="popovers" data-container="body" data-html="true" data-content="' . $blockObjectifs . '" data-trigger="hover" data-placement="bottom" data-original-title="Objectifs"><i class="fa fa-info-circle"></i> Objectifs</a>';

				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>' . $btn_infos_objectifs;
				// <th>NB COMMANDE</th>
				$nbcmd = $TAB_STATS['NB_CMD'];
				$CUMULE_NB_CMD += $nbcmd;

				$tabvalues[] = '<p><span class="label label-warning">' . $nbcmd . '</span></span></p><p><span class="label label-warning">WTP : ' . $nbcmdWtp . '</span></p>';
				// <th>M COMMANDE</th>
				$monatantCmd = $TAB_STATS['M_CMD'];
				$CUMULE_M_CMD += $monatantCmd;

				$tabvalues[] = '<p><span class="label label-info">' . number_format($monatantCmd, 2) . ' ' . $currencySymbol . '</span></p><p><span class="label label-info">WTP : ' . number_format($monatantCmdWtp, 2) . ' ' . $currencySymbol . '</span></p>';
				// <th>CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$tabvalues[] = '<p><span class="label label-success">' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span></p><p><span class="label label-success">WTP : ' . number_format($caMyhdWtp, 2) . ' ' . $currencySymbol . '</span></p>';
				// <th>NB COMMANDE (%)</th>
				$TAUX_NB_CMD = $TAB_STATS['TAUX_NB_CMD'];
				$CUMULE_TAUX_NB_CMD += $TAUX_NB_CMD;
				$tabvalues[] = '<span class="label label-warning">' . number_format($TAUX_NB_CMD, 2) . '%</span>';
				// <th>M COMMANDE (%)</th>
				$TAUX_M_CMD = $TAB_STATS['TAUX_M_CMD'];
				$CUMULE_TAUX_M_CMD += $TAUX_M_CMD;
				$tabvalues[] = '<span class="label label-info">' . number_format($TAUX_M_CMD, 2) . '%</span>';
				// <th>CA MYHD (%)</th>
				$TAUX_CA_MYHD = $TAB_STATS['TAUX_CA_MYHD'];
				$CUMULE_TAUX_CA_MYHD += $TAUX_CA_MYHD;
				$tabvalues[] = '<span class="label label-success">' . number_format($TAUX_CA_MYHD, 2) . '%</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function getRepresentativesAction()
	{
		$json = array();
		// new Representative();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'r.representativecode',
			'r.representativename'
		))->from('Admin\Entity\Representative', 'r')->where('r.representativeactive = 1');
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $r) {
				$json['"' . $r['representativecode'] . '"'] = $r['representativename'];
			}
		}
		echo json_encode($json);
		exit();
	}
	/**
	 * STATS DEVISEUR
	 */
	public function sdtStatsDeviseurAction()
	{
		$admin_tools = $this->AdminTools();
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;

		$date = new \DateTime();
		$date_first = $date->format('Y-m-d');
		$dLast = new \DateTime($date_first);
		$dLast->add(new \DateInterval('P1D'));
		$date_last = $dLast->format('Y-m-d');

		$request = $this->getRequest();
		if ($request->isPost()) {
			$filtre = $request->getPost();
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');
			}

			// Code rep
			if (isset($filtre['CODE_REP']) && !empty($filtre['CODE_REP'])) {
				if ($filtre['CODE_REP'] > 0) {
					$codeRepresentative = $filtre['CODE_REP'];
				}
			}
		}

		// error_log("INTERVAL :".$date_first.' ===> '.$date_last);

		$CUMULE_NB_DEVIS = 0;
		new HdQuote();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'q.idfkuser'
		))->from('Admin\Entity\HdQuote', 'q')->groupBy('q.idfkuser');

		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $q) {
				$nbdevis = $tools->get_nbdevis_deviseur($q['idfkuser'], $date_first, $date_last, $codeRepresentative);
				$CUMULE_NB_DEVIS += $nbdevis;
				$tabvalues = array();
				// Class
				$tabvalues[] = '';
				// Deviseur
				$tabvalues[] = $admin_tools->getNameUser($q['idfkuser']);
				// Nb
				$tabvalues[] = '<span class="label label-info">' . $nbdevis . '</span>';

				$tabjson[] = $tabvalues;
			}
			$tabvalues = array();
			// Class
			$tabvalues[] = 'success';
			// Deviseur
			$tabvalues[] = 'TOTAL';
			// Nb
			$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_DEVIS . '</span>';

			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * STATISTICS CHIFFRE D'AFFAIRE
	 */
	public function sourceStatsCaAmchartAction()
	{
		$request = $this->getRequest();
		$tools = $this->StatistiquesTools();

		$codeRepresentative = 0;
		$date_now = new \DateTime();
		$date_now->modify('first day of this month');
		$date_now->modify('first day of next month');
		$year_now = $date_now->format('Y');
		$mois = $date_now->format('m');
		$jour = $date_now->format('d');
		$year_old = $year_now - 1;
		$old_date = new \DateTime($year_old . '-' . $mois . '-' . $jour);

		$old_date->modify('first day of this month');

		// error_log($old_date->format ( 'd-m-Y' ).'==>'.$date_now->format ( 'd-m-Y' ));

		$dates = $tools->DatePeriod_start_end($old_date->format('d-m-Y'), $date_now->format('d-m-Y'));
		$idCurrency = 1;
		if ($request->isPost()) {
			$filtre = $request->getPost();
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$dates = $tools->DatePeriod_start_end($filtre['DATE_RANGE_FROM'], $filtre['DATE_RANGE_TO']);
			}
			// Code rep
			if (isset($filtre['CODE_REP']) && !empty($filtre['CODE_REP'])) {
				if ($filtre['CODE_REP'] > 0) {
					$codeRepresentative = $filtre['CODE_REP'];
				}
			}
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		$dataSet = array();
		foreach ($dates as $d) {
			$di = new \DateTime($d);

			$dft = $di;
			$dft->modify('last day of this month');

			$df = $dft->format('Y-m-d');

			$tab = $tools->get_camyhd_amchart($d, $df, $codeRepresentative, $idCurrency);
			$caMyhd = $nbCmd = 0;
			if (isset($tab['CA_MYHD']) && !empty($tab['CA_MYHD'])) {
				$caMyhd = $tab['CA_MYHD'];
				$nbCmd = $tab['NB_CMD'];
			}

			$dataSet[] = array(
				"lineColor" => "#E26A6A",
				"date" => $di->format('Y-m-d'),
				"ca" => $caMyhd,
				"customDescription" => '(' . $nbCmd . ' cmds) ' . $caMyhd . ' ' . $currencySymbol
			);
		}
		// die();
		echo json_encode($dataSet);
		exit();
	}

	/**
	 * Statistiques tableau de bord fournisseurs
	 */
	public function getStatsDashboardFrsAction()
	{
		$tools = $this->StatistiquesTools();

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$idSupplier = $loggedUser->getIdfksupplier();

		$request = $this->getRequest();
		$START_DATE = null;
		$END_DATE = null;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			if (isset($data_posted['START_DATE']) && !empty($data_posted['START_DATE'])) {
				$START_DATE = $data_posted['START_DATE'];
			}
			if (isset($data_posted['END_DATE']) && !empty($data_posted['END_DATE'])) {
				$END_DATE = $data_posted['END_DATE'];
			}
		}

		$STATS_P_COMMISSION = $STATS_NB_JOBS = $STATS_TOTAL_RFQS = $STATS_ANNULATION_RFQS = $STATS_ATT_RFQS = $STATS_TRTR_RFQS = $STATS_TRTNR_RFQS = 0;
		$PV = $PA = $PAO = $NB_JOBS_FOR_RETENUE = $NB_JOBS_FOR_NON_RETENUE = $P_COMMISSION_FOR_RETENUE = $PV_FOR_RETENUE = $P_COMMISSION_FOR_NON_RETENUE = $PV_FOR_NON_RETENUE = $NB_JOBS_FOR_RFQ_ANNUL = $P_COMMISSION_FOR_RFQ_ANNUL = $PV_FOR_RFQ_ANNUL = 0;
		if ($idSupplier > 0) {
			$TAB = $tools->get_stats_rfqs_frs($START_DATE, $END_DATE, $idSupplier);
			$STATS_TOTAL_RFQS = $TAB['STATS_TOTAL_RFQS'];
			$STATS_ANNULATION_RFQS = $TAB['STATS_ANNULATION_RFQS'];
			$STATS_ATT_RFQS = $TAB['STATS_ATT_RFQS'];
			$STATS_TRTR_RFQS = $TAB['STATS_TRTR_RFQS'];
			$STATS_TRTNR_RFQS = $TAB['STATS_TRTNR_RFQS'];

			$STATS_NB_JOBS = $TAB['STATS_NB_JOBS'];

			$STATS_P_COMMISSION = $TAB['STATS_P_COMMISSION'];

			$PV = $TAB['STATS_PV'];
			$PA = $TAB['STATS_PA'];
			$PAO = $TAB['STATS_PAO'];

			$NB_JOBS_FOR_RETENUE = $TAB['NB_JOBS_FOR_RETENUE'];
			$NB_JOBS_FOR_NON_RETENUE = $TAB['NB_JOBS_FOR_NON_RETENUE'];

			$P_COMMISSION_FOR_RETENUE = $TAB['P_COMMISSION_FOR_RETENUE'];
			$PV_FOR_RETENUE = $TAB['PV_FOR_RETENUE'];
			$P_COMMISSION_FOR_NON_RETENUE = $TAB['P_COMMISSION_FOR_NON_RETENUE'];
			$PV_FOR_NON_RETENUE = $TAB['PV_FOR_NON_RETENUE'];

			//Annuléé
			$NB_JOBS_FOR_RFQ_ANNUL = $TAB['NB_JOBS_FOR_RFQ_ANNUL'];
			$P_COMMISSION_FOR_RFQ_ANNUL = $TAB['P_COMMISSION_FOR_RFQ_ANNUL'];
			$PV_FOR_RFQ_ANNUL = $TAB['PV_FOR_RFQ_ANNUL'];
		}

		$array = array(
			'STATS_NB_JOBS' => $STATS_NB_JOBS,
			'STATS_P_COMMISSION' => $STATS_P_COMMISSION,
			'STATS_TOTAL_RFQS' => $STATS_TOTAL_RFQS,
			'STATS_ANNULATION_RFQS' => $STATS_ANNULATION_RFQS,
			'STATS_ATT_RFQS' => $STATS_ATT_RFQS,
			'STATS_TRTR_RFQS' => $STATS_TRTR_RFQS,
			'STATS_TRTNR_RFQS' => $STATS_TRTNR_RFQS,

			'STATS_PV' => $PV,
			'STATS_PA' => $PA,
			'STATS_PAO' => $PAO,

			'STATS_NB_JOBS_FOR_RETENUE' => $NB_JOBS_FOR_RETENUE,
			'STATS_NB_JOBS_FOR_NON_RETENUE' => $NB_JOBS_FOR_NON_RETENUE,

			'STATS_P_COMMISSION_FOR_RETENUE' => $P_COMMISSION_FOR_RETENUE,
			'STATS_PV_FOR_RETENUE' => $PV_FOR_RETENUE,
			'STATS_P_COMMISSION_FOR_NON_RETENUE' => $P_COMMISSION_FOR_NON_RETENUE,
			'STATS_PV_FOR_NON_RETENUE' => $PV_FOR_NON_RETENUE,

			'STATS_NB_JOBS_FOR_RFQ_ANNUL' => $NB_JOBS_FOR_RFQ_ANNUL,
			'STATS_P_COMMISSION_FOR_RFQ_ANNUL' => $P_COMMISSION_FOR_RFQ_ANNUL,
			'STATS_PV_FOR_RFQ_ANNUL' => $PV_FOR_RFQ_ANNUL,

		);
		return new JsonModel($array);
		exit();
	}
	public function getSdtDashboardRfqsFrsAction()
	{
		$admin_tools = $this->AdminTools();
		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idSupplier = $loggedUser->getIdfksupplier();

		$dateNow = new \DateTime();

		$tabjson = array();
		if ($idSupplier > 0) {
			$request = $this->getRequest();
			$START_DATE = null;
			$END_DATE = null;
			if ($request->isPost()) {
				$data_posted = $request->getPost();

				// Cas export
				if (isset($data_posted['EXPORT']) && !empty($data_posted['EXPORT'])) {
					if ($data_posted['EXPORT'] == 1) {
						$success = false;
						$headerXls = array(
							'N° DEMANDE',
							'ETAT DEMANDE',
							'DATE',
							'NB OFFRES',
							"N° DEVIS",
							"ETAT DEVIS",
							"TITRE",
							"QUANTITÉ",
							"RETARD"
						);

						if (count($data_posted['selection']) > 0) {
							foreach ($data_posted['selection'] as $id) {
								$r = $this->getEntityManager()->find('Admin\Entity\HdRfq', $id);
								$nbOffres = $admin_tools->getNbOffresByRfq($r->getIdRfq());
								$dateCreation = ($r->getDatecreationrfq() != null) ? $r->getDatecreationrfq()->format('d-m-Y H:i:s') : '';

								$nbJours = 0;
								if ($r->getDatecreationrfq() != null) {
									$interval = date_diff($r->getDatecreationrfq(), $dateNow);
									$nbJours = $interval->days;

									// create an iterateable period of date (P1D equates to 1 day)
									$period = new \DatePeriod($r->getDatecreationrfq(), new \DateInterval('P1D'), $dateNow);
									// error_log(print_r($period,true));
									foreach ($period as $dt) {
										$curr = $dt->format('D');
										// substract if Saturday or Sunday
										if ($curr == 'Sat' || $curr == 'Sun') {
											$nbJours--;
										}
									}
								}

								$bodyXls[] = array(
									$id,
									$r->getEtatdemande(),
									$dateCreation,
									$nbOffres,
									$r->getIfkquote()->getQuotenumber() . '/' . $r->getIfkquote()->getVarnumber(),
									$r->getIfkquote()->getQuotestatus(),
									$r->getIfkquote()->getQuotetitle(),
									$r->getIfkquote()->getQuantity(),
									$nbJours . ' jour(s)'
								);
							}
							if (count($bodyXls) > 0) {
								$admin_tools->getExportXls($headerXls, $bodyXls);
							}
						}

						$response = array(
							'success' => $success
						);
						return new JsonModel($response);
						exit();
					}
				}

				if (isset($data_posted['START_DATE']) && !empty($data_posted['START_DATE'])) {
					$START_DATE = $data_posted['START_DATE'];
				}
				if (isset($data_posted['END_DATE']) && !empty($data_posted['END_DATE'])) {
					$END_DATE = $data_posted['END_DATE'];
				}
			}

			if ($START_DATE != null && $END_DATE != null) {
				// var_dump($idSupplier.'===>'.$START_DATE.'==>'.$END_DATE);
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('r.etatdemande = :etatdemande')->setParameter('etatdemande', 'Envoyé')->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $START_DATE)->setParameter('last', $END_DATE);
				$results = $qb->getQuery()->getResult();
				if (count($results) > 0) {
					foreach ($results as $r) {
						// Sans offres
						$nbOffres = $admin_tools->getNbOffresByRfq($r->getIdRfq());
						// On affiche pas les demandes si devis dans la liste
						if (in_array($r->getIfkquote()->getQuotestatus(), array(
							'Annulé',
							'Refusé'
						))) {
							continue;
						}
						// $r=new HdRfq();
						$tabvalues = array();
						// <th>CHECKBOX</th>
						$tabvalues[] = '<input type="checkbox" class="checkboxes" value="' . $r->getIdRfq() . '" />';
						// <th>DEMANDE</th>
						$class_label_demande = $admin_tools->getClassEtatDemandeOffrePrix($r->getEtatdemande());
						$dateCreation = ($r->getDatecreationrfq() != null) ? $r->getDatecreationrfq()->format('d-m-Y H:i:s') : '';
						$spanNum = '<p><span class="badge badge-' . $class_label_demande . '"> N° : ' . $r->getIdRfq() . '</span> <span class="badge badge-' . $class_label_demande . '">Etat : ' . $r->getEtatdemande() . '</span> <span class="badge badge-' . $class_label_demande . '">Date : ' . $dateCreation . '</span><p>';
						$tabvalues[] = $spanNum;
						// OFFRE
						$tabvalues[] = '<span class="badge badge-primary">' . $nbOffres . ' offre(s)</span>';
						// <th>DEVIS</th>

						$class_etat_devis = $admin_tools->getClassEtatDevis($r->getIfkquote()->getQuotestatus());
						$etatDevis = ' <span class="badge badge-' . $class_etat_devis . '">Devis ' . $r->getIfkquote()->getQuotestatus() . '</span>';

						$spanDevis = '<span class="badge badge-' . $class_etat_devis . '">' . $r->getIfkquote()->getQuotenumber() . '/' . $r->getIfkquote()->getVarnumber() . '</span>' . $etatDevis;

						$tabvalues[] = $spanDevis;
						// <th>TITRE</th>
						$titre = $r->getIfkquote()->getQuotetitle();
						if (strlen($r->getIfkquote()->getQuotetitle()) > 30) {
							//$titre = substr ( $r->getIfkquote ()->getQuotetitle (), 0, 30 ) . ' ...';
							$titre = mb_substr($r->getIfkquote()->getQuotetitle(), 0, 30, "utf-8") . ' ...';
						}

						$spanTitre = '<a data-container="body" data-trigger="hover" data-trigger="hover" data-placement="top" data-html="true" data-content="' . $r->getIfkquote()->getQuotetitle() . '" data-original-title="Titre" class="popovers" style="cursor:pointer;color:#333333;">' . $titre . '</a>';
						$tabvalues[] = $spanTitre;
						// <th>QUANTITÉ</th>
						$tabvalues[] = $r->getIfkquote()->getQuantity();
						// <th>RETARD</th>
						$nbJours = 0;
						if ($r->getDatecreationrfq() != null) {
							$interval = date_diff($r->getDatecreationrfq(), $dateNow);
							$nbJours = $interval->days;

							// create an iterateable period of date (P1D equates to 1 day)
							$period = new \DatePeriod($r->getDatecreationrfq(), new \DateInterval('P1D'), $dateNow);
							// error_log(print_r($period,true));
							foreach ($period as $dt) {
								$curr = $dt->format('D');
								// substract if Saturday or Sunday
								if ($curr == 'Sat' || $curr == 'Sun') {
									$nbJours--;
								}
							}
						}
						$tabvalues[] = '<span class="badge badge-danger">' . $nbJours . ' jour(s)</span>';

						$tabjson[] = $tabvalues;
					}
				}
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function getStatsDashboardClientAction()
	{
		$tools = $this->StatistiquesTools();

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		// new User();
		$idCustomer = $loggedUser->getIdcustomer();
		$taux_remplissage = 0;

		$request = $this->getRequest();
		$START_DATE = null;
		$END_DATE = null;
		$year = null;
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			if (isset($data_posted['ID_CUSTOMER']) && !empty($data_posted['ID_CUSTOMER'])) {
				$idCustomer = $data_posted['ID_CUSTOMER'];
				$taux_remplissage = $tools->CALCULATE_TAUX_REMPLISSAGE($idCustomer);
			}
			if (isset($data_posted['START_DATE']) && !empty($data_posted['START_DATE'])) {
				$START_DATE = $data_posted['START_DATE'];
			}
			if (isset($data_posted['END_DATE']) && !empty($data_posted['END_DATE'])) {
				$END_DATE = $data_posted['END_DATE'];
			}
			if (isset($data_posted['YEAR']) && !empty($data_posted['YEAR']) && $data_posted['YEAR'] != 'All') {
				$year = $data_posted['YEAR'];
			}
		}
		$STATS_CLIENT_NB_DEVIS = $STATS_CLIENT_NB_COMMANDES = $STATS_CLIENT_CA = $STATS_NB_RDV = $STATS_NB_RELANCE_REPORTEE = 0;
		$STATS_SPAN_PERCENT_DEVIS_ACCEPTE = $STATS_SPAN_NB_DEVIS_ACCEPTE = $STATS_SPAN_MANTANT_DEVIS_ACCEPTE = 0;
		$STATS_SPAN_PERCENT_DEVIS_REFUS = $STATS_SPAN_NB_DEVIS_REFUS = $STATS_SPAN_MANTANT_DEVIS_REFUS = 0;
		$STATS_SPAN_PERCENT_DEVIS_TRANSMIS = $STATS_SPAN_NB_DEVIS_TRANSMIS = $STATS_SPAN_MANTANT_DEVIS_TRANSMIS = 0;

		if ($idCustomer > 0) {
			$TAB = $tools->get_stats_customer($idCustomer, $year);
			$STATS_CLIENT_NB_DEVIS = $TAB['STATS_CLIENT_NB_DEVIS'];
			$STATS_CLIENT_NB_COMMANDES = $TAB['STATS_CLIENT_NB_COMMANDES'];
			$STATS_CLIENT_CA = $TAB['STATS_CLIENT_CA'];
			$STATS_CLIENT_CAMYHD = $TAB['STATS_CLIENT_CAMYHD'];
			// Devis accepté
			$STATS_SPAN_PERCENT_DEVIS_ACCEPTE = $TAB['STATS_SPAN_PERCENT_DEVIS_ACCEPTE'];
			$STATS_SPAN_NB_DEVIS_ACCEPTE = $TAB['STATS_SPAN_NB_DEVIS_ACCEPTE'];
			$STATS_SPAN_MANTANT_DEVIS_ACCEPTE = $TAB['STATS_SPAN_MANTANT_DEVIS_ACCEPTE'];

			// Devis refusé
			$STATS_SPAN_PERCENT_DEVIS_REFUS = $TAB['STATS_SPAN_PERCENT_DEVIS_REFUS'];
			$STATS_SPAN_NB_DEVIS_REFUS = $TAB['STATS_SPAN_NB_DEVIS_REFUS'];
			$STATS_SPAN_MANTANT_DEVIS_REFUS = $TAB['STATS_SPAN_MANTANT_DEVIS_REFUS'];

			// Devis transmis
			$STATS_SPAN_PERCENT_DEVIS_TRANSMIS = $TAB['STATS_SPAN_PERCENT_DEVIS_TRANSMIS'];
			$STATS_SPAN_NB_DEVIS_TRANSMIS = $TAB['STATS_SPAN_NB_DEVIS_TRANSMIS'];
			$STATS_SPAN_MANTANT_DEVIS_TRANSMIS = $TAB['STATS_SPAN_MANTANT_DEVIS_TRANSMIS'];

			//Nb relance reporter
			$STATS_NB_RDV = $TAB['STATS_NB_RDV'];
			$STATS_NB_RELANCE_REPORTEE = $TAB['STATS_NB_RELANCE_REPORTEE'];
		}

		$array = array(
			'STATS_CLIENT_NB_DEVIS' => $STATS_CLIENT_NB_DEVIS,
			'STATS_CLIENT_NB_COMMANDES' => $STATS_CLIENT_NB_COMMANDES,
			'STATS_CLIENT_CA' => $STATS_CLIENT_CA,
			'STATS_CLIENT_CAMYHD' => $STATS_CLIENT_CAMYHD,
			// ACCEPTE
			'STATS_SPAN_PERCENT_DEVIS_ACCEPTE' => number_format($STATS_SPAN_PERCENT_DEVIS_ACCEPTE, 1),
			'STATS_SPAN_NB_DEVIS_ACCEPTE' => $STATS_SPAN_NB_DEVIS_ACCEPTE,
			'STATS_SPAN_MANTANT_DEVIS_ACCEPTE' => number_format($STATS_SPAN_MANTANT_DEVIS_ACCEPTE, 2),
			// REFUSE
			'STATS_SPAN_PERCENT_DEVIS_REFUS' => number_format($STATS_SPAN_PERCENT_DEVIS_REFUS, 1),
			'STATS_SPAN_NB_DEVIS_REFUS' => $STATS_SPAN_NB_DEVIS_REFUS,
			'STATS_SPAN_MANTANT_DEVIS_REFUS' => number_format($STATS_SPAN_MANTANT_DEVIS_REFUS, 2),
			// TRANSMIS
			'STATS_SPAN_PERCENT_DEVIS_TRANSMIS' => number_format($STATS_SPAN_PERCENT_DEVIS_TRANSMIS, 1),
			'STATS_SPAN_NB_DEVIS_TRANSMIS' => $STATS_SPAN_NB_DEVIS_TRANSMIS,
			'STATS_SPAN_MANTANT_DEVIS_TRANSMIS' => number_format($STATS_SPAN_MANTANT_DEVIS_TRANSMIS, 2),
			'STATS_SPAN_TAUX_REMPLISSAGE' => $taux_remplissage,
			//RDV
			'STATS_NB_RDV' => $STATS_NB_RDV,
			'STATS_NB_RELANCE_REPORTEE' => $STATS_NB_RELANCE_REPORTEE,
		);
		return new JsonModel($array);
		exit();
	}
	public function sdtStatsJobsClientAction()
	{
		$tools = $this->StatistiquesTools();
		$admin_tools = $this->AdminTools();

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCustomer = $loggedUser->getIdcustomer();

		$tabjson = array();
		if ($idCustomer > 0) {

			$JS = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('s')->from('Admin\Entity\Jobstatus', 's');
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				foreach ($rs as $s) {
					// $s=new Jobstatus();
					$TAB = $tools->get_stats_jobs_customer($s->getId(), $idCustomer);

					$class_css = $admin_tools->getClassJobState($s->getCode());
					$TAB['CLASS_CSS'] = $class_css;
					$JS[$s->getCode()] = $TAB;
				}
			}

			$tabvalues = array();
			$tabvalues[] = 'Nombre';
			$tabvalues[] = '<span class="badge badge-' . $JS['PRE_IN_PROGRESS']['CLASS_CSS'] . '">' . $JS['PRE_IN_PROGRESS']['STATS_NB_JOBS'] . '</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['WORK_IN_PROGRESS']['CLASS_CSS'] . '">' . $JS['WORK_IN_PROGRESS']['STATS_NB_JOBS'] . '</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['IN_PRODUCTION']['CLASS_CSS'] . '">' . $JS['IN_PRODUCTION']['STATS_NB_JOBS'] . '</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['INVOICED']['CLASS_CSS'] . '">' . $JS['INVOICED']['STATS_NB_JOBS'] . '</span>';
			// $tabvalues[]='<span class="badge badge-'.$JS['DELIVERED_NOT_INVOICED']['CLASS_CSS'].'">'.$JS['DELIVERED_NOT_INVOICED']['STATS_NB_JOBS'].'</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['DISPATCH']['CLASS_CSS'] . '">' . $JS['DISPATCH']['STATS_NB_JOBS'] . '</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['CANCELLED']['CLASS_CSS'] . '">' . $JS['CANCELLED']['STATS_NB_JOBS'] . '</span>';
			$tabjson[] = $tabvalues;

			$tabvalues = array();
			$tabvalues[] = 'Montant';
			$tabvalues[] = '<span class="badge badge-' . $JS['PRE_IN_PROGRESS']['CLASS_CSS'] . '">' . $JS['PRE_IN_PROGRESS']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['WORK_IN_PROGRESS']['CLASS_CSS'] . '">' . $JS['WORK_IN_PROGRESS']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['IN_PRODUCTION']['CLASS_CSS'] . '">' . $JS['IN_PRODUCTION']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['INVOICED']['CLASS_CSS'] . '">' . $JS['INVOICED']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			// $tabvalues[]='<span class="badge badge-'.$JS['DELIVERED_NOT_INVOICED']['CLASS_CSS'].'">'.$JS['DELIVERED_NOT_INVOICED']['STATS_MANTANT_JOBS'].' &euro;</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['DISPATCH']['CLASS_CSS'] . '">' . $JS['DISPATCH']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			$tabvalues[] = '<span class="badge badge-' . $JS['CANCELLED']['CLASS_CSS'] . '">' . $JS['CANCELLED']['STATS_MANTANT_JOBS'] . ' &euro;</span>';
			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function sourceStatsCaClientAmchartAction()
	{
		$dataSet = array();
		$tools = $this->StatistiquesTools();
		$admin_tools = $this->AdminTools();

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCustomer = $loggedUser->getIdcustomer();

		$datas = array();
		if ($idCustomer > 0) {
			$headers = $tools->getHeaderDateForChartStatsClient();
			if (count($headers) > 0) {
				foreach ($headers as $h) {

					$dt = new \DateTime($h . '/01');

					$date_first = $dt->format('Y-m-d');
					$dt->modify('last day of this month');
					$date_last = $dt->format('Y-m-d');

					$total = $tools->getTotalMontantJobsParDate($date_first, $date_last, $idCustomer);

					$datas[] = array(
						"lineColor" => "#E26A6A",
						"date" => $date_first,
						"ca" => $total,
						"customDescription" => $total . ' euros'
					);
				}
			}
		}

		echo json_encode($datas);
		exit();
	}
	/**
	 * Datatable des stats pour admin
	 */
	public function sdtStatsFrsForAdminAction()
	{
		$tools = $this->StatistiquesTools();
		$admin_tools = $this->AdminTools();


		$request = $this->getRequest();
		$ID_SUPPLIER = $date_first = $date_last = null;
		if ($request->isPost()) {
			$data_posted = $request->getPost();

			// Cas export
			if (isset($data_posted['EXPORT']) && !empty($data_posted['EXPORT'])) {
			}

			if (isset($data_posted['START_DATE']) && !empty($data_posted['START_DATE'])) {
				$df = $data_posted['START_DATE'];
				$df_time = new \DateTime($df);
				$date_first = $df_time->format('Y-m-d H:i:s');
			}
			if (isset($data_posted['END_DATE']) && !empty($data_posted['END_DATE'])) {
				$dl = $data_posted['END_DATE'] . ' 23:59:59.999999';
				$dl_time = new \DateTime($dl);
				$date_last = $dl_time->format('Y-m-d H:i:s');
			}

			if (isset($data_posted['ID_SUPPLIER']) && !empty($data_posted['ID_SUPPLIER'])) {
				$ID_SUPPLIER = $data_posted['ID_SUPPLIER'];
			}
		}
		//error_log($date_first.'==>'.$date_last);
		$tabjson = array();

		$ARRAY_STATUS = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('s')->from('Admin\Entity\Jobstatus', 's');
		$rs = $qb->getQuery()->getResult();
		if (count($rs)) {
			foreach ($rs as $s) {
				$ARRAY_STATUS[$s->getId()] = $s->getCode();
			}
		}

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('j')->from('Admin\Entity\Job', 'j')->where('j.isactiveCmd = 1');

		if ($ID_SUPPLIER > 0) {
			$qb->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $ID_SUPPLIER);
		} else {
			$qb->where('j.idfksupplier IS NOT NULL');
		}

		if ($date_first != null && $date_last != null) {
			$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}

		$qb->groupBy('j.idfksupplier');
		$rs = $qb->getQuery()->getResult();

		$totalNbJobsAprendreCharge = $totalNbJobsEncours = $totalNbJobsEnProd = $totalNbJobsTermine = $totalNbJobsExpedie = $totalNbJobsAnnule = $globalTotalNbJobs = $globalNbJobsInvoiced = 0;
		$totalPriceCommissionAprendreCharge = $totalPriceCommissionEncours = $totalPriceCommissionEnProd = $totalPriceCommissionTermine = $totalPriceCommissionExpedie = $totalPriceCommissionAnnule = 0;
		$totalSurMargeAprendreCharge = $totalSurMargeEncours = $totalSurMargeEnProd = $totalSurMargeExpedie = $totalSurMargeTermine = $totalSurMargeAnnule = 0;

		$globalTotalPriceCommission = $globalTotalPriceCommissionInvoiced = 0;
		$globalTotalSurMarge = $globalSurMargeInvoiced = $globalPaoInvoiced = $globalTotalPao = 0;
		//error_log('TOTAL = '.count ( $rs ));
		if (count($rs) > 0) {
			foreach ($rs as $j) {

				//$j = new Job ();

				$idFrs = $j->getIdfksupplier()->getId();

				$nbTotalJobs = $nbJobsInvoiced = $totalPriceCommission = $totalPriceCommissionInvoiced = 0;
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as PRIX'))->from('Admin\Entity\Job', 'j')
					->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $j->getIdfksupplier()->getId())
					->andWhere('j.isactiveCmd = 1');
				if ($date_first != null && $date_last != null) {
					$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				}
				$rs = $qb->getQuery()->getResult();
				if (count($rs)) {
					$nbTotalJobs = $rs[0]['NB'];
					$totalPriceCommission = $rs[0]['PRIX'];
				}
				$globalTotalNbJobs += $nbTotalJobs;

				/*$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'SUM(j.pricecommission) as PRIX' )->from ( 'Admin\Entity\Job', 'j' )
				->where ( 'j.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $j->getIdfksupplier ()->getId () )
				->andWhere ( 'j.isactiveCmd = 1' );
				if ($date_first != null && $date_last != null){
					$qb->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
				}
				$rs = $qb->getQuery ()->getResult ();
				if (count ( $rs )) {
					$totalPriceCommission = $rs [0] ['PRIX'];
				}*/

				$globalTotalPriceCommission += $totalPriceCommission;


				$RESULT = $tools->getInfosStatsInvoicedFrs($idFrs, $date_first, $date_last);
				$nbJobsInvoiced = $RESULT['nbJobsInvoiced'];
				$totalPriceCommissionInvoiced = $RESULT['totalPriceCommissionInvoiced'];
				$surMargeInvoiced = $RESULT['surMargeInvoiced'];
				$paoInvoiced = $RESULT['paoInvoiced'];
				/*$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'COUNT(j.idjob) as NB' )->from ( 'Admin\Entity\Job', 'j' )
				->where ( 'j.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $j->getIdfksupplier ()->getId () )
				->andWhere ( 'j.isactiveCmd = 1' )
				->andWhere ( 'j.idfacture IS NOT NULL' );
				if ($date_first != null && $date_last != null){
					$qb->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
				}
				$rs2 = $qb->getQuery ()->getResult ();
				if (count ( $rs2 )) {
					$nbJobsInvoiced = $rs2 [0] ['NB'];
				}*/
				$globalNbJobsInvoiced += $nbJobsInvoiced;


				/*$qb = $this->getEntityManager ()->createQueryBuilder ();
				$qb->select ( 'SUM(j.pricecommission) as PRIX' )->from ( 'Admin\Entity\Job', 'j' )
				->where ( 'j.idfksupplier = :idfksupplier' )->setParameter ( 'idfksupplier', $idFrs )
				->andWhere ( 'j.isactiveCmd = 1' )
				->andWhere ( 'j.idfacture IS NOT NULL' );
				if ($date_first != null && $date_last != null){
					$qb->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
				}
				$rs2 = $qb->getQuery ()->getResult ();
				if (count ( $rs2 )) {
					$totalPriceCommissionInvoiced = $rs2 [0] ['PRIX'];
				}*/

				$globalTotalPriceCommissionInvoiced += $totalPriceCommissionInvoiced;


				//$surMargeInvoiced=$tools->getSurmargeInvoiced($idFrs,$date_first,$date_last);
				$globalSurMargeInvoiced += $surMargeInvoiced;

				$totalPao = $tools->getMontantPao($idFrs, $date_first, $date_last, 0);
				$globalTotalPao += $totalPao;

				//$paoInvoiced=$tools->getMontantPao($idFrs,$date_first,$date_last,1);
				$globalPaoInvoiced += $paoInvoiced;


				$JS = array();
				if (count($ARRAY_STATUS)) {
					foreach ($ARRAY_STATUS as $idJobStatus => $code) {
						$TAB = $tools->get_stats_jobs_by_frs($idJobStatus, $idFrs, $date_first, $date_last);
						$class_css = $admin_tools->getClassJobState($code);
						$TAB['CLASS_CSS'] = $class_css;
						$JS[$code] = $TAB;
					}
				}

				$tabvalues = array();
				$tabvalues[] = '';
				$tabvalues[] = $j->getIdfksupplier()->getName() . ' (' . $j->getIdfksupplier()->getCode() . ')';
				$totalNbJobsAprendreCharge += $JS['PRE_IN_PROGRESS']['STATS_NB_JOBS'];
				$totalPriceCommissionAprendreCharge += $JS['PRE_IN_PROGRESS']['STATS_COMMISSION_JOBS'];
				$surMargeAprendreCharge = $JS['PRE_IN_PROGRESS']['STATS_SURMARGE_JOBS'];
				$totalSurMargeAprendreCharge += $surMargeAprendreCharge;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['PRE_IN_PROGRESS'] ['CLASS_CSS'] . '">' . $JS ['PRE_IN_PROGRESS'] ['STATS_NB_JOBS'] .'</span>';
				$tabvalues[] = $JS['PRE_IN_PROGRESS']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['PRE_IN_PROGRESS'] ['CLASS_CSS'] . '">' .$JS ['PRE_IN_PROGRESS'] ['STATS_COMMISSION_JOBS'].' &euro;</span>';
				$tabvalues[] = $JS['PRE_IN_PROGRESS']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['PRE_IN_PROGRESS'] ['CLASS_CSS'] . '">' .number_format($surMargeAprendreCharge,2).' &euro;</span>';
				$tabvalues[] = number_format($surMargeAprendreCharge, 2) . ' &euro;';

				$totalNbJobsEncours += $JS['WORK_IN_PROGRESS']['STATS_NB_JOBS'];
				$totalPriceCommissionEncours += $JS['WORK_IN_PROGRESS']['STATS_COMMISSION_JOBS'];
				$surMargeEncours = $JS['WORK_IN_PROGRESS']['STATS_SURMARGE_JOBS'];
				$totalSurMargeEncours += $surMargeEncours;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['WORK_IN_PROGRESS'] ['CLASS_CSS'] . '">' . $JS ['WORK_IN_PROGRESS'] ['STATS_NB_JOBS'] . '</span>';
				$tabvalues[] = $JS['WORK_IN_PROGRESS']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['WORK_IN_PROGRESS'] ['CLASS_CSS'] . '">' . $JS ['WORK_IN_PROGRESS'] ['STATS_COMMISSION_JOBS'] . ' &euro;</span>';
				$tabvalues[] = $JS['WORK_IN_PROGRESS']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['WORK_IN_PROGRESS'] ['CLASS_CSS'] . '">' . $surMargeEncours . ' &euro;</span>';
				$tabvalues[] = $surMargeEncours . ' &euro;';

				$totalNbJobsEnProd += $JS['IN_PRODUCTION']['STATS_NB_JOBS'];
				$totalPriceCommissionEnProd += $JS['IN_PRODUCTION']['STATS_COMMISSION_JOBS'];
				$surMargeEnProd = $JS['IN_PRODUCTION']['STATS_SURMARGE_JOBS'];
				$totalSurMargeEnProd += $surMargeEnProd;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['IN_PRODUCTION'] ['CLASS_CSS'] . '">' . $JS ['IN_PRODUCTION'] ['STATS_NB_JOBS'] . '</span>';
				$tabvalues[] = $JS['IN_PRODUCTION']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['IN_PRODUCTION'] ['CLASS_CSS'] . '">' . $JS ['IN_PRODUCTION'] ['STATS_COMMISSION_JOBS'] . ' &euro;</span>';
				$tabvalues[] = $JS['IN_PRODUCTION']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['IN_PRODUCTION'] ['CLASS_CSS'] . '">' . $surMargeEnProd . ' &euro;</span>';
				$tabvalues[] = $surMargeEnProd . ' &euro;';

				$totalNbJobsExpedie += $JS['DISPATCH']['STATS_NB_JOBS'];
				$totalPriceCommissionExpedie += $JS['DISPATCH']['STATS_COMMISSION_JOBS'];
				$surMargeExpedie = $JS['DISPATCH']['STATS_SURMARGE_JOBS'];
				$totalSurMargeExpedie += $surMargeExpedie;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['DISPATCH'] ['CLASS_CSS'] . '">' . $JS ['DISPATCH'] ['STATS_NB_JOBS'] . '</span>';
				$tabvalues[] = $JS['DISPATCH']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['DISPATCH'] ['CLASS_CSS'] . '">' . $JS ['DISPATCH'] ['STATS_COMMISSION_JOBS'] . ' &euro;</span>';
				$tabvalues[] = $JS['DISPATCH']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['DISPATCH'] ['CLASS_CSS'] . '">' . $surMargeExpedie . ' &euro;</span>';
				$tabvalues[] = $surMargeExpedie . ' &euro;';

				$totalNbJobsTermine += $JS['INVOICED']['STATS_NB_JOBS'];
				$totalPriceCommissionTermine += $JS['INVOICED']['STATS_COMMISSION_JOBS'];
				$surMargeTermine = $JS['INVOICED']['STATS_SURMARGE_JOBS'];
				$totalSurMargeTermine += $surMargeTermine;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['INVOICED'] ['CLASS_CSS'] . '">' . $JS ['INVOICED'] ['STATS_NB_JOBS'] . '</span>';
				$tabvalues[] = $JS['INVOICED']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['INVOICED'] ['CLASS_CSS'] . '">' . $JS ['INVOICED'] ['STATS_COMMISSION_JOBS'] . ' &euro;</span>';
				$tabvalues[] = $JS['INVOICED']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['INVOICED'] ['CLASS_CSS'] . '">' . $surMargeTermine . ' &euro;</span>';
				$tabvalues[] = $surMargeTermine . ' &euro;';

				$totalNbJobsAnnule += $JS['CANCELLED']['STATS_NB_JOBS'];
				$totalPriceCommissionAnnule += $JS['CANCELLED']['STATS_COMMISSION_JOBS'];
				$surMargeAnnule = $JS['CANCELLED']['STATS_SURMARGE_JOBS'];
				$totalSurMargeAnnule += $surMargeAnnule;

				//$tabvalues [] = '<span class="badge badge-' . $JS ['CANCELLED'] ['CLASS_CSS'] . '">' . $JS ['CANCELLED'] ['STATS_NB_JOBS'] . '</span>';
				$tabvalues[] = $JS['CANCELLED']['STATS_NB_JOBS'];
				//$tabvalues [] = '<span class="badge badge-' . $JS ['CANCELLED'] ['CLASS_CSS'] . '">' . $JS ['CANCELLED'] ['STATS_COMMISSION_JOBS'] . ' &euro;</span>';
				$tabvalues[] = $JS['CANCELLED']['STATS_COMMISSION_JOBS'] . ' &euro;';
				//$tabvalues [] = '<span class="badge badge-' . $JS ['CANCELLED'] ['CLASS_CSS'] . '">' . $surMargeAnnule . ' &euro;</span>';
				$tabvalues[] = $surMargeAnnule . ' &euro;';

				$totalSurMarge = $surMargeAprendreCharge + $surMargeEncours + $surMargeEnProd + $surMargeExpedie + $surMargeTermine + $surMargeAnnule;
				$globalTotalSurMarge += $totalSurMarge;
				//$tabvalues [] ='<span class="label label-primary">' .$nbTotalJobs. '</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($totalPriceCommission,2). ' &euro;</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($totalSurMarge,2). ' &euro;</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($totalPao,2). ' &euro;</span>';
				$tabvalues[] = $nbTotalJobs;
				$tabvalues[] = number_format($totalPriceCommission, 2) . ' &euro;';
				$tabvalues[] = number_format($totalSurMarge, 2) . ' &euro;';
				$tabvalues[] = number_format($totalPao, 2) . ' &euro;';

				//$tabvalues [] ='<span class="label label-primary">' .$nbJobsInvoiced. '</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($totalPriceCommissionInvoiced,2). ' &euro;</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($surMargeInvoiced,2). ' &euro;</span>';
				//$tabvalues [] ='<span class="label label-primary">' .number_format($paoInvoiced,2). ' &euro;</span>';
				$tabvalues[] = $nbJobsInvoiced;
				$tabvalues[] = number_format($totalPriceCommissionInvoiced, 2) . ' &euro;';
				$tabvalues[] = number_format($surMargeInvoiced, 2) . ' &euro;';
				$tabvalues[] = number_format($paoInvoiced, 2) . ' &euro;';

				$tabjson[] = $tabvalues;
			}


			$tabvalues = array();
			$tabvalues[] = 'warning';
			$tabvalues[] = 'TOTAL';

			$tabvalues[] = '<span class="label label-info">' . $totalNbJobsAprendreCharge . '</span>';
			$tabvalues[] = '<span class="label label-info">' . $totalPriceCommissionAprendreCharge . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-info">' . $totalSurMargeAprendreCharge . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-primary">' . $totalNbJobsEncours . '</span>';
			$tabvalues[] = '<span class="label label-primary">' . $totalPriceCommissionEncours . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-primary">' . $totalSurMargeEncours . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-success">' . $totalNbJobsEnProd . '</span>';
			$tabvalues[] = '<span class="label label-success">' . $totalPriceCommissionEnProd . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-success">' . $totalSurMargeEnProd . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-warning">' . $totalNbJobsExpedie . '</span>';
			$tabvalues[] = '<span class="label label-warning">' . $totalPriceCommissionExpedie . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-warning">' . $totalSurMargeExpedie . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-danger">' . $totalNbJobsTermine . '</span>';
			$tabvalues[] = '<span class="label label-danger">' . $totalPriceCommissionTermine . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-danger">' . $totalSurMargeTermine . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-danger">' . $totalNbJobsAnnule . '</span>';
			$tabvalues[] = '<span class="label label-danger">' . $totalPriceCommissionAnnule . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-danger">' . $totalSurMargeAnnule . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-primary">' . $globalTotalNbJobs . '</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalTotalPriceCommission . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalTotalSurMarge . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalTotalPao . ' &euro;</span>';

			$tabvalues[] = '<span class="label label-primary">' . $globalNbJobsInvoiced . '</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalTotalPriceCommissionInvoiced . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalSurMargeInvoiced . ' &euro;</span>';
			$tabvalues[] = '<span class="label label-primary">' . $globalPaoInvoiced . ' &euro;</span>';

			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * STATS TYPE DE REFUS DEVIS
	 */
	public function sdtStatsRefusDevisAction()
	{
		$admin_tools = $this->AdminTools();
		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$date = new \DateTime();
		$format1 = $date->format('Y-m');
		$date_1 = new \DateTime($format1 . '-01');
		$date_first = $date_1->format('Y-m-d');
		$dLast = new \DateTime($date_first);
		$dLast->add(new \DateInterval('P1M'));
		$date_last = $dLast->format('Y-m-d');
		$idCurrency = 1;

		$request = $this->getRequest();
		if ($request->isPost()) {
			$filtre = $request->getPost();
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($filtre['DATE_RANGE_FROM']);
				$d2 = new \DateTime($filtre['DATE_RANGE_TO']);

				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');
			}

			if (isset($filtre['CODE_REFUS']) && !empty($filtre['CODE_REFUS'])) {
				$success = false;

				$code = $filtre['CODE_REFUS'];


				if (isset($filtre['DATE_EXPORT_FROM']) && isset($filtre['DATE_EXPORT_TO'])) {

					$de1 = new \DateTime($filtre['DATE_EXPORT_FROM']);
					$de2 = new \DateTime($filtre['DATE_EXPORT_TO']);

					$date_first = $de1->format('Y-m-d');
					$date_last = $de2->format('Y-m-d');
				}

				//$date_first='2019-08-01';
				//$date_last='2019-10-01';
				//error_log('export 1 => '.$date_first.' + export 2 => '.$date_last);
				$TAB_STATS = $tools->getStatsDevisByRefus($code, $date_first, $date_last,$idCurrency);

				$ids_devis = $TAB_STATS['IDSDEVIS'];

				//var_dump($TAB_STATS);

				if (count($ids_devis) > 0) {


					$headerXls = array(
						'ID',
						'N° DEVIS',
						'CLIENT',
						"TITRE",
						"QUANTITE",
						"FRS",
						"PRIX PROPOSE",
						"PRIX PAO",
						"PRIX ACHAT",
						"CA MYHD",
						"CAHRGE D'AFFAIRE",
						"ETAT",
						"CODE REFUS"
					);

					$bodyXls = array();
					$totalPrixPropose = $totalPrixAchat = $totalCaMyhd = 0;
					foreach ($ids_devis as $id) {
						$d = $this->getEntityManager()->find('Admin\Entity\HdQuote', $id);

						$num = $d->getQuotenumber() . '/' . $d->getVarnumber();
						
						$client = $admin_tools->getNameCustomer($d->getIdfkclient());
						//var_dump($d->getIdfksupplier()->getName());exit();
						$titre = $d->getQuotetitle();
						$frs = ($d->getIdfksupplier() != null) ? ($d->getIdfksupplier()->getName() . ' (' . $d->getIdfksupplier()->getCode() . ')') : '--';
						
						$prixPropose = ($d->getPrixpropose() != '') ? $d->getPrixpropose() : '0.00';
						$totalPrixPropose += $prixPropose;
						$prixPao = ($d->getPrixpao() != '') ? $d->getPrixpao() : '0.00';
						$prixFrs = ($d->getPrixfournisseur() != '') ? $d->getPrixfournisseur() : '0.00';
						$totalPrixAchat += $prixFrs;
						$prixValide = ($d->getPrixvalide() != '') ? $d->getPrixvalide() : '0.00';

						$commercial = $d->getCommercialname() . ' (' . $d->getCommercialcode() . ')';

						$qte = $d->getQuantity();
						if ($d->getQuantityselect() > 0) {
							$qte = $d->getQuantityselect();
						} elseif ($d->getQuantityselect() == 'AUTRE') {
							$qte = $d->getQuantity();
						}

						$caMyhd = 0;
						if ($d->getIdfksupplier() != null) {
							$idSupplier = $d->getIdfksupplier()->getId();
							if ($idSupplier > 0) {
								$conf = $tools->getConfigsCommissionSupplierForStats($idSupplier);
								if ($conf != null) {
									$data = array(
										'PV' => $prixPropose,
										'PA' => $prixFrs,
										'PAO' => $prixPao,
										'TxPVtot' => $conf['TxPVtot'],
										'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
										'TxPA' => $conf['TxPA'],
										'TxMgtot' => $conf['TxMgtot'],
										'TxMghorsPAO' => $conf['TxMghorsPAO'],
										'Fixe' => $conf['Fixe']
									);
									$caMyhd = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
								}
							}
						}
						$totalCaMyhd += $caMyhd;


						$qb = $this->getEntityManager()->createQueryBuilder();
						$qb->select(array('e.txtcoderefus'))->from('Admin\Entity\HdEvents', 'e')
							->where('e.typeevent = :typeevent')->setParameter('typeevent', 'REFUS_DEVIS')
							->andWhere('e.dateevent BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
							->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $d->getId());
						$rs = $qb->getQuery()->getResult();
						if (count($rs) > 0) {
							foreach ($rs as $t) {
								$code = $t['txtcoderefus'];
							}
						}


						$arrayBodyXls = array();
						$labelTypeRefus = $tools->formatTypesRefusDevis($code);
						$arrayBodyXls = array(
							$d->getId(),
							$num,
							$client,
							$titre,
							$qte,
							$frs,
							$prixPropose,
							$prixPao,
							$prixFrs,
							$caMyhd,
							$commercial,
							$d->getQuotestatus(),
							$labelTypeRefus
						);

						$bodyXls[] = $arrayBodyXls;
					}


					if (count($bodyXls) > 0) {
						$admin_tools->getExportXls($headerXls, $bodyXls);
					}
				}


				$response = array(
					'success' => $success
				);
				return new JsonModel($response);
				exit();
			}
		}

		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);


		$TOTAL_NB_DEVIS = $tools->getTotalQuotesRefus($date_first, $date_last, $idCurrency);
		//error_log($date_first.' --> '.$date_last);

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			't'
		))->from('Admin\Entity\HdTypeRefusQuote', 't')->orderBy('t.ordershow', 'ASC');
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {

			$CUMULE_NB_DEVIS = $CUMULE_M_DEVIS = $CUMULE_CAMYHD_DEVIS = 0;

			foreach ($results as $t) {
				//$t=new HdTypeRefusQuote();
				$TAB_STATS = $tools->getStatsDevisByRefus($t->getCode(), $date_first, $date_last, $idCurrency);
				$tabvalues = array();
				// Class
				$tabvalues[] = '';
				// Type
				$codeFormat = "'" . $t->getCode() . "'";
				$btn_xls = ' <button type="button" onclick="EXPORT_REFUS(' . $codeFormat . ')" class="btn btn-warning btn-xs"><i class="fa fa-file-excel-o"</i></button>';

				$tabvalues[] = $t->getLabel() . $btn_xls;
				// Nb
				$nbDevis = $TAB_STATS['NB'];
				$CUMULE_NB_DEVIS += $nbDevis;

				$percent = ($TOTAL_NB_DEVIS > 0) ? ($nbDevis * 100) / $TOTAL_NB_DEVIS : 0;

				$tabvalues[] = '<span class="label label-danger">' . $nbDevis . '</span> - <span class="label label-warning">' . number_format($percent, 2) . '%</span>';
				// M
				$mDevis = $TAB_STATS['M'];
				$CUMULE_M_DEVIS += $mDevis;
				$tabvalues[] = '<span class="label label-danger">' . number_format($mDevis, 2) . ' ' . $currencySymbol . '</span>';
				// CA
				$caMyhdDevis = $TAB_STATS['CA_MYHD'];
				$CUMULE_CAMYHD_DEVIS += $caMyhdDevis;
				$tabvalues[] = '<span class="label label-danger">' . number_format($caMyhdDevis, 2) . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
			$tabvalues = array();
			// Class
			$tabvalues[] = 'danger';
			// Deviseur
			$codeAll = "'ALL'";
			$btn_xls_global = ' <button type="button" onclick="EXPORT_REFUS(' . $codeAll . ')" class="btn btn-warning btn-xs"><i class="fa fa-file-excel-o"</i></button>';
			$tabvalues[] = 'TOTAL ' . $btn_xls_global;
			// Nb
			$tabvalues[] = '<span class="label label-danger">' . $CUMULE_NB_DEVIS . '</span>';
			// M
			$tabvalues[] = '<span class="label label-danger">' . number_format($CUMULE_M_DEVIS, 2) . ' ' . $currencySymbol . '</span>';
			// CA
			$tabvalues[] = '<span class="label label-danger">' . number_format($CUMULE_CAMYHD_DEVIS, 2) . ' ' . $currencySymbol . '</span>';

			$tabjson[] = $tabvalues;
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * STATS ANNULATION DEMANDES
	 */
	public function sdtStatsFrsRfqAnnulationAction()
	{
		$admin_tools = $this->AdminTools();
		$tools = $this->StatistiquesTools();
		$tabjson = array();


		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();

		$idSupplier = $loggedUser->getIdfksupplier();

		if ($idSupplier > 0) {
			$request = $this->getRequest();
			$START_DATE = null;
			$END_DATE = null;
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['START_DATE']) && !empty($data_posted['START_DATE'])) {
					$START_DATE = $data_posted['START_DATE'];
				}
				if (isset($data_posted['END_DATE']) && !empty($data_posted['END_DATE'])) {
					$END_DATE = $data_posted['END_DATE'];
				}
			}



			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				't'
			))->from('Admin\Entity\HdTypeRefusQuote', 't')->orderBy('t.ordershow', 'ASC');
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$CUMULE_NB = 0;
				foreach ($results as $t) {

					$TAB = $tools->get_stats_rfqs_annulation_frs($START_DATE, $END_DATE, $idSupplier, $t->getCode());

					$tabvalues = array();
					// Class
					$tabvalues[] = '';
					// Type
					$tabvalues[] = $t->getLabel();
					// Nb
					$nbDevis = $TAB['STATS_NB'];
					$CUMULE_NB += $nbDevis;
					$tabvalues[] = '<span class="badge badge-danger">' . $nbDevis . '</span>';

					$tabjson[] = $tabvalues;
				}

				$tabvalues = array();
				// Class
				$tabvalues[] = 'danger';
				// Type
				$tabvalues[] = 'TOTAL';
				// Nb
				$tabvalues[] = '<span class="label label-danger">' . $CUMULE_NB . '</span>';


				$tabjson[] = $tabvalues;
			}
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	public function sdtStatsRepresentativesAction()
	{
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$isCmdWtp = 0;
		$request = $this->getRequest();

		$date_first = $date_last = null;

		$format3 = (new \DateTime())->format('Y');
		$date_first = $format3 . '-01-01';
		$date_last = (new \DateTime())->format('Y-m-d');


		$idCurrency = 1;

		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
			if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
				$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		//error_log($date_first.' ------------------->'.$date_last);
		$GLOBAL_NB_CLIENT_TOTAL = $GLOBAL_NB_CLIENT_CMDS = $GLOBAL_NB_CMDS = $GLOBAL_CA_MYHD = $GLOBAL_NB_DEVIS = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTeam', 't')
			->where('t.isactive = 1');
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $t) {
				$tab = $tools->get_stats_team_commercial($t->getId(), $date_first, $date_last, $idCurrency);
				$tabvalues = array();
				$tabvalues[] = '<span class="row-details row-details-close" dataid="' . $t->getId() . '" id="' . $t->getId() . '"></span>';
				$tabvalues[] = $t->getId();
				$tabvalues[] = $t->getTeamname();
				$GLOBAL_NB_CLIENT_TOTAL += $tab['NB_CLIENT_TOTAL'];
				$tabvalues[] = '<span class="badge badge-primary">' . $tab['NB_CLIENT_TOTAL'] . '</span>';
				$GLOBAL_NB_CLIENT_CMDS += $tab['NB_CLIENT_CMDS'];
				$tabvalues[] = '<span class="badge badge-success">' . $tab['NB_CLIENT_CMDS'] . '</span>';
				$GLOBAL_NB_CMDS += $tab['NB_CMDS'];
				$tabvalues[] = '<span class="badge badge-success">' . $tab['NB_CMDS'] . '</span>';
				$GLOBAL_CA_MYHD += $tab['CA_MYHD'];
				$tabvalues[] = '<span class="badge badge-success">' . $tab['CA_MYHD'] . ' ' . $currencySymbol . '</span>';
				$GLOBAL_NB_DEVIS = $tab['NB_DEVIS'];
				$tabvalues[] = '<span class="badge badge-primary">' . $tab['NB_DEVIS'] . '</span>';
				$tabjson[] = $tabvalues;
			}

			$tabvalues = array();
			$tabvalues[] = '';
			$tabvalues[] = '';
			$tabvalues[] = 'TOTAL';
			$tabvalues[] = '<span class="badge badge-primary">' . $GLOBAL_NB_CLIENT_TOTAL . '</span>';
			$tabvalues[] = '<span class="badge badge-success">' . $GLOBAL_NB_CLIENT_CMDS . '</span>';
			$tabvalues[] = '<span class="badge badge-success">' . $GLOBAL_NB_CMDS . '</span>';
			$tabvalues[] = '<span class="badge badge-success">' . $GLOBAL_CA_MYHD . ' ' . $currencySymbol . '</span>';
			$tabvalues[] = '<span class="badge badge-primary">' . $GLOBAL_NB_DEVIS . '</span>';
			$tabjson[] = $tabvalues;
		}
		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * 
	 */
	public function sdtIndividualStatsObjectifsPrimesComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');

		$authenticationService = new AuthenticationService();
		$authenticationService = $this->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		$loggedUser = $authenticationService->getIdentity();
		$idCurrency = 1;
		$codeCommercial = 0;
		if ($loggedUser->getRankuser() == 5) {
			$codeCommercial = $loggedUser->getRepresentativecode();
		}

		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$request = $this->getRequest();
		//if ($type == 2) {


		$date = new \DateTime();
		$f1 = $date;
		$f1->modify('first day of this month');
		$date_first = $f1->format('Y-m-d');
		$dLast = new \DateTime($date_first);
		$dLast->modify('last day of this month');
		$date_last = $dLast->format('Y-m-d');
		//Get year & mois

		$year = $date->format('Y');
		$mois = $date->format('m');
		//}

		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
			if (isset($data_posted['DATE_FILTRE_MONTH'])) {
				$f1 = '01-' . $data_posted['DATE_FILTRE_MONTH'];
				$date = new \DateTime($f1);
				$date_first = $date->format('Y-m-d');
				$dLast = new \DateTime($date_first);
				$dLast->modify('last day of this month');
				$date_last = $dLast->format('Y-m-d');
				//Get year & mois
				$year = $dLast->format('Y');
				$mois = $dLast->format('m');
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);
		//error_log($date_first.' =========== > to :'.$date_last);//	
		// EQUIPE COMMERCIAL
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\Representative', 'r')
			->where('r.representativeactive = 1')->andWhere('r.repcomm = 0');
		if ($codeCommercial > 0) {
			$qb->andWhere('r.representativecode = :representativecode')->setParameter('representativecode', $codeCommercial);
		} else {
			$qb->andWhere('r.representativecode != :representativecode')->setParameter('representativecode', 73); //# Yves
		}
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {

			$obj_ca_myhd = $tools->get_objectifs_primes_commercial($tools->getIdIndicatorByCode('HD_CA_CMD'), $mois, $year, 'OBJ');
			$obj_ca_facturation = $tools->get_objectifs_primes_commercial($tools->getIdIndicatorByCode('HD_CA_FACT'), $mois, $year, 'OBJ');
			$obj_nb_appels = $tools->get_objectifs_primes_commercial($tools->getIdIndicatorByCode('HD_NB_CALL'), $mois, $year, 'OBJ');
			$obj_nb_rdv = $tools->get_objectifs_primes_commercial($tools->getIdIndicatorByCode('HD_NB_RDV'), $mois, $year, 'OBJ');
			$obj_nb_devis = $tools->get_objectifs_primes_commercial($tools->getIdIndicatorByCode('HD_NB_DEVIS'), $mois, $year, 'OBJ');


			$TAB_STATS_GLOBAL = $tools->get_recap_commandes_stats($date_first, $date_last, $idCurrency);
			$CA_MYHD_GLOBAL = $TAB_STATS_GLOBAL['CA_MYHD'];

			$TOTAL_CA_MYHD_FACTURATION = 0;

			foreach ($results as $r) {
				$tabvalues = array();

				$fa = 'fa-smile-o';

				///$TAB_STATS_DEVIS = $tools->get_stats_devis ( $r->getRepresentativecode (), $date_first, $date_last, 2 );
				$nb_calls_prov = 0;
				if ($r->getRepresentativecode() == 94) {
					$TAB_STATS_PROVISOIR = $tools->get_commandes_stats_by_code_representative(83, $date_first, $date_last, 2, 0, $idCurrency);

					$nb_calls_prov = $TAB_STATS_PROVISOIR['NB_CALL'];
				}
				$TAB_STATS = $tools->get_commandes_stats_by_code_representative($r->getRepresentativecode(), $date_first, $date_last, 2, 0, $idCurrency);
				$codeCom = $r->getRepresentativecode();
				// Class
				$tabvalues[] = '';
				// $r=new Representative();
				// <th>COMERCIAL</th>				
				$tabvalues[] = '<p>' . $r->getRepresentativename() . ' (' . $r->getRepresentativecode() . ')' . '</p>';

				//<th class="info">CA PRISE DE COMMANDE (&euro;)</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$primeCaMyhd = $tools->get_prime_commercial($CA_MYHD_GLOBAL, $tools->getIdIndicatorByCode('HD_CA_CMD'), $mois, $year, 'PRM', $r->getRepresentativecode());

				$spanPrimeCaMyhd = ''; //Pas de prime pour RAN
				if ($primeCaMyhd > 0 && $codeCom != 83) {
					$spanPrimeCaMyhd = ' <span class="badge badge-success pull-right"><i class="fa ' . $fa . '"></i> ' . $primeCaMyhd . ' dhs</span>';
				}

				$spanRealisationCom = '<span class="badge badge-primary"><i class="fa fa-user"></i> ' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span>';

				$tabvalues[] = $spanRealisationCom . ' <span class="badge badge-primary"><i class="fa fa-users"></i> ' . number_format($CA_MYHD_GLOBAL, 2) . ' ' . $currencySymbol . ' / ' . number_format($obj_ca_myhd, 2) . ' ' . $currencySymbol . '</span>' . $spanPrimeCaMyhd;
				//<th class="info">CA FACTURATION (&euro;)</th>
				$CA_MYHD_FACTURATION = $TAB_STATS['CA_MYHD_FACTURATION'];
				$TOTAL_CA_MYHD_FACTURATION += $CA_MYHD_FACTURATION;
				$primeCaFact = $tools->get_prime_commercial($CA_MYHD_FACTURATION, $tools->getIdIndicatorByCode('HD_CA_FACT'), $mois, $year, 'PRM', $r->getRepresentativecode());

				$spanPrimeCaFact = '';
				if ($primeCaFact > 0 && $codeCom != 83) {
					$spanPrimeCaFact = ' <span class="badge badge-success pull-right"><i class="fa ' . $fa . '"></i> ' . $primeCaFact . ' dhs</span>';
				}


				$CA_LNF_FACTURATION = $TAB_STATS['CA_LNF_FACTURATION'];
				$spanLNF = ' <span class="badge badge-warning">LNF : ' . number_format($CA_LNF_FACTURATION, 2) . ' ' . $currencySymbol . '</span>';


				$tabvalues[] = '<span class="badge badge-primary">' . number_format($CA_MYHD_FACTURATION, 2) . ' ' . $currencySymbol . ' / ' . number_format($obj_ca_facturation, 2) . ' ' . $currencySymbol . '</span>' . $spanPrimeCaFact . $spanLNF;
				//<th class="info">NB DE CONTACT CLIENT ( > 20 secondes)</th>
				$nb_calls = $TAB_STATS['NB_CALL'] + $nb_calls_prov;
				$primeNbCalls = $tools->get_prime_commercial($nb_calls, $tools->getIdIndicatorByCode('HD_NB_CALL'), $mois, $year, 'PRM', $r->getRepresentativecode());

				$spanPrimeNbCalls = '';
				if ($primeNbCalls > 0 && $codeCom != 83) {
					$spanPrimeNbCalls = ' <span class="badge badge-success pull-right"><i class="fa ' . $fa . '"></i> ' . $primeNbCalls . ' dhs</span>';
				}
				$tabvalues[] = '<span class="badge badge-primary">' . $nb_calls . '/' . $obj_nb_appels . '</span>' . $spanPrimeNbCalls;
				//<th class="info">NB DE RDV POUR LES EXPERTS</th>
				$nb_rdv = $TAB_STATS['NB_RDV'];
				$primeNbRdv = $tools->get_prime_commercial($nb_rdv, $tools->getIdIndicatorByCode('HD_NB_RDV'), $mois, $year, 'PRM', $r->getRepresentativecode());
				$spanNbRdv = '';
				if ($primeNbRdv > 0 && $codeCom != 83) {
					$spanNbRdv = ' <span class="badge badge-success pull-right"><i class="fa ' . $fa . '"></i> ' . $primeNbRdv . ' dhs</span>';
				}
				$tabvalues[] = '<span class="badge badge-primary">' . $nb_rdv . '/' . $obj_nb_rdv . '</span>' . $spanNbRdv;
				//<th class="success">NB DE DEVIS</th>
				$nb_devis = $TAB_STATS['NB_DEVIS'];
				$primeDevis = $tools->get_prime_commercial($nb_devis, $tools->getIdIndicatorByCode('HD_NB_DEVIS'), $mois, $year, 'PRM', $r->getRepresentativecode());
				$spanNbDevis = '';
				if ($primeDevis > 0 && $codeCom != 83) {
					$spanNbDevis = ' <span class="badge badge-success pull-right"><i class="fa ' . $fa . '"></i> ' . $primeDevis . ' dhs</span>';
				}
				$tabvalues[] = '<span class="badge badge-primary">' . $nb_devis . '/' . $obj_nb_devis . '</span>' . $spanNbDevis;

				$tabjson[] = $tabvalues;
			}
		}

		//error_log('TOTAL CA FACTURATION = '.$TOTAL_CA_MYHD_FACTURATION);

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}

	/**
	 * Statistiques commerciales par équipe
	 * commandes
	 */
	public function sdtStatsTeamCommandesComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$admin_tools = $this->AdminTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$isCmdWtp = 0;
		$idCurrency = 1;

		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			// Code rep
			if (isset($data_posted['CODE_REP']) && !empty($data_posted['CODE_REP'])) {
				if ($data_posted['CODE_REP'] > 0) {
					$codeRepresentative = $data_posted['CODE_REP'];
				}
			}
			//Is web to print cmd
			if (isset($data_posted['IS_WTP']) && !empty($data_posted['IS_WTP'])) {
				if ($data_posted['IS_WTP'] > 0) {
					$isCmdWtp = $data_posted['IS_WTP'];
				}
			}
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		//error_log('ISWEBTOPRINT ===>'.$isCmdWtp);
		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$date = new \DateTime($data_posted['DATE_FILTRE']);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1D' ) );
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1M' ) );
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1Y' ) );
					$dLast->modify('last day of december this year');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		}
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);
		$CUMULE_NB_CMD = $CUMULE_M_CMD = $CUMULE_CA_MYHD = $CUMULE_WTP_NB_CMD = $CUMULE_WTP_M_CMD = $CUMULE_WTP_CA_MYHD = 0;
		//error_log('Tableau stats : '.$date_first.' ================> '.$date_last);
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTeam', 't')
			->where('t.isactive = 1');
		$results = $qb->getQuery()->getResult();
		$generaleTabCodeRep = array();
		if (count($results) > 0) {
			foreach ($results as $t) {
				$tabCodes = $tools->getCodeRepsByTeam($t->getId());
				if (count($tabCodes) > 0) {
					foreach ($tabCodes as $code) {
						$generaleTabCodeRep[] = $code;
					}
				}

				$TAB_STATS = $tools->get_commandes_stats_by_team($t->getId(), $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS = $tools->get_stats_wtp_commandes_by_team($t->getId(), $date_first, $date_last, $idCurrency);

				//$r=new HdTeam();
				$tabvalues = array();
				//<th style="display: none;"></th>
				$tabvalues[] = '<span class="row-details row-details-close" dataid="' . $t->getId() . '" id="' . $t->getId() . '"></span>';
				//ID
				$tabvalues[] = $t->getId();
				//CLASS
				$tabvalues[] = '';
				//<th class="warning">EQUIPE</th>
				$tabvalues[] = $t->getTeamname();
				//<th class="warning">NB CMD</th>
				$nbcmd = $TAB_STATS['NB_CMD'];
				$CUMULE_NB_CMD += $nbcmd;
				$nbcmdWtp = $TAB_WTP_STATS['NB_CMD'];
				$CUMULE_WTP_NB_CMD += $nbcmdWtp;
				$tabvalues[] = '<span class="badge badge-primary">MYHD :' . $nbcmd . '</span> <span class="badge badge-primary">WTP : ' . $nbcmdWtp . '</span>';
				//<th class="warning">CA CMD</th>
				$mCmd = $TAB_STATS['M_CMD'];
				$CUMULE_M_CMD += $mCmd;

				$mCmdWtp = $TAB_WTP_STATS['M_CMD'];
				$CUMULE_WTP_M_CMD += $mCmdWtp;
				$tabvalues[] = '<span class="badge badge-primary">MYHD :' . $mCmd . ' ' . $currencySymbol . '</span> <span class="badge badge-primary">WTP : ' . $mCmdWtp . ' ' . $currencySymbol . '</span>';
				//<th class="warning">CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$caMyhdWtp = $TAB_WTP_STATS['CA_MYHD'];
				$CUMULE_WTP_CA_MYHD += $caMyhdWtp;

				$tabvalues[] = '<span class="badge badge-success">MYHD :' . $caMyhd . ' ' . $currencySymbol . '</span> <span class="badge badge-success">WTP : ' . $caMyhdWtp . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
		}

		//AUTRE
		//error_log(print_r($generaleTabCodeRep,true));
		$nbcmdAutre = $nbcmdWtpAutre = $monatantCmdAutre = $monatantCmdWtpAutre = $caMyhdAutre = $caMyhdWtpAutre = $TAUX_NB_CMD_AUTRE = $TAUX_M_CMD_AUTRE = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('r.representativecode'))->from('Admin\Entity\Representative', 'r')
			->where('r.representativecode NOT IN (:codes)')->setParameter('codes', $generaleTabCodeRep);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $rp) {
				$TAB_STATS_P = $TAB_WTP_STATS_P = array();
				$TAB_STATS_P = $tools->get_commandes_stats_by_code_representative($rp['representativecode'], $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS_P = $tools->get_stats_wtp_commandes($date_first, $date_last, $rp['representativecode']);

				$nbcmdAutre += $TAB_STATS_P['NB_CMD'];
				$nbcmdWtpAutre += $TAB_WTP_STATS_P['NB_CMD'];


				$monatantCmdAutre += $TAB_STATS_P['M_CMD'];
				$monatantCmdWtpAutre += $TAB_WTP_STATS_P['M_CMD'];

				$caMyhdAutre += $TAB_STATS_P['CA_MYHD'];
				$caMyhdWtpAutre += $TAB_WTP_STATS_P['CA_MYHD'];
			}
		}
		$CUMULE_WTP_NB_CMD += $nbcmdWtpAutre;
		$CUMULE_WTP_M_CMD += $monatantCmdWtpAutre;
		$CUMULE_WTP_CA_MYHD += $caMyhdWtpAutre;

		$tabvalues = array();
		$tabvalues[] = '';
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = '';
		//
		$tabvalues[] = 'AUTRE';
		// <th>NB COMMANDE</th>
		$CUMULE_NB_CMD += $nbcmdAutre;
		$tabvalues[] = '<span class="badge badge-primary">MYHD: ' . $nbcmdAutre . '</span> <span class="badge badge-primary">WTP : ' . $nbcmdWtpAutre . '</span>';

		//CA CMD
		$CUMULE_M_CMD += $monatantCmdAutre;
		$tabvalues[] = '<span class="badge badge-primary">MYHD: ' . number_format($monatantCmdAutre, 2) . ' ' . $currencySymbol . '</span> <span class="badge badge-primary">WTP : ' . number_format($monatantCmdWtpAutre, 2) . ' ' . $currencySymbol . '</span>';

		// <th>CA MYHD</th>
		$CUMULE_CA_MYHD += $caMyhdAutre;
		$tabvalues[] = '<span class="badge badge-success">MYHD: ' . number_format($caMyhdAutre, 2) . ' ' . $currencySymbol . '</span> <span class="badge badge-success">WTP : ' . number_format($caMyhdWtpAutre, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		//Total WTP
		$tabvalues = array();
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>CUMULE WTP</strong>';
		//<th class="warning">NB CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . $CUMULE_WTP_NB_CMD . '</span>';
		//<th class="warning">CA CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_WTP_M_CMD, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">CA MYHD</th>
		$tabvalues[] = '<span class="label label-success">' . number_format($CUMULE_WTP_CA_MYHD, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		//Total Myhd
		$tabvalues = array();
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>CUMULE MYHD</strong>';
		//<th class="warning">NB CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_CMD . '</span>';
		//<th class="warning">CA CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_CMD, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">CA MYHD</th>
		$tabvalues[] = '<span class="label label-success">' . number_format($CUMULE_CA_MYHD, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		//Total Global
		$tabvalues = array();
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>CUMULE GLOBAL</strong>';
		//<th class="warning">NB CMD</th>
		$CUMULE_NB_CMD_GLOBAL = $CUMULE_NB_CMD + $CUMULE_WTP_NB_CMD;
		$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_CMD_GLOBAL . '</span>';
		//<th class="warning">CA CMD</th>
		$CUMULE_M_CMD_GLOBAL = $CUMULE_M_CMD + $CUMULE_WTP_M_CMD;
		$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_CMD_GLOBAL, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">CA MYHD</th>
		$CUMULE_CA_MYHD_GLOBAL = $CUMULE_CA_MYHD + $CUMULE_WTP_CA_MYHD;
		$tabvalues[] = '<span class="label label-success">' . number_format($CUMULE_CA_MYHD_GLOBAL, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;


		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function statslistrepsbyteamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$admin_tools = $this->AdminTools();
		$t = null;
		$admin_tools = $this->AdminTools();
		if ($id > 0) {
			$t = $this->getEntityManager()->find('Admin\Entity\HdTeam', $id);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			't' => $t,
			'type' => $type,
		))->setTerminal(true);
		return $viewModel;
	}
	//
	public function statsfacturationrepsbyteamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$admin_tools = $this->AdminTools();
		$t = null;
		$admin_tools = $this->AdminTools();
		if ($id > 0) {
			$t = $this->getEntityManager()->find('Admin\Entity\HdTeam', $id);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			't' => $t,
			'type' => $type,
		))->setTerminal(true);
		return $viewModel;
	}
	//sdt_stats_ls_reps_by_team
	public function sdtStatsComByTeamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$tools = $this->StatistiquesTools();
		$request = $this->getRequest();
		$idCurrency = 1;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
			//$request = $this->getRequest ();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$date = new \DateTime($data_posted['DATE_FILTRE']);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			//$request = $this->getRequest ();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);;
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			//$request = $this->getRequest ();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->modify('last day of december this year');
					$date_last = $dLast->format('Y-m-d');
				}
			}
		}


		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRepresentativeTeam', 'r')
			->where('r.idteam = :idteam')->setParameter('idteam', $id);
		$request = $this->getRequest();
		if ($request->isPost()) {
		}

		$results = $qb->getQuery()->getResult();
		$tabjson = array();
		if (count($results) > 0) {
			foreach ($results as $rt) {
				$r = $this->getEntityManager()->find('Admin\Entity\Representative', $rt->getIdrepresentative());

				$TAB_STATS = $tools->get_commandes_stats_by_code_representative($r->getRepresentativecode(), $date_first, $date_last, $type, 0, $idCurrency);
				$TAB_WTP_STATS = $tools->get_stats_wtp_commandes($date_first, $date_last, $r->getRepresentativecode(), $idCurrency);

				// $r=new Representative();
				$tabvalues = array();
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode() . '</span>';
				$tabvalues[] = $spanCode . ' ' . $r->getRepresentativename();
				//NB CMD
				$nbcmd = $TAB_STATS['NB_CMD'];
				$nbcmdWtp = $TAB_WTP_STATS['NB_CMD'];
				$tabvalues[] = '<span class="badge badge-warning">MYHD :' . $nbcmd . '</span> <span class="badge badge-warning">WTP : ' . $nbcmdWtp . '</span>';
				//CA CMD
				$monatantCmd = $TAB_STATS['M_CMD'];
				$monatantCmdWtp = $TAB_WTP_STATS['M_CMD'];
				$tabvalues[] = '<span class="badge badge-info">MYHD : ' . number_format($monatantCmd, 2) . ' ' . $currencySymbol . '</span> <span class="badge badge-info">WTP : ' . number_format($monatantCmdWtp, 2) . ' ' . $currencySymbol . '</span>';
				//CA MYHD
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$caMyhdWtp = $TAB_WTP_STATS['CA_MYHD'];
				$tabvalues[] = '<span class="badge badge-success">MYHD : ' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span> <span class="badge badge-success">WTP : ' . number_format($caMyhdWtp, 2) . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	/**
	 * Devis
	 */
	public function sdtStatsTeamDevisComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/**
		 * $type==1 stats par jour
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();

		$idCurrency = 1;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
					$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
					$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
					$date_first = $d1->format('Y-m-d');
					$date_last = $d2->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			// $format1 = $date->format ( 'Y-m' );
			$format1 = '2018-11';
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');

			$date2 = new \DateTime();
			$format12 = $date2->format('Y-m');
			$date1 = new \DateTime($format12 . '-01');
			$date_first1 = $date1->format('Y-m-d');
			$dLast = new \DateTime($date_first1);
			// $dLast = new \DateTime ( $date_first );
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
					$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
					$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
					$date_first = $d1->format('Y-m-d');
					$date_last = $d2->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
					$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
					$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
					$date_first = $d1->format('Y-m-d');
					$date_last = $d2->format('Y-m-d');
				}
			}
		}

		//error_log($date_first.' =====>'.$date_last);

		$CUMULE_NB_DEVIS = $CUMULE_M_DEVIS = $CUMULE_CA_MYHD = 0;

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTeam', 't')
			->where('t.isactive = 1');
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $t) {

				if ($type == 2) {
					$TAB_STATS = $tools->get_devis_stats_by_team_encours($t->getId(), $date_first, $date_last, $type, $idCurrency);
				} else {
					$TAB_STATS = $tools->get_devis_stats_by_team($t->getId(), $date_first, $date_last, $type, $idCurrency);
				}
				//$r=new HdTeam();
				$tabvalues = array();
				//<th style="display: none;"></th>
				$tabvalues[] = '<span class="row-details row-details-close" dataid="' . $t->getId() . '" id="' . $t->getId() . '"></span>';
				//ID
				$tabvalues[] = $t->getId();
				//CLASS
				$tabvalues[] = '';
				//<th class="warning">EQUIPE</th>
				$tabvalues[] = $t->getTeamname();
				//<th class="warning">NB CMD</th>
				$nbDevis = $TAB_STATS['NB_DEVIS'];
				$CUMULE_NB_DEVIS += $nbDevis;

				$tabvalues[] = '<span class="badge badge-primary">' . $nbDevis . '</span>';
				//<th class="warning">CA CMD</th>
				$mDevis = $TAB_STATS['M_DEVIS'];
				$CUMULE_M_DEVIS += $mDevis;

				$tabvalues[] = '<span class="badge badge-primary">' . $mDevis . ' ' . $currencySymbol . '</span>';
				//<th class="warning">CA MYHD</th>
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$CUMULE_CA_MYHD += $caMyhd;

				$tabvalues[] = '<span class="badge badge-success">' . $caMyhd . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
		}

		//Total Myhd
		$tabvalues = array();
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>CUMULE GLOBAL</strong>';
		//<th class="warning">NB CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . $CUMULE_NB_DEVIS . '</span>';
		//<th class="warning">CA CMD</th>
		$tabvalues[] = '<span class="label label-primary">' . number_format($CUMULE_M_DEVIS, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">CA MYHD</th>
		$tabvalues[] = '<span class="label label-success">' . number_format($CUMULE_CA_MYHD, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function statsdevislistrepsbyteamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$admin_tools = $this->AdminTools();
		$t = null;
		$admin_tools = $this->AdminTools();
		if ($id > 0) {
			$t = $this->getEntityManager()->find('Admin\Entity\HdTeam', $id);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			't' => $t,
			'type' => $type,
		))->setTerminal(true);
		return $viewModel;
	}
	public function sdtStatsDevisByTeamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$tools = $this->StatistiquesTools();
		$request = $this->getRequest();
		$idCurrency = 1;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		if ($type == 1) {
			$date = new \DateTime();
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1D'));
			$date_last = $dLast->format('Y-m-d');

			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
					$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
					$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
					$date_first = $d1->format('Y-m-d');
					$date_last = $d2->format('Y-m-d');
				}
			}
		} elseif ($type == 2) {
			$date = new \DateTime();
			// $format1 = $date->format ( 'Y-m' );
			$format1 = '2018-11';
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');

			$date2 = new \DateTime();
			$format12 = $date2->format('Y-m');
			$date1 = new \DateTime($format12 . '-01');
			$date_first1 = $date1->format('Y-m-d');
			$dLast = new \DateTime($date_first1);
			// $dLast = new \DateTime ( $date_first );
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');

			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					$dLast->add(new \DateInterval('P1M'));
					$date_last = $dLast->format('Y-m-d');
				}
			}
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
					$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
					$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
					$date_first = $d1->format('Y-m-d');
					$date_last = $d2->format('Y-m-d');
				}
			}
		}


		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRepresentativeTeam', 'r')
			->where('r.idteam = :idteam')->setParameter('idteam', $id);
		$request = $this->getRequest();
		if ($request->isPost()) {
		}

		$results = $qb->getQuery()->getResult();
		$tabjson = array();
		if (count($results) > 0) {
			foreach ($results as $rt) {
				$r = $this->getEntityManager()->find('Admin\Entity\Representative', $rt->getIdrepresentative());

				if ($type == 2) {
					$TAB_STATS = $tools->get_stats_devis_encours($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);
				} else {
					$TAB_STATS = $tools->get_stats_devis($r->getRepresentativecode(), $date_first, $date_last, $type, $idCurrency);
				}

				// $r=new Representative();
				$tabvalues = array();
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode() . '</span>';
				$tabvalues[] = $spanCode . ' ' . $r->getRepresentativename();
				//NB DEVIS
				$nbDevis = $TAB_STATS['NB_DEVIS'];
				$tabvalues[] = '<span class="badge badge-warning">' . $nbDevis . '</span>';
				//CA DEVIS
				$monatantDevis = $TAB_STATS['M_DEVIS'];
				$tabvalues[] = '<span class="badge badge-info">MYHD : ' . number_format($monatantDevis, 2) . ' ' . $currencySymbol . '</span>';
				//CA MYHD
				$caMyhd = $TAB_STATS['CA_MYHD'];
				$tabvalues[] = '<span class="badge badge-success">MYHD : ' . number_format($caMyhd, 2) . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function sourceStatsCaAmchartByTeamAction()
	{
		$request = $this->getRequest();
		$tools = $this->StatistiquesTools();

		$codeRepresentative = 0;
		$date_now = new \DateTime();
		$date_now->modify('first day of next month');
		$date_now->modify('first day of next month');
		$year_now = $date_now->format('Y');
		$mois = $date_now->format('m');
		$jour = $date_now->format('d');
		$year_old = $year_now - 1;
		$old_date = new \DateTime($year_old . '-' . $mois . '-' . $jour);

		$old_date->modify('first day of this month');

		$dates = $tools->DatePeriod_start_end($old_date->format('d-m-Y'), $date_now->format('d-m-Y'));
		$idCurrency = 1;
		if ($request->isPost()) {
			$filtre = $request->getPost();
			if (isset($filtre['DATE_RANGE_FROM']) && isset($filtre['DATE_RANGE_TO'])) {
				$dates = $tools->DatePeriod_start_end($filtre['DATE_RANGE_FROM'], $filtre['DATE_RANGE_TO']);
			}
			//CURRENCY_ID
			if (isset($filtre['CURRENCY_ID']) && !empty($filtre['CURRENCY_ID'])) {
				if ($filtre['CURRENCY_ID'] > 0) {
					$idCurrency = $filtre['CURRENCY_ID'];
				}
			}
		}
		//error_log(print_r($dates,true));
		$dataSet = array();
		foreach ($dates as $d) {
			$di = new \DateTime($d);

			$dft = $di;
			$dft->modify('last day of this month');

			$df = $dft->format('Y-m-d');

			$tab = $tools->get_camyhd_amchart_team($d, $df, $codeRepresentative, $idCurrency);
			$caMyhdDirection = $caMyhdEquipeCom = $nbCmdDirection = $nbCmdEquipeCom = 0;
			if (count($tab) > 0) {
				$caMyhdDirection = $tab['CA_MYHD_DIRECTION'];
				$caMyhdEquipeCom = $tab['CA_MYHD_TEAM'];
				$nbCmdDirection = $tab['NB_CMD_DIRECTION'];
				$nbCmdEquipeCom = $tab['NB_CMD_TEAM'];
			}

			$dataSet[] = array(
				"year" => $di->format('F Y'),
				"direction" => $caMyhdDirection,
				"equipe" => $caMyhdEquipeCom,
				"nbCmdDirection" => $nbCmdDirection,
				"nbCmdEquipeCom" => $nbCmdEquipeCom
			);
		}
		// die();
		echo json_encode($dataSet);
		exit();
	}
	public function recapstatslistrepsbyteamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$admin_tools = $this->AdminTools();
		$t = null;
		$admin_tools = $this->AdminTools();
		if ($id > 0) {
			$t = $this->getEntityManager()->find('Admin\Entity\HdTeam', $id);
		}
		$viewModel = new ViewModel();
		$viewModel->setVariables(array(
			't' => $t,
		))->setTerminal(true);
		return $viewModel;
	}
	//sdtRecapStatsLsRepsByTeam
	public function sdtRecapStatsLsRepsByTeamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$request = $this->getRequest();
		$date_first = $date_last = null;
		$idCurrency = 1;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
			if (isset($data_posted['DATE_RANGE_FROM']) && isset($data_posted['DATE_RANGE_TO'])) {
				$d1 = new \DateTime($data_posted['DATE_RANGE_FROM']);
				$d2 = new \DateTime($data_posted['DATE_RANGE_TO']);
				$date_first = $d1->format('Y-m-d');
				$date_last = $d2->format('Y-m-d');
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRepresentativeTeam', 'r')
			->where('r.idteam = :idteam')->setParameter('idteam', $id);
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			foreach ($results as $rt) {
				$r = $this->getEntityManager()->find('Admin\Entity\Representative', $rt->getIdrepresentative());
				$tab = $tools->get_stats_commercial($r->getRepresentativecode(), $date_first, $date_last, $idCurrency);
				$tabvalues = array();
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode() . '</span>';
				$tabvalues[] = $spanCode . ' ' . $r->getRepresentativename();
				$tabvalues[] = '<span class="badge badge-primary">' . $tab['NB_CLIENT_TOTAL'] . '</span>';
				$tabvalues[] = '<span class="badge badge-success">' . $tab['NB_CLIENT_CMDS'] . '</span>';
				$tabvalues[] = '<span class="badge badge-success">' . $tab['NB_CMDS'] . '</span>';
				$tabvalues[] = '<span class="badge badge-success">' . $tab['CA_MYHD'] . ' ' . $currencySymbol . '</span>';
				$tabvalues[] = '<span class="badge badge-primary">' . $tab['NB_DEVIS'] . '</span>';
				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	public function sdtStatsTeamFactComAction()
	{
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		/**
		 * $type==2 stats par mois
		 * $type==3 stats par année
		 */
		$tools = $this->StatistiquesTools();
		$tabjson = array();
		$codeRepresentative = 0;
		$isCmdWtp = 0;
		$request = $this->getRequest();

		$idCurrency = 1;
		$request = $this->getRequest();
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		if ($type == 2) {
			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			$hd = "";
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1M' ) );
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');
				}
				if (isset($data_posted['hd'])) {
					$hd = $data_posted['hd'];
				}
			}
			$date_first .= " 00:00:00.000000";
			$date_last .= " 23:59:59.999999";
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			$hd = "";
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1Y' ) );
					$dLast->modify('last day of december this year');
					$date_last = $dLast->format('Y-m-d');
				}
				if (isset($data_posted['hd'])) {
					$hd = $data_posted['hd'];
				}
			}
			$date_first .= " 00:00:00.000000";
			$date_last .= " 23:59:59.999999";
		}
		//error_log($date_first.'=====>'.$date_last);
		$CUMULE_CA_FACT_HT = $CUMULE_LNF = 0;
		$total_autre_ca_fact = $total_autre_lnf = 0;

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('t')->from('Admin\Entity\HdTeam', 't')
			->where('t.isactive = 1');
		$teams = $qb->getQuery()->getResult();

		/* is facture in MAD/EURO */
		$isDhFacture = '0';
		$dhCurrency = $this->getEntityManager()->getRepository('Admin\Entity\HdCurrencies')->findOneBy(['code' => 'MAD']);
		if ($idCurrency == $dhCurrency->getId()) {
			$isDhFacture = '1';
		}

		/* CA FACTURATION HT */
		$ca_facturation_ht_tab = $tools->getCaFacturationColumn($teams, $date_first, $date_last, $isDhFacture, $hd);

		//$idsReps=array();
		if (count($teams) > 0) {
			foreach ($teams as $t) {

				$TAB_STATS = $tools->get_stats_facturation_by_team($t->getId(), $date_first, $date_last, $idCurrency, $hd);
				//$r=new HdTeam();
				$tabvalues = array();
				//<th style="display: none;"></th>
				$tabvalues[] = '<span class="row-details row-details-close" dataid="' . $t->getId() . '" id="' . $t->getId() . '"></span>';
				//ID
				$tabvalues[] = $t->getId();
				//CLASS
				$tabvalues[] = '';
				//<th class="warning">EQUIPE</th>
				$tabvalues[] = $t->getTeamname();
				//<th class="warning">COMMISSIONS HT</th>
				$caFactHT = $TAB_STATS['CA_FACT_HT'];
				$CUMULE_CA_FACT_HT += $caFactHT;
				$tabvalues[] = '<span class="badge badge-success">' . number_format($caFactHT, 2) . ' ' . $currencySymbol . '</span>';

				//<th class="warning">FACTURATION HT 2</th>
				$caFacturationHT = $ca_facturation_ht_tab['teams'][$t->getId()];
				$tabvalues[] = '<span class="badge badge-info">' . number_format($caFacturationHT, 2) . ' ' . $currencySymbol . '</span>';
				//<th class="warning">LNF</th>
				$caLNF = $TAB_STATS['LNF'];
				$CUMULE_LNF += $caLNF;
				$tabvalues[] = '<span class="badge badge-warning">' . number_format($caLNF, 2) . ' ' . $currencySymbol . '</span>';
				$tabjson[] = $tabvalues;
			}
		}


		//AUTRE COMMERCIALES

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('r.representativecode'))->from('Admin\Entity\Representative', 'r')
			->where('not exists (select rt.idrepresentative from Admin\Entity\HdRepresentativeTeam rt where rt.idrepresentative = r.idrepresentative)');
		$representatives = $qb->getQuery()->getResult();

		if (count($representatives) > 0) {
			foreach ($representatives as $rp) {
				$total_autre_ca_fact += $tools->getCaFacturation($rp['representativecode'], $date_first, $date_last, $idCurrency, $hd);
				$total_autre_lnf += $tools->getCaLNF(array($rp['representativecode']), $date_first, $date_last, $idCurrency);
			}
		}
		$total_autre_ca_fact += $tools->getCaFacturationCommercialNull($date_first, $date_last, $idCurrency, $hd);

		$total_autre_fact_ht = $ca_facturation_ht_tab['autre'];


		$tabvalues = array();
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>AUTRE COMMERCIAL</strong>';
		//<th class="warning">COMMISSIONS HT</th>
		$CUMULE_CA_FACT_HT += $total_autre_ca_fact;
		$tabvalues[] = '<span class="label label-success">' . number_format($total_autre_ca_fact, 2) . ' ' . $currencySymbol . '</span>';

		//<th class="info">FACTURATION HT 2</th>
		$tabvalues[] = '<span class="label label-info">' . number_format($total_autre_fact_ht, 2) . ' ' . $currencySymbol . '</span>';

		//<th class="warning">LNF</th>
		// $CUMULE_LNF+=$total_autre_lnf;
		$tabvalues[] = '<span class="label label-warning">' . number_format($total_autre_lnf, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;

		//Total Global
		$tabvalues = array();
		$CUMULE_CA_FACTURATION_HT = $ca_facturation_ht_tab['cumule'];
		//<th style="display: none;"></th>
		$tabvalues[] = '';
		//ID
		$tabvalues[] = '';
		//CLASS
		$tabvalues[] = 'info';
		//<th class="warning">EQUIPE</th>
		$tabvalues[] = '<strong>CUMULE GLOBAL</strong>';
		//<th class="warning">COMMISSIONS HT</th>
		$tabvalues[] = '<span class="label label-success">' . number_format($CUMULE_CA_FACT_HT, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">FACTURATION HT 2</th>
		$tabvalues[] = '<span class="label label-info">' . number_format($CUMULE_CA_FACTURATION_HT, 2) . ' ' . $currencySymbol . '</span>';
		//<th class="warning">LNF</th>
		$tabvalues[] = '<span class="label label-warning">' . number_format($CUMULE_LNF, 2) . ' ' . $currencySymbol . '</span>';

		$tabjson[] = $tabvalues;


		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
	//sdtstatslsfactrepsbyteam
	public function sdtstatslsfactrepsbyteamAction()
	{
		$id = (int) $this->getEvent()->getRouteMatch()->getParam('id');
		$type = (int) $this->getEvent()->getRouteMatch()->getParam('t');
		$tools = $this->StatistiquesTools();
		$request = $this->getRequest();
		$idCurrency = 1;
		if ($request->isPost()) {
			$data_posted = $request->getPost();
			//CURRENCY_ID
			if (isset($data_posted['CURRENCY_ID']) && !empty($data_posted['CURRENCY_ID'])) {
				if ($data_posted['CURRENCY_ID'] > 0) {
					$idCurrency = $data_posted['CURRENCY_ID'];
				}
			}
		}
		$admin_tools = $this->AdminTools();
		$currencySymbol = $admin_tools->getCurrencyById($idCurrency);

		/* is facture in MAD/EURO */
		$isDhFacture = '0';
		$dhCurrency = $this->getEntityManager()->getRepository('Admin\Entity\HdCurrencies')->findOneBy(['code' => 'MAD']);
		if ($idCurrency == $dhCurrency->getId()) {
			$isDhFacture = '1';
		}

		if ($type == 2) {
			$date = new \DateTime();
			$format1 = $date->format('Y-m');
			$date = new \DateTime($format1 . '-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1M'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			$hd = "";
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1M' ) );
					$dLast->modify('last day of this month');
					$date_last = $dLast->format('Y-m-d');
				}
				if (isset($data_posted['hd'])) {
					$hd = $data_posted['hd'];
				}
			}
			$date_first .= " 00:00:00.000000";
			$date_last .= " 23:59:59.999999";
		} elseif ($type == 3) {
			$date = new \DateTime();
			$format1 = $date->format('Y');
			$date = new \DateTime($format1 . '-01-01');
			$date_first = $date->format('Y-m-d');
			$dLast = new \DateTime($date_first);
			$dLast->add(new \DateInterval('P1Y'));
			$date_last = $dLast->format('Y-m-d');
			$request = $this->getRequest();
			$hd = "";
			if ($request->isPost()) {
				$data_posted = $request->getPost();
				if (isset($data_posted['DATE_FILTRE'])) {
					$f1 = '01-01-' . $data_posted['DATE_FILTRE'];
					$date = new \DateTime($f1);
					$date_first = $date->format('Y-m-d');
					$dLast = new \DateTime($date_first);
					// $dLast->add ( new \DateInterval ( 'P1Y' ) );
					$dLast->modify('last day of december this year');
					$date_last = $dLast->format('Y-m-d');
				}
				if (isset($data_posted['hd'])) {
					$hd = $data_posted['hd'];
				}
			}
			$date_first .= " 00:00:00.000000";
			$date_last .= " 23:59:59.999999";
		}

		//error_log('date first : '.$date_first.' to date last : '.$date_last);

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdRepresentativeTeam', 'r')
			->where('r.idteam = :idteam')->setParameter('idteam', $id);
		$request = $this->getRequest();
		if ($request->isPost()) {
		}

		$teams = $qb->getQuery()->getResult();
		$tabjson = array();
		if (count($teams) > 0) {
			foreach ($teams as $rt) {
				$r = $this->getEntityManager()->find('Admin\Entity\Representative', $rt->getIdrepresentative());

				$CA_FACTURATION = $tools->getCaFacturation($r->getRepresentativecode(), $date_first, $date_last, $idCurrency, $hd);
				$CA_FACTURATION_HT = $tools->getCaFacturationHT($r->getRepresentativecode(), $date_first, $date_last, $isDhFacture, $hd);

				$caLNF = $tools->getCaLNF(array($r->getRepresentativecode()), $date_first, $date_last, $idCurrency);

				// $r=new Representative();
				$tabvalues = array();
				$spanCode = '<span class="badge badge-success">' . $r->getRepresentativecode() . '</span>';
				$tabvalues[] = $spanCode . ' ' . $r->getRepresentativename() . ($r->getRepresentativeactive() == '0' ? ' <span class="badge badge-danger">' . 'Désactivé' : '') . '</span>';
				//<th class="success">COMMISSIONS HT</th>
				$tabvalues[] = '<span class="badge badge-success">' . number_format($CA_FACTURATION, 2) . ' ' . $currencySymbol . '</span>';
				//<th class="info">FACTURATION HT 2</th>
				$tabvalues[] = '<span class="badge badge-info">' . number_format($CA_FACTURATION_HT, 2) . ' ' . $currencySymbol . '</span>';
				//<th class="warning">LNF</th>
				$tabvalues[] = '<span class="badge badge-warning">' . number_format($caLNF, 2) . ' ' . $currencySymbol . '</span>';

				$tabjson[] = $tabvalues;
			}
		}

		$resultsajax = array(
			"aaData" => $tabjson
		);
		echo json_encode($resultsajax);
		exit();
	}
}

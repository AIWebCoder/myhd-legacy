<?php

namespace Admin\Tools;

use Zend\Mvc\Controller\Plugin\AbstractPlugin;
use Admin\Entity\HdQuote;
use Admin\Entity\Job;
use Admin\Entity\RfqComObjectifs;
use Admin\Entity\HdEvents;
use Admin\Entity\HdRfq;
use Zend\XmlRpc\Value\Double;
use Admin\Entity\HdFacture;
use Doctrine\ORM\Utility\IdentifierFlattener;
use Admin\Entity\Customer;
use Admin\Entity\HdTache;
use Admin\Entity\HdObjectifsPrimes;
use Admin\Entity\HdIndicator;
use Admin\Entity\HdPhoneNumber;
use Admin\Entity\HdRepresentativeTeam;
use Admin\Entity\Representative;
use Admin\Entity\HdTypeRefusQuote;
use Doctrine\ORM\Mapping\JoinTable;
use \Doctrine\ORM\Query\Expr\Join;

class StatistiquesTools extends AbstractPlugin
{
	protected $em = null;
	protected $authservice;
	public function getEntityManager()
	{
		if (null === $this->em) {
			$this->em = $this->getController()->getServiceLocator()->get('doctrine.entitymanager.orm_default');
		}
		return $this->em;
	}
	public function getAuthService()
	{
		if (!$this->authservice) {
			$this->authservice = $this->getController()->getServiceLocator()->get('Zend\Authentication\AuthenticationService');
		}
		return $this->authservice;
	}
	/**
	 * OBJECTIF COMMERCIAL TABLE rfq_com_objectifs
	 *
	 * @param unknown $code        	
	 * @param unknown $month        	
	 * @param unknown $year        	
	 */
	public function get_objectifs_commercial($code, $typeobjectif)
	{
		$tab = array();
		$OBJECTIF_COM_NB_DEVIS_JOUR = 0;
		$OBJECTIF_COM_M_DEVIS_JOUR = 0;
		$OBJECTIF_COM_CAMYHD_JOUR = 0;

		$OBJECTIF_COM_NB_DEVIS_MOIS = 0;
		$OBJECTIF_COM_M_DEVIS_MOIS = 0;
		$OBJECTIF_COM_CAMYHD_MOIS = 0;

		$OBJECTIF_COM_NB_DEVIS_YEAR = 0;
		$OBJECTIF_COM_M_DEVIS_YEAR = 0;
		$OBJECTIF_COM_CAMYHD_YEAR = 0;

		if (isset($code) && !empty($code)) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('o')->from('Admin\Entity\RfqComObjectifs', 'o')->where('o.codecomercial = :codecomercial')->setParameter('codecomercial', $code)->andWhere('o.typeobjectif = :typeobjectif')->setParameter('typeobjectif', $typeobjectif);

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$o = $rs[0];
				// $o=new RfqComObjectifs ();
				$OBJECTIF_COM_NB_DEVIS_JOUR = $o->getObjectifjourdevis();
				$OBJECTIF_COM_M_DEVIS_JOUR = $o->getObjectifjourmontant();
				$OBJECTIF_COM_CAMYHD_JOUR = $o->getObjectifjourcamyhd();

				$OBJECTIF_COM_NB_DEVIS_MOIS = $o->getObjectifmoisdevis();
				$OBJECTIF_COM_M_DEVIS_MOIS = $o->getObjectifmoismontant();
				$OBJECTIF_COM_CAMYHD_MOIS = $o->getObjectifmoiscamyhd();
				// Objectifs par année
				$OBJECTIF_COM_NB_DEVIS_YEAR += $o->getObjectifmoisdevis() * 12;
				$OBJECTIF_COM_M_DEVIS_YEAR += $o->getObjectifmoismontant() * 12;
				$OBJECTIF_COM_CAMYHD_YEAR += $o->getObjectifmoiscamyhd() * 12;
			}
		}
		$tab = array(
			'OBJECTIF_COM_NB_DEVIS_JOUR' => $OBJECTIF_COM_NB_DEVIS_JOUR,
			'OBJECTIF_COM_M_DEVIS_JOUR' => $OBJECTIF_COM_M_DEVIS_JOUR,
			'OBJECTIF_COM_CAMYHD_JOUR' => $OBJECTIF_COM_CAMYHD_JOUR,
			'OBJECTIF_COM_NB_DEVIS_MOIS' => $OBJECTIF_COM_NB_DEVIS_MOIS,
			'OBJECTIF_COM_M_DEVIS_MOIS' => $OBJECTIF_COM_M_DEVIS_MOIS,
			'OBJECTIF_COM_CAMYHD_MOIS' => $OBJECTIF_COM_CAMYHD_MOIS,

			'OBJECTIF_COM_NB_DEVIS_YEAR' => $OBJECTIF_COM_NB_DEVIS_YEAR,
			'OBJECTIF_COM_M_DEVIS_YEAR' => $OBJECTIF_COM_M_DEVIS_YEAR,
			'OBJECTIF_COM_CAMYHD_YEAR' => $OBJECTIF_COM_CAMYHD_YEAR
		);
		return $tab;
	}
	/**
	 * Statistiques des devis ENCOURS
	 *
	 * @param unknown $code        	
	 * @param unknown $date_first        	
	 * @param unknown $date_last        	
	 * @param unknown $type        	
	 */
	public function get_stats_devis_encours($code, $date_first, $date_last, $type, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if (isset($code) && !empty($code)) {

			$date = new \DateTime($date_first);

			// $month = $date->format ( 'm' );
			// $year = $date->format ( 'Y' );

			$tab_objectifs = $this->get_objectifs_commercial($code, 'DEVIS');
			$OBJECTIF_COM_NB_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_JOUR'];
			$OBJECTIF_COM_M_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_JOUR'];
			$OBJECTIF_COM_CAMYHD_JOUR = $tab_objectifs['OBJECTIF_COM_CAMYHD_JOUR'];

			$OBJECTIF_COM_NB_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_MOIS'];
			$OBJECTIF_COM_M_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_M_DEVIS_MOIS'];
			$OBJECTIF_COM_CAMYHD_MOIS = $tab_objectifs['OBJECTIF_COM_CAMYHD_MOIS'];

			$OBJECTIF_COM_NB_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_YEAR'];
			$OBJECTIF_COM_M_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_YEAR'];
			$OBJECTIF_COM_CAMYHD_YEAR = $tab_objectifs['OBJECTIF_COM_CAMYHD_YEAR'];

			// error_log(print_r($tab_objectifs,true));

			// new HdQuote();
			$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(q.id) as NB',
				'SUM(q.prixpropose) as M'
			))->from('Admin\Entity\HdQuote', 'q')->where('q.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Transmis')
				->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_DEVIS = $rs[0]['NB'];
				$MONTANT_DEVIS = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			}

			// Commission job
			$IDS_DEVIS_FOR_STATS = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'q.id'
			))->from('Admin\Entity\HdQuote', 'q')->where('q.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Transmis')
				->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			$rsq = $qb->getQuery()->getResult();
			if (count($rsq) > 0) {
				foreach ($rsq as $id) {
					$IDS_DEVIS_FOR_STATS[] = $id;
				}
			}

			/*
			 * $qb = $this->getEntityManager ()->createQueryBuilder ();
			 * $qb->select ( array (
			 * 'SUM(j.pricecommission) as P_COMMISSION'
			 * ) )->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $code )->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )->andWhere ( 'j.ifkquote IN (:IDS)' )->setParameter ( 'IDS', $IDS_DEVIS );
			 * $rsj = $qb->getQuery ()->getResult ();
			 * if (count ( $rsj ) > 0) {
			 * $CA_MYHD = ($rsj [0] ['P_COMMISSION'] > 0) ? $rsj [0] ['P_COMMISSION'] : 0;
			 * }
			 */

			// error_log("INTERVAL :".$date_first.' ===> '.$date_last.' ::: '.count($IDS_DEVIS_FOR_STATS));
			// error_log(print_r($IDS_DEVIS_FOR_STATS,true));

			// $NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
			if (count($IDS_DEVIS_FOR_STATS) > 0) {
				// 2 Calculer le prix commission
				foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
					$prixCommission = 0;
					if ($idSupplier > 0) {
						$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
						if ($conf != null) {
							$data = array(
								'PV' => $q->getPrixpropose(),
								'PA' => $q->getPrixfournisseur(),
								'PAO' => $q->getPrixpao(),
								'TxPVtot' => $conf['TxPVtot'],
								'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
								'TxPA' => $conf['TxPA'],
								'TxMgtot' => $conf['TxMgtot'],
								'TxMghorsPAO' => $conf['TxMghorsPAO'],
								'Fixe' => $conf['Fixe']
							);
							$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
							$CA_MYHD += $prixCommission;
						}
					}
				}
			}

			$tab['NB_DEVIS'] = $NB_DEVIS;
			$tab['M_DEVIS'] = $MONTANT_DEVIS;
			$tab['CA_MYHD'] = $CA_MYHD;

			if ($type == 1) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_JOUR > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_JOUR > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_JOUR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_JOUR) * 100 : 0;
			} else if ($type == 2) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_MOIS > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_MOIS > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_MOIS > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_MOIS) * 100 : 0;
			} else if ($type == 3) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_YEAR > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_YEAR > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_YEAR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_YEAR) * 100 : 0;
			}
		}

		return $tab;
	}
	public function get_stats_devis($code, $date_first, $date_last, $type, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if (isset($code) && !empty($code)) {

			$date = new \DateTime($date_first);

			// $month = $date->format ( 'm' );
			// $year = $date->format ( 'Y' );

			$tab_objectifs = $this->get_objectifs_commercial($code, 'DEVIS');
			$OBJECTIF_COM_NB_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_JOUR'];
			$OBJECTIF_COM_M_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_JOUR'];
			$OBJECTIF_COM_CAMYHD_JOUR = $tab_objectifs['OBJECTIF_COM_CAMYHD_JOUR'];

			$OBJECTIF_COM_NB_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_MOIS'];
			$OBJECTIF_COM_M_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_M_DEVIS_MOIS'];
			$OBJECTIF_COM_CAMYHD_MOIS = $tab_objectifs['OBJECTIF_COM_CAMYHD_MOIS'];

			$OBJECTIF_COM_NB_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_YEAR'];
			$OBJECTIF_COM_M_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_YEAR'];
			$OBJECTIF_COM_CAMYHD_YEAR = $tab_objectifs['OBJECTIF_COM_CAMYHD_YEAR'];

			// error_log(print_r($tab_objectifs,true));
			/**
			 * Je récupère tous les events du devis de type TRANSMISSION_DEVIS between two date
			 */
			new HdEvents();
			$IDS_DEVIS = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.iddevis'
			))->from('Admin\Entity\HdEvents', 'e')->where('e.typeevent = :typeevent')->setParameter('typeevent', 'TRANSMISSION_DEVIS')->andWhere('e.dateevent BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)->groupBy('e.iddevis');
			$rsEvents = $qb->getQuery()->getResult();
			if (count($rsEvents) > 0) {
				foreach ($rsEvents as $id) {
					$IDS_DEVIS[] = $id;
				}
			}
			// Récupérer les events par ordre asc pour chaque id devis
			$IDS_DEVIS_FOR_STATS = array();
			if (count($IDS_DEVIS) > 0) {
				foreach ($IDS_DEVIS as $T) {
					$idDevis = $T['iddevis'];
					if ($idDevis > 0) {
						$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
						if ($q->getCommercialcode() == $code) {
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('e')->from('Admin\Entity\HdEvents', 'e')->where('e.typeevent = :typeevent')->setParameter('typeevent', 'TRANSMISSION_DEVIS')->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->orderBy('e.dateevent', 'ASC');
							$rsEvs = $qb->getQuery()->getResult();
							if (count($rsEvs) > 0) {
								$e = $rsEvs[0];
								if ($e != null) {
									// $e=new HdEvents();
									if ($e->getDateevent() >= new \DateTime($date_first) && $e->getDateevent() < new \DateTime($date_last)) {
										$IDS_DEVIS_FOR_STATS[] = $idDevis;
									}
								}
							}
						}
					}
				}
			}

			// new HdQuote();
			// error_log(print_r($IDS_DEVIS_FOR_STATS,true));
			$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
			if (count($IDS_DEVIS_FOR_STATS) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'COUNT(q.id) as NB',
					'SUM(q.prixpropose) as M'
				))->from('Admin\Entity\HdQuote', 'q')->where('q.id IN (:IDS)')->setParameter('IDS', $IDS_DEVIS_FOR_STATS)
					->andWhere('q.quotestatus != :quotestatus')->setParameter('quotestatus', 'Annulé')
					->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					$NB_DEVIS = $rs[0]['NB'];
					$MONTANT_DEVIS = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				}
				// 2 Calculer le prix commission
				foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
					$prixCommission = 0;
					if ($idSupplier > 0) {
						$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
						if ($conf != null) {
							$data = array(
								'PV' => $q->getPrixpropose(),
								'PA' => $q->getPrixfournisseur(),
								'PAO' => $q->getPrixpao(),
								'TxPVtot' => $conf['TxPVtot'],
								'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
								'TxPA' => $conf['TxPA'],
								'TxMgtot' => $conf['TxMgtot'],
								'TxMghorsPAO' => $conf['TxMghorsPAO'],
								'Fixe' => $conf['Fixe']
							);
							$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
							$CA_MYHD += $prixCommission;
						}
					}
				}
			}

			$tab['NB_DEVIS'] = $NB_DEVIS;
			$tab['M_DEVIS'] = $MONTANT_DEVIS;
			$tab['CA_MYHD'] = $CA_MYHD;

			if ($type == 1) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_JOUR > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_JOUR > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_JOUR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_JOUR) * 100 : 0;
			} else if ($type == 2) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_MOIS > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_MOIS > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_MOIS > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_MOIS) * 100 : 0;
			} else if ($type == 3) {
				$tab['TAUX_NB_DEVIS'] = ($OBJECTIF_COM_NB_DEVIS_YEAR > 0) ? ($NB_DEVIS / $OBJECTIF_COM_NB_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_M_DEVIS'] = ($OBJECTIF_COM_M_DEVIS_YEAR > 0) ? ($MONTANT_DEVIS / $OBJECTIF_COM_M_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_YEAR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_YEAR) * 100 : 0;

				// NB DEVIS TRANSMIS
				$TR = array();
				$TR = $this->getStatsByIdsDevis($IDS_DEVIS_FOR_STATS, 'Transmis');
				$tab['NB_DEVIS_TR'] = $TR['NB_DEVIS'];
				$tab['M_DEVIS_TR'] = $TR['M_DEVIS'];
				$tab['CA_MYHD_TR'] = $TR['CA_MYHD'];

				// NB DEVIS REFUSE
				$TR = array();
				$TR = $this->getStatsByIdsDevis($IDS_DEVIS_FOR_STATS, 'Refusé');
				$tab['NB_DEVIS_R'] = $TR['NB_DEVIS'];
				$tab['M_DEVIS_R'] = $TR['M_DEVIS'];
				$tab['CA_MYHD_R'] = $TR['CA_MYHD'];

				// NB DEVIS REFUSE
				$TR = array();
				$TR = $this->getStatsByIdsDevis($IDS_DEVIS_FOR_STATS, 'Accepté');
				$tab['NB_DEVIS_A'] = $TR['NB_DEVIS'];
				$tab['M_DEVIS_A'] = $TR['M_DEVIS'];
				$tab['CA_MYHD_A'] = $TR['CA_MYHD'];
			}
		}

		return $tab;
	}
	/**
	 *
	 * @param unknown $IDS_DEVIS_FOR_STATS        	
	 */
	public function getStatsByIdsDevis($IDS_DEVIS_FOR_STATS, $etat)
	{
		$infos = array();
		$admin_tools = new AdminTools();
		$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
		if (count($IDS_DEVIS_FOR_STATS) > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(q.id) as NB',
				'SUM(q.prixpropose) as M'
			))->from('Admin\Entity\HdQuote', 'q')->where('q.id IN (:IDS)')->setParameter('IDS', $IDS_DEVIS_FOR_STATS)->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', $etat);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_DEVIS = $rs[0]['NB'];
				$MONTANT_DEVIS = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			}
			// 2 Calculer le prix commission
			foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
				$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
				$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
				$prixCommission = 0;
				if ($idSupplier > 0 && $q->getQuotestatus() == $etat) {
					$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
					if ($conf != null) {
						$data = array(
							'PV' => $q->getPrixpropose(),
							'PA' => $q->getPrixfournisseur(),
							'PAO' => $q->getPrixpao(),
							'TxPVtot' => $conf['TxPVtot'],
							'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
							'TxPA' => $conf['TxPA'],
							'TxMgtot' => $conf['TxMgtot'],
							'TxMghorsPAO' => $conf['TxMghorsPAO'],
							'Fixe' => $conf['Fixe']
						);
						$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
						$CA_MYHD += $prixCommission;
					}
				}
			}
		}

		$infos = array(
			'NB_DEVIS' => $NB_DEVIS,
			'M_DEVIS' => $MONTANT_DEVIS,
			'CA_MYHD' => $CA_MYHD
		);

		return $infos;
	}
	/**
	 * Statistiques des commandes
	 *
	 * @param unknown $code        	
	 * @param unknown $date_first        	
	 * @param unknown $date_last        	
	 * @param unknown $type        	
	 */
	public function get_commandes_stats_by_code_representative($code, $date_first, $date_last, $type, $isCmdWtp = 0, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if (isset($code) && !empty($code)) {

			$date = new \DateTime($date_first);

			// $month = $date->format ( 'm' );
			// $year = $date->format ( 'Y' );

			$tab_objectifs = $this->get_objectifs_commercial($code, 'CMD');
			$OBJECTIF_COM_NB_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_JOUR'];
			$OBJECTIF_COM_M_DEVIS_JOUR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_JOUR'];
			$OBJECTIF_COM_CAMYHD_JOUR = $tab_objectifs['OBJECTIF_COM_CAMYHD_JOUR'];

			$OBJECTIF_COM_NB_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_MOIS'];
			$OBJECTIF_COM_M_DEVIS_MOIS = $tab_objectifs['OBJECTIF_COM_M_DEVIS_MOIS'];
			$OBJECTIF_COM_CAMYHD_MOIS = $tab_objectifs['OBJECTIF_COM_CAMYHD_MOIS'];

			$OBJECTIF_COM_NB_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_NB_DEVIS_YEAR'];
			$OBJECTIF_COM_M_DEVIS_YEAR = $tab_objectifs['OBJECTIF_COM_M_DEVIS_YEAR'];
			$OBJECTIF_COM_CAMYHD_YEAR = $tab_objectifs['OBJECTIF_COM_CAMYHD_YEAR'];

			// error_log(print_r($tab_objectifs,true));

			// new HdQuote();
			$NB_CMD = $MONTANT_CMD = $CA_MYHD = $CA_MYHD_FACTURATION = $NB_RDV = $NB_CALL = $NB_DEVIS = $CA_LNF_FACTURATION = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(j.idjob) as NB',
				'SUM(j.price) as M',
				'SUM(j.pricecommission) as P_COMMISSION'
			))->from('Admin\Entity\Job', 'j')->where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('j.isMyhdcommande = 1')
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.jobstatusid != 7')
				->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

			if ($isCmdWtp == 1) {
				$qb->andWhere('j.webtoeasily = 1');
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CMD = $rs[0]['NB'];
				$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
			}

			//Ca myhd facturation
			new HdFacture();
			$CA_MYHD_FACTURATION = $this->getCaFacturation($code, $date_first, $date_last, $idCurrency);
			/*
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array ('SUM(j.pricecommission) as P_COMMISSION') )
			->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $code )
			->andWhere ( 'j.isMyhdcommande = 1' )
			->andWhere ( 'j.isactiveCmd = 1' )
			->andWhere ( 'j.jobstatusid = 3' )
			->andWhere ( 'j.date BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
			$rsf = $qb->getQuery ()->getResult ();
			if (count ( $rsf ) > 0) {
				$CA_MYHD_FACTURATION = ($rsf [0] ['P_COMMISSION'] > 0) ? $rsf [0] ['P_COMMISSION'] : 0;
			}
			*/
			//NB RDV
			$qbt = $this->getEntityManager()->createQueryBuilder();
			$qbt->select('COUNT(t.id) as NB')->from('Admin\Entity\HdTache', 't');
			$qbt->andWhere('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV);
			$qbt->andWhere('t.statut = :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE)
				->andWhere('t.commercialCode = :commercialCode')->setParameter('commercialCode', $code)
				->andWhere('t.dateDebut BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rst = $qbt->getQuery()->getResult();
			if (count($rst)) {
				$NB_RDV = $rst[0]['NB'];
			}

			//NB DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(q.id) as NB',))
				->from('Admin\Entity\HdQuote', 'q')
				->where('q.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_DEVIS = $rs[0]['NB'];
			}

			//Ca myhd facturation LNF
			new Job();
			$CA_LNF_FACTURATION = $this->getCaLNF(array($code), $date_first, $date_last, $idCurrency);
			/*
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array ('SUM(j.pricecommission) as P_COMMISSION') )
			->from ( 'Admin\Entity\Job', 'j' )->where ( 'j.commercialcode = :commercialcode' )->setParameter ( 'commercialcode', $code )
			->andWhere ( 'j.idfacture IS NULL' )
			->andWhere ( 'j.isactiveCmd = 1' )
			->andWhere ( 'j.jobstatusid = 4' )//Expédie
			->andWhere ( 'j.deliverydate BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last );
			$rsf = $qb->getQuery ()->getResult ();
			if (count ( $rsf ) > 0) {
				$CA_LNF_FACTURATION = ($rsf [0] ['P_COMMISSION'] > 0) ? $rsf [0] ['P_COMMISSION'] : 0;
			}*/

			//Nb call sup 20 sec
			new HdPhoneNumber();

			$intern_number = array('0374095868', '0609761676', '0687774528');

			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('p.id', 'p.duration'))
				->from('Admin\Entity\HdPhoneNumber', 'p')
				->where('p.agent = :agent')->setParameter('agent', $code)
				->andWhere('p.isexcelexport = 1')
				->andWhere('p.calltype = :calltype')->setParameter('calltype', 'Sortant')
				->andWhere('p.datetime BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				//->andWhere ( 'p.number NOT LIKE :number' )->setParameter ( 'number', '%0374095868%' )
				//->andWhere ( 'p.number NOT LIKE :number' )->setParameter ( 'number', '%0609761676%' )
				//->andWhere ( 'p.number NOT LIKE :number' )->setParameter ( 'number', '%0687774528%' )
				->andWhere('p.number NOT IN (:numbers)')->setParameter('numbers', $intern_number);

			$rss = $qb->getQuery()->getResult();
			if (count($rss) > 0) {
				foreach ($rss as $rs) {
					if ($rs['duration'] != null) {
						$time_seconds = $admin_tools->convertTimeToSeconds($rs['duration']->format('H:i:s'));
						if ($time_seconds > 20) {
							$NB_CALL++;
						}
					}
				}
			}

			// Commission job
			$tab['NB_CMD'] = $NB_CMD;
			$tab['M_CMD'] = $MONTANT_CMD;
			$tab['CA_MYHD'] = $CA_MYHD;
			$tab['CA_MYHD_FACTURATION'] = $CA_MYHD_FACTURATION;
			$tab['NB_CALL'] = $NB_CALL;
			$tab['NB_RDV'] = $NB_RDV;
			$tab['NB_DEVIS'] = $NB_DEVIS;
			$tab['CA_LNF_FACTURATION'] = $CA_LNF_FACTURATION;

			if ($type == 1) {
				$tab['TAUX_NB_CMD'] = ($OBJECTIF_COM_NB_DEVIS_JOUR > 0) ? ($NB_CMD / $OBJECTIF_COM_NB_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_M_CMD'] = ($OBJECTIF_COM_M_DEVIS_JOUR > 0) ? ($MONTANT_CMD / $OBJECTIF_COM_M_DEVIS_JOUR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_JOUR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_JOUR) * 100 : 0;
			} else if ($type == 2) {
				$tab['TAUX_NB_CMD'] = ($OBJECTIF_COM_NB_DEVIS_MOIS > 0) ? ($NB_CMD / $OBJECTIF_COM_NB_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_M_CMD'] = ($OBJECTIF_COM_M_DEVIS_MOIS > 0) ? ($MONTANT_CMD / $OBJECTIF_COM_M_DEVIS_MOIS) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_MOIS > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_MOIS) * 100 : 0;
			} else if ($type == 3) {
				$tab['TAUX_NB_CMD'] = ($OBJECTIF_COM_NB_DEVIS_YEAR > 0) ? ($NB_CMD / $OBJECTIF_COM_NB_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_M_CMD'] = ($OBJECTIF_COM_M_DEVIS_YEAR > 0) ? ($MONTANT_CMD / $OBJECTIF_COM_M_DEVIS_YEAR) * 100 : 0;
				$tab['TAUX_CA_MYHD'] = ($OBJECTIF_COM_CAMYHD_YEAR > 0) ? ($CA_MYHD / $OBJECTIF_COM_CAMYHD_YEAR) * 100 : 0;
			}
		}

		return $tab;
	}
	public function getConfigsCommissionSupplierForStats($idSupplier) // <--
	{
		$data = null;
		if ($idSupplier > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('c')->from('Admin\Entity\HdConfCommission', 'c')->where('c.idsupplier = :idsupplier')->setParameter('idsupplier', $idSupplier);
			$results = $qb->getQuery()->getResult();
			if (count($results) > 0) {
				$config = $results[0];
				if ($config) {
					$data = array(
						'TxPVtot' => $config->getTauxvente(),
						'TxPVhorsPAO' => $config->getTauxventehorspao(),
						'TxPA' => $config->getTauxachat(),
						'TxMgtot' => $config->getTauxmarge(),
						'TxMghorsPAO' => $config->getTauxmargehorspao(),
						'Fixe' => $config->getFixe()
					);
				}
			}
		}
		return $data;
	}
	function DatePeriod_start_end($begin, $end)
	{
		$begin = new \DateTime($begin);
		$end = new \DateTime($end);
		$daterange = new \DatePeriod($begin, new \DateInterval('P1M'), $end);

		foreach ($daterange as $date) {
			$dates[] = $date->format("Y-m-d");
		}
		return $dates;
	}
	public function get_camyhd_amchart($date_first, $date_last, $code, $idCurrency)
	{
		$tab = array();
		$date = new \DateTime($date_first);
		$NB_CMD = $MONTANT_CMD = $CA_MYHD = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j')
			->where('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid != 7')
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		//->andWhere ( 'j.isMyhdcommande = 1 OR j.webtoeasily = 1 ' );

		if ($code > 0) {
			$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code);
		}

		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB_CMD = $rs[0]['NB'];
			$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
		}
		// Commission job
		$tab['NB_CMD'] = $NB_CMD;
		$tab['M_CMD'] = $MONTANT_CMD;
		$tab['CA_MYHD'] = $CA_MYHD;
		return $tab;
	}
	public function get_nbdevis_deviseur($idUser, $date_first, $date_last, $codeRepresentative)
	{
		$nb = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(q.id) as NB'
		))->from('Admin\Entity\HdQuote', 'q')->where('q.idfkuser = :idfkuser')->setParameter('idfkuser', $idUser)->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		if ($codeRepresentative > 0) {
			$qb->andWhere('q.commercialcode = :commercialcode')->setParameter('commercialcode', $codeRepresentative);
		}
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$nb = $rs[0]['NB'];
		}
		return $nb;
	}
	public function get_stats_rfqs_frs($date_first, $date_last, $idSupplier)
	{
		$TAB = array();
		$NB_JOBS_FOR_RETENUE = $NB_JOBS_FOR_NON_RETENUE = $P_COMMISSION_FOR_RETENUE = $PV_FOR_RETENUE = $P_COMMISSION_FOR_NON_RETENUE = $PV_FOR_NON_RETENUE = 0;
		$STATS_NB_JOBS = $P_COMMISSION = $PV = $PA = $PAO = 0;
		$STATS_TOTAL_RFQS = $STATS_ANNULATION_RFQS = $STATS_ATT_RFQS = $STATS_TRTR_RFQS = $STATS_TRTNR_RFQS = $STATS_REPENDU_RFQS = 0;
		$NB_JOBS_FOR_RFQ_ANNUL = $P_COMMISSION_FOR_RFQ_ANNUL = $PV_FOR_RFQ_ANNUL = 0;

		$TAB_IDS_DEVIS_R = $TAB_IDS_DEVIS_NR = $TAB_IDS_DEVIS_ANNULATION = array();

		if ($idSupplier > 0) {
			//Total commandes
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as P_COMMISSION', 'SUM(j.price) as PV', 'SUM(j.pricefournisseur) as PA', 'SUM(j.pricepao) as PAO'))->from('Admin\Entity\Job', 'j')
				->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0 && $rs[0]['NB'] > 0) {
				$STATS_NB_JOBS = $rs[0]['NB'];
				$P_COMMISSION = $rs[0]['P_COMMISSION'];
				$PV = $rs[0]['PV'];
				$PA = $rs[0]['PA'];
				$PAO = $rs[0]['PAO'];
			}
			// Total
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(r.idRfq) as NB')->from('Admin\Entity\HdRfq', 'r')->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$STATS_TOTAL_RFQS = $rs[0]['NB'];
			}
			// rfq annulée sans réponse
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r')->from('Admin\Entity\HdRfq', 'r')
				->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)
				->andWhere('r.etatdemande = :etatdemande')->setParameter('etatdemande', 'Annulée')
				->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $r) {
					if ($r->getIdfkoffreprix() == null) {
						$STATS_ANNULATION_RFQS++;
						if ($r->getIfkquote() != null) {
							$TAB_IDS_DEVIS_ANNULATION[] = $r->getIfkquote()->getId();
						}
					}
				}
			}
			// rfq envoyé
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(r.idRfq) as NB')->from('Admin\Entity\HdRfq', 'r')->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('r.etatdemande = :etatdemande')->setParameter('etatdemande', 'Envoyé')->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$STATS_ATT_RFQS = $rs[0]['NB'];
			}
			// rfq terminé (avec offre retenu)
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r')->from('Admin\Entity\HdRfq', 'r')
				->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)
				->andWhere('r.etatdemande = :etatdemande')->setParameter('etatdemande', 'Terminé')
				->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $r) {
					//$r=new HdRfq();
					if ($r->getIdfkoffreprix() != null) {
						if ($r->getIdfkoffreprix()->getEtatoffreprix() == 'Retenue') {
							$STATS_TRTR_RFQS++;

							if ($r->getIfkquote() != null) {
								$TAB_IDS_DEVIS_R[] = $r->getIfkquote()->getId();
							}
						} else if ($r->getIdfkoffreprix()->getEtatoffreprix() == 'Non retenue') {
							$STATS_TRTNR_RFQS++;

							if ($r->getIfkquote() != null) {
								$TAB_IDS_DEVIS_NR[] = $r->getIfkquote()->getId();
							}
						}
					}
				}
			}

			// rfq répondu
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(r.idRfq) as NB')->from('Admin\Entity\HdRfq', 'r')->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('r.etatdemande = :etatdemande')->setParameter('etatdemande', 'répondu')->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$STATS_REPENDU_RFQS = $rs[0]['NB'];
			}

			//Pour les demandes traitées retenues combien de commandes et pareil pour les non retenue
			if (count($TAB_IDS_DEVIS_R) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as P_COMMISSION', 'SUM(j.price) as PV', 'SUM(j.pricefournisseur) as PA', 'SUM(j.pricepao) as PAO'))->from('Admin\Entity\Job', 'j')
					->where('j.isactiveCmd = 1')
					->andWhere('j.ifkquote IN (:idsquote)')->setParameter('idsquote', $TAB_IDS_DEVIS_R)
					->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0 && $rs[0]['NB'] > 0) {
					$NB_JOBS_FOR_RETENUE = $rs[0]['NB'];
					$P_COMMISSION_FOR_RETENUE = $rs[0]['P_COMMISSION'];
					$PV_FOR_RETENUE = $rs[0]['PV'];
				}
			}

			if (count($TAB_IDS_DEVIS_NR) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as P_COMMISSION', 'SUM(j.price) as PV', 'SUM(j.pricefournisseur) as PA', 'SUM(j.pricepao) as PAO'))->from('Admin\Entity\Job', 'j')
					->where('j.isactiveCmd = 1')
					->andWhere('j.ifkquote IN (:idsquote)')->setParameter('idsquote', $TAB_IDS_DEVIS_NR)
					->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0 && $rs[0]['NB'] > 0) {
					$NB_JOBS_FOR_NON_RETENUE = $rs[0]['NB'];
					$P_COMMISSION_FOR_NON_RETENUE = $rs[0]['P_COMMISSION'];
					$PV_FOR_NON_RETENUE = $rs[0]['PV'];
				}
			}
			//Les demandes annulées combien de commandes 
			if (count($TAB_IDS_DEVIS_ANNULATION) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as P_COMMISSION', 'SUM(j.price) as PV', 'SUM(j.pricefournisseur) as PA', 'SUM(j.pricepao) as PAO'))->from('Admin\Entity\Job', 'j')
					->where('j.isactiveCmd = 1')
					->andWhere('j.ifkquote IN (:idsquote)')->setParameter('idsquote', $TAB_IDS_DEVIS_ANNULATION)
					->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0 && $rs[0]['NB'] > 0) {
					$NB_JOBS_FOR_RFQ_ANNUL = $rs[0]['NB'];
					$P_COMMISSION_FOR_RFQ_ANNUL = $rs[0]['P_COMMISSION'];
					$PV_FOR_RFQ_ANNUL = $rs[0]['PV'];
				}
			}
		}

		$TAB['NB_JOBS_FOR_RETENUE'] = $NB_JOBS_FOR_RETENUE;
		$TAB['NB_JOBS_FOR_NON_RETENUE'] = $NB_JOBS_FOR_NON_RETENUE;

		$TAB['P_COMMISSION_FOR_RETENUE'] = $P_COMMISSION_FOR_RETENUE;
		$TAB['PV_FOR_RETENUE'] = $PV_FOR_RETENUE;
		$TAB['P_COMMISSION_FOR_NON_RETENUE'] = $P_COMMISSION_FOR_NON_RETENUE;
		$TAB['PV_FOR_NON_RETENUE'] = $PV_FOR_NON_RETENUE;

		//RFQs ANNUL
		$TAB['NB_JOBS_FOR_RFQ_ANNUL'] = $NB_JOBS_FOR_RFQ_ANNUL;
		$TAB['P_COMMISSION_FOR_RFQ_ANNUL'] = $P_COMMISSION_FOR_RFQ_ANNUL;
		$TAB['PV_FOR_RFQ_ANNUL'] = $PV_FOR_RFQ_ANNUL;


		$TAB['STATS_P_COMMISSION'] = $P_COMMISSION;
		$TAB['STATS_PV'] = $PV;
		$TAB['STATS_PA'] = $PA;
		$TAB['STATS_PAO'] = $PAO;

		$TAB['STATS_NB_JOBS'] = $STATS_NB_JOBS;
		$TAB['STATS_TOTAL_RFQS'] = $STATS_TOTAL_RFQS;
		$TAB['STATS_ANNULATION_RFQS'] = $STATS_ANNULATION_RFQS;
		$TAB['STATS_ATT_RFQS'] = $STATS_ATT_RFQS;
		$TAB['STATS_TRTR_RFQS'] = $STATS_TRTR_RFQS;
		$TAB['STATS_TRTNR_RFQS'] = $STATS_TRTNR_RFQS;
		$TAB['STATS_REPENDU_RFQS'] = $STATS_REPENDU_RFQS;
		return $TAB;
	}
	public function get_stats_customer($idCustomer, $year = null)
	{
		$admin_tools = new AdminTools();
		$TAB = array();
		$STATS_CLIENT_NB_DEVIS = $STATS_CLIENT_NB_COMMANDES = $STATS_CLIENT_CA = $STATS_SPAN_PERCENT_DEVIS_ACCEPTE = $STATS_CLIENT_CAMYHD = $STATS_NB_RDV = $STATS_NB_RELANCE_REPORTEE = 0;
		$STATS_SPAN_PERCENT_DEVIS_ACCEPTE = $STATS_SPAN_NB_DEVIS_ACCEPTE = $STATS_SPAN_MANTANT_DEVIS_ACCEPTE = 0;
		$STATS_SPAN_PERCENT_DEVIS_REFUS = $STATS_SPAN_NB_DEVIS_REFUS = $STATS_SPAN_MANTANT_DEVIS_REFUS = 0;
		$STATS_SPAN_PERCENT_DEVIS_TRANSMIS = $STATS_SPAN_NB_DEVIS_TRANSMIS = $STATS_SPAN_MANTANT_DEVIS_TRANSMIS = 0;
		$date_first = $date_last = null;
		if ($year != null) {
			$date_first = $year . '-01-01 00:00:00';
			$date_last = $year . '-12-31 23:59:59';
		}
		if ($idCustomer > 0) {
			// Nb devis
			// new HdQuote();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer)->
				// ->andWhere ( 'r.datecreationrfq BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
				andWhere('q.quotestatus IN (:status)')->setParameter('status', array(
					'Transmis',
					'Refusé',
					'Accepté'
				));
			if ($year != null) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_CLIENT_NB_DEVIS = $rs[0]['NB'];
			}
			// Nb commandes
			// new Job();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j')->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1');
			// ->andWhere ( 'r.datecreationrfq BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			if ($year != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_CLIENT_NB_COMMANDES = $rs[0]['NB'];
			}
			// Chiffre d'affaires
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(j.price) as CA')->from('Admin\Entity\Job', 'j')
				->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid != 7');
			// ->andWhere ( 'r.datecreationrfq BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			if ($year != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_CLIENT_CA = number_format($rs[0]['CA'], 2);
			}

			// Chiffre d'affaires MYHD
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(j.pricecommission) as CAMYHD')->from('Admin\Entity\Job', 'j')
				->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid != 7');
			// ->andWhere ( 'r.datecreationrfq BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			if ($year != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$STATS_CLIENT_CAMYHD = number_format($rs[0]['CAMYHD'], 2);
			}

			//NB RELANCE REPORTE
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(t.id) as NB')->from('Admin\Entity\HdTache', 't')
				->where('t.idCustomer = :idCustomer')->setParameter('idCustomer', $idCustomer);
			$qb->andWhere('t.type LIKE :type')->setParameter('type', $admin_tools::TACHE_RELANCE)
				->andWhere('t.action LIKE :action')->setParameter('action', $admin_tools::TACHE_TACHE);
			$qb->andWhere("t.statut = :statuts")->setParameter('statuts', $admin_tools::TACHE_REPORTE);
			if ($year != null) {
				$qb->andWhere('t.dateDebut BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rst = $qb->getQuery()->getResult();
			if (count($rst)) {
				$STATS_NB_RELANCE_REPORTEE = $rst[0]['NB'];
			}

			//NB RDV
			$qbt = $this->getEntityManager()->createQueryBuilder();
			$qbt->select('COUNT(t.id) as NB')->from('Admin\Entity\HdTache', 't');
			$qbt->andWhere('t.action = :action')->setParameter('action', $admin_tools::TACHE_RDV);
			$qbt->andWhere('t.statut = :statut')->setParameter('statut', $admin_tools::TACHE_TERMINE)
				->andWhere('t.idCustomer = :idCustomer')->setParameter('idCustomer', $idCustomer);
			if ($year != null) {
				$qb->andWhere('t.dateDebut BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rst = $qbt->getQuery()->getResult();
			if (count($rst)) {
				$STATS_NB_RDV = $rst[0]['NB'];
			}

			// Devis accepté
			$R1 = $this->get_stats_devis_customer('Accepté', $idCustomer, $STATS_CLIENT_NB_DEVIS, $date_first, $date_last);
			$STATS_SPAN_PERCENT_DEVIS_ACCEPTE = $R1['STATS_PERCENT_DEVIS'];
			$STATS_SPAN_NB_DEVIS_ACCEPTE = $R1['STATS_NB_DEVIS'];
			$STATS_SPAN_MANTANT_DEVIS_ACCEPTE = $R1['STATS_MANTANT_DEVIS'];

			// Refusé
			$R2 = $this->get_stats_devis_customer('Refusé', $idCustomer, $STATS_CLIENT_NB_DEVIS, $date_first, $date_last);
			$STATS_SPAN_PERCENT_DEVIS_REFUS = $R2['STATS_PERCENT_DEVIS'];
			$STATS_SPAN_NB_DEVIS_REFUS = $R2['STATS_NB_DEVIS'];
			$STATS_SPAN_MANTANT_DEVIS_REFUS = $R2['STATS_MANTANT_DEVIS'];

			// Transmis
			$R3 = $this->get_stats_devis_customer('Transmis', $idCustomer, $STATS_CLIENT_NB_DEVIS, $date_first, $date_last);
			$STATS_SPAN_PERCENT_DEVIS_TRANSMIS = $R3['STATS_PERCENT_DEVIS'];
			$STATS_SPAN_NB_DEVIS_TRANSMIS = $R3['STATS_NB_DEVIS'];
			$STATS_SPAN_MANTANT_DEVIS_TRANSMIS = $R3['STATS_MANTANT_DEVIS'];
		}
		$TAB['STATS_CLIENT_NB_DEVIS'] = $STATS_CLIENT_NB_DEVIS;
		$TAB['STATS_CLIENT_NB_COMMANDES'] = $STATS_CLIENT_NB_COMMANDES;
		$TAB['STATS_CLIENT_CA'] = $STATS_CLIENT_CA;
		$TAB['STATS_CLIENT_CAMYHD'] = $STATS_CLIENT_CAMYHD;
		// Devis accepté
		$TAB['STATS_SPAN_PERCENT_DEVIS_ACCEPTE'] = $STATS_SPAN_PERCENT_DEVIS_ACCEPTE;
		$TAB['STATS_SPAN_NB_DEVIS_ACCEPTE'] = $STATS_SPAN_NB_DEVIS_ACCEPTE;
		$TAB['STATS_SPAN_MANTANT_DEVIS_ACCEPTE'] = $STATS_SPAN_MANTANT_DEVIS_ACCEPTE;
		// Devis refusé
		$TAB['STATS_SPAN_PERCENT_DEVIS_REFUS'] = $STATS_SPAN_PERCENT_DEVIS_REFUS;
		$TAB['STATS_SPAN_NB_DEVIS_REFUS'] = $STATS_SPAN_NB_DEVIS_REFUS;
		$TAB['STATS_SPAN_MANTANT_DEVIS_REFUS'] = $STATS_SPAN_MANTANT_DEVIS_REFUS;
		// Devis TRANSMIS
		$TAB['STATS_SPAN_PERCENT_DEVIS_TRANSMIS'] = $STATS_SPAN_PERCENT_DEVIS_TRANSMIS;
		$TAB['STATS_SPAN_NB_DEVIS_TRANSMIS'] = $STATS_SPAN_NB_DEVIS_TRANSMIS;
		$TAB['STATS_SPAN_MANTANT_DEVIS_TRANSMIS'] = $STATS_SPAN_MANTANT_DEVIS_TRANSMIS;

		$TAB['STATS_NB_RDV'] = $STATS_NB_RDV;
		$TAB['STATS_NB_RELANCE_REPORTEE'] = $STATS_NB_RELANCE_REPORTEE;

		return $TAB;
	}
	public function get_stats_devis_customer($quoteStatus, $idCustomer, $NB_DEVIS_TOTAL, $date_first = null, $date_last = null)
	{
		$TAB = array();
		$STATS_NB_DEVIS = $STATS_MANTANT_DEVIS = $STATS_PERCENT_DEVIS = 0;
		if ($idCustomer > 0 && $quoteStatus != '') {
			// Nb
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer)->andWhere('q.quotestatus = :quoteStatus')->setParameter('quoteStatus', $quoteStatus);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_NB_DEVIS = $rs[0]['NB'];
			}
			// Mantant
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(q.prixpropose) as PRIX')->from('Admin\Entity\HdQuote', 'q')->where('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer)->andWhere('q.quotestatus = :quoteStatus')->setParameter('quoteStatus', $quoteStatus);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_MANTANT_DEVIS = $rs[0]['PRIX'];
			}
			// % PERCENTAGE
			$STATS_PERCENT_DEVIS = ($NB_DEVIS_TOTAL > 0) ? ($STATS_NB_DEVIS * 100) / $NB_DEVIS_TOTAL : 0;
		}
		$TAB['STATS_NB_DEVIS'] = $STATS_NB_DEVIS;
		$TAB['STATS_MANTANT_DEVIS'] = $STATS_MANTANT_DEVIS;
		$TAB['STATS_PERCENT_DEVIS'] = $STATS_PERCENT_DEVIS;
		return $TAB;
	}
	public function get_stats_jobs_customer($idJobStatus, $idCustomer)
	{
		$TAB = array();
		$STATS_NB_JOBS = $STATS_MANTANT_JOBS = 0;
		if ($idCustomer > 0 && $idJobStatus > 0) {
			// Nb
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j')->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $idJobStatus);
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_NB_JOBS = $rs[0]['NB'];
			}
			// Mantant
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(j.price) as PRIX')->from('Admin\Entity\Job', 'j')->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $idJobStatus);
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_MANTANT_JOBS = ($rs[0]['PRIX'] > 0) ? $rs[0]['PRIX'] : 0;
			}
		}
		$TAB['STATS_NB_JOBS'] = $STATS_NB_JOBS;
		$TAB['STATS_MANTANT_JOBS'] = number_format($STATS_MANTANT_JOBS, 2);
		return $TAB;
	}
	public function getHeaderDateForChartStatsClient()
	{
		$str = '2018-11-01';

		$start = (new \DateTime($str));
		$end = (new \DateTime())->modify('first day of this month');

		$interval = \DateInterval::createFromDateString('1 month');
		$period = new \DatePeriod($start, $interval, $end);

		$tab_period = array();
		foreach ($period as $dt) {
			$tab_period[] = $dt->format("Y/m");
		}

		return $tab_period;
	}
	public function getTotalMontantJobsParDate($date_first, $date_last, $idCustomer)
	{
		$STATS_MANTANT_JOBS = 0;
		if ($idCustomer > 0 && $date_first != null && $date_last != null) {
			// Job != annulé
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(j.price) as PRIX')->from('Admin\Entity\Job', 'j')->where('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.jobstatusid <> :jobstatusid')->setParameter('jobstatusid', 7)->andWhere('j.isactiveCmd = 1')->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_MANTANT_JOBS = ($rs[0]['PRIX'] > 0) ? $rs[0]['PRIX'] : 0;
			}
		}
		return $STATS_MANTANT_JOBS;
	}
	public function get_stats_jobs_by_frs($idJobStatus, $idSupplier, $date_first = '', $date_last = '')
	{
		$TAB = array();
		$STATS_NB_JOBS = $STATS_COMMISSION_JOBS = $STATS_SURMARGE_JOBS = 0;
		if ($idSupplier > 0 && $idJobStatus > 0) {
			// Nb
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(j.idjob) as NB')->from('Admin\Entity\Job', 'j')->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $idJobStatus);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_NB_JOBS = $rs[0]['NB'];
			}
			// Mantant
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('SUM(j.pricecommission) as PRIX')->from('Admin\Entity\Job', 'j')->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $idJobStatus);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$STATS_COMMISSION_JOBS = ($rs[0]['PRIX'] > 0) ? $rs[0]['PRIX'] : 0;
			}
			// Calcule surmarge
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.price',
				'j.pricefournisseur',
				'j.pricepao'
			))->from('Admin\Entity\Job', 'j')->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid = :jobstatusid')->setParameter('jobstatusid', $idJobStatus);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			$s = 0;
			if (count($rs)) {
				foreach ($rs as $j) {
					$pv = (float) $j['price'];
					$pa = (float) $j['pricefournisseur'];
					$pao = (float) $j['pricepao'];
					$s += $this->CALCULATE_SURMARGE($pv, $pa, $pao, $idSupplier);
				}
			}
			$STATS_SURMARGE_JOBS = $s;
		}
		$TAB['STATS_NB_JOBS'] = $STATS_NB_JOBS;
		// $TAB ['STATS_COMMISSION_JOBS'] = number_format ( $STATS_COMMISSION_JOBS, 2 );
		$TAB['STATS_COMMISSION_JOBS'] = $STATS_COMMISSION_JOBS;
		// error_log('status = '.$idJobStatus.' --> '.$idSupplier.'===>'.$STATS_SURMARGE_JOBS);
		$TAB['STATS_SURMARGE_JOBS'] = $STATS_SURMARGE_JOBS;
		return $TAB;
	}
	public function get_stats_fiche_synthese($idCustomer, $arrayEtat, $date_first, $date_last, $type = 1)
	{
		$TAB = array();
		$admin_tools = new AdminTools();
		$NB = $MONTANT = $CA_MYHD = 0;
		if ($idCustomer > 0) {
			if ($type == 1) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'COUNT(q.id) as NB',
					'SUM(q.prixpropose) as M'
				))->from('Admin\Entity\HdQuote', 'q')->where('q.quotestatus IN (:quotestatus)')->setParameter('quotestatus', $arrayEtat)->andWhere('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer);

				if ($date_first != null && $date_last != null) {
					$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				}

				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					$NB = $rs[0]['NB'];
					$MONTANT = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				}

				$IDS_DEVIS_FOR_STATS = array();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'q.id'
				))->from('Admin\Entity\HdQuote', 'q')->where('q.quotestatus IN (:quotestatus)')->setParameter('quotestatus', $arrayEtat)->andWhere('q.idfkclient = :idfkclient')->setParameter('idfkclient', $idCustomer);

				if ($date_first != null && $date_last != null) {
					$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				}

				$rsq = $qb->getQuery()->getResult();
				if (count($rsq) > 0) {
					foreach ($rsq as $id) {
						$IDS_DEVIS_FOR_STATS[] = $id;
					}
				}

				if (count($IDS_DEVIS_FOR_STATS) > 0) {
					// 2 Calculer le prix commission
					foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
						$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
						$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
						$prixCommission = 0;
						if ($idSupplier > 0) {
							$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
							if ($conf != null) {
								$data = array(
									'PV' => $q->getPrixpropose(),
									'PA' => $q->getPrixfournisseur(),
									'PAO' => $q->getPrixpao(),
									'TxPVtot' => $conf['TxPVtot'],
									'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
									'TxPA' => $conf['TxPA'],
									'TxMgtot' => $conf['TxMgtot'],
									'TxMghorsPAO' => $conf['TxMghorsPAO'],
									'Fixe' => $conf['Fixe']
								);
								$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
								$CA_MYHD += $prixCommission;
							}
						}
					}
				}
			} else if ($type == 2) {

				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'COUNT(j.idjob) as NB',
					'SUM(j.price) as M',
					'SUM(j.pricecommission) as CA'
				))->from('Admin\Entity\Job', 'j')->where('j.jobstatusid IN (:jobstatusid)')->setParameter('jobstatusid', $arrayEtat)->andWhere('j.customerid = :customerid')->setParameter('customerid', $idCustomer)->andWhere('j.isactiveCmd = 1');

				if ($date_first != null && $date_last != null) {
					$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
				}
				$rs = $qb->getQuery()->getResult();
				if (count($rs)) {
					$NB = $rs[0]['NB'];
					$MONTANT = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
					$CA_MYHD = ($rs[0]['CA'] > 0) ? $rs[0]['CA'] : 0;
				}
			}
		}
		$TAB = array(
			'NB' => $NB,
			'M' => $MONTANT,
			'CA_MYHD' => $CA_MYHD
		);
		return $TAB;
	}
	public function getSurmargeInvoiced($idFrs, $ids_factures = array())
	{
		$surMargeInvoiced = 0;
		if (count($ids_factures) > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.price',
				'j.pricefournisseur',
				'j.pricepao'
			))->from('Admin\Entity\Job', 'j')->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs)->andWhere('j.isactiveCmd = 1')
				->andWhere('j.idfacture IN (:ids)')->setParameter('ids', $ids_factures);
			$rs_surmarge = $qb->getQuery()->getResult();
			if (count($rs_surmarge)) {
				foreach ($rs_surmarge as $j) {
					$pv = (float) $j['price'];
					$pa = (float) $j['pricefournisseur'];
					$pao = (float) $j['pricepao'];
					$surMargeInvoiced += $this->CALCULATE_SURMARGE($pv, $pa, $pao, $idFrs);
				}
			}
		}
		return $surMargeInvoiced;
	}
	public function getMontantPao($idFrs, $date_first, $date_last, $invoiced = 0)
	{
		$MONTANT = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('SUM(j.pricepao) as M')->from('Admin\Entity\Job', 'j')->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs)->andWhere('j.isactiveCmd = 1');

		if ($invoiced == 1) {
			$qb->andWhere('j.idfacture IS NOT NULL');
		}

		if ($date_first != null && $date_last != null) {
			$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}
		$rs_surmarge = $qb->getQuery()->getResult();
		if (count($rs_surmarge)) {
			$MONTANT = ($rs_surmarge[0]['M'] > 0) ? $rs_surmarge[0]['M'] : 0;
		}
		return $MONTANT;
	}

	public function getInfosStatsInvoicedFrs($idFrs, $date_first, $date_last)
	{
		$TAB_RESULT = array();
		$nbJobsInvoiced = $totalPriceCommissionInvoiced = $surMargeInvoiced = $paoInvoiced = 0;
		$IDS_FACTURES = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('f.id')->from('Admin\Entity\HdFacture', 'f')
			->where('f.idsupplier = :idsupplier')->setParameter('idsupplier', $idFrs);

		if ($date_first != null && $date_last != null) {
			$qb->andWhere('f.datecreation BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}
		$rs = $qb->getQuery()->getResult();
		if (count($rs)) {
			foreach ($rs as $id) {
				$IDS_FACTURES[] = $id;
			}
		}

		if (count($IDS_FACTURES) > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as CA', 'SUM(j.pricepao) as PAO'))->from('Admin\Entity\Job', 'j')
				->where('j.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idFrs)
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.idfacture IN (:ids)')->setParameter('ids', $IDS_FACTURES);
			if ($date_first != null && $date_last != null) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs2 = $qb->getQuery()->getResult();
			if (count($rs2)) {
				$nbJobsInvoiced = $rs2[0]['NB'];
				$totalPriceCommissionInvoiced = $rs2[0]['CA'];
				$paoInvoiced = $rs2[0]['PAO'];
			}

			$surMargeInvoiced = $this->getSurmargeInvoiced($idFrs, $IDS_FACTURES);
		}

		$TAB_RESULT = array(
			'nbJobsInvoiced' => $nbJobsInvoiced,
			'totalPriceCommissionInvoiced' => $totalPriceCommissionInvoiced,
			'surMargeInvoiced' => $surMargeInvoiced,
			'paoInvoiced' => $paoInvoiced
		);

		return $TAB_RESULT;
	}

	public function CALCULATE_SURMARGE($pv, $pa, $pao, $idSupplier = 0)
	{
		$s = 0;

		$TxMghorsPAO = 1;
		if ($idSupplier > 0) {
			$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
			if ($conf != null) {
				$TxMghorsPAO = $conf['TxMghorsPAO'] / 100;
			}
		}

		if ($pv > 0 && $pa > 0) {
			$s = ($pv - ($pa + $pao)) * $TxMghorsPAO;
		}
		//error_log('TAUX SUR MARGE HORS PAO ='.$TxMghorsPAO.' - PV = '.$pv.' - (Pa='.$pa.' + pao='.$pao.' ) = '.$s);
		return $s;
	}
	/**
	 * Statistique web to print
	 * @param unknown $date_first
	 * @param unknown $date_last
	 */
	public function get_stats_wtp_commandes($date_first, $date_last, $code = null, $idCurrency = 1)
	{
		$tab = array();
		$date = new \DateTime($date_first);
		$NB_CMD = $MONTANT_CMD = $CA_MYHD = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j')
			->where('j.webtoeasily = 1')
			->andWhere('j.jobstatusid != 7') // Commande annulée
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

		if ($code != null) {
			$qb->andWhere('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code);
		}

		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB_CMD = $rs[0]['NB'];
			$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
		}

		// Commission job
		$tab['NB_CMD'] = $NB_CMD;
		$tab['M_CMD'] = $MONTANT_CMD;
		$tab['CA_MYHD'] = $CA_MYHD;
		return $tab;
	}

	/**
	 * GLOBAL FUNCTION TABLEAU RECAPITULATIF COMMANDES MYHD ET WTP
	 * @param unknown $date_first
	 * @param unknown $date_last
	 */
	public function get_recap_commandes_stats($date_first, $date_last, $idCurrency)
	{
		//error_log('$date_first == > '.$date_first.'$date_flast == > '.$date_last);
		$tab = array();
		$date = new \DateTime($date_first);
		$NB_CMD = $MONTANT_CMD = $CA_MYHD = 0;

		/**
		 * WTP
		 */
		$T = $this->get_stats_wtp_commandes($date_first, $date_last, null, $idCurrency);
		$NB_CMD = $T['NB_CMD'];
		$MONTANT_CMD = $T['M_CMD'];
		$CA_MYHD = $T['CA_MYHD'];
		/**
		 * NORMAL
		 */
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j')
			->where('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid != 7') // Commande annulée
			->andWhere('j.webtoeasily <> 1 ')
			->andWhere('j.isMyhdcommande = 1')
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB_CMD += $rs[0]['NB'];
			$MONTANT_CMD += ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			$CA_MYHD += ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
		}

		// Commission job
		$tab['NB_CMD'] = $NB_CMD;
		$tab['M_CMD'] = $MONTANT_CMD;
		$tab['CA_MYHD'] = $CA_MYHD;


		return $tab;
	}
	/**
	 * STATISTIQUE PAR NIVEAU DE REFUS
	 * @param unknown $date_first
	 * @param unknown $date_last
	 */
	public function getStatsDevisByRefus($codeRefus, $date_first, $date_last, $idCurrency)
	{
		$admin_tools = new AdminTools();
		$tab = array();
		$date = new \DateTime($date_first);
		$NB = $M = $CA_MYHD = 0;

		//hd_events type_event=REFUS_DEVIS et txtCodeRefus=CANCELED_TOO_LATE return idDevis
		//new HdEvents();
		$TABIDSDEVIS = $IDSDEVIS = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('e.iddevis'))->from('Admin\Entity\HdEvents', 'e')
			->where('e.typeevent = :typeevent')->setParameter('typeevent', 'REFUS_DEVIS')
			->andWhere('e.dateevent BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);

		//0 tous les refus
		if ($codeRefus != 'ALL') {
			$qb->andWhere('e.txtcoderefus = :txtcoderefus')->setParameter('txtcoderefus', $codeRefus);
		}

		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $t) {
				$TABIDSDEVIS[] = $t['iddevis'];
			}
		}

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(q.id) as NB',
			'SUM(q.prixpropose) as M',
		))->from('Admin\Entity\HdQuote', 'q')
			->where('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Refusé')
			->andWhere('q.id IN (:ids)')->setParameter('ids', $TABIDSDEVIS)

			//->andWhere ( 'q.datecreationquote BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

		if ($codeRefus != 'ALL') {
			$qb->andWhere('q.txtcoderefus = :txtcoderefus')->setParameter('txtcoderefus', $codeRefus);
		}

		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB = $rs[0]['NB'];
			$M = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
		}


		//CALCULE COMMISSION
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'q'
		))->from('Admin\Entity\HdQuote', 'q')
			->where('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Refusé')
			->andWhere('q.id IN (:ids)')->setParameter('ids', $TABIDSDEVIS)
			//->andWhere ( 'q.datecreationquote BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		if ($codeRefus != 'ALL') {
			$qb->andWhere('q.txtcoderefus = :txtcoderefus')->setParameter('txtcoderefus', $codeRefus);
		}
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $q) {
				$IDSDEVIS[] = $q->getId();
				$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
				$prixCommission = 0;
				if ($idSupplier > 0) {
					$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
					if ($conf != null) {
						$data = array(
							'PV' => $q->getPrixpropose(),
							'PA' => $q->getPrixfournisseur(),
							'PAO' => $q->getPrixpao(),
							'TxPVtot' => $conf['TxPVtot'],
							'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
							'TxPA' => $conf['TxPA'],
							'TxMgtot' => $conf['TxMgtot'],
							'TxMghorsPAO' => $conf['TxMghorsPAO'],
							'Fixe' => $conf['Fixe']
						);
						$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
						$CA_MYHD += $prixCommission;
					}
				}
			}
		}

		// Commission job
		$tab['NB'] = $NB;
		$tab['M'] = $M;
		$tab['CA_MYHD'] = $CA_MYHD;
		$tab['IDSDEVIS'] = $IDSDEVIS;


		return $tab;
	}
	public function getTotalQuotesRefus($date_first, $date_last, $idCurrency)
	{
		$admin_tools = new AdminTools();
		$date = new \DateTime($date_first);
		$NB = 0;

		$TABIDSDEVIS = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('e.iddevis'))->from('Admin\Entity\HdEvents', 'e')
			->where('e.typeevent = :typeevent')->setParameter('typeevent', 'REFUS_DEVIS')
			//->andWhere ( 'e.txtcoderefus = :txtcoderefus' )->setParameter ( 'txtcoderefus', $codeRefus )
			->andWhere('e.dateevent BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $t) {
				$TABIDSDEVIS[] = $t['iddevis'];
			}
		}

		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(q.id) as NB',
		))->from('Admin\Entity\HdQuote', 'q')
			->where('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Refusé')
			->andWhere('q.id IN (:ids)')->setParameter('ids', $TABIDSDEVIS)
			//->andWhere ( 'q.datecreationquote BETWEEN :first AND :last' )->setParameter ( 'first', $date_first )->setParameter ( 'last', $date_last )
			->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB = $rs[0]['NB'];
		}

		return $NB;
	}

	public function get_stats_rfqs_annulation_frs($date_first, $date_last, $idSupplier, $codeRefus)
	{
		$TAB = array();
		$STATS_NB = 0;
		$TOTAL_NB = 0;
		if ($idSupplier > 0) {
			// rfq annulée
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r')->from('Admin\Entity\HdRfq', 'r')->where('r.idfksupplier = :idfksupplier')->setParameter('idfksupplier', $idSupplier)
				//->andWhere ( 'r.etatdemande IN (:etatdemandes)' )->setParameter ( 'etatdemandes', array('Annulée','Terminé') )
				->andWhere('r.datecreationrfq BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				foreach ($rs as $r) {
					// $r=new HdRfq();
					if ($r->getIdfkoffreprix() != null) {
						//$r=new HdRfq();
						if ($r->getIdfkoffreprix()->getTxtcoderefus() == $codeRefus) {
							$STATS_NB++;
						}
					}
				}
			}
		}
		$TAB['STATS_NB'] = $STATS_NB;

		return $TAB;
	}
	public function CALCULATE_TAUX_REMPLISSAGE($idCustomer)
	{
		$t = 0;
		$totalDesChamps = 54;
		if ($idCustomer > 0) {
			$i = 0;
			$c = $this->getEntityManager()->find('Admin\Entity\Customer', $idCustomer);
			if ($c != null) {
				if ($c->getIntraprintcode() != '') {
					$i++;
				}
				if ($c->getFabname() != '') {
					$i++;
				}
				if ($c->getNamecustomer() != '') {
					$i++;
				}
				if ($c->getSiret() != '') {
					$i++;
				}
				if ($c->getAdresse() != '') {
					$i++;
				}
				if ($c->getCity() != '') {
					$i++;
				}
				if ($c->getZipcode() != '') {
					$i++;
				}
				if ($c->getCountry() != '') {
					$i++;
				}
				if ($c->getPhone() != '') {
					$i++;
				}
				if ($c->getTvainra() != '') {
					$i++;
				}
				if ($c->getRepresentative() != '') {
					$i++;
				}
				if ($c->getMethodereglement() != '') {
					$i++;
				}
				if ($c->getModereglement() != '') {
					$i++;
				}
				if ($c->getDelaireglement() != '') {
					$i++;
				}
				if ($c->getNameContactFacturation() != '') {
					$i++;
				}
				if ($c->getTelContactFacturation() != '') {
					$i++;
				}
				if ($c->getMailContactFacturation() != '') {
					$i++;
				}
				if ($c->getAdresseFacturation() != '') {
					$i++;
				}
				if ($c->getCityFacturation() != '') {
					$i++;
				}
				if ($c->getZipcodeFacturation() != '') {
					$i++;
				}
				if ($c->getCountryFacturation() != '') {
					$i++;
				}
				if ($c->getEnabled() != '') {
					$i++;
				}
				if ($c->getCustomermargincode() != '') {
					$i++;
				}
				if ($c->getIsactive() != '') {
					$i++;
				}
				if ($c->getCreationdate() != null) {
					$i++;
				}
				if ($c->getUpdatedate() != null) {
					$i++;
				}
				if ($c->getEmailprincipal() != '') {
					$i++;
				}
				if ($c->getSecteur() != '') {
					$i++;
				}
				if ($c->getEffectif() != '') {
					$i++;
				}
				if ($c->getFormsociete() != '') {
					$i++;
				}
				if ($c->getCaannuel() != '') {
					$i++;
				}
				if ($c->getNbvisites() != '') {
					$i++;
				}
				if ($c->getTauxmarge() != '') {
					$i++;
				}
				if ($c->getTypeclient() != '') {
					$i++;
				}
				if ($c->getExpert() != '') {
					$i++;
				}
				if ($c->getFax() != '') {
					$i++;
				}
				if ($c->getSiteweb() != '') {
					$i++;
				}
				if ($c->getDomaineactivites() != '') {
					$i++;
				}
				if ($c->getFiliale() != '') {
					$i++;
				}
				if ($c->getSiren() != '') {
					$i++;
				}
				if ($c->getSecteurgeo() != '') {
					$i++;
				}
				if ($c->getCodeape() != '') {
					$i++;
				}
				if ($c->getNbvisitesarealise() != '') {
					$i++;
				}
				if ($c->getNotegenerale() != '') {
					$i++;
				}
				if ($c->getLastvisite() != '') {
					$i++;
				}
				if ($c->getNotecreditsafe() != '') {
					$i++;
				}
				if ($c->getDatecreditsafe() != null) {
					$i++;
				}
				if ($c->getTva() != '') {
					$i++;
				}
				if ($c->getCodebp() != '') {
					$i++;
				}
				if ($c->getNumerocpt() != '') {
					$i++;
				}
				if ($c->getDomiciliation() != '') {
					$i++;
				}
				if ($c->getCodeguichet() != '') {
					$i++;
				}
				if ($c->getClerib() != '') {
					$i++;
				}
				if ($c->getDomiciliationiban() != '') {
					$i++;
				}
			}
			$t = ($i / $totalDesChamps) * 100;
		}
		return number_format($t, 2);
	}
	public function get_stats_commercial($code, $date_first, $date_last, $idCurrency)
	{
		$tab = array();
		$NB_CLIENT_TOTAL = $NB_CLIENT_CMDS = $NB_CMDS = $CA_MYHD = $NB_DEVIS = 0;
		if (isset($code) && !empty($code)) {
			//NB DE CLIENTS TOTAL
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(c.idcustomer) as NB',
			))->from('Admin\Entity\Customer', 'c')
				->where('c.representative = :representative')->setParameter('representative', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CLIENT_TOTAL = $rs[0]['NB'];
			}
			//NB CLIENTS AVEC COMMANDES
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.idjob',
			))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency)
				->groupBy('j.customerid');
			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CLIENT_CMDS = count($rs);
			}
			//NB COMMANDES ET CAMYHD
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as CAMYHD'))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $code)
				->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid != 7')
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$NB_CMDS = $rs[0]['NB'];
				$CA_MYHD = ($rs[0]['CAMYHD'] > 0) ? $rs[0]['CAMYHD'] : 0;
			}
			//NB DE DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')
				->where('q.commercialcode = :commercialcode')->setParameter('commercialcode', $code)->andWhere('q.quotestatus IN (:status)')->setParameter('status', array(
					'Transmis',
					'Refusé',
					'Accepté'
				))->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$NB_DEVIS = $rs[0]['NB'];
			}
		}
		$tab = array(
			'NB_CLIENT_TOTAL' => $NB_CLIENT_TOTAL,
			'NB_CLIENT_CMDS' => $NB_CLIENT_CMDS,
			'NB_CMDS' => $NB_CMDS,
			'CA_MYHD' => $CA_MYHD,
			'NB_DEVIS' => $NB_DEVIS,
		);
		return $tab;
	}
	public function get_objectifs_primes_commercial($idIndicator, $mois, $year, $typeData)
	{
		//new HdObjectifsPrimes();
		$OBJ = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select('r')->from('Admin\Entity\HdObjectifsPrimes', 'r')
			->where('r.idfkindicator = :idfkindicator')->setParameter('idfkindicator', $idIndicator)
			->andWhere('r.typedata = :typedata')->setParameter('typedata', $typeData)
			->andWhere('r.year = :year')->setParameter('year', $year);
		$rs = $qb->getQuery()->getResult();

		if (count($rs)) {
			if ($typeData == 'OBJ') {
				if ($mois == 1) {
					$OBJ = $rs[0]->getM01();
				} elseif ($mois == 2) {
					$OBJ = $rs[0]->getM02();
				} elseif ($mois == 3) {
					$OBJ = $rs[0]->getM03();
				} elseif ($mois == 4) {
					$OBJ = $rs[0]->getM04();
				} elseif ($mois == 5) {
					$OBJ = $rs[0]->getM05();
				} elseif ($mois == 6) {
					$OBJ = $rs[0]->getM06();
				} elseif ($mois == 7) {
					$OBJ = $rs[0]->getM07();
				} elseif ($mois == 8) {
					$OBJ = $rs[0]->getM08();
				} elseif ($mois == 9) {
					$OBJ = $rs[0]->getM09();
				} elseif ($mois == 10) {
					$OBJ = $rs[0]->getM10();
				} elseif ($mois == 11) {
					$OBJ = $rs[0]->getM11();
				} elseif ($mois == 12) {
					$OBJ = $rs[0]->getM12();
				}
			}
		}
		return $OBJ;
	}
	public function get_prime_commercial($valeur, $idIndicator, $mois, $year, $typeData, $codeCom)
	{
		//new HdObjectifsPrimes();
		$Pr = 0;
		if ($codeCom > 0) {
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('r')->from('Admin\Entity\HdObjectifsPrimes', 'r')
				->where('r.idfkindicator = :idfkindicator')->setParameter('idfkindicator', $idIndicator)
				->andWhere('r.typedata = :typedata')->setParameter('typedata', $typeData)
				->andWhere('r.year = :year')->setParameter('year', $year)->andWhere('r.codecom = :codecom')->setParameter('codecom', $codeCom)
				->orderBy('r.seuil', 'ASC');

			$rs = $qb->getQuery()->getResult();

			if (count($rs)) {
				if ($typeData == 'PRM') {
					$TAB_SEUIL_PRIM = array();
					$P = 0;
					foreach ($rs as $row) {
						//$row=new HdObjectifsPrimes();
						if ($mois == 1) {
							$P = $row->getM01();
						} elseif ($mois == 2) {
							$P = $row->getM02();
						} elseif ($mois == 3) {
							$P = $row->getM03();
						} elseif ($mois == 4) {
							$P = $row->getM04();
						} elseif ($mois == 5) {
							$P = $row->getM05();
						} elseif ($mois == 6) {
							$P = $row->getM06();
						} elseif ($mois == 7) {
							$P = $row->getM07();
						} elseif ($mois == 8) {
							$P = $row->getM08();
						} elseif ($mois == 9) {
							$P = $row->getM09();
						} elseif ($mois == 10) {
							$P = $row->getM10();
						} elseif ($mois == 11) {
							$P = $row->getM11();
						} elseif ($mois == 12) {
							$P = $row->getM12();
						}

						$TAB_SEUIL_PRIM[$row->getSeuil()] = $P;
					}

					if (count($TAB_SEUIL_PRIM) > 0) {
						foreach ($TAB_SEUIL_PRIM as $seuil => $prime) {
							if ($valeur < $seuil) {
								break;
							} else {
								$Pr = $prime;
							}
						}
					}
				}
			}
		}
		return $Pr;
	}
	public function getIdIndicatorByCode($code)
	{
		$id = 0;
		if (isset($code) && !empty($code)) {
			new HdIndicator();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'r.id'
			))->from('Admin\Entity\HdIndicator', 'r')
				->where('r.code = :code')->setParameter('code', $code);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				if ($rs[0]['id'] > 0) {
					$id = $rs[0]['id'];
				}
			}
		}
		return $id;
	}
	public function get_ids_commandes_for_facturation($date_first, $date_last, $isTotalExport)
	{
		$arrayIdsJobs = array();
		$qbj = $this->getEntityManager()->createQueryBuilder();
		$qbj->select('j.idjob')->from('Admin\Entity\Job', 'j');
		$qbj->where('j.isactiveCmd = 1')
			->andWhere('j.idfacture IS NULL')
			->andWhere('j.jobstatusid NOT IN (:ids)')->setParameter('ids', array(7));
		if ($isTotalExport != 1) {
			$qbj->andWhere('j.expeditionprevuedate BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
		}
		$rsJobs = $qbj->getQuery()->getResult();
		if (count($rsJobs) > 0) {
			foreach ($rsJobs as $Rj) {
				$arrayIdsJobs[] = $Rj['idjob'];
			}
		}
		return $arrayIdsJobs;
	}
	public function get_commandes_for_facturation($date_first, $date_last, $admin_tools)
	{
		//error_log('$date_first == > '.$date_first.'$date_flast == > '.$date_last);

		$tab = array();
		$date = new \DateTime($date_first);
		$NB_CMD = $MONTANT_CMD = $MONTANT_PA = $CA_MYHD = 0;

		//Comparer les date expédition
		$arrayIdsJobs = array();
		$qbj = $this->getEntityManager()->createQueryBuilder();
		$qbj->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricefournisseur) as PA',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j');
		$qbj->where('j.isactiveCmd = 1')
			->andWhere('j.idfacture IS NULL')
			->andWhere('j.jobstatusid NOT IN (:ids)')->setParameter('ids', array(7))
			//->andWhere ( 'j.batdate IS NOT NULL' )
			->andWhere('j.expeditionprevuedate BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);

		$rsJobs = $qbj->getQuery()->getResult();

		if (count($rsJobs) > 0) {
			$NB_CMD = $rsJobs[0]['NB'];
			$MONTANT_CMD = ($rsJobs[0]['M'] > 0) ? $rsJobs[0]['M'] : 0;
			$MONTANT_PA = ($rsJobs[0]['PA'] > 0) ? $rsJobs[0]['PA'] : 0;
			$CA_MYHD = ($rsJobs[0]['P_COMMISSION'] > 0) ? $rsJobs[0]['P_COMMISSION'] : 0;
		}
		/*
		if (count ( $rsJobs ) > 0) {
			foreach ( $rsJobs as $Rj ) {
				
				$arrayIdsJobs[]=$Rj['idjob'];
				
				
				$dateExpedition=$admin_tools->getDateExpeditionCommande($Rj['idjob']);
				if ($dateExpedition!=null){
					$df= new \DateTime ( $date_first );
					$dl= new \DateTime ( $date_last );
					if ($dateExpedition>=$df && $dateExpedition<=$dl){
						$arrayIdsJobs[]=$Rj['idjob'];
					}
				}
				
			}
		}*/

		//error_log(print_r($arrayIdsJobs,true));
		/**
		 * NORMAL
		 */
		/*
		if (count ( $arrayIdsJobs ) > 0){
			$qb = $this->getEntityManager ()->createQueryBuilder ();
			$qb->select ( array (
					'COUNT(j.idjob) as NB',
					'SUM(j.price) as M',
					'SUM(j.pricefournisseur) as PA',
					'SUM(j.pricecommission) as P_COMMISSION'
			) )->from ( 'Admin\Entity\Job', 'j' )
			->andWhere ( 'j.idjob IN (:ids)' )->setParameter ( 'ids', $arrayIdsJobs );
			
			$rs = $qb->getQuery ()->getResult ();
			if (count ( $rs ) > 0) {
				$NB_CMD=$rs [0] ['NB'];
				$MONTANT_CMD= ($rs [0] ['M'] > 0) ? $rs [0] ['M'] : 0;
				$MONTANT_PA= ($rs [0] ['PA'] > 0) ? $rs [0] ['PA'] : 0;
				$CA_MYHD= ($rs [0] ['P_COMMISSION'] > 0) ? $rs [0] ['P_COMMISSION'] : 0;
			}
		}*/

		$tab['NB_CMDS'] = $NB_CMD;
		$tab['TOTAL_PV'] = $MONTANT_CMD;
		$tab['TOTAL_PA'] = $MONTANT_PA;
		$tab['TOTAL_CA_MYHD'] = $CA_MYHD;

		return $tab;
	}

	public function get_commandes_stats_by_team($idTeam, $date_first, $date_last, $type, $isCmdWtp = 0, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if ($idTeam > 0) {

			new HdRepresentativeTeam();
			$tabCodes = $this->getCodeRepsByTeam($idTeam);

			// new HdQuote();
			$NB_CMD = $MONTANT_CMD = $CA_MYHD = $CA_MYHD_FACTURATION = $NB_RDV = $NB_CALL = $NB_DEVIS = $CA_LNF_FACTURATION = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(j.idjob) as NB',
				'SUM(j.price) as M',
				'SUM(j.pricecommission) as P_COMMISSION'
			))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('j.isMyhdcommande = 1')
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.jobstatusid != 7')
				->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

			if ($isCmdWtp == 1) {
				$qb->andWhere('j.webtoeasily = 1');
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CMD = $rs[0]['NB'];
				$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
			}

			//Ca myhd facturation
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
				->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('j.isMyhdcommande = 1')
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.jobstatusid = 3')
				->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			$rsf = $qb->getQuery()->getResult();
			if (count($rsf) > 0) {
				$CA_MYHD_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
			}


			// Commission job
			$tab['NB_CMD'] = $NB_CMD;
			$tab['M_CMD'] = $MONTANT_CMD;
			$tab['CA_MYHD'] = $CA_MYHD;
			$tab['CA_MYHD_FACTURATION'] = $CA_MYHD_FACTURATION;

			if ($type == 1) {
			} else if ($type == 2) {
			} else if ($type == 3) {
			}
		}

		return $tab;
	}
	public function get_stats_wtp_commandes_by_team($idTeam, $date_first, $date_last, $idCurrency)
	{
		$tab = array();
		if ($idTeam > 0) {

			$tabCodes = $this->getCodeRepsByTeam($idTeam);

			$date = new \DateTime($date_first);
			$NB_CMD = $MONTANT_CMD = $CA_MYHD = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(j.idjob) as NB',
				'SUM(j.price) as M',
				'SUM(j.pricecommission) as P_COMMISSION'
			))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('j.webtoeasily = 1')
				->andWhere('j.jobstatusid != 7') // Commande annulée
				->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CMD = $rs[0]['NB'];
				$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
			}
		}
		// Commission job
		$tab['NB_CMD'] = $NB_CMD;
		$tab['M_CMD'] = $MONTANT_CMD;
		$tab['CA_MYHD'] = $CA_MYHD;

		return $tab;
	}
	public function getCodeRepsByTeam($idTeam)
	{
		$tabCodes = $idsReps = array();
		if ($idTeam > 0) {
			//new HdRepresentativeTeam();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idrepresentative'
			))->from('Admin\Entity\HdRepresentativeTeam', 'c')
				->where('c.idteam = :idteam')->setParameter('idteam', $idTeam);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $row) {
					$idsReps[] = $row['idrepresentative'];
				}
			}
			if (count($idsReps) > 0) {
				new Representative();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'c.representativecode'
				))->from('Admin\Entity\Representative', 'c')
					->where('c.idrepresentative IN (:ids)')->setParameter('ids', $idsReps)
					// ->andWhere('c.representativeactive = 1')
				;
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					foreach ($rs as $row) {
						$tabCodes[] = $row['representativecode'];
					}
				}
			}
		}
		return $tabCodes;
	}
	public function getIdsRepsByTeam($idTeam)
	{
		$idsReps = array();
		if ($idTeam > 0) {
			//new HdRepresentativeTeam();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'c.idrepresentative'
			))->from('Admin\Entity\HdRepresentativeTeam', 'c')
				->where('c.idteam = :idteam')->setParameter('idteam', $idTeam);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $row) {
					$idsReps[] = $row['idrepresentative'];
				}
			}
		}
		return $idsReps;
	}
	public function get_devis_stats_by_team($idTeam, $date_first, $date_last, $type, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if ($idTeam > 0) {
			$tabCodes = $this->getCodeRepsByTeam($idTeam);
			$date = new \DateTime($date_first);
			/**
			 * Je récupère tous les events du devis de type TRANSMISSION_DEVIS between two date
			 */
			new HdEvents();
			$IDS_DEVIS = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'e.iddevis'
			))->from('Admin\Entity\HdEvents', 'e')
				->where('e.typeevent = :typeevent')->setParameter('typeevent', 'TRANSMISSION_DEVIS')
				->andWhere('e.dateevent BETWEEN :first AND :last')->setParameter('first', $date_first)
				->setParameter('last', $date_last)
				->groupBy('e.iddevis');
			$rsEvents = $qb->getQuery()->getResult();
			if (count($rsEvents) > 0) {
				foreach ($rsEvents as $id) {
					$IDS_DEVIS[] = $id;
				}
			}
			// Récupérer les events par ordre asc pour chaque id devis
			$IDS_DEVIS_FOR_STATS = array();
			if (count($IDS_DEVIS) > 0) {
				foreach ($IDS_DEVIS as $T) {
					$idDevis = $T['iddevis'];
					if ($idDevis > 0) {
						$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
						if (in_array($q->getCommercialcode(), $tabCodes)) {
							$qb = $this->getEntityManager()->createQueryBuilder();
							$qb->select('e')->from('Admin\Entity\HdEvents', 'e')->where('e.typeevent = :typeevent')->setParameter('typeevent', 'TRANSMISSION_DEVIS')->andWhere('e.iddevis = :iddevis')->setParameter('iddevis', $idDevis)->orderBy('e.dateevent', 'ASC');
							$rsEvs = $qb->getQuery()->getResult();
							if (count($rsEvs) > 0) {
								$e = $rsEvs[0];
								if ($e != null) {
									// $e=new HdEvents();
									if ($e->getDateevent() >= new \DateTime($date_first) && $e->getDateevent() < new \DateTime($date_last)) {
										$IDS_DEVIS_FOR_STATS[] = $idDevis;
									}
								}
							}
						}
					}
				}
			}

			// new HdQuote();
			// error_log(print_r($IDS_DEVIS_FOR_STATS,true));
			$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
			if (count($IDS_DEVIS_FOR_STATS) > 0) {
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array(
					'COUNT(q.id) as NB',
					'SUM(q.prixpropose) as M'
				))->from('Admin\Entity\HdQuote', 'q')
					->where('q.id IN (:IDS)')->setParameter('IDS', $IDS_DEVIS_FOR_STATS)
					->andWhere('q.quotestatus != :quotestatus')->setParameter('quotestatus', 'Annulé')
					->andWhere('q.currencyId = :currencyId')->setParameter('currencyId', $idCurrency);
				$rs = $qb->getQuery()->getResult();
				if (count($rs) > 0) {
					$NB_DEVIS = $rs[0]['NB'];
					$MONTANT_DEVIS = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				}
				// 2 Calculer le prix commission
				foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
					$prixCommission = 0;
					if ($idSupplier > 0) {
						$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
						if ($conf != null) {
							$data = array(
								'PV' => $q->getPrixpropose(),
								'PA' => $q->getPrixfournisseur(),
								'PAO' => $q->getPrixpao(),
								'TxPVtot' => $conf['TxPVtot'],
								'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
								'TxPA' => $conf['TxPA'],
								'TxMgtot' => $conf['TxMgtot'],
								'TxMghorsPAO' => $conf['TxMghorsPAO'],
								'Fixe' => $conf['Fixe']
							);
							$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
							$CA_MYHD += $prixCommission;
						}
					}
				}
			}

			$tab['NB_DEVIS'] = $NB_DEVIS;
			$tab['M_DEVIS'] = $MONTANT_DEVIS;
			$tab['CA_MYHD'] = $CA_MYHD;
		}

		return $tab;
	}

	public function get_devis_stats_by_team_encours($idTeam, $date_first, $date_last, $type, $idCurrency)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if ($idTeam > 0) {

			new HdRepresentativeTeam();
			$tabCodes = $this->getCodeRepsByTeam($idTeam);

			// new HdQuote();
			$NB_DEVIS = $MONTANT_DEVIS = $CA_MYHD = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(q.id) as NB',
				'SUM(q.prixpropose) as M'
			))->from('Admin\Entity\HdQuote', 'q')
				->where('q.commercialcode IN(:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Transmis')
				->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('q.currencyId = :currencyId')->setParameter('currencyId', $idCurrency);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_DEVIS = $rs[0]['NB'];
				$MONTANT_DEVIS = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			}

			// Commission job
			$IDS_DEVIS_FOR_STATS = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'q.id'
			))->from('Admin\Entity\HdQuote', 'q')
				->where('q.commercialcode IN(:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('q.quotestatus = :quotestatus')->setParameter('quotestatus', 'Transmis')
				->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)
				->setParameter('last', $date_last)
				->andWhere('q.currencyId = :currencyId')->setParameter('currencyId', $idCurrency);
			$rsq = $qb->getQuery()->getResult();
			if (count($rsq) > 0) {
				foreach ($rsq as $id) {
					$IDS_DEVIS_FOR_STATS[] = $id;
				}
			}


			if (count($IDS_DEVIS_FOR_STATS) > 0) {
				// 2 Calculer le prix commission
				foreach ($IDS_DEVIS_FOR_STATS as $idDevis) {
					$q = $this->getEntityManager()->find('Admin\Entity\HdQuote', $idDevis);
					$idSupplier = (null != $q->getIdfksupplier()) ? $q->getIdfksupplier()->getId() : 0;
					$prixCommission = 0;
					if ($idSupplier > 0) {
						$conf = $this->getConfigsCommissionSupplierForStats($idSupplier);
						if ($conf != null) {
							$data = array(
								'PV' => $q->getPrixpropose(),
								'PA' => $q->getPrixfournisseur(),
								'PAO' => $q->getPrixpao(),
								'TxPVtot' => $conf['TxPVtot'],
								'TxPVhorsPAO' => $conf['TxPVhorsPAO'],
								'TxPA' => $conf['TxPA'],
								'TxMgtot' => $conf['TxMgtot'],
								'TxMghorsPAO' => $conf['TxMghorsPAO'],
								'Fixe' => $conf['Fixe']
							);
							$prixCommission = $admin_tools->CALCULATE_PRIX_COMMISSION($data);
							$CA_MYHD += $prixCommission;
						}
					}
				}
			}

			$tab['NB_DEVIS'] = $NB_DEVIS;
			$tab['M_DEVIS'] = $MONTANT_DEVIS;
			$tab['CA_MYHD'] = $CA_MYHD;
		}

		return $tab;
	}
	public function get_camyhd_amchart_team($date_first, $date_last, $code, $idCurrency)
	{
		$tab = array();
		$date = new \DateTime($date_first);
		$NB_CMD_DIRECTION = $MONTANT_CMD_DIRECTION = $CA_MYHD_DIRECTION = $NB_CMD_TEAM = $MONTANT_CMD_TEAM  = $CA_MYHD_TEAM  = 0;

		//Ca direction + Ca equipe commerciale
		$tabCodesComDirection = array(6, 61);
		$tabCodesEquipesCom = array();
		//new Representative();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'c.representativecode'
		))->from('Admin\Entity\Representative', 'c')
			->where('c.representativecode NOT IN (:codesDirection)')->setParameter('codesDirection', $tabCodesComDirection);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $row) {
				$tabCodesEquipesCom[] = $row['representativecode'];
			}
		}
		/**
		 * 1 - stats directions
		 */
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j')
			->where('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid != 7')
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.commercialcode IN (:commercialcodesDirection)')->setParameter('commercialcodesDirection', $tabCodesComDirection)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB_CMD_DIRECTION = $rs[0]['NB'];
			$MONTANT_CMD_DIRECTION = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			$CA_MYHD_DIRECTION = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
		}
		// Commission job
		$tab['NB_CMD_DIRECTION'] = $NB_CMD_DIRECTION;
		$tab['M_CMD_DIRECTION'] = $MONTANT_CMD_DIRECTION;
		$tab['CA_MYHD_DIRECTION'] = $CA_MYHD_DIRECTION;

		/**
		 * 1 - stats équipe commerciale
		 */
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			'COUNT(j.idjob) as NB',
			'SUM(j.price) as M',
			'SUM(j.pricecommission) as P_COMMISSION'
		))->from('Admin\Entity\Job', 'j')
			->where('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid != 7')
			->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.commercialcode IN (:commercialcodesTeam)')->setParameter('commercialcodesTeam', $tabCodesEquipesCom)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			$NB_CMD_TEAM = $rs[0]['NB'];
			$MONTANT_CMD_TEAM = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
			$CA_MYHD_TEAM = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
		}
		// Commission job
		$tab['NB_CMD_TEAM'] = $NB_CMD_TEAM;
		$tab['M_CMD_TEAM'] = $MONTANT_CMD_TEAM;
		$tab['CA_MYHD_TEAM'] = $CA_MYHD_TEAM;


		return $tab;
	}

	public function get_stats_team_commercial($idTeam, $date_first, $date_last, $idCurrency)
	{
		$tab = array();
		$NB_CLIENT_TOTAL = $NB_CLIENT_CMDS = $NB_CMDS = $CA_MYHD = $NB_DEVIS = 0;
		if ($idTeam > 0) {
			$tabCodes = $this->getCodeRepsByTeam($idTeam);
			//NB DE CLIENTS TOTAL
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(c.idcustomer) as NB',
			))->from('Admin\Entity\Customer', 'c')
				->where('c.representative IN (:representatives)')->setParameter('representatives', $tabCodes);
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CLIENT_TOTAL = $rs[0]['NB'];
			}
			//NB CLIENTS AVEC COMMANDES
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'j.idjob',
			))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency)
				->groupBy('j.customerid');

			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CLIENT_CMDS = count($rs);
			}
			//NB COMMANDES ET CAMYHD
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('COUNT(j.idjob) as NB', 'SUM(j.pricecommission) as CAMYHD'))->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
				->andWhere('j.isactiveCmd = 1')->andWhere('j.jobstatusid != 7')
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);

			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$NB_CMDS = $rs[0]['NB'];
				$CA_MYHD = ($rs[0]['CAMYHD'] > 0) ? $rs[0]['CAMYHD'] : 0;
			}
			//NB DE DEVIS
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select('COUNT(q.id) as NB')->from('Admin\Entity\HdQuote', 'q')
				->where('q.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)->andWhere('q.quotestatus IN (:status)')->setParameter('status', array(
					'Transmis',
					'Refusé',
					'Accepté'
				))
				->andWhere('q.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('q.datecreationquote BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}
			$rs = $qb->getQuery()->getResult();
			if (count($rs)) {
				$NB_DEVIS = $rs[0]['NB'];
			}
		}
		$tab = array(
			'NB_CLIENT_TOTAL' => $NB_CLIENT_TOTAL,
			'NB_CLIENT_CMDS' => $NB_CLIENT_CMDS,
			'NB_CMDS' => $NB_CMDS,
			'CA_MYHD' => $CA_MYHD,
			'NB_DEVIS' => $NB_DEVIS,
		);
		return $tab;
	}
	function formatTypesRefusDevis($codeRefus)
	{
		$labelRefus = '';
		new HdTypeRefusQuote();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array(
			't.label'
		))->from('Admin\Entity\HdTypeRefusQuote', 't')
			->andWhere('t.code = :code')->setParameter('code', $codeRefus);
		$results = $qb->getQuery()->getResult();
		if (count($results) > 0) {
			$labelRefus = $results[0]['label'];
		}
		return $labelRefus;
	}
	function getCaFacturation($codeRep, $date_first, $date_last, $idCurrency, $hd="")
	{
		$CA_MYHD_FACTURATION = 0;
		new HdFacture();

		$tabIdsFactures = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('f.id'))
			->from('Admin\Entity\HdFacture', 'f')
			->where('f.datecreation BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('f.montantht > 0');
		//->andWhere('f.idsupplier != 42');//DEV CONNECT;
		if ($hd != '') {
			$qb->andWhere('f.isdevconnect = :hd')->setParameter(':hd', (int) $hd);
		}
		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $f) {
				$tabIdsFactures[] = $f['id'];
			}
		}

		if (count($tabIdsFactures) > 0) {
			new Job();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
				->from('Admin\Entity\Job', 'j')
				->where('j.commercialcode = :commercialcode')->setParameter('commercialcode', $codeRep)
				->andWhere('j.jobstatusid != 7')
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.idfacture IN (:idsFactures)')->setParameter('idsFactures', $tabIdsFactures)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			$rsf = $qb->getQuery()->getResult();
			if (count($rsf) > 0) {
				$CA_MYHD_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
			}
		}
		return $CA_MYHD_FACTURATION;
	}

	// Parmis les sommes de AUTRE COMMRCIAL -> COMMISSIONS HT (commerciaux supprimés ou null)
	function getCaFacturationCommercialNull($date_first, $date_last, $idCurrency, $hd)
	{
		$CA_MYHD_FACTURATION = 0;
		new HdFacture();

		$tabIdsFactures = array();
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('f.id'))
			->from('Admin\Entity\HdFacture', 'f')
			->where('f.datecreation BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('f.montantht > 0');
		
		if ($hd != '') {
			$qb->andWhere('f.isdevconnect = :hd')->setParameter(':hd', (int) $hd);
		}

		$rs = $qb->getQuery()->getResult();
		if (count($rs) > 0) {
			foreach ($rs as $f) {
				$tabIdsFactures[] = $f['id'];
			}
		}

		if (count($tabIdsFactures) > 0) {
			new Job();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
				->from('Admin\Entity\Job', 'j')
				// ->where('j.commercialcode = :commercialcode' )->setParameter('commercialcode', $codeRep )
				->where('not exists (select r.idrepresentative from Admin\Entity\Representative r where r.representativecode = j.commercialcode)')
				->andWhere('j.jobstatusid != 7')
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.idfacture IN (:idsFactures)')->setParameter('idsFactures', $tabIdsFactures)
				->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
			$rsf = $qb->getQuery()->getResult();
			if (count($rsf) > 0) {
				$CA_MYHD_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
			}
		}
		return $CA_MYHD_FACTURATION;
	}

	function getCaFacturationColumn($teams, $date_first, $date_last, $isDhFacture, $hd)
	{
		$facturation_ht_tab = array(
			"teams" => array(),
			"autre" => 0,
			"cumule" => 0,
		);

		$teams_list = array_map(function ($t) {
			return $t->getId();
		}, $teams);

		$total_facture_commerciaux = 0;

		/* Factures avec >=1 job(s) chacun */
		foreach ($teams_list as $id_team) {
			$facturation_ht_tab["teams"][$id_team] = 0;
			$sql = " SELECT f.id, f.montantHT AS montantht, x.nbjobs AS jobs_nb, j.priceCommission AS commissions, j.Commercialcode AS Commercialcode_2, x.nbjobs, f.numFacture"
				. " FROM hd_facture f"
				. " LEFT JOIN job j ON (f.id = j.idFacture)"
				. " LEFT JOIN (select f.id, count(j.idJob) as nbjobs from hd_facture f left join job j on j.idFacture = f.id group by f.id) x on f.id = x.id"
				. " WHERE (f.dateCreation BETWEEN '{$date_first}' AND '{$date_last}')"
				. " AND f.isMontantDH = {$isDhFacture} "
				. " AND j.Commercialcode in (select r.representativecode from representative r inner join hd_representative_team rt on rt.idRepresentative = r.idRepresentative and rt.idTeam = {$id_team}) "
				. ($hd != "" ? " AND f.isDevConnect = {$hd}" : "")
				. " ORDER BY `f`.`id` ASC";

			$factures_withjobs = $this->getEntityManager()->getConnection()->executeQuery($sql)->fetchAll();

			foreach ($factures_withjobs as $fact) {
				if ($fact['jobs_nb'] == 1) {
					$facturation_ht_tab["teams"][$id_team] += $fact['montantht'];
					$total_facture_commerciaux += $fact['montantht'];
				} else {
					$facturation_ht_tab["teams"][$id_team] += $fact['commissions'];
					$total_facture_commerciaux += $fact['commissions'];
				}
			}
		}

		/* Cumule global */
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('SUM(f.montantht) AS somme_fact'))
			->from('Admin\Entity\HdFacture', 'f')
			->where('f.datecreation BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('f.ismontantdh = :ismontantdh')
			->setParameter(':ismontantdh', $isDhFacture);

		if ($hd != '') {
			$qb->andWhere('f.isdevconnect = :hd')->setParameter(':hd', (int) $hd);
		}

		$facturation_ht_tab["cumule"] += (float) $qb->getQuery()->getResult()[0]["somme_fact"];
		$facturation_ht_tab["autre"] = $facturation_ht_tab["cumule"] - $total_facture_commerciaux;

		return $facturation_ht_tab;
	}

	function getCaFacturationHT($repCode, $date_first, $date_last, $isDhFacture, $hd)
	{
		/* CA FACTURATION HT : pour chaque commercial */
		$factures = 0;

		$sql = " SELECT f.id, f.montantHT AS montantht, x.nbjobs AS jobs_nb, j.priceCommission AS commissions, j.Commercialcode AS Commercialcode_2, x.nbjobs, f.numFacture"
			. " FROM hd_facture f"
			. " LEFT JOIN job j ON (f.id = j.idFacture)"
			. " LEFT JOIN (select f.id, count(j.idJob) as nbjobs from hd_facture f left join job j on j.idFacture = f.id group by f.id) x on f.id = x.id"
			. " WHERE (f.dateCreation BETWEEN '{$date_first}' AND '{$date_last}')"
			. " AND f.isMontantDH = {$isDhFacture} "
			. " AND j.Commercialcode = {$repCode}"
			. ($hd != "" ? " AND f.isDevConnect = {$hd}" : "")
			. " ORDER BY `f`.`id` ASC";

		$factures_withjobs = $this->getEntityManager()->getConnection()->executeQuery($sql)->fetchAll();

		foreach ($factures_withjobs as $fact) {
			if ($fact['jobs_nb'] == 1) {
				$factures += $fact['montantht'];
			} else {
				$factures += $fact['commissions'];
			}
		}

		return $factures;
	}

	public function get_stats_facturation_by_team($idTeam, $date_first, $date_last, $idCurrency, $hd)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if ($idTeam > 0) {
			$tabCodes = $this->getCodeRepsByTeam($idTeam);

			$CA_MYHD_FACTURATION = $LNF = 0;

			$LNF = $this->getCaLNF($tabCodes, $date_first, $date_last, $idCurrency);

			$tabIdsFactures = array();
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('f.id'))
				->from('Admin\Entity\HdFacture', 'f')
				->where('f.datecreation BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
				->andWhere('f.montantht > 0');

			if ($hd != '') {
				$qb->andWhere('f.isdevconnect = :hd')->setParameter(':hd', (int) $hd);
			}
			//->andWhere('f.idsupplier != 42');//DEV CONNECT
			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				foreach ($rs as $f) {
					$tabIdsFactures[] = $f['id'];
				}
			}

			//$tabIdsFactures[0]=171;
			if (count($tabIdsFactures) > 0) {
				new Job();
				$qb = $this->getEntityManager()->createQueryBuilder();
				$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
					->from('Admin\Entity\Job', 'j')
					->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $tabCodes)
					->andWhere('j.jobstatusid != 7')
					->andWhere('j.isactiveCmd = 1')
					->andWhere('j.idfacture IN (:idsFactures)')->setParameter('idsFactures', $tabIdsFactures)
					->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
				$rsf = $qb->getQuery()->getResult();
				if (count($rsf) > 0) {
					$CA_MYHD_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
				}
			}

			$tab['CA_FACT_HT'] = $CA_MYHD_FACTURATION;
			$tab['LNF'] = $LNF;
		}

		return $tab;
	}
	public function getCaLNF($arrayCode, $date_first, $date_last, $idCurrency)
	{
		//error_log(print_r($arrayCode,true));
		$CA_LNF_FACTURATION = 0;
		$qb = $this->getEntityManager()->createQueryBuilder();
		$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
			->from('Admin\Entity\Job', 'j')->where('j.commercialcode IN (:commercialcodes)')->setParameter('commercialcodes', $arrayCode)
			->andWhere('j.idfacture IS NULL')
			->andWhere('j.isactiveCmd = 1')
			->andWhere('j.jobstatusid = 4') //Expédie
			->andWhere('j.deliverydate BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last)
			->andWhere('j.currencyId = :idCurrency')->setParameter('idCurrency', $idCurrency);
		$rsf = $qb->getQuery()->getResult();
		if (count($rsf) > 0) {
			$CA_LNF_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
		}
		return $CA_LNF_FACTURATION;
	}
	/**
	 * Statistiques par clients
	 * @param unknown $idClient
	 */
	public function get_commandes_stats_by_client($idClient, $date_first, $date_last)
	{
		$tab = array();
		$admin_tools = new AdminTools();
		if ($idClient > 0) {
			new Job();
			$NB_CMD = $MONTANT_CMD = $CA_MYHD = $CA_MYHD_FACTURATION = $NB_RDV = $NB_CALL = $NB_DEVIS = $CA_LNF_FACTURATION = 0;
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array(
				'COUNT(j.idjob) as NB',
				'SUM(j.price) as M',
				'SUM(j.pricecommission) as P_COMMISSION'
			))->from('Admin\Entity\Job', 'j')
				->where('j.customerid = :customerid')->setParameter('customerid', $idClient)
				//->andWhere ( 'j.isMyhdcommande = 1' )
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.jobstatusid != 7');

			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rs = $qb->getQuery()->getResult();
			if (count($rs) > 0) {
				$NB_CMD = $rs[0]['NB'];
				$MONTANT_CMD = ($rs[0]['M'] > 0) ? $rs[0]['M'] : 0;
				$CA_MYHD = ($rs[0]['P_COMMISSION'] > 0) ? $rs[0]['P_COMMISSION'] : 0;
			}

			//Ca myhd facturation
			$qb = $this->getEntityManager()->createQueryBuilder();
			$qb->select(array('SUM(j.pricecommission) as P_COMMISSION'))
				->from('Admin\Entity\Job', 'j')
				->where('j.customerid = :customerid')->setParameter('customerid', $idClient)
				//->andWhere ( 'j.isMyhdcommande = 1' )
				->andWhere('j.isactiveCmd = 1')
				->andWhere('j.jobstatusid = 3');

			if (isset($date_first) && isset($date_last)) {
				$qb->andWhere('j.date BETWEEN :first AND :last')->setParameter('first', $date_first)->setParameter('last', $date_last);
			}

			$rsf = $qb->getQuery()->getResult();
			if (count($rsf) > 0) {
				$CA_MYHD_FACTURATION = ($rsf[0]['P_COMMISSION'] > 0) ? $rsf[0]['P_COMMISSION'] : 0;
			}


			// Commission job
			$tab['NB_CMD'] = $NB_CMD;
			$tab['M_CMD'] = $MONTANT_CMD;
			$tab['CA_MYHD'] = $CA_MYHD;
			$tab['CA_MYHD_FACTURATION'] = $CA_MYHD_FACTURATION;
		}

		return $tab;
	}
}

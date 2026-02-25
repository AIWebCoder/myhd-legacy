<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Tracking
 *
 * @ORM\Table(name="tracking")
 * @ORM\Entity
 */
class Tracking
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="idJob", type="bigint", nullable=true)
     */
    private $idjob;

    /**
     * @var string
     *
     * @ORM\Column(name="transporteur", type="string", length=45, nullable=true)
     */
    private $transporteur;

    /**
     * @var integer
     *
     * @ORM\Column(name="identifiant", type="integer", nullable=true)
     */
    private $identifiant;

    /**
     * @var string
     *
     * @ORM\Column(name="statut", type="string", length=45, nullable=true)
     */
    private $statut;

    /**
     * @var integer
     *
     * @ORM\Column(name="colis", type="integer", nullable=true)
     */
    private $colis;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateExport", type="datetime", nullable=true)
     */
    private $dateexport;

    /**
     * @var string
     *
     * @ORM\Column(name="trackid", type="string", length=45, nullable=true)
     */
    private $trackid;

    /**
     * @var integer
     *
     * @ORM\Column(name="numInternational", type="integer", nullable=true)
     */
    private $numinternational;

    /**
     * @var integer
     *
     * @ORM\Column(name="numProduit", type="integer", nullable=true)
     */
    private $numproduit;

    /**
     * @var string
     *
     * @ORM\Column(name="codeProduit", type="string", length=45, nullable=true)
     */
    private $codeproduit;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantieme", type="integer", nullable=true)
     */
    private $quantieme;

    /**
     * @var integer
     *
     * @ORM\Column(name="totalColis", type="integer", nullable=true)
     */
    private $totalcolis;

    /**
     * @var string
     *
     * @ORM\Column(name="poids", type="string", length=45, nullable=true)
     */
    private $poids;

    /**
     * @var string
     *
     * @ORM\Column(name="note", type="text", length=65535, nullable=true)
     */
    private $note;

    /**
     * @var string
     *
     * @ORM\Column(name="chargeur", type="string", length=45, nullable=true)
     */
    private $chargeur;

    /**
     * @var string
     *
     * @ORM\Column(name="chargeurSecondaire", type="string", length=45, nullable=true)
     */
    private $chargeursecondaire;

    /**
     * @var string
     *
     * @ORM\Column(name="systeme", type="string", length=45, nullable=true)
     */
    private $systeme;

    /**
     * @var string
     *
     * @ORM\Column(name="codeUtilisateur", type="string", length=45, nullable=true)
     */
    private $codeutilisateur;

    /**
     * @var string
     *
     * @ORM\Column(name="nomUtilisateur", type="string", length=45, nullable=true)
     */
    private $nomutilisateur;

    /**
     * @var string
     *
     * @ORM\Column(name="ref1", type="string", length=255, nullable=true)
     */
    private $ref1;

    /**
     * @var string
     *
     * @ORM\Column(name="ref2", type="string", length=255, nullable=true)
     */
    private $ref2;

    /**
     * @var string
     *
     * @ORM\Column(name="refDestinataire", type="string", length=45, nullable=true)
     */
    private $refdestinataire;

    /**
     * @var string
     *
     * @ORM\Column(name="raisonSocial", type="string", length=255, nullable=true)
     */
    private $raisonsocial;

    /**
     * @var string
     *
     * @ORM\Column(name="nomContact", type="string", length=255, nullable=true)
     */
    private $nomcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="telContact", type="string", length=255, nullable=true)
     */
    private $telcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="mobileContact", type="string", length=255, nullable=true)
     */
    private $mobilecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContact", type="string", length=255, nullable=true)
     */
    private $emailcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse1", type="string", length=255, nullable=true)
     */
    private $adresse1;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse2", type="string", length=255, nullable=true)
     */
    private $adresse2;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse3", type="string", length=255, nullable=true)
     */
    private $adresse3;

    /**
     * @var string
     *
     * @ORM\Column(name="zipCode", type="string", length=45, nullable=true)
     */
    private $zipcode;

    /**
     * @var string
     *
     * @ORM\Column(name="ville", type="string", length=45, nullable=true)
     */
    private $ville;

    /**
     * @var string
     *
     * @ORM\Column(name="codePays", type="string", length=45, nullable=true)
     */
    private $codepays;

    /**
     * @var string
     *
     * @ORM\Column(name="urlTracking", type="text", length=65535, nullable=true)
     */
    private $urltracking;

    /**
     * @var string
     *
     * @ORM\Column(name="refOption1", type="string", length=45, nullable=true)
     */
    private $refoption1;

    /**
     * @var string
     *
     * @ORM\Column(name="refOption2", type="string", length=45, nullable=true)
     */
    private $refoption2;

    /**
     * @var string
     *
     * @ORM\Column(name="refRelais", type="string", length=255, nullable=true)
     */
    private $refrelais;

    /**
     * @var string
     *
     * @ORM\Column(name="nomRelais", type="string", length=255, nullable=true)
     */
    private $nomrelais;

    /**
     * @var string
     *
     * @ORM\Column(name="adresseRelais1", type="string", length=255, nullable=true)
     */
    private $adresserelais1;

    /**
     * @var string
     *
     * @ORM\Column(name="adresseRelais2", type="string", length=255, nullable=true)
     */
    private $adresserelais2;

    /**
     * @var string
     *
     * @ORM\Column(name="adresseRelais3", type="string", length=255, nullable=true)
     */
    private $adresserelais3;

    /**
     * @var string
     *
     * @ORM\Column(name="zipCodeRelais", type="string", length=45, nullable=true)
     */
    private $zipcoderelais;

    /**
     * @var string
     *
     * @ORM\Column(name="villeRelais", type="string", length=255, nullable=true)
     */
    private $villerelais;

    /**
     * @var string
     *
     * @ORM\Column(name="codePaysRelais", type="string", length=45, nullable=true)
     */
    private $codepaysrelais;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set idjob
     *
     * @param integer $idjob
     *
     * @return Tracking
     */
    public function setIdjob($idjob)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return integer
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set transporteur
     *
     * @param string $transporteur
     *
     * @return Tracking
     */
    public function setTransporteur($transporteur)
    {
        $this->transporteur = $transporteur;

        return $this;
    }

    /**
     * Get transporteur
     *
     * @return string
     */
    public function getTransporteur()
    {
        return $this->transporteur;
    }

    /**
     * Set identifiant
     *
     * @param integer $identifiant
     *
     * @return Tracking
     */
    public function setIdentifiant($identifiant)
    {
        $this->identifiant = $identifiant;

        return $this;
    }

    /**
     * Get identifiant
     *
     * @return integer
     */
    public function getIdentifiant()
    {
        return $this->identifiant;
    }

    /**
     * Set statut
     *
     * @param string $statut
     *
     * @return Tracking
     */
    public function setStatut($statut)
    {
        $this->statut = $statut;

        return $this;
    }

    /**
     * Get statut
     *
     * @return string
     */
    public function getStatut()
    {
        return $this->statut;
    }

    /**
     * Set colis
     *
     * @param integer $colis
     *
     * @return Tracking
     */
    public function setColis($colis)
    {
        $this->colis = $colis;

        return $this;
    }

    /**
     * Get colis
     *
     * @return integer
     */
    public function getColis()
    {
        return $this->colis;
    }

    /**
     * Set dateexport
     *
     * @param \DateTime $dateexport
     *
     * @return Tracking
     */
    public function setDateexport($dateexport)
    {
        $this->dateexport = $dateexport;

        return $this;
    }

    /**
     * Get dateexport
     *
     * @return \DateTime
     */
    public function getDateexport()
    {
        return $this->dateexport;
    }

    /**
     * Set trackid
     *
     * @param string $trackid
     *
     * @return Tracking
     */
    public function setTrackid($trackid)
    {
        $this->trackid = $trackid;

        return $this;
    }

    /**
     * Get trackid
     *
     * @return string
     */
    public function getTrackid()
    {
        return $this->trackid;
    }

    /**
     * Set numinternational
     *
     * @param integer $numinternational
     *
     * @return Tracking
     */
    public function setNuminternational($numinternational)
    {
        $this->numinternational = $numinternational;

        return $this;
    }

    /**
     * Get numinternational
     *
     * @return integer
     */
    public function getNuminternational()
    {
        return $this->numinternational;
    }

    /**
     * Set numproduit
     *
     * @param integer $numproduit
     *
     * @return Tracking
     */
    public function setNumproduit($numproduit)
    {
        $this->numproduit = $numproduit;

        return $this;
    }

    /**
     * Get numproduit
     *
     * @return integer
     */
    public function getNumproduit()
    {
        return $this->numproduit;
    }

    /**
     * Set codeproduit
     *
     * @param string $codeproduit
     *
     * @return Tracking
     */
    public function setCodeproduit($codeproduit)
    {
        $this->codeproduit = $codeproduit;

        return $this;
    }

    /**
     * Get codeproduit
     *
     * @return string
     */
    public function getCodeproduit()
    {
        return $this->codeproduit;
    }

    /**
     * Set quantieme
     *
     * @param integer $quantieme
     *
     * @return Tracking
     */
    public function setQuantieme($quantieme)
    {
        $this->quantieme = $quantieme;

        return $this;
    }

    /**
     * Get quantieme
     *
     * @return integer
     */
    public function getQuantieme()
    {
        return $this->quantieme;
    }

    /**
     * Set totalcolis
     *
     * @param integer $totalcolis
     *
     * @return Tracking
     */
    public function setTotalcolis($totalcolis)
    {
        $this->totalcolis = $totalcolis;

        return $this;
    }

    /**
     * Get totalcolis
     *
     * @return integer
     */
    public function getTotalcolis()
    {
        return $this->totalcolis;
    }

    /**
     * Set poids
     *
     * @param string $poids
     *
     * @return Tracking
     */
    public function setPoids($poids)
    {
        $this->poids = $poids;

        return $this;
    }

    /**
     * Get poids
     *
     * @return string
     */
    public function getPoids()
    {
        return $this->poids;
    }

    /**
     * Set note
     *
     * @param string $note
     *
     * @return Tracking
     */
    public function setNote($note)
    {
        $this->note = $note;

        return $this;
    }

    /**
     * Get note
     *
     * @return string
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * Set chargeur
     *
     * @param string $chargeur
     *
     * @return Tracking
     */
    public function setChargeur($chargeur)
    {
        $this->chargeur = $chargeur;

        return $this;
    }

    /**
     * Get chargeur
     *
     * @return string
     */
    public function getChargeur()
    {
        return $this->chargeur;
    }

    /**
     * Set chargeursecondaire
     *
     * @param string $chargeursecondaire
     *
     * @return Tracking
     */
    public function setChargeursecondaire($chargeursecondaire)
    {
        $this->chargeursecondaire = $chargeursecondaire;

        return $this;
    }

    /**
     * Get chargeursecondaire
     *
     * @return string
     */
    public function getChargeursecondaire()
    {
        return $this->chargeursecondaire;
    }

    /**
     * Set systeme
     *
     * @param string $systeme
     *
     * @return Tracking
     */
    public function setSysteme($systeme)
    {
        $this->systeme = $systeme;

        return $this;
    }

    /**
     * Get systeme
     *
     * @return string
     */
    public function getSysteme()
    {
        return $this->systeme;
    }

    /**
     * Set codeutilisateur
     *
     * @param string $codeutilisateur
     *
     * @return Tracking
     */
    public function setCodeutilisateur($codeutilisateur)
    {
        $this->codeutilisateur = $codeutilisateur;

        return $this;
    }

    /**
     * Get codeutilisateur
     *
     * @return string
     */
    public function getCodeutilisateur()
    {
        return $this->codeutilisateur;
    }

    /**
     * Set nomutilisateur
     *
     * @param string $nomutilisateur
     *
     * @return Tracking
     */
    public function setNomutilisateur($nomutilisateur)
    {
        $this->nomutilisateur = $nomutilisateur;

        return $this;
    }

    /**
     * Get nomutilisateur
     *
     * @return string
     */
    public function getNomutilisateur()
    {
        return $this->nomutilisateur;
    }

    /**
     * Set ref1
     *
     * @param string $ref1
     *
     * @return Tracking
     */
    public function setRef1($ref1)
    {
        $this->ref1 = $ref1;

        return $this;
    }

    /**
     * Get ref1
     *
     * @return string
     */
    public function getRef1()
    {
        return $this->ref1;
    }

    /**
     * Set ref2
     *
     * @param string $ref2
     *
     * @return Tracking
     */
    public function setRef2($ref2)
    {
        $this->ref2 = $ref2;

        return $this;
    }

    /**
     * Get ref2
     *
     * @return string
     */
    public function getRef2()
    {
        return $this->ref2;
    }

    /**
     * Set refdestinataire
     *
     * @param string $refdestinataire
     *
     * @return Tracking
     */
    public function setRefdestinataire($refdestinataire)
    {
        $this->refdestinataire = $refdestinataire;

        return $this;
    }

    /**
     * Get refdestinataire
     *
     * @return string
     */
    public function getRefdestinataire()
    {
        return $this->refdestinataire;
    }

    /**
     * Set raisonsocial
     *
     * @param string $raisonsocial
     *
     * @return Tracking
     */
    public function setRaisonsocial($raisonsocial)
    {
        $this->raisonsocial = $raisonsocial;

        return $this;
    }

    /**
     * Get raisonsocial
     *
     * @return string
     */
    public function getRaisonsocial()
    {
        return $this->raisonsocial;
    }

    /**
     * Set nomcontact
     *
     * @param string $nomcontact
     *
     * @return Tracking
     */
    public function setNomcontact($nomcontact)
    {
        $this->nomcontact = $nomcontact;

        return $this;
    }

    /**
     * Get nomcontact
     *
     * @return string
     */
    public function getNomcontact()
    {
        return $this->nomcontact;
    }

    /**
     * Set telcontact
     *
     * @param string $telcontact
     *
     * @return Tracking
     */
    public function setTelcontact($telcontact)
    {
        $this->telcontact = $telcontact;

        return $this;
    }

    /**
     * Get telcontact
     *
     * @return string
     */
    public function getTelcontact()
    {
        return $this->telcontact;
    }

    /**
     * Set mobilecontact
     *
     * @param string $mobilecontact
     *
     * @return Tracking
     */
    public function setMobilecontact($mobilecontact)
    {
        $this->mobilecontact = $mobilecontact;

        return $this;
    }

    /**
     * Get mobilecontact
     *
     * @return string
     */
    public function getMobilecontact()
    {
        return $this->mobilecontact;
    }

    /**
     * Set emailcontact
     *
     * @param string $emailcontact
     *
     * @return Tracking
     */
    public function setEmailcontact($emailcontact)
    {
        $this->emailcontact = $emailcontact;

        return $this;
    }

    /**
     * Get emailcontact
     *
     * @return string
     */
    public function getEmailcontact()
    {
        return $this->emailcontact;
    }

    /**
     * Set adresse1
     *
     * @param string $adresse1
     *
     * @return Tracking
     */
    public function setAdresse1($adresse1)
    {
        $this->adresse1 = $adresse1;

        return $this;
    }

    /**
     * Get adresse1
     *
     * @return string
     */
    public function getAdresse1()
    {
        return $this->adresse1;
    }

    /**
     * Set adresse2
     *
     * @param string $adresse2
     *
     * @return Tracking
     */
    public function setAdresse2($adresse2)
    {
        $this->adresse2 = $adresse2;

        return $this;
    }

    /**
     * Get adresse2
     *
     * @return string
     */
    public function getAdresse2()
    {
        return $this->adresse2;
    }

    /**
     * Set adresse3
     *
     * @param string $adresse3
     *
     * @return Tracking
     */
    public function setAdresse3($adresse3)
    {
        $this->adresse3 = $adresse3;

        return $this;
    }

    /**
     * Get adresse3
     *
     * @return string
     */
    public function getAdresse3()
    {
        return $this->adresse3;
    }

    /**
     * Set zipcode
     *
     * @param string $zipcode
     *
     * @return Tracking
     */
    public function setZipcode($zipcode)
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    /**
     * Get zipcode
     *
     * @return string
     */
    public function getZipcode()
    {
        return $this->zipcode;
    }

    /**
     * Set ville
     *
     * @param string $ville
     *
     * @return Tracking
     */
    public function setVille($ville)
    {
        $this->ville = $ville;

        return $this;
    }

    /**
     * Get ville
     *
     * @return string
     */
    public function getVille()
    {
        return $this->ville;
    }

    /**
     * Set codepays
     *
     * @param string $codepays
     *
     * @return Tracking
     */
    public function setCodepays($codepays)
    {
        $this->codepays = $codepays;

        return $this;
    }

    /**
     * Get codepays
     *
     * @return string
     */
    public function getCodepays()
    {
        return $this->codepays;
    }

    /**
     * Set urltracking
     *
     * @param string $urltracking
     *
     * @return Tracking
     */
    public function setUrltracking($urltracking)
    {
        $this->urltracking = $urltracking;

        return $this;
    }

    /**
     * Get urltracking
     *
     * @return string
     */
    public function getUrltracking()
    {
        return $this->urltracking;
    }

    /**
     * Set refoption1
     *
     * @param string $refoption1
     *
     * @return Tracking
     */
    public function setRefoption1($refoption1)
    {
        $this->refoption1 = $refoption1;

        return $this;
    }

    /**
     * Get refoption1
     *
     * @return string
     */
    public function getRefoption1()
    {
        return $this->refoption1;
    }

    /**
     * Set refoption2
     *
     * @param string $refoption2
     *
     * @return Tracking
     */
    public function setRefoption2($refoption2)
    {
        $this->refoption2 = $refoption2;

        return $this;
    }

    /**
     * Get refoption2
     *
     * @return string
     */
    public function getRefoption2()
    {
        return $this->refoption2;
    }

    /**
     * Set refrelais
     *
     * @param string $refrelais
     *
     * @return Tracking
     */
    public function setRefrelais($refrelais)
    {
        $this->refrelais = $refrelais;

        return $this;
    }

    /**
     * Get refrelais
     *
     * @return string
     */
    public function getRefrelais()
    {
        return $this->refrelais;
    }

    /**
     * Set nomrelais
     *
     * @param string $nomrelais
     *
     * @return Tracking
     */
    public function setNomrelais($nomrelais)
    {
        $this->nomrelais = $nomrelais;

        return $this;
    }

    /**
     * Get nomrelais
     *
     * @return string
     */
    public function getNomrelais()
    {
        return $this->nomrelais;
    }

    /**
     * Set adresserelais1
     *
     * @param string $adresserelais1
     *
     * @return Tracking
     */
    public function setAdresserelais1($adresserelais1)
    {
        $this->adresserelais1 = $adresserelais1;

        return $this;
    }

    /**
     * Get adresserelais1
     *
     * @return string
     */
    public function getAdresserelais1()
    {
        return $this->adresserelais1;
    }

    /**
     * Set adresserelais2
     *
     * @param string $adresserelais2
     *
     * @return Tracking
     */
    public function setAdresserelais2($adresserelais2)
    {
        $this->adresserelais2 = $adresserelais2;

        return $this;
    }

    /**
     * Get adresserelais2
     *
     * @return string
     */
    public function getAdresserelais2()
    {
        return $this->adresserelais2;
    }

    /**
     * Set adresserelais3
     *
     * @param string $adresserelais3
     *
     * @return Tracking
     */
    public function setAdresserelais3($adresserelais3)
    {
        $this->adresserelais3 = $adresserelais3;

        return $this;
    }

    /**
     * Get adresserelais3
     *
     * @return string
     */
    public function getAdresserelais3()
    {
        return $this->adresserelais3;
    }

    /**
     * Set zipcoderelais
     *
     * @param string $zipcoderelais
     *
     * @return Tracking
     */
    public function setZipcoderelais($zipcoderelais)
    {
        $this->zipcoderelais = $zipcoderelais;

        return $this;
    }

    /**
     * Get zipcoderelais
     *
     * @return string
     */
    public function getZipcoderelais()
    {
        return $this->zipcoderelais;
    }

    /**
     * Set villerelais
     *
     * @param string $villerelais
     *
     * @return Tracking
     */
    public function setVillerelais($villerelais)
    {
        $this->villerelais = $villerelais;

        return $this;
    }

    /**
     * Get villerelais
     *
     * @return string
     */
    public function getVillerelais()
    {
        return $this->villerelais;
    }

    /**
     * Set codepaysrelais
     *
     * @param string $codepaysrelais
     *
     * @return Tracking
     */
    public function setCodepaysrelais($codepaysrelais)
    {
        $this->codepaysrelais = $codepaysrelais;

        return $this;
    }

    /**
     * Get codepaysrelais
     *
     * @return string
     */
    public function getCodepaysrelais()
    {
        return $this->codepaysrelais;
    }
}

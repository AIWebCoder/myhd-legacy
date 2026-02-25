<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTache
 *
 * @ORM\Table(name="hd_tache", indexes={@ORM\Index(name="id_devis", columns={"id_devis"}), @ORM\Index(name="id_op_marketing", columns={"id_op_marketing"}), @ORM\Index(name="id_job", columns={"id_job"}), @ORM\Index(name="id_contact", columns={"id_contact"}), @ORM\Index(name="id_customer", columns={"id_customer"}), @ORM\Index(name="id_supplier", columns={"id_supplier"})})
 * @ORM\Entity
 */
class HdTache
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
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=255, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="statut", type="string", length=255, nullable=false)
     */
    private $statut;

    /**
     * @var string
     *
     * @ORM\Column(name="action", type="string", length=255, nullable=false)
     */
    private $action;

    /**
     * @var string
     *
     * @ORM\Column(name="source", type="string", length=255, nullable=true)
     */
    private $source;

    /**
     * @var string
     *
     * @ORM\Column(name="sujet", type="string", length=255, nullable=false)
     */
    private $sujet;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_debut", type="datetime", nullable=false)
     */
    private $dateDebut;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_echeance", type="datetime", nullable=true)
     */
    private $dateEcheance;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_creation", type="datetime", nullable=false)
     */
    private $dateCreation;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_modification", type="datetime", nullable=true)
     */
    private $dateModification;

    /**
     * @var string
     *
     * @ORM\Column(name="info_customer", type="string", length=255, nullable=true)
     */
    private $infoCustomer;

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=15, nullable=true)
     */
    private $phone;

    /**
     * @var integer
     *
     * @ORM\Column(name="commercial_code", type="integer", nullable=true)
     */
    private $commercialCode;

    /**
     * @var string
     *
     * @ORM\Column(name="commercial_name", type="string", length=55, nullable=false)
     */
    private $commercialName;

    /**
     * @var string
     *
     * @ORM\Column(name="descriptif", type="text", length=65535, nullable=true)
     */
    private $descriptif;

    /**
     * @var string
     *
     * @ORM\Column(name="commentaire", type="text", length=65535, nullable=true)
     */
    private $commentaire;

    /**
     * @var string
     *
     * @ORM\Column(name="compte_rendu", type="text", length=65535, nullable=true)
     */
    private $compteRendu;

    /**
     * @var string
     *
     * @ORM\Column(name="expert_name", type="string", length=255, nullable=true)
     */
    private $expertName;

    /**
     * @var integer
     *
     * @ORM\Column(name="expert_code", type="integer", nullable=true)
     */
    private $expertCode;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_op_marketing", type="integer", nullable=true)
     */
    private $idOpMarketing;

    /**
     * @var string
     *
     * @ORM\Column(name="id_crm", type="string", length=15, nullable=true)
     */
    private $idCrm;

    /**
     * @var \Admin\Entity\HdQuote
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdQuote")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_devis", referencedColumnName="id")
     * })
     */
    private $idDevis;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_job", referencedColumnName="idJob")
     * })
     */
    private $idJob;

    /**
     * @var \Admin\Entity\Customer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Customer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_customer", referencedColumnName="idCustomer")
     * })
     */
    private $idCustomer;

    /**
     * @var \Admin\Entity\Contact
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_contact", referencedColumnName="idContact")
     * })
     */
    private $idContact;

    /**
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_supplier", referencedColumnName="id")
     * })
     */
    private $idSupplier;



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
     * Set type
     *
     * @param string $type
     *
     * @return HdTache
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set statut
     *
     * @param string $statut
     *
     * @return HdTache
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
     * Set action
     *
     * @param string $action
     *
     * @return HdTache
     */
    public function setAction($action)
    {
        $this->action = $action;

        return $this;
    }

    /**
     * Get action
     *
     * @return string
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * Set source
     *
     * @param string $source
     *
     * @return HdTache
     */
    public function setSource($source)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * Get source
     *
     * @return string
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * Set sujet
     *
     * @param string $sujet
     *
     * @return HdTache
     */
    public function setSujet($sujet)
    {
        $this->sujet = $sujet;

        return $this;
    }

    /**
     * Get sujet
     *
     * @return string
     */
    public function getSujet()
    {
        return $this->sujet;
    }

    /**
     * Set dateDebut
     *
     * @param \DateTime $dateDebut
     *
     * @return HdTache
     */
    public function setDateDebut($dateDebut)
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    /**
     * Get dateDebut
     *
     * @return \DateTime
     */
    public function getDateDebut()
    {
        return $this->dateDebut;
    }

    /**
     * Set dateEcheance
     *
     * @param \DateTime $dateEcheance
     *
     * @return HdTache
     */
    public function setDateEcheance($dateEcheance)
    {
        $this->dateEcheance = $dateEcheance;

        return $this;
    }

    /**
     * Get dateEcheance
     *
     * @return \DateTime
     */
    public function getDateEcheance()
    {
        return $this->dateEcheance;
    }

    /**
     * Set dateCreation
     *
     * @param \DateTime $dateCreation
     *
     * @return HdTache
     */
    public function setDateCreation($dateCreation)
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * Get dateCreation
     *
     * @return \DateTime
     */
    public function getDateCreation()
    {
        return $this->dateCreation;
    }

    /**
     * Set dateModification
     *
     * @param \DateTime $dateModification
     *
     * @return HdTache
     */
    public function setDateModification($dateModification)
    {
        $this->dateModification = $dateModification;

        return $this;
    }

    /**
     * Get dateModification
     *
     * @return \DateTime
     */
    public function getDateModification()
    {
        return $this->dateModification;
    }

    /**
     * Set infoCustomer
     *
     * @param string $infoCustomer
     *
     * @return HdTache
     */
    public function setInfoCustomer($infoCustomer)
    {
        $this->infoCustomer = $infoCustomer;

        return $this;
    }

    /**
     * Get infoCustomer
     *
     * @return string
     */
    public function getInfoCustomer()
    {
        return $this->infoCustomer;
    }

    /**
     * Set phone
     *
     * @param string $phone
     *
     * @return HdTache
     */
    public function setPhone($phone)
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get phone
     *
     * @return string
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * Set commercialCode
     *
     * @param integer $commercialCode
     *
     * @return HdTache
     */
    public function setCommercialCode($commercialCode)
    {
        $this->commercialCode = $commercialCode;

        return $this;
    }

    /**
     * Get commercialCode
     *
     * @return integer
     */
    public function getCommercialCode()
    {
        return $this->commercialCode;
    }

    /**
     * Set commercialName
     *
     * @param string $commercialName
     *
     * @return HdTache
     */
    public function setCommercialName($commercialName)
    {
        $this->commercialName = $commercialName;

        return $this;
    }

    /**
     * Get commercialName
     *
     * @return string
     */
    public function getCommercialName()
    {
        return $this->commercialName;
    }

    /**
     * Set descriptif
     *
     * @param string $descriptif
     *
     * @return HdTache
     */
    public function setDescriptif($descriptif)
    {
        $this->descriptif = $descriptif;

        return $this;
    }

    /**
     * Get descriptif
     *
     * @return string
     */
    public function getDescriptif()
    {
        return $this->descriptif;
    }

    /**
     * Set commentaire
     *
     * @param string $commentaire
     *
     * @return HdTache
     */
    public function setCommentaire($commentaire)
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    /**
     * Get commentaire
     *
     * @return string
     */
    public function getCommentaire()
    {
        return $this->commentaire;
    }

    /**
     * Set compteRendu
     *
     * @param string $compteRendu
     *
     * @return HdTache
     */
    public function setCompteRendu($compteRendu)
    {
        $this->compteRendu = $compteRendu;

        return $this;
    }

    /**
     * Get compteRendu
     *
     * @return string
     */
    public function getCompteRendu()
    {
        return $this->compteRendu;
    }

    /**
     * Set expertName
     *
     * @param string $expertName
     *
     * @return HdTache
     */
    public function setExpertName($expertName)
    {
        $this->expertName = $expertName;

        return $this;
    }

    /**
     * Get expertName
     *
     * @return string
     */
    public function getExpertName()
    {
        return $this->expertName;
    }

    /**
     * Set expertCode
     *
     * @param integer $expertCode
     *
     * @return HdTache
     */
    public function setExpertCode($expertCode)
    {
        $this->expertCode = $expertCode;

        return $this;
    }

    /**
     * Get expertCode
     *
     * @return integer
     */
    public function getExpertCode()
    {
        return $this->expertCode;
    }

    /**
     * Set idOpMarketing
     *
     * @param integer $idOpMarketing
     *
     * @return HdTache
     */
    public function setIdOpMarketing($idOpMarketing)
    {
        $this->idOpMarketing = $idOpMarketing;

        return $this;
    }

    /**
     * Get idOpMarketing
     *
     * @return integer
     */
    public function getIdOpMarketing()
    {
        return $this->idOpMarketing;
    }

    /**
     * Set idCrm
     *
     * @param string $idCrm
     *
     * @return HdTache
     */
    public function setIdCrm($idCrm)
    {
        $this->idCrm = $idCrm;

        return $this;
    }

    /**
     * Get idCrm
     *
     * @return string
     */
    public function getIdCrm()
    {
        return $this->idCrm;
    }

    /**
     * Set idDevis
     *
     * @param \Admin\Entity\HdQuote $idDevis
     *
     * @return HdTache
     */
    public function setIdDevis(\Admin\Entity\HdQuote $idDevis = null)
    {
        $this->idDevis = $idDevis;

        return $this;
    }

    /**
     * Get idDevis
     *
     * @return \Admin\Entity\HdQuote
     */
    public function getIdDevis()
    {
        return $this->idDevis;
    }

    /**
     * Set idJob
     *
     * @param \Admin\Entity\Job $idJob
     *
     * @return HdTache
     */
    public function setIdJob(\Admin\Entity\Job $idJob = null)
    {
        $this->idJob = $idJob;

        return $this;
    }

    /**
     * Get idJob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdJob()
    {
        return $this->idJob;
    }

    /**
     * Set idCustomer
     *
     * @param \Admin\Entity\Customer $idCustomer
     *
     * @return HdTache
     */
    public function setIdCustomer(\Admin\Entity\Customer $idCustomer = null)
    {
        $this->idCustomer = $idCustomer;

        return $this;
    }

    /**
     * Get idCustomer
     *
     * @return \Admin\Entity\Customer
     */
    public function getIdCustomer()
    {
        return $this->idCustomer;
    }

    /**
     * Set idContact
     *
     * @param \Admin\Entity\Contact $idContact
     *
     * @return HdTache
     */
    public function setIdContact(\Admin\Entity\Contact $idContact = null)
    {
        $this->idContact = $idContact;

        return $this;
    }

    /**
     * Get idContact
     *
     * @return \Admin\Entity\Contact
     */
    public function getIdContact()
    {
        return $this->idContact;
    }

    /**
     * Set idSupplier
     *
     * @param \Admin\Entity\HdSupplier $idSupplier
     *
     * @return HdTache
     */
    public function setIdSupplier(\Admin\Entity\HdSupplier $idSupplier = null)
    {
        $this->idSupplier = $idSupplier;

        return $this;
    }

    /**
     * Get idSupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdSupplier()
    {
        return $this->idSupplier;
    }
}

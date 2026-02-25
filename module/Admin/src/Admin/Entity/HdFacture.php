<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFacture
 *
 * @ORM\Table(name="hd_facture", indexes={@ORM\Index(name="idSupplier", columns={"idSupplier"}), @ORM\Index(name="etat", columns={"etat"})})
 * @ORM\Entity
 */
class HdFacture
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
     * @ORM\Column(name="numFacture", type="string", length=255, nullable=false)
     */
    private $numfacture;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isDevConnect", type="boolean", nullable=false)
     */
    private $isdevconnect = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isMontantDH", type="boolean", nullable=false)
     */
    private $ismontantdh = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="id_job", type="bigint", nullable=true)
     */
    private $idJob;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateEtat", type="datetime", nullable=true)
     */
    private $dateetat;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datePaiement", type="datetime", nullable=true)
     */
    private $datepaiement;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateEcheance", type="datetime", nullable=true)
     */
    private $dateecheance;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreation", type="datetime", nullable=false)
     */
    private $datecreation;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateValidation", type="datetime", nullable=true)
     */
    private $datevalidation;

    /**
     * @var string
     *
     * @ORM\Column(name="tva", type="string", length=5, nullable=false)
     */
    private $tva = '20';

    /**
     * @var string
     *
     * @ORM\Column(name="montantHT", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $montantht;

    /**
     * @var string
     *
     * @ORM\Column(name="montantTVA", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $montanttva;

    /**
     * @var string
     *
     * @ORM\Column(name="montantTTC", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $montantttc;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=55, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="txtAdressFacturation", type="string", length=255, nullable=true)
     */
    private $txtadressfacturation;

    /**
     * @var string
     *
     * @ORM\Column(name="txtTitreFacture", type="string", length=255, nullable=true)
     */
    private $txttitrefacture;

    /**
     * @var string
     *
     * @ORM\Column(name="texteFacture", type="string", length=255, nullable=true)
     */
    private $textefacture;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text", length=65535, nullable=true)
     */
    private $description;

    /**
     * @var integer
     *
     * @ORM\Column(name="project_manager_id", type="integer", nullable=false)
     */
    private $projectManagerId = '1';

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
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idSupplier", referencedColumnName="id")
     * })
     */
    private $idsupplier;

    /**
     * @var \Admin\Entity\HdFactureEtat
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdFactureEtat")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="etat", referencedColumnName="id")
     * })
     */
    private $etat;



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
     * Set numfacture
     *
     * @param string $numfacture
     *
     * @return HdFacture
     */
    public function setNumfacture($numfacture)
    {
        $this->numfacture = $numfacture;

        return $this;
    }

    /**
     * Get numfacture
     *
     * @return string
     */
    public function getNumfacture()
    {
        return $this->numfacture;
    }

    /**
     * Set isdevconnect
     *
     * @param boolean $isdevconnect
     *
     * @return HdFacture
     */
    public function setIsdevconnect($isdevconnect)
    {
        $this->isdevconnect = $isdevconnect;

        return $this;
    }

    /**
     * Get isdevconnect
     *
     * @return boolean
     */
    public function getIsdevconnect()
    {
        return $this->isdevconnect;
    }

    /**
     * Set ismontantdh
     *
     * @param boolean $ismontantdh
     *
     * @return HdFacture
     */
    public function setIsmontantdh($ismontantdh)
    {
        $this->ismontantdh = $ismontantdh;

        return $this;
    }

    /**
     * Get ismontantdh
     *
     * @return boolean
     */
    public function getIsmontantdh()
    {
        return $this->ismontantdh;
    }

    /**
     * Set idJob
     *
     * @param integer $idJob
     *
     * @return HdFacture
     */
    public function setIdJob($idJob)
    {
        $this->idJob = $idJob;

        return $this;
    }

    /**
     * Get idJob
     *
     * @return integer
     */
    public function getIdJob()
    {
        return $this->idJob;
    }

    /**
     * Set dateetat
     *
     * @param \DateTime $dateetat
     *
     * @return HdFacture
     */
    public function setDateetat($dateetat)
    {
        $this->dateetat = $dateetat;

        return $this;
    }

    /**
     * Get dateetat
     *
     * @return \DateTime
     */
    public function getDateetat()
    {
        return $this->dateetat;
    }

    /**
     * Set datepaiement
     *
     * @param \DateTime $datepaiement
     *
     * @return HdFacture
     */
    public function setDatepaiement($datepaiement)
    {
        $this->datepaiement = $datepaiement;

        return $this;
    }

    /**
     * Get datepaiement
     *
     * @return \DateTime
     */
    public function getDatepaiement()
    {
        return $this->datepaiement;
    }

    /**
     * Set dateecheance
     *
     * @param \DateTime $dateecheance
     *
     * @return HdFacture
     */
    public function setDateecheance($dateecheance)
    {
        $this->dateecheance = $dateecheance;

        return $this;
    }

    /**
     * Get dateecheance
     *
     * @return \DateTime
     */
    public function getDateecheance()
    {
        return $this->dateecheance;
    }

    /**
     * Set datecreation
     *
     * @param \DateTime $datecreation
     *
     * @return HdFacture
     */
    public function setDatecreation($datecreation)
    {
        $this->datecreation = $datecreation;

        return $this;
    }

    /**
     * Get datecreation
     *
     * @return \DateTime
     */
    public function getDatecreation()
    {
        return $this->datecreation;
    }

    /**
     * Set datevalidation
     *
     * @param \DateTime $datevalidation
     *
     * @return HdFacture
     */
    public function setDatevalidation($datevalidation)
    {
        $this->datevalidation = $datevalidation;

        return $this;
    }

    /**
     * Get datevalidation
     *
     * @return \DateTime
     */
    public function getDatevalidation()
    {
        return $this->datevalidation;
    }

    /**
     * Set tva
     *
     * @param string $tva
     *
     * @return HdFacture
     */
    public function setTva($tva)
    {
        $this->tva = $tva;

        return $this;
    }

    /**
     * Get tva
     *
     * @return string
     */
    public function getTva()
    {
        return $this->tva;
    }

    /**
     * Set montantht
     *
     * @param string $montantht
     *
     * @return HdFacture
     */
    public function setMontantht($montantht)
    {
        $this->montantht = $montantht;

        return $this;
    }

    /**
     * Get montantht
     *
     * @return string
     */
    public function getMontantht()
    {
        return $this->montantht;
    }

    /**
     * Set montanttva
     *
     * @param string $montanttva
     *
     * @return HdFacture
     */
    public function setMontanttva($montanttva)
    {
        $this->montanttva = $montanttva;

        return $this;
    }

    /**
     * Get montanttva
     *
     * @return string
     */
    public function getMontanttva()
    {
        return $this->montanttva;
    }

    /**
     * Set montantttc
     *
     * @param string $montantttc
     *
     * @return HdFacture
     */
    public function setMontantttc($montantttc)
    {
        $this->montantttc = $montantttc;

        return $this;
    }

    /**
     * Get montantttc
     *
     * @return string
     */
    public function getMontantttc()
    {
        return $this->montantttc;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return HdFacture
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
     * Set txtadressfacturation
     *
     * @param string $txtadressfacturation
     *
     * @return HdFacture
     */
    public function setTxtadressfacturation($txtadressfacturation)
    {
        $this->txtadressfacturation = $txtadressfacturation;

        return $this;
    }

    /**
     * Get txtadressfacturation
     *
     * @return string
     */
    public function getTxtadressfacturation()
    {
        return $this->txtadressfacturation;
    }

    /**
     * Set txttitrefacture
     *
     * @param string $txttitrefacture
     *
     * @return HdFacture
     */
    public function setTxttitrefacture($txttitrefacture)
    {
        $this->txttitrefacture = $txttitrefacture;

        return $this;
    }

    /**
     * Get txttitrefacture
     *
     * @return string
     */
    public function getTxttitrefacture()
    {
        return $this->txttitrefacture;
    }

    /**
     * Set textefacture
     *
     * @param string $textefacture
     *
     * @return HdFacture
     */
    public function setTextefacture($textefacture)
    {
        $this->textefacture = $textefacture;

        return $this;
    }

    /**
     * Get textefacture
     *
     * @return string
     */
    public function getTextefacture()
    {
        return $this->textefacture;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return HdFacture
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set projectManagerId
     *
     * @param integer $projectManagerId
     *
     * @return HdFacture
     */
    public function setProjectManagerId($projectManagerId)
    {
        $this->projectManagerId = $projectManagerId;

        return $this;
    }

    /**
     * Get projectManagerId
     *
     * @return integer
     */
    public function getProjectManagerId()
    {
        return $this->projectManagerId;
    }

    /**
     * Set idCustomer
     *
     * @param \Admin\Entity\Customer $idCustomer
     * @return HdFacture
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
     * Set idsupplier
     *
     * @param \Admin\Entity\HdSupplier $idsupplier
     *
     * @return HdFacture
     */
    public function setIdsupplier(\Admin\Entity\HdSupplier $idsupplier = null)
    {
        $this->idsupplier = $idsupplier;

        return $this;
    }

    /**
     * Get idsupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdsupplier()
    {
        return $this->idsupplier;
    }

    /**
     * Set etat
     *
     * @param \Admin\Entity\HdFactureEtat $etat
     *
     * @return HdFacture
     */
    public function setEtat(\Admin\Entity\HdFactureEtat $etat = null)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return \Admin\Entity\HdFactureEtat
     */
    public function getEtat()
    {
        return $this->etat;
    }
}

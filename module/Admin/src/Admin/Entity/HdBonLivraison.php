<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdBonLivraison
 *
 * @ORM\Table(name="hd_bon_livraison", indexes={@ORM\Index(name="adresse_id", columns={"adresse_id"}), @ORM\Index(name="idfksupplier", columns={"idfksupplier"}), @ORM\Index(name="id_contact", columns={"id_contact"})})
 * @ORM\Entity
 */
class HdBonLivraison
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="numBonLivraison", type="integer", nullable=false)
     */
    private $numbonlivraison;

    /**
     * @var string
     *
     * @ORM\Column(name="designation", type="string", length=45, nullable=true)
     */
    private $designation;

    /**
     * @var string
     *
     * @ORM\Column(name="quantitelivrais", type="string", length=45, nullable=true)
     */
    private $quantitelivrais;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=45, nullable=true)
     */
    private $description;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateedition", type="datetime", nullable=true)
     */
    private $dateedition;

    /**
     * @var integer
     *
     * @ORM\Column(name="etatBL", type="integer", nullable=false)
     */
    private $etatbl;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="datecreation", type="datetime", nullable=true)
     */
    private $datecreation;

    /**
     * @var string
     *
     * @ORM\Column(name="pathbon", type="text", length=65535, nullable=true)
     */
    private $pathbon;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isconverted", type="boolean", nullable=true)
     */
    private $isconverted = '0';

    /**
     * @var \Admin\Entity\HdAdresseLivraison
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdAdresseLivraison")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="adresse_id", referencedColumnName="id")
     * })
     */
    private $adresse;

    /**
     * @var \Admin\Entity\HdSupplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdSupplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfksupplier", referencedColumnName="id")
     * })
     */
    private $idfksupplier;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set numbonlivraison
     *
     * @param integer $numbonlivraison
     *
     * @return HdBonLivraison
     */
    public function setNumbonlivraison($numbonlivraison)
    {
        $this->numbonlivraison = $numbonlivraison;

        return $this;
    }

    /**
     * Get numbonlivraison
     *
     * @return integer
     */
    public function getNumbonlivraison()
    {
        return $this->numbonlivraison;
    }

    /**
     * Set designation
     *
     * @param string $designation
     *
     * @return HdBonLivraison
     */
    public function setDesignation($designation)
    {
        $this->designation = $designation;

        return $this;
    }

    /**
     * Get designation
     *
     * @return string
     */
    public function getDesignation()
    {
        return $this->designation;
    }

    /**
     * Set quantitelivrais
     *
     * @param string $quantitelivrais
     *
     * @return HdBonLivraison
     */
    public function setQuantitelivrais($quantitelivrais)
    {
        $this->quantitelivrais = $quantitelivrais;

        return $this;
    }

    /**
     * Get quantitelivrais
     *
     * @return string
     */
    public function getQuantitelivrais()
    {
        return $this->quantitelivrais;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return HdBonLivraison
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
     * Set dateedition
     *
     * @param \DateTime $dateedition
     *
     * @return HdBonLivraison
     */
    public function setDateedition($dateedition)
    {
        $this->dateedition = $dateedition;

        return $this;
    }

    /**
     * Get dateedition
     *
     * @return \DateTime
     */
    public function getDateedition()
    {
        return $this->dateedition;
    }

    /**
     * Set etatbl
     *
     * @param integer $etatbl
     *
     * @return HdBonLivraison
     */
    public function setEtatbl($etatbl)
    {
        $this->etatbl = $etatbl;

        return $this;
    }

    /**
     * Get etatbl
     *
     * @return integer
     */
    public function getEtatbl()
    {
        return $this->etatbl;
    }

    /**
     * Set datecreation
     *
     * @param \DateTime $datecreation
     *
     * @return HdBonLivraison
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
     * Set pathbon
     *
     * @param string $pathbon
     *
     * @return HdBonLivraison
     */
    public function setPathbon($pathbon)
    {
        $this->pathbon = $pathbon;

        return $this;
    }

    /**
     * Get pathbon
     *
     * @return string
     */
    public function getPathbon()
    {
        return $this->pathbon;
    }

    /**
     * Set isconverted
     *
     * @param boolean $isconverted
     *
     * @return HdBonLivraison
     */
    public function setIsconverted($isconverted)
    {
        $this->isconverted = $isconverted;

        return $this;
    }

    /**
     * Get isconverted
     *
     * @return boolean
     */
    public function getIsconverted()
    {
        return $this->isconverted;
    }

    /**
     * Set adresse
     *
     * @param \Admin\Entity\HdAdresseLivraison $adresse
     *
     * @return HdBonLivraison
     */
    public function setAdresse(\Admin\Entity\HdAdresseLivraison $adresse = null)
    {
        $this->adresse = $adresse;

        return $this;
    }

    /**
     * Get adresse
     *
     * @return \Admin\Entity\HdAdresseLivraison
     */
    public function getAdresse()
    {
        return $this->adresse;
    }

    /**
     * Set idfksupplier
     *
     * @param \Admin\Entity\HdSupplier $idfksupplier
     *
     * @return HdBonLivraison
     */
    public function setIdfksupplier(\Admin\Entity\HdSupplier $idfksupplier = null)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return \Admin\Entity\HdSupplier
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }

    /**
     * Set idContact
     *
     * @param \Admin\Entity\Contact $idContact
     *
     * @return HdBonLivraison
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
}

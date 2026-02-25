<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdMarkCustomer
 *
 * @ORM\Table(name="hd_mark_customer", indexes={@ORM\Index(name="id_marketing", columns={"id_marketing"}), @ORM\Index(name="id_customer", columns={"id_customer"})})
 * @ORM\Entity
 */
class HdMarkCustomer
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
     * @ORM\Column(name="nom", type="string", length=255, nullable=false)
     */
    private $nom;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=255, nullable=false)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="tracking", type="string", length=255, nullable=false)
     */
    private $tracking;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_envoi", type="datetime", nullable=true)
     */
    private $dateEnvoi;

    /**
     * @var boolean
     *
     * @ORM\Column(name="clicked", type="boolean", nullable=false)
     */
    private $clicked = '0';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_last_clic", type="datetime", nullable=true)
     */
    private $dateLastClic;

    /**
     * @var \Admin\Entity\HdMarketing
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdMarketing")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_marketing", referencedColumnName="id")
     * })
     */
    private $idMarketing;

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
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set nom
     *
     * @param string $nom
     *
     * @return HdMarkCustomer
     */
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get nom
     *
     * @return string
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set email
     *
     * @param string $email
     *
     * @return HdMarkCustomer
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email
     *
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set tracking
     *
     * @param string $tracking
     *
     * @return HdMarkCustomer
     */
    public function setTracking($tracking)
    {
        $this->tracking = $tracking;

        return $this;
    }

    /**
     * Get tracking
     *
     * @return string
     */
    public function getTracking()
    {
        return $this->tracking;
    }

    /**
     * Set dateEnvoi
     *
     * @param \DateTime $dateEnvoi
     *
     * @return HdMarkCustomer
     */
    public function setDateEnvoi($dateEnvoi)
    {
        $this->dateEnvoi = $dateEnvoi;

        return $this;
    }

    /**
     * Get dateEnvoi
     *
     * @return \DateTime
     */
    public function getDateEnvoi()
    {
        return $this->dateEnvoi;
    }

    /**
     * Set clicked
     *
     * @param boolean $clicked
     *
     * @return HdMarkCustomer
     */
    public function setClicked($clicked)
    {
        $this->clicked = $clicked;

        return $this;
    }

    /**
     * Get clicked
     *
     * @return boolean
     */
    public function getClicked()
    {
        return $this->clicked;
    }

    /**
     * Set dateLastClic
     *
     * @param \DateTime $dateLastClic
     *
     * @return HdMarkCustomer
     */
    public function setDateLastClic($dateLastClic)
    {
        $this->dateLastClic = $dateLastClic;

        return $this;
    }

    /**
     * Get dateLastClic
     *
     * @return \DateTime
     */
    public function getDateLastClic()
    {
        return $this->dateLastClic;
    }

    /**
     * Set idMarketing
     *
     * @param \Admin\Entity\HdMarketing $idMarketing
     *
     * @return HdMarkCustomer
     */
    public function setIdMarketing(\Admin\Entity\HdMarketing $idMarketing = null)
    {
        $this->idMarketing = $idMarketing;

        return $this;
    }

    /**
     * Get idMarketing
     *
     * @return \Admin\Entity\HdMarketing
     */
    public function getIdMarketing()
    {
        return $this->idMarketing;
    }

    /**
     * Set idCustomer
     *
     * @param \Admin\Entity\Customer $idCustomer
     *
     * @return HdMarkCustomer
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
}

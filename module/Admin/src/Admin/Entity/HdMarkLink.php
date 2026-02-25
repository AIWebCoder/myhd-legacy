<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdMarkLink
 *
 * @ORM\Table(name="hd_mark_link", indexes={@ORM\Index(name="id_mark_customer", columns={"id_mark_customer"}), @ORM\Index(name="id_customer", columns={"id_customer"})})
 * @ORM\Entity
 */
class HdMarkLink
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
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=255, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="link", type="string", length=255, nullable=false)
     */
    private $link;

    /**
     * @var string
     *
     * @ORM\Column(name="tracking", type="string", length=255, nullable=false)
     */
    private $tracking;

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
     * @var \Admin\Entity\HdMarkCustomer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdMarkCustomer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_mark_customer", referencedColumnName="id")
     * })
     */
    private $idMarkCustomer;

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
     * Set name
     *
     * @param string $name
     *
     * @return HdMarkLink
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return HdMarkLink
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set link
     *
     * @param string $link
     *
     * @return HdMarkLink
     */
    public function setLink($link)
    {
        $this->link = $link;

        return $this;
    }

    /**
     * Get link
     *
     * @return string
     */
    public function getLink()
    {
        return $this->link;
    }

    /**
     * Set tracking
     *
     * @param string $tracking
     *
     * @return HdMarkLink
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
     * Set clicked
     *
     * @param boolean $clicked
     *
     * @return HdMarkLink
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
     * @return HdMarkLink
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
     * Set idMarkCustomer
     *
     * @param \Admin\Entity\HdMarkCustomer $idMarkCustomer
     *
     * @return HdMarkLink
     */
    public function setIdMarkCustomer(\Admin\Entity\HdMarkCustomer $idMarkCustomer = null)
    {
        $this->idMarkCustomer = $idMarkCustomer;

        return $this;
    }

    /**
     * Get idMarkCustomer
     *
     * @return \Admin\Entity\HdMarkCustomer
     */
    public function getIdMarkCustomer()
    {
        return $this->idMarkCustomer;
    }

    /**
     * Set idCustomer
     *
     * @param \Admin\Entity\Customer $idCustomer
     *
     * @return HdMarkLink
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

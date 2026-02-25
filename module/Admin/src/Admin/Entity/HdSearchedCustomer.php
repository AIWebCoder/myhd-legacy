<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdSearchedCustomer
 *
 * @ORM\Table(name="hd_searched_customer", indexes={@ORM\Index(name="idCustomer", columns={"idCustomer"}), @ORM\Index(name="idContact", columns={"idContact"})})
 * @ORM\Entity
 */
class HdSearchedCustomer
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
     * @ORM\Column(name="mail", type="string", length=255, nullable=true)
     */
    private $mail;

    /**
     * @var boolean
     *
     * @ORM\Column(name="etatSearch", type="boolean", nullable=false)
     */
    private $etatsearch = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isCalled", type="boolean", nullable=false)
     */
    private $iscalled = '0';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCall", type="datetime", nullable=true)
     */
    private $datecall;

    /**
     * @var string
     *
     * @ORM\Column(name="commentCall", type="text", length=65535, nullable=true)
     */
    private $commentcall;

    /**
     * @var \Admin\Entity\Contact
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idContact", referencedColumnName="idContact")
     * })
     */
    private $idcontact;

    /**
     * @var \Admin\Entity\Customer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Customer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idCustomer", referencedColumnName="idCustomer")
     * })
     */
    private $idcustomer;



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
     * Set mail
     *
     * @param string $mail
     *
     * @return HdSearchedCustomer
     */
    public function setMail($mail)
    {
        $this->mail = $mail;

        return $this;
    }

    /**
     * Get mail
     *
     * @return string
     */
    public function getMail()
    {
        return $this->mail;
    }

    /**
     * Set etatsearch
     *
     * @param boolean $etatsearch
     *
     * @return HdSearchedCustomer
     */
    public function setEtatsearch($etatsearch)
    {
        $this->etatsearch = $etatsearch;

        return $this;
    }

    /**
     * Get etatsearch
     *
     * @return boolean
     */
    public function getEtatsearch()
    {
        return $this->etatsearch;
    }

    /**
     * Set iscalled
     *
     * @param boolean $iscalled
     *
     * @return HdSearchedCustomer
     */
    public function setIscalled($iscalled)
    {
        $this->iscalled = $iscalled;

        return $this;
    }

    /**
     * Get iscalled
     *
     * @return boolean
     */
    public function getIscalled()
    {
        return $this->iscalled;
    }

    /**
     * Set datecall
     *
     * @param \DateTime $datecall
     *
     * @return HdSearchedCustomer
     */
    public function setDatecall($datecall)
    {
        $this->datecall = $datecall;

        return $this;
    }

    /**
     * Get datecall
     *
     * @return \DateTime
     */
    public function getDatecall()
    {
        return $this->datecall;
    }

    /**
     * Set commentcall
     *
     * @param string $commentcall
     *
     * @return HdSearchedCustomer
     */
    public function setCommentcall($commentcall)
    {
        $this->commentcall = $commentcall;

        return $this;
    }

    /**
     * Get commentcall
     *
     * @return string
     */
    public function getCommentcall()
    {
        return $this->commentcall;
    }

    /**
     * Set idcontact
     *
     * @param \Admin\Entity\Contact $idcontact
     *
     * @return HdSearchedCustomer
     */
    public function setIdcontact(\Admin\Entity\Contact $idcontact = null)
    {
        $this->idcontact = $idcontact;

        return $this;
    }

    /**
     * Get idcontact
     *
     * @return \Admin\Entity\Contact
     */
    public function getIdcontact()
    {
        return $this->idcontact;
    }

    /**
     * Set idcustomer
     *
     * @param \Admin\Entity\Customer $idcustomer
     *
     * @return HdSearchedCustomer
     */
    public function setIdcustomer(\Admin\Entity\Customer $idcustomer = null)
    {
        $this->idcustomer = $idcustomer;

        return $this;
    }

    /**
     * Get idcustomer
     *
     * @return \Admin\Entity\Customer
     */
    public function getIdcustomer()
    {
        return $this->idcustomer;
    }
}

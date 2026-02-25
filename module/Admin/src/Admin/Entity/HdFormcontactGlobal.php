<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFormcontactGlobal
 *
 * @ORM\Table(name="hd_formcontact_global")
 * @ORM\Entity
 */
class HdFormcontactGlobal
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
     * @var \DateTime
     *
     * @ORM\Column(name="dateContact", type="datetime", nullable=true)
     */
    private $datecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="subjectContact", type="text", length=65535, nullable=false)
     */
    private $subjectcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="customerContact", type="string", length=255, nullable=false)
     */
    private $customercontact;

    /**
     * @var boolean
     *
     * @ORM\Column(name="dejaClient", type="boolean", nullable=false)
     */
    private $dejaclient = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="firstnameContact", type="string", length=255, nullable=false)
     */
    private $firstnamecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="lastnameContact", type="string", length=255, nullable=false)
     */
    private $lastnamecontact;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContact", type="string", length=255, nullable=false)
     */
    private $emailcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="telContact", type="string", length=45, nullable=true)
     */
    private $telcontact;

    /**
     * @var string
     *
     * @ORM\Column(name="msgContact", type="text", length=65535, nullable=true)
     */
    private $msgcontact;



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
     * Set datecontact
     *
     * @param \DateTime $datecontact
     *
     * @return HdFormcontactGlobal
     */
    public function setDatecontact($datecontact)
    {
        $this->datecontact = $datecontact;

        return $this;
    }

    /**
     * Get datecontact
     *
     * @return \DateTime
     */
    public function getDatecontact()
    {
        return $this->datecontact;
    }

    /**
     * Set subjectcontact
     *
     * @param string $subjectcontact
     *
     * @return HdFormcontactGlobal
     */
    public function setSubjectcontact($subjectcontact)
    {
        $this->subjectcontact = $subjectcontact;

        return $this;
    }

    /**
     * Get subjectcontact
     *
     * @return string
     */
    public function getSubjectcontact()
    {
        return $this->subjectcontact;
    }

    /**
     * Set customercontact
     *
     * @param string $customercontact
     *
     * @return HdFormcontactGlobal
     */
    public function setCustomercontact($customercontact)
    {
        $this->customercontact = $customercontact;

        return $this;
    }

    /**
     * Get customercontact
     *
     * @return string
     */
    public function getCustomercontact()
    {
        return $this->customercontact;
    }

    /**
     * Set dejaclient
     *
     * @param boolean $dejaclient
     *
     * @return HdFormcontactGlobal
     */
    public function setDejaclient($dejaclient)
    {
        $this->dejaclient = $dejaclient;

        return $this;
    }

    /**
     * Get dejaclient
     *
     * @return boolean
     */
    public function getDejaclient()
    {
        return $this->dejaclient;
    }

    /**
     * Set firstnamecontact
     *
     * @param string $firstnamecontact
     *
     * @return HdFormcontactGlobal
     */
    public function setFirstnamecontact($firstnamecontact)
    {
        $this->firstnamecontact = $firstnamecontact;

        return $this;
    }

    /**
     * Get firstnamecontact
     *
     * @return string
     */
    public function getFirstnamecontact()
    {
        return $this->firstnamecontact;
    }

    /**
     * Set lastnamecontact
     *
     * @param string $lastnamecontact
     *
     * @return HdFormcontactGlobal
     */
    public function setLastnamecontact($lastnamecontact)
    {
        $this->lastnamecontact = $lastnamecontact;

        return $this;
    }

    /**
     * Get lastnamecontact
     *
     * @return string
     */
    public function getLastnamecontact()
    {
        return $this->lastnamecontact;
    }

    /**
     * Set emailcontact
     *
     * @param string $emailcontact
     *
     * @return HdFormcontactGlobal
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
     * Set telcontact
     *
     * @param string $telcontact
     *
     * @return HdFormcontactGlobal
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
     * Set msgcontact
     *
     * @param string $msgcontact
     *
     * @return HdFormcontactGlobal
     */
    public function setMsgcontact($msgcontact)
    {
        $this->msgcontact = $msgcontact;

        return $this;
    }

    /**
     * Get msgcontact
     *
     * @return string
     */
    public function getMsgcontact()
    {
        return $this->msgcontact;
    }
}

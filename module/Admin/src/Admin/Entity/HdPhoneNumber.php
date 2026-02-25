<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdPhoneNumber
 *
 * @ORM\Table(name="hd_phone_number")
 * @ORM\Entity
 */
class HdPhoneNumber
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
     * @var string
     *
     * @ORM\Column(name="number", type="string", length=20, nullable=false)
     */
    private $number;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="string", length=255, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="CallType", type="string", length=55, nullable=true)
     */
    private $calltype;

    /**
     * @var string
     *
     * @ORM\Column(name="agentName", type="string", length=255, nullable=true)
     */
    private $agentname;

    /**
     * @var string
     *
     * @ORM\Column(name="Agent", type="string", length=55, nullable=true)
     */
    private $agent;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="Duration", type="time", nullable=true)
     */
    private $duration;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="DurationTimeSpan", type="datetime", nullable=true)
     */
    private $durationtimespan;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="DateTime", type="datetime", nullable=true)
     */
    private $datetime;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="CallStartTimeLocal", type="datetime", nullable=true)
     */
    private $callstarttimelocal;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="CallStartTimeUTC", type="datetime", nullable=true)
     */
    private $callstarttimeutc;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="CallEndTimeLocal", type="datetime", nullable=true)
     */
    private $callendtimelocal;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="CallEndTimeUTC", type="datetime", nullable=true)
     */
    private $callendtimeutc;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isExcelExport", type="boolean", nullable=false)
     */
    private $isexcelexport = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="id_contact", type="integer", nullable=true)
     */
    private $idContact;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_customer", type="integer", nullable=true)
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
     * Set number
     *
     * @param string $number
     *
     * @return HdPhoneNumber
     */
    public function setNumber($number)
    {
        $this->number = $number;

        return $this;
    }

    /**
     * Get number
     *
     * @return string
     */
    public function getNumber()
    {
        return $this->number;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return HdPhoneNumber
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
     * Set calltype
     *
     * @param string $calltype
     *
     * @return HdPhoneNumber
     */
    public function setCalltype($calltype)
    {
        $this->calltype = $calltype;

        return $this;
    }

    /**
     * Get calltype
     *
     * @return string
     */
    public function getCalltype()
    {
        return $this->calltype;
    }

    /**
     * Set agentname
     *
     * @param string $agentname
     *
     * @return HdPhoneNumber
     */
    public function setAgentname($agentname)
    {
        $this->agentname = $agentname;

        return $this;
    }

    /**
     * Get agentname
     *
     * @return string
     */
    public function getAgentname()
    {
        return $this->agentname;
    }

    /**
     * Set agent
     *
     * @param string $agent
     *
     * @return HdPhoneNumber
     */
    public function setAgent($agent)
    {
        $this->agent = $agent;

        return $this;
    }

    /**
     * Get agent
     *
     * @return string
     */
    public function getAgent()
    {
        return $this->agent;
    }

    /**
     * Set duration
     *
     * @param \DateTime $duration
     *
     * @return HdPhoneNumber
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * Get duration
     *
     * @return \DateTime
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * Set durationtimespan
     *
     * @param \DateTime $durationtimespan
     *
     * @return HdPhoneNumber
     */
    public function setDurationtimespan($durationtimespan)
    {
        $this->durationtimespan = $durationtimespan;

        return $this;
    }

    /**
     * Get durationtimespan
     *
     * @return \DateTime
     */
    public function getDurationtimespan()
    {
        return $this->durationtimespan;
    }

    /**
     * Set datetime
     *
     * @param \DateTime $datetime
     *
     * @return HdPhoneNumber
     */
    public function setDatetime($datetime)
    {
        $this->datetime = $datetime;

        return $this;
    }

    /**
     * Get datetime
     *
     * @return \DateTime
     */
    public function getDatetime()
    {
        return $this->datetime;
    }

    /**
     * Set callstarttimelocal
     *
     * @param \DateTime $callstarttimelocal
     *
     * @return HdPhoneNumber
     */
    public function setCallstarttimelocal($callstarttimelocal)
    {
        $this->callstarttimelocal = $callstarttimelocal;

        return $this;
    }

    /**
     * Get callstarttimelocal
     *
     * @return \DateTime
     */
    public function getCallstarttimelocal()
    {
        return $this->callstarttimelocal;
    }

    /**
     * Set callstarttimeutc
     *
     * @param \DateTime $callstarttimeutc
     *
     * @return HdPhoneNumber
     */
    public function setCallstarttimeutc($callstarttimeutc)
    {
        $this->callstarttimeutc = $callstarttimeutc;

        return $this;
    }

    /**
     * Get callstarttimeutc
     *
     * @return \DateTime
     */
    public function getCallstarttimeutc()
    {
        return $this->callstarttimeutc;
    }

    /**
     * Set callendtimelocal
     *
     * @param \DateTime $callendtimelocal
     *
     * @return HdPhoneNumber
     */
    public function setCallendtimelocal($callendtimelocal)
    {
        $this->callendtimelocal = $callendtimelocal;

        return $this;
    }

    /**
     * Get callendtimelocal
     *
     * @return \DateTime
     */
    public function getCallendtimelocal()
    {
        return $this->callendtimelocal;
    }

    /**
     * Set callendtimeutc
     *
     * @param \DateTime $callendtimeutc
     *
     * @return HdPhoneNumber
     */
    public function setCallendtimeutc($callendtimeutc)
    {
        $this->callendtimeutc = $callendtimeutc;

        return $this;
    }

    /**
     * Get callendtimeutc
     *
     * @return \DateTime
     */
    public function getCallendtimeutc()
    {
        return $this->callendtimeutc;
    }

    /**
     * Set isexcelexport
     *
     * @param boolean $isexcelexport
     *
     * @return HdPhoneNumber
     */
    public function setIsexcelexport($isexcelexport)
    {
        $this->isexcelexport = $isexcelexport;

        return $this;
    }

    /**
     * Get isexcelexport
     *
     * @return boolean
     */
    public function getIsexcelexport()
    {
        return $this->isexcelexport;
    }

    /**
     * Set idContact
     *
     * @param integer $idContact
     *
     * @return HdPhoneNumber
     */
    public function setIdContact($idContact)
    {
        $this->idContact = $idContact;

        return $this;
    }

    /**
     * Get idContact
     *
     * @return integer
     */
    public function getIdContact()
    {
        return $this->idContact;
    }

    /**
     * Set idCustomer
     *
     * @param integer $idCustomer
     *
     * @return HdPhoneNumber
     */
    public function setIdCustomer($idCustomer)
    {
        $this->idCustomer = $idCustomer;

        return $this;
    }

    /**
     * Get idCustomer
     *
     * @return integer
     */
    public function getIdCustomer()
    {
        return $this->idCustomer;
    }
}

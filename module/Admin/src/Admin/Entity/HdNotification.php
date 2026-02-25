<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdNotification
 *
 * @ORM\Table(name="hd_notification")
 * @ORM\Entity
 */
class HdNotification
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
     * @ORM\Column(name="dateNotification", type="datetime", nullable=true)
     */
    private $datenotification;

    /**
     * @var string
     *
     * @ORM\Column(name="typeNotification", type="string", length=45, nullable=true)
     */
    private $typenotification;

    /**
     * @var string
     *
     * @ORM\Column(name="textNotification", type="text", length=65535, nullable=true)
     */
    private $textnotification;

    /**
     * @var integer
     *
     * @ORM\Column(name="idjob", type="bigint", nullable=true)
     */
    private $idjob;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkquote", type="bigint", nullable=true)
     */
    private $idfkquote;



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
     * Set datenotification
     *
     * @param \DateTime $datenotification
     *
     * @return HdNotification
     */
    public function setDatenotification($datenotification)
    {
        $this->datenotification = $datenotification;

        return $this;
    }

    /**
     * Get datenotification
     *
     * @return \DateTime
     */
    public function getDatenotification()
    {
        return $this->datenotification;
    }

    /**
     * Set typenotification
     *
     * @param string $typenotification
     *
     * @return HdNotification
     */
    public function setTypenotification($typenotification)
    {
        $this->typenotification = $typenotification;

        return $this;
    }

    /**
     * Get typenotification
     *
     * @return string
     */
    public function getTypenotification()
    {
        return $this->typenotification;
    }

    /**
     * Set textnotification
     *
     * @param string $textnotification
     *
     * @return HdNotification
     */
    public function setTextnotification($textnotification)
    {
        $this->textnotification = $textnotification;

        return $this;
    }

    /**
     * Get textnotification
     *
     * @return string
     */
    public function getTextnotification()
    {
        return $this->textnotification;
    }

    /**
     * Set idjob
     *
     * @param integer $idjob
     *
     * @return HdNotification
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
     * Set idfkquote
     *
     * @param integer $idfkquote
     *
     * @return HdNotification
     */
    public function setIdfkquote($idfkquote)
    {
        $this->idfkquote = $idfkquote;

        return $this;
    }

    /**
     * Get idfkquote
     *
     * @return integer
     */
    public function getIdfkquote()
    {
        return $this->idfkquote;
    }
}

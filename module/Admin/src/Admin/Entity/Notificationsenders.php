<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Notificationsenders
 *
 * @ORM\Table(name="notificationsenders", indexes={@ORM\Index(name="senderuserid", columns={"senderuserid", "idjob"}), @ORM\Index(name="idjob", columns={"idjob"}), @ORM\Index(name="senderuserid_2", columns={"senderuserid", "idjob"}), @ORM\Index(name="notificationType", columns={"notificationType"}), @ORM\Index(name="notificationType_2", columns={"notificationType"}), @ORM\Index(name="IDX_2D1E09BE642FEC6A", columns={"senderuserid"})})
 * @ORM\Entity
 */
class Notificationsenders
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idNotifSender", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idnotifsender;

    /**
     * @var string
     *
     * @ORM\Column(name="text", type="text", length=65535, nullable=false)
     */
    private $text;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date", type="datetime", nullable=false)
     */
    private $date;

    /**
     * @var integer
     *
     * @ORM\Column(name="objectid", type="bigint", nullable=false)
     */
    private $objectid;

    /**
     * @var string
     *
     * @ORM\Column(name="objectidNote", type="string", length=255, nullable=true)
     */
    private $objectidnote;

    /**
     * @var integer
     *
     * @ORM\Column(name="objectidUpload", type="bigint", nullable=true)
     */
    private $objectidupload;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idjob", referencedColumnName="idJob")
     * })
     */
    private $idjob;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="senderuserid", referencedColumnName="idUser")
     * })
     */
    private $senderuserid;

    /**
     * @var \Admin\Entity\Notificationtype
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Notificationtype")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="notificationType", referencedColumnName="idType")
     * })
     */
    private $notificationtype;



    /**
     * Get idnotifsender
     *
     * @return integer
     */
    public function getIdnotifsender()
    {
        return $this->idnotifsender;
    }

    /**
     * Set text
     *
     * @param string $text
     *
     * @return Notificationsenders
     */
    public function setText($text)
    {
        $this->text = $text;

        return $this;
    }

    /**
     * Get text
     *
     * @return string
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * Set date
     *
     * @param \DateTime $date
     *
     * @return Notificationsenders
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set objectid
     *
     * @param integer $objectid
     *
     * @return Notificationsenders
     */
    public function setObjectid($objectid)
    {
        $this->objectid = $objectid;

        return $this;
    }

    /**
     * Get objectid
     *
     * @return integer
     */
    public function getObjectid()
    {
        return $this->objectid;
    }

    /**
     * Set objectidnote
     *
     * @param string $objectidnote
     *
     * @return Notificationsenders
     */
    public function setObjectidnote($objectidnote)
    {
        $this->objectidnote = $objectidnote;

        return $this;
    }

    /**
     * Get objectidnote
     *
     * @return string
     */
    public function getObjectidnote()
    {
        return $this->objectidnote;
    }

    /**
     * Set objectidupload
     *
     * @param integer $objectidupload
     *
     * @return Notificationsenders
     */
    public function setObjectidupload($objectidupload)
    {
        $this->objectidupload = $objectidupload;

        return $this;
    }

    /**
     * Get objectidupload
     *
     * @return integer
     */
    public function getObjectidupload()
    {
        return $this->objectidupload;
    }

    /**
     * Set idjob
     *
     * @param \Admin\Entity\Job $idjob
     *
     * @return Notificationsenders
     */
    public function setIdjob(\Admin\Entity\Job $idjob = null)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set senderuserid
     *
     * @param \Admin\Entity\User $senderuserid
     *
     * @return Notificationsenders
     */
    public function setSenderuserid(\Admin\Entity\User $senderuserid = null)
    {
        $this->senderuserid = $senderuserid;

        return $this;
    }

    /**
     * Get senderuserid
     *
     * @return \Admin\Entity\User
     */
    public function getSenderuserid()
    {
        return $this->senderuserid;
    }

    /**
     * Set notificationtype
     *
     * @param \Admin\Entity\Notificationtype $notificationtype
     *
     * @return Notificationsenders
     */
    public function setNotificationtype(\Admin\Entity\Notificationtype $notificationtype = null)
    {
        $this->notificationtype = $notificationtype;

        return $this;
    }

    /**
     * Get notificationtype
     *
     * @return \Admin\Entity\Notificationtype
     */
    public function getNotificationtype()
    {
        return $this->notificationtype;
    }
}

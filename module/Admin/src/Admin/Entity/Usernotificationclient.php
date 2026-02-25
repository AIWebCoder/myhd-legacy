<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Usernotificationclient
 *
 * @ORM\Table(name="usernotificationclient", indexes={@ORM\Index(name="idUserClientRec", columns={"idUserClientRec"}), @ORM\Index(name="idNotifRecClient", columns={"idNotifRecClient"})})
 * @ORM\Entity
 */
class Usernotificationclient
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idUserNotificationClient", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idusernotificationclient;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isReadClient", type="boolean", nullable=false)
     */
    private $isreadclient;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isNewClient", type="boolean", nullable=false)
     */
    private $isnewclient;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSent", type="boolean", nullable=false)
     */
    private $issent;

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idUserClientRec", referencedColumnName="idUser")
     * })
     */
    private $iduserclientrec;

    /**
     * @var \Admin\Entity\Notificationclientreceivers
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Notificationclientreceivers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idNotifRecClient", referencedColumnName="idNotifClientRec")
     * })
     */
    private $idnotifrecclient;



    /**
     * Get idusernotificationclient
     *
     * @return integer
     */
    public function getIdusernotificationclient()
    {
        return $this->idusernotificationclient;
    }

    /**
     * Set isreadclient
     *
     * @param boolean $isreadclient
     *
     * @return Usernotificationclient
     */
    public function setIsreadclient($isreadclient)
    {
        $this->isreadclient = $isreadclient;

        return $this;
    }

    /**
     * Get isreadclient
     *
     * @return boolean
     */
    public function getIsreadclient()
    {
        return $this->isreadclient;
    }

    /**
     * Set isnewclient
     *
     * @param boolean $isnewclient
     *
     * @return Usernotificationclient
     */
    public function setIsnewclient($isnewclient)
    {
        $this->isnewclient = $isnewclient;

        return $this;
    }

    /**
     * Get isnewclient
     *
     * @return boolean
     */
    public function getIsnewclient()
    {
        return $this->isnewclient;
    }

    /**
     * Set issent
     *
     * @param boolean $issent
     *
     * @return Usernotificationclient
     */
    public function setIssent($issent)
    {
        $this->issent = $issent;

        return $this;
    }

    /**
     * Get issent
     *
     * @return boolean
     */
    public function getIssent()
    {
        return $this->issent;
    }

    /**
     * Set iduserclientrec
     *
     * @param \Admin\Entity\User $iduserclientrec
     *
     * @return Usernotificationclient
     */
    public function setIduserclientrec(\Admin\Entity\User $iduserclientrec = null)
    {
        $this->iduserclientrec = $iduserclientrec;

        return $this;
    }

    /**
     * Get iduserclientrec
     *
     * @return \Admin\Entity\User
     */
    public function getIduserclientrec()
    {
        return $this->iduserclientrec;
    }

    /**
     * Set idnotifrecclient
     *
     * @param \Admin\Entity\Notificationclientreceivers $idnotifrecclient
     *
     * @return Usernotificationclient
     */
    public function setIdnotifrecclient(\Admin\Entity\Notificationclientreceivers $idnotifrecclient = null)
    {
        $this->idnotifrecclient = $idnotifrecclient;

        return $this;
    }

    /**
     * Get idnotifrecclient
     *
     * @return \Admin\Entity\Notificationclientreceivers
     */
    public function getIdnotifrecclient()
    {
        return $this->idnotifrecclient;
    }
}

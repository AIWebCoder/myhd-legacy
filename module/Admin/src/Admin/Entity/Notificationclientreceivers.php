<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Notificationclientreceivers
 *
 * @ORM\Table(name="notificationclientreceivers", indexes={@ORM\Index(name="idNotification", columns={"idNotification"})})
 * @ORM\Entity
 */
class Notificationclientreceivers
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idNotifClientRec", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idnotifclientrec;

    /**
     * @var \Admin\Entity\Notificationsenders
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Notificationsenders")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idNotification", referencedColumnName="idNotifSender")
     * })
     */
    private $idnotification;



    /**
     * Get idnotifclientrec
     *
     * @return integer
     */
    public function getIdnotifclientrec()
    {
        return $this->idnotifclientrec;
    }

    /**
     * Set idnotification
     *
     * @param \Admin\Entity\Notificationsenders $idnotification
     *
     * @return Notificationclientreceivers
     */
    public function setIdnotification(\Admin\Entity\Notificationsenders $idnotification = null)
    {
        $this->idnotification = $idnotification;

        return $this;
    }

    /**
     * Get idnotification
     *
     * @return \Admin\Entity\Notificationsenders
     */
    public function getIdnotification()
    {
        return $this->idnotification;
    }
}

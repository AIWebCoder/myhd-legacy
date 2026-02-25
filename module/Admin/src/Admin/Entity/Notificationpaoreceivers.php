<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Notificationpaoreceivers
 *
 * @ORM\Table(name="notificationpaoreceivers", indexes={@ORM\Index(name="notificationid", columns={"idNotification"}), @ORM\Index(name="idNotification", columns={"idNotification"})})
 * @ORM\Entity
 */
class Notificationpaoreceivers
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idNotifPaoRec", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idnotifpaorec;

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
     * Get idnotifpaorec
     *
     * @return integer
     */
    public function getIdnotifpaorec()
    {
        return $this->idnotifpaorec;
    }

    /**
     * Set idnotification
     *
     * @param \Admin\Entity\Notificationsenders $idnotification
     *
     * @return Notificationpaoreceivers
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

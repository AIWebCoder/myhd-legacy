<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Notificationfabreceivers
 *
 * @ORM\Table(name="notificationfabreceivers", indexes={@ORM\Index(name="idNotification", columns={"idNotification"})})
 * @ORM\Entity
 */
class Notificationfabreceivers
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idNotifFabRec", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idnotiffabrec;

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
     * Get idnotiffabrec
     *
     * @return integer
     */
    public function getIdnotiffabrec()
    {
        return $this->idnotiffabrec;
    }

    /**
     * Set idnotification
     *
     * @param \Admin\Entity\Notificationsenders $idnotification
     *
     * @return Notificationfabreceivers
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

<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdNotifUser
 *
 * @ORM\Table(name="hd_notif_user", indexes={@ORM\Index(name="idFkNotification", columns={"idFkNotification"})})
 * @ORM\Entity
 */
class HdNotifUser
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
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=false)
     */
    private $idfkuser;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isRead", type="boolean", nullable=false)
     */
    private $isread = '0';

    /**
     * @var \Admin\Entity\HdNotification
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdNotification")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkNotification", referencedColumnName="id")
     * })
     */
    private $idfknotification;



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
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdNotifUser
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set isread
     *
     * @param boolean $isread
     *
     * @return HdNotifUser
     */
    public function setIsread($isread)
    {
        $this->isread = $isread;

        return $this;
    }

    /**
     * Get isread
     *
     * @return boolean
     */
    public function getIsread()
    {
        return $this->isread;
    }

    /**
     * Set idfknotification
     *
     * @param \Admin\Entity\HdNotification $idfknotification
     *
     * @return HdNotifUser
     */
    public function setIdfknotification(\Admin\Entity\HdNotification $idfknotification = null)
    {
        $this->idfknotification = $idfknotification;

        return $this;
    }

    /**
     * Get idfknotification
     *
     * @return \Admin\Entity\HdNotification
     */
    public function getIdfknotification()
    {
        return $this->idfknotification;
    }
}

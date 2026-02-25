<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Usernotificationfab
 *
 * @ORM\Table(name="usernotificationfab", indexes={@ORM\Index(name="idUserFabRec", columns={"idUserFabRec"}), @ORM\Index(name="idNotifRecFab", columns={"idNotifRecFab"})})
 * @ORM\Entity
 */
class Usernotificationfab
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idUserNotificationFab", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idusernotificationfab;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isReadFab", type="boolean", nullable=false)
     */
    private $isreadfab;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isNewFab", type="boolean", nullable=false)
     */
    private $isnewfab;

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
     *   @ORM\JoinColumn(name="idUserFabRec", referencedColumnName="idUser")
     * })
     */
    private $iduserfabrec;

    /**
     * @var \Admin\Entity\Notificationfabreceivers
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Notificationfabreceivers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idNotifRecFab", referencedColumnName="idNotifFabRec")
     * })
     */
    private $idnotifrecfab;



    /**
     * Get idusernotificationfab
     *
     * @return integer
     */
    public function getIdusernotificationfab()
    {
        return $this->idusernotificationfab;
    }

    /**
     * Set isreadfab
     *
     * @param boolean $isreadfab
     *
     * @return Usernotificationfab
     */
    public function setIsreadfab($isreadfab)
    {
        $this->isreadfab = $isreadfab;

        return $this;
    }

    /**
     * Get isreadfab
     *
     * @return boolean
     */
    public function getIsreadfab()
    {
        return $this->isreadfab;
    }

    /**
     * Set isnewfab
     *
     * @param boolean $isnewfab
     *
     * @return Usernotificationfab
     */
    public function setIsnewfab($isnewfab)
    {
        $this->isnewfab = $isnewfab;

        return $this;
    }

    /**
     * Get isnewfab
     *
     * @return boolean
     */
    public function getIsnewfab()
    {
        return $this->isnewfab;
    }

    /**
     * Set issent
     *
     * @param boolean $issent
     *
     * @return Usernotificationfab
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
     * Set iduserfabrec
     *
     * @param \Admin\Entity\User $iduserfabrec
     *
     * @return Usernotificationfab
     */
    public function setIduserfabrec(\Admin\Entity\User $iduserfabrec = null)
    {
        $this->iduserfabrec = $iduserfabrec;

        return $this;
    }

    /**
     * Get iduserfabrec
     *
     * @return \Admin\Entity\User
     */
    public function getIduserfabrec()
    {
        return $this->iduserfabrec;
    }

    /**
     * Set idnotifrecfab
     *
     * @param \Admin\Entity\Notificationfabreceivers $idnotifrecfab
     *
     * @return Usernotificationfab
     */
    public function setIdnotifrecfab(\Admin\Entity\Notificationfabreceivers $idnotifrecfab = null)
    {
        $this->idnotifrecfab = $idnotifrecfab;

        return $this;
    }

    /**
     * Get idnotifrecfab
     *
     * @return \Admin\Entity\Notificationfabreceivers
     */
    public function getIdnotifrecfab()
    {
        return $this->idnotifrecfab;
    }
}

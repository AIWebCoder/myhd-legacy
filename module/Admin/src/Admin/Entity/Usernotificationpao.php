<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Usernotificationpao
 *
 * @ORM\Table(name="usernotificationpao", indexes={@ORM\Index(name="idUserPaoRec", columns={"idUserPaoRec", "idNotifRecPao"}), @ORM\Index(name="idNotifRecPao", columns={"idNotifRecPao"}), @ORM\Index(name="IDX_34FC4D0F335C4C0C", columns={"idUserPaoRec"})})
 * @ORM\Entity
 */
class Usernotificationpao
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idUserNotificationPao", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idusernotificationpao;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isReadPao", type="boolean", nullable=false)
     */
    private $isreadpao;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isNewPao", type="boolean", nullable=false)
     */
    private $isnewpao;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSent", type="boolean", nullable=false)
     */
    private $issent = '0';

    /**
     * @var \Admin\Entity\User
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\User")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idUserPaoRec", referencedColumnName="idUser")
     * })
     */
    private $iduserpaorec;

    /**
     * @var \Admin\Entity\Notificationpaoreceivers
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Notificationpaoreceivers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idNotifRecPao", referencedColumnName="idNotifPaoRec")
     * })
     */
    private $idnotifrecpao;



    /**
     * Get idusernotificationpao
     *
     * @return integer
     */
    public function getIdusernotificationpao()
    {
        return $this->idusernotificationpao;
    }

    /**
     * Set isreadpao
     *
     * @param boolean $isreadpao
     *
     * @return Usernotificationpao
     */
    public function setIsreadpao($isreadpao)
    {
        $this->isreadpao = $isreadpao;

        return $this;
    }

    /**
     * Get isreadpao
     *
     * @return boolean
     */
    public function getIsreadpao()
    {
        return $this->isreadpao;
    }

    /**
     * Set isnewpao
     *
     * @param boolean $isnewpao
     *
     * @return Usernotificationpao
     */
    public function setIsnewpao($isnewpao)
    {
        $this->isnewpao = $isnewpao;

        return $this;
    }

    /**
     * Get isnewpao
     *
     * @return boolean
     */
    public function getIsnewpao()
    {
        return $this->isnewpao;
    }

    /**
     * Set issent
     *
     * @param boolean $issent
     *
     * @return Usernotificationpao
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
     * Set iduserpaorec
     *
     * @param \Admin\Entity\User $iduserpaorec
     *
     * @return Usernotificationpao
     */
    public function setIduserpaorec(\Admin\Entity\User $iduserpaorec = null)
    {
        $this->iduserpaorec = $iduserpaorec;

        return $this;
    }

    /**
     * Get iduserpaorec
     *
     * @return \Admin\Entity\User
     */
    public function getIduserpaorec()
    {
        return $this->iduserpaorec;
    }

    /**
     * Set idnotifrecpao
     *
     * @param \Admin\Entity\Notificationpaoreceivers $idnotifrecpao
     *
     * @return Usernotificationpao
     */
    public function setIdnotifrecpao(\Admin\Entity\Notificationpaoreceivers $idnotifrecpao = null)
    {
        $this->idnotifrecpao = $idnotifrecpao;

        return $this;
    }

    /**
     * Get idnotifrecpao
     *
     * @return \Admin\Entity\Notificationpaoreceivers
     */
    public function getIdnotifrecpao()
    {
        return $this->idnotifrecpao;
    }
}

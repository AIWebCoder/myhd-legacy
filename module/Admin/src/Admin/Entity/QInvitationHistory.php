<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * QInvitationHistory
 *
 * @ORM\Table(name="q_invitation_history")
 * @ORM\Entity
 */
class QInvitationHistory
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
     * @ORM\Column(name="dateInvitation", type="datetime", nullable=true)
     */
    private $dateinvitation;

    /**
     * @var string
     *
     * @ORM\Column(name="objectMail", type="string", length=255, nullable=true)
     */
    private $objectmail;

    /**
     * @var string
     *
     * @ORM\Column(name="contentMail", type="text", length=65535, nullable=true)
     */
    private $contentmail;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=false)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkTheme", type="bigint", nullable=false)
     */
    private $idfktheme;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isSentMail", type="boolean", nullable=false)
     */
    private $issentmail = '0';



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
     * Set dateinvitation
     *
     * @param \DateTime $dateinvitation
     *
     * @return QInvitationHistory
     */
    public function setDateinvitation($dateinvitation)
    {
        $this->dateinvitation = $dateinvitation;

        return $this;
    }

    /**
     * Get dateinvitation
     *
     * @return \DateTime
     */
    public function getDateinvitation()
    {
        return $this->dateinvitation;
    }

    /**
     * Set objectmail
     *
     * @param string $objectmail
     *
     * @return QInvitationHistory
     */
    public function setObjectmail($objectmail)
    {
        $this->objectmail = $objectmail;

        return $this;
    }

    /**
     * Get objectmail
     *
     * @return string
     */
    public function getObjectmail()
    {
        return $this->objectmail;
    }

    /**
     * Set contentmail
     *
     * @param string $contentmail
     *
     * @return QInvitationHistory
     */
    public function setContentmail($contentmail)
    {
        $this->contentmail = $contentmail;

        return $this;
    }

    /**
     * Get contentmail
     *
     * @return string
     */
    public function getContentmail()
    {
        return $this->contentmail;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return QInvitationHistory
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
     * Set idfktheme
     *
     * @param integer $idfktheme
     *
     * @return QInvitationHistory
     */
    public function setIdfktheme($idfktheme)
    {
        $this->idfktheme = $idfktheme;

        return $this;
    }

    /**
     * Get idfktheme
     *
     * @return integer
     */
    public function getIdfktheme()
    {
        return $this->idfktheme;
    }

    /**
     * Set issentmail
     *
     * @param boolean $issentmail
     *
     * @return QInvitationHistory
     */
    public function setIssentmail($issentmail)
    {
        $this->issentmail = $issentmail;

        return $this;
    }

    /**
     * Get issentmail
     *
     * @return boolean
     */
    public function getIssentmail()
    {
        return $this->issentmail;
    }
}

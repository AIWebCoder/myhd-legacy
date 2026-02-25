<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RMail
 *
 * @ORM\Table(name="r_mail")
 * @ORM\Entity
 */
class RMail
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_courier", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idCourier;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="send_date", type="datetime", nullable=true)
     */
    private $sendDate;

    /**
     * @var boolean
     *
     * @ORM\Column(name="send_state", type="boolean", nullable=true)
     */
    private $sendState = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="from_mail", type="string", length=255, nullable=true)
     */
    private $fromMail;

    /**
     * @var string
     *
     * @ORM\Column(name="recipient_mail", type="string", length=255, nullable=true)
     */
    private $recipientMail;

    /**
     * @var string
     *
     * @ORM\Column(name="subject", type="text", length=65535, nullable=true)
     */
    private $subject;

    /**
     * @var string
     *
     * @ORM\Column(name="content", type="text", length=65535, nullable=true)
     */
    private $content;

    /**
     * @var string
     *
     * @ORM\Column(name="sender_initial", type="string", length=45, nullable=true)
     */
    private $senderInitial;



    /**
     * Get idCourier
     *
     * @return integer
     */
    public function getIdCourier()
    {
        return $this->idCourier;
    }

    /**
     * Set sendDate
     *
     * @param \DateTime $sendDate
     *
     * @return RMail
     */
    public function setSendDate($sendDate)
    {
        $this->sendDate = $sendDate;

        return $this;
    }

    /**
     * Get sendDate
     *
     * @return \DateTime
     */
    public function getSendDate()
    {
        return $this->sendDate;
    }

    /**
     * Set sendState
     *
     * @param boolean $sendState
     *
     * @return RMail
     */
    public function setSendState($sendState)
    {
        $this->sendState = $sendState;

        return $this;
    }

    /**
     * Get sendState
     *
     * @return boolean
     */
    public function getSendState()
    {
        return $this->sendState;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return RMail
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set fromMail
     *
     * @param string $fromMail
     *
     * @return RMail
     */
    public function setFromMail($fromMail)
    {
        $this->fromMail = $fromMail;

        return $this;
    }

    /**
     * Get fromMail
     *
     * @return string
     */
    public function getFromMail()
    {
        return $this->fromMail;
    }

    /**
     * Set recipientMail
     *
     * @param string $recipientMail
     *
     * @return RMail
     */
    public function setRecipientMail($recipientMail)
    {
        $this->recipientMail = $recipientMail;

        return $this;
    }

    /**
     * Get recipientMail
     *
     * @return string
     */
    public function getRecipientMail()
    {
        return $this->recipientMail;
    }

    /**
     * Set subject
     *
     * @param string $subject
     *
     * @return RMail
     */
    public function setSubject($subject)
    {
        $this->subject = $subject;

        return $this;
    }

    /**
     * Get subject
     *
     * @return string
     */
    public function getSubject()
    {
        return $this->subject;
    }

    /**
     * Set content
     *
     * @param string $content
     *
     * @return RMail
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set senderInitial
     *
     * @param string $senderInitial
     *
     * @return RMail
     */
    public function setSenderInitial($senderInitial)
    {
        $this->senderInitial = $senderInitial;

        return $this;
    }

    /**
     * Get senderInitial
     *
     * @return string
     */
    public function getSenderInitial()
    {
        return $this->senderInitial;
    }
}

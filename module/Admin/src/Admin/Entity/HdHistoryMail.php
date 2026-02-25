<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdHistoryMail
 *
 * @ORM\Table(name="hd_history_mail", indexes={@ORM\Index(name="id_facture", columns={"id_facture"})})
 * @ORM\Entity
 */
class HdHistoryMail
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
     * @ORM\Column(name="send_error", type="text", length=65535, nullable=true)
     */
    private $sendError;

    /**
     * @var string
     *
     * @ORM\Column(name="type_mail", type="string", length=45, nullable=true)
     */
    private $typeMail;

    /**
     * @var string
     *
     * @ORM\Column(name="bcc_mail", type="string", length=255, nullable=true)
     */
    private $bccMail;

    /**
     * @var string
     *
     * @ORM\Column(name="template_name", type="string", length=255, nullable=true)
     */
    private $templateName;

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
     * @var integer
     *
     * @ORM\Column(name="id_job", type="bigint", nullable=true)
     */
    private $idJob;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_bat", type="bigint", nullable=true)
     */
    private $idBat;

    /**
     * @var integer
     *
     * @ORM\Column(name="id_devis", type="bigint", nullable=true)
     */
    private $idDevis;

    /**
     * @var \Admin\Entity\HdFacture
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdFacture")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_facture", referencedColumnName="id")
     * })
     */
    private $idFacture;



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
     * Set sendDate
     *
     * @param \DateTime $sendDate
     *
     * @return HdHistoryMail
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
     * @return HdHistoryMail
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
     * Set sendError
     *
     * @param string $sendError
     *
     * @return HdHistoryMail
     */
    public function setSendError($sendError)
    {
        $this->sendError = $sendError;

        return $this;
    }

    /**
     * Get sendError
     *
     * @return string
     */
    public function getSendError()
    {
        return $this->sendError;
    }

    /**
     * Set typeMail
     *
     * @param string $typeMail
     *
     * @return HdHistoryMail
     */
    public function setTypeMail($typeMail)
    {
        $this->typeMail = $typeMail;

        return $this;
    }

    /**
     * Get typeMail
     *
     * @return string
     */
    public function getTypeMail()
    {
        return $this->typeMail;
    }

    /**
     * Set bccMail
     *
     * @param string $bccMail
     *
     * @return HdHistoryMail
     */
    public function setBccMail($bccMail)
    {
        $this->bccMail = $bccMail;

        return $this;
    }

    /**
     * Get bccMail
     *
     * @return string
     */
    public function getBccMail()
    {
        return $this->bccMail;
    }

    /**
     * Set templateName
     *
     * @param string $templateName
     *
     * @return HdHistoryMail
     */
    public function setTemplateName($templateName)
    {
        $this->templateName = $templateName;

        return $this;
    }

    /**
     * Get templateName
     *
     * @return string
     */
    public function getTemplateName()
    {
        return $this->templateName;
    }

    /**
     * Set fromMail
     *
     * @param string $fromMail
     *
     * @return HdHistoryMail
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
     * @return HdHistoryMail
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
     * @return HdHistoryMail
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
     * @return HdHistoryMail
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
     * Set idJob
     *
     * @param integer $idJob
     *
     * @return HdHistoryMail
     */
    public function setIdJob($idJob)
    {
        $this->idJob = $idJob;

        return $this;
    }

    /**
     * Get idJob
     *
     * @return integer
     */
    public function getIdJob()
    {
        return $this->idJob;
    }

    /**
     * Set idBat
     *
     * @param integer $idBat
     *
     * @return HdHistoryMail
     */
    public function setIdBat($idBat)
    {
        $this->idBat = $idBat;

        return $this;
    }

    /**
     * Get idBat
     *
     * @return integer
     */
    public function getIdBat()
    {
        return $this->idBat;
    }

    /**
     * Set idDevis
     *
     * @param integer $idDevis
     *
     * @return HdHistoryMail
     */
    public function setIdDevis($idDevis)
    {
        $this->idDevis = $idDevis;

        return $this;
    }

    /**
     * Get idDevis
     *
     * @return integer
     */
    public function getIdDevis()
    {
        return $this->idDevis;
    }

    /**
     * Set idFacture
     *
     * @param \Admin\Entity\HdFacture $idFacture
     *
     * @return HdHistoryMail
     */
    public function setIdFacture(\Admin\Entity\HdFacture $idFacture = null)
    {
        $this->idFacture = $idFacture;

        return $this;
    }

    /**
     * Get idFacture
     *
     * @return \Admin\Entity\HdFacture
     */
    public function getIdFacture()
    {
        return $this->idFacture;
    }
}

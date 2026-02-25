<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdHistoryRenvoieMailNews
 *
 * @ORM\Table(name="hd_history_renvoie_mail_news")
 * @ORM\Entity
 */
class HdHistoryRenvoieMailNews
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
     * @ORM\Column(name="dateSend", type="datetime", nullable=true)
     */
    private $datesend;

    /**
     * @var string
     *
     * @ORM\Column(name="mailSend", type="string", length=255, nullable=true)
     */
    private $mailsend;

    /**
     * @var string
     *
     * @ORM\Column(name="idsFilesnewsletter", type="text", length=65535, nullable=true)
     */
    private $idsfilesnewsletter;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=true)
     */
    private $comment;

    /**
     * @var boolean
     *
     * @ORM\Column(name="etatSend", type="boolean", nullable=false)
     */
    private $etatsend = '0';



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
     * Set datesend
     *
     * @param \DateTime $datesend
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setDatesend($datesend)
    {
        $this->datesend = $datesend;

        return $this;
    }

    /**
     * Get datesend
     *
     * @return \DateTime
     */
    public function getDatesend()
    {
        return $this->datesend;
    }

    /**
     * Set mailsend
     *
     * @param string $mailsend
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setMailsend($mailsend)
    {
        $this->mailsend = $mailsend;

        return $this;
    }

    /**
     * Get mailsend
     *
     * @return string
     */
    public function getMailsend()
    {
        return $this->mailsend;
    }

    /**
     * Set idsfilesnewsletter
     *
     * @param string $idsfilesnewsletter
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setIdsfilesnewsletter($idsfilesnewsletter)
    {
        $this->idsfilesnewsletter = $idsfilesnewsletter;

        return $this;
    }

    /**
     * Get idsfilesnewsletter
     *
     * @return string
     */
    public function getIdsfilesnewsletter()
    {
        return $this->idsfilesnewsletter;
    }

    /**
     * Set name
     *
     * @param string $name
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set etatsend
     *
     * @param boolean $etatsend
     *
     * @return HdHistoryRenvoieMailNews
     */
    public function setEtatsend($etatsend)
    {
        $this->etatsend = $etatsend;

        return $this;
    }

    /**
     * Get etatsend
     *
     * @return boolean
     */
    public function getEtatsend()
    {
        return $this->etatsend;
    }
}

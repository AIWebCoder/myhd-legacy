<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdFluxDiscussionDevis
 *
 * @ORM\Table(name="hd_flux_discussion_devis")
 * @ORM\Entity
 */
class HdFluxDiscussionDevis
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
     * @ORM\Column(name="dateMsg", type="datetime", nullable=true)
     */
    private $datemsg;

    /**
     * @var string
     *
     * @ORM\Column(name="contentMsg", type="text", length=65535, nullable=true)
     */
    private $contentmsg;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkUser", type="bigint", nullable=false)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkOffrePrix", type="bigint", nullable=true)
     */
    private $idfkoffreprix;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkRfq", type="bigint", nullable=true)
     */
    private $idfkrfq;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkQuote", type="bigint", nullable=true)
     */
    private $idfkquote;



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
     * Set datemsg
     *
     * @param \DateTime $datemsg
     *
     * @return HdFluxDiscussionDevis
     */
    public function setDatemsg($datemsg)
    {
        $this->datemsg = $datemsg;

        return $this;
    }

    /**
     * Get datemsg
     *
     * @return \DateTime
     */
    public function getDatemsg()
    {
        return $this->datemsg;
    }

    /**
     * Set contentmsg
     *
     * @param string $contentmsg
     *
     * @return HdFluxDiscussionDevis
     */
    public function setContentmsg($contentmsg)
    {
        $this->contentmsg = $contentmsg;

        return $this;
    }

    /**
     * Get contentmsg
     *
     * @return string
     */
    public function getContentmsg()
    {
        return $this->contentmsg;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdFluxDiscussionDevis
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
     * Set idfkoffreprix
     *
     * @param integer $idfkoffreprix
     *
     * @return HdFluxDiscussionDevis
     */
    public function setIdfkoffreprix($idfkoffreprix)
    {
        $this->idfkoffreprix = $idfkoffreprix;

        return $this;
    }

    /**
     * Get idfkoffreprix
     *
     * @return integer
     */
    public function getIdfkoffreprix()
    {
        return $this->idfkoffreprix;
    }

    /**
     * Set idfkrfq
     *
     * @param integer $idfkrfq
     *
     * @return HdFluxDiscussionDevis
     */
    public function setIdfkrfq($idfkrfq)
    {
        $this->idfkrfq = $idfkrfq;

        return $this;
    }

    /**
     * Get idfkrfq
     *
     * @return integer
     */
    public function getIdfkrfq()
    {
        return $this->idfkrfq;
    }

    /**
     * Set idfkquote
     *
     * @param integer $idfkquote
     *
     * @return HdFluxDiscussionDevis
     */
    public function setIdfkquote($idfkquote)
    {
        $this->idfkquote = $idfkquote;

        return $this;
    }

    /**
     * Get idfkquote
     *
     * @return integer
     */
    public function getIdfkquote()
    {
        return $this->idfkquote;
    }
}

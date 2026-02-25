<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdEvents
 *
 * @ORM\Table(name="hd_events")
 * @ORM\Entity
 */
class HdEvents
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
     * @var string
     *
     * @ORM\Column(name="typeEvent", type="string", length=45, nullable=false)
     */
    private $typeevent;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateEvent", type="datetime", nullable=false)
     */
    private $dateevent;

    /**
     * @var string
     *
     * @ORM\Column(name="contentEvent", type="text", length=65535, nullable=false)
     */
    private $contentevent;

    /**
     * @var string
     *
     * @ORM\Column(name="txtCodeRefus", type="string", length=255, nullable=true)
     */
    private $txtcoderefus;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=true)
     */
    private $comment;

    /**
     * @var integer
     *
     * @ORM\Column(name="idDevis", type="bigint", nullable=true)
     */
    private $iddevis;

    /**
     * @var integer
     *
     * @ORM\Column(name="idUser", type="bigint", nullable=true)
     */
    private $iduser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idJob", type="bigint", nullable=true)
     */
    private $idjob;

    /**
     * @var integer
     *
     * @ORM\Column(name="idCustomer", type="bigint", nullable=true)
     */
    private $idcustomer;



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
     * Set typeevent
     *
     * @param string $typeevent
     *
     * @return HdEvents
     */
    public function setTypeevent($typeevent)
    {
        $this->typeevent = $typeevent;

        return $this;
    }

    /**
     * Get typeevent
     *
     * @return string
     */
    public function getTypeevent()
    {
        return $this->typeevent;
    }

    /**
     * Set dateevent
     *
     * @param \DateTime $dateevent
     *
     * @return HdEvents
     */
    public function setDateevent($dateevent)
    {
        $this->dateevent = $dateevent;

        return $this;
    }

    /**
     * Get dateevent
     *
     * @return \DateTime
     */
    public function getDateevent()
    {
        return $this->dateevent;
    }

    /**
     * Set contentevent
     *
     * @param string $contentevent
     *
     * @return HdEvents
     */
    public function setContentevent($contentevent)
    {
        $this->contentevent = $contentevent;

        return $this;
    }

    /**
     * Get contentevent
     *
     * @return string
     */
    public function getContentevent()
    {
        return $this->contentevent;
    }

    /**
     * Set txtcoderefus
     *
     * @param string $txtcoderefus
     *
     * @return HdEvents
     */
    public function setTxtcoderefus($txtcoderefus)
    {
        $this->txtcoderefus = $txtcoderefus;

        return $this;
    }

    /**
     * Get txtcoderefus
     *
     * @return string
     */
    public function getTxtcoderefus()
    {
        return $this->txtcoderefus;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return HdEvents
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
     * Set iddevis
     *
     * @param integer $iddevis
     *
     * @return HdEvents
     */
    public function setIddevis($iddevis)
    {
        $this->iddevis = $iddevis;

        return $this;
    }

    /**
     * Get iddevis
     *
     * @return integer
     */
    public function getIddevis()
    {
        return $this->iddevis;
    }

    /**
     * Set iduser
     *
     * @param integer $iduser
     *
     * @return HdEvents
     */
    public function setIduser($iduser)
    {
        $this->iduser = $iduser;

        return $this;
    }

    /**
     * Get iduser
     *
     * @return integer
     */
    public function getIduser()
    {
        return $this->iduser;
    }

    /**
     * Set idjob
     *
     * @param integer $idjob
     *
     * @return HdEvents
     */
    public function setIdjob($idjob)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return integer
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set idcustomer
     *
     * @param integer $idcustomer
     *
     * @return HdEvents
     */
    public function setIdcustomer($idcustomer)
    {
        $this->idcustomer = $idcustomer;

        return $this;
    }

    /**
     * Get idcustomer
     *
     * @return integer
     */
    public function getIdcustomer()
    {
        return $this->idcustomer;
    }
}
